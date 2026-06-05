# J-Cert Features/Introductions Page - CMS Implementation Guide

## Overview
Anda telah berhasil setup sistem CMS lengkap untuk halaman Pengenalan J-Cert menggunakan Filament. Sistem ini mencakup:

1. **Exam Levels** - Level-level ujian (C2, C1, B2, B1, A2.2, A2.1)
2. **Exam Question Forms** - Bentuk soal ujian (Listening, Writing/Vocabulary/Grammar, Sociocultural)
3. **Exam Sections & Time** - Jenis soal dan waktu ujian untuk setiap level
4. **Frontend Page** - Halaman publik yang menampilkan data dengan UI yang menarik

---

## Step-by-Step Setup Guide

### 1. Run Migrations
Buka terminal di folder project Anda dan jalankan perintah berikut untuk membuat tabel database:

```bash
php artisan migrate
```

### 2. Seed Sample Data (Optional)
Untuk mengisi data sampel ke database:

```bash
php artisan db:seed --class=JCertSeeder
```

Atau untuk seed semua data termasuk user dan page:

```bash
php artisan db:seed
```

---

## CMS Management (Filament Admin Panel)

Akses admin panel di: `http://localhost:8000/admin` (atau URL Anda)

Login dengan kredensial yang ada, lalu Anda akan menemukan 3 menu baru di grup "J-Cert Features":

### 1. **Exam Levels** (Level-level Ujian)
Path: Admin → J-Cert Features → Exam Levels

**Fitur:**
- Tambah/Edit/Hapus level ujian (C2, C1, B2, B1, A2.2, A2.1)
- Set JLPT equivalent (N1, N2, N3, N4, N5)
- Deskripsi standar kualifikasi (dengan dukungan multi-bahasa)
- Urutan tampilan di halaman frontend

**Kolom:**
- Level Code (unik)
- Qualification Standard (translatable)
- JLPT Equivalent
- Sort Order
- Active/Inactive

### 2. **Exam Question Forms** (Bentuk Soal Ujian)
Path: Admin → J-Cert Features → Exam Question Forms

**Fitur:**
- Kelola 3 jenis soal utama:
  - 聴解 (Mendengarkan/Listening)
  - 文字・語彙・文法 (Menulis/Kosakata/Pola Kalimat)
  - 社会文化 (Budaya Masyarakat/Sociocultural)
- Nama dalam bahasa Indonesia, Inggris, dan Jepang
- Deskripsi detail untuk setiap bentuk soal

**Kolom:**
- Type Name (translatable - nama dalam bahasa Indonesia/Inggris/Jepang)
- Japanese Name (nama asli Jepang)
- Description (translatable)
- Sort Order
- Active/Inactive

### 3. **Exam Sections & Time** (Jenis Soal dan Waktu Ujian)
Path: Admin → J-Cert Features → Exam Sections & Time

**Fitur:**
- Kelola durasi setiap bagian ujian
- Hubungan ke Exam Levels (setiap level memiliki beberapa section)
- Hitung otomatis total waktu di halaman frontend

**Kolom:**
- Exam Level (dropdown - pilih level yang sesuai)
- Section Name (translatable)
- Duration Minutes (waktu dalam menit)
- Sort Order
- Active/Inactive

---

## Frontend Display

### URL & Access
**Halaman Features:** `http://localhost:8000/{locale}/features`
- `http://localhost:8000/id/features` - Bahasa Indonesia
- `http://localhost:8000/en/features` - English
- `http://localhost:8000/ja/features` - 日本語

### Struktur Halaman (sesuai referensi)
1. **Section A - Pengenalan (Introduction)**
   - Deskripsi singkat tentang J-Cert
   - Sumber: File translasi `lang/{locale}/features.php`

2. **Section B - Level-level Ujian**
   - Tabel menampilkan semua Exam Levels
   - Kolom: Level, JLPT Equivalent, Qualification Standard
   - Color-coded badges untuk setiap level

3. **Section C - Bentuk Soal Ujian**
   - 3 cards yang menampilkan exam question forms
   - Nama Jepang, nama translatable, dan deskripsi
   - Design yang responsif dengan hover effect

4. **Section D - Jenis Soal dan Waktu Ujian**
   - Accordion view yang dapat di-expand untuk setiap level
   - Tabel menampilkan section name dan duration
   - Automatic total time calculation
   - Info tambahan: biaya ujian (Rp. 400.000,-)

---

## Multi-Language Support

Sistem mendukung 3 bahasa: Indonesia (id), English (en), dan Japanese (ja)

### Translation Files Location
- `lang/id/features.php` - Bahasa Indonesia
- `lang/en/features.php` - English
- `lang/ja/features.php` - 日本語

### Key Translation Fields
- Introduction title & descriptions
- Level labels
- Question form titles
- Time labels
- Additional information

Untuk menambah/mengubah terjemahan, edit file-file di atas, tidak perlu restart aplikasi.

---

## Data Model Structure

### ExamLevel Model
```php
- id
- level_code (string, unique) - C2, C1, B2, B1, A2.2, A2.1
- qualification_standard (json, translatable)
- jlpt_equivalent (string, nullable)
- sort_order (integer)
- is_active (boolean)
- timestamps
- has_many: sections
```

