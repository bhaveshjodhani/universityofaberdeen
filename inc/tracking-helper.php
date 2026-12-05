<?php
/**
 * Single reusable PHP helper for building and escaping data-track attributes.
 *
 * @package universityofaberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build a structured, sanitized tracking payload array.
 *
 * @param string $event     Allowed event type: 'link' or 'button'.
 * @param string $label     Short slug identifying the clicked element.
 * @param string $section   Logical page section name.
 * @param string $component UI component identifier.
 * @return array
 */
function program_track_payload( $event, $label, $section, $component ) {
	$allowed_events = array( 'link', 'button' );
	$clean_event    = in_array( $event, $allowed_events, true ) ? $event : 'link';
	$clean_label    = sanitize_title( (string) $label );
	if ( '' === $clean_label ) {
		$clean_label = 'unknown';
	}

	return array(
		'type'         => 'click',
		'event'        => $clean_event,
		$clean_event   => array(
			'label' => substr( $clean_label, 0, 100 ),
		),
		'content_data' => array(
			'sectionName' => substr( sanitize_text_field( (string) $section ), 0, 100 ),
			'uiComponent' => substr( sanitize_text_field( (string) $component ), 0, 100 ),
		),
	);
}

/**
 * Build, JSON-encode, and HTML-attribute-escape a data-track attribute string.
 *
 * @param string $event     Allowed event type: 'link' or 'button'.
 * @param string $label     Short slug identifying the clicked element.
 * @param string $section   Logical page section name.
 * @param string $component UI component identifier.
 * @return string Escaped attribute string: data-track="..."
 */
function program_track_attr( $event, $label, $section, $component ) {
	$payload = program_track_payload( $event, $label, $section, $component );
	return 'data-track="' . esc_attr( wp_json_encode( $payload ) ) . '"';
}
