<?php

namespace Arts\DeviceMockups\Elementor\Skins;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

/**
 * Detailed phone skin — a rounder body with a metal edge, side buttons, a black camera cutout and a
 * soft shadow. Control ids are auto-prefixed by Skin_Base: `phone_detailed_status_bar` and
 * `phone_detailed_status_bar_color`.
 */
class Skin_Phone_Detailed extends BaseSkin {

	/**
	 * @return string
	 */
	public function get_id(): string {
		return 'phone_detailed';
	}

	/**
	 * @return string
	 */
	public function get_title(): string {
		return esc_html__( 'Phone (detailed)', 'device-mockups-for-elementor' );
	}

	/**
	 * @return void
	 */
	protected function _register_controls_actions(): void {
		add_action( 'elementor/element/arts-device-mockup/section_layout/after_section_end', array( $this, 'register_controls' ) );
	}

	/**
	 * @return void
	 */
	public function register_controls( ?\Elementor\Widget_Base $widget = null ): void {
		// Re-target the shared skin object at the CURRENT widget instance: see Skin_Tablet.
		if ( $widget ) {
			$this->set_parent( $widget );
		}

		$this->start_controls_section(
			'section_phone',
			array(
				'label' => esc_html__( 'Phone', 'device-mockups-for-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'status_bar',
			array(
				'label'       => esc_html__( 'Status bar', 'device-mockups-for-elementor' ),
				'type'        => Controls_Manager::SWITCHER,
				'description' => esc_html__( 'Time, signal and battery over the top of the screen. Leave some empty space there in your screenshot.', 'device-mockups-for-elementor' ),
				'default'     => '',
			)
		);

		$this->add_control(
			'status_bar_color',
			array(
				'label'     => esc_html__( 'Status bar color', 'device-mockups-for-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .arts-device-mockup' => '--arts-device-mockup-status-bar-color: {{VALUE}};',
				),
				'condition' => array(
					'phone_detailed_status_bar' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * @return void
	 */
	public function render(): void {
		if ( ! $this->parent ) {
			return;
		}
		$settings = $this->parent->get_settings_for_display();
		$args     = $this->build_args( $settings );
		arts_get_template_part( 'Mockup/PhoneDetailed', $args, ARTS_DEVICE_MOCKUPS_TEMPLATES_DIR, 'device-mockups' );
	}
}
