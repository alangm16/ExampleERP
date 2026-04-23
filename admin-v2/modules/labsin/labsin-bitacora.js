axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSubheader = new Vue(
{
    el: '#vue-app-subheader',
    data:
    {
        total_de_resultados: 0,
        fecha_desde: '',
        fecha_hasta: '',
        tipo_accion: ''
    },
    methods:
    {
        exportar_bitacora: function()
        {
            app.exportar_bitacora();
        },

        aplicar_filtros: function()
        {
            app.aplicar_filtros();
        },

        limpiar_filtros: function()
        {
            app.limpiar_filtros();
        }
    }
});

var app = new Vue(
{
    el: '#vue-app',
    data:
    {
        bitacora: [],
        detalle_seleccionado: {
            ID_BITACORA: null,
            FECHA_ACCION: '',
            USUARIO: '',
            TIPO_ACCION: '',
            TABLA: '',
            ID_REGISTRO: null,
            IP_ADDRESS: '',
            DATOS_ANTERIORES: '',
            DATOS_NUEVOS: ''
        }
    },

    mounted: async function()
    {
        this.load_datos_ejemplo();
        this.initialize_tooltips();
    },

    methods:
    {
        load_datos_ejemplo: function()
        {
            this.bitacora = [
                {
                    ID_BITACORA: 1,
                    FECHA_ACCION: '2024-01-15 10:30:00',
                    USUARIO: 'admin@labsin.com',
                    TIPO_ACCION: 'INSERT',
                    TABLA: 'TBL_LABSIN_PRODUCTOS',
                    ID_REGISTRO: 1,
                    IP_ADDRESS: '192.168.1.100',
                    DATOS_ANTERIORES: 'null',
                    DATOS_NUEVOS: '{"SKU":"REA001","NOMBRE":"Ácido Sulfúrico 98%","ID_CATEGORIA":1}'
                },
                {
                    ID_BITACORA: 2,
                    FECHA_ACCION: '2024-01-15 11:15:00',
                    USUARIO: 'maria.garcia@labsin.com',
                    TIPO_ACCION: 'UPDATE',
                    TABLA: 'TBL_LABSIN_ALMACENES',
                    ID_REGISTRO: 2,
                    IP_ADDRESS: '192.168.1.101',
                    DATOS_ANTERIORES: '{"RESPONSABLE":"Juan Pérez"}',
                    DATOS_NUEVOS: '{"RESPONSABLE":"María García"}'
                },
                {
                    ID_BITACORA: 3,
                    FECHA_ACCION: '2024-01-15 14:20:00',
                    USUARIO: 'carlos.lopez@labsin.com',
                    TIPO_ACCION: 'DELETE',
                    TABLA: 'TBL_LABSIN_CATEGORIAS',
                    ID_REGISTRO: 5,
                    IP_ADDRESS: '192.168.1.102',
                    DATOS_ANTERIORES: '{"ID_CATEGORIA":5,"NOMBRE":"Equipos obsoletos"}',
                    DATOS_NUEVOS: 'null'
                },
                {
                    ID_BITACORA: 4,
                    FECHA_ACCION: '2024-01-16 09:45:00',
                    USUARIO: 'admin@labsin.com',
                    TIPO_ACCION: 'INSERT',
                    TABLA: 'TBL_LABSIN_PROVEEDORES',
                    ID_REGISTRO: 3,
                    IP_ADDRESS: '192.168.1.100',
                    DATOS_ANTERIORES: 'null',
                    DATOS_NUEVOS: '{"NOMBRE":"Química Avanzada S.A.","EMAIL":"ventas@quimica.com"}'
                },
                {
                    ID_BITACORA: 5,
                    FECHA_ACCION: '2024-01-16 16:30:00',
                    USUARIO: 'maria.garcia@labsin.com',
                    TIPO_ACCION: 'UPDATE',
                    TABLA: 'TBL_LABSIN_PRODUCTOS',
                    ID_REGISTRO: 2,
                    IP_ADDRESS: '192.168.1.101',
                    DATOS_ANTERIORES: '{"UNIDAD_MEDIDA":"unidades"}',
                    DATOS_NUEVOS: '{"UNIDAD_MEDIDA":"piezas"}'
                }
            ];

            appSubheader.total_de_resultados = this.bitacora.length;
        },

        initialize_tooltips: function()
        {
            $('[data-toggle="tooltip"]').tooltip();
        },

        aplicar_filtros: function()
        {
            let bitacora_filtrada = this.bitacora;

            if(appSubheader.fecha_desde)
            {
                bitacora_filtrada = bitacora_filtrada.filter(registro => 
                    registro.FECHA_ACCION >= appSubheader.fecha_desde + ' 00:00:00'
                );
            }

            if(appSubheader.fecha_hasta)
            {
                bitacora_filtrada = bitacora_filtrada.filter(registro => 
                    registro.FECHA_ACCION <= appSubheader.fecha_hasta + ' 23:59:59'
                );
            }

            if(appSubheader.tipo_accion)
            {
                bitacora_filtrada = bitacora_filtrada.filter(registro => 
                    registro.TIPO_ACCION === appSubheader.tipo_accion
                );
            }

            this.bitacora = bitacora_filtrada;
            appSubheader.total_de_resultados = this.bitacora.length;
            toastr.success('Filtros aplicados correctamente');
        },

        limpiar_filtros: function()
        {
            appSubheader.fecha_desde = '';
            appSubheader.fecha_hasta = '';
            appSubheader.tipo_accion = '';
            this.load_datos_ejemplo();
            toastr.info('Filtros limpiados');
        },

        ver_detalles: function(id_bitacora)
        {
            const registro = this.bitacora.find(b => b.ID_BITACORA == id_bitacora);
            if(registro)
            {
                this.detalle_seleccionado = {
                    ID_BITACORA: registro.ID_BITACORA,
                    FECHA_ACCION: registro.FECHA_ACCION,
                    USUARIO: registro.USUARIO,
                    TIPO_ACCION: registro.TIPO_ACCION,
                    TABLA: registro.TABLA,
                    ID_REGISTRO: registro.ID_REGISTRO,
                    IP_ADDRESS: registro.IP_ADDRESS,
                    DATOS_ANTERIORES: registro.DATOS_ANTERIORES,
                    DATOS_NUEVOS: registro.DATOS_NUEVOS
                };
                $('#vue-modal-detalles').modal('show');
            }
        },

        exportar_bitacora: function()
        {
            Swal.fire(
            {
                title: "¿Exportar bitácora?",
                text: "Se descargará un archivo Excel con todos los registros",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Sí, exportar",
                cancelButtonText: "Cancelar"
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    toastr.success('En breve se descargará el archivo Excel');
                    this.$nextTick(() =>
                    {
                        let tabla_bitacora = document.getElementById("datatable-bitacora");
                        TableToExcel.convert(tabla_bitacora,
                        {
                            name: "Bitacora_LabSin_" + new Date().toISOString().split('T')[0] + ".xlsx",
                            sheet:
                            {
                                name: 'Bitácora',
                            },
                        });
                    });
                }
            });
        }
    }
}); 