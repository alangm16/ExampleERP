axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        correoSesion: "",
        infoJefe: {},
        requisiciones: [],
        table: '',
        comentario: '',
        comentarios: [],
        infoReq: {},
        filtro: 4,
        repo: null,        
        requisBackup: [],
        busquedaFolio: "",
        empresa: "",
        reporte: "",
        importe: 0,
        logo: "",
        autoriza: ""
    },
    mounted: function () {
        let th = this;
        this.repo= GLOBAL_PUBLIC_REPO;
        if(correo){
            this.correoSesion = correo;
            this.obtenerInfoJefe();
        }
        // $("#datatable-requis").on("click", ".validar", function(){
        //     let act = $(this)[0];
        //     let id = $(act).attr("key");
        //     console.log(id);        
        //     th.validarRequisicion(id);
        // });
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
        generarReporte: async function (r){
            let today = new Date();
            const opciones = { year: 'numeric', month: 'long', day: 'numeric' };            
            let hoy = today.toLocaleDateString('es-MX', opciones);
            hoy[0].toUpperCase() + hoy.substring(1);            
            console.log("hola alberto", r); 
            let empresa = "";
            if(r.NOMBRE_EMPRESA == "1"){
                empresa = "VND GROUP";
                this.logo = "./assets/images/logo.png";
            }
            else if(r.NOMBRE_EMPRESA == "2"){
                empresa = "SALVACON";
                this.logo = "./assets/images/visus-logo.jpg";
            }
            else if(r.NOMBRE_EMPRESA == "3"){
                empresa = "ZONA EPI";
                this.logo = "./assets/images/zona-epi-logo.png";
            }
            else if(r.NOMBRE_EMPRESA == "4"){
                empresa = "SALVACON";
                this.logo = "./assets/images/salvacon-logo.png";
            } 
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_imagen_empresa__by_id/?id="+r.NOMBRE_EMPRESA+"&empresa="+empresa)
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
                if(r.NOMBRE_EMPRESA == "1"){
                    reporte += ` 
                    <td colspan="3" class="campo">VND GROUP</td>
                    `; 
                }
                else if(r.NOMBRE_EMPRESA == "2"){
                    reporte += ` 
                    <td colspan="3" class="campo">VISUS</td>
                    `; 
                }
                else if(r.NOMBRE_EMPRESA == "3"){
                    reporte += ` 
                    <td colspan="3" class="campo">ZONA EPI</td>
                    `; 
                }
                else if(r.NOMBRE_EMPRESA == "4"){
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
                    <td class="campo" colspan="2">2023-03-17</td> `;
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
                console.log(this.importe);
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
        download: function(archivoN) {
            // console.log(archivoN, this.repo);
            axios({
                  url: this.repo+"/"+archivoN,
                  method: 'GET',
                  responseType: 'blob'
            })
                  .then((response) => {
                    // console.log(response);
                    const t = response.config.url.split('.');
                    const ts = t[t.length-1];
                    const tipo = response.data.type.split('/');
                    const typed = tipo[1];
                    console.log(typed, ts);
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
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_requisiones/jefe_area_departamento/?area="+this.infoJefe.AREA+"&id="+this.infoJefe.ID+"&case=1"+"&folio="+this.busquedaFolio)
            .then(response => {
                console.log(response, response.data.data.length);    
                if(response.data.data.length > 0){
                    this.requisiciones = response.data.data;
                    this.requisiciones.forEach((requi, index) =>{
                        if(requi.STATUS == "2"){
                            this.requisiciones[index].ESTADO = "Pendiente";
                        }
                        else if(requi.STATUS == "1"){
                            this.requisiciones[index].ESTADO = "Aprobada";
                        }
                        else if(requi.STATUS == "0"){
                            this.requisiciones[index].ESTADO = "Rechazada";
                        }
                    });
                    this.requisiciones.forEach((requis, index) =>{
                            if(requis.COMENTARIOS[0].COMENTARIO == null || requis.COMENTARIOS[0].COMENTARIO == "null" || requis.COMENTARIOS[0].COMENTARIO == ""){
                                this.requisiciones[index].COMENTARIOS.COMENTARIO = "Sin comentarios - " + requis.FECHA_REQ;
                            }
                            else {
                                this.requisiciones[index].COMENTARIOS.COMENTARIO = requis.COMENTARIOS[0].COMENTARIO + " - " + requis.FECHA_REQ;
                            }
                    }) ;
                }  
                else{
                    return toastr.error("No hubo resultados para esta búsqueda");
                }          
            }).catch(error => {
                console.log(error);
            });
        },
        filtrarRequis: async function(){            
            console.log("aqui se obtienen las requis");
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_requisiones/jefe_area_departamento/?area="+this.infoJefe.AREA+"&id="+this.infoJefe.ID+"&case=0")
            .then(response => {
                console.log(response);                
                this.requisiciones = response.data.data;
                this.requisiciones.forEach((requi, index) =>{
                    if(requi.STATUS == "2"){
                        this.requisiciones[index].ESTADO = "Pendiente";
                    }
                    else if(requi.STATUS == "1"){
                        this.requisiciones[index].ESTADO = "Aprobada";
                    }
                    else if(requi.STATUS == "0"){
                        this.requisiciones[index].ESTADO = "Rechazada";
                    }
                });
                this.requisiciones.forEach((requis, index) =>{
                        if(requis.COMENTARIOS[0].COMENTARIO == null || requis.COMENTARIOS[0].COMENTARIO == "null" || requis.COMENTARIOS[0].COMENTARIO == ""){
                            this.requisiciones[index].COMENTARIOS.COMENTARIO = "Sin comentarios - " + requis.FECHA_REQ;
                        }
                        else {
                            this.requisiciones[index].COMENTARIOS.COMENTARIO = requis.COMENTARIOS[0].COMENTARIO + " - " + requis.FECHA_REQ;
                        }
                }) ; 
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
        obtenerInfoJefe: async function(){
            let th = this;
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_info_jefe/requisiciones_salvacon/?mail="+this.correoSesion)
            .then(response => {
                //console.log(response);
                this.infoJefe = response.data.data;
                th.obtenerRequisiciones();
            }).catch(error => {
                console.log(error);
            });
        },
        obtenerRequisiciones: async function(){
            console.log("aqui se obtienen las requis");
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_requisiones/jefe_area_departamento/?area="+this.infoJefe.AREA+"&id="+this.infoJefe.ID+"&case=0")
            .then(response => {
                console.log(response);                
                this.requisiciones = response.data.data;
                this.requisiciones.forEach((requi, index) =>{
                    if(requi.STATUS == "2"){
                        this.requisiciones[index].ESTADO = "Pendiente";
                    }
                    else if(requi.STATUS == "1"){
                        this.requisiciones[index].ESTADO = "Aprobada";
                    }
                    else if(requi.STATUS == "0"){
                        this.requisiciones[index].ESTADO = "Rechazada";
                    }
                });
                this.requisiciones.forEach((requis, index) =>{
                        if(requis.COMENTARIOS[0].COMENTARIO == null || requis.COMENTARIOS[0].COMENTARIO == "null"  || requis.COMENTARIOS[0].COMENTARIO == ""){
                                this.requisiciones[index].COMENTARIOS.COMENTARIO = "Sin comentarios - " + requis.FECHA_REQ;                        
                        }
                        else {
                            this.requisiciones[index].COMENTARIOS.COMENTARIO = requis.COMENTARIOS[0].COMENTARIO + " - " + requis.FECHA_REQ;
                        }
                }) ; 
            }).catch(error => {
                console.log(error);
            });
        },

        validarRequisicion: async function(id, r){
            console.log(id, r.EMPRESA);       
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
        },
        guardarStatusRequisicon: async function(option){
            let th = this;
            if(option == 0){
                if(this.comentario == ""){
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ingrese un comentario',
                        textConfirmButton: 'Aceptar'
                    });
                }
                else{
                    Swal.fire({
                        title: "¿Estás seguro de rechazar la requisición?",                    
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Si, deseo rechazarla",
                        confirmButtonColor: "2B78C0",
                        cancelButtonText: "Cancelar",
                        cancelButtonColor: "#C82333",
                    }).then(value =>{
                        if(value.isConfirmed){
                            axios.put(GLOBAL_APISERVER + "/private/vindgroup/cambiar_estado/requisicion_compras/?id="+this.infoReq.ID_REQUI+"&estado="+option+"&comentario="+this.comentario+"&id_colaborador="+this.infoJefe.ID)
                            .then(response => {
                                //console.log(response);
                                if(response.data.response == "success"){
                                    Swal.fire({
                                        icon: 'success',
                                        title: '¡Excelente!',
                                        text: 'Requisición marcada correctamente',
                                        showConfirmButton: true,
                                        textConfirmButton: 'Aceptar'
                                    }).then(value => {
                                        if(value.isConfirmed){
                                            th.enviarCorreoNotificacion(0);
                                            // location.reload();
                                        }
                                    })
                                }else{
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'No se ha podido marcar la requisición, intentalo más tarde',
                                        textConfirmButton: 'Aceptar'
                                    });
                                }
                            }).catch(error => {
                                console.log(error);
                            });
                        }
                    })
                }
            }else if(option == 1){
                Swal.fire({
                    title: "¿Estás seguro de aceptar la requisición?",                    
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Si, deseo aceptarla",
                    confirmButtonColor: "2B78C0",
                    cancelButtonText: "Cancelar",
                    cancelButtonColor: "#C82333",
                }).then(value => {
                    if(value.isConfirmed){ 
                        // if(this.comentario == ""){
                        //     if (this.comentarios.length > 0){
                        //         this.comentario = this.comentarios[this.comentarios.length - 1].COMENTARIO;    
                        //     }                            
                        //     else{
                        //         this.comentario = "";
                        //     }
                        // }                                           
                        axios.put(GLOBAL_APISERVER + "/private/vindgroup/cambiar_estado/requisicion_compras/?id="+this.infoReq.ID_REQUI+"&estado="+option+"&comentario="+this.comentario+"&id_colaborador="+this.infoJefe.ID)
                        .then(response => {
                            //console.log(response);
                            if(response.data.response == "success"){
                                Swal.fire({
                                    icon: 'success',
                                    title: '¡Excelente!',
                                    text: 'Requisición marcada correctamente',
                                    showConfirmButton: true,
                                    textConfirmButton: 'Aceptar'
                                }).then(value => {
                                    if(value.isConfirmed){
                                        th.enviarCorreoNotificacion(1);
                                        // location.reload();
                                    }
                                })
                            }else{
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'No se ha podido marcar la requisición, intentalo más tarde',
                                    textConfirmButton: 'Aceptar'
                                });
                            }
                        }).catch(error => {
                            console.log(error);
                        });
                }
                })

            } else if(option == 3){
                if(this.comentario == ""){
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ingrese un comentario',
                        textConfirmButton: 'Aceptar'
                    });
                }
                else{
                    await axios.put(GLOBAL_APISERVER + "/private/vindgroup/agregar_comentario/requisicion_compras/?estado="+this.infoReq.STATUS+"&comentario="+this.comentario+"&id="+this.infoReq.ID_REQUI+"&id_colaborador="+this.infoJefe.ID)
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
                                   th.enviarCorreoNotificacion(2);
                                //    location.reload();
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
                }
            }
        },
        enviarCorreoNotificacion: async function(tipo){
            if(this.infoReq.ID_EMPRESA == 1){
                this.empresa = "VND GROUP";
            }
            else if(this.infoReq.ID_EMPRESA == 2){
                this.empresa = "SALVACON"
            }
            else if (this.infoReq.ID_EMPRESA == 3){
                this.empresa = "ZONA EPI"
            }
            else if(this.infoReq.ID_EMPRESA == 4){
                this.empresa = "SALVACON"
            }
            //1 ACEPTADA, 0 RECHAZADA, 2 COMENTARIOS
            if(tipo == 1){
                let mailToSend = "";
                if(this.infoReq.EMAIL_EMPRESARIAL != ""){
                    mailToSend = this.infoReq.EMAIL_EMPRESARIAL;
                }else{
                    mailToSend = this.infoReq.EMAIL_PERSONAL;
                }
                let post_data = {
                    CORREO_SOLICITANTE: mailToSend,
                    TEXTO_SOLICITANTE: 'Hola, te notificamos que la requisición que realizaste con folio '+this.infoReq.FOLIO+' ha sido aceptada, con los siguientes comentarios: '+this.comentario,
                    TEXTO_DIRECTOR: 'Buenos días, te notificamos que se ha aprobado la requisición con folio: '+this.infoReq.FOLIO+', te sugerimos entrar los más pronto posible al panel de Clever Cloud para ver más detalles de la requisición.',
                    ESTADO: 'aprobada',
                    FOLIO: this.infoReq.FOLIO,
                    ID_EMPRESA: this.empresa
                }
                await axios.post(GLOBAL_APISERVER + "/public/usuarios/notificacion_requisicion/actualizada_compras_salvacon/", post_data)
                .then(response => {
                    console.log(response);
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
            }else if(tipo == 0){
                let mailToSend = "";
                if(this.infoReq.EMAIL_EMPRESARIAL != ""){
                    mailToSend = this.infoReq.EMAIL_EMPRESARIAL;
                }else{
                    mailToSend = this.infoReq.EMAIL_PERSONAL;
                }
                let post_data = {
                    CORREO_SOLICITANTE: mailToSend,
                    TEXTO_SOLICITANTE: 'Hola, te notificamos que la requisición que realizaste con folio '+this.infoReq.FOLIO+' ha sido rechazada por los siguientes motivos: '+this.comentario+', te sugerimos volver a realizarla considerando los comentarios adjuntados anteriormente.',
                    ESTADO: 'rechazada',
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
            }else if(tipo == 2){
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
            }
        }
    }
});