axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var appSubheader = new Vue({
    el: '#vue-app-subheader',
    data: {
        busqueda: '',
        filtro_estado: '',
        filtro_proveedor: '',
        fecha_desde: '',
        fecha_hasta: '',
        total_de_resultados: 0,
        proveedores: []
    },
    mounted: async function() {
        await this.obtener_proveedores();
    },
    methods: {
        async obtener_proveedores() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/proveedores/obtener_proveedores/');
            this.proveedores = response.data.data || [];
        },
        buscar: function() {
            appTabla.pagina_actual = 1;
            appTabla.obtener_requisiciones_backend();
        },
        limpiar_filtros: function() {
            this.busqueda = '';
            this.filtro_estado = '';
            this.fecha_desde = '';
            this.fecha_hasta = '';
            this.total_de_resultados = 0;
            appTabla.pagina_actual = 1;
            appTabla.obtener_requisiciones_backend();
        }
    }
});
//segunda parte de los cambios
var appTabla = new Vue({
    el: '#vue-app',
    data: {
        requisiciones: [],
        pagina_actual: 1,
        total_de_paginas: 1,
        cantidad_registros_elegida: 25,
        cantidades_registros: [10, 25, 50, 100],
        requisiciones_filtradas: [],
        detalle_seleccionado: {},
        filtro_proveedor: '',
        requisicion: {}
    },

    mounted: function() {
        this.obtener_requisiciones_backend();
        this.initialize_tooltips();
    },

    methods: {

        obtener_requisiciones_backend: async function(extra_filters) {
            let params = {
                busqueda: appSubheader.busqueda,
                estado: "aprobada,entrega_parcial",
                proveedor: (extra_filters && extra_filters.proveedor) ? extra_filters.proveedor : appSubheader.filtro_proveedor,
                fecha_desde: appSubheader.fecha_desde,
                fecha_hasta: appSubheader.fecha_hasta,
                pagina: this.pagina_actual,
                registros_pagina: this.cantidad_registros_elegida
            };

            try {
                let response = await axios.get(
                    GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_requisiciones/',
                    { params }
                );

                if (response.data.response == "success") {
                    this.requisiciones = response.data.data;
                    this.total_de_paginas = response.data.total_de_paginas || 1;
                    appSubheader.total_de_resultados = response.data.total_de_resultados || this.requisiciones.length;

                    for (let r of this.requisiciones) {
                        if (r.ESTADO === "entrega_parcial") {
                            r.RONDA_ACTIVA = await this.obtener_ronda_parcial(r.ID_REQUISICION);
                        }
                    }

                } else {
                    toastr.error('No se pudieron obtener las requisiciones');
                }

            } catch (error) {
                toastr.error('Error al obtener las requisiciones');
            }
        },

        obtener_ronda_parcial: async function(id_requisicion) {
            try {
                const { data } = await axios.get(
                    GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_ronda_parcial_activa/',
                    { params: { id_requisicion } }
                );
                if (data.response === "success") {
                    return data.data;
                }
                return null;

            } catch (error) {
                return null;
            }
        },

        abrir_modal_ver_requisicion: function (requisicion) {
            if (window.appVerRequisicion) {
                appVerRequisicion.abrir_modal(JSON.parse(JSON.stringify(requisicion)));
            } else {
                toastr.error("No se pudo abrir el modal de requisición");
            }
        },

        abrir_modal_requisicion_parcial: function (requisicion) {
            if (!requisicion.RONDA_ACTIVA) {
                toastr.error("No se encontró una ronda parcial activa");
                return;
            }

            if (window.appVerRequisicionParcial) {
                appVerRequisicionParcial.abrir_modal_parcial(
                    JSON.parse(JSON.stringify(requisicion)),
                    requisicion.RONDA_ACTIVA
                );
            } else {
                toastr.error("No se pudo abrir el modal de parcialidad");
            }
        },

        filtrar: function(limpiar) {
            let lista = this.requisiciones.slice();

            if (!limpiar) {
                let busqueda = appSubheader.busqueda ? appSubheader.busqueda.toLowerCase() : '';

                if (busqueda) {
                    lista = lista.filter(r =>
                        (r.DEPARTAMENTO || '').toLowerCase().includes(busqueda) ||
                        (r.PRIORIDAD || '').toLowerCase().includes(busqueda) ||
                        (r.JUSTIFICACION || '').toLowerCase().includes(busqueda)
                    );
                }

                if (appSubheader.filtro_estado) {
                    lista = lista.filter(r => r.ESTADO === appSubheader.filtro_estado);
                }

                if (appSubheader.fecha_desde) {
                    lista = lista.filter(r => r.FECHA_REQUERIDA >= appSubheader.fecha_desde);
                }

                if (appSubheader.fecha_hasta) {
                    lista = lista.filter(r => r.FECHA_REQUERIDA <= appSubheader.fecha_hasta);
                }
            }

            this.requisiciones_filtradas = lista;
            appSubheader.total_de_resultados = lista.length;
        },

        cambiar_cantidad_registros: function() {
            this.pagina_actual = 1;
            this.obtener_requisiciones_backend();
        },

        mover_pagina: function(pagina) {
            if (pagina < 1 || pagina > this.total_de_paginas) return;
            this.pagina_actual = pagina;
            this.obtener_requisiciones_backend();
        },

        cambiar_estado_revisada: async function(requisicion) {
            if (!requisicion || !requisicion.ID_REQUISICION) return;

            const confirmar = confirm(`¿Deseas marcar la requisición ${requisicion.FOLIO} como revisada?`);
            if (!confirmar) return;

            try {
                document.getElementById("overlay-cargando")?.style?.setProperty("display", "flex");

                const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/revision_entrada/';
                const payload = {
                    ID_REQUISICION: requisicion.ID_REQUISICION,
                    items: []
                };

                const { data } = await axios.post(url, payload);

                if (data?.response === "success") {
                    toastr.success(`La requisición ${requisicion.FOLIO} fue marcada como revisada.`);
                    requisicion.ESTADO = "revisada";
                    await this.obtener_requisiciones_backend();
                } else {
                    toastr.warning(data?.message || "No se pudo actualizar el estado.");
                }

            } catch (error) {
                toastr.error("Error de conexión al actualizar el estado.");
            } finally {
                document.getElementById("overlay-cargando")?.style?.setProperty("display", "none");
            }
        },

        initialize_tooltips: function() {
            $('[data-toggle="tooltip"]').tooltip();
        }
    }
});


