/**
 * HeroDefault Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/hero-default.js
 *
 * Edit ONLY this file to change hero-default behavior.
 */

export class HeroDefaultWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add hero-default-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initHeroDefault = function (element, settings) {
  return new HeroDefaultWidget(element, settings);
};
