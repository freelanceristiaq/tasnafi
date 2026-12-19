<?php
if (!defined('ABSPATH')) { exit; }

/**
 * TASNAFI Dashboard CMS: editable core pages, FAQ content type and contact settings.
 */
function tasnafi_register_faq_content_type() {
    register_post_type('tasnafi_faq', array(
        'labels' => array(
            'name' => __('FAQs', 'tasnafi'),
            'singular_name' => __('FAQ', 'tasnafi'),
            'add_new_item' => __('Add New FAQ', 'tasnafi'),
            'edit_item' => __('Edit FAQ', 'tasnafi'),
            'new_item' => __('New FAQ', 'tasnafi'),
            'view_item' => __('View FAQ', 'tasnafi'),
            'search_items' => __('Search FAQs', 'tasnafi'),
            'not_found' => __('No FAQs found', 'tasnafi'),
            'menu_name' => __('TASNAFI FAQs', 'tasnafi'),
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-editor-help',
        'supports' => array('title', 'editor', 'page-attributes'),
        'has_archive' => false,
        'rewrite' => false,
    ));
    register_taxonomy('tasnafi_faq_category', 'tasnafi_faq', array(
        'labels' => array('name' => __('FAQ Categories', 'tasnafi'), 'singular_name' => __('FAQ Category', 'tasnafi')),
        'public' => false,
        'show_ui' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
    ));
}
add_action('init', 'tasnafi_register_faq_content_type');

function tasnafi_cms_default_options() {
    return array(
        'contact_email' => get_option('admin_email'),
        'contact_success' => __('Thank you! Your message has been sent.', 'tasnafi'),
        'contact_button' => __('Send message', 'tasnafi'),
    );
}
function tasnafi_cms_get_options() {
    return wp_parse_args(get_option('tasnafi_dashboard_cms', array()), tasnafi_cms_default_options());
}

function tasnafi_cms_register_settings() {
    register_setting('tasnafi_dashboard_cms_group', 'tasnafi_dashboard_cms', array(
        'type' => 'array',
        'sanitize_callback' => 'tasnafi_cms_sanitize_options',
        'default' => tasnafi_cms_default_options(),
    ));
    add_settings_section('tasnafi_cms_contact_section', __('Contact page settings', 'tasnafi'), function () {
        echo '<p>' . esc_html__('Manage where contact form messages are delivered and the confirmation shown to customers.', 'tasnafi') . '</p>';
    }, 'tasnafi-dashboard-cms');
    add_settings_field('contact_email', __('Message recipient email', 'tasnafi'), 'tasnafi_cms_email_field', 'tasnafi-dashboard-cms', 'tasnafi_cms_contact_section');
    add_settings_field('contact_success', __('Success message', 'tasnafi'), 'tasnafi_cms_success_field', 'tasnafi-dashboard-cms', 'tasnafi_cms_contact_section');
    add_settings_field('contact_button', __('Submit button label', 'tasnafi'), 'tasnafi_cms_button_field', 'tasnafi-dashboard-cms', 'tasnafi_cms_contact_section');
}
add_action('admin_init', 'tasnafi_cms_register_settings');

function tasnafi_cms_sanitize_options($input) {
    $out = tasnafi_cms_get_options();
    $out['contact_email'] = isset($input['contact_email']) ? sanitize_email($input['contact_email']) : get_option('admin_email');
    if (!is_email($out['contact_email'])) { $out['contact_email'] = get_option('admin_email'); }
    $out['contact_success'] = isset($input['contact_success']) ? sanitize_text_field($input['contact_success']) : $out['contact_success'];
    $out['contact_button'] = isset($input['contact_button']) ? sanitize_text_field($input['contact_button']) : $out['contact_button'];
    return $out;
}
function tasnafi_cms_email_field() {
    $o = tasnafi_cms_get_options();
    printf('<input class="regular-text" type="email" name="tasnafi_dashboard_cms[contact_email]" value="%s">', esc_attr($o['contact_email']));
}
function tasnafi_cms_success_field() {
    $o = tasnafi_cms_get_options();
    printf('<input class="regular-text" type="text" name="tasnafi_dashboard_cms[contact_success]" value="%s">', esc_attr($o['contact_success']));
}
function tasnafi_cms_button_field() {
    $o = tasnafi_cms_get_options();
    printf('<input class="regular-text" type="text" name="tasnafi_dashboard_cms[contact_button]" value="%s">', esc_attr($o['contact_button']));
}
function tasnafi_cms_settings_menu() {
    add_options_page(__('TASNAFI CMS', 'tasnafi'), __('TASNAFI CMS', 'tasnafi'), 'manage_options', 'tasnafi-dashboard-cms', 'tasnafi_cms_settings_page');
}
add_action('admin_menu', 'tasnafi_cms_settings_menu');
function tasnafi_cms_settings_page() {
    if (!current_user_can('manage_options')) { return; }
    echo '<div class="wrap"><h1>' . esc_html__('TASNAFI Dashboard CMS', 'tasnafi') . '</h1>';
    echo '<p>' . esc_html__('Manage contact form settings here. Edit Our Story and FAQ page introductions using the normal WordPress page editor.', 'tasnafi') . '</p>';
    echo '<form method="post" action="options.php">';
    settings_fields('tasnafi_dashboard_cms_group');
    do_settings_sections('tasnafi-dashboard-cms');
    submit_button();
    echo '</form></div>';
}

/** Contact form processing with nonce, validation and a honeypot field. */
function tasnafi_contact_form_submit() {
    if (empty($_POST['tasnafi_contact_submit'])) { return; }
    if (!isset($_POST['tasnafi_contact_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tasnafi_contact_nonce'])), 'tasnafi_contact_form')) {
        $redirect = add_query_arg('contact_status', 'error', wp_get_referer() ?: home_url('/contact/'));
        wp_safe_redirect($redirect); exit;
    }
    if (!empty($_POST['company_website'])) {
        wp_safe_redirect(add_query_arg('contact_status', 'sent', wp_get_referer() ?: home_url('/contact/'))); exit;
    }
    $name = isset($_POST['contact_name']) ? sanitize_text_field(wp_unslash($_POST['contact_name'])) : '';
    $email = isset($_POST['contact_email']) ? sanitize_email(wp_unslash($_POST['contact_email'])) : '';
    $subject = isset($_POST['contact_subject']) ? sanitize_text_field(wp_unslash($_POST['contact_subject'])) : '';
    $message = isset($_POST['contact_message']) ? sanitize_textarea_field(wp_unslash($_POST['contact_message'])) : '';
    $status = 'error';
    if ($name && is_email($email) && $message) {
        $o = tasnafi_cms_get_options();
        $mail_subject = $subject ? '[TASNAFI Contact] ' . $subject : '[TASNAFI Contact] New message';
        $body = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}";
        $headers = array('Reply-To: ' . $name . ' <' . $email . '>');
        if (wp_mail($o['contact_email'], $mail_subject, $body, $headers)) { $status = 'sent'; }
    }
    $redirect = add_query_arg('contact_status', $status, wp_get_referer() ?: home_url('/contact/'));
    wp_safe_redirect($redirect); exit;
}
add_action('template_redirect', 'tasnafi_contact_form_submit');

