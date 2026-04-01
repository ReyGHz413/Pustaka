# 📚 PustakaDigi - Sistem Informasi Perpustakaan Digital

**PustakaDigi** adalah platform manajemen perpustakaan berbasis web yang dirancang untuk memfasilitasi pengarsipan, pencarian, dan peminjaman buku secara digital. Proyek ini dikembangkan menggunakan framework **Laravel 12** untuk mengoptimalkan efisiensi administrasi perpustakaan dan memudahkan akses literatur bagi pengguna.

## 🚀 Fitur Utama

  * **Multi-Role Access**: Sistem mendukung peran pengguna sebagai Admin, Petugas, dan Peminjam dengan hak akses yang berbeda.
  * **Manajemen Buku**: Pengelolaan katalog buku yang terstruktur meliputi judul, penulis, penerbit, tahun terbit, dan kategori.
  * **Sistem Peminjaman Otomatis**: Fitur peminjaman mandiri bagi pengguna dengan kalkulasi tanggal pengembalian otomatis selama 7 hari.
  * **Dashboard Statistik**: Ringkasan data *real-time* mengenai total koleksi, buku yang sedang dipinjam, jumlah anggota, dan status keterlambatan.
  * **Riwayat Aktivitas**: Laporan lengkap aktivitas peminjaman pengguna beserta status pengembalian buku.
  * **Manajemen Kategori**: Fitur filter dan pengelompokan buku berdasarkan kategori tertentu.

## 🛠️ Teknologi yang Digunakan

  * **Backend**: PHP 8.x & Laravel 12.
  * **Frontend**: Bootstrap 5, Blade Templating, & Bootstrap Bi-Icons.
  * **Database**: MySQL/MariaDB.
  * **Tools**: Composer & NPM.

## 📸 Preview Halaman

| Dashboard Admin |
| :---: |
| <img width="866" height="414" alt="Image" src="https://github.com/user-attachments/assets/08052869-b73f-4e09-b874-8b592c9c152b" /> |

| Dashboard Peminjam |
| :---: |
| <img width="683" height="452" alt="Image" src="https://github.com/user-attachments/assets/71b480c8-69b3-45c8-bb00-b4df44c53b20" /> |

| Dashboard Petugas |
| :---: |
| <img width="758" height="522" alt="Image" src="https://github.com/user-attachments/assets/b6ed0d84-aef4-45cf-9930-3b180f2fd4b3" /> |

## ⚙️ Instalasi Proyek

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di lingkungan lokal Anda:

1.  **Clone Repositori**

    ```bash
    git clone https://github.com/ReyGHz413/pustaka-digital.git
    cd pustaka-digital
    ```

2.  **Instalasi Dependensi**

    ```bash
    composer install
    npm install && npm run dev
    ```

3.  **Konfigurasi Environment**
    Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasi database Anda.

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Migrasi Database**
    Pastikan database telah dibuat di MySQL, lalu jalankan:

    ```bash
    php artisan migrate --seed
    ```

5.  **Jalankan Server**

    ```bash
    php artisan serve
    ```

## 📂 Struktur Akun Demo

| Role | Username / Email | Password |
| :--- | :--- | :--- |
| **Admin** | admin@pustaka.com | password |
| **Peminjam** | peminjam@pustaka.com | password |

-----

**Developed by [Rey](https://www.google.com/search?q=https://github.com/ReyGHz413)**
