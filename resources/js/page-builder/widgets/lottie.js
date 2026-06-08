/**
 * Lottie Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/lottie.js
 *
 * Edit ONLY this file to change lottie behavior.
 */

export class LottieWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add lottie-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initLottie = function (element, settings) {
  return new LottieWidget(element, settings);
};
