axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({

    el: '#vue-content',
    data: {
        Tiendas : [],
        Articulos : [],
        Tienda : 0,
        ICLAVE : '',
        Cantidad : '',
    }, 
    mounted: async function () {
        await this.getTiendas();
        this.cambiarNombreTitulo();
    },
    methods : {
        getTiendas: async function()
        {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });

            await axios.get(`${GLOBAL_APISERVER}/private/supersoya/get_tiendas_nombres_alf/`)
            .then(response => {
                console.log(response.data)
                this.Tiendas = response.data.data;
                KTApp.unblockPage();

            })
            .catch(error => {
                KTApp.unblockPage();

                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: error
                    });

            });

            console.log(this.Tiendas);
            console.log("Entre Aqui");
        },
        nuevoArticulo : function() 
        {
            this.Articulos.push({
                ICLAVE: null, 
                IDESC: null, 
                IUNIDAD: null, 
                DEPTO: null, 
                PIEZAS: null, 
                CANTIDAD: null
            });
        },
        eliminarArticulo : function(index) 
        {
            this.Articulos.splice(index, 1);
        },
        verificarValor : function(index)
        {
            if (parseInt(this.Articulos[index].PIEZAS) + parseInt(this.Articulos[index].CANTIDAD) < 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "La cantidad no es válida"
                });
                return;
            } 
        },
        consultarArticulo : async function(ARTICULO, i) 
        {

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            

            await axios.get(`${GLOBAL_APISERVER}/private/supersoya/inventario/producto/info?tclave=${this.Tienda}&iclave=${ARTICULO}`)
            .then(response => {
                console.log("OK")
                this.Articulos[i].IDESC = response.data.Articulo.IDESC;
                this.Articulos[i].IUNIDAD = response.data.Articulo.IUNIDAD;
                this.Articulos[i].DEPTO = response.data.Articulo.DEPTO;
                this.Articulos[i].PIEZAS = response.data.Articulo.PIEZAS;
                KTApp.unblockPage();

            })
            .catch(error => {
                KTApp.unblockPage();

                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: error
                    });
            });

            
        },
        ajustarInventario : async function(){

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });

            let data = {
                Tienda : this.Tienda,
                Articulos : this.Articulos
            }
            
            console.log(JSON.stringify(data));

            await axios.post(`${GLOBAL_APISERVER}/private/supersoya/inventario/ajuste/`, data)
            .then(response => {
                console.log(response.data)
                KTApp.unblockPage();
                Swal.fire({
                    icon: "success",
                    title: "Atención",
                    text: response.data.message
                });
                this.Articulos = [];
                this.Tienda = 0;
                this.ICLAVE = '';
                this.Cantidad = '';
            })
            .catch(error => {
                KTApp.unblockPage();

                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: error
                    });
            });
        },
        cambiarNombreTitulo: function()
        {
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
    }
});
