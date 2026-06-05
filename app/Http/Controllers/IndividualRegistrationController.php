<?php

namespace App\Http\Controllers;

use App\Models\IndividualRegistration;
use App\Models\RegistrationBatch;
use App\Models\ExamLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
     * Store registration data
     */
    public function store(Request $request, $locale)
    {
        // Validate form data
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
            // Create registration
            $registration = IndividualRegistration::create([
                'identity_number' => $validated['identity_number'],
                'identity_type' => $validated['identity_type'],
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone_number' => $validated['phone_number'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'province' => $validated['province'] ?? null,
                'city' => $validated['city'] ?? null,
                'address' => $validated['address'] ?? null,
                'registration_batch_id' => $validated['registration_batch_id'],
                'exam_location_id' => $validated['exam_location_id'],
                'status' => 'pending',
                'payment_status' => 'pending',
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
            'email' => 'required|email',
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
     * Validate registration form
     */
    private function validateRegistration(Request $request)
    {
        return $request->validate([
            'identity_number' => 'required|string|max:20|regex:/^[0-9]+$/',
            'identity_type' => 'required|in:ktp,passport,sim',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8|max:255|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[a-zA-Z\d@$!%*?&]+$/',
            'password_confirmation' => 'required|same:password',
            'phone_number' => 'nullable|string|max:20|regex:/^\+?[0-9\-\(\)\s]+$/',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'province' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'registration_batch_id' => 'required|exists:registration_batches,id',
            'exam_location_id' => 'required|exists:exam_locations,id',
            'agree_terms' => 'required|accepted',
        ], $this->validationMessages());
    }

    /**
     * Custom validation messages
     */
    private function validationMessages()
    {
        return [
            'identity_number.required' => __('registration.validation.identity_number_required'),
            'identity_number.regex' => __('registration.validation.identity_number_invalid'),
            'email.required' => __('registration.validation.email_required'),
            'email.email' => __('registration.validation.email_invalid'),
            'email.unique' => __('registration.validation.email_exists'),
            'password.required' => __('registration.validation.password_required'),
            'password.min' => __('registration.validation.password_min'),
            'password.regex' => __('registration.validation.password_format'),
            'password_confirmation.required' => __('registration.validation.password_confirmation_required'),
            'password_confirmation.same' => __('registration.validation.password_mismatch'),
            'registration_batch_id.required' => __('registration.validation.batch_required'),
            'exam_location_id.required' => __('registration.validation.location_required'),
            'agree_terms.required' => __('registration.validation.terms_required'),
        ];
    }
}
