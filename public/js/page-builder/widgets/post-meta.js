/**
 * PostMeta Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/post-meta.js
 *
 * Edit ONLY this file to change post-meta behavior.
 */

export class PostMetaWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add post-meta-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initPostMeta = function (element, settings) {
  return new PostMetaWidget(element, settings);
};
