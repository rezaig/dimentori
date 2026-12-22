const sharedDeleteDialog = document.querySelector('#delete-dialog');
const deleteMessage = document.querySelector('#delete-dialog-message');
const deleteField = document.querySelector('#delete-dialog-field');
const deleteInput = document.querySelector('#delete-dialog-confirmation');
const deleteConfirmButton = sharedDeleteDialog.querySelector('button[value="confirm"]');
let pendingSubmitter;
let confirmedSubmitter;

deleteInput.addEventListener('input', () => {
  deleteConfirmButton.disabled = deleteInput.value !== 'delete';
});

document.addEventListener('submit', event => {
  const submitter = event.submitter;
  const message = submitter?.dataset.deleteConfirm;
  if (!message || submitter === confirmedSubmitter) return;

  event.preventDefault();
  event.stopPropagation();
  pendingSubmitter = submitter;
  const requiresText = submitter.hasAttribute('data-delete-requires-text');
  deleteField.hidden = !requiresText;
  deleteInput.disabled = !requiresText;
  deleteInput.required = requiresText;
  deleteInput.value = '';
  deleteConfirmButton.disabled = requiresText;
  deleteMessage.textContent = message;
  sharedDeleteDialog.returnValue = '';
  sharedDeleteDialog.showModal();
}, true);

sharedDeleteDialog.addEventListener('close', () => {
  const submitter = pendingSubmitter;
  pendingSubmitter = null;
  const form = submitter?.form;
  if (sharedDeleteDialog.returnValue !== 'confirm' || !form) return;

  const confirmation = document.createElement('input');
  if (!deleteInput.disabled) {
    if (deleteInput.value !== 'delete') return;
    confirmation.type = 'hidden';
    confirmation.name = 'delete_confirmation';
    confirmation.value = deleteInput.value;
    form.append(confirmation);
  }

  confirmedSubmitter = submitter;
  try {
    form.requestSubmit(submitter);
  } finally {
    confirmedSubmitter = null;
    confirmation.remove();
  }
});
