<?php
/**
 * .htaccess rule management.
 *
 * @package ScraperBlock
 */

defined( 'ABSPATH' ) || exit;

class ScraperBlock_Htaccess {
	private const START = '# BEGIN ScraperBlock';
	private const END   = '# END ScraperBlock';

	public static function sync_rules( array $settings ): void {
		if ( ( $settings['enable_htaccess_blocking'] ?? 'no' ) !== 'yes' ) {
			self::remove_rules();
			return;
		}

		$home_path = trailingslashit( get_home_path() );
		$path = $home_path . '.htaccess';
		
		// Check if .htaccess exists and is writable
		if ( file_exists( $path ) ) {
			if ( ! wp_is_writable( $path ) ) {
				return;
			}
		} else {
			// Check if home directory is writable for creating .htaccess
			if ( ! wp_is_writable( $home_path ) ) {
				return;
			}
		}

		$rules = new ScraperBlock_Rules();
		$uas   = array_merge(
			$rules->get_active_blocklist( $settings ),
			$rules->get_custom_user_agents( $settings )
		);
		$uas   = array_values( array_unique( array_filter( array_map( 'trim', $uas ) ) ) );

		$block_empty = ( $settings['block_empty_user_agent'] ?? 'yes' ) === 'yes';

		// Without any conditions the RewriteRule would block every visitor.
		if ( empty( $uas ) && ! $block_empty ) {
			self::remove_rules();
			return;
		}

		$block = implode( PHP_EOL, self::build_block_lines( $uas, $rules->get_allowed_ips( $settings ), $block_empty ) );

		$current = file_exists( $path ) ? (string) file_get_contents( $path ) : '';
		$updated = self::replace_block( $current, $block );
		file_put_contents( $path, trim( $updated ) . PHP_EOL );
	}

	/**
	 * Build the .htaccess block for the given user agents.
	 *
	 * Conditions are joined with [OR] - without it Apache ANDs consecutive
	 * RewriteCond lines, so a request would have to match every bot at once.
	 *
	 * Safe IPs are added as negated conditions after the user-agent group, so
	 * they are ANDed with it and a safe IP is never matched. Behind a proxy
	 * REMOTE_ADDR is the proxy, so these conditions then have no effect.
	 *
	 * @param string[] $uas         User-agent substrings to block.
	 * @param string[] $safe_ips    IP addresses that must never be blocked.
	 * @param bool     $block_empty Also block requests that send no user agent.
	 * @return string[]
	 */
	public static function build_block_lines( array $uas, array $safe_ips = array(), bool $block_empty = false ): array {
		$lines    = array( self::START, '<IfModule mod_rewrite.c>', 'RewriteEngine On' );
		$patterns = array_map( array( __CLASS__, 'to_pattern' ), array_values( $uas ) );
		if ( $block_empty ) {
			$patterns[] = '^$';
		}
		$last = count( $patterns ) - 1;
		foreach ( $patterns as $i => $pattern ) {
			$lines[] = 'RewriteCond %{HTTP_USER_AGENT} ' . $pattern . ( $i < $last ? ' [NC,OR]' : ' [NC]' );
		}
		foreach ( $safe_ips as $ip ) {
			if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
				$lines[] = 'RewriteCond %{REMOTE_ADDR} !^' . preg_quote( $ip, '/' ) . '$';
			}
		}
		$lines[] = 'RewriteRule .* - [F,L]';
		$lines[] = '</IfModule>';
		$lines[] = self::END;
		return $lines;
	}

	/**
	 * Turn a user-agent substring into a safe RewriteCond pattern. Whitespace
	 * becomes \s because a literal space would end the pattern and break the
	 * whole .htaccess file.
	 */
	private static function to_pattern( string $ua ): string {
		return (string) preg_replace( '/\s+/', '\\s', preg_quote( $ua, '/' ) );
	}

	public static function remove_rules(): void {
		if ( ! function_exists( 'get_home_path' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}
		$path = trailingslashit( get_home_path() ) . '.htaccess';
		if ( ! file_exists( $path ) || ! wp_is_writable( $path ) ) {
			return;
		}

		$current = (string) file_get_contents( $path );
		$updated = self::replace_block( $current, '' );
		if ( $updated !== $current ) {
			file_put_contents( $path, trim( $updated ) . PHP_EOL );
		}
	}

	private static function replace_block( string $content, string $replacement ): string {
		$pattern = '/' . preg_quote( self::START, '/' ) . '.*?' . preg_quote( self::END, '/' ) . '\R?/s';
		$content = (string) preg_replace( $pattern, '', $content );
		if ( '' === $replacement ) {
			return trim( $content ) . PHP_EOL;
		}
		return trim( $content ) . PHP_EOL . PHP_EOL . $replacement . PHP_EOL;
	}
}
