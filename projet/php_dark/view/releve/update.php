<?php
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
?>
<div class="cantainer py-5">
    <div class="row">
        <div class="col-md-2 col-lg-3"></div> 
        <div class="col-sm-12 col-md-8 col-lg-6 bg-dark p-5" style="border-radius:10px;box-shadow:0 0 10px white">
            <h2 style="font-family:'Time new Roman';color:white">Modifier un relevé</h2>
            <?php foreach($factures as $facture):?>
            <form action="?p=facture&action=modifier" method="post">
                <div class="row w-100">
                    <div class="col-sm-12 col-md-6">
                        <div class="form-floating my-4">
                            <input type="text" id="floatingInput" class="form-control" placeholder="reference du compteur" value="<?= @$_SESSION['elec']['codecompteur']; ?>" disabled>
                            <label for="floatingInput">Eléctricité</label>    
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <div class="form-floating my-4">
                            <input type="number" id="floatingInput" class="form-control" name="valeur_elec" placeholder="reference du compteur" value="<?= $facture['val_elec'] ?>" autofocus required>
                            <label for="floatingInput">valeur en kWh</label>    
                        </div>
                    </div>
                </div>
                <div class="row w-100">
                    <div class="col-sm-12 col-md-6">
                        <div class="form-floating my-4">
                            <input type="text" id="floatingInput" class="form-control" placeholder="reference du compteur" value="<?= @$_SESSION['eau']['codecompteur']; ?>" disabled>
                            <label for="floatingInput">Eau</label>    
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <div class="form-floating my-4">
                            <input type="number" id="floatingInput" class="form-control" value="<?= $facture['val_eau'] ?>" name="valeur_eau" placeholder="reference du compteur" required>
                            <label for="floatingInput">valeur en m<sup>3</sup></label>    
                        </div>
                    </div>
                </div>
                <input type="hidden" name="codefacture" class="form-control" value="<?= $id ?>">
                <div class="form-floating my-4">
                    <input type="text" id="floatingInput" class="form-control" placeholder="reference du facture" value="<?= $id; ?>" disabled>
                    <label for="floatingInput">Référence du relevé</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="date" name="date_re" id="floatingInput" class="form-control" placeholder="Date de facture" value="<?= $facture['date_re']; ?>" required>
                    <label for="floatingInput">Date du relevé</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="date" name="date_pre" id="floatingInput" class="form-control" placeholder="Date de présetation" value="<?= $facture['date_pre']; ?>" required>
                    <label for="floatingInput">Date de présetation</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="date" name="date_li" id="floatingInput" class="form-control" placeholder="Date limite" value="<?= $facture['date_li']; ?>" required>
                    <label for="floatingInput">Date limite</label>    
                </div>
                <div class="text-end p-2">
                <a type="button" href="?p=facture&action=index" class="btn btn-outline-success text-white" style="border:none">Annuler</a>
                    <button type="submit" name="valider" class="btn btn-outline-primary text-white" style="border:none">Modifier</button>
                </div>
            </form>
            <?php endforeach;?> 
        </div>
    </div>
</div>