<?php
require '../controller/Controller.php';
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
$content = 'compteur';
$mon_action = 'index';
$code = $_GET['id'];
$_SESSION['id_cli_vrai'] = $code;
$_SESSION['nom_cli_vrai'] = $nom;
require_once '../view/outil/outil/search.php';
?> 


<div class="container">

<div class="container">
    <div style="width:80px;height:100px;border-radius:50%;background:white;display:flex;margin-top:20px;justify-content:center;align-items:center">
        <img src="../view/outil/img/somebody.png" alt="icone" style="width:60px;">
    </div>
    <h5 style="font-family:'Time new Roman';color:white;text-align:center;display:inline-block"><b style="font-size:1.7rem"><?= ucfirst($nom)?></b> <sub><?= $id ?></sub></h5>
</div>

<div class="strat">
<div class="justifier">
<div class="btn-group">
<a href="?p=client&action=index" class="btn btn-success fw-bold btn-sm my-4"><img src="../view/outil/img/back.png" alt="icone" style="width:15px;"> Retour</a>

<?php
if(count($compteurs) < 2){?>
    <a href="?p=compteur&action=create&id=<?= $code ?>" class="btn fw-bold btn-success btn-sm my-4"><img src="../view/outil/img/addclient.png" alt="icone" style="width:15px;"> Nouveau compteur</a>
    <button class="btn btn-success btn-sm fw-bold my-4" disabled><img src="../view/outil/img/back.png" alt="icone" style="width:15px;"> Facture</button>
<?php } else { ?>
    <button class="btn btn-success btn-sm fw-bold my-4" disabled><img src="../view/outil/img/addclient.png" alt="icone" style="width:15px;"> Nouveau compteur</button>
    <a href="?p=facture&action=index&ceau=<?= $_SESSION['eau']['codecompteur'] ?>&celec=<?= $_SESSION['elec']['codecompteur'] ?>" class="btn fw-bold btn-success btn-sm my-4"><img src="../view/outil/img/back.png" alt="icone" style="width:15px;">Facture</a>
<?php }?>
<a href="?p=paiement&action=index" class="btn fw-bold btn-success btn-sm my-4"><img src="../view/outil/img/back.png" alt="icone" style="width:15px;">Paiement</a>
</div>

</div>
</div>
<form action="?p=facture&action=genere" method="post">
<div class="modal fade" id="facture" tabindex="-1" aria-labelledby="modal_facture" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-bg-dark text-white fw-bolder">
                <h4 class="modal-title fs-4" id="confirme_label"><img src="../view/outil/img/facture.png" alt="icone" style="width:24px;"> Facture</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-floating f_cli">
                    <input type="date" class="form-control" id="floatingInput" placeholder="facture" name="datefacture" required>
                    <label for="floatingInput">Date du facture</label>
                </div>
            </div>
            <div class="modal-footer">
                <input type="submit" class="btn btn-dark" value="Acceder">
            </div>
        </div>
    </div>
</div>
</form>
<div class="strat">
<div class="justifier">

    <table class="table table-striped" style="border-radius: 10px 10px 0 0">
        <thead>
            <tr>
                <th class="bg-dark text-center text-white" style="border-radius:10px 0 0 0">Identifiant compteur</th>
                <th class="bg-dark text-center text-white">type</th>
                <th class="bg-dark text-center text-white">prix unitaire en ar</th>
                <th class="bg-dark text-center text-white" style='width:200px;border-radius:0 10px 0 0'>Actions</th>
            </tr> 
        </thead>
        <tbody>
            <?php foreach ($compteurs as $compteur):?>
                <tr>
                    <td class="text-center"><?= $compteur['codecompteur']?></td>
                    <td class="text-center"><?= ucfirst($compteur['typec'])?></td>
                    <td class="text-center"><?= $compteur['pu']?></td>
                    <td style='width:100px' class='text-end'>
                    <a class="btn btn-primary btn-sm my-1" href="?p=compteur&action=update&id=<?= $compteur['codecompteur']?>">
                        <img src="../view/outil/img/modifier.png" alt="icone" style="width:20px;">
                    </a>
                    <a class="btn btn-danger btn-sm my-1" href="?p=compteur&action=delete&id=<?= $compteur['codecompteur']?>">
                        <img src="../view/outil/img/delete.png" alt="icone" style="width:20px;">
                    </a>
                    </td>
                </tr>
        <?php endforeach?>
        <tr><td colspan="7" class="text-center fw-bold"><?php for($z=0;$z<90;$z++){echo "..";}?></td></tr>
        </tbody>
    </table>
</div>
</div>
<hr>
</div>
<?php
require_once '../view/outil/outil/footer.php';
?>