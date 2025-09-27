<?php
/**
 * Template for Configure Cable Page
 * 
 * Template Name: Configure Cable Page
 */

get_header();
?>

<main id="primary" class="site-main configure-cable-page">

    <!-- Page Header -->
    <section class="page-header-section">
        <div class="container">
            <div class="page-header-content">
                <h1 class="page-title"><?php esc_html_e('Configure Your Cable', 'ananta-cables'); ?></h1>
                <p class="page-subtitle"><?php esc_html_e('Use our interactive cable configurator to specify your exact requirements. Get detailed pricing and technical specifications for your custom cable assembly project.', 'ananta-cables'); ?></p>
            </div>
        </div>
    </section>

    <!-- Cable Configuration Tool -->
    <section class="configure-section section-padding">
        <div class="container">
            
            <div class="row">
                <div class="col">
                    <div class="configure-intro">
                        <h2><?php esc_html_e('Custom Cable Configuration Tool', 'ananta-cables'); ?></h2>
                        <p><?php esc_html_e('Complete the form below to configure your custom cable assembly. Our engineering team will review your specifications and provide a detailed quote within 12 hours.', 'ananta-cables'); ?></p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    
                    <form class="configure-form cable-configurator" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
                        <input type="hidden" name="action" value="ananta_cable_config">
                        <?php wp_nonce_field('ananta_cable_config', 'ananta_cable_config_nonce'); ?>

                        <!-- Basic Information -->
                        <div class="form-section">
                            <h3><?php esc_html_e('1. Basic Information', 'ananta-cables'); ?></h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="config_name"><?php esc_html_e('Your Name *', 'ananta-cables'); ?></label>
                                    <input type="text" id="config_name" name="config_name" required>
                                </div>
                                <div class="form-group">
                                    <label for="config_email"><?php esc_html_e('Email Address *', 'ananta-cables'); ?></label>
                                    <input type="email" id="config_email" name="config_email" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="config_company"><?php esc_html_e('Company', 'ananta-cables'); ?></label>
                                    <input type="text" id="config_company" name="config_company">
                                </div>
                                <div class="form-group">
                                    <label for="config_phone"><?php esc_html_e('Phone Number', 'ananta-cables'); ?></label>
                                    <input type="tel" id="config_phone" name="config_phone">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="config_project"><?php esc_html_e('Project Name/Description', 'ananta-cables'); ?></label>
                                <input type="text" id="config_project" name="config_project" placeholder="<?php esc_attr_e('Brief description of your project', 'ananta-cables'); ?>">
                            </div>
                        </div>

                        <!-- Cable Specifications -->
                        <div class="form-section">
                            <h3><?php esc_html_e('2. Cable Specifications', 'ananta-cables'); ?></h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="cable_type"><?php esc_html_e('Cable Type *', 'ananta-cables'); ?></label>
                                    <select id="cable_type" name="cable_type" required>
                                        <option value=""><?php esc_html_e('Select cable type', 'ananta-cables'); ?></option>
                                        <option value="multi-conductor"><?php esc_html_e('Multi-Conductor', 'ananta-cables'); ?></option>
                                        <option value="coaxial"><?php esc_html_e('Coaxial', 'ananta-cables'); ?></option>
                                        <option value="twisted-pair"><?php esc_html_e('Twisted Pair', 'ananta-cables'); ?></option>
                                        <option value="fiber-optic"><?php esc_html_e('Fiber Optic', 'ananta-cables'); ?></option>
                                        <option value="power"><?php esc_html_e('Power Cable', 'ananta-cables'); ?></option>
                                        <option value="hybrid"><?php esc_html_e('Hybrid (Multiple Types)', 'ananta-cables'); ?></option>
                                        <option value="custom"><?php esc_html_e('Custom/Other', 'ananta-cables'); ?></option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="conductor_count"><?php esc_html_e('Number of Conductors', 'ananta-cables'); ?></label>
                                    <input type="number" id="conductor_count" name="conductor_count" min="1" max="500" placeholder="<?php esc_attr_e('e.g., 24', 'ananta-cables'); ?>">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="wire_gauge"><?php esc_html_e('Wire Gauge (AWG)', 'ananta-cables'); ?></label>
                                    <select id="wire_gauge" name="wire_gauge">
                                        <option value=""><?php esc_html_e('Select wire gauge', 'ananta-cables'); ?></option>
                                        <option value="30">30 AWG</option>
                                        <option value="28">28 AWG</option>
                                        <option value="26">26 AWG</option>
                                        <option value="24">24 AWG</option>
                                        <option value="22">22 AWG</option>
                                        <option value="20">20 AWG</option>
                                        <option value="18">18 AWG</option>
                                        <option value="16">16 AWG</option>
                                        <option value="14">14 AWG</option>
                                        <option value="12">12 AWG</option>
                                        <option value="10">10 AWG</option>
                                        <option value="mixed"><?php esc_html_e('Mixed Gauges', 'ananta-cables'); ?></option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="cable_length"><?php esc_html_e('Cable Length', 'ananta-cables'); ?></label>
                                    <input type="text" id="cable_length" name="cable_length" placeholder="<?php esc_attr_e('e.g., 6 feet, 2 meters', 'ananta-cables'); ?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="shielding"><?php esc_html_e('Shielding Requirements', 'ananta-cables'); ?></label>
                                <div class="checkbox-group">
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="shield_overall" name="shielding[]" value="overall">
                                        <label for="shield_overall"><?php esc_html_e('Overall Shield', 'ananta-cables'); ?></label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="shield_individual" name="shielding[]" value="individual">
                                        <label for="shield_individual"><?php esc_html_e('Individual Pair Shielding', 'ananta-cables'); ?></label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="shield_drain" name="shielding[]" value="drain">
                                        <label for="shield_drain"><?php esc_html_e('Drain Wire', 'ananta-cables'); ?></label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="shield_none" name="shielding[]" value="none">
                                        <label for="shield_none"><?php esc_html_e('No Shielding', 'ananta-cables'); ?></label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Connector Specifications -->
                        <div class="form-section">
                            <h3><?php esc_html_e('3. Connector Specifications', 'ananta-cables'); ?></h3>
                            
                            <div class="connector-end">
                                <h4><?php esc_html_e('End A (Primary Connector)', 'ananta-cables'); ?></h4>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="connector_a_type"><?php esc_html_e('Connector Type', 'ananta-cables'); ?></label>
                                        <select id="connector_a_type" name="connector_a_type">
                                            <option value=""><?php esc_html_e('Select connector type', 'ananta-cables'); ?></option>
                                            <option value="d-sub"><?php esc_html_e('D-Sub (DB9, DB15, DB25, etc.)', 'ananta-cables'); ?></option>
                                            <option value="circular"><?php esc_html_e('Circular Connector', 'ananta-cables'); ?></option>
                                            <option value="rectangular"><?php esc_html_e('Rectangular Connector', 'ananta-cables'); ?></option>
                                            <option value="rj45"><?php esc_html_e('RJ45 Ethernet', 'ananta-cables'); ?></option>
                                            <option value="usb"><?php esc_html_e('USB (A, B, C, Micro, Mini)', 'ananta-cables'); ?></option>
                                            <option value="hdmi"><?php esc_html_e('HDMI/DisplayPort', 'ananta-cables'); ?></option>
                                            <option value="power"><?php esc_html_e('Power Connector', 'ananta-cables'); ?></option>
                                            <option value="custom"><?php esc_html_e('Custom/Proprietary', 'ananta-cables'); ?></option>
                                            <option value="pigtail"><?php esc_html_e('Pigtail (No Connector)', 'ananta-cables'); ?></option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="connector_a_pins"><?php esc_html_e('Pin Count', 'ananta-cables'); ?></label>
                                        <input type="number" id="connector_a_pins" name="connector_a_pins" min="1" placeholder="<?php esc_attr_e('e.g., 9', 'ananta-cables'); ?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="connector_a_details"><?php esc_html_e('Connector Details/Part Number', 'ananta-cables'); ?></label>
                                    <input type="text" id="connector_a_details" name="connector_a_details" placeholder="<?php esc_attr_e('Manufacturer part number or detailed description', 'ananta-cables'); ?>">
                                </div>
                            </div>

                            <div class="connector-end">
                                <h4><?php esc_html_e('End B (Secondary Connector)', 'ananta-cables'); ?></h4>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="connector_b_type"><?php esc_html_e('Connector Type', 'ananta-cables'); ?></label>
                                        <select id="connector_b_type" name="connector_b_type">
                                            <option value=""><?php esc_html_e('Select connector type', 'ananta-cables'); ?></option>
                                            <option value="same"><?php esc_html_e('Same as End A', 'ananta-cables'); ?></option>
                                            <option value="d-sub"><?php esc_html_e('D-Sub (DB9, DB15, DB25, etc.)', 'ananta-cables'); ?></option>
                                            <option value="circular"><?php esc_html_e('Circular Connector', 'ananta-cables'); ?></option>
                                            <option value="rectangular"><?php esc_html_e('Rectangular Connector', 'ananta-cables'); ?></option>
                                            <option value="rj45"><?php esc_html_e('RJ45 Ethernet', 'ananta-cables'); ?></option>
                                            <option value="usb"><?php esc_html_e('USB (A, B, C, Micro, Mini)', 'ananta-cables'); ?></option>
                                            <option value="hdmi"><?php esc_html_e('HDMI/DisplayPort', 'ananta-cables'); ?></option>
                                            <option value="power"><?php esc_html_e('Power Connector', 'ananta-cables'); ?></option>
                                            <option value="custom"><?php esc_html_e('Custom/Proprietary', 'ananta-cables'); ?></option>
                                            <option value="pigtail"><?php esc_html_e('Pigtail (No Connector)', 'ananta-cables'); ?></option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="connector_b_pins"><?php esc_html_e('Pin Count', 'ananta-cables'); ?></label>
                                        <input type="number" id="connector_b_pins" name="connector_b_pins" min="1" placeholder="<?php esc_attr_e('e.g., 9', 'ananta-cables'); ?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="connector_b_details"><?php esc_html_e('Connector Details/Part Number', 'ananta-cables'); ?></label>
                                    <input type="text" id="connector_b_details" name="connector_b_details" placeholder="<?php esc_attr_e('Manufacturer part number or detailed description', 'ananta-cables'); ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Environmental & Performance Requirements -->
                        <div class="form-section">
                            <h3><?php esc_html_e('4. Environmental & Performance Requirements', 'ananta-cables'); ?></h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="operating_temp"><?php esc_html_e('Operating Temperature Range', 'ananta-cables'); ?></label>
                                    <select id="operating_temp" name="operating_temp">
                                        <option value=""><?php esc_html_e('Select temperature range', 'ananta-cables'); ?></option>
                                        <option value="standard">-20°C to +80°C (Standard)</option>
                                        <option value="extended">-40°C to +105°C (Extended)</option>
                                        <option value="high-temp">-55°C to +125°C (High Temperature)</option>
                                        <option value="extreme">-65°C to +200°C (Extreme)</option>
                                        <option value="custom"><?php esc_html_e('Custom Range', 'ananta-cables'); ?></option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="ip_rating"><?php esc_html_e('IP Rating (Environmental Protection)', 'ananta-cables'); ?></label>
                                    <select id="ip_rating" name="ip_rating">
                                        <option value=""><?php esc_html_e('Select IP rating', 'ananta-cables'); ?></option>
                                        <option value="none"><?php esc_html_e('No Special Rating', 'ananta-cables'); ?></option>
                                        <option value="ip54">IP54 (Dust/Splash Protection)</option>
                                        <option value="ip65">IP65 (Dust Tight/Water Jet Protection)</option>
                                        <option value="ip67">IP67 (Dust Tight/Immersion Protection)</option>
                                        <option value="ip68">IP68 (Dust Tight/Continuous Immersion)</option>
                                        <option value="ip69k">IP69K (High Pressure/High Temperature)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label><?php esc_html_e('Environmental Conditions', 'ananta-cables'); ?></label>
                                <div class="checkbox-group">
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="env_outdoor" name="environment[]" value="outdoor">
                                        <label for="env_outdoor"><?php esc_html_e('Outdoor Use', 'ananta-cables'); ?></label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="env_chemical" name="environment[]" value="chemical">
                                        <label for="env_chemical"><?php esc_html_e('Chemical Exposure', 'ananta-cables'); ?></label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="env_flex" name="environment[]" value="flex">
                                        <label for="env_flex"><?php esc_html_e('High Flex/Movement', 'ananta-cables'); ?></label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="env_vibration" name="environment[]" value="vibration">
                                        <label for="env_vibration"><?php esc_html_e('Vibration/Shock', 'ananta-cables'); ?></label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="env_emi" name="environment[]" value="emi">
                                        <label for="env_emi"><?php esc_html_e('EMI/RFI Sensitive', 'ananta-cables'); ?></label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="env_medical" name="environment[]" value="medical">
                                        <label for="env_medical"><?php esc_html_e('Medical/Biocompatible', 'ananta-cables'); ?></label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="voltage_rating"><?php esc_html_e('Voltage Rating', 'ananta-cables'); ?></label>
                                    <input type="text" id="voltage_rating" name="voltage_rating" placeholder="<?php esc_attr_e('e.g., 300V, 600V, 1000V', 'ananta-cables'); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="current_rating"><?php esc_html_e('Current Rating (per conductor)', 'ananta-cables'); ?></label>
                                    <input type="text" id="current_rating" name="current_rating" placeholder="<?php esc_attr_e('e.g., 1A, 5A, 10A', 'ananta-cables'); ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Standards & Compliance -->
                        <div class="form-section">
                            <h3><?php esc_html_e('5. Standards & Compliance Requirements', 'ananta-cables'); ?></h3>
                            
                            <div class="form-group">
                                <label><?php esc_html_e('Required Standards/Certifications', 'ananta-cables'); ?></label>
                                <div class="checkbox-group">
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="std_ul" name="standards[]" value="ul">
                                        <label for="std_ul"><?php esc_html_e('UL Listed', 'ananta-cables'); ?></label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="std_milspec" name="standards[]" value="milspec">
                                        <label for="std_milspec"><?php esc_html_e('MIL-SPEC', 'ananta-cables'); ?></label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="std_rohs" name="standards[]" value="rohs">
                                        <label for="std_rohs"><?php esc_html_e('RoHS Compliant', 'ananta-cables'); ?></label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="std_reach" name="standards[]" value="reach">
                                        <label for="std_reach"><?php esc_html_e('REACH Compliant', 'ananta-cables'); ?></label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="std_fda" name="standards[]" value="fda">
                                        <label for="std_fda"><?php esc_html_e('FDA Compliant', 'ananta-cables'); ?></label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="std_iec" name="standards[]" value="iec">
                                        <label for="std_iec"><?php esc_html_e('IEC Standards', 'ananta-cables'); ?></label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="custom_standards"><?php esc_html_e('Other Standards/Requirements', 'ananta-cables'); ?></label>
                                <input type="text" id="custom_standards" name="custom_standards" placeholder="<?php esc_attr_e('Specify any other standards or certifications required', 'ananta-cables'); ?>">
                            </div>
                        </div>

                        <!-- Production Details -->
                        <div class="form-section">
                            <h3><?php esc_html_e('6. Production & Delivery Information', 'ananta-cables'); ?></h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="quantity"><?php esc_html_e('Quantity Required *', 'ananta-cables'); ?></label>
                                    <input type="number" id="quantity" name="quantity" min="1" required placeholder="<?php esc_attr_e('Number of cable assemblies needed', 'ananta-cables'); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="timeline"><?php esc_html_e('Required Delivery Timeline', 'ananta-cables'); ?></label>
                                    <select id="timeline" name="timeline">
                                        <option value=""><?php esc_html_e('Select timeline', 'ananta-cables'); ?></option>
                                        <option value="rush">1-2 weeks (Rush)</option>
                                        <option value="standard">3-4 weeks (Standard)</option>
                                        <option value="extended">5-8 weeks (Extended)</option>
                                        <option value="flexible"><?php esc_html_e('Flexible/Not Urgent', 'ananta-cables'); ?></option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="budget_range"><?php esc_html_e('Budget Range (Optional)', 'ananta-cables'); ?></label>
                                    <select id="budget_range" name="budget_range">
                                        <option value=""><?php esc_html_e('Select budget range', 'ananta-cables'); ?></option>
                                        <option value="under-1k">Under $1,000</option>
                                        <option value="1k-5k">$1,000 - $5,000</option>
                                        <option value="5k-10k">$5,000 - $10,000</option>
                                        <option value="10k-25k">$10,000 - $25,000</option>
                                        <option value="over-25k">Over $25,000</option>
                                        <option value="tbd"><?php esc_html_e('To be determined', 'ananta-cables'); ?></option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="prototype_needed"><?php esc_html_e('Prototype Required?', 'ananta-cables'); ?></label>
                                    <select id="prototype_needed" name="prototype_needed">
                                        <option value=""><?php esc_html_e('Select option', 'ananta-cables'); ?></option>
                                        <option value="yes"><?php esc_html_e('Yes, prototype first', 'ananta-cables'); ?></option>
                                        <option value="no"><?php esc_html_e('No, direct to production', 'ananta-cables'); ?></option>
                                        <option value="unsure"><?php esc_html_e('Not sure', 'ananta-cables'); ?></option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Requirements -->
                        <div class="form-section">
                            <h3><?php esc_html_e('7. Additional Requirements & Notes', 'ananta-cables'); ?></h3>
                            
                            <div class="form-group">
                                <label for="special_requirements"><?php esc_html_e('Special Requirements', 'ananta-cables'); ?></label>
                                <textarea id="special_requirements" name="special_requirements" rows="4" placeholder="<?php esc_attr_e('Describe any special requirements such as custom colors, labeling, packaging, testing protocols, documentation needs, etc.', 'ananta-cables'); ?>"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="application_description"><?php esc_html_e('Application Description', 'ananta-cables'); ?></label>
                                <textarea id="application_description" name="application_description" rows="3" placeholder="<?php esc_attr_e('Brief description of how the cable will be used - this helps our engineers optimize the design', 'ananta-cables'); ?>"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="existing_part_number"><?php esc_html_e('Existing Part Number (if replacing)', 'ananta-cables'); ?></label>
                                <input type="text" id="existing_part_number" name="existing_part_number" placeholder="<?php esc_attr_e('Current part number if this is a replacement or similar to existing cable', 'ananta-cables'); ?>">
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-submit-section">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-cogs"></i>
                                <?php esc_html_e('Configure Cable & Request Quote', 'ananta-cables'); ?>
                            </button>
                            
                            <p class="form-note"><?php esc_html_e('Our engineering team will review your configuration and provide a detailed quote within 12 hours. All information is kept confidential.', 'ananta-cables'); ?></p>
                        </div>

                    </form>

                </div>
            </div>

            <!-- Configuration Benefits -->
            <div class="row">
                <div class="col">
                    <div class="config-benefits">
                        <h3><?php esc_html_e('Why Use Our Cable Configurator?', 'ananta-cables'); ?></h3>
                        
                        <div class="benefits-grid">
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <h4><?php esc_html_e('12-Hour Quote Response', 'ananta-cables'); ?></h4>
                                <p><?php esc_html_e('Detailed engineering review and pricing faster than anyone in the industry.', 'ananta-cables'); ?></p>
                            </div>
                            
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-check-double"></i>
                                </div>
                                <h4><?php esc_html_e('Accurate Specifications', 'ananta-cables'); ?></h4>
                                <p><?php esc_html_e('Comprehensive form ensures all critical requirements are captured upfront.', 'ananta-cables'); ?></p>
                            </div>
                            
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-users-cog"></i>
                                </div>
                                <h4><?php esc_html_e('Expert Engineering Review', 'ananta-cables'); ?></h4>
                                <p><?php esc_html_e('Experienced engineers analyze your requirements and suggest optimizations.', 'ananta-cables'); ?></p>
                            </div>
                            
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <h4><?php esc_html_e('Confidential & Secure', 'ananta-cables'); ?></h4>
                                <p><?php esc_html_e('All project information is kept strictly confidential and secure.', 'ananta-cables'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

</main>

<?php get_footer(); ?>