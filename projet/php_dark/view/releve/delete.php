<?php
require '../controller/Controller.php';
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
?>
<div class="row text-white my-5">
    <div class="col-sm-12 col-md-2 col-lg-3"></div>
    <div class="col-md-8 col-lg-6"> 
    <?php foreach($factures as $facture):?>
    <form action="?p=facture&action=supprime" method="post">
    <div class="container bg-danger mt-5 px-5 pt-5 pb-2" style="border-radius:10px;box-shadow:0 0 5px dimgrey">
    <h2 class="text-center text-white" style="font-family:'Time new Roman'">Voulez-vous supprimer definitivement ces valeurs?</h2>
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="codecompteur" class="form-control" value="<?= $code ?>">
        <input type="hidden" name="codecli" class="form-control" value="<?= $codecli ?>">
        <label><b>Référence du facture : </b><?= $id ?></label><br>
        <label><b>Référence compteur d'eau: </b><?= $_SESSION['eau']['codecompteur']?></label><br>
        <label><b>Valeur : </b><?= $facture['val_eau']?> m <sup>3</sup></label><br>
        <label><b>Référence compteur d'éléctricité: </b><?= $_SESSION['elec']['codecompteur']?></label><br>
        <label><b>Valeur : </b><?= $facture['val_elec']?> kWh</label><br>
        <label><b>Date du relevé : </b><?= Controller::convert_data($facture['date_re'])?></label><br>
        <label><b>Date de presentation : </b><?= Controller::convert_data($facture['date_pre'])?></label><br>
        <label><b>Date limite de paiement : </b><?= Controller::convert_data($facture['date_li'])?></label><br>
        <div class="text-end">
            <a type="button" autofocus href="?p=facture&action=index" class="btn btn-outline-success text-white" style="border:none">Annuler</a>
            <button type="submit" class="btn btn-danger">Continuer</button>
        </div>
    </div>
    </form>
    <?php endforeach?>
    </div>
</div>
