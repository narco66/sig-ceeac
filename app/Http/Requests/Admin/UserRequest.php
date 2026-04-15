<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermissionTo('manage-users');
    }

    public function rules(): array
    {
        $userId    = $this->route('user')?->id ?? 'NULL';
        $isCreate  = $this->isMethod('POST');

        return [
            'name'                => 'required|string|max:255',
            'first_name'          => 'nullable|string|max:100',
            'last_name'           => 'nullable|string|max:100',
            'email'               => "required|email|max:191|unique:users,email,{$userId}",
            'password'            => $isCreate ? 'required|string|min:8|confirmed' : 'nullable|string|min:8|confirmed',
            'phone'               => 'nullable|string|max:30',
            'job_title'           => 'nullable|string|max:150',
            'organisation_id'     => 'nullable|exists:organisations,id',
            'country_id'          => 'nullable|exists:countries,id',
            'preferred_language'  => 'nullable|in:fr,en,pt,ar',
            'is_active'           => 'boolean',
            'role'                => 'required|exists:roles,name',
        ];
    }

    public function attributes(): array
    {
        return [
            'name'     => 'nom d\'affichage',
            'email'    => 'adresse email',
            'password' => 'mot de passe',
            'role'     => 'rôle',
        ];
    }
}
