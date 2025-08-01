<?php
require '../controller/Controller.php';
require_once '../view/outil/outil/head.php';

?>
<style>
    *{
        font-family:'Time new Roman';
    }
</style>
<?php
$css = "
    *{
        font-family:'Time new Roman';
    }
    #corps{
        background: white;
    }
    div#entete{
        background: #232323;
        color: white;
        padding: 20px 0;
        border-radius: 20px 20px 0 0;
        text-align: center;
    }
    div#foot{
        padding-left: 50%;
    }
    div#contenu{
        display:flex;
    }
    div#contenu p{
        width:50%;
    }
    div#table{
        padding:20px 0;
    }
    table{
        background: ;
        width: 100%;
    }
    div#table th, div#table td{
        padding: 10px 0;
        width:33%;
        text-align: center;
    }
    div#table tr.bord{
        background: silver;
    }
    div#total{
        padding: 20px 0;
        text-align: end;
    }
    div#pied{
        background: #232323;
        height: 90px;
        border-radius: 0 0 20px 20px;
    }";
$html = "
<div id='corps'>
    <div id='entete'>
        <h2>Eléctricité & Eau</h2>
    </div>
    <div id='titre'>
        <h2>Facture</h2>
        <p>Facture n° " . $eau['codefacture'] . "</p>
    </div>
    <hr>
    <div id='contenu'>
        <p>
            Relevé du " . Controller::convert_data($date) . "<br>
            Facturé au client : " . $_SESSION['id_cli_vrai'] . " <br>
            Nom du client : " . ucfirst($_SESSION['nom_cli_vrai']) . " <br>
            Adresse de l'installation : " . ucfirst($client['quartier']) . " <br><br>
            Compteur d'eau n° " . $eau['compteur'] . " <br>
            Compteur d'éléctricité n° " . $elec['compteur'] . " <br>
        </p>
    </div>
    <div id='table'>
        <table>
            <thead>
                <tr>
                    <th></th>
                    <th>Eléctricité</th>
                    <th>Eau</th>
                </tr>
            </thead>
            <tbody>
                <tr class='bord'>
                    <th>Prix unitaire (ar)</th>
                    <td>" . $elec['pu'] . "</td>
                    <td>" . $eau['pu'] . "</td>
                </tr>
                
                <tr>
                    <th>Valeur</th>
                    <td>" . $elec['valeur'] . " kWh</td>
                    <td>" . $eau['valeur'] . " m<sup>3</sup></td>
                </tr>
                
                <tr class='bord'>
                    <th>TOTAL</th>
                    <td>" . $elec['pu'] * $elec['valeur'] . " </td>
                    <td>" . $eau['pu'] * $eau['valeur'] . " </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div id='total'>
        <p>TOTAL : " . $elec['pu'] * $elec['valeur'] + $eau['pu'] * $eau['valeur'] . " ar</p>
    </div>
    <hr>
    <div id='foot'>
        <p>
            Paiement à partir de : " . Controller::convert_data($eau['date']) . "<br>
            jusqu'au " . Controller::convert_data($elec['date']) . " au plus tard
        </p>
    </div>
    <div id='pied'></div>
</div>";
?>
<div class="row">
    <div class="col-sm-12 col-md-2 p-5">
        <a href="?p=facture&action=index" class="btn btn-sm btn-primary">Retour</a>
        <form action="index.php?p=facture&action=imprime" method="post">
            <textarea name="css" class="d-none"><?= $css ?></textarea>
            <textarea name="html" class="d-none"><?= $html ?></textarea>
            <input type="hidden" name="date_re" value="<?= $date ?>">
            <button type="submit" class="btn btn-primary btn-sm my-2">
                <img src="../view/outil/img/pdf.png" alt="icone" style="width:20px;">
                Générer
            </button>
        </form>
        <a class="btn btn-danger fw-bold btn-sm" href="?p=facture&action=mail&id=<?= $eau['codefacture'] ?>&datefacture=<?= $date ?>">
            <img src="../view/outil/img/warn.png" alt="icone" style="width:20px;"> Avertir
        </a>
    </div>
    <div class="col-sm-12 col-md-8 bg-white">
        <div class="bg-dark px-5 py-2 text-white text-end" style="margin:0 -12px;border-radius:0 0 0 60%">
            <h2><img src="../view/outil/img/logo.png" alt="icone" style="width:50px;margin-bottom:15px;">Eléctricité & Eau</h2>
        </div>
        <div class="row">
            <div class="col"></div>
        </div>
        <div class="m-1">
            <h2 class="mx-5">Facture</h2>
            <p class="mx-5">facture n° <?= $eau['codefacture'] ?></p>
            <hr>
            <div class="row">
                <div class="col mx-5">
                    <p>
                        Relevé du <?= Controller::convert_data($date) ?><br>
                        Facturé au client : <b><?= $_SESSION['id_cli_vrai'] ?></b><br>
                        Nom du client : <b><?= ucfirst($_SESSION['nom_cli_vrai']) ?></b><br>
                        Adresse de l'installation : <?= ucfirst($client['quartier']) ?>
                    </p>
                    <p>
                        Compteur d'eau n° : <?= $eau['compteur'] ?><br>
                        Compteur d'éléctricité n° : <?= $elec['compteur'] ?>
                    </p>
                </div>
                <div class="col">
                    <p>
                        Date de presentation : <?= Controller::convert_data($eau['date']) ?><br>
                        Date limite de paiement : <?= Controller::convert_data($elec['date']) ?><br>
                    </p>
                </div>
            </div>
        </div>
        <div class="mx-5">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th></th>
                        <th>Eléctricité</th>
                        <th>Eau</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>Prix unitaire (ar)</th>
                        <td><?= $elec['pu'] ?></td>
                        <td><?= $eau['pu'] ?></td>
                    </tr>
                    <tr>
                        <th>Valeur</th>
                        <td><?= $elec['valeur'] . ' kWh' ?></td>
                        <td><?= $eau['valeur'] . ' m<sup>3</sup>' ?></td>
                    </tr>
                    <tr>
                        <th>Total (ar)</th>
                        <td><?= $elec['pu'] * $elec['valeur'] ?></td>
                        <td><?= $eau['pu'] * $eau['valeur'] ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="mx-5 my-5">
            <p class="text-end">TOTAL : <?= $elec['pu'] * $elec['valeur'] + $eau['pu'] * $eau['valeur'] ?> ar</p>
        </div>
        <hr>
        <div class="bg-dark p-4 text-white" style="margin:0 -12px;height:80px;border-radius:0 60% 0 0"></div>
    </div>
</div>
<?php
require_once '../view/releve/annonce.php';
?>




