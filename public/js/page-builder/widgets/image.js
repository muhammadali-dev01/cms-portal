/**
 * Image Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/image.js
 *
 * Edit ONLY this file to change image behavior.
 */

export class ImageWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add image-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initImage = function (element, settings) {
  return new ImageWidget(element, settings);
};
