import type { IVideoPlayer } from '../interfaces/IVideoPlayer'

export class HostedPlayer implements IVideoPlayer {
  private readonly video: HTMLVideoElement
  private wantsToPlay = false
  private canRetry = false

  constructor(video: HTMLVideoElement) {
    this.video = video
    this.video.addEventListener('error', this.onError)
  }

  play(): void {
    this.wantsToPlay = true
    this.canRetry = true
    if (this.hasFailed()) {
      this.canRetry = false
      this.video.load()
    }
    this.start()
  }

  pause(): void {
    this.wantsToPlay = false
    this.video.pause()
  }

  preload(): void {
    this.video.preload = 'auto'
  }

  destroy(): void {
    this.video.removeEventListener('error', this.onError)
  }

  private start(): void {
    // The browser autoplay policy can reject play() (NotAllowedError) before any user interaction —
    // swallowing the rejection here is intentional; the video stays paused until unblocked.
    this.video.play().catch(() => {})
  }

  /** A failed element ignores play() for good: only load() brings it back. */
  private hasFailed(): boolean {
    return (
      this.video.error !== null || this.video.networkState === HTMLMediaElement.NETWORK_NO_SOURCE
    )
  }

  /** The connection broke while the video was playing: reload it once, further tries wait for the next play(). */
  private readonly onError = (): void => {
    if (!this.wantsToPlay || !this.canRetry) {
      return
    }
    this.canRetry = false
    this.video.load()
    this.start()
  }
}
