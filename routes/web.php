<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
        /*-------------------- Use case connexion---------------------------*/
Route::get('/',[
        'as' => 'chemin_connexion',
        'uses' => 'connexionController@connecter'
]);

Route::post('/',[
        'as'=>'chemin_valider',
        'uses'=>'connexionController@valider'
]);
Route::get('deconnexion',[
        'as'=>'chemin_deconnexion',
        'uses'=>'connexionController@deconnecter'
]);

         /*-------------------- Use case état des frais---------------------------*/
Route::get('selectionMois',[
        'as'=>'chemin_selectionMois',
        'uses'=>'etatFraisController@selectionnerMois'
]);

Route::post('listeFrais',[
        'as'=>'chemin_listeFrais',
        'uses'=>'etatFraisController@voirFrais'
]);

        /*-------------------- Use case gérer les frais---------------------------*/

Route::get('gererFrais',[
        'as'=>'chemin_gestionFrais',
        'uses'=>'gererFraisController@saisirFrais'
]);

Route::post('sauvegarderFrais',[
        'as'=>'chemin_sauvegardeFrais',
        'uses'=>'gererFraisController@sauvegarderFrais'
]);

        /*-------------------- Use case gestionnaire (accès restreint) ---------------------------*/
Route::middleware(['web', 'verifier.gestionnaire'])->group(function () {
    Route::get('gestion-visiteurs', [
        'as' => 'chemin_gestion_visiteurs',
        'uses' => 'gestionnaireController@gererVisiteurs'
    ]);

    Route::get('visiteur/{id}', [
        'as' => 'chemin_detail_visiteur',
        'uses' => 'gestionnaireController@voirVisiteur'
    ]);

   Route::post('modifier-visiteur', [
    'as' => 'chemin_modifier_visiteur',
    'uses' => 'gestionnaireController@modifierVisiteur'
]);

    // Nouvelles routes pour ajout visiteur et génération d'état
    Route::get('/gestion-visiteurs', [
'uses' => 'gestionnaireController@gererVisiteurs',
'as' => 'chemin_gestion_visiteurs'
]);

Route::get('/ajouter-visiteur', [
'uses' => 'gestionnaireController@afficherFormulaireAjout',
'as' => 'chemin_ajouter_visiteur'
]);

Route::post('/ajouter-visiteur', [
'uses' => 'gestionnaireController@ajouterVisiteur'
]);

Route::post('/ajouter-visiteur', [
    'as' => 'chemin_ajouter_visiteur_post',
    'uses' => 'gestionnaireController@ajouterVisiteur'
]);

Route::get('/modifier-visiteur/{id}', [gestionnaireController::class, 'modifierVisiteur'])
->name('chemin_modifier_visiteur');

Route::post('/modifier-visiteur', [gestionnaireController::class, 'updateVisiteur'])
->name('chemin_update_visiteur');

Route::get('/etat-visiteurs', [
'uses' => 'gestionnaireController@genererEtatVisiteurs',
'as' => 'chemin_generer_etat_visiteurs'
]);

    Route::get('validation-frais', [
        'as' => 'chemin_validation_frais',
        'uses' => 'gestionnaireController@validerFrais'
    ]);

    Route::get('suivi-paiements', [
        'as' => 'chemin_suivi_paiements',
        'uses' => 'gestionnaireController@suivrePaiements'
    ]);

    Route::get('rapports', [
        'as' => 'chemin_rapports',
        'uses' => 'gestionnaireController@genererRapports'
    ]);
    Route::get('/voir-visiteur/{id}', [
    'as' => 'chemin_voir_visiteur',
    'uses' => 'gestionnaireController@voirVisiteur'
]);

    // Routes simples pour le scénario
    Route::get('modifier-visiteur/{id}', [
        'as' => 'chemin_modifier_visiteur',
        'uses' => 'simpleController@afficherFormulaireModification'
    ]);

    Route::post('sauvegarder-modification', [
        'as' => 'chemin_sauvegarder_modification',
        'uses' => 'simpleController@sauvegarderModification'
    ]);

   Route::post('sauvegarder-visiteur', [
    'as' => 'chemin_sauvegarder_visiteur',
    'uses' => 'gestionnaireController@ajouterVisiteur'
]);

    Route::get('generer-pdf', [
        'as' => 'chemin_generer_pdf',
        'uses' => 'simpleController@genererPdf'
    ]);
});

// Route de test pour debug
Route::get('test-visiteurs', function() {
    $visiteurs = PdoGsb::getLesVisiteurs();
    dd($visiteurs); // Affiche le résultat pour debug
});

// Route de test pour gestion visiteurs sans middleware
Route::get('test-gestion', function() {
    try {
        $visiteurs = PdoGsb::getLesVisiteurs();
        return view('gestionnaire.visiteurs')
            ->with('visiteurs', $visiteurs)
            ->with('Gestionnaire', ['nom' => 'Test', 'prenom' => 'Gestionnaire', 'role' => 'gestionnaire']);
    } catch (Exception $e) {
        return "Erreur: " . $e->getMessage();
    }
});

// Route de test pour voir la session
Route::get('test-session', function() {
    $session = session()->all();
    dd($session); // Affiche toute la session
});

// Route de test pour ajouter un visiteur directement
Route::get('test-ajout', function() {
    try {
        $donnees = [
            'nom' => 'TestNom',
            'prenom' => 'TestPrenom',
            'login' => 'test123',
            'mdp' => 'pass123',
            'adresse' => '123 rue test',
            'cp' => '12345',
            'ville' => 'TestVille',
            'dateEmbauche' => '2025-01-01'
        ];
        
        PdoGsb::ajouterVisiteur($donnees);
        return "✅ Visiteur ajouté avec succès !";
    } catch (Exception $e) {
        return "❌ Erreur: " . $e->getMessage();
    }
});

// Route test simple pour voir les visiteurs
Route::get('test-liste', function() {
    try {
        $visiteurs = PdoGsb::getLesVisiteurs();
        return view('gestionnaire.visiteurs')
            ->with('visiteurs', $visiteurs)
            ->with('Gestionnaire', ['nom' => 'Test', 'prenom' => 'User']);
    } catch (Exception $e) {
        return "❌ Erreur: " . $e->getMessage();
    }
});