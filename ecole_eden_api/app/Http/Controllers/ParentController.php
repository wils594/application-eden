<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ParentController extends Controller
{
    /**
     * Afficher uniquement les comptes parents
     * avec le nombre d'élèves associés.
     */
    public function index()
    {
        $parents = User::where('role', 'parent')
            ->withCount('students')
            ->orderBy('name')
            ->get();

        return view('admin.parents.index', compact('parents'));
    }

    /**
     * Créer un compte parent depuis l'administration.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'phone' => [
                'required',
                'string',
                'max:30',
                'unique:users,phone',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:users,email',
            ],
        ]);

        // Générer un code personnel aléatoire de 6 chiffres.
        $code = str_pad(
            (string) random_int(0, 999999),
            6,
            '0',
            STR_PAD_LEFT
        );

        // Créer le compte parent.
        // Le cast "hashed" du modèle User protège le code automatiquement.
        $parent = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'password' => $code,
            'role' => 'parent',
        ]);

        // Communiquer le code une seule fois après la création.
        return redirect()
            ->route('admin.parents.index')
            ->with('success', 'Compte parent créé avec succès.')
            ->with('created_parent_name', $parent->name)
            ->with('created_parent_phone', $parent->phone)
            ->with('created_parent_code', $code);
    }
}
