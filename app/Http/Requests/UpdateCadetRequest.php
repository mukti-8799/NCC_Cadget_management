<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCadetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $cadet = $this->route('cadet');
        $cadetId = is_object($cadet) ? $cadet->id : $cadet;
        $userId = is_object($cadet) ? $cadet->user?->id : null;

        return [
            'login_email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'password' => 'nullable|string|min:6|confirmed',
            'name' => 'required|string|min:2|max:150',
            'roll_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('cadets', 'roll_number')->ignore($cadetId),
            ],
            'enrollment_no' => [
                'nullable',
                'string',
                'max:40',
                Rule::unique('cadets', 'enrollment_no')->ignore($cadetId),
            ],
            'unit_id' => 'required|exists:units,id',
            'wing' => 'required|in:Army,Navy,Air Force',
            'category' => 'required|in:JD,SD,JW,SW',
            'rank' => 'required|string|max:50',
            'college' => 'required|string|max:200',
            'course' => 'nullable|string|max:100',
            'year' => 'required|integer|min:1|max:5',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:Male,Female,Other',
            'phone' => ['required', 'string', 'regex:/^[0-9]{10}$/'],
            'email' => 'nullable|email|max:150',
            'address' => 'required|string|max:500',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'ncc_certificate' => 'required|in:A,B,C,None',
            'camp_attended' => 'nullable|string|max:255',
            'status' => 'required|in:Active,Inactive,Passed Out',
            'joined_date' => 'required|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'login_email.required' => 'Login email ID is required for the cadet account.',
            'login_email.email' => 'Please enter a valid login email address.',
            'login_email.unique' => 'This login email ID is already in use by another account.',
            'password.min' => 'New password must be at least 6 characters long.',
            'password.confirmed' => 'New password confirmation does not match.',
            'name.required' => 'Cadet full name is required.',
            'roll_number.required' => 'Roll number / Cadet ID is required.',
            'roll_number.unique' => 'This Roll number is already registered for another cadet.',
            'enrollment_no.unique' => 'This Directorate Enrollment Number is already in use.',
            'unit_id.required' => 'Please select an NCC Unit.',
            'unit_id.exists' => 'The selected unit does not exist.',
            'wing.required' => 'Please select a wing (Army, Navy, or Air Force).',
            'phone.required' => 'Mobile number is required.',
            'phone.regex' => 'Please provide a valid 10-digit mobile number.',
            'email.email' => 'Please enter a valid email address.',
            'photo.image' => 'The uploaded file must be an image.',
            'photo.max' => 'Cadet photo size must not exceed 2MB.',
            'date_of_birth.before' => 'Date of birth must be a past date.',
            'address.required' => 'Permanent residential address is required.',
        ];
    }
}

