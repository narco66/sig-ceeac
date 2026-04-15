<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyPermission(['create-projects', 'edit-projects']);
    }

    public function rules(): array
    {
        $projectId = $this->route('project')?->id ?? 'NULL';

        return [
            'title'           => 'required|string|max:250',
            'code'            => "required|string|max:40|unique:projects,code,{$projectId}",
            'description'     => 'nullable|string|max:5000',
            'objectives'      => 'nullable|string|max:3000',
            'status'          => 'required|in:draft,active,on_hold,completed,cancelled,archived',
            'priority'        => 'required|in:low,medium,high,critical',
            'organisation_id' => 'nullable|exists:organisations,id',
            'domain_id'       => 'nullable|exists:thematic_domains,id',
            'start_date'      => 'nullable|date',
            'end_date'        => 'nullable|date|after_or_equal:start_date',
            'budget'          => 'nullable|numeric|min:0',
            'currency_code'   => 'nullable|string|max:3',
            'progress_percent'=> 'nullable|integer|min:0|max:100',
            'is_public'       => 'boolean',
            'countries'       => 'nullable|array',
            'countries.*'     => 'exists:countries,id',
            'layers'          => 'nullable|array',
            'layers.*'        => 'exists:sig_layers,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'title'    => 'titre',
            'code'     => 'code',
            'status'   => 'statut',
            'priority' => 'priorité',
            'end_date' => 'date de fin',
        ];
    }
}
