/**
 * Spacer Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/spacer.js
 *
 * Edit ONLY this file to change spacer behavior.
 */

export class SpacerWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add spacer-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initSpacer = function (element, settings) {
  return new SpacerWidget(element, settings);
};
