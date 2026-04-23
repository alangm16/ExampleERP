<style>
        @media (min-width: 1029px) {
            #support > a {
                position:absolute!important;
                bottom: 0!important;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/MaterialDesign-Webfont/3.6.95/css/materialdesignicons.min.css" integrity="sha512-39DDx61nq20Rx77kG0hg8VgrJHXNH/nPVnx6XfHyfdL4A+v5dk8EVFtc4mcgapqcd2aV9aS6Lfth9/vJdGVNKA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <div id="left-side-menu" class="left-side-menu">

        <div class="h-100" data-simplebar="">

            <!-- User box -->
            <div class="user-box text-center">

                <img src="<?= $img_user_panel ?>" alt="user-img" title="" class="rounded-circle img-thumbnail avatar-md img-panel-sesion">
                <div class="dropdown">
                    <a href="#" class="user-name dropdown-toggle h5 mt-2 mb-1 d-block" data-bs-toggle="dropdown" aria-expanded="false"><?= $_SESSION["usuario"]->NOMBRE ?></a>
                    <div class="dropdown-menu user-pro-dropdown">

                        <!-- item-->
                        <a href="../login/access?logout=true" class="dropdown-item notify-item">
                            <i class="fe-log-out me-1"></i>
                            <span>{{text.SignOff}}</span>
                        </a>

                    </div>
                </div>

                <p class="text-muted left-user-info"><?= $_SESSION["usuario"]->EMAIL ?></p>

            </div>


            <!--- Sidemenu-Private -->
            <div id="sidebar-menu">

                <ul id="side-menu">

                    <li>

                        <a href="#buzz-cards-private" data-bs-toggle="collapse" class="collapse-mode">
                            <i class="mdi mdi-account-card-details"></i>
                            <span> {{text.PresentationCard}} </span>
                            <span class="menu-arrow"></span>
                        </a>

                        <div class="collapse" id="buzz-cards-private">

                            <ul class="nav-second-level">

                                <li>
                                    <a href="../buzz-private/<?= $_REQUEST['permalink'] ?>"> {{text.General}} </a>
                                </li>
                                <li>
                                    <a href="../buzz-redes/<?= $_REQUEST['permalink'] ?>"> {{text.SocialMedia}} </a>
                                </li>

                                <li>
                                    <a href="../tarjeta-contacto/<?= $_REQUEST['permalink'] ?>"> {{text.NewContact}} </a>
                                </li>
                                <li>
                                    <a href="../trendy-card/<?= $_REQUEST['permalink'] ?>"> {{text.ConnectBuzz}} </a>
                                </li>
                                <li>
                                    <a href="../buzz-mis-tarjetas/<?= $_REQUEST['permalink'] ?>"> {{text.MyCards}} </a>
                                </li>
                                <!-- <li>
                                    <a href="../buzz-redireccion/<?= $_REQUEST['permalink'] ?>"> Redirección </a>
                                </li> -->

                            </ul>
                            
                        </div>

                    </li>
<!--                 </ul>
                <ul id="side-menu"> -->


                <li v-show="parseInt(habilitar_seccion_sitio_web) === 1" >   
                        <a href="#buzz-cards1" data-bs-toggle="collapse" class="collapse-mode" > <!--v-if="parseInt(perfil_publico) === 1"-->
                            <i class="mdi mdi-account-circle"></i>
                            <span>{{text.ProfilePublic}}</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="buzz-cards1"> <!--v-if="parseInt(perfil_publico) === 1"-->
                            <ul class="nav-second-level">
                                <li>
                                    <a href="../buzz-public/<?= $_REQUEST['permalink'] ?>">{{text.General}}</a>
                                </li>
                                <li>
                                    <a href="../buzz-mosaics/<?= $_REQUEST['permalink'] ?>">{{text.Gadgets}}</a>
                                </li>
                                <!-- <li>
                                    <a href="../buzz-reservaciones/<?= $_REQUEST['permalink'] ?>">Reservaciones</a>
                                </li>     -->
                            </ul>                              
                        </div>
                    </li>
             
                        
                    <li id="subscription">

                    <!-- <a href="../suscripcion/<?= $_REQUEST['permalink'] ?>" >
                        <i class="mdi mdi-debug-step-out"></i>
                        <span> Suscripción </span>
                    </a> -->
                    
                    </li>
                    <li id="subscription">

                        <a href="../soporte/<?= $_REQUEST['permalink'] ?>" >
                            <i class="mdi mdi-help-circle"></i>
                            <span> {{text.Support}} </span>
                        </a>
                        
                    </li>

                    <li class="mx-3 my-4">
                        <div style="width:77px !important">
                            <select class="form-select" v-model="language" @change="ChangeTrans">
                                <option value="es" class="text-center fw-bold text-dark">ES</option>
                                <option value="en" class="text-center fw-bold text-dark">EN</option>
                                <option value="de" class="text-center fw-bold text-dark">DE</option>
                            </select>
                        </div>
                    </li>

                </ul>

                

                
            </div>



            <div class="clearfix"></div>

        </div>
        <!-- Sidebar -left -->
    </div>
   
    