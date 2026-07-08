<?php

if (!defined('ABSPATH')) {
    exit;
}

class SIR_Daily_Email_Report {

    public static function send(): void {
        if (!self::is_enabled()) {
            return;
        }

        $recipient = self::get_recipient();
        if (empty($recipient) || !is_email($recipient)) {
            return;
        }

        $last_sent = get_option('sir_daily_report_last_sent');
        $today = current_time('Y-m-d');
        if ($last_sent === $today) {
            return;
        }

        $report_data = self::get_last_7_days_data();
        if (empty($report_data['daily'])) {
            return;
        }

        $subject = __('Store Sales Report - Last 7 Days', 'store-insight-reports');
        $message = self::build_html_email($report_data);
        $headers = array('Content-Type: text/html; charset=UTF-8');

        wp_mail($recipient, $subject, $message, $headers);
        update_option('sir_daily_report_last_sent', $today);
    }

    private static function is_enabled(): bool {
        return 'yes' === get_option('sir_daily_report_enabled', 'no');
    }

    private static function get_recipient(): string {
        return (string) get_option('sir_daily_report_recipient', get_option('admin_email'));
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

    private static function build_html_email(array $report_data): string {
        $total_orders = 0;
        $total_revenue = 0.0;
        foreach ($report_data['daily'] as $day) {
            $total_orders += $day['orders'];
            $total_revenue += $day['revenue'];
        }

        $chart_rows = '';
        $max_bar_height = 120;
        foreach ($report_data['daily'] as $day) {
            $height_percentage = $report_data['max_revenue'] > 0 ? round(($day['revenue'] / $report_data['max_revenue']) * 100) : 0;
            $bar_height = max(1, (int) round($height_percentage / 100 * $max_bar_height));
            $chart_rows .= sprintf(
                '<td style="vertical-align:bottom;text-align:center;padding:8px 6px;font-family:Arial,sans-serif;">
                    <div style="display:inline-block;vertical-align:bottom;text-align:center;">
                        <div style="background:#2271b1;width:28px;height:%dpx;border-radius:3px 3px 0 0;"></div>
                    </div>
                    <div style="font-size:11px;color:#333;margin-top:6px;font-family:Arial,sans-serif;">%s</div>
                    <div style="font-size:10px;color:#666;font-family:Arial,sans-serif;">$%s</div>
                </td>',
                $bar_height,
                esc_html($day['label']),
                number_format($day['revenue'], 2, '.', '')
            );
        }

        return '
        <html>
        <body style="margin:0;padding:0;background:#f5f5f5;font-family:Arial,sans-serif;">
            <table width="100%%" cellpadding="0" cellspacing="0" border="0" style="background:#f5f5f5;padding:20px 0;">
                <tr>
                    <td align="center">
                        <table width="600" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                            <tr>
                                <td style="background:#2271b1;padding:24px 32px;color:#ffffff;">
                                    <h1 style="margin:0;font-size:22px;font-weight:600;">Store Insight Reports</h1>
                                    <p style="margin:4px 0 0;opacity:0.9;font-size:13px;">Daily Sales Summary - Last 7 Days</p>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:24px 32px;">
                                    <table width="100%%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:24px;">
                                        <tr>
                                            <td width="50%%" style="padding:16px;background:#f0f6ff;border-radius:6px;">
                                                <div style="font-size:12px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Total Orders</div>
                                                <div style="font-size:24px;font-weight:700;color:#2271b1;margin-top:6px;">' . esc_html($total_orders) . '</div>
                                            </td>
                                            <td width="16px"></td>
                                            <td width="50%%" style="padding:16px;background:#f0fff4;border-radius:6px;">
                                                <div style="font-size:12px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Total Revenue</div>
                                                <div style="font-size:24px;font-weight:700;color:#2271b1;margin-top:6px;">$' . number_format($total_revenue, 2, '.', '') . '</div>
                                            </td>
                                        </tr>
                                    </table>
                                    <table width="100%%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #eee;padding-top:20px;">
                                        <tr>
                                            <td style="font-size:14px;font-weight:600;color:#333;margin-bottom:12px;display:block;">Sales Trend (Last 7 Days)</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <table cellpadding="0" cellspacing="4" border="0" style="background:#fafafa;border:1px solid #eee;border-radius:6px;">
                                                    <tr>
                                                        ' . $chart_rows . '
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:16px 32px;background:#f9f9f9;text-align:center;color:#888;font-size:12px;border-top:1px solid #eee;">
                                    Report generated on ' . esc_html(date_i18n(get_option('date_format') . ' ' . get_option('time_format'))) . '
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </body>
        </html>';
    }
}
