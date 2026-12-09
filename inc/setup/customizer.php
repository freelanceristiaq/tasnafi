<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Homepage Customizer settings.
 */

function tasnafi_customize_register($wp_customize) {
    $wp_customize->add_section('tasnafi_home', array(
        'title' => __('TASNAFI Homepage', 'tasnafi'),
        'priority' => 35,
    ));
    $fields = array(
        'tasnafi_eyebrow' => array('Hero eyebrow', 'A LITTLE LOVE FOR EVERY LITTLE ONE.'),
        'tasnafi_hero_title' => array('Hero title', 'Little moments. Big love.'),
        'tasnafi_hero_text' => array('Hero description', 'Discover thoughtful essentials for the little people who mean everything.'),
        'tasnafi_hero_button' => array('Hero button label', 'Shop the collection'),
        'tasnafi_hero_image' => array('Hero image URL', ''),
        'tasnafi_story_title' => array('Story banner title', 'For the little things that mean everything.'),
        'tasnafi_story_text' => array('Story banner text', 'From first cuddles to everyday adventures, discover thoughtful pieces for every little milestone.'),
        'tasnafi_newsletter_title' => array('Newsletter title', 'Good things for little people.'),
        'tasnafi_newsletter_text' => array('Newsletter text', 'Stay close for new arrivals, thoughtful finds and special offers.'),
    );
    foreach ($fields as $id => $field) {
        $wp_customize->add_setting($id, array('default' => $field[1], 'sanitize_callback' => ($id === 'tasnafi_hero_image' ? 'esc_url_raw' : 'sanitize_text_field')));
        $wp_customize->add_control($id, array('label' => __($field[0], 'tasnafi'), 'section' => 'tasnafi_home', 'type' => 'text'));
    }
    $wp_customize->add_setting('tasnafi_hero_image_id', array('default' => 0, 'sanitize_callback' => 'absint'));
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'tasnafi_hero_image_id', array(
        'label' => __('Hero image (recommended)', 'tasnafi'), 'section' => 'tasnafi_home', 'mime_type' => 'image'
    )));
}
add_action('customize_register', 'tasnafi_customize_register');
