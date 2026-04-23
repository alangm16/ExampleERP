
    <!--====================  header area ====================-->

    

    <!--====================  End of header area  ====================-->
    <!--====================  breadcrumb area ====================-->

    <div class="breadcrumb-area section-space--breadcrumb" style="padding-top: 110px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 mt-5">
                    <!--=======  breadcrumb wrapper  =======-->

                    <div class="breadcrumb-wrapper">
                        <h3 class="page-title">Contáctanos</h3>
                        <ul class="breadcrumb-list">
                            <li><a href="#">Inicio</a></li>
                            <li class="active">Contáctanos</li>
                        </ul>
                    </div>

                    <!--=======  End of breadcrumb wrapper  =======-->
                </div>
            </div>
        </div>
    </div>

    <!--====================  End of breadcrumb area  ====================-->

    <!--====================  page content wrapper ====================-->

    <div class="page-content-wrapper">


        <!--=======  contact icon text  =======-->

        <div class="contact-icon-text-area section-space">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <!--=======  contact icon text wrapper  =======-->

                        <div class="contact-icon-text-wrapper">
                            <div class="row">
                                <div class="col-sm-4">
                                    <!--=======  single contact icon text  =======-->

                                    <div class="single-contact-icon-text">
                                        <div class="single-contact-icon-text__icon">
                                            <i class="fa fa-map-marker"></i>
                                        </div>
                                        <h3 class="single-contact-icon-text__title">DIRECCIÓN</h3>
                                        <p class="single-contact-icon-text__value">Calle Marcos N. Méndez #32 col. San Sebastián Tecoloxtitlan, alcaldía Iztapalapa, CP. 09520</p>
                                    </div>

                                    <!--=======  End of single contact icon text  =======-->
                                </div>
                                <div class="col-sm-4">
                                    <!--=======  single contact icon text  =======-->

                                    <div class="single-contact-icon-text">
                                        <div class="single-contact-icon-text__icon">
                                            <i class="fa fa-phone"></i>
                                        </div>
                                        <h3 class="single-contact-icon-text__title">TELÉFONOS</h3>
                                        <p class="single-contact-icon-text__value"> 55 2237 2598 / 56 1720 4781</p>
                                    </div>

                                    <!--=======  End of single contact icon text  =======-->
                                </div>
                                <div class="col-sm-4">
                                    <!--=======  single contact icon text  =======-->

                                    <div class="single-contact-icon-text">
                                        <div class="single-contact-icon-text__icon">
                                            <i class="fa fa-envelope"></i>
                                        </div>
                                        <h3 class="single-contact-icon-text__title">CORREO ELECTRÓNICO</h3>
                                        <p class="single-contact-icon-text__value">ventas@plegacity.com</p>
                                    </div>

                                    <!--=======  End of single contact icon text  =======-->
                                </div>
                            </div>
                        </div>

                        <!--=======  End of contact icon text wrapper  =======-->
                    </div>
                </div>
            </div>
        </div>

        <!--=======  End of contact icon text  =======-->

        <!--=======  contact form with content  =======-->

        <div class="contact-form-content-area section-space--contact-form">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <!--=======  contact form content wrapper  =======-->

                        <div class="contact-form-content-wrapper">
                            <div class="row">
                                <div class="col-md-8">
                                    <!--=======  contact form wrapper  =======-->

                                    <div class="contact-form-wrapper" id="vue-content1">
                                        <form>
                                            <div class="row">
                                                <div class="col-lg-6 col-sm-6" >
                                                    <input type="text" placeholder="Nombre*" name="customerName" id="customername" required="" v-model="form.nombre">
                                                </div>
                                                <div class="col-lg-6 col-sm-6">
                                                    <input type="text" placeholder="Correo*" name="customerEmail" id="customerEmail" required="" v-model="form.correo">
                                                </div>
                                                
                                                <div class="col-lg-12">
                                                    <textarea cols="30" rows="10" placeholder="Mensaje*" name="contactMessage" id="contactMessage" required="" v-model="form.mensaje"></textarea>
                                                </div>
                                                <div class="col-lg-12">
                                                    <button type="submit" v-on:click="enviar_mensaje" id="submit" class="theme-button"> ENVIAR MENSAJE</button>
                                                </div>
                                            </div>
                                        </form>
                                        <p class="form-messege"></p>
                                    </div>


                                    <!--=======  End of contact form wrapper  =======-->
                                </div>

                                <div class="col-md-4">
                                    <!--=======  contact form content  =======-->

                                    <div class="contact-form-content">
                                        <p>Si tienes dudas o comentarios sobre alguno de nuestros productos, no dudes en escribirnos. En cuanto recibamos tu mensaje nos pondremos en contacto contigo.</p>

                                        <ul class="social-links">
                                            <li><a href="https://www.facebook.com/plegacity"><i class="fa fa-facebook"></i></a></li>
                                            <li><a href="https://www.instagram.com/plegacity"><i class="fa fa-linkedin"></i></a></li>
                                        </ul>
                                    </div>

                                    <!--=======  End of contact form content  =======-->
                                </div>
                            </div>
                        </div>

                        <!--=======  End of contact form content wrapper  =======-->
                    </div>
                </div>
            </div>
        </div>

        <!--=======  End of contact form with content  =======-->


        <!--=======  map area  =======-->

        <div class="box-layout-map-area section-space">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <!--=======  box layout map container  =======-->

                        <div class="box-layout-map-container">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3764.208319274571!2d-99.02365918509446!3d19.360130486925573!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTnCsDIxJzM2LjUiTiA5OcKwMDEnMTcuMyJX!5e0!3m2!1ses!2smx!4v1623284079300!5m2!1ses!2smx" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </div>

                        <!--=======  End of box layout map container  =======-->
                    </div>
                </div>
            </div>
        </div>

        <!--=======  End of map area  =======-->

    </div>

    <!--====================  End of page content wrapper  ====================-->

    <!--====================  footer ====================-->

   

    <!--====================  End of footer  ====================-->
    
    <!--=======  search overlay  =======-->

    <div class="search-overlay" id="search-overlay">

        <!--=======  close icon  =======-->

        <span class="close-icon search-close-icon">
        <a href="javascript:void(0)" id="search-close-icon">
            <i class="pe-7s-close"></i>
        </a>
    </span>

        <!--=======  End of close icon  =======-->

        <!--=======  search overlay content  =======-->

        <div class="search-overlay-content">
            <div class="input-box">
                <form action="#">
                    <input type="search" placeholder="Search Products...">
                </form>
            </div>
            <div class="search-hint">
                <span># Hit enter to search or ESC to close</span>
            </div>
        </div>

        <!--=======  End of search overlay content  =======-->
    </div>

    <!--=======  End of search overlay  =======-->
    <!-- scroll to top  -->
    <button class="scroll-top">
        <i class="fa fa-angle-up"></i>
    </button>
    <!-- end of scroll to top -->
    <!--=============================================
    =            JS files        =
    =============================================-->

