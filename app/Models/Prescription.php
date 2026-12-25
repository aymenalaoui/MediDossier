<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = ['consultation_id', 'date_prescription', 'instructions'];

    protected $casts = ['date_prescription' => 'date'];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function items()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query->whereHas('consultation', fn ($q) => $q->visibleTo($user));
    }

    public function getNumeroAttribute(): string
    {
        return sprintf('ORD-%04d', $this->id);
    }
}
