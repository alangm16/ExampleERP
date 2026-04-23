<?php 

$img = file_get_contents(GLOBAL_APISERVER.'/private/superadmin/get_imagen/icono/instancia/?instancia='.$_SESSION["usuario"]->ID_INSTANCIA, false, $context);
$color_instancia = json_decode($img)->data[0];
$color_instancia = $color_instancia->COLOR;

$color = $color_instancia; // Color clever
if  (!$color_instancia){
    $color = "#0048bc"; // Color clever
    //$color = "#591bb1"; // Color kubotix
}

function intensificar_color_hex($hex_color, $factor) {
    // Descomponer el código hexadecimal en componentes de color
    $r = hexdec(substr($hex_color, 1, 2));
    $g = hexdec(substr($hex_color, 3, 2));
    $b = hexdec(substr($hex_color, 5, 2));

    // Incrementar los valores de color
    $r = min((int) ($r * $factor), 255);
    $g = min((int) ($g * $factor), 255);
    $b = min((int) ($b * $factor), 255);

    // Convertir los valores de color intensificados a hexadecimal
    $new_hex_color = sprintf("#%02x%02x%02x", $r, $g, $b);

    return $new_hex_color;
}

$factor_intensidad = 1.2;     // Aumentar el color en un 50%
$color_intensificado = intensificar_color_hex($color, $factor_intensidad);

function hexToRgb($hex) {
    $hex = str_replace("#", "", $hex);
    return [
        hexdec(substr($hex, 0, 2)),  // Rojo
        hexdec(substr($hex, 2, 2)),  // Verde
        hexdec(substr($hex, 4, 2))   // Azul
    ];
}

function rgbToHex($rgb) {
    return sprintf("#%02x%02x%02x", min(255, $rgb[0]), min(255, $rgb[1]), min(255, $rgb[2]));
}

function lightenColor($initialColor, $factor = 0.5) {
    $rgb = hexToRgb($initialColor);

    // Aumentamos la luminosidad del color en base al factor
    $newRgb = [
        (int) ($rgb[0] + (255 - $rgb[0]) * $factor),
        (int) ($rgb[1] + (255 - $rgb[1]) * $factor),
        (int) ($rgb[2] + (255 - $rgb[2]) * $factor)
    ];

    return rgbToHex($newRgb);
}

$color_claro = lightenColor($color, 0.85); // Factor entre 0 y 1 (0 = sin cambio, 1 = blanco)
?>



<style>

.icon-sm {
    font-size: 0.85rem !important;
}

.icon-help {
    cursor: help;
}

.badge-primary {
    color: #ffffff;
    background-color: <?php echo $color; ?>;
}

.alert.alert-primary {
    background-color: <?php echo $color; ?>;
    border-color: <?php echo $color; ?>;
    color: #FFFFFF;
}
i {
    color: #ffffff;
}

.header-mobile{
    background-color: <?php echo $color; ?>;
}

.btn.btn-light-primary.dropdown-toggle:after {
    color: <?php echo $color; ?>;
}

.header .header-menu .menu-nav > .menu-item > .menu-link.bg-secondary .menu-text {
    color: <?php echo $color; ?>;
}

.topnav-color {
    background: #0048bc;
    height: 40px;
    border-bottom: 3px solid #fca439;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.15), inset 0 -1px 0 rgba(0, 0, 0, 0.2);
}

.dataTables_wrapper .dataTables_paginate .pagination .page-item.active > .page-link {
    background-color: <?php echo $color; ?>;
}

.btn.btn-transparent-primary i {
    color: <?php echo $color; ?>;
}

.btn.btn-link-primary i {
    color: <?php echo $color; ?>;
}

.aside-menu .menu-nav > .menu-item .menu-submenu .menu-item.menu-item-active > .menu-heading .menu-text, .aside-menu .menu-nav > .menu-item .menu-submenu .menu-item.menu-item-active > .menu-link .menu-text .menu-bullet .menu-bullet-dot {
    color: <?php echo $color; ?>;
}

.aside-menu .menu-nav > .menu-item .menu-submenu .menu-item > .menu-heading .menu-text, .aside-menu:hover .menu-nav:hover > .menu-item:hover .menu-submenu:hover .menu-item:hover > .menu-link:hover .menu-text:hover
{
    color: <?php echo $color; ?>;
}

.aside-menu .menu-nav:hover > .menu-item:hover > .menu-heading:hover .menu-text:hover, .aside-menu:hover .menu-nav:hover > .menu-item:hover > .menu-link:hover .menu-text:hover, .menu-arrow{
    color: <?php echo $color; ?>;
}

.menu-item:hover .menu-item-submenu:hover > .menu-link:hover > .menu-text .menu-arrow{
    color: <?php echo $color; ?>;
}

