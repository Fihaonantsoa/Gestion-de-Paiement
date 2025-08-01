<?php
require_once '../model/compteur.php'; 

class compteurController {

    public function index() {
        @$search = trim(strtolower($_POST['recherche']));
        $id = $_GET['id'];
        $nom = compteur::getCli($id)['nom'];
        @$_SESSION['eau'] = compteur::getCompts($id,'eau');
        @$_SESSION['elec'] = compteur::getCompts($id,'eléctricité');
        $compteurs = compteur::getCompteur($id,"",$search);
        require '../view/compteur/index.php';
    }

    /**
     * creation d'un compteur
     */
    public function create() {
        $id = $_GET['id'];
        require '../view/compteur/create.php';
    }
    public function ajouter(){
        $typec = $_POST['typec'];
        $pu = $_POST['pu'];
        $codecli = $_POST['codecli'];
        if(compteur::addCompteur($typec,$pu,$codecli)) {
            header('Location:index.php?p=compteur&action=index&id=' . $codecli);
        }

    }

    /**
     * modification des compteur
     */
    public function update() {
        $id = $_GET['id'];
        $compteurs = compteur::getCompteur("",$id);
        require '../view/compteur/update.php';
    }
    public function modifier() {
        $typec = $_POST['typec'];
        $pu = $_POST['pu'];
        $codecompteur = $_POST['codecompteur'];
        $codecli = $_POST['codecli'];
        if(compteur::setCompteur($typec,$pu,$codecompteur)) {
            header('Location:index.php?p=compteur&action=index&id=' . $codecli);
        }
    }

    /**
     * suppression des compteur
     */
    public function delete() {
        $id = $_GET['id'];
        $id_cli = $_SESSION['id_cli_vrai'];
        $compteurs = compteur::getCompteur($id_cli,$id);
        require '../view/compteur/delete.php';
    }
    public function supprime() {
        if(compteur::delCompteur($_POST['id'])) {
            header('Location:index.php?p=compteur&action=index&id=' . $_POST['codecli']);
        }
    }
}
