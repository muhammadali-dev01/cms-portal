/**
 * Countdown Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/countdown.js
 *
 * Edit ONLY this file to change countdown behavior.
 */

export class CountdownWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add countdown-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initCountdown = function (element, settings) {
  return new CountdownWidget(element, settings);
};
