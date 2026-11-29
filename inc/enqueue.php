<?php
function luxury_decor_scripts() {
    wp_enqueue_style( 'luxury-fonts', get_template_directory_uri() . '/assets/fonts/fonts.css', array(), '1.0.0' );
    wp_enqueue_style( 'luxury-main-style', get_stylesheet_uri(), array(), '1.1.0' );

    // GSAP Core & Plugins for High-End Motion (Local)
    wp_enqueue_script( 'gsap-core', get_template_directory_uri() . '/assets/js/gsap.min.js', array(), '3.12.5', true );
    wp_enqueue_script( 'gsap-scroll', get_template_directory_uri() . '/assets/js/ScrollTrigger.min.js', array('gsap-core'), '3.12.5', true );
    wp_enqueue_script( 'luxury-js', get_template_directory_uri() . '/assets/js/main.js', array('gsap-core', 'gsap-scroll'), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'luxury_decor_scripts' );