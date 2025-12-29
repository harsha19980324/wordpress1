<?php
namespace TSCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Background;
use \Elementor\Control_Media;
use \Elementor\Utils;
use \Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Multim Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TG_Hero_Banner extends Widget_Base {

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
		return 'hero-banner';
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
		return __( 'Hero Banner', 'tscore' );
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
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();

        // _tg_image
        $this->start_controls_section(
            '_tg_bg_section',
            [
                'label' => esc_html__('Section Background', 'tscore'),
                  'condition' => [
                    'ts_design_style' => ['layout-2','layout-1']
                ]                 
            ]
        );

        $this->add_control(
            'tg_bg',
            [
                'label' => esc_html__( 'Choose Background Image', 'tscore' ),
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
                  'condition' => [
                    'ts_design_style!' => ['layout-3']
                ]                                              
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
                'default' => esc_html__('SOLUTEK IT SERVICES', 'tscore'),
                'placeholder' => esc_html__('Type Sub Title Text', 'tscore'),
                'label_block' => true,
                  'condition' => [
                    'ts_design_style' => ['layout-1','layout-2']
                ]                 
            ]
        );        

        $this->add_control(
            'tg_title',
            [
                'label' => esc_html__('Title', 'tscore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => tp_kses('The Beauty Behind<br>IT Services.', 'tscore'),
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
                'default' => tp_kses('Where your interests international networks intersect provid
                            custom software solutions for any value software.', 'tscore'),
                'placeholder' => esc_html__('Type section description here', 'tscore'),
                  'condition' => [
                    'ts_design_style' => ['layout-1','layout-2']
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

 
        // tg_btn_button_group
        $this->start_controls_section(
            'tg_btn_button_group',
            [
                'label' => esc_html__('Button', 'tscore'),
                 'condition' => [
                    'ts_design_style' => ['layout-1','layout-2']
                ]                   
            ]
        );

        $this->add_control(
            'tg_button_show',
            [
                'label' => esc_html__( 'Show Button', 'tscore' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'tscore' ),
                'label_off' => esc_html__( 'Hide', 'tscore' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'tg_btn_text',
            [
                'label' => esc_html__('Button Text', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('EXPLORE MORE', 'tscore'),
                'title' => esc_html__('Enter button text', 'tscore'),
                'label_block' => true,
                'condition' => [
                    'tg_button_show' => 'yes'
                ],
            ]
        );

        $this->add_control(
            'tg_btn_link_type',
            [
                'label' => esc_html__('Button Link Type', 'tscore'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1' => 'Custom Link',
                    '2' => 'Internal Page',
                ],
                'default' => '1',
                'label_block' => true,
                'condition' => [
                    'tg_button_show' => 'yes'
                ],
            ]
        );
        $this->add_control(
            'tg_btn_link',
            [
                'label' => esc_html__('Button link', 'tscore'),
                'type' => Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('https://your-link.com', 'tscore'),
                'show_external' => false,
                'default' => [
                    'url' => '#',
                    'is_external' => true,
                    'nofollow' => true,
                    'custom_attributes' => '',
                ],
                'condition' => [
                    'tg_btn_link_type' => '1',
                    'tg_button_show' => 'yes'
                ],
                'label_block' => true,
            ]
        );
        $this->add_control(
            'tg_btn_page_link',
            [
                'label' => esc_html__('Select Button Page', 'tscore'),
                'type' => Controls_Manager::SELECT2,
                'label_block' => true,
                'options' => tp_get_all_pages(),
                'condition' => [
                    'tg_btn_link_type' => '2',
                    'tg_button_show' => 'yes'
                ]
            ]
        );
        $this->end_controls_section();


        // _tg_image
        $this->start_controls_section(
            '_tg_image',
            [
                'label' => esc_html__('Main Image', 'tscore'),
                 'condition' => [
                    'ts_design_style' => ['layout-1','layout-2']
                ]                 
            ]
        );

        $this->add_control(
            'tg_image',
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
                'name' => 'tg_image_size',
                'default' => 'full',
                'exclude' => [
                    'custom'
                ]
            ]
        );

        $this->end_controls_section();

        // _tg_image
        $this->start_controls_section(
            '_tg_image2',
            [
                'label' => esc_html__('Review Image', 'tscore'),
                 'condition' => [
                    'ts_design_style' => ['layout-2']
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

        $this->end_controls_section();

        // _tg_video
        $this->start_controls_section(
            '_tg_video_url',
            [
                'label' => esc_html__('Video Url', 'tscore'),
                 'condition' => [
                    'ts_design_style' => ['layout-1','layout-2']
                ]                              
            ]
        );

        $this->add_control(
            'tp_video_url_show',
            [
                'label' => esc_html__( 'Video Link Url', 'tscore' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'tscore' ),
                'label_off' => esc_html__( 'Hide', 'tscore' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'tg_video_link',
            [
                'label' => esc_html__('Video link Url', 'tscore'),
                'type' => Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('PLease Youtube Embed Video Link', 'tscore'),
                'show_external' => false,
                'default' => [
                    'url' => 'https://www.youtube.com/embed/VcaAVWtP48A',
                    'is_external' => true,
                    'nofollow' => true,
                    'custom_attributes' => '',
                ],
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // tg_award_section
        $this->start_controls_section(
            'tg_award_section1',
            [
                'label' => esc_html__('Slider List', 'tscore'),
                 'condition' => [
                    'ts_design_style' => ['layout-3']
                ]                  
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'reviewer_image',
            [
                'label' => esc_html__( 'Image', 'tscore' ),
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
            'tg_award_name',
            [
                'label' => esc_html__('Sub Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('BEST IT SOLUTION PROVIDER', 'tscore'),
                'placeholder' => esc_html__('Enter Award Name', 'tscore'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'tg_award_title',
            [
                'label' => esc_html__('Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('Elevate Your <span>Business</span> with IT Excellence', 'tscore'),
                'placeholder' => esc_html__('Enter Title Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'tg_award_list',
            [
                'label' => esc_html__('Content', 'tscore'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => tp_kses('We have been operating for over a decade prvid have beens', 'tscore'),
                'placeholder' => esc_html__('Enter Your Award Content', 'tscore'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'tg_button_text',
            [
                'label' => esc_html__('Button Name', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Get Started', 'tpcore'),
                'placeholder' => esc_html__('Type Button Name', 'tpcore'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'tg_button_url',
            [
                'label' => esc_html__('Button Url', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('#', 'tpcore'),
                'placeholder' => esc_html__('Type Button link', 'tpcore'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'reviewer_image2',
            [
                'label' => esc_html__( 'Button Right Image', 'tscore' ),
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
                'name' => 'reviewer_image_size2',
                'default' => 'thumbnail',
                'exclude' => [
                    'custom'
                ]
            ]
        );

        $repeater->add_control(
            'tg_button_text2',
            [
                'label' => esc_html__('Button Right Text', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('<span>MEET</span>Our Experts', 'tpcore'),
                'placeholder' => esc_html__('Type Button Name', 'tpcore'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'tg_button_url2',
            [
                'label' => esc_html__('Button Right Url', 'tpcore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('#', 'tpcore'),
                'placeholder' => esc_html__('Type Button link', 'tpcore'),
                'label_block' => true,
            ]
        );        

        $this->add_control(
            'tg_award_items',
            [
                'show_label' => false,
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => esc_html__( 'Items', 'tscore' ),
                'default' => [
                    [
                        'tg_award_title' => tp_kses('Elevate Your <span>Business</span> with IT Excellence', 'tscore'),
                    ],
                    [
                        'tg_award_title' => tp_kses('Elevate Your <span>Business</span> with IT Excellence', 'tscore'),
                    ],                                       
                ]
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
					'{{WRAPPER}} .cs_hero_title' => 'text-transform: {{VALUE}};',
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

            if ( !empty($settings['tg_image']['url']) ) {
                $tg_image = !empty($settings['tg_image']['id']) ? wp_get_attachment_image_url( $settings['tg_image']['id'], $settings['tg_image_size_size']) : $settings['tg_image']['url'];
                $tg_image_alt = get_post_meta($settings["tg_image"]["id"], "_wp_attachment_image_alt", true);
            }

            if ( !empty($settings['tg_bg']['url']) ) {
                $tg_bg_url = !empty($settings['tg_bg']['id']) ? wp_get_attachment_image_url( $settings['tg_bg']['id'], $settings['tg_bg_size_size']) : $settings['tg_bg']['url'];
                $tg_bg_alt = get_post_meta($settings["tg_bg"]["id"], "_wp_attachment_image_alt", true);
            }

             // Link
            if ('2' == $settings['tg_btn_link_type']) {
                $this->add_render_attribute('tg-button-arg', 'href', get_permalink($settings['tg_btn_page_link']));
                $this->add_render_attribute('tg-button-arg', 'target', '_self');
                $this->add_render_attribute('tg-button-arg', 'rel', 'nofollow');
                $this->add_render_attribute('tg-button-arg', 'class', 'btn-2');
            } else {
                if ( ! empty( $settings['tg_btn_link']['url'] ) ) {
                    $this->add_link_attributes( 'tg-button-arg', $settings['tg_btn_link'] );
                    $this->add_render_attribute('tg-button-arg', 'class', 'btn-2');
                }
            } 

            if ( !empty($settings['tg_image2']['url']) ) {
                $tg_image2 = !empty($settings['tg_image2']['id']) ? wp_get_attachment_image_url( $settings['tg_image2']['id'], $settings['tg_image_size2_size']) : $settings['tg_image2']['url'];
                $tg_image_alt2 = get_post_meta($settings["tg_image2"]["id"], "_wp_attachment_image_alt", true);
            }                      

		?>

        <div class="hero-area style-two d-flex align-items-center" data-src="<?php echo esc_url($tg_bg_url); ?>">
            <div class="container">
                <div class="row hero align-items-center">
                    <div class="col-lg-6">
                        <div class="hero-contant">
                            <?php if (!empty($settings['tg_sub_title'])) : ?>
                            <h5><?php echo tp_kses( $settings['tg_sub_title'] ); ?></h5>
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
                            <div class="solutek-btn">
                                <a <?php echo $this->get_render_attribute_string( 'tg-button-arg' ); ?>><?php echo $settings['tg_btn_text']; ?></a>
                            </div>
                            <div class="hero-btn-shape bounce-animate-3">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home-two/hero-btn-shape.png" alt="shape">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-thumb hero-thumb-2">
                            <?php if (!empty( $settings['tg_image']['url'] )) : ?>
                                <img src="<?php echo esc_url($tg_image); ?>" alt="<?php echo esc_url($tg_image_alt); ?>">
                            <?php endif; ?>
                            <?php if (!empty( $settings['tg_image2']['url'] )) : ?>
                            <div class="hero-thumb-shape bounce-animate-3 hero-thumb-shape-03">
                                <img src="<?php echo esc_url($tg_image2); ?>" alt="<?php echo esc_url($tg_image_alt2); ?>">
                            </div>
                            <?php endif; ?>
                            <div class="hero-thumb-shape2 rotateme">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home-two/border-shape.png" alt="shape">
                            </div>
                            <?php if ( !empty($settings['tp_video_url_show']) ) : ?>
                            <div class="hero-video-icon">   
                                <a class="video-vemo-icon venobox vbox-item" data-vbtype="youtube" data-autoplay="true" href="<?php echo esc_url($settings['tg_video_link']['url']); ?>"><i class="bi bi-play"></i></a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <?php elseif ( $settings['ts_design_style']  == 'layout-3' ): ?>
         

        <div class="hero-active owl-carousel">

            <?php foreach( $settings['tg_award_items'] as $item ) :

            if ( !empty($item['reviewer_image']['url']) ) {
                $tg_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url( $item['reviewer_image']['id'], $item['reviewer_image_size_size']) : $item['reviewer_image']['url'];
                $tg_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
            }
            if ( !empty($item['reviewer_image2']['url']) ) {
                $tg_reviewer_image2 = !empty($item['reviewer_image2']['id']) ? wp_get_attachment_image_url( $item['reviewer_image2']['id'], $item['reviewer_image_size2_size']) : $item['reviewer_image2']['url'];
                $tg_reviewer_image_alt2 = get_post_meta($item["reviewer_image2"]["id"], "_wp_attachment_image_alt", true);
            }

             ?>

            <div class="hero-area style-three d-flex align-items-center">
                <div class="container">
                    <div class="row hero align-items-center">
                        <div class="col-lg-5 col-md-7">
                            <div class="hero-contant">
                                <h6><?php echo tp_kses( $item['tg_award_name'] ) ?></h6>
                                <h1><?php echo tp_kses( $item['tg_award_title'] ) ?></h1>
                                <p><?php echo tp_kses( $item['tg_award_list'] ) ?></p>
                                <?php if ( !empty($item['tg_button_text']) ) : ?>
                                <div class="solutek-btn">
                                    <a href="<?php echo esc_url( $item['tg_button_url'] ) ?>" class="btn-2"><?php echo tp_kses( $item['tg_button_text'] ) ?></a>
                                </div>
                                 <?php endif; ?> 
                                <?php if ( !empty($item['tg_button_text2']) ) : ?>
                                <div class="hero-btn-3">
                                    <div class="hero-btn-profile">
                                        <img src="<?php echo esc_url($tg_reviewer_image2); ?>" alt="<?php echo esc_url($tg_reviewer_image_alt2); ?>">
                                        <a href="<?php echo esc_url( $item['tg_button_url2'] ) ?>"><?php echo tp_kses( $item['tg_button_text2'] ) ?></a>
                                    </div>
                                </div>
                                <?php endif; ?> 
                                <div class="hero-left-shape">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home-3/hero-geo.png" alt="shape">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7 col-md-5">
                            <div class="hero-thumb-3">
                                <div class="hero-img hero-thumb-three">
                                    <img src="<?php echo esc_url($tg_reviewer_image); ?>" alt="<?php echo esc_url($tg_reviewer_image_alt); ?>">
                                </div>
                                <div class="hero-thumb-shape">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home-3/hero-rs.png" alt="shpae">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        </div>


        <?php else:

            if ( !empty($settings['tg_image']['url']) ) {
                $tg_image = !empty($settings['tg_image']['id']) ? wp_get_attachment_image_url( $settings['tg_image']['id'], $settings['tg_image_size_size']) : $settings['tg_image']['url'];
                $tg_image_alt = get_post_meta($settings["tg_image"]["id"], "_wp_attachment_image_alt", true);
            }

            if ( !empty($settings['tg_bg']['url']) ) {
                $tg_bg_url = !empty($settings['tg_bg']['id']) ? wp_get_attachment_image_url( $settings['tg_bg']['id'], $settings['tg_bg_size_size']) : $settings['tg_bg']['url'];
                $tg_bg_alt = get_post_meta($settings["tg_bg"]["id"], "_wp_attachment_image_alt", true);
            }

            // Link
            if ('2' == $settings['tg_btn_link_type']) {
                $this->add_render_attribute('tg-button-arg', 'href', get_permalink($settings['tg_btn_page_link']));
                $this->add_render_attribute('tg-button-arg', 'target', '_self');
                $this->add_render_attribute('tg-button-arg', 'rel', 'nofollow');
                $this->add_render_attribute('tg-button-arg', 'class', 'cs_btn cs_style_1 cs_btn_accent');
            } else {
                if ( ! empty( $settings['tg_btn_link']['url'] ) ) {
                    $this->add_link_attributes( 'tg-button-arg', $settings['tg_btn_link'] );
                    $this->add_render_attribute('tg-button-arg', 'class', 'cs_btn cs_style_1 cs_btn_accent');
                }
            }

         ?>

        <div class="hero-area d-flex align-items-center" data-src="<?php echo esc_url($tg_bg_url); ?>">
            <div class="container">
                <div class="row hero align-items-center">
                    <?php if ( !empty($settings['tp_section_title_show']) ) : ?>
                    <div class="col-lg-6">
                        <div class="hero-contant">
                            <?php if (!empty($settings['tg_sub_title'])) : ?>
                            <h5><?php echo tp_kses( $settings['tg_sub_title'] ); ?></h5>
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
                            <div class="solutek-btn">
                                <a <?php echo $this->get_render_attribute_string( 'tg-button-arg' ); ?>><?php echo $settings['tg_btn_text']; ?> 
                                    <div class="solutek-hover-btn hover-bx"></div>
                                    <div class="solutek-hover-btn hover-bx2"></div>
                                    <div class="solutek-hover-btn hover-bx3"></div>
                                    <div class="solutek-hover-btn hover-bx4"></div>
                                </a>
                            </div>
                            <?php if ( !empty($settings['tp_video_url_show']) ) : ?>
                            <div class="hero-video-icon">   
                                <a class="video-vemo-icon venobox vbox-item" data-vbtype="youtube" data-autoplay="true" href="<?php echo esc_url($settings['tg_video_link']['url']); ?>"><i class="bi bi-play"></i><span><?php print esc_html__( 'WATCH VIDEO', 'tscore' );?></span></a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                     <?php endif; ?>
                    <?php if (!empty( $settings['tg_image']['url'] )) : ?>
                    <div class="col-lg-6">
                        <div class="hero-thumb">
                            <img src="<?php echo esc_url($tg_image); ?>" alt="<?php echo esc_url($tg_image_alt); ?>">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php endif; ?>

    <?php
	}

}

$widgets_manager->register( new TG_Hero_Banner() );