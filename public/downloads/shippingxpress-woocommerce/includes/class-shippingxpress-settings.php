<?php
if (!defined('ABSPATH')) {
    exit;
}

class ShippingXpress_Settings {

    public function __construct() {
        add_action('admin_menu', array($this, 'add_menu_page'));
        add_action('admin_init', array($this, 'handle_oauth_callback'));
        add_action('admin_init', array($this, 'handle_manual_actions'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
    }

    public function add_menu_page() {
        add_menu_page(
            'ShippingXpress',
            'ShippingXpress',
            'manage_woocommerce',
            'shippingxpress-settings',
            array($this, 'render_settings_page'),
            'dashicons-cart',
            56
        );
    }

    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'shippingxpress-settings') !== false) {
            wp_enqueue_style('shippingxpress-admin-css', SHIPPINGXPRESS_PLUGIN_URL . 'assets/css/admin.css', array(), SHIPPINGXPRESS_VERSION);
        }
    }

    /**
     * Handle return from 1-Click "Connect with ShippingXpress"
     */
    public function handle_oauth_callback() {
        if (!isset($_GET['page']) || $_GET['page'] !== 'shippingxpress-settings') {
            return;
        }

        if (isset($_GET['sx_status']) && $_GET['sx_status'] === 'connected' && !empty($_GET['sx_api_token'])) {
            update_option('sx_api_token', sanitize_text_field($_GET['sx_api_token']));
            update_option('sx_user_id', sanitize_text_field($_GET['sx_user_id'] ?? ''));
            update_option('sx_user_email', sanitize_email($_GET['sx_email'] ?? ''));
            update_option('sx_api_base', esc_url_raw($_GET['sx_api_base'] ?? 'https://shippingxpress.in/api'));
            update_option('sx_auto_push_orders', 'yes');
            update_option('sx_is_connected', 'yes');

            wp_safe_redirect(admin_url('admin.php?page=shippingxpress-settings&connected=1'));
            exit;
        }
    }

    /**
     * Handle disconnect / manual settings update
     */
    public function handle_manual_actions() {
        if (!isset($_POST['sx_settings_nonce']) || !wp_verify_nonce($_POST['sx_settings_nonce'], 'sx_save_settings')) {
            return;
        }

        if (isset($_POST['sx_disconnect'])) {
            delete_option('sx_api_token');
            delete_option('sx_user_id');
            delete_option('sx_user_email');
            delete_option('sx_is_connected');
            wp_safe_redirect(admin_url('admin.php?page=shippingxpress-settings&disconnected=1'));
            exit;
        }

        if (isset($_POST['sx_save_config'])) {
            update_option('sx_api_token', sanitize_text_field($_POST['sx_api_token'] ?? ''));
            update_option('sx_api_base', esc_url_raw($_POST['sx_api_base'] ?? 'https://shippingxpress.in/api'));
            update_option('sx_auto_push_orders', isset($_POST['sx_auto_push_orders']) ? 'yes' : 'no');
            update_option('sx_is_connected', !empty($_POST['sx_api_token']) ? 'yes' : 'no');
            wp_safe_redirect(admin_url('admin.php?page=shippingxpress-settings&saved=1'));
            exit;
        }
    }

    public function render_settings_page() {
        $isConnected = get_option('sx_is_connected') === 'yes';
        $apiToken    = get_option('sx_api_token', '');
        $userEmail   = get_option('sx_user_email', '');
        $apiBase     = get_option('sx_api_base', 'https://shippingxpress.in/api');
        $autoPush    = get_option('sx_auto_push_orders', 'yes');
        $platformUrl = rtrim(str_replace('/api', '', $apiBase), '/');

        // Dynamic 1-Click Connect URL
        $callbackUrl = admin_url('admin.php?page=shippingxpress-settings');
        $connectUrl  = $platformUrl . '/wordpress/oauth/connect?' . http_build_query([
            'store_url'    => get_site_url(),
            'callback_url' => $callbackUrl,
        ]);
        ?>
        <div class="wrap sx-wrap">
            <div class="sx-header">
                <div class="sx-brand">
                    <h2><span style="color: #ec1842;">Shipping</span>Xpress</h2>
                    <span class="sx-badge">WooCommerce Connector v<?php echo SHIPPINGXPRESS_VERSION; ?></span>
                </div>
                <div class="sx-header-links">
                    <a href="<?php echo esc_url($platformUrl); ?>" target="_blank" class="button">Visit Portal ↗</a>
                </div>
            </div>

            <?php if (isset($_GET['connected'])): ?>
                <div class="notice notice-success is-dismissible"><p><strong>Success!</strong> Connected to ShippingXpress successfully.</p></div>
            <?php elseif (isset($_GET['disconnected'])): ?>
                <div class="notice notice-warning is-dismissible"><p>Store disconnected from ShippingXpress.</p></div>
            <?php elseif (isset($_GET['saved'])): ?>
                <div class="notice notice-success is-dismissible"><p>Settings updated successfully.</p></div>
            <?php endif; ?>

            <div class="sx-container">
                <?php if (!$isConnected): ?>
                    <!-- Unconnected / 1-Click Connect View -->
                    <div class="sx-card sx-hero-card">
                        <div class="sx-hero-content">
                            <span class="sx-tag">1-CLICK INTEGRATION</span>
                            <h1>Connect WooCommerce to ShippingXpress</h1>
                            <p>Automate order import, rate comparison across 4+ carriers (Ekart, Delhivery, DTDC, Xpressbees), instant shipping label generation, and automated live tracking updates.</p>

                            <div class="sx-actions">
                                <a href="<?php echo esc_url($connectUrl); ?>" class="button button-primary sx-btn-connect">
                                    <span class="dashicons dashicons-external"></span> Connect with ShippingXpress
                                </a>
                            </div>
                            <p class="sx-subnote">Don't have an account? Clicking connect will allow you to sign up in 60 seconds.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Connected Status View -->
                    <div class="sx-card sx-status-card">
                        <div class="sx-status-badge">
                            <span class="dashicons dashicons-yes-alt"></span> Connected & Active
                        </div>
                        <h3>Connected Account: <strong><?php echo esc_html($userEmail ?: 'Merchant Account'); ?></strong></h3>
                        <p>Store URL: <code><?php echo esc_html(get_site_url()); ?></code></p>
                    </div>
                <?php endif; ?>

                <!-- Configuration Form -->
                <div class="sx-card">
                    <h3>Integration Settings</h3>
                    <form method="post" action="">
                        <?php wp_nonce_field('sx_save_settings', 'sx_settings_nonce'); ?>

                        <table class="form-table">
                            <tr>
                                <th scope="row"><label for="sx_api_base">ShippingXpress URL / API Base</label></th>
                                <td>
                                    <input name="sx_api_base" type="text" id="sx_api_base" value="<?php echo esc_attr($apiBase); ?>" class="regular-text" />
                                    <p class="description">Default is <code>https://shippingxpress.in/api</code></p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="sx_api_token">API Token</label></th>
                                <td>
                                    <input name="sx_api_token" type="password" id="sx_api_token" value="<?php echo esc_attr($apiToken); ?>" class="regular-text" />
                                    <p class="description">Auto-filled via 1-Click connect or obtained from your ShippingXpress Developer Portal.</p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Auto-Push Orders</th>
                                <td>
                                    <label for="sx_auto_push_orders">
                                        <input name="sx_auto_push_orders" type="checkbox" id="sx_auto_push_orders" value="1" <?php checked($autoPush, 'yes'); ?> />
                                        Automatically push newly placed / processing WooCommerce orders to ShippingXpress
                                    </label>
                                </td>
                            </tr>
                        </table>

                        <p class="submit" style="display: flex; gap: 12px; align-items: center;">
                            <input type="submit" name="sx_save_config" class="button button-primary" value="Save Settings" />
                            <?php if ($isConnected): ?>
                                <input type="submit" name="sx_disconnect" class="button button-link-delete" value="Disconnect Store" onclick="return confirm('Are you sure you want to disconnect this store?');" />
                            <?php endif; ?>
                        </p>
                    </form>
                </div>
            </div>
        </div>
        <?php
    }
}
