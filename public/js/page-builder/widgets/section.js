/**
 * Section Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/section.js
 *
 * Edit ONLY this file to change section behavior.
 */

export class SectionWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add section-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initSection = function (element, settings) {
  return new SectionWidget(element, settings);
};
