axios.defaults.headers.common['token'] = global_token; // for all requests4

let app = new Vue({
  el: '#vue-content',
  data: {
    id_carrito: null,
    limite_pagina: 10,
    pagina: 1,
    total_registros: 0,
    total_de_paginas: 0,
    productos: [],
    productos_inexistentes: [],
    subtotal: 0,
    cargando: false,
    uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
  },
  mounted: async function() {
    await this.get_carrito();
    this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");

  },
  methods: {
    get_carrito: async function() {
        bloquear_pagina('#000', 0.2, 'Por favor, espere...');
        try
        {
            const response = await axios.get(`${global_apiserver}/public/nodum/carrito/?id_usuario=${GLOBAL_ID}`)
            if(response.data.response == "success") {
                this.productos = response.data.data.INFO_CARRITO;
                this.subtotal = response.data.data.SUBTOTAL;  
                if(this.productos && this.productos.length > 0 )
                    this.id_carrito = this.productos[0].ID_CARRITO;
            }
            else {
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                });
            }
        }finally {
            desbloquear_pagina();
        }
    },
    cotizar: async function() {
        // Bloquear la página
        bloquear_pagina('#000', 0.2, 'Estamos Creando su Cotización Por favor, espere...');
        try {
            let response = await axios.put(`${global_apiserver}/public/nodum/carrito/actualizar_carrito/?id_usuario=${GLOBAL_ID}`, this.productos);
    
            if (response.data.response !== "success") {
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                });
                return;
            }
    
            response = await axios.post(`${global_apiserver}/public/nodum/carrito/cotizar/?id_carrito=${this.id_carrito}&id_usuario=${GLOBAL_ID}`);
            if (response.data.response == "success") {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./perfil_cliente", 2500);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                });
            }
        }finally {
            // Desbloquear la página
            desbloquear_pagina();
        }
    },
    eliminar_producto: async function(_id_carrito, _id_producto){
        // Bloquear la página
        bloquear_pagina('#000', 0.2, 'Eliminando Producto Por favor, espere...');

    try {
        const response = await axios.delete(`${global_apiserver}/public/nodum/carrito/delete_producto/?id_producto=${_id_producto}&id_usuario=${GLOBAL_ID}`)
        if(response.data.response == "success")
        {
            Swal.fire({
                title: "Producto eliminado",
                text: "El producto Se ha eliminado del carrito.",
                icon: "success",
                timer: 1500
            });
            await this.get_carrito();
        }
        else
        {
            Swal.fire({
                icon: 'error',
                title: '¡Algo salió mal!',
                html: response.data.message
            });
        }  
    }finally {
            // Desbloquear la página
            desbloquear_pagina();
        }
    },
    actualizar_cantidad: async function(index, operation){
        let producto = this.productos[index];
        let cantidad = parseInt(producto.CANTIDAD);
    
        if(operation === 'dec' && cantidad > 1)
        {
            cantidad--;
        }
        else if (operation === 'inc') {
            cantidad++;
        }
    
        producto.CANTIDAD = cantidad;
        producto.TOTAL = parseFloat((cantidad * parseFloat(producto.PRECIO_REFERENCIA)).toFixed(2));
        this.recalcular_subtotal()
    },
    actualizar_cantidad_manualmente: async function(event, index){
        let producto = this.productos[index];
        let cantidad = parseInt(event.target.value)

        if(cantidad < 1 || isNaN(cantidad)) {
          cantidad = 1;
        }
    
        producto.CANTIDAD = cantidad;
        producto.TOTAL = parseFloat((cantidad * parseFloat(producto.PRECIO_REFERENCIA)).toFixed(2));
        this.recalcular_subtotal()
    },
    actualizar_carrito: async function(){
    
        const response = await axios.put(`${global_apiserver}/public/nodum/carrito/actualizar_carrito/?id_usuario=${GLOBAL_ID}`, this.productos)
        if(response.data.response == "success")
          {
          Swal.fire({
            title: "Carrito actualizado",
            text: "El carrito se ha actualizado correctamente.",
            icon: "success",
            timer: 1500
          }).then((result) => {
            window.location = "./perfil_cliente";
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
    ruta_a_imagen(nombre_imagen) {
        return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
    },
    recalcular_subtotal: function() {
      let subtotal_nuevo = 0
      for(producto of this.productos) {
        subtotal_nuevo += parseFloat(producto.TOTAL)
      }
  
      this.subtotal = Number(subtotal_nuevo.toFixed(2));
    },

    comprar: async function()
    {
        let response = await axios.put(`${global_apiserver}/public/nodum/carrito/actualizar_sin_validar/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`, this.productos);
        if(response.data.response !== "success")
        {
            Swal.fire({
                icon: 'error',
                title: '¡Algo salió mal!',
                html: response.data.message
            });
            return;
        }
        await appModalOrdenVenta.get_compra(this.id_carrito);
    },

    eliminar_carrito: async function()
    {
        global_crear_swalfire_funcion_confirmado("Eliminaras el carrito ", "¿Estas seguro de elimnar el carrito?", "question", "Sí, eliminar",this.confirmar_eliminacion_carrito, null)
    },

    confirmar_eliminacion_carrito: async function () 
    {
        bloquear_pagina('#000', 0.2, 'Por favor, espere se esta eliminando...');
        try{
        let response = await axios.post(global_apiserver + `/public/nodum/carrito/eliminar_carrito/?id_carrito=${this.id_carrito}&id_usuario=${GLOBAL_ID}`);
        if(response.data.response == "success")
        {
            global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./tienda", 3000)
            await this.get_carrito();
        }
        else
        {
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
        }   
        } finally{
            desbloquear_pagina();
        }
    },

    subir_archivo: async function(event)
    {
        const fileInput = event.target; // Guardamos referencia al input file
        const file = fileInput.files[0];

        if (!file) 
        {
            global_crear_swalfire_sin_accion("No se seleccionó ningún archivo", "Por favor, seleccione un archivo", "warning", 'Ok');
            return;
        }

        const reader = new FileReader();

        reader.onload = async (e) => 
        {
            const data = new Uint8Array(e.target.result);
            const workbook = XLSX.read(data, { type: "array" });
    
            const hoja_nombre = workbook.SheetNames[0];
            const hoja = workbook.Sheets[hoja_nombre];
            const datos = XLSX.utils.sheet_to_json(hoja);
                
            datos.forEach((dato) => {
                Object.entries(dato).forEach(([key, value]) => {
                    dato[key.toUpperCase()] = value;
                })
            })
            
            await this.procesar_datos_excel(datos);

            fileInput.value = "";
        };

        reader.readAsArrayBuffer(file); 
    },

    procesar_datos_excel: async function(datos) 
    {
        console.log(datos);
        productos_inexistentes = [];
        productos_sin_stock = [];

        const datosIniciales = datos.length;

        datos = datos.filter(item => item.CANTIDAD > 0);

        //Validacion de que la cantidad de productos no sea menor a 1
        if (datos.length !== datosIniciales) 
            {
                await Swal.fire({
                    title: 'Información',
                    text: 'Algunos SKU no incluian una cantidad valida por lo que fueron omitidos',
                    icon: 'info',
                    confirmButtonText: 'OK'
                });
            }  
            //Validar que el sku exista para un producto y tenga existencias suficientes
                for (let i = datos.length - 1; i >= 0; i--) 
                {
                    const producto = datos[i];
                    try 
                    {
                        const response = await axios.get(`${global_apiserver}/public/nodum/productos/busqueda/?busqueda=${producto.CODIGO_BARRA}`);
                        if (!response || response.data.data.result.length === 0) 
                            {
                                productos_inexistentes.push(producto.CODIGO_BARRA);
                                datos.splice(i, 1);
                            } else 
                            {
                                const productoEncontrado = response.data.data.result[0];
                                producto.ID_PRODUCTO = productoEncontrado.ID;

                            // if (productoEncontrado.EXISTENCIAS < producto.CANTIDAD) 
                            //     {
                            //         productos_sin_stock.push(producto.SKU);
                            //         datos[i].CANTIDAD = productoEncontrado.EXISTENCIAS;
                            //         console.log(`No hay suficiente stock para el producto con SKU: ${producto.SKU}, se insertaran las existencias disponibles`);
                            //         //datos.splice(i, 1);
                            //     }
                            }
                    } catch (error) {
                        console.error(`Error al buscar el producto con SKU: ${producto.SKU}:`, error);
                    }
                }

                if (productos_inexistentes.length > 0)
                    {
                        await Swal.fire({
                        title: 'Alerta',
                        html: `Los siguientes SKU no existen y fueron omitidos:<br><b>${productos_inexistentes.join(', ')}</b>`,
                        icon: 'warning',
                        confirmButtonText: 'Entendido'
                        });
                    }

                // if (productos_sin_stock.length > 0)
                //     {
                //         await Swal.fire({
                //         title: 'Alerta',
                //         html: `Los siguientes SKU no cuentan con existencias suficientes disponibles en almacén:<br><b>${productos_sin_stock.join(', ')}</b>.<br><br>Se insertó la cantidad que se encuentra disponible`,
                //         icon: 'warning',
                //         confirmButtonText: 'Entendido'
                //         });
                //     }
            
            //Validar si un producto ya esta en el carrito y se remplaza su cantidad
            try {
                const carrito = await axios.get(`${global_apiserver}/public/nodum/carrito/?id_usuario=${GLOBAL_ID}`);
            
                const productos_carrito = carrito.data.data.INFO_CARRITO;
                if (productos_carrito.length > 0) 
                {
                    for (let i = 0; i < datos.length; i++) 
                    {
                        const producto_excel = datos[i];
                        // Recorremos todo el carrito para cada elemento de datos
                        for (let j = 0; j < productos_carrito.length; j++) 
                        {
                            const producto_carrito = productos_carrito[j];
                            if(producto_carrito.SKU == producto_excel.SKU) 
                            {
                                const buscar_producto = await axios.get(`${global_apiserver}/public/nodum/productos/busqueda/?busqueda=${producto_excel.SKU}`);
                                await axios.delete(`${global_apiserver}/public/nodum/carrito/delete_producto/?id_producto=${buscar_producto.data.data.result[0].ID}&id_usuario=${GLOBAL_ID}`)
                            }
                        }
                    }
                } else {
                    console.log("No hay productos en el carrito.");
                }
            
            } catch (error) {
                console.error(`Error al buscar el producto con SKU:`, error);
            }
            
            //Agregar cada producto, añadir validaciones arriba 
            try {
                await Promise.all(datos.map(async (producto) => {

                    const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`,{ ...producto, id_usuario: GLOBAL_ID, uuid: this.uuid });
            
                    if (response.data.response === "success") 
                        {
                        Swal.fire({
                            title: "Producto agregado",
                            text: "Su producto se agregó a su carrito",
                            icon: "success",
                            timer: 2500
                        });
                        } else {
                        Swal.fire({
                            icon: 'error',
                            title: '¡Algo salió mal!',
                            html: response.data.message
                        });
                    }
                }));

                this.get_carrito();

            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error en la conexión',
                    text: 'No se pudo conectar con la API. Por favor intente más tarde.'
                });
                console.error('Error al enviar el producto:', error);
            }
        },
  }
})

var appModalOrdenVenta = new Vue({
    el: "#nodum-preparar-odv",
    data: {
        productos: [],
        lista_tipos_cuentas: [],
        almacen: null,
        cuenta_elegida: null,
        id_cliente: 0,
        tipo_pago: "",
        id_intencion_pago: 0,
        id_carrito: 0
    },
    mounted: async function () {
        this.get_lista_tipos_cuentas();
    },
    methods: {
        get_compra: async function (_id_carrito)
        {
            bloquear_pagina('#000', 0.2, 'Por favor, espere...');
            try {
                let response =  await axios.get(global_apiserver + '/public/nodum/carrito/compra/?id_usuario=' + GLOBAL_ID + '&id_carrito=' + _id_carrito);
                if(response.data.response == "error")
                {
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
                }
                else if(response.data.data.ALMACEN == null || response.data.data.ALMACEN == '')
                {
                    global_crear_swalfire_funcion_confirmado("No tiene almacén definido", "Debes de solicitar un almacén para realizar la compra. <br> ¿Quieres cotizar tu carrito?", "warning", "Sí, cotizar", app.cotizar, null);
                    return
                }
                else if(response.data.response == "success")
                {
                    global_mostrar_modal('nodum-preparar-odv');
                    this.productos = response.data.data.PRODUCTOS;
                    this.almacen = response.data.data.ALMACEN;
                    this.id_cliente = response.data.data.CLIENTE;
                    this.tipo_pago = response.data.data.TIPO_INTENCION_PAGO;
                    this.id_intencion_pago = response.data.data.ID_INTENCION_PAGO;
                    this.id_carrito = _id_carrito;
                    global_mostrar_modal('nodum-imprimir-odv');
                }
            }
            finally {
                desbloquear_pagina();
            }
        },

        get_lista_tipos_cuentas: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/catalogo/tipos_cuentas/');
            this.lista_tipos_cuentas = response.data.data;
        },

        validacion_compra: async function () 
        {
            if(this.tipo_pago == null)
            {
                global_crear_swalfire_sin_accion("Pago inexistente", "No hay intención de pago relacionado", "warning", 'Ok');
                return
            }
            let faltantes = this.productos.some(producto => (producto.CANTIDAD - producto.EXISTENCIAS) > 0);
            if(faltantes > 0)
            {
                global_crear_swalfire_funcion_confirmado("¿Deseas realizar la compra?", "Tienes productos faltantes. ¿Quieres continuar con faltantes?", "question", "Sí, comprar",this.confirmar_compra, null)
                return
            }
            await this.confirmar_compra();
        },

        confirmar_compra: async function ()
        {
            global_esconder_modal('nodum-preparar-odv');
            bloquear_pagina('#000', 0.2, 'Por favor, espere generando compra...');
            try {
                let data =
                {
                    ID_CLIENTE: this.id_cliente,
                    ID_ALMACEN_SALIDA: this.almacen,
                    STATUS: 'CREADA',
                    TIPO_INTENCION_PAGO: this.id_intencion_pago,
                    ID_USUARIO: GLOBAL_ID,
                    PRODUCTOS: this.productos,
                    ID_CARRITO: this.id_carrito,
                };
    
                let response =  await axios.post(global_apiserver + '/public/nodum/compra/confirmar_compra/', data);
                if(response.data.response == "success")
                {
                    global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./perfil_cliente", 2500)
                }
                else if(response.data.response == "error")
                {
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
                }
            } 
            finally {
                desbloquear_pagina();
            }
        },
        preunta_cotizacion: async function () 
        {
            global_crear_swalfire_funcion_confirmado("¿Deseas realizar una cotización? ", "Tienes productos en el carrito. ¿Quieres cotizarlos?", "question", "Sí, cotizar", app.cotizar, null)
        }
    }
})