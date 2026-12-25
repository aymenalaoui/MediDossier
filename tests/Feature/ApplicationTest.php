<?php

namespace Tests\Feature;

use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function role(string $role): User
    {
        return User::where('role', $role)->firstOrFail();
    }

    private function patientData(array $extra = []): array
    {
        return $extra + ['nom' => 'Test', 'prenom' => 'Patient', 'date_naissance' => '1990-01-01', 'sexe' => 'F',
            'telephone' => '06 12 34 56 78', 'date_inscription' => today()->toDateString()];
    }

    public function test_connexion_et_deconnexion(): void
    {
        $this->get('/')->assertRedirect('/connexion');
        $this->post('/connexion', ['email' => 'admin@clinique.test', 'password' => 'faux'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/connexion', ['email' => 'admin@clinique.test', 'password' => 'Admin@2026'])->assertRedirect('/');
        $this->assertAuthenticated();
        $this->post('/deconnexion')->assertRedirect('/connexion');
        $this->assertGuest();
    }

    public function test_compte_desactive_refuse(): void
    {
        $this->role('secretaire')->update(['is_active' => false]);
        $this->post('/connexion', ['email' => 'secretaire@clinique.test', 'password' => 'Secretaire@2026'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_toutes_les_pages_selon_le_role(): void
    {
        $record = MedicalRecord::first();
        $consultation = Consultation::where('doctor_id', Doctor::first()->id)->where('patient_id', $record->patient_id)->first();
        $prescription = Prescription::first();
        $pages = [
            '/' => 'AMS', '/profil' => 'AMS', '/recherche?q=a' => 'AMS',
            '/patients' => 'AMS', '/patients/creer' => 'AS', "/patients/{$record->patient_id}" => 'AMS', "/patients/{$record->patient_id}/modifier" => 'AS',
            '/dossiers' => 'M', '/dossiers/creer' => 'M', "/dossiers/{$record->id}" => 'M', "/dossiers/{$record->id}/modifier" => 'M',
            '/medecins' => 'AMS', '/medecins/creer' => 'A', '/medecins/1' => 'AMS', '/medecins/1/modifier' => 'A',
            '/consultations' => 'AMS', '/consultations/creer' => 'MS', "/consultations/{$consultation->id}" => 'AMS',
            '/prescriptions' => 'M', '/prescriptions/creer' => 'M', "/prescriptions/{$prescription->id}" => 'M',
            "/prescriptions/{$prescription->id}/modifier" => 'M', "/prescriptions/{$prescription->id}/imprimer" => 'M',
            '/utilisateurs' => 'A', '/utilisateurs/creer' => 'A', '/utilisateurs/1/modifier' => 'A', '/rapports' => 'A', '/parametres' => 'A',
        ];
        foreach (['A' => 'admin', 'M' => 'medecin', 'S' => 'secretaire'] as $lettre => $role) {
            foreach ($pages as $url => $autorises) {
                $status = $this->actingAs($this->role($role))->get($url)->status();
                $this->assertSame(str_contains($autorises, $lettre) ? 200 : 403, $status, "$role $url");
            }
        }
    }

    public function test_crud_patient_et_validation(): void
    {
        $this->actingAs($this->role('secretaire'))->post('/patients', [])->assertSessionHasErrors(['nom', 'prenom', 'date_naissance', 'sexe', 'telephone']);
        $this->post('/patients', $this->patientData(['date_naissance' => '2999-01-01']))->assertSessionHasErrors('date_naissance');
        $this->post('/patients', $this->patientData())->assertSessionHasNoErrors();
        $p = Patient::latest('id')->first();
        $this->assertSame(sprintf('PAT-%04d', $p->id), $p->numero);
        $this->put("/patients/{$p->id}", $this->patientData(['nom' => 'Modifié']))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('patients', ['id' => $p->id, 'nom' => 'Modifié']);
        $this->delete("/patients/{$p->id}")->assertForbidden();
        $this->actingAs($this->role('admin'))->delete("/patients/{$p->id}");
        $this->assertDatabaseMissing('patients', ['id' => $p->id]);
        $this->delete('/patients/1')->assertSessionHas('error'); // dossier existant : conservé
        $this->assertDatabaseHas('patients', ['id' => 1]);
    }

    public function test_recherche_filtres_et_pagination(): void
    {
        $this->actingAs($this->role('secretaire'))->get('/patients?q=Amina')->assertSee('IDRISSI')->assertDontSee('BERRADA');
        $this->get('/patients?page=2')->assertOk()->assertSee('ZNIBER');
        $this->get('/patients?sexe=M&groupe=O%2B')->assertSee('BERRADA')->assertDontSee('IDRISSI');
        $this->get('/recherche?q=Cardio&type=doctors')->assertSee('EL AMRANI');
        $this->get('/recherche?q=DOS-0001')->assertDontSee('DOS-0001</a>', false);
    }

    public function test_medecin_ne_voit_que_ses_patients(): void
    {
        $medecin = $this->role('medecin');
        $autre = Patient::create($this->patientData());
        $this->actingAs($medecin)->get("/patients/{$autre->id}")->assertForbidden();
        $this->post('/dossiers', ['patient_id' => $autre->id, 'date_creation' => today()->toDateString()])->assertForbidden();
        // Une consultation programmée par la secrétaire ouvre l'accès.
        $this->actingAs($this->role('secretaire'))->post('/consultations', ['patient_id' => $autre->id, 'doctor_id' => $medecin->doctor->id,
            'date_heure' => today()->addDays(5)->setTime(9, 0)->format('Y-m-d H:i'), 'motif' => 'Contrôle', 'statut' => 'programmee'])->assertSessionHasNoErrors();
        $this->actingAs($medecin->fresh())->get("/patients/{$autre->id}")->assertOk();
    }

    public function test_dossier_creation_modification_unicite(): void
    {
        $medecin = $this->role('medecin');
        $patient = Patient::create($this->patientData());
        Consultation::create(['patient_id' => $patient->id, 'doctor_id' => $medecin->doctor->id, 'date_heure' => now(), 'motif' => 'x', 'statut' => 'programmee']);
        $data = ['patient_id' => $patient->id, 'date_creation' => today()->toDateString(), 'allergies' => 'Iode'];
        $this->actingAs($medecin)->post('/dossiers', $data)->assertSessionHasNoErrors();
        $this->post('/dossiers', $data)->assertSessionHasErrors('patient_id');
        $record = $patient->fresh()->medicalRecord;
        $this->put("/dossiers/{$record->id}", ['date_creation' => today()->toDateString(), 'allergies' => 'Latex'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('medical_records', ['id' => $record->id, 'allergies' => 'Latex']);
    }

    public function test_consultations(): void
    {
        $medecin = $this->role('medecin');
        $data = ['patient_id' => 1, 'doctor_id' => $medecin->doctor->id, 'date_heure' => today()->addDays(9)->setTime(10, 0)->format('Y-m-d H:i'), 'motif' => 'Suivi', 'statut' => 'programmee'];
        $this->actingAs($this->role('secretaire'))->post('/consultations', $data + ['diagnostic' => 'interdit'])->assertSessionHasNoErrors();
        $c = Consultation::latest('id')->first();
        $this->assertNull($c->diagnostic);
        $this->post('/consultations', $data)->assertSessionHasErrors('date_heure'); // conflit d'horaire
        $this->actingAs($medecin)->put("/consultations/{$c->id}", array_merge($data, ['statut' => 'terminee', 'diagnostic' => 'ok']))->assertSessionHasErrors('statut');
        $passee = array_merge($data, ['date_heure' => now()->subDay()->format('Y-m-d H:i'), 'statut' => 'terminee']);
        $this->put("/consultations/{$c->id}", $passee)->assertSessionHasErrors('diagnostic');
        $this->put("/consultations/{$c->id}", $passee + ['diagnostic' => 'Grippe'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('consultations', ['id' => $c->id, 'diagnostic' => 'Grippe', 'statut' => 'terminee']);
    }

    public function test_prescriptions_et_relations(): void
    {
        $medecin = $this->role('medecin');
        $c = Consultation::where('doctor_id', $medecin->doctor->id)->where('statut', 'terminee')->first();
        $data = ['consultation_id' => $c->id, 'date_prescription' => today()->toDateString(), 'items' => [['medicament' => 'X', 'posologie' => '1/j', 'duree' => '3 j'], ['medicament' => '', 'posologie' => '', 'duree' => '']]];
        $this->actingAs($medecin)->post('/prescriptions', array_merge($data, ['items' => []]))->assertSessionHasErrors('items');
        $this->post('/prescriptions', $data)->assertSessionHasNoErrors();
        $p = Prescription::latest('id')->first();
        $this->assertCount(1, $p->items);
        $this->assertTrue($p->consultation->is($c));
        $this->assertTrue($c->patient->medicalRecord->patient->is($c->patient));
        $this->assertTrue($c->doctor->consultations->contains($c));
        $this->put("/prescriptions/{$p->id}", array_merge($data, ['items' => [['medicament' => 'Y', 'posologie' => '2/j', 'duree' => '5 j']]]))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('prescription_items', ['prescription_id' => $p->id, 'medicament' => 'Y']);
        $autre = Consultation::where('doctor_id', '!=', $medecin->doctor->id)->where('statut', 'terminee')->first();
        $this->post('/prescriptions', array_merge($data, ['consultation_id' => $autre->id]))->assertForbidden();
    }

    public function test_medecins_utilisateurs_profil_parametres(): void
    {
        $this->actingAs($this->role('admin'));
        $d = ['nom' => 'N', 'prenom' => 'P', 'specialite' => 'ORL', 'telephone' => '0600000000', 'email' => 'n@x.test', 'identifiant_pro' => 'MED-9', 'disponibilite' => 'disponible'];
        $this->post('/medecins', $d)->assertSessionHasNoErrors();
        $doctor = Doctor::where('identifiant_pro', 'MED-9')->first();
        $this->put("/medecins/{$doctor->id}", array_merge($d, ['specialite' => 'Neurologie']))->assertSessionHasNoErrors();
        $this->delete("/medecins/{$doctor->id}");
        $this->assertDatabaseMissing('doctors', ['id' => $doctor->id]);
        $this->delete('/medecins/1')->assertSessionHas('error');

        $u = ['name' => 'U', 'email' => 'u@x.test', 'role' => 'secretaire', 'is_active' => 1, 'password' => 'Motdepasse1', 'password_confirmation' => 'Motdepasse1'];
        $this->post('/utilisateurs', $u)->assertSessionHasNoErrors();
        $user = User::where('email', 'u@x.test')->first();
        $this->assertNotSame('Motdepasse1', $user->password); // haché
        $this->put("/utilisateurs/{$user->id}", array_merge($u, ['name' => 'V', 'password' => '', 'password_confirmation' => '']))->assertSessionHasNoErrors();
        $this->delete("/utilisateurs/{$user->id}");
        $this->assertDatabaseMissing('users', ['id' => $user->id]);

        $this->put('/profil/mot-de-passe', ['current_password' => 'Admin@2026', 'password' => 'Nouveau123', 'password_confirmation' => 'Nouveau123'])->assertSessionHasNoErrors();
        $this->put('/parametres', ['etablissement' => 'Clinique B', 'adresse' => 'a', 'telephone' => '1', 'email' => 'a@b.test'])->assertSessionHasNoErrors();
        $this->get('/rapports?debut=2026-01-01&fin=2026-12-31')->assertOk()->assertSee('Clinique B');

        // Une permission médicale ne peut pas être accordée à la secrétaire.
        $this->put('/parametres/permissions', ['perm' => ['secretaire' => ['records.view', 'patients.view', 'patients.delete']]]);
        $this->assertDatabaseMissing('role_permissions', ['role' => 'secretaire', 'permission' => 'records.view']);
        $this->assertDatabaseHas('role_permissions', ['role' => 'secretaire', 'permission' => 'patients.delete']);
        $this->assertDatabaseHas('role_permissions', ['role' => 'admin', 'permission' => 'users.manage']);
    }
}
