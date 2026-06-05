# J-Cert Pendaftaran (Registration) CMS - Implementation Guide

## Overview
Sistem CMS lengkap untuk mengelola data pendaftaran ujian J-Cert. Sistem ini memungkinkan admin untuk:

1. **Kelola Panduan Registrasi** - 5 langkah panduan pendaftaran
2. **Kelola Batch Pendaftaran** - Periode pendaftaran ujian dengan jadwal lengkap
3. **Dukungan Multi-Bahasa** - Semua konten dalam 3 bahasa (Indonesia, English, Jepang)
4. **Informasi Requirement** - Kelola persyaratan dan daftar dokumen

---

## Data Models

### RegistrationGuide Model
Menyimpan panduan langkah demi langkah untuk proses pendaftaran:
- `step_number` - Nomor langkah (1-10)
- `title` (translatable) - Judul langkah
- `description` (translatable) - Deskripsi singkat
- `instructions` (translatable) - Instruksi detail
- `sort_order` - Urutan tampilan
- `is_active` - Status aktif/non-aktif

### RegistrationBatch Model
Menyimpan informasi batch/periode pendaftaran ujian:
- `batch_number` - Nomor urut batch (1, 2, 3)
- `batch_name` (translatable) - Nama batch (misal: "Periode 1 (Maret)")
- `description` (translatable) - Deskripsi batch
- `registration_start_date` - Tanggal pembukaan pendaftaran
- `registration_end_date` - Tanggal penutupan pendaftaran
- `exam_date` - Tanggal ujian
- `max_participants` - Kapasitas maksimal peserta
- `current_participants` - Jumlah peserta yang sudah terdaftar
- `fee_amount` - Biaya pendaftaran
- `requirements` (translatable) - Persyaratan pendaftaran
- `document_checklist` (translatable) - Daftar dokumen yang diperlukan
- `sort_order` - Urutan tampilan
- `is_active` - Status aktif/non-aktif

---

## Database Tables

### registration_guides table
| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| id | id | - | Primary key |
| step_number | tinyint | - | Step number (1-10) |
| title | json | - | Translatable title |
| description | json | - | Translatable description |
| instructions | json | - | Translatable detailed instructions |
| sort_order | smallint | - | Display order |
| is_active | boolean | - | Active status |
| created_at | timestamp | - | Creation time |
| updated_at | timestamp | - | Update time |

### registration_batches table
| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| id | id | - | Primary key |
| batch_number | smallint | - | Unique batch number |
| batch_name | json | - | Translatable batch name |
| description | json | Yes | Translatable description |
| registration_start_date | date | - | Registration opens |
| registration_end_date | date | - | Registration closes |
| exam_date | date | - | Exam date |
| max_participants | int | - | Max capacity |
| current_participants | int | - | Current registrations |
| fee_amount | decimal | Yes | Registration fee |
| requirements | json | Yes | Translatable requirements |
| document_checklist | json | Yes | Translatable document list |
| sort_order | smallint | - | Display order |
| is_active | boolean | - | Active status |
| created_at | timestamp | - | Creation time |
| updated_at | timestamp | - | Update time |

---

## Step-by-Step Setup

### 1. Run Migrations
```bash
php artisan migrate
```

Akan membuat 2 tabel baru:
- `registration_guides` (5 langkah panduan)
- `registration_batches` (periode pendaftaran)

### 2. Seed Sample Data
```bash
php artisan db:seed --class=RegistrationSeeder
```

Atau untuk seed semua data:
```bash
php artisan db:seed
```

Sample data termasuk:
- 5 langkah panduan pendaftaran dengan penjelasan detail
- 3 batch periode: Maret, Juli, November
- Semua terjemahan dalam 3 bahasa

### 3. Akses Admin Panel
- URL: `http://localhost:8000/admin`
- Login dengan kredensial admin
- Navigasi ke grup "Registration Management"

---

## CMS Management (Filament Admin)

### 1. Registration Guides
**Path:** Admin → Registration Management → Registration Guides

**Fitur:**
- ✅ Tambah/Edit/Hapus panduan registrasi
- ✅ Kelola 5 langkah pendaftaran
- ✅ Multi-language support (ID, EN, JA)
- ✅ Detail instruksi untuk setiap langkah
- ✅ Sort order dan active/inactive toggle

