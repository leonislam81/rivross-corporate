<?php
/**
 * RIVROSS Services custom post type, fields and starter catalogue.
 *
 * @package Rivross_Corporate
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Register the editable services catalogue. */
function rivross_register_service_content() {
	register_post_type(
		'rivross_service',
		array(
			'labels' => array(
				'name'          => __( 'Services', 'rivross-corporate' ),
				'singular_name' => __( 'Service', 'rivross-corporate' ),
				'add_new_item'  => __( 'Add New Service', 'rivross-corporate' ),
				'edit_item'     => __( 'Edit Service', 'rivross-corporate' ),
				'new_item'      => __( 'New Service', 'rivross-corporate' ),
				'view_item'     => __( 'View Service', 'rivross-corporate' ),
				'search_items'  => __( 'Search Services', 'rivross-corporate' ),
			),
			'public'             => true,
			'show_ui'            => true,
			'show_in_rest'       => true,
			'menu_position'      => 21,
			'menu_icon'          => 'dashicons-admin-tools',
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'has_archive'        => true,
			'rewrite'            => array( 'slug' => 'services', 'with_front' => false ),
			'publicly_queryable' => true,
		)
	);

	register_taxonomy(
		'rivross_service_category',
		'rivross_service',
		array(
			'labels'            => array( 'name' => __( 'Service Categories', 'rivross-corporate' ), 'singular_name' => __( 'Service Category', 'rivross-corporate' ) ),
			'hierarchical'      => true,
			'show_ui'           => true,
			'show_in_rest'      => true,
			'public'            => false,
			'show_admin_column' => true,
		)
	);
}
add_action( 'init', 'rivross_register_service_content' );

/** Flush once after a theme update so /services/ works without a manual permalink save. */
function rivross_maybe_flush_service_rewrites() {
	$version = defined( 'RIVROSS_THEME_VERSION' ) ? RIVROSS_THEME_VERSION : '1';
	if ( get_option( 'rivross_services_rewrite_version' ) === $version ) {
		return;
	}
	flush_rewrite_rules( false );
	update_option( 'rivross_services_rewrite_version', $version );
}
add_action( 'init', 'rivross_maybe_flush_service_rewrites', 99 );

/** The fields displayed in the service editor. */
function rivross_service_fields() {
	return array(
		'icon'         => array( 'label' => __( 'Service Icon', 'rivross-corporate' ), 'type' => 'text' ),
		'tagline'      => array( 'label' => __( 'Short Tagline', 'rivross-corporate' ), 'type' => 'text' ),
		'intro'        => array( 'label' => __( 'Short Introduction', 'rivross-corporate' ), 'type' => 'textarea' ),
		'highlights'   => array( 'label' => __( 'What We Deliver', 'rivross-corporate' ), 'type' => 'textarea' ),
		'item_descriptions' => array( 'label' => __( 'Service Item Descriptions', 'rivross-corporate' ), 'type' => 'textarea' ),
		'process'      => array( 'label' => __( 'Our Process', 'rivross-corporate' ), 'type' => 'textarea' ),
		'image'        => array( 'label' => __( 'Service Image', 'rivross-corporate' ), 'type' => 'url' ),
		'gallery'      => array( 'label' => __( 'Gallery Images', 'rivross-corporate' ), 'type' => 'textarea' ),
		'inquiry_url'  => array( 'label' => __( 'Contact / Inquiry URL', 'rivross-corporate' ), 'type' => 'url' ),
		'order'        => array( 'label' => __( 'Display Order', 'rivross-corporate' ), 'type' => 'number' ),
	);
}

function rivross_service_meta( $service_id, $field, $default = '' ) {
	$value = get_post_meta( $service_id, '_rivross_service_' . $field, true );
	return '' !== $value ? $value : $default;
}

function rivross_service_image_url( $service_id ) {
	$image = get_the_post_thumbnail_url( $service_id, 'large' );
	if ( $image ) {
		return $image;
	}
	$image = rivross_service_meta( $service_id, 'image' );
	return $image ? esc_url( $image ) : get_theme_file_uri( '/assets/images/services-redesign/services-hero.jpg' );
}

function rivross_service_allowed_icons() {
	return array( 'building', 'grid', 'gear', 'shield', 'briefcase', 'ruler', 'lightbulb', 'hotel', 'sprout', 'folder', 'check' );
}

