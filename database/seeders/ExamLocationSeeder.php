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
        // Universitas Negeri Surabaya
        $location1 = ExamLocation::create([
            'location_name' => [
                'id' => 'Universitas Negeri Surabaya',
                'en' => 'State University of Surabaya',
                'ja' => 'スラバヤ州立大学',
            ],
            'address' => [
                'id' => 'Jl. Unesa Kampus 2, MMX9+9FJ, Lidah Wetan, Kec. Lakarsantri',
                'en' => 'Jl. Unesa Campus 2, MMX9+9FJ, Lidah Wetan, Lakarsantri District',
                'ja' => 'Jl. Unesa キャンパス2、MMX9+9FJ、Lidah Wetan、Lakarsantri地区',
            ],
            'city' => 'Surabaya',
            'province' => 'Jawa Timur',
            'zip_code' => '60213',
            'latitude' => -7.2515,
            'longitude' => 112.7617,
            'contact_person' => 'Dra. Parastuti, M.Pd., M.Ed.',
            'phone_number' => '+62 812-3035-3457',
            'email' => 'unesa@j-cert.id',
            'map_url' => 'https://maps.app.goo.gl/YourMapLink',
            'description' => [
                'id' => 'Departemen Pendidikan Bahasa Jepang, Fakultas Bahasa dan Seni',
                'en' => 'Department of Japanese Language Education, Faculty of Languages and Arts',
                'ja' => '日本語教育学科、言語芸術学部',
            ],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Add rooms for location 1
        ExamLocationRoom::create([
            'exam_location_id' => $location1->id,
            'room_name' => [
                'id' => 'Laboratorium Bahasa T1',
                'en' => 'Language Laboratory T1',
                'ja' => '言語ラボ T1',
            ],
            'max_participants' => 32,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        ExamLocationRoom::create([
            'exam_location_id' => $location1->id,
            'room_name' => [
                'id' => 'Ruang Perpustakaan, Lantai 4, Fakultas Bahasa dan Seni T14',
                'en' => 'Library Room, 4th Floor, Faculty of Languages and Arts T14',
                'ja' => '図書室、4階、言語芸術学部 T14',
            ],
            'max_participants' => 60,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        ExamLocationRoom::create([
            'exam_location_id' => $location1->id,
            'room_name' => [
                'id' => 'Ruang Auditorium, Lantai 4, Fakultas Bahasa dan Seni T14',
                'en' => 'Auditorium, 4th Floor, Faculty of Languages and Arts T14',
                'ja' => '講堂、4階、言語芸術学部 T14',
            ],
            'max_participants' => 200,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // Jakarta Location (Sample)
        $location2 = ExamLocation::create([
            'location_name' => [
                'id' => 'Universitas Indonesia',
                'en' => 'University of Indonesia',
                'ja' => 'インドネシア大学',
            ],
            'address' => [
                'id' => 'Jl. Salemba Raya No.4, Kampus UI Salemba',
                'en' => 'Jl. Salemba Raya No.4, UI Salemba Campus',
                'ja' => 'Jl. Salemba Raya No.4、UI Salembaキャンパス',
            ],
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'zip_code' => '10430',
            'latitude' => -6.3685,
            'longitude' => 106.8200,
            'contact_person' => 'Dr. Sasaki Yamamoto',
            'phone_number' => '+62 21-3193-0000',
            'email' => 'ui@j-cert.id',
            'map_url' => 'https://maps.app.goo.gl/YourMapLink2',
            'description' => [
                'id' => 'Departemen Bahasa Asing, Fakultas Ilmu Pengetahuan Budaya',
                'en' => 'Department of Foreign Languages, Faculty of Cultural Sciences',
                'ja' => '外国語学科、文化科学部',
            ],
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // Add rooms for location 2
        ExamLocationRoom::create([
            'exam_location_id' => $location2->id,
            'room_name' => [
                'id' => 'Ruang Kelas A101',
                'en' => 'Classroom A101',
                'ja' => '教室 A101',
            ],
            'max_participants' => 40,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        ExamLocationRoom::create([
            'exam_location_id' => $location2->id,
            'room_name' => [
                'id' => 'Ruang Kelas A102',
                'en' => 'Classroom A102',
                'ja' => '教室 A102',
            ],
            'max_participants' => 40,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // Bandung Location (Sample)
        $location3 = ExamLocation::create([
            'location_name' => [
                'id' => 'Universitas Pendidikan Indonesia',
                'en' => 'Indonesia University of Education',
                'ja' => 'インドネシア教育大学',
            ],
            'address' => [
                'id' => 'Jl. Dr. Setiabudi No.229, Bandung',
                'en' => 'Jl. Dr. Setiabudi No.229, Bandung',
                'ja' => 'Jl. Dr. Setiabudi No.229、バンドン',
            ],
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'zip_code' => '40154',
            'latitude' => -6.8889,
            'longitude' => 107.6045,
            'contact_person' => 'Prof. Rina Hartini, M.A., Ph.D.',
            'phone_number' => '+62 274-550-711',
            'email' => 'upi@j-cert.id',
            'map_url' => 'https://maps.app.goo.gl/YourMapLink3',
            'description' => [
                'id' => 'Program Studi Pendidikan Bahasa Jepang',
                'en' => 'Japanese Language Education Program',
                'ja' => '日本語教育プログラム',
            ],
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // Add rooms for location 3
        ExamLocationRoom::create([
            'exam_location_id' => $location3->id,
            'room_name' => [
                'id' => 'Lab Bahasa Terpadu',
                'en' => 'Integrated Language Lab',
                'ja' => '統合言語ラボ',
            ],
            'max_participants' => 50,
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }
}
