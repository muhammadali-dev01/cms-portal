/**
 * CardProfile Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/card-profile.js
 *
 * Edit ONLY this file to change card-profile behavior.
 */

export class CardProfileWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add card-profile-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initCardProfile = function (element, settings) {
  return new CardProfileWidget(element, settings);
};
