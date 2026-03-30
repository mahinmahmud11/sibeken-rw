# Panduan Deployment SIBEKEN ke Render.com

Ikuti langkah-langkah di bawah ini untuk meng-online-kan aplikasi demo SIBEKEN Anda secara gratis.

## 1. Persiapan Repositori GitHub
1. Buat repositori baru di GitHub (misal: `sibeken-rw`).
2. Di terminal lokal Anda, jalankan perintah:
   ```bash
   git init
   git add .
   git commit -m "Siap di-deploy ke Render"
   git branch -M main
   git remote add origin https://github.com/USERNAME/NAMA-REPO.git
   git push -u origin main
   ```

## 2. Setup di Dashboard Render
1. Login ke [dashboard.render.com](https://dashboard.render.com).
2. Klik tombol **New +** dan pilih **Blueprint**.
3. Hubungkan akun GitHub Anda dan pilih repositori `sibeken-rw`.
4. Render akan otomatis mendeteksi file `render.yaml`.
5. Klik **Approve** untuk memulai deployment.

## 3. Menunggu Proses Build
- Render akan menjalankan skrip `build.sh`.
- Proses ini memakan waktu sekitar 3-5 menit (instalasi PHP, NPM, dan migrasi database).
- Setelah selesai, status akan berubah menjadi **Live**.

## 4. Akun Login Demo
Gunakan kredensial berikut untuk mencoba aplikasi:

**Administrator**:
- Email: `admin@sibeken.com`
- Password: `password`

**Warga**:
- Email: `warga@example.com`
- Password: `password`

---

> [!NOTE]
> **Penting**: Karena menggunakan *Free Tier*, aplikasi akan masuk ke mode "sleep" jika tidak ada pengunjung dalam 15 menit. Saat diakses kembali, mungkin butuh waktu ~30 detik untuk bangun kembali.
