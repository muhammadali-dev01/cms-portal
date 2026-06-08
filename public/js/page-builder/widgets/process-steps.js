/**
 * ProcessSteps Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/process-steps.js
 *
 * Edit ONLY this file to change process-steps behavior.
 */

export class ProcessStepsWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add process-steps-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initProcessSteps = function (element, settings) {
  return new ProcessStepsWidget(element, settings);
};
