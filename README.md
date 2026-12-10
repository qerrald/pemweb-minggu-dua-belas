<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Aplikasi Manajemen Data Pegawai — Laravel

Project ini dibuat untuk memenuhi tugas praktikum framework Laravel dengan membangun aplikasi sederhana untuk mengelola data pegawai menggunakan database MySQL.

Aplikasi ini menerapkan konsep **Model, View, Controller (MVC)** untuk mengelola data dan menampilkan informasi pegawai melalui antarmuka web.

## Tujuan Project

1. Memahami proses pembuatan project Laravel.
2. Menghubungkan Laravel dengan database MySQL.
3. Memahami penggunaan Model dan Migration.
4. Menerapkan konsep MVC dalam pengembangan aplikasi web.
5. Mengimplementasikan proses penyimpanan dan pengambilan data dari database.

## Teknologi yang Digunakan

- PHP
- Laravel
- MySQL
- phpMyAdmin
- XAMPP
- Composer
- Blade Template Engine
- HTML
- CSS

## Fitur Aplikasi

- Menampilkan daftar seluruh pegawai.
- Menambahkan data pegawai baru.
- Menginput nama, posisi, dan gaji pegawai.
- Menyimpan data pegawai ke database MySQL.
- Menampilkan data yang berhasil ditambahkan pada halaman utama.
- Validasi input sebelum data disimpan.

## Struktur Database

Nama database: `list-pegawai`

Nama tabel: `pegawais`

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary Key, Auto Increment |
| nama | VARCHAR | Nama pegawai |
| posisi | VARCHAR | Posisi atau jabatan pegawai |
| gaji | BIGINT | Gaji pegawai |
| created_at | TIMESTAMP | Waktu data dibuat |
| updated_at | TIMESTAMP | Waktu data diperbarui |

Struktur tabel dibuat menggunakan fitur Migration Laravel.

## Konsep MVC yang Diterapkan

Project ini menggunakan konsep MVC untuk memisahkan pengelolaan data, tampilan, dan proses aplikasi.

| Komponen | File | Fungsi |
|---|---|---|
| Model | `Pegawai.php` | Mengatur representasi dan pengelolaan data pegawai. |
| View | `home.blade.php` | Menampilkan daftar pegawai. |
| View | `create.blade.php` | Menampilkan form tambah pegawai. |
| Controller | `PegawaiController.php` | Mengatur proses pengambilan dan penyimpanan data. |
| Routing | `web.php` | Mengatur URL dan menghubungkan halaman dengan Controller. |
| Migration | `create_pegawais_table.php` | Membuat struktur tabel pegawais pada database. |

## Struktur Project

```text
ct12-pegawai/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── PegawaiController.php
│   │
│   └── Models/
│       └── Pegawai.php
│
├── database/
│   └── migrations/
│       └── create_pegawais_table.php
│
├── resources/
│   └── views/
│       ├── home.blade.php
│       └── create.blade.php
│
├── routes/
│   └── web.php
│
├── .env
├── artisan
└── composer.json
