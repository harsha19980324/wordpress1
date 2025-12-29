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
 * Solutek Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TG_Testimonial extends Widget_Base {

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
		return 'testimonial';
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
		return __( 'Testimonial', 'tscore' );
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
		return [ 'tscore-slider' ];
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
            'tp_layout',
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
                'label' => esc_html__('BG Image', 'tscore'), 
                'condition' => [
                    'ts_design_style' => ['layout-1','layout-3']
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

        // tp_section_title
        $this->start_controls_section(
            'tp_section_title',
            [
                'label' => esc_html__('Title & Content', 'tscore'),                                                
            ]
        );

        $this->add_control(
            'tp_section_title_show',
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
                'default' => esc_html__('TESTIMONIALS', 'tscore'),
                'placeholder' => esc_html__('Type Sub Title Text', 'tscore'),
                'label_block' => true,                
            ]
        );        

        $this->add_control(
            'tg_title',
            [
                'label' => esc_html__('Title', 'tscore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => tp_kses('What Our Customer <span>Says</span>', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );
       $this->add_control(
            'tg_description',
            [
                'label' => esc_html__('Description', 'tscore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Solution is a long established fact that a reader will be distracted the reada
                                    content of a page when looking at layout the point.', 'tscore'),
                'placeholder' => esc_html__('Type Goal description here', 'tscore'),
                'condition' => [
                    'ts_design_style' => ['layout-3']
                ]                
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
            'tp_align',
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

        // _tg_image
        $this->start_controls_section(
            '_tg_image_section',
            [
                'label' => esc_html__('Image with Content', 'tscore'), 
                'condition' => [
                    'ts_design_style' => ['layout-3']
                ]                              
            ]
        );

        $this->add_control(
            'tg_image2',
            [
                'label' => esc_html__( 'Choose Image', 'tscore' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'tg_image_size2',
                'default' => 'full',
                'exclude' => [
                    'custom'
                ]
            ]
        );

        $this->add_control(
            'tg_goal_sub_title',
            [
                'label' => esc_html__('Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Brandon A. Vela', 'tscore'),
                'placeholder' => esc_html__('Type Title Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tg_goal_description',
            [
                'label' => esc_html__('Description', 'tscore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Ui Designer', 'tscore'),
                'placeholder' => esc_html__('Type Goal description here', 'tscore'),
            ]
        );

        $this->end_controls_section();

        // Review group
        $this->start_controls_section(
            'review_list',
            [
                'label' => esc_html__( 'Review List', 'tscore' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,              
            ]
        );

        $repeater = new \Elementor\Repeater();


        $repeater->add_control(
            'reviewer_image',
            [
                'label' => esc_html__( 'Reviewer Image', 'tscore' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $repeater->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'reviewer_image_size',
                'default' => 'thumbnail',
                'exclude' => [
                    'custom'
                ]
            ]
        );

        $repeater->add_control(
            'reviewer_name', [
                'label' => esc_html__( 'Reviewer Name', 'tscore' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => tp_kses( 'Alberta Infantino' , 'tscore' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'reviewer_designation', [
                'label' => esc_html__( 'Reviewer Designation', 'tpcore' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'DEVELOPER' , 'tpcore' ),
                'label_block' => true,
            ]
        );

         $repeater->add_control(
            'review_content',
            [
                'label' => esc_html__( 'Review Content', 'tscore' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'rows' => 10,
                'default' => tp_kses( 'paradigms. Monotonectally extend open-sourcemvia competitive methods of empowerment dri revolutionize stand- business' , 'tscore' ),
                'placeholder' => esc_html__( 'Type your review content here', 'tscore' ),
            ]
        );       

        $this->add_control(
            'reviews_list',
            [
                'label' => esc_html__( 'Review List', 'tscore' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' =>  $repeater->get_controls(),
                'default' => [
                    [
                        'reviewer_name' => tp_kses( 'Alberta Infantino', 'tscore' ),
                    ],
                    [
                        'reviewer_name' => tp_kses( 'Hosain Al-Amin', 'tscore' ),
                    ],
                    [
                        'reviewer_name' => tp_kses( 'M.Kamrul Islam', 'tscore' ),
                    ],

                ],
                'title_field' => '{{{ reviewer_name }}}',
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
					'{{WRAPPER}} .cs_section_title' => 'text-transform: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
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
         
        <div class="testimonial-area style-two">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <?php if ( !empty($settings['tp_section_title_show']) ) : ?>
                        <div class="section-title text-center">
                            <?php if (!empty($settings['tg_sub_title'])) : ?>
                            <h5 class="section-sub-title"><?php echo tp_kses( $settings['tg_sub_title'] ); ?></h5>
                            <?php endif; ?>
                            <?php
                            if ( !empty($settings['tg_title']) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                    tag_escape( $settings['tg_title_tag'] ),
                                    $this->get_render_attribute_string( 'title_args' ),
                                    tp_kses( $settings['tg_title'] )
                                );
                            endif;
                        ?> 
                        </div>
                        <?php endif; ?> 
                    </div>
                    <div class="row">
                        <div class="testi_list owl-carousel">
                            <?php foreach ($settings['reviews_list'] as $item) :
                            if ( !empty($item['reviewer_image']['url']) ) {
                                $tg_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url( $item['reviewer_image']['id'], $item['reviewer_image_size_size']) : $item['reviewer_image']['url'];
                                $tg_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                            }
                              ?> 
                            <div class="col-lg-12 col-md-12">
                                <div class="testi-box">
                                    <div class="testi-single-box">
                                        <div class="testi-box-inner">
                                            <div class="testi-icon">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/testi1.png" alt="<?php print esc_attr__( 'image', 'tscore' );?>">
                                            </div>
                                            <div class="testi-content">
                                                <p class="testi-desc"><?php echo esc_html( $item['review_content'] ); ?></p>
                                                <ul class="testi-rating">
                                                    <li><i class="bi bi-star-fill"></i></li>
                                                    <li><i class="bi bi-star-fill"></i></li>
                                                    <li><i class="bi bi-star-fill"></i></li>
                                                    <li><i class="bi bi-star-fill"></i></li>
                                                    <li><i class="bi bi-star-fill"></i></li>
                                                </ul>
                                                <h3 class="testi-user-name"><?php echo tp_kses($item['reviewer_name']); ?><span><?php echo tp_kses($item['reviewer_designation']); ?></span></h3>
                                            </div>
                                        </div>
                                        <div class="testi-author">
                                            <img src="<?php echo esc_url($tg_reviewer_image); ?>" alt="<?php echo esc_url($tg_reviewer_image_alt); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php elseif ( $settings['ts_design_style']  == 'layout-3' ):
            $this->add_render_attribute('title_args', 'class', 'section-main-title');
             if ( !empty($settings['tg_image2']['url']) ) {
                $tg_image2 = !empty($settings['tg_image2']['id']) ? wp_get_attachment_image_url( $settings['tg_image2']['id'], $settings['tg_image_size2_size']) : $settings['tg_image2']['url'];
                $tg_image_alt2 = get_post_meta($settings["tg_image2"]["id"], "_wp_attachment_image_alt", true);
            }

             if ( !empty($settings['tg_bg']['url']) ) {
                $tg_bg_url = !empty($settings['tg_bg']['id']) ? wp_get_attachment_image_url( $settings['tg_bg']['id'], $settings['tg_bg_size_size']) : $settings['tg_bg']['url'];
                $tg_bg_alt = get_post_meta($settings["tg_bg"]["id"], "_wp_attachment_image_alt", true);
            }           

        ?>
        
            <div class="testimonial-area style-four" data-src="<?php echo esc_url($tg_bg_url); ?>">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5">
                            <?php if ( !empty($settings['tp_section_title_show']) ) : ?>
                            <div class="section-title text-left">
                                <?php if (!empty($settings['tg_sub_title'])) : ?>
                                <h6 class="section-sub-title"><?php echo tp_kses( $settings['tg_sub_title'] ); ?></h6>
                                <?php endif; ?>
                                <?php
                                if ( !empty($settings['tg_title']) ) :
                                    printf( '<%1$s %2$s>%3$s</%1$s>',
                                        tag_escape( $settings['tg_title_tag'] ),
                                        $this->get_render_attribute_string( 'title_args' ),
                                        tp_kses( $settings['tg_title'] )
                                    );
                                endif;
                            ?> 
                            <?php if ( !empty($settings['tg_description']) ) : ?>
                            <p><?php echo tp_kses( $settings['tg_description'] ); ?></p>
                            <?php endif; ?>
                            </div>
                            <?php endif; ?>
                            <div class="testi-thumb">
                                <img src="<?php echo esc_url($tg_image2); ?>" alt="<?php echo esc_url($tg_image_alt2); ?>">
                                <div class="testi-autor">
                                    <?php if (!empty($settings['tg_goal_sub_title'])) : ?>
                                    <h4 class="testi-user-name"><?php echo esc_html( $settings['tg_goal_sub_title'] ); ?>
                                    <?php if ( !empty($settings['tg_goal_description']) ) : ?>
                                        <span><?php echo tp_kses( $settings['tg_goal_description'] ); ?></span>
                                        <?php endif; ?>
                                    </h4>
                                    <?php endif; ?>
                                </div>
                                <div class="slide-shape">
                                    <div class="slide-shape-inner">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home-3/slide-shape.png" alt="<?php print esc_attr__( 'image', 'tscore' );?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="row">
                                <section class="splide">
                                    <div class="splide__track">
                                        <div class="splide__list">
                                       <?php foreach ($settings['reviews_list'] as $item) :
                                        if ( !empty($item['reviewer_image']['url']) ) {
                                            $tg_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url( $item['reviewer_image']['id'], $item['reviewer_image_size_size']) : $item['reviewer_image']['url'];
                                            $tg_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                                        }
                                          ?> 
                                            <div class="splide__slide">
                                                <div class="col-lg-12">
                                                    <div class="testi-box">
                                                        <div class="testimonial-single-box">
                                                            <div class="testi-user-rating">
                                                                <ul class="testi-rating">
                                                                    <li><i class="bi bi-star-fill"></i></li>
                                                                    <li><i class="bi bi-star-fill"></i></li>
                                                                    <li><i class="bi bi-star-fill"></i></li>
                                                                    <li><i class="bi bi-star-fill"></i></li>
                                                                    <li><i class="bi bi-star-fill"></i></li>
                                                                </ul>
                                                            </div>
                                                            <div class="testi-text">
                                                                <p class="testi-desc"><?php echo esc_html( $item['review_content'] ); ?>
                                                                </p>
                                                            </div>
                                                            <div class="testi-review-user">
                                                                <div class="testi-quote-icon">
                                                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home-3/testi-quote.png" alt="<?php print esc_attr__( 'image', 'tscore' );?>">
                                                                </div>
                                                                <h3><?php echo tp_kses($item['reviewer_name']); ?></h3>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>  
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ( $settings['ts_design_style']  == 'layout-4' ):
            $this->add_render_attribute('title_args', 'class', 'section-main-title');
        ?>

        <div class="testimonial-area style-three">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <?php if ( !empty($settings['tp_section_title_show']) ) : ?>
                        <div class="section-title text-center">
                            <?php if (!empty($settings['tg_sub_title'])) : ?>
                            <h5 class="section-sub-title"><?php echo tp_kses( $settings['tg_sub_title'] ); ?></h5>
                            <?php endif; ?>
                            <?php
                            if ( !empty($settings['tg_title']) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                    tag_escape( $settings['tg_title_tag'] ),
                                    $this->get_render_attribute_string( 'title_args' ),
                                    tp_kses( $settings['tg_title'] )
                                );
                            endif;
                        ?> 
                        </div>
                        <?php endif; ?> 
                    </div>
                    <div class="row">
                        <div class="testi_inner owl-carousel">
                            <?php foreach ($settings['reviews_list'] as $item) :
                            if ( !empty($item['reviewer_image']['url']) ) {
                                $tg_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url( $item['reviewer_image']['id'], $item['reviewer_image_size_size']) : $item['reviewer_image']['url'];
                                $tg_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                            }
                              ?> 
                            <div class="col-lg-12 col-md-12">
                                <div class="testi-box">
                                    <div class="testi-single-box">
                                        <div class="test-user-img">
                                            <img src="<?php echo esc_url($tg_reviewer_image); ?>" alt="<?php echo esc_url($tg_reviewer_image_alt); ?>">
                                        </div>
                                        <div class="testi-content">
                                            <div class="testi-icon">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/testi1.png" alt="<?php print esc_attr__( 'image', 'tscore' );?>">
                                            </div>
                                            <p class="testi-text"><?php echo esc_html( $item['review_content'] ); ?></p>
                                            <ul class="testi-rating">
                                                <li><i class="bi bi-star-fill"></i></li>
                                                <li><i class="bi bi-star-fill"></i></li>
                                                <li><i class="bi bi-star-fill"></i></li>
                                                <li><i class="bi bi-star-fill"></i></li>
                                                <li><i class="bi bi-star-fill"></i></li>
                                            </ul>
                                            <h3 class="testi-title"><?php echo tp_kses($item['reviewer_name']); ?><span><?php echo tp_kses($item['reviewer_designation']); ?></span></h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php else:  
            $this->add_render_attribute('title_args', 'class', 'section-main-title');     

            if ( !empty($settings['tg_bg']['url']) ) {
                $tg_bg_url = !empty($settings['tg_bg']['id']) ? wp_get_attachment_image_url( $settings['tg_bg']['id'], $settings['tg_bg_size_size']) : $settings['tg_bg']['url'];
                $tg_bg_alt = get_post_meta($settings["tg_bg"]["id"], "_wp_attachment_image_alt", true);
            }

         ?>
         
            <div class="testimonial-area" data-src="<?php echo esc_url($tg_bg_url); ?>">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <?php if ( !empty($settings['tp_section_title_show']) ) : ?>
                            <div class="section-title text-center">
                                <?php if (!empty($settings['tg_sub_title'])) : ?>
                                <h5 class="section-sub-title"><?php echo tp_kses( $settings['tg_sub_title'] ); ?></h5>
                                <?php endif; ?>
                                <?php
                                if ( !empty($settings['tg_title']) ) :
                                    printf( '<%1$s %2$s>%3$s</%1$s>',
                                        tag_escape( $settings['tg_title_tag'] ),
                                        $this->get_render_attribute_string( 'title_args' ),
                                        tp_kses( $settings['tg_title'] )
                                    );
                                endif;
                            ?> 
                            </div>
                            <?php endif; ?> 
                        </div>
                        <div class="row">
                            <div class="testi_list owl-carousel">
                                <?php foreach ($settings['reviews_list'] as $item) :
                                if ( !empty($item['reviewer_image']['url']) ) {
                                    $tg_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url( $item['reviewer_image']['id'], $item['reviewer_image_size_size']) : $item['reviewer_image']['url'];
                                    $tg_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                                }
                                  ?> 
                                <div class="col-lg-12 col-md-12">
                                    <div class="testi-box">
                                        <div class="testi-single-box">
                                            <div class="testi-icon">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/testi1.png" alt="<?php print esc_attr__( 'image', 'tscore' );?>">
                                            </div>
                                            <div class="testi-content">
                                                <p class="testi-text"><?php echo esc_html( $item['review_content'] ); ?></p>
                                                <ul class="testi-rating">
                                                    <li><i class="bi bi-star-fill"></i></li>
                                                    <li><i class="bi bi-star-fill"></i></li>
                                                    <li><i class="bi bi-star-fill"></i></li>
                                                    <li><i class="bi bi-star-fill"></i></li>
                                                    <li><i class="bi bi-star-fill"></i></li>
                                                </ul>
                                                <h3 class="testi-title"><?php echo tp_kses($item['reviewer_name']); ?><span><?php echo tp_kses($item['reviewer_designation']); ?></span></h3>
                                            </div>
                                        </div>
                                        <div class="testi-author">
                                            <img src="<?php echo esc_url($tg_reviewer_image); ?>" alt="<?php echo esc_url($tg_reviewer_image_alt); ?>">
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php endif; ?>


    <?php
	}
}

$widgets_manager->register( new TG_Testimonial() );