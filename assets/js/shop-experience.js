(function () {
  'use strict';
  var panel = document.getElementById('tasnafi-filter-panel');
  if (!panel) return;
  var toggle = document.querySelector('.tasnafi-filter-toggle');
  var close = panel.querySelector('.tasnafi-filter-close');
  var backdrop = document.querySelector('.tasnafi-filter-backdrop');
  function openPanel() {
    panel.classList.add('is-open');
    if (backdrop) backdrop.hidden = false;
    if (toggle) toggle.setAttribute('aria-expanded', 'true');
    document.body.classList.add('tasnafi-filter-lock');
  }
  function closePanel() {
    panel.classList.remove('is-open');
    if (backdrop) backdrop.hidden = true;
    if (toggle) toggle.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('tasnafi-filter-lock');
  }
  if (toggle) toggle.addEventListener('click', openPanel);
  if (close) close.addEventListener('click', closePanel);
  if (backdrop) backdrop.addEventListener('click', closePanel);
  document.addEventListener('keydown', function (event) { if (event.key === 'Escape') closePanel(); });
})();
