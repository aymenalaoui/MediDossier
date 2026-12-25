<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MedicalRecordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // Un patient ne possède qu'un seul dossier.
            'patient_id' => $this->route('record') ? 'exclude' : 'required|exists:patients,id|unique:medical_records,patient_id',
            'date_creation' => 'required|date|before_or_equal:today',
            'antecedents' => 'nullable|string|max:5000',
            'allergies' => 'nullable|string|max:5000',
            'maladies_chroniques' => 'nullable|string|max:5000',
            'informations' => 'nullable|string|max:5000',
        ];
    }
}
