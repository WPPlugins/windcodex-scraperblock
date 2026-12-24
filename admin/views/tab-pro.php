<?php
/**
 * "Upgrade to Pro" tab. Information only: no Free feature is locked or limited.
 *
 * @package ScraperBlock
 */

defined( 'ABSPATH' ) || exit;

$scraperblock_promo_url = 'https://windcodex.com/product/woocommerce-bot-protection-plugin/?utm_source=plugin&utm_medium=pro-tab&utm_campaign=scraperblock';
$scraperblock_promo_cta = __( 'Get ScraperBlock PRO', 'windcodex-scraperblock' );

// Situation, what happens with Free, what Pro does.
$scraperblock_promo_cases = array(
	array( __( 'A bot hides behind a normal browser name', 'windcodex-scraperblock' ), __( 'It is only rate limited', 'windcodex-scraperblock' ), __( 'A hidden trap link catches it if it follows it', 'windcodex-scraperblock' ) ),
	array( __( 'Attacks come from one country or network', 'windcodex-scraperblock' ), __( 'Block by bot name only', 'windcodex-scraperblock' ), __( 'Block countries, IPs and ranges', 'windcodex-scraperblock' ) ),
	array( __( 'You need to show what was blocked', 'windcodex-scraperblock' ), __( 'The last 50 log entries', 'windcodex-scraperblock' ), __( 'Full history with CSV export', 'windcodex-scraperblock' ) ),
	array( __( 'Price bots hit your shop pages', 'windcodex-scraperblock' ), __( 'One rate limit for every page', 'windcodex-scraperblock' ), __( 'A stricter limit for catalog pages', 'windcodex-scraperblock' ) ),
	array( __( 'A scraper copies your articles page by page', 'windcodex-scraperblock' ), __( 'It reads the full text', 'windcodex-scraperblock' ), __( 'Guests get a preview, and bulk readers are blocked', 'windcodex-scraperblock' ) ),
);

// Group => feature => whether Free has it too. Pro has all of them.
$scraperblock_promo_compare = array(
	__( 'Blocking', 'windcodex-scraperblock' ) => array(
		__( '150+ bot signatures and your own', 'windcodex-scraperblock' ) => true,
		__( 'robots.txt, .htaccess and noai tags', 'windcodex-scraperblock' ) => true,
		__( 'Honeypot traps and decoy content', 'windcodex-scraperblock' ) => false,
		__( 'Country, IP and range blocking', 'windcodex-scraperblock' ) => false,
		__( 'Block scheduling', 'windcodex-scraperblock' ) => false,
		__( 'Bulk-access detection', 'windcodex-scraperblock' ) => false,
	),
	__( 'Content', 'windcodex-scraperblock' ) => array(
		__( 'Preview for guests, full text after login', 'windcodex-scraperblock' ) => false,
	),
	__( 'Store', 'windcodex-scraperblock' ) => array(
		__( 'Basic rate limiting', 'windcodex-scraperblock' ) => true,
		__( 'Stricter limit for WooCommerce catalog pages', 'windcodex-scraperblock' ) => false,
	),
	__( 'Reports', 'windcodex-scraperblock' ) => array(
		__( 'Last 50 blocked requests', 'windcodex-scraperblock' ) => true,
		__( 'Full log, 90-day charts and CSV export', 'windcodex-scraperblock' ) => false,
		__( 'Email alerts', 'windcodex-scraperblock' ) => false,
	),
);

$scraperblock_promo_faq = array(
	__( 'Do I lose my current settings?', 'windcodex-scraperblock' ) => __( 'No. PRO uses the same settings as the free plugin.', 'windcodex-scraperblock' ),
	__( 'Does the free plugin keep working?', 'windcodex-scraperblock' ) => __( 'Yes. Nothing in the free plugin is limited or time-bound.', 'windcodex-scraperblock' ),
	__( 'Will it block real visitors?', 'windcodex-scraperblock' ) => __( 'Signed-in users are not rate limited, and addresses on your whitelist are never blocked.', 'windcodex-scraperblock' ),
	__( 'Do I need an Apache server?', 'windcodex-scraperblock' ) => __( 'Only for .htaccess blocking. Everything else works on any server.', 'windcodex-scraperblock' ),
);

