/**
 * Gallery Grid Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/gallery-grid.js
 * 
 * Handles gallery functionality:
 * - Lightbox modal for images
 * - Image filtering/sorting
 * - Responsive grid layout
 * - Image lazy loading
 */

export class GalleryGridWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.isOpen = false;
    this.currentIndex = 0;
    this.init();
  }

  init() {
    this.setupGallery();
    this.attachEventListeners();
  }

  setupGallery() {
    this.images = this.element.querySelectorAll('[data-gallery-item]');
    this.container = this.element.querySelector('[data-gallery-container]');
  }

  attachEventListeners() {
    this.images.forEach((img, index) => {
      img.addEventListener('click', () => {
        this.openLightbox(index);
      });
    });

    // Lightbox controls
    const lightbox = document.getElementById(`lightbox-${this.element.id}`);
    if (lightbox) {
      lightbox.addEventListener('click', (e) => {
        if (e.target.id === `lightbox-${this.element.id}`) {
          this.closeLightbox();
        }
      });

      const prevBtn = lightbox.querySelector('[data-lightbox-prev]');
      const nextBtn = lightbox.querySelector('[data-lightbox-next]');
      const closeBtn = lightbox.querySelector('[data-lightbox-close]');

      if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          this.prevImage();
        });
      }

      if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          this.nextImage();
        });
      }

      if (closeBtn) {
        closeBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          this.closeLightbox();
        });
      }

      // Keyboard navigation
      document.addEventListener('keydown', (e) => {
        if (!this.isOpen) return;
        if (e.key === 'ArrowLeft') this.prevImage();
        if (e.key === 'ArrowRight') this.nextImage();
        if (e.key === 'Escape') this.closeLightbox();
      });
    }
  }

  openLightbox(index) {
    this.currentIndex = index;
    this.isOpen = true;

    const lightbox = document.getElementById(`lightbox-${this.element.id}`);
    if (lightbox) {
      lightbox.style.display = 'flex';
      this.updateLightboxImage();

      // Prevent body scroll
      document.body.style.overflow = 'hidden';
    }
  }

  closeLightbox() {
    this.isOpen = false;

    const lightbox = document.getElementById(`lightbox-${this.element.id}`);
    if (lightbox) {
      lightbox.style.display = 'none';
      document.body.style.overflow = '';
    }
  }

  updateLightboxImage() {
    const lightbox = document.getElementById(`lightbox-${this.element.id}`);
    if (!lightbox) return;

    const img = this.images[this.currentIndex];
    const lightboxImg = lightbox.querySelector('[data-lightbox-image]');

    if (lightboxImg && img) {
      lightboxImg.src = img.src;
      lightboxImg.alt = img.alt || 'Gallery image';
    }

    // Update counter if exists
    const counter = lightbox.querySelector('[data-lightbox-counter]');
    if (counter) {
      counter.textContent = `${this.currentIndex + 1} / ${this.images.length}`;
    }
  }

  prevImage() {
    this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
    this.updateLightboxImage();
  }

  nextImage() {
    this.currentIndex = (this.currentIndex + 1) % this.images.length;
    this.updateLightboxImage();
  }

  /**
   * Filter gallery images
   */
  filter(category) {
    this.images.forEach((img) => {
      const imgCategory = img.getAttribute('data-category');
      if (category === 'all' || imgCategory === category) {
        img.parentElement.style.display = '';
      } else {
        img.parentElement.style.display = 'none';
      }
    });
  }

  /**
   * Get all unique categories
   */
  getCategories() {
    const categories = new Set();
    this.images.forEach((img) => {
      const category = img.getAttribute('data-category');
      if (category) categories.add(category);
    });
    return Array.from(categories);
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
    document.body.style.overflow = '';
    this.images.forEach((img) => {
      img.replaceWith(img.cloneNode(true));
    });
  }
}

/**
 * Auto-initialize gallery when used in builder
 */
window.initGalleryGrid = function(element, settings) {
  const gallery = new GalleryGridWidget(element, settings);
  element.dataset.gallery = 'ready';
  return gallery;
};
