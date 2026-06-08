/**
 * HeroGradient Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/hero-gradient.js
 *
 * Edit ONLY this file to change hero-gradient behavior.
 */

export class HeroGradientWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add hero-gradient-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initHeroGradient = function (element, settings) {
  return new HeroGradientWidget(element, settings);
};
