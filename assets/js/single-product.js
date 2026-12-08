/**
 * Smartcare Single Product Page JavaScript
 * 1:1 Parity with html/single-product.html with Dynamic WooCommerce Data Integration
 *
 * @package Smartcare
 */

(function () {
  'use strict';

  // Configure Meshopt decoder & modelCacheSize for Google <model-viewer> to support compressed GLBs (EXT_meshopt_compression)
  if (window.customElements) {
    customElements.whenDefined('model-viewer').then(function () {
      var ModelViewerElement = customElements.get('model-viewer');
      if (ModelViewerElement) {
        if (!ModelViewerElement.meshoptDecoderLocation) {
          ModelViewerElement.meshoptDecoderLocation = 'https://cdn.jsdelivr.net/npm/meshoptimizer@0.22.0/meshopt_decoder.js';
        }
        ModelViewerElement.modelCacheSize = 10;
      }
    });
  }

  /* ==========================================================================
     0. Top Product Configurator, Variations, Modals & 3D Viewer (from Old Theme)
     ========================================================================== */
  window.smartcareActiveColor = 'black';
  window.smartcareActiveVariationPrice = 0;

  window.smartcareRecalculateTotals = function () {
    var container = document.querySelector('.smartcare-product-container');
    if (!container) return;

    var basePrice = parseFloat(container.getAttribute('data-price')) || 0;
    if (basePrice <= 0) {
      var dispEl = document.getElementById('display-price');
      if (dispEl) {
        var rawText = (dispEl.textContent || dispEl.innerText || '').replace(/[^0-9.]/g, '');
        basePrice = parseFloat(rawText) || 0;
      }
    }

    var currencySymbol = container.getAttribute('data-currency-symbol') || '$';

    // Calculate total add-on cost from all option dropdowns
    var addonTotal = 0;
    var selects = document.querySelectorAll('.smartcare-attribute-select, select[name^="attribute_"]');

    for (var s = 0; s < selects.length; s++) {
      var sel = selects[s];
      if (!sel || !sel.options || sel.selectedIndex < 0) continue;
      var opt = sel.options[sel.selectedIndex];
      if (!opt) continue;

      var priceAttr = opt.getAttribute('data-price-add');
      var extra = 0;
      if (priceAttr !== null && priceAttr !== '' && !isNaN(parseFloat(priceAttr))) {
        extra = parseFloat(priceAttr);
      } else {
        var txt = opt.textContent || opt.innerText || '';
        var m = txt.match(/\(\+\s*\$?([0-9]+(?:\.[0-9]{1,2})?)\)/i);
        if (m) {
          extra = parseFloat(m[1]);
        } else {
          m = txt.match(/(?:Additional|\+)\s*\$?([0-9]+(?:\.[0-9]{1,2})?)/i);
          if (m) {
            extra = parseFloat(m[1]);
          } else {
            m = txt.match(/(?:\s|^)\$([0-9]+(?:\.[0-9]{1,2})?)/);
            if (m) extra = parseFloat(m[1]);
          }
        }
      }

      if (!isNaN(extra) && extra > 0) {
        addonTotal += extra;
      }
    }

    // Get Quantity
    var qtyInput = document.querySelector('input[name="quantity"]');
    var qty = 1;
    if (qtyInput) {
      qty = parseInt(qtyInput.value, 10) || 1;
    }
    if (qty < 1) qty = 1;

    var currentBase = (window.smartcareActiveVariationPrice && window.smartcareActiveVariationPrice > 0)
      ? window.smartcareActiveVariationPrice
      : basePrice;

    var subtotal = (currentBase + addonTotal) * qty;

    function formatMoney(amount) {
      return currencySymbol + Number(amount || 0).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    }

    // Update Subtotal element
    var subtotalEl = document.getElementById('smartcare-subtotal');
    if (subtotalEl) {
      subtotalEl.innerText = formatMoney(subtotal);
    }

    // Update mobile bar price
    var mobilePriceEl = document.getElementById('mobile-price');
    if (mobilePriceEl) {
      mobilePriceEl.innerText = formatMoney(subtotal);
    }

    // Update Installment breakdowns
    var grabAmtEl = document.getElementById('grab-installment-amount');
    if (grabAmtEl) {
      grabAmtEl.innerText = formatMoney(currentBase / 4);
    }
    var atomeAmtEl = document.getElementById('atome-installment-amount');
    if (atomeAmtEl) {
      atomeAmtEl.innerText = formatMoney(currentBase / 3);
    }
  };

  // Fast Client-Side Variation Matcher (Caches parsed JSON to eliminate main-thread lag)
  window.smartcareMatchVariation = function (skipTrigger) {
    var form = document.querySelector('form.variations_form');
    if (!form) return null;

    var variations = form._cachedVariations;
    if (!variations) {
      var variationsDataRaw = form.getAttribute('data-product_variations');
      if (!variationsDataRaw) return null;
      try {
        variations = JSON.parse(variationsDataRaw);
        form._cachedVariations = variations;
      } catch (e) {
        return null;
      }
    }

    if (!Array.isArray(variations) || !variations.length) return null;

    var currentAttrs = {};
    var selects = form.querySelectorAll('select[name^="attribute_"]');
    for (var i = 0; i < selects.length; i++) {
      var s = selects[i];
      if (s.name && s.value) {
        currentAttrs[s.name] = s.value;
      }
    }

    var matched = null;
    for (var v = 0; v < variations.length; v++) {
      var item = variations[v];
      if (!item || !item.attributes) continue;

      var isMatch = true;
      for (var attrKey in item.attributes) {
        if (item.attributes.hasOwnProperty(attrKey)) {
          var expectedVal = item.attributes[attrKey];
          if (expectedVal && expectedVal !== '') {
            var userVal = currentAttrs[attrKey];
            if (userVal !== undefined && userVal !== expectedVal) {
              isMatch = false;
              break;
            }
          }
        }
      }
      if (isMatch) {
        matched = item;
        break;
      }
    }

    if (!matched && variations.length > 0) {
      matched = variations[0];
    }

    var varIdInput = form.querySelector('input[name="variation_id"]');
    if (matched) {
      if (varIdInput) {
        varIdInput.value = matched.variation_id;
      }
      if (matched.display_price !== undefined) {
        window.smartcareActiveVariationPrice = parseFloat(matched.display_price) || 0;
      }
      if (matched.image && matched.image.src) {
        window.switchProductImage(matched.image.src, null);
      }
      var btn = form.querySelector('.single_add_to_cart_button');
      if (btn) {
        btn.classList.remove('disabled', 'wc-variation-selection-needed');
        btn.removeAttribute('disabled');
      }
      if (!skipTrigger && window.jQuery) {
        window.jQuery(form).trigger('found_variation', [matched]);
      }
    }
    return matched;
  };

  window.scrollProductGallery = function (direction) {
    var c = document.getElementById('product-gallery-carousel');
    if (!c) return;
    var step = Math.max(160, Math.floor(c.clientWidth * 0.65));
    c.scrollBy({ left: direction * step, behavior: 'smooth' });
  };

  window.switchProductImage = function (imgSrc, btn) {
    var mainImg = document.getElementById('product-main-image');
    if (mainImg && imgSrc && mainImg.getAttribute('src') !== imgSrc) {
      mainImg.src = imgSrc;
    }

    var thumbs = document.querySelectorAll('.thumb-btn');
    for (var i = 0; i < thumbs.length; i++) {
      thumbs[i].classList.remove('border-accentBlue', 'border-cyan-400', 'active');
      thumbs[i].classList.add('border-transparent');
    }
    if (btn) {
      btn.classList.remove('border-transparent');
      btn.classList.add('border-accentBlue', 'active');
      var btnIdx = btn.getAttribute('data-gallery-index');
      if (btnIdx !== null) {
        window.smartcareCurrentGalleryIdx = parseInt(btnIdx, 10);
      }
      var modal = document.getElementById('popup-3d-modal');
      var modalOpen = modal && !modal.classList.contains('hidden');
      if (!modalOpen && typeof btn.scrollIntoView === 'function') {
        btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
      }
    } else if (imgSrc) {
      for (var t = 0; t < thumbs.length; t++) {
        var tImg = thumbs[t].querySelector('img');
        var tOnclick = thumbs[t].getAttribute('onclick') || '';
        if (tOnclick.indexOf(imgSrc) !== -1 || (tImg && (tImg.src === imgSrc || (tImg.getAttribute('src') === imgSrc)))) {
          thumbs[t].classList.remove('border-transparent');
          thumbs[t].classList.add('border-accentBlue', 'active');
          var bIdx = thumbs[t].getAttribute('data-gallery-index');
          if (bIdx !== null) {
            window.smartcareCurrentGalleryIdx = parseInt(bIdx, 10);
          }
          break;
        }
      }
    }
  };

  window.selectColour = function (colourVal, colourName, btn, attrName) {
    if (btn && (typeof btn === 'string' || (!btn.nodeType && !btn.jquery))) {
      attrName = btn;
      btn = colourName;
      colourName = colourVal;
    }
    if (!colourName) colourName = colourVal;

    var textSpan = document.getElementById('selected-colour-text');
    if (textSpan) textSpan.innerText = colourName;

    var isWhite = /white/i.test(colourName) || /white/i.test(colourVal);
    window.smartcareActiveColor = isWhite ? 'white' : 'black';

    // Update circular swatches
    var swatches = document.querySelectorAll('.colour-swatch-circle');
    for (var i = 0; i < swatches.length; i++) {
      swatches[i].classList.remove('active-swatch');
      swatches[i].classList.add('inactive-swatch');
      var check = swatches[i].querySelector('svg, i');
      if (check) check.style.display = 'none';
    }

    if (btn) {
      btn.classList.remove('inactive-swatch');
      btn.classList.add('active-swatch');
      var activeCheck = btn.querySelector('svg, i');
      if (activeCheck) activeCheck.style.display = 'inline-block';
    }

    // Sync with WooCommerce attribute select
    if (attrName) {
      var sel = document.querySelector('select[name="' + attrName + '"]');
      if (sel) {
        var foundIdx = -1;
        var vLow = (colourVal || '').toLowerCase();
        var nLow = (colourName || '').toLowerCase();
        for (var sIdx = 0; sIdx < sel.options.length; sIdx++) {
          var o = sel.options[sIdx];
          var oV = (o.value || '').toLowerCase();
          var oT = (o.text || '').toLowerCase();
          if (oV === vLow || oT === nLow || oV === nLow || oT === vLow) {
            foundIdx = sIdx;
            break;
          }
        }
        if (foundIdx >= 0) {
          sel.selectedIndex = foundIdx;
        } else {
          sel.value = colourVal;
        }
        var evt = document.createEvent('HTMLEvents');
        evt.initEvent('change', true, false);
        sel.dispatchEvent(evt);
        if (window.jQuery && !isSwitching3D) {
          window.jQuery(sel).trigger('change');
        }
      }
    }

    if (window.smartcareMatchVariation) {
      window.smartcareMatchVariation(isSwitching3D);
    }
    if (window.smartcareRecalculateTotals) {
      window.smartcareRecalculateTotals();
    }

    var modal = document.getElementById('popup-3d-modal');
    if (modal && !modal.classList.contains('hidden') && !isSwitching3D) {
      var viewer = document.getElementById('popup-model-viewer');
      if (viewer && viewer.getAttribute('data-has-variations') === '1') {
        window.switch3DModelColor(window.smartcareActiveColor, null, true);
      }
    }
  };

  var isSwitching3D = false;
  var loaderSafetyTimeout = null;
  var preloaded3DUrls = {};
  var parsedGlbMaterialsCache = {};

  // Exact White variation PBR material overrides extracted from Smartvard GLB headers
  var WHITE_MATERIAL_BY_NAME = {
    // X6 Pro
    'mat104.001': { baseColorFactor: [0.9016331434249878, 0.9016331434249878, 0.9016331434249878, 1], roughnessFactor: 0.7654545307159424, metallicFactor: 0 },
    'mat104.004': { baseColorFactor: [0.08964906632900238, 0.08964906632900238, 0.08964906632900238, 1], roughnessFactor: 0.6163636445999146, metallicFactor: 0 },
    'mat221.002': { baseColorFactor: [0.6373282074928284, 0.6373282074928284, 0.6373282074928284, 1], roughnessFactor: 0.5, metallicFactor: 0.5963636636734009 },
    // Helios
    'matte gray.001': { baseColorFactor: [0.4592730402946472, 0.4592730402946472, 0.4592730402946472, 1], roughnessFactor: 0.6654545068740845, metallicFactor: 0 },
    'Material.009':   { baseColorFactor: [1, 1, 1, 1], roughnessFactor: 0.6781818270683289, metallicFactor: 0 },
    // HexaGale
    'matte black':  { baseColorFactor: [0.8304515480995178, 0.8304515480995178, 0.8304515480995178, 1], roughnessFactor: 0.6763635873794556, metallicFactor: 1 },
    'Material.010': { baseColorFactor: [0.5355369448661804, 0.5355369448661804, 0.5355369448661804, 1], roughnessFactor: 1, metallicFactor: 0 },
    // X7 Basic
    'mat368.001':   { baseColorFactor: [0.881134569644928, 0.881134569644928, 0.881134569644928, 1], roughnessFactor: 0.6527272462844849, metallicFactor: 0 },
    'mat368.004':   { baseColorFactor: [0.3852182626724243, 0.3852182626724243, 0.3852182626724243, 1], roughnessFactor: 0.6527272462844849, metallicFactor: 0 },
    'Material.002': { baseColorFactor: [0.2267889678478241, 0.2267889678478241, 0.2267889678478241, 1], roughnessFactor: 0.2454545497894287, metallicFactor: 0 },
    'mat368.003':   { baseColorFactor: [0.5820475220680237, 0.5820475220680237, 0.5820475220680237, 1], roughnessFactor: 0.281818151473999, metallicFactor: 1 },
    // X7 Premium
    'mat157.001':   { baseColorFactor: [0.9298585653305054, 0.9298585653305054, 0.9298585653305054, 1], roughnessFactor: 0.41636356711387634, metallicFactor: 0 },
    'mat157.005':   { baseColorFactor: [0.004960996098816395, 0.004960996098816395, 0.004960996098816395, 1], roughnessFactor: 0.2672727108001709, metallicFactor: 0 }
  };

  function withGlbVersion(url) {
    if (!url) return '';
    return url.indexOf('?') === -1 ? (url + '?v=orig2') : url;
  }

  function preload3DModel(url) {
    var vUrl = withGlbVersion(url);
    if (!vUrl || preloaded3DUrls[vUrl]) return;
    preloaded3DUrls[vUrl] = true;
    try {
      if (window.fetch) {
        fetch(vUrl, { mode: 'cors', credentials: 'omit' }).catch(function () {});
      }
    } catch (e) {}
  }

  // Lightweight 512KB Range header parser to extract GLTF materials from White GLB without downloading the 50MB-85MB mesh
  function fetchGlbMaterialsHeader(url) {
    if (!url || parsedGlbMaterialsCache[url] || !window.fetch) return;
    parsedGlbMaterialsCache[url] = 'pending';
    fetch(url, {
      mode: 'cors',
      credentials: 'omit',
      headers: { 'Range': 'bytes=0-600000' }
    }).then(function (res) {
      if (!res || (!res.ok && res.status !== 206)) return null;
      return res.arrayBuffer();
    }).then(function (buf) {
      if (!buf || buf.byteLength < 24) return;
      var view = new DataView(buf);
      var magic = view.getUint32(0, true);
      if (magic !== 0x46546C67) return; // 'glTF'
      var jsonLen = view.getUint32(12, true);
      if (buf.byteLength < 20 + jsonLen) return;
      var decoder = new TextDecoder('utf-8');
      var jsonStr = decoder.decode(new Uint8Array(buf, 20, jsonLen));
      var parsed = JSON.parse(jsonStr);
      if (parsed && Array.isArray(parsed.materials)) {
        parsedGlbMaterialsCache[url] = parsed.materials;
      }
    }).catch(function () {});
  }

  // Instant 0.05ms GPU Material Variation Switcher via <model-viewer> Scene Graph API
  function applyColorToModelMaterials(viewer, colorKey) {
    if (!viewer || !viewer.model || !viewer.model.materials) return false;
    var mats = viewer.model.materials;
    if (!mats || !mats.length) return false;

    // Snapshot original Black materials on first access
    if (!viewer._initialBlackMaterials) {
      viewer._initialBlackMaterials = [];
      for (var i = 0; i < mats.length; i++) {
        var pbrInit = mats[i].pbrMetallicRoughness;
        var bcf = (pbrInit && pbrInit.baseColorFactor) ? pbrInit.baseColorFactor : [1, 1, 1, 1];
        viewer._initialBlackMaterials.push({
          name: mats[i].name || '',
          baseColorFactor: [bcf[0], bcf[1], bcf[2], bcf[3]],
          roughnessFactor: (pbrInit && typeof pbrInit.roughnessFactor === 'number') ? pbrInit.roughnessFactor : 1,
          metallicFactor: (pbrInit && typeof pbrInit.metallicFactor === 'number') ? pbrInit.metallicFactor : 1
        });
      }
    }

    if (colorKey !== 'white') {
      // Restore Black materials in-place on GPU
      for (var b = 0; b < mats.length; b++) {
        var orig = viewer._initialBlackMaterials[b];
        var pbrB = mats[b].pbrMetallicRoughness;
        if (orig && pbrB) {
          if (typeof pbrB.setBaseColorFactor === 'function') pbrB.setBaseColorFactor(orig.baseColorFactor);
          if (typeof pbrB.setRoughnessFactor === 'function') pbrB.setRoughnessFactor(orig.roughnessFactor);
          if (typeof pbrB.setMetallicFactor === 'function')  pbrB.setMetallicFactor(orig.metallicFactor);
        }
      }
      return true;
    }

    // Apply White materials in-place on GPU
    var srcWhite = viewer.getAttribute('data-src-white') || '';
    var headerMats = (srcWhite && Array.isArray(parsedGlbMaterialsCache[srcWhite])) ? parsedGlbMaterialsCache[srcWhite] : null;

    if (headerMats && headerMats.length === mats.length) {
      for (var w = 0; w < mats.length; w++) {
        var hm = headerMats[w] && headerMats[w].pbrMetallicRoughness ? headerMats[w].pbrMetallicRoughness : {};
        var pbrW = mats[w].pbrMetallicRoughness;
        if (pbrW) {
          var targetColor = Array.isArray(hm.baseColorFactor) ? hm.baseColorFactor : [1, 1, 1, 1];
          var targetRough = (typeof hm.roughnessFactor === 'number') ? hm.roughnessFactor : 1;
          var targetMetal = (typeof hm.metallicFactor === 'number') ? hm.metallicFactor : 1;
          if (typeof pbrW.setBaseColorFactor === 'function') pbrW.setBaseColorFactor(targetColor);
          if (typeof pbrW.setRoughnessFactor === 'function') pbrW.setRoughnessFactor(targetRough);
          if (typeof pbrW.setMetallicFactor === 'function')  pbrW.setMetallicFactor(targetMetal);
        }
      }
      return true;
    }

    // Instant preset lookup by material name (works immediately before Range header finishes)
    var hasX6Mat = false;
    for (var checkIdx = 0; checkIdx < mats.length; checkIdx++) {
      if (mats[checkIdx].name === 'mat104.001') {
        hasX6Mat = true;
        break;
      }
    }

    var appliedAny = false;
    for (var mIdx = 0; mIdx < mats.length; mIdx++) {
      var matName = mats[mIdx].name || '';
      var preset = WHITE_MATERIAL_BY_NAME[matName];
      if (!preset && hasX6Mat && matName === 'Material') {
        preset = { baseColorFactor: [0.018838217481970787, 0.018838217481970787, 0.018838217481970787, 1], roughnessFactor: 0.6381818056106567, metallicFactor: 0 };
      }
      if (preset && mats[mIdx].pbrMetallicRoughness) {
        var pbrP = mats[mIdx].pbrMetallicRoughness;
        if (typeof pbrP.setBaseColorFactor === 'function') pbrP.setBaseColorFactor(preset.baseColorFactor);
        if (typeof pbrP.setRoughnessFactor === 'function') pbrP.setRoughnessFactor(preset.roughnessFactor);
        if (typeof pbrP.setMetallicFactor === 'function')  pbrP.setMetallicFactor(preset.metallicFactor);
        appliedAny = true;
      }
    }
    return appliedAny;
  }

  window.show3DError = function (msg) {
    clearTimeout(loaderSafetyTimeout);
    var card = document.getElementById('popup-3d-loading-card');
    if (!card) return;
    var titleEl = document.getElementById('popup-3d-loading-title') || card.querySelector('.popup-3d-loading-title');
    var trackEl = card.querySelector('.popup-3d-progress-track');
    var spinEl  = card.querySelector('.popup-3d-spinner-ring');
    var pctEl   = document.getElementById('popup-3d-progress-pct');
    if (titleEl) {
      titleEl.innerHTML = '<span style="color:#f87171;font-weight:700;display:block;margin-bottom:6px;font-size:14px;">⚠️ 3D Model Not Found / Blocked</span>' +
        '<span style="font-size:12px;color:#94a3b8;display:block;max-width:320px;line-height:1.45;">' + (msg || 'Could not load .glb model. Please verify the URL or upload the file to your local Media Library.') + '</span>';
    }
    if (trackEl) trackEl.style.display = 'none';
    if (spinEl)  spinEl.style.display = 'none';
    if (pctEl)   pctEl.style.display = 'none';
    card.classList.remove('hidden');
    card.style.removeProperty('opacity');
    card.style.removeProperty('visibility');
  };

  window.show3DLoader = function (title) {
    var card = document.getElementById('popup-3d-loading-card');
    if (!card) return;
    var titleEl = document.getElementById('popup-3d-loading-title') || card.querySelector('.popup-3d-loading-title');
    var trackEl = card.querySelector('.popup-3d-progress-track');
    var fillEl  = document.getElementById('popup-3d-progress-bar');
    var pctEl   = document.getElementById('popup-3d-progress-pct');
    var spinEl  = card.querySelector('.popup-3d-spinner-ring');

    if (titleEl) {
      titleEl.innerHTML = '<span style="color:#ffffff;font-weight:600;display:block;">' + (title || 'Loading 3D Model...') + '</span>';
    }
    if (trackEl) trackEl.style.display = 'block';
    if (spinEl)  spinEl.style.display = 'block';
    if (pctEl) {
      pctEl.style.display = 'block';
      pctEl.textContent = '15%';
    }
    if (fillEl) {
      fillEl.style.width = '15%';
    }

    card.classList.remove('hidden');
    card.style.removeProperty('opacity');
    card.style.removeProperty('visibility');

    var viewer = document.getElementById('popup-model-viewer');
    if (viewer) {
      viewer._isModelLoading = true;
      viewer.style.opacity = '1';
      viewer.style.filter = 'none';
      viewer.autoRotate = true;
    }

    clearTimeout(loaderSafetyTimeout);
    loaderSafetyTimeout = setTimeout(function () {
      window.hide3DLoader();
    }, 45000);
  };

  window.hide3DLoader = function () {
    clearTimeout(loaderSafetyTimeout);
    var viewer = document.getElementById('popup-model-viewer');
    if (viewer) {
      viewer._isModelLoading = false;
      viewer.style.opacity = '1';
      viewer.style.filter = 'none';
      viewer.autoRotate = true;
      if (typeof viewer.jumpCameraToGoal === 'function') {
        viewer.jumpCameraToGoal();
      }
    }
    var card = document.getElementById('popup-3d-loading-card');
    if (card) {
      card.classList.add('hidden');
      card.style.removeProperty('opacity');
      card.style.removeProperty('visibility');
    }
  };

  function ensureModelCanvasVisible(viewer) {
    if (!viewer) return;
    if (typeof viewer.dismissPoster === 'function') {
      viewer.dismissPoster();
    }
    if (typeof viewer.jumpCameraToGoal === 'function') {
      viewer.jumpCameraToGoal();
    }
  }

  function initModelViewerListeners() {
    var viewer = document.getElementById('popup-model-viewer');
    if (!viewer || viewer._listenersBound) return;
    viewer._listenersBound = true;

    var srcWhite = viewer.getAttribute('data-src-white') || '';
    if (srcWhite) {
      fetchGlbMaterialsHeader(srcWhite);
    }

    viewer.addEventListener('load', function () {
      viewer._isModelLoading = false;
      var barEl   = document.getElementById('popup-3d-progress-bar');
      var pctEl   = document.getElementById('popup-3d-progress-pct');
      var titleEl = document.getElementById('popup-3d-loading-title');

      if (barEl) barEl.style.width = '100%';
      if (pctEl) pctEl.textContent = '100%';
      if (titleEl) {
        titleEl.innerHTML = '<span style="color:#38bdf8;font-weight:600;display:block;">✨ 3D Model Ready</span>';
      }

      viewer.style.opacity = '1';
      viewer.style.filter = 'none';
      viewer.autoRotate = true;

      // Apply selected color variation immediately on load (0.05ms GPU material update)
      var activeColor = window.smartcareActiveColor || 'black';
      applyColorToModelMaterials(viewer, activeColor);

      ensureModelCanvasVisible(viewer);
      window.dispatchEvent(new Event('resize'));

      requestAnimationFrame(function () {
        ensureModelCanvasVisible(viewer);
        window.hide3DLoader();
      });
    });

    viewer.addEventListener('progress', function (event) {
      var barEl   = document.getElementById('popup-3d-progress-bar');
      var pctEl   = document.getElementById('popup-3d-progress-pct');
      var titleEl = document.getElementById('popup-3d-loading-title');

      if (event.detail && typeof event.detail.totalProgress === 'number') {
        var pct = Math.min(99, Math.max(15, Math.round(event.detail.totalProgress * 100)));
        if (barEl) barEl.style.width = pct + '%';
        if (pctEl) pctEl.textContent = pct + '%';

        if (pct >= 95 && titleEl) {
          var activeName = (window.smartcareActiveColor === 'white' ? 'White' : 'Black');
          titleEl.innerHTML = '<span style="color:#ffffff;font-weight:600;display:block;">Rendering ' + activeName + ' Model...</span>';
        }
      }
    });

    viewer.addEventListener('error', function (err) {
      console.warn('3D Model load notice:', err);
      var currentSrc = viewer.getAttribute('src') || '';
      var fallbackSrc = viewer.getAttribute('data-src-white') || viewer.getAttribute('data-default-src') || '';
      if (fallbackSrc && currentSrc.indexOf(fallbackSrc) === -1 && !viewer._retriedFallback) {
        viewer._retriedFallback = true;
        viewer.setAttribute('src', withGlbVersion(fallbackSrc));
        return;
      }
      window.hide3DLoader();
    });
  }

  window.open3DModal = function () {
    var modal = document.getElementById('popup-3d-modal');
    if (!modal) return;

    if (modal.parentNode !== document.body) {
      document.body.appendChild(modal);
    }

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    // Pause background Section 1 3D viewer while modal is open so 100% of GPU goes to modal
    var modernViewer = document.getElementById('modern-design-model-viewer');
    if (modernViewer) {
      modernViewer.autoRotate = false;
    }

    var viewer = document.getElementById('popup-model-viewer');
    if (!viewer) return;

    initModelViewerListeners();

    var hasVariations = (viewer.getAttribute('data-has-variations') === '1');
    var defaultSrc = viewer.getAttribute('data-default-src') || '';
    var srcBlack = viewer.getAttribute('data-src-black') || '';
    var srcWhite = viewer.getAttribute('data-src-white') || '';

    // Always use base geometry URL (srcBlack) so it shares cache with Section 1 and switches colors via GPU materials
    var baseSrc = withGlbVersion(srcBlack || defaultSrc || srcWhite);
    var activeColor = window.smartcareActiveColor || 'black';

    if (hasVariations) {
      window.updateModalDots(activeColor === 'white' ? 'white' : 'black');
      if (srcWhite && srcWhite !== srcBlack) {
        fetchGlbMaterialsHeader(srcWhite);
      }
    }

    if (!baseSrc) {
      window.show3DError('No 3D model file (.glb) URL configured in WP Admin for this product.');
      return;
    }

    var currentSrc = viewer.getAttribute('src') || '';
    var colorName = (activeColor === 'white' ? 'White' : 'Black');

    if (currentSrc !== baseSrc) {
      viewer._retriedFallback = false;
      window.show3DLoader('Loading ' + colorName + ' Model...');
      requestAnimationFrame(function () {
        viewer.setAttribute('src', baseSrc);
        window.dispatchEvent(new Event('resize'));
      });
    } else {
      window.dispatchEvent(new Event('resize'));
      if (viewer.loaded && viewer.model) {
        applyColorToModelMaterials(viewer, activeColor);
        ensureModelCanvasVisible(viewer);
        window.hide3DLoader();
      } else {
        window.show3DLoader('Loading ' + colorName + ' Model...');
      }
    }
  };

  window.close3DModal = function () {
    var modal = document.getElementById('popup-3d-modal');
    if (modal) {
      modal.classList.add('hidden');
      document.body.style.overflow = '';
    }
    window.hide3DLoader();

    var viewer = document.getElementById('popup-model-viewer');
    if (viewer && viewer.loaded) {
      viewer.autoRotate = false;
    }

    var modernViewer = document.getElementById('modern-design-model-viewer');
    if (modernViewer && modernViewer.loaded) {
      modernViewer.autoRotate = true;
    }
  };

  window.close3DModalBackdrop = function (e) {
    if (e && e.target && (e.target.id === 'popup-3d-modal' || e.target.classList.contains('popup-3d-modal-overlay'))) {
      window.close3DModal();
    }
  };

  window.updateModalDots = function (colorKey) {
    var dotBlack = document.getElementById('modal-dot-black');
    var dotWhite = document.getElementById('modal-dot-white');
    if (!dotBlack || !dotWhite) return;

    if (colorKey === 'white') {
      dotWhite.classList.add('active');
      dotBlack.classList.remove('active');
      var checkW = dotWhite.querySelector('svg, i');
      var checkB = dotBlack.querySelector('svg, i');
      if (checkW) checkW.style.display = 'inline-block';
      if (checkB) checkB.style.display = 'none';
    } else {
      dotBlack.classList.add('active');
      dotWhite.classList.remove('active');
      var checkW = dotWhite.querySelector('svg, i');
      var checkB = dotBlack.querySelector('svg, i');
      if (checkW) checkW.style.display = 'none';
      if (checkB) checkB.style.display = 'inline-block';
    }
  };

  window.switch3DModelColor = function (colorKey, btn, skipPageSync) {
    var viewer = document.getElementById('popup-model-viewer');
    if (!viewer) return;

    var hasVariations = (viewer.getAttribute('data-has-variations') === '1');
    if (!hasVariations) return;

    window.smartcareActiveColor = colorKey;
    window.updateModalDots(colorKey);

    initModelViewerListeners();

    // If model is already loaded, switch materials in-place on the GPU in 0.05ms (zero reload!)
    if (viewer.loaded && viewer.model) {
      var switchedInPlace = applyColorToModelMaterials(viewer, colorKey);
      if (switchedInPlace) {
        ensureModelCanvasVisible(viewer);
        window.hide3DLoader();
      }
    }

    // Defer background page swatch sync to next frame so 3D material swap is 0ms instant
    if (!skipPageSync) {
      setTimeout(function () {
        isSwitching3D = true;
        var swatches = document.querySelectorAll('.colour-swatch-circle');
        for (var i = 0; i < swatches.length; i++) {
          var cType = swatches[i].getAttribute('data-color-type');
          if (cType === colorKey) {
            swatches[i].click();
            break;
          }
        }
        isSwitching3D = false;
      }, 0);
    }
  };

  window.updateQty = function (change) {
    var qtyValue = document.getElementById('qty-value');
    var current = parseInt(qtyValue ? qtyValue.innerText : 1, 10) || 1;
    var next = Math.max(1, current + change);
    if (qtyValue) qtyValue.innerText = next;

    var inputs = document.querySelectorAll('input[name="quantity"]');
    for (var i = 0; i < inputs.length; i++) {
      inputs[i].value = next;
    }
    if (window.smartcareRecalculateTotals) {
      window.smartcareRecalculateTotals();
    }
  };

  window.handleAddToCart = function () {
    var form = document.querySelector('form.cart');
    if (!form) return;

    if (window.smartcareMatchVariation) {
      window.smartcareMatchVariation();
    }

    var varIdInput = form.querySelector('input[name="variation_id"]');
    if (varIdInput && (!varIdInput.value || varIdInput.value === '0')) {
      var rawVars = form.getAttribute('data-product_variations');
      if (rawVars) {
        try {
          var parsed = JSON.parse(rawVars);
          if (parsed && parsed.length && parsed[0].variation_id) {
            varIdInput.value = parsed[0].variation_id;
          }
        } catch (e) {}
      }
    }

    var submitBtn = form.querySelector('.single_add_to_cart_button');
    if (submitBtn) {
      submitBtn.click();
    } else {
      form.submit();
    }
  };

  // Modals
  window.openGrabModal = function () {
    var m = document.getElementById('grab-info-modal');
    if (!m) return;
    if (m.parentNode !== document.body) document.body.appendChild(m);
    m.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  };
  window.closeGrabModal = function () {
    var m = document.getElementById('grab-info-modal');
    if (m) {
      m.classList.add('hidden');
      document.body.style.overflow = '';
    }
  };
  window.closeGrabModalBackdrop = function (e) {
    if (e && e.target && (e.target.id === 'grab-info-modal' || e.target.classList.contains('smartcare-modal-overlay'))) {
      window.closeGrabModal();
    }
  };

  window.openAtomeModal = function () {
    var m = document.getElementById('atome-info-modal');
    if (!m) return;
    if (m.parentNode !== document.body) document.body.appendChild(m);
    m.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    var img = m.querySelector('img');
    if (img) {
      var realSrc = img.getAttribute('data-src') || img.getAttribute('data-lazy-src') || img.getAttribute('src');
      if (realSrc && img.getAttribute('src') !== realSrc) img.setAttribute('src', realSrc);
      img.removeAttribute('loading');
    }
  };
  window.closeAtomeModal = function () {
    var m = document.getElementById('atome-info-modal');
    if (m) {
      m.classList.add('hidden');
      document.body.style.overflow = '';
    }
  };
  window.closeAtomeModalBackdrop = function (e) {
    if (e && e.target && (e.target.id === 'atome-info-modal' || e.target.classList.contains('smartcare-modal-overlay'))) {
      window.closeAtomeModal();
    }
  };

  window.openInstallationGuideModal = function () {
    var m = document.getElementById('installation-guide-modal');
    if (!m) return;
    if (m.parentNode !== document.body) document.body.appendChild(m);
    m.classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    // Force swap lazyload placeholder to actual image src if LiteSpeed / Jetpack intercepted it
    var img = m.querySelector('img');
    if (img) {
      var realSrc = img.getAttribute('data-src') || img.getAttribute('data-lazy-src') || img.getAttribute('data-original') || img.getAttribute('src');
      if (realSrc && (!img.getAttribute('src') || img.getAttribute('src').indexOf('data:image') === 0 || img.getAttribute('src') !== realSrc)) {
        img.setAttribute('src', realSrc);
      }
      img.removeAttribute('loading');
    }
  };
  window.closeInstallationGuideModal = function () {
    var m = document.getElementById('installation-guide-modal');
    if (m) {
      m.classList.add('hidden');
      document.body.style.overflow = '';
    }
  };
  window.closeInstallationGuideModalBackdrop = function (e) {
    if (e && e.target && (e.target.id === 'installation-guide-modal' || e.target.classList.contains('smartcare-modal-overlay'))) {
      window.closeInstallationGuideModal();
    }
  };

  document.addEventListener('keydown', function (e) {
    var mLight = document.getElementById('product-gallery-lightbox');
    var isLightOpen = mLight && !mLight.classList.contains('hidden');

    if (e.key === 'Escape' || e.keyCode === 27) {
      if (isLightOpen) {
        window.closeGalleryLightbox();
        return;
      }
      var m3d = document.getElementById('popup-3d-modal');
      if (m3d && !m3d.classList.contains('hidden')) {
        window.close3DModal();
      }
      var mGrab = document.getElementById('grab-info-modal');
      if (mGrab && !mGrab.classList.contains('hidden')) {
        window.closeGrabModal();
      }
      var mAtome = document.getElementById('atome-info-modal');
      if (mAtome && !mAtome.classList.contains('hidden')) {
        window.closeAtomeModal();
      }
      var mGuide = document.getElementById('installation-guide-modal');
      if (mGuide && !mGuide.classList.contains('hidden')) {
        window.closeInstallationGuideModal();
      }
    } else if (isLightOpen && (e.key === 'ArrowLeft' || e.keyCode === 37)) {
      window.galleryLightboxNavigate(-1);
    } else if (isLightOpen && (e.key === 'ArrowRight' || e.keyCode === 39)) {
      window.galleryLightboxNavigate(1);
    }
  });

  // Attach change listener for option selects
  document.addEventListener('change', function (e) {
    if (e.target && (e.target.classList.contains('smartcare-attribute-select') || (e.target.name && e.target.name.indexOf('attribute_') === 0))) {
      if (window.smartcareMatchVariation) window.smartcareMatchVariation();
      window.smartcareRecalculateTotals();
    }
  });

  /* ==========================================================================
     0.1 Product Gallery Lightbox Controller
     ========================================================================== */
  window.smartcareCurrentGalleryIdx = 0;
  window.smartcareGalleryImages = [];

  function initGalleryLightboxData() {
    var dataEl = document.getElementById('smartcare-product-gallery-data');
    if (dataEl && dataEl.textContent) {
      try {
        var parsed = JSON.parse(dataEl.textContent);
        if (Array.isArray(parsed) && parsed.length > 0) {
          window.smartcareGalleryImages = parsed;
        }
      } catch (err) {
        console.warn('Smartcare: Could not parse gallery data JSON', err);
      }
    }
    // Fallback: If empty, scrape from stage and thumbnails
    if (!window.smartcareGalleryImages || window.smartcareGalleryImages.length === 0) {
      var stageImg = document.getElementById('product-main-image');
      var list = [];
      if (stageImg && stageImg.src) {
        list.push({ full: stageImg.src, thumb: stageImg.src, alt: stageImg.alt || '' });
      }
      var thumbs = document.querySelectorAll('.thumb-btn img');
      for (var ti = 0; ti < thumbs.length; ti++) {
        var tSrc = thumbs[ti].src;
        var pBtn = thumbs[ti].closest('.thumb-btn');
        var fullSrc = tSrc;
        if (pBtn && pBtn.getAttribute('onclick')) {
          var m = pBtn.getAttribute('onclick').match(/switchProductImage\(['"]([^'"]+)['"]/);
          if (m && m[1]) fullSrc = m[1];
        }
        var exists = false;
        for (var li = 0; li < list.length; li++) {
          if (list[li].full === fullSrc) { exists = true; break; }
        }
        if (!exists) {
          list.push({ full: fullSrc, thumb: tSrc, alt: thumbs[ti].alt || '' });
        }
      }
      window.smartcareGalleryImages = list;
    }
  }

  window.openGalleryLightbox = function (idx) {
    initGalleryLightboxData();
    var modal = document.getElementById('product-gallery-lightbox');
    if (!modal) return;

    if (modal.parentNode !== document.body) {
      document.body.appendChild(modal);
    }

    var images = window.smartcareGalleryImages;
    if (!images || images.length === 0) return;

    if (typeof idx === 'number' && idx >= 0 && idx < images.length) {
      window.smartcareCurrentGalleryIdx = idx;
    } else {
      // Find matching index based on current stage image src
      var mainImg = document.getElementById('product-main-image');
      var curSrc = mainImg ? (mainImg.getAttribute('src') || mainImg.src) : '';
      var foundIdx = -1;
      if (curSrc) {
        for (var i = 0; i < images.length; i++) {
          var itemSrc = images[i].full || images[i].thumb || '';
          if (itemSrc === curSrc || (itemSrc && curSrc.indexOf(itemSrc.split('/').pop()) !== -1)) {
            foundIdx = i;
            break;
          }
        }
      }
      window.smartcareCurrentGalleryIdx = (foundIdx >= 0) ? foundIdx : (window.smartcareCurrentGalleryIdx || 0);
    }

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    window.updateGalleryLightboxView(true);
    setupLightboxSwipeAndPan();
  };

  window.closeGalleryLightbox = function () {
    var modal = document.getElementById('product-gallery-lightbox');
    if (modal) {
      modal.classList.add('hidden');
      document.body.style.overflow = '';
      if (document.fullscreenElement && typeof document.exitFullscreen === 'function') {
        document.exitFullscreen().catch(function () {});
      }
      var wrap = document.getElementById('gallery-lightbox-img-wrap');
      if (wrap) wrap.classList.remove('is-zoomed');
      var zoomBtn = document.getElementById('gallery-lightbox-zoom-btn');
      if (zoomBtn) {
        zoomBtn.classList.remove('active');
        var inIcon = zoomBtn.querySelector('.zoom-in-icon');
        var outIcon = zoomBtn.querySelector('.zoom-out-icon');
        if (inIcon) inIcon.classList.remove('hidden');
        if (outIcon) outIcon.classList.add('hidden');
      }

      // Sync active image back with page stage & thumbnail carousel
      var images = window.smartcareGalleryImages;
      var curIdx = window.smartcareCurrentGalleryIdx;
      if (images && images[curIdx]) {
        var fullSrc = images[curIdx].full;
        var thumbBtns = document.querySelectorAll('.thumb-btn');
        var targetBtn = null;
        for (var tb = 0; tb < thumbBtns.length; tb++) {
          var btnIdx = thumbBtns[tb].getAttribute('data-gallery-index');
          if (btnIdx !== null && parseInt(btnIdx, 10) === curIdx) {
            targetBtn = thumbBtns[tb];
            break;
          }
        }
        window.switchProductImage(fullSrc, targetBtn);
      }
    }
  };

  window.closeGalleryLightboxBackdrop = function (e) {
    if (e && e.target && (e.target.id === 'product-gallery-lightbox' || e.target.classList.contains('product-gallery-lightbox-overlay') || e.target.classList.contains('gallery-lightbox-stage'))) {
      window.closeGalleryLightbox();
    }
  };

  window.galleryLightboxNavigate = function (direction) {
    var images = window.smartcareGalleryImages;
    if (!images || images.length <= 1) return;
    var total = images.length;
    window.smartcareCurrentGalleryIdx = (window.smartcareCurrentGalleryIdx + direction + total) % total;
    window.updateGalleryLightboxView(false);
  };

  window.galleryLightboxGoTo = function (index) {
    var images = window.smartcareGalleryImages;
    if (!images || index < 0 || index >= images.length) return;
    window.smartcareCurrentGalleryIdx = index;
    window.updateGalleryLightboxView(false);
  };

  window.toggleGalleryLightboxZoom = function (forceZoom) {
    var wrap = document.getElementById('gallery-lightbox-img-wrap');
    var zoomBtn = document.getElementById('gallery-lightbox-zoom-btn');
    var img = document.getElementById('gallery-lightbox-active-img');
    if (!wrap || !img) return;

    var shouldZoom = (typeof forceZoom === 'boolean') ? forceZoom : !wrap.classList.contains('is-zoomed');

    if (shouldZoom) {
      wrap.classList.add('is-zoomed');
      if (zoomBtn) {
        zoomBtn.classList.add('active');
        var inIcon = zoomBtn.querySelector('.zoom-in-icon');
        var outIcon = zoomBtn.querySelector('.zoom-out-icon');
        if (inIcon) inIcon.classList.add('hidden');
        if (outIcon) outIcon.classList.remove('hidden');
      }
    } else {
      wrap.classList.remove('is-zoomed');
      img.style.transformOrigin = 'center center';
      if (zoomBtn) {
        zoomBtn.classList.remove('active');
        var inIcon = zoomBtn.querySelector('.zoom-in-icon');
        var outIcon = zoomBtn.querySelector('.zoom-out-icon');
        if (inIcon) inIcon.classList.remove('hidden');
        if (outIcon) outIcon.classList.add('hidden');
      }
    }
  };

  window.handleLightboxImageClick = function (e) {
    if (e && e.target && (e.target.tagName === 'BUTTON' || e.target.closest('button'))) return;
    var wrap = document.getElementById('gallery-lightbox-img-wrap');
    var img = document.getElementById('gallery-lightbox-active-img');
    if (!wrap || !img) return;

    if (wrap.classList.contains('is-zoomed')) {
      window.toggleGalleryLightboxZoom(false);
    } else {
      var rect = wrap.getBoundingClientRect();
      var x = ((e.clientX - rect.left) / rect.width) * 100;
      var y = ((e.clientY - rect.top) / rect.height) * 100;
      img.style.transformOrigin = Math.min(100, Math.max(0, x)) + '% ' + Math.min(100, Math.max(0, y)) + '%';
      window.toggleGalleryLightboxZoom(true);
    }
  };

  window.toggleGalleryLightboxFullscreen = function () {
    var modal = document.getElementById('product-gallery-lightbox');
    if (!modal) return;

    if (!document.fullscreenElement) {
      if (modal.requestFullscreen) {
        modal.requestFullscreen().catch(function () {});
      } else if (modal.webkitRequestFullscreen) {
        modal.webkitRequestFullscreen();
      } else if (modal.msRequestFullscreen) {
        modal.msRequestFullscreen();
      }
    } else {
      if (document.exitFullscreen) {
        document.exitFullscreen().catch(function () {});
      } else if (document.webkitExitFullscreen) {
        document.webkitExitFullscreen();
      } else if (document.msExitFullscreen) {
        document.msExitFullscreen();
      }
    }
  };

  window.updateGalleryLightboxView = function (isInitial) {
    var images = window.smartcareGalleryImages;
    if (!images || images.length === 0) return;

    var curIdx = window.smartcareCurrentGalleryIdx;
    var total = images.length;
    var currentItem = images[curIdx] || images[0];

    // Reset zoom state on navigation
    var wrap = document.getElementById('gallery-lightbox-img-wrap');
    var img = document.getElementById('gallery-lightbox-active-img');
    var zoomBtn = document.getElementById('gallery-lightbox-zoom-btn');
    if (wrap) wrap.classList.remove('is-zoomed');
    if (img) img.style.transformOrigin = 'center center';
    if (zoomBtn) {
      zoomBtn.classList.remove('active');
      var inIcon = zoomBtn.querySelector('.zoom-in-icon');
      var outIcon = zoomBtn.querySelector('.zoom-out-icon');
      if (inIcon) inIcon.classList.remove('hidden');
      if (outIcon) outIcon.classList.add('hidden');
    }

    // Update Counter
    var counter = document.getElementById('gallery-lightbox-counter');
    if (counter) {
      counter.textContent = (curIdx + 1) + ' / ' + total;
    }

    // Hide navigation arrows & thumbs bar if only 1 image
    var prevBtn = document.getElementById('gallery-lightbox-prev');
    var nextBtn = document.getElementById('gallery-lightbox-next');
    var thumbsBar = document.getElementById('gallery-lightbox-thumbs-bar');
    if (prevBtn) prevBtn.style.display = (total <= 1) ? 'none' : '';
    if (nextBtn) nextBtn.style.display = (total <= 1) ? 'none' : '';
    if (thumbsBar) thumbsBar.style.display = (total <= 1) ? 'none' : '';

    // Update Active Image with loading state
    var spinner = document.getElementById('gallery-lightbox-spinner');
    if (img && currentItem) {
      if (spinner) spinner.classList.add('loading');
      img.style.opacity = '0.35';

      var preloadImg = new Image();
      preloadImg.onload = function () {
        img.src = currentItem.full;
        img.alt = currentItem.alt || '';
        img.style.opacity = '1';
        if (spinner) spinner.classList.remove('loading');
      };
      preloadImg.onerror = function () {
        img.src = currentItem.full;
        img.alt = currentItem.alt || '';
        img.style.opacity = '1';
        if (spinner) spinner.classList.remove('loading');
      };
      preloadImg.src = currentItem.full;
    }

    // Update Bottom Thumbnails active state
    var modalThumbs = document.querySelectorAll('.gallery-lightbox-thumb');
    for (var i = 0; i < modalThumbs.length; i++) {
      var tIdx = parseInt(modalThumbs[i].getAttribute('data-index'), 10);
      if (tIdx === curIdx) {
        modalThumbs[i].classList.add('active');
        if (typeof modalThumbs[i].scrollIntoView === 'function') {
          modalThumbs[i].scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
      } else {
        modalThumbs[i].classList.remove('active');
      }
    }

    // Preload next and previous images for instantaneous switching
    if (total > 1) {
      var nextIdx = (curIdx + 1) % total;
      var prevIdx = (curIdx - 1 + total) % total;
      if (images[nextIdx] && images[nextIdx].full) {
        var preNext = new Image();
        preNext.src = images[nextIdx].full;
      }
      if (images[prevIdx] && images[prevIdx].full) {
        var prePrev = new Image();
        prePrev.src = images[prevIdx].full;
      }
    }
  };

  var hasSetupLightboxEvents = false;
  function setupLightboxSwipeAndPan() {
    if (hasSetupLightboxEvents) return;
    hasSetupLightboxEvents = true;

    // Mousemove Pan when zoomed
    var imgWrap = document.getElementById('gallery-lightbox-img-wrap');
    if (imgWrap) {
      imgWrap.addEventListener('mousemove', function (e) {
        if (!imgWrap.classList.contains('is-zoomed')) return;
        var activeImg = document.getElementById('gallery-lightbox-active-img');
        if (!activeImg) return;
        var rect = imgWrap.getBoundingClientRect();
        var x = ((e.clientX - rect.left) / rect.width) * 100;
        var y = ((e.clientY - rect.top) / rect.height) * 100;
        activeImg.style.transformOrigin = Math.min(100, Math.max(0, x)) + '% ' + Math.min(100, Math.max(0, y)) + '%';
      }, { passive: true });
    }

    // Touch Swipe navigation
    var stage = document.getElementById('gallery-lightbox-stage');
    var touchStartX = 0;
    var touchStartY = 0;
    if (stage) {
      stage.addEventListener('touchstart', function (e) {
        if (e.touches && e.touches.length === 1) {
          touchStartX = e.touches[0].clientX;
          touchStartY = e.touches[0].clientY;
        }
      }, { passive: true });

      stage.addEventListener('touchend', function (e) {
        if (e.changedTouches && e.changedTouches.length === 1) {
          var touchEndX = e.changedTouches[0].clientX;
          var touchEndY = e.changedTouches[0].clientY;
          var dx = touchEndX - touchStartX;
          var dy = touchEndY - touchStartY;
          var wrap = document.getElementById('gallery-lightbox-img-wrap');
          var isZoomed = wrap && wrap.classList.contains('is-zoomed');
          if (!isZoomed && Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
            if (dx < 0) {
              window.galleryLightboxNavigate(1);
            } else {
              window.galleryLightboxNavigate(-1);
            }
          }
        }
      }, { passive: true });
    }
  }

  /* ==========================================================================
     1. Animated Stat Counters
     ========================================================================== */
  function initCounters() {
    var counters = document.querySelectorAll('.svp-single-product-wrap .counter');
    if (!counters.length) return;

    var speed = 200;

    var animateCounter = function (counter) {
      var target = +counter.getAttribute('data-target');
      if (isNaN(target)) return;
      var count = 0;
      var inc = target / (speed / 10);

      var updateCount = function () {
        count += inc;
        if (count < target) {
          counter.innerText = Math.ceil(count);
          setTimeout(updateCount, 15);
        } else {
          counter.innerText = target;
        }
      };

      updateCount();
    };

    if ("IntersectionObserver" in window) {
      var observer = new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.5 });

      counters.forEach(function (counter) {
        observer.observe(counter);
      });
    } else {
      counters.forEach(function (counter) {
        animateCounter(counter);
      });
    }
  }

  /* ==========================================================================
     2. Interactive Finish Selector Swatches
     ========================================================================== */
  window.switchFinish = function (finishId) {
    if (!finishId) return;

    var finishesRoot = document.getElementById('finishes') || document;
    var allBoxes = finishesRoot.querySelectorAll('[data-finish-box], [id^="box"]');
    var allBtns = finishesRoot.querySelectorAll('[data-finish-btn], [id^="btn"]');
    var caption = document.getElementById('finishCaption');
    var glow = document.getElementById('swatchGlow');

    allBoxes.forEach(function (box) {
      box.classList.remove('opacity-100', 'scale-100');
      box.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
    });

    allBtns.forEach(function (btn) {
      btn.classList.remove('border-cyan-400', 'bg-white/10', 'text-white');
      btn.classList.add('border-transparent', 'text-gray-400');
    });

    // Check if dynamic finish element exists (normalize whitespace/case)
    var fid = String(finishId).trim();
    var fidCap = fid.charAt(0).toUpperCase() + fid.slice(1);
    var fidLower = fid.toLowerCase();

    var findByTrimmedAttr = function (els, attrName) {
      for (var i = 0; i < els.length; i++) {
        var val = (els[i].getAttribute(attrName) || '').trim().toLowerCase();
        if (val && val === fidLower) return els[i];
      }
      return null;
    };

    var targetBox = document.getElementById('box' + fidCap) ||
                    document.getElementById('box' + fid) ||
                    finishesRoot.querySelector('[data-finish-box="' + fid + '"]') ||
                    finishesRoot.querySelector('[data-finish-box="' + fidLower + '"]') ||
                    findByTrimmedAttr(allBoxes, 'data-finish-box');
    var targetBtn = document.getElementById('btn' + fidCap) ||
                    document.getElementById('btn' + fid) ||
                    finishesRoot.querySelector('[data-finish-btn="' + fid + '"]') ||
                    finishesRoot.querySelector('[data-finish-btn="' + fidLower + '"]') ||
                    findByTrimmedAttr(allBtns, 'data-finish-btn');

    if (targetBox) {
      targetBox.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
      targetBox.classList.add('opacity-100', 'scale-100');
    }

    if (targetBtn) {
      targetBtn.classList.remove('border-transparent', 'text-gray-400');
      targetBtn.classList.add('border-cyan-400', 'bg-white/10', 'text-white');
    }

    // Dynamic Captions
    if (caption) {
      var customCaption = targetBtn ? targetBtn.getAttribute('data-caption') : null;
      if (customCaption) {
        caption.innerHTML = customCaption;
      } else if (fidLower === 'graphite' || fidLower === 'black' || fidLower === 'matte-black') {
        caption.innerHTML = 'Matte Black &mdash; a deep matte finish that recedes into darker ceilings.';
      } else if (fidLower === 'white' || fidLower === 'matte-white') {
        caption.innerHTML = 'Matte White &mdash; a clean, architectural finish tailored for bright interiors.';
      }
    }

    // Dynamic Glow color
    if (glow) {
      if (fidLower === 'white' || fidLower === 'matte-white') {
        glow.className = 'absolute inset-0 bg-blue-400/10 blur-3xl rounded-full transition-all duration-700 pointer-events-none';
      } else {
        glow.className = 'absolute inset-0 bg-cyan-500/10 blur-3xl rounded-full transition-all duration-700 pointer-events-none';
      }
    }
  };

  /* ==========================================================================
     3a. Technical Specifications Modal Controller (#compareModal — Classic Card)
     ========================================================================== */
  window.openCompareModal = function () {
    var modal = document.getElementById('compareModal');
    if (modal) {
      if (modal.parentNode !== document.body) {
        document.body.appendChild(modal);
      }
      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
      document.body.classList.add('smartcare-modal-open');
    }
  };

  window.closeCompareModal = function () {
    var modal = document.getElementById('compareModal');
    if (modal) {
      modal.classList.add('hidden');
      document.body.style.overflow = '';
      document.body.classList.remove('smartcare-modal-open');
    }
  };

  window.closeCompareModalBackdrop = function (e) {
    if (e.target === e.currentTarget) {
      window.closeCompareModal();
    }
  };

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      var modal = document.getElementById('compareModal');
      if (modal && !modal.classList.contains('hidden')) {
        window.closeCompareModal();
      }
    }
  });

  var compModal = document.getElementById('compareModal');
  if (compModal) {
    compModal.addEventListener('click', function (e) {
      if (e.target === compModal) {
        window.closeCompareModal();
      }
    });
  }

  /* ==========================================================================
     3. Scroll Expansion Showcase + Inline Specs Controller (#models)
     ========================================================================== */
  function initScrollExpansionSection() {
    var section = document.getElementById('models');
    if (!section) return;

    var detailedSpecsPanel = document.getElementById('detailedSpecsPanel');
    var btnScrollToSpecs = document.getElementById('btnScrollToSpecs');
    var highlightTimer = null;

    if (btnScrollToSpecs && detailedSpecsPanel) {
      btnScrollToSpecs.addEventListener('click', function () {
        detailedSpecsPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        detailedSpecsPanel.classList.add('panel-highlight');
        clearTimeout(highlightTimer);
        highlightTimer = setTimeout(function () {
          detailedSpecsPanel.classList.remove('panel-highlight');
        }, 1200);
      });
    }

    var specsTabBtns = section.querySelectorAll('.svp-specs-tab-btn');
    var specsGroups = section.querySelectorAll('.svp-specs-group');
    if (specsTabBtns.length && specsGroups.length) {
      specsTabBtns.forEach(function (tab) {
        tab.addEventListener('click', function () {
          var filter = tab.getAttribute('data-filter');
          specsTabBtns.forEach(function (b) {
            var isSelected = b === tab;
            b.classList.toggle('active', isSelected);
            b.setAttribute('aria-selected', String(isSelected));
          });
          specsGroups.forEach(function (group) {
            var groupCat = group.getAttribute('data-group');
            var show = filter === 'all' || groupCat === filter;
            group.classList.toggle('hidden-group', !show);
          });
        });
      });
    }

    var track = document.getElementById('svpExpandTrack');
    var stage = document.getElementById('svpExpandStage');
    var mediaCard = document.getElementById('svpMediaCard');
    var expandedContent = document.getElementById('svpExpandedContent');

    if (!track || !stage || !mediaCard) {
      if (expandedContent) expandedContent.classList.add('visible');
      return;
    }

    var mediaMode = track.getAttribute('data-media-mode') || 'video';
    var bgLayer = document.getElementById('svpHeroBgLayer');
    var mediaOverlay = document.getElementById('svpMediaOverlay');
    var heroVideo = document.getElementById('svpHeroVideo');
    var heroVideoLoader = document.getElementById('svpVideoLoader');
    var heroYoutube = document.getElementById('svpHeroYoutube');
    var headlineFirstWord = document.getElementById('svpHeadlineFirstWord');
    var headlineRest = document.getElementById('svpHeadlineRest');
    var mediaTagline = document.getElementById('svpMediaTagline');
    var expandHint = document.getElementById('svpExpandHint');

    var videoActivated = false;
    var videoLoaded = false;
    var videoInViewport = false;
    var videoRetries = 0;
    var videoRetryTimer = null;
    var videoWatchdogTimer = null;
    var videoBufferShowTimer = null;
    var youtubeActivated = false;

    function clearBufferShowTimer() {
      if (videoBufferShowTimer) {
        clearTimeout(videoBufferShowTimer);
        videoBufferShowTimer = null;
      }
    }

    function setHeroVideoLoading(isLoading) {
      clearBufferShowTimer();
      if (!heroVideoLoader) return;
      heroVideoLoader.classList.toggle('is-loading', !!isLoading);
      heroVideoLoader.setAttribute('aria-hidden', isLoading ? 'false' : 'true');
    }

    function scheduleShowHeroBuffering() {
      if (!heroVideoLoader || !heroVideo || !videoInViewport) return;
      clearBufferShowTimer();
      videoBufferShowTimer = setTimeout(function () {
        videoBufferShowTimer = null;
        if (videoInViewport && heroVideo && (heroVideo.readyState < 3 || heroVideo.paused)) {
          setHeroVideoLoading(true);
        }
      }, 250);
    }

    var clipStartAttr = heroVideo ? heroVideo.getAttribute('data-clip-start') : null;
    var clipEndAttr = heroVideo ? heroVideo.getAttribute('data-clip-end') : null;
    var clipStart = clipStartAttr !== null && clipStartAttr !== '' ? parseFloat(clipStartAttr) : NaN;
    var clipEnd = clipEndAttr !== null && clipEndAttr !== '' ? parseFloat(clipEndAttr) : NaN;
    var hasClipStart = !isNaN(clipStart) && clipStart >= 0;
    var hasClipEnd = !isNaN(clipEnd) && clipEnd > (hasClipStart ? clipStart : 0);

    function appendHeroRetryParam(url, attempt) {
      if (!url) return url;
      var clean = url.replace(/([?&])sv_retry=\d+(&?)/, function (_, sep, trailing) {
        return trailing ? sep : '';
      }).replace(/[?&]$/, '');
      return clean + (clean.indexOf('?') === -1 ? '?' : '&') + 'sv_retry=' + attempt;
    }

    function getSafeClipStart() {
      if (!hasClipStart || !heroVideo) return 0;
      if (heroVideo.duration && isFinite(heroVideo.duration) && clipStart >= heroVideo.duration - 0.5) {
        return 0;
      }
      return clipStart;
    }

    function clearHeroWatchdog() {
      if (videoWatchdogTimer) {
        clearTimeout(videoWatchdogTimer);
        videoWatchdogTimer = null;
      }
    }

    function ensureHeroVideoPlay() {
      if (!heroVideo || mediaMode !== 'video' || !videoInViewport) return;
      heroVideo.muted = true;
      heroVideo.defaultMuted = true;
      heroVideo.playsInline = true;
      heroVideo.setAttribute('muted', '');
      heroVideo.setAttribute('playsinline', '');
      heroVideo.setAttribute('webkit-playsinline', '');

      if (heroVideo.paused) {
        var p = heroVideo.play();
        if (p && typeof p.catch === 'function') {
          p.catch(function () {});
        }
      }
    }

    function scheduleHeroVideoWatchdog() {
      clearHeroWatchdog();
      if (!heroVideo || !videoInViewport) return;
      videoWatchdogTimer = setTimeout(function () {
        videoWatchdogTimer = null;
        if (videoInViewport && (heroVideo.readyState < 2 || heroVideo.networkState === 3)) {
          scheduleHeroVideoRetry();
        }
      }, 7500);
    }

    function hydrateHeroVideo(retryAttempt) {
      if (!heroVideo || mediaMode !== 'video') return;
      if (!retryAttempt && videoLoaded) return;

      var origSrc = heroVideo.getAttribute('data-orig-src') || heroVideo.getAttribute('data-src') || heroVideo.getAttribute('src');
      if (!origSrc) return;
      if (!heroVideo.getAttribute('data-orig-src')) {
        heroVideo.setAttribute('data-orig-src', origSrc);
      }

      heroVideo.muted = true;
      heroVideo.defaultMuted = true;
      heroVideo.playsInline = true;
      heroVideo.setAttribute('muted', '');
      heroVideo.setAttribute('playsinline', '');
      heroVideo.setAttribute('webkit-playsinline', '');
      heroVideo.preload = 'auto';

      var nextSrc = retryAttempt ? appendHeroRetryParam(origSrc, retryAttempt) : origSrc;
      if (heroVideo.getAttribute('src') !== nextSrc) {
        heroVideo.setAttribute('src', nextSrc);
      }

      videoLoaded = true;
      if (heroVideo.readyState < 2) {
        setHeroVideoLoading(true);
      }
      try {
        heroVideo.load();
      } catch (e) {}
      scheduleHeroVideoWatchdog();
    }

    function scheduleHeroVideoRetry() {
      if (!heroVideo || videoRetryTimer) return;
      if (videoRetries >= 2) {
        setHeroVideoLoading(false);
        return;
      }
      videoRetries += 1;
      var attempt = videoRetries;
      var delay = attempt === 1 ? 1200 : 3000;
      setHeroVideoLoading(true);
      videoRetryTimer = setTimeout(function () {
        videoRetryTimer = null;
        if (heroVideo.readyState >= 2 && !heroVideo.error) {
          ensureHeroVideoPlay();
          return;
        }
        hydrateHeroVideo(attempt);
        ensureHeroVideoPlay();
      }, delay);
    }

    if (heroVideo && mediaMode === 'video') {
      heroVideo.addEventListener('loadstart', function () {
        if (heroVideo.readyState < 2) {
          setHeroVideoLoading(true);
        }
      });

      heroVideo.addEventListener('loadedmetadata', function () {
        clearHeroWatchdog();
        var targetStart = getSafeClipStart();
        if (targetStart > 0 && heroVideo.currentTime < targetStart) {
          try {
            heroVideo.currentTime = targetStart;
          } catch (e) {}
        }
        if (videoInViewport) {
          ensureHeroVideoPlay();
        }
      });

      ['loadeddata', 'canplay', 'canplaythrough'].forEach(function (evtName) {
        heroVideo.addEventListener(evtName, function () {
          clearHeroWatchdog();
          if (videoInViewport) {
            ensureHeroVideoPlay();
          }
          if (!heroVideo.paused && heroVideo.readyState >= 2) {
            setHeroVideoLoading(false);
          }
        });
      });

      heroVideo.addEventListener('playing', function () {
        videoRetries = 0;
        clearHeroWatchdog();
        setHeroVideoLoading(false);
      });

      heroVideo.addEventListener('waiting', function () {
        scheduleShowHeroBuffering();
      });

      heroVideo.addEventListener('error', function () {
        scheduleHeroVideoRetry();
      });

      heroVideo.addEventListener('stalled', function () {
        if (videoInViewport && heroVideo.readyState < 2) {
          scheduleShowHeroBuffering();
          scheduleHeroVideoWatchdog();
        }
      });

      heroVideo.addEventListener('ended', function () {
        var targetStart = getSafeClipStart();
        try {
          heroVideo.currentTime = targetStart;
        } catch (e) {}
        if (videoInViewport) {
          ensureHeroVideoPlay();
        }
      });

      heroVideo.addEventListener('timeupdate', function () {
        if (!heroVideo.paused && heroVideo.readyState >= 2) {
          setHeroVideoLoading(false);
        }
        var targetStart = getSafeClipStart();
        if (hasClipEnd && heroVideo.currentTime >= clipEnd) {
          heroVideo.currentTime = targetStart;
        } else if (videoActivated && targetStart > 0 && heroVideo.currentTime < targetStart && !heroVideo.paused) {
          heroVideo.currentTime = targetStart;
        }
      });

      // Preload hero video smoothly as the user approaches Section 3 without competing with above-the-fold 3D model
      if ('IntersectionObserver' in window) {
        var preloadObserver = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              hydrateHeroVideo(0);
              preloadObserver.unobserve(entry.target);
            }
          });
        }, { rootMargin: '800px 0px', threshold: 0.01 });
        preloadObserver.observe(track);
      } else {
        hydrateHeroVideo(0);
      }

      document.addEventListener('visibilitychange', function () {
        if (!document.hidden && videoInViewport) {
          ensureHeroVideoPlay();
        }
      });

      ['touchstart', 'pointerdown', 'click'].forEach(function (evtName) {
        window.addEventListener(evtName, function () {
          if (videoInViewport && heroVideo.paused) {
            ensureHeroVideoPlay();
          }
        }, { once: true, passive: true });
      });
    }

    function syncVideoPlayback(p, inViewport) {
      if (!heroVideo || mediaMode !== 'video') return;
      videoInViewport = !!inViewport;
      if (inViewport) {
        hydrateHeroVideo(0);
        if (!videoActivated) {
          videoActivated = true;
          if (heroVideo.readyState >= 1) {
            var targetStart = getSafeClipStart();
            if (targetStart > 0) {
              try { heroVideo.currentTime = targetStart; } catch (e) {}
            }
          }
        } else if (heroVideo.readyState >= 1) {
          var safeStart = getSafeClipStart();
          if (safeStart > 0 && (heroVideo.currentTime < safeStart || (hasClipEnd && heroVideo.currentTime >= clipEnd))) {
            try { heroVideo.currentTime = safeStart; } catch (e) {}
          } else if (safeStart === 0 && hasClipEnd && heroVideo.currentTime >= clipEnd) {
            try { heroVideo.currentTime = 0; } catch (e) {}
          }
        }

        ensureHeroVideoPlay();
        if (heroVideo.readyState < 2) {
          scheduleHeroVideoWatchdog();
        }
      } else {
        clearHeroWatchdog();
        if (!heroVideo.paused) {
          try { heroVideo.pause(); } catch (e) {}
        }
      }
    }

    function applyProgress(p, inViewport) {
      var isMobile = window.innerWidth < 768;
      var baseW = isMobile ? 280 : 320;
      var baseH = isMobile ? 380 : 420;
      var wGrowth = isMobile ? 650 : 1200;
      var hGrowth = isMobile ? 220 : 420;
      var textFactor = isMobile ? 16 : 11;
      var textTranslateX = p * textFactor;

      mediaCard.style.width = (baseW + p * wGrowth) + 'px';
      mediaCard.style.height = (baseH + p * hGrowth) + 'px';
      mediaCard.style.maxWidth = '94vw';
      mediaCard.style.maxHeight = isMobile ? '82vh' : '86vh';

      if (bgLayer) {
        bgLayer.style.opacity = (1 - p).toFixed(3);
      }

      if (mediaOverlay) {
        var overlayOpacity = mediaMode === 'youtube'
          ? Math.max(0.06, 0.4 - p * 0.34)
          : Math.max(0.06, 0.56 - p * 0.5);
        mediaOverlay.style.opacity = overlayOpacity.toFixed(3);
      }

      if (headlineFirstWord) {
        headlineFirstWord.style.transform = 'translateX(-' + textTranslateX + 'vw)';
        headlineFirstWord.style.opacity = Math.max(0, 1 - p * 1.15).toFixed(3);
      }
      if (headlineRest) {
        headlineRest.style.transform = 'translateX(' + textTranslateX + 'vw)';
        headlineRest.style.opacity = Math.max(0, 1 - p * 1.15).toFixed(3);
      }

      var subtextOpacity = Math.max(0, 1 - p * 1.4).toFixed(3);
      if (mediaTagline) {
        mediaTagline.style.transform = 'translateX(-' + textTranslateX + 'vw)';
        mediaTagline.style.opacity = subtextOpacity;
      }
      if (expandHint) {
        expandHint.style.transform = 'translateX(' + textTranslateX + 'vw)';
        expandHint.style.opacity = subtextOpacity;
      }

      syncVideoPlayback(p, inViewport);

      if (mediaMode === 'youtube' && heroYoutube && p > 0.01 && !youtubeActivated) {
        var ytSrc = heroYoutube.getAttribute('data-src');
        if (ytSrc) {
          youtubeActivated = true;
          heroYoutube.src = ytSrc;
        }
      }

      if (expandedContent) {
        if (p >= 0.82) {
          expandedContent.classList.add('visible');
        } else {
          expandedContent.classList.remove('visible');
        }
      }
    }

    var ticking = false;
    function updateFromScroll() {
      ticking = false;
      var trackRect = track.getBoundingClientRect();
      var scrollable = Math.max(1, track.offsetHeight - stage.offsetHeight);
      var p = Math.min(Math.max(-trackRect.top / scrollable, 0), 1);
      var inViewport = trackRect.bottom > 0 && trackRect.top < window.innerHeight;
      applyProgress(p, inViewport);
    }

    function requestUpdate() {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(updateFromScroll);
      }
    }

    window.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener('resize', requestUpdate, { passive: true });
    updateFromScroll();
  }

  /* ==========================================================================
     3b. Video Facade & Playlist Controller (High-Definition YouTube Embed)
     ========================================================================== */
  function createSmartcareVideoIframe(src, title) {
    var iframe = document.createElement('iframe');
    iframe.className = 'absolute top-0 left-0 w-full h-full';
    iframe.src = src;
    iframe.setAttribute('title', title || 'SmartVard Video');
    iframe.setAttribute('frameborder', '0');
    iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
    iframe.setAttribute('allowfullscreen', 'true');
    return iframe;
  }

  window.playSmartcareVideo = function (triggerEl) {
    var wrap = triggerEl.closest('.smartcare-video-facade-wrap') || triggerEl;
    if (!wrap) return;
    var embedUrl = wrap.getAttribute('data-embed-url');
    if (!embedUrl) return;

    var iframe = createSmartcareVideoIframe(embedUrl, wrap.getAttribute('data-title'));
    wrap.innerHTML = '';
    wrap.appendChild(iframe);
    wrap.classList.remove('cursor-pointer');
    wrap.removeAttribute('role');
    wrap.removeAttribute('tabindex');
  };

  window.selectSmartcareShowcaseVideo = function (btnEl) {
    if (!btnEl) return;
    var section = btnEl.closest('section');
    var stage = section ? section.querySelector('#svpShowcaseMainStage') : document.getElementById('svpShowcaseMainStage');
    if (!stage) return;

    var buttons = section ? section.querySelectorAll('.svp-video-thumb-btn') : document.querySelectorAll('.svp-video-thumb-btn');
    for (var i = 0; i < buttons.length; i++) {
      var isTarget = buttons[i] === btnEl;
      buttons[i].classList.toggle('is-active', isTarget);
      buttons[i].setAttribute('aria-selected', isTarget ? 'true' : 'false');
    }

    var embedUrl = btnEl.getAttribute('data-embed-url') || btnEl.getAttribute('data-raw-url');
    if (!embedUrl) return;

    var title = btnEl.getAttribute('data-title') || 'SmartVard Video';
    var iframe = createSmartcareVideoIframe(embedUrl, title);
    stage.innerHTML = '';
    stage.appendChild(iframe);

    var rect = stage.getBoundingClientRect();
    if (rect.top < 72 || rect.bottom > window.innerHeight) {
      stage.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
  };

  /* ==========================================================================
     4. Single Product Comparison Grid Tool (#svc-tool)
     ========================================================================== */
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
      var v = (p.specs && p.specs[r.k] !== undefined) ? p.specs[r.k] : (r.t === "bool" ? false : "-");
      var cell;
      if (r.t === "bool") {
        cell = v ? YES : NO;
      } else {
        cell = '<span class="svc-val">' + v + '</span>';
      }
      rows += '<div class="svc-row"><span class="svc-rl">' + r.l + '</span><span class="svc-rv">' + cell + '</span></div>';
    }

    var whatsappText = encodeURIComponent("Hi, I am interested in Smartvard " + p.name);
    var enquireUrl = "https://wa.me/6588183211?text=" + whatsappText;
    var wasHTML = p.was ? '<span class="svc-was">' + p.was + '</span>' : '';

    return '<div class="svc-chead">' +
      '<select class="svc-select" aria-label="Choose a model to compare">' + opts + '</select>' +
      '<div class="svc-pimg"><img src="' + p.img + '" alt="Smartvard ' + p.name + ' automated laundry system" loading="lazy"></div>' +
      '<div class="svc-badge">' + (p.tier || "Smartvard") + '</div><h3 class="text-white font-bold text-base">' + p.name + '</h3>' +
      '<div class="svc-price"><span class="svc-now">' + p.price + '</span>' + wasHTML + '</div>' +
      '<div class="svc-acts"><a class="btn btn-dark" href="' + p.url + '">Buy</a><a class="btn btn-outline" href="' + enquireUrl + '" target="_blank" rel="noopener">Enquire</a></div>' +
      '</div><div class="svc-rows">' + rows + '</div>';
  }

  function initSingleProductComparator() {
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
    }
  }

  /* ==========================================================================
     5. FAQ Accordion Click Handler
     ========================================================================== */
  function initFAQ() {
    var faqItems = document.querySelectorAll('.svp-q');
    faqItems.forEach(function (item) {
      var button = item.querySelector('button');
      if (!button) return;
      button.addEventListener('click', function () {
        var isOpen = item.classList.contains('open') || item.classList.contains('active');

        // Close other items
        faqItems.forEach(function (i) {
          i.classList.remove('open');
          i.classList.remove('active');
          var a = i.querySelector('.ans');
          if (a) a.style.maxHeight = null;
        });

        // Toggle target item
        if (!isOpen) {
          item.classList.add('open');
          item.classList.add('active');
          var a = item.querySelector('.ans');
          if (a) a.style.maxHeight = a.scrollHeight + 'px';
        }
      });
    });
  }

  /* ==========================================================================
     6. Google Reviews Widget Resize Handler
     ========================================================================== */
  function initReviewsObserver() {
    var reviewsContainer = document.getElementById('svp-google-reviews');
    if (reviewsContainer && "MutationObserver" in window) {
      var adjustWidth = function () {
        var iframes = reviewsContainer.querySelectorAll('iframe');
        iframes.forEach(function (iframe) {
          iframe.style.width = '100%';
        });
      };

      var observer = new MutationObserver(function () {
        adjustWidth();
        window.dispatchEvent(new Event('resize'));
      });

      observer.observe(reviewsContainer, { childList: true, subtree: true });
    }
  }

  /* ==========================================================================
     7. Modern Design 3D Model Lazy Loader with Live Progress & Early Scroll Trigger
     ========================================================================== */
  function initModernDesign3DViewer() {
    var viewer = document.getElementById('modern-design-model-viewer');
    if (!viewer) return;

    var loaderCard = document.getElementById('modern-3d-loading-card');
    var progressBar = document.getElementById('modern-3d-progress-bar');
    var progressText = document.getElementById('modern-3d-loading-text');

    // Progress listener to show live loading feedback
    viewer.addEventListener('progress', function (event) {
      if (event.detail && typeof event.detail.totalProgress === 'number') {
        var pct = Math.min(100, Math.round(event.detail.totalProgress * 100));
        if (progressBar) progressBar.style.width = Math.max(15, pct) + '%';
        if (progressText) progressText.innerText = 'Loading 3D Model... ' + pct + '%';
      }
    });

    viewer.addEventListener('load', function () {
      if (progressBar) progressBar.style.width = '100%';
      if (progressText) progressText.innerText = 'Model Ready!';
      if (loaderCard) loaderCard.classList.add('loaded');
    });

    viewer.addEventListener('error', function (err) {
      console.warn('Modern 3D Model load notice:', err);
      if (loaderCard) loaderCard.classList.add('loaded');
    });

    var started = false;
    function loadViewer() {
      if (started) return;
      started = true;
      var targetSrc = withGlbVersion(viewer.getAttribute('data-src-black') || viewer.getAttribute('data-src'));
      if (targetSrc) {
        viewer.setAttribute('src', targetSrc);
      }
    }

    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            loadViewer();
            observer.disconnect();
          }
        });
      }, { rootMargin: '800px 0px' });
      observer.observe(viewer);
    } else {
      loadViewer();
    }

    // Safety timeout: ensure loader never blocks user indefinitely
    setTimeout(function () {
      if (loaderCard && !loaderCard.classList.contains('loaded') && viewer.loaded) {
        loaderCard.classList.add('loaded');
      }
    }, 15000);
  }

  /* DOM Ready Bootstrap */
  function bootProduct() {
    if (window.smartcareMatchVariation) window.smartcareMatchVariation();
    if (window.smartcareRecalculateTotals) window.smartcareRecalculateTotals();
    initCounters();
    initScrollExpansionSection();
    initSingleProductComparator();
    initFAQ();
    initReviewsObserver();
    initModernDesign3DViewer();
    initModelViewerListeners();
    initGalleryLightboxData();
    setupLightboxSwipeAndPan();

    // Warm up base 3D model and White material header automatically after initial paint
    setTimeout(function () {
      var pViewer = document.getElementById('popup-model-viewer');
      if (!pViewer) return;
      var blackUrl = pViewer.getAttribute('data-src-black') || pViewer.getAttribute('data-default-src');
      var whiteUrl = pViewer.getAttribute('data-src-white');
      if (whiteUrl && whiteUrl !== blackUrl) fetchGlbMaterialsHeader(whiteUrl);
      if (blackUrl) preload3DModel(blackUrl);
    }, 300);

    // Preload base 3D model and White material header when user hovers stage or swatches
    var triggerEls = document.querySelectorAll('#open-3d-btn, #product-stage, .colour-swatch-circle, .modal-color-circle');
    for (var sc = 0; sc < triggerEls.length; sc++) {
      triggerEls[sc].addEventListener('pointerenter', function () {
        var pViewer = document.getElementById('popup-model-viewer');
        if (!pViewer) return;
        var blackUrl = pViewer.getAttribute('data-src-black') || pViewer.getAttribute('data-default-src');
        var whiteUrl = pViewer.getAttribute('data-src-white');
        if (blackUrl) preload3DModel(blackUrl);
        if (whiteUrl && whiteUrl !== blackUrl) fetchGlbMaterialsHeader(whiteUrl);
      }, { passive: true, once: true });
    }

    // jQuery WooCommerce hooks
    if (window.jQuery) {
      window.jQuery(function ($) {
        $('.variations_form').on('found_variation', function (event, variation) {
          if (variation && variation.display_price !== undefined) {
            window.smartcareActiveVariationPrice = parseFloat(variation.display_price);
            if (window.smartcareRecalculateTotals) window.smartcareRecalculateTotals();
            if (variation.image && variation.image.src) {
              window.switchProductImage(variation.image.src, null);
            }
          }
        });
        $('.variations_form').on('reset_data', function () {
          window.smartcareActiveVariationPrice = 0;
          if (window.smartcareRecalculateTotals) window.smartcareRecalculateTotals();
        });
      });
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", bootProduct);
  } else {
    bootProduct();
  }
})();
