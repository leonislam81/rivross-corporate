<?php
/**
 * Seed the bundled partner marks into the WordPress Media Library.
 *
 * @package Rivross_Corporate
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the bundled partner-logo files and their stable media identifiers.
 *
 * @return array<int,array<string,string>>
 */
function rivross_partner_logo_demo_files() {
	$partners = array(
		1 => 'Delstone Homes Ltd',
		2 => 'Europa Group',
		3 => 'Principal Group',
		4 => 'Sky Holidays',
		5 => 'RAK Ceramics',
		6 => 'CleanTech Bangladesh',
	);
	$files = array();
	foreach ( $partners as $index => $partner_name ) {
		$filename        = sprintf( 'partner-logo-%02d.png', $index );
		$files[ $index ] = array(
			'filename' => $filename,
			'path'     => get_theme_file_path( '/assets/images/home/' . $filename ),
			'title'    => $partner_name,
		);
	}

	return $files;
}

/**
 * Find an already-seeded demo attachment by its stable filename marker.
 *
 * @param string $filename Demo filename.
 * @return int
 */
function rivross_find_partner_logo_attachment( $filename ) {
	$attachments = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_rivross_partner_logo_demo',
			'meta_value'     => $filename,
		)
	);

	return ! empty( $attachments ) ? absint( $attachments[0] ) : 0;
}

/**
 * Import bundled demo logos into uploads once per theme version.
 *
 * The admin-init hook also covers sites where the theme files are updated
 * without switching themes, which is common during local development.
 *
 * @return void
 */
function rivross_seed_partner_logo_media() {
	if ( ! current_user_can( 'upload_files' ) ) {
		return;
	}

	$stored_ids    = get_option( 'rivross_partner_logo_attachment_ids', array() );
	$stored_ids    = is_array( $stored_ids ) ? $stored_ids : array();
	$seeded_version = (string) get_option( 'rivross_partner_logo_media_version', '' );
	if ( RIVROSS_THEME_VERSION === $seeded_version && count( $stored_ids ) >= 6 ) {
		return;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$changed = false;
	$complete = true;
	foreach ( rivross_partner_logo_demo_files() as $index => $demo ) {
		$attachment_id = isset( $stored_ids[ $index ] ) ? absint( $stored_ids[ $index ] ) : 0;
		if ( $attachment_id && 'attachment' !== get_post_type( $attachment_id ) ) {
			$attachment_id = 0;
		}
		if ( ! $attachment_id ) {
			$attachment_id = rivross_find_partner_logo_attachment( $demo['filename'] );
		}

		if ( ! $attachment_id && file_exists( $demo['path'] ) ) {
			$tmp_file = wp_tempnam( $demo['filename'] );
			if ( $tmp_file && copy( $demo['path'], $tmp_file ) ) {
				$attachment_id = media_handle_sideload(
					array(
						'name'     => $demo['filename'],
						'type'     => 'image/png',
						'tmp_name' => $tmp_file,
						'error'    => 0,
						'size'     => filesize( $tmp_file ),
					),
					0,
					$demo['title'],
					array(
						'post_title'   => $demo['title'],
						'post_excerpt' => __( 'Bundled RIVROSS partner logo demo mark.', 'rivross-corporate' ),
					)
				);
				if ( is_wp_error( $attachment_id ) ) {
					$attachment_id = 0;
				}
			}
		}

		/* Replace only theme-seeded demo files. Leave any user-selected media untouched. */
		if ( $attachment_id && file_exists( $demo['path'] ) && $demo['filename'] === get_post_meta( $attachment_id, '_rivross_partner_logo_demo', true ) ) {
			$attached_file = get_attached_file( $attachment_id );
			if ( $attached_file && is_file( $attached_file ) ) {
				$source_hash  = hash_file( 'sha256', $demo['path'] );
				$attached_hash = hash_file( 'sha256', $attached_file );
				if ( $source_hash && $source_hash !== $attached_hash ) {
					if ( copy( $demo['path'], $attached_file ) ) {
						wp_update_post(
							array(
								'ID'             => $attachment_id,
								'post_title'     => $demo['title'],
								'post_mime_type' => 'image/png',
							)
						);
						$metadata = wp_generate_attachment_metadata( $attachment_id, $attached_file );
						if ( ! is_wp_error( $metadata ) && ! empty( $metadata ) ) {
							wp_update_attachment_metadata( $attachment_id, $metadata );
						}
					} else {
						$complete = false;
					}
				}
				update_post_meta( $attachment_id, '_wp_attachment_image_alt', $demo['title'] . ' logo' );
			}
		}

		if ( $attachment_id ) {
			update_post_meta( $attachment_id, '_rivross_partner_logo_demo', $demo['filename'] );
			if ( ! isset( $stored_ids[ $index ] ) || absint( $stored_ids[ $index ] ) !== $attachment_id ) {
				$stored_ids[ $index ] = $attachment_id;
				$changed              = true;
			}
		} else {
			$complete = false;
		}
	}

	if ( $changed ) {
		ksort( $stored_ids );
		update_option( 'rivross_partner_logo_attachment_ids', $stored_ids, false );
	}
	if ( $complete ) {
		update_option( 'rivross_partner_logo_media_version', RIVROSS_THEME_VERSION, false );

		/* Add the sixth bundled partner when the saved gallery is still the original five-logo default. */
		$gallery_value = get_theme_mod( 'rivross_home_partner_logo_gallery', null );
		$gallery_urls  = is_string( $gallery_value ) ? json_decode( $gallery_value, true ) : null;
		$default_urls  = array_values( rivross_get_partner_logo_default_urls() );
		if ( is_array( $gallery_urls ) && 5 === count( $gallery_urls ) && 6 === count( $default_urls ) && array_values( $gallery_urls ) === array_slice( $default_urls, 0, 5 ) ) {
			set_theme_mod( 'rivross_home_partner_logo_gallery', wp_json_encode( $default_urls ) );
		}
	}
}
add_action( 'after_switch_theme', 'rivross_seed_partner_logo_media', 25 );
add_action( 'admin_init', 'rivross_seed_partner_logo_media', 30 );

/**
 * Return default partner-logo URLs, preferring Media Library attachments.
 *
 * @return array<int,string>
 */
function rivross_get_partner_logo_default_urls() {
	static $urls = null;
	if ( null !== $urls ) {
		return $urls;
	}

	$urls       = array();
	$stored_ids = get_option( 'rivross_partner_logo_attachment_ids', array() );
	$stored_ids = is_array( $stored_ids ) ? $stored_ids : array();
	foreach ( rivross_partner_logo_demo_files() as $index => $demo ) {
		$attachment_id = isset( $stored_ids[ $index ] ) ? absint( $stored_ids[ $index ] ) : 0;
		$url           = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'full' ) : '';
		if ( ! $url ) {
			$url = get_theme_file_uri( '/assets/images/home/' . $demo['filename'] );
		}
		if ( $url ) {
			$urls[ $index ] = $url;
		}
	}

	return $urls;
}
