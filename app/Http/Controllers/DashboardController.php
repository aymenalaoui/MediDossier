<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Support\Mois;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        return view('dashboard', [
            'stats' => [
                ['Patients', Patient::count(), 'people', 'blue'],
                ['Médecins', Doctor::count(), 'person-badge', 'teal'],
                ['Consultations', Consultation::count(), 'clipboard2-pulse', 'navy'],
                ['Dossiers médicaux', MedicalRecord::count(), 'folder2-open', 'blue'],
                ['Consultations du jour', Consultation::whereDate('date_heure', today())->count(), 'calendar-check', 'teal'],
            ],
            'graphique' => Mois::compter(Consultation::where('statut', '!=', 'annulee'), 'date_heure', now()->subMonths(11), now()),
            'patients' => $user->can('patients.view') ? Patient::visibleTo($user)->latest('id')->take(5)->get() : collect(),
            'consultations' => $user->can('consultations.view')
                ? Consultation::visibleTo($user)->with('patient', 'doctor')->where('date_heure', '<=', now()->endOfDay())->latest('date_heure')->take(5)->get()
                : collect(),
            'activites' => Activity::with('user')->when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))->latest('id')->take(6)->get(),
        ]);
    }
}
