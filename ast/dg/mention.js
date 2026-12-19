/* ============================================================
   散修聚落 · @提及（F-03 / J-06）
   File: /ast/dg/mention.js
   - DGMention.attach(input)      @自动补全（contenteditable / textarea / input 通用）
   - DGMention.highlight(root)    正文/评论文本节点中的 @名字 高亮
   - DGMention.observe(root)      动态插入的评论也自动高亮
   ============================================================ */
(function () {
  'use strict';

  var NAME_RE = /@([A-Za-z0-9_\-\u4e00-\u9fff]{1,32})/g;
  var NAME_TEST_RE = /@([A-Za-z0-9_\-\u4e00-\u9fff]{1,32})/;
  var POP_LIMIT = 8;

  function escapeHtml(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  /* ---------------- 正文/评论 高亮 ---------------- */
  function highlight(root) {
    if (!root) return;
    var walker;
    try {
      walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
        acceptNode: function (node) {
          var p = node.parentNode;
          if (!p) return NodeFilter.FILTER_REJECT;
          var tag = (p.tagName || '').toLowerCase();
          if (tag === 'script' || tag === 'style' || tag === 'a' || tag === 'mark') {
            return NodeFilter.FILTER_REJECT;
          }
          return NAME_TEST_RE.test(node.nodeValue) ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
        }
      });
    } catch (e) { return; }
    var nodes = [];
    while (walker.nextNode()) nodes.push(walker.currentNode);
    nodes.forEach(function (node) {
      var text = node.nodeValue;
      var frag = document.createDocumentFragment();
      var last = 0;
      NAME_RE.lastIndex = 0;
      var m;
      while ((m = NAME_RE.exec(text))) {
        if (m.index > last) frag.appendChild(document.createTextNode(text.slice(last, m.index)));
        var mark = document.createElement('mark');
        mark.className = 'dg-mention';
        mark.textContent = '@' + m[1];
        frag.appendChild(mark);
        last = m.index + m[0].length;
      }
      if (last < text.length) frag.appendChild(document.createTextNode(text.slice(last)));
      node.parentNode.replaceChild(frag, node);
    });
  }

  /* 动态内容容器观察（评论 JS 追加后自动高亮） */
  function observe(root) {
    if (!root || !window.MutationObserver) return;
    var timer = null;
    var mo = new MutationObserver(function () {
      if (timer) clearTimeout(timer);
      timer = setTimeout(function () {
        highlight(root);
      }, 120);
    });
    mo.observe(root, { childList: true, subtree: true });
  }

  /* ---------------- @自动补全 ---------------- */
  // 单例浮层：切页复用，避免残留。独立 fixed 定位，不参与任何页面布局。
  var pop = null;
  var popHead = null;
  var popList = null;
  var popStatus = null;
  var active = null; // { input, isEditable, word, start, items, index }

  var USER_SVG = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>';
  var AT_SVG = '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.9 7.9"/></svg>';

  function ensurePop() {
    if (pop) return;
    pop = document.createElement('div');
    pop.className = 'dg-mention-pop';
    pop.setAttribute('role', 'dialog');
    pop.setAttribute('aria-label', '@提及候选');
    pop.style.display = 'none';

    popHead = document.createElement('div');
    popHead.className = 'dg-mention-pop__head';
    popHead.innerHTML = '<span class="dg-mention-pop__icon">' + AT_SVG + '</span>' +
      '<span class="dg-mention-pop__title">提及同修</span>' +
      '<span class="dg-mention-pop__hint">↑↓ 选择 · Enter 确认 · Esc 关闭</span>';
    pop.appendChild(popHead);

    popList = document.createElement('div');
    popList.className = 'dg-mention-pop__list';
    popList.setAttribute('role', 'listbox');
    pop.appendChild(popList);

    popStatus = document.createElement('div');
    popStatus.className = 'dg-mention-pop__status';
    popStatus.textContent = '正在检索…';
    pop.appendChild(popStatus);

    document.body.appendChild(pop);
    document.addEventListener('mousedown', function (e) {
      if (pop.style.display !== 'none' && !pop.contains(e.target) && e.target !== activeInput()) {
        hidePop();
      }
    });
    document.addEventListener('keydown', function (e) {
      if (pop.style.display === 'none' || !active) return;
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        e.preventDefault();
        moveIndex(e.key === 'ArrowDown' ? 1 : -1);
      } else if (e.key === 'Enter' || e.key === 'Tab') {
        if (active.items && active.items.length) {
          e.preventDefault();
          e.stopPropagation();
          pickIndex(active.index);
        }
      } else if (e.key === 'Escape') {
        hidePop();
      }
    }, true);
  }

  function activeInput() { return active ? active.input : null; }

  function hidePop() {
    if (pop) pop.style.display = 'none';
    active = null;
  }

  function moveIndex(dir) {
    if (!active || !active.items || !active.items.length) return;
    var n = active.items.length;
    active.index = (active.index + dir + n) % n;
    renderItems();
  }

  function renderItems() {
    if (!active || !pop) return;
    var html = '';
    active.items.forEach(function (u, i) {
      var img = u.tximg ? '<img src="' + escapeHtml(u.tximg) + '" alt="" onerror="this.style.display=\'none\'">' : USER_SVG;
      html += '<div class="dg-mention-pop__item' + (i === active.index ? ' is-active' : '') + '" role="option" data-i="' + i + '">' +
        '<span class="dg-mention-pop__avatar">' + img + '</span>' +
        '<span class="dg-mention-pop__meta"><strong>' + escapeHtml(u.uname || u.username) + '</strong>' +
        '<small>@' + escapeHtml(u.username) + '</small></span>' +
        '<span class="dg-mention-pop__pick" aria-hidden="true">↵</span></div>';
    });
    popList.innerHTML = html;
    popStatus.textContent = active.items.length + ' 位同修 · 回车选用';
    Array.prototype.forEach.call(popList.querySelectorAll('[data-i]'), function (el) {
      el.addEventListener('mousedown', function (e) {
        e.preventDefault();
        e.stopPropagation();
        pickIndex(Number(el.getAttribute('data-i')));
      });
    });
    var cur = popList.querySelector('.is-active');
    if (cur && cur.scrollIntoView) cur.scrollIntoView({ block: 'nearest' });
  }

  function showPop(input) {
    ensurePop();
    var rect = input.getBoundingClientRect();
    pop.style.display = 'flex';
    // 先显示再测量，避免隐藏态尺寸为 0
    var w = pop.offsetWidth || 320;
    var h = pop.offsetHeight || 280;
    var left = Math.max(12, Math.min(rect.left, window.innerWidth - w - 12));
    var top = rect.bottom + 8;
    if (top + h > window.innerHeight - 12) top = Math.max(12, rect.top - h - 8);
    pop.style.left = left + 'px';
    pop.style.top = top + 'px';
    pop.style.width = Math.max(280, Math.min(rect.width, 420)) + 'px';
  }

  function pickIndex(i) {
    if (!active || !active.items || !active.items[i]) return;
    var u = active.items[i];
    var name = '@' + u.username + ' ';
    var input = active.input;
    if (active.isEditable) {
      var sel = window.getSelection();
      if (sel && sel.rangeCount) {
        var range = sel.getRangeAt(0);
        range.setStart(active.startNode, active.startOffset);
        range.deleteContents();
        var tn = document.createTextNode(name);
        range.insertNode(tn);
        range.setStartAfter(tn);
        range.collapse(true);
        sel.removeAllRanges();
        sel.addRange(range);
      }
    } else {
      var v = input.value || '';
      var s = active.start;
      var e = active.cursor;
      input.value = v.slice(0, s) + name + v.slice(e);
      var caret = s + name.length;
      try { input.setSelectionRange(caret, caret); } catch (err) {}
    }
    hidePop();
    try { input.focus(); } catch (err) {}
  }

  function detectWord(input, isEditable) {
    var word = null;
    var info = null;
    if (isEditable) {
      var sel = window.getSelection();
      if (!sel || !sel.rangeCount) return null;
      var range = sel.getRangeAt(0);
      if (!range.collapsed) return null;
      var node = range.startContainer;
      if (!node || node.nodeType !== 3) return null;
      var before = node.nodeValue.slice(0, range.startOffset);
      var m = before.match(/@([A-Za-z0-9_\-\u4e00-\u9fff]{0,32})$/);
      if (m) {
        word = m[1];
        info = { startNode: node, startOffset: range.startOffset - m[0].length + 1, cursor: range.startOffset };
      }
    } else {
      var val = input.value || '';
      var pos = input.selectionStart;
      if (pos == null) return null;
      var before2 = val.slice(0, pos);
      var m2 = before2.match(/@([A-Za-z0-9_\-\u4e00-\u9fff]{0,32})$/);
      if (m2) {
        word = m2[1];
        info = { start: pos - m2[0].length + 1, cursor: pos };
      }
    }
    if (word === null) return null;
    return { word: word, info: info };
  }

  var fetchSeq = 0;
  function query(word, input, isEditable, info) {
    var seq = ++fetchSeq;
    ensurePop();
    popStatus.textContent = '正在检索「' + (word || '@') + '」…';
    popList.innerHTML = '';
    showPop(input);
    fetch('/user/api_users.php?q=' + encodeURIComponent(word), {
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(function (r) { return r.ok ? r.json() : null; }).then(function (j) {
      if (seq !== fetchSeq) return;
      if (!j || j.type !== 'success') {
        popStatus.textContent = '检索失败，请稍后再试';
        return;
      }
      var users = j.users || [];
      if (!users.length) {
        popStatus.textContent = '未找到匹配的同修，换个关键字试试';
        return;
      }
      active = { input: input, isEditable: isEditable, items: users.slice(0, POP_LIMIT), index: 0, startNode: info.startNode, startOffset: info.startOffset, start: info.start, cursor: info.cursor };
      renderItems();
      showPop(input);
    }).catch(function () {
      if (seq === fetchSeq) popStatus.textContent = '网络异常，请稍后再试';
    });
  }

  function attach(input) {
    if (!input || input.__dgMentionAttached) return;
    input.__dgMentionAttached = true;
    ensurePop();
    var isEditable = input.isContentEditable;
    var handler = function () {
      var found = detectWord(input, isEditable);
      if (!found) { hidePop(); return; }
      query(found.word, input, isEditable, found.info);
    };
    input.addEventListener('input', handler);
    input.addEventListener('keyup', handler);
    input.addEventListener('click', handler);
    input.addEventListener('blur', function () {
      setTimeout(hidePop, 180);
    });
  }

  window.DGMention = {
    attach: attach,
    highlight: highlight,
    observe: observe
  };
})();
