/**
 * Base Widget Class - Template for all widgets
 * File: resources/js/page-builder/widgets/BaseWidget.js
 * 
 * All widgets should extend this class for consistency
 */

export class BaseWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.isInitialized = false;
  }

  /**
   * Initialize widget (called when widget is added to canvas)
   */
  init() {
    if (this.isInitialized) return;
    this.setupEventListeners();
    this.isInitialized = true;
  }

  /**
   * Setup event listeners (override in subclass)
   */
  setupEventListeners() {
    // Override in child class
  }

  /**
   * Handle widget updates (called when settings change)
   */
  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
    this.destroy(); // Clean up old event listeners
    this.init();    // Re-initialize with new settings
  }

  /**
   * Render widget (override in subclass)
   */
  render() {
    // Override in child class
  }

  /**
   * Cleanup and remove listeners (called when widget is deleted)
   */
  destroy() {
    this.removeEventListeners();
    this.isInitialized = false;
  }

  /**
   * Remove event listeners (override in subclass if needed)
   */
  removeEventListeners() {
    // Override in child class if needed
  }

  /**
   * Debounce helper for performance
   */
  debounce(callback, delay = 300) {
    let timeout;
    return (...args) => {
      clearTimeout(timeout);
      timeout = setTimeout(() => callback.apply(this, args), delay);
    };
  }

  /**
   * Throttle helper for performance
   */
  throttle(callback, delay = 300) {
    let lastCall = 0;
    return (...args) => {
      const now = Date.now();
      if (now - lastCall >= delay) {
        lastCall = now;
        callback.apply(this, args);
      }
    };
  }

  /**
   * Query selector within widget
   */
  $$(selector) {
    return this.element.querySelectorAll(selector);
  }

  /**
   * Query single element within widget
   */
  $(selector) {
    return this.element.querySelector(selector);
  }

  /**
   * Add class to element
   */
  addClass(selector, className) {
    const el = typeof selector === 'string' ? this.$(selector) : selector;
    if (el) el.classList.add(className);
  }

  /**
   * Remove class from element
   */
  removeClass(selector, className) {
    const el = typeof selector === 'string' ? this.$(selector) : selector;
    if (el) el.classList.remove(className);
  }

  /**
   * Toggle class
   */
  toggleClass(selector, className) {
    const el = typeof selector === 'string' ? this.$(selector) : selector;
    if (el) el.classList.toggle(className);
  }

  /**
   * Show element
   */
  show(selector) {
    const el = typeof selector === 'string' ? this.$(selector) : selector;
    if (el) el.style.display = '';
  }

  /**
   * Hide element
   */
  hide(selector) {
    const el = typeof selector === 'string' ? this.$(selector) : selector;
    if (el) el.style.display = 'none';
  }

  /**
   * Add event listener
   */
  on(selector, event, callback) {
    const el = typeof selector === 'string' ? this.$(selector) : selector;
    if (el) el.addEventListener(event, callback);
  }

  /**
   * Remove event listener
   */
  off(selector, event, callback) {
    const el = typeof selector === 'string' ? this.$(selector) : selector;
    if (el) el.removeEventListener(event, callback);
  }

  /**
   * Log debug message
   */
  debug(message, data) {
    console.log(`[${this.constructor.name}] ${message}`, data || '');
  }

  /**
   * Log error
   */
  error(message, data) {
    console.error(`[${this.constructor.name}] ${message}`, data || '');
  }
}
