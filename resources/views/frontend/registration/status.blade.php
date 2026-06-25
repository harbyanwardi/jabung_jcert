@extends('layouts.app')

@section('title', __('registration.registration_status') . ' - J-Cert Indonesia')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Back Button -->
            <a href="{{ route('registration.verify', ['locale' => $locale]) }}" class="btn btn-outline-secondary mb-4 btn-sm px-4">
                <i class="fas fa-arrow-left me-2"></i>{{ __('registration.back') }}
            </a>

            <!-- ===== STATUS CARD ===== -->
            <div class="card mb-4 border-0 shadow-sm status-main-card">
                <div class="card-header text-white p-4" style="background: linear-gradient(135deg, #0066cc 0%, #5bbdd6 100%);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">{{ $registration->full_name }}</h5>
                            <small class="opacity-75">
                                <i class="fas fa-hashtag me-1"></i>Reg. #{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}
                                &nbsp;|&nbsp;
                                <i class="fas fa-calendar-alt me-1"></i>{{ $registration->created_at->format('d M Y') }}
                            </small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">

                    <!-- Personal Information -->
                    <h6 class="fw-bold mb-3 section-title">
                        <i class="fas fa-user me-2" style="color: #5bbdd6;"></i>{{ __('registration.personal_info') }}
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="info-item">
                                <p class="mb-0 text-muted small">{{ __('registration.identity_number') }}</p>
                                <p class="fw-semibold mb-0">{{ $registration->identity_number }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <p class="mb-0 text-muted small">{{ __('registration.email') }}</p>
                                <p class="fw-semibold mb-0">
                                    <a href="mailto:{{ $registration->email }}" class="text-decoration-none">{{ $registration->email }}</a>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <p class="mb-0 text-muted small">{{ __('registration.phone_number') }}</p>
                                <p class="fw-semibold mb-0">{{ $registration->phone_number ?? '-' }}</p>
                            </div>
                        </div>
                        @if($registration->date_of_birth)
                        <div class="col-md-6">
                            <div class="info-item">
                                <p class="mb-0 text-muted small">{{ __('registration.date_of_birth') }}</p>
                                <p class="fw-semibold mb-0">{{ $registration->date_of_birth->format('d F Y') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <hr class="my-3">

                    <!-- Exam Information -->
                    <h6 class="fw-bold mb-3 section-title">
                        <i class="fas fa-calendar-check me-2" style="color: #5bbdd6;"></i>{{ __('registration.exam_info') }}
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="info-item">
                                <p class="mb-0 text-muted small">{{ __('registration.exam_period') }}</p>
                                <p class="fw-semibold mb-0">{{ $registration->batch->batch_name ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <p class="mb-0 text-muted small">{{ __('registration.exam_date') }}</p>
                                <p class="fw-semibold mb-0">
                                    @if($registration->batch)
                                        {{ $registration->batch->exam_date->format('d F Y') }}
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <p class="mb-0 text-muted small">{{ __('registration.test_location') }}</p>
                                <p class="fw-semibold mb-0">{{ $registration->location->location_name ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <p class="mb-0 text-muted small">{{ __('registration.city') }}</p>
                                <p class="fw-semibold mb-0">
                                    @if($registration->location)
                                        {{ $registration->location->city }}, {{ $registration->location->province }}
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-3">

                    <!-- Status Badges -->
                    <h6 class="fw-bold mb-3 section-title">
                        <i class="fas fa-tasks me-2" style="color: #5bbdd6;"></i>{{ __('registration.status_info') }}
                    </h6>
                    <div class="row g-3 mb-2">
                        <div class="col-md-6">
                            <div class="info-item">
                                <p class="mb-2 text-muted small">{{ __('registration.registration_status') }}</p>
                                @if($registration->status === 'pending')
                                    <span class="badge-status pending-badge">
                                        <i class="fas fa-clock me-1"></i>Menunggu Verifikasi
                                    </span>
                                @elseif($registration->status === 'confirmed')
                                    <span class="badge-status confirmed-badge">
                                        <i class="fas fa-check-circle me-1"></i>Terkonfirmasi
                                    </span>
                                @elseif($registration->status === 'completed')
                                    <span class="badge-status completed-badge">
                                        <i class="fas fa-star me-1"></i>Selesai
                                    </span>
                                @else
                                    <span class="badge-status cancelled-badge">
                                        <i class="fas fa-times-circle me-1"></i>Dibatalkan
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <p class="mb-2 text-muted small">{{ __('registration.payment_status') }}</p>
                                @if($registration->payment_status === 'pending')
                                    <span class="badge-status pending-badge">
                                        <i class="fas fa-wallet me-1"></i>Belum Bayar
                                    </span>
                                @elseif($registration->payment_status === 'completed')
                                    <span class="badge-status completed-badge">
                                        <i class="fas fa-check-circle me-1"></i>Lunas
                                    </span>
                                @else
                                    <span class="badge-status cancelled-badge">
                                        <i class="fas fa-exclamation-triangle me-1"></i>Gagal
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($registration->ticket_generated_at)
                        <div class="alert alert-success border-0 mt-3" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ __('registration.ticket_ready') }}
                            <br><small>{{ __('registration.ticket_generated') }}: {{ $registration->ticket_generated_at->format('d F Y H:i') }}</small>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ===== PAYMENT SECTION - Only show if status is confirmed ===== --}}
            @if($registration->status === 'confirmed')

                {{-- ===== PAYMENT INFO CARD ===== --}}
                <div class="card border-0 shadow-sm mb-4 payment-info-card">
                    <div class="card-header p-3" style="background: linear-gradient(135deg, #1a472a 0%, #2d7a4f 100%);">
                        <h6 class="mb-0 text-white fw-bold">
                            <i class="fas fa-university me-2"></i>Informasi Pembayaran
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted small mb-4">
                            <i class="fas fa-info-circle me-1 text-primary"></i>
                            Silakan lakukan pembayaran ke rekening berikut sesuai nominal yang tertera, kemudian upload bukti pembayaran di bawah ini.
                        </p>

                        <div class="row g-3">
                            <!-- Bank Account 1 -->
                            <div class="col-md-6">
                                <div class="bank-card p-3 rounded-3 h-100" style="background: linear-gradient(135deg, #003087 0%, #004bb5 100%);">
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <div class="bank-logo-placeholder">BNI</div>
                                        <div>
                                            <p class="mb-0 text-white fw-bold" style="font-size: 13px;">Bank BNI</p>
                                            <p class="mb-0 text-white opacity-75" style="font-size: 11px;">Bank Negara Indonesia</p>
                                        </div>
                                    </div>
                                    <p class="text-white opacity-75 small mb-1">Nomor Rekening</p>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <h5 class="text-white fw-bold mb-0 account-number" id="bni-account">1234567890</h5>
                                        <button class="btn btn-sm btn-light opacity-75 py-0 px-2 copy-btn" data-copy="1234567890" title="Salin nomor rekening">
                                            <i class="fas fa-copy" style="font-size:11px;"></i>
                                        </button>
                                    </div>
                                    <p class="text-white opacity-75 small mb-1">Atas Nama</p>
                                    <p class="text-white fw-semibold mb-0" style="font-size: 13px;">J-CERT INDONESIA</p>
                                </div>
                            </div>

                            <!-- Bank Account 2 -->
                            <div class="col-md-6">
                                <div class="bank-card p-3 rounded-3 h-100" style="background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);">
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <div class="bank-logo-placeholder">BRI</div>
                                        <div>
                                            <p class="mb-0 text-white fw-bold" style="font-size: 13px;">Bank BRI</p>
                                            <p class="mb-0 text-white opacity-75" style="font-size: 11px;">Bank Rakyat Indonesia</p>
                                        </div>
                                    </div>
                                    <p class="text-white opacity-75 small mb-1">Nomor Rekening</p>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <h5 class="text-white fw-bold mb-0 account-number" id="bri-account">0987654321</h5>
                                        <button class="btn btn-sm btn-light opacity-75 py-0 px-2 copy-btn" data-copy="0987654321" title="Salin nomor rekening">
                                            <i class="fas fa-copy" style="font-size:11px;"></i>
                                        </button>
                                    </div>
                                    <p class="text-white opacity-75 small mb-1">Atas Nama</p>
                                    <p class="text-white fw-semibold mb-0" style="font-size: 13px;">J-CERT INDONESIA</p>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Amount -->
                        <div class="payment-amount-box mt-4 p-4 rounded-3" style="background: linear-gradient(135deg, #e8f5e9 0%, #f1f8e9 100%); border: 2px dashed #4caf50;">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <p class="mb-1 small text-muted fw-semibold">Nominal Biaya Pendaftaran</p>
                                    <h3 class="fw-bold mb-0" style="color: #1a7f37;">
                                        @if($registration->payment_amount)
                                            Rp {{ number_format($registration->payment_amount, 0, ',', '.') }}
                                        @else
                                            Rp 350.000
                                        @endif
                                    </h3>
                                    <small class="text-muted">per peserta (sudah termasuk biaya administrasi)</small>
                                </div>
                                <div class="text-end">
                                    <div class="badge bg-success px-3 py-2" style="font-size: 13px;">
                                        <i class="fas fa-check-circle me-1"></i>Terverifikasi
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning border-0 mt-3 mb-0 small" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Perhatian:</strong> Harap transfer sesuai nominal yang tertera. Sertakan nama peserta pada keterangan transfer.
                            Batas waktu pembayaran adalah <strong>2×24 jam</strong> setelah notifikasi konfirmasi diterima.
                        </div>
                    </div>
                </div>

                {{-- ===== UPLOAD PAYMENT PROOF CARD ===== --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header p-3" style="background: linear-gradient(135deg, #5bbdd6 0%, #3399cc 100%);">
                        <h6 class="mb-0 text-white fw-bold">
                            <i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran
                        </h6>
                    </div>
                    <div class="card-body p-4">

                        {{-- Success message after upload --}}
                        @if(session('payment_success'))
                            <div class="alert alert-success border-0 mb-4" role="alert">
                                <div class="d-flex align-items-start gap-3">
                                    <i class="fas fa-check-circle fa-2x text-success flex-shrink-0 mt-1"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">Upload Berhasil!</h6>
                                        <p class="mb-0">{{ session('payment_success') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Error message --}}
                        @if(session('payment_error'))
                            <div class="alert alert-danger border-0 mb-4" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ session('payment_error') }}
                            </div>
                        @endif

                        {{-- Already uploaded notice --}}
                        @if($registration->payment_verification_status === 'uploaded' || $registration->payment_verification_status === 'verified')
                            <div class="upload-success-notice p-4 rounded-3 mb-4 text-center" style="background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); border: 2px solid #90caf9;">
                                <i class="fas fa-file-check fa-3x mb-3" style="color: #1976d2;"></i>
                                <h6 class="fw-bold mb-2" style="color: #1976d2;">Bukti Pembayaran Telah Diunggah</h6>
                                <p class="text-muted small mb-2">
                                    Diunggah pada: {{ $registration->payment_proof_uploaded_at ? $registration->payment_proof_uploaded_at->format('d F Y, H:i') . ' WIB' : '-' }}
                                </p>
                                @if($registration->payment_verification_status === 'verified')
                                    <span class="badge bg-success px-3 py-2">
                                        <i class="fas fa-shield-check me-1"></i>Telah Diverifikasi Admin
                                    </span>
                                @else
                                    <div class="alert alert-info border-0 mt-3 mb-0 small" role="alert">
                                        <i class="fas fa-hourglass-half me-2"></i>
                                        <strong>Pembayaran anda sedang diverifikasi, anda akan diinformasikan lebih lanjut.</strong>
                                    </div>
                                @endif
                            </div>
                        @endif

                        {{-- Upload form (show if not yet uploaded or rejected) --}}
                        @if(in_array($registration->payment_verification_status, ['not_uploaded', 'rejected']))
                            @if($registration->payment_verification_status === 'rejected')
                                <div class="alert alert-danger border-0 mb-4 small">
                                    <i class="fas fa-times-circle me-2"></i>
                                    <strong>Bukti pembayaran sebelumnya ditolak.</strong> Silakan upload ulang bukti pembayaran yang valid.
                                </div>
                            @endif

                            <form action="{{ route('registration.upload-payment', ['locale' => $locale]) }}"
                                  method="POST"
                                  enctype="multipart/form-data"
                                  id="uploadPaymentForm">
                                @csrf

                                <input type="hidden" name="identity_number" value="{{ $registration->identity_number }}">
                                <input type="hidden" name="email" value="{{ $registration->email }}">

                                <!-- Participant Name -->
                                <div class="mb-4">
                                    <label for="participant_name" class="form-label fw-bold small text-muted">
                                        <i class="fas fa-user me-1"></i>Nama Peserta <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           class="form-control @error('participant_name') is-invalid @enderror"
                                           id="participant_name"
                                           name="participant_name"
                                           value="{{ old('participant_name', $registration->full_name) }}"
                                           placeholder="Masukkan nama sesuai yang sudah diregistrasi"
                                           required>
                                    <small class="form-text text-muted">Pastikan nama sesuai dengan data pendaftaran Anda.</small>
                                    @error('participant_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- File Upload -->
                                <div class="mb-4">
                                    <label for="payment_proof" class="form-label fw-bold small text-muted">
                                        <i class="fas fa-image me-1"></i>Bukti Pembayaran <span class="text-danger">*</span>
                                    </label>
                                    <div class="upload-drop-zone" id="uploadDropZone">
                                        <input type="file"
                                               class="upload-input @error('payment_proof') is-invalid @enderror"
                                               id="payment_proof"
                                               name="payment_proof"
                                               accept=".jpg,.jpeg,.png,.pdf"
                                               required>
                                        <div class="upload-placeholder" id="uploadPlaceholder">
                                            <i class="fas fa-cloud-upload-alt fa-2x mb-2" style="color: #5bbdd6;"></i>
                                            <p class="mb-1 fw-semibold" style="color: #5bbdd6;">Klik atau seret file ke sini</p>
                                            <p class="text-muted small mb-0">Format: JPG, PNG, PDF &bull; Maks. 2MB</p>
                                        </div>
                                        <div class="upload-preview d-none" id="uploadPreview">
                                            <i class="fas fa-file-image fa-2x mb-2 text-success"></i>
                                            <p class="mb-0 fw-semibold text-success" id="uploadFileName"></p>
                                            <small class="text-muted" id="uploadFileSize"></small>
                                        </div>
                                    </div>
                                    @error('payment_proof')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Submit Button -->
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg fw-bold" id="uploadBtn"
                                            style="background: linear-gradient(135deg, #5bbdd6 0%, #3399cc 100%); border: none;">
                                        <i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran
                                    </button>
                                </div>
                            </form>
                        @endif

                    </div>
                </div>

            @elseif($registration->status === 'pending')
                {{-- Still pending verification --}}
                <div class="card border-0 shadow-sm mb-4 verification-pending-card">
                    <div class="card-body p-4 text-center">
                        <div class="pulse-icon mb-3">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #856404;">Menunggu Verifikasi Data</h5>
                        <p class="text-muted mb-0">
                            Registrasi Anda sedang diverifikasi oleh tim kami. Informasi pembayaran akan tersedia setelah verifikasi selesai.
                            Anda akan dihubungi melalui email <strong>{{ $registration->email }}</strong> atau nomor telepon yang terdaftar.
                        </p>
                    </div>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="d-flex gap-2 flex-wrap">
                @if($registration->ticket_generated_at)
                    <button class="btn btn-success btn-lg fw-bold flex-fill">
                        <i class="fas fa-download me-2"></i>{{ __('registration.download_ticket') }}
                    </button>
                @endif
                <a href="{{ route('home', ['locale' => $locale]) }}" class="btn btn-outline-secondary btn-lg flex-fill">
                    <i class="fas fa-home me-2"></i>{{ __('registration.back_to_home') }}
                </a>
            </div>

        </div>
    </div>
</div>

<style>
    .status-main-card { border-radius: 14px; overflow: hidden; }
    .avatar-circle {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        color: white;
        flex-shrink: 0;
    }
    .section-title { color: #334155; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
    .info-item {
        background: #f8fafc;
        border-radius: 8px;
        padding: 12px 14px;
        border-left: 3px solid #e2e8f0;
        height: 100%;
    }
    .badge-status {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 13px;
    }
    .pending-badge   { background: #fff3cd; color: #856404; border: 1px solid #ffc107; }
    .confirmed-badge { background: #d1ecf1; color: #0c5460; border: 1px solid #5bbdd6; }
    .completed-badge { background: #d4edda; color: #155724; border: 1px solid #28a745; }
    .cancelled-badge { background: #f8d7da; color: #721c24; border: 1px solid #dc3545; }

    .payment-info-card { border-radius: 14px; overflow: hidden; }
    .bank-card { border-radius: 12px; }
    .bank-logo-placeholder {
        width: 44px;
        height: 44px;
        background: rgba(255,255,255,0.25);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-size: 12px;
        color: white;
        flex-shrink: 0;
    }
    .account-number { letter-spacing: 2px; font-size: 1.3rem !important; }
    .copy-btn { border-radius: 6px !important; line-height: 1.6; }

    /* Upload Drop Zone */
    .upload-drop-zone {
        position: relative;
        border: 2px dashed #5bbdd6;
        border-radius: 12px;
        padding: 36px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #f8fcff;
        overflow: hidden;
    }
    .upload-drop-zone:hover, .upload-drop-zone.drag-over {
        border-color: #0066cc;
        background: #e8f4fd;
        transform: scale(1.01);
    }
    .upload-input {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }
    .upload-placeholder, .upload-preview { pointer-events: none; }

    /* Verification pending */
    .verification-pending-card { background: linear-gradient(135deg, #fffde7 0%, #fff8e1 100%); border: 2px solid #ffecb3 !important; border-radius: 14px !important; }
    .pulse-icon { animation: pulse 2s infinite; display: inline-block; }
    @keyframes pulse {
        0%   { transform: scale(1); }
        50%  { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .card { box-shadow: 0 2px 12px rgba(0,0,0,0.06); border-radius: 12px; overflow: hidden; }
    .badge { padding: 0.4rem 0.75rem; font-size: 0.8rem; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ── Copy to clipboard ──
    document.querySelectorAll('.copy-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var text = this.getAttribute('data-copy');
            navigator.clipboard.writeText(text).then(function() {
                btn.innerHTML = '<i class="fas fa-check" style="font-size:11px; color:#28a745;"></i>';
                setTimeout(function() {
                    btn.innerHTML = '<i class="fas fa-copy" style="font-size:11px;"></i>';
                }, 2000);
            });
        });
    });

    // ── File upload preview ──
    var fileInput  = document.getElementById('payment_proof');
    var dropZone   = document.getElementById('uploadDropZone');
    var placeholder = document.getElementById('uploadPlaceholder');
    var preview    = document.getElementById('uploadPreview');
    var fileName   = document.getElementById('uploadFileName');
    var fileSize   = document.getElementById('uploadFileSize');

    if (fileInput) {
        fileInput.addEventListener('change', function() {
            handleFile(this.files[0]);
        });

        // Drag and drop
        dropZone.addEventListener('dragover', function(e) {
            e.preventDefault();
            dropZone.classList.add('drag-over');
        });
        dropZone.addEventListener('dragleave', function() {
            dropZone.classList.remove('drag-over');
        });
        dropZone.addEventListener('drop', function(e) {
            e.preventDefault();
            dropZone.classList.remove('drag-over');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                handleFile(e.dataTransfer.files[0]);
            }
        });
    }

    function handleFile(file) {
        if (!file) return;
        placeholder.classList.add('d-none');
        preview.classList.remove('d-none');
        fileName.textContent = file.name;
        var sizeKb = (file.size / 1024).toFixed(1);
        var sizeMb = (file.size / 1024 / 1024).toFixed(2);
        fileSize.textContent = sizeKb > 1024 ? sizeMb + ' MB' : sizeKb + ' KB';

        // Change icon based on type
        var icon = preview.querySelector('i');
        if (file.type === 'application/pdf') {
            icon.className = 'fas fa-file-pdf fa-2x mb-2 text-danger';
        } else {
            icon.className = 'fas fa-file-image fa-2x mb-2 text-success';
        }
    }

    // ── Form submit loading state ──
    var uploadForm = document.getElementById('uploadPaymentForm');
    var uploadBtn  = document.getElementById('uploadBtn');
    if (uploadForm && uploadBtn) {
        uploadForm.addEventListener('submit', function() {
            uploadBtn.disabled = true;
            uploadBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengunggah...';
        });
    }
});
</script>
@endsection
