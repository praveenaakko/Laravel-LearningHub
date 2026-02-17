<?php

namespace App\Http\Controllers\Topics\Validation;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Rules\NotReservedUsername;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('topics.validation.index', [
            'title' => 'Validation Topic Overview',
        ]);
    }

    public function create(): View
    {
        return view('topics.validation.form', [
            'title' => 'Validation Demo',
            'mode' => 'create',
            'userId' => null,
            'availableSkills' => ['php', 'laravel', 'vue', 'testing', 'redis', 'mysql'],
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        return redirect()->route('topics.validation.users.create')
            ->with('status', 'FormRequest validation passed for create flow.')
            ->with('validated_payload', $validated);
    }

    public function edit(int $userId): View
    {
        return view('topics.validation.form', [
            'title' => 'Validation Demo - Update',
            'mode' => 'edit',
            'userId' => $userId,
            'availableSkills' => ['php', 'laravel', 'vue', 'testing', 'redis', 'mysql'],
            'demoUser' => [
                'name' => 'Existing User',
                'username' => 'existing_user',
                'email' => 'existing+' . $userId . '@company.test',
                'role' => 'member',
                'newsletter' => false,
                'phone' => '',
                'skills' => ['php', 'laravel'],
            ],
        ]);
    }

    public function update(UpdateUserRequest $request, int $userId): RedirectResponse
    {
        $validated = $request->validated();

        return redirect()->route('topics.validation.users.edit', ['userId' => $userId])
            ->with('status', 'FormRequest validation passed for update flow (unique email ignores current user).')
            ->with('validated_payload', $validated);
    }

    public function basic(Request $request): RedirectResponse
    {
        $request->validate([
            'basic_title' => ['required', 'string', 'min:3', 'max:80'],
            'basic_age' => ['required', 'integer', 'min:18'],
        ], [
            'basic_age.min' => 'Age must be at least 18 for this demo.',
        ]);

        return back()->with('status', 'Basic inline validation passed.');
    }

    public function apiStore(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'alpha_dash', 'min:3', 'max:30', new NotReservedUsername],
            'email' => ['required', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['member', 'admin'])],
            'skills' => ['required', 'array', 'min:1'],
            'skills.*' => ['string', 'distinct', Rule::in(['php', 'laravel', 'vue', 'testing', 'redis', 'mysql'])],
        ], [
            'skills.required' => 'API: at least one skill is required.',
        ]);

        $validator->after(function ($validator) use ($request): void {
            $skills = $request->input('skills', []);

            if (in_array('laravel', $skills, true) && ! in_array('php', $skills, true)) {
                $validator->errors()->add('skills', 'API: selecting laravel also requires php.');
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        return response()->json([
            'message' => 'Validation passed.',
            'data' => $validator->validated(),
        ], 201);
    }
}
