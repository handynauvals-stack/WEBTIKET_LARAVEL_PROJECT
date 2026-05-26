# Cinema The X — Laravel

Platform pemesanan tiket bioskop berbasis Laravel 12.

## Requirements

- PHP >= 8.2
- Composer
- MySQL (XAMPP / MySQL Server)
- Git

---

## Cara Menjalankan (setelah clone dari GitHub)

### 1. Clone repository

```bash
git clone https://github.com/username/nama-repo.git
cd nama-repo
```

### 2. Install dependencies

```bash
composer install
```

### 3. Buat file .env

```bash
cp .env.example .env
```

Lalu edit file `.env`, sesuaikan bagian database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=loginweb
DB_USERNAME=root
DB_PASSWORD=
```

> Jika MySQL kamu berjalan di port selain 3306, sesuaikan `DB_PORT`.

### 4. Generate App Key

```bash
php artisan key:generate
```

### 5. Buat database

Buka phpMyAdmin atau MySQL client, lalu jalankan:

```sql
CREATE DATABASE loginweb;
```

### 6. Jalankan migration

```bash
php artisan migrate
```

### 7. (Opsional) Isi data user awal

```bash
php artisan tinker --execute="App\Models\User::insert([
    ['username'=>'admin','password'=>bcrypt('password'),'created_at'=>now(),'updated_at'=>now()],
    ['username'=>'user1','password'=>bcrypt('password'),'created_at'=>now(),'updated_at'=>now()]
]);"
```

### 8. Jalankan server

```bash
php artisan serve
```

Buka browser: [http://localhost:8000](http://localhost:8000)

---

## Akun Default

| Username | Password |
|----------|----------|
| admin    | password |
| user1    | password |

---

## Struktur Project

```
app/Http/Controllers/
  AuthController.php      — login, register, logout
  DashboardController.php — halaman film
  BookingController.php   — halaman tiket
  CartController.php      — API keranjang & akun

app/Models/
  User.php
  Booking.php

resources/views/
  auth/login.blade.php
  dashboard.blade.php
  booking.blade.php

routes/web.php
```

---

## Catatan

- File `.env` tidak ikut ter-upload ke GitHub (sudah di `.gitignore`) — harus dibuat ulang dari `.env.example`
- Folder `vendor/` tidak ikut ter-upload — harus di-install ulang dengan `composer install`
