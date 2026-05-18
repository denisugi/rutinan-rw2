# Rutinan RW 2 Pucanglaban — Laravel App

## Setup

```bash
# 1. Clone/pull ke server
cd /var/www/public/rutinan

# 2. Install dependencies
composer install

# 3. Generate key (jika belum ada di .env)
php artisan key:generate

# 4. Run migration + seeder
php artisan migrate --seed

# 5. Start containers
docker-compose up -d
```

## Docker Deployment

```bash
docker-compose up -d --build
```

Akses: `http://72.61.209.197:8090`

## Database

- Host: `rutinan-db` (internal Docker network)
- Name: `rutinan_rw2`
- User: `root`
- Pass: `rutinan_secure_pass_2024`

## Features

1. **Dashboard** — Stats warga, acara, pemenang roulette
2. **Manajemen Warga** — CRUD warga RW 2
3. **Manajemen Acara** — CRUD acara rutinan
4. **Roulette** — Spin wheel animasi untukundi penyelenggara
5. **Riwayat Roulette** — Log semua pengundian

## Tech Stack

- Laravel 10, PHP 8.2, MySQL 8.0, Nginx, Tailwind CSS
- Roulette wheel pakai Canvas API + confetti animation