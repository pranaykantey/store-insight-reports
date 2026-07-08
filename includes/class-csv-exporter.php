<?php

if (!defined('ABSPATH')) {
    exit;
}

class SIR_CSV_Exporter {

    public static function download(): void {
        $nonce = isset($_GET['sir_csv_nonce']) ? sanitize_text_field($_GET['sir_csv_nonce']) : '';
        if (!wp_verify_nonce($nonce, 'sir_download_csv') || !current_user_can('manage_woocommerce')) {
            wp_die(__('Unauthorized access.', 'store-insight-reports'));
        }

        $data = self::get_last_7_days_data();
        if (empty($data)) {
            wp_die(__('No data available for export.', 'store-insight-reports'));
        }

        $filename = 'sales-report-' . current_time('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename=' . $filename);
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($output, array(__('Date', 'store-insight-reports'), __('Day', 'store-insight-reports'), __('Orders', 'store-insight-reports'), __('Revenue', 'store-insight-reports')));

        foreach ($data as $row) {
            fputcsv($output, array(
                $row['date'],
                $row['label'],
                $row['orders'],
                number_format($row['revenue'], 2, '.', ''),
            ));
        }

        fclose($output);
        exit;
    }

    private static function get_last_7_days_data(): array {
        $data = array();
        $max_revenue = 0;

        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime('-' . $i . ' days'));
            $from = $date . ' 00:00:00';
            $to = $date . ' 23:59:59';

            $orders = wc_get_orders(
                array(
                    'limit' => -1,
                    'date_created' => $from . '...' . $to,
                    'status' => array('wc-completed', 'wc-processing'),
                )
            );

            $revenue = 0.0;
            $count = 0;
            foreach ($orders as $order) {
                $revenue += (float) $order->get_total();
                $count++;
            }

            $data[] = array(
                'date' => $date,
                'label' => date_i18n('D', strtotime($date)),
                'orders' => $count,
                'revenue' => $revenue,
            );

            if ($revenue > $max_revenue) {
                $max_revenue = $revenue;
            }
        }

        return array('daily' => $data, 'max_revenue' => $max_revenue);
    }
}