function tasnafi_contact_form_shortcode() {
    $o = tasnafi_cms_get_options();
    $status = isset($_GET['contact_status']) ? sanitize_key(wp_unslash($_GET['contact_status'])) : '';
    ob_start(); ?>
    <section class="tasnafi-contact-form-wrap">
      <?php if ($status === 'sent') : ?><p class="tasnafi-form-notice is-success" role="status"><?php echo esc_html($o['contact_success']); ?></p><?php elseif ($status === 'error') : ?><p class="tasnafi-form-notice is-error" role="alert"><?php esc_html_e('Sorry, your message could not be sent. Please check the details and try again.', 'tasnafi'); ?></p><?php endif; ?>
      <form class="tasnafi-contact-form" method="post">
        <?php wp_nonce_field('tasnafi_contact_form', 'tasnafi_contact_nonce'); ?>
        <p class="tasnafi-honeypot" aria-hidden="true"><label>Leave this field empty<input type="text" name="company_website" tabindex="-1" autocomplete="off"></label></p>
        <div class="tasnafi-form-row"><label for="tasnafi-contact-name"><?php esc_html_e('Your name', 'tasnafi'); ?></label><input id="tasnafi-contact-name" name="contact_name" type="text" required maxlength="120" autocomplete="name"></div>
        <div class="tasnafi-form-row"><label for="tasnafi-contact-email"><?php esc_html_e('Email address', 'tasnafi'); ?></label><input id="tasnafi-contact-email" name="contact_email" type="email" required maxlength="190" autocomplete="email"></div>
        <div class="tasnafi-form-row"><label for="tasnafi-contact-subject"><?php esc_html_e('Subject', 'tasnafi'); ?></label><input id="tasnafi-contact-subject" name="contact_subject" type="text" maxlength="180"></div>
        <div class="tasnafi-form-row"><label for="tasnafi-contact-message"><?php esc_html_e('How can we help?', 'tasnafi'); ?></label><textarea id="tasnafi-contact-message" name="contact_message" rows="6" required maxlength="5000"></textarea></div>
        <button class="tasnafi-contact-submit" type="submit" name="tasnafi_contact_submit" value="1"><?php echo esc_html($o['contact_button']); ?></button>
      </form>
    </section>
    <?php return ob_get_clean();
}
add_shortcode('tasnafi_contact_form', 'tasnafi_contact_form_shortcode');

