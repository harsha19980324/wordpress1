<?php
/**
 * solutek customizer
 *
 * @package solutek
 */

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Added Panels & Sections
 */
function solutek_customizer_panels_sections( $wp_customize ) {

    //Add panel
    $wp_customize->add_panel( 'solutek_customizer', [
        'priority' => 10,
        'title'    => esc_html__( 'Solutek Customizer', 'solutek' ),
    ] );

    /**
     * Customizer Section
     */
    $wp_customize->add_section( 'solutek_default_setting', [
        'title'       => esc_html__( 'Solutek Default Setting', 'solutek' ),
        'description' => '',
        'priority'    => 10,
        'capability'  => 'edit_theme_options',
        'panel'       => 'solutek_customizer',
    ] );

    $wp_customize->add_section( 'header_info_setting', [
        'title'       => esc_html__( 'Header Right Setting', 'solutek' ),
        'description' => '',
        'priority'    => 11,
        'capability'  => 'edit_theme_options',
        'panel'       => 'solutek_customizer',
    ] );

    $wp_customize->add_section( 'header_side_setting', [
        'title'       => esc_html__( 'Side Info Setting', 'solutek' ),
        'description' => '',
        'priority'    => 12,
        'capability'  => 'edit_theme_options',
        'panel'       => 'solutek_customizer',
    ] );

    $wp_customize->add_section( 'section_header_logo', [
        'title'       => esc_html__( 'Header Setting', 'solutek' ),
        'description' => '',
        'priority'    => 13,
        'capability'  => 'edit_theme_options',
        'panel'       => 'solutek_customizer',
    ] );

    $wp_customize->add_section( 'section_header_social', [
        'title'       => esc_html__( 'Header Social', 'solutek' ),
        'description' => '',
        'priority'    => 14,
        'capability'  => 'edit_theme_options',
        'panel'       => 'solutek_customizer',
    ] );

    $wp_customize->add_section( 'breadcrumb_setting', [
        'title'       => esc_html__( 'Breadcrumb Setting', 'solutek' ),
        'description' => '',
        'priority'    => 15,
        'capability'  => 'edit_theme_options',
        'panel'       => 'solutek_customizer',
    ] );

    $wp_customize->add_section( 'blog_setting', [
        'title'       => esc_html__( 'Blog Setting', 'solutek' ),
        'description' => '',
        'priority'    => 16,
        'capability'  => 'edit_theme_options',
        'panel'       => 'solutek_customizer',
    ] );

    $wp_customize->add_section( 'footer_setting', [
        'title'       => esc_html__( 'Footer Settings', 'solutek' ),
        'description' => '',
        'priority'    => 17,
        'capability'  => 'edit_theme_options',
        'panel'       => 'solutek_customizer',
    ] );

    $wp_customize->add_section( 'footer_social', [
        'title'       => esc_html__( 'Footer Social', 'solutek' ),
        'description' => '',
        'priority'    => 18,
        'capability'  => 'edit_theme_options',
        'panel'       => 'solutek_customizer',
    ] );

    $wp_customize->add_section( 'color_setting', [
        'title'       => esc_html__( 'Color Setting', 'solutek' ),
        'description' => '',
        'priority'    => 19,
        'capability'  => 'edit_theme_options',
        'panel'       => 'solutek_customizer',
    ] );

    $wp_customize->add_section( '404_page', [
        'title'       => esc_html__( '404 Page', 'solutek' ),
        'description' => '',
        'priority'    => 20,
        'capability'  => 'edit_theme_options',
        'panel'       => 'solutek_customizer',
    ] );

    $wp_customize->add_section( 'typo_setting', [
        'title'       => esc_html__( 'Typography Setting', 'solutek' ),
        'description' => '',
        'priority'    => 21,
        'capability'  => 'edit_theme_options',
        'panel'       => 'solutek_customizer',
    ] );

    $wp_customize->add_section( 'slug_setting', [
        'title'       => esc_html__( 'Slug Settings', 'solutek' ),
        'description' => '',
        'priority'    => 22,
        'capability'  => 'edit_theme_options',
        'panel'       => 'solutek_customizer',
    ] );
}

