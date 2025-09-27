<?php
/**
 * Template for Resources Page
 * 
 * Template Name: Resources Page
 */

get_header();
?>

<main id="primary" class="site-main resources-page">

    <!-- Page Header -->
    <section class="page-header-section">
        <div class="container">
            <div class="page-header-content">
                <h1 class="page-title"><?php esc_html_e('Technical Resources', 'ananta-cables'); ?></h1>
                <p class="page-subtitle"><?php esc_html_e('Comprehensive technical documentation, industry insights, and engineering resources to help you design better cable solutions. Access our knowledge base, specifications, and expert guidance.', 'ananta-cables'); ?></p>
            </div>
        </div>
    </section>

    <!-- Resource Categories -->
    <section class="section-padding">
        <div class="container">
            
            <div class="resources-grid">
                
                <!-- Technical Documentation -->
                <div class="resource-category">
                    <div class="resource-header">
                        <div class="resource-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h2><?php esc_html_e('Technical Documentation', 'ananta-cables'); ?></h2>
                    </div>
                    
                    <p><?php esc_html_e('Comprehensive technical specifications, datasheets, and engineering documentation for informed decision-making.', 'ananta-cables'); ?></p>
                    
                    <div class="resource-items">
                        <div class="resource-item">
                            <h4><i class="fas fa-download"></i><?php esc_html_e('Cable Design Guidelines', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Best practices for custom cable design including conductor selection, shielding options, and environmental considerations.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Download PDF', 'ananta-cables'); ?></a>
                        </div>
                        
                        <div class="resource-item">
                            <h4><i class="fas fa-download"></i><?php esc_html_e('Connector Compatibility Matrix', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Comprehensive matrix of connector types, pin configurations, and cable compatibility information.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Download Excel', 'ananta-cables'); ?></a>
                        </div>
                        
                        <div class="resource-item">
                            <h4><i class="fas fa-download"></i><?php esc_html_e('Environmental Testing Standards', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Overview of key environmental testing standards and requirements for various industries and applications.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Download PDF', 'ananta-cables'); ?></a>
                        </div>
                    </div>
                </div>

                <!-- Design Tools -->
                <div class="resource-category">
                    <div class="resource-header">
                        <div class="resource-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h2><?php esc_html_e('Design Tools & Calculators', 'ananta-cables'); ?></h2>
                    </div>
                    
                    <p><?php esc_html_e('Interactive tools and calculators to help you design and specify the optimal cable solution for your application.', 'ananta-cables'); ?></p>
                    
                    <div class="resource-items">
                        <div class="resource-item">
                            <h4><i class="fas fa-calculator"></i><?php esc_html_e('Wire Gauge Calculator', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Calculate the appropriate wire gauge based on current requirements, voltage drop, and distance.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Launch Calculator', 'ananta-cables'); ?></a>
                        </div>
                        
                        <div class="resource-item">
                            <h4><i class="fas fa-calculator"></i><?php esc_html_e('Impedance Calculator', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Determine characteristic impedance for high-speed and RF cable applications.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Launch Calculator', 'ananta-cables'); ?></a>
                        </div>
                        
                        <div class="resource-item">
                            <h4><i class="fas fa-calculator"></i><?php esc_html_e('Bend Radius Calculator', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Calculate minimum bend radius requirements for various cable constructions and applications.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Launch Calculator', 'ananta-cables'); ?></a>
                        </div>
                    </div>
                </div>

                <!-- Standards & Certifications -->
                <div class="resource-category">
                    <div class="resource-header">
                        <div class="resource-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h2><?php esc_html_e('Standards & Certifications', 'ananta-cables'); ?></h2>
                    </div>
                    
                    <p><?php esc_html_e('Information about industry standards, certifications, and compliance requirements for various applications and markets.', 'ananta-cables'); ?></p>
                    
                    <div class="resource-items">
                        <div class="resource-item">
                            <h4><i class="fas fa-shield-alt"></i><?php esc_html_e('MIL-SPEC Standards Guide', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Comprehensive guide to military specifications for cables and connectors used in defense applications.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('View Guide', 'ananta-cables'); ?></a>
                        </div>
                        
                        <div class="resource-item">
                            <h4><i class="fas fa-heartbeat"></i><?php esc_html_e('Medical Device Standards', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Overview of FDA requirements and international standards for medical device cable applications.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('View Guide', 'ananta-cables'); ?></a>
                        </div>
                        
                        <div class="resource-item">
                            <h4><i class="fas fa-industry"></i><?php esc_html_e('Industrial Automation Standards', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Key standards and certifications for industrial automation and factory environment cable applications.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('View Guide', 'ananta-cables'); ?></a>
                        </div>
                    </div>
                </div>

                <!-- Application Notes -->
                <div class="resource-category">
                    <div class="resource-header">
                        <div class="resource-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h2><?php esc_html_e('Application Notes', 'ananta-cables'); ?></h2>
                    </div>
                    
                    <p><?php esc_html_e('Detailed application notes and case studies demonstrating successful cable solutions for specific industry challenges.', 'ananta-cables'); ?></p>
                    
                    <div class="resource-items">
                        <div class="resource-item">
                            <h4><i class="fas fa-file-alt"></i><?php esc_html_e('High-Speed Data Transmission', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Best practices for maintaining signal integrity in high-speed data and communication applications.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Read More', 'ananta-cables'); ?></a>
                        </div>
                        
                        <div class="resource-item">
                            <h4><i class="fas fa-file-alt"></i><?php esc_html_e('Harsh Environment Protection', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Strategies for protecting cables in extreme temperature, chemical, and mechanical stress environments.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Read More', 'ananta-cables'); ?></a>
                        </div>
                        
                        <div class="resource-item">
                            <h4><i class="fas fa-file-alt"></i><?php esc_html_e('EMI/RFI Shielding Solutions', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Effective electromagnetic interference and radio frequency interference shielding techniques.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Read More', 'ananta-cables'); ?></a>
                        </div>
                    </div>
                </div>

                <!-- White Papers -->
                <div class="resource-category">
                    <div class="resource-header">
                        <div class="resource-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h2><?php esc_html_e('White Papers & Research', 'ananta-cables'); ?></h2>
                    </div>
                    
                    <p><?php esc_html_e('In-depth technical white papers and research studies on emerging technologies and advanced cable design concepts.', 'ananta-cables'); ?></p>
                    
                    <div class="resource-items">
                        <div class="resource-item">
                            <h4><i class="fas fa-download"></i><?php esc_html_e('Next-Generation Cable Materials', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Research on advanced materials and their applications in high-performance cable design for future technologies.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Download Whitepaper', 'ananta-cables'); ?></a>
                        </div>
                        
                        <div class="resource-item">
                            <h4><i class="fas fa-download"></i><?php esc_html_e('AI and Machine Learning in Cable Design', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('How artificial intelligence and machine learning are revolutionizing cable design and manufacturing processes.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Download Whitepaper', 'ananta-cables'); ?></a>
                        </div>
                        
                        <div class="resource-item">
                            <h4><i class="fas fa-download"></i><?php esc_html_e('Sustainable Cable Manufacturing', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Environmental considerations and sustainable practices in cable design, manufacturing, and end-of-life management.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Download Whitepaper', 'ananta-cables'); ?></a>
                        </div>
                    </div>
                </div>

                <!-- Video Library -->
                <div class="resource-category">
                    <div class="resource-header">
                        <div class="resource-icon">
                            <i class="fas fa-play-circle"></i>
                        </div>
                        <h2><?php esc_html_e('Video Library', 'ananta-cables'); ?></h2>
                    </div>
                    
                    <p><?php esc_html_e('Educational videos, manufacturing process overviews, and product demonstrations to help you understand our capabilities.', 'ananta-cables'); ?></p>
                    
                    <div class="resource-items">
                        <div class="resource-item">
                            <h4><i class="fas fa-play"></i><?php esc_html_e('Cable Assembly Manufacturing Process', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Behind-the-scenes look at our state-of-the-art manufacturing facility and quality control processes.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Watch Video', 'ananta-cables'); ?></a>
                        </div>
                        
                        <div class="resource-item">
                            <h4><i class="fas fa-play"></i><?php esc_html_e('Custom Overmolding Demonstration', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Step-by-step demonstration of our custom overmolding process for enhanced cable protection.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Watch Video', 'ananta-cables'); ?></a>
                        </div>
                        
                        <div class="resource-item">
                            <h4><i class="fas fa-play"></i><?php esc_html_e('Quality Testing Procedures', 'ananta-cables'); ?></h4>
                            <p><?php esc_html_e('Overview of our comprehensive quality testing and validation procedures for various cable types.', 'ananta-cables'); ?></p>
                            <a href="#" class="resource-link"><?php esc_html_e('Watch Video', 'ananta-cables'); ?></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section-padding" style="background: #f8f9fa;">
        <div class="container">
            <div class="text-center mb-4">
                <h2><?php esc_html_e('Frequently Asked Questions', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Common questions about cable design, specifications, and manufacturing processes.', 'ananta-cables'); ?></p>
            </div>
            
            <div class="faq-container">
                <div class="row">
                    <div class="col-half">
                        
                        <div class="faq-item">
                            <h4 class="faq-question">
                                <i class="fas fa-question-circle"></i>
                                <?php esc_html_e('What information do I need to provide for a custom cable quote?', 'ananta-cables'); ?>
                            </h4>
                            <div class="faq-answer">
                                <p><?php esc_html_e('For an accurate quote, we need details about your application including: conductor count and gauge, cable length, connector types, environmental requirements, quantity needed, and any specific standards or certifications required.', 'ananta-cables'); ?></p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <h4 class="faq-question">
                                <i class="fas fa-question-circle"></i>
                                <?php esc_html_e('How long does it take to manufacture custom cables?', 'ananta-cables'); ?>
                            </h4>
                            <div class="faq-answer">
                                <p><?php esc_html_e('Lead times vary based on complexity and quantity. Simple assemblies typically take 2-3 weeks, while complex custom designs may require 4-6 weeks. Rush orders can often be accommodated for an additional fee.', 'ananta-cables'); ?></p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <h4 class="faq-question">
                                <i class="fas fa-question-circle"></i>
                                <?php esc_html_e('Do you provide prototypes before full production?', 'ananta-cables'); ?>
                            </h4>
                            <div class="faq-answer">
                                <p><?php esc_html_e('Yes, we strongly recommend prototyping for custom designs. Prototypes allow you to validate the design before committing to full production quantities and help identify any potential improvements.', 'ananta-cables'); ?></p>
                            </div>
                        </div>

                    </div>
                    
                    <div class="col-half">
                        
                        <div class="faq-item">
                            <h4 class="faq-question">
                                <i class="fas fa-question-circle"></i>
                                <?php esc_html_e('What quality certifications do you maintain?', 'ananta-cables'); ?>
                            </h4>
                            <div class="faq-answer">
                                <p><?php esc_html_e('We maintain ISO 9001:2015, AS9100, and IPC/WHMA certifications. We also comply with various industry-specific standards including MIL-SPEC, FDA, UL, and others as required by your application.', 'ananta-cables'); ?></p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <h4 class="faq-question">
                                <i class="fas fa-question-circle"></i>
                                <?php esc_html_e('Can you help with cable design optimization?', 'ananta-cables'); ?>
                            </h4>
                            <div class="faq-answer">
                                <p><?php esc_html_e('Absolutely! Our experienced engineering team works with you to optimize cable designs for performance, cost, and manufacturability. We provide recommendations on materials, construction, and specifications.', 'ananta-cables'); ?></p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <h4 class="faq-question">
                                <i class="fas fa-question-circle"></i>
                                <?php esc_html_e('What is your minimum order quantity?', 'ananta-cables'); ?>
                            </h4>
                            <div class="faq-answer">
                                <p><?php esc_html_e('Minimum order quantities vary depending on the complexity of the cable assembly. Simple configurations may have MOQs as low as 10-25 pieces, while complex custom assemblies may require 50-100 pieces minimum.', 'ananta-cables'); ?></p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Technical Support -->
    <section class="contact-section">
        <div class="container">
            <div class="text-center">
                <h2><?php esc_html_e('Need Technical Support?', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Our engineering team is here to help you find the right solution. Contact us for technical consultation, design assistance, or any questions about our capabilities.', 'ananta-cables'); ?></p>
                
                <div class="hero-buttons mt-3">
                    <?php
                    $capabilities_page = get_page_by_path('capabilities');
                    ?>
                    <a href="<?php echo esc_url($capabilities_page ? get_permalink($capabilities_page->ID) . '#contact' : home_url('/capabilities/#contact')); ?>" class="btn btn-primary">
                        <?php esc_html_e('Contact Engineering Team', 'ananta-cables'); ?>
                    </a>
                    <a href="tel:<?php echo esc_attr(str_replace(array(' ', '(', ')', '-'), '', get_theme_mod('ananta_phone', '+1 (555) 123-4567'))); ?>" class="btn btn-secondary">
                        <?php esc_html_e('Call Technical Support', 'ananta-cables'); ?>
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

<style>
.resources-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 3rem;
    margin-top: 3rem;
}

.resource-category {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.resource-header {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
}

.resource-icon {
    background: linear-gradient(135deg, #0066cc, #004499);
    color: white;
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-right: 1rem;
    flex-shrink: 0;
}

.resource-category h2 {
    color: #333;
    margin: 0;
}

.resource-items {
    margin-top: 1.5rem;
}

.resource-item {
    border-left: 3px solid #0066cc;
    padding: 1rem 0 1rem 1.5rem;
    margin-bottom: 1.5rem;
}

.resource-item h4 {
    color: #333;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
}

.resource-item h4 i {
    margin-right: 0.5rem;
    color: #0066cc;
}

.resource-item p {
    color: #666;
    margin-bottom: 0.75rem;
}

.resource-link {
    color: #0066cc;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s ease;
}

.resource-link:hover {
    color: #004499;
}

.faq-container {
    max-width: 900px;
    margin: 0 auto;
}

.faq-item {
    background: white;
    margin-bottom: 1rem;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.faq-question {
    background: #f8f9fa;
    padding: 1.5rem;
    margin: 0;
    cursor: pointer;
    display: flex;
    align-items: center;
    transition: background-color 0.3s ease;
}

.faq-question:hover {
    background: #e9ecef;
}

.faq-question i {
    margin-right: 1rem;
    color: #0066cc;
}

.faq-answer {
    padding: 1.5rem;
    border-top: 1px solid #eee;
}

.faq-answer p {
    margin: 0;
    color: #555;
}

@media (max-width: 768px) {
    .resources-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .resource-category {
        padding: 1.5rem;
    }
}
</style>

<?php get_footer(); ?>