axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        requisiciones: [],
        filtro: 0,
        table: '',
        infoEspecialista: {},
        busquedaFolio: "",
        reporte: "",
        importe: 0,
        logo: "",
        autoriza: ""
    },
    mounted: async function () {
        if(correo){
           await this.obtenerinfoEspecialista(correo);
        }
        this.obtenerRequisiciones();
    },
    methods: {
        cerrarModal: async function (){
            $("#modal-imprimir").modal("hide");
        },
        generarReporte: async function (r){
            let today = new Date();
            const opciones = { year: 'numeric', month: 'long', day: 'numeric' };            
            let hoy = today.toLocaleDateString('es-MX', opciones);
            hoy[0].toUpperCase() + hoy.substring(1);            
            console.log("hola alberto", r); 
            let empresa = "";
            if(r.EMPRESA_NOMBRE == "1"){
                empresa = "VND GROUP";
                this.logo = "./assets/images/logo.png";
            }
            else if(r.EMPRESA_NOMBRE == "2"){
                empresa = "SALVACON";
                this.logo = "./assets/images/visus-logo.jpg";
            }
            else if(r.EMPRESA_NOMBRE == "3"){
                empresa = "ZONA EPI";
                this.logo = "./assets/images/zona-epi-logo.png";
            }
            else if(r.EMPRESA_NOMBRE == "4"){
                empresa = "SALVACON";
                this.logo = "./assets/images/salvacon-logo.png";
            } 
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_imagen_empresa__by_id/?id="+r.EMPRESA_NOMBRE+"&empresa="+empresa)
            .then(response => {
                this.especialista = response.data.especialista.NOMBRE + " " + response.data.especialista.APELLIDO_PATERNO + " " + response.data.especialista.APELLIDO_MATERNO;
            }).catch(error => {
                console.log(error);
            });    
            this.autoriza = r.AUTORIZA.NOMBRE + " " + r.AUTORIZA.APELLIDO_PATERNO + " " + r.AUTORIZA.APELLIDO_MATERNO;
            console.log(this.autoriza)           ;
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
                if(r.EMPRESA_NOMBRE == "1"){
                    reporte += ` 
                    <td colspan="3" class="campo">VND GROUP</td>
                    `; 
                }
                else if(r.EMPRESA_NOMBRE == "2"){
                    reporte += ` 
                    <td colspan="3" class="campo">VISUS</td>
                    `; 
                }
                else if(r.EMPRESA_NOMBRE == "3"){
                    reporte += ` 
                    <td colspan="3" class="campo">ZONA EPI</td>
                    `; 
                }
                else if(r.EMPRESA_NOMBRE == "4"){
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
                    <td colspan="4" class="campo">  FORMA DE PAGO </td>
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
        filtrarbyEmpresa: async function(){
            console.log("hola alberto");         
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_requisiones_pendientes/?empresa="+this.infoEspecialista.EMPRESA+"&case=0")
            .then(response => {
                console.log(response);
                this.requisiciones = response.data.data;                
                this.crearTabla();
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
                    if(requis.COMENTARIOS[0].COMENTARIO == null || requis.COMENTARIOS[0].COMENTARIO == "null"){
                        this.requisiciones[index].COMENTARIOS.COMENTARIO = "Sin comentarios - " + requis.FECHA_REQ;
                    }
                    else {
                        this.requisiciones[index].COMENTARIOS.COMENTARIO = requis.COMENTARIOS[0].COMENTARIO + " - " + requis.FECHA_REQ;
                    }
                }) ; 
                console.log(this.requisiciones); 
            }).catch(error => {
                console.log(error);
            });
                if (this.filtro == 3){
                    console.log("ZONA EPI", this.filtro);
                    this.requisBackup = [];
                    this.requisiciones.forEach((requi, index) =>{
                        if (requi.EMPRESA_NOMBRE == this.filtro){
                            this.requisBackup.push(requi);
                            console.log("esta si");
                        }
                        else{
                            console.log("esta no");
                        }
                    });
                    const requisA = this.requisiciones.filter(requi => requi.ATENDIDA == true);
                    const requisP = this.requisiciones.filter(requi => requi.ATENDIDA == false);
                    console.log("requis atendida",requisA, requisP) 
                    this.requisiciones = requisP; 
                    if (this.requisBackup.length > 0){
                        this.requisiciones = this.requisBackup;      
                    }                    
                    else{
                        return toastr.error("No hubo resultados para esta búsqueda");
                    }
                }
                else if(this.filtro == 2){
                    console.log("VISUS", this.filtro);
                    this.requisBackup = [];
                    this.requisiciones.forEach((requi, index) =>{
                        if (requi.EMPRESA_NOMBRE == this.filtro){
                            this.requisBackup.push(requi);
                            console.log("esta si");
                        }
                        else{
                            console.log("esta no");
                        }
                    });
                    const requisA = this.requisiciones.filter(requi => requi.ATENDIDA == true);
                    const requisP = this.requisiciones.filter(requi => requi.ATENDIDA == false);
                    console.log("requis atendida",requisA, requisP) 
                    this.requisiciones = requisP; 
                    if (this.requisBackup.length > 0){
                        this.requisiciones = this.requisBackup;      
                    }                    
                    else{
                        return toastr.error("No hubo resultados para esta búsqueda");
                    }
                }
                else if(this.filtro == 1){            
                    console.log("VND GROUP", this.filtro);
                    this.requisBackup = [];
                    this.requisiciones.forEach((requi, index) =>{
                        if (requi.EMPRESA_NOMBRE == this.filtro){
                            this.requisBackup.push(requi);
                            console.log("esta si");
                        }
                        else{
                            console.log("esta no");
                        }
                    });
                    const requisA = this.requisiciones.filter(requi => requi.ATENDIDA == true);
                    const requisP = this.requisiciones.filter(requi => requi.ATENDIDA == false);
                    console.log("requis atendida",requisA, requisP) 
                    this.requisiciones = requisP; 
                    if (this.requisBackup.length > 0){
                        this.requisiciones = this.requisBackup;      
                    }                    
                    else{
                        return toastr.error("No hubo resultados para esta búsqueda");
                    }
                }
                else if(this.filtro == 0){            
                    console.log("Todas", this.filtro);  
                }
                else{                
                    console.log("SALVACON", this.filtro);
                    this.requisBackup = [];
                    this.requisiciones.forEach((requi, index) =>{
                        if (requi.EMPRESA_NOMBRE == this.filtro){
                            this.requisBackup.push(requi);
                            console.log("esta si");
                        }
                        else{
                            console.log("esta no");
                        }
                    });
                    const requisA = this.requisiciones.filter(requi => requi.ATENDIDA == true);
                    const requisP = this.requisiciones.filter(requi => requi.ATENDIDA == false);
                    console.log("requis atendida",requisA, requisP) 
                    this.requisiciones = requisP; 
                    if (this.requisBackup.length > 0){
                        this.requisiciones = this.requisBackup;      
                    }                    
                    else{
                        return toastr.error("No hubo resultados para esta búsqueda");
                    }
                }            
        },
        filtrarFolioRequis: async function (){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_requisiones_pendientes/?empresa="+this.infoEspecialista.EMPRESA+"&case=1"+"&folio="+this.busquedaFolio)
            .then(response => {
                console.log(response);
                requisB = this.requisiciones;
                if(response.data.data.length > 0){
                    this.requisiciones = response.data.data;                
                    this.crearTabla();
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
                        if(requis.COMENTARIOS[0].COMENTARIO == null || requis.COMENTARIOS[0].COMENTARIO == "null"){
                            this.requisiciones[index].COMENTARIOS.COMENTARIO = "Sin comentarios - " + requis.FECHA_REQ;
                        }
                        else {
                            this.requisiciones[index].COMENTARIOS.COMENTARIO = requis.COMENTARIOS[0].COMENTARIO + " - " + requis.FECHA_REQ;
                        }
                    }) ; 
                    console.log(this.requisiciones);
                    const requisA = this.requisiciones.filter(requi => requi.ATENDIDA == true);
                    const requisP = this.requisiciones.filter(requi => requi.ATENDIDA == false);
                    console.log("requis atendida",requisA, requisP) 
                    this.requisiciones = requisP;  
                    if (this.requisiciones.length == 0){
                        this.requisiciones = requisB;
                        return toastr.error("No hubo resultados para esta búsqueda");                        
                    }
                }
                else{
                    return toastr.error("No hubo resultados para esta búsqueda");
                } 
            }).catch(error => {
                console.log(error);
            });
        },
        obtenerinfoEspecialista: async function(correo){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_info_especialista_compras/requisiciones_salvacon/?mail="+correo)
            .then(response => {
                console.log(response);
                this.infoEspecialista = response.data.data;
                if (this.infoEspecialista.EMPRESA == "SALVACON"){
                    this.infoEspecialista.EMPRESA = 4;
                }
                else if (this.infoEspecialista.EMPRESA == "ZONA EPI"){
                    this.infoEspecialista.EMPRESA = 3;
                }
                else if (this.infoEspecialista.EMPRESA == "VND GROUP"){
                    this.infoEspecialista.EMPRESA = 1;
                }
            }).catch(error => {
                console.log(error);
            })
        },
        enviaraCotizacion: function(id){
            console.log(id);
            location.href = "./?view=vindgroup-requisiciones-cotizaciones&menu=vindgroup-requisiciones-cotizaciones&id="+id;            
        },
        obtenerRequisiciones: async function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'danger',
                message: 'Por favor Espera...'
              });
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_requisiones_pendientes/?empresa="+this.infoEspecialista.EMPRESA+"&case=0")
            .then(response => {
                console.log(response);
                this.requisiciones = response.data.data;                
                this.crearTabla();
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
                    if(requis.COMENTARIOS[0].COMENTARIO == null || requis.COMENTARIOS[0].COMENTARIO == "null"){
                        this.requisiciones[index].COMENTARIOS.COMENTARIO = "Sin comentarios - " + requis.FECHA_REQ;
                    }
                    else {
                        this.requisiciones[index].COMENTARIOS.COMENTARIO = requis.COMENTARIOS[0].COMENTARIO + " - " + requis.FECHA_REQ;
                    }
                }) ; 
                console.log(this.requisiciones);
                const requisA = this.requisiciones.filter(requi => requi.ATENDIDA == true);
                const requisP = this.requisiciones.filter(requi => requi.ATENDIDA == false);
                console.log("requis atendida",requisA, requisP) 
                this.requisiciones = requisP;    
            }).catch(error => {
                console.log(error);
            });
            KTApp.unblockPage();
        },
        crearTabla: function(){ 
            //Limpiar la tabla si ya tiene datos
            if(this.table != ""){
                this.table.destroy();
            }
            this.table = $("#datatable-requisiciones").DataTable({
                responsive: true,
                data: this.requisiciones,
                columns: [
                    {data: 'FECHA_REQ'},
                    {data: 'FOLIO',
                        render: function (data, type, full, meta) {                            
                            return `<a  href="./?view=vindgroup-requisiciones-cotizaciones&menu=vindgroup-requisiciones-cotizaciones&id=${full.ID}">
                                ${data}</a>`;                                
                        }
                    },
                    {data: 'PUESTO'},
                    {data: 'SOLICITANTE'},
                    {data: 'DEPARTAMENTO'}, 
                    {data: 'EMPRESA_NOMBRE', className: 'dt-center', render: function(data, type, row, meta){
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
                    {data: 'STATUS', className: 'dt-center', render: function(data, type, ro, meta){
                        if(data == "2"){
                            return `<span class="badge rounded-pill bg-light-warning text-warning font-size-sm">Pendiente</span>`;
                        }else if(data == "1"){
                            return `<span class="badge rounded-pill bg-light-success text-success font-size-sm">Aprobada</span>`;
                        }else if(data == "0"){
                            return `<span class="badge rounded-pill bg-light-danger text-danger font-size-sm">Rechazada</span>`;
                        }
                    }},                                        
                    // {data: 'DESCRIPCION'},                                                                                                                                          
                    {data: 'ITEMS', render: function(data, type, row, meta){                        
                        let codigo = ``;
                        data.forEach(item => {
                            codigo += `<p>Descripción: ${item.DESCRIPCION}, Crítico: `;
                            if(item.CRITICO == "0"){
                                // console.log(item);
                                codigo += `<span class="badge rounded-pill bg-light-success text-success font-size-sm">No</span>`;
                            }else if(item.CRITICO == "1"){
                                codigo += `<span class="badge rounded-pill bg-light-danger text-danger font-size-sm">Si</span>`;
                            }
                            codigo += `, Categoría de la compra: ${item.CATEGORIA_COMPRA}</p> <p>Cantidad: ${item.CANTIDAD}, Unidad: ${item.UNIDAD}, Criterios de aceptación: ${item.CRITERIOS_ACEPTACION}</p><p> Archivos: `;
                            if(item.ARCHIVOS.length > 0){                                
                                for(let i = 0; i < item.ARCHIVOS.length; i++){
                                    codigo += `<a class="mr-3" href="${GLOBAL_PUBLIC_REPO}/${item.ARCHIVOS[i].ARCHIVO}" target="_blank">${item.ARCHIVOS[i].NOMBRE}</a>`;
                                }                                
                            }else{
                                codigo +=  `Sin archivos adjuntos.`;
                            }
                            codigo += `</p>`;
                        });
                        return codigo;                        
                    }},
                    {data: 'ID', render: function(data, type, row, meta){                                                            
                                return `
                                    <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 pdf-orden-compra" key="${data.ID}" data-toggle="tooltip" data-placement="top" data-original-title="Documento Orden de compra">
                                         <i class="far fa-file-alt"></i>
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
                
                pageLength: 100,
            })
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContext;
            let vista = document.getElementById('vistaNombre').textContext;
            document.title = modulo.trim() +' - '+vista.trim();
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