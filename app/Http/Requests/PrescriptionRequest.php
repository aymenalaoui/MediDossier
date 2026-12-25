<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PrescriptionRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        // On ignore les lignes de médicament entièrement vides.
        $items = collect((array) $this->input('items'))->filter(fn ($i) => is_array($i) && array_filter($i))->values()->all();
        $this->merge(['items' => $items]);
    }

    public function rules(): array
    {
        return [
            'consultation_id' => ['required', Rule::exists('consultations', 'id')->whereIn('statut', ['en_cours', 'terminee'])],
            'date_prescription' => 'required|date|before_or_equal:today',
            'instructions' => 'nullable|string|max:2000',
            'items' => 'required|array|min:1|max:15',
            'items.*.medicament' => 'required|string|max:150',
            'items.*.posologie' => 'required|string|max:150',
            'items.*.duree' => 'required|string|max:80',
        ];
    }
}
