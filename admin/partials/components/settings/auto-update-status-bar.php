<?php
/**
 * Auto Update Status Bar Component
 * Shows when the next auto updates are scheduled to run
 *
 * @package webchangedetector
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get auto update settings.
$auto_update_settings       = $this->admin->website_details['auto_update_settings'] ?? array();
$auto_update_checks_enabled = ! empty( $auto_update_settings['auto_update_checks_enabled'] ) &&
	( true === $auto_update_settings['auto_update_checks_enabled'] ||
	'1' === $auto_update_settings['auto_update_checks_enabled'] ||
	1 === $auto_update_settings['auto_update_checks_enabled'] );

// Check if there are selected URLs.
$selected_urls_count = $group_and_urls['selected_urls_count'] ?? 0;

// Get the next scheduled auto-update time considering weekday settings.
// This will only return a time when auto-updates will actually run based on enabled weekdays.
$next_auto_update = \WebChangeDetector\WebChangeDetector_AutoUpdates::get_next_auto_update_time();

// Check enabled weekdays.
$enabled_weekdays = array();
$weekdays         = array( 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday' );
foreach ( $weekdays as $weekday ) {
	if ( ! empty( $auto_update_settings[ 'auto_update_checks_' . $weekday ] ) ) {
		$enabled_weekdays[] = ucfirst( $weekday );
	}
}

// Get timeframe settings (these are in UTC from API) and convert to WP site timezone.
$utc_from_time = $auto_update_settings['auto_update_checks_from'] ?? '00:00';
$utc_to_time   = $auto_update_settings['auto_update_checks_to'] ?? '23:59';

require_once WCD_PLUGIN_DIR . 'admin/class-webchangedetector-timezone-helper.php';
$site_from_time = \WebChangeDetector\WebChangeDetector_Timezone_Helper::utc_to_site_time( $utc_from_time );
$site_to_time   = \WebChangeDetector\WebChangeDetector_Timezone_Helper::utc_to_site_time( $utc_to_time );

// Check if there's an auto-update currently running.
$auto_updates_running = get_option( 'wcd_auto_updates_running' );
$pre_update_data      = get_option( 'wcd_pre_auto_update' );

// Determine status.
$status_class         = '';
$status_icon          = '';
$status_title         = '';
$status_message       = '';
$next_check_time      = '';
$next_check_date      = '';
$next_check_hint      = '';
$next_check_timestamp = 0;

if ( $auto_update_checks_enabled && $selected_urls_count > 0 ) {
	if ( $auto_updates_running || $pre_update_data ) {
		// Auto-updates currently running.
		$status_class    = 'wcd-status-running';
		$status_icon     = 'update spin';
		$status_title    = __( 'Auto-Update Checks', 'webchangedetector' );
		$status_message  = __( 'Checks in progress', 'webchangedetector' );
		$next_check_time = __( 'Running now...', 'webchangedetector' );
	} elseif ( $next_auto_update ) {
		// Auto-updates scheduled.
		$status_class = 'wcd-status-scheduled';
		$status_icon  = 'clock';
		$status_title = __( 'Auto-Update Checks', 'webchangedetector' );

		if ( $next_auto_update <= time() ) {
			// The scheduled cron time is in the past, so WP-Cron has not run it yet. No countdown:
			// human_time_diff() is absolute and would read "in 1 month". The run gate re-checks
			// weekday and window when cron fires, so promise nothing beyond that.
			$status_message  = __( 'Next check', 'webchangedetector' );
			$next_check_time = __( 'Overdue', 'webchangedetector' );
			$next_check_hint = __( 'Starts with the next WP-Cron run inside your active days and time window.', 'webchangedetector' );
		} else {
			// Use time() instead of current_time('timestamp') to avoid discouraged usage and get the current Unix timestamp.
			$status_message       = __( 'Next check in', 'webchangedetector' );
			$next_check_time      = human_time_diff( time(), $next_auto_update );
			$next_check_timestamp = $next_auto_update;
		}
	} else {
		// Check if auto-updates were checked recently (within last 24 hours).
		$last_check_time = get_option( 'wcd_last_auto_update_check_time' );

		if ( $last_check_time && $last_check_time > ( time() - 24 * HOUR_IN_SECONDS ) ) {
			// Auto-updates were checked recently - all up to date.
			$status_class   = 'wcd-status-complete';
			$status_icon    = 'yes-alt';
			$status_title   = __( 'Auto-Update Checks', 'webchangedetector' );
			$status_message = __( 'Last check', 'webchangedetector' );

			// Show when last check was.
			$time_since      = human_time_diff( $last_check_time, time() );
			$next_check_time = sprintf(
				/* translators: %s: time since last check (e.g., "2 hours ago") */
				__( '%s ago - All up to date', 'webchangedetector' ),
				$time_since
			);
			$next_check_timestamp = $last_check_time;
		} else {
			// No auto-updates scheduled - either because wp_version_check is not scheduled
			// or because no enabled weekdays match upcoming checks.
			$status_class   = 'wcd-status-inactive';
			$status_icon    = 'warning';
			$status_title   = __( 'Auto-Update Checks', 'webchangedetector' );
			$status_message = __( 'Not scheduled', 'webchangedetector' );

			// Check if wp_version_check is scheduled at all. On a multisite
			// sub-site this routes through the main-site context (orchestrator).
			$wp_check  = \WebChangeDetector\WebChangeDetector_AutoUpdates::get_orchestrator_cron_time( 'wp_version_check' );
			$wcd_check = \WebChangeDetector\WebChangeDetector_AutoUpdates::get_orchestrator_cron_time( 'wcd_wp_version_check' );
			if ( ! $wp_check && ! $wcd_check ) {
				$next_check_time = __( 'WordPress auto-updates disabled', 'webchangedetector' );
			} elseif ( empty( $enabled_weekdays ) ) {
				$next_check_time = __( 'No weekdays enabled', 'webchangedetector' );
			} else {
				$next_check_time = __( 'No checks match enabled days/times', 'webchangedetector' );
			}
		}
	}
} elseif ( ! $auto_update_checks_enabled ) {
	// Auto-update checks disabled.
	$status_class    = 'wcd-status-disabled';
	$status_icon     = 'dismiss';
	$status_title    = __( 'Auto-Update Checks', 'webchangedetector' );
	$status_message  = __( 'Disabled', 'webchangedetector' );
	$next_check_time = __( 'Enable in settings below', 'webchangedetector' );
} else {
	// No URLs selected.
	$status_class    = 'wcd-status-no-urls';
	$status_icon     = 'info';
	$status_title    = __( 'Auto-Update Checks', 'webchangedetector' );
	$status_message  = __( 'No URLs selected', 'webchangedetector' );
	$next_check_time = __( 'Select URLs below', 'webchangedetector' );
}

