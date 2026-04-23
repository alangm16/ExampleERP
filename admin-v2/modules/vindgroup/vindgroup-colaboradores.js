axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        table: "",
        selectPuesto: null,
        selectArea: null,
        selectEmpresa: null,
        colaboradores: [],
        puestos: [],
        empresas: [],
        areas: [{AREA: 'ADMINISTRATIVOS', VALUE: 'A'},{AREA: 'OPERATIVOS', VALUE: 'O'}],
        infoColaborador: {},
        puestosToChose: []
    },
    mounted: async function () {
        let th = this;
        // await this.obtenerEmpresasPuestos();
        await this.obtenerColaboradores();
        await this.obtenerAllPuestos();
        $("#datatable-colaboradores").on("click", ".eliminar-colaborador", function() {
            let self_input = $(this);
            let colaborador = $(this)[0];
            let id = $(colaborador).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El colaborador ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_colaborador(id);
                }
            });
        });
        $("#datatable-colaboradores").on("click", ".editar-colaborador", function() {
            let self_input = $(this);
            let puesto = $(this)[0];
            let id = $(puesto).attr("key");
            th.editarPuesto(id);
        });
    },
    methods: {
        obtenerColaboradores: async function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            if(this.table != "") this.table.destroy();
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_colaboradores_salvacon_rrhh/?puesto="+this.selectPuesto+"&area="+this.selectArea+"&empresa="+this.selectEmpresa)
            .then(response => {
                //console.log(response);
                this.colaboradores = response.data.data;
                //FORMATEO CORRECTO DE ÁREA
                if(this.colaboradores.length > 0){
                    this.colaboradores.forEach(colaborador => {
                        if(colaborador.AREA == "A"){
                            colaborador.AREA = "ADMINISTRATIVO";
                        }else if(colaborador.AREA == "O"){
                            colaborador.AREA = "OPERATIVO";
                        }
                    });
                }
            }).catch(error => {
                console.log(error);
            });
            await this.buildTable();
        },
        get_colabs_by_emp: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_colaboradores_salvacon_rrhh/?puesto="+this.selectPuesto+"&area="+this.selectArea+"&empresa="+this.selectEmpresa)
            .then(response => {
                this.colaboradores = response.data.data;
                this.selector = $("#select_colaborador");
                this.selector.empty();
                this.colaboradores.forEach(colaborador => {
                    if(colaborador.ID == this.infoColaborador.ID_JEFE)
                        var option = $("<option selected>").val(colaborador.ID).text(colaborador.NOMBRE)
                    else
                        var option = $("<option>").val(colaborador.ID).text(colaborador.NOMBRE);
                    this.selector.append(option);
                    this.selector.selectpicker("refresh");
                });                
                
                //FORMATEO CORRECTO DE ÁREA
                if(this.colaboradores.length > 0){
                    this.colaboradores.forEach(colaborador => {
                        if(colaborador.AREA == "A"){
                            colaborador.AREA = "ADMINISTRATIVO";
                        }else if(colaborador.AREA == "O"){
                            colaborador.AREA = "OPERATIVO";
                        }
                    });
                }
            }).catch(error => {
                console.log(error);
            });
        },
        buildTable: function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            this.table = $('#datatable-colaboradores').DataTable({
                responsive: true,
                data: this.colaboradores,
                columns: [
                    {data: 'NOMBRE'},
                    {data: 'PUESTO'},
                    {data: 'EMPRESA'},
                    {data: 'AREA'},
                    {data: 'TELEFONO_PERSONAL'},
                    {data: 'EMAIL_EMPRESARIAL'},
                    {data: 'GENERO'},
                    {data: 'TIPO_CARGO'},
                    {data: 'DEPARTAMENTO'},
                    {data: 'NIVEL_ESTUDIOS'},
                    {data: 'NOMBRE_CARRERA'},
                    {data: 'CURP'},
                    {data: 'NSS'},
                    {data: 'RFC'},
                    {data: 'LUGAR_RESIDENCIA'},

                    { data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                        return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-colaborador" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar colaborador">
                            <i class="fas fa-edit"></i>
                        </a>                                      
                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-colaborador" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar colaborador">
                            <i class="fas fa-trash"></i>
                        </a>
                            `;
                        }
                    },
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [],
                language: {
                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron proyectos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No hay datos disponibles",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                pageLength: 50
            });
            KTApp.unblockPage();
        },
        obtenerEmpresasPuestos: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/puestos_empresas/all_filtros_busqueda/")
            .then(response => {
                //console.log(response)
                this.empresas = response.data.data.EMPRESAS;
                this.puestos = response.data.data.PUESTOS;
                
                this.selector = $("#select_puestos");
                this.puestos.forEach(puesto => {
                    if(puesto.PUESTO == this.infoColaborador.PUESTO)
                        var option = $("<option selected>").val(puesto.ID).text(puesto.PUESTO);
                    else
                        var option = $("<option>").val(puesto.ID).text(puesto.PUESTO);
                    
                        this.selector.append(option);
                    this.selector.selectpicker("refresh");
                });   
                
                this.selector_empresa = $("#select_empresas");
                this.empresas.forEach(empresa => {

                    if(empresa.EMPRESA == this.infoColaborador.EMPRESA)
                        var option = $("<option selected>").val(empresa.EMPRESA).text(empresa.EMPRESA);
                    else
                        var option = $("<option>").val(empresa.EMPRESA).text(empresa.EMPRESA);

                    this.selector_empresa.append(option);
                    this.selector_empresa.selectpicker("refresh");
                });  
            }).catch(error => {
                console.log(error);
            });
        },
        editarPuesto: async function(id){
            this.infoColaborador = {};
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_info/colaborador_especifco/edicion_salvacon_rrhh/?id="+id)
            .then(response => {
                //console.log(response)
                this.infoColaborador = response.data.data[0];
                this.obtenerEmpresasPuestos();
                this.get_colabs_by_emp();
            }).catch(error => {
                console.log(error);
            });
            $("#modal-editar-colaborador").modal("show");
        },
        actualizarPuesto: async function(){
            console.log(this.infoColaborador);
            await axios.put(GLOBAL_APISERVER + "/private/vindgroup/update/colaborador_info/salvacon_rrhh/", this.infoColaborador)
            .then(response => {
                console.log("actualizarPuesto");
                console.log(response.data.response);
                if(response.data.response == "success"){
                    Swal.fire({
                        icon: 'success',
                        title: '¡Excelente!',
                        text: 'Colaborador actualizado correctamente',
                        showButtonConfirm: true,
                        textButtonConfirm: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    })
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se ha podido actualizar el colaborador, intente más tarde'
                    })
                }
            }).catch(error => {
                console.log(error);
            });
        },
        obtenerAllPuestos: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/get_all_puestos/salvacon_rrhh/")
            .then(response => {
                //console.log(response);
                this.puestosToChose = response.data.data;
            }).catch(error => {
                console.log(error);
            });
        },
        nuevoColaborador: async function(){
            this.infoColaborador = {ID_PUESTO: '#', AREA: 'A', GENERO: 'F'};
            $("#modal-nuevo-colaborador").modal("show");
        },
        agregarColaborador: async function(){
            //Validaciones
            if(this.infoColaborador.ID_PUESTO == "#") return toastr.error('Selecciona un puesto');
            if(this.infoColaborador.FECHA_CONTRATACION == null || this.infoColaborador.FECHA_CONTRATACION == "") return toastr.error('Selecciona una fecha de contratación');
            if(this.infoColaborador.NOMBRE == null || this.infoColaborador.NOMBRE == "") return toastr.error('El nombre no puede estar vacío');
            if(this.infoColaborador.APELLIDO_PATERNO == null || this.infoColaborador.APELLIDO_PATERNO == "") return toastr.error('El apellido paterno no puede estar vacío');
            if(this.infoColaborador.APELLIDO_MATERNO == null || this.infoColaborador.APELLIDO_MATERNO == "") return toastr.error('El apellido materno no puede estar vacío');
            if(this.infoColaborador.NIVEL_ESTUDIOS == null || this.infoColaborador.NIVEL_ESTUDIOS == "") return toastr.error('El nivel de estudios no puede estar vacío');
            if(this.infoColaborador.FECHA_NACIMIENTO == null || this.infoColaborador.FECHA_NACIMIENTO == "") return toastr.error('La fecha de nacimiento no puede estar vacía');
            if(this.infoColaborador.CURP == null || this.infoColaborador.CURP == "") return toastr.error('El CURP no puede estar vacío');
            if(this.infoColaborador.NSS == null || this.infoColaborador.NSS == "") return toastr.error('El NSS no puede estar vacío');
            if(this.infoColaborador.RFC == null || this.infoColaborador.RFC == "") return toastr.error('El RFC no puede estar vacío');
            if(this.infoColaborador.LUGAR_RESIDENCIA == null || this.infoColaborador.LUGAR_RESIDENCIA == "") return toastr.error('El lugar de residencia no puede estar vacío');
            if(this.infoColaborador.TIPO_SANGRE == null || this.infoColaborador.TIPO_SANGRE == "") return toastr.error('El tipo de sangre no puede estar vacío');
            if(this.infoColaborador.GENERO == null || this.infoColaborador.GENERO == "") return toastr.error('El genero no puede estar vacío');
            if(this.infoColaborador.ESTADO_CIVIL == null || this.infoColaborador.ESTADO_CIVIL == "") return toastr.error('El estado civil no puede estar vacío');
            if(this.infoColaborador.DEPARTAMENTO == null || this.infoColaborador.DEPARTAMENTO == "") return toastr.error('El departamento no puede estar vacío');
            if(this.infoColaborador.TIPO_TURNO == null || this.infoColaborador.TIPO_TURNO == "") return toastr.error('El tipo de turno no puede estar vacío');
            if(this.infoColaborador.TIPO_CONTRATO == null || this.infoColaborador.TIPO_CONTRATO == "") return toastr.error('El tipo de contrato no puede estar vacío');
            if(this.infoColaborador.AREA == null || this.infoColaborador.AREA == "") return toastr.error('Asigna un área al colaborador');
            await axios.post(GLOBAL_APISERVER + "/private/vindgroup/agregar/colaborador_nuevo/salvacon_rrhh/",this.infoColaborador)
            .then(response => {
                //console.log(response);
                if(response.data.response == "success"){
                    Swal.fire({
                        icon: 'success',
                        title: '¡Excelente!',
                        text: 'Colaborador insertado correctamente',
                        showButtonConfirm: true,
                        textButtonConfirm: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    })
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se ha podido insertar el colaborador, intente más tarde'
                    })
                }
            }).catch(error => {
                console.log(error);
            });
        },
        eliminar_colaborador: async function(id){
            await axios.put(GLOBAL_APISERVER + "/private/vindgroup/delete_colaborador_salvacon_rrhh/?id="+id)
            .then(response => {
                //console.log(response)
                if(response.data.response == "success"){
                    Swal.fire({
                        icon: 'success',
                        title: '¡Excelente!',
                        text: 'Colaborador eliminado correctamente',
                        showButtonConfirm: true,
                        textButtonConfirm: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    })
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se ha podido eliminar el Colaborador, intente más tarde'
                    })
                }
            }).catch(error => {
                console.log(error);
            });
        }
    },
});