<?php
/**
 * RIVROSS Properties custom post type and property data helpers.
 *
 * @package Rivross_Corporate
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rivross_register_property_content() {
	register_post_type(
		'rivross_property',
		array(
			'labels' => array(
				'name' => __( 'Properties', 'rivross-corporate' ),
				'singular_name' => __( 'Property', 'rivross-corporate' ),
				'add_new_item' => __( 'Add New Property', 'rivross-corporate' ),
				'edit_item' => __( 'Edit Property', 'rivross-corporate' ),
				'new_item' => __( 'New Property', 'rivross-corporate' ),
				'view_item' => __( 'View Property', 'rivross-corporate' ),
				'search_items' => __( 'Search Properties', 'rivross-corporate' ),
			),
			'public' => true,
			'show_ui' => true,
			'show_in_rest' => true,
			'menu_icon' => 'dashicons-building',
			'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'has_archive' => false,
			'rewrite' => array( 'slug' => 'properties', 'with_front' => false ),
			'publicly_queryable' => true,
		)
	);

	register_taxonomy(
		'rivross_property_type',
		'rivross_property',
		array(
			'labels' => array( 'name' => __( 'Property Types', 'rivross-corporate' ), 'singular_name' => __( 'Property Type', 'rivross-corporate' ) ),
			'hierarchical' => true,
			'show_ui' => true,
			'show_in_rest' => true,
			'public' => false,
		)
	);
}
add_action( 'init', 'rivross_register_property_content' );

function rivross_property_fields() {
	return array(
		'location' => array( 'label' => __( 'Location', 'rivross-corporate' ), 'type' => 'text' ),
		'address' => array( 'label' => __( 'Address', 'rivross-corporate' ), 'type' => 'text' ),
		'developer' => array( 'label' => __( 'Developer', 'rivross-corporate' ), 'type' => 'text' ),
		'sales_partner' => array( 'label' => __( 'Sales & Marketing Partner', 'rivross-corporate' ), 'type' => 'text' ),
		'sales_contact' => array( 'label' => __( 'Project Contact Number', 'rivross-corporate' ), 'type' => 'text' ),
		'type' => array( 'label' => __( 'Property Type Label', 'rivross-corporate' ), 'type' => 'text' ),
		'land_area' => array( 'label' => __( 'Land Area', 'rivross-corporate' ), 'type' => 'text' ),
		'units_per_floor' => array( 'label' => __( 'Units per Floor', 'rivross-corporate' ), 'type' => 'text' ),
		'structural_consultant' => array( 'label' => __( 'Structural, Facade & MEP Consultant', 'rivross-corporate' ), 'type' => 'text' ),
		'facing' => array( 'label' => __( 'Facing of the Land', 'rivross-corporate' ), 'type' => 'text' ),
		'front_roads' => array( 'label' => __( 'Front Roads', 'rivross-corporate' ), 'type' => 'text' ),
		'basement' => array( 'label' => __( 'Number of Basement', 'rivross-corporate' ), 'type' => 'text' ),
		'rajuk_approval' => array( 'label' => __( 'Rajuk Approval Number', 'rivross-corporate' ), 'type' => 'text' ),
		'architectural_consultant' => array( 'label' => __( 'Architectural Consultant', 'rivross-corporate' ), 'type' => 'text' ),
		'fire_design_consultant' => array( 'label' => __( 'Fire Design Consultant', 'rivross-corporate' ), 'type' => 'text' ),
		'floors' => array( 'label' => __( 'Number of Floors', 'rivross-corporate' ), 'type' => 'text' ),
		'size' => array( 'label' => __( 'Size / Area', 'rivross-corporate' ), 'type' => 'text' ),
		'bedrooms' => array( 'label' => __( 'Bedrooms', 'rivross-corporate' ), 'type' => 'text' ),
		'drawing' => array( 'label' => __( 'Number of Drawing', 'rivross-corporate' ), 'type' => 'text' ),
		'dining' => array( 'label' => __( 'Number of Dining', 'rivross-corporate' ), 'type' => 'text' ),
		'kitchen' => array( 'label' => __( 'Number of Kitchen', 'rivross-corporate' ), 'type' => 'text' ),
		'bathrooms' => array( 'label' => __( 'Bathrooms', 'rivross-corporate' ), 'type' => 'text' ),
		'balcony' => array( 'label' => __( 'Number of Balcony', 'rivross-corporate' ), 'type' => 'text' ),
		'units' => array( 'label' => __( 'Total Flats / Units', 'rivross-corporate' ), 'type' => 'text' ),
		'parking' => array( 'label' => __( 'Parking', 'rivross-corporate' ), 'type' => 'text' ),
		'status' => array( 'label' => __( 'Project Status', 'rivross-corporate' ), 'type' => 'select', 'options' => array( 'Not stated', 'Ongoing', 'Upcoming', 'Completed', 'Ready', 'Handover' ) ),
		'construction_progress' => array( 'label' => __( 'Construction Progress / Status Details', 'rivross-corporate' ), 'type' => 'text' ),
		'price' => array( 'label' => __( 'Price', 'rivross-corporate' ), 'type' => 'text' ),
		'price_basis' => array( 'label' => __( 'Price Basis / Note', 'rivross-corporate' ), 'type' => 'text' ),
		'price_value' => array( 'label' => __( 'Price Numeric Value (for sorting)', 'rivross-corporate' ), 'type' => 'number' ),
		'handover' => array( 'label' => __( 'Handover', 'rivross-corporate' ), 'type' => 'text' ),
		'sort_order' => array( 'label' => __( 'Display Order', 'rivross-corporate' ), 'type' => 'number' ),
		'image' => array( 'label' => __( 'Property Image', 'rivross-corporate' ), 'type' => 'url' ),
		'hero_image' => array( 'label' => __( 'Hero Image', 'rivross-corporate' ), 'type' => 'url' ),
		'at_a_glance_image' => array( 'label' => __( 'At-a-Glance Image', 'rivross-corporate' ), 'type' => 'url' ),
		'floor_plans' => array( 'label' => __( 'Floor Plan Images', 'rivross-corporate' ), 'type' => 'textarea' ),
		'floor_plan_labels' => array( 'label' => __( 'Floor Plan Captions (one per image)', 'rivross-corporate' ), 'type' => 'textarea' ),
		'floor_plan' => array( 'label' => __( 'Single Floor Plan Image (legacy fallback)', 'rivross-corporate' ), 'type' => 'url' ),
		'at_a_glance' => array( 'label' => __( 'At-a-Glance Specifications', 'rivross-corporate' ), 'type' => 'textarea' ),
		'unit_options' => array( 'label' => __( 'Unit Options & Room Dimensions', 'rivross-corporate' ), 'type' => 'textarea' ),
		'project_highlights' => array( 'label' => __( 'Project Highlights', 'rivross-corporate' ), 'type' => 'textarea' ),
		'amenities' => array( 'label' => __( 'Features & Amenities', 'rivross-corporate' ), 'type' => 'textarea' ),
		'gallery' => array( 'label' => __( 'Gallery Images', 'rivross-corporate' ), 'type' => 'textarea' ),
		'map_url' => array( 'label' => __( 'Map Location URL', 'rivross-corporate' ), 'type' => 'url' ),
		'video_url' => array( 'label' => __( 'Video Tour URL', 'rivross-corporate' ), 'type' => 'url' ),
		'source_url' => array( 'label' => __( 'Partner Source URL', 'rivross-corporate' ), 'type' => 'url' ),
		'source_page' => array( 'label' => __( 'Source Brochure Page', 'rivross-corporate' ), 'type' => 'text' ),
		'source_note' => array( 'label' => __( 'Source Notes / Items to Confirm', 'rivross-corporate' ), 'type' => 'textarea' ),
		'image_type' => array( 'label' => __( 'Main Image Label', 'rivross-corporate' ), 'type' => 'select', 'options' => array( "Artist's Impression", 'Project Photograph' ) ),
		'brochure_url' => array( 'label' => __( 'Brochure Download URL', 'rivross-corporate' ), 'type' => 'url' ),
		'inquiry_url' => array( 'label' => __( 'Contact / Inquiry URL', 'rivross-corporate' ), 'type' => 'url' ),
	);
}

function rivross_property_meta( $property_id, $field, $default = '' ) {
	$value = get_post_meta( $property_id, '_rivross_property_' . $field, true );
	return '' !== $value ? $value : $default;
}

/**
 * Structured facts shown on the property details page.
 *
 * These fields intentionally mirror the information supplied by the partner
 * portfolio, while keeping every value editable from the Property Details box.
 *
 * @param int $property_id Property post ID.
 * @return array
 */
