# J-Cert Exam Locations CMS - Implementation Guide

## Overview
Anda telah berhasil setup sistem CMS lengkap untuk mengelola lokasi ujian J-Cert di Indonesia menggunakan Filament. Sistem ini memungkinkan Anda untuk:

1. **Kelola Lokasi Ujian** - Tambah/edit lokasi dengan informasi lengkap
2. **Kelola Ruangan Ujian** - Kelola ruangan dalam setiap lokasi dengan kapasitas peserta
3. **Dukungan Peta** - Integrasi Google Maps dan koordinat geografis
4. **Multi-Bahasa** - Dukungan penuh untuk 3 bahasa (Indonesia, English, Jepang)
5. **Halaman Publik** - Tampilan interaktif lokasi ujian dengan peta Leaflet

---

## Data Models

### ExamLocation Model
Menyimpan informasi lokasi ujian:
- `location_name` (translatable) - Nama tempat ujian
- `address` (translatable) - Alamat lengkap
- `city` - Kota
- `province` - Provinsi
- `zip_code` - Kode pos
- `latitude` - Koordinat latitude (untuk peta)
- `longitude` - Koordinat longitude (untuk peta)
- `contact_person` - Nama penanggung jawab
- `phone_number` - Nomor telepon
- `email` - Email
- `map_url` - URL Google Maps
- `description` (translatable) - Deskripsi tambahan
- `sort_order` - Urutan tampilan
- `is_active` - Status aktif/non-aktif
- Relasi: `hasMany` ExamLocationRoom

### ExamLocationRoom Model
Menyimpan informasi ruangan dalam lokasi:
- `exam_location_id` (FK) - Referensi ke ExamLocation
- `room_name` (translatable) - Nama ruangan
- `max_participants` - Jumlah peserta maksimal
- `sort_order` - Urutan tampilan
- `is_active` - Status aktif/non-aktif
- Relasi: `belongsTo` ExamLocation

---

## Database Tables

### exam_locations table
| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| id | id | - | Primary key |
| location_name | json | - | Translatable name |
| address | json | - | Translatable address |
| city | string | Yes | City name |
| province | string | Yes | Province name |
| zip_code | string | Yes | Postal code |
| latitude | decimal | Yes | Map latitude |
| longitude | decimal | Yes | Map longitude |
| contact_person | string | Yes | Contact person name |
| phone_number | string | Yes | Phone number |
| email | string | Yes | Email address |
| map_url | text | Yes | Google Maps URL |
| description | json | Yes | Translatable description |
| sort_order | integer | - | Display order |
| is_active | boolean | - | Active status |
| created_at | timestamp | - | Creation time |
| updated_at | timestamp | - | Update time |

### exam_location_rooms table
| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| id | id | - | Primary key |
| exam_location_id | bigint | - | Foreign key |
| room_name | json | - | Translatable room name |
| max_participants | integer | - | Maximum capacity |
| sort_order | integer | - | Display order |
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
- `exam_locations`
- `exam_location_rooms`

### 2. Seed Sample Data
```bash
php artisan db:seed --class=ExamLocationSeeder
```

Atau untuk seed semua data:
```bash
php artisan db:seed
```

Sample data termasuk:
- Universitas Negeri Surabaya (dengan 3 ruangan)
- Universitas Indonesia Jakarta (dengan 2 ruangan)
- Universitas Pendidikan Indonesia Bandung (dengan 1 ruangan)

### 3. Akses Admin Panel
- URL: `http://localhost:8000/admin`
- Login dengan kredensial admin
- Navigasi ke grup "J-Cert Features"

---

## CMS Management (Filament Admin)

### 1. Exam Locations
**Path:** Admin → J-Cert Features → Exam Locations

**Fitur:**
- ✅ Tambah/Edit/Hapus lokasi ujian
- ✅ Multi-language support untuk nama dan alamat
- ✅ Kelola informasi kontak (nama, telepon, email)
- ✅ Kelola koordinat peta (latitude, longitude)
- ✅ Tambah URL Google Maps
- ✅ Deskripsi tambahan
- ✅ Sort order dan active/inactive toggle

**Form Sections:**
1. **Location Information**
   - Location Name (translatable)
   - City, Province, Zip Code
   - Full Address (translatable)
   - Description (translatable)

2. **Contact Information**
   - Contact Person
   - Phone Number
   - Email Address

3. **Map Information**
   - Latitude & Longitude
   - Google Maps URL

4. **Settings**
   - Sort Order
   - Active Toggle

**Tabel Columns:**
- Location Name (searchable, sortable)
- City (searchable, sortable)
- Contact Person (searchable)
- Phone Number (with icon)
- Sort Order (sortable)
- Active Status (sortable)
- Created At (toggleable)

### 2. Exam Rooms
**Path:** Admin → J-Cert Features → Exam Rooms

**Fitur:**
- ✅ Tambah/Edit/Hapus ruangan
- ✅ Link ke lokasi ujian (dropdown)
- ✅ Nama ruangan multi-bahasa
- ✅ Kapasitas peserta maksimal
- ✅ Sort order
- ✅ Active/inactive toggle