add_action( 'customize_register', 'solutek_customizer_panels_sections' );


/*
Theme Default Settings
*/
function _solutek_default_fields( $fields ) {

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_preloader',
        'label'    => esc_html__( 'Preloader ON/OFF', 'solutek' ),
        'section'  => 'solutek_default_setting',
        'default'  => '0',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];
    
    $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_backtotop',
        'label'    => esc_html__( 'Back to Top ON/OFF', 'solutek' ),
        'section'  => 'solutek_default_setting',
        'default'  => '0',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_cursor',
        'label'    => esc_html__( 'Cursor Effect ON/OFF', 'solutek' ),
        'section'  => 'solutek_default_setting',
        'default'  => '0',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];    


    return $fields;
}
add_filter( 'kirki/fields', '_solutek_default_fields' );

/*
Header Side Info
 */
function _header_side_fields( $fields ) {

   // side info settings
    $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_side_hide',
        'label'    => esc_html__( 'Side Info ON/OFF', 'solutek' ),
        'section'  => 'header_side_setting',
        'default'  => '0',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];

    $fields[] = [
        'type'        => 'image',
        'settings'    => 'side_logo',
        'label'       => esc_html__( 'Side Info Logo', 'solutek' ),
        'description' => esc_html__( 'Upload Your Logo.', 'solutek' ),
        'section'     => 'header_side_setting',
        'default'     => get_template_directory_uri() . '/assets/images/logo.png',
    ];

    // Contact
    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_extra_contact_title',
        'label'    => esc_html__( 'Side Contact Title', 'solutek' ),
        'section'  => 'header_side_setting',
        'default'  => esc_html__( 'Contact Us', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_contact_number',
        'label'    => esc_html__( 'Phone Number', 'solutek' ),
        'section'  => 'header_side_setting',
        'default'  => esc_html__( '+44 454 7800 112', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_contact_mail',
        'label'    => esc_html__( 'Email Address', 'solutek' ),
        'section'  => 'header_side_setting',
        'default'  => esc_html__( 'infotech@solutek.com', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'textarea',
        'settings' => 'solutek_office_address',
        'label'    => esc_html__( 'Office Address', 'solutek' ),
        'section'  => 'header_side_setting',
        'default'  => wp_kses_post( '50 Wall Street Suite, 44150 Ohio, United States', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_hide_newsletter',
        'label'    => esc_html__( 'Newsletter ON/OFF', 'solutek' ),
        'section'  => 'header_side_setting',
        'default'  => 1,
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];

    // Side Newsletter
    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_extra_newsletter_title',
        'label'    => esc_html__( 'Side Newsletter Title', 'solutek' ),
        'section'  => 'header_side_setting',
        'default'  => esc_html__( 'Subscribe', 'solutek' ),
        'priority' => 10,
        'active_callback'  => [
            [
                'setting'  => 'solutek_hide_newsletter',
                'operator' => '===',
                'value'    => true,
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'textarea',
        'settings' => 'solutek_extra_about_text',
        'label'    => esc_html__( 'Newsletter Description', 'solutek' ),
        'section'  => 'header_side_setting',
        'default'  => esc_html__( 'At vero eos et accusamus et iusto odio as part dignissimos ducimus qui blandit.', 'solutek' ),
        'priority' => 10,
        'active_callback'  => [
            [
                'setting'  => 'solutek_hide_newsletter',
                'operator' => '===',
                'value'    => true,
            ],
        ],
    ];

    // Sidebar Social
    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_sidebar_linkedin_url',
        'label'    => esc_html__( 'Fcebook URL', 'solutek' ),
        'section'  => 'header_side_setting',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_sidebar_twitter_url',
        'label'    => esc_html__( 'Pinterest URL', 'solutek' ),
        'section'  => 'header_side_setting',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_sidebar_youtube_url',
        'label'    => esc_html__( 'Instagram URL', 'solutek' ),
        'section'  => 'header_side_setting',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_sidebar_slack_url',
        'label'    => esc_html__( 'Linkedin URL', 'solutek' ),
        'section'  => 'header_side_setting',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 10,
    ];

    return $fields;
}
add_filter( 'kirki/fields', '_header_side_fields' );

/*
Mobile Menu Settings
*/
function _mobile_menu_fields( $fields ) {

    $fields[] = [
        'type'        => 'image',
        'settings'    => 'mobile_logo',
        'label'       => esc_html__( 'Mobile Menu Logo Dark', 'solutek' ),
        'description' => esc_html__( 'Upload Your Logo.', 'solutek' ),
        'section'     => 'mobile_menu_setting',
        'default'     => get_template_directory_uri() . '/assets/img/logo/logo.svg',
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_show_mobile_social',
        'label'    => esc_html__( 'Show Mobile Menu Social', 'solutek' ),
        'section'  => 'mobile_menu_setting',
        'default'  => 0,
        'priority' => 12,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];

    // Mobile section social
    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_mobile_fb_url',
        'label'    => esc_html__( 'Facebook URL', 'solutek' ),
        'section'  => 'mobile_menu_setting',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 12,
        'active_callback'  => [
            [
                'setting'  => 'solutek_show_mobile_social',
                'operator' => '===',
                'value'    => true,
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_mobile_twitter_url',
        'label'    => esc_html__( 'Twitter URL', 'solutek' ),
        'section'  => 'mobile_menu_setting',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 12,
        'active_callback'  => [
            [
                'setting'  => 'solutek_show_mobile_social',
                'operator' => '===',
                'value'    => true,
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_mobile_instagram_url',
        'label'    => esc_html__( 'Instagram URL', 'solutek' ),
        'section'  => 'mobile_menu_setting',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 12,
        'active_callback'  => [
            [
                'setting'  => 'solutek_show_mobile_social',
                'operator' => '===',
                'value'    => true,
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_mobile_linkedin_url',
        'label'    => esc_html__( 'Linkedin URL', 'solutek' ),
        'section'  => 'mobile_menu_setting',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 12,
        'active_callback'  => [
            [
                'setting'  => 'solutek_show_mobile_social',
                'operator' => '===',
                'value'    => true,
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_mobile_telegram_url',
        'label'    => esc_html__( 'Telegram URL', 'solutek' ),
        'section'  => 'mobile_menu_setting',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 12,
        'active_callback'  => [
            [
                'setting'  => 'solutek_show_mobile_social',
                'operator' => '===',
                'value'    => true,
            ],
        ],
    ];

    return $fields;
}
add_filter( 'kirki/fields', '_mobile_menu_fields' );


/*
Header Settings
 */
function _header_header_fields( $fields ) {

    $fields[] = [
        'type'        => 'radio-image',
        'settings'    => 'choose_default_header',
        'label'       => esc_html__( 'Select Header Style', 'solutek' ),
        'section'     => 'section_header_logo',
        'placeholder' => esc_html__( 'Select an option...', 'solutek' ),
        'priority'    => 10,
        'multiple'    => 1,
        'choices'     => [
            'header-style-1' => get_template_directory_uri() . '/inc/img/header/header-1.png',
            'header-style-2' => get_template_directory_uri() . '/inc/img/header/header-2.png',
            'header-style-3' => get_template_directory_uri() . '/inc/img/header/header-3.png',
        ],
        'default'     => 'header-style-1',
    ];

    $fields[] = [
        'type'        => 'image',
        'settings'    => 'logo',
        'label'       => esc_html__( 'Header Logo', 'solutek' ),
        'description' => esc_html__( 'Upload Your Logo', 'solutek' ),
        'section'     => 'section_header_logo',
        'default'     => get_template_directory_uri() . '/assets/images/logo.png',
    ];

    $fields[] = [
        'type'        => 'image',
        'settings'    => 'secondary_logo',
        'label'       => esc_html__( 'Header Secondary Logo', 'solutek' ),
        'description' => esc_html__( 'Upload Your Logo', 'solutek' ),
        'section'     => 'section_header_logo',
        'default'     => get_template_directory_uri() . '/assets/images/footer-logo.png',
    ];

     $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_header_right',
        'label'    => esc_html__( 'Header Right Button On/Off', 'solutek' ),
        'section'  => 'section_header_logo',
        'default'  => '0',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];

     // button
    $fields[] = [
        'type'     => 'text',
        'settings' => 'header_button_text',
        'label'    => esc_html__( 'Button Name', 'solutek' ),
        'section'  => 'section_header_logo',
        'default'  => esc_html__( 'Get A Quote Now', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'link',
        'settings' => 'header_button_link',
        'label'    => esc_html__( 'Button URL', 'solutek' ),
        'section'  => 'section_header_logo',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 10,
    ]; 

     $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_header_right_sidebar',
        'label'    => esc_html__( 'Sidebar On/Off', 'solutek' ),
        'section'  => 'section_header_logo',
        'default'  => '1',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];    

     $fields[] = [
        'type'     => 'text',
        'settings' => 'header_address_text',
        'label'    => esc_html__( 'Address', 'solutek' ),
        'section'  => 'section_header_logo',
        'default'  => esc_html__( 'New market Sandigo - California', 'solutek' ),
    ];       

    $fields[] = [
        'type'     => 'text',
        'settings' => 'header_email_text',
        'label'    => esc_html__( 'Email', 'solutek' ),
        'section'  => 'section_header_logo',
        'default'  => esc_html__( 'infodesk@solutek.net', 'solutek' ),
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'header_number_text',
        'label'    => esc_html__( 'Time', 'solutek' ),
        'section'  => 'section_header_logo',
        'default'  => esc_html__( '9.00 am - 5.00 pm', 'solutek' ),
    ];    

    return $fields;
}
add_filter( 'kirki/fields', '_header_header_fields' );

/*
Header Social
 */
function _header_social_fields( $fields ) {
    // header section social

    $fields[] = [
        'type'     => 'repeater',
        'settings' => 'copyright_menu_repeater',
        'label'    => esc_html__( 'Header Social', 'solutek' ),
        'section'  => 'section_header_social',
        'default'  => [
            [
                'link_text'   => esc_html__( 'fa-facebook-f', 'solutek' ),
                'link_url'    => '#',
            ],
            [
                'link_text'   => esc_html__( 'fa-twitter', 'solutek' ),
                'link_url'    => '#',
            ],
            [
                'link_text'   => esc_html__( 'fa-linkedin-in', 'solutek' ),
                'link_url'    => '#',
            ],
            [
                'link_text'   => esc_html__( 'fa-pinterest-p', 'solutek' ),
                'link_url'    => '#',
            ],                        
        ],
        'fields'   => [
            'link_text'   => [
                'type'        => 'text',
                'label'       => esc_html__( 'Name', 'solutek' ),
                'description' => esc_html__( 'Enter your item name ex : fa-facebook-f', 'solutek' ),
                'default'     => '',
            ],
            'link_url'    => [
                'type'        => 'text',
                'label'       => esc_html__( 'Link URL', 'solutek' ),
                'description' => esc_html__( 'Enter your item link', 'solutek' ),
                'default'     => '',
            ],
        ],
    ];

    return $fields;
}
add_filter( 'kirki/fields', '_header_social_fields' );

/*
_header_page_title_fields
 */
function _header_page_title_fields( $fields ) {

    // Breadcrumb Setting
    $fields[] = [
        'type'        => 'image',
        'settings'    => 'breadcrumb_bg_img',
        'label'       => esc_html__( 'Breadcrumb Background Image', 'solutek' ),
        'description' => esc_html__( 'Breadcrumb Background Image', 'solutek' ),
        'section'     => 'breadcrumb_setting',
        'default'     => get_template_directory_uri() . '/assets/images/inner/breadcumb-bg.png',
    ];
    $fields[] = [
        'type'        => 'color',
        'settings'    => 'solutek_breadcrumb_bg_color',
        'label'       => __( 'Breadcrumb BG Color', 'solutek' ),
        'description' => esc_html__( 'This is a Breadcrumb bg color control.', 'solutek' ),
        'section'     => 'breadcrumb_setting',
        'default'     => '#05091D',
        'priority'    => 10,
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'breadcrumb_info_switch',
        'label'    => esc_html__( 'Breadcrumb Info switch', 'solutek' ),
        'section'  => 'breadcrumb_setting',
        'default'  => '1',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];

    return $fields;
}
add_filter( 'kirki/fields', '_header_page_title_fields' );

/*
Header Social
 */
function _header_blog_fields( $fields ) {
// Blog Setting
    $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_blog_btn_switch',
        'label'    => esc_html__( 'Blog Button ON/OFF', 'solutek' ),
        'section'  => 'blog_setting',
        'default'  => '1',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_blog_cat',
        'label'    => esc_html__( 'Blog Category Meta ON/OFF', 'solutek' ),
        'section'  => 'blog_setting',
        'default'  => '0',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_blog_author',
        'label'    => esc_html__( 'Blog Author Meta ON/OFF', 'solutek' ),
        'section'  => 'blog_setting',
        'default'  => '1',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_blog_date',
        'label'    => esc_html__( 'Blog Date Meta ON/OFF', 'solutek' ),
        'section'  => 'blog_setting',
        'default'  => '1',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_blog_comments',
        'label'    => esc_html__( 'Blog Comments Meta ON/OFF', 'solutek' ),
        'section'  => 'blog_setting',
        'default'  => '1',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'solutek_show_blog_share',
        'label'    => esc_html__( 'Show Blog Share', 'solutek' ),
        'section'  => 'blog_setting',
        'default'  => '0',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_blog_btn',
        'label'    => esc_html__( 'Blog Button text', 'solutek' ),
        'section'  => 'blog_setting',
        'default'  => esc_html__( 'Read More', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'breadcrumb_blog_title',
        'label'    => esc_html__( 'Blog Title', 'solutek' ),
        'section'  => 'blog_setting',
        'default'  => esc_html__( 'Blog', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'breadcrumb_blog_title_details',
        'label'    => esc_html__( 'Blog Details Title', 'solutek' ),
        'section'  => 'blog_setting',
        'default'  => esc_html__( 'Blog Details', 'solutek' ),
        'priority' => 10,
    ];
    return $fields;
}
add_filter( 'kirki/fields', '_header_blog_fields' );

/*
Footer
 */
function _header_footer_fields( $fields ) {
    // Footer Setting
    $fields[] = [
        'type'        => 'radio-image',
        'settings'    => 'choose_default_footer',
        'label'       => esc_html__( 'Choose Footer Style', 'solutek' ),
        'section'     => 'footer_setting',
        'default'     => '5',
        'placeholder' => esc_html__( 'Select an option...', 'solutek' ),
        'priority'    => 10,
        'multiple'    => 1,
        'choices'     => [
            'footer-style-1'   => get_template_directory_uri() . '/inc/img/footer/footer-1.png',
            'footer-style-2'   => get_template_directory_uri() . '/inc/img/footer/footer-2.png',       
        ],
        'default'     => 'footer-style-1',
    ];

    $fields[] = [
        'type'        => 'select',
        'settings'    => 'footer_widget_number',
        'label'       => esc_html__( 'Widget Number', 'solutek' ),
        'section'     => 'footer_setting',
        'default'     => '4',
        'placeholder' => esc_html__( 'Select an option...', 'solutek' ),
        'priority'    => 10,
        'multiple'    => 1,
        'choices'     => [
            '3' => esc_html__( 'Widget Number 3', 'solutek' ),
            '2' => esc_html__( 'Widget Number 2', 'solutek' ),
        ],
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'footer_style_2_switch',
        'label'    => esc_html__( 'Footer Style 2 On/Off', 'solutek' ),
        'section'  => 'footer_setting',
        'default'  => '0',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'solutek' ),
            'off' => esc_html__( 'Disable', 'solutek' ),
        ],
    ];    

    // Footer 2 Newsletter 

    $fields[] = [
        'type'        => 'image',
        'settings'    => 'solutek_footer_profile_image',
        'label'       => esc_html__( 'Background Image', 'solutek' ),
        'description' => esc_html__( 'Upload Your Image', 'solutek' ),
        'section'     => 'footer_setting',
        'default'     => get_template_directory_uri() . '/assets/images/footer-bg.png',
        'priority' => 10,
        'active_callback'  => [
            [
                'setting'  => 'footer_style_2_switch',
                'operator' => '===',
                'value'    => true,
            ],
        ],        
    ];

    $fields[] = [
        'type'        => 'image',
        'settings'    => 'solutek_footer2_address_image',
        'label'       => esc_html__( 'Brand Image', 'solutek' ),
        'description' => esc_html__( 'Upload Your Image', 'solutek' ),
        'section'     => 'footer_setting',
        'default'     => get_template_directory_uri() . '/assets/images/address1.png',
        'priority' => 10,
        'active_callback'  => [
            [
                'setting'  => 'footer_style_2_switch',
                'operator' => '===',
                'value'    => true,
            ],
        ],        
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_footer2_newsletter_title2',
        'label'    => esc_html__( 'Address', 'solutek' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( 'Elevating Customer Experience.', 'solutek' ),
        'priority' => 10,
        'active_callback'  => [
            [
                'setting'  => 'footer_style_2_switch',
                'operator' => '===',
                'value'    => true,
            ],
        ],
    ];

    $fields[] = [
        'type'        => 'image',
        'settings'    => 'solutek_footer2_number_image',
        'label'       => esc_html__( 'Brand Image', 'solutek' ),
        'description' => esc_html__( 'Upload Your Image', 'solutek' ),
        'section'     => 'footer_setting',
        'default'     => get_template_directory_uri() . '/assets/images/address2.png',
        'priority' => 10,
        'active_callback'  => [
            [
                'setting'  => 'footer_style_2_switch',
                'operator' => '===',
                'value'    => true,
            ],
        ],        
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_footer2_newsletter_title3',
        'label'    => esc_html__( 'Number', 'solutek' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( '+44 920 090 505', 'solutek' ),
        'priority' => 10,
        'active_callback'  => [
            [
                'setting'  => 'footer_style_2_switch',
                'operator' => '===',
                'value'    => true,
            ],
        ],
    ];
  
    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_copyright',
        'label'    => esc_html__( 'CopyRight', 'solutek' ),
        'section'  => 'footer_setting',
        'default'  => wp_kses_post( 'Copyright © 2024 Pro Health. All rights reserved.', 'solutek' ),
        'priority' => 12,
    ];

     // button
    $fields[] = [
        'type'     => 'text',
        'settings' => 'footer_button_text',
        'label'    => esc_html__( 'Footer Button One', 'solutek' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( 'Privacy Policy', 'solutek' ),
        'priority' => 13,
        'active_callback'  => [
            [
                'setting'  => 'footer_style_2_switch',
                'operator' => '===',
                'value'    => true,
            ],
        ],        
    ];

    $fields[] = [
        'type'     => 'link',
        'settings' => 'footer_button_link',
        'label'    => esc_html__( 'Button URL One', 'solutek' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 13,
         'active_callback'  => [
            [
                'setting'  => 'footer_style_2_switch',
                'operator' => '===',
                'value'    => true,
            ],
        ],       
    ]; 

     // button
    $fields[] = [
        'type'     => 'text',
        'settings' => 'footer_button_text2',
        'label'    => esc_html__( 'Footer Button Two', 'solutek' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( 'Supports', 'solutek' ),
        'priority' => 13,
         'active_callback'  => [
            [
                'setting'  => 'footer_style_2_switch',
                'operator' => '===',
                'value'    => true,
            ],
        ],       
    ];

    $fields[] = [
        'type'     => 'link',
        'settings' => 'footer_button_link2',
        'label'    => esc_html__( 'Button URL Two', 'solutek' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 13,
        'active_callback'  => [
            [
                'setting'  => 'footer_style_2_switch',
                'operator' => '===',
                'value'    => true,
            ],
        ],        
    ]; 

    return $fields;
}
add_filter( 'kirki/fields', '_header_footer_fields' );


/*
Header Social
 */
function _footer_social_fields( $fields ) {
    // header section social
    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_footer_fb_url',
        'label'    => esc_html__( 'Facebook Url', 'solutek' ),
        'section'  => 'footer_social',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_footer_twitter_url',
        'label'    => esc_html__( 'Twitter Url', 'solutek' ),
        'section'  => 'footer_social',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_footer_linkedin_url',
        'label'    => esc_html__( 'Linkedin Url', 'solutek' ),
        'section'  => 'footer_social',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_footer_instagram_url',
        'label'    => esc_html__( 'Instagram Url', 'solutek' ),
        'section'  => 'footer_social',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_footer_youtube_url',
        'label'    => esc_html__( 'Youtube Url', 'solutek' ),
        'section'  => 'footer_social',
        'default'  => esc_html__( '#', 'solutek' ),
        'priority' => 10,
    ];


    return $fields;
}
add_filter( 'kirki/fields', '_footer_social_fields' );


// color
function solutek_color_fields( $fields ) {
    // Color Settings
    $fields[] = [
        'type'        => 'color',
        'settings'    => 'solutek_color_option',
        'label'       => __( 'Theme Color', 'solutek' ),
        'description' => esc_html__( 'This is a Theme color control.', 'solutek' ),
        'section'     => 'color_setting',
        'default'     => '#ff3b00',
        'priority'    => 10,
    ];
    // Color Settings
    $fields[] = [
        'type'        => 'color',
        'settings'    => 'solutek_color_option_2',
        'label'       => __( 'Color', 'solutek' ),
        'description' => esc_html__( 'This is a Theme color control.', 'solutek' ),
        'section'     => 'color_setting',
        'default'     => '#ff3c00',
        'priority'    => 10,
    ];

    return $fields;
}
add_filter( 'kirki/fields', 'solutek_color_fields' );

// 404
function solutek_404_fields( $fields ) {
    // 404 settings
    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_error_text',
        'label'    => esc_html__( '404 Text', 'solutek' ),
        'section'  => '404_page',
        'default'  => esc_html__( '404', 'solutek' ),
        'priority' => 10,
    ];
    $fields[] = [
        'type'     => 'textarea',
        'settings' => 'solutek_error_title',
        'label'    => esc_html__( 'Not Found Title', 'solutek' ),
        'section'  => '404_page',
        'default'  => esc_html__( 'Sorry, the page you are looking for could not be found', 'solutek' ),
        'priority' => 10,
    ];
    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_error_link_text',
        'label'    => esc_html__( '404 Link Text', 'solutek' ),
        'section'  => '404_page',
        'default'  => esc_html__( 'Back To Home', 'solutek' ),
        'priority' => 10,
    ];
    return $fields;
}
add_filter( 'kirki/fields', 'solutek_404_fields' );


/**
 * Added Fields
 */
function solutek_typo_fields( $fields ) {
    // typography settings
    $fields[] = [
        'type'        => 'typography',
        'settings'    => 'typography_body_setting',
        'label'       => esc_html__( 'Body Font', 'solutek' ),
        'section'     => 'typo_setting',
        'default'     => [
            'font-family'    => '',
            'variant'        => '',
            'font-size'      => '',
            'line-height'    => '',
            'letter-spacing' => '0',
            'color'          => '',
        ],
        'priority'    => 10,
        'transport'   => 'auto',
        'output'      => [
            [
                'element' => 'body',
            ],
        ],
    ];

    $fields[] = [
        'type'        => 'typography',
        'settings'    => 'typography_h_setting',
        'label'       => esc_html__( 'Heading h1 Fonts', 'solutek' ),
        'section'     => 'typo_setting',
        'default'     => [
            'font-family'    => '',
            'variant'        => '',
            'font-size'      => '',
            'line-height'    => '',
            'letter-spacing' => '0',
            'color'          => '',
        ],
        'priority'    => 10,
        'transport'   => 'auto',
        'output'      => [
            [
                'element' => 'h1',
            ],
        ],
    ];

    $fields[] = [
        'type'        => 'typography',
        'settings'    => 'typography_h2_setting',
        'label'       => esc_html__( 'Heading h2 Fonts', 'solutek' ),
        'section'     => 'typo_setting',
        'default'     => [
            'font-family'    => '',
            'variant'        => '',
            'font-size'      => '',
            'line-height'    => '',
            'letter-spacing' => '0',
            'color'          => '',
        ],
        'priority'    => 10,
        'transport'   => 'auto',
        'output'      => [
            [
                'element' => 'h2',
            ],
        ],
    ];

    $fields[] = [
        'type'        => 'typography',
        'settings'    => 'typography_h3_setting',
        'label'       => esc_html__( 'Heading h3 Fonts', 'solutek' ),
        'section'     => 'typo_setting',
        'default'     => [
            'font-family'    => '',
            'variant'        => '',
            'font-size'      => '',
            'line-height'    => '',
            'letter-spacing' => '0',
            'color'          => '',
        ],
        'priority'    => 10,
        'transport'   => 'auto',
        'output'      => [
            [
                'element' => 'h3',
            ],
        ],
    ];

    $fields[] = [
        'type'        => 'typography',
        'settings'    => 'typography_h4_setting',
        'label'       => esc_html__( 'Heading h4 Fonts', 'solutek' ),
        'section'     => 'typo_setting',
        'default'     => [
            'font-family'    => '',
            'variant'        => '',
            'font-size'      => '',
            'line-height'    => '',
            'letter-spacing' => '0',
            'color'          => '',
        ],
        'priority'    => 10,
        'transport'   => 'auto',
        'output'      => [
            [
                'element' => 'h4',
            ],
        ],
    ];

    $fields[] = [
        'type'        => 'typography',
        'settings'    => 'typography_h5_setting',
        'label'       => esc_html__( 'Heading h5 Fonts', 'solutek' ),
        'section'     => 'typo_setting',
        'default'     => [
            'font-family'    => '',
            'variant'        => '',
            'font-size'      => '',
            'line-height'    => '',
            'letter-spacing' => '0',
            'color'          => '',
        ],
        'priority'    => 10,
        'transport'   => 'auto',
        'output'      => [
            [
                'element' => 'h5',
            ],
        ],
    ];

    $fields[] = [
        'type'        => 'typography',
        'settings'    => 'typography_h6_setting',
        'label'       => esc_html__( 'Heading h6 Fonts', 'solutek' ),
        'section'     => 'typo_setting',
        'default'     => [
            'font-family'    => '',
            'variant'        => '',
            'font-size'      => '',
            'line-height'    => '',
            'letter-spacing' => '0',
            'color'          => '',
        ],
        'priority'    => 10,
        'transport'   => 'auto',
        'output'      => [
            [
                'element' => 'h6',
            ],
        ],
    ];
    return $fields;
}

add_filter( 'kirki/fields', 'solutek_typo_fields' );


/**
 * Added Fields
 */
function solutek_slug_setting( $fields ) {
    // slug settings
    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_ev_slug',
        'label'    => esc_html__( 'Event Slug', 'solutek' ),
        'section'  => 'slug_setting',
        'default'  => esc_html__( 'ourevent', 'solutek' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'solutek_port_slug',
        'label'    => esc_html__( 'Portfolio Slug', 'solutek' ),
        'section'  => 'slug_setting',
        'default'  => esc_html__( 'ourportfolio', 'solutek' ),
        'priority' => 10,
    ];

    return $fields;
}

add_filter( 'kirki/fields', 'solutek_slug_setting' );


/**
 * This is a short hand function for getting setting value from customizer
 *
 * @param string $name
 *
 * @return bool|string
 */
function SOLUTEK_THEME_option( $name ) {
    $value = '';
    if ( class_exists( 'solutek' ) ) {
        $value = Kirki::get_option( solutek_get_theme(), $name );
    }

    return apply_filters( 'SOLUTEK_THEME_option', $value, $name );
}

/**
 * Get config ID
 *
 * @return string
 */
function solutek_get_theme() {
    return 'solutek';
}