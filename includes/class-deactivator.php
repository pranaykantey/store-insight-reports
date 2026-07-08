<?php

if (!defined('ABSPATH')) {
    exit;
}

class SIR_Deactivator {

    public static function deactivate(): void {
        if (!current_user_can('activate_plugins')) {
            return;
        }

        $next = wp_next_scheduled('sir_generate_weekly_reports');
        if ($next) {
            wp_unschedule_event($next, 'sir_generate_weekly_reports');
        }

        $timestamp = wp_next_scheduled('sir_generate_weekly_reports');
        while ($timestamp) {
            wp_unschedule_event($timestamp, 'sir_generate_weekly_reports');
            $timestamp = wp_next_scheduled('sir_generate_weekly_reports');
        }

        $next = wp_next_scheduled('sir_send_daily_report');
        if ($next) {
            wp_unschedule_event($next, 'sir_send_daily_report');
        }

        $timestamp = wp_next_scheduled('sir_send_daily_report');
        while ($timestamp) {
            wp_unschedule_event($timestamp, 'sir_send_daily_report');
            $timestamp = wp_next_scheduled('sir_send_daily_report');
        }
    }
}
