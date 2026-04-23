axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        nombre: "", 
        apellidos: "", 
        email: "", 
        telefono: "", 
        genero: "", 
        fecha: "", 
        estado: "", 
        nacionalidad: "", 
        CURP: "", 
        pasaporte: "", 
        RFC: "", 
        inversion: "", 
        representante: "", 
        propietario: "", 
        domicilio: "", //Domicilio visible para el usuario
        etapa: "",
        archivoPasaporte: "",
        archivoINE: "",
        archivoConstanciaSAT: "",
        //Partes del domicilio para editar
        via: "",
        calle: "",
        numExterior: "",
        numInterior: "",
        codigoPostal: "",
        colonia: "",
        ciudad: "",
        municipio: "",
        estadoNacimiento: "",
        pais: "",

        domicilioParaBD: "", //Domicilio que se almacena

        dropzone_archivo_pasaporte: "",
        dropzone_archivo_ine: "",
        dropzone_archivo_constancia_sat: "",
        pasaporte_editar: null,
        ine_editar: null,
        constancia_sat_editar: null,

    },
    mounted: async function(){
        
        this.getUserData();
        let th = this;
        $("#txtDomicilio").click(function(){
            $("#modalDireccion").modal("show");
            
            $("#txtVia").val(th.via);
            $("#txtCalle").val(th.calle);
            $("#txtNumExt").val(th.numExterior);
            $("#txtNumInt").val(th.numInterior);
            $("#txtCP").val(th.codigoPostal);
            $("#txtColonia").val(th.colonia);
            $("#txtCiudad").val(th.ciudad);
            $("#txtMunicipio").val(th.municipio);
            $("#txtEstado").val(th.estadoNacimiento);
            $("#txtPais").val(th.pais);
        });

        $("#btnCambiarDireccion").click(function(){
            th.cambiarDireccion();
        });

        $("#btnGuardar").click(function(){
            th.guardarCambiosInversionista();
        });

        $("#btnVerPasaporte").on("click", async function() {
                $("#visorArchivosTitle").html("Viendo pasaporte de "+th.nombre);
                if(th.archivoPasaporte!="" && th.archivoPasaporte!="undefined" && th.archivoPasaporte!=null)
                {
                    $("#bodyModal").html(
                        '<object id="pdfViewer" data="'+GLOBAL_PUBLIC_REPO+"/"+th.archivoPasaporte+'" type="application/pdf" width="100%" height="100%"  style="min-height: 500px;">'+
                            '<p><a href="'+GLOBAL_PUBLIC_REPO+"/"+th.archivoPasaporte+'">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa </a></p> '+
                        '</object>'
                    );
                }
                else{
                    $("#bodyModal").html(
                        '<center><h3 style="margin-top:22%; color:rgb(120,0,0);"> ¡Pasaporte inexistente! </h3> </center>'
                    );
                }
            $("#visorArchivos").modal("show");
        });

        $("#btnDescargarPasaporte").on("click", async function(e) {
            if(th.archivoPasaporte!="" && th.archivoPasaporte!="undefined" && th.archivoPasaporte!=null)
            {
                const fileToDownload = document.createElement("a");
                fileToDownload.href=GLOBAL_PUBLIC_REPO+"/"+th.archivoPasaporte;
                fileToDownload.download = "Pasaporte - "+th.nombre+" "+th.apellidos+" - "+th.pasaporte;
                document.body.appendChild(fileToDownload);
                fileToDownload.click();
                document.body.removeChild(fileToDownload);
            }
            else
                toastr.info("No existe el pasaporte de este usuario");
        });

        $("#btnVerINE").on("click", async function() {
            $("#visorArchivosTitle").html("Viendo INE de "+th.nombre);
            if(th.archivoINE!="" && th.archivoINE!="undefined" && th.archivoINE!=null)
            {
                $("#bodyModal").html(
                    '<object id="pdfViewer" data="'+GLOBAL_PUBLIC_REPO+"/"+th.archivoINE+'" type="application/pdf" width="100%" height="100%"  style="min-height: 500px;">'+
                        '<p><a href="'+GLOBAL_PUBLIC_REPO+"/"+th.archivoINE+'">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa </a></p> '+
                    '</object>'
                );
            }
            else{
                
                $("#bodyModal").html(
                    '<center><h3 style="margin-top:22%; color:rgb(120,0,0);"> ¡Archivo de INE inexistente! </h3> </center>'
                );
            }
        $("#visorArchivos").modal("show");
    });

    $("#btnDescargarINE").on("click", async function(e) {
        if(th.archivoINE!="" && th.archivoINE!="undefined" && th.archivoINE!=null)
        {
            const fileToDownload = document.createElement("a");
            fileToDownload.href=GLOBAL_PUBLIC_REPO+"/"+th.archivoINE;
            fileToDownload.download = "INE - "+th.nombre+" "+th.apellidos;
            document.body.appendChild(fileToDownload);
            fileToDownload.click();
            document.body.removeChild(fileToDownload);
        }
        else
            toastr.info("No existe el archivo de INE de este usuario");
    });

    $("#btnVerConstanciaSAT").on("click", async function() {
        $("#visorArchivosTitle").html("Viendo Constancia de Situación Fiscal de "+th.nombre);
        if(th.archivoConstanciaSAT!="" && th.archivoConstanciaSAT!="undefined" && th.archivoConstanciaSAT!=null)
        {
            $("#bodyModal").html(
                '<object id="pdfViewer" data="'+GLOBAL_PUBLIC_REPO+"/"+th.archivoConstanciaSAT+'" type="application/pdf" width="100%" height="100%"  style="min-height: 500px;">'+
                    '<p><a href="'+GLOBAL_PUBLIC_REPO+"/"+th.archivoConstanciaSAT+'">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa </a></p> '+
                '</object>'
            );
        }
        else{
            
            $("#bodyModal").html(
                '<center><h3 style="margin-top:22%; color:rgb(120,0,0);"> ¡Archivo de Constancia de Situación Fiscal inexistente! </h3> </center>'
            );
        }
    $("#visorArchivos").modal("show");
    });

    $("#btnDescargarConstanciaSAT").on("click", async function(e) {
        if(th.archivoConstanciaSAT!="" && th.archivoConstanciaSAT!="undefined" && th.archivoConstanciaSAT!=null)
        {
            const fileToDownload = document.createElement("a");
            fileToDownload.href=GLOBAL_PUBLIC_REPO+"/"+th.archivoConstanciaSAT;
            fileToDownload.download = "Constancia de Situación Fiscal - "+th.nombre+" "+th.apellidos;
            document.body.appendChild(fileToDownload);
            fileToDownload.click();
            document.body.removeChild(fileToDownload);
        }
        else
            toastr.info("No existe el archivo de Constancia de Situación Fiscal de este usuario");
    });

    $("#modal-nuevo-archivo-boton-pasaporte").click(function(e){
        //alert(JSON.stringify(th.dropzone_archivo_pasaporte.files[0].accepted));
        if(th.dropzone_archivo_pasaporte.files.length < 1)
                return toastr.error("Agrega un nuevo archivo");
        if(th.dropzone_archivo_pasaporte.files.length > 1)
                return toastr.error("Solo puedes agregar un archivo");
        if(th.dropzone_archivo_pasaporte.files[0].accepted == false)
                return toastr.error("Archivo no compatible");
        $('#modalCambiarPasaporte').modal('toggle');
        return toastr.info("Presiona el botón 'Quitar' para descartar la modificación de archivo");
        
    });

    $("#modal-quitar-archivo-boton-pasaporte").click(function(e){
       th.pasaporte_editar = th.archivoPasaporte;
       th.dropzone_archivo_pasaporte.removeAllFiles();
       $('#modalCambiarPasaporte').modal('toggle');
       return toastr.info("Ya no se modificará el archivo del pasaporte");
        
    });

    this.dropzone_archivo_pasaporte = new Dropzone('#dropzone_archivo_pasaporte',{
        url:  GLOBAL_APISERVER + '/public/repository/upload/', 
        paramName: "myFile", 
        maxFiles: 1,
        addRemoveLinks: true,
        acceptedFiles: 'application/pdf',
        autoQueue: false, 
        headers: {
            'token': GLOBAL_TOKEN,
            'sesion': GLOBAL_SESION
        },
        success : function(file, response) { 
            th.pasaporte_editar = response.filename;
                if(th.dropzone_archivo_ine.files.length < 1)
                {
                    th.ine_editar = th.archivoINE;
                    if(th.dropzone_archivo_constancia_sat.files.length < 1)
                    {
                        th.constancia_sat_editar = th.archivoConstanciaSAT;
                        th.guardarEnBD();
                    }
                    else
                        if (th.dropzone_archivo_constancia_sat.files && th.dropzone_archivo_constancia_sat.files.length == 1) {
                            th.dropzone_archivo_constancia_sat.enqueueFiles(th.dropzone_archivo_constancia_sat.getFilesWithStatus(Dropzone.ADDED));    
                        }
                }
                else
                    if (th.dropzone_archivo_ine.files && th.dropzone_archivo_ine.files.length == 1) {
                        th.dropzone_archivo_ine.enqueueFiles(th.dropzone_archivo_ine.getFilesWithStatus(Dropzone.ADDED));    
                    }
        }
    });

    $("#modal-nuevo-archivo-boton-ine").click(function(e){
        //alert(JSON.stringify(th.dropzone_archivo_pasaporte.files[0].accepted));
        if(th.dropzone_archivo_ine.files.length < 1)
                return toastr.error("Agrega un nuevo archivo");
        if(th.dropzone_archivo_ine.files.length > 1)
                return toastr.error("Solo puedes agregar un archivo");
        if(th.dropzone_archivo_ine.files[0].accepted == false)
                return toastr.error("Archivo no compatible");
        $('#modalCambiarINE').modal('toggle');
        return toastr.info("Presiona el botón 'Quitar' para descartar la modificación de archivo");
        
    });

    $("#modal-quitar-archivo-boton-ine").click(function(e){
       th.ine_editar = th.archivoINE;
       th.dropzone_archivo_ine.removeAllFiles();
       $('#modalCambiarINE').modal('toggle');
       return toastr.info("Ya no se modificará el archivo de INE");
        
    });

    this.dropzone_archivo_ine = new Dropzone('#dropzone_archivo_ine',{
        url:  GLOBAL_APISERVER + '/public/repository/upload/', 
        paramName: "myFile", 
        maxFiles: 1,
        addRemoveLinks: true,
        acceptedFiles: 'application/pdf',
        autoQueue: false, 
        headers: {
            'token': GLOBAL_TOKEN,
            'sesion': GLOBAL_SESION
        },
        success : function(file, response) { 
            th.ine_editar = response.filename;
            if(th.dropzone_archivo_constancia_sat.files.length < 1)
            {
                th.constancia_sat_editar = th.archivoConstanciaSAT;
                th.guardarEnBD();
            }
            else
                if (th.dropzone_archivo_constancia_sat.files && th.dropzone_archivo_constancia_sat.files.length == 1) {
                    th.dropzone_archivo_constancia_sat.enqueueFiles(th.dropzone_archivo_constancia_sat.getFilesWithStatus(Dropzone.ADDED));    
                }
        }
    });

    $("#modal-nuevo-archivo-boton-constancia-sat").click(function(e){
        //alert(JSON.stringify(th.dropzone_archivo_pasaporte.files[0].accepted));
        if(th.dropzone_archivo_constancia_sat.files.length < 1)
                return toastr.error("Agrega un nuevo archivo");
        if(th.dropzone_archivo_constancia_sat.files.length > 1)
                return toastr.error("Solo puedes agregar un archivo");
        if(th.dropzone_archivo_constancia_sat.files[0].accepted == false)
                return toastr.error("Archivo no compatible");
        $('#modalCambiarConstanciaSituacionFiscal').modal('toggle');
        return toastr.info("Presiona el botón 'Quitar' para descartar la modificación de archivo");
        
    });

    $("#modal-quitar-archivo-boton-constancia-sat").click(function(e){
       th.constancia_sat_editar = th.archivoConstanciaSAT;
       th.dropzone_archivo_constancia_sat.removeAllFiles();
       $('#modalCambiarConstanciaSituacionFiscal').modal('toggle');
       return toastr.info("Ya no se modificará el archivo de Constancia de Situación Fiscal");
        
    });

    this.dropzone_archivo_constancia_sat = new Dropzone('#dropzone_archivo_constancia_sat',{
        url:  GLOBAL_APISERVER + '/public/repository/upload/', 
        paramName: "myFile", 
        maxFiles: 1,
        addRemoveLinks: true,
        acceptedFiles: 'application/pdf',
        autoQueue: false, 
        headers: {
            'token': GLOBAL_TOKEN,
            'sesion': GLOBAL_SESION
        },
        success : function(file, response) { 
            th.constancia_sat_editar = response.filename;
            th.guardarEnBD();
        }
    });

    },
    methods: {
        init:function(){
            console.log("ok VUE");
        },

        getUserData: function() 
        {
        	let th = this;
            axios.get(GLOBAL_APISERVER + '/private/crowfounding/inversionista/?ID='+ID)
                .then(response => 
                { 
                    const inversionistaData = response.data.data;
                    if(response.data.response!="success")
                    {
                        Swal.fire(
                            '¡Ocurrió un problema!',
                            'Acceso denegado, estás intentando acceder a registros desconocidos',
                            'error'
                        ).then(function() {
                                window.history.back();
                        });
                    }
                    else
                    {
                        th.nombre = inversionistaData[0].NOMBRE;
                        th.apellidos = inversionistaData[0].APELLIDOS;
                        th.email = inversionistaData[0].EMAIL;
                        th.telefono = inversionistaData[0].TELEFONO;
                        th.genero = inversionistaData[0].GENERO;
                        th.fecha = inversionistaData[0].FECHA_DE_NACIMIENTO;
                        th.estado = inversionistaData[0].ESTADO_NACIMIENTO;
                        th.nacionalidad = inversionistaData[0].NACIONALIDAD;
                        th.CURP = inversionistaData[0].CURP;
                        th.pasaporte = inversionistaData[0].PASAPORTE;
                        th.RFC = inversionistaData[0].RFC;
                        th.inversion = inversionistaData[0].INVERSION;
                        th.representante = inversionistaData[0].REPRESENTANTE_LEGAL;
                        th.propietario = inversionistaData[0].PROPIETARIO;
                        
                        th.archivoPasaporte = inversionistaData[0].ARCHIVO_PASAPORTE;
                        th.archivoINE = inversionistaData[0].ARCHIVO_INE;
                        th.archivoConstanciaSAT = inversionistaData[0].ARCHIVO_SITUACION_FISCAL;
                        th.etapa = inversionistaData[0].ETAPA;

                        th.domicilioParaBD = inversionistaData[0].DOMICILIO;
                        const domicilioTemporal = JSON.parse(inversionistaData[0].DOMICILIO);
                        if(inversionistaData[0].DOMICILIO!=null && inversionistaData[0].DOMICILIO!="")
                        {
                            th.via = domicilioTemporal[0].VIA != "undefined" && domicilioTemporal[0].VIA != ""? domicilioTemporal[0].VIA : "";
                            th.calle = domicilioTemporal[0].CALLE != "undefined" &&  domicilioTemporal[0].CALLE != ""? domicilioTemporal[0].CALLE : "";
                            th.numExterior = domicilioTemporal[0].NUM_EXTERIOR != "undefined" && domicilioTemporal[0].NUM_EXTERIOR != ""? domicilioTemporal[0].NUM_EXTERIOR : "";
                            th.numInterior = domicilioTemporal[0].NUM_INTERIOR != "undefined" && domicilioTemporal[0].NUM_INTERIOR != ""? domicilioTemporal[0].NUM_INTERIOR: "";
                            th.codigoPostal = domicilioTemporal[0].CP != "undefined" && domicilioTemporal[0].CP != ""? domicilioTemporal[0].CP : "";
                            th.colonia = domicilioTemporal[0].COLONIA != "undefined" && domicilioTemporal[0].COLONIA != ""? domicilioTemporal[0].COLONIA : "";
                            th.ciudad = domicilioTemporal[0].CIUDAD != "undefined" && domicilioTemporal[0].CIUDAD != ""? domicilioTemporal[0].CIUDAD : "",
                            th.municipio = domicilioTemporal[0].MUNICIPIO != "undefined" && domicilioTemporal[0].MUNICIPIO != ""? domicilioTemporal[0].MUNICIPIO : "";
                            th.estadoNacimiento = domicilioTemporal[0].ESTADO_DOMICILIO != "undefined" && domicilioTemporal[0].ESTADO_DOMICILIO != ""? domicilioTemporal[0].ESTADO_DOMICILIO : "";
                            th.pais = domicilioTemporal[0].PAIS_DOMICILIO != "undefined" && domicilioTemporal[0].PAIS_DOMICILIO != ""? domicilioTemporal[0].PAIS_DOMICILIO : "";

                            th.domicilio = th.via+" " + th.calle + " " + (th.numExterior==""? "" : "No. Ext: #"+th.numExterior) + " " + (th.numInterior==""? "" : "No. Int: #"+th.numInterior) + " " + th.colonia + ", "
                                           + (th.ciudad==""? "" : th.ciudad+",") + " " + th.codigoPostal + " " + th.municipio + ", " + (th.estadoNacimiento==""? "" : th.estadoNacimiento+",") + " " + th.pais;
                        }
                        else
                        {
                            th.domicilio = inversionistaData[0].DOMICILIO;
                        }
                        
                    }
                });
        },

        validarCamposDireccion: function()
        {
            if( $("#txtVia").val().length > 75 ) return toastr.error("Demasiados caracteres en el campo 'Vía'");
            else
                if($("#txtCalle").val().length > 75 ) return toastr.error("Demasiados caracteres en el campo 'Calle'");
                else
                    if($("#txtNumExt").val().length > 10 || !(/^\d+$/.test($("#txtNumExt").val()))) return toastr.error("Número exterior inválido");
                    else
                        if($("#txtNumInt").val().length > 10 ) return toastr.error("Demasiados caracteres en el campo 'Númeri interno'");
                        else
                            if($("#txtCP").val().length > 10) return toastr.error("Demasiados caracteres para un Código Postal");
                            else
                                if( $("#txtColonia").val().length > 75 ) return toastr.error("Demasiados caracteres en el campo 'Colonia'");
                                else
                                    if( $("#txtCiudad").val().length > 75) return toastr.error("Demasiados caracteres en el campo 'Ciudad'");
                                    else
                                        if( $("#txtMunicipio").val().length > 75) return toastr.error("Demasiados caracteres en el campo 'Municipio'");
                                        else
                                            if( $("#txtEstado").val().length > 75) return toastr.error("Demasiados caracteres en el campo 'Estado'");
                                            else
                                                if($("#txtPais").val().length > 75) return toastr.error("Demasiados caracteres en el campo 'País'");
                                                else
                                                    return true;
        },

        cambiarDireccion: function()
        {
            th = this;

            if(this.validarCamposDireccion()==true)
            {

                th.via = $("#txtVia").val();
                th.calle = $("#txtCalle").val();
                th.numExterior = $("#txtNumExt").val();
                th.numInterior = $("#txtNumInt").val();
                th.codigoPostal = $("#txtCP").val();
                th.colonia = $("#txtColonia").val();
                th.ciudad = $("#txtCiudad").val();
                th.municipio = $("#txtMunicipio").val();
                th.estadoNacimiento = $("#txtEstado").val();
                th.pais = $("#txtPais").val();

                th.domicilioParaBD = '[{"VIA":"'+th.via+'","CALLE":"'+th.calle+'","NUM_EXTERIOR":"'+th.numExterior+'","NUM_INTERIOR":"'+th.numInterior+'","CP":"'+th.codigoPostal+'","COLONIA":"'+th.colonia+'","CIUDAD":"'+th.ciudad+'","MUNICIPIO":"'+th.municipio+'","ESTADO_DOMICILIO":"'+th.estadoNacimiento+'","PAIS_DOMICILIO":"'+th.pais+'"}]'
                
                th.domicilio = th.via+" " + th.calle + " " + (th.numExterior==""? "" : "No. Ext: #"+th.numExterior) + " " + (th.numInterior==""? "" : "No. Int: #"+th.numInterior) + " " + th.colonia + " "
                                               + th.ciudad + ", " + th.codigoPostal + " " + th.municipio + ", " + (th.estadoNacimiento==""? "" : th.estadoNacimiento+",") + " " + th.pais;
                //alert(th.domicilioParaBD);
                $('#modalDireccion').modal('toggle');
            }
            
        },

        validarCamposInversionista: function()
        {
            if( $("#txtNombre").val().length > 100 ) return toastr.error("Demasiados caracteres en el campo 'Nombre', solo se permiten 100");
            else
                if($("#txtApellidos").val().length > 100 ) return toastr.error("Máximo 100 caracteres en el campo 'Apellidos'");
                else
                    if(!(/^(\(\+?\d{2,3}\)[\*|\s|\-|\.]?(([\d][\*|\s|\-|\.]?){6})(([\d][\s|\-|\.]?){2})?|(\+?[\d][\s|\-|\.]?){8}(([\d][\s|\-|\.]?){2}(([\d][\s|\-|\.]?){2})?)?)$/.test($("#txtTelefono").val()))) return toastr.error("Teléfono inválido'");
                    else
                        if($("#txtTelefono").val().length > 20 ) return toastr.error("Máximo 20 caracteres en el campo 'Teléfono'");
                        else
                            if( $("#txtGenero").val().length > 20 ) return toastr.error("Máximo 20 caracteres en el campo 'Género'");
                            else
                                if( $("#txtEstadoNacimiento").val().length > 50) return toastr.error("Máximo 50 caracteres en el campo 'Estado de Nacimiento'");
                                else
                                    if( $("#txtNacionalidad").val().length > 50) return toastr.error("Máximo 50 caracteres en el campo 'Nacionalidad'");
                                    else
                                        if( $("#txtCURP").val().length > 50) return toastr.error("Máximo 50 caracteres en el campo 'CURP'");
                                        else
                                            if($("#txtPasaporte").val().length > 50) return toastr.error("Máximo 50 caracteres en el campo 'Pasaporte'");
                                            else
                                                if($("#txtRFC").val().length > 50) return toastr.error("Máximo 50 caracteres en el campo 'RFC'");
                                                else
                                                    if($("#txtInversion").val().length > 50) return toastr.error("Máximo 50 caracteres en el campo 'Inversión'");
                                                    else
                                                        if( !(/^[0-9]+(\.[0-9]{1,8})?$/.test($("#txtInversion").val())) ) return toastr.error("Cantidad inválida, solo separa la cantidad decimal con un punto; puedes colocar hasta 8 decimales.");
                                                        else
                                                            if($("#txtPropietario").val().length > 10) return toastr.error("Máximo 10 caracteres en el campo 'Propietario'");
                                                            else
                                                                if($("#txtEtapa").val().length > 20) return toastr.error("Máximo 20 caracteres en el campo 'Etapa'");
                                                                else
                                                                    return true;
        },

        guardarCambiosInversionista: async function()
        {
            if(this.validarCamposInversionista()==true)
            {
                if(this.dropzone_archivo_pasaporte.files.length > 1)
                    return toastr.error("No se admite más de 1 archivo en pasaporte");

                if(this.dropzone_archivo_ine.files.length > 1)
                    return toastr.error("No se admite más de 1 archivo en INE");
                
                if(this.dropzone_archivo_constancia_sat.files.length > 1)
                    return toastr.error("No se admite más de 1 archivo en Constancia de Situación Fiscal");

                if(this.dropzone_archivo_pasaporte.files.length == 1 && this.dropzone_archivo_pasaporte.files[0].accepted == false)
                    return toastr.error("Archivo en pasaporte no compatible");

                if(this.dropzone_archivo_ine.files.length == 1 && this.dropzone_archivo_ine.files[0].accepted == false)
                    return toastr.error("Archivo en INE  no compatible");
                
                if(this.dropzone_archivo_constancia_sat.files.length == 1 && this.dropzone_archivo_constancia_sat.files[0].accepted == false)
                    return toastr.error("Archivo en Constancia de Situación Fiscal no compatible");

                if(this.dropzone_archivo_pasaporte.files.length < 1)
                {
                    this.pasaporte_editar = this.archivoPasaporte;
                    if(this.dropzone_archivo_ine.files.length < 1)
                    {
                        this.ine_editar = this.archivoINE;
                        if(this.dropzone_archivo_constancia_sat.files.length < 1)
                        {
                            this.constancia_sat_editar = this.archivoConstanciaSAT;
                            this.guardarEnBD();
                        }
                        else
                            if (this.dropzone_archivo_constancia_sat.files && this.dropzone_archivo_constancia_sat.files.length == 1) {
                                this.dropzone_archivo_constancia_sat.enqueueFiles(this.dropzone_archivo_constancia_sat.getFilesWithStatus(Dropzone.ADDED));    
                            }
                    }
                    else
                        if (this.dropzone_archivo_ine.files && this.dropzone_archivo_ine.files.length == 1) {
                            this.dropzone_archivo_ine.enqueueFiles(this.dropzone_archivo_ine.getFilesWithStatus(Dropzone.ADDED));    
                        }
                }
                else
                    if (this.dropzone_archivo_pasaporte.files && this.dropzone_archivo_pasaporte.files.length == 1) {
                        this.dropzone_archivo_pasaporte.enqueueFiles(this.dropzone_archivo_pasaporte.getFilesWithStatus(Dropzone.ADDED));    
                    }
            }

        },
        guardarEnBD: function()
        {
            const params ={   
                ID: ID,
                NOMBRE: this.nombre, 
                APELLIDOS: this.apellidos,
                TELEFONO: this.telefono, 
                GENERO: this.genero,
                FECHA_DE_NACIMIENTO: this.fecha,
                ESTADO_NACIMIENTO: this.estado, 
                NACIONALIDAD:this.nacionalidad,
                CURP: this.CURP,
                PASAPORTE: this.pasaporte,
                RFC: this.RFC,
                ARCHIVO_INE: this.ine_editar,
                ARCHIVO_PASAPORTE: this.pasaporte_editar,
                ARCHIVO_SITUACION_FISCAL: this.constancia_sat_editar,
                INVERSION: this.inversion,
                REPRESENTANTE_LEGAL: this.representante,
                PROPIETARIO: this.propietario,
                DOMICILIO: this.domicilioParaBD,
                ETAPA:this.etapa,
            };
            //alert(JSON.stringify(params));
            axios.put(GLOBAL_APISERVER + '/private/crowfounding/inversionista/editar/', params)
                .then(response => 
                {
                    if(response.data.response!="success")
                    {
                        Swal.fire(
                            '¡Ocurrió un problema al guardar los datos!',
                             response.data.message,
                            'error'
                        ).then(function() {
                                window.history.back();
                        });
                    }
                    else
                    {
                        Swal.fire(
                            '¡Datos guardados!',
                            'Proceso terminado correctamente: ' + response.data.message,
                            'success'
                        ).then(function() {
                            location. reload()
                        });
                    }
            });
        }
    },
});