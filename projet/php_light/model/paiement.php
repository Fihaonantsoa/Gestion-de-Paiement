<?php
require_once '../model/model.php';

class paiement extends model {

    public static function getPaie($client,$condition = "",$like = ""){
        $pdo = Database::connect();
        if($condition !== ""){
            $sql = $pdo->query("SELECT * FROM payer WHERE idpaye='$condition'");
        } elseif(!empty($like)) {
            $sql = $pdo->query("SELECT * FROM payer WHERE datepaie='".self::convert($like)."' and codecli='" . $client . "'");
        } else {
            $sql = $pdo->query("SELECT * FROM payer WHERE codecli='" . $client . "' ORDER BY idpaye DESC");
        }
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }



    public static function addPaie($codefacture,$date) {
        $codepaie = $codefacture;
        $montant = self::getMontant($codefacture);
        $codecli = $_SESSION['id_cli_vrai'];
        $pdo = Database::connect();
        $sql = $pdo->prepare("INSERT INTO payer (idpaye,codecli,datepaie,montant) VALUES (?, ?, ?, ?)");
        $result = $sql->execute([$codepaie,$codecli,$date,$montant]);
        return $result;
    }

    public static function delPaie($codepaie) {
        $pdo = Database::connect();
        $sql = $pdo->prepare("DELETE FROM payer WHERE idpaye=?");
        $result = $sql->execute([$codepaie]);
        return $result;
    } 

    public static function setPaie($codepaie,$date){
        $pdo = Database::connect();
        $sql = $pdo->prepare("UPDATE payer SET datepaie=? WHERE idpaye=?");
        $result = $sql->execute([$date,$codepaie]);
        return $result;
    }


}
?>