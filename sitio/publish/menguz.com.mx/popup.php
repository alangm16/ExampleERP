<style>
    .equal {
      display: flex;
      display: -webkit-flex;
      flex-wrap: wrap;
      align-items: stretch;
    }
.btn-mayor-edad {
  background-color: #4d0322;
  display: inline-block;
  line-height: 1;
  padding: 15px 40px;
  color: #ffffff;
  position: relative;
}
.btn-mayor-edad:hover {
  background-color: #76133D;
}
.btn-menor-edad {
  background-color: #171717;
  display: inline-block;
  line-height: 1;
  padding: 15px 40px;
  color: #ffffff;
  position: relative;
}
.btn-menor-edad:hover {
  background-color: #4B4A4A;
}
.background-modal
{
    background-color: #4d0322;
    /*Con color logo de menguz
     background-image: linear-gradient(57deg,rgba(162,24,48,1.00) 11%,rgba(23,23,23,1.00) 60%);
     Color botones de menguz
 background-image: linear-gradient(57deg,rgba(77,3,34,1.00) 11%,rgba(23,23,23,1.00) 60%);*/
}
</style>
<!-- id="modal-popup"-->
<div class="modal fade" id="modal-popup" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header justify-content-center background-modal">
                <hr width="15%" size="4" style="background-color: #FFFFFF;" />
                <a class="logo">
                    <img src="<?php echo $ref_rel;?>assets/img/menguz/whitewslogan.svg" alt="Menguz Logo" style="position: relative; width: 40%; left: 30%;">
                </a>
                <hr width="15%" size="4" style="background-color: #FFFFFF;" />
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <h1><?php echo $POPUP["TITULO"]?></h1>
                        <p>Únicamente vendemos bebidas  a <b>MAYORES DE 18 AÑOS.</b></p>
                        <h6><?php echo $POPUP["TEXTO"]?></h6>
                    </div>
                </div>
                <div class="modal-footer justify-content-center" >
                    <a class="btn-mayor-edad font-weight-bold" href="#" onClick="window.location.reload();return false;">Soy mayor de 18 años</a>
                    <a class="btn-menor-edad font-weight-bold" href="http://alcoholinformate.org.mx/consumoresponsable/" data-dismiss="modal" >Soy menor de edad</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    <?php
        if ($POPUP["ACTIVO"]) {
            echo 'if (sessionStorage.getItem("popup") != "no-mostrar") {';
            echo '  $(window).load(function() {';
            echo ' $("#modal-popup").modal("show");});';
            echo '    sessionStorage.setItem("popup", "no-mostrar");';
            echo '}';
        }
        else{
            echo 'sessionStorage.setItem("popup", "mostrar");';
        }
    ?>
</script>
