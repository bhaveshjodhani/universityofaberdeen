<?php
/**
 * REST endpoint (POST /wp-json/programs/v1/track) and locked JSON Lines logger.
 *
 * @package universityofaberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the click-tracking REST API route.
 */
function universityofaberdeen_register_tracking_rest_route() {
	register_rest_route(
		'programs/v1',
		'/track',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'universityofaberdeen_handle_track_request',
			'permission_callback' => 'universityofaberdeen_tracking_permission_callback',
		)
	);
}
add_action( 'rest_api_init', 'universityofaberdeen_register_tracking_rest_route' );

/**
 * Explicit permission callback for public click tracking.
 *
 * Visitors on the public frontend may not be logged in; this callback permits
 * anonymous telemetry requests while applying lightweight hashed transient rate
 * limiting (without storing raw IP addresses or PII) and optional REST nonce checks.
 *
 * @param WP_REST_Request $request REST request instance.
 * @return bool|WP_Error
 */
function universityofaberdeen_tracking_permission_callback( WP_REST_Request $request ) {
	$nonce = $request->get_header( 'X-WP-Nonce' );
	if ( ! empty( $nonce ) && ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
		return new WP_Error(
			'uoa_invalid_nonce',
			__( 'Invalid security token.', 'universityofaberdeen' ),
			array( 'status' => 403 )
		);
	}

	// Lightweight privacy-preserving rate limit (max 60 events / minute per hashed client key).
	$raw_addr = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$bucket   = 'uoa_trk_' . substr( wp_hash( $raw_addr . gmdate( 'YmdHi' ) ), 0, 16 );
	$count    = (int) get_transient( $bucket );

	if ( $count >= 60 ) {
		return new WP_Error(
			'uoa_rate_limited',
			__( 'Tracking rate limit exceeded.', 'universityofaberdeen' ),
			array( 'status' => 429 )
		);
	}

	set_transient( $bucket, $count + 1, MINUTE_IN_SECONDS );
	return true;
}

/**
 * Validate and sanitize an incoming tracking payload, dropping all unknown keys.
 *
 * @param mixed $raw_payload Raw decoded payload.
 * @return array|WP_Error
 */
function universityofaberdeen_validate_tracking_payload( $raw_payload ) {
	if ( ! is_array( $raw_payload ) ) {
		return new WP_Error( 'uoa_invalid_payload', __( 'Payload must be a JSON object.', 'universityofaberdeen' ), array( 'status' => 400 ) );
	}

	$type = isset( $raw_payload['type'] ) ? $raw_payload['type'] : '';
	if ( 'click' !== $type ) {
		return new WP_Error( 'uoa_invalid_type', __( 'Payload type must be "click".', 'universityofaberdeen' ), array( 'status' => 400 ) );
	}

	$allowed_events = array( 'link', 'button' );
	$event          = isset( $raw_payload['event'] ) ? $raw_payload['event'] : '';
	if ( ! is_string( $event ) || ! in_array( $event, $allowed_events, true ) ) {
		return new WP_Error( 'uoa_invalid_event', __( 'Unsupported tracking event.', 'universityofaberdeen' ), array( 'status' => 400 ) );
	}

	if ( empty( $raw_payload[ $event ] ) || ! is_array( $raw_payload[ $event ] ) ) {
		return new WP_Error( 'uoa_missing_event_data', __( 'Missing event label object.', 'universityofaberdeen' ), array( 'status' => 400 ) );
	}

	$raw_label = isset( $raw_payload[ $event ]['label'] ) ? $raw_payload[ $event ]['label'] : '';
	if ( ! is_string( $raw_label ) ) {
		return new WP_Error( 'uoa_invalid_label', __( 'Event label must be a string.', 'universityofaberdeen' ), array( 'status' => 400 ) );
	}

	$label = sanitize_title( $raw_label );
	if ( '' === $label || strlen( $label ) > 100 ) {
		return new WP_Error( 'uoa_invalid_label_slug', __( 'Event label must be a short non-empty slug.', 'universityofaberdeen' ), array( 'status' => 400 ) );
	}

	$raw_content_data = isset( $raw_payload['content_data'] ) ? $raw_payload['content_data'] : array();
	if ( ! is_array( $raw_content_data ) ) {
		return new WP_Error( 'uoa_invalid_content_data', __( 'content_data must be an object.', 'universityofaberdeen' ), array( 'status' => 400 ) );
	}

	$section_name = isset( $raw_content_data['sectionName'] ) && is_string( $raw_content_data['sectionName'] )
		? substr( sanitize_text_field( $raw_content_data['sectionName'] ), 0, 100 )
		: '';
	$ui_component = isset( $raw_content_data['uiComponent'] ) && is_string( $raw_content_data['uiComponent'] )
		? substr( sanitize_text_field( $raw_content_data['uiComponent'] ), 0, 100 )
		: '';

	if ( '' === $section_name || '' === $ui_component ) {
		return new WP_Error( 'uoa_missing_content_data', __( 'content_data requires sectionName and uiComponent.', 'universityofaberdeen' ), array( 'status' => 400 ) );
	}

	return array(
		'type'         => 'click',
		'event'        => $event,
		$event         => array(
			'label' => $label,
		),
		'content_data' => array(
			'sectionName' => $section_name,
			'uiComponent' => $ui_component,
		),
	);
}

