<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parametre;
use Illuminate\Http\Request;

class ParametreController extends Controller
{
    public function index()
    {
        $parametres = Parametre::pluck('valeur', 'cle')->toArray();
        return view('admin.parametres.index', compact('parametres'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nom_site' => 'required|string|max:255',
            'email_contact' => 'required|email',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'devise' => 'required|string|size:3',
            'frais_port' => 'required|numeric|min:0',
            'seuil_livraison_gratuite' => 'nullable|numeric|min:0',
            'tva' => 'required|numeric|min:0|max:100',
            'email_commandes' => 'required|email',
            'maintenance_mode' => 'boolean'
        ]);

        foreach ($validated as $key => $value) {
            Parametre::updateOrCreate(
                ['cle' => $key],
                ['valeur' => $value]
            );
        }

        return redirect()->route('admin.parametres.index')
            ->with('success', 'Paramètres mis à jour avec succès');
    }
}
