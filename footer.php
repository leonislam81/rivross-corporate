<?php
/**
 * RIVROSS site footer.
 *
 * @package Rivross_Corporate
 */
?></main>
<footer class="site-footer" data-rivross-component="footer">
	<?php if ( ! is_home() && ! is_page( array( 'about-us', 'about', 'our-companies', 'contact-us', 'management', 'careers', 'news-media', 'events', 'real-estate', 'projects', 'services', 'travel-tourism', 'tea-business', 'terms-and-conditions', 'privacy-policy' ) ) && ! is_page_template( array( 'page-about-us.php', 'page-about.php', 'page-our-companies.php', 'page-contact-us.php', 'page-management.php', 'page-careers.php', 'page-news-media.php', 'page-events.php', 'page-real-estate.php', 'page-projects.php', 'page-services.php', 'page-travel-tourism.php', 'page-tea-business.php', 'page-legal.php' ) ) && ! is_post_type_archive( 'rivross_service' ) && ! is_singular( 'rivross_event' ) && ! is_singular( 'rivross_property' ) && ! is_singular( 'rivross_project' ) && ! is_singular( 'rivross_service' ) && ! is_singular( 'rivross_job' ) && ! is_singular( 'post' ) ) : ?>
	<section class="footer-cta">
		<div class="rivross-container rivross-container--wide footer-cta__inner">
			<div class="footer-cta__icon" aria-hidden="true"><?php echo rivross_icon( rivross_sanitize_icon_choice( get_theme_mod( 'rivross_footer_cta_icon', 'phone' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<div class="footer-cta__copy">
				<span class="rivross-eyebrow"><?php echo esc_html( get_theme_mod( 'rivross_footer_cta_eyebrow', __( 'Connect with RIVROSS', 'rivross-corporate' ) ) ); ?></span>
				<h2><?php echo esc_html( get_theme_mod( 'rivross_footer_cta_title', __( 'Looking for a business opportunity or professional service?', 'rivross-corporate' ) ) ); ?></h2>
				<p><?php echo esc_html( get_theme_mod( 'rivross_footer_cta_description', __( 'Connect with RIVROSS GROUP today.', 'rivross-corporate' ) ) ); ?></p>
			</div>
			<div class="footer-cta__actions">
				<a class="rivross-button" href="<?php echo esc_url( rivross_theme_link( get_theme_mod( 'rivross_footer_cta_primary_url', '#contact' ) ) ); ?>"><?php echo esc_html( get_theme_mod( 'rivross_footer_cta_primary_label', __( 'Send an Inquiry', 'rivross-corporate' ) ) ); ?> <?php echo rivross_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<a class="rivross-button rivross-button--outline" href="<?php echo esc_url( rivross_theme_link( get_theme_mod( 'rivross_footer_cta_secondary_url', '#contact' ) ) ); ?>"><?php echo esc_html( get_theme_mod( 'rivross_footer_cta_secondary_label', __( 'Contact Us', 'rivross-corporate' ) ) ); ?> <?php echo rivross_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<div class="footer-main">
		<div class="rivross-container rivross-container--wide footer-main__grid">
			<div class="footer-brand">
				<?php echo rivross_brand_logo_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( get_bloginfo( 'description' ) ) : ?>
					<p class="footer-brand__tagline"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
				<?php endif; ?>
				<p><?php echo esc_html( get_theme_mod( 'rivross_footer_description', __( 'A diversified business organization committed to delivering value through multiple sectors and creating opportunities for everyone.', 'rivross-corporate' ) ) ); ?></p>
				<?php
				$footer_socials = array();
				foreach ( array( 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'instagram' => 'Instagram' ) as $icon => $label ) {
					$url = trim( (string) get_theme_mod( 'rivross_social_' . $icon, '' ) );
					if ( '' !== $url && '#' !== $url ) {
						$footer_socials[ $icon ] = array( 'label' => $label, 'url' => $url );
					}
				}
				if ( ! empty( $footer_socials ) ) :
					?>
					<div class="footer-socials" aria-label="<?php esc_attr_e( 'Social media links', 'rivross-corporate' ); ?>">
						<?php foreach ( $footer_socials as $icon => $social ) : ?>
							<a href="<?php echo esc_url( $social['url'] ); ?>" aria-label="<?php echo esc_attr( $social['label'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo rivross_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="footer-column footer-quick-links">
				<h3><?php echo esc_html( get_theme_mod( 'rivross_footer_quick_links_title', __( 'Quick Links', 'rivross-corporate' ) ) ); ?></h3>
				<span class="footer-quick-links__secondary-title"><?php esc_html_e( 'More Links', 'rivross-corporate' ); ?></span>
				<?php wp_nav_menu( array( 'theme_location' => 'footer', 'menu_class' => 'footer-links', 'container' => false, 'fallback_cb' => 'rivross_footer_menu_fallback' ) ); ?>
			</div>

			<div class="footer-column footer-meta">
				<div class="footer-meta__group">
				<h3><?php echo esc_html( get_theme_mod( 'rivross_footer_businesses_title', __( 'Our Businesses', 'rivross-corporate' ) ) ); ?></h3>
				<ul class="footer-links">
					<?php
					$footer_business_defaults = array(
						array( 'Real Estate', home_url( '/real-estate/' ) ),
						array( 'Travel & Tourism', home_url( '/travel-tourism/' ) ),
					);
					foreach ( $footer_business_defaults as $index => $business ) :
						$number = $index + 1;
						$label  = get_theme_mod( 'rivross_footer_business_' . $number . '_label', $business[0] );
						$url    = get_theme_mod( 'rivross_footer_business_' . $number . '_url', $business[1] );
						if ( 1 === $number && in_array( trim( (string) $url ), array( '#real-estate', home_url( '/#real-estate' ) ), true ) ) { $url = home_url( '/real-estate/' ); }
						?><li><a href="<?php echo esc_url( rivross_theme_link( $url ) ); ?>"><?php echo esc_html( $label ); ?></a></li><?php
					endforeach;
					?>
				</ul>
				</div>
				<div class="footer-meta__group">
				<h3><?php echo esc_html( get_theme_mod( 'rivross_footer_legal_title', __( 'Legal', 'rivross-corporate' ) ) ); ?></h3>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( rivross_theme_link( get_theme_mod( 'rivross_footer_legal_1_url', home_url( '/terms-and-conditions/' ) ) ) ); ?>"><?php echo esc_html( get_theme_mod( 'rivross_footer_legal_1_label', __( 'Terms & Conditions', 'rivross-corporate' ) ) ); ?></a></li>
					<li><a href="<?php echo esc_url( rivross_theme_link( get_theme_mod( 'rivross_footer_legal_2_url', home_url( '/privacy-policy/' ) ) ) ); ?>"><?php echo esc_html( get_theme_mod( 'rivross_footer_legal_2_label', __( 'Privacy Policy', 'rivross-corporate' ) ) ); ?></a></li>
				</ul>
				</div>
			</div>

			<div class="footer-column footer-contact">
				<h3><?php echo esc_html( get_theme_mod( 'rivross_footer_contact_title', __( 'Contact Information', 'rivross-corporate' ) ) ); ?></h3>
				<?php $footer_phones = rivross_contact_phone_numbers( get_theme_mod( 'rivross_contact_phone', '01928-408736 / 01722-578568' ) ); ?>
				<ul class="footer-contact__list">
					<li><?php echo rivross_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( get_theme_mod( 'rivross_contact_address', 'Mirpur DOHS, Avenue 3, Road No. 10, House No. 178, Dhaka, Bangladesh' ) ); ?></span></li>
					<li><a href="mailto:<?php echo esc_attr( get_theme_mod( 'rivross_contact_email', 'rivrossgroup@gmail.com' ) ); ?>"><?php echo rivross_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( get_theme_mod( 'rivross_contact_email', 'rivrossgroup@gmail.com' ) ); ?></span></a></li>
					<li><?php echo rivross_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="footer-contact__phones"><?php foreach ( $footer_phones as $phone_index => $footer_phone ) : ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $footer_phone ) ); ?>"><?php echo esc_html( $footer_phone ); ?></a><?php if ( $phone_index < count( $footer_phones ) - 1 ) : ?><span aria-hidden="true"> / </span><?php endif; ?><?php endforeach; ?></span></li>
					<li><?php echo rivross_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( get_theme_mod( 'rivross_footer_hours', __( 'Saturday - Thursday | 10:00 AM - 07:00 PM', 'rivross-corporate' ) ) ); ?></span></li>
				</ul>
			</div>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="rivross-container rivross-container--wide footer-bottom__inner">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_theme_mod( 'rivross_footer_copyright', __( 'RIVROSS GROUP. All Rights Reserved.', 'rivross-corporate' ) ) ); ?></span>
			<span class="footer-bottom__developer"><?php esc_html_e( 'Designed & Developed by', 'rivross-corporate' ); ?> <a href="https://leonislam.com/" target="_blank" rel="noopener noreferrer">Leon Islam</a></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
