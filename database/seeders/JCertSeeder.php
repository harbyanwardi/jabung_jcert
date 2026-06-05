<?php

namespace Database\Seeders;

use App\Models\ExamLevel;
use App\Models\ExamQuestionForm;
use App\Models\ExamSection;
use Illuminate\Database\Seeder;

class JCertSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Exam Levels
        $levels = [
            [
                'level_code' => 'C2',
                'qualification_standard' => [
                    'id' => 'Kemampuan untuk sepenuhnya mengevaluasi tingkat kemahiran bahasa Jepang dan pengetahuan sosial budaya yang dapat digunakan dalam berbagai situasi bisnis dan akademik, serta dapat berbicara dan berdiskusi tentang situasi Jepang saat ini dan masa depan.',
                    'en' => 'The ability to fully evaluate the level of proficiency in Japanese and socio-cultural knowledge and understanding that can be used in a variety of business and academic situations, and to talk and discuss about the current and future situation of Japan.',
                    'ja' => '日本語の習熟度と社会文化知識が、ビジネスと学術の両方の場面で活用でき、日本の現在と将来について論じる能力。',
                ],
                'jlpt_equivalent' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'level_code' => 'C1',
                'qualification_standard' => [
                    'id' => 'Selain kemampuan membaca dan mendengarkan dalam bahasa Jepang, hampir memahami norma masyarakat Jepang, memiliki keterampilan komunikasi yang cukup di tempat kerja dan rapat perusahaan, serta dapat merespons berbagai masalah dengan tepat.',
                    'en' => 'In addition to reading and listening comprehension skills in Japanese, almost understands Japanese societal norms (social customs, etiquette, etc.), has adequate communication skills at work and company meetings, and is able to respond appropriately to various problems.',
                    'ja' => '日本語の読む・聞く力に加えて、日本の社会規範をほぼ理解し、職場や会議での適切なコミュニケーション能力を持つ。',
                ],
                'jlpt_equivalent' => 'N1',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'level_code' => 'B2',
                'qualification_standard' => [
                    'id' => 'Memiliki kemampuan mendengarkan dan berekspresi dengan kecepatan normal, memiliki kemampuan untuk mengikuti perguruan tinggi dan bekerja di perusahaan di Jepang, dan berada di tingkat yang dapat merespons topik seperti situasi sosial.',
                    'en' => 'Have the ability to listen and express at a normal pace, have the ability to attend college and work in a company in Japan, and be at a level that can respond to topics such as social situations.',
                    'ja' => '通常のペースで聞いて表現できる能力があり、日本の大学に通ったり、会社で働いたりできるレベルにある。',
                ],
                'jlpt_equivalent' => 'N2',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'level_code' => 'B1',
                'qualification_standard' => [
                    'id' => 'Memperoleh keterampilan komunikasi untuk mengelola kehidupan sosial dengan memahami percakapan dan kalimat sederhana dalam kehidupan sehari-hari. Tingkat yang memiliki dasar untuk sekolah dan pekerjaan.',
                    'en' => 'Acquire communication skills to manage social life by understanding conversations and simple sentences in everyday life. A level that has a basis for school and work.',
                    'ja' => '日常生活での会話と簡単な文を理解して、社会生活を管理するためのコミュニケーション能力を習得する。',
                ],
                'jlpt_equivalent' => 'N3',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'level_code' => 'A2.2',
                'qualification_standard' => [
                    'id' => 'Memperoleh keterampilan percakapan dasar dan keterampilan terminologi, serta dapat memahami dengan lambat. Tingkat di mana Anda dapat umumnya memahami kehidupan sosial di Jepang dan berkomunikasi dengan tetangga Anda.',
                    'en' => 'Acquire basic conversational and terminology skills, and can understand slowly. The degree to which you can generally understand social life in Japan and communicate with your neighbors.',
                    'ja' => '基本的な会話と用語スキルを習得し、ゆっくり理解できる。',
                ],
                'jlpt_equivalent' => 'N4',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'level_code' => 'A2.1',
                'qualification_standard' => [
                    'id' => 'Belajar pola kalimat dasar, kosakata, dan kanji. Dapat berbicara dan memahami percakapan sederhana dengan lambat. Tingkat yang biasanya dicapai setelah belajar sekitar 3 bulan (150 jam).',
                    'en' => 'Learn basic sentence patterns, vocabulary, and kanji. Can speak and understand simple conversations slowly. The level that is usually reached after studying for approximately 3 months (150 hours).',
                    'ja' => '基本的な文型、語彙、漢字を学ぶ。ゆっくり簡単な会話を話して理解できる。',
                ],
                'jlpt_equivalent' => 'N5',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($levels as $level) {
            ExamLevel::create($level);
        }

        // Create Exam Question Forms
        $forms = [
            [
                'type_name' => [
                    'id' => 'Mendengarkan',
                    'en' => 'Listening',
                    'ja' => 'リスニング',
                ],
                'japanese_name' => '聴解',
                'description' => [
                    'id' => 'Penilaian kemampuan berkomunikasi dengan penutur bahasa Jepang melalui mendengarkan percakapan, pidato, dan konten multimedia lainnya.',
                    'en' => 'Assessment of communication ability with Japanese speakers through listening to conversations, speeches, and other multimedia content.',
                    'ja' => '日本語話者とのコミュニケーション能力の評価。',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'type_name' => [
                    'id' => 'Menulis, Kosakata, Pola Kalimat',
                    'en' => 'Writing, Vocabulary, Grammar',
                    'ja' => 'ライティング、語彙、文法',
                ],
                'japanese_name' => '文字・語彙・文法',
                'description' => [
                    'id' => 'Penilaian kemampuan berkomunikasi secara tepat dalam kehidupan sehari-hari maupun dalam dunia kerja melalui pemahaman kosakata, pola kalimat, dan kemampuan menulis.',
                    'en' => 'Assessment of proper communication ability in daily life and work environment through understanding of vocabulary, sentence patterns, and writing skills.',
                    'ja' => '日常生活と職場での適切なコミュニケーション能力の評価。',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'type_name' => [
                    'id' => 'Budaya Masyarakat',
                    'en' => 'Sociocultural Knowledge',
                    'ja' => '社会文化知識',
                ],
                'japanese_name' => '社会文化',
                'description' => [
                    'id' => 'Penilaian kemampuan pemahaman yang sangat diperlukan untuk kehidupan di Jepang seperti kebudayaan, iklim, dan adat di Jepang serta keterampilan membaca pemahaman.',
                    'en' => 'Assessment of understanding ability needed for life in Japan such as culture, climate, and customs, as well as reading comprehension skills.',
                    'ja' => '日本での生活に必要な社会文化知識の理解能力の評価。',
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($forms as $form) {
            ExamQuestionForm::create($form);
        }

        // Create Exam Sections
        $sections = [
            // C2
            ['exam_level_id' => 1, 'section_name' => ['id' => 'Materi Umum', 'en' => 'General Material', 'ja' => '一般教材'], 'duration_minutes' => 100, 'sort_order' => 1],
            ['exam_level_id' => 1, 'section_name' => ['id' => 'Percakapan', 'en' => 'Conversation', 'ja' => '会話'], 'duration_minutes' => 30, 'sort_order' => 2],
            
            // C1
            ['exam_level_id' => 2, 'section_name' => ['id' => 'Tata Bahasa & Pemahaman Bacaan', 'en' => 'Grammar & Reading Comprehension', 'ja' => '文法・読解'], 'duration_minutes' => 60, 'sort_order' => 1],
            ['exam_level_id' => 2, 'section_name' => ['id' => 'Pemahaman Mendengarkan', 'en' => 'Hearing Comprehension', 'ja' => 'リスニング'], 'duration_minutes' => 30, 'sort_order' => 2],
            ['exam_level_id' => 2, 'section_name' => ['id' => 'Budaya Masyarakat', 'en' => 'Community Culture', 'ja' => '社会文化'], 'duration_minutes' => 40, 'sort_order' => 3],
            
            // B2
            ['exam_level_id' => 3, 'section_name' => ['id' => 'Tata Bahasa & Pemahaman Bacaan', 'en' => 'Grammar & Reading Comprehension', 'ja' => '文法・読解'], 'duration_minutes' => 60, 'sort_order' => 1],
            ['exam_level_id' => 3, 'section_name' => ['id' => 'Pemahaman Mendengarkan', 'en' => 'Hearing Comprehension', 'ja' => 'リスニング'], 'duration_minutes' => 30, 'sort_order' => 2],
            ['exam_level_id' => 3, 'section_name' => ['id' => 'Budaya Masyarakat', 'en' => 'Community Culture', 'ja' => '社会文化'], 'duration_minutes' => 40, 'sort_order' => 3],
            
            // B1
            ['exam_level_id' => 4, 'section_name' => ['id' => 'Tata Bahasa & Pemahaman Bacaan', 'en' => 'Grammar & Reading Comprehension', 'ja' => '文法・読解'], 'duration_minutes' => 60, 'sort_order' => 1],
            ['exam_level_id' => 4, 'section_name' => ['id' => 'Pemahaman Mendengarkan', 'en' => 'Hearing Comprehension', 'ja' => 'リスニング'], 'duration_minutes' => 30, 'sort_order' => 2],
            ['exam_level_id' => 4, 'section_name' => ['id' => 'Budaya Masyarakat', 'en' => 'Community Culture', 'ja' => '社会文化'], 'duration_minutes' => 40, 'sort_order' => 3],
            
            // A2.2
            ['exam_level_id' => 5, 'section_name' => ['id' => 'Menulis, Kosakata, Pola Kalimat', 'en' => 'Writing, Vocabulary, Sentence Pattern', 'ja' => 'ライティング・語彙・文法'], 'duration_minutes' => 45, 'sort_order' => 1],
            ['exam_level_id' => 5, 'section_name' => ['id' => 'Pemahaman Mendengarkan', 'en' => 'Hearing Comprehension', 'ja' => 'リスニング'], 'duration_minutes' => 30, 'sort_order' => 2],
            ['exam_level_id' => 5, 'section_name' => ['id' => 'Budaya Masyarakat (Pemahaman Bacaan)', 'en' => 'Community Culture (Reading Comprehension)', 'ja' => '社会文化（読解）'], 'duration_minutes' => 60, 'sort_order' => 3],
            
            // A2.1
            ['exam_level_id' => 6, 'section_name' => ['id' => 'Menulis, Kosakata, Pola Kalimat', 'en' => 'Writing, Vocabulary, Sentence Pattern', 'ja' => 'ライティング・語彙・文法'], 'duration_minutes' => 60, 'sort_order' => 1],
            ['exam_level_id' => 6, 'section_name' => ['id' => 'Pemahaman Mendengarkan', 'en' => 'Hearing Comprehension', 'ja' => 'リスニング'], 'duration_minutes' => 30, 'sort_order' => 2],
            ['exam_level_id' => 6, 'section_name' => ['id' => 'Budaya Masyarakat', 'en' => 'Community Culture', 'ja' => '社会文化'], 'duration_minutes' => 40, 'sort_order' => 3],
        ];

        foreach ($sections as $section) {
            $section['is_active'] = true;
            ExamSection::create($section);
        }
    }
}
