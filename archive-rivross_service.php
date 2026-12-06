<?php
/**
 * Services archive.
 *
 * @package Rivross_Corporate
 */

get_header();

$services = get_posts(
	array(
		'post_type'      => 'rivross_service',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'meta_key'       => '_rivross_service_order',
		'orderby'        => array(
			'meta_value_num' => 'ASC',
			'title'          => 'ASC',
		),
	)
);

$service_count   = count( $services );
$offering_count  = 0;
$service_catalog = array();
foreach ( $services as $index => $service ) {
	$highlights = array_values(
		array_filter(
			array_map(
				'trim',
				preg_split( '/\r\n|\r|\n/', (string) rivross_service_meta( $service->ID, 'highlights' ) )
			)
		)
	);
	$offering_count += count( $highlights );
	$service_catalog[] = array(
		'post'       => $service,
		'order'      => (int) rivross_service_meta( $service->ID, 'order', $index + 1 ),
		'highlights' => $highlights,
	);
}

$generated_hero_image = get_theme_file_uri( '/assets/images/services-redesign/services-hero.jpg' );
$hero_image           = get_theme_mod( 'rivross_services_hero_image', $generated_hero_image );
if ( empty( $hero_image ) || false !== strpos( $hero_image, 'projects-hero' ) ) {
	$hero_image = $generated_hero_image;
}
?>
<section class="services-hero services-hero--catalogue" style="--services-hero-image:url('<?php echo esc_url( $hero_image ); ?>');">
	<div class="rivross-container rivross-container--wide services-hero__inner">
		<nav class="services-hero__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'rivross-corporate' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'rivross-corporate' ); ?></a>
			<span aria-hidden="true">›</span>
			<span><?php esc_html_e( 'Services', 'rivross-corporate' ); ?></span>
		</nav>
		<div class="services-hero__layout">
			<div class="services-hero__copy">
				<span class="rivross-eyebrow"><?php echo esc_html( get_theme_mod( 'rivross_services_hero_eyebrow', __( 'RIVROSS GROUP SERVICES', 'rivross-corporate' ) ) ); ?></span>
				<h1>
					<span><?php echo esc_html( get_theme_mod( 'rivross_services_hero_line_1', __( 'Complete building services', 'rivross-corporate' ) ) ); ?></span>
					<strong><?php echo esc_html( get_theme_mod( 'rivross_services_hero_line_2', __( 'for better spaces.', 'rivross-corporate' ) ) ); ?></strong>
				</h1>
				<p><?php echo esc_html( get_theme_mod( 'rivross_services_hero_description', __( 'Explore practical support for finishes, building systems, interiors and property operations.', 'rivross-corporate' ) ) ); ?></p>
				<div class="services-hero__actions">
					<a class="rivross-button" href="#services-catalogue"><?php esc_html_e( 'Explore services', 'rivross-corporate' ); ?> <?php echo rivross_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<a class="services-hero__outline" href="<?php echo esc_url( home_url( '/contact-us/#contact-form' ) ); ?>"><?php esc_html_e( 'Talk to our team', 'rivross-corporate' ); ?></a>
				</div>
			</div>
			<div class="services-hero__proof" aria-label="<?php esc_attr_e( 'Service catalogue at a glance', 'rivross-corporate' ); ?>">
				<div class="services-hero__proof-mark"><?php echo rivross_icon( 'handshake' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<span class="services-hero__proof-label"><?php esc_html_e( 'The service catalogue', 'rivross-corporate' ); ?></span>
				<strong><?php echo esc_html( sprintf( '%02d', $service_count ) ); ?> <span><?php esc_html_e( 'service groups', 'rivross-corporate' ); ?></span></strong>
				<ul class="services-hero__proof-list">
					<li><?php echo rivross_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $offering_count ); ?> <?php esc_html_e( 'listed service offerings', 'rivross-corporate' ); ?></li>
					<li><?php echo rivross_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Residential and commercial scope', 'rivross-corporate' ); ?></li>
					<li><?php echo rivross_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'One place to start an inquiry', 'rivross-corporate' ); ?></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<main class="services-page services-page--catalogue">
	<section class="services-intro-v2">
		<div class="rivross-container rivross-container--wide">
			<div class="services-section-heading">
				<span class="rivross-eyebrow"><?php esc_html_e( 'How we can help', 'rivross-corporate' ); ?></span>
				<h2><?php esc_html_e( 'The right service for every part of the property.', 'rivross-corporate' ); ?></h2>
			</div>
			<p><?php esc_html_e( 'Browse the service groups below to see the listed work and find the details that match your project. Each group can be discussed and scoped around your requirements.', 'rivross-corporate' ); ?></p>
		</div>
	</section>

	<section class="services-catalogue-v2" id="services-catalogue">
		<div class="rivross-container rivross-container--wide">
			<div class="services-stats" aria-label="<?php esc_attr_e( 'Service catalogue summary', 'rivross-corporate' ); ?>">
				<div><strong><?php echo esc_html( sprintf( '%02d', $service_count ) ); ?></strong><span><?php esc_html_e( 'Service groups', 'rivross-corporate' ); ?></span></div>
				<div><strong><?php echo esc_html( $offering_count ); ?></strong><span><?php esc_html_e( 'Listed offerings', 'rivross-corporate' ); ?></span></div>
				<div><strong>01</strong><span><?php esc_html_e( 'RIVROSS GROUP', 'rivross-corporate' ); ?></span></div>
			</div>

			<div class="services-catalogue-heading">
				<div><span class="rivross-eyebrow"><?php esc_html_e( 'Explore the catalogue', 'rivross-corporate' ); ?></span><h2><?php esc_html_e( 'Services, clearly set out.', 'rivross-corporate' ); ?></h2></div>
				<p><?php esc_html_e( 'Select a service group to view its complete scope and discuss your project.', 'rivross-corporate' ); ?></p>
			</div>

			<?php if ( ! empty( $service_catalog ) ) : ?>
				<div class="service-card-grid-v2">
					<?php foreach ( $service_catalog as $service_data ) : ?>
						<?php
						$service_id = $service_data['post']->ID;
						$tagline    = rivross_service_meta( $service_id, 'tagline' );
						$intro      = rivross_service_meta( $service_id, 'intro', get_the_excerpt( $service_id ) );
						$highlights = $service_data['highlights'];
						?>
						<article class="service-card-v2">
							<a class="service-card-v2__media" href="<?php echo esc_url( get_permalink( $service_id ) ); ?>">
								<img src="<?php echo esc_url( rivross_service_image_url( $service_id ) ); ?>" alt="<?php echo esc_attr( get_the_title( $service_id ) ); ?>" loading="lazy">
								<span class="service-card-v2__number"><?php echo esc_html( sprintf( '%02d', $service_data['order'] ) ); ?></span>
								<span class="service-card-v2__icon"><?php echo rivross_icon( rivross_service_icon( $service_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							</a>
							<div class="service-card-v2__body">
								<span class="service-card-v2__category"><?php esc_html_e( 'Service group', 'rivross-corporate' ); ?> <span><?php echo esc_html( sprintf( '%02d', count( $highlights ) ) ); ?> <?php esc_html_e( 'offerings', 'rivross-corporate' ); ?></span></span>
								<h3><a href="<?php echo esc_url( get_permalink( $service_id ) ); ?>"><?php echo esc_html( get_the_title( $service_id ) ); ?></a></h3>
								<?php if ( $tagline ) : ?><p class="service-card-v2__tagline"><?php echo esc_html( $tagline ); ?></p><?php endif; ?>
								<p><?php echo esc_html( wp_trim_words( $intro, 25, '…' ) ); ?></p>
								<?php if ( ! empty( $highlights ) ) : ?>
									<ul class="service-card-v2__list">
										<?php foreach ( array_slice( $highlights, 0, 3 ) as $highlight ) : ?><li><?php echo rivross_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $highlight ); ?></li><?php endforeach; ?>
									</ul>
								<?php endif; ?>
								<a class="service-card-v2__link" href="<?php echo esc_url( get_permalink( $service_id ) ); ?>"><?php esc_html_e( 'View service details', 'rivross-corporate' ); ?> <?php echo rivross_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="services-empty"><h2><?php esc_html_e( 'Services are being updated.', 'rivross-corporate' ); ?></h2><p><?php esc_html_e( 'Please contact our team and we will help you find the right service.', 'rivross-corporate' ); ?></p></div>
			<?php endif; ?>
		</div>
	</section>

	<section class="services-cta services-cta--catalogue">
		<div class="rivross-container rivross-container--wide services-cta__inner">
			<div class="services-cta__icon"><?php echo rivross_icon( 'handshake' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<div><span class="rivross-eyebrow"><?php esc_html_e( 'Let’s talk', 'rivross-corporate' ); ?></span><h2><?php echo esc_html( get_theme_mod( 'rivross_services_cta_title', __( 'Have a project in mind?', 'rivross-corporate' ) ) ); ?></h2><p><?php echo esc_html( get_theme_mod( 'rivross_services_cta_description', __( 'Share your requirement and our team will help identify the right service group.', 'rivross-corporate' ) ) ); ?></p></div>
			<a class="rivross-button" href="<?php echo esc_url( home_url( '/contact-us/#contact-form' ) ); ?>"><?php esc_html_e( 'Start a conversation', 'rivross-corporate' ); ?> <?php echo rivross_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		</div>
	</section>
</main>
<?php get_footer(); ?>
