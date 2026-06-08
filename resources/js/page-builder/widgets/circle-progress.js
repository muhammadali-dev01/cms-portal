/**
 * CircleProgress Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/circle-progress.js
 *
 * Edit ONLY this file to change circle-progress behavior.
 */

export class CircleProgressWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add circle-progress-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initCircleProgress = function (element, settings) {
  return new CircleProgressWidget(element, settings);
};
