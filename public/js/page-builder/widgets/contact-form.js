/**
 * ContactForm Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/contact-form.js
 *
 * Edit ONLY this file to change contact-form behavior.
 */

export class ContactFormWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add contact-form-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initContactForm = function (element, settings) {
  return new ContactFormWidget(element, settings);
};
