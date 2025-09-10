<?php
/**
 * The header for our theme
 * Homelite Property Site Header
 *
 * @package propertytheme
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	
	<!-- Font Awesome for icons -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'propertytheme' ); ?></a>

	<header id="masthead" class="site-header homelite-header">
		<div class="container">
			<div class="header-content">
				
				<!-- Left: Logo -->
				<div class="header-logo">
					<?php 
					$logo = get_field('header_logo', 'option');
					if ($logo) : ?>
						<a href="<?php echo esc_url(home_url('/')); ?>">
							<img src="<?php echo esc_url($logo['url']); ?>" alt="Homelite Logo" class="logo-img">
						</a>
					<?php else : ?>
						<a href="<?php echo esc_url(home_url('/')); ?>">
							<img src="<?php echo get_template_directory_uri(); ?>/images/main-logo.png" alt="Homelite Logo" class="logo-img">
						</a>
					<?php endif; ?>
				</div>

				<!-- Center: Navigation Menu -->
				<nav class="header-nav">
					<?php
					wp_nav_menu(array(
						'theme_location' => 'menu-1',
						'menu_class' => 'header-menu',
						'container' => false,
						'fallback_cb' => function() {
							echo '<ul class="header-menu">
								<li><a href="' . home_url('/') . '">Home</a></li>
								<li><a href="' . get_post_type_archive_link('properties') . '">Properties</a></li>
								<li><a href="' . home_url('/contact') . '">Contact Us</a></li>
							</ul>';
						}
					));
					?>
				</nav>

				<!-- Right: Language Switcher & CTA Button -->
				<div class="header-actions">
					<div class="language-switcher">
						<div class="lang-toggle">
							<button class="lang-btn active" data-lang="en">ENG</button>
							<button class="lang-btn" data-lang="ar">عربي</button>
						</div>
					</div>
					<div class="cta-button-container">
						<a href="<?php echo home_url('/contact-us'); ?>" class="cta-button cta-dark">
							SCHEDULE A VIEWING
						</a>
						<a href="<?php echo home_url('/contact-us'); ?>" class="cta-button cta-light">
							SCHEDULE A VIEWING
						</a>
					</div>
				</div>

				<!-- Mobile Menu Toggle -->
				<button class="mobile-menu-toggle" aria-label="Toggle Menu">
					<span></span>
					<span></span>
					<span></span>
				</button>
				
			</div>

			<!-- Mobile Menu -->
			<div class="mobile-menu">
				<button class="mobile-menu-close" aria-label="Close Menu">
					<span>&times;</span>
				</button>
				<div class="mobile-menu-content">
					<nav class="mobile-nav">
						<?php
						wp_nav_menu(array(
							'theme_location' => 'menu-1',
							'menu_class' => 'mobile-menu-list',
							'container' => false,
							'fallback_cb' => function() {
								echo '<ul class="mobile-menu-list">
									<li><a href="' . home_url('/') . '">Home</a></li>
									<li><a href="' . get_post_type_archive_link('properties') . '">Properties</a></li>
									<li><a href="' . home_url('/contact-us') . '">Contact Us</a></li>
								</ul>';
							}
						));
						?>
					</nav>
					
					<div class="mobile-language-switcher">
						<div class="mobile-lang-toggle">
							<button class="mobile-lang-btn active" data-lang="en">ENG</button>
							<button class="mobile-lang-btn" data-lang="ar">عربي</button>
						</div>
					</div>
					
					<div class="mobile-cta">
						<div class="cta-button-container">
							<a href="<?php echo home_url('/contact-us'); ?>" class="cta-button cta-dark">
								SCHEDULE A VIEWING
							</a>
							<a href="<?php echo home_url('/contact-us'); ?>" class="cta-button cta-light">
								SCHEDULE A VIEWING
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header><!-- #masthead -->