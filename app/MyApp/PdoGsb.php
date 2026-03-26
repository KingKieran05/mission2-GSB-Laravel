<?php
namespace App\MyApp;
use PDO;
use Exception;
use Illuminate\Support\Facades\Config;
class PdoGsb{
        private static $serveur;
        private static $bdd;
        private static $user;
        private static $mdp;
        private  $monPdo;
	
/**
 * crée l'instance de PDO qui sera sollicitée
 * pour toutes les méthodes de la classe
 */				
	public function __construct(){
        
        self::$serveur='mysql:host=' . Config::get('database.connections.mysql.host');
        self::$bdd='dbname=' . Config::get('database.connections.mysql.database');
        self::$user=Config::get('database.connections.mysql.username') ;
        self::$mdp=Config::get('database.connections.mysql.password');	  
        $this->monPdo = new PDO(self::$serveur.';'.self::$bdd, self::$user, self::$mdp); 
  		$this->monPdo->query("SET CHARACTER SET utf8");
	}
	public function _destruct(){
		$this->monPdo =null;
	}
	

/**
 * Retourne les informations d'un visiteur
 
 * @param $login 
 * @param $mdp
 * @return l'id, le nom et le prénom sous la forme d'un tableau associatif 
*/
	public function getInfosVisiteur($login, $mdp){
		$req = "select visiteur.id as id, visiteur.nom as nom, visiteur.prenom as prenom, 
				'visiteur' as role from visiteur 
        		where visiteur.login='" . $login . "' and visiteur.mdp='" . $mdp ."'";
    	$rs = $this->monPdo->query($req);
		$ligne = $rs->fetch();

		return $ligne;
	}
	public function getInfosGestionnaire($login, $mdp){
		$req = "select gestionnaire.id as id, gestionnaire.nom as nom, gestionnaire.prenom as prenom, 
				gestionnaire.login as login, 'gestionnaire' as role from gestionnaire 
		        where gestionnaire.login='" . $login . "' and gestionnaire.mdp='" . $mdp ."'";
    	$rs = $this->monPdo->query($req);
		$ligne = $rs->fetch();

		return $ligne;

	
	}

