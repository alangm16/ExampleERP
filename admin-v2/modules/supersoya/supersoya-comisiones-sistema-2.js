axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        tiendas: [],
        todasLasTiendas: [],
        meses: [],
        anios: [],
        datosTiendas: [],
        tienda: "0", 
        mes: moment().year() >=2023? 'enero' : moment().month()+1,
        anio: moment().year(),
        quincena: 1,

        existenElementos: false,
        completos: true,
        pdfBlob: null,
        semanas: [],
        semana: 1,
        es2023: moment().year() >=2023,
        showDownExcelBtn: false,
    },
    mounted: async function(){
        let th = this;
        console.log("Ok Vue");
        moment.locale('es-MX');
        this.initFechas();
        await this.getTiendas();
        this.cambiarNombreTitulo();
        await this.getSemanasPorMes();
        
    },
    methods: {
        exportarExcel: async function()
        {
            toastr.success("En breve se descargará el excel de comisiones");
            let th = this;
            let table = document.getElementById("tabla-comisiones-semanales");
            await TableToExcel.convert(table, {
                name: 'Comisiones_Semanales_del_'+th.datosTiendas[0].datosGenerales.FECHA_INICIO+"_al_"+th.datosTiendas[0].datosGenerales.FECHA_FIN+".xlsx",
                sheet: {
                    name: 'Comisiones Semanales'
                }
            })
        },

        getSemanasPorMes: async function()
        {
            await axios.get(`${GLOBAL_APISERVER}/private/supersoya/semanas/mes/?mes=${this.mes}&anio=${this.anio}`)
            .then(response => {
                this.semanas = response.data.data;
                this.semana = this.semanas[0].NO_SEMANA;
                console.log(response);
            })
            .catch(error => {
                console.log(error);
            });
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
                this.tiendas = response.data.data.filter(tienda => tienda.TCLAVE != 51);

                this.todasLasTiendas.push({TCLAVE: "0", TNOMBRE: "TODAS LAS TIENDAS"})
                this.tiendas.forEach(tienda => {
                    if (tienda.TCLAVE != 51)
                        this.todasLasTiendas.push(tienda);
                });
                KTApp.unblockPage();
            })
            .catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
        },

        getDatos: async function()
        {
            this.showDownExcelBtn = true;
            this.existenElementos = false;
            this.completos = true;
            this.datosTiendas = [];

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });

            let tiendasRequest = [];

            if(this.tienda === "0")
            {
                tiendasRequest = this.tiendas.map(tienda => {
                    return tienda.TCLAVE;
                })
            }
            else
            {
                tiendasRequest.push(this.tienda);
            }

            for(tienda of tiendasRequest)
            {
                await axios.get(`${GLOBAL_APISERVER}/private/supersoya/comisiones/ventas_2023/?tienda=${tienda}&anio=${this.anio}&mes=${this.mes}&semana=${this.semana}`)
                .then(response => {
                    if(response.data.response === "success")
                    {

                        let datosTienda = {
                            vendedoresVentas: response.data.data.VENDEDORES,
                            gerentesVentas: response.data.data.GERENTES,
                            datosGenerales: response.data.datos_generales
                        }

                        this.datosTiendas.push(datosTienda);
                        if(response.data.data.VENDEDORES.length > 0)
                            this.existenElementos = true;
                        else
                            this.completos = false;
                    }
                })
                .catch(error => {
                    console.log(error);
                });
            }

            this.datosTiendas = this.datosTiendas.sort( (a,b) => {
                let datoA = a.datosGenerales.TIENDA.TNOMBRE;
                let datoB = b.datosGenerales.TIENDA.TNOMBRE;
                return datoA.localeCompare(datoB);
            });

            KTApp.unblockPage();

            if(!this.existenElementos)
            {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "Sin registros"
                });
            }
            else
                if(!this.completos)
                {
                    Swal.fire({
                        icon: "warning",
                        title: "Atención",
                        text: "Uno o más reportes no tienen registros"
                    });
                }
            
        },

        initFechas:function ()
        {
            let fecha = new Date(2000, 0o1, 0o1);
            let ultimoAnio = moment().year();

            for(let i = 2023; i <= ultimoAnio; i++)
                this.anios.push(i);
            
            for(let i = 1; i <= 12; i++){
                fecha.setMonth(i-1);
                this.meses.push({val: i, mes: moment(fecha).format('MMMM')});
            }
        },

        modalPDF: function()
        {
            this.construirPDF(this.datosTiendas);
            $("#modal-imprimir").modal("show");
        },

        cambiarNombreTitulo: function()
        {
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },
    filters: {
        divisa: function (value) {
            if (isNaN(parseFloat(value))) {
                return value;
            }
            var formatter = new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN'
            });
            return formatter.format(value);
        },
        porcentaje: function(value) {
            if (isNaN(parseFloat(value))) {
                return value;
            }
            var formatter = new Intl.NumberFormat('es-MX', {
                style: 'percent',
                maximumFractionDigits: '2'
            });
            return formatter.format(value);
        },
        divisaExcel: function (value) {
            if (isNaN(parseFloat(value))) {
                return value;
            }
            var formatter = new Intl.NumberFormat('es-MX', {
                style: 'decimal',
                minimumFractionDigits: '2',
                maximumFractionDigits: '2'
            });
            return formatter.format(value);
        },
        porcentajeExcel: function(value) {
            if (isNaN(parseFloat(value))) {
                return value;
            }
            value *= 100;
            var formatter = new Intl.NumberFormat('es-MX', {
                maximumFractionDigits: '2'
            });
            return formatter.format(value);
        },
    }
});