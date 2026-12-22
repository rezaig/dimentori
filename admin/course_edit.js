const price = document.querySelector('#course-price');
const freeCourse = document.querySelector('#free-course');
price.required = !freeCourse.checked;
freeCourse.addEventListener('change', () => {
  price.required = !freeCourse.checked;
});

const upload = document.querySelector('#thumbnail-upload');
const dropzone = document.querySelector('#thumbnail-dropzone');
const filename = document.querySelector('#thumbnail-filename');
const preview = document.querySelector('#image-preview');
const currentThumbnail = preview.getAttribute('src');
let uploadPreview;

function updateThumbnailPreview() {
  if (uploadPreview) URL.revokeObjectURL(uploadPreview);
  const file = upload.files[0];
  uploadPreview = file ? URL.createObjectURL(file) : null;
  preview.src = uploadPreview || currentThumbnail;
  filename.textContent = file?.name ?? '';
  filename.hidden = !file;
}

upload.addEventListener('change', updateThumbnailPreview);
dropzone.addEventListener('dragover', event => {
  if (!event.dataTransfer.types.includes('Files')) return;
  event.preventDefault();
  dropzone.classList.add('is-dragging');
});
dropzone.addEventListener('dragleave', event => {
  if (!dropzone.contains(event.relatedTarget)) dropzone.classList.remove('is-dragging');
});
dropzone.addEventListener('drop', event => {
  event.preventDefault();
  dropzone.classList.remove('is-dragging');
  const file = event.dataTransfer.files[0];
  if (!file) return;
  const selection = new DataTransfer();
  selection.items.add(file);
  upload.files = selection.files;
  updateThumbnailPreview();
});

const deleteDialog = document.querySelector('#delete-course-dialog');
if (deleteDialog) {
  const confirmation = deleteDialog.querySelector('#delete-confirmation');
  const confirmButton = deleteDialog.querySelector('button[name="delete"]');

  document.querySelector('#open-delete-course').addEventListener('click', () => {
    confirmation.value = '';
    confirmButton.disabled = true;
    deleteDialog.showModal();
  });
  document.querySelector('#cancel-delete-course').addEventListener('click', () => deleteDialog.close());
  confirmation.addEventListener('input', () => {
    confirmButton.disabled = confirmation.value !== 'delete';
  });
}
