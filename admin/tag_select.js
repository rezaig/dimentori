for (const select of document.querySelectorAll('[data-tag-select]')) {
  const options = Array.from(select.options);
  const picker = document.createElement('select');
  picker.className = 'form-select';
  picker.setAttribute('aria-label', select.dataset.tagSelect);

  const tags = document.createElement('div');
  tags.className = 'd-flex flex-wrap gap-2 mt-2';
  select.after(picker, tags);
  select.hidden = true;

  function render() {
    const unselected = options.filter(option => !option.selected);
    const placeholder = options.length
      ? (unselected.length ? select.dataset.tagSelect : 'All options selected')
      : 'No topics available';
    picker.replaceChildren(new Option(placeholder, ''));
    picker.disabled = !unselected.length;
    for (const option of unselected) {
      picker.add(new Option(option.text, option.value));
    }

    tags.replaceChildren();
    for (const option of options.filter(option => option.selected)) {
      const tag = document.createElement('span');
      tag.className = 'badge rounded-pill text-bg-secondary d-inline-flex align-items-center gap-2';
      tag.append(option.text);

      const remove = document.createElement('button');
      remove.type = 'button';
      remove.className = 'btn btn-link text-white text-decoration-none p-0 border-0 lh-1';
      remove.textContent = '×';
      remove.setAttribute('aria-label', 'Remove ' + option.text);
      remove.addEventListener('click', () => {
        option.selected = false;
        render();
        picker.focus();
      });
      tag.append(remove);
      tags.append(tag);
    }
  }

  picker.addEventListener('change', () => {
    const option = options.find(item => item.value === picker.value);
    if (option) {
      option.selected = true;
      render();
      if (picker.disabled) {
        tags.lastElementChild?.querySelector('button')?.focus();
      }
    }
  });

  render();
}