		// Simulation du rôle gestionnaire pour certains utilisateurs
		// En production, ceci devrait être géré par une table ou colonne dédiée
		
/**
 * Retourne les informations d'un gestionnaire
 
 * @param $login 
 * @param $mdp
 * @return l'id, le nom, le prénom et le rôle gestionnaire sous la forme d'un tableau associatif 
*/




/**
 * Retourne sous forme d'un tableau associatif toutes les lignes de frais au forfait
 * concernées par les deux arguments
 
 * @param $idVisiteur 
 * @param $mois sous la forme aaaamm
 * @return l'id, le libelle et la quantité sous la forme d'un tableau associatif 
*/
	public function getLesFraisForfait($idVisiteur, $mois){
		$req = "select fraisforfait.id as idfrais, fraisforfait.libelle as libelle, 
		lignefraisforfait.quantite as quantite from lignefraisforfait inner join fraisforfait 
		on fraisforfait.id = lignefraisforfait.idfraisforfait
		where lignefraisforfait.idvisiteur ='$idVisiteur' and lignefraisforfait.mois='$mois' 
		order by lignefraisforfait.idfraisforfait";	
		$res = $this->monPdo->query($req);
		$lesLignes = $res->fetchAll();
		return $lesLignes; 
	}
/**
 * Retourne tous les id de la table FraisForfait
 
 * @return un tableau associatif 
*/
	public function getLesIdFrais(){
		$req = "select fraisforfait.id as idfrais from fraisforfait order by fraisforfait.id";
		$res = $this->monPdo->query($req);
		$lesLignes = $res->fetchAll();
		return $lesLignes;
	}
/**
 * Met à jour la table ligneFraisForfait
 
 * Met à jour la table ligneFraisForfait pour un visiteur et
 * un mois donné en enregistrant les nouveaux montants
 
 * @param $idVisiteur 
 * @param $mois sous la forme aaaamm
 * @param $lesFrais tableau associatif de clé idFrais et de valeur la quantité pour ce frais
 * @return un tableau associatif 
*/
	public function majFraisForfait($idVisiteur, $mois, $lesFrais){
		$lesCles = array_keys($lesFrais);
		foreach($lesCles as $unIdFrais){
			$qte = $lesFrais[$unIdFrais];
			$req = "update lignefraisforfait set lignefraisforfait.quantite = $qte
			where lignefraisforfait.idvisiteur = '$idVisiteur' and lignefraisforfait.mois = '$mois'
			and lignefraisforfait.idfraisforfait = '$unIdFrais'";
			$this->monPdo->exec($req);
		}
		
	}

/**
 * Teste si un visiteur possède une fiche de frais pour le mois passé en argument
 
 * @param $idVisiteur 
 * @param $mois sous la forme aaaamm
 * @return vrai ou faux 
*/	
	public function estPremierFraisMois($idVisiteur,$mois)
	{
		$ok = false;
		$req = "select count(*) as nblignesfrais from fichefrais 
		where fichefrais.mois = '$mois' and fichefrais.idvisiteur = '$idVisiteur'";
		$res = $this->monPdo->query($req);
		$laLigne = $res->fetch();
		if($laLigne['nblignesfrais'] == 0){
			$ok = true;
		}
		return $ok;
	}
/**
 * Retourne le dernier mois en cours d'un visiteur
 
 * @param $idVisiteur 
 * @return le mois sous la forme aaaamm
*/	
	public function dernierMoisSaisi($idVisiteur){
		$req = "select max(mois) as dernierMois from fichefrais where fichefrais.idvisiteur = '$idVisiteur'";
		$res = $this->monPdo->query($req);
		$laLigne = $res->fetch();
		$dernierMois = $laLigne['dernierMois'];
		return $dernierMois;
	}
	
/**
 * Crée une nouvelle fiche de frais et les lignes de frais au forfait pour un visiteur et un mois donnés
 
 * récupère le dernier mois en cours de traitement, met à 'CL' son champs idEtat, crée une nouvelle fiche de frais
 * avec un idEtat à 'CR' et crée les lignes de frais forfait de quantités nulles 
 * @param $idVisiteur 
 * @param $mois sous la forme aaaamm
*/
	public function creeNouvellesLignesFrais($idVisiteur,$mois){
		$dernierMois = $this->dernierMoisSaisi($idVisiteur);
		$laDerniereFiche = $this->getLesInfosFicheFrais($idVisiteur,$dernierMois);
		if($laDerniereFiche['idEtat']=='CR'){
				$this->majEtatFicheFrais($idVisiteur, $dernierMois,'CL');
				
		}
		$req = "insert into fichefrais(idvisiteur,mois,nbJustificatifs,montantValide,dateModif,idEtat) 
		values('$idVisiteur','$mois',0,0,now(),'CR')";
		$this->monPdo->exec($req);
		$lesIdFrais = $this->getLesIdFrais();
		foreach($lesIdFrais as $uneLigneIdFrais){
			$unIdFrais = $uneLigneIdFrais['idfrais'];
			$req = "insert into lignefraisforfait(idvisiteur,mois,idFraisForfait,quantite) 
			values('$idVisiteur','$mois','$unIdFrais',0)";
			$this->monPdo->exec($req);
		 }
	}


/**
 * Retourne les mois pour lesquel un visiteur a une fiche de frais
 
 * @param $idVisiteur 
 * @return un tableau associatif de clé un mois -aaaamm- et de valeurs l'année et le mois correspondant 
*/
	public function getLesMoisDisponibles($idVisiteur){
		$req = "select fichefrais.mois as mois from  fichefrais where fichefrais.idvisiteur ='$idVisiteur' 
		order by fichefrais.mois desc ";
		$res = $this->monPdo->query($req);
		$lesMois =array();
		$laLigne = $res->fetch();
		while($laLigne != null)	{
			$mois = $laLigne['mois'];
			$numAnnee =substr( $mois,0,4);
			$numMois =substr( $mois,4,2);
			$lesMois["$mois"]=array(
		     "mois"=>"$mois",
		    "numAnnee"  => "$numAnnee",
			"numMois"  => "$numMois"
             );
			$laLigne = $res->fetch(); 		
		}
		return $lesMois;
	}
/**
 * Retourne les informations d'une fiche de frais d'un visiteur pour un mois donné
 
 * @param $idVisiteur 
 * @param $mois sous la forme aaaamm
 * @return un tableau avec des champs de jointure entre une fiche de frais et la ligne d'état 
*/	
	public function getLesInfosFicheFrais($idVisiteur,$mois){
		$req = "select fichefrais.idEtat as idEtat, fichefrais.dateModif as dateModif, fichefrais.nbJustificatifs as nbJustificatifs, 
			fichefrais.montantValide as montantValide, etat.libelle as libEtat from  fichefrais inner join etat on fichefrais.idEtat = etat.id 
			where fichefrais.idvisiteur ='$idVisiteur' and fichefrais.mois = '$mois'";
		$res = $this->monPdo->query($req);
		$laLigne = $res->fetch();
		return $laLigne;
	}
/**
 * Modifie l'état et la date de modification d'une fiche de frais
 
 * Modifie le champ idEtat et met la date de modif à aujourd'hui
 * @param $idVisiteur 
 * @param $mois sous la forme aaaamm
 */
 
