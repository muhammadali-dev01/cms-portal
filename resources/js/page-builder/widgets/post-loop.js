/**
 * PostLoop Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/post-loop.js
 *
 * Edit ONLY this file to change post-loop behavior.
 */

export class PostLoopWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add post-loop-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initPostLoop = function (element, settings) {
  return new PostLoopWidget(element, settings);
};
