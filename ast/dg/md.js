/* ============================================================
   散修聚落 · Markdown 渲染 / 代码高亮（J-01 / J-04）
   File: /ast/dg/md.js
   - DGMD.render(md)          Markdown → 安全 HTML（先转义再插标记）
   - DGMD.highlight(code,lang) 简易语法高亮（无外部依赖）
   - DGMD.highlightRoot(root)  为 pre>code 加语言标签与复制按钮
   - DGMD.htmlToMd(html)      简版 HTML → Markdown（编辑器模式切换用）
   ============================================================ */
(function () {
  'use strict';

  function escapeHtml(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function safeUrl(url) {
    var u = String(url || '').trim();
    if (!u) return '';
    if (/^(https?:\/\/|\/|\.\/|\.\.\/)/i.test(u)) return u;
    return '';
  }

  /* ---------------- 行内语法 ---------------- */
  function inline(md) {
    var codes = [];
    // 行内代码先占位，避免内部符号被二次替换
    var text = String(md == null ? '' : md).replace(/`([^`\n]+)`/g, function (_, code) {
      codes.push('<code class="dg-inline-code">' + escapeHtml(code) + '</code>');
      return '\u0000' + (codes.length - 1) + '\u0000';
    });
    text = escapeHtml(text);
    // 图片
    text = text.replace(/!\[([^\]]*)\]\(([^)\s]+)\)/g, function (_, alt, url) {
      var u = safeUrl(url);
      return u ? '<img src="' + escapeHtml(u) + '" alt="' + alt + '" loading="lazy">' : escapeHtml('![' + alt + '](' + url + ')');
    });
    // 链接
    text = text.replace(/\[([^\]]+)\]\(([^)\s]+)\)/g, function (_, label, url) {
      var u = safeUrl(url);
      return u
        ? '<a href="' + escapeHtml(u) + '" target="_blank" rel="noopener noreferrer">' + label + '</a>'
        : escapeHtml('[' + label + '](' + url + ')');
    });
    text = text.replace(/\*\*([^*\n]+)\*\*/g, '<strong>$1</strong>');
    text = text.replace(/(^|[^*\w])\*([^*\n]+)\*(?!\*)/g, '$1<em>$2</em>');
    text = text.replace(/~~([^~\n]+)~~/g, '<del>$1</del>');
    text = text.replace(/\u0000(\d+)\u0000/g, function (_, i) { return codes[Number(i)] || ''; });
    return text;
  }

  /* ---------------- 块级解析 ---------------- */
  function render(md) {
    var src = String(md == null ? '' : md).replace(/\r\n?/g, '\n');
    var out = [];
    var lines = src.split('\n');
    var i = 0;
    while (i < lines.length) {
      var line = lines[i];
      // 围栏代码块
      var fence = line.match(/^\s*```\s*([A-Za-z0-9_+\-#.]*)\s*$/);
      if (fence) {
        var lang = fence[1] || '';
        var buf = [];
        i++;
        while (i < lines.length && !/^\s*```\s*$/.test(lines[i])) {
          buf.push(lines[i]);
          i++;
        }
        i++; // 跳过结束围栏（或越界）
        out.push('<pre><code class="language-' + escapeHtml(lang) + '">' + escapeHtml(buf.join('\n')) + '</code></pre>');
        continue;
      }
      // 分隔线
      if (/^\s*(?:-{3,}|\*{3,}|_{3,})\s*$/.test(line)) {
        out.push('<hr>');
        i++;
        continue;
      }
      // 标题
      var h = line.match(/^\s*(#{1,6})\s+(.*)$/);
      if (h) {
        var level = Math.min(h[1].length, 3) + 2; // h3~h5，避免与页面标题层级冲突
        out.push('<h' + level + '>' + inline(h[2]) + '</h' + level + '>');
        i++;
        continue;
      }
      // 引用
      if (/^\s*>\s?/.test(line)) {
        var q = [];
        while (i < lines.length && /^\s*>\s?/.test(lines[i])) {
          q.push(lines[i].replace(/^\s*>\s?/, ''));
          i++;
        }
        out.push('<blockquote><p>' + inline(q.join('\n')).replace(/\n/g, '<br>') + '</p></blockquote>');
        continue;
      }
      // 无序列表
      if (/^\s*[-*]\s+/.test(line)) {
        var ul = [];
        while (i < lines.length && /^\s*[-*]\s+/.test(lines[i])) {
          ul.push('<li>' + inline(lines[i].replace(/^\s*[-*]\s+/, '')) + '</li>');
          i++;
        }
        out.push('<ul>' + ul.join('') + '</ul>');
        continue;
      }
      // 有序列表
      if (/^\s*\d+[.)]\s+/.test(line)) {
        var ol = [];
        while (i < lines.length && /^\s*\d+[.)]\s+/.test(lines[i])) {
          ol.push('<li>' + inline(lines[i].replace(/^\s*\d+[.)]\s+/, '')) + '</li>');
          i++;
        }
        out.push('<ol>' + ol.join('') + '</ol>');
        continue;
      }
      // 空行
      if (/^\s*$/.test(line)) {
        i++;
        continue;
      }
      // 段落（连续非空行）
      var para = [];
      while (i < lines.length && !/^\s*$/.test(lines[i]) && !/^\s*```/.test(lines[i]) &&
        !/^\s*(?:-{3,}|\*{3,}|_{3,})\s*$/.test(lines[i]) && !/^\s*#{1,6}\s+/.test(lines[i]) &&
        !/^\s*>\s?/.test(lines[i]) && !/^\s*[-*]\s+/.test(lines[i]) && !/^\s*\d+[.)]\s+/.test(lines[i])) {
        para.push(lines[i]);
        i++;
      }
      out.push('<p>' + inline(para.join('\n')).replace(/\n/g, '<br>') + '</p>');
    }
    return out.join('\n');
  }

  /* ---------------- 代码高亮 ---------------- */
  var KEYWORDS = {
    js: 'break case catch class const continue debugger default delete do else export extends finally for function if import in instanceof let new return super switch this throw try typeof var void while with yield async await of true false null undefined static get set',
    ts: 'break case catch class const continue debugger default delete do else export extends finally for function if import in instanceof let new return super switch this throw try typeof var void while with yield async await of true false null undefined static get set interface type enum implements private public protected readonly declare namespace as from',
    php: 'abstract and array as break callable case catch class clone const continue declare default do echo else elseif empty enddeclare endfor endforeach endif endswitch endwhile enum extends final finally fn for foreach function global goto if implements include include_once instanceof insteadof interface isset list match namespace new or print private protected public readonly require require_once return static switch throw trait try unset use var while xor yield true false null int float string bool object mixed void self parent',
    python: 'and as assert async await break class continue def del elif else except False finally for from global if import in is lambda None nonlocal not or pass raise return True try while with yield match case self',
    go: 'break case chan const continue default defer else fallthrough for func go goto if import interface map package range return select struct switch type var nil true false iota make new len cap append copy delete panic recover',
    java: 'abstract assert boolean break byte case catch char class const continue default do double else enum extends final finally float for goto if implements import instanceof int interface long native new package private protected public return short static strictfp super switch synchronized this throw throws transient try void volatile while var true false null record sealed yield',
    c: 'auto break case char const continue default do double else enum extern float for goto if inline int long register restrict return short signed sizeof static struct switch typedef union unsigned void volatile while NULL true false include define ifdef endif pragma',
    sql: 'select from where insert into values update set delete join left right inner outer on group by order limit offset having as create table index drop alter add primary key foreign references unique not null default and or distinct count sum avg max min union all exists between like in is asc desc',
    css: 'important media supports keyframes import from to and not only',
    bash: 'if then else elif fi for while do done case esac function return in local export read echo exit shift trap set unset source alias',
    json: 'true false null'
  };
  var ALIAS = { jsx: 'js', tsx: 'ts', mjs: 'js', cjs: 'js', javascript: 'js', typescript: 'ts', py: 'python', golang: 'go', sh: 'bash', shell: 'bash', yml: 'json', htm: 'html', 'c++': 'cpp', 'c#': 'cpp', cs: 'cpp' };

  function kwRe(lang) {
    var words = KEYWORDS[lang];
    if (!words) return null;
    return new RegExp('\\b(?:' + words.split(/\s+/).join('|') + ')\\b', 'g');
  }

  function esc(s) { return escapeHtml(s); }

  function highlight(code, lang) {
    lang = String(lang || '').toLowerCase();
    if (ALIAS[lang]) lang = ALIAS[lang];
    var src = String(code == null ? '' : code);
    var spans = [];
    if (lang === 'html' || lang === 'xml') {
      spans.push({ re: /<!--[\s\S]*?-->|<!DOCTYPE[^>]*>/g, cls: 'dg-tok-comment' });
      spans.push({ re: /<\/?[A-Za-z][^>]*>/g, cls: 'dg-tok-tag' });
      spans.push({ re: /"[^"\n]*"|'[^'\n]*'/g, cls: 'dg-tok-string' });
    } else if (lang === 'css') {
      spans.push({ re: /\/\*[\s\S]*?\*\//g, cls: 'dg-tok-comment' });
      spans.push({ re: /"[^"\n]*"|'[^'\n]*'/g, cls: 'dg-tok-string' });
      spans.push({ re: /#[0-9a-fA-F]{3,8}\b|\b-?\d+(?:\.\d+)?(?:px|em|rem|vh|vw|%|s|ms)?\b/g, cls: 'dg-tok-number' });
      spans.push({ re: kwRe('css') || /$.^/g, cls: 'dg-tok-keyword' });
      spans.push({ re: /[.#][A-Za-z_][\w-]*|@[\w-]+|::?[\w-]+(?=\s*[,{])/g, cls: 'dg-tok-func' });
    } else {
      var strRe = /"(?:[^"\\\n]|\\.)*"|'(?:[^'\\\n]|\\.)*'|`(?:[^`\\]|\\.)*`/;
      var commentRe = lang === 'python' || lang === 'bash'
        ? /#[^\n]*/
        : (lang === 'sql' ? /--[^\n]*|\/\*[\s\S]*?\*\// : /\/\/[^\n]*|\/\*[\s\S]*?\*\/|#[^\n]*/);
      spans.push({ re: commentRe, cls: 'dg-tok-comment' });
      spans.push({ re: strRe, cls: 'dg-tok-string' });
      if (lang === 'php') spans.push({ re: /<\?php|\?>/g, cls: 'dg-tok-tag' });
      spans.push({ re: /\b\d+(?:\.\d+)?\b/g, cls: 'dg-tok-number' });
      spans.push({ re: kwRe(lang) || /$.^/g, cls: 'dg-tok-keyword' });
      spans.push({ re: /[A-Za-z_$][\w$]*(?=\s*\()/g, cls: 'dg-tok-func' });
    }
    // 单遍扫描：取最靠前的匹配段，段间文本原样 escape
    var pos = 0, html = '';
    var len = src.length;
    var guard = 0;
    while (pos < len && guard++ < 20000) {
      var best = null;
      for (var s = 0; s < spans.length; s++) {
        spans[s].re.lastIndex = pos;
        var m = spans[s].re.exec(src);
        if (m && m.index >= pos && (!best || m.index < best.index)) {
          best = { index: m.index, text: m[0], cls: spans[s].cls };
        }
      }
      if (!best) break;
      if (best.index > pos) html += esc(src.slice(pos, best.index));
      html += '<span class="' + best.cls + '">' + esc(best.text) + '</span>';
      pos = best.index + best.text.length;
    }
    if (pos < len) html += esc(src.slice(pos));
    return html;
  }

  /* ---------------- pre>code 增强：语言标签 + 复制 ---------------- */
  function highlightRoot(root) {
    if (!root) return;
    var blocks = root.querySelectorAll('pre');
    Array.prototype.forEach.call(blocks, function (pre) {
      if (pre.closest && pre.closest('.dg-code-block')) return;
      var codeEl = pre.querySelector('code');
      var lang = '';
      if (codeEl) {
        var cm = (codeEl.className || '').match(/language-([A-Za-z0-9_+\-#]+)/);
        if (cm) lang = cm[1];
      }
      var wrap = document.createElement('div');
      wrap.className = 'dg-code-block';
      var head = document.createElement('div');
      head.className = 'dg-code-block__head';
      var name = document.createElement('span');
      name.className = 'dg-code-block__lang';
      name.textContent = lang || 'code';
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'dg-code-block__copy';
      btn.setAttribute('aria-label', '复制代码');
      btn.textContent = '复制';
      btn.addEventListener('click', function () {
        var text = codeEl ? codeEl.textContent : pre.textContent;
        var done = function () {
          btn.textContent = '已复制';
          setTimeout(function () { btn.textContent = '复制'; }, 1400);
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(text).then(done, done);
        } else {
          var ta = document.createElement('textarea');
          ta.value = text;
          document.body.appendChild(ta);
          ta.select();
          try { document.execCommand('copy'); } catch (e) {}
          document.body.removeChild(ta);
          done();
        }
      });
      head.appendChild(name);
      head.appendChild(btn);
      pre.parentNode.insertBefore(wrap, pre);
      wrap.appendChild(head);
      wrap.appendChild(pre);
      if (codeEl && lang) {
        codeEl.innerHTML = highlight(codeEl.textContent, lang);
      }
    });
  }

  /* ---------------- HTML → Markdown（简版） ---------------- */
  function htmlToMd(html) {
    var doc;
    try { doc = new DOMParser().parseFromString('<div id="dgmd-root">' + String(html || '') + '</div>', 'text/html'); }
    catch (e) { return String(html || ''); }
    var root = doc.getElementById('dgmd-root');
    if (!root) return String(html || '');

    function blockChildren(el) {
      var out = [];
      Array.prototype.forEach.call(el.childNodes, function (n) {
        out.push(inlineNode(n, false));
      });
      return out.join('');
    }

    function inlineNode(node, inPre) {
      if (node.nodeType === 3) {
        return inPre ? node.nodeValue : node.nodeValue.replace(/\s+/g, ' ');
      }
      if (node.nodeType !== 1) return '';
      var tag = node.tagName.toLowerCase();
      var inner = function () {
        var s = '';
        Array.prototype.forEach.call(node.childNodes, function (c) { s += inlineNode(c, inPre); });
        return s;
      };
      switch (tag) {
        case 'br': return inPre ? '\n' : '\n';
        case 'strong': case 'b': return '**' + inner() + '**';
        case 'em': case 'i': return '*' + inner() + '*';
        case 'del': case 's': case 'strike': return '~~' + inner() + '~~';
        case 'code': return '`' + node.textContent + '`';
        case 'a': {
          var href = node.getAttribute('href') || '';
          var label = inner() || href;
          return href ? '[' + label + '](' + href + ')' : label;
        }
        case 'img': {
          var src = node.getAttribute('src') || '';
          var alt = node.getAttribute('alt') || '图片';
          return src ? '![' + alt + '](' + src + ')' : '';
        }
        case 'blockquote': {
          var q = inner().trim().split('\n').map(function (l) { return '> ' + l; }).join('\n');
          return '\n\n' + q + '\n\n';
        }
        case 'pre': {
          var codeEl = node.querySelector('code');
          var lang = '';
          if (codeEl) {
            var cm = (codeEl.className || '').match(/language-([A-Za-z0-9_+\-#]+)/);
            if (cm) lang = cm[1];
          }
          var code = (codeEl || node).textContent.replace(/\n$/, '');
          return '\n\n```' + lang + '\n' + code + '\n```\n\n';
        }
        case 'h1': return '\n\n# ' + inner().trim() + '\n\n';
        case 'h2': return '\n\n## ' + inner().trim() + '\n\n';
        case 'h3': return '\n\n### ' + inner().trim() + '\n\n';
        case 'h4': case 'h5': case 'h6': return '\n\n#### ' + inner().trim() + '\n\n';
        case 'ul': {
          var items = [];
          Array.prototype.forEach.call(node.children, function (li) {
            if (li.tagName && li.tagName.toLowerCase() === 'li') items.push('- ' + (li.textContent || '').trim());
          });
          return '\n\n' + items.join('\n') + '\n\n';
        }
        case 'ol': {
          var idx = 1;
          var items2 = [];
          Array.prototype.forEach.call(node.children, function (li) {
            if (li.tagName && li.tagName.toLowerCase() === 'li') items2.push((idx++) + '. ' + (li.textContent || '').trim());
          });
          return '\n\n' + items2.join('\n') + '\n\n';
        }
        case 'hr': return '\n\n---\n\n';
        case 'script': case 'style': return '';
        case 'p': case 'div': case 'section': case 'article': {
          var t = blockChildren(node);
          return '\n\n' + t.trim() + '\n\n';
        }
        default: return inner();
      }
    }

    var md = inlineNode(root, false);
    return md.replace(/\n{3,}/g, '\n\n').trim();
  }

  window.DGMD = {
    escapeHtml: escapeHtml,
    render: render,
    highlight: highlight,
    highlightRoot: highlightRoot,
    htmlToMd: htmlToMd
  };
})();
