/**
 * ModalTrigger Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/modal-trigger.js
 *
 * Edit ONLY this file to change modal-trigger behavior.
 */

export class ModalTriggerWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add modal-trigger-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initModalTrigger = function (element, settings) {
  return new ModalTriggerWidget(element, settings);
};
