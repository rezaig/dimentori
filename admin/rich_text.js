(() => {
  const marker = '<!--admin-rich-text-->';
  const codeLanguages = [
    { key: 'plain', label: 'Plain text' },
    { key: 'javascript', label: 'JavaScript' },
    { key: 'go', label: 'Go' },
    { key: 'rust', label: 'Rust' },
    { key: 'php', label: 'PHP' },
    { key: 'python', label: 'Python' },
    { key: 'css', label: 'CSS' },
    { key: 'html', label: 'HTML' },
  ];
  const tags = new Set(['A', 'B', 'BR', 'CODE', 'DIV', 'EM', 'I', 'LI', 'OL', 'P', 'PRE', 'STRONG', 'U', 'UL']);

  function linkUrl(value) {
    try {
      const url = new URL(value.trim());
      return ['http:', 'https:', 'mailto:'].includes(url.protocol) ? url.href : '';
    } catch {
      return '';
    }
  }

  function clean(source, target) {
    for (const node of source.childNodes) {
      if (node.nodeType === Node.TEXT_NODE) {
        target.append(node.textContent);
      } else if (node.nodeType === Node.ELEMENT_NODE) {
        const href = node.tagName === 'A' ? linkUrl(node.getAttribute('href') ?? '') : '';
        if (!tags.has(node.tagName) || (node.tagName === 'A' && !href)) {
          clean(node, target);
          continue;
        }
        const element = document.createElement(node.tagName);
        if (href) element.href = href;
        if (node.tagName === 'PRE' && codeLanguages.some(({ key }) => key === node.dataset.language)) {
          element.dataset.language = node.dataset.language;
        }
        clean(node, element);
        target.append(element);
      }
    }
  }

  window.enhanceAdminTextarea = textarea => {
    if (!window.Quill || textarea.hasAttribute('data-plain-text')) return;

    const container = document.createElement('div');
    container.className = 'admin-editor mt-1';
    const toolbar = document.createElement('div');
    toolbar.className = 'd-flex flex-wrap gap-1 mb-1';
    toolbar.setAttribute('role', 'group');
    toolbar.setAttribute('aria-label', 'Text formatting');

    const surface = document.createElement('div');
    surface.className = 'form-control admin-editor-input p-0';
    const syntax = textarea.dataset.field === 'content' && window.hljs
      ? { hljs: window.hljs, languages: codeLanguages }
      : false;
    const quill = new Quill(surface, {
      formats: ['bold', 'italic', 'underline', 'list', 'link', 'code', 'code-block', ...(syntax ? ['code-token'] : [])],
      modules: { toolbar: false, syntax },
    });
    const editor = surface.querySelector('.ql-editor');
    editor.style.minHeight = (textarea.rows * 1.5 + .75) + 'rem';
    editor.setAttribute('role', 'textbox');
    editor.setAttribute('aria-multiline', 'true');
    editor.setAttribute('aria-label', textarea.getAttribute('aria-label'));
    if (textarea.required) editor.setAttribute('aria-required', 'true');

    const labelLanguageControls = () => {
      for (const select of editor.querySelectorAll('.ql-code-block-container > select:not([aria-label])')) {
        select.setAttribute('aria-label', 'Programming language');
        const selectedLanguage = select.value;
        select.replaceChildren(...codeLanguages.map(({ key, label }) => new Option(label, key)));
        if (codeLanguages.some(({ key }) => key === selectedLanguage)) select.value = selectedLanguage;
      }
    };
    const restore = () => {
      if (textarea.value.startsWith(marker)) {
        const template = document.createElement('template');
        template.innerHTML = textarea.value.slice(marker.length);
        const safeHtml = document.createElement('div');
        clean(template.content, safeHtml);
        quill.clipboard.dangerouslyPasteHTML(safeHtml.innerHTML, 'silent');
      } else {
        quill.setText(textarea.value, 'silent');
      }
      labelLanguageControls();
      quill.history.clear();
    };
    quill.on('text-change', () => {
      labelLanguageControls();
      textarea.value = quill.getText().trim() ? marker + quill.getSemanticHTML() : '';
      surface.removeAttribute('aria-invalid');
      editor.removeAttribute('aria-invalid');
    });

    const linkPanel = document.createElement('div');
    linkPanel.className = 'mb-2';
    linkPanel.hidden = true;
    linkPanel.innerHTML = `
      <div class="d-flex flex-wrap gap-1">
        <input class="form-control form-control-sm w-auto flex-grow-1" type="text"
          inputmode="url" aria-label="Link URL" placeholder="https://" autocomplete="off">
        <button class="btn btn-outline-light btn-sm" type="button">Apply</button>
        <button class="btn btn-outline-light btn-sm" type="button">Cancel</button>
      </div>
      <div class="small mt-1" role="alert"></div>
    `;
    const linkInput = linkPanel.querySelector('input');
    const [applyLink, cancelLink] = linkPanel.querySelectorAll('button');
    const linkError = linkPanel.querySelector('[role="alert"]');
    let linkRange;
    const closeLinkPanel = () => {
      linkPanel.hidden = true;
      linkError.textContent = '';
      linkInput.removeAttribute('aria-invalid');
      const range = linkRange;
      linkRange = null;
      return range;
    };
    applyLink.addEventListener('click', () => {
      const url = linkUrl(linkInput.value);
      if (!url) {
        linkError.textContent = 'Use an https, http, or mailto URL.';
        linkInput.setAttribute('aria-invalid', 'true');
        linkInput.focus();
        return;
      }
      const range = closeLinkPanel();
      quill.formatText(range.index, range.length, 'link', url, 'user');
      quill.setSelection(range.index, range.length);
    });
    cancelLink.addEventListener('click', () => {
      const range = closeLinkPanel();
      if (range) quill.setSelection(range.index, range.length);
    });
    linkPanel.addEventListener('keydown', event => {
      if (event.key === 'Escape' || (event.key === 'Enter' && event.target === linkInput)) {
        event.preventDefault();
        (event.key === 'Escape' ? cancelLink : applyLink).click();
      }
    });

    const inlineRange = (range, tag) => {
      if (range.length) return null;
      const [leaf] = quill.getLeaf(range.index);
      const element = leaf?.domNode.parentElement?.closest(tag);
      if (!element || !editor.contains(element)) return null;
      const blot = Quill.find(element);
      return { index: quill.getIndex(blot), length: blot.length() };
    };
    const numberedList = ['Numbered list', 'list', 'fa-list-ol', 'ordered'];
    const commands = [
      ['Bold', 'bold', 'fa-bold'],
      ['Italic', 'italic', 'fa-italic'],
      ['Underline', 'underline', 'fa-underline'],
      ['Bullets', 'list', 'fa-list-ul', 'bullet'],
      ...(textarea.form?.id === 'course-form'
        ? [numberedList]
        : [['Link', 'link', 'fa-link'], ['Code', 'code', 'fa-code']]),
    ];
    if (textarea.dataset.field === 'content') {
      commands.splice(4, 0, numberedList);
      commands.push(['Code block', 'code-block']);
    }
    for (const [label, command, iconClass, listType] of commands) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'btn btn-outline-light btn-sm';
      button.title = { Link: 'Add or remove link', Code: 'Toggle code formatting' }[label] ?? label;
      button.setAttribute('aria-label', label);
      const icon = document.createElement(iconClass ? 'i' : 'span');
      if (iconClass) {
        icon.className = 'fa-solid fa-fw ' + iconClass;
      } else {
        icon.className = 'font-monospace fw-bold';
        icon.textContent = '{}';
      }
      icon.setAttribute('aria-hidden', 'true');
      button.append(icon);
      button.addEventListener('mousedown', event => event.preventDefault());
      button.addEventListener('click', () => {
        const range = quill.getSelection(true);
        if (!range) return;
        const active = quill.getFormat(range)[command];

        if (command === 'code-block') {
          quill.formatLine(range.index, range.length, command, active ? false : 'plain', 'user');
          return;
        }

        if (command === 'link' || command === 'code') {
          const existing = inlineRange(range, command === 'link' ? 'a' : 'code');
          if (existing || (range.length && active)) {
            const target = existing ?? range;
            quill.formatText(target.index, target.length, command, false, 'user');
            return;
          }
          if (command === 'link') {
            if (!range.length) return;
            linkRange = range;
            linkInput.value = '';
            linkPanel.hidden = false;
            linkInput.focus();
            return;
          }
        }

        quill.format(command, listType ? (active !== listType && listType) : !active, 'user');
      });
      toolbar.append(button);
    }

    editor.addEventListener('click', event => {
      if (event.target.closest('a')) event.preventDefault();
    });
    textarea.addEventListener('restore-editor', () => {
      closeLinkPanel();
      restore();
    });
    textarea.addEventListener('invalid', event => {
      event.preventDefault();
      surface.setAttribute('aria-invalid', 'true');
      editor.setAttribute('aria-invalid', 'true');
      quill.focus();
    });
    textarea.labels[0]?.addEventListener('click', event => {
      event.preventDefault();
      quill.focus();
    });

    restore();
    textarea.hidden = true;
    container.append(toolbar, linkPanel, surface);
    textarea.after(container);
  };

  document.querySelectorAll('textarea').forEach(window.enhanceAdminTextarea);
})();