/**
 * Sanitize the relative page_url without storing domain PII, emails, or tokens.
 *
 * @param string $raw_url Raw URL or path sent by client or derived from Referer.
 * @return string
 */
function universityofaberdeen_sanitize_page_url( $raw_url ) {
	if ( ! is_string( $raw_url ) || '' === trim( $raw_url ) ) {
		$raw_url = wp_get_raw_referer();
	}

	$path = wp_parse_url( (string) $raw_url, PHP_URL_PATH );
	if ( ! is_string( $path ) || '' === $path ) {
		return '/';
	}

	$clean_path = '/' . ltrim( sanitize_text_field( $path ), '/' );
	return substr( $clean_path, 0, 255 );
}

/**
 * Resolve the filterable log file path inside protected wp-content/uploads/logs/.
 *
 * @return string
 */
function universityofaberdeen_get_tracking_log_path() {
	$upload_dir = wp_upload_dir();
	$logs_dir   = trailingslashit( $upload_dir['basedir'] ) . 'logs';
	$default    = trailingslashit( $logs_dir ) . 'data-track.log';

	/**
	 * Filter the path where click tracking JSON Lines events are written.
	 *
	 * @param string $default  Default path (wp-content/uploads/logs/data-track.log).
	 * @param string $logs_dir Base logs directory path.
	 */
	return (string) apply_filters( 'program_tracking_log_path', $default, $logs_dir );
}

/**
 * Ensure the protected logs directory and deny files (.htaccess + index.php) exist.
 *
 * @param string $log_dir Directory path.
 * @return bool
 */
