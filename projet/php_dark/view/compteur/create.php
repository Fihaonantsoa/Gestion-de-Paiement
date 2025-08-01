<?php
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
?> 
<div class="cantainer py-5">
    <div class="row">
        <div class="col-md-3 col-lg-4"></div>
        <div class="col-sm-12 col-md-6 col-lg-4 bg-dark p-5" style="border-radius:10px;box-shadow:0 0 10px white">
            <h2 style="font-family:'Time new Roman';color:white">Nouveau compteur</h2>
            <form action="?p=compteur&action=ajouter" method="post">
                <input type="hidden" name="codecli" value="<?= $id ?>">
                <div class="form-floating my-4">
                    <input type="text" id="floatingInput" class="form-control" placeholder="non du client" value="<?= $id ?>" disabled>
                    <label for="floatingInput">Réfénce client</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="number" name="pu" id="floatingInput" class="form-control" placeholder="quartier du client" autofocus required>
                    <label for="floatingInput">Prix unitaire</label>    
                </div>
                <div class="row my-4">
                <div class="col m-2">
                <select name="typec" class="form-control">
                    <option value="eau">Eau</option>
                    <option value="eléctricité">Eléctricité</option>
                </select>
                </div>
                <div class="col"></div>
                </div>
                <div class="text-end p-2">
                <a type="button" href="?p=compteur&action=index&id=<?= $id ?>" class="btn btn-outline-success text-white" style="border:none">Annuler</a>
                    <button type="submit" name="valider" class="btn btn-outline-primary text-white" style="border:none">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>