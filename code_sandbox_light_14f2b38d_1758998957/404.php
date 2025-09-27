<?php
/**
 * The template for displaying 404 pages (not found)
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">
        <section class="error-404 not-found section-padding">
            <div class="text-center">
                <div class="error-code">
                    <h1 style="font-size: 8rem; color: #0066cc; font-weight: 700; margin-bottom: 1rem;">404</h1>
                </div>
                
                <header class="page-header">
                    <h2 class="page-title"><?php esc_html_e('Page Not Found', 'ananta-cables'); ?></h2>
                    <p><?php esc_html_e('Sorry, but the page you were looking for could not be found.', 'ananta-cables'); ?></p>
                </header><!-- .page-header -->

                <div class="page-content">
                    <p><?php esc_html_e('It looks like nothing was found at this location. You can try one of the links below or search for what you were looking for.', 'ananta-cables'); ?></p>

                    <div class="error-actions">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                            <i class="fas fa-home"></i>
                            <?php esc_html_e('Back to Home', 'ananta-cables'); ?>
                        </a>
                        
                        <?php
                        $capabilities_page = get_page_by_path('capabilities');
                        if ($capabilities_page) :
                        ?>
                            <a href="<?php echo esc_url(get_permalink($capabilities_page->ID)); ?>" class="btn btn-outline">
                                <?php esc_html_e('Our Capabilities', 'ananta-cables'); ?>
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="search-form-container mt-4">
                        <?php get_search_form(); ?>
                    </div>

                    <div class="helpful-links mt-4">
                        <h4><?php esc_html_e('Popular Pages:', 'ananta-cables'); ?></h4>
                        <ul style="list-style: none; padding: 0;">
                            <li><a href="<?php echo esc_url(home_url('/capabilities/')); ?>"><?php esc_html_e('Our Capabilities', 'ananta-cables'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/configure-cable/')); ?>"><?php esc_html_e('Configure Cable', 'ananta-cables'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/industries/')); ?>"><?php esc_html_e('Industries We Serve', 'ananta-cables'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/about/')); ?>"><?php esc_html_e('About Us', 'ananta-cables'); ?></a></li>
                        </ul>
                    </div>

                    <div class="contact-info mt-4">
                        <h4><?php esc_html_e('Need Help? Contact Us:', 'ananta-cables'); ?></h4>
                        <p>
                            <i class="fas fa-phone"></i>
                            <a href="tel:<?php echo esc_attr(str_replace(array(' ', '(', ')', '-'), '', get_theme_mod('ananta_phone', '+1 (555) 123-4567'))); ?>">
                                <?php echo esc_html(get_theme_mod('ananta_phone', '+1 (555) 123-4567')); ?>
                            </a>
                            <br>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:<?php echo esc_attr(get_theme_mod('ananta_email', 'info@anantacables.com')); ?>">
                                <?php echo esc_html(get_theme_mod('ananta_email', 'info@anantacables.com')); ?>
                            </a>
                        </p>
                    </div>
                </div><!-- .page-content -->
            </div>
        </section><!-- .error-404 -->
    </div>
</main><!-- #primary -->

<style>
.error-404 {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
}

.error-actions {
    margin: 2rem 0;
}

.error-actions .btn {
    margin: 0 0.5rem 0.5rem 0;
}

.helpful-links ul {
    display: inline-block;
    text-align: left;
}

.helpful-links li {
    margin-bottom: 0.5rem;
}

.contact-info {
    background: #f8f9fa;
    padding: 2rem;
    border-radius: 10px;
    margin-top: 2rem;
}
</style>

<?php get_footer(); ?>