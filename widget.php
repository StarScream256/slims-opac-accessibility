<?php
/**
 * OPAC Accessibility Toolbar — Self-Contained Theme-Neutral Widget
 * Injected via Plugins::CONTENT_BEFORE_LOAD into $opac->js.
 */

if (!defined('INDEX_AUTH')) {
    die('Direct access not allowed.');
}

$a11yPos = ($a11yConfig['position'] ?? 'bottom-left') === 'bottom-right' ? 'right' : 'left';

$a11yPayload = [
    'pos'    => $a11yPos,
    'labels' => [
        'title'           => a11yt('Accessibility'),
        'openBtn'         => a11yt('Accessibility Options'),
        'close'           => a11yt('Close'),
        'textSize'        => a11yt('Text Size'),
        'highContrast'    => a11yt('High Contrast'),
        'grayscale'       => a11yt('Grayscale'),
        'readableSpacing' => a11yt('Readable Spacing'),
        'highlightLinks'  => a11yt('Highlight Links'),
        'readingGuide'    => a11yt('Reading Guide'),
        'largeCursor'     => a11yt('Large Cursor'),
        'pauseMotion'     => a11yt('Pause Animations'),
        'resetAll'        => a11yt('Reset All'),
        'shortcutHint'    => 'Alt+U',
    ],
];
?>
<style>
/* ===== Page Accessibility Modes (never affect #slims-a11y-root) ===== */
html.slims-a11y-grayscale body > :not(#slims-a11y-root):not(#slims-a11y-guide) {
  filter: grayscale(100%) !important;
}

html.slims-a11y-contrast body,
html.slims-a11y-contrast body > :not(#slims-a11y-root):not(#slims-a11y-guide) {
  background-color: #0b0b0b !important;
  color: #ffffff !important;
}
html.slims-a11y-contrast body > :not(#slims-a11y-root):not(#slims-a11y-guide) * {
  background-color: #0b0b0b !important;
  color: #ffffff !important;
  border-color: #525252 !important;
  box-shadow: none !important;
}
html.slims-a11y-contrast body > :not(#slims-a11y-root):not(#slims-a11y-guide) a,
html.slims-a11y-contrast body > :not(#slims-a11y-root):not(#slims-a11y-guide) a * {
  color: #fde047 !important;
  text-decoration: underline !important;
}
html.slims-a11y-contrast body > :not(#slims-a11y-root):not(#slims-a11y-guide) button,
html.slims-a11y-contrast body > :not(#slims-a11y-root):not(#slims-a11y-guide) input,
html.slims-a11y-contrast body > :not(#slims-a11y-root):not(#slims-a11y-guide) select,
html.slims-a11y-contrast body > :not(#slims-a11y-root):not(#slims-a11y-guide) textarea {
  background-color: #171717 !important;
  color: #ffffff !important;
  border: 2px solid #fde047 !important;
}

html.slims-a11y-spacing body > :not(#slims-a11y-root):not(#slims-a11y-guide) * {
  line-height: 1.8 !important;
  letter-spacing: 0.04em !important;
  word-spacing: 0.14em !important;
}

html.slims-a11y-links body > :not(#slims-a11y-root):not(#slims-a11y-guide) a,
html.slims-a11y-links body > :not(#slims-a11y-root):not(#slims-a11y-guide) button {
  text-decoration: underline !important;
  text-underline-offset: 3px !important;
  outline: 2px solid #2563eb !important;
  outline-offset: 2px !important;
}

html.slims-a11y-motion body > :not(#slims-a11y-root):not(#slims-a11y-guide) *,
html.slims-a11y-motion body > :not(#slims-a11y-root):not(#slims-a11y-guide) *::before,
html.slims-a11y-motion body > :not(#slims-a11y-root):not(#slims-a11y-guide) *::after {
  animation-duration: 0.001ms !important;
  animation-iteration-count: 1 !important;
  transition-duration: 0.001ms !important;
  scroll-behavior: auto !important;
}

html.slims-a11y-cursor,
html.slims-a11y-cursor * {
  cursor: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='36' height='36' viewBox='0 0 36 36'%3E%3Cpath d='M4 3l22 14-10 2.5L11 29z' fill='%231e293b' stroke='%23ffffff' stroke-width='2.5' stroke-linejoin='round'/%3E%3C/svg%3E") 4 3, auto !important;
}

/* Reading Guide Ruler */
#slims-a11y-guide {
  display: none;
  position: fixed;
  left: 0;
  right: 0;
  height: 40px;
  top: 0;
  pointer-events: none;
  z-index: 99990;
  background: rgba(250, 204, 21, 0.22);
  border-top: 2px solid rgba(30, 41, 59, 0.55);
  border-bottom: 2px solid rgba(30, 41, 59, 0.55);
}
html.slims-a11y-guide #slims-a11y-guide {
  display: block;
}

/* ===== Theme-Neutral Widget UI (strictly px-based so rem scaling never distorts it) ===== */
#slims-a11y-root {
  position: fixed;
  bottom: 20px;
  z-index: 99995;
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
  font-size: 13px;
  line-height: 1.4;
  color: #0f172a;
}
#slims-a11y-root.pos-left  { left: 20px; }
#slims-a11y-root.pos-right { right: 20px; }
#slims-a11y-root *, #slims-a11y-root *::before, #slims-a11y-root *::after {
  box-sizing: border-box;
}

#slims-a11y-trigger {
  position: relative;
  width: 46px;
  height: 46px;
  border-radius: 9999px;
  border: 2px solid #ffffff;
  background: #1e293b;
  color: #ffffff;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  box-shadow: 0 4px 16px rgba(15, 23, 42, 0.28);
  transition: transform 150ms ease, background-color 150ms ease;
}
#slims-a11y-trigger:hover {
  background: #0f172a;
  transform: translateY(-1px);
}
#slims-a11y-trigger:focus-visible {
  outline: 3px solid #2563eb;
  outline-offset: 2px;
}
#slims-a11y-badge {
  display: none;
  position: absolute;
  top: -4px;
  right: -4px;
  min-width: 18px;
  height: 18px;
  padding: 0 5px;
  border-radius: 9999px;
  background: #2563eb;
  color: #ffffff;
  font-size: 10px;
  font-weight: 700;
  line-height: 18px;
  text-align: center;
  border: 2px solid #ffffff;
}