	public function majEtatFicheFrais($idVisiteur,$mois,$etat){
		$req = "update ficheFrais set idEtat = '$etat', dateModif = now() 
		where fichefrais.idvisiteur ='$idVisiteur' and fichefrais.mois = '$mois'";
		$this->monPdo->exec($req);
	}

/**
 * Retourne la liste de tous les visiteurs
 * 
 * @return un tableau associatif contenant tous les visiteurs
 */
	public function getLesVisiteurs(){
		$req = "select id, nom, prenom, login, adresse, cp, ville, dateEmbauche from visiteur order by id desc";
		$res = $this->monPdo->query($req);
		$lesVisiteurs = $res->fetchAll();
		return $lesVisiteurs;
	}

/**
 * Retourne les informations détaillées d'un visiteur
 * 
 * @param $idVisiteur l'id du visiteur
 * @return un tableau associatif contenant les informations du visiteur
 */
	public function getVisiteur($idVisiteur){
		$req = "select id, nom, prenom, login, adresse, cp, ville, dateEmbauche from visiteur where id = '$idVisiteur'";
		$res = $this->monPdo->query($req);
		$visiteur = $res->fetch();
		return $visiteur;
	}

/**
 * Retourne l'historique des frais d'un visiteur
 * 
 * @param $idVisiteur l'id du visiteur
 * @return un tableau associatif contenant l'historique des frais
 */
	public function getFraisVisiteur($idVisiteur){
		$req = "select fichefrais.mois as mois, fichefrais.montantValide as montantValide, 
				fichefrais.dateModif as dateModif, fichefrais.idEtat as idEtat, etat.libelle as libEtat
				from fichefrais 
				inner join etat on fichefrais.idEtat = etat.id 
				where fichefrais.idvisiteur = '$idVisiteur' 
				order by fichefrais.mois desc";
		$res = $this->monPdo->query($req);
		$lesFrais = $res->fetchAll();
		return $lesFrais;
	}

/**
 * Modifie le statut d'un visiteur
 * 
 * @param $idVisiteur l'id du visiteur
 * @param $statut le nouveau statut
 */
	public function modifierStatutVisiteur($idVisiteur, $statut){
		// Note: Cette méthode nécessite d'ajouter une colonne 'statut' dans la table visiteur
		// Pour l'instant, nous simulons avec un commentaire
		// $req = "update visiteur set statut = '$statut' where id = '$idVisiteur'";
		// $this->monPdo->exec($req);
		
		// Version temporaire sans modification de la BDD
		// On pourrait stocker le statut dans une table séparée ou l'ajouter plus tard
	}

/**
 * Retourne les frais en attente de validation
 * 
 * @return un tableau associatif contenant les frais en attente
 */
	public function getFraisEnAttente(){
		$req = "select fichefrais.idvisiteur as idvisiteur, visiteur.nom as nom, visiteur.prenom as prenom,
				fichefrais.mois as mois, fichefrais.montantValide as montantValide, fichefrais.dateModif as dateModif
				from fichefrais 
				inner join visiteur on fichefrais.idvisiteur = visiteur.id
				where fichefrais.idEtat = 'CR' 
				order by fichefrais.dateModif desc";
		$res = $this->monPdo->query($req);
		$lesFrais = $res->fetchAll();
		return $lesFrais;
	}

/**
 * Retourne l'état des paiements
 * 
 * @return un tableau associatif contenant l'état des paiements
 */
	public function getEtatPaiements(){
		$req = "select fichefrais.idvisiteur as idvisiteur, visiteur.nom as nom, visiteur.prenom as prenom,
				fichefrais.mois as mois, fichefrais.montantValide as montantValide, 
				etat.libelle as statut, fichefrais.dateModif as dateModif
				from fichefrais 
				inner join visiteur on fichefrais.idvisiteur = visiteur.id
				inner join etat on fichefrais.idEtat = etat.id
				where fichefrais.idEtat in ('VA', 'RB')
				order by fichefrais.dateModif desc";
		$res = $this->monPdo->query($req);
		$lesPaiements = $res->fetchAll();
		return $lesPaiements;
	}

/**
 * Retourne des statistiques générales
 * 
 * @return un tableau associatif contenant les statistiques
 */

/**
 * Ajoute un nouveau visiteur dans la base de données
 * 
 * @param $donnees tableau associatif contenant les données du visiteur
 */
	public function ajouterVisiteur($donnees){
		$req = "INSERT INTO visiteur (id, nom, prenom, login, mdp, adresse, cp, ville, dateEmbauche) 
				VALUES ('{$donnees['id']}', '{$donnees['nom']}', '{$donnees['prenom']}', '{$donnees['login']}', 
				'{$donnees['mdp']}', '{$donnees['adresse']}', '{$donnees['cp']}', 
				'{$donnees['ville']}', '{$donnees['dateEmbauche']}')";
		$this->monPdo->exec($req);
	}
		
