<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $data = $request->validate(['q' => 'nullable|string|max:100', 'type' => 'nullable|in:patients,records,doctors,consultations']);
        $q = trim($data['q'] ?? '');
        $type = $data['type'] ?? null;
        $user = $request->user();
        $resultats = [];

        $sources = [
            'patients' => ['patients.view', fn () => Patient::visibleTo($user)->search($q)->orderBy('nom')],
            'records' => ['records.view', fn () => MedicalRecord::visibleTo($user)->with('patient')->search($q)->latest('id')],
            'doctors' => ['doctors.view', fn () => Doctor::search($q)->orderBy('nom')],
            'consultations' => ['consultations.view', function () use ($user, $q) {
                $query = Consultation::visibleTo($user)->with('patient', 'doctor')->latest('date_heure');
                // Sans droit médical, on ne cherche pas dans le motif.
                return $user->can('records.view') || $user->can('consultations.schedule')
                    ? $query->search($q)
                    : $query->where(fn ($w) => $w->whereHas('patient', fn ($p) => $p->search($q))->orWhereHas('doctor', fn ($d) => $d->search($q)));
            }],
        ];

        foreach ($sources as $nom => [$permission, $requete]) {
            if ($q !== '' && $user->can($permission) && (! $type || $type === $nom)) {
                $resultats[$nom] = $requete()->paginate(5, ['*'], "page_$nom")->withQueryString();
            }
        }

        return view('search', compact('q', 'type', 'resultats'));
    }
}
