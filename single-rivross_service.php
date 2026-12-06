<?php
/** Single RIVROSS service page. */

get_header();
while ( have_posts() ) :
	the_post();
	$id         = get_the_ID();
	$image      = rivross_service_image_url( $id );
	$terms      = get_the_terms( $id, 'rivross_service_category' );
	$category   = ! empty( $terms ) && ! is_wp_error( $terms ) ? $terms[0]->name : __( 'RIVROSS GROUP Services', 'rivross-corporate' );
	$tagline    = rivross_service_meta( $id, 'tagline' );
	$intro      = rivross_service_meta( $id, 'intro', get_the_excerpt() );
	$gallery    = preg_split( '/\r\n|\r|\n|,/', (string) rivross_service_meta( $id, 'gallery' ) );
	$gallery    = array_values( array_filter( array_map( 'trim', $gallery ) ) );
	$highlights = array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) rivross_service_meta( $id, 'highlights' ) ) );
	$item_descriptions = array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) rivross_service_meta( $id, 'item_descriptions' ) ) );
	$process    = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) rivross_service_meta( $id, 'process' ) ) ) ) );
	$inquiry    = rivross_service_meta( $id, 'inquiry_url', home_url( '/contact-us/#contact-form' ) );
?>
<section class="services-single-hero">
	<div class="rivross-container rivross-container--wide services-single-hero__inner">
		<nav class="services-hero__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'rivross-corporate' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'rivross-corporate' ); ?></a>
			<span aria-hidden="true">›</span>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'rivross_service' ) ); ?>"><?php esc_html_e( 'Services', 'rivross-corporate' ); ?></a>
			<span aria-hidden="true">›</span>
			<span><?php the_title(); ?></span>
		</nav>
		<div class="services-single-hero__layout">
			<div class="services-single-hero__copy">
				<span class="rivross-eyebrow"><?php echo esc_html( $category ); ?></span>
				<h1><?php the_title(); ?></h1>
				<?php if ( $tagline ) : ?><p class="services-single-hero__tagline"><?php echo esc_html( $tagline ); ?></p><?php endif; ?>
				<p><?php echo esc_html( $intro ); ?></p>
				<div class="services-hero__actions">
					<a class="rivross-button" href="<?php echo esc_url( $inquiry ); ?>"><?php esc_html_e( 'Discuss this service', 'rivross-corporate' ); ?> <?php echo rivross_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<a class="services-hero__outline" href="#service-details"><?php esc_html_e( 'View details', 'rivross-corporate' ); ?></a>
				</div>
			</div>
			<figure class="services-single-hero__media"><img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" fetchpriority="high"></figure>
		</div>
	</div>
</section>

<main class="services-single-main" id="service-details">
	<div class="rivross-container rivross-container--wide">
		<div class="services-single-grid">
			<div class="services-single-content">
				<section class="services-single-overview">
					<span class="rivross-eyebrow"><?php esc_html_e( 'Service overview', 'rivross-corporate' ); ?></span>
					<h2><?php esc_html_e( 'A clear scope, shaped around your property.', 'rivross-corporate' ); ?></h2>
					<div class="services-single-copy"><?php the_content(); ?></div>
				</section>

				<?php if ( ! empty( array_filter( $highlights ) ) ) : ?>
					<section class="services-detail-section">
						<span class="rivross-eyebrow"><?php esc_html_e( 'What we deliver', 'rivross-corporate' ); ?></span>
						<h2><?php esc_html_e( 'Explore the service scope.', 'rivross-corporate' ); ?></h2>
						<div class="services-item-details">
							<?php foreach ( $highlights as $index => $item ) : ?>
								<?php if ( '' === $item ) { continue; } ?>
								<article class="service-item-detail">
									<span class="service-item-detail__number"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
									<div>
										<h3><?php echo esc_html( $item ); ?></h3>
										<?php if ( ! empty( $item_descriptions[ $index ] ) ) : ?><p><?php echo esc_html( $item_descriptions[ $index ] ); ?></p><?php endif; ?>
									</div>
								</article>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( ! empty( $process ) ) : ?>
					<section class="services-detail-section services-process">
						<span class="rivross-eyebrow"><?php esc_html_e( 'How we work', 'rivross-corporate' ); ?></span>
						<h2><?php esc_html_e( 'A practical path from brief to handover.', 'rivross-corporate' ); ?></h2>
						<ol><?php foreach ( $process as $index => $item ) : ?><li><span><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span><strong><?php echo esc_html( $item ); ?></strong></li><?php endforeach; ?></ol>
					</section>
				<?php endif; ?>

				<?php if ( ! empty( $gallery ) ) : ?>
					<section class="services-single-gallery">
						<span class="rivross-eyebrow"><?php esc_html_e( 'Service gallery', 'rivross-corporate' ); ?></span>
						<h2><?php esc_html_e( 'More from this service.', 'rivross-corporate' ); ?></h2>
						<div><?php foreach ( $gallery as $gallery_image ) : ?><img src="<?php echo esc_url( $gallery_image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy"><?php endforeach; ?></div>
					</section>
				<?php endif; ?>
			</div>

			<aside class="services-single-aside">
				<div class="services-single-aside__icon"><?php echo rivross_icon( rivross_service_icon( $id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<span class="rivross-eyebrow"><?php esc_html_e( 'Talk to RIVROSS GROUP', 'rivross-corporate' ); ?></span>
				<h2><?php esc_html_e( 'Let’s discuss your project.', 'rivross-corporate' ); ?></h2>
				<p><?php esc_html_e( 'Share the property details and the work you have in mind. Our team can help clarify the next steps.', 'rivross-corporate' ); ?></p>
				<a class="rivross-button" href="<?php echo esc_url( $inquiry ); ?>"><?php esc_html_e( 'Send an inquiry', 'rivross-corporate' ); ?> <?php echo rivross_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<a class="rivross-button services-single-aside__outline" href="<?php echo esc_url( get_post_type_archive_link( 'rivross_service' ) ); ?>"><?php esc_html_e( 'View all services', 'rivross-corporate' ); ?> <?php echo rivross_icon( 'grid' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</aside>
		</div>
	</div>
</main>
<?php endwhile; get_footer(); ?>
