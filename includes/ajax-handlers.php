<?php
/**
 * AJAX Handlers
 *
 * @package EasySite_Builder
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handle contact form submission
 */
function esb_handle_contact_form() {
    check_ajax_referer('esb_contact_form', 'nonce');

    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $message = sanitize_textarea_field($_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        wp_send_json_error(array('message' => __('Please fill in all fields', 'easysite-builder')));
    }

    if (!is_email($email)) {
        wp_send_json_error(array('message' => __('Invalid email address', 'easysite-builder')));
    }

    $to = get_option('admin_email');
    $subject = sprintf(__('[%s] New Contact Form Submission', 'easysite-builder'), get_bloginfo('name'));
    $body = sprintf(
        __("Name: %s\nEmail: %s\nMessage:\n%s", 'easysite-builder'),
        $name,
        $email,
        $message
    );

    $headers = array('Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $email);

    if (wp_mail($to, $subject, $body, $headers)) {
        wp_send_json_success(array('message' => __('Message sent successfully!', 'easysite-builder')));
    } else {
        wp_send_json_error(array('message' => __('Failed to send message', 'easysite-builder')));
    }
}
add_action('wp_ajax_esb_contact_form', 'esb_handle_contact_form');
add_action('wp_ajax_nopriv_esb_contact_form', 'esb_handle_contact_form');
