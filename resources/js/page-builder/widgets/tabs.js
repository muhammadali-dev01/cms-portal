/**
 * Tabs Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/tabs.js
 * 
 * Handles tab switching:
 * - Click to switch tabs
 * - Keyboard navigation (optional)
 * - Style active tab indicator
 */

export class TabsWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.currentTab = 0;
    this.init();
  }

  init() {
    this.setupTabs();
    this.attachEventListeners();
  }

  setupTabs() {
    this.buttons = this.element.querySelectorAll('[data-tab-button]');
    this.contents = this.element.querySelectorAll('[data-tab-content]');
  }

  attachEventListeners() {
    this.buttons.forEach((button, index) => {
      button.addEventListener('click', (e) => {
        e.preventDefault();
        this.switchTab(index);
      });

      // Keyboard navigation
      button.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
          e.preventDefault();
          const prev = (index - 1 + this.buttons.length) % this.buttons.length;
          this.buttons[prev].focus();
          this.switchTab(prev);
        }
        if (e.key === 'ArrowRight') {
          e.preventDefault();
          const next = (index + 1) % this.buttons.length;
          this.buttons[next].focus();
          this.switchTab(next);
        }
      });
    });
  }

  switchTab(index) {
    if (index < 0 || index >= this.buttons.length) return;

    this.currentTab = index;

    // Hide all content
    this.contents.forEach((content, i) => {
      content.style.display = i === index ? 'block' : 'none';
    });

    // Update button styles
    this.buttons.forEach((button, i) => {
      if (i === index) {
        button.style.color = this.settings.accentColor || '#0ea5e9';
        button.style.borderBottomColor = this.settings.accentColor || '#0ea5e9';
        button.setAttribute('aria-selected', 'true');
      } else {
        button.style.color = '#64748b';
        button.style.borderBottomColor = 'transparent';
        button.setAttribute('aria-selected', 'false');
      }
    });
  }

  /**
   * Get current active tab
   */
  getCurrentTab() {
    return this.currentTab;
  }

  /**
   * Update settings
   */
  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
    // Refresh styling with new accent color
    if (this.currentTab >= 0) {
      this.switchTab(this.currentTab);
    }
  }

  /**
   * Destroy widget
   */
  destroy() {
    this.buttons.forEach((button) => {
      button.replaceWith(button.cloneNode(true));
    });
  }
}

/**
 * Auto-initialize tabs when used in builder
 */
window.initTabs = function(element, settings) {
  const tabs = new TabsWidget(element, settings);
  element.dataset.tabs = 'ready';
  return tabs;
};