//cambio a switches 
var appVerRequisicion = new Vue({
  el: '#appVerRequisicion',
  data: {
    requisicion: {},
    items: [],
    items_filtrados: [],
    cargando: false,
    pagina_actual: 1,
    registros_pagina: 10,
    busqueda: "",
    debounceTimer: null,
    temperatura_llegada: null,
    observaciones_generales: "",
    observaciones_generales_seguimiento: "",
    modo_debug: true,
    modoEdicion: false,
    lista_verificacion: [
      { 
        texto: "¿Los Reactivos y consumibles son los solicitados?", 
        valor: "", 
        descripcion: "Verifica que los productos recibidos coincidan con los especificados en la requisición, incluyendo marca, lote y presentación."
      },
      { 
        texto: "Cantidad solicitada correcta", 
        valor: "", 
        descripcion: "Confirma que la cantidad entregada sea igual a la cantidad solicitada."
      },
      { 
        texto: "¿Las presentaciones solicitadas son las correctas?", 
        valor: "", 
        descripcion: "Asegura que los productos correspondan al volumen o peso indicado."
      },
      { 
        texto: "Transporte en condiciones de temperatura adecuada (ambiente, refrigerada o congelada)", 
        valor: "", 
        descripcion: "Comprueba que el envío haya sido realizado bajo las condiciones térmicas requeridas."
      },
      { 
        texto: "Condiciones físicas en que se entrega el Reactivo y consumible son correctas", 
        valor: "", 
        descripcion: "Evalúa el estado físico del producto."
      },
      { 
        texto: "Pedido completo", 
        valor: "", 
        descripcion: "Determina si todos los productos del pedido fueron entregados."
      }
    ],
    mostrarGuia: false,
    pasoGuia: 0,
    pasosGuia: [
      {
          titulo: "1. Revisar información general",
          texto: "En esta sección encontrarás los datos principales de la requisición: folio, proveedor, solicitante, departamento, prioridad y fechas relevantes. Ejemplo: si el proveedor es 'MedLab' y la prioridad es 'Alta', sabrás que debes revisarla cuanto antes."
      },
      {
      titulo: "2. Registrar revision de productos",
      texto: "Aquí debes indicar cuántas unidades (U) llegaron físicamente. Ejemplo: si se solicitaron 10 U y llegaron 10 U, el producto se marcará como completo. Si se solicitaron 10 U y solo llegaron 5 U, el sistema lo marcará como incompleto y detectará automáticamente que debe pasar a una revisión parcial."
      },

      {
          titulo: "3. Agregar observaciones por producto",
          texto: "Si un artículo llegó dañado, golpeado, vencido o con empaques defectuosos, puedes escribir una nota específica en su propio recuadro. Ejemplo: 'El frasco llegó con tapa rota' o 'La caja venía mojada'."
      },
      {
          titulo: "4. Escribir observaciones generales",
          texto: "Aquí puedes registrar comentarios que aplican a toda la requisición. Ejemplo: 'La entrega llegó tarde' o 'El proveedor no incluyó factura'. Esto queda guardado como referencia en auditorías o seguimientos."
      },
      {
          titulo: "5. Manejo de productos incompletos",
          texto: "Si alguno de los productos no llegó completo, el sistema generará automáticamente una nueva revisión para esos productos faltantes. Ejemplo: si 2 de 10 productos llegaron incompletos, la siguiente revisión solo mostrará esos 2."
      },
      {
          titulo: "6. Control global de revisión (interruptor general)",
          texto: "Este botón sirve para marcar toda la requisición como revisada, incluso si varios productos están incompletos. Ejemplo: si decides aceptar una entrega parcial como válida sin generar más rondas, activa este botón y todo se cerrará en un solo paso."
      },
      {
          titulo: "7. Control individual de productos",
          texto: "Cada producto tiene su propio interruptor para decidir si pasará a entregas parciales. Ejemplo: si un artículo llegó incompleto pero tú decides no revisarlo después, lo puedes marcar manualmente para que ya no aparezca en próximas rondas."
      },
      {
          titulo: "8. Tienes control total de la revisión",
          texto: "Antes de guardar, puedes revisar todo, corregir cantidades, editar observaciones, ajustar indicadores o modificar la revisión global. Ejemplo: si detectas que digitaste mal un número, puedes corregirlo sin problema antes de finalizar."
      }
    ]


  },

  computed: {
    items_paginados() {
      const start = (this.pagina_actual - 1) * this.registros_pagina;
      const end = start + this.registros_pagina;
      return this.items_filtrados.slice(start, end);
    },
    total_paginas() {
      return Math.ceil(this.items_filtrados.length / this.registros_pagina) || 1;
    },
    mostrarSwitchGlobal() {
      return this.items.some(it => it.PEDIDO_COMPLETO === "N");
    }
  },

  methods: {

    async abrir_modal(r) {
      this.requisicion = JSON.parse(JSON.stringify(r));

      if (this.requisicion.FORZAR_CIERRE_SIN_PARCIALIDAD === undefined || this.requisicion.FORZAR_CIERRE_SIN_PARCIALIDAD === null) {
        this.requisicion.FORZAR_CIERRE_SIN_PARCIALIDAD = 0;
      } else {
        this.requisicion.FORZAR_CIERRE_SIN_PARCIALIDAD = parseInt(this.requisicion.FORZAR_CIERRE_SIN_PARCIALIDAD) || 0;
      }

      this.items = [];
      this.items_filtrados = [];
      this.busqueda = "";
      this.pagina_actual = 1;
      this.temperatura_llegada = null;
      this.observaciones_generales = "";
      this.observaciones_generales_seguimiento = "";

      if (this.modo_debug) {
        console.group("DEBUG abrir_modal");
        console.log("ID_REQUISICION:", this.requisicion.ID_REQUISICION);
        console.log("FORZAR_CIERRE_SIN_PARCIALIDAD:", this.requisicion.FORZAR_CIERRE_SIN_PARCIALIDAD);
        console.groupEnd();
      }

      await this.cargar_items(this.requisicion.ID_REQUISICION);
      await this.cargar_revision_entrada(this.requisicion.ID_REQUISICION);

      $('#abrir_modal_ver_requisicion').modal('show');
    },

    async cargar_items(id_requisicion) {
      this.cargando = true;
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_items/';
        const { data } = await axios.get(url, { params: { id_requisicion } });

        if (data && data.response === 'success') {
          this.items = data.data.map(it => ({
            ...it,
            CANTIDAD_RECIBIDA: it.CANTIDAD_SOLICITADA,
            PEDIDO_COMPLETO: it.PEDIDO_COMPLETO || "",
            EMPAQUE_ESTADO: it.EMPAQUE_ESTADO || "",
            FECHA_ADECUADA: it.FECHA_ADECUADA || "",
            TEMPERATURA_ADECUADA: it.TEMPERATURA_ADECUADA || "",
            PRECIO_PACTADO: it.PRECIO_PACTADO || "",
            OBSERVACIONES_EMPAQUE: it.OBSERVACIONES_EMPAQUE || "",
            ENTREGA_PARCIAL: 0,
            usuario_editado: false
          }));

          this.items.forEach(it => {
            this.$watch(
              () => it.ENTREGA_PARCIAL,
              () => { it.usuario_editado = true; }
            );
          });

          this.items_filtrados = [...this.items];

          if (this.modo_debug) {
            console.group("DEBUG cargar_items");
            console.log("Total items:", this.items.length);
            console.table(this.items.map(x => ({
              ID_PRODUCTO: x.ID_PRODUCTO,
              SKU: x.SKU,
              NOMBRE: x.NOMBRE,
              CANTIDAD_SOLICITADA: x.CANTIDAD_SOLICITADA,
              CANTIDAD_RECIBIDA: x.CANTIDAD_RECIBIDA,
              PEDIDO_COMPLETO: x.PEDIDO_COMPLETO,
              ENTREGA_PARCIAL: x.ENTREGA_PARCIAL
            })));
            console.groupEnd();
          }

        } else {
          toastr.error((data && data.message) || 'No se pudieron obtener los productos.');
        }
      } catch (e) {
        toastr.error('Error de conexión al obtener productos.');
      } finally {
        this.cargando = false;
      }
    },

    async cargar_revision_entrada(id_requisicion) {
      try {
        const url = GLOBAL_APISERVER + '/private/labsin/requisiciones/obtener_revision_entrada/';
        const { data } = await axios.get(url, { params: { id_requisicion } });

        if (data && data.response === 'success' && data.data) {
          const entradas = data.data;

          if (entradas.length > 0) {
            const ref = entradas[0];

            const valores = [
              ref.INSUMO_CORRECTO,
              ref.CANTIDAD_CORRECTA,
              ref.PRESENTACION_ADECUADA,
              ref.TRANSPORTE_TEMPERATURA,
              ref.CONDICIONES_FISICAS,
              ref.PEDIDO_COMPLETO
            ];

            this.lista_verificacion.forEach((item, i) => {
              item.valor = valores[i] || "";
            });

            if (ref.TEMPERATURA) {
              this.temperatura_llegada = parseFloat(ref.TEMPERATURA);
            }

            this.observaciones_generales_seguimiento = ref.OBSERVACIONES_GENERALES_SEGUIMIENTO || "";
          }

          entradas.forEach(det => {
            const producto = this.items.find(it => it.ID_PRODUCTO == det.ID_PRODUCTO);
            if (producto) {
              producto.OBSERVACIONES_EMPAQUE = det.OBSERVACIONES || "";
            }
          });

          if (this.modo_debug) {
            console.group("DEBUG cargar_revision_entrada");
            console.log("Entradas encontradas:", entradas.length);
            console.groupEnd();
          }
        }
      } catch (error) {
        console.error("Error al cargar revisión de entrada:", error);
      }
    },

    async guardar_todo() {
      try {
        const incompletos = this.lista_verificacion.filter(v => v.valor === "");
        if (incompletos.length > 0) {
          toastr.warning("Completa todos los campos antes de guardar.");
          return;
        }

        document.getElementById("overlay-cargando").style.display = "flex";

        const payloadRevision = {
          ID_REQUISICION: this.requisicion.ID_REQUISICION,
          TEMPERATURA_LLEGADA: this.temperatura_llegada,
          items: this.items.map(it => ({
            ID_PRODUCTO: it.ID_PRODUCTO,
            CANTIDAD_SOLICITADA: it.CANTIDAD_SOLICITADA,
            CANTIDAD_RECIBIDA: it.CANTIDAD_RECIBIDA,
            ENTREGA_PARCIAL: it.ENTREGA_PARCIAL ? 1 : 0,
            PEDIDO_COMPLETO: it.PEDIDO_COMPLETO || "",
            EMPAQUE_ESTADO: it.EMPAQUE_ESTADO || "",
            FECHA_ADECUADA: it.FECHA_ADECUADA || "",
            TEMPERATURA_ADECUADA: it.TEMPERATURA_ADECUADA || "",
            OBSERVACIONES_EMPAQUE: it.OBSERVACIONES_EMPAQUE || ""
          })),
          INSUMO_CORRECTO: this.lista_verificacion[0].valor,
          CANTIDAD_CORRECTA: this.lista_verificacion[1].valor,
          PRESENTACION_ADECUADA: this.lista_verificacion[2].valor,
          TRANSPORTE_TEMPERATURA: this.lista_verificacion[3].valor,
          CONDICIONES_FISICAS: this.lista_verificacion[4].valor,
          PEDIDO_COMPLETO: this.lista_verificacion[5].valor,
          OBSERVACIONES_GENERALES_SEGUIMIENTO: this.observaciones_generales_seguimiento || ""
        };

        const urlRevision = GLOBAL_APISERVER + '/private/labsin/requisiciones/revision_entrada/';
        await axios.post(urlRevision, payloadRevision);

        let itemsParciales = this.items.map(it => ({
          ID_PRODUCTO: it.ID_PRODUCTO,
          CANTIDAD_SOLICITADA: it.CANTIDAD_SOLICITADA,
          CANTIDAD_RECIBIDA: it.CANTIDAD_RECIBIDA,
          ENTREGA_PARCIAL: it.ENTREGA_PARCIAL
        }));

        if (this.requisicion.FORZAR_CIERRE_SIN_PARCIALIDAD == 1) {
          itemsParciales = itemsParciales.map(it => ({
            ...it,
            ENTREGA_PARCIAL: 0
          }));
        }

        const payloadParciales = {
          ID_REQUISICION: this.requisicion.ID_REQUISICION,
          FORZAR_CIERRE_SIN_PARCIALIDAD: this.requisicion.FORZAR_CIERRE_SIN_PARCIALIDAD,
          items: itemsParciales
        };

        if (this.modo_debug) {
          console.group("DEBUG guardar_todo");
          console.log("FORZAR_CIERRE_SIN_PARCIALIDAD:", this.requisicion.FORZAR_CIERRE_SIN_PARCIALIDAD);
          console.log("Payload revisión:", payloadRevision);
          console.log("Items para parciales (antes de enviar):");
          console.table(payloadParciales.items.map(x => ({
            ID_PRODUCTO: x.ID_PRODUCTO,
            CANTIDAD_SOLICITADA: x.CANTIDAD_SOLICITADA,
            CANTIDAD_RECIBIDA: x.CANTIDAD_RECIBIDA,
            ENTREGA_PARCIAL: x.ENTREGA_PARCIAL
          })));
          console.groupEnd();
        }

        const urlParciales = GLOBAL_APISERVER + '/private/labsin/requisiciones/registrar_parciales/';
        const respParcial = await axios.post(urlParciales, payloadParciales);

        if (respParcial.data && respParcial.data.response === 'error') {
          toastr.error(respParcial.data.message);
          return;
        }

        if (respParcial.data && respParcial.data.response === 'success') {
          toastr.success("Parciales registrados correctamente.");
        }

        $('#abrir_modal_ver_requisicion').modal('hide');
        await appTabla.obtener_requisiciones_backend();

      } catch (error) {
        console.error(error);
        toastr.error('Error de conexión al guardar.');
      } finally {
        document.getElementById("overlay-cargando").style.display = "none";
      }
    },

    cambiar_pagina(p) {
      this.pagina_actual = Math.max(1, Math.min(p, this.total_paginas));
    },

    step_por_unidad(unidad) {
      unidad = (unidad || "").toLowerCase();
      const decimales = ["ml", "g", "gr", "kg", "l"];
      return decimales.includes(unidad) ? "0.01" : "1";
    },

    resetear_busqueda() {
      this.busqueda = "";
      this.items_filtrados = [...this.items];
      this.pagina_actual = 1;
    },

    filtrar_items_interno(valor) {
      if (!valor || valor.trim() === "") {
        this.items_filtrados = [...this.items];
      } else {
        const term = valor.toLowerCase();
        this.items_filtrados = this.items.filter(it =>
          (it.NOMBRE || "").toLowerCase().includes(term) ||
          (it.SKU || "").toLowerCase().includes(term)
        );
      }
      this.pagina_actual = 1;
    },

    marcar_todo(valor) {
      this.lista_verificacion.forEach(campo => {
        campo.valor = valor;
      });
      toastr.info('Se marcaron todos los campos como "' + (valor === 'S' ? 'SÍ' : 'NO') + '"');
    },

    actualizar_lista_verificacion_global() {
      if (!this.items.length) return;

      const todosPedidoCompleto = this.items.every(it => it.PEDIDO_COMPLETO === "S");
      const todosEmpaqueCorrecto = this.items.every(it => it.EMPAQUE_ESTADO === "S");
      const todosTemperaturaCorrecta = this.items.every(it => it.TEMPERATURA_ADECUADA === "S");

      const campoCantidad = this.lista_verificacion.find(c => c.texto.includes("Cantidad solicitada correcta"));
      const campoPedidoCompleto = this.lista_verificacion.find(c => c.texto.includes("Pedido completo"));
      const campoEmpaque = this.lista_verificacion.find(c => c.texto.includes("Condiciones físicas"));
      const campoTemperatura = this.lista_verificacion.find(c => c.texto.includes("Transporte"));

      if (campoCantidad) campoCantidad.valor = todosPedidoCompleto ? "S" : "N";
      if (campoPedidoCompleto) campoPedidoCompleto.valor = todosPedidoCompleto ? "S" : "N";
      if (campoEmpaque) campoEmpaque.valor = todosEmpaqueCorrecto ? "S" : "N";
      if (campoTemperatura) campoTemperatura.valor = todosTemperaturaCorrecta ? "S" : "N";
    }

  },

  watch: {
    busqueda(newVal) {
      clearTimeout(this.debounceTimer);
      this.debounceTimer = setTimeout(() => {
        this.filtrar_items_interno(newVal);
      }, 400);
    },

    items: {
      handler(newItems) {
        newItems.forEach(it => {
          const solicitada = parseFloat(it.CANTIDAD_SOLICITADA) || 0;
          const recibida = parseFloat(it.CANTIDAD_RECIBIDA) || 0;

          it.PEDIDO_COMPLETO = recibida === solicitada && solicitada > 0 ? "S" : "N";

          if (this.requisicion.FORZAR_CIERRE_SIN_PARCIALIDAD == 1) {
            it.ENTREGA_PARCIAL = 0;
          } else if (!it.usuario_editado) {
            if (it.PEDIDO_COMPLETO === "N") {
              it.ENTREGA_PARCIAL = 1;
            } else {
              it.ENTREGA_PARCIAL = 0;
            }
          }
        });

        this.actualizar_lista_verificacion_global();

        if (this.modo_debug) {
          console.group("DEBUG watch items");
          console.table(newItems.map(x => ({
            ID_PRODUCTO: x.ID_PRODUCTO,
            CANTIDAD_SOLICITADA: x.CANTIDAD_SOLICITADA,
            CANTIDAD_RECIBIDA: x.CANTIDAD_RECIBIDA,
            PEDIDO_COMPLETO: x.PEDIDO_COMPLETO,
            ENTREGA_PARCIAL: x.ENTREGA_PARCIAL
          })));
          console.groupEnd();
        }
      },
      deep: true
    },

    'requisicion.FORZAR_CIERRE_SIN_PARCIALIDAD': function(val) {
      if (this.modo_debug) {
        console.group("DEBUG switch global");
        console.log("Nuevo valor FORZAR_CIERRE_SIN_PARCIALIDAD:", val);
        console.groupEnd();
      }

      if (val == 1) {
        this.items.forEach(it => {
          it.ENTREGA_PARCIAL = 0;
          it.usuario_editado = false;
        });
      }
    }
  }

});

