const $ = (id) => document.getElementById(id);
const form = $('form'), msg = $('msg'), result = $('result'), go = $('go');

$('paste').onclick = async () => {
  try { $('url').value = await navigator.clipboard.readText(); } catch { msg.textContent = form.dataset.clip; }
};

form.onsubmit = async (e) => {
  e.preventDefault();
  msg.textContent = form.dataset.searching; result.innerHTML = ''; go.disabled = true;
  try {
    const r = await fetch(form.dataset.extract + '?lang=' + form.dataset.lang + '&url=' + encodeURIComponent($('url').value), { headers: { Accept: 'application/json' } });
    const d = await r.json();
    if (!r.ok) throw new Error(d.error || (d.errors && Object.values(d.errors)[0][0]) || 'Erro');
    msg.textContent = '';
    d.items.forEach((it, i) => {
      const col = document.createElement('div'); col.className = 'col-sm-6';
      const card = document.createElement('div'); card.className = 'thumbnail';
      const media = document.createElement(it.type === 'video' ? 'video' : 'img');
      media.src = it.url; media.referrerPolicy = 'no-referrer';
      if (it.type === 'video') { media.controls = true; media.poster = d.thumb || ''; media.preload = 'none'; }
      const a = document.createElement('a'); a.className = 'btn btn-success btn-block';
      a.href = form.dataset.dl + '?name=' + encodeURIComponent(d.code + '-' + (i + 1)) + '&url=' + encodeURIComponent(it.url);
      a.textContent = it.type === 'video' ? form.dataset.video : form.dataset.photo;
      card.append(media, a); col.append(card); result.append(col);
    });
  } catch (err) { msg.textContent = err.message; }
  go.disabled = false;
};