function rivross_service_icon( $service_id ) {
	$icon = sanitize_key( rivross_service_meta( $service_id, 'icon', 'gear' ) );
	return in_array( $icon, rivross_service_allowed_icons(), true ) ? $icon : 'gear';
}

function rivross_service_add_meta_box() {
	add_meta_box( 'rivross_service_details', __( 'Service Details', 'rivross-corporate' ), 'rivross_service_meta_box_html', 'rivross_service', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'rivross_service_add_meta_box' );

function rivross_service_meta_box_html( $post ) {
	wp_nonce_field( 'rivross_save_service', 'rivross_service_nonce' );
	echo '<p class="description">' . esc_html__( 'These fields power the Services cards and individual service page. Use the Featured Image panel for the primary image, or choose an image from the Media Library below. Use one item per line for highlights, process steps and gallery images.', 'rivross-corporate' ) . '</p><table class="form-table"><tbody>';
	foreach ( rivross_service_fields() as $key => $field ) {
		$value = rivross_service_meta( $post->ID, $key );
		echo '<tr><th><label for="rivross_service_' . esc_attr( $key ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
		if ( 'textarea' === $field['type'] ) {
			if ( 'gallery' === $key ) {
				echo '<textarea class="large-text rivross-media-input rivross-media-gallery" rows="4" id="rivross_service_' . esc_attr( $key ) . '" name="rivross_service_' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea><p><button type="button" class="button rivross-media-button" data-target="rivross_service_' . esc_attr( $key ) . '" data-multiple="1">' . esc_html__( 'Choose / Upload Images', 'rivross-corporate' ) . '</button> <button type="button" class="button rivross-media-clear" data-target="rivross_service_' . esc_attr( $key ) . '">' . esc_html__( 'Clear Gallery', 'rivross-corporate' ) . '</button></p><div class="rivross-media-preview" data-preview-for="rivross_service_' . esc_attr( $key ) . '" style="display:none;max-width:600px;margin-top:8px;"></div>';
			} else {
				echo '<textarea class="large-text" rows="4" id="rivross_service_' . esc_attr( $key ) . '" name="rivross_service_' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
				if ( 'item_descriptions' === $key ) {
					echo '<p class="description">' . esc_html__( 'Enter one short description per line, in the same order as What We Deliver. Each line appears under its matching service item on the single-service page.', 'rivross-corporate' ) . '</p>';
				}
			}
		} elseif ( 'image' === $key ) {
			echo '<input class="regular-text rivross-media-input" type="url" id="rivross_service_' . esc_attr( $key ) . '" name="rivross_service_' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '"> <button type="button" class="button rivross-media-button" data-target="rivross_service_' . esc_attr( $key ) . '">' . esc_html__( 'Choose / Upload Image', 'rivross-corporate' ) . '</button> <button type="button" class="button rivross-media-clear" data-target="rivross_service_' . esc_attr( $key ) . '">' . esc_html__( 'Clear', 'rivross-corporate' ) . '</button><div class="rivross-media-preview" data-preview-for="rivross_service_' . esc_attr( $key ) . '" style="display:none;max-width:180px;margin-top:8px;"></div>';
		} elseif ( 'number' === $field['type'] ) {
			echo '<input class="small-text" type="number" min="0" step="1" id="rivross_service_' . esc_attr( $key ) . '" name="rivross_service_' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
		} else {
			echo '<input class="regular-text" type="text" id="rivross_service_' . esc_attr( $key ) . '" name="rivross_service_' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
			if ( 'icon' === $key ) {
				echo '<p class="description">' . esc_html__( 'Use an icon name such as building, grid, gear, shield, briefcase, ruler, lightbulb, hotel, sprout, folder or check.', 'rivross-corporate' ) . '</p>';
			}
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

function rivross_save_service_meta( $post_id ) {
	if ( ! isset( $_POST['rivross_service_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rivross_service_nonce'] ) ), 'rivross_save_service' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( rivross_service_fields() as $key => $field ) {
		$name = 'rivross_service_' . $key;
		if ( ! isset( $_POST[ $name ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $name ] );
		if ( 'number' === $field['type'] ) {
			$value = is_numeric( $raw ) ? max( 0, absint( $raw ) ) : '';
		} elseif ( 'url' === $field['type'] ) {
			$value = esc_url_raw( $raw );
		} elseif ( 'textarea' === $field['type'] ) {
			$value = 'gallery' === $key ? rivross_sanitize_gallery_urls( $raw ) : sanitize_textarea_field( $raw );
		} elseif ( 'icon' === $key ) {
			$value = in_array( sanitize_key( $raw ), rivross_service_allowed_icons(), true ) ? sanitize_key( $raw ) : 'gear';
		} else {
			$value = sanitize_text_field( $raw );
		}
		if ( '' === $value ) {
			delete_post_meta( $post_id, '_rivross_service_' . $key );
		} else {
			update_post_meta( $post_id, '_rivross_service_' . $key, $value );
		}
	}
}
add_action( 'save_post_rivross_service', 'rivross_save_service_meta' );

function rivross_service_admin_columns( $columns ) {
	$columns['service_category'] = __( 'Category', 'rivross-corporate' );
	$columns['service_order']    = __( 'Order', 'rivross-corporate' );
	return $columns;
}
add_filter( 'manage_rivross_service_posts_columns', 'rivross_service_admin_columns' );

function rivross_service_admin_column_content( $column, $post_id ) {
	if ( 'service_category' === $column ) {
		$terms = get_the_terms( $post_id, 'rivross_service_category' );
		echo esc_html( ! empty( $terms ) && ! is_wp_error( $terms ) ? implode( ', ', wp_list_pluck( $terms, 'name' ) ) : '—' );
	} elseif ( 'service_order' === $column ) {
		echo esc_html( rivross_service_meta( $post_id, 'order', '0' ) );
	}
}
add_action( 'manage_rivross_service_posts_custom_column', 'rivross_service_admin_column_content', 10, 2 );

/** Add a starter catalogue once, leaving later editor changes untouched. */
function rivross_seed_services() {
	if ( get_option( 'rivross_services_seeded' ) ) {
		return;
	}
	$asset = get_theme_file_uri( '/assets/images/' );
	$catalogue = array(
		array( 'slug' => 'doors-architectural-hardware', 'title' => 'Doors & Architectural Hardware', 'category' => 'Building Finishes', 'icon' => 'building', 'tagline' => 'First impressions, engineered beautifully.', 'image' => $asset . 'projects/projects-hero.png', 'excerpt' => 'Premium doors, frames and architectural hardware selected for lasting performance and a refined finish.', 'content' => 'We help homeowners, developers and commercial teams choose, supply and install dependable door systems that look right and perform for years.', 'highlights' => "Main entrance and internal doors\nFire-rated and acoustic door systems\nLocks, handles and architectural hardware\nMeasurement, supply and installation", 'process' => "Understand the brief\nRecommend the right system\nCoordinate measurement and delivery\nComplete installation and handover" ),
		array( 'slug' => 'tiles-ceramics', 'title' => 'Tiles & Ceramics', 'category' => 'Building Finishes', 'icon' => 'grid', 'tagline' => 'Surfaces that shape the character of a space.', 'image' => $asset . 'real-estate/green-heights.png', 'excerpt' => 'Curated tiles and ceramics for residential, hospitality and commercial environments.', 'content' => 'From statement surfaces to reliable everyday finishes, our team helps you select tile formats, textures and specifications that balance design with performance.', 'highlights' => "Wall and floor tiles\nBathroom and kitchen ceramics\nOutdoor and anti-slip solutions\nSupply coordination and installation support", 'process' => "Review the space and usage\nShortlist styles and specifications\nConfirm quantities and samples\nDeliver with installation guidance" ),
		array( 'slug' => 'interior-design-fit-out', 'title' => 'Interior Design & Fit-Out', 'category' => 'Design & Fit-Out', 'icon' => 'ruler', 'tagline' => 'Thoughtful interiors, delivered end to end.', 'image' => $asset . 'companies/business-real-estate.png', 'excerpt' => 'Practical, elegant interior solutions for homes, offices, retail and hospitality spaces.', 'content' => 'RIVROSS brings concept, material selection and site coordination together to create interiors that are comfortable, functional and unmistakably yours.', 'highlights' => "Space planning and concept design\nMaterial and colour direction\nCustom joinery and furniture\nComplete fit-out coordination", 'process' => "Discover your needs\nDevelop the design direction\nApprove drawings and finishes\nCoordinate execution and quality checks" ),
		array( 'slug' => 'plumbing-sanitary-solutions', 'title' => 'Plumbing & Sanitary Solutions', 'category' => 'Building Systems', 'icon' => 'gear', 'tagline' => 'Reliable systems behind every comfortable space.', 'image' => $asset . 'travel/service-hotel-booking.png', 'excerpt' => 'Plumbing fixtures, sanitaryware and installation support for dependable everyday performance.', 'content' => 'We source practical, quality-assured plumbing and sanitary products for new builds, renovations and managed properties.', 'highlights' => "Sanitaryware and bathroom fittings\nWater supply and drainage fixtures\nPumps, valves and accessories\nInstallation and maintenance support", 'process' => "Assess the requirement\nMatch products to specification\nCoordinate delivery\nSupport installation and aftercare" ),
		array( 'slug' => 'electrical-lighting', 'title' => 'Electrical & Lighting', 'category' => 'Building Systems', 'icon' => 'lightbulb', 'tagline' => 'Better light. Smarter, safer spaces.', 'image' => $asset . 'real-estate/corporate-tower.png', 'excerpt' => 'Lighting, electrical accessories and practical solutions for modern spaces.', 'content' => 'Our electrical and lighting offering combines dependable products with a clear understanding of how people use a space.', 'highlights' => "Decorative and architectural lighting\nSwitches, sockets and accessories\nEnergy-conscious solutions\nSupply coordination and technical support", 'process' => "Understand the layout\nRecommend suitable products\nCoordinate quantities and delivery\nSupport installation and final checks" ),
		array( 'slug' => 'glass-aluminium-facade', 'title' => 'Glass, Aluminium & Facade', 'category' => 'Building Finishes', 'icon' => 'shield', 'tagline' => 'Clean lines, strong performance.', 'image' => $asset . 'companies/companies-hero.png', 'excerpt' => 'Glass, aluminium and facade solutions that bring light, durability and a polished exterior.', 'content' => 'We support projects with carefully specified glass and aluminium products for entrances, partitions, windows and facade applications.', 'highlights' => "Aluminium doors and windows\nGlass partitions and shower enclosures\nFacade and screen elements\nMeasurement and installation coordination", 'process' => "Review the design intent\nConfirm measurements and specification\nCoordinate fabrication\nInstall and inspect the finished work" ),
		array( 'slug' => 'paint-finishing-waterproofing', 'title' => 'Paint, Finishing & Waterproofing', 'category' => 'Care & Maintenance', 'icon' => 'sprout', 'tagline' => 'Protection and polish that lasts.', 'image' => $asset . 'tea/tea-commitment.png', 'excerpt' => 'Finishing, protective coatings and waterproofing support for long-lasting spaces.', 'content' => 'The right preparation and finish protect an asset while giving every room a confident, complete appearance.', 'highlights' => "Interior and exterior paint systems\nProtective coatings\nWaterproofing and sealing\nSurface preparation and repair", 'process' => "Inspect the surface\nRecommend the right system\nPrepare and protect the area\nApply, cure and review the finish" ),
		array( 'slug' => 'civil-works-maintenance', 'title' => 'Civil Works & Maintenance', 'category' => 'Care & Maintenance', 'icon' => 'briefcase', 'tagline' => 'Practical support from first fix to final care.', 'image' => $asset . 'home/property-tower.png', 'excerpt' => 'Responsive civil works, repair and maintenance support for properties and workplaces.', 'content' => 'We coordinate the practical work that keeps a property safe, presentable and ready for the people who use it.', 'highlights' => "Minor civil and repair works\nRenovation and refurbishment\nPlanned maintenance coordination\nSnagging and handover support", 'process' => "Inspect and scope the work\nShare a clear plan and estimate\nCoordinate trusted execution\nClose out with a quality review" ),
	);
	foreach ( $catalogue as $service ) {
		if ( get_page_by_path( $service['slug'], OBJECT, 'rivross_service' ) ) {
			continue;
		}
		if ( ! term_exists( $service['category'], 'rivross_service_category' ) ) {
			wp_insert_term( $service['category'], 'rivross_service_category' );
		}
		$post_id = wp_insert_post( array( 'post_type' => 'rivross_service', 'post_status' => 'publish', 'post_title' => $service['title'], 'post_name' => $service['slug'], 'post_excerpt' => $service['excerpt'], 'post_content' => $service['content'] ) );
		if ( ! $post_id || is_wp_error( $post_id ) ) {
			continue;
		}
		wp_set_object_terms( $post_id, $service['category'], 'rivross_service_category' );
		foreach ( $service as $key => $value ) {
			if ( in_array( $key, array( 'slug', 'title', 'category', 'excerpt', 'content' ), true ) ) {
				continue;
			}
			update_post_meta( $post_id, '_rivross_service_' . $key, $value );
		}
		update_post_meta( $post_id, '_rivross_service_order', count( get_posts( array( 'post_type' => 'rivross_service', 'post_status' => 'publish', 'fields' => 'ids', 'numberposts' => -1 ) ) ) );
	}
	update_option( 'rivross_services_seeded', 1 );
}
add_action( 'init', 'rivross_seed_services', 30 );

/**
 * Replace the original demo catalogue with the service groups supplied by
 * RIVROSS. Existing posts are updated in place so their IDs and references
 * remain valid, while the old public slugs receive permanent redirects.
 */
function rivross_migrate_services_catalogue() {
	$migration_version = '2026-12-service-groups-v3';
	if ( get_option( 'rivross_services_catalogue_version' ) === $migration_version ) {
		return;
	}

	$asset_path = '/assets/images/services-redesign/';
	$contact    = home_url( '/contact-us/#contact-form' );
	$services   = array(
		array(
			'old_slug' => 'doors-architectural-hardware',
			'slug' => 'architectural-finishing-services',
			'title' => 'Architectural & Finishing Services',
			'category' => 'Architectural & Finishing Services',
			'icon' => 'building',
			'tagline' => 'Finishing details that bring a space together.',
			'intro' => 'From surface preparation to ceiling details, this service coordinates the finishes that complete residential and commercial spaces.',
			'content' => 'A considered finish starts with the right preparation and materials. RIVROSS can coordinate plaster and wall finishing, tile installation, stone work, painting, polishing and ceiling details to suit the requirements of your space.',
			'highlights' => "Plaster & Wall Finishing\nFloor & Wall Tiles Installation\nMarble & Granite Work\nInterior & Exterior Painting\nPutty, Polish & Finishing\nGypsum & False Ceiling",
			'image' => 'architectural-finishing.jpg',
			'order' => 1,
		),
		array(
			'old_slug' => 'electrical-lighting',
			'slug' => 'electrical-services',
			'title' => 'Electrical Services',
			'category' => 'Electrical Services',
			'icon' => 'lightbulb',
			'tagline' => 'Practical electrical work for modern spaces.',
			'intro' => 'Electrical installation and supply support for homes, offices, and buildings, organized around the requirements of each space.',
			'content' => 'Electrical work can include wiring, fittings, distribution boards, lighting, generator supply and substation or IPS installation. The exact scope is confirmed against the project requirements.',
			'highlights' => "Electrical Wiring\nSwitch, Socket & Fittings\nDistribution Board & Circuit Breaker\nLighting System Installation\nGenerator Supply & Installation\nSubstation & IPS Installation",
			'image' => 'electrical-services.jpg',
			'order' => 2,
		),
		array(
			'old_slug' => 'plumbing-sanitary-solutions',
			'slug' => 'plumbing-sanitary-services',
			'title' => 'Plumbing & Sanitary Services',
			'category' => 'Plumbing & Sanitary Services',
			'icon' => 'gear',
			'tagline' => 'Water and sanitary systems, carefully coordinated.',
			'intro' => 'Plumbing, drainage, bathroom fittings, pumps, and water storage solutions for everyday building use.',
			'content' => 'This service group covers water supply and wastewater lines, sanitary fixtures, bathroom fittings, pumps and reservoir systems. The final selection and installation scope can be set for each project.',
			'highlights' => "Water Supply Line\nDrainage & Wastewater Line\nBathroom Fittings\nCommode, Basin & Shower Installation\nWater Pump Supply & Installation\nWater Reservoir System",
			'image' => 'plumbing-sanitary.jpg',
			'order' => 3,
		),
		array(
			'old_slug' => 'civil-works-maintenance',
			'slug' => 'mechanical-specialized-services',
			'title' => 'Mechanical & Specialized Services',
			'category' => 'Mechanical & Specialized Services',
			'icon' => 'gear',
			'tagline' => 'Essential building systems, brought together.',
			'intro' => 'A coordinated scope covering vertical transport, climate control, fire protection, and building security systems.',
			'content' => 'Mechanical and specialized building systems can include lifts, HVAC and air conditioning, fire protection, alarms, CCTV, security and intercom or network systems. Requirements are scoped for the specific building.',
			'highlights' => "Lift Supply & Installation\nHVAC & Air Conditioning\nFirefighting System\nFire Alarm System\nCCTV & Security System\nIntercom & Networking",
			'image' => 'mechanical-specialized.jpg',
			'order' => 4,
		),
		array(
			'old_slug' => 'glass-aluminium-facade',
			'slug' => 'doors-windows-exterior-services',
			'title' => 'Doors, Windows & Exterior Services',
			'category' => 'Doors, Windows & Exterior Services',
			'icon' => 'shield',
			'tagline' => 'Carefully finished openings and exterior details.',
			'intro' => 'Door, window, glazing, metalwork, facade, and waterproofing work coordinated around the property design.',
			'content' => 'From aluminium and glass work to doors, locks, grills, facade details and waterproofing, this group brings opening and exterior requirements into one project scope.',
			'highlights' => "Aluminium & Glass Work\nThai Aluminium & Window Installation\nDoor, Lock & Fittings\nGrill & Steel Work\nBuilding Facade Work\nWaterproofing Services",
			'image' => 'doors-windows-exterior.jpg',
			'order' => 5,
		),
		array(
			'old_slug' => 'interior-design-fit-out',
			'slug' => 'interior-external-development-services',
			'title' => 'Interior & External Development Services',
			'category' => 'Interior & External Development Services',
			'icon' => 'ruler',
			'tagline' => 'Interior improvements and site development in one scope.',
			'intro' => 'Interior design and joinery alongside boundary, driveway, parking, rooftop, and landscape development work.',
			'content' => 'Interior and external development work can include design implementation, kitchen and wardrobe installation, boundary walls, driveways, parking areas, rooftops and landscaping.',
			'highlights' => "Interior Design & Implementation\nKitchen Cabinet Installation\nWardrobe Installation\nBoundary Wall Construction\nDriveway & Parking Development\nRooftop Development & Landscaping",
			'image' => 'interior-external-development.jpg',
			'order' => 6,
		),
		array(
			'old_slug' => 'paint-finishing-waterproofing',
			'slug' => 'building-management-security-services',
			'title' => 'Building Management & Security Services',
			'category' => 'Building Management & Security Services',
			'icon' => 'shield',
			'tagline' => 'People and building support for day-to-day operations.',
			'intro' => 'Security, on-site management, and support staff services organized around the needs of each property.',
			'content' => 'This group covers security guard services, building management and support staff. Staffing and responsibilities can be aligned with the operating needs of each property.',
			'highlights' => "Security Guard Service\nBuilding Manager Service\nManagement & Support Staff",
			'image' => 'building-management-security.jpg',
			'order' => 7,
		),
		array(
			'old_slug' => 'tiles-ceramics',
			'slug' => 'additional-city-services',
			'title' => 'Additional City Services',
			'category' => 'Additional City Services',
			'icon' => 'briefcase',
			'tagline' => 'Practical support for shared urban spaces.',
			'intro' => 'Property and city support services spanning safety, cleaning, building systems, security, and connectivity.',
			'content' => 'Additional services listed by RIVROSS include fire and safety, cleaning, electromechanical work, plumbing, interior support, lifts, CCTV, security staff and internet service.',
			'highlights' => "Fire & Safety Service\nCleaning Staff Service\nElectromechanical Service\nPlumbing Service\nInterior Service\nLift Service\nCCTV Service\nSecurity Guard Service\nInternet Service",
			'image' => 'additional-city-services.jpg',
			'order' => 8,
		),
	);
	$legacy_slugs = array();

	foreach ( $services as $service ) {
		$post = get_page_by_path( $service['old_slug'], OBJECT, 'rivross_service' );
		if ( ! $post ) {
			$post = get_page_by_path( $service['slug'], OBJECT, 'rivross_service' );
		}
		if ( ! $post ) {
			continue;
		}

		wp_update_post(
			wp_slash(
				array(
					'ID'           => $post->ID,
					'post_name'    => $service['slug'],
					'post_title'   => $service['title'],
					'post_excerpt' => $service['intro'],
					'post_content' => $service['content'],
				)
			)
		);

		$term = term_exists( $service['category'], 'rivross_service_category' );
		if ( ! $term ) {
			$term = wp_insert_term( $service['category'], 'rivross_service_category' );
		}
		if ( ! is_wp_error( $term ) && $term ) {
			$term_id = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
			wp_set_object_terms( $post->ID, array( $term_id ), 'rivross_service_category', false );
		}

		$meta = array(
			'icon'        => $service['icon'],
			'tagline'     => $service['tagline'],
			'intro'       => $service['intro'],
			'highlights'  => $service['highlights'],
			'image'       => get_theme_file_uri( $asset_path . $service['image'] ),
			'inquiry_url' => $contact,
			'order'       => $service['order'],
		);
		foreach ( $meta as $key => $value ) {
			update_post_meta( $post->ID, '_rivross_service_' . $key, $value );
		}
		delete_post_meta( $post->ID, '_rivross_service_gallery' );
		delete_post_meta( $post->ID, '_rivross_service_process' );
		delete_post_meta( $post->ID, '_thumbnail_id' );

		if ( $post->post_name !== $service['slug'] ) {
			$legacy_slugs[ $post->post_name ] = $service['slug'];
		}
		$legacy_slugs[ $service['old_slug'] ] = $service['slug'];
	}

	set_theme_mod( 'rivross_services_hero_image', get_theme_file_uri( '/assets/images/services-redesign/services-hero.jpg' ) );
	set_theme_mod( 'rivross_services_hero_eyebrow', 'RIVROSS GROUP SERVICES' );
	set_theme_mod( 'rivross_services_hero_line_1', 'Complete building services' );
	set_theme_mod( 'rivross_services_hero_line_2', 'for better spaces.' );
	set_theme_mod( 'rivross_services_hero_description', 'Explore practical support for finishes, building systems, interiors and property operations.' );
	set_theme_mod( 'rivross_services_cta_title', 'Have a project in mind?' );
	set_theme_mod( 'rivross_services_cta_description', 'Share your requirement and our team will help identify the right service group.' );
	update_option( 'rivross_service_legacy_slugs', $legacy_slugs );
	update_option( 'rivross_services_catalogue_version', $migration_version );
}
add_action( 'init', 'rivross_migrate_services_catalogue', 31 );

/** Add starter explanations only where an editor has not already entered them. */
function rivross_backfill_service_item_descriptions() {
	$migration_version = '2026-12-service-item-descriptions-v1';
	if ( get_option( 'rivross_service_item_descriptions_version' ) === $migration_version ) {
		return;
	}

	$descriptions = array(
		'architectural-finishing-services' => array(
			'Surface leveling and plaster finishing to prepare walls for their selected final treatment.',
			'Layout and installation of tiles across floors and walls in the agreed rooms and spaces.',
			'Marble and granite work for the surfaces specified in the project scope.',
			'Paint finishes for interior rooms and exterior surfaces, based on the selected materials and scope.',
			'Putty, polishing and related finishing work to prepare surfaces for their final appearance.',
			'Gypsum and false-ceiling elements fitted as part of the interior ceiling finish.',
		),
		'electrical-services' => array(
			'Installation of electrical wiring for the rooms and building areas included in the agreed scope.',
			'Switches, sockets and electrical fittings selected for the layout and intended use of each space.',
			'Distribution boards and circuit breakers arranged for the specified electrical installation.',
			'Lighting fixtures and connections installed according to the selected layout.',
			'Generator supply and installation coordinated with the building power requirements.',
			'Substation and IPS supply or installation for the power needs defined for the project.',
		),
		'plumbing-sanitary-services' => array(
			'Water supply pipework arranged for the fixtures and areas included in the building scope.',
			'Drainage and wastewater pipework for the specified rooms and connections.',
			'Bathroom fittings selected and installed to suit the agreed fixture layout.',
			'Commode, basin and shower installation coordinated with the bathroom layout and plumbing connections.',
			'Water pump supply and installation based on the building water-supply requirements.',
			'Water reservoir systems sized and arranged according to the project requirements.',
		),
		'mechanical-specialized-services' => array(
			'Lift supply and installation coordinated with the building and lift-shaft requirements.',
			'Heating, ventilation and air-conditioning equipment for the specified building areas.',
			'Firefighting equipment and system components included in the agreed building scope.',
			'Fire alarm devices and connections arranged for the specified building areas.',
			'CCTV cameras and related security-system components positioned for the agreed coverage.',
			'Intercom and networking connections planned for the required rooms or common areas.',
		),
		'doors-windows-exterior-services' => array(
			'Aluminium and glass work for the openings and glazed areas identified in the project.',
			'Thai aluminium window frames measured and installed for the specified openings.',
			'Doors, locks and fittings selected to suit the opening and intended use.',
			'Grill and steel work made for the locations and dimensions confirmed for the project.',
			'Exterior facade work coordinated with the building design and specified materials.',
			'Waterproofing applied to the areas and surfaces included in the agreed scope.',
		),
		'interior-external-development-services' => array(
			'Interior design planning followed by implementation of the approved room and finish selections.',
			'Kitchen cabinets fitted to the agreed kitchen layout, storage needs and finish selection.',
			'Wardrobe installation planned around the room dimensions and selected storage layout.',
			'Boundary wall construction according to the site layout and agreed scope.',
			'Driveway and parking development arranged for the property access and parking layout.',
			'Rooftop development and landscaping planned for the available outdoor area.',
		),
		'building-management-security-services' => array(
			'Security guard staffing arranged for the property locations and coverage requested.',
			'Building manager support for day-to-day coordination of the property.',
			'Management and support staff roles arranged around the operating needs of the property.',
		),
		'additional-city-services' => array(
			'Fire and safety support for the building requirements included in the agreed scope.',
			'Cleaning staff service for the areas and schedule requested for the property.',
			'Electromechanical service covering the building equipment identified for the work.',
			'Plumbing service for the water, drainage or fixture needs included in the request.',
			'Interior service for the room improvements or finishing work specified for the property.',
			'Lift service for the lift-related work identified for the building.',
			'CCTV service for the camera or related security-system requirements identified.',
			'Security guard service for the staffing and coverage requested by the property.',
			'Internet service coordinated for the connectivity requirements specified for the site.',
		),
	);

	foreach ( $descriptions as $slug => $items ) {
		$service = get_page_by_path( $slug, OBJECT, 'rivross_service' );
		if ( ! $service || '' !== get_post_meta( $service->ID, '_rivross_service_item_descriptions', true ) ) {
			continue;
		}
		update_post_meta( $service->ID, '_rivross_service_item_descriptions', implode( "\n", $items ) );
	}

	update_option( 'rivross_service_item_descriptions_version', $migration_version );
}
add_action( 'init', 'rivross_backfill_service_item_descriptions', 32 );

/** Redirect old starter service links to their updated single-service pages. */
function rivross_redirect_legacy_service_slugs() {
	if ( is_admin() || ! is_404() ) {
		return;
	}
	$old_slug    = sanitize_title( get_query_var( 'name' ) );
	$legacy_slugs = get_option( 'rivross_service_legacy_slugs', array() );
	if ( empty( $old_slug ) || empty( $legacy_slugs[ $old_slug ] ) ) {
		return;
	}
	$service = get_page_by_path( $legacy_slugs[ $old_slug ], OBJECT, 'rivross_service' );
	if ( $service ) {
		wp_safe_redirect( get_permalink( $service ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'rivross_redirect_legacy_service_slugs', 1 );

function rivross_service_flush_rewrites() {
	rivross_register_service_content();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'rivross_service_flush_rewrites' );

/** Old project archive URLs remain safe while the public navigation moves to Services. */
function rivross_redirect_projects_to_services() {
	if ( is_page( 'projects' ) && ! is_admin() ) {
		wp_safe_redirect( get_post_type_archive_link( 'rivross_service' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'rivross_redirect_projects_to_services', 2 );
