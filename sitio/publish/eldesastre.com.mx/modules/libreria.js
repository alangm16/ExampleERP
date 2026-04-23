axios.defaults.headers.common['token'] = global_token;


var app = new Vue({
    el: '#vue-content1',
    data: {
        categorias: [],
        categoria_actual: '',
        pagina: 1,
        total_registros: 0,
        total_de_paginas: 0,
        books: [],
        cantidad_registros_elegida: 12,
        busqueda: '',
        resultados_pagina_bot: 0,
        resultados_pagina_top: 0,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
    },
    mounted: async function() {
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");   
        await this.get_categorias();
        await this.filtrar_productos();
    },
    methods: {
        get_categorias: async function() {
            try
            {
                const response = await axios.get(`${global_apiserver}/public/nodum/categorias/`)
                if(response.data.response == "success")
                {
                    this.categorias = response.data.data;

                    for (let i = 0; i < this.categorias.length; i++) {
                        this.categorias[i].COLOR = 'black';
                    }

                    console.log(this.categorias);
                }
                else
                {
                    Swal.fire({
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message
                    });
                }
            }
            catch (error) {
                console.log(error);
            }
        },
        asignar_categoria: async function(nombreCategoria) {
            this.busqueda = '';
            
            if(this.categoria_actual === nombreCategoria) {
                this.categoria_actual = '';
            }
            else {
                this.categoria_actual = nombreCategoria
            }
            
            for (let i = 0; i < this.categorias.length; i++) {
                this.categorias[i].COLOR = 'black';
                
                if (this.categorias[i].CLAVE_INTERNA_CATEGORIA == this.categoria_actual){
                    this.categorias[i].COLOR = 'red';
                }
            }
            
            await this.mover_pagina(1);
            // await this.filtrar_productos();
        },
        
        filtrar_productos: async function()
        {
            try{

                let response = await axios.get(`${global_apiserver}/public/nodum/productos/busqueda/existencias/?busqueda=${this.busqueda}&categoria=${this.categoria_actual}&orden=${this.tipo_orden}&pagina=${this.pagina}&registros_pagina=${this.cantidad_registros_elegida}&id_usuario=${GLOBAL_ID}`);
                this.books = response.data.data.result;

                let response_res = await axios.get(`${global_apiserver}/public/nodum/productos/busqueda/existencias/?busqueda=${this.busqueda}&categoria=${this.categoria_actual}&id_usuario=${GLOBAL_ID}`);
                this.total_registros = response_res.data.data.total;
                this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.total_registros / this.cantidad_registros_elegida) : 1;
                
                if(response.data.response !== 'success') {
                    {
                        Swal.fire({
                            icon: 'error',
                            title: '¡Algo salió mal!',
                            html: response.data.message
                        });
                    }
                }

                this.set_num_registros();

            }catch(e){
                this.total_de_paginas = 1;
                this.resultados_pagina_bot = 0;
                this.resultados_pagina_top = 0
            }

            
        },
        set_num_registros() {
            
            const inicio = (this.pagina - 1) * this.cantidad_registros_elegida + 1;
            let fin = this.pagina * this.cantidad_registros_elegida;
        
            if (fin > this.total_registros) {
                fin = this.total_registros;
            }

            if (this.total_registros == 0){
                inicio = 0;
            }
        
            this.resultados_pagina_bot = inicio;
            this.resultados_pagina_top = fin;
        },
    
        mover_pagina: async function(pagina) {
            this.pagina = pagina
            await this.filtrar_productos();
        },
        agregar_carrito: async function(producto)
        {
            console.log(producto);
            const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`, producto);
            if(response.data.response == "success") {
                if(response.data.UUID_USER_NOT_LOGGED_IN)
                {
                    localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                    this.refreshUUID();
                }
                this.refreshUUID();
                
                Swal.fire({
                    title: producto.NOMBRE_PRODUCTO,
                    text: '¡Producto agregado correctamente!',
                    imageUrl: producto.IMAGEN ? global_public_repo.replace('/public', '/nodum/inventario-productos/') + producto.IMAGEN : '../assets/images/no-image-available.png',
                    imageWidth: 100,
                    showConfirmButton: false,
                    position: 'bottom-end',
                    timer: 1000,
                    animation: true,
                    customClass: 'swal-small',
                });
            }
            else {
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                });
            }      
        },
        refreshUUID: function()
        {
            this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        },
    }
});