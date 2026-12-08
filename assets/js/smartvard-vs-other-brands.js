/**
 * Smartcare Smartvard vs Other Brands Interactive Showcase Script
 * 1:1 Parity with html/smartvard-vs-other-brands.html
 *
 * @package Smartcare
 */
(function() {
  'use strict';

  document.addEventListener('DOMContentLoaded', function() {
    var DEFAULT_IMAGE = "https://178smartcare.sg/wp-content/uploads/2026/10/gray003001-scaled.png";
    var SVG_FALLBACK = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='800' height='550' viewBox='0 0 800 550'><rect width='100%' height='100%' fill='%231f242d'/><text x='50%' y='50%' dominant-baseline='middle' text-anchor='middle' fill='%239aa0a6' font-family='sans-serif' font-size='20'>178 Smartcare - Smartvard System</text></svg>";

    var defaultServices = [
      {
        id: "01",
        title: "Smart Lifting & DC Motor",
        description: "Low-noise DC motor operating around 50 dB with smooth obstacle-detection safety stop for effortless daily operation.",
        type: "video",
        src: "https://178smartcare.sg/wp-content/uploads/2026/10/control-and-clarity.mp4",
        poster: DEFAULT_IMAGE
      },
      {
        id: "02",
        title: "Heated Drying & Airflow",
        description: "Combines 60°C heated drying with cool-breeze fan airflow to dry indoor laundry efficiently rain or shine, day or night.",
        type: "video",
        src: "https://178smartcare.sg/wp-content/uploads/2026/10/Heaters-and-Airflow.mp4",
        poster: DEFAULT_IMAGE
      },
      {
        id: "03",
        title: "IonHalo & DustHalo",
        description: "Built-in IonHalo + DustHalo releases active ions to neutralize germs, bacteria, odors, and allergens for fresher, hygienic fabrics.",
        type: "video",
        src: "https://178smartcare.sg/wp-content/uploads/2026/10/helios_scene004_ion_halo_V_withBG-UPDATED.mp4",
        poster: DEFAULT_IMAGE
      },
      {
        id: "04",
        title: "Double Scissor Mechanism",
        description: "Upgraded dual scissor mechanism that enhances structural stability and durability like never before.",
        type: "video",
        src: "https://178smartcare.sg/wp-content/uploads/2026/09/Double-Scissor-The-upgraded-enhances-stability-and-durability-like-never-before.mp4",
        poster: DEFAULT_IMAGE
      },
      {
        id: "05",
        title: "8 Poles",
        description: "Integrates with Smart Life and Tuya apps so you can start, stop, and adjust settings and LED lighting directly from your smartphone.",
        type: "video",
        src: "https://178smartcare.sg/wp-content/uploads/2026/09/scene001_assemble.mp4",
        poster: DEFAULT_IMAGE
      },
      {
        id: "06",
        title: "Smart App Control",
        description: "Integrates with Smart Life and Tuya apps so you can start, stop, and adjust settings and LED lighting directly from your smartphone.",
        type: "video",
        src: "https://178smartcare.sg/wp-content/uploads/2026/10/APP.mp4",
        poster: DEFAULT_IMAGE
      }
    ];

    var svtechServices = (window.svtechServicesData && window.svtechServicesData.length > 0)
      ? window.svtechServicesData
      : defaultServices;

    var svtechActiveIndex = 0;
    var svtechIsPaused = false;
    var svtechInView = true;
    var svtechInterval = null;
    var SVTECH_DURATION = 8000;
    var touchStartX = 0;
    var touchEndX = 0;
    var slidesBuilt = false;

    var tabsList = document.getElementById('svtechTabsList');
    var slidesContainer = document.getElementById('svtechSlidesContainer');
    var galleryWrapper = document.getElementById('svtechGalleryWrapper');

    function appendRetryParam(url, attempt) {
      if (!url) return url;
      var clean = url.replace(/([?&])sv_retry=\d+(&?)/, function(_, sep, trailing) {
        return trailing ? sep : '';
      }).replace(/[?&]$/, '');
      return clean + (clean.indexOf('?') === -1 ? '?' : '&') + 'sv_retry=' + attempt;
    }

    function handleImageError(imgElement) {
      if (!imgElement.getAttribute('data-tried-fallback')) {
        imgElement.setAttribute('data-tried-fallback', 'true');
        imgElement.src = DEFAULT_IMAGE;
      } else {
        imgElement.onerror = null;
        imgElement.src = SVG_FALLBACK;
      }
    }

    function setSlideVideoLoading(video, isLoading) {
      if (!video) return;
      if (video._svLoaderTimer) {
        clearTimeout(video._svLoaderTimer);
        video._svLoaderTimer = null;
      }
      var slide = video.closest('.svtech-slide');
      var loader = slide ? slide.querySelector('.svp-video-loader') : null;
      if (!loader) return;
      loader.classList.toggle('is-loading', !!isLoading);
      loader.setAttribute('aria-hidden', isLoading ? 'false' : 'true');
    }

    function scheduleSlideBuffering(video) {
      if (!video) return;
      if (video._svLoaderTimer) clearTimeout(video._svLoaderTimer);
      video._svLoaderTimer = setTimeout(function() {
        video._svLoaderTimer = null;
        var slide = video.closest('.svtech-slide');
        if (slide && slide.classList.contains('active') && svtechInView && (video.readyState < 3 || video.paused)) {
          setSlideVideoLoading(video, true);
        }
      }, 250);
    }

    function handleVideoError(videoElement) {
      var retries = parseInt(videoElement.dataset.svRetries || '0', 10);
      var origSrc = videoElement.getAttribute('data-src');
      if (origSrc && retries < 2) {
        retries += 1;
        videoElement.dataset.svRetries = String(retries);
        setSlideVideoLoading(videoElement, true);
        setTimeout(function() {
          videoElement.src = appendRetryParam(origSrc, retries);
          videoElement.load();
          var slide = videoElement.closest('.svtech-slide');
          if (slide && slide.classList.contains('active') && svtechInView) {
            videoElement.play().catch(function() {});
          }
        }, retries === 1 ? 1200 : 2800);
        return;
      }
      setSlideVideoLoading(videoElement, false);
      var parent = videoElement.parentElement;
      if (parent) {
        parent.innerHTML = '<img src="' + DEFAULT_IMAGE + '" alt="Smartvard Showcase">';
      }
    }

    function buildSlidesOnce() {
      if (slidesBuilt || !slidesContainer) return;
      slidesBuilt = true;

      slidesContainer.innerHTML = svtechServices.map(function(s, idx) {
        var isActive = idx === svtechActiveIndex;
        if (s.type === 'video') {
          return [
            '<div class="svtech-slide ' + (isActive ? 'active' : '') + '" data-slide-index="' + idx + '">',
              '<video data-src="' + s.src + '" poster="' + (s.poster || DEFAULT_IMAGE) + '" muted loop playsinline webkit-playsinline disablepictureinpicture preload="none" aria-label="Smartvard ' + s.title + '"></video>',
              '<div class="svp-video-loader is-loading" role="status" aria-live="polite" aria-hidden="false">',
                '<div class="svp-video-loader__shimmer" aria-hidden="true"></div>',
                '<div class="svp-video-loader__pill">',
                  '<span class="svp-video-loader__spinner" aria-hidden="true"></span>',
                  '<span class="svp-video-loader__text">Loading video\u2026</span>',
                '</div>',
              '</div>',
            '</div>'
          ].join('');
        } else {
          return [
            '<div class="svtech-slide ' + (isActive ? 'active' : '') + '" data-slide-index="' + idx + '">',
              '<img src="' + s.src + '" alt="Smartvard ' + s.title + '" loading="' + (idx === 0 ? 'eager' : 'lazy') + '">',
            '</div>'
          ].join('');
        }
      }).join('');

      slidesContainer.querySelectorAll('video').forEach(function(v) {
        v.addEventListener('loadstart', function() {
          if (v.readyState < 2) {
            setSlideVideoLoading(v, true);
          }
        });
        v.addEventListener('error', function() {
          handleVideoError(v);
        });
        v.addEventListener('waiting', function() {
          scheduleSlideBuffering(v);
        });
        v.addEventListener('stalled', function() {
          scheduleSlideBuffering(v);
        });
        v.addEventListener('canplay', function() {
          var slide = v.closest('.svtech-slide');
          if (slide && slide.classList.contains('active') && svtechInView) {
            if (v.paused) {
              v.play().catch(function() {});
            } else if (v.readyState >= 2) {
              setSlideVideoLoading(v, false);
            }
          }
        });
        v.addEventListener('playing', function() {
          v.dataset.svRetries = '0';
          setSlideVideoLoading(v, false);
        });
        v.addEventListener('timeupdate', function() {
          if (!v.paused && v.readyState >= 2) {
            setSlideVideoLoading(v, false);
          }
        });
      });

      slidesContainer.querySelectorAll('img').forEach(function(img) {
        img.addEventListener('error', function() {
          handleImageError(img);
        });
      });
    }

    function syncActiveSlideMedia() {
      if (!slidesContainer) return;
      var slides = slidesContainer.querySelectorAll('.svtech-slide');
      slides.forEach(function(slide, idx) {
        var isActive = idx === svtechActiveIndex;
        slide.classList.toggle('active', isActive);
        var video = slide.querySelector('video');
        if (!video) return;

        if (isActive && svtechInView) {
          video.muted = true;
          video.defaultMuted = true;
          video.playsInline = true;
          video.preload = 'auto';
          var dataSrc = video.getAttribute('data-src');
          if (dataSrc && !video.getAttribute('src')) {
            setSlideVideoLoading(video, true);
            video.setAttribute('src', dataSrc);
            try { video.load(); } catch (e) {}
          } else if (video.readyState < 2) {
            setSlideVideoLoading(video, true);
          }
          try {
            if (video.readyState >= 1) {
              video.currentTime = 0;
            }
          } catch (e) {}
          video.play().catch(function() {});
        } else if (!video.paused) {
          try { video.pause(); } catch (e) {}
        }
      });
    }

    function svtechRender(isUserAction) {
      if (!tabsList || !slidesContainer) return;

      buildSlidesOnce();

      tabsList.innerHTML = svtechServices.map(function(s, idx) {
        var isActive = idx === svtechActiveIndex;
        return [
          '<button class="svtech-tab-btn ' + (isActive ? 'active' : '') + '" data-tab-index="' + idx + '" type="button">',
            '<div class="svtech-progress-track">',
              (isActive && !svtechIsPaused ? '<div class="svtech-progress-bar"></div>' : ''),
            '</div>',
            '<span class="svtech-tab-num">/' + (s.id || ('0' + (idx + 1)).slice(-2)) + '</span>',
            '<div class="svtech-tab-info">',
              '<span class="svtech-tab-title">' + s.title + '</span>',
              '<div class="svtech-tab-desc-wrap">',
                '<p class="svtech-tab-desc">' + s.description + '</p>',
              '</div>',
            '</div>',
          '</button>'
        ].join('');
      }).join('');

      // Add click listeners to buttons
      tabsList.querySelectorAll('.svtech-tab-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
          var idx = parseInt(btn.getAttribute('data-tab-index'), 10);
          svtechSwitchTab(idx);
        });
      });

      syncActiveSlideMedia();

      if (isUserAction && window.innerWidth < 1024) {
        var activeBtn = tabsList.querySelectorAll('.svtech-tab-btn')[svtechActiveIndex];
        if (activeBtn) {
          activeBtn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
      }
    }

    if (galleryWrapper && 'IntersectionObserver' in window) {
      var galleryObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          svtechInView = entry.isIntersecting;
          syncActiveSlideMedia();
        });
      }, { rootMargin: '250px 0px', threshold: 0.01 });
      galleryObserver.observe(galleryWrapper);
    }

    function svtechSwitchTab(index) {
      svtechActiveIndex = index;
      svtechResetTimer();
      svtechRender(true);
    }

    function svtechNextSlide() {
      svtechActiveIndex = (svtechActiveIndex + 1) % svtechServices.length;
      svtechResetTimer();
      svtechRender(false);
    }

    function svtechPrevSlide() {
      svtechActiveIndex = (svtechActiveIndex - 1 + svtechServices.length) % svtechServices.length;
      svtechResetTimer();
      svtechRender(false);
    }

    function svtechStartTimer() {
      if (svtechInterval) clearInterval(svtechInterval);
      if (!svtechIsPaused) {
        svtechInterval = setInterval(svtechNextSlide, SVTECH_DURATION);
      }
    }

    function svtechResetTimer() {
      svtechStartTimer();
    }

    if (galleryWrapper) {
      galleryWrapper.addEventListener('touchstart', function(e) {
        touchStartX = e.changedTouches[0].screenX;
        svtechIsPaused = true;
        clearInterval(svtechInterval);
        svtechRender(false);
      }, { passive: true });

      galleryWrapper.addEventListener('touchend', function(e) {
        touchEndX = e.changedTouches[0].screenX;
        if (touchEndX < touchStartX - 50) {
          svtechNextSlide();
        } else if (touchEndX > touchStartX + 50) {
          svtechPrevSlide();
        }
        svtechIsPaused = false;
        svtechStartTimer();
        svtechRender(false);
      }, { passive: true });
    }

    if (tabsList && slidesContainer) {
      svtechRender(false);
      svtechStartTimer();
    }

    // Scroll reveal observer
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('in');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.1 });

      document.querySelectorAll('.reveal').forEach(function(el) {
        io.observe(el);
      });
    } else {
      document.querySelectorAll('.reveal').forEach(function(el) {
        el.classList.add('in');
      });
    }
  });
})();
