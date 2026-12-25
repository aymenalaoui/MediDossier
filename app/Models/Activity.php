<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['user_id', 'description'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Journal des actions (sans donnée médicale dans la description). */
    public static function log(string $description): void
    {
        self::create(['user_id' => auth()->id(), 'description' => $description]);
    }
}
