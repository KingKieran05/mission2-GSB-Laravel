@extends ('modeles/visiteur')
    @section('menu')
            <!-- Division pour le sommaire -->
        <div id="menuGauche">
            <div id="infosUtil">
                  
             </div>  
               <ul id="menuList">
                   <li>
                    <strong>Bonjour {{ $Gestionnaire['nom'] . ' ' . $Gestionnaire['prenom'] }}</strong>
                   </li>
                   <li>
                <a href="{{ route('chemin_gestion_visiteurs') }}" title="Gestion des visiteurs">
                    Gestion des visiteurs
                </a>
            </li>

            <li>
                <a href="{{ route('chemin_ajouter_visiteur') }}" title="Ajouter un visiteur">Ajouter un visiteur</a>
            </li>

            <li>
                <a href="{{ route('chemin_generer_etat_visiteurs') }}" title="Générer un état">Générer un état</a>
            </li>

            <li>
                <a href="{{ route('chemin_deconnexion') }}" title="Se déconnecter">Déconnexion</a>
            </li>
        </ul>
    </div>
@endsection

