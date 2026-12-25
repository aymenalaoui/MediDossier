<?php

namespace App\Http\Controllers;

use App\Http\Requests\DoctorRequest;
use App\Models\Activity;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $doctors = Doctor::withCount('consultations')->search($request->q)
            ->when($request->disponibilite, fn ($q, $v) => $q->where('disponibilite', $v))
            ->orderBy('nom')->paginate(8)->withQueryString();

        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return $this->formulaire(new Doctor(['disponibilite' => 'disponible']));
    }

    public function store(DoctorRequest $request)
    {
        $doctor = Doctor::create($request->validated());
        Activity::log("Ajout du médecin {$doctor->nom_complet}");

        return redirect()->route('doctors.show', $doctor)->with('success', 'Médecin ajouté.');
    }

    public function show(Doctor $doctor)
    {
        $aVenir = $doctor->consultations()->with('patient')->where('statut', 'programmee')
            ->where('date_heure', '>=', today())->orderBy('date_heure')->take(8)->get();

        return view('doctors.show', ['doctor' => $doctor->loadCount('consultations'), 'aVenir' => $aVenir]);
    }

    public function edit(Doctor $doctor)
    {
        return $this->formulaire($doctor);
    }

    public function update(DoctorRequest $request, Doctor $doctor)
    {
        $doctor->update($request->validated());
        Activity::log("Modification du médecin {$doctor->nom_complet}");

        return redirect()->route('doctors.show', $doctor)->with('success', 'Médecin mis à jour.');
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->consultations()->exists()) {
            return back()->with('error', 'Suppression impossible : ce médecin a des consultations enregistrées.');
        }
        $nom = $doctor->nom_complet;
        $doctor->delete();
        Activity::log("Suppression du médecin $nom");

        return redirect()->route('doctors.index')->with('success', 'Médecin supprimé.');
    }

    private function formulaire(Doctor $doctor)
    {
        // Comptes "médecin" pas encore rattachés à une fiche.
        $comptes = User::where('role', 'medecin')
            ->where(fn ($q) => $q->doesntHave('doctor')->orWhere('id', $doctor->user_id))->orderBy('name')->get();

        return view('doctors.form', compact('doctor', 'comptes'));
    }
}
