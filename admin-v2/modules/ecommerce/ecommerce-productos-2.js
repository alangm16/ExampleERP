axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        search: '',
    },
    
    methods: {
        filtrarProductos () {
            if (this.search.trim()) {
                app.productos_filtrados = app.cursos.filter(producto => {
                    return producto.NOMBRE.toLowerCase().includes(this.search.toLowerCase()) ||
                    producto.DESCRIPCION.toLowerCase().includes(this.search.toLowerCase()) ||
                    producto.CATEGORIA?.toLowerCase().includes(this.search.toLowerCase()) ||
                    producto.ETIQUETAS.toLowerCase().includes(this.search.toLowerCase()) 
                });
            } else {
                app.productos_filtrados = app.cursos;
            }
            app.table.destroy();
            app.llenar_tabla();
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        productos: [],
        productos_filtrados: [],
        table:"",
    },
    mounted: async function(){
        console.log("oli");
        this.get_all_productos();
        //await this.busca_cursos();
        //this.llenar_tabla();
        // boton_editar_producto
    },
    methods: {
        get_all_productos: async function() {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/ecommerce/productos/')            

            th.productos = response.data.data;
            console.log(th.productos);
        },    
    },
});