**Form Fields:**
- Exam Location (dropdown, required)
- Room Name (translatable, required)
- Max Participants (numeric, required)
- Sort Order
- Active Toggle

**Tabel Columns:**
- Location (searchable, sortable)
- Room Name (searchable, sortable)
- Max Participants (numeric, sortable)
- Sort Order (sortable)
- Active Status (sortable)
- Created At (toggleable)

**Filters:**
- Location (select filter)
- Active Status (ternary filter)

---

## Frontend Display

### URL & Routes
- **Route Name:** `locations`
- **URL:** `/{locale}/locations`
- **Examples:**
  - `http://localhost:8000/id/locations` - Bahasa Indonesia
  - `http://localhost:8000/en/locations` - English
  - `http://localhost:8000/ja/locations` - 日本語

### Halaman Features
Halaman locations menampilkan:

1. **Header**
   - Judul halaman
   - Deskripsi singkat

2. **Location Cards Grid**
   - Card untuk setiap lokasi dengan info:
     - Nama lokasi
     - Kota & Provinsi
     - Penanggung jawab & kontak
     - Alamat lengkap
     - Daftar ruangan dengan kapasitas
     - Deskripsi
     - Tombol buka peta Google Maps
   - Hover effect dengan shadow animation
   - Responsive grid (3 columns desktop, 1 mobile)

3. **Interactive Map**
   - Leaflet map menampilkan semua lokasi
   - Marker untuk setiap lokasi
   - Popup dengan info saat diklik
   - Zoom otomatis ke semua lokasi

4. **Information Banner**
   - Catatan penting untuk menghubungi penanggung jawab

