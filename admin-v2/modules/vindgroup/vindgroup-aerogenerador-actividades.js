axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
      wtg: {},
      id: null,
      id_proy: null,
      proyecto: {},
      actividades: {},
      repo: GLOBAL_REPOSERVER + '/public/',
      id_tab: null,
      filter: '',
      evidencias: {},
      evidenciasLength: 0,
      WTGNumeros: [],
      nuevoNombre: ""
    },
    mounted: async function() {
        this.id_tab=id_tab;
        let th = this;
        if(id) {
            this.id = id;
            this.id_proy = id_proy;                        
        }
        await this.evidenciaCheck();
        this.obtener_wtg();
        this.obtener_servicio();
        this.obtener_actividades();
        $("#clevercloud-loading").hide();
        $("#informacion-mostrada").on("click", ".ver-cliente", function() {
            th.show_modal_cliente();
        });

        $("#informacion-mostrada").on("click", ".ver-parque", function() {
            th.show_modal_parque();
        });                 
    },
    methods: {
        obtener_wtg:function() {
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/wtg/?id=' + this.id )
            .then(response => {
                this.wtg = response.data.data[0];
                this.nuevoNombre = this.wtg.NOMBRE;
            }).catch(error => {
                   console.log(error);
            });
        },
        obtener_servicio:function() {
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + this.id_proy )
            .then(response => {                
                this.proyecto = response.data.data[0]; 
                this.id_cliente = this.proyecto.ID_CLIENTE;               
            }).catch(error => {
                 console.log(error);
            });           
        },
        obtener_actividades:function() {
            let filter = "";
            switch(id_tab) {
                case 1:
                    filter = "todos";
                break;
                case 2:
                    filter = "contestadas";
                break;
                case 3:
                    filter = "faltantes";
                break;
                case 4:
                    filter = "evidencia";
                break;
                default:
                    return toastr.error("No existe ese tipo de filtro");
                break;
            }
            this.filter=filter;
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/actividades_wtg/?wtg=' + this.id +'&filtro=' + this.filter)
            .then(response => {
                console.log(response);
                this.actividades = response.data.data;
                if(this.filter == "evidencia"){
                    this.actividades = this.evidencias;
                }else{
                    this.actividades = response.data.data;
                }
                this.$nextTick(async () => {
                    $('#card_actividades [data-toggle="tooltip"]').tooltip();
                }); 
            }).catch(error => {
                 console.log(error);
            });
        },   
        evidenciaCheck: async function(){
            await axios.get( GLOBAL_APISERVER + '/private/vindgroup/actividades_wtg/?wtg=' + this.id)
            .then(response => {
                //Ver si hay evidencias
                var arrayEvidencia = [];
                    for(let i = 0; i < response.data.data.length; i++){
                        if(response.data.data[i]["EVIDENCIAS"].length > 0){
                          arrayEvidencia.push(response.data.data[i]);
                        }
                    }
                this.evidencias = arrayEvidencia;
                this.evidenciasLength = arrayEvidencia.length;
            }).catch(error => {
                 console.log(error);
            });
        },
        show_modal_cliente: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
                $("#modal-cliente").modal("show");                
                this.obtener_cliente();
            KTApp.unblockPage();
        },  
        show_modal_nombre_wtg: async function(){
            await this.obtener_parque();
            $("#modal-nombre-wtg").modal("show");
        },
        obtener_cliente: function() {
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/cliente/?id="+this.proyecto.ID_CLIENTE)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, NOMBRE_CONTACTO, TELEFONO_CONTACTO, EMAIL_CONTACTO, NOMBRE_EMPRESA, DIRECCION_EMPRESA, RAZON_SOCIAL } = response.data.data[0];
                    $("#txtNombre").val(NOMBRE_CONTACTO);
                    $("#txtTel").val(TELEFONO_CONTACTO);
                    $("#txtEmail").val(EMAIL_CONTACTO);
                    $("#txtEmpresa").val(NOMBRE_EMPRESA);
                    $("#txtRazon").val(RAZON_SOCIAL);
                    $("#txtDir").val(DIRECCION_EMPRESA);
                })
                .catch(error => {
                    console.log(error);
                });
        }, 
        show_modal_parque: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
                $("#modal-parque").modal("show");                
                this.obtener_parque();
            KTApp.unblockPage();
        },  
        obtener_parque: function() {
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/parque/?id="+this.proyecto.ID_PARQUE)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, PARQUE,MODALIDAD,UBICACION,DESARROLLADOR_INVERSIONISTA, FABRICANTE,CONSTRUCCION,COD,ESTADO,CAPACIDAD_MW,AEROGENERADORES,STATUS, ACRONIMO, NUMEROS_AEROGENERADORES} = response.data.data[0];
                    $("#txtNombreParque").val(PARQUE);
                    $("#txtMod").val(MODALIDAD);
                    $("#txtUbic").val(UBICACION);
                    $("#txtDes").val(DESARROLLADOR_INVERSIONISTA);
                    $("#txtFab").val(FABRICANTE);
                    $("#txtConst").val(CONSTRUCCION);
                    $("#txtCOD").val(COD);
                    $("#txtEstado").val(ESTADO);
                    $("#txtCapacidad").val(CAPACIDAD_MW);
                    $("#txtAero").val(AEROGENERADORES);
                    $("#txtStatus").val(STATUS);
                    $("#txtAcronimo").val(ACRONIMO);

                    this.WTGNumeros = [];
                    let AerosNumeros = AEROGENERADORES ? parseInt(AEROGENERADORES) : 0;

                    if(NUMEROS_AEROGENERADORES && NUMEROS_AEROGENERADORES !== ""){
                        this.WTGNumeros = NUMEROS_AEROGENERADORES.split(",");
                    }
                    else {
                        for(i = 0; i < AerosNumeros; i++){
                            this.WTGNumeros.push(`WTG ${i+1}`);
                        }
                    }
                        
                })
                .catch(error => {
                    console.log(error);
                });
        },       
        cambiar_nombre_WTG: function () {
            let th = this;
            let put_data = {
                ID: this.id,
                NUMERO_SERIE: this.wtg.NUMERO_SERIE,
                NOMBRE: this.nuevoNombre
            }
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/wtg_nombre/', put_data).
            then(function(response) {
                if (response.data.response == "success") {
                    th.errors_inputs = [];
                    Swal.fire("¡Excelente!", "WTG actualizado", "success");
                    window.location.reload();
                }
                else if (response.data.response === 'warning') {
                    const {message, errors} = response.data;
                    th.errors_inputs = errors;

                    toastr.warning(`${message}`);
                }
                else{
                    toastr.error(response.data.message);
                }
            })
            .catch(function(error){
                console.log(error);
            });
        }                            
    },
    guardar_cambios_check_actividades: async function (ID, APROBADA_VND, COMENTARIOS_PARA_TECNICO) {
        try {
            let path_data = {
                ID,
                APROBADA_VND, 
                COMENTARIOS_PARA_TECNICO: COMENTARIOS_PARA_TECNICO ? COMENTARIOS_PARA_TECNICO : null
            };
            let response = await axios.patch(`${GLOBAL_APISERVER}/private/vindgroup/aerogenerador/actividad/`, path_data);
            if (response.data.response === 'success') {
                Swal.fire('¡Excelente!', 'Cambios guardados', 'success');
            }else {
                Swal.fire('Alo salio mal!', 'Intentalo más tarde', 'warning');
            }
        } catch (error) {
            console.log(error);
        }
                   
    }
});

