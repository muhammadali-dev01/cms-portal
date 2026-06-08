/**
 * BeforeAfter Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/before-after.js
 *
 * Edit ONLY this file to change before-after behavior.
 */

export class BeforeAfterWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add before-after-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initBeforeAfter = function (element, settings) {
  return new BeforeAfterWidget(element, settings);
};
