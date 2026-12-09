document.addEventListener('click', function (e) {
  const toggle = e.target.closest('[data-toggle-sidebar]');
  if (toggle) document.getElementById('sidebar')?.classList.toggle('open');

  const open = e.target.closest('[data-open-modal]');
  if (open) {
    const modal = document.getElementById(open.getAttribute('data-open-modal'));
    if (modal) modal.classList.add('show');
  }
  const close = e.target.closest('[data-close-modal]');
  if (close) close.closest('.modal')?.classList.remove('show');
  if (e.target.classList.contains('modal')) e.target.classList.remove('show');
});