#slims-a11y-panel {
  display: none;
  position: absolute;
  bottom: 58px;
  width: 316px;
  max-width: calc(100vw - 32px);
  max-height: calc(100vh - 100px);
  overflow-y: auto;
  background: #ffffff;
  color: #0f172a;
  border: 1px solid #cbd5e1;
  border-radius: 10px;
  box-shadow: 0 18px 42px rgba(15, 23, 42, 0.22);
}
#slims-a11y-root.pos-left  #slims-a11y-panel { left: 0; }
#slims-a11y-root.pos-right #slims-a11y-panel { right: 0; }
#slims-a11y-panel.is-open { display: block; }

.a11y-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 14px;
  background: #1e293b;
  color: #ffffff;
  border-radius: 9px 9px 0 0;
}
.a11y-head-title {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  font-weight: 700;
  letter-spacing: 0.02em;
}
.a11y-kbd {
  font-size: 10px;
  font-weight: 600;
  padding: 1px 6px;
  border-radius: 4px;
  background: rgba(255, 255, 255, 0.16);
  color: #e2e8f0;
}
.a11y-close {
  appearance: none;
  background: transparent;
  border: 0;
  color: #cbd5e1;
  font-size: 20px;
  line-height: 1;
  padding: 2px 6px;
  cursor: pointer;
  border-radius: 4px;
}
.a11y-close:hover { color: #ffffff; background: rgba(255, 255, 255, 0.12); }

.a11y-body {
  padding: 12px 14px;
}

.a11y-size-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  padding: 9px 10px;
  margin-bottom: 10px;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 7px;
}
.a11y-size-label {
  font-size: 12px;
  font-weight: 600;
  color: #1e293b;
}
.a11y-size-ctrls {
  display: flex;
  align-items: center;
  gap: 6px;
}
.a11y-size-btn {
  width: 28px;
  height: 28px;
  border-radius: 6px;
  border: 1px solid #cbd5e1;
  background: #ffffff;
  color: #0f172a;
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
}
.a11y-size-btn:hover { border-color: #2563eb; color: #2563eb; }
.a11y-size-btn:disabled { opacity: 0.4; cursor: not-allowed; }
.a11y-size-val {
  min-width: 42px;
  text-align: center;
  font-size: 12px;
  font-weight: 700;
  color: #1e293b;
}

.a11y-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 8px;
}
.a11y-tile {
  appearance: none;
  border: 1px solid #e2e8f0;
  background: #ffffff;
  color: #1e293b;
  border-radius: 7px;
  padding: 10px 8px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 6px;
  text-align: center;
  font-size: 11.5px;
  font-weight: 600;
  cursor: pointer;
  transition: border-color 120ms, background-color 120ms, color 120ms;
}
.a11y-tile:hover {
  border-color: #94a3b8;
  background: #f8fafc;
}
.a11y-tile[aria-pressed="true"] {
  border-color: #2563eb;
  background: #eff6ff;
  color: #1d4ed8;
}
.a11y-tile svg {
  width: 18px;
  height: 18px;
  flex-shrink: 0;
}

