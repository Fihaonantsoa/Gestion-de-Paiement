<?php
require_once '../config/database.php';
class model {

    private static $mois_fr = [
        "January" => "janvier", "February" => "février", "March" => "mars", "April" => "avril",
        "May" => "mai", "June" => "juin", "July" => "juillet", "August" => "août",
        "September" => "septembre", "October" => "octobre", "November" => "novembre", "December" => "décembre"
    ];

    public static function getCli($id){
        $pdo = Database::connect();
        $sql = $pdo->query("SELECT * FROM client WHERE codecli='$id'");
        $result = $sql->fetch(PDO::FETCH_ASSOC); 
        return $result; 
    }
    public static function getCompts($id,$type){
        $pdo = Database::connect();
        $sql = $pdo->query("SELECT * FROM compteur WHERE codecli='$id' and typec='$type'");
        $result = $sql->fetch(PDO::FETCH_ASSOC); 
        return $result;  
    }
    public static function convert($date){
        $date = str_replace(array_values(self::$mois_fr), array_keys(self::$mois_fr), $date);
        $date = strtotime($date);
        $date = date('Y-m-d',$date);
        return $date;
    }
    
    public static function convert_data($date){
        $date_obj = new DateTime($date);
        $date_format = $date_obj->format("d F Y"); 
        $date_format = str_replace(array_keys(self::$mois_fr), array_values(self::$mois_fr), $date_format);
        return $date_format;
    }

    public static function getValue($select,$table,$colonne,$codefacture){
        $pdo = Database::connect();
        $sql = $pdo->query("SELECT $select as valeur FROM $table WHERE $colonne='$codefacture'");
        return $sql->fetch(PDO::FETCH_ASSOC); 
    }

    public static function getMontant($id){
        $valeur_elec = self::getValue('valeur1','releve_elec','codeelec',$id)['valeur'];
        $valeur_eau = self::getValue('valeur2','releve_eau','codeeau',$id)['valeur'];
        $pu_elec = $_SESSION['elec']['pu'];
        $pu_eau = $_SESSION['eau']['pu'];
        $montant = $pu_eau * $valeur_eau + $pu_elec * $valeur_elec;
        return $montant;
    }

}


?>