.navi .navi-item .navi-link:hover > .navi-text {
    color: <?php echo $color; ?>;
}

.btn.btn-hover-primary:not(:disabled):not(.disabled):active:not(.btn-text), .btn.btn-hover-primary:not(:disabled):not(.disabled).active, .show > .btn.btn-hover-primary.dropdown-toggle, .show .btn.btn-hover-primary.btn-dropdown {
    background-color: <?php echo $color; ?> !important;
    border-color: <?php echo $color; ?> !important;
}

.nav.nav-tabs.nav-tabs-line.nav-tabs-line-3x .nav-link:hover:not(.disabled), .nav.nav-tabs.nav-tabs-line.nav-tabs-line-3x .nav-link.active, .nav.nav-tabs.nav-tabs-line.nav-tabs-line-3x .show > .nav-link {
    border-bottom: 3px solid <?php echo $color; ?>;
}

.nav .show > .nav-link .nav-text, .nav .nav-link:hover:not(.disabled) .nav-text, .nav .nav-link.active .nav-text {
    color: <?php echo $color; ?>;
}

.text-primary {
    color: <?php echo $color; ?> !important;
}

.text-primary-topnav {
    color: #FFF !important;
}

.scrolltop {
    background-color: <?php echo $color; ?>;
}

.symbol.symbol-light-primary .symbol-label {
    background-color: #FFF;
    color: <?php echo $color; ?>;
}

.alert.alert-custom.alert-outline-primary {
    background-color: transparent;
    border-color: <?php echo $color; ?>;
}

.aside-menu .menu-nav > .menu-item .menu-submenu .menu-item.menu-item-active > .menu-heading .menu-bullet.menu-bullet-dot > span, .aside-menu .menu-nav > .menu-item .menu-submenu .menu-item.menu-item-active > .menu-link .menu-bullet.menu-bullet-dot > span {
    background-color: <?php echo $color; ?>;
}

.btn.btn-clean:not(:disabled):not(.disabled):active:not(.btn-text), .btn.btn-clean:not(:disabled):not(.disabled).active, .show > .btn.btn-clean.dropdown-toggle, .show .btn.btn-clean.btn-dropdown {
    color: <?php echo $color; ?>;
    background-color: <?php echo $color_claro; ?>;
    border-color: transparent;
}

.btn.btn-clean:not(:disabled):not(.disabled):active:not(.btn-text) i, .btn.btn-clean:not(:disabled):not(.disabled).active i, .show > .btn.btn-clean.dropdown-toggle i, .show .btn.btn-clean.btn-dropdown i {
    color: <?php echo $color; ?> !important;
}

.btn.btn-clean:not(:disabled):not(.disabled):hover:not(.btn-text), .btn.btn-clean:not(:disabled):not(.disabled).hover, .show > .btn.btn-clean.dropdown-toggle, .show .btn.btn-clean.btn-dropdown {
    color: <?php echo $color; ?>;
    background-color: <?php echo $color_claro; ?>;
    border-color: transparent;
}

.btn.btn-clean:not(:disabled):not(.disabled):hover:not(.btn-text) i, .btn.btn-clean:not(:disabled):not(.disabled).hover i, .show > .btn.btn-clean.dropdown-toggle i, .show .btn.btn-clean.btn-dropdown i {
    color: <?php echo $color; ?> !important;
}

.navi .navi-item .navi-link .navi-text:hover {
    color: <?php echo $color; ?> ;
}

.alert.alert-custom.alert-outline-primary .alert-icon i {
    color: <?php echo $color; ?>;
}

.alert.alert-custom.alert-outline-primary .alert-text {
    color: <?php echo $color; ?>;
}

.alert.alert-custom.alert-outline-primary .alert-close i {
    opacity: 0.8;
    color: <?php echo $color; ?>;
}

.wave.wave-primary {
    background-color: <?php echo $color; ?>21 !important;
}

.btn.btn-primary.disabled, .btn.btn-primary:disabled {
    color: #FFFFFF;
    background-color: <?php echo $color; ?>A1;
    border-color: <?php echo $color; ?>A1;
    border-color: #FFFFFF;
    cursor: not-allowed;
}

.btn.btn-light-primary.disabled, .btn.btn-light-primary:disabled {
    color: <?php echo $color; ?>;
    background-color: #e1e7f6;
    border-color: transparent;
    cursor: not-allowed;
}


.btn.btn-primary {
    background-color: <?php echo $color; ?>;
    border-color: <?php echo $color; ?>;
}

.nav .show > .nav-link, .nav .nav-link:hover:not(.disabled), .nav .nav-link.active {
    color: <?php echo $color; ?> !important;
}

