<?php
/**
 * Single Program Detail Page Template (/programmes/{program-slug}).
 *
 * @package universityofaberdeen
 */

get_header();

while ( have_posts() ) :
	the_post();

	$uoa_program_id     = get_the_ID();
	$uoa_program_slug   = get_post_field( 'post_name', $uoa_program_id );
	$uoa_academic_year  = (string) get_post_meta( $uoa_program_id, 'academic_year', true );
	$uoa_duration       = (string) get_post_meta( $uoa_program_id, 'duration', true );
	$uoa_sections       = get_post_meta( $uoa_program_id, 'content_sections', true );
	$uoa_terms          = get_the_terms( $uoa_program_id, 'program-type' );
	$uoa_primary_term   = ( $uoa_terms && ! is_wp_error( $uoa_terms ) ) ? $uoa_terms[0] : null;
	$uoa_term_link      = $uoa_primary_term ? get_term_link( $uoa_primary_term ) : '';
	$uoa_programmes_url = get_post_type_archive_link( 'program' );
	if ( ! $uoa_programmes_url ) {
		$uoa_programmes_url = home_url( '/programmes/' );
	}
	$uoa_apply_url = add_query_arg(
		'programme',
		rawurlencode( $uoa_program_slug ),
		trailingslashit( home_url( '/' ) ) . '#register-interest-modal'
	);

	$uoa_schema = array(
		'@context'                => 'https://schema.org',
		'@type'                   => 'EducationalOccupationalProgram',
		'name'                    => get_the_title(),
		'description'             => wp_strip_all_tags( get_the_excerpt() ),
		'url'                     => get_permalink(),
		'timeToComplete'          => $uoa_duration,
		'educationalProgramMode'  => 'Full-time',
		'provider'                => array(
			'@type' => 'CollegeOrUniversity',
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
		),
	);
	?>
	<script type="application/ld+json"><?php echo wp_json_encode( $uoa_schema, JSON_UNESCAPED_SLASHES ); ?></script>

	<main id="main-content" class="uoa-program-detail-main">
		<section class="uoa-page-hero uoa-page-hero--detail">
			<div class="container">
				<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

				<div class="uoa-detail-hero-grid">
					<div class="uoa-detail-hero-content">
						<a
							href="<?php echo esc_url( $uoa_programmes_url ); ?>"
							class="uoa-back-link"
							<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'back-to-programmes', 'programme-overview', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<span aria-hidden="true">&larr;</span> <?php esc_html_e( 'Back to programmes', 'universityofaberdeen' ); ?>
						</a>

						<?php if ( $uoa_primary_term && ! is_wp_error( $uoa_term_link ) ) : ?>
							<div class="uoa-detail-badge-row">
								<a
									href="<?php echo esc_url( $uoa_term_link ); ?>"
									class="uoa-type-badge"
									<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'program-type-' . sanitize_title( $uoa_primary_term->slug ), 'programme-overview', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								>
									<?php echo esc_html( $uoa_primary_term->name ); ?>
								</a>
							</div>
						<?php endif; ?>

						<h1 class="uoa-page-hero__title"><?php the_title(); ?></h1>
						<span class="heading-gold-line heading-gold-line--left" aria-hidden="true"></span>

						<dl class="uoa-detail-facts">
							<?php if ( '' !== trim( $uoa_academic_year ) ) : ?>
								<div class="uoa-detail-fact">
									<dt><?php esc_html_e( 'Academic Year', 'universityofaberdeen' ); ?></dt>
									<dd><?php echo esc_html( $uoa_academic_year ); ?></dd>
								</div>
							<?php endif; ?>

							<?php if ( '' !== trim( $uoa_duration ) ) : ?>
								<div class="uoa-detail-fact">
									<dt><?php esc_html_e( 'Duration', 'universityofaberdeen' ); ?></dt>
									<dd><?php echo esc_html( $uoa_duration ); ?></dd>
								</div>
							<?php endif; ?>
						</dl>

						<div class="uoa-detail-actions">
							<a
								href="<?php echo esc_url( $uoa_apply_url ); ?>"
								class="btn btn--gold btn--pill open-apply-modal"
								data-program-slug="<?php echo esc_attr( $uoa_program_slug ); ?>"
								data-program-level="<?php echo $uoa_primary_term ? esc_attr( $uoa_primary_term->slug ) : ''; ?>"
								<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'apply-now', 'programme-overview', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php esc_html_e( 'Apply now', 'universityofaberdeen' ); ?>
							</a>

							<button
								type="button"
								class="btn btn--outline-light btn--pill open-apply-modal"
								data-program-slug="<?php echo esc_attr( $uoa_program_slug ); ?>"
								data-program-level="<?php echo $uoa_primary_term ? esc_attr( $uoa_primary_term->slug ) : ''; ?>"
								<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'open-enquiry-form', 'programme-overview', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php esc_html_e( 'Enquire now', 'universityofaberdeen' ); ?>
							</button>
						</div>
					</div>

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="uoa-detail-hero-media">
							<?php
							the_post_thumbnail(
								'large',
								array(
									'class' => 'uoa-detail-hero-img',
									'alt'   => get_the_title(),
								)
							);
							?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<section class="section section--white uoa-detail-overview">
			<div class="container">
				<div class="uoa-detail-content">
					<h2 class="uoa-detail-section-heading"><?php esc_html_e( 'Programme Overview', 'universityofaberdeen' ); ?></h2>
					<span class="gold-underline" aria-hidden="true"></span>
					<div class="uoa-prose">
						<?php the_content(); ?>
					</div>
				</div>
			</div>
		</section>

		<?php if ( is_array( $uoa_sections ) && ! empty( $uoa_sections ) ) : ?>
			<section class="section section--light uoa-detail-modules" aria-label="<?php esc_attr_e( 'Programme Content Sections', 'universityofaberdeen' ); ?>">
				<div class="container">
					<div class="uoa-detail-sections-list">
						<?php foreach ( $uoa_sections as $uoa_section ) : ?>
							<?php
							$uoa_sec_title = isset( $uoa_section['title'] ) ? (string) $uoa_section['title'] : '';
							$uoa_sec_desc  = isset( $uoa_section['description'] ) ? (string) $uoa_section['description'] : '';
							$uoa_sec_img   = isset( $uoa_section['image'] ) ? absint( $uoa_section['image'] ) : 0;
							if ( '' === $uoa_sec_title && '' === trim( wp_strip_all_tags( $uoa_sec_desc ) ) ) {
								continue;
							}
							?>
							<article class="uoa-detail-section-card <?php echo $uoa_sec_img ? 'has-media' : ''; ?>">
								<?php if ( $uoa_sec_img ) : ?>
									<div class="uoa-detail-section-card__media">
										<?php
										echo wp_get_attachment_image(
											$uoa_sec_img,
											'medium_large',
											false,
											array(
												'class'   => 'uoa-detail-section-card__img',
												'loading' => 'lazy',
											)
										);
										?>
									</div>
								<?php endif; ?>

								<div class="uoa-detail-section-card__body">
									<?php if ( '' !== $uoa_sec_title ) : ?>
										<h3 class="uoa-detail-section-card__title"><?php echo esc_html( $uoa_sec_title ); ?></h3>
										<span class="gold-underline" aria-hidden="true"></span>
									<?php endif; ?>

									<?php if ( '' !== $uoa_sec_desc ) : ?>
										<div class="uoa-detail-section-card__desc">
											<?php echo wp_kses_post( wpautop( $uoa_sec_desc ) ); ?>
										</div>
									<?php endif; ?>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer();
