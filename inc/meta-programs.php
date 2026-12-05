<?php
/**
 * Custom post meta registration and custom React metabox handler for 'program'.
 *
 * @package universityofaberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Capability callback for editing program meta via REST or metabox.
 *
 * @param bool   $allowed   Whether the user can add the post meta.
 * @param string $meta_key  The meta key.
 * @param int    $object_id Object ID.
 * @return bool
 */
function universityofaberdeen_program_meta_auth_callback( $allowed, $meta_key, $object_id ) {
	return current_user_can( 'edit_post', $object_id );
}

/**
 * Sanitize the content_sections repeater array consistently across REST and metabox saves.
 *
 * @param mixed $raw Raw repeater data.
 * @return array
 */
function universityofaberdeen_sanitize_content_sections( $raw ) {
	if ( ! is_array( $raw ) ) {
		return array();
	}

	$sanitized = array();
	foreach ( $raw as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$title       = isset( $row['title'] ) ? sanitize_text_field( $row['title'] ) : '';
		$description = isset( $row['description'] ) ? wp_kses_post( $row['description'] ) : '';
		$image_id    = isset( $row['image'] ) ? absint( $row['image'] ) : 0;

		if ( $image_id > 0 && 'attachment' !== get_post_type( $image_id ) ) {
			$image_id = 0;
		}

		if ( '' === $title && '' === trim( wp_strip_all_tags( $description ) ) && 0 === $image_id ) {
			continue;
		}

		$sanitized[] = array(
			'title'       => $title,
			'description' => $description,
			'image'       => $image_id,
		);
	}

	return $sanitized;
}

/**
 * Register program custom post meta with REST API exposure.
 */
function universityofaberdeen_register_program_meta() {
	register_post_meta(
		'program',
		'academic_year',
		array(
			'type'              => 'string',
			'description'       => __( 'Academic intake year, e.g. 2025-26.', 'universityofaberdeen' ),
			'single'            => true,
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => 'universityofaberdeen_program_meta_auth_callback',
			'show_in_rest'      => true,
		)
	);

	register_post_meta(
		'program',
		'duration',
		array(
			'type'              => 'string',
			'description'       => __( 'Program duration, e.g. 3 Years.', 'universityofaberdeen' ),
			'single'            => true,
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => 'universityofaberdeen_program_meta_auth_callback',
			'show_in_rest'      => true,
		)
	);

	register_post_meta(
		'program',
		'content_sections',
		array(
			'type'              => 'array',
			'description'       => __( 'Repeatable program content sections.', 'universityofaberdeen' ),
			'single'            => true,
			'default'           => array(),
			'sanitize_callback' => 'universityofaberdeen_sanitize_content_sections',
			'auth_callback'     => 'universityofaberdeen_program_meta_auth_callback',
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array(
						'type'                 => 'object',
						'additionalProperties' => false,
						'properties'           => array(
							'title'       => array( 'type' => 'string' ),
							'description' => array( 'type' => 'string' ),
							'image'       => array( 'type' => 'integer' ),
						),
					),
				),
			),
		)
	);
}
add_action( 'init', 'universityofaberdeen_register_program_meta' );

/**
 * Register custom React-powered metabox for program details.
 */
function universityofaberdeen_add_program_meta_box() {
	add_meta_box(
		'uoa-program-details',
		__( 'Programme Details & Content Sections', 'universityofaberdeen' ),
		'universityofaberdeen_render_program_meta_box',
		'program',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'universityofaberdeen_add_program_meta_box' );

/**
 * Enqueue compiled React admin UI assets only on program edit screens.
 *
 * @param string $hook_suffix Current admin page hook.
 */
function universityofaberdeen_enqueue_program_admin_assets( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'program' !== $screen->post_type ) {
		return;
	}

	$theme_dir  = get_template_directory();
	$theme_uri  = get_template_directory_uri();
	$script     = $theme_dir . '/build/admin/index.js';
	$style      = $theme_dir . '/build/admin/index.css';
	$asset_file = $theme_dir . '/build/admin/index.asset.php';

	wp_enqueue_media();

	if ( file_exists( $script ) ) {
		$asset_data = file_exists( $asset_file ) ? require $asset_file : array(
			'dependencies' => array( 'wp-element', 'wp-i18n' ),
			'version'      => (string) filemtime( $script ),
		);

		wp_enqueue_script(
			'uoa-program-admin-ui',
			$theme_uri . '/build/admin/index.js',
			$asset_data['dependencies'],
			$asset_data['version'],
			true
		);
	}

	if ( file_exists( $style ) ) {
		wp_enqueue_style(
			'uoa-program-admin-ui',
			$theme_uri . '/build/admin/index.css',
			array(),
			(string) filemtime( $style )
		);
	}
}
add_action( 'admin_enqueue_scripts', 'universityofaberdeen_enqueue_program_admin_assets' );

