<?php

namespace Database\Seeders;

use App\Models\RegistrationGuide;
use App\Models\RegistrationBatch;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class RegistrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Registration Guides (5 steps as shown in the UI)
        $guides = [
            [
                'step_number' => 1,
                'title' => [
                    'id' => 'Siapkan Data Diri',
                    'en' => 'Prepare Personal Data',
                    'ja' => '個人情報を準備する',
                ],
                'description' => [
                    'id' => 'Pastikan Anda memiliki semua informasi pribadi yang diperlukan untuk mendaftar.',
                    'en' => 'Make sure you have all required personal information for registration.',
                    'ja' => '登録に必要なすべての個人情報があることを確認してください。',
                ],
                'instructions' => [
                    'id' => 'Siapkan: KTP/Paspor asli, foto 4x6 terbaru, email aktif, nomor telepon yang dapat dihubungi.',
                    'en' => 'Prepare: Valid ID/Passport, recent 4x6 photo, active email, reachable phone number.',
                    'ja' => '準備するもの：有効なIDパスポート、最近の4x6写真、アクティブなメール、連絡可能な電話番号。',
                ],
                'sort_order' => 1,
            ],
            [
                'step_number' => 2,
                'title' => [
                    'id' => 'Isi Form Pendaftaran',
                    'en' => 'Fill Registration Form',
                    'ja' => '登録フォームに記入する',
                ],
                'description' => [
                    'id' => 'Isi semua field yang diperlukan dengan data diri Anda yang benar.',
                    'en' => 'Fill all required fields with your correct personal data.',
                    'ja' => 'すべての必須フィールドに正確な個人情報を入力してください。',
                ],
                'instructions' => [
                    'id' => 'Masukkan: Nama lengkap, tanggal lahir, nomor identitas, alamat email, nomor telepon. Pastikan semua data sesuai dengan dokumen resmi Anda.',
                    'en' => 'Enter: Full name, date of birth, ID number, email address, phone number. Ensure all data matches your official documents.',
                    'ja' => '入力内容：フルネーム、生年月日、ID番号、メールアドレス、電話番号。すべてのデータが公式書類と一致していることを確認してください。',
                ],
                'sort_order' => 2,
            ],
            [
                'step_number' => 3,
                'title' => [
                    'id' => 'Pilih Lokasi & Jadwal Ujian',
                    'en' => 'Choose Test Location & Schedule',
                    'ja' => '試験会場と日程を選択する',
                ],
                'description' => [
                    'id' => 'Pilih lokasi ujian dan jadwal yang sesuai dengan kebutuhan Anda.',
                    'en' => 'Select test location and schedule that suit your needs.',
                    'ja' => 'ニーズに合わせて試験会場と日程を選択してください。',
                ],
                'instructions' => [
                    'id' => 'Lihat daftar lokasi ujian yang tersedia di Indonesia. Pilih lokasi terdekat dan jadwal yang paling nyaman untuk Anda. Perhatikan jam ujian dan waktu istirahat yang disediakan.',
                    'en' => 'View available test locations across Indonesia. Choose the nearest location and most convenient schedule. Note the exam time and provided breaks.',
                    'ja' => 'インドネシア全土の利用可能な試験会場を確認してください。最寄りの会場と最も都合のよい日程を選択してください。試験時間と提供される休憩時間に注意してください。',
                ],
                'sort_order' => 3,
            ],
            [
                'step_number' => 4,
                'title' => [
                    'id' => 'Verifikasi & Bayar Biaya Pendaftaran',
                    'en' => 'Verify & Pay Registration Fee',
                    'ja' => '確認と登録料を支払う',
                ],
                'description' => [
                    'id' => 'Verifikasi data Anda dan lakukan pembayaran biaya pendaftaran.',
                    'en' => 'Verify your data and make payment for registration fee.',
                    'ja' => 'データを確認し、登録料を支払ってください。',
                ],
                'instructions' => [
                    'id' => 'Periksa kembali semua data yang telah Anda masukkan. Jika sudah benar, lanjutkan ke pembayaran. Kami menerima transfer bank, e-wallet, dan pembayaran langsung di lokasi ujian.',
                    'en' => 'Double-check all entered data. If correct, proceed to payment. We accept bank transfers, e-wallet, and direct payments at test locations.',
                    'ja' => '入力したすべてのデータを再度確認してください。正しければ支払いに進んでください。銀行振込、電子ウォレット、試験会場での直接支払いをお受けします。',
                ],
                'sort_order' => 4,
            ],
            [
                'step_number' => 5,
                'title' => [
                    'id' => 'Cetak Kartu Ujian',
                    'en' => 'Print Admission Ticket',
                    'ja' => '受験票を印刷する',
                ],
                'description' => [
                    'id' => 'Cetak kartu ujian Anda untuk dibawa saat hari ujian.',
                    'en' => 'Print your admission ticket to bring on exam day.',
                    'ja' => '試験当日に持参する受験票を印刷してください。',
                ],
                'instructions' => [
                    'id' => 'Setelah pembayaran dikonfirmasi, Anda dapat mencetak kartu ujian dari halaman "Cetak Kartu Ujian". Bawa kartu ini dalam kondisi baik saat hari ujian. Simpan juga salinan digital untuk referensi Anda.',
                    'en' => 'After payment confirmation, print your admission ticket from "Print Admission Ticket" page. Bring this ticket in good condition on exam day. Keep a digital copy for your reference.',
                    'ja' => '支払い確認後、「受験票印刷」ページから受験票を印刷できます。試験当日は状態が良い状態でこのチケットを持参してください。参考用にデジタルコピーも保管してください。',
                ],
                'sort_order' => 5,
            ],
        ];

        foreach ($guides as $guide) {
            RegistrationGuide::create($guide);
        }

        // Create Registration Batches (based on home.blade.php schedule)
        $batches = [
            [
                'batch_number' => 1,
                'batch_name' => [
                    'id' => 'Periode 1 (Maret)',
                    'en' => 'Period 1 (March)',
                    'ja' => '第1回（3月）',
                ],
                'description' => [
                    'id' => 'Periode pendaftaran pertama tahun ini',
                    'en' => 'First registration period of the year',
                    'ja' => '今年の第1回申込期間',
                ],
                'registration_start_date' => Carbon::create(2026, 1, 1),
                'registration_end_date' => Carbon::create(2026, 2, 28),
                'exam_date' => Carbon::create(2026, 3, 15),
                'max_participants' => 1000,
                'current_participants' => 456,
                'fee_amount' => 500000.00,
                'requirements' => [
                    'id' => 'WNI atau pemegang izin tinggal di Indonesia, usia minimal 15 tahun, memiliki KTP/Paspor yang masih berlaku',
                    'en' => 'Indonesian citizen or residence permit holder, minimum age 15 years, valid ID/Passport',
                    'ja' => 'インドネシア国籍または滞在許可保有者、最低15歳、有効なID/パスポート',
                ],
                'document_checklist' => [
                    'id' => '1. KTP/Paspor asli\n2. Foto 4x6 (3 lembar)\n3. Formulir pendaftaran yang sudah diisi\n4. Bukti pembayaran\n5. Surat rekomendasi (opsional)',
                    'en' => '1. Original ID/Passport\n2. 4x6 photo (3 copies)\n3. Completed registration form\n4. Payment proof\n5. Recommendation letter (optional)',
                    'ja' => '1. 原本ID/パスポート\n2. 4x6写真（3枚）\n3. 記入済み申込用紙\n4. 支払い証明\n5. 推薦状（オプション）',
                ],
                'sort_order' => 1,
            ],
            [
                'batch_number' => 2,
                'batch_name' => [
                    'id' => 'Periode 2 (Juli)',
                    'en' => 'Period 2 (July)',
                    'ja' => '第2回（7月）',
                ],
                'description' => [
                    'id' => 'Periode pendaftaran kedua tahun ini',
                    'en' => 'Second registration period of the year',
                    'ja' => '今年の第2回申込期間',
                ],
                'registration_start_date' => Carbon::create(2026, 5, 1),
                'registration_end_date' => Carbon::create(2026, 6, 30),
                'exam_date' => Carbon::create(2026, 7, 19),
                'max_participants' => 1000,
                'current_participants' => 0,
                'fee_amount' => 500000.00,
                'requirements' => [
                    'id' => 'WNI atau pemegang izin tinggal di Indonesia, usia minimal 15 tahun, memiliki KTP/Paspor yang masih berlaku',
                    'en' => 'Indonesian citizen or residence permit holder, minimum age 15 years, valid ID/Passport',
                    'ja' => 'インドネシア国籍または滞在許可保有者、最低15歳、有効なID/パスポート',
                ],
                'document_checklist' => [
                    'id' => '1. KTP/Paspor asli\n2. Foto 4x6 (3 lembar)\n3. Formulir pendaftaran yang sudah diisi\n4. Bukti pembayaran\n5. Surat rekomendasi (opsional)',
                    'en' => '1. Original ID/Passport\n2. 4x6 photo (3 copies)\n3. Completed registration form\n4. Payment proof\n5. Recommendation letter (optional)',
                    'ja' => '1. 原本ID/パスポート\n2. 4x6写真（3枚）\n3. 記入済み申込用紙\n4. 支払い証明\n5. 推薦状（オプション）',
                ],
                'sort_order' => 2,
            ],
            [
                'batch_number' => 3,
                'batch_name' => [
                    'id' => 'Periode 3 (November)',
                    'en' => 'Period 3 (November)',
                    'ja' => '第3回（11月）',
                ],
                'description' => [
                    'id' => 'Periode pendaftaran ketiga tahun ini',
                    'en' => 'Third registration period of the year',
                    'ja' => '今年の第3回申込期間',
                ],
                'registration_start_date' => Carbon::create(2026, 9, 1),
                'registration_end_date' => Carbon::create(2026, 10, 31),
                'exam_date' => Carbon::create(2026, 11, 15),
                'max_participants' => 1000,
                'current_participants' => 0,
                'fee_amount' => 500000.00,
                'requirements' => [
                    'id' => 'WNI atau pemegang izin tinggal di Indonesia, usia minimal 15 tahun, memiliki KTP/Paspor yang masih berlaku',
                    'en' => 'Indonesian citizen or residence permit holder, minimum age 15 years, valid ID/Passport',
                    'ja' => 'インドネシア国籍または滞在許可保有者、最低15歳、有効なID/パスポート',
                ],
                'document_checklist' => [
                    'id' => '1. KTP/Paspor asli\n2. Foto 4x6 (3 lembar)\n3. Formulir pendaftaran yang sudah diisi\n4. Bukti pembayaran\n5. Surat rekomendasi (opsional)',
                    'en' => '1. Original ID/Passport\n2. 4x6 photo (3 copies)\n3. Completed registration form\n4. Payment proof\n5. Recommendation letter (optional)',
                    'ja' => '1. 原本ID/パスポート\n2. 4x6写真（3枚）\n3. 記入済み申込用紙\n4. 支払い証明\n5. 推薦状（オプション）',
                ],
                'sort_order' => 3,
            ],
        ];

        foreach ($batches as $batch) {
            RegistrationBatch::create($batch);
        }
    }
}
