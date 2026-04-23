<div class="gdlr-core-page-builder-body">

    <div class="gdlr-core-pbf-wrapper " style="padding: 250px 0px 60px 0px;" data-skin="Dark" id="gdlr-core-wrapper-1">
        <div class="gdlr-core-pbf-background-wrap">
            <div class="gdlr-core-pbf-background gdlr-core-parallax gdlr-core-js" style="background-image: url(<?=$ref_rel?>assets/upload/page-title-background.jpg);background-size: cover;background-position: center;" data-parallax-speed="0.3"></div>

        <!-- <div class="gdlr-core-pbf-wrapper " style="padding: 250px 0px 60px 0px;" data-skin="Dark" id="gdlr-core-wrapper-1">
            <div class="gdlr-core-pbf-background-wrap">
                <div class="gdlr-core-pbf-background gdlr-core-parallax gdlr-core-js gradback" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["BOLETIN"]["header-Fondo"][0]; ?> );background-size: cover;background-position: center;" data-parallax-speed="0.3"></div>
            </div>
            <div class="gdlr-core-pbf-wrapper-content gdlr-core-js " data-gdlr-animation="fadeInUp" data-gdlr-animation-duration="600ms" data-gdlr-animation-offset="0.8">
                <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-container">
                    <div class="gdlr-core-pbf-element">
                        <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix  gdlr-core-left-align gdlr-core-title-item-caption-bottom gdlr-core-item-pdlr">
                            <div class="gdlr-core-title-item-title-wrap ">
                                <h3 class="gdlr-core-title-item-title gdlr-core-skin-title " style="font-size: 75px;font-family: Myriad Pro Bold;font-weight: 600;letter-spacing: 0px;text-transform: none;"><?php echo $SECCIONES["BOLETIN"]["header-titulo"][0]; ?> <span class="gdlr-core-title-item-title-divider gdlr-core-skin-divider"></span></h3></div><span class="gdlr-core-title-item-caption gdlr-core-info-font gdlr-core-skin-caption" style="font-size: 25px;font-family: Ghotam-Medium;"><?php echo $SECCIONES["BOLETIN"]["header-sub-titulo"][0]; ?> </span></div>
                    </div>
                </div>
            </div> -->

        </div>
        <div class="gdlr-core-pbf-wrapper-content gdlr-core-js " data-gdlr-animation="fadeInUp" data-gdlr-animation-duration="600ms" data-gdlr-animation-offset="0.8">
        <div class="gdlr-core-pbf-element">
        <div class="gdlr-core-price-table-item gdlr-core-item-pdlr gdlr-core-item-pdb clearfix" style="display: flex; margin-top: 90px; margin-bottom: 70px;">
            <div class="gdlr-core-price-table-column gdlr-core-column-20" style="display: block; margin-left: auto; margin-right: auto;">
                <div class="gdlr-core-price-table gdlr-core-active">
                    <div class="gdlr-core-price-table-head">
                        <div class="gdlr-core-price-table-icon">
                            <a href="index.html"><img src="<?=$ref_rel?>assets/images/logolight.png" alt="" width="211" height="48"></a>
                        </div>
                        <div style="color: #ffffff; font-size: 16px; font-family: Myriad Pro Regular; font-weight: bold">
                            Utiliza tu correo electrónico para <br> subscribirte al boletín de noticias de Tesselum.
                        </div>
                    </div>
                    <div class="input-group" id="vue-subscription" style="padding-top: 50px;">
                        <form class="form contact-us-form" @submit.prevent="sendMail" action="#" method="post">
                            <input type="email"  id="input-email"  autocomplete="off" placeholder="Correo Electrónico">
                            <input type="submit" value="Subscríbete" type="submit" style="font-family: Ghotam-Medium;">
                        </form>
                    </div>
                
                </div>
            </div>
        </div>
        </div>   
        </div>
    </div>
         
</div>

<script>

axios.defaults.headers.common['token'] = global_token;

var appContacto = new Vue({

    el: "#vue-subscription",
    data: {
    },

    mounted: function() {
        console.log("ok Vue");
    },

    methods:{
        sendMail: function() {

            var email = document.getElementById('input-email');

            if(email.value.trim() == '') {

                return Swal.fire ({
                    icon: 'error',
                    title: '¡Error!',
                    text: 'Debes llenar el campo.',
                });

            }

            axios
                .post(global_apiserver + "/public/website/subscriptor/", {

                    EMAIL: document.getElementById('input-email').value

                })

                .then(res => {

                    //console.table(res.data.data);
                    console.log(res);

                    document.getElementById('input-email').value = ''

                    if(res.data.response == 'success'){

                        return Swal.fire ({
                            icon: 'success',
                            title: '¡Gracias Por Registrarte!',
                            text: 'Tu registro ha sido exitoso.',
                        });

                    } else (res.response == 'error') 

                        return Swal.fire ({
                            icon: 'error',
                            title: 'Correo Registrado',
                            text: 'Al parecer, este correo ya ha sido registrado, utiliza uno nuevo.',
                        });
            
                }).catch(err => {

                    console.log(err);

                })
        },
    }
});

</script>