<?php
    $mois = [
        "janvier","février","mars","avril",
        "mai","juin","juillet","août",
        "septembre","octobre","novembre","décembre"
    ];
?>
<script>
    document.addEventListener("DOMContentLoaded",function(){
        <?php if (isset($_SESSION['date'])):?>
        var mymodal = new bootstrap.Modal(document.getElementById("annonce"));
        mymodal.show();
        <?php 
        endif; 
        unset($_SESSION['date'])?> 
    })
</script>

<form action="?p=client&action=liste_non_paie" method="post">
<div class="modal fade static" id="annonce" tabindex="-1" aria-labelledby="modal_annonce" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-bg-secondary text-white fw-bolder">
                <h4 class="modal-title fs-4" id="confirme_label"> Annonce </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <div class="row">
                    <div class="col-6">
                        <label> Mois </label>  
                        <select name="mois" class="mt-3 w-100 p-1">
                            <?php for($i=1; $i <= 12; $i++): ?>
                                <option value="<?= $i ?>"><?= ucfirst($mois[$i-1]) ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="floatingInput"> Année </label>  
                        <input type="text" value="<?= date("Y") ?>" style="box-shadow:0 0 5px" class="form-control mt-3" name="annee" disabled>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#annonce">Annuler</button>
                <button type="submit" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close">Continuer</button>
            </div>
        </div>
    </div>
</div>
</form>