/** Create the three core pages once on theme switch; never overwrite existing content. */
function tasnafi_cms_create_core_pages() {
    $pages = array(
        'our-story' => array('title' => 'Our Story', 'content' => '<!-- wp:paragraph --><p>Every little moment matters. TASNAFI brings together thoughtfully chosen essentials for babies and young children, with care in the details and love in every choice.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Our mission</h2><!-- /wp:heading --><!-- wp:paragraph --><p>To make everyday moments a little more thoughtful with practical, lovely essentials for little ones.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Our promise</h2><!-- /wp:heading --><!-- wp:paragraph --><p>We believe the little details make a big difference. We aim to offer a considered shopping experience and products chosen with care.</p><!-- /wp:paragraph -->', 'template' => ''),
        'faq' => array('title' => 'Frequently Asked Questions', 'content' => '<!-- wp:paragraph --><p>Find answers to common questions about shopping with TASNAFI. If you need more help, please contact our team.</p><!-- /wp:paragraph -->', 'template' => 'page-templates/page-faq.php'),
        'contact' => array('title' => 'Contact Us', 'content' => '<!-- wp:paragraph --><p>We would love to hear from you. Send our team a message and we will get back to you as soon as possible.</p><!-- /wp:paragraph -->', 'template' => 'page-templates/page-contact.php'),
    );
    foreach ($pages as $slug => $data) {
        $existing = get_page_by_path($slug);
        if ($existing) { continue; }
        $id = wp_insert_post(array(
            'post_type' => 'page', 'post_status' => 'publish',
            'post_title' => $data['title'], 'post_name' => $slug,
            'post_content' => $data['content'],
        ));
        if ($id && !is_wp_error($id) && $data['template']) {
            update_post_meta($id, '_wp_page_template', $data['template']);
        }
    }
}
add_action('after_switch_theme', 'tasnafi_cms_create_core_pages');


function tasnafi_cms_maybe_create_pages_after_update() {
    if (!current_user_can('manage_options') || get_option('tasnafi_cms_core_pages_checked')) { return; }
    tasnafi_cms_create_core_pages();
    update_option('tasnafi_cms_core_pages_checked', 1, false);
}
add_action('admin_init', 'tasnafi_cms_maybe_create_pages_after_update', 30);
