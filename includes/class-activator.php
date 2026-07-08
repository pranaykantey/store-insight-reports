<?php

if (!defined('ABSPATH')) {
    exit;
}

class SIR_Activator {

    public static function activate(): void {
        if (!current_user_can('activate_plugins')) {
            return;
        }

        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();
        $table_name = $wpdb->prefix . 'sir_reports';

        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            report_type varchar(100) NOT NULL,
            status varchar(50) NOT NULL DEFAULT 'pending',
            data longtext,
            generated_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY report_type (report_type),
            KEY status (status),
            KEY generated_at (generated_at)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);

        $version = get_option('sir_db_version');
        if (!$version) {
            add_option('sir_db_version', SIR_PLUGIN_VERSION);
        }

        $defaults = array(
            'sir_free_features_enabled' => 'yes',
            'sir_pro_features_enabled' => 'no',
            'sir_expiry_days' => '30',
            'sir_sender_email' => get_option('admin_email'),
            'sir_email_frequency' => 'weekly',
        );

        foreach ($defaults as $key => $value) {
            if (get_option($key) === false) {
                add_option($key, $value);
            }
        }

        $daily_defaults = array(
            'sir_daily_report_enabled' => 'no',
            'sir_daily_report_recipient' => get_option('admin_email'),
            'sir_daily_report_time' => '09:00',
        );

        foreach ($daily_defaults as $key => $value) {
            if (get_option($key) === false) {
                add_option($key, $value);
            }
        }

        if (!wp_next_scheduled('sir_generate_weekly_reports')) {
            wp_schedule_event(time(), 'weekly', 'sir_generate_weekly_reports');
        }

        add_option('sir_daily_report_last_sent', '');

        if (!wp_next_scheduled('sir_send_daily_report')) {
            wp_schedule_event(time(), 'daily', 'sir_send_daily_report');
        }
    }
}
