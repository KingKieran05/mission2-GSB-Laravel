@extends ('modeles/visiteur')

@section('menu')
    <div id="menuGauche">
        <div id="infosUtil"></div>  
        <ul id="menuList">
            <li>
                <strong>{{ $visiteur['nom'] . ' ' . $visiteur['prenom'] }} (Gestionnaire)</strong>
            </li>
            <li>
                <a href="{{ route('chemin_gestion_visiteurs') }}">← Retour gestion</a>
            </li>
            <li>
                <a href="{{ route('chemin_deconnexion') }}">Déconnexion</a>
            </li>
        </ul>
    </div>
@endsection          

@section('contenu1')
    <div id="contenu">
        <h2>Gestion des Visiteurs</h2>
        
        <!-- Points 2: Liens d'ajout et génération d'état -->
        <div style="margin: 20px 0; padding: 10px; background: #f0f0f0;">
            <a href="{{ route('chemin_ajouter_visiteur') }}" style="margin-right: 10px; padding: 8px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 4px;">
                ➕ Ajouter un visiteur
            </a>
            <a href="{{ route('chemin_generer_pdf') }}" style="padding: 8px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 4px;">
                📄 Générer PDF
            </a>
        </div>

        <!-- Point 2: Liste des visiteurs (nom et prénom) -->
        @if(isset($visiteurs) && count($visiteurs) > 0)
            <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Nom</th>
                        <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Prénom</th>
                        <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($visiteurs as $v)
                        <tr>
                            <td style="border: 1px solid #ddd; padding: 10px;">{{ $v['nom'] }}</td>
                            <td style="border: 1px solid #ddd; padding: 10px;">{{ $v['prenom'] }}</td>
                            <td style="border: 1px solid #ddd; padding: 10px;">
                                <!-- Point 3: Sélectionner un visiteur -->
                                <a href="{{ route('chemin_modifier_visiteur', ['id' => $v['id']]) }}" 
                                   style="padding: 5px 10px; background: #ffc107; color: #212529; text-decoration: none; border-radius: 3px;">
                                    ✏️ Modifier
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Aucun visiteur trouvé.</p>
        @endif
    </div>
@endsection