$scraperblock_promo_yes = '<span class="dashicons dashicons-yes-alt gg-pro-yes" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Yes', 'windcodex-scraperblock' ) . '</span>';
$scraperblock_promo_no  = '<span aria-hidden="true">&ndash;</span><span class="screen-reader-text">' . esc_html__( 'No', 'windcodex-scraperblock' ) . '</span>';
?>
<div class="gg-pro">

	<div class="gg-pro-card gg-pro-offer">
		<span class="gg-pro-offer-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/></svg></span>
		<div class="gg-pro-offer-body">
			<span class="gg-pro-eyebrow"><?php esc_html_e( 'New customer offer', 'windcodex-scraperblock' ); ?></span>
			<h4><?php esc_html_e( 'Take 20% off your first order', 'windcodex-scraperblock' ); ?></h4>
			<p><?php esc_html_e( 'Enter the code at checkout. One use for each customer. Not valid on sale items.', 'windcodex-scraperblock' ); ?></p>
		</div>
		<div class="gg-pro-offer-side">
			<div class="gg-pro-offer-code">
				<input type="text" id="gg-offer-code" readonly value="WELCOME20" aria-label="<?php esc_attr_e( 'Coupon code', 'windcodex-scraperblock' ); ?>">
				<button type="button" data-gg-offer-copy="#gg-offer-code" data-gg-offer-copied="<?php esc_attr_e( 'Copied', 'windcodex-scraperblock' ); ?>"><?php esc_html_e( 'Copy code', 'windcodex-scraperblock' ); ?></button>
			</div>
			<a class="gg-pro-btn" href="<?php echo esc_url( $scraperblock_promo_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $scraperblock_promo_cta ); ?></a>
		</div>
	</div>

	<div class="gg-pro-card gg-pro-hero">
		<div class="gg-pro-hero-text">
			<span class="gg-pro-eyebrow"><?php esc_html_e( 'ScraperBlock PRO', 'windcodex-scraperblock' ); ?></span>
			<h3><?php esc_html_e( 'Stop the bots that slip through', 'windcodex-scraperblock' ); ?></h3>
			<p class="gg-pro-muted gg-pro-lead"><?php esc_html_e( 'Add a content preview gate, bulk-access detection, traps and full reports to the protection you already have.', 'windcodex-scraperblock' ); ?></p>
			<p class="gg-pro-actions">
				<a class="gg-pro-btn" href="<?php echo esc_url( $scraperblock_promo_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $scraperblock_promo_cta ); ?></a>
				<a class="gg-pro-btn-light" href="#gg-pro-compare"><?php esc_html_e( 'See what\'s included', 'windcodex-scraperblock' ); ?></a>
			</p>
			<ul class="gg-pro-trust">
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.2 7.8-8 9-4.8-1.2-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></svg><?php esc_html_e( '14-day money-back guarantee', 'windcodex-scraperblock' ); ?></li>
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/></svg><?php esc_html_e( 'Priority email support', 'windcodex-scraperblock' ); ?></li>
			</ul>
		</div>
		<div class="gg-pro-hero-art" aria-hidden="true">
			<span class="gg-pro-stripe gg-pro-stripe-1"></span>
			<span class="gg-pro-stripe gg-pro-stripe-2"></span>
			<div class="gg-pro-window">
				<div class="gg-pro-window-bar"><i></i><i></i><i></i><strong><?php esc_html_e( 'Protection', 'windcodex-scraperblock' ); ?></strong><span><?php esc_html_e( 'Sample', 'windcodex-scraperblock' ); ?></span></div>
				<div class="gg-pro-rule"><span class="gg-pro-sq"><span class="dashicons dashicons-hidden"></span></span><span class="gg-pro-rule-text"><strong><?php esc_html_e( 'Honeypot trap', 'windcodex-scraperblock' ); ?></strong><span><?php esc_html_e( 'Followers are blocked for 1 hour', 'windcodex-scraperblock' ); ?></span></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Active', 'windcodex-scraperblock' ); ?></span></div>
				<div class="gg-pro-rule"><span class="gg-pro-sq"><span class="dashicons dashicons-admin-site"></span></span><span class="gg-pro-rule-text"><strong><?php esc_html_e( 'Country blocking', 'windcodex-scraperblock' ); ?></strong><span><?php esc_html_e( 'Chosen countries are blocked', 'windcodex-scraperblock' ); ?></span></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Active', 'windcodex-scraperblock' ); ?></span></div>
				<div class="gg-pro-rule"><span class="gg-pro-sq"><span class="dashicons dashicons-store"></span></span><span class="gg-pro-rule-text"><strong><?php esc_html_e( 'Catalog rate limit', 'windcodex-scraperblock' ); ?></strong><span><?php esc_html_e( 'Stricter on shop pages', 'windcodex-scraperblock' ); ?></span></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Active', 'windcodex-scraperblock' ); ?></span></div>
				<div class="gg-pro-chart">
					<span><?php esc_html_e( 'Blocked this week', 'windcodex-scraperblock' ); ?></span>
					<div><b></b><b></b><b></b><b></b><b></b><b></b><b></b></div>
				</div>
			</div>
			<span class="gg-pro-float gg-pro-float-top"><span class="dashicons dashicons-shield"></span><?php esc_html_e( 'Runs on your site', 'windcodex-scraperblock' ); ?></span>
			<span class="gg-pro-float gg-pro-float-bottom"><span class="dashicons dashicons-yes"></span><span><strong><?php esc_html_e( 'Bot blocked', 'windcodex-scraperblock' ); ?></strong><?php esc_html_e( 'It followed the hidden link', 'windcodex-scraperblock' ); ?></span></span>
		</div>
	</div>

	<div class="gg-pro-grid gg-pro-grid-3">
		<div class="gg-pro-card gg-pro-point"><span class="gg-pro-ico"><span class="dashicons dashicons-hidden" aria-hidden="true"></span></span><div><strong><?php esc_html_e( 'Catch hidden bots', 'windcodex-scraperblock' ); ?></strong><span><?php esc_html_e( 'Traps for crawlers that ignore your rules', 'windcodex-scraperblock' ); ?></span></div></div>
		<div class="gg-pro-card gg-pro-point"><span class="gg-pro-ico"><span class="dashicons dashicons-admin-site" aria-hidden="true"></span></span><div><strong><?php esc_html_e( 'Block by place', 'windcodex-scraperblock' ); ?></strong><span><?php esc_html_e( 'Countries, IP addresses and ranges', 'windcodex-scraperblock' ); ?></span></div></div>
		<div class="gg-pro-card gg-pro-point"><span class="gg-pro-ico"><span class="dashicons dashicons-chart-bar" aria-hidden="true"></span></span><div><strong><?php esc_html_e( 'See the whole story', 'windcodex-scraperblock' ); ?></strong><span><?php esc_html_e( 'Full logs, charts and CSV export', 'windcodex-scraperblock' ); ?></span></div></div>
	</div>

	<div class="gg-pro-title">
		<span class="gg-pro-eyebrow"><?php esc_html_e( 'Before and after', 'windcodex-scraperblock' ); ?></span>
		<h3><?php esc_html_e( 'Block more than just bot names', 'windcodex-scraperblock' ); ?></h3>
	</div>
	<div class="gg-pro-card gg-pro-cases">
		<table>
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Your situation', 'windcodex-scraperblock' ); ?></th>
					<th scope="col"><?php esc_html_e( 'With Free', 'windcodex-scraperblock' ); ?></th>
					<th scope="col"><?php esc_html_e( 'With PRO', 'windcodex-scraperblock' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $scraperblock_promo_cases as $scraperblock_promo_case ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $scraperblock_promo_case[0] ); ?></th>
						<td data-label="<?php esc_attr_e( 'With Free', 'windcodex-scraperblock' ); ?>"><?php echo esc_html( $scraperblock_promo_case[1] ); ?></td>
						<td data-label="<?php esc_attr_e( 'With PRO', 'windcodex-scraperblock' ); ?>"><?php echo esc_html( $scraperblock_promo_case[2] ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

	<div class="gg-pro-title">
		<span class="gg-pro-eyebrow"><?php esc_html_e( 'What you unlock', 'windcodex-scraperblock' ); ?></span>
		<h3><?php esc_html_e( 'More ways to stop scrapers', 'windcodex-scraperblock' ); ?></h3>
	</div>
	<div class="gg-pro-grid">
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-lock" aria-hidden="true"></span></span><?php esc_html_e( 'Content preview gate', 'windcodex-scraperblock' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( 'Guests read the start of a post, then log in for the rest. The rest is never sent to them.', 'windcodex-scraperblock' ); ?></p>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Guest', 'windcodex-scraperblock' ); ?></span><span class="gg-pro-tag gg-pro-bad"><?php esc_html_e( 'Preview', 'windcodex-scraperblock' ); ?></span></div>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Signed-in member', 'windcodex-scraperblock' ); ?></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Full post', 'windcodex-scraperblock' ); ?></span></div>
		</div>
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-performance" aria-hidden="true"></span></span><?php esc_html_e( 'Bulk-access detection', 'windcodex-scraperblock' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( 'Blocks a visitor who opens far more different pages than a person would.', 'windcodex-scraperblock' ); ?></p>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Normal reading', 'windcodex-scraperblock' ); ?></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Allowed', 'windcodex-scraperblock' ); ?></span></div>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Hundreds of pages in minutes', 'windcodex-scraperblock' ); ?></span><span class="gg-pro-tag gg-pro-bad"><?php esc_html_e( 'Blocked', 'windcodex-scraperblock' ); ?></span></div>
		</div>
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-hidden" aria-hidden="true"></span></span><?php esc_html_e( 'Honeypot traps', 'windcodex-scraperblock' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( 'A hidden link that only bots follow. Whoever follows it is blocked for an hour.', 'windcodex-scraperblock' ); ?></p>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Real visitor', 'windcodex-scraperblock' ); ?></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Never sees it', 'windcodex-scraperblock' ); ?></span></div>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Scraper', 'windcodex-scraperblock' ); ?></span><span class="gg-pro-tag gg-pro-bad"><?php esc_html_e( 'Blocked', 'windcodex-scraperblock' ); ?></span></div>
		</div>
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-admin-site" aria-hidden="true"></span></span><?php esc_html_e( 'Country and IP blocking', 'windcodex-scraperblock' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( 'Block countries, single addresses or whole ranges. Your whitelist always wins.', 'windcodex-scraperblock' ); ?></p>
			<span class="gg-pro-tag"><?php esc_html_e( 'China', 'windcodex-scraperblock' ); ?></span> <span class="gg-pro-tag"><?php esc_html_e( '203.0.113.10', 'windcodex-scraperblock' ); ?></span> <span class="gg-pro-tag"><?php esc_html_e( '198.51.100.0/24', 'windcodex-scraperblock' ); ?></span>
		</div>
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-randomize" aria-hidden="true"></span></span><?php esc_html_e( 'Decoy content', 'windcodex-scraperblock' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( 'Send matched bots decoy text instead of your real page.', 'windcodex-scraperblock' ); ?></p>
			<div class="gg-pro-line"><span><?php esc_html_e( 'A visitor gets', 'windcodex-scraperblock' ); ?></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Your page', 'windcodex-scraperblock' ); ?></span></div>
			<div class="gg-pro-line"><span><?php esc_html_e( 'A blocked bot gets', 'windcodex-scraperblock' ); ?></span><span class="gg-pro-tag gg-pro-bad"><?php esc_html_e( 'Decoy text', 'windcodex-scraperblock' ); ?></span></div>
		</div>
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-chart-bar" aria-hidden="true"></span></span><?php esc_html_e( 'Reports and alerts', 'windcodex-scraperblock' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( '7, 30 and 90 day trends, top reasons and countries, CSV export and email alerts. Sample data shown.', 'windcodex-scraperblock' ); ?></p>
			<div class="gg-pro-bars" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
		</div>
	</div>

	<div class="gg-pro-title" id="gg-pro-compare">
		<span class="gg-pro-eyebrow"><?php esc_html_e( 'Compare', 'windcodex-scraperblock' ); ?></span>
		<h3><?php esc_html_e( 'Free vs PRO, side by side', 'windcodex-scraperblock' ); ?></h3>
	</div>
	<div class="gg-pro-card gg-pro-compare">
		<table>
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Feature', 'windcodex-scraperblock' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Free', 'windcodex-scraperblock' ); ?><span class="gg-pro-plan"><?php esc_html_e( 'Your plan', 'windcodex-scraperblock' ); ?></span></th>
					<th scope="col"><?php esc_html_e( 'PRO', 'windcodex-scraperblock' ); ?><span class="gg-pro-plan"><?php esc_html_e( 'Recommended', 'windcodex-scraperblock' ); ?></span></th>
				</tr>
			</thead>
			<?php foreach ( $scraperblock_promo_compare as $scraperblock_promo_group => $scraperblock_promo_features ) : ?>
				<tbody>
					<tr class="gg-pro-group">
						<th scope="rowgroup" colspan="2"><?php echo esc_html( $scraperblock_promo_group ); ?></th>
						<td></td>
					</tr>
					<?php foreach ( $scraperblock_promo_features as $scraperblock_promo_feature => $scraperblock_promo_in_free ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $scraperblock_promo_feature ); ?></th>
							<td><?php echo $scraperblock_promo_in_free ? $scraperblock_promo_yes : $scraperblock_promo_no; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped parts. ?></td>
							<td><?php echo $scraperblock_promo_yes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped parts. ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			<?php endforeach; ?>
		</table>
	</div>

	<div class="gg-pro-title">
		<h3><?php esc_html_e( 'Questions before you buy', 'windcodex-scraperblock' ); ?></h3>
	</div>
	<div class="gg-pro-card gg-pro-faq">
		<?php $scraperblock_promo_first = true; ?>
		<?php foreach ( $scraperblock_promo_faq as $scraperblock_promo_question => $scraperblock_promo_answer ) : ?>
			<details<?php echo $scraperblock_promo_first ? ' open' : ''; ?>>
				<summary><?php echo esc_html( $scraperblock_promo_question ); ?></summary>
				<p class="gg-pro-muted"><?php echo esc_html( $scraperblock_promo_answer ); ?></p>
			</details>
			<?php $scraperblock_promo_first = false; ?>
		<?php endforeach; ?>
	</div>

	<div class="gg-pro-final">
		<span class="gg-pro-stripe gg-pro-stripe-1" aria-hidden="true"></span>
		<span class="gg-pro-stripe gg-pro-stripe-2" aria-hidden="true"></span>
		<div class="gg-pro-final-body">
			<h3><?php esc_html_e( 'Give scrapers a harder time.', 'windcodex-scraperblock' ); ?></h3>
			<p><?php esc_html_e( 'Your current settings move to PRO.', 'windcodex-scraperblock' ); ?></p>
			<ul class="gg-pro-trust">
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.2 7.8-8 9-4.8-1.2-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></svg><?php esc_html_e( '14-day money-back guarantee', 'windcodex-scraperblock' ); ?></li>
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/></svg><?php esc_html_e( 'Priority email support', 'windcodex-scraperblock' ); ?></li>
			</ul>
			<a class="gg-pro-btn-white" href="<?php echo esc_url( $scraperblock_promo_url ); ?>" target="_blank" rel="noopener"><svg class="gg-pro-hand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 14a8 8 0 0 1-8 8"/><path d="M18 11v-1a2 2 0 0 0-4 0"/><path d="M14 10V9a2 2 0 0 0-4 0v1"/><path d="M10 9.5V4a2 2 0 0 0-4 0v10"/><path d="M18 11a2 2 0 0 1 4 0v3a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.9-6-2.3l-3.6-3.6a2 2 0 0 1 2.8-2.8L7 15"/></svg><?php esc_html_e( 'Get started with PRO', 'windcodex-scraperblock' ); ?></a>
		</div>
	</div>
</div>
