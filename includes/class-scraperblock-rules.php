<?php
/**
 * Core settings and user-agent rules.
 *
 * @package ScraperBlock
 */

defined( 'ABSPATH' ) || exit;

class ScraperBlock_Rules {
	public const SETTINGS_OPTION = 'scraperblock_settings';
	public const LOG_OPTION      = 'scraperblock_logs';

	public static function get_default_settings(): array {
		return array(
			'protection_enabled'        => 'yes',
			'enable_robots_blocking'    => 'yes',
			'enable_htaccess_blocking'  => 'no',
			'enable_meta_noai'          => 'yes',
			'enable_per_page_control'   => 'yes',
			'enable_rate_limit'         => 'yes',
			'requests_per_minute'       => 60,
			'custom_user_agents'        => '',
			'protect_rest_api'          => 'yes',
			'block_empty_user_agent'    => 'yes',
			'allow_ai_search_bots'      => 'no',
			'allowed_bot_categories'    => array(),
			'allowed_ips'               => '',
		);
	}

	/** Most IPs the free safe list accepts. */
	public const MAX_ALLOWED_IPS = 10;

	/**
	 * Parse a pasted list of IPs (one per line or comma separated) into valid, unique addresses.
	 *
	 * @return string[]
	 */
	public static function parse_ip_list( string $raw, int $max = 0 ): array {
		$parts = preg_split( '/[\s,]+/', $raw );
		if ( ! is_array( $parts ) ) {
			return array();
		}
		$ips = array();
		foreach ( $parts as $part ) {
			$part = trim( $part );
			if ( '' !== $part && filter_var( $part, FILTER_VALIDATE_IP ) ) {
				$ips[] = $part;
			}
		}
		$ips = array_values( array_unique( $ips ) );
		return $max > 0 ? array_slice( $ips, 0, $max ) : $ips;
	}

	/**
	 * IPs that are never blocked or rate limited.
	 *
	 * @return string[]
	 */
	public function get_allowed_ips( array $settings ): array {
		return self::parse_ip_list( (string) ( $settings['allowed_ips'] ?? '' ), self::MAX_ALLOWED_IPS );
	}

	public function is_ip_allowed( string $ip, array $settings ): bool {
		return '' !== $ip && in_array( $ip, $this->get_allowed_ips( $settings ), true );
	}

	/**
	 * AI search and assistant bots. They fetch pages to answer users (and cite
	 * the store) rather than to train models, so they can be allowed separately.
	 */
	public const AI_SEARCH_BOTS = array( 'OAI-SearchBot', 'ChatGPT-User', 'PerplexityBot', 'Perplexity-User', 'MistralAI-User', 'Claude-User', 'Claude-SearchBot', 'DuckAssistBot' );

	public function get_settings(): array {
		return array_merge(
			self::get_default_settings(),
			(array) get_option( self::SETTINGS_OPTION, array() )
		);
	}


	public function get_bot_blocklist(): array {
		return array(
			'GPTBot', 'ChatGPT-User', 'Google-Extended', 'CCBot', 'ClaudeBot', 'Claude-Web',
			'anthropic-ai', 'PerplexityBot', 'Perplexity-User', 'Bytespider', 'TikTokSpider',
			'Amazonbot', 'Applebot-Extended', 'Meta-ExternalAgent', 'Meta-ExternalFetcher',
			'ImagesiftBot', 'Diffbot', 'AI2Bot', 'OAI-SearchBot', 'YouBot',
			'SemrushBot', 'AhrefsBot', 'MJ12bot', 'DotBot', 'BLEXBot', 'YandexBot',
			'Baiduspider', 'Sogou', 'PetalBot', 'MegaIndex', 'Seekport',
			'TurnitinBot', 'PetalSearchBot', 'DataForSeoBot', 'omgili', 'ZoominfoBot',
			'Exabot', 'Scrapy', 'python-requests', 'Go-http-client', 'curl/', 'Wget/',
			'HeadlessChrome', 'PhantomJS', 'Puppeteer', 'facebookexternalhit', 'ia_archiver',
			'archive.org_bot', 'Slackbot-LinkExpanding', 'Discordbot', 'LinkedInBot', 'Qwantify',
			'cohere-ai', 'cohere-training-data-crawler', 'MeltwaterNews', 'Meltwater',
			'DomainStatsBot', 'WellKnownBot', 'Neevabot', 'MistralAI-User',
			// Scripting libraries and older command-line / crawler frameworks.
			'libwww-perl', 'lwp-request', 'Python-urllib', 'python-httpx', 'aiohttp', 'Java/',
			'Apache-HttpClient', 'Apache-HttpAsyncClient', 'Jakarta Commons-HttpClient', 'Mechanize',
			'Nutch', 'heritrix', 'GuzzleHttp', 'node-fetch', 'axios/', 'PycURL', 'libcurl', 'jsoup',
			'colly', 'HTTPie', 'CasperJS', 'SlimerJS',
			// Site copiers and offline browsers.
			'HTTrack', 'WebCopier', 'WebZIP', 'Teleport', 'Offline Explorer', 'SiteSucker',
			'WebStripper', 'WebReaper', 'Cyotek', 'SiteSnagger', 'WebAuto', 'BackStreet',
			// Email and data harvesters.
			'EmailCollector', 'EmailSiphon', 'EmailWolf', 'ExtractorPro', 'CherryPicker',
			// More scrapers, AI training crawlers and tools.
			'FacebookBot', 'Timpibot', 'PanguBot', 'ICC-Crawler', 'img2dataset', 'Kangaroo Bot', 'ChatGLM-Spider', 'Webzio-Extended', 'iaskspider', 'VelenPublicWebCrawler', 'Brightbot', 'Crawlspace', 'Ai2Bot-Dolma', 'Claude-User', 'Claude-SearchBot', 'DuckAssistBot',
			'Screaming Frog', 'SEOkicks', 'SISTRIX', 'serpstatbot', 'Rogerbot', 'Barkrowler', 'LinkpadBot', 'SearchmetricsBot', 'BacklinkCrawler', 'Dataprovider', 'SeznamBot', 'coccocbot', 'AspiegelBot', 'Mail.RU_Bot',
			'Typhoeus', 'Faraday', 'RestSharp', 'Mojolicious', 'newspaper/', 'NetAnts', 'NetZIP', 'WebWhacker', 'Xaldon', 'Mass Downloader', 'Net Vampire', 'MIDown', 'Web Image Collector', 'PageNest', 'BlackWidow', 'Mediatoolkitbot', 'Spinn3r', 'PiplBot', 'BrandVerity', 'SurveyBot', 'Grapeshot', 'MauiBot', 'Awario',
			// Browser strings that no real visitor sends any more but old scrapers still fake.
			'MSIE 5.', 'MSIE 6.', 'Mozilla/3.0', 'Mozilla/2.0',
		);
	}

