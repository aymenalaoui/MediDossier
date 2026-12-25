<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $fillable = ['patient_id', 'date_creation', 'antecedents', 'allergies', 'maladies_chroniques', 'informations'];

    protected $casts = ['date_creation' => 'date'];

    protected static function booted(): void
    {
        static::created(fn (MedicalRecord $r) => $r->forceFill(['numero' => sprintf('DOS-%04d', $r->id)])->saveQuietly());
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query->whereHas('patient', fn ($q) => $q->visibleTo($user));
    }

    public function scopeSearch(Builder $query, ?string $terme): Builder
    {
        return $terme ? $query->where(fn ($q) => $q->where('numero', 'like', "%$terme%")
            ->orWhereHas('patient', fn ($p) => $p->search($terme))) : $query;
    }
}
