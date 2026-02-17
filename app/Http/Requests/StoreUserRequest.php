<?php

namespace App\Http\Requests;

use App\Rules\NotReservedUsername;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'alpha_dash', 'min:3', 'max:30', new NotReservedUsername],
            'email' => ['required', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['member', 'admin'])],
            'admin_code' => [Rule::requiredIf(fn (): bool => $this->input('role') === 'admin'), 'nullable', 'string', 'min:6'],
            'newsletter' => ['nullable', 'boolean'],
            'phone' => [Rule::requiredIf(fn (): bool => $this->boolean('newsletter')), 'nullable', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'skills' => ['required', 'array', 'min:1'],
            'skills.*' => ['string', 'distinct', Rule::in(['php', 'laravel', 'vue', 'testing', 'redis', 'mysql'])],
            'addresses' => ['nullable', 'array', 'max:3'],
            'addresses.*.city' => ['required_with:addresses', 'string', 'max:80'],
            'addresses.*.country' => ['required_with:addresses', 'string', 'size:2'],
            'metadata' => ['nullable', 'array'],
            'metadata.github' => ['nullable', 'url:http,https'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already registered.',
            'phone.required' => 'Phone is required when newsletter is enabled.',
            'skills.required' => 'Pick at least one skill.',
            'addresses.*.country.size' => 'Country code must be a 2-letter ISO code.',
        ];
    }

    /**
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $skills = $this->input('skills', []);

                if (in_array('laravel', $skills, true) && ! in_array('php', $skills, true)) {
                    $validator->errors()->add('skills', 'Selecting laravel also requires php.');
                }

                if ($this->input('role') === 'admin' && ! str_ends_with((string) $this->input('email', ''), '@company.test')) {
                    $validator->errors()->add('email', 'Admin users must use a @company.test email.');
                }
            },
        ];
    }
}
