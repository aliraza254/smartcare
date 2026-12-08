/**
 * Smartcare Shop & Comparison Page JavaScript
 * 1:1 Parity with html/shop.html with Dynamic WooCommerce Data Integration
 *
 * @package Smartcare
 */

(function () {
  'use strict';

  // Dynamic WooCommerce products from window.SMARTCARE_PRODUCTS
  var PRODUCTS = (window.SMARTCARE_PRODUCTS && typeof window.SMARTCARE_PRODUCTS === 'object')
    ? window.SMARTCARE_PRODUCTS
    : {};

  var ROWS = [
    { k: "remote", l: "Remote control", t: "bool" },
    { k: "app", l: "App control", t: "bool" },
    { k: "voice", l: "Voice control", t: "bool" },
    { k: "onetouch", l: "Lift to Stop", t: "bool" },
    { k: "obstacle", l: "Obstacle check", t: "bool" },
    { k: "led", l: "LED Light", t: "bool" },
    { k: "indicator", l: "Aura Beam", t: "bool" },
    { k: "uv", l: "UV sterilisation", t: "bool" },
    { k: "ion", l: "IonHalo", t: "bool" },
    { k: "mite", l: "DustHalo", t: "bool" },
    { k: "fans", l: "Turbo fans", t: "text" },
    { k: "speed", l: "Airflow speed", t: "text" },
    { k: "heaters", l: "Heaters", t: "text" },
    { k: "temp", l: "Hot air temp", t: "text" },
    { k: "poles", l: "Drying poles", t: "text" },
    { k: "ext_length", l: "Pole length", t: "text" },
    { k: "width", l: "Width", t: "text" },
    { k: "dropdown", l: "Drop down", t: "text" },
    { k: "capacity", l: "Capacity", t: "text" },
    { k: "scissor", l: "Scissor mechanism", t: "text" },
    { k: "parts_warranty", l: "Parts warranty", t: "text" },
    { k: "motor_warranty", l: "Motor warranty", t: "text" }
  ];

  var YES = '<span class="yes"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6 9 17l-5-5"/></svg></span>';
  var NO = '<span class="no"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M18 6 6 18M6 6l12 12"/></svg></span>';

  function getProductById(id) {
    if (!id || !PRODUCTS) return null;
    if (PRODUCTS[id]) return PRODUCTS[id];
    var lower = String(id).toLowerCase();
    for (var k in PRODUCTS) {
      if (k.toLowerCase() === lower || (PRODUCTS[k].name && PRODUCTS[k].name.toLowerCase() === lower)) {
        return PRODUCTS[k];
      }
    }
    return null;
  }

  function colHTML(id) {
    var p = getProductById(id);
    if (!p) {
      var keys = Object.keys(PRODUCTS);
      if (keys.length > 0) {
        id = keys[0];
        p = PRODUCTS[id];
      } else {
        return "";
      }
    }
    for (var key in PRODUCTS) {
      if (PRODUCTS[key] === p) {
        id = key;
        break;
      }
    }

    var opts = "";
    for (var k in PRODUCTS) {
      opts += '<option value="' + k + '"' + (k === id ? ' selected' : '') + '>' + PRODUCTS[k].name + '</option>';
    }

    var rows = "";
    for (var i = 0; i < ROWS.length; i++) {
      var r = ROWS[i];
      var v = (p.specs && p.specs[r.k] !== undefined && p.specs[r.k] !== null) ? p.specs[r.k] : "";
      if (r.t !== "bool" && (v === "" || v === "-")) {
        continue; // Hide spec row instead of showing "-" if no value
      }
      var cell;
      if (r.t === "bool") {
        cell = v ? YES : NO;
      } else {
        cell = '<span class="svc-val">' + v + '</span>';
      }
      rows += '<div class="svc-row"><span class="svc-rl">' + r.l + '</span><span class="svc-rv">' + cell + '</span></div>';
    }

    var cleanPhone = (window.SMARTCARE_PHONE || "6588183211").replace(/\D/g, "");
    var whatsappText = encodeURIComponent("Hi, I am interested in Smartvard " + p.name);
    var enquireUrl = "https://wa.me/" + cleanPhone + "?text=" + whatsappText;

    var wasHTML = p.was ? '<span class="svc-was">' + p.was + '</span>' : '';
    var imgHTML = p.img ? '<div class="svc-pimg"><img src="' + p.img + '" alt="Smartvard ' + p.name + ' automated laundry system" loading="lazy"></div>' : '';
    var badgeHTML = p.tier ? '<div class="svc-badge">' + p.tier + '</div>' : '';

    return '<div class="svc-chead">' +
      '<select class="svc-select" aria-label="Choose a model to compare">' + opts + '</select>' +
      imgHTML +
      badgeHTML +
      '<h3 class="svc-model-name">' + p.name + '</h3>' +
      '<div class="svc-price"><span class="svc-now">' + p.price + '</span>' + wasHTML + '</div>' +
      '<div class="svc-acts"><a class="btn btn-dark" href="' + p.url + '">Buy</a><a class="btn btn-outline" href="' + enquireUrl + '" target="_blank" rel="noopener">Enquire</a></div>' +
      '</div><div class="svc-rows">' + rows + '</div>';
  }

  function initComparator() {
    var comp = document.getElementById("svcCompare");
    if (!comp) return;

    var keys = Object.keys(PRODUCTS);
    if (!keys.length) {
      var sec = comp.closest(".svc-comparator-sec") || comp.closest(".svc-sec");
      if (sec) sec.style.display = "none";
      return;
    }

    var cols = comp.querySelectorAll(".svc-col");

    cols.forEach(function (c, i) {
      var def = c.getAttribute("data-default");
      if (!def || !getProductById(def)) {
        def = (keys.length > i) ? keys[i] : keys[0];
      }
      if (def) c.innerHTML = colHTML(def);
    });

    comp.addEventListener("change", function (e) {
      if (e.target.classList.contains("svc-select")) {
        var col = e.target.closest(".svc-col");
        if (col) col.innerHTML = colHTML(e.target.value);
      }
    });
  }

  function initCarousel() {
    var track = document.getElementById("svcCarouselTrack");
    if (!track) return;

    var carousel = document.getElementById("svcCarousel") || track;
    var prevBtn = document.getElementById("svcPrevBtn");
    var nextBtn = document.getElementById("svcNextBtn");

    // Ultra-wide display support: clone cards if track doesn't sufficiently overflow
    function ensureOverflow() {
      var originalCards = Array.prototype.slice.call(track.querySelectorAll('.svc-model-card:not([data-clone])'));
      if (originalCards.length === 0) return;
      if (track.scrollWidth < track.clientWidth + 350 && track.children.length < 24) {
        originalCards.forEach(function (card) {
          var clone = card.cloneNode(true);
          clone.setAttribute('data-clone', 'true');
          track.appendChild(clone);
        });
      }
    }
    ensureOverflow();

    function getScrollStep() {
      var firstCard = track.querySelector(".svc-model-card");
      if (firstCard) {
        var style = window.getComputedStyle(track);
        var gap = parseFloat(style.gap) || 20;
        return firstCard.offsetWidth + gap;
      }
      return 370;
    }

    function updateNavState() {
      if (!prevBtn || !nextBtn) return;
      var maxScroll = track.scrollWidth - track.clientWidth;
      if (maxScroll <= 5) {
        prevBtn.disabled = true;
        nextBtn.disabled = true;
      } else {
        prevBtn.disabled = false;
        nextBtn.disabled = false;
      }
    }

    function scrollNext() {
      var step = getScrollStep();
      var maxScroll = track.scrollWidth - track.clientWidth;
      if (maxScroll <= 5) return;

      if (track.scrollLeft >= maxScroll - 20) {
        track.scrollTo({ left: 0, behavior: "smooth" });
      } else {
        track.scrollBy({ left: step, behavior: "smooth" });
      }
    }

    function scrollPrev() {
      var step = getScrollStep();
      if (track.scrollLeft <= 20) {
        var maxScroll = track.scrollWidth - track.clientWidth;
        track.scrollTo({ left: maxScroll, behavior: "smooth" });
      } else {
        track.scrollBy({ left: -step, behavior: "smooth" });
      }
    }

    // Auto-scroll configuration: relaxed 5-second interval with pause on hover/interaction
    var autoScrollInterval = 5000;
    var autoScrollTimer = null;
    var isUserInteracting = false;
    var isHovered = false;
    var resumeTimer = null;

    function pauseTemporarily() {
      isUserInteracting = true;
      if (resumeTimer) clearTimeout(resumeTimer);
      resumeTimer = setTimeout(function () {
        isUserInteracting = false;
      }, 4500);
    }

    function startAutoScroll() {
      stopAutoScroll();
      autoScrollTimer = setInterval(function () {
        if (!isUserInteracting && !isHovered) {
          scrollNext();
        }
      }, autoScrollInterval);
    }

    function stopAutoScroll() {
      if (autoScrollTimer) {
        clearInterval(autoScrollTimer);
        autoScrollTimer = null;
      }
    }

    if (prevBtn) {
      prevBtn.addEventListener("click", function () {
        scrollPrev();
        pauseTemporarily();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener("click", function () {
        scrollNext();
        pauseTemporarily();
      });
    }

    track.addEventListener("scroll", updateNavState, { passive: true });

    // Touch & interaction listeners (temporary pause that auto-resumes after 3.5s)
    track.addEventListener("touchstart", function () {
      pauseTemporarily();
    }, { passive: true });

    track.addEventListener("touchmove", function () {
      pauseTemporarily();
    }, { passive: true });

    track.addEventListener("touchend", function () {
      pauseTemporarily();
    }, { passive: true });

    track.addEventListener("wheel", function () {
      pauseTemporarily();
    }, { passive: true });

    carousel.addEventListener("mouseenter", function () {
      isHovered = true;
    });

    carousel.addEventListener("mouseleave", function () {
      isHovered = false;
    });

    // Handle tab switching
    document.addEventListener("visibilitychange", function () {
      if (document.hidden) {
        stopAutoScroll();
      } else {
        isUserInteracting = false;
        startAutoScroll();
      }
    });

    // Start auto-scrolling
    startAutoScroll();
    setTimeout(function () {
      ensureOverflow();
      updateNavState();
    }, 150);
    window.addEventListener("resize", function () {
      ensureOverflow();
      updateNavState();
    });
  }

  function initFAQ() {
    document.querySelectorAll(".svc-q button").forEach(function (btn) {
      btn.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();
        var q = btn.parentElement;
        var ans = q.querySelector(".ans");
        var open = q.classList.contains("open");

        document.querySelectorAll(".svc-q.open").forEach(function (o) {
          o.classList.remove("open");
          var a = o.querySelector(".ans");
          if (a) a.style.maxHeight = null;
        });

        if (!open && ans) {
          q.classList.add("open");
          ans.style.maxHeight = ans.scrollHeight + "px";
        }
      });
    });
  }

  function initReveal() {
    var root = document.querySelector(".svc");
    if (root) root.classList.add("svc-anim");

    if ("IntersectionObserver" in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
          if (e.isIntersecting) {
            e.target.classList.add("in");
            io.unobserve(e.target);
          }
        });
      }, { threshold: 0.12 });

      document.querySelectorAll(".svc .reveal").forEach(function (el) {
        io.observe(el);
      });

      setTimeout(function () {
        document.querySelectorAll(".svc .reveal:not(.in)").forEach(function (el) {
          el.classList.add("in");
        });
      }, 1600);
    } else {
      document.querySelectorAll(".svc .reveal").forEach(function (el) {
        el.classList.add("in");
      });
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function () {
      initComparator();
      initCarousel();
      initFAQ();
      initReveal();
    });
  } else {
    initComparator();
    initCarousel();
    initFAQ();
    initReveal();
  }
})();
