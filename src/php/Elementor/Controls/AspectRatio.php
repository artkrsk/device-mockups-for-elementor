<?php

namespace Arts\DeviceMockups\Elementor\Controls;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Text field for an aspect ratio of one's own. Anything typed into it stays in the field, but only
 * a ratio reaches the CSS. The editor preview applies the same rule in src/ts/editor.ts.
 */
class AspectRatio extends \Elementor\Control_Text {

	public const TYPE = 'arts_device_mockups_aspect_ratio';

	/**
	 * @return string
	 */
	public function get_type(): string {
		return self::TYPE;
	}

	/**
	 * @param string               $css_property
	 * @param mixed                $control_value
	 * @param array<string, mixed> $control_data
	 * @return string Empty for anything that is no ratio, which makes Elementor skip the declaration.
	 */
	public function get_style_value( $css_property, $control_value, array $control_data ): string {
		if ( ! is_scalar( $control_value ) ) {
			return '';
		}

		// `16/10`, `16:10` or `1.6`. A zero on either side is no ratio.
		if ( ! preg_match( '~^\s*(\d*\.?\d+)\s*(?:[/:]\s*(\d*\.?\d+)\s*)?$~', (string) $control_value, $matches ) ) {
			return '';
		}

		$sides = array_slice( $matches, 1 );

		return in_array( 0.0, array_map( 'floatval', $sides ), true ) ? '' : implode( '/', $sides );
	}

	/**
	 * @return array<int|string, mixed>
	 */
	protected function get_default_settings(): array {
		return array_merge(
			parent::get_default_settings(),
			array(
				'placeholder' => '16/10',
				// Elementor offers its AI writer on every text field.
				'ai'          => array( 'active' => false ),
			)
		);
	}
}
