<?php

namespace WPDesk\FlexibleCookies\Settings;

use FlexibleCookiesVendor\WPDesk\Notice\PermanentDismissibleNotice;

class CommerceLegalNotice {

	public function register(): void {
		// The notice library requires edit_posts to save the dismissal.
		if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_posts' ) || get_plugins( '/commerce-legal' ) ) {
			return;
		}

		$url = strpos( determine_locale(), 'pl' ) === 0
			? 'https://wpdesk.link/dowiedz-sie-wiecej-o-commerce-legal-cookies'
			: 'https://wpdesk.link/learn-more-about-commerce-legal-cookies';

		$content = sprintf(
			'<p><strong>%1$s</strong></p><p>%2$s</p><p><a href="%3$s" target="_blank" rel="noopener noreferrer">%4$s</a></p>',
			esc_html__( 'A cookie banner isn’t everything—keep your Privacy Policy compliant too', 'flexible-cookies' ),
			esc_html__( 'Cookie consent covers part of GDPR, but you also need valid legal docs. Try Commerce Legal—a free WooCommerce plugin with lawyer-drafted Privacy Policies and Store Terms, updated automatically.', 'flexible-cookies' ),
			esc_url( $url ),
			esc_html__( 'Learn more about Commerce Legal →', 'flexible-cookies' )
		);

		new PermanentDismissibleNotice( wp_kses_post( $content ), 'flexible_cookies_commerce_legal_notice', 'info' );
	}
}