//cambio 1
var appVerRequisicionParcial = new Vue({
    el: "#appVerRequisicionParcial",
    data: {
        requisicion: {},
        ronda_activa: null,
        items: [],
        lista_verificacion: [
            { 
                texto: "¿Los Reactivos y consumibles son los solicitados?",
                campo: "INSUMO_CORRECTO",
                valor: "",
                descripcion: "Verifica que los productos recibidos coincidan con los especificados en la requisición, incluyendo marca, lote y presentación."
            },
            { 
                texto: "Cantidad solicitada correcta",
                campo: "CANTIDAD_CORRECTA",
                valor: "",
                descripcion: "Confirma que la cantidad entregada sea igual a la cantidad solicitada."
            },
            { 
                texto: "¿Las presentaciones solicitadas son las correctas?",
                campo: "PRESENTACION_ADECUADA",
                valor: "",
                descripcion: "Asegura que los productos correspondan al volumen o peso indicado."
            },
            { 
                texto: "Transporte en condiciones de temperatura adecuada (ambiente, refrigerada o congelada)",
                campo: "TRANSPORTE_TEMPERATURA",
                valor: "",
                descripcion: "Comprueba que el envío haya sido realizado bajo las condiciones térmicas requeridas."
            },
            { 
                texto: "Condiciones físicas en que se entrega el Reactivo y consumible son correctas",
                campo: "CONDICIONES_FISICAS",
                valor: "",
                descripcion: "Evalúa el estado físico del producto."
            },
            { 
                texto: "Pedido completo",
                campo: "PEDIDO_COMPLETO",
                valor: "",
                descripcion: "Determina si todos los productos del pedido fueron entregados."
            }
        ],
        observaciones_generales_seguimiento: "",
        temperatura_llegada: null,
        cargando: false,
        busqueda: "",
        mostrarGuia: false,
    pasoGuia: 0,
    pasosGuia: [
      {
          titulo: "1. Productos que llegaron incompletos",
          texto: "Aquí solo verás los productos que no llegaron completos en la revisión anterior. Ejemplo: si un producto solicitó 10 U y solo llegaron 5 U, ese producto aparecerá aquí con un faltante de 5 U."
      },
      {
          titulo: "2. Cantidad faltante arrastrada",
          texto: "La cantidad faltante siempre se conserva desde la primera revisión. Ejemplo: si en la primera revisión un producto quedó con faltante de 10 U, todas las rondas siguientes mostrarán ese faltante como referencia para saber cuánto falta aún por recibir."
      },
      {
          titulo: "3. Registrar lo recibido en esta ronda",
          texto: "Escribe cuántas unidades (U) llegaron ahora en esta ronda. Ejemplo: si un producto tenía un faltante de 10 U y hoy recibes 5 U, coloca 5. El sistema sumará lo recibido en rondas anteriores para determinar si ya se completó."
      },
      {
          titulo: "4. Detección automática de productos completos",
          texto: "El sistema detecta cuando la suma de todas las rondas llega a la cantidad solicitada. Ejemplo: si un producto solicitó 10 U y ya acumulaste 10 U entre varias rondas, ese producto se marcará como completo y ya no aparecerá en rondas futuras."
      },
      {
          titulo: "5. Productos que siguen incompletos",
          texto: "Si después de esta ronda un producto aún no llega completo, se enviará automáticamente a una nueva ronda. Ejemplo: solicitaste 10 U, en ronda 1 llegaron 0 U, en ronda 2 llegaron 5 U; todavía faltan 5 U, así que pasará a la ronda siguiente."
      },
      {
          titulo: "6. Un producto desaparece cuando ya está completo",
          texto: "Cuando un producto alcanza la cantidad solicitada total, dejará de aparecer en las siguientes rondas. Ejemplo: si tenía faltante 5 U y hoy llegan las 5 U completas, se completa y desaparece."
      },
      {
          titulo: "7. Revisión por rondas",
          texto: "Cada revisión es una ronda. Una requisición puede tener varias rondas dependiendo de cuántos productos sigan incompletos. El sistema hace esto automáticamente sin que tengas que preocuparte por cálculos o sumas."
      },
      {
          titulo: "8. Control total de la revisión",
          texto: "Antes de guardar, puedes revisar las cantidades, corregir valores o ajustar observaciones. Asegúrate de que la información esté correcta para mantener un buen seguimiento del faltante."
      }
    ]

    },

   computed: {
    ronda_label() {
        if (!this.ronda_activa) return "—";
        // toma el número de "entrega_parcial-1", "entrega_parcial_2", etc.
        let num = this.ronda_activa.match(/\d+/);
        return num ? `Revisión parcial ${num[0]}` : this.ronda_activa;
    },

    items_filtrados() {
        if (!this.busqueda.trim()) return this.items;
        let b = this.busqueda.trim().toLowerCase();
        return this.items.filter(it =>
            (it.SKU || "").toLowerCase().includes(b) ||
            (it.NOMBRE || "").toLowerCase().includes(b)
        );
    }
},

    methods: {

        abrir_modal_parcial(requisicion, ronda_activa) {
            this.requisicion = JSON.parse(JSON.stringify(requisicion));
            this.ronda_activa = ronda_activa;
            this.items = [];
            this.temperatura_llegada = null;
            this.busqueda = "";
            this.observaciones_generales_seguimiento = "";
            this.lista_verificacion.forEach(c => c.valor = "");
            this.cargar_items_parciales();
            $("#abrir_modal_ver_requisicion_parcial").modal("show");
        },

        async cargar_items_parciales() {
            this.cargando = true;
            try {
                const { data } = await axios.get(
                    GLOBAL_APISERVER + "/private/labsin/requisiciones/obtener_items_parciales/",
                    {
                        params: {
                            id_requisicion: this.requisicion.ID_REQUISICION,
                            ronda: this.ronda_activa
                        }
                    }
                );

                if (data.response === "success") {
                    this.items = data.data.map(it => ({
                        ...it,
                        CANTIDAD_FALTANTE: parseFloat(it.CANTIDAD_FALTANTE) || 0,
                        CANTIDAD_RECIBIDA: parseFloat(it.CANTIDAD_FALTANTE) || 0,
                        PEDIDO_COMPLETO: it.PEDIDO_COMPLETO || "N",
                        EMPAQUE_ESTADO: it.EMPAQUE_ESTADO || "",
                        FECHA_ADECUADA: it.FECHA_ADECUADA || "",
                        TEMPERATURA_ADECUADA: it.TEMPERATURA_ADECUADA || "",
                        OBSERVACIONES_EMPAQUE: it.OBSERVACIONES_EMPAQUE || "",
                        ENTREGA_PARCIAL: 1
                    }));

                    // calcular pedido completo solo en la ronda actual
                    this.items.forEach(it => {
                        const faltante = it.CANTIDAD_FALTANTE || 0;
                        const recibida = it.CANTIDAD_RECIBIDA || 0;
                        if (this.ronda_activa) {
                            it.PEDIDO_COMPLETO = (recibida >= faltante && faltante > 0) ? "S" : "N";
                        }
                    });

                    // autollenado de checklist
                    this.actualizar_lista_verificacion_auto();

                } else {
                    toastr.error("No se pudieron cargar los productos parciales");
                }
            } catch (e) {
                toastr.error("Error al obtener los productos parciales");
            }
            this.cargando = false;
        },

        validar() {
            for (let it of this.items) {
                if (it.CANTIDAD_RECIBIDA < 0) return false;
            }
            return true;
        },

        marcar_todo(valor) {
            this.lista_verificacion.forEach(campo => {
                campo.valor = valor;
            });
            toastr.info(`Se marcaron todos los campos como "${valor === 'S' ? 'SÍ' : 'NO'}"`);
        },

        // lógica automática del checklist
        actualizar_lista_verificacion_auto() {
            const todosPedido = this.items.every(it => it.PEDIDO_COMPLETO === "S");
            const todosEmpaque = this.items.every(it => it.EMPAQUE_ESTADO === "S");
            const todosTemperatura = this.items.every(it => it.TEMPERATURA_ADECUADA === "S");

            const campoCantidad = this.lista_verificacion.find(x => x.campo === "CANTIDAD_CORRECTA");
            const campoPedido = this.lista_verificacion.find(x => x.campo === "PEDIDO_COMPLETO");
            const campoFisicas = this.lista_verificacion.find(x => x.campo === "CONDICIONES_FISICAS");
            const campoTransporte = this.lista_verificacion.find(x => x.campo === "TRANSPORTE_TEMPERATURA");

            if (campoCantidad) campoCantidad.valor = todosPedido ? "S" : "N";
            if (campoPedido) campoPedido.valor = todosPedido ? "S" : "N";
            if (campoFisicas) campoFisicas.valor = todosEmpaque ? "S" : "N";
            if (campoTransporte) campoTransporte.valor = todosTemperatura ? "S" : "N";
        },

        async guardar_revision_parcial() {
            if (!this.validar()) {
                toastr.error("Corrige los datos antes de guardar");
                return;
            }

            let payload = {
                ID_REQUISICION: this.requisicion.ID_REQUISICION,
                ronda: this.ronda_activa,
                TEMPERATURA_LLEGADA: this.temperatura_llegada,
                OBSERVACIONES_GENERALES_SEGUIMIENTO: this.observaciones_generales_seguimiento,
                INSUMO_CORRECTO: this.lista_verificacion.find(x => x.campo === "INSUMO_CORRECTO").valor,
                CANTIDAD_CORRECTA: this.lista_verificacion.find(x => x.campo === "CANTIDAD_CORRECTA").valor,
                PRESENTACION_ADECUADA: this.lista_verificacion.find(x => x.campo === "PRESENTACION_ADECUADA").valor,
                TRANSPORTE_TEMPERATURA: this.lista_verificacion.find(x => x.campo === "TRANSPORTE_TEMPERATURA").valor,
                CONDICIONES_FISICAS: this.lista_verificacion.find(x => x.campo === "CONDICIONES_FISICAS").valor,
                items: []
            };

            for (let it of this.items) {
                payload.items.push({
                    ID_PRODUCTO: it.ID_PRODUCTO,
                    ID_ENTRADA_PARCIAL: it.ID_ENTRADA_PARCIAL,
                    CANTIDAD_RECIBIDA: it.CANTIDAD_RECIBIDA,
                    PEDIDO_COMPLETO: it.PEDIDO_COMPLETO,
                    EMPAQUE_ESTADO: it.EMPAQUE_ESTADO,
                    FECHA_ADECUADA: it.FECHA_ADECUADA,
                    TEMPERATURA_ADECUADA: it.TEMPERATURA_ADECUADA,
                    OBSERVACIONES_EMPAQUE: it.OBSERVACIONES_EMPAQUE || "",
                    ENTREGA_PARCIAL: it.ENTREGA_PARCIAL ? 1 : 0
                });
            }

            try {
                const { data } = await axios.post(
                    GLOBAL_APISERVER + "/private/labsin/requisiciones/revision_entrada_parcial/",
                    payload
                );

                if (data.response === "success") {
                    toastr.success("Revisión parcial guardada correctamente");
                    $("#abrir_modal_ver_requisicion_parcial").modal("hide");
                    if (window.appTabla) appTabla.obtener_requisiciones_backend();
                } else {
                    toastr.error(data.message || "Error al guardar la revisión parcial");
                }
            } catch (e) {
                toastr.error("Error al enviar la revisión parcial");
            }
        }
    },

    watch: {
        items: {
            handler(newItems) {
                newItems.forEach(it => {
                    const faltante = parseFloat(it.CANTIDAD_FALTANTE) || 0;
                    const recibida = parseFloat(it.CANTIDAD_RECIBIDA) || 0;
                    it.PEDIDO_COMPLETO = (recibida >= faltante && faltante > 0) ? "S" : "N";
                });

                // actualizar checklist en cada cambio
                this.actualizar_lista_verificacion_auto();
            },
            deep: true
        }
    }
});
























