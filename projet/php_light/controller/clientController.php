<?php
require_once '../model/client.php';

class clientController { 

    public function index() {
        @$search = trim(strtolower($_POST['recherche']));
        $clients = client::getClients("",$search);
        require '../view/client/index.php';
    }
    public function home(){
        require '../view/outil/outil/home.php';
    }

    public function getliste(){   
        $_SESSION['date'] = "non vide";
        header('Location: index.php?p=client&action=index');
    }

    public function liste_quartier(){
        @$search = trim(strtolower($_POST['recherche']));
        $clients = client::getClients("",$search);
        $quartier = client::getQuartier();
        require '../view/client/liste_quartier.php';
    }
    public function liste_non_paie(){
        isset($_POST['mois']) ? $date = $_POST['mois'] : $date = $_GET['id'];
        @$search = trim(strtolower($_POST['recherche']));
        $clients = client::get_non_paie("",$search,$date);
        require '../view/client/liste_non_paie.php';
    }
    /**
     * creation d'un(e) nouvel(le) client(e)
     */
    public function create() {
        require '../view/client/create.php';
    }
    public function ajouter(){

        $nom = strtolower($_POST['nom']);
        $sexe = $_POST['sexe'];
        $quartier = strtolower($_POST['quartier']);
        $niveau = $_POST['niveau'];
        $mail = strtolower($_POST['mail']);        
        if(client::addClient($nom,$sexe,$quartier,$niveau,$mail)) {
            header('Location:index.php?p=client&action=index');
        }

    }

    /**
     * modification des clients
     */
    public function update() {
        $id = $_GET['id'];
        $clients = client::getClients($id);
        require '../view/client/update.php';
    }
    public function modifier() {
        $codecli = $_POST['id'];
        $nom = strtolower($_POST['nom']);
        $sexe = $_POST['sexe'];
        $quartier = strtolower($_POST['quartier']);
        $niveau = $_POST['niveau'];
        $mail = strtolower($_POST['mail']);
        if(!empty($nom) && !empty($sexe) && !empty($quartier) && !empty($niveau) && !empty($mail)){
            if(client::setClient($codecli,$nom,$sexe,$quartier,$niveau,$mail)) {
                header('Location:index.php?p=client&action=index');
            }
        }
    }

    /**
     * suppression des clients
     */
    public function delete() {
        $id = $_GET['id'];
        $clients = client::getClients($id);
        require '../view/client/delete.php';
    }
    public function supprime() {
        if(client::delClient($_POST['id'])) {
            header('Location:index.php?p=client&action=index');
        }
    }
}
