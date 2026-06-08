/**
 * FormLogin Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/form-login.js
 *
 * Edit ONLY this file to change form-login behavior.
 */

export class FormLoginWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add form-login-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initFormLogin = function (element, settings) {
  return new FormLoginWidget(element, settings);
};
