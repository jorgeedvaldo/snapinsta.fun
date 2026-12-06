# SnapInsta.fun

Downloader de fotos, vídeos e Reels **públicos** do Instagram. Zero dependências (Node ≥ 18).

```bash
npm start      # http://localhost:3000
npm test
```

- `extract.js` – obtém a mídia via página embed pública (pode quebrar quando o Instagram mudar; ajuste aqui).
- `server.js` – API `/api/extract` e `/api/dl` (proxy só para CDNs do Instagram, com rate limit) + ficheiros estáticos.
- `public/` – interface.

Não suporta contas privadas, stories nem perfis. Use apenas conteúdo a que tem direito.
