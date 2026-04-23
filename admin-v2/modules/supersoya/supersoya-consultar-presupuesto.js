axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        anios: [],
        tiendas: [],
        meses: [],
        showPresupuesto: false,
        fechaAct: ""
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
            while(date.format("YYYY") > "2016"){
                date = date.subtract(1,'year');
                anios.push(date.format("YYYY"));
            }
            this.anios = anios;
        },
        getTiendasNombres: async function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/presupuestos_consulta/get_tiendas/?fecha="+this.fechaAct)
            .then(response => {
                //console.log(response);
                this.tiendas = response.data.data.TIENDAS;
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
                    text: "Selecciona primero un mes y año para generar el presupuesto",
                    icon: "error"
                });
            }else{
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Procesando...'
                });
                this.showPresupuesto = true;
                let mesAct;
                switch(mes){
                    case "0":
                        mesAct = moment().year(anioAct).month(0).startOf('month').format("YYYY-MM-DD");
                        break;
                    case "1":
                        mesAct = moment().year(anioAct).month(1).startOf('month').format("YYYY-MM-DD");
                        break;
                    case "2":
                        mesAct = moment().year(anioAct).month(2).startOf('month').format("YYYY-MM-DD");
                        break;
                    case "3":
                        mesAct = moment().year(anioAct).month(3).startOf('month').format("YYYY-MM-DD");
                        break;
                    case "4":
                        mesAct = moment().year(anioAct).month(4).startOf('month').format("YYYY-MM-DD");
                        break;
                    case "5":
                        mesAct = moment().year(anioAct).month(5).startOf('month').format("YYYY-MM-DD");
                        break;
                    case "6":
                        mesAct = moment().year(anioAct).month(6).startOf('month').format("YYYY-MM-DD");
                        break;
                    case "7":
                        mesAct = moment().year(anioAct).month(7).startOf('month').format("YYYY-MM-DD");
                        break;
                    case "8":
                        mesAct = moment().year(anioAct).month(8).startOf('month').format("YYYY-MM-DD");
                        break;
                    case "9":
                        mesAct = moment().year(anioAct).month(9).startOf('month').format("YYYY-MM-DD");
                        break;
                    case "10":
                        mesAct = moment().year(anioAct).month(10).startOf('month').format("YYYY-MM-DD");
                        break;
                    case "11":
                        mesAct = moment().year(anioAct).month(11).startOf('month').format("YYYY-MM-DD");
                        break;
                }
                this.fechaAct = mesAct;
                await this.getTiendasNombres();
            }
        },
        obtenerInflacion: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].INFLACION);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerCrecimiento: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].CRECIMIENTO);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerBarra: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].BARRA);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerVendedores: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].VENDEDORES);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerFechaRef: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].FECHA_REF);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerBarraRef: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].BARRA_REF);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerPisoRef: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].PISO_REF);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerTAERef: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].TAE_REF);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerSubtotalRef: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].SUBTOTAL_REF);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerImpuestosRef: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].IMPUESTOS_REF);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerTotalRef: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].TOTAL_REF);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerBarraPr: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].BARRA_PR);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerPisoPr: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].PISO_PR);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerTAEPr: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].TAE_PR);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        obtenerSubtotalPr: function(indice){
            try {
                return (this.tiendas[indice].PRESUPUESTO[0].SUBTOTAL_PR);
            } catch (error) {
                //console.log(error);
                return 0;
            }  
        },
        descargaExcel: function(){
            let table = document.getElementById("excel-table");
            TableToExcel.convert(table, {
                name: 'Presupuesto'+this.fechaAct+'.xlsx',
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