<?php
/**
 * Shortcode-free Program Card helper and cached Program query helpers.
 *
 * @package universityofaberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render one reusable Program Card anywhere via a shortcode-free helper function.
 *
 * @param int   $post_id Program post ID.
 * @param array $args    Optional display/tracking overrides.
 */
function universityofaberdeen_program_card( $post_id = 0, $args = array() ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	if ( ! $post_id || 'program' !== get_post_type( $post_id ) ) {
		return;
	}

	$template_args = wp_parse_args(
		$args,
		array(
			'post_id'     => $post_id,
			'section'     => 'programme-listing',
			'heading_tag' => 'h3',
		)
	);

	get_template_part( 'template-parts/program-card', null, $template_args );
}

/**
 * Return ordered program-type terms (Undergraduate first, Postgraduate second, then others).
 *
 * @return WP_Term[]
 */
function universityofaberdeen_get_ordered_program_types() {
	if ( ! taxonomy_exists( 'program-type' ) ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'program-type',
			'hide_empty' => false,
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return array();
	}

	$priority = array(
		'undergraduate' => 1,
		'postgraduate'  => 2,
	);

	usort(
		$terms,
		function ( $a, $b ) use ( $priority ) {
			$pa = isset( $priority[ $a->slug ] ) ? $priority[ $a->slug ] : 99;
			$pb = isset( $priority[ $b->slug ] ) ? $priority[ $b->slug ] : 99;
			if ( $pa === $pb ) {
				return strcmp( $a->name, $b->name );
			}
			return $pa - $pb;
		}
	);

	return $terms;
}

/**
 * Fetch program IDs grouped by program-type slug, with transient caching.
 *
 * @param string $type_slug 'all' or a specific program-type term slug.
 * @return array[] List of groups: [ 'term' => WP_Term, 'post_ids' => int[] ].
 */
function universityofaberdeen_get_grouped_programs( $type_slug = 'all' ) {
	$type_slug = sanitize_title( $type_slug );
	if ( '' === $type_slug ) {
		$type_slug = 'all';
	}

	$cache_key = 'uoa_programs_group_' . $type_slug;
	$cached    = get_transient( $cache_key );
	if ( false !== $cached && is_array( $cached ) ) {
		return $cached;
	}

	$terms = universityofaberdeen_get_ordered_program_types();
	if ( 'all' !== $type_slug ) {
		$terms = array_values(
			array_filter(
				$terms,
				function ( $term ) use ( $type_slug ) {
					return $term->slug === $type_slug;
				}
			)
		);
	}

	$groups = array();
	foreach ( $terms as $term ) {
		$query = new WP_Query(
			array(
				'post_type'              => 'program',
				'post_status'            => 'publish',
				'posts_per_page'         => 50,
				'orderby'                => 'title',
				'order'                  => 'ASC',
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'tax_query'              => array(
					array(
						'taxonomy' => 'program-type',
						'field'    => 'term_id',
						'terms'    => (int) $term->term_id,
					),
				),
			)
		);

		$groups[] = array(
			'term'     => $term,
			'post_ids' => array_map( 'absint', $query->posts ),
		);
	}

	set_transient( $cache_key, $groups, 5 * MINUTE_IN_SECONDS );

	return $groups;
}

/**
 * Render grouped HTML markup for /programmes and REST filter responses.
 *
 * @param string $type_slug 'all' or a specific term slug.
 * @return array{html: string, count: int}
 */
function universityofaberdeen_render_program_groups_html( $type_slug = 'all' ) {
	$groups      = universityofaberdeen_get_grouped_programs( $type_slug );
	$total_count = 0;

	ob_start();
	foreach ( $groups as $group ) {
		$term     = $group['term'];
		$post_ids = $group['post_ids'];
		if ( empty( $post_ids ) ) {
			continue;
		}
		$total_count += count( $post_ids );
		?>
		<section class="uoa-program-group" aria-labelledby="uoa-group-<?php echo esc_attr( $term->slug ); ?>">
			<div class="uoa-program-group__header">
				<h2 class="uoa-program-group__title" id="uoa-group-<?php echo esc_attr( $term->slug ); ?>">
					<?php echo esc_html( $term->name ); ?>
				</h2>
				<span class="uoa-program-group__count">
					<?php
					echo esc_html(
						sprintf(
							/* translators: %d: number of programmes */
							_n( '%d Programme', '%d Programmes', count( $post_ids ), 'universityofaberdeen' ),
							count( $post_ids )
						)
					);
					?>
				</span>
			</div>

			<div class="uoa-programs-grid">
				<?php
				foreach ( $post_ids as $program_id ) {
					universityofaberdeen_program_card(
						$program_id,
						array(
							'section'     => 'programme-listing',
							'heading_tag' => 'h3',
						)
					);
				}
				?>
			</div>
		</section>
		<?php
	}
	$html = (string) ob_get_clean();

	return array(
		'html'  => $html,
		'count' => $total_count,
	);
}

/**
 * Invalidate program transient caches whenever programs or program types change.
 */
function universityofaberdeen_clear_program_transients() {
	delete_transient( 'uoa_programs_group_all' );
	$terms = universityofaberdeen_get_ordered_program_types();
	foreach ( $terms as $term ) {
		delete_transient( 'uoa_programs_group_' . $term->slug );
	}
}
add_action( 'save_post_program', 'universityofaberdeen_clear_program_transients' );
add_action( 'deleted_post', 'universityofaberdeen_clear_program_transients' );
add_action( 'created_program-type', 'universityofaberdeen_clear_program_transients' );
add_action( 'edited_program-type', 'universityofaberdeen_clear_program_transients' );
add_action( 'delete_program-type', 'universityofaberdeen_clear_program_transients' );
