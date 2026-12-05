<?php
/**
 * Reusable Program Card component.
 * Displays ONLY: Image, Program name (title), Academic year (meta), Duration (meta).
 *
 * @package universityofaberdeen
 */

$uoa_post_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
if ( ! $uoa_post_id || 'program' !== get_post_type( $uoa_post_id ) ) {
	return;
}

$uoa_section     = isset( $args['section'] ) ? sanitize_key( $args['section'] ) : 'programme-listing';
$uoa_heading_tag = isset( $args['heading_tag'] ) && in_array( $args['heading_tag'], array( 'h2', 'h3', 'h4' ), true )
	? $args['heading_tag']
	: 'h3';

$uoa_title         = get_the_title( $uoa_post_id );
$uoa_permalink     = get_permalink( $uoa_post_id );
$uoa_slug          = get_post_field( 'post_name', $uoa_post_id );
$uoa_academic_year = (string) get_post_meta( $uoa_post_id, 'academic_year', true );
$uoa_duration      = (string) get_post_meta( $uoa_post_id, 'duration', true );
$uoa_thumb_id      = get_post_thumbnail_id( $uoa_post_id );
$uoa_thumb_alt     = $uoa_thumb_id ? (string) get_post_meta( $uoa_thumb_id, '_wp_attachment_image_alt', true ) : '';
if ( '' === trim( $uoa_thumb_alt ) ) {
	$uoa_thumb_alt = $uoa_title;
}
$uoa_fallback_img = get_template_directory_uri() . '/assets/images/programme-ug.png';
?>
<article class="uoa-program-card">
	<a
		href="<?php echo esc_url( $uoa_permalink ); ?>"
		class="uoa-program-card__link"
		<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'program-card-' . sanitize_title( $uoa_slug ), $uoa_section, 'componentCard' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	>
		<div class="uoa-program-card__media">
			<?php if ( $uoa_thumb_id ) : ?>
				<?php
				echo wp_get_attachment_image(
					$uoa_thumb_id,
					'medium_large',
					false,
					array(
						'class'   => 'uoa-program-card__img',
						'alt'     => $uoa_thumb_alt,
						'loading' => 'lazy',
					)
				);
				?>
			<?php else : ?>
				<img
					src="<?php echo esc_url( $uoa_fallback_img ); ?>"
					alt="<?php echo esc_attr( $uoa_thumb_alt ); ?>"
					class="uoa-program-card__img"
					loading="lazy"
				>
			<?php endif; ?>
		</div>

		<div class="uoa-program-card__body">
			<<?php echo tag_escape( $uoa_heading_tag ); ?> class="uoa-program-card__title">
				<?php echo esc_html( $uoa_title ); ?>
			</<?php echo tag_escape( $uoa_heading_tag ); ?>>
			<span class="gold-underline" aria-hidden="true"></span>

			<dl class="uoa-program-card__meta">
				<?php if ( '' !== trim( $uoa_academic_year ) ) : ?>
					<div class="uoa-program-card__meta-item">
						<dt><?php esc_html_e( 'Academic Year', 'universityofaberdeen' ); ?></dt>
						<dd><?php echo esc_html( $uoa_academic_year ); ?></dd>
					</div>
				<?php endif; ?>

				<?php if ( '' !== trim( $uoa_duration ) ) : ?>
					<div class="uoa-program-card__meta-item">
						<dt><?php esc_html_e( 'Duration', 'universityofaberdeen' ); ?></dt>
						<dd><?php echo esc_html( $uoa_duration ); ?></dd>
					</div>
				<?php endif; ?>
			</dl>
		</div>
	</a>
</article>
