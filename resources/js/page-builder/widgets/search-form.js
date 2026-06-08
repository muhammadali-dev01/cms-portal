/**
 * SearchForm Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/search-form.js
 *
 * Edit ONLY this file to change search-form behavior.
 */

export class SearchFormWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add search-form-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initSearchForm = function (element, settings) {
  return new SearchFormWidget(element, settings);
};
