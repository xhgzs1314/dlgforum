/* ============================================================
   散修聚落 · 应用外壳交互
   File: /ast/dg/shell.js
   - iframe 导航（保留 #right 兼容既有脚本）
   - hash 路由 / 前进后退 / 顶栏面包屑
   - 移动端抽屉 / 快捷搜索 / 刷新 / 退出
   ============================================================ */
(function () {
  'use strict';

  var app = document.getElementById('app');
  var iframe = document.getElementById('right');
  var frameWrap = document.getElementById('frameWrap');
  var side = document.getElementById('sidebar');
  var scrim = document.getElementById('scrim');
  var burger = document.getElementById('topBurger');
  var sideClose = document.getElementById('sideClose');
  var crumbGroup = document.getElementById('crumbGroup');
  var crumbPage = document.getElementById('crumbPage');
  var refreshBtn = document.getElementById('refreshBtn');
  var logoutBtn = document.getElementById('logoutBtn');
  var quickForm = document.getElementById('quickSearchForm');
  var quickInput = document.getElementById('quickInput');

  var PERSONNEL_TOKEN = 'yhalpomxhys0183';
  var navItems = Array.prototype.slice.call(document.querySelectorAll('.nav-item[data-href], .rail__item[data-href]'));
  var metaItems = Array.prototype.slice.call(document.querySelectorAll('.nav-item[data-href]'));

  function findItem(href) {
    var base = (href || '').split('?')[0].split('#')[0];
    for (var i = 0; i < metaItems.length; i++) {
      var h = metaItems[i].getAttribute('data-href');
      if (h === base) return metaItems[i];
    }
    return null;
  }

  function markActive(href, meta) {
    var base = (href || '').split('?')[0].split('#')[0];
    var matched = findItem(base);
    var activeHref = matched ? matched.getAttribute('data-href') : (base === 'personnalinfo.php' ? 'personnalinfo.php' : null);
    // Rail and sidebar are two representations; highlight both for the same href
    navItems.forEach(function (el) {
      var on = !!activeHref && el.getAttribute('data-href') === activeHref;
      el.classList.toggle('is-active', on);
      if (on) el.setAttribute('aria-current', 'page');
      else el.removeAttribute('aria-current');
    });
    if (meta) {
      crumbGroup.textContent = meta.group || '聚落大厅';
      crumbPage.textContent = meta.title || '帖子推荐';
    } else if (matched) {
      crumbGroup.textContent = matched.getAttribute('data-group') || '聚落大厅';
      crumbPage.textContent = matched.getAttribute('data-title') || '聚落大厅';
    } else if (base === 'personnalinfo.php') {
      crumbGroup.textContent = '个人中心';
      crumbPage.textContent = '个人面板';
    } else if (base === 'gctdxq.php') {
      crumbGroup.textContent = '帖子中心';
      crumbPage.textContent = '帖子详情';
    } else if (base === 'callsearch_class.php') {
      crumbGroup.textContent = '帖子中心';
      crumbPage.textContent = '板块帖文';
    } else if (base === 'callsearch.php') {
      crumbGroup.textContent = '帖子中心';
      crumbPage.textContent = '搜索结果';
    } else {
      crumbGroup.textContent = '聚落大厅';
      crumbPage.textContent = '内容';
    }
  }

  function setHash(href) {
    try {
      var next = '#' + href;
      if (location.hash !== next) history.replaceState(null, '', next);
    } catch (e) {}
  }

  function navigate(href, opts) {
    opts = opts || {};
    var target = href;
    // Same exact URL: reload instead of no-op
    var current = iframe.getAttribute('src') || '';
    if (current === target && opts.reload) {
      try { iframe.contentWindow.location.reload(); } catch (e) { iframe.src = target; }
      return;
    }
    frameWrap.classList.add('is-loading');
    iframe.src = target;
    if (!opts.keepHash) setHash(target);
    markActive(target);
    closeSide();
  }

  function postPersonnel() {
    var uid = '';
    try { uid = sessionStorage.getItem('user') || ''; } catch (e) {}
    var form = document.createElement('form');
    form.method = 'POST';
    form.action = 'personnalinfo.php';
    form.target = 'right';
    form.style.display = 'none';
    var t = document.createElement('input');
    t.type = 'hidden'; t.name = 'token'; t.value = PERSONNEL_TOKEN;
    var u = document.createElement('input');
    u.type = 'hidden'; u.name = 'userid'; u.value = uid;
    form.appendChild(t);
    form.appendChild(u);
    document.body.appendChild(form);
    frameWrap.classList.add('is-loading');
    form.submit();
    setTimeout(function () { if (form.parentNode) form.parentNode.removeChild(form); }, 500);
    setHash('personnalinfo.php');
    markActive('personnalinfo.php');
    closeSide();
  }

  navItems.forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      if (el.getAttribute('data-action') === 'personnals') {
        postPersonnel();
        return;
      }
      var href = el.getAttribute('data-href');
      if (href) navigate(href);
    });
  });

  iframe.addEventListener('load', function () {
    frameWrap.classList.remove('is-loading');
    try {
      var path = iframe.contentWindow.location.pathname.split('/').pop() || 'recpostf.php';
      var search = iframe.contentWindow.location.search || '';
      var current = path + search;
      markActive(path);
      setHash(current);
    } catch (e) {}
  });
  // Safety: never leave the loading bar stuck
  iframe.addEventListener('error', function () { frameWrap.classList.remove('is-loading'); });

  window.addEventListener('hashchange', function () {
    var h = (location.hash || '').replace(/^#/, '');
    if (!h) return;
    var current = '';
    try { current = iframe.contentWindow.location.pathname.split('/').pop() + (iframe.contentWindow.location.search || ''); } catch (e) {}
    if (h.split('?')[0] === current.split('?')[0] && h === current) return;
    navigate(h, { keepHash: true });
  });

  /* Mobile drawer */
  function openSide() {
    app.classList.add('is-side-open');
    if (burger) burger.setAttribute('aria-expanded', 'true');
  }
  function closeSide() {
    app.classList.remove('is-side-open');
    if (burger) burger.setAttribute('aria-expanded', 'false');
  }
  if (burger) burger.addEventListener('click', openSide);
  if (sideClose) sideClose.addEventListener('click', closeSide);
  if (scrim) scrim.addEventListener('click', closeSide);

  /* Refresh */
  if (refreshBtn) refreshBtn.addEventListener('click', function () {
    frameWrap.classList.add('is-loading');
    try { iframe.contentWindow.location.reload(); } catch (e) { iframe.src = iframe.src; }
    setTimeout(function () { frameWrap.classList.remove('is-loading'); }, 1200);
  });

  /* Logout with custom confirm */
  window.logout = function () {
    var run = function () {
      try { sessionStorage.removeItem('user'); } catch (e) {}
      window.location.href = 'lgreg.php';
    };
    if (window.DG && DG.confirm) {
      DG.confirm({
        title: '退出登录？',
        message: '退出后需要重新输入账号与密钥才能回到聚落大厅。',
        confirmText: '退出登录',
        cancelText: '再待一会',
        danger: true
      }).then(function (ok) { if (ok) run(); });
    } else {
      run();
    }
  };
  if (logoutBtn) logoutBtn.addEventListener('click', window.logout);

  /* Quick search */
  if (quickForm) {
    quickForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var q = (quickInput.value || '').trim();
      var target = 'gctd.php' + (q ? '#q=' + encodeURIComponent(q) : '');
      navigate(target);
      quickInput.value = '';
    });
  }
  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      if (quickInput && quickInput.offsetParent !== null) quickInput.focus();
    }
    if (e.key === 'Escape') closeSide();
  });

  /* Initial route from hash */
  var initial = (location.hash || '').replace(/^#/, '');
  if (initial) {
    var known = initial.split('?')[0].split('#')[0];
    if (known === 'personnalinfo.php') {
      postPersonnel();
    } else {
      iframe.src = initial;
      markActive(known);
    }
  } else {
    markActive('recpostf.php');
  }

  /* User card from sessionStorage */
  var nmEl = document.getElementById('userName');
  var avEl = document.getElementById('userAvatar');
  var avRail = document.getElementById('railAvatar');
  var uid = '', nm = '', png = '';
  try {
    uid = sessionStorage.getItem('user') || '';
    nm = sessionStorage.getItem('user_nm') || '';
    png = sessionStorage.getItem('sspng') || '';
  } catch (e) {}
  var displayName = nm || '散修';
  if (nmEl) nmEl.textContent = displayName;
  function looksLikeImage(s) {
    return /^(https?:\/\/|\/|\.\.?\/|data:image\/)/i.test(s) || /\.(png|jpe?g|webp|gif|svg)(\?.*)?$/i.test(s);
  }
  function fillAvatar(el) {
    if (!el) return;
    if (looksLikeImage(png)) {
      var img = document.createElement('img');
      img.alt = displayName;
      img.src = png;
      img.addEventListener('error', function () {
        el.textContent = displayName.slice(0, 1);
      });
      el.insertBefore(img, el.firstChild);
    } else {
      el.textContent = displayName.slice(0, 1);
    }
  }
  fillAvatar(avEl);
  if (avRail) {
    if (looksLikeImage(png)) {
      var rimg = document.createElement('img');
      rimg.alt = displayName;
      rimg.src = png;
      rimg.addEventListener('error', function () { avRail.textContent = displayName.slice(0, 1); });
      avRail.appendChild(rimg);
    } else {
      avRail.textContent = displayName.slice(0, 1);
    }
  }
})();
