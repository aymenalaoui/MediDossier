<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Prescription;
use App\Support\Mois;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'debut' => 'nullable|date|after_or_equal:2000-01-01',
            'fin' => 'nullable|date|after_or_equal:'.($request->filled('debut') ? 'debut' : '2000-01-01').'|before_or_equal:2100-12-31',
        ]);
        $debut = $request->filled('debut') ? Carbon::parse($request->debut)->startOfDay() : now()->subMonths(11)->startOfMonth();
        $fin = $request->filled('fin') ? Carbon::parse($request->fin)->endOfDay() : now()->endOfMonth();
        $periode = fn () => Consultation::whereBetween('date_heure', [$debut, $fin]);

        return view('reports.index', [
            'debut' => $debut,
            'fin' => $fin,
            'generales' => [
                'Nouveaux patients' => Patient::whereBetween('date_inscription', [$debut->toDateString(), $fin->toDateString()])->count(),
                'Consultations' => $periode()->count(),
                'Dossiers créés' => MedicalRecord::whereBetween('date_creation', [$debut->toDateString(), $fin->toDateString()])->count(),
                'Prescriptions' => Prescription::whereBetween('date_prescription', [$debut->toDateString(), $fin->toDateString()])->count(),
            ],
            'patientsParMois' => Mois::compter(Patient::query(), 'date_inscription', $debut, $fin),
            'consultationsParMois' => Mois::compter(Consultation::query(), 'date_heure', $debut, $fin),
            'statuts' => $periode()->selectRaw('statut, COUNT(*) as total')->groupBy('statut')->pluck('total', 'statut'),
            'medecins' => Doctor::withCount([
                'consultations as total' => fn ($q) => $q->whereBetween('date_heure', [$debut, $fin]),
                'consultations as terminees' => fn ($q) => $q->whereBetween('date_heure', [$debut, $fin])->where('statut', 'terminee'),
            ])->orderByDesc('total')->get(),
        ]);
    }
}
