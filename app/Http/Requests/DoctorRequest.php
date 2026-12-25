<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DoctorRequest extends FormRequest
{
    public function rules(): array
    {
        $doctor = $this->route('doctor');

        return [
            'nom' => 'required|string|max:80',
            'prenom' => 'required|string|max:80',
            'specialite' => 'required|string|max:100',
            'telephone' => ['required', 'string', 'max:20', 'regex:/^[0-9 +().-]{6,20}$/'],
            'email' => ['required', 'email', 'max:150', Rule::unique('doctors')->ignore($doctor)],
            'identifiant_pro' => ['required', 'string', 'max:30', Rule::unique('doctors')->ignore($doctor)],
            'disponibilite' => ['required', Rule::in(array_keys(\App\Models\Doctor::DISPONIBILITES))],
            'user_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'medecin'), Rule::unique('doctors')->ignore($doctor)],
        ];
    }
}
