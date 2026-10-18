<?php
if (!defined('ABSPATH')) {
    exit;
}

class ShippingXpress_Orders {

    public function __construct() {
        if (get_option('sx_auto_push_orders') === 'yes') {
            add_action('woocommerce_order_status_processing', array($this, 'push_wc_order'), 20, 1);
            add_action('woocommerce_order_status_completed', array($this, 'push_wc_order'), 20, 1);
        }

        // Custom admin metabox in WooCommerce Order detail view
        add_action('add_meta_boxes', array($this, 'add_order_metabox'));
        add_action('admin_post_sx_manual_push_order', array($this, 'handle_manual_order_push'));
    }

    public function add_order_metabox() {
        $screen = class_exists('\Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController') &&
                  wc_get_container()->get(\Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController::class)->custom_orders_table_usage_is_enabled()
                  ? wc_get_page_screen_id('shop-order')
                  : 'shop_order';

        add_meta_box(
            'shippingxpress_order_meta',
            'ShippingXpress Shipment',
            array($this, 'render_order_metabox'),
            $screen,
            'side',
            'high'
        );
    }

    public function render_order_metabox($post_or_order) {
        $order = is_a($post_or_order, 'WC_Order') ? $post_or_order : wc_get_order($post_or_order->ID);
        if (!$order) return;

        $isSynced = $order->get_meta('_sx_synced');
        $awbNo    = $order->get_meta('_sx_awb_no');
        $carrier  = $order->get_meta('_sx_carrier');
        ?>
        <div class="sx-meta-box">
            <?php if ($isSynced): ?>
                <p style="color: #27ae60; font-weight: bold; margin-bottom: 8px;">✔ Order Pushed to ShippingXpress</p>
                <?php if ($awbNo): ?>
                    <p><strong>Courier:</strong> <?php echo esc_html($carrier ?: 'Allocated'); ?></p>
                    <p><strong>AWB Number:</strong> <code><?php echo esc_html($awbNo); ?></code></p>
                    <p><a href="https://shippingxpress.in/track-order-url/<?php echo esc_attr($awbNo); ?>" target="_blank" class="button button-secondary">Track Live</a></p>
                <?php else: ?>
                    <p class="description">Order in queue for courier allocation.</p>
                <?php endif; ?>
            <?php else: ?>
                <p style="color: #7f8c8d;">Not synced to ShippingXpress yet.</p>
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <input type="hidden" name="action" value="sx_manual_push_order" />
                    <input type="hidden" name="order_id" value="<?php echo esc_attr($order->get_id()); ?>" />
                    <?php wp_nonce_field('sx_manual_push_' . $order->get_id()); ?>
                    <button type="submit" class="button button-primary">Push to ShippingXpress</button>
                </form>
            <?php endif; ?>
        </div>
        <?php
    }

    public function handle_manual_order_push() {
        if (!isset($_POST['order_id']) || !check_admin_referer('sx_manual_push_' . $_POST['order_id'])) {
            wp_die('Invalid security token.');
        }

        $order_id = intval($_POST['order_id']);
        $this->push_wc_order($order_id);

        wp_safe_redirect(wp_get_referer() ?: admin_url('edit.php?post_type=shop_order'));
        exit;
    }

    /**
     * Build standard payload and push to ShippingXpress
     */
    public function push_wc_order($order_id) {
        $order = wc_get_order($order_id);
        if (!$order) return;

        // Skip if already synced
        if ($order->get_meta('_sx_synced')) {
            return;
        }

        $paymentMethod = $order->get_payment_method();
        $isCod = in_array(strtolower($paymentMethod), array('cod', 'cashondelivery', 'cash_on_delivery'));
        $totalAmount = (float)$order->get_total();

        // Calculate total dimensions & weight
        $totalWeight = 0;
        $items = array();

        foreach ($order->get_items() as $item_id => $item) {
            $product = $item->get_product();
            $weight = $product ? (float)$product->get_weight() : 0.5;
            if ($weight <= 0) $weight = 0.5;

            $totalWeight += ($weight * $item->get_quantity());

            $items[] = array(
                'product_name'  => $item->get_name(),
                'product_qty'   => (int)$item->get_quantity(),
                'product_price' => (float)$item->get_total(),
                'product_sku'   => $product ? ($product->get_sku() ?: 'SKU-' . $product->get_id()) : 'SKU-' . $item_id,
            );
        }

        if ($totalWeight <= 0) {
            $totalWeight = 0.5; // fallback minimum 500g
        }

        $shippingPhone = $this->clean_phone($order->get_shipping_phone() ?: $order->get_billing_phone());
        $billingPhone  = $this->clean_phone($order->get_billing_phone() ?: $order->get_shipping_phone());

        $payload = array(
            'order_id'                    => (string)$order->get_order_number(),
            'payment_method'              => $isCod ? 'COD' : 'Prepaid',
            'shipping_name'               => $order->get_shipping_first_name() ?: $order->get_billing_first_name(),
            'shipping_lname'              => $order->get_shipping_last_name() ?: $order->get_billing_last_name(),
            'shipping_company_name'       => $order->get_shipping_company() ?: '',
            'shipping_address_1'          => $order->get_shipping_address_1() ?: $order->get_billing_address_1(),
            'shipping_address_2'          => $order->get_shipping_address_2() ?: $order->get_billing_address_2(),
            'shipping_pincode'            => $order->get_shipping_postcode() ?: $order->get_billing_postcode(),
            'shipping_city'               => $order->get_shipping_city() ?: $order->get_billing_city(),
            'shipping_state'              => $order->get_shipping_state() ?: $order->get_billing_state(),
            'shipping_phone'              => $shippingPhone,
            'shipping_Alternative_phoneno'=> $shippingPhone,
            'toshipping_checkbox'         => 1, // use shipping address as billing address
            'products'                    => $items,
            'weight'                      => $totalWeight,
            'length'                      => 10,
            'breadth'                     => 10,
            'height'                      => 10,
            'cod_amt'                     => $isCod ? $totalAmount : 0,
            'shipping_charges'            => (float)$order->get_shipping_total(),
            'discount'                    => (float)$order->get_discount_total(),
            'tax_amount'                  => (float)$order->get_total_tax(),
        );

        $api = new ShippingXpress_API();
        $response = $api->push_order($payload);

        if ($response && isset($response['status']) && $response['status'] == true) {
            $order->update_meta_data('_sx_synced', 'yes');
            $order->update_meta_data('_sx_order_id', $response['order_id'] ?? $order->get_id());
            $order->add_order_note('ShippingXpress: Order successfully pushed to ShippingXpress platform.');
            $order->save();
        } else {
            $msg = $response['message'] ?? 'Unknown error';
            $order->add_order_note('ShippingXpress Sync Failed: ' . $msg);
            $order->save();
        }
    }

    private function clean_phone($phone) {
        $clean = preg_replace('/[^0-9]/', '', (string)$phone);
        if (strlen($clean) == 12 && substr($clean, 0, 2) === '91') {
            $clean = substr($clean, 2);
        }
        if (strlen($clean) < 10) {
            $clean = str_pad($clean, 10, '0', STR_PAD_RIGHT);
        }
        return substr($clean, 0, 10);
    }
}
