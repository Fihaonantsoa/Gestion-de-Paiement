<?php
require_once '../model/model.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once '../vendor/vendor/autoload.php';

class facture extends model { 

    public static function generate($css,$html){
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML($css,
            \Mpdf\HTMLParserMode::HEADER_CSS
        );
        $mpdf->WriteHTML($html,
            \Mpdf\HTMLParserMode::HTML_BODY
        );
        
        $i = 0;
        $facture = '../../facture/facture_'. $i .'.pdf';
        while (file_exists("../../facture/facture_" . $i . ".pdf")){
            $facture = '../../facture/facture_'. $i + 1 .'.pdf';
            $i++;
        }
        $mpdf->Output($facture,'F');
        $_SESSION['message'] = "Facture générer dans le depot des facture, enregistrer sous le non de <i>'facture_" . $i - 1 . ".pdf'</i>";
        return true;
    }

    private static function getCompteur($id,$cible){
        $pdo = Database::connect();
        $sql = $pdo->query("SELECT * FROM compteur WHERE codecli='" . $id . "' and typec ='" . $cible . "'");
        return $sql->fetch(PDO::FETCH_ASSOC);
    }



    public static function get_eau($codecli,$date){
        $pdo = Database::connect();
        $compteur = self::getCompteur($codecli,'eau');
        $sql = $pdo->query("SELECT * FROM releve_eau WHERE codecompteur='" . $compteur['codecompteur'] . "' and date_releve2='" . $date . "'");
        $result = $sql->fetch(PDO::FETCH_ASSOC);
        $res = [
            'codefacture' => $result['codeeau'],
            'compteur' => $compteur['codecompteur'],
            'valeur' => $result['valeur2'],
            'pu' => $compteur['pu'],
            'date' => $result['date_presentation2'],
            'status' => $pdo->query("SELECT idpaye FROM payer WHERE idpaye='" . $result['codeeau'] ."'")->fetch(PDO::FETCH_ASSOC)['idpaye']
        ];
        return $res;
    }
    public static function get_elec($codecli,$date){
        $pdo = Database::connect();
        $compteur = self::getCompteur($codecli,'eléctricité');
        $sql = $pdo->query("SELECT * FROM releve_elec WHERE codecompteur='" . $compteur['codecompteur'] . "' and date_releve1='" . $date . "'");
        $result = $sql->fetch(PDO::FETCH_ASSOC);
        $res = [
            'compteur' => $compteur['codecompteur'],
            'valeur' => $result['valeur1'],
            'pu' => $compteur['pu'],
            'date' => $result['date_limite_paie1']
        ];
        return $res;
    }


    
    public static function getFactures($date = "",$condition = "") {
        $pdo = Database::connect();
        if($condition !== "") {
            $sql = $pdo->query('SELECT * FROM releve_elec WHERE codeElec=\'' . $condition . '\'');
            $query = $pdo->query('SELECT * FROM releve_eau WHERE codeEau=\'' . $condition . '\'');
        } elseif(!empty($date)) {
            $sql = $pdo->query("SELECT * 
            FROM releve_elec 
            WHERE codecompteur='". $_SESSION["elec"]["codecompteur"] ."' and (date_releve1 = '".
            self::convert($date)."' or date_presentation1 = '".
            self::convert($date)."' or date_limite_paie1 = '".
            self::convert($date)."')");
            $query = $pdo->query("SELECT * 
            FROM releve_eau 
            WHERE codecompteur='". $_SESSION["eau"]["codecompteur"] ."' and (date_releve2 = '".
            self::convert($date)."' or date_presentation2 = '".
            self::convert($date)."' or date_limite_paie2 = '".
            self::convert($date)."')");

        } else {
            $sql = $pdo->query('SELECT * FROM releve_elec WHERE codecompteur=\''. $_SESSION["elec"]["codecompteur"] .'\' ORDER BY codeElec DESC');
            $query = $pdo->query('SELECT * FROM releve_eau WHERE codecompteur=\''. $_SESSION["eau"]["codecompteur"] .'\' ORDER BY codeEau DESC');
        }
        $elecs = $sql->fetchAll(PDO::FETCH_ASSOC);
        $eaus = $query->fetchAll(PDO::FETCH_ASSOC);
        $result = [];
        for($i=0;$i<count($eaus);$i++){
            for($i=0;$i<count($elecs);$i++){
                if($elecs[$i]['codeelec'] === $eaus[$i]['codeeau']){
                    $result[$i]['codefacture'] = $elecs[$i]['codeelec'];
                    $result[$i]['val_eau'] = $eaus[$i]['valeur2'];
                    $result[$i]['val_elec'] = $elecs[$i]['valeur1'];
                    $result[$i]['date_re'] = $elecs[$i]['date_releve1'];
                    $result[$i]['date_pre'] = $elecs[$i]['date_presentation1'];
                    $result[$i]['date_li'] = $elecs[$i]['date_limite_paie1'];
                    @$result[$i]['status'] = $pdo->query("SELECT idpaye FROM payer WHERE idpaye='" . $elecs[$i]['codeelec'] ."'")->fetch(PDO::FETCH_ASSOC)['idpaye'];
                }
            }
        }
        return $result;
    }
    public static function somme_facture(){
        $pdo = Database::connect();
        $sql = $pdo->query("SELECT releve_eau.codeeau AS code
        FROM client 
        JOIN compteur ON client.codecli = compteur.codecli 
        JOIN releve_eau ON compteur.codecompteur = releve_eau.codecompteur 
        LEFT JOIN payer ON releve_eau.codeeau = payer.idpaye 
        WHERE client.codecli = '" . $_SESSION['id_cli_vrai'] ."' AND payer.idpaye IS NULL");
        $res = $sql->fetchAll(PDO::FETCH_ASSOC);
        $count = 0;
        $somme = 0;
        $donnes = [];
        foreach($res as $donne){
            $donnes[$count] = $donne['code'];
            $count++;
        }
        $nbr = count($donnes);
        foreach ($donnes as $donne) {
            $somme += self::getMontant($donne);
        }
        if($nbr === 0){
            $_SESSION['somme_f'] = "Aucune facture non payer pour le client <span style='font-size:1.2rem'>"
            . ucfirst($_SESSION['nom_cli_vrai']) 
            . "</span> de référence " . $_SESSION['id_cli_vrai'];
        } else {
            $_SESSION['somme_f'] = "Client <span style='font-size:1.2rem'>" . ucfirst($_SESSION['nom_cli_vrai']) 
            . "</span> de référence " . $_SESSION['id_cli_vrai'] . "<br><b style='font-size:1.2rem'>". $nbr 
            ."</b> facture non payer, qui fait en totale : <b style='font-size:1.2rem'>" . $somme . "</b> ariary";
        }

        header("Location:index.php?p=facture&action=index&ceau=" . $_SESSION['eau']['codecompteur'] . "&celec=" . $_SESSION['elec']['codecompteur']);
        return;
    }

    
    public static function threeLastest(){
        $pdo = Database::connect();
        $sql = $pdo->query("SELECT releve_eau.codeeau AS code
        FROM client 
        JOIN compteur ON client.codecli = compteur.codecli 
        JOIN releve_eau ON compteur.codecompteur = releve_eau.codecompteur 
        LEFT JOIN payer ON releve_eau.codeeau = payer.idpaye 
        WHERE client.codecli = '" . $_SESSION['id_cli_vrai'] ."' ORDER BY releve_eau.date_releve2 DESC limit 3");
        $res = $sql->fetchAll(PDO::FETCH_ASSOC);
        $count = 0;
        $somme = 0;
        $donnes = [];
        foreach($res as $donne){
            $donnes[$count] = $donne['code'];
            $count++;
        }
        $nbr = count($donnes);
        foreach ($donnes as $donne) {
            $somme += self::getMontant($donne);
        }
        if($nbr === 0){
            $_SESSION['somme_f'] = "Client <span style='font-size:1.2rem'>"
            . ucfirst($_SESSION['nom_cli_vrai']) 
            . "</span> de référence " . $_SESSION['id_cli_vrai'] . " ne possède aucune facture.";
        } elseif($nbr === 1) {
            $_SESSION['somme_f'] = "<i style='color:orange'>Il semble que ce client n'a qu'un seul facture</i>
            <br>Client <span style='font-size:1.2rem'>" . ucfirst($_SESSION['nom_cli_vrai']) 
            . "</span> de référence " . $_SESSION['id_cli_vrai'] . 
            "<br> Le montant de son facture est de : <b style='font-size:1.2rem'>" . $somme . "</b> ariary";
        } elseif($nbr === 2) {
            $_SESSION['somme_f'] = "<i style='color:orange'>Il semble que ce client n'a que deux facture</i>
            <br>Client <span style='font-size:1.2rem'>"
            . ucfirst($_SESSION['nom_cli_vrai']) 
            . "</span> de référence " . $_SESSION['id_cli_vrai'] . 
            "<br> La somme de ses deux ". $nbr ." facture est de : <b style='font-size:1.2rem'>" . $somme . "</b> ariary";
        } elseif($nbr === 3) {
            $_SESSION['somme_f'] = "Client <span style='font-size:1.2rem'>" . ucfirst($_SESSION['nom_cli_vrai']) 
            . "</span> de référence " . $_SESSION['id_cli_vrai'] . 
            "<br> La somme de ses trois ". $nbr ." dernier facture est de : <b style='font-size:1.2rem'>" . $somme . "</b> ariary";
        }

        header("Location:index.php?p=facture&action=index&ceau=" . $_SESSION['eau']['codecompteur'] . "&celec=" . $_SESSION['elec']['codecompteur']);
        return;
    }

    
    public static function addFacture($codecompteur_eau,$codecompteur_elec,$valeur_eau,$valeur_elec,$date_releve,$date_presentation,$date_limite_paie) {
        $codefacture = date('YmdHis');
        $pdo = Database::connect();
        $sql = $pdo->prepare("INSERT INTO releve_elec(codeElec, codecompteur, valeur1, date_releve1, date_presentation1, date_limite_paie1) VALUES (?, ?, ?, ?, ?, ?)");
        $res_1 = $sql->execute([$codefacture,$codecompteur_elec,$valeur_elec,$date_releve,$date_presentation,$date_limite_paie]);
        $query = $pdo->prepare("INSERT INTO releve_eau(codeEau, codecompteur, valeur2, date_releve2, date_presentation2, date_limite_paie2) VALUES (?, ?, ?, ?, ?, ?)");
        $res_2 = $query->execute([$codefacture,$codecompteur_eau,$valeur_eau,$date_releve,$date_presentation,$date_limite_paie]);
        return $res_1 && $res_2;
    }
    public static function delFacture($id) {
        $pdo = Database::connect();
        $sql = $pdo->query("DELETE FROM releve_elec WHERE codeElec='" . $id . "'");
        $query = $pdo->query("DELETE FROM releve_eau WHERE codeEau='" . $id . "'");
        $state = $pdo->query("DELETE FROM payer WHERE idpaye = '" . $id . "'");
        return $sql && $query && $state;
    }
    public static function setFacture($id,$valeur_eau,$valeur_elec,$date_releve,$date_presentation,$date_limite_paie) {
        $pdo = Database::connect();            
        $sql = $pdo->prepare("UPDATE releve_elec SET valeur1=?, date_releve1=?, date_presentation1=?, date_limite_paie1=? WHERE codeElec=?");
        $query = $pdo->prepare("UPDATE releve_eau SET valeur2=?, date_releve2=?, date_presentation2=?, date_limite_paie2=? WHERE codeEau=?");
        $sql = $sql->execute([$valeur_elec,$date_releve,$date_presentation,$date_limite_paie,$id]);
        $query = $query->execute([$valeur_eau,$date_releve,$date_presentation,$date_limite_paie,$id]);
        return $sql && $query;
    }

    public static function mailSend($id){
        $pdo = Database::connect();
        $factures = self::getFactures("", $id);
        if(count($factures) > 0) {
            $sql = $pdo->query("SELECT * FROM client WHERE codecli= '" . $_SESSION['id_cli_vrai'] . "'");
            $sql = $sql->fetch(PDO::FETCH_ASSOC);
        }
        $mail = new PHPMailer(true);

        try {
            // Paramètres du serveur
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';         // Serveur SMTP
            $mail->SMTPAuth   = true;
            $mail->Username   = 'biocfa.sa@gmail.com';     // Ton adresse Gmail
            $mail->Password   = 'osvi webk gjin wogr';          // Ton mot de passe ou mot de passe d’application
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
        
            // Destinataires
            $mail->setFrom('biocfa.sa@gmail.com', 'biocfa');
            $mail->addAddress($sql['mail']);
        
            // Contenu
            $mail->isHTML(true);
            $mail->Subject = 'Rappel de retard de paiement';
            $mail->Body    = "Rappel pour le retard de paiement de votre facture n° : " . $factures[0]['codefacture'] . " daté du " . self::convert_data($factures[0]['date_re']) . "\nVotre date limite de paiement etait le " . self::convert_data($factures[0]['date_li']) . "\nMerci de le payer dès que possible.";
            $mail->AltBody = "Rappel pour le retard de paiement de votre facture n° : " . $factures[0]['codefacture'] . " daté du " . self::convert_data($factures[0]['date_re']) . "\nVotre date limite de paiement etait le " . self::convert_data($factures[0]['date_li']) . "\nMerci de le payer dès que possible.";       
            if($mail->send()){
                $_SESSION['message'] = "<i>aujourd'hui le " . self::convert_data(date("Y-m-d")) . " , " . date("H:i:s") . "</i><br>L'email de rappel de paiement du facture a été envoyé avec succès au client " . ucfirst($_SESSION['nom_cli_vrai']) . "";
            } else {
                $_SESSION['message'] = "Une erreur est survenue lors de l'envoi de l'email. Erreur: {$mail->ErrorInfo}";
            }
        } catch (Exception $e) {
            $_SESSION['message'] = "Une erreur est survenue lors de l'envoi de l'email. Erreur: {$mail->ErrorInfo}";
        }
    }
}
?>

