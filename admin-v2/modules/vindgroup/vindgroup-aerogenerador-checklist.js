axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
      wtg: {},
      id: null,
      id_proy: null,
      proyecto: {},
      checklist: {},
      reporte: "",
      repo: GLOBAL_REPOSERVER + '/public/',
      id_tab: null,
      filter: '',
      evidencias: {},
      evidenciasLength: 0,
      imagenFondo: '',
      fotoprueba: "",
      banderaDropzone: false,
      id_respuesta: 0,
      papelera: 0,
      fecha_actualizacion: null,
      estadoChecklist: "",
      checkCompletado: false,
      revisadoCoordinacion: false,
      revisadoCalidad: false,
      aceptadoCoordinacion: false,
      aceptadoCalidad: false,
      allRevisadasCoord: false,
      allRevisadasCalidad: false,
    },
    mounted: async function() {
        const respuesta_info_tec  =  await this.get_user_information() || 'No tienes checklist asignados';
        console.log('La respuesta es: ', respuesta_info_tec);
        this.id_tab=id_tab;
        let th = this;   
        if(id) {
            this.id = id;
            this.id_proy = id_proy;
        }
        await this.evidenciaCheck();        
        this.obtener_wtg();
        this.obtener_servicio();
        this.obtener_checklist();
        $("#clevercloud-loading").hide();
        $("#informacion-mostrada").on("click", ".ver-cliente", function() {
            th.show_modal_cliente();
        });

        $("#informacion-mostrada").on("click", ".ver-parque", function() {
            th.show_modal_parque();
        });  


        // if ($('#kt_dropzone_1').length) {
        //     $("div#kt_dropzone_1").dropzone({ url: GLOBAL_APISERVER + '/public/repository/upload/' });
        // //     this.dropzone_archivo1 = new Dropzone('div#kt_dropzone_1', {
        // //         url: GLOBAL_APISERVER + '/public/repository/upload/', 
        // //         paramName: "myFile", 
        // //         maxFiles: 1,
        // //         addRemoveLinks: true,
        // //         headers: {
        // //             'token': GLOBAL_TOKEN
        // //               },
        // //         acceptedFiles: "image/*",
        // //         success: function(file, response) {
        // //             if (response.response === "ok") {                        
        // //                 th.imagenFondo = response.filename;  
        // //                 console.log(th.imagenFondo);                        
        // //             } else {
        // //                 toastr.error(response.message);
        // //             }
        // //         }
        // //     });
        // } 


          

            
    },
    methods: {
        
        uploadImage(event) {
            console.log(event.target.value);
            const URL = GLOBAL_APISERVER + '/public/repository/upload/'; 
        
            let myFile= event.target.value; 
                
            axios.post(
              URL, 
              myFile,              
            ).then(
              response => {
                console.log('image upload response > ', response)
              }
            )
          },
        
        actualizar_evidencia: async function(id, evidencia, actividad , tipo){
            const ACCION = {
                Reestablecer :{
                    FOTO:{
                        ARCHIVADO: 0,
                        MENSAGE: "Fotografía reestablecida con exito"
                    },
                    VIDEO:{
                        ARCHIVADO: 0,
                        MENSAGE: "Video reestablecido con exito"
                    }
                },
                Eliminar:{
                    FOTO:{
                        ARCHIVADO: 1,
                        MENSAGE: "La fotografía ha sido eliminada con éxito"
                    },
                    VIDEO:{
                        ARCHIVADO: 1,
                        MENSAGE: "El video ha sido eliminado con éxito"
                    }
                }
            };
            const ARCHIVADO = ACCION[actividad][tipo].ARCHIVADO;
            if ( actividad == "Eliminar" ){
                await axios
                .get( GLOBAL_APISERVER + '/private/vindgroup/actualizar_evidencias_checklist/?id_respuesta=' + id + '&evidencia=' + evidencia + '&ARCHIVADO=' + ARCHIVADO )
                .then(response => {
                    this.obtener_checklist();
                    // location.reload();
                    this.alerta_confirmacion_superior_derecha( ACCION[actividad][tipo].MENSAGE , 'success');
                }).catch(error => {
                    this.alerta_confirmacion_superior_derecha( "Algo salio mal!" , "error" );
                });
            } else {
                await axios
                .get( GLOBAL_APISERVER + '/private/vindgroup/actualizar_evidencias_checklist/?id_respuesta=' + id + '&evidencia=' + evidencia + '&ARCHIVADO=' + ARCHIVADO )
                .then(response => {
                    this.obtener_checklist_con_evidencias_borradas();
                    // location.reload();
                    this.alerta_confirmacion_superior_derecha( ACCION[actividad][tipo].MENSAGE , 'success');
                }).catch(error => {
                    this.alerta_confirmacion_superior_derecha( "Algo salio mal!" , "error" );
                });
            }
        },
        print_comprobante: function () {
            $('#reporte').printThis({
                importCSS: true,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
                loadCSS: "https://dev.clevertechnology.com.mx/dev/ramiro/clevercloud/admin-v2/assets/css/vindgroup/vindgroup_checklist.css", 
                printDelay: 1000, 
            });
        },
        modal_reporte: function() {
            let th = this;
            this.reporte = "";
            //console.log(this.actividades_reporte);
          //  if(th.actividades_reporte == 0) return toastr.error("Sin actividades") 
            let reporte = /* html */`
            <style>
             /* Estilos css*/
                @import url('./assets/css/vindgroup/vindgroup_checklist.css');
            </style>
            <!-- Portada -->
            <div class="contenedor">
              <div class="filas">
                <div class="logoCentral">
                  <img src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/Captura_de_pantalla_2023-06-02_163125_blog_45a4fb59448a3fec6ffb6708ee1983c5.webp" alt="" srcset="">
                </div>
              </div>
              <div class="filas">
                <div class="titulosCentrales">
                  <h1>${this.proyecto.SERVICIO}</h1>
                  <!-- <h2>COMPONENTE: <P></P></h2> -->
                  <h2>PARQUE EOLICO: <P>${this.proyecto.PARQUE}</P></h2>
                  <h2>AEROGENERADOR: <p>${this.wtg.NOMBRE}</p></h2>
                </div>
              </div>
            </div>
            <!-- Indice -->
            <div class="contenedor">
              <div class="encabezado">
                <div class="logo">
                   <img src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/Captura_de_pantalla_2023-06-02_163125_blog_45a4fb59448a3fec6ffb6708ee1983c5.webp" alt="" srcset="">
                </div>
                <div class="titulo">
                   <div class="columnas">
                     <p>SISTEMA DE GESTIÓN INTEGRAL</p>
                   </div>
                   <div class="columnas">
                     <p>${this.proyecto.SERVICIO}</p>
                   </div>
                </div>
                <div class="informacion">
                   <div class="columnas-info">
                     <p>Código: <span>${this.proyecto.CODIGO}</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Vercion: <span>00</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Actualización: <span>${this.fecha_actualizacion}</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Página: <span>2</span></p>
                   </div>
                </div>
              </div>
              <div class="subEncabezado">
                <p>Este documento contiene información privada y no puede ser duplicado, modificado o divulgado a terceros sin el consentimiento escrito de Grupo Salvacon. La única copia 
                 controlada de este documento está en el Sistema de Gestión Integral de las empresas que lo conforman. </p>
              </div>
              <div class="contenido">
                <h1 class="titulo-indice">INDICE</h1>
          
                <ul class="indice-lista">
                  <li>
                    <span>LIMITACIÓN DE RESPONSABILIDADES</span>
                    <span class="page-number">3</span>
                  </li>
                  <li>
                    <span>TABLA DE INFORMACIÓN</span>
                    <span class="page-number">4</span>
                  </li>
                  <!-- <li>
                    <span>RESUMEN DE LOS TRABAJOS REALIZADOS</span>
                    <span class="page-number">3</span>
                    
                    <ul class="sub-titulos">
                      <li>
                        <span>SOPORTE SUPERIOR</span>
                        <span class="page-number">3</span>
                      </li>
                      <li>
                        <span>ABSORBEDOR DE ENERGÍA</span>
                        <span class="page-number">3</span>
                      </li>
                      <li>
                        <span>GUARDA CABO CON TERMINAL PONCHADA</span>
                        <span class="page-number">3</span>
                      </li>
                      <li>
                        <span>CABLE DE ACERO</span>
                        <span class="page-number">3</span>
                      </li>
                    </ul>  
                  </li> -->
                </ul>
              </div>
            </div>
              <!-- Introduccion -->
            <div class="contenedor">
              <div class="encabezado">
                <div class="logo">
                   <img src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/Captura_de_pantalla_2023-06-02_163125_blog_45a4fb59448a3fec6ffb6708ee1983c5.webp" alt="" srcset="">
                </div>
                <div class="titulo">
                   <div class="columnas">
                     <p>SISTEMA DE GESTIÓN INTEGRAL</p>
                   </div>
                   <div class="columnas">
                     <p>${this.proyecto.SERVICIO}</p>
                   </div>
                </div>
                <div class="informacion">
                   <div class="columnas-info">
                     <p>Código: <span>${this.proyecto.CODIGO}</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Vercion: <span>00</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Actualización: <span>${this.fecha_actualizacion}</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Página: <span>3</span></p>
                   </div>
                </div>
              </div>
              <div class="subEncabezado">
                <p>Este documento contiene información privada y no puede ser duplicado, modificado o divulgado a terceros sin el consentimiento escrito de Grupo Salvacon. La única copia 
                 controlada de este documento está en el Sistema de Gestión Integral de las empresas que lo conforman. </p>
              </div>
             <div class="contenido">
              <h2 class="titulo-introduccion">LIMITACIÓN DE RESPONSABILIDADES.</h2>
              <p class="contenido-introduccion">Todos los datos, las imágenes, los informes, las recomendaciones y resto de información elaborada por 
                GRUPO SALVACON, son medio de información de profesionales del sector eólico, con capacidades 
                específicas y debidamente instruidos para interpretar esta información. Es responsabilidad del cliente, 
                asegurarse de que la persona que interpreta los datos de este informe está debidamente capacitada. <br> <br>
                La metodología empleada para la realización del trabajo de inspección es mediante técnicas muestreo en sitio. 
                Las desviaciones detectadas en este informe, así como las acciones recomendadas en consecuencia se 
                fundamentan en la experiencia y el saber de los técnicos de GRUPO SALVACON. <br> <br>
                Los trabajos inspección abarcan parte de acciones correctivas de mantenimiento que solamente el personal 
                calificado puede realizar, las cuales se constituyen en tareas de apriete, ajustes, limpieza y lubricación.  <br> <br> 
                El cambio de componentes dañados o con algún desperfecto no se incluyen en el alcance de este servicio. 
                GRUPO SALVACON no puede asumir la responsabilidad de la evolución de las condiciones de trabajo 
                derivadas de estos componentes en mal estado y de cualquier mala operación del equipo, ya que dependen de 
                las acciones implementadas por los contratistas, subcontratistas y del propio cliente. </p>
             </div>
            </div>
            <!-- Tabla de Checklis -->
            <div class="contenedor-checklist">
              <div class="encabezado">
                <div class="logo">
                   <img src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/Captura_de_pantalla_2023-06-02_163125_blog_45a4fb59448a3fec6ffb6708ee1983c5.webp" alt="" srcset="">
                </div>
                <div class="titulo">
                   <div class="columnas">
                     <p>SISTEMA DE GESTIÓN INTEGRAL</p>
                   </div>
                   <div class="columnas">
                     <p>${this.proyecto.SERVICIO}</p>
                   </div>
                </div>
                <div class="informacion">
                   <div class="columnas-info">
                     <p>Código: <span>${this.proyecto.CODIGO}</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Vercion: <span>00</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Actualización: <span>${this.fecha_actualizacion}</span></p>
                   </div>
                   <div class="columnas-info">
                     <p>Página: <span>4</span></p>
                   </div>
                </div>
              </div>
              <div class="subEncabezado">
                <p>Este documento contiene información privada y no puede ser duplicado, modificado o divulgado a terceros sin el consentimiento escrito de Grupo Salvacon. La única copia 
                 controlada de este documento está en el Sistema de Gestión Integral de las empresas que lo conforman. </p>
              </div>
             <div class="contenido">
                <table class="tabla-checklist">
                  <tr class="cabecera">
                      <th class="logo-tabla-checklist"><img class="" src="${this.proyecto.LOGO}" alt=""></th>
                      <th colspan="3" class="titulo-checklist">TABLA DE INFORMACIÓN</th>
                  </tr>
                  <tr>
                      <td>Cliente:</td>
                      <td>${this.proyecto.CLIENTE}</td>
                      <td>Empresa que realiza el servicio:</td>
                      <td>${this.proyecto.CONTRATISTA}</td>
                  </tr>
                  <tr>
                      <td>Categoría del servicio:</td>
                      <td>${this.proyecto.CATEGORIA}</td>
                      <td>Tipo de servicio:</td>
                      <td>${this.proyecto.SERVICIO}</td>
                  </tr>
                  <tr>
                      <td>Descripción:</td>
                      <td></td>
                      <td>Fabricante/Metodo:</td>
                      <td>${this.wtg.FABRICANTE}</td>
                  </tr>
                  <tr>
                      <td>Modelo:</td>
                      <td>${this.wtg.NOMBRE}</td>
                      <td>Parque Eólico:</td>
                      <td>${this.proyecto.PARQUE}</td>
                  </tr>
                  <tr>
                      <td>Identificación de aerogenerador:</td>
                      <td>${this.wtg.ID}</td>
                      <td>Modelo de Aerogenerador/Capacidad(MV)</td>
                      <td>${this.wtg.NOMBRE}</td>
                  </tr>
                  <tr>
                      <td>Técnico acreditado:</td>
                      <td>${this.proyecto.ENCARGADO_NOMBRE}</td>
                      <td>Altura de la torre:</td>
                      <td></td>
                  </tr>
              </table>
            <table class="tabla-checklist-resumen">
                <tr>
                    <th colspan="5" class="titulo-checklist">RESUMEN DE TRABAJOS REALIZADOS</th>
                </tr>
                <tr>
                    <th colspan="5" class="titulo-checklist color-blue">${this.proyecto.SERVICIO}</th>
                </tr>
                `;            
                var indiceCheck = 1;
                //Obtener las categorias
                let categorias = [];
                this.checklist.forEach(pregunta => {
                    if (!categorias.find(elem => elem == pregunta.CATEGORIA)) {
                        categorias.push(pregunta.CATEGORIA);
                    }
                });
                // Agrerar las preguntas a cada categoria y agregar un indice por pregunta
                let preguntasPorCategoria = [];
                categorias.forEach(categoria => {
                    let preguntas = [];
                    let indice = 0;
                    this.checklist.forEach(pregunta => {
                        if (pregunta.CATEGORIA == categoria) {
                            indice++;
                            pregunta.indice = indice;
                            preguntas.push(pregunta);
                        }
                    });
                    preguntasPorCategoria.push({
                        categoria: categoria,
                        preguntas: preguntas
    
                    });
                });
                console.log(preguntasPorCategoria);
    
                preguntasPorCategoria.forEach(preguntas => {
                    //agregar categorias
                    reporte += `
                    <tr class="etiquetas-resumen">
                        <td colspan="2">${preguntas.categoria}</td>
                        <td>Estado</td>
                        <td>DEFECTOS O COMENTARIOS</td>
                        <td>Evidencia</td>
                    </tr>
                    `;
                    preguntas.preguntas.forEach(pregunta => {
                    const tipoVideos = ['mp4','3gp','mkv','avi','m4v', 'webm'];
                    let esVideo = false;
                    let evidencia = null;
                    let evidenciaEl;
                    let evidenciaUrl;
                    let i = 0;
                    while(evidencia = pregunta.EVIDENCIAS[i]){
                        const ext = pregunta.EVIDENCIAS[i].EVIDENCIA.split(".")[1];
                        evidenciaUrl = pregunta.EVIDENCIAS[i].EVIDENCIA;
                        if(ext && tipoVideos.find( elem => elem == ext.toLowerCase().trim() ) ) {
                            esVideo = true;
                            i++;
                        } else {
                            esVideo = false;
                            break;
                        }
                    }
    
                    if(esVideo) {
                        evidenciaEl = `<td  class="evidencia-checklits"><object data="./assets/media/svg/icons/Media/Movie-Lane2.svg" width="100" height="100"> </object></td>`;
                    } else if(evidencia) {
                        evidenciaEl = `<td class="img"><img class="evidencia-checklits" src="${GLOBAL_REPOSERVER}/public/${evidenciaUrl}"></td>`;
                    } else {
                        evidenciaEl = "<td></td>";
                    }
                    let pregunta_vnd = "";
                    if (pregunta.RESPUESTA == "No Ok") pregunta_vnd = "No OK";
                    else if (pregunta.RESPUESTA == "Ok") pregunta_vnd = "OK";
                    else pregunta_vnd = "";
                    // else if (pregunta.APROBADA_VND == null) pregunta_vnd = "N/A";
                    if (pregunta.COMENTARIOS == null) pregunta.COMENTARIOS = "";
            
                    reporte += /* html */`
                    <tr class="filas-resumen">
                        <td>${indiceCheck}</td>
                        <td>${pregunta.pregunta}</td>
                        <td>${pregunta_vnd}</td>
                        <td>${pregunta.COMENTARIOS}</td>
                        ${evidenciaEl}
                    </tr>
                    `;
                    indiceCheck=indiceCheck+1;
                    });
                    });
                    
                reporte += /* html */`</tr>
                </table>
                </div>
                </div>`;



        this.reporte=reporte;
            $("#modal-imprimir").modal("show");
        },
        obtener_wtg:function() {
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/wtg/?id=' + this.id )
            .then(response => {
                console.log(response);
                this.wtg = response.data.data[0];
            }).catch(error => {
                   console.log(error);
            });
        },
        obtener_servicio:function() {
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + this.id_proy )
            .then(response => {
                console.log(response);
                this.proyecto = response.data.data[0];
                //agregar el logo a proyecto
                this.proyecto.LOGO = response.data.LOGO;
            }).catch(error => {
                 console.log(error);
            });
        },
        obtener_checklist: async function() {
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
            await axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/checklist_wtg/?wtg=' + this.id +'&filtro=' + this.filter)
            .then(response => {
                console.log(response);
                if(this.filter == "evidencia"){
                    //console.log(arrayEvidencia);
                    this.checklist = this.evidencias;
                }else{
                    this.checklist = response.data.data;
                    
                }
                //fecha de actualizacion de checklist
                this.fecha_actualizacion = response.data.fecha;
                this.fecha_actualizacion = this.fecha_actualizacion.split(" ")[0];
                this.fecha_actualizacion = this.fecha_actualizacion.split("-").reverse().join("/");
                console.log(this.fecha_actualizacion);
                
                //Verificar tipo de evidencia (imagen, video)
                this.checklist.forEach(evidencia => {
                    let fotos = [];
                    let videos = [];
                    evidencia.EVIDENCIAS.forEach(tipoE => {
                        let ext = tipoE.EVIDENCIA.split(".");
                        if(ext[1] == "mp4"){
                            tipoE.TIPO = "video";
                            videos.push({EVIDENCIA: tipoE.EVIDENCIA});
                        }else{
                            tipoE.TIPO = "foto";
                            fotos.push({EVIDENCIA: tipoE.EVIDENCIA});
                        }
                    });
                    evidencia.FOTOS = fotos;
                    evidencia.VIDEOS = videos;
                });

                //Verificar que el checklist esté completo
                if (this.checklist.every(check => check.FECHA_RESPUESTA != null)) {
                    this.checkCompletado = true;
                }

                //Validar si el checklist tiene evaluadas todas las preguntas por coordinación
                if (this.checklist.every(check => check.APROBADA_VND != null)) {
                    this.allRevisadasCoord = true;
                }

                //Validad si el checklist tiene evaluadas todas las preguntas por calidad
                if (this.checklist.every(check => check.APROBADA_CALIDAD != null)) {
                    this.allRevisadasCalidad = true;
                }

                //Validar si está revisado por coordinación
                if(this.checklist.every(check => check.REVISION_COORDINACION == 1)){
                    this.revisadoCoordinacion = true;
                }

                //Validar si está revisado por calidad
                if(this.checklist.every(check => check.REVISION_CALIDAD == 1)){
                    this.revisadoCalidad = true;
                }


                //Obtener estado del checklist (aprobado, rechazado, sin evaluar)
                if(this.checkCompletado){
                    if (this.checklist.some(check => check.APROBADA_VND === 0)) {
                        // Al menos un elemento tiene APROBADA_VND igual a 0: rechazado
                        this.estadoChecklist = "0";
                    } else if (this.checklist.some(check => check.APROBADA_VND === null)) {
                        // Al menos un elemento tiene APROBADA_VND igual a null: no ha terminado de evaluar
                        this.estadoChecklist = "1";
                    } else if (this.checklist.every(check => check.APROBADA_VND === 1)) {
                        // Todos los elementos tienen APROBADA_VND igual a 1: aprobado
                        this.estadoChecklist = "2";
                        this.aceptadoCoordinacion = true; 
                    }
                }

                if(this.revisadoCoordinacion){
                    // Cuando pasa la revisión de coordinación pasa a la revisión de calidad
                    if(this.checklist.some(check => check.APROBADA_CALIDAD === 0)) {
                        // Al menos un elemento tiene APROBADA_CALIDAD igual a 0: rechazado
                        this.estadoChecklist = "3";
                    } else if (this.checklist.some(check => check.APROBADA_CALIDAD === null || check.APROBADA_CALIDAD === 2)) {
                        // Al menos un elemento tiene APROBADA_CALIDAD igual a null o a 2 (respuesta actualizada de coordinación): no ha terminado de evaluar
                        this.estadoChecklist = "4";
                    } else if (this.checklist.every(check => check.APROBADA_CALIDAD === 1)) {
                        // Todos los elementos tienen APROBADA_CALIDAD igual a 1: aprobado
                        this.estadoChecklist = "5";
                        this.aceptadoCalidad = true;
                    }
                }

                //Validad si la respuesta está actualizada por el técnico
                this.checklist.forEach(check => {
                    if(check.FECHA_INCIDENCIA < check.FECHA_RESPUESTA){
                        check.RESPUESTA_ACTUALIZADA = true;
                    }else{
                        check.RESPUESTA_ACTUALIZADA = false;
                    }
                    
                });

                //console.log(response);
                this.$nextTick(async () => {
                    $('#card_preguntas [data-toggle="tooltip"]').tooltip();
                });
            }).catch(error => {
                 console.log(error);
            });
        }, 
        evidenciaCheck: async function(){
            await axios.get( GLOBAL_APISERVER + '/private/vindgroup/checklist_wtg/?wtg=' + this.id)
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
        modal_dropzone: function(id_res_check){
            let th = this;
            console.log("id_res_check",id_res_check);
            this.id_respuesta = id_res_check;
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            if (this.banderaDropzone == false){
                if (document.getElementById('dropzone_imagenes')){
                    this.dropzone_archivo1 = new Dropzone('div#dropzone_imagenes', {
                    url: GLOBAL_APISERVER + '/public/repository/upload/', 
                    paramName: "myFile", 
                    maxFiles: null,
                    addRemoveLinks: true,
                    headers: {
                        'token': GLOBAL_TOKEN
                        },
                    acceptedFiles: "image/*,video/*",
                    success: function(file, response) {
                        if (response.response === "ok") {                        
                            th.imagenFondo = response.filename;
                            th.guardarImagen()  ;
                            console.log(th.imagenFondo);                        
                        } else {
                            toastr.error(response.message);
                        }
                    }
                });
                this.banderaDropzone = true;
            }
            }            

            $("#modalDropzone").modal("show"); 
                                           
            KTApp.unblockPage();
        },
        guardarImagen: function (){
            axios
            .post(GLOBAL_APISERVER + "/private/vindgroup/insertar_evidencia_checklist/?id=" + this.id_respuesta + "&evidencia=" + this.imagenFondo)            
            .then(response =>{
                console.log(response);
                this.obtener_checklist();
                // location.reload();
            })
            .catch(error => {
                console.log(error);
            });
        },
        limpiarDropzone() {
            const dropzone = Dropzone.forElement('#dropzone_imagenes');

            dropzone.files.forEach( ( file ) => {
                file.previewElement.remove();
            } )
            dropzone.files = [];
        },
        cerrarModalCargarXML: function() {
            this.limpiarDropzone();
            $("#modalDropzone").modal("hide");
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
                    let { ID, PARQUE,MODALIDAD,UBICACION,DESARROLLADOR_INVERSIONISTA, FABRICANTE,CONSTRUCCION,COD,ESTADO,CAPACIDAD_MW,AEROGENERADORES,STATUS, ACRONIMO} = response.data.data[0];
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
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_cambios_check_preguntas: async function (ID, EVALUACION, COMENTARIOS, departamento, statusCalidad) {
            if(departamento == "coordinacion"){
                let APROBADA_CALIDAD = statusCalidad;
                if(EVALUACION == 0){
                    this.aceptadoCoordinacion = false;
                }
                if(statusCalidad == 0 && EVALUACION == 1){
                    APROBADA_CALIDAD = 2;
                }
                try {
                    let path_data = {
                        ID,
                        APROBADA_VND: EVALUACION, 
                        COMENTARIOS_PARA_TECNICO: COMENTARIOS ? COMENTARIOS : null,
                        APROBADA_CALIDAD: APROBADA_CALIDAD,
                    };
                    let response = await axios.patch(`${GLOBAL_APISERVER}/private/vindgroup/aerogenerador/pregunta/`, path_data);
                    if (response.data.response === 'success') {
                        Swal.fire('¡Excelente!', 'Cambios guardados', 'success');
                        this.obtener_checklist();
                    }else {
                        Swal.fire('Algo salio mal!', 'Intentalo más tarde', 'warning');
                    }
                } catch (error) {
                    console.log(error);
                }
            }
            if(departamento == "calidad"){
                if(EVALUACION == 0){
                    this.aceptadoCalidad = false;
                }
                try {
                    let path_data = {
                        ID,
                        APROBADA_CALIDAD: EVALUACION, 
                        COMENTARIOS_PARA_COORDINACION: COMENTARIOS ? COMENTARIOS : null,
                        
                    };
                    let response = await axios.patch(`${GLOBAL_APISERVER}/private/vindgroup/aerogenerador/pregunta_calidad/`, path_data);
                    if (response.data.response === 'success') {
                        Swal.fire('¡Excelente!', 'Cambios guardados', 'success');
                        this.obtener_checklist();
                    }else {
                        Swal.fire('Algo salio mal!', 'Intentalo más tarde', 'warning');
                    }
                } catch (error) {
                    console.log(error);
                }
            }
            
        },
        aprobarChecklistCoordinacion: function() {
            // guardar ids del checklist en un array
            let ids = this.checklist.map( pregunta => pregunta.ID_PRE);
            axios
                .put( GLOBAL_APISERVER + "/private/vindgroup/aprobar_checklist/", ids)
                .then(response => {
                    if(response.data.response == 'success') {
                        Swal.fire('¡Excelente!', 'Checklist aprobado', 'success');
                        this.obtener_checklist();
                    }else {
                        Swal.fire('Algo salio mal!', 'Intentalo más tarde', 'warning');
                    }
                })
                .catch(error => {
                    console.log(error);
                }
            );
        },
        aprobarChecklistCalidad: function() {
            // guardar ids del checklist en un array
            let ids = this.checklist.map( pregunta => pregunta.ID_PRE);
            axios
                .put( GLOBAL_APISERVER + "/private/vindgroup/aprobar_checklist_calidad/", ids)
                .then(response => {
                    if(response.data.response == 'success') {
                        Swal.fire('¡Excelente!', 'Checklist aprobado', 'success');
                        this.obtener_checklist();
                    }else {
                        Swal.fire('Algo salio mal!', 'Intentalo más tarde', 'warning');
                    }
                })
                .catch(error => {
                    console.log(error);
                }
            );
        },
        terminarRevision: async function(departamento){
            let ids = this.checklist.map( pregunta => pregunta.ID_PRE);
            let rechazada = false;
            if(departamento == "coordinacion"){
                if(this.checklist.some( pregunta => pregunta.APROBADA_VND == 0)){
                    rechazada = true;
                }
                let data = {
                    ids,
                    rechazada,
                }
                await axios
                .put( GLOBAL_APISERVER + "/private/vindgroup/terminar_revision_coordinacion/", data)
                .then(response => {
                    if(response.data.response == 'success') {
                        Swal.fire('¡Excelente!', 'Checklist evaluado por coordinación', 'success');
                        this.obtener_checklist();
                    }else {
                        Swal.fire('Algo salio mal!', 'Intentalo más tarde', 'warning');
                    }
                })
                .catch(error => {
                    console.log(error);
                }
            );
            } else if(departamento == "calidad"){
                if(this.checklist.some( pregunta => pregunta.APROBADA_CALIDAD == 0 || pregunta.APROBADA_CALIDAD == 2)){
                    rechazada = true;
                }
                let data = {
                    ids,
                    rechazada,
                }
                await axios
                .put( GLOBAL_APISERVER + "/private/vindgroup/terminar_revision_calidad/", data)
                .then(response => {
                    if(response.data.response == 'success') {
                        Swal.fire('¡Excelente!', 'Checklist evaluado por calidad', 'success');
                        location.reload();
                    }else {
                        Swal.fire('Algo salio mal!', 'Intentalo más tarde', 'warning');
                    }
                })
                .catch(error => {
                    console.log(error);
                }
            );
            }
        },
        obtener_checklist_con_evidencias_borradas: async function() {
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
            await axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/checklist_wtg_con_evidencias_borradas/?wtg=' + this.id +'&filtro=' + this.filter)
            .then(response => {
                if(this.filter == "evidencia"){
                    //console.log(arrayEvidencia);
                    this.checklist = this.evidencias;
                }else{
                    this.checklist = response.data.data;
                }
                //Verificar tipo de evidencia (imagen, video)
                this.checklist.forEach(evidencia => {
                    let fotos = [];
                    let videos = [];
                    evidencia.EVIDENCIAS.forEach(tipoE => {
                        let ext = tipoE.EVIDENCIA.split(".");
                        if(ext[1] == "mp4"){
                            tipoE.TIPO = "video";
                            videos.push({EVIDENCIA: tipoE.EVIDENCIA});
                        }else{
                            tipoE.TIPO = "foto";
                            fotos.push({EVIDENCIA: tipoE.EVIDENCIA});
                        }
                    });
                    evidencia.FOTOS = fotos;
                    evidencia.VIDEOS = videos;
                });
                //console.log(response);
                this.$nextTick(async () => {
                    $('#card_preguntas [data-toggle="tooltip"]').tooltip();
                });
            }).catch(error => {
                 console.log(error);
            });
        },
        async reestablecer_evidencias(){
            await this.obtener_checklist_con_evidencias_borradas();
            this.papelera = 1;
        },
        async mostrar_evidencias(){
            await this.obtener_checklist();
            this.papelera = 0;
        },
        alerta_confirmacion_superior_derecha( message , icon ){
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                  toast.addEventListener('mouseenter', Swal.stopTimer)
                  toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
              })
              
              Toast.fire({
                icon: `${ icon }`,
                title: `${ message }`
              })
        },
        async get_user_information() {   
            return await axios.get(`${GLOBAL_APISERVER}/private/vindgroup/obtener_info/colaborador_especifco/?correo=${correo_user_log}`)
            .then( response => {
                const { PUESTO, TIPO_CARGO, DEPARTAMENTO, EMPRESA } = response.data.data[0];
                return {
                    PUESTO, 
                    TIPO_CARGO, 
                    DEPARTAMENTO, 
                    EMPRESA
                };
            }).catch( console.log );
        }
    }    
});
