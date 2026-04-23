axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

// Instancia para el subheader
var appSubheader = new Vue({
    el: '#vue-app-subheader',
    data: {
        busqueda: '',
        total_de_resultados: 0
    },
    methods: {
        buscar_almacenes: function() {
            app.pagina_actual = 1;
            app.get_all_almacenes();
        },
        show_modal_insertar: function() {
            appModalAlmacen.limpiar_campos();
            appModalAlmacen.modo_edicion = false;
            $("#modal-titulo").text('Nuevo almacén');
            $("#vue-modal-insertar-editar").modal('show');
        }
    }
});

// Instancia para la tabla/listado
var app = new Vue({
    el: '#vue-app',
    data: {
        almacenes: [],
        pagina_actual: 1,
        registros_pagina: 50,
        total_registros: 0,
        total_paginas: 0
    },
    mounted: async function() {
        await this.get_all_almacenes();
        this.initialize_tooltips();
    },
    methods: {
        get_all_almacenes: async function() {
            const params = new URLSearchParams({
                pagina: this.pagina_actual,
                registros_pagina: this.registros_pagina,
                busqueda: appSubheader.busqueda
            });
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/almacenes/obtener_almacenes/?' + params.toString());
            if(response.data.response == "success") {
                this.almacenes = response.data.data;
                this.total_registros = response.data.total_registros;
                this.total_paginas = response.data.total_paginas;
                appSubheader.total_de_resultados = this.total_registros;
            }
        },
        initialize_tooltips: function() {
            $('[data-toggle="tooltip"]').tooltip();
        },
        cambiar_pagina: async function(pagina) {
            if(pagina < 1 || pagina > this.total_paginas) {
                return;
            }
            this.pagina_actual = pagina;
            await this.get_all_almacenes();
        },
        show_modal_editar: function(id_almacen) {
            const almacen = this.almacenes.find(a => a.ID == id_almacen);
            if(almacen) {
                appModalAlmacen.set_almacen(almacen);
                appModalAlmacen.modo_edicion = true;
                $("#modal-titulo").text('Editar almacén');
                $("#vue-modal-insertar-editar").modal('show');
            }
        },
        eliminar_registro: function(id_almacen) {
            Swal.fire({
                title: "¿Estás seguro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async (result) => {
                if(result.isConfirmed) {
                    let response = await axios.delete(GLOBAL_APISERVER + `/private/labsin/almacenes/delete_almacen/?id=${id_almacen}`);
                    if(response.data.response == "success") {
                        toastr.success(response.data.message);
                        await this.get_all_almacenes();
                    } else {
                        toastr.error(response.data.message);
                    }
                }
            });
        }
    }
});

// Instancia para el modal
var appModalAlmacen = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        obj_almacen: {
            ID: null,
            CLAVE_CORTA: '',
            NOMBRE: '',
            UBICACION: '',
            RESPONSABLE: '',
            DESCRIPCION: '',
            ACTIVO: true
        },
        modo_edicion: false
    },
    methods: {
        limpiar_campos: function() {
            this.obj_almacen = {
                ID: null,
                CLAVE_CORTA: '',
                NOMBRE: '',
                UBICACION: '',
                RESPONSABLE: '',
                DESCRIPCION: '',
                ACTIVO: true
            };
        },
        set_almacen: function(almacen) {
            this.obj_almacen = {
                ID: almacen.ID,
                CLAVE_CORTA: almacen.CLAVE_CORTA,
                NOMBRE: almacen.NOMBRE,
                UBICACION: almacen.UBICACION,
                RESPONSABLE: almacen.RESPONSABLE,
                DESCRIPCION: almacen.DESCRIPCION,
                ACTIVO: almacen.ARCHIVADO == 0
            };
        },
        validar_formulario: function() {
            if(!this.obj_almacen.CLAVE_CORTA.trim()) {
                toastr.error('El código es obligatorio');
                return false;
            }
            if(!this.obj_almacen.NOMBRE.trim()) {
                toastr.error('El nombre es obligatorio');
                return false;
            }
            if(!this.obj_almacen.UBICACION.trim()) {
                toastr.error('La ubicación es obligatoria');
                return false;
            }
            if(!this.obj_almacen.RESPONSABLE.trim()) {
                toastr.error('El responsable es obligatorio');
                return false;
            }
            return true;
        },
        guardar: async function() {
            if(!this.validar_formulario()) {
                return;
            }
            try {
                let response;
                if(this.modo_edicion) {
                    response = await axios.put(GLOBAL_APISERVER + '/private/labsin/almacenes/update_almacen/', this.obj_almacen);
                } else {
                    response = await axios.post(GLOBAL_APISERVER + '/private/labsin/almacenes/insert_almacen/', this.obj_almacen);
                }
                if(response.data.response == "success") {
                    toastr.success(response.data.message);
                    $("#vue-modal-insertar-editar").modal('hide');
                    await app.get_all_almacenes();
                } else {
                    toastr.error(response.data.message);
                }
            } catch(error) {
                toastr.error('Error al guardar el almacén');
            }
        }
    }
}); 