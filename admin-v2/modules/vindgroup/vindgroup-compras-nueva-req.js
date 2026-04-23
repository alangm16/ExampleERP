axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        dataRequisicion: {TODAY: moment().format('YYYY-MM-DD'),PUESTO_S: ''},
        infoSolicitante: [],
        fechaLimite: '',
        proyectos_requi: [],
        op_proyectos: {selected: ''},
        op_colaborador: {selected: ''},
        op_colaboradorID: 0,
        op_colaboradorRespaldo: {selected: ''},
        op_colaboradorIDRespaldo: 0,
        folio: '',
        dropzone_files_requi: "",
        button_quitar_archivo: "",
        archivosUp: [],
        numero_items: 1,
        item_extra: 1,
        arregloItems: [],
        descripcion: "",
        folio: "",
        folioID: "",
        folioNuevo: "",
        foliosUtilizados: [],
        empresas: [],
        empresa: "",
        empresa_selected: "",
        empresa_guardar: "",
        item: 0,
        importe: [],
        actividades: [],
        criticos: [], 
        jefa: [],
        supervisor: [],
        colaboradores: [],
        colaboradoresFiltrados: [],
        colabNombres: [],
        correoAutoriza: "",
        personaAutoriza: ""
    },
    mounted: async function () {
        window.addEventListener('beforeunload', this.confirmExit)
        if(correo){
            await this.obtenerInfoEmpleado(correo);
            this.obtenerNuevoFolio();
            this.obtener_proyectos();            
            this.obtener_colaboradores();    
        }
        // DROPZONE FILE
        let th = this;
        this.dropzone_files_requi = new Dropzone('#dropzone_archivos_requi0',{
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
        this.button_quitar_archivo = $('#remove_file_dropzone0');

        this.dropzone_files_requi.on("addedfile", function(file) {
            th.button_quitar_archivo.removeClass("d-none");
            th.file_excel_load = true;
        });
        $("#select_colaboradores").on("changeSelect2", (event, value) => {
            th.op_colaboradorID = value;
            const selected = th.colaboradoresFiltrados.find(colabs => colabs.ID === th.op_colaboradorID)
            if (selected) {
                th.op_colaborador = selected.JEFE;
                th.personaAutoriza = selected.JEFE;
                th.correoAutoriza = selected.EMAIL_EMPRESARIAL;
            }
            th.$forceUpdate();
          });
    },
    methods: {
        confirmExit(event) {
            event.preventDefault()
            event.returnValue = ''
          },
        beforeDestroy() {
          window.removeEventListener('beforeunload', this.confirmExit)
        },
        vincularItems: function(idItem, indice){
            let th = this;
            console.log(idItem);
            console.log(indice);    
            console.log(this.$el.querySelector("#checkfact"+indice).checked) ;
            if (this.$el.querySelector("#checkfact"+indice).checked == true)           {
                this.criticos[indice] = true;
            }
            else{
                this.criticos[indice] = false;
            }
            this.$forceUpdate();           

                    
            // setTimeout(() => {
            //     if(document.getElementById('checkbox'+indice).checked==true){
            //         this.itemsSelected.forEach(item => {
            //             if(item.ID_ITEM==idItem){
            //                 item.ESTADO=0;
            //             }
            //         });
            //     } else {
            //         this.itemsSelected.forEach(item => {
            //             if(item.ID_ITEM==idItem){
            //                 item.ESTADO=1;
            //             }
            //         });
            //     }
            // }, 1000);            
            // console.log(this.itemsSelected);
        },
        obtenerNuevoFolio: async function (){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/nuevo_folio_requision/")
            .then(response => {
                //console.log(response);
                this.folio = response.data;
                this.folio.forEach((fol, index) => {                    
                    this.foliosUtilizados.push(fol.FOLIO);
                });
                console.log("folio",this.folio); 
                this.folioID = this.folio[this.folio.length-1];
                console.log(this.folioID);
                //Generación del nuevo folio
                let folioRec = this.folioID.FOLIO.split('-');
                let num = Number(folioRec[0])+1
                console.log(num);
                var currentTime = new Date();
                let year = currentTime.getFullYear()
                console.log(year);
                let folionuevo = num+"-RC-GS-"+year;
                console.log(folionuevo);
                this.folioNuevo = folionuevo;                            
                this.item = parseInt(this.folioID.ID)+1;
                // let empresa = folioRec[1];
                // this.folio = num+"-"+empresa+'-'+moment().format('YY');
            }).catch(error => {
                console.log(error);
            });
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/empresas_salvacon/")
            .then(response => {
                console.log("empresas",response.data);
                response.data.forEach(element => {
                    this.empresas.push(element.NOMBRE);
                });                
                console.log("nombres empresas",this.empresas,"empresa", this.dataRequisicion.EMPRESA);
            }).catch(error => {
                console.log(error);
            });            
        },
        eliminar_items: async function (){
            if (this.numero_items == 1){

            }
            else{
                this.numero_items = this.numero_items - 1;
            }            
        },
        agregarItem: function(extra){
            let th = this; 
            for(let i=0; i<extra; i++){
            let numItemTemp = this.numero_items;        
            this.numero_items += 1;
            // console.log(numItemTemp);
            // console.log($('#dropzone_archivos_requi'+numItemTemp).length);
            setTimeout(() => {
                this.dropzone_files_requi = new Dropzone('#dropzone_archivos_requi'+numItemTemp,{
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
                        th.archivosUp.push({FILENAME: response.filename, NAME: response.name, ITEM: numItemTemp});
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
                this.button_quitar_archivo = $('#remove_file_dropzone'+numItemTemp);
    
                this.dropzone_files_requi.on("addedfile", function(file) {
                    th.button_quitar_archivo.removeClass("d-none");
                    th.file_excel_load = true;
                });
            }, "2000")
        }
            this.item_extra = 1;            
        },
        obtenerInfoEmpleado: async function(correo){
            this.correoSol = correo;
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/get_info_empleado/requisiciones/?mail="+correo)
            .then(response => {
                //console.log(response);
                this.infoSolicitante = response.data.data;
                console.log(this.infoSolicitante);
                this.dataRequisicion.PUESTO_S = this.infoSolicitante.SOLICITANTE.PUESTO;
                this.dataRequisicion.SOLICITANTE = this.infoSolicitante.SOLICITANTE.SOLICITANTE;
                this.dataRequisicion.ID_PUESTO_SOLICITANTE = this.infoSolicitante.SOLICITANTE.ID_PUESTO;
                this.dataRequisicion.DEPARTAMENTO = this.infoSolicitante.SOLICITANTE.DEPARTAMENTO;
                this.dataRequisicion.EMPRESA = this.infoSolicitante.SOLICITANTE.EMPRESA;                
                this.dataRequisicion.JEFE = this.infoSolicitante.AUTORIZA.ID;
                this.dataRequisicion.ID_JEFE = this.infoSolicitante.AUTORIZA.JEFE;
                this.op_colaborador = this.dataRequisicion.ID_JEFE;
                this.op_colaboradorID = this.dataRequisicion.JEFE;
                this.correoAutoriza = this.infoSolicitante.AUTORIZA.EMAIL_EMPRESARIAL;
                this.personaAutoriza = this.infoSolicitante.AUTORIZA.JEFE;
                //Generación del nuevo folio
                let folioRec = this.infoSolicitante.FOLIO.FOLIO.split('-');
                let num = Number(folioRec[0])+1;
                let empresa = folioRec[1];
                this.folio = num+"-"+empresa+'-'+moment().format('YY');

                if (this.dataRequisicion.EMPRESA == "SALVACON"){
                    this.empresa_selected = "Salvacon";
                    this.empresa_guardar = 4;
                }
                if (this.dataRequisicion.EMPRESA == "VND GROUP"){
                    this.empresa_selected = "Vindgroup";
                    this.empresa_guardar = 1;
                }
                if (this.dataRequisicion.EMPRESA == "ZONA EPI"){
                    this.empresa_selected = "Zona Epi";
                    this.empresa_guardar = 3;
                }
                if (this.dataRequisicion.EMPRESA == "VISUS"){
                    this.empresa_selected = "Visus";
                    this.empresa_guardar = 2;
                }
            }).catch(error => {
                console.log(error);
            });
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/jefa_viridiana/")
            .then(response => {
                console.log("response",response);
                this.jefa = response.data.JEFA[0];
                this.supervisor = response.data.SUPERVISOR[0];
                // if (this.dataRequisicion.PUESTO_S.match(/COORDINADOR.*/)) {
                //     console.log("tienes un coordinador");                    
                //     this.dataRequisicion.JEFE = this.supervisor.JEFA;    
                //     this.dataRequisicion.ID_JEFE = this.supervisor.ID ; 
                // }
            }).catch(error => {
                console.log(error);
            })
        },
        obtener_proyectos: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/proyectos_filtrados/requisicion/")
                .then(response => {
                    if(response.data.response === "error") return;
                    console.log("response proyectos requi",response.data);
                    this.proyectos_requi = response.data;
                    this.$nextTick(() => {
                        $('#select_usuarios').select2({
                            placeholder: "Elige un proyecto"
                        });
                        $('#select_usuarios').on("change", function (e) { 
                            th.op_proyectos.selected = $(this).val();
                        });
                    })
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
                this.colaboradoresFiltrados = [];
                this.colaboradores = response.data;
                this.colaboradoresFiltrados = this.colaboradores.filter(colabs => colabs.PUESTO === "DIRECTOR OPERATIVO" || colabs.PUESTO === "DIRECTOR COMERCIAL" || colabs.PUESTO === "DIRECCIÓN QHSE" || colabs.PUESTO === "DIRECCIÓN ACADÉMICA" || colabs.PUESTO === "DIRECTOR DE FINANZAS" || colabs.PUESTO === "SUPERVISOR DE OPERACIONES" || colabs.PUESTO === "PROJECT MANAGER" || colabs.JEFE === this.infoSolicitante.AUTORIZA.JEFE);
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
                 this.$nextTick(() => {
                     $('#select_colaboradores').select2({
                         placeholder: "Elige a la persona que autoriza"
                     });
                     $('#select_colaboradores').on("change", function (e) { 
                         th.op_colaborador.selected = $(this).val();

                         var selectedValue = $(this).val();
                        $(this).trigger("changeSelect2", [selectedValue]);
                     });
                     $('#select_colaboradores').val(parseInt(this.infoSolicitante.AUTORIZA.ID)).trigger("change");
                 })
            }).catch(error => {
                console.log(error);
            });
        },
        onChangeJ(index) {
            if (this.$el.querySelector("#actividad"+index).value == "Gastos Operativos: Viáticos"){                     
                    this.op_colaboradorRespaldo = this.op_colaborador;
                    this.op_colaboradorIDRespaldo = this.op_colaboradorID;
                    this.op_colaborador = this.jefa.JEFA;
                    this.op_colaboradorID = this.jefa.ID;
                    this.correoAutoriza = this.jefa.EMAIL_EMPRESARIAL;   
                    this.personaAutoriza = this.jefa.JEFA;  
                    $('#select_colaboradores').prop('disabled', true).val(this.op_colaboradorID).trigger('change');
            }
            else{          
                this.op_colaborador = this.dataRequisicion.ID_JEFE;
                this.op_colaboradorID = parseInt(this.dataRequisicion.JEFE);  
                this.correoAutoriza =  this.infoSolicitante.AUTORIZA.EMAIL_EMPRESARIAL; 
                this.personaAutoriza =  this.infoSolicitante.AUTORIZA.JEFE;         
                $('#select_colaboradores').prop('disabled', false).val(parseInt(this.dataRequisicion.JEFE)).trigger('change');
            }
        },
        onChangeE() {
            console.log("hola alberto");
            this.colaboradores = [];
            this.colabNombres = [];
            if (this.empresa_selected == "Salvacon"){
                this.empresa_guardar = 4;                
                axios.get(GLOBAL_APISERVER + "/private/vindgroup/colaboradores_by_empresa/?empresa=SALVACON")
                .then(response => {                              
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
                }).catch(error => {
                    console.log(error);
                });
            }
            else if (this.empresa_selected == "Vindgroup"){
                this.empresa_guardar = 1;
                axios.get(GLOBAL_APISERVER + "/private/vindgroup/colaboradores_by_empresa/?empresa=VND GROUP")
                .then(response => {                                        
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
                }).catch(error => {
                    console.log(error);
                });
            }
            else if (this.empresa_selected == "Zona Epi"){
                this.empresa_guardar = 3;
                axios.get(GLOBAL_APISERVER + "/private/vindgroup/colaboradores_by_empresa/?empresa=ZONA EPI")
                .then(response => {                                        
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
                }).catch(error => {
                    console.log(error);
                });
            }
            else if (this.empresa_selected == "Visus"){
                axios.get(GLOBAL_APISERVER + "/private/vindgroup/colaboradores_by_empresa/?empresa=VISUS")
                .then(response => {                                        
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
                }).catch(error => {
                    console.log(error);
                });
                this.empresa_guardar = 2;
            }
            this.$forceUpdate();

        }, 
        onChangeH() {
            for (var i = 0; i < this.numero_items; i++) {
                var myBox1 = this.$el.querySelector("#cantidad"+i).value;
                var myBox2 = this.$el.querySelector("#precio"+i).value;
                let myResult = 0;
                myResult = myBox1*myBox2;
                this.importe[i] = myResult;
                console.log(this.importe[i]);
                this.$forceUpdate();
            }

        },  
        verificarFolios: async function (){
            console.log("hola alberto"),
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/nuevo_folio_requision/")
            .then(response => {
                //console.log(response);
                this.folio = response.data;
                this.folio.forEach((fol, index) => {                    
                    this.foliosUtilizados.push(fol.FOLIO);
                });
            }).catch(error => {
                console.log(error);
            });
        },
        guardarRequisicion: async function(){
            let th = this;
            this.$forceUpdate();
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'danger',
                message: 'Por favor Espera...'
              });
            await this.verificarFolios();
            if(this.foliosUtilizados.includes(this.folioNuevo)){
                console.log("este folio ya esta ocupado");
                Swal.fire({
                    title: 'Error',
                    text: 'El folio que desea guardar ya ha sido utilizado previamente',
                    icon: 'error',
                    showConfirmButton: true,
                    textConfirmButton: 'Aceptar'
                });
                KTApp.unblockPage(); 
            }    
            else{       
            this.arregloItems=[];
            //Validaciones antes de insertar
            if(this.dataRequisicion.TODAY == ""){
                KTApp.unblockPage(); 
                return toastr.error("La fecha de la requisición no puede estar vacía");
            } 
            if(this.fechaLimite == ""){
                KTApp.unblockPage();
                return toastr.error("La fecha límite no puede estar vacía");
            } 
            if(this.op_proyectos.selected == ""){
                this.op_proyectos.selected = null
                console.log(this.op_proyectos.selected);
            }
            let post_data = {
                ID_SOLICITANTE: this.infoSolicitante.SOLICITANTE.ID,
                ID_JEFE: this.op_colaboradorID,
                ID_PROYECTO: this.op_proyectos.selected,
                FECHA_REQ: this.dataRequisicion.TODAY,
                FOLIO: this.folioNuevo,
                FECHA_LIMITE: this.fechaLimite,
                EMPRESA: this.empresa_guardar,
            }
            for (var i = 0; i < this.numero_items; i++) {
                var esCritico = "";
                if (this.$el.querySelector("#checkfact"+i).checked) {
                    esCritico = 1;
                } else {
                    esCritico = 0;
                }
                if(this.$el.querySelector("#codigo"+i).value === ""){
                    var codigo = null;
                }else{
                    var codigo = this.$el.querySelector("#codigo"+i).value;
                }
                if(this.$el.querySelector("#precio"+i).value === ""){
                    var precio = null;
                }
                else{
                    var precio = this.$el.querySelector("#precio"+i).value;
                }
                if(this.importe[i] == 0){
                    this.importe[i] = null
                }
                console.log(codigo, precio);
                console.log(this.importe[i]);
                if(this.$el.querySelector("#descrip"+i).value == '') {
                    KTApp.unblockPage();
                    return toastr.error("Hay una descripción faltante en un ítem");
                }                    
                if(this.$el.querySelector("#actividad"+i).value == ''){                    
                    KTApp.unblockPage(); 
                    return toastr.error("Hay una actividad faltante en un ítem");
                } 
                if(this.$el.querySelector("#categoria"+i).value == '#'){
                    KTApp.unblockPage();
                    return toastr.error("Selecciona una categoría faltante en un ítem");
                } 
                if(this.$el.querySelector("#cantidad"+i).value == ""){
                    KTApp.unblockPage();
                    return toastr.error("Hay una cantidad faltante en un ítem");
                } 
                if(this.$el.querySelector("#unidad"+i).value == ""){
                    KTApp.unblockPage();
                    return toastr.error("Hay una unidad faltante en un ítem"); 
                }           
                let dataelement = {
                    DESCRIPCION: this.$el.querySelector("#descrip"+i).value,
                    ACTIVIDAD: this.$el.querySelector("#actividad"+i).value,
                    CRITICO: esCritico,
                    IMPORTE: this.importe[i],
                    CATEGORIA_COMPRA: this.$el.querySelector("#categoria"+i).value,
                    CANTIDAD: this.$el.querySelector("#cantidad"+i).value,
                    CODIGO: codigo,
                    PRECIO: precio,
                    UNIDAD: this.$el.querySelector("#unidad"+i).value,
                    CRITERIOS_ACEPTACION: this.$el.querySelector("#criteriosAc"+i).value,
                    ARCHIVOS: this.archivosUp.filter(archivo => archivo.ITEM == i),
                    HASFILES: this.archivosUp.filter(archivo => archivo.ITEM == i).length > 0 ? true : false,
                }
                this.descripcion=this.descripcion+this.$el.querySelector("#descrip"+i).value+". ";
                this.arregloItems.push(dataelement);
                
            }
            post_data.ITEMS = this.arregloItems;
            console.log(post_data);
            
            // console.log(this.descripcion);            
            await axios.post(GLOBAL_APISERVER + "/private/vindgroup/agregar_requisicion/compras_salvacon/", post_data)
            .then(response => {
                console.log(response);
                if(response.data.response == "success"){
                    Swal.fire({
                        title: '¡Excelente!',
                        text: 'Requisición solicitada',
                        icon: 'success',
                        showConfirmButton: true,
                        textConfirmButton: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            th.sendEmailBoss();
                            // location.reload();
                        }
                    })
                }else{
                    Swal.fire({
                        title: 'Error',
                        html: response.data.message,
                        icon: 'error',
                        showConfirmButton: true,
                        textConfirmButton: 'Aceptar'
                    });
                }
            }).catch(error => {
                console.log(error);
            });
            KTApp.unblockPage();
        }
        },
        sendEmailBoss: async function(){
            let post_data = {
                MAIL_JEFE: this.correoAutoriza,
                NOMBRE_JEFE: this.personaAutoriza,
                NOMBRE_SOLICITANTE: this.infoSolicitante.SOLICITANTE.SOLICITANTE,
                FOLIO: this.folioNuevo,
                DESCRIPCION: this.descripcion
            }
            await axios.post(GLOBAL_APISERVER + "/public/usuarios/requisicion_creada/notificacion_jefe/compras_salvacon/",post_data)
            .then(response => {
                console.log(response);
                if(response.status == 200){
                    Swal.fire({
                        title: '¡Excelente!',
                        text: 'Correo enviado',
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
                    })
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
    }
});