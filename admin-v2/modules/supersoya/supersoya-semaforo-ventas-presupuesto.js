axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        anios: [],
        tiendas: [],
        meses: [],
        showPresupuesto: false,
        fechaAct: "",
        fechaActFinal: "",
        total: []
    },
    mounted:async function(){
        //console.log("Hello Vue :)");
        this.getAnios();
        this.getMeses();
        this.cambiarNombreTitulo();
    },
    methods: {
        getAnios: function(){
            let date = moment();
            let anios = [];
            while(date.format("YYYY") >= "2016"){
                anios.push(date.format("YYYY"));
                date = date.subtract(1,'year');
            }
            this.anios = anios;
        },
        getVentas: async function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/consultar_semaforo_ventas/?fecha="+this.fechaAct+"&fi="+this.fechaAct+"&ff="+this.fechaActFinal)
            .then(response => {
                //console.log(response);
                this.tiendas = response.data.data.TIENDAS;
                this.total = response.data.data.TOTAL;
                for(let i = 0; i < this.tiendas.length; i++){
                    if(this.tiendas[i].PRESUPUESTOS.length == 0){this.tiendas[i].PRESUPUESTOS = [{PRESUPUESTO_BARRA: 0, PRESUPUESTO_PISO: 0, PRESUPUESTO_TOTAL: 0}]}
                    if(this.tiendas[i].VENTAS[0].VENTAS == null){this.tiendas[i].VENTAS[0].VENTAS = 0}
                    this.tiendas[i].PORCENTAJE = (Number(this.tiendas[i].VENTAS[0].VENTAS) * 100) / (Number(this.tiendas[i].PRESUPUESTOS[0].PRESUPUESTO_TOTAL));
                    if(isNaN(this.tiendas[i].PORCENTAJE)){this.tiendas[i].PORCENTAJE = 0}
                    if(Number(this.tiendas[i].PORCENTAJE) > 80 && Number(this.tiendas[i].PORCENTAJE < 90)){
                        this.tiendas[i].COLOR = "naranja";
                    }else if(Number(this.tiendas[i].PORCENTAJE) > 90 && Number(this.tiendas[i].PORCENTAJE) < 100){
                        this.tiendas[i].COLOR = "amarillo";
                    }else if(Number(this.tiendas[i].PORCENTAJE) > 100){
                        this.tiendas[i].COLOR = "verde";
                    }else if(Number(this.tiendas[i].PORCENTAJE) < 80){
                        this.tiendas[i].COLOR = "rojo"
                    }
                }
                KTApp.unblockPage();
            }).catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
        },
        getMeses: function(){
            moment.locale('Es');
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
            let anio = Number(document.getElementById("selecAnio").value);
            let anioAct = document.getElementById("selecAnio").value;
            if(mes == "#" || anio == "#"){
                Swal.fire({
                    title: "Error",
                    text: "Selecciona un mes y año",
                    icon: "error"
                });
            }else{
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Procesando...'
                });
                this.showPresupuesto = true;
                let mesAct, mesActF;
                switch(mes){
                    case "0":
                        mesAct = moment().year(anioAct).month(0).startOf('month').format("YYYY-MM-DD");
                        mesActF = moment(anioAct).month(0).endOf('month').format("YYYY-MM-DD");
                        break;
                    case "1":
                        mesAct = moment().year(anioAct).month(1).startOf('month').format("YYYY-MM-DD");
                        mesActF =  moment().year(anioAct).month(1).endOf('month').format("YYYY-MM-DD");
                        break;
                    case "2":
                        mesAct = moment().year(anioAct).month(2).startOf('month').format("YYYY-MM-DD");
                        mesActF =  moment().year(anioAct).month(2).endOf('month').format("YYYY-MM-DD");
                        break;
                    case "3":
                        mesAct = moment().year(anioAct).month(3).startOf('month').format("YYYY-MM-DD");
                        mesActF =  moment().year(anioAct).month(3).endOf('month').format("YYYY-MM-DD");
                        break;
                    case "4":
                        mesAct = moment().year(anioAct).month(4).startOf('month').format("YYYY-MM-DD");
                        mesActF =  moment().year(anioAct).month(4).endOf('month').format("YYYY-MM-DD");
                        break;
                    case "5":
                        mesAct = moment().year(anioAct).month(5).startOf('month').format("YYYY-MM-DD");
                        mesActF =  moment().year(anioAct).month(5).endOf('month').format("YYYY-MM-DD");
                        break;
                    case "6":
                        mesAct = moment().year(anioAct).month(6).startOf('month').format("YYYY-MM-DD");
                        mesActF =  moment().year(anioAct).month(6).endOf('month').format("YYYY-MM-DD");
                        break;
                    case "7":
                        mesAct = moment().year(anioAct).month(7).startOf('month').format("YYYY-MM-DD");
                        mesActF =  moment().year(anioAct).month(7).endOf('month').format("YYYY-MM-DD");
                        break;
                    case "8":
                        mesAct = moment().year(anioAct).month(8).startOf('month').format("YYYY-MM-DD");
                        mesActF =  moment().year(anioAct).month(8).endOf('month').format("YYYY-MM-DD");
                        break;
                    case "9":
                        mesAct = moment().year(anioAct).month(9).startOf('month').format("YYYY-MM-DD");
                        mesActF =  moment().year(anioAct).month(9).endOf('month').format("YYYY-MM-DD");
                        break;
                    case "10":
                        mesAct = moment().year(anioAct).month(10).startOf('month').format("YYYY-MM-DD");
                        mesActF = moment().year(anioAct).month(10).endOf('month').format("YYYY-MM-DD");
                        break;
                    case "11":
                        mesAct = moment().year(anioAct).month(11).startOf('month').format("YYYY-MM-DD");
                        mesActF = moment().year(anioAct).month(11).endOf('month').format("YYYY-MM-DD");
                        break;
                }
                this.fechaAct = mesAct;
                this.fechaActFinal = mesActF;
                await this.getVentas();
            }
        },
        obtenerVendedores: function(indice){
            try {
                return (this.tiendas[indice].VENDEDORES[0].TOTAL_VENDEDORES);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerPresupuestoBarra: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTOS[0].PRESUPUESTO_BARRA);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerPresupuestoPiso: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTOS[0].PRESUPUESTO_PISO);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerPresupuestoTotal: function(indice){
            try {
                return (Number(this.tiendas[indice].PRESUPUESTOS[0].PRESUPUESTO_TOTAL).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerPresupuestoCumplido: function(indice){
            try {
                return (Number(this.tiendas[indice].VENTAS[0].VENTAS).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerPorcentaje: function(indice){
            try {
                return (Number(this.tiendas[indice].PORCENTAJE).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        applyStyle: function(indice){
            try {
                let style = this.tiendas[indice].COLOR;
                switch(style){
                    case "rojo":
                        return "background-color: #ffe2e5 !important;";
                    break;
                    case "naranja":
                        return "background-color: #fff4de !important;";
                    break;
                    case "amarillo":
                        return "background-color: #FFECB3 !important;";
                    break;
                    case "verde":
                        return "background-color: #c9f7f5 !important;";
                    break;
                }
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerTotalAcumulado: function(){
            try {
                return (Number(this.total[0].VENTAS_TOTAL).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        descargaExcel: function(){
            let table = document.getElementById("excel-table");
            TableToExcel.convert(table, {
                name: 'Control de presupuesto de '+this.fechaAct+'.xlsx',
                sheet: {
                    name: 'Presupuestos'
                }
            });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});