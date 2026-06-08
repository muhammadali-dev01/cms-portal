/**
 * Paragraph Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/paragraph.js
 *
 * Edit ONLY this file to change paragraph behavior.
 */

export class ParagraphWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add paragraph-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
  this.settings = { ...this.settings, ...newSettings };
  // Re-render content into the canvas element
  if (newSettings.content !== undefined) {
    this.element.innerHTML = newSettings.content || '<p>Paragraph</p>';
  }
  if (newSettings.alignment !== undefined) {
    this.element.style.textAlign = newSettings.alignment || 'left';
  }
}
}

window.initParagraph = function (element, settings) {
  return new ParagraphWidget(element, settings);
};
