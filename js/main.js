/**
 * Yasuragi no Sato - Facility Page Scripts
 * Enhanced with Reference Site Patterns
 */

document.addEventListener('DOMContentLoaded', () => {
  initSmoothScroll();
  initHeaderScroll();
  initScrollAnimations();
  initGalleryLightbox();
});

/**
 * Smooth scroll for anchor links
 */
function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      const href = anchor.getAttribute('href');
      if (href === '#') return;

      e.preventDefault();
      const target = document.querySelector(href);

      if (target) {
        const header = document.querySelector('.header');
        const headerHeight = header ? header.offsetHeight : 0;
        const targetPosition = target.getBoundingClientRect().top + window.scrollY - headerHeight - 20;

        window.scrollTo({
          top: targetPosition,
          behavior: 'smooth'
        });
      }
    });
  });
}

/**
 * Header scroll effect
 */
function initHeaderScroll() {
  const header = document.querySelector('.header');
  if (!header) return;

  const scrollThreshold = 100;

  const updateHeader = () => {
    if (window.scrollY > scrollThreshold) {
      header.classList.add('header--scrolled');
    } else {
      header.classList.remove('header--scrolled');
    }
  };

  window.addEventListener('scroll', updateHeader, { passive: true });
  updateHeader();
}

/**
 * Scroll-triggered animations (Reference Site Pattern)
 */
function initScrollAnimations() {
  const animatedElements = document.querySelectorAll('.fade-in');

  if (!animatedElements.length) return;

  const observerOptions = {
    threshold: 0.15,
    rootMargin: '0px 0px -80px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, index) => {
      if (entry.isIntersecting) {
        // Staggered animation delay
        setTimeout(() => {
          entry.target.classList.add('is-visible');
        }, index * 100);
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  animatedElements.forEach(el => observer.observe(el));
}

/**
 * Gallery Lightbox
 */
function initGalleryLightbox() {
  const galleryItems = document.querySelectorAll('.facility-gallery__item');

  galleryItems.forEach(item => {
    item.addEventListener('click', () => {
      const img = item.querySelector('img');
      if (!img) return;

      openLightbox(img.src, img.alt);
    });
  });
}

function openLightbox(src, alt) {
  const overlay = document.createElement('div');
  overlay.className = 'gallery-overlay';
  overlay.innerHTML = `
    <div class="gallery-overlay__content">
      <img src="${src}" alt="${alt}">
      <button class="gallery-overlay__close" aria-label="閉じる">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M18 6L6 18M6 6l12 12"/>
        </svg>
      </button>
    </div>
  `;

  document.body.appendChild(overlay);
  document.body.style.overflow = 'hidden';

  // Fade in
  requestAnimationFrame(() => {
    overlay.style.opacity = '1';
  });

  // Close handlers
  const closeOverlay = () => {
    overlay.style.opacity = '0';
    setTimeout(() => {
      overlay.remove();
      document.body.style.overflow = '';
    }, 300);
  };

  overlay.addEventListener('click', (e) => {
    if (e.target === overlay || e.target.closest('.gallery-overlay__close')) {
      closeOverlay();
    }
  });

  document.addEventListener('keydown', function handleEscape(e) {
    if (e.key === 'Escape') {
      closeOverlay();
      document.removeEventListener('keydown', handleEscape);
    }
  });
}

// Inject lightbox styles
const lightboxStyles = document.createElement('style');
lightboxStyles.textContent = `
  .gallery-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.92);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    cursor: pointer;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .gallery-overlay__content {
    position: relative;
    max-width: 90vw;
    max-height: 90vh;
  }

  .gallery-overlay__content img {
    max-width: 100%;
    max-height: 90vh;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
  }

  .gallery-overlay__close {
    position: absolute;
    top: -48px;
    right: 0;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.1);
    border: none;
    border-radius: 50%;
    color: white;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  .gallery-overlay__close:hover {
    background: rgba(255, 255, 255, 0.2);
  }
`;
document.head.appendChild(lightboxStyles);
