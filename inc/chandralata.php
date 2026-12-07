<?php
/**
 * Chandralata project page and editable project details.
 *
 * @package Rivross_Corporate
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rivross_chandralata_fields() {
	return array(
		'developer'      => array( 'Developer name', 'RIVROSS GROUP' ),
		'location'       => array( 'Project location', 'Eden River City, Sukhertek, Madanpur' ),
		'status'         => array( 'Project status', 'Proposed residential development' ),
		'land_area'      => array( 'Approximate site area', '6,534 sq ft' ),
		'apartment_area' => array( 'Apartment area', '1,520 sq ft' ),
		'apartments'     => array( 'Number of apartments', '36' ),
		'building'       => array( 'Floor configuration', 'G+9' ),
		'per_floor'      => array( 'Apartments per residential floor', '4' ),
		'structure'      => array( 'Building structure', 'Reinforced concrete (RCC)' ),
		'approval'       => array( 'Approval status', 'In process, as stated in the brochure. Ask the project team for the current status and documents.' ),
		'price'          => array( 'Price per land share', 'BDT 750,000' ),
		'booking'        => array( 'Initial booking amount', 'BDT 150,000' ),
		'booking_rate'   => array( 'Booking percentage', '20%' ),
		'terms'          => array( 'Payment and agreement terms', 'The remaining payment follows the written agreement. Review the exact land area per share, ownership structure, apartment allocation, construction costs and instalment schedule with the project team before booking.', 'textarea' ),
		'layout'         => array( 'Apartment layout (one item per line)', "2 master bedrooms and 1 guest room\n2 attached bathrooms and 1 common bathroom\n2 balconies\nDrawing room and dining room\nSeparate kitchen", 'textarea' ),
		'amenities'      => array( 'Planned amenities (one item per line)', "Ground floor parking\nOne lift\nRooftop community space\nGenerator backup\nFire safety provisions\nCCTV and security\nLandscaped green space", 'textarea' ),
		'location_notes' => array( 'Road access and local amenities (one item per line)', "Approximately 1 km from Madanpur Bus Stand and 10 km by road from Jatrabari, based on the project brief.\nNear Kanchpur Bridge and the Dhaka–Chattogram and Dhaka–Sylhet highway connections.\nSchools, colleges, hospitals and markets serve the wider Madanpur area.", 'textarea' ),
		'map_url'        => array( 'Google Maps URL', 'https://maps.app.goo.gl/AYKW1mhJLq66K2v59', 'url' ),
		'video_url'      => array( 'Facebook site visit video URL', 'https://www.facebook.com/share/v/1FPWSPQ4cy/', 'url' ),
		'phone_primary'  => array( 'Primary contact number', '01722-578568' ),
		'phone_second'   => array( 'Secondary contact number', '01928-408736' ),
		'office'         => array( 'Sales office address', 'House 718, Road 10, Avenue 3, Mirpur DOHS, Dhaka' ),
	);
}

function rivross_chandralata_seed() {
	if ( get_option( 'rivross_chandralata_page_id' ) ) {
		return;
	}

	$existing = get_page_by_path( 'chandralata-apartment' );
	$page_id  = $existing ? $existing->ID : wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => 'chandralata-apartment',
			'post_title'   => 'Chandralata Apartment',
			'post_excerpt' => 'A planned residential development by RIVROSS GROUP in Eden River City, Madanpur.',
			'post_content' => 'Chandralata Apartment combines a family apartment layout with the opportunity to purchase a land share in the project. The proposal calls for nine residential floors above ground floor parking, with four apartments per residential floor and community space on the rooftop.',
		),
		true
	);

	if ( ! is_wp_error( $page_id ) && $page_id ) {
		update_post_meta( $page_id, '_wp_page_template', 'page-chandralata-apartment.php' );
		update_option( 'rivross_chandralata_page_id', (int) $page_id );
	}
}
add_action( 'init', 'rivross_chandralata_seed', 21 );

function rivross_chandralata_page() {
	$page_id = (int) get_option( 'rivross_chandralata_page_id' );
	$page    = $page_id ? get_post( $page_id ) : null;
	if ( $page instanceof WP_Post && 'page' === $page->post_type && 'publish' === $page->post_status && ! $page->post_password ) {
		return $page;
	}
	return null;
}

function rivross_chandralata_data( $page_id ) {
	$data = array();
	foreach ( rivross_chandralata_fields() as $name => $field ) {
		$meta_key      = '_rivross_chandralata_' . $name;
		$data[ $name ] = metadata_exists( 'post', $page_id, $meta_key )
			? get_post_meta( $page_id, $meta_key, true )
			: $field[1];
	}
	return $data;
}

/** Import Chandralata into the editable property catalogue once. */
function rivross_chandralata_seed_property() {
	if ( get_option( 'rivross_chandralata_property_seeded' ) ) {
		return;
	}

	$page = rivross_chandralata_page();
	if ( ! $page ) {
		return;
	}

	$slug     = 'chandralata-apartment';
	$existing = get_page_by_path( $slug, OBJECT, 'rivross_property' );
	if ( $existing ) {
		update_option( 'rivross_chandralata_property_seeded', (int) $existing->ID );
		return;
	}

	$project = rivross_chandralata_data( $page->ID );
	$excerpt = get_post_field( 'post_excerpt', $page->ID );
	$content = get_post_field( 'post_content', $page->ID );
	$price_value = preg_replace( '/[^0-9]/', '', (string) $project['price'] );
	$base_url = get_theme_file_uri( '/assets/images/chandralata/' );
	$gallery = array(
		$base_url . 'living-room.webp',
		$base_url . 'primary-bedroom.webp',
		$base_url . 'rooftop.webp',
		$base_url . 'site-overview.webp',
		$base_url . 'site-access.webp',
		$base_url . 'location-map.webp',
		$base_url . 'eden-masterplan-preview.webp',
		$base_url . 'metro-map.webp',
	);
	$amenities = array_map(
		static function ( $amenity ) {
			return 'Planned: ' . trim( $amenity );
		},
		preg_split( '/\R/', (string) $project['amenities'], -1, PREG_SPLIT_NO_EMPTY )
	);
	$booking_note = sprintf(
		'Per land share. Initial booking: %1$s (%2$s); construction costs and apartment allocation are defined separately in the written agreement.',
		$project['booking'],
		$project['booking_rate']
	);
	$source_note = 'The project is described as proposed and its approval status is listed as in process. Confirm current approvals, exact land area per share, ownership documents, apartment allocation, construction costs, payment schedule and handover in the written agreement. Transport routes mentioned on the project page are proposed plans.';
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'rivross_property',
			'post_status'  => 'publish',
			'post_title'   => get_the_title( $page ),
			'post_name'    => $slug,
			'post_excerpt' => $excerpt ? $excerpt : 'A proposed 1,520 sq ft residential apartment project by RIVROSS GROUP in Eden River City, Madanpur.',
			'post_content' => $content,
		),
		true
	);
	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return;
	}

	wp_set_object_terms( $post_id, 'Residential', 'rivross_property_type' );
	$image = rivross_chandralata_exterior( $page->ID );
	$floor_plan = rivross_chandralata_media( 'apartment-layout' );
	$meta = array(
		'location'             => $project['location'],
		'address'              => $project['location'],
		'developer'            => $project['developer'],
		'sales_partner'        => $project['developer'],
		'sales_contact'        => $project['phone_primary'],
		'type'                 => 'Residential',
		'land_area'            => $project['land_area'],
		'units_per_floor'      => $project['per_floor'],
		'floors'               => $project['building'] . ' (9 residential floors)',
		'size'                 => $project['apartment_area'],
		'bedrooms'             => '3 (2 master, 1 guest)',
		'drawing'              => '1',
		'dining'               => '1',
		'kitchen'              => '1',
		'bathrooms'            => '3 (2 attached, 1 common)',
		'balcony'              => '2',
		'units'                => $project['apartments'] . ' apartments',
		'parking'              => 'Ground-floor parking planned',
		'status'               => 'Upcoming',
		'construction_progress' => 'Proposed residential development; construction progress is not stated.',
		'price'                => $project['price'] . ' per land share',
		'price_basis'          => $booking_note,
		'price_value'          => $price_value,
		'handover'             => 'Not stated',
		'sort_order'           => '11',
		'image'                => $image,
		'hero_image'           => $image,
		'floor_plans'          => $floor_plan,
		'floor_plan_labels'    => 'Brochure floor plan · 1,520 sq ft · 3 bedrooms',
		'floor_plan'           => $floor_plan,
		'at_a_glance'          => implode(
			"\n",
			array(
				'Developer||' . $project['developer'],
				'Address||' . $project['location'],
				'Land Area||' . $project['land_area'],
				'Number of Floors||' . $project['building'] . ' (9 residential floors)',
				'Size of Units||' . $project['apartment_area'],
				'Number of Unit||' . $project['apartments'] . ' apartments',
				'Units per Floor||' . $project['per_floor'],
			)
		),
		'unit_options'         => 'Each planned 1,520 sq ft apartment includes ' . implode( ', ', preg_split( '/\R/', (string) $project['layout'], -1, PREG_SPLIT_NO_EMPTY ) ) . '.',
		'project_highlights'   => implode(
			"\n",
			array(
				'Proposed G+9 residential development with ' . $project['apartments'] . ' planned apartments',
				$project['apartment_area'] . ' apartment layout with 2 master bedrooms and 1 guest room',
				$project['per_floor'] . ' planned apartments per residential floor',
				$project['location'],
				'Land-share price: ' . $project['price'] . '; initial booking: ' . $project['booking'] . ' (' . $project['booking_rate'] . ')',
			)
		),
		'amenities'            => implode( "\n", $amenities ),
		'gallery'              => implode( "\n", $gallery ),
		'map_url'              => $project['map_url'],
		'video_url'            => $project['video_url'],
		'source_url'           => get_permalink( $page->ID ),
		'source_page'          => 'Chandralata Apartment project page and brochure',
		'source_note'          => $source_note,
		'image_type'           => "Artist's Impression",
		'inquiry_url'          => home_url( '/contact-us/#contact-form' ),
	);
	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, '_rivross_property_' . $key, $value );
	}

	update_option( 'rivross_chandralata_property_seeded', (int) $post_id );
}
add_action( 'init', 'rivross_chandralata_seed_property', 50 );

