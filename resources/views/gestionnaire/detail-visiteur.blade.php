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
                <strong>{{ $visiteur['nom'] . ' ' . $visiteur['prenom'] }} (Gestionnaire)</strong>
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

@section('contenu1')
    <div id="contenu">
        <h2>Détail du Visiteur</h2>
        
        @if(isset($visiteurDetails))
            <div class="detail-container">
                <!-- Informations personnelles -->
                <div class="section">
                    <h3>Informations personnelles</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <strong>ID :</strong> {{ $visiteurDetails['id'] }}
                        </div>
                        <div class="info-item">
                            <strong>Nom :</strong> {{ $visiteurDetails['nom'] }}
                        </div>
                        <div class="info-item">
                            <strong>Prénom :</strong> {{ $visiteurDetails['prenom'] }}
                        </div>
                        <div class="info-item">
                            <strong>Login :</strong> {{ $visiteurDetails['login'] }}
                        </div>
                        <div class="info-item">
                            <strong>Adresse :</strong> {{ $visiteurDetails['adresse'] ?? 'Non renseignée' }}
                        </div>
                        <div class="info-item">
                            <strong>Code Postal :</strong> {{ $visiteurDetails['cp'] ?? 'Non renseigné' }}
                        </div>
                        <div class="info-item">
                            <strong>Ville :</strong> {{ $visiteurDetails['ville'] ?? 'Non renseignée' }}
                        </div>
                        <div class="info-item">
                            <strong>Date d'embauche :</strong> {{ $visiteurDetails['dateEmbauche'] ?? 'Non renseignée' }}
                        </div>
                        <div class="info-item">
                            <strong>Statut :</strong> 
                            <span class="statut {{ $visiteurDetails['statut'] ?? 'actif' }}">
                                {{ ucfirst($visiteurDetails['statut'] ?? 'actif') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Historique des frais -->
                <div class="section">
                    <h3>Historique des frais</h3>
                    @if(isset($fraisVisiteur) && count($fraisVisiteur) > 0)
                        <table class="table-frais">
                            <thead>
                                <tr>
                                    <th>Mois</th>
                                    <th>Montant total</th>
                                    <th>Statut</th>
                                    <th>Date modification</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fraisVisiteur as $frais)
                                    <tr>
                                        <td>{{ $frais['mois'] }}</td>
                                        <td>{{ number_format($frais['montantValide'] ?? 0, 2) }} €</td>
                                        <td>
                                            <span class="etat {{ $frais['idEtat'] ?? '' }}">
                                                {{ $frais['libEtat'] ?? 'En cours' }}
                                            </span>
                                        </td>
                                        <td>{{ $frais['dateModif'] ?? 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p>Aucun frais enregistré pour ce visiteur.</p>
                    @endif
                </div>

                <!-- Actions -->
                <div class="section">
                    <h3>Actions</h3>
                    <div class="actions-container">
                        <form method="post" action="{{ route('chemin_modifier_statut_visiteur') }}">
                            {{ csrf_field() }}
                            <input type="hidden" name="idVisiteur" value="{{ $visiteurDetails['id'] }}">
                            <label for="statut">Modifier le statut :</label>
                            <select name="statut" id="statut">
                                <option value="actif" {{ ($visiteurDetails['statut'] ?? 'actif') == 'actif' ? 'selected' : '' }}>Actif</option>
                                <option value="inactif" {{ ($visiteurDetails['statut'] ?? 'actif') == 'inactif' ? 'selected' : '' }}>Inactif</option>
                                <option value="suspendu" {{ ($visiteurDetails['statut'] ?? 'actif') == 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                            </select>
                            <input type="submit" value="Modifier" class="btn btn-primary">
                        </form>
                    </div>
                </div>
            </div>
            <div class="section">
    <h3>Modifier les informations du visiteur</h3>

    <form method="post" action="{{ route('chemin_modifier_visiteur') }}">
        {{ csrf_field() }}

        <input type="hidden" name="id" value="{{ $visiteurDetails['id'] }}">

        Nom :
        <input type="text" name="nom" value="{{ $visiteurDetails['nom'] }}"><br>

        Prénom :
        <input type="text" name="prenom" value="{{ $visiteurDetails['prenom'] }}"><br>

        Ville :
        <input type="text" name="ville" value="{{ $visiteurDetails['ville'] }}"><br>

        <input type="submit" value="Modifier les informations">
    </form>
</div>
        @else
            <div class="no-data">
                <p>Aucune information trouvée pour ce visiteur.</p>
                <a href="{{ route('chemin_gestion_visiteurs') }}" class="btn btn-secondary">Retour à la liste</a>
            </div>
        @endif
    </div>
@endsection