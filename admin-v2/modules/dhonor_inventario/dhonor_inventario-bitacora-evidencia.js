axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

function bloquear_elemento(_obj, _overlayColor, _opacity, _state, _message)
{
    let block_options = {};
    if(_overlayColor)
        block_options.overlayColor = _overlayColor;
    if(_opacity)
        block_options.opacity = _opacity;
    if(_state)
        block_options.state = _state;
    if(_message)
        block_options.message = _message;

    KTApp.block(_obj, block_options);
}

function desbloquear_elemento(_obj)
{
    KTApp.unblock(_obj);
}

// Componente de búsqueda simplificado
var appSearch = new Vue(
{
    el: '#vue-search-merma',
    data: 
    {
        busqueda: "",
        fecha_inicial: null,
        fecha_final: null,
        total_de_resultados: ""
    },
    methods: 
    {
        buscar: async function () 
        {
            bloquear_elemento('body', '#000000', 0.7, null, null);
            appMerma.ir_inicio();
            appMerma.get_total_resultados();
            appMerma.filtra_movimiento();
            desbloquear_elemento('body');
        },
        limpiar_filtros: async function () 
        {
            this.busqueda = "";
            this.fecha_inicial = null;
            this.fecha_final = null;
            bloquear_elemento('body', '#000000', 0.7, null, null);
            appMerma.ir_inicio();
            appMerma.get_total_resultados();
            appMerma.filtra_movimiento();
            desbloquear_elemento('body');
        },
        exportar_excel: function() 
        {
            appMerma.exportar_excel();
        }
    }
});

// Componente modal corregido
var appModalDetalles = new Vue(
{
    el: '#modalDetalles',
    data: 
    {
        EXISTENCIA_ANTERIOR: "",
        EXISTENCIA_NUEVA: "",
        SKU: "",    
        FECHA_MOVIMIENTO: "",
        NOMBRE_USUARIO_MOVIMIENTO: "",
        NOMBRE_PRODUCTO: "",
        NOMBRE_ALMACEN: "",
        COMENTARIOS: '',
        RESUMEN: '',
        EVIDENCIAS: [],
        loading: false
    },
    methods: {
        cargar_detalles: async function(_detalles)
        {
            this.EXISTENCIA_ANTERIOR = _detalles.EXISTENCIA_ANTERIOR;
            this.EXISTENCIA_NUEVA = _detalles.EXISTENCIA_NUEVA;
            this.SKU = _detalles.SKU_PRODUCTO;
            this.NOMBRE_PRODUCTO = _detalles.NOMBRE_PRODUCTO;
            this.NOMBRE_ALMACEN = _detalles.NOMBRE_ALMACEN;
            this.NOMBRE_USUARIO_MOVIMIENTO = _detalles.NOMBRE_USUARIO_MOVIMIENTO;
            this.FECHA_MOVIMIENTO = _detalles.FECHA_MOVIMIENTO;
            this.COMENTARIOS = _detalles.COMENTARIOS || 'Sin comentarios';
            this.RESUMEN = _detalles.RESUMEN || 'Sin resumen';
            this.EVIDENCIAS = [];
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/inventario/bitacora/evidencias_movimiento/', 
                {
                    params: 
                    {
                        id_movimiento: _detalles.ID,
                    }
                });

            this.EVIDENCIAS = response.data.data;
        },
        limpiar_datos: function() 
        {
            this.COMENTARIOS = '';
            this.RESUMEN = '';
            this.EVIDENCIAS = [];
        },
        ver_archivo: function (_nombre_evidencia, _nombre_repositorio) 
        {
            if(_nombre_repositorio.endsWith('.pdf'))
            {
                if(_nombre_evidencia && _nombre_repositorio)
                {
                    let url = this.ruta_archivo(_nombre_evidencia, _nombre_repositorio);
                    $('#archivo-title').html("Archivo " + _nombre_evidencia);
                    $('#bodyModal').html(`
                        <object id="pdfViewer" data="${url}" type="application/pdf" width="100%" height="100%" style="min-height: 500px;">
                            <p><a href="${url}">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa</a></p>
                        </object>
                    `);
                    function resetPDFScroll() 
                    {
                        const pdfViewer = document.getElementById("pdfViewer");
                        if (pdfViewer) 
                        {
                            pdfViewer.scrollTop = 0;
                        }
                    }
                  
                    $('#visor_archivos').on('shown.bs.modal', resetPDFScroll);
                    $('#visor_archivos').modal('show');
                }
            }

            if(_nombre_repositorio.endsWith('.jpg') || _nombre_repositorio.endsWith('.jpeg') || _nombre_repositorio.endsWith('.png') || _nombre_repositorio.endsWith('.gif'))
            {
                if(_nombre_evidencia && _nombre_repositorio)
                {
                    let url = this.ruta_archivo(_nombre_evidencia, _nombre_repositorio);
                    $('#archivo-title').html("Archivo " + _nombre_evidencia);
                    $('#bodyModal').html(`
                        <img src="${url}" style="width: 100%; height: 100%; object-fit: contain;" />
                    `);

                    $('#visor_archivos').modal('show');
                }
            }
        },

        descargar_archivo: function (_nombre_evidencia, _nombre_repositorio) 
        {
            if(_nombre_evidencia && _nombre_repositorio)
            {
                let url = this.ruta_archivo(_nombre_evidencia, _nombre_repositorio);
                const fileToDownload = document.createElement("a");
                fileToDownload.href = url;
                fileToDownload.download = `Archivo - ${_nombre_evidencia}`;
                document.body.appendChild(fileToDownload);
                fileToDownload.click();
                document.body.removeChild(fileToDownload);
            }
        },
        ruta_archivo: function (_nombre_evidencia, _nombre_repositorio) 
        {
            if(_nombre_evidencia && _nombre_repositorio)
            {
                let url = GLOBAL_REPOSERVER + "/dhonor/inventario-generales/" + _nombre_repositorio;
                return url;
            }
        }
    },
    mounted() {
        $('#modalDetalles').on('hidden.bs.modal', () => 
        {
            this.limpiar_datos();
        });
    }
});

