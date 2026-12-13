# Student Management System

**Nama:** Denzel Daniels  
**NRP:** 5025241228  
**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK)

---

## Deskripsi Latihan
Latihan ini bertujuan membangun aplikasi berbasis web **Student Management System** menggunakan framework **Laravel** dan database **SQLite**. Aplikasi ini memungkinkan pengguna mengelola data mahasiswa secara lengkap dalam satu halaman antarmuka (CRUD), mencari data berdasarkan kata kunci tertentu, serta memantau ringkasan statistik data mahasiswa secara *real-time*.

---

## Struktur Proyek
Berikut adalah susunan direktori dan file utama yang digunakan pada proyek ini:

```
student-management/
├── app/
│   ├── Http/Controllers/
│   │   └── StudentController.php       # Logika CRUD, pencarian, dan statistik
│   └── Models/
│       └── Student.php                 # Model representasi tabel students
├── database/
│   ├── database.sqlite                 # Database lokal SQLite
│   └── migrations/
│       └── xxxx_create_students_table.php  # Skema kolom tabel students
├── resources/
│   └── views/
│       └── students/
│           └── index.blade.php         # Antarmuka satu halaman (Bootstrap 5)
└── routes/
    └── web.php                         # Definisi rute URL aplikasi
```
# Fitur Utama

1. **Manajemen Data Mahasiswa (CRUD)**

   - **Tambah & Validasi Data:** Menambahkan data mahasiswa baru (NRP, Nama, Program Studi, Jenis Kelamin, dan IPK) dengan validasi otomatis agar NRP bersifat unik dan IPK berada pada rentang `0.00` hingga `4.00`.

   - **Ubah & Hapus Data:** Mengedit data mahasiswa langsung pada formulir utama tanpa berpindah halaman serta menghapus data dengan konfirmasi keamanan.

2. **Pencarian & Statistik Real-Time**

   - **Pencarian Dinamis:** Menyaring daftar mahasiswa secara cepat berdasarkan kata kunci NRP, Nama, atau Program Studi.

   - **Ringkasan Statistik Otomatis:** Menampilkan kartu metrik yang diperbarui secara *real-time* setiap kali data berubah, meliputi Total Mahasiswa, Jumlah Laki-laki, Jumlah Perempuan, dan Rata-rata IPK.

## Dokumentasi
<img width="1440" height="788" alt="Screenshot 2026-12-14 at 03 24 14" src="https://github.com/user-attachments/assets/97e4bcf4-eb36-43f9-a9ea-92c579a3b4b8" />
