<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation for the landing page contact/booking form.
 *
 * If validation fails, Laravel automatically redirects back to the form
 * with the errors and the old input — see the @error() blocks in
 * resources/views/components/landing/contact.blade.php.
 */
class StoreInquiryRequest extends FormRequest
{
    /**
     * This is a public form, so anyone is allowed to submit it.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:100'],

            // Allows an optional leading "+", then digits with optional
            // spaces / dashes / brackets, 7–20 characters in total.
            // Accepts e.g. "+60109777289", "010-977 7289", "082 123456".
            'phone'   => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-()]{5,18}$/'],

            // Must be one of the real options — see serviceOptions() below.
            'service' => ['required', 'string', Rule::in(self::serviceOptions())],

            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * Friendlier wording for the trickier rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number, e.g. +60 10-977 7289.',
            'service.in'  => 'Please choose a service from the list.',
        ];
    }

    /**
     * Every valid value for the "Service Interested In" dropdown.
     *
     * Derived from config/site.php so the dropdown (in the Blade view)
     * and this validation can never drift out of sync — edit services
     * in ONE place and both update.
     *
     * @return array<int, string>
     */
    public static function serviceOptions(): array
    {
        return collect(config('site.services.active'))
            ->merge(config('site.services.coming_soon'))
            ->pluck('name')
            ->push(config('site.other_service_option'))
            ->all();
    }
}
