    <footer id="colophon" class="site-footer">
        <div class="container">
            <div class="footer-content">
                
                <div class="footer-section company-info">
                    <h3><?php bloginfo('name'); ?></h3>
                    <p><?php echo esc_html(get_bloginfo('description')); ?></p>
                    <p><?php echo esc_html(get_theme_mod('ananta_address', '123 Industrial Blvd, Manufacturing City, ST 12345')); ?></p>
                    
                    <div class="contact-details">
                        <p>
                            <i class="fas fa-phone"></i>
                            <a href="tel:<?php echo esc_attr(str_replace(array(' ', '(', ')', '-'), '', get_theme_mod('ananta_phone', '+1 (555) 123-4567'))); ?>">
                                <?php echo esc_html(get_theme_mod('ananta_phone', '+1 (555) 123-4567')); ?>
                            </a>
                        </p>
                        <p>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:<?php echo esc_attr(get_theme_mod('ananta_email', 'info@anantacables.com')); ?>">
                                <?php echo esc_html(get_theme_mod('ananta_email', 'info@anantacables.com')); ?>
                            </a>
                        </p>
                    </div>
                </div>

                <div class="footer-section services-links">
                    <h3><?php esc_html_e('Our Services', 'ananta-cables'); ?></h3>
                    <?php
                    $capabilities_page = get_page_by_path('capabilities');
                    $capabilities_url = $capabilities_page ? get_permalink($capabilities_page->ID) : home_url('/capabilities/');
                    ?>
                    <ul>
                        <li><a href="<?php echo esc_url($capabilities_url . '#design-center'); ?>"><?php esc_html_e('Custom Cable Design', 'ananta-cables'); ?></a></li>
                        <li><a href="<?php echo esc_url($capabilities_url . '#capabilities'); ?>"><?php esc_html_e('Electromechanical Assembly', 'ananta-cables'); ?></a></li>
                        <li><a href="<?php echo esc_url($capabilities_url . '#capabilities'); ?>"><?php esc_html_e('Box Build Integration', 'ananta-cables'); ?></a></li>
                        <li><a href="<?php echo esc_url($capabilities_url . '#capabilities'); ?>"><?php esc_html_e('Overmolding & Strain Relief', 'ananta-cables'); ?></a></li>
                        <li><a href="<?php echo esc_url($capabilities_url . '#capabilities'); ?>"><?php esc_html_e('Secondary Fabrication', 'ananta-cables'); ?></a></li>
                    </ul>
                </div>

                <div class="footer-section industries-links">
                    <h3><?php esc_html_e('Industries We Serve', 'ananta-cables'); ?></h3>
                    <ul>
                        <li><a href="<?php echo esc_url($capabilities_url . '#industries'); ?>"><?php esc_html_e('Medical Devices', 'ananta-cables'); ?></a></li>
                        <li><a href="<?php echo esc_url($capabilities_url . '#industries'); ?>"><?php esc_html_e('Aerospace', 'ananta-cables'); ?></a></li>
                        <li><a href="<?php echo esc_url($capabilities_url . '#industries'); ?>"><?php esc_html_e('Military & Defense', 'ananta-cables'); ?></a></li>
                        <li><a href="<?php echo esc_url($capabilities_url . '#industries'); ?>"><?php esc_html_e('Industrial Automation', 'ananta-cables'); ?></a></li>
                        <li><a href="<?php echo esc_url($capabilities_url . '#industries'); ?>"><?php esc_html_e('Data Center & AI', 'ananta-cables'); ?></a></li>
                    </ul>
                </div>

                <div class="footer-section quick-links">
                    <h3><?php esc_html_e('Quick Links', 'ananta-cables'); ?></h3>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'container'      => false,
                        'fallback_cb'    => 'ananta_cables_footer_fallback_menu',
                    ));
                    ?>
                    
                    <div class="cta-footer">
                        <a href="<?php echo esc_url($capabilities_url . '#contact'); ?>" class="btn btn-primary">
                            <?php esc_html_e('Get 12-Hour Quote', 'ananta-cables'); ?>
                        </a>
                    </div>
                </div>

                <div class="footer-section newsletter">
                    <h3><?php esc_html_e('Stay Connected', 'ananta-cables'); ?></h3>
                    <p><?php esc_html_e('Subscribe to our newsletter for industry updates and technical insights.', 'ananta-cables'); ?></p>
                    
                    <form class="newsletter-form" action="#" method="post">
                        <div class="form-group">
                            <input type="email" name="newsletter_email" placeholder="<?php esc_attr_e('Your email address', 'ananta-cables'); ?>" required>
                            <button type="submit" class="btn btn-outline">
                                <?php esc_html_e('Subscribe', 'ananta-cables'); ?>
                            </button>
                        </div>
                    </form>

                    <div class="social-links">
                        <a href="#" aria-label="<?php esc_attr_e('LinkedIn', 'ananta-cables'); ?>"><i class="fab fa-linkedin"></i></a>
                        <a href="#" aria-label="<?php esc_attr_e('Twitter', 'ananta-cables'); ?>"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="<?php esc_attr_e('YouTube', 'ananta-cables'); ?>"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

            </div><!-- .footer-content -->

            <div class="footer-bottom">
                <div class="row">
                    <div class="col">
                        <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'ananta-cables'); ?></p>
                    </div>
                    <div class="col">
                        <div class="footer-menu">
                            <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php esc_html_e('Privacy Policy', 'ananta-cables'); ?></a>
                            <a href="<?php echo esc_url(home_url('/terms-of-service/')); ?>"><?php esc_html_e('Terms of Service', 'ananta-cables'); ?></a>
                            <a href="<?php echo esc_url(home_url('/sitemap/')); ?>"><?php esc_html_e('Sitemap', 'ananta-cables'); ?></a>
                        </div>
                    </div>
                </div>
            </div><!-- .footer-bottom -->

        </div><!-- .container -->
    </footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

