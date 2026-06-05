@extends('layouts.app')

@section('title', __('registration.check_registration') . ' - J-Cert Indonesia')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <!-- Header -->
            <div class="card border-top border-5 border-primary mb-4" style="border-color: #5bbdd6 !important;">
                <div class="card-body text-center">
                    <h1 class="card-title fw-bold text-primary mb-2" style="color: #5bbdd6 !important;">
                        <i class="fas fa-search me-2"></i>{{ __('registration.check_registration') }}
                    </h1>
                    <p class="card-text text-muted mb-0">
                        {{ __('registration.verify_instructions') }}
                    </p>
                </div>
            </div>

            <!-- Error Messages -->
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-warning me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Verification Form -->
            <div class="card mb-4">
                <div class="card-body p-4">
                    <form action="{{ route('registration.check-status', ['locale' => $locale]) }}" method="POST">
                        @csrf

                        <!-- Identity Number -->
                        <div class="mb-4">
                            <label for="identity_number" class="form-label fw-bold">
                                <i class="fas fa-id-card me-2" style="color: #5bbdd6;"></i>{{ __('registration.identity_number') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-lg @error('identity_number') is-invalid @enderror" 
                                   id="identity_number" name="identity_number" 
                                   value="{{ old('identity_number') }}"
                                   placeholder="{{ __('registration.enter_identity_number') }}"
                                   required
                                   autofocus>
                            <small class="form-text text-muted d-block mt-2">
                                {{ __('registration.identity_help') }}
                            </small>
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold">
                                <i class="fas fa-envelope me-2" style="color: #5bbdd6;"></i>{{ __('registration.email') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                   id="email" name="email" 
                                   value="{{ old('email') }}"
                                   placeholder="{{ __('registration.enter_email') }}"
                                   required>
                            <small class="form-text text-muted d-block mt-2">
                                {{ __('registration.email_help') }}
                            </small>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-2" style="background-color: #5bbdd6; border-color: #5bbdd6;">
                            <i class="fas fa-check me-2"></i>{{ __('registration.verify') }}
                        </button>

                        <!-- Back to Registration -->
                        <a href="{{ route('registration.create', ['locale' => $locale]) }}" class="btn btn-outline-secondary btn-lg w-100">
                            <i class="fas fa-arrow-left me-2"></i>{{ __('registration.back_to_form') }}
                        </a>
                    </form>
                </div>
            </div>

            <!-- Information Card -->
            <div class="card bg-light border-0">
                <div class="card-body">
                    <h6 class="card-title fw-bold mb-2">
                        <i class="fas fa-info-circle me-2" style="color: #0066cc;"></i>{{ __('registration.what_you_need') }}
                    </h6>
                    <ul class="mb-0 small">
                        <li><strong>{{ __('registration.identity_number') }}:</strong> {{ __('registration.verify_identity_help') }}</li>
                        <li><strong>{{ __('registration.email') }}:</strong> {{ __('registration.verify_email_help') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control, .form-control-lg {
        border-color: #ddd;
        padding: 0.75rem 1rem;
    }
    
    .form-control:focus, .form-control-lg:focus {
        border-color: #5bbdd6;
        box-shadow: 0 0 0 0.2rem rgba(91, 189, 214, 0.25);
    }
    
    .form-label {
        margin-bottom: 0.75rem;
        color: #333;
    }
    
    .card {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
</style>
@endsection
