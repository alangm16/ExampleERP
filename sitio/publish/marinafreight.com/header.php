    <!-- Responsive menu start -->
    <ul class="cg__resMenu">
        <li class="cg__resMenu-back">
            <span class="cg__resMenu-backIcon glyphicon glyphicon-chevron-left"></span><a href="#" class="cg__resMenu-backLink">Back</a>
        </li>
        <li><a class="active" href="./home"><span>Home</span></a></li>
        <li><a href="./services"><span>SERVICES</span></a></li>
        <li><a href="./about"><span>ABOUT US</span></a></li>
        <li><a href="./contact"><span>CONTACT US</span></a></li>
        <li><a href="./request"><span>REQUEST A QUOTE</span></a></li>
    </ul>
    <!-- Restponsive menu end -->
<!-- Azul #00205c -->
<!-- Amarillo #ffa400 -->
    <!-- Header start -->
    <header>
        <div class="cg__headerNavbar">
            <div class="container cg__headerContainer">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="cg__logoContainer">
                            <a href="./home">
                                <div style="padding: 10px 27px;width: 188px;height: 188px;background-color: #fff0;display: flex;align-items: center;">
                                    <img src="assets/img-assets/marina/logo.png" style="width: 100%; height: auto;">
                                </div>
                                <!-- <img src="assets/img-assets/logo.png" alt="" class="cg__logoImg"> -->
                            </a>
                        </div>
                        <div class="cg__separator visible-xs"></div>
                        <div class="cg__topBar">
                            <div class="cg__topMenu-wrapper" style="visibility: hidden;">
                                <span class="cg__topMenu-trigger"></span>
                                <ul class="cg__topMenu cg__topBar-component clearfix">
                                    <li><a href="./services">services</a></li>
                                    <li><a href="./contact">contact</a></li>
                                </ul>
                                <!--/.cg__topMenu-->
                            </div>
                            <!--/.cg__topMenu-wrapper-->
                            <!--/.cg__loginPanel-->
                            <ul class="cg__topBar-component cg__languages cg__single-component clearfix" style="visibility: hidden;">
                                <li>
                                    <a href="#" class="cg__languages-link">
                                        <i class="cg__elem--white glyphicon glyphicon-globe"></i>
                                        <span class="cg__hidden-xs cg__hidden-sm">LANGUAGES</span>
                                    </a>
                                    <!--/.cg__languages-link-->
                                    <div class="cg_language-panel">
                                        <ul class="cg_language-inner">
                                            <li><a href="#"><img src="assets/img-assets/en.png" alt="English">English</a></li>
                                            <li><a href="#"><img src="assets/img-assets/fr.png" alt="Espanol"> Spanish </a></li>
                                            <li><a href="#"><img src="assets/img-assets/zh.png" alt="Chinese" style="width:18px;">Chinese</a></li>
                                            <li><a href="#"><img src="assets/img-assets/ko.png" alt="Korean" style="width:18px;">Korean</a></li>
                                        </ul>
                                        <!--/.cg_language-inner-->
                                    </div>
                                    <!--/.cg_language-panel-->
                                </li>
                            </ul>
                            <div class="cg__search" style="visibility: hidden;">
                                <a href="#" class="cg__searchBtn">
                                    <span class="glyphicon glyphicon-search cg__elem--white"></span>
                                </a>
                                <div class="cg__search-container">
                                    <form action="#" method="get">
                                        <input type="text" placeholder="SEARCH ...">
                                        <button type="submit" value="go" class="glyphicon glyphicon-search"></button>
                                    </form>
                                </div>
                                <!--/.cg__search-->
                            </div>
                            <!--/.cg__search-->
                            <!--/.cg__languages-->
                            <ul class="cg__topBar-component cg__socialIcons clearfix">
                                <?php
                                if ($SECCIONES["GENERAL-INFO"]["facebook-link"][0]) {
                                    echo '<li><a href="'.$SECCIONES["GENERAL-INFO"]["facebook-link"][0].'" target="_blank" title="Facebook" class="cg__icon-facebook"></a></li>';
                                }
                                if ($SECCIONES["GENERAL-INFO"]["instagram-link"][0]) {
                                    echo '<li><a href="'.$SECCIONES["GENERAL-INFO"]["instagram-link"][0].'" target="_blank" title="Facebook" class="cg__icon-instagram"><i class="fab fa-instagram"></i></a></li>';
                                }
                                if ($SECCIONES["GENERAL-INFO"]["yelp-link"][0]) {
                                    echo '<li><a href="'.$SECCIONES["GENERAL-INFO"]["yelp-link"][0].'" target="_blank" title="Facebook" class="cg__icon-yelp"><i class="fab fa-yelp"></i></a></li>';
                                }
                                if ($SECCIONES["GENERAL-INFO"]["twitter-link"][0]) {
                                    echo '<li><a href="'.$SECCIONES["GENERAL-INFO"]["twitter-link"][0].'" target="_blank" title="Facebook" class="cg__icon-twitter"></a></li>';
                                }
                                if ($SECCIONES["GENERAL-INFO"]["linkedin-link"][0]) {
                                    echo '<li><a href="'.$SECCIONES["GENERAL-INFO"]["linkedin-link"][0].'" target="_blank" title="Facebook" class="cg__icon-linkedin"></a></li>';
                                }
                                ?>
                            </ul>
                        </div>
                        <!--/.cg__topBar-->
                        <div class="cg__separator visible-xs"></div>
                        <div class="cg__menuBar">
                            <div class="cg__menuWrapper">
                                <div class="cg__mainMenu-trigger">
                                    <a href="#" class="cg__menuBurger">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </a>
                                </div>
                                <!--/.cg__mainMenu-trigger-->
                                <ul class="cg__mainMenu clearfix">
                                    <li><a class="<?= $_REQUEST['view'] == 'home' ? 'active' : ''?>" href="./home"><span>Home</span></a></li>
                                    <li><a class="<?= $_REQUEST['view'] == 'services' ? 'active' : ''?>" href="./services"><span>SERVICES</span></a></li>
                                    <li><a class="<?= $_REQUEST['view'] == 'about' ? 'active' : ''?>" href="./about"><span>ABOUT US</span></a></li>
                                    <li><a class="<?= $_REQUEST['view'] == 'contact' ? 'active' : ''?>" href="./contact"><span>CONTACT US</span></a></li>
                                </ul>
                                <!--/.cg__mainMenu-->
                            </div>
                            <!--/.cg__menuWrapper-->
                            <div class="cg__ctaButton">
                                <a href="./request-quote" class="cg__btn"><span>REQUEST A QUOTE</span></a>
                            </div>
                        </div>
                        <!--/.cg__menuBar-->
                    </div>
                    <!--/.col-xs-12-->

                </div>
                <!--/.row-->
            </div>
            <!--/.cg__headerContainer-->
        </div>
        <!--/.cg__headerNavbar-->
    </header>
    <!-- Header end -->