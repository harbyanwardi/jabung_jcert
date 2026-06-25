<?php

namespace App\Http\Controllers;

use App\Models\IndividualRegistration;
use App\Models\RegistrationBatch;
use App\Models\ExamLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class IndividualRegistrationController extends Controller
{
    /**
     * Show registration form
     */
    public function create($locale)
    {
        $batches = RegistrationBatch::where('is_active', true)
            ->where('registration_start_date', '<=', now()->toDateString())
            ->where('registration_end_date', '>=', now()->toDateString())
            ->orderBy('sort_order')
            ->get();

        $locations = ExamLocation::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.registration.create', compact('batches', 'locations', 'locale'));
    }

    /**
     * Store registration data (no password required)
     */
    public function store(Request $request, $locale)
    {
        // Validate form data (no password)
        $validated = $this->validateRegistration($request);

        // Check if identity already registered
        if (IndividualRegistration::where('identity_number', $validated['identity_number'])->exists()) {
            return back()->with('error', __('registration.identity_already_registered'))->withInput();
        }

        // Check if email already registered
        if (IndividualRegistration::where('email', $validated['email'])->exists()) {
            return back()->with('error', __('registration.email_already_registered'))->withInput();
        }

        try {
            // Create registration (no password)
            $registration = IndividualRegistration::create([
                'identity_number'      => $validated['identity_number'],
                'identity_type'        => $validated['identity_type'],
                'full_name'            => $validated['full_name'],
                'email'                => $validated['email'],
                'phone_number'         => $validated['phone_number'],
                'date_of_birth'        => $validated['date_of_birth'] ?? null,
                'gender'               => $validated['gender'] ?? null,
                'province'             => $validated['province'] ?? null,
                'city'                 => $validated['city'] ?? null,
                'address'              => $validated['address'] ?? null,
                'status'               => 'pending',
                'payment_status'       => 'pending',
                'payment_verification_status' => 'not_uploaded',
            ]);

            return redirect()->route('registration.success', ['locale' => $locale, 'id' => $registration->id])
                ->with('success', __('registration.registration_success'));
        } catch (\Exception $e) {
            return back()->with('error', __('registration.registration_failed'))->withInput();
        }
    }

    /**
     * Show success page
     */
    public function success($locale, $id)
    {
        $registration = IndividualRegistration::findOrFail($id);

        return view('frontend.registration.success', compact('registration', 'locale'));
    }

    /**
     * Show registration verification page
     */
    public function verify($locale)
    {
        return view('frontend.registration.verify', compact('locale'));
    }

    /**
     * Check registration status
     */
    public function checkStatus(Request $request, $locale)
    {
        $request->validate([
            'identity_number' => 'required|string',
            'email'           => 'required|email',
        ]);

        $registration = IndividualRegistration::where('identity_number', $request->identity_number)
            ->where('email', $request->email)
            ->first();

        if (!$registration) {
            return back()->with('error', __('registration.registration_not_found'));
        }

        return view('frontend.registration.status', compact('registration', 'locale'));
    }

    /**
     * Upload payment proof
     */
    public function uploadPaymentProof(Request $request, $locale)
    {
        $request->validate([
            'identity_number'   => 'required|string',
            'email'             => 'required|email',
            'participant_name'  => 'required|string|max:255',
            'payment_proof'     => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'payment_proof.required' => 'Bukti pembayaran wajib diunggah.',
            'payment_proof.mimes'    => 'Format file harus JPG, PNG, atau PDF.',
            'payment_proof.max'      => 'Ukuran file maksimal 2MB.',
            'participant_name.required' => 'Nama peserta wajib diisi.',
        ]);

        $registration = IndividualRegistration::where('identity_number', $request->identity_number)
            ->where('email', $request->email)
            ->first();

        if (!$registration) {
            return back()->with('payment_error', __('registration.registration_not_found'));
        }

        // Check if registration is confirmed (status must be confirmed to allow payment)
        if ($registration->status !== 'confirmed') {
            return back()->with('payment_error', __('registration.payment_not_allowed_yet'));
        }

        // Check if already paid
        if ($registration->payment_status === 'completed') {
            return back()->with('payment_error', __('registration.payment_already_completed'));
        }

        try {
            // Store file in storage/app/public/payment_proofs
            $file = $request->file('payment_proof');
            $filename = 'proof_' . $registration->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('payment_proofs', $filename, 'public');

            // Update registration with proof
            $registration->update([
                'payment_proof'                => $path,
                'payment_proof_name'           => $request->participant_name,
                'payment_verification_status'  => 'uploaded',
                'payment_proof_uploaded_at'    => now(),
            ]);

            return back()->with('payment_success', __('registration.payment_proof_uploaded'));
        } catch (\Exception $e) {
            return back()->with('payment_error', __('registration.payment_proof_failed'));
        }
    }

    /**
     * Validate registration form (no password)
     */
    private function validateRegistration(Request $request)
    {
        return $request->validate([
            'identity_number'        => 'required|string|max:20|regex:/^[0-9]+$/',
            'identity_type'          => 'required|in:ktp,passport,sim',
            'full_name'              => 'required|string|max:255',
            'email'                  => 'required|email|max:255',
            'phone_number'           => 'nullable|string|max:20|regex:/^\+?[0-9\-\(\)\s]+$/',
            'date_of_birth'          => 'nullable|date|before:today',
            'gender'                 => 'nullable|in:male,female,other',
            'province'               => 'nullable|string|max:255',
            'city'                   => 'nullable|string|max:255',
            'address'                => 'nullable|string|max:500',
            'agree_terms'            => 'required|accepted',
        ], $this->validationMessages());
    }

    /**
     * Custom validation messages
     */
    private function validationMessages()
    {
        return [
            'identity_number.required'       => __('registration.validation.identity_number_required'),
            'identity_number.regex'          => __('registration.validation.identity_number_invalid'),
            'email.required'                 => __('registration.validation.email_required'),
            'email.email'                    => __('registration.validation.email_invalid'),
            'registration_batch_id.required' => __('registration.validation.batch_required'),
            'exam_location_id.required'      => __('registration.validation.location_required'),
            'agree_terms.required'           => __('registration.validation.terms_required'),
        ];
    }
}
