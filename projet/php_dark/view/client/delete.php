<?php
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
?>
<div class="row text-white my-5">
    <div class="col-sm-12 col-md-3"></div>
    <div class="col-sm-12 col-md-6">
    <?php foreach($clients as $client):?>
    <form action="?p=client&action=supprime" method="post">
    <div class="container bg-danger mt-5 px-5 pt-5 pb-2" style="border-radius:10px;box-shadow:0 0 5px dimgrey">
        <h2 class="text-center text-white" style="font-family:'Time new Roman'">Voulez-vous supprimer definitivement ces valeurs?</h2>
        <i class="fw-light text-center text-white">Cela effacera toutes les données de ce client</i><br>
        <input type="hidden" name="id" value="<?= $client['codecli']?>">
        <label><b>Référence : </b><?= $client['codecli']?></label><br>
        <label><b>nom : </b><?= ucfirst($client['nom'])?></label><br>
        <label><b>Sexe : </b><?= $client['sexe']?></label><br>
        <label><b>Quartier : </b><?= ucfirst($client['quartier'])?></label><br>
        <label><b>Niveau : </b><?= ucfirst($client['niveau'])?></label><br>
        <label><b>Email : </b><?= $client['mail']?></label>
        <div class="text-end mt-5">
            <a type="button" href="?p=client&action=index" autofocus class="btn btn-outline-success text-white" style="border:none">Annuler</a>
            <button type="submit" class="btn btn-danger">Continuer</button>
        </div>
    </div>
    </form>
    <?php endforeach?>
    </div>
    <div class="col"></div>
</div>
