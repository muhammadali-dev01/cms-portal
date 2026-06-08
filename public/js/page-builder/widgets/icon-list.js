/**
 * IconList Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/icon-list.js
 *
 * Edit ONLY this file to change icon-list behavior.
 */

export class IconListWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add icon-list-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initIconList = function (element, settings) {
  return new IconListWidget(element, settings);
};
