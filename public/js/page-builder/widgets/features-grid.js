/**
 * FeaturesGrid Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/features-grid.js
 *
 * Edit ONLY this file to change features-grid behavior.
 */

export class FeaturesGridWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add features-grid-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initFeaturesGrid = function (element, settings) {
  return new FeaturesGridWidget(element, settings);
};
