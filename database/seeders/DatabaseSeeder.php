<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call J-Cert Seeder to seed exam levels, forms, and sections
        $this->call(JCertSeeder::class);
        
        // Call Exam Location Seeder to seed exam locations and rooms
        $this->call(ExamLocationSeeder::class);
        
        // Call Registration Seeder to seed registration guides and batches
        $this->call(RegistrationSeeder::class);
        
        // Seed default Admin User if not exists
        if (!User::where('email', 'admin@j-cert.org')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@j-cert.org',
                'password' => bcrypt('password'),
            ]);
        }

        // Seed default pages
        $pages = [
            [
                'slug' => 'features',
                'title' => [
                    'id' => 'Pengenalan J-Cert',
                    'en' => 'J-Cert Introduction',
                    'ja' => 'J-Certの特徴',
                ],
                'content' => [
                    'id' => '<h3>Pengenalan Utama Ujian J-Cert</h3><p>Ujian J-Cert memiliki Pengenalan unik yang membedakannya dari ujian bahasa Jepang lainnya:</p><ul><li><strong>Fokus pada Kemampuan Praktis:</strong> Menguji kemampuan bahasa Jepang yang benar-benar digunakan dalam kehidupan sehari-hari dan lingkungan kerja profesional.</li><li><strong>Pengakuan Internasional:</strong> Diakui oleh berbagai perusahaan, universitas, dan pemerintah Jepang sebagai bukti kemampuan bahasa Jepang.</li><li><strong>Sistem Penilaian Detail:</strong> Memberikan analisis kemampuan yang detail setelah ujian, membantu peserta memahami area yang perlu ditingkatkan.</li></ul>',
                    'en' => '<h3>Introduction to J-Cert Test</h3><p>The J-Cert exam has unique introduction that set it apart from other Japanese language tests:</p><ul><li><strong>Focus on Practical Ability:</strong> Tests Japanese language skills actually used in daily life and professional work environments.</li><li><strong>International Recognition:</strong> Recognized by various Japanese companies, universities, and government bodies as proof of Japanese proficiency.</li><li><strong>Detailed Assessment System:</strong> Provides detailed performance analysis after the exam, helping examinees understand areas for improvement.</li></ul>',
                    'ja' => '<h3>J-Cert検定の主な特徴</h3><p>J-Cert検定は、他の日本語試験とは異なるユニークな特徴を持っています。</p><ul><li><strong>実践的な能力に焦点を当てる：</strong> 日常生活やプロフェッショナルな職場環境で実際に使用される日本語能力を測定します。</li><li><strong>国際的な認知度：</strong> 日本の様々な企業、大学、政府機関から日本語能力の証明として認定されています。</li><li><strong>詳細な評価システム：</strong> 試験後に詳細な成績分析を提供し、受験者が改善すべき点を把握するのに役立ちます。</li></ul>',
                ]
            ],
            [
                'slug' => 'overview',
                'title' => [
                    'id' => 'Ikhtisar & Biaya Ujian',
                    'en' => 'Test Overview & Fees',
                    'ja' => '試験概要・料金',
                ],
                'content' => [
                    'id' => '<h3>Ikhtisar Pelaksanaan Ujian</h3><p>J-Cert diselenggarakan secara berkala di Indonesia. Ujian ini terbagi menjadi beberapa tingkatan:</p><ul><li><strong>Tingkat Master (A):</strong> Setara N1. Biaya: Rp 500.000</li><li><strong>Tingkat Menengah (B):</strong> Setara N2. Biaya: Rp 450.000</li><li><strong>Tingkat Dasar Lanjut (C):</strong> Setara N3. Biaya: Rp 400.000</li><li><strong>Tingkat Pemula (D):</strong> Setara N4/N5. Biaya: Rp 350.000</li></ul>',
                    'en' => '<h3>Test Overview</h3><p>J-Cert is held regularly in Indonesia. The exam is divided into several levels:</p><ul><li><strong>Master Level (A):</strong> Equivalent to N1. Fee: IDR 500,000</li><li><strong>Intermediate Level (B):</strong> Equivalent to N2. Fee: IDR 450,000</li><li><strong>Pre-Intermediate Level (C):</strong> Equivalent to N3. Fee: IDR 400,000</li><li><strong>Beginner Level (D):</strong> Equivalent to N4/N5. Fee: IDR 350,000</li></ul>',
                    'ja' => '<h3>試験概要</h3><p>J-Certはインドネシアで定期的に開催されています。試験はいくつかのレベルに分かれています。</p><ul><li><strong>マスターレベル（A）：</strong> N1相当。料金：500,000ルピア</li><li><strong>中級レベル（B）：</strong> N2相当。料金：450,000ルピア</li><li><strong>準中級レベル（C）：</strong> N3相当。料金：400,000ルピア</li><li><strong>初級レベル（D）：</strong> N4/N5相当。料金：350,000ルピア</li></ul>',
                ]
            ],
            [
                'slug' => 'process',
                'title' => [
                    'id' => 'Alur Pendaftaran',
                    'en' => 'Process to Take Test',
                    'ja' => '受験の流れ',
                ],
                'content' => [
                    'id' => '<h3>Langkah-langkah Mengikuti Ujian J-Cert</h3><ol><li><strong>Pendaftaran Online:</strong> Isi formulir pendaftaran melalui situs resmi J-Cert Indonesia.</li><li><strong>Pembayaran:</strong> Lakukan pembayaran biaya ujian sesuai dengan level yang dipilih.</li><li><strong>Unduh Kartu Ujian:</strong> Kartu ujian dapat diunduh 1 minggu sebelum pelaksanaan ujian.</li><li><strong>Pelaksanaan Ujian:</strong> Hadir di lokasi ujian yang ditentukan dengan membawa kartu ujian dan identitas diri.</li><li><strong>Pengumuman Hasil:</strong> Hasil ujian diumumkan secara online 1 bulan setelah ujian berlangsung.</li></ol>',
                    'en' => '<h3>Steps to Take the J-Cert Exam</h3><ol><li><strong>Online Registration:</strong> Fill out the registration form on the official J-Cert Indonesia website.</li><li><strong>Payment:</strong> Pay the exam fee according to the selected level.</li><li><strong>Download Admission Card:</strong> The card can be downloaded 1 week before the exam.</li><li><strong>Take the Exam:</strong> Attend the designated exam location with your admission card and ID.</li><li><strong>Result Announcement:</strong> Exam results are announced online 1 month after the exam.</li></ol>',
                    'ja' => '<h3>J-Cert受験のステップ</h3><ol><li><strong>オンライン登録：</strong> J-Certインドネシア公式サイトの登録フォームに入力します。</li><li><strong>お支払い：</strong> 選択したレベルに応じて試験料金を支払います。</li><li><strong>受験票のダウンロード：</strong> 受験票は試験の1週間前からダウンロード可能です。</li><li><strong>試験の実施：</strong> 受験票と身分証明書を持参し、指定された試験会場にお越しください。</li><li><strong>結果発表：</strong> 試験結果は試験の1ヶ月後にオンラインで発表されます。</li></ol>',
                ]
            ],
            [
                'slug' => 'organizer',
                'title' => [
                    'id' => 'Profil Penyelenggara',
                    'en' => 'Organizer Overview',
                    'ja' => '主催団体概要',
                ],
                'content' => [
                    'id' => '<h3>Tentang Penyelenggara J-Cert</h3><p>Ujian J-Cert secara global diselenggarakan oleh <strong>公益財団法人 国際人財開発機構 (International Human Resources Development Organization)</strong> di Jepang. Di Indonesia, pelaksanaannya dikoordinasikan oleh komite resmi yang ditunjuk oleh organisasi pusat untuk memastikan standar kualitas dan integritas ujian tetap terjaga.</p>',
                    'en' => '<h3>About J-Cert Organizer</h3><p>The J-Cert exam is globally organized by the <strong>International Human Resources Development Organization (公益財団法人 国際人財開発機構)</strong> in Japan. In Indonesia, the implementation is coordinated by an official committee appointed by the head organization to ensure the quality standards and integrity of the exam are maintained.</p>',
                    'ja' => '<h3>J-Cert主催者について</h3><p>J-Cert検定は、日本国内においては<strong>公益財団法人 国際人財開発機構</strong>によって主催されています。インドネシアでは、本部の認定を受けた公式委員会が試験の実施と管理を統括し、試験の品質と信頼性を維持しています。</p>',
                ]
            ],
            [
                'slug' => 'privacy',
                'title' => [
                    'id' => 'Kebijakan Privasi',
                    'en' => 'Privacy Policy',
                    'ja' => 'プライバシーポリシー',
                ],
                'content' => [
                    'id' => '<h3>Kebijakan Privasi J-Cert Indonesia</h3><p>Kami sangat menjaga kerahasiaan data pribadi Anda. Semua informasi yang Anda berikan selama pendaftaran hanya akan digunakan untuk keperluan administrasi ujian J-Cert dan tidak akan disebarluaskan kepada pihak ketiga tanpa persetujuan Anda.</p>',
                    'en' => '<h3>J-Cert Indonesia Privacy Policy</h3><p>We highly value your privacy. All personal information provided during registration will only be used for J-Cert exam administration purposes and will not be disclosed to third parties without your consent.</p>',
                    'ja' => '<h3>J-Certインドネシア プライバシーポリシー</h3><p>当機関はお客様の個人情報の保護を重視しています。登録時に提供されたすべての個人情報は、J-Cert試験の管理目的のみに使用され、お客様の同意なしに第三者に開示されることはありません。</p>',
                ]
            ]
        ];

        foreach ($pages as $pageData) {
            \App\Models\Page::updateOrCreate(
                ['slug' => $pageData['slug']],
                [
                    'title' => $pageData['title'],
                    'content' => $pageData['content'],
                    'is_active' => true
                ]
            );
        }

        // Seed some sample FAQ
        \App\Models\Faq::updateOrCreate(
            ['id' => 1],
            [
                'question' => [
                    'id' => 'Kapan sertifikat fisik J-Cert diterbitkan?',
                    'en' => 'When is the physical J-Cert certificate issued?',
                    'ja' => 'J-Certの紙の認定書はいつ発行されますか？'
                ],
                'answer' => [
                    'id' => '<p>Sertifikat fisik biasanya dikirimkan dalam waktu 1.5 hingga 2 bulan setelah pengumuman hasil ujian online.</p>',
                    'en' => '<p>The physical certificate is typically shipped within 1.5 to 2 months after the online result announcement.</p>',
                    'ja' => '<p>認定書は通常、オンライン結果発表から1.5〜2ヶ月以内に発送されます。</p>'
                ],
                'is_active' => true
            ]
        );

        // Seed some sample News
        \App\Models\News::updateOrCreate(
            ['slug' => 'pendaftaran-ujian-jcert-periode-1-2026-dibuka'],
            [
                'title' => [
                    'id' => 'Pendaftaran Ujian J-Cert Periode 1 Tahun 2026 Resmi Dibuka',
                    'en' => 'J-Cert Period 1 2026 Exam Registration is Officially Open',
                    'ja' => '2026年第1回J-Cert試験の申し込み受付を開始いたしました'
                ],
                'summary' => [
                    'id' => 'Pendaftaran untuk ujian bahasa Jepang J-Cert periode pertama tahun 2026 resmi dibuka mulai hari ini.',
                    'en' => 'Registration for the first period of the 2026 J-Cert Japanese language exam is officially open starting today.',
                    'ja' => '本日より、2026年度第1回J-Cert日本語検定の申込受付を開始いたします。'
                ],
                'content' => [
                    'id' => '<p>Silakan segera lakukan pendaftaran online dan pembayaran sebelum tanggal penutupan. Ujian akan diselenggarakan secara serentak di beberapa kota besar di Indonesia.</p>',
                    'en' => '<p>Please register online and complete the payment before the deadline. The exam will be held simultaneously in major cities across Indonesia.</p>',
                    'ja' => '<p>締切日までにオンライン登録およびお支払いを完了してください。試験はインドネシアの主要都市で一斉に実施されます。</p>'
                ],
                'published_at' => now(),
                'is_active' => true
            ]
        );
    }
}