		// $req = "INSERT INTO visiteur (id, nom, prenom, login, mdp, adresse, cp, ville, dateEmbauche)
		// values ('" . $donnees['id'] . "', '" . $donnees['nom'] . "', '" . $donnees['prenom'] . "', '" . $donnees['login'] . "',
		//  '" . $donnees['mdp'] . "', '" . $donnees['adresse'] . "', '" . $donnees['cp'] . "',
		//   '" . $donnees['ville'] . "', '" . $donnees['dateEmbauche'] . "')";
		
	

/**
 * Modifie un visiteur existant
 * 
 * @param $donnees tableau associatif contenant les données du visiteur
 */
	public function modifierVisiteur($donnees){
		$req = "update visiteur set 
				nom = '" . $donnees['nom'] . "', 
				prenom = '" . $donnees['prenom'] . "', 
				login = '" . $donnees['login'] . "', 
				adresse = '" . $donnees['adresse'] . "', 
				cp = '" . $donnees['cp'] . "', 
				ville = '" . $donnees['ville'] . "', 
				dateEmbauche = '" . $donnees['dateEmbauche'] . "' 
				where id = " . $donnees['id'];
		$this->monPdo->exec($req);
	}

/**
 * Retourne les visiteurs triés par date d'embauche
 * 
 * @return un tableau associatif contenant les visiteurs triés
 */
	public function getVisiteursTriesParDate(){
		$req = "select id, nom, prenom, login, adresse, cp, ville, dateEmbauche 
				from visiteur 
				order by dateEmbauche ASC, nom ASC, prenom ASC";
		$res = $this->monPdo->query($req);
		$lesVisiteurs = $res->fetch();
		return $lesVisiteurs;
	}
	public function getVisiteursMaxid(){
		$req = "select max(id)
				from visiteur 
                WHERE id LIKE 'z%'";
		$res = $this->monPdo->query($req);
		$lesVisiteurs = $res->fetch();
		return $lesVisiteurs;
	}
	public function getLesVisiteursTries()
{
    $req = "SELECT * FROM visiteur ORDER BY dateEmbauche ASC";
    $res = $this->monPdo->query($req);
    return $res->fetchAll();
}
}