function rivross_property_structured_facts( $property_id ) {
	$fields = array(
		'developer'              => array( 'icon' => 'building', 'label' => __( 'Developer', 'rivross-corporate' ) ),
		'sales_partner'          => array( 'icon' => 'building', 'label' => __( 'Sales & Marketing Partner', 'rivross-corporate' ) ),
		'land_area'              => array( 'icon' => 'ruler', 'label' => __( 'Land Area', 'rivross-corporate' ) ),
		'units_per_floor'        => array( 'icon' => 'grid', 'label' => __( 'Units per Floor', 'rivross-corporate' ) ),
		'structural_consultant'  => array( 'icon' => 'building', 'label' => __( 'Structural, Facade & MEP Consultant', 'rivross-corporate' ) ),
		'facing'                 => array( 'icon' => 'pin', 'label' => __( 'Facing of the Land', 'rivross-corporate' ) ),
		'front_roads'            => array( 'icon' => 'ruler', 'label' => __( 'Front Roads', 'rivross-corporate' ) ),
		'basement'               => array( 'icon' => 'building', 'label' => __( 'Number of Basement', 'rivross-corporate' ) ),
		'rajuk_approval'         => array( 'icon' => 'grid', 'label' => __( 'Rajuk Approval Number', 'rivross-corporate' ) ),
		'architectural_consultant' => array( 'icon' => 'building', 'label' => __( 'Architectural Consultant', 'rivross-corporate' ) ),
		'fire_design_consultant' => array( 'icon' => 'building', 'label' => __( 'Fire Design Consultant', 'rivross-corporate' ) ),
		'floors'                 => array( 'icon' => 'building', 'label' => __( 'Number of Floors', 'rivross-corporate' ) ),
		'size'                   => array( 'icon' => 'ruler', 'label' => __( 'Size of Units', 'rivross-corporate' ) ),
		'parking'                => array( 'icon' => 'car', 'label' => __( 'Number of Car Parking', 'rivross-corporate' ) ),
		'status'                 => array( 'icon' => 'shield', 'label' => __( 'STATUS', 'rivross-corporate' ) ),
		'construction_progress'  => array( 'icon' => 'building', 'label' => __( 'Construction Progress', 'rivross-corporate' ) ),
		'address'                => array( 'icon' => 'pin', 'label' => __( 'ADDRESS', 'rivross-corporate' ) ),
		'bedrooms'               => array( 'icon' => 'bed', 'label' => __( 'Number Of Bed Room', 'rivross-corporate' ) ),
		'drawing'                => array( 'icon' => 'grid', 'label' => __( 'Number Of Drawing', 'rivross-corporate' ) ),
		'dining'                 => array( 'icon' => 'grid', 'label' => __( 'Number Of Dining', 'rivross-corporate' ) ),
		'kitchen'                => array( 'icon' => 'grid', 'label' => __( 'Number Of Kitchen', 'rivross-corporate' ) ),
		'bathrooms'              => array( 'icon' => 'bath', 'label' => __( 'Number Of Toilet', 'rivross-corporate' ) ),
		'balcony'                => array( 'icon' => 'grid', 'label' => __( 'Number Of Balcony', 'rivross-corporate' ) ),
		'units'                  => array( 'icon' => 'grid', 'label' => __( 'Number Of Unit', 'rivross-corporate' ) ),
	);
	$facts = array();
	foreach ( $fields as $key => $field ) {
		$value = rivross_property_meta( $property_id, $key );
		if ( '' === trim( (string) $value ) || in_array( strtolower( trim( (string) $value ) ), array( 'not stated', 'n/a' ), true ) ) {
			continue;
		}
		$facts[] = array( $field['icon'], $field['label'], $value );
	}
	return $facts;
}

