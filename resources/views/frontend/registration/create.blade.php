@extends('layouts.app')

@section('title', __('registration.registration_title') . ' - J-Cert Indonesia')

@section('content')
<div class="registration-page-wrapper py-5">
    <div class="container">
        <div class="row">
            <!-- Left Sidebar (Inspired by Chinagnk Left Side Menu) -->
            <div class="col-lg-3 mb-4">
                <div class="sidebar-card card shadow-sm border-0 mb-4">
                    <div class="card-header text-white" style="background: linear-gradient(135deg, #0055bb 0%, #0077cc 100%);">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i>@if($current_locale === 'ja') 試験申込 @elseif($current_locale === 'en') Exam Registration @else Pendaftaran Ujian @endif</h5>
                    </div>
                    <div class="list-group list-group-flush sidebar-menu">
                        <a href="{{ route('registration.create', ['locale' => $locale]) }}" class="list-group-item list-group-item-action active">
                            <i class="fas fa-user me-2"></i>{{ __('registration.registration_title') }}
                        </a>
                        <a href="{{ route('page.show', ['locale' => $locale, 'slug' => 'process']) }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-users me-2"></i>@if($current_locale === 'ja') 団体受験申込 @elseif($current_locale === 'en') Group Registration @else Pendaftaran Kolektif @endif
                        </a>
                        <a href="{{ route('registration.verify', ['locale' => $locale]) }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-search me-2"></i>{{ __('registration.check_registration') }}
                        </a>
                        <a href="{{ route('page.show', ['locale' => $locale, 'slug' => 'process']) }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-print me-2"></i>@if($current_locale === 'ja') 受験票印刷 @elseif($current_locale === 'en') Print Ticket @else Cetak Kartu Ujian @endif
                        </a>
                        <a href="{{ route('page.show', ['locale' => $locale, 'slug' => 'overview']) }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-id-card-alt me-2"></i>@if($current_locale === 'ja') 成績・合否検索 @elseif($current_locale === 'en') Exam Results @else Cek Kelulusan @endif
                        </a>
                    </div>
                </div>

                <!-- Learning Material Banner (Matching GNK Down Banner) -->
                <div class="promo-banner-card card text-white shadow-sm border-0 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #ffa500 0%, #ff6600 100%);">
                    <div class="card-body p-4 text-center">
                        <h6 class="fw-bold mb-2">@if($current_locale === 'ja') GNK学習資料ダウンロード @elseif($current_locale === 'en') Download GNK Materials @else Unduh Materi J-Cert / GNK @endif</h6>
                        <p class="small mb-3 opacity-90">@if($current_locale === 'ja') 試験準備に必要なサンプル問題と資料 @elseif($current_locale === 'en') Exam sample questions & prep guides @else Kumpulan contoh soal dan panduan belajar ujian J-Cert @endif</p>
                        <a href="{{ route('page.show', ['locale' => $locale, 'slug' => 'features']) }}" class="btn btn-sm btn-light fw-bold text-dark rounded-pill px-3">
                            <i class="fas fa-download me-1"></i> @if($current_locale === 'ja') ダウンロード @elseif($current_locale === 'en') Download @else Unduh Sekarang @endif
                        </a>
                    </div>
                </div>

                <!-- Challenge Banner (Matching challenge example GNK block) -->
                <div class="promo-banner-card card shadow-sm border-0 mb-4" style="border-left: 5px solid #00a852;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-success mb-2"><i class="fas fa-puzzle-piece me-2"></i>@if($current_locale === 'ja') J-Cert例題に挑戦！ @elseif($current_locale === 'en') Try J-Cert Examples! @else Tantangan Soal J-Cert @endif</h6>
                        <p class="small text-muted mb-3">@if($current_locale === 'ja') 生活・職能日本語検定の各レベルの例題に挑戦。 @elseif($current_locale === 'en') Challenge yourself with actual test level examples. @else Uji kemampuan Anda dengan contoh soal interaktif tingkat N1-N5. @endif</p>
                        <a href="{{ route('page.show', ['locale' => $locale, 'slug' => 'features']) }}" class="btn btn-sm btn-success rounded-pill px-3 text-white">
                            @if($current_locale === 'ja') 挑戦する @elseif($current_locale === 'en') Try Now @else Mulai Latihan @endif &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Content Area (Notice + Two Columns layout) -->
            <div class="col-lg-9">
                <!-- Breadcrumbs -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home', ['locale' => $locale]) }}"><i class="fas fa-home me-1"></i>@if($current_locale === 'ja') ホーム @elseif($current_locale === 'en') Home @else Beranda @endif</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('registration.registration_title') }}</li>
                    </ol>
                </nav>

                <h2 class="fw-bold mb-4" style="color: var(--primary);">
                    {{ __('registration.registration_title') }}
                </h2>

                <!-- Notice Panel (Matching Chinagnk #ksxz) -->
                <div class="notice-panel card mb-4 border-0 shadow-sm" style="background-color: #fafcfd; border-top: 4px solid #5bbdd6 !important;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-primary mb-3">
                            <i class="fas fa-info-circle me-2"></i>@if($current_locale === 'ja') 申込に関する重要事項 @elseif($current_locale === 'en') Important Notices for Candidates @else Ketentuan & Petunjuk Pendaftaran @endif
                        </h6>
                        <ol class="small text-muted mb-0 ps-3" style="line-height: 1.7;">
                            <li class="mb-2"><strong>@if($current_locale === 'ja') 申込情報の確認： @elseif($current_locale === 'en') Guidelines & Fees: @else Baca Panduan: @endif</strong> 
                                @if($current_locale === 'ja') 申込前に、必ず受験要件と支払い方法に関する案内を詳細にお読みください。 @elseif($current_locale === 'en') Please read the exam guidelines and the payment process rules thoroughly before starting. @else Pastikan Anda telah membaca dengan teliti panduan ujian dan cara pembayaran biaya pendaftaran. @endif</li>
                            <li class="mb-2"><strong>@if($current_locale === 'ja') 過去のデータの不保持： @elseif($current_locale === 'en') Previous Data Not Kept: @else Data Periode Lalu: @endif</strong> 
                                @if($current_locale === 'ja') 過去の受験データは引き継がれません。往届の受験者も新規に登録を行ってください。 @elseif($current_locale === 'en') Exam data from past periods is not preserved. Past candidates must register anew. @else Informasi pendaftaran periode sebelumnya tidak disimpan secara otomatis, peserta periode lama harap mendaftar ulang. @endif</li>
                            <li class="mb-2"><strong>@if($current_locale === 'ja') 新規登録の手順： @elseif($current_locale === 'en') New Registrations: @else Pendaftaran Baru: @endif</strong> 
                                @if($current_locale === 'ja') 今期試験に初めて申し込む方は、左下のフォームよりアカウント登録を完了させてください。 @elseif($current_locale === 'en') If this is your first registration for this batch, complete the registration form below. @else Jika ini adalah pendaftaran pertama Anda untuk periode ini, silakan isi form registrasi di sebelah kiri. @endif</li>
                            <li class="mb-2"><strong>@if($current_locale === 'ja') ログインと状況確認： @elseif($current_locale === 'en') Check Status & Login: @else Login / Lanjut Pendaftaran: @endif</strong> 
                                @if($current_locale === 'ja') すでに申込済みで受験料が未払いの方、または入力を中断された方は、右側のログインパネルから続きを行ってください。 @elseif($current_locale === 'en') If you registered but have not paid or exited midway, use the login panel on the right to proceed. @else Jika Anda sudah mendaftar namun belum melakukan pembayaran atau keluar di tengah proses, gunakan panel login di sebelah kanan untuk melanjutkan. @endif</li>
                            <li><strong>@if($current_locale === 'ja') 規約の厳守： @elseif($current_locale === 'en') Rules & Integrity: @else Kepatuhan Aturan: @endif</strong> 
                                @if($current_locale === 'ja') 受験者は、試験会場の規律、試験規則、および不正行為に対する処置規程を遵守することを誓約します。 @elseif($current_locale === 'en') Candidates pledge to comply with test center discipline, exam rules, and code of conduct policies. @else Peserta berkomitmen mematuhi tata tertib, aturan ujian, dan ketentuan pelanggaran yang berlaku. @endif</li>
                        </ol>
                    </div>
                </div>

                <!-- Main Content Area: Left register form (66%) & Right login/status lookup (33%) -->
                <div class="row">
                    <!-- Left: Register Form -->
                    <div class="col-md-8 mb-4">
                        <!-- Error Messages -->
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                                <h6 class="alert-heading fw-bold">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ __('registration.validation_error') }}
                                </h6>
                                <ul class="mb-0 ps-3 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                                <i class="fas fa-warning me-2"></i>{{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-primary text-white p-3" style="background: linear-gradient(135deg, #0066cc 0%, #3399ff 100%);">
                                <h6 class="mb-0 fw-bold"><i class="fas fa-user-plus me-2"></i>@if($current_locale === 'ja') 新規受験者登録 @elseif($current_locale === 'en') Register New Account @else Registrasi Akun Baru @endif</h6>
                            </div>
                            <div class="card-body p-4">
                                <form action="{{ route('registration.store', ['locale' => $locale]) }}" method="POST" class="needs-validation" novalidate>
                                    @csrf

                                    <!-- Identity Type & Number -->
                                    <div class="row mb-3">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <label for="identity_type" class="form-label fw-bold small text-muted">
                                                {{ __('registration.identity_type') }} <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select form-select-sm @error('identity_type') is-invalid @enderror" 
                                                    id="identity_type" name="identity_type" required>
                                                <option value="">-- {{ __('registration.select_identity_type') }} --</option>
                                                <option value="ktp" {{ old('identity_type') === 'ktp' ? 'selected' : '' }}>
                                                    {{ __('registration.ktp') }}
                                                </option>
                                                <option value="passport" {{ old('identity_type') === 'passport' ? 'selected' : '' }}>
                                                    {{ __('registration.passport') }}
                                                </option>
                                                <option value="sim" {{ old('identity_type') === 'sim' ? 'selected' : '' }}>
                                                    {{ __('registration.sim') }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="identity_number" class="form-label fw-bold small text-muted">
                                                {{ __('registration.identity_number') }} <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control form-control-sm @error('identity_number') is-invalid @enderror" 
                                                   id="identity_number" name="identity_number" 
                                                   value="{{ old('identity_number') }}"
                                                   placeholder="{{ __('registration.identity_number_placeholder') }}"
                                                   required>
                                        </div>
                                    </div>

                                    <!-- Full Name -->
                                    <div class="mb-3">
                                        <label for="full_name" class="form-label fw-bold small text-muted">
                                            {{ __('registration.full_name') }} <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control form-control-sm @error('full_name') is-invalid @enderror" 
                                               id="full_name" name="full_name" 
                                               value="{{ old('full_name') }}"
                                               placeholder="{{ __('registration.full_name_placeholder') }}"
                                               required>
                                    </div>

                                    <!-- Date of Birth & Gender -->
                                    <div class="row mb-3">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <label for="date_of_birth" class="form-label fw-bold small text-muted">
                                                {{ __('registration.date_of_birth') }}
                                            </label>
                                            <input type="date" class="form-control form-control-sm @error('date_of_birth') is-invalid @enderror" 
                                                   id="date_of_birth" name="date_of_birth" 
                                                   value="{{ old('date_of_birth') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="gender" class="form-label fw-bold small text-muted">
                                                {{ __('registration.gender') }}
                                            </label>
                                            <select class="form-select form-select-sm @error('gender') is-invalid @enderror" 
                                                    id="gender" name="gender">
                                                <option value="">-- {{ __('registration.select_gender') }} --</option>
                                                <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>
                                                    {{ __('registration.male') }}
                                                </option>
                                                <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>
                                                    {{ __('registration.female') }}
                                                </option>
                                                <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>
                                                    {{ __('registration.other') }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Phone Number -->
                                    <div class="mb-3">
                                        <label for="phone_number" class="form-label fw-bold small text-muted">
                                            {{ __('registration.phone_number') }}
                                        </label>
                                        <input type="tel" class="form-control form-control-sm @error('phone_number') is-invalid @enderror" 
                                               id="phone_number" name="phone_number" 
                                               value="{{ old('phone_number') }}"
                                               placeholder="{{ __('registration.phone_placeholder') }}">
                                    </div>

                                    <hr class="my-4 text-muted">

                                    <!-- Province & City -->
                                    <div class="row mb-3">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <label for="province" class="form-label fw-bold small text-muted">
                                                {{ __('registration.province') }}
                                            </label>
                                            <input type="text" class="form-control form-control-sm @error('province') is-invalid @enderror" 
                                                   id="province" name="province" 
                                                   value="{{ old('province') }}"
                                                   placeholder="{{ __('registration.province_placeholder') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="city" class="form-label fw-bold small text-muted">
                                                {{ __('registration.city') }}
                                            </label>
                                            <input type="text" class="form-control form-control-sm @error('city') is-invalid @enderror" 
                                                   id="city" name="city" 
                                                   value="{{ old('city') }}"
                                                   placeholder="{{ __('registration.city_placeholder') }}">
                                        </div>
                                    </div>

                                    <!-- Full Address -->
                                    <div class="mb-3">
                                        <label for="address" class="form-label fw-bold small text-muted">
                                            {{ __('registration.address') }}
                                        </label>
                                        <textarea class="form-control form-control-sm @error('address') is-invalid @enderror" 
                                                  id="address" name="address" rows="2"
                                                  placeholder="{{ __('registration.address_placeholder') }}">{{ old('address') }}</textarea>
                                    </div>

                                    <hr class="my-4 text-muted">

                                    <!-- Email -->
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-bold small text-muted">
                                            {{ __('registration.email') }} <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" 
                                               id="email" name="email" 
                                               value="{{ old('email') }}"
                                               placeholder="{{ __('registration.email_placeholder') }}"
                                               required>
                                        <small class="form-text text-muted d-block mt-1 small-help">
                                            {{ __('registration.email_help') }}
                                        </small>
                                    </div>

                                    <!-- Password & Confirm -->
                                    <div class="row mb-3">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <label for="password" class="form-label fw-bold small text-muted">
                                                {{ __('registration.password') }} <span class="text-danger">*</span>
                                            </label>
                                            <input type="password" class="form-control form-control-sm @error('password') is-invalid @enderror" 
                                                   id="password" name="password" 
                                                   placeholder="{{ __('registration.password_placeholder') }}"
                                                   required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="password_confirmation" class="form-label fw-bold small text-muted">
                                                {{ __('registration.password_confirmation') }} <span class="text-danger">*</span>
                                            </label>
                                            <input type="password" class="form-control form-control-sm @error('password_confirmation') is-invalid @enderror" 
                                                   id="password_confirmation" name="password_confirmation" 
                                                   placeholder="{{ __('registration.password_confirmation_placeholder') }}"
                                                   required>
                                        </div>
                                        <div class="col-12 mt-2">
                                            <div class="password-strength-container">
                                                <div class="progress" style="height: 3px;">
                                                    <div class="progress-bar" id="passwordStrength" style="width: 0%"></div>
                                                </div>
                                                <small id="passwordStrengthText" class="text-muted d-block mt-1" style="font-size: 11px;"></small>
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="my-4 text-muted">

                                    <!-- Batch & Location Selection -->
                                    <div class="row mb-3">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <label for="registration_batch_id" class="form-label fw-bold small text-muted">
                                                {{ __('registration.exam_period') }} <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select form-select-sm @error('registration_batch_id') is-invalid @enderror" 
                                                    id="registration_batch_id" name="registration_batch_id" required>
                                                <option value="">-- {{ __('registration.select_batch') }} --</option>
                                                @foreach($batches as $batch)
                                                    <option value="{{ $batch->id }}" 
                                                            {{ old('registration_batch_id') == $batch->id ? 'selected' : '' }}>
                                                        {{ $batch->batch_name }} 
                                                        ({{ __('registration.reg') }}: {{ $batch->registration_start_date->format('d M Y') }} - {{ $batch->registration_end_date->format('d M Y') }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="exam_location_id" class="form-label fw-bold small text-muted">
                                                {{ __('registration.test_location') }} <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select form-select-sm @error('exam_location_id') is-invalid @enderror" 
                                                    id="exam_location_id" name="exam_location_id" required>
                                                <option value="">-- {{ __('registration.select_location') }} --</option>
                                                @foreach($locations as $location)
                                                    <option value="{{ $location->id }}" 
                                                            {{ old('exam_location_id') == $location->id ? 'selected' : '' }}>
                                                        {{ $location->location_name }} 
                                                        ({{ $location->city }}, {{ $location->province }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Terms & Conditions -->
                                    <div class="card bg-light border-0 p-3 mb-4 mt-4">
                                        <div class="form-check">
                                            <input class="form-check-input @error('agree_terms') is-invalid @enderror" 
                                                   type="checkbox" id="agree_terms" name="agree_terms" value="1" required>
                                            <label class="form-check-label small" for="agree_terms">
                                                {{ __('registration.agree_terms_1') }}
                                                <a href="#" class="text-primary fw-bold text-decoration-underline">{{ __('registration.terms_and_conditions') }}</a>
                                                {{ __('registration.agree_terms_2') }}
                                                <span class="text-danger">*</span>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary fw-bold" style="background-color: var(--primary); border-color: var(--primary);">
                                            <i class="fas fa-paper-plane me-2"></i>{{ __('registration.submit_registration') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Login / Status Lookup -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm mb-4 sticky-top-login" style="border-top: 4px solid var(--accent-gold) !important; top: 100px; z-index: 10;">
                            <div class="card-header bg-light p-3 border-bottom">
                                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-sign-in-alt me-2 text-warning"></i>{{ __('registration.check_registration') }}</h6>
                            </div>
                            <div class="card-body p-4">
                                <p class="small text-muted mb-3">{{ __('registration.verify_instructions') }}</p>
                                <form action="{{ route('registration.check-status', ['locale' => $locale]) }}" method="POST">
                                    @csrf

                                    <!-- Identity Number -->
                                    <div class="mb-3">
                                        <label for="login_identity_number" class="form-label fw-bold small text-muted">
                                            {{ __('registration.identity_number') }}
                                        </label>
                                        <input type="text" class="form-control form-control-sm" 
                                               id="login_identity_number" name="identity_number" 
                                               placeholder="{{ __('registration.enter_identity_number') }}"
                                               required>
                                    </div>

                                    <!-- Email -->
                                    <div class="mb-3">
                                        <label for="login_email" class="form-label fw-bold small text-muted">
                                            {{ __('registration.email') }}
                                        </label>
                                        <input type="email" class="form-control form-control-sm" 
                                               id="login_email" name="email" 
                                               placeholder="{{ __('registration.enter_email') }}"
                                               required>
                                    </div>

                                    <!-- Submit Login -->
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-warning fw-bold text-dark btn-sm">
                                            <i class="fas fa-check me-2"></i>{{ __('registration.verify') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Password Strength Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const password = document.getElementById('password');
    if(password) {
        password.addEventListener('input', function() {
            const passwordVal = this.value;
            const strengthBar = document.getElementById('passwordStrength');
            const strengthText = document.getElementById('passwordStrengthText');
            
            let strength = 0;
            
            if (passwordVal.length >= 8) strength++;
            if (passwordVal.length >= 12) strength++;
            if (/[a-z]/.test(passwordVal)) strength++;
            if (/[A-Z]/.test(passwordVal)) strength++;
            if (/\d/.test(passwordVal)) strength++;
            if (/[@$!%*?&]/.test(passwordVal)) strength++;
            
            const percentage = (strength / 6) * 100;
            strengthBar.style.width = percentage + '%';
            
            if (strength <= 2) {
                strengthBar.className = 'progress-bar bg-danger';
                strengthText.textContent = '{{ __("registration.password_weak") }}';
            } else if (strength <= 4) {
                strengthBar.className = 'progress-bar bg-warning';
                strengthText.textContent = '{{ __("registration.password_medium") }}';
            } else {
                strengthBar.className = 'progress-bar bg-success';
                strengthText.textContent = '{{ __("registration.password_strong") }}';
            }
        });
    }
});
</script>

<style>
    .registration-page-wrapper {
        background-color: #f7fafc;
    }
    .sidebar-menu .list-group-item {
        font-weight: 500;
        font-size: 14px;
        padding: 12px 20px;
        border-color: #f1f5f9;
        color: #475569;
        transition: all 0.2s ease;
    }
    .sidebar-menu .list-group-item:hover {
        background-color: #f8fafc;
        color: var(--primary);
        padding-left: 24px;
    }
    .sidebar-menu .list-group-item.active {
        background: linear-gradient(135deg, #0066cc 0%, #3399ff 100%);
        border-color: transparent;
        color: #fff;
    }
    .sidebar-menu .list-group-item.active:hover {
        color: #fff;
        padding-left: 20px;
    }
    .breadcrumb-item, .breadcrumb-item a {
        font-size: 13px;
        color: #64748b;
    }
    .breadcrumb-item a:hover {
        color: var(--primary);
    }
    .breadcrumb-item.active {
        color: #334155;
        font-weight: 500;
    }
    .notice-panel {
        border-left: 5px solid #5bbdd6;
    }
    .form-label {
        margin-bottom: 4px;
    }
    .form-control-sm, .form-select-sm {
        padding: 8px 12px;
        border-radius: 6px;
        border-color: #cbd5e1;
        font-size: 14px;
    }
    .form-control-sm:focus, .form-select-sm:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.15);
    }
    .card {
        box-shadow: 0 1px 3px 0 rgba(0,0,0,0.05), 0 1px 2px 0 rgba(0,0,0,0.03);
    }
    .small-help {
        font-size: 11px;
        color: #94a3b8;
    }
    .progress {
        background-color: #e2e8f0;
    }
    .sticky-top-login {
        position: -webkit-sticky;
        position: sticky;
    }
</style>
@endsection
