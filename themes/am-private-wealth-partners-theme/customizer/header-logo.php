<?php /* Header Logo */

$wp_customize->add_setting("logo_header", array(
    'default'   => ''
));

$wp_customize->add_control(new WP_Customize_Media_Control(
    $wp_customize,
    'logo_header',
    array(
        'label'      =>  __('Header Logo', 'proxy_theme'),
        'section'    =>  'logos',
        'settings'   =>  'logo_header',
        'extensions' => array('jpg', 'jpeg', 'gif', 'png', 'svg')
    )
));

$wp_customize->add_setting("logo_header_width", array(
    'default'   => 140
));

$wp_customize->add_control(new WP_Customize_Control(
    $wp_customize,
    'logo_header_width',
    array(
        'label'         =>  __('Header Logo Width', 'proxy_theme'),
        'section'       =>  'logos',
        'settings'      =>  'logo_header_width',
        'type'          =>  'number'
    )
));

$wp_customize->add_setting("logo_header_name", array(
    'default'   => ''
));

$wp_customize->add_control(new WP_Customize_Control(
    $wp_customize,
    'logo_header_name',
    array(
        'label'     =>  __('Company Name', 'proxy_theme'),
        'section'   => 'logos',
        'settings'  => 'logo_header_name',
        'type'      => 'text'
    )
));

$wp_customize->add_setting("logo_header_url", array(
    'default'   => ''
));



$wp_customize->add_control(new WP_Customize_Control(
    $wp_customize,
    'logo_header_url',
    array(
        'label'         =>  __('Company URL/Link', 'proxy_theme'),
        'description'    =>     __('Leave blank to disable link', 'proxy_theme'),
        'section'       =>     'logos',
        'settings'      =>     'logo_header_url',
        'type'          =>     'url'
    )
));
$wp_customize->add_setting("logo_header_color", array(
    'default'   => ''
));
$wp_customize->add_control(new WP_Customize_Media_Control(
    $wp_customize,
    'logo_header_color',
    array(
        'label'      =>  __('Header Logo Color', 'proxy_theme'),
        'section'    =>  'logos',
        'settings'   =>  'logo_header_color',
        'extensions' => array('jpg', 'jpeg', 'gif', 'png', 'svg')
    )
));
$wp_customize->add_setting("logo_header_width_color", array(
    'default'   => 140
));

$wp_customize->add_control(new WP_Customize_Control(
    $wp_customize,
    'logo_header_width_color',
    array(
        'label'         =>  __('Header Logo Width', 'proxy_theme'),
        'section'       =>  'logos',
        'settings'      =>  'logo_header_width_color',
        'type'          =>  'number'
    )
));
