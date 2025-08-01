<?php
require '../controller/Controller.php';
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
$content = 'paiement';
$mon_action = 'index';
require_once '../view/outil/outil/search.php';
?> 
<div class="container">

<div class="container">
    <div style="width:80px;height:100px;border-radius:50%;background:white;display:flex;margin-top:20px;justify-content:center;align-items:center">
        <img src="../view/outil/img/somebody.png" alt="icone" style="width:60px;">
    </div>
    <h5 style="font-family:'Time new Roman';color:white;text-align:center;display:inline-block"><b style="font-size:1.7rem"><?= ucfirst($_SESSION['nom_cli_vrai'])?></b> <sub><?= $_SESSION['id_cli_vrai'] ?></sub></h5>
</div>
<div>
<a href="?p=compteur&action=index&id=<?= $_SESSION['id_cli_vrai'] ?>" class="btn btn-success btn-sm my-4 fw-bold"><img src="../view/outil/img/back.png" alt="icone" style="width:15px;"> Retour</a>
</div>
<div class="strat">
<div class="justifier">
   <table class="table table-striped" style="border-radius: 10px 10px 0 0">
        <thead>
            <tr>
                <th class="bg-dark text-center text-white" style="border-radius:10px 0 0 0">Référence de paiement</th>
                <th class="bg-dark text-center text-white">Date de paiement</th>
                <th class="bg-dark text-center text-white">Montant en ar</th>
                <th class="bg-dark text-center text-white" style='width:100px;border-radius:0 10px 0 0'>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($paies as $paie):?>
                <tr>
                    <td class="text-center"><?= $paie['idpaye']?></td>
                    <td class="text-center"><?= Controller::convert_data($paie['datepaie'])?></td>
                    <td class="text-center"><?= $paie['montant']?></td>
                    <td style='width:100px' class='text-end'>
                    <a class="btn btn-primary btn-sm my-1" href="?p=paiement&action=update&id=<?= $paie['idpaye']?>">
                        <img src="../view/outil/img/modifier.png" alt="icone" style="width:20px;">
                    </a>
                    <a class="btn btn-danger btn-sm my-1" href="?p=paiement&action=delete&id=<?= $paie['idpaye']?>">
                        <img src="../view/outil/img/delete.png" alt="icone" style="width:20px;">
                    </a>
                    </td>
                </tr>
        <?php endforeach?>
        <tr><td colspan="7" class="text-center fw-bold"><?php for($z=0;$z<90;$z++){echo "..";}?></td></tr>
        </tbody>
    </table>
</div>
</div>
</div>
<?php
require_once '../view/outil/outil/footer.php';
?>