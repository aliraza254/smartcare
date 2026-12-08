/* ==========================================================================
   SMARTCARE - HEADER & FOOTER JAVASCRIPT
   Drawer, Sticky Scroll, 3D Preloader, Footer Year
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
  /* -------------------- STICKY HEADER & DRAWER -------------------- */
  var bar = document.getElementById('svhBar');
  var openBtn = document.getElementById('svhOpen');
  var closeBtn = document.getElementById('svhClose');
  var drawer = document.getElementById('svhDrawer');
  var overlay = document.getElementById('svhOverlay');

  function openDrawer() {
    if (!drawer || !overlay) return;
    drawer.classList.add('open');
    overlay.classList.add('open');
    drawer.setAttribute('aria-hidden', 'false');
    if (openBtn) openBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }

  function closeDrawer() {
    if (!drawer || !overlay) return;
    drawer.classList.remove('open');
    overlay.classList.remove('open');
    drawer.setAttribute('aria-hidden', 'true');
    if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  if (openBtn) openBtn.addEventListener('click', openDrawer);
  if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
  if (overlay) overlay.addEventListener('click', closeDrawer);

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && drawer && drawer.classList.contains('open')) {
      closeDrawer();
    }
  });

  if (drawer) {
    drawer.querySelectorAll('.svh-nav a').forEach(function (a) {
      a.addEventListener('click', closeDrawer);
    });
  }

  /* Shrink & pin sticky bar on scroll */
  if (bar) {
    var placeholder = document.getElementById('svhPlaceholder');
    var marquee = document.querySelector('.svh-marquee');

    function getPinThreshold() {
      var mH = marquee ? marquee.offsetHeight : 0;
      return mH > 0 ? mH : 10;
    }

    var pinThreshold = getPinThreshold();
    window.addEventListener('resize', function () {
      pinThreshold = getPinThreshold();
    });

    function onScroll() {
      var scrollY = window.scrollY || window.pageYOffset || 0;
      if (scrollY >= pinThreshold) {
        if (!bar.classList.contains('is-fixed')) {
          if (placeholder) {
            placeholder.style.height = bar.offsetHeight + 'px';
            placeholder.style.display = 'block';
          }
          bar.classList.add('is-fixed');
        }
        bar.classList.add('scrolled');
      } else {
        if (bar.classList.contains('is-fixed')) {
          bar.classList.remove('is-fixed');
          if (placeholder) {
            placeholder.style.display = 'none';
          }
        }
        bar.classList.remove('scrolled');
      }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* -------------------- 3D PRELOADER CONTROLLER -------------------- */
  var pre = document.getElementById('svhPre');
  if (pre) {
    if (window.innerWidth <= 768) {
      if (pre.parentNode) pre.parentNode.removeChild(pre);
      document.body.style.overflow = '';
    } else {
      var MIN = 1100, start = Date.now();
      document.body.style.overflow = 'hidden';

      function hidePreloader() {
        var wait = Math.max(0, MIN - (Date.now() - start));
        setTimeout(function () {
          pre.classList.add('done');
          setTimeout(function () {
            if (pre && pre.parentNode) {
              pre.parentNode.removeChild(pre);
            }
            document.body.style.overflow = '';
          }, 800);
        }, wait);
      }

      if (document.readyState === 'complete') {
        hidePreloader();
      } else {
        window.addEventListener('load', hidePreloader);
      }
      /* Failsafe timeout */
      setTimeout(function () {
        if (pre && !pre.classList.contains('done')) hidePreloader();
      }, 2600);
    }
  }

  /* -------------------- FOOTER YEAR -------------------- */
  var y = document.getElementById('svfYear');
  if (y) {
    y.textContent = new Date().getFullYear();
  }

  /* -------------------- WOOCOMMERCE FLOATING TOAST NOTICES -------------------- */
  function initWooToasts() {
    var toasts = document.querySelectorAll(
      '.woocommerce-notices-wrapper .woocommerce-message, ' +
      '.woocommerce-notices-wrapper .woocommerce-info, ' +
      '.woocommerce-notices-wrapper .woocommerce-error'
    );

    toasts.forEach(function (toast) {
      if (toast.dataset.toastInit === 'true') return;
      toast.dataset.toastInit = 'true';

      // Insert close button if not already present
      if (!toast.querySelector('.sv-toast-close')) {
        var closeBtn = document.createElement('button');
        closeBtn.className = 'sv-toast-close';
        closeBtn.innerHTML = '&times;';
        closeBtn.setAttribute('aria-label', 'Dismiss notification');
        closeBtn.type = 'button';
        toast.appendChild(closeBtn);

        var dismissTimer = null;
        function dismissToast() {
          if (dismissTimer) clearTimeout(dismissTimer);
          toast.style.animation = 'svToastFadeOut 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards';
          setTimeout(function () {
            if (toast && toast.parentNode) {
              toast.parentNode.removeChild(toast);
            }
          }, 350);
        }

        function startTimer() {
          dismissTimer = setTimeout(dismissToast, 6000);
        }

        closeBtn.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          dismissToast();
        });

        toast.addEventListener('mouseenter', function () {
          if (dismissTimer) clearTimeout(dismissTimer);
        });

        toast.addEventListener('mouseleave', function () {
          startTimer();
        });

        startTimer();
      }
    });
  }

  // Initial scan on load
  initWooToasts();

  // Watch for dynamically added notices
  if (window.MutationObserver) {
    var observer = new MutationObserver(function (mutations) {
      for (var i = 0; i < mutations.length; i++) {
        if (mutations[i].addedNodes.length > 0) {
          initWooToasts();
          break;
        }
      }
    });
    observer.observe(document.body, { childList: true, subtree: true });
  }

  // jQuery WooCommerce Event Fallbacks
  if (window.jQuery) {
    window.jQuery(document.body).on(
      'added_to_cart updated_wc_div updated_cart_totals checkout_error applied_coupon removed_coupon',
      function () {
        setTimeout(initWooToasts, 150);
      }
    );
  }

  /* -------------------- GLOBAL SCROLL REVEAL OBSERVER -------------------- */
  if ('IntersectionObserver' in window) {
    var revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });

    function scanReveals() {
      document.querySelectorAll('.reveal:not(.in), .rv:not(.in)').forEach(function (el) {
        revealObserver.observe(el);
      });
    }

    scanReveals();
    setTimeout(scanReveals, 350);

    // Safety fallback to guarantee visibility
    setTimeout(function () {
      document.querySelectorAll('.reveal:not(.in), .rv:not(.in)').forEach(function (el) {
        el.classList.add('in');
      });
    }, 1800);
  } else {
    document.querySelectorAll('.reveal, .rv').forEach(function (el) {
      el.classList.add('in');
    });
  }

  /* -------------------- GLOBAL DELEGATED FAQ ACCORDION -------------------- */
  document.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.faqHandled) return;
    var btn = e.target.closest('.svp-faq button, .svq-q button, .svs-q button, .svi-q button, [class*="-q"] button');
    if (!btn) return;
    var q = btn.parentElement;
    if (!q) return;
    var ans = q.querySelector('.ans');
    if (!ans) return;

    e.faqHandled = true;
    var isOpen = q.classList.contains('open');

    // Close sibling accordion items in the same container
    var container = q.parentElement;
    if (container) {
      container.querySelectorAll('.open').forEach(function (item) {
        item.classList.remove('open');
        var a = item.querySelector('.ans');
        if (a) a.style.maxHeight = null;
      });
    }

    if (!isOpen) {
      q.classList.add('open');
      ans.style.maxHeight = ans.scrollHeight + 'px';
    }
  });

  /* -------------------- SCROLL TO TOP CONTROLLER -------------------- */
  var scrollTopBtn = document.getElementById('svScrollTop');
  if (scrollTopBtn) {
    function getScrollThreshold() {
      // Show when user has scrolled to section 2
      var sections = document.querySelectorAll('main > section, .wrap > section, article > section, section');
      if (sections.length >= 2) {
        var s2 = sections[1];
        var top = s2.offsetTop;
        if (top > 200) return top;
      }
      return Math.max(window.innerHeight * 0.9, 500);
    }

    var threshold = getScrollThreshold();
    window.addEventListener('resize', function () {
      threshold = getScrollThreshold();
    });

    function checkScrollTop() {
      var scrollY = window.scrollY || window.pageYOffset || 0;
      if (scrollY >= threshold) {
        scrollTopBtn.classList.add('visible');
      } else {
        scrollTopBtn.classList.remove('visible');
      }
    }

    window.addEventListener('scroll', checkScrollTop, { passive: true });
    checkScrollTop();

    scrollTopBtn.addEventListener('click', function () {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

  /* -------------------- GLOBAL AMBIENT VIDEO LAZY-LOADER & RECOVERY -------------------- */
  (function initSmartcareVideos() {
    var MAX_RETRIES = 2;
    var activeVideos = [];

    function appendRetryParam(url, attempt) {
      if (!url) return url;
      var clean = url.replace(/([?&])sv_retry=\d+(&?)/, function (_, sep, trailing) {
        return trailing ? sep : '';
      }).replace(/[?&]$/, '');
      return clean + (clean.indexOf('?') === -1 ? '?' : '&') + 'sv_retry=' + attempt;
    }

    function enforceInlineMuted(video) {
      video.muted = true;
      video.defaultMuted = true;
      video.playsInline = true;
      video.setAttribute('muted', '');
      video.setAttribute('playsinline', '');
      video.setAttribute('webkit-playsinline', '');
    }

    function ensurePlay(video) {
      if (!video || video.dataset.svInView !== '1') return;
      enforceInlineMuted(video);
      if (video.paused) {
        var playPromise = video.play();
        if (playPromise && typeof playPromise.catch === 'function') {
          playPromise.catch(function () {});
        }
      }
    }

    function findOrCreateLoader(video) {
      if (!video) return null;
      if (video._svLoaderEl) return video._svLoaderEl;
      var parent = video.parentElement;
      if (!parent) return null;

      var existing = null;
      for (var i = 0; i < parent.children.length; i++) {
        if (parent.children[i].classList && parent.children[i].classList.contains('svp-video-loader')) {
          existing = parent.children[i];
          break;
        }
      }

      if (!existing) {
        if (window.getComputedStyle(parent).position === 'static') {
          parent.style.position = 'relative';
        }
        existing = document.createElement('div');
        existing.className = 'svp-video-loader is-loading' + (parent.classList.contains('svp-feature') ? ' svp-video-loader--feature' : '');
        existing.setAttribute('role', 'status');
        existing.setAttribute('aria-live', 'polite');
        existing.setAttribute('aria-hidden', 'false');
        existing.innerHTML =
          '<div class="svp-video-loader__shimmer" aria-hidden="true"></div>' +
          '<div class="svp-video-loader__pill">' +
            '<span class="svp-video-loader__spinner" aria-hidden="true"></span>' +
            '<span class="svp-video-loader__text">Loading video\u2026</span>' +
          '</div>';
        parent.appendChild(existing);
      }

      video._svLoaderEl = existing;
      return existing;
    }

    function clearLoaderDelay(video) {
      if (video && video._svLoaderShowTimer) {
        clearTimeout(video._svLoaderShowTimer);
        video._svLoaderShowTimer = null;
      }
    }

    function setVideoLoading(video, isLoading) {
      if (!video) return;
      clearLoaderDelay(video);
      var loader = findOrCreateLoader(video);
      if (!loader) return;
      loader.classList.toggle('is-loading', !!isLoading);
      loader.setAttribute('aria-hidden', isLoading ? 'false' : 'true');
    }

    function scheduleShowBuffering(video) {
      if (!video || video.dataset.svInView !== '1') return;
      clearLoaderDelay(video);
      video._svLoaderShowTimer = setTimeout(function () {
        video._svLoaderShowTimer = null;
        if (video.dataset.svInView === '1' && (video.readyState < 3 || video.paused)) {
          setVideoLoading(video, true);
        }
      }, 250);
    }

    function hydrateVideo(video, retryAttempt) {
      if (!video) return;
      if (!retryAttempt && video.dataset.svLoaded === '1') return;

      enforceInlineMuted(video);
      video.preload = 'auto';

      var sources = video.querySelectorAll('source');
      var hasSourceTag = sources.length > 0;
      var changed = false;

      if (hasSourceTag) {
        sources.forEach(function (srcEl) {
          var orig = srcEl.getAttribute('data-orig-src') || srcEl.getAttribute('data-src') || srcEl.getAttribute('src');
          if (!orig) return;
          if (!srcEl.getAttribute('data-orig-src')) {
            srcEl.setAttribute('data-orig-src', orig);
          }
          var nextUrl = retryAttempt ? appendRetryParam(orig, retryAttempt) : orig;
          if (srcEl.getAttribute('src') !== nextUrl) {
            srcEl.setAttribute('src', nextUrl);
            changed = true;
          }
        });
      } else {
        var origSrc = video.getAttribute('data-orig-src') || video.getAttribute('data-src') || video.getAttribute('src');
        if (origSrc) {
          if (!video.getAttribute('data-orig-src')) {
            video.setAttribute('data-orig-src', origSrc);
          }
          var nextDirectUrl = retryAttempt ? appendRetryParam(origSrc, retryAttempt) : origSrc;
          if (video.getAttribute('src') !== nextDirectUrl) {
            video.setAttribute('src', nextDirectUrl);
            changed = true;
          }
        }
      }

      video.dataset.svLoaded = '1';
      if (video.readyState < 2) {
        setVideoLoading(video, true);
      }
      if (changed || retryAttempt) {
        try {
          video.load();
        } catch (e) {}
      }

      scheduleWatchdog(video);
    }

    function scheduleRetry(video) {
      if (!video) return;
      if (video._svRetryTimer) return;
      var attempts = parseInt(video.dataset.svRetries || '0', 10);
      if (attempts >= MAX_RETRIES) {
        setVideoLoading(video, false);
        return;
      }

      var nextAttempt = attempts + 1;
      video.dataset.svRetries = String(nextAttempt);
      var delay = nextAttempt === 1 ? 1200 : 3000;
      setVideoLoading(video, true);

      video._svRetryTimer = setTimeout(function () {
        video._svRetryTimer = null;
        if (video.readyState >= 2 && !video.error) {
          ensurePlay(video);
          return;
        }
        hydrateVideo(video, nextAttempt);
        ensurePlay(video);
      }, delay);
    }

    function scheduleWatchdog(video) {
      if (!video) return;
      if (video._svWatchdog) {
        clearTimeout(video._svWatchdog);
      }
      video._svWatchdog = setTimeout(function () {
        video._svWatchdog = null;
        if (video.dataset.svInView === '1' && (video.readyState < 2 || video.networkState === 3)) {
          scheduleRetry(video);
        }
      }, 7500);
    }

    function bindVideoEvents(video) {
      if (video.dataset.svBound === '1') return;
      video.dataset.svBound = '1';
      activeVideos.push(video);
      findOrCreateLoader(video);

      video.addEventListener('loadstart', function () {
        if (video.readyState < 2) {
          setVideoLoading(video, true);
        }
      });

      ['loadedmetadata', 'loadeddata', 'canplay', 'canplaythrough'].forEach(function (evt) {
        video.addEventListener(evt, function () {
          if (video._svWatchdog) {
            clearTimeout(video._svWatchdog);
            video._svWatchdog = null;
          }
          ensurePlay(video);
          if (!video.paused && video.readyState >= 2) {
            setVideoLoading(video, false);
          }
        });
      });

      video.addEventListener('playing', function () {
        video.dataset.svRetries = '0';
        if (video._svWatchdog) {
          clearTimeout(video._svWatchdog);
          video._svWatchdog = null;
        }
        setVideoLoading(video, false);
      });

      video.addEventListener('timeupdate', function () {
        if (!video.paused && video.readyState >= 2) {
          setVideoLoading(video, false);
        }
      });

      video.addEventListener('waiting', function () {
        scheduleShowBuffering(video);
      });

      video.addEventListener('error', function () {
        scheduleRetry(video);
      });

      video.addEventListener('stalled', function () {
        if (video.dataset.svInView === '1' && video.readyState < 2) {
          scheduleShowBuffering(video);
          scheduleWatchdog(video);
        }
      });

      video.querySelectorAll('source').forEach(function (srcEl) {
        srcEl.addEventListener('error', function () {
          scheduleRetry(video);
        });
      });
    }

    var managedVideos = Array.prototype.slice.call(
      document.querySelectorAll('video[data-smartcare-video="ambient"]')
    );

    if (managedVideos.length) {
      managedVideos.forEach(bindVideoEvents);

      if ('IntersectionObserver' in window) {
        var loadObserver = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              hydrateVideo(entry.target, 0);
              loadObserver.unobserve(entry.target);
            }
          });
        }, { rootMargin: '450px 0px', threshold: 0.01 });

        var playObserver = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            var v = entry.target;
            if (entry.isIntersecting) {
              v.dataset.svInView = '1';
              hydrateVideo(v, 0);
              ensurePlay(v);
            } else {
              v.dataset.svInView = '0';
              if (!v.paused) {
                try { v.pause(); } catch (e) {}
              }
            }
          });
        }, { rootMargin: '80px 0px', threshold: 0.01 });

        managedVideos.forEach(function (v) {
          loadObserver.observe(v);
          playObserver.observe(v);
        });
      } else {
        managedVideos.forEach(function (v) {
          v.dataset.svInView = '1';
          hydrateVideo(v, 0);
          ensurePlay(v);
        });
      }

      document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
          activeVideos.forEach(function (v) {
            if (v.dataset.svInView === '1') {
              ensurePlay(v);
            }
          });
        }
      });

      var unlockPlayback = function () {
        activeVideos.forEach(function (v) {
          if (v.dataset.svInView === '1' && v.paused) {
            ensurePlay(v);
          }
        });
      };
      ['touchstart', 'pointerdown', 'click'].forEach(function (evtName) {
        window.addEventListener(evtName, unlockPlayback, { once: true, passive: true });
      });
    }

    window.smartcareVideoHelper = {
      appendRetryParam: appendRetryParam,
      enforceInlineMuted: enforceInlineMuted
    };
  })();
});
