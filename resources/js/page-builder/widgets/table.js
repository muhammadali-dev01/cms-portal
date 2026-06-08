/**
 * Table Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/table.js
 *
 * Edit ONLY this file to change table behavior.
 */

export class TableWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add table-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initTable = function (element, settings) {
  return new TableWidget(element, settings);
};
