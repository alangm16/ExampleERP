 <style>
    .tag-centrar {
        text-align: center !important;
    }
    .tag-a {
        color: #ddd !important;
    }
    .tag-a2 {
        color: white !important;
        font-size: 22px;
        font-weight: bold;
    }
    .encabezados {
        color: white !important;
        font-size: 17px;
        font-weight: bold;
    }
    .aviso-pri {
        display: block;
        text-decoration: none;
        color: #ddd;
        font-size: 15px;
        font-weight: initial;
    }
    .footer-icons{
        width: 28px;
        height: auto;
        margin-right: 5px;
    }
    .footerB-redes {
        border-radius: 4px;
        margin-right: 3px;
        opacity: 0.8;
        border: 0;
        width: 40px;
        aspect-ratio: auto 40 / 40;
        height: 40px;
    }
    .hr {
        padding-top: 12px;
        margin-top: 20px;
        font-size: 13px;
        border-top: 1px solid #969696;
        width: 80%%;
    }
    .aclaracion {
        font-size: 11px;
        text-align: left;
        width: 70%;
        margin-top: 40px;
        color: #C0C0C0;
        line-height: 15px !important;
    }
    .options {
        text-decoration: none;
        color: #ddd;
        font-size: 15px;
    }
    .first-footer .top-footer{
        background: black;
    }
    .twitter-widget.contuct .twitter-area .text h5 a {
        margin-left: 0.5rem;
    }

    .twitter-widget.contuct .twitter-area .text h4{
    margin-left: 1.5rem;
    }

</style>

<!-- START FOOTER -->
        <footer class="first-footer rec-pro">
            <div class="top-footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-1 col-md-1">
                            
                        </div>
                        <div class="col-lg-8 col-md-6">
                            <div class="netabout"> <!-- tag-centrar -->
                                <a href="index.html" class="logo">
                                    <img src="<?php echo $ref_rel;?>assets/images/LOGOS-GOLD.png" alt="13-inversiones-logo" >
                                </a>
                                <p style="font-size: 13px;line-height: 17px;text-align: justify;"><?php echo $SECCIONES["Footer"]["Texto-informacion"][0]; ?></p>
                            </div>
                            <div class="contactus tag-centrar">
                                <ul>
                                    <li>
                                        <div class="info">
                                            <div style="width: 15px;"><i style="width: 15px;" class="fa fa-map-marker" aria-hidden="true"></i></div>
                                            <p class="in-p" style="text-align: left !important;"><?php echo $SECCIONES["Footer"]["Direccion"][0]; ?></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="info">
                                            <div style="width: 15px;"><i style="width: 15px;" class="fa fa-phone" aria-hidden="true"></i></div>
                                            <p class="in-p" style="text-align: left !important;"><?php echo $SECCIONES["Footer"]["Telefono"][0]; ?></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="info">
                                            <div style="width: 15px;"><i style="width: 15px;" class="fa fa-envelope" aria-hidden="true"></i></div>
                                            <p class="in-p ti" style="text-align: left !important;"><?php echo $SECCIONES["Footer"]["E-mail"][0]; ?></p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-1">
                            <div class="navigation">
                                <h3><?php echo $SECCIONES["Footer"]["navegacion"][0]; ?></h3>
                                <div class="nav-footer">
                                    <ul>
                                        <li>
                                            <a href="./inicio"><?php echo $SECCIONES["Footer"]["inicio"][0]; ?></a>
                                        </li>

                                        <li>
                                            <a href="./listado-list"><?php echo $SECCIONES["Footer"]["propiedades"][0]; ?></a>
                                        </li>

                                        <li>
                                            <a href="./sobre-nosotros"><?php echo $SECCIONES["Footer"]["sobre nosotros"][0]; ?></a>
                                        </li>

                                        <li>
                                            <a href="./contacto"><?php echo $SECCIONES["Footer"]["contacto"][0]; ?></a>
                                        </li>

                                        <li>
                                            <a href="./aviso-de-privacidad">Aviso de Privacidad</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="hr">
                                <div style="text-align: center;"><a class="options"> 2022 © Copyright - Todos los derechos reservados.</a></div>
                            </div>
                            <div class="d-flex justify-content-center">
                                <ul class="netsocials">
                                    <li>
                                        <a href="https://www.facebook.com/treceinmobiliaria" target="_blank">
                                        <i class="fa fa-facebook mx-auto" aria-hidden="true"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.instagram.com/inmobiliariatrece/" target="_blank">
                                        <i class="fab fa-instagram mx-auto"></i>
                                        </a>
                                    </li>
                                    <li> <a href="https://api.whatsapp.com/send?phone=522291484033&text=Quisiera%20contactarme%20con%20ustedes" target="_blank">
                                         <i class="fa fa-whatsapp mx-auto"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <a data-scroll="" href="#wrapper" class="go-up"><i class="fa fa-angle-double-up" aria-hidden="true"></i></a>
        </footer>
        
         <!--register form -->
        <div class="login-and-register-form modal">
            <div class="main-overlay"></div>
            <div class="main-register-holder">
                <div class="main-register fl-wrap">
                    <div class="close-reg"><i class="fa fa-times"></i></div>
                    <h3>Welcome to <span>Find<strong>Houses</strong></span></h3>
                    <div class="soc-log fl-wrap">
                        <p>Login</p>
                        <a href="#" class="facebook-log"><i class="fa fa-facebook-official"></i>Log in with Facebook</a>
                        <a href="#" class="twitter-log"><i class="fa fa-twitter"></i> Log in with Twitter</a>
                    </div>
                    <div class="log-separator fl-wrap"><span>Or</span></div>
                    <div id="tabs-container">
                        <ul class="tabs-menu">
                            <li class="current"><a href="#tab-1">Login</a></li>
                            <li><a href="#tab-2">Register</a></li>
                        </ul>
                        <div class="tab">
                            <div id="tab-1" class="tab-contents">
                                <div class="custom-form">
                                    <form method="post" name="registerform">
                                        <label>Username or Email Address * </label>
                                        <input name="email" type="text" onclick="this.select()" value="">
                                        <label>Password * </label>
                                        <input name="password" type="password" onclick="this.select()" value="">
                                        <button type="submit" class="log-submit-btn"><span>Log In</span></button>
                                        <div class="clearfix"></div>
                                        <div class="filter-tags">
                                            <input id="check-a" type="checkbox" name="check">
                                            <label for="check-a">Remember me</label>
                                        </div>
                                    </form>
                                    <div class="lost_password">
                                        <a href="#">Lost Your Password?</a>
                                    </div>
                                </div>
                            </div>
                            <div class="tab">
                                <div id="tab-2" class="tab-contents">
                                    <div class="custom-form">
                                        <form method="post" name="registerform" class="main-register-form" id="main-register-form2">
                                            <label>First Name * </label>
                                            <input name="name" type="text" onclick="this.select()" value="">
                                            <label>Second Name *</label>
                                            <input name="name2" type="text" onclick="this.select()" value="">
                                            <label>Email Address *</label>
                                            <input name="email" type="text" onclick="this.select()" value="">
                                            <label>Password *</label>
                                            <input name="password" type="password" onclick="this.select()" value="">
                                            <button type="submit" class="log-submit-btn"><span>Register</span></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--register form end -->

        <a data-scroll="" href="#wrapper" class="go-up"><i class="fa fa-angle-double-up" aria-hidden="true"></i></a>
        <!-- END FOOTER -->