/* ============================================================
   散修聚落 · Theme + Shared UI runtime
   File: /ast/dg/theme.js  (no dependencies)
   - 三档主题：auto / light / dark，localStorage 持久化
   - iframe 同步：storage 事件 + 轮询兜底
   - DG.toast / DG.confirm / DG.copy
   ============================================================ */
(function () {
  'use strict';

  var KEY = 'dg-theme';
  var root = document.documentElement;
  var mq = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

  function safeGet() {
    try { return localStorage.getItem(KEY) || 'auto'; } catch (e) { return 'auto'; }
  }
  function safeSet(v) {
    try { localStorage.setItem(KEY, v); } catch (e) {}
  }
  function resolve(pref) {
    if (pref === 'light' || pref === 'dark') return pref;
    return mq && mq.matches ? 'dark' : 'light';
  }

  function updateMeta(theme) {
    var meta = document.querySelector('meta[name="theme-color"]');
    if (!meta) {
      meta = document.createElement('meta');
      meta.setAttribute('name', 'theme-color');
      document.head.appendChild(meta);
    }
    meta.setAttribute('content', theme === 'dark' ? '#070a10' : '#f1ece1');
  }

  var current = resolve(safeGet());

  function paintSwitches() {
    var pref = safeGet();
    var nodes = document.querySelectorAll('[data-dg-theme-switch]');
    for (var i = 0; i < nodes.length; i++) {
      var btns = nodes[i].querySelectorAll('button[data-dg-theme]');
      for (var j = 0; j < btns.length; j++) {
        btns[j].setAttribute('aria-pressed', btns[j].getAttribute('data-dg-theme') === pref ? 'true' : 'false');
      }
    }
  }

  function apply(theme, persist) {
    current = theme;
    root.setAttribute('data-theme', theme);
    root.style.colorScheme = theme;
    updateMeta(theme);
    paintSwitches();
    try {
      window.dispatchEvent(new CustomEvent('dg-theme-change', { detail: { theme: theme, pref: safeGet() } }));
    } catch (e) {}
    if (persist) safeSet(theme);
  }

  function setPref(pref) {
    if (pref !== 'auto' && pref !== 'light' && pref !== 'dark') pref = 'auto';
    safeSet(pref);
    apply(resolve(pref), false);
  }

  // Apply ASAP to avoid flash
  apply(current, false);

  if (mq) {
    var onMq = function () {
      if (safeGet() === 'auto') apply(resolve('auto'), false);
    };
    if (mq.addEventListener) mq.addEventListener('change', onMq);
    else if (mq.addListener) mq.addListener(onMq);
  }

  // Sync across iframes / tabs
  window.addEventListener('storage', function (e) {
    if (e.key === KEY) apply(resolve(e.newValue || 'auto'), false);
  });
  // Fallback for browsers/iframes where storage event is unreliable
  var lastSeen = safeGet();
  setInterval(function () {
    var p = safeGet();
    if (p !== lastSeen) {
      lastSeen = p;
      apply(resolve(p), false);
    }
  }, 800);

  /* ---------- Icons ---------- */
  var ICONS = {
    auto: '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 3a9 9 0 0 0 0 18z" fill="currentColor" stroke="none"/></svg>',
    light: '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2.2M12 19.3v2.2M4.2 4.2l1.6 1.6M18.2 18.2l1.6 1.6M2.5 12h2.2M19.3 12h2.2M4.2 19.8l1.6-1.6M18.2 5.8l1.6-1.6"/></svg>',
    dark: '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 14.2A8.5 8.5 0 0 1 9.8 3.5a8.5 8.5 0 1 0 10.7 10.7z"/></svg>'
  };
  var LABELS = { auto: '跟随系统', light: '素笺 · 浅色', dark: '玄夜 · 深色' };

  function mountSwitch(host) {
    if (host.getAttribute('data-dg-mounted') === '1') return;
    host.setAttribute('data-dg-mounted', '1');
    host.classList.add('dg-theme-switch');
    host.setAttribute('role', 'group');
    host.setAttribute('aria-label', '主题切换');
    var order = ['auto', 'light', 'dark'];
    for (var i = 0; i < order.length; i++) {
      (function (val) {
        var b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('data-dg-theme', val);
        b.setAttribute('title', LABELS[val]);
        b.setAttribute('aria-label', LABELS[val]);
        b.innerHTML = ICONS[val];
        b.addEventListener('click', function () { setPref(val); });
        host.appendChild(b);
      })(order[i]);
    }
    paintSwitches();
  }

  function mountAll() {
    var nodes = document.querySelectorAll('[data-dg-theme-switch]');
    for (var i = 0; i < nodes.length; i++) mountSwitch(nodes[i]);
  }

  /* ---------- Toast ---------- */
  function toast(msg, type, duration) {
    if (!msg) return;
    type = type || 'info';
    duration = typeof duration === 'number' ? duration : 2600;
    var wrap = document.querySelector('.dg-toasts');
    if (!wrap) {
      wrap = document.createElement('div');
      wrap.className = 'dg-toasts';
      wrap.setAttribute('aria-live', 'polite');
      wrap.setAttribute('aria-atomic', 'false');
      document.body.appendChild(wrap);
    }
    var el = document.createElement('div');
    el.className = 'dg-toast dg-toast--' + type;
    el.setAttribute('role', type === 'error' ? 'alert' : 'status');
    var dot = document.createElement('span');
    dot.className = 'dg-toast__dot';
    var text = document.createElement('span');
    text.textContent = String(msg);
    el.appendChild(dot);
    el.appendChild(text);
    wrap.appendChild(el);
    var remove = function () {
      if (el.classList.contains('is-leaving')) return;
      el.classList.add('is-leaving');
      setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 240);
    };
    el.addEventListener('click', remove);
    setTimeout(remove, duration);
    return el;
  }

  /* ---------- Confirm modal ---------- */
  function confirm(opts) {
    opts = opts || {};
    return new Promise(function (resolve) {
      var lastFocus = document.activeElement;
      var backdrop = document.createElement('div');
      backdrop.className = 'dg-modal-backdrop';
      backdrop.innerHTML =
        '<div class="dg-modal" role="dialog" aria-modal="true" aria-labelledby="dg-modal-title">' +
        '<h3 id="dg-modal-title"></h3><p></p>' +
        '<div class="dg-modal__actions">' +
        '<button type="button" class="dg-btn dg-btn--ghost dg-btn--sm" data-act="cancel"></button>' +
        '<button type="button" class="dg-btn dg-btn--sm" data-act="ok"></button>' +
        '</div></div>';
      backdrop.querySelector('h3').textContent = opts.title || '确认操作';
      backdrop.querySelector('p').textContent = opts.message || '';
      var cancelBtn = backdrop.querySelector('[data-act="cancel"]');
      var okBtn = backdrop.querySelector('[data-act="ok"]');
      cancelBtn.textContent = opts.cancelText || '取消';
      okBtn.textContent = opts.confirmText || '确认';
      okBtn.className += opts.danger ? ' dg-btn--danger' : ' dg-btn--primary';
      function close(val) {
        document.removeEventListener('keydown', onKey, true);
        if (backdrop.parentNode) backdrop.parentNode.removeChild(backdrop);
        try { if (lastFocus && lastFocus.focus) lastFocus.focus(); } catch (e) {}
        resolve(val);
      }
      function onKey(e) {
        if (e.key === 'Escape') { e.preventDefault(); close(false); }
        if (e.key === 'Enter' && document.activeElement === okBtn) { e.preventDefault(); close(true); }
      }
      cancelBtn.addEventListener('click', function () { close(false); });
      okBtn.addEventListener('click', function () { close(true); });
      backdrop.addEventListener('mousedown', function (e) { if (e.target === backdrop) close(false); });
      document.addEventListener('keydown', onKey, true);
      document.body.appendChild(backdrop);
      setTimeout(function () { okBtn.focus(); }, 30);
    });
  }

  /* ---------- Helpers ---------- */
  function copy(text) {
    var done = function () { toast('已复制到剪贴板', 'success', 1600); };
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(done).catch(function () { fallback(); });
    } else fallback();
    function fallback() {
      var ta = document.createElement('textarea');
      ta.value = text;
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      try { document.execCommand('copy'); done(); } catch (e) { toast('复制失败，请手动选择复制', 'error'); }
      document.body.removeChild(ta);
    }
  }

  window.DG = {
    theme: {
      get: function () { return current; },
      getPref: safeGet,
      set: setPref,
      resolve: resolve
    },
    toast: toast,
    confirm: confirm,
    copy: copy,
    icons: ICONS
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountAll);
  } else {
    mountAll();
  }
})();
