<?php
if (!defined('ABSPATH')) {
    exit;
}

class ShippingXpress_API {

    private $api_base;
    private $api_token;

    public function __construct() {
        $this->api_base  = rtrim(get_option('sx_api_base', 'https://shippingxpress.in/api'), '/');
        $this->api_token = get_option('sx_api_token', '');
    }

    /**
     * Push order to ShippingXpress Developer API
     */
    public function push_order($payload) {
        if (empty($this->api_token)) {
            return array('status' => false, 'message' => 'ShippingXpress API token not configured.');
        }

        $endpoint = $this->api_base . '/order/store';

        $args = array(
            'body'        => wp_json_encode($payload),
            'headers'     => array(
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
                'Authorization' => 'Bearer ' . $this->api_token,
            ),
            'timeout'     => 30,
            'data_format' => 'body',
        );

        $response = wp_remote_post($endpoint, $args);

        if (is_wp_error($response)) {
            error_log('ShippingXpress API Error: ' . $response->get_error_message());
            return array('status' => false, 'message' => $response->get_error_message());
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        return $data ?: array('status' => false, 'message' => 'Empty or invalid JSON response.');
    }

    /**
     * Track Order AWB
     */
    public function track_order($awb_number) {
        if (empty($this->api_token)) {
            return false;
        }

        $endpoint = add_query_arg(array('awb_number' => $awb_number), $this->api_base . '/order/track');

        $response = wp_remote_get($endpoint, array(
            'headers' => array(
                'Accept'        => 'application/json',
                'Authorization' => 'Bearer ' . $this->api_token,
            ),
            'timeout' => 20
        ));

        if (is_wp_error($response)) {
            return false;
        }

        return json_decode(wp_remote_retrieve_body($response), true);
    }
}
