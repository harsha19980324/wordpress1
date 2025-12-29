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
 * Arino Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TG_SERVICE_DETAILS extends Widget_Base {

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
		return 'service-details';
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
		return __( 'Service Detail', 'tscore' );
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


        // _tg_image
        $this->start_controls_section(
            '_tg_image_section',
            [
                'label' => esc_html__('Image', 'tscore'),                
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


        // tg_section_title
        $this->start_controls_section(
            'tg_section_title',
            [
                'label' => esc_html__('Tilte & Content', 'tscore'),
            ]
        );

        $this->add_control(
            'tg_sub_title',
            [
                'label' => esc_html__('Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('Best Solutions for App Development', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tg_description01',
            [
                'label' => esc_html__('Description', 'tscore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => tp_kses('Alternative innovation to ethical network environmental whiteboard methods empowerment. Dramatically architect go forward opportunities before user-centric partnerships. Credibly implement exceptional', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // info group
        $this->start_controls_section(
            'portfolio_info_list',
            [
                'label' => esc_html__( 'Content With List', 'tscore' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'tg_sub_title2',
            [
                'label' => esc_html__('Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('Why Choose Us', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tg_description02',
            [
                'label' => esc_html__('Description', 'tscore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => tp_kses('Alternative innovation to ethical network environmental whiteboard pursue compelling results for premier  methods empowerment forward.', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'info_text', [
                'label' => esc_html__( 'Info Text', 'tscore' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Success Stories' , 'tscore' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'info_list',
            [
                'label' => esc_html__( 'Info Repeater', 'tscore' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' =>  $repeater->get_controls(),
                'default' => [
                    [
                        'info_text' => esc_html__( 'Success Stories', 'tscore' ),
                    ],
                    [
                        'info_text' => esc_html__( 'Success service', 'tscore' ),
                    ],
                    [
                        'info_text' => esc_html__( 'Success store', 'tscore' ),
                    ],


                ],
                'title_field' => '{{{ info_text }}}',
            ]
        );

        $this->end_controls_section();


       // info group
        $this->start_controls_section(
            'portfolio_info_list2',
            [
                'label' => esc_html__( 'Image with Content', 'tscore' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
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
            'tg_sub_title4',
            [
                'label' => esc_html__('Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('Empowering Your Success', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );

          $this->add_control(
            'tg_description04',
            [
                'label' => esc_html__('Description', 'tscore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => tp_kses('Alternative innovation to ethical network environmental whiteboard pursue compelling results for premier methods empowerment forward environmental whiteboard pursue process dsign.', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // tg_section_title
        $this->start_controls_section(
            'tg_section_title3',
            [
                'label' => esc_html__('FAQ', 'tscore'),
            ]
        );

        $this->add_control(
            'tg_sub_title3',
            [
                'label' => esc_html__('Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('Frequently Asked Questions', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tg_description03',
            [
                'label' => esc_html__('Description', 'tscore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => tp_kses('Alternative innovation to ethical network environmental whiteboard pursue compelling results for premier methods empowerment. Dramatically architect go forward opportunities', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $repeater4 = new \Elementor\Repeater();

        $repeater4->add_control(
            'accordion_title', [
                'label' => esc_html__( 'Accordion Item', 'tscore' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( '01 How Can I Get Started With Your Services?' , 'tscore' ),
                'label_block' => true,
            ]
        );

        $repeater4->add_control(
            'accordion_description',
            [
                'label' => esc_html__('Description', 'tscore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__( 'Alternative in network environmental whiteboard pursue compelling results for premier our team methods empowerment. Dramatically architect go forward opportunities or premier to designer methods empowerment. Dramatically architect.', 'tscore' ),
            ]
        );

        $this->add_control(
            'accordions',
            [
                'label' => esc_html__( 'Repeater Accordion', 'tscore' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater4->get_controls(),
                'default' => [
                    [
                        'accordion_title' => esc_html__( '01 How Can I Get Started With Your Services?', 'tscore' ),
                    ],
                    [
                        'accordion_title' => esc_html__( '02 How Do You Approach New Projects?', 'tscore' ),
                    ],
                    [
                        'accordion_title' => esc_html__( '03 What Makes Your Company Different?', 'tscore' ),
                    ],
                ],
                'title_field' => '{{{ accordion_title }}}',
            ]
        );

        $this->end_controls_section();

   // _banner_social
        $this->start_controls_section(
            '_tg_social_section1',
            [
                'label' => esc_html__('Sidebar List', 'tscore'),
            ]
        );

        $this->add_control(
            'tg_sub_title5',
            [
                'label' => esc_html__('Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('Main Services', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $repeater3 = new \Elementor\Repeater();

        $repeater3->add_control(
            'tg_social_text',
            [
                'label' => esc_html__('Name', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('fab fa-facebook-f', 'tscore'),
                'placeholder' => esc_html__('Type: fab fa-twitter', 'tscore'),
                'label_block' => true,
            ]
        );

        $repeater3->add_control(
            'tg_social_url',
            [
                'label' => esc_html__('Url', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('#', 'tscore'),
                'placeholder' => esc_html__('Type social link', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tg_social_list',
            [
                'label' => esc_html__('List', 'tscore'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater3->get_controls(),
                'default' => [
                    [
                        'tg_social_text' => esc_html__('Database Security', 'tscore'),
                    ],
                    [
                        'tg_social_text' => esc_html__('Technology Consult', 'tscore'),
                    ],
                    [
                        'tg_social_text' => esc_html__('App Development', 'tscore'),
                    ],
                    [
                        'tg_social_text' => esc_html__('UI/UX Design', 'tscore'),
                    ],
                    [
                        'tg_social_text' => esc_html__('Cyber Security', 'tscore'),
                    ],                                                           
                ],
                'title_field' => '{{{ tg_social_text }}}',
            ]
        );

        $this->end_controls_section();

        // _tg_image
        $this->start_controls_section(
            '_tg_image_section07',
            [
                'label' => esc_html__('Sidebar Button', 'tscore'),               
            ]
        );

        $this->add_control(
            'tg_button_title',
            [
                'label' => esc_html__('Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('Downloads', 'tscore'),
                'placeholder' => esc_html__('Type Contact Text', 'tscore'),
                'label_block' => true,
            ]
        );        

        $this->add_control(
            'tg_button_one',
            [
                'label' => esc_html__('Button One Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('Service Report', 'tscore'),
                'placeholder' => esc_html__('Type Contact Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tg_button_one_url',
            [
                'label' => esc_html__('Url', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('#', 'tscore'),
                'placeholder' => esc_html__('Type social link', 'tscore'),
                'label_block' => true,
            ]
        );    

        $this->add_control(
            'tg_button_two',
            [
                'label' => esc_html__('Button Two Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('Download Lists', 'tscore'),
                'placeholder' => esc_html__('Type Contact Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tg_button_two_url',
            [
                'label' => esc_html__('Url', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('#', 'tscore'),
                'placeholder' => esc_html__('Type social link', 'tscore'),
                'label_block' => true,
            ]
        ); 


        $this->end_controls_section();

        // _tg_image
        $this->start_controls_section(
            '_tg_image_section04',
            [
                'label' => esc_html__('Sidebar Contact', 'tscore'),               
            ]
        );

        $this->add_control(
            'tg_sub_title6',
            [
                'label' => esc_html__('Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('Call Us Anytime', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'tg_sub_title7',
            [
                'label' => esc_html__('Number', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('+123 (4567) 890', 'tscore'),
                'placeholder' => esc_html__('Type Number Text', 'tscore'),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'tg_sub_title8',
            [
                'label' => esc_html__('Email', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('example@gmail.com', 'tscore'),
                'placeholder' => esc_html__('Type Email Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tg_sub_title9',
            [
                'label' => esc_html__('Contact Title', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('Contact Us', 'tscore'),
                'placeholder' => esc_html__('Type Contact Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tg_sub_title10',
            [
                'label' => esc_html__('Url', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('#', 'tscore'),
                'placeholder' => esc_html__('Type social link', 'tscore'),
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
					'{{WRAPPER}} .cs-section_title' => 'text-transform: {{VALUE}};',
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

        $this->add_render_attribute('title_args', 'class', 'cs-section_title');

         if ( !empty($settings['tg_image']['url']) ) {
            $tg_image_url = !empty($settings['tg_image']['id']) ? wp_get_attachment_image_url( $settings['tg_image']['id'], $settings['tg_image_size_size']) : $settings['tg_image']['url'];
            $tg_image_alt = get_post_meta($settings["tg_image"]["id"], "_wp_attachment_image_alt", true);
        } 

         if ( !empty($settings['tg_image2']['url']) ) {
            $tg_image_url2 = !empty($settings['tg_image2']['id']) ? wp_get_attachment_image_url( $settings['tg_image2']['id'], $settings['tg_image_size2_size']) : $settings['tg_image2']['url'];
            $tg_image_alt2 = get_post_meta($settings["tg_image2"]["id"], "_wp_attachment_image_alt", true);
        } 

	?>

    <div class="services-details-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="services-details-thumb">
                                <img src="<?php echo esc_url($tg_image_url); ?>" alt="<?php echo esc_url($tg_image_alt); ?>">
                            </div>
                            <div class="services-details-content">
                                <?php if(!empty( $settings['tg_sub_title'] )) : ?>
                                <h4 class="services-details-title"><?php echo tp_kses( $settings['tg_sub_title'] ) ?></h4>
                                <?php endif; ?>

                                <?php if(!empty( $settings['tg_description01'] )) : ?>
                                <p class="services-details-desc"><?php echo tp_kses( $settings['tg_description01'] ) ?></p>
                                <?php endif; ?>

                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-md-6">
                                    <div class="service-detalis-text-box">
                                        <div class="service-details-content">
                                            <?php if(!empty( $settings['tg_sub_title2'] )) : ?>
                                            <h4><?php echo tp_kses( $settings['tg_sub_title2'] ) ?></h4>
                                            <?php endif; ?>
                                            <?php if(!empty( $settings['tg_description02'] )) : ?>
                                            <p><?php echo tp_kses( $settings['tg_description02'] ) ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="service-details-list">
                                            <ul>
                                                <?php foreach ( $settings['info_list'] as $item ) : ?>
                                                <li><i class="bi bi-arrow-right"></i><?php echo tp_kses( $item['info_text'] ) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="service-details-icon-box">
                                        <div class="service-det-icon">
                                            <img src="<?php echo esc_url($tg_image_url2); ?>" alt="<?php echo esc_url($tg_image_alt2); ?>">
                                        </div>
                                        <div class="service-det-content">
                                            <?php if(!empty( $settings['tg_sub_title4'] )) : ?>
                                            <h3><?php echo tp_kses( $settings['tg_sub_title4'] ) ?></h3>
                                            <?php endif; ?>
                                            <?php if(!empty( $settings['tg_description04'] )) : ?>
                                            <p><?php echo tp_kses( $settings['tg_description04'] ) ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="tab_container">
                                    <div class="feq-content">
                                        <?php if(!empty( $settings['tg_sub_title3'] )) : ?>
                                        <h3 class="faq-title"><?php echo tp_kses( $settings['tg_sub_title3'] ) ?></h3>
                                        <?php endif; ?>
                                        <?php if(!empty( $settings['tg_description03'] )) : ?>
                                        <p class="faq-description"><?php echo tp_kses( $settings['tg_description03'] ) ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="cs_accordian_wrap">
                                    <?php foreach ( $settings['accordions'] as $index => $item) :
                                        $show = ($index == '0' ) ? "active" : "";
                                    ?>
                                      <div class="cs_accordian cs_style_1 cs_white_bg cs_radius_5 <?php echo esc_attr($show); ?>">
                                        <h3 class="cs_accordian_head cs_fs_20 cs_semibold mb-0">
                                          <span><?php echo esc_html($item['accordion_title']); ?></span>
                                        </h3>
                                        <div class="cs_accordian_body">
                                          <?php echo tp_kses($item['accordion_description']); ?>
                                        </div>
                                      </div>
                                    <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="widget-sidber">
                                <div class="widget-sidber-content">
                                    <?php if(!empty( $settings['tg_sub_title5'] )) : ?>
                                    <h4><?php echo tp_kses( $settings['tg_sub_title5'] ) ?></h4>
                                    <?php endif; ?>
                                </div>
                                <div class="widget-category">
                                    <ul>
                                    <?php foreach ($settings['tg_social_list'] as $item) : ?> 
                                        <li><a href="<?php echo esc_url( $item['tg_social_url'] ); ?>"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/inner/category-icon.png" alt="<?php print esc_attr__( 'image', 'tscore' );?>"><?php echo esc_html( $item['tg_social_text'] ); ?><i class="bi bi-arrow-right"></i></a></li>
                                    <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>                      
                            <div class="widget-sidber">
                                <div class="widget-sidber-content">
                                    <?php if(!empty( $settings['tg_button_title'] )) : ?>
                                    <h4><?php echo tp_kses( $settings['tg_button_title'] ) ?></h4>
                                    <?php endif; ?>
                                </div>
                                <div class="widget-sidber-download-button">
                                    <?php if(!empty( $settings['tg_button_one'] )) : ?>
                                    <a href="<?php echo esc_url( $settings['tg_button_one_url'] ) ?>"><i class="bi bi-file-earmark-pdf"></i><?php echo tp_kses( $settings['tg_button_one'] ) ?><span><i class="bi bi-download"></i></span></a>
                                    <?php endif; ?>
                                    <?php if(!empty( $settings['tg_button_two'] )) : ?>
                                    <a class="active" href="<?php echo esc_url( $settings['tg_button_two_url'] ) ?>"><i class="bi bi-file-earmark-pdf"></i><?php echo tp_kses( $settings['tg_button_two'] ) ?><span><i class="bi bi-download"></i></span></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="widget-sidber-contact-box">
                                <div class="widget-sidber-contact">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/address1.png" alt="php print esc_attr__( 'image', 'tscore' );?>">
                                </div>
                                <?php if(!empty( $settings['tg_sub_title6'] )) : ?>
                                <p class="widget-sidber-contact-text"><?php echo tp_kses( $settings['tg_sub_title6'] ) ?></p>
                                <?php endif; ?>
                                <?php if(!empty( $settings['tg_sub_title7'] )) : ?>
                                <h3 class="widget-sidber-contact-number"><?php echo tp_kses( $settings['tg_sub_title7'] ) ?></h3>
                                <?php endif; ?>
                                <?php if(!empty( $settings['tg_sub_title8'] )) : ?>
                                <span class="widget-sidber-contact-gmail"><i class="bi bi-envelope-fill"></i><?php echo tp_kses( $settings['tg_sub_title8'] ) ?></span>
                                <?php endif; ?>
                                <?php if(!empty( $settings['tg_sub_title9'] )) : ?>
                                <div class="widget-sidber-contact-btn">
                                    <a href="<?php echo esc_url( $settings['tg_sub_title10'] ) ?>"><?php echo tp_kses( $settings['tg_sub_title9'] ) ?> <i class="bi bi-arrow-right"></i></a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php
	}
}

$widgets_manager->register( new TG_SERVICE_DETAILS() );