@extends ('modeles/visiteur')

@section('menu')
    <div id="menuGauche">
        <div id="infosUtil"></div>  
        <ul id="menuList">
            <li>
                <strong>{{ $visiteur['nom'] . ' ' . $visiteur['prenom'] }} (Gestionnaire)</strong>
            </li>
            <li>
                <a href="{{ route('chemin_gestion_visiteurs') }}">← Retour liste</a>
            </li>
            <li>
                <a href="{{ route('chemin_deconnexion') }}">Déconnexion</a>
            </li>
        </ul>
    </div>
@endsection          

@section('contenu1')
    <div id="contenu">
        <h2>Modifier un Visiteur</h2>
        
        @if(session('message'))
            <div style="padding: 10px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px; margin: 10px 0;">
                {{ session('message') }}
            </div>
        @endif

        @if($errors->any())
            <div style="padding: 10px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px; margin: 10px 0;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Point 4: Formulaire avec les informations du visiteur -->
        @if(isset($visiteurDetails))
            <form method="post" action="{{ route('chemin_sauvegarder_modification') }}" style="max-width: 600px;">
                {{ csrf_field() }}
                <input type="hidden" name="id" value="{{ $visiteurDetails['id'] }}">
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Nom :</label>
                    <input type="text" name="nom" value="{{ old('nom', $visiteurDetails['nom']) }}" 
                           style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Prénom :</label>
                    <input type="text" name="prenom" value="{{ old('prenom', $visiteurDetails['prenom']) }}" 
                           style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Login :</label>
                    <input type="text" name="login" value="{{ old('login', $visiteurDetails['login']) }}" 
                           style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Adresse :</label>
                    <input type="text" name="adresse" value="{{ old('adresse', $visiteurDetails['adresse']) }}" 
                           style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Code Postal :</label>
                    <input type="text" name="cp" value="{{ old('cp', $visiteurDetails['cp']) }}" 
                           style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Ville :</label>
                    <input type="text" name="ville" value="{{ old('ville', $visiteurDetails['ville']) }}" 
                           style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Date d'embauche :</label>
                    <input type="date" name="dateEmbauche" value="{{ old('dateEmbauche', $visiteurDetails['dateEmbauche']) }}" 
                           style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                
                <!-- Points 5-6: Modifier et enregistrer -->
                <div style="margin-top: 20px;">
                    <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
                        💾 Enregistrer les modifications
                    </button>
                    <a href="{{ route('chemin_gestion_visiteurs') }}" 
                       style="padding: 10px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px;">
                        Annuler
                    </a>
                </div>
            </form>
        @else
            <p>Visiteur non trouvé.</p>
            <a href="{{ route('chemin_gestion_visiteurs') }}">Retour à la liste</a>
        @endif
    </div>
@endsection