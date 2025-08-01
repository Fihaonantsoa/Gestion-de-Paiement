<?php
require '../model/paiement.php';

class paiementController{
 
    public function index(){
        $client = $_SESSION['id_cli_vrai'];
        @$search = trim(strtolower($_POST['recherche']));
        $paies = paiement::getPaie($client,"",$search);
        require '../view/payement/index.php';
    }

    public function create(){
        $id = $_GET['id'];
        $montant = paiement::getMontant($id);
        require '../view/payement/create.php';
    }
    public function ajout(){
        $id = $_POST['id'];
        $date = $_POST['datepaie'];
        if(paiement::addPaie($id,$date)){
            header("Location:index.php?p=facture&action=index");
        }
    }
    public function update(){
        $id = $_GET['id'];
        $paies = paiement::getPaie("",$id);
        require '../view/payement/update.php';
    }
    public function modifi(){
        $codepaie = $_POST['codepaie'];
        $date = $_POST['datepaie'];
        if(paiement::setPaie($codepaie,$date)){
            header('Location:index.php?p=paiement&action=index');
        }
    }
    public function delete(){
        $id = $_GET['id'];
        $paies = paiement::getPaie("",$id);
        require '../view/payement/delete.php';
    }
    public function supprime(){
        $id = $_POST['id'];
        if(paiement::delPaie($id)){
            header('Location:index.php?p=paiement&action=index');
        }
    }

}

?>