@extends('layouts.app')

@section('title', __('registration.registration_success') . ' - J-Cert Indonesia')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Success Message -->
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border: 2px solid #28a745;">
                <h4 class="alert-heading">
                    <i class="fas fa-check-circle me-2" style="color: #28a745;"></i>{{ __('registration.registration_submitted') }}
                </h4>
                <p class="mb-0">
                    {{ __('registration.success_message_1') }}
                </p>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>

            <!-- Registration Details Card -->
            <div class="card mb-4">
                <div class="card-header bg-success" style="background-color: #28a745 !important;">
                    <h5 class="mb-0 text-white">
                        <i class="fas fa-info-circle me-2"></i>{{ __('registration.registration_details') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>{{ __('registration.registration_number') }}:</strong></p>
                            <p class="h5 text-primary" style="color: #5bbdd6 !important;">
                                <code>#{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}</code>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>{{ __('registration.registration_date') }}:</strong></p>
                            <p>{{ $registration->created_at->format('d F Y H:i') }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <p class="mb-1"><strong>{{ __('registration.full_name') }}:</strong></p>
                            <p class="text-muted">{{ $registration->full_name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="mb-1"><strong>{{ __('registration.email') }}:</strong></p>
                            <p class="text-muted">{{ $registration->email }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <p class="mb-1"><strong>{{ __('registration.identity_number') }}:</strong></p>
                            <p class="text-muted">{{ $registration->identity_number }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="mb-1"><strong>{{ __('registration.exam_period') }}:</strong></p>
                            <p class="text-muted">{{ $registration->batch->batch_name ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <p class="mb-1"><strong>{{ __('registration.test_location') }}:</strong></p>
                            <p class="text-muted">{{ $registration->location->location_name ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="mb-1"><strong>{{ __('registration.status') }}:</strong></p>
                            <p>
                                <span class="badge bg-warning text-dark">
                                    {{ __('registration.status_' . $registration->status) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Important Information -->
            <div class="alert alert-info" role="alert">
                <h5 class="alert-heading">
                    <i class="fas fa-lightbulb me-2"></i>{{ __('registration.next_steps') }}
                </h5>
                <ol class="mb-0">
                    <li>{{ __('registration.step_1_success') }}</li>
                    <li>{{ __('registration.step_2_success') }}</li>
                    <li>{{ __('registration.step_3_success') }}</li>
                    <li>{{ __('registration.step_4_success') }}</li>
                </ol>
            </div>

            <!-- Contact Information -->
            <div class="card border-warning mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-phone me-2" style="color: #ffc107;"></i>{{ __('registration.need_help') }}
                    </h5>
                    <p class="card-text text-muted mb-2">
                        {{ __('registration.contact_info') }}
                    </p>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2" style="color: #5bbdd6;"></i>
                            <strong>Email:</strong> 
                            <a href="mailto:info@j-cert.org">info@j-cert.org</a>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2" style="color: #5bbdd6;"></i>
                            <strong>{{ __('registration.phone') }}:</strong> 
                            <a href="tel:+62-123-456-789">+62-123-456-789</a>
                        </li>
                        <li>
                            <i class="fas fa-clock me-2" style="color: #5bbdd6;"></i>
                            <strong>{{ __('registration.working_hours') }}:</strong> 
                            Mon - Fri 09:00 - 17:00 WIB
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-grid gap-2 d-sm-flex justify-content-center mb-4">
                <a href="{{ route('registration.verify', ['locale' => $locale]) }}" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-search me-2"></i>{{ __('registration.check_status') }}
                </a>
                <a href="{{ route('home', ['locale' => $locale]) }}" class="btn btn-primary btn-lg" style="background-color: #5bbdd6; border-color: #5bbdd6;">
                    <i class="fas fa-home me-2"></i>{{ __('registration.back_to_home') }}
                </a>
            </div>

            <!-- Important Notes -->
            <div class="card bg-light border-0">
                <div class="card-body">
                    <h6 class="card-title fw-bold mb-2">
                        <i class="fas fa-exclamation-triangle me-2" style="color: #ff6b6b;"></i>{{ __('registration.important_notes') }}
                    </h6>
                    <ul class="mb-0 small text-muted">
                        <li>{{ __('registration.note_1') }}</li>
                        <li>{{ __('registration.note_2') }}</li>
                        <li>{{ __('registration.note_3') }}</li>
                        <li>{{ __('registration.note_4') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    
    .card-header {
        font-weight: 600;
        padding: 1rem 1.25rem;
    }
    
    .badge {
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
    }
</style>
@endsection