### Design Features
- **Color Scheme:** Biru (#5bbdd6) sesuai dengan J-Cert theme
- **Responsive Design:** Mobile-first approach
- **Interactive Elements:**
  - Cards dengan hover effect
  - Clickable phone/email links
  - Expandable rooms list
  - Interactive map with markers

### Mobile Responsiveness
- Grid layout adapts: 3 cols → 2 cols → 1 col
- Map height reduced untuk mobile (350px vs 500px)
- Optimized card layout
- Touch-friendly buttons dan links

---

## Backend Controller

### FrontendController::locations()
```php
public function locations($locale)
{
    $locations = ExamLocation::where('is_active', true)
        ->with(['rooms' => function ($query) {
            $query->where('is_active', true)->orderBy('sort_order');
        }])
        ->orderBy('sort_order')
        ->get();

    return view('frontend.locations', compact('locations'));
}
```

**Logic:**
- Fetch semua lokasi yang aktif
- Eager load ruangan yang aktif, sorted by sort_order
- Pass ke view
- Hanya menampilkan data aktif di frontend

---

## Translation Keys

### Menu Translations
```php
'locations' => 'Lokasi Ujian', // ID
'locations' => 'Test Locations', // EN
'locations' => '試験会場', // JA
```

### Locations Page (lang/*/locations.php)
```php
'page_description' => '...',
'contact_person' => 'Penanggung Jawab',
'address' => 'Alamat',
'rooms' => 'Ruangan',
'max_participants' => 'Peserta Maksimal',
'open_map' => 'Buka Peta',
'locations_map' => 'Peta Lokasi Ujian',
'important_note' => 'Catatan Penting',
'contact_for_confirmation' => '...',
'no_locations' => '...',
```

---

## Sample Data

### Seeder Data (ExamLocationSeeder)
Mencakup 3 lokasi dengan detail lengkap:

1. **Universitas Negeri Surabaya** (Surabaya, Jawa Timur)
   - Contact: Dra. Parastuti, M.Pd., M.Ed.
   - Phone: +62 812-3035-3457
   - Rooms: 3
     - Laboratorium Bahasa T1 (32 peserta)
     - Ruang Perpustakaan Lantai 4 (60 peserta)
     - Ruang Auditorium Lantai 4 (200 peserta)

2. **Universitas Indonesia** (Jakarta, DKI Jakarta)
   - Contact: Dr. Sasaki Yamamoto
   - Phone: +62 21-3193-0000
   - Rooms: 2
     - Ruang Kelas A101 (40 peserta)
     - Ruang Kelas A102 (40 peserta)

3. **Universitas Pendidikan Indonesia** (Bandung, Jawa Barat)
   - Contact: Prof. Rina Hartini, M.A., Ph.D.
   - Phone: +62 274-550-711
   - Rooms: 1
     - Lab Bahasa Terpadu (50 peserta)

---

## Customization Guide

### 1. Menambah Lokasi Baru
1. Admin → J-Cert Features → Exam Locations → Create
2. Isi semua field untuk setiap bahasa (ID, EN, JA)
3. Masukkan koordinat latitude/longitude (bisa dari Google Maps)
4. Paste URL dari Google Maps
5. Set sort order
6. Klik Save

### 2. Menambah Ruangan ke Lokasi
1. Admin → J-Cert Features → Exam Rooms → Create
2. Pilih lokasi dari dropdown
3. Isi nama ruangan untuk semua bahasa
4. Masukkan kapasitas maksimal peserta
5. Set sort order
6. Klik Save

### 3. Mengganti Map Provider
Default menggunakan OpenStreetMap + Leaflet. Untuk Google Maps:
```javascript
L.tileLayer('https://{s}.google.com/maps/vt?...', {
    // Google Maps layer options
}).addTo(map);
```

### 4. Mengubah Styling
Edit CSS di `resources/views/frontend/locations.blade.php`:
- `.location-card` - Card styling
- `.location-header` - Header background
- `.locations-grid` - Grid layout
- `.location-map` - Map container

---

## APIs & Coordinates

### Mendapatkan Coordinates
Gunakan Google Maps untuk mendapatkan koordinat:
1. Buka https://maps.google.com
2. Klik lokasi atau cari alamat
3. Klik kanan → Copy coordinates
4. Paste ke latitude & longitude fields

### Map URL
Dari Google Maps share:
1. Klik Share button
2. Copy link
3. Paste ke map_url field
4. URL akan otomatis terbuka saat user klik "Buka Peta"

### Map Libraries
- **Frontend Map:** Leaflet.js + OpenStreetMap
- **Leaflet Version:** 1.9.4
- **CDN:** cdnjs.cloudflare.com

---

## Tips & Best Practices

1. **Urutan Lokasi:** Gunakan sort_order (ascending) untuk mengatur urutan tampilan
2. **Ruangan Terurut:** Setiap ruangan di-sort sesuai sort_order-nya
3. **Multi-Bahasa:** Selalu isi semua 3 bahasa (ID, EN, JA)
4. **Koordinat:** Penting untuk fitur peta. Gunakan format decimal (misal: -7.2515)
5. **Nomor Telepon:** Format internasional rekomendasi (misal: +62 812-3035-3457)
6. **Google Maps:** Gunakan URL dari Google Maps untuk link yang reliable
7. **Active Toggle:** Gunakan untuk hide lokasi tanpa menghapus data
8. **Cache:** Clear cache jika perubahan tidak terlihat di frontend

---

## Troubleshooting

### Lokasi tidak muncul di halaman frontend
- Pastikan `is_active` di-set ke TRUE
- Check sort_order (harus ≥ 0)
- Clear cache: `php artisan cache:clear`
- Refresh browser (Ctrl+Shift+R)

### Ruangan tidak muncul di card
- Pastikan ruangan `is_active` = TRUE
- Pastikan ruangan linked ke lokasi yang benar
- Check sort_order pada ruangan

### Peta tidak menampilkan
- Pastikan ada lokasi dengan latitude & longitude
- Check browser console untuk error
- Leaflet library mungkin perlu reload

### Google Maps link tidak bekerja
- Format URL harus dimulai dengan https://maps.app.goo.gl atau https://maps.google.com
- Test link di browser terlebih dahulu
- Pastikan URL tidak terpotong

### Translasi tidak bekerja
- Pastikan file lang/*/locations.php ada
- Check locale setting di browser
- File mungkin perlu reload cache

---

## File-file yang Dibuat

### Models
- `app/Models/ExamLocation.php`
- `app/Models/ExamLocationRoom.php`

### Migrations
- `database/migrations/2026_05_26_000004_create_exam_locations_table.php`
- `database/migrations/2026_05_26_000005_create_exam_location_rooms_table.php`

### Filament Resources
- `app/Filament/Resources/ExamLocationResource.php`
- `app/Filament/Resources/ExamLocationResource/Pages/{Create,Edit,List}*.php`
- `app/Filament/Resources/ExamLocationRoomResource.php`
- `app/Filament/Resources/ExamLocationRoomResource/Pages/{Create,Edit,List}*.php`

### Frontend
- `resources/views/frontend/locations.blade.php`
- `lang/id/locations.php`
- `lang/en/locations.php`
- `lang/ja/locations.php`

### Seeder
- `database/seeders/ExamLocationSeeder.php`

### Updated Files
- `app/Http/Controllers/FrontendController.php` (added locations method)
- `routes/web.php` (added locations route)
- `resources/views/partials/header.blade.php` (changed schools to locations)
- `lang/*/menu.php` (changed schools to locations)
- `database/seeders/DatabaseSeeder.php` (call ExamLocationSeeder)

---

## Quick Start Checklist

- [ ] Run migrations: `php artisan migrate`
- [ ] Seed data: `php artisan db:seed`
- [ ] Clear cache: `php artisan cache:clear`
- [ ] Test frontend: `/id/locations`, `/en/locations`, `/ja/locations`
- [ ] Access admin: `/admin` → J-Cert Features → Exam Locations
- [ ] Add/Edit a location
- [ ] Add/Edit a room
- [ ] Check frontend reflects changes
- [ ] Test map functionality
- [ ] Test multi-language switching

---

## Support & Questions

Untuk pertanyaan atau bantuan lebih lanjut, silakan hubungi tim development!
