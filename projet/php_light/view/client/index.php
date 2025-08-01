<?php
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
$content = 'client';
$mon_action = 'index';
require_once '../view/outil/outil/search.php';
?>
<div class="container">
<div class="btn-group">
    <a href="?p=client&action=home"  class="btn btn-primary fw-bold btn-sm my-4"><img src="../view/outil/img/home.png" alt="icone" style="width:15px;"> Home</a>
    <a href="?p=client&action=create" class="btn btn-primary fw-bold btn-sm my-4"> Nouveau client</a>
    <a href="?p=client&action=getliste" class="btn btn-primary fw-bold btn-sm my-4">Status des clients</a>
    <a href="?p=client&action=liste_quartier" class="btn btn-primary fw-bold btn-sm my-4">Liste par Quartier</a>
</div>
<div class="strat">
<div class="justifier">

<h5 style="font-family:'Time new Roman';color:white;text-align:center">Liste des clients</h5>
    <table class="table table-striped" style="border-radius: 10px 10px 0 0">
        <thead>
            <tr>
                <th class="bg-primary text-center text-white" style="border-radius:10px 0 0 0">Identifiant</th>
                <th class="bg-primary text-center text-white">Nom</th>
                <th class="bg-primary text-center text-white">Genre</th>
                <th class="bg-primary text-center text-white">Quartier</th>
                <th class="bg-primary text-center text-white">Niveau</th>
                <th class="bg-primary text-center text-white">Email</th>
                <th class="bg-primary text-center text-white" style='border-radius:0 10px 0 0'>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $client):?>
                <tr>
                    <td class="text-center"><?= $client['codecli']?></td>
                    <td class="text-center"><?= ucfirst($client['nom'])?></td>
                    <td class="text-center"><?= $client['sexe']?></td>
                    <td class="text-center"><?= ucfirst($client['quartier'])?></td>
                    <td class="text-center"><?= ucfirst($client['niveau'])?></td>
                    <td class="text-center"><?= $client['mail']?></td>
                    <td style='' class='text-end'>
                    <a class="btn btn-primary btn-sm my-1" href="?p=client&action=update&id=<?= $client['codecli']?>">
                        <img src="../view/outil/img/modifier.png" alt="icone" style="width:20px;">
                    </a>
                    <a class="btn btn-danger btn-sm my-1" href="?p=client&action=delete&id=<?= $client['codecli']?>">
                        <img src="../view/outil/img/delete.png" alt="icone" style="width:20px;">
                    </a>
                    <a class="btn btn-dark btn-sm my-1" href="?p=compteur&action=index&id=<?= $client['codecli']?>">
                        <img src="../view/outil/img/compteur.png" alt="icone" style="width:20px;">
                    </a>
                    </td>
                </tr>
        <?php endforeach?>
        <tr><td colspan="7" class="text-center fw-bold"><?php for($z=0;$z<90;$z++){echo "..";}?></td></tr>
        </tbody>
    </table>
</div>
</div>
</div>
<?php
require '../view/client/annonce.php';
require_once '../view/outil/outil/footer.php';
?>