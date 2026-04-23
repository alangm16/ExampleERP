axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        hasSelected: false,
        fecha: moment().format('YYYY-MM-DD'),
        hasData: false,
        facturas: [],
        folioDB: '',
        fechaModal: moment().format('YYYY-MM-DD'),
        selectedInterfaces: [],
        totalProgramado: "0.00",
        resumenInterfaces: "",
        pagos_interbancarios: [],
        pagos_proveedores: [],
        interfaces_interbancarias: [],
        interfaces_proveedores: []
    },
    mounted: async function() {
        this.cambiarNombreTitulo();
        await this.obtenerFacturasProgramadas();
    },
    methods: {
        obtenerFacturasProgramadas: async function()
        {
            this.facturas = [];
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            this.hasSelected = true;
            this.hasData = false;
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/obtener/facturas_programadas_pago/interfaz_pago2/")
            .then(response => {
                //console.log(response);
                this.facturas = response.data.data;
                this.totalProgramado = response.data.TOTAL_PROGRAMADO == null? 0 : response.data.TOTAL_PROGRAMADO;
                this.hasData = true;
            }).catch(error => {
                console.log(error);
                this.hasData = false;
            });
            KTApp.unblock('#card_body');
        },
        obtenerFacturasProgramadasAnterior: async function(){
            this.facturas = [];
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            this.hasSelected = true;
            this.hasData = false;
            let fechaI = moment(this.fecha).startOf('isoWeek').format('YYYY-MM-DD');
            let fechaF = moment(this.fecha).endOf('isoWeek').format('YYYY-MM-DD');
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/obtener/facturas_programadas_pago/interfaz_pago/?fi="+fechaI+"&ff="+fechaF)
            .then(response => {
                //console.log(response);
                this.facturas = response.data.data;
                this.hasData = true;
            }).catch(error => {
                console.log(error);
                this.hasData = false;
            });
            KTApp.unblock('#card_body');
        },
        modalInsertDataBanco: function(){
            let th = this;
            $("#modal-datos-banco").modal("show");

        },
        registrarDatosBancarios: async function(){
            let data = {};
            this.facturas.forEach(interfaz => {
                let importe = interfaz.IMPORTE.replace(/,/g,"");
                if(data.hasOwnProperty(interfaz.PCLAVE)){
                    data[interfaz.PCLAVE]=[data[interfaz.PCLAVE][0]+Number(importe), interfaz.NO_CUENTA, interfaz.PCLAVE, interfaz.RFC];
                } else {
                    data[interfaz.PCLAVE]=[Number(importe), interfaz.NO_CUENTA, interfaz.PCLAVE, interfaz.RFC];
                }
            });            
            let interfacesProgramadas = [];
            Object.keys(data).forEach(item => {
                //console.log(data[item][0]);
                interfacesProgramadas.push({'pclave': data[item][2], 'importe': data[item][0], 'numCuenta': data[item][1], 'rfc': data[item][3]});
            });
            //console.log(interfacesProgramadas);
            let th = this;
            if(this.folioDB == "") return toastr.error("Ingresa un número de cuenta")
            if(this.fechaModal == "") return toastr.error("Selecciona una fecha")
            
            let post_data = {                
                FOLIO: this.folioDB,                                
                MOTIVO: 'PAGO A PROVEEDORES',
                FECHA1: this.fechaModal,
                ARREGLO: interfacesProgramadas
            }
            await axios.post(GLOBAL_APISERVER + "/private/supersoya/insertar/pago_bancario/proveedores/",post_data)
            .then(response => {
                //console.log(response)
                if(response.data.response === "success"){
                    th.generacionInterfacesPago(response.data.IDs);
                }else{
                    Swal.fire({
                        title: 'Error',
                        text: 'Ha sucedido un error, intente más tarde',
                        icon: 'error',
                        showConfirmButton: true,
                        confirmButtonText: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    })
                }
            }).catch(error => {
                console.log(error)
            })
                
        },
        generacionInterfacesPago: async function(ids){
            let directos = [], interbancarios = [];
            this.folioDB = '';
            this.folio2DB = '';
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/obtener/interfaz/pago_bancario/proveedores/?ids="+ids)
            .then(response => {
                //console.log(response);
                directos = response.data.data.DIRECTOS;
                interbancarios = response.data.data.INTERBANCARIOS;
            }).catch(error => {
                console.log(error)
            });
            if(directos.length == 0 && interbancarios.length == 0) {KTApp.unblock('#card_body'); return toastr.error("No se encontraron datos");}            
            if(directos.length > 0){
                //Creación de TXT para pagos directos
                let a = document.createElement('a');
                let text = "";
                let descargarDirect = false;
                directos.forEach(directo => {                    
                    if (directo.length > 0) { 
                        descargarDirect = true;                       
                        let fechaSeparada = directo[0].FECHA.split('-');
                        let anioDosDecimales = fechaSeparada[0].slice(2);
                        text += "02\t" + "P" + directo[0].PCLAVE + "\t" + directo[0].FOLIO + "\t" + directo[0].NO_CUENTA + "\t" + directo[0].IMPORTE + "\t" + fechaSeparada[2]+""+fechaSeparada[1]+""+anioDosDecimales + "\t" + directo[0].CONCEPTO + "\t" + directo[0].FOLIO_ALT + "\t\tx\n";    
                    }                    
                })  
                if (descargarDirect) {
                    a.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
                    a.setAttribute('download', `PROVEEDORES ${moment().format("DDMMYY")}.txt`);
                    a.style.display = 'none';
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                }              
            }
            if(interbancarios.length > 0){
                //Creación de TXT para pagos interbancarios
                let a = document.createElement('a');
                let text = "";
                let descargarInter = false;
                interbancarios.forEach(inter => {                    
                    if (inter.length > 0) {
                        descargarInter = true;
                        let fechaSeparada = inter[0].FECHA.split('-');
                        let anioDosDecimales = fechaSeparada[0].slice(2);
                        text += "05\t" + "P" + inter[0].PCLAVE; for(let i = (Number(inter[0].PCLAVE.length) + 1); i < 8; i++){text += " ";} text += inter[0].FOLIO + "\t" + inter[0].NO_CUENTA + "\t" + inter[0].IMPORTE; for(let i = Number(inter[0].IMPORTE.length); i < 13; i++){text += " ";} text += fechaSeparada[2]+""+fechaSeparada[1]+""+anioDosDecimales + "\t" + inter[0].CONCEPTO + "\t" + inter[0].FOLIO_ALT + "\t\t" + moment(inter[0].FECHA_2).format('DDMMYYYY')
                        + "\t\tx\n";    
                    }                    
                })
                if (descargarInter) {
                    a.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
                    a.setAttribute('download', `INTERBANCARIAS ${moment().format("DDMMYY")}.txt`);
                    a.style.display = 'none';
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                }
            }
            KTApp.unblock('#card_body');            
            $("#modal-datos-banco").modal("hide");
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        handleSelectedInterfaces: function(factura, folio){
            if(!this.selectedInterfaces.includes({'FACTURA':factura, 'FOLIO':folio})){
                this.selectedInterfaces.push({'FACTURA':factura, 'FOLIO':folio});
            }else{
                this.selectedInterfaces = this.selectedInterfaces.filter(item => item.FACTURA != factura && item.FOLIO != folio);
            }
        },
        cambiarFechaFacturas: async function(){
            let put_data = {};
            Swal.fire({
                icon: 'question',
                title: 'Selecciona la nueva fecha',
                html: `<input id="fechaChange" type="date" class="form-control">`,
                showConfirmButton: true,
                confirmButtonText: 'Aceptar'
            }).then(value => {
                if(value.isConfirmed){
                    put_data = {
                        FACTURAS: this.selectedInterfaces,
                        FECHA: document.getElementById('fechaChange').value
                    }
                    Swal.fire({
                        title: '¿Estas seguro?',
                        text: 'Las fechas de las facturas seleccionadas cambiarán',
                        icon: 'warning',
                        showCancelButton: true,
                        showConfirmButton: true,
                        cancelButtonText: 'Cancelar',
                        confirmButtonText: 'Aceptar'
                    }).then(val => {
                        if(val.isConfirmed){
                            axios.put(GLOBAL_APISERVER + "/private/supersoya/update/fecha_factura/programadas_interfaces/", put_data)
                            .then(response => {
                                console.log(response);
                                if(response.data.response == "success"){
                                    Swal.fire({
                                        title: '¡Excelente!',
                                        text: 'Fecha(s) actualizada(s) correctamente',
                                        icon: 'success',
                                        showConfirmButton: true,
                                        confirmButtonText: 'Aceptar'
                                    }).then(valu => {
                                        if(valu.isConfirmed){
                                            location.reload();
                                        }
                                    })
                                }else{
                                    Swal.fire({
                                        title: 'Error',
                                        text: 'Ocurrió un error, intente mas tarde',
                                        icon: 'error'
                                    });
                                }
                            }).catch(error => {
                                console.log(error)
                            });
                        }
                    })
                }
            });
        },

        generarInterfaces: async function()
        {
            let th = this;
            if(this.folioDB == "") return toastr.error("Ingresa un número de cuenta")
            if(this.fechaModal == "") return toastr.error("Selecciona una fecha")
            this.facturas = [];
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Generando ...'
            });

            $("#modal-datos-banco").modal("hide");

            let totalInterbancarias = 0, totalProveedores = 0, totalOmitidos = 0;
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/data/interfaces/interbancarias_proveedores/")
            .then(response => {
                let pagos = response.data.data;
                pagos.forEach(pago => 
                {
                    if(parseFloat(pago.IMPORTE) > 0)
                    {
                        if(pago.BANCO != "Banorte")
                            this.pagos_interbancarios.push(pago);
                        else
                            this.pagos_proveedores.push(pago);
                    }
                    else
                        totalOmitidos += parseFloat(pago.IMPORTE);
                });

                if(this.pagos_interbancarios.length == 0 && this.pagos_proveedores.length == 0)
                {
                    KTApp.unblock('#card_body');
                    return toastr.error("No se encontraron datos");
                }

                if(this.pagos_proveedores.length > 0)
                {
                    //Creación de TXT para pagos a proveedores (pagos directos)
                    let a = document.createElement('a');
                    let text = "";
                    let descargarDirect = false;
                    this.pagos_proveedores.forEach(pago => {
                            descargarDirect = true;                       
                            let fechaSeparada = th.fechaModal.split('-');
                            let anioDosDecimales = fechaSeparada[0].slice(2);
                            totalProveedores += parseFloat(pago.IMPORTE);
                            text += "02\t" + "P" + pago.PCLAVE + "\t" + th.folioDB + "\t" + pago.NO_CUENTA + "\t" + pago.IMPORTE + "\t" + fechaSeparada[2]+""+fechaSeparada[1]+""+anioDosDecimales + "\tPAGO A PROVEEDORES\tOSS990628CJA\t\t\tx\t\n";             
                    });

                    if(descargarDirect)
                    {
                        a.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
                        a.setAttribute('download', `PROVEEDORES ${moment().format("DDMMYY")}.txt`);
                        a.style.display = 'none';
                        document.body.appendChild(a);
                        a.click();
                        a.remove();
                    }            
                }

                if(this.pagos_interbancarios.length > 0)
                {
                    //Creación de TXT para pagos interbancarios
                    let a = document.createElement('a');
                    let text = "";
                    let descargarInter = false;
                    this.pagos_interbancarios.forEach(pago => {
                            descargarInter = true;                       
                            let fechaSeparada = th.fechaModal.split('-');
                            let anioDosDecimales = fechaSeparada[0].slice(2);
                            totalInterbancarias += parseFloat(pago.IMPORTE);
                            text += "05\t" + "P" + pago.PCLAVE + "\t" + th.folioDB + "\t" + pago.NO_CUENTA +"\t" + pago.IMPORTE + "\t" + fechaSeparada[2]+""+fechaSeparada[1]+""+anioDosDecimales + "\t" + "PAGO A PROVEEDORES" + "\t" + "OSS990628CJA" + "\t\t" + moment(th.fechaModal).format('DDMMYYYY') + "\tx\t\n";
                    });

                    if(descargarInter)
                    {
                        a.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
                        a.setAttribute('download', `INTERBANCARIAS ${moment().format("DDMMYY")}.txt`);
                        a.style.display = 'none';
                        document.body.appendChild(a);
                        a.click();
                        a.remove();
                    }
                }
                KTApp.unblock('#card_body');           

                th.resumenInterfaces = " | Total en interfaces: $ " + (totalProveedores + totalInterbancarias).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                Swal.fire({
                    icon: 'success',
                    title: '¡Interfaces generadas exitosamente!',
                    html:   "Total pago a proveedores: $ " + totalProveedores.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + " (" + (this.pagos_proveedores.length) + " interfaces)" +
                            "<br>Total interbancarias: $ " + totalInterbancarias.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + " (" + (this.pagos_interbancarios.length) + " interfaces)" +
                            "<br><br>Total en interfaces: $ <strong>" + (totalProveedores + totalInterbancarias).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + " (" + (this.pagos_interbancarios.length + this.pagos_proveedores.length) + " interfaces)</strong>" +
                            "<br><br>Total proveedores omitidos: $ " + totalOmitidos.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + " (" + (pagos.length - this.pagos_interbancarios.length - this.pagos_proveedores.length) + " proveedores)",
                    width: '40%',
                    showConfirmButton: true,
                    confirmButtonText: 'OK',
                });

            }).catch(error => {
                console.log(error);
                return toastr.error("Imposible obtener las interfaces, recargue la página e inténtelo nuevamente");
            });
            KTApp.unblock('#card_body');

            this.pagos_interbancarios = [];
            this.pagos_proveedores = [];
            this.interfaces_interbancarias = [];
            this.interfaces_proveedores  = [];
            this.obtenerFacturasProgramadas();
            
        }
    },

});