// Componente principal simplificado
var appMerma = new Vue(
{
    el: '#vue-content-merma',
    data: 
    {
        movimientos: [],
        total_de_paginas: null,
        total_de_registros: 0,
        pagina_actual: 1,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 50,
    },
    mounted: function () 
    {
        this.$nextTick(function () 
        {
            this.get_total_resultados();
            this.filtra_movimiento();
        });
    },
    methods: {
        get_total_resultados: async function () 
        {
            try 
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/inventario/all_movimiento/', {
                    params: 
                    {
                        busqueda: appSearch.busqueda,
                        tipo_movimiento: 'SALIDA',
                        motivo_movimiento: 'MERMA',
                        fecha_inicial: appSearch.fecha_inicial,
                        fecha_final: appSearch.fecha_final
                    }
                });
                this.total_de_registros = parseInt(response.data.NUM_INVENTARIO);
                appSearch.total_de_resultados = this.total_de_registros;
                this.total_de_paginas = this.cantidad_registros_elegida ? 
                Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
            } catch (error) 
            {
            }
        },
        filtra_movimiento: async function () 
        {
            try 
            {
                bloquear_elemento('body', '#000000', 0.7, null, null);
                
                let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/inventario/all_movimiento/', {
                    params: 
                    {
                        busqueda: appSearch.busqueda,
                        tipo_movimiento: 'SALIDA',
                        motivo_movimiento: 'MERMA',
                        fecha_inicial: appSearch.fecha_inicial,
                        fecha_final: appSearch.fecha_final,
                        pagina: this.pagina_actual,
                        registros_pagina: this.cantidad_registros_elegida,
                        include_evidencias: 1
                    }
                });

                this.movimientos = response.data.data || [];
                this.total_de_paginas = this.cantidad_registros_elegida ? 
                    Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
                
                desbloquear_elemento('body');
            }
            catch (error)
            {
                this.movimientos = [];
                desbloquear_elemento('body');
            }
        },
        ir_inicio: async function () 
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },
        mover_pagina: async function (_p) 
        {
            bloquear_elemento('body', '#000000', 0.7, null, null);
            this.pagina_actual = _p;
            await this.filtra_movimiento();
            desbloquear_elemento('body');
        },
        cambiar_cantidad_registros: async function () 
        {
            bloquear_elemento('body', '#000000', 0.7, null, null);
            this.ir_inicio();
            await this.filtra_movimiento();
            desbloquear_elemento('body');
        },
        mostrar_detalles: async function(m) 
        {
            try 
            {
                bloquear_elemento('body', '#000000', 0.7, null, null);
                await appModalDetalles.cargar_detalles(m);
                $('#modalDetalles').modal('show');
                desbloquear_elemento('body');
            }
            catch (error)
            {
                desbloquear_elemento('body');
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudieron cargar los detalles del movimiento'
                });
            }
        },
        exportar_excel: function() 
        {
            if(this.movimientos.length === 0) 
            {
                Swal.fire(
                {
                    title: "No hay datos para exportar",
                    html: "No se encontraron movimientos de merma con los filtros aplicados.",
                    icon: "warning",
                    confirmButtonText: "OK"
                });
                return;
            }
            
            let mensaje_filtros = `Se exportarán <strong>${this.movimientos.length} registros</strong>`;
            let filtros_aplicados = [];
            
            if(appSearch.busqueda) 
            {
                filtros_aplicados.push(`Búsqueda: "${appSearch.busqueda}"`);
            }
            
            if(appSearch.fecha_inicial && appSearch.fecha_final) 
            {
                filtros_aplicados.push(`Fechas: ${appSearch.fecha_inicial} al ${appSearch.fecha_final}`);
            }
            else if(appSearch.fecha_inicial) 
            {
                filtros_aplicados.push(`Fecha inicial: ${appSearch.fecha_inicial}`);
            }
            else if(appSearch.fecha_final) 
            {
                filtros_aplicados.push(`Fecha final: ${appSearch.fecha_final}`);
            }
            
            if(filtros_aplicados.length > 0) 
            {
                mensaje_filtros += `<br><br><strong>Filtros aplicados:</strong><br>` + filtros_aplicados.join('<br>');
            }
            else 
            {
                mensaje_filtros += `<br><br><em>Sin filtros aplicados (todos los registros de merma)</em>`;
            }
            
            Swal.fire(
            {
                title: "¿Exportar a Excel?",
                html: mensaje_filtros,
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Sí, exportar",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#3699FF",
                cancelButtonColor: "#6c757d"
            }).then((result) => 
            {
                if(result.isConfirmed) 
                {
                    const fecha_actual = new Date();
                    const dia = fecha_actual.getDate().toString().padStart(2, '0');
                    const mes = (fecha_actual.getMonth() + 1).toString().padStart(2, '0');
                    const anio = fecha_actual.getFullYear().toString().slice(-2);
                    
                    let nombre_archivo = "Reporte_Movimientos_Merma";
                    
                    if(appSearch.fecha_inicial && appSearch.fecha_final) 
                    {
                        nombre_archivo += `_${appSearch.fecha_inicial}_al_${appSearch.fecha_final}`;
                    }
                    
                    nombre_archivo += `_${dia}-${mes}-${anio}`;
                    
                    toastr.success("En breve se descargará el Excel del reporte");
                    
                    this.$nextTick(() => 
                    {
                        let tabla = document.getElementById("tabla-excel-movimientos-merma");
                        TableToExcel.convert(tabla, 
                        {
                            name: nombre_archivo + ".xlsx",
                            sheet: 
                            {
                                name: 'Movimientos Merma'
                            }
                        });
                    });
                }
            });
        }
    }
});