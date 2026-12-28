<?php
/**
 * Shared screen partial: renders `.arts-device-mockup__screen` with its media (image OR video) and the
 * rotating gallery items, all from attachment IDs via WP core functions (responsive srcset/sizes/lazy,
 * proper alt). Included by every skin partial so the media markup lives in one place.
 *
 * Expects the id-based $args contract: image_id, video_type, video_hosted_id, poster_id, video_hosted_url,
 * gallery_ids, media_size, media_loading, media_fetchpriority, overlay_label, overlay_icon.
 */

use ArtsDeviceMockups\Arts\Utilities\Utilities;

defined( 'ABSPATH' ) || exit;

$args        = Utilities::parse_template_args( $args ?? array() );
$media_size  = Utilities::get_string_value( $args['media_size'] ?? 'full' );
$video_type  = Utilities::get_string_value( $args['video_type'] ?? 'none' );
$image_id    = Utilities::get_int_value( $args['image_id'] ?? 0 );
$poster_id   = Utilities::get_int_value( $args['poster_id'] ?? 0 );
$hosted_id   = Utilities::get_int_value( $args['video_hosted_id'] ?? 0 );
$hosted_url  = Utilities::get_string_value( $args['video_hosted_url'] ?? '' );
$gallery_ids = Utilities::get_array_value( $args['gallery_ids'] ?? array() );
// Hover overlay: a plain-text label and pre-rendered icon markup (an <svg> or an <i>), both optional.
$overlay_label = Utilities::get_string_value( $args['overlay_label'] ?? '' );
$overlay_icon  = Utilities::get_string_value( $args['overlay_icon'] ?? '' );

// Loading hints for the MAIN media image only (gallery items are always lazy/low). Without an explicit
// value WP core's loading-optimization heuristic omits loading=lazy for the first few images it renders
// in OUTPUT order (not viewport order) — which can be a hidden offscreen card, not the hero.
// The skins always pass 'lazy'; the $args contract still accepts 'eager' + 'high' for an
// above-the-fold caller, and an empty value keeps core's default.
$media_attrs         = array(
	'class' => 'arts-device-mockup__media',
	'sizes' => '100vw',
);
$media_loading       = Utilities::get_string_value( $args['media_loading'] ?? '' );
$media_fetchpriority = Utilities::get_string_value( $args['media_fetchpriority'] ?? '' );
if ( '' !== $media_loading ) {
	$media_attrs['loading'] = $media_loading;
}
if ( '' !== $media_fetchpriority ) {
	$media_attrs['fetchpriority'] = $media_fetchpriority;
}

// Safari's Reader drops small pictures, several in a row, and pictures among links. It keeps one inside a
// <figure> when this attribute holds its address, and then shows that address.
$media_id = in_array( $video_type, array( 'youtube', 'vimeo' ), true ) && $poster_id > 0 ? $poster_id : $image_id;

$media_attrs['data-hi-res-src'] = (string) wp_get_attachment_image_url( $media_id, $media_size );

if ( $hosted_id > 0 && '' === $hosted_url ) {
	$hosted_url = (string) wp_get_attachment_url( $hosted_id );
}
?>
<div class="arts-device-mockup__screen">
	<?php if ( 'hosted' === $video_type && '' !== $hosted_url ) : ?>
		<?php
		$poster_url = $poster_id > 0 ? (string) wp_get_attachment_image_url( $poster_id, $media_size ) : '';
		// The LCP hero (media_fetchpriority=high) can't put fetchpriority on <video> — that attribute is
		// image/link/script-only — so preload the poster image instead (deduped against poster="") and let
		// the video fetch metadata early and start on its own. Below-fold videos keep the default deferred
		// load and are started by the script once in view: the autoplay attribute overrides preload="none".
		$is_lcp        = 'high' === $media_fetchpriority;
		$video_preload = $is_lcp ? 'metadata' : 'none';
		// The address sits on the <video> itself: Safari's Reader drops a video that has it on a <source>.
		// The empty <source> is for Reader too: its data-srcset keeps the video, and browsers ignore a
		// <source> when the <video> has a src.
		?>
		<?php if ( $is_lcp && '' !== $poster_url ) : ?>
			<link rel="preload" as="image" href="<?php echo esc_url( $poster_url ); ?>" fetchpriority="high">
		<?php endif; ?>
		<video class="arts-device-mockup__media" src="<?php echo esc_url( $hosted_url ); ?>"<?php echo $poster_url ? ' poster="' . esc_url( $poster_url ) . '"' : ''; ?><?php echo $is_lcp ? ' autoplay' : ''; ?> muted loop playsinline preload="<?php echo esc_attr( $video_preload ); ?>"><source data-srcset=""></video>
	<?php elseif ( in_array( $video_type, array( 'youtube', 'vimeo' ), true ) && $poster_id > 0 ) : ?>
		<?php
		// External video: the JS handler layers the player over the poster, which stays as the server-rendered
		// frame and as the fallback if the embed fails.
		echo wp_get_attachment_image( $poster_id, $media_size, false, $media_attrs );
		?>
	<?php elseif ( $image_id > 0 ) : ?>
		<?php echo wp_get_attachment_image( $image_id, $media_size, false, $media_attrs ); ?>
	<?php endif; ?>
	<?php foreach ( $gallery_ids as $index => $gallery_id ) : ?>
		<?php
		echo wp_get_attachment_image(
			Utilities::get_int_value( $gallery_id ),
			$media_size,
			false,
			array(
				'class'                                 => 'arts-device-mockup__gallery-item',
				'sizes'                                 => '100vw',
				'loading'                               => 'lazy',
				'fetchpriority'                         => 'low',
				'aria-hidden'                           => 'true',
				'data-hi-res-src'                       => (string) wp_get_attachment_image_url( Utilities::get_int_value( $gallery_id ), $media_size ),
				'data-arts-device-mockup-gallery-index' => (int) $index,
			)
		);
		?>
	<?php endforeach; ?>
	<?php if ( '' !== $overlay_icon || '' !== $overlay_label ) : ?>
	<div class="arts-device-mockup__overlay">
		<?php if ( '' !== $overlay_icon ) : ?>
		<span class="arts-device-mockup__overlay-icon"><?php echo wp_kses( $overlay_icon, arts_device_mockups_icon_allowed_html() ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $overlay_label ) : ?>
		<span class="arts-device-mockup__overlay-label"><?php echo esc_html( $overlay_label ); ?></span>
		<?php endif; ?>
	</div>
	<?php endif; ?>
</div>
