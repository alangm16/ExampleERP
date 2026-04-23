<div class="modal fade in" id="modal-popup" tabindex="-1" role="dialog" style="background-color: #80823c7a;">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body" style="padding: 0px;">
        <div class="row">
            <div class="col-md-6" style="padding: 0px;">
                <img id="img-popup" src="<?php echo $global_public_repo.'/'.$POPUP["IMAGEN"]?>" style="width: 100%;">
            </div>
            <div class="col-md-6" style="padding: 0px; padding-right: 30px; padding-left: 30px;">
                <button type="button" class="close" data-dismiss="modal" style="font-size: 30px; opacity: .7; padding: 5px 5px;">&times;</button>
                <h2 style="text-align: center; font-size: 50px; color: #232323; line-height: 50px; font-weight: 600; margin-top: 50px;"><?php echo $POPUP["TITULO"]?></h2>
                <h4 style="text-align: center; font-size: 40px; color: #232323; line-height: 45px; margin-top: 45px;"><?php echo $POPUP["SUBTITULO"]?></h4>
                <p style="text-align: center; font-size: 23px; color: #232323;  margin-top: 45px;"><?php echo $POPUP["TEXTO"]?></p>
                <p style="text-align: center;">
                    <?php if ($POPUP["BOTON_TEXTO"] != ""): ?>
                        <button href="<?php echo $POPUP["BOTON_LINK"]?>" class="btn btn-primary" style="position: relative;top: 15px;"><?php echo $POPUP["BOTON_TEXTO"]?></button>    
                    <?php endif ?>
                </p>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
    <?php
        if ($POPUP["ACTIVO"]) {
            echo 'if (sessionStorage.getItem("popup") != "no-mostrar") {';
            echo '    $("#modal-popup").modal("show");';
            echo '    sessionStorage.setItem("popup", "no-mostrar");';
            echo '}';
        }
        else{
            echo 'sessionStorage.setItem("popup", "mostrar");';
        }
    ?>
</script>