<script>
// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.mobile-menu-toggle');
    const navigation = document.querySelector('.main-navigation');
    
    if (menuToggle && navigation) {
        menuToggle.addEventListener('click', function() {
            navigation.classList.toggle('active');
            const expanded = navigation.classList.contains('active');
            menuToggle.setAttribute('aria-expanded', expanded);
        });
    }
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            const headerHeight = document.querySelector('.site-header').offsetHeight;
            const targetPosition = target.offsetTop - headerHeight;
            
            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        }
    });
});

// Header scroll effect
window.addEventListener('scroll', function() {
    const header = document.querySelector('.site-header');
    if (window.scrollY > 100) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});
</script>

</body>
</html>

<?php
/**
 * Footer fallback menu if no footer menu is set
 */
function ananta_cables_footer_fallback_menu() {
    echo '<ul class="footer-menu-list">';
    
    // Home
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'ananta-cables') . '</a></li>';
    
    // Configure Cable
    $configure_page = get_page_by_path('configure-cable');
    if ($configure_page) {
        echo '<li><a href="' . esc_url(get_permalink($configure_page->ID)) . '">' . esc_html__('Configure Cable', 'ananta-cables') . '</a></li>';
    }
    
    // Capabilities
    $capabilities_page = get_page_by_path('capabilities');
    if ($capabilities_page) {
        echo '<li><a href="' . esc_url(get_permalink($capabilities_page->ID)) . '">' . esc_html__('Capabilities', 'ananta-cables') . '</a></li>';
    }
    
    // Industries
    $industries_page = get_page_by_path('industries');
    if ($industries_page) {
        echo '<li><a href="' . esc_url(get_permalink($industries_page->ID)) . '">' . esc_html__('Industries', 'ananta-cables') . '</a></li>';
    }
    
    // Resources
    $resources_page = get_page_by_path('resources');
    if ($resources_page) {
        echo '<li><a href="' . esc_url(get_permalink($resources_page->ID)) . '">' . esc_html__('Resources', 'ananta-cables') . '</a></li>';
    }
    
    // About
    $about_page = get_page_by_path('about');
    if ($about_page) {
        echo '<li><a href="' . esc_url(get_permalink($about_page->ID)) . '">' . esc_html__('About', 'ananta-cables') . '</a></li>';
    }
    
    echo '</ul>';
}
?>