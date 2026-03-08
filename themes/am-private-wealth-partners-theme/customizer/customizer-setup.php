<?php /* Customizer Setup */

include get_stylesheet_directory() . '/customizer/customizer-sections.php';

add_action( 'customize_preview_init', 'jb_customizer' );
function jb_customizer() {
    wp_enqueue_script('jb_customizer', get_stylesheet_directory_uri() . '/js/customizer.js', array( 'jquery','customize-preview' ), '', true);
}