'use strict';
// Extracts downloadable media from a PUBLIC Instagram post/reel URL.
// Uses the public embed page. Instagram changes this often; adjust here if it breaks.

const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36';

function parseShortcode(input) {
  let u;
  try { u = new URL(String(input).trim()); } catch { return null; }
  if (!/(^|\.)instagram\.com$/i.test(u.hostname)) return null;
  const m = u.pathname.match(/\/(?:p|reels?|tv)\/([A-Za-z0-9_-]{5,20})/);
  return m ? m[1] : null;
}

const unescapeJson = (s) => { try { return JSON.parse('"' + s + '"'); } catch { return s; } };
const unescapeHtml = (s) => s.replace(/&amp;/g, '&').replace(/&quot;/g, '"').replace(/&#039;|&#x27;/g, "'").replace(/&lt;/g, '<').replace(/&gt;/g, '>');

function parseEmbed(html) {
  const items = [];
  const seen = new Set();
  const add = (type, url) => { if (url && !seen.has(url)) { seen.add(url); items.push({ type, url }); } };

  // Videos
  for (const m of html.matchAll(/"video_url"\s*:\s*"([^"]+)"/g)) add('video', unescapeJson(m[1]));
  const vtag = html.match(/<video[^>]+src="([^"]+)"/i);
  if (vtag) add('video', unescapeHtml(vtag[1]));

  // Images (cover for videos, or photo posts)
  const thumbs = [];
  for (const m of html.matchAll(/class="[^"]*EmbeddedMediaImage[^"]*"[^>]*src="([^"]+)"/g)) thumbs.push(unescapeHtml(m[1]));
  for (const m of html.matchAll(/"display_url"\s*:\s*"([^"]+)"/g)) thumbs.push(unescapeJson(m[1]));
  const hasVideo = items.length > 0;
  if (!hasVideo) thumbs.forEach((u) => add('image', u));

  const thumb = thumbs[0] || null;
  const cap = html.match(/class="Caption"[\s\S]*?<\/a>([\s\S]*?)<div class="CaptionComments"/);
  const caption = cap ? unescapeHtml(cap[1].replace(/<[^>]+>/g, ' ')).replace(/\s+/g, ' ').trim() : '';
  return { items, thumb, caption };
}

async function extract(url) {
  const code = parseShortcode(url);
  if (!code) throw Object.assign(new Error('URL inválido. Cole o link de um post, reel ou vídeo público do Instagram.'), { status: 400 });
  const res = await fetch(`https://www.instagram.com/p/${code}/embed/captioned/`, {
    headers: { 'user-agent': UA, 'accept-language': 'en-US,en;q=0.9' },
    redirect: 'follow',
  });
  if (res.status === 404) throw Object.assign(new Error('Post não encontrado ou privado.'), { status: 404 });
  if (!res.ok) throw Object.assign(new Error('O Instagram recusou o pedido. Tente novamente mais tarde.'), { status: 502 });
  const result = parseEmbed(await res.text());
  if (!result.items.length) throw Object.assign(new Error('Não foi possível obter a mídia. O post pode ser privado ou o formato mudou.'), { status: 422 });
  return { code, ...result };
}

// Only allow proxying from Instagram/Facebook CDNs (prevents SSRF / open proxy).
function isAllowedCdn(u) {
  try {
    const x = new URL(u);
    return x.protocol === 'https:' && /(^|\.)(cdninstagram\.com|fbcdn\.net)$/i.test(x.hostname);
  } catch { return false; }
}

module.exports = { extract, parseShortcode, parseEmbed, isAllowedCdn, UA };
