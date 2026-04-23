axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        proveedores: [],
        select_proveedor: null,
        productos: [],
        tiendas: [],
        existeData: false,
        nombreProv: ""
    },
    mounted: async function() {
        KTApp.block('#card_body', {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Cargando...'
        });
        let th = this;
        await this.obtener_proveedores();
        this.$nextTick(() => {
            $('#select_proveedores').select2({
                placeholder: 'Elige un proveedor',
                allowClear: true
            });
            $('#select_proveedores').on("change", function (e) { 
                th.select_proveedor = $(this).val();
                if(!$(this).val()) {
                    th.productos = [];
                    th.tiendas = [];
                    th.flag_busqueda = false;
                }
            });
            KTApp.unblock('#card_body');
        });
        this.cambiarNombreTitulo();
    },
    methods: {
        obtener_proveedores: async function() {
            try {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/proveedores/`);
                let { data: proveedores = [] } = response.data;
                this.proveedores = proveedores
                $('#kt_select2_1').select2({
                    placeholder: "Elije un proveedor"
                });
            } catch (error) {
                console.log(error);
            }
        },
        getProductos: async function(){
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            await this.getNombreProv();
            this.existeData = false;
            let start = moment().subtract(90, 'days').format("YYYY-MM-DD");
            let end = moment().format("YYYY-MM-DD");
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_productos_proveedor/prueba_concepto_maximos/?proveedor="+this.select_proveedor+"&fi="+start+"&ff="+end+"&tiempoR=7")
            .then(response => {
                //console.log(response);
                this.productos = response.data.data;
                if(this.productos.length > 0){
                    this.existeData = true;
                }
                this.tiendas = response.data.TIENDAS;
                KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });
        },
        getNombreProv: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get/name/proveedor/id/?id="+this.select_proveedor)
            .then(response => {
                //console.log(response);
                this.nombreProv = response.data[0].PNOMBRE;
            }).catch(error => {
                console.log(error);
            });
        },
        exportarExcel: function(){
            let table = document.getElementById("table-descarga");
            TableToExcel.convert(table, {
                name: 'maximos-minimo-prueba de '+this.nombreProv+'.xlsx',
                sheet: {
                    name: 'Prueba de concepto'
                }
            });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },

});
