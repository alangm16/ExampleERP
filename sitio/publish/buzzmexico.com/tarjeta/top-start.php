<style>
    /* 1250
 */

    @media only screen and (max-width: 1250px) {
        .small-a {
            display: none;
            letter-spacing: 0px !important;
        }
    }

    @media only screen and (max-width: 478px) {
        .banner-font {
            padding: 5px 6px;
            letter-spacing: 0px !important;
        }
    }

    @media only screen and (max-width: 442px) {
        .banner-font {
            padding: 5px 3px;
            font-size: 15px;
            letter-spacing: 0px !important
        }
    }

    @media only screen and (max-width: 392px) {
        .banner-font {
            padding: 5px 3px;
            font-size: 14px;
            letter-spacing: 0px !important;
        }
    }

    @media only screen and (max-width: 375px) {
        .banner-font {
            padding: 5px 1px;
            font-size: 13px;
            letter-spacing: 0px !important;
        }
    }

    .titulos {
        display: flex;
        height: 70px;
        position: absolute;
        width: 100%;
        top: 0px;
        z-index: 0;
        align-items: center;
    }

    .hTitle {
        width: 25%;
    }

    @media (min-width:1728px) {
        .hTitle {
            width: 28%;
        }
    }

    .banner-font {
        font-family: Now, sans-serif;
        letter-spacing: 2px;
        color: #ffffff;
        text-align: center;
    }

    .banner-background {
        background: linear-gradient(-45deg, #a65bee, #eea3c8, #75aaff, #cc4757, #edb44c, #57b770
                /* #ee7752, #e73c7e, #23a6d5, #23d5ab */
            );
        background-size: 300% 300%;
        animation: gradient 10s linear infinite;
        /* height: 100vh; */
    }

    @keyframes gradient {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    .banner-font:hover {
        color: white;
        font-size: 105%;
    }
</style>

<div class="navbar-custom" id="">
    <ul class="list-unstyled topnav-menu float-end mb-0">
        <!-- <li>
                <button class="switch" id="switch">
                <span><i class="fas fa-sun"></i></span>
                <span><i class="fas fa-moon"></i></span>
                </button>
            </li> -->
        <li class="dropdown notification-list topbar-dropdown" id="top-side-menu-list">
            <a class="nav-link dropdown-toggle nav-user me-0 waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false" style="z-index: 99;">
                <img src="<?= $img_user_panel ?>" alt="user-image" class="rounded-circle img-panel-sesion">
                <span class="pro-user-name ms-1">
                    <?= $_SESSION["usuario"]->NOMBRE ?> <i class="mdi mdi-chevron-down"></i>
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-end profile-dropdown ">
                <!-- item-->
                <div class="dropdown-header noti-title">
                    <h6 class="text-overflow m-0">{{text.Welcome}}</h6>
                </div>

                <!-- item-->
                <a href="../c/<?= $_REQUEST["permalink"] ?>" target="_blank" class="dropdown-item notify-item">
                    <i class="fe-zap"></i>
                    <span>{{text.MyBuzz}}</span>
                </a>

                <!-- item-->
                <div class="dropdown-item notify-item buzz-profile"> <!--v-if="parseInt(perfil_publico) === 1"--></div>
                <a href="../<?= $_SESSION["usuario"]->PERMALINK_PROFILE ?>" target="_blank" class="dropdown-item notify-item buzz-profile"> <!--v-if="parseInt(perfil_publico) === 1"-->
                    <i class="fe-zap"></i>
                    <span>{{text.BuzzWeb}}</span>
                </a>
                <div class="dropdown-divider"></div>
                <!-- item-->
                <a :href="permalink_empresa ? '../' + permalink_empresa + '/access?logout=true' : '../login/access?logout=true'" class="dropdown-item notify-items">
                    <i class="fe-log-out"></i>
                    <span>{{text.SignOff}}</span>
                </a>
            </div>
        </li>
    </ul>

    <!-- LOGO -->
    <div class="logo-box">
        <a href="../configuracion-perfil/<?= $_REQUEST["permalink"] ?>" class="logo logo-light text-center">
            <span class="logo-sm">
                <img src="../tarjeta/assets-panel/images/logo-sm.png" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="../tarjeta/assets/img/logo-buzz-sm.png" alt="" height="16">
            </span>
        </a>
        <a href="../buzz-private/<?= $_REQUEST["permalink"] ?>" class="logo logo-dark text-center">
            <span class="logo-sm">
                <img id="logo-responsive" src="../tarjeta/assets/img/LogoNegro.png" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img id="logo-head" src="../tarjeta/assets/img/logo-buzz-sm.png" alt="" height="16">
            </span>
        </a>
    </div>

    <ul class="list-unstyled topnav-menu topnav-menu-left mb-0">
        <li>
            <div style="display: flex;">
                <!-- menú de hamburgesa -->
                <button class="button-menu-mobile disable-btn waves-effect" style="z-index: 99;">
                    <i class="fe-menu"></i>
                </button>
                <!-- banner movil-->
                <div id="top-side-menu">
                    <!-- <div v-show="usertipo === 'freemium'">
                            <h4 style="margin-top: 0px; margin-bottom: 0px; " ><a class="page-title-main d-lg-none banner-font banner-background" style=" padding-bottom: 5px; padding-top: 5px; border-radius: 10px; display: inline;" 
                            href="../suscripcion/<?php echo $_REQUEST['permalink'] ?>">Obtén hola.buzz|Pro</a></h4>
                        </div> -->
                </div>

                <div class="titulos" id="top-side-menu-two" data-header-title="<?php echo $headerTitle; ?>">
                    <!-- titulo escritorio-->
                    <div class="hTitle">
                        <h4 class="page-title-main">
                            {{text.ManageBussinesCard}}
                        </h4>
                    </div>
                    <!-- banner escritorio-->
                    <!-- <div v-show="usertipo === 'freemium'">
                                <h4 class="banner"><a class="page-title-main banner-font banner-background" style="padding-bottom: 5px; padding-top: 5px; border-radius: 10px;" href="../suscripcion/<?php echo $_REQUEST['permalink'] ?>">Obtén hola.buzz|Pro<span class="small-a"> por $40.0 MXN mensuales</span></a>  </h4>
                        </div> -->
                </div>
            </div>
        </li>
    </ul>


    <div class="clearfix"></div>


</div>
<script>
    src = "https://kit.fontawesome.com/2c36e9b7b1.js"
    crossorigin = "anonymous"
</script>