ROOFTOP CAFE — VERSI PHP

KEBUTUHAN
- PHP 8.1 atau lebih baru
- Ekstensi PDO SQLite dan OpenSSL

KONFIGURASI EMAIL RESET PASSWORD
Sebelum menjalankan server, isi environment variables SMTP di PowerShell (gunakan nilai dari penyedia email Anda):
$env:APP_BASE_URL = 'http://127.0.0.1:8000'
$env:SMTP_HOST = 'smtp.example.com'
$env:SMTP_PORT = '587'
$env:SMTP_ENCRYPTION = 'tls'
$env:SMTP_USERNAME = 'akun-email'
$env:SMTP_PASSWORD = 'password-aplikasi'
$env:SMTP_FROM_EMAIL = 'akun-email@example.com'
$env:SMTP_FROM_NAME = 'Rooftop Cafe'
Lalu jalankan PHP server pada terminal yang sama. Untuk hosting, atur APP_BASE_URL dan SMTP variables di konfigurasi environment hosting. Tanpa SMTP yang valid, tautan reset tidak akan terkirim. Reset berlaku 30 menit, hanya sekali pakai, dan dibatasi satu permintaan per email per menit.

CARA MENJALANKAN DI WINDOWS
1. Ekstrak folder project dan buka di Visual Studio Code.
2. Buka Terminal > New Terminal, pastikan terminal berada di folder rooftop-cafe-php.
3. Untuk komputer ini saja: php -S 127.0.0.1:8000 router.php lalu buka http://127.0.0.1:8000.
4. Untuk perangkat lain di Wi-Fi yang sama, jalankan: .\run-wifi.ps1
5. Jika PowerShell memblokir script, jalankan: powershell -ExecutionPolicy Bypass -File .\run-wifi.ps1
6. Untuk kamera, buka http://localhost:8000 di laptop. Untuk ponsel/perangkat lain, buka URL IP Wi-Fi yang ditampilkan script. Izinkan PHP pada jaringan Private jika Windows Firewall meminta izin.
7. URL halaman: /, /menu, /outlet, dan /about.

Jangan gunakan ekstensi Live Server untuk versi PHP; Live Server hanya menyajikan berkas statis dan tidak menjalankan PHP. Semua perangkat harus tersambung ke Wi-Fi yang sama. Alamat IP dapat berubah jika router memberi alamat baru.

Cara tes presensi memakai satu kamera laptop: login sebagai karyawan di laptop melalui http://localhost:8000 dan tekan Buka pemindai QR. Login sebagai admin di ponsel pada URL IP Wi-Fi yang ditampilkan script, tampilkan QR di dashboard admin, lalu arahkan kamera laptop ke QR di layar ponsel. Presensi yang berhasil akan tampil di dashboard admin. Ponsel sendiri tetap tidak dapat memakai kamera melalui URL IP HTTP; jika ingin ponsel yang memindai, gunakan HTTPS.

STRUKTUR HALAMAN
- home.php, menu.php, outlet.php, dan about.php berisi tampilan masing-masing halaman agar mudah diedit terpisah.
- index.php mengatur login, sesi, database, dan memilih halaman yang ditampilkan.
- router.php mengarahkan URL /menu, /outlet, dan /about saat memakai server PHP lokal. .htaccess mengatur URL yang sama pada Apache.

PENGGUNAAN
- Kunjungan pertama meminta pembuatan akun admin pertama. Gunakan password minimal 10 karakter.
- Login admin: tambah/edit/nonaktifkan akun karyawan, lihat data presensi dan payroll, hapus catatan presensi, ubah tarif per jam, dan tampilkan QR presensi.
- Karyawan mendaftar sendiri atau dibuatkan admin, lalu login untuk memindai QR pada layar admin.
- Scan QR satu kali saat masuk. Jam pulang otomatis tercatat setelah 8 jam.
- Data tersimpan di storage/rooftop.sqlite. Simpan salinan cadangan secara berkala.

BATASAN / SETUP PRODUKSI
- Pendaftaran karyawan memakai email dan password. Login Google memerlukan kredensial OAuth dan callback URL milik deployment.
- QR dibuat melalui layanan QR eksternal; browser karyawan perlu kamera dan akses HTTPS (localhost juga didukung).
- Database SQLite cocok untuk prototipe/deployment kecil. Untuk banyak perangkat serentak, gunakan MySQL/PostgreSQL dan hosting HTTPS.
- Jalankan melalui router.php agar folder storage tidak dapat diminta langsung melalui server PHP bawaan.
