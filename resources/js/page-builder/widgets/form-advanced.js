/**
 * Advanced Form Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/form-advanced.js
 * 
 * Handles all form functionality:
 * - Form validation
 * - Field management
 * - Form submission
 * - Error handling
 * - Success messages
 */

export class FormAdvancedWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.form = element.querySelector('form');
    this.successDiv = element.querySelector('[data-form-success]');
    this.fields = new Map();
    this.init();
  }

  init() {
    if (!this.form) return;
    this.setupFields();
    this.attachEventListeners();
  }

  setupFields() {
    this.form.querySelectorAll('[data-field-name]').forEach((field) => {
      const name = field.getAttribute('data-field-name');
      const required = field.hasAttribute('required');
      this.fields.set(name, { element: field, required });
    });
  }

  attachEventListeners() {
    if (!this.form) return;

    // Handle form submission
    this.form.addEventListener('submit', (e) => {
      e.preventDefault();
      this.handleSubmit();
    });

    // Real-time validation
    this.form.querySelectorAll('input, textarea, select').forEach((field) => {
      field.addEventListener('change', () => {
        this.validateField(field);
      });

      field.addEventListener('blur', () => {
        this.validateField(field);
      });
    });
  }

  validateField(field) {
    const value = field.value.trim();
    const type = field.type;
    let isValid = true;
    let errorMsg = '';

    // Check required
    if (field.hasAttribute('required') && !value) {
      isValid = false;
      errorMsg = `${field.placeholder || field.name} is required`;
    }

    // Email validation
    if (isValid && type === 'email' && value) {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(value)) {
        isValid = false;
        errorMsg = 'Please enter a valid email address';
      }
    }

    // URL validation
    if (isValid && type === 'url' && value) {
      try {
        new URL(value);
      } catch {
        isValid = false;
        errorMsg = 'Please enter a valid URL';
      }
    }

    // Phone validation (basic)
    if (isValid && type === 'tel' && value) {
      const phoneRegex = /^[\d\s\-\+\(\)]+$/;
      if (!phoneRegex.test(value) || value.length < 7) {
        isValid = false;
        errorMsg = 'Please enter a valid phone number';
      }
    }

    // Update field state
    this.setFieldState(field, isValid, errorMsg);
    return isValid;
  }

  setFieldState(field, isValid, errorMsg = '') {
    const wrapper = field.closest('[data-field-wrapper]') || field.parentElement;
    const errorElement = wrapper?.querySelector('[data-field-error]');

    if (!isValid) {
      wrapper?.classList.add('has-error');
      if (errorElement) {
        errorElement.textContent = errorMsg;
        errorElement.style.display = 'block';
      }
      field.classList.add('is-invalid');
    } else {
      wrapper?.classList.remove('has-error');
      if (errorElement) {
        errorElement.textContent = '';
        errorElement.style.display = 'none';
      }
      field.classList.remove('is-invalid');
    }
  }

  handleSubmit() {
    if (!this.form) return;

    // Validate all fields
    const allFields = this.form.querySelectorAll('input, textarea, select');
    let isValid = true;

    allFields.forEach((field) => {
      if (!this.validateField(field)) {
        isValid = false;
      }
    });

    if (!isValid) {
      this.showError('Please fix the errors above');
      return;
    }

    // Collect form data
    const formData = new FormData(this.form);
    const data = Object.fromEntries(formData);

    // Show success message
    if (this.successDiv) {
      this.form.style.display = 'none';
      this.successDiv.style.display = 'block';

      // Reset after 3 seconds
      setTimeout(() => {
        this.form.style.display = '';
        this.successDiv.style.display = 'none';
        this.form.reset();
        this.clearErrors();
      }, 3000);
    }

    // Trigger custom event for external handling
    this.element.dispatchEvent(
      new CustomEvent('formSubmitted', { detail: data })
    );

    // Log form data (for demo)
    console.log('Form submitted:', data);
  }

  showError(message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'form-error-message';
    errorDiv.textContent = message;
    errorDiv.style.cssText = `
      padding: 12px;
      background: #fee2e2;
      color: #991b1b;
      border-radius: 8px;
      margin-bottom: 16px;
      font-size: 14px;
      border: 1px solid #fecaca;
    `;

    this.form?.insertBefore(errorDiv, this.form.firstChild);

    setTimeout(() => errorDiv.remove(), 5000);
  }

  clearErrors() {
    this.form?.querySelectorAll('[data-field-error]').forEach((el) => {
      el.textContent = '';
      el.style.display = 'none';
    });

    this.form?.querySelectorAll('.is-invalid').forEach((el) => {
      el.classList.remove('is-invalid');
    });

    this.form?.querySelectorAll('.has-error').forEach((el) => {
      el.classList.remove('has-error');
    });
  }

  /**
   * Get form data
   */
  getFormData() {
    if (!this.form) return {};
    return Object.fromEntries(new FormData(this.form));
  }

  /**
   * Set form data
   */
  setFormData(data) {
    if (!this.form) return;
    Object.keys(data).forEach((key) => {
      const field = this.form.querySelector(`[name="${key}"]`);
      if (field) {
        if (field.type === 'checkbox') {
          field.checked = data[key];
        } else if (field.type === 'radio') {
          this.form.querySelector(`[name="${key}"][value="${data[key]}"]`).checked = true;
        } else {
          field.value = data[key];
        }
      }
    });
  }

  /**
   * Reset form
   */
  resetForm() {
    if (this.form) {
      this.form.reset();
      this.clearErrors();
    }
  }

  /**
   * Disable form
   */
  disableForm(disabled = true) {
    if (!this.form) return;
    this.form.querySelectorAll('input, textarea, select, button').forEach((el) => {
      el.disabled = disabled;
    });
  }

  /**
   * Update settings
   */
  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }

  /**
   * Destroy widget
   */
  destroy() {
    if (this.form) {
      this.form.replaceWith(this.form.cloneNode(true));
    }
  }
}

/**
 * Auto-initialize form when used in builder
 */
window.initFormAdvanced = function(element, settings) {
  const form = new FormAdvancedWidget(element, settings);
  element.dataset.form = 'ready';
  return form;
};