.a11y-foot {
  padding: 10px 14px;
  border-top: 1px solid #e2e8f0;
  background: #f8fafc;
  border-radius: 0 0 9px 9px;
}
.a11y-reset {
  width: 100%;
  appearance: none;
  border: 1px solid #cbd5e1;
  background: #ffffff;
  color: #334155;
  border-radius: 6px;
  padding: 7px 10px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
}
.a11y-reset:hover {
  border-color: #1e293b;
  color: #0f172a;
}

@media print {
  #slims-a11y-root,
  #slims-a11y-guide {
    display: none !important;
  }
}
</style>

<script>
(function () {
  if (window.__slimsA11yLoaded) return;
  window.__slimsA11yLoaded = true;

  var cfg = <?= json_encode($a11yPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
  var STORAGE_KEY = 'slims_opac_a11y_v1';
  var SIZE_STEPS  = [90, 100, 110, 125, 140];

  var defaults = {
    size: 100,
    contrast: false,
    grayscale: false,
    spacing: false,
    links: false,
    guide: false,
    cursor: false,
    motion: false
  };

  var state = Object.assign({}, defaults);

  function loadState() {
    try {
      var saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
      if (saved && typeof saved === 'object') {
        state = Object.assign({}, defaults, saved);
        if (SIZE_STEPS.indexOf(state.size) === -1) state.size = 100;
      }
    } catch (e) {}
  }

  function saveState() {
    try { localStorage.setItem(STORAGE_KEY, JSON.stringify(state)); } catch (e) {}
  }

  function esc(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function applyState() {
    var html = document.documentElement;
    html.style.fontSize = (state.size === 100) ? '' : (state.size + '%');
    html.classList.toggle('slims-a11y-contrast', !!state.contrast);
    html.classList.toggle('slims-a11y-grayscale', !!state.grayscale);
    html.classList.toggle('slims-a11y-spacing', !!state.spacing);
    html.classList.toggle('slims-a11y-links', !!state.links);
    html.classList.toggle('slims-a11y-guide', !!state.guide);
    html.classList.toggle('slims-a11y-cursor', !!state.cursor);
    html.classList.toggle('slims-a11y-motion', !!state.motion);

    // Pause / resume background videos when Pause Animations is toggled
    document.querySelectorAll('video').forEach(function (v) {
      try {
        if (state.motion) {
          v.pause();
        } else if (v.hasAttribute('autoplay')) {
          v.play().catch(function () {});
        }
      } catch (e) {}
    });

    updateUi();
  }

  function countActive() {
    var n = (state.size !== 100) ? 1 : 0;
    ['contrast', 'grayscale', 'spacing', 'links', 'guide', 'cursor', 'motion'].forEach(function (k) {
      if (state[k]) n++;
    });
    return n;
  }

  function updateUi() {
    var sizeVal = document.getElementById('a11y-size-val');
    var sizeDec = document.getElementById('a11y-size-dec');
    var sizeInc = document.getElementById('a11y-size-inc');
    var badge   = document.getElementById('slims-a11y-badge');
    if (!sizeVal) return;

    sizeVal.textContent = state.size + '%';
    var idx = SIZE_STEPS.indexOf(state.size);
    if (sizeDec) sizeDec.disabled = idx <= 0;
    if (sizeInc) sizeInc.disabled = idx >= SIZE_STEPS.length - 1;

    document.querySelectorAll('#slims-a11y-panel .a11y-tile[data-key]').forEach(function (btn) {
      btn.setAttribute('aria-pressed', state[btn.dataset.key] ? 'true' : 'false');
    });

    var active = countActive();
    if (badge) {
      badge.textContent = String(active);
      badge.style.display = active > 0 ? 'inline-block' : 'none';
    }
  }

  function mount() {
    if (document.getElementById('slims-a11y-root') || !document.body) return;
    loadState();

    // Reading guide bar
    var guide = document.createElement('div');
    guide.id = 'slims-a11y-guide';
    guide.setAttribute('aria-hidden', 'true');
    document.body.appendChild(guide);

    var L = cfg.labels;
    var root = document.createElement('div');
    root.id = 'slims-a11y-root';
    root.className = cfg.pos === 'right' ? 'pos-right' : 'pos-left';

    var tilesHtml = [
      ['contrast', L.highContrast, '<circle cx="12" cy="12" r="9"/><path d="M12 3v18a9 9 0 0 0 0-18z" fill="currentColor"/>'],
      ['grayscale', L.grayscale, '<circle cx="12" cy="12" r="9"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/>'],
      ['spacing', L.readableSpacing, '<line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="14" y2="18"/>'],
      ['links', L.highlightLinks, '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>'],
      ['guide', L.readingGuide, '<rect x="3" y="8" width="18" height="8" rx="1"/><line x1="3" y1="12" x2="21" y2="12"/>'],
      ['cursor', L.largeCursor, '<path d="M4 3l15 9-6.5 1.8L9 21z"/>'],
      ['motion', L.pauseMotion, '<rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/>']
    ].map(function (t) {
      return '<button type="button" class="a11y-tile" data-key="' + t[0] + '" aria-pressed="false">' +
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + t[2] + '</svg>' +
        '<span>' + esc(t[1]) + '</span>' +
      '</button>';
    }).join('');

    root.innerHTML =
      '<div id="slims-a11y-panel" role="dialog" aria-label="' + esc(L.title) + '">' +
        '<div class="a11y-head">' +
          '<span class="a11y-head-title">' + esc(L.title) + ' <span class="a11y-kbd">' + esc(L.shortcutHint) + '</span></span>' +
          '<button type="button" class="a11y-close" id="a11y-close-btn" aria-label="' + esc(L.close) + '">&times;</button>' +
        '</div>' +
        '<div class="a11y-body">' +
          '<div class="a11y-size-row">' +
            '<span class="a11y-size-label">' + esc(L.textSize) + '</span>' +
            '<div class="a11y-size-ctrls">' +
              '<button type="button" class="a11y-size-btn" id="a11y-size-dec" aria-label="Decrease text size">&minus;</button>' +
              '<span class="a11y-size-val" id="a11y-size-val">100%</span>' +
              '<button type="button" class="a11y-size-btn" id="a11y-size-inc" aria-label="Increase text size">+</button>' +
            '</div>' +
          '</div>' +
          '<div class="a11y-grid">' + tilesHtml + '</div>' +
        '</div>' +
        '<div class="a11y-foot">' +
          '<button type="button" class="a11y-reset" id="a11y-reset-btn">' + esc(L.resetAll) + '</button>' +
        '</div>' +
      '</div>' +
      '<button type="button" id="slims-a11y-trigger" aria-expanded="false" aria-controls="slims-a11y-panel" aria-label="' + esc(L.openBtn) + '" title="' + esc(L.openBtn) + ' (Alt+U)">' +
        '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
          '<circle cx="12" cy="4.5" r="2"/>' +
          '<path d="M5 8.5h14"/>' +
          '<path d="M12 8.5v5.5"/>' +
          '<path d="M9 21l3-7 3 7"/>' +
        '</svg>' +
        '<span id="slims-a11y-badge">0</span>' +
      '</button>';

    document.body.appendChild(root);

    var trigger  = document.getElementById('slims-a11y-trigger');
    var panel    = document.getElementById('slims-a11y-panel');
    var closeBtn = document.getElementById('a11y-close-btn');
    var resetBtn = document.getElementById('a11y-reset-btn');

    function togglePanel(forceOpen) {
      var open = (typeof forceOpen === 'boolean') ? forceOpen : !panel.classList.contains('is-open');
      panel.classList.toggle('is-open', open);
      trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    trigger.addEventListener('click', function () { togglePanel(); });
    closeBtn.addEventListener('click', function () { togglePanel(false); trigger.focus(); });

    document.getElementById('a11y-size-dec').addEventListener('click', function () {
      var i = SIZE_STEPS.indexOf(state.size);
      if (i > 0) { state.size = SIZE_STEPS[i - 1]; saveState(); applyState(); }
    });
    document.getElementById('a11y-size-inc').addEventListener('click', function () {
      var i = SIZE_STEPS.indexOf(state.size);
      if (i < SIZE_STEPS.length - 1) { state.size = SIZE_STEPS[i + 1]; saveState(); applyState(); }
    });

    panel.addEventListener('click', function (e) {
      var tile = e.target.closest('.a11y-tile[data-key]');
      if (!tile) return;
      var k = tile.dataset.key;
      state[k] = !state[k];
      // High Contrast & Grayscale are mutually exclusive
      if (k === 'contrast' && state.contrast) state.grayscale = false;
      if (k === 'grayscale' && state.grayscale) state.contrast = false;
      saveState();
      applyState();
    });

    resetBtn.addEventListener('click', function () {
      state = Object.assign({}, defaults);
      saveState();
      applyState();
    });

    document.addEventListener('mousemove', function (e) {
      if (state.guide) {
        guide.style.top = Math.max(0, e.clientY - 20) + 'px';
      }
    }, { passive: true });

    document.addEventListener('keydown', function (e) {
      if (e.altKey && e.key.toLowerCase() === 'u') {
        e.preventDefault();
        togglePanel();
      } else if (e.key === 'Escape' && panel.classList.contains('is-open')) {
        togglePanel(false);
        trigger.focus();
      }
    });

    applyState();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mount);
  } else {
    mount();
  }
})();
</script>
