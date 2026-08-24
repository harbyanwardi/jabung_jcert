<?php

namespace Database\Seeders;

use App\Models\ExamLocation;
use App\Models\ExamLocationRoom;
use Illuminate\Database\Seeder;

class ExamLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clean up old records
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        ExamLocationRoom::truncate();
        ExamLocation::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // LPK Jabung Makmur (Bekasi)
        $location = ExamLocation::create([
            'location_name' => [
                'id' => 'LPK Jabung Makmur',
                'en' => 'LPK Jabung Makmur',
                'ja' => 'LPK Jabung Makmur',
            ],
            'address' => [
                'id' => 'Jl. Nurul Huda No.26, RT.002/RW.001, Bantargebang, Kec. Bantar Gebang, Kota Bks, Jawa Barat 17151',
                'en' => 'Jl. Nurul Huda No.26, RT.002/RW.001, Bantargebang, Bantar Gebang District, Bekasi City, West Java 17151',
                'ja' => 'Jl. Nurul Huda No.26, RT.002/RW.001, Bantargebang, Bantar Gebang, Bekasi, West Java 17151',
            ],
            'city' => 'Bekasi',
            'province' => 'Jawa Barat',
            'zip_code' => '17151',
            'latitude' => -6.3112,
            'longitude' => 106.9934,
            'contact_person' => 'Bpk Ismail Marzuki',
            'phone_number' => '(021) 82623387',
            'email' => 'lpkjabung@gmail.com',
            'map_url' => 'https://maps.app.goo.gl/KPmgn2k1MAZ9jjse9',
            'description' => [
                'id' => 'Tempat Ujian Resmi J-Cert di Indonesia',
                'en' => 'Official J-Cert Exam Center in Indonesia',
                'ja' => 'インドネシアJ-Cert公式試験会場',
            ],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Add room for the location
        ExamLocationRoom::create([
            'exam_location_id' => $location->id,
            'room_name' => [
                'id' => 'Auditorium Hall',
                'en' => 'Auditorium Hall',
                'ja' => 'オーディトリアムホール',
            ],
            'max_participants' => 100,
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }
}
