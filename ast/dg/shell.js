/* ============================================================
   散修聚落 · 应用外壳（History API 前端路由，无 iframe）
   File: /ast/dg/shell.js
   - 语义化 URL：/user/、/user/channels、/user/c/<id>、/user/t/<id>、/user/search?q=...
   - fetch 局部渲染 + pushState/popstate，刷新/后退/分享可用
   ============================================================ */
(function () {
  'use strict';

  var app = document.getElementById('app');
  var frameWrap = document.getElementById('frameWrap');
  var contentHost = document.getElementById('contentHost');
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

  if (!contentHost) {
    contentHost = document.createElement('div');
    contentHost.id = 'contentHost';
    contentHost.className = 'content-host';
    if (frameWrap) frameWrap.appendChild(contentHost);
  }

  var navItems = Array.prototype.slice.call(document.querySelectorAll('.nav-item[data-route], .rail__item[data-route]'));

  /* ---------------- 路由表 ---------------- */
  function decodeSeg(s) {
    try { return decodeURIComponent(s); } catch (e) { return s; }
  }
  var ROUTES = [
    { name: 'feed', pattern: /^\/user\/?$/, group: '帖子中心', title: '帖子推荐', nav: '/user/', page: 'recpostf.php' },
    { name: 'channels', pattern: /^\/user\/channels\/?$/, group: '帖子中心', title: '板块总览', nav: '/user/channels', page: 'post_class.php' },
    { name: 'search', pattern: /^\/user\/search\/?$/, group: '帖子中心', title: '搜索帖子', nav: '/user/search', dynamic: true },
    { name: 'class', pattern: /^\/user\/c\/([^/]+)\/?$/, group: '帖子中心', title: '板块帖文', nav: '', page: 'callsearch_class.php', method: 'POST' },
    { name: 'post', pattern: /^\/user\/t\/([^/]+)\/?$/, group: '帖子中心', title: '帖子详情', nav: '', page: 'gctdxq.php', method: 'POST' },
    { name: 'chat', pattern: /^\/user\/chat\/?$/, group: '聊天室', title: '公共聊天室', nav: '/user/chat', page: 'lts.php' },
    { name: 'compose', pattern: /^\/user\/compose\/?$/, group: '创作', title: '发布帖子', nav: '/user/compose', page: 'zgsq.php' },
    { name: 'notices', pattern: /^\/user\/notices\/?$/, group: '个人中心', title: '消息通知', nav: '/user/notices', page: 'notice.php' },
    { name: 'inbox', pattern: /^\/user\/inbox\/?$/, group: '个人中心', title: '收件箱', nav: '/user/inbox', page: 'inbox.php' },
    { name: 'messages', pattern: /^\/user\/messages\/?$/, group: '个人中心', title: '个人私信', nav: '/user/messages', page: 'sxp.php' },
    { name: 'profile', pattern: /^\/user\/profile\/?$/, group: '个人中心', title: '资料修改', nav: '/user/profile', page: 'forme.php' },
    { name: 'checkin', pattern: /^\/user\/checkin\/?$/, group: '个人中心', title: '个人签到', nav: '/user/checkin', page: 'daydate.php' },
    { name: 'shop', pattern: /^\/user\/shop\/?$/, group: '坊市', title: '论坛商城', nav: '/user/shop', page: 'spcoins.php' },
    { name: 'me', pattern: /^\/user\/me\/?$/, group: '个人中心', title: '个人面板', nav: '/user/me', page: 'personnalinfo.php', method: 'POST' }
  ];

  var LEGACY_HASH = {
    'recpostf.php': '/user/',
    'post_class.php': '/user/channels',
    'gctd.php': '/user/search',
    'lts.php': '/user/chat',
    'zgsq.php': '/user/compose',
    'notice.php': '/user/notices',
    'sxp.php': '/user/messages',
    'forme.php': '/user/profile',
    'daydate.php': '/user/checkin',
    'spcoins.php': '/user/shop',
    'personnalinfo.php': '/user/me'
  };

  var navSeq = 0;
  var moduleClasses = [];
  var loadedLibs = {};

  /* ---------------- 模块生命周期清理（document/window 监听与定时器） ---------------- */
  var tracking = false;
  var currentListeners = [];
  var currentIntervals = [];
  var currentTimeouts = [];
  var origAddEventListener = EventTarget.prototype.addEventListener;
  var origRemoveEventListener = EventTarget.prototype.removeEventListener;
  var origSetInterval = window.setInterval.bind(window);
  var origClearInterval = window.clearInterval.bind(window);
  var origSetTimeout = window.setTimeout.bind(window);
  var origClearTimeout = window.clearTimeout.bind(window);

  // 页面脚本对 document/window 事件的全局捕获，切换路由时统一解绑
  function cleanupModule() {
    currentListeners.forEach(function (it) {
      try { origRemoveEventListener.call(it.target, it.type, it.listener, it.options); } catch (e) {}
    });
    currentListeners = [];
    currentIntervals.forEach(function (id) { try { origClearInterval(id); } catch (e) {} });
    currentIntervals = [];
    currentTimeouts.forEach(function (id) { try { origClearTimeout(id); } catch (e) {} });
    currentTimeouts = [];
    // 清理页面脚本可能设置到 window/document 上的事件属性
    ['onclick', 'oncontextmenu', 'onload', 'onresize', 'onscroll', 'onkeydown', 'onkeyup', 'onmousedown', 'onmouseup', 'onmousemove'].forEach(function (k) {
      try { document[k] = null; } catch (e) {}
      try { if (k !== 'onclick' && k !== 'oncontextmenu') window[k] = null; } catch (e) {}
    });
  }

  function startTracking() {
    tracking = true;
    EventTarget.prototype.addEventListener = function (type, listener, options) {
      if (tracking && (this === window || this === document)) {
        currentListeners.push({ target: this, type: type, listener: listener, options: options });
      }
      return origAddEventListener.call(this, type, listener, options);
    };
    window.setInterval = function () {
      var id = origSetInterval.apply(null, arguments);
      if (tracking) currentIntervals.push(id);
      return id;
    };
    window.setTimeout = function () {
      var id = origSetTimeout.apply(null, arguments);
      if (tracking) currentTimeouts.push(id);
      return id;
    };
  }

  function stopTracking() {
    tracking = false;
    EventTarget.prototype.addEventListener = origAddEventListener;
    window.setInterval = origSetInterval;
    window.setTimeout = origSetTimeout;
  }

  function isLibraryScript(abs) {
    return /\/(ast|yhxplus)\//.test(abs);
  }

  function transformCode(code) {
    // 将顶层 const/let 降级为 var，避免前端路由重复执行页面脚本时重复声明报错
    return String(code).replace(/\b(const|let)\s+/g, 'var ');
  }

  function currentToken() {
    return window.DG_TOKEN || '';
  }
  function currentUid() {
    try { return sessionStorage.getItem('user') || ''; } catch (e) { return ''; }
  }

  function matchRoute(pathname) {
    for (var i = 0; i < ROUTES.length; i++) {
      var m = ROUTES[i].pattern.exec(pathname);
      if (m) {
        return { route: ROUTES[i], match: m };
      }
    }
    return null;
  }

  function parseLocation(href) {
    var u;
    try { u = new URL(href, location.origin); } catch (e) { u = new URL(location.origin + '/user/'); }
    var found = matchRoute(u.pathname);
    if (!found) return null;
    return { route: found.route, match: found.match, url: u, pathname: u.pathname, search: u.search };
  }

  function canonicalizePath(rawPath) {
    var u;
    try { u = new URL(rawPath, location.origin); } catch (e) { return null; }
    var found = matchRoute(u.pathname);
    if (!found) return null;
    // search 页面统一：无 q → gctd 搜索页；有 q → callsearch 结果页
    return u.pathname + u.search;
  }

  /* ---------------- 面包屑与导航高亮 ---------------- */
  function setActiveNav(navPath) {
    navItems.forEach(function (el) {
      var r = el.getAttribute('data-route');
      var on = !!navPath && r === navPath;
      el.classList.toggle('is-active', on);
      if (on) el.setAttribute('aria-current', 'page');
      else el.removeAttribute('aria-current');
    });
  }

  function setCrumb(group, title) {
    if (crumbGroup) crumbGroup.textContent = group;
    if (crumbPage) crumbPage.textContent = title;
  }

  /* ---------------- 资源加载 ---------------- */
  function getModuleAssetRoot() {
    var el = document.getElementById('dgModuleAssets');
    if (!el) {
      el = document.createElement('div');
      el.id = 'dgModuleAssets';
      el.setAttribute('data-dg-module-assets', '1');
      document.head.appendChild(el);
    }
    return el;
  }

  function applyModuleAssets(doc) {
    var root = getModuleAssetRoot();
    root.innerHTML = '';
    // stylesheets
    var links = doc.querySelectorAll('link[rel="stylesheet"]');
    var seen = {};
    Array.prototype.forEach.call(links, function (l) {
      var href = l.getAttribute('href') || '';
      if (!href) return;
      var abs = '';
      try { abs = new URL(href, location.origin + '/user/').href; } catch (e) { abs = href; }
      if (seen[abs]) return;
      seen[abs] = 1;
      // 跳过外壳已加载的公共样式
      var existing = document.querySelectorAll('head > link[rel="stylesheet"]');
      for (var i = 0; i < existing.length; i++) {
        if (existing[i].href === abs) return;
      }
      var link = document.createElement('link');
      link.rel = 'stylesheet';
      link.href = abs;
      root.appendChild(link);
    });
    // style blocks (head + body)
    var styles = doc.querySelectorAll('style');
    Array.prototype.forEach.call(styles, function (st) {
      var css = st.textContent || '';
      if (!css.trim()) return;
      var style = document.createElement('style');
      style.setAttribute('data-dg-module-style', '1');
      style.textContent = css;
      root.appendChild(style);
    });
  }

  function loadScriptElement(src) {
    return new Promise(function (resolve) {
      var abs = src;
      try { abs = new URL(src, location.origin + '/user/').href; } catch (e) {}
      var isLib = isLibraryScript(abs);
      // 公共库只加载一次（跳过已加载的 theme/authgame 等）
      if (isLib) {
        if (loadedLibs[abs]) { resolve(); return; }
        loadedLibs[abs] = true;
      }
      if (isLib) {
        var s = document.createElement('script');
        s.src = abs;
        s.async = false;
        s.onload = function () { resolve(); };
        s.onerror = function () { resolve(); };
        (document.head || document.documentElement).appendChild(s);
        return;
      }
      // 页面脚本：取回文本后按内联方式执行（统一 const→var，支持重复进入页面）
      fetch(abs, { credentials: 'same-origin' })
        .then(function (r) { return r.text(); })
        .then(function (text) { execInlineScript(text); })
        .catch(function () {})
        .then(function () { resolve(); });
    });
  }

  function execInlineScript(code) {
    if (!code || !code.trim()) return;
    try {
      var s = document.createElement('script');
      s.textContent = transformCode(code);
      (document.body || document.documentElement).appendChild(s);
      if (s.parentNode) s.parentNode.removeChild(s);
    } catch (e) {}
  }

  async function executeScripts(scripts) {
    for (var i = 0; i < scripts.length; i++) {
      var sc = scripts[i];
      if (sc.src) {
        var abs = sc.src;
        try { abs = new URL(sc.src, location.origin + '/user/').href; } catch (e) {}
        if (isLibraryScript(abs)) {
          var wasTracking = tracking;
          if (wasTracking) stopTracking();
          await loadScriptElement(sc.src);
          if (wasTracking) startTracking();
        } else {
          await loadScriptElement(sc.src);
        }
      } else if (sc.code) {
        execInlineScript(sc.code);
      }
    }
  }

  /* ---------------- 构造页面请求 ---------------- */
  function buildRequest(parsed) {
    var route = parsed.route;
    var u = parsed.url;
    var page = route.page;
    var method = route.method || 'GET';
    var params = [];
    if (route.name === 'search') {
      var q = u.searchParams.get('q');
      var pageNum = u.searchParams.get('page') || '1';
      if (q) {
        page = 'callsearch.php';
        method = 'POST';
        params.push(['search_p', q]);
        params.push(['page', pageNum]);
      } else {
        page = 'gctd.php';
        method = 'GET';
      }
    } else if (route.name === 'class') {
      params.push(['search_p', decodeSeg(parsed.match[1])]);
      params.push(['page', u.searchParams.get('page') || '1']);
    } else if (route.name === 'post') {
      var title = u.searchParams.get('title') || '';
      params.push(['id', decodeSeg(parsed.match[1])]);
      params.push(['search_content', title || ' ']);
    } else if (route.name === 'me') {
      params.push(['userid', currentUid()]);
    }
    if (method === 'POST') {
      params.push(['token', currentToken()]);
    }
    var query = '';
    if (method === 'GET' && u.search) {
      query = u.search;
    } else if (route.name === 'feed' && u.search) {
      query = u.search;
    }
    return {
      url: '/user/' + page + (query || ''),
      method: method,
      body: params,
      page: page
    };
  }

  /* ---------------- 渲染核心 ---------------- */
  async function renderLocation(loc, opts) {
    opts = opts || {};
    var parsed = parseLocation(loc.pathname + loc.search);
    if (!parsed) {
      parsed = { route: ROUTES[0], match: ['/user/'], url: new URL(location.origin + '/user/'), search: '' };
    }
    var seq = ++navSeq;
    if (frameWrap) frameWrap.classList.add('is-loading');
    var req = buildRequest(parsed);
    var fetchOpts = {
      method: req.method,
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    };
    if (req.method === 'POST') {
      var form = new URLSearchParams();
      req.body.forEach(function (pair) { form.append(pair[0], pair[1]); });
      fetchOpts.body = form;
      fetchOpts.headers['Content-Type'] = 'application/x-www-form-urlencoded; charset=UTF-8';
    }
    var html = '';
    try {
      var resp = await fetch(req.url, fetchOpts);
      if (resp.redirected && /lgreg\.php/.test(resp.url)) {
        window.location.href = '/user/lgreg.php';
        return;
      }
      if (resp.status === 401 || resp.status === 403) {
        var txt = await resp.text();
        try {
          var j = JSON.parse(txt);
          if (j && j.message && j.message.indexOf('登录') !== -1) {
            window.location.href = '/user/lgreg.php';
            return;
          }
        } catch (e) {}
        html = txt;
      } else {
        html = await resp.text();
      }
    } catch (e) {
      html = '<main class="pg"><div class="dg-empty"><h3>加载失败</h3><p>请检查网络后点击刷新重试。</p></div></main>';
    }
    if (seq !== navSeq) return;

    var doc = new DOMParser().parseFromString(html, 'text/html');
    // 收集脚本（顺序：head -> body 文档顺序）
    var scriptNodes = Array.prototype.slice.call(doc.querySelectorAll('script'));
    var scripts = scriptNodes.map(function (s) {
      return { src: s.getAttribute('src') || '', code: s.getAttribute('src') ? '' : (s.textContent || '') };
    });
    scriptNodes.forEach(function (s) { if (s.parentNode) s.parentNode.removeChild(s); });

    // 应用样式资源并从待注入正文中移除（避免重复 <style>/<link>）
    applyModuleAssets(doc);
    Array.prototype.forEach.call(doc.querySelectorAll('style, link[rel="stylesheet"]'), function (n) {
      if (n.parentNode) n.parentNode.removeChild(n);
    });

    // 更新 body 模块类
    if (moduleClasses.length) {
      document.body.classList.remove.apply(document.body.classList, moduleClasses);
    }
    moduleClasses = [];
    (doc.body.className || '').split(/\s+/).forEach(function (c) {
      if (!c || c === 'dg-page') return;
      moduleClasses.push(c);
    });
    if (moduleClasses.length) {
      document.body.classList.add.apply(document.body.classList, moduleClasses);
    }

    // H-03：内容页关闭外壳噪点叠加，避免内容被压暗/视觉挤压（首页保留）
    var grain = document.querySelector('body.shell > .dg-grain');
    if (grain) grain.style.display = parsed.route.name === 'feed' ? '' : 'none';

    // 清理上一页挂在 window/document 上的监听与定时器（先解绑再替换 DOM）
    cleanupModule();

    // 插入内容
    var bodyHtml = doc.body.innerHTML;
    contentHost.innerHTML = bodyHtml;
    contentHost.scrollTop = 0;

    // 面包屑
    var group = parsed.route.group;
    var title = parsed.route.title;
    if (parsed.route.name === 'search') {
      title = new URLSearchParams(parsed.search || '').get('q') ? '搜索结果' : '搜索帖子';
    }
    setCrumb(group, title);
    setActiveNav(parsed.route.nav);
    document.title = title + ' · 聚落大厅';
    closeSide();

    // 依次执行页面脚本，并记录本页注册的全局监听/定时器以便切页时清理
    startTracking();
    await executeScripts(scripts);
    if (seq !== navSeq) { stopTracking(); return; }
    try {
      document.dispatchEvent(new Event('DOMContentLoaded'));
      window.dispatchEvent(new Event('load'));
    } catch (e) {}
    stopTracking();

    if (frameWrap) frameWrap.classList.remove('is-loading');
    if (opts.focus !== false) {
      try { contentHost.focus({ preventScroll: true }); } catch (e) {}
    }
  }

  // shell 内部导航历史（语义 URL），供模块页“返回”按钮使用
  var shellHistory = [];
  if (location.pathname + location.search) {
    shellHistory.push(location.pathname + location.search);
  }

  function navigate(path, opts) {
    opts = opts || {};
    var target = canonicalizePath(path);
    if (!target) {
      window.location.href = path;
      return;
    }
    var full;
    try { full = new URL(target, location.origin); } catch (e) { return; }
    var current = location.pathname + location.search;
    var next = full.pathname + full.search;
    // gctd 搜索页（无 q）直接进入 search 页
    if (opts.replace) {
      try { history.replaceState({ route: target }, '', next); } catch (e) {}
      if (shellHistory.length) shellHistory[shellHistory.length - 1] = next;
      else shellHistory.push(next);
    } else if (current !== next) {
      try { history.pushState({ route: target }, '', next); } catch (e) {}
      shellHistory.push(next);
    }
    return renderLocation({ pathname: full.pathname, search: full.search });
  }

  function goBack(fallback) {
    var back = '';
    // 弹出当前页，找到上一个 shell 内部页面
    if (shellHistory.length > 1) {
      shellHistory.pop();
      back = shellHistory[shellHistory.length - 1];
    }
    if (!back || back === location.pathname + location.search) {
      back = fallback || '/user/';
    }
    return navigate(back, { replace: true });
  }

  /* ---------------- 侧栏/顶栏事件 ---------------- */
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

  navItems.forEach(function (el) {
    el.addEventListener('click', function (e) {
      var route = el.getAttribute('data-route');
      if (!route) return;
      e.preventDefault();
      navigate(route);
    });
  });

  if (refreshBtn) refreshBtn.addEventListener('click', function () {
    navigate(location.pathname + location.search, { replace: true });
  });

  window.addEventListener('popstate', function () {
    var current = location.pathname + location.search;
    if (shellHistory[shellHistory.length - 1] !== current) shellHistory.push(current);
    renderLocation({ pathname: location.pathname, search: location.search }, { push: false });
  });

  /* 内容页返回按钮：事件委托到 shell，避免模块脚本异步加载期间点击无效 */
  document.addEventListener('click', function (e) {
    var backEl = e.target.closest && e.target.closest('#left-beback, [data-dg-back]');
    if (!backEl || !contentHost || !contentHost.contains(backEl)) return;
    e.preventDefault();
    var fallback = backEl.getAttribute('data-dg-back') || '/user/';
    goBack(fallback);
  });

  /* 拦截内容区内指向站内的链接（如排序 ?sort=time、语义链接等），走前端路由 */
  document.addEventListener('click', function (e) {
    if (!contentHost || !contentHost.contains(e.target)) return;
    var a = e.target.closest ? e.target.closest('a[href]') : null;
    if (!a) return;
    if (a.target && a.target !== '_self') return;
    if (a.hasAttribute('download')) return;
    var raw = a.getAttribute('href') || '';
    if (!raw || raw.charAt(0) === '#' || /^javascript:/i.test(raw) || /^mailto:|^tel:/i.test(raw)) return;
    var url;
    try { url = new URL(a.href, location.origin); } catch (err) { return; }
    if (url.origin !== location.origin) return;
    if (url.pathname === '/user/' && url.search) {
      // 例如 ?sort=time
      e.preventDefault();
      navigate(url.pathname + url.search);
      return;
    }
    if (matchRoute(url.pathname)) {
      e.preventDefault();
      navigate(url.pathname + url.search);
    }
  });

  /* 拦截内容区内指向调用导航接口的表单（动态 form.submit() 绕过 submit 事件，用包装函数处理） */
  var nativeSubmit = HTMLFormElement.prototype.submit;
  HTMLFormElement.prototype.submit = function () {
    try {
      var self = this;
      var actionUrl = new URL(self.action || location.href, location.origin);
      if (self.target === 'right') self.target = '';
      var fd = new FormData(self);
      var actionPath = actionUrl.pathname.split('/').pop();
      if (actionPath === 'gctdxq.php') {
        var postId = fd.get('id') || '';
        var t = fd.get('search_content') || '';
        navigate('/user/t/' + encodeURIComponent(postId) + (t ? '?title=' + encodeURIComponent(t) : ''));
        return;
      }
      if (actionPath === 'callsearch.php') {
        var q = fd.get('search_p') || '';
        var pg = fd.get('page') || '1';
        navigate('/user/search?q=' + encodeURIComponent(q) + (pg && pg !== '1' ? '&page=' + encodeURIComponent(pg) : ''));
        return;
      }
      if (actionPath === 'callsearch_class.php') {
        var cid = fd.get('search_p') || '';
        var pg2 = fd.get('page') || '1';
        navigate('/user/c/' + encodeURIComponent(cid) + (pg2 && pg2 !== '1' ? '?page=' + encodeURIComponent(pg2) : ''));
        return;
      }
      if (actionPath === 'personnalinfo.php') {
        navigate('/user/me');
        return;
      }
    } catch (err) {}
    return nativeSubmit.apply(this, arguments);
  };

  /* 快捷搜索 */
  if (quickForm) {
    quickForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var q = (quickInput.value || '').trim();
      quickInput.value = '';
      if (q) navigate('/user/search?q=' + encodeURIComponent(q));
      else navigate('/user/search');
    });
  }
  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      if (quickInput && quickInput.offsetParent !== null) quickInput.focus();
    }
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'i' && !e.shiftKey && !e.altKey) {
      var t = e.target;
      var inEditor = t && t.isContentEditable;
      if (!inEditor) {
        e.preventDefault();
        navigate('/user/inbox');
      }
    }
    if (e.key === 'Escape') closeSide();
  });

  /* ---------------- 未读徽章（H-01）：启动拉取 + 30s 轮询 ---------------- */
  var inboxBadge = document.getElementById('inboxBadge');
  var unreadTimer = null;
  function refreshUnread() {
    if (!inboxBadge) return Promise.resolve();
    return fetch('/user/api_unread.php', { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (j) {
        if (!j || j.type !== 'success') return;
        var total = Number(j.total) || 0;
        inboxBadge.hidden = total <= 0;
        if (total > 0) {
          inboxBadge.textContent = total > 99 ? '99+' : String(total);
          inboxBadge.classList.add('is-on');
        } else {
          inboxBadge.textContent = '0';
          inboxBadge.classList.remove('is-on');
        }
      })
      .catch(function () {});
  }
  refreshUnread();
  unreadTimer = origSetInterval(refreshUnread, 30000);
  window.addEventListener('focus', refreshUnread);

  /* 退出登录 */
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

  /* 头像与用户名 */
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
      img.addEventListener('error', function () { el.textContent = displayName.slice(0, 1); });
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

  /* ---------------- 对外 API（供子页面脚本调用） ---------------- */
  window.DGShell = {
    navigate: navigate,
    back: goBack,
    refresh: function () { navigate(location.pathname + location.search, { replace: true }); },
    refreshUnread: refreshUnread,
    openPost: function (id, title) {
      var p = '/user/t/' + encodeURIComponent(id);
      if (title && title.trim()) p += '?title=' + encodeURIComponent(title.trim());
      return navigate(p);
    },
    openClass: function (id, page) {
      var p = '/user/c/' + encodeURIComponent(id);
      if (page && String(page) !== '1') p += '?page=' + encodeURIComponent(page);
      return navigate(p);
    },
    search: function (q) {
      return navigate(q ? '/user/search?q=' + encodeURIComponent(q) : '/user/search');
    },
    pageSearch: function (q, page) {
      var p = '/user/search?q=' + encodeURIComponent(q);
      if (page && String(page) !== '1') p += '&page=' + encodeURIComponent(page);
      return navigate(p);
    },
    pageClass: function (id, page) {
      var p = '/user/c/' + encodeURIComponent(id);
      if (page && String(page) !== '1') p += '?page=' + encodeURIComponent(page);
      return navigate(p);
    }
  };

  /* ---------------- 启动 ---------------- */
  function boot() {
    var path = location.pathname;
    var hash = (location.hash || '').replace(/^#/, '');
    var initial = path + (location.search || '');
    // 兼容旧 hash 路由（#zgsq.php 等）
    if (/\/user\/(index\.php)?$/.test(path) && hash) {
      var fileName = hash.split('?')[0].split('#')[0];
      if (LEGACY_HASH[fileName]) {
        initial = LEGACY_HASH[fileName];
      } else if (/q=/.test(hash)) {
        var mm = hash.match(/q=([^&]+)/);
        initial = '/user/search' + (mm ? '?q=' + mm[1] : '');
      }
    }
    // index.php 统一成 /user/ 或对应语义 URL
    var parsed = parseLocation(initial);
    if (!parsed) parsed = { route: ROUTES[0], match: ['/user/'], url: new URL('/user/', location.origin), search: '', pathname: '/user/', };
    var canonicalPath = parsed.url.pathname + parsed.url.search;
    if (path === '/user/index.php') {
      try { history.replaceState({ route: canonicalPath }, '', canonicalPath); } catch (e) {}
    }
    if (buildRequest(parsed).method === 'POST') {
      // POST 页面首次直接打开时，用 GET 语义 URL 展示（数据通过前端 fetch 提交）
      try { history.replaceState({ route: canonicalPath }, '', parsed.url.pathname + parsed.url.search); } catch (e) {}
    }
    renderLocation({ pathname: parsed.url.pathname, search: parsed.url.search }, { push: false });
  }

  boot();
})();
