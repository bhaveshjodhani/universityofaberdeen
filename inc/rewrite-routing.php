<?php
/**
 * Custom frontend rewrite rules, collision prevention, titles, and breadcrumbs.
 *
 * @package universityofaberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'UOA_REWRITE_VERSION', '1.0.0' );

/**
 * Register conflict-free rewrite rules for /programmes, /programmes/{term}, and /programmes/{slug}.
 */
function universityofaberdeen_add_program_rewrite_rules() {
	add_rewrite_rule(
		'^programmes/?$',
		'index.php?post_type=program',
		'top'
	);

	add_rewrite_rule(
		'^programmes/page/([0-9]{1,})/?$',
		'index.php?post_type=program&paged=$matches[1]',
		'top'
	);

	$term_slugs = array( 'undergraduate', 'postgraduate' );
	if ( taxonomy_exists( 'program-type' ) ) {
		$fetched_slugs = get_terms(
			array(
				'taxonomy'   => 'program-type',
				'hide_empty' => false,
				'fields'     => 'slugs',
			)
		);
		if ( ! is_wp_error( $fetched_slugs ) && ! empty( $fetched_slugs ) ) {
			$term_slugs = array_unique( array_merge( $term_slugs, $fetched_slugs ) );
		}
	}

	$quoted_slugs = array_map(
		function ( $slug ) {
			return preg_quote( sanitize_title( $slug ), '/' );
		},
		array_filter( $term_slugs )
	);

	if ( ! empty( $quoted_slugs ) ) {
		$term_regex = implode( '|', $quoted_slugs );

		add_rewrite_rule(
			'^programmes/(' . $term_regex . ')/?$',
			'index.php?program-type=$matches[1]',
			'top'
		);

		add_rewrite_rule(
			'^programmes/(' . $term_regex . ')/page/([0-9]{1,})/?$',
			'index.php?program-type=$matches[1]&paged=$matches[2]',
			'top'
		);
	}

	add_rewrite_rule(
		'^programmes/([^/]+)/?$',
		'index.php?program=$matches[1]',
		'top'
	);
}
add_action( 'init', 'universityofaberdeen_add_program_rewrite_rules', 30 );

/**
 * Prevent a program post from ever taking the same slug as a program-type term.
 *
 * @param string $slug          Desired post slug.
 * @param int    $post_id       Post ID.
 * @param string $post_status   Post status.
 * @param string $post_type     Post type.
 * @return string
 */
function universityofaberdeen_prevent_program_slug_collision( $slug, $post_id, $post_status, $post_type ) {
	if ( 'program' !== $post_type ) {
		return $slug;
	}

	if ( term_exists( $slug, 'program-type' ) ) {
		return $slug . '-programme';
	}

	return $slug;
}
add_filter( 'wp_unique_post_slug', 'universityofaberdeen_prevent_program_slug_collision', 10, 4 );

/**
 * Flush rewrite rules cleanly on theme switch.
 */
function universityofaberdeen_flush_program_rewrites() {
	if ( function_exists( 'universityofaberdeen_register_program_cpt' ) ) {
		universityofaberdeen_register_program_cpt();
	}
	if ( function_exists( 'universityofaberdeen_register_program_type_taxonomy' ) ) {
		universityofaberdeen_register_program_type_taxonomy();
	}
	if ( function_exists( 'universityofaberdeen_ensure_default_program_types' ) ) {
		universityofaberdeen_ensure_default_program_types();
	}
	universityofaberdeen_add_program_rewrite_rules();
	flush_rewrite_rules( false );
	update_option( 'uoa_rewrite_version', UOA_REWRITE_VERSION, false );
}
add_action( 'after_switch_theme', 'universityofaberdeen_flush_program_rewrites', 15 );

/**
 * Ensure rewrite rules are flushed once when rewrite version updates.
 */
function universityofaberdeen_maybe_flush_rewrites() {
	if ( get_option( 'uoa_rewrite_version' ) !== UOA_REWRITE_VERSION ) {
		universityofaberdeen_add_program_rewrite_rules();
		flush_rewrite_rules( false );
		update_option( 'uoa_rewrite_version', UOA_REWRITE_VERSION, false );
	}
}
add_action( 'wp_loaded', 'universityofaberdeen_maybe_flush_rewrites', 20 );

