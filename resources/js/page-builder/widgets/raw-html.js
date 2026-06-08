/**
 * RawHtml Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/raw-html.js
 *
 * Edit ONLY this file to change raw-html behavior.
 */

export class RawHtmlWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add raw-html-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initRawHtml = function (element, settings) {
  return new RawHtmlWidget(element, settings);
};
