const form = document.querySelector('#course-form');
const sections = document.querySelector('#sections');
const data = document.querySelector('#sections-data');
const pendingSection = document.querySelector('#pending-section');
const empty = document.querySelector('#empty-sections');
const addSectionButton = document.querySelector('#add-section');
const sectionTemplate = document.querySelector('#section-template');
const sectionLectures = new WeakMap();

function field(container, name) {
  return container.querySelector('[data-field="' + name + '"]');
}

function addSection(info, pending = false) {
  const section = sectionTemplate.content.firstElementChild.cloneNode(true);
  field(section, 'title').value = info.title;
  sectionLectures.set(section, info.lectures);
  const count = info.lectures.length;
  section.querySelector('.lecture-count').textContent = count + (count === 1 ? ' lecture' : ' lectures');
  const title = field(section, 'title');
  const summary = section.querySelector('summary');
  const updateSummary = () => {
    summary.textContent = title.value.trim() || 'Section';
  };
  title.addEventListener('input', updateSummary);
  updateSummary();
  const removeButton = section.querySelector('.remove-section');
  section.querySelector('.manage-lectures').hidden = pending;
  removeButton.hidden = pending;
  section.querySelector('.confirm-section').hidden = !pending;
  section.classList.toggle('pending-section', pending);
  removeButton.addEventListener('click', () => {
    section.remove();
    empty.hidden = sections.childElementCount > 0;
    addSectionButton.focus();
  });
  sections.append(section);
  empty.hidden = true;
  return section;
}

JSON.parse(data.value).forEach((info, index) => {
  const card = addSection(info, String(index) === pendingSection.value);
  card.id = 'section-' + index;
  card.open = location.hash === '#' + card.id || card.classList.contains('pending-section');
});
addSectionButton.addEventListener('click', () => {
  const card = sections.querySelector('.pending-section') ?? addSection({title: '', lectures: []}, true);
  card.open = true;
  field(card, 'title').focus();
});
form.addEventListener('invalid', event => {
  const card = event.target.closest('details');
  if (card) card.open = true;
}, true);
form.addEventListener('submit', event => {
  const currentSections = Array.from(sections.children);
  pendingSection.value = currentSections.indexOf(sections.querySelector('.pending-section'));
  if (event.submitter?.name === 'manage_section') {
    event.submitter.value = currentSections.indexOf(event.submitter.closest('details'));
  }
  data.value = JSON.stringify(currentSections.map(section => ({
    title: field(section, 'title').value,
    lectures: sectionLectures.get(section)
  })));
});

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
