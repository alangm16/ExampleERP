<?php

if ($_SESSION["logged_in"] != "true") {
    echo '<script> window.location = "./login";</script>';
}

?>

<style>
    #proyectos-sesion {
        display: inline-block !important;
        position: relative !important;
    }
    
    header.header-area .header-menu ul li:not(.sesion) {
        visibility: hidden;
    }

    header.header-area .header-menu ul .hide-on-sesion {
        display: none !important;
    }

    #ul-header-page {
        padding-left: 0 !important;
    }

    /*BARRA MOBILE*/
    #menu .offcanvas_main_menu > li:not(.sesion) {
        display: none;
    }

    .offcanvas_menu_wrapper .offcanvas-social {
        visibility: hidden;
        margin-bottom: 0px;
    }

    .offcanvas_menu_wrapper .offcanvas_footer {
        visibility: hidden !important;
    }
</style>