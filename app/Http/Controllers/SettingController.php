<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\RolePermission;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    public function edit()
    {
        return view('settings', [
            'valeurs' => Setting::toutes(),
            'accordees' => RolePermission::all()->map(fn ($r) => $r->role.':'.$r->permission)->all(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'etablissement' => 'required|string|max:120',
            'adresse' => 'required|string|max:200',
            'telephone' => 'required|string|max:30',
            'email' => 'required|email|max:150',
        ]);
        foreach ($data as $cle => $valeur) {
            Setting::updateOrCreate(['cle' => $cle], ['valeur' => $valeur]);
        }
        Activity::log('Modification des paramètres');

        return back()->with('success', 'Paramètres enregistrés.');
    }

    public function permissions(Request $request)
    {
        $choix = (array) $request->input('perm', []);

        DB::transaction(function () use ($choix) {
            RolePermission::query()->delete();
            foreach (config('permissions.liste') as $permission => $info) {
                // On n'accepte que les rôles autorisés par la configuration.
                foreach ($info['roles'] as $role) {
                    $verrou = $role === 'admin' && in_array($permission, config('permissions.verrouillees'), true);
                    if ($verrou || in_array($permission, (array) ($choix[$role] ?? []), true)) {
                        RolePermission::create(compact('role', 'permission'));
                    }
                }
            }
        });
        Activity::log('Modification des permissions');

        return back()->with('success', 'Permissions mises à jour.');
    }
}
