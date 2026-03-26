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

<h2>Etat des visiteurs</h2>

Date : {{$dateGeneration}}

<br><br>

Nombre total visiteurs : {{$totalVisiteurs}}

<table border="1">

<tr>
<th>ID</th>
<th>Nom</th>
<th>Prénom</th>
<th>Ville</th>
</tr>

@foreach($visiteurs as $visiteur)

<tr>
<td>{{$visiteur['id']}}</td>
<td>{{$visiteur['nom']}}</td>
<td>{{$visiteur['prenom']}}</td>
<td>{{$visiteur['ville']}}</td>
</tr>

@endforeach

</table>

@endsection
        
        <!-- Liste détaillée des visiteurs -->
        <div class="liste-etat">
            <h3>Liste complète des visiteurs</h3>
            @if(isset($visiteurs) && count($visiteurs) > 0)
                <table class="table-etat" id="tableVisiteurs">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Login</th>
                            <th>Ville</th>
                            <th>Date embauche</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($visiteurs as $index => $v)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $v['nom'] }}</td>
                                <td>{{ $v['prenom'] }}</td>
                                <td>{{ $v['login'] }}</td>
                                <td>{{ $v['ville'] ?? 'N/A' }}</td>
                                <td>{{ date('d/m/Y', strtotime($v['dateEmbauche'])) ?? 'N/A' }}</td>
                                <td>
                                    <span class="statut {{ $v['statut'] ?? 'actif' }}">
                                        {{ ucfirst($v['statut'] ?? 'actif') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="no-data">
                    <p>Aucun visiteur trouvé dans le système.</p>
                </div>
            @endif
        </div>
        
        <!-- Informations sur le rapport -->
        <div class="info-rapport">
            <h3>Informations sur le rapport</h3>
            <ul>
                <li><strong>Date de génération :</strong> {{ $dateGeneration }}</li>
                <li><strong>Généré par :</strong> {{ $visiteur['nom'] . ' ' . $visiteur['prenom'] }} (Gestionnaire)</li>
                <li><strong>Nombre total d'enregistrements :</strong> {{ $totalVisiteurs }}</li>
                <li><strong>Source :</strong> Base de données GSB - Système de gestion</li>
            </ul>
        </div>
    </div>

    <script>
        function exporterCSV() {
            const table = document.getElementById('tableVisiteurs');
            const rows = Array.from(table.rows);
            
            let csvContent = '';
            rows.forEach(row => {
                const cells = Array.from(row.cells);
                const rowData = cells.map(cell => {
                    // Nettoyer le contenu des cellules (enlever HTML)
                    return '"' + cell.textContent.trim().replace(/"/g, '""') + '"';
                });
                csvContent += rowData.join(',') + '\n';
            });
            
            // Créer et télécharger le fichier
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'etat_visiteurs_' + new Date().toISOString().slice(0,10) + '.csv');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script>