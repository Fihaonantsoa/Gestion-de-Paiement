<?php
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
?>
<div class="cantainer py-5">
    <div class="row">
        <div class="col-md-3 col-lg-4"></div> 
        <div class="col-sm-12 col-md-6 col-lg-4 bg-dark p-5" style="border-radius:10px;box-shadow:0 0 10px white">
            <h2 style="font-family:'Time new Roman';color:white">Effectuer un paiement</h2>
            <form action="?p=paiement&action=ajout" method="post">
                <input type="hidden" name="id" class="form-control" value="<?= $id ?>">
                <div class="form-floating my-4">
                    <input type="text" id="floatingInput" class="form-control" placeholder="valeur" value="<?= $id; ?>" disabled>
                    <label for="floatingInput">Référence du facture</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="date" name="datepaie" autofocus id="floatingInput" class="form-control" placeholder="Date de facture" required>
                    <label for="floatingInput">Date du facture</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="number" id="floatingInput" class="form-control" placeholder="Date de présetation" value="<?= $montant; ?>" disabled>
                    <label for="floatingInput">Montant à payée en ar</label>    
                </div>
                <div class="text-end p-2">
                <a type="button" href="?p=facture&action=index" class="btn btn-outline-success text-white" style="border:none">Annuler</a>
                    <button type="submit" name="valider" class="btn btn-outline-primary text-white" style="border:none">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>