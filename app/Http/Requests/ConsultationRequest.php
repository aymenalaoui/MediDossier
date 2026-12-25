<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use App\Models\Consultation;
use App\Models\Patient;
use Illuminate\Validation\Validator;

class ConsultationRequest extends FormRequest
{
    public function rules(): array
    {
        $clinique = $this->user()->can('consultations.clinical');
        $statuts = $clinique ? array_keys(Consultation::STATUTS) : ['programmee', 'annulee'];

        return [
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'date_heure' => 'required|date|after:2000-01-01|before:2100-01-01',
            'motif' => 'required|string|max:255',
            'statut' => ['required', Rule::in($statuts)],
            // Champs ignorés si l'utilisateur n'a pas le droit médical.
            'diagnostic' => $clinique ? 'nullable|required_if:statut,terminee|string|max:5000' : 'exclude',
            'observations' => $clinique ? 'nullable|string|max:5000' : 'exclude',
        ];
    }

    public function after(): array
    {
        return [function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }
            $user = $this->user();
            $actuelle = $this->route('consultation');

            if ($user->isMedecin()) {
                if ((int) $this->doctor_id !== $user->doctor?->id) {
                    $v->errors()->add('doctor_id', 'Vous ne pouvez planifier que vos propres consultations.');
                }
                if (! Patient::visibleTo($user)->whereKey($this->patient_id)->exists()) {
                    $v->errors()->add('patient_id', 'Ce patient n’est pas dans votre liste.');
                }
            }
            if ($actuelle && $actuelle->prescriptions()->exists() && (int) $this->patient_id !== $actuelle->patient_id) {
                $v->errors()->add('patient_id', 'Le patient ne peut plus changer : une prescription est liée à cette consultation.');
            }
            $date = \Carbon\Carbon::parse($this->date_heure);
            if (in_array($this->statut, ['en_cours', 'terminee'], true) && $date->isAfter(now()->endOfDay())) {
                $v->errors()->add('statut', 'Une consultation future ne peut pas être en cours ou terminée.');
            }
            $conflit = Consultation::where('doctor_id', $this->doctor_id)->where('date_heure', $date)
                ->where('statut', '!=', 'annulee')->when($actuelle, fn ($q) => $q->whereKeyNot($actuelle->id))->exists();
            if ($conflit && $this->statut !== 'annulee') {
                $v->errors()->add('date_heure', 'Ce médecin a déjà une consultation à cette heure.');
            }
        }];
    }
}
