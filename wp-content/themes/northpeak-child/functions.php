<?php
/**
 * NorthPeak Digital Child Theme
 *
 * @package NorthPeak
 */

function northpeak_enqueue_styles() {
    wp_enqueue_style(
        'northpeak-child-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );
}

add_action( 'wp_enqueue_scripts', 'northpeak_enqueue_styles' );

// NorthPeak custom footer year shortcode
function northpeak_current_year() {
    return date('Y');
}

add_shortcode('northpeak_year', 'northpeak_current_year');

// NorthPeak Labs - Custom PHP functionality
function northpeak_project_status_shortcode() {
    $current_date = date_i18n( 'F Y' );

    return '<div class="northpeak-status">
        <strong>NorthPeak Development Status</strong><br>
        WordPress Multisite: Active<br>
        Custom PHP: Active<br>
        Last update: ' . esc_html( $current_date ) . '
    </div>';
}

add_shortcode( 'northpeak_status', 'northpeak_project_status_shortcode' );
