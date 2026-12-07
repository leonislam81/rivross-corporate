<?php
/**
 * Property card shared by the home page and Real Estate listing.
 *
 * @package Rivross_Corporate
 */

$property_id = (int) $args['property_id'];
$featured    = ! empty( $args['featured'] );
$title       = get_the_title( $property_id );
$url         = get_permalink( $property_id );
$terms       = get_the_terms( $property_id, 'rivross_property_type' );
$type_label  = ! empty( $terms ) && ! is_wp_error( $terms ) ? $terms[0]->name : rivross_property_meta( $property_id, 'type', __( 'Property', 'rivross-corporate' ) );
$status      = rivross_property_meta( $property_id, 'status' );
$location    = rivross_property_meta( $property_id, 'location' );
$price       = rivross_property_meta( $property_id, 'price' );
$price_options = preg_split( '~\s+/\s+(?=BDT\s)~i', $price, -1, PREG_SPLIT_NO_EMPTY );
$price_basis = rivross_property_meta( $property_id, 'price_basis' );
$image_type  = rivross_property_meta( $property_id, 'image_type', __( 'Exterior concept', 'rivross-corporate' ) );
$heading_tag = $featured ? 'h3' : 'h2';

$specs = array(
	'ruler' => rivross_property_meta( $property_id, 'size' ),
	'bed'   => rivross_property_meta( $property_id, 'bedrooms' ),
);
if ( ! $featured ) {
	$specs['car'] = rivross_property_meta( $property_id, 'parking' );
}

$specs = array_filter(
	$specs,
	static function ( $value ) {
		return ! in_array( strtolower( trim( (string) $value ) ), array( '', 'n/a', 'na', '-', 'not stated' ), true );
	}
);

if ( isset( $specs['bed'] ) ) {
	/* translators: %s: bedroom count or range. */
	$specs['bed'] = sprintf( __( '%s beds', 'rivross-corporate' ), $specs['bed'] );
}
?>
<article class="estate-card">
	<a class="estate-card__media" href="<?php echo esc_url( $url ); ?>">
		<img src="<?php echo esc_url( rivross_property_image_url( $property_id ) ); ?>" alt="<?php echo esc_attr( $title . ' — ' . $image_type ); ?>" loading="lazy" decoding="async">
	</a>
	<div class="estate-card__body">
		<div class="estate-card__labels">
			<span class="estate-card__type"><?php echo esc_html( $type_label ); ?></span>
			<?php if ( $status && 'Not stated' !== $status ) : ?>
				<span class="estate-card__status"><?php echo esc_html( $status ); ?></span>
			<?php endif; ?>
		</div>
		<<?php echo $heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed heading tag. ?> class="estate-card__title">
			<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a>
		</<?php echo $heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed heading tag. ?>>
		<?php if ( $location ) : ?>
			<p class="estate-card__location"><?php echo rivross_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $location ); ?></p>
		<?php endif; ?>

		<?php if ( $specs ) : ?>
			<ul class="estate-card__specs">
				<?php foreach ( $specs as $icon => $value ) : ?>
					<li><?php echo rivross_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $value ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<div class="estate-card__footer">
			<?php foreach ( $price_options as $price_option ) : ?>
				<strong class="estate-card__price"><?php echo esc_html( $price_option ); ?></strong>
			<?php endforeach; ?>
			<?php if ( $price_basis ) : ?>
				<small class="estate-card__price-note"><?php echo esc_html( $price_basis ); ?></small>
			<?php endif; ?>
			<a class="estate-card__cta" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View details for %s', 'rivross-corporate' ), $title ) ); ?>">
				<?php esc_html_e( 'View Details', 'rivross-corporate' ); ?>
				<?php echo rivross_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</article>
