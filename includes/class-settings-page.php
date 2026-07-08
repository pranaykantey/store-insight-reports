<?php

if (!defined('ABSPATH')) {
    exit;
}

class SIR_Settings_Page {

    private $hook_suffix;

    public function __construct() {
        add_action('admin_menu', array($this, 'add_menu'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    public function register_settings(): void {
        register_setting('sir_free_features_settings_group', 'sir_free_features_enabled');
        register_setting('sir_free_features_settings_group', 'sir_expiry_days');
        register_setting('sir_free_features_settings_group', 'sir_daily_report_enabled');
        register_setting('sir_free_features_settings_group', 'sir_daily_report_recipient');
        register_setting('sir_free_features_settings_group', 'sir_daily_report_time');
    }

    public function add_menu(): void {
        $this->hook_suffix = add_submenu_page(
            'woocommerce',
            __('Store Insight Reports', 'store-insight-reports'),
            __('Insight Reports', 'store-insight-reports'),
            'manage_woocommerce',
            'store-insight-reports',
            array($this, 'render_page')
        );
    }

    public function render_page(): void {
        $active_tab = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'free';
        ?>
        <div class="wrap">
            <h1><?php _e('Store Insight Reports', 'store-insight-reports'); ?></h1>

            <h2 class="nav-tab-wrapper">
                <a href="<?php echo esc_url(add_query_arg('tab', 'free', remove_query_arg('tab'))); ?>" class="nav-tab <?php echo ('free' === $active_tab ? 'nav-tab-active' : ''); ?>">
                    <?php _e('Free Features', 'store-insight-reports'); ?>
                </a>
                <a href="<?php echo esc_url(add_query_arg('tab', 'pro', remove_query_arg('tab'))); ?>" class="nav-tab <?php echo ('pro' === $active_tab ? 'nav-tab-active' : ''); ?>">
                    <?php _e('Pro Features', 'store-insight-reports'); ?>
                </a>
            </h2>

            <?php if ('free' === $active_tab) : ?>
                <?php $this->render_free_tab(); ?>
            <?php else : ?>
                <?php $this->render_pro_tab(); ?>
            <?php endif; ?>
        </div>
        <?php
    }

    private function render_free_tab(): void {
        $settings = get_option('sir_free_features_settings', array());
        ?>
        <form method="post" action="options.php">
            <?php settings_fields('sir_free_features_settings_group'); ?>
            <?php do_settings_sections('sir_free_features_settings_group'); ?>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php _e('Enable Free Reports', 'store-insight-reports'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="sir_free_features_enabled" value="yes" <?php checked(isset($settings['sir_free_features_enabled']) ? $settings['sir_free_features_enabled'] : get_option('sir_free_features_enabled', 'yes'), 'yes'); ?> />
                            <?php _e('Activate basic weekly sales reports.', 'store-insight-reports'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php _e('Report Expiry (Days)', 'store-insight-reports'); ?></th>
                    <td>
                        <input type="number" name="sir_expiry_days" value="<?php echo esc_attr($settings['sir_expiry_days'] ?? get_option('sir_expiry_days', '30')); ?>" class="small-text" min="1" />
                        <p class="description"><?php _e('Delete reports older than the specified number of days.', 'store-insight-reports'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php _e('Daily Email Report', 'store-insight-reports'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="sir_daily_report_enabled" value="yes" <?php checked('yes' === get_option('sir_daily_report_enabled', 'no'), 'yes'); ?> />
                            <?php _e('Enable daily sales report email.', 'store-insight-reports'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php _e('Recipient Email', 'store-insight-reports'); ?></th>
                    <td>
                        <input type="email" name="sir_daily_report_recipient" value="<?php echo esc_attr(get_option('sir_daily_report_recipient', get_option('admin_email'))); ?>" class="regular-text" required />
                        <p class="description"><?php _e('Email address that will receive the daily report.', 'store-insight-reports'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php _e('Report Time', 'store-insight-reports'); ?></th>
                    <td>
                        <select name="sir_daily_report_time" class="regular-text">
                            <?php
                            for ($hour = 0; $hour < 24; $hour++) {
                                $value = sprintf('%02d:00', $hour);
                                printf(
                                    '<option value="%s"%s>%s</option>',
                                    esc_attr($value),
                                    selected(get_option('sir_daily_report_time', '09:00'), $value, false),
                                    esc_html($value)
                                );
                            }
                            ?>
                        </select>
                        <p class="description"><?php _e('Daily report will be sent at the selected time (server time).', 'store-insight-reports'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php _e('Export Data', 'store-insight-reports'); ?></th>
                    <td>
                        <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin-post.php?action=sir_download_csv'), 'sir_download_csv')); ?>" class="button button-secondary">
                            <?php _e('Download CSV (Last 7 Days)', 'store-insight-reports'); ?>
                        </a>
                        <p class="description"><?php _e('Download a CSV file containing the last 7 days of sales data.', 'store-insight-reports'); ?></p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
        <?php
    }

    private function render_pro_tab(): void {
        $is_pro = defined('SIR_PRO_VERSION');
        ?>
        <div class="notice notice-info">
            <p><?php _e('Upgrade to Store Insight Reports Pro to unlock advanced analytics, custom report builder, CSV/PDF exports, user segmentation, and priority support.', 'store-insight-reports'); ?></p>
        </div>
        <?php if ($is_pro) : ?>
            <div class="notice notice-success inline">
                <p><?php _e('Pro is active.', 'store-insight-reports'); ?></p>
            </div>
            <form method="post" action="options.php">
                <?php settings_fields('sir_pro_features_settings_group'); ?>
                <?php do_settings_sections('sir_pro_features_settings_group'); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e('Enable Pro Reports', 'store-insight-reports'); ?></th>
                        <td>
                            <label>
                                <input type="checkbox" name="sir_pro_features_enabled" value="yes" <?php checked(isset($settings['sir_pro_features_enabled']) ? $settings['sir_pro_features_enabled'] : get_option('sir_pro_features_enabled', 'no'), 'yes'); ?> />
                                <?php _e('Activate advanced analytics and exports.', 'store-insight-reports'); ?>
                            </label>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        <?php else : ?>
            <p>
                <a href="https://example.com/store-insight-reports-pro" class="button button-primary button-hero" target="_blank" rel="noopener"><?php _e('Upgrade to Pro', 'store-insight-reports'); ?></a>
            </p>
        <?php endif; ?>
        <?php
    }
}