<script>
    axios.defaults.headers.common['token'] = global_token;

    var app= new Vue({
        el: '#vue-content1',
        data:{
            message: 'Hola vue!',
            busqueda:'',
            params:"",
            form:{
                nombre: null,
                correo: null,
                mensaje: null,
            }
        },
        mounted: function(){
            this.init();
        },
        methods:{
            init:function(){
                console.log("ok VUE")
            },
            enviar_mensaje: function(){
                
                if (this.form.nombre == ''){return;}
                if (this.form.correo == ''){return;}
                if (this.form.mensaje == ''){return;}

                this.params= this.params + "nombre="+this.form.nombre;
                this.params= this.params + "&apellidos=";
                this.params= this.params + "&correo="+ this.form.correo;
                this.params= this.params + "&celular=";
                this.params= this.params + "&mensaje="+this.form.mensaje.replace(/\n/g,"<br/>");
                axios.get(global_apiserver + "/public/website/sendmail/?"+this.params)
                .then(response => {
                    console.log(response);
                    if(response.data.response== "ok"){
                    swal.fire('¡Muy bien!', 'Se ha enviado tu mensaje', 'success');
                 }
                })
                .catch(function(error){
                    console.log(error);
                })
            }

        }

    })

</script>


    <!-- Vendor JS -->
    <script src="assets/js/vendors.js"></script>

    <!-- Active JS -->
    <script src="assets/js/active.js"></script>

    <!-- Ajax Mail JS -->
    <script src="assets/js/ajax-mail.js"></script>

    <!-- Google Map -->
    <script src="../../maps/api/js-1?sensor=false&libraries=geometry&v=3.22&key=AIzaSyChs2QWiAhnzz0a4OEhzqCXwx_qA9ST_lE"></script>

    <!-- Map JS -->
    

    <!--=====  End of JS files ======-->
