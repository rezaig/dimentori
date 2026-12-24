const price = document.querySelector('#course-price');
const freeCourse = document.querySelector('#free-course');
price.required = !freeCourse.checked;
freeCourse.addEventListener('change', () => {
  price.required = !freeCourse.checked;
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
