<?php
require_once '../model/releve.php';
 
class factureController { 

    public function index() {
        @$search = trim(strtolower($_POST['recherche']));
        @$valeurs = facture::getFactures($search);
        require '../view/releve/index.php'; 
    }

    public function genere(){
        @$date = $_GET['datefacture'];
        @$eau = facture::get_eau($_SESSION['id_cli_vrai'],$date);
        @$elec = facture::get_elec($_SESSION['id_cli_vrai'],$date);
        @$client = facture::getCli($_SESSION['id_cli_vrai']);
        require '../view/releve/facture.php';
        
    }

        
    public function sommeFacture(){
        facture::somme_facture();
    }

    public function getThreeLastest(){
        facture::threeLastest();
    }
    
    public function imprime(){
        $css = $_POST['css'];
        $html = $_POST['html'];
        if(facture::generate($css,$html)){
            header("Location:?p=facture&action=genere&datefacture=" . $_POST['date_re']);
        }
    }

    /**
     * creation d'une nouvelle facture
     */
    public function create() {
        require '../view/releve/create.php';
    }
    public function ajouter(){
        $codecompteur_eau = $_SESSION['eau']['codecompteur'];
        $codecompteur_elec = $_SESSION['elec']['codecompteur'];
        $valeur_eau = $_POST['valeur_eau'];
        $valeur_elec = $_POST['valeur_elec'];
        $date_re = $_POST['date_re'];
        $date_pre = $_POST['date_pre'];
        $date_li = $_POST['date_li'];
        if(facture::addFacture($codecompteur_eau,$codecompteur_elec,$valeur_eau,$valeur_elec,$date_re,$date_pre,$date_li)) {
            header('Location:index.php?p=facture&action=index');
        }

    }

    /**
     * modification des factures
     */
    public function update() {
        $id = $_GET['id'];
        $factures = facture::getFactures("",$id);
        require '../view/releve/update.php';
    }
    public function modifier() {
        $codefacture = $_POST['codefacture'];
        $valeur_eau = $_POST['valeur_eau'];
        $valeur_elec = $_POST['valeur_elec'];
        $date_re = $_POST['date_re'];
        $date_pre = $_POST['date_pre'];
        $date_li = $_POST['date_li'];
        if(facture::setFacture($codefacture,$valeur_eau,$valeur_elec,$date_re,$date_pre,$date_li)) {
            header('Location:index.php?p=facture&action=index');
        }
    }

    /**
     * suppression des factures
     */
    public function delete() {
        $id = $_GET['id'];
        $factures = facture::getFactures("",$id);
        require '../view/releve/delete.php';
    }
    public function supprime() {
        if(facture::delFacture($_POST['id'])) {
            header('Location:index.php?p=facture&action=index');
        }
    }

    public function mail() {
        $id = $_GET['id'];
        facture::mailSend($id);
        header('Location:index.php?p=facture&action=genere&datefacture=' . $_GET['datefacture']);
    }
}
