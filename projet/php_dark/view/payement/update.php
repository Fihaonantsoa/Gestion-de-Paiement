<?php
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
?>
<div class="cantainer py-5">
    <div class="row">
        <div class="col-md-3 col-lg-4"></div> 
        <div class="col-sm-12 col-md-6 col-lg-4 bg-dark p-5" style="border-radius:10px;box-shadow:0 0 10px white">
            <h2 style="font-family:'Time new Roman';color:white">Modifier un paiement</h2>
            <?php foreach($paies as $paie):?>
            <form action="?p=paiement&action=modifi" method="post">
                <input type="hidden" name="codepaie" class="form-control" value="<?= $paie['idpaye'];?>">
                <div class="form-floating my-4">
                    <input type="text" id="floatingInput" class="form-control" placeholder="reference du compteur" value="<?= $id; ?>" disabled>
                    <label for="floatingInput">Référence du Payement</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="text" id="floatingInput" class="form-control" placeholder="valeur" value="<?= $paie['codecli'] ?>" disabled>
                    <label for="floatingInput">Référence du client</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="date" name="datepaie" id="floatingInput" autofocus class="form-control" placeholder="Date de facture" value="<?= $paie['datepaie'] ?>" required>
                    <label for="floatingInput">Date de paiement</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="number" id="floatingInput" class="form-control" placeholder="Date de présetation" value="<?= $paie['montant'] ?>" disabled>
                    <label for="floatingInput">Montant à payée</label>    
                </div>
                <div class="text-end p-2">
                <a type="button" href="?p=paiement&action=index" class="btn btn-outline-success text-white" style="border:none">Annuler</a>
                    <button type="submit" name="valider" class="btn btn-outline-primary text-white" style="border:none">Modifier</button>
                </div>
            </form>
            <?php endforeach;?>
        </div>
    </div>
</div>