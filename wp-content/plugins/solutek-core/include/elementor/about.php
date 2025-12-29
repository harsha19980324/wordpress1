<?php
namespace TSCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Control_Media;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Solutek Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_About extends Widget_Base {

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
		return 'about';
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
		return __( 'About', 'tscore' );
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
                    'ts_design_style' => ['layout-2','layout-3']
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

        // _tg_image
        $this->start_controls_section(
            '_tg_image_section01',
            [
                'label' => esc_html__('Main Image', 'tscore'),                 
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

        $this->add_control(
            'tg_image_sub_title',
            [
                'label' => esc_html__('Sub Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('BEST IT SOLUTION', 'tscore'),
                'placeholder' => esc_html__('Type Sub Title Text', 'tscore'),
                'label_block' => true,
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
                'default' => esc_html__('SOLUTEK COMPANY', 'tscore'),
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
                'default' => tp_kses('Essential IT Solutions For<br> Modern <span>Businesses.</span>', 'tscore'),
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
                'default' => esc_html__('Monotonectally repurpose maintainable infrastruct whereas solutek in fermentum quis tempo sapien maximus design.', 'tscore'),
                'placeholder' => esc_html__('Type Goal description here', 'tscore'),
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

        // tg_award_section
        $this->start_controls_section(
            'tg_award_section',
            [
                'label' => esc_html__('List', 'tscore'),
                'condition' => [
                    'ts_design_style' => ['layout-2','layout-3','layout-4']
                ] 
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'tg_award_title',
            [
                'label' => esc_html__('Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('UI/UX design of the month', 'tscore'),
                'placeholder' => esc_html__('Enter Title Text', 'tscore'),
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
                        'tg_award_title' => esc_html__('Website & Mobile application design & Development', 'tscore'),
                    ],
                    [
                        'tg_award_title' => esc_html__('Professional User Experince & Interface researching', 'tscore'),
                    ],                                      
                ]
            ]
        );

        $this->end_controls_section();
        
        // _tg_image
		$this->start_controls_section(
            '_tg_image_section',
            [
                'label' => esc_html__('Image with Content', 'tscore'),               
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
                'default' => esc_html__('Cloud Based Solution', 'tscore'),
                'placeholder' => esc_html__('Type Title Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tg_goal_description',
            [
                'label' => esc_html__('Description', 'tscore'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Monotonectally repurpose maintainable infrastruct whereas solutek in fermentum quis tempo sapien maximus design.', 'tscore'),
                'placeholder' => esc_html__('Type Goal description here', 'tscore'),
            ]
        );

        $this->end_controls_section();

        // _tg_image
        $this->start_controls_section(
            '_tg_image_section2',
            [
                'label' => esc_html__('Image with Title', 'tscore'),    
                'condition' => [
                    'ts_design_style' => ['layout-3']
                ]                            
            ]
        );

        $this->add_control(
            'tg_image3',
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
                'name' => 'tg_image_size3',
                'default' => 'full',
                'exclude' => [
                    'custom'
                ]
            ]
        );

        $this->add_control(
            'tg_goal_sub_title2',
            [
                'label' => esc_html__('Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Cloud Based Solution', 'tscore'),
                'placeholder' => esc_html__('Type Title Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();


        // tg_btn_button_group
        $this->start_controls_section(
            'tg_btn_button_group',
            [
                'label' => esc_html__('Button', 'tscore'),               
            ]
        );

        $this->add_control(
            'tg_btn_button_show',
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
                    'tg_btn_button_show' => 'yes'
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
                    'tg_btn_button_show' => 'yes'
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
                    'tg_btn_button_show' => 'yes'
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
                    'tg_btn_button_show' => 'yes'
                ]
            ]
        );

        $this->end_controls_section();

        // _tg_video
        $this->start_controls_section(
            '_tg_video_url',
            [
                'label' => esc_html__('Video', 'tscore'),
                 'condition' => [
                    'ts_design_style' => ['layout-4']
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
            if ( !empty($settings['tg_image']['url']) ) {
                $tg_image = !empty($settings['tg_image']['id']) ? wp_get_attachment_image_url( $settings['tg_image']['id'], $settings['tg_image_size_size']) : $settings['tg_image']['url'];
                $tg_image_alt = get_post_meta($settings["tg_image"]["id"], "_wp_attachment_image_alt", true);
            }

             if ( !empty($settings['tg_image2']['url']) ) {
                $tg_image2 = !empty($settings['tg_image2']['id']) ? wp_get_attachment_image_url( $settings['tg_image2']['id'], $settings['tg_image_size2_size']) : $settings['tg_image2']['url'];
                $tg_image_alt2 = get_post_meta($settings["tg_image2"]["id"], "_wp_attachment_image_alt", true);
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

            if ( !empty($settings['tg_bg']['url']) ) {
                $tg_bg_url = !empty($settings['tg_bg']['id']) ? wp_get_attachment_image_url( $settings['tg_bg']['id'], $settings['tg_bg_size_size']) : $settings['tg_bg']['url'];
                $tg_bg_alt = get_post_meta($settings["tg_bg"]["id"], "_wp_attachment_image_alt", true);
            }

        ?>

        <div class="about-area style-two" data-src="<?php echo esc_url($tg_bg_url); ?>">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="about-thumbail">
                            <div class="about-thumb">
                                <img src="<?php echo esc_url($tg_image); ?>" alt="<?php echo esc_url($tg_image_alt); ?>"> 
                            </div>
                            <div class="about-shape">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home-two/about-shape.png" alt="<?php print esc_attr__( 'about1', 'tscore' );?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-section-content">

                       <?php if( !empty($settings['tg_section_title_show']) ) : ?>
                        <div class="section-title text-left">
                            <?php if (!empty($settings['tg_sub_title'])) : ?>
                            <h5 class="section-sub-title"><?php echo esc_html( $settings['tg_sub_title'] ); ?></h5>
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
                            <p class="section-title-descr"><?php echo tp_kses( $settings['tg_description'] ); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                            <div class="about-list-item">
                                <ul>
                                <?php foreach( $settings['tg_award_items'] as $item ) :  ?>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/assets/images/home-two/about-icon2.png" alt="<?php print esc_attr__( 'icon', 'tscore' );?>"><?php echo tp_kses( $item['tg_award_title'] ) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="solutek-btn">
                                <a <?php echo $this->get_render_attribute_string( 'tg-button-arg' ); ?> ><?php echo $settings['tg_btn_text']; ?></a>
                            </div>
                            <div class="about-contact-box">
                                <div class="call-box">
                                    <div class="about-contact">
                                        <img src="<?php echo esc_url($tg_image2); ?>" alt="<?php echo esc_url($tg_image_alt2); ?>">
                                    </div>
                                    <div class="about-contact-content">
                                        <?php if (!empty($settings['tg_goal_sub_title'])) : ?>
                                        <h4><?php echo esc_html( $settings['tg_goal_sub_title'] ); ?></h4>
                                        <?php endif; ?>    
                                        <?php if ( !empty($settings['tg_goal_description']) ) : ?>                                    
                                        <p><?php echo tp_kses( $settings['tg_goal_description'] ); ?></p>
                                        <?php endif; ?>  
                                    </div>
                                </div>
                           </div>
                        </div>  
                    </div>
                </div>
            </div>
        </div>

         <?php elseif ( $settings['ts_design_style']  == 'layout-3' ):
            $this->add_render_attribute('title_args', 'class', 'section-main-title');

            if ( !empty($settings['tg_image']['url']) ) {
                $tg_image = !empty($settings['tg_image']['id']) ? wp_get_attachment_image_url( $settings['tg_image']['id'], $settings['tg_image_size_size']) : $settings['tg_image']['url'];
                $tg_image_alt = get_post_meta($settings["tg_image"]["id"], "_wp_attachment_image_alt", true);
            }

             if ( !empty($settings['tg_image2']['url']) ) {
                $tg_image2 = !empty($settings['tg_image2']['id']) ? wp_get_attachment_image_url( $settings['tg_image2']['id'], $settings['tg_image_size2_size']) : $settings['tg_image2']['url'];
                $tg_image_alt2 = get_post_meta($settings["tg_image2"]["id"], "_wp_attachment_image_alt", true);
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

            if ( !empty($settings['tg_bg']['url']) ) {
                $tg_bg_url = !empty($settings['tg_bg']['id']) ? wp_get_attachment_image_url( $settings['tg_bg']['id'], $settings['tg_bg_size_size']) : $settings['tg_bg']['url'];
                $tg_bg_alt = get_post_meta($settings["tg_bg"]["id"], "_wp_attachment_image_alt", true);
            }

              if ( !empty($settings['tg_image3']['url']) ) {
                $tg_image3 = !empty($settings['tg_image3']['id']) ? wp_get_attachment_image_url( $settings['tg_image3']['id'], $settings['tg_image_size3_size']) : $settings['tg_image3']['url'];
                $tg_image_alt3 = get_post_meta($settings["tg_image3"]["id"], "_wp_attachment_image_alt", true);
            }             

         ?>

        <div class="about-section" data-src="<?php echo esc_url($tg_bg_url); ?>">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-lg-6">
                        <div class="about-thumb">
                            <img src="<?php echo esc_url($tg_image); ?>" alt="<?php echo esc_url($tg_image_alt); ?>">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-contact">
                          <?php if( !empty($settings['tg_section_title_show']) ) : ?>
                            <div class="section-title text-left">
                                <?php if (!empty($settings['tg_sub_title'])) : ?>
                                <h5 class="section-sub-title"><?php echo esc_html( $settings['tg_sub_title'] ); ?></h5>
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
                                <p class="section-title-descr"><?php echo tp_kses( $settings['tg_description'] ); ?></p>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>

                            <div class="about-box-item">
                                <div class="about-box d-flex align-items-center">
                                    <div class="about-icon">
                                        <img src="<?php echo esc_url($tg_image2); ?>" alt="<?php echo esc_url($tg_image_alt2); ?>">
                                    </div>
                                    <?php if (!empty($settings['tg_goal_sub_title'])) : ?>
                                    <div class="about-tiltle">
                                        <h3><?php echo esc_html( $settings['tg_goal_sub_title'] ); ?></h3>
                                    </div>
                                    <?php endif; ?> 

                                </div>
                                <div class="about-box d-flex align-items-center">
                                    <div class="about-icon">
                                        <img src="<?php echo esc_url($tg_image3); ?>" alt="<?php echo esc_url($tg_image_alt3); ?>">
                                    </div>
                                    <div class="about-tiltle">
                                        <h3><?php echo esc_html( $settings['tg_goal_sub_title2'] ); ?></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="about-item-list">
                                <ul>
                                    <?php foreach( $settings['tg_award_items'] as $item ) :  ?>
                                    <li><?php echo tp_kses( $item['tg_award_title'] ) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="solutek-btn">
                                <a <?php echo $this->get_render_attribute_string( 'tg-button-arg' ); ?> ><?php echo $settings['tg_btn_text']; ?>
                                    <div class="solutek-hover-btn hover-bx"></div>
                                    <div class="solutek-hover-btn hover-bx2"></div>
                                    <div class="solutek-hover-btn hover-bx3"></div>
                                    <div class="solutek-hover-btn hover-bx4"></div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

         <?php elseif ( $settings['ts_design_style']  == 'layout-4' ):
            $this->add_render_attribute('title_args', 'class', 'section-main-title');

            if ( !empty($settings['tg_image']['url']) ) {
                $tg_image = !empty($settings['tg_image']['id']) ? wp_get_attachment_image_url( $settings['tg_image']['id'], $settings['tg_image_size_size']) : $settings['tg_image']['url'];
                $tg_image_alt = get_post_meta($settings["tg_image"]["id"], "_wp_attachment_image_alt", true);
            }

             if ( !empty($settings['tg_image2']['url']) ) {
                $tg_image2 = !empty($settings['tg_image2']['id']) ? wp_get_attachment_image_url( $settings['tg_image2']['id'], $settings['tg_image_size2_size']) : $settings['tg_image2']['url'];
                $tg_image_alt2 = get_post_meta($settings["tg_image2"]["id"], "_wp_attachment_image_alt", true);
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

         ?>

        <div class="about-us-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">

                      <?php if( !empty($settings['tg_section_title_show']) ) : ?>
                        <div class="section-title text-left">
                            <?php if (!empty($settings['tg_sub_title'])) : ?>
                            <h5 class="section-sub-title"><?php echo esc_html( $settings['tg_sub_title'] ); ?></h5>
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
                            <p class="section-title-descr"><?php echo tp_kses( $settings['tg_description'] ); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <div class="about-us-content">
                            <div class="about-us-list">
                                <ul>
                                    <?php foreach( $settings['tg_award_items'] as $item ) :  ?>
                                    <li><span><?php echo tp_kses( $item['tg_award_title'] ) ?></span></li>
                                     <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="solutek-btn">
                                <a <?php echo $this->get_render_attribute_string( 'tg-button-arg' ); ?> ><?php echo $settings['tg_btn_text']; ?>
                                    <div class="solutek-hover-btn hover-bx"></div>
                                    <div class="solutek-hover-btn hover-bx2"></div>
                                    <div class="solutek-hover-btn hover-bx3"></div>
                                    <div class="solutek-hover-btn hover-bx4"></div>
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6">
                                <div class="single-counter-box">
                                    <div class="counter-icon">
                                        <img src="<?php echo esc_url($tg_image2); ?>" alt="<?php echo esc_url($tg_image_alt2); ?>">
                                    </div>
                                    <div class="counter-content">
                                        <?php if (!empty($settings['tg_goal_description'])) : ?>
                                        <h4 class="counter"><?php echo tp_kses( $settings['tg_goal_description'] ); ?></h4>
                                        <?php endif; ?>
                                        <span class="plus-color-area"><?php print esc_html__( '+', 'tscore' );?></span>
                                        <?php if (!empty($settings['tg_goal_sub_title'])) : ?>
                                        <p><?php echo esc_html( $settings['tg_goal_sub_title'] ); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-us-thumb">
                            <div class="about-us-img">
                                <img src="<?php echo esc_url($tg_image); ?>" alt="<?php echo esc_url($tg_image_alt); ?>">
                            </div>
                            <?php if ( !empty($settings['tp_video_url_show']) ) : ?>
                            <div class="about-us-video-icon">   
                                <a class="video-vemo-icon venobox vbox-item" data-vbtype="youtube" data-autoplay="true" href="<?php echo esc_url($settings['tg_video_link']['url']); ?>"><i class="bi bi-play"></i><span>WATCH VIDEO</span></a>
                            </div>
                            <?php endif; ?>
                            <div class="about-us-shape">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/inner/us-shape.png" alt="<?php print esc_attr__( 'shape', 'tscore' );?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="about2-us-shape">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/inner/about-us-sh.png" alt="<?php print esc_attr__( 'shape', 'tscore' );?>">
                </div>
                <div class="about-us-shape2">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/inner/about-us-she.png" alt="<?php print esc_attr__( 'shape', 'tscore' );?>">
                </div>
            </div>
        </div>

        <?php else:

            if ( !empty($settings['tg_image']['url']) ) {
                $tg_image = !empty($settings['tg_image']['id']) ? wp_get_attachment_image_url( $settings['tg_image']['id'], $settings['tg_image_size_size']) : $settings['tg_image']['url'];
                $tg_image_alt = get_post_meta($settings["tg_image"]["id"], "_wp_attachment_image_alt", true);
            }

             if ( !empty($settings['tg_image2']['url']) ) {
                $tg_image2 = !empty($settings['tg_image2']['id']) ? wp_get_attachment_image_url( $settings['tg_image2']['id'], $settings['tg_image_size2_size']) : $settings['tg_image2']['url'];
                $tg_image_alt2 = get_post_meta($settings["tg_image2"]["id"], "_wp_attachment_image_alt", true);
            }           

            $this->add_render_attribute('title_args', 'class', 'section-main-title');

            // Link
            if ('2' == $settings['tg_btn_link_type']) {
                $this->add_render_attribute('tg-button-arg', 'href', get_permalink($settings['tg_btn_page_link']));
                $this->add_render_attribute('tg-button-arg', 'target', '_self');
                $this->add_render_attribute('tg-button-arg', 'rel', 'nofollow');
                $this->add_render_attribute('tg-button-arg', 'class', 'cs_btn');
            } else {
                if ( ! empty( $settings['tg_btn_link']['url'] ) ) {
                    $this->add_link_attributes( 'tg-button-arg', $settings['tg_btn_link'] );
                    $this->add_render_attribute('tg-button-arg', 'class', 'cs_btn');
                }
            }

         ?>

        <div class="about-area">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-lg-6">
                        <div class="about-thumb">
                            <img src="<?php echo esc_url($tg_image); ?>" alt="<?php echo esc_url($tg_image_alt); ?>">
                            <div class="about-shape">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about1.png" alt="<?php print esc_attr__( 'about1', 'solutek' );?>">
                            </div>
                            <h4 class="about-title"><?php echo esc_html( $settings['tg_image_sub_title'] ); ?></h4>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <?php if( !empty($settings['tg_section_title_show']) ) : ?>
                        <div class="section-title text-left">
                            <?php if (!empty($settings['tg_sub_title'])) : ?>
                            <h5 class="section-sub-title"><?php echo esc_html( $settings['tg_sub_title'] ); ?></h5>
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
                            <p class="section-title-descr"><?php echo tp_kses( $settings['tg_description'] ); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        <div class="about-box d-flex align-items-center">
                            <div class="about-icon">
                                <img src="<?php echo esc_url($tg_image2); ?>" alt="<?php echo esc_url($tg_image_alt2); ?>">
                            </div>
                            <div class="about-tiltle">
                                <?php if (!empty($settings['tg_goal_sub_title'])) : ?>
                                <h3><?php echo esc_html( $settings['tg_goal_sub_title'] ); ?></h3>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if ( !empty($settings['tg_goal_description']) ) : ?>
                        <div class="about-text">
                            <p><?php echo tp_kses( $settings['tg_goal_description'] ); ?></p>
                        </div>
                        <?php endif; ?>
                        <div class="solutek-btn">
                            <a <?php echo $this->get_render_attribute_string( 'tg-button-arg' ); ?> ><?php echo $settings['tg_btn_text']; ?>
                                <div class="solutek-hover-btn hover-bx"></div>
                                <div class="solutek-hover-btn hover-bx2"></div>
                                <div class="solutek-hover-btn hover-bx3"></div>
                                <div class="solutek-hover-btn hover-bx4"></div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php endif; ?>

    <?php
	}
}

$widgets_manager->register( new TP_About() );