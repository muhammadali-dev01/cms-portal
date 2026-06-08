/**
 * CtaStrip Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/cta-strip.js
 *
 * Edit ONLY this file to change cta-strip behavior.
 */

export class CtaStripWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add cta-strip-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initCtaStrip = function (element, settings) {
  return new CtaStripWidget(element, settings);
};
