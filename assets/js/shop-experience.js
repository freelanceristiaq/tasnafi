(function () {
  'use strict';

  var panel = document.getElementById('tasnafi-filter-panel');
  if (!panel) return;

  var toggle = document.querySelector('.tasnafi-filter-toggle');
  var close = panel.querySelector('.tasnafi-filter-close');
  var backdrop = document.querySelector('.tasnafi-filter-backdrop');
  var busy = false;
  var filterNames = ['tasnafi_min_price', 'tasnafi_max_price', 'tasnafi_on_sale', 'tasnafi_stock'];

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
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closePanel();
  });

  function getArchiveNodes(doc) {
    return {
      products: doc.querySelector('body.woocommerce-shop ul.products, body.post-type-archive-product ul.products, body.tax-product_cat ul.products, body.tax-product_tag ul.products'),
      count: doc.querySelector('.woocommerce-result-count'),
      pagination: doc.querySelector('.woocommerce-pagination'),
      ordering: doc.querySelector('.woocommerce-ordering select.orderby')
    };
  }

  function getCurrentNodes() {
    return getArchiveNodes(document);
  }

  function setLoading(state) {
    var nodes = getCurrentNodes();
    [nodes.products, nodes.count, nodes.pagination].forEach(function (node) {
      if (!node) return;
      node.classList.toggle('tasnafi-ajax-loading', state);
      if (state) node.setAttribute('aria-busy', 'true');
      else node.removeAttribute('aria-busy');
    });
    panel.classList.toggle('tasnafi-filter-loading', state);
    var apply = panel.querySelector('.tasnafi-filter-apply');
    if (apply) apply.disabled = state;
  }

  function updateFilterForm(url) {
    var next = new URL(url, window.location.href);
    filterNames.forEach(function (name) {
      var field = panel.elements[name];
      if (!field) return;
      if (field.type === 'checkbox') field.checked = next.searchParams.get(name) === '1';
      else field.value = next.searchParams.get(name) || '';
    });
  }

  function replaceNode(selector, newNode) {
    var oldNode = document.querySelector(selector);
    if (oldNode && newNode) oldNode.replaceWith(newNode);
    else if (oldNode && !newNode) oldNode.remove();
    else if (!oldNode && newNode) {
      var products = document.querySelector('body.woocommerce-shop ul.products, body.post-type-archive-product ul.products, body.tax-product_cat ul.products, body.tax-product_tag ul.products');
      if (products && selector === '.woocommerce-pagination') products.insertAdjacentElement('afterend', newNode);
    }
  }

  function loadArchive(url, options) {
    options = options || {};
    if (busy) return Promise.resolve(false);
    busy = true;
    setLoading(true);

    return fetch(url, {
      method: 'GET',
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(function (response) {
      if (!response.ok) throw new Error('Shop request failed');
      return response.text();
    }).then(function (html) {
      var doc = new DOMParser().parseFromString(html, 'text/html');
      var incoming = getArchiveNodes(doc);
      if (!incoming.products) throw new Error('Product grid not found in response');

      var current = getCurrentNodes();
      if (current.products) current.products.replaceWith(incoming.products);
      if (current.count && incoming.count) current.count.replaceWith(incoming.count);
      else if (current.count && !incoming.count) current.count.remove();
      else if (!current.count && incoming.count && incoming.products) incoming.products.insertAdjacentElement('beforebegin', incoming.count);

      replaceNode('.woocommerce-pagination', incoming.pagination);

      var currentOrder = document.querySelector('.woocommerce-ordering select.orderby');
      if (currentOrder && incoming.ordering) currentOrder.value = incoming.ordering.value;
      updateFilterForm(url);

      if (options.push !== false) window.history.pushState({ tasnafiShop: true }, '', url);
      closePanel();
      return true;
    }).catch(function () {
      if (options.fallback !== false) window.location.assign(url);
      return false;
    }).finally(function () {
      busy = false;
      setLoading(false);
    });
  }

  panel.addEventListener('submit', function (event) {
    event.preventDefault();
    var url = new URL(panel.getAttribute('action') || window.location.href, window.location.href);
    var current = new URL(window.location.href);
    current.searchParams.forEach(function (value, key) {
      if (!filterNames.includes(key) && key !== 'paged') url.searchParams.set(key, value);
    });
    filterNames.forEach(function (name) { url.searchParams.delete(name); });
    new FormData(panel).forEach(function (value, key) {
      if (value !== '') url.searchParams.set(key, value);
    });
    url.searchParams.delete('paged');
    loadArchive(url.toString());
  });

  document.addEventListener('change', function (event) {
    if (!event.target.matches('.woocommerce-ordering select.orderby')) return;
    event.preventDefault();
    event.stopPropagation();
    var url = new URL(window.location.href);
    url.searchParams.set('orderby', event.target.value);
    url.searchParams.delete('paged');
    loadArchive(url.toString());
  }, true);

  document.addEventListener('click', function (event) {
    var link = event.target.closest('.woocommerce-pagination a');
    if (!link || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    loadArchive(link.href);
  });

  window.addEventListener('popstate', function () {
    loadArchive(window.location.href, { push: false, fallback: false });
  });
})();
