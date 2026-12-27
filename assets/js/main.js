document.querySelector('#plan-summary')?.addEventListener('show.bs.modal', event => {
  const plan = document.querySelector('.subscription-plan input:checked').closest('label');
  event.currentTarget.querySelector('[data-plan-details]').textContent = plan.dataset.summary;
});
