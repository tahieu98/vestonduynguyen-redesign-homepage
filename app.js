(() => {
  'use strict';

  const one = (selector, root = document) => root.querySelector(selector);
  const all = (selector, root = document) => Array.from(root.querySelectorAll(selector));
  const params = new URLSearchParams(location.search);
  const products = window.dunnioProducts || [];
  const byId = new Map(products.map(item => [item.id, item]));

  // Keep existing links to the old homepage search usable.
  if (document.body.classList.contains('home') && params.get('s')) {
    const results = new URL(one('#finder form').action);
    results.searchParams.set('s', params.get('s'));
    location.replace(results.href);
    return;
  }

  const notice = one('.notice');
  let timeout;
  function notify(message) {
    clearTimeout(timeout);
    notice.hidden = false;
    notice.textContent = message;
    timeout = setTimeout(() => { notice.hidden = true; }, 2600);
  }

  function enableNavigation() {
    const mast = one('.mast');
    const progress = one('.progress');
    const article = one('.reader');
    function onScroll() {
      mast.classList.toggle('scrolled', scrollY > 48);
      if (progress && article) {
        const end = article.getBoundingClientRect().bottom + scrollY - innerHeight;
        progress.style.transform = 'scaleX(' + Math.min(1, scrollY / Math.max(1, end)) + ')';
      }
    }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    all('[data-open]').forEach(button => {
      button.addEventListener('click', () => document.getElementById(button.dataset.open).showModal());
    });
    all('[data-close]').forEach(button => {
      button.addEventListener('click', () => button.closest('dialog').close());
    });
    all('dialog').forEach(dialog => {
      dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
      });
    });
    all('[data-book]').forEach(button => {
      button.addEventListener('click', () => { location.href = document.body.dataset.visit; });
    });
    all('[data-photo-src]').forEach(button => {
      button.addEventListener('click', () => {
        all('.enlarge img, #zoom img').forEach(image => {
          image.removeAttribute('srcset');
          image.src = button.dataset.photoSrc;
        });
      });
    });
    const cities = all('[data-city]');
    cities.forEach(button => {
      button.addEventListener('click', () => {
        cities.forEach(tab => tab.setAttribute('aria-pressed', String(tab === button)));
        all('[data-region]').forEach(item => {
          item.hidden = button.dataset.city !== 'all' && item.dataset.region !== button.dataset.city;
        });
      });
    });
    one('#copy')?.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(location.href);
        notify('Đã sao chép liên kết');
      } catch {
        window.prompt('Sao chép liên kết', location.href);
      }
    });
  }

  // Vietnamese queries may omit tone marks or punctuation in a product code.
  function normalize(value) {
    return value.toLowerCase().normalize('NFD').replace(/\p{M}/gu, '')
      .replace(/đ/g, 'd').replace(/[^\p{L}\p{N}]+/gu, ' ').trim();
  }

  function matcher(query) {
    const term = normalize(query);
    const words = term.split(' ');
    const compact = term.replaceAll(' ', '');
    return (text, code = '') => {
      if (!term) return false;
      const key = normalize(code).replaceAll(' ', '');
      if (key && key.includes(compact)) return true;
      const content = normalize(text + ' ' + code + ' ' + key);
      return words.every(word => content.includes(word));
    };
  }

  function enableCatalogue(form) {
    const grid = one('#grid');
    const cards = all('.piece', grid);
    const order = one('#order');
    const field = one('#query');
    const filters = one('#filters');
    const boxes = all('[name=color]', form);
    const collator = new Intl.Collator('vi', { numeric: true, sensitivity: 'accent' });
    boxes.forEach(box => { box.checked = params.getAll('color').includes(box.value); });
    field.value = (params.get('q') || '').slice(0, field.maxLength);
    if (['az', 'za'].includes(params.get('sap'))) order.value = params.get('sap');

    function render() {
      const colors = boxes.filter(box => box.checked).map(box => box.value);
      const query = field.value.trim();
      const matches = matcher(query);
      const sorted = cards.slice();
      if (order.value !== 'default') {
        const direction = order.value === 'az' ? 1 : -1;
        sorted.sort((a, b) => direction * collator.compare(a.dataset.title, b.dataset.title));
      }
      let total = 0;
      for (const card of sorted) {
        const { color, title } = card.dataset;
        const [category, code] = all('.piece-data span', card);
        const text = [title, category.textContent, color].join(' ');
        card.hidden = (colors.length > 0 && !colors.includes(color))
          || (query !== '' && !matches(text, code.textContent));
        if (!card.hidden) total++;
      }
      grid.replaceChildren(...sorted);
      const count = colors.length + Number(Boolean(query));
      one('#filter-count').textContent = count ? '(' + count + ')' : '';
      one('#amount').textContent = total + ' mẫu';
      one('#empty').hidden = total > 0;
      const url = new URL(location.href);
      for (const key of ['color', 'q', 'sap']) url.searchParams.delete(key);
      colors.forEach(color => url.searchParams.append('color', color));
      if (query) url.searchParams.set('q', query);
      if (order.value !== 'default') url.searchParams.set('sap', order.value);
      if (url.href !== location.href) history.replaceState(null, '', url);
    }
    form.addEventListener('submit', event => {
      event.preventDefault();
      render();
      filters.close();
    });
    form.addEventListener('reset', event => {
      event.preventDefault();
      boxes.forEach(box => { box.checked = false; });
      field.value = '';
      render();
      filters.close();
    });
    one('[data-clear]').addEventListener('click', () => form.reset());
    order.addEventListener('change', render);
    filters.addEventListener('cancel', () => {
      const applied = new URLSearchParams(location.search);
      boxes.forEach(box => { box.checked = applied.getAll('color').includes(box.value); });
      field.value = applied.get('q') || '';
    });
    render();
    const current = one('.categories [aria-current]');
    if (current) current.parentElement.scrollLeft = current.offsetLeft - current.parentElement.offsetLeft;
  }

  function makeCard(item) {
    const template = one(item.id ? '#piece-template' : '#story-template');
    const card = template.content.firstElementChild.cloneNode(true);
    one('a', card).href = item.url;
    one('h3', card).textContent = item.title;
    const img = one('img', card);
    img.sizes = '(max-width: 760px) 45vw, (max-width: 1100px) 30vw, 23vw';
    Object.assign(img, item.image);
    if (item.id) {
      card.dataset.piece = item.id;
      card.classList.toggle('cloth', item.fabric);
      const [category, code] = all('.piece-data span', card);
      category.textContent = item.category;
      code.textContent = item.code;
      const button = one('.save', card);
      button.dataset.save = item.id;
      button.setAttribute('aria-label', 'Lưu mẫu ' + item.title);
    } else {
      one('.piece-data', card).textContent = item.label;
    }
    return card;
  }

  function showSearch() {
    const query = (params.get('s') || params.get('q') || '').trim().slice(0, 140);
    all('.finder input').forEach(input => { input.value = query; });
    if (!query) return;
    document.title = 'Tìm kiếm “' + query + '” – Dunnio Tailor';
    const matches = matcher(query);
    const pieces = products.filter(item => matches(
      [item.title, item.category, item.color, item.fabric ? 'vải' : 'trang phục'].join(' '), item.code
    ));
    const pages = window.dunnioPages.filter(page => matches([page.title, page.label, page.text].join(' ')));
    function showGroup(selector, records) {
      const section = one(selector);
      section.hidden = records.length === 0;
      one('.pieces, .stories', section).replaceChildren(...records.map(makeCard));
    }
    showGroup('#product-results', pieces);
    showGroup('#page-results', pages);
    const total = pieces.length + pages.length;
    one('#no-matches').hidden = total > 0;
    one('#search-status').textContent = total + ' kết quả cho “' + query + '”';
  }


  function enableSavedProducts() {
    const key = 'dunnio.saved';
    const list = one('#saved');
    const count = one('[data-count]');
    let saved = [];

    function sync() {
      try {
        const ids = JSON.parse(localStorage.getItem(key) || '[]');
        saved = Array.from(new Set(ids.map(String))).filter(id =>
          /^\d+$/.test(id) && (!byId.size || byId.has(id))
        ).slice(0, 100);
      } catch {
        saved = [];
      }
      render();
    }

    function render() {
      if (list) {
        const selected = saved.map(id => byId.get(id)).filter(Boolean);
        list.replaceChildren(...selected.map(makeCard));
        one('#none-saved').hidden = selected.length > 0;
        const book = one('#book-saved');
        book.hidden = selected.length === 0;
        book.href = document.body.dataset.visit + '?mau=' + selected.map(item => item.id).join(',');
      }
      all('[data-save]').forEach(button => {
        const active = saved.includes(button.dataset.save);
        button.setAttribute('aria-pressed', String(active));
        button.title = active ? 'Bỏ lưu' : 'Lưu mẫu';
      });
      count.hidden = saved.length === 0;
      count.textContent = saved.length;
      one('.saved-link').setAttribute('aria-label', 'Mẫu đã lưu (' + saved.length + ')');
    }

    document.addEventListener('click', event => {
      const button = event.target.closest('[data-save]');
      if (!button) return;
      const id = button.dataset.save;
      const index = saved.indexOf(id);
      const removing = index !== -1;
      const next = removing ? saved.filter(value => value !== id) : [id, ...saved];
      try {
        localStorage.setItem(key, JSON.stringify(next));
      } catch {
        notify('Vui lòng bật lưu trữ trong trình duyệt để lưu mẫu.');
        return;
      }
      saved = next;
      render();
      if (list) {
        const buttons = all('[data-save]', list);
        (buttons[Math.min(index, buttons.length - 1)] || one('#none-saved a')).focus();
      }
      notify(removing ? 'Đã bỏ lưu mẫu' : 'Đã thêm vào mẫu đã lưu');
    });
    window.addEventListener('storage', event => {
      if (event.key === key || event.key === null) sync();
    });
    window.addEventListener('pageshow', event => {
      if (event.persisted) sync();
    });
    sync();
  }

  function enableVisitPreview(form) {
    const client = one('#visit-client');
    const phone = one('#visit-phone');
    const day = one('#visit-day');
    const studio = one('#visit-studio');
    const preview = one('#visit-preview');
    const items = Array.from(new Set((params.get('mau') || '').split(',')))
      .map(id => byId.get(id)).filter(Boolean);
    if (items.length) {
      one('#visit-items').hidden = false;
      one('#visit-selection').value = items.map(item => item.title + ' · ' + item.code).join(', ');
    }
    if (all('option', studio).some(option => option.value === params.get('studio'))) {
      studio.value = params.get('studio');
    }
    function setToday() {
      const now = new Date();
      day.min = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    }
    setToday();
    day.addEventListener('focus', setToday);
    form.addEventListener('input', () => {
      client.setCustomValidity('');
      phone.setCustomValidity('');
      preview.hidden = true;
    });
    form.addEventListener('submit', event => {
      event.preventDefault();
      setToday();
      client.setCustomValidity(client.value.trim() ? '' : 'Vui lòng nhập họ tên.');
      const number = phone.value.replace(/\s/g, '');
      phone.setCustomValidity(/^\+?\d{9,15}$/.test(number) ? '' : 'Vui lòng nhập từ 9 đến 15 chữ số.');
      if (!form.reportValidity()) return;
      const place = studio.value === '0' ? 'Chưa chọn showroom' : studio.selectedOptions[0].text;
      const date = day.value ? day.value.split('-').reverse().join('/') : 'Chưa chọn ngày';
      const lines = [client.value.trim() + ' · ' + phone.value.trim(), place, date];
      if (items.length) lines.push('Mẫu quan tâm · ' + items.map(item => item.code).join(', '));
      const message = one('#visit-message').value.trim();
      if (message) lines.push(message);
      one('#visit-summary').textContent = lines.join('\n');
      preview.hidden = false;
      preview.focus();
    });
    // The inputs have no submission names. Enable the preview only after attaching its handler.
    one('[type=submit]', form).disabled = false;
  }

  enableNavigation();
  if (one('#filter-form')) enableCatalogue(one('#filter-form'));
  if (one('#search-status')) showSearch();
  if (one('#visit-form')) enableVisitPreview(one('#visit-form'));
  enableSavedProducts();
})();

