axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        Tiendas: [],
        Tienda: "0",
        ImportarDisabled: true,
        ConteoInventario: [],
        Articulos: [],
        ArticulosToExcel : [],
        InformacionValuacion: [],
        Fecha : "",
        ExistenElementosExcel : false,
        ExistenElementosConteo : false,
        ExistenElementosValuacion: false,
        ExisteInicioDeInventario: true,
        total_costo_faltante : 0,
        total_costo_sobrante : 0,

        total_venta_faltante : 0,
        total_venta_sobrante : 0,

        total_costo : 0,
        total_venta : 0,

        reporteValuacion : "",
        widthHojaPdf: "100%",

        opcionesNumeroFormato : {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
            useGrouping: true,
          },
        costo_preinventario: 0,
        venta_preinventario:0,
        costo_inventario:0,
        venta_inventario:0,
        importe_venta_entre_inventario_costo:0,
        importe_venta_entre_inventario_venta:0,
        merma_costo:0,
        merma_venta:0,
        porcentaje_merma_costo: 0,
        porcentaje_merma_venta: 0,
        porcentaje_relacion_venta_costo:0,
        porcentaje_relacion_venta_venta:0,

    },
    mounted: async function() {

        console.log(this.Tiendas);

        await this.getTiendas();
        this.cambiarNombreTitulo();

        console.log(this.Tiendas);
    },
    methods: {

        limpiarTodo: function() {
            this.Tienda = "0";
            this.ImportarDisabled = true;
            this.ConteoInventario = [];
            this.Articulos = [];
            this.ArticulosToExcel = [];
            this.Fecha = "";
            this.ExistenElementosExcel = false;
            this.ExistenElementosConteo = false;
            this.ExistenElementosValuacion = false;
        },

        getTiendas: async function()
        {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });

            await axios.get(`${GLOBAL_APISERVER}/private/supersoya/get_tiendas_nombres_alf/`)
            .then(response => {
                console.log(response.data)
                this.Tiendas = response.data.data;
                KTApp.unblockPage();

            })
            .catch(error => {
                KTApp.unblockPage();

                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: error
                    });

            });

            console.log(this.Tiendas);
            console.log("Entre Aqui");
        },

        cambiarNombreTitulo: function()
        {
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },

        getInventario: async function() {

            if (this.ExistenElementosConteo || this.ExistenElementosExcel || this.ExistenElementosValuacion) {
                this.ExistenElementosConteo = false;
                this.ExistenElementosExcel = false;
                this.ExistenElementosValuacion = false;
            }

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            
            await axios.get(`${GLOBAL_APISERVER}/private/supersoya/inventario_fisico/obtener/?tienda=${this.Tienda}`)
            .then(response => {

                if (response.data.response == "error") {
                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: response.data.message
                    });

                } else {

                    this.Articulos = response.data.articulos;

                    let ArticulosString = "";

                    this.Articulos.forEach( articulos => {

                        ArticulosString += articulos.iclave + "\t" 
                        + articulos.ICODIGOBARRAS + "\t" 
                        + articulos.IDESC + "\t" 
                        + articulos.atexist + "\n"; 


                    });

                    let blob1 = new Blob(
                                [ArticulosString], 
                                {type: "text/plain;charset=utf-8"}
                                );

                    //Check the Browser.
                    var isIE = false || !!document.documentMode;
                    if (isIE) {
                        window.navigator.msSaveBlob(blob1, "Invent.txt");
                    } else {
                        var url = window.URL || window.webkitURL;
                        link = url.createObjectURL(blob1);
                        var a = document.createElement("a");
                        a.download = "Invent.txt";
                        a.href = link;
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                    }

                    KTApp.unblockPage();

                }

                this.limpiarTodo();
                KTApp.unblockPage();
            })
            .catch(error => {
                KTApp.unblockPage();

                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: error
                    });

            });


        },

        cargarArchivo: function() {            

            if (this.Tienda == "0") {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "Selecciona una tienda"
                });
                return;
            }                        

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });

            const archivoInput = document.getElementById('archivo_txt');
            archivoInput.click();

            KTApp.unblockPage();            

        },

        importarArchivo: async function() {

            if (this.ExistenElementosExcel == true || this.ExistenElementosValuacion == true) {
                this.ExistenElementosExcel = false;
                this.ExistenElementosValuacion = false;
            }           

            const datos = {
                tienda: this.Tienda,
                objetos: this.ConteoInventario
            }

            const auxConteoInventario = this.ConteoInventario;
            
            if (this.ConteoInventario.length == 0) {
                toastr.warning("No hay datos para importar");
                return;

            } else {
                try {
                    KTApp.blockPage({
                        overlayColor: '#000000',
                        state: 'primary',
                        message: 'Procesando...'
                    });

                    const response = await axios.put(`${GLOBAL_APISERVER}/private/supersoya/conteo/importar/`, datos);

                    KTApp.unblockPage();

                    if (response.data.response == "success" ) {
                        Swal.fire({
                            icon: "success",
                            title: "Existoso",
                            text: response.data.message
                        });

                        toastr.warning("Te recomendamos hacer el ajuste ahora");

                    } else {
                        Swal.fire({
                            icon: "warning",
                            title: response.data.message,
                            text: response.data.error
                        });
                    }

                    this.limpiarTodo();

                    this.ConteoInventario = auxConteoInventario;

                } catch (error) {

                    KTApp.unblockPage();

                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: error
                    });
                }
            }

        },

        quitarArchivoInput: function() {
            const archivoInput = document.getElementById('archivo_txt');
            archivoInput.value = '';
        },

        leerArchivo: function() {

              KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Procesando...'
                });  
            try {

                if (this.ExistenElementosExcel == true || this.ExistenElementosValuacion== true) {
                    this.limpiarTodo();
                }                                            
                const self = this;

                const archivoSeleccionado = document.getElementById('archivo_txt').files[0];
                const lector = new FileReader();
                lector.readAsText(archivoSeleccionado);
            
                lector.onload = function(e) {
                    const contenido = e.target.result;
                    const lineas = contenido.split('\n');
            
                    const objetos = lineas.map(linea => {
                        const partes = linea.split('\t');
                        return {

                            CLAVE: partes[0],
                            DESCRIPCION: partes[1],
                            FISICO: partes[2],
                            TEORICO: partes[3],
                            DIFERENCIA: partes[4],
                            
                        };
                    });

                    self.ConteoInventario = objetos;
                    self.ImportarDisabled = false;
                    self.quitarArchivoInput();
                    self.ExistenElementosConteo = true;                     
            
                };

            } catch (error) {

                    KTApp.unblockPage(); 
                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: error
                    });

                this.ImportarDisabled = true;
                this.ExistenElementosConteo = false;
            }

            KTApp.unblockPage(); 
        
        },

        ajustarInventario: async function() {

            const datos = {
                tienda: this.Tienda,
                objetos: this.ConteoInventario
            }

            if (this.ConteoInventario.length == 0) {
                toastr.warning("No hay datos para importar");
                return;
            } else {
                
                try {
                    KTApp.blockPage({
                        overlayColor: '#000000',
                        state: 'primary',
                        message: 'Procesando...'
                    });


                    const response = await axios.post(`${GLOBAL_APISERVER}/private/supersoya/ajuste-inventario/`, datos);

                    KTApp.unblockPage();

                    if (response.data.response == "success" ) {
                        Swal.fire({
                            icon: "success",
                            title: "Existoso",
                            text:  response.data.message
                        });

                        
                    } else {
                        Swal.fire({
                            icon: "warning",
                            title: response.data.message,
                            text: response.data.error
                        });
                    }

                    this.limpiarTodo();

                } catch (error) {

                    KTApp.unblockPage();

                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: error
                    });
                }
            }

        },

        exportarExcel: async function() {

            // let NombreTienda = this.Tiendas.find( tienda => tienda.TCLAVE == this.Tienda).TNOMBRE;
            
            toastr.success("En breve se descargará el excel de comisiones");
            let table = document.getElementById("tabla-diferencias");
            await TableToExcel.convert(table, {
                name: `Reporte.Diff.Teorico_Fisico_${this.Fecha}_${this.Tienda}.xlsx`,
                sheet: {
                    name: 'Reporte Diferencias'
                }
            });

            this.limpiarTodo();

        },

        exportarPdf: async function() {                
            //toastr.success("En breve se descargará el pdf de valuación de inventario");

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });    
            
            $("#reporteValuacion").addClass("d-none");
            this.widthHojaPdf = "21.59cm";
            this.generarReporte();            
            await  $('#reporteValuacion').printThis({
                importCSS: false,
                importStyle: false,                       
                printDelay: 1000,         
            });
            
            KTApp.unblockPage();
            this.widthHojaPdf = "100%";
            this.limpiarTodo();        
            this.ExistenElementosValuacion = true;    
        },

        obtenerDiferencias: async function() {

            if (this.ExistenElementosConteo == true || this.ExistenElementosValuacion == true) {
                this.ExistenElementosConteo = false;
                this.ExistenElementosValuacion = false;
            }
            
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            
            await axios.get(`${GLOBAL_APISERVER}/private/supersoya/reporte-inventario/?tienda=${this.Tienda}&fecha=${this.Fecha}`)
            .then(response => {

                if (response.data.response == "error") {
                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: response.data.message
                    });

                } else {

                    this.total_costo_faltante = 0;
                    this.total_costo_sobrante = 0;

                    this.total_venta_faltante = 0;
                    this.total_venta_sobrante = 0;

                    this.ArticulosToExcel = response.data.articulos;
                    this.ArticulosToExcel.sort((a, b) => parseFloat(a.DIFERENCIA) - parseFloat(b.DIFERENCIA));

                    this.Tienda = response.data.tienda;

                    if (this.ArticulosToExcel.length > 0) {
                        this.ExistenElementosExcel = true;
                    }

                    for (let index = 0; index < this.ArticulosToExcel.length; index++) {

                        aux_costo = parseFloat(this.ArticulosToExcel[index].COSTO)
                        aux_venta = parseFloat(this.ArticulosToExcel[index].VENTA)

                        if (aux_costo > 0) {
                            this.total_costo_sobrante += aux_costo;
                        } else {
                            this.total_costo_faltante += aux_costo;
                        }

                        if (aux_venta > 0) {
                            this.total_venta_sobrante += aux_venta;
                        } else {
                            this.total_venta_faltante += aux_venta;
                        }

                    }

                    this.total_costo = this.total_costo_sobrante + this.total_costo_faltante;
                    this.total_venta = this.total_venta_sobrante + this.total_venta_faltante;


                }


            })
            .catch(error => {
                KTApp.unblockPage();

                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: error
                    });
            });

            KTApp.unblockPage();

        },

        obtenerValuacion: async function() {

            if (this.ExistenElementosConteo == true || this.ExistenElementosExcel == true) {
                this.ExistenElementosConteo = false;
                this.ExistenElementosExcel = false;
            }

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            
            await axios.get(`${GLOBAL_APISERVER}/private/supersoya/articulos/valuacion?tienda=${this.Tienda}&fecha=${this.Fecha}`)
            .then(response => {

                if (response.data.response == "error") {
                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: response.data.message
                    });
                    

                } else {

                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: response.data.message            
                    });
                    
                    this.InformacionValuacion = response.data.data;
                    this.calcularValuacion();
                    this.generarReporte();
                    this.ExistenElementosValuacion = true;                    
                    $("#reporteValuacion").removeClass("d-none");
                }
            }).catch(error => {
                KTApp.unblockPage();

                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: error
                    });
            });            

            KTApp.unblockPage();
        },

        calcularValuacion: function(){
            let preinventario = this.InformacionValuacion.PREINVENTARIO;
            let inventario = this.InformacionValuacion.INVENTARIO;
            this.importe_venta_entre_inventario_costo = parseFloat(-this.InformacionValuacion.IMPORTE_VENTAS_ENTRE_INVENTARIO_COSTO);
            this.importe_venta_entre_inventario_venta = parseFloat(-this.InformacionValuacion.IMPORTE_VENTAS_ENTRE_INVENTARIO_VENTA);

            preinventario.forEach(articulo => {
                let costopre = articulo.ATEXIST * articulo.ICOSTO;                
                let ventapre = articulo.ATEXIST * articulo.IVENTA; 
                this.costo_preinventario += costopre;
                this.venta_preinventario += ventapre;
            });

            inventario.forEach(articulo => {
                let costoinv = articulo.FISICO * articulo.ICOSTO;                
                let ventainv = articulo.FISICO * articulo.IVENTA; 
                this.costo_inventario += costoinv;
                this.venta_inventario += ventainv;
            });
            
            this.merma_costo = this.costo_inventario - this.costo_preinventario;
            this.merma_venta = this.venta_inventario - this.venta_preinventario;
            this.porcentaje_merma_costo = (Math.abs(this.merma_costo / this.costo_inventario))*100;
            this.porcentaje_merma_venta = (Math.abs(this.merma_venta / this.venta_inventario))*100,
            this.porcentaje_relacion_venta_costo = (this.merma_costo / this.importe_venta_entre_inventario_costo)*100;
            this.porcentaje_relacion_venta_venta = (this.merma_venta / this.importe_venta_entre_inventario_venta)*100;            

            this.costo_preinventario.toFixed(2);
            this.venta_preinventario.toFixed(2);
            this.costo_inventario.toFixed(2);
            this.venta_inventario.toFixed(2);
            this.importe_venta_entre_inventario_costo.toFixed(2);
            this.importe_venta_entre_inventario_venta.toFixed(2);
            this.merma_costo.toFixed(2);
            this.merma_venta.toFixed(2);
            this.porcentaje_relacion_venta_costo.toFixed(2);
            this.porcentaje_relacion_venta_venta.toFixed(2);

        },

        generarReporte: function(){
            let reporte = `
            <style>
                ${this.get_estilo_valuacion()}        
            </style>    
            <div class="contenedor">
        
                <div class="encabezado-titulo">
                    <h1 class="encabezado-titulo-titulo">
                    ${this.InformacionValuacion.TRAZON}
                    </h1>
                    <h2 class="encabezado-titulo-subtitulo">
                        Valuación de inventario
                    </h2>
                </div>
        
                <div class="informacion-general">
        
                    <div class="informacion-general-col-1">
                        <div class="informacion-valor">
                            <p class="identificador">Folio asignado (AI): </p>
                            <p class="valor-borde">${this.InformacionValuacion.FOLIO}</p>                       
                        </div>
                        <div class="informacion-valor">
                            <p class="identificador">No. de artículos: </p>
                            <p class="valor-borde">${this.InformacionValuacion.NO_ARTICULOS}</p>                       
                        </div>
                    </div>
        
        
                    <div class="informacion-general-col-2">
                        <div class="informacion-valor">
                            <p class="identificador">No. de artículos contados: </p>
                            <p class="valor">8142</p>                                           
                        </div>
                        <div class="informacion-valor">
                            <p class="identificador">No. de artículos no relacionados: </p>
                            <p class="valor">8142</p>                                           
                        </div>                
                        <div class="informacion-valor">
                            <p class="identificador">No. de artículos ajustados manualmente: </p>                
                            <p class="valor-borde">8142</p>                                                           
                        </div>  
                        <div class="informacion-valor">
                            <p class="identificador">Total artículos contados: </p>                    
                            <p class="valor">8142</p>                                           
                        </div>                  
                    </div>
        
        
                    <div class="informacion-general-col-3">
                        <div class="informacion-valor">
                            <p class="identificador">No. de artículos ajustados (AI):</p>                    
                            <p class="valor">${this.InformacionValuacion.NO_ARTICULOS_AJUSTADOS}</p>                                           
                        </div> 
                        <div class="informacion-valor">
                            <p class="identificador">No. de artículos no ajustados (AI):</p>                
                            <p class="valor-borde">${ this.InformacionValuacion.NO_ARTICULOS - this.InformacionValuacion.NO_ARTICULOS_AJUSTADOS }</p>                                                               
                        </div> 
                        <div class="informacion-valor">
                            <p class="identificador">Total artículos:</p>                    
                            <p class="valor">${this.InformacionValuacion.NO_ARTICULOS}</p>                                           
                        </div> 
                    </div>           
                </div>      
                
                <div class="informacion-inventarios">
        
                    <div class="informacion-inventarios-1">
                        <p class="titulo-informacion-inventario">Pre-inventario</p>
                        <div class="informacion-valor-inv">
                            <p class="identificador-inv">Costo</p>                
                            <p class="valor-borde-inv">$ ${this.costo_preinventario.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>                                                               
                        </div> 
                        <div class="informacion-valor-inv">
                            <p class="identificador-inv">Venta</p>                
                            <p class="valor-borde-inv">$ ${this.venta_preinventario.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>                                                               
                        </div> 
                    </div>
        
        
                    <div class="informacion-inventarios-2">
                        <p class="titulo-informacion-inventario">Inventario</p>
                        <div class="informacion-valor-inv">
                            <p class="identificador-inv">Costo</p>                
                            <p class="valor-borde-inv">$ ${this.costo_inventario.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>                                                               
                        </div> 
                        <div class="informacion-valor-inv">
                            <p class="identificador-inv">Venta</p>                
                            <p class="valor-borde-inv">$ ${this.venta_inventario.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>                                                               
                        </div> 
                    </div>
        
        
                    <div class="informacion-inventarios-3">
                        <p class="titulo-informacion-inventario">Dif. entre inv. físico y teórico</p>
                        <div class="informacion-valor-inv">
                            <p class="identificador-inv">Costo</p>                
                            <p class="valor-borde-inv">$ ${this.merma_costo.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>                                                               
                        </div> 
                        <div class="informacion-valor-inv">
                            <p class="identificador-inv">Venta</p>                
                            <p class="valor-borde-inv">$ ${this.merma_venta.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>
                        </div> 
                    </div>
        
        
                    <div class="informacion-inventarios-4">
                        <p class="titulo-informacion-inventario">Importe de venta entre inventarios</p>
                        <div class="informacion-valor-inv">
                            <p class="identificador-inv">Costo</p>
                            <p class="valor-borde-inv">$ ${this.importe_venta_entre_inventario_costo.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>                                                               
                        </div> 
                        <div class="informacion-valor-inv">
                            <p class="identificador-inv">Venta</p>                
                            <p class="valor-borde-inv">$ ${this.importe_venta_entre_inventario_venta.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>                                                               
                        </div> 
                    </div>
        
                </div>
        
                <div class="informacion-costo">
                    <p class="informacion-titulo">
                        Costo
                    </p>
                    <div class="informacion-resumen">
        
                        <div class="informacion-resumen-col-1">
                            <p class="subtitulo-resumen">Pre-inventario</p>
                            <p class="valor-resumen">$ ${this.costo_preinventario.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>
                        </div>
                        <div class="informacion-resumen-col-2">
                            <p>-</p>
                        </div>
                        <div class="informacion-resumen-col-3">
                            <p class="subtitulo-resumen">Inventario</p>
                            <p class="valor-resumen">$ ${this.costo_inventario.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>
                        </div>
                        <div class="informacion-resumen-col-4">
                            <p>=</p>
                        </div>
                        <div class="informacion-resumen-col-5">
                            <p class="subtitulo-resumen">Merma</p>
                            <p class="valor-resumen">$ ${Math.abs(this.merma_costo).toLocaleString(undefined, this.opcionesNumeroFormato)}</p>
                        </div>
                        <div class="informacion-resumen-col-6">
                            <p class="subtitulo-resumen">% de merma</p>
                            <p class="valor-resumen">${this.porcentaje_merma_costo.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>
                        </div>
                        <div class="informacion-resumen-col-7">
                            <p class="subtitulo-resumen">% con relacion a la venta</p>
                            <p class="valor-resumen">${this.porcentaje_relacion_venta_costo.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>
                        </div>
        
                    </div>
                </div>
        
                <div class="informacion-venta">
                    <p class="informacion-titulo">
                        Venta
                    </p>
                    <div class="informacion-resumen">
        
                        <div class="informacion-resumen-col-1">
                            <p class="subtitulo-resumen">Pre-inventario</p>
                            <p class="valor-resumen">$ ${this.venta_preinventario.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>
                        </div>
                        <div class="informacion-resumen-col-2">
                            <p>-</p>
                        </div>
                        <div class="informacion-resumen-col-3">
                            <p class="subtitulo-resumen">Inventario</p>
                            <p class="valor-resumen">$ ${this.venta_inventario.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>
                        </div>
                        <div class="informacion-resumen-col-4">
                            <p>=</p>
                        </div>
                        <div class="informacion-resumen-col-5">
                            <p class="subtitulo-resumen">Merma</p>
                            <p class="valor-resumen">$ ${Math.abs(this.merma_venta).toLocaleString(undefined, this.opcionesNumeroFormato)}</p>
                        </div>
                        <div class="informacion-resumen-col-6">
                            <p class="subtitulo-resumen">% de merma</p>
                            <p class="valor-resumen">${this.porcentaje_merma_venta.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>
                        </div>
                        <div class="informacion-resumen-col-7">
                            <p class="subtitulo-resumen">% con relacion a la venta</p>
                            <p class="valor-resumen">${this.porcentaje_relacion_venta_venta.toLocaleString(undefined, this.opcionesNumeroFormato)}</p>
                        </div>
        
                    </div>
                </div>                
            </div>`;            
        
            this.reporteValuacion = reporte;
        },

        get_estilo_valuacion: function() 
        {
            return `
            @page {
                size: letter;
            }
        
            @media print and (color) {
                * {
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
            }
        
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;400;600;700&display=swap');
        
            body {
                margin: 0;
            }
        
            .contenedor {        
                position: static;
                height: 27.94cm;
                width: ${this.widthHojaPdf};
                margin: auto;
                padding-top: 5px;
                padding-left: 3px;
                padding-right: 3px;
                page-break-before: always;
                page-break-after: always;
                page-break-inside: avoid;
                font-family: 'Poppins', sans-serif;
            }
        
            /*ENCABEZADO*/
            .encabezado-titulo{
                display: grid;
                place-items: center;
                font-weight: bold;   
                padding-top: 5px;     
                border-top: 2px solid black;
                border-bottom: 2px solid black;
            }
        
            .encabezado-titulo-subtitulo{
                margin-top: 0;
            }
        
            /*INFORMACION GENERAL*/
            .informacion-general{
                display: flex;        
                width: 100%;  
                font-size: 13px;      
            }
        
            .informacion-general-col-1{        
                position: relative;
                display: block;        
                width: 25%;        
                margin: 15px 20px 0 3px;                  
            }
        
            .informacion-general-col-2{
                display: block;        
                width: 40%;              
                margin: 15px 20px 0;              
            }
        
            .informacion-general-col-3{
                display: block;        
                width: 35%;                
                margin: 15px 3px 0 20px;         
            }
        
            .informacion-valor{        
                display: flex;        
                justify-content: space-between;           
            }
            .valor{        
                text-align: right;                                
            }
        
            .valor-borde{                
                text-align: right;        
                width: 50px;
                padding-bottom: 2px;        
                border-bottom: 1px solid black;        
            }    
        
            p{
                margin-top: 4px;
                margin-bottom: 4px;
            }
        
            /*INFORMACION INVENTARIOS*/
            .informacion-inventarios{
                display: flex;        
                width: 100%;  
                font-size: 13px;  
                margin-top: 50px; 
            }
        
            .informacion-inventarios-1, .informacion-inventarios-2,
            .informacion-inventarios-3, .informacion-inventarios-4{
                width: 25%;
                display: block;
            }
        
            .titulo-informacion-inventario{              
               text-align: center;
               font-size: 11px;
               font-weight: bold;
               color: #0048bc;
               border: 1px solid #dee7f6; 
               background-color: #dee7f6;
               margin: 5px;
               padding: 5px;
               border-radius: 5px;       
            }
        
            .informacion-valor-inv{
                display: flex;        
                justify-content: space-between;   
                margin: 10px 20px 10px 20px;
            }
        
            .identificador-inv{
                font-weight: 800;        
            }
        
            .valor-borde-inv{                
                text-align: right;        
                width: 100px;
                padding-bottom: 2px;        
                border-bottom: 1px solid black;        
            }  
        
            /*INFORMACION COSTO*/ /*INFORMACION VENTA*/
            .informacion-costo{
                display: block;
                margin: 60px 5px 0 5px;
            }
        
            .informacion-venta{
                display: block;
                margin: 45px 3px 0 3px;
            }
        
            .informacion-titulo{
                text-align: center;
                font-size: 20px;
                font-weight: 700;
                color: #0048bc;
                border: 1px solid #dee7f6; 
                background-color: #dee7f6;
                border-radius: 5px;        
                padding: 3px;
            }
        
            .informacion-resumen{
                width: 100%;
                display: flex;
                margin-top: 10px;
            }    
        
            .informacion-resumen-col-1, .informacion-resumen-col-3,
            .informacion-resumen-col-5, .informacion-resumen-col-6{
                width: 17%;
                display: block;
                margin-left: 7px;
                margin-right: 7px;
            }    
        
            .informacion-resumen-col-7{
                width: 22%;
                display: block;
                margin-left: 7px;
                margin-right: 7px;
        
            }
        
            .informacion-resumen-col-2, .informacion-resumen-col-4{
                width: 5%;
                display: grid;
                place-items: center;        
            }
        
            .subtitulo-resumen{
                text-align: center;
                font-size: 14px;        
            }
        
            .valor-resumen{
                text-align: center;
                margin-top: 10px;        
                padding-bottom: 5px;
                font-size: 13px;
                font-weight: 700;
                border-bottom: 1px solid black;
            } 
            `;
        }    
        
    }
});