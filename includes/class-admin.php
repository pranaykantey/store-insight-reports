<?php

if (!defined('ABSPATH')) {
    exit;
}

class SIR_Admin {

    private static $instance = null;

    public static function instance(): ?SIR_Admin {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        require_once SIR_PLUGIN_PATH . 'includes/class-settings-page.php';
        new SIR_Settings_Page();

        require_once SIR_PLUGIN_PATH . 'includes/class-daily-email-report.php';
        require_once SIR_PLUGIN_PATH . 'includes/class-csv-exporter.php';

        add_action('admin_enqueues_scripts', array($this, 'admin_assets'));
        add_action('sir_generate_weekly_reports', array($this, 'generate_weekly_reports'));
        add_action('sir_send_daily_report', array($this, 'send_daily_email_report'));
        add_action('admin_post_sir_download_csv', array('SIR_CSV_Exporter', 'download'));
    }

    public function admin_assets(string $hook): void {
        if ('woocommerce_page_store-insight-reports' !== $hook) {
            return;
        }

        wp_enqueue_style('sir-admin', SIR_PLUGIN_URL . 'assets/css/admin.css', array(), SIR_PLUGIN_VERSION);
        wp_enqueue_script('sir-admin', SIR_PLUGIN_URL . 'assets/js/admin.js', array('jquery'), SIR_PLUGIN_VERSION, true);
    }

    public function generate_weekly_reports(): void {
        if ('yes' !== get_option('sir_free_features_enabled', 'yes')) {
            return;
        }

        global $wpdb;
        $table = $wpdb->prefix . 'sir_reports';

        $from = date('Y-m-d', strtotime('-7 days'));
        $to = date('Y-m-d');

        $report_data = array(
            'period_from' => $from,
            'period_to' => $to,
            'orders_count' => $this->get_orders_count($from, $to),
            'revenue' => $this->get_revenue($from, $to),
        );

        $wpdb->insert(
            $table,
            array(
                'report_type' => 'weekly_sales',
                'status' => 'generated',
                'data' => wp_json_encode($report_data),
                'generated_at' => current_time('mysql'),
            ),
            array('%s', '%s', '%s', '%s')
        );
    }

    public function send_daily_email_report(): void {
        SIR_Daily_Email_Report::send();
    }

    private function get_orders_count(string $from, string $to): int {
        return (int) wc_get_orders(
            array(
                'limit' => -1,
                'date_created' => $from . '...' . $to,
                'return' => 'ids',
                'status' => array('wc-completed', 'wc-processing'),
            )
        );
    }

    private function get_revenue(string $from, string $to): float {
        $orders = wc_get_orders(
            array(
                'limit' => -1,
                'date_created' => $from . '...' . $to,
                'status' => array('wc-completed', 'wc-processing'),
            )
        );

        $revenue = 0.0;
        foreach ($orders as $order) {
            $revenue += (float) $order->get_total();
        }

        return $revenue;
    }
}
