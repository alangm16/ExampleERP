axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        requisiciones: [],
        table: '',
        table1: '',
        op_nuevo_requi: 'nuevo',
        fecha: '',
        archivos: [],
        global_public_repo: GLOBAL_PUBLIC_REPO,
        archivosUp: [],
        editar_campo: {},
        op_proyectos: {selected: ''},
        op_colaborador: {selected: ''},
        dropzone_files_requi: "",
        folio: '',
        empresas: [],
        colaboradores: [],
        colabNombres: [],
        empresa: "",
        empresa_selected: "",
        empresa_guardar: "",
        comentario: "",
        infoReq: {},
        comentarios: [],        
        requiReporte: {},
        filtro: 4,
        repo: null,        
        usuario: [],
        busquedaFolio: "",
        ITEMS: [],
        numero_items: 1,
        usuario: [],
        idRequi: 0,
        reporte: "",
        importe: 0,
        logo: "",
        autoriza: "",
        especialsita: "",
        descripcion: "",
    },
    mounted: function () {
        this.repo= GLOBAL_PUBLIC_REPO;
        let th=this;
        this.repo = GLOBAL_PUBLIC_REPO;
        this.fecha = moment().format("YYYY-MM-DD");        
        if(correo){
            this.obtenerRequisiciones(correo);
        }
        this.obtenerEmpresas();
        this.obtener_proyectos(); 
        this.obtener_colaboradores();
        // this.agregarItem();
        
        $("#datatable-requis").on("click",".editar-requi", function(){
            let data=$(this)[0];
            let folio=$(data).attr("key");
            th.show_modal_editar(folio, id);
            th.folio=folio;
        });
        
        // DROPZONE FILE
        this.dropzone_files_requi = new Dropzone('#dropzone_archivos0',{
            url: GLOBAL_APISERVER + '/private/vindgroup/upload_archivos_requisicion/nueva_salvacon/', // Set the url for your upload script location
            paramName: "myfile", // The name that will be used to transfer the file
            maxFiles: 100,
            addRemoveLinks: false,
            //autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "",
            success : function(file, response) { 
                console.log(response);
                th.archivosUp.push({FILENAME: response.filename, NAME: response.name, ITEM: 0});
                if(response.response === "success") {
                    KTApp.blockPage({
                      overlayColor: '#000000',
                      state: 'danger',
                      message: 'Por favor Espera...'
                    });
                }else{
                    
                }
                KTApp.unblockPage();
            }
        });
        // Setup the button for remove all file
        this.button_quitar_archivo = $('#remove_file_dropzone');

        this.dropzone_files_requi.on("addedfile", function(file) {
            th.button_quitar_archivo.removeClass("d-none");
            th.file_excel_load = true;
        });

    },
    methods: {
        cerrarModal: async function (){
            $("#modal-imprimir").modal("hide");
        },
        print_comprobante: function () {
            $('#reporte').printThis({
                debug : false,
                importCSS: false,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
                loadCSS: "./assets/css/style.doc.zona.epi.css",
                base: true,
            });
        },
        onChangeF(){
            this.ITEMS.forEach((item, index) =>{
                this.ITEMS[index].CANTIDAD = parseInt(this.ITEMS[index].CANTIDAD);
                this.ITEMS[index].PRECIO_UNITARIO = parseInt(this.ITEMS[index].PRECIO_UNITARIO);
                this.ITEMS[index].IMPORTE = this.ITEMS[index].CANTIDAD * this.ITEMS[index].PRECIO_UNITARIO;                
            });
            this.$forceUpdate();   
        },
        download: function(archivoN) {
            // console.log(archivoN, this.repo);
            axios({
                  url: this.repo+"/"+archivoN,
                  method: 'GET',
                  responseType: 'blob'
            })
                  .then((response) => {
                    console.log(response.config.url);
                    const t = response.config.url.split('.');
                    const ts = t[t.length-1];
                    const tipo = response.data.type.split('/');
                    const typed = tipo[1];
                    console.log(typed, ts);
                    // console.log(response);
                        const url = window.URL
                              .createObjectURL(new Blob([response.data]));
                        const link = document.createElement('a');
                        link.href = url;                        
                        link.setAttribute('download', 'archivo_item_requisicion.'+ts);
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                  })
                },
        filtrarFolioRequis: async function(){
            console.log("filtrando requis", this.busquedaFolio);
            console.log("aqui se obtienen las requis");
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_requisiones/aceptadas_compras_salvacon/?mail="+this.correoSol+"&case=1"+"&folio="+this.busquedaFolio)
            .then(response => {
                if(response.data.data.length > 0){
                this.usuario = response.data.usuario;
                this.requisiciones = response.data.data;
                for(let i=0;i<response.data.data.length;i++){
                   /* console.log(response.data.data[i].STATUS);
                   console.log(response.data.data[i].FOLIO); */
                }
                let requisiciones = response.data.data;
                this.crearTabla(requisiciones);
                requisiciones.forEach((requi, index) =>{
                    if(requi.STATUS == "2"){
                        requisiciones[index].ESTADO = "Pendiente";
                    }
                    else if(requi.STATUS == "1"){
                        requisiciones[index].ESTADO = "Aprobada";
                    }
                    else if(requi.STATUS == "0"){
                        requisiciones[index].ESTADO = "Rechazada";
                    }
                });
                requisiciones.forEach((requis, index) =>{
                    if(requis.COMENTARIOS[0].COMENTARIO == null || requis.COMENTARIOS[0].COMENTARIO == "null"){
                        requisiciones[index].COMENTARIOS.COMENTARIO = "Sin comentarios - " + requis.FECHA_REQ;
                    }
                    else {
                        requisiciones[index].COMENTARIOS.COMENTARIO = requis.COMENTARIOS[0].COMENTARIO + " - " + requis.FECHA_REQ;
                    }
                }) ;                
                console.log(response.data.data[0].STATUS);
            }
            else{
                return toastr.error("No hubo resultados para esta búsqueda");
            }
        })
        },
        onChangeE() {
            console.log("hola alberto");
            console.log(this.colaboradores);
            this.colaboradores = [];
            this.colabNombres = [];            
            if (this.empresa_selected == "Salvacon"){
                this.empresa_guardar = 4;                
                axios.get(GLOBAL_APISERVER + "/private/vindgroup/colaboradores_by_empresa/?empresa=SALVACON")
                .then(response => {   
                    this.colaboradores = [];             
                    this.colaboradores = response.data;
                    this.$forceUpdate();
                    this.colaboradores.forEach((colab, index) =>{
                        this.colabNombres.push(colab.JEFE);
                    });           
                }).catch(error => {
                    console.log(error);
                });
            }
            else if (this.empresa_selected == "Vindgroup"){
                this.empresa_guardar = 1;
                axios.get(GLOBAL_APISERVER + "/private/vindgroup/colaboradores_by_empresa/?empresa=VND GROUP")
                .then(response => {   
                    this.colaboradores = [];             
                    this.colaboradores = response.data;
                    this.$forceUpdate();
                    this.colaboradores.forEach((colab, index) =>{
                        this.colabNombres.push(colab.JEFE);
                    });              
                }).catch(error => {
                    console.log(error);
                });
            }
            else if (this.empresa_selected == "Zona Epi"){
                this.empresa_guardar = 3;
                axios.get(GLOBAL_APISERVER + "/private/vindgroup/colaboradores_by_empresa/?empresa=ZONA EPI")
                .then(response => {   
                    this.colaboradores = [];             
                    this.colaboradores = response.data;
                    this.$forceUpdate();
                    this.colaboradores.forEach((colab, index) =>{
                        this.colabNombres.push(colab.JEFE);
                    });             
                }).catch(error => {
                    console.log(error);
                });
            }
            else if (this.empresa_selected == "Visus"){
                axios.get(GLOBAL_APISERVER + "/private/vindgroup/colaboradores_by_empresa/?empresa=VISUS")
                .then(response => {   
                    this.colaboradores = [];             
                    this.colaboradores = response.data;
                    this.$forceUpdate();
                    this.colaboradores.forEach((colab, index) =>{
                        this.colabNombres.push(colab.JEFE);
                    });               
                }).catch(error => {
                    console.log(error);
                });
                this.empresa_guardar = 2;
            }
            this.$forceUpdate();

        }, 
        agregarItem: function(){
            let th = this;    
            let numItemTemp = this.numero_items;  
            let item = {
                ACTIVIDAD: "",
                ARCHIVADO: 0,
                ARCHIVO: [],
                CANTIDAD: 0,
                CATEGORIA_COMPRA: "#",
                CODIGO: 0,
                CRITERIOS_ACEPTACION: "",
                CRITICO: 0,
                DESCRIPCION: "",
                FECHA_ACTUALIZACION: "",
                FECHA_CREACION: "",
                ID: "",
                ID_REQUISICION: "",
                IMPORTE: 0,
                NUEVO: "",
                PRECIO_UNITARIO: 0,
                RUBRO_GASTO: "#",
                UNIDAD: "",
                ID_REQUISICION: this.infoReq.ID_REQUI
            }; 
            this.ITEMS.push(item);
            console.log("items",this.ITEMS);
            this.ITEMS.forEach((item, index) => {
                setTimeout(() => {
                    this.dropzone_files_requi = new Dropzone('#dropzone_archivos'+index,{
                        url: GLOBAL_APISERVER + '/private/vindgroup/upload_archivos_requisicion/nueva_salvacon/', // Set the url for your upload script location
                        paramName: "myfile", // The name that will be used to transfer the file
                        maxFiles: 100,
                        addRemoveLinks: false,
                        //autoQueue: false, // Make sure the files aren't queued until manually added
                        headers: {
                            'token': GLOBAL_TOKEN,
                            'sesion': GLOBAL_SESION
                        },
                        acceptedFiles: "",
                        success : function(file, response) { 
                            console.log(response);
                            th.archivosUp.push({FILENAME: response.filename, NAME: response.name, ITEM: index});                                                                    
                            if(response.response === "success") {
                                KTApp.blockPage({
                                overlayColor: '#000000',
                                state: 'danger',
                                message: 'Por favor Espera...'
                                });
                            }else{
                                
                            }
                            KTApp.unblockPage();
                        }
                    });
                    // Setup the button for remove all file
                    this.button_quitar_archivo = $('#remove_file_dropzone'+index);
        
                    this.dropzone_files_requi.on("addedfile", function(file) {
                        th.button_quitar_archivo.removeClass("d-none");
                        th.file_excel_load = true;
                    });
                }, "2000") 
            });
            this.$forceUpdate();
        },
        eliminarITEM: async function(index){
            console.log(this.ITEMS[index]);
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El ITEM ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(value => {
                if(value.isConfirmed){
                    axios.put(GLOBAL_APISERVER + "/private/vindgroup/delete_item_requisicion/?item="+this.ITEMS[index].ID)
                    .then(response => {
                        console.log(response);
                        if(response.data.response == "success"){
                            Swal.fire({
                                title: '¡Excelente!',
                                text: 'El ITEM se ha eliminado correctamente',
                                icon: 'success',
                                showConfirmButton: true,
                                textConfirmButton: 'Aceptar'
                            }).then(value => {
                                if(value.isConfirmed){
                                    location.reload();
                                }
                            })
                        }else{
                            Swal.fire({
                                title: 'Error',
                                text: 'No se ha podido eliminar el ITEM, intenta más tarde',
                                icon: 'error',
                                showConfirmButton: true,
                                textConfirmButton: 'Aceptar'
                            });
                        }
                    }).catch(error => {
                        console.log(error);
                    });
                }
            });
        },
        eliminarARCHIVO: async function(archivo){
            console.log(archivo)
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El archivo ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(value => {
                if(value.isConfirmed){
                    axios.put(GLOBAL_APISERVER + "/private/vindgroup/delete_archivo_item_requisicion/?archivo="+archivo.ID)
                    .then(response => {
                        console.log(response);
                        if(response.data.response == "success"){
                            Swal.fire({
                                title: '¡Excelente!',
                                text: 'El Archivo se ha eliminado correctamente',
                                icon: 'success',
                                showConfirmButton: true,
                                textConfirmButton: 'Aceptar'
                            }).then(value => {
                                if(value.isConfirmed){
                                    location.reload();
                                }
                            })
                        }else{
                            Swal.fire({
                                title: 'Error',
                                text: 'No se ha podido eliminar el Archivo, intenta más tarde',
                                icon: 'error',
                                showConfirmButton: true,
                                textConfirmButton: 'Aceptar'
                            });
                        }
                    }).catch(error => {
                        console.log(error);
                    }); 
                }
            });
        },
        obtener_proyectos: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/proyectos_filtrados/requisicion/")
                .then(response => {
                    if(response.data.response === "error") return;
                    console.log("response proyectos requi",response.data);
                    this.proyectos_requi = response.data;
                    // this.$nextTick(() => {
                    //     $('#select_usuarios').select2({
                    //         placeholder: "Elige un proyecto"
                    //     });
                    //     $('#select_usuarios').on("change", function (e) { 
                    //         th.op_proyectos.selected = $(this).val();
                    //     });
                    // })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        obtener_colaboradores: function() {
            let th = this;
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/colaboradores_by_empresa/")
            .then(response => {   
                this.colaboradores = [];             
                this.colaboradores = response.data;
                this.colaboradores.forEach((colab, index) =>{
                    this.colabNombres.push(colab.JEFE);
                });      
                if(this.colabNombres.includes(this.dataRequisicion.ID_JEFE)){
                    console.log("si lo incluye");
                }          
                else{
                    console.log("este no");
                    this.colaboradores.push({ID: this.dataRequisicion.JEFE, JEFE: this.dataRequisicion.ID_JEFE});
                }
                // this.$nextTick(() => {
                //     $('#select_colaboradores').select2({
                //         placeholder: "Elige a la persona que autoriza"
                //     });
                //     $('#select_colaboradores').on("change", function (e) { 
                //         th.op_colaborador.selected = $(this).val();
                //     });
                // })          
            }).catch(error => {
                console.log(error);
            });
        },

        filtrarRequis: async function(){            
            console.log("aqui se obtienen las requis");
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_requisiones/aceptadas_compras_salvacon/?mail="+this.correoSol+"&case=0")
            .then(response => {
                this.usuario = response.data.usuario;
                this.requisiciones = response.data.data;
                for(let i=0;i<response.data.data.length;i++){
                   /* console.log(response.data.data[i].STATUS);
                   console.log(response.data.data[i].FOLIO); */
                }
                let requisiciones = response.data.data;
                this.crearTabla(requisiciones);
                requisiciones.forEach((requi, index) =>{
                    if(requi.STATUS == "2"){
                        requisiciones[index].ESTADO = "Pendiente";
                    }
                    else if(requi.STATUS == "1"){
                        requisiciones[index].ESTADO = "Aprobada";
                    }
                    else if(requi.STATUS == "0"){
                        requisiciones[index].ESTADO = "Rechazada";
                    }
                });
                requisiciones.forEach((requis, index) =>{
                    if(requis.COMENTARIOS[0].COMENTARIO == null || requis.COMENTARIOS[0].COMENTARIO == "null"){
                        requisiciones[index].COMENTARIOS.COMENTARIO = "Sin comentarios - " + requis.FECHA_REQ;
                    }
                    else {
                        requisiciones[index].COMENTARIOS.COMENTARIO = requis.COMENTARIOS[0].COMENTARIO + " - " + requis.FECHA_REQ;
                    }
                }) ;                
                console.log(response.data.data[0].STATUS);
            }).catch(error => {
                console.log(error);
            });
            if (this.filtro == 3){
                console.log("Todas", this.filtro);           
            }
            else if(this.filtro == 2){
                console.log("Pendientes", this.filtro);
                this.requisBackup = [];
                this.requisiciones.forEach((requi, index) =>{
                    if (requi.STATUS == this.filtro){
                        this.requisBackup.push(requi);
                        console.log("esta si");
                    }
                    else{
                        console.log("esta no");
                    }
                });
                if (this.requisBackup.length > 0){
                    this.requisiciones = this.requisBackup;
                }
                else{
                    return toastr.error("No hubo resultados para esta búsqueda");
                }   
            }
            else if(this.filtro == 1){            
                console.log("Pendientes", this.filtro);
                this.requisBackup = [];
                this.requisiciones.forEach((requi, index) =>{
                    if (requi.STATUS == this.filtro){
                        this.requisBackup.push(requi);
                        console.log("esta si");
                    }
                    else{
                        console.log("esta no");
                    }
                });
                if (this.requisBackup.length > 0){
                    this.requisiciones = this.requisBackup;
                }
                else{
                    return toastr.error("No hubo resultados para esta búsqueda");
                }   
            }
            else if(this.filtro == 4){            
                console.log("Todas", this.filtro);  
            }
            else{                
                console.log("Pendientes", this.filtro);
                this.requisBackup = [];
                this.requisiciones.forEach((requi, index) =>{
                    if (requi.STATUS == this.filtro){
                        this.requisBackup.push(requi);
                        console.log("esta si");
                    }
                    else{
                        console.log("esta no");
                    }
                });
                if (this.requisBackup.length > 0){
                    this.requisiciones = this.requisBackup;
                }
                else{
                    return toastr.error("No hubo resultados para esta búsqueda");
                }   
            }            
        },
        obtenerEmpresas: async function(){

            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/empresas_salvacon/")
            .then(response => {
                console.log("empresas",response.data);
                response.data.forEach(element => {
                    this.empresas.push(element.NOMBRE);
                });                
                console.log("nombres empresas",this.empresas);
            }).catch(error => {
                console.log(error);
            });
        },
        myFunction: function(index) {
            console.log(index);
            var x = document.getElementById("myDIV"+index);
            if (x.style.display === "none") {
              x.style.display = "block";
              console.log(x.style.display);
            } else {
              x.style.display = "none";
              console.log(x.style.display);
            }
            },
        limpiarRequisiciones: async function (){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_requisiones/aceptadas_compras_salvacon/?mail="+this.correoSol+"&case=0")
            .then(response => {
                this.usuario = response.data.usuario;
                this.requisiciones = response.data.data;
                for(let i=0;i<response.data.data.length;i++){
                   /* console.log(response.data.data[i].STATUS);
                   console.log(response.data.data[i].FOLIO); */
                }
                let requisiciones = response.data.data;
                this.crearTabla(requisiciones);
                requisiciones.forEach((requi, index) =>{
                    if(requi.STATUS == "2"){
                        requisiciones[index].ESTADO = "Pendiente";
                    }
                    else if(requi.STATUS == "1"){
                        requisiciones[index].ESTADO = "Aprobada";
                    }
                    else if(requi.STATUS == "0"){
                        requisiciones[index].ESTADO = "Rechazada";
                    }
                });
                requisiciones.forEach((requis, index) =>{
                    if(requis.COMENTARIOS[0].COMENTARIO == null || requis.COMENTARIOS[0].COMENTARIO == "null"){
                        requisiciones[index].COMENTARIOS.COMENTARIO = "Sin comentarios - " + requis.FECHA_REQ;
                    }
                    else {
                        requisiciones[index].COMENTARIOS.COMENTARIO = requis.COMENTARIOS[0].COMENTARIO + " - " + requis.FECHA_REQ;
                    }
                }) ;                
                console.log(response.data.data[0].STATUS);
            }).catch(error => {
                console.log(error);
            });
        },
        obtenerRequisiciones: async function(correo){
            this.correoSol = correo;
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_requisiones/aceptadas_compras_salvacon/?mail="+correo+"&case=0")
            .then(response => {
                this.usuario = response.data.usuario;
                this.requisiciones = response.data.data;
                for(let i=0;i<response.data.data.length;i++){
                   /* console.log(response.data.data[i].STATUS);
                   console.log(response.data.data[i].FOLIO); */
                }
                let requisiciones = response.data.data;
                this.crearTabla(requisiciones);
                requisiciones.forEach((requi, index) =>{
                    if(requi.STATUS == "2"){
                        requisiciones[index].ESTADO = "Pendiente";
                    }
                    else if(requi.STATUS == "1"){
                        requisiciones[index].ESTADO = "Aprobada";
                    }
                    else if(requi.STATUS == "0"){
                        requisiciones[index].ESTADO = "Rechazada";
                    }
                });
                requisiciones.forEach((requis, index) =>{
                    if(requis.COMENTARIOS[0].COMENTARIO == null || requis.COMENTARIOS[0].COMENTARIO == "null"){
                        requisiciones[index].COMENTARIOS.COMENTARIO = "Sin comentarios - " + requis.FECHA_REQ;
                    }
                    else {
                        requisiciones[index].COMENTARIOS.COMENTARIO = requis.COMENTARIOS[0].COMENTARIO + " - " + requis.FECHA_REQ;
                    }
                }) ;                
                console.log(response.data.data[0].STATUS);
            }).catch(error => {
                console.log(error);
            });
        },

       crearTabla: function(){
        //Limpiar la tabla si ya tiene datos
        if(this.table != ""){
            this.table.destroy();
        }
        console.log(this.requisiciones);
        this.table = $("#datatable-myrequisiciones").DataTable({
            responsive: true,
            fixedColumns: true,
            data: this.requisiciones,            
            columns: [
                {data: 'FECHA_REQ'},
                {data: 'FOLIO',
                    render: function (data, type, row) {
                        if(row.STATUS == '2'){
                            return `<div><a class="editar-requi" key="${data}" href="#">${data}</a></div>`;
                        }else{
                            return `<div><a>${data}</a></div>`;
                        }
                    }
                },
                {data: 'PUESTO'},
                {data: 'SOLICITANTE'},
                {data: 'DEPARTAMENTO', className: "text-wrap"},
                {data: '8', className: 'dt-center', render: function(data, type, row, meta){
                    if(data == "1"){
                        return `<div><a>Vindgroup</a></div>`;
                    }else if(data == "2"){
                        return `<div><a>Visus</a></div>`;
                    }else if(data == "3"){
                        return `<div><a>Zona Epi</a></div>`;
                    }
                    else if(data == "4"){
                        return `<div><a>Salvacon</a></div>`;
                    }
                }},
                {data: 'FECHA_LIMITE'},
                {data: 'OBSERVACIONES', className: "text-wrap"},
                {data: 'STATUS', className: 'dt-center', render: function(data, type, row, meta){
                    if(data == "2"){
                        return `<span class="badge rounded-pill bg-light-warning text-warning font-size-sm">Pendiente</span>`;
                    }else if(data == "1"){
                        return `<span class="badge rounded-pill bg-light-success text-success font-size-sm">Aprobada</span>`;
                    }else if(data == "0"){
                        return `<span class="badge rounded-pill bg-light-danger text-danger font-size-sm">Rechazada</span>`;
                    }
                }},
                {data: 'COMENTARIOS', className: "text-wrap",
                    render: function (data, type, row) {
                        if(data.length > 0){
                            let list = `<ul>`;
                            data.forEach(element => {
                                if(element.COMENTARIO == null || element.COMENTARIO == "null"){
                                    list += `<li>Sin comentarios - ${element.FECHA_CREACION}</li>`;
                                }else{
                                    list += `<li>${element.COMENTARIO} - ${element.FECHA_CREACION}</li>`;
                                }
                            });
                            list += `</ul>`;
                            return list;
                        }else{
                            return "Sin comentarios";
                        }
                    },
                },
                {data: 'ITEMS', render: function(data, type, row, meta){              
                    let codigo = ``;
                    codigo +=`
                    <div class="table-responsive-xl">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><b>ITEM</th>
                                    <th><b>Descripcion</th>
                                    <th><b>Critico</th>
                                    <th><b>Categoria</th>
                                    <th><b>¿El producto o servicio es Nuevo?</th>
                                    <th><b>Rubro de gasto</th>
                                    <th><b>Actividad<br></th>
                                    <th><b>Código</th>
                                    <th><b>Cantidad</th>
                                    <th><b>Unidad</th>
                                    <th><b>Precio Unitario</th>
                                    <th><b>Importe</th>
                                    <th><b>Criterios de aceptación</th>
                                    <th><b>Archivos</th>
                                </tr>
                            </thead>`;
                    data.forEach((item, index) => {
                        if(item.CRITICO == "0"){
                            // console.log(item);
                            var critico = "No";
                        }else if(item.CRITICO == "1"){
                            var critico = "Si";
                        }
                        if(item.NUEVO == "0"){
                            // console.log(item);
                            var nuevo = "No";
                        }else if(item.NUEVO == "1"){
                            var nuevo = "Si";
                        }
                        var archivos = [];
                        if(item.ARCHIVOS.length > 0){                                
                            for(let i = 0; i < item.ARCHIVOS.length; i++){
                                archivos += `<a class="mr-3" href="${GLOBAL_PUBLIC_REPO}/${item.ARCHIVOS[i].ARCHIVO}" target="_blank">${item.ARCHIVOS[i].NOMBRE}</a>`;
                            }   
                             
                        }else{
                            archivos = "Sin archivos adjuntos";
                        }
                        codigo += `
                                        <tr>
                                            <td>${index+1}</td>
                                            <td>${item.DESCRIPCION}</td>
                                            <td>${critico}</td>
                                            <td>${item.CATEGORIA_COMPRA}</td>
                                            <td>${nuevo}</td>
                                            <td>${item.RUBRO_GASTO}</td>
                                            <td>${item.ACTIVIDAD}</td>
                                            <td>${item.CODIGO}</td>
                                            <td>${item.CANTIDAD}</td>
                                            <td>${item.UNIDAD}</td>
                                            <td>${item.PRECIO_UNITARIO}</td>
                                            <td>${item.IMPORTE}</td>
                                            <td>${item.CRITERIOS_ACEPTACION}</td>
                                            <td>${archivos}</td>
                                       `;
                    

                    });
                    codigo += ` </tr>
                    </table>
                    </div>`
                    return codigo;                        
                }},

                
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
            pageLength: 100,
        })
    },

        show_modal_editar: function(folio, id){
            this.folio = folio;
            this.idRequi = id;            
            this.validarRequisicion(id, 1);
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            if (folio != 0) {
                $("#modal-editar-requi").modal("show");
                $("#modal-editar-requi").find(".modal-title").html("Editar requisición");
                this.op_nuevo_requi = "existente";
                this.obtenerbyfolio(folio);
            } else {
                $("#modal-editar-requi").modal("show");

            }
            KTApp.unblockPage();
        },

        obtenerbyfolio: async function(folio){
            let th = this;
            this.archivos = [];
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/obtener_requision_folio/?folio="+folio)
                .then(response => {
                    //console.log(response);
                    if(response.data.response === "error") return;
                    this.empresa_selected = response.data.data[0].NOMBRE_EMPRESA; 
                    if (this.empresa_selected == 1){
                        this.empresa_selected = "Vindgroup";
                        this.empresa_guardar = 1;
                    }
                    if (this.empresa_selected == 2){
                        this.empresa_selected = "Visus";
                        this.empresa_guardar = 2;
                    }
                    if (this.empresa_selected == 3){
                        this.empresa_selected = "Zona Epi";
                        this.empresa_guardar = 3;
                    }
                    if (this.empresa_selected == 4){
                        this.empresa_selected = "Salvacon";
                        this.empresa_guardar = 4;
                    }                   
                    console.log(response.data.data[0].NOMBRE_EMPRESA);
                    let {FECHA_REQ, PUESTO, SOLICITANTE, DEPARTAMENTO, EMPRESA, FECHA_LIMITE, CRITERIOS_ACEPTACION, DESCRIPCION, CATEGORIA_COMPRA, CANTIDAD, UNIDAD, OBSERVACIONES, ARCHIVOS, ID_PROYECTO, ID_JEFE, ITEM, ITEMS, FOLIO, ID_REQUI} = response.data.data[0];
                    $("#fecha_req").val(FECHA_REQ);
                    $("#puesto").val(PUESTO);
                    $("#solicitante").val(SOLICITANTE);
                    $("#departamento").val(DEPARTAMENTO);
                    $("#empresa").val(response.data.data[0].NOMBRE_EMPRESA);
                    $("#fecha_limite").val(FECHA_LIMITE);
                    $("#criterios").val(CRITERIOS_ACEPTACION);
                    $("#fecha_actualizacion").val(th.fecha);
                    $("#descripcion").val(DESCRIPCION);
                    $("#categoria").val(CATEGORIA_COMPRA);
                    $("#cantidad").val(CANTIDAD);
                    $("#unidad").val(UNIDAD);
                    $("#observaciones").val(OBSERVACIONES);
                    th.archivos = ARCHIVOS;
                    $("#archivos").val(ARCHIVOS);
                    th.editar_campo.FECHA_LIMITE = FECHA_LIMITE;
                    th.editar_campo.CRITERIOS_ACEPTACION = CRITERIOS_ACEPTACION;
                    th.editar_campo.DESCRIPCION = DESCRIPCION;
                    th.editar_campo.CATEGORIA_COMPRA = CATEGORIA_COMPRA;
                    th.editar_campo.CANTIDAD = CANTIDAD;
                    th.editar_campo.UNIDAD = UNIDAD;
                    th.editar_campo.OBSERVACIONES = OBSERVACIONES;
                    th.editar_campo.ID_PROYECTO = ID_PROYECTO;
                    th.editar_campo.FOLIO_REQ = FOLIO;
                    th.editar_campo.ID_REQUI = ID_REQUI;
                    this.op_proyectos = ID_PROYECTO;
                    this.op_colaborador = ID_JEFE;
                    this.numero_items = parseInt(this.numero_items);     
                    this.ITEMS = ITEMS;
                    this.ITEMS.forEach((item, index) => {
                        if (item.CRITICO == 0){
                            this.ITEMS[index].CRITICO = false;
                        }
                        else{
                            this.ITEMS[index].CRITICO = true;
                        }
                        if (item.NUEVO == 0){
                            this.ITEMS[index].NUEVO = false;
                        }
                        else{
                            this.ITEMS[index].NUEVO = true;
                        }
                    });
                    this.numero_items = this.ITEMS.length;
                    this.ITEMS.forEach((item, index) => {
                        setTimeout(() => {
                            this.dropzone_files_requi = new Dropzone('#dropzone_archivos'+index,{
                                url: GLOBAL_APISERVER + '/private/vindgroup/upload_archivos_requisicion/nueva_salvacon/', // Set the url for your upload script location
                                paramName: "myfile", // The name that will be used to transfer the file
                                maxFiles: 100,
                                addRemoveLinks: false,
                                //autoQueue: false, // Make sure the files aren't queued until manually added
                                headers: {
                                    'token': GLOBAL_TOKEN,
                                    'sesion': GLOBAL_SESION
                                },
                                acceptedFiles: "",
                                success : function(file, response) { 
                                    console.log(response);
                                    th.archivosUp.push({FILENAME: response.filename, NAME: response.name, ITEM: index});                                                                    
                                    if(response.response === "success") {
                                        KTApp.blockPage({
                                        overlayColor: '#000000',
                                        state: 'danger',
                                        message: 'Por favor Espera...'
                                        });
                                    }else{
                                        
                                    }
                                    KTApp.unblockPage();
                                }
                            });
                            // Setup the button for remove all file
                            this.button_quitar_archivo = $('#remove_file_dropzone'+index);
                
                            this.dropzone_files_requi.on("addedfile", function(file) {
                                th.button_quitar_archivo.removeClass("d-none");
                                th.file_excel_load = true;
                            });
                        }, "2000") 
                    });
                })
                .catch(error => {
                    console.log(error);
                });
        },

        guardarRequisicion: async function(){
            //Conversiones de las variables CRITICO y NUEVO de los ITEMS
            this.ITEMS.forEach((item, index) => {
                if (item.CRITICO == false){
                    this.ITEMS[index].CRITICO = 0;
                    this.ITEMS[index].CRITERIOS_ACEPTACION = "";
                }
                else{
                    this.ITEMS[index].CRITICO = 1;
                }
                if (item.NUEVO == false){
                    this.ITEMS[index].NUEVO = 0;                    
                }
                else{
                    this.ITEMS[index].NUEVO = 1;
                }  
                this.ITEMS[index].ARCHIVOS = this.archivosUp.filter(archivo => archivo.ITEM == index);
                this.descripcion=this.descripcion+this.$el.querySelector("#descrip"+index).value+". ";              
            });            
            //Validaciones antes de insertar
            if(this.editar_campo.FECHA_LIMITE == "") return toastr.error("Selecciona una fecha límite");
            if(this.editar_campo.DESCRIPCION == "") return toastr.error("La descripción no puede estar vacía");
            if(this.editar_campo.CATEGORIA_COMPRA == "#") return toastr.error("Selecciona una categoría");
            if(this.editar_campo.CANTIDAD == 0) return toastr.error("La cantidad no puede ser 0");
            if(this.editar_campo.UNIDAD == "") return toastr.error("La unidad no puede estar vacía");
            if(this.editar_campo.CRITERIOS_ACEPTACION == "") return toastr.error("Los criterios de aceptación no pueden estar vacios");
            if(this.editar_campo.OBSERVACIONES == "") return toastr.error("Las observaciones no pueden estar vacías");
            let put_data = {
                FOLIO: this.folio,
                FECHA_LIMITE: this.editar_campo.FECHA_LIMITE,
                DESCRIPCION: this.editar_campo.DESCRIPCION,
                CATEGORIA_COMPRA: this.editar_campo.CATEGORIA_COMPRA,
                CANTIDAD: this.editar_campo.CANTIDAD,
                UNIDAD: this.editar_campo.UNIDAD,
                OBSERVACIONES: this.editar_campo.OBSERVACIONES,
                CRITERIOS_ACEPTACION: this.editar_campo.CRITERIOS_ACEPTACION,
                EMPRESA: this.empresa_guardar,
                ID_JEFE: this.op_colaborador,
                ID_PROYECTO: this.op_proyectos,
                ARCHIVOS: this.archivosUp,
                ID_REQUI: this.editar_campo.ID_REQUI,
                FOLIO_REQ: this.editar_campo.FOLIO_REQ,
                HASFILES: this.archivosUp.length > 0 ? true : false,                
                STATUS: this.infoReq.STATUS,
            }
            await axios.put(GLOBAL_APISERVER + "/private/vindgroup/update_requisicion_folio/",put_data)
            .then(response => {
                console.log(response);
                if(response.data.response == "success"){
                    if(this.infoReq.STATUS == 0 || this.infoReq.STATUS == 1){  
                        this.enviarCorreoNotificacionPendiente();
                    }
                    // Swal.fire({
                    //     title: '¡Excelente!',
                    //     text: 'Requisición editada correctamente',
                    //     icon: 'success',
                    //     showConfirmButton: true,
                    //     textConfirmButton: 'Aceptar'
                    // }).then(value => {
                    //     if(value.isConfirmed){
                    //         location.reload();
                    //     }
                    // })
                }else{
                    Swal.fire({
                        title: 'Error',
                        text: 'No se ha podido insertar la requisición, intenta más tarde',
                        icon: 'error',
                        showConfirmButton: true,
                        textConfirmButton: 'Aceptar'
                    });
                }
            }).catch(error => {
                console.log(error);
            });  
            let post_data = this.ITEMS;
            await axios.put(GLOBAL_APISERVER + "/private/vindgroup/update_items_requisicion/", post_data)
            .then(response =>{
                console.log(response);
                if(response.data.response == "success"){
                    Swal.fire({
                        title: '¡Excelente!',
                        text: 'Requisición editada correctamente',
                        icon: 'success',
                        showConfirmButton: true,
                        textConfirmButton: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    })
                }else{
                    Swal.fire({
                        title: 'Error',
                        text: 'No se ha podido insertar la requisición, intenta más tarde',
                        icon: 'error',
                        showConfirmButton: true,
                        textConfirmButton: 'Aceptar'
                    });
                }
            }).catch(error => {
                console.log(error);
            });  
        },
        eliminar_archivo: function(){
            this.button_quitar_archivo.addClass("d-none");
            this.dropzone_files_requi.removeAllFiles(true);
            this.archivosUp = [];
        },
        borrarAllArchivosReq: async function(folio){
            await axios.put(GLOBAL_APISERVER + "/private/vindgroup/delete_all_files/attach_requi/?folio="+folio)
            .then(response => {
                console.log(response);
                if(response.data.response == "success"){
                    Swal.fire({
                        icon: "success",
                        title: "¡Excelente!",
                        text: "Archivos eliminados correctamente",
                        showConfirmButton: true,
                        textConfirmButton: "Aceptar"
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    })
                }
            }).catch(error => {
                console.log(error);
            })
        },
        validarRequisicion: async function(id, option){            
            if (option != 1){
                console.log(id);       
                this.comentario = "";
                this.infoReq = {};
                await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_info_general/requisicion_validar/?id="+id)
                .then(response => {
                    console.log(response);
                    this.infoReq = response.data.data[0];
                    axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_comentarios/requisicion_validar/?id="+this.infoReq.ID_REQUI)
                    .then(response => {
                        console.log(response.data.data);
                        let data = response.data.data;
                        this.comentarios = data;
                        this.comentarios.forEach((comentario, index) => {
                            if(comentario.AUTOR[0] == undefined){
                                console.log(comentario, "no se tiene autor");
                                this.comentarios[index].AUTOR_COMENTARIO = "";
                            }     
                            else{
                                console.log(comentario, "si se tiene autor")
                                this.comentarios[index].AUTOR_COMENTARIO = comentario.AUTOR[0].NOMBRE;
                            }                                           
                        });  
                        this.comentarios.forEach((comentario, index) => {
                            if(comentario.COMENTARIO == null || comentario.COMENTARIO == ""){
                                var coments = this.comentarios.filter((item) => item != comentario);
                                console.log(coments);                            
                                this.comentarios = coments;
                            }                        
                        });  
                        this.comentarios.forEach((comentario, index) => {
                            if(comentario.IMAGEN.IMAGEN == null || comentario.IMAGEN == false){                              
                                this.comentarios[index].IMAGEN_REPO = "assets/media/users/default.jpg";                      
                            }
                            else{
                                this.comentarios[index].IMAGEN_REPO = GLOBAL_PUBLIC_REPO + "/" + comentario.IMAGEN.IMAGEN;
                            }                       
                        }); 
                    })
                    
                    $("#modal-validar_req").modal("show");
                }).catch(error => {
                    console.log(error);
                });
            }
            else{
                console.log(id);       
                this.comentario = "";
                this.infoReq = {};
                await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_info_general/requisicion_validar/?id="+id)
                .then(response => {
                    console.log(response);
                    this.infoReq = response.data.data[0];
                    axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_comentarios/requisicion_validar/?id="+this.infoReq.ID_REQUI)
                    .then(response => {
                        console.log(response.data.data);
                        let data = response.data.data;
                        this.comentarios = data;
                        this.comentarios.forEach((comentario, index) => {
                            if(comentario.AUTOR[0] == undefined){
                                console.log(comentario, "no se tiene autor");
                                this.comentarios[index].AUTOR_COMENTARIO = "";
                            }     
                            else{
                                console.log(comentario, "si se tiene autor")
                                this.comentarios[index].AUTOR_COMENTARIO = comentario.AUTOR[0].NOMBRE;
                            }                                           
                        });  
                        this.comentarios.forEach((comentario, index) => {
                            if(comentario.COMENTARIO == null || comentario.COMENTARIO == ""){
                                var coments = this.comentarios.filter((item) => item != comentario);
                                console.log(coments);                            
                                this.comentarios = coments;
                            }                        
                        });  
                        this.comentarios.forEach((comentario, index) => {
                            if(comentario.IMAGEN.IMAGEN == null || comentario.IMAGEN == false){                              
                                this.comentarios[index].IMAGEN_REPO = "assets/media/users/default.jpg";                      
                            }
                            else{
                                this.comentarios[index].IMAGEN_REPO = GLOBAL_PUBLIC_REPO + "/" + comentario.IMAGEN.IMAGEN;
                            }                       
                        }); 
                    })
                    
                }).catch(error => {
                    console.log(error);
                });
            }

        },
        guardarStatusRequisicon: async function(){
            let th = this;
            await axios.put(GLOBAL_APISERVER + "/private/vindgroup/agregar_comentario/requisicion_compras/?estado="+this.infoReq.STATUS+"&comentario="+this.comentario+"&id="+this.infoReq.ID_REQUI+"&id_colaborador="+this.usuario.ID)
                .then(response => {
                    //console.log(response);
                    if(response.data.response == "success"){
                        Swal.fire({
                            icon: 'success',
                            title: '¡Excelente!',
                            text: 'Comentario agregado correctamente',
                            showConfirmButton: true,
                            textConfirmButton: 'Aceptar'
                        }).then(value => {
                            if(value.isConfirmed){
                               th.enviarCorreoNotificacion();
                               location.reload();
                            }
                        })
                    }else{
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No se ha podido agregar el comentario, intentalo más tarde',
                            textConfirmButton: 'Aceptar'
                        });
                    }
                }).catch(error => {
                    console.log(error);
                });
        },
        enviarCorreoNotificacion: async function(){
            //1 ACEPTADA, 0 RECHAZADA, 2 COMENTARIOS
            let mailToSend = "";
                if(this.infoReq.EMAIL_EMPRESARIAL != ""){
                    mailToSend = this.infoReq.EMAIL_EMPRESARIAL;
                }else{
                    mailToSend = this.infoReq.EMAIL_PERSONAL;
                }
                let post_data = {
                    CORREO_SOLICITANTE: mailToSend,
                    TEXTO_SOLICITANTE: 'Hola, te notificamos que la requisición que realizaste con folio '+this.infoReq.FOLIO+' ha recibido el siguiente comentario: '+this.comentario+', te sugerimos editar la requisición considerando los comentarios adjuntados anteriormente.',
                    ESTADO: 'Pendiente',
                    FOLIO: this.infoReq.FOLIO
                }
                await axios.post(GLOBAL_APISERVER + "/public/usuarios/notificacion_requisicion/actualizada_compras_salvacon/", post_data)
                .then(response => {
                    //console.log(response);
                    if(response.data.status.Messages[0].Status == "success"){
                        Swal.fire({
                            title: '¡Excelente!',
                            text: 'Notificación enviada',
                            icon: 'success',
                            showConfirmButton: true,
                            textConfirmButton: 'Aceptar'
                        }).then(value => {
                            if(value.isConfirmed){
                                location.reload();
                            }
                        })
                    }else{
                        Swal.fire({
                            title: 'Error',
                            text: 'No se ha podido enviar el correo',
                            icon: 'error',
                            confirmButtonText: 'Aceptar'
                        }).then(value => {
                            if(value.isConfirmed){
                                location.reload();
                            }
                        });
                    }
                }).catch(error => {
                    console.log(error);
                });
        },
        enviarCorreoNotificacionPendiente: async function(){
            let post_data = {
                ID_SOLICITANTE: this.usuario.ID,
                DESCRIPCION: this.descripcion,
                FOLIO: this.infoReq.FOLIO,
                ID_AUTORIZADOR: this.op_colaborador,
            }
            await axios.post(GLOBAL_APISERVER + "/public/usuarios/notificacion_requisicion_actualizada_pendiente/", post_data)
            .then(response => {
                //console.log(response);
                if(response.data.status.Messages[0].Status == "success"){
                    Swal.fire({
                        title: '¡Excelente!',
                        text: 'Notificación enviada',
                        icon: 'success',
                        showConfirmButton: true,
                        textConfirmButton: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            // location.reload();
                        }
                    })
                }else{
                    Swal.fire({
                        title: 'Error',
                        text: 'No se ha podido enviar el correo',
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            // location.reload();
                        }
                    });
                }
            }).catch(error => {
                console.log(error);
            });
        },
        generarReporte: async function (r){
            let today = new Date();
            const opciones = { year: 'numeric', month: 'long', day: 'numeric' };            
            let hoy = today.toLocaleDateString('es-MX', opciones);
            hoy[0].toUpperCase() + hoy.substring(1);            
            console.log("hola alberto", r); 
            let empresa = "";
            if(r.ID_EMPRESA == "1"){
                empresa = "VND GROUP";
                this.logo = "./assets/images/logo.png";
            }
            else if(r.ID_EMPRESA == "2"){
                empresa = "SALVACON";
                this.logo = "./assets/images/visus-logo.jpg";
            }
            else if(r.ID_EMPRESA == "3"){
                empresa = "ZONA EPI";
                this.logo = "./assets/images/zona-epi-logo.png";
            }
            else if(r.ID_EMPRESA == "4"){
                empresa = "SALVACON";
                this.logo = "./assets/images/salvacon-logo.png";
            } 
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_imagen_empresa__by_id/?id="+r.ID_EMPRESA+"&empresa="+empresa)
            .then(response => {
                this.especialista = response.data.especialista.NOMBRE + " " + response.data.especialista.APELLIDO_PATERNO + " " + response.data.especialista.APELLIDO_MATERNO;
            }).catch(error => {
                console.log(error);
            });   
            this.autoriza = r.AUTORIZA.NOMBRE + " " + r.AUTORIZA.APELLIDO_PATERNO + " " + r.AUTORIZA.APELLIDO_MATERNO;
            console.log(this.autoriza);
            let reporte = `
            <div class="reporte">
            <table>
                <tr>
                    <th  rowspan="4"><img style="width:40px;" src="${this.logo}" alt=""></th>
                    <th rowspan="2" colspan="2" class="title"> SISTEMA DE GESTIÓN INTEGRAL</th>
                    <td class="restrictions">Código: GS-F01-PRO-S-COS-01</td>
                
                </tr>
                <tr>
                    <td class="restrictions">Versión: 01</td>
                
                </tr>
                <tr>
                    <td rowspan="2" colspan="2" class="title">Requisición de compra</td>
                    <td class="restrictions">Actualización: ${hoy}</td>  
                </tr>
                <tr>
                <td class="restrictions">Página 1 de 1</td>
                </tr>  
            </table>
            <p class="subtitle">Este documento contiene información privada y no puede ser duplicado, modificado o divulgado a terceros sin el consentimiento escrito de Grupo Salvacon. La única copia controlada de este documento está en el Sistema de Gestión Integral de las empresas que lo conforman.</p>
            <br>
            <br>
            <table>
                <tr rowspan="2"> 
                <th colspan="1" class="left">Fecha:</th>
                <td colspan="3" class="campo">${r.FECHA_REQ}</td>

                <th colspan="2" class="left">Folio:</th>
                <td colspan="4" class="campo">${r.FOLIO}</td>

                    <th colspan="2" class="left">Puesto del solicitante:</th>
                    <td colspan="4" class="campo">${r.PUESTO}</td>

                    <th colspan="2" class="left">Solicitante:</th>
                    <td colspan="4" class="campo">${r.SOLICITANTE}</td>

                    <th colspan="2" class="left">Departamento:</th>
                    <td colspan="4" class="campo">${r.DEPARTAMENTO}</td>
                </tr>
                <tr rowspan="2"> 
                    <th  colspan="1" class="left" >Empresa:</th>
                    `; 
                if(r.ID_EMPRESA == "1"){
                    reporte += ` 
                    <td colspan="3" class="campo">VND GROUP</td>
                    `; 
                }
                else if(r.ID_EMPRESA == "2"){
                    reporte += ` 
                    <td colspan="3" class="campo">VISUS</td>
                    `; 
                }
                else if(r.ID_EMPRESA == "3"){
                    reporte += ` 
                    <td colspan="3" class="campo">ZONA EPI</td>
                    `; 
                }
                else if(r.ID_EMPRESA == "4"){
                    reporte += ` 
                    <td colspan="3" class="campo">SALVACON</td>
                    `; 
                }                    
                reporte += `

                    <th  colspan="4" class="left" >Comprador:</th>
                    <td colspan="4" class="campo">${this.especialista}</td>

                    <th  colspan="6" class="left" >¿Requiere Orden de Compra?:</th>
                    <td colspan="2" class="campo"></td>

                    <th  colspan="4" class="left" >Forma de pago:</th>
                    <td colspan="4" class="campo"></td>
                </tr>
                <tr> 
                    <th class="left" colspan="2">Fecha límite:</th>
                    <td class="campo" colspan="2">${r.FECHA_REQ}</td> `;
                if (r.STATUS == 1 || r.STATUS == "1"){
                    reporte += `
                    <td class="campo" colspan ="25">Aprobada vía Clever</td>
                    `;                    
                }
                reporte +=    `                   
                </tr>
                <tr rowspan="2"> 
                    <th  colspan="2" class="left" >ITEM:</th>                    
                    <th  colspan="2" class="left" >DESCRIPCION</th>                    
                    <th  colspan="2" class="left" >CATEGORÍA</th>                    
                    <th  colspan="2" class="left" >¿ES NUEVO?</th>                    
                    <th  colspan="2" class="left" >RUBRO DE GASTO</th>                    
                    <th  colspan="2" class="left" >ACTIVIDAD</th>
                    <th  colspan="2" class="left" >CÓDIGO</th>
                    <th  colspan="2" class="left" >CANTIDAD</th>                    
                    <th  colspan="2" class="left" >UNIDAD</th>
                    <th  colspan="2" class="left" >PRECIO UNITARIO</th>
                    <th  colspan="2" class="left" >IMPORTE</th>
                    <th  colspan="2" class="left" >CRITERIOS DE ACEPTACIÓN</th>
                    <th  colspan="2" class="left" >¿EL PRODUCTO O SERVICIO CUMPLE?</th>
                    <th  colspan="2" class="left" >OBSERVACIONES</th>
                </tr>`;
                this.importe = 0;
            r.ITEMS.forEach((items, index) => { 
                if (items.IMPORTE === null){
                    this.importe += 0;
                }
                else{
                    this.importe += parseInt(items.IMPORTE);
                }     

                reporte += `                
                <tr rowspan="2"> 
                    <td  colspan="2" class="campo" >${index+1}</td>                    
                    <td  colspan="2" class="campo" >${items.DESCRIPCION}</td>                         
                    <td  colspan="2" class="campo" >${items.CATEGORIA_COMPRA}</td> 
                `;   
                if (items.NUEVO === 1){
                    reporte += `              
                    <td  colspan="2" class="campo" >Si</td>      
                    `;
                } else{
                    reporte += `              
                    <td  colspan="2" class="campo" >No</td>      
                    `;
                }                                     
                reporte += `                           
                    <td  colspan="2" class="campo" >${items.RUBRO_GASTO}</td>                            
                    <td  colspan="2" class="campo" >${items.ACTIVIDAD}</td> 
                    `;  
                if (items.CODIGO === null){
                    reporte += `              
                    <td  colspan="2" class="campo" ></td>      
                    `;
                } else{
                    reporte += `              
                    <td  colspan="2" class="campo" >${items.CODIGO}</td>      
                    `;
                }                                 
                    reporte += `                
                    <td  colspan="2" class="campo" >${items.CANTIDAD}</td>                      
                    <td  colspan="2" class="campo" >${items.UNIDAD}</td>    
                    `;      
                if (items.PRECIO_UNITARIO === null){
                    reporte += `              
                    <td  colspan="2" class="campo" >0</td>      
                    `;
                } else{
                    reporte += `              
                    <td  colspan="2" class="campo" >${items.PRECIO_UNITARIO}</td>      
                    `;
                }   
                if (items.IMPORTE === null){
                    reporte += `              
                    <td  colspan="2" class="campo" >0</td>      
                    `;
                } else{
                    reporte += `              
                    <td  colspan="2" class="campo" >${items.IMPORTE}</td>      
                    `;
                }                                                                                    
                    reporte += `                     
                    <td  colspan="2" class="campo" >${items.CRITERIOS_ACEPTACION}</td>                    
                    <td  colspan="2" class="campo" ></td>                    
                    <td  colspan="2" class="campo" ></td>                    
                </tr>                
                `;
            });    
            reporte +=   `                
            <tr rowspan="2"> 
                <td  colspan="18" class="campo"></td>                    
                <td  colspan="2" class="campo">TOTAL</td>                         
                <td  colspan="2" class="campo">${this.importe}</td>                                         
            </tr>                
            `;       
            reporte += `  
            </table>
                <br>
                <br>
                <p></p>
                <br>
                <br>
                <table> 
                    <tr>                   
                        <th class="center" colspan="4">ELABORA</th>                      
                        <th class="center" colspan="4">AUTORIZA</th>                                                                                       
                    </tr>
                    <tr>
                        <td colspan="2">${r.SOLICITANTE}</td>
                        <td colspan="2"></td>
                        <td colspan="2">${this.autoriza}</td>                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td colspan="2">NOMBRE</td>
                        <td colspan="2">FIRMA</td>
                        <td colspan="2">NOMBRE</td>                        
                        <td colspan="2">FIRMA</td>
                    </tr>
                </table>
                <br>
                `;
            this.reporte = reporte;

            $("#modal-imprimir").modal("show");
        },
        print_comprobante: function () {
            $('#reporte').printThis({
                debug : false,
                importCSS: false,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
                loadCSS: "./assets/css/style.doc.zona.epi.css",
                base: true,
            });
        },
    }
});