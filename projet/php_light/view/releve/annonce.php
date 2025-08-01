<script>
    document.addEventListener("DOMContentLoaded",function(){
        <?php if (isset($_SESSION['message'])):?>
        var mymodal = new bootstrap.Modal(document.getElementById("message"));
        mymodal.show();
        <?php 
        endif; 
        $message = $_SESSION['message'];
        unset($_SESSION['message'])?> 
    })
</script>


<div class="modal fade" id="message" tabindex="-1" aria-labelledby="modal_annonce" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-bg-dark text-white fw-bolder">
                <h4 class="modal-title fs-4" id="confirme_label"> Annonce </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-floating">
                    <p for="floatingInput"><?= $message; ?></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark" data-bs-dismiss="modal" aria-label="Close">Quitter</button>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded",function(){
        <?php if (isset($_SESSION['somme_f'])):?>
        var mymodal = new bootstrap.Modal(document.getElementById("somme_f"));
        mymodal.show();
        <?php 
        endif; 
        $message = $_SESSION['somme_f'];
        unset($_SESSION['somme_f'])?> 
    })
</script>


<div class="modal fade" id="somme_f" tabindex="-1" aria-labelledby="modal_annonce" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-bg-primary text-white fw-bolder">
                <h4 class="modal-title fs-4" id="confirme_label"> Annonce </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-floating">
                    <p for="floatingInput" style="font-family:'Time new Roman'"><?= $message; ?></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" aria-label="Close">Quitter</button>
            </div>
        </div>
    </div>
</div>