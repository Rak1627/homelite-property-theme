<?php
/**
 * Template Name: Contact Us
 * Contact Us Page for Homelite Property Site
 *
 * @package propertytheme
 */

get_header();
?>

<main id="primary" class="site-main contact-page">
    
    <!-- Contact Form Section -->
    <section class="contact-form-section">
        <div class="container">
            <div class="contact-form-wrapper">
                <div class="contact-form-container">
                    <h2>Express your Interest</h2>
                    <p class="form-description">Fill in the form below</p>
                    
                    <form class="contact-form" method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First Name *</label>
                                <input type="text" id="first_name" name="first_name" required>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" id="last_name" name="last_name">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Contact Number *</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="5"></textarea>
                        </div>
                        
                        <div class="form-checkboxes">
                            <div class="checkbox-group">
                                <input type="checkbox" id="updates" name="updates">
                                <label for="updates">I would like to receive updates from Homelite</label>
                            </div>
                            <div class="checkbox-group">
                                <input type="checkbox" id="privacy" name="privacy" required>
                                <label for="privacy">I have read and agree to <a href="<?php echo home_url('/privacy-policy'); ?>">Privacy and Policy</a></label>
                            </div>
                        </div>
                        
                        <button type="submit" class="submit-btn">SUBMIT FORM</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Still Have Queries Section -->
    <section class="queries-section">
        <div class="container">
            <div class="queries-content">
                <div class="queries-logo">
                    <?php 
                    $logo = get_field('section_logo', 'option');
                    if ($logo) : ?>
                        <img src="<?php echo esc_url($logo['url']); ?>" alt="Homelite Logo">
                    <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/logo.png" alt="Homelite Logo">
                    <?php endif; ?>
                </div>
                
                <h3>Still have queries?</h3>
                <p>Contact Us directly</p>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span><?php echo get_field('contact_email', 'option') ?: 'info@homelite.come'; ?></span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span><?php echo get_field('contact_phone', 'option') ?: '012 XXX XXXX'; ?></span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo get_field('contact_address', 'option') ?: 'King Fahd Road, Al Olaya District, Riyadh 12212'; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
?>