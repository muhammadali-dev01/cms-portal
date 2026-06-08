/**
 * CustomField Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/custom-field.js
 *
 * Edit ONLY this file to change custom-field behavior.
 */

export class CustomFieldWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add custom-field-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initCustomField = function (element, settings) {
  return new CustomFieldWidget(element, settings);
};
