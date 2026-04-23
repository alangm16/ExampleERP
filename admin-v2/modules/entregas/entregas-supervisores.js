axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        supervisores: [],
        tableAlumnos: "",
        tableAlumnosEdit: "",
        usuario: "",
        global_repo: "",
        nombreInstancia: "Fundación Cuentos",
        alumnosSupervisor: [],
        alumnosAEditar: [],
        id_supervisor: 0,
        supervisor_datos:
        {
            NOMBRE: "",
            APELLIDOS: "",
            TELEFONO: "",
            INSTITUTO: "",
            CORREO: ""
        },
        modo_supervisor: '',
        total_de_paginas: null,
        resultados_por_pagina: 25,
        total_de_resultados: 0,
        pagina_actual: 1,
        isLoading: false,
        debounceTimer: null,
        minCharsToSearch: 2,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 25,
        filtro: "",
        mostrar_filtros: false,
        filtro_estado: 1,
        filtro_instituto: null,
        convertible: null,
        institutos_disponibles: [],
        alumnos: [],
        alumnosEdit: [],
        filtro_alumnos: "",
        filtro_cupon: null,
        select_all_edit: false,
        isLoadingAlumnos: false,
        pagina_actual_alumnos: 1,
        resultados_por_pagina_alumnos: 25,
        total_de_resultados_alumnos: 0,
        total_de_paginas_alumnos: 0,
        minCharsToSearchAlumnos: 2,
        debounceTimerAlumnos: null,
        cantidad_registros_elegida_alumnos: 25,
        cantidades_registros_alumnos: [10, 25, 50, 100, 125, 150],
        estadosMexico: [],
        sexo: [],
        filtro_estado_publico: null,
        filtro_sexo: null,
        cupon: [],
        usuario_existe: false,
        sugerencias_usuario: [],
        validando_usuario: false,
        debounce_timer_usuario: null
    },
    computed:
    {
        supervisores_filtrados()
        {
            return this.supervisores;
        },

        alumnosParaMostrar()
        {
            return this.alumnos || [];
        }
    },

    watch:
    {
        filtro: function(newValue, oldValue)
        {
            clearTimeout(this.debounceTimer);
            if(newValue.length >= this.minCharsToSearch || newValue.length === 0)
            {
                this.debounceTimer = setTimeout(() =>
                {
                    this.pagina_actual = 1;
                    this.get_all_supervisores();
                }, 300);
            }
        },

        filtro_alumnos: function(newVal)
        {
            clearTimeout(this.debounceTimerAlumnos);
            if(newVal.length >= this.minCharsToSearchAlumnos || newVal.length === 0)
            {
                this.debounceTimerAlumnos = setTimeout(() =>
                {
                    this.pagina_actual_alumnos = 1;
                    this.get_all_editarsupervisor();
                }, 500);
            }
        },

        filtro_estado: function()
        {
            this.pagina_actual = 1;
            this.get_all_supervisores();
        },

        filtro_instituto: function()
        {
            this.pagina_actual = 1;
            this.get_all_supervisores();
        },

        filtro_cupon: function()
        {
            this.pagina_actual_alumnos = 1;
            this.get_all_editarsupervisor();
        },

        filtro_estado_publico: function()
        {
            this.pagina_actual_alumnos = 1;
            this.get_all_editarsupervisor();
        },

        filtro_sexo: function()
        {
            this.pagina_actual_alumnos = 1;
            this.get_all_editarsupervisor();
        },

        convertible: function()
        {
            this.pagina_actual = 1;
            this.get_all_supervisores();
        },

        select_all_edit: function(newVal)
        {
            this.toggle_select_all_edit();
        },

        supervisor_datos: {
            handler: function(newVal)
            {
                if(newVal.NOMBRE && newVal.APELLIDOS)
                {
                    clearTimeout(this.debounce_timer_usuario);
                    this.debounce_timer_usuario = setTimeout(() =>
                    {
                        this.validar_usuario_tiempo_real();
                    }, 500);
                }
                else
                {
                    this.usuario_existe = false;
                    this.sugerencias_usuario = [];
                }
            },
            deep: true
        }
    },

    mounted: function()
    {
        this.filtro_estado = 1;
        this.get_all_supervisores();
        this.load_cupones();
        let th = this;
        $("#datatable-alumnos").on("click", ".addAlumno", function()
        {
            let id = $(this).data("key")
            if(th.alumnosSupervisor.includes(id))
            {
                const index = th.alumnosSupervisor.indexOf(id);
                if(index > -1)
                {
                    th.alumnosSupervisor.splice(index, 1);
                }
            }
            else
            {
                th.alumnosSupervisor.push(id)
            }
            th.supervisor_datos.ALUMNOS = th.alumnosSupervisor
        });
        $('#datatable-alumnos-edit').off().on("click", ".editAlumno", function()
        {
            let id = parseInt($(this).data("key"));
            let index = th.alumnosAEditar.indexOf(id);
            if(index > -1)
            {
                th.alumnosAEditar.splice(index, 1);
            }
            else
            {
                th.alumnosAEditar.push(id);
            }
            th.alumnosEdit = th.alumnosEdit.map(a => (
            {
                ...a,
                checked: th.alumnosAEditar.includes(parseInt(a.ID))
            }));
        });
        $('#modalEditarAlumnosASupervisor').on('hidden.bs.modal', () =>
        {
            this.limpiar_estado_edicion();
        });
    },

    methods:
    {
        limpiarCupon(cuponRaw)
        {
            if(!cuponRaw) return "";
            try
            {
                const json = JSON.parse(cuponRaw);
                return json.CUPON || "";
            }
            catch (e)
            {
                return "";
            }
        },

        limpiar_estado_edicion: function()
        {
            this.id_supervisor = 0;
            this.alumnosAEditar = [];
            this.alumnosEdit = [];
            this.select_all_edit = false;
            this.filtro_alumnos = "";
            this.filtro_cupon = null;
            this.filtro_estado_publico = null;
            this.filtro_sexo = null;
        },

        limpiar_filtros: function()
        {
            this.filtro = "";
            this.filtro_estado = 1;
            this.filtro_instituto = null;
            this.convertible = null;
            this.ejecutar_busqueda();
        },

        limpiar_filtros_alumnos: function()
        {
            this.filtro_alumnos = "";
            this.filtro_cupon = null;
            this.filtro_estado_publico = null;
            this.filtro_sexo = null;
            this.convertible = null;
            this.ejecutar_busqueda_alumnos();
        },

        cambiar_cantidad_registros: function()
        {
            this.resultados_por_pagina = this.cantidad_registros_elegida;
            this.pagina_actual = 1;
            this.get_all_supervisores();
        },

        cambiar_cantidad_registros_alumnos: function()
        {
            this.resultados_por_pagina_alumnos = this.cantidad_registros_elegida_alumnos;
            this.pagina_actual_alumnos = 1;
            this.get_all_editarsupervisor();
        },

        ejecutar_busqueda: function()
        {
            this.pagina_actual = 1;
            this.get_all_supervisores();
        },

        ejecutar_busqueda_alumnos: function()
        {
            this.pagina_actual_alumnos = 1;
            this.get_all_editarsupervisor();
        },

        mover_pagina: function(_p)
        {
            if(_p < 1 || _p > this.total_de_paginas)
            {
                return;
            }
            this.pagina_actual = _p;
            this.get_all_supervisores();
        },

        mover_pagina_alumnos: function(_p)
        {
            if(_p < 1 || _p > this.total_de_paginas_alumnos)
            {
                return;
            }
            this.pagina_actual_alumnos = _p;
            this.get_all_editarsupervisor();
        },

        cargar_valores_unicos: function()
        {
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/elearning/alumnos/')
                .then(response =>
                {
                    if(response.data && response.data.response === "success")
                    {
                        let alumnos = response.data.data.lista_alumnos || [];
                        let estados_unicos = [...new Set(alumnos.map(a => a.ESTADO).filter(Boolean))];
                        th.estadosMexico = estados_unicos.sort();
                        let sexos_unicos = [...new Set(alumnos.map(a => a.SEXO).filter(Boolean))];
                        th.sexo = sexos_unicos.sort();
                        let cupones_unicos = [...new Set(
                            alumnos.map(a =>
                            {
                                if(!a.CUPON) return null;
                                try
                                {
                                    const json = JSON.parse(a.CUPON);
                                    return json.CUPON || null;
                                }
                                catch (e)
                                {
                                    return a.CUPON;
                                }
                            }).filter(Boolean)
                        )];
                        th.cupon = cupones_unicos.sort();
                    }
                })
                .catch(error =>
                {
                    console.error('Error al cargar valores únicos:', error);
                });
        },

        cargar_institutos: function(supervisores)
        {
            let th = this;
            if(!Array.isArray(supervisores)) return;
            let institutos_unicos = [
                ...new Set(
                    supervisores
                    .map(s => s.INSTITUTO)
                    .filter(Boolean)
                )
            ];
            th.institutos_disponibles = institutos_unicos.sort();
        },

        get_all_supervisores: async function()
        {
            let th = this;
            th.isLoading = true;
            let params = {
                page: th.pagina_actual,
                pageSize: th.resultados_por_pagina
            };
            if(th.filtro && th.filtro.length >= th.minCharsToSearch)
            {
                params.query = th.filtro;
            }
            if(th.filtro_estado !== null)
            {
                params.estado = th.filtro_estado;
            }
            if(th.filtro_instituto)
            {
                params.instituto = th.filtro_instituto;
            }
            if(th.convertible !== null)
            {
                params.convertible = th.convertible;
            }
            const response = await axios.get(GLOBAL_APISERVER + '/private/elearning/supervisores/', { params: params }).catch(() => (
            {
                data: null
            }));
            if(!response || !response.data)
            {
                th.supervisores = [];
                th.total_de_resultados = 0;
                th.total_de_paginas = 0;
                th.isLoading = false;
                return;
            }
            if(response.data.response !== "success")
            {
                th.supervisores = [];
                th.total_de_resultados = 0;
                th.total_de_paginas = 0;
                th.isLoading = false;
                return;
            }
            const data = response.data.data;
            th.supervisores = data.lista_supervisores || [];
            th.cargar_institutos(th.supervisores);
            th.total_de_resultados = data.total_supervisores || 0;
            th.total_de_paginas = Math.ceil(
                th.total_de_resultados / th.resultados_por_pagina
            );
            th.isLoading = false;
        },

        get_all_editarsupervisor: async function()
        {
            let th = this;
            th.isLoadingAlumnos = true;
            th.cargar_valores_unicos();
            let params = {
                page: th.pagina_actual_alumnos,
                pageSize: th.resultados_por_pagina_alumnos,
            };
            if(th.filtro_alumnos && th.filtro_alumnos.length >= th.minCharsToSearchAlumnos)
            {
                params.query = th.filtro_alumnos;
            }
            if(th.filtro_cupon)
            {
                params.cupon = th.filtro_cupon;
            }
            if(th.filtro_estado_publico)
            {
                params.estado_publico = th.filtro_estado_publico;
            }
            if(th.filtro_sexo)
            {
                params.sexo = th.filtro_sexo;
            }
            if(th.convertible !== null)
            {
                params.convertible = th.convertible;
            }
            const response = await axios.get(GLOBAL_APISERVER + '/private/elearning/alumnos/', { params }).catch(() => (
            {
                data: null
            }));
            if(!response || !response.data)
            {
                th.alumnosEdit = [];
                th.total_de_resultados_alumnos = 0;
                th.total_de_paginas_alumnos = 0;
                th.isLoadingAlumnos = false;
                return;
            }
            if(response.data.response !== "success")
            {
                th.alumnosEdit = [];
                th.total_de_resultados_alumnos = 0;
                th.total_de_paginas_alumnos = 0;
                th.isLoadingAlumnos = false;
                return;
            }
            const data = response.data.data;
            const lista = data.lista_alumnos || [];
            const total = data.total_alumnos || 0;
            th.alumnosEdit = lista.map(a => (
            {
                ...a,
                checked: th.alumnosAEditar.includes(parseInt(a.ID))
            }));
            if(lista.length > 0)
            {
                const todos_seleccionados = lista.every(alumno =>
                    th.alumnosAEditar.includes(parseInt(alumno.ID))
                );
                th.select_all_edit = todos_seleccionados;
            }
            else
            {
                th.select_all_edit = false;
            }
            th.total_de_resultados_alumnos = total;
            th.total_de_paginas_alumnos = Math.ceil(
                total / th.resultados_por_pagina_alumnos
            );
            th.isLoadingAlumnos = false;
        },

        toggle_alumno_edit: function(alumno)
        {
            const id = parseInt(alumno.ID);
            const index = this.alumnosAEditar.indexOf(id);
            if(index > -1)
            {
                this.alumnosAEditar.splice(index, 1);
                alumno.checked = false;
            }
            else
            {
                this.alumnosAEditar.push(id);
                alumno.checked = true;
            }
        },

        toggle_select_all_edit: function()
        {
            if(this.select_all_edit)
            {
                const alumnos_visible_ids = this.alumnosEdit.map(a => parseInt(a.ID));
                alumnos_visible_ids.forEach(id =>
                {
                    if(!this.alumnosAEditar.includes(id))
                    {
                        this.alumnosAEditar.push(id);
                    }
                });
                this.alumnosEdit.forEach(alumno =>
                {
                    alumno.checked = true;
                });
            }
            else
            {
                const alumnos_visible_ids = this.alumnosEdit.map(a => parseInt(a.ID));
                this.alumnosAEditar = this.alumnosAEditar.filter(id =>
                    !alumnos_visible_ids.includes(id)
                );
                this.alumnosEdit.forEach(alumno =>
                {
                    alumno.checked = false;
                });
            }
        },

        baja_supervisor: function(id_supervisor)
        {
            let th = this;
            Swal.fire(
            {
                title: "¿Eliminar supervisor?",
                text: "El supervisor será marcado como inactivo.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) =>
            {
                if(!result.isConfirmed)
                    return;
                axios.put(GLOBAL_APISERVER + "/private/elearning/supervisores/baja/", { ID_SUPERVISOR: id_supervisor })
                    .then((res) =>
                    {
                        if(res.data.response === "success")
                        {
                            Swal.fire("Listo", res.data.message, "success");
                            th.get_all_supervisores();
                            return;
                        }
                        Swal.fire("Error", res.data.message, "error");
                    });
            });
        },

        editar_supervisor: async function(id)
        {
            let th = this;
            th.isLoadingAlumnos = true;
            th.id_supervisor = id;
            th.modo_supervisor = "editar";
            th.alumnosAEditar = [];
            th.select_all_edit = false;
            try
            {
                let response_alumnos_supervisor = await axios.get(GLOBAL_APISERVER + '/private/elearning/supervisor/alumnos/?ID_SUPERVISOR=' + id);
                if(response_alumnos_supervisor.data.response === "success")
                {
                    let alumnos_supervisor = response_alumnos_supervisor.data.data || [];
                    th.alumnosAEditar = alumnos_supervisor.map(a =>
                        parseInt(a.ID_USUARIO || a.ID)
                    );
                }
                else
                {
                    th.throw_alert("error", "Error", "No se pudieron cargar los datos del supervisor");
                }
                await th.get_all_editarsupervisor();
                $("#modalEditarAlumnosASupervisor").modal("show");
                th.isLoadingAlumnos = false;
            }
            catch (err)
            {
                console.error('Error al cargar datos:', err);
                th.isLoadingAlumnos = false;
                th.throw_alert("error", "Error", "No se pudieron cargar los datos del supervisor");
            }
        },

        asignar_alumno: function()
        {
            let th = this;
            const alumnos_visibles_ids = th.alumnosEdit.map(a => parseInt(a.ID));
            alumnos_visibles_ids.forEach(id =>
            {
                if(!th.alumnosAEditar.includes(id))
                {
                    th.alumnosAEditar.push(id);
                }
            });
            th.alumnosEdit.forEach(alumno =>
            {
                alumno.checked = true;
            });
            th.select_all_edit = true;
        },

        eliminar_alumno: function()
        {
            let th = this;
            const alumnos_visibles_ids = th.alumnosEdit.map(a => parseInt(a.ID));
            th.alumnosAEditar = th.alumnosAEditar.filter(id =>
                !alumnos_visibles_ids.includes(id)
            );
            th.alumnosEdit.forEach(alumno =>
            {
                alumno.checked = false;
            });
            th.select_all_edit = false;
        },

        show_alumnos: function()
        {
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/elearning/alumnos/', { params: { page: th.pagina_actual || 1, pageSize: th.resultados_por_pagina || 25, query: th.busqueda || "", sexo: th.filtro_sexo || "", estado_publico: th.filtro_estado || "", cupon: th.filtro_cupon || "" } })
                .then(response =>
                {
                    if(!response.data || response.data.response !== "success")
                    {
                        console.warn("Respuesta inesperada", response.data);
                        return;
                    }
                    const data = response.data;
                    const alumnos = data.lista_alumnos || [];
                    th.total_de_resultados = data.total_alumnos || 0;
                    th.alumnos = alumnos;
                    alumnos.forEach(a =>
                    {
                        if(a.FECHA_CREACION)
                        {
                            a.FECHA_CREACION = a.FECHA_CREACION.substr(0, 10)
                                .split('-')
                                .reverse()
                                .join('/');
                        }
                        if(a.FECHA_NACIMIENTO)
                        {
                            a.FECHA_NACIMIENTO = a.FECHA_NACIMIENTO.substr(0, 10);
                        }
                    });
                    if(th.tableAlumnos && $.fn.dataTable.isDataTable('#datatable-alumnos'))
                    {
                        th.tableAlumnos.clear();
                        th.tableAlumnos.rows.add(alumnos);
                        th.tableAlumnos.draw();
                    }
                    else
                    {
                        th.tableAlumnos = $('#datatable-alumnos').DataTable(
                        {
                            responsive: true,
                            data: alumnos,
                            columns: [
                            {
                                data: null,
                                render: (data, type, full) => `
                                    <input class="form-check-input m-0 addAlumno"
                                           type="checkbox" data-key="${full.ID}">
                                `
                            },
                            {
                                data: null,
                                render: (data, type, full) =>
                                {
                                    const nombre = `${full.NOMBRE} ${full.APELLIDOS || ""}`;
                                    return `<a>${nombre}</a>`;
                                }
                            },
                            {
                                data: 'EMAIL'
                            },
                            {
                                data: 'TELÉFONO'
                            },
                            {
                                data: 'INSTITUTO'
                            },
                            {
                                data: 'GRADO_ESTUDIOS'
                            },
                            {
                                data: 'ESTADO'
                            },
                            {
                                data: 'FECHA_NACIMIENTO'
                            },
                            {
                                data: 'SEXO'
                            }],
                            buttons: [
                                'print', 'copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5'
                            ],
                            language:
                            {
                                processing: "Procesando...",
                                search: "Buscar",
                                lengthMenu: "Mostrar _MENU_ registros",
                                info: "Mostrando _TOTAL_ registros (Página _PAGE_ de _PAGES_)",
                                infoEmpty: "No se encontraron alumnos",
                                infoFiltered: "(Filtrado de _MAX_ registros totales)",
                                loadingRecords: "Cargando...",
                                zeroRecords: "No se encontraron resultados",
                                emptyTable: "Aún no hay datos",
                            }
                        });
                        $('#export_print').off().on('click', () => th.tableAlumnos.button(0).trigger());
                        $('#export_copy').off().on('click', () => th.tableAlumnos.button(1).trigger());
                        $('#export_excel').off().on('click', () => th.tableAlumnos.button(2).trigger());
                        $('#export_csv').off().on('click', () => th.tableAlumnos.button(3).trigger());
                        $('#export_pdf').off().on('click', () => th.tableAlumnos.button(4).trigger());
                    }
                    setTimeout(() =>
                    {
                        $('#datatable-alumnos').off('click', '.addAlumno').on('click', '.addAlumno', function()
                        {
                            let id = $(this).data("key");
                            if(th.alumnosSupervisor.includes(id))
                            {
                                const index = th.alumnosSupervisor.indexOf(id);
                                if(index > -1)
                                {
                                    th.alumnosSupervisor.splice(index, 1);
                                }
                            }
                            else
                            {
                                th.alumnosSupervisor.push(id);
                            }
                            th.supervisor_datos.ALUMNOS = th.alumnosSupervisor;
                        });
                    }, 50);
                });
        },

        edit_supervisor: function()
        {
            let th = this;
            this.modo_supervisor = "editar";
            if(!th.id_supervisor || th.id_supervisor == 0 || isNaN(parseInt(th.id_supervisor)))
            {
                th.throw_alert("error", "Error", "ID de supervisor no válido");
                return;
            }

            if(!th.alumnosAEditar || !Array.isArray(th.alumnosAEditar))
            {
                th.throw_alert("error", "Error en los datos", "Los alumnos deben ser un array válido");
                return;
            }

            const alumnos_validos = th.alumnosAEditar.filter(id => id && !isNaN(parseInt(id))).map(id => String(id));
            
            let datos = {
                ID_SUPERVISOR: parseInt(th.id_supervisor),
                ALUMNOS: alumnos_validos
            };

            axios.put(`${GLOBAL_APISERVER}/private/elearning/supervisor/alumnos/`, datos)
                .then((response) =>
                {
                    if(!response || !response.data)
                    {
                        th.throw_alert("error", "Error", "No se recibió respuesta del servidor");
                        return;
                    }

                    if(response.data.response === "success")
                    {
                        th.throw_alert(
                            "success",
                            "¡Éxito!",
                            response.data.message || "Alumnos actualizados correctamente"
                        );
                        th.limpiar_estado_edicion();
                        th.id_supervisor = 0;
                        th.alumnosAEditar = [];
                        $("#modalEditarAlumnosASupervisor").modal("hide");
                        th.get_all_supervisores();
                        return;
                    }

                    const mensaje_error = response.data.error || response.data.message || "Error desconocido";
                    th.throw_alert("error", "¡Error!", mensaje_error);
                })
                .catch((error) =>
                {
                    const mensaje_error = error?.response?.data?.error || error?.response?.data?.message || "No se pudo actualizar la asignación de alumnos";
                    th.throw_alert("error", "Error", mensaje_error);
                });
        },

        validar_telefono: function()
        {
            if(this.supervisor_datos.TELEFONO)
            {
                this.supervisor_datos.TELEFONO = this.supervisor_datos.TELEFONO.replace(/\D/g, '');
            }
        },

        validar_datos_supervisor: function()
        {
            this.modo_supervisor = "nuevo";
            if(this.usuario_existe)
            {
                this.throw_alert('error', 'Usuario duplicado', 'El nombre de usuario ya existe. Por favor, usa una de las sugerencias disponibles o modifica el nombre y apellidos.');
                return;
            }

            const telefono_limpio = this.supervisor_datos.TELEFONO ? this.supervisor_datos.TELEFONO.replace(/\D/g, '') : '';
            if(telefono_limpio.length !== 10)
            {
                this.throw_alert('error', 'Teléfono inválido', 'El teléfono debe tener exactamente 10 números');
                return;
            }

            if(this.supervisor_datos.NOMBRE != "" && this.supervisor_datos.APELLIDOS != "" && telefono_limpio != "" && this.supervisor_datos.INSTITUTO != "" && this.supervisor_datos.CORREO != "")
            {
                this.supervisor_datos.TELEFONO = telefono_limpio;
                $("#modalNuevoSupervisor").modal("hide");
                $("#modalEditarAlumnosASupervisor").modal("show");
                this.get_all_editarsupervisor();
            }
            else
            {
                this.throw_alert('error', 'Datos incompletos', 'Revisa la información ingresada y intentalo de nuevo');
            }
        },

        submit_supervisor: function()
        {
            if(!this.alumnosAEditar || this.alumnosAEditar.length === 0)
            {
                this.throw_alert("error", "Alumnos requeridos", "Debes asignar al menos un alumno al supervisor antes de continuar");
                return;
            }

            if(!Array.isArray(this.alumnosAEditar))
            {
                this.throw_alert("error", "Error en los datos", "Los alumnos deben ser un array válido");
                return;
            }

            const alumnos_validos = this.alumnosAEditar.filter(id => id && !isNaN(parseInt(id)));
            if(alumnos_validos.length === 0)
            {
                this.throw_alert("error", "Alumnos inválidos", "Los IDs de alumnos no son válidos");
                return;
            }

            axios.get(GLOBAL_APISERVER + "/private/website/instancia_by_name/?NOMBRE=" + this.nombreInstancia)
                .then((response) =>
                {
                    if(!response || !response.data || response.data.response !== "success")
                    {
                        this.throw_alert("error", "Error al obtener la instancia", "Contacta con un administrador");
                        return Promise.reject(new Error("Error al obtener instancia"));
                    }
                    this.supervisor_datos.INSTANCIA = response.data.data[0].ID;
                    return axios.post(`${GLOBAL_APISERVER}/private/elearning/insertar/supervisor/`, this.supervisor_datos);
                })
                .then((resultado) =>
                {
                    if(!resultado || !resultado.data || resultado.data.response !== "success")
                    {
                        const mensaje = resultado?.data?.message || resultado?.data?.title || "No se pudo crear el supervisor";
                        this.throw_alert("error", "Error al crear supervisor", mensaje);
                        return Promise.reject(new Error("Error al crear supervisor"));
                    }

                    const data_response = resultado.data.data || {};
                    const ID_SUPERVISOR = data_response.id_supervisor || data_response.ID || data_response.inserted?.id_supervisor;
                    
                    if(!ID_SUPERVISOR || isNaN(parseInt(ID_SUPERVISOR)))
                    {
                        const respuesta_debug = JSON.stringify(resultado.data, null, 2);
                        this.throw_alert("error", "Error en la respuesta", "No se recibió un ID de supervisor válido. Verifica la consola para más detalles.");
                        return Promise.reject(new Error("ID de supervisor inválido: " + respuesta_debug));
                    }

                    const id_supervisor_int = parseInt(ID_SUPERVISOR);
                    const alumnos_para_enviar = alumnos_validos.map(id => {
                        const id_int = parseInt(id);
                        if(isNaN(id_int) || id_int <= 0)
                        {
                            return null;
                        }
                        return id_int;
                    }).filter(id => id !== null && id > 0);

                    if(alumnos_para_enviar.length === 0)
                    {
                        this.throw_alert("error", "Error en los datos", "No se pudieron validar los IDs de los alumnos. Asegúrate de haber seleccionado alumnos válidos.");
                        return Promise.reject(new Error("IDs de alumnos inválidos"));
                    }

                    const payload = {
                        ID_SUPERVISOR: id_supervisor_int,
                        ALUMNOS: alumnos_para_enviar
                    };

                    return axios.put(`${GLOBAL_APISERVER}/private/elearning/supervisor/alumnos/`, payload);
                })
                .then((resultado_asignacion) =>
                {
                    if(!resultado_asignacion || !resultado_asignacion.data || resultado_asignacion.data.response !== "success")
                    {
                        const mensaje = resultado_asignacion?.data?.error || resultado_asignacion?.data?.message || "No se pudieron asignar los alumnos";
                        this.throw_alert("error", "Error al asignar alumnos", mensaje);
                        return Promise.reject(new Error("Error al asignar alumnos"));
                    }

                    this.throw_alert(
                        "success",
                        "Supervisor registrado",
                        "El supervisor y los alumnos fueron asignados exitosamente"
                    );
                    this.supervisor_datos = {
                        NOMBRE: "",
                        APELLIDOS: "",
                        TELEFONO: "",
                        INSTITUTO: "",
                        CORREO: ""
                    };
                    this.alumnosAEditar = [];
                    this.usuario_existe = false;
                    this.sugerencias_usuario = [];
                    $("#modalEditarAlumnosASupervisor").modal("hide");
                    $("#modalNuevoSupervisor").modal("hide");
                    this.actualiza_tabla();
                })
                .catch((error) =>
                {
                    if(error.message && (error.message.includes("Error al obtener instancia") || error.message.includes("Error al crear supervisor") || error.message.includes("Error al asignar alumnos")))
                    {
                        return;
                    }
                    const mensaje_error = error?.response?.data?.error || error?.response?.data?.message || "No se pudo completar la operación";
                    this.throw_alert("error", "Ha ocurrido un error", mensaje_error);
                });
        },

        throw_alert: function(type, title, text)
        {
            Swal.fire(
            {
                icon: type,
                title: title,
                html: text
            });
        },

        actualiza_tabla: function()
        {
            this.get_all_supervisores();
            if($("#modalEditarAlumnosASupervisor").hasClass("show"))
            {
                this.get_all_editarsupervisor();
            }
        },

        validar_usuario_tiempo_real: async function()
        {
            if(!this.supervisor_datos.NOMBRE || !this.supervisor_datos.APELLIDOS)
            {
                this.usuario_existe = false;
                this.sugerencias_usuario = [];
                return;
            }

            this.validando_usuario = true;
            const nombre = this.supervisor_datos.NOMBRE.trim();
            const apellidos = this.supervisor_datos.APELLIDOS.trim();

            if(nombre.length < 2 || apellidos.length < 2)
            {
                this.validando_usuario = false;
                return;
            }

            const response = await axios.get(GLOBAL_APISERVER + '/private/elearning/validar/usuario/', {
                params: {
                    nombre: nombre,
                    apellidos: apellidos
                }
            }).catch(() => ({ data: null }));

            this.validando_usuario = false;

            if(!response || !response.data || response.data.response !== "success")
            {
                this.usuario_existe = false;
                this.sugerencias_usuario = [];
                return;
            }

            this.usuario_existe = response.data.existe || false;
            this.sugerencias_usuario = response.data.sugerencias || [];
        },

        usar_sugerencia: function(sugerencia)
        {
            const partes = sugerencia.split(" ");
            if(partes.length >= 2)
            {
                const apellidos_parte = partes.slice(1).join(" ");
                this.supervisor_datos.NOMBRE = partes[0];
                this.supervisor_datos.APELLIDOS = apellidos_parte;
            }
        }
    }
});
