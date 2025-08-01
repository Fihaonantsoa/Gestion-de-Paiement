<?php
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
?>
<div class="cantainer py-5"> 
    <div class="row">
        <div class="col-md-2 col-lg-3"></div> 
        <div class="col-sm-12 col-md-8 col-lg-6 bg-dark p-5" style="border-radius:10px;box-shadow:0 0 10px white">
            <h2 style="font-family:'Time new Roman';color:white">Nouveau relevé</h2>
            <form action="?p=facture&action=ajouter" method="post">
                <div class="row w-100">
                    <div class="col-sm-12 col-md-6">
                        <div class="form-floating my-4">
                            <input type="text" id="floatingInput" class="form-control" placeholder="reference du compteur" value="<?= @$_SESSION['elec']['codecompteur']; ?>" disabled>
                            <label for="floatingInput">Eléctricité</label>    
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <div class="form-floating my-4">
                            <input type="number" id="floatingInput" class="form-control" name="valeur_elec" placeholder="reference du compteur" autofocus required>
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
                            <input type="number" id="floatingInput" class="form-control" name="valeur_eau" placeholder="reference du compteur" required>
                            <label for="floatingInput">valeur en m<sup>3</sup></label>    
                        </div>
                    </div>
                </div>

                <div class="form-floating my-4">
                    <input type="date" name="date_re" id="floatingInput" class="form-control" placeholder="Date de facture" required>
                    <label for="floatingInput">Date du relevé</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="date" name="date_pre" id="floatingInput" class="form-control" placeholder="Date de présetation" required>
                    <label for="floatingInput">Date de présetation</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="date" name="date_li" id="floatingInput" class="form-control" placeholder="Date limite" required>
                    <label for="floatingInput">Date limite</label>    
                </div>
                <div class="text-end p-2">
                <a type="button" href="?p=facture&action=index" class="btn btn-outline-success text-white" style="border:none">Annuler</a>
                    <button type="submit" name="valider" class="btn btn-outline-primary text-white" style="border:none">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>