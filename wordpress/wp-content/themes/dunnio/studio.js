(() => {
  'use strict';
  const one = (selector, node = document) => node.querySelector(selector);
  const all = (selector, node = document) => [...node.querySelectorAll(selector)];
  const params = new URLSearchParams(location.search);
  const mast = one('.mast');
  const bar = one('.progress');
  const onScroll = () => {
    mast.classList.toggle('scrolled', scrollY > 48);
    if (bar) bar.style.transform = 'scaleX(' + Math.min(1,scrollY / Math.max(1,one('.reader').getBoundingClientRect().bottom+scrollY-innerHeight)) + ')';
  };
  onScroll();
  addEventListener('scroll', onScroll, { passive: true });
  all('[data-open]').forEach(btn => btn.onclick = () => document.getElementById(btn.dataset.open).showModal());
  all('[data-close]').forEach(btn => btn.onclick = () => btn.closest('dialog').close());
  all('dialog').forEach(dialog => dialog.addEventListener('click', event => {
    if (event.target === dialog) dialog.close();
  }));
  all('[data-book]').forEach(btn => btn.onclick = () => location.href = document.body.dataset.visit);
  const alertBox = one('.notice');
  let timer;
  function notify(message) {
    clearTimeout(timer);
    alertBox.hidden = false;
    alertBox.textContent = message;
    timer = setTimeout(() => alertBox.hidden = true, 2300);
  }
  const key = 'dunnio.saved';
  let saved = [];
  try {saved = JSON.parse(localStorage.getItem(key) || '[]').filter(v => /^\d+$/.test(v));} catch {}
  const savedPage = one('#saved');
  function reflect() {
    all('[data-save]').forEach(btn => {
      const active = saved.includes(btn.dataset.save);
      btn.setAttribute('aria-pressed',String(active));
      btn.title = active ? 'Bỏ lưu' : 'Lưu mẫu';
      if (savedPage) btn.closest('.piece').hidden = !active;
    });
    one('[data-count]').hidden = !saved.length;
    one('[data-count]').textContent = saved.length;
    one('.saved-link').href = one('.saved-link').pathname + (saved.length ? '?ids='+saved.join(',') : '');
    if (savedPage) {
      const visible = all('[data-piece]:not([hidden])',savedPage).map(item => item.dataset.piece);
      one('#none-saved').hidden = visible.length>0;
      one('#book-saved').hidden = !visible.length;
      one('#book-saved').href = document.body.dataset.visit+'?mau='+visible.join(',');
      history.replaceState(null,'',one('.saved-link').href);
    }
  }
  if (savedPage && saved.length && saved.join(',') !== params.get('ids')) {
    location.replace(location.pathname + '?ids='+saved.join(','));
  }
  reflect();
  all('[data-save]').forEach(btn => btn.onclick = () => {
    const id = btn.dataset.save;
    const removing = saved.includes(id);
    const next = removing ? saved.filter(v => v !== id) : [id,...saved];
    if (next.length>100) return notify('Đã lưu tối đa 100 mẫu.');
    try {localStorage.setItem(key,JSON.stringify(next));}
    catch {return notify('Vui lòng bật lưu trữ trong trình duyệt.');}
    saved = next;
    reflect();
    notify(removing ? 'Đã bỏ lưu mẫu' : 'Đã thêm vào mẫu đã lưu');
  });
  addEventListener('pageshow',e=>{ if(e.persisted) location.reload(); });
  all('[data-photo-src]').forEach(btn => btn.onclick = () => {
    all('.enlarge img, #zoom img').forEach(img=>{
      img.removeAttribute('srcset');
      img.src = btn.dataset.photoSrc;
    });
  });
  const form = one('#filter-form');
  if (form) {
    const grid = one('#grid');
    const cards = all('.piece',grid);
    const order = one('#order');
    const normalize = text => text.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/đ/g,'d');
    function update() {
      const colors = new FormData(form).getAll('color');
      const term = one('#query').value.trim();
      const filtered = colors.length + Number(!!term);
      const url = new URL(location.href);
      url.searchParams.delete('color');
      colors.forEach(col=>url.searchParams.append('color',col));
      if (term) url.searchParams.set('q',term); else url.searchParams.delete('q');
      if (order.value!=='default') url.searchParams.set('sap',order.value); else url.searchParams.delete('sap');
      history.replaceState(null,'',url);
      const list = [...cards];
      if (order.value!=='default') list.sort((a,b)=>a.dataset.title.localeCompare(b.dataset.title,'vi')*(order.value==='az'?1:-1));
      let total = 0;
      for (const item of list) {
        item.hidden = !!((colors.length && !colors.includes(item.dataset.color)) || (term && !normalize(item.textContent).includes(normalize(term))));
        if (!item.hidden) total++;
        grid.append(item);
      }
      one('#amount').textContent = total+' mẫu';
      one('#filter-count').textContent = filtered?'('+filtered+')':'';
      one('#empty').hidden = total!==0;
    }
    all('input[name=color]',form).forEach(box => box.checked = params.getAll('color').includes(box.value));
    one('#query').value = params.get('q') || '';
    if (['az','za'].includes(params.get('sap'))) order.value = params.get('sap');
    order.onchange = update;
    form.onsubmit = event => { event.preventDefault(); update(); one('#filters').close(); };
    form.onreset = () => setTimeout(()=>{update();one('#filters').close();},0);
    one('[data-clear]').onclick = () => form.reset();
    update();
    one('.categories [aria-current]')?.scrollIntoView({block:'nearest',inline:'nearest',behavior:'instant'});
    if (!location.hash) scrollTo({top:0,behavior:'instant'});
  }
  all('[data-city]').forEach(tab => tab.onclick=()=>{
    all('[data-city]').forEach(t=>t.setAttribute('aria-pressed',String(t===tab)));
    all('[data-region]').forEach(el=>el.hidden=tab.dataset.city!=='all' && el.dataset.region!==tab.dataset.city);
  });
  if(one('#copy')) one('#copy').onclick=async()=>{
    try {await navigator.clipboard.writeText(location.href);notify('Đã sao chép liên kết');}
    catch {window.prompt('Sao chép liên kết', location.href);}
  };
})();
