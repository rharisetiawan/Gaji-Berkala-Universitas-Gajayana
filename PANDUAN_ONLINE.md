# Panduan Meng-online-kan Sistem Gaji Berkala (Gratis)

Karena Anda ingin cara termudah dan gratis, kita akan menggunakan kombinasi **Vercel** (untuk website) dan **Neon** (untuk database).

Ikuti langkah-langkah ini perlahan-lahan.

## Langkah 1: Persiapan Akun (Gratis)
Anda perlu mendaftar di 2 layanan ini:

1.  **GitHub** (jika belum punya): [Daftar di sini](https://github.com/signup).
    *   *Ini tempat kita menyimpan kode.*
2.  **Vercel**: [Daftar di sini](https://vercel.com/signup) (Pilih "Continue with GitHub").
    *   *Ini tempat website Anda akan "hidup".*
3.  **Neon** (Database): [Daftar di sini](https://console.neon.tech/signup).
    *   *Ini tempat data karyawan dan gaji disimpan.*

## Langkah 2: Upload Kode ke GitHub
*(Jika kode ini sudah ada di GitHub, lewati langkah ini)*

Jika kode masih di laptop (local), Anda perlu meng-uploadnya. Jika Anda tidak biasa menggunakan Terminal/Command Line, cara termudah adalah menggunakan **GitHub Desktop**:
1.  Download & Install [GitHub Desktop](https://desktop.github.com/).
2.  Login dengan akun GitHub Anda.
3.  Pilih "Add an Existing Repository from Hard Drive..." dan pilih folder `Sistem-Gaji-Berkala-UNIGA` ini.
4.  Klik "Publish repository" ke GitHub Anda. Pastikan tidak dicentang "Keep this code private" jika ingin mudah (atau private juga boleh).

## Langkah 3: Membuat Database di Neon
1.  Login ke Neon Console.
2.  Buat Project baru (Nama bebas, misal: `uniga-salary`).
3.  Setelah jadi, Anda akan melihat **Connection String** atau detail database.
4.  Pilih format "Laravel" atau salin data berikut:
    *   DB_HOST (biasanya `ep-xyz.aws.neon.tech`)
    *   DB_DATABASE (biasanya `neondb`)
    *   DB_USERNAME
    *   DB_PASSWORD
    *   DB_CONNECTION (isi dengan `pgsql`)

## Langkah 4: Setting di Vercel
1.  Login ke Dashboard Vercel.
2.  Klik **"Add New..."** -> **"Project"**.
3.  Pilih Repository `Sistem-Gaji-Berkala-UNIGA` yang tadi di-upload ke GitHub. Kalik **Import**.
4.  Di halaman konfigurasi (Configure Project):
    *   **Framework Preset**: Biarkan "Other" atau pilih "Laravel" jika ada, tapi settingan kita sudah custom jadi aman.
    *   **Environment Variables**: Klik untuk membuka.
    *   Masukkan data berikut satu per satu (Copy dari data Neon tadi):
        *   `APP_KEY`: (Isi dengan app key dari file .env di laptop Anda, contoh: `base64:xyz...`)
        *   `APP_DEBUG`: `true` (nanti ubah ke false kalau sudah fix)
        *   `App_URL`: `https://nama-project-anda.vercel.app` (bisa diisi nanti setelah tahu nama domainnya)
        *   `DB_CONNECTION`: `pgsql`
        *   `DB_HOST`: (Copy dari Neon)
        *   `DB_PORT`: `5432`
        *   `DB_DATABASE`: (Copy dari Neon)
        *   `DB_USERNAME`: (Copy dari Neon)
        *   `DB_PASSWORD`: (Copy dari Neon)
        *   `DB_SSLMODE`: `require` (Penting untuk Neon!)
5.  Klik **Deploy**.

## Langkah 5: Finalisasi (Penting!)
Setelah Deploy sukses, website Anda belum bisa dipakai karena databasenya masih kosong.

1.  Buka website Anda (klik link domain yang dikasih Vercel).
2.  Tambahkan alamat ini di belakang nama domain Anda: `/setup-production?secret=uniga_live_2025`
    *   Contoh: `https://gaji-uniga.vercel.app/setup-production?secret=uniga_live_2025`
3.  Tekan Enter.
4.  Jika sukses, akan muncul tulisan **"Setup Success!"**.

## Selesai!
Sekarang Anda bisa login ke `/admin` dengan akun yang sudah dibuat sebelumnya (jika ada seeder) atau minta bantuan saya lagi jika database masih kosong melompong.
