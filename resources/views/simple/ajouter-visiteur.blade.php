@extends ('sommaireGestionnaire')
       

@section('contenu1')
    <div id="contenu">
        <h2>Ajouter un Visiteur</h2>
        
        @if(session('message'))
            <div style="padding: 10px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px; margin: 10px 0;">
                {{ session('message') }}
            </div>
        @endif

        @if(session('nouveauVisiteur'))
            <div style="padding: 15px; background: #d1ecf1; color: #0c5460; border: 1px solid #b6d4da; border-radius: 4px; margin: 10px 0;">
                <h4>Visiteur créé avec succès !</h4>
                <p><strong>Login généré :</strong> {{ session('nouveauVisiteur')['login'] }}</p>
                <p><strong>Mot de passe généré :</strong> {{ session('nouveauVisiteur')['mdp'] }}</p>
                <p><em>Notez bien ces informations car elles ne seront plus affichées.</em></p>
            </div>
        @endif

        @if($errors->any())
            <div style="padding: 10px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px; margin: 10px 0;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Points 8-9: Formulaire de saisie (sans mot de passe) -->
        <h2>Ajouter un visiteur</h2>

<p>ID généré : {{ $newid }}</p>

<form method="post" action="{{ route('chemin_sauvegarder_visiteur') }}">

{{ csrf_field() }}

<input type="hidden" name="newid" value="{{ $newid }}">

<label>Nom *</label>
<input type="text" name="nom">

<label>Prénom *</label>
<input type="text" name="prenom">
             <label>Adresse *</label>
            <input type="text" name="adresse">
             <label>Code Postal *</label>
            <input type="text" name="cp">
             <label>Ville *</label>
            <input type="text" name="ville">
             <label>Date d'embauche *</label>
            <input type="date" name="dateEmbauche" value="{{ date('Y-m-d') }}">
            
            <div style="padding: 10px; background: #e7f3ff; border: 1px solid #b3d7ff; border-radius: 4px; margin: 15px 0;">
                <p><strong>Note :</strong> Le login et le mot de passe seront générés automatiquement par le système.</p>
            </div>
            
            <!-- Point 10: Le système génère login et mot de passe -->
            <div style="margin-top: 20px;">
                <button type="submit" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
                    ➕ Créer le visiteur
                </button>
                <a href="{{ route('chemin_gestion_visiteurs') }}" 
                   style="padding: 10px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px;">
                    Annuler
                </a>
            </div>
        </form>
    </div>
@endsection