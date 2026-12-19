/* ============================================================
   散修聚落 · 发帖编辑器（J-01 / J-04 / F-03 / J-06）
   File: /ast/dg/composer.js
   - 富文本 / Markdown 双模式（Tab 切换，内容自动迁移）
   - Markdown 实时预览 + 代码高亮
   - @提及自动补全（DGMention.attach）
   - 发布走 AJAX JSON（callplus.php X-Requested-With 分支）
   ============================================================ */
(function () {
  'use strict';

  var tabRtf = document.getElementById('composerTabRtf');
  var tabMd = document.getElementById('composerTabMd');
  var rtfPane = document.getElementById('composerPaneRtf');
  var mdPane = document.getElementById('composerPaneMd');
  var rtfToolbar = document.getElementById('composerToolbarRtf');
  var mdToolbar = document.getElementById('composerToolbarMd');
  var postContent = document.getElementById('post-content');
  var postMd = document.getElementById('post-md');
  var mdPreview = document.getElementById('mdPreview');
  var emojiBtn = document.getElementById('emoji_place');
  var emojiContainer = document.getElementById('emoji-putinthecontiner');
  var publishBtn = document.getElementById('publish-btn');
  var titleInput = document.getElementById('post-title');
  var classSelect = document.getElementById('post-class');
  var tagBox = document.getElementById('post-tags');
  if (tagBox) {
    tagBox.addEventListener('change', function () {
      var checked = tagBox.querySelectorAll('input[type="checkbox"]:checked');
      var full = checked.length >= 5;
      Array.prototype.forEach.call(tagBox.querySelectorAll('input[type="checkbox"]'), function (input) {
        if (!input.checked) input.disabled = full;
      });
    });
  }

  var PLACEHOLDER = '在这里写下详细内容…';
  var mode = 'rtf'; // rtf | md

  function esc(s) { return window.DGMD ? DGMD.escapeHtml(s) : String(s || ''); }

  /* ---------------- placeholder ---------------- */
  function setPlaceholder() {
    if (!postContent) return;
    var html = postContent.innerHTML.replace(/<br\s*\/?>/gi, '').trim();
    if (html === '' || html === PLACEHOLDER) {
      postContent.innerHTML = '<div class="placeholder">' + PLACEHOLDER + '</div>';
    }
  }
  if (postContent) {
    setPlaceholder();
    postContent.addEventListener('focus', function () {
      var p = postContent.querySelector('.placeholder');
      if (p) p.parentNode.removeChild(p);
    });
    postContent.addEventListener('blur', function () {
      var html = postContent.innerHTML.replace(/<br\s*\/?>/gi, '').trim();
      if (html === '') setPlaceholder();
    });
  }

  /* ---------------- Tab 切换与内容迁移 ---------------- */
  function setMode(next) {
    if (!postContent || !postMd || next === mode) return;
    if (next === 'md') {
      var rtfHtml = postContent.innerHTML;
      var hasRtf = rtfHtml.replace(/<br\s*\/?>/gi, '').trim() !== '' && rtfHtml.indexOf(PLACEHOLDER) === -1;
      if (hasRtf && !postMd.value.trim() && window.DGMD) {
        postMd.value = DGMD.htmlToMd(rtfHtml);
      }
      postMd.style.display = '';
      if (rtfPane) rtfPane.style.display = 'none';
      if (mdPane) mdPane.style.display = '';
      if (rtfToolbar) rtfToolbar.style.display = 'none';
      if (mdToolbar) mdToolbar.style.display = '';
    } else {
      var mdText = postMd.value;
      if (mdText.trim() && window.DGMD) {
        var emptyRtf = postContent.innerHTML.replace(/<br\s*\/?>/gi, '').trim() === '' ||
          postContent.innerHTML.indexOf(PLACEHOLDER) !== -1;
        if (emptyRtf) {
          postContent.innerHTML = DGMD.render(mdText);
        }
      }
      if (mdPane) mdPane.style.display = 'none';
      if (rtfPane) rtfPane.style.display = '';
      if (mdToolbar) mdToolbar.style.display = 'none';
      if (rtfToolbar) rtfToolbar.style.display = '';
    }
    mode = next;
    if (tabRtf) tabRtf.classList.toggle('is-active', mode === 'rtf');
    if (tabMd) tabMd.classList.toggle('is-active', mode === 'md');
    if (mode === 'md' && window.DGMD && mdPreview) renderPreview();
  }

  function renderPreview() {
    if (!mdPreview || !window.DGMD) return;
    var html = DGMD.render(postMd.value || '');
    mdPreview.innerHTML = html || '<p class="md-preview__empty">（空）</p>';
    DGMD.highlightRoot(mdPreview);
  }

  if (tabRtf) tabRtf.addEventListener('click', function () { setMode('rtf'); });
  if (tabMd) tabMd.addEventListener('click', function () { setMode('md'); });
  if (postMd) {
    var previewTimer = null;
    postMd.addEventListener('input', function () {
      if (previewTimer) clearTimeout(previewTimer);
      previewTimer = setTimeout(renderPreview, 250);
    });
  }

  /* ---------------- 富文本工具栏 ---------------- */
  function exec(cmd, val) {
    if (!postContent) return;
    postContent.focus();
    try { document.execCommand(cmd, false, val || null); } catch (e) {}
  }
  function insertHtml(html) {
    if (!postContent) return;
    postContent.focus();
    try {
      var p = postContent.querySelector('.placeholder');
      if (p) p.parentNode.removeChild(p);
      document.execCommand('insertHTML', false, html);
    } catch (e) {
      postContent.innerHTML += html;
    }
  }
  function wrapInline(tagOpen, tagClose) {
    var sel = window.getSelection();
    if (!postContent) return;
    postContent.focus();
    var text = sel && sel.rangeCount && !sel.getRangeAt(0).collapsed ? sel.toString() : '';
    if (text) insertHtml(tagOpen + esc(text) + tagClose);
    else insertHtml(tagOpen + tagClose);
  }

  var rtfActions = {
    bold: function () { exec('bold'); },
    italic: function () { exec('italic'); },
    strike: function () { exec('strikeThrough'); },
    h: function () { exec('formatBlock', 'h3'); },
    quote: function () { exec('formatBlock', 'blockquote'); },
    ul: function () { exec('insertUnorderedList'); },
    inlinecode: function () { wrapInline('<code>', '</code>'); },
    codeblock: function () {
      var sel = window.getSelection();
      var text = sel && sel.rangeCount && !sel.getRangeAt(0).collapsed ? sel.toString() : '';
      insertHtml('<pre><code>' + (text ? esc(text) : '在此输入代码') + '</code></pre><p><br></p>');
    },
    link: function () {
      if (!window.layer) return;
      var sel = window.getSelection();
      var text = sel && sel.rangeCount && !sel.getRangeAt(0).collapsed ? sel.toString() : '';
      layer.prompt({ title: '链接地址', formType: 0 }, function (url, idx) {
        layer.close(idx);
        if (!url) return;
        if (!/^(https?:\/\/|\/|\.\/|\.\.\/)/i.test(url)) url = 'https://' + url;
        if (text) insertHtml('<a href="' + esc(url) + '" target="_blank" rel="noopener noreferrer">' + esc(text) + '</a>');
        else insertHtml('<a href="' + esc(url) + '" target="_blank" rel="noopener noreferrer">' + esc(url) + '</a>');
      });
    },
    image: function () { promptMedia('image'); },
    video: function () { promptMedia('video'); }
  };
  if (rtfToolbar) {
    Array.prototype.forEach.call(rtfToolbar.querySelectorAll('[data-cmd]'), function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        var fn = rtfActions[btn.getAttribute('data-cmd')];
        if (fn) fn();
      });
    });
  }

  /* ---------------- Markdown 工具栏 ---------------- */
  function mdWrap(before, after, placeholder) {
    if (!postMd) return;
    var v = postMd.value;
    var s = postMd.selectionStart, e2 = postMd.selectionEnd;
    var sel = v.slice(s, e2) || placeholder || '';
    postMd.value = v.slice(0, s) + before + sel + after + v.slice(e2);
    var caret = s + before.length + sel.length;
    try { postMd.setSelectionRange(caret, caret); } catch (err) {}
    postMd.focus();
    renderPreview();
  }
  function mdInsert(text) {
    if (!postMd) return;
    var v = postMd.value;
    var s = postMd.selectionStart;
    postMd.value = v.slice(0, s) + text + v.slice(postMd.selectionEnd);
    try { postMd.setSelectionRange(s + text.length, s + text.length); } catch (err) {}
    postMd.focus();
    renderPreview();
  }
  var mdActions = {
    bold: function () { mdWrap('**', '**', '粗体文字'); },
    italic: function () { mdWrap('*', '*', '斜体文字'); },
    strike: function () { mdWrap('~~', '~~', '删除文字'); },
    h: function () { mdInsert('### 标题\n'); },
    quote: function () { mdInsert('> 引用内容\n'); },
    ul: function () { mdInsert('- 列表项\n'); },
    inlinecode: function () { mdWrap('`', '`', 'code'); },
    codeblock: function () { mdWrap('\n```js\n', '\n```\n', '// 代码'); },
    link: function () {
      if (!window.layer) return;
      layer.prompt({ title: '链接地址', formType: 0 }, function (url, idx) {
        layer.close(idx);
        if (url) mdWrap('[', '](' + url + ')', '链接文字');
      });
    },
    image: function () { promptMedia('image'); },
    video: function () { promptMedia('video'); }
  };
  if (mdToolbar) {
    Array.prototype.forEach.call(mdToolbar.querySelectorAll('[data-cmd]'), function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        var fn = mdActions[btn.getAttribute('data-cmd')];
        if (fn) fn();
      });
    });
  }

  /* ---------------- 图片 / 视频（两种模式共用） ---------------- */
  function insertMediaUrl(kind, url, name) {
    if (!url) return;
    if (mode === 'md') {
      if (kind === 'image') mdInsert('\n![' + (name || '图片') + '](' + url + ')\n');
      else mdInsert('\n[▶ ' + (name || '视频') + '](' + url + ')\n');
    } else if (kind === 'image') {
      insertHtml('<img src="' + esc(url) + '" alt="' + esc(name || '图片') + '">');
    } else {
      insertHtml('<video controls><source src="' + esc(url) + '" type="video/mp4"></video>');
    }
  }

  function uploadFile(file, kind) {
    if (!file) return;
    var token = window.DG_TOKEN || '';
    var fd = new FormData();
    fd.append('token', token);
    fd.append('file', file);
    var tip = window.layer && layer.msg ? layer.msg('正在上传…', { icon: 16, shade: 0.05, time: 0 }) : null;
    fetch('/user/api_upload.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: fd
    }).then(function (r) { return r.json(); }).then(function (j) {
      if (tip && window.layer) layer.close(tip);
      if (!j || j.type !== 'success') {
        if (window.Qmsg) Qmsg.error((j && j.message) || '上传失败');
        return;
      }
      insertMediaUrl(kind, j.url, j.name);
      if (window.Qmsg) Qmsg.success('上传成功');
    }).catch(function () {
      if (tip && window.layer) layer.close(tip);
      if (window.Qmsg) Qmsg.error('上传失败，请检查网络');
    });
  }

  function promptMedia(kind) {
    if (!window.layer) return;
    // 图片：提供「上传文件 / 输入 URL」两种入口；视频沿用 URL 输入
    if (kind === 'image' && window.layer.open) {
      layer.open({
        type: 1,
        title: '插入图片',
        area: ['420px', 'auto'],
        content: '<div style="padding:18px 20px 20px">' +
          '<button type="button" id="dgUploadPick" class="layui-btn layui-btn-normal" style="margin-right:8px">上传本地图片</button>' +
          '<button type="button" id="dgUploadUrl" class="layui-btn layui-btn-primary">输入图片地址</button>' +
          '<input type="file" id="dgUploadFile" accept="image/*" hidden>' +
          '<div style="margin-top:12px;color:#999;font-size:12px">支持 PNG / JPG / GIF / WEBP / SVG，最大 5MB</div>' +
          '</div>',
        success: function (layerEl) {
          var root = layerEl && layerEl.querySelector ? layerEl : (layerEl && layerEl[0]) ? layerEl[0] : document;
          var pick = root.querySelector('#dgUploadPick');
          var urlBtn = root.querySelector('#dgUploadUrl');
          var fileInput = root.querySelector('#dgUploadFile');
          pick.addEventListener('click', function () { fileInput.click(); });
          fileInput.addEventListener('change', function () {
            if (fileInput.files && fileInput.files[0]) {
              uploadFile(fileInput.files[0], 'image');
              layer.closeAll('page');
            }
          });
          urlBtn.addEventListener('click', function () {
            layer.closeAll('page');
            layer.prompt({ title: '图片URL', formType: 0 }, function (text, idx) {
              layer.close(idx);
              if (!text) return;
              if (!/^(https?:\/\/|\/|\.\/|\.\.\/)/i.test(text)) text = 'https://' + text;
              insertMediaUrl('image', text, '图片');
            });
          });
        }
      });
      return;
    }
    layer.prompt({ title: kind === 'image' ? '图片URL' : '视频URL', formType: 0 }, function (text, idx) {
      layer.close(idx);
      if (!text) return;
      if (!/^(https?:\/\/|\/|\.\/|\.\.\/)/i.test(text)) text = 'https://' + text;
      insertMediaUrl(kind, text, kind === 'image' ? '图片' : '视频');
    });
  }

  /* ---------------- 表情（两种模式共用） ---------------- */
  if (emojiBtn && emojiContainer) {
    emojiBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      var rect = emojiBtn.getBoundingClientRect();
      var show = emojiContainer.style.display === 'block';
      emojiContainer.style.display = show ? 'none' : 'block';
      if (!show) {
        emojiContainer.style.top = (rect.bottom + window.scrollY + 10) + 'px';
        emojiContainer.style.left = (rect.left + window.scrollX) + 'px';
      }
    });
    document.addEventListener('click', function () {
      emojiContainer.style.display = 'none';
    });
    emojiContainer.addEventListener('click', function (e) { e.stopPropagation(); });
    Array.prototype.forEach.call(emojiContainer.querySelectorAll('.emoji-item'), function (img) {
      img.addEventListener('click', function () {
        var src = img.getAttribute('src') || '';
        if (mode === 'md') mdInsert('![表情](' + src + ')');
        else insertHtml('<span class="emoji-span"><img src="' + esc(src) + '" alt="表情"></span>');
        emojiContainer.style.display = 'none';
      });
    });
  }

  /* ---------------- @提及补全 ---------------- */
  if (window.DGMention) {
    if (postContent) DGMention.attach(postContent);
    if (postMd) DGMention.attach(postMd);
  }

  /* ---------------- 发布 ---------------- */
  function currentBody() {
    if (mode === 'md') {
      var md = postMd ? postMd.value : '';
      if (!md.trim()) return '';
      return window.DGMD ? DGMD.render(md) : esc(md);
    }
    var html = postContent ? postContent.innerHTML : '';
    html = html.replace(/<div class="placeholder">[\s\S]*?<\/div>/g, '');
    return html.replace(/<br\s*\/?>/gi, '').trim() === '' ? '' : html;
  }

  if (publishBtn) {
    publishBtn.addEventListener('click', function () {
      var titles = titleInput ? String(titleInput.value || '').trim() : '';
      var contents = currentBody();
      if (!titles) { if (window.Qmsg) Qmsg.error('帖子标题不能为空'); return false; }
      if (!contents) { if (window.Qmsg) Qmsg.error('帖子内容不能为空'); return false; }

      var doPublish = function () {
        publishBtn.disabled = true;
        var body = new URLSearchParams();
        body.append('title', titles);
        body.append('content', contents);
        body.append('fromclass', classSelect ? classSelect.value : '');
        var tagInputs = tagBox ? tagBox.querySelectorAll('input[type="checkbox"]:checked') : [];
        if (tagInputs.length > 5) {
          if (window.Qmsg) Qmsg.error('最多选择 5 个标签');
          publishBtn.disabled = false;
          return false;
        }
        Array.prototype.forEach.call(tagInputs, function (input) { body.append('tag_ids[]', input.value); });
        body.append('token', window.DG_TOKEN || '');
        fetch('/user/callplus.php', {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: body.toString()
        }).then(function (r) { return r.json(); }).then(function (j) {
          if (j && j.type === 'success') {
            if (window.Qmsg) Qmsg.success(j.message || '帖子发布成功，等待审核');
            if (window.DGShell && DGShell.navigate) {
              setTimeout(function () { DGShell.navigate('/user/'); }, 600);
            } else {
              window.location.href = '/user/';
            }
          } else {
            if (window.Qmsg) Qmsg.error((j && j.message) || '帖子发布失败，请稍后重试');
            publishBtn.disabled = false;
          }
        }).catch(function () {
          if (window.Qmsg) Qmsg.error('网络异常，发布失败');
          publishBtn.disabled = false;
        });
      };

      if (window.auth_game && auth_game.auth_new) {
        auth_game.auth_new(1, 2).then(function (result) {
          if (result) doPublish();
          else if (window.Qmsg) Qmsg.error('人机验证失败，请重试');
        });
      } else {
        doPublish();
      }
    });
  }
})();
