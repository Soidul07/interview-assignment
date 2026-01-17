<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvitationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isSuperAdmin() || auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,member',
            'company_id' => 'required_if:' . auth()->user()?->isSuperAdmin() . ',true|exists:companies,id',
        ];
    }
}
