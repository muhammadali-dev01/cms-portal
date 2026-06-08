/**
 * CardOverlay Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/card-overlay.js
 *
 * Edit ONLY this file to change card-overlay behavior.
 */

export class CardOverlayWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add card-overlay-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initCardOverlay = function (element, settings) {
  return new CardOverlayWidget(element, settings);
};
