<?php
/**
 * Template for Capabilities Page
 * 
 * Template Name: Capabilities Page
 */

get_header();
?>

<main id="primary" class="site-main capabilities-page">

    <!-- Page Header -->
    <section class="page-header-section">
        <div class="container">
            <div class="page-header-content">
                <h1 class="page-title"><?php esc_html_e('Our Capabilities', 'ananta-cables'); ?></h1>
                <p class="page-subtitle"><?php esc_html_e('Comprehensive cable manufacturing and electromechanical assembly solutions designed to meet the most demanding requirements across multiple industries.', 'ananta-cables'); ?></p>
            </div>
        </div>
    </section>

    <!-- Design Center Section -->
    <section id="design-center" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-half">
                    <h2><?php esc_html_e('Custom Cable Design Center', 'ananta-cables'); ?></h2>
                    <p><?php esc_html_e('Our experienced engineering team works closely with you to develop custom cable solutions that meet your exact specifications. From concept through production, we optimize every aspect of your cable design for performance, reliability, and cost-effectiveness.', 'ananta-cables'); ?></p>
                    
                    <div class="capability-features">
                        <h4><?php esc_html_e('Design Capabilities:', 'ananta-cables'); ?></h4>
                        <ul>
                            <li><i class="fas fa-check-circle"></i><?php esc_html_e('Multi-conductor assemblies up to 500+ conductors', 'ananta-cables'); ?></li>
                            <li><i class="fas fa-check-circle"></i><?php esc_html_e('High-frequency and RF cable solutions', 'ananta-cables'); ?></li>
                            <li><i class="fas fa-check-circle"></i><?php esc_html_e('Fiber optic and hybrid cable assemblies', 'ananta-cables'); ?></li>
                            <li><i class="fas fa-check-circle"></i><?php esc_html_e('Environmental protection (IP67/68 ratings)', 'ananta-cables'); ?></li>
                            <li><i class="fas fa-check-circle"></i><?php esc_html_e('Temperature ranges from -65°C to +200°C', 'ananta-cables'); ?></li>
                        </ul>
                    </div>
                    
                    <div class="design-standards">
                        <h4><?php esc_html_e('Standards Compliance:', 'ananta-cables'); ?></h4>
                        <div class="standards-grid">
                            <span class="standard-badge">MIL-SPEC</span>
                            <span class="standard-badge">IPC/WHMA</span>
                            <span class="standard-badge">UL Listed</span>
                            <span class="standard-badge">RoHS</span>
                            <span class="standard-badge">REACH</span>
                            <span class="standard-badge">FDA</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-half">
                    <div class="capability-image">
                        <div class="image-placeholder">
                            <i class="fas fa-drafting-compass"></i>
                            <p><?php esc_html_e('Custom Cable Design Process', 'ananta-cables'); ?></p>
                        </div>
                    </div>
                    
                    <div class="design-process">
                        <h4><?php esc_html_e('Our Design Process:', 'ananta-cables'); ?></h4>
                        <div class="process-steps">
                            <div class="process-step">
                                <div class="step-number">1</div>
                                <div class="step-content">
                                    <h5><?php esc_html_e('Requirements Analysis', 'ananta-cables'); ?></h5>
                                    <p><?php esc_html_e('Detailed review of your application requirements and constraints', 'ananta-cables'); ?></p>
                                </div>
                            </div>
                            <div class="process-step">
                                <div class="step-number">2</div>
                                <div class="step-content">
                                    <h5><?php esc_html_e('Design & Simulation', 'ananta-cables'); ?></h5>
                                    <p><?php esc_html_e('3D modeling and electrical simulation to optimize performance', 'ananta-cables'); ?></p>
                                </div>
                            </div>
                            <div class="process-step">
                                <div class="step-number">3</div>
                                <div class="step-content">
                                    <h5><?php esc_html_e('Prototype Development', 'ananta-cables'); ?></h5>
                                    <p><?php esc_html_e('Rapid prototyping for validation and testing', 'ananta-cables'); ?></p>
                                </div>
                            </div>
                            <div class="process-step">
                                <div class="step-number">4</div>
                                <div class="step-content">
                                    <h5><?php esc_html_e('Production Launch', 'ananta-cables'); ?></h5>
                                    <p><?php esc_html_e('Scalable manufacturing with quality control systems', 'ananta-cables'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Capabilities Section -->
    <section id="capabilities" class="section-padding" style="background: #f8f9fa;">
        <div class="container">
            <div class="text-center mb-4">
                <h2><?php esc_html_e('Manufacturing Capabilities', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('State-of-the-art manufacturing facilities equipped with advanced machinery and quality control systems.', 'ananta-cables'); ?></p>
            </div>
            
            <div class="capabilities-grid">
                
                <div class="capability-card">
                    <div class="capability-icon">
                        <i class="fas fa-microchip"></i>
                    </div>
                    <h3><?php esc_html_e('Electromechanical Assembly', 'ananta-cables'); ?></h3>
                    <p><?php esc_html_e('Precision assembly and termination services with automated testing and quality verification.', 'ananta-cables'); ?></p>
                    <ul class="capability-features">
                        <li><?php esc_html_e('Automated wire processing and termination', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('High-pin-count connector assembly', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Continuity and hi-pot testing', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Custom test fixtures and protocols', 'ananta-cables'); ?></li>
                    </ul>
                </div>

                <div class="capability-card">
                    <div class="capability-icon">
                        <i class="fas fa-cube"></i>
                    </div>
                    <h3><?php esc_html_e('Box Build Integration', 'ananta-cables'); ?></h3>
                    <p><?php esc_html_e('Complete system assembly combining cables, electronics, and mechanical components.', 'ananta-cables'); ?></p>
                    <ul class="capability-features">
                        <li><?php esc_html_e('System-level integration and testing', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('PCB assembly and integration', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Custom enclosure fabrication', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Functional system validation', 'ananta-cables'); ?></li>
                    </ul>
                </div>

                <div class="capability-card">
                    <div class="capability-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3><?php esc_html_e('Overmolding & Strain Relief', 'ananta-cables'); ?></h3>
                    <p><?php esc_html_e('Enhanced protection through custom overmolding solutions for harsh environments.', 'ananta-cables'); ?></p>
                    <ul class="capability-features">
                        <li><?php esc_html_e('Multi-material overmolding', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('IP-rated environmental sealing', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Custom color and texture options', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Mechanical strain relief design', 'ananta-cables'); ?></li>
                    </ul>
                </div>

                <div class="capability-card">
                    <div class="capability-icon">
                        <i class="fas fa-cut"></i>
                    </div>
                    <h3><?php esc_html_e('Secondary Fabrication', 'ananta-cables'); ?></h3>
                    <p><?php esc_html_e('Value-added services including marking, labeling, and custom packaging solutions.', 'ananta-cables'); ?></p>
                    <ul class="capability-features">
                        <li><?php esc_html_e('Laser marking and engraving', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Custom labeling solutions', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Specialized packaging design', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Inventory management services', 'ananta-cables'); ?></li>
                    </ul>
                </div>

                <div class="capability-card">
                    <div class="capability-icon">
                        <i class="fas fa-microscope"></i>
                    </div>
                    <h3><?php esc_html_e('Quality Testing & Validation', 'ananta-cables'); ?></h3>
                    <p><?php esc_html_e('Comprehensive testing protocols ensuring product reliability and performance.', 'ananta-cables'); ?></p>
                    <ul class="capability-features">
                        <li><?php esc_html_e('Electrical performance testing', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Environmental stress testing', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Signal integrity analysis', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Statistical process control', 'ananta-cables'); ?></li>
                    </ul>
                </div>

                <div class="capability-card">
                    <div class="capability-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3><?php esc_html_e('Supply Chain Management', 'ananta-cables'); ?></h3>
                    <p><?php esc_html_e('Comprehensive supply chain solutions from sourcing to final delivery.', 'ananta-cables'); ?></p>
                    <ul class="capability-features">
                        <li><?php esc_html_e('Global component sourcing', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Inventory optimization', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Just-in-time delivery', 'ananta-cables'); ?></li>
                        <li><?php esc_html_e('Supply chain risk management', 'ananta-cables'); ?></li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <!-- Industries Section -->
    <section id="industries" class="section-padding">
        <div class="container">
            <div class="text-center mb-4">
                <h2><?php esc_html_e('Industries We Serve', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Specialized solutions for mission-critical applications across diverse industries.', 'ananta-cables'); ?></p>
            </div>
            
            <div class="industries-detailed">
                
                <div class="industry-detail">
                    <div class="row">
                        <div class="col-half">
                            <div class="industry-content">
                                <div class="industry-header">
                                    <div class="industry-icon">
                                        <i class="fas fa-heartbeat"></i>
                                    </div>
                                    <h3><?php esc_html_e('Medical Devices', 'ananta-cables'); ?></h3>
                                </div>
                                <p><?php esc_html_e('Biocompatible cable solutions for diagnostic equipment, patient monitoring systems, and surgical instruments requiring the highest levels of reliability and safety.', 'ananta-cables'); ?></p>
                                <ul class="industry-applications">
                                    <li><?php esc_html_e('Patient monitoring systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Surgical robotics', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Diagnostic imaging equipment', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Implantable device interconnects', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-half">
                            <div class="industry-specs">
                                <h4><?php esc_html_e('Medical Specifications:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('FDA-compliant materials', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Biocompatibility testing (ISO 10993)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Sterilization compatibility', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('IEC 60601 safety standards', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="industry-detail">
                    <div class="row">
                        <div class="col-half">
                            <div class="industry-content">
                                <div class="industry-header">
                                    <div class="industry-icon">
                                        <i class="fas fa-plane"></i>
                                    </div>
                                    <h3><?php esc_html_e('Aerospace', 'ananta-cables'); ?></h3>
                                </div>
                                <p><?php esc_html_e('Lightweight, high-performance cables for avionics, satellite systems, and aircraft applications where weight, reliability, and performance are critical.', 'ananta-cables'); ?></p>
                                <ul class="industry-applications">
                                    <li><?php esc_html_e('Avionics systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Satellite communications', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Flight control systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Engine monitoring', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-half">
                            <div class="industry-specs">
                                <h4><?php esc_html_e('Aerospace Requirements:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('AS9100 certified processes', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('RTCA DO-160 environmental testing', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Lightweight materials', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('High-altitude performance', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="industry-detail">
                    <div class="row">
                        <div class="col-half">
                            <div class="industry-content">
                                <div class="industry-header">
                                    <div class="industry-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <h3><?php esc_html_e('Military & Defense', 'ananta-cables'); ?></h3>
                                </div>
                                <p><?php esc_html_e('Ruggedized solutions for tactical communications, radar systems, and defense electronics designed to operate in the harshest environments.', 'ananta-cables'); ?></p>
                                <ul class="industry-applications">
                                    <li><?php esc_html_e('Tactical communication systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Radar and sonar equipment', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Vehicle electronics', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Field-deployable systems', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-half">
                            <div class="industry-specs">
                                <h4><?php esc_html_e('Military Standards:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('MIL-DTL specifications', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Ruggedized connectors', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Environmental sealing', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('EMI/RFI shielding', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="industry-detail">
                    <div class="row">
                        <div class="col-half">
                            <div class="industry-content">
                                <div class="industry-header">
                                    <div class="industry-icon">
                                        <i class="fas fa-cogs"></i>
                                    </div>
                                    <h3><?php esc_html_e('Industrial Automation', 'ananta-cables'); ?></h3>
                                </div>
                                <p><?php esc_html_e('Robust cable assemblies for factory automation, robotics, and process control systems that demand reliability in industrial environments.', 'ananta-cables'); ?></p>
                                <ul class="industry-applications">
                                    <li><?php esc_html_e('Factory automation systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Industrial robotics', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Process control equipment', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Machine vision systems', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-half">
                            <div class="industry-specs">
                                <h4><?php esc_html_e('Industrial Requirements:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('UL industrial ratings', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Oil and chemical resistance', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('High flex life cycles', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Temperature extremes', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="industry-detail">
                    <div class="row">
                        <div class="col-half">
                            <div class="industry-content">
                                <div class="industry-header">
                                    <div class="industry-icon">
                                        <i class="fas fa-server"></i>
                                    </div>
                                    <h3><?php esc_html_e('Data Center & AI', 'ananta-cables'); ?></h3>
                                </div>
                                <p><?php esc_html_e('High-speed data cables and power distribution solutions for modern computing infrastructure, cloud services, and artificial intelligence applications.', 'ananta-cables'); ?></p>
                                <ul class="industry-applications">
                                    <li><?php esc_html_e('High-speed interconnects', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Power distribution units', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Cooling system connections', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('GPU cluster interconnects', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-half">
                            <div class="industry-specs">
                                <h4><?php esc_html_e('Data Center Standards:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('High-speed signal integrity', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Low-smoke, zero-halogen materials', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('High current capacity', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Compact, space-efficient design', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="text-center mb-4">
                <h2><?php esc_html_e('Get Your Custom Quote', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Ready to discuss your cable assembly requirements? Our engineering team will respond within 12 hours.', 'ananta-cables'); ?></p>
            </div>
            
            <div class="row">
                <div class="col-half">
                    <div class="contact-info-detailed">
                        <h3><?php esc_html_e('Contact Information', 'ananta-cables'); ?></h3>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-details">
                                <h4><?php esc_html_e('Phone', 'ananta-cables'); ?></h4>
                                <p><a href="tel:<?php echo esc_attr(str_replace(array(' ', '(', ')', '-'), '', get_theme_mod('ananta_phone', '+1 (555) 123-4567'))); ?>"><?php echo esc_html(get_theme_mod('ananta_phone', '+1 (555) 123-4567')); ?></a></p>
                                <span><?php esc_html_e('Monday - Friday, 8 AM - 6 PM EST', 'ananta-cables'); ?></span>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <h4><?php esc_html_e('Email', 'ananta-cables'); ?></h4>
                                <p><a href="mailto:<?php echo esc_attr(get_theme_mod('ananta_email', 'info@anantacables.com')); ?>"><?php echo esc_html(get_theme_mod('ananta_email', 'info@anantacables.com')); ?></a></p>
                                <span><?php esc_html_e('12-hour response guarantee', 'ananta-cables'); ?></span>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-details">
                                <h4><?php esc_html_e('Address', 'ananta-cables'); ?></h4>
                                <p><?php echo esc_html(get_theme_mod('ananta_address', '123 Industrial Blvd, Manufacturing City, ST 12345')); ?></p>
                                <span><?php esc_html_e('Facility tours available by appointment', 'ananta-cables'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-half">
                    <div class="contact-form-section">
                        <h3><?php esc_html_e('Request a Quote', 'ananta-cables'); ?></h3>
                        
                        <?php if (isset($_GET['contact_success'])) : ?>
                            <div class="form-message success">
                                <i class="fas fa-check-circle"></i>
                                <?php esc_html_e('Thank you! Your message has been sent successfully. We will respond within 12 hours.', 'ananta-cables'); ?>
                            </div>
                        <?php elseif (isset($_GET['contact_error'])) : ?>
                            <div class="form-message error">
                                <i class="fas fa-exclamation-triangle"></i>
                                <?php esc_html_e('There was an error sending your message. Please try again or contact us directly.', 'ananta-cables'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form class="contact-form" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
                            <input type="hidden" name="action" value="ananta_contact_form">
                            <?php wp_nonce_field('ananta_contact_form', 'ananta_contact_nonce'); ?>
                            
                            <div class="form-group">
                                <label for="contact_name"><?php esc_html_e('Full Name *', 'ananta-cables'); ?></label>
                                <input type="text" id="contact_name" name="contact_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="contact_email"><?php esc_html_e('Email Address *', 'ananta-cables'); ?></label>
                                <input type="email" id="contact_email" name="contact_email" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="contact_company"><?php esc_html_e('Company', 'ananta-cables'); ?></label>
                                <input type="text" id="contact_company" name="contact_company">
                            </div>
                            
                            <div class="form-group">
                                <label for="contact_phone"><?php esc_html_e('Phone Number', 'ananta-cables'); ?></label>
                                <input type="tel" id="contact_phone" name="contact_phone">
                            </div>
                            
                            <div class="form-group">
                                <label for="contact_project"><?php esc_html_e('Project Type', 'ananta-cables'); ?></label>
                                <select id="contact_project" name="contact_project">
                                    <option value=""><?php esc_html_e('Select project type', 'ananta-cables'); ?></option>
                                    <option value="custom-cable"><?php esc_html_e('Custom Cable Design', 'ananta-cables'); ?></option>
                                    <option value="assembly"><?php esc_html_e('Electromechanical Assembly', 'ananta-cables'); ?></option>
                                    <option value="box-build"><?php esc_html_e('Box Build Integration', 'ananta-cables'); ?></option>
                                    <option value="overmolding"><?php esc_html_e('Overmolding & Strain Relief', 'ananta-cables'); ?></option>
                                    <option value="other"><?php esc_html_e('Other / Not Sure', 'ananta-cables'); ?></option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="contact_message"><?php esc_html_e('Project Details *', 'ananta-cables'); ?></label>
                                <textarea id="contact_message" name="contact_message" rows="5" placeholder="<?php esc_attr_e('Please describe your requirements, including quantities, specifications, timeline, and any special requirements...', 'ananta-cables'); ?>" required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-paper-plane"></i>
                                <?php esc_html_e('Send Quote Request', 'ananta-cables'); ?>
                            </button>
                            
                            <p class="form-note"><?php esc_html_e('* Required fields. We respect your privacy and will never share your information.', 'ananta-cables'); ?></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>