/**
 * HeroForm Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/hero-form.js
 *
 * Edit ONLY this file to change hero-form behavior.
 */

export class HeroFormWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add hero-form-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initHeroForm = function (element, settings) {
  return new HeroFormWidget(element, settings);
};
