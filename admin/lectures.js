const form = document.querySelector('#lecture-form');
const lectures = document.querySelector('#lectures');
const data = document.querySelector('#lectures-data');
const empty = document.querySelector('#empty-lectures');
const addButton = document.querySelector('#add-lecture');
const lectureTemplate = document.querySelector('#lecture-template');

function field(row, name) {
  return row.querySelector('[data-field="' + name + '"]');
}

function addLecture(lecture, index = 'new') {
  const pending = index === 'new';
  const row = lectureTemplate.content.firstElementChild.cloneNode(true);
  row.dataset.index = index;
  const fields = row.querySelectorAll('[data-field]');
  const type = field(row, 'type');
  const updateFields = () => {
    for (const label of row.querySelectorAll('[data-types]')) {
      label.hidden = !label.dataset.types.split(' ').includes(type.value);
      label.querySelector('[data-field]').disabled = label.hidden;
    }
  };
  const restore = () => {
    for (const input of fields) {
      input.value = lecture[input.dataset.field] ?? '';
      input.dispatchEvent(new Event('restore-editor'));
    }
    updateFields();
  };
  type.addEventListener('change', updateFields);
  restore();
  const title = field(row, 'title');
  const summary = row.querySelector('summary');
  const updateSummary = () => {
    summary.textContent = title.value.trim() || 'Lecture';
  };
  title.addEventListener('input', updateSummary);
  updateSummary();
  const removeButton = row.querySelector('.remove-lecture');
  removeButton.hidden = pending;
  row.classList.toggle('pending-lecture', pending);
  row.querySelector('.cancel-lecture').addEventListener('click', () => {
    if (pending) {
      row.remove();
      empty.hidden = lectures.childElementCount > 0;
      addButton.focus();
    } else {
      restore();
      updateSummary();
      row.open = false;
      summary.focus();
    }
  });
  lectures.append(row);
  row.querySelectorAll('textarea').forEach(window.enhanceAdminTextarea);
  empty.hidden = true;
  return row;
}

JSON.parse(data.value).forEach((lecture, index) => {
  const row = addLecture(lecture, index);
  row.id = 'lecture-' + index;
  row.open = location.hash === '#' + row.id;
});
addButton.addEventListener('click', () => {
  const card = lectures.querySelector('.pending-lecture') ?? addLecture({title: '', type: 'video', content: ''});
  card.open = true;
  field(card, 'title').focus();
});
form.addEventListener('submit', event => {
  const button = event.submitter;
  const row = button?.closest('details');
  if (!row) {
    event.preventDefault();
    return;
  }
  const fields = [...row.querySelectorAll('[data-field]:enabled')];
  if (button.value === 'save') {
    const title = field(row, 'title');
    title.value = title.value.trim();
    const invalid = fields.find(input => !input.validity.valid);
    if (invalid) {
      event.preventDefault();
      invalid.reportValidity();
      return;
    }
    document.querySelector('#lecture-data').value = JSON.stringify(
      Object.fromEntries(fields.map(input => [input.dataset.field, input.value]))
    );
  }
  document.querySelector('#lecture-index').value = row.dataset.index;
});
