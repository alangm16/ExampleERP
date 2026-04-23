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
        buscar_proveedores: function() {
            app.pagina_actual = 1;
            app.get_all_proveedores();
        },
        show_modal_insertar: function() {
            appModalProveedor.limpiar_campos();
            appModalProveedor.modo_edicion = false;
            $("#modal-titulo").text('Nuevo proveedor');
            $("#vue-modal-insertar-editar").modal('show');
        }
    }
});

// Instancia para la tabla/listado
var app = new Vue({
    el: '#vue-app',
    data: {
        proveedores: [],
        pagina_actual: 1,
        registros_pagina: 50,
        total_registros: 0,
        total_paginas: 0
    },
    mounted: async function() {
        await this.get_all_proveedores();
        this.initialize_tooltips();
    },
    methods: {
        get_all_proveedores: async function() {
            const params = new URLSearchParams({
                pagina: this.pagina_actual,
                registros_pagina: this.registros_pagina,
                busqueda: appSubheader.busqueda
            });
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/proveedores/obtener_proveedores/?' + params.toString());
            if(response.data.response == "success") {
                this.proveedores = response.data.data;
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
            await this.get_all_proveedores();
        },
        show_modal_editar: function(id_proveedor) {
            const proveedor = this.proveedores.find(p => p.ID_PROVEEDOR == id_proveedor);
            if(proveedor) {
                appModalProveedor.set_proveedor(proveedor);
                appModalProveedor.modo_edicion = true;
                $("#modal-titulo").text('Editar proveedor');
                $("#vue-modal-insertar-editar").modal('show');
            }
        },
        ver_evaluaciones: function(id_proveedor) {
            window.location.href = 'labsin-proveedores-evaluaciones.php?id_proveedor=' + id_proveedor;
        },
        eliminar_registro: function(id_proveedor) {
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
                    let response = await axios.delete(GLOBAL_APISERVER + `/private/labsin/proveedores/delete_proveedor/?id=${id_proveedor}`);
                    if(response.data.response == "success") {
                        toastr.success(response.data.message);
                        await this.get_all_proveedores();
                    } else {
                        toastr.error(response.data.message);
                    }
                }
            });
        }
    }
});

// Instancia para el modal
var appModalProveedor = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        obj_proveedor: {
            ID_PROVEEDOR: null,
            CLAVE: '',
            NOMBRE: '',
            RAZON_SOCIAL: '',
            RFC: '',
            CONTACTO: '',
            TELEFONO: '',
            CORREO: '',
            ACTIVO: true
        },
        modo_edicion: false
    },
    watch: {
        'obj_proveedor.NOMBRE': function(val) {
            if(!this.modo_edicion && val) {
                let clave = val.replace(/[^A-Za-z0-9]/g, '').substring(0,4).toUpperCase();
                this.obj_proveedor.CLAVE = clave;
            }
        }
    },
    methods: {
        limpiar_campos: function() {
            this.obj_proveedor = {
                ID_PROVEEDOR: null,
                CLAVE: '',
                NOMBRE: '',
                RAZON_SOCIAL: '',
                RFC: '',
                CONTACTO: '',
                TELEFONO: '',
                CORREO: '',
                ACTIVO: true
            };
        },
        set_proveedor: function(proveedor) {
            this.obj_proveedor = {
                ID_PROVEEDOR: proveedor.ID_PROVEEDOR,
                CLAVE: proveedor.CLAVE,
                NOMBRE: proveedor.NOMBRE,
                RAZON_SOCIAL: proveedor.RAZON_SOCIAL,
                RFC: proveedor.RFC,
                CONTACTO: proveedor.CONTACTO,
                TELEFONO: proveedor.TELEFONO,
                CORREO: proveedor.CORREO,
                ACTIVO: proveedor.ARCHIVADO == 0
            };
        },
        validar_formulario: function() {
            if(!this.obj_proveedor.NOMBRE.trim()) {
                toastr.error('El nombre es obligatorio');
                return false;
            }
            if(!this.obj_proveedor.CONTACTO.trim()) {
                toastr.error('El contacto es obligatorio');
                return false;
            }
            if(!this.obj_proveedor.TELEFONO.trim()) {
                toastr.error('El teléfono es obligatorio');
                return false;
            }
            if(!this.obj_proveedor.CORREO.trim()) {
                toastr.error('El correo es obligatorio');
                return false;
            }
            if(!this.obj_proveedor.CLAVE || this.obj_proveedor.CLAVE.length > 4) {
                toastr.error('La clave es obligatoria y debe tener máximo 4 caracteres');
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
                    response = await axios.put(GLOBAL_APISERVER + '/private/labsin/proveedores/update_proveedor/', this.obj_proveedor);
                } else {
                    response = await axios.post(GLOBAL_APISERVER + '/private/labsin/proveedores/insert_proveedor/', this.obj_proveedor);
                }
                if(response.data.response == "success") {
                    toastr.success(response.data.message);
                    $("#vue-modal-insertar-editar").modal('hide');
                    await app.get_all_proveedores();
                } else {
                    toastr.error(response.data.message);
                }
            } catch(error) {
                toastr.error('Error al guardar el proveedor');
            }
        }
    }
}); 