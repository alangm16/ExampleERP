<?php 
    $opts = [
    "http" => [
    "method" => "GET",
    "header" => 
    "token: ".$_SESSION["token"]." \r\n"
    ]];
 ?>  
  <!--Header-->
<?php 
if($_SESSION['logged_in']): ?>
    <style>
        .login{
            display: none;
        }
    </style>
     <?php 
        $valor = $_SESSION["ID"];
        $context = stream_context_create($opts);
        $id_cliente = json_decode(file_get_contents($global_apiserver.'/public/pearo/id_empleado/?id_usuario_publico='.$valor, false, $context));
        //var_dump($id_cliente);
        //obtener datos del empleado
        $empleado = json_decode(file_get_contents($global_apiserver.'/public/pearo/empleado/id/?id='.$id_cliente, false, $context));
        $empleado = $empleado->data[0];
      ?>
<?php else: ?>
    <style>
        .logout{
            display: none;
        }    
    </style>
<?php endif ?>

<?php  

$id_empleado = $_REQUEST["id_empleado"];
//var_dump($id_empleado);


//OBTIENE EL ID DE EMPLEADO
$empleado_1 = file_get_contents($global_apiserver.'/public/pearo/empleado/id/nombre/?id='.$id_empleado, false, $context);
$res = json_decode($empleado_1);
?>
<script src="./perfilEmpleado.js" type="application/javascript"></script>

<header class="bg-top">
        <div class="container bg-transparent">
            <nav class="bg-transparent flex justify-between items-center py-3">
                        <a class="text-3xl font-semibold leading-none" href="<?php echo $ref_rel; ?>inicio">
                            <img class="h-10" src="<?php echo $ref_rel;?>assets/imgs/Pearo-Logo-White.png" alt="">
                        </a>
                        <ul class="hidden lg:flex lg:items-center lg:w-auto lg:space-x-12">
                            <li class="group relative pt-4 pb-4 has-child">
                                <a href="<?php echo $ref_rel; ?>inicio" class="text-sm font-semibold color-a-white">Inicio</a>
                               <!--  <ul class="drop-down-menu min-w-200">
                                    <li>
                                        <a href="index.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Landing page 1</a>
                                    </li>
                                    <li>
                                        <a href="index-2.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Landing page 2</a>
                                    </li>
                                    <li>
                                        <a href="index-3.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Landing page 3</a>
                                    </li>
                                    <li>
                                        <a href="index-4.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Landing page 4</a>
                                    </li>
                                    <li>
                                        <a href="index-5.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Landing page 5</a>
                                    </li>
                                </ul> -->
                            </li> 
                            <li class="pt-4 pb-4">
                                <a class="text-sm font-semibold color-a-white" href="<?php echo $ref_rel; ?>portafolio">Portafolio</a>
                            </li>
                            <li class="pt-4 pb-4">
                                <a class="text-sm font-semibold color-a-white" href="<?php echo $ref_rel; ?>team">Equipo</a>
                            </li>
                            <li class="group relative pt-4 pb-4 has-child">
                                <a class="text-sm font-semibold color-a-white" href="#">Compañía</a>
                                <ul class="drop-down-menu min-w-200">
                                    <li>
                                        <a href="portfolio.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Portfolio</a>
                                    </li>
                                    <li>
                                        <a href="team.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Equipo</a>
                                    </li>
                                    <li>
                                        <a href="testimonials.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Testimonios</a>
                                    </li>
                                    <li>
                                        <a href="pricing.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Precios</a>
                                    </li>
                                    <li>
                                        <a href="faqs.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Preguntas frecuentes</a>
                                    </li>
                                    <li>
                                        <a href="404.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">404</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="group relative pt-4 pb-4 has-child">
                                <a class="text-sm font-semibold color-a-white" href="#">Blog</a>
                                <ul class="drop-down-menu min-w-200">
                                    <li>
                                        <a href="blog.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Category 1</a>
                                    </li>
                                    <li>
                                        <a href="blog-2.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Category 2</a>
                                    </li>
                                    <li>
                                        <a href="blog-single.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Single 1</a>
                                    </li>
                                    <li>
                                        <a href="blog-single-2.html" class="menu-sub-item text-sm text-blueGray-600 hover:text-blueGray-500">Single 2</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="pt-4 pb-4"><a class="text-sm font-semibold color-a-white " href="contact.html">Contacto</a></li>
                        </ul>
                        <!-- imgagen + info + cerrar sesion -->
            <div class="hidden lg:block">
                <a class="btn-accent hover-up-2 login" href="<?php echo $ref_rel;?>login">Iniciar sesión</a>
              <!--   <a class="btn-primary hover-up-2 login" href="signup.html">Registrarse</a> -->
                <a class="nav-link pr-0 pt-4 pb-4 logout" href="<?php echo $ref_rel;?>login&logout=true" role="button">
                  <div class="media align-items-center">
                    <span class="avatar avatar-sm rounded-circle">
                      <img alt="Image placeholder" src="<?=$global_public_repo.'/'.$empleado->FOTO?>">
                    </span>
                    <div class="media-body ml-2 d-none d-lg-block" title="">
                      <figure>  
                      <span class="mb-0 text-sm  font-weight-bold text-white"><?=$empleado->NOMBRE?></span>
                      <figcaption class="text-white">Cerrar sesión</figcaption>
                      </figure>
                    </div>                    
                  </div>                    
                 </a>
            </div>

            <div class="lg:hidden">
                <button class="navbar-burger flex items-center py-2 px-3 text-blue-500 hover:text-blue-700 rounded border border-blue-200 hover:border-blue-300">
                    <svg class="fill-current h-4 w-4" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <title>Mobile menu</title>
                        <path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z"></path>
                    </svg>
                </button>
            </div>
            </nav>
        </div>
