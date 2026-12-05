<?php
/**
 * Sample Programs Seeder (10 programs: 5 Undergraduate, 5 Postgraduate) + WP-CLI support.
 *
 * @package universityofaberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Import a theme asset image into the WordPress Media Library once.
 *
 * @param string $filename Image filename inside theme assets/images/.
 * @return int Attachment ID or 0 on failure.
 */
function universityofaberdeen_seed_media_asset( $filename ) {
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'posts_per_page' => 1,
			'post_status'    => 'inherit',
			'meta_key'       => '_uoa_seed_asset',
			'meta_value'     => sanitize_file_name( $filename ),
			'fields'         => 'ids',
		)
	);

	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	$source_path = get_template_directory() . '/assets/images/' . sanitize_file_name( $filename );
	if ( ! file_exists( $source_path ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$upload_dir = wp_upload_dir();
	if ( ! empty( $upload_dir['error'] ) ) {
		return 0;
	}

	$target_name = wp_unique_filename( $upload_dir['path'], sanitize_file_name( $filename ) );
	$target_path = trailingslashit( $upload_dir['path'] ) . $target_name;

	if ( ! copy( $source_path, $target_path ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( $target_name, null );
	$attachment = array(
		'guid'           => trailingslashit( $upload_dir['url'] ) . $target_name,
		'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/png',
		'post_title'     => sanitize_text_field( pathinfo( $filename, PATHINFO_FILENAME ) ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	);

	$attach_id = wp_insert_attachment( $attachment, $target_path );
	if ( is_wp_error( $attach_id ) || ! $attach_id ) {
		return 0;
	}

	$attach_data = wp_generate_attachment_metadata( $attach_id, $target_path );
	wp_update_attachment_metadata( $attach_id, $attach_data );
	update_post_meta( $attach_id, '_uoa_seed_asset', sanitize_file_name( $filename ) );

	return (int) $attach_id;
}

/**
 * Return the dataset of 10 sample University of Aberdeen programs.
 *
 * @return array[]
 */
function universityofaberdeen_get_seed_programs_data() {
	return array(
		array(
			'title'         => 'BSc (Hons) Computing Science & Artificial Intelligence',
			'slug'          => 'bsc-computing-science-ai',
			'type'          => 'undergraduate',
			'academic_year' => '2025-26',
			'duration'      => '3 Years',
			'image'         => 'programme-ug.png',
			'excerpt'       => 'Build strong foundations in software engineering, machine learning, and intelligent systems.',
			'content'       => '<p>Our BSc (Hons) Computing Science &amp; Artificial Intelligence degree combines rigorous theoretical computer science with practical software engineering and applied AI projects delivered in Mumbai.</p><p>Students collaborate with industry mentors on real-world cloud, cybersecurity, and machine learning challenges from year one.</p>',
			'sections'      => array(
				array(
					'title'       => 'Core Curriculum & Labs',
					'description' => 'Algorithms, data structures, neural networks, distributed computing, and ethical AI engineering taught through studio-based coding labs.',
					'image_file'  => 'why-choose.png',
				),
				array(
					'title'       => 'Industry Placements & Careers',
					'description' => 'Graduates progress into roles across software architecture, machine learning engineering, and FinTech product teams.',
					'image_file'  => '',
				),
			),
		),
		array(
			'title'         => 'MA (Hons) Economics & Global Finance',
			'slug'          => 'ma-economics-global-finance',
			'type'          => 'undergraduate',
			'academic_year' => '2025-26',
			'duration'      => '3 Years',
			'image'         => 'why-choose.png',
			'excerpt'       => 'Analyse global financial markets, macroeconomic policy, and quantitative valuation.',
			'content'       => '<p>Designed for aspiring analysts and policy strategists, this honours programme blends macroeconomic theory with hands-on financial modelling and capital market simulations.</p>',
			'sections'      => array(
				array(
					'title'       => 'Quantitative Finance Foundations',
					'description' => 'Econometrics, corporate valuation, derivative pricing, and international monetary economics.',
					'image_file'  => 'stat-tower.png',
				),
				array(
					'title'       => 'Bloomberg & Market Analytics',
					'description' => 'Gain applied experience interpreting live market datasets and authoring investment research briefs.',
					'image_file'  => '',
				),
			),
		),
		array(
			'title'         => 'BSc (Hons) Biomedical & Life Sciences',
			'slug'          => 'bsc-biomedical-life-sciences',
			'type'          => 'undergraduate',
			'academic_year' => '2025-26',
			'duration'      => '4 Years',
			'image'         => 'news-featured.png',
			'excerpt'       => 'Explore molecular genetics, pharmacology, and modern diagnostic laboratory sciences.',
			'content'       => '<p>Rooted in the University of Aberdeen’s 500-year medical heritage, this degree prepares students for biomedical research, diagnostics, and biotechnology leadership.</p>',
			'sections'      => array(
				array(
					'title'       => 'Research-Led Laboratory Training',
					'description' => 'Hands-on wet-lab practicals covering immunology, molecular cell biology, and clinical genomics.',
					'image_file'  => 'news-1.png',
				),
				array(
					'title'       => 'Final Year Honours Dissertation',
					'description' => 'Work alongside active research groups on an independent experimental investigation.',
					'image_file'  => '',
				),
			),
		),
		array(
			'title'         => 'MA (Hons) Business Management & Entrepreneurship',
			'slug'          => 'ma-business-management-entrepreneurship',
			'type'          => 'undergraduate',
			'academic_year' => '2025-26',
			'duration'      => '3 Years',
			'image'         => 'careers-students.png',
			'excerpt'       => 'Develop strategic leadership, venture creation, and global operations expertise.',
			'content'       => '<p>Learn how modern enterprises scale across South Asia and Europe through case-based strategy seminars, venture incubators, and live consultancy briefs.</p>',
			'sections'      => array(
				array(
					'title'       => 'Venture Creation Studio',
					'description' => 'Build, validate, and pitch a live business model to angel investors and alumni founders.',
					'image_file'  => 'student-portrait.png',
				),
				array(
					'title'       => 'Global Strategy & Marketing',
					'description' => 'Master consumer analytics, brand positioning, and sustainable supply chain management.',
					'image_file'  => '',
				),
			),
		),
		array(
			'title'         => 'BSc (Hons) Data Science & Analytics',
			'slug'          => 'bsc-data-science-analytics',
			'type'          => 'undergraduate',
			'academic_year' => '2026-27',
			'duration'      => '3 Years',
			'image'         => 'stat-tower.png',
			'excerpt'       => 'Master statistical modelling, big data pipelines, and cloud analytics architectures.',
			'content'       => '<p>Turn complex organizational datasets into actionable decisions with comprehensive training in Python, R, SQL, Bayesian statistics, and visualization.</p>',
			'sections'      => array(
				array(
					'title'       => 'Statistical & Cloud Engineering',
					'description' => 'Probability theory, predictive modelling, data warehousing, and real-time streaming analytics.',
					'image_file'  => 'programme-ug.png',
				),
				array(
					'title'       => 'Capstone Data Consultancy',
					'description' => 'Partner with enterprise data teams in Mumbai to deliver a production-grade analytics solution.',
					'image_file'  => '',
				),
			),
		),
		array(
			'title'         => 'MSc Artificial Intelligence & Machine Learning',
			'slug'          => 'msc-artificial-intelligence-ml',
			'type'          => 'postgraduate',
			'academic_year' => '2025-26',
			'duration'      => '1 Year',
			'image'         => 'programme-pg.png',
			'excerpt'       => 'Advance into deep learning, natural language processing, and autonomous decision systems.',
			'content'       => '<p>An intensive postgraduate degree designed for computing and STEM graduates aiming to specialize in foundation models, computer vision, and applied AI deployment.</p>',
			'sections'      => array(
				array(
					'title'       => 'Deep Learning & NLP Specialisation',
					'description' => 'Transformers, reinforcement learning, MLOps pipelines, and trustworthy AI governance.',
					'image_file'  => 'why-choose.png',
				),
				array(
					'title'       => 'MSc Research Dissertation',
					'description' => 'Complete a 12-week supervised research project aligned with industry or academic AI labs.',
					'image_file'  => '',
				),
			),
		),
		array(
			'title'         => 'MSc International Banking & Finance',
			'slug'          => 'msc-international-banking-finance',
			'type'          => 'postgraduate',
			'academic_year' => '2025-26',
			'duration'      => '1 Year',
			'image'         => 'sea-link-banner.png',
			'excerpt'       => 'Equip yourself for global investment banking, risk governance, and capital markets.',
			'content'       => '<p>Study corporate finance, quantitative risk management, and sustainable ESG investing in Mumbai’s financial capital with global faculty from Aberdeen.</p>',
			'sections'      => array(
				array(
					'title'       => 'Capital Markets & Risk Frameworks',
					'description' => 'Fixed income markets, portfolio optimization, Basel regulatory standards, and FinTech disruption.',
					'image_file'  => 'alumni-graduates.png',
				),
				array(
					'title'       => 'CFA-Aligned Electives',
					'description' => 'Curriculum mapped closely to professional finance certifications and institutional asset management.',
					'image_file'  => '',
				),
			),
		),
		array(
			'title'         => 'MBA Global Business & Leadership',
			'slug'          => 'mba-global-business-leadership',
			'type'          => 'postgraduate',
			'academic_year' => '2025-26',
			'duration'      => '18 Months',
			'image'         => 'alumni-graduates.png',
			'excerpt'       => 'Accelerate into executive leadership through strategic transformation and cross-border study.',
			'content'       => '<p>Built for experienced professionals ready to lead multinational teams, the Aberdeen MBA blends strategic leadership, digital transformation, and executive coaching.</p>',
			'sections'      => array(
				array(
					'title'       => 'Executive Leadership & Strategy',
					'description' => 'Boardroom decision-making, mergers and acquisitions, and cross-cultural organizational change.',
					'image_file'  => 'careers-students.png',
				),
				array(
					'title'       => 'Global Immersion Residency',
					'description' => 'Optional leadership residency connecting Mumbai cohort leaders with our King’s College campus in Scotland.',
					'image_file'  => '',
				),
			),
		),
		array(
			'title'         => 'MSc Cybersecurity & Cloud Governance',
			'slug'          => 'msc-cybersecurity-cloud-governance',
			'type'          => 'postgraduate',
			'academic_year' => '2026-27',
			'duration'      => '1 Year',
			'image'         => 'news-2.png',
			'excerpt'       => 'Defend critical digital infrastructure with offensive security and enterprise governance.',
			'content'       => '<p>Gain mastery in threat intelligence, network cryptography, cloud-native defense, and ISO/NIST security compliance frameworks.</p>',
			'sections'      => array(
				array(
					'title'       => 'Security Operations & Penetration Testing',
					'description' => 'Hands-on red/blue team exercises, vulnerability assessment, and incident response automation.',
					'image_file'  => 'programme-pg.png',
				),
				array(
					'title'       => 'Enterprise Risk & Compliance',
					'description' => 'Design resilient security architectures aligned with global privacy and financial regulations.',
					'image_file'  => '',
				),
			),
		),
		array(
			'title'         => 'MSc Sustainable Energy & Environmental Systems',
			'slug'          => 'msc-sustainable-energy-systems',
			'type'          => 'postgraduate',
			'academic_year' => '2026-27',
			'duration'      => '2 Years',
			'image'         => 'news-4.png',
			'excerpt'       => 'Lead the clean energy transition with renewable engineering and climate policy expertise.',
			'content'       => '<p>Combining Aberdeen’s global leadership in energy transition with India’s renewable growth, this programme trains engineers and policy specialists for net-zero innovation.</p>',
			'sections'      => array(
				array(
					'title'       => 'Renewable Grids & Storage',
					'description' => 'Solar, offshore wind, green hydrogen systems, and smart microgrid integration.',
					'image_file'  => 'sea-link-banner.png',
				),
				array(
					'title'       => 'Climate Policy & Carbon Economics',
					'description' => 'Evaluate clean-tech investment viability, ESG reporting, and national decarbonization strategies.',
					'image_file'  => '',
				),
			),
		),
	);
}

/**
 * Seed the 10 sample programs (idempotent by post slug).
 *
 * @param bool $force Whether to update existing seeded posts.
 * @return array Summary counts.
 */
function universityofaberdeen_seed_sample_programs( $force = false ) {
	if ( function_exists( 'universityofaberdeen_ensure_default_program_types' ) ) {
		universityofaberdeen_ensure_default_program_types();
	}

	$programs = universityofaberdeen_get_seed_programs_data();
	$created  = 0;
	$skipped  = 0;

	foreach ( $programs as $item ) {
		$existing = get_page_by_path( $item['slug'], OBJECT, 'program' );

		if ( $existing && ! $force ) {
			++$skipped;
			continue;
		}

		$post_args = array(
			'post_type'    => 'program',
			'post_status'  => 'publish',
			'post_title'   => sanitize_text_field( $item['title'] ),
			'post_name'    => sanitize_title( $item['slug'] ),
			'post_excerpt' => sanitize_text_field( $item['excerpt'] ),
			'post_content' => wp_kses_post( $item['content'] ),
		);

		if ( $existing ) {
			$post_args['ID'] = $existing->ID;
			$post_id         = wp_update_post( $post_args, true );
		} else {
			$post_id = wp_insert_post( $post_args, true );
		}

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		$term = get_term_by( 'slug', $item['type'], 'program-type' );
		if ( $term && ! is_wp_error( $term ) ) {
			wp_set_object_terms( $post_id, array( (int) $term->term_id ), 'program-type', false );
		}

		if ( ! empty( $item['image'] ) ) {
			$thumb_id = universityofaberdeen_seed_media_asset( $item['image'] );
			if ( $thumb_id ) {
				set_post_thumbnail( $post_id, $thumb_id );
			}
		}

		update_post_meta( $post_id, 'academic_year', sanitize_text_field( $item['academic_year'] ) );
		update_post_meta( $post_id, 'duration', sanitize_text_field( $item['duration'] ) );

		$sections = array();
		foreach ( $item['sections'] as $section ) {
			$section_image_id = 0;
			if ( ! empty( $section['image_file'] ) ) {
				$section_image_id = universityofaberdeen_seed_media_asset( $section['image_file'] );
			}
			$sections[] = array(
				'title'       => sanitize_text_field( $section['title'] ),
				'description' => wp_kses_post( $section['description'] ),
				'image'       => $section_image_id ? (int) $section_image_id : 0,
			);
		}
		update_post_meta( $post_id, 'content_sections', $sections );

		++$created;
	}

	update_option( 'uoa_programs_seeded', '1', false );

	return array(
		'created' => $created,
		'skipped' => $skipped,
	);
}

/**
 * Automatically seed sample programs once on theme activation if none exist.
 */
function universityofaberdeen_maybe_seed_on_activation() {
	if ( get_option( 'uoa_programs_seeded' ) ) {
		return;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'program',
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'fields'         => 'ids',
		)
	);

	if ( empty( $existing ) ) {
		universityofaberdeen_seed_sample_programs( false );
	}
}
add_action( 'after_switch_theme', 'universityofaberdeen_maybe_seed_on_activation', 20 );

/**
 * Add an admin submenu under Programs to manually seed or refresh sample programs.
 */
function universityofaberdeen_register_seeder_page() {
	add_submenu_page(
		'edit.php?post_type=program',
		__( 'Seed Sample Programs', 'universityofaberdeen' ),
		__( 'Seed Sample Data', 'universityofaberdeen' ),
		'manage_options',
		'uoa-seed-programs',
		'universityofaberdeen_render_seeder_page'
	);
}
add_action( 'admin_menu', 'universityofaberdeen_register_seeder_page' );

/**
 * Render the Seed Sample Data admin utility page with nonce + capability verification.
 */
function universityofaberdeen_render_seeder_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'universityofaberdeen' ) );
	}

	$notice = '';
	if ( isset( $_POST['uoa_seed_action'] ) ) {
		check_admin_referer( 'uoa_seed_programs_nonce', 'uoa_seed_nonce' );
		$force  = ! empty( $_POST['uoa_seed_force'] );
		$result = universityofaberdeen_seed_sample_programs( $force );
		$notice = sprintf(
			/* translators: 1: created count, 2: skipped count */
			esc_html__( 'Seeder completed: %1$d program(s) created/updated, %2$d skipped.', 'universityofaberdeen' ),
			(int) $result['created'],
			(int) $result['skipped']
		);
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Seed Sample Programs', 'universityofaberdeen' ); ?></h1>
		<?php if ( $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Generates 10 sample University of Aberdeen programs (5 Undergraduate and 5 Postgraduate) with featured images, Academic Year, Duration, and Content Sections.', 'universityofaberdeen' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'uoa_seed_programs_nonce', 'uoa_seed_nonce' ); ?>
			<input type="hidden" name="uoa_seed_action" value="1" />
			<p>
				<label>
					<input type="checkbox" name="uoa_seed_force" value="1" />
					<?php esc_html_e( 'Overwrite existing seeded programs if slugs already exist', 'universityofaberdeen' ); ?>
				</label>
			</p>
			<?php submit_button( __( 'Run Program Seeder', 'universityofaberdeen' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Register WP-CLI command `wp uoa seed-programs` if WP-CLI is available.
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'uoa seed-programs',
		function ( $args, $assoc_args ) {
			$force  = isset( $assoc_args['force'] );
			$result = universityofaberdeen_seed_sample_programs( $force );
			WP_CLI::success(
				sprintf(
					'Seeded %d programs (%d skipped).',
					$result['created'],
					$result['skipped']
				)
			);
		}
	);
}