/**
 * Flush rewrites when program-type terms are created, edited, or deleted.
 */
function universityofaberdeen_flush_on_program_type_change() {
	delete_option( 'uoa_rewrite_version' );
}
add_action( 'created_program-type', 'universityofaberdeen_flush_on_program_type_change' );
add_action( 'edited_program-type', 'universityofaberdeen_flush_on_program_type_change' );
add_action( 'delete_program-type', 'universityofaberdeen_flush_on_program_type_change' );

/**
 * Route program-type taxonomy archives through archive-program.php.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function universityofaberdeen_route_program_type_template( $template ) {
	if ( is_tax( 'program-type' ) ) {
		$archive_template = locate_template( array( 'archive-program.php' ) );
		if ( $archive_template ) {
			return $archive_template;
		}
	}
	return $template;
}
add_filter( 'template_include', 'universityofaberdeen_route_program_type_template' );

/**
 * Set context-aware document titles for /programmes, /programmes/{term}, and single programs.
 *
 * @param array $title_parts Document title parts.
 * @return array
 */
function universityofaberdeen_program_document_title( $title_parts ) {
	if ( is_post_type_archive( 'program' ) ) {
		$title_parts['title'] = __( 'All Programmes', 'universityofaberdeen' );
	} elseif ( is_tax( 'program-type' ) ) {
		$term = get_queried_object();
		if ( $term && ! is_wp_error( $term ) ) {
			/* translators: %s: Program type name */
			$title_parts['title'] = sprintf( __( '%s Programmes', 'universityofaberdeen' ), $term->name );
		}
	} elseif ( is_singular( 'program' ) ) {
		$terms = get_the_terms( get_queried_object_id(), 'program-type' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$title_parts['title'] = get_the_title() . ' — ' . $terms[0]->name;
		}
	}
	return $title_parts;
}
add_filter( 'document_title_parts', 'universityofaberdeen_program_document_title' );

/**
 * Build context-aware breadcrumb items for Programs pages.
 *
 * @return array[] List of breadcrumb items with label, url, track_label, and is_current.
 */
function universityofaberdeen_get_breadcrumbs() {
	$programmes_url = get_post_type_archive_link( 'program' );
	if ( ! $programmes_url ) {
		$programmes_url = home_url( '/programmes/' );
	}

	$items = array(
		array(
			'label'       => __( 'Home', 'universityofaberdeen' ),
			'url'         => home_url( '/' ),
			'track_label' => 'breadcrumb-home',
			'is_current'  => false,
		),
	);

	if ( is_post_type_archive( 'program' ) ) {
		$items[] = array(
			'label'       => __( 'Programmes', 'universityofaberdeen' ),
			'url'         => $programmes_url,
			'track_label' => 'breadcrumb-programmes',
			'is_current'  => true,
		);
	} elseif ( is_tax( 'program-type' ) ) {
		$term    = get_queried_object();
		$items[] = array(
			'label'       => __( 'Programmes', 'universityofaberdeen' ),
			'url'         => $programmes_url,
			'track_label' => 'breadcrumb-programmes',
			'is_current'  => false,
		);
		if ( $term && ! is_wp_error( $term ) ) {
			$items[] = array(
				'label'       => $term->name,
				'url'         => get_term_link( $term ),
				'track_label' => 'breadcrumb-' . sanitize_title( $term->slug ),
				'is_current'  => true,
			);
		}
	} elseif ( is_singular( 'program' ) ) {
		$post_id = get_queried_object_id();
		$items[] = array(
			'label'       => __( 'Programmes', 'universityofaberdeen' ),
			'url'         => $programmes_url,
			'track_label' => 'breadcrumb-programmes',
			'is_current'  => false,
		);

		$terms = get_the_terms( $post_id, 'program-type' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$term_link = get_term_link( $terms[0] );
			$items[]   = array(
				'label'       => $terms[0]->name,
				'url'         => ! is_wp_error( $term_link ) ? $term_link : $programmes_url,
				'track_label' => 'breadcrumb-' . sanitize_title( $terms[0]->slug ),
				'is_current'  => false,
			);
		}

		$items[] = array(
			'label'       => get_the_title( $post_id ),
			'url'         => get_permalink( $post_id ),
			'track_label' => 'breadcrumb-current-program',
			'is_current'  => true,
		);
	}

	return $items;
}
