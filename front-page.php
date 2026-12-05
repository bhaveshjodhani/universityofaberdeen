<?php
/**
 * Home Page Template — University of Aberdeen Figma Desktop & Responsive Design.
 *
 * @package universityofaberdeen
 */

get_header();

$uoa_img_uri        = get_template_directory_uri() . '/assets/images/';
$uoa_programmes_url = get_post_type_archive_link( 'program' );
if ( ! $uoa_programmes_url ) {
	$uoa_programmes_url = home_url( '/programmes' );
}

$uoa_ug_link = get_term_link( 'undergraduate', 'program-type' );
if ( is_wp_error( $uoa_ug_link ) ) {
	$uoa_ug_link = trailingslashit( $uoa_programmes_url ) . 'undergraduate/';
}

$uoa_pg_link = get_term_link( 'postgraduate', 'program-type' );
if ( is_wp_error( $uoa_pg_link ) ) {
	$uoa_pg_link = trailingslashit( $uoa_programmes_url ) . 'postgraduate/';
}
?>

<main id="main-content">
	<section class="hero" id="home" aria-label="<?php esc_attr_e( 'Featured University Showcase', 'universityofaberdeen' ); ?>">
		<div class="hero-slider" id="hero-slider">
			<div class="hero-slide hero-slide--active" data-slide="0">
				<div class="hero-slide__skyline">
					<img src="<?php echo esc_url( $uoa_img_uri . 'hero-mumbai.png' ); ?>" alt="<?php esc_attr_e( 'Panoramic view of Mumbai city skyline and waterfront', 'universityofaberdeen' ); ?>" class="hero-slide__skyline-img" fetchpriority="high">
					<div class="hero-slide__gradient"></div>
				</div>
				<div class="container hero-slide__content">
					<h1 class="hero__headline"><?php esc_html_e( 'Join the University of Aberdeen in India', 'universityofaberdeen' ); ?></h1>
					<p class="hero__subhead">
						<?php esc_html_e( 'Global challenges are waiting for new ways of thinking. Discover your true north and start creating a more inclusive and sustainable world', 'universityofaberdeen' ); ?> &rarr;
					</p>
				</div>
			</div>

			<div class="hero-slide" data-slide="1">
				<div class="hero-slide__skyline">
					<img src="<?php echo esc_url( $uoa_img_uri . 'hero-mumbai.png' ); ?>" alt="<?php esc_attr_e( 'University of Aberdeen Mumbai campus view', 'universityofaberdeen' ); ?>" class="hero-slide__skyline-img">
					<div class="hero-slide__gradient"></div>
				</div>
				<div class="container hero-slide__content">
					<h2 class="hero__headline"><?php esc_html_e( '500+ Years of Scottish Academic Distinction', 'universityofaberdeen' ); ?></h2>
					<p class="hero__subhead">
						<?php esc_html_e( 'Experience internationally accredited British degrees in Mumbai taught by globally renowned researchers and industry practitioners', 'universityofaberdeen' ); ?> &rarr;
					</p>
				</div>
			</div>

			<div class="hero-slide" data-slide="2">
				<div class="hero-slide__skyline">
					<img src="<?php echo esc_url( $uoa_img_uri . 'hero-mumbai.png' ); ?>" alt="<?php esc_attr_e( 'Students in modern university learning environment', 'universityofaberdeen' ); ?>" class="hero-slide__skyline-img">
					<div class="hero-slide__gradient"></div>
				</div>
				<div class="container hero-slide__content">
					<h2 class="hero__headline"><?php esc_html_e( 'Empowering Future Innovators & Leaders', 'universityofaberdeen' ); ?></h2>
					<p class="hero__subhead">
						<?php esc_html_e( 'Access worldwide research partnerships, leadership incubators, and high-impact career pathways across 140 countries', 'universityofaberdeen' ); ?> &rarr;
					</p>
				</div>
			</div>
		</div>

		<button class="hero-arrow hero-arrow--prev" id="hero-prev" type="button" aria-label="<?php esc_attr_e( 'Previous slide', 'universityofaberdeen' ); ?>">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M15 18l-6-6 6-6" />
			</svg>
		</button>
		<button class="hero-arrow hero-arrow--next" id="hero-next" type="button" aria-label="<?php esc_attr_e( 'Next slide', 'universityofaberdeen' ); ?>">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M9 18l6-6-6-6" />
			</svg>
		</button>

		<div class="hero-dots" id="hero-dots" role="tablist" aria-label="<?php esc_attr_e( 'Hero slide selection', 'universityofaberdeen' ); ?>">
			<button class="hero-dot hero-dot--active" role="tab" aria-selected="true" aria-label="<?php esc_attr_e( 'Go to Slide 1', 'universityofaberdeen' ); ?>" data-index="0" type="button"></button>
			<button class="hero-dot" role="tab" aria-selected="false" aria-label="<?php esc_attr_e( 'Go to Slide 2', 'universityofaberdeen' ); ?>" data-index="1" type="button"></button>
			<button class="hero-dot" role="tab" aria-selected="false" aria-label="<?php esc_attr_e( 'Go to Slide 3', 'universityofaberdeen' ); ?>" data-index="2" type="button"></button>
		</div>

		<div class="hero-stats-wrapper">
			<div class="container">
				<div class="hero-stats-grid">
					<article class="stat-card">
						<div class="stat-card__media">
							<img class="stat-card__img" src="<?php echo esc_url( $uoa_img_uri . 'stat-tower.png' ); ?>" alt="<?php esc_attr_e( 'University of Aberdeen historic campus stone tower framed by greenery', 'universityofaberdeen' ); ?>" width="380" height="200" loading="lazy">
						</div>
						<div class="stat-card__body">
							<h3 class="stat-card__title"><?php esc_html_e( 'Top 20', 'universityofaberdeen' ); ?></h3>
							<span class="gold-underline"></span>
							<p class="stat-card__text"><?php esc_html_e( 'Ranked among the best global universities.', 'universityofaberdeen' ); ?></p>
						</div>
					</article>

					<article class="stat-card">
						<div class="stat-card__media">
							<img class="stat-card__img" src="<?php echo esc_url( $uoa_img_uri . 'stat-tower.png' ); ?>" alt="<?php esc_attr_e( 'University of Aberdeen collegiate architecture and campus grounds', 'universityofaberdeen' ); ?>" width="380" height="200" loading="lazy">
						</div>
						<div class="stat-card__body">
							<h3 class="stat-card__title"><?php esc_html_e( 'Top 10', 'universityofaberdeen' ); ?></h3>
							<span class="gold-underline"></span>
							<p class="stat-card__text"><?php esc_html_e( 'Globally for graduate employability.', 'universityofaberdeen' ); ?></p>
						</div>
					</article>

					<article class="stat-card">
						<div class="stat-card__media">
							<img class="stat-card__img" src="<?php echo esc_url( $uoa_img_uri . 'stat-tower.png' ); ?>" alt="<?php esc_attr_e( 'University of Aberdeen campus greenery and historic halls', 'universityofaberdeen' ); ?>" width="380" height="200" loading="lazy">
						</div>
						<div class="stat-card__body">
							<h3 class="stat-card__title"><?php esc_html_e( '95%', 'universityofaberdeen' ); ?></h3>
							<span class="gold-underline"></span>
							<p class="stat-card__text"><?php esc_html_e( 'Of graduates are employed or in further study 15 months after graduation.', 'universityofaberdeen' ); ?></p>
						</div>
					</article>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--light" id="why-aberdeen" aria-labelledby="why-heading">
		<div class="container">
			<header class="section-heading text-center">
				<h2 class="section-title" id="why-heading"><?php esc_html_e( 'Why Choose Aberdeen', 'universityofaberdeen' ); ?></h2>
				<span class="heading-gold-line underline-block"></span>
				<p class="section-subtitle">
					<?php esc_html_e( 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!', 'universityofaberdeen' ); ?>
				</p>
			</header>

			<div class="cards-grid cards-grid--3col">
				<?php
				$uoa_why_alts = array(
					__( 'Students collaborating at computer terminal', 'universityofaberdeen' ),
					__( 'Students in finance and trading laboratory', 'universityofaberdeen' ),
					__( 'Collaborative learning environment', 'universityofaberdeen' ),
					__( 'Academic laboratory and teamwork', 'universityofaberdeen' ),
					__( 'Finance and data analytics workspace', 'universityofaberdeen' ),
					__( 'Global university seminar and study session', 'universityofaberdeen' ),
				);
				foreach ( $uoa_why_alts as $uoa_alt ) :
					?>
					<article class="cream-card">
						<div class="cream-card__media">
							<img class="cream-card__img" src="<?php echo esc_url( $uoa_img_uri . 'why-choose.png' ); ?>" alt="<?php echo esc_attr( $uoa_alt ); ?>" width="584" height="311" loading="lazy">
						</div>
						<div class="cream-card__body">
							<h3 class="cream-card__title"><?php esc_html_e( 'UK Degree in India', 'universityofaberdeen' ); ?></h3>
							<span class="gold-underline"></span>
							<p class="cream-card__text">
								<?php esc_html_e( "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's .", 'universityofaberdeen' ); ?>
							</p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section section--white" id="discover-mumbai" aria-labelledby="discover-heading">
		<div class="container text-center">
			<header class="section-heading text-center">
				<h2 class="section-title" id="discover-heading"><?php esc_html_e( 'Discover Aberdeen Mumbai', 'universityofaberdeen' ); ?></h2>
				<span class="heading-gold-line"></span>
				<p class="discover-lead">
					<?php esc_html_e( 'At the core of the Aberdeen Mumbai campus is the Graduate Research Hub, dedicated to nurturing the next generation of scholars. We provide a stimulating, interdisciplinary environment where students can hone their research skills and tackle pressing global issues. Our comprehensive support system and cutting-edge resources empower you to excel in your field and make a lasting impact. Discover how our tailored programs can help you achieve your academic and professional aspirations.', 'universityofaberdeen' ); ?>
				</p>
			</header>

			<div class="video-banner">
				<img class="video-banner__img" src="<?php echo esc_url( $uoa_img_uri . 'sea-link-banner.png' ); ?>" alt="<?php esc_attr_e( 'Bandra-Worli Sea Link and Mumbai skyline over the bay', 'universityofaberdeen' ); ?>" width="980" height="326" loading="lazy">
			</div>
		</div>
	</section>

	<section class="section section--navy" id="programmes" aria-labelledby="programmes-heading">
		<div class="container">
			<header class="section-heading text-center">
				<h2 class="section-title text-gold" id="programmes-heading"><?php esc_html_e( 'Our Programmes', 'universityofaberdeen' ); ?></h2>
				<span class="heading-gold-line underline-block"></span>
			</header>

			<div class="cards-grid cards-grid--2col">
				<article class="programme-card">
					<div class="programme-card__media">
						<img class="programme-card__img" src="<?php echo esc_url( $uoa_img_uri . 'programme-ug.png' ); ?>" alt="<?php esc_attr_e( 'Hands typing on laptop with AI graphics', 'universityofaberdeen' ); ?>" width="616" height="343" loading="lazy">
					</div>
					<div class="programme-card__body">
						<h3 class="programme-card__title"><?php esc_html_e( 'Undergraduate Programmes', 'universityofaberdeen' ); ?></h3>
						<span class="gold-underline underline-block"></span>
						<p class="programme-card__desc">
							<?php esc_html_e( 'Lorem Ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ante tortor.', 'universityofaberdeen' ); ?>
						</p>
						<div class="programme-card__footer">
							<a
								href="<?php echo esc_url( $uoa_ug_link ); ?>"
								class="programme-card__link"
								<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'home-see-undergraduate', 'home-programmes', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php esc_html_e( 'See More', 'universityofaberdeen' ); ?> <span aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</div>
				</article>

				<article class="programme-card">
					<div class="programme-card__media">
						<img class="programme-card__img" src="<?php echo esc_url( $uoa_img_uri . 'programme-pg.png' ); ?>" alt="<?php esc_attr_e( 'Businesswoman and professor presenting in seminar', 'universityofaberdeen' ); ?>" width="584" height="311" loading="lazy">
					</div>
					<div class="programme-card__body">
						<h3 class="programme-card__title"><?php esc_html_e( 'Postgraduate Programmes', 'universityofaberdeen' ); ?></h3>
						<span class="gold-underline underline-block"></span>
						<p class="programme-card__desc">
							<?php esc_html_e( 'Lorem Ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ante tortor.', 'universityofaberdeen' ); ?>
						</p>
						<div class="programme-card__footer">
							<a
								href="<?php echo esc_url( $uoa_pg_link ); ?>"
								class="programme-card__link"
								<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'home-see-postgraduate', 'home-programmes', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php esc_html_e( 'See More', 'universityofaberdeen' ); ?> <span aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</div>
				</article>
			</div>
		</div>
	</section>

	<section class="section section--light" id="careers" aria-labelledby="careers-heading">
		<div class="container">
			<div class="split-layout__desktop-header">
				<h2 class="split-title" id="careers-heading"><?php esc_html_e( 'Careers and Employability', 'universityofaberdeen' ); ?></h2>
				<span class="heading-gold-line heading-gold-line--left"></span>
			</div>

			<div class="split-layout split-layout--careers">
				<div class="split-layout__mobile-header">
					<h2 class="split-title"><?php esc_html_e( 'Careers and Employability', 'universityofaberdeen' ); ?></h2>
					<span class="heading-gold-line heading-gold-line--left"></span>
				</div>

				<div class="split-layout__media">
					<img class="split-img" src="<?php echo esc_url( $uoa_img_uri . 'careers-students.png' ); ?>" alt="<?php esc_attr_e( 'Students with coffee cups smiling outside historic campus building', 'universityofaberdeen' ); ?>" width="687" height="385" loading="lazy">
				</div>

				<div class="split-layout__content">
					<div class="split-text">
						<p><?php esc_html_e( "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.", 'universityofaberdeen' ); ?></p>
						<p><?php esc_html_e( "Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.", 'universityofaberdeen' ); ?></p>
					</div>
					<div class="split-action">
						<a href="<?php echo esc_url( $uoa_programmes_url ); ?>" class="btn btn--gold btn--pill"><?php esc_html_e( 'See More', 'universityofaberdeen' ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="cta-section">
		<div class="container">
			<div class="cta-card">
				<div class="cta-card__media-wrap">
					<img class="cta-card__img" src="<?php echo esc_url( $uoa_img_uri . 'student-portrait.png' ); ?>" alt="<?php esc_attr_e( 'Aberdeen student smiling in historic campus hall', 'universityofaberdeen' ); ?>" width="331" height="232" loading="lazy">
				</div>
				<div class="cta-card__content">
					<h2 class="cta-card__title"><?php esc_html_e( 'Ready to Move Forward?', 'universityofaberdeen' ); ?></h2>
					<span class="cta-card__teal-line"></span>
					<p class="cta-card__text">
						<?php esc_html_e( "Connect with Aberdeen's global network. From Mumbai to Madrid, our alumni are leaders in their fields, ready to support your journey.", 'universityofaberdeen' ); ?>
					</p>
					<div class="cta-card__action">
						<button
							type="button"
							class="btn btn--gold btn--pill open-apply-modal"
							<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'home-enquire-now', 'home-cta-banner', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Enquire Now', 'universityofaberdeen' ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--white" id="student-life" aria-labelledby="life-heading">
		<div class="container">
			<header class="section-heading text-center">
				<h2 class="section-title" id="life-heading"><?php esc_html_e( 'Students Life at Aberdeen', 'universityofaberdeen' ); ?></h2>
				<span class="heading-gold-line"></span>
				<p class="section-subtitle">
					<?php esc_html_e( 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!', 'universityofaberdeen' ); ?>
				</p>
			</header>

			<div class="cards-grid cards-grid--2col">
				<?php
				$uoa_life_cards = array(
					array(
						'img' => 'stat-tower.png',
						'alt' => __( 'Historic campus tower framed by greenery', 'universityofaberdeen' ),
					),
					array(
						'img' => 'why-choose.png',
						'alt' => __( 'Students collaborating in modern computer lab', 'universityofaberdeen' ),
					),
					array(
						'img' => 'student-portrait.png',
						'alt' => __( 'Student smiling in university chapel', 'universityofaberdeen' ),
					),
					array(
						'img' => 'programme-pg.png',
						'alt' => __( 'Faculty and students discussing academic research', 'universityofaberdeen' ),
					),
				);
				foreach ( $uoa_life_cards as $uoa_card ) :
					?>
					<article class="navy-card">
						<div class="navy-card__media">
							<img class="navy-card__img" src="<?php echo esc_url( $uoa_img_uri . $uoa_card['img'] ); ?>" alt="<?php echo esc_attr( $uoa_card['alt'] ); ?>" width="584" height="311" loading="lazy">
						</div>
						<div class="navy-card__body">
							<h3 class="navy-card__title"><?php esc_html_e( 'Global Scholars Program', 'universityofaberdeen' ); ?></h3>
							<span class="gold-underline underline-block"></span>
							<p class="navy-card__text">
								<?php esc_html_e( 'The Global Scholars Program supports students through financial aid, mentorship, and a global alumni network.', 'universityofaberdeen' ); ?>
							</p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<div class="student-life-cta text-center">
				<a href="#student-life" class="btn btn--gold btn--pill"><?php esc_html_e( 'See More', 'universityofaberdeen' ); ?></a>
			</div>
		</div>
	</section>

	<section class="section section--light" id="alumni" aria-labelledby="alumni-heading">
		<div class="container">
			<div class="split-layout__desktop-header">
				<h2 class="split-title" id="alumni-heading"><?php esc_html_e( 'Discover Our Alumni', 'universityofaberdeen' ); ?></h2>
				<span class="heading-gold-line heading-gold-line--left"></span>
			</div>
			<div class="split-layout split-layout--alumni">
				<div class="split-layout__mobile-header">
					<h2 class="split-title"><?php esc_html_e( 'Discover Our Alumni', 'universityofaberdeen' ); ?></h2>
					<span class="heading-gold-line heading-gold-line--left"></span>
				</div>

				<div class="split-layout__media">
					<img class="split-img" src="<?php echo esc_url( $uoa_img_uri . 'alumni-graduates.png' ); ?>" alt="<?php esc_attr_e( 'Graduating students in black caps and gowns celebrating with faculty', 'universityofaberdeen' ); ?>" width="687" height="385" loading="lazy">
				</div>

				<div class="split-layout__content">
					<div class="split-text">
						<p><?php esc_html_e( "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.", 'universityofaberdeen' ); ?></p>
						<p><?php esc_html_e( "Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.", 'universityofaberdeen' ); ?></p>
					</div>
					<div class="split-action">
						<a href="#alumni" class="btn btn--gold btn--pill"><?php esc_html_e( 'See More', 'universityofaberdeen' ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--white" id="news" aria-labelledby="news-heading">
		<div class="container">
			<header class="section-heading text-center">
				<h2 class="section-title" id="news-heading"><?php esc_html_e( 'Latest News', 'universityofaberdeen' ); ?></h2>
				<span class="heading-gold-line"></span>
			</header>

			<div class="news-layout">
				<article class="featured-news-card">
					<div class="featured-news-card__media">
						<img class="featured-news-card__img" src="<?php echo esc_url( $uoa_img_uri . 'news-featured.png' ); ?>" alt="<?php esc_attr_e( 'Researcher in laboratory examining medical equipment', 'universityofaberdeen' ); ?>" width="584" height="311" loading="lazy">
					</div>
					<div class="featured-news-card__body">
						<h3 class="featured-news-card__title"><?php esc_html_e( 'New Global Scholars Program', 'universityofaberdeen' ); ?></h3>
						<span class="gold-underline"></span>
						<p class="featured-news-card__desc">
							<?php esc_html_e( 'Announcing the New Global Scholars Program designed to empower exceptional minds on their academic journey. Dedicated to nurture next generation leaders and scholars, this initiative offers generous financial aid packages, personalized mentorship, and a vibrant community of accomplished alumni.', 'universityofaberdeen' ); ?>
						</p>
						<div class="featured-news-card__footer">
							<a href="#news" class="featured-news-link">
								<?php esc_html_e( 'Read more about the Global Scholars Program', 'universityofaberdeen' ); ?> <span aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</div>
				</article>

				<div class="news-stack">
					<article class="news-card-row">
						<div class="news-card-row__media">
							<img class="news-card-row__thumb" src="<?php echo esc_url( $uoa_img_uri . 'news-1.png' ); ?>" alt="<?php esc_attr_e( 'DNA strand and bio-molecular research', 'universityofaberdeen' ); ?>" width="177" height="115" loading="lazy">
						</div>
						<div class="news-card-row__content">
							<h4 class="news-card-row__title">
								<a href="#news"><?php esc_html_e( 'University of Toronto launches new research initiative focused on sustainable energy solutions', 'universityofaberdeen' ); ?></a>
							</h4>
						</div>
					</article>

					<article class="news-card-row">
						<div class="news-card-row__media">
							<img class="news-card-row__thumb" src="<?php echo esc_url( $uoa_img_uri . 'news-2.png' ); ?>" alt="<?php esc_attr_e( 'Engineers on building site with laptops', 'universityofaberdeen' ); ?>" width="177" height="115" loading="lazy">
						</div>
						<div class="news-card-row__content">
							<h4 class="news-card-row__title">
								<a href="#news"><?php esc_html_e( 'Harvard University celebrates the completion of a state-of-the-art science building', 'universityofaberdeen' ); ?></a>
							</h4>
						</div>
					</article>

					<article class="news-card-row">
						<div class="news-card-row__media">
							<img class="news-card-row__thumb" src="<?php echo esc_url( $uoa_img_uri . 'news-3.png' ); ?>" alt="<?php esc_attr_e( 'Bird soaring in cloud-filled blue sky', 'universityofaberdeen' ); ?>" width="177" height="115" loading="lazy">
						</div>
						<div class="news-card-row__content">
							<h4 class="news-card-row__title">
								<a href="#news"><?php esc_html_e( 'Stanford researchers publish groundbreaking study on artificial intelligence ethics', 'universityofaberdeen' ); ?></a>
							</h4>
						</div>
					</article>

					<article class="news-card-row">
						<div class="news-card-row__media">
							<img class="news-card-row__thumb" src="<?php echo esc_url( $uoa_img_uri . 'news-4.png' ); ?>" alt="<?php esc_attr_e( 'Polar bear on melting iceberg in Arctic', 'universityofaberdeen' ); ?>" width="177" height="115" loading="lazy">
						</div>
						<div class="news-card-row__content">
							<h4 class="news-card-row__title">
								<a href="#news"><?php esc_html_e( 'Aberdeen international researchers develop next-generation environmental monitoring system', 'universityofaberdeen' ); ?></a>
							</h4>
						</div>
					</article>
				</div>
			</div>
		</div>
	</section>

	<section class="cta-section">
		<div class="container">
			<div class="cta-card">
				<div class="cta-card__media-wrap">
					<img class="cta-card__img" src="<?php echo esc_url( $uoa_img_uri . 'student-portrait.png' ); ?>" alt="<?php esc_attr_e( 'Aberdeen student smiling in historic campus hall', 'universityofaberdeen' ); ?>" width="331" height="232" loading="lazy">
				</div>
				<div class="cta-card__content">
					<h2 class="cta-card__title"><?php esc_html_e( 'Feeling Inspired?', 'universityofaberdeen' ); ?></h2>
					<span class="cta-card__teal-line"></span>
					<p class="cta-card__text">
						<?php esc_html_e( "Connect with Aberdeen's global network. From Mumbai to Madrid, our alumni are leaders in their fields, ready to support your journey.", 'universityofaberdeen' ); ?>
					</p>
					<div class="cta-card__action">
						<button
							type="button"
							class="btn btn--gold btn--pill open-apply-modal"
							<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'home-apply-now-bottom', 'home-feeling-inspired', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Apply Now', 'universityofaberdeen' ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
