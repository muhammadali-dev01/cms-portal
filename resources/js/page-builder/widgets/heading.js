/**
 * Heading Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/heading.js
 *
 * Edit ONLY this file to change heading behavior.
 */

export class HeadingWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add heading-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initHeading = function (element, settings) {
  return new HeadingWidget(element, settings);
};
