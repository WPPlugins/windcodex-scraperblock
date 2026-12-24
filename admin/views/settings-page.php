<?php
/**
 * Settings page view.
 *
 * @package ScraperBlock
 */

defined( 'ABSPATH' ) || exit;

$scraperblock_tabs = array(
	'general' => array( __( 'General', 'windcodex-scraperblock' ), 'dashicons-admin-appearance' ),
	'bots' => array( __( 'Bots', 'windcodex-scraperblock' ), 'dashicons-visibility' ),
	'access' => array( __( 'Access & Limits', 'windcodex-scraperblock' ), 'dashicons-admin-generic' ),
	'logs' => array( __( 'Logs', 'windcodex-scraperblock' ), 'dashicons-list-view' ),
	'pro' => array( __( 'PRO Features', 'windcodex-scraperblock' ), 'dashicons-awards' ),
);
$scraperblock_active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( ! isset( $scraperblock_tabs[ $scraperblock_active_tab ] ) ) {
	$scraperblock_active_tab = 'general';
}
?>
<div class="gg-header-card">
	<div class="gg-header-card-inner">
		<div class="gg-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'options-general.php?page=scraperblock-settings' ) ); ?>"><?php esc_html_e( 'ScraperBlock', 'windcodex-scraperblock' ); ?></a>
			<span class="gg-breadcrumb-sep">/</span>
			<span id="gg-breadcrumb-current"><?php echo esc_html( $scraperblock_tabs[ $scraperblock_active_tab ][0] ); ?></span>
		</div>
		<div class="gg-help-wrap">
			<button type="button" class="gg-help-btn" id="gg-help-btn" aria-expanded="false" aria-haspopup="true" aria-controls="gg-help-dropdown">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6v13"/><path d="M12 6v13"/><path d="M21 6v13"/></svg>
				<?php esc_html_e( 'Help', 'windcodex-scraperblock' ); ?>
			</button>
			<div class="gg-help-dropdown" id="gg-help-dropdown" hidden>
				<div class="gg-help-head">
					<strong><?php esc_html_e( 'Need a hand?', 'windcodex-scraperblock' ); ?></strong>
					<span><?php esc_html_e( 'ScraperBlock help and links', 'windcodex-scraperblock' ); ?></span>
				</div>
				<a href="https://docs.windcodex.com/docs/scraperblock" target="_blank" rel="noopener" class="gg-help-item">
					<svg class="gg-help-item-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6v13"/><path d="M12 6v13"/><path d="M21 6v13"/></svg>
					<?php esc_html_e( 'Documentation', 'windcodex-scraperblock' ); ?>
					<svg class="gg-help-ext" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6"/><path d="M11 13l9-9"/><path d="M15 4h5v5"/></svg>
				</a>
				<a href="https://wordpress.org/support/plugin/windcodex-scraperblock/" target="_blank" rel="noopener" class="gg-help-item">
					<svg class="gg-help-item-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="9"/><path d="M15 15l3.35 3.35"/><path d="M9 15l-3.35 3.35"/><path d="M5.65 5.65l3.35 3.35"/><path d="M18.35 5.65l-3.35 3.35"/></svg>
					<?php esc_html_e( 'Support Forum', 'windcodex-scraperblock' ); ?>
					<svg class="gg-help-ext" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6"/><path d="M11 13l9-9"/><path d="M15 4h5v5"/></svg>
				</a>
				<a href="https://wordpress.org/support/plugin/windcodex-scraperblock/reviews/#new-post" target="_blank" rel="noopener" class="gg-help-item">
					<svg class="gg-help-item-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 17.75l-6.17 3.25l1.18-6.87l-5-4.87l6.9-1l3.09-6.26l3.09 6.26l6.9 1l-5 4.87l1.18 6.87z"/></svg>
					<?php esc_html_e( 'Submit a Review', 'windcodex-scraperblock' ); ?>
					<svg class="gg-help-ext" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6"/><path d="M11 13l9-9"/><path d="M15 4h5v5"/></svg>
				</a>
				<div class="gg-help-foot">
					<a href="#gg-pro" data-goto-tab="pro" class="gg-help-item">
						<?php esc_html_e( 'See PRO features', 'windcodex-scraperblock' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="wrap gg-wrap">
<?php do_action( 'scraperblock_before_settings' ); ?>
	<div class="gg-tabs-nav" role="tablist">
		<?php foreach ( $scraperblock_tabs as $scraperblock_tab_id => $scraperblock_tab ) : ?>
			<?php $scraperblock_is_active = $scraperblock_tab_id === $scraperblock_active_tab; ?>
			<button type="button" class="gg-tab-btn<?php echo $scraperblock_is_active ? ' gg-tab-active' : ''; ?>" data-tab="<?php echo esc_attr( $scraperblock_tab_id ); ?>" data-breadcrumb="<?php echo esc_attr( $scraperblock_tab[0] ); ?>" role="tab" aria-selected="<?php echo $scraperblock_is_active ? 'true' : 'false'; ?>"><span class="dashicons <?php echo esc_attr( $scraperblock_tab[1] ); ?>"></span><?php echo esc_html( $scraperblock_tab[0] ); ?></button>
		<?php endforeach; ?>
	</div>

	<form method="post" action="options.php" id="gg-settings-form">
		<?php settings_fields( 'scraperblock_settings_group' ); ?>

		<div class="gg-tab-panel<?php echo 'general' === $scraperblock_active_tab ? ' gg-tab-panel-active' : ''; ?>" data-panel="general">
			<?php
			if ( 'yes' === ( $settings['protection_enabled'] ?? 'yes' ) ) {
				$scraperblock_bar_lead = __( 'Bot protection is on.', 'windcodex-scraperblock' );
				if ( 'yes' === ( $settings['enable_rate_limit'] ?? 'yes' ) ) {
					/* translators: %s: requests per minute */
					$scraperblock_bar_text = sprintf( esc_html__( 'Visitors sending more than %s requests a minute are rate limited.', 'windcodex-scraperblock' ), '<b>' . esc_html( (string) (int) ( $settings['requests_per_minute'] ?? 60 ) ) . '</b>' );
				} else {
					$scraperblock_bar_text = esc_html__( 'Rate limiting is off.', 'windcodex-scraperblock' );
				}
			} else {
				$scraperblock_bar_lead = __( 'Bot protection is switched off.', 'windcodex-scraperblock' );
				$scraperblock_bar_text = esc_html__( 'Turn on Enable Protection to start blocking scrapers and unwanted bots.', 'windcodex-scraperblock' );
			}
			?>
			<div class="gg-info-bar">
				<span class="dashicons dashicons-info-outline"></span>
				<div>
					<strong><?php echo esc_html( $scraperblock_bar_lead ); ?></strong>
					<?php echo wp_kses( $scraperblock_bar_text, array( 'b' => array() ) ); ?>
				</div>
			</div>

			<div class="gg-card">
				<div class="gg-card-header">
					<div>
						<div class="gg-card-header-title"><?php esc_html_e( 'Protection', 'windcodex-scraperblock' ); ?></div>
						<div class="gg-card-header-sub"><?php esc_html_e( 'What gets checked on every request.', 'windcodex-scraperblock' ); ?></div>
					</div>
				</div>

				<div class="gg-form-row">
					<div class="gg-row-label"><div class="gg-row-title"><?php esc_html_e( 'Enable Protection', 'windcodex-scraperblock' ); ?></div><div class="gg-row-hint"><?php esc_html_e( 'Enable or disable all bot protection logic.', 'windcodex-scraperblock' ); ?></div></div>
					<div class="gg-row-body"><label class="gg-toggle-wrap"><input type="checkbox" name="scraperblock_settings[protection_enabled]" value="yes" class="gg-toggle-checkbox" <?php checked( $settings['protection_enabled'] ?? 'yes', 'yes' ); ?>><span class="gg-toggle-track"><span class="gg-toggle-thumb"></span></span></label></div>
				</div>

				<div class="gg-form-row">
					<div class="gg-row-label"><div class="gg-row-title"><?php esc_html_e( 'Protect REST API', 'windcodex-scraperblock' ); ?></div><div class="gg-row-hint"><?php esc_html_e( 'Apply the bot rules to /wp-json/ too. Without this, a blocked bot can still read your posts and pages as JSON. Signed-in users are not affected.', 'windcodex-scraperblock' ); ?></div></div>
					<div class="gg-row-body"><label class="gg-toggle-wrap"><input type="checkbox" name="scraperblock_settings[protect_rest_api]" value="yes" class="gg-toggle-checkbox" <?php checked( $settings['protect_rest_api'] ?? 'yes', 'yes' ); ?>><span class="gg-toggle-track"><span class="gg-toggle-thumb"></span></span></label></div>
				</div>

				<div class="gg-form-row">
					<div class="gg-row-label"><div class="gg-row-title"><?php esc_html_e( 'Block Empty User-Agent', 'windcodex-scraperblock' ); ?></div><div class="gg-row-hint"><?php esc_html_e( 'Block requests that send no user agent at all. Browsers always send one; many old scraping tools do not.', 'windcodex-scraperblock' ); ?></div></div>
					<div class="gg-row-body"><label class="gg-toggle-wrap"><input type="checkbox" name="scraperblock_settings[block_empty_user_agent]" value="yes" class="gg-toggle-checkbox" <?php checked( $settings['block_empty_user_agent'] ?? 'yes', 'yes' ); ?>><span class="gg-toggle-track"><span class="gg-toggle-thumb"></span></span></label></div>
				</div>
			</div>
			<div class="gg-card">
				<div class="gg-card-header">
					<div>
						<div class="gg-card-header-title"><?php esc_html_e( 'Signals to Crawlers', 'windcodex-scraperblock' ); ?></div>
						<div class="gg-card-header-sub"><?php esc_html_e( 'Rules and hints that crawlers and your server read.', 'windcodex-scraperblock' ); ?></div>
					</div>
				</div>

				<div class="gg-form-row">
					<div class="gg-row-label"><div class="gg-row-title"><?php esc_html_e( 'robots.txt Blocking', 'windcodex-scraperblock' ); ?></div><div class="gg-row-hint"><?php esc_html_e( 'Lightweight crawler guidance layer.', 'windcodex-scraperblock' ); ?></div></div>
					<div class="gg-row-body"><label class="gg-toggle-wrap"><input type="checkbox" name="scraperblock_settings[enable_robots_blocking]" value="yes" class="gg-toggle-checkbox" <?php checked( $settings['enable_robots_blocking'] ?? 'yes', 'yes' ); ?>><span class="gg-toggle-track"><span class="gg-toggle-thumb"></span></span></label></div>
				</div>

				<div class="gg-form-row">
					<div class="gg-row-label"><div class="gg-row-title"><?php esc_html_e( '.htaccess Blocking', 'windcodex-scraperblock' ); ?></div><div class="gg-row-hint"><?php esc_html_e( 'Strong server-level blocking (Apache only). Recommended if you use a page cache, because cached pages are served before WordPress can check the visitor.', 'windcodex-scraperblock' ); ?></div></div>
					<div class="gg-row-body"><label class="gg-toggle-wrap"><input type="checkbox" name="scraperblock_settings[enable_htaccess_blocking]" value="yes" class="gg-toggle-checkbox" <?php checked( $settings['enable_htaccess_blocking'] ?? 'no', 'yes' ); ?>><span class="gg-toggle-track"><span class="gg-toggle-thumb"></span></span></label></div>
				</div>

				<div class="gg-form-row">
					<div class="gg-row-label"><div class="gg-row-title"><?php esc_html_e( 'noai / Meta Tags', 'windcodex-scraperblock' ); ?></div><div class="gg-row-hint"><?php esc_html_e( 'Tells AI bots not to use your content for training.', 'windcodex-scraperblock' ); ?></div></div>
					<div class="gg-row-body"><label class="gg-toggle-wrap"><input type="checkbox" name="scraperblock_settings[enable_meta_noai]" value="yes" class="gg-toggle-checkbox" <?php checked( $settings['enable_meta_noai'] ?? 'yes', 'yes' ); ?>><span class="gg-toggle-track"><span class="gg-toggle-thumb"></span></span></label></div>
				</div>

				<div class="gg-form-row">
					<div class="gg-row-label"><div class="gg-row-title"><?php esc_html_e( 'Per-page Control', 'windcodex-scraperblock' ); ?></div><div class="gg-row-hint"><?php esc_html_e( 'Useful for public pages you want to allow.', 'windcodex-scraperblock' ); ?></div></div>
					<div class="gg-row-body"><label class="gg-toggle-wrap"><input type="checkbox" name="scraperblock_settings[enable_per_page_control]" value="yes" class="gg-toggle-checkbox" <?php checked( $settings['enable_per_page_control'] ?? 'yes', 'yes' ); ?>><span class="gg-toggle-track"><span class="gg-toggle-thumb"></span></span></label></div>
				</div>
			</div>
		</div>

		<div class="gg-tab-panel<?php echo 'bots' === $scraperblock_active_tab ? ' gg-tab-panel-active' : ''; ?>" data-panel="bots">
			<div class="gg-card">
				<div class="gg-card-header">
					<div>
						<div class="gg-card-header-title"><?php esc_html_e( 'Bots', 'windcodex-scraperblock' ); ?></div>
						<div class="gg-card-header-sub"><?php esc_html_e( 'Choose which bots are blocked.', 'windcodex-scraperblock' ); ?></div>
					</div>
				</div>

				<div class="gg-form-row">
					<div class="gg-row-label"><div class="gg-row-title"><?php esc_html_e( 'Allow AI Search Bots', 'windcodex-scraperblock' ); ?></div><div class="gg-row-hint"><?php esc_html_e( 'Let OAI-SearchBot, ChatGPT-User, Claude-User, Claude-SearchBot, PerplexityBot, Perplexity-User, DuckAssistBot and MistralAI-User read your pages so your store can appear in AI answers. AI training crawlers stay blocked.', 'windcodex-scraperblock' ); ?></div></div>
					<div class="gg-row-body"><label class="gg-toggle-wrap"><input type="checkbox" name="scraperblock_settings[allow_ai_search_bots]" value="yes" class="gg-toggle-checkbox" <?php checked( $settings['allow_ai_search_bots'] ?? 'no', 'yes' ); ?>><span class="gg-toggle-track"><span class="gg-toggle-thumb"></span></span></label></div>
				</div>

				<div class="gg-form-row">
					<div class="gg-row-label"><div class="gg-row-title"><?php esc_html_e( 'Allowed Bot Groups', 'windcodex-scraperblock' ); ?></div><div class="gg-row-hint"><?php esc_html_e( 'Tick a group to let those built-in bots through. Unticked groups stay blocked. AI training crawlers are always blocked.', 'windcodex-scraperblock' ); ?></div></div>
					<div class="gg-row-body">
						<div class="gg-cat-list">
							<?php foreach ( $bot_categories as $scraperblock_cat_key => $scraperblock_cat ) : ?>
								<label class="gg-cat-item">
									<input type="checkbox" name="scraperblock_settings[allowed_bot_categories][]" value="<?php echo esc_attr( $scraperblock_cat_key ); ?>" <?php checked( in_array( $scraperblock_cat_key, $allowed_categories, true ) ); ?>>
									<span class="gg-cat-text">
										<span class="gg-cat-title"><?php echo esc_html( $scraperblock_cat['label'] ); ?> <span class="gg-cat-count"><?php echo esc_html( sprintf( '(%d)', count( $scraperblock_cat['bots'] ) ) ); ?></span></span>
										<span class="gg-cat-desc"><?php echo esc_html( $scraperblock_cat['description'] ); ?></span>
									</span>
								</label>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<div class="gg-form-row gg-custom-ua-row">
					<div class="gg-row-label"><div class="gg-row-title"><?php esc_html_e( 'Custom User-agents', 'windcodex-scraperblock' ); ?></div><div class="gg-row-hint"><?php esc_html_e( 'Extend built-in blocklist with your own patterns.', 'windcodex-scraperblock' ); ?></div></div>
					<div class="gg-row-body">
						<textarea class="gg-input" name="scraperblock_settings[custom_user_agents]" rows="5" placeholder="<?php echo esc_attr( __( 'One bot signature per line', 'windcodex-scraperblock' ) ); ?>&#10;SomeBot&#10;python-requests&#10;curl/"><?php echo esc_textarea( (string) ( $settings['custom_user_agents'] ?? '' ) ); ?></textarea>
						<div class="gg-botlist-showcase">
							<div class="gg-botlist-card">
								<div class="gg-botlist-head">
									<div class="gg-botlist-title"><?php esc_html_e( 'Default Bot List', 'windcodex-scraperblock' ); ?></div>
									<div class="gg-botlist-sub"><?php echo esc_html( /* translators: %d: number of bot signatures */
									sprintf( __( 'Default list: %d signatures', 'windcodex-scraperblock' ), count( $default_bot_list ) ) ); ?></div>
								</div>
								<input type="text" class="gg-input gg-input-sm gg-botlist-search" data-botlist-filter="chips" placeholder="<?php esc_attr_e( 'Search bot signature...', 'windcodex-scraperblock' ); ?>">
								<div class="gg-botlist-chips">
									<?php foreach ( $default_bot_list as $scraperblock_bot_signature ) : ?>
										<span class="gg-bot-chip" data-bot-signature="<?php echo esc_attr( strtolower( (string) $scraperblock_bot_signature ) ); ?>"><?php echo esc_html( (string) $scraperblock_bot_signature ); ?></span>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="gg-tab-panel<?php echo 'access' === $scraperblock_active_tab ? ' gg-tab-panel-active' : ''; ?>" data-panel="access">
			<div class="gg-card">
				<div class="gg-card-header">
					<div>
						<div class="gg-card-header-title"><?php esc_html_e( 'Rate Limits', 'windcodex-scraperblock' ); ?></div>
						<div class="gg-card-header-sub"><?php esc_html_e( 'Stop visitors who read faster than a person.', 'windcodex-scraperblock' ); ?></div>
					</div>
				</div>

				<div class="gg-form-row gg-rate-limit-row">
					<div class="gg-row-label"><div class="gg-row-title"><?php esc_html_e( 'Basic Rate Limiting', 'windcodex-scraperblock' ); ?></div><div class="gg-row-hint"><?php esc_html_e( 'Helps reduce aggressive repeated hits.', 'windcodex-scraperblock' ); ?></div></div>
					<div class="gg-row-body gg-inline-fields">
						<label class="gg-toggle-wrap"><input type="checkbox" name="scraperblock_settings[enable_rate_limit]" value="yes" class="gg-toggle-checkbox" <?php checked( $settings['enable_rate_limit'] ?? 'yes', 'yes' ); ?>><span class="gg-toggle-track"><span class="gg-toggle-thumb"></span></span></label>
						<input type="number" min="1" class="gg-input gg-input-sm gg-rate-limit-input" name="scraperblock_settings[requests_per_minute]" value="<?php echo esc_attr( (string) ( $settings['requests_per_minute'] ?? 60 ) ); ?>">
						<span class="gg-inline-text"><?php esc_html_e( 'requests per minute', 'windcodex-scraperblock' ); ?></span>
						<div class="gg-field-hint"><?php esc_html_e( 'Recommended: 30-120. Lower = stricter.', 'windcodex-scraperblock' ); ?></div>
					</div>
				</div>
			</div>
			<div class="gg-card">
				<div class="gg-card-header">
					<div>
						<div class="gg-card-header-title"><?php esc_html_e( 'IP Addresses', 'windcodex-scraperblock' ); ?></div>
						<div class="gg-card-header-sub"><?php esc_html_e( 'Who is never blocked, and how addresses are detected.', 'windcodex-scraperblock' ); ?></div>
					</div>
				</div>

				<div class="gg-form-row">
					<div class="gg-row-label"><div class="gg-row-title"><?php esc_html_e( 'Never Block (Safe IPs)', 'windcodex-scraperblock' ); ?></div><div class="gg-row-hint"><?php esc_html_e( 'These IP addresses are never blocked or rate limited. Add your own IP and any uptime monitor so you cannot lock yourself out.', 'windcodex-scraperblock' ); ?></div></div>
					<div class="gg-row-body">
						<textarea class="gg-input" id="gg-allowed-ips" name="scraperblock_settings[allowed_ips]" rows="3" placeholder="<?php esc_attr_e( 'One IP address per line', 'windcodex-scraperblock' ); ?>"><?php echo esc_textarea( (string) ( $settings['allowed_ips'] ?? '' ) ); ?></textarea>
						<p class="gg-field-hint">
							<button type="button" class="button button-secondary" id="gg-add-my-ip"><?php esc_html_e( 'Add my IP', 'windcodex-scraperblock' ); ?></button>
							<?php
							echo esc_html(
								sprintf(
									/* translators: %d: maximum number of IPs. */
									__( 'Up to %d addresses.', 'windcodex-scraperblock' ),
									ScraperBlock_Rules::MAX_ALLOWED_IPS
								)
							);
							?>
						</p>
					</div>
				</div>

				<?php
				$scraperblock_remote = sanitize_text_field( wp_unslash( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) ) );
				$scraperblock_rules  = new ScraperBlock_Rules();
				$scraperblock_via    = ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) && filter_var( $scraperblock_remote, FILTER_VALIDATE_IP ) && ! $scraperblock_rules->is_proxy( $scraperblock_remote );
				?>
				<div class="gg-form-row">
					<div class="gg-row-label"><div class="gg-row-title"><?php esc_html_e( 'Trusted Proxies', 'windcodex-scraperblock' ); ?></div><div class="gg-row-hint"><?php esc_html_e( 'Only needed for a CDN or load balancer other than Cloudflare. One IP or range per line.', 'windcodex-scraperblock' ); ?></div></div>
					<div class="gg-row-body">
						<textarea class="gg-input" name="scraperblock_settings[trusted_proxies]" rows="3" placeholder="203.0.113.0/24"><?php echo esc_textarea( (string) ( $settings['trusted_proxies'] ?? '' ) ); ?></textarea>
						<p class="gg-field-hint">
							<?php
							/* translators: %s: IP address */
							echo esc_html( sprintf( __( 'Your IP as ScraperBlock sees it: %s', 'windcodex-scraperblock' ), $scraperblock_rules->get_client_ip() ) );
							?>
						</p>
						<?php if ( $scraperblock_via ) : ?>
							<p class="gg-field-hint"><strong>
								<?php
								/* translators: %s: IP address */
								echo esc_html( sprintf( __( 'This request came through %s. If that is your CDN or load balancer, add it here, or all visitors are counted as that one address.', 'windcodex-scraperblock' ), $scraperblock_remote ) );
								?>
							</strong></p>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>

		<div class="gg-footer-bar" id="gg-footer-bar" data-tab-visible="general,bots,access">
			<div class="gg-footer-left">
				<button type="button" id="gg-save-btn" class="gg-btn-primary">
					<span class="gg-btn-label"><?php esc_html_e( 'Save Settings', 'windcodex-scraperblock' ); ?></span>
				</button>
				<button type="button" id="gg-reset-btn" class="gg-btn-reset">
					<span class="gg-btn-label"><?php esc_html_e( 'Reset to Defaults', 'windcodex-scraperblock' ); ?></span>
				</button>
			</div>
			<div class="gg-toast" id="gg-toast" role="status" aria-live="polite" data-close="<?php esc_attr_e( 'Close', 'windcodex-scraperblock' ); ?>"></div>
		</div>
	</form>

	<div class="gg-tab-panel<?php echo 'pro' === $scraperblock_active_tab ? ' gg-tab-panel-active' : ''; ?>" data-panel="pro">
		<?php require __DIR__ . '/tab-pro.php'; ?>
	</div>

	<div class="gg-tab-panel<?php echo 'logs' === $scraperblock_active_tab ? ' gg-tab-panel-active' : ''; ?>" data-panel="logs">
		<?php
		$scraperblock_bar_n = count( (array) $logs );
		if ( $scraperblock_bar_n ) {
			/* translators: %s: number of logged requests */
			$scraperblock_bar_lead = sprintf( _n( '%s blocked request is in the log.', '%s blocked requests are in the log.', $scraperblock_bar_n, 'windcodex-scraperblock' ), number_format_i18n( $scraperblock_bar_n ) );
			$scraperblock_bar_text = esc_html__( 'The newest entries come first.', 'windcodex-scraperblock' );
		} else {
			$scraperblock_bar_lead = __( 'No blocked requests yet.', 'windcodex-scraperblock' );
			$scraperblock_bar_text = esc_html__( 'They appear here when ScraperBlock blocks one.', 'windcodex-scraperblock' );
		}
		?>
		<div class="gg-info-bar">
			<span class="dashicons dashicons-info-outline"></span>
			<div>
				<strong><?php echo esc_html( $scraperblock_bar_lead ); ?></strong>
				<?php echo wp_kses( $scraperblock_bar_text, array( 'b' => array() ) ); ?>
			</div>
		</div>

		<div class="gg-card">
			<div class="gg-card-header"><div><div class="gg-card-header-title"><?php esc_html_e( 'Basic Logs (last 50)', 'windcodex-scraperblock' ); ?></div><div class="gg-card-header-sub"><?php esc_html_e( 'Review recent blocked requests for quick verification and tuning.', 'windcodex-scraperblock' ); ?></div></div><div class="gg-card-header-actions"><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="scraperblock_clear_logs"><?php wp_nonce_field( 'scraperblock_clear_logs' ); ?><?php submit_button( __( 'Clear Logs', 'windcodex-scraperblock' ), 'secondary gg-btn-outline', 'submit', false ); ?></form></div></div>
			<div class="gg-row-body">
				<?php $scraperblock_cleared = filter_input( INPUT_GET, 'cleared', FILTER_SANITIZE_NUMBER_INT ); ?>
				<?php if ( ! empty( $scraperblock_cleared ) ) : ?>
					<div class="notice notice-success inline wc-notice"><p><?php esc_html_e( 'Logs cleared.', 'windcodex-scraperblock' ); ?></p></div>
				<?php endif; ?>
				<?php if ( empty( $logs ) ) : ?>
					<p class="gg-empty-logs-msg"><?php esc_html_e( 'No blocked requests yet - your site is clean or protection just started.', 'windcodex-scraperblock' ); ?></p>
				<?php else : ?>
					<table class="widefat striped">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Time', 'windcodex-scraperblock' ); ?></th>
								<th><?php esc_html_e( 'Bot / User Agent', 'windcodex-scraperblock' ); ?></th>
								<th><?php esc_html_e( 'IP Address', 'windcodex-scraperblock' ); ?></th>
								<th><?php esc_html_e( 'URL', 'windcodex-scraperblock' ); ?></th>
								<th><?php esc_html_e( 'Action', 'windcodex-scraperblock' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $logs as $scraperblock_row ) : ?>
								<?php
								$scraperblock_time_raw   = (string) ( $scraperblock_row['time'] ?? '' );
								$scraperblock_time_unix  = strtotime( $scraperblock_time_raw );
								$scraperblock_time_label = false !== $scraperblock_time_unix
									? sprintf(
										/* translators: %s: human-readable elapsed time (for example, "5 minutes"). */
										__( '%s ago', 'windcodex-scraperblock' ),
										human_time_diff( $scraperblock_time_unix, time() )
									)
									: $scraperblock_time_raw;
								$scraperblock_ua_label   = (string) ( $scraperblock_row['ua'] ?? '' );
								if ( '' === $scraperblock_ua_label ) {
									$scraperblock_ua_label = (string) ( $scraperblock_row['reason'] ?? '-' );
								}
								$scraperblock_action_label = (string) ( $scraperblock_row['action'] ?? 'blocked' );
								if ( 'deny' === $scraperblock_action_label ) {
									$scraperblock_action_label = 'blocked';
								}
								$scraperblock_action_label = ucwords( str_replace( '_', ' ', $scraperblock_action_label ) );
								?>
								<tr>
									<td class="gg-td-muted"><?php echo esc_html( $scraperblock_time_label ); ?></td>
									<td><?php echo esc_html( $scraperblock_ua_label ); ?></td>
									<td><?php echo esc_html( (string) ( $scraperblock_row['ip'] ?? '' ) ); ?></td>
									<td><?php echo esc_html( (string) ( $scraperblock_row['uri'] ?? '' ) ); ?></td>
									<td><span class="gg-chip gg-chip-deny"><?php echo esc_html( $scraperblock_action_label ); ?></span></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
				
			</div>
		</div>
	</div>

</div>


