<?php

namespace App\Support;

use Carbon\CarbonInterface;

class Mois
{
    /** Nombre d'enregistrements par mois entre deux dates (les mois vides valent 0). */
    public static function compter($query, string $colonne, CarbonInterface $debut, CarbonInterface $fin): array
    {
        $debut = $debut->copy()->startOfMonth();
        $totaux = $query->whereBetween($colonne, [$debut, $fin->copy()->endOfDay()])
            ->selectRaw("DATE_FORMAT($colonne, '%Y-%m') as mois, COUNT(*) as total")
            ->groupBy('mois')->pluck('total', 'mois');

        $labels = $valeurs = [];
        for ($d = $debut->copy(); $d <= $fin; $d = $d->addMonth()) {
            $labels[] = ucfirst($d->translatedFormat('M Y'));
            $valeurs[] = (int) ($totaux[$d->format('Y-m')] ?? 0);
        }

        return compact('labels', 'valeurs');
    }
}
