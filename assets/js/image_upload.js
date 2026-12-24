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
  const source = uploadPreview || currentThumbnail;
  if (source) {
    preview.src = source;
  } else {
    preview.removeAttribute('src');
  }
  preview.classList.toggle('d-none', !source);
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
