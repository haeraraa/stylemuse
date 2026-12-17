# Deploy StyleMuse gratis (Render + TiDB Cloud + Backblaze B2)

> Tier gratis berubah-ubah. Cek batas & syaratnya saat mendaftar. Alur ini belum diuji end-to-end; jalankan sekali sebelum hari presentasi.

## 0. Persiapan di komputer lokal (wajib, sekali saja)

1. Pasang paket S3 dan **commit `composer.lock`** (Docker memakai lock file):
   ```
   composer require league/flysystem-aws-s3-v3 "^3.0" --with-all-dependencies
   ```
2. Hapus dari repo: `test-ssl.php`, `CLAUDE.md`, `AGENTS.md` (sudah di-`.dockerignore`, tapi sebaiknya tidak ikut ke GitHub).
3. Buat APP_KEY produksi: `php artisan key:generate --show` (simpan hasilnya).
4. Push ke GitHub. Pastikan `.env` tidak ikut ter-commit.

## 1. Database: TiDB Cloud Starter
Buat cluster Starter (pilih region Singapore jika ada), buat database `stylemuse`, lalu dari dialog **Connect** salin host, port (4000), user, dan password ke `DB_*`. `MYSQL_ATTR_SSL_CA` sudah diisi di template.

## 2. Gambar produk: Backblaze B2
1. Buat bucket **Public**.
2. Buat Application Key. `keyID` -> `AWS_ACCESS_KEY_ID`, `applicationKey` -> `AWS_SECRET_ACCESS_KEY`.
3. Dari halaman bucket salin **Endpoint** (mis. `s3.us-west-004.backblazeb2.com`):
   - `AWS_ENDPOINT=https://<endpoint>`
   - `AWS_DEFAULT_REGION=<bagian region, mis. us-west-004>`
   - `AWS_URL=https://<nama-bucket>.<endpoint>`

## 3. Aplikasi: Render
1. New + > **Web Service** > pilih repo > Runtime **Docker**, plan **Free**, region **Singapore**
   (atau New + > Blueprint, memakai `render.yaml`).
2. Isi semua variabel dari `.env.production.example`. `APP_URL` = URL Render (https).
3. Deploy. Saat start, container otomatis: `migrate`, mengisi data demo (sekali, jika belum ada admin), dan memasang foto produk dari folder `images/` ke bucket.

## 4. Midtrans (sandbox)
Di dashboard Midtrans sandbox isi **Payment Notification URL** dengan `https://<app-anda>.onrender.com/webhook/midtrans`. Status pembayaran lalu masuk lewat webhook; polling di halaman pesanan tetap jadi cadangan.

## 5. Tips
- Free web service **tidur setelah 15 menit** tanpa trafik dan butuh sekitar 1 menit untuk bangun. Buka situs 5-10 menit sebelum demo.
- Scheduler (simulasi pengiriman, auto-complete) hanya jalan saat aplikasi bangun.
- Login admin: `admin@stylemuse.com` dengan password dari `ADMIN_SEED_PASSWORD`.
- Gambar produk baru yang diunggah admin langsung ke bucket B2, jadi tidak hilang saat restart.

## Skema database
File di `database/migrations/` kini menghasilkan skema yang sama dengan script SQL Workbench (`ecommerce_db`): panjang kolom, default timestamp, 27 CHECK constraint, dan foreign key RESTRICT. Perbedaan yang disengaja:
- Kolom tambahan dari migration: `addresses.destination_id`, `shipments.current_location`, `shipments.tracking_history`.
- 5 unique tambahan: `cart_items`, `product_variants`, `product_tags`, `payments`, `payment_events`.
- CHECK dibuat lewat `App\Support\DatabaseChecks`. Jika server (mis. TiDB) menolak sebuah CHECK, migration tetap lanjut dan menulis peringatan `[migration] CHECK ... dilewati` di log; aplikasi tetap memvalidasi aturan yang sama.
- Database lokal Anda (dari script) tidak perlu diubah. Jangan jalankan `migrate:fresh` di sana.

## Masalah umum
| Gejala | Penyebab / solusi |
|---|---|
| Container langsung berhenti, log "APP_KEY belum diisi" | Isi `APP_KEY` di Environment Render |
| Gambar tidak muncul | Bucket belum Public, atau `AWS_URL` salah |
| Error "Class ... S3 ... not found" | Langkah 0.1 belum dilakukan / `composer.lock` belum di-commit |
| Halaman tanpa CSS / mixed content | `APP_URL` harus diawali `https://` |
| Error SSL ke database | `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt` |
