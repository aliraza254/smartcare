/**
 * Smartcare WooCommerce Pages JavaScript (Cart, Checkout & My Account)
 *
 * Handles quantity steppers, payment method toggles, and interactive enhancements.
 *
 * @package Smartcare
 */

(function () {
  'use strict';

  /* ==========================================================================
     1. Custom Quantity Stepper for Cart
     ========================================================================== */
  function initQuantitySteppers() {
    document.addEventListener('click', function (e) {
      var btn = e.target.closest('.sv-qty-btn');
      if (!btn) return;

      var stepper = btn.closest('.sv-qty-stepper');
      if (!stepper) return;

      var input = stepper.querySelector('input.qty');
      if (!input) return;

      var currentVal = parseFloat(input.value) || 0;
      var step = parseFloat(input.getAttribute('step')) || 1;
      var min = parseFloat(input.getAttribute('min')) || 1;
      var max = parseFloat(input.getAttribute('max')) || 9999;

      if (btn.classList.contains('sv-qty-plus')) {
        if (currentVal + step <= max) {
          input.value = currentVal + step;
        }
      } else if (btn.classList.contains('sv-qty-minus')) {
        if (currentVal - step >= min) {
          input.value = currentVal - step;
        }
      }

      // Trigger change event so WooCommerce update_cart button activates
      var event = new Event('change', { bubbles: true });
      input.dispatchEvent(event);

      // Trigger auto-update if update cart button exists
      var updateBtn = document.querySelector('button[name="update_cart"]');
      if (updateBtn) {
        updateBtn.disabled = false;
        updateBtn.removeAttribute('aria-disabled');
      }
    });
  }

  /* ==========================================================================
     2. Payment Method Card Active Highlight
     ========================================================================== */
  function initPaymentMethodHighlight() {
    function updateActivePayment() {
      var methods = document.querySelectorAll('.wc_payment_method, .sv-payment-method');
      methods.forEach(function (method) {
        var radio = method.querySelector('input[type="radio"]');
        if (radio && radio.checked) {
          method.classList.add('active');
          method.classList.add('is-selected');
        } else {
          method.classList.remove('active');
          method.classList.remove('is-selected');
        }
      });
    }

    document.addEventListener('change', function (e) {
      if (e.target && e.target.name === 'payment_method') {
        updateActivePayment();
      }
    });

    // Also hook into jQuery AJAX complete for WooCommerce updated_checkout
    if (window.jQuery) {
      jQuery(document.body).on('updated_checkout', function () {
        updateActivePayment();
      });
    }

    updateActivePayment();
  }

  /* ==========================================================================
     3. Password Visibility Toggle
     ========================================================================== */
  function initPasswordToggle() {
    document.addEventListener('click', function (e) {
      var toggle = e.target.closest('.sv-toggle-password');
      if (!toggle) return;

      var targetId = toggle.getAttribute('data-target');
      var input = targetId ? document.getElementById(targetId) : toggle.previousElementSibling;

      if (input && input.type) {
        if (input.type === 'password') {
          input.type = 'text';
          toggle.classList.add('is-visible');
        } else {
          input.type = 'password';
          toggle.classList.remove('is-visible');
        }
      }
    });
  }

  /* ==========================================================================
     4. Enforce Dark Selects & Billing Dropdowns
     ========================================================================== */
  function enforceDarkSelects() {
    var targets = document.querySelectorAll(
      '.wc-block-checkout select, ' +
      '.wc-block-cart select, ' +
      '.wc-block-components-select-control select, ' +
      '#billing-country, ' +
      '#shipping-country, ' +
      'select[name="billing_country"], ' +
      'select[name="shipping_country"], ' +
      '.wc-block-components-combobox__control'
    );

    targets.forEach(function (el) {
      el.style.setProperty('background-color', '#181818', 'important');
      el.style.setProperty('background', '#181818', 'important');
      el.style.setProperty('color', '#ffffff', 'important');
      el.style.setProperty('border-radius', '12px', 'important');
      el.style.setProperty('border', '1px solid rgba(255, 255, 255, 0.14)', 'important');
    });

    // Make toggle button completely clean and transparent
    var toggles = document.querySelectorAll('.wc-block-components-combobox__toggle');
    toggles.forEach(function (btn) {
      btn.style.setProperty('background', 'transparent', 'important');
      btn.style.setProperty('border', 'none', 'important');
      btn.style.setProperty('box-shadow', 'none', 'important');
      btn.style.setProperty('outline', 'none', 'important');
    });
  }

  /* DOM Ready Bootstrap */
  function initAll() {
    initQuantitySteppers();
    initPaymentMethodHighlight();
    initPasswordToggle();
    enforceDarkSelects();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }

  // Hook into WooCommerce and Mutation events
  if (window.jQuery) {
    window.jQuery(document.body).on('updated_checkout updated_cart_totals init_checkout', function () {
      setTimeout(enforceDarkSelects, 100);
    });
  }

  if (window.MutationObserver) {
    var observer = new MutationObserver(function () {
      enforceDarkSelects();
    });
    var checkoutForm = document.querySelector('.wc-block-checkout, .woocommerce-checkout, .sv-wc');
    if (checkoutForm) {
      observer.observe(checkoutForm, { childList: true, subtree: true });
    }
  }
})();
