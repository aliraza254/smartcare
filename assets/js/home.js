/* ==========================================================================
   SMARTCARE - HOMEPAGE JAVASCRIPT
   Sticky Story, Count-up Numerals, Swatches, FAQ, Scroll Reveal, Form
   ========================================================================== */

(function () {
  'use strict';

  /* -------------------- 1. HERO VIDEO INITIALIZER -------------------- */
  function initHeroVideo() {
    try {
      if (window.matchMedia('(min-width:641px)').matches) {
        var v = document.getElementById('svpHeroVideo');
        if (v && !v.querySelector('source') && v.getAttribute('data-src')) {
          var s = document.createElement('source');
          s.src = v.getAttribute('data-src');
          s.type = 'video/mp4';
          v.appendChild(s);
          v.load();
          var p = v.play();
          if (p && p.catch) p.catch(function () {});
        }
      }
    } catch (e) {}
  }

  /* -------------------- 1B. 3D TILTED CYLINDRICAL GRID HERO ENGINE -------------------- */
  function init3DTiltedGridHero() {
    var container = document.getElementById('svTiltedReel');
    if (!container) return;
    var stage = document.getElementById('svTiltedStage');
    if (!stage) return;

    var rawData = container.getAttribute('data-items');
    var items = [];
    if (rawData) {
      try {
        items = JSON.parse(rawData);
      } catch (e) {
        items = [];
      }
    }
    if (!items || !items.length) return;

    // CAMERA > 2.0 keeps every slice in front of the lens plane (max cylinder z = 2*r < 2.05*r),
    // eliminating Z-plane perspective explosion and polygon clipping on mobile Safari/Chrome.
    var CAMERA = 2.05;
    var ASPECT_RATIO = 16 / 9;
    var GAP = 8;
    var AXIS = 50;

    var speed = parseFloat(container.getAttribute('data-speed')) || 4.5;
    var curve = parseFloat(container.getAttribute('data-curve')) || 75;
    var tileHeight = parseFloat(container.getAttribute('data-tile-height')) || 65;

    var tooltip = document.getElementById('tghCardTooltip');
    var ttTitle = document.getElementById('ttTitle');
    var ttBadge = document.getElementById('ttBadge');

    var dynamicStyleEl = document.createElement('style');
    document.head.appendChild(dynamicStyleEl);

    // Preload and pre-decode product images so mobile swaps never flash blank frames
    items.forEach(function (item) {
      if (item.src) {
        var img = new Image();
        img.decoding = 'sync';
        img.src = item.src;
        if (img.decode) {
          img.decode().catch(function () {});
        }
      }
    });

    function arc(bendRad) {
      return (CAMERA - 1 + Math.cos(bendRad)) / (2 * CAMERA * Math.sin(bendRad));
    }

    /**
     * Smoothly scales the admin's single Desktop Curve setting for tablets and
     * mobile screens so the 3D concave cylindrical tilt remains prominent on
     * phones without clipping.
     */
    function getResponsiveCurve(width, baseCur) {
      var clampedBase = Math.min(85, Math.max(5, baseCur));
      var anchors = [
        { w: 420,  s: 0.76 },
        { w: 768,  s: 0.80 },
        { w: 1024, s: 0.86 },
        { w: 1280, s: 0.93 },
        { w: 1440, s: 1.00 }
      ];
      var factor = 1.0;
      if (width <= anchors[0].w) {
        factor = anchors[0].s;
      } else if (width >= anchors[anchors.length - 1].w) {
        factor = 1.0;
      } else {
        for (var i = 0; i < anchors.length - 1; i++) {
          var a = anchors[i];
          var b = anchors[i + 1];
          if (width >= a.w && width <= b.w) {
            var ratio = (width - a.w) / (b.w - a.w);
            factor = a.s + (b.s - a.s) * ratio;
            break;
          }
        }
      }
      var scaled = clampedBase * factor;
      var minFloor = clampedBase >= 20 ? 15 : 5;
      return Math.max(minFloor, Math.min(85, scaled));
    }

    function measure(width, height, tHeight, aspect, gap, baseCur) {
      var isMobile = width < 640;
      var maxWidthPct = isMobile ? 54 : 75;
      var fadePct = isMobile ? 8 : 12;
      var slices = isMobile ? 14 : 16;

      var responsiveCur = getResponsiveCurve(width, baseCur);
      var bend = (responsiveCur * Math.PI) / 180;
      var h = Math.min(
        (tHeight / 100) * height,
        ((maxWidthPct / 100) * width) / aspect
      );
      var radius = width * arc(bend);
      if (!(h > 0) || !(radius > 0)) {
        return { columns: 3, sweep: 0, unit: 0, limit: 0, radius: 0, h: 0, fade: fadePct, slices: slices };
      }

      // Geometric safety cap: prevent any single tile from wrapping more than ~58 deg
      // around the cylinder (1.01 rad), regardless of admin tileHeight/curve combo.
      var tileWidth = aspect * h;
      if (tileWidth / radius > 1.01) {
        radius = tileWidth / 1.01;
      }

      var deg = function (rad) { return (rad * 180) / Math.PI; };
      var unit = deg(h / radius);
      var pitch = (aspect + gap / 100) * unit;
      var limit = deg(bend) + (aspect * unit) / 2;
      // +1 buffer tile guarantees sweep extends cleanly past limit so tiles wrap out of sight
      var columns = Math.min(60, Math.max(3, Math.ceil((2 * limit) / pitch) + 1));
      var round = function (n) { return +n.toFixed(4); };
      var sweep = round((columns * pitch) / 2);
      return {
        columns: columns,
        sweep: sweep,
        unit: round(unit),
        limit: round(Math.min(sweep, limit)),
        radius: round(radius),
        h: round(h),
        bend: bend,
        fade: fadePct,
        slices: slices
      };
    }

    var tileShownIndex = {};
    var lastWidth = 0;
    var lastHeight = 0;

    var activeTouchTile = null;
    var touchPointerId = null;
    var touchStartX = 0;
    var touchStartY = 0;
    var touchMoved = false;
    var touchPrevActiveTile = null;
    var touchWasPaused = false;
    var touchWasSameTile = false;
    var suppressNextClickTile = null;

    function showTooltipForTile(tile) {
      if (!tooltip || !ttTitle || !ttBadge || !tile) return;
      var title = tile.dataset.productTitle || '';
      var badge = tile.dataset.productBadge || '';
      if (!title && !badge) {
        tooltip.classList.remove('active');
        return;
      }
      ttTitle.textContent = title;
      ttBadge.textContent = badge;
      tooltip.classList.add('active');
    }

    function hideTooltip() {
      if (tooltip) tooltip.classList.remove('active');
    }

    function setActiveTouchTile(tile) {
      if (activeTouchTile && activeTouchTile !== tile) {
        activeTouchTile.classList.remove('is-active');
      }
      activeTouchTile = tile || null;
      if (activeTouchTile) {
        activeTouchTile.classList.add('is-active');
        container.classList.add('is-paused');
        showTooltipForTile(activeTouchTile);
      } else {
        container.classList.remove('is-paused');
        hideTooltip();
      }
    }

    function restorePreTouchState() {
      if (touchWasPaused && touchPrevActiveTile && touchPrevActiveTile.isConnected) {
        setActiveTouchTile(touchPrevActiveTile);
      } else {
        setActiveTouchTile(null);
      }
    }

    function resetTouchPointer() {
      touchPointerId = null;
      touchPrevActiveTile = null;
    }

    window.addEventListener('pointermove', function (e) {
      if (touchPointerId === null || e.pointerId !== touchPointerId || touchMoved) return;
      var dx = e.clientX - touchStartX;
      var dy = e.clientY - touchStartY;
      if ((dx * dx + dy * dy) > 100) {
        touchMoved = true;
        restorePreTouchState();
      }
    }, { passive: true });

    window.addEventListener('pointercancel', function (e) {
      if (touchPointerId === null || e.pointerId !== touchPointerId) return;
      if (!touchMoved) {
        restorePreTouchState();
      }
      resetTouchPointer();
    }, { passive: true });

    window.addEventListener('pointerup', function (e) {
      if (touchPointerId === null || e.pointerId !== touchPointerId) return;
      if (!touchMoved) {
        if (touchWasSameTile) {
          var link = activeTouchTile ? (activeTouchTile.dataset.productLink || '').trim() : '';
          if (!link || link === '#') {
            setActiveTouchTile(null);
          }
        } else if (activeTouchTile) {
          suppressNextClickTile = activeTouchTile;
        }
      }
      resetTouchPointer();
    }, { passive: true });

    document.addEventListener('click', function (e) {
      if (!activeTouchTile) return;
      if (e.target && e.target.closest && (e.target.closest('.tgh-tile') || e.target.closest('.tgh-card-tooltip'))) {
        return;
      }
      setActiveTouchTile(null);
    });

    function turn(degAngle, r) {
      return 'translateZ(' + r + 'px) rotateY(' + degAngle.toFixed(4) + 'deg) translateZ(-' + r + 'px)';
    }

    function renderReel(force) {
      var rect = container.getBoundingClientRect();
      var width = rect.width;
      var height = rect.height;
      if (width <= 0 || height <= 0) return;

      // Ignore minor vertical mobile URL-bar resizes so the reel never flashes/rebuilds mid-scroll
      if (!force && Math.abs(width - lastWidth) < 4 && Math.abs(height - lastHeight) < 40) {
        return;
      }
      lastWidth = width;
      lastHeight = height;

      setActiveTouchTile(null);
      suppressNextClickTile = null;
      resetTouchPointer();

      var nextLayout = measure(width, height, tileHeight, ASPECT_RATIO, GAP, curve);
      var columns = nextLayout.columns;
      var sweep = nextLayout.sweep;
      var unit = nextLayout.unit;
      var limit = nextLayout.limit;
      var radius = nextLayout.radius;
      var h = nextLayout.h;
      var fadePct = nextLayout.fade;
      var slices = nextLayout.slices;

      var share = ASPECT_RATIO / slices;
      var duration = columns * speed;
      var rCamera = radius * CAMERA;

      var mask = 'linear-gradient(90deg, transparent, #000 ' + fadePct + '%, #000 ' + (100 - fadePct) + '%, transparent)';

      stage.style.perspective = rCamera.toFixed(2) + 'px';
      stage.style.perspectiveOrigin = '50% ' + AXIS + '%';
      stage.style.maskImage = mask;
      stage.style.webkitMaskImage = mask;

      var hide = +(((sweep - limit) / (2 * sweep || 1)) * 100).toFixed(4);

      dynamicStyleEl.textContent =
        '@keyframes svCylinderOrbitLive {' +
        '  from { transform: ' + turn(-sweep, radius) + '; }' +
        '  to   { transform: ' + turn(sweep, radius) + '; }' +
        '  0%, ' + hide + '%, ' + (100 - hide) + '%, 100% { visibility: hidden; }' +
        '  ' + (hide + 0.001) + '%, ' + (100 - hide - 0.001) + '% { visibility: visible; }' +
        '}';

      stage.innerHTML = '';

      var canHover = window.matchMedia && window.matchMedia('(hover: hover)').matches;

      for (var t = 0; t < columns; t++) {
        var first = columns - 1 - t;
        if (tileShownIndex[t] === undefined) {
          tileShownIndex[t] = first;
        }
        var imgIndex = (tileShownIndex[t] % items.length + items.length) % items.length;
        var product = items[imgIndex];

        var tileEl = document.createElement('div');
        tileEl.className = 'tgh-tile';
        tileEl.dataset.tileIndex = t;

        var tileWidth = ASPECT_RATIO * h;
        var tileLeft = (width / 2) - (tileWidth / 2);
        var tileTop = ((AXIS / 100) * height) - (h / 2);

        tileEl.style.left = tileLeft.toFixed(2) + 'px';
        tileEl.style.top = tileTop.toFixed(2) + 'px';
        tileEl.style.width = tileWidth.toFixed(2) + 'px';
        tileEl.style.height = h.toFixed(2) + 'px';
        tileEl.style.animation = 'svCylinderOrbitLive ' + duration + 's linear ' + (-t * speed) + 's infinite';

        tileEl.addEventListener('animationiteration', (function (tileIndex, firstOffset, currentTile) {
          var lapCount = 0;
          return function () {
            lapCount += 1;
            var nextIdx = lapCount * columns + firstOffset;
            tileShownIndex[tileIndex] = nextIdx;
            var updated = items[(nextIdx % items.length + items.length) % items.length];

            var imgs = currentTile.querySelectorAll('img');
            imgs.forEach(function (im) {
              if (im.src !== updated.src) {
                im.src = updated.src;
                im.alt = updated.alt || '';
              }
            });
            currentTile.dataset.productTitle = updated.title || '';
            currentTile.dataset.productBadge = updated.badge || '';

            var updatedLink = (updated && updated.link) ? String(updated.link).trim() : '';
            currentTile.dataset.productLink = updatedLink;
            if (updatedLink && updatedLink !== '#') {
              currentTile.setAttribute('role', 'link');
              currentTile.setAttribute('tabindex', '0');
              currentTile.style.cursor = 'pointer';
            } else {
              currentTile.removeAttribute('role');
              currentTile.removeAttribute('tabindex');
              currentTile.style.cursor = 'default';
            }
          };
        })(t, first, tileEl));

        tileEl.dataset.productTitle = product.title || '';
        tileEl.dataset.productBadge = product.badge || '';

        var initialLink = (product && product.link) ? String(product.link).trim() : '';
        tileEl.dataset.productLink = initialLink;
        if (initialLink && initialLink !== '#') {
          tileEl.setAttribute('role', 'link');
          tileEl.setAttribute('tabindex', '0');
          tileEl.style.cursor = 'pointer';
        } else {
          tileEl.removeAttribute('role');
          tileEl.removeAttribute('tabindex');
          tileEl.style.cursor = 'default';
        }

        tileEl.addEventListener('pointerdown', function (e) {
          suppressNextClickTile = null;
          if (e.pointerType === 'mouse') {
            if (activeTouchTile) setActiveTouchTile(null);
            return;
          }
          touchPointerId = e.pointerId;
          touchStartX = e.clientX;
          touchStartY = e.clientY;
          touchMoved = false;
          touchPrevActiveTile = activeTouchTile;
          touchWasPaused = container.classList.contains('is-paused');
          touchWasSameTile = (activeTouchTile === this);

          setActiveTouchTile(this);
        });

        tileEl.addEventListener('click', function (e) {
          if (suppressNextClickTile === this) {
            suppressNextClickTile = null;
            e.preventDefault();
            e.stopPropagation();
            return;
          }
          var targetUrl = this.dataset.productLink;
          if (targetUrl && targetUrl.trim() !== '' && targetUrl !== '#') {
            e.preventDefault();
            e.stopPropagation();
            if (e.metaKey || e.ctrlKey) {
              window.open(targetUrl, '_blank');
            } else {
              window.location.href = targetUrl;
            }
          }
        });

        tileEl.addEventListener('keydown', function (e) {
          if (e.key === 'Enter' || e.key === ' ') {
            var targetUrl = this.dataset.productLink;
            if (targetUrl && targetUrl.trim() !== '' && targetUrl !== '#') {
              e.preventDefault();
              window.location.href = targetUrl;
            }
          }
        });

        if (window.PointerEvent) {
          tileEl.addEventListener('pointerenter', function (e) {
            if (e.pointerType !== 'mouse') return;
            showTooltipForTile(this);
          });
          tileEl.addEventListener('pointerleave', function (e) {
            if (e.pointerType !== 'mouse') return;
            if (!activeTouchTile) {
              hideTooltip();
            }
          });
        } else if (canHover) {
          tileEl.addEventListener('mouseenter', function () {
            showTooltipForTile(this);
          });
          tileEl.addEventListener('mouseleave', function () {
            if (!activeTouchTile) {
              hideTooltip();
            }
          });
        }

        for (var k = 0; k < slices; k++) {
          var strip = document.createElement('div');
          strip.className = 'tgh-strip' + (k === 0 ? ' strip-first' : '') + (k === slices - 1 ? ' strip-last' : '');

          var stripLeft = ((ASPECT_RATIO - share) / 2) * h;
          // 1.5px subpixel bleed prevents hairline seams between facets on 2x/3x mobile DPR screens
          var stripWidth = (k === slices - 1) ? (share * h) : (share * h + 1.5);
          var stripAngle = (ASPECT_RATIO / 2 - (k + 0.5) * share) * unit;

          strip.style.left = stripLeft.toFixed(2) + 'px';
          strip.style.width = stripWidth.toFixed(2) + 'px';
          strip.style.height = h.toFixed(2) + 'px';
          strip.style.transform = turn(stripAngle, radius);

          var img = document.createElement('img');
          img.decoding = 'sync';
          img.src = product.src;
          img.alt = (k === 0) ? (product.alt || '') : '';
          img.draggable = false;
          img.style.left = (-k * share * h).toFixed(2) + 'px';
          img.style.width = (ASPECT_RATIO * h).toFixed(2) + 'px';
          img.style.height = h.toFixed(2) + 'px';

          strip.appendChild(img);
          tileEl.appendChild(strip);
        }

        stage.appendChild(tileEl);
      }

      stage.style.opacity = '1';
    }

    var resizeTimer = null;
    var ro = new ResizeObserver(function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function () {
        renderReel(false);
      }, 80);
    });
    ro.observe(container);
    renderReel(true);
  }

  /* -------------------- 2. STICKY STORY SCROLLER -------------------- */
  function initSVPStory() {
    var storySections = document.querySelectorAll('.svp-story');
    if (!storySections.length) return;

    storySections.forEach(function (section) {
      if (section.dataset.svpScrollInit === '1') return;

      var image = section.querySelector('.svp-story-img, #svpStoryImg');
      var steps = Array.from(section.querySelectorAll('.step'));

      if (!image || !steps.length) return;
      section.dataset.svpScrollInit = '1';

      /* Preload images */
      steps.forEach(function (step) {
        var imgUrl = step.getAttribute('data-img');
        if (imgUrl) {
          var preloadImg = new Image();
          preloadImg.src = new URL(imgUrl, window.location.href).href;
        }
      });

      var activeStep = null;
      var ticking = false;

      function changeImage(step) {
        var nextImage = step.getAttribute('data-img');
        if (!nextImage) return;

        var resolvedURL = new URL(nextImage, window.location.href).href;
        if (image.dataset.currentImg === resolvedURL) return;

        image.dataset.currentImg = resolvedURL;
        image.style.opacity = '0';
        setTimeout(function () {
          image.src = resolvedURL;
          image.style.opacity = '1';
        }, 180);
      }

      function updateStory() {
        ticking = false;
        var viewportCenter = window.innerHeight * 0.5;
        var closestStep = null;
        var closestDistance = Infinity;

        steps.forEach(function (step) {
          var rect = step.getBoundingClientRect();
          if (rect.bottom <= 0 || rect.top >= window.innerHeight) return;

          var stepCenter = rect.top + rect.height / 2;
          var distance = Math.abs(stepCenter - viewportCenter);

          if (distance < closestDistance) {
            closestDistance = distance;
            closestStep = step;
          }
        });

        if (!closestStep) return;

        if (closestStep !== activeStep) {
          activeStep = closestStep;
          steps.forEach(function (step) {
            step.classList.toggle('is-active', step === activeStep);
          });
          changeImage(activeStep);
        }
      }

      function requestUpdate() {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(updateStory);
      }

      window.addEventListener('scroll', requestUpdate, { passive: true });
      window.addEventListener('resize', requestUpdate);

      steps.forEach(function (step) {
        step.addEventListener('click', function () {
          step.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
          });
        });
      });

      updateStory();
    });
  }

  /* -------------------- 3. FAQ ACCORDION -------------------- */
  function initFAQ() {
    var faqButtons = document.querySelectorAll('.svp-q button');
    faqButtons.forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var q = btn.parentElement;
        var ans = q.querySelector('.ans');
        var isOpen = q.classList.contains('open');

        document.querySelectorAll('.svp-q.open').forEach(function (o) {
          o.classList.remove('open');
          var a = o.querySelector('.ans');
          if (a) a.style.maxHeight = null;
        });

        if (!isOpen && ans) {
          q.classList.add('open');
          ans.style.maxHeight = ans.scrollHeight + 'px';
        }
      });
    });
  }

  /* -------------------- 4. SCROLL REVEAL OBSERVER -------------------- */
  function initScrollReveal() {
    var ROOT = document.querySelector('.svp');
    if (ROOT) ROOT.classList.add('svp-anim');

    try {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('in');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.14 });

      document.querySelectorAll('.svp .rv').forEach(function (el) {
        io.observe(el);
      });
    } catch (e) {
      document.querySelectorAll('.svp .rv').forEach(function (el) {
        el.classList.add('in');
      });
    }

    /* Failsafe to ensure content displays even if observer never triggers */
    setTimeout(function () {
      document.querySelectorAll('.svp .rv:not(.in)').forEach(function (el) {
        el.classList.add('in');
      });
    }, 1600);
  }

  /* -------------------- 5. COUNT-UP NUMERALS -------------------- */
  function initCountUp() {
    var numSec = document.querySelector('.svp-nums');
    if (!numSec || !('IntersectionObserver' in window)) return;

    var counted = false;
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting && !counted) {
          counted = true;
          document.querySelectorAll('.svp-nums [data-count]').forEach(function (n) {
            var end = +n.getAttribute('data-count');
            var t0 = null;
            function step(t) {
              if (!t0) t0 = t;
              var p = Math.min((t - t0) / 900, 1);
              n.textContent = Math.round(p * end);
              if (p < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
          });
        }
      });
    }, { threshold: 0.4 });

    cio.observe(numSec);
  }

  /* -------------------- 6. SWATCH SELECTOR (TAKE A CLOSER LOOK) -------------------- */
  function initSwatches() {
    var swatches = document.querySelectorAll('.svp-look .sw');
    var looks = document.querySelectorAll('.svp-look .look-img');
    var cap = document.getElementById('svpLookCap');

    swatches.forEach(function (sw) {
      sw.addEventListener('click', function () {
        var tgt = sw.getAttribute('data-target');
        swatches.forEach(function (s) { s.classList.remove('on'); });
        sw.classList.add('on');

        looks.forEach(function (img) {
          img.classList.toggle('hide', img.getAttribute('data-look') !== tgt);
        });

        if (cap) {
          cap.style.opacity = '0';
          setTimeout(function () {
            cap.innerHTML = sw.getAttribute('data-cap');
            cap.style.opacity = '1';
          }, 180);
        }
      });
    });
  }

  /* -------------------- 7. NEWSLETTER FORM HANDLER -------------------- */
  function initNewsletter() {
    var f = document.getElementById('svnlForm');
    if (f) {
      f.addEventListener('submit', function (e) {
        e.preventDefault();
        var ok = document.getElementById('svnlOk');
        if (ok) ok.style.display = 'block';
      });
    }
  }

  /* -------------------- BOOTSTRAP -------------------- */
  function initAll() {
    initHeroVideo();
    init3DTiltedGridHero();
    initSVPStory();
    initFAQ();
    initScrollReveal();
    initCountUp();
    initSwatches();
    initNewsletter();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }
  window.addEventListener('load', initSVPStory);
})();
