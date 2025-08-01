<?php
require_once '../view/outil/outil/head.php';
require_once '../view/outil/outil/header.php';
?>
<div style="background:linear-gradient(to bottom, blue, dodgerblue);border-radius:0 0 0 20%"> 
<a href="../../php_dark/public" class="btn" style="display:block;background:dodgerblue;color:white;font-weight:bold;height:20px;width:80px;text-align:center;border-radius: 0 0 20px 0"></a>
<div class="container px-4 py-5 style">
  <div style="background:rgba(5, 22, 255, 0.58);padding:10px;border-radius:10px;text-shadow: 0 0 3px dodgerblue">
    <h6 class="pb-2 border-bottom text-white fw-bold fs-4">Gestion de payement d'eau et d'éléctricité</h6>
  </div>
    <div class="row g-4 py-5 row-cols-1 row-cols-lg-3">
      <div class="col d-flex align-items-start">
        <div style="background:rgba(5, 22, 255, 0.58);border-radius:10px;box-shadow: 0 0 5px white">
          <h3 class="fs-2 text-white fw-bold mx-3">Compteur</h3>
          <div class="img mx-3">
            <img src="../view/outil/img/compteur_v.jpeg" alt="" style="border-radius:5px;height:200px;">
          </div>
          <p class="m-3 text-white mt-2 fw-light">Le section compteur gère les données des compteurs des clients .</p>
        </div>
      </div>
      <div class="col d-flex align-items-start">
        <div style="background:rgba(5, 22, 255, 0.58);border-radius:10px;box-shadow: 0 0 5px white">
          <h3 class="mx-3 fs-2 text-white fw-bold">Relevé</h3>
          <div class="mx-3 img">
            <img src="../view/outil/img/releve.png" alt="" style="border-radius:5px;height:200px;">
          </div>
          <p class="mx-3 text-white mt-2 fw-light">La section relevé gère les relevé de consommation d'eau et d'éléctricité des clients</p>
        </div>
      </div>
      <div class="col d-flex align-items-start">
        <div style="background:rgba(5, 22, 255, 0.58);border-radius:10px;box-shadow: 0 0 5px white">
          <h3 class="mx-3 fs-2 text-white fw-bold">Payement</h3>
          <div class="img mx-3">
            <img src="../view/outil/img/payer.webp" alt="" style="border-radius:5px;height:200px; width:250px">
          </div>
          <p class="mx-3 text-white mt-2 fw-light">La section payement gère les payements des factures de chaque client.</p>
        </div>
      </div>
    </div>
  </div>
  </div>