axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda:"",
        total_de_resultados:"",
        cliente:"",
        todos_clientes:[],
        clientes: []
    
    },
    mounted: function () {
    },
    methods: {
        ejecutar_busqueda:async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            app.ir_inicio();
            app.get_total_resultados();
            app.filtrar_clientes();

            desbloquear_elemento('body');
        },

        exportar_clientes: function()
        {
            app.exportar_clientes();
        },

        show_modal_insertar: function () {
            appModal.limpiar_campos();
            appModal.opcion = "insertar";
            $("#datos_empresa").click();
            $("#modal-titulo").html('Agregar cliente');
            global_mostrar_modal('vue-modal-insertar-editar');
        },
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        opcion:"", //puede ser "insertar" o "editar",
        ID:"",
        ID_EXTERNO:"",
        NOMBRE_CLIENTE: "",
        CLAVE: "",
        RFC_CLIENTE: "",
        DIRECCION_CLIENTE: "",
        TELEFONO_1_CLIENTE: "",
        TELEFONO_2_CLIENTE: "",
        EMAIL_CLIENTE: "",
        RAZON_SOCIAL_CLIENTE: "",
        BANCO_CLIENTE: "",
        NO_CUENTA_CLIENTE: "",
        CLAVE_INTERBANCARIA_CLIENTE: "",
        TITULAR_CLIENTE: "", 
        BUSQUEDA: "",
        mostrar_modal_tab: 0,
        ALMACENES: [],
        SELECTED_ALMACEN: "" ,
        LISTA_TIPO_COBRO: [],
        TIPO_COBRO_ELEGIDO: "",
        LISTA_AGENTES_VENTA: [],
        AGENTE_VENTA_ELEGIDO: "",
        DESCUENTO_CONTADO: "", 
        DESCUENTO_CREDITO: "",
        LIMITE_CREDITO: 0.00,
        CREDITO_DISPONIBLE: 0.00,
        CREDITO_UTILIZADO: 0.00,
        LISTA_PRECIOS_ELEGIDA: null,
        listas_precios: []
    },
    mounted: async function () {
        await this.get_all_almacenes();
        await this.get_all_lista_precios();
        await this.get_tipos_cobro();
        await this.get_agentes_venta();
    },
    methods: {
        display_modal_tab: async function (val){
            this.mostrar_modal_tab = val;
        },
        validar_descuento(input) {
            if(isNaN(input) || input < 0 || input > 100) 
            {
                toastr.error("El descuento debe ser un número entre 0 y 100.");
                return false;
            }
            return true;
        },
        //Validar si tiene dos decimales
        validarDosDecimales: function(valor) {
            const regex = /^\d+(\.\d{1,2})?$/; // Permite números enteros o con hasta 2 decimales
            return regex.test(valor);
        },
        
        comprobar_datos: function(data)
        {
            const chars_permitidos = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '+', '-', '(', ')', ' ', 'Backspace'];
            const email_permitido = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/; // Expresión regular de un email

            let errores = [];

            if(data.NOMBRE.trim() === "")
            {
                errores.push('El nombre del cliente es obligatorio');
            }

            if(data.CLAVE.trim() === "")
            {
                errores.push('La clave del cliente es obligatoria');
            }

            if(data.BANCO.trim() === "" && data.NO_CUENTA.trim() != "")
            {
                errores.push('Llene el campo BANCO asignado al NUMERO_CUENTA')
            }

            if(data.TITULAR.trim() === "")
            {
                errores.push('Campo de Titular vacio o con caracteres incorrectos')
            }
            if(data.ALMACEN.trim() === "")
            {
                errores.push('Campo de Almacen vacio')
            }
            if(typeof data.LIMITE_CREDITO === "string" && data.LIMITE_CREDITO.trim() === "" || data.LIMITE_CREDITO === null)
            {
                errores.push('Campo de límite de crédito vacío');
            }
            /* if(data.TIPO_CUENTA.trim() === "")
            {
                errores.push('Campo de Forma de Pago vacio')
            } */
            
            if(!data.DESCUENTO_CONTADO)
            {
                errores.push('Campo de Descuento Contado vacío')
            }
            if(!data.DESCUENTO_CREDITO)
            {
                errores.push('Campo de Descuento Crédito vacío')
            }

            // Validar descuento
            if(!this.validar_descuento(this.DESCUENTO_CONTADO) || !this.validar_descuento(this.DESCUENTO_CREDITO))
            {
                return;
            }

            //Validar LIMITE_CREDITO
            if(data.LIMITE_CREDITO < data.CREDITO_UTILIZADO || data.LIMITE_CREDITO < 0 || data.CREDITO_UTILIZADO < 0){
                errores.push('El crédito es inválido');
            }

            //Validar que el LIMITE_CREDITO tenga dos decimales
            if(!this.validarDosDecimales(this.LIMITE_CREDITO)){
                errores.push("El límite de crédito debe tener hasta dos decimales.");
            }

            // Evalua que TELEFONO_1 no esté vacío y solo pueda contener números y caracteres especiales
            if (data.TELEFONO_1.trim() === "") {
                errores.push("TELEFONO_1 no puede estar vacío.");
            } else {
                let chars_telefono_1 = data.TELEFONO_1.split('');

                if (chars_telefono_1.some(char => !chars_permitidos.includes(char))) {
                    errores.push("TELEFONO_1 no es válido, asegúrese de solo ingresar números o los caracteres permitidos.");
                }
            }

            // Evalua que TELEFONO_2 solo pueda contener numeros y caracteres especiales
            if(data.TELEFONO_2.trim() != "")
            {
                let chars_telefono_2 = data.TELEFONO_2.split('');

                if(chars_telefono_2.some(char => !chars_permitidos.includes(char))){
                    errores.push("TELEFONO_2 no es valido, asegurese de solo ingresar números o los caracteres permitidos.");
                }
            }

            // Evalua que EMAIL respete la expresión regular
            if(data.EMAIL.trim() != "" && !email_permitido.test(data.EMAIL)){
                errores.push("El EMAIL ingresado no es valido.");
            }

            if(errores.length > 0){
                let cadena_error = "<strong>Por favor, corrija los siguientes campos:</strong><br>" + errores.map(error => ` - ${error}<br>`).join("");
                toastr.warning(cadena_error);
                return false;
            }

            return true;
        },

        formato_clave: function(){
            this.CLAVE = this.CLAVE.toUpperCase();
            this.CLAVE = this.CLAVE.replace(/[^A-Z0-9]/g,'');
            this.CLAVE = this.CLAVE.slice(0,3);
        },

        formato_telefono: function(event) {
            const permitidos = ['+', '-', '(', ')', ' ', 'ArrowLeft', 'ArrowRight', 'Backspace', 'Tab'];
            const presionado = event.key;

            if(!permitidos.includes(presionado) && !event.ctrlKey && !/^\d$/.test(event.key))
            {
                event.preventDefault();
            }
        },

        formato_cuenta: function(event)
        {
            const permitidos = [' ', ':',  'ArrowLeft', 'ArrowRight', 'Backspace', 'Tab'];
            const presionado = event.key;

            if (!permitidos.includes(presionado) && !event.ctrlKey && !/^\d$/.test(event.key)) {
                event.preventDefault();
            }
        },

        limpiar_campos: function ()
        {
            this.ID = "";
            this.ID_EXTERNO = "";
            this.NOMBRE_CLIENTE = "";
            this.CLAVE = "";
            this.RFC_CLIENTE = "";
            this.DIRECCION_CLIENTE = "";
            this.TELEFONO_1_CLIENTE = "";
            this.TELEFONO_2_CLIENTE = "";
            this.EMAIL_CLIENTE = "";
            this.RAZON_SOCIAL_CLIENTE = "";
            this.BANCO_CLIENTE = "";
            this.NO_CUENTA_CLIENTE = "";
            this.CLAVE_INTERBANCARIA_CLIENTE = "";
            this.TITULAR_CLIENTE = "";
            this.BUSQUEDA = "";
            this.SELECTED_ALMACEN = "",
            this.TIPO_COBRO_ELEGIDO = "",
            this.AGENTE_VENTA_ELEGIDO = "";
            this.LISTA_PRECIOS_ELEGIDA = null;
            this.DESCUENTO_CONTADO = 0;
            this.DESCUENTO_CREDITO = 0;
            this.LIMITE_CREDITO =0.00;
            this.CREDITO_DISPONIBLE= 0.00;
            this.CREDITO_UTILIZADO = 0.00;
        },
       
        get_all_almacenes: async function()
        {                        
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_almacenes/');
            if(response.data.response == "success")
            {                                
                this.ALMACENES = response.data.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
        },
        get_all_lista_precios: async function()
        {                        
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_listas_precios/');
            if(response.data.response == "success")
            {                                
                this.listas_precios = response.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
        }, 
        get_tipos_cobro: async function()
        {                        
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/catalogo_tipos_cuentas/');
            if(response.data.response == "success")
            {                                
                this.LISTA_TIPO_COBRO = response.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
        },

        get_agentes_venta: async function()
        {                        
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/clientes/clientes/vendedores/');
            if(response.data.response == "success")
            {                                
                this.LISTA_AGENTES_VENTA = response.data.data["Agentes de Venta"];
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
        },
        guardar: async function()
        {

            let th = this;
            //console.log(this.LIMITE_CREDITO);
            
            let send_data = {
                    NOMBRE: this.NOMBRE_CLIENTE,
                    CLAVE: this.CLAVE,
                    RFC: this.RFC_CLIENTE,
                    DIRECCION: this.DIRECCION_CLIENTE,
                    ID_EXTERNO: this.ID_EXTERNO,
                    TELEFONO_1: this.TELEFONO_1_CLIENTE,
                    TELEFONO_2: this.TELEFONO_2_CLIENTE,
                    EMAIL: this.EMAIL_CLIENTE,
                    RAZON_SOCIAL: this.RAZON_SOCIAL_CLIENTE,
                    BANCO: this.BANCO_CLIENTE,
                    NO_CUENTA: this.NO_CUENTA_CLIENTE,
                    CLAVE_INTERBANCARIA: this.CLAVE_INTERBANCARIA_CLIENTE,
                    TITULAR: this.TITULAR_CLIENTE,
                    ALMACEN: this.SELECTED_ALMACEN,
                    TIPO_CUENTA: this.TIPO_COBRO_ELEGIDO,
                    VENDEDOR_ELEGIDO: this.AGENTE_VENTA_ELEGIDO,
                    LISTA_PRECIOS: this.LISTA_PRECIOS_ELEGIDA,
                    DESCUENTO_CONTADO: this.DESCUENTO_CONTADO,
                    DESCUENTO_CREDITO: this.DESCUENTO_CREDITO,
                    LIMITE_CREDITO: this.LIMITE_CREDITO,
            };

            for(let [key, value] of Object.entries(send_data))
            {
                if (value === null){
                    send_data[key] = "";
                }
            }

            if(th.opcion == "insertar")
            {
                if(!this.comprobar_datos(send_data))
                    return;

                for(let [key, value] of Object.entries(send_data))
                {
                    if (value === ""){
                        send_data[key] = null;
                    }
                }

                bloquear_elemento('body', '#000000', 0.2, null, null);
            
                let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/clientes/cliente/', send_data);
                desbloquear_elemento('body');

                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                global_esconder_modal('vue-modal-insertar-editar');
                app.cambiar_cantidad_registros();

                if(response.data.response == "success"){
                    setTimeout(() => {
                        Swal.close();
                    }, 1500);
                }
            }
            else if (th.opcion == "editar")   
            {
                if(!this.comprobar_datos(send_data))    
                {
                    return; 
                }

                for(let [key, value] of Object.entries(send_data)){
                    if(value === ""){
                        send_data[key] = null;
                    }
                }

                //Calcular el CREDITO_DISPONIBLE
                NUEVO_CREDITO_DISPONIBLE = this.LIMITE_CREDITO- this.CREDITO_UTILIZADO;
                send_data.CREDITO_DISPONIBLE = NUEVO_CREDITO_DISPONIBLE;

                send_data.ID = th.ID;

                bloquear_elemento('body', '#000000', 0.2, null, null);

                let response = await axios.put(GLOBAL_APISERVER + '/private/nodum/clientes/cliente/', send_data);

                desbloquear_elemento('body');

                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                global_esconder_modal('vue-modal-insertar-editar');
                app.cambiar_cantidad_registros();

                if (response.data.response == "success") {
                    setTimeout(() => {
                        Swal.close();
                    }, 1500);
                }
            }
        }
    }
});

var app = new Vue(
{
    el: '#vue-content',
    data: {
        clientes: [],
        total_de_registros: 0,
        total_de_paginas: null,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 50,
        pagina_actual: 1,
        datos_exportar: []
    },
    mounted: function(){
        this.get_total_resultados();
        this.filtrar_clientes();

    },
    methods: {
        show_modal_editar: async function (_id) 
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            appModal.mostrar_modal_tab = 0
            appModal.opcion = "editar";
            $("#datos_empresa").click();
            $("#modal-titulo").html('Editar cliente');

            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/clientes/cliente_by_id/?id='+_id);
            let responseAlmacen= await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_almacenes/');
            let responseTipoPago = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/get_tipo_cuentas/');
            let clienteData = response.data.data;
            let tipoPagoData = responseTipoPago.data.data;
            let almacenData = responseAlmacen.data.data.data;
            
            for (let tipo of tipoPagoData) {
                if (tipo.ID == clienteData.ID_TIPO_INTENCION_PAGO_DEFAULT) {
                    appModal.TIPO_COBRO_ELEGIDO = tipo.ID;    
                    break;
                }
            }
            
            for (let almacen of almacenData) {
                if (almacen.ID == clienteData.ID_ALMACEN_DEFAULT) {
                    appModal.SELECTED_ALMACEN = almacen.ID;
                    break; 
                }
            }
            
            this.almacenes  =  responseAlmacen.data.data;
            appModal.ID = _id;
            appModal.ID_EXTERNO = response.data.data.ID_EXTERNO;
            appModal.NOMBRE_CLIENTE = response.data.data.NOMBRE;
            appModal.CLAVE = response.data.data.CLAVE;
            appModal.RFC_CLIENTE = response.data.data.RFC;
            appModal.DIRECCION_CLIENTE = response.data.data.DIRECCION;
            appModal.TELEFONO_1_CLIENTE = response.data.data.TELEFONO_1;
            appModal.TELEFONO_2_CLIENTE = response.data.data.TELEFONO_2;
            appModal.EMAIL_CLIENTE = response.data.data.EMAIL;
            appModal.RAZON_SOCIAL_CLIENTE = response.data.data.RAZON_SOCIAL;
            appModal.BANCO_CLIENTE = response.data.data.BANCO;
            appModal.NO_CUENTA_CLIENTE = response.data.data.NO_CUENTA;
            appModal.DESCUENTO_CONTADO = response.data.data.DESCUENTO_CONTADO;
            appModal.DESCUENTO_CREDITO = response.data.data.DESCUENTO_CREDITO;
            appModal.CLAVE_INTERBANCARIA_CLIENTE = response.data.data.CLAVE_INTERBANCARIA;
            appModal.TITULAR_CLIENTE = response.data.data.TITULAR;
            appModal.AGENTE_VENTA_ELEGIDO = response.data.data.ID_VENDEDOR_ASIGNADO;
            appModal.LISTA_PRECIOS_ELEGIDA = response.data.data.ID_LISTA_PRECIOS;
            appModal.LIMITE_CREDITO = response.data.data.LIMITE_CREDITO;
            appModal.CREDITO_DISPONIBLE = response.data.data.CREDITO_DISPONIBLE;
            appModal.CREDITO_UTILIZADO = response.data.data.CREDITO_UTILIZADO;

            desbloquear_elemento('body');
            global_mostrar_modal('vue-modal-insertar-editar');
            
        },

        get_all_clientes: async function() 
        {
            if(global_busqueda == null)
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/clientes/all_clientes/');
                this.clientes = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
            else
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/clientes/all_clientes/?p='+global_pagina+'&b='+global_busqueda);
                this.clientes = response.data.data;
                appSearch.total_de_resultados = response.data.total;
            }
        },

        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/clientes/all_clientes/?busqueda=' + appSearch.busqueda);
            this.total_de_registros = parseInt(response.data.total);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_clientes: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando clientes...");

            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/clientes/all_clientes/?pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&busqueda=${appSearch.busqueda}`);
            this.clientes = response.data.data;
            
            desbloquear_elemento('body');
        },

        ir_inicio: async function()
        { 
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio();
            await this.filtrar_clientes();

            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_clientes();

            desbloquear_elemento('body');
        },

        ver_detalles_cliente: function(_id_cliente, _operation)
        {
            let url = `./?view=nodum_clientes-cliente-perfil&operation=${_operation}&id_cliente=${_id_cliente}`;
            let pesania_nueva = window.open(url, '_blank');
            pesania_nueva.addEventListener('load', () => {
                let url_nueva_pestania = new URL(pesania_nueva.location);
                url_nueva_pestania.searchParams.delete('operation');
                url_nueva_pestania.searchParams.delete('id_cliente');
                pesania_nueva.history.replaceState(null, '', url_nueva_pestania.toString());
            });
        },

        eliminar_registro: async function(_id)
        {
            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas eliminar este registro?", "Esta acción no se puede deshacer", "warning", "Si, deseo borrarlo",
                async function() {
                    let send_data = {
                                        ID: _id
                    };
                    bloquear_elemento('body', '#000000', 0.2, null, null);

                    let response = await axios.put(GLOBAL_APISERVER + '/private/nodum/clientes/eliminar/cliente/', send_data);

                    desbloquear_elemento('body');
                    
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    global_esconder_modal('vue-modal-insertar-editar');
                    app.cambiar_cantidad_registros();

                    if (response.data.response == "success") {
                        setTimeout(() => {
                            Swal.close();
                        }, 1500);
                    }
                }
            );
        },

        exportar_clientes: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Obteniendo datos de clientes...");
            
            try
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/clientes/obtener/datos_fiscales/clientes/');
                
                if(response.data.response === 'success')
                {
                    this.datos_exportar = response.data.data || [];
                    desbloquear_elemento('body');
                    await this.exportar_excel();
                }
                else
                {
                    desbloquear_elemento('body');
                    toastr.error("No se pudo obtener la información para exportar");
                }
            }
            catch (error)
            {
                desbloquear_elemento('body');
                toastr.error("Error al obtener los datos para exportar");
            }
        },

        exportar_excel: async function()
        {
            if(this.datos_exportar.length === 0)
            {
                toastr.error('No hay datos para exportar');
                return;
            }

            try
            {
                if(typeof ExcelJS === 'undefined')
                {
                    const script = document.createElement('script');
                    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js';
                    document.head.appendChild(script);
                    
                    await new Promise((resolve, reject) =>
                    {
                        script.onload = resolve;
                        script.onerror = reject;
                        setTimeout(() => reject(new Error('Timeout loading ExcelJS')), 10000);
                    });
                }

                const workbook = new ExcelJS.Workbook();
                const worksheet = workbook.addWorksheet('Clientes');

                const excel_header_border = {
                    top: { style: 'thin', color: { argb: 'FF000000' } },
                    left: { style: 'thin', color: { argb: 'FF000000' } },
                    bottom: { style: 'thin', color: { argb: 'FF000000' } },
                    right: { style: 'thin', color: { argb: 'FF000000' } }
                };

                const excel_cell_border = {
                    top: { style: 'thin', color: { argb: 'FFCCCCCC' } },
                    left: { style: 'thin', color: { argb: 'FFCCCCCC' } },
                    bottom: { style: 'thin', color: { argb: 'FFCCCCCC' } },
                    right: { style: 'thin', color: { argb: 'FFCCCCCC' } }
                };

                const excel_header_style = {
                    font: {
                        bold: true,
                        color: { argb: 'FF212529' }
                    },
                    fill: {
                        type: 'pattern',
                        pattern: 'solid',
                        fgColor: { argb: 'FFE9ECEF' }
                    },
                    border: excel_header_border,
                    alignment: {
                        vertical: 'middle',
                        horizontal: 'left'
                    }
                };

                const excel_cell_style = {
                    border: excel_cell_border,
                    alignment: {
                        vertical: 'middle',
                        horizontal: 'left'
                    }
                };

                const headers = [
                    'ID',
                    'Razón social',
                    'RFC',
                    'Email',
                    'Teléfono',
                    'Dirección',
                    'Clave régimen fiscal',
                    'Régimen fiscal',
                    'Clave uso CFDI',
                    'Uso CFDI'
                ];

                const header_row = worksheet.addRow(headers);
                header_row.eachCell((cell, colNumber) =>
                {
                    cell.style = excel_header_style;
                });

                this.datos_exportar.forEach(cliente =>
                {
                    const row_data = [
                        cliente.ID || '',
                        cliente.RAZON_SOCIAL || '',
                        cliente.RFC || '',
                        cliente.EMAIL || '',
                        cliente.TELEFONO_1 || '',
                        cliente.DIRECCION || '',
                        cliente.CLAVE_REGIMEN_FISCAL || '',
                        cliente.REGIMEN_FISCAL || '',
                        cliente.CLAVE_USO_CFDI || '',
                        cliente.USO_CFDI || ''
                    ];
                    
                    const row = worksheet.addRow(row_data);
                    row.eachCell((cell, colNumber) =>
                    {
                        cell.style = excel_cell_style;
                    });
                });

                worksheet.columns.forEach((column, index) =>
                {
                    let max_length = 0;
                    column.eachCell({ includeEmpty: true }, cell =>
                    {
                        let column_length = cell.value ? cell.value.toString().length : 0;
                        if(column_length > max_length)
                        {
                            max_length = column_length;
                        }
                    });
                    const header_length = headers[index] ? headers[index].length : 0;
                    max_length = Math.max(max_length, header_length);
                    column.width = Math.min(Math.max(max_length + 4, 15), 60);
                });

                const fecha_actual = new Date();
                const dia = fecha_actual.getDate().toString().padStart(2, '0');
                const mes = (fecha_actual.getMonth() + 1).toString().padStart(2, '0');
                const anio = fecha_actual.getFullYear().toString().slice(-2);
                const nombre_archivo = `Clientes_${dia}-${mes}-${anio}.xlsx`;

                const buffer = await workbook.xlsx.writeBuffer();
                const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = nombre_archivo;
                a.click();
                URL.revokeObjectURL(url);
                
                toastr.success('Archivo Excel generado correctamente');
                
            }
            catch (error)
            {
                toastr.error('Error al generar el archivo Excel: ' + (error.message || 'Error desconocido'));
            }
        },
    },
});
