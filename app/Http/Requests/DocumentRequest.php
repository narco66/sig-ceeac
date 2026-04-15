<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyPermission(['create-documents', 'edit-documents']);
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('POST');

        return [
            'title'           => 'required|string|max:300',
            'reference'       => 'nullable|string|max:80',
            'description'     => 'nullable|string|max:5000',
            'type'            => 'required|in:report,map,protocol,standard,guide,technical_note,dataset_doc,legal,presentation,other',
            'access_type'     => 'required|in:open,restricted,confidential',
            'organisation_id' => 'nullable|exists:organisations,id',
            'project_id'      => 'nullable|exists:projects,id',
            'domain_id'       => 'nullable|exists:thematic_domains,id',
            'author'          => 'nullable|string|max:200',
            'language'        => 'nullable|string|max:10',
            'document_date'   => 'nullable|date',
            // Obligatoire à la création, optionnel à la mise à jour
            // .7z retiré (format non standard, risque de contenu malveillant non contrôlable)
            'file'            => $isCreate
                                    ? 'required|file|max:51200|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,png,jpg,jpeg'
                                    : 'nullable|file|max:51200|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,png,jpg,jpeg',
            'countries'       => 'nullable|array',
            'countries.*'     => 'exists:countries,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'title'       => 'titre',
            'type'        => 'type de document',
            'access_type' => 'type d\'accès',
            'file'        => 'fichier',
        ];
    }
}
