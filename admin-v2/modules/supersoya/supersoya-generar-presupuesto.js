axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        anioAct: "",
        tiendas: [],
        meses: [],
        showPresupuesto: false,
        fechaAct: "",
        today: "",
        endToday: "",
    },
    mounted:async function(){
        //console.log("Hello Vue :)");
        this.anioAct = moment().format("YYYY");
        this.getMeses();
        this.cambiarNombreTitulo();
    },
    methods: {
        getTiendasNombres: async function(start, end){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/presupuestos/get_tiendas/?fi="+start+"&ff="+end+"&actMonth="+this.today+"&fiAlt="+this.today+"&ffAlt="+this.endToday)
            .then(response => {
                //console.log(response);
                this.tiendas = response.data.data.TIENDAS;
                for(let i = 0; i < response.data.data.TIENDAS.length; i++){
                    let fechaSF = this.tiendas[i].FECHA_REFERENCIA[0].FECHA_REFERENCIA.split(" ");
                    this.tiendas[i].FECHA_REFERENCIA[0].FECHA_REFERENCIA = fechaSF[0];
                    if(this.tiendas[i].T_BARRA[0].BARRA == 0){this.tiendas[i].REF_BARRA_S_IMP[0].BARRA_REF_S_IMP = 0}
                    this.tiendas[i].REF_SUBTOTAL = Number(this.tiendas[i].REF_BARRA_S_IMP[0].BARRA_REF_S_IMP) + Number(this.tiendas[i].REF_PISO_S_IMP[0].PISO_REF_S_IMP) + Number(this.tiendas[i].REF_TAE_S_IMP[0].TAE_REF_S_IMP);
                    this.tiendas[i].REFERENCIA_TOTAL = Number(this.tiendas[i].REF_SUBTOTAL) + Number(this.tiendas[i].REF_IMPUESTOS[0].IMPUESTOS_REF);
                    this.tiendas[i].INFLACION = 3.5;
                    this.tiendas[i].CRECIMIENTO = 3.5;
                    this.tiendas[i].PRESUPUESTO_BARRA = Number(this.tiendas[i].REF_BARRA_S_IMP[0].BARRA_REF_S_IMP) + ((Number(this.tiendas[i].REF_BARRA_S_IMP[0].BARRA_REF_S_IMP)) * (Number(this.tiendas[i].INFLACION)) / 100) + ((Number(this.tiendas[i].REF_BARRA_S_IMP[0].BARRA_REF_S_IMP)) * ((Number(this.tiendas[i].CRECIMIENTO)) / 100));
                    this.tiendas[i].PRESUPUESTO_PISO = Number(this.tiendas[i].REF_PISO_S_IMP[0].PISO_REF_S_IMP) + ((Number(this.tiendas[i].REF_PISO_S_IMP[0].PISO_REF_S_IMP)) * ((Number(this.tiendas[i].INFLACION)) / 100)) + ((Number(this.tiendas[i].REF_PISO_S_IMP[0].PISO_REF_S_IMP)) * ((Number(this.tiendas[i].CRECIMIENTO)) / 100));
                    this.tiendas[i].PRESUPUESTO_TAE = this.tiendas[i].REF_TAE_S_IMP[0].TAE_REF_S_IMP;
                    this.tiendas[i].PRESUPUESTO_TOTAL = Number(this.tiendas[i].PRESUPUESTO_BARRA) + Number(this.tiendas[i].PRESUPUESTO_PISO);
                }
                KTApp.unblockPage();
            }).catch(error => {
                KTApp.unblockPage();
                console.log(error);
            });
        },
        getMeses: function(){
            moment.locale('Es');
            let todayMonth = moment().format("MMMM");
            let start = moment().startOf('year');
            let end = moment().endOf('year');
            let meses = [];
            while(end > start || start.format('M') === end.format('M')){
                meses.push(start.format('MMMM'));
                start.add(1, 'month');
            }
            this.meses = meses;
        },
        getValueMes: async function(){
            let mes = document.getElementById("selecMes").value;
            let anio = Number(document.getElementById("selecAnio").value) - 1;
            let anioAct = document.getElementById("selecAnio").value;
            let today = moment().subtract(1, 'month').startOf('month').format("YYYY-MM-DD");
            let endToday = moment().subtract(1, 'month').endOf('month').format("YYYY-MM-DD");
            this.today = today;
            this.endToday = endToday;
            if(mes == "#" || anio == "#"){
                Swal.fire({
                    title: "Error",
                    text: "Selecciona un mes para generar el presupuesto",
                    icon: "error"
                });
            }else{
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Procesando...'
                });
                this.showPresupuesto = true;
                datePresup = "";
                let start, end, mesAct;
                switch(mes){
                    case "0":
                        start = moment().year(anio).month(0).startOf('month').format("YYYY-MM-DD");
                        end = moment().year(anio).month(0).endOf('month').format("YYYY-MM-DD");
                        mesAct = moment().year(anioAct).month(0).startOf('month').format("YYYY-MM-DD");

                        break;
                    case "1":
                        start = moment().year(anio).month(1).startOf('month').format("YYYY-MM-DD");
                        end = moment().year(anio).month(1).endOf('month').format("YYYY-MM-DD");
                        mesAct = moment().year(anioAct).month(1).startOf('month').format("YYYY-MM-DD");

                        break;
                    case "2":
                        start = moment().year(anio).month(2).startOf('month').format("YYYY-MM-DD");
                        end = moment().year(anio).month(2).endOf('month').format("YYYY-MM-DD");
                        mesAct = moment().year(anioAct).month(2).startOf('month').format("YYYY-MM-DD");

                        break;
                    case "3":
                        start = moment().year(anio).month(3).startOf('month').format("YYYY-MM-DD");
                        end = moment().year(anio).month(3).endOf('month').format("YYYY-MM-DD");
                        mesAct = moment().year(anioAct).month(3).startOf('month').format("YYYY-MM-DD");

                        break;
                    case "4":
                        start = moment().year(anio).month(4).startOf('month').format("YYYY-MM-DD");
                        end = moment().year(anio).month(4).endOf('month').format("YYYY-MM-DD");
                        mesAct = moment().year(anioAct).month(4).startOf('month').format("YYYY-MM-DD");

                        break;
                    case "5":
                        start = moment().year(anio).month(5).startOf('month').format("YYYY-MM-DD");
                        end = moment().year(anio).month(5).endOf('month').format("YYYY-MM-DD");
                        mesAct = moment().year(anioAct).month(5).startOf('month').format("YYYY-MM-DD");

                        break;
                    case "6":
                        start = moment().year(anio).month(6).startOf('month').format("YYYY-MM-DD");
                        end = moment().year(anio).month(6).endOf('month').format("YYYY-MM-DD");
                        mesAct = moment().year(anioAct).month(6).startOf('month').format("YYYY-MM-DD");

                        break;
                    case "7":
                        start = moment().year(anio).month(7).startOf('month').format("YYYY-MM-DD");
                        end = moment().year(anio).month(7).endOf('month').format("YYYY-MM-DD");
                        mesAct = moment().year(anioAct).month(7).startOf('month').format("YYYY-MM-DD");

                        break;
                    case "8":
                        start = moment().year(anio).month(8).startOf('month').format("YYYY-MM-DD");
                        end = moment().year(anio).month(8).endOf('month').format("YYYY-MM-DD");
                        mesAct = moment().year(anioAct).month(8).startOf('month').format("YYYY-MM-DD");

                        break;
                    case "9":
                        start = moment().year(anio).month(9).startOf('month').format("YYYY-MM-DD");
                        end = moment().year(anio).month(9).endOf('month').format("YYYY-MM-DD");
                        mesAct = moment().year(anioAct).month(9).startOf('month').format("YYYY-MM-DD");

                        break;
                    case "10":
                        start = moment().year(anio).month(10).startOf('month').format("YYYY-MM-DD");
                        end = moment().year(anio).month(10).endOf('month').format("YYYY-MM-DD");
                        mesAct = moment().year(anioAct).month(10).startOf('month').format("YYYY-MM-DD");
    
                        break;
                    case "11":
                        start = moment().year(anio).month(11).startOf('month').format("YYYY-MM-DD");
                        end = moment().year(anio).month(11).endOf('month').format("YYYY-MM-DD");
                        mesAct = moment().year(anioAct).month(11).startOf('month').format("YYYY-MM-DD");
    
                        break;
                }
                await this.getTiendasNombres(start, end);
                this.fechaAct = mesAct;
            }
        },
        obtenerReferenciaBarraSImp: function(indice){
            try {
                return (Number(this.tiendas[indice].REF_BARRA_S_IMP[0].BARRA_REF_S_IMP).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                console.log(error);
                return 0;
            }  
        },
        obtenerReferenciaPisoSImp: function(indice){
            try {
                return (Number(this.tiendas[indice].REF_PISO_S_IMP[0].PISO_REF_S_IMP).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                console.log(error);
                return 0;
            }  
        },
        obtenerReferenciaTAESImp: function(indice){
            try {
                return (Number(this.tiendas[indice].REF_TAE_S_IMP[0].TAE_REF_S_IMP).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                console.log(error);
                return 0;
            }  
        },
        obtenerReferenciaSubtotalSImp: function(indice){
            try {
                return (Number(this.tiendas[indice].REF_SUBTOTAL).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                console.log(error);
                return 0;
            }  
        },
        obtenerReferenciaImpuestos: function(indice){
            try {
                return (Number(this.tiendas[indice].REF_IMPUESTOS[0].IMPUESTOS_REF).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                console.log(error);
                return 0;
            }  
        },
        obtenerReferenciaTotal: function(indice){
            try {
                return (Number(this.tiendas[indice].REFERENCIA_TOTAL).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                console.log(error);
                return 0;
            }  
        },
        obtenerNumeroVendedores: function(indice){
            try {
                return (this.tiendas[indice].VENDEDORES[0].TOTAL_VENDEDORES);
            } catch (error) {
                console.log(error);
                return 0;
            }  
        },
        obtenerPresupuestoBarra: function(indice){
            try {
                return (Number(this.tiendas[indice].PRESUPUESTO_BARRA).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                console.log(error);
                return 0;
            }  
        },
        obtenerPresupuestoPiso: function(indice){
            try {
                return (Number(this.tiendas[indice].PRESUPUESTO_PISO).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                console.log(error);
                return 0;
            }  
        },
        obtenerPresupuestoTAE: function(indice){
            try {
                return (Number(this.tiendas[indice].PRESUPUESTO_TAE).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                console.log(error);
                return 0;
            }  
        },
        obtenerPresupuestoSubtotal: function(indice){
            try {
                return (Number(this.tiendas[indice].PRESUPUESTO_TOTAL).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                console.log(error);
                return 0;
            }  
        },
        obtenerBarra: function(indice){
            try {
                if(this.tiendas[indice].T_BARRA[0].BARRA == 1){
                    return true;
                }else{
                    return false;
                }
            } catch (error) {
                console.log(error);
                return 0;
            }  
        },
        obtenerFechaRef: function(indice){
            try {
                let fechaSF = this.tiendas[indice].FECHA_REFERENCIA[0].FECHA_REFERENCIA.split("-");
                return fechaSF[1]+"/"+fechaSF[0];
            } catch (error) {
                console.log(error);
                return 0;
            }  
        },
        descargaExcel: function(){
            let table = document.getElementById("second_table");
            TableToExcel.convert(table, {
                name: 'Presupuesto'+this.fechaAct+'.xlsx',
                sheet: {
                    name: 'Presupuestos'
                }
            });
        },
        editInfl: function(index){
            let id = "inflacion"+index;
            let newInfl = document.getElementById(id).value;
            this.tiendas[index].INFLACION = newInfl;
            this.tiendas[index].PRESUPUESTO_BARRA = Number(this.tiendas[index].REF_BARRA_S_IMP[0].BARRA_REF_S_IMP) * (1 + (((Number(this.tiendas[index].INFLACION)) / 100) + ((Number(this.tiendas[index].CRECIMIENTO)) / 100)));
            this.tiendas[index].PRESUPUESTO_PISO = Number(this.tiendas[index].REF_PISO_S_IMP[0].PISO_REF_S_IMP) * (1 + (((Number(this.tiendas[index].INFLACION)) / 100) + ((Number(this.tiendas[index].CRECIMIENTO)) / 100)));
            this.tiendas[index].PRESUPUESTO_TOTAL = Number(this.tiendas[index].PRESUPUESTO_BARRA) + Number(this.tiendas[index].PRESUPUESTO_PISO);
            this.obtenerPresupuestoBarra(index);
            this.obtenerPresupuestoPiso(index);
            this.obtenerPresupuestoSubtotal(index);
            this.showPresupuesto = false;
            this.showPresupuesto = true;
        },
        editCre: function(index){
            let id = "crecimiento"+index;
            let newCr = document.getElementById(id).value;
            this.tiendas[index].CRECIMIENTO = newCr;
            this.tiendas[index].PRESUPUESTO_BARRA = Number(this.tiendas[index].REF_BARRA_S_IMP[0].BARRA_REF_S_IMP) * (1 + (((Number(this.tiendas[index].INFLACION)) / 100) + ((Number(this.tiendas[index].CRECIMIENTO)) / 100)));
            this.tiendas[index].PRESUPUESTO_PISO = Number(this.tiendas[index].REF_PISO_S_IMP[0].PISO_REF_S_IMP) * (1 + (((Number(this.tiendas[index].INFLACION)) / 100) + ((Number(this.tiendas[index].CRECIMIENTO)) / 100)));
            this.tiendas[index].PRESUPUESTO_TOTAL = Number(this.tiendas[index].PRESUPUESTO_BARRA) + Number(this.tiendas[index].PRESUPUESTO_PISO);
            this.obtenerPresupuestoBarra(index);
            this.obtenerPresupuestoPiso(index);
            this.obtenerPresupuestoSubtotal(index);
            this.showPresupuesto = false;
            this.showPresupuesto = true;
        },
        editPrBarra: function(index){
            let id = "prBarra"+index;
            let newBarra = document.getElementById(id).value;
            let valueNumber = newBarra.replace(/,/g, "");
            this.tiendas[index].PRESUPUESTO_BARRA = valueNumber;
            let crecimientoValor = Number(this.tiendas[index].PRESUPUESTO_BARRA) - Number(this.tiendas[index].REF_BARRA_S_IMP[0].BARRA_REF_S_IMP) - (Number(this.tiendas[index].REF_BARRA_S_IMP[0].BARRA_REF_S_IMP) * (Number(this.tiendas[index].INFLACION) / 100));
            let crecimientoPorcentaje = (Number(crecimientoValor) * 100) / Number(this.tiendas[index].REF_BARRA_S_IMP[0].BARRA_REF_S_IMP);
            this.tiendas[index].CRECIMIENTO = Number(crecimientoPorcentaje).toFixed(2);
            this.tiendas[index].PRESUPUESTO_TOTAL = Number(this.tiendas[index].PRESUPUESTO_BARRA) + Number(this.tiendas[index].PRESUPUESTO_PISO);
            this.showPresupuesto = false;
            this.showPresupuesto = true;
        },
        editPrPiso: function(index){
            let id = "prPiso"+index;
            let newPiso = document.getElementById(id).value;
            let valueNumber = newPiso.replace(/,/g, "");
            this.tiendas[index].PRESUPUESTO_PISO = valueNumber;
            let crecimientoValor = Number(this.tiendas[index].PRESUPUESTO_PISO) - Number(this.tiendas[index].REF_PISO_S_IMP[0].PISO_REF_S_IMP) - (Number(this.tiendas[index].REF_PISO_S_IMP[0].PISO_REF_S_IMP) * (Number(this.tiendas[index].INFLACION) / 100));
            let crecimientoPorcentaje = (Number(crecimientoValor) * 100) / Number(this.tiendas[index].REF_PISO_S_IMP[0].PISO_REF_S_IMP);
            this.tiendas[index].CRECIMIENTO = Number(crecimientoPorcentaje).toFixed(2);
            this.tiendas[index].PRESUPUESTO_TOTAL = Number(this.tiendas[index].PRESUPUESTO_BARRA) + Number(this.tiendas[index].PRESUPUESTO_PISO);
            this.showPresupuesto = false;
            this.showPresupuesto = true;
        },
        guardarPresupuesto: async function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let statusInsert = [];
            for(let i = 0; i < this.tiendas.length; i++){
                let post_data = {
                    tclave: Number(this.tiendas[i].TCLAVE),
                    pr_fecha: this.fechaAct,
                    pr_inflacion: (Number(this.tiendas[i].INFLACION) / 100),
                    pr_crecimiento: (Number(this.tiendas[i].CRECIMIENTO) / 100),
                    pr_barra: Number(this.tiendas[i].T_BARRA[0].BARRA),
                    pr_vendedores: Number(this.tiendas[i].VENDEDORES[0].TOTAL_VENDEDORES),
                    pr_imp_barra: this.tiendas[i].PRESUPUESTO_BARRA,
                    pr_imp_piso: this.tiendas[i].PRESUPUESTO_PISO,
                    pr_imp_tae: Number(this.tiendas[i].PRESUPUESTO_TAE),
                    pr_imp_subtotal: this.tiendas[i].PRESUPUESTO_TOTAL,
                    pr_imp_barra_ref: Number(this.tiendas[i].REF_BARRA_S_IMP[0].BARRA_REF_S_IMP),
                    pr_imp_piso_ref: Number(this.tiendas[i].REF_PISO_S_IMP[0].PISO_REF_S_IMP),
                    pr_imp_tae_ref: Number(this.tiendas[i].REF_TAE_S_IMP[0].TAE_REF_S_IMP),
                    pr_imp_subtotal_ref: this.tiendas[i].REF_SUBTOTAL,
                    pr_imp_impuestos_ref: Number(this.tiendas[i].REF_IMPUESTOS[0].IMPUESTOS_REF),
                    pr_imp_total_ref: this.tiendas[i].REFERENCIA_TOTAL,
                    pr_fecha_ref: this.tiendas[i].FECHA_REFERENCIA[0].FECHA_REFERENCIA,
                }

                await axios.post(GLOBAL_APISERVER + '/private/supersoya/insertar_presupuesto/tienda/', post_data)
                .then(response => {
                    //console.log(response);
                    if(response.data.response == "success"){
                        statusInsert.push(1);
                    }
                }).catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
            }
            if(this.tiendas.length == statusInsert.length){
                Swal.fire({
                    title: "Excelente",
                    text: "Presupuestos almacenados con éxito",
                    icon: "success"
                });
            }
            KTApp.unblockPage();
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});