# Web API & Portal Integrasi Data Mata Kuliah Prodi TRPL (Kelompok 3)

Proyek Akhir Mata Kuliah **Manajemen Database Client Server (PLMKB502)** — Program Studi D-4 Teknologi Rekayasa Perangkat Lunak, Politeknik Negeri Medan (Semester Ganjil 2026/2027).

- **Live Portal Web:** http://siakad-matkul.rf.gd/matkul-web
- **Base URL REST API:** http://siakad-matkul.rf.gd/api/matkul

## Anggota Kelompok 3
1. **Rhaka Syahdy Athaya** — Arsitektur Web API (CodeIgniter 4), Autentikasi Bearer Token & Integrasi Antar-API
2. **Faiz Danendra** — Perancangan Database MySQL, Normalisasi, View, Trigger & Stored Procedure
3. **Yodha Rafif Raissa** — Antarmuka Web Portal (Aplikasi 1) & Sinkronisasi Real-Time
4. **Hafidh Yazid & Kornelius Abinael** — Aplikasi Client 2, Pengujian API (Postman) & Dokumentasi Teknis

## Daftar Endpoint REST API
| Method | Endpoint | Autentikasi | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/matkul` | Publik | Mengambil seluruh daftar mata kuliah (35 data + SKS) |
| `GET` | `/api/matkul/semester/{1\|3\|5\|7}` | Publik | Filter mata kuliah berdasarkan semester |
| `POST` | `/api/matkul` | `Bearer SIAKAD-TRPL-2026` | Menambahkan mata kuliah baru |
| `DELETE` | `/api/matkul/{kode_matkul}` | `Bearer SIAKAD-TRPL-2026` | Menghapus mata kuliah berdasarkan kode |

## Panduan Instalasi Lokal
1. Clone repository ini ke dalam folder web server (`htdocs` / `www`).
2. Buka terminal di folder proyek, lalu jalankan `composer install`.
3. Salin file `env` menjadi `.env`, lalu sesuaikan `app.baseURL` dan koneksi `database.default.*`.
4. Buat database baru di phpMyAdmin dan import file `database/if0_43529027_matkul.sql`.
5. Jalankan `php spark serve` dan akses `http://localhost:8080/matkul-web`.