**Form Fields:**
- Step Number (1-10, unique)
- Title (translatable)
- Description (translatable)
- Detailed Instructions (translatable)
- Sort Order
- Active Toggle

**Tabel Columns:**
- Step Number (searchable, sortable)
- Title (searchable, sortable)
- Description (preview)
- Sort Order (sortable)
- Active Status (sortable)
- Created At (toggleable)

### 2. Registration Batches
**Path:** Admin → Registration Management → Registration Batches

**Fitur:**
- ✅ Tambah/Edit/Hapus batch pendaftaran
- ✅ Kelola jadwal pembukaan/penutupan pendaftaran
- ✅ Kelola jadwal ujian
- ✅ Tracking jumlah peserta
- ✅ Kelola persyaratan dan daftar dokumen
- ✅ Multi-language support

**Form Sections:**

1. **Batch Information**
   - Batch Number (unique)
   - Batch Name (ID, EN, JA)
   - Description (ID, EN, JA)

2. **Important Dates**
   - Registration Opens (date picker)
   - Registration Closes (date picker)
   - Exam Date (date picker)

3. **Capacity & Fee**
   - Max Participants
   - Current Registrations (read-only)
   - Registration Fee

4. **Requirements & Documents**
   - Requirements (ID, EN, JA)
   - Document Checklist (ID, EN, JA)

5. **Settings**
   - Sort Order
   - Active Toggle

**Tabel Columns:**
- Batch # (searchable, sortable)
- Batch Name (searchable, sortable)
- Reg. Opens (date, sortable)
- Reg. Closes (date, sortable)
- Exam Date (date, sortable)
- Registrations (format: current/max)
- Fee (toggleable)
- Sort Order (sortable)
- Active Status (sortable)
- Created At (toggleable)

**Filters:**
- Active Status (ternary filter)

---

## Frontend Implementation

### URL & Routes
Saat ini, link "Pendaftaran Individu" di halaman home mengarah langsung ke:
**http://www.chinagnk.com/html/reg/indiv/indiv.php**

### Menu Navigation
- Menu "Alur Pendaftaran" telah dihapus dari menu bar
- Link "Pendaftaran Individu" sekarang membuka sistem registrasi eksternal

### Sample Data

**Registration Guides (5 Langkah):**
1. Siapkan Data Diri - Persiapan dokumen dan informasi
2. Isi Form Pendaftaran - Pengisian formulir online
3. Pilih Lokasi & Jadwal Ujian - Seleksi tempat dan waktu
4. Verifikasi & Bayar Biaya - Konfirmasi data dan pembayaran
5. Cetak Kartu Ujian - Unduh dan cetak bukti pendaftaran

**Registration Batches (3 Periode):**
1. Periode 1 (Maret) - Pendaftaran: Jan-Feb, Ujian: 15 Maret
2. Periode 2 (Juli) - Pendaftaran: Mei-Juni, Ujian: 19 Juli
3. Periode 3 (November) - Pendaftaran: Sept-Okt, Ujian: 15 November

Setiap batch memiliki:
- Biaya: IDR 500.000
- Kapasitas maksimal: 1.000 peserta
- Persyaratan lengkap dalam 3 bahasa
- Daftar dokumen dalam 3 bahasa

---

## Language Files

### Registration Translations
**Files:**
- `lang/id/registration.php` - Bahasa Indonesia
- `lang/en/registration.php` - English
- `lang/ja/registration.php` - 日本語

**Keys:**
```php
'registration_title' => '...'
'registration_intro' => '...'
'registration_schedule' => '...'
'batch_name' => '...'
'exam_date' => '...'
'requirements' => '...'
// ... dll
```

---

## Customization Guide

### 1. Menambah Panduan Baru
1. Admin → Registration Management → Registration Guides → Create
2. Isi Step Number (misal: 6 untuk langkah 6)
3. Isi Title, Description, Instructions untuk setiap bahasa
4. Set sort order
5. Klik Save

### 2. Menambah Batch Pendaftaran Baru
1. Admin → Registration Management → Registration Batches → Create
2. Isi informasi batch (nomor, nama untuk 3 bahasa)
3. Atur tanggal pembukaan, penutupan, dan ujian
4. Tentukan kapasitas maksimal dan biaya
5. Isi persyaratan dan daftar dokumen
6. Klik Save

### 3. Update Jumlah Peserta
Untuk tracking peserta yang sudah terdaftar:
1. Edit batch yang ingin diupdate
2. Update field "Current Registrations"
3. Save perubahan

