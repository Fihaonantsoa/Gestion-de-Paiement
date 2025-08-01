<?php
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
?>
<div class="cantainer py-5">
    <div class="row">
        <div class="col-md-3 col-lg-4" style=""></div> 
        <div class="col-sm-12 col-md-6 col-lg-4 bg-primary p-5" style="border-radius:10px;box-shadow:0 0 10px white">
            <h2 style="font-family:'Time new Roman';color:white">Nouveau client</h2>
            <form action="?p=client&action=ajouter" method="post">
                <div class="form-floating my-4">
                    <input type="text" name="nom" id="floatingInput" focus class="form-control" placeholder="non du client" autofocus required>
                    <label for="floatingInput">Nom du client</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="text" name="quartier" id="floatingInput" class="form-control" placeholder="quartier du client" required>
                    <label for="floatingInput">Quartier du client</label>    
                </div>
                <div class="form-floating my-4">
                    <input type="email" name="mail" id="floatingInput" class="form-control" placeholder="email du client" required>
                    <label for="floatingInput">Email du client</label>    
                </div>
                <div class="row my-4">
                <div class="col m-2">
                <select name="niveau" class="form-control">
                    <option value="faible">Faible</option>
                    <option value="moyen">Moyen</option>
                    <option value="elevé">Elevé</option>
                </select>
                </div>
                <div class="col text-end m-2 d-flex">
                    <label class="btn btn-primary d-flex"><input name="sexe" type="radio" value="masculin" required> Homme</label>
                    <label class="btn btn-primary d-flex"><input name="sexe" type="radio" value="feminin" required> Femme</label>
                </div>
                </div>
                <div class="text-end p-2">
                <a type="button" href="?p=client&action=index" class="btn btn-outline-success text-white" style="border:none">Annuler</a>
                    <button type="submit" name="valider" class="btn btn-primary text-white" style="border:none">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>