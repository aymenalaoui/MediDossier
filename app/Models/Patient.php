<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    public const GROUPES = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

    protected $fillable = ['nom', 'prenom', 'date_naissance', 'sexe', 'telephone', 'email', 'adresse', 'groupe_sanguin', 'date_inscription'];

    protected $casts = ['date_naissance' => 'date', 'date_inscription' => 'date'];

    protected static function booted(): void
    {
        static::created(fn (Patient $p) => $p->forceFill(['numero' => sprintf('PAT-%04d', $p->id)])->saveQuietly());
    }

    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    /** Un médecin ne voit que les patients qui ont au moins une consultation avec lui. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isMedecin()
            ? $query->whereHas('consultations', fn ($q) => $q->where('doctor_id', $user->doctor?->id ?? 0))
            : $query;
    }

    public function scopeSearch(Builder $query, ?string $terme): Builder
    {
        return $terme ? $query->where(fn ($q) => $q->where('nom', 'like', "%$terme%")
            ->orWhere('prenom', 'like', "%$terme%")
            ->orWhere('numero', 'like', "%$terme%")
            ->orWhere('telephone', 'like', "%$terme%")
            ->orWhereRaw("CONCAT(prenom, ' ', nom) like ?", ["%$terme%"])) : $query;
    }

    public function getNomCompletAttribute(): string
    {
        return $this->prenom.' '.mb_strtoupper($this->nom);
    }
}
