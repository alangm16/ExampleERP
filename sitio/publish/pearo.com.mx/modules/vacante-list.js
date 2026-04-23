axios.defaults.headers.common['token'] = global_token; // for all requests

var app3 = new Vue({
    el: '#vue-content-t',
    data: {
        empleado: {},
        empleado2: {},
        imagen: null,
        id_empleado: '',
        id_empleado2: '',
        empresa: "",
        id_empresa: "",
        global_reposerver: "",
        status: true,
        servicios: [],
        titulo: '',
        descripcion: '',
        requisitos: '',
    },
    mounted: function () {
        let th = this;
        this.obtenerEmpleado();
        th.global_reposerver = global_reposerver + '/public';
        this.obtenerEmpresa();
        $("#btn-close-modal").click(function () {
            $('#modal-agregar-vacante').modal('hide');
        });
    },
    methods: {
        obtenerEmpresa: function () {
            axios
                .get(global_apiserver + "/public/pearo/empresa_empleado/?id=" + id_empleado)
                .then(response => {
                    let nombre_empresa = response.data.data[0];
                    this.empresa = nombre_empresa.NOMBRE;
                    this.id_empresa = nombre_empresa.ID;
                }).catch(error => {
                    console.log(error);
                });
        },
        redirect: function(){
            window.location.href="./vacante-list-new";
        },
        guardar_vacante: async function () {
            if(!this.titulo){return Swal.fire({title: "Error",text: "Escribe un título",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.descripcion){return Swal.fire({title: "Error",text: "Escribe una descripción",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.requisitos){return Swal.fire({title: "Error",text: "Escribe los requisitos",icon: "error",comfirmButtonText: "Ok"});};

            let post_data = {
                TITULO: this.titulo,
                DESCRIPCION: this.descripcion,
                REQUISITOS: this.requisitos,
                EMPRESA: this.id_empresa,
                USUARIO_CREACION: this.id_empleado
            }
            await axios
                .post(global_apiserver + "/public/pearo/insert_vacante/", post_data)
                .then(response => {
                    console.log(response);
                    if (response.data.response == "error") {
                        if (response.data.op == "1") {
                            Swal.fire({
                                title: "¡Error!",
                                text: "Esta vacante ya está registrada",
                                icon: "error",
                                comfirmButtonText: "Ok"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    th.opciones(opcion);
                                } else {
                                    th.opciones(opcion);
                                }
                            })
                        }
                    } else {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Nueva vacante guardada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            } else {
                                location.reload();
                            }
                        })
                    }
                }).catch(error => {
                    console.log(error);
                });
            console.log(post_data);
        },
        obtenerEmpleado: function () {
            if (this.id_empleado2 != "") {
                axios
                    .get(global_apiserver + "/public/pearo/empleado/id/?id=" + id_empleado2)
                    .then(response => {
                        if (response.data.response === "error") return toastr.error(response.data.message);
                        this.empleado2 = response.data.data[0];
                    }).catch(error => {
                        console.log(error);
                    });
                axios
                    .get(global_apiserver + "/public/pearo/empleado/id/?id=" + id_empleado)
                    .then(response => {
                        if (response.data.response === "error") return toastr.error(response.data.message);
                        this.empleado = response.data.data[0];
                        this.imagen = this.empleado.FOTO;
                        if (this.imagen !== null) {
                            $("#imagen").css({ 'background-image': `` });
                            $("#image-wrapper").css("background-image", `url('${global_reposerver}/${this.imagen}')`)
                                .css("background-position", `center`);
                        }
                        this.status = parseInt(this.empleado.STATUS);
                    }).catch(error => {
                        console.log(error);
                    });
            } else {
                axios
                    .get(global_apiserver + "/public/pearo/empleado/id/?id=" + id_empleado)
                    .then(response => {
                        if (response.data.response === "error") return toastr.error(response.data.message);
                        this.empleado = response.data.data[0];
                        this.imagen = this.empleado.FOTO;
                        if (this.imagen !== null) {
                            $("#imagen").css({ 'background-image': `` });
                            $("#image-wrapper").css("background-image", `url('${global_reposerver}/${this.imagen}')`)
                                .css("background-position", `center`);
                        }
                        this.status = parseInt(this.empleado.STATUS);
                    }).catch(error => {
                        console.log(error);
                    });
            }
        },
    },
});