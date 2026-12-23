<?php
use ArtsDeviceMockups\Arts\Utilities\Utilities;

defined( 'ABSPATH' ) || exit;

$args = Utilities::parse_template_args( $args ?? array() );

$args['figure_class'] = 'arts-device-mockup_phone-detailed';

if ( ! empty( $args['status_bar'] ) ) {
	$args['figure_class'] .= ' arts-device-mockup_has-status-bar';
}

arts_get_template_part( 'Mockup/Phone', $args, ARTS_DEVICE_MOCKUPS_TEMPLATES_DIR, 'device-mockups' );
