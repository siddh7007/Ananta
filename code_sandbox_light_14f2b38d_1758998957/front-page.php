<?php
/**
 * The front page template file
 * 
 * This template is used for the site's homepage
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <?php echo esc_html(get_theme_mod('hero_title', 'Custom Cable Solutions for Mission-Critical Applications')); ?>
                </h1>
                <p class="hero-subtitle">
                    <?php echo esc_html(get_theme_mod('hero_subtitle', 'Precision-engineered cables and electromechanical assemblies manufactured to your exact specifications. From prototype to production, we deliver quality that exceeds expectations.')); ?>
                </p>
                <div class="hero-buttons">
                    <?php
                    $capabilities_page = get_page_by_path('capabilities');
                    $configure_page = get_page_by_path('configure-cable');
                    ?>
                    <a href="<?php echo esc_url($capabilities_page ? get_permalink($capabilities_page->ID) : home_url('/capabilities/')); ?>" class="btn btn-primary">
                        <?php esc_html_e('Explore Our Capabilities', 'ananta-cables'); ?>
                    </a>
                    <a href="<?php echo esc_url($configure_page ? get_permalink($configure_page->ID) : home_url('/configure-cable/')); ?>" class="btn btn-secondary">
                        <?php esc_html_e('Configure Your Cable', 'ananta-cables'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Features Section -->
    <section class="features-section section-padding">
        <div class="container">
            <div class="text-center mb-4">
                <h2><?php esc_html_e('Why Choose Ananta Cable Solutions?', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Industry-leading expertise in custom cable manufacturing and electromechanical assembly services.', 'ananta-cables'); ?></p>
            </div>
            
            <div class="row">
                <div class="col-third">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <h3 class="feature-title"><?php esc_html_e('12-Hour Quote Response', 'ananta-cables'); ?></h3>
                        <p class="feature-description">
                            <?php esc_html_e('Get detailed quotes faster than anyone in the industry. Our engineering team reviews your specifications and provides comprehensive pricing within 12 hours.', 'ananta-cables'); ?>
                        </p>
                    </div>
                </div>
                
                <div class="col-third">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-medal"></i>
                        </div>
                        <h3 class="feature-title"><?php esc_html_e('ISO 9001:2015 Certified', 'ananta-cables'); ?></h3>
                        <p class="feature-description">
                            <?php esc_html_e('Quality management systems that ensure consistent, high-quality products. Every cable assembly meets or exceeds industry standards for reliability and performance.', 'ananta-cables'); ?>
                        </p>
                    </div>
                </div>
                
                <div class="col-third">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h3 class="feature-title"><?php esc_html_e('Custom Engineering', 'ananta-cables'); ?></h3>
                        <p class="feature-description">
                            <?php esc_html_e('Our experienced engineers work with you to develop custom solutions for unique applications. From concept to production, we optimize for performance and cost.', 'ananta-cables'); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Overview -->
    <section class="services-section section-padding">
        <div class="container">
            <div class="text-center mb-4">
                <h2><?php esc_html_e('Our Core Services', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Comprehensive cable and assembly solutions for demanding applications across multiple industries.', 'ananta-cables'); ?></p>
            </div>
            
            <div class="row">
                <?php
                // Get services from custom post type
                $services_query = new WP_Query(array(
                    'post_type' => 'service',
                    'posts_per_page' => 6,
                    'post_status' => 'publish'
                ));
                
                if ($services_query->have_posts()) :
                    while ($services_query->have_posts()) : $services_query->the_post();
                        $icon = get_post_meta(get_the_ID(), '_service_icon', true);
                        $features = get_post_meta(get_the_ID(), '_service_features', true);
                ?>
                
                <div class="col-half">
                    <div class="service-item fade-in">
                        <?php if ($icon) : ?>
                            <div class="service-icon">
                                <i class="<?php echo esc_attr($icon); ?>"></i>
                            </div>
                        <?php endif; ?>
                        
                        <h3 class="service-title"><?php the_title(); ?></h3>
                        
                        <div class="service-content">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <?php if ($features) : ?>
                            <ul class="service-features">
                                <?php
                                $feature_list = explode("\n", $features);
                                foreach ($feature_list as $feature) {
                                    if (trim($feature)) {
                                        echo '<li><i class="fas fa-check"></i>' . esc_html(trim($feature)) . '</li>';
                                    }
                                }
                                ?>
                            </ul>
                        <?php endif; ?>
                        
                        <a href="<?php the_permalink(); ?>" class="btn btn-outline">
                            <?php esc_html_e('Learn More', 'ananta-cables'); ?>
                        </a>
                    </div>
                </div>
                
                <?php 
                    endwhile;
                    wp_reset_postdata();
                else :
                    // Fallback content if no services are created
                ?>
                
                <div class="col-half">
                    <div class="service-item fade-in">
                        <div class="service-icon">
                            <i class="fas fa-drafting-compass"></i>
                        </div>
                        <h3 class="service-title"><?php esc_html_e('Custom Cable Design', 'ananta-cables'); ?></h3>
                        <p><?php esc_html_e('Engineered solutions tailored to your specific requirements, from simple wire harnesses to complex multi-conductor assemblies.', 'ananta-cables'); ?></p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i><?php esc_html_e('Application-specific design', 'ananta-cables'); ?></li>
                            <li><i class="fas fa-check"></i><?php esc_html_e('Material selection optimization', 'ananta-cables'); ?></li>
                            <li><i class="fas fa-check"></i><?php esc_html_e('Compliance with industry standards', 'ananta-cables'); ?></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-half">
                    <div class="service-item fade-in">
                        <div class="service-icon">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <h3 class="service-title"><?php esc_html_e('Electromechanical Assembly', 'ananta-cables'); ?></h3>
                        <p><?php esc_html_e('Complete assembly services including termination, testing, and quality assurance for reliable, high-performance products.', 'ananta-cables'); ?></p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i><?php esc_html_e('Precision termination', 'ananta-cables'); ?></li>
                            <li><i class="fas fa-check"></i><?php esc_html_e('Automated testing protocols', 'ananta-cables'); ?></li>
                            <li><i class="fas fa-check"></i><?php esc_html_e('Quality documentation', 'ananta-cables'); ?></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-half">
                    <div class="service-item fade-in">
                        <div class="service-icon">
                            <i class="fas fa-cube"></i>
                        </div>
                        <h3 class="service-title"><?php esc_html_e('Box Build Integration', 'ananta-cables'); ?></h3>
                        <p><?php esc_html_e('Complete system assembly services combining cables, connectors, and electronic components into finished products.', 'ananta-cables'); ?></p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i><?php esc_html_e('System-level integration', 'ananta-cables'); ?></li>
                            <li><i class="fas fa-check"></i><?php esc_html_e('Functional testing', 'ananta-cables'); ?></li>
                            <li><i class="fas fa-check"></i><?php esc_html_e('Custom packaging solutions', 'ananta-cables'); ?></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-half">
                    <div class="service-item fade-in">
                        <div class="service-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="service-title"><?php esc_html_e('Overmolding & Strain Relief', 'ananta-cables'); ?></h3>
                        <p><?php esc_html_e('Enhanced protection and durability through custom overmolding solutions designed for harsh environments.', 'ananta-cables'); ?></p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i><?php esc_html_e('Environmental protection', 'ananta-cables'); ?></li>
                            <li><i class="fas fa-check"></i><?php esc_html_e('Mechanical strain relief', 'ananta-cables'); ?></li>
                            <li><i class="fas fa-check"></i><?php esc_html_e('Custom color options', 'ananta-cables'); ?></li>
                        </ul>
                    </div>
                </div>
                
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-4">
                <?php
                $capabilities_page = get_page_by_path('capabilities');
                ?>
                <a href="<?php echo esc_url($capabilities_page ? get_permalink($capabilities_page->ID) : home_url('/capabilities/')); ?>" class="btn btn-primary">
                    <?php esc_html_e('View All Capabilities', 'ananta-cables'); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Industries Section -->
    <section class="industries-section section-padding">
        <div class="container">
            <div class="text-center mb-4">
                <h2><?php esc_html_e('Industries We Serve', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Trusted by leading companies across mission-critical industries worldwide.', 'ananta-cables'); ?></p>
            </div>
            
            <div class="row">
                <div class="col-quarter">
                    <div class="industry-card fade-in">
                        <div class="industry-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h4><?php esc_html_e('Medical Devices', 'ananta-cables'); ?></h4>
                        <p><?php esc_html_e('Biocompatible cables for diagnostic equipment, patient monitoring, and surgical instruments.', 'ananta-cables'); ?></p>
                    </div>
                </div>
                
                <div class="col-quarter">
                    <div class="industry-card fade-in">
                        <div class="industry-icon">
                            <i class="fas fa-plane"></i>
                        </div>
                        <h4><?php esc_html_e('Aerospace', 'ananta-cables'); ?></h4>
                        <p><?php esc_html_e('Lightweight, high-performance cables for avionics, satellite systems, and aircraft applications.', 'ananta-cables'); ?></p>
                    </div>
                </div>
                
                <div class="col-quarter">
                    <div class="industry-card fade-in">
                        <div class="industry-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4><?php esc_html_e('Military & Defense', 'ananta-cables'); ?></h4>
                        <p><?php esc_html_e('Ruggedized solutions for tactical communications, radar systems, and defense electronics.', 'ananta-cables'); ?></p>
                    </div>
                </div>
                
                <div class="col-quarter">
                    <div class="industry-card fade-in">
                        <div class="industry-icon">
                            <i class="fas fa-server"></i>
                        </div>
                        <h4><?php esc_html_e('Data Centers & AI', 'ananta-cables'); ?></h4>
                        <p><?php esc_html_e('High-speed data cables and power distribution solutions for modern computing infrastructure.', 'ananta-cables'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="contact-section">
        <div class="container">
            <div class="text-center">
                <h2><?php esc_html_e('Ready to Get Started?', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Contact our engineering team today for a custom quote on your cable assembly project.', 'ananta-cables'); ?></p>
                
                <div class="hero-buttons mt-3">
                    <?php
                    $capabilities_page = get_page_by_path('capabilities');
                    ?>
                    <a href="<?php echo esc_url($capabilities_page ? get_permalink($capabilities_page->ID) . '#contact' : home_url('/capabilities/#contact')); ?>" class="btn btn-primary">
                        <?php esc_html_e('Get Your 12-Hour Quote', 'ananta-cables'); ?>
                    </a>
                    <a href="tel:<?php echo esc_attr(str_replace(array(' ', '(', ')', '-'), '', get_theme_mod('ananta_phone', '+1 (555) 123-4567'))); ?>" class="btn btn-secondary">
                        <?php esc_html_e('Call Now', 'ananta-cables'); ?>
                    </a>
                </div>
                
                <div class="contact-info-inline mt-3">
                    <p>
                        <i class="fas fa-phone"></i>
                        <strong><?php echo esc_html(get_theme_mod('ananta_phone', '+1 (555) 123-4567')); ?></strong>
                        &nbsp;&nbsp;|&nbsp;&nbsp;
                        <i class="fas fa-envelope"></i>
                        <strong><?php echo esc_html(get_theme_mod('ananta_email', 'info@anantacables.com')); ?></strong>
                    </p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>