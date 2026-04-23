<style>
    .equal {
      display: flex;
      display: -webkit-flex;
      flex-wrap: wrap;
      align-items: stretch;
    }

    .close {
        float: right;
        font-size: 30px;
        font-weight: 700;
        line-height: 1;
        color: #000;
        text-shadow: 0 1px 0 #fff;
        background-color: transparent;
        border: 0px transparent;
        position: relative;
        top: -10px;
        right: -20px;
        opacity: 0.75;
    }

    .close:hover {
        color: #af1619;
    }

</style>
<div class="modal fade in" id="modal-popup" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body" style="padding: 0px;">
        <div class="container-fluid">
            <div class="row equal">
                <div class="col-md-6" style="padding: 0px; border-top-left-radius: 6px; border-bottom-left-radius: 6px; background-image: url(<?php echo $global_public_repo.'/'.$POPUP["IMAGEN"]?>);background-size: cover;background-position: 50% 50%;background-repeat: no-repeat;">
                </div>
                <div class="col-md-6" style="padding: 1.25em 2.5em;">
                    <!-- data-bs-dismiss parece estar obsoleto, pero funciona aquí -->
                    <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                    <h2 style="text-align: center; font-size: 30px; color: #232323; line-height: 50px; font-weight: 600; padding-bottom: 0.5em;"><?php echo $POPUP["TITULO"]?></h2>
                    <?php if( !empty($POPUP["SUBTITULO"].trim()) ):?>
                        <h4 class="subheading"style="text-align: center; font-size: 30px; color: #232323; line-height: 45px; padding-bottom: 0.5em;"><?php echo $POPUP["SUBTITULO"]?></h4>
                    <?php endif ?>
                    <p class="feature-text" style="font-size: 16px; text-align: center; padding-bottom: 0.5em;"><?php echo $POPUP["TEXTO"]?></p>
                    <div style="text-align: center; margin: 30px 0px">
                        <?php if ($POPUP["BOTON_TEXTO"] != ""): ?>
                            <a href="<?php echo $POPUP["BOTON_LINK"]?>" class="btn btn-main"><?php echo $POPUP["BOTON_TEXTO"]?></a>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        $(window).load(function() {
            let now = new Date();
            let popup_fecha = new Date(localStorage.getItem("popup-fecha"));
            popup_fecha.setMinutes(popup_fecha.getMinutes() + 30);

            /*$('#modal-popup').modal({
                backdrop: 'static',
                keyboard: false
            })*/

        <?php if($POPUP["ACTIVO"]): ?>
            localStorage.setItem("popup-fecha", now);
            if (popup_fecha < now) {
                localStorage.setItem("popup", "mostrar");
            }
            if (localStorage.getItem("popup") != "no-mostrar") {
                setTimeout(function() {
                    $("#modal-popup").modal("show");
                }, 500);
                
                localStorage.setItem("popup", "no-mostrar");
            }
        <?php else: ?>
            localStorage.setItem("popup", "mostrar");
        <?php endif; ?>
        });
        

    });
    
    
</script>
