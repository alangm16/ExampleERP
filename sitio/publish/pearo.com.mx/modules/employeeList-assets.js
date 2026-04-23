axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        empleado:{},
        empleado2:{},
        imagen: null,
        id_empleado:'',
        id_empleado2: '',
        empresa: "",
        id_empresa: "",
        global_reposerver: "",
        status: true,
        servicios: [],
        nothire: false,
    },
    mounted: function(){
        let th=this;
        if(id_empleado !== ""){
            this.id_empleado=id_empleado;
            if(id_empleado2 !== ""){
                this.id_empleado2=id_empleado2;
            }
            this.cargar_hire(id_empleado);
            this.obtenerEmpleado();
        }
        th.global_reposerver= global_reposerver + '/public';
        this.obtenerEmpresa();
    },
    methods: {

        obtenerEmpresa: function(){
            axios
                .get( global_apiserver + "/public/pearo/empresa_empleado/?id="+id_empleado)
                .then(response => {
                    let nombre_empresa = response.data.data[0];
                    this.empresa = nombre_empresa.NOMBRE;
                    this.id_empresa = nombre_empresa.ID;
                    this.obtenerServicios();
                }).catch(error => {
                    console.log(error);
                });
        },
        obtenerEmpleado:function(){
            if(this.id_empleado2 != ""){
                axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado2)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.empleado2 = response.data.data[0];
                }).catch(error => {
                    console.log(error);
                });
                axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.empleado = response.data.data[0];
                    this.imagen = this.empleado.FOTO;                    
                    if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${global_reposerver}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }
                    this.status = parseInt(this.empleado.STATUS);
                }).catch(error => {
                    console.log(error);
                });
            } else {
            axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado)
                .then(response => {
                    //console.log(response);
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.empleado = response.data.data[0];
                    this.imagen = this.empleado.FOTO;                    
                    if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${global_reposerver}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }
                    this.status = parseInt(this.empleado.STATUS);
                }).catch(error => {
                    console.log(error);
                });
            }
        },
        obtenerServicios: async function(){
            await axios.get( global_apiserver + "/public/pearo/obtener_servicios_empresa/?id_empresa="+this.id_empresa)
            .then(response => {
                this.servicios = response.data.data;
            }).catch(error => {
                console.log(error);
            })
        },
        asignarActivo: async function(id_emp) {
            const response = await axios.get(`${global_apiserver}/public/pearo/activos_no_asignados/empresa/?empresa=${this.id_empresa}`);
            let activosSinAsignar = response.data.data;
            //console.log(activosSinAsignar);
            activosElementos = "";
            activosSinAsignar.forEach(activo => {
                activosElementos += /*html*/ `<option value="${activo.ID}">${activo.NUMERO_SERIE} - ${activo.NOMBRE}</option>`;
            });
            Swal.fire({
                icon: "info",
                title: "Asignar activo",
                html: /*html*/`
                <select class="form-control" id="select_asignar_activo">
                    ${activosElementos}
                </select>
                `,
                confirmButtonText: "Asignar",
                cancelButtonText: "Cancelar",
                showCancelButton: true,
            }).then( result => {
                if(result.isConfirmed){
                    //console.log(document.querySelector("#select_asignar_activo").value)
                    let put_data = {
                        ID_ACTIVO: document.querySelector("#select_asignar_activo").value,
                        ID_EMPLEADO: id_emp
                    };
                    axios.put(`${global_apiserver}/public/pearo/activo_asignar/`, put_data)
                    .then(response => {
                        if(response.data.response == "success"){
                            Swal.fire({
                                icon: "success",
                                title: "¡Excelente!",
                                text: "Activo asignado",
                            })
                            .then( () => {
                                location.reload();
                            });
                            
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Atención",
                                text: response.data.message,
                                //text: response.data.error,
                            });
                            console.log(error, response.data.error);
                        }
                    })
                }
            });
        },
        devolverActivo: async function(id_emp, id_act){
            const response = await axios.get(`${global_apiserver}/public/pearo/activo_asignado/?id=${id_act}`);
            let activo = response.data.data;
            //console.log(activo, id_emp, id_act);
            Swal.fire({
                icon: "info",
                title: "Devolver activo",
                html: /*html*/`
                <span>¿Devolver ${activo[0].NOMBRE}?</span>
                <input id="fecha_devolv_activo" type="datetime-local" value="${moment().format("YYYY-MM-DD[T]HH:mm")}" class="form-control datatable-input my-3"/>
                <textarea id="txt_devolv_activo" rows="4" class="form-control form-control-alternative" placeholder="Observaciones"></textarea>
                `,
                confirmButtonText: "Devolver",
                cancelButtonText: "Cancelar",
                showCancelButton: true,
            }).then( result => {
                if(result.isConfirmed){
                    //console.log(document.querySelector("#select_asignar_activo").value)
                    let post_data = {
                        ID_ACTIVO: id_act,
                        ID_EMPLEADO: id_emp,
                        FECHA_DEVOLUCION: document.querySelector("#fecha_devolv_activo").value,
                        OBSERVACIONES: document.querySelector("#txt_devolv_activo").value,
                    };
                    //console.log(put_data);
                    axios.post(`${global_apiserver}/public/pearo/activo_asignado_devolver/`, post_data)
                    .then(response => {
                        if(response.data.response == "success"){
                            Swal.fire({
                                icon: "success",
                                title: "¡Excelente!",
                                text: "Activo devuelto",
                            })
                            .then( () => {
                                location.reload();
                            });
                            
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Atención",
                                text: response.data.message,
                                //text: response.data.error,
                            });
                            console.log(error, response.data.error);
                        }
                    })
                }
            });
        },
        cargar_hire: function(id_empleado){
            axios
            .get( global_apiserver + "/public/pearo/obtener_hire/?id_empleado="+id_empleado)
            .then(response => {
                if(response.data.response === "error") return;
                    if(response.data.message != "Datos obtenidos"){
                        //console.log("reponse vacio");
                        this.nothire = true;
                        }
                //console.log(response); 
            })
            .catch(function (error) {
                console.log(error);
            })
        }, 
    },
});

const comparer = (idx, asc) => (a, b) => ((v1, v2) => 
    v1 !== '' && v2 !== '' && !isNaN(v1) && !isNaN(v2) ? v1 - v2 : v1.toString().localeCompare(v2)
    )(getCellValue(asc ? a : b, idx), getCellValue(asc ? b : a, idx));

document.querySelectorAll('th').forEach(th => th.addEventListener('click', (() => {
    const table = th.closest('table');
    const tbody = table.querySelector('tbody');
    Array.from(tbody.querySelectorAll('tr'))
      .sort(comparer(Array.from(th.parentNode.children).indexOf(th), this.asc = !this.asc))
      .forEach(tr => tbody.appendChild(tr) );
})));
