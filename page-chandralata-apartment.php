<?php
/**
 * Template Name: Chandralata Apartment
 * Template Post Type: page
 *
 * @package Rivross_Corporate
 */

get_header();

while ( have_posts() ) :
	the_post();

	if ( post_password_required() ) {
		echo '<main class="rivross-container">';
		the_content();
		echo '</main>';
		continue;
	}

	$project_id = get_the_ID();
	$project    = rivross_chandralata_data( $project_id );
	$facts      = array(
		'Apartment size'        => $project['apartment_area'],
		'Planned apartments'    => $project['apartments'],
		'Building'              => $project['building'],
		'Approximate site area' => $project['land_area'],
	);
	$gallery = array(
		'living-room'     => array( 'Living room', 'Interior concept from the brochure', 600, 339 ),
		'primary-bedroom' => array( 'Master bedroom', 'Interior concept from the brochure', 610, 338 ),
		'rooftop'         => array( 'Rooftop seating', 'Rooftop concept from the brochure', 350, 152 ),
	);
	$maps = array(
		'location-map'    => array( 'Project location map', 'Brochure reference map · not to scale', 1280, 891 ),
		'eden-masterplan' => array( 'Eden River City masterplan', 'Wider development layout · not to scale', 3570, 2523 ),
		'metro-map'       => array( 'Metro network map', 'Brochure illustration of proposed routes', 1076, 1280 ),
	);
	$sections = array(
		'overview'     => 'Overview',
		'layout'       => 'Apartment layout',
		'location'     => 'Location',
		'booking'      => 'Land share & booking',
		'contact'      => 'Site visit',
	);
	?>
	<main class="chandra">
		<section class="chandra-hero">
			<div class="rivross-container rivross-container--wide chandra-hero__grid">
				<div class="chandra-hero__copy">
					<a class="chandra-back" href="<?php echo esc_url( home_url( '/real-estate/' ) ); ?>"><span aria-hidden="true">←</span> Real Estate</a>
					<p class="chandra-kicker"><?php echo esc_html( $project['developer'] ); ?></p>
					<h1><?php the_title(); ?></h1>
					<p class="chandra-hero__place"><?php echo esc_html( $project['location'] ); ?></p>
					<p class="chandra-hero__status"><?php echo esc_html( $project['status'] ); ?></p>
					<p class="chandra-hero__price"><strong><?php echo esc_html( $project['price'] ); ?></strong><span>per land share</span></p>
					<div class="chandra-actions">
						<a class="chandra-button" href="#contact">Arrange a site visit <span aria-hidden="true">→</span></a>
						<a class="chandra-button chandra-button--outline" href="#layout">View apartment layout</a>
					</div>
				</div>
				<figure class="chandra-hero__media">
					<img src="<?php echo esc_url( rivross_chandralata_exterior( $project_id ) ); ?>" alt="Chandralata exterior concept with planted balconies" width="1199" height="1312" fetchpriority="high" decoding="async">
					<figcaption>Exterior concept</figcaption>
				</figure>
			</div>
		</section>
		<div class="chandra-project-nav">
			<nav class="rivross-container rivross-container--wide" aria-label="On this project page">
				<?php foreach ( $sections as $anchor => $label ) : ?>
					<a href="#<?php echo esc_attr( $anchor ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</nav>
		</div>

		<section id="overview" class="chandra-section rivross-container rivross-container--wide">
			<dl class="chandra-facts">
				<?php foreach ( $facts as $label => $value ) : ?>
					<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
			<div class="chandra-split">
				<div>
					<h2>Project overview</h2>
					<div class="chandra-prose"><?php the_content(); ?></div>
					<h3>Planned amenities</h3>
					<ul class="chandra-amenities">
						<?php foreach ( preg_split( '/\R/', $project['amenities'], -1, PREG_SPLIT_NO_EMPTY ) as $amenity ) : ?>
							<li><?php echo esc_html( $amenity ); ?></li>
						<?php endforeach; ?>
					</ul>
					<p class="chandra-note">The brochure also illustrates a park, a fitness centre and a children’s play area. Ask the project team which shared facilities are included in the final plan.</p>
				</div>
				<dl class="chandra-specs">
					<div><dt>Residential floor plan</dt><dd><?php echo esc_html( $project['per_floor'] ); ?> apartments per floor</dd></div>
					<div><dt>Structure</dt><dd><?php echo esc_html( $project['structure'] ); ?></dd></div>
					<div><dt>Project status</dt><dd><?php echo esc_html( $project['status'] ); ?></dd></div>
					<div><dt>Approval</dt><dd><?php echo esc_html( $project['approval'] ); ?></dd></div>
				</dl>
			</div>
		</section>

		<section id="layout" class="chandra-band">
			<div class="chandra-section rivross-container rivross-container--wide">
				<div class="chandra-split chandra-split--layout">
					<div>
						<h2><?php echo esc_html( $project['apartment_area'] ); ?> apartment layout</h2>
						<ul class="chandra-list">
							<?php foreach ( preg_split( '/\R/', $project['layout'], -1, PREG_SPLIT_NO_EMPTY ) as $item ) : ?>
								<li><?php echo esc_html( $item ); ?></li>
							<?php endforeach; ?>
						</ul>
						<p class="chandra-note">The floor plan is from the project brochure. Ask for the latest drawings and unit dimensions before booking.</p>
					</div>
					<figure class="chandra-card chandra-plan">
						<a href="<?php echo esc_url( rivross_chandralata_media( 'apartment-layout' ) ); ?>"><img src="<?php echo esc_url( rivross_chandralata_media( 'apartment-layout' ) ); ?>" alt="Brochure floor plan showing master bedrooms at the top and the guest room and a balcony at the bottom" width="504" height="525" loading="lazy" decoding="async"></a>
						<figcaption><a href="<?php echo esc_url( rivross_chandralata_media( 'apartment-layout' ) ); ?>">Open brochure floor plan <span aria-hidden="true">↗</span></a></figcaption>
					</figure>
				</div>
				<div class="chandra-gallery">
					<?php foreach ( $gallery as $file => $caption ) : ?>
						<figure class="chandra-card">
							<img src="<?php echo esc_url( rivross_chandralata_media( $file ) ); ?>" alt="<?php echo esc_attr( $caption[0] ); ?>" width="<?php echo esc_attr( $caption[2] ); ?>" height="<?php echo esc_attr( $caption[3] ); ?>" loading="lazy" decoding="async">
							<figcaption><strong><?php echo esc_html( $caption[0] ); ?></strong><small><?php echo esc_html( $caption[1] ); ?></small></figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section id="location" class="chandra-section rivross-container rivross-container--wide">
			<div class="chandra-split">
				<div>
					<h2>Location &amp; connectivity</h2>
					<p class="chandra-lead"><?php echo esc_html( $project['location'] ); ?></p>
					<ul class="chandra-list">
						<?php foreach ( preg_split( '/\R/', $project['location_notes'], -1, PREG_SPLIT_NO_EMPTY ) as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="chandra-actions">
						<?php if ( $project['map_url'] ) : ?>
							<a class="chandra-button chandra-button--navy" href="<?php echo esc_url( $project['map_url'] ); ?>">Get directions <span aria-hidden="true">↗</span></a>
						<?php endif; ?>
						<?php if ( $project['video_url'] ) : ?>
							<a class="chandra-button chandra-button--secondary" href="<?php echo esc_url( $project['video_url'] ); ?>">Watch site visit on Facebook <span aria-hidden="true">↗</span></a>
						<?php endif; ?>
					</div>
				</div>
				<div class="chandra-connectivity">
					<h3>Transport plans</h3>
					<p>DMTCL’s proposed MRT Line 4 alignment includes Kamalapur, Jatrabari, Kanchpur and Madanpur. <a href="https://objectstorage.ap-dcc-gazipur-1.oraclecloud15.com/n/axvjbnqprylg/b/V2Ministry/o/office-dmtcl/2024/12/9a69964850fa4221a76c8d9f5108b8f4.pdf">View the proposed route</a>.</p>
					<p>Dhaka South City Corporation has announced plans to move some long distance bus services from Sayedabad to Kanchpur. <a href="https://today.thefinancialexpress.com.bd/metro-news/sayedabad-terminal-relocation-to-kanchpur-soon-1790792291">Read the announcement report</a>.</p>
				</div>
			</div>
			<div class="chandra-maps">
				<?php foreach ( $maps as $file => $caption ) : ?>
					<figure class="chandra-card chandra-map">
						<a href="<?php echo esc_url( rivross_chandralata_media( $file ) ); ?>"><img src="<?php echo esc_url( rivross_chandralata_media( 'eden-masterplan' === $file ? 'eden-masterplan-preview' : $file ) ); ?>" alt="<?php echo esc_attr( $caption[0] ); ?>" width="<?php echo esc_attr( $caption[2] ); ?>" height="<?php echo esc_attr( $caption[3] ); ?>" loading="lazy" decoding="async"></a>
						<figcaption><a href="<?php echo esc_url( rivross_chandralata_media( $file ) ); ?>"><?php echo esc_html( $caption[0] ); ?> <span aria-hidden="true">↗</span></a><small><?php echo esc_html( $caption[1] ); ?></small></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
			<h3 class="chandra-site-title">Project area &amp; access road</h3>
			<div class="chandra-site-images">
				<figure class="chandra-card"><img src="<?php echo esc_url( rivross_chandralata_media( 'site-overview' ) ); ?>" alt="Plots and roads shown in the brochure’s project area photograph" width="961" height="464" loading="lazy" decoding="async"><figcaption>Project area photograph from the brochure</figcaption></figure>
				<figure class="chandra-card"><img src="<?php echo esc_url( rivross_chandralata_media( 'site-access' ) ); ?>" alt="Access road shown in the project brochure" width="758" height="462" loading="lazy" decoding="async"><figcaption>Access road photograph from the brochure</figcaption></figure>
			</div>
		</section>

		<section id="booking" class="chandra-band">
			<div class="chandra-section rivross-container rivross-container--wide chandra-split chandra-booking">
				<div>
					<h2>Land share &amp; booking</h2>
					<dl class="chandra-facts chandra-facts--booking">
						<div><dt>Price per land share</dt><dd><?php echo esc_html( $project['price'] ); ?></dd></div>
						<div><dt>Initial booking · <?php echo esc_html( $project['booking_rate'] ); ?></dt><dd><?php echo esc_html( $project['booking'] ); ?></dd></div>
					</dl>
					<p class="chandra-lead">The listed price is for a land share. Construction costs and apartment allocation are set out separately in the written agreement.</p>
					<p><?php echo nl2br( esc_html( $project['terms'] ) ); ?></p>
					<ol class="chandra-list chandra-steps">
						<li>Contact the project team to review the available land shares and arrange a site visit.</li>
						<li>Review the ownership documents, approvals and written payment terms.</li>
						<li>Confirm the share and booking arrangements with the project team.</li>
					</ol>
				</div>
				<figure class="chandra-card chandra-poster">
					<a href="<?php echo esc_url( rivross_chandralata_media( 'poster' ) ); ?>"><img src="<?php echo esc_url( rivross_chandralata_media( 'poster' ) ); ?>" alt="Original Bangla Chandralata project poster" width="862" height="1280" loading="lazy" decoding="async"></a>
					<figcaption><a href="<?php echo esc_url( rivross_chandralata_media( 'poster' ) ); ?>">View original Bangla poster <span aria-hidden="true">↗</span></a></figcaption>
				</figure>
			</div>
		</section>

		<section id="contact" class="chandra-section rivross-container rivross-container--wide">
			<div class="chandra-contact">
				<div>
					<p class="chandra-kicker"><?php echo esc_html( $project['developer'] ); ?></p>
					<h2>Arrange a site visit</h2>
					<p><?php echo esc_html( $project['location'] ); ?></p>
					<p class="chandra-office">Sales office · <?php echo esc_html( $project['office'] ); ?></p>
				</div>
				<div class="chandra-actions">
					<?php foreach ( array( $project['phone_primary'], $project['phone_second'] ) as $phone ) : ?>
						<?php if ( $phone ) : ?>
							<a class="chandra-button" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>">Call <?php echo esc_html( $phone ); ?></a>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	</main>
<?php endwhile; ?>

<?php get_footer(); ?>
