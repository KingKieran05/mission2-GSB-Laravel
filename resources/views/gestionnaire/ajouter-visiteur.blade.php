@extends ('modeles/visiteur')

@section('menu')
    <!-- Division pour le sommaire gestionnaire -->
    <div id="menuGauche">
        <div id="infosUtil">
            @if(session('message'))
                <div class="alert alert-success">
                    <strong>{{ session('message') }}</strong>
                </div>
            @endif
            @if(isset($erreurs))
                <div class="alert alert-error">
                    @foreach($erreurs as $erreur)
                        <p>{{ $erreur }}</p>
                    @endforeach
                </div>
            @endif
        </div>  
        <ul id="menuList">
            <li>
                <strong>{{ $Gestionnaire['nom'] . ' ' . $Gestionnaire['prenom'] }} (Gestionnaire)</strong>
            </li>
            
            <!-- Options spécifiques au gestionnaire -->
            <li class="smenu">
                <a href="{{ route('chemin_gestion_visiteurs')}}" title="Gestion des visiteurs">← Retour liste</a>
            </li>
            <li class="smenu">
                <a href="{{ route('chemin_validation_frais') }}" title="Validation des frais">Validation des frais</a>
            </li>
            <li class="smenu">
                <a href="{{ route('chemin_suivi_paiements') }}" title="Suivi des paiements">Suivi des paiements</a>
            </li>
            <li class="smenu">
                <a href="{{ route('chemin_rapports') }}" title="Rapports et statistiques">Rapports</a>
            </li>
            
            <!-- Séparateur -->
            <li class="separator">
                <hr>
            </li>
            
            <!-- Option de déconnexion -->
            <li class="smenu">
                <a href="{{ route('chemin_deconnexion') }}" title="Se déconnecter">Déconnexion</a>
            </li>
        </ul>
    </div>
@endsection          

@extends('sommaireGestionnaire')

@section('contenu1')

<div id="contenu">
    <h2>Ajouter un visiteur</h2>

    <form method="post" action="{{ route('chemin_ajouter_visiteur_post') }}">
        @csrf

        Nom :
        <input type="text" name="nom"><br>

        Prénom :
        <input type="text" name="prenom"><br>

        Ville :
        <input type="text" name="ville"><br>

        Date embauche :
        <input type="date" name="dateEmbauche"><br>

        <input type="submit" value="Ajouter">
    </form>

</div>

@endsection

@section('contenu1')
                
                <div class="form-actions">
                    <input type="submit" value="Ajouter le visiteur" class="btn btn-success">
                    <a href="{{ route('chemin_gestion_visiteurs') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
        
        <div class="info-section">
            <h3>Informations</h3>
            <ul>
                <li>Les champs marqués d'un * sont obligatoires</li>
                <li>Le login doit être unique dans le système</li>
                <li>Le mot de passe doit contenir au minimum 6 caractères</li>
                <li>Le code postal doit être composé de 5 chiffres</li>
            </ul>
        </div>
    </div>
@endsection