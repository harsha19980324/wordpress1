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
 * Multim Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TG_Award extends Widget_Base {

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
		return 'tp-award';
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
		return __( 'Process', 'tscore' );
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
                    'ts_design_style' => ['layout-1']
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
                'default' => esc_html__('OUR PROJECT NOW', 'tscore'),
                'placeholder' => esc_html__('Type Sub Text', 'tscore'),
                'label_block' => true,                
            ]
        );

        $this->add_control(
            'tg_title',
            [
                'label' => esc_html__('Title', 'tscore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => tp_kses('The Essence of Our Easy <br>Working Process', 'tscore'),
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
                'default' => esc_html__('paradigms monotonectally extend open-source creative design mvia competitive methods of empowerment dri it solutions for revolutionize stand- business clean.', 'tscore'),
                'placeholder' => esc_html__('Type description here', 'tscore'),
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

        // tg_award_section
        $this->start_controls_section(
            'tg_award_section',
            [
                'label' => esc_html__('List', 'tscore'),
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
            'tg_award_number',
            [
                'label' => esc_html__('Number', 'tscore'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('01', 'tscore'),
                'placeholder' => esc_html__('Enter Number Text', 'tscore'),
                'label_block' => true,
            ]
        );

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

        $repeater->add_control(
            'tg_award_list',
            [
                'label' => esc_html__('Content', 'tscore'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => tp_kses('Paradigms open-source in working process.', 'tscore'),
                'placeholder' => esc_html__('Enter Your Award Content', 'tscore'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'tg_section_class_show',
            [
                'label' => __( 'Style', 'tpcore' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'box-1' => __( 'Style 1', 'tpcore' ),
                    'box-2' => __( 'Style 2', 'tpcore' ),
                    'box-3' => __( 'Style 3', 'tpcore' ),
                    'box-4' => __( 'Style 4', 'tpcore' ),                    
                ],
                'default' => 'box-1',
                'frontend_available' => true,
                'style_transfer' => true,
            ]
        );

        $repeater->add_control(
            'tg_section_class_show2',
            [
                'label' => __( 'Option Up/Down', 'tpcore' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'default' => __( 'Up', 'tpcore' ),
                    'down' => __( 'Down', 'tpcore' ),                  
                ],
                'default' => 'default',
                'frontend_available' => true,
                'style_transfer' => true,
            ]
        );

        $repeater->add_control(
            'tg_section_class_show3',
            [
                'label' => __( 'Shape Style', 'tpcore' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'before-transprent after-transprent' => __( 'Style 1', 'tpcore' ),
                    'after-transprent' => __( 'Style 2', 'tpcore' ),                  
                    'before-transprent' => __( 'Style 3', 'tpcore' ),                  
                ],
                'default' => 'before-transprent after-transprent',
                'frontend_available' => true,
                'style_transfer' => true,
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
                        'tg_award_title' => esc_html__('Requirement', 'tscore'),
                    ],
                    [
                        'tg_award_title' => esc_html__('UI/UX Design', 'tscore'),
                    ],
                    [
                        'tg_award_title' => esc_html__('Prototype', 'tscore'),
                    ], 
                    [
                        'tg_award_title' => esc_html__('Development', 'tscore'),
                    ],                                                          
                ]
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
					'{{WRAPPER}} .section-main-title' => 'text-transform: {{VALUE}};',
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

         if ( !empty($settings['tg_bg']['url']) ) {
            $tg_bg_url = !empty($settings['tg_bg']['id']) ? wp_get_attachment_image_url( $settings['tg_bg']['id'], $settings['tg_bg_size_size']) : $settings['tg_bg']['url'];
            $tg_bg_alt = get_post_meta($settings["tg_bg"]["id"], "_wp_attachment_image_alt", true);
        }       
	?>

        <?php if ( $settings['ts_design_style']  == 'layout-2' ):
                $this->add_render_attribute('title_args', 'class', 'section-main-title2');
         ?>
         
        <div class="working-proces-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                    <?php if( !empty($settings['tg_section_title_show']) ) : ?>
                        <div class="section-title text-center">
                            <?php if (!empty($settings['tg_sub_title'])) : ?>
                            <h6 class="section-sub-title"><?php echo esc_html( $settings['tg_sub_title'] ); ?></h6>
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
                </div>
                <div class="row">
                <?php foreach( $settings['tg_award_items'] as $item ) :

                if ( !empty($item['reviewer_image']['url']) ) {
                    $tg_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url( $item['reviewer_image']['id'], $item['reviewer_image_size_size']) : $item['reviewer_image']['url'];
                    $tg_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                }
                 ?>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="working-process-box <?php echo esc_attr( $item['tg_section_class_show3'] ) ?>">
                            <div class="process-thumb">
                                <img src="<?php echo esc_url($tg_reviewer_image); ?>" alt="<?php echo esc_url($tg_reviewer_image_alt); ?>">
                                <div class="process-number">
                                    <span><?php echo tp_kses( $item['tg_award_number'] ) ?></span>
                                </div>
                            </div>
                            <div class="process-content">
                                <h4><?php echo tp_kses( $item['tg_award_title'] ) ?></h4>
                                <p><?php echo tp_kses( $item['tg_award_list'] ) ?></p>
                            </div>
                        </div>
                    </div>  
                    <?php endforeach; ?>
                </div>
                <?php if ( !empty($settings['tg_description']) ) : ?>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="working-process-bottom">
                            <p><?php echo tp_kses( $settings['tg_description'] ); ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>


        <?php else: 
            $this->add_render_attribute('title_args', 'class', 'section-main-title');
          ?>

        <div class="project-area style-three" data-src="<?php echo esc_url($tg_bg_url); ?>">
            <div class="container">
                <?php if( !empty($settings['tg_section_title_show']) ) : ?>
                <div class="row align-items-center">
                    <div class="col-lg-7">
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
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="section-title text-left">
                            <?php if ( !empty($settings['tg_description']) ) : ?>
                                <p class="section-des"><?php echo tp_kses( $settings['tg_description'] ); ?></p>
                                <?php endif; ?>                        
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <div class="row project-bs">
                <?php foreach( $settings['tg_award_items'] as $item ) :

                if ( !empty($item['reviewer_image']['url']) ) {
                    $tg_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url( $item['reviewer_image']['id'], $item['reviewer_image_size_size']) : $item['reviewer_image']['url'];
                    $tg_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                }
                 ?>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="project-single-box <?php echo esc_attr( $item['tg_section_class_show2'] ) ?> <?php echo esc_attr( $item['tg_section_class_show'] ) ?>">
                            <div class="project-icon">
                                <img src="<?php echo esc_url($tg_reviewer_image); ?>" alt="<?php echo esc_url($tg_reviewer_image_alt); ?>">
                            </div>
                            <div class="projects-content">
                                <h4 class="project-title"><a><?php echo tp_kses( $item['tg_award_title'] ) ?></a></h4>
                                <p class="project-des"><?php echo tp_kses( $item['tg_award_list'] ) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="project-bg-shape1 moveLeftBounce">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home-two/project-rs.png" alt="<?php print esc_attr__( 'shpae', 'tscore' );?>">
            </div>
            <div class="project-bg-shape2 bounce-animate3">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home-two/project-ws.png" alt="<?php print esc_attr__( 'shpae', 'tscore' );?>">
            </div>
        </div>

    <?php endif; ?>

    <?php
	}
}

$widgets_manager->register( new TG_Award() );