.btn.btn-primary:hover:not(.btn-text):not(:disabled):not(.disabled), .btn.btn-primary:focus:not(.btn-text), .btn.btn-primary.focus:not(.btn-text) {
    color: #FFFFFF;
    background-color: <?php echo $color_intensificado; ?>;
    border-color: <?php echo $color_intensificado; ?>; 
}

.svg-icon.svg-icon-primary svg g [fill] {
    fill: <?php echo $color; ?> !important;
}

.aside-menu .menu-nav > .menu-item.menu-item-open > .menu-heading .menu-text, .aside-menu .menu-nav > .menu-item.menu-item-open > .menu-link .menu-text {
    color: <?php echo $color; ?>;
}

.aside-menu .menu-nav > .menu-item.menu-item-open > .menu-heading .menu-arrow, .aside-menu .menu-nav > .menu-item.menu-item-open > .menu-link .menu-arrow {
    color: <?php echo $color; ?>;
}

.btn.btn-light-primary {
    color: <?php echo $color; ?>;
    background-color: <?php echo $color; ?>21;
}

.btn.btn-light-primary i {
    color: <?php echo $color; ?>;
}

.btn.btn-text-primary {
    color: <?php echo $color; ?>;
}

.btn.btn-light-primary:hover:not(.btn-text):not(:disabled):not(.disabled), .btn.btn-light-primary:focus:not(.btn-text), .btn.btn-light-primary.focus:not(.btn-text) {
    color: #FFFFFF;
    background-color: <?php echo $color; ?>CC;
    border-color: transparent; }

.btn.btn-hover-primary:hover:not(.btn-text):not(:disabled):not(.disabled), .btn.btn-hover-primary:focus:not(.btn-text), .btn.btn-hover-primary.focus:not(.btn-text) {
    color: #FFFFFF !important;
    background-color: <?php echo $color; ?> !important;
    border-color: <?php echo $color; ?> !important;
}

.header .header-menu .menu-nav > .menu-item:hover:not(.menu-item-here):not(.menu-item-active) > .menu-link .menu-text, .header .header-menu .menu-nav > .menu-item.menu-item-hover:not(.menu-item-here):not(.menu-item-active) > .menu-link .menu-text {
    color: #d8d8d8;
}

.header .header-menu .menu-nav > .menu-item:hover:not(.menu-item-here):not(.menu-item-active) > .menu-link .menu-text, .header .header-menu .menu-nav > .menu-item.menu-item-hover:not(.menu-item-here):not(.menu-item-active) > .menu-link .menu-text {
    color: #d8d8d8;
}

.header .header-menu .menu-nav > .menu-item:hover:not(.menu-item-here):not(.menu-item-active) > .menu-link.bg-secondary .menu-text{
    color: #111;
}

/* Estilos para toast primary */
.toast-primary {
    background-color: <?php echo $color; ?> !important;
    color: white !important;
    border: 1px solid <?php echo $color; ?> !important;
}

.toast-primary .toast-header {
    background-color: <?php echo $color; ?> !important;
    color: white !important;
    border-bottom: 1px solid <?php echo $color; ?> !important;
}

.toast-primary .toast-header .close {
    color: white !important;
}

.toast-primary .toast-body {
    background-color: <?php echo $color; ?> !important;
    color: white !important;
}

.toast-success {
    background-color: <?php echo $color; ?> !important;
    color: white !important;
    border: 1px solid <?php echo $color; ?> !important;
}

.toast-success .toast-header {
    background-color: <?php echo $color; ?> !important;
    color: white !important;
    border-bottom: 1px solid <?php echo $color; ?> !important;
}

.toast-success .toast-header .close {
    color: white !important;
}

.toast-success .toast-body {
    background-color: <?php echo $color; ?> !important;
    color: white !important;
}

.alert.alert-primary {
    background-color: <?php echo $color; ?>;
    border-color: <?php echo $color; ?>;
    color: #FFFFFF;
}

.label.label-light-primary {
    color: <?php echo $color; ?>;
    background-color: <?php echo $color; ?>21;
}

.label.label-light-primary.label-inline {
    color: <?php echo $color; ?>;
    background-color: <?php echo $color; ?>21;
}

.subheader {
    background: #fff;
    margin-top: 15px; 
    z-index: 5;
    padding: 6px 0;
    line-height: 1.1;
}

.header-mobile a img {
    max-height: 130px; 
    height: auto;
    width: auto;
}

.header-mobile button {
    background: transparent;
    border: none;
    color: #fff;
    font-size: 22px;
}

@media (max-width: 991.98px) {
    .header-menu-mobile .text-white,
    #kt_header_mobile .text-white {
        color: #0048bc !important; 
        padding-top: 10px !important;
    }
}

</style>