axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        fechaActIng: '',
        fechaActTra: '',
        fechaActPagIni: '',
        fechaActPagFin: '',
        fechaActIngre: '',
    },
    mounted: async function() {
        KTApp.block('#card_body', {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Cargando...'
        });
        this.obtenerFechaActual();
        KTApp.unblock('#card_body');
        this.cambiarNombreTitulo();
    },
    methods: {
        obtenerFechaActual: function(){
            this.fechaActIng = moment().subtract(1, 'days').format('YYYY-MM-DD');
            this.fechaActTra = moment().subtract(1, 'days').format('YYYY-MM-DD');
            this.fechaActPagIni = moment().subtract(1, 'days').format('YYYY-MM-DD');
            this.fechaActPagFin = moment().format('YYYY-MM-DD');
            this.fechaActIngre = moment().subtract(1, 'days').format('YYYY-MM-DD');
        },
        generarInterfazProvision: async function(){
            if(this.fechaActIng == "") return toastr.error("Selecciona una fecha descargar la interfaz");
            let dia = this.fechaActIng;
            let provisiones = [];
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_entrada_mercancias/diarias/interfaz/?dia="+dia)
            .then(response => {
                //console.log(response)
                provisiones = response.data.data                
            }).catch(error => {
                console.log(error)
            });
            if(provisiones.length == 0){
                toastr.error("No hay datos disponibles en esta fecha");                
            } else {
                toastr.success("Datos obtenidos");
                let uuids = [];
                //Creación de TXT interfaz de provisión
                let a = document.createElement('a');
                let text = "";
                moment.locale('es');
                let fechaGFormat = moment(dia).format('DD MMM YYYY').toUpperCase();
                provisiones.forEach((provision, index, array) => {
                    if(index == array.length-1){
                        uuids.push(provision.xmluuid)
                        text += "M1 500001000                      " + "F-" + provision.DPREFFACTURA; for(let i = (2 + Number(provision.DPREFFACTURA.length)); i < 31; i++){text += " ";} text += "0 " + provision.xmlsubtotal; for(let j = (2 + Number(provision.xmlsubtotal.length)); j < 23; j++){text += " ";} text += "0          0.0                  " + provision.xmlnombre; for(let k = provision.xmlnombre.length; k < 104; k++){text += " ";} text += "7 " + provision.xmluuid + "\n";
                            text += "M1 " + provision.xmluuid + "\n";
                            if(provision.xmliva !== "0.00"){
                                text += "AM 110001000                      " + "F-" + provision.DPREFFACTURA; for(let i = (2 + Number(provision.DPREFFACTURA.length)); i < 31; i++){text += " ";} text += "0 " + provision.xmliva; for(let j = (2 + Number(provision.xmliva.length)); j < 23; j++){text += " ";} text += "0          0.0                  " + provision.xmlnombre; for(let k = provision.xmlnombre.length; k < 104; k ++){text += " ";} text += provision.xmluuid + "\n";
                                text += "M1 " + provision.xmluuid + "\n";
                            }
                            if(provision.xmlieps !== "0.00"){
                                text += "AM 110001000                      " + "F-" + provision.DPREFFACTURA; for(let i = (2 + Number(provision.DPREFFACTURA.length)); i < 31; i++){text += " ";} text += "0 " + provision.xmlieps; for(let j = (2 + Number(provision.xmlieps.length)); j < 23; j++){text += " ";} text += "0          0.0                  " + provision.xmlnombre; for(let k = provision.xmlnombre.length; k < 104; k ++){text += " ";} text += provision.xmluuid + "\n";
                                text += "M1 " + provision.xmluuid + "\n";
                            }
                            text += "AM 110001000                      " + "F-" + provision.DPREFFACTURA; for(let i = (2 + Number(provision.DPREFFACTURA.length)); i < 31; i++){text += " ";} text += "1 " + provision.xmltotal; for(let j = (2 + Number(provision.xmltotal.length)); j < 23; j++){text += " ";} text += "0          0.0                  " + provision.xmlnombre; for(let k = provision.xmlnombre.length; k < 104; k ++){text += " ";} text += provision.xmluuid + "\n";
                            text += "M1 " + provision.xmluuid + "\n";
                        text += "AM " + provision.xmluuid + "\n";
                        uuids.forEach(uuid => {
                            text += "AD " + uuid + "\n";
                        });
                        //console.log(uuids)
                    }else{
                        if(index != 0 && provision.xmlFecha != array[(index-1)].xmlFecha){
                            //console.log(uuids)
                            text += "AM " + array[(index-1)].xmluuid + "\n";
                            uuids.forEach(uuid => {
                                text += "AD " + uuid + "\n";
                            });
                            uuids = []
                            text += "P  " + moment(provision.xmlFecha).format('YYYYMMDD') + "    3        10 1 0          Entradas de Mercancía " + fechaGFormat + "                                                                    11 0 0                                      \n";
                            text += "M1 500001000                      " + "F-" + provision.DPREFFACTURA; for(let i = (2 + Number(provision.DPREFFACTURA.length)); i < 31; i++){text += " ";} text += "0 " + provision.xmlsubtotal; for(let j = (2 + Number(provision.xmlsubtotal.length)); j < 23; j++){text += " ";} text += "0          0.0                  " + provision.xmlnombre; for(let k = provision.xmlnombre.length; k < 104; k++){text += " ";} text += "7 " + provision.xmluuid + "\n";
                            text += "M1 " + provision.xmluuid + "\n";
                            if(provision.xmliva !== "0.00"){
                                text += "AM 110001000                      " + "F-" + provision.DPREFFACTURA; for(let i = (2 + Number(provision.DPREFFACTURA.length)); i < 31; i++){text += " ";} text += "0 " + provision.xmliva; for(let j = (2 + Number(provision.xmliva.length)); j < 23; j++){text += " ";} text += "0          0.0                  " + provision.xmlnombre; for(let k = provision.xmlnombre.length; k < 104; k ++){text += " ";} text += provision.xmluuid + "\n";
                                text += "M1 " + provision.xmluuid + "\n";
                            }
                            if(provision.xmlieps !== "0.00"){
                                text += "AM 110001000                      " + "F-" + provision.DPREFFACTURA; for(let i = (2 + Number(provision.DPREFFACTURA.length)); i < 31; i++){text += " ";} text += "0 " + provision.xmlieps; for(let j = (2 + Number(provision.xmlieps.length)); j < 23; j++){text += " ";} text += "0          0.0                  " + provision.xmlnombre; for(let k = provision.xmlnombre.length; k < 104; k ++){text += " ";} text += provision.xmluuid + "\n";
                                text += "M1 " + provision.xmluuid + "\n";
                            }
                            text += "AM 110001000                      " + "F-" + provision.DPREFFACTURA; for(let i = (2 + Number(provision.DPREFFACTURA.length)); i < 31; i++){text += " ";} text += "1 " + provision.xmltotal; for(let j = (2 + Number(provision.xmltotal.length)); j < 23; j++){text += " ";} text += "0          0.0                  " + provision.xmlnombre; for(let k = provision.xmlnombre.length; k < 104; k ++){text += " ";} text += provision.xmluuid + "\n";
                            text += "M1 " + provision.xmluuid + "\n";
                            uuids.push(provision.xmluuid);
                        }else{
                            if(uuids.length == 0){
                                text += "P  " + moment(provision.xmlFecha).format('YYYYMMDD') + "    3        10 1 0          Entradas de Mercancía " + fechaGFormat + "                                                                    11 0 0                                      \n";
                            }
                            text += "M1 500001000                      " + "F-" + provision.DPREFFACTURA; for(let i = (2 + Number(provision.DPREFFACTURA.length)); i < 31; i++){text += " ";} text += "0 " + provision.xmlsubtotal; for(let j = (2 + Number(provision.xmlsubtotal.length)); j < 23; j++){text += " ";} text += "0          0.0                  " + provision.xmlnombre; for(let k = provision.xmlnombre.length; k < 104; k++){text += " ";} text += "7 " + provision.xmluuid + "\n";
                            text += "M1 " + provision.xmluuid + "\n";
                            if(provision.xmliva !== "0.00"){
                                text += "AM 110001000                      " + "F-" + provision.DPREFFACTURA; for(let i = (2 + Number(provision.DPREFFACTURA.length)); i < 31; i++){text += " ";} text += "0 " + provision.xmliva; for(let j = (2 + Number(provision.xmliva.length)); j < 23; j++){text += " ";} text += "0          0.0                  " + provision.xmlnombre; for(let k = provision.xmlnombre.length; k < 104; k ++){text += " ";} text += provision.xmluuid + "\n";
                                text += "M1 " + provision.xmluuid + "\n";
                            }
                            if(provision.xmlieps !== "0.00"){
                                text += "AM 110001000                      " + "F-" + provision.DPREFFACTURA; for(let i = (2 + Number(provision.DPREFFACTURA.length)); i < 31; i++){text += " ";} text += "0 " + provision.xmlieps; for(let j = (2 + Number(provision.xmlieps.length)); j < 23; j++){text += " ";} text += "0          0.0                  " + provision.xmlnombre; for(let k = provision.xmlnombre.length; k < 104; k ++){text += " ";} text += provision.xmluuid + "\n";
                                text += "M1 " + provision.xmluuid + "\n";
                            }
                            text += "AM 110001000                      " + "F-" + provision.DPREFFACTURA; for(let i = (2 + Number(provision.DPREFFACTURA.length)); i < 31; i++){text += " ";} text += "1 " + provision.xmltotal; for(let j = (2 + Number(provision.xmltotal.length)); j < 23; j++){text += " ";} text += "0          0.0                  " + provision.xmlnombre; for(let k = provision.xmlnombre.length; k < 104; k ++){text += " ";} text += provision.xmluuid + "\n";
                            text += "M1 " + provision.xmluuid + "\n";
                            uuids.push(provision.xmluuid);
                        }
                    }
                });
                let diaFormat = dia.split('-');
                a.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
                a.setAttribute('download', `provision${diaFormat[0]}${diaFormat[1]}${diaFormat[2]}OSS990628CJA.txt`);
                a.style.display = 'none';
                document.body.appendChild(a);
                a.click();
                a.remove();  
            }                      
        },
        generarInterfazTraspasos: async function(){
            if(this.fechaActTra == "") return toastr.error("Selecciona una fecha para descargar la interfaz");
            let dia = this.fechaActTra;
            let traspasos = [];
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_traspasos_mercancia/diarias/interfaz/?fecha="+dia)
            .then(response => {
                //console.log(response);
                traspasos = response.data.data;
            }).catch(error => {
                console.log(error);
            });
            console.log(traspasos)
            if(traspasos.length==0){
                toastr.error("No hay datos disponibles en esta fecha");
            }else {
                toastr.success("Datos obtenidos");
                let a = document.createElement('a');
                let text = "";
                moment().locale('es');
                let fechaGFormat = moment(dia).format('DD MMM YYYY').toUpperCase();
                text += "P  "+moment(dia).format("YYYYMMDD") + "    3        10 1 0          Traspaso de Inventarios a Sucursal " + fechaGFormat + "                                                       11 1 0                                      \n";
                traspasos.forEach(traspaso => {
                    text += "M1 " + traspaso.vch_3 + "                      REM-" + traspaso.FACTURA;
                    for(let i = (4 + Number(traspaso.FACTURA.length)); i < 31; i++){text += " ";}
                    text += "0 " + traspaso.SUBTOTAL;
                    for(let j = traspaso.SUBTOTAL.length; j < 21; j++){text += " ";}
                    text += "0          0.0                  Traspaso de Inventarios                                                                              ";
                    for(let k = 0; k < (4 - Number(traspaso.vch_2.length)); k++){text += " ";}
                    text += traspaso.vch_2 + "                                      \n";
                });
                traspasos.forEach(traspaso => {
                    text += "M1 106098000                      REM-" + traspaso.FACTURA;
                    for(let i = (4 + Number(traspaso.FACTURA.length)); i < 31; i++){text += " ";}
                    text += "1 " + traspaso.SUBTOTAL;
                    for(let j = traspaso.SUBTOTAL.length; j < 21; j++){text += " ";}
                    text += "0          0.0                  Traspaso de Inventarios                                                                              ";
                    text += "  98                                      \n";
                });
                a.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURI(text));
                a.setAttribute('download', `traspaso${moment(dia).format("YYYYMMDD")}OSS990628CJA.txt`);
                a.style.display = 'none';
                document.body.appendChild(a);
                a.click();
                a.remove();
            }            
        },
        generarInterfazPagoProveedores: async function(){
            if(this.fechaActPagIni == "") return toastr.error("Selecciona una fecha de inicio para la interfaz de pago a proveedores");
            if(this.fechaActPagFin == "") return toastr.error("Selecciona una fecha final para la interfaz de pago a proveedores");

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });

            let pagosProv = [];
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_pagos_proveedores/interfaz/?fechaPagIni="+this.fechaActPagIni+"&fechaPagFin="+this.fechaActPagFin)
            .then(response => {
                +console.log(response);
                pagosProv = response.data.pagosProveedor;
            }).catch(error => {
                console.log(error)
            });

            if (pagosProv.length == 0) {
                toastr.error("No hay pagos disponibles para ese rango de fechas");
            } else {
                toastr.success("Pagos obtenidos");

                let today = moment().format('YYYY-MM-DD');
                let fechaSeparada = today.split("-");
                let a = document.createElement('a');
                let b = document.createElement('a');
                let text = "";
                let textInter = "";

                pagosProv.forEach(pagoProv => {
                    //Generación de formato en TXT
                    if (pagoProv[0].BANCO.toUpperCase() === 'BANORTE') {
                        text += "P  " + fechaSeparada[0]+""+fechaSeparada[1]+""+fechaSeparada[2]+ "    7        10 1 0          " + pagoProv[0].PROV_RAZON_SOCIAL; for(let i = pagoProv[0].PROV_RAZON_SOCIAL.length; i < 101; i++){text += " ";} text += "11 0 0                                      \n";
                    
                        pagoProv.forEach(pago => {
                            if(pago.TM == "NC"){
                                text += "M1 200001001                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){text += " ";} text += "0 " + pago.TOTAL; for(let k = (2 + Number(pago.TOTAL.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "   2 " + pago.UUID + "\n";
                                text += "AM " + pago.UUID + "\n";
                                if(pago.IVA_SF != "0.00"){
                                    text += "M1 109001000                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){text += " ";} text  += "0 " + pago.IVA_SF; for(let k = (2 + Number(pago.IVA_SF.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                                    text += "AM " + pago.UUID + "\n";
                                    text += "M1 110001000                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){text += " ";} text += "1 " + pago.IVA_SF; for(let k = (2 + Number(pago.IVA_SF.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                                    text += "AM " + pago.UUID + "\n";
                                }
                                if(pago.IEPS != "0.00"){
                                    text += "M1 109002000                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){text += " ";} text += "0 " + pago.IEPS; for(let k = (2 + Number(pago.IEPS.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                                    text += "AM " + pago.UUID + "\n";
                                    text += "M1 110002000                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){text += " ";} text += "1 " + pago.IEPS; for(let k = (2 + Number(pago.IEPS.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                                    text += "AM " + pago.UUID + "\n";
                                }
                            }else{
                                text += "M1 200001001                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){text += " ";} text += "0 " + pago.TOTAL; for(let k = (2 + Number(pago.TOTAL.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "   2 " + pago.UUID + "\n";
                                text += "AM " + pago.UUID + "\n";
                                if(pago.IVA_SF != "0.00"){
                                    text += "M1 109001000                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){text += " ";} text += "0 " + pago.IVA_SF; for(let k = (2 + Number(pago.IVA_SF.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                                    text += "AM " + pago.UUID + "\n";
                                    text += "M1 110001000                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){text += " ";} text += "1 " + pago.IVA_SF; for(let k = (2 + Number(pago.IVA_SF.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                                    text += "AM " + pago.UUID + "\n";
                                }
                                if(pago.IEPS != "0.00"){
                                    text += "M1 109002000                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){text += " ";} text += "0 " + pago.IEPS; for(let k = (2 + Number(pago.IEPS.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                                    text += "AM " + pago.UUID + "\n";
                                    text += "M1 110002000                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){text += " ";} text += "1 " + pago.IEPS; for(let k = (2 + Number(pago.IEPS.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                                    text += "AM " + pago.UUID + "\n";
                                }
                            }
                        });
                        pagoProv.forEach(pago => {
                            text += "AM "+ pago.UUID+"\n";
                        });
                        pagoProv.forEach(pago => {
                            text += "AD "+ pago.UUID+"\n";
                        });
                    } else {
                        textInter += "P  " + fechaSeparada[0]+""+fechaSeparada[1]+""+fechaSeparada[2]+ "    7        10 1 0          " + pagoProv[0].PROV_RAZON_SOCIAL; for(let i = pagoProv[0].PROV_RAZON_SOCIAL.length; i < 101; i++){textInter += " ";} textInter += "11 0 0                                      \n";
                    
                        pagoProv.forEach(pago => {
                            if(pago.TM == "NC"){
                                textInter += "M1 200001001                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){textInter += " ";} textInter += "0 " + pago.TOTAL; for(let k = (2 + Number(pago.TOTAL.length)); k < 21; k++){textInter += " ";} textInter += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){textInter += " ";} textInter += "   2 " + pago.UUID + "\n";
                                textInter += "AM " + pago.UUID + "\n";
                                if(pago.IVA_SF != "0.00"){
                                    textInter += "M1 109001000                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){textInter += " ";} textInter  += "0 " + pago.IVA_SF; for(let k = (2 + Number(pago.IVA_SF.length)); k < 21; k++){textInter += " ";} textInter += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){textInter += " ";} textInter += "9999 " + pago.UUID + "\n";
                                    textInter += "AM " + pago.UUID + "\n";
                                    textInter += "M1 110001000                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){textInter += " ";} textInter += "1 " + pago.IVA_SF; for(let k = (2 + Number(pago.IVA_SF.length)); k < 21; k++){textInter += " ";} textInter += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){textInter += " ";} textInter += "9999 " + pago.UUID + "\n";
                                    textInter += "AM " + pago.UUID + "\n";
                                }
                                if(pago.IEPS != "0.00"){
                                    textInter += "M1 109002000                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){textInter += " ";} textInter += "0 " + pago.IEPS; for(let k = (2 + Number(pago.IEPS.length)); k < 21; k++){textInter += " ";} textInter += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){textInter += " ";} textInter += "9999 " + pago.UUID + "\n";
                                    textInter += "AM " + pago.UUID + "\n";
                                    textInter += "M1 110002000                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){textInter += " ";} textInter += "1 " + pago.IEPS; for(let k = (2 + Number(pago.IEPS.length)); k < 21; k++){textInter += " ";} textInter += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){textInter += " ";} textInter += "9999 " + pago.UUID + "\n";
                                    textInter += "AM " + pago.UUID + "\n";
                                }
                            }else{
                                textInter += "M1 200001001                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){textInter += " ";} textInter += "0 " + pago.TOTAL; for(let k = (2 + Number(pago.TOTAL.length)); k < 21; k++){textInter += " ";} textInter += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){textInter += " ";} textInter += "   2 " + pago.UUID + "\n";
                                textInter += "AM " + pago.UUID + "\n";
                                if(pago.IVA_SF != "0.00"){
                                    textInter += "M1 109001000                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){textInter += " ";} textInter += "0 " + pago.IVA_SF; for(let k = (2 + Number(pago.IVA_SF.length)); k < 21; k++){textInter += " ";} textInter += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){textInter += " ";} textInter += "9999 " + pago.UUID + "\n";
                                    textInter += "AM " + pago.UUID + "\n";
                                    textInter += "M1 110001000                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){textInter += " ";} textInter += "1 " + pago.IVA_SF; for(let k = (2 + Number(pago.IVA_SF.length)); k < 21; k++){textInter += " ";} textInter += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){textInter += " ";} textInter += "9999 " + pago.UUID + "\n";
                                    textInter += "AM " + pago.UUID + "\n";
                                }
                                if(pago.IEPS != "0.00"){
                                    textInter += "M1 109002000                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){textInter += " ";} textInter += "0 " + pago.IEPS; for(let k = (2 + Number(pago.IEPS.length)); k < 21; k++){textInter += " ";} textInter += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){textInter += " ";} textInter += "9999 " + pago.UUID + "\n";
                                    textInter += "AM " + pago.UUID + "\n";
                                    textInter += "M1 110002000                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){textInter += " ";} textInter += "1 " + pago.IEPS; for(let k = (2 + Number(pago.IEPS.length)); k < 21; k++){textInter += " ";} textInter += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){textInter += " ";} textInter += "9999 " + pago.UUID + "\n";
                                    textInter += "AM " + pago.UUID + "\n";
                                }
                            }
                        });
                        pagoProv.forEach(pago => {
                            textInter += "AM "+ pago.UUID+"\n";
                        });
                        pagoProv.forEach(pago => {
                            textInter += "AD "+ pago.UUID+"\n";
                        });
                    }
                });

                a.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
                a.setAttribute('download', `polizaRef${fechaSeparada[2]}${fechaSeparada[1]}${fechaSeparada[0]}.txt`);
                a.style.display = 'none';
                document.body.appendChild(a);
                a.click();
                a.remove();

                b.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(textInter));
                b.setAttribute('download', `interbancaria${fechaSeparada[2]}${fechaSeparada[1]}${fechaSeparada[0]}.txt`);
                b.style.display = 'none';
                document.body.appendChild(b);
                b.click();
                b.remove();
            }

            KTApp.unblockPage();
        },
        generarInterfazIngresos: async function(){
            if(this.fechaActIngre == "") return toastr.error("Selecciona una fecha para descargar la interfaz de ingresos");

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });

            let interfaz_ingresos = "";
            let nombre_interfaz_ingresos = "";
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_ingresos_tiendas/interfaz/?fecha="+this.fechaActIngre)
            .then(response => {
                //console.log(response.data);
                interfaz_ingresos = response.data.interfaz_ingresos;
                nombre_interfaz_ingresos = response.data.nombre_interfaz_ingresos;
            }).catch(error => {
                console.log(error);
            });

            KTApp.unblockPage();

            if (interfaz_ingresos.length == 0) {
                toastr.error("No hay ingresos disponibles para esta fecha");
            } else {
                toastr.success("Ingresos obtenidos");

                let a = document.createElement('a');
                a.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(interfaz_ingresos));
                a.setAttribute('download', `${nombre_interfaz_ingresos}.txt`);
                a.style.display = 'none';
                document.body.appendChild(a);
                a.click();
                a.remove();
            }
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },

});