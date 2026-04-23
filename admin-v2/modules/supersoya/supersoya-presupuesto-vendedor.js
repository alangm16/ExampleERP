axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        tiendas: [],
        meses: [],
        anios: [],
        dias: [],
        vendedores: [],
        presupuesto_tienda: 0,
        presupuesto_vendedor: 0,
        tienda: "#", //selección
        mes: "#",
        anio: moment().year(),
        existenElementos: false,
        totalesVendedor: [],
        totales: []
    },
    mounted: async function(){
        //console.log("Ok Vue");
        moment.locale('es-MX');
        this.initFechas();
        //await this.getValores();
        await this.getTiendas();
        this.cambiarNombreTitulo();
    },
    methods: {
        getTiendas: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios.get(`${GLOBAL_APISERVER}/private/supersoya/get_tiendas_nombres_alf/`)
            .then(response => {
                //console.log(response);
                this.tiendas = response.data.data;
                KTApp.unblockPage();
            })
            .catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
        },
        initFechas:function () {
            let fecha = new Date(2000, 01, 01);
            let ultimoAnio = moment().year();
            for(let i = 2016; i <= ultimoAnio; i++){
                this.anios.push(i);
            }
            for(let i = 1; i <= 12; i++){
                fecha.setMonth(i-1);
                this.meses.push({val: i, mes: moment(fecha).format('MMMM')});
            }
        },
        getAllData: async function(){
            if(this.tienda != "#" && this.anio != "" && this.mes != "#"){
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Procesando...'
                });
                let fi = moment().year(this.anio).month(this.mes - 1).startOf('month').format('YYYY-MM-DD');
                let ff = moment().year(this.anio).month(this.mes - 1).endOf('month').format('YYYY-MM-DD');
                await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_ventas/vendedor/por_dia/?fi="+fi+"&ff="+ff+"&id_tienda="+this.tienda)
                .then(response => {
                    //console.log(response);
                    this.dias = response.data.data.DIAS;
                    this.vendedores = response.data.data.VENDEDORES;
                    this.totales = response.data.data.TOTALES;
                    this.totalesVendedor = response.data.data.TOTAL_VENDEDORES;
                    this.presupuesto_tienda = response.data.data.PRESUPUESTO_TIENDA[0].PRESUPUESTO_TIENDA;
                    this.presupuesto_vendedor = Number(this.presupuesto_tienda) / Number(this.vendedores.length);
                    if(this.dias[0].FECHA == "0000-00-00"){
                        this.dias.shift();
                    }
                    for(let i = 0; i < this.dias.length; i++){
                        //Asignación de 0 cuando el valor es null en barra
                        if(this.dias[i].VENTAS_BARRA_DIA[0].VENTAS_BARRA == null){
                            this.dias[i].VENTAS_BARRA_DIA[0].VENTAS_BARRA = 0;
                        }
                        for(let j = 0; j < this.vendedores.length; j++){
                            //Calculo de porcentaje ventas vendedor
                            if(i == 0){
                                let porcentaje = (Number(this.dias[i].VENTAS_VENDEDORES_DIA[j][0].VENTAS) * 100) / Number(this.presupuesto_vendedor);
                                this.dias[i].VENTAS_VENDEDORES_DIA[j].push({PORCENTAJE: porcentaje});
                            }else{
                                let porcentaje_d = (Number(this.dias[i].VENTAS_VENDEDORES_DIA[j][0].VENTAS) * 100) / Number(this.presupuesto_vendedor);
                                let porcentaje_sum = Number(porcentaje_d) + Number(this.dias[i-1].VENTAS_VENDEDORES_DIA[j][1].PORCENTAJE);
                                this.dias[i].VENTAS_VENDEDORES_DIA[j].push({PORCENTAJE: porcentaje_sum});
                            }
                        }
                        if(i == 0){
                            //Cálculo porcentaje ventas directas
                            let porcentaje_direc = (Number(this.dias[i].VENTAS_DIRECTAS_DIA[0].VENTAS_DIRECTAS) * 100) / Number(this.presupuesto_tienda);
                            this.dias[i].VENTAS_DIRECTAS_DIA.push({PORCENTAJE: porcentaje_direc});
                            //Cálculo porcentaje ventas barra
                            let porcentaje_barra = (Number(this.dias[i].VENTAS_BARRA_DIA[0].VENTAS_BARRA) * 100) / Number(this.presupuesto_tienda);
                            this.dias[i].VENTAS_BARRA_DIA.push({PORCENTAJE: porcentaje_barra});
                            //Cálculo porcentaje venta dentro del presupuesto
                            let porcentaje_venta_pr = (Number(this.dias[i].VENTA_DENTRO_PRESUPUESTO[0].VENTA_DENTRO_PRESUPUESTO) * 100) / Number(this.presupuesto_tienda);
                            this.dias[i].VENTA_DENTRO_PRESUPUESTO.push({PORCENTAJE: porcentaje_venta_pr});
                        }else{
                            //Cálculo porcentaje ventas directas
                            let porcentaje_direc_act = (Number(this.dias[i].VENTAS_DIRECTAS_DIA[0].VENTAS_DIRECTAS) * 100) / Number(this.presupuesto_tienda);
                            let porcentaje_direc_sum = Number(porcentaje_direc_act) + Number(this.dias[i-1].VENTAS_DIRECTAS_DIA[1].PORCENTAJE);
                            this.dias[i].VENTAS_DIRECTAS_DIA.push({PORCENTAJE: porcentaje_direc_sum});
                            //Cálculo porcentaje ventas barra
                            let porcentaje_barra_act = (Number(this.dias[i].VENTAS_BARRA_DIA[0].VENTAS_BARRA) * 100) / Number(this.presupuesto_tienda);
                            let porcentaje_barra_sum = Number(porcentaje_barra_act) + Number(this.dias[i-1].VENTAS_BARRA_DIA[1].PORCENTAJE);
                            this.dias[i].VENTAS_BARRA_DIA.push({PORCENTAJE: porcentaje_barra_sum});
                            //Cálculo porcentaje venta dentro del presupuesto
                            let porcentaje_venta_pr_act = (Number(this.dias[i].VENTA_DENTRO_PRESUPUESTO[0].VENTA_DENTRO_PRESUPUESTO) * 100) / Number(this.presupuesto_tienda);
                            let porcentaje_venta_pr_sum = Number(porcentaje_venta_pr_act) + Number(this.dias[i-1].VENTA_DENTRO_PRESUPUESTO[1].PORCENTAJE);
                            this.dias[i].VENTA_DENTRO_PRESUPUESTO.push({PORCENTAJE: porcentaje_venta_pr_sum});
                        }
                    }
                    this.existenElementos = true;
                    //Calcular porcentajes total 
                    this.totalesVendedor.forEach((vendedor) => {
                        let porcentaje = (Number(vendedor.TOTAL_VENDEDOR[0].VENTAS_TOTAL) * 100) / Number(this.presupuesto_vendedor);
                        vendedor.TOTAL_VENDEDOR.push({PORCENTAJE: porcentaje});
                        if(Number(vendedor.TOTAL_VENDEDOR[1].PORCENTAJE) > 80 && Number(vendedor.TOTAL_VENDEDOR[1].PORCENTAJE) < 90){
                            vendedor.TOTAL_VENDEDOR.push({COLOR: "naranja"});
                        }else if(Number(vendedor.TOTAL_VENDEDOR[1].PORCENTAJE) > 90 && Number(vendedor.TOTAL_VENDEDOR[1].PORCENTAJE) < 100){
                            vendedor.TOTAL_VENDEDOR.push({COLOR: "amarillo"});
                        }else if(Number(vendedor.TOTAL_VENDEDOR[1].PORCENTAJE) > 100){
                            vendedor.TOTAL_VENDEDOR.push({COLOR: "verde"});
                        }else if(Number(vendedor.TOTAL_VENDEDOR[1].PORCENTAJE) < 80){
                            vendedor.TOTAL_VENDEDOR.push({COLOR: "rojo"});
                        }
                    });
                    let porcentajeDirecTotal = (Number(this.totales.TOTAL_VENTA_DIRECTA[0].VENTAS_DIRECTAS) * 100) / Number(this.presupuesto_tienda);
                    this.totales.TOTAL_VENTA_DIRECTA.push({PORCENTAJE: porcentajeDirecTotal});
                    if(this.totales.TOTAL_VENTA_BARRA[0].VENTAS_BARRA == null){this.totales.TOTAL_VENTA_BARRA[0].VENTAS_BARRA = 0}
                    let porcentajeBarraTotal = (Number(this.totales.TOTAL_VENTA_BARRA[0].VENTAS_BARRA) * 100) / Number(this.presupuesto_tienda);
                    this.totales.TOTAL_VENTA_BARRA.push({PORCENTAJE: porcentajeBarraTotal});
                    let porcentajeVentaDentroPresupuesto = (Number(this.totales.TOTAL_VENTA_DENTRO_PRESUPUESTO[0].VENTA_DENTRO_PRESUPUESTO) * 100) / Number(this.presupuesto_tienda);
                    this.totales.TOTAL_VENTA_DENTRO_PRESUPUESTO.push({PORCENTAJE: porcentajeVentaDentroPresupuesto});
                    KTApp.unblockPage();
                }).catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
            }else{
                Swal.fire({
                    "title": "Error",
                    "text": "Asegurate de seleccionar una tienda, año y mes correctamente",
                    "icon": "error"
                });
            }
        },
        obtenerVentasVendedorValor: function(index, indexV){
            try{
                return (Number(this.dias[index].VENTAS_VENDEDORES_DIA[indexV][0].VENTAS).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasVendedorPorcentaje: function(index, indexV){
            try{
                return (Number(this.dias[index].VENTAS_VENDEDORES_DIA[indexV][1].PORCENTAJE).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasDirectasValor: function(index){
            try{
                return (Number(this.dias[index].VENTAS_DIRECTAS_DIA[0].VENTAS_DIRECTAS).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasDirectasPorcentaje: function(index){
            try{
                return (Number(this.dias[index].VENTAS_DIRECTAS_DIA[1].PORCENTAJE).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasBarraValor: function(index){
            try{
                return (Number(this.dias[index].VENTAS_BARRA_DIA[0].VENTAS_BARRA).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasBarraPorcentaje: function(index){
            try{
                return (Number(this.dias[index].VENTAS_BARRA_DIA[1].PORCENTAJE).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasPresupuestoValor: function(index){
            try{
                return (Number(this.dias[index].VENTA_DENTRO_PRESUPUESTO[0].VENTA_DENTRO_PRESUPUESTO).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasPresupuestoPorcentaje: function(index){
            try{
                return (Number(this.dias[index].VENTA_DENTRO_PRESUPUESTO[1].PORCENTAJE).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasTAEValor: function(index){
            try{
                return (Number(this.dias[index].VENTAS_TAE_DIA[0].VENTAS_TAE).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasSubtotal: function(index){
            try{
                return (Number(this.dias[index].VENTA_SUBTOTAL[0].VENTA_SUBTOTAL).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasImpuestos: function(index){
            try{
                return (Number(this.dias[index].VENTA_IMPUESTOS[0].VENTA_IMPUESTOS).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasTotal: function(index){
            try{
                return (Number(this.dias[index].VENTA_TOTAL[0].VENTA_TOTAL).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasVendedorValorTotal: function(index){
            try{
                return (Number(this.totalesVendedor[index].TOTAL_VENDEDOR[0].VENTAS_TOTAL).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasVendedorPorcentajeTotal: function(index){
            try{
                return (Number(this.totalesVendedor[index].TOTAL_VENDEDOR[1].PORCENTAJE).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasDirectasTotal: function(){
            try{
                return (Number(this.totales.TOTAL_VENTA_DIRECTA[0].VENTAS_DIRECTAS).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasDirectasPorcentajeTotal: function(){
            try{
                return (Number(this.totales.TOTAL_VENTA_DIRECTA[1].PORCENTAJE).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasBarraTotal: function(){
            try{
                return (Number(this.totales.TOTAL_VENTA_BARRA[0].VENTAS_BARRA).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasBarraPorcentajeTotal: function(){
            try{
                return (Number(this.totales.TOTAL_VENTA_BARRA[1].PORCENTAJE).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasDentroPrTotal: function(){
            try{
                return (Number(this.totales.TOTAL_VENTA_DENTRO_PRESUPUESTO[0].VENTA_DENTRO_PRESUPUESTO).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasDentroPrPorcentajeTotal: function(){
            try{
                return (Number(this.totales.TOTAL_VENTA_DENTRO_PRESUPUESTO[1].PORCENTAJE).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasTAETotal: function(){
            try{
                return (Number(this.totales.TOTAL_VENTA_TAE[0].VENTAS_TAE).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasSubtotalTotal: function(){
            try{
                return (Number(this.totales.TOTAL_VENTA_SUBTOTAL[0].VENTA_SUBTOTAL).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasImpuestosTotal: function(){
            try{
                return (Number(this.totales.TOTAL_VENTA_IMPUESTOS[0].VENTA_IMPUESTOS).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        obtenerVentasTotalTotal: function(){
            try{
                return (Number(this.totales.TOTAL_VENTA_TOTAL[0].VENTA_TOTAL).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } catch (error){
                return 0;
            }
        },
        applyStyle: function(indice){
            try {
                let style = this.totalesVendedor[indice].TOTAL_VENDEDOR[2].COLOR;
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
        descargaExcel: async function(){
            let table = document.getElementById("second_table");
            TableToExcel.convert(table, {
                name: 'Presupuesto vendedor '+this.tienda+' '+this.mes+'-'+this.anio+'.xlsx',
                sheet: {
                    name: 'Presupuesto vendedor'
                }
            });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },
});