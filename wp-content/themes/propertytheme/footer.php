<?php
/**
 * The template for displaying the footer
 * Homelite Property Site Footer
 *
 * @package propertytheme
 */
?>

	<footer id="colophon" class="site-footer homelite-footer">
		<div class="footer-content">
			<div class="container">
				<div class="footer-grid">
					
					<!-- Left Section: Logo and Description -->
					<div class="footer-section footer-brand">
						<div class="footer-logo">
							<?php 
								$logo = get_field('section_logo', 'option');
								$logo_url = $logo ? esc_url($logo['url']) : get_template_directory_uri() . '/images/logo-beige.png';
							?>
							<img src="<?php echo $logo_url; ?>" alt="Homelite Logo" style="width: 126px; height: 122px;">
						</div>
						<p class="footer-description">
							Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis
						</p>
						<div class="footer-social">
							<a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
							<a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
							<a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
							<a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
						</div>
					</div>
					
					<!-- Middle Section: Important Links -->
					<div class="footer-section footer-links">
						<h3>Important Links</h3>
						<ul>
							<li><a href="<?php echo get_post_type_archive_link('properties'); ?>">Properties</a></li>
							<li><a href="<?php echo home_url('/about'); ?>">About Us</a></li>
							<li><a href="<?php echo home_url('/contact'); ?>">Contact Us</a></li>
						</ul>
					</div>
					
					<!-- Right Section: World Map Image -->
					<div class="footer-section footer-map">
						<div class="world-map-graphic">
							<img src="<?php echo get_template_directory_uri(); ?>/images/Component 2.png" alt="World Map" class="world-map-img">
						</div>
					</div>
					
				</div>
				
				<!-- Bottom Section: Copyright -->
				<div class="footer-bottom">
					<div class="footer-bottom-content">
						<p>&copy; All Rights Reserved</p>
						<div class="footer-bottom-links">
							<a href="<?php echo home_url('/privacy-policy'); ?>">Privacy Policy</a>
							<span class="separator">|</span>
							<a href="<?php echo home_url('/site-map'); ?>">Site Map</a>
						</div>
					</div>
				</div>
				
			</div>
		</div>
	</footer><!-- #colophon -->

</div><!-- #page -->


<?php wp_footer(); ?>

</body>
</html>