function rivross_property_image_url( $property_id ) {
	$image = rivross_property_meta( $property_id, 'image' );
	if ( $image ) { return esc_url( $image ); }
	$image = get_the_post_thumbnail_url( $property_id, 'large' );
	return $image ? $image : get_theme_file_uri( '/assets/images/real-estate/real-estate-hero.png' );
}

function rivross_property_meta_box() {
	add_meta_box( 'rivross_property_details', __( 'Property Details', 'rivross-corporate' ), 'rivross_render_property_meta_box', 'rivross_property', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'rivross_property_meta_box' );

function rivross_render_property_meta_box( $post ) {
	wp_nonce_field( 'rivross_save_property', 'rivross_property_nonce' );
	$fields = rivross_property_fields();
	echo '<p class="description">' . esc_html__( 'These fields power the property cards, filters and individual details page. The overview fields below control every fact shown on the details page. Use Property Image for the main listing image and Hero Image for a separate detail-page hero. Add one floor plan image per line and one matching caption per line. The WordPress Featured Image is only used as a fallback when Property Image is empty.', 'rivross-corporate' ) . '</p>';
	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $key => $field ) {
		$value = rivross_property_meta( $post->ID, $key );
		echo '<tr><th><label for="rivross_property_' . esc_attr( $key ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
		if ( 'select' === $field['type'] ) {
			echo '<select class="regular-text" id="rivross_property_' . esc_attr( $key ) . '" name="rivross_property_' . esc_attr( $key ) . '">';
			foreach ( $field['options'] as $option ) {
				echo '<option value="' . esc_attr( $option ) . '" ' . selected( $value, $option, false ) . '>' . esc_html( $option ) . '</option>';
			}
			echo '</select>';
		} elseif ( 'textarea' === $field['type'] ) {
			if ( in_array( $key, array( 'gallery', 'floor_plans' ), true ) ) {
				$clear_label = 'floor_plans' === $key ? __( 'Clear Floor Plans', 'rivross-corporate' ) : __( 'Clear Gallery', 'rivross-corporate' );
				$description = 'floor_plans' === $key ? __( 'Select or upload all plan images for this project. Keep the order aligned with Floor Plan Captions below.', 'rivross-corporate' ) : __( 'Select multiple images from the Media Library or upload new ones. One image URL is kept per line.', 'rivross-corporate' );
				echo '<textarea class="large-text rivross-media-input rivross-media-gallery" rows="3" id="rivross_property_' . esc_attr( $key ) . '" name="rivross_property_' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea><p><button type="button" class="button rivross-media-button" data-target="rivross_property_' . esc_attr( $key ) . '" data-multiple="1">' . esc_html__( 'Choose / Upload Images', 'rivross-corporate' ) . '</button> <button type="button" class="button rivross-media-clear" data-target="rivross_property_' . esc_attr( $key ) . '">' . esc_html( $clear_label ) . '</button></p><div class="rivross-media-preview" data-preview-for="rivross_property_' . esc_attr( $key ) . '" style="display:none;max-width:600px;margin-top:8px;"></div><p class="description">' . esc_html( $description ) . '</p>';
			} else {
				echo '<textarea class="large-text" rows="5" id="rivross_property_' . esc_attr( $key ) . '" name="rivross_property_' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
			}
		} else {
			if ( in_array( $key, array( 'image', 'hero_image', 'at_a_glance_image', 'floor_plan' ), true ) ) {
				echo '<input class="regular-text rivross-media-input" type="url" id="rivross_property_' . esc_attr( $key ) . '" name="rivross_property_' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '"> <button type="button" class="button rivross-media-button" data-target="rivross_property_' . esc_attr( $key ) . '">' . esc_html__( 'Choose / Upload Image', 'rivross-corporate' ) . '</button> <button type="button" class="button rivross-media-clear" data-target="rivross_property_' . esc_attr( $key ) . '">' . esc_html__( 'Clear', 'rivross-corporate' ) . '</button><div class="rivross-media-preview" data-preview-for="rivross_property_' . esc_attr( $key ) . '" style="display:none;max-width:180px;margin-top:8px;"></div>';
			} else {
				$number_attrs = 'number' === $field['type'] ? ' min="0" step="any" inputmode="decimal"' : '';
				echo '<input class="regular-text" type="' . esc_attr( $field['type'] ) . '" id="rivross_property_' . esc_attr( $key ) . '" name="rivross_property_' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '"' . $number_attrs . '>';
			}
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

function rivross_save_property_meta( $post_id ) {
	if ( ! isset( $_POST['rivross_property_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rivross_property_nonce'] ) ), 'rivross_save_property' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
	foreach ( rivross_property_fields() as $key => $field ) {
		if ( ! isset( $_POST['rivross_property_' . $key] ) ) { continue; }
		$raw = wp_unslash( $_POST['rivross_property_' . $key] );
		if ( 'number' === $field['type'] ) {
			$value = is_numeric( $raw ) ? max( 0, (float) $raw ) : '';
			$value = '' !== $value ? (string) $value : '';
			} elseif ( 'select' === $field['type'] ) {
			$value = in_array( $raw, $field['options'], true ) ? $raw : '';
		} else {
				$value = 'url' === $field['type'] ? esc_url_raw( $raw ) : ( 'textarea' === $field['type'] ? ( in_array( $key, array( 'gallery', 'floor_plans' ), true ) ? rivross_sanitize_gallery_urls( $raw ) : sanitize_textarea_field( $raw ) ) : sanitize_text_field( $raw ) );
		}
		if ( '' === $value ) {
			delete_post_meta( $post_id, '_rivross_property_' . $key );
		} else {
			update_post_meta( $post_id, '_rivross_property_' . $key, $value );
		}
	}
}
add_action( 'save_post_rivross_property', 'rivross_save_property_meta' );

/** Add the most useful property fields to the dashboard list view. */
function rivross_property_admin_columns( $columns ) {
	$columns['property_location'] = __( 'Location', 'rivross-corporate' );
	$columns['property_status']   = __( 'Status', 'rivross-corporate' );
	$columns['property_price']    = __( 'Price', 'rivross-corporate' );
	return $columns;
}
add_filter( 'manage_rivross_property_posts_columns', 'rivross_property_admin_columns' );

function rivross_property_admin_column_content( $column, $post_id ) {
	if ( 'property_location' === $column ) {
		echo esc_html( rivross_property_meta( $post_id, 'location' ) );
	} elseif ( 'property_status' === $column ) {
		echo esc_html( rivross_property_meta( $post_id, 'status' ) );
	} elseif ( 'property_price' === $column ) {
		echo esc_html( rivross_property_meta( $post_id, 'price' ) );
	}
}
add_action( 'manage_rivross_property_posts_custom_column', 'rivross_property_admin_column_content', 10, 2 );

function rivross_seed_properties() {
	if ( get_option( 'rivross_properties_seeded' ) ) { return; }
	if ( file_exists( get_template_directory() . '/data/real-estate-portfolio.json' ) ) {
		update_option( 'rivross_properties_seeded', 1 );
		return;
	}
	$terms = array( 'Apartment', 'Commercial', 'Land / Plot' );
	foreach ( $terms as $term ) {
		if ( ! term_exists( $term, 'rivross_property_type' ) ) { wp_insert_term( $term, 'rivross_property_type' ); }
	}
	$asset = get_theme_file_uri( '/assets/images/' );
	$properties = array(
		array( 'slug' => 'rivross-lake-view-residence', 'title' => 'Rivross Lake View Residence', 'type' => 'Apartment', 'location' => 'Uttara, Dhaka', 'developer' => 'RIVROSS Developments', 'size' => '1450 sq.ft', 'bedrooms' => '3', 'bathrooms' => '3', 'parking' => '1 Parking', 'status' => 'Ongoing', 'price' => 'BDT 6,500 /sqft', 'price_value' => 6500, 'handover' => 'December 2026', 'image' => $asset . 'home/business-real-estate.png', 'excerpt' => 'Contemporary waterfront residences designed for comfortable family living in Uttara.', 'content' => 'Rivross Lake View Residence brings thoughtful planning, open views and dependable construction together in one of Uttara\'s most connected neighbourhoods.' ),
		array( 'slug' => 'rivross-green-heights', 'title' => 'Rivross Green Heights', 'type' => 'Apartment', 'location' => 'Bashundhara, Dhaka', 'developer' => 'RIVROSS Developments', 'size' => '1320 sq.ft', 'bedrooms' => '3', 'bathrooms' => '2', 'parking' => '1 Parking', 'status' => 'Ongoing', 'price' => 'BDT 7,200 /sqft', 'price_value' => 7200, 'handover' => 'June 2027', 'image' => $asset . 'real-estate/green-heights.png', 'excerpt' => 'A light-filled residential address with landscaped amenities and practical family layouts.', 'content' => 'Green Heights is planned around quiet courtyards, efficient apartment layouts and a community-first living experience in Bashundhara.' ),
		array( 'slug' => 'rivross-corporate-tower', 'title' => 'Rivross Corporate Tower', 'type' => 'Commercial', 'location' => 'Gulshan, Dhaka', 'developer' => 'RIVROSS Commercial', 'size' => '2500 sq.ft', 'bedrooms' => 'Office', 'bathrooms' => 'N/A', 'parking' => '2 Parking', 'status' => 'Completed', 'price' => 'BDT 18,000 /sqft', 'price_value' => 18000, 'handover' => 'Completed 2025', 'image' => $asset . 'real-estate/corporate-tower.png', 'excerpt' => 'A premium commercial destination for ambitious businesses in Gulshan.', 'content' => 'Rivross Corporate Tower offers a polished business address, flexible floor plates and strong access to Dhaka\'s commercial core.' ),
		array( 'slug' => 'rivross-heights', 'title' => 'Rivross Heights', 'type' => 'Apartment', 'location' => 'Bashundhara, Dhaka', 'developer' => 'RIVROSS Developments', 'size' => '1600 sq.ft', 'bedrooms' => '3', 'bathrooms' => '3', 'parking' => '1 Parking', 'status' => 'Ongoing', 'price' => 'BDT 8,400 /sqft', 'price_value' => 8400, 'handover' => 'December 2026', 'image' => $asset . 'companies/business-real-estate.png', 'excerpt' => 'Spacious residences with refined finishes and a strong sense of place.', 'content' => 'Rivross Heights combines generous living spaces, modern amenities and a carefully managed handover journey.' ),
		array( 'slug' => 'rivross-city-center', 'title' => 'Rivross City Center', 'type' => 'Commercial', 'location' => 'Mirpur, Dhaka', 'developer' => 'RIVROSS Commercial', 'size' => '1800 sq.ft', 'bedrooms' => 'Office', 'bathrooms' => 'N/A', 'parking' => '2 Parking', 'status' => 'Ongoing', 'price' => 'BDT 12,500 /sqft', 'price_value' => 12500, 'handover' => 'June 2027', 'image' => $asset . 'companies/companies-hero.png', 'excerpt' => 'A connected mixed-use commercial address for growing enterprises.', 'content' => 'Rivross City Center creates a practical, visible and well-connected base for businesses in Mirpur.' ),
		array( 'slug' => 'rivross-premium-plots', 'title' => 'Rivross Premium Plots', 'type' => 'Land / Plot', 'location' => 'Purbachal, Dhaka', 'developer' => 'RIVROSS Land & Development', 'size' => '5 katha', 'bedrooms' => 'N/A', 'bathrooms' => 'N/A', 'parking' => '30 ft Road', 'status' => 'Ready', 'price' => 'BDT 4,500 /sqft', 'price_value' => 4500, 'handover' => 'Ready for registration', 'image' => $asset . 'real-estate/premium-plots.png', 'excerpt' => 'Ready plots in a planned neighbourhood with wide roads and green surroundings.', 'content' => 'Rivross Premium Plots gives families and investors a clear path to land ownership in the growing Purbachal corridor.' ),
	);
	foreach ( $properties as $property ) {
		$existing = get_page_by_path( $property['slug'], OBJECT, 'rivross_property' );
		if ( $existing ) { continue; }
		$post_id = wp_insert_post( array( 'post_type' => 'rivross_property', 'post_status' => 'publish', 'post_title' => $property['title'], 'post_name' => $property['slug'], 'post_excerpt' => $property['excerpt'], 'post_content' => $property['content'] ) );
		if ( ! $post_id || is_wp_error( $post_id ) ) { continue; }
		wp_set_object_terms( $post_id, $property['type'], 'rivross_property_type' );
		foreach ( $property as $key => $value ) {
			if ( in_array( $key, array( 'slug', 'title', 'type', 'excerpt', 'content' ), true ) ) { continue; }
			update_post_meta( $post_id, '_rivross_property_' . $key, $value );
		}
		update_post_meta( $post_id, '_rivross_property_gallery', implode( "\n", array( $property['image'], $property['image'] ) ) );
	}
	if ( ! get_page_by_path( 'real-estate' ) ) {
		wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Real Estate', 'post_name' => 'real-estate' ) );
	}
	update_option( 'rivross_properties_seeded', 1 );
}
add_action( 'init', 'rivross_seed_properties', 30 );

/** Read one partner specification from the imported source data. */
function rivross_partner_fact_value( $facts, $needle, $default = '' ) {
	foreach ( (array) $facts as $fact ) {
		$title = isset( $fact['title'] ) ? (string) $fact['title'] : '';
		if ( false !== stripos( $title, $needle ) ) {
			return isset( $fact['value'] ) ? (string) $fact['value'] : $default;
		}
	}
	return $default;
}

/** Prefer the collected theme asset while retaining the partner URL as a fallback. */
function rivross_partner_local_asset_url( $slug, $filename, $fallback = '' ) {
	$relative = '/assets/images/real-estate/partner/' . sanitize_title( $slug ) . '/' . sanitize_file_name( $filename );
	return file_exists( get_template_directory() . $relative ) ? get_theme_file_uri( $relative ) : $fallback;
}

/** Import the approved Principal Group portfolio into the existing Properties CPT. */
function rivross_import_partner_properties() {
	if ( file_exists( get_template_directory() . '/data/real-estate-portfolio.json' ) ) {
		return;
	}
	if ( '2' === (string) get_option( 'rivross_partner_properties_imported' ) ) {
		return;
	}
	$data_file = get_template_directory() . '/data/partner-properties.json';
	if ( ! file_exists( $data_file ) ) {
		return;
	}
	$projects = json_decode( (string) file_get_contents( $data_file ), true );
	if ( ! is_array( $projects ) || empty( $projects ) ) {
		return;
	}
	$partner_slugs = array();
	foreach ( $projects as $project ) {
		$slug = sanitize_title( isset( $project['slug'] ) ? $project['slug'] : '' );
		$title = sanitize_text_field( isset( $project['title'] ) ? $project['title'] : '' );
		if ( ! $slug || ! $title ) {
			continue;
		}
		$partner_slugs[] = $slug;
		$facts = isset( $project['facts'] ) && is_array( $project['facts'] ) ? $project['facts'] : array();
		$location = sanitize_text_field( isset( $project['location'] ) ? $project['location'] : '' );
		$status = sanitize_text_field( isset( $project['status'] ) ? $project['status'] : 'Ongoing' );
		if ( ! in_array( $status, array( 'Ongoing', 'Upcoming', 'Completed', 'Ready', 'Handover' ), true ) ) {
			$status = 'Ongoing';
		}
		$type = ucwords( strtolower( sanitize_text_field( isset( $project['type'] ) ? $project['type'] : 'Commercial' ) ) );
		$source_image = esc_url_raw( isset( $project['image'] ) ? $project['image'] : '' );
		$source_hero = esc_url_raw( isset( $project['hero_image'] ) ? $project['hero_image'] : '' );
		$source_glance = esc_url_raw( isset( $project['at_a_glance_image'] ) ? $project['at_a_glance_image'] : '' );
		$source_floor_plan = esc_url_raw( isset( $project['floor_plan'] ) ? $project['floor_plan'] : '' );
		$local_image = rivross_partner_local_asset_url( $slug, 'card.webp', $source_image );
		$local_hero = rivross_partner_local_asset_url( $slug, 'hero.jpg', $source_hero );
		$local_glance = rivross_partner_local_asset_url( $slug, 'at-a-glance.jpg', $source_glance );
		$local_floor_plan = rivross_partner_local_asset_url( $slug, 'floor-plan-01.jpg', $source_floor_plan );
		$size = rivross_partner_fact_value( $facts, 'Size of Units', 'On request' );
		$bedrooms = rivross_partner_fact_value( $facts, 'Number Of Bed Room', 'N/A' );
		$bathrooms = rivross_partner_fact_value( $facts, 'Number Of Toilet', 'N/A' );
		$parking = rivross_partner_fact_value( $facts, 'Number of Car Parking', 'N/A' );
		$address = rivross_partner_fact_value( $facts, 'ADDRESS', $location );
		$excerpt = sprintf( '%s is a %s real-estate development in %s.', $title, $type, $location );
		$content = sprintf( '%s is a partner project located at %s. The project is currently marked as %s. Property specifications, galleries and source references are maintained in the editable property fields below.', $title, $address, $status );
		$existing = get_page_by_path( $slug, OBJECT, 'rivross_property' );
		$post_values = array( 'post_type' => 'rivross_property', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_excerpt' => $excerpt, 'post_content' => $content );
		if ( $existing ) {
			$post_values['ID'] = $existing->ID;
			$post_id = wp_update_post( $post_values, true );
		} else {
			$post_id = wp_insert_post( $post_values, true );
		}
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}
		wp_set_object_terms( $post_id, $type, 'rivross_property_type' );
		$spec_lines = array();
		foreach ( $facts as $fact ) {
			if ( isset( $fact['title'], $fact['value'] ) ) {
				$spec_lines[] = sanitize_text_field( $fact['title'] ) . '||' . sanitize_text_field( $fact['value'] );
			}
		}
		$amenity_lines = array();
		foreach ( (array) ( isset( $project['amenities'] ) ? $project['amenities'] : array() ) as $amenity ) {
			if ( isset( $amenity['title'] ) && $amenity['title'] ) {
				$amenity_lines[] = sanitize_text_field( $amenity['title'] );
			}
		}
		$gallery = array();
		$gallery_index = 1;
		foreach ( (array) ( isset( $project['gallery'] ) ? $project['gallery'] : array() ) as $gallery_item ) {
			$gallery_item = esc_url_raw( $gallery_item );
			if ( ! $gallery_item ) { continue; }
			$extension = pathinfo( (string) parse_url( $gallery_item, PHP_URL_PATH ), PATHINFO_EXTENSION );
			$extension = $extension ? strtolower( $extension ) : 'jpg';
			$local_name = 'gallery-' . str_pad( (string) $gallery_index, 2, '0', STR_PAD_LEFT ) . '.' . $extension;
			$gallery[] = rivross_partner_local_asset_url( $slug, $local_name, $gallery_item );
			$gallery_index++;
		}
		$meta = array(
			'location' => $location,
			'address' => rivross_partner_fact_value( $facts, 'ADDRESS', $location ),
			'developer' => 'Principal Group',
			'type' => $type,
			'land_area' => rivross_partner_fact_value( $facts, 'Land Area' ),
			'structural_consultant' => rivross_partner_fact_value( $facts, 'Structural, Facade & MEP Consultant' ),
			'facing' => rivross_partner_fact_value( $facts, 'Facing of the Land' ),
			'front_roads' => rivross_partner_fact_value( $facts, 'Front Roads' ),
			'basement' => rivross_partner_fact_value( $facts, 'Number of Basement' ),
			'rajuk_approval' => rivross_partner_fact_value( $facts, 'Rajuk Approval Number' ),
			'architectural_consultant' => rivross_partner_fact_value( $facts, 'Architectural Consultant' ),
			'fire_design_consultant' => rivross_partner_fact_value( $facts, 'Fire Design Consultant' ),
			'floors' => rivross_partner_fact_value( $facts, 'Number of Floors' ),
			'size' => $size,
			'bedrooms' => $bedrooms,
			'drawing' => rivross_partner_fact_value( $facts, 'Number Of Drawing' ),
			'dining' => rivross_partner_fact_value( $facts, 'Number Of Dinning' ),
			'kitchen' => rivross_partner_fact_value( $facts, 'Number Of Kitchen' ),
			'bathrooms' => $bathrooms,
			'balcony' => rivross_partner_fact_value( $facts, 'Number Of Balcony' ),
			'units' => rivross_partner_fact_value( $facts, 'Number Of Unit' ),
			'parking' => $parking,
			'status' => $status,
			'price' => 'Price on request',
			'price_value' => '0',
			'handover' => $status,
			'sort_order' => (string) ( isset( $project['sort_order'] ) ? (int) $project['sort_order'] : 0 ),
			'image' => $local_image,
			'hero_image' => $local_hero,
			'at_a_glance_image' => $local_glance,
			'floor_plan' => $local_floor_plan,
			'at_a_glance' => implode( "\n", $spec_lines ),
			'amenities' => implode( "\n", $amenity_lines ),
			'gallery' => implode( "\n", $gallery ),
			'map_url' => esc_url_raw( isset( $project['map_url'] ) ? $project['map_url'] : '' ),
			'video_url' => esc_url_raw( isset( $project['video_url'] ) ? $project['video_url'] : '' ),
			'source_url' => esc_url_raw( isset( $project['source_url'] ) ? $project['source_url'] : '' ),
		);
		foreach ( $meta as $key => $value ) {
			if ( '' === $value ) {
				delete_post_meta( $post_id, '_rivross_property_' . $key );
			} else {
				update_post_meta( $post_id, '_rivross_property_' . $key, $value );
			}
		}
	}
	$legacy_properties = get_posts( array( 'post_type' => 'rivross_property', 'post_status' => 'publish', 'posts_per_page' => -1 ) );
	foreach ( $legacy_properties as $legacy_property ) {
		if ( ! in_array( $legacy_property->post_name, $partner_slugs, true ) ) {
			wp_update_post( array( 'ID' => $legacy_property->ID, 'post_status' => 'draft' ) );
		}
	}
	update_option( 'rivross_partner_properties_imported', '2' );
}
add_action( 'init', 'rivross_import_partner_properties', 35 );

/**
 * Replace the published property catalog with the reviewed PDF portfolio.
 * Existing non-matching records are retained as drafts so the change is reversible.
 */
function rivross_import_pdf_portfolio_projects() {
	$version = '3';
	$minimum_migration_version = '3';
	$imported_version = (string) get_option( 'rivross_pdf_portfolio_imported' );
	/* Once the reviewed catalog has reached v3, dashboard edits remain the source of truth. */
	if ( $imported_version && version_compare( $imported_version, $minimum_migration_version, '>=' ) ) {
		return;
	}
	$data_file = get_template_directory() . '/data/real-estate-portfolio.json';
	if ( ! file_exists( $data_file ) ) {
		return;
	}
	$projects = json_decode( (string) file_get_contents( $data_file ), true );
	if ( ! is_array( $projects ) || 10 !== count( $projects ) ) {
		return;
	}
	$imported_slugs = array();
	$imported_count = 0;
	foreach ( $projects as $project ) {
		$slug = sanitize_title( isset( $project['slug'] ) ? $project['slug'] : '' );
		$title = sanitize_text_field( isset( $project['title'] ) ? $project['title'] : '' );
		if ( ! $slug || ! $title ) {
			continue;
		}
		$image_path = isset( $project['image'] ) ? ltrim( (string) $project['image'], '/' ) : '';
		if ( ! $image_path || ! file_exists( get_template_directory() . '/' . $image_path ) ) {
			continue;
		}
		$image_url = get_theme_file_uri( '/' . $image_path );
		$existing = get_page_by_path( $slug, OBJECT, 'rivross_property' );
		$post_values = array(
			'post_type'    => 'rivross_property',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_excerpt' => sanitize_textarea_field( isset( $project['excerpt'] ) ? $project['excerpt'] : '' ),
			'post_content' => wp_kses_post( isset( $project['content'] ) ? $project['content'] : '' ),
		);
		if ( $existing ) {
			$post_values['ID'] = $existing->ID;
			$post_id = wp_update_post( $post_values, true );
		} else {
			$post_id = wp_insert_post( $post_values, true );
		}
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}
		$type = sanitize_text_field( isset( $project['type'] ) ? $project['type'] : 'Residential' );
		wp_set_object_terms( $post_id, $type, 'rivross_property_type' );
		$meta = array();
		foreach ( rivross_property_fields() as $key => $field ) {
			if ( ! array_key_exists( $key, $project ) ) {
				continue;
			}
			$value = $project[ $key ];
			if ( 'image' === $key || 'hero_image' === $key ) {
				$value = $image_url;
			} elseif ( 'floor_plans' === $key ) {
				$plan_urls = array();
				$plan_labels = array();
				foreach ( (array) $value as $plan ) {
					$plan_path = is_array( $plan ) && isset( $plan['image'] ) ? ltrim( (string) $plan['image'], '/' ) : ltrim( (string) $plan, '/' );
					$plan_label = is_array( $plan ) && isset( $plan['label'] ) ? sanitize_text_field( $plan['label'] ) : '';
					$plan_url = $plan_path && file_exists( get_template_directory() . '/' . $plan_path ) ? get_theme_file_uri( '/' . $plan_path ) : esc_url_raw( $plan_path );
					if ( $plan_url ) {
						$plan_urls[] = $plan_url;
						$plan_labels[] = $plan_label;
					}
				}
				$value = implode( "\n", $plan_urls );
				$meta['floor_plan_labels'] = implode( "\n", $plan_labels );
			} elseif ( 'floor_plan_labels' === $key ) {
				$value = sanitize_textarea_field( implode( "\n", array_map( 'sanitize_text_field', (array) $value ) ) );
			} elseif ( 'source_url' === $key ) {
				$value = isset( $project['source_url'] ) ? esc_url_raw( $project['source_url'] ) : '';
			} elseif ( 'price_value' === $key ) {
				$value = is_numeric( $value ) ? (string) max( 0, (float) $value ) : '';
			} elseif ( 'type' === $key ) {
				$value = $type;
			} elseif ( 'status' === $key ) {
				$options = $field['options'];
				$value = in_array( $value, $options, true ) ? $value : 'Not stated';
			} elseif ( 'url' === $field['type'] ) {
				$value = esc_url_raw( $value );
			} elseif ( 'textarea' === $field['type'] ) {
				$value = in_array( $key, array( 'gallery', 'floor_plans' ), true ) ? rivross_sanitize_gallery_urls( $value ) : sanitize_textarea_field( $value );
			} else {
				$value = sanitize_text_field( (string) $value );
			}
			$meta[ $key ] = $value;
		}
		$meta['image'] = $image_url;
		$meta['hero_image'] = $image_url;
		$meta['gallery'] = '';
		$meta['sort_order'] = (string) ( $imported_count + 1 );
		foreach ( $meta as $key => $value ) {
			if ( '' === $value ) {
				delete_post_meta( $post_id, '_rivross_property_' . $key );
			} else {
				update_post_meta( $post_id, '_rivross_property_' . $key, $value );
			}
		}
		$imported_slugs[] = $slug;
		$imported_count++;
	}
	if ( 10 !== $imported_count ) {
		return;
	}
	$published_properties = get_posts(
		array(
			'post_type'      => 'rivross_property',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'all',
		)
	);
	foreach ( $published_properties as $old_property ) {
		if ( ! in_array( $old_property->post_name, $imported_slugs, true ) ) {
			wp_update_post( array( 'ID' => $old_property->ID, 'post_status' => 'draft' ) );
		}
	}
	$hero_path = isset( $projects[0]['image'] ) ? '/' . ltrim( (string) $projects[0]['image'], '/' ) : '';
	if ( $hero_path && file_exists( get_template_directory() . $hero_path ) ) {
		set_theme_mod( 'rivross_real_estate_hero_image', get_theme_file_uri( $hero_path ) );
	}
	update_option( 'rivross_pdf_portfolio_imported', $version );
}
add_action( 'init', 'rivross_import_pdf_portfolio_projects', 40 );

/**
 * Move imported At-a-Glance lines into the editable structured fields once.
 * Older properties keep their original textarea as a fallback, but after this
 * migration each overview value can be edited independently in the dashboard.
 */
function rivross_migrate_property_fact_fields() {
	if ( '4' === (string) get_option( 'rivross_property_fact_fields_migrated' ) ) {
		return;
	}
	$property_ids = get_posts(
		array(
			'post_type'      => 'rivross_property',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	$aliases = array(
		'address'                => array( 'address' ),
		'land_area'              => array( 'land area' ),
		'structural_consultant'  => array( 'structural facade mep consultant' ),
		'facing'                 => array( 'facing of the land' ),
		'front_roads'            => array( 'front roads' ),
		'basement'               => array( 'number of basement' ),
		'rajuk_approval'         => array( 'rajuk approval number' ),
		'architectural_consultant' => array( 'architectural consultant' ),
		'fire_design_consultant' => array( 'fire design consultant' ),
		'floors'                 => array( 'number of floors' ),
		'size'                   => array( 'size of units' ),
		'parking'                => array( 'number of car parking' ),
		'status'                 => array( 'status' ),
		'bedrooms'               => array( 'number of bed room', 'number of bedroom' ),
		'drawing'                => array( 'number of drawing' ),
		'dining'                 => array( 'number of dinning', 'number of dining' ),
		'kitchen'                => array( 'number of kitchen' ),
		'bathrooms'              => array( 'number of toilet', 'number of bathroom' ),
		'balcony'                => array( 'number of balcony' ),
		'units'                  => array( 'number of unit' ),
	);
	foreach ( $property_ids as $property_id ) {
		$lines = preg_split( '/\r?\n/', (string) rivross_property_meta( $property_id, 'at_a_glance' ) );
		$parsed = array();
		foreach ( $lines as $line ) {
			$parts = explode( '||', $line, 2 );
			if ( count( $parts ) < 2 || '' === trim( $parts[1] ) ) {
				continue;
			}
			$title = strtolower( trim( preg_replace( '/[^a-z0-9]+/', ' ', strtolower( $parts[0] ) ) ) );
			$parsed[ $title ] = sanitize_text_field( $parts[1] );
		}
		foreach ( $aliases as $field => $field_aliases ) {
			if ( '' !== rivross_property_meta( $property_id, $field ) ) {
				continue;
			}
			foreach ( $parsed as $title => $value ) {
				foreach ( $field_aliases as $alias ) {
					if ( false !== strpos( $title, $alias ) ) {
						update_post_meta( $property_id, '_rivross_property_' . $field, $value );
						break 2;
					}
				}
			}
		}
	}
	update_option( 'rivross_property_fact_fields_migrated', '4' );
}
add_action( 'init', 'rivross_migrate_property_fact_fields', 36 );

function rivross_property_flush_rewrite_rules() {
	rivross_register_property_content();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'rivross_property_flush_rewrite_rules' );
