<style>
    .equal {
      display: flex;
      display: -webkit-flex;
      flex-wrap: wrap;
      align-items: stretch;
    }
    .close:hover
    {
        background-color: rgb(186 204 165 / 57%);
    }
</style>
<div class="modal fade in" id="modal-popup" tabindex="-1" role="dialog" style="background-color: rgb(186 204 165 / 57%)">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body" style="padding: 0px;">
        <div class="container-fluid">
            <div class="row equal">
                <div class="col-md-6" style="padding: 0px; border-top-left-radius: 6px; border-bottom-left-radius: 6px; background-image: url(<?php echo $global_public_repo.'/'.$POPUP["IMAGEN"]?>);background-size: cover;background-position: 50% 50%;background-repeat: no-repeat;">
                </div>
                <div class="col-md-6" style="padding: 0px 15px; background-image: linear-gradient(195deg, rgba(125,160,126,0.577468487394958) 35%, rgba(186,204,160,0.7315301120448179) 72%)">
                    <button type="button" class="close" data-dismiss="modal" style="font-size: 30px; opacity: .7; top: 1%; left: 93%;color: #28340a;">&times;</button>
                    <h2 style="text-align: center; font-size: 35px; color: #232323; line-height: 50px; font-weight: 600; margin-top: 50px;"><?php echo $POPUP["TITULO"]?></h2>
                    <h4 class="subheading"style="text-align: center; font-size: 30px; color: #232323; line-height: 45px; margin-top: 30px;"><?php echo $POPUP["SUBTITULO"]?></h4>
                    <p class="feature-text" style="text-align: center; margin-top: 30px;"><?php echo $POPUP["TEXTO"]?></p>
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
    let now = new Date();
    let popup_fecha = new Date(localStorage.getItem("popup-fecha"));
    popup_fecha.setMinutes(popup_fecha.getMinutes() + 30);
    <?php
        if ($POPUP["ACTIVO"]) {
            ?>  localStorage.setItem("popup-fecha", now);
          <?php
            echo 'if (popup_fecha < now) {';
            echo 'localStorage.setItem("popup", "mostrar");';
            echo '}';
            echo 'if (localStorage.getItem("popup") != "no-mostrar") {';
            echo '    $("#modal-popup").modal("show");';
            echo '    localStorage.setItem("popup", "no-mostrar");';
            echo '}';
        }
        else{
            echo 'localStorage.setItem("popup", "mostrar");';
        }
    ?>
</script>