### ExamQuestionForm Model
```php
- id
- type_name (json, translatable) - Listening, Writing, etc.
- japanese_name (string) - 聴解, 文字・語彙・文法, etc.
- description (json, translatable)
- sort_order (integer)
- is_active (boolean)
- timestamps
```

### ExamSection Model
```php
- id
- exam_level_id (foreign key)
- section_name (json, translatable)
- duration_minutes (integer)
- sort_order (integer)
- is_active (boolean)
- timestamps
- belongs_to: examLevel
```

---

## Customization Guide

### 1. Menambah Level Baru
1. Admin → J-Cert Features → Exam Levels → Create
2. Isi Level Code (misal: B3)
3. Isi Qualification Standard untuk semua bahasa
4. Set Sort Order dan JLPT Equivalent
5. Klik Save

### 2. Menambah Section ke Level Tertentu
1. Admin → J-Cert Features → Exam Sections & Time → Create
2. Pilih Exam Level dari dropdown
3. Isi Section Name untuk semua bahasa
4. Isi Duration Minutes
5. Set Sort Order dan Active status
6. Klik Save
7. Total waktu akan otomatis dihitung di halaman frontend

### 3. Mengubah Tampilan/Styling
Edit file: `resources/views/frontend/features.blade.php`

**Styling untuk setiap level:**
```css
.level-c2 { background-color: #d32f2f; }
.level-c1 { background-color: #f57c00; }
.level-b2 { background-color: #fbc02d; color: #333; }
.level-b1 { background-color: #388e3c; }
.level-a2-2 { background-color: #1976d2; }
.level-a2-1 { background-color: #5bbdd6; }
```

---

## Tips & Best Practices

1. **Urutan Tampilan:** Gunakan `sort_order` untuk mengatur urutan tampilan. Angka lebih kecil muncul lebih atas.

2. **Multi-Language:** Saat edit di Filament, Anda akan melihat tab untuk setiap bahasa. Pastikan semua bahasa terisi.

3. **Active/Inactive:** Gunakan toggle `is_active` untuk menyembunyikan item tanpa menghapusnya.

4. **Validasi:** 
   - Level code harus unik
   - Semua field required ditandai dengan asterisk (*)
   - Durasi harus berupa angka

5. **Performance:** 
   - Data di-cache, jadi perubahan mungkin butuh refresh browser
   - Gunakan `php artisan cache:clear` jika data tidak terupdate

---

## Sample Data

Seeder `JCertSeeder` sudah menyediakan data sampel lengkap:
- 6 exam levels (C2, C1, B2, B1, A2.2, A2.1)
- 3 exam question forms
- 18 exam sections dengan durasi yang sesuai referensi

Jika ingin reset data, jalankan:
```bash
php artisan migrate:refresh --seed
```

---

## Troubleshooting

### Data tidak muncul di halaman frontend
- Pastikan `is_active` di-set ke true
- Clear cache: `php artisan cache:clear`
- Refresh browser (Ctrl+Shift+R)

### Filament menu tidak muncul
- Publish assets: `php artisan filament:assets`
- Clear cache: `php artisan cache:clear`

### Translation tidak bekerja
- Pastikan file translasi ada di `lang/{locale}/features.php`
- Check locale setting di `.env` atau browser language

### Migrasi error
- Pastikan database sudah dibuat
- Check `config/database.php` untuk konfigurasi database
- Jalankan `php artisan migrate --fresh` untuk reset

---

## File-file yang Dibuat

### Models
- `app/Models/ExamLevel.php`
- `app/Models/ExamQuestionForm.php`
- `app/Models/ExamSection.php`

### Migrations
- `database/migrations/2026_05_26_000001_create_exam_levels_table.php`
- `database/migrations/2026_05_26_000002_create_exam_question_forms_table.php`
- `database/migrations/2026_05_26_000003_create_exam_sections_table.php`

### Filament Resources & Pages
- `app/Filament/Resources/ExamLevelResource.php`
- `app/Filament/Resources/ExamLevelResource/Pages/{Create,Edit,List}*.php`
- `app/Filament/Resources/ExamQuestionFormResource.php`
- `app/Filament/Resources/ExamQuestionFormResource/Pages/{Create,Edit,List}*.php`
- `app/Filament/Resources/ExamSectionResource.php`
- `app/Filament/Resources/ExamSectionResource/Pages/{Create,Edit,List}*.php`

### Frontend
- `resources/views/frontend/features.blade.php`
- `lang/id/features.php`
- `lang/en/features.php`
- `lang/ja/features.php`

### Seeder
- `database/seeders/JCertSeeder.php`

### Updated Files
- `app/Http/Controllers/FrontendController.php` (menambah method features)
- `database/seeders/DatabaseSeeder.php` (call JCertSeeder)
- `lang/id/menu.php`, `lang/en/menu.php`, `lang/ja/menu.php` (translate keys)

---

## Next Steps

1. ✅ Jalankan migrations dan seed data
2. ✅ Akses Filament untuk manage data
3. ✅ Kunjungi `/id/features`, `/en/features`, `/ja/features`
4. ✅ Customize styling dan tampilan sesuai kebutuhan
5. ✅ Tambah/edit data melalui Filament admin panel

---

Untuk pertanyaan atau bantuan lebih lanjut, silakan hubungi tim development!
