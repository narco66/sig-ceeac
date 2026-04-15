<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrganisationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyPermission(['create-organisations', 'edit-organisations']);
    }

    public function rules(): array
    {
        $orgId = $this->route('organisation')?->id ?? 'NULL';

        return [
            'name'        => 'required|string|max:200',
            'acronym'     => "nullable|string|max:20|unique:organisations,acronym,{$orgId}",
            'type'        => 'required|in:commission,ministry,agency,research,ngo,international,private,other',
            'country_id'  => 'nullable|exists:countries,id',
            'parent_id'   => "nullable|exists:organisations,id|different:id",
            'description' => 'nullable|string|max:3000',
            'website'     => 'nullable|url|max:255',
            'email'       => 'nullable|email|max:150',
            'phone'       => 'nullable|string|max:50',
            'address'     => 'nullable|string|max:300',
            'city'        => 'nullable|string|max:100',
            'is_active'   => 'boolean',
        ];
    }

    public function attributes(): array
    {
        return [
            'name'       => 'nom',
            'type'       => 'type',
            'country_id' => 'pays',
            'parent_id'  => 'organisation parente',
        ];
    }
}
