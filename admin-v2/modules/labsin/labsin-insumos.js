axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSubheader = new Vue(
{
    el: '#vue-app-subheader',
    vuetify: new Vuetify(),
    data:
    {
        busqueda: '',
        filtro_categoria: '',
        filtro_proveedor: '',
        filtro_almacen: '',
        categorias: [],
        proveedores: [],
        almacenes: [],
        total_de_resultados: 0
    },
    methods:
    {
        buscar_insumos: function()
        {
            app.pagina_actual = 1;
            app.get_all_productos();
        },

        show_modal_insertar: function()
        {
            app.show_modal_insertar();
        },

        limpiar_filtros: function()
        {
            this.filtro_categoria = '';
            this.filtro_proveedor = '';
            this.filtro_almacen = '';
            app.pagina_actual = 1;
            app.get_all_productos();
        },

        aplicar_filtros: function()
        {
            app.pagina_actual = 1;
            app.get_all_productos();
        }
    }
});

var app = new Vue(
{
    el: '#vue-app',
    vuetify: new Vuetify(),
    data:
    {
        productos: [],
        categorias: [],
        proveedores: [],
        almacenes: [],
        unidades_medida: [],
        caracteristicas_catalogo: [],
        obj_producto: {
            ID_PRODUCTO: null,
            SKU: '',
            CODIGO_CATALOGO: '',
            NOMBRE: '',
            ID_CATEGORIA: '',
            ID_UNIDAD_MEDIDA: '',
            PERMITE_DECIMALES: false,
            REQUIERE_LOTE: false,
            CONTROL_TEMPERATURA: false,
            VIDA_UTIL_MINIMA_DIAS: 0,
            CANTIDAD : 0.00,
            TIEMPO_RESPUESTA_DIAS : 0,
            caracteristicas: []
        },
        modo_edicion: false,
        pagina_actual: 1,
        registros_pagina: 50,
        total_registros: 0,
        total_paginas: 0,
        sku_duplicado: false,
        proveedores_vinculados: [],
        nuevo_proveedor: {
            ID_PROVEEDOR: '',
            COSTO_UNITARIO: ''
        }
    },

    mounted: async function()
    {
        await this.get_all_categorias();
        appSubheader.categorias = this.categorias;
        await this.get_all_proveedores();
        appSubheader.proveedores = this.proveedores;
        await this.get_all_almacenes();
        appSubheader.almacenes = this.almacenes;
        await this.get_all_unidades_medida();
        await this.get_all_productos();
        await this.get_caracteristicas_catalogo();
        this.initialize_tooltips();
    },

    watch:
    {
        'appSubheader.filtro_categoria': function()
        {
            this.pagina_actual = 1;
            this.get_all_productos();
        },

        'appSubheader.filtro_proveedor': function()
        {
            this.pagina_actual = 1;
            this.get_all_productos();
        },

        'appSubheader.filtro_almacen': function()
        {
            this.pagina_actual = 1;
            this.get_all_productos();
        },

        'appSubheader.busqueda': function()
        {
            this.pagina_actual = 1;
            this.get_all_productos();
        },

        categorias: function()
        {
            appSubheader.categorias = this.categorias;
        },

        proveedores: function()
        {
            appSubheader.proveedores = this.proveedores;
        },

        almacenes: function()
        {
            appSubheader.almacenes = this.almacenes;
        }
    },

    methods:
    {


        initialize_tooltips: function()
        {
            $('[data-toggle="tooltip"]').tooltip();
        },

        get_all_categorias: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/categorias_productos/obtener_categorias_productos/?pagina=1&registros_pagina=1000');
            if(response.data.response == "success") {
                this.categorias = response.data.data;
            }
        },

        get_all_proveedores: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/proveedores/obtener_proveedores/');
            if(response.data.response == "success") {
                this.proveedores = response.data.data;
            }
        },

        get_all_almacenes: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/almacenes/obtener_almacenes/');
            if(response.data.response == "success") {
                this.almacenes = response.data.data;
            }
        },

        get_all_unidades_medida: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/productos/get_unidades_medida/?cantidad=1000&pagina=1');
            if(response.data.response == "success") {
                this.unidades_medida = response.data.data;
            }
        },

        get_all_productos: async function()
        {
            const params = new URLSearchParams({
                pagina: this.pagina_actual,
                registros_pagina: this.registros_pagina,
                busqueda: appSubheader.busqueda || '',
                categoria: appSubheader.filtro_categoria || '',
                proveedor: appSubheader.filtro_proveedor || '',
                almacen: appSubheader.filtro_almacen || ''
            });

            if (appSubheader.filtro_categoria === null || appSubheader.filtro_categoria === undefined) {
                params.delete('categoria');
            }
            if (appSubheader.filtro_proveedor === null || appSubheader.filtro_proveedor === undefined) {
                params.delete('proveedor');
            }
            if (appSubheader.filtro_almacen === null || appSubheader.filtro_almacen === undefined) {
                params.delete('almacen');
            }

            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/productos/obtener_productos/?' + params.toString());
            if(response.data.response == "success")
            {
                this.productos = response.data.data;
                this.total_registros = response.data.total_registros;
                this.total_paginas = response.data.total_paginas;
                appSubheader.total_de_resultados = this.total_registros;
            }
        },

        get_caracteristicas_catalogo: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/caracteristicas_productos/obtener_caracteristicas_productos/?pagina=1&registros_pagina=1000');
            if(response.data.response == "success") {
                this.caracteristicas_catalogo = response.data.data;
            }
        },
        agregar_caracteristica: function() {
            this.obj_producto.caracteristicas.push({ID_CARACTERISTICA: '', DETALLE: ''});
        },
        eliminar_caracteristica: function(idx) {
            this.obj_producto.caracteristicas.splice(idx, 1);
        },

        cambiar_pagina: async function(pagina)
        {
            if(pagina < 1 || pagina > this.total_paginas)
            {
                return;
            }
            this.pagina_actual = pagina;
            await this.get_all_productos();
        },



        show_modal_insertar: function()
        {
            this.modo_edicion = false;
            this.obj_producto = {
                ID_PRODUCTO: null,
                SKU: '',
                CODIGO_CATALOGO: '',
                NOMBRE: '',
                ID_CATEGORIA: '',
                ID_UNIDAD_MEDIDA: '',
                PERMITE_DECIMALES: false,
                REQUIERE_LOTE: false,
                CONTROL_TEMPERATURA: false,
                VIDA_UTIL_MINIMA_DIAS: 0,
                CANTIDAD : 0.00,
                TIEMPO_RESPUESTA_DIAS : 0,
                caracteristicas: []
            };
            this.sku_duplicado = false;
            document.getElementById('modal-titulo').textContent = 'Nuevo Reactivo y consumible';
            
            // Resetear a la tab de "Datos generales" usando Bootstrap
            this.$nextTick(() => {
                // Usar el método de Bootstrap para cambiar tabs
                $('#tab-datos-generales').tab('show');
                $('#vue-modal-insertar-editar').modal('show');
            });
        },

        show_modal_editar: async function(id_producto) {
            this.modo_edicion = true;
            let response = await axios.get(GLOBAL_APISERVER + `/private/labsin/productos/obtener_producto_completo/?id_producto=${id_producto}`);
            if(response.data.response == "success") {
                let producto = response.data.data.producto;
                let caracteristicas = response.data.data.caracteristicas;
                this.obj_producto = {
                    ID_PRODUCTO: producto.ID_PRODUCTO,
                    SKU: producto.SKU,
                    CODIGO_CATALOGO: producto.CODIGO_CATALOGO || '',
                    NOMBRE: producto.NOMBRE,
                    ID_CATEGORIA: producto.ID_CATEGORIA != null ? String(producto.ID_CATEGORIA) : '',
                    ID_UNIDAD_MEDIDA: producto.ID_UNIDAD_MEDIDA != null ? String(producto.ID_UNIDAD_MEDIDA) : '',
                    PERMITE_DECIMALES: producto.PERMITE_DECIMALES || false,
                    REQUIERE_LOTE: producto.REQUIERE_LOTE,
                    CONTROL_TEMPERATURA: producto.CONTROL_TEMPERATURA,
                    VIDA_UTIL_MINIMA_DIAS: producto.VIDA_UTIL_MINIMA_DIAS || 30,
                    CANTIDAD : producto.CANTIDAD || 0.00,
                    TIEMPO_RESPUESTA_DIAS : producto.TIEMPO_RESPUESTA_DIAS || 0,
                    caracteristicas: caracteristicas
                };
                this.sku_duplicado = false;
                await this.get_proveedores_vinculados(id_producto);
                document.getElementById('modal-titulo').textContent = 'Editar Reactivos y consumibles';
                this.$nextTick(() => {
                    $('#vue-modal-insertar-editar').modal('show');
                });
            }
        },

        mover_arriba(index) {
            if (index > 0) {
            const temp = this.proveedores_vinculados[index];
            this.proveedores_vinculados.splice(index, 1);
            this.proveedores_vinculados.splice(index - 1, 0, temp);

            
            this.proveedores_vinculados = [...this.proveedores_vinculados];

            this.actualizar_prioridades();
            }
        },

        mover_abajo(index) {
            if (index < this.proveedores_vinculados.length - 1) {
            const temp = this.proveedores_vinculados[index];
            this.proveedores_vinculados.splice(index, 1);
            this.proveedores_vinculados.splice(index + 1, 0, temp);

           
            this.proveedores_vinculados = [...this.proveedores_vinculados];

            this.actualizar_prioridades();
            }
        },

        actualizar_prioridades: async function() {
        this.proveedores_vinculados.forEach((prov, index) => {
            prov.PRIORIDAD_COMPRA = index + 1;
        });

        try {
           
            const response = await axios.post(
            GLOBAL_APISERVER + '/private/labsin/proveedores_insumos/vincular_proveedor/',
            {
                proveedores: this.proveedores_vinculados.map(p => ({
                ID: p.ID,
                PRIORIDAD_COMPRA: p.PRIORIDAD_COMPRA
                }))
            }
            );

            
            if (response.data.response === "success") {
            toastr.success("Prioridades actualizadas correctamente");

           
            await this.obtener_proveedores_vinculados();

            } else {
            toastr.error(response.data.message || "Error al actualizar prioridades");
            }
        } catch (error) {
            toastr.error("Error de conexión al guardar prioridades");
            console.error(error);
        }
        },

       obtener_proveedores_vinculados: async function() {
            try {
                const id_producto = this.requisicion?.ID_PRODUCTO 
                                || this.producto?.ID 
                                || this.requisicion_detalle?.ID_PRODUCTO 
                                || this.insumo?.ID_PRODUCTO 
                                || null;

                if (!id_producto) return;

                const response = await axios.get(
                GLOBAL_APISERVER + '/private/labsin/proveedores_insumos/obtener_proveedores_producto/',
                { params: { id_producto } }
                );

                if (response.data.response === "success") {
                this.proveedores_vinculados = response.data.data.sort(
                    (a, b) => a.PRIORIDAD_COMPRA - b.PRIORIDAD_COMPRA
                );
                } else {
                toastr.warning(response.data.message || "No se encontraron proveedores vinculados");
                this.proveedores_vinculados = [];
                }

            } catch (error) {
                toastr.error("Error al obtener proveedores vinculados");
                console.error(error);
            }
        },


        validar_sku: async function() {
            if(!this.obj_producto.SKU) {
                this.sku_duplicado = false;
                return;
            }
            let response = await axios.get(GLOBAL_APISERVER + `/private/labsin/productos/existe_sku/?sku=${encodeURIComponent(this.obj_producto.SKU)}`);
            if(response.data && response.data.existe) {
                this.sku_duplicado = true;
            } else {
                this.sku_duplicado = false;
            }
        },

        guardar: async function()
        {
            if(this.sku_duplicado) {
                toastr.error('El SKU ya existe para esta instancia');
                return;
            }
            if(!this.validar_formulario())
            {
                return;
            }

            try
            {
                let response;
                if(this.modo_edicion)
                {
                    response = await axios.put(GLOBAL_APISERVER + '/private/labsin/productos/update_producto/', this.obj_producto);
                }
                else
                {
                    response = await axios.post(GLOBAL_APISERVER + '/private/labsin/productos/insert_producto/', this.obj_producto);
                }
                if(response.data.response == "success") {
                    // Guardar características asociadas
                    let id_producto = this.modo_edicion ? this.obj_producto.ID_PRODUCTO : response.data.data.inserted.ID_PRODUCTO;
                    await axios.post(GLOBAL_APISERVER + '/private/labsin/producto_caracteristica/guardar_por_producto/', {
                        ID_PRODUCTO: id_producto,
                        caracteristicas: this.obj_producto.caracteristicas
                    });
                    toastr.success(response.data.message);
                    await this.get_all_productos();
                }
                else
                {
                    toastr.error(response.data.message);
                }

                $('#vue-modal-insertar-editar').modal('hide');
            }
            catch(error)
            {
                toastr.error('Error al guardar el insumo');
            }
        },

        validar_formulario: function()
        {
            if(!this.obj_producto.SKU.trim())
            {
                toastr.error('El SKU es obligatorio');
                return false;
            }

            if(!this.obj_producto.NOMBRE.trim())
            {
                toastr.error('El nombre es obligatorio');
                return false;
            }

            if(!this.obj_producto.ID_CATEGORIA)
            {
                toastr.error('Debe seleccionar una categoría');
                return false;
            }

            if(!this.obj_producto.ID_UNIDAD_MEDIDA)
            {
                toastr.error('Debe seleccionar una unidad de medida');
                return false;
            }

            if(this.obj_producto.VIDA_UTIL_MINIMA_DIAS < 0)
            {
                toastr.error('La vida útil mínima no puede ser negativa');
                return false;
            }

            return true;
        },

        puede_eliminar: function(producto)
        {
            return !producto.ALMACENES || producto.ALMACENES.length === 0 || producto.EXISTENCIAS_TOTALES <= 0;
        },

        eliminar_registro: function(id_producto)
        {
            const producto = this.productos.find(p => p.ID_PRODUCTO === id_producto);
            if (!producto || !this.puede_eliminar(producto)) {
                toastr.warning("No se puede eliminar este producto porque tiene existencias en lotes. Primero debe consumir o transferir todas las existencias.");
                return;
            }

            Swal.fire(
            {
                title: "¿Estás seguro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    let response = await axios.delete(GLOBAL_APISERVER + `/private/labsin/productos/delete_producto/?id=${id_producto}`);
                    
                    if(response.data.response == "success")
                    {
                        toastr.success(response.data.message);
                        await this.get_all_productos();
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                }
            });
        },

        get_proveedores_vinculados: async function(id_producto)
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/labsin/proveedores_insumos/obtener_proveedores_producto/?id_producto=${id_producto}`);
            if(response.data.response == "success")
            {
                this.proveedores_vinculados = response.data.data;
            }
        },

        vincular_proveedor: async function()
        {
            if(!this.nuevo_proveedor.ID_PROVEEDOR)
            {
                toastr.error('Debes seleccionar un proveedor');
                return;
            }

            if(this.nuevo_proveedor.COSTO_UNITARIO === '' || this.nuevo_proveedor.COSTO_UNITARIO === null)
            {
                toastr.error('Debes ingresar un costo unitario (puede ser 0 si aun no hay actualizacion de los nuevos costos)');
                return;
            }


            let response = await axios.post(GLOBAL_APISERVER + '/private/labsin/proveedores_insumos/vincular_proveedor/', {
                ID_PRODUCTO: this.obj_producto.ID_PRODUCTO,
                ID_PROVEEDOR: this.nuevo_proveedor.ID_PROVEEDOR,
                COSTO_UNITARIO: this.nuevo_proveedor.COSTO_UNITARIO
            });

            if(response.data.response == "success")
            {
                toastr.success(response.data.title);
                this.nuevo_proveedor = {
                    ID_PROVEEDOR: '',
                    COSTO_UNITARIO: ''
                };
                await this.get_proveedores_vinculados(this.obj_producto.ID_PRODUCTO);
            }
            else
            {
                toastr.error(response.data.message);
            }
        },

        desvincular_proveedor: function(id_vinculo)
        {
            Swal.fire(
            {
                title: "¿Estás seguro?",
                text: "Se desvinculará este proveedor del producto",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí, desvincular",
                cancelButtonText: "Cancelar"
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    let response = await axios.delete(GLOBAL_APISERVER + `/private/labsin/proveedores_insumos/desvincular_proveedor/?id=${id_vinculo}`);
                    
                    if(response.data.response == "success")
                    {
                        toastr.success(response.data.title);
                        await this.get_proveedores_vinculados(this.obj_producto.ID_PRODUCTO);
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                }
            });
        }
    }
}); 