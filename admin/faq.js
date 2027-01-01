const faqs = JSON.parse(document.querySelector('#faq-data').textContent);
const editor = document.querySelector('#faq-editor');
const question = editor.elements.question;
const answer = editor.elements.answer;
const formTitle = document.querySelector('#faq-form-title');
const saveButton = document.querySelector('#faq-save');
const cancelButton = document.querySelector('#faq-cancel');
const list = document.querySelector('#faq-list');
const table = document.querySelector('#faq-table');
const rowTemplate = document.querySelector('#faq-list-row');
const emptyList = document.querySelector('#faq-empty');
const status = document.querySelector('#faq-status');
let editingFaq = null;

function setEditor(faq = null) {
  editingFaq = faq;
  editor.reset();
  question.setCustomValidity('');
  answer.setCustomValidity('');
  formTitle.textContent = faq ? 'Edit FAQ' : 'Add FAQ';
  saveButton.textContent = faq ? 'Save changes' : 'Add FAQ';
  cancelButton.hidden = !faq;
  if (faq) {
    question.value = faq.question;
    answer.value = faq.answer;
  }
  question.focus();
}

function renderFaqs() {
  list.replaceChildren();
  for (const faq of faqs) {
    const row = rowTemplate.content.cloneNode(true);
    row.querySelector('summary').textContent = faq.question;
    row.querySelector('.faq-answer').textContent = faq.answer;
    row.querySelector('[data-faq-visibility]').hidden = faq.visible;
    const editButton = row.querySelector('button[type="button"]');
    editButton.setAttribute('aria-label', 'Edit ' + faq.question);
    editButton.addEventListener('click', () => setEditor(faq));
    const deleteButton = row.querySelector('button[type="submit"]');
    deleteButton.setAttribute('aria-label', 'Delete ' + faq.question);
    deleteButton.dataset.deleteConfirm = 'Delete this FAQ? ' + faq.question;
    row.querySelector('form').addEventListener('submit', event => {
      event.preventDefault();
      faqs.splice(faqs.indexOf(faq), 1);
      renderFaqs();
      if (editingFaq === faq) setEditor();
      else (list.querySelector('button') || question).focus();
      status.textContent = 'FAQ deleted from the list.';
    });
    list.append(row);
  }
  table.hidden = faqs.length === 0;
  emptyList.hidden = !table.hidden;
}

for (const field of [question, answer]) {
  field.addEventListener('input', () => field.setCustomValidity(''));
}

editor.addEventListener('submit', event => {
  event.preventDefault();
  const values = { question: question.value.trim(), answer: answer.value.trim() };
  question.setCustomValidity(values.question ? '' : 'Enter a question.');
  answer.setCustomValidity(values.answer ? '' : 'Enter an answer.');
  if (!editor.reportValidity()) return;

  if (editingFaq) {
    Object.assign(editingFaq, values);
    status.textContent = 'FAQ updated in the list.';
  } else {
    faqs.push({ ...values, visible: true });
    status.textContent = 'FAQ added to the list.';
  }
  renderFaqs();
  setEditor();
});

cancelButton.addEventListener('click', () => setEditor());
renderFaqs();
