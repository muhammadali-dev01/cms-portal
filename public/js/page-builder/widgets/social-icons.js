/**
 * SocialIcons Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/social-icons.js
 *
 * Edit ONLY this file to change social-icons behavior.
 */

export class SocialIconsWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add social-icons-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initSocialIcons = function (element, settings) {
  return new SocialIconsWidget(element, settings);
};
