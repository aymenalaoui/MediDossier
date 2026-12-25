<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    public const DISPONIBILITES = ['disponible' => 'Disponible', 'occupe' => 'Occupé', 'absent' => 'Absent'];

    protected $fillable = ['user_id', 'nom', 'prenom', 'specialite', 'telephone', 'email', 'identifiant_pro', 'disponibilite'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function scopeSearch(Builder $query, ?string $terme): Builder
    {
        return $terme ? $query->where(fn ($q) => $q->where('nom', 'like', "%$terme%")
            ->orWhere('prenom', 'like', "%$terme%")
            ->orWhere('specialite', 'like', "%$terme%")
            ->orWhere('identifiant_pro', 'like', "%$terme%")) : $query;
    }

    public function getNomCompletAttribute(): string
    {
        return 'Dr '.$this->prenom.' '.mb_strtoupper($this->nom);
    }
}
