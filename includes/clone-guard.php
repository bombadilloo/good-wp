<?php
/**
 * Clone guard: notices when the site runs under a new address (after an All-in-One WP Migration
 * import from the base, or a move from staging to live) and cleans up what must not be shared
 * between sites.
 *
 * On the first request under a new address it:
 * - deletes per-site secrets so the plugins that own them generate fresh ones
 *   (Rank Math's MCP sign-in secret, Elementor's connect key, WP Mail SMTP's encryption key);
 * - clears Elementor's generated CSS and its local Google Font copies (they contain the old domain);
 * - shows agency users a notice linking to the new-site checklist.
 *
 * All-in-One WP Migration already keeps the target site's own ai1wm_secret_key on import.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GOOD_WP_FINGERPRINT_OPTION', 'good_wp_site_fingerprint' );
define( 'GOOD_WP_CLONE_NOTICE_OPTION', 'good_wp_clone_notice' );
define( 'GOOD_WP_CHECKLIST_URL', 'https://github.com/bombadilloo/good-going-theme/blob/main/docs/new-site-checklist.md' );

/** Fingerprint of the current address. */
function good_wp_site_fingerprint() {
	return md5( untrailingslashit( home_url() ) );
}

/** Options holding per-site secrets that regenerate when missing. */
function good_wp_clone_secret_options() {
	return (array) apply_filters( 'good_wp_clone_secret_options', array(
		'mcp_jwt_secret',             // Rank Math MCP sign-in (JWT) secret.
		'elementor_connect_site_key', // Elementor notifications/connect key.
		'wp_mail_smtp_mail_key',      // WP Mail SMTP encryption key (no password is stored in the base).
	) );
}

add_action( 'init', function () {
	$stored  = get_option( GOOD_WP_FINGERPRINT_OPTION, '' );
	$current = good_wp_site_fingerprint();
	if ( $stored === $current ) {
		return;
	}

	update_option( GOOD_WP_FINGERPRINT_OPTION, $current, true );
	if ( '' === $stored ) {
		return; // First run on this site: just remember the address.
	}

	// New address: this is a copy (or a move). Reset per-site secrets.
	foreach ( good_wp_clone_secret_options() as $option ) {
		delete_option( $option );
	}

	// Elementor's generated CSS and its local copies of Google Fonts contain the old domain.
	// (Elementor's "Clear Files & Data" button doesn't clear the font copies, so both are done here.)
	if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	if ( class_exists( '\Elementor\Core\Files\Fonts\Google_Font' ) ) {
		\Elementor\Core\Files\Fonts\Google_Font::clear_cache();
	}

	update_option( GOOD_WP_CLONE_NOTICE_OPTION, untrailingslashit( home_url() ), false );
}, 1 );

// Notice for agency users until dismissed.
add_action( 'admin_notices', function () {
	$address = get_option( GOOD_WP_CLONE_NOTICE_OPTION, '' );
	if ( ! $address || ! good_wp_is_agency_user() ) {
		return;
	}
	$dismiss = wp_nonce_url( add_query_arg( 'good_wp_dismiss_clone_notice', 1 ), 'good_wp_dismiss_clone_notice' );
	printf(
		'<div class="notice notice-info"><p><strong>Good WP:</strong> siden kører nu på %1$s (kopieret eller flyttet). Hemmelige nøgler er nulstillet, og Elementors filer er ryddet. Gennemgå <a href="%2$s" target="_blank" rel="noopener">tjeklisten for nye kundesider</a>. <a href="%3$s">Skjul</a></p></div>',
		esc_html( $address ),
		esc_url( GOOD_WP_CHECKLIST_URL ),
		esc_url( $dismiss )
	);
} );

add_action( 'admin_init', function () {
	if ( isset( $_GET['good_wp_dismiss_clone_notice'] ) && good_wp_is_agency_user() && check_admin_referer( 'good_wp_dismiss_clone_notice' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		delete_option( GOOD_WP_CLONE_NOTICE_OPTION );
		wp_safe_redirect( remove_query_arg( array( 'good_wp_dismiss_clone_notice', '_wpnonce' ) ) );
		exit;
	}
} );
