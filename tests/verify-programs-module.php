<?php
/**
 * Lightweight standalone verification tests for tracking helper, REST payload validation,
 * content section sanitization, and rewrite slug collision protection.
 *
 * Run via: php tests/verify-programs-module.php
 *
 * @package universityofaberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

if ( ! class_exists( 'WP_Error' ) ) {
	class WP_Error {
		public $code;
		public $message;
		public $data;

		public function __construct( $code = '', $message = '', $data = '' ) {
			$this->code    = $code;
			$this->message = $message;
			$this->data    = $data;
		}
	}
}

if ( ! function_exists( 'is_wp_error' ) ) {
	function is_wp_error( $thing ) {
		return $thing instanceof WP_Error;
	}
}
if ( ! function_exists( 'add_action' ) ) {
	function add_action() {}
}
if ( ! function_exists( 'add_filter' ) ) {
	function add_filter() {}
}
if ( ! function_exists( '__' ) ) {
	function __( $text ) {
		return $text;
	}
}
if ( ! function_exists( 'sanitize_text_field' ) ) {
	function sanitize_text_field( $str ) {
		return trim( strip_tags( (string) $str ) );
	}
}
if ( ! function_exists( 'sanitize_title' ) ) {
	function sanitize_title( $title ) {
		$slug = strtolower( trim( strip_tags( (string) $title ) ) );
		$slug = preg_replace( '/[^a-z0-9\-]+/', '-', $slug );
		return trim( (string) $slug, '-' );
	}
}
if ( ! function_exists( 'wp_kses_post' ) ) {
	function wp_kses_post( $data ) {
		return strip_tags( (string) $data, '<p><strong><em><ul><ol><li><a><br>' );
	}
}
if ( ! function_exists( 'wp_strip_all_tags' ) ) {
	function wp_strip_all_tags( $text ) {
		return trim( strip_tags( (string) $text ) );
	}
}
if ( ! function_exists( 'absint' ) ) {
	function absint( $maybeint ) {
		return abs( (int) $maybeint );
	}
}
if ( ! function_exists( 'esc_attr' ) ) {
	function esc_attr( $text ) {
		return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
	}
}
if ( ! function_exists( 'wp_json_encode' ) ) {
	function wp_json_encode( $data, $options = 0 ) {
		return json_encode( $data, $options );
	}
}
if ( ! function_exists( 'wp_parse_url' ) ) {
	function wp_parse_url( $url, $component = -1 ) {
		return parse_url( $url, $component );
	}
}
if ( ! function_exists( 'wp_get_raw_referer' ) ) {
	function wp_get_raw_referer() {
		return '';
	}
}
if ( ! function_exists( 'get_post_type' ) ) {
	function get_post_type( $id ) {
		return $id === 42 ? 'attachment' : 'post';
	}
}
if ( ! function_exists( 'term_exists' ) ) {
	function term_exists( $term, $taxonomy = '' ) {
		return in_array( $term, array( 'undergraduate', 'postgraduate' ), true ) ? 1 : null;
	}
}

require_once dirname( __DIR__ ) . '/inc/tracking-helper.php';
require_once dirname( __DIR__ ) . '/inc/rest-tracking.php';
require_once dirname( __DIR__ ) . '/inc/meta-programs.php';
require_once dirname( __DIR__ ) . '/inc/rewrite-routing.php';

$failures = 0;

function uoa_assert( $condition, $message ) {
	global $failures;
	if ( ! $condition ) {
		++$failures;
		fwrite( STDERR, "FAIL: {$message}\n" );
	} else {
		echo "PASS: {$message}\n";
	}
}

// 1. Test program_track_payload() & program_track_attr()
$link_attr = program_track_attr( 'link', 'Apply Now!', 'programme-overview', 'componentLink' );
uoa_assert( strpos( $link_attr, 'data-track="' ) === 0, 'program_track_attr returns escaped data-track attribute' );
$decoded_attr = json_decode( html_entity_decode( substr( $link_attr, 12, -1 ), ENT_QUOTES, 'UTF-8' ), true );
uoa_assert(
	isset( $decoded_attr['type'], $decoded_attr['event'], $decoded_attr['link']['label'], $decoded_attr['content_data']['sectionName'], $decoded_attr['content_data']['uiComponent'] )
	&& 'click' === $decoded_attr['type']
	&& 'link' === $decoded_attr['event']
	&& 'apply-now' === $decoded_attr['link']['label'],
	'Link payload matches required schema and slugifies label'
);

$btn_payload = program_track_payload( 'button', 'open-enquiry-form', 'programme-overview', 'componentButton' );
uoa_assert(
	'button' === $btn_payload['event'] && 'open-enquiry-form' === $btn_payload['button']['label'] && ! isset( $btn_payload['link'] ),
	'Button payload keys label object under "button"'
);

// 2. Test REST tracking payload validation + unknown-key stripping
$valid = universityofaberdeen_validate_tracking_payload(
	array(
		'type'         => 'click',
		'event'        => 'link',
		'extraEvilKey' => 'should-be-dropped',
		'link'         => array(
			'label'   => 'Apply Now <script>',
			'unknown' => 'drop-me',
		),
		'content_data' => array(
			'sectionName' => 'programme-overview',
			'uiComponent' => 'componentLink',
			'ipAddress'   => '1.2.3.4',
		),
	)
);
uoa_assert( ! is_wp_error( $valid ), 'Valid tracking payload passes validation' );
uoa_assert( ! isset( $valid['extraEvilKey'], $valid['link']['unknown'], $valid['content_data']['ipAddress'] ), 'Unknown keys are stripped from payload' );
uoa_assert( 'apply-now-script' === $valid['link']['label'], 'Label is sanitized to slug' );

$bad_type = universityofaberdeen_validate_tracking_payload( array( 'type' => 'hover', 'event' => 'link' ) );
uoa_assert( is_wp_error( $bad_type ), 'Invalid type is rejected with WP_Error' );

$bad_event = universityofaberdeen_validate_tracking_payload( array( 'type' => 'click', 'event' => 'submit' ) );
uoa_assert( is_wp_error( $bad_event ), 'Unsupported event is rejected with WP_Error' );

// 3. Test page_url sanitization strips domains/queries containing PII
$clean_url = universityofaberdeen_sanitize_page_url( 'https://example.com/programmes/undergraduate?email=test@example.com' );
uoa_assert( '/programmes/undergraduate' === $clean_url, 'Sanitized page_url keeps path only without PII query params' );

// 4. Test repeater sanitization
$sections = universityofaberdeen_sanitize_content_sections(
	array(
		array( 'title' => '<b>Overview</b>', 'description' => '<p>Valid</p><script>alert(1)</script>', 'image' => 42 ),
		array( 'title' => '', 'description' => '', 'image' => 999 ),
	)
);
uoa_assert( count( $sections ) === 1 && 'Overview' === $sections[0]['title'] && 42 === $sections[0]['image'], 'Content sections repeater sanitizes fields and drops invalid/empty rows' );

// 5. Test slug collision protection
uoa_assert(
	'undergraduate-programme' === universityofaberdeen_prevent_program_slug_collision( 'undergraduate', 10, 'publish', 'program' ),
	'Program post slug colliding with program-type term is automatically disambiguated'
);

if ( $failures > 0 ) {
	exit( 1 );
}

echo "\nAll verification checks passed!\n";
