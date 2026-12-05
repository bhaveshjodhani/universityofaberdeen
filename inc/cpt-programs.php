<?php
/**
 * Custom Post Type 'program' and Taxonomy 'program-type' registration.
 *
 * @package universityofaberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the 'program' custom post type.
 */
function universityofaberdeen_register_program_cpt() {
	$labels = array(
		'name'                  => _x( 'Programs', 'Post type general name', 'universityofaberdeen' ),
		'singular_name'         => _x( 'Program', 'Post type singular name', 'universityofaberdeen' ),
		'menu_name'             => _x( 'Programs', 'Admin Menu text', 'universityofaberdeen' ),
		'name_admin_bar'        => _x( 'Program', 'Add New on Toolbar', 'universityofaberdeen' ),
		'add_new'               => __( 'Add New', 'universityofaberdeen' ),
		'add_new_item'          => __( 'Add New Program', 'universityofaberdeen' ),
		'new_item'              => __( 'New Program', 'universityofaberdeen' ),
		'edit_item'             => __( 'Edit Program', 'universityofaberdeen' ),
		'view_item'             => __( 'View Program', 'universityofaberdeen' ),
		'all_items'             => __( 'All Programs', 'universityofaberdeen' ),
		'search_items'          => __( 'Search Programs', 'universityofaberdeen' ),
		'not_found'             => __( 'No programs found.', 'universityofaberdeen' ),
		'not_found_in_trash'    => __( 'No programs found in Trash.', 'universityofaberdeen' ),
		'featured_image'        => _x( 'Program Cover Image', 'Overrides the "Featured Image" phrase', 'universityofaberdeen' ),
		'set_featured_image'    => _x( 'Set cover image', 'Overrides the "Set featured image" phrase', 'universityofaberdeen' ),
		'remove_featured_image' => _x( 'Remove cover image', 'Overrides the "Remove featured image" phrase', 'universityofaberdeen' ),
		'use_featured_image'    => _x( 'Use as cover image', 'Overrides the "Use as featured image" phrase', 'universityofaberdeen' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'rest_base'          => 'programs',
		'query_var'          => true,
		'rewrite'            => array(
			'slug'       => 'programmes',
			'with_front' => false,
		),
		'capability_type'    => 'post',
		'has_archive'        => 'programmes',
		'hierarchical'       => false,
		'menu_position'      => 20,
		'menu_icon'          => 'dashicons-welcome-learn-more',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
	);

	register_post_type( 'program', $args );
}
add_action( 'init', 'universityofaberdeen_register_program_cpt' );

/**
 * Register the hierarchical 'program-type' taxonomy for 'program'.
 */
function universityofaberdeen_register_program_type_taxonomy() {
	$labels = array(
		'name'              => _x( 'Program Types', 'taxonomy general name', 'universityofaberdeen' ),
		'singular_name'     => _x( 'Program Type', 'taxonomy singular name', 'universityofaberdeen' ),
		'search_items'      => __( 'Search Program Types', 'universityofaberdeen' ),
		'all_items'         => __( 'All Program Types', 'universityofaberdeen' ),
		'parent_item'       => __( 'Parent Program Type', 'universityofaberdeen' ),
		'parent_item_colon' => __( 'Parent Program Type:', 'universityofaberdeen' ),
		'edit_item'         => __( 'Edit Program Type', 'universityofaberdeen' ),
		'update_item'       => __( 'Update Program Type', 'universityofaberdeen' ),
		'add_new_item'      => __( 'Add New Program Type', 'universityofaberdeen' ),
		'new_item_name'     => __( 'New Program Type Name', 'universityofaberdeen' ),
		'menu_name'         => __( 'Program Types', 'universityofaberdeen' ),
	);

	$args = array(
		'hierarchical'      => true,
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'query_var'         => true,
		'rewrite'           => array(
			'slug'         => 'programmes',
			'with_front'   => false,
			'hierarchical' => false,
		),
	);

	register_taxonomy( 'program-type', array( 'program' ), $args );
}
add_action( 'init', 'universityofaberdeen_register_program_type_taxonomy', 9 );

/**
 * Ensure default terms 'Undergraduate' and 'Postgraduate' exist in 'program-type'.
 */
function universityofaberdeen_ensure_default_program_types() {
	if ( ! taxonomy_exists( 'program-type' ) ) {
		return;
	}

	$defaults = array(
		'undergraduate' => __( 'Undergraduate', 'universityofaberdeen' ),
		'postgraduate'  => __( 'Postgraduate', 'universityofaberdeen' ),
	);

	foreach ( $defaults as $slug => $label ) {
		if ( ! term_exists( $slug, 'program-type' ) ) {
			wp_insert_term(
				$label,
				'program-type',
				array(
					'slug' => $slug,
				)
			);
		}
	}
}
add_action( 'init', 'universityofaberdeen_ensure_default_program_types', 20 );
