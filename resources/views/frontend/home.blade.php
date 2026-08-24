@extends('layouts.app')

@section('title', 'J-Cert Indonesia - Japanese Language Proficiency Test')

@section('content')
<div class="site-main-layout">
    <div class="container">
        <!-- Row 1: Banner & CTA Buttons -->
        <div class="layout-row row-top">
            <div class="col-slider">
                <!-- Simulated Banner/Slider -->
                <div class="promo-slider">
                    <div class="slide-content">
                        <h2>J-Cert生活・職能日本語検定</h2>
                        <p class="slide-subtitle">
                            @if($current_locale === 'en')
                                International Standard Japanese Language Certification for Your Life & Professional Career in Japan.
                            @elseif($current_locale === 'ja')
                                日本での生活とキャリアアップのための国際基準の日本語検定試験。
                            @else
                                Sertifikasi Bahasa Jepang Standar Internasional untuk Kehidupan & Karir Profesional Anda di Jepang.
                            @endif
                        </p>
                        <div class="slide-badge">J-cert生活・職能日本語検定</div>
                    </div>
                    <div class="slider-dots">
                        <span class="dot active">1</span>
                        <span class="dot">2</span>
                        <span class="dot">3</span>
                        <span class="dot">4</span>
                    </div>
                </div>
            </div>
            
            <div class="col-cta-buttons">
                <!-- 4 CTA Buttons -->
                <a href="{{ route('registration.create', ['locale' => $current_locale]) }}" class="cta-btn cta-individual">
                    <span class="cta-icon">👤</span>
                    <span class="cta-text">
                        <span class="cta-title">
                            @if($current_locale === 'en') Individual Registration @elseif($current_locale === 'ja') 個人受験申込 @else Pendaftaran Individu @endif
                        </span>
                        <span class="cta-subtitle">Individual Registration</span>
                    </span>
                </a>
                <!-- <a href="{{ route('page.show', ['locale' => $current_locale, 'slug' => 'process']) }}" class="cta-btn cta-group">
                    <span class="cta-icon">👥</span>
                    <span class="cta-text">
                        <span class="cta-title">
                            @if($current_locale === 'en') Group Registration @elseif($current_locale === 'ja') 団体受験申込 @else Pendaftaran Kolektif @endif
                        </span>
                        <span class="cta-subtitle">Group Registration</span>
                    </span>
                </a> -->
                <a href="{{ route('page.show', ['locale' => $current_locale, 'slug' => 'overview']) }}" class="cta-btn cta-results">
                    <span class="cta-icon">🔍</span>
                    <span class="cta-text">
                        <span class="cta-title">
                            @if($current_locale === 'en') Exam Results lookup @elseif($current_locale === 'ja') 成績・合否検索 @else Cek Kelulusan @endif
                        </span>
                        <span class="cta-subtitle">Exam Score Verification</span>
                    </span>
                </a>
                <a href="{{ route('registration.verify', ['locale' => $current_locale]) }}" class="cta-btn cta-ticket">
                    <span class="cta-icon">🔍</span>
                    <span class="cta-text">
                        <span class="cta-title">
                            @if($current_locale === 'en') Cek Status Pendaftaran @elseif($current_locale === 'ja') 受験票印刷 @else Cetak Status Pendaftaran @endif
                        </span>
                        <span class="cta-subtitle">Cek Status Pendaftaran</span>
                    </span>
                </a>
            </div>
        </div>

        <!-- Row 2: Exam Schedule & News feed -->
        <div class="layout-row row-middle">
            <div class="col-schedule">
                <div class="widget-box schedule-widget">
                    <div class="widget-header">
                        <h3>
                            @if($current_locale === 'en') J-Cert Exam Schedule @elseif($current_locale === 'ja') J-Cert試験日程 @else Jadwal Ujian J-Cert @endif
                        </h3>
                    </div>
                    <div class="widget-content">
                        <ul class="schedule-list">
                            <li>
                                <span class="session-badge">1</span>
                                <div class="session-info">
                                    <span class="session-title">@if($current_locale === 'en') Period 1 (March) @elseif($current_locale === 'ja') 第1回（3月） @else Periode 1 (Maret) @endif</span>
                                    <span class="session-date">@if($current_locale === 'en') Reg: Jan - Feb @elseif($current_locale === 'ja') 受付：1月〜2月 @else Pendaftaran: Jan - Feb @endif</span>
                                </div>
                            </li>
                            <li>
                                <span class="session-badge">2</span>
                                <div class="session-info">
                                    <span class="session-title">@if($current_locale === 'en') Period 2 (July) @elseif($current_locale === 'ja') 第2回（7月） @else Periode 2 (Juli) @endif</span>
                                    <span class="session-date">@if($current_locale === 'en') Reg: May - Jun @elseif($current_locale === 'ja') 受付：5月〜6月 @else Pendaftaran: Mei - Juni @endif</span>
                                </div>
                            </li>
                            <li>
                                <span class="session-badge">3</span>
                                <div class="session-info">
                                    <span class="session-title">@if($current_locale === 'en') Period 3 (Sept) @elseif($current_locale === 'ja') 第3回（9月） @else Periode 3 (September) @endif</span>
                                    <span class="session-date">@if($current_locale === 'en') Reg: Jul - Aug @elseif($current_locale === 'ja') 受付：7月〜8月 @else Pendaftaran: Juli - Agustus @endif</span>
                                </div>
                            </li>
                            <li>
                                <span class="session-badge">4</span>
                                <div class="session-info">
                                    <span class="session-title">@if($current_locale === 'en') Period 4 (Dec) @elseif($current_locale === 'ja') 第4回（12月） @else Periode 4 (Desember) @endif</span>
                                    <span class="session-date">@if($current_locale === 'en') Reg: Oct - Nov @elseif($current_locale === 'ja') 受付：10月〜11月 @else Pendaftaran: Okt - Nov @endif</span>
                                </div>
                            </li>
                        </ul>
                        <a href="{{ route('page.show', ['locale' => $current_locale, 'slug' => 'overview']) }}" class="widget-more-btn">
                            @if($current_locale === 'en') View Full Schedule @elseif($current_locale === 'ja') 試験日程一覧 @else Lihat Jadwal Lengkap @endif &rarr;
                        </a>
                    </div>
                </div>
                <!-- School Recommendation Banner Link -->
                <a href="{{ route('schools', ['locale' => $current_locale]) }}" class="schools-promo-banner">
                    <span class="promo-title">@if($current_locale === 'en') Recommended Schools @elseif($current_locale === 'ja') 認定校・認定団体 @else Rekomendasi Lembaga @endif</span>
                    <span class="promo-desc">@if($current_locale === 'en') Find J-Cert Accredited Schools @elseif($current_locale === 'ja') 認定された教育機関を探す @else Temukan Sekolah Terakreditasi J-Cert @endif</span>
                </a>
            </div>
            
            <div class="col-news">
                <div class="widget-box news-widget">
                    <div class="widget-header">
                        <h3>
                            @if($current_locale === 'en') News & Announcements @elseif($current_locale === 'ja') 最新のニュース・お知らせ @else Berita & Pengumuman Terbaru @endif
                        </h3>
                        <a href="{{ route('news.index', ['locale' => $current_locale]) }}" class="header-more">MORE &raquo;</a>
                    </div>
                    <div class="widget-content">
                        @if($latestNews->isEmpty())
                            <div class="empty-news">
                                @if($current_locale === 'en') No news articles are available at the moment. @elseif($current_locale === 'ja') 現在、新しいお知らせはありません。 @else Belum ada berita terbaru saat ini. @endif
                            </div>
                        @else
                            <ul class="news-list-china">
                                @foreach($latestNews as $item)
                                    <li>
                                        <span class="news-notice-tag">[NOTICE]</span>
                                        <a href="{{ route('news.show', ['locale' => $current_locale, 'slug' => $item->slug]) }}" class="news-title-link">{{ $item->title }}</a>
                                        <span class="news-date-china">{{ $item->published_at ? \Carbon\Carbon::parse($item->published_at)->format('Y-m-d') : $item->created_at->format('Y-m-d') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
                <!-- Recommended Level Description Section -->
                <div class="levels-banner">
                    <h3 class="levels-banner-title">
                        @if($current_locale === 'en') J-Cert Japanese Level Map @elseif($current_locale === 'ja') J-Cert日本語能力評価マップ @else Peta Kemampuan Bahasa Jepang J-Cert @endif
                    </h3>
                    <div class="levels-banner-grid">
                        <div class="lvl-item">
                            <span class="lvl-badge font-master">Master</span>
                            <p>@if($current_locale === 'en') Equivalent N1 (Advanced) @elseif($current_locale === 'ja') N1相当（上級） @else Setara N1 (Tingkat Tinggi) @endif</p>
                        </div>
                        <div class="lvl-item">
                            <span class="lvl-badge font-blevel">B Level</span>
                            <p>@if($current_locale === 'en') Equivalent N2 (Fluent) @elseif($current_locale === 'ja') N2相当（中級） @else Setara N2 (Komunikasi Lancar) @endif</p>
                        </div>
                        <div class="lvl-item">
                            <span class="lvl-badge font-clevel">C Level</span>
                            <p>@if($current_locale === 'en') Equivalent N3 (Pre-Interm.) @elseif($current_locale === 'ja') N3相当（準中級） @else Setara N3 (Dasar Lanjut) @endif</p>
                        </div>
                        <div class="lvl-item">
                            <span class="lvl-badge font-dlevel">D Level</span>
                            <p>@if($current_locale === 'en') Equivalent N4/N5 (Beginner) @elseif($current_locale === 'ja') N4/N5相当（初級） @else Setara N4/N5 (Pemula) @endif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 3: National Test Centers in Indonesia (Grid block) -->
        <div class="layout-row row-centers">
            <div class="centers-box">
                <div class="widget-header">
                    <h3>
                        @if($current_locale === 'en') J-Cert Official Test Center in Indonesia @elseif($current_locale === 'ja') インドネシア国内のJ-Cert公式試験会場 @else Tempat Ujian Resmi J-Cert di Indonesia @endif
                    </h3>
                </div>

                <div class="centers-single-container" style="background: linear-gradient(180deg, #f5f9fc 0%, #eef5fa 100%); padding: 30px; display: flex; justify-content: center; align-items: center;">
                    <div class="center-col single-center" style="max-width: 600px; width: 100%; text-align: center; background: linear-gradient(135deg, #ffffff 0%, #f8fbff 100%); border: 2px solid #5bbdd6; padding: 25px; border-radius: 12px; box-shadow: 0 6px 18px rgba(0, 102, 204, 0.06); transition: var(--transition);">
                        <div class="location-icon" style="font-size: 32px; margin-bottom: 10px;">📍</div>
                        <h4 style="font-size: 14px; font-weight: 800; color: #ff6633; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; border-bottom: none; padding-bottom: 0;">Bekasi, Jawa Barat</h4>
                        <h3 style="font-size: 20px; font-weight: 800; color: var(--primary); margin-bottom: 12px;">LPK Jabung Makmur</h3>
                        <p style="font-size: 13px; color: var(--text-dark); font-weight: 500; line-height: 1.5; margin-bottom: 18px; max-width: 480px; margin-left: auto; margin-right: auto;">
                            @if($current_locale === 'en')
                                LPK Jabung Makmur in Bekasi is the official exam center for J-Cert in Indonesia.
                            @elseif($current_locale === 'ja')
                                ブカシのLPK Jabung Makmurは、インドネシアにおけるJ-Certの公式試験会場です。
                            @else
                                LPK Jabung Makmur di Bekasi merupakan lokasi tempat ujian resmi J-Cert di Indonesia.
                            @endif
                        </p>
                        <a href="{{ route('locations', ['locale' => $current_locale]) }}" class="btn btn-primary" style="background-color: var(--primary); border-color: var(--primary); font-weight: 700; padding: 8px 20px; border-radius: 6px; font-size: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; color: white;">
                            @if($current_locale === 'en') View Location Details @elseif($current_locale === 'ja') 会場詳細を見る @else Lihat Detail Lokasi @endif &raquo;
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 4: Bottom 3-Columns Section (Social media, FAQ list, and PDF Downloads) -->
        <div class="layout-row row-bottom">
            <div class="col-bottom col-social">
                <div class="widget-box green-header">
                    <div class="widget-header">
                        <h3>
                            @if($current_locale === 'en') Contact Us & Socials @elseif($current_locale === 'ja') お問い合わせ・SNS @else Hubungi Kami & Sosmed @endif
                        </h3>
                    </div>
                    <div class="widget-content qr-content">
                        <div class="qr-container">
                            <div class="qr-mock" style="width: 100px; height: 100px; background-color: #f1f5f9; border: 1px dashed var(--primary); display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: bold; margin: 0 auto 10px; border-radius: 6px; color: var(--primary-light);">
                                QR CODE
                            </div>
                            <p class="qr-text">
                                @if($current_locale === 'en') Scan QR Code to connect with our official WhatsApp Support. @elseif($current_locale === 'ja') 公式WhatsAppサポートとつながるには、QRコードをスキャンしてください。 @else Hubungi dukungan WhatsApp resmi J-Cert Indonesia melalui scan kode QR. @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-bottom col-faq">
                <div class="widget-box">
                    <div class="widget-header">
                        <h3>
                            @if($current_locale === 'en') Popular Q&A (FAQ) @elseif($current_locale === 'ja') よくある質問 (FAQ) @else Tanya Jawab Populer (FAQ) @endif
                        </h3>
                        <a href="{{ route('faqs', ['locale' => $current_locale]) }}" class="header-more">MORE &raquo;</a>
                    </div>
                    <div class="widget-content">
                        <ul class="bottom-faq-list">
                            <li>
                                <span class="faq-icon-q">Q</span>
                                <span class="faq-txt">
                                    @if($current_locale === 'en') Is J-Cert certificate recognized for Japan SSW visa? @elseif($current_locale === 'ja') J-Cert証明書は日本の特定技能（SSW）ビザに認定されますか？ @else Apakah sertifikat J-Cert diakui untuk visa kerja SSW Jepang? @endif
                                </span>
                            </li>
                            <li>
                                <span class="faq-icon-q">Q</span>
                                <span class="faq-txt">
                                    @if($current_locale === 'en') How to register candidates in bulk for language schools (LPK)? @elseif($current_locale === 'ja') 日本語学校（LPK）での団体一括登録の方法は？ @else Bagaimana cara mendaftar ujian secara kolektif untuk LPK? @endif
                                </span>
                            </li>
                            <li>
                                <span class="faq-icon-q">Q</span>
                                <span class="faq-txt">
                                    @if($current_locale === 'en') When will the test results be published and issued? @elseif($current_locale === 'ja') 試験結果はいつ発行され公開されますか？ @else Kapan hasil ujian J-Cert biasanya diterbitkan? @endif
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>
@endsection
