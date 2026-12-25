<?php

namespace App\Http\Controllers;

use App\Http\Requests\PrescriptionRequest;
use App\Models\Activity;
use App\Models\Consultation;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $prescriptions = Prescription::visibleTo($request->user())->with('consultation.patient', 'consultation.doctor')->withCount('items')
            ->when($request->q, fn ($q, $v) => $q->whereHas('consultation.patient', fn ($p) => $p->search($v)))
            ->latest('date_prescription')->latest('id')->paginate(10)->withQueryString();

        return view('prescriptions.index', compact('prescriptions'));
    }

    public function create(Request $request)
    {
        return $this->formulaire($request, new Prescription([
            'consultation_id' => $request->integer('consultation_id'),
            'date_prescription' => today(),
        ]));
    }

    public function store(PrescriptionRequest $request)
    {
        $this->autoriserConsultation($request, (int) $request->consultation_id);

        // Transaction : l'ordonnance et ses lignes sont enregistrées ensemble.
        $prescription = DB::transaction(function () use ($request) {
            $p = Prescription::create($request->safe()->except('items'));
            $p->items()->createMany($request->validated('items'));

            return $p;
        });
        Activity::log("Création de la prescription {$prescription->numero}");

        return redirect()->route('prescriptions.show', $prescription)->with('success', 'Prescription créée.');
    }

    public function show(Request $request, Prescription $prescription)
    {
        $this->autoriser($request, $prescription);

        return view('prescriptions.show', ['prescription' => $prescription->load('items', 'consultation.patient', 'consultation.doctor')]);
    }

    public function print(Request $request, Prescription $prescription)
    {
        $this->autoriser($request, $prescription);

        return view('prescriptions.print', ['prescription' => $prescription->load('items', 'consultation.patient', 'consultation.doctor')]);
    }

    public function edit(Request $request, Prescription $prescription)
    {
        $this->autoriserConsultation($request, $prescription->consultation_id);

        return $this->formulaire($request, $prescription->load('items'));
    }

    public function update(PrescriptionRequest $request, Prescription $prescription)
    {
        // Seul l'auteur modifie, et il ne peut pas la déplacer vers la consultation d'un autre.
        $this->autoriserConsultation($request, $prescription->consultation_id);
        $this->autoriserConsultation($request, (int) $request->consultation_id);

        DB::transaction(function () use ($request, $prescription) {
            $prescription->update($request->safe()->except('items'));
            $prescription->items()->delete();
            $prescription->items()->createMany($request->validated('items'));
        });
        Activity::log("Modification de la prescription {$prescription->numero}");

        return redirect()->route('prescriptions.show', $prescription)->with('success', 'Prescription mise à jour.');
    }

    private function formulaire(Request $request, Prescription $prescription)
    {
        $consultations = Consultation::where('doctor_id', $request->user()->doctor?->id ?? 0)
            ->whereIn('statut', ['en_cours', 'terminee'])->with('patient')->latest('date_heure')->get();

        return view('prescriptions.form', compact('prescription', 'consultations'));
    }

    private function autoriser(Request $request, Prescription $prescription): void
    {
        abort_unless(Prescription::visibleTo($request->user())->whereKey($prescription->id)->exists(), 403);
    }

    private function autoriserConsultation(Request $request, int $id): void
    {
        abort_unless(Consultation::findOrFail($id)->isOwnedBy($request->user()), 403, 'Seul le médecin de la consultation peut prescrire.');
    }
}
