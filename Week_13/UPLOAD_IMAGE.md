# Kelola program melalui website

## Menjalankan aplikasi

Dari folder `Week_12`, jalankan MySQL lalu jalankan perintah berikut di PowerShell:

```powershell
composer install
php artisan migrate
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser, lalu pilih **Kelola program** di bagian atas. Semua alur dilakukan dari halaman website:

1. Pada halaman daftar program, klik **Tambah program**.
2. Isi nama dan deskripsi. Klik area **Pilih gambar** untuk memilih gambar dari komputer. Pratinjau gambar dan nama file akan muncul sebelum disimpan.
3. Klik **Simpan program**. Jika berhasil, website kembali ke daftar dan menampilkan gambar pada kartu program.
4. Gunakan **Edit** di kartu untuk mengubah nama/deskripsi atau mengganti gambar. Gambar lama tetap digunakan jika gambar pengganti tidak dipilih.
5. Gunakan **Hapus** pada kartu untuk menghapus program dan file gambarnya.

Upload gambar wajib pada saat menambah program, harus berupa gambar, dan maksimal 2048 KB. Saat edit, gambar bersifat opsional. Jika validasi gagal, pesan kesalahan tampil di form sehingga pengguna bisa memperbaiki data tanpa meninggalkan website. File disimpan di `storage/app/public/programs`, sementara database menyimpan path relatifnya.
