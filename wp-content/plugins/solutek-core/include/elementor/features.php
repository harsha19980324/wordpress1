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
class TG_Features extends Widget_Base {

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
        return 'features';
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
        return __( 'Features', 'tscore' );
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

        // Working Box group
        $this->start_controls_section(
            'tg_case_box',
            [
                'label' => esc_html__('Feature List', 'tscore'),
                'description' => esc_html__( 'Control all the style settings from Style tab', 'tscore' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,           
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'tg_repeater_img',
            [
                'label' => __( 'Image', 'tscore' ),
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
                'name' => 'tg_image_size',
                'default' => 'full',
                'exclude' => [
                    'custom'
                ]
            ]
        );

        $repeater->add_control(
            'tg_repeater_title', [
                'label' => esc_html__('Title', 'tscore'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Data Security', 'tscore'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'tg_repeater_desc', [
                'label' => esc_html__('Description', 'tscore'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => tp_kses('Monotonectally solutek in fermentum quis', 'tscore'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'tg_repeater_list',
            [
                'label' => esc_html__('Feature Lists', 'tscore'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'tg_repeater_title' => esc_html__('Data Security', 'tscore'),
                        'tg_repeater_desc' => tp_kses('Monotonectally solutek in fermentum quis', 'tscore'),
                    ],
                    [
                        'tg_repeater_title' => esc_html__('Digital Marketing', 'tscore'),
                        'tg_repeater_desc' => tp_kses('Monotonectally solutek in fermentum quis', 'tscore'),
                    ],
                    [
                        'tg_repeater_title' => esc_html__('IT Consultation', 'tscore'),
                        'tg_repeater_desc' => tp_kses('Monotonectally solutek in fermentum quis', 'tscore'),
                    ],
                    [
                        'tg_repeater_title' => esc_html__('Cloud Services', 'tscore'),
                        'tg_repeater_desc' => tp_kses('Monotonectally solutek in fermentum quis', 'tscore'),
                    ],
                    [
                        'tg_repeater_title' => esc_html__('Technology', 'tscore'),
                        'tg_repeater_desc' => tp_kses('Monotonectally solutek in fermentum quis', 'tscore'),
                    ],                                          
                ],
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

    // Get All Services
    public function get_all_services() {

        $wp_query = get_posts([
            'post_type' => 'case',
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
      
        <div class="feature-area">
            <div class="container">
                <div class="row about align-items-center">
                    <div class="feature-box">
                      <?php foreach( $settings['tg_repeater_list'] as $item ) :
                          if ( !empty($item['tg_repeater_img']['url']) ) {
                              $tg_image_url = !empty($item['tg_repeater_img']['id']) ? wp_get_attachment_image_url( $item['tg_repeater_img']['id'], $item['tg_image_size_size']) : $item['tg_repeater_img']['url'];
                              $tg_image_alt = get_post_meta($item["tg_repeater_img"]["id"], "_wp_attachment_image_alt", true);
                          }
                      ?>                         
                        <div class="feature-sinble-single-box">
                            <div class="feature-icon">
                                <img src="<?php echo esc_url( $tg_image_url ) ?>" alt="<?php echo esc_attr($tg_image_alt); ?>">
                            </div>
                            <div class="feature-content">
                                <h3 class="feature-title"><?php echo tp_kses( $item['tg_repeater_title'] ) ?></h3>
                                <p class="feature-text"><?php echo tp_kses( $item['tg_repeater_desc'] ) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>  
        </div>

    <?php
    }
}

$widgets_manager->register( new TG_Features() );