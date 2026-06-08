/**
 * Columns Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/columns.js
 *
 * Edit ONLY this file to change columns behavior.
 */

export class ColumnsWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add columns-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initColumns = function (element, settings) {
  return new ColumnsWidget(element, settings);
};
