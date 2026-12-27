import { toCssRatio } from './core/utils/toCssRatio'

// Without a view of its own the control would work as a plain text field, but the preview would
// print whatever is typed. Elementor asks the view for the CSS value, as PHP asks the control.
window.addEventListener('elementor/init', () => {
  const { elementor } = window
  if (!elementor) {
    return
  }

  elementor.addControlView(
    'arts_device_mockups_aspect_ratio',
    elementor.modules.controls.BaseData.extend(
      {},
      { getStyleValue: (_placeholder: string, value: unknown) => toCssRatio(value) }
    )
  )
})
