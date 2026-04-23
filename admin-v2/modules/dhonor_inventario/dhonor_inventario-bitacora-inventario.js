axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSubheader = new Vue(
{
    el: '#vue-app-subheader',
    data:
    {
        busqueda_global: '',
        total_de_resultados: 0,
        tipos_movimiento: [],
        almacenes: [],
        filtro_tipo_movimiento: '',
        filtro_almacen: ''
    },
    methods:
    {
        aplicar_filtros: async function()
        {
            // Obtener valores de los filtros del subheader
            this.filtro_tipo_movimiento = $('#filtro_tipo_movimiento_subheader').val();
            this.filtro_almacen = $('#filtro_almacen_subheader').val();
            
            // Llamar al método de la instancia principal
            await app.aplicar_filtros();
        },

        limpiar_filtros: function()
        {
            // Limpiar campos del subheader
            $("input[name='fecha_inicial']").val('');
            $("input[name='fecha_final']").val('');
            $('#filtro_tipo_movimiento_subheader').val('');
            $('#filtro_almacen_subheader').val('');
            this.busqueda_global = '';
            
            // Resetear valores en el subheader
            this.filtro_tipo_movimiento = '';
            this.filtro_almacen = '';
            
            // Llamar al método de la instancia principal
            app.limpiar_filtros();
        }
    }
});

