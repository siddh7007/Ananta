<?php
/**
 * Template for Industries Page
 * 
 * Template Name: Industries Page
 */

get_header();
?>

<main id="primary" class="site-main industries-page">

    <!-- Page Header -->
    <section class="page-header-section">
        <div class="container">
            <div class="page-header-content">
                <h1 class="page-title"><?php esc_html_e('Industries We Serve', 'ananta-cables'); ?></h1>
                <p class="page-subtitle"><?php esc_html_e('Specialized cable solutions for mission-critical applications across diverse industries. Our deep understanding of industry-specific requirements enables us to deliver cables that exceed performance expectations.', 'ananta-cables'); ?></p>
            </div>
        </div>
    </section>

    <!-- Industries Overview -->
    <section class="section-padding">
        <div class="container">
            <div class="industries-detailed">
                
                <!-- Medical Devices -->
                <div class="industry-detail">
                    <div class="row">
                        <div class="col-half">
                            <div class="industry-content">
                                <div class="industry-header">
                                    <div class="industry-icon">
                                        <i class="fas fa-heartbeat"></i>
                                    </div>
                                    <h2><?php esc_html_e('Medical Devices', 'ananta-cables'); ?></h2>
                                </div>
                                <p><?php esc_html_e('Biocompatible cable solutions for diagnostic equipment, patient monitoring systems, and surgical instruments requiring the highest levels of reliability and safety. Our medical-grade cables meet stringent FDA requirements and international safety standards.', 'ananta-cables'); ?></p>
                                
                                <h4><?php esc_html_e('Key Applications:', 'ananta-cables'); ?></h4>
                                <ul class="industry-applications">
                                    <li><?php esc_html_e('Patient monitoring systems and ECG equipment', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Surgical robotics and minimally invasive devices', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Diagnostic imaging (MRI, CT, ultrasound)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Implantable device interconnects', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Laboratory and diagnostic equipment', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Defibrillators and life support systems', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-half">
                            <div class="industry-specs">
                                <h4><?php esc_html_e('Medical Standards & Compliance:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('FDA-compliant materials and processes', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Biocompatibility testing per ISO 10993', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Sterilization compatibility (EtO, Gamma, Steam)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('IEC 60601 electrical safety standards', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('USP Class VI materials available', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('RoHS and REACH compliant', 'ananta-cables'); ?></li>
                                </ul>
                                
                                <h4><?php esc_html_e('Special Features:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('Ultra-flexible for patient comfort', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Radiopaque materials for imaging visibility', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Latex-free construction', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Low-noise cables for sensitive measurements', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Aerospace -->
                <div class="industry-detail">
                    <div class="row">
                        <div class="col-half">
                            <div class="industry-content">
                                <div class="industry-header">
                                    <div class="industry-icon">
                                        <i class="fas fa-plane"></i>
                                    </div>
                                    <h2><?php esc_html_e('Aerospace', 'ananta-cables'); ?></h2>
                                </div>
                                <p><?php esc_html_e('Lightweight, high-performance cables for avionics, satellite systems, and aircraft applications where weight, reliability, and performance are critical. Our aerospace cables operate in extreme conditions while maintaining signal integrity and mechanical durability.', 'ananta-cables'); ?></p>
                                
                                <h4><?php esc_html_e('Key Applications:', 'ananta-cables'); ?></h4>
                                <ul class="industry-applications">
                                    <li><?php esc_html_e('Avionics systems and flight displays', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Satellite communications and GPS systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Flight control and navigation systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Engine monitoring and control', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Landing gear and hydraulic systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('In-flight entertainment systems', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-half">
                            <div class="industry-specs">
                                <h4><?php esc_html_e('Aerospace Requirements:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('AS9100 certified manufacturing processes', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('RTCA DO-160 environmental testing', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('MIL-DTL specifications compliance', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Lightweight materials (PTFE, FEP insulation)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('High-altitude and pressure cycling tested', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Fire-resistant materials (FAR 25.1359)', 'ananta-cables'); ?></li>
                                </ul>
                                
                                <h4><?php esc_html_e('Performance Characteristics:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('Operating range: -65°C to +200°C', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Excellent signal integrity at high frequencies', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Radiation resistance for space applications', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Outgassing tested per ASTM E595', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Military & Defense -->
                <div class="industry-detail">
                    <div class="row">
                        <div class="col-half">
                            <div class="industry-content">
                                <div class="industry-header">
                                    <div class="industry-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <h2><?php esc_html_e('Military & Defense', 'ananta-cables'); ?></h2>
                                </div>
                                <p><?php esc_html_e('Ruggedized solutions for tactical communications, radar systems, and defense electronics designed to operate in the harshest environments. Our military-grade cables meet strict MIL-SPEC requirements and provide reliable performance in combat conditions.', 'ananta-cables'); ?></p>
                                
                                <h4><?php esc_html_e('Key Applications:', 'ananta-cables'); ?></h4>
                                <ul class="industry-applications">
                                    <li><?php esc_html_e('Tactical communication systems and radios', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Radar and sonar equipment', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Vehicle electronics and power systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Field-deployable command and control systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Night vision and surveillance equipment', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Unmanned vehicle systems (UAV, UGV)', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-half">
                            <div class="industry-specs">
                                <h4><?php esc_html_e('Military Standards:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('MIL-DTL-17, MIL-DTL-24643 specifications', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Ruggedized circular and rectangular connectors', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Environmental sealing (IP67/IP68)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('EMI/RFI shielding effectiveness', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Shock and vibration resistance', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('ITAR compliance when required', 'ananta-cables'); ?></li>
                                </ul>
                                
                                <h4><?php esc_html_e('Rugged Features:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('Armored cable constructions available', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Crush and cut resistance', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Chemical and fuel resistance', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Rapid deployment and field repair', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Industrial Automation -->
                <div class="industry-detail">
                    <div class="row">
                        <div class="col-half">
                            <div class="industry-content">
                                <div class="industry-header">
                                    <div class="industry-icon">
                                        <i class="fas fa-cogs"></i>
                                    </div>
                                    <h2><?php esc_html_e('Industrial Automation', 'ananta-cables'); ?></h2>
                                </div>
                                <p><?php esc_html_e('Robust cable assemblies for factory automation, robotics, and process control systems that demand reliability in industrial environments. Our industrial cables withstand continuous flexing, extreme temperatures, and exposure to oils and chemicals.', 'ananta-cables'); ?></p>
                                
                                <h4><?php esc_html_e('Key Applications:', 'ananta-cables'); ?></h4>
                                <ul class="industry-applications">
                                    <li><?php esc_html_e('Factory automation and PLC systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Industrial robotics and servo drives', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Process control and monitoring equipment', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Machine vision and inspection systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Conveyor and material handling systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Safety and emergency stop systems', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-half">
                            <div class="industry-specs">
                                <h4><?php esc_html_e('Industrial Requirements:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('UL industrial ratings (PLTC, TRAY, TC-ER)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Oil and chemical resistance (Sunlight, LSZH)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('High flex life cycles (>20 million flexes)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Temperature range: -40°C to +105°C', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('CE marking and European standards', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Halogen-free materials available', 'ananta-cables'); ?></li>
                                </ul>
                                
                                <h4><?php esc_html_e('Industrial Features:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('Continuous flex and torsional designs', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Ethernet and fieldbus protocols', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Power and data hybrid cables', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Quick disconnect and M12 connectors', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Center & AI -->
                <div class="industry-detail">
                    <div class="row">
                        <div class="col-half">
                            <div class="industry-content">
                                <div class="industry-header">
                                    <div class="industry-icon">
                                        <i class="fas fa-server"></i>
                                    </div>
                                    <h2><?php esc_html_e('Data Center & AI', 'ananta-cables'); ?></h2>
                                </div>
                                <p><?php esc_html_e('High-speed data cables and power distribution solutions for modern computing infrastructure, cloud services, and artificial intelligence applications. Our data center cables support the highest bandwidth requirements while maintaining signal integrity and efficient thermal management.', 'ananta-cables'); ?></p>
                                
                                <h4><?php esc_html_e('Key Applications:', 'ananta-cables'); ?></h4>
                                <ul class="industry-applications">
                                    <li><?php esc_html_e('High-speed server interconnects (400G, 800G)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('GPU cluster and AI training system connections', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Power distribution units (PDU) and power cables', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Cooling system connections and sensors', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Storage area networks (SAN) and NAS systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Fiber optic backbone infrastructure', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-half">
                            <div class="industry-specs">
                                <h4><?php esc_html_e('Data Center Standards:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('High-speed signal integrity (56+ Gbps PAM4)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Low-smoke, zero-halogen (LSZH) materials', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('High current capacity (up to 400A+)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Compact, space-efficient designs', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Plenum and riser ratings (CMP, CMR)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('TIA/EIA and IEEE standards compliance', 'ananta-cables'); ?></li>
                                </ul>
                                
                                <h4><?php esc_html_e('Performance Features:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('Ultra-low latency designs', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Enhanced thermal management', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Bend radius optimization for density', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Hot-swappable and blind-mate options', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Energy & Power -->
                <div class="industry-detail">
                    <div class="row">
                        <div class="col-half">
                            <div class="industry-content">
                                <div class="industry-header">
                                    <div class="industry-icon">
                                        <i class="fas fa-bolt"></i>
                                    </div>
                                    <h2><?php esc_html_e('Energy & Power', 'ananta-cables'); ?></h2>
                                </div>
                                <p><?php esc_html_e('Specialized cables for renewable energy systems, power generation, and electrical infrastructure. Our energy cables are designed for high-voltage applications, outdoor installations, and long-term reliability in demanding power environments.', 'ananta-cables'); ?></p>
                                
                                <h4><?php esc_html_e('Key Applications:', 'ananta-cables'); ?></h4>
                                <ul class="industry-applications">
                                    <li><?php esc_html_e('Solar panel interconnects and DC power cables', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Wind turbine control and power systems', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Energy storage system connections', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Grid-tie inverters and power electronics', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Electric vehicle charging infrastructure', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Power plant instrumentation and control', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-half">
                            <div class="industry-specs">
                                <h4><?php esc_html_e('Energy Standards:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('UL 4703 (PV wire) and USE-2 ratings', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('IEC 62930 and EN 50618 compliance', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('High voltage ratings (up to 35kV)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('UV and weather resistance (25+ year life)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Flame retardant and fire-resistant options', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Direct burial and underwater rated', 'ananta-cables'); ?></li>
                                </ul>
                                
                                <h4><?php esc_html_e('Power Features:', 'ananta-cables'); ?></h4>
                                <ul>
                                    <li><?php esc_html_e('High ampacity designs (1000A+)', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Low loss and high efficiency', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Arc fault and ground fault protection', 'ananta-cables'); ?></li>
                                    <li><?php esc_html_e('Rodent and termite resistance', 'ananta-cables'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Cross-Industry Capabilities -->
    <section class="section-padding" style="background: #f8f9fa;">
        <div class="container">
            <div class="text-center mb-4">
                <h2><?php esc_html_e('Cross-Industry Capabilities', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Regardless of your industry, we provide comprehensive solutions that meet your specific requirements.', 'ananta-cables'); ?></p>
            </div>
            
            <div class="row">
                <div class="col-quarter">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h4><?php esc_html_e('Quality Certifications', 'ananta-cables'); ?></h4>
                        <p><?php esc_html_e('ISO 9001:2015, AS9100, IPC/WHMA certified processes ensure consistent quality across all industries.', 'ananta-cables'); ?></p>
                    </div>
                </div>
                
                <div class="col-quarter">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-flask"></i>
                        </div>
                        <h4><?php esc_html_e('Materials Expertise', 'ananta-cables'); ?></h4>
                        <p><?php esc_html_e('Extensive knowledge of specialty materials including PTFE, silicone, TPU, and exotic alloys for unique applications.', 'ananta-cables'); ?></p>
                    </div>
                </div>
                
                <div class="col-quarter">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <h4><?php esc_html_e('Testing & Validation', 'ananta-cables'); ?></h4>
                        <p><?php esc_html_e('Comprehensive testing capabilities including environmental, electrical, and mechanical validation per industry standards.', 'ananta-cables'); ?></p>
                    </div>
                </div>
                
                <div class="col-quarter">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <h4><?php esc_html_e('Supply Chain Excellence', 'ananta-cables'); ?></h4>
                        <p><?php esc_html_e('Global sourcing capabilities and inventory management ensure on-time delivery for all industry requirements.', 'ananta-cables'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="contact-section">
        <div class="container">
            <div class="text-center">
                <h2><?php esc_html_e('Ready to Discuss Your Industry Requirements?', 'ananta-cables'); ?></h2>
                <p><?php esc_html_e('Contact our industry specialists to learn how our custom cable solutions can meet your specific application needs.', 'ananta-cables'); ?></p>
                
                <div class="hero-buttons mt-3">
                    <?php
                    $capabilities_page = get_page_by_path('capabilities');
                    $configure_page = get_page_by_path('configure-cable');
                    ?>
                    <a href="<?php echo esc_url($capabilities_page ? get_permalink($capabilities_page->ID) . '#contact' : home_url('/capabilities/#contact')); ?>" class="btn btn-primary">
                        <?php esc_html_e('Get Industry-Specific Quote', 'ananta-cables'); ?>
                    </a>
                    <a href="<?php echo esc_url($configure_page ? get_permalink($configure_page->ID) : home_url('/configure-cable/')); ?>" class="btn btn-secondary">
                        <?php esc_html_e('Configure Your Cable', 'ananta-cables'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>