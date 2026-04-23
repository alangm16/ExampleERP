<header ng-controller="carrito_controller" ng-init="init(); draw_header_carrito();">
    <!-- search Popup -->
    <div class="body-overlay" id="body-overlay"></div>
    <div class="search-popup" id="search-popup">
        <form action="./productos?c=&p1=&p2=" method="GET" class="search-form">
            <div class="form-group">
                <input type="text" class="form-control principal" name="b" placeholder="Buscar" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Search Here'" required="">
            </div>
            <button type="submit" class="submit-btn"><i class="fa fa-search"></i></button>
        </form>
    </div>
    <!-- //. search Popup -->

    <!-- cart-popup-starts -->
    <div class="cart-popup" id="cart-popup">
        <div class="cart-content">
            <span class="cross-icon"><i class="lnr lnr-cross"></i></span>
            <div class="cart-title text-center">
                <h2 class="principal">Carrito</h2>
                <h6 class="text-right principal">{{cantidad_en_carrito}} Ítems</h6>
            </div>

            <div class="cart-items" id="ul-carrito-header">

                
                
            </div>

            <div class="total-price text-right">
                <h4 class="principal">Total</h4>
                <h3 class="principal">{{subtotal | currency}}</h3>
            </div>

            <div class="cart-buttons mt-4 mt-xl-5">
                <a href="<?php echo $ref_rel?>checkout" class="template-btn2 off2 mb-4 principal">Ver carrito <span>&rharu;</span></a>
                <a href="<?php echo $ref_rel?>checkout?e=1" class="template-btn2 off1 principal">Pagar <span>&rharu;</span></a>
            </div>
        </div>
    </div>
    <!-- cart-popup-end -->

    <!-- Login PopUp Starts -->
   <!--
    <div class="login-popup">

        <div class="login-content">
            <span class="cross-icon"><i class="lnr lnr-cross"></i></span>
            <div class="cart-title text-center">
                <h2>Login</h2>
            </div>

            <form action="#">
                <div class="input-group mb-40">
                    <div class="input-group-prepend">
                      <span class="input-group-text" id="basic-addon1"><i class="fa fa-envelope-o"></i></span>
                    </div>
                    <input type="text" class="form-control" placeholder="Ferracini@example.com" aria-label="Username" aria-describedby="basic-addon1">
                </div>
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text" id="basic-addon2"><i class="fa fa-lock"></i></span>
                    </div>
                    <input type="password" class="form-control" placeholder="**********" aria-label="password" aria-describedby="basic-addon2">
                </div>
                <div class="text-right">
                    <a href="#" class="when-click-forgot-password">Forgot Password?</a>
                </div>
                <button type="submit" class="template-btn2 mt-5">Login <span>&rharu;</span></button>
            </form>

            <div class="login-bottom text-center">
                <p>You don’t have an account? <a href="#" class="when-click-signup">Sign up</a></p>
            </div>
        </div>

        <div class="signup-content">
            <span class="cross-icon"><i class="lnr lnr-cross"></i></span>
            <div class="cart-title text-center">
                <h2>Sign Up</h2>
            </div>

            <form action="#">
                <div class="input-group mb-4">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fa fa-user-o"></i></span>
                    </div>
                    <input type="text" class="form-control" placeholder="Enter Username">
                </div>
                <div class="input-group mb-4">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fa fa-envelope-o"></i></span>
                    </div>
                    <input type="email" class="form-control" placeholder="Enter Email">
                </div>
                <div class="input-group mb-4">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    </div>
                    <input type="password" class="form-control" placeholder="Create Password">
                </div>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    </div>
                    <input type="password" class="form-control" placeholder="Confirm Password">
                </div>

                <div class="check-option mt-5">
                    <input type="checkbox" id="checkbox" class="mb-3">
                    <label for="checkbox" class="ml-3">Accept Terms & Conditions</label> <br>

                    <input type="checkbox" id="checkbox2">
                    <label for="checkbox2" class="ml-3">Yes, I’d love to receive emails with great content And updates</label>
                </div>

                <button type="submit" class="template-btn2 mt-5">Sign Up <span>&rharu;</span></button>
                <button type="submit" class="template-btn2 on2">Login with Gmail <span>&rharu;</span></button>
            </form>

            <div class="login-bottom text-center">
                <p>You don’t have an account? <a href="#" class="when-click-login">Login </a></p>
            </div>
        </div>

        <div class="forgot-password-content">
            <span class="cross-icon"><i class="lnr lnr-cross"></i></span>
            <div class="cart-title text-center">
                <h2>Forgot Password</h2>
            </div>

            <form action="#">
                <div class="input-group mb-4">
                    <div class="input-group-prepend">
                        <span class="input-group-text" id="basic-addon3"><i class="fa fa-envelope-o"></i></span>
                    </div>
                    <input type="email" class="form-control" placeholder="Enter Email Address" aria-label="Username" aria-describedby="basic-addon1">
                </div>
                
                <button type="submit" class="template-btn2">Send <span>&rharu;</span></button>
            </form>

            <div class="forgot-password-bottom text-center mt-4">
                <p>We have send a link to reset your password to the above <br>email address. Please verify.</p>
            </div>
        </div>
    </div>
-->
    <!-- Login PopUp End -->

    <!-- navbar area starts -->
    <nav id="header" class="navbar navbar-area white navbar-expand-lg nav-style-02 nav-absolute" style="height: 110px; background-color: white; position: relative; border-style: solid; border-color: white white var(--main-color-one) white;">
        <div class="container-fluid nav-container">
            <div class="responsive-mobile-menu">
                <div class="logo-wrapper" style="width: 375px;">
                    <a href="<?php echo $ref_rel; ?>index.html" class="logo">
                        <img id="logo" src="<?php echo $ref_rel; ?>assets/img/from-here-and-there/logo-1.png" alt="logo" style="width: 100%; position: relative; top: 10px;">
                        <h4 class="principal">ONETONE</h4>
                    </a>
                </div>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#bizcoxx_main_menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="bizcoxx_main_menu">
                <ul class="navbar-nav">
                    <li>
                        <a class="header-item principal-bold" href="<?php echo $ref_rel; ?>inicio">Inicio</a>
                    </li>
                    <li>
                        <a class="header-item principal-bold" href="<?php echo $ref_rel; ?>productos">Catálogo</a>
                    </li>
                    <li>
                        <a class="header-item principal-bold" href="<?php echo $ref_rel; ?>contacto">Contacto</a>
                        <!-- <?php echo $ref_rel; ?>contacto -->
                    </li>
                </ul>
            </div>

            <div class="nav-right-content">
                <ul>
                    <li class="search header-item" id="search">
                        <span class="lnr lnr-magnifier"></span>
                    </li>
                    <li class="ml-3 floating-icon-3 user header-item">
                        <span class="lnr lnr-user"></span>
                    </li>
                    <li class="cart floating-icon-1 ml-4">
                        <div class="cart-sec">
                            <a href="#"><span class="lnr lnr-cart header-item"></span></a>
                            <span class="cart-count principal">{{cantidad_en_carrito}}</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- navbar  position:relative;area end -->
</header>