function rivross_chandralata_media( $file ) {
	return get_theme_file_uri( '/assets/images/chandralata/' . $file . '.webp' );
}

function rivross_chandralata_exterior( $page_id ) {
	return get_the_post_thumbnail_url( $page_id, 'large' ) ?: rivross_chandralata_media( 'exterior' );
}

function rivross_chandralata_add_meta_box( $post ) {
	if ( (int) $post->ID === (int) get_option( 'rivross_chandralata_page_id' ) ) {
		add_meta_box( 'rivross_chandralata_details', 'Chandralata Project Details', 'rivross_chandralata_meta_box', 'page', 'normal', 'high' );
	}
}
add_action( 'add_meta_boxes_page', 'rivross_chandralata_add_meta_box' );

function rivross_chandralata_meta_box( $post ) {
	wp_nonce_field( 'rivross_chandralata_save', 'rivross_chandralata_nonce' );
	$data = rivross_chandralata_data( $post->ID );
	echo '<p>Update the page title and overview in the editor. The project facts below also supply the homepage feature. Set a Featured Image to replace the main exterior illustration.</p>';
	echo '<table class="form-table"><tbody>';
	foreach ( rivross_chandralata_fields() as $name => $field ) {
		$id   = 'rivross_chandralata_' . $name;
		$type = $field[2] ?? 'text';
		?>
		<tr>
			<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field[0] ); ?></label></th>
			<td>
				<?php if ( 'textarea' === $type ) : ?>
					<textarea class="large-text" rows="4" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $id ); ?>"><?php echo esc_textarea( $data[ $name ] ); ?></textarea>
				<?php else : ?>
					<input class="regular-text" type="<?php echo esc_attr( $type ); ?>" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $id ); ?>" value="<?php echo esc_attr( $data[ $name ] ); ?>">
				<?php endif; ?>
			</td>
		</tr>
		<?php
	}
	echo '</tbody></table>';
}