	/**
	 * Built-in bot groups that can be allowed as a whole.
	 *
	 * AI training crawlers are deliberately not listed: they stay blocked, and
	 * AI search bots have their own switch (allow_ai_search_bots).
	 *
	 * @return array<string, array{label:string, description:string, bots:string[]}>
	 */
	public function get_bot_categories(): array {
		return array(
			'seo_tools'       => array(
				'label'       => __( 'SEO & marketing tools', 'windcodex-scraperblock' ),
				'description' => __( 'Backlink and keyword crawlers such as SemrushBot and AhrefsBot.', 'windcodex-scraperblock' ),
				'bots'        => array( 'SemrushBot', 'AhrefsBot', 'MJ12bot', 'DotBot', 'BLEXBot', 'MegaIndex', 'DataForSeoBot', 'DomainStatsBot', 'Screaming Frog', 'SEOkicks', 'SISTRIX', 'serpstatbot', 'Rogerbot', 'Barkrowler', 'LinkpadBot', 'SearchmetricsBot', 'BacklinkCrawler', 'Dataprovider' ),
			),
			'search_engines'  => array(
				'label'       => __( 'Regional search engines', 'windcodex-scraperblock' ),
				'description' => __( 'Yandex, Baidu, Sogou, Qwant and similar search engine crawlers.', 'windcodex-scraperblock' ),
				'bots'        => array( 'YandexBot', 'Baiduspider', 'Sogou', 'PetalBot', 'PetalSearchBot', 'Seekport', 'Exabot', 'Qwantify', 'Neevabot', 'SeznamBot', 'coccocbot', 'AspiegelBot', 'Mail.RU_Bot' ),
			),
			'social_previews' => array(
				'label'       => __( 'Social link previews', 'windcodex-scraperblock' ),
				'description' => __( 'Facebook, LinkedIn, Slack and Discord fetch your page to show a link preview when someone shares it.', 'windcodex-scraperblock' ),
				'bots'        => array( 'facebookexternalhit', 'Slackbot-LinkExpanding', 'Discordbot', 'LinkedInBot' ),
			),
			'archive'         => array(
				'label'       => __( 'Web archives', 'windcodex-scraperblock' ),
				'description' => __( 'Internet Archive crawlers that keep public copies of your pages.', 'windcodex-scraperblock' ),
				'bots'        => array( 'ia_archiver', 'archive.org_bot' ),
			),
			'http_clients'    => array(
				'label'       => __( 'Scripts, libraries & headless browsers', 'windcodex-scraperblock' ),
				'description' => __( 'curl, Wget, Python, Perl, Java and Go HTTP libraries, Scrapy and headless browsers. Allow only if you run your own scripts or monitors.', 'windcodex-scraperblock' ),
				'bots'        => array(
					'Scrapy', 'python-requests', 'Go-http-client', 'curl/', 'Wget/', 'HeadlessChrome', 'PhantomJS', 'Puppeteer',
					'libwww-perl', 'lwp-request', 'Python-urllib', 'python-httpx', 'aiohttp', 'Java/',
					'Apache-HttpClient', 'Apache-HttpAsyncClient', 'Jakarta Commons-HttpClient', 'Mechanize',
					'Nutch', 'heritrix', 'GuzzleHttp', 'node-fetch', 'axios/', 'PycURL', 'libcurl', 'jsoup',
					'colly', 'HTTPie', 'CasperJS', 'SlimerJS',
					'Typhoeus', 'Faraday', 'RestSharp', 'Mojolicious', 'newspaper/',
				),
			),
			'site_copiers'    => array(
				'label'       => __( 'Site copiers & offline browsers', 'windcodex-scraperblock' ),
				'description' => __( 'HTTrack, WebCopier, Teleport, Offline Explorer, SiteSucker and similar tools that download a whole site.', 'windcodex-scraperblock' ),
				'bots'        => array( 'HTTrack', 'WebCopier', 'WebZIP', 'Teleport', 'Offline Explorer', 'SiteSucker', 'WebStripper', 'WebReaper', 'Cyotek', 'SiteSnagger', 'WebAuto', 'BackStreet', 'NetAnts', 'NetZIP', 'WebWhacker', 'Xaldon', 'Mass Downloader', 'Net Vampire', 'MIDown', 'Web Image Collector', 'PageNest', 'BlackWidow' ),
			),
			'legacy_agents'   => array(
				'label'       => __( 'Outdated browser strings', 'windcodex-scraperblock' ),
				'description' => __( 'Internet Explorer 5 and 6 and Mozilla 2 and 3 identifiers. No real visitor uses these today, but old scrapers still pretend to.', 'windcodex-scraperblock' ),
				'bots'        => array( 'MSIE 5.', 'MSIE 6.', 'Mozilla/3.0', 'Mozilla/2.0' ),
			),
			'data_brokers'    => array(
				'label'       => __( 'Data brokers & monitoring', 'windcodex-scraperblock' ),
				'description' => __( 'Lead-data, email harvesting, media monitoring and plagiarism-checker crawlers.', 'windcodex-scraperblock' ),
				'bots'        => array( 'omgili', 'ZoominfoBot', 'TurnitinBot', 'MeltwaterNews', 'Meltwater', 'WellKnownBot', 'EmailCollector', 'EmailSiphon', 'EmailWolf', 'ExtractorPro', 'CherryPicker', 'Mediatoolkitbot', 'Spinn3r', 'PiplBot', 'BrandVerity', 'SurveyBot', 'Grapeshot', 'MauiBot', 'Awario' ),
			),
		);
	}

