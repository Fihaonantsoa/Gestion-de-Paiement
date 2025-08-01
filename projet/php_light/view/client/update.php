<?php
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
?>
<div class="cantainer py-5">
    <div class="row">
        <div class="col-md-3 col-lg-4"></div>
        <div class="col-sm-12 col-md-6 col-lg-4 p-5 bg-primary" style="border-radius:10px;box-shadow:0 0 10px white">
            <h2 style="font-family:'Time new Roman';color:white">Modifier un client</h2>
            <?php foreach($clients as $client):?>
            <form action="?p=client&action=modifier" method="post">
                <input type="hidden" name="id" value="<?= $client['codecli']?>">
                <div class="form-floating my-4">
                    <input type="text" name="nom" id="floatingInput" class="form-control" autofocus placeholder="non du client" value="<?= $client['nom']?>" required>
                    <label for="floatingInput">Nom du client</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="text" name="quartier" id="floatingInput" class="form-control" placeholder="quartier du client" value="<?= $client['quartier']?>" required>
                    <label for="floatingInput">Quartier du client</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="email" name="mail" id="floatingInput" class="form-control" placeholder="email du client" value="<?= $client['mail']?>" required>
                    <label for="floatingInput">Email du client</label>    
                </div>
                <div class="row my-4">
                <div class="col m-2">
                <?php if($client['niveau'] === "faible"){
                    $select1 = "selected";
                } elseif($client['niveau'] === "moyen") {
                    $select2 = 'selected';
                } elseif($client['niveau'] === "elevé") {
                    $select3 = 'selected';
                };?>
                <select name="niveau" class="form-control">
                    <option value="faible" <?= @$select1; ?>>Faible</option>
                    <option value="moyen" <?= @$select2; ?>>Moyen</option>
                    <option value="elevé" <?= @$select3; ?>>Elevé</option>
                </select>
                </div>
                <div class="col text-end m-2 d-flex">
                    <?php $client['sexe'] == "masculin" ? $select_sexe1 = 'checked' : $select_sexe2 = 'checked';?>
                    <label class="btn btn-primary d-flex"><input name="sexe" type="radio" value="masculin" <?= @$select_sexe1; ?> required> Homme</label>
                    <label class="btn btn-primary d-flex"><input name="sexe" type="radio" value="feminin" <?= @$select_sexe2; ?> required> Femme</label>
                </div>
                </div>
                <div class="text-end p-2">
                <a type="button" href="?p=client&action=index" class="btn btn-outline-success text-white" style="border:none">Annuler</a>
                    <button type="submit" name="modifier" class="btn btn-primary text-white" style="border:none">Modifier</button>
                </div>
            </form>
            <?php endforeach;?>
        </div>
    </div>
</div>