@extends ('modeles/visiteur')

@section('menu')
    <!-- Division pour le sommaire gestionnaire -->
    <div id="menuGauche">
        <div id="infosUtil">
            @if(session('message'))
                <div style="padding: 15px; background: #d4edda; color: #155724; border: 2px solid #c3e6cb; border-radius: 5px; margin: 15px 0; font-weight: bold;">
                    ✅ {{ session('message') }}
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
                <a href="{{ route('chemin_gestion_visiteurs')}}" title="Gestion des visiteurs" class="active">Gestion des visiteurs</a>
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

@section('contenu1')
    <div id="contenu">
        <h2>Gestion des Visiteurs</h2>
        <p>Liste des visiteurs enregistrés dans le système</p>
        
        <!-- Actions principales -->
        <div class="actions-principales">
            <a href="{{ route('chemin_ajouter_visiteur') }}" class="btn btn-success">
                ➕ Ajouter un visiteur
            </a>
            
            <a href="{{ route('chemin_generer_etat_visiteurs') }}" class="btn btn-primary">
                📊 Générer un état
            </a>
        </div>
        
        @if(isset($visiteurs) && count($visiteurs) > 0)
            <div class="table-container">
                <table class="table-visiteurs">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Login</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($visiteurs as $v)
                            <tr>
                                <td>{{ $v['id'] }}</td>
                               <td>
<a href="{{ route('chemin_voir_visiteur', $v['id']) }}">
{{ $v['nom'] }}
</a>
</td>
                                <td>{{ $v['prenom'] }}</td>
                                <td>{{ $v['login'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="no-data">
                <p>Aucun visiteur trouvé dans le système.</p>
            </div>
        @endif