# SnapInsta.fun

Downloader de fotos, vídeos e Reels **públicos** do Instagram, em Laravel.

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan serve   # http://localhost:8000
php artisan test
```

- `app/Services/InstagramService.php` – valida o link e tenta os fornecedores de `config/instagram.php` por ordem (`INSTAGRAM_PROVIDERS`).
- `app/Services/Instagram/DownloadgramProvider.php` – usa o endpoint público do downloadgram.org (serviço de terceiros: pode mudar ou bloquear a qualquer momento).
- `app/Services/Instagram/EmbedProvider.php` – página embed do Instagram (só funciona a partir de IPs residenciais).
- `app/Http/Controllers/DownloadController.php` – `/api/extract` e `/api/dl` (proxy só para CDNs do Instagram, `throttle:20,1`).
- `resources/views/home.blade.php` + `public/assets/` – interface (sem build de frontend).

Não suporta contas privadas, stories nem perfis. Use apenas conteúdo a que tem direito.

## Idiomas

21 idiomas em `lang/{slug}.json` (pt, en, vi, ar, cs, de, es, fr, hi, id, it, ja, ko, pl, ro, ru, th, tr, uk, zh-cn, zh-tw), servidos em `/{slug}`.
`/` redireciona pelo `Accept-Language`. Para adicionar um idioma: crie o JSON e registe-o em `config/locales.php`.

## Páginas SEO

Cada ferramenta tem página própria em `/{idioma}/{slug}` (`config/pages.php`):

| Ferramenta | pt | en |
|---|---|---|
| Vídeos | `/pt/baixar-videos-instagram` | `/en/instagram-video-downloader` |
| Fotos | `/pt/baixar-fotos-instagram` | `/en/instagram-photo-downloader` |
| Reels | `/pt/baixar-reels-instagram` | `/en/instagram-reels-downloader` |
| Stories | `/pt/baixar-stories-instagram` | `/en/instagram-story-downloader` |
| Perfis | `/pt/baixar-perfil-instagram` | `/en/instagram-profile-downloader` |

Conteúdo em `lang/{pt,en}/pages.php`. Idiomas sem conteúdo traduzido usam o inglês com `noindex`; para ativar um idioma crie `lang/{xx}/pages.php`, adicione o slug em `config/pages.php` e o código em `content_locales`.
Inclui JSON-LD (FAQPage, HowTo, BreadcrumbList, WebApplication) e `hreflang`.

## Sitemaps

- `/sitemap_index.xml` – índice (estilo Yoast/Rank Math) com um sitemap por idioma; `/sitemap.xml` redireciona (301) para ele.
- `/sitemap-{idioma}.xml` – home + páginas de ferramentas (só idiomas com conteúdo), com `lastmod` e alternativas `hreflang`.
- `/{idioma}/sitemap` – mapa do site em HTML para visitantes (link no rodapé).
- `/robots.txt` aponta para o índice.

## Idioma automático em `/`

`LocaleResolver` escolhe: cookie `lang` (idioma já visitado) → país (cabeçalhos `CF-IPCountry`, `CloudFront-Viewer-Country`, `X-Vercel-IP-Country`, …) → `Accept-Language` → `pt`. Mapa país→idioma em `config/geo.php`. A resposta é um 302 com `Vary`.