function rivross_chandralata_save( $post_id ) {
	if ( (int) $post_id !== (int) get_option( 'rivross_chandralata_page_id' ) || wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$nonce = $_POST['rivross_chandralata_nonce'] ?? '';
	if ( ! is_string( $nonce ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $nonce ) ), 'rivross_chandralata_save' ) ) {
		return;
	}
	foreach ( rivross_chandralata_fields() as $name => $field ) {
		$input = $_POST[ 'rivross_chandralata_' . $name ] ?? null;
		if ( ! is_string( $input ) ) {
			continue;
		}
		$value = wp_unslash( $input );
		switch ( $field[2] ?? 'text' ) {
			case 'textarea':
				$value = sanitize_textarea_field( $value );
				break;
			case 'url':
				$value = esc_url_raw( $value, array( 'https', 'http' ) );
				break;
			default:
				$value = sanitize_text_field( $value );
		}
		update_post_meta( $post_id, '_rivross_chandralata_' . $name, wp_slash( $value ) );
	}
}
add_action( 'save_post_page', 'rivross_chandralata_save' );

function rivross_chandralata_styles() {
	if ( ! is_front_page() && ! is_page_template( 'page-home.php' ) && ! is_page_template( 'page-chandralata-apartment.php' ) ) {
		return;
	}
	$stylesheet = '/assets/css/chandralata.css';
	wp_enqueue_style( 'rivross-chandralata', get_theme_file_uri( $stylesheet ), array(), filemtime( get_theme_file_path( $stylesheet ) ) );
	if ( is_front_page() || is_page_template( 'page-home.php' ) ) {
		wp_enqueue_script(
			'rivross-facebook-sdk',
			'https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v3.2',
			array(),
			null,
			true
		);
		wp_add_inline_script(
			'rivross-facebook-sdk',
			<<<'JS'
window.fbAsyncInit = function() {
	const player = document.getElementById('chandra-home-facebook-video');
	if (!player || !window.FB) {
		return;
	}

	// Delegate autoplay to the Facebook iframe when the browser permits it for this site.
	const observer = new MutationObserver(function() {
		const frame = player.querySelector('iframe[src^="https://www.facebook.com/"]');
		if (!frame) {
			return;
		}

		const permissions = (frame.getAttribute('allow') || '').split(';').map(function(permission) {
			return permission.trim();
		}).filter(Boolean);
		if (!permissions.some(function(permission) {
			return /^autoplay(?:\s|$)/.test(permission);
		})) {
			permissions.push('autoplay');
			frame.setAttribute('allow', permissions.join('; '));
		}
		observer.disconnect();
	});
	observer.observe(player, { childList: true, subtree: true, attributes: true, attributeFilter: ['src'] });
};
JS,
				'before'
		);
	}
}
add_action( 'wp_enqueue_scripts', 'rivross_chandralata_styles', 30 );