?>
<div class="wcd-settings-card wcd-monitoring-status-card <?php echo esc_attr( $status_class ); ?>">
	<div class="wcd-monitoring-status-header">
		<h3><span class="dashicons dashicons-<?php echo esc_attr( $status_icon ); ?>"></span> <?php echo esc_html( $status_title ); ?></h3>
	</div>
	<div class="wcd-monitoring-status-content">
		<div class="wcd-next-check-container">
			<div class="wcd-status-label"><?php echo esc_html( $status_message ); ?></div>
			<div class="wcd-status-value"><?php echo esc_html( $next_check_time ); ?></div>
			<?php if ( $next_check_timestamp ) : ?>
				<div class="wcd-status-date wcd-local-date" data-date="<?php echo esc_attr( $next_check_timestamp ); ?>"></div>
			<?php endif; ?>
			<?php if ( $next_check_hint ) : ?>
				<div class="wcd-status-date"><?php echo esc_html( $next_check_hint ); ?></div>
			<?php endif; ?>
		</div>
		<?php if ( $auto_update_checks_enabled && $selected_urls_count > 0 ) : ?>
		<div class="wcd-monitoring-stats">
			<div class="wcd-stat-item">
				<span class="wcd-stat-label"><?php esc_html_e( 'Selected URLs', 'webchangedetector' ); ?></span>
				<span class="wcd-stat-value"><?php echo esc_html( $selected_urls_count ); ?></span>
			</div>
			<div class="wcd-stat-item">
				<span class="wcd-stat-label"><?php esc_html_e( 'Active Days', 'webchangedetector' ); ?></span>
				<span class="wcd-stat-value"><?php echo count( $enabled_weekdays ); ?>/7</span>
			</div>
			<div class="wcd-stat-item">
				<span class="wcd-stat-label"><?php esc_html_e( 'Time Window', 'webchangedetector' ); ?></span>
				<span class="wcd-stat-value"><?php echo esc_html( $site_from_time . ' - ' . $site_to_time ); ?></span>
			</div>
		</div>
		<?php endif; ?>
	</div>
</div>