# SnapInsta.fun

Downloader de fotos, vídeos e Reels **públicos** do Instagram, em Laravel.

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan serve   # http://localhost:8000
php artisan test
```

- `app/Services/InstagramService.php` – extrai a mídia via página embed pública (pode quebrar quando o Instagram mudar; ajuste `parseEmbed`).
- `app/Http/Controllers/DownloadController.php` – `/api/extract` e `/api/dl` (proxy só para CDNs do Instagram, `throttle:20,1`).
- `resources/views/home.blade.php` + `public/assets/` – interface (sem build de frontend).

Não suporta contas privadas, stories nem perfis. Use apenas conteúdo a que tem direito.
