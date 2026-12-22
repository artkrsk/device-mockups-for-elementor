export interface IVideoPlayer {
  play(): void
  pause(): void
  destroy(): void
  /** Fetches the video ahead of a play() that has to start at once. */
  preload?(): void
}
