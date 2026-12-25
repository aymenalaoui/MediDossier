<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConsultationRequest;
use App\Models\Activity;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $consultations = Consultation::visibleTo($request->user())->with('patient', 'doctor')
            ->search($request->q)
            ->when($request->statut, fn ($q, $v) => $q->where('statut', $v))
            ->when($request->doctor_id, fn ($q, $v) => $q->where('doctor_id', $v))
            ->when($request->date, fn ($q, $v) => $q->whereDate('date_heure', $v))
            ->latest('date_heure')->paginate(10)->withQueryString();

        return view('consultations.index', ['consultations' => $consultations, 'doctors' => Doctor::orderBy('nom')->get()]);
    }

    public function create(Request $request)
    {
        return $this->formulaire($request, new Consultation([
            'patient_id' => $request->integer('patient_id'),
            'doctor_id' => $request->user()->doctor?->id,
            'date_heure' => now()->addHour()->startOfHour(),
            'statut' => 'programmee',
        ]));
    }

    public function store(ConsultationRequest $request)
    {
        $consultation = Consultation::create($request->validated());
        Activity::log('Enregistrement d’une consultation n° '.$consultation->id);

        return redirect()->route('consultations.show', $consultation)->with('success', 'Consultation enregistrée.');
    }

    public function show(Request $request, Consultation $consultation)
    {
        $this->autoriser($request, $consultation);

        return view('consultations.show', ['consultation' => $consultation->load('patient.medicalRecord', 'doctor', 'prescriptions.items')]);
    }

    public function edit(Request $request, Consultation $consultation)
    {
        $this->autoriserModification($request, $consultation);

        return $this->formulaire($request, $consultation);
    }

    public function update(ConsultationRequest $request, Consultation $consultation)
    {
        $this->autoriserModification($request, $consultation);
        $consultation->update($request->validated());
        Activity::log('Modification de la consultation n° '.$consultation->id);

        return redirect()->route('consultations.show', $consultation)->with('success', 'Consultation mise à jour.');
    }

    private function formulaire(Request $request, Consultation $consultation)
    {
        $user = $request->user();

        return view('consultations.form', [
            'consultation' => $consultation,
            'patients' => Patient::visibleTo($user)->orderBy('nom')->get(),
            // Un médecin ne planifie que pour lui-même.
            'doctors' => Doctor::when($user->isMedecin(), fn ($q) => $q->where('user_id', $user->id))->orderBy('nom')->get(),
        ]);
    }

    private function autoriser(Request $request, Consultation $consultation): void
    {
        abort_unless(Consultation::visibleTo($request->user())->whereKey($consultation->id)->exists(), 403);
    }

    private function autoriserModification(Request $request, Consultation $consultation): void
    {
        $this->autoriser($request, $consultation);
        $user = $request->user();
        abort_if($user->isMedecin() && ! $consultation->isOwnedBy($user), 403, 'Seul le médecin responsable peut modifier cette consultation.');
        // La secrétaire ne modifie plus une consultation déjà réalisée.
        abort_if(! $user->can('consultations.clinical') && in_array($consultation->statut, ['en_cours', 'terminee'], true), 403, 'Cette consultation ne peut plus être modifiée.');
    }
}
