<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EtudiantController extends Controller
{
    public function index()
    {
        $etudiants = Etudiant::with('user')->latest()->paginate(10);
        return view('admin.etudiants.index', compact('etudiants'));
    }

    public function create()
    {
        return view('admin.etudiants.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'apogee' => ['required','string','max:50','unique:etudiants,apogee'],
            'nom' => ['required','string','max:100'],
            'prenom' => ['required','string','max:100'],
            'tele' => ['nullable','string','max:30'],
            'email' => ['required','email','max:255','unique:users,email'],
            'password' => ['required','min:8'],
            'photo' => ['nullable','image','max:2048'],
        ]);

        $user = User::create([
            'name' => $data['prenom'].' '.$data['nom'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'ETUDIANT',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
        }

        Etudiant::create([
            'user_id' => $user->id,
            'apogee' => $data['apogee'],
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'tele' => $data['tele'] ?? null,
            'photo' => $photoPath,
        ]);

        return redirect()->route('admin.etudiants.index')->with('success', 'Étudiant ajouté.');
    }

    public function show(Etudiant $etudiant)
    {
        $etudiant->load('user');
        return view('admin.etudiants.show', compact('etudiant'));
    }

    public function edit(Etudiant $etudiant)
    {
        $etudiant->load('user');
        return view('admin.etudiants.edit', compact('etudiant'));
    }

    public function update(Request $request, Etudiant $etudiant)
    {
        $etudiant->load('user');

        $data = $request->validate([
            'apogee' => ['required','string','max:50', Rule::unique('etudiants','apogee')->ignore($etudiant->id)],
            'nom' => ['required','string','max:100'],
            'prenom' => ['required','string','max:100'],
            'tele' => ['nullable','string','max:30'],
            'email' => ['required','email','max:255', Rule::unique('users','email')->ignore($etudiant->user->id)],
            'photo' => ['nullable','image','max:2048'],
        ]);

        $etudiant->user->update([
            'name' => $data['prenom'].' '.$data['nom'],
            'email' => $data['email'],
        ]);

        if ($request->hasFile('photo')) {
            if ($etudiant->photo) Storage::disk('public')->delete($etudiant->photo);
            $etudiant->photo = $request->file('photo')->store('photos', 'public');
        }

        $etudiant->update([
            'apogee' => $data['apogee'],
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'tele' => $data['tele'] ?? null,
            'photo' => $etudiant->photo,
        ]);

        return redirect()->route('admin.etudiants.show', $etudiant)->with('success', 'Étudiant mis à jour.');
    }

    public function destroy(Etudiant $etudiant)
    {
        if ($etudiant->photo) Storage::disk('public')->delete($etudiant->photo);

        $etudiant->user()->delete(); // cascade delete etudiant
        return redirect()->route('admin.etudiants.index')->with('success', 'Étudiant supprimé.');
    }
}
