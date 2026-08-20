/**
 * Main JavaScript for Sohrabi Spices Theme
 *
 * @package Sohrabi_Spices
 * @since 1.0.0
 */

(function() {
    'use strict';

    // DOM Ready
    document.addEventListener('DOMContentLoaded', function() {
        initMobileMenu();
        initSearch();
        initCartUpdates();
        initProductGallery();
        initSmoothScroll();
        initFormValidation();
        initQuantityControls();
    });

    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        const menuToggle = document.querySelector('.mobile-menu-toggle');
        const menu = document.querySelector('.primary-menu');
        
        if (!menuToggle || !menu) return;

        menuToggle.addEventListener('click', function() {
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', !isExpanded);
            menu.classList.toggle('is-active');
            document.body.classList.toggle('menu-open');
        });
    }

    /**
     * Search Functionality
     */
    function initSearch() {
        const searchToggle = document.querySelector('.search-toggle');
        const searchForm = document.querySelector('.search-form');
        
        if (!searchToggle || !searchForm) return;

        searchToggle.addEventListener('click', function(e) {
            e.preventDefault();
            searchForm.classList.toggle('is-active');
            
            if (searchForm.classList.contains('is-active')) {
                const searchInput = searchForm.querySelector('input[type="search"]');
                if (searchInput) {
                    searchInput.focus();
                }
            }
        });

        // Close search on outside click
        document.addEventListener('click', function(e) {
            if (!searchForm.contains(e.target) && !searchToggle.contains(e.target)) {
                searchForm.classList.remove('is-active');
            }
        });
    }

    /**
     * Cart Updates with AJAX
     */
    function initCartUpdates() {
        const cartForm = document.querySelector('.cart-form');
        if (!cartForm) return;

        cartForm.addEventListener('change', function(e) {
            if (e.target.classList.contains('qty')) {
                updateCartItem(e.target);
            }
        });

        cartForm.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove')) {
                e.preventDefault();
                removeCartItem(e.target);
            }
        });
    }

    function updateCartItem(input) {
        const row = input.closest('.cart-item');
        if (!row) return;

        row.classList.add('is-updating');
        
        // Trigger WooCommerce update
        const form = input.closest('form');
        if (form) {
            form.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    function removeCartItem(button) {
        if (!confirm('آیا از حذف این محصول مطمئن هستید؟')) {
            return;
        }

        button.closest('.cart-item').classList.add('is-removing');
    }

    /**
     * Product Gallery
     */
    function initProductGallery() {
        const gallery = document.querySelector('.product-gallery');
        if (!gallery) return;

        const thumbnails = gallery.querySelectorAll('.gallery-thumbnail');
        const mainImage = gallery.querySelector('.gallery-main-image');

        thumbnails.forEach(function(thumb) {
            thumb.addEventListener('click', function(e) {
                e.preventDefault();
                
                const src = this.getAttribute('data-src') || this.querySelector('img').src;
                const alt = this.querySelector('img').alt;

                if (mainImage) {
                    mainImage.src = src;
                    mainImage.alt = alt;
                }

                // Update active state
                thumbnails.forEach(t => t.classList.remove('is-active'));
                this.classList.add('is-active');
            });
        });
    }

    /**
     * Smooth Scroll for Anchor Links
     */
    function initSmoothScroll() {
        const anchorLinks = document.querySelectorAll('a[href^="#"]:not([href="#"])');

        anchorLinks.forEach(function(link) {
            link.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                const target = document.querySelector(targetId);

                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    /**
     * Form Validation
     */
    function initFormValidation() {
        const forms = document.querySelectorAll('form.validate');

        forms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;

                requiredFields.forEach(function(field) {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('has-error');
                        
                        // Show error message
                        showError(field, 'این فیلد الزامی است.');
                    } else {
                        field.classList.remove('has-error');
                        clearError(field);
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                }
            });
        });
    }

    function showError(field, message) {
        const errorDiv = field.parentNode.querySelector('.field-error');
        if (errorDiv) {
            errorDiv.textContent = message;
            errorDiv.style.display = 'block';
        } else {
            const error = document.createElement('div');
            error.className = 'field-error';
            error.setAttribute('role', 'alert');
            error.textContent = message;
            field.parentNode.appendChild(error);
        }
    }

    function clearError(field) {
        const errorDiv = field.parentNode.querySelector('.field-error');
        if (errorDiv) {
            errorDiv.style.display = 'none';
        }
    }

    /**
     * Quantity Controls
     */
    function initQuantityControls() {
        const quantityInputs = document.querySelectorAll('.quantity-input');

        quantityInputs.forEach(function(input) {
            const plusBtn = input.parentElement.querySelector('.qty-plus');
            const minusBtn = input.parentElement.querySelector('.qty-minus');

            if (plusBtn) {
                plusBtn.addEventListener('click', function() {
                    const max = parseFloat(input.max) || Infinity;
                    const step = parseFloat(input.step) || 1;
                    const currentValue = parseFloat(input.value) || 0;
                    
                    if (currentValue + step <= max) {
                        input.value = currentValue + step;
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
            }

            if (minusBtn) {
                minusBtn.addEventListener('click', function() {
                    const min = parseFloat(input.min) || 1;
                    const step = parseFloat(input.step) || 1;
                    const currentValue = parseFloat(input.value) || min;
                    
                    if (currentValue - step >= min) {
                        input.value = currentValue - step;
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
            }
        });
    }

    /**
     * Debounce Helper
     */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    /**
     * Throttle Helper
     */
    function throttle(func, limit) {
        let inThrottle;
        return function(...args) {
            if (!inThrottle) {
                func.apply(this, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }

})();
