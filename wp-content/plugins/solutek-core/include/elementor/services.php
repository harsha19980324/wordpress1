<?php
namespace TSCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Zivan Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TG_Services extends Widget_Base {

    /**
     * Retrieve the widget name.
     *
     * @since 1.0.0
     *
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'services';
    }

    /**
     * Retrieve the widget title.
     *
     * @since 1.0.0
     *
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title() {
        return __( 'Services', 'tscore' );
    }

    /**
     * Retrieve the widget icon.
     *
     * @since 1.0.0
     *
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'tp-icon';
    }

    /**
     * Retrieve the list of categories the widget belongs to.
     *
     * Used to determine where to display the widget in the editor.
     *
     * Note that currently Elementor supports only one category.
     * When multiple categories passed, Elementor uses the first one.
     *
     * @since 1.0.0
     *
     * @access public
     *
     * @return array Widget categories.
     */
    public function get_categories() {
        return [ 'tscore' ];
    }

    /**
     * Retrieve the list of scripts the widget depended on.
     *
     * Used to set scripts dependencies required to run the widget.
     *
     * @since 1.0.0
     *
     * @access public
     *
     * @return array Widget scripts dependencies.
     */
    public function get_script_depends() {
        return [ 'tscore' ];
    }

    /**
     * Register the widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since 1.0.0
     *
     * @access protected
     */
    protected function register_controls() {


        // layout Panel
        $this->start_controls_section(
            'tg_layout',
            [
                'label' => esc_html__('Design Layout', 'tscore'),
            ]
        );
        $this->add_control(
            'ts_design_style',
            [
                'label' => esc_html__('Select Layout', 'tscore'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'layout-1' => esc_html__('Layout 1', 'tscore'),
                    'layout-2' => esc_html__('Layout 2', 'tscore'),
                    'layout-3' => esc_html__('Layout 3', 'tscore'),
                    'layout-4' => esc_html__('Layout 4', 'tscore'),
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();

        // _tg_image
        $this->start_controls_section(
            '_tg_bg_section',
            [
                'label' => esc_html__('Background Image', 'tscore'),  
                'condition' => [
                    'ts_design_style' => ['layout-3']
                ]                             
            ]
        );

        $this->add_control(
            'tg_bg',
            [
                'label' => esc_html__( 'Choose Image', 'tscore' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'tg_bg_size',
                'default' => 'full',
                'exclude' => [
                    'custom'
                ]
            ]
        );

        $this->end_controls_section();

        // tg_section_title
        $this->start_controls_section(
            'tg_section_title',
            [
                'label' => esc_html__('Title & Content', 'tscore'),
            ]
        );

        $this->add_control(
            'tg_section_title_show',
            [
                'label' => esc_html__( 'Section Title & Content', 'tscore' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'tscore' ),
                'label_off' => esc_html__( 'Hide', 'tscore' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'tg_sub_title',
            [
                'label' => esc_html__('Sub Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('SOLUTEK SERVICES', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tg_title',
            [
                'label' => esc_html__('Title', 'tscore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => tp_kses('How Professional IT Services<br> Can Drive <span>Success.</span>', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );


        $this->add_control(
            'tg_title_tag',
            [
                'label' => esc_html__('Title HTML Tag', 'tscore'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'h1' => [
                        'title' => esc_html__('H1', 'tscore'),
                        'icon' => 'eicon-editor-h1'
                    ],
                    'h2' => [
                        'title' => esc_html__('H2', 'tscore'),
                        'icon' => 'eicon-editor-h2'
                    ],
                    'h3' => [
                        'title' => esc_html__('H3', 'tscore'),
                        'icon' => 'eicon-editor-h3'
                    ],
                    'h4' => [
                        'title' => esc_html__('H4', 'tscore'),
                        'icon' => 'eicon-editor-h4'
                    ],
                    'h5' => [
                        'title' => esc_html__('H5', 'tscore'),
                        'icon' => 'eicon-editor-h5'
                    ],
                    'h6' => [
                        'title' => esc_html__('H6', 'tscore'),
                        'icon' => 'eicon-editor-h6'
                    ]
                ],
                'default' => 'h1',
                'toggle' => false,
            ]
        );

        $this->add_responsive_control(
            'tg_align',
            [
                'label' => esc_html__('Alignment', 'tscore'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'text-left' => [
                        'title' => esc_html__('Left', 'tscore'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'text-center' => [
                        'title' => esc_html__('Center', 'tscore'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'text-right' => [
                        'title' => esc_html__('Right', 'tscore'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
                'toggle' => false,
            ]
        );

        $this->end_controls_section();


       // _custom_post
        $this->start_controls_section(
            '_tg_post_section',
            [
                'label' => esc_html__('Service List', 'tscore'),               
            ]
        );

        $post = new \Elementor\Repeater();

        $post->add_control(
        'select_post',
            [
                'label' => __( 'Select a Service', 'tscore' ),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'label_block' => true,
                'default' => 'none',
                'options' => $this->get_all_services(),
            ]
        );

        $post->add_control(
            'tg_post_content',
            [
                'label' => esc_html__('Description', 'tscore'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Marketing repurpose success in professions whereas in services sapien maximus design.', 'tscore'),
                'placeholder' => esc_html__('Type Services Description', 'tscore'),
                'label_block' => true,
            ]
        );

        $post->add_control(
            'reviewer_image',
            [
                'label' => esc_html__( 'Service Image', 'tscore' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $post->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'reviewer_image_size',
                'default' => 'thumbnail',
                'exclude' => [
                    'custom'
                ]
            ]
        );

        $post->add_control(
            'reviewer_image2',
            [
                'label' => esc_html__( 'Icon', 'tscore' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $post->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'reviewer_image_size2',
                'default' => 'thumbnail',
                'exclude' => [
                    'custom'
                ]
            ]
        );

        $this->add_control(
            'tg_post_list',
            [
                'label' => esc_html__('All Service Post List', 'tscore'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $post->get_controls(),
            ]
        );

        $this->end_controls_section();

        // TAB_STYLE
        $this->start_controls_section(
            'section_style',
            [
                'label' => __( 'Style', 'tscore' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'text_transform',
            [
                'label' => __( 'Text Transform', 'tscore' ),
                'type' => Controls_Manager::SELECT,
                'default' => '',
                'options' => [
                    '' => __( 'None', 'tscore' ),
                    'uppercase' => __( 'UPPERCASE', 'tscore' ),
                    'lowercase' => __( 'lowercase', 'tscore' ),
                    'capitalize' => __( 'Capitalize', 'tscore' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .section-main-title' => 'text-transform: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

    }

    // Get All Services
    public function get_all_services() {

        $wp_query = get_posts([
            'post_type' => 'services',
            'orderby' => 'date',
            'posts_per_page' => -1,
        ]);

        $options = ['none' => 'None'];
        foreach(  $wp_query as $services ){
            $options[$services->ID] = $services->post_name;
        }

        return $options;
    }

    /**
     * Render the widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     *
     * @access protected
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>

        <?php if ( $settings['ts_design_style']  == 'layout-2' ):
        $this->add_render_attribute('title_args', 'class', 'section-main-title');
         ?>

        <div class="service-area style-two">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <?php if (!empty($settings['tg_section_title_show'])) : ?>
                        <div class="section-title text-center">
                            <?php if (!empty($settings['tg_sub_title'])) : ?>
                                <h5 class="section-sub-title"><?php echo esc_html( $settings['tg_sub_title'] ); ?></h5>
                            <?php endif; ?>
                             <?php
                                if ( !empty($settings['tg_title']) ) :
                                    printf( '<%1$s %2$s>%3$s</%1$s>',
                                        tag_escape( $settings['tg_title_tag'] ),
                                        $this->get_render_attribute_string( 'title_args' ),
                                        tp_kses( $settings['tg_title' ] )
                                    );
                                endif;
                            ?>
                        </div>
                    <?php endif; ?>
                    </div>
                </div>
                <div class="row">
                <?php foreach( $settings['tg_post_list'] as $items ) :
                if ( !empty($items['reviewer_image']['url']) ) {
                    $tg_reviewer_image = !empty($items['reviewer_image']['id']) ? wp_get_attachment_image_url( $items['reviewer_image']['id'], $items['reviewer_image_size_size']) : $items['reviewer_image']['url'];
                    $tg_reviewer_image_alt = get_post_meta($items["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                }
                 ?>
                <?php
                    $args = new \WP_Query( array(
                        'post_type' => 'services',
                        'post_status' => 'publish',
                        'post__in' => [
                            $items['select_post']
                        ]
                    ));

                    /* Start the Loop */
                    while ( $args->have_posts() ) : $args->the_post();
                ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-service-box">
                            <div class="service-box-inner">
                                <div class="service-content">
                                    <h4 class="service-title"><?php the_title(); ?></h4>
                                    <p class="service-des"><?php echo tp_kses( $items['tg_post_content'] ) ?>
                                    </p>
                                </div>
                                <?php if ( !empty($items['reviewer_image']['url']) ) : ?>
                                <div class="service-icon">
                                    <img src="<?php echo esc_url($tg_reviewer_image); ?>" alt="<?php echo esc_url($tg_reviewer_image_alt); ?>">
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                <?php endforeach; ?>
                </div>
            </div>
        </div>

      <?php elseif ( $settings['ts_design_style']  == 'layout-3' ):
        $this->add_render_attribute('title_args', 'class', 'section-main-title2');
        if ( !empty($settings['tg_bg']['url']) ) {
            $tg_bg_url = !empty($settings['tg_bg']['id']) ? wp_get_attachment_image_url( $settings['tg_bg']['id'], $settings['tg_bg_size_size']) : $settings['tg_bg']['url'];
            $tg_bg_alt = get_post_meta($settings["tg_bg"]["id"], "_wp_attachment_image_alt", true);
        }
       ?>

        <div class="our-service-section" data-src="<?php echo esc_url($tg_bg_url); ?>">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <?php if (!empty($settings['tg_section_title_show'])) : ?>
                        <div class="section-title text-center">
                            <?php if (!empty($settings['tg_sub_title'])) : ?>
                                <h6 class="section-sub-title"><?php echo esc_html( $settings['tg_sub_title'] ); ?></h6>
                            <?php endif; ?>                            
                             <?php
                                if ( !empty($settings['tg_title']) ) :
                                    printf( '<%1$s %2$s>%3$s</%1$s>',
                                        tag_escape( $settings['tg_title_tag'] ),
                                        $this->get_render_attribute_string( 'title_args' ),
                                        tp_kses( $settings['tg_title' ] )
                                    );
                                endif;
                            ?>                            
                        </div>
                        <?php endif; ?>            
                    </div>
                </div>
                <div class="row">
                        <?php foreach( $settings['tg_post_list'] as $items ) :
                        if ( !empty($items['reviewer_image']['url']) ) {
                            $tg_reviewer_image = !empty($items['reviewer_image']['id']) ? wp_get_attachment_image_url( $items['reviewer_image']['id'], $items['reviewer_image_size_size']) : $items['reviewer_image']['url'];
                            $tg_reviewer_image_alt = get_post_meta($items["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                        }
                        if ( !empty($items['reviewer_image2']['url']) ) {
                            $tg_reviewer_image2 = !empty($items['reviewer_image2']['id']) ? wp_get_attachment_image_url( $items['reviewer_image2']['id'], $items['reviewer_image_size2_size']) : $items['reviewer_image2']['url'];
                            $tg_reviewer_image_alt2 = get_post_meta($items["reviewer_image2"]["id"], "_wp_attachment_image_alt", true);
                        }

                         ?>
                        <?php
                            $args = new \WP_Query( array(
                                'post_type' => 'services',
                                'post_status' => 'publish',
                                'post__in' => [
                                    $items['select_post']
                                ]
                            ));

                            /* Start the Loop */
                            while ( $args->have_posts() ) : $args->the_post();
                        ?>

                        <div class="col-lg-4 col-md-6">
                            <div class="service-box">
                                <div class="single-service-box">
                                    <div class="service-icon">
                                        <img src="<?php echo esc_url($tg_reviewer_image2); ?>" alt="<?php echo esc_url($tg_reviewer_image_alt2); ?>">
                                    </div>
                                    <div class="service-box-content">
                                        <h4 class="service-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                        <p class="service-desc"><?php echo tp_kses( $items['tg_post_content'] ) ?></p>
                                    </div>
                                </div>
                                <div class="service-thumb">
                                    <img src="<?php echo esc_url($tg_reviewer_image); ?>" alt="<?php echo esc_url($tg_reviewer_image_alt); ?>">
                                </div>
                            </div>
                        </div>
                            <?php endwhile; wp_reset_postdata(); ?>
                        <?php endforeach; ?>

                </div>
            </div>
        </div>

      <?php elseif ( $settings['ts_design_style']  == 'layout-4' ):
        $this->add_render_attribute('title_args', 'class', 'section-main-title');
       ?>

        <div class="sservice-area style-two">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <?php if (!empty($settings['tg_section_title_show'])) : ?>
                        <div class="section-title text-center">
                            <?php if (!empty($settings['tg_sub_title'])) : ?>
                                <h5 class="section-sub-title"><?php echo esc_html( $settings['tg_sub_title'] ); ?></h5>
                            <?php endif; ?>                            
                             <?php
                                if ( !empty($settings['tg_title']) ) :
                                    printf( '<%1$s %2$s>%3$s</%1$s>',
                                        tag_escape( $settings['tg_title_tag'] ),
                                        $this->get_render_attribute_string( 'title_args' ),
                                        tp_kses( $settings['tg_title' ] )
                                    );
                                endif;
                            ?>                            
                        </div>
                        <?php endif; ?>  
                    </div>
                        <?php foreach( $settings['tg_post_list'] as $items ) :
                        if ( !empty($items['reviewer_image']['url']) ) {
                            $tg_reviewer_image = !empty($items['reviewer_image']['id']) ? wp_get_attachment_image_url( $items['reviewer_image']['id'], $items['reviewer_image_size_size']) : $items['reviewer_image']['url'];
                            $tg_reviewer_image_alt = get_post_meta($items["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                        }
                        if ( !empty($items['reviewer_image2']['url']) ) {
                            $tg_reviewer_image2 = !empty($items['reviewer_image2']['id']) ? wp_get_attachment_image_url( $items['reviewer_image2']['id'], $items['reviewer_image_size2_size']) : $items['reviewer_image2']['url'];
                            $tg_reviewer_image_alt2 = get_post_meta($items["reviewer_image2"]["id"], "_wp_attachment_image_alt", true);
                        }

                         ?>
                        <?php
                            $args = new \WP_Query( array(
                                'post_type' => 'services',
                                'post_status' => 'publish',
                                'post__in' => [
                                    $items['select_post']
                                ]
                            ));

                            /* Start the Loop */
                            while ( $args->have_posts() ) : $args->the_post();
                        ?>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="single-service-box">
                            <div class="service-thumb">
                                <img src="<?php echo esc_url($tg_reviewer_image); ?>" alt="<?php echo esc_url($tg_reviewer_image_alt); ?>">
                            </div>
                            <div class="service-icon">
                                <img src="<?php echo esc_url($tg_reviewer_image2); ?>" alt="<?php echo esc_url($tg_reviewer_image_alt2); ?>">
                            </div>
                            <div class="service-content">
                                <h3 class="service-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <p class="service-text"><?php echo tp_kses( $items['tg_post_content'] ) ?></p>
                                <div class="service-btn">
                                    <a href="<?php the_permalink(); ?>"><i class="fas fa-plus"></i> <?php print esc_html__( 'READ MORE', 'tscore' );?></a>
                                </div>
                                <div class="services-shape bounce-animate-3">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/inner/serice-shape.png" alt="<?php print esc_attr__( 'shape', 'tscore' );?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                <?php endforeach; ?>

                </div>
                <div class="service-shape bounce-animate3">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service5.png" alt="<?php print esc_attr__( 'shape', 'tscore' );?>">
                </div>
                <div class="service-shape2">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service7.png" alt="<?php print esc_attr__( 'shape', 'tscore' );?>">
                </div>
                <div class="service-shape3 bounce-animate4">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service8.png" alt="<?php print esc_attr__( 'shape', 'tscore' );?>">
                </div>
            </div>
        </div>

        <?php else: 
                $this->add_render_attribute('title_args', 'class', 'section-main-title');
        ?>
         
        <div class="sservice-area">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <?php if (!empty($settings['tg_section_title_show'])) : ?>
                        <div class="section-title text-center">
                            <?php if (!empty($settings['tg_sub_title'])) : ?>
                                <h5 class="section-sub-title"><?php echo esc_html( $settings['tg_sub_title'] ); ?></h5>
                            <?php endif; ?>                            
                             <?php
                                if ( !empty($settings['tg_title']) ) :
                                    printf( '<%1$s %2$s>%3$s</%1$s>',
                                        tag_escape( $settings['tg_title_tag'] ),
                                        $this->get_render_attribute_string( 'title_args' ),
                                        tp_kses( $settings['tg_title' ] )
                                    );
                                endif;
                            ?>                            
                        </div>
                        <?php endif; ?>  
                    </div>

                <?php foreach( $settings['tg_post_list'] as $items ) :
                if ( !empty($items['reviewer_image']['url']) ) {
                    $tg_reviewer_image = !empty($items['reviewer_image']['id']) ? wp_get_attachment_image_url( $items['reviewer_image']['id'], $items['reviewer_image_size_size']) : $items['reviewer_image']['url'];
                    $tg_reviewer_image_alt = get_post_meta($items["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                }
                 ?>
                <?php
                    $args = new \WP_Query( array(
                        'post_type' => 'services',
                        'post_status' => 'publish',
                        'post__in' => [
                            $items['select_post']
                        ]
                    ));

                    /* Start the Loop */
                    while ( $args->have_posts() ) : $args->the_post();
                ?>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="service-single-box">
                            <?php if ( !empty($items['reviewer_image']['url']) ) : ?>
                            <div class="service-icon">
                                <img src="<?php echo esc_url($tg_reviewer_image); ?>" alt="<?php echo esc_url($tg_reviewer_image_alt); ?>">
                            </div>
                            <?php endif; ?>
                            <div class="service-content">
                                <h3 class="service-title"><?php the_title(); ?></h3>
                                <p class="service-text"><?php echo tp_kses( $items['tg_post_content'] ) ?></p>
                                <div class="service-btn">
                                    <a href="<?php the_permalink(); ?>"><i class="fas fa-plus"></i> <?php print esc_html__( 'READ MORE', 'tscore' );?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                <?php endforeach; ?>
                </div>
                <div class="service-shape bounce-animate3">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service5.png" alt="<?php print esc_attr__( 'service3', 'tscore' );?>">
                </div>
                <div class="service-shape2">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service7.png" alt="<?php print esc_attr__( 'service4', 'tscore' );?>">
                </div>
                <div class="service-shape3 bounce-animate4">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service8.png" alt="<?php print esc_attr__( 'service5', 'tscore' );?>">
                </div>
            </div>
        </div>

        <?php endif; ?>

    <?php
    }
}

$widgets_manager->register( new TG_Services() );