<?php
/**
 * REST endpoint for Interactivity API programme filtering (GET /wp-json/programs/v1/list).
 *
 * @package universityofaberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the public read-only programmes listing REST route.
 */
function universityofaberdeen_register_programs_list_rest_route() {
	register_rest_route(
		'programs/v1',
		'/list',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'universityofaberdeen_handle_programs_list_request',
			'permission_callback' => '__return_true',
			'args'                => array(
				'type' => array(
					'type'              => 'string',
					'default'           => 'all',
					'sanitize_callback' => 'sanitize_title',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'universityofaberdeen_register_programs_list_rest_route' );

/**
 * Return rendered program cards HTML and metadata for a given program-type filter.
 *
 * @param WP_REST_Request $request REST request instance.
 * @return WP_REST_Response
 */
function universityofaberdeen_handle_programs_list_request( WP_REST_Request $request ) {
	$type = sanitize_title( (string) $request->get_param( 'type' ) );
	if ( '' === $type ) {
		$type = 'all';
	}

	if ( 'all' !== $type && ! term_exists( $type, 'program-type' ) ) {
		return new WP_REST_Response(
			array(
				'type'  => $type,
				'count' => 0,
				'html'  => '',
				'title' => __( 'Programmes', 'universityofaberdeen' ),
			),
			200
		);
	}

	$rendered = universityofaberdeen_render_program_groups_html( $type );

	$heading = __( 'All Programmes', 'universityofaberdeen' );
	if ( 'all' !== $type ) {
		$term = get_term_by( 'slug', $type, 'program-type' );
		if ( $term && ! is_wp_error( $term ) ) {
			/* translators: %s: Program type name */
			$heading = sprintf( __( '%s Programmes', 'universityofaberdeen' ), $term->name );
		}
	}

	return new WP_REST_Response(
		array(
			'type'  => $type,
			'count' => (int) $rendered['count'],
			'html'  => $rendered['html'],
			'title' => $heading,
		),
		200
	);
}
