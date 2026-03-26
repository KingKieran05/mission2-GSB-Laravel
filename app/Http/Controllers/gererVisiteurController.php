<?php
class VisiteurController extends Controller
{
    public function index()
    {
        $visiteurs = Visiteur::all();
        $visiteur = ['nom' => 'Gestionnaire', 'prenom' => 'Principal']; 

        return view('sommaireGestionnaire', compact('visiteurs', 'visiteur'));
    }

    public function create()
    {
        return view('formulaireVisiteur', ['visiteur' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
        ]);

        $visiteur = new Visiteur();
        $visiteur->nom = $request->nom;
        $visiteur->prenom = $request->prenom;
        $visiteur->identifiant = strtolower($request->prenom . '.' . $request->nom);
        $visiteur->motdepasse = bcrypt(str()->random(8));
        $visiteur->save();

        return redirect()->route('chemin_gestion_visiteurs')->with('success', 'Visiteur ajouté avec succès');
    }


    public function edit($id)
    {
        $visiteur = Visiteur::findOrFail($id);
        return view('formulaireVisiteur', compact('visiteur'));
    }

    // 5. Mise à jour
    public function update(Request $request, $id)
    {
        $visiteur = Visiteur::findOrFail($id);
        $visiteur->update($request->all());

        return redirect()->route('chemin_gestion_visiteurs')->with('success', 'Informations modifiées avec succès');
    }

    // 6. Génération d’un état PDF
    public function etat()
    {
        $visiteurs = Visiteur::orderBy('date_embauche', 'asc')->get();
        $pdf = PDF::loadView('etatVisiteurs', compact('visiteurs'));

        return $pdf->download('etat_visiteurs.pdf');
    }
}