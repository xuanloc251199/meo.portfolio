/* ==========================================================================
   SEO Article Formatter — page logic (vanilla JS, no dependencies).

   Everything happens client-side: the pasted article is sanitised into clean
   semantic HTML, analysed against a set of on-page SEO rules, and exported as
   HTML / Markdown / meta tags / JSON-LD. Nothing is sent to the server; the
   draft is kept in localStorage only.
   ========================================================================== */
(function () {
  'use strict';

  var $ = function (id) { return document.getElementById(id); };
  var STORAGE_KEY = 'seo.formatter.draft';

  /* ------------------------------------------------------------------ theme */

  var themeBtn = $('seo-theme');

  function currentTheme() {
    return document.documentElement.getAttribute('color-scheme') ||
      (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
  }

  function paintThemeIcon(theme) {
    themeBtn.innerHTML = theme === 'light'
      ? '<i class="ph-bold ph-moon-stars"></i>'
      : '<i class="ph-bold ph-sun"></i>';
  }

  paintThemeIcon(currentTheme());
  themeBtn.addEventListener('click', function () {
    var theme = currentTheme() === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('color-scheme', theme);
    localStorage.setItem('template.theme', theme);
    paintThemeIcon(theme);
  });

  /* ------------------------------------------------------------ text helpers */

  // Vietnamese-aware: đ/Đ have no combining form, the rest decompose via NFD.
  function stripDiacritics(s) {
    return String(s || '')
      .replace(/đ/g, 'd').replace(/Đ/g, 'D')
      .normalize('NFD').replace(/[\u0300-\u036f]/g, '');
  }

  function slugify(s) {
    return stripDiacritics(s)
      .toLowerCase()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/-{2,}/g, '-')
      .replace(/^-+|-+$/g, '');
  }

  // Comparison key: diacritic- and case-insensitive, whitespace collapsed.
  function key(s) {
    return stripDiacritics(s).toLowerCase().replace(/\s+/g, ' ').trim();
  }

  var WORD_RE = /[0-9A-Za-zÀ-ỹ]+/g;

  function wordList(text) { return String(text || '').match(WORD_RE) || []; }

  function sentenceList(text) {
    return String(text || '')
      .replace(/([.!?…])\s+/g, '$1\u0001')
      .split(/[\u0001\n]+/)
      .map(function (s) { return s.trim(); })
      .filter(function (s) { return wordList(s).length > 0; });
  }

  function escapeHtml(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;');
  }

  function escapeAttr(s) {
    return escapeHtml(s).replace(/"/g, '&quot;');
  }

  // Count non-overlapping occurrences of a phrase, diacritic-insensitive.
  function countPhrase(haystackKey, phrase) {
    var needle = key(phrase);
    if (!needle) return 0;
    var n = 0, i = haystackKey.indexOf(needle);
    while (i !== -1) { n++; i = haystackKey.indexOf(needle, i + needle.length); }
    return n;
  }

  /* -------------------------------------------------------------- sanitising */

  var BLOCK = {
    p: 1, h1: 1, h2: 1, h3: 1, h4: 1, h5: 1, h6: 1, ul: 1, ol: 1, li: 1,
    blockquote: 1, figure: 1, figcaption: 1, table: 1, thead: 1, tbody: 1,
    tr: 1, th: 1, td: 1, pre: 1, hr: 1, nav: 1
  };

  var ALLOWED = {
    h1: 1, h2: 1, h3: 1, h4: 1, h5: 1, h6: 1, p: 1, br: 1, hr: 1,
    ul: 1, ol: 1, li: 1, strong: 1, em: 1, u: 1, s: 1, a: 1,
    blockquote: 1, img: 1, figure: 1, figcaption: 1, nav: 1,
    table: 1, thead: 1, tbody: 1, tr: 1, th: 1, td: 1,
    code: 1, pre: 1, sup: 1, sub: 1
  };

  var ATTRS = {
    a: ['href', 'title', 'target', 'rel'],
    img: ['src', 'alt', 'title', 'width', 'height', 'loading'],
    td: ['colspan', 'rowspan'],
    th: ['colspan', 'rowspan', 'scope'],
    h1: ['id'], h2: ['id'], h3: ['id'], h4: ['id'], h5: ['id'], h6: ['id'],
    nav: ['class'], ol: ['start']
  };

  var RENAME = { b: 'strong', i: 'em', strike: 's', del: 's', ins: 'u', dt: 'p', dd: 'p' };

  // Structural wrappers: unwrapped when they hold blocks, turned into <p> otherwise.
  var CONTAINER = {
    div: 1, section: 1, article: 1, main: 1, header: 1, footer: 1, aside: 1,
    dl: 1, address: 1, details: 1, summary: 1
  };

  var DROP = {
    script: 1, style: 1, meta: 1, link: 1, iframe: 1, object: 1, embed: 1,
    noscript: 1, form: 1, input: 1, button: 1, select: 1, textarea: 1,
    svg: 1, video: 1, audio: 1, canvas: 1, base: 1, title: 1
  };

  function hasBlockChild(el) {
    for (var i = 0; i < el.children.length; i++) {
      var t = el.children[i].tagName.toLowerCase();
      if (BLOCK[t] || CONTAINER[t]) return true;
    }
    return false;
  }

  function unwrap(el) {
    var parent = el.parentNode;
    if (!parent) return;
    while (el.firstChild) parent.insertBefore(el.firstChild, el);
    parent.removeChild(el);
  }

  function renameEl(el, tag) {
    var next = el.ownerDocument.createElement(tag);
    while (el.firstChild) next.appendChild(el.firstChild);
    el.parentNode.replaceChild(next, el);
    return next;
  }

  function stripAttrs(el) {
    var tag = el.tagName.toLowerCase();
    var keep = ATTRS[tag] || [];
    for (var i = el.attributes.length - 1; i >= 0; i--) {
      var name = el.attributes[i].name.toLowerCase();
      if (keep.indexOf(name) === -1) el.removeAttribute(name);
    }
    // Never let a sanitised document carry javascript: URLs.
    ['href', 'src'].forEach(function (a) {
      var v = (el.getAttribute(a) || '').trim();
      if (v && /^(javascript|data:text\/html|vbscript)/i.test(v)) el.removeAttribute(a);
    });
  }

  function cleanChildren(parent) {
    var kids = Array.prototype.slice.call(parent.childNodes);
    kids.forEach(function (node) {
      if (node.nodeType === 8) { node.parentNode.removeChild(node); return; }
      if (node.nodeType === 3) return;
      if (node.nodeType !== 1) { node.parentNode.removeChild(node); return; }

      var tag = node.tagName.toLowerCase();
      if (DROP[tag]) { node.parentNode.removeChild(node); return; }

      cleanChildren(node);

      if (RENAME[tag]) { node = renameEl(node, RENAME[tag]); tag = RENAME[tag]; }

      if (CONTAINER[tag]) {
        if (hasBlockChild(node) || !node.textContent.trim()) unwrap(node);
        else renameEl(node, 'p');
        return;
      }

      if (!ALLOWED[tag]) { unwrap(node); return; }
      if (tag === 'a' && !node.getAttribute('href')) { unwrap(node); return; }
      if (tag === 'img' && !node.getAttribute('src')) { node.parentNode.removeChild(node); return; }

      stripAttrs(node);
    });
  }

  function sanitizeHtml(html) {
    var doc = new DOMParser().parseFromString('<body><div id="r">' + html + '</div></body>', 'text/html');
    var root = doc.getElementById('r');
    cleanChildren(root);
    return root.innerHTML;
  }

  /* ------------------------------------------------------- markdown → html */

  function inlineMd(s) {
    var codes = [];
    // Pull code spans out first so their contents are left untouched.
    s = s.replace(/`([^`]+)`/g, function (_, c) {
      codes.push(c);
      return '\u0000' + (codes.length - 1) + '\u0000';
    });
    s = escapeHtml(s);
    s = s.replace(/!\[([^\]]*)\]\(([^)\s]+)(?:\s+"([^"]*)")?\)/g, function (_, alt, src, title) {
      return '<img src="' + escapeAttr(src) + '" alt="' + escapeAttr(alt) + '"' +
        (title ? ' title="' + escapeAttr(title) + '"' : '') + '>';
    });
    s = s.replace(/\[([^\]]+)\]\(([^)\s]+)(?:\s+"([^"]*)")?\)/g, function (_, text, href, title) {
      return '<a href="' + escapeAttr(href) + '"' +
        (title ? ' title="' + escapeAttr(title) + '"' : '') + '>' + text + '</a>';
    });
    s = s.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
    s = s.replace(/__([^_]+)__/g, '<strong>$1</strong>');
    s = s.replace(/(^|[^*\w])\*([^*\n]+)\*/g, '$1<em>$2</em>');
    s = s.replace(/(^|[^_\w])_([^_\n]+)_/g, '$1<em>$2</em>');
    s = s.replace(/~~([^~]+)~~/g, '<s>$1</s>');
    return s.replace(/\u0000(\d+)\u0000/g, function (_, i) {
      return '<code>' + escapeHtml(codes[+i]) + '</code>';
    });
  }

  function markdownToHtml(md) {
    var lines = String(md || '').replace(/\r\n?/g, '\n').split('\n');
    var out = [];
    var para = [];
    var list = null;      // {tag, items:[]}
    var quote = [];
    var fence = null;     // array of raw code lines

    function flushPara() {
      if (!para.length) return;
      out.push('<p>' + inlineMd(para.join(' ').trim()) + '</p>');
      para = [];
    }
    function flushList() {
      if (!list) return;
      out.push('<' + list.tag + '>' + list.items.map(function (t) {
        return '<li>' + inlineMd(t) + '</li>';
      }).join('') + '</' + list.tag + '>');
      list = null;
    }
    function flushQuote() {
      if (!quote.length) return;
      out.push('<blockquote><p>' + inlineMd(quote.join(' ').trim()) + '</p></blockquote>');
      quote = [];
    }
    function flushAll() { flushPara(); flushList(); flushQuote(); }

    lines.forEach(function (raw) {
      var line = raw.replace(/\u00a0/g, ' ');

      if (fence !== null) {
        if (/^\s*```/.test(line)) {
          out.push('<pre><code>' + escapeHtml(fence.join('\n')) + '</code></pre>');
          fence = null;
        } else fence.push(line);
        return;
      }
      if (/^\s*```/.test(line)) { flushAll(); fence = []; return; }

      var trimmed = line.trim();

      if (!trimmed) { flushAll(); return; }

      var h = /^(#{1,6})\s+(.*)$/.exec(trimmed);
      if (h) {
        flushAll();
        var lvl = h[1].length;
        out.push('<h' + lvl + '>' + inlineMd(h[2].trim()) + '</h' + lvl + '>');
        return;
      }

      if (/^([-*_])\1{2,}$/.test(trimmed.replace(/\s+/g, ''))) { flushAll(); out.push('<hr>'); return; }

      var q = /^>\s?(.*)$/.exec(trimmed);
      if (q) { flushPara(); flushList(); quote.push(q[1]); return; }

      var ul = /^[-*•·●▪+]\s+(.*)$/.exec(trimmed);
      if (ul) {
        flushPara(); flushQuote();
        if (!list || list.tag !== 'ul') { flushList(); list = { tag: 'ul', items: [] }; }
        list.items.push(ul[1]);
        return;
      }

      var ol = /^\d+[.)]\s+(.*)$/.exec(trimmed);
      if (ol) {
        flushPara(); flushQuote();
        if (!list || list.tag !== 'ol') { flushList(); list = { tag: 'ol', items: [] }; }
        list.items.push(ol[1]);
        return;
      }

      flushList(); flushQuote();
      para.push(trimmed);
    });

    if (fence !== null) out.push('<pre><code>' + escapeHtml(fence.join('\n')) + '</code></pre>');
    flushAll();
    return out.join('\n');
  }

  /* --------------------------------------------------------- serialisation */

  function blockText(node) {
    var res = '';
    for (var i = 0; i < node.childNodes.length; i++) {
      var c = node.childNodes[i];
      if (c.nodeType === 3) { res += c.nodeValue; continue; }
      if (c.nodeType !== 1) continue;
      var tag = c.tagName.toLowerCase();
      if (tag === 'br') { res += '\n'; continue; }
      if (tag === 'img') continue;
      var inner = blockText(c);
      res += BLOCK[tag] ? '\n' + inner + '\n' : inner;
    }
    return res;
  }

  function plainText(root) {
    return blockText(root)
      .replace(/\u00a0/g, ' ')
      .replace(/[ \t]+/g, ' ')
      .replace(/ *\n */g, '\n')
      .replace(/\n{3,}/g, '\n\n')
      .trim();
  }

  var VOID_TAGS = { br: 1, hr: 1, img: 1 };

  function attrString(el) {
    var s = '';
    for (var i = 0; i < el.attributes.length; i++) {
      s += ' ' + el.attributes[i].name + '="' + escapeAttr(el.attributes[i].value) + '"';
    }
    return s;
  }

  // Pretty-print: one block per line, nested blocks indented.
  function serialize(node, depth, out) {
    var pad = new Array(depth + 1).join('  ');
    Array.prototype.forEach.call(node.childNodes, function (c) {
      if (c.nodeType === 3) {
        var t = c.nodeValue.replace(/\s+/g, ' ').trim();
        if (t) out.push(pad + t);
        return;
      }
      if (c.nodeType !== 1) return;
      var tag = c.tagName.toLowerCase();
      if (VOID_TAGS[tag]) { out.push(pad + '<' + tag + attrString(c) + '>'); return; }
      if (tag === 'pre') { out.push(pad + c.outerHTML); return; }

      if (hasBlockChild(c)) {
        out.push(pad + '<' + tag + attrString(c) + '>');
        serialize(c, depth + 1, out);
        out.push(pad + '</' + tag + '>');
      } else {
        var inner = c.innerHTML.replace(/\s+/g, ' ').trim();
        out.push(pad + '<' + tag + attrString(c) + '>' + inner + '</' + tag + '>');
      }
    });
    return out;
  }

  function prettyHtml(html) {
    var doc = new DOMParser().parseFromString('<body><div id="r">' + html + '</div></body>', 'text/html');
    return serialize(doc.getElementById('r'), 0, []).join('\n');
  }

  /* --------------------------------------------------------- html → markdown */

  function mdInline(node) {
    var res = '';
    Array.prototype.forEach.call(node.childNodes, function (c) {
      if (c.nodeType === 3) { res += c.nodeValue.replace(/\s+/g, ' '); return; }
      if (c.nodeType !== 1) return;
      var tag = c.tagName.toLowerCase();
      var inner = mdInline(c);
      switch (tag) {
        case 'strong': res += '**' + inner.trim() + '**'; break;
        case 'em': res += '*' + inner.trim() + '*'; break;
        case 's': res += '~~' + inner.trim() + '~~'; break;
        case 'code': res += '`' + inner.trim() + '`'; break;
        case 'br': res += '  \n'; break;
        case 'a': res += '[' + inner.trim() + '](' + (c.getAttribute('href') || '') + ')'; break;
        case 'img': res += '![' + (c.getAttribute('alt') || '') + '](' + (c.getAttribute('src') || '') + ')'; break;
        default: res += inner;
      }
    });
    return res;
  }

  function mdList(el, depth) {
    var ordered = el.tagName.toLowerCase() === 'ol';
    var pad = new Array(depth + 1).join('  ');
    var lines = [];
    var n = 0;
    Array.prototype.forEach.call(el.children, function (li) {
      if (li.tagName.toLowerCase() !== 'li') return;
      n++;
      var nested = [];
      Array.prototype.forEach.call(li.children, function (child) {
        var t = child.tagName.toLowerCase();
        if (t === 'ul' || t === 'ol') nested.push(child);
      });
      nested.forEach(function (x) { x.remove(); });
      lines.push(pad + (ordered ? n + '. ' : '- ') + mdInline(li).trim());
      nested.forEach(function (x) { lines.push(mdList(x, depth + 1)); });
    });
    return lines.join('\n');
  }

  function htmlToMarkdown(html) {
    var doc = new DOMParser().parseFromString('<body><div id="r">' + html + '</div></body>', 'text/html');
    var root = doc.getElementById('r');
    var out = [];

    Array.prototype.forEach.call(root.children, function (el) {
      var tag = el.tagName.toLowerCase();
      var m = /^h([1-6])$/.exec(tag);
      if (m) { out.push(new Array(+m[1] + 1).join('#') + ' ' + mdInline(el).trim()); return; }
      if (tag === 'p') { out.push(mdInline(el).trim()); return; }
      if (tag === 'ul' || tag === 'ol') { out.push(mdList(el, 0)); return; }
      if (tag === 'blockquote') {
        out.push(plainText(el).split('\n').map(function (l) { return '> ' + l; }).join('\n'));
        return;
      }
      if (tag === 'hr') { out.push('---'); return; }
      if (tag === 'pre') { out.push('```\n' + el.textContent.replace(/\n+$/, '') + '\n```'); return; }
      if (tag === 'figure') { out.push(mdInline(el).trim()); return; }
      if (tag === 'table') {
        var rows = el.querySelectorAll('tr');
        if (!rows.length) return;
        var table = [];
        Array.prototype.forEach.call(rows, function (tr, idx) {
          var cells = Array.prototype.map.call(tr.children, function (td) {
            return mdInline(td).trim().replace(/\|/g, '\\|');
          });
          table.push('| ' + cells.join(' | ') + ' |');
          if (idx === 0) table.push('| ' + cells.map(function () { return '---'; }).join(' | ') + ' |');
        });
        out.push(table.join('\n'));
        return;
      }
      var fallback = mdInline(el).trim();
      if (fallback) out.push(fallback);
    });

    return out.filter(Boolean).join('\n\n');
  }

  /* ------------------------------------------------------------ normalising */

  var GENERIC_ANCHORS = [
    'tai day', 'o day', 'day', 'click here', 'here', 'xem them', 'doc them',
    'link', 'chi tiet', 'nhan vao day', 'read more', 'this'
  ];

  var STOPWORDS = ('va la cua co cho den tu voi khong nhung mot cac nhu duoc trong khi thi ma se da ' +
    'nay do o ra len xuong ve theo hay hoac boi vi nen neu con rat qua cung tren duoi sau truoc ' +
    'bang ta toi ban ho no chung minh nguoi viec dieu cai su nhieu it hon nua ' +
    'the nao sao gi ai dau lai vao khac tuy moi').split(/\s+/);

  var STOP = {};
  STOPWORDS.forEach(function (w) { STOP[w] = 1; });

  function tidySpaces(s) {
    return s
      .replace(/\u00a0/g, ' ')
      .replace(/[ \t]{2,}/g, ' ')
      .replace(/\s+([,;:!?%\)\]])/g, '$1')
      .replace(/([\(\[])\s+/g, '$1')
      .replace(/([,;:!?])(?=[0-9A-Za-zÀ-ỹ])/g, '$1 ')
      .replace(/\.(?=[A-ZÀ-ỹ])/g, function (m, off, str) {
        // "xong.Tiep" -> "xong. Tiep", but leave "1.000" and "a.b.c" domains alone.
        var prev = str.charAt(off - 1);
        return /[0-9]/.test(prev) ? m : '. ';
      })
      .replace(/\s{2,}/g, ' ')
      .trim();
  }

  function textNodesOf(root) {
    var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null);
    var nodes = [], n;
    while ((n = walker.nextNode())) nodes.push(n);
    return nodes;
  }

  function headingId(text, used) {
    var base = slugify(text).slice(0, 60) || 'muc';
    var id = base, i = 2;
    while (used[id]) { id = base + '-' + i; i++; }
    used[id] = 1;
    return id;
  }

  var LIST_MARKER = /^[\s\u00a0]*(?:[•·●▪◦\-*–—]|\d+[.)])[\s\u00a0]*/;

  // Word keeps the bullet as plain text ("·&nbsp;&nbsp;Item"), so the marker has to be
  // removed from the DOM text node rather than from the serialised HTML.
  function stripLeadingMarker(li) {
    li.normalize();
    var nodes = textNodesOf(li);
    for (var i = 0; i < nodes.length; i++) {
      if (!nodes[i].nodeValue.trim()) { nodes[i].nodeValue = ''; continue; }
      nodes[i].nodeValue = nodes[i].nodeValue.replace(LIST_MARKER, '');
      return;
    }
  }

  // Turn "• item" / "- item" / "1. item" paragraphs into real list markup.
  function paragraphsToLists(root) {
    var kids = Array.prototype.slice.call(root.children);
    var buffer = [], bufferTag = null;

    function flush() {
      if (!buffer.length) return;
      var list = root.ownerDocument.createElement(bufferTag);
      buffer.forEach(function (el) {
        var li = root.ownerDocument.createElement('li');
        while (el.firstChild) li.appendChild(el.firstChild);
        stripLeadingMarker(li);
        list.appendChild(li);
      });
      root.insertBefore(list, buffer[0]);
      buffer.forEach(function (el) { el.remove(); });
      buffer = []; bufferTag = null;
    }

    kids.forEach(function (el) {
      if (el.tagName.toLowerCase() !== 'p') { flush(); return; }
      var text = el.textContent.replace(/\u00a0/g, ' ').trim();
      var tag = /^[•·●▪◦\-*–—]\s+/.test(text)
        ? 'ul'
        : (/^\d+[.)]\s+/.test(text) ? 'ol' : null);
      if (!tag) { flush(); return; }
      if (bufferTag && bufferTag !== tag) flush();
      bufferTag = tag;
      buffer.push(el);
    });
    flush();
  }

  function normalizeEditor(opts) {
    var html = sanitizeHtml(editor.innerHTML);
    var doc = new DOMParser().parseFromString('<body><div id="r">' + html + '</div></body>', 'text/html');
    var root = doc.getElementById('r');

    if (opts.md) {
      // A paragraph that still carries Markdown syntax is re-parsed as Markdown.
      Array.prototype.slice.call(root.children).forEach(function (el) {
        if (el.tagName.toLowerCase() !== 'p') return;
        var t = el.textContent.trim();
        if (!/^#{1,6}\s|\*\*[^*]+\*\*|^>\s|`[^`]+`|\[[^\]]+\]\([^)]+\)/.test(t)) return;
        var frag = doc.createElement('div');
        frag.innerHTML = markdownToHtml(t);
        while (frag.firstChild) root.insertBefore(frag.firstChild, el);
        el.remove();
      });
    }

    if (opts.lists) paragraphsToLists(root);

    if (opts.spaces) {
      textNodesOf(root).forEach(function (n) {
        var parentTag = n.parentNode.tagName ? n.parentNode.tagName.toLowerCase() : '';
        if (parentTag === 'pre' || parentTag === 'code') return;
        var cleaned = tidySpaces(n.nodeValue);
        // Preserve a single separating space between inline siblings.
        if (/^\s/.test(n.nodeValue) && cleaned) cleaned = ' ' + cleaned;
        if (/\s$/.test(n.nodeValue) && cleaned) cleaned += ' ';
        n.nodeValue = cleaned;
      });
    }

    if (opts.empty) {
      Array.prototype.slice.call(root.querySelectorAll('p, li, h1, h2, h3, h4, h5, h6, blockquote'))
        .forEach(function (el) {
          if (el.querySelector('img')) return;
          if (!el.textContent.replace(/\u00a0/g, ' ').trim()) el.remove();
        });
    }

    if (opts.rel) {
      var host = domainHost();
      Array.prototype.forEach.call(root.querySelectorAll('a[href]'), function (a) {
        if (!isExternal(a.getAttribute('href'), host)) return;
        a.setAttribute('target', '_blank');
        a.setAttribute('rel', 'noopener noreferrer');
      });
    }

    if (opts.ids) {
      var used = {};
      Array.prototype.forEach.call(root.querySelectorAll('h2, h3, h4'), function (h) {
        h.setAttribute('id', headingId(h.textContent, used));
      });
    }

    editor.innerHTML = root.innerHTML;
  }

  function readOpts() {
    return {
      spaces: $('opt-spaces').checked,
      empty: $('opt-empty').checked,
      lists: $('opt-lists').checked,
      md: $('opt-md').checked,
      rel: $('opt-rel').checked,
      ids: $('opt-ids').checked
    };
  }

  /* ------------------------------------------------------------------- urls */

  function domainHost() {
    var v = $('seo-domain').value.trim();
    if (!v) return '';
    try { return new URL(/^https?:\/\//i.test(v) ? v : 'https://' + v).host; }
    catch (e) { return ''; }
  }

  function domainBase() {
    var v = $('seo-domain').value.trim().replace(/\/+$/, '');
    if (!v) return '';
    return /^https?:\/\//i.test(v) ? v : 'https://' + v;
  }

  function canonicalUrl() {
    var base = domainBase();
    var slug = $('seo-slug').value.trim().replace(/^\/+|\/+$/g, '');
    if (!base) return slug ? '/' + slug : '';
    return slug ? base + '/' + slug : base;
  }

  function isExternal(href, host) {
    if (!href) return false;
    if (/^(#|\/|\.|mailto:|tel:)/i.test(href)) return false;
    if (!/^https?:\/\//i.test(href)) return false;
    try { return new URL(href).host !== host; } catch (e) { return false; }
  }

  /* -------------------------------------------------------- pixel measuring */

  var measureCtx = document.createElement('canvas').getContext('2d');

  function textPx(text, font) {
    measureCtx.font = font;
    return Math.round(measureCtx.measureText(text || '').width);
  }

  function truncatePx(text, font, maxPx) {
    if (textPx(text, font) <= maxPx) return text;
    var s = text;
    while (s.length > 1 && textPx(s + '…', font) > maxPx) s = s.slice(0, -1);
    return s.replace(/[\s,.;:\-]+$/, '') + '…';
  }

  /* --------------------------------------------------------------- analysis */

  function analyze() {
    var kw = $('seo-keyword').value.trim();
    var kwKey = key(kw);
    var title = $('seo-title').value.trim();
    var desc = $('seo-desc').value.trim();
    var slug = $('seo-slug').value.trim();
    var host = domainHost();

    var text = plainText(editor);
    var textKey = key(text);
    var words = wordList(text);
    var sentences = sentenceList(text);
    var headings = Array.prototype.slice.call(editor.querySelectorAll('h1,h2,h3,h4,h5,h6'));
    var paragraphs = Array.prototype.slice.call(editor.querySelectorAll('p'))
      .filter(function (p) { return p.textContent.trim(); });
    var images = Array.prototype.slice.call(editor.querySelectorAll('img'));
    var links = Array.prototype.slice.call(editor.querySelectorAll('a[href]'));
    var lists = editor.querySelectorAll('ul, ol, table');

    var internal = links.filter(function (a) { return !isExternal(a.getAttribute('href'), host); });
    var external = links.filter(function (a) { return isExternal(a.getAttribute('href'), host); });

    var kwWords = wordList(kw).length || 1;
    var kwCount = kwKey ? countPhrase(textKey, kw) : 0;
    var density = words.length ? (kwCount * kwWords / words.length) * 100 : 0;
    var first100 = key(words.slice(0, 100).join(' '));
    var avgSentence = sentences.length ? words.length / sentences.length : 0;
    var readMinutes = Math.max(1, Math.round(words.length / 200));

    var checks = [];
    function add(group, status, label, detail, weight) {
      checks.push({ group: group, status: status, label: label, detail: detail || '', weight: weight || 1 });
    }

    /* --- Tiêu đề & mô tả --- */
    var G1 = 'Tiêu đề & mô tả';
    var titlePx = textPx(title, '400 20px Arial');
    if (!title) add(G1, 'bad', 'Chưa có tiêu đề SEO', 'Bắt buộc — đây là dòng Google hiển thị đầu tiên.', 3);
    else if (title.length >= 50 && title.length <= 60 && titlePx <= 580)
      add(G1, 'good', 'Độ dài tiêu đề hợp lý', title.length + ' ký tự · ' + titlePx + 'px', 3);
    else if (title.length < 50)
      add(G1, 'warn', 'Tiêu đề hơi ngắn', title.length + ' ký tự — nên 50–60 để tận dụng hết chỗ hiển thị.', 3);
    else
      add(G1, titlePx > 600 ? 'bad' : 'warn', 'Tiêu đề quá dài',
        title.length + ' ký tự · ' + titlePx + 'px — Google cắt sau khoảng 580px.', 3);

    if (!kw) add(G1, 'info', 'Chưa nhập từ khóa chính', 'Nhập từ khóa để bật các kiểm tra liên quan.', 0);
    else if (!title) add(G1, 'bad', 'Tiêu đề không chứa từ khóa', 'Thêm “' + kw + '” vào tiêu đề.', 3);
    else if (key(title).indexOf(kwKey) === 0)
      add(G1, 'good', 'Từ khóa nằm ngay đầu tiêu đề', 'Vị trí tốt nhất cho từ khóa chính.', 3);
    else if (key(title).indexOf(kwKey) !== -1)
      add(G1, 'good', 'Tiêu đề chứa từ khóa chính', 'Cân nhắc đưa từ khóa lên đầu tiêu đề.', 3);
    else
      add(G1, 'bad', 'Tiêu đề không chứa từ khóa', 'Thêm “' + kw + '” vào tiêu đề.', 3);

    if (!desc) add(G1, 'bad', 'Chưa có mô tả meta', 'Google sẽ tự trích đoạn — bạn mất quyền kiểm soát.', 3);
    else if (desc.length >= 120 && desc.length <= 160)
      add(G1, 'good', 'Độ dài mô tả hợp lý', desc.length + ' ký tự', 3);
    else if (desc.length < 120)
      add(G1, 'warn', 'Mô tả hơi ngắn', desc.length + ' ký tự — nên 120–160.', 3);
    else
      add(G1, 'warn', 'Mô tả quá dài', desc.length + ' ký tự — phần sau 160 thường bị cắt.', 3);

    if (kw && desc) {
      if (key(desc).indexOf(kwKey) !== -1)
        add(G1, 'good', 'Mô tả chứa từ khóa chính', '', 2);
      else
        add(G1, 'bad', 'Mô tả không chứa từ khóa', 'Google in đậm từ khóa khớp truy vấn trong mô tả.', 2);
    }

    var slugWords = slug ? slug.split('-').filter(Boolean).length : 0;
    if (!slug) add(G1, 'bad', 'Chưa có slug', 'Bấm “Tạo” để sinh slug không dấu từ tiêu đề.', 2);
    else if (!/^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(slug))
      add(G1, 'bad', 'Slug chưa chuẩn', 'Chỉ nên dùng chữ thường không dấu, số và dấu gạch ngang.', 2);
    else if (slugWords > 6)
      add(G1, 'warn', 'Slug hơi dài', slugWords + ' từ — nên rút còn 3–6 từ.', 2);
    else if (kw && slug.indexOf(slugify(kw)) === -1)
      add(G1, 'warn', 'Slug không chứa từ khóa', 'Nên có “' + slugify(kw) + '” trong đường dẫn.', 2);
    else add(G1, 'good', 'Slug chuẩn', slug, 2);

    /* --- Từ khóa --- */
    var G2 = 'Từ khóa';
    if (kw) {
      if (first100.indexOf(kwKey) !== -1)
        add(G2, 'good', 'Từ khóa xuất hiện trong 100 từ đầu', '', 3);
      else
        add(G2, 'bad', 'Từ khóa chưa xuất hiện ở phần mở đầu', 'Đưa từ khóa vào đoạn đầu tiên của bài.', 3);

      var kwHeading = headings.filter(function (h) {
        return /^h[23]$/.test(h.tagName.toLowerCase()) && key(h.textContent).indexOf(kwKey) !== -1;
      }).length;
      if (kwHeading) add(G2, 'good', 'Từ khóa có trong ' + kwHeading + ' heading phụ', '', 2);
      else add(G2, 'warn', 'Không heading phụ nào chứa từ khóa', 'Thêm từ khóa (hoặc biến thể) vào ít nhất 1 thẻ H2.', 2);

      var d = density.toFixed(2) + '%';
      if (!kwCount) add(G2, 'bad', 'Từ khóa không xuất hiện trong bài', 'Đang là 0 lần.', 3);
      else if (density >= 0.5 && density <= 2.5)
        add(G2, 'good', 'Mật độ từ khóa hợp lý', kwCount + ' lần · ' + d, 3);
      else if (density < 0.5)
        add(G2, 'warn', 'Mật độ từ khóa hơi thấp', kwCount + ' lần · ' + d + ' — nên 0,5–2,5%.', 3);
      else
        add(G2, 'bad', 'Mật độ từ khóa quá cao', kwCount + ' lần · ' + d + ' — dễ bị coi là nhồi từ khóa.', 3);

      if (images.length) {
        var altKw = images.filter(function (im) {
          return key(im.getAttribute('alt') || '').indexOf(kwKey) !== -1;
        }).length;
        if (altKw) add(G2, 'good', 'Có ảnh với alt chứa từ khóa', altKw + '/' + images.length + ' ảnh', 1);
        else add(G2, 'warn', 'Chưa ảnh nào có alt chứa từ khóa', 'Thêm từ khóa vào alt của ảnh minh họa chính.', 1);
      }

      var extra = $('seo-keywords-2').value.split(',').map(function (s) { return s.trim(); }).filter(Boolean);
      if (extra.length) {
        var missing = extra.filter(function (k2) { return countPhrase(textKey, k2) === 0; });
        if (!missing.length) add(G2, 'good', 'Tất cả từ khóa phụ đều xuất hiện', extra.length + ' từ khóa', 1);
        else add(G2, 'warn', 'Thiếu ' + missing.length + ' từ khóa phụ', 'Chưa có: ' + missing.join(', '), 1);
      }
    }

    /* --- Cấu trúc --- */
    var G3 = 'Cấu trúc bài viết';
    var h1s = headings.filter(function (h) { return h.tagName.toLowerCase() === 'h1'; });
    var h2s = headings.filter(function (h) { return h.tagName.toLowerCase() === 'h2'; });
    if (h1s.length === 1) add(G3, 'good', 'Có đúng 1 thẻ H1', h1s[0].textContent.trim().slice(0, 70), 3);
    else if (!h1s.length) add(G3, 'bad', 'Thiếu thẻ H1', 'Mỗi trang cần đúng một H1 — thường là tiêu đề bài viết.', 3);
    else add(G3, 'bad', 'Có ' + h1s.length + ' thẻ H1', 'Chỉ giữ lại một H1, phần còn lại hạ xuống H2.', 3);

    if (words.length < 300)
      add(G3, 'info', 'Bài còn quá ngắn để đánh giá heading', '', 0);
    else if (h2s.length >= 2) add(G3, 'good', 'Có ' + h2s.length + ' thẻ H2', 'Bài được chia mục rõ ràng.', 2);
    else add(G3, 'warn', 'Chỉ có ' + h2s.length + ' thẻ H2', 'Bài dài nên chia thành ít nhất 2–3 mục H2.', 2);

    var skips = [];
    var prev = 0;
    headings.forEach(function (h) {
      var lvl = +h.tagName.charAt(1);
      if (prev && lvl > prev + 1) skips.push('H' + prev + ' → H' + lvl);
      prev = lvl;
    });
    if (!headings.length) add(G3, 'info', 'Chưa có heading nào', '', 0);
    else if (!skips.length) add(G3, 'good', 'Thứ bậc heading liền mạch', '', 2);
    else add(G3, 'warn', 'Heading nhảy cấp', skips.slice(0, 3).join(', '), 2);

    // Longest stretch of body copy without a heading.
    var longest = 0, running = 0;
    Array.prototype.forEach.call(editor.children, function (el) {
      var tag = el.tagName.toLowerCase();
      if (/^h[1-6]$/.test(tag)) { longest = Math.max(longest, running); running = 0; return; }
      running += wordList(el.textContent).length;
    });
    longest = Math.max(longest, running);
    if (!words.length) add(G3, 'info', 'Chưa có nội dung', '', 0);
    else if (longest <= 300) add(G3, 'good', 'Không có đoạn nào quá dài giữa 2 heading', 'Dài nhất: ' + longest + ' từ', 1);
    else add(G3, 'warn', 'Có ' + longest + ' từ liên tiếp không có heading', 'Nên chèn heading sau mỗi ~300 từ.', 1);

    if (lists.length) add(G3, 'good', 'Có danh sách / bảng', lists.length + ' khối — dễ lên featured snippet.', 1);
    else add(G3, 'warn', 'Chưa có danh sách hoặc bảng', 'Thêm bullet/bảng giúp dễ đọc và dễ được trích dẫn.', 1);

    /* --- Nội dung & đọc hiểu --- */
    var G4 = 'Nội dung & đọc hiểu';
    if (words.length >= 1000) add(G4, 'good', 'Độ dài bài viết tốt', words.length + ' từ', 3);
    else if (words.length >= 600) add(G4, 'good', 'Độ dài đạt yêu cầu', words.length + ' từ — 1.000+ từ thường xếp hạng tốt hơn.', 3);
    else if (words.length >= 300) add(G4, 'warn', 'Bài hơi ngắn', words.length + ' từ — nên từ 600 trở lên.', 3);
    else add(G4, 'bad', 'Bài quá ngắn', words.length + ' từ — tối thiểu nên 300 từ.', 3);

    var longParas = paragraphs.filter(function (p) { return wordList(p.textContent).length > 120; });
    if (!paragraphs.length) add(G4, 'info', 'Chưa có đoạn văn nào', '', 0);
    else if (!longParas.length) add(G4, 'good', 'Không có đoạn văn quá dài', paragraphs.length + ' đoạn', 2);
    else add(G4, 'warn', longParas.length + ' đoạn dài hơn 120 từ', 'Tách nhỏ để dễ đọc trên điện thoại.', 2);

    var longSent = sentences.filter(function (s) { return wordList(s).length > 25; });
    var longRatio = sentences.length ? longSent.length / sentences.length : 0;
    if (!sentences.length) add(G4, 'info', 'Chưa có câu nào', '', 0);
    else if (longRatio <= 0.25) add(G4, 'good', 'Độ dài câu hợp lý', Math.round(longRatio * 100) + '% câu dài hơn 25 từ.', 2);
    else add(G4, 'warn', Math.round(longRatio * 100) + '% câu dài hơn 25 từ', 'Nên giữ dưới 25% để dễ đọc.', 2);

    if (paragraphs.length) {
      var introWords = wordList(paragraphs[0].textContent).length;
      if (introWords <= 60) add(G4, 'good', 'Đoạn mở đầu ngắn gọn', introWords + ' từ', 1);
      else add(G4, 'warn', 'Đoạn mở đầu dài ' + introWords + ' từ', 'Mở bài nên dưới 60 từ và trả lời ngay câu hỏi của người đọc.', 1);
    }

    /* --- Liên kết & hình ảnh --- */
    var G5 = 'Liên kết & hình ảnh';
    if (!images.length) add(G5, 'warn', 'Bài chưa có hình ảnh', 'Ít nhất 1 ảnh minh họa giúp giữ chân người đọc.', 2);
    else add(G5, 'good', 'Có ' + images.length + ' hình ảnh', '', 2);

    var noAlt = images.filter(function (im) { return !(im.getAttribute('alt') || '').trim(); });
    images.forEach(function (im) { im.classList.toggle('seo-no-alt', !(im.getAttribute('alt') || '').trim()); });
    if (!images.length) add(G5, 'info', 'Không có ảnh để kiểm tra alt', '', 0);
    else if (!noAlt.length) add(G5, 'good', 'Tất cả ảnh đều có alt', images.length + '/' + images.length, 3);
    else add(G5, 'bad', noAlt.length + ' ảnh thiếu alt', 'Ảnh thiếu alt được viền đỏ trong khung soạn thảo.', 3);

    if (internal.length) add(G5, 'good', 'Có ' + internal.length + ' liên kết nội bộ', '', 2);
    else add(G5, 'bad', 'Chưa có liên kết nội bộ', 'Trỏ tới 2–3 bài liên quan trên cùng website.', 2);

    if (external.length) add(G5, 'good', 'Có ' + external.length + ' liên kết ngoài', '', 1);
    else add(G5, 'warn', 'Chưa có liên kết ngoài', 'Dẫn nguồn uy tín giúp tăng độ tin cậy (E-E-A-T).', 1);

    var generic = links.filter(function (a) {
      return GENERIC_ANCHORS.indexOf(key(a.textContent)) !== -1;
    });
    if (!links.length) add(G5, 'info', 'Chưa có liên kết nào', '', 0);
    else if (!generic.length) add(G5, 'good', 'Anchor text đều có nghĩa', '', 1);
    else add(G5, 'warn', generic.length + ' liên kết dùng anchor chung chung', 'Tránh “tại đây”, “xem thêm” — hãy mô tả đích đến.', 1);

    /* --- score --- */
    var earned = 0, total = 0;
    checks.forEach(function (c) {
      if (!c.weight) return;
      total += c.weight;
      earned += c.weight * (c.status === 'good' ? 1 : (c.status === 'warn' ? 0.5 : 0));
    });
    var score = total ? Math.round((earned / total) * 100) : 0;

    return {
      score: score,
      checks: checks,
      stats: {
        words: words.length,
        chars: text.replace(/\s/g, '').length,
        paragraphs: paragraphs.length,
        readMinutes: readMinutes,
        density: density,
        kwCount: kwCount,
        headings: headings.length,
        links: links.length,
        images: images.length,
        avgSentence: avgSentence,
        sentences: sentences.length
      },
      phrases: topPhrases(text)
    };
  }

  function readabilityLabel(avg) {
    if (!avg) return '—';
    if (avg <= 15) return 'Rất dễ';
    if (avg <= 20) return 'Dễ';
    if (avg <= 25) return 'Trung bình';
    if (avg <= 30) return 'Hơi khó';
    return 'Khó';
  }

  // Frequent 1–3 word phrases, ignoring stop words at the edges.
  function topPhrases(text) {
    var tokens = wordList(text).map(function (w) { return stripDiacritics(w).toLowerCase(); });
    var raw = wordList(text);
    var counts = {}, samples = {};
    for (var size = 1; size <= 3; size++) {
      for (var i = 0; i + size <= tokens.length; i++) {
        var slice = tokens.slice(i, i + size);
        if (STOP[slice[0]] || STOP[slice[size - 1]]) continue;
        if (slice.some(function (t) { return t.length < 2; })) continue;
        var k = slice.join(' ');
        counts[k] = (counts[k] || 0) + 1;
        if (!samples[k]) samples[k] = raw.slice(i, i + size).join(' ');
      }
    }
    return Object.keys(counts)
      .filter(function (k) { return counts[k] >= 2; })
      .map(function (k) { return { phrase: samples[k], count: counts[k], size: k.split(' ').length }; })
      .sort(function (a, b) { return (b.count * b.size) - (a.count * a.size) || b.count - a.count; })
      .slice(0, 8);
  }

  /* ------------------------------------------------------------------ render */

  var CIRCUMFERENCE = 2 * Math.PI * 43;

  function renderScore(result) {
    var score = result.score;
    var bar = $('seo-score-bar');
    bar.setAttribute('stroke-dasharray', CIRCUMFERENCE.toFixed(1));
    bar.setAttribute('stroke-dashoffset', (CIRCUMFERENCE * (1 - score / 100)).toFixed(1));
    bar.style.stroke = score >= 80 ? 'var(--seo-good)' : (score >= 55 ? 'var(--seo-warn)' : 'var(--seo-bad)');
    $('seo-score-num').textContent = score;

    var counts = { good: 0, warn: 0, bad: 0 };
    result.checks.forEach(function (c) { if (counts[c.status] !== undefined && c.weight) counts[c.status]++; });

    var label, sub;
    if (!result.stats.words) { label = 'Chưa có nội dung'; sub = 'Dán bài viết vào khung soạn thảo để bắt đầu.'; }
    else if (score >= 90) { label = 'Xuất sắc'; sub = 'Bài viết đã đạt chuẩn on-page, sẵn sàng xuất bản.'; }
    else if (score >= 80) { label = 'Tốt'; sub = 'Chỉ còn vài điểm nhỏ cần chỉnh.'; }
    else if (score >= 55) { label = 'Khá'; sub = 'Còn khá nhiều mục cần khắc phục bên dưới.'; }
    else { label = 'Cần cải thiện'; sub = 'Ưu tiên xử lý các mục màu đỏ trước.'; }

    $('seo-score-label').textContent = label;
    $('seo-score-sub').textContent = sub;
    $('seo-score-pills').innerHTML =
      '<span class="pill pill--good"><i class="ph-bold ph-check"></i>' + counts.good + ' đạt</span>' +
      '<span class="pill pill--warn"><i class="ph-bold ph-warning"></i>' + counts.warn + ' cần xem</span>' +
      '<span class="pill pill--bad"><i class="ph-bold ph-x"></i>' + counts.bad + ' lỗi</span>';
  }

  var CHECK_ICON = {
    good: 'ph-check-circle', warn: 'ph-warning-circle',
    bad: 'ph-x-circle', info: 'ph-info'
  };

  function renderChecks(result) {
    var groups = [];
    var byGroup = {};
    result.checks.forEach(function (c) {
      if (!byGroup[c.group]) { byGroup[c.group] = []; groups.push(c.group); }
      byGroup[c.group].push(c);
    });

    var rank = { bad: 0, warn: 1, info: 2, good: 3 };
    var html = groups.map(function (g) {
      var items = byGroup[g].slice().sort(function (a, b) { return rank[a.status] - rank[b.status]; });
      return '<div class="checks__group"><h3>' + escapeHtml(g) + '</h3><div class="checks__list">' +
        items.map(function (c) {
          return '<div class="chk chk--' + c.status + '">' +
            '<i class="ph-bold ' + CHECK_ICON[c.status] + '"></i>' +
            '<span class="chk__body"><span class="chk__label">' + escapeHtml(c.label) + '</span>' +
            (c.detail ? '<span class="chk__detail">' + escapeHtml(c.detail) + '</span>' : '') +
            '</span></div>';
        }).join('') + '</div></div>';
    }).join('');

    $('seo-checks').innerHTML = html || '<p class="hint">Chưa có gì để kiểm tra.</p>';
  }

  function renderStats(result) {
    var s = result.stats;
    $('st-words').textContent = s.words.toLocaleString('vi-VN');
    $('st-read').textContent = s.words ? s.readMinutes : 0;
    $('st-density').textContent = s.density.toFixed(2) + '%';
    $('st-headings').textContent = s.headings;
    $('st-links').textContent = s.links;
    $('st-images').textContent = s.images;
    $('st-sentence').textContent = s.avgSentence ? s.avgSentence.toFixed(1) : 0;
    $('st-read-level').textContent = readabilityLabel(s.avgSentence);

    $('seo-m-words').textContent = s.words.toLocaleString('vi-VN');
    $('seo-m-chars').textContent = s.chars.toLocaleString('vi-VN');
    $('seo-m-paras').textContent = s.paragraphs;
    $('seo-m-read').textContent = (s.words ? s.readMinutes : 0) + ' phút';

    $('seo-kwtable').innerHTML = result.phrases.length
      ? result.phrases.map(function (p) {
        return '<tr><td>' + escapeHtml(p.phrase) + '</td><td>' + p.count + '</td></tr>';
      }).join('')
      : '<tr><td colspan="2">Chưa đủ nội dung để thống kê.</td></tr>';
  }

  var serpMode = 'desktop';

  function renderSerp() {
    var mobile = serpMode === 'mobile';
    var title = $('seo-title').value.trim() || 'Tiêu đề SEO của bạn hiển thị ở đây';
    var desc = $('seo-desc').value.trim() ||
      'Mô tả meta sẽ hiển thị ở đây. Viết 120–160 ký tự, chứa từ khóa chính và một lời mời hành động.';
    var url = canonicalUrl() || 'https://example.com';
    var site = $('seo-site').value.trim() || domainHost() || 'Tên website';
    var date = $('seo-date').value;

    $('seo-serp').classList.toggle('is-mobile', mobile);
    $('serp-name').textContent = site;
    $('serp-url').textContent = url.replace(/^https?:\/\//, '') .replace(/\//g, ' › ');
    $('serp-title').textContent = truncatePx(title, '400 20px Arial', mobile ? 430 : 580);
    $('serp-desc').textContent = truncatePx(desc, '400 14px Arial', mobile ? 640 : 920);

    if (date) {
      var d = new Date(date + 'T00:00:00');
      $('serp-date').textContent = d.toLocaleDateString('vi-VN', { day: '2-digit', month: '2-digit', year: 'numeric' }) + ' — ';
    } else $('serp-date').textContent = '';
  }

  function renderCounters() {
    var title = $('seo-title').value.trim();
    var px = textPx(title, '400 20px Arial');
    var tc = $('seo-title-count');
    tc.textContent = title.length + ' ký tự · ' + px + ' px';
    tc.className = 'counter ' + (title.length >= 50 && title.length <= 60 && px <= 580 ? 'is-good'
      : (title.length && (title.length < 50 || px <= 620) ? 'is-warn' : 'is-bad'));

    var desc = $('seo-desc').value.trim();
    var dc = $('seo-desc-count');
    dc.textContent = desc.length + ' ký tự';
    dc.className = 'counter ' + (desc.length >= 120 && desc.length <= 160 ? 'is-good'
      : (desc.length ? 'is-warn' : 'is-bad'));
  }

  /* ----------------------------------------------------------------- outputs */

  var outputMode = 'html';

  function cleanExportHtml() {
    var html = sanitizeHtml(editor.innerHTML);
    if (!$('opt-ids').checked) return html;
    var doc = new DOMParser().parseFromString('<body><div id="r">' + html + '</div></body>', 'text/html');
    var root = doc.getElementById('r');
    var used = {};
    Array.prototype.forEach.call(root.querySelectorAll('h2, h3, h4'), function (h) {
      if (!h.getAttribute('id')) h.setAttribute('id', headingId(h.textContent, used));
      else used[h.getAttribute('id')] = 1;
    });
    return root.innerHTML;
  }

  function buildToc() {
    var doc = new DOMParser().parseFromString('<body><div id="r">' + cleanExportHtml() + '</div></body>', 'text/html');
    var heads = doc.getElementById('r').querySelectorAll('h2, h3');
    if (!heads.length) return '';
    // Group H3s under the H2 that precedes them; a leading H3 gets its own entry.
    var tree = [];
    Array.prototype.forEach.call(heads, function (h) {
      var entry = { text: h.textContent.trim(), id: h.id, children: [] };
      if (h.tagName.toLowerCase() === 'h3' && tree.length) tree[tree.length - 1].children.push(entry);
      else tree.push(entry);
    });

    function anchor(e) {
      return '<a href="#' + escapeAttr(e.id) + '">' + escapeHtml(e.text) + '</a>';
    }

    var lines = ['<nav class="toc" aria-label="Mục lục">', '  <ul>'];
    tree.forEach(function (e) {
      if (!e.children.length) { lines.push('    <li>' + anchor(e) + '</li>'); return; }
      lines.push('    <li>' + anchor(e));
      lines.push('      <ul>');
      e.children.forEach(function (c) { lines.push('        <li>' + anchor(c) + '</li>'); });
      lines.push('      </ul>');
      lines.push('    </li>');
    });
    lines.push('  </ul>', '</nav>');
    return lines.join('\n');
  }

  function buildMeta() {
    var title = $('seo-title').value.trim();
    var desc = $('seo-desc').value.trim();
    var url = canonicalUrl();
    var image = $('seo-image').value.trim();
    var site = $('seo-site').value.trim();
    var author = $('seo-author').value.trim();
    var date = $('seo-date').value;
    var keywords = [$('seo-keyword').value.trim()]
      .concat($('seo-keywords-2').value.split(',').map(function (s) { return s.trim(); }))
      .filter(Boolean);

    var out = [
      '<title>' + escapeHtml(title) + '</title>',
      '<meta name="description" content="' + escapeAttr(desc) + '">'
    ];
    if (keywords.length) out.push('<meta name="keywords" content="' + escapeAttr(keywords.join(', ')) + '">');
    if (url) out.push('<link rel="canonical" href="' + escapeAttr(url) + '">');
    out.push('<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">');
    out.push('');
    out.push('<!-- Open Graph -->');
    out.push('<meta property="og:type" content="article">');
    out.push('<meta property="og:title" content="' + escapeAttr(title) + '">');
    out.push('<meta property="og:description" content="' + escapeAttr(desc) + '">');
    if (url) out.push('<meta property="og:url" content="' + escapeAttr(url) + '">');
    if (site) out.push('<meta property="og:site_name" content="' + escapeAttr(site) + '">');
    if (image) out.push('<meta property="og:image" content="' + escapeAttr(image) + '">');
    out.push('<meta property="og:locale" content="vi_VN">');
    if (date) out.push('<meta property="article:published_time" content="' + escapeAttr(date) + '">');
    if (author) out.push('<meta property="article:author" content="' + escapeAttr(author) + '">');
    out.push('');
    out.push('<!-- Twitter -->');
    out.push('<meta name="twitter:card" content="summary_large_image">');
    out.push('<meta name="twitter:title" content="' + escapeAttr(title) + '">');
    out.push('<meta name="twitter:description" content="' + escapeAttr(desc) + '">');
    if (image) out.push('<meta name="twitter:image" content="' + escapeAttr(image) + '">');
    return out.join('\n');
  }

  function buildSchema() {
    var url = canonicalUrl();
    var text = plainText(editor);
    var words = wordList(text).length;
    var data = {
      '@context': 'https://schema.org',
      '@type': 'BlogPosting',
      headline: $('seo-title').value.trim(),
      description: $('seo-desc').value.trim(),
      inLanguage: 'vi-VN',
      wordCount: words,
      timeRequired: 'PT' + Math.max(1, Math.round(words / 200)) + 'M'
    };
    if (url) {
      data.mainEntityOfPage = { '@type': 'WebPage', '@id': url };
      data.url = url;
    }
    var image = $('seo-image').value.trim();
    if (image) data.image = [image];
    var author = $('seo-author').value.trim();
    if (author) data.author = { '@type': 'Person', name: author };
    var site = $('seo-site').value.trim();
    if (site) {
      data.publisher = { '@type': 'Organization', name: site };
      if (image) data.publisher.logo = { '@type': 'ImageObject', url: image };
    }
    var date = $('seo-date').value;
    if (date) { data.datePublished = date; data.dateModified = date; }
    var kw = [$('seo-keyword').value.trim()]
      .concat($('seo-keywords-2').value.split(',').map(function (s) { return s.trim(); }))
      .filter(Boolean);
    if (kw.length) data.keywords = kw.join(', ');

    return '<script type="application/ld+json">\n' +
      JSON.stringify(data, null, 2) + '\n<\/script>';
  }

  function currentOutput() {
    switch (outputMode) {
      case 'html': return prettyHtml(cleanExportHtml());
      case 'markdown': return htmlToMarkdown(cleanExportHtml());
      case 'meta': return buildMeta();
      case 'schema': return buildSchema();
      case 'toc': return buildToc() || 'Chưa có thẻ H2/H3 nào để tạo mục lục.';
      case 'text': return plainText(editor);
      default: return '';
    }
  }

  var OUTPUT_FILE = {
    html: ['bai-viet.html', 'text/html'],
    markdown: ['bai-viet.md', 'text/markdown'],
    meta: ['meta-tags.html', 'text/html'],
    schema: ['schema.json', 'application/json'],
    toc: ['muc-luc.html', 'text/html'],
    text: ['bai-viet.txt', 'text/plain']
  };

  function renderOutput() {
    $('seo-output').textContent = currentOutput();
  }

  /* ------------------------------------------------------------------- toast */

  var toastTimer = null;

  function toast(msg) {
    var el = $('seo-toast');
    el.textContent = msg;
    el.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { el.classList.remove('is-visible'); }, 2200);
  }

  /* ------------------------------------------------------------ orchestration */

  var editor = $('seo-editor');
  var source = $('seo-source');
  var renderTimer = null;

  function render() {
    renderCounters();
    renderSerp();
    var result = analyze();
    renderScore(result);
    renderChecks(result);
    renderStats(result);
    renderOutput();
    save();
  }

  function schedule() {
    clearTimeout(renderTimer);
    renderTimer = setTimeout(render, 250);
  }

  /* -------------------------------------------------------------- persistence */

  var FIELDS = ['seo-keyword', 'seo-keywords-2', 'seo-title', 'seo-desc', 'seo-slug',
    'seo-domain', 'seo-site', 'seo-author', 'seo-date', 'seo-image'];
  var OPTIONS = ['opt-spaces', 'opt-empty', 'opt-lists', 'opt-md', 'opt-rel', 'opt-ids'];

  function save() {
    try {
      var data = { html: editor.innerHTML, fields: {}, opts: {} };
      FIELDS.forEach(function (id) { data.fields[id] = $(id).value; });
      OPTIONS.forEach(function (id) { data.opts[id] = $(id).checked; });
      localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
    } catch (e) { /* quota or private mode — the tool still works, just no draft */ }
  }

  function load() {
    var raw;
    try { raw = localStorage.getItem(STORAGE_KEY); } catch (e) { return false; }
    if (!raw) return false;
    try {
      var data = JSON.parse(raw);
      if (data.html) editor.innerHTML = sanitizeHtml(data.html);
      Object.keys(data.fields || {}).forEach(function (id) {
        if ($(id) && data.fields[id]) $(id).value = data.fields[id];
      });
      Object.keys(data.opts || {}).forEach(function (id) {
        if ($(id)) $(id).checked = !!data.opts[id];
      });
      return true;
    } catch (e) { return false; }
  }

  /* ------------------------------------------------------------------ events */

  FIELDS.forEach(function (id) { $(id).addEventListener('input', schedule); });
  OPTIONS.forEach(function (id) { $(id).addEventListener('change', schedule); });

  editor.addEventListener('input', schedule);

  editor.addEventListener('paste', function (e) {
    var dt = e.clipboardData;
    if (!dt) return;
    var html = dt.getData('text/html');
    var text = dt.getData('text/plain');
    if (!html && !text) return;
    e.preventDefault();

    var wasEmpty = !editor.textContent.trim();
    var payload = html ? sanitizeHtml(html) : markdownToHtml(text);
    document.execCommand('insertHTML', false, payload);

    // A paste into an empty editor is the "import a whole article" flow —
    // tidy it up straight away. A paste mid-article keeps the caret intact.
    if (wasEmpty) {
      normalizeEditor(readOpts());
      toast('Đã dán và dọn định dạng');
    }
    schedule();
  });

  // Toolbar
  $('seo-toolbar').addEventListener('click', function (e) {
    var btn = e.target.closest('.tb');
    if (!btn) return;
    editor.focus();

    var block = btn.getAttribute('data-block');
    var cmd = btn.getAttribute('data-cmd');
    var action = btn.getAttribute('data-action');

    if (block) { document.execCommand('formatBlock', false, '<' + block + '>'); }
    else if (cmd) { document.execCommand(cmd, false, null); }
    else if (action === 'link') {
      var url = window.prompt('Nhập đường dẫn liên kết:', 'https://');
      if (url) document.execCommand('createLink', false, url);
    } else if (action === 'unlink') { document.execCommand('unlink', false, null); }
    else if (action === 'image') {
      var src = window.prompt('Đường dẫn ảnh (URL):', 'https://');
      if (src) {
        var alt = window.prompt('Chữ thay thế (alt) — nên chứa từ khóa:', '') || '';
        document.execCommand('insertHTML', false,
          '<img src="' + escapeAttr(src) + '" alt="' + escapeAttr(alt) + '" loading="lazy">');
      }
    } else if (action === 'hr') { document.execCommand('insertHorizontalRule', false, null); }
    else if (action === 'clear-format') { document.execCommand('removeFormat', false, null); }
    else if (action === 'import') { toggleSource(btn); return; }

    schedule();
  });

  function toggleSource(btn) {
    var showingSource = !source.hidden;
    if (showingSource) {
      var raw = source.value.trim();
      // Anything that does not look like HTML is treated as Markdown.
      var looksHtml = /<\/?[a-z][\s\S]*>/i.test(raw);
      editor.innerHTML = sanitizeHtml(looksHtml ? raw : markdownToHtml(raw));
      normalizeEditor(readOpts());
      source.hidden = true;
      editor.hidden = false;
      btn.classList.remove('is-active');
      toast('Đã chuyển thành bài viết đã dọn');
    } else {
      source.value = prettyHtml(cleanExportHtml());
      editor.hidden = true;
      source.hidden = false;
      btn.classList.add('is-active');
      source.focus();
    }
    schedule();
  }

  // Highlight the active block format in the toolbar.
  document.addEventListener('selectionchange', function () {
    if (!editor.contains(document.getSelection().anchorNode)) return;
    var block = '';
    try { block = document.queryCommandValue('formatBlock').toLowerCase(); } catch (e) { /* noop */ }
    Array.prototype.forEach.call($('seo-toolbar').querySelectorAll('[data-block]'), function (b) {
      b.classList.toggle('is-active', b.getAttribute('data-block') === block);
    });
    Array.prototype.forEach.call($('seo-toolbar').querySelectorAll('[data-cmd]'), function (b) {
      var cmd = b.getAttribute('data-cmd');
      var on = false;
      try { on = document.queryCommandState(cmd); } catch (e) { /* noop */ }
      b.classList.toggle('is-active', on);
    });
  });

  // Action buttons
  $('seo-normalize').addEventListener('click', function () {
    normalizeEditor(readOpts());
    render();
    toast('Đã chuẩn hóa bài viết');
  });

  $('seo-strip').addEventListener('click', function () {
    editor.innerHTML = sanitizeHtml(editor.innerHTML);
    render();
    toast('Đã dọn HTML rác');
  });

  $('seo-toc-insert').addEventListener('click', function () {
    var opts = readOpts();
    opts.ids = true;
    normalizeEditor(opts);
    var toc = buildToc();
    if (!toc) { toast('Chưa có H2/H3 để tạo mục lục'); return; }
    var wrapper = document.createElement('div');
    wrapper.innerHTML = toc;
    var nav = wrapper.firstElementChild;
    var firstH2 = editor.querySelector('h2');
    if (firstH2) editor.insertBefore(nav, firstH2);
    else editor.appendChild(nav);
    render();
    toast('Đã chèn mục lục');
  });

  $('seo-slug-gen').addEventListener('click', function () {
    var src = $('seo-title').value.trim();
    var h1 = editor.querySelector('h1');
    if (!src && h1) src = h1.textContent;
    if (!src) { toast('Nhập tiêu đề trước đã'); return; }
    $('seo-slug').value = slugify(src).split('-').slice(0, 8).join('-');
    render();
  });

  $('seo-title-from-h1').addEventListener('click', function () {
    var h1 = editor.querySelector('h1');
    if (!h1) { toast('Bài viết chưa có thẻ H1'); return; }
    $('seo-title').value = h1.textContent.trim();
    render();
  });

  $('seo-tabs').addEventListener('click', function (e) {
    var tab = e.target.closest('.tab');
    if (!tab) return;
    Array.prototype.forEach.call(this.querySelectorAll('.tab'), function (t) { t.classList.remove('is-active'); });
    tab.classList.add('is-active');
    outputMode = tab.getAttribute('data-out');
    renderOutput();
  });

  $('seo-serp-mode').addEventListener('click', function (e) {
    var btn = e.target.closest('button');
    if (!btn) return;
    Array.prototype.forEach.call(this.querySelectorAll('button'), function (b) { b.classList.remove('is-active'); });
    btn.classList.add('is-active');
    serpMode = btn.getAttribute('data-mode');
    renderSerp();
  });

  $('seo-copy').addEventListener('click', function () {
    var text = currentOutput();
    if (!text) { toast('Chưa có gì để sao chép'); return; }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(function () { toast('Đã sao chép'); },
        function () { toast('Trình duyệt chặn clipboard — hãy bôi đen và Ctrl+C'); });
    } else {
      var ta = document.createElement('textarea');
      ta.value = text;
      document.body.appendChild(ta);
      ta.select();
      try { document.execCommand('copy'); toast('Đã sao chép'); }
      catch (e) { toast('Không sao chép được'); }
      document.body.removeChild(ta);
    }
  });

  $('seo-download').addEventListener('click', function () {
    var text = currentOutput();
    if (!text) { toast('Chưa có gì để tải'); return; }
    var meta = OUTPUT_FILE[outputMode];
    var slug = $('seo-slug').value.trim();
    var name = slug ? slug + '.' + meta[0].split('.').pop() : meta[0];
    var blob = new Blob([text], { type: meta[1] + ';charset=utf-8' });
    var a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = name;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    setTimeout(function () { URL.revokeObjectURL(a.href); }, 1000);
    toast('Đã tải ' + name);
  });

  $('seo-reset').addEventListener('click', function () {
    if (!window.confirm('Xóa toàn bộ nội dung và thông tin SEO đang nhập?')) return;
    editor.innerHTML = '';
    FIELDS.forEach(function (id) { if (id !== 'seo-domain') $(id).value = ''; });
    try { localStorage.removeItem(STORAGE_KEY); } catch (e) { /* noop */ }
    render();
    toast('Đã xóa sạch');
  });

  /* ------------------------------------------------------------ sample article */

  var SAMPLE = [
    '# Hướng dẫn viết bài chuẩn SEO cho người mới bắt đầu',
    '',
    'Viết bài chuẩn SEO không phải là nhồi từ khóa. Bài viết dưới đây tóm tắt quy trình 5 bước ',
    'mà bất kỳ ai cũng áp dụng được, kể cả khi bạn chưa từng làm SEO ngày nào.',
    '',
    '## Vì sao cấu trúc bài viết quan trọng với SEO',
    '',
    'Google đọc bài của bạn theo thứ bậc heading. Một bài có H1 duy nhất, các H2 chia mục rõ ràng ',
    'và H3 làm ý phụ sẽ dễ được hiểu đúng chủ đề hơn hẳn một khối chữ dài không ngắt.',
    '',
    '## Năm bước viết bài chuẩn SEO',
    '',
    '1. Chọn một từ khóa chính và 2-3 từ khóa phụ liên quan.',
    '2. Đặt tiêu đề 50-60 ký tự, có từ khóa ở đầu.',
    '3. Viết mở bài dưới 60 từ, trả lời ngay câu hỏi của người đọc.',
    '4. Chia bài thành các mục H2, mỗi mục không quá 300 từ.',
    '5. Thêm liên kết nội bộ, liên kết nguồn và ảnh có thẻ alt.',
    '',
    '### Mẹo nhỏ khi đặt tiêu đề',
    '',
    'Tiêu đề nên hứa hẹn một kết quả cụ thể. So sánh "Mẹo SEO" với "5 mẹo SEO giúp bài viết lên ',
    'trang nhất trong 30 ngày" — bản thứ hai luôn có tỷ lệ nhấp cao hơn.',
    '',
    '## Kiểm tra lại trước khi xuất bản',
    '',
    '> Một bài viết tốt là bài đọc trôi chảy trước, tối ưu máy tìm kiếm sau.',
    '',
    'Trước khi bấm đăng, hãy soát lại độ dài tiêu đề, mô tả meta, thẻ alt của ảnh và ít nhất ',
    'một liên kết nội bộ trỏ tới bài liên quan trên website của bạn.'
  ].join('\n');

  $('seo-sample').addEventListener('click', function () {
    if (editor.textContent.trim() && !window.confirm('Thay nội dung hiện tại bằng bài viết mẫu?')) return;
    editor.innerHTML = sanitizeHtml(markdownToHtml(SAMPLE));
    $('seo-keyword').value = 'viết bài chuẩn SEO';
    $('seo-keywords-2').value = 'seo on-page, tối ưu nội dung';
    $('seo-title').value = 'Hướng dẫn viết bài chuẩn SEO cho người mới bắt đầu';
    $('seo-desc').value = 'Viết bài chuẩn SEO không phải là nhồi từ khóa. Xem quy trình 5 bước ' +
      'từ chọn từ khóa, đặt tiêu đề đến kiểm tra trước khi xuất bản, áp dụng được ngay hôm nay.';
    $('seo-slug').value = slugify('Hướng dẫn viết bài chuẩn SEO cho người mới bắt đầu').split('-').slice(0, 8).join('-');
    normalizeEditor(readOpts());
    render();
    toast('Đã tải bài viết mẫu');
  });

  /* -------------------------------------------------------------------- boot */

  load();
  render();
})();
