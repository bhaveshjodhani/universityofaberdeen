<?php
/**
 * Context-aware Breadcrumbs component with click tracking.
 *
 * @package universityofaberdeen
 */

if ( ! function_exists( 'universityofaberdeen_get_breadcrumbs' ) ) {
	return;
}

$uoa_breadcrumbs = universityofaberdeen_get_breadcrumbs();
if ( empty( $uoa_breadcrumbs ) ) {
	return;
}
?>
<nav class="uoa-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'universityofaberdeen' ); ?>">
	<ol class="uoa-breadcrumbs__list">
		<?php foreach ( $uoa_breadcrumbs as $uoa_index => $uoa_crumb ) : ?>
			<li class="uoa-breadcrumbs__item">
				<?php if ( ! empty( $uoa_crumb['is_current'] ) ) : ?>
					<span class="uoa-breadcrumbs__current" aria-current="page">
						<?php echo esc_html( $uoa_crumb['label'] ); ?>
					</span>
				<?php else : ?>
					<a
						href="<?php echo esc_url( $uoa_crumb['url'] ); ?>"
						class="uoa-breadcrumbs__link"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', $uoa_crumb['track_label'], 'breadcrumbs', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php echo esc_html( $uoa_crumb['label'] ); ?>
					</a>
				<?php endif; ?>
				<?php if ( $uoa_index < count( $uoa_breadcrumbs ) - 1 ) : ?>
					<span class="uoa-breadcrumbs__sep" aria-hidden="true">/</span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
