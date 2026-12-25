<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('email', 'like', "%$v%")))
            ->when($request->role, fn ($q, $v) => $q->where('role', $v))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.form', ['user' => new User(['role' => 'secretaire', 'is_active' => true])]);
    }

    public function store(UserRequest $request)
    {
        $user = User::create($request->validated());
        Activity::log("Création du compte {$user->email}");

        return redirect()->route('users.index')->with('success', 'Compte créé.');
    }

    public function edit(User $user)
    {
        return view('users.form', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }
        // Un administrateur ne peut pas se désactiver ni changer son propre rôle.
        if ($user->is($request->user())) {
            $data['role'] = $user->role;
            $data['is_active'] = true;
        }
        $user->update($data);
        Activity::log("Modification du compte {$user->email}");

        return redirect()->route('users.index')->with('success', 'Compte mis à jour.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        $email = $user->email;
        $user->delete();
        Activity::log("Suppression du compte $email");

        return back()->with('success', 'Compte supprimé.');
    }
}
