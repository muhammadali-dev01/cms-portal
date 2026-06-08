/**
 * HeroMinimal Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/hero-minimal.js
 *
 * Edit ONLY this file to change hero-minimal behavior.
 */

export class HeroMinimalWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add hero-minimal-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initHeroMinimal = function (element, settings) {
  return new HeroMinimalWidget(element, settings);
};
