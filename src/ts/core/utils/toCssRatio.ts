/** `16/10`, `16:10` or `1.6` */
const RATIO = /^\s*(\d*\.?\d+)\s*(?:[/:]\s*(\d*\.?\d+)\s*)?$/

/** Returns an empty string for anything that is no ratio. Mirrors AspectRatio::get_style_value() in PHP. */
export function toCssRatio(value: unknown): string {
  const sides = String(value ?? '')
    .match(RATIO)
    ?.slice(1)
    .filter((side) => side !== undefined)

  return sides?.every((side) => Number(side) > 0) ? sides.join('/') : ''
}
