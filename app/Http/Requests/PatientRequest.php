<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatientRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:80',
            'prenom' => 'required|string|max:80',
            'date_naissance' => 'required|date|before_or_equal:today|after:1900-01-01',
            'sexe' => 'required|in:M,F',
            'telephone' => ['required', 'string', 'max:20', 'regex:/^[0-9 +().-]{6,20}$/'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('patients')->ignore($this->route('patient'))],
            'adresse' => 'nullable|string|max:255',
            'groupe_sanguin' => ['nullable', Rule::in(\App\Models\Patient::GROUPES)],
            'date_inscription' => 'required|date|before_or_equal:today',
        ];
    }
}
