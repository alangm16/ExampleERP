axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: "#vue-content",
    data:
    {
        habitantes: [],
        habitantes_originales: [],
        habitantes_filtrados: [],
        etiquetas: [],
        vista_actual: "habitantes",
        total_registros: 0,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        paginas_totales: 1,
        paseos: [],
        tipos_predio: [],
        predios: [],
        operacion: "insertar",
        operacion_etiqueta: "insertar",
        filas_expandidas: {},
        filtro_tipo_relacion: null,
        filtro_persona_moral: null,
        filtro_es_principal: null,
        filtro_es_responsable_pago: null,
        filtro_etiqueta: null,
        filtro_requiere_factura: null,
        filtro_paseo: null,
        filtro_tipo_predio: null,
        texto_busqueda: "",
        obj_habitante:
        {
            NOMBRE: "",
            APELLIDO_PATERNO: "",
            APELLIDO_MATERNO: "",
            TELEFONO: "",
            CELULAR: "",
            EMAIL: "",
            RFC: "",
            ES_PERSONA_MORAL: false,
            NOTAS: "",
            DOMICILIOS: []
        },
        obj_habitante_editar:
        {
            ID: null,
            NOMBRE: "",
            APELLIDO_PATERNO: "",
            APELLIDO_MATERNO: "",
            PASEO: "",
            TELEFONO: "",
            CELULAR: "",
            EMAIL: "",
            RFC: "",
            ES_PERSONA_MORAL: false,
            NOTAS: "",
            DOMICILIOS: []
        },
        obj_etiqueta:
        {
            NOMBRE: "",
            DESCRIPCION: "",
            COLOR_HEX: "#000000",
            ES_SISTEMA: false,
            ES_MOROSIDAD: false
        },
        obj_etiqueta_editar:
        {
            ID: null,
            NOMBRE: "",
            DESCRIPCION: "",
            COLOR_HEX: "#000000",
            ES_SISTEMA: false,
            ES_MOROSIDAD: false
        },
    },

    mounted: async function()
    {
        await this.obtener_paseos();
        await this.obtener_etiquetas();
        await this.obtener_tipos_predio();
        if(this.vista_actual === 'habitantes')
        {
            await this.obtener_habitantes();
        }
    },

    methods:
    {
        cambiar_vista(vista)
        {
            this.vista_actual = vista;
            this.filas_expandidas = {};
            this.pagina_actual = 1;
            if(vista === 'habitantes')
            {
                this.obtener_habitantes();
            }
            else if(vista === 'etiquetas')
            {
                this.obtener_etiquetas();
            }
        },

        toggle_fila_expandida(id)
        {
            if(this.filas_expandidas[id])
            {
                this.$set(this.filas_expandidas, id, false);
            }
            else
            {
                this.$set(this.filas_expandidas, id, true);
            }
        },

        async obtener_paseos()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/domtech/obtener_paseos/');
            if(response.data.response === "success")
            {
                this.paseos = response.data.data || [];
            }
        },

        async obtener_tipos_predio()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/domtech/get_all_tipos_predio/');
            if(response.data.response === "success")
            {
                this.tipos_predio = response.data.data || [];
            }
        },

        async obtener_etiquetas()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/domtech/obtener_etiquetas/');
            if(response.data.response === "success")
            {
                this.etiquetas = response.data.data || [];
            }
        },

        async obtener_habitantes()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/domtech/obtener_habitantes/');
            if(response.data.response === "success")
            {
                this.habitantes_originales = response.data.data || [];
                this.aplicar_filtros();
            }
        },

        aplicar_filtros()
        {
            this.pagina_actual = 1;
            let habitantes_filtrados = [...this.habitantes_originales];
            if(this.texto_busqueda && this.texto_busqueda.trim() !== "")
            {
                const texto_busqueda_lower = this.texto_busqueda.trim().toLowerCase();
                habitantes_filtrados = habitantes_filtrados.filter(h =>
                {
                    const nombre_completo = ((h.NOMBRE || "") + " " + (h.APELLIDO_PATERNO || "") + " " + (h.APELLIDO_MATERNO || "")).toLowerCase();
                    const email = (h.EMAIL || "").toLowerCase();
                    const celular = (h.CELULAR || "").toLowerCase();
                    const telefono = (h.TELEFONO || "").toLowerCase();
                    const rfc = (h.RFC || "").toLowerCase();
                    return nombre_completo.includes(texto_busqueda_lower) ||
                        email.includes(texto_busqueda_lower) ||
                        celular.includes(texto_busqueda_lower) ||
                        telefono.includes(texto_busqueda_lower) ||
                        rfc.includes(texto_busqueda_lower);
                });
            }
            if(this.filtro_tipo_relacion !== null && this.filtro_es_principal !== null)
            {
                habitantes_filtrados = habitantes_filtrados.filter(h =>
                {
                    if(!h.DOMICILIOS || h.DOMICILIOS.length === 0)
                    {
                        return false;
                    }
                    return h.DOMICILIOS.some(d =>
                    {
                        const tiene_tipo_relacion = Array.isArray(d.TIPO_RELACION) 
                            ? d.TIPO_RELACION.includes(this.filtro_tipo_relacion)
                            : d.TIPO_RELACION === this.filtro_tipo_relacion;
                        
                        if(!tiene_tipo_relacion)
                        {
                            return false;
                        }
                        
                        const es_principal_valor = this.filtro_es_principal.toString() === "1" || this.filtro_es_principal === true;
                        if(d.ES_PRINCIPAL_POR_TIPO && d.ES_PRINCIPAL_POR_TIPO[this.filtro_tipo_relacion] !== undefined)
                        {
                            const es_principal_en_tipo = d.ES_PRINCIPAL_POR_TIPO[this.filtro_tipo_relacion] === true || d.ES_PRINCIPAL_POR_TIPO[this.filtro_tipo_relacion] == 1;
                            return es_principal_en_tipo === es_principal_valor;
                        }
                        return !es_principal_valor;
                    });
                });
            }
            else if(this.filtro_tipo_relacion !== null)
            {
                habitantes_filtrados = habitantes_filtrados.filter(h =>
                {
                    if(!h.DOMICILIOS || h.DOMICILIOS.length === 0)
                    {
                        return false;
                    }
                    return h.DOMICILIOS.some(d =>
                    {
                        if(Array.isArray(d.TIPO_RELACION))
                        {
                            return d.TIPO_RELACION.includes(this.filtro_tipo_relacion);
                        }
                        return d.TIPO_RELACION === this.filtro_tipo_relacion;
                    });
                });
            }
            if(this.filtro_persona_moral !== null)
            {
                habitantes_filtrados = habitantes_filtrados.filter(h =>
                {
                    return h.ES_PERSONA_MORAL === this.filtro_persona_moral.toString();
                });
            }
            if(this.filtro_es_principal !== null && this.filtro_tipo_relacion === null)
            {
                habitantes_filtrados = habitantes_filtrados.filter(h =>
                {
                    if(!h.DOMICILIOS || h.DOMICILIOS.length === 0)
                    {
                        return false;
                    }
                    const es_principal_valor = this.filtro_es_principal.toString() === "1" || this.filtro_es_principal === true;
                    return h.DOMICILIOS.some(d =>
                    {
                        if(d.ES_PRINCIPAL_POR_TIPO)
                        {
                            return Object.values(d.ES_PRINCIPAL_POR_TIPO).some(es_principal => 
                                (es_principal === true || es_principal == 1) === es_principal_valor
                            );
                        }
                        return !es_principal_valor;
                    });
                });
            }
            if(this.filtro_es_responsable_pago !== null)
            {
                habitantes_filtrados = habitantes_filtrados.filter(h =>
                {
                    if(!h.DOMICILIOS || h.DOMICILIOS.length === 0)
                    {
                        return false;
                    }
                    return h.DOMICILIOS.some(d => d.ES_RESPONSABLE_PAGO === this.filtro_es_responsable_pago.toString());
                });
            }
            if(this.filtro_etiqueta !== null)
            {
                habitantes_filtrados = habitantes_filtrados.filter(h =>
                {
                    if(!h.DOMICILIOS || h.DOMICILIOS.length === 0)
                    {
                        return false;
                    }
                    return h.DOMICILIOS.some(d =>
                    {
                        if(!d.ETIQUETAS || d.ETIQUETAS.length === 0)
                        {
                            return false;
                        }
                        return d.ETIQUETAS.some(e => e.ID_ETIQUETA === this.filtro_etiqueta);
                    });
                });
            }
            if(this.filtro_requiere_factura !== null)
            {
                habitantes_filtrados = habitantes_filtrados.filter(h =>
                {
                    if(!h.DOMICILIOS || h.DOMICILIOS.length === 0)
                    {
                        return false;
                    }
                    return h.DOMICILIOS.some(d => d.REQUIERE_FACTURA_DEFAULT === this.filtro_requiere_factura.toString());
                });
            }

            if(this.filtro_paseo !== null)
            {
                habitantes_filtrados = habitantes_filtrados.filter(h =>
                {
                    if(!h.DOMICILIOS || h.DOMICILIOS.length === 0)
                    {
                        return false;
                    }
                    return h.DOMICILIOS.some(d => d.PASEO === this.filtro_paseo);
                });
            }

            if(this.filtro_tipo_predio !== null)
            {
                habitantes_filtrados = habitantes_filtrados.filter(h =>
                {
                    if(!h.DOMICILIOS || h.DOMICILIOS.length === 0)
                    {
                        return false;
                    }
                    return h.DOMICILIOS.some(d => d.TIPO_PREDIO_NOMBRE === this.filtro_tipo_predio);
                });
            }

            this.habitantes_filtrados = habitantes_filtrados;
            this.total_registros = this.habitantes_filtrados.length;
            this.paginas_totales = this.cantidad_registros_elegida > 0 ? Math.ceil(this.total_registros / this.cantidad_registros_elegida) : 1;
            if(this.pagina_actual > this.paginas_totales)
            {
                this.pagina_actual = 1;
            }
            this.actualizar_pagina();
        },

        actualizar_pagina()
        {
            const inicio = (this.pagina_actual - 1) * this.cantidad_registros_elegida;
            const fin = inicio + this.cantidad_registros_elegida;
            this.habitantes = this.habitantes_filtrados.slice(inicio, fin);
        },

        mover_pagina(pagina)
        {
            if(pagina >= 1 && pagina <= this.paginas_totales)
            {
                this.pagina_actual = pagina;
                this.actualizar_pagina();
            }
        },

        cambiar_cantidad_registros()
        {
            this.pagina_actual = 1;
            this.paginas_totales = this.cantidad_registros_elegida > 0 ? Math.ceil(this.total_registros / this.cantidad_registros_elegida) : 1;
            this.actualizar_pagina();
        },

        limpiar_filtros()
        {
            this.texto_busqueda = "";
            this.filtro_tipo_relacion = null;
            this.filtro_persona_moral = null;
            this.filtro_es_principal = null;
            this.filtro_es_responsable_pago = null;
            this.filtro_etiqueta = null;
            this.filtro_requiere_factura = null;
            this.filtro_paseo = null;
            this.filtro_tipo_predio = null;
            this.pagina_actual = 1;
            this.aplicar_filtros();
        },

        limpiar_obj_habitante()
        {
            this.obj_habitante = {
                NOMBRE: "",
                APELLIDO_PATERNO: "",
                APELLIDO_MATERNO: "",
                TELEFONO: "",
                CELULAR: "",
                EMAIL: "",
                RFC: "",
                ES_PERSONA_MORAL: false,
                NOTAS: "",
                DOMICILIOS: []
            };
        },

        limpiar_obj_etiqueta()
        {
            this.obj_etiqueta = {
                ID: null,
                NOMBRE: "",
                DESCRIPCION: "",
                COLOR_HEX: "#000000",
                ES_SISTEMA: false,
                ES_MOROSIDAD: false
            };
        },

        agregar_domicilio()
        {
            if(!this.obj_habitante.DOMICILIOS)
            {
                this.$set(this.obj_habitante, 'DOMICILIOS', []);
            }
            this.obj_habitante.DOMICILIOS.push(
            {
                PASEO: "",
                ID_PREDIO: "",
                PREDIOS_DISPONIBLES: [],
                TIPO_RELACION: [],
                ES_PRINCIPAL_POR_TIPO: {},
                ETIQUETAS: [],
                ES_RESPONSABLE_PAGO: false,
                REQUIERE_FACTURA_DEFAULT: false,
                FECHA_INICIO: "",
                FECHA_FIN: "",
                OBSERVACIONES: ""
                });
            toastr.success("Domicilio agregado a la lista. Recuerda hacer clic en 'Guardar' para aplicar los cambios.");
            this.$nextTick(() =>
            {
                const nuevo_indice = this.obj_habitante.DOMICILIOS.length - 1;
                $("a[href='#tab-domicilios']").tab('show');
                setTimeout(() =>
                {
                    const domicilio_element = document.getElementById('domicilio-card-' + nuevo_indice);
                    if(domicilio_element)
                    {
                        const modal_body = document.querySelector('#modal-insertar-editar-habitante .modal-body');
                        if(modal_body)
                        {
                            const offset_top = domicilio_element.offsetTop - modal_body.offsetTop;
                            modal_body.scrollTo(
                            {
                                top: offset_top,
                                behavior: 'smooth'
                            });
                        }
                    }
                }, 500);
            });
        },

        inicializar_es_principal_por_tipo(index, tipo, checked)
        {
            const domicilio = this.obj_habitante.DOMICILIOS[index];
            if(!domicilio.ES_PRINCIPAL_POR_TIPO)
            {
                this.$set(domicilio, 'ES_PRINCIPAL_POR_TIPO', {});
            }
            if(checked)
            {
                if(!domicilio.ES_PRINCIPAL_POR_TIPO.hasOwnProperty(tipo))
                {
                    this.$set(domicilio.ES_PRINCIPAL_POR_TIPO, tipo, false);
                }
            }
            else
            {
                if(domicilio.ES_PRINCIPAL_POR_TIPO.hasOwnProperty(tipo))
                {
                    this.$delete(domicilio.ES_PRINCIPAL_POR_TIPO, tipo);
                }
            }
        },

        cambiar_es_principal_por_tipo(index, tipo, checked)
        {
            const domicilio = this.obj_habitante.DOMICILIOS[index];
            if(!domicilio.ES_PRINCIPAL_POR_TIPO)
            {
                this.$set(domicilio, 'ES_PRINCIPAL_POR_TIPO', {});
            }
            this.$set(domicilio.ES_PRINCIPAL_POR_TIPO, tipo, checked);
        },

        eliminar_domicilio(index)
        {
            if(this.obj_habitante.DOMICILIOS && this.obj_habitante.DOMICILIOS.length > index)
            {
                const domicilio = this.obj_habitante.DOMICILIOS[index];
                let descripcion_domicilio = "Domicilio " + (index + 1);
                if(domicilio.PASEO)
                {
                    descripcion_domicilio = domicilio.PASEO;
                    if(domicilio.ID_PREDIO && domicilio.PREDIOS_DISPONIBLES && domicilio.PREDIOS_DISPONIBLES.length > 0)
                    {
                        const predio = domicilio.PREDIOS_DISPONIBLES.find(p => p.ID == domicilio.ID_PREDIO);
                        if(predio && predio.NUMERO_DE_PREDIO)
                        {
                            descripcion_domicilio += " - " + predio.NUMERO_DE_PREDIO;
                        }
                    }
                }
                Swal.fire(
                {
                    title: "¿Eliminar domicilio?",
                    html: `Se eliminará el domicilio: <strong>${descripcion_domicilio}</strong><br><br><small class="text-muted">Los cambios no se guardarán hasta que hagas clic en "Guardar". Puedes cancelar esta operación cerrando el modal sin guardar.</small>`,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Eliminar",
                    cancelButtonText: "Cancelar",
                    confirmButtonColor: "#f64e60",
                    cancelButtonColor: "#3699ff"
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        this.obj_habitante.DOMICILIOS.splice(index, 1);
                        toastr.success("Domicilio eliminado de la lista. Recuerda hacer clic en 'Guardar' para aplicar los cambios.");
                    }
                });
            }
        },

        async cambiar_paseo_domicilio(index)
        {
            const domicilio = this.obj_habitante.DOMICILIOS[index];
            if(!domicilio || !domicilio.PASEO)
            {
                if(domicilio)
                {
                    this.$set(domicilio, 'PREDIOS_DISPONIBLES', []);
                    this.$set(domicilio, 'ID_PREDIO', '');
                }
                return;
            }
            let response = await axios.get(GLOBAL_APISERVER + '/private/domtech/get_predios_por_paseo/?paseo=' + encodeURIComponent(domicilio.PASEO));
            if(response.data.response === "success")
            {
                this.$set(domicilio, 'PREDIOS_DISPONIBLES', response.data.data || []);
                this.$set(domicilio, 'ID_PREDIO', '');
            }
        },

        toggle_etiqueta_domicilio(index, id_etiqueta, checked)
        {
            const domicilio = this.obj_habitante.DOMICILIOS[index];
            if(!domicilio.ETIQUETAS)
            {
                this.$set(domicilio, 'ETIQUETAS', []);
            }
            if(checked)
            {
                const existe = domicilio.ETIQUETAS.find(e => e.ID_ETIQUETA == id_etiqueta);
                if(!existe)
                {
                    domicilio.ETIQUETAS.push(
                    {
                        ID_ETIQUETA: id_etiqueta,
                        ID_ETIQUETA_REGISTRO: null,
                        MOTIVO: ""
                    });
                }
            }
            else
            {
                const indice = domicilio.ETIQUETAS.findIndex(e => e.ID_ETIQUETA == id_etiqueta);
                if(indice !== -1)
                {
                    domicilio.ETIQUETAS.splice(indice, 1);
                }
            }
        },

        obtener_nombre_etiqueta(id_etiqueta)
        {
            const etiqueta = this.etiquetas.find(e => e.ID == id_etiqueta);
            return etiqueta ? etiqueta.NOMBRE : "";
        },

        obtener_color_etiqueta(id_etiqueta)
        {
            const etiqueta = this.etiquetas.find(e => e.ID == id_etiqueta);
            return etiqueta ? etiqueta.COLOR_HEX : "#000000";
        },

        etiqueta_seleccionada(index, id_etiqueta)
        {
            const domicilio = this.obj_habitante.DOMICILIOS[index];
            if(!domicilio.ETIQUETAS)
            {
                return false;
            }
            return domicilio.ETIQUETAS.some(e => e.ID_ETIQUETA == id_etiqueta);
        },

        show_modal_insertar_habitante()
        {
            $('a[href="#tab-info-general"]').tab('show');
            this.operacion = "insertar";
            this.limpiar_obj_habitante();
            this.obtener_paseos();
            this.obtener_etiquetas();
            $('#modal-insertar-editar-habitante').modal('show');
        },

        async show_modal_editar_habitante(id)
        {
            $('a[href="#tab-info-general"]').tab('show');
            this.operacion = "editar";
            const habitante = this.habitantes.find(h => h.ID === id);
            if(habitante)
            {
                this.obj_habitante = {
                    ID: habitante.ID,
                    NOMBRE: habitante.NOMBRE || "",
                    APELLIDO_PATERNO: habitante.APELLIDO_PATERNO || "",
                    APELLIDO_MATERNO: habitante.APELLIDO_MATERNO || "",
                    TELEFONO: habitante.TELEFONO || "",
                    CELULAR: habitante.CELULAR || "",
                    EMAIL: habitante.EMAIL || "",
                    RFC: habitante.RFC || "",
                    ES_PERSONA_MORAL: habitante.ES_PERSONA_MORAL == 1 || false,
                    NOTAS: habitante.NOTAS || "",
                    DOMICILIOS: []
                };
                if(habitante.DOMICILIOS && habitante.DOMICILIOS.length > 0)
                {
                    for(let i = 0; i < habitante.DOMICILIOS.length; i++)
                    {
                        const dom = habitante.DOMICILIOS[i];
                        const tipos_relacion = Array.isArray(dom.TIPO_RELACION) ? dom.TIPO_RELACION : (dom.TIPO_RELACION ? [dom.TIPO_RELACION] : []);
                        const es_principal_por_tipo = {};
                        tipos_relacion.forEach(tipo => {
                            es_principal_por_tipo[tipo] = false;
                        });
                        if(dom.TIPO_RELACION_DETALLE && Array.isArray(dom.TIPO_RELACION_DETALLE))
                        {
                            dom.TIPO_RELACION_DETALLE.forEach(detalle => {
                                if(detalle.TIPO_RELACION && detalle.ES_PRINCIPAL == 1)
                                {
                                    es_principal_por_tipo[detalle.TIPO_RELACION] = true;
                                }
                            });
                        }
                        const domicilio = {
                            PASEO: dom.PASEO || "",
                            ID_PREDIO: dom.ID_PREDIO || "",
                            PREDIOS_DISPONIBLES: [],
                            TIPO_RELACION: tipos_relacion,
                            ES_PRINCIPAL_POR_TIPO: es_principal_por_tipo,
                            ETIQUETAS: Array.isArray(dom.ETIQUETAS) ? dom.ETIQUETAS.map(etq => (
                            {
                                ID_ETIQUETA: etq.ID_ETIQUETA || etq.ID,
                                ID_ETIQUETA_REGISTRO: etq.ID_ETIQUETA_REGISTRO || null,
                                MOTIVO: etq.MOTIVO || ""
                            })) : [],
                            ES_RESPONSABLE_PAGO: dom.ES_RESPONSABLE_PAGO == 1 || false,
                            REQUIERE_FACTURA_DEFAULT: dom.REQUIERE_FACTURA_DEFAULT == 1 || false,
                            FECHA_INICIO: dom.FECHA_INICIO || "",
                            FECHA_FIN: dom.FECHA_FIN || "",
                            OBSERVACIONES: (dom.OBSERVACIONES !== null && dom.OBSERVACIONES !== undefined) ? dom.OBSERVACIONES : ""
                        };
                        if(dom.PASEO)
                        {
                            let response = await axios.get(GLOBAL_APISERVER + '/private/domtech/get_predios_por_paseo/?paseo=' + encodeURIComponent(dom.PASEO));
                            if(response.data.response === "success")
                            {
                                domicilio.PREDIOS_DISPONIBLES = response.data.data || [];
                            }
                        }
                        this.obj_habitante.DOMICILIOS.push(domicilio);
                    }
                }
                this.obtener_paseos();
                this.obtener_etiquetas();
                $('#modal-insertar-editar-habitante').modal('show');
            }
        },

        show_modal_insertar_etiqueta()
        {
            this.operacion_etiqueta = "insertar";
            this.limpiar_obj_etiqueta();
            $('#modal-insertar-editar-etiqueta').modal('show');
        },

        show_modal_editar_etiqueta(id)
        {
            this.operacion_etiqueta = "editar";
            const etiqueta = this.etiquetas.find(e => e.ID === id);
            if(etiqueta)
            {
                this.obj_etiqueta = {
                    ID: etiqueta.ID,
                    NOMBRE: etiqueta.NOMBRE || "",
                    DESCRIPCION: etiqueta.DESCRIPCION || "",
                    COLOR_HEX: etiqueta.COLOR_HEX || "#000000",
                    ES_SISTEMA: etiqueta.ES_SISTEMA == 1 || false,
                    ES_MOROSIDAD: etiqueta.ES_MOROSIDAD == 1 || false
                };
                $('#modal-insertar-editar-etiqueta').modal('show');
            }
        },

        validar_email(email)
        {
            if(!email || email.trim() === "")
            {
                return true;
            }
            const email_regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return email_regex.test(email.trim());
        },

        validar_rfc(rfc, es_persona_moral)
        {
            if(!rfc || rfc.trim() === "")
            {
                return true;
            }
            const rfc_upper = rfc.trim().toUpperCase();
            if(es_persona_moral)
            {
                const rfc_moral_regex = /^[A-ZÑ&]{3}\d{6}[A-Z0-9]{3}$/;
                return rfc_moral_regex.test(rfc_upper) && rfc_upper.length === 12;
            }
            else
            {
                const rfc_fisica_regex = /^[A-ZÑ&]{4}\d{6}[A-Z0-9]{3}$/;
                return rfc_fisica_regex.test(rfc_upper) && rfc_upper.length === 13;
            }
        },

        validar_telefono(telefono)
        {
            if(!telefono || telefono.trim() === "")
            {
                return true;
            }
            const telefono_regex = /^[\d\s\-\+\(\)]{10,15}$/;
            return telefono_regex.test(telefono.trim());
        },

        validar_fecha(fecha)
        {
            if(!fecha || fecha.trim() === "")
            {
                return true;
            }
            const fecha_obj = new Date(fecha);
            return fecha_obj instanceof Date && !isNaN(fecha_obj);
        },

        async guardar_habitante()
        {
            if(!this.obj_habitante.NOMBRE || this.obj_habitante.NOMBRE.trim() === "")
            {
                toastr.error("El campo Nombre es obligatorio");
                return;
            }
            if(!this.obj_habitante.APELLIDO_PATERNO || this.obj_habitante.APELLIDO_PATERNO.trim() === "")
            {
                toastr.error("El campo Apellido paterno es obligatorio");
                return;
            }
            if(!this.obj_habitante.APELLIDO_MATERNO || this.obj_habitante.APELLIDO_MATERNO.trim() === "")
            {
                toastr.error("El campo Apellido materno es obligatorio");
                return;
            }
            if(this.obj_habitante.EMAIL && this.obj_habitante.EMAIL.trim() !== "" && !this.validar_email(this.obj_habitante.EMAIL))
            {
                toastr.error("El formato del email no es válido");
                return;
            }
            if(this.obj_habitante.RFC && this.obj_habitante.RFC.trim() !== "")
            {
                if(!this.validar_rfc(this.obj_habitante.RFC, this.obj_habitante.ES_PERSONA_MORAL))
                {
                    const tipo_rfc = this.obj_habitante.ES_PERSONA_MORAL ? "persona moral (12 caracteres)" : "persona física (13 caracteres)";
                    toastr.error(`El formato del RFC no es válido. Debe ser de ${tipo_rfc}`);
                    return;
                }
            }
            if(this.obj_habitante.TELEFONO && this.obj_habitante.TELEFONO.trim() !== "" && !this.validar_telefono(this.obj_habitante.TELEFONO))
            {
                toastr.error("El formato del teléfono no es válido");
                return;
            }
            if(this.obj_habitante.CELULAR && this.obj_habitante.CELULAR.trim() !== "" && !this.validar_telefono(this.obj_habitante.CELULAR))
            {
                toastr.error("El formato del celular no es válido");
                return;
            }
            if(!this.obj_habitante.DOMICILIOS || this.obj_habitante.DOMICILIOS.length === 0)
            {
                toastr.error("Debe agregar al menos un domicilio");
                return;
            }
            for(let i = 0; i < this.obj_habitante.DOMICILIOS.length; i++)
            {
                const dom = this.obj_habitante.DOMICILIOS[i];
                if(!dom.PASEO || dom.PASEO.trim() === "")
                {
                    toastr.error(`El campo Paseo es obligatorio en el domicilio ${i + 1}`);
                    return;
                }
                if(!dom.ID_PREDIO)
                {
                    toastr.error(`El campo Número de predio es obligatorio en el domicilio ${i + 1}`);
                    return;
                }
                if(!dom.TIPO_RELACION || !Array.isArray(dom.TIPO_RELACION) || dom.TIPO_RELACION.length === 0)
                {
                    toastr.error(`Debe seleccionar al menos un tipo de relación en el domicilio ${i + 1}`);
                    return;
                }
                if(dom.FECHA_INICIO && dom.FECHA_INICIO.trim() !== "" && !this.validar_fecha(dom.FECHA_INICIO))
                {
                    toastr.error(`La fecha de inicio no es válida en el domicilio ${i + 1}`);
                    return;
                }
                if(dom.FECHA_FIN && dom.FECHA_FIN.trim() !== "" && !this.validar_fecha(dom.FECHA_FIN))
                {
                    toastr.error(`La fecha de fin no es válida en el domicilio ${i + 1}`);
                    return;
                }
                if(dom.FECHA_FIN && dom.FECHA_FIN.trim() !== "")
                {
                    if(!dom.FECHA_INICIO || dom.FECHA_INICIO.trim() === "")
                    {
                        toastr.error(`La fecha de inicio es obligatoria cuando se especifica una fecha de fin en el domicilio ${i + 1}`);
                        return;
                    }
                    const fecha_inicio = new Date(dom.FECHA_INICIO);
                    const fecha_fin = new Date(dom.FECHA_FIN);
                    if(fecha_fin < fecha_inicio)
                    {
                        toastr.error(`La fecha de fin debe ser posterior a la fecha de inicio en el domicilio ${i + 1}`);
                        return;
                    }
                }
            }
            let domicilios_expandidos = [];
            this.obj_habitante.DOMICILIOS.forEach(dom =>
            {
                if(Array.isArray(dom.TIPO_RELACION) && dom.TIPO_RELACION.length > 0)
                {
                    dom.TIPO_RELACION.forEach(tipo =>
                    {
                        domicilios_expandidos.push(
                        {
                            PASEO: dom.PASEO,
                            ID_PREDIO: dom.ID_PREDIO,
                            TIPO_RELACION: tipo,
                            ETIQUETAS: Array.isArray(dom.ETIQUETAS) ? dom.ETIQUETAS.map(etq => (
                            {
                                ID_ETIQUETA: etq.ID_ETIQUETA,
                                ID_ETIQUETA_REGISTRO: etq.ID_ETIQUETA_REGISTRO || null,
                                MOTIVO: etq.MOTIVO || null
                            })) : [],
                            ES_RESPONSABLE_PAGO: dom.ES_RESPONSABLE_PAGO ? 1 : 0,
                            ES_PRINCIPAL_POR_TIPO: dom.ES_PRINCIPAL_POR_TIPO || {},
                            REQUIERE_FACTURA_DEFAULT: dom.REQUIERE_FACTURA_DEFAULT ? 1 : 0,
                            FECHA_INICIO: dom.FECHA_INICIO || null,
                            FECHA_FIN: dom.FECHA_FIN || null,
                            OBSERVACIONES: dom.OBSERVACIONES || null
                        });
                    });
                }
            });
            let datos_enviar = {
                NOMBRE: this.obj_habitante.NOMBRE,
                APELLIDO_PATERNO: this.obj_habitante.APELLIDO_PATERNO,
                APELLIDO_MATERNO: this.obj_habitante.APELLIDO_MATERNO,
                TELEFONO: this.obj_habitante.TELEFONO || null,
                CELULAR: this.obj_habitante.CELULAR || null,
                EMAIL: this.obj_habitante.EMAIL || null,
                RFC: this.obj_habitante.RFC || null,
                ES_PERSONA_MORAL: this.obj_habitante.ES_PERSONA_MORAL ? 1 : 0,
                NOTAS: this.obj_habitante.NOTAS || null,
                DOMICILIOS: domicilios_expandidos
            };
            let response = await axios.post(GLOBAL_APISERVER + '/private/domtech/insert_habitante/', datos_enviar);
            if(response.data.response === "success")
            {
                toastr.success(response.data.message || "Habitante guardado correctamente");
                $('#modal-insertar-editar-habitante').modal('hide');
                await this.obtener_habitantes();
                this.limpiar_obj_habitante();
            }
            else
            {
                toastr.error(response.data.message || "No se pudo guardar el habitante");
            }
        },

        async actualizar_habitante()
        {
            if(!this.obj_habitante.NOMBRE || this.obj_habitante.NOMBRE.trim() === "")
            {
                toastr.error("El campo Nombre es obligatorio");
                return;
            }
            if(!this.obj_habitante.APELLIDO_PATERNO || this.obj_habitante.APELLIDO_PATERNO.trim() === "")
            {
                toastr.error("El campo Apellido paterno es obligatorio");
                return;
            }
            if(!this.obj_habitante.APELLIDO_MATERNO || this.obj_habitante.APELLIDO_MATERNO.trim() === "")
            {
                toastr.error("El campo Apellido materno es obligatorio");
                return;
            }
            if(this.obj_habitante.EMAIL && this.obj_habitante.EMAIL.trim() !== "" && !this.validar_email(this.obj_habitante.EMAIL))
            {
                toastr.error("El formato del email no es válido");
                return;
            }
            if(this.obj_habitante.RFC && this.obj_habitante.RFC.trim() !== "")
            {
                if(!this.validar_rfc(this.obj_habitante.RFC, this.obj_habitante.ES_PERSONA_MORAL))
                {
                    const tipo_rfc = this.obj_habitante.ES_PERSONA_MORAL ? "persona moral (12 caracteres)" : "persona física (13 caracteres)";
                    toastr.error(`El formato del RFC no es válido. Debe ser de ${tipo_rfc}`);
                    return;
                }
            }
            if(this.obj_habitante.TELEFONO && this.obj_habitante.TELEFONO.trim() !== "" && !this.validar_telefono(this.obj_habitante.TELEFONO))
            {
                toastr.error("El formato del teléfono no es válido");
                return;
            }
            if(this.obj_habitante.CELULAR && this.obj_habitante.CELULAR.trim() !== "" && !this.validar_telefono(this.obj_habitante.CELULAR))
            {
                toastr.error("El formato del celular no es válido");
                return;
            }
            if(!this.obj_habitante.DOMICILIOS || this.obj_habitante.DOMICILIOS.length === 0)
            {
                toastr.error("Debe agregar al menos un domicilio");
                return;
            }
            for(let i = 0; i < this.obj_habitante.DOMICILIOS.length; i++)
            {
                const dom = this.obj_habitante.DOMICILIOS[i];
                if(!dom.PASEO || dom.PASEO.trim() === "")
                {
                    toastr.error(`El campo Paseo es obligatorio en el domicilio ${i + 1}`);
                    return;
                }
                if(!dom.ID_PREDIO)
                {
                    toastr.error(`El campo Número de predio es obligatorio en el domicilio ${i + 1}`);
                    return;
                }
                if(!dom.TIPO_RELACION || !Array.isArray(dom.TIPO_RELACION) || dom.TIPO_RELACION.length === 0)
                {
                    toastr.error(`Debe seleccionar al menos un tipo de relación en el domicilio ${i + 1}`);
                    return;
                }
                if(dom.FECHA_INICIO && dom.FECHA_INICIO.trim() !== "" && !this.validar_fecha(dom.FECHA_INICIO))
                {
                    toastr.error(`La fecha de inicio no es válida en el domicilio ${i + 1}`);
                    return;
                }
                if(dom.FECHA_FIN && dom.FECHA_FIN.trim() !== "" && !this.validar_fecha(dom.FECHA_FIN))
                {
                    toastr.error(`La fecha de fin no es válida en el domicilio ${i + 1}`);
                    return;
                }
                if(dom.FECHA_FIN && dom.FECHA_FIN.trim() !== "")
                {
                    if(!dom.FECHA_INICIO || dom.FECHA_INICIO.trim() === "")
                    {
                        toastr.error(`La fecha de inicio es obligatoria cuando se especifica una fecha de fin en el domicilio ${i + 1}`);
                        return;
                    }
                    const fecha_inicio = new Date(dom.FECHA_INICIO);
                    const fecha_fin = new Date(dom.FECHA_FIN);
                    if(fecha_fin < fecha_inicio)
                    {
                        toastr.error(`La fecha de fin debe ser posterior a la fecha de inicio en el domicilio ${i + 1}`);
                        return;
                    }
                }
            }
            let domicilios_expandidos = [];
            this.obj_habitante.DOMICILIOS.forEach(dom =>
            {
                if(Array.isArray(dom.TIPO_RELACION) && dom.TIPO_RELACION.length > 0)
                {
                    dom.TIPO_RELACION.forEach(tipo =>
                    {
                        domicilios_expandidos.push(
                        {
                            PASEO: dom.PASEO,
                            ID_PREDIO: dom.ID_PREDIO,
                            TIPO_RELACION: tipo,
                            ETIQUETAS: Array.isArray(dom.ETIQUETAS) ? dom.ETIQUETAS.map(etq => (
                            {
                                ID_ETIQUETA: etq.ID_ETIQUETA,
                                ID_ETIQUETA_REGISTRO: etq.ID_ETIQUETA_REGISTRO || null,
                                MOTIVO: etq.MOTIVO || null
                            })) : [],
                            ES_RESPONSABLE_PAGO: dom.ES_RESPONSABLE_PAGO ? 1 : 0,
                            ES_PRINCIPAL: (dom.ES_PRINCIPAL_POR_TIPO && dom.ES_PRINCIPAL_POR_TIPO[tipo]) ? 1 : 0,
                            REQUIERE_FACTURA_DEFAULT: dom.REQUIERE_FACTURA_DEFAULT ? 1 : 0,
                            FECHA_INICIO: dom.FECHA_INICIO || null,
                            FECHA_FIN: dom.FECHA_FIN || null,
                            OBSERVACIONES: dom.OBSERVACIONES || null
                        });
                    });
                }
            });
            let datos_enviar = {
                ID: this.obj_habitante.ID,
                NOMBRE: this.obj_habitante.NOMBRE,
                APELLIDO_PATERNO: this.obj_habitante.APELLIDO_PATERNO,
                APELLIDO_MATERNO: this.obj_habitante.APELLIDO_MATERNO,
                TELEFONO: this.obj_habitante.TELEFONO || null,
                CELULAR: this.obj_habitante.CELULAR || null,
                EMAIL: this.obj_habitante.EMAIL || null,
                RFC: this.obj_habitante.RFC || null,
                ES_PERSONA_MORAL: this.obj_habitante.ES_PERSONA_MORAL ? 1 : 0,
                NOTAS: this.obj_habitante.NOTAS || null,
                DOMICILIOS: domicilios_expandidos
            };
            let response = await axios.put(GLOBAL_APISERVER + '/private/domtech/update_habitante/', datos_enviar);
            if(response.data.response === "success")
            {
                toastr.success("Habitante actualizado correctamente");
                $('#modal-insertar-editar-habitante').modal('hide');
                await this.obtener_habitantes();
                this.limpiar_obj_habitante();
            }
            else
            {
                toastr.error(response.data.message || "No se pudo actualizar el habitante");
            }
        },

        validar_color_hex(color)
        {
            if(!color || color.trim() === "")
            {
                return true;
            }
            const color_regex = /^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/;
            return color_regex.test(color.trim());
        },

        async guardar_etiqueta()
        {
            if(!this.obj_etiqueta.NOMBRE || this.obj_etiqueta.NOMBRE.trim() === "")
            {
                toastr.error("El campo Nombre es obligatorio");
                return;
            }
            if(this.obj_etiqueta.COLOR_HEX && this.obj_etiqueta.COLOR_HEX.trim() !== "" && !this.validar_color_hex(this.obj_etiqueta.COLOR_HEX))
            {
                toastr.error("El formato del color hexadecimal no es válido. Debe ser en formato #RRGGBB o #RGB");
                return;
            }
            let datos_enviar = {
                NOMBRE: this.obj_etiqueta.NOMBRE,
                DESCRIPCION: this.obj_etiqueta.DESCRIPCION || null,
                COLOR_HEX: this.obj_etiqueta.COLOR_HEX || "#000000",
                ES_SISTEMA: this.obj_etiqueta.ES_SISTEMA ? 1 : 0,
                ES_MOROSIDAD: this.obj_etiqueta.ES_MOROSIDAD ? 1 : 0
            };
            let response = await axios.post(GLOBAL_APISERVER + '/private/domtech/insert_etiqueta/', datos_enviar);
            if(response.data.response === "success")
            {
                toastr.success(response.data.message || "Etiqueta guardada correctamente");
                $('#modal-insertar-editar-etiqueta').modal('hide');
                await this.obtener_etiquetas();
                this.limpiar_obj_etiqueta();
            }
            else
            {
                toastr.error(response.data.message || "No se pudo guardar la etiqueta");
            }
        },

        async actualizar_etiqueta()
        {
            if(!this.obj_etiqueta.NOMBRE || this.obj_etiqueta.NOMBRE.trim() === "")
            {
                toastr.error("El campo Nombre es obligatorio");
                return;
            }
            if(this.obj_etiqueta.COLOR_HEX && this.obj_etiqueta.COLOR_HEX.trim() !== "" && !this.validar_color_hex(this.obj_etiqueta.COLOR_HEX))
            {
                toastr.error("El formato del color hexadecimal no es válido. Debe ser en formato #RRGGBB o #RGB");
                return;
            }
            let datos_enviar = {
                ID: this.obj_etiqueta.ID,
                NOMBRE: this.obj_etiqueta.NOMBRE,
                DESCRIPCION: this.obj_etiqueta.DESCRIPCION || null,
                COLOR_HEX: this.obj_etiqueta.COLOR_HEX || "#000000",
                ES_SISTEMA: this.obj_etiqueta.ES_SISTEMA ? 1 : 0,
                ES_MOROSIDAD: this.obj_etiqueta.ES_MOROSIDAD ? 1 : 0
            };
            let response = await axios.put(GLOBAL_APISERVER + '/private/domtech/update_etiqueta/', datos_enviar);
            if(response.data.response === "success")
            {
                toastr.success(response.data.message || "Etiqueta actualizada correctamente");
                $('#modal-insertar-editar-etiqueta').modal('hide');
                await this.obtener_etiquetas();
                this.limpiar_obj_etiqueta();
            }
            else
            {
                toastr.error(response.data.message || "No se pudo actualizar la etiqueta");
            }
        },

        async eliminar_habitante(id)
        {
            Swal.fire(
            {
                title: "¿Estás seguro?",
                text: "Esta acción no se puede revertir",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/domtech/delete_habitante/?id=' + id);
                    if(response.data.response === "success")
                    {
                        toastr.success("Habitante eliminado correctamente");
                        await this.obtener_habitantes();
                    }
                    else
                    {
                        toastr.error(response.data.message || "No se pudo eliminar el habitante");
                    }
                }
            });
        },

        async eliminar_etiqueta(id)
        {
            Swal.fire(
            {
                title: "¿Estás seguro?",
                text: "Esta acción no se puede revertir",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/domtech/delete_etiqueta/?id=' + id);
                    if(response.data.response === "success")
                    {
                        toastr.success("Etiqueta eliminada correctamente");
                        await this.obtener_etiquetas();
                    }
                    else
                    {
                        toastr.error(response.data.message || "No se pudo eliminar la etiqueta");
                    }
                }
            });
        },
    },
})
