<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    public const STATUTS = ['programmee' => 'Programmée', 'en_cours' => 'En cours', 'terminee' => 'Terminée', 'annulee' => 'Annulée'];

    protected $fillable = ['patient_id', 'doctor_id', 'date_heure', 'motif', 'diagnostic', 'observations', 'statut'];

    protected $casts = ['date_heure' => 'datetime'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isMedecin()
            ? $query->whereHas('patient', fn ($q) => $q->visibleTo($user))
            : $query;
    }

    /** Le motif est une information médicale : la recherche porte aussi sur le patient et le médecin. */
    public function scopeSearch(Builder $query, ?string $terme): Builder
    {
        return $terme ? $query->where(fn ($q) => $q->where('motif', 'like', "%$terme%")
            ->orWhereHas('patient', fn ($p) => $p->search($terme))
            ->orWhereHas('doctor', fn ($d) => $d->search($terme))) : $query;
    }

    public function isOwnedBy(User $user): bool
    {
        return $user->doctor?->id === $this->doctor_id;
    }
}
