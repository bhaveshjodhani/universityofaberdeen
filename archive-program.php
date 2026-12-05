<?php
/**
 * Programmes Listing & Taxonomy Archive Template (/programmes & /programmes/{term}).
 * Powered by WordPress Interactivity API with no-JS link fallback.
 *
 * @package universityofaberdeen
 */

get_header();

$uoa_active_term   = 'all';
$uoa_page_heading  = __( 'All Programmes', 'universityofaberdeen' );
$uoa_page_subtitle = __( 'Explore our globally accredited Undergraduate and Postgraduate UK degrees offered in Mumbai.', 'universityofaberdeen' );

if ( is_tax( 'program-type' ) ) {
	$uoa_queried = get_queried_object();
	if ( $uoa_queried && ! is_wp_error( $uoa_queried ) ) {
		$uoa_active_term  = sanitize_title( $uoa_queried->slug );
		/* translators: %s: Program type name */
		$uoa_page_heading = sprintf( __( '%s Programmes', 'universityofaberdeen' ), $uoa_queried->name );
	}
}

$uoa_programmes_url = get_post_type_archive_link( 'program' );
if ( ! $uoa_programmes_url ) {
	$uoa_programmes_url = home_url( '/programmes/' );
}

$uoa_filter_terms = function_exists( 'universityofaberdeen_get_ordered_program_types' )
	? universityofaberdeen_get_ordered_program_types()
	: array();

$uoa_initial_render = function_exists( 'universityofaberdeen_render_program_groups_html' )
	? universityofaberdeen_render_program_groups_html( $uoa_active_term )
	: array(
		'html'  => '',
		'count' => 0,
	);

if ( function_exists( 'wp_interactivity_state' ) ) {
	wp_interactivity_state(
		'universityofaberdeen/programs',
		array(
			'activeType' => $uoa_active_term,
			'heading'    => $uoa_page_heading,
			'isLoading'  => false,
			'isEmpty'    => ( 0 === (int) $uoa_initial_render['count'] ),
			'restUrl'    => esc_url_raw( rest_url( 'programs/v1/list' ) ),
			'errorMsg'   => '',
		)
	);
}

ob_start();
?>
<main
	id="main-content"
	class="uoa-programmes-main"
	data-wp-interactive="universityofaberdeen/programs"
>
	<section class="uoa-page-hero">
		<div class="container">
			<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

			<h1 class="uoa-page-hero__title" data-wp-text="state.heading">
				<?php echo esc_html( $uoa_page_heading ); ?>
			</h1>
			<span class="heading-gold-line heading-gold-line--left" aria-hidden="true"></span>
			<p class="uoa-page-hero__subtitle">
				<?php echo esc_html( $uoa_page_subtitle ); ?>
			</p>
		</div>
	</section>

	<section class="section section--light uoa-programmes-section">
		<div class="container">
			<div class="uoa-filter-bar" role="navigation" aria-label="<?php esc_attr_e( 'Filter programmes by level', 'universityofaberdeen' ); ?>">
				<a
					href="<?php echo esc_url( $uoa_programmes_url ); ?>"
					class="uoa-filter-pill <?php echo 'all' === $uoa_active_term ? 'is-active' : ''; ?>"
					data-filter-type="all"
					data-wp-on--click="actions.filterByType"
					data-wp-class--is-active="callbacks.isFilterActive"
					data-wp-bind--aria-current="callbacks.getAriaCurrent"
					<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'filter-all', 'programme-listing', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<?php esc_html_e( 'All', 'universityofaberdeen' ); ?>
				</a>

				<?php foreach ( $uoa_filter_terms as $uoa_term ) : ?>
					<?php
					$uoa_term_link = get_term_link( $uoa_term );
					if ( is_wp_error( $uoa_term_link ) ) {
						continue;
					}
					$uoa_is_active = ( $uoa_active_term === $uoa_term->slug );
					?>
					<a
						href="<?php echo esc_url( $uoa_term_link ); ?>"
						class="uoa-filter-pill <?php echo $uoa_is_active ? 'is-active' : ''; ?>"
						data-filter-type="<?php echo esc_attr( $uoa_term->slug ); ?>"
						data-wp-on--click="actions.filterByType"
						data-wp-class--is-active="callbacks.isFilterActive"
						data-wp-bind--aria-current="callbacks.getAriaCurrent"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'filter-' . sanitize_title( $uoa_term->slug ), 'programme-listing', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php echo esc_html( $uoa_term->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>

			<div
				class="uoa-programs-status uoa-programs-status--loading"
				role="status"
				aria-live="polite"
				data-wp-bind--hidden="!state.isLoading"
				hidden
			>
				<span class="uoa-spinner" aria-hidden="true"></span>
				<span><?php esc_html_e( 'Loading programmes...', 'universityofaberdeen' ); ?></span>
			</div>

			<div
				class="uoa-programs-status uoa-programs-status--error"
				role="alert"
				data-wp-bind--hidden="!state.errorMsg"
				hidden
			>
				<p data-wp-text="state.errorMsg"></p>
			</div>

			<div
				class="uoa-programs-empty"
				data-wp-bind--hidden="!state.isEmpty"
				<?php echo 0 !== (int) $uoa_initial_render['count'] ? 'hidden' : ''; ?>
			>
				<h2><?php esc_html_e( 'No programmes found', 'universityofaberdeen' ); ?></h2>
				<p><?php esc_html_e( 'There are currently no published programmes matching this selection.', 'universityofaberdeen' ); ?></p>
			</div>

			<div
				id="uoa-programs-results"
				class="uoa-programs-results"
				data-wp-class--is-loading="state.isLoading"
				data-wp-bind--aria-busy="state.isLoading"
			>
				<?php echo $uoa_initial_render['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside program-card and group templates. ?>
			</div>
		</div>
	</section>
</main>
<?php
$uoa_archive_markup = ob_get_clean();

if ( function_exists( 'wp_interactivity_process_directives' ) ) {
	echo wp_interactivity_process_directives( $uoa_archive_markup ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
} else {
	echo $uoa_archive_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

get_footer();
