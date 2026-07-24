# Dokumen Requirements

## Pendahuluan

Fitur ini membangun **CMS Page Builder** berbasis PHP/Laravel yang terinspirasi dari [pagecms.org](https://pagecms.org), menggunakan package [laravel-paper](https://github.com/JacobJoergensen/laravel-paper) sebagai fondasi. Engine ini memanfaatkan arsitektur ACF Container Engine yang sudah ada (Field + Container) untuk mengelola konten secara terstruktur.

Sistem terdiri dari tiga lapisan utama:
1. **Type** — tipe konten seperti `page`, `blog`, `product`, `ecommerce`, dll.
2. **Section / Field Blueprint** — definisi field beserta validasi, opsi, dan container.
3. **Content** — input data aktual per halaman/entry, disimpan sebagai JSON yang AI-friendly.

---

## Requirements

### Requirement 1 — Manajemen Content Type

**User Story:** Sebagai admin, saya ingin mendefinisikan tipe konten (page, blog, product, ecommerce, dll), agar saya bisa mengorganisir berbagai jenis konten dengan struktur field yang berbeda-beda.

#### Kriteria Penerimaan

1. KETIKA admin membuat tipe konten MAKA sistem HARUS meminta `name`, `slug`, dan `type` (page, blog, product, ecommerce, custom).
2. KETIKA tipe konten disimpan MAKA sistem HARUS menghasilkan `slug` unik secara otomatis dari `name` jika tidak diisi manual.
3. KETIKA admin melihat daftar tipe konten MAKA sistem HARUS menampilkan semua tipe konten aktif beserta icon dan urutan menu.
4. JIKA tipe konten memiliki entry yang sudah ada MAKA sistem TIDAK BOLEH mengizinkan penghapusan tanpa konfirmasi, dan soft delete tetap digunakan.
5. KETIKA tipe konten dibuat MAKA sistem HARUS mendukung konfigurasi `supports` untuk menentukan fitur yang aktif (title, slug, excerpt, featured_image, status, author).

---

### Requirement 2 — Field Blueprint (Definisi Section)

**User Story:** Sebagai admin, saya ingin mendefinisikan field untuk setiap tipe konten menggunakan blueprint builder, agar editor tahu persis data apa yang harus diisi untuk setiap section.

#### Kriteria Penerimaan

1. KETIKA admin mendefinisikan field MAKA sistem HARUS mendukung tipe field berikut: `text`, `textarea`, `wysiwyg`, `number`, `email`, `url`, `date`, `boolean`, `select`, `radio`, `checkbox`, `image`, `gallery`, `file`, `video`, `color`, `container`.
2. KETIKA admin membuat field `text` MAKA sistem HARUS mengizinkan konfigurasi validasi seperti `required`, `max`, `min`, `regex` melalui array `rules`.
3. KETIKA admin membuat field `select` MAKA sistem HARUS mendukung dua sumber opsi: `flat` (array statis JSON) dan `database` (model Eloquent + kolom label/value).
4. KETIKA admin membuat field `container` MAKA sistem HARUS mendukung mode `single`, `multiple`, dan `flexible` sesuai arsitektur ACF Container Engine.
5. KETIKA field memiliki `mode=multiple` atau `mode=flexible` MAKA sistem HARUS menghormati konfigurasi `min` dan `max` item.
6. KETIKA admin mendefinisikan sebuah section (misalnya "Slider") MAKA sistem HARUS mengizinkan pengelompokan beberapa field di dalam satu Container dengan label, deskripsi, dan icon.
7. KETIKA admin menyimpan blueprint field MAKA sistem HARUS menyimpan definisi sebagai JSON yang dapat dibaca oleh AI untuk keperluan generate konten.

---

### Requirement 3 — Section Builder (JSON Schema)

**User Story:** Sebagai admin, saya ingin setiap section menghasilkan JSON schema yang bersih dan dapat dibaca AI, agar AI bisa memahami dan meng-generate konten untuk section tersebut secara otomatis.

#### Kriteria Penerimaan

1. KETIKA sebuah section didefinisikan MAKA sistem HARUS menghasilkan JSON schema yang merepresentasikan struktur field secara lengkap, termasuk tipe, label, rules, dan options.
2. KETIKA field container memiliki `mode=multiple` MAKA JSON schema HARUS menunjukkan bahwa field tersebut berupa array.
3. KETIKA field container memiliki `mode=flexible` MAKA JSON schema HARUS menyertakan semua layout yang tersedia beserta field masing-masing.
4. KETIKA field bertipe `select` dengan sumber `database` MAKA JSON schema HARUS menyertakan contoh opsi yang diambil dari database.
5. KETIKA AI menerima JSON schema MAKA sistem HARUS memastikan schema tersebut cukup deskriptif agar AI dapat menghasilkan data yang valid.

---

### Requirement 4 — Content Entry (Input Halaman)

**User Story:** Sebagai editor, saya ingin mengisi konten untuk sebuah halaman dengan memilih section dan mengisi data ke dalam form dinamis, agar output akhirnya berupa JSON terstruktur yang siap di-render.

#### Kriteria Penerimaan

1. KETIKA editor membuat content entry baru MAKA sistem HARUS menampilkan form dinamis berdasarkan blueprint field yang terdaftar untuk tipe konten tersebut.
2. KETIKA editor menambahkan section ke halaman (misalnya "Slider") MAKA sistem HARUS merender field yang sudah didefinisikan untuk section tersebut.
3. KETIKA field bertipe `wysiwyg` MAKA sistem HARUS merender rich text editor yang terintegrasi.
4. KETIKA editor mengirimkan content entry MAKA sistem HARUS memvalidasi semua field sesuai rules yang telah didefinisikan di blueprint.
5. KETIKA validasi berhasil MAKA sistem HARUS menyimpan data sebagai JSON terstruktur di kolom JSON pada tabel `content_entries`.
6. KETIKA editor menyimpan content entry MAKA sistem HARUS mendukung status `draft` dan `published` dengan timestamp `published_at`.
7. KETIKA halaman memiliki beberapa section MAKA sistem HARUS mengizinkan pengurutan section via drag & drop dan menyimpan urutan ke dalam JSON.

---

### Requirement 5 — Livewire Dynamic Form Engine

**User Story:** Sebagai developer, saya ingin rendering form ditangani oleh komponen Livewire yang dapat digunakan ulang, agar UI bersifat reaktif dan dapat menangani nested container yang kompleks tanpa reload halaman.

#### Kriteria Penerimaan

1. KETIKA field container dengan `mode=multiple` dirender MAKA sistem HARUS mengizinkan editor menambah dan menghapus item secara dinamis tanpa reload halaman.
2. KETIKA field container dengan `mode=flexible` dirender MAKA sistem HARUS mengizinkan editor memilih layout dan menampilkan field yang sesuai secara reaktif.
3. KETIKA nilai field berubah MAKA sistem HARUS memperbarui preview JSON secara real-time di panel debug (opsional, bisa di-toggle).
4. KETIKA nesting lebih dari satu level MAKA sistem HARUS merender container bersarang dengan indentasi visual yang jelas.
5. KETIKA editor mengurutkan item di repeater MAKA sistem HARUS memperbarui urutan item di state Livewire dan mencerminkan perubahan ke JSON final.

---

### Requirement 6 — Integrasi laravel-paper

**User Story:** Sebagai developer, saya ingin menggunakan package laravel-paper sebagai fondasi UI CMS, agar saya mendapatkan tampilan admin panel yang konsisten tanpa membangunnya dari nol.

#### Kriteria Penerimaan

1. KETIKA package diinstall MAKA sistem HARUS mendaftarkan route, view, dan asset dari laravel-paper sesuai dokumentasi.
2. KETIKA admin mengakses CMS MAKA sistem HARUS menggunakan layout dan komponen UI dari laravel-paper.
3. KETIKA laravel-paper menyediakan konfigurasi panel MAKA sistem HARUS meng-extend konfigurasi tersebut untuk mendukung menu Content Types, Fields, dan Content Entries.
4. JIKA laravel-paper tidak mendukung fitur tertentu MAKA sistem HARUS meng-extend dengan Livewire component atau Blade view kustom.

---

### Requirement 7 — Output JSON yang AI-Friendly

**User Story:** Sebagai developer, saya ingin JSON konten yang tersimpan bersifat terstruktur dan deskriptif, agar model AI dapat mem-parse, memahami, dan meng-generate konten untuk section manapun.

#### Kriteria Penerimaan

1. KETIKA konten disimpan MAKA JSON HARUS menyertakan key `_type` untuk setiap item container yang menjelaskan tipe section-nya.
2. KETIKA sebuah section memiliki nested container MAKA JSON HARUS mempertahankan hierarki bersarang tanpa flattening.
3. KETIKA konten di-query via API MAKA sistem HARUS mengembalikan JSON yang sudah di-normalize sesuai schema blueprint.
4. KETIKA AI prompt dibuat untuk sebuah content entry MAKA sistem HARUS dapat meng-inject schema blueprint sebagai context agar AI tahu field apa yang perlu diisi.
5. KETIKA JSON konten dirender ke Blade MAKA sistem HARUS menyediakan helper function atau Blade directive untuk mengakses nested field dengan mudah.

---

### Requirement 8 — Akses & Permissions

**User Story:** Sebagai super admin, saya ingin mengontrol siapa yang dapat mengelola content type, field, dan entry, agar editor hanya memiliki akses ke input konten, bukan konfigurasi blueprint.

#### Kriteria Penerimaan

1. KETIKA pengguna dengan role `admin` mengakses CMS MAKA sistem HARUS mengizinkan akses ke manajemen Content Type dan Field Blueprint builder.
2. KETIKA pengguna dengan role `editor` mengakses CMS MAKA sistem HARUS hanya menampilkan form Content Entry, bukan konfigurasi blueprint.
3. KETIKA pengguna yang tidak berwenang mencoba mengakses route blueprint MAKA sistem HARUS mengembalikan HTTP 403.
4. JIKA proyek menggunakan RoleEnum yang sudah ada MAKA sistem HARUS berintegrasi dengan sistem role di `app/RoleEnum.php`.
