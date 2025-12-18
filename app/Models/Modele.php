<?php
//acces au Modele parent pour l heritage
namespace App\Models;
use CodeIgniter\Model;

//=========================================================================================
//définition d'une classe Modele (meme nom que votre fichier Modele.php)
//héritée de Modele et permettant d'utiliser les raccoucis et fonctions de CodeIgniter
//  Attention vos Fichiers et Classes Controleur et Modele doit commencer par une Majuscule
//  et suivre par des minuscules
//=========================================================================================
class Modele extends Model {

//==========================
// Code du modele
//==========================

//=========================================================================
// Fonction 1
// récupère les données BDD dans une fonction getBillets
// Renvoie la liste de tous les billets, triés par identifiant décroissant
//=========================================================================
public function getLigneFraisForfait() {
	$db = db_connect();

    $sql = 'SELECT * FROM lignefraisforfait';
    $resultat = $db->query($sql);
	$resultat = $resultat->getResult();
    return $resultat;
}

public function getLigneFraisHorsForfait() {
	$db = db_connect();
    $sql = 'SELECT * FROM lignefraishorsforfait';
    $resultat = $db->query($sql);
	$resultat = $resultat->getResult();
    return $resultat;
}

public function getFraisForfaitAll() {
    $db = db_connect();
    $sql = 'SELECT * FROM fraisforfait';
    $resultat = $db->query($sql);
    return $resultat->getResult();
}



public function getData() {
    
}

//=========================================================================
// Fonction 2 
// récupère les données BDD dans une fonction getDetails
// Renvoie le détail d'un billet précédemment sélectionné par son id
//=========================================================================

public function getLoginAndMDP($login, $mdp) {
    $db = db_connect();
	$sql = 'SELECT * FROM visiteur WHERE login = ? AND mdp = ?';
    $resultat = $db->query($sql, [$login, $mdp]);
	$resultat = $resultat->getResult();
    return $resultat;
}

public function getVisiteMois($idVisiteur, $mois) {
    $db = db_connect();
	$sql = 'SELECT * FROM fichefrais WHERE idVisiteur = ? AND mois = ?';
    $resultat = $db->query($sql, [$idVisiteur, $mois]);
	$resultat = $resultat->getResult();
    return $resultat;
}

public function getFraisVisiteMois($idVisiteur, $mois, $frais_forfait) {
    $db = db_connect();
	$sql = 'SELECT * FROM lignefraisforfait WHERE idVisiteur = ? AND mois = ? AND idFraisForfait = ?';
    $resultat = $db->query($sql, [$idVisiteur, $mois, $frais_forfait]);
	$resultat = $resultat->getResult();
    return $resultat;
}

public function updateQuantiteFrais($quantite, $idVisiteur, $mois, $idFraisForfait) {
    $db = db_connect();
    $sql = 'UPDATE lignefraisforfait SET quantite = ? WHERE idVisiteur = ? AND mois = ? AND idFraisForfait = ?';
    $db->query($sql, [$quantite, $idVisiteur, $mois, $idFraisForfait]);
    return $db->affectedRows();
}

public function getValuesLigneFraisForfait($idVisiteur, $mois, $frais_forfait, $quantite) {
    $db = db_connect();
	$sql = 'INSERT INTO lignefraisforfait (idVisiteur, mois, idFraisForfait, quantite) VALUES (?, ?, ?, ?)';
    $resultat = $db->query($sql, [$idVisiteur, $mois, $frais_forfait, $quantite]);
	$resultat = $resultat->getResult();
    return $resultat;
}

public function getValuesLigneFraisHorsForfait($idVisiteur, $mois, $libelle, $date, $montant) {
    $db = db_connect();
	$sql = 'INSERT INTO lignefraishorsforfait (idVisiteur, mois, libelle, date, montant) VALUES (?, ?, ?, ?, ?)';
    $resultat = $db->query($sql, [$idVisiteur, $mois, $libelle, $date, $montant]);
    return $resultat;
}

public function getVisiteMoisDate($idVisiteur, $mois) {
    $db = db_connect();
	$sql = 'UPDATE fichefrais SET dateModif = NOW() WHERE idVisiteur = ? AND mois = ?';
    $resultat = $db->query($sql, [$idVisiteur, $mois]);
	$resultat = $resultat->getResult();
    return $resultat;
}

public function getVisiteHorsForfait($idVisiteur) {
    $db = db_connect();
	$sql = 'SELECT * FROM lignefraishorsforfait WHERE idVisiteur = ? ORDER BY date DESC';
    $resultat = $db->query($sql, [$idVisiteur]);
	$resultat = $resultat->getResult();
    return $resultat;
}

public function getVisiteHorsForfaitMois($idVisiteur, $mois) {
    $db = db_connect();
	$sql = 'SELECT * FROM lignefraishorsforfait WHERE idVisiteur = ? AND mois = ? ORDER BY date DESC';
    $resultat = $db->query($sql, [$idVisiteur, $mois]);
	$resultat = $resultat->getResult();
    return $resultat;
}

public function getVisiteMoisDesc2($idVisiteur, $mois) {
    $db = db_connect();
	$sql = 'SELECT * FROM lignefraishorsforfait WHERE idVisiteur = ? AND mois = ? ORDER BY date DESC';
    $resultat = $db->query($sql, [$idVisiteur, $mois]);
	$resultat = $resultat->getResult();
    return $resultat;
}

public function getVisiteFraisForfait($idVisiteur) {
    $db = db_connect();
	$sql = 'SELECT * FROM lignefraisforfait WHERE idVisiteur = ?';
    $resultat = $db->query($sql, [$idVisiteur]);
	$resultat = $resultat->getResult();
    return $resultat;
}

public function getVisiteFraisForfaitMois($idVisiteur, $mois) {
    $db = db_connect();
	$sql = 'SELECT * FROM lignefraisforfait WHERE idVisiteur = ? AND mois = ?';
    $resultat = $db->query($sql, [$idVisiteur, $mois]);
	$resultat = $resultat->getResult();
    return $resultat;
}

public function getVisiteMois2($idVisiteur, $mois) {
    $db = db_connect();
	$sql = 'SELECT * FROM lignefraisforfait WHERE idVisiteur = ? AND mois = ?';
    $resultat = $db->query($sql, [$idVisiteur, $mois]);
	$resultat = $resultat->getResult();
    return $resultat;
}

public function getFraisForfaitVisiteMois($idVisiteur, $mois) {
    $db = db_connect();
	$sql = 'DELETE FROM lignefraisforfait WHERE idfraisforfait = ? AND idvisiteur = ? AND mois = ?';
    $resultat = $db->query($sql, [$idVisiteur, $mois]);
	$resultat = $resultat->getResult();
    return $resultat;
}

//==========================
// Fin Code du modele
//===========================


//fin de la classe
}


?>