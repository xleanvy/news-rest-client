# NewsAPI REST Client (PHP cURL) — Tugas 7 PPL

Aplikasi REST Client berbasis **PHP & cURL** yang mengonsumsi Public API **NewsAPI.org** (`GET /v2/top-headlines`) sebagai kelanjutan dari *Integration Test* pada Tugas 6 dan persiapan praktikum **System Test** mata kuliah Pengujian Perangkat Lunak (PPL).

## Fitur Utama
- Request HTTP GET menggunakan ekstensi **PHP cURL** beserta header `User-Agent`.
- Penanganan kesalahan cURL, validitas JSON, serta status HTTP/API.
- Filter `country`, `category`, dan kata kunci pencarian (`q`) melalui antarmuka web.
- Tampilan kartu berita responsif dengan Bootstrap 5.

## Struktur Proyek
- `index.php` — Form filter dan tampilan antarmuka berita.
- `NewsClient.php` — Logika request cURL, header, penanganan error, dan parsing JSON.
- `config.example.php` — Contoh file konfigurasi.
- `config.php` — Konfigurasi lokal berisi API Key (diabaikan oleh `.gitignore`).
- `.gitignore` — Daftar file/folder yang tidak ikut di-push ke GitHub.

## Cara Menjalankan (XAMPP)
1. Pastikan proyek berada di `C:\xampp\htdocs\PPL\news-rest-client`.
2. Salin `config.example.php` menjadi `config.php` lalu isi `api_key` NewsAPI Anda.
3. Aktifkan **Apache** pada XAMPP Control Panel, lalu buka `http://localhost/PPL/news-rest-client/`.

## Keterkaitan dengan Tugas 6 & System Test
- **Tugas 6 (Integration Test):** Menguji endpoint `https://newsapi.org/v2/top-headlines` dengan parameter `country=us` dan `category=technology` (memverifikasi HTTP `200 OK` dan struktur data `articles`).
- **Tugas 7 (Persiapan System Test):** Menguji alur aplikasi web *end-to-end* mulai dari input pengguna di browser, pemanggilan cURL, penanganan error/status respons, hingga tampilan hasil di halaman web.

## Identitas Mahasiswa
- **Nama:** Anggi Putri Lestari
- **NPM / Kelas:** 2413030075 / 3B
- **GitHub:** [xleanyv](https://github.com/xleanyv)