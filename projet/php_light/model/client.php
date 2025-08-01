<?php
require_once '../model/model.php';

class client extends model {

    /**
     * selection
     */

     public static function getQuartier(){
        $pdo = Database::connect();
        $sql = $pdo->query("SELECT DISTINCT quartier FROM client");
        $res = $sql->fetchAll(PDO::FETCH_ASSOC);
        return $res;
    }

    public static function get_non_paie($condition = "",$like = "",$date = ""){
        $pdo = Database::connect();
        $annee = date("Y");
        if($condition !== "") {
            $sql = $pdo->query('SELECT * FROM client WHERE codecli=\'' . $condition . '\' ORDER BY codecli DESC');
        } elseif(!empty($like)) {
            $sql = $pdo->query("SELECT client.* FROM client
                JOIN compteur ON client.codecli = compteur.codecli 
                JOIN releve_eau ON compteur.codecompteur = releve_eau.codecompteur 
                LEFT JOIN payer ON releve_eau.codeeau = payer.idpaye 
                WHERE extract(month from releve_eau.date_releve2) = $date AND extract(year from current_date) = $annee AND payer.idpaye IS NULL 
                AND client.codecli like '%" . $like . "%' or client.nom like '%" . $like . "%' 
                or client.sexe like '%" . $like . "%' or client.quartier like '%" . $like . "%' 
                or client.niveau like '%" . $like . "%' or client.mail like '%" . $like . "%' 
                ORDER BY client.codecli DESC ");
        } else{
            $sql = $pdo->query("SELECT client.* FROM client 
            JOIN compteur ON client.codecli = compteur.codecli 
            JOIN releve_eau ON compteur.codecompteur = releve_eau.codecompteur 
            LEFT JOIN payer ON releve_eau.codeeau = payer.idpaye 
            WHERE  extract(month from releve_eau.date_releve2) = $date AND extract(year from current_date) = $annee AND
            payer.idpaye IS NULL ORDER BY client.codecli DESC");
        }
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    
    }
    public static function getClients($condition = "",$like = "") {
        $pdo = Database::connect();
        if($condition !== "") {
            $sql = $pdo->query('SELECT * FROM client WHERE codecli=\'' . $condition . '\' ORDER BY codecli DESC');
        } elseif(!empty($like)) {
            $sql = $pdo->query("SELECT * FROM client WHERE codecli like '%" . $like . "%' or nom like '%" . $like . "%' or sexe like '%" . $like . "%' or quartier like '%" . $like . "%' or niveau like '%" . $like . "%' or mail like '%" . $like . "%'");
        } else{
            $sql = $pdo->query('SELECT * FROM client ORDER BY codecli DESC');
        }
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
    private static function gen_code_cli() {
        
        $pdo = Database::connect();
        $sql = $pdo->query("SELECT count(*) as nbr_cli FROM client");
        $sql = $sql->fetchAll(PDO::FETCH_ASSOC);
        foreach ($sql as $nbr) {
            $nbr = $nbr['nbr_cli'].date('YHis');
        }
        $long = strlen(strval($nbr));
        while ($long < 15) {
            $nbr = '0'.$nbr;
            $long++; 
        }
        return $nbr;

    }
    /**
     * insertion
     */
    public static function addClient($nom,$sexe,$quartier,$niveau,$mail) {
        $codecli = self::gen_code_cli();
        $pdo = Database::connect();
        $sql = $pdo->prepare("INSERT INTO client(codecli, nom, sexe, quartier, niveau, mail) VALUES (?, ?, ?, ?, ?, ?)");
        $result = $sql->execute([$codecli, $nom, $sexe, $quartier, $niveau, $mail]);
        return $result;
    }

    /**
     *  suppression
     */
    private static function getCompteur($id){
        $pdo = Database::connect();
        $sql = $pdo->query("SELECT codecompteur FROM compteur WHERE codecli='" . $id . "'");
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function delClient($id) {
        $pdo = Database::connect();
        $compteurs = self::getCompteur($id);
        foreach ($compteurs as $compteur) {
            $pdo->query("DELETE FROM releve_eau WHERE codecompteur='".$compteur['codecompteur']."'");
            $pdo->query("DELETE FROM releve_elec WHERE codecompteur='".$compteur['codecompteur']."'");
            $pdo->query("DELETE FROM compteur WHERE codecompteur='".$compteur['codecompteur']."'");
        }
        $pdo->query("DELETE FROM payer WHERE codecli='" . $id . "'");
        $sql = $pdo->query("DELETE FROM client WHERE codecli='" . $id . "'");
        return $sql;
    }

    /**
     * mis à jour
     */
    public static function setClient($codecli,$nom,$sexe,$quartier,$niveau,$mail) {
        $pdo = Database::connect();
        $sql = $pdo->prepare("UPDATE client SET nom=?, sexe=?, quartier=?, niveau=?, mail=? WHERE codecli=?");
        $result = $sql->execute([$nom, $sexe, $quartier, $niveau, $mail, $codecli]);
        return $result;
    }

}

?>