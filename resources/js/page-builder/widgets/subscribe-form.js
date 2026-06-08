/**
 * SubscribeForm Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/subscribe-form.js
 *
 * Edit ONLY this file to change subscribe-form behavior.
 */

export class SubscribeFormWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add subscribe-form-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initSubscribeForm = function (element, settings) {
  return new SubscribeFormWidget(element, settings);
};
