# Upload gambar program

## Menjalankan aplikasi

Dari folder `Week_12`, jalankan MySQL lalu gunakan PowerShell:

```powershell
composer install
php artisan migrate
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000/programs/create` untuk mengisi form program. Pilih file gambar lalu simpan. File disimpan di `storage/app/public/programs`, sementara database menyimpan path relatifnya. Gambar muncul pada halaman `http://127.0.0.1:8000/programs`.

## Demo upload lewat Postman

1. Pastikan sudah ada user untuk login. Untuk demo lokal, buat user dengan:

   ```powershell
   php artisan tinker --execute="App\Models\User::updateOrCreate(['email' => 'user@example.com'], ['name' => 'Demo User', 'password' => 'password']);"
   ```

2. Kirim `POST http://127.0.0.1:8000/api/login` dengan **Body > raw > JSON**:

   ```json
   {
     "email": "user@example.com",
     "password": "password"
   }
   ```

3. Salin nilai `access_token` dari response.
4. Buat request `POST http://127.0.0.1:8000/api/programs`. Pada **Authorization**, pilih **Bearer Token** dan masukkan token tersebut.
5. Pada **Body > form-data**, tambahkan:
   - `nama` — **Text**
   - `deskripsi` — **Text**
   - `image` — **File**, lalu pilih gambar
6. Tekan **Send**. Response memuat data program dan path `image`. Buka halaman `/programs` untuk memastikan gambar tampil.

Jangan mengatur header `Content-Type` secara manual; Postman akan mengirim multipart/form-data beserta boundary yang diperlukan. Gambar wajib diunggah, harus berupa gambar, dan maksimal 2048 KB. Saat mengedit program, gambar boleh dikosongkan agar file lama tetap dipakai.
