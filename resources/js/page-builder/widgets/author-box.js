/**
 * AuthorBox Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/author-box.js
 *
 * Edit ONLY this file to change author-box behavior.
 */

export class AuthorBoxWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add author-box-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initAuthorBox = function (element, settings) {
  return new AuthorBoxWidget(element, settings);
};
