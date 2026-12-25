<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\RolePermission;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Toutes les données sont FICTIVES. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('permissions.liste') as $permission => $info) {
            foreach ($info['defaut'] as $role) {
                RolePermission::firstOrCreate(compact('role', 'permission'));
            }
        }

        foreach (Setting::DEFAUTS as $cle => $valeur) {
            Setting::firstOrCreate(['cle' => $cle], ['valeur' => $valeur]);
        }

        $admin = User::create(['name' => 'Nadia Administratrice', 'email' => 'admin@clinique.test', 'password' => 'Admin@2026', 'role' => 'admin']);
        $secretaire = User::create(['name' => 'Salma Secrétaire', 'email' => 'secretaire@clinique.test', 'password' => 'Secretaire@2026', 'role' => 'secretaire']);
        $medecin = User::create(['name' => 'Dr Karim Bennani', 'email' => 'medecin@clinique.test', 'password' => 'Medecin@2026', 'role' => 'medecin']);

        $doctors = collect([
            ['Bennani', 'Karim', 'Médecine générale', 'disponible', 'medecin@clinique.test'],
            ['El Amrani', 'Leïla', 'Cardiologie', 'occupe', 'l.elamrani@clinique.test'],
            ['Tazi', 'Youssef', 'Pédiatrie', 'disponible', 'y.tazi@clinique.test'],
            ['Alaoui', 'Sofia', 'Dermatologie', 'absent', 's.alaoui@clinique.test'],
        ])->map(function ($d, $i) use ($medecin) {
            $doctor = new Doctor(['nom' => $d[0], 'prenom' => $d[1], 'specialite' => $d[2], 'disponibilite' => $d[3], 'email' => $d[4],
                'telephone' => '06 00 00 00 0'.($i + 1), 'identifiant_pro' => 'MED-2026-00'.($i + 1)]);
            $doctor->user_id = $i === 0 ? $medecin->id : null;
            $doctor->save();

            return $doctor;
        });

        $patients = collect([
            ['Idrissi', 'Amina', '1985-03-12', 'F', 'A+', 'Pénicilline', 'Hypertension artérielle', 'Appendicectomie en 2009'],
            ['Berrada', 'Omar', '1972-07-30', 'M', 'O+', null, 'Diabète de type 2', 'Fracture du poignet en 2015'],
            ['Chraibi', 'Hind', '1996-11-05', 'F', 'B-', 'Pollen, acariens', 'Asthme', null],
            ['Fassi', 'Mehdi', '2015-01-22', 'M', 'AB+', 'Arachides', null, 'Varicelle en 2019'],
            ['Kettani', 'Rachid', '1958-09-14', 'M', 'A-', null, 'Insuffisance cardiaque', 'Angioplastie en 2018'],
            ['Lahlou', 'Imane', '2001-04-18', 'F', 'O-', null, null, null],
            ['Naciri', 'Hamza', '1990-12-02', 'M', 'B+', 'Aspirine', null, 'Entorse de la cheville'],
            ['Ouazzani', 'Zineb', '1967-06-25', 'F', 'A+', null, 'Hypothyroïdie', null],
            ['Sebti', 'Anas', '2019-08-09', 'M', 'O+', null, null, null],
            ['Zniber', 'Meryem', '1981-02-27', 'F', 'AB-', 'Latex', 'Migraine chronique', null],
        ])->map(fn ($p, $i) => [
            Patient::create(['nom' => $p[0], 'prenom' => $p[1], 'date_naissance' => $p[2], 'sexe' => $p[3], 'groupe_sanguin' => $p[4],
                'telephone' => sprintf('06 11 22 33 %02d', $i + 1), 'email' => strtolower($p[1]).'@exemple.test',
                'adresse' => ($i + 3).', rue des Exemples, Casablanca', 'date_inscription' => now()->subMonths(10 - $i)->startOfDay()]),
            $p,
        ]);

        // Les 8 premiers patients ont un dossier : les 2 derniers servent à démontrer la création.
        $patients->take(8)->each(fn ($pair) => MedicalRecord::create([
            'patient_id' => $pair[0]->id, 'date_creation' => $pair[0]->date_inscription,
            'allergies' => $pair[1][5], 'maladies_chroniques' => $pair[1][6], 'antecedents' => $pair[1][7],
        ]));

        $cas = [
            ['Contrôle de la tension', 'Hypertension stabilisée', 'Poursuivre la surveillance mensuelle.'],
            ['Fièvre et toux', 'Rhinopharyngite virale', 'Repos et hydratation.'],
            ['Bilan annuel', 'État général satisfaisant', 'Bilan sanguin à refaire dans un an.'],
            ['Douleurs lombaires', 'Lombalgie mécanique', 'Éviter le port de charges.'],
            ['Maux de tête répétés', 'Céphalées de tension', 'Tenir un journal des crises.'],
        ];

        // Consultations passées réparties sur les 9 derniers mois.
        $n = 0;
        foreach ($patients as $i => [$patient]) {
            for ($k = 0; $k < 3; $k++) {
                $date = now()->subMonths(($i + $k * 3) % 9)->subDays(($i + $k) % 20 + 1)->setTime(9 + $k * 2, 0);
                $c = $cas[$n % 5];
                $consultation = Consultation::create(['patient_id' => $patient->id, 'doctor_id' => $doctors[$i < 6 ? ($k == 2 ? 1 : 0) : ($i + $k) % 4]->id,
                    'date_heure' => $date, 'motif' => $c[0], 'diagnostic' => $c[1], 'observations' => $c[2], 'statut' => 'terminee']);
                if ($n % 3 === 0) {
                    $ordonnance = Prescription::create(['consultation_id' => $consultation->id, 'date_prescription' => $date->toDateString(),
                        'instructions' => 'DÉMONSTRATION — document fictif, sans valeur médicale.']);
                    $ordonnance->items()->createMany([
                        ['medicament' => 'Médicament fictif A 500 mg', 'posologie' => '1 comprimé matin et soir', 'duree' => '5 jours'],
                        ['medicament' => 'Sirop fictif B', 'posologie' => '1 cuillère 3 fois par jour', 'duree' => '7 jours'],
                    ]);
                }
                $n++;
            }
        }

        // Planning du jour et à venir.
        foreach ([[0, 0, 0, 9, 'terminee'], [1, 0, 0, 11, 'en_cours'], [2, 0, 0, 15, 'programmee'], [3, 2, 0, 16, 'programmee'],
            [8, 0, 2, 10, 'programmee'], [4, 1, 3, 14, 'programmee'], [6, 3, 1, 10, 'annulee']] as [$p, $d, $jours, $h, $statut]) {
            Consultation::create(['patient_id' => $patients[$p][0]->id, 'doctor_id' => $doctors[$d]->id,
                'date_heure' => today()->addDays($jours)->setTime($h, 0), 'motif' => 'Consultation de suivi', 'statut' => $statut,
                'diagnostic' => $statut === 'terminee' ? 'Évolution favorable' : null]);
        }

        Activity::create(['user_id' => $admin->id, 'description' => 'Initialisation des données de démonstration']);
        Activity::create(['user_id' => $secretaire->id, 'description' => 'Inscription du patient PAT-0010']);
    }
}
