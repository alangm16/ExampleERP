axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {

    },
    mounted: function(){
        $("#moduloName").html("Inventario");

        $(".menu-nav").append('<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false"><a class="menu-link bg-secondary bg-gradient" style="height: 25px;"><span class="menu-text">Productos</span><i class="menu-arrow"></i></a></li>');
        $(".menu-nav").append('<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false"><a class="menu-link"><span class="menu-text">Categorías</span><i class="menu-arrow"></i></a></li>');
        $(".menu-nav").append('<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false"><a class="menu-link"><span class="menu-text">Almacenes</span><i class="menu-arrow"></i></a></li>');
        $("#kt_body").addClass("kt-primary--minimize aside-minimize"); // minimiza la barra izquierda

    },
    methods: {

    },
});