<?php

namespace App\Http\Controllers;

use App\Http\Requests\MedicalRecordRequest;
use App\Models\Activity;
use App\Models\MedicalRecord;
use App\Models\Patient;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function index(Request $request)
    {
        $records = MedicalRecord::visibleTo($request->user())->with('patient')
            ->search($request->q)->latest('id')->paginate(8)->withQueryString();

        return view('records.index', compact('records'));
    }

    public function create(Request $request)
    {
        return view('records.form', [
            'record' => new MedicalRecord(['patient_id' => $request->integer('patient_id'), 'date_creation' => today()]),
            'patients' => Patient::visibleTo($request->user())->doesntHave('medicalRecord')->orderBy('nom')->get(),
        ]);
    }

    public function store(MedicalRecordRequest $request)
    {
        $data = $request->validated();
        abort_unless(Patient::visibleTo($request->user())->whereKey($data['patient_id'])->exists(), 403);

        $record = MedicalRecord::create($data);
        Activity::log("Création du dossier {$record->numero}");

        return redirect()->route('records.show', $record)->with('success', 'Dossier médical créé.');
    }

    public function show(Request $request, MedicalRecord $record)
    {
        $this->autoriser($request, $record);
        $consultations = $record->patient->consultations()->with('doctor', 'prescriptions.items')->latest('date_heure')->get();
        Activity::log("Consultation du dossier {$record->numero}"); // traçabilité des accès

        return view('records.show', compact('record', 'consultations'));
    }

    public function edit(Request $request, MedicalRecord $record)
    {
        $this->autoriser($request, $record);

        return view('records.form', ['record' => $record, 'patients' => collect()]);
    }

    public function update(MedicalRecordRequest $request, MedicalRecord $record)
    {
        $this->autoriser($request, $record);
        $record->update($request->safe()->except('patient_id'));
        Activity::log("Modification du dossier {$record->numero}");

        return redirect()->route('records.show', $record)->with('success', 'Dossier mis à jour.');
    }

    private function autoriser(Request $request, MedicalRecord $record): void
    {
        abort_unless(MedicalRecord::visibleTo($request->user())->whereKey($record->id)->exists(), 403);
    }
}
