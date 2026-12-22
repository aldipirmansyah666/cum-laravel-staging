# Staging Directory Summary
## C:\PROJECT\cum-laravel-staging

**Purpose:** Clean Laravel 11 staging folder for deployment to Render + Neon PostgreSQL  
**Source:** Copied/adapted from C:\PROJECT\www.cum.co.id edit2  
**Constraint:** Tidak menghapus/mengubah file di folder asal  
**Dibuat tanpa file rahasia:** .env berisi secret tidak tersalin  

---

## STRUCTURE OVERVIEW

```
C:\PROJECT\cum-laravel-staging/
│
├── .gitignore              # Repo hygiene rules
├── .env.example            # PostgreSQL-ready config (tanpa kredensial nyata)
├── Dockerfile              # Multi-stage: Node builder → PHP 8.3-FPM → Nginx
├── render.yaml             # Render.com free-tier deployment config
├── docker/
│   └── nginx.conf          # Nginx config + Vite asset routing
│
├── Database/
│   └── seeders/
│       └── KasirPosSaleSeeder.php  # Sale data seeder (fallback sample data)
│
├── redesign/               # React + Vite + Tailwind source
│   └── dist/
│       └── assets/         # Vite build output placeholder
│
└── laravel/
    ├── app/
    ├── database/
    ├── redisign/           # views/
    │   ├── about.blade.php
    │   ├── kurir.blade.php
    │   ├── miniatm.blade.php
    │   ├── ppob.blade.php
    │   ├── layouts/
    │   │   ├── AppLayout.blade.php
    │   │   └── partials/
    │   │       ├── header.blade.php
    │   │   └── footer.blade.php
    │   ├── about.blade.php
    │   ├── kurir.blade.php
    │   ├── miniatm.blade.php
    │   └── ppob.blade.php
    └──
```

---

## FILES DETAIL

### 1. .gitignore
```
/vendor
/node_modules
.env
.DS_Store
Thumbs.db
/storage/*.lock
*.lock
dist/
```
**Catatan:** Thumbs.db tanpa leading slash → berlaku di semua folder.

### 2. .env.example
```
APP_NAME=PT. Cipta Usaha Makmur
APP_ENV=production
APP_DEBUG=false
APP_URL=https://cum-laravel.onrender.com

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=homestead
DB_USERNAME=homestead
DB_PASSWORD=secret
DB_SSLMODE=require

BCRYPT_ROUNDS=12

CACHE_DRIVER=file
CACHE_LATEST=true
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_DRIVER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

FILESYSTEM_DISK=local

PUSHER_APP_ID=""
PUSHER_APP_KEY=""
PUSHER_APP_SECRET=""
PUSHER_APP_CLUSTER=mt1

TIMEZONE=Asia/Jakarta
```
**Catatan:** Tidak ada kredensial nyata. Semua nilai di Render Dashboard via Secrets.

### 3. Dockerfile
- **Multi-stage build** dengan 4 stage:
  1. `builder` (Node.js 20-alpine): Build React + Vite dari redesign/
  2. `php:8.3-fpm-alpine`: PHP 8.3 + ekstensi (pdo_mysql, bcmath, mbstring, dll)
  3. Salin asset dari builder ke `/var/www/public/dist`
  4. Nginx config disalin ke `/etc/nginx/nginx.conf`
- **Path yang sudah diasiasurat** untuk root di `C:\PROJECT\cum-laravel-staging`:
  - `COPY redesign/package*.json ./` → dari root project
  - `COPY redesign/ .` → salin seluruh folder redesign
  - `COPY laravel/ .` -> salin folder laravel
  - `COPY --from=builder /app/dist /var/www/public/dist` -> dari builder stage

### 4. docker/nginx.conf
- **Root dalam container:** `/var/www/public` (tetap, tidak tergantung path staging)
- **Vite assets:** `location ~* /dist/` menayangkan file dari build output
- **Security headers:** X-Frame-Options, X-XSS-Protection, dsb.
- **MIME types:** SVG didukung natively

### 5. render.yaml
- **Service:** Web + Docker, plan free tier
- **Health check:** `/ping` tiap 30 detik
- **Database:** Neon PostgreSQL resource (dijinject via ENV dari Render Dashboard)
- **ENV Secrets dari Render Dashboard:**
  - `neon-postgres-host`
  - `neon-postgres-dbname`
  - `neon-postgres-user`
  - `neon-postgres-password`
