/**
 * ProgressBar Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/progress-bar.js
 *
 * Edit ONLY this file to change progress-bar behavior.
 */

export class ProgressBarWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add progress-bar-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initProgressBar = function (element, settings) {
  return new ProgressBarWidget(element, settings);
};
