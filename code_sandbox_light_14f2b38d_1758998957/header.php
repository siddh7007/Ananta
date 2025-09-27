<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'ananta-cables'); ?></a>

    <header id="masthead" class="site-header">
        <div class="container">
            <div class="header-content">
                
                <div class="site-branding">
                    <?php if (has_custom_logo()) : ?>
                        <div class="site-logo">
                            <?php the_custom_logo(); ?>
                        </div>
                    <?php else : ?>
                        <div class="site-logo">
                            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                                <?php bloginfo('name'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <?php
                    $ananta_description = get_bloginfo('description', 'display');
                    if ($ananta_description || is_customize_preview()) :
                    ?>
                        <p class="site-description screen-reader-text"><?php echo $ananta_description; ?></p>
                    <?php endif; ?>
                </div><!-- .site-branding -->

                <nav id="site-navigation" class="main-navigation">
                    <button class="mobile-menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                        <i class="fas fa-bars"></i>
                        <span class="screen-reader-text"><?php esc_html_e('Menu', 'ananta-cables'); ?></span>
                    </button>
                    
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'primary-menu',
                        'container'      => false,
                        'fallback_cb'    => 'ananta_cables_fallback_menu',
                    ));
                    ?>
                </nav><!-- #site-navigation -->

                <div class="header-contact">
                    <div class="contact-info">
                        <span class="contact-phone">
                            <i class="fas fa-phone"></i>
                            <a href="tel:<?php echo esc_attr(str_replace(array(' ', '(', ')', '-'), '', get_theme_mod('ananta_phone', '+1 (555) 123-4567'))); ?>">
                                <?php echo esc_html(get_theme_mod('ananta_phone', '+1 (555) 123-4567')); ?>
                            </a>
                        </span>
                        <span class="contact-email">
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:<?php echo esc_attr(get_theme_mod('ananta_email', 'info@anantacables.com')); ?>">
                                <?php echo esc_html(get_theme_mod('ananta_email', 'info@anantacables.com')); ?>
                            </a>
                        </span>
                    </div>
                </div><!-- .header-contact -->

            </div><!-- .header-content -->
        </div><!-- .container -->
    </header><!-- #masthead -->

<?php
/**
 * Fallback menu if no menu is set
 */
function ananta_cables_fallback_menu() {
    echo '<ul id="primary-menu" class="menu">';
    
    // Home
    echo '<li class="menu-item"><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'ananta-cables') . '</a></li>';
    
    // Configure Cable
    $configure_page = get_page_by_path('configure-cable');
    if ($configure_page) {
        echo '<li class="menu-item"><a href="' . esc_url(get_permalink($configure_page->ID)) . '">' . esc_html__('Configure Cable', 'ananta-cables') . '</a></li>';
    }
    
    // Capabilities
    $capabilities_page = get_page_by_path('capabilities');
    if ($capabilities_page) {
        echo '<li class="menu-item"><a href="' . esc_url(get_permalink($capabilities_page->ID)) . '">' . esc_html__('Capabilities', 'ananta-cables') . '</a></li>';
    }
    
    // Industries
    $industries_page = get_page_by_path('industries');
    if ($industries_page) {
        echo '<li class="menu-item"><a href="' . esc_url(get_permalink($industries_page->ID)) . '">' . esc_html__('Industries', 'ananta-cables') . '</a></li>';
    }
    
    // Resources
    $resources_page = get_page_by_path('resources');
    if ($resources_page) {
        echo '<li class="menu-item"><a href="' . esc_url(get_permalink($resources_page->ID)) . '">' . esc_html__('Resources', 'ananta-cables') . '</a></li>';
    }
    
    // About
    $about_page = get_page_by_path('about');
    if ($about_page) {
        echo '<li class="menu-item"><a href="' . esc_url(get_permalink($about_page->ID)) . '">' . esc_html__('About', 'ananta-cables') . '</a></li>';
    }
    
    echo '</ul>';
}
?>