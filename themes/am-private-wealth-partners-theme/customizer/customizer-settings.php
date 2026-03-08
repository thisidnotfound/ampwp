<?php /* Logo Fields */

function jb_customizer_fields( $wp_customize ) {

    $wp_customize->add_setting("logo_header_name", array(
        'default'   => ''
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize,
        'logo_header_name',
        array(
            'label'     =>  __( 'Company Name', 'proxy_theme'),
            'section'   => 'logos',
            'settings'  => 'logo_header_name',
            'type'      => 'text'
        )
    ));
}

add_action( 'customizer_register', 'jb_customizer_fields');