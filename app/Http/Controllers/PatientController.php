<?php

namespace App\Http\Controllers;

use App\Http\Requests\PatientRequest;
use App\Models\Activity;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $patients = Patient::visibleTo($request->user())
            ->search($request->q)
            ->when($request->sexe, fn ($q, $v) => $q->where('sexe', $v))
            ->when($request->groupe, fn ($q, $v) => $q->where('groupe_sanguin', $v))
            ->orderBy('nom')->paginate(8)->withQueryString();

        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.form', ['patient' => new Patient(['date_inscription' => today()])]);
    }

    public function store(PatientRequest $request)
    {
        $patient = Patient::create($request->validated());
        Activity::log("Inscription du patient {$patient->numero}");

        return redirect()->route('patients.show', $patient)->with('success', 'Patient inscrit avec succès.');
    }

    public function show(Request $request, Patient $patient)
    {
        $this->autoriser($request, $patient);
        $consultations = $patient->consultations()->with('doctor')->latest('date_heure')->get();

        return view('patients.show', compact('patient', 'consultations'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.form', compact('patient'));
    }

    public function update(PatientRequest $request, Patient $patient)
    {
        $patient->update($request->validated());
        Activity::log("Modification du patient {$patient->numero}");

        return redirect()->route('patients.show', $patient)->with('success', 'Informations mises à jour.');
    }

    public function destroy(Patient $patient)
    {
        // Les données médicales doivent être conservées.
        if ($patient->medicalRecord()->exists() || $patient->consultations()->exists()) {
            return back()->with('error', 'Suppression impossible : ce patient possède un dossier ou des consultations.');
        }

        $numero = $patient->numero;
        $patient->delete();
        Activity::log("Suppression du patient $numero");

        return redirect()->route('patients.index')->with('success', 'Patient supprimé.');
    }

    private function autoriser(Request $request, Patient $patient): void
    {
        abort_unless(Patient::visibleTo($request->user())->whereKey($patient->id)->exists(), 403);
    }
}
