/**
 * HeroSplit Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/hero-split.js
 *
 * Edit ONLY this file to change hero-split behavior.
 */

export class HeroSplitWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add hero-split-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initHeroSplit = function (element, settings) {
  return new HeroSplitWidget(element, settings);
};
