/**
 * Common Widget Utilities
 * File: resources/js/page-builder/utils/widget-helpers.js
 * 
 * Shared helper functions for all widgets
 */

/**
 * Safe JSON parse
 */
export function safeJsonParse(str, fallback = null) {
  if (!str) return fallback;
  try {
    return typeof str === 'string' ? JSON.parse(str) : str;
  } catch (e) {
    console.warn('JSON parse error:', e);
    return fallback;
  }
}

/**
 * Format number with decimals
 */
export function formatNumber(value, decimals = 0) {
  return parseFloat(value).toFixed(decimals);
}

/**
 * Validate email
 */
export function validateEmail(email) {
  const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return regex.test(email);
}

/**
 * Validate URL
 */
export function validateUrl(url) {
  try {
    new URL(url);
    return true;
  } catch (e) {
    return false;
  }
}

/**
 * Debounce function
 */
export function debounce(callback, delay = 300) {
  let timeout;
  return function(...args) {
    clearTimeout(timeout);
    timeout = setTimeout(() => callback.apply(this, args), delay);
  };
}

/**
 * Throttle function
 */
export function throttle(callback, delay = 300) {
  let lastCall = 0;
  return function(...args) {
    const now = Date.now();
    if (now - lastCall >= delay) {
      lastCall = now;
      callback.apply(this, args);
    }
  };
}

/**
 * Wait for element to be in viewport
 */
export function waitForElement(selector, timeout = 5000) {
  return new Promise((resolve, reject) => {
    const element = document.querySelector(selector);
    if (element) {
      resolve(element);
      return;
    }

    const observer = new MutationObserver(() => {
      const el = document.querySelector(selector);
      if (el) {
        observer.disconnect();
        resolve(el);
      }
    });

    observer.observe(document.body, { childList: true, subtree: true });

    setTimeout(() => {
      observer.disconnect();
      reject(new Error(`Element ${selector} not found within ${timeout}ms`));
    }, timeout);
  });
}

/**
 * Smooth scroll to element
 */
export function smoothScroll(element, offset = 0) {
  const targetY = element.offsetTop - offset;
  window.scrollTo({
    top: targetY,
    behavior: 'smooth',
  });
}

/**
 * Get element dimensions
 */
export function getDimensions(element) {
  const rect = element.getBoundingClientRect();
  return {
    width: rect.width,
    height: rect.height,
    top: rect.top,
    left: rect.left,
    right: rect.right,
    bottom: rect.bottom,
  };
}

/**
 * Check if element is in viewport
 */
export function isInViewport(element) {
  const rect = element.getBoundingClientRect();
  return (
    rect.top < window.innerHeight &&
    rect.bottom > 0 &&
    rect.left < window.innerWidth &&
    rect.right > 0
  );
}

/**
 * Clone object deeply
 */
export function deepClone(obj) {
  if (obj === null || typeof obj !== 'object') return obj;
  if (obj instanceof Date) return new Date(obj.getTime());
  if (obj instanceof Array) return obj.map(item => deepClone(item));
  if (obj instanceof Object) {
    const cloned = {};
    for (const key in obj) {
      if (obj.hasOwnProperty(key)) {
        cloned[key] = deepClone(obj[key]);
      }
    }
    return cloned;
  }
}

/**
 * Merge objects
 */
export function mergeObjects(target, source) {
  const result = { ...target };
  for (const key in source) {
    if (source.hasOwnProperty(key)) {
      if (typeof source[key] === 'object' && source[key] !== null) {
        result[key] = mergeObjects(result[key] || {}, source[key]);
      } else {
        result[key] = source[key];
      }
    }
  }
  return result;
}

/**
 * Random ID generator
 */
export function generateId() {
  return 'id_' + Math.random().toString(36).substr(2, 9);
}

/**
 * Delay execution
 */
export function delay(ms = 1000) {
  return new Promise(resolve => setTimeout(resolve, ms));
}

/**
 * Get query parameters
 */
export function getQueryParams() {
  const params = new URLSearchParams(window.location.search);
  const result = {};
  params.forEach((value, key) => {
    result[key] = value;
  });
  return result;
}

/**
 * Format CSS class string
 */
export function cx(...classes) {
  return classes
    .filter(c => c && typeof c === 'string')
    .join(' ')
    .trim();
}

/**
 * Animate element
 */
export function animate(element, options = {}) {
  const { duration = 300, delay: delayMs = 0, ...animOptions } = options;

  return new Promise(resolve => {
    setTimeout(() => {
      element.animate([{ opacity: 0 }, { opacity: 1 }], {
        duration,
        easing: 'ease-in-out',
      });
      resolve();
    }, delayMs);
  });
}
