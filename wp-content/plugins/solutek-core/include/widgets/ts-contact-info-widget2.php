<?php
	/**
	 * ProHealth Footer full Widget
	 *
	 *
	 * @author 		LaraLink
	 * @category 	Widgets
	 * @package 	ProHealth/Widgets
	 * @version 	1.0.0
	 * @extends 	WP_Widget
	 */
	add_action('widgets_init', 'ProHealth_contact_info_Widget2');
	function ProHealth_contact_info_Widget2() {
		register_widget('ProHealth_contact_info_Widget2');
	}


	class ProHealth_contact_info_Widget2  extends WP_Widget{

		public function __construct(){
			parent::__construct('ProHealth_contact_info_Widget2',esc_html__('Footer Contact Info Two','tscore'),array(
				'description' => esc_html__('Footer Contact Info Widget Two','tscore'),
			));
		}

		public function widget($args, $instance){
			extract($args);
			extract($instance);

			print $before_widget;

			if ( ! empty( $title ) ) {
				print $before_title . apply_filters( 'widget_title', $title ) . $after_title;
			}
		?>


			<?php if( !empty($description) ): ?>
				<div class="cs_text_widget footer-widget-text-width">
					<?php print wp_kses_post($description); ?>
				</div>
			<?php endif; ?>
			<ul class="cs_contact_widget">
			<?php if( !empty($facebook) ): ?>
			 	<li><i class="cs_accent_bg"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/footer_icon/footer-location.png" alt="footer-social-icon" />
			</i><?php print esc_html($facebook); ?></li>
			<?php endif; ?>
			<?php if( !empty($twitter) ): ?>
			 	<li><i class="cs_accent_bg"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/footer_icon/footer-phone.png" alt="footer-social-icon" />
			</i><?php print esc_html($twitter); ?></li>
			<?php endif; ?>
			<?php if( !empty($instagram) ): ?>
			 	<li><i class="cs_accent_bg"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/footer_icon/footer-email.png" alt="footer-social-icon" />
			</i><?php print esc_html($instagram); ?></li>
			<?php endif; ?>
			</ul>

            <?php print $after_widget; ?>

		<?php
		}


		/**
		 * widget function.
		 *
		 * @see WP_Widget
		 * @access public
		 * @param array $instance
		 * @return void
		 */
		public function form($instance){

			$title  = isset($instance['title'])? $instance['title']:'';
			$description  = isset($instance['description'])? $instance['description']:'';

			$twitter  = isset($instance['twitter'])? $instance['twitter']:'';
			$facebook  = isset($instance['facebook'])? $instance['facebook']:'';
			$instagram  = isset($instance['instagram'])? $instance['instagram']:'';


			?>
			<p>
				<label for="title"><?php esc_html_e('Title:','tscore'); ?></label>
			</p>
			<input class="widefat" type="text" id="<?php print esc_attr($this->get_field_id('title')); ?>"  name="<?php print esc_attr($this->get_field_name('title')); ?>" value="<?php print esc_attr($title); ?>">

			<p>
				<label for="title"><?php esc_html_e('Short Description:','tscore'); ?></label>
			</p>

			<textarea class="widefat" rows="7" cols="15" id="<?php print esc_attr($this->get_field_id('description')); ?>" value="<?php print esc_attr($description); ?>" name="<?php print esc_attr($this->get_field_name('description')); ?>"><?php print esc_attr($description); ?></textarea>

			<p>
				<label for="title"><?php esc_html_e('Address:','tscore'); ?></label>
			</p>
			<input class="widefat" type="text" id="<?php print esc_attr($this->get_field_id('facebook')); ?>"  name="<?php print esc_attr($this->get_field_name('facebook')); ?>" value="<?php print esc_attr($facebook); ?>">


			<p>
				<label for="title"><?php esc_html_e('Phone Number:','tscore'); ?></label>
			</p>
			<input class="widefat" type="text" id="<?php print esc_attr($this->get_field_id('twitter')); ?>"  name="<?php print esc_attr($this->get_field_name('twitter')); ?>" value="<?php print esc_attr($twitter); ?>">

			<p>
				<label for="title"><?php esc_html_e('Email Address:','tscore'); ?></label>
			</p>
			<input class="widefat" type="text" id="<?php print esc_attr($this->get_field_id('instagram')); ?>"  name="<?php print esc_attr($this->get_field_name('instagram')); ?>" value="<?php print esc_attr($instagram); ?>">

			<?php
		}

		public function update( $new_instance, $old_instance ) {
			$instance = array();
			$instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
			$instance['description'] = ( ! empty( $new_instance['description'] ) ) ? strip_tags( $new_instance['description'] ) : '';

			$instance['facebook'] = ( ! empty( $new_instance['facebook'] ) ) ? strip_tags( $new_instance['facebook'] ) : '';
			$instance['twitter'] = ( ! empty( $new_instance['twitter'] ) ) ? strip_tags( $new_instance['twitter'] ) : '';
			$instance['instagram'] = ( ! empty( $new_instance['instagram'] ) ) ? strip_tags( $new_instance['instagram'] ) : '';

			return $instance;
		}
	}