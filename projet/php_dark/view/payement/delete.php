<?php
require '../controller/Controller.php';
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
?>
<div class="row text-white my-5">
    <div class="col-sm-12 col-md-2 col-lg-3"></div>
    <div class="col-md-8 col-lg-6"> 
    <form action="?p=paiement&action=supprime" method="post">
    <?php foreach($paies as $paie):?>
    <div class="container bg-danger mt-5 px-5 pt-5 pb-2" style="border-radius:10px;box-shadow:0 0 5px dimgrey">
    <h2 class="text-center text-white" style="font-family:'Time new Roman'">Voulez-vous supprimer definitivement ces valeurs?</h2>
        <input type="hidden" name="id" value="<?= $id ?>">
        <label><b>Référence du payement : </b><?= $id ?></label><br>
        <label><b>Référence client: </b><?= $paie['codecli']?></label><br>
        <label><b>Date de paiement </b><?= Controller::convert_data($paie['datepaie'])?></label><br>
        <label><b>Montant a payée : </b><?= $paie['montant']?></label><br>
        <div class="text-end">
            <a type="button" autofocus href="?p=paiement&action=index" class="btn btn-outline-success text-white" style="border:none">Annuler</a>
            <button type="submit" class="btn btn-danger">Continuer</button>
        </div>
    </div>
    </form>
    <?php endforeach?>
    </div>
</div>
