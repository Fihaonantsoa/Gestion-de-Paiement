<?php
require '../controller/Controller.php';
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
$content = 'facture';
$mon_action = 'index';
require_once '../view/outil/outil/search.php';
?> 
<div class="container">
<div class="container">
    <div style="width:80px;height:100px;border-radius:50%;background:white;display:flex;justify-content:center;align-items:center">
        <img src="../view/outil/img/somebody.png" alt="icone" style="width:60px;">
    </div>
    <h5 style="font-family:'Time new Roman';color:white;text-align:center;display:inline-block"><b style="font-size:1.7rem"><?= ucfirst($_SESSION['nom_cli_vrai'])?></b> <sub><?= $_SESSION['id_cli_vrai'] ?></sub></h5>
</div>

<div class="btn-group">
<a href="?p=compteur&action=index&id=<?= $_SESSION['id_cli_vrai'] ?>" class="btn btn-primary fw-bold btn-sm my-4"><img src="../view/outil/img/back.png" alt="icone" style="width:15px;"> Retour</a>
<a href="?p=facture&action=create" class="btn btn-primary btn-sm fw-bold my-4"><img src="../view/outil/img/addclient.png" alt="icone" style="width:15px;"> Nouveau relevé</a>
<button type="button" class="btn btn-primary btn-sm fw-bold my-4 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Facture</button>
<ul class="dropdown-menu">
    <li><a href="?p=facture&action=sommeFacture" class="dropdown-item">Facture non payer</a></li>
    <li class="dropdown-divider"></li>
    <li><a href="?p=facture&action=getThreeLastest" class="dropdown-item">Trois (3) dernier facture</a></li>
</ul>

</div>
<div class="strat">
<div class="justifier">

  <table class="table table-striped" style="border-radius: 10px 10px 0 0">
        <thead>
            <tr>
                <th class="bg-primary text-center text-white" style="border-radius:10px 0 0 0">Réference facture</th>
                <th class="bg-primary text-center text-white">Eau ( m <sup>3</sup> ) </th>
                <th class="bg-primary text-center text-white">Eléctricité ( kWh )</th>
                <th class="bg-primary text-center text-white">Date du facture</th>
                <th class="bg-primary text-center text-white">Date de présetation</th>
                <th class="bg-primary text-center text-white">Date limite</th>
                <th class="bg-primary text-center text-white" style='width:200px;border-radius:0 10px 0 0'>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($valeurs as $valeur):?>
                <tr>
                    <td class="text-center"><?= $valeur['codefacture']?></td>
                    <td class="text-center"><?= $valeur['val_eau']?></td>
                    <td class="text-center"><?= $valeur['val_elec']?></td>
                    <td class="text-center"><?= Controller::convert_data($valeur['date_re'])?></td>
                    <td class="text-center"><?= Controller::convert_data($valeur['date_pre'])?></td>
                    <td class="text-center"><?= Controller::convert_data($valeur['date_li'])?></td>
                    
                    <td style='width:100px' class='text-end'>
                    <a class="btn btn-primary btn-sm my-1" href="?p=facture&action=update&id=<?= $valeur['codefacture']?>">
                        <img src="../view/outil/img/modifier.png" alt="icone" style="width:20px;">
                    </a>
                    <a class="btn btn-danger btn-sm my-1" href="?p=facture&action=delete&id=<?= $valeur['codefacture']?>">
                        <img src="../view/outil/img/delete.png" alt="icone" style="width:20px;">
                    </a>
                    <a class="btn btn-info btn-sm my-1" href="?p=facture&action=genere&datefacture=<?= $valeur['date_re']?>">
                        <img src="../view/outil/img/moreinfo.png" alt="icone" style="width:20px;">
                    </a>
                    <?php if(is_null($valeur['status'])) {?>
                        <a class="btn btn-dark btn-sm my-1 fw-bolder" href="?p=paiement&action=create&id=<?=  $valeur['codefacture']?>">
                            <img src="../view/outil/img/money.png" alt="icone" style="width:20px;">
                        </a>
                    <?php } else { ?>
                        <button class="btn btn-dark btn-sm my-1 fw-bolder">
                            <img src="../view/outil/img/ok.png" alt="icone" style="width:20px;">
                        </button>
                    <?php }?>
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
require_once '../view/releve/annonce.php';
require_once '../view/outil/outil/footer.php';
?>