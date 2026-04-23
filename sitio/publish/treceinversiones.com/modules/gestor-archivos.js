axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {        
        proyectos: [],
        usuario: { },
        proyecto: "",
        archivos: [],
        loanding: false,
        table: "",
        proyecto_sesion: null
    },
    mounted: async function() {
        if(id) {
            this.usuario.ID = id;
            if(id_proyecto) {
                this.proyecto_sesion = id_proyecto;
            }
            await this.obtener_proyectos();
            await this.obtener_archivos();
            await this.crear_tabla();
        }
    },
    methods: {
        obtener_proyectos: async function() {
            try {
                let params = {
                    user: this.usuario.ID
                }                
                let response = await axios.get(`${global_apiserver}/public/crowfounding/proyectos_by_user/`, { params });
                let { data: proyectos = [] } = response.data;
                this.proyectos = proyectos;
                if (this.proyecto_sesion) {
                    this.proyecto = this.proyecto_sesion;
                }
            } catch (error) {
                console.log(error);
            }
        },
        obtener_archivos: async function() {
            try {
                let params = {
                    proyecto: this.proyecto,
                    inversionista: this.usuario.ID
                }
                this.loanding = true;
                let response = await axios.get(`${global_apiserver}/public/crowfounding/proyecto/archivos/`, { params });
                let { data: archivos = [] } = response.data;
                this.archivos = archivos;
                this.loanding = false;
            } catch (error) {
                console.log(error);
            }
        },
        crear_tabla: function () {
            this.table = $('#datatable-archivos').DataTable({
                responsive: true,
                searching: false,
                lengthChange: false,
                data: this.archivos,
                columns: 
                [
                    {data: 'FECHA_CREACION'},
                    {data: 'NOMBRE_PROYECTO'},
                    {data: 'TITULO'},
                    {data: 'INVERSIONISTA'},
                    {data: 'ARCHIVO', render: function (data, type, row) {
                        if(data) return `
                            <a href="${repo}/${data}" target="_blank"> Ver/descargar archivo </a>
                        `;
                        return 'No hay archivo'
                    }},
                    {data: 'DESCRIPCION'},
                ],
                order: [0, "DESC"],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                    infoEmpty:      "No se encontraron ordenes",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No se encontraron registros",
                    aria: {
                        sortAscending:  ":orden ascendente",
                        sortDescending: ":orden descendente"
                    },
                    paginate: {
                        "previous": "Anterior",
                        "next": "Siguiente"
                    }
                },
            });
        },
        actualizar_tabla: async function () {
            await this.obtener_archivos();
            await this.table.clear();
            await this.table.rows.add(this.archivos);
            await this.table.draw();
        }
    },
});