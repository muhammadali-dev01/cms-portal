/**
 * Accordion Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/accordion.js
 * 
 * Handles all accordion functionality:
 * - Expand/collapse items
 * - Toggle animations
 * - Multiple items control
 */

export class AccordionWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.buttons = element.querySelectorAll('button[data-accordion-toggle]');
    this.init();
  }

  init() {
    this.attachEventListeners();
  }

  attachEventListeners() {
    this.buttons.forEach((button, index) => {
      button.addEventListener('click', (e) => {
        e.preventDefault();
        this.toggle(index);
      });
    });
  }

  toggle(index) {
    const button = this.buttons[index];
    const content = button.nextElementSibling;

    if (!button || !content) return;

    // Close other items if not allowing multiple
    if (!this.settings.allowMultiple) {
      this.buttons.forEach((btn, i) => {
        if (i !== index) {
          const c = btn.nextElementSibling;
          if (c) {
            c.style.display = 'none';
            const icon = btn.querySelector('i');
            if (icon) icon.style.transform = 'rotate(0deg)';
          }
        }
      });
    }

    // Toggle current item
    const isOpen = content.style.display !== 'none';
    content.style.display = isOpen ? 'none' : 'block';

    // Rotate icon
    const icon = button.querySelector('i');
    if (icon) {
      icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
    }
  }

  /**
   * Open specific item by index
   */
  open(index) {
    const content = this.buttons[index]?.nextElementSibling;
    if (content) {
      content.style.display = 'block';
      const icon = this.buttons[index].querySelector('i');
      if (icon) icon.style.transform = 'rotate(180deg)';
    }
  }

  /**
   * Close specific item by index
   */
  close(index) {
    const content = this.buttons[index]?.nextElementSibling;
    if (content) {
      content.style.display = 'none';
      const icon = this.buttons[index].querySelector('i');
      if (icon) icon.style.transform = 'rotate(0deg)';
    }
  }

  /**
   * Close all items
   */
  closeAll() {
    this.buttons.forEach((_, index) => this.close(index));
  }

  /**
   * Open all items
   */
  openAll() {
    if (!this.settings.allowMultiple) return; // Respect settings
    this.buttons.forEach((_, index) => this.open(index));
  }

  /**
   * Destroy widget
   */
  destroy() {
    this.buttons.forEach((button) => {
      button.replaceWith(button.cloneNode(true));
    });
  }

  /**
   * Update settings
   */
  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

/**
 * Auto-initialize accordion when used in builder
 * This runs when the widget is rendered on canvas
 */
window.initAccordion = function(element, settings) {
  const accordion = new AccordionWidget(element, settings);
  element.dataset.accordion = 'ready';
  return accordion;
};
