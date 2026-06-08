/**
 * Breadcrumbs Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/breadcrumbs.js
 *
 * Edit ONLY this file to change breadcrumbs behavior.
 */

export class BreadcrumbsWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add breadcrumbs-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initBreadcrumbs = function (element, settings) {
  return new BreadcrumbsWidget(element, settings);
};
