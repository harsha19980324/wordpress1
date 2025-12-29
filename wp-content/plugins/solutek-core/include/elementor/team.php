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
class TG_Team extends Widget_Base {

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
		return 'tg-team';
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
		return __( 'Team', 'tscore' );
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
            'tp_design_style',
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

        // tp_section_title
        $this->start_controls_section(
            'tp_section_title',
            [
                'label' => esc_html__('Title & Content', 'tscore'),
            ]
        );

        $this->add_control(
            'tg_sub_title',
            [
                'label' => esc_html__('Sub Title', 'tscore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('OUR TEAM MEMBER', 'tscore'),
                'placeholder' => esc_html__('Type Heading Text', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tg_title',
            [
                'label' => esc_html__('Title', 'tscore'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXT,
                'default' => tp_kses('Dedicated Team Members', 'tscore'),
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

		// member list
        $this->start_controls_section(
            '_section_teams',
            [
                'label' => __( 'Members', 'tscore' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new Repeater();

        $repeater->start_controls_tabs(
            '_tab_style_member_box_item'
        );

        $repeater->start_controls_tab(
            '_tab_member_info',
            [
                'label' => __( 'Information', 'tscore' ),
            ]
        );

        $repeater->add_control(
            'image',
            [
                'type' => Controls_Manager::MEDIA,
                'label' => __( 'Team Image', 'tscore' ),
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $repeater->add_control(
            'team_name',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'label' => __( 'Team Name', 'tscore' ),
                'default' => __( 'James Berline', 'tscore' ),
                'placeholder' => __( 'Type name here', 'tscore' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $repeater->add_control(
            'designation',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'show_label' => true,
                'label' => __( 'Designation', 'tscore' ),
                'default' => __( 'React Developer', 'tscore' ),
                'placeholder' => __( 'Type designation here', 'tscore' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $repeater->add_control(
            'team_url',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'label' => __( 'Team URL', 'tscore' ),
                'default' => __( '#', 'tscore' ),
                'placeholder' => __( 'Type url here', 'tscore' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );        

        $repeater->end_controls_tab();

        $repeater->start_controls_tab(
            '_tab_member_links',
            [
                'label' => __( 'Links', 'tscore' ),
            ]
        );

        $repeater->add_control(
            'show_social',
            [
                'label' => __( 'Show Options?', 'tscore' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'tscore' ),
                'label_off' => __( 'No', 'tscore' ),
                'return_value' => 'yes',
                'default' => __( 'yes', 'tscore' ),
                'style_transfer' => true,
            ]
        );

        $repeater->add_control(
            'facebook_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Facebook', 'tscore' ),
                'default' => __( '#', 'tscore' ),
                'placeholder' => __( 'Add your facebook link', 'tscore' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $repeater->add_control(
            'twitter_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Twitter', 'tscore' ),
                'default' => __( '#', 'tscore' ),
                'placeholder' => __( 'Add your twitter link', 'tscore' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $repeater->add_control(
            'instagram_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Instagram', 'tscore' ),
                'default' => __( '#', 'tscore' ),
                'placeholder' => __( 'Add your instagram link', 'tscore' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $repeater->add_control(
            'pinterest_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Pinterest', 'tscore' ),
                'default' => __( '', 'tscore' ),
                'placeholder' => __( 'Add your pinterest link', 'tscore' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $repeater->end_controls_tab();
        $repeater->end_controls_tabs();

        // REPEATER
        $this->add_control(
            'teams',
            [
                'show_label' => false,
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'image' => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                        'team_name' => esc_html__('James Berline', 'tscore'),
                        'designation' => esc_html__('React Developer', 'tscore'),
                    ],
                    [
                        'image' => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                        'team_name' => esc_html__('Bella Zubena', 'tscore'),
                        'designation' => esc_html__('Graphic Designer', 'tscore'),
                    ],
                    [
                        'image' => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                        'team_name' => esc_html__('Kemnei Alekzend', 'tscore'),
                        'designation' => esc_html__('Digital Marketer', 'tscore'),
                    ],
                    [
                        'image' => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                        'team_name' => esc_html__('Juliya Jesmine', 'tscore'),
                        'designation' => esc_html__('UX Researcher', 'tscore'),
                    ],
                ],
                'title_field' => '{{{ team_name }}}',
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'thumbnail',
                'default' => 'medium_large',
                'separator' => 'before',
                'exclude' => [
                    'custom'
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
					'{{WRAPPER}} .title' => 'text-transform: {{VALUE}};',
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

	    <!-- style 2 -->
	    <?php if ( $settings['tp_design_style'] === 'layout-2' ):
             $this->add_render_attribute( 'title_args', 'class', 'section-main-title' );
         ?>

        <div class="team-area style-inner">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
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
                    </div>
                </div>
                <div class="row">
                    <?php foreach ( $settings['teams'] as $item ) :
                        if ( !empty($item['image']['url']) ) {
                            $tp_team_image_url = !empty($item['image']['id']) ? wp_get_attachment_image_url( $item['image']['id'], $settings['thumbnail_size']) : $item['image']['url'];
                            $tp_team_image_alt = get_post_meta($item["image"]["id"], "_wp_attachment_image_alt", true);
                        }
                    ?>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="single-team-box">
                            <div class="single-team-thumb">
                                <div class="team-content">
                                    <div class="team-inner-title">
                                        <h4><a href="<?php echo esc_url( $item['team_url'] ); ?>"><?php echo tp_kses( $item['team_name'] ); ?></a></h4>
                                        <p><?php echo tp_kses( $item['designation'] ); ?></p>
                                    </div>
                                    <?php if( !empty($item['show_social'] ) ) : ?>
                                    <div class="team-social-icon">
                                      <ul>
                                            <?php if( !empty($item['facebook_title'] ) ) : ?>
                                            <li><a href="<?php echo esc_url( $item['facebook_title'] ); ?>">facebook</a></li>
                                            <?php endif; ?>
                                            <?php if( !empty($item['twitter_title'] ) ) : ?>
                                            <li><a href="<?php echo esc_url( $item['twitter_title'] ); ?>">twitter</a></li>
                                            <?php endif; ?>
                                            <?php if( !empty($item['instagram_title'] ) ) : ?>
                                            <li><a href="<?php echo esc_url( $item['instagram_title'] ); ?>">Instagram</a></li>
                                            <?php endif; ?>
                                            <?php if( !empty($item['pinterest_title'] ) ) : ?>
                                            <li><a href="<?php echo esc_url( $item['pinterest_title'] ); ?>">Pinterest</a></li>
                                            <?php endif; ?>                                            
                                        </ul>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <img src="<?php echo esc_url($tp_team_image_url); ?>" alt="<?php echo esc_attr($tp_team_image_alt); ?>">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

	    <!-- style default -->
	    <?php else :
	        $this->add_render_attribute( 'title_args', 'class', 'section-main-title' );
	    ?>

        <div class="team-area style-two">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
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
                    </div>
                </div>
                <div class="row">
                    <?php foreach ( $settings['teams'] as $item ) :
                        if ( !empty($item['image']['url']) ) {
                            $tp_team_image_url = !empty($item['image']['id']) ? wp_get_attachment_image_url( $item['image']['id'], $settings['thumbnail_size']) : $item['image']['url'];
                            $tp_team_image_alt = get_post_meta($item["image"]["id"], "_wp_attachment_image_alt", true);
                        }
                    ?>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="single-team-box">
                            <div class="single-team-thumb">
                                <img src="<?php echo esc_url($tp_team_image_url); ?>" alt="<?php echo esc_attr($tp_team_image_alt); ?>">
                                <div class="team-content">
                                    <div class="team-inner-title">
                                        <h4><a href="<?php echo esc_url( $item['team_url'] ); ?>"><?php echo tp_kses( $item['team_name'] ); ?></a></h4>
                                        <p><?php echo tp_kses( $item['designation'] ); ?></p>
                                    </div>
                                <?php if( !empty($item['show_social'] ) ) : ?>
                                    <div class="team-social-icon">
                                        <ul>
                                            <?php if( !empty($item['facebook_title'] ) ) : ?>
                                            <li><a href="<?php echo esc_url( $item['facebook_title'] ); ?>">facebook</a></li>
                                            <?php endif; ?>
                                            <?php if( !empty($item['twitter_title'] ) ) : ?>
                                            <li><a href="<?php echo esc_url( $item['twitter_title'] ); ?>">twitter</a></li>
                                            <?php endif; ?>
                                            <?php if( !empty($item['instagram_title'] ) ) : ?>
                                            <li><a href="<?php echo esc_url( $item['instagram_title'] ); ?>">Instagram</a></li>
                                            <?php endif; ?>
                                            <?php if( !empty($item['pinterest_title'] ) ) : ?>
                                            <li><a href="<?php echo esc_url( $item['pinterest_title'] ); ?>">Pinterest</a></li>
                                            <?php endif; ?>                                            
                                        </ul>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    	<?php endif; ?>

	<?php
	}
}

$widgets_manager->register( new TG_Team() );