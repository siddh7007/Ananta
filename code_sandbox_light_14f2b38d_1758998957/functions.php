<?php
/**
 * Ananta Cable Solutions Theme functions and definitions
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup
 */
function ananta_cables_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages
    add_theme_support('post-thumbnails');

    // Add support for responsive embedded content
    add_theme_support('responsive-embeds');

    // Add support for editor styles
    add_theme_support('editor-styles');

    // Add support for full and wide align images
    add_theme_support('align-wide');

    // Register navigation menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'ananta-cables'),
        'footer' => esc_html__('Footer Menu', 'ananta-cables'),
    ));

    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for HTML5 markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    // Set up the WordPress core custom background feature
    add_theme_support('custom-background', apply_filters('ananta_cables_custom_background_args', array(
        'default-color' => 'ffffff',
        'default-image' => '',
    )));

    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ));
}
add_action('after_setup_theme', 'ananta_cables_setup');

/**
 * Set the content width in pixels
 */
function ananta_cables_content_width() {
    $GLOBALS['content_width'] = apply_filters('ananta_cables_content_width', 1200);
}
add_action('after_setup_theme', 'ananta_cables_content_width', 0);

/**
 * Enqueue scripts and styles
 */
function ananta_cables_scripts() {
    // Enqueue Google Fonts
    wp_enqueue_style('ananta-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap', array(), null);
    
    // Enqueue Font Awesome
    wp_enqueue_style('ananta-fontawesome', 'https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Enqueue theme stylesheet
    wp_enqueue_style('ananta-cables-style', get_stylesheet_uri(), array(), '1.0.0');

    // Enqueue theme JavaScript
    wp_enqueue_script('ananta-cables-js', get_template_directory_uri() . '/js/theme.js', array('jquery'), '1.0.0', true);

    // Enqueue comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }

    // Localize script for AJAX
    wp_localize_script('ananta-cables-js', 'ananta_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('ananta_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'ananta_cables_scripts');

/**
 * Register widget area
 */
function ananta_cables_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'ananta-cables'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here.', 'ananta-cables'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'ananta_cables_widgets_init');

/**
 * Custom Post Types
 */
function ananta_cables_register_post_types() {
    // Services Post Type
    register_post_type('service', array(
        'labels' => array(
            'name' => 'Services',
            'singular_name' => 'Service',
            'menu_name' => 'Services',
            'add_new' => 'Add New Service',
            'add_new_item' => 'Add New Service',
            'edit_item' => 'Edit Service',
            'new_item' => 'New Service',
            'view_item' => 'View Service',
            'search_items' => 'Search Services',
            'not_found' => 'No services found',
            'not_found_in_trash' => 'No services found in trash'
        ),
        'public' => true,
        'has_archive' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'services'),
        'capability_type' => 'post',
        'hierarchical' => false,
        'menu_position' => 20,
        'menu_icon' => 'dashicons-admin-tools',
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
        'show_in_rest' => true,
    ));

    // Industries Post Type
    register_post_type('industry', array(
        'labels' => array(
            'name' => 'Industries',
            'singular_name' => 'Industry',
            'menu_name' => 'Industries',
            'add_new' => 'Add New Industry',
            'add_new_item' => 'Add New Industry',
            'edit_item' => 'Edit Industry',
            'new_item' => 'New Industry',
            'view_item' => 'View Industry',
            'search_items' => 'Search Industries',
            'not_found' => 'No industries found',
            'not_found_in_trash' => 'No industries found in trash'
        ),
        'public' => true,
        'has_archive' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'industries'),
        'capability_type' => 'post',
        'hierarchical' => false,
        'menu_position' => 21,
        'menu_icon' => 'dashicons-building',
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
        'show_in_rest' => true,
    ));

    // Testimonials Post Type
    register_post_type('testimonial', array(
        'labels' => array(
            'name' => 'Testimonials',
            'singular_name' => 'Testimonial',
            'menu_name' => 'Testimonials',
            'add_new' => 'Add New Testimonial',
            'add_new_item' => 'Add New Testimonial',
            'edit_item' => 'Edit Testimonial',
            'new_item' => 'New Testimonial',
            'view_item' => 'View Testimonial',
            'search_items' => 'Search Testimonials',
            'not_found' => 'No testimonials found',
            'not_found_in_trash' => 'No testimonials found in trash'
        ),
        'public' => true,
        'has_archive' => false,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'testimonials'),
        'capability_type' => 'post',
        'hierarchical' => false,
        'menu_position' => 22,
        'menu_icon' => 'dashicons-testimonial',
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'ananta_cables_register_post_types');

/**
 * Add custom fields for Services
 */
function ananta_cables_add_service_meta_boxes() {
    add_meta_box(
        'service-details',
        'Service Details',
        'ananta_cables_service_meta_box_callback',
        'service',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'ananta_cables_add_service_meta_boxes');

function ananta_cables_service_meta_box_callback($post) {
    wp_nonce_field('ananta_cables_save_service_meta', 'ananta_cables_service_meta_nonce');
    
    $icon = get_post_meta($post->ID, '_service_icon', true);
    $features = get_post_meta($post->ID, '_service_features', true);
    
    echo '<table class="form-table">';
    echo '<tr>';
    echo '<th><label for="service_icon">Icon Class (Font Awesome)</label></th>';
    echo '<td><input type="text" id="service_icon" name="service_icon" value="' . esc_attr($icon) . '" placeholder="fas fa-cog" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="service_features">Features (one per line)</label></th>';
    echo '<td><textarea id="service_features" name="service_features" rows="5" cols="50">' . esc_textarea($features) . '</textarea></td>';
    echo '</tr>';
    echo '</table>';
}

function ananta_cables_save_service_meta($post_id) {
    if (!isset($_POST['ananta_cables_service_meta_nonce']) || !wp_verify_nonce($_POST['ananta_cables_service_meta_nonce'], 'ananta_cables_save_service_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['service_icon'])) {
        update_post_meta($post_id, '_service_icon', sanitize_text_field($_POST['service_icon']));
    }

    if (isset($_POST['service_features'])) {
        update_post_meta($post_id, '_service_features', sanitize_textarea_field($_POST['service_features']));
    }
}
add_action('save_post', 'ananta_cables_save_service_meta');

/**
 * Add custom fields for Industries
 */
function ananta_cables_add_industry_meta_boxes() {
    add_meta_box(
        'industry-details',
        'Industry Details',
        'ananta_cables_industry_meta_box_callback',
        'industry',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'ananta_cables_add_industry_meta_boxes');

function ananta_cables_industry_meta_box_callback($post) {
    wp_nonce_field('ananta_cables_save_industry_meta', 'ananta_cables_industry_meta_nonce');
    
    $icon = get_post_meta($post->ID, '_industry_icon', true);
    $applications = get_post_meta($post->ID, '_industry_applications', true);
    
    echo '<table class="form-table">';
    echo '<tr>';
    echo '<th><label for="industry_icon">Icon Class (Font Awesome)</label></th>';
    echo '<td><input type="text" id="industry_icon" name="industry_icon" value="' . esc_attr($icon) . '" placeholder="fas fa-industry" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="industry_applications">Applications (one per line)</label></th>';
    echo '<td><textarea id="industry_applications" name="industry_applications" rows="5" cols="50">' . esc_textarea($applications) . '</textarea></td>';
    echo '</tr>';
    echo '</table>';
}

function ananta_cables_save_industry_meta($post_id) {
    if (!isset($_POST['ananta_cables_industry_meta_nonce']) || !wp_verify_nonce($_POST['ananta_cables_industry_meta_nonce'], 'ananta_cables_save_industry_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['industry_icon'])) {
        update_post_meta($post_id, '_industry_icon', sanitize_text_field($_POST['industry_icon']));
    }

    if (isset($_POST['industry_applications'])) {
        update_post_meta($post_id, '_industry_applications', sanitize_textarea_field($_POST['industry_applications']));
    }
}
add_action('save_post', 'ananta_cables_save_industry_meta');

/**
 * Contact Form Handler
 */
function ananta_cables_handle_contact_form() {
    if (!isset($_POST['ananta_contact_nonce']) || !wp_verify_nonce($_POST['ananta_contact_nonce'], 'ananta_contact_form')) {
        wp_die('Security check failed');
    }

    $name = sanitize_text_field($_POST['contact_name']);
    $email = sanitize_email($_POST['contact_email']);
    $company = sanitize_text_field($_POST['contact_company']);
    $message = sanitize_textarea_field($_POST['contact_message']);

    // Validate required fields
    if (empty($name) || empty($email) || empty($message)) {
        wp_redirect(add_query_arg('contact_error', '1', wp_get_referer()));
        exit;
    }

    // Send email
    $to = get_option('admin_email');
    $subject = 'New Contact Form Submission from ' . $name;
    $body = "Name: $name\n";
    $body .= "Email: $email\n";
    $body .= "Company: $company\n\n";
    $body .= "Message:\n$message";
    
    $headers = array('Content-Type: text/html; charset=UTF-8', 'From: ' . $email);

    if (wp_mail($to, $subject, $body, $headers)) {
        wp_redirect(add_query_arg('contact_success', '1', wp_get_referer()));
    } else {
        wp_redirect(add_query_arg('contact_error', '2', wp_get_referer()));
    }
    exit;
}
add_action('wp_ajax_ananta_contact_form', 'ananta_cables_handle_contact_form');
add_action('wp_ajax_nopriv_ananta_contact_form', 'ananta_cables_handle_contact_form');

/**
 * Custom excerpt length
 */
function ananta_cables_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'ananta_cables_excerpt_length', 999);

/**
 * Custom excerpt more
 */
function ananta_cables_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'ananta_cables_excerpt_more');

/**
 * Add custom body classes
 */
function ananta_cables_body_classes($classes) {
    if (is_page_template('page-capabilities.php')) {
        $classes[] = 'capabilities-page';
    }
    
    if (is_page_template('page-configure-cable.php')) {
        $classes[] = 'configure-cable-page';
    }
    
    return $classes;
}
add_filter('body_class', 'ananta_cables_body_classes');

/**
 * Flush rewrite rules on theme activation
 */
function ananta_cables_rewrite_flush() {
    ananta_cables_register_post_types();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'ananta_cables_rewrite_flush');

/**
 * Theme customizer
 */
function ananta_cables_customize_register($wp_customize) {
    // Add contact section
    $wp_customize->add_section('ananta_contact', array(
        'title' => __('Contact Information', 'ananta-cables'),
        'priority' => 30,
    ));

    // Phone number
    $wp_customize->add_setting('ananta_phone', array(
        'default' => '+1 (555) 123-4567',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('ananta_phone', array(
        'label' => __('Phone Number', 'ananta-cables'),
        'section' => 'ananta_contact',
        'type' => 'text',
    ));

    // Email address
    $wp_customize->add_setting('ananta_email', array(
        'default' => 'info@anantacables.com',
        'sanitize_callback' => 'sanitize_email',
    ));

    $wp_customize->add_control('ananta_email', array(
        'label' => __('Email Address', 'ananta-cables'),
        'section' => 'ananta_contact',
        'type' => 'email',
    ));

    // Address
    $wp_customize->add_setting('ananta_address', array(
        'default' => '123 Industrial Blvd, Manufacturing City, ST 12345',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('ananta_address', array(
        'label' => __('Address', 'ananta-cables'),
        'section' => 'ananta_contact',
        'type' => 'textarea',
    ));
}
add_action('customize_register', 'ananta_cables_customize_register');
?>