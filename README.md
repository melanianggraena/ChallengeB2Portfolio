# Melani Portfolio - Laravel 13

## Deskripsi Project

Melani Portfolio adalah website portofolio sederhana yang dibuat menggunakan Laravel 13 dan Bootstrap 5 sebagai bagian dari praktikum Blade Template dan Blade Component.

Website ini memiliki beberapa halaman utama:

* Beranda
* Tentang
* Portofolio
* Blog
* Kontak

Selain itu, project ini juga mengimplementasikan Blade Component yang reusable serta fitur Dark Mode menggunakan Bootstrap Theme.

---

# Instalasi Project

Clone repository:

```bash
git clone https://github.com/melanianggraena/ChallengePrakBAB2.git
```

Masuk ke folder project:

```bash
cd ChallengePrakBAB2
```

Install dependency:

```bash
composer install
npm install
```

Copy file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Konfigurasi database pada file `.env`, kemudian jalankan:

```bash
php artisan migrate
```

Jalankan aplikasi:

```bash
php artisan serve
```

---

# Blade Component Library

## 1. Alert Component

Digunakan untuk menampilkan notifikasi.

Contoh penggunaan:

```blade
<x-alert type="success" message="Data berhasil disimpan!" />
<x-alert type="danger" message="Terjadi kesalahan!" />
<x-alert type="warning" message="Periksa kembali data Anda!" />
<x-alert type="info" message="Informasi penting." />
```

Parameter:

| Parameter | Keterangan                     |
| --------- | ------------------------------ |
| type      | success, danger, warning, info |
| message   | Isi pesan notifikasi           |

---

## 2. Card Component

Digunakan untuk menampilkan konten dalam bentuk card.

Contoh:

```blade
<x-card title="Web Development">
    Belajar Laravel dan Bootstrap.
</x-card>
```

Dengan footer:

```blade
<x-card title="Web Development">
    Belajar Laravel dan Bootstrap.

    <x-slot:footer>
        Footer Card
    </x-slot:footer>
</x-card>
```

---

## 3. Badge Component

Digunakan untuk label atau kategori.

Contoh:

```blade
<x-badge color="primary" text="Laravel" />
<x-badge color="success" text="Completed" />
```

Parameter:

| Parameter | Keterangan            |
| --------- | --------------------- |
| color     | Warna badge Bootstrap |
| text      | Teks badge            |

---

## 4. Button Component

Digunakan untuk membuat tombol yang konsisten.

Contoh:

```blade
<x-button variant="primary" label="Simpan" />
<x-button variant="secondary" label="Batal" />
<x-button variant="outline-primary" label="Detail" />
```

---

## 5. Breadcrumb Component

Digunakan untuk navigasi halaman.

Contoh:

```blade
<x-breadcrumb>
    <li class="breadcrumb-item">
        <a href="/">Beranda</a>
    </li>
    <li class="breadcrumb-item active">
        Tentang
    </li>
</x-breadcrumb>
```

---

# Dark Mode

Fitur Dark Mode dibuat menggunakan:

* Bootstrap 5
* data-bs-theme
* localStorage
* JavaScript Toggle

Fitur ini memungkinkan pengguna berpindah antara mode terang dan gelap serta menyimpan preferensi tema secara otomatis.

---

# Teknologi yang Digunakan

* Laravel 13
* PHP 8
* Bootstrap 5
* Blade Template Engine
* MySQL
* Vite

---

# Author

Melani Anggraena
230102073

Teknik Informatika - Universitas Muhammadiyah Bandung
