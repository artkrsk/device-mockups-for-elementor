# Changelog

## 1.3.0 – December 29, 2026

* added: The aspect ratio of a mockup can be 16:10 or any ratio you type in, on each device.
* improved: With Elementor's Optimized Markup turned on, Safari's Reader can show the mockups of an article, with their videos and captions.
* improved: With Elementor's Optimized Markup turned on, a mockup leaves out the extra inner wrapper, like Elementor's own Image and Heading. If your custom CSS targets `.elementor-widget-container` on a mockup, point it at the widget itself.

## 1.2.0 – December 23, 2026

* added: A sixth frame, "Phone (detailed)", with a metal edge, side buttons, a camera cutout, a soft shadow and an optional status bar, each with its own color control.

## 1.1.1 – December 22, 2026

* fixed: Videos in mockups now load only when they come into view, so pages with many mockups open much faster and use less data.
* fixed: A mockup video that lost its connection now recovers and plays again instead of staying frozen.

## 1.1.0 – November 25, 2026

* added: A linked mockup can show a label and an icon over its screen when hovered, with style controls for the background, colors and label typography.
* added: Themes and other plugins can render a mockup from PHP with arts_device_mockups_render() or get its markup with arts_device_mockups_get().

## 1.0.3 – November 24, 2026

* improved: confirmed compatibility with WordPress 7.2.
* fixed: Existing pages show the latest mockup look right after a plugin update, without clearing Elementor's cache by hand.

## 1.0.2 – November 8, 2026

* fixed: Mockups re-rendered by Elementor keep working when another plugin or an optimizer changes the script loading order.

## 1.0.1 – October 13, 2026

* fixed: A mockup no longer causes a script error when its element is missing while the page loads or is edited.

## 1.0.0 – August 21, 2026

Initial release.