/**
 * Hydrate repeater rows with image URLs for React UI display.
 *
 * @param int $post_id Program post ID.
 * @return array
 */
function universityofaberdeen_get_hydrated_program_meta( $post_id ) {
	$academic_year = get_post_meta( $post_id, 'academic_year', true );
	$duration      = get_post_meta( $post_id, 'duration', true );
	$sections_raw  = get_post_meta( $post_id, 'content_sections', true );
	$sections      = array();

	if ( is_array( $sections_raw ) ) {
		foreach ( $sections_raw as $index => $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$image_id  = isset( $row['image'] ) ? absint( $row['image'] ) : 0;
			$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : '';

			$sections[] = array(
				'uid'         => 'sec-' . $post_id . '-' . $index,
				'title'       => isset( $row['title'] ) ? (string) $row['title'] : '',
				'description' => isset( $row['description'] ) ? (string) $row['description'] : '',
				'image'       => $image_id,
				'imageUrl'    => $image_url ? $image_url : '',
			);
		}
	}

	return array(
		'academic_year'    => is_string( $academic_year ) ? $academic_year : '',
		'duration'         => is_string( $duration ) ? $duration : '',
		'content_sections' => $sections,
	);
}

/**
 * Render the metabox mount container, hidden JSON sync field, and nonce.
 *
 * @param WP_Post $post Current post object.
 */
function universityofaberdeen_render_program_meta_box( $post ) {
	wp_nonce_field( 'uoa_program_meta_save', 'uoa_program_meta_nonce' );
	$initial_data = universityofaberdeen_get_hydrated_program_meta( $post->ID );
	?>
	<div
		id="uoa-program-meta-root"
		data-initial="<?php echo esc_attr( wp_json_encode( $initial_data ) ); ?>"
	>
		<noscript>
			<p><?php esc_html_e( 'JavaScript is required to use the Programme Details editor.', 'universityofaberdeen' ); ?></p>
		</noscript>
	</div>
	<input
		type="hidden"
		id="uoa-program-meta-payload"
		name="uoa_program_meta_payload"
		value="<?php echo esc_attr( wp_json_encode( $initial_data ) ); ?>"
	/>
	<?php
}

/**
 * Validate, sanitize, and save custom program meta from the metabox submission.
 *
 * @param int $post_id Post ID being saved.
 */
function universityofaberdeen_save_program_meta_box( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['uoa_program_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['uoa_program_meta_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'uoa_program_meta_save' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['uoa_program_meta_payload'] ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- JSON decoded and sanitized per field below.
	$raw_json = wp_unslash( $_POST['uoa_program_meta_payload'] );
	if ( ! is_string( $raw_json ) || strlen( $raw_json ) > 262144 ) {
		return;
	}

	$decoded = json_decode( $raw_json, true );
	if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $decoded ) ) {
		return;
	}

	$academic_year = isset( $decoded['academic_year'] ) ? sanitize_text_field( $decoded['academic_year'] ) : '';
	$duration      = isset( $decoded['duration'] ) ? sanitize_text_field( $decoded['duration'] ) : '';
	$sections_raw  = isset( $decoded['content_sections'] ) ? $decoded['content_sections'] : array();
	$sections      = universityofaberdeen_sanitize_content_sections( $sections_raw );

	update_post_meta( $post_id, 'academic_year', $academic_year );
	update_post_meta( $post_id, 'duration', $duration );
	update_post_meta( $post_id, 'content_sections', $sections );
}
add_action( 'save_post_program', 'universityofaberdeen_save_program_meta_box' );
