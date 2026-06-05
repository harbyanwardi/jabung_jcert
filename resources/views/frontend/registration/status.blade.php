@extends('layouts.app')

@section('title', __('registration.registration_status') . ' - J-Cert Indonesia')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Back Button -->
            <a href="{{ route('registration.verify', ['locale' => $locale]) }}" class="btn btn-outline-secondary mb-3">
                <i class="fas fa-arrow-left me-2"></i>{{ __('registration.back') }}
            </a>

            <!-- Status Card -->
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header text-white" style="background-color: #5bbdd6;">
                    <h5 class="mb-0">
                        <i class="fas fa-id-card me-2"></i>{{ __('registration.registration_status') }}
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Registration Number & Date -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">{{ __('registration.registration_number') }}</p>
                            <h6 class="fw-bold" style="color: #5bbdd6;">
                                #{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">{{ __('registration.registration_date') }}</p>
                            <h6 class="fw-bold">{{ $registration->created_at->format('d F Y') }}</h6>
                        </div>
                    </div>

                    <hr>

                    <!-- Personal Information -->
                    <h6 class="fw-bold mb-3 mt-4">
                        <i class="fas fa-user me-2" style="color: #5bbdd6;"></i>{{ __('registration.personal_info') }}
                    </h6>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-2">
                            <p class="mb-1 text-muted small">{{ __('registration.full_name') }}</p>
                            <p class="fw-5">{{ $registration->full_name }}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p class="mb-1 text-muted small">{{ __('registration.identity_number') }}</p>
                            <p class="fw-5">{{ $registration->identity_number }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-2">
                            <p class="mb-1 text-muted small">{{ __('registration.email') }}</p>
                            <p class="fw-5"><a href="mailto:{{ $registration->email }}">{{ $registration->email }}</a></p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p class="mb-1 text-muted small">{{ __('registration.phone_number') }}</p>
                            <p class="fw-5">{{ $registration->phone_number ?? '-' }}</p>
                        </div>
                    </div>

                    @if($registration->date_of_birth)
                        <div class="row mb-3">
                            <div class="col-md-6 mb-2">
                                <p class="mb-1 text-muted small">{{ __('registration.date_of_birth') }}</p>
                                <p class="fw-5">{{ $registration->date_of_birth->format('d F Y') }}</p>
                            </div>
                            <div class="col-md-6 mb-2">
                                <p class="mb-1 text-muted small">{{ __('registration.gender') }}</p>
                                <p class="fw-5">{{ __('registration.' . $registration->gender) }}</p>
                            </div>
                        </div>
                    @endif

                    <hr>

                    <!-- Exam Information -->
                    <h6 class="fw-bold mb-3 mt-4">
                        <i class="fas fa-calendar me-2" style="color: #5bbdd6;"></i>{{ __('registration.exam_info') }}
                    </h6>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-2">
                            <p class="mb-1 text-muted small">{{ __('registration.exam_period') }}</p>
                            <p class="fw-5">{{ $registration->batch->batch_name ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p class="mb-1 text-muted small">{{ __('registration.exam_date') }}</p>
                            <p class="fw-5">
                                @if($registration->batch)
                                    {{ $registration->batch->exam_date->format('d F Y') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-2">
                            <p class="mb-1 text-muted small">{{ __('registration.test_location') }}</p>
                            <p class="fw-5">{{ $registration->location->location_name ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p class="mb-1 text-muted small">{{ __('registration.city') }}</p>
                            <p class="fw-5">
                                @if($registration->location)
                                    {{ $registration->location->city }}, {{ $registration->location->province }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>

                    <hr>

                    <!-- Status Information -->
                    <h6 class="fw-bold mb-3 mt-4">
                        <i class="fas fa-check-circle me-2" style="color: #5bbdd6;"></i>{{ __('registration.status_info') }}
                    </h6>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <p class="mb-1 text-muted small">{{ __('registration.registration_status') }}</p>
                            <p class="fw-5">
                                @if($registration->status === 'pending')
                                    <span class="badge bg-warning text-dark">{{ __('registration.status_pending') }}</span>
                                @elseif($registration->status === 'confirmed')
                                    <span class="badge bg-info">{{ __('registration.status_confirmed') }}</span>
                                @elseif($registration->status === 'completed')
                                    <span class="badge bg-success">{{ __('registration.status_completed') }}</span>
                                @else
                                    <span class="badge bg-danger">{{ __('registration.status_cancelled') }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="mb-1 text-muted small">{{ __('registration.payment_status') }}</p>
                            <p class="fw-5">
                                @if($registration->payment_status === 'pending')
                                    <span class="badge bg-warning text-dark">{{ __('registration.payment_pending') }}</span>
                                @elseif($registration->payment_status === 'completed')
                                    <span class="badge bg-success">{{ __('registration.payment_completed') }}</span>
                                @else
                                    <span class="badge bg-danger">{{ __('registration.payment_failed') }}</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($registration->ticket_generated_at)
                        <div class="alert alert-success mt-3" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ __('registration.ticket_ready') }}
                            <br><small>{{ __('registration.ticket_generated') }}: {{ $registration->ticket_generated_at->format('d F Y H:i') }}</small>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-grid gap-2">
                @if($registration->payment_status !== 'completed')
                    <button class="btn btn-primary btn-lg" style="background-color: #5bbdd6; border-color: #5bbdd6;">
                        <i class="fas fa-credit-card me-2"></i>{{ __('registration.make_payment') }}
                    </button>
                @endif
                
                @if($registration->ticket_generated_at)
                    <button class="btn btn-success btn-lg">
                        <i class="fas fa-download me-2"></i>{{ __('registration.download_ticket') }}
                    </button>
                @endif

                <a href="{{ route('home', ['locale' => $locale]) }}" class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-home me-2"></i>{{ __('registration.back_to_home') }}
                </a>
            </div>

            <!-- Information Card -->
            <div class="card bg-light border-0 mt-4">
                <div class="card-body">
                    <h6 class="card-title fw-bold mb-2">
                        <i class="fas fa-info-circle me-2" style="color: #0066cc;"></i>{{ __('registration.what_next') }}
                    </h6>
                    <ol class="mb-0 small">
                        <li>{{ __('registration.next_step_1') }}</li>
                        <li>{{ __('registration.next_step_2') }}</li>
                        <li>{{ __('registration.next_step_3') }}</li>
                        <li>{{ __('registration.next_step_4') }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    
    .badge {
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
    }
</style>
@endsection
