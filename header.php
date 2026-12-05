<?php
/**
 * The header for our theme
 *
 * @package universityofaberdeen
 */

$uoa_home_url       = home_url( '/' );
$uoa_programmes_url = get_post_type_archive_link( 'program' );
if ( ! $uoa_programmes_url ) {
	$uoa_programmes_url = home_url( '/programmes' );
}
$uoa_logo_url = get_template_directory_uri() . '/assets/images/logo.png';
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="#06213F">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'universityofaberdeen' ); ?></a>

	<header class="site-header" id="header">
		<div class="container header__inner">
			<div class="header__top-row">
				<a href="<?php echo esc_url( $uoa_home_url ); ?>" class="brand" aria-label="<?php esc_attr_e( 'University of Aberdeen Mumbai Homepage', 'universityofaberdeen' ); ?>">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<img src="<?php echo esc_url( $uoa_logo_url ); ?>" alt="<?php esc_attr_e( 'University of Aberdeen Mumbai Logo', 'universityofaberdeen' ); ?>" class="brand__logo-img" width="180" height="42" loading="eager" fetchpriority="high">
					<?php endif; ?>
				</a>

				<nav class="nav" id="main-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'universityofaberdeen' ); ?>">
					<?php
					if ( has_nav_menu( 'menu-1' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'menu-1',
								'container'      => false,
								'menu_class'     => 'nav__list',
								'fallback_cb'    => false,
							)
						);
					} else {
						?>
						<ul class="nav__list">
							<li class="nav__item">
								<a href="<?php echo esc_url( $uoa_programmes_url ); ?>" class="nav__link" <?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'nav-study', 'site-header', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php esc_html_e( 'Study', 'universityofaberdeen' ); ?></a>
							</li>
							<li class="nav__item">
								<a href="<?php echo esc_url( $uoa_home_url . '#programmes' ); ?>" class="nav__link"><?php esc_html_e( 'Admission', 'universityofaberdeen' ); ?></a>
							</li>
							<li class="nav__item">
								<a href="<?php echo esc_url( $uoa_home_url . '#why-aberdeen' ); ?>" class="nav__link"><?php esc_html_e( 'About Us', 'universityofaberdeen' ); ?></a>
							</li>
							<li class="nav__item">
								<a href="<?php echo esc_url( $uoa_home_url . '#alumni' ); ?>" class="nav__link"><?php esc_html_e( 'Alumni', 'universityofaberdeen' ); ?></a>
							</li>
							<li class="nav__item">
								<a href="<?php echo esc_url( $uoa_home_url . '#contact' ); ?>" class="nav__link"><?php esc_html_e( 'Contact Us', 'universityofaberdeen' ); ?></a>
							</li>
							<li class="nav__item nav__item--mobile">
								<button
									class="btn btn--gold btn--pill nav__mobile-cta open-apply-modal"
									id="mobile-drawer-apply-btn"
									type="button"
									<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'header-apply-mobile', 'site-header', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								>
									<?php esc_html_e( 'Apply Now', 'universityofaberdeen' ); ?>
								</button>
							</li>
						</ul>
						<?php
					}
					?>
				</nav>

				<div class="header__action-area">
					<button
						class="btn btn--gold btn--pill header__cta open-apply-modal"
						id="header-apply-btn"
						type="button"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'header-apply-now', 'site-header', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php esc_html_e( 'Apply Now', 'universityofaberdeen' ); ?>
					</button>

					<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="<?php esc_attr_e( 'Toggle navigation', 'universityofaberdeen' ); ?>">
						<span></span><span></span><span></span>
					</button>
				</div>
			</div>

			<div class="header__sub-bar">
				<div class="header__sub-line"></div>
				<a href="https://www.abdn.ac.uk" target="_blank" rel="noopener noreferrer" class="header__sublink" title="<?php esc_attr_e( 'Visit University of Aberdeen UK Campus', 'universityofaberdeen' ); ?>">
					<?php esc_html_e( 'University of Aberdeen UK', 'universityofaberdeen' ); ?>
				</a>
			</div>
		</div>
	</header>
