<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public const DEFAUTS = [
        'etablissement' => 'Clinique Al Amal (démonstration)',
        'adresse' => '12, avenue des Soins, Casablanca',
        'telephone' => '05 22 00 00 00',
        'email' => 'contact@clinique-demo.test',
    ];

    protected $primaryKey = 'cle';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['cle', 'valeur'];

    public static function toutes(): array
    {
        return array_merge(self::DEFAUTS, self::pluck('valeur', 'cle')->all());
    }
}
