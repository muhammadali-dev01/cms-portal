/**
 * MediaVideo Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/media-video.js
 *
 * Edit ONLY this file to change media-video behavior.
 */

export class MediaVideoWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add media-video-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initMediaVideo = function (element, settings) {
  return new MediaVideoWidget(element, settings);
};