### 4. Menutup Registrasi
- Toggle "is_active" ke OFF untuk menyembunyikan batch
- Atau manual update "Registration Closes" ke tanggal lampau

---

## API & Integration

### Integrasi dengan Sistem Eksternal
Sistem registrasi aktual berada di:
**http://www.chinagnk.com/html/reg/indiv/indiv.php**

CMS Filament ini berfungsi untuk:
- Mengelola informasi panduan dan persyaratan
- Tracking batch dan jadwal pendaftaran
- Publikasi informasi ke frontend

### Frontend Display
Konten dari Filament CMS dapat ditampilkan di frontend dengan:
```php
// Tampilkan semua panduan aktif
$guides = RegistrationGuide::where('is_active', true)
    ->orderBy('sort_order')
    ->get();

// Tampilkan semua batch aktif
$batches = RegistrationBatch::where('is_active', true)
    ->orderBy('sort_order')
    ->get();
```

---

## Tips & Best Practices

1. **Urutan Panduan:** Gunakan sort_order (1-5) untuk memastikan urutan yang benar
2. **Urutan Batch:** Gunakan sort_order untuk menampilkan batch sesuai urutan yang diinginkan
3. **Multi-Bahasa:** Selalu isi semua 3 bahasa (ID, EN, JA)
4. **Tanggal Akurat:** Pastikan tanggal pendaftaran dan ujian sesuai kalender resmi
5. **Biaya Tepat:** Update fee amount jika ada perubahan biaya
6. **Kapasitas Realistis:** Set max_participants sesuai kapasitas ruang ujian
7. **Dokumentasi Lengkap:** Pastikan daftar dokumen selalu up-to-date
8. **Active Toggle:** Gunakan untuk hide batch tanpa menghapus data

---

## Troubleshooting

### Panduan tidak muncul di halaman
- Pastikan `is_active` = TRUE
- Check sort_order (harus ≥ 0)
- Clear cache: `php artisan cache:clear`

### Batch registrasi tidak tampil
- Verifikasi `is_active` = TRUE
- Check tanggal (jangan di masa lalu jika belum ditutup)
- Pastikan registration_start_date sudah tiba

### Translasi tidak bekerja
- Pastikan file lang/*/registration.php ada
- Check locale setting
- Pastikan JSON format benar dalam database

---

## File-file yang Dibuat

### Models
- `app/Models/RegistrationGuide.php`
- `app/Models/RegistrationBatch.php`

### Migrations
- `database/migrations/2026_05_26_000006_create_registration_guides_table.php`
- `database/migrations/2026_05_26_000007_create_registration_batches_table.php`

### Filament Resources
- `app/Filament/Resources/RegistrationGuideResource.php`
- `app/Filament/Resources/RegistrationGuideResource/Pages/{List,Create,Edit}.php`
- `app/Filament/Resources/RegistrationBatchResource.php`
- `app/Filament/Resources/RegistrationBatchResource/Pages/{List,Create,Edit}.php`

### Language Files
- `lang/id/registration.php`
- `lang/en/registration.php`
- `lang/ja/registration.php`

### Seeder
- `database/seeders/RegistrationSeeder.php`

### Updated Files
- `database/seeders/DatabaseSeeder.php` (added RegistrationSeeder call)
- `lang/id/menu.php` (removed 'process')
- `lang/en/menu.php` (removed 'process')
- `lang/ja/menu.php` (removed 'process')
- `resources/views/partials/header.blade.php` (removed process link)
- `resources/views/frontend/home.blade.php` (updated registration link)

---

## Quick Start Checklist

- [ ] Run migrations: `php artisan migrate`
- [ ] Seed data: `php artisan db:seed`
- [ ] Clear cache: `php artisan cache:clear`
- [ ] Access admin: `/admin` → Registration Management
- [ ] View Registration Guides
- [ ] View Registration Batches
- [ ] Test edit functionality
- [ ] Verify translations display correctly

---

## Environment Notes

**External Registration System:**
- URL: http://www.chinagnk.com/html/reg/indiv/indiv.php
- Function: Handles actual exam registration form submission
- Scope: User data validation, payment processing, ticket generation

**Internal CMS:**
- Manages registration guidelines and schedules
- Displays information on public website
- Admin control panel for content management

---

Untuk pertanyaan atau bantuan lebih lanjut, silakan hubungi tim development!
