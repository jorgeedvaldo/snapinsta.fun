// Interactive tools inside the guides. Everything runs in the browser; nothing is uploaded.
(() => {
  const byId = (id) => document.getElementById(id);

  const resizer = byId('resizer');
  if (resizer) {
    const file = byId('rs-file'), format = byId('rs-format'), fit = byId('rs-fit'), position = byId('rs-position');
    const canvas = byId('rs-canvas'), output = byId('rs-output'), message = byId('rs-message');
    let photo = null, name = 'photo';

    const draw = () => {
      if (!photo) return;
      const [width, height] = format.value.split('x').map(Number);
      const crop = fit.value === 'crop';
      const scale = (crop ? Math.max : Math.min)(width / photo.width, height / photo.height);
      const w = photo.width * scale, h = photo.height * scale;
      const shift = crop ? position.value / 100 : 0.5;
      canvas.width = width; canvas.height = height;
      const context = canvas.getContext('2d');
      context.imageSmoothingQuality = 'high';
      context.fillStyle = '#fff';
      context.fillRect(0, 0, width, height);
      context.drawImage(photo, (width - w) * shift, (height - h) * shift, w, h);
      byId('rs-position-group').hidden = !crop;
      message.textContent = scale > 1 ? resizer.dataset.small : '';
      output.hidden = false;
    };

    file.addEventListener('change', async () => {
      if (!file.files[0]) return;
      try {
        photo = await createImageBitmap(file.files[0], { imageOrientation: 'from-image' });
        name = file.files[0].name.replace(/\.[^.]+$/, '');
        draw();
      } catch {
        photo = null; output.hidden = true; message.textContent = resizer.dataset.error;
      }
    });
    [format, fit].forEach((el) => el.addEventListener('change', draw));
    position.addEventListener('input', draw);

    byId('rs-save').addEventListener('click', () => canvas.toBlob((blob) => {
      const link = document.createElement('a');
      link.href = URL.createObjectURL(blob);
      link.download = `${name}-${format.value}.jpg`;
      link.click();
      setTimeout(() => URL.revokeObjectURL(link.href), 1000);
    }, 'image/jpeg', 0.9));
  }

  const text = byId('cc-text');
  if (text) {
    const count = () => {
      const value = text.value, characters = [...value];
      byId('cc-chars').textContent = characters.length;
      byId('cc-words').textContent = (value.match(/\S+/g) || []).length;
      byId('cc-hashtags').textContent = (value.match(/#[\p{L}\p{N}_]+/gu) || []).length;
      byId('cc-mentions').textContent = (value.match(/(?<![\p{L}\p{N}_.])@[\w.]+/gu) || []).length;
      byId('cc-preview').textContent = characters.slice(0, 125).join('') + (characters.length > 125 ? '…' : '');
      byId('cc-over').textContent = characters.length > 2200 ? byId('cc-over').dataset.text : '';
    };
    text.addEventListener('input', count);
    count();
  }
})();
