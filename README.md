# Portofolio Vina Nuraini

Website portofolio pribadi **Vina Nuraini**, pelajar Rekayasa Perangkat Lunak (RPL) di SMKN 3 Banjar. Satu halaman berisi profil, proses belajar, keahlian, galeri proyek, dan kanal kontak.

Situs ini **sepenuhnya statis saat dipublikasikan**. Laravel dipakai sebagai sumber konten dan mesin render, lalu hasilnya diekspor ke folder `dist/` dan diunggah sebagai **Cloudflare Workers Static Assets**. Tidak ada PHP, database, atau server yang perlu menyala di produksi.

## Teknologi

| Lapisan | Teknologi |
| --- | --- |
| Sumber konten & render | PHP 8.3, Laravel 13, Blade |
| Tampilan | CSS kustom berlapis (`tokens` → `base` → `layout` → `editorial` → `atelier` → `edisi-cetak`), JavaScript vanilla |
| Tipografi | Cormorant Garamond & Fraunces (display), Manrope & Inter (body), JetBrains Mono (label) |
| Aset | CSS/JS statis di `public/assets`, gambar WebP responsif |
| Ekspor & hosting | Perintah `portfolio:export`, Cloudflare Workers Static Assets, Wrangler |
| Pengujian | PHPUnit 12 |

## Fitur

- Halaman satu layar penuh dengan navigasi anchor, rail indeks seksi, dan penanda seksi aktif.
- Bahasa visual *lembar specimen*: grid, crop mark, folio seksi, label mono, stempel arsip, dan tipografi variabel Fraunces.
- Komposisi khas majalah cetak: broadsheet multi-kolom di desktop, tabloid satu kolom di seluler, dengan masthead, folio, dan garis tipis sebagai pemisah.
- Galeri proyek dengan dialog detail (`<dialog>`) aksesibel; rasio media mengikuti foto asli.
- Menu seluler ringkas dengan focus trap, `inert`, dan dukungan keyboard.
- Formulir kontak yang memvalidasi input lalu menyiapkan pesan WhatsApp (tidak mengirim pesan otomatis).
- Dukungan `prefers-reduced-motion` dan tautan "lewati ke konten".
- SEO: meta Open Graph/Twitter Card, JSON-LD `Person`, `sitemap.xml`, `robots.txt`, dan halaman 404 kustom.
- Header keamanan untuk Cloudflare Workers: CSP, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`.
- Gambar responsif: varian WebP 480/900 px (potret) dan 640/1280 px (proyek).

## Struktur Penting

```
app/Console/Commands/ExportStaticSite.php       # perintah portfolio:export → folder dist/
app/Http/Controllers/PortfolioController.php    # merakit data halaman + varian gambar
app/Support/helpers.php                         # site_asset() & versioned_asset()
config/portfolio.php                            # seluruh konten: meta, nav, kontak, skills, journey, proyek
resources/views/                                # layout, halaman, partial, 404, sitemap
public/assets/css/                              # tokens, base, layout, editorial, atelier, edisi-cetak
public/assets/js/                               # interaksi situs & dialog proyek
deploy/_headers                                 # CSP, header keamanan, aturan cache Cloudflare
wrangler.toml                                   # konfigurasi Worker static assets + custom domain
.github/workflows/deploy-cloudflare-workers.yml # deploy otomatis dari branch main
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

## Deploy ke Cloudflare Workers

Domain produksi saat ini: **https://vnai.my.id** (Worker `vina-nuraini`). Custom domain diatur di `wrangler.toml`; Cloudflare membuat record DNS-nya otomatis lewat fitur **Domains & Routes**. Tidak perlu mengubah DNS secara manual.

### Opsi A — dari komputer (Wrangler)

Sekali saja:

```bash
npm install
npx wrangler login
```

Setiap kali menerbitkan:

```bash
npm run deploy
```

`npm run deploy` menjalankan `php artisan portfolio:export` lalu `wrangler deploy`. Perintah itu mengunggah isi `dist/` sebagai static assets Worker dan memasang custom domain dari `[[routes]]` di `wrangler.toml`.

### Opsi B — otomatis dari GitHub Actions

Workflow `.github/workflows/deploy-cloudflare-workers.yml` berjalan setiap push ke `main`.

1. Buat API token Cloudflare dengan izin:
   - **Workers Scripts: Edit**
   - **Workers Routes: Edit**
   - **Zone: Read** (untuk zona `vnai.my.id`)
2. Di repositori GitHub, buka **Settings → Secrets and variables → Actions**:
   - Secret `CLOUDFLARE_API_TOKEN`
   - Secret `CLOUDFLARE_ACCOUNT_ID`
   - Variable `PORTFOLIO_SITE_URL` — misalnya `https://vnai.my.id`
3. Push ke `main`, lalu pantau proses di tab **Actions**.

### Custom Domain (Domains & Routes)

`wrangler.toml` sudah berisi:

```toml
[[routes]]
pattern = "vnai.my.id"
custom_domain = true
```

Saat `wrangler deploy`, Cloudflare menambahkan domain tersebut ke **Workers & Pages → vina-nuraini → Settings → Domains & Routes** dan membuat record DNS yang diperlukan secara otomatis.

Jika domain berubah:

1. Ganti `pattern` pada `wrangler.toml`.
2. Ekspor ulang dengan domain baru agar canonical, Open Graph, dan sitemap ikut berubah:

   ```bash
   php artisan portfolio:export --url=https://domainbaru.com
   npm run deploy
   ```

3. Perbarui `PORTFOLIO_SITE_URL` di variabel Actions.

> Untuk `www.domainbaru.com`, tambahkan blok `[[routes]]` kedua dengan `pattern = "www.domainbaru.com"` dan `custom_domain = true`.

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
