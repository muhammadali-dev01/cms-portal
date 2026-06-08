/**
 * HeroCentered Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/hero-centered.js
 *
 * Edit ONLY this file to change hero-centered behavior.
 */

export class HeroCenteredWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add hero-centered-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initHeroCentered = function (element, settings) {
  return new HeroCenteredWidget(element, settings);
};
