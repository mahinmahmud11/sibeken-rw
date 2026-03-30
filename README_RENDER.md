# Panduan Deployment SIBEKEN ke Render.com (DOCKER MODE)

Sekarang kita menggunakan **Docker** guna menjamin kompatibilitas penuh dengan PHP 8.2 dan ekstensi Laravel lainnya di Render.

## 1. Persiapan Repositori GitHub
1. Pastikan file baru (`Dockerfile`, `docker/apache.conf`, dan `render.yaml` yang diperbarui) sudah ada.
2. Di terminal Anda, jalankan perintah:
   ```bash
   git add .
   git commit -m "Beralih ke Docker Mode untuk Render"
   git push origin main
   ```

## 2. Setup di Dashboard Render
1. Login ke [dashboard.render.com](https://dashboard.render.com).
2. Klik tombol **New +** dan pilih **Blueprint**.
3. Pilih repositori `sibeken-rw`.
4. Render akan mendeteksi file `render.yaml` dan melihat `runtime: docker`.
5. Klik **Apply** atau **Approve**.

## 3. Menunggu Proses Build
- Render akan membangun container image dari `Dockerfile`.
- Ini memakan waktu sekitar 5-8 menit (lebih lama dari native tapi jauh lebih stabil).
- Setelah selesai, status akan berubah menjadi **Live**.

## 4. Akun Login Demo
Gunakan kredensial berikut:

**Administrator**:
- Email: `admin@sibeken.com`
- Password: `password`

**Warga**:
- Email: `warga@example.com`
- Password: `password`

---

> [!TIP]
> **Pecahkan Masalah**: Jika validasi `render.yaml` tetap gagal, pastikan Anda menghapus instansi layanan lama di dashboard Render (jika ada) dan buat baru melalui menu "Blueprint".