</header>

 <!--Mobile menu-->
 <div class="hidden navbar-menu relative z-50 transition duration-300">
                <div class="navbar-backdrop fixed inset-0 bg-blueGray-800 opacity-25"></div>
                <nav class="fixed top-0 left-0 bottom-0 flex flex-col w-5/6 max-w-sm py-6 px-6 bg-white border-r overflow-y-auto transition duration-300">
                    <div class="flex items-center mb-8">
                        <a class="mr-auto text-3xl font-semibold leading-none" href="#">
                            <img class="h-10" src="assets/imgs/logos/monst-logo.svg" alt="">
                        </a>
                        <button class="navbar-close">
                            <svg class="h-6 w-6 text-blueGray-400 cursor-pointer hover:text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div>
                        <ul class="mobile-menu">
                            <li class="mb-1 menu-item-has-children rounded-xl">
                                <a class="block p-4 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500 rounded-xl" href="#">Home</a>
                                <ul class="dropdown pl-5">
                                    <li>
                                        <a class="block p-3 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500" href="index.html">Home 1</a>
                                    </li>
                                    <li>
                                        <a class="block p-3 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500" href="index-2.html">Home 2</a>
                                    </li>
                                    <li>
                                        <a class="block p-3 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500" href="index-3.html">Home 3</a>
                                    </li>
                                    <li>
                                        <a class="block p-3 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500" href="index-4.html">Home 4</a>
                                    </li>
                                    <li>
                                        <a class="block p-3 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500" href="index-5.html">Home 5</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="mb-1 rounded-xl">
                                <a class="block p-4 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500 rounded-xl" href="about.html">About Us</a>
                            </li>
                            <li class="mb-1">
                                <a class="block p-4 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500" href="services.html">Services</a>
                            </li>
                            <li class="mb-1">
                                <a class="block p-4 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500" href="portfolio.html">Portfolio</a>
                            </li>
                            <li class="mb-1">
                                <a class="block p-4 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500" href="pricing.html">Pricing</a>
                            </li>
                            <li class="mb-1">
                                <a class="block p-4 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500" href="team.html">Equipo</a>
                            </li>
                            <li class="mb-1 menu-item-has-children rounded-xl">
                                <a class="block p-4 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500" href="team.html">Blog</a>
                                <ul class="dropdown pl-5">
                                    <li>
                                        <a href="blog.html" class="block p-3 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500">Category 1</a>
                                    </li>
                                    <li>
                                        <a href="blog-2.html" class="block p-3 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500">Category 2</a>
                                    </li>
                                    <li>
                                        <a href="blog-single.html" class="block p-3 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500">Single 1</a>
                                    </li>
                                    <li>
                                        <a href="blog-single-2.html" class="block p-3 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500">Single 2</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="mb-1">
                                <a class="block p-4 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500" href="faqs.html">Faqs</a>
                            </li>
                            <li class="mb-1">
                                <a class="block p-4 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500" href="testimonials.html">Testimonial</a>
                            </li>
                            <li class="mb-1">
                                <a class="block p-4 text-sm text-blueGray-500 hover:bg-blue-50 hover:text-blue-500" href="contact.html">Contact Us</a>
                            </li>
                        </ul>
                        <div class="mt-4 pt-6 border-t border-blueGray-100">
                            <a class="block px-4 py-3 mb-3 text-xs text-center font-semibold leading-none bg-blue-400 hover:bg-blue-500 text-white rounded login" href="#">Iniciar sesión</a>
                            <a class="block px-4 py-3 mb-2 text-xs text-center text-blue-500 hover:text-blue-700 font-semibold leading-none border border-blue-200 hover:border-blue-300 rounded login" href="#">Registrarse</a>
                        </div>
                    </div>
                    <div class="mt-auto">
                        <p class="my-4 text-xs text-blueGray-400">
                            <span>Get in Touch</span>
                            <a class="text-blue-500 hover:text-blue-500 underline" href="#"><span class="__cf_email__" data-cfemail="97f4f8f9e3f6f4e3d7faf8f9e4e3b9f4f8fa">[email&#160;protected]</span></a>
                        </p>
                        <a class="inline-block px-1" href="#">
                            <img src="assets/imgs/icons/facebook-blue.svg" alt="">
                        </a>
                        <a class="inline-block px-1" href="#">
                            <img src="assets/imgs/icons/twitter-blue.svg" alt="">
                        </a>
                        <a class="inline-block px-1" href="#">
                            <img src="assets/imgs/icons/instagram-blue.svg" alt="">
                        </a>
                    </div>
                </nav>
            </div>     