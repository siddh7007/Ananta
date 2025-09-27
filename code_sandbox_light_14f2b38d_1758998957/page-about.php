<?php
/**
 * Template for About Page
 * 
 * Template Name: About Page
 */

get_header();
?>

<main id="primary" class="site-main about-page">

    <!-- Page Header -->
    <section class="page-header-section">
        <div class="container">
            <div class="page-header-content">
                <h1 class="page-title"><?php esc_html_e('About Ananta Cable Solutions', 'ananta-cables'); ?></h1>
                <p class="page-subtitle"><?php esc_html_e('Leading manufacturer of custom cable assemblies and electromechanical solutions. Over two decades of engineering excellence serving mission-critical applications worldwide.', 'ananta-cables'); ?></p>
            </div>
        </div>
    </section>

    <!-- Company Overview -->
    <section class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-half">
                    <h2><?php esc_html_e('Our Story', 'ananta-cables'); ?></h2>
                    <p><?php esc_html_e('Founded in 2002, Ananta Cable Solutions has grown from a small cable assembly shop to a leading manufacturer serving customers across aerospace, medical, defense, and industrial markets. Our commitment to quality, innovation, and customer service has made us the trusted partner for companies requiring the highest levels of reliability and performance.', 'ananta-cables'); ?></p>
                    
                    <p><?php esc_html_e('What started as a vision to provide superior custom cable solutions has evolved into a comprehensive manufacturing operation capable of handling everything from simple wire harnesses to complex electromechanical assemblies. Our state-of-the-art facility, experienced team, and unwavering focus on quality have earned us recognition as an industry leader.', 'ananta-cables'); ?></p>
                    
                    <p><?php esc_html_e('Today, we partner with Fortune 500 companies, innovative startups, and everything in between, helping them bring their products to market faster and more reliably than ever before.', 'ananta-cables'); ?></p>
                </div>
                <div class="col-half">
                    <div class="image-placeholder">
                        <i class="fas fa-industry"></i>
                        <p><?php esc_html_e('Ananta Cable Solutions Manufacturing Facility', 'ananta-cables'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission, Vision, Values -->
    <section class="section-padding" style="background: #f8f9fa;">
        <div class="container">
            <div class="text-center mb-4">
                <h2><?php esc_html_e('Our Mission, Vision & Values', 'ananta-cables'); ?></h2>
            </div>
            
            <div class="row">
                <div class="col-third">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3><?php esc_html_e('Mission', 'ananta-cables'); ?></h3>
                        <p><?php esc_html_e('To deliver exceptional custom cable solutions that exceed customer expectations through innovative engineering, superior quality, and outstanding service. We enable our customers\' success by providing reliable, high-performance cables that meet the most demanding requirements.', 'ananta-cables'); ?></p>
                    </div>
                </div>
                
                <div class="col-third">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3><?php esc_html_e('Vision', 'ananta-cables'); ?></h3>
                        <p><?php esc_html_e('To be the global leader in custom cable manufacturing, recognized for our technical expertise, innovation, and commitment to advancing the industries we serve. We strive to set new standards for quality, reliability, and customer partnership.', 'ananta-cables'); ?></p>
                    </div>
                </div>
                
                <div class="col-third">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3><?php esc_html_e('Values', 'ananta-cables'); ?></h3>
                        <ul class="values-list">
                            <li><?php esc_html_e('Quality Excellence', 'ananta-cables'); ?></li>
                            <li><?php esc_html_e('Innovation & Continuous Improvement', 'ananta-cables'); ?></li>
                            <li><?php esc_html_e('Customer Partnership', 'ananta-cables'); ?></li>
                            <li><?php esc_html_e('Integrity & Transparency', 'ananta-cables'); ?></li>
                            <li><?php esc_html_e('Employee Empowerment', 'ananta-cables'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Statistics -->
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-4">
                <h2><?php esc_html_e('By the Numbers', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Our track record of success and continuous growth demonstrates our commitment to excellence.', 'ananta-cables'); ?></p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">20+</div>
                    <div class="stat-label"><?php esc_html_e('Years in Business', 'ananta-cables'); ?></div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label"><?php esc_html_e('Satisfied Customers', 'ananta-cables'); ?></div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-number">50,000+</div>
                    <div class="stat-label"><?php esc_html_e('Cable Assemblies Delivered', 'ananta-cables'); ?></div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-number">99.8%</div>
                    <div class="stat-label"><?php esc_html_e('On-Time Delivery Rate', 'ananta-cables'); ?></div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-number">12</div>
                    <div class="stat-label"><?php esc_html_e('Hour Quote Response', 'ananta-cables'); ?></div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-number">150+</div>
                    <div class="stat-label"><?php esc_html_e('Skilled Employees', 'ananta-cables'); ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Leadership Team -->
    <section class="section-padding" style="background: #f8f9fa;">
        <div class="container">
            <div class="text-center mb-4">
                <h2><?php esc_html_e('Leadership Team', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Meet the experienced leaders driving innovation and excellence at Ananta Cable Solutions.', 'ananta-cables'); ?></p>
            </div>
            
            <div class="leadership-grid">
                
                <div class="leader-card">
                    <div class="leader-photo">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4><?php esc_html_e('Michael Chen', 'ananta-cables'); ?></h4>
                    <p class="leader-title"><?php esc_html_e('Chief Executive Officer', 'ananta-cables'); ?></p>
                    <p class="leader-bio"><?php esc_html_e('20+ years in cable manufacturing and engineering. Former VP of Engineering at leading aerospace cable manufacturer. MS Electrical Engineering from MIT.', 'ananta-cables'); ?></p>
                </div>
                
                <div class="leader-card">
                    <div class="leader-photo">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4><?php esc_html_e('Sarah Rodriguez', 'ananta-cables'); ?></h4>
                    <p class="leader-title"><?php esc_html_e('Chief Technology Officer', 'ananta-cables'); ?></p>
                    <p class="leader-bio"><?php esc_html_e('15+ years in product development and innovation. Expert in advanced materials and manufacturing processes. PhD Materials Science from Stanford.', 'ananta-cables'); ?></p>
                </div>
                
                <div class="leader-card">
                    <div class="leader-photo">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4><?php esc_html_e('James Wilson', 'ananta-cables'); ?></h4>
                    <p class="leader-title"><?php esc_html_e('Vice President of Operations', 'ananta-cables'); ?></p>
                    <p class="leader-bio"><?php esc_html_e('25+ years in manufacturing operations and lean processes. Led successful ISO and AS9100 certifications. BS Industrial Engineering.', 'ananta-cables'); ?></p>
                </div>
                
                <div class="leader-card">
                    <div class="leader-photo">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4><?php esc_html_e('Jennifer Park', 'ananta-cables'); ?></h4>
                    <p class="leader-title"><?php esc_html_e('Vice President of Sales', 'ananta-cables'); ?></p>
                    <p class="leader-bio"><?php esc_html_e('18+ years in technical sales and customer relationships. Deep expertise in medical device and aerospace markets. MBA from Wharton.', 'ananta-cables'); ?></p>
                </div>
                
                <div class="leader-card">
                    <div class="leader-photo">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4><?php esc_html_e('David Kumar', 'ananta-cables'); ?></h4>
                    <p class="leader-title"><?php esc_html_e('Director of Quality Assurance', 'ananta-cables'); ?></p>
                    <p class="leader-bio"><?php esc_html_e('12+ years in quality management and compliance. ASQ certified quality engineer. Expert in medical device and military standards.', 'ananta-cables'); ?></p>
                </div>
                
                <div class="leader-card">
                    <div class="leader-photo">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4><?php esc_html_e('Lisa Thompson', 'ananta-cables'); ?></h4>
                    <p class="leader-title"><?php esc_html_e('Director of Engineering', 'ananta-cables'); ?></p>
                    <p class="leader-bio"><?php esc_html_e('14+ years in cable design and application engineering. Specialist in high-speed data and power applications. MS Electrical Engineering.', 'ananta-cables'); ?></p>
                </div>
                
            </div>
        </div>
    </section>

    <!-- Certifications & Awards -->
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-4">
                <h2><?php esc_html_e('Certifications & Recognition', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Our commitment to quality and excellence is recognized through industry certifications and awards.', 'ananta-cables'); ?></p>
            </div>
            
            <div class="certifications-grid">
                
                <div class="cert-card">
                    <div class="cert-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h4><?php esc_html_e('ISO 9001:2015', 'ananta-cables'); ?></h4>
                    <p><?php esc_html_e('Quality Management System certification ensuring consistent quality and continuous improvement in all our processes.', 'ananta-cables'); ?></p>
                </div>
                
                <div class="cert-card">
                    <div class="cert-icon">
                        <i class="fas fa-plane"></i>
                    </div>
                    <h4><?php esc_html_e('AS9100D', 'ananta-cables'); ?></h4>
                    <p><?php esc_html_e('Aerospace quality management certification for manufacturing of aerospace and defense cable assemblies.', 'ananta-cables'); ?></p>
                </div>
                
                <div class="cert-card">
                    <div class="cert-icon">
                        <i class="fas fa-microchip"></i>
                    </div>
                    <h4><?php esc_html_e('IPC/WHMA-A-620', 'ananta-cables'); ?></h4>
                    <p><?php esc_html_e('Cable and wire harness assembly certification ensuring highest standards in electromechanical assembly.', 'ananta-cables'); ?></p>
                </div>
                
                <div class="cert-card">
                    <div class="cert-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h4><?php esc_html_e('RoHS & REACH', 'ananta-cables'); ?></h4>
                    <p><?php esc_html_e('Environmental compliance certifications for restriction of hazardous substances and chemical safety.', 'ananta-cables'); ?></p>
                </div>
                
                <div class="cert-card">
                    <div class="cert-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4><?php esc_html_e('Supplier Excellence Award', 'ananta-cables'); ?></h4>
                    <p><?php esc_html_e('Recognized by leading aerospace manufacturer for outstanding quality, delivery performance, and technical support.', 'ananta-cables'); ?></p>
                </div>
                
                <div class="cert-card">
                    <div class="cert-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h4><?php esc_html_e('Industry Innovation Award', 'ananta-cables'); ?></h4>
                    <p><?php esc_html_e('Honored for breakthrough developments in high-temperature cable solutions for extreme environment applications.', 'ananta-cables'); ?></p>
                </div>
                
            </div>
        </div>
    </section>

    <!-- Facilities & Capabilities -->
    <section class="section-padding" style="background: #f8f9fa;">
        <div class="container">
            <div class="row">
                <div class="col-half">
                    <h2><?php esc_html_e('Our Facilities', 'ananta-cables'); ?></h2>
                    <p><?php esc_html_e('Our 75,000 square foot state-of-the-art manufacturing facility is equipped with the latest technology and automated systems to ensure consistent quality and efficient production.', 'ananta-cables'); ?></p>
                    
                    <h4><?php esc_html_e('Key Facility Features:', 'ananta-cables'); ?></h4>
                    <ul class="facility-features">
                        <li><i class="fas fa-check"></i><?php esc_html_e('Class 10,000 clean room for medical device assembly', 'ananta-cables'); ?></li>
                        <li><i class="fas fa-check"></i><?php esc_html_e('Automated wire processing and termination equipment', 'ananta-cables'); ?></li>
                        <li><i class="fas fa-check"></i><?php esc_html_e('Custom overmolding and injection molding capabilities', 'ananta-cables'); ?></li>
                        <li><i class="fas fa-check"></i><?php esc_html_e('Comprehensive testing laboratory with environmental chambers', 'ananta-cables'); ?></li>
                        <li><i class="fas fa-check"></i><?php esc_html_e('Secure areas for defense and aerospace projects', 'ananta-cables'); ?></li>
                        <li><i class="fas fa-check"></i><?php esc_html_e('Climate-controlled warehouse and inventory management', 'ananta-cables'); ?></li>
                    </ul>
                </div>
                <div class="col-half">
                    <div class="image-placeholder">
                        <i class="fas fa-industry"></i>
                        <p><?php esc_html_e('State-of-the-Art Manufacturing Floor', 'ananta-cables'); ?></p>
                    </div>
                    
                    <div class="facility-stats">
                        <div class="facility-stat">
                            <span class="stat-number">75,000</span>
                            <span class="stat-label"><?php esc_html_e('Sq Ft Facility', 'ananta-cables'); ?></span>
                        </div>
                        <div class="facility-stat">
                            <span class="stat-number">24/7</span>
                            <span class="stat-label"><?php esc_html_e('Production Capability', 'ananta-cables'); ?></span>
                        </div>
                        <div class="facility-stat">
                            <span class="stat-number">50+</span>
                            <span class="stat-label"><?php esc_html_e('Production Lines', 'ananta-cables'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Corporate Responsibility -->
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-4">
                <h2><?php esc_html_e('Corporate Responsibility', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('We are committed to sustainable practices, community involvement, and ethical business operations.', 'ananta-cables'); ?></p>
            </div>
            
            <div class="row">
                <div class="col-third">
                    <div class="responsibility-card">
                        <div class="responsibility-icon">
                            <i class="fas fa-recycle"></i>
                        </div>
                        <h4><?php esc_html_e('Environmental Sustainability', 'ananta-cables'); ?></h4>
                        <p><?php esc_html_e('We minimize our environmental impact through waste reduction programs, energy-efficient equipment, and responsible material sourcing. Our facility recycles 95% of manufacturing waste.', 'ananta-cables'); ?></p>
                    </div>
                </div>
                
                <div class="col-third">
                    <div class="responsibility-card">
                        <div class="responsibility-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4><?php esc_html_e('Community Engagement', 'ananta-cables'); ?></h4>
                        <p><?php esc_html_e('We actively support local educational institutions, STEM programs, and community organizations. Our employees volunteer over 1,000 hours annually in local initiatives.', 'ananta-cables'); ?></p>
                    </div>
                </div>
                
                <div class="col-third">
                    <div class="responsibility-card">
                        <div class="responsibility-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4><?php esc_html_e('Ethical Business Practices', 'ananta-cables'); ?></h4>
                        <p><?php esc_html_e('We maintain the highest ethical standards in all business operations, ensuring fair labor practices, supplier diversity, and transparent customer relationships.', 'ananta-cables'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="contact-section">
        <div class="container">
            <div class="text-center">
                <h2><?php esc_html_e('Partner with Ananta Cable Solutions', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Experience the difference that comes from working with a true partner committed to your success. Contact us today to discuss your cable assembly needs.', 'ananta-cables'); ?></p>
                
                <div class="hero-buttons mt-3">
                    <?php
                    $capabilities_page = get_page_by_path('capabilities');
                    $configure_page = get_page_by_path('configure-cable');
                    ?>
                    <a href="<?php echo esc_url($capabilities_page ? get_permalink($capabilities_page->ID) . '#contact' : home_url('/capabilities/#contact')); ?>" class="btn btn-primary">
                        <?php esc_html_e('Get Started Today', 'ananta-cables'); ?>
                    </a>
                    <a href="<?php echo esc_url($configure_page ? get_permalink($configure_page->ID) : home_url('/configure-cable/')); ?>" class="btn btn-secondary">
                        <?php esc_html_e('Configure Your Cable', 'ananta-cables'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<style>
.value-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    text-align: center;
    height: 100%;
}

.value-icon {
    background: linear-gradient(135deg, #0066cc, #004499);
    color: white;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin: 0 auto 1.5rem;
}

.values-list {
    list-style: none;
    padding: 0;
    text-align: left;
}

.values-list li {
    padding: 0.5rem 0;
    position: relative;
    padding-left: 1.5rem;
}

.values-list li:before {
    content: '•';
    color: #0066cc;
    position: absolute;
    left: 0;
    font-weight: bold;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.stat-item {
    text-align: center;
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.stat-number {
    display: block;
    font-size: 3rem;
    font-weight: 700;
    color: #0066cc;
    line-height: 1;
}

.stat-label {
    display: block;
    margin-top: 0.5rem;
    color: #666;
    font-weight: 600;
}

.leadership-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.leader-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    text-align: center;
}

.leader-photo {
    width: 120px;
    height: 120px;
    background: linear-gradient(135deg, #0066cc, #004499);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    margin: 0 auto 1.5rem;
}

.leader-title {
    color: #0066cc;
    font-weight: 600;
    margin-bottom: 1rem;
}

.leader-bio {
    color: #666;
    font-size: 0.9rem;
}

.certifications-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.cert-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    text-align: center;
}

.cert-icon {
    background: linear-gradient(135deg, #ff6b35, #e55a2b);
    color: white;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin: 0 auto 1.5rem;
}

.facility-features {
    list-style: none;
    padding: 0;
}

.facility-features li {
    padding: 0.5rem 0;
    display: flex;
    align-items: center;
}

.facility-features li i {
    color: #0066cc;
    margin-right: 0.75rem;
    width: 16px;
}

.facility-stats {
    display: flex;
    justify-content: space-between;
    margin-top: 2rem;
}

.facility-stat {
    text-align: center;
}

.facility-stat .stat-number {
    display: block;
    font-size: 2rem;
    font-weight: 700;
    color: #0066cc;
}

.facility-stat .stat-label {
    font-size: 0.9rem;
    color: #666;
}

.responsibility-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    text-align: center;
    height: 100%;
}

.responsibility-icon {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin: 0 auto 1.5rem;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
    }
    
    .leadership-grid,
    .certifications-grid {
        grid-template-columns: 1fr;
    }
    
    .facility-stats {
        flex-direction: column;
        gap: 1rem;
    }
}
</style>

<?php get_footer(); ?>