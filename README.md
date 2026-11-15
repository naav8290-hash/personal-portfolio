# Portofolio Vina Nuraini

Website portofolio pribadi **Vina Nuraini**, pelajar Rekayasa Perangkat Lunak (RPL) di SMKN 3 Banjar. Satu halaman berisi profil, proses belajar, keahlian, galeri proyek, dan kanal kontak.

Situs ini **sepenuhnya statis saat dipublikasikan**. Laravel dipakai sebagai sumber konten dan mesin render, lalu hasilnya diekspor ke folder `dist/` untuk diunggah ke Cloudflare Pages. Tidak ada PHP, database, atau server yang perlu menyala di produksi.

## Teknologi

| Lapisan | Teknologi |
| --- | --- |
| Sumber konten & render | PHP 8.3, Laravel 13, Blade |
| Tampilan | CSS kustom berlapis (`tokens` → `base` → `layout` → `editorial`), JavaScript vanilla |
| Tipografi | Fraunces (display), Manrope (body), JetBrains Mono (label) |
| Aset | CSS/JS statis di `public/assets`, gambar WebP responsif |
| Ekspor & hosting | Perintah `portfolio:export`, Cloudflare Pages, Wrangler |
| Pengujian | PHPUnit 12 |

## Fitur

- Halaman satu layar penuh dengan navigasi anchor, rail indeks seksi, dan penanda seksi aktif.
- Bahasa visual *lembar specimen*: grid, crop mark, folio seksi, label mono, stempel arsip, dan tipografi variabel Fraunces.
- Galeri proyek dengan dialog detail (`<dialog>`) aksesibel; rasio media mengikuti foto asli.
- Menu seluler ringkas dengan focus trap, `inert`, dan dukungan keyboard.
- Formulir kontak yang memvalidasi input lalu menyiapkan pesan WhatsApp (tidak mengirim pesan otomatis).
- Dukungan `prefers-reduced-motion` dan tautan "lewati ke konten".
- SEO: meta Open Graph/Twitter Card, JSON-LD `Person`, `sitemap.xml`, `robots.txt`, dan halaman 404 kustom.
- Header keamanan untuk Cloudflare Pages: CSP, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`.
- Gambar responsif: varian WebP 480/900 px (potret) dan 640/1280 px (proyek).

## Struktur Penting

```
app/Console/Commands/ExportStaticSite.php       # perintah portfolio:export → folder dist/
app/Http/Controllers/PortfolioController.php    # merakit data halaman + varian gambar
app/Support/helpers.php                         # site_asset() & versioned_asset()
config/portfolio.php                            # seluruh konten: meta, nav, kontak, skills, journey, proyek
resources/views/                                # layout, halaman, partial, 404, sitemap
public/assets/css/                              # tokens.css, base.css, layout.css, editorial.css
public/assets/js/                               # interaksi situs & dialog proyek
deploy/_headers                                 # CSP, header keamanan, aturan cache Cloudflare
wrangler.toml                                   # konfigurasi project Cloudflare Pages
.github/workflows/deploy-cloudflare-pages.yml   # deploy otomatis dari branch main
tests/Feature/PortfolioTest.php                 # pengujian halaman, sitemap, robots, 404, header
```

## Menjalankan Secara Lokal

Prasyarat: PHP 8.3+ dan Composer. Laragon opsional untuk virtual host `profile.test`.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Buka `http://127.0.0.1:8000` (atau `http://profile.test` bila memakai Laragon).

> Halaman memakai aset statis di `public/assets`, jadi `npm install`/`npm run build` tidak diperlukan untuk melihat situs. Scaffold Vite/Tailwind bawaan Laravel tetap disimpan untuk pengembangan lanjutan.

## Ekspor Statis

```bash
php artisan portfolio:export
```

Perintah ini:

1. Merender `/`, `/sitemap.xml`, dan `/robots.txt` lewat Laravel.
2. Menulis `dist/index.html`, `dist/sitemap.xml`, `dist/robots.txt`, `dist/404.html`.
3. Menyalin `public/assets`, favicon, dan `deploy/_headers`.
4. Mengganti URL aset menjadi root-relative (`/assets/...`) agar berfungsi di domain apa pun.

Gunakan `--url` untuk menentukan domain final (dipakai canonical, Open Graph, JSON-LD, dan sitemap):

```bash
php artisan portfolio:export --url=https://domainkamu.com
```

Hasil bisa diperiksa lokal:

```bash
php -S 127.0.0.1:8090 -t dist
```

> `dist/` diabaikan Git karena selalu dibuat ulang saat deploy.

## Deploy ke Cloudflare Pages

Domain produksi saat ini: **https://vnai.my.id** (project Pages `vina-nuraini`). Nilai default `PORTFOLIO_SITE_URL` dan workflow sudah memakai domain ini; ganti bila domain berubah.

### Opsi A — dari komputer (Wrangler)

Sekali saja:

```bash
npm install
npx wrangler login
npx wrangler pages project create vina-nuraini --production-branch=main
```

Setiap kali menerbitkan:

```bash
npm run deploy
```

`npm run deploy` menjalankan `php artisan portfolio:export` lalu `wrangler pages deploy dist`.

### Opsi B — otomatis dari GitHub Actions

Workflow `.github/workflows/deploy-cloudflare-pages.yml` berjalan setiap push ke `main`.

1. Buat API token Cloudflare dengan izin **Cloudflare Pages: Edit**.
2. Di repositori GitHub, buka **Settings → Secrets and variables → Actions**:
   - Secret `CLOUDFLARE_API_TOKEN`
   - Secret `CLOUDFLARE_ACCOUNT_ID`
   - Variable `PORTFOLIO_SITE_URL` — misalnya `https://domainkamu.com`
   - Variable `CLOUDFLARE_PROJECT_NAME` — opsional, default `vina-nuraini`
3. Push ke `main`, lalu pantau proses di tab **Actions**.

### Domain Sendiri

1. Buka **Cloudflare Dashboard → Workers & Pages → vina-nuraini → Custom domains**.
2. Tambahkan domain atau subdomain, lalu ikuti instruksi DNS (otomatis bila domain sudah ada di akun Cloudflare yang sama).
   Jika record belum dibuat otomatis, tambahkan di zona `vnai.my.id`:

   | Type | Name | Target | Proxy |
   | --- | --- | --- | --- |
   | CNAME | `@` | `vina-nuraini.pages.dev` | Aktif (oranye) |

   Untuk `www`, tambahkan CNAME `www` ke target yang sama, lalu daftarkan juga sebagai custom domain.
3. Setelah domain aktif, ekspor ulang dengan domain tersebut agar canonical dan sitemap benar:

   ```bash
   php artisan portfolio:export --url=https://domainkamu.com
   npm run deploy
   ```

4. Perbarui `PORTFOLIO_SITE_URL` di variabel Actions agar deploy berikutnya memakai domain final.

## Mengubah Konten

Semua teks dan data terpusat di [`config/portfolio.php`](config/portfolio.php):

- `meta` — judul, deskripsi, tanggal pembaruan (`updated`, dipakai `sitemap.xml`).
- `nav` — label dan urutan navigasi.
- `contact` — telepon, WhatsApp, Instagram, GitHub.
- `skills`, `journey`, `projects` — isi tiap seksi.

Setelah mengubah konfigurasi, ekspor ulang situs:

```bash
php artisan config:clear
php artisan portfolio:export
```

## Menambah atau Mengganti Gambar

1. Letakkan PNG baru di `public/assets/img/` (potret) atau `public/assets/img/projects/` (proyek).
2. Daftarkan path relatifnya di `config/portfolio.php` beserta `imageWidth`/`imageHeight`.
3. Buat varian WebP:

```bash
php scripts/optimize-images.php
```

Sesuaikan daftar `$sources` pada skrip jika nama file berubah. `PortfolioController` memakai varian WebP yang tersedia dan kembali ke PNG asli bila varian belum dibuat.

## Pengujian

```bash
php artisan test
```

## Lisensi

Kode aplikasi mengikuti lisensi MIT. Konten pribadi, foto, dan identitas di dalam situs tidak untuk digunakan ulang tanpa izin.
