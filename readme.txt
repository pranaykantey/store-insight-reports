=== Store Insight Reports ===
Contributors: pranaykantey
Tags: woocommerce, reports, sales, analytics, email, csv
Requires at least: 5.8
Tested up to: 8.5
Stable tag: 1.0.0
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Actionable store insights and sales reports for WooCommerce stores with Free and Pro feature tiers.

== Description ==

Store Insight Reports helps WooCommerce store owners track sales performance through automated daily email reports, weekly database logging, and CSV exports. The plugin provides a clean settings interface under the WooCommerce menu and requires WooCommerce to be active.

= Free Features =
* Daily sales summary email with a 7-day bar chart showing orders and revenue
* Weekly sales report generation and logging
* CSV export of the last 7 days of sales data
* Recipient email and report time settings
* WooCommerce dependency check and graceful deactivation

= Pro Features =
* Advanced analytics and custom report builder
* CSV/PDF exports
* User segmentation
* Priority support

== Installation ==

1. Upload the `store-insight-reports` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Ensure WooCommerce is installed and active.
4. Go to **WooCommerce > Insight Reports** to configure settings.

== Frequently Asked Questions ==

= Does this plugin require WooCommerce? =

Yes. Store Insight Reports requires WooCommerce to be installed and active. If WooCommerce is not active, the plugin will display an admin notice and attempt to deactivate itself.

= How do I enable the daily email report? =

Go to **WooCommerce > Insight Reports > Free Features**. Check **Enable daily sales report email**, set the **Recipient Email** to the address that should receive reports, select a **Report Time**, and save changes.

= Can I export sales data to CSV? =

Yes. Click the **Download CSV (Last 7 Days)** button on the Free Features settings page. The CSV includes Date, Day, Orders, and Revenue columns.

= Where can I see weekly sales logs? =

Weekly sales data is stored in the `{prefix}sir_reports` database table and can be accessed via the WordPress database administration tools.

= How do I enable Pro features? =

Visit the **Pro Features** tab in the settings page to learn more about upgrading. Once active, Pro settings will appear automatically if the `SIR_PRO_VERSION` constant is defined.

== Screenshots ==

1. Settings page under WooCommerce > Insight Reports showing Free Features tab with daily email options and CSV export button.
2. Daily sales email preview showing order totals, revenue, and a 7-day bar chart.

== Changelog ==

= 1.0.0 =
* Initial release with daily email reports, weekly report logging, CSV export, and WooCommerce dependency checks.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
