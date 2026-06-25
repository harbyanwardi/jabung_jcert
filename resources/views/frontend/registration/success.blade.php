@extends('layouts.app')

@section('title', __('registration.registration_success') . ' - J-Cert Indonesia')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <!-- Success Icon Animation -->
            <div class="text-center mb-4">
                <div class="success-icon-wrapper mx-auto mb-3">
                    <div class="success-circle">
                        <i class="fas fa-check success-check"></i>
                    </div>
                </div>
                <h2 class="fw-bold" style="color: #1a7f37;">Pendaftaran Berhasil Dikirim!</h2>
                <p class="text-muted">Nomor Registrasi Anda: <strong style="color: #0066cc;">#{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}</strong></p>
            </div>

            <!-- Main Status Message -->
            <div class="card border-0 shadow mb-4 status-message-card">
                <div class="card-body p-4 text-center">
                    <div class="status-icon-row mb-3">
                        <span class="status-dot pending"></span>
                        <span class="status-line"></span>
                        <span class="status-dot inactive"></span>
                        <span class="status-line"></span>
                        <span class="status-dot inactive"></span>
                    </div>
                    <div class="d-flex justify-content-between px-2 mb-4">
                        <small class="fw-bold text-warning" style="font-size: 11px;">Terdaftar</small>
                        <small class="text-muted" style="font-size: 11px;">Diverifikasi</small>
                        <small class="text-muted" style="font-size: 11px;">Pembayaran</small>
                    </div>

                    <div class="alert-verification p-4 rounded-3 mb-3" style="background: linear-gradient(135deg, #fff8e1 0%, #fff3cd 100%); border-left: 5px solid #ffc107;">
                        <div class="d-flex align-items-start gap-3">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock text-warning" style="font-size: 2rem;"></i>
                            </div>
                            <div class="text-start">
                                <h5 class="fw-bold mb-2" style="color: #856404;">Sedang Dalam Verifikasi</h5>
                                <p class="mb-0" style="color: #6b5a00; line-height: 1.7;">
                                    Registrasi Anda sudah diterima dan <strong>sedang diverifikasi</strong> oleh tim kami.
                                    Anda akan dihubungi jika sudah diverifikasi untuk melanjutkan ke proses pembayaran.
                                </p>
                            </div>
                        </div>
                    </div>

                    <p class="small text-muted mb-0">
                        <i class="fas fa-envelope me-1"></i>
                        Informasi lebih lanjut akan dikirimkan ke email <strong>{{ $registration->email }}</strong>
                    </p>
                </div>
            </div>

            <!-- Registration Details Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header p-3" style="background: linear-gradient(135deg, #0066cc 0%, #3399ff 100%);">
                    <h6 class="mb-0 text-white fw-bold">
                        <i class="fas fa-info-circle me-2"></i>{{ __('registration.registration_details') }}
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="detail-item">
                                <p class="mb-1 small text-muted">{{ __('registration.registration_number') }}</p>
                                <p class="fw-bold mb-0" style="color: #0066cc; font-size: 1.1rem;">
                                    #{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <p class="mb-1 small text-muted">{{ __('registration.registration_date') }}</p>
                                <p class="fw-semibold mb-0">{{ $registration->created_at->format('d F Y, H:i') }} WIB</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <p class="mb-1 small text-muted">{{ __('registration.full_name') }}</p>
                                <p class="fw-semibold mb-0">{{ $registration->full_name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <p class="mb-1 small text-muted">{{ __('registration.email') }}</p>
                                <p class="fw-semibold mb-0">{{ $registration->email }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <p class="mb-1 small text-muted">{{ __('registration.identity_number') }}</p>
                                <p class="fw-semibold mb-0">{{ $registration->identity_number }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <p class="mb-1 small text-muted">{{ __('registration.exam_period') }}</p>
                                <p class="fw-semibold mb-0">{{ $registration->batch->batch_name ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <p class="mb-1 small text-muted">{{ __('registration.test_location') }}</p>
                                <p class="fw-semibold mb-0">{{ $registration->location->location_name ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <p class="mb-1 small text-muted">{{ __('registration.status') }}</p>
                                <span class="badge bg-warning text-dark px-3 py-2">
                                    <i class="fas fa-clock me-1"></i> Menunggu Verifikasi
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- What to do next -->
            <div class="card border-0 shadow-sm mb-4" style="border-left: 5px solid #5bbdd6 !important;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="color: #0066cc;">
                        <i class="fas fa-list-check me-2"></i>Langkah Selanjutnya
                    </h6>
                    <div class="next-steps">
                        <div class="step-item d-flex gap-3 mb-3">
                            <div class="step-number">1</div>
                            <div>
                                <p class="mb-0 fw-semibold">Tunggu Verifikasi</p>
                                <p class="mb-0 small text-muted">Tim kami akan memverifikasi data pendaftaran Anda dan menghubungi Anda via email atau telepon.</p>
                            </div>
                        </div>
                        <div class="step-item d-flex gap-3 mb-3">
                            <div class="step-number">2</div>
                            <div>
                                <p class="mb-0 fw-semibold">Terima Konfirmasi Pembayaran</p>
                                <p class="mb-0 small text-muted">Setelah diverifikasi, Anda akan mendapatkan informasi nominal dan rekening untuk pembayaran.</p>
                            </div>
                        </div>
                        <div class="step-item d-flex gap-3 mb-3">
                            <div class="step-number">3</div>
                            <div>
                                <p class="mb-0 fw-semibold">Upload Bukti Pembayaran</p>
                                <p class="mb-0 small text-muted">Setelah melakukan pembayaran, upload bukti transfer melalui halaman Cek Status Pendaftaran.</p>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>

            <!-- Important Note -->
            <div class="alert alert-info border-0 shadow-sm mb-4" role="alert">
                <div class="d-flex gap-2">
                    <i class="fas fa-info-circle mt-1 flex-shrink-0"></i>
                    <div>
                        <strong>Catatan Penting:</strong> Simpan nomor registrasi <code>#{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}</code> Anda.
                        Nomor ini beserta email diperlukan untuk mengecek status pendaftaran Anda.
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                <a href="{{ route('registration.verify', ['locale' => $locale]) }}" class="btn btn-primary btn-lg px-4 fw-bold" style="background-color: #5bbdd6; border-color: #5bbdd6;">
                    <i class="fas fa-search me-2"></i>{{ __('registration.check_status') }}
                </a>
                <a href="{{ route('home', ['locale' => $locale]) }}" class="btn btn-outline-secondary btn-lg px-4">
                    <i class="fas fa-home me-2"></i>{{ __('registration.back_to_home') }}
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .success-icon-wrapper {
        width: 100px;
        height: 100px;
    }
    .success-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #28a745, #20c997);
        display: flex;
        align-items: center;
        justify-content: center;
        animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.35);
    }
    .success-check {
        color: white;
        font-size: 2.5rem;
        animation: checkSlide 0.4s ease 0.3s both;
    }
    @keyframes popIn {
        from { transform: scale(0); opacity: 0; }
        to   { transform: scale(1); opacity: 1; }
    }
    @keyframes checkSlide {
        from { transform: scale(0) rotate(-45deg); opacity: 0; }
        to   { transform: scale(1) rotate(0); opacity: 1; }
    }
    .status-icon-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0;
    }
    .status-dot {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .status-dot.pending {
        background: #ffc107;
        box-shadow: 0 0 0 4px rgba(255, 193, 7, 0.25);
    }
    .status-dot.inactive {
        background: #dee2e6;
    }
    .status-line {
        flex: 1;
        height: 3px;
        background: #dee2e6;
        max-width: 100px;
    }
    .detail-item {
        background: #f8fafc;
        border-radius: 8px;
        padding: 12px 14px;
        border-left: 3px solid #e2e8f0;
    }
    .step-number {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0066cc, #3399ff);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        flex-shrink: 0;
    }
    .step-item:not(:last-child) {
        padding-bottom: 12px;
        border-bottom: 1px dashed #e2e8f0;
    }
    .card {
        border-radius: 12px;
        overflow: hidden;
    }
    .status-message-card {
        border: 2px solid #fff3cd !important;
    }
</style>
@endsection
