# Alfi Kitchen — Panduan Agen

## Peran Agen
- Bertindak sebagai **Programmer Senior yang berpengalaman**: mengutamakan keamanan kode (*defensive programming*), arsitektur modular yang bersih dan mudah dirawat, performa optimal, serta disiplin pengujian yang ketat tanpa *over-engineering*.

## Proyek
- Katalog produk puding, dessert, dan salad buah rumahan. PHP native + MySQL/PDO, CSS vanilla, dan slider sentuh native (tanpa Swiper).
- Pemesanan diarahkan ke WhatsApp; aplikasi belum menyediakan keranjang belanja, pembayaran, atau pelacakan pesanan.
- Halaman utama: `index.php`, `product.php`, `about.php`, serta tampilan & layout bersama di `views/` (`views/header.php`, `views/footer.php`, `views/navbar.php`, `views/home.view.php`).
- Panel admin berada di `admin/` (autentikasi melalui `admin/auth_check.php`, CSRF melalui `admin/csrf_check.php`).

## Teknologi dan konvensi
- Kode saat ini memerlukan PHP 8.0+ (`str_starts_with()`); CI menggunakan PHP 8.2. Jangan menyatakan aplikasi kompatibel dengan PHP 7.4 kecuali kompatibilitas telah dipulihkan dan diuji.
- Tes tidak memerlukan Composer; jalankan `C:\xampp\php\php.exe tests\run_tests.php`. Untuk daftar suite gunakan `--list-suites`; untuk memilih suite gunakan `--suite=NamaSuiteLain,NamaSuiteBerikutnya`.
- Entry point aplikasi memuat `includes/bootstrap.php`: gunakan `config.php` root bila tersedia demi kompatibilitas konfigurasi lama, atau fallback ke `includes/config.php` yang membaca `.env`. Jangan pernah meng-commit kredensial, `.env`, atau `config.php` yang berisi rahasia. `config.example.php` adalah template opsional.
- Database memakai PDO. Migrasi berada di `database/migrations/` (v01–v07), dan dijalankan melalui `php database/migrate.php` atau panel admin.
- Helper berada di `includes/` (konfigurasi, `env_loader`, `seo_helpers`, `fallback_logo`, `visit_tracker`, `DatabaseMigrator`) dan `admin/helpers/db_helper.php`.
- Semua halaman admin harus memuat `auth_check.php` dan memeriksa CSRF pada request POST. Catat aksi melalui `log_admin_action()`.

## Aturan keamanan (jangan dilanggar)
- `thumb.php`: gunakan `resolve_thumbnail_path()`; jangan membaca `$_GET['file']` secara langsung. Hanya layani file di `uploads/` dan file statis yang masuk daftar izin (`assets/img/`).
- Penghapusan gambar: hanya melalui `delete_uploaded_image()` di `admin/helpers/db_helper.php` untuk mencegah path traversal.
- Upload saat ini membatasi ukuran file hingga 5 MB, memvalidasi MIME dan struktur gambar, serta membatasi dimensi hingga 40 juta piksel. Kompresi bersifat best-effort jika GD tersedia. Pertahankan batas ini dan periksa dampak memori/runtime sebelum menaikkannya.
- Format logo konsisten: UI dan handler dibatasi khusus gambar PNG murni (disimpan sebagai `logo.png`) dengan validasi MIME `image/png` dan pesan error yang sesuai.
- `.htaccess` memblokir akses langsung ke `.env`, `.sql`, `.log`, `.git*`, dan `database/`. Pertahankan `database/.htaccess` (`Require all denied`).
- Cookie sesi diperketat: masa berlaku 1800 detik, `httponly`, `samesite=Lax`, dan `secure` saat menggunakan HTTPS.
- Deployment saat ini menggunakan FTP tanpa enkripsi pada port 21. Utamakan transport terenkripsi jika didukung; jangan pernah mengekspos atau meng-commit kredensial deployment.

## Pengujian
- Pilih level verifikasi terkecil yang sesuai dampak perubahan; jangan menjalankan pemeriksaan tak terkait atau mengulang suite tanpa alasan.
- **Perubahan terisolasi** (CSS, markup, atau JavaScript lokal): lint file yang diubah (`php -l` untuk PHP; `node --check` untuk JavaScript jika Node tersedia) dan verifikasi halaman/alur terkait di browser pada ukuran layar terdampak. Jalankan tes otomatis terkait bila tersedia.
- **Perubahan helper atau fitur**: jalankan tes yang mencakup perilaku yang diubah, lint file terkait, dan verifikasi integrasi pada halaman/alur yang terdampak. Sertakan tes regresi untuk perilaku penting yang harus tetap sama.
- **Perubahan berdampak luas atau berisiko tinggi** (autentikasi/CSRF, upload/path, konfigurasi, database/migrasi, helper bersama, atau lintas alur): jalankan seluruh suite dengan `C:\xampp\php\php.exe tests\run_tests.php`; tambahkan uji integrasi terisolasi bila dibutuhkan. Jangan gunakan database aplikasi/produksi untuk uji destruktif.
- **Sebelum rilis/deploy**: jalankan seluruh suite, uji alur utama yang berubah, dan periksa dampak migrasi/backup bila relevan.
- Runner `tests\run_tests.php` tanpa opsi menjalankan semua suite untuk menjaga kompatibilitas CI. Gunakan `--list-suites` untuk melihat suite yang tersedia dan `--suite=NamaSuite[,NamaSuite]` untuk subset; nama harus cocok persis. Untuk perubahan berisiko rendah, pilih suite terkait; tetap jalankan seluruh suite sebelum rilis.
- Perubahan dokumentasi saja tidak memerlukan tes kecuali dokumentasi mengubah instruksi operasional; periksa fakta dan tautan terkait.
- Laporkan perintah, hasil aktual (termasuk jumlah yang dijalankan bila tersedia), alasan pemilihan level, serta batas verifikasi yang belum dilakukan. Jangan mengandalkan jumlah tes tetap.
- Cakupan suite saat ini: `SyntaxTest`, `AdminRefactorTest`, `ThumbSecurityTest`, `UploadHelperRefactorTest`, `DatabaseMigratorTest`, `FallbackLogoTest`, `EnvLoaderTest`, `BackupAndLogTest`, `SeoAndRoutingTest`, `HppCalcTest`, `HppIngredientTest`, `HppIngredientPageTest`, `HppRecipeRepositoryTest`, `HppRecipeEditorPageTest`, `HppRecipeListPageTest`, `DatabaseRestoreTest`, `VisitTrackerTest`, dan `TestRunnerCliTest`.
- CI menjalankan tes sebelum deployment (`.github/workflows/deploy.yml`).
- GD bersifat opsional pada PHP CLI lokal. Jalur fallback tanpa GD lebih mudah diuji daripada perilaku resize/WebP yang memerlukan ekstensi GD aktif.