var app = new Vue(
{
    el: '#vue-app',
    data:
    {
        movimientos_bitacora: [],
        tipos_movimiento: [],
        almacenes: [],
        filtro_tipo_movimiento: '',
        filtro_almacen: '',
        busqueda_global: '',
        total_de_resultados: 0
    },
    mounted: async function()
    {
        await this.obtener_almacenes();
        await this.obtener_tipos_movimiento();
        this.inicializar_filtros();
        this.inicializar_datepicker();
        this.inicializar_select2();
        // Cargar datos iniciales sin filtros de fecha
        await this.obtener_datos_bitacora();
    },
    methods:
    {
        inicializar_datepicker: function()
        {
            $('#rango_fechas_subheader').datepicker({
                todayHighlight: true,
                templates:
                {
                    leftArrow: '<i class="la la-angle-left"></i>',
                    rightArrow: '<i class="la la-angle-right"></i>',
                },
                format: 'dd/mm/yyyy',
            });
        },

        inicializar_select2: function()
        {
            // Los select del subheader no necesitan select2, son simples
        },

        formatear_fecha: function(fecha)
        {
            if(!fecha) return '-';
            let fecha_obj = new Date(fecha);
            return fecha_obj.toLocaleDateString('es-MX');
        },

        formatear_hora: function(fecha)
        {
            if(!fecha) return '-';
            let fecha_obj = new Date(fecha);
            return fecha_obj.toLocaleTimeString('es-MX', {hour: '2-digit', minute: '2-digit'});
        },

        inicializar_filtros: function()
        {
            // Establecer valores por defecto en los filtros
            this.filtro_tipo_movimiento = '';
            this.filtro_almacen = '';
            this.busqueda_global = '';
            
            // Sincronizar con subheader
            appSubheader.filtro_tipo_movimiento = '';
            appSubheader.filtro_almacen = '';
            appSubheader.busqueda_global = '';
            
            // Asegurar que los select muestren "Todos"
            this.$nextTick(() => {
                $('#filtro_tipo_movimiento_subheader').val('').trigger('change');
                $('#filtro_almacen_subheader').val('').trigger('change');
            });
        },

        obtener_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/inventario/almacenes/');
            if(response.data.response == "success")
            {
                this.almacenes = response.data.data;
                appSubheader.almacenes = response.data.data;
            }
        },

        obtener_tipos_movimiento: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/inventario/tipos_movimiento/');
            if(response.data.response == "success")
            {
                this.tipos_movimiento = response.data.data;
                appSubheader.tipos_movimiento = response.data.data;
            }
        },

        obtener_datos_bitacora: async function()
        {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });

            let fecha_inicial = $("input[name='fecha_inicial']").val();
            let fecha_final = $("input[name='fecha_final']").val();
            
            // Obtener filtros del subheader
            let filtro_tipo = appSubheader.filtro_tipo_movimiento;
            let filtro_almacen = appSubheader.filtro_almacen;

            // Convertir fechas del formato dd/mm/yyyy a yyyy-mm-dd
            if(fecha_inicial && fecha_inicial.trim() !== '' && fecha_final && fecha_final.trim() !== '')
            {
                let fecha_inicial_parts = fecha_inicial.split("/");
                let fecha_final_parts = fecha_final.split("/");
                
                if(fecha_inicial_parts.length === 3 && fecha_final_parts.length === 3)
                {
                    fecha_inicial = fecha_inicial_parts[2] + '-' + fecha_inicial_parts[1] + '-' + fecha_inicial_parts[0] + ' 00:00:00';
                    fecha_final = fecha_final_parts[2] + '-' + fecha_final_parts[1] + '-' + fecha_final_parts[0] + ' 23:59:59';
                }
                else
                {
                    fecha_inicial = "";
                    fecha_final = "";
                }
            }
            // Si falta alguna, no enviar ninguna de las dos
            if(!fecha_inicial || !fecha_final)
            {
                fecha_inicial = "";
                fecha_final = "";
            }

            // Construir parámetros de manera más limpia
            let params = {};
            if(fecha_inicial) params.fecha_inicial = fecha_inicial;
            if(fecha_final) params.fecha_final = fecha_final;
            if(filtro_tipo) params.tipo_movimiento = filtro_tipo;
            if(filtro_almacen) params.id_almacen = filtro_almacen;
            if(appSubheader.busqueda_global && appSubheader.busqueda_global.trim() !== '') {
                params.busqueda_global = appSubheader.busqueda_global;
            }

            // Debug: Mostrar parámetros que se van a enviar
            console.log('Parámetros de la petición:', params);
            console.log('Filtros actuales:', {
                filtro_tipo_movimiento: filtro_tipo,
                filtro_almacen: filtro_almacen,
                busqueda_global: appSubheader.busqueda_global
            });

            let url = GLOBAL_APISERVER + '/private/dhonor/inventario/bitacora_movimientos/';
            console.log('URL completa:', url);
            
            let response = await axios.get(url, {
                params: params
            });
            
            // Debug: Mostrar respuesta completa
            console.log('Respuesta completa del API:', response.data);
            
            if(response.data.response == "success")
            {
                this.movimientos_bitacora = response.data.data;
                this.movimientos_bitacora_original = response.data.data; // Almacenar datos originales
                this.total_de_resultados = response.data.data.length;
                appSubheader.total_de_resultados = response.data.data.length;
                console.log('Movimientos obtenidos:', this.movimientos_bitacora.length);
                
                // Configurar búsqueda en tiempo real
                this.configurar_busqueda_tiempo_real();
            }
            else
            {
                console.error('Error en la respuesta:', response.data);
                toastr.error("No se pudieron obtener los datos de la bitácora");
            }

            KTApp.unblockPage();
        },

        // Búsqueda en tiempo real (sin DataTable)
        configurar_busqueda_tiempo_real: function()
        {
            const self = this;
            $('#vue-app-subheader input[v-model="busqueda_global"]').on('keyup keypress', function(e)
            {
                // Si se presiona Enter, ejecutar búsqueda
                if(e.type === 'keypress' && e.which === 13) {
                    e.preventDefault();
                    self.aplicar_filtros();
                    return;
                }
                
                // También ejecutar búsqueda con Enter en keyup
                if(e.type === 'keyup' && e.which === 13) {
                    e.preventDefault();
                    self.aplicar_filtros();
                    return;
                }
                
                const searchValue = this.value.toLowerCase();
                
                if(searchValue === '') {
                    // Si no hay búsqueda, mostrar todos los datos
                    self.movimientos_bitacora = self.movimientos_bitacora_original || [];
                    self.total_de_resultados = self.movimientos_bitacora.length;
                    appSubheader.total_de_resultados = self.movimientos_bitacora.length;
                    return;
                }
                
                // Filtrar datos por código del producto, nombre del producto o nombre de usuario
                const datos_originales = self.movimientos_bitacora_original || self.movimientos_bitacora;
                const filteredData = datos_originales.filter(function(row) {
                    const codigo = (row.SKU || '').toLowerCase(); // SKU viene del alias CODIGO(SKU)
                    const nombreProducto = (row.NOMBRE || '').toLowerCase();
                    const nombreUsuario = (row.NOMBRE_USUARIO || '').toLowerCase();
                    
                    return codigo.includes(searchValue) || 
                           nombreProducto.includes(searchValue) || 
                           nombreUsuario.includes(searchValue);
                });
                
                // Actualizar la tabla con los datos filtrados
                self.movimientos_bitacora = filteredData;
                self.total_de_resultados = filteredData.length;
                appSubheader.total_de_resultados = filteredData.length;
            });
        },

        aplicar_filtros: async function()
        {
            // Los valores ya vienen del subheader
            await this.obtener_datos_bitacora();
        },

        limpiar_filtros: function()
        {
            $("input[name='fecha_inicial']").val('');
            $("input[name='fecha_final']").val('');
            this.filtro_tipo_movimiento = '';
            this.filtro_almacen = '';
            this.busqueda_global = '';
            
            appSubheader.filtro_tipo_movimiento = '';
            appSubheader.filtro_almacen = '';
            appSubheader.busqueda_global = '';
            
            // Restaurar todos los datos originales
            if(this.movimientos_bitacora_original)
            {
                this.movimientos_bitacora = this.movimientos_bitacora_original;
                this.total_de_resultados = this.movimientos_bitacora.length;
                appSubheader.total_de_resultados = this.movimientos_bitacora.length;
            }
        }
    }
});
