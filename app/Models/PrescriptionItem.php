<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrescriptionItem extends Model
{
    protected $fillable = ['prescription_id', 'medicament', 'posologie', 'duree'];

    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }
}
