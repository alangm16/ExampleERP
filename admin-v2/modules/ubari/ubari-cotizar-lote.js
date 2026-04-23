axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: "#vue_content",
	data: {
        id_lote: null,
        lote_selected: {selected: ''},
		lotes: [],
        filas_principales: [],
        filas_pago_por_mes: [],
        total_tabla: 0,
        meses_sin_intereses: 24,
        fecha_cotizacion: '',
        precio: '',
        area: '',
        nombre: '',
        apartado: '',
        enganche: '',
        anualidad1: '',
        anualidad2: '',
        configuracion: false,
        promociones: [],
        op_promocion: {tipo:'',valor:'0'}
	},
    created: async function () {
        await this.busca_lotes();
    },
	mounted: async function () {
        let th = this;
        $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus:false });
        $(".txt-porcentaje").inputmask({ alias : "currency", prefix: '', min: 0, max: 100, rightAlign: false, allowMinus:false});
        if(id_lote) {
            this.id_lote = id_lote;
            await this.busca_lote();
        }
        this.obtener_configuracion();
        this.obtener_promociones();
    },
	methods: {
        busca_lotes: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/ubari/lotes/buscar/?estatus=disponible')
                .then(response => {                    
                    this.lotes = response.data.data;
                })
                .catch(e => {
                    console.log(e)
                });
        },
        busca_lote: function () {
            axios
                .get(GLOBAL_APISERVER + '/private/ubari/lote/?id_lote=' + this.id_lote)
                .then(response => {
                    const { AREA_M2 } = response.data.data;
                    this.area = AREA_M2;
                    this.lote_selected.selected = this.id_lote;
                })
                .catch(e => {
                    console.log(e)
                });
        },
        obtener_configuracion: function () {
            axios
            .get(GLOBAL_APISERVER + '/private/ubari/configuracion/')
            .then(response => {
                if(response.data.response === "error") return Swal.fire("Configuración no encontrada!", "No podrás cotizar el lote ya que no se ha definido la configuración globlal" , "warning");
                let { PRECIO_M2, APARTADO, ENGANCHE, ANUALIDAD_1, ANUALIDAD_2} = response.data.data;
                this.configuracion = true;
                this.precio = PRECIO_M2;
                this.apartado = APARTADO;
                this.enganche = ENGANCHE;
                this.anualidad1 = ANUALIDAD_1;
                this.anualidad2 = ANUALIDAD_2;
            })
            .catch(e => {
                console.log(e);
            })
        },
        obtener_promociones: function (){
            axios
            .get(GLOBAL_APISERVER + '/private/ubari/promociones/?activo=1')
            .then(response => {
                if(response.data.response === "error") return;
                this.promociones = response.data.data;
            })
            .catch(e => {
                console.log(e);
            })
        },
        mostar_datos_lote: function () {
            axios
            .get(GLOBAL_APISERVER + '/private/ubari/lote/?id_lote=' + this.lote_selected.selected)
            .then(response => {
                let { AREA_M2, NOMBRE } = response.data.data;
                this.area = AREA_M2;
                this.nombre = NOMBRE;
            })
            .catch(e => {
                console.log(e)
            });
        },
        formatear_numero (number) {
            const exp = /(\d)(?=(\d{3})+(?!\d))/g;
            const rep = '$1,';
            return Number(number).toFixed(2).toString().replace(exp,rep);
        },
        generar_cotizacion: function() {

            if(!this.lote_selected.selected) return toastr.error("No has seleccionado el lote");
            if(!this.precio) return toastr.error("Agrega un precio");
            if(!this.precio) return toastr.error("Debes agregar el precio");
            if(!this.apartado) return toastr.error("Debes agregar el apartado");
            if(!this.enganche) return toastr.error("Debes agregar el enganche");

            this.precio = typeof this.precio === "string" ? Number(this.precio.replace(",","")) : Number(this.precio);
            this.area = this.area;
            this.apartado = typeof this.apartado === "string" ? Number(this.apartado.replace(",","")) : Number(this.apartado);
            this.enganche = typeof this.enganche === "string" ? Number(this.enganche.replace(",","")) : Number(this.enganche);
            this.anualidad1 = typeof this.anualidad1 === "string" ? Number(this.anualidad1.replace(",","")) : Number(this.anualidad1);
            this.anualidad2 = typeof this.anualidad2 === "string" ? Number(this.anualidad2.replace(",","")) : Number(this.anualidad2);
            
            // ------------- Fecha Cotización --------------------
            let fecha_cotizacion = new Date();
            let options = { year: 'numeric', month: 'long', day: 'numeric' };

            this.fecha_cotizacion = fecha_cotizacion.toLocaleDateString("es-ES", options);

            //-------------- Precio Total --------------
            let precio_total = this.precio * this.area;
            let aux_precio_total2 = precio_total;
            let total_tabla = 0;

            //-------------- Columnas principales --------------

            let col_principales = [];

            let ColumnasPrincipales = function (nombre,capital,intereses,total_de_un_pago,saldo_proyectado) {
                this.nombre = nombre;
                this.capital = capital;
                this.intereses = intereses;
                this.total_de_un_pago = total_de_un_pago;
                this.saldo_proyectado = saldo_proyectado;
            };

            // Precio total
            col_principales.push(new ColumnasPrincipales("Precio total",precio_total, 0, precio_total, precio_total));

            let promocion = 0;
            if(this.op_promocion.tipo === "valor") {
                precio_total -= this.op_promocion.valor;
                promocion = this.op_promocion.valor;
                col_principales.push(new ColumnasPrincipales("Promoción",promocion, 0, promocion, precio_total));
                aux_precio_total2 = precio_total;
            }else if (this.op_promocion.tipo === "porcentaje"){
                let descuento = (precio_total * this.op_promocion.valor) / 100;
                precio_total -= descuento;
                promocion = descuento;
                col_principales.push(new ColumnasPrincipales("Promoción",promocion, 0, promocion, precio_total));
                aux_precio_total2 = precio_total;
            }

            // Apartado
            col_principales.push(new ColumnasPrincipales("Apartado",this.apartado, 0, this.apartado, precio_total -= this.apartado));
            total_tabla += this.apartado;

            // Enganche
            let descuento_enganche = (aux_precio_total2 * this.enganche) / 100;
            col_principales.push(new ColumnasPrincipales("Enganche", descuento_enganche, 0, descuento_enganche, precio_total -= descuento_enganche));
            let aux_precio_total = precio_total;
            total_tabla += descuento_enganche;

            // Anualidad 1
            let descuento_anualidad1 = (aux_precio_total2 * this.anualidad1) / 100;
            col_principales.push(new ColumnasPrincipales("Anualidad 1", descuento_anualidad1, 0, descuento_anualidad1, precio_total -= descuento_anualidad1));
            total_tabla += descuento_anualidad1;

            // Anualidad 2
            let descuento_anualidad2 = (aux_precio_total2 * this.anualidad2) / 100;
            col_principales.push(new ColumnasPrincipales("Anualidad 2", descuento_anualidad2, 0, descuento_anualidad2, precio_total -= descuento_anualidad2));
            total_tabla += descuento_anualidad2;


            //-------------- Columnas pagos --------------

            let pagos = [];

            let Pago = function (fecha,pago,capital,intereses,total_de_un_pago,saldo_proyectado) {
                this.fecha = fecha;
                this.pago = pago;
                this.capital = capital;
                this.intereses = intereses;
                this.total_de_un_pago = total_de_un_pago;
                this.saldo_proyectado = saldo_proyectado;
            };

            let capital = (precio_total / this.meses_sin_intereses);
            let intereses = 0.00;
            let total_de_un_pago = (capital + intereses);
            precio_total = aux_precio_total;
            
            fecha_pago = new Date(); 
            fecha_pago.setMonth(fecha_pago.getDate() > 21 ? fecha_pago.getMonth() + 1 : fecha_pago.getMonth())
            fecha_pago.setDate(21);

            for (let i = 0; i < this.meses_sin_intereses ; i++) {
                
                // Fechas de pago
                fecha_pago.setMonth(fecha_pago.getMonth() + ( i !== 0 ? 1 : 0 ));
                let options = { year: 'numeric', month: 'long', day: 'numeric' };
                fecha_pago_text = fecha_pago.toLocaleDateString("es-ES", options);
                let aux_fecha = fecha_pago_text.split(" ");
                fecha_pago_text = aux_fecha[0] + '-' + aux_fecha[2].toUpperCase().slice(0,3) + '-' + aux_fecha[4];

                // Numero de pago
                let pago = i + 1;

                // Saldo proyectado
                let saldo_proyectado = Math.abs(Number.parseFloat(precio_total -= capital).toFixed(2));

                // Suma de los pagos
                total_tabla += capital;

                // nueva instancia de pago
                let cotizacion_lote = new Pago(fecha_pago_text,pago,capital.toFixed(2),intereses,total_de_un_pago.toFixed(2),saldo_proyectado);

                // se agrega a un arreglo auxiliar
                pagos.push(cotizacion_lote);

            }

            let suma = this.apartado + descuento_enganche + descuento_anualidad1 + descuento_anualidad2;
            pagos.forEach (function(pago){
                suma += Number(pago.capital);
            });
            
            if(suma < total_tabla) {
                let diferencia = (total_tabla - suma).toFixed(2);
                pagos[0].capital = (Number(pagos[0].capital) + Number (diferencia)).toFixed(2);
                pagos[0].total_de_un_pago = pagos[0].capital;
                //pagos[0].saldo_proyectado = aux_precio_total + pagos[0].total_de_un_pago;
            } else if(suma > total_tabla) {
                let diferencia = (suma - total_tabla).toFixed(2);
                pagos[0].capital = (Number(pagos[0].capital) - Number (diferencia)).toFixed(2);
                pagos[0].total_de_un_pago = pagos[0].capital;
                //pagos[0].saldo_proyectado = aux_precio_total - pagos[0].total_de_un_pago;
            }


            this.filas_principales = col_principales;
            this.filas_pago_por_mes = pagos;
            this.total_tabla = total_tabla.toFixed(2);
        },
	}
});