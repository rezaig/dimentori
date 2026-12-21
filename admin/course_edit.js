const form = document.querySelector('#course-form');
const sections = document.querySelector('#sections');
const data = document.querySelector('#sections-data');
const empty = document.querySelector('#empty-sections');
const addSectionButton = document.querySelector('#add-section');
const sectionTemplate = document.querySelector('#section-template');
const lectureTemplate = document.querySelector('#lecture-template');

function field(container, name) {
  return container.querySelector('[data-field="' + name + '"]');
}

function addLecture(section, lecture = {title: '', type: 'video', content: ''}) {
  const row = lectureTemplate.content.firstElementChild.cloneNode(true);
  for (const name of ['title', 'type', 'content']) {
    field(row, name).value = lecture[name];
  }
  row.querySelector('.remove-lecture').addEventListener('click', () => {
    row.remove();
    section.querySelector('.add-lecture').focus();
  });
  section.querySelector('.lectures').append(row);
  return row;
}

function addSection(info = {title: '', lectures: []}) {
  const section = sectionTemplate.content.firstElementChild.cloneNode(true);
  field(section, 'title').value = info.title;
  info.lectures.forEach(lecture => addLecture(section, lecture));
  section.querySelector('.add-lecture').addEventListener('click', () => {
    field(addLecture(section), 'title').focus();
  });
  section.querySelector('.remove-section').addEventListener('click', () => {
    section.remove();
    empty.hidden = sections.childElementCount > 0;
    addSectionButton.focus();
  });
  sections.append(section);
  empty.hidden = true;
  return section;
}

JSON.parse(data.value).forEach(addSection);
addSectionButton.addEventListener('click', () => field(addSection(), 'title').focus());
form.addEventListener('submit', () => {
  data.value = JSON.stringify(Array.from(sections.children, section => ({
    title: field(section, 'title').value,
    lectures: Array.from(section.querySelector('.lectures').children, lecture => ({
      title: field(lecture, 'title').value,
      type: field(lecture, 'type').value,
      content: field(lecture, 'content').value
    }))
  })));
});

const pricing = document.querySelector('#pricing');
const priceField = document.querySelector('#price-field');
function updatePriceField() {
  const paid = pricing.value === 'Paid';
  priceField.hidden = !paid;
  priceField.querySelector('input').disabled = !paid;
  priceField.querySelector('input').required = paid;
}
pricing.addEventListener('change', updatePriceField);
updatePriceField();

const image = document.querySelector('#course-image');
image.addEventListener('change', () => {
  document.querySelector('#image-preview').src = '../assets/img/' + image.value;
});
