<?php

if (!defined('ABSPATH')) {
    exit;
}

class SIR_WooCommerce_Checker {

    public static function is_available(): bool {
        return class_exists('WooCommerce');
    }

    public static function check(): void {
        if (!self::is_available()) {
            add_action('admin_notices', array(__CLASS__, 'admin_notice_missing_woocommerce'));
            add_action('admin_init', function () {
                if (isset($_GET['activate']) && 'store-insight-reports/store-insight-reports.php' === $_GET['activate']) {
                    deactivate_plugins(plugin_basename(SIR_PLUGIN_FILE));
                    unset($_GET['activate']);
                }
            });
        }
    }

    public static function admin_notice_missing_woocommerce(): void {
        ?>
        <div class="notice notice-error">
            <p><?php _e('Store Insight Reports requires WooCommerce to be installed and active.', 'store-insight-reports'); ?></p>
        </div>
        <?php
    }
}
