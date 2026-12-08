/**
 * Smartcare Get In Touch With Us Page Script
 * 1:1 Parity with html/get-in-touch-with-us.html
 *
 * @package Smartcare
 */
(function() {
  'use strict';

  // 1. Fallback / Demo Contact Form submit handler
  var form = document.getElementById('svctForm');
  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      var ok = document.getElementById('svctOk');
      if (ok) {
        ok.style.display = 'block';
      }
    });
  }

  // 2. FAQ Accordion
  var faqButtons = document.querySelectorAll('.svct-q button');
  faqButtons.forEach(function(btn) {
    btn.addEventListener('click', function() {
      var item = btn.parentElement;
      var ans = item.querySelector('.ans');
      var isOpen = item.classList.contains('open');

      // Close other open FAQ items
      document.querySelectorAll('.svct-q.open').forEach(function(openItem) {
        openItem.classList.remove('open');
        var openAns = openItem.querySelector('.ans');
        if (openAns) {
          openAns.style.maxHeight = null;
        }
      });

      // Toggle current item
      if (!isOpen && ans) {
        item.classList.add('open');
        ans.style.maxHeight = ans.scrollHeight + 'px';
      }
    });
  });

  // 3. Reveal Animation with IntersectionObserver
  var root = document.querySelector('.svct');
  if (root) {
    root.classList.add('svct-anim');
  }

  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    document.querySelectorAll('.svct .reveal').forEach(function(el) {
      io.observe(el);
    });

    // Safety fallback
    setTimeout(function() {
      document.querySelectorAll('.svct .reveal:not(.in)').forEach(function(el) {
        el.classList.add('in');
      });
    }, 1600);
  } else {
    document.querySelectorAll('.svct .reveal').forEach(function(el) {
      el.classList.add('in');
    });
  }
})();
