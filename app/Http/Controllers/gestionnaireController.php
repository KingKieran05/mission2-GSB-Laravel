<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PdoGsb;

class gestionnaireController extends Controller
{

public function gererVisiteurs()
{
if(session('Gestionnaire') == null){
return redirect()->route('chemin_connexion');
}

$visiteurs = PdoGsb::getLesVisiteursTries();

return view('gestionnaire.visiteurs')
->with('visiteurs',$visiteurs)
->with('Gestionnaire',session('Gestionnaire'));
}


public function afficherFormulaireAjout()
{
return view('gestionnaire.ajouter-visiteur')
->with('Gestionnaire',session('Gestionnaire'));
}


public function ajouterVisiteur(Request $request)
{

$nom = $request['nom'];
$prenom = $request['prenom'];

$id = strtoupper(substr($nom,0,1).substr($prenom,0,1)).rand(10,99);

$login = strtolower($prenom[0].$nom);

$mdp = "pass123";

PdoGsb::ajouterVisiteur([
'id'=>$id,
'nom'=>$nom,
'prenom'=>$prenom,
'login'=>$login,
'mdp'=>$mdp,
'adresse'=>$request['adresse'],
'cp'=>$request['cp'],
'ville'=>$request['ville'],
'dateEmbauche'=>$request['dateEmbauche']
]);

return redirect()->route('chemin_gestion_visiteurs')
->with('message','Visiteur ajouté avec succès');

}

public function modifierVisiteur($id)
{
    $Gestionnaire = session('Gestionnaire');

    $visiteur = PdoGsb::getVisiteur($id);

    return view('gestionnaire.modifier-visiteur')
        ->with('Gestionnaire', $Gestionnaire)
        ->with('visiteur', $visiteur);
}

public function updateVisiteur(Request $request)
{
    PdoGsb::modifierVisiteur([
        'id'=>$request['id'],
        'nom'=>$request['nom'],
        'prenom'=>$request['prenom'],
        'adresse'=>$request['adresse'],
        'cp'=>$request['cp'],
        'ville'=>$request['ville'],
        'dateEmbauche'=>$request['dateEmbauche']
    ]);

    return redirect()->route('chemin_gestion_visiteurs');
}
public function voirVisiteur($id)
{
    $visiteur = PdoGsb::getUnVisiteur($id);

    return view('gestionnaire.voir-visiteur')
        ->with('visiteur', $visiteur)
        ->with('Gestionnaire', session('Gestionnaire'));
}


public function genererEtatVisiteurs()
{

$visiteurs = PdoGsb::getLesVisiteursTries();

$dateGeneration = date('d/m/Y');

$totalVisiteurs = count($visiteurs);

return view('gestionnaire.etat-visiteurs')
->with('visiteurs',$visiteurs)
->with('dateGeneration',$dateGeneration)
->with('totalVisiteurs',$totalVisiteurs)
->with('Gestionnaire', session('Gestionnaire'));
}

}