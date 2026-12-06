'use strict';
const http = require('http');
const fs = require('fs');
const path = require('path');
const { Readable } = require('stream');
const { extract, isAllowedCdn, UA } = require('./extract');

const PORT = process.env.PORT || 3000;
const PUBLIC = path.join(__dirname, 'public');
const TYPES = { '.html': 'text/html; charset=utf-8', '.css': 'text/css', '.js': 'text/javascript', '.svg': 'image/svg+xml', '.ico': 'image/x-icon' };

// naive per-IP rate limit: 20 requests / minute
const hits = new Map();
function limited(ip) {
  const now = Date.now();
  const arr = (hits.get(ip) || []).filter((t) => now - t < 60000);
  arr.push(now); hits.set(ip, arr);
  return arr.length > 20;
}
setInterval(() => { const n = Date.now(); for (const [k, v] of hits) if (!v.some((t) => n - t < 60000)) hits.delete(k); }, 60000).unref();

const json = (res, code, obj) => { res.writeHead(code, { 'content-type': 'application/json' }); res.end(JSON.stringify(obj)); };

http.createServer(async (req, res) => {
  const u = new URL(req.url, 'http://x');
  const ip = req.headers['x-forwarded-for']?.split(',')[0].trim() || req.socket.remoteAddress;
  try {
    if (u.pathname === '/api/extract') {
      if (limited(ip)) return json(res, 429, { error: 'Muitos pedidos. Aguarde um minuto.' });
      const data = await extract(u.searchParams.get('url') || '');
      return json(res, 200, data);
    }
    if (u.pathname === '/api/dl') {
      if (limited(ip)) return json(res, 429, { error: 'Muitos pedidos.' });
      const target = u.searchParams.get('url');
      if (!isAllowedCdn(target)) return json(res, 400, { error: 'URL não permitido.' });
      const up = await fetch(target, { headers: { 'user-agent': UA } });
      if (!up.ok) return json(res, 502, { error: 'Falha ao baixar.' });
      const type = up.headers.get('content-type') || 'application/octet-stream';
      const ext = type.includes('video') ? 'mp4' : 'jpg';
      const name = (u.searchParams.get('name') || 'snapinsta').replace(/[^\w-]/g, '').slice(0, 40) || 'snapinsta';
      res.writeHead(200, { 'content-type': type, 'content-disposition': `attachment; filename="${name}.${ext}"` });
      return Readable.fromWeb(up.body).pipe(res);
    }
    // static files
    let p = u.pathname === '/' ? '/index.html' : u.pathname;
    const file = path.join(PUBLIC, path.normalize(p));
    if (!file.startsWith(PUBLIC) || !fs.existsSync(file) || fs.statSync(file).isDirectory()) { res.writeHead(404); return res.end('Not found'); }
    res.writeHead(200, { 'content-type': TYPES[path.extname(file)] || 'application/octet-stream' });
    fs.createReadStream(file).pipe(res);
  } catch (e) {
    if (!res.headersSent) json(res, e.status || 500, { error: e.status ? e.message : 'Erro interno.' });
    else res.end();
  }
}).listen(PORT, () => console.log(`snapinsta.fun a correr em http://localhost:${PORT}`));
