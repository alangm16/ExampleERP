  <style>
    .poppins-regular {
    font-family: Poppins Regular;
    }
    .swal2-title{
        font-family: Poppins Regular !important;
        }
    .swal2-content{
        font-family: Poppins Regular !important;
    }
    .swal2-confirm{
        font-family: Poppins Regular !important;
    }
  </style>
  
  <!--====== PAGE TITLE PART START ======-->
    
    <section class="page-title-area bg_cover" style="background-image: url(assets/images/page-title-bg.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-title-content">
                        <h3 class="title poppins-bold">Verificación</h3>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"></a></li>
                                <li class="breadcrumb-item active" aria-current="page"></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== PAGE TITLE PART ENDS ======-->

    <!--====== CONTACT FORM PART START ======-->
    
    <section class="contact-form-area">
        <div class="container" id="verificacion">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center" v-if="medio_verificar =='correo'">
                        <h3 class="title poppins-medium">Verifica tu correo electrónico</h3>
                        <span class="poppins-regular">Hemos enviado un código para verificar tu email</span>                        
                    </div>
                    <div class="section-title text-center" v-if="medio_verificar =='telefono'">
                        <h3 class="title poppins-medium">Verifica tu teléfono</h3>
                        <span class="poppins-regular">Hemos enviado un código para verificar tu número teléfonico</span>                        
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <form id="contact-form">
                        <div class="conact-form-item">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="input-box mt-20">
                                        <input class="poppins-regular" style="border-radius: 30px;" type="text" placeholder="Código" v-model="inversionista.CODIGO">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="input-box mt-20 text-center">
                                        <button class="main-btn poppins-medium" style="border-radius: 30px;"  type="submit" @click="verificar()">Siguiente</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>