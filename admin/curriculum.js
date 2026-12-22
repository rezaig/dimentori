const addSection = document.querySelector('#add-section');
const newSection = document.querySelector('#new-section');
const newForm = newSection.querySelector('form');

addSection.addEventListener('click', () => {
  newSection.hidden = false;
  newSection.open = true;
  newForm.elements.title.focus();
});

document.querySelector('#cancel-section').addEventListener('click', () => {
  newForm.elements.title.value = '';
  newSection.hidden = true;
  newSection.open = false;
  addSection.focus();
});

const savedSection = document.getElementById(location.hash.slice(1));
if (savedSection?.matches('details.admin-section') && !savedSection.hidden) {
  savedSection.open = true;
}
