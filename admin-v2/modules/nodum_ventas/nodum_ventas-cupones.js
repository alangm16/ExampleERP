axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;
// controlador del buscador

var appSearch = new Vue(
{
    el: '#vue-search',
    data:
    {
        busqueda: "",
        total_de_resultados: 0,
    },
    methods:
    {
        ejecutar_busqueda: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            app.ir_inicio();
            await app.get_total_resultados();
            await app.filtrar_cupones();
            desbloquear_elemento('body');
        },

        incertar_cupon: function()
        {
            app.incertar_cupon();
        }
    }
});
// Controlador principal

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        cupones: [],
        total_de_registros: 0,
        total_de_paginas: 1,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 50,
        pagina_actual: 1,
        modo_modal: 'insertar',
        total_de_resultados: 0,
        // Objeto cupón
        cupon:
        {
            ID: null,
            ACTIVO: true,
            CUPON: "",
            DESCRIPCION: "",
            TIPO: "Porcentaje",
            VALOR: 0,
            MINIMO_COMPRA: 0,
            MAXIMO_DESCUENTO: 0,
            LIMITE: null,
            VIGENCIA_INICIO: "",
            VIGENCIA_FINAL: "",
            VENTAS_PRODUCTOS: "Ventas",
            PRODUCTOS_SELECCIONADOS: []
        },
        //  productos
        productos: [],
        productosFiltrados: [],
        busquedaProductos: ""
    },

    watch:
    {
        //  validacion reactiva del cupon
        'cupon.TIPO'(nuevo)
        {
            if(nuevo === 'Porcentaje' && this.cupon.VALOR > 100)
            {
                this.cupon.VALOR = 100;
            }
            if(nuevo === 'Cantidad')
            {
                this.cupon.MAXIMO_DESCUENTO = 0;
            }
        },
        'cupon.VALOR'(nuevo)
        {
            if(this.cupon.TIPO === 'Porcentaje' && nuevo > 100)
            {
                this.cupon.VALOR = 100;
            }
        },
        busquedaProductos () 
        {
            if (this.cupon.VENTAS_PRODUCTOS === 'Productos') 
            {
                this.filtrar_productos()
            }
        },

        'cupon.VENTAS_PRODUCTOS'(nuevo)
        {
            if (nuevo === 'Productos')
            {
                this.busquedaProductos = ''
                this.productosFiltrados = [...this.productos]
            } else
            {
                this.busquedaProductos = ''
                this.productosFiltrados = []
                this.cupon.PRODUCTOS_SELECCIONADOS = []
            }
        }
    },

    async mounted()
    {
        await this.get_total_resultados();
        await this.filtrar_cupones();
        await this.cargar_todos_los_productos();
        await this.filtrar_productos();
    },

    methods:
    {
        // Obtener total de resultados para paginación
        get_total_resultados: async function()
        {
            const resp = await axios.get(`${GLOBAL_APISERVER}/private/nodum/ventas/obtener_cupones/?busqueda=${encodeURIComponent(appSearch.busqueda)}`);
            this.total_de_registros = parseInt(resp.data.total);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_resultados = parseInt(resp.data.total);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        cargar_todos_los_productos: async function()
        {
            // Construiremos la URL básica con busqueda. Si no hay texto, enviamos cadena vacía.
            const texto = encodeURIComponent(this.busquedaProductos || "");
            try
            {
                const resp = await axios.get(`${GLOBAL_APISERVER}/private/nodum/inventario/all_productos/?busqueda=${texto}`);
                if(resp.data.response === "success")
                {
                    // Supongamos que resp.data.data es el array de objetos de productos
                    this.productos = resp.data.data;
                    // Por defecto, mostramos todo
                    this.productosFiltrados = [...this.productos];
                }
                else
                {
                    // Si el backend devolvió error, limpiamos
                    console.warn("No se pudieron cargar productos: ", resp.data.message);
                    this.productos = [];
                    this.productosFiltrados = [];
                }
            }
            catch (error)
            {
                console.error("Error al obtener productos:", error);
                this.productos = [];
                this.productosFiltrados = [];
            }
        },

          filtrar_productos() {
            const term = this.sin_acentos(this.busquedaProductos.trim().toLowerCase())
            if (!term) 
            {
                this.productosFiltrados = [...this.productos]
                return
            }

            this.productosFiltrados = this.productos.filter(prod => 
            {
                const nombre = this.sin_acentos(String(prod.NOMBRE_PRODUCTO || '').toLowerCase())
                const sku = this.sin_acentos(String(prod.SKU            || '').toLowerCase())
                const descr = this.sin_acentos(String(prod.DESCRIPCION    || '').toLowerCase())
                return nombre.includes(term) || sku.includes(term) || descr.includes(term)
            })
        },

        // Cargar/filtrar lista de cupones
        filtrar_cupones: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando cupones…");
            const resp = await axios.get(`${GLOBAL_APISERVER}/private/nodum/ventas/obtener_cupones/?busqueda=${encodeURIComponent(appSearch.busqueda)}&pagina=${this.pagina_actual}&cantidad=${this.cantidad_registros_elegida}`);
            this.cupones = resp.data.data;
            desbloquear_elemento('body');
        },
        // Llevar página a la 1 antes de volver a filtrar
        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            await this.ir_inicio();
            await this.filtrar_cupones();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            if(_p < 1 || _p > this.total_de_paginas) return;
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_cupones();
            desbloquear_elemento('body');
        },
        // Abrir modal para "insertar" un nuevo cupón
        incertar_cupon: function()
        {
            this.modo_modal = 'insertar';
            // Reiniciamos el objeto "cupon" a valores por defecto
            this.cupon = {
                ID: null,
                ACTIVO: true,
                CUPON: "",
                DESCRIPCION: "",
                TIPO: "Porcentaje",
                VALOR: 0,
                MINIMO_COMPRA: 0,
                MAXIMO_DESCUENTO: 0,
                LIMITE: null,
                VIGENCIA_INICIO: "",
                VIGENCIA_FINAL: "",
                VENTAS_PRODUCTOS: "Ventas",
                PRODUCTOS_SELECCIONADOS: [] // AGREGADO: Inicializar array
            };
            // AGREGADO: Reiniciar también las propiedades de productos
            this.busquedaProductos = "";
            this.productosFiltrados = [...this.productos]; // Copiar todos los productos
            $('#modal-cupon').modal('show');
        },
        // Abrir modal con datos precargados para "editar"
        // Función corregida para editar cupón
        editar_cupon: async function(id)
        {
            const encontrado = this.cupones.find(c => c.ID === id);
            if(!encontrado) return;
            this.modo_modal = 'editar';
            // Cargar datos del cupón
            this.cupon = {
                ID: encontrado.ID,
                ACTIVO: Boolean(Number(encontrado.ACTIVO)),
                CUPON: encontrado.CUPON || "",
                DESCRIPCION: encontrado.DESCRIPCION || "",
                TIPO: encontrado.TIPO || "Porcentaje",
                VALOR: Number(encontrado.VALOR) || 0,
                MINIMO_COMPRA: Number(encontrado.MINIMO_COMPRA) || 0,
                MAXIMO_DESCUENTO: Number(encontrado.MAXIMO_DESCUENTO) || 0,
                LIMITE: encontrado.LIMITE === null ? null : Number(encontrado.LIMITE),
                VIGENCIA_INICIO: encontrado.VIGENCIA_INICIO || "",
                VIGENCIA_FINAL: encontrado.VIGENCIA_FINAL || "",
                VENTAS_PRODUCTOS: encontrado.VENTAS_PRODUCTOS || "Ventas",
                PRODUCTOS_SELECCIONADOS: [], // Inicializamos vacío
                CONTADOR_USO: Number(encontrado.CONTADOR_USO || encontrado.VECES_USADO || 0)
            };
            // IMPORTANTE: Siempre cargar todos los productos primero
            await this.cargar_todos_los_productos();
            // Si aplica a productos específicos, cargar los productos vinculados
            if(this.cupon.VENTAS_PRODUCTOS === "Productos")
            {
                try
                {
                    const resp = await axios.get(`${GLOBAL_APISERVER}/private/nodum/ventas/get_productos_cupon/?id_cupon=${id}`);
                    if(resp.data.response === "success" && resp.data.data)
                    {
                        // Extraer solo los IDs de los productos vinculados
                        this.cupon.PRODUCTOS_SELECCIONADOS = resp.data.data
                    }
                }
                catch (error)
                {
                    console.error("Error al cargar productos del cupón:", error);
                    this.cupon.PRODUCTOS_SELECCIONADOS = [];
                }
            }
            // Inicializar filtros de productos
            this.busquedaProductos = "";
            this.productosFiltrados = [...this.productos];
            $('#modal-cupon').modal('show');
        },
        // NUEVA FUNCIÓN: Manejar cambio de tipo de descuento
        cambiar_tipo_descuento: function()
        {
            // Si cambia de cantidad a porcentaje y el valor es mayor a 100, ajustarlo
            if(this.cupon.TIPO === 'Porcentaje' && this.cupon.VALOR > 100)
            {
                this.cupon.VALOR = Math.min(this.cupon.VALOR, 100);
                Swal.fire(
                {
                    title: "Valor ajustado",
                    text: "El porcentaje se ha limitado a 100%",
                    icon: "info",
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        },

        validar_formulario: async function()
        {
            const limite_num = Number(this.cupon.LIMITE);
            // Validación de campos requeridos
            if(!this.cupon.CUPON.trim())
            {
                Swal.fire(
                {
                    title: "Campo requerido",
                    text: "El nombre del cupón es obligatorio",
                    icon: "warning"
                });
                return false;
            }
            if(this.cupon.LIMITE !== null && this.cupon.LIMITE !== '' && this.cupon.LIMITE !== 0)
            {
                const limite = Number(this.cupon.LIMITE);
                if(limite < this.cupon.CONTADOR_USO)
                {
                    Swal.fire(
                    {
                        title: 'Límite inválido',
                        text: `El cupón ya se ha usado ${this.cupon.CONTADOR_USO} veces. ` +
                            `No puedes fijar un límite de ${limite}.`,
                        icon: 'warning'
                    });
                    return false;
                }
            }
            // Validación de caracteres especiales en el nombre del cupón
            const patron = /^[A-Za-z0-9_-]+$/;
            if(!patron.test(this.cupon.CUPON.trim()))
            {
                Swal.fire(
                {
                    title: "Formato inválido",
                    text: "El nombre del cupón solo puede contener letras, números, guiones y guiones bajos",
                    icon: "warning"
                });
                return false;
            }
            // Validación de tipo de descuento en caso de que
            if(this.cupon.TIPO === "Cantidad" && this.cupon.VALOR > this.cupon.MINIMO_COMPRA && this.cupon.MINIMO_COMPRA > 0)
            {
                Swal.fire(
                {
                    title: "Valor inválido",
                    text: `El valor del descuento no puede ser mayor al mínimo de compra de $${this.cupon.MINIMO_COMPRA}`,
                    icon: "warning"
                });
                return false;
            }
            // debe haber al menos 1 producto seleccionado si el cupón es solo para productos
            if(this.cupon.VENTAS_PRODUCTOS === 'Productos' &&(!Array.isArray(this.cupon.PRODUCTOS_SELECCIONADOS) || this.cupon.PRODUCTOS_SELECCIONADOS.length === 0)) 
            {
            // Si no hay productos seleccionados, mostrar alerta
            await Swal.fire({
                title : 'Selecciona productos',
                text  : 'Debes elegir al menos un producto antes de guardar el cupón.',
                icon  : 'warning'
            });
            return false;
            }


            //  No permitir decimales en el límite de usos
            if(this.cupon.LIMITE !== null && this.cupon.LIMITE !== '' && this.cupon.LIMITE % 1 !== 0)
            {
                Swal.fire(
                {
                    title: "Límite inválido",
                    text: "El límite de uso debe ser un número entero (sin decimales)",
                    icon: "warning"
                });
                return false;
            }
            /* ───── VALOR > MINIMO_COMPRA ───── */
            if(this.cupon.TIPO === 'Cantidad' && this.cupon.MINIMO_COMPRA > 0 && this.cupon.VALOR > this.cupon.MINIMO_COMPRA)
            {
                await Swal.fire('Revisa tus montos', 'El valor del descuento supera el mínimo de compra', 'warning');
                return false;
            }
            /* ───── MINIMO_COMPRA > MAXIMO_DESCUENTO ───── */
            if(this.cupon.TIPO === 'Cantidad' && this.cupon.MAXIMO_DESCUENTO > 0 && this.cupon.MINIMO_COMPRA > this.cupon.MAXIMO_DESCUENTO)
            {
                await Swal.fire(
                {
                    title: 'Revisa tus montos',
                    text: 'El mínimo de compra no puede ser mayor al máximo descuento',
                    icon: 'warning'
                });
                return false;
            }
            /* ───── Porcentaje === 100 % ───── */
            if(this.cupon.TIPO === 'Porcentaje' && Number(this.cupon.VALOR) === 100)
            {
                const c = await Swal.fire(
                {
                    title: 'Descuento al 100 %',
                    text: 'Esto deja la orden en $0. ¿Seguro que así lo quieres?',
                    icon: 'question',
                    showCancelButton: true
                });
                if(!c.isConfirmed) return false;
            }
            /* ───── Fecha fin ≤ hoy+2años ───── */
            if(this.cupon.VIGENCIA_FINAL)
            {
                const max = new Date();
                max.setFullYear(max.getFullYear() + 2);
                if(new Date(this.cupon.VIGENCIA_FINAL) > max)
                {
                    await Swal.fire('Vigencia muy lejana', 'La fecha de finalización no debe superar 2 años', 'warning');
                    return false;
                }
            }
            // Validación de longitud del cupón
            if(this.cupon.CUPON.trim().length < 3)
            {
                Swal.fire(
                {
                    title: "Muy corto",
                    text: "El nombre del cupón debe tener al menos 3 caracteres",
                    icon: "warning"
                });
                return false;
            }
            if(this.cupon.CUPON.trim().length > 20)
            {
                Swal.fire(
                {
                    title: "Muy largo",
                    text: "El nombre del cupón no puede tener más de 20 caracteres",
                    icon: "warning"
                });
                return false;
            }
            // Validación del valor del descuento
            if(!this.cupon.VALOR || this.cupon.VALOR <= 0)
            {
                Swal.fire(
                {
                    title: "Valor inválido",
                    text: "El valor del descuento debe ser mayor a 0",
                    icon: "warning"
                });
                return false;
            }
            // Validación específica para porcentaje
            if(this.cupon.TIPO === "Porcentaje" && this.cupon.VALOR > 100)
            {
                Swal.fire(
                {
                    title: "Porcentaje inválido",
                    text: "El porcentaje no puede ser mayor a 100%",
                    icon: "warning"
                });
                return false;
            }
            // Validación de números negativos
            if(this.cupon.VALOR < 0)
            {
                Swal.fire(
                {
                    title: "Valor negativo",
                    text: "El valor del descuento no puede ser negativo",
                    icon: "warning"
                });
                return false;
            }
            if(this.cupon.MINIMO_COMPRA < 0)
            {
                Swal.fire(
                {
                    title: "Valor negativo",
                    text: "El mínimo de compra no puede ser negativo",
                    icon: "warning"
                });
                return false;
            }
            if(this.cupon.MAXIMO_DESCUENTO < 0)
            {
                Swal.fire(
                {
                    title: "Valor negativo",
                    text: "El máximo descuento no puede ser negativo",
                    icon: "warning"
                });
                return false;
            }
            if(this.cupon.LIMITE !== null && this.cupon.LIMITE < 0)
            {
                Swal.fire(
                {
                    title: "Valor negativo",
                    text: "El límite de uso no puede ser negativo",
                    icon: "warning"
                });
                return false;
            }
            // Validación de fechas
            if(this.cupon.VIGENCIA_INICIO && this.cupon.VIGENCIA_FINAL)
            {
                const fecha_inicio = new Date(this.cupon.VIGENCIA_INICIO);
                const fecha_final = new Date(this.cupon.VIGENCIA_FINAL);
                if(fecha_final < fecha_inicio)
                {
                    Swal.fire(
                    {
                        title: "Fechas inválidas",
                        text: "La fecha de finalización debe ser posterior a la fecha de inicio",
                        icon: "warning"
                    });
                    return false;
                }
            }
            // Validación de fecha de inicio no en el pasado (solo para nuevos cupones)
            if(this.modo_modal === 'insertar' && this.cupon.VIGENCIA_INICIO)
            {
                const hoy = new Date();
                const hoy_str = hoy.getFullYear() + '-' +
                    String(hoy.getMonth() + 1).padStart(2, '0') + '-' +
                    String(hoy.getDate()).padStart(2, '0');
                const fecha_inicio_str = this.cupon.VIGENCIA_INICIO;
                if(fecha_inicio_str < hoy_str)
                {
                    Swal.fire(
                    {
                        title: "Fecha inválida",
                        text: "La fecha de inicio no puede ser anterior a hoy",
                        icon: "warning"
                    });
                    return false;
                }
            }
            // Validación lógica de máximo descuento
            if(this.cupon.TIPO === "Porcentaje" && this.cupon.MAXIMO_DESCUENTO > 0 && this.cupon.MINIMO_COMPRA > 0)
            {
                const descuento_maximo_posible = (this.cupon.MINIMO_COMPRA * this.cupon.VALOR) / 100;
                if(this.cupon.MAXIMO_DESCUENTO > descuento_maximo_posible)
                {
                    const respuesta = await Swal.fire(
                    {
                        title: "Advertencia",
                        text: `Con un ${this.cupon.VALOR}% sobre $${this.cupon.MINIMO_COMPRA}, el descuento máximo sería $${descuento_maximo_posible.toFixed(2)}. ¿Desea continuar?`,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Sí, continuar",
                        cancelButtonText: "Revisar"
                    });
                    if(!respuesta.isConfirmed)
                    {
                        return false;
                    }
                }
            }
            const limpiar = v => +Number.parseFloat(v).toFixed(2);
            // Validación de valores numéricos
            this.cupon.VALOR = limpiar(this.cupon.VALOR);
            this.cupon.MINIMO_COMPRA = limpiar(this.cupon.MINIMO_COMPRA);
            this.cupon.MAXIMO_DESCUENTO = limpiar(this.cupon.MAXIMO_DESCUENTO);
            // Antes de enviar, elimina el campo si el tipo es 'Cantidad'
            if(this.cupon.TIPO === 'Cantidad')
            {
              delete this.cupon.MAXIMO_DESCUENTO;
            }
            return true;
        },
        // Guardar cupón en BD (POST si es nuevo, PUT si es edición)
        guardar_cupon: async function()
        {
            // Ejecutar validaciones
            const es_valido = await this.validar_formulario();
            if(!es_valido) return;
            // Confirmación antes de guardar
            const confirmar = await Swal.fire(
            {
                title: this.modo_modal === 'insertar' ? '¿Crear nuevo cupón?' : '¿Actualizar cupón?',
                text: this.modo_modal === 'insertar' ?
                    `Se creará el cupón "${this.cupon.CUPON}"` : `Se actualizará el cupón "${this.cupon.CUPON}"`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: this.modo_modal === 'insertar' ? "Sí, crear cupón" : "Sí, actualizar",
                cancelButtonText: "Cancelar"
            });
            if(!confirmar.isConfirmed) return;
            bloquear_elemento('body', '#000000', 0.2, null, "Guardando cupón…");
            // Preparar payload con validaciones adicionales
            const payload = {
                CUPON: this.cupon.CUPON.trim().toUpperCase(), // Convertir a mayúsculas
                DESCRIPCION: this.cupon.DESCRIPCION.trim(),
                TIPO: this.cupon.TIPO, // Mantener la consistencia
                VALOR: Math.abs(Number(this.cupon.VALOR)), // Asegurar que sea positivo
                MINIMO_COMPRA: Math.abs(Number(this.cupon.MINIMO_COMPRA)),
                MAXIMO_DESCUENTO: this.cupon.TIPO === 'Porcentaje' ? Math.abs(Number(this.cupon.MAXIMO_DESCUENTO)) || 0 : 0,
                LIMITE: this.cupon.LIMITE === null || this.cupon.LIMITE === 0 ? null : Math.abs(Number(this.cupon.LIMITE)),
                VIGENCIA_INICIO: this.cupon.VIGENCIA_INICIO || null,
                VIGENCIA_FINAL: this.cupon.VIGENCIA_FINAL || null,
                VENTAS_PRODUCTOS: this.cupon.VENTAS_PRODUCTOS,
                ACTIVO: this.cupon.ACTIVO ? 1 : 0,
            };
            
            // Si estamos editando, agregar el ID
            if(this.modo_modal === 'editar')
            {
                payload.ID = this.cupon.ID;
            }
            try
            {
                let resp;
                let id_cupon_a_usar; // Variable para almacenar el ID del cupón a usar en la vinculación de productos
                if(this.modo_modal === 'insertar')
                {
                    resp = await axios.post(`${GLOBAL_APISERVER}/private/nodum/ventas/insert_cupon/`, payload);
                    id_cupon_a_usar = resp.data.inserted ? resp.data.inserted.ID : null;
                }
                else
                { // modo_modal === 'editar'
                    resp = await axios.put(`${GLOBAL_APISERVER}/private/nodum/ventas/update_cupon/`, payload);
                    id_cupon_a_usar = this.cupon.ID; // En edición, el ID ya existe en this.cupon.ID
                }
                // Guardar productos si corresponde. Esta llamada ahora es única y se hace después de obtener el ID del cupón.
                if(this.cupon.VENTAS_PRODUCTOS === 'Productos' && id_cupon_a_usar) 
                {

                await axios.post(`${GLOBAL_APISERVER}/private/nodum/ventas/insert_productos_cupon/`,
                {
                    ID_CUPON : id_cupon_a_usar,
                    PRODUCTOS: this.cupon.PRODUCTOS_SELECCIONADOS.map(Number)
                });

                } else
                {
                    // Mandamos lista vacía: el endpoint archiva los vínculos que no recibe
                    await axios.post(`${GLOBAL_APISERVER}/private/nodum/ventas/insert_productos_cupon/`, {
                        ID_CUPON : id_cupon_a_usar,
                        PRODUCTOS: []
                    });
                }
                // Manejo de la respuesta y errores (resto de tu código)
                if(resp.data.response === "success")
                {
                    Swal.fire(
                    {
                        title: "¡Éxito!",
                        text: resp.data.message ||
                            (this.modo_modal === 'insertar' ?
                                "Cupón creado correctamente" :
                                "Cupón actualizado correctamente"),
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false
                    });
                    $('#modal-cupon').modal('hide');
                    await this.filtrar_cupones();
                    window.location.reload();
                }
                else
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: resp.data.message || "Hubo un problema al guardar el cupón",
                        icon: "error"
                    });
                }
            }
            catch (err)
            {
                console.error(err);
                const msg = err.response?.data?.message || 'No se pudo conectar';
                Swal.fire('Error', msg, 'error');
            }
            desbloquear_elemento('body');
        },
        // Función para cambiar estado de cupón (activar/desactivar)
        cambiar_estado_cupon: function(cupon)
        {
            const nuevo_estado = cupon.ACTIVO == 1 ? 'desactivar' : 'activar';
            const estado_texto = cupon.ACTIVO == 1 ? 'desactivado' : 'activado';
            Swal.fire(
            {
                title: `¿Deseas ${nuevo_estado} este cupón?`,
                text: `El cupón "${cupon.CUPON}" será ${estado_texto}`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: `Sí, ${nuevo_estado}`,
                cancelButtonText: "Cancelar"
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.actualizar_estado_cupon(cupon.ID, cupon.ACTIVO == 1 ? 0 : 1);
                }
            });
        },
        // Función para actualizar estado
        actualizar_estado_cupon: async function(id, nuevo_estado)
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Actualizando estado…");
            try
            {
                const resp = await axios.put(`${GLOBAL_APISERVER}/private/nodum/ventas/cambiar_estado_cupon/`, { ID: id, ACTIVO: nuevo_estado });
                if(resp.data.response === "success")
                {
                    Swal.fire(
                    {
                        title: "¡Estado actualizado!",
                        text: "El estado del cupón ha sido cambiado",
                        icon: "success",
                        timer: 1500,
                        showConfirmButton: false
                    });
                    await this.filtrar_cupones();
                    window.location.reload();
                }
                else
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: resp.data.message || "No se pudo cambiar el estado",
                        icon: "error"
                    });
                }
            }
            catch (err)
            {
                console.error(err);
                Swal.fire(
                {
                    title: "Error",
                    text: "Error al conectar con el servidor",
                    icon: "error"
                });
            }
            desbloquear_elemento('body');
        },
        // Función para confirmar eliminación de cupón
        confirmar_eliminacion: function(cupon)
        {
            Swal.fire(
            {
                title: "¿Estás seguro que deseas eliminar este cupón?",
                text: `El cupón "${cupon.CUPON}" será eliminado permanentemente`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Sí, deseo eliminarlo",
                cancelButtonText: "Cancelar"
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.eliminar_cupon(cupon.ID);
                }
            });
        },
        // Función para eliminar cupón
        eliminar_cupon: async function(id)
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Eliminando cupón…");
            try
            {
                const resp = await axios.delete(`${GLOBAL_APISERVER}/private/nodum/ventas/delete_cupon/?id=${id}`,);
                if(resp.data.response === "success")
                {
                    Swal.fire(
                    {
                        title: "¡Eliminado!",
                        text: "El cupón ha sido eliminado correctamente",
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false
                    });
                    await this.filtrar_cupones();
                    window.location.reload();
                }
                else
                {
                    Swal.fire(
                    {
                        title: "Error",
                        text: resp.data.message || "No se pudo eliminar el cupón",
                        icon: "error"
                    });
                }
            }
            catch (err)
            {
                console.error(err);
                Swal.fire(
                {
                    title: "Error",
                    text: "Error al conectar con el servidor",
                    icon: "error"
                });
            }
            desbloquear_elemento('body');
        },

        formatear_fecha: function(fecha)
        {
            if(!fecha) return 'No especificada';
            return new Date(fecha).toLocaleDateString('es-ES');
        },

        cambiar_aplicacion() {
            if (this.cupon.VENTAS_PRODUCTOS === 'Productos') 
            {
                this.busquedaProductos = '';
                this.productosFiltrados = [...this.productos];
                this.cupon.PRODUCTOS_SELECCIONADOS = [];
            }
            else 
            {
                this.busquedaProductos = '';
                this.productosFiltrados = [];
                this.cupon.PRODUCTOS_SELECCIONADOS = [];
            }
        },
        sin_acentos(str = '')
        {
            return str.normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        }
        
    }
});
