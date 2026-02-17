<?php

namespace App\Http\Requests;

use App\Rules\NotReservedUsername;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateUserRequest extends FormRequest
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
        $userId = $this->route('userId');

        return [
            'name' => ['sometimes', 'string', 'max:120'],
            'username' => ['sometimes', 'alpha_dash', 'min:3', 'max:30', new NotReservedUsername],
            'email' => ['sometimes', 'email:rfc,dns', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['sometimes', Rule::in(['member', 'admin'])],
            'admin_code' => [Rule::requiredIf(fn (): bool => $this->input('role') === 'admin'), 'nullable', 'string', 'min:6'],
            'newsletter' => ['nullable', 'boolean'],
            'phone' => [Rule::requiredIf(fn (): bool => $this->boolean('newsletter')), 'nullable', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'skills' => ['sometimes', 'array', 'min:1'],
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
            'email.unique' => 'Another user already uses this email.',
            'phone.required' => 'Phone is required when newsletter is enabled.',
            'skills.min' => 'At least one skill is required when skills are present.',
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

                if ($skills !== [] && in_array('laravel', $skills, true) && ! in_array('php', $skills, true)) {
                    $validator->errors()->add('skills', 'Selecting laravel also requires php.');
                }
            },
        ];
    }
}