function universityofaberdeen_ensure_protected_log_dir( $log_dir ) {
	if ( ! is_dir( $log_dir ) && ! wp_mkdir_p( $log_dir ) ) {
		return false;
	}

	$htaccess_file = trailingslashit( $log_dir ) . '.htaccess';
	if ( ! file_exists( $htaccess_file ) ) {
		$rules = "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\n";
		@file_put_contents( $htaccess_file, $rules, LOCK_EX ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents,WordPress.PHP.NoSilencedErrors.Discouraged
	}

	$index_file = trailingslashit( $log_dir ) . 'index.php';
	if ( ! file_exists( $index_file ) ) {
		@file_put_contents( $index_file, "<?php\n// Silence is golden.\n", LOCK_EX ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents,WordPress.PHP.NoSilencedErrors.Discouraged
	}

	return is_writable( $log_dir ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_is_writable
}

/**
 * Append one JSON Line to the log file using LOCK_EX.
 *
 * @param array $entry Log entry array.
 * @return bool
 */
function universityofaberdeen_write_tracking_log_line( array $entry ) {
	$log_path = universityofaberdeen_get_tracking_log_path();
	$log_dir  = dirname( $log_path );

	if ( ! universityofaberdeen_ensure_protected_log_dir( $log_dir ) ) {
		return false;
	}

	$json_line = wp_json_encode( $entry, JSON_UNESCAPED_SLASHES );
	if ( false === $json_line ) {
		return false;
	}

	$handle = @fopen( $log_path, 'ab' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen,WordPress.PHP.NoSilencedErrors.Discouraged
	if ( ! $handle ) {
		return false;
	}

	$written = false;
	if ( flock( $handle, LOCK_EX ) ) {
		$bytes   = fwrite( $handle, $json_line . "\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
		$written = ( false !== $bytes );
		fflush( $handle );
		flock( $handle, LOCK_UN );
	}
	fclose( $handle ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose

	return $written;
}

/**
 * Handle POST /wp-json/programs/v1/track requests.
 *
 * @param WP_REST_Request $request REST request instance.
 * @return WP_REST_Response|WP_Error
 */
function universityofaberdeen_handle_track_request( WP_REST_Request $request ) {
	$raw_body = $request->get_body();
	if ( strlen( $raw_body ) > 4096 ) {
		return new WP_Error(
			'uoa_payload_too_large',
			__( 'Request body exceeds maximum allowed size.', 'universityofaberdeen' ),
			array( 'status' => 413 )
		);
	}

	$body = $request->get_json_params();
	if ( empty( $body ) && '' !== trim( $raw_body ) ) {
		$decoded = json_decode( $raw_body, true );
		if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $decoded ) ) {
			return new WP_Error(
				'uoa_malformed_json',
				__( 'Malformed JSON body.', 'universityofaberdeen' ),
				array( 'status' => 400 )
			);
		}
		$body = $decoded;
	}

	if ( ! is_array( $body ) ) {
		return new WP_Error(
			'uoa_empty_body',
			__( 'Empty or invalid tracking body.', 'universityofaberdeen' ),
			array( 'status' => 400 )
		);
	}

	// Support either wrapped { page_url, payload } or direct payload object.
	$raw_payload = isset( $body['payload'] ) && is_array( $body['payload'] ) ? $body['payload'] : $body;
	$validated   = universityofaberdeen_validate_tracking_payload( $raw_payload );

	if ( is_wp_error( $validated ) ) {
		return $validated;
	}

	$raw_page_url = isset( $body['page_url'] ) ? (string) $body['page_url'] : '';
	$log_entry    = array(
		'timestamp' => gmdate( 'c' ),
		'page_url'  => universityofaberdeen_sanitize_page_url( $raw_page_url ),
		'payload'   => $validated,
	);

	$saved = universityofaberdeen_write_tracking_log_line( $log_entry );
	if ( ! $saved ) {
		return new WP_REST_Response(
			array(
				'logged'  => false,
				'message' => __( 'Event accepted; log storage unavailable.', 'universityofaberdeen' ),
			),
			202
		);
	}

	return new WP_REST_Response(
		array(
			'logged' => true,
		),
		200
	);
}

/**
 * Bonus: Schedule daily cleanup for tracking logs older than 30 days.
 */
function universityofaberdeen_schedule_log_cleanup() {
	if ( ! wp_next_scheduled( 'uoa_cleanup_old_tracking_logs' ) ) {
		wp_schedule_event( time() + DAY_IN_SECONDS, 'daily', 'uoa_cleanup_old_tracking_logs' );
	}
}
add_action( 'init', 'universityofaberdeen_schedule_log_cleanup' );

/**
 * Remove rotated/daily log files older than 30 days in uploads/logs/.
 */
function universityofaberdeen_run_log_cleanup() {
	$log_dir = dirname( universityofaberdeen_get_tracking_log_path() );
	if ( ! is_dir( $log_dir ) ) {
		return;
	}

	$files = glob( trailingslashit( $log_dir ) . '*.log' );
	if ( ! is_array( $files ) ) {
		return;
	}

	$cutoff = time() - ( 30 * DAY_IN_SECONDS );
	foreach ( $files as $file ) {
		if ( is_file( $file ) && filemtime( $file ) < $cutoff ) {
			@unlink( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink,WordPress.PHP.NoSilencedErrors.Discouraged
		}
	}
}
add_action( 'uoa_cleanup_old_tracking_logs', 'universityofaberdeen_run_log_cleanup' );
