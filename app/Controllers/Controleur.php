<?php
//acces au controller parent pour l heritage
namespace App\Controllers;
use CodeIgniter\Controller;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Processor\PsrLogMessageProcessor;

//=========================================================================================
//définition d'une classe Controleur (meme nom que votre fichier Controleur.php)
//héritée de Controller et permettant d'utiliser les raccoucis et fonctions de CodeIgniter
//  Attention vos Fichiers et Classes Controleur et Modele doit commencer par une Majuscule
//  et suivre par des minuscules
//=========================================================================================

class Controleur extends BaseController {


//=====================================================================
//Fonction index correspondant au Controleur frontal (ou index.php) en MVC libre
//=====================================================================
public function index(){

		if (isset($_POST["libelle"])) {
			$this->updateFraisHorsForfait();
		}
		else if (isset($_POST["quantite0"])) {
			$this->updateFraisForfait();
		}
		else if (isset($_POST["SelectionMois"])) {
			$this->consultationMois();
		}
		else if(isset($_GET['action'])&&($_GET['action']=="renseignement")){
			$this->renseignement();
		}
		else if (isset($_GET['action'])&&($_GET['action']=="consultation")){
			$this->consultation();
		}
		else if (isset($_POST['ide'])){
			$this->testConnexion();
		}
		else {
			$this->accueil();
		}
}

public function updateFraisHorsForfait() {
	$Modele = new \App\Models\Modele();
	session_start();
	$visiteurId = $_SESSION["idVisiteur"];
	$mois = date("Ym");

	$logger = new Logger('Modification');
	$logger->pushHandler(new StreamHandler('./tmp/Information.log', Logger::ALERT));
	$logger->pushProcessor(new PsrLogMessageProcessor());

	$logger->alert('{Utilisateur} a modifié Frais Hors Forfait.', ['Utilisateur' => $_SESSION["idVisiteur"]]);

	$Modele->getValuesLigneFraisHorsForfait($visiteurId, $mois, $_POST["libelle"], $_POST["date"], $_POST["montant"]);
	$this->renseignement();
}

public function updateFraisForfait() {
	$Modele = new \App\Models\Modele();
	session_start();
	$visiteurId = $_SESSION["idVisiteur"];
	$mois = date("Ym");

	$logger = new Logger('Modification');
	$logger->pushHandler(new StreamHandler('./tmp/Information.log', Logger::ALERT));
	$logger->pushProcessor(new PsrLogMessageProcessor());

	$logger->alert('{Utilisateur} a modifié Frais Forfait.', ['Utilisateur' => $_SESSION["idVisiteur"]]);

	$Modele->updateQuantiteFrais($_POST['quantite0'], $visiteurId, $mois, "ETP");
	$Modele->updateQuantiteFrais($_POST['quantite1'], $visiteurId, $mois, "KM");
	$Modele->updateQuantiteFrais($_POST['quantite2'], $visiteurId, $mois, "NUI");
	$Modele->updateQuantiteFrais($_POST['quantite3'], $visiteurId, $mois, "REP");

	$this->renseignement();
}

public function consultationMois() {
	$Modele = new \App\Models\Modele();
	session_start();
	$visiteurId = $_SESSION["idVisiteur"];
	$mois = $_POST["SelectionMois"];
	$mois=str_replace("-","",$mois);

	$logger = new Logger('Information');
	$logger->pushHandler(new StreamHandler('./tmp/Information.log', Logger::INFO));
	$logger->pushProcessor(new PsrLogMessageProcessor());

	$logger->notice('{Utilisateur} a séléctionné un mois dans Consultation.', ['Utilisateur' => $_SESSION["idVisiteur"]]);

	$resultatHF = $Modele->getVisiteHorsForfaitMois($visiteurId, $mois);
	$resultatFF = $Modele->getVisiteFraisForfaitMois($visiteurId, $mois);
	$data["resultatHF"]=$resultatHF;
	$data["resultatFF"]=$resultatFF;
	echo view('vueConsultation-Frais', $data);
}

//======================================================
// Code du controleur simple (ex fichier Controleur.php)
//======================================================

// Action 1 : Affiche la liste de tous les billets du blog
public function accueil() {
	if (session_start()) {

		if (isset($_SESSION['token']) AND isset($_POST['token']) AND !empty($_SESSION['token']) AND !empty($_POST['token'])) {
			if ($_SESSION['token'] == $_POST['token']) {
				session_destroy();
				echo view('vueConnexion');
			}
		}
		else {
			echo "Erreur de vérification";
		}
	}
}

public function renseignement() {
    $Modele = new \App\Models\Modele();

    // get everything
    $donnees = $Modele->getFraisForfaitAll();

    if (!empty($donnees)) {
        $data["donneesStatToLoad"] = $donnees;
        echo view('vueRenseignement-Visiteur', $data);
    } else {
        echo view('vueRenseignement-Visiteur');
    }
}

public function consultation() {
	$Modele = new \App\Models\Modele();
	session_start();
	$visiteurId = $_SESSION["idVisiteur"];

	$resultatHF = $Modele->getVisiteHorsForfait($visiteurId);
	$resultatFF = $Modele->getVisiteFraisForfait($visiteurId);
	$data["resultatHF"]=$resultatHF;
	$data["resultatFF"]=$resultatFF;
	echo view('vueConsultation-Frais', $data);
}

public function testConnexion() {
		$Modele = new \App\Models\Modele();
		
		$donnees = $Modele->getLoginAndMDP($_POST["ide"], $_POST["passwd"]);

		$logger = new Logger('Connexion');
		$logger->pushHandler(new StreamHandler('./tmp/Connexions.log', Logger::NOTICE));
		$logger->pushProcessor(new PsrLogMessageProcessor());
		
		session_start();
		if (!isset($_SESSION["errorsAmount"])) {
			$_SESSION["errorsAmount"] = 0;
		}

		if (isset($donnees[0]->id)) {
			$_SESSION["idVisiteur"] = htmlspecialchars($donnees[0]->id);
			$visiteurId = htmlspecialchars($donnees[0]->id);

			$resultatHF = $Modele->getVisiteHorsForfait($visiteurId);
			$resultatFF = $Modele->getVisiteFraisForfait($visiteurId);
			$data["resultatHF"]=$resultatHF;
			$data["resultatFF"]=$resultatFF;

			$logger->error('{utilisateur} s\'est connecté avec succès', ['utilisateur' => $visiteurId]);

			echo view('vueConsultation-Frais', $data);
		} else {
			$_SESSION["errorsAmount"] += 1;
			if ($_SESSION["errorsAmount"] >= 5) {
				$logger->critical('Probabilité de Brute Force. Erreur: {errors}', ['errors' => $_SESSION["errorsAmount"]]);
			} else {
				$logger->error('Un utilisateur a tenté de se connecter, mais s\'est trompé. Erreur: {errors}',
				['errors' => $_SESSION["errorsAmount"]]);
			}

			echo view('vueConnexion');
		}
}

// Affiche une erreur
public function erreur($msgErreur) {
  echo view('vueErreur.php');
}

//==========================
//Fin du code du controleur simple
//===========================

//fin de la classe
}



?>