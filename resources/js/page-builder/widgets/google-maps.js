/**
 * GoogleMaps Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/google-maps.js
 *
 * Edit ONLY this file to change google-maps behavior.
 */

export class GoogleMapsWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add google-maps-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initGoogleMaps = function (element, settings) {
  return new GoogleMapsWidget(element, settings);
};
