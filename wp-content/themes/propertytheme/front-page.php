<?php
/**
 * The front page template
 * Homepage for Homelite Property Site
 *
 * @package propertytheme
 */

get_header();
?>

<main id="primary" class="site-main homelite-homepage">
    
    <!-- Hero Section -->
    <section class="hero-section">
      <div class="hero-background" style="background-image: url('<?php echo get_field('hero_background', 'option') ? get_field('hero_background', 'option')['url'] : get_template_directory_uri() . '/images/hero.png'; ?>');">
          <div class="hero-overlay">
              <div class="container">
                  <div class="hero-content">
                      <h1><?php echo get_field('hero_title', 'option') ?: 'Premium Properties'; ?></h1>
                      <p><?php echo get_field('hero_subtitle', 'option') ?: 'Discover your dream home with
  Homelite'; ?></p>
                  </div>
              </div>
          </div>
      </div>
  </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="logo-section">
                    <?php 
                        $logo = get_field('section_logo', 'option');
                        $logo_url = $logo ? esc_url($logo['url']) : get_template_directory_uri() . '/images/logo.png';
                    ?>
                    <img src="<?php echo $logo_url; ?>" alt="Homelite Logo" class="about-logo">
                </div>
                <p><?php echo get_field('about_description', 'option') ?: 'Homelite is a real estate brand that connects people to well designed homes and sound investments. We keep the process simple, transparent, and reliable from first call to handover. Our identity is clean and confident, using approved color codes, clear type, and architecture-led imagery to signal lasting quality.'; ?></p>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3><?php echo get_field('stats_projects', 'option') ?: '128'; ?></h3>
                    <p>Completed Projects</p>
                </div>
                <div class="stat-item">
                    <h3><?php echo get_field('stats_years', 'option') ?: '10'; ?>+</h3>
                    <p>Years in Market</p>
                </div>
                <div class="stat-item">
                    <h3><?php echo get_field('stats_units', 'option') ?: '500'; ?>+</h3>
                    <p>Units Delivered</p>
                </div>
            </div>
            
            <!-- Partner Logos -->
            <div class="partner-logos">
                <div class="partner-slider">
                    <?php 
                    $partner_logos = get_field('partner_logos', 'option');
                    if ($partner_logos) : 
                        // Display ACF logos twice for seamless loop
                        for ($i = 0; $i < 2; $i++) :
                            foreach ($partner_logos as $logo) : ?>
                                <img src="<?php echo esc_url($logo['url']); ?>" alt="Partner Logo" class="partner-logo">
                            <?php endforeach;
                        endfor;
                    else : ?>
                        <!-- Default Partner Logos (Display twice for seamless loop) -->
                        <img src="<?php echo get_template_directory_uri(); ?>/images/brands/Logo.png" alt="Brand Partner 1" class="partner-logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/brands/Logo (1).png" alt="Brand Partner 2" class="partner-logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/brands/Logo (2).png" alt="Brand Partner 3" class="partner-logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/brands/Logo (3).png" alt="Brand Partner 4" class="partner-logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/brands/Logo (4).png" alt="Brand Partner 5" class="partner-logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/brands/Logo (5).png" alt="Brand Partner 6" class="partner-logo">
                        
                        <!-- Second set for seamless loop -->
                        <img src="<?php echo get_template_directory_uri(); ?>/images/brands/Logo.png" alt="Brand Partner 1" class="partner-logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/brands/Logo (1).png" alt="Brand Partner 2" class="partner-logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/brands/Logo (2).png" alt="Brand Partner 3" class="partner-logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/brands/Logo (3).png" alt="Brand Partner 4" class="partner-logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/brands/Logo (4).png" alt="Brand Partner 5" class="partner-logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/brands/Logo (5).png" alt="Brand Partner 6" class="partner-logo">
                    <?php endif; ?>
                    <div class="more-partners">||</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Properties of Distinction -->
    <section class="properties-distinction">
        <div class="container">
            <div class="properties-content">
                <div class="properties-left">
                    <h2>Properties of<br>Distinction</h2>
                    <div class="properties-button-container">
                        <a href="<?php echo get_post_type_archive_link('properties'); ?>" class="properties-button properties-dark">
                            VIEW ALL PROJECTS
                        </a>
                        <a href="<?php echo get_post_type_archive_link('properties'); ?>" class="properties-button properties-light">
                            VIEW ALL PROJECTS
                        </a>
                    </div>
                </div>
                <div class="properties-right">
                    <p><?php echo get_field('properties_description', 'option') ?: 'Each of these developments represents the very best of Homelite Real Estate — prime locations, impeccable architecture, and unmatched attention to detail. From skyline-defining residences to serene community living, these are properties designed not just to be owned, but to be treasured for generations.'; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Al Remal Section -->
    <section class="al-remal-section">
        <div class="container">
            <div class="al-remal-content">
                <div class="al-remal-info">
                    <div class="location-badge">
                        <?php echo get_field('al_remal_location', 'option') ?: 'Al Binal, Riyadh 135'; ?>
                    </div>
                    
                    <h2><?php echo get_field('al_remal_title', 'option') ?: 'Al Remal'; ?></h2>
                    
                    <div class="warranty-badges">
                        <span class="warranty-badge"><img src="<?php echo get_template_directory_uri(); ?>/images/Vector-badge.png" alt="Badge" class="warranty-icon">10-Year Structural Guarantee</span>
                        <span class="warranty-badge"><img src="<?php echo get_template_directory_uri(); ?>/images/Vector-badge.png" alt="Badge" class="warranty-icon">5-Year Electrical & Mechanical Warranty</span>
                    </div>
                    
                    <p><?php echo get_field('al_remal_description', 'option') ?: 'The Vanguard of Lifestyle presents a stately two-story villa that blends modern sophistication with timeless architectural grace. Its façade, finished in warm ivory stone, is framed by grand Corinthian columns that evoke a sense of grandeur and distinction. The villa is bathed in a cascade of soft, golden light, while a recessed entranceway offers both privacy and elegance.'; ?></p>
                    
                    <div class="remal-button-container">
                        <a href="<?php echo get_field('al_remal_link', 'option') ?: '#'; ?>" class="remal-button remal-dark">
                            SHOW MORE
                        </a>
                        <a href="<?php echo get_field('al_remal_link', 'option') ?: '#'; ?>" class="remal-button remal-light">
                            SHOW MORE
                        </a>
                    </div>
                </div>
                
                <div class="al-remal-image">
                    <?php if (get_field('al_remal_image', 'option')) : 
                        $al_remal_img = get_field('al_remal_image', 'option'); ?>
                        <img src="<?php echo esc_url($al_remal_img['url']); ?>" alt="Al Remal Property">
                    <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/ramal.png" alt="Al Remal Property">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Property -->
    <?php 
    $featured_property = get_field('featured_property', 'option');
    if ($featured_property) : ?>
    <section class="featured-property">
        <div class="container">
            <div class="property-showcase">
                <div class="property-info">
                    <div class="property-location">
                        <?php echo get_field('property_location_text', $featured_property->ID) ?: 'Al Binal, Riyadh 135'; ?>
                    </div>
                    <h3><?php echo $featured_property->post_title; ?></h3>
                    <div class="property-features">
                        <?php if (get_field('bedrooms', $featured_property->ID)) : ?>
                            <span><?php echo get_field('bedrooms', $featured_property->ID); ?> Bed Detached & Maintenance Warranty</span>
                        <?php endif; ?>
                    </div>
                    <p><?php echo wp_trim_words($featured_property->post_content, 30); ?></p>
                    <a href="<?php echo get_permalink($featured_property->ID); ?>" class="btn btn-primary">EXPLORE</a>
                </div>
                <div class="property-image">
                    <?php if (has_post_thumbnail($featured_property->ID)) : ?>
                        <?php echo get_the_post_thumbnail($featured_property->ID, 'large'); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Your Next Address Awaits -->
    <section class="next-address-section">
        <div class="container">
            <!-- Header Section -->
            <div class="address-header">
                <div class="logo-section">
                    <?php if (get_field('section_logo', 'option')) : 
                        $logo = get_field('section_logo', 'option'); ?>
                        <img src="<?php echo esc_url($logo['url']); ?>" alt="Homelite Logo" class="address-logo">
                    <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Logo.png" alt="Homelite Logo" class="address-logo">
                    <?php endif; ?>
                </div>
                <h2>Your Next Address Awaits</h2>
                <div class="connect-button-container">
                    <a href="<?php echo home_url('/contact-us'); ?>" class="connect-button connect-dark">
                        CONNECT WITH OUR TEAM
                    </a>
                    <a href="<?php echo home_url('/contact-us'); ?>" class="connect-button connect-light">
                        CONNECT WITH OUR TEAM
                    </a>
                </div>
            </div>
            
            <!-- Property Cards Grid 2x2 -->
            <div class="address-cards-grid">
                <?php 
                $property_cards = get_field('property_cards', 'option');
                if ($property_cards) : 
                    foreach ($property_cards as $card) : ?>
                        <div class="address-card" style="background-image: url('<?php echo esc_url($card['card_image']['url']); ?>');">
                            <div class="card-overlay">
                                <div class="card-tags">
                                    <span class="tag"><img src="<?php echo get_template_directory_uri(); ?>/images/Vector-badge.png" alt="Badge" class="tag-icon">Prime Location</span>
                                    <span class="tag"><img src="<?php echo get_template_directory_uri(); ?>/images/Vector-badge.png" alt="Badge" class="tag-icon">Prestige</span>
                                </div>
                                <h3><?php echo esc_html($card['card_title']); ?></h3>
                                <p><?php echo esc_html($card['card_description']); ?></p>
                            </div>
                        </div>
                    <?php endforeach;
                else : ?>
                    <!-- Default Cards -->
                    <div class="address-card" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/property-card-1.jpg');">
                        <div class="card-overlay">
                            <div class="card-tags">
                                <span class="tag"><img src="<?php echo get_template_directory_uri(); ?>/images/Vector-badge.png" alt="Badge" class="tag-icon">Prime Location</span>
                                <span class="tag"><img src="<?php echo get_template_directory_uri(); ?>/images/Vector-badge.png" alt="Badge" class="tag-icon">Prestige</span>
                            </div>
                            <h3>Address of Distinction</h3>
                            <p>Live where the city’s most influential call home. These are addresses that carry weight — in conversation, in investment value, and in the view from your balcony. Every detail, from the street you turn onto to the skyline you wake up to, reflects prestige.</p>
                        </div>
                    </div>

                    <div class="address-card" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/property-card-2.jpg');">
                        <div class="card-overlay">
                            <div class="card-tags">
                                <span class="tag"><img src="<?php echo get_template_directory_uri(); ?>/images/Vector-badge.png" alt="Badge" class="tag-icon">Security</span>
                                <span class="tag"><img src="<?php echo get_template_directory_uri(); ?>/images/Vector-badge.png" alt="Badge" class="tag-icon">Safe Haven</span>
                            </div>
                            <h3>Privacy Behind Every Door</h3>
                            <p>Your space should be yours alone. Our gated communities and discreet access points keep the world out when you want peace, and let you step into it only when you choose. Security here isn’t an add-on — it’s part of the architecture.</p>
                        </div>
                    </div>

                    <div class="address-card" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/property-card-3.jpg');">
                        <div class="card-overlay">
                            <div class="card-tags">
                                <span class="tag"><img src="<?php echo get_template_directory_uri(); ?>/images/Vector-badge.png" alt="Badge" class="tag-icon">Security</span>
                                <span class="tag"><img src="<?php echo get_template_directory_uri(); ?>/images/Vector-badge.png" alt="Badge" class="tag-icon">Safe Haven</span>
                            </div>
                            <h3>Privacy Behind Every Door</h3>
                            <p>Your space should be yours alone. Our gated communities and discreet access points keep the world out when you want peace, and let you step into it only when you choose. Security here isn’t an add-on — it’s part of the architecture.</p>
                        </div>
                    </div>

                    <div class="address-card" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/property-card-4.jpg');">
                        <div class="card-overlay">
                            <div class="card-tags">
                                <span class="tag"><img src="<?php echo get_template_directory_uri(); ?>/images/Vector-badge.png" alt="Badge" class="tag-icon">Legacy</span>
                                <span class="tag"><img src="<?php echo get_template_directory_uri(); ?>/images/Vector-badge.png" alt="Badge" class="tag-icon">Heritage</span>
                            </div>
                            <h3>Built for Generations</h3>
                            <p>A home should do more than look good today — it should stand strong for decades. From deep foundations to enduring materials, every element is chosen to outlast trends and weather alike. This is property that becomes part of your family’s story.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
?>