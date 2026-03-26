<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifierGestionnaire
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifier si l'utilisateur gestionnaire est connecté
        if (!session('Gestionnaire')) {
            return redirect()->route('chemin_connexion')
                ->with('erreur', 'Vous devez être connecté comme gestionnaire pour accéder à cette page.');
        }

        // Vérifier si c'est bien un gestionnaire
        $gestionnaire = session('Gestionnaire');
        if (!is_array($gestionnaire)) {
            $erreurs = [];
            $erreurs[] = "Erreur de session gestionnaire";
            return view('connexion')->with('erreurs', $erreurs);
        }
        
        // Pour debug, on accepte tout gestionnaire connecté
        // Plus tard on pourra remettre la vérification stricte du role
        
        return $next($request);
    }
}