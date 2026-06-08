/**
 * CardBlog Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/card-blog.js
 *
 * Edit ONLY this file to change card-blog behavior.
 */

export class CardBlogWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add card-blog-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initCardBlog = function (element, settings) {
  return new CardBlogWidget(element, settings);
};