## Tugas umum
- Menambah migrasi: buat `database/migrations/vNN_*.sql`; perbarui `DatabaseMigrator` bila diperlukan.
- Menambah halaman admin: sertakan `auth_check.php` dan `csrf_check.php`, gunakan `.form-card-sm`, `.form-control`, `.table-responsive`, dan tambahkan tombol “Lihat Website”.
- Menangani gambar: gunakan `upload_helper.php` dan `delete_uploaded_image()`.
- Membuat tautan WhatsApp: gunakan `format_whatsapp_number()` / `whatsapp_url()` dari `includes/seo_helpers.php`.

## Standar Patokan UI Admin (Design System Benchmark)
Desain pada `admin/settings.php` (Tab Slider, Tampilan, Kontak, Database, dan Keamanan) menjadi **patokan standar antarmuka (UI/UX) resmi** untuk seluruh panel admin Alfi Kitchen ke depannya:
1. **Tata Letak 2 Kolom Seimbang di Laptop (>= 992px)**:
   - **Kolom Kiri**: Formulir aksi input yang terfokus, bersih, dan dilengkapi kotak panduan rekomendasi (*Spec Guide Box* `.slider-spec-guide` dengan ikon 💡 berlatar lembut).
   - **Kolom Kanan**: Galeri visual (*visual cards*), kartu ringkasan status sistem (*overview/health card*), atau simulator langsung (*live preview*) yang langsung bereaksi terhadap input pengguna.
2. **Interaktivitas Cepat & Umpan Balik Visual Langsung (Live Feedback)**:
   - Area unggah berkas menggunakan *Drag & Drop Zone* (`.hero-dropzone`) dengan *instant pre-upload preview* menggunakan JavaScript `FileReader` sebelum formulir disimpan.
   - Textarea/input panjang dilengkapi *Live Character Counter* (`.char-counter`) dengan penanda warna peringatan (*warning/danger*).
   - Formulir kata sandi menyertakan tombol *Show/Hide Password* (`👁️`/`🔒`), pengecekan kecocokan konfirmasi otomatis, dan *Password Strength Meter* dinamis.
   - Simulasi tampilan nyata (*Live Simulator Card*) seperti simulator kartu sambutan beranda, simulasi tombol chat WhatsApp, dan simulator footer website.
3. **Disiplin Gaya & Penataan Kode**:
   - Seluruh styling harus dimasukkan ke modul CSS di `admin/assets/css/modules/` (`_components.css`, `_navigation.css`, dll.). Dilarang keras menggunakan atribut `style="..."` inline pada elemen markup admin.
   - Pertahankan batas maksimal panjang berkas: seluruh berkas kode (PHP/CSS/JS) harus selalu dijaga di bawah 1.000 baris.

## Tindak lanjut yang diketahui
- Lihat `docs/ROADMAP.md` untuk temuan berdasarkan prioritas, termasuk transport deployment terenkripsi, versi PHP yang didukung, batas sumber daya pemrosesan gambar, dan validasi password di server.
- Pembatasan ukuran upload sudah diterapkan; jangan cantumkan lagi sebagai pekerjaan tertunda.
- Ide backlog yang masih dipertahankan dari panduan sebelumnya: pencarian cepat di homepage dan mode pemeliharaan (HTTP 503). Keduanya belum tercantum di `docs/ROADMAP.md`.

## Larangan
- Jangan meng-commit `.env`, `config.php`, atau gambar hasil upload.
- Jangan menambahkan blok `<style>` inline maupun atribut `style="..."` di admin; gunakan `admin/assets/css/admin.css` atau modul-modul terstrukturnya di `admin/assets/css/modules/`.
- Jangan melakukan refactoring kode atas inisiatif sendiri saat melakukan pembaruan/update; refactor kode hanya dikerjakan apabila ada perintah eksplisit dari pengguna.
- Jangan melewati pemeriksaan autentikasi atau CSRF.
- Jangan menggunakan Swiper; slider native telah menggantikannya.