	/**
	 * Category keys the site owner has allowed.
	 *
	 * @return string[]
	 */
	public function get_allowed_categories( array $settings ): array {
		$allowed = $settings['allowed_bot_categories'] ?? array();
		if ( ! is_array( $allowed ) ) {
			return array();
		}
		return array_values( array_intersect( array_keys( $this->get_bot_categories() ), array_map( 'strval', $allowed ) ) );
	}

	/**
	 * Built-in bots that are blocked with the current settings.
	 */
	public function get_active_blocklist( array $settings ): array {
		$bots    = $this->get_bot_blocklist();
		$allowed = array();

		if ( ( $settings['allow_ai_search_bots'] ?? 'no' ) === 'yes' ) {
			$allowed = array_merge( $allowed, self::AI_SEARCH_BOTS );
		}

		$categories = $this->get_bot_categories();
		foreach ( $this->get_allowed_categories( $settings ) as $key ) {
			$allowed = array_merge( $allowed, $categories[ $key ]['bots'] );
		}

		if ( ! empty( $allowed ) ) {
			$bots = array_values( array_diff( $bots, $allowed ) );
		}
		return $bots;
	}

	public function get_custom_user_agents( array $settings ): array {
		$raw = isset( $settings['custom_user_agents'] ) ? (string) $settings['custom_user_agents'] : '';
		if ( '' === trim( $raw ) ) {
			return array();
		}

		$rows = preg_split( '/\R+/', $raw );
		if ( ! is_array( $rows ) ) {
			return array();
		}

		$agents = array();
		foreach ( $rows as $row ) {
			$row = trim( sanitize_text_field( $row ) );
			if ( '' !== $row ) {
				$agents[] = $row;
			}
		}

		return array_values( array_unique( $agents ) );
	}

	public function is_blocked_user_agent( string $ua, array $settings ): bool {
		$ua = trim( $ua );
		if ( '' === $ua ) {
			// Browsers always send a user agent. Old scrapers often send none.
			return ( $settings['block_empty_user_agent'] ?? 'yes' ) === 'yes';
		}

		$blocklist = array_merge( $this->get_active_blocklist( $settings ), $this->get_custom_user_agents( $settings ) );
		foreach ( $blocklist as $needle ) {
			if ( '' !== $needle && false !== stripos( $ua, $needle ) ) {
				return true;
			}
		}

		return false;
	}

	public function get_client_ip(): string {
		$keys = array( 'HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR' );
		foreach ( $keys as $key ) {
			if ( empty( $_SERVER[ $key ] ) ) {
				continue;
			}
			$raw = sanitize_text_field( wp_unslash( (string) $_SERVER[ $key ] ) );
			$ip  = trim( explode( ',', $raw )[0] ?? '' );
			if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
				return $ip;
			}
		}
		return '';
	}
}






