<?php
require_once '../model/model.php';

class compteur extends model {


    public static function getCompteur($id = "",$condition = "",$like = "") {
        $pdo = Database::connect();
        if($condition !== "") {
            $sql = $pdo->query('SELECT * FROM compteur WHERE codecompteur=\'' . $condition . '\'');
        } elseif(!empty($like)){
            $sql = $pdo->query("SELECT * FROM compteur WHERE codecompteur like '%" . $like . "%' or codecli like '%" . $like . "%' or typec like '%" . $like . "%' and codecli='".$id."'");
        } else {
            $sql = $pdo->query('SELECT * FROM compteur WHERE codecli=\'' . $id . '\' ORDER BY codecompteur DESC');
        }
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
    private static function gen_code_compteur($ref) {
        
        $pdo = Database::connect();
        $sql = $pdo->query("SELECT count(*) as nbr FROM compteur");
        $sql = $sql->fetchAll(PDO::FETCH_ASSOC);
        foreach ($sql as $nbr) {
            $nbr = $nbr['nbr'].date('YHis');
        }

        $long = strlen(strval($nbr));
        while ($long < 15) {
            $nbr = '0'.$nbr;
            $long++; 
        }
        if($ref === "eau"){
            $nbr = 'E'.$nbr;
        } elseif ($ref === "eléctricité") {
            $nbr = 'C'.$nbr;
        }
        return $nbr;

    }
    public static function addCompteur($type,$pu,$codecli) {
        $codecompteur = self::gen_code_compteur($type);
        $pdo = Database::connect();
        $sql = $pdo->prepare("INSERT INTO compteur(codecompteur, typec, pu, codecli) VALUES (?, ?, ?, ?)");
        $result = $sql->execute([$codecompteur, $type, $pu, $codecli]);
        return $result;
    }
    public static function delCompteur($id) {
        $pdo = Database::connect();
        $pdo->query("DELETE FROM releve_eau WHERE codecompteur='" . $_SESSION['eau']['codecompteur'] . "'");
        $pdo->query("DELETE FROM releve_elec WHERE codecompteur='" . $_SESSION['elec']['codecompteur'] . "'");
        $pdo->query("DELETE FROM payer WHERE codecli='" . $_SESSION['id_cli_vrai'] . "'");
        $sql = $pdo->query("DELETE FROM compteur WHERE codecompteur='" . $id . "'");
        return $sql;
    }
    public static function setCompteur($typec,$pu,$codecompteur) {
        $pdo = Database::connect();
        $new_codecompteur = $codecompteur;
        if($typec === "eau") {
            $new_codecompteur['0'] = 'E';
        } else {
            $new_codecompteur['0'] = 'C';
        }
        $sql = $pdo->prepare("UPDATE compteur SET codecompteur=?, typec=?, pu=? WHERE codecompteur=?");
        $result = $sql->execute([$new_codecompteur,$typec, $pu, $codecompteur]);
        return $result;
    }

}

?>