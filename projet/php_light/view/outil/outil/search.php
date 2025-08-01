<style>
    #chercher{
        background: linear-gradient(to bottom, rgb(16, 76, 255), dodgerblue);
        border-radius:0 0 10vw 10vw ;
    }
</style>
<div class="row" id="chercher">
    <div class="col-md-6"></div>
    <div class="col-md-5 mx-1 my-4">
        <div class="search">
            <form action="?p=<?= $content ?>&action=<?= $mon_action ?>&id=<?= @$code ?>" method="post">
            <div class="btn-group w-100 col">
                <div class="form-floating col-10">
                    <input type="search" class="form-control search" name="recherche" id="floatingInput" placeholder="chercher" style="border-radius:6px 0 0 6px">
                    <label for="floatingInput">chercher ?</label>
                </div>
                <button class="btn btn-primary text-light col-2" type="submit" name="btnSearch"><img src="../view/outil/img/search_.png" alt="icon" width="24px"></button>
            </div>
            </form>
        </div>
    </div>
</div> 