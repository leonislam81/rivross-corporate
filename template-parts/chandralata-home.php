<?php
/** Flagship property feature for the RIVROSS homepage. */
$project = rivross_chandralata_page();
if ( ! $project ) {
	return;
}
$project_data = rivross_chandralata_data( $project->ID );
$project_url  = get_permalink( $project );
$video_url    = trim( (string) $project_data['video_url'] );
$video_host   = strtolower( (string) wp_parse_url( $video_url, PHP_URL_HOST ) );
$facebook_video = false;

if ( 'https' === wp_parse_url( $video_url, PHP_URL_SCHEME ) && in_array( $video_host, array( 'facebook.com', 'www.facebook.com', 'm.facebook.com' ), true ) ) {
	// Meta's player expects the original Reel URL for this existing share link.
	if ( '/share/v/1FPWSPQ4cy' === untrailingslashit( (string) wp_parse_url( $video_url, PHP_URL_PATH ) ) ) {
		$video_url = 'https://www.facebook.com/reel/2086045482011224/';
	}
	$facebook_video = true;
}
?>
<section class="chandra-home" aria-labelledby="chandra-home-title">
	<div class="rivross-container rivross-container--wide">
		<div class="chandra-home__panel">
			<div class="chandra-home__copy">
				<p class="chandra-kicker">Flagship residential project</p>
				<h2 id="chandra-home-title"><?php echo esc_html( get_the_title( $project ) ); ?></h2>
				<p class="chandra-home__location"><?php echo esc_html( $project_data['location'] ); ?></p>
				<dl class="chandra-home__facts">
					<div><dt>Apartment size</dt><dd><?php echo esc_html( $project_data['apartment_area'] ); ?></dd></div>
					<div><dt>Per land share</dt><dd><?php echo esc_html( $project_data['price'] ); ?></dd></div>
				</dl>
				<a class="chandra-button" href="<?php echo esc_url( $project_url ); ?>">Explore Chandralata <span aria-hidden="true">→</span></a>
			</div>
			<figure class="chandra-home__media">
				<img src="<?php echo esc_url( rivross_chandralata_exterior( $project->ID ) ); ?>" alt="Chandralata exterior concept" width="1199" height="1312" loading="lazy" decoding="async">
				<figcaption>Exterior concept</figcaption>
			</figure>
		</div>
		<?php if ( $facebook_video ) : ?>
			<div id="fb-root"></div>
			<section class="chandra-home__visit" id="chandralata-site-visit" aria-labelledby="chandra-home-visit-title">
				<div class="chandra-home__visit-copy">
					<h3 id="chandra-home-visit-title">Eden River City site visit</h3>
					<p>See the Chandralata project area in Sukhertek, Madanpur.</p>
					<a href="<?php echo esc_url( $video_url ); ?>" target="_blank" rel="noopener">View on Facebook <span aria-hidden="true">↗</span></a>
				</div>
				<div class="chandra-home__visit-media">
					<div id="chandra-home-facebook-video" class="fb-video chandra-home__visit-player" data-href="<?php echo esc_url( $video_url ); ?>" data-width="600" data-allowfullscreen="true" data-autoplay="false" data-lazy="false" data-show-text="false" aria-label="Eden River City site visit video">
						<div class="fb-xfbml-parse-ignore"><blockquote cite="<?php echo esc_url( $video_url ); ?>"><a href="<?php echo esc_url( $video_url ); ?>">Eden River City site visit video</a></blockquote></div>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</div>
</section>
