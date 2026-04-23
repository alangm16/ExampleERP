axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
        usuario:"",
        usuarios: null,

    },
    mounted:function(){
        this.busca_usuarios();
        let th = this;

        $("#datatable-usuarios-detalles").on("click", ".passport", async function() {
            key = $(this).attr("key");
            th.usuarios.map(usuario=>{
                if(usuario.ID == key){
                    $("#visorArchivosTitle").html("Pasaporte de "+usuario.NOMBRE);
                    if(usuario.ARCHIVO_PASAPORTE!="" && usuario.ARCHIVO_PASAPORTE!="undefined" && usuario.ARCHIVO_PASAPORTE!=null)
                    {
                        $("#bodyModal").html(
                            '<object id="pdfViewer" data="'+GLOBAL_PUBLIC_REPO+"/"+usuario.ARCHIVO_PASAPORTE+'" type="application/pdf" width="100%" height="100%"  style="min-height: 500px;">'+
                                '<p><a href="'+GLOBAL_PUBLIC_REPO+"/"+usuario.ARCHIVO_PASAPORTE+'">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa </a></p> '+
                            '</object>'
                        );
                    }
                    else{
                        $("#bodyModal").html(
                            '<center><h3 style="margin-top:22%; color:rgb(120,0,0);"> ¡Pasaporte inexistente! </h3> </center>'
                        );
                    }
               }});
            $("#visorArchivos").modal("show");
        });

        $("#datatable-usuarios-detalles").on("click", ".download-passport", async function(e) {
            key = $(this).attr("key");
            th.usuarios.map(usuario=>{
                if(usuario.ID == key){
                    if(usuario.ARCHIVO_PASAPORTE!="" && usuario.ARCHIVO_PASAPORTE!="undefined" && usuario.ARCHIVO_PASAPORTE!=null)
                    {
                        const fileToDownload = document.createElement("a");
                        fileToDownload.href=GLOBAL_PUBLIC_REPO+"/"+usuario.ARCHIVO_PASAPORTE;
                        fileToDownload.download = "Pasaporte - "+usuario.NOMBRE+" "+usuario.APELLIDOS+" - "+usuario.PASAPORTE;
                        document.body.appendChild(fileToDownload);
                        fileToDownload.click();
                        document.body.removeChild(fileToDownload);
                    }
                    else
                        toastr.info("No existe el pasaporte de este usuario");
               }});
        });

        $("#datatable-usuarios-detalles").on("click", ".id-card", async function() {
            key = $(this).attr("key");
            th.usuarios.map(usuario=>{
                if(usuario.ID == key){
                    $("#visorArchivosTitle").html("INE de "+usuario.NOMBRE);
                    if(usuario.ARCHIVO_INE!="" && usuario.ARCHIVO_INE!="undefined" && usuario.ARCHIVO_INE!=null)
                    {
                        $("#bodyModal").html(
                            '<object id="pdfViewer" data="'+GLOBAL_PUBLIC_REPO+"/"+usuario.ARCHIVO_INE+'" type="application/pdf" width="100%" height="100%"  style="min-height: 500px;">'+
                                '<p><a href="'+GLOBAL_PUBLIC_REPO+"/"+usuario.ARCHIVO_INE+'">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa </a></p> '+
                            '</object>'
                        );
                    }
                    else{
                        $("#bodyModal").html(
                            '<center><h3 style="margin-top:22%; color:rgb(120,0,0);"> ¡Archivo de INE inexistente! </h3> </center>'
                        );
                    }
               }});
            $("#visorArchivos").modal("show");
        });

        $("#datatable-usuarios-detalles").on("click", ".download-id-card", async function(e) {
            key = $(this).attr("key");
            th.usuarios.map(usuario=>{
                if(usuario.ID == key){
                    if(usuario.ARCHIVO_INE!="" && usuario.ARCHIVO_INE!="undefined" && usuario.ARCHIVO_INE!=null)
                    {
                        const fileToDownload = document.createElement("a");
                        fileToDownload.href=GLOBAL_PUBLIC_REPO+"/"+usuario.ARCHIVO_INE;
                        fileToDownload.download = "INE - "+usuario.NOMBRE+" "+usuario.APELLIDOS;
                        document.body.appendChild(fileToDownload);
                        fileToDownload.click();
                        document.body.removeChild(fileToDownload);
                    }
                    else
                        toastr.info("No existe el archivo de INE de este usuario");
               }});
        });

        $("#datatable-usuarios-detalles").on("click", ".constancia-situacion-fiscal", async function() {
            key = $(this).attr("key");
            th.usuarios.map(usuario=>{
                if(usuario.ID == key){
                    $("#visorArchivosTitle").html("Constancia de Situación Fiscal de "+usuario.NOMBRE);
                    if(usuario.ARCHIVO_SITUACION_FISCAL!="" && usuario.ARCHIVO_SITUACION_FISCAL!="undefined" && usuario.ARCHIVO_SITUACION_FISCAL!=null)
                    {
                        $("#bodyModal").html(
                            '<object id="pdfViewer" data="'+GLOBAL_PUBLIC_REPO+"/"+usuario.ARCHIVO_SITUACION_FISCAL+'" type="application/pdf" width="100%" height="100%"  style="min-height: 500px;">'+
                                '<p><a href="'+GLOBAL_PUBLIC_REPO+"/"+usuario.ARCHIVO_SITUACION_FISCAL+'">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa </a></p> '+
                            '</object>'
                        );
                    }
                    else{
                        $("#bodyModal").html(
                            '<center><h3 style="margin-top:22%; color:rgb(120,0,0);"> ¡Archivo de Constancia de Situación Fiscal inexistente! </h3> </center>'
                        );
                    }
               }});
            $("#visorArchivos").modal("show");
        });

        $("#datatable-usuarios-detalles").on("click", ".download-constancia-situacion-fiscal", async function(e) {
            key = $(this).attr("key");
            th.usuarios.map(usuario=>{
                if(usuario.ID == key){
                    if(usuario.ARCHIVO_SITUACION_FISCAL!="" && usuario.ARCHIVO_SITUACION_FISCAL!="undefined" && usuario.ARCHIVO_SITUACION_FISCAL!=null)
                    {
                        const fileToDownload = document.createElement("a");
                        fileToDownload.href=GLOBAL_PUBLIC_REPO+"/"+usuario.ARCHIVO_SITUACION_FISCAL;
                        fileToDownload.download = "Constancia de Situación Fiscal - "+usuario.NOMBRE+" "+usuario.APELLIDOS;
                        document.body.appendChild(fileToDownload);
                        fileToDownload.click();
                        document.body.removeChild(fileToDownload);
                    }
                    else
                        toastr.info("No existe el archivo de Constancia de Situación Fiscal de este usuario");
               }});
        });
    },
    methods: {
        init:function(){
            console.log("ok VUE");
        },
        busca_usuarios:function() {

        	let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/crowfounding/inversionistas/')
                .then(response => { 
                    // console.log(response);
                    let usuarios = response.data.data;
                    th.usuarios = usuarios;
                    for (var i = 0; i< usuarios.length; i++) 
                    {
                        
                        if(usuarios[i].DOMICILIO!= null && usuarios[i].DOMICILIO!="")
                        {
                            const domicilio = JSON.parse(usuarios[i].DOMICILIO);
                            let domicilioLimpio = domicilio[0].VIA!="undefined" && domicilio[0].VIA!=""? domicilio[0].VIA : "";
                            domicilioLimpio += " " + (domicilio[0].CALLE!="undefined" && domicilio[0].CALLE!=""? domicilio[0].CALLE : "");
                            domicilioLimpio += " " + (domicilio[0].NUM_EXTERIOR!="undefined" && domicilio[0].NUM_EXTERIOR!=""? "No. Ext: #" + domicilio[0].NUM_EXTERIOR : "");
                            domicilioLimpio += " " + (domicilio[0].NUM_INTERIOR!="undefined" && domicilio[0].NUM_INTERIOR!=""? "No. Int: #" + domicilio[0].NUM_INTERIOR : "");
                            domicilioLimpio += " " + (domicilio[0].COLONIA!="undefined" && domicilio[0].COLONIA!=""? domicilio[0].COLONIA: "");
                            domicilioLimpio += " " + (domicilio[0].CIUDAD!="undefined" && domicilio[0].CIUDAD!=""? ", " + domicilio[0].CIUDAD: "");
                            domicilioLimpio += " " + (domicilio[0].CP!="undefined" && domicilio[0].CP!=""? ","+domicilio[0].CP : "");
                            domicilioLimpio += " " + (domicilio[0].MUNICIPIO!="undefined" && domicilio[0].MUNICIPIO!=""? domicilio[0].MUNICIPIO : "");
                            domicilioLimpio += " " + (domicilio[0].ESTADO_DOMICILIO!="undefined" && domicilio[0].ESTADO_DOMICILIO!=""? ", " + domicilio[0].ESTADO_DOMICILIO : "");
                            domicilioLimpio += " " + (domicilio[0].PAIS_DOMICILIO!="undefined" && domicilio[0].PAIS_DOMICILIO!=""? ", " + domicilio[0].PAIS_DOMICILIO : "");
                            //alert(JSON.stringify(usuarios[i].DOMICILIO));
                            //alert(domicilioLimpio);
                            usuarios[i].DOMICILIO = domicilioLimpio;
                        }
                            
                    }
                    //alert(JSON.stringify(usuarios));
                    this.table = $('#datatable-usuarios-detalles').DataTable({
                        responsive: true,
                        data: usuarios,
                        columns: [
                            {data: 'NOMBRE'},
                            {data: 'APELLIDOS'},
                            {data: 'EMAIL'},
                            {data: 'TELEFONO'},
                            {data: 'GENERO'},
                            {data: 'FECHA_DE_NACIMIENTO'},
                            {data: 'ESTADO_NACIMIENTO'},
                            {data: 'NACIONALIDAD'},
                            {data: 'CURP'},
                            {data: 'PASAPORTE'},
                            {data: 'RFC'},
                            {data: 'INVERSION'},
                            {data: 'REPRESENTANTE_LEGAL'},
                            {data: 'PROPIETARIO'},
                            {data: 'DOMICILIO'},
                            {data: 'ETAPA'},
                            {data: 'ID'}
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        
                        language: {

                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron ventas",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros de venta",
                            emptyTable:     "Aucune donnée disponible dans le tableau",
                            aria: {
                                sortAscending:  ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }
                        },
                        columnDefs: [
                            {
                                targets: -1,
                                orderable: false,
                                render: function(data, type, full, meta) { 
                                    return `
                                    <a href="./?view=crowfounding-edicion-inversionista&menu=crowfounding-edicion-inversionista&id=${data}" class="btn btn-link-warning btn-hover-link-warning btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar inversionista" title="Editar inverionista">
                                                <i class="fas fa-edit"></i>
                                    </a>
                                    <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 passport" key="${data}"  data-original-title="Ver pasaporte" title="Ver pasaporte">
                                        <i class="fa fa-passport fa-xl"></i>
                                    </a>
                                    <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 download-passport" key="${data}" data-original-title="Descargar pasaporte" download title="Descargar pasaporte">
                                        <i class="fa fa-download fa-xl"></i>
                                    </a>
                                    <a class="btn btn-link-success btn-hover-link-success btn-sm btn-icon mr-2 id-card" key="${data}"  data-original-title="Ver INE" title="Ver INE">
                                        <i class="fas fa-id-card"></i>
                                    </a>
                                    <a class="btn btn-link-success btn-hover-link-success btn-sm btn-icon mr-2 download-id-card" key="${data}" data-original-title="Descargar INE" download title="Descargar INE">
                                        <i class="fa fa-download"></i>
                                    </a>
                                    <a class="btn btn-link-dark btn-hover-link-dark btn-sm btn-icon mr-2 constancia-situacion-fiscal" key="${data}"  data-original-title="Ver Constancia de Situación Fiscal" title="Ver Constancia de Situación Fiscal">
                                        <i class="fas fa-id-badge"></i>
                                    </a>
                                    <a class="btn btn-link-dark btn-hover-link-dark btn-sm btn-icon mr-2 download-constancia-situacion-fiscal" key="${data}" data-original-title="Descargar Constancia de Situación Fiscal" download title="Descargar Constancia de Situación Fiscal">
                                        <i class="fa fa-download"></i>
                                    </a>
                                    `;
                                },
                            }
                        ],
                        footerCallback: function(row, data, start, end, display) {

                                var column = 1;
                                var api = this.api(), data;

                                // Remove the formatting to get integer data for summation
                                var intVal = function(i) {
                                    return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                                };

                                // Total over all pages
                                var total = api.column(column).data().reduce(function(a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0);

                                // Total over this page
                                var pageTotal = api.column(column, {page: 'current'}).data().reduce(function(a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0);

                                // Update footer
                                $(api.column(column).footer()).html(
                                    '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de Ventas)',
                                    );
                        },
                    });
                    $('#export_print').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_excel').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });

                    $('#export_csv').on('click', function(e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });
                    
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
    },
});