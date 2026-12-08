/**
 * Smartcare Group Buy & Estate Deals Interactive Script
 * Postal code & phone number eligibility verification + scroll reveal
 */
(function() {
  'use strict';

  var form = document.querySelector('.svgb-check');
  var btn = document.getElementById('svgbBtn');
  var zip = document.getElementById('svgbZip');
  var phone = document.getElementById('svgbPhone');
  var res = document.getElementById('svgbResult');

  if (btn && zip && phone && res) {
    function checkEligibility() {
      var zv = (zip.value || '').replace(/\D/g, '');
      var pv = (phone.value || '').replace(/\D/g, '').replace(/^65/, '');
      var sector = parseInt(zv.slice(0, 2), 10);

      // Singapore postal codes: 6 digits, sector 01 to 82
      if (!/^\d{6}$/.test(zv) || !(sector >= 1 && sector <= 82)) {
        res.style.display = 'block';
        res.className = 'svgb-result err';
        res.innerHTML = 'Please enter a valid 6-digit Singapore postal code.';
        return;
      }

      // Singapore mobile: 8 digits starting with 8 or 9
      if (!/^[89]\d{7}$/.test(pv)) {
        res.style.display = 'block';
        res.className = 'svgb-result err';
        res.innerHTML = 'Please enter a valid 8-digit Singapore mobile number (starting with 8 or 9).';
        return;
      }

      var promoHtml = res.getAttribute('data-success-html');
      var promoText = res.getAttribute('data-promo-text') || 'You are eligible for $100 CNY PROMO when you sign up with us! Receive the promo code via email and apply it at the check out page. Current price reflected is before the discount.';
      var claimUrl = res.getAttribute('data-claim-url') || 'https://178smartcare.sg/register/';
      var claimLabel = res.getAttribute('data-claim-label') || 'Claim your promo';

      res.style.display = 'block';
      res.className = 'svgb-result ok';

      if (promoHtml) {
        res.innerHTML = promoHtml;
      } else {
        var claimBtnHtml = claimUrl ? '<div><a class="btn btn-dark" href="' + encodeURI(claimUrl) + '">' + claimLabel + '</a></div>' : '';
        res.innerHTML = '<b>' + promoText + '</b>' + claimBtnHtml;
      }
    }

    btn.addEventListener('click', checkEligibility);
    zip.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        checkEligibility();
      }
    });
    phone.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        checkEligibility();
      }
    });
  }

  // Reveal Animations
  var root = document.querySelector('.svgb');
  if (root) {
    root.classList.add('svgb-anim');
  }

  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });

    document.querySelectorAll('.svgb .reveal').forEach(function(el) {
      io.observe(el);
    });
  } else {
    document.querySelectorAll('.svgb .reveal').forEach(function(el) {
      el.classList.add('in');
    });
  }

  setTimeout(function() {
    document.querySelectorAll('.svgb .reveal:not(.in)').forEach(function(el) {
      el.classList.add('in');
    });
  }, 1600);
})();