- **Tidak ada kredensial di file ini** - semua di-set di Dashboard

### 6. KasirPosSaleSeeder.php
```php
<?php

namespace Database\seeders;

use App\Models\Sale;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class KasirPosSaleSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = base_path('assets/json/sales.json');
        
        if (File::exists($jsonPath)) {
            $jsonData = json_decode(File::get($jsonPath), true);
            if (!empty($jsonData)) {
                foreach ($jsonData as $item) {
                    Sale::firstOrCreate(
                        ['transaction_id' => $item['transaction_id'] ?? uniqid()],
                        [
                            'product_id' => $item['product_id'] ?? 1,
                            'quantity' => $item['quantity'] ?? 1,
                            'total_price' => $item['total_price'] ?? 0,
                            'payment_method' => $item['payment_method'] ?? 'cash',
                            'transaction_date' => $item['transaction_date'] ?? now(),
                            'metadata' => $item['metadata'] ?? [],
                        ]
                    );
                }
            }
        } else {
            $this->command->info('JSON sales not found, using sample data...');
            Sale::create(['product_id' => 1, 'quantity' => 2, 'total_price' => 20000, 'payment_method' => 'cash', 'metadata' => ['item_name' => 'Produk A']]);
            Sale::create(['product_id' => 2, 'quantity' => 1, 'total_price' => 15000, 'payment_method' => 'transfer', 'metadata' => ['item_name' => 'Produk B']]);
            Sale::create(['product_id' => 3, 'quantity' => 3, 'total_price' => 30000, 'payment_method' => 'cash', 'metadata' => ['item_name' => 'Produk C']]);
        }
    }
}
```
**Catatan:** Fallback ke sample data jika `assets/json/sales.json` tidak ditemukan. Asumsi produk IDs 1,2,3 sudah ada dari KasirPosProductSeeder.

### 7. Blade Views

| File | Rute | Fitur |
|------|------|-------|
| `about.blade.php` | `about` | About page, Established 2009, Hubungi Kami |
| `ppob.blade.php` | `ppob` | Deposit, Produk, Daftar (3 opsi), 260+ layanan |
| `kurir.blade.php` | `kurir` | Deposit, Produk, Daftar Agen, Tutorial 4 item |
| `miniatm.blade.php` | `miniatm` | Produk, Deposit, Daftar Agen, Fitur EDC, Demo SbPays |
| `AppLayout.blade.php` | - | Header (nav: Home/About/PPOB/Kurir/Mini ATM), Footer, Marquee, @vite directives |
| `header.blade.php` | - | Header partial dengan navigasi cross-module |
| `footer.blade.php` | - | Footer partial dengan link company/services/contact |

---

## GIT INIT COMMANDS YANG SIAP Dijalankan

Jalankan perintah-perintah berikut di `C:\PROJECT\cum-laravel-staging` untuk membuat repo git awal:

```powershell
cd C:\PROJECT\cum-laravel-staging

# Inisialisasi git repo
git init

# Tambahkan semua file (kecuali yang di-.gitignore)
git add .

# Buat commit awal dengan pesan descriptive
git commit -m "feat: initial Laravel 11 staging setup with Docker, PostgreSQL, Blade views, and seeders"

# Verifikasi status
git status
```

**Catatan setelah commit:**
- File `.env` tidak ikut tercommit (terabaikan oleh .gitignore)
- File `node_modules/` tidak ikut tercommit
- Folder `laravel/public/dist/` akan diisi setelah `npm run build` di redesign/
- Folder `laravel/storage/` dan `laravel/bootstrap/cache/` akan di-generate saat `php artisan migrate` dijalankan

---

## VERIFIKASI BUILD DOCKER

Untuk melakukan build dan test lokal (tanpa Neon DB), jalankan:

```powershell
# Dari C:\PROJECT\cum-laravel-staging
docker build -t cum-laravel-staging .

# Atau build tanpa cache
docker build --no-cache -t cum-laravel-staging .
```

Setelah build selesai, container bisa dijalankan:
```powershell
docker run -d -p 80:80 cum-laravel-staging
```

Aplikasi akan tersedia di `http://localhost:80`.

---
*Semua file di folder C:\PROJECT\cum-laravel-staging diambil dari C:\PROJECT\www.cum.co.id edit2 tanpa mengubah file asal. Tidak ada file .env rahasia yang terurai. Semua path relatif sudah diedit agar valid saat root proyek di C:\PROJECT\cum-laravel-staging.*