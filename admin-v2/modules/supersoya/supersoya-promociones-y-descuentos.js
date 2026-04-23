axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        id_promo: '',        
        tclaves: [],
        info: [],
        tipoDesc: '',
        valorX: '',
        valorY: '',
        valor2X: '',
        valorPorciento: '',
        value: '',
        opcionesDescuento: [10, 20, 30, 40, 50],
        customValue: '',
        selectedProducto: null,
        selectedPromocion: null,
        productos: [],
        promosTip1: [],
        promosTip2: [],
        promosTip3: [],
        promosTip4: [],
        compraXllevateYCheckboxChecked: false,
        porcentajeCheckboxChecked: false,
        productogratisCheckboxChecked: false,
        compraXllevateYaTalPorcientoCheckboxChecked: false,
        productosParticipantes: [],
        selectedproductosParticipantes: [],
        productosParticipantes2: [],
        selectedproductosParticipantes2: [],
        searchPrductosParticipantes: '',
        searchPrductosParticipantes2: '',
        selectAllProductos: false,
        selectAllDias: false,
        sucursales: [],
        searchSucursales: '',
        selectedSucursales: [],
        selectAllSucursales: false,
        fechaInicio: '',
        fechaFinal: '',
        descripcion: '',
        // cantidad: '',
        tClave: [],
        iClave: [],
        diasSemana: [
            { id: '2', value: 'Lunes' },
            { id: '3', value: 'Martes' },
            { id: '4', value: 'Miércoles' },
            { id: '5', value: 'Jueves' },
            { id: '6', value: 'Viernes' },
            { id: '7', value: 'Sábado' },
            { id: '1', value: 'Domingo' },
        ],

        numeroCantidadesPromociones: [
            { id: '0', value: 'Cualquier cantidad' },
            { id: '1', value: '1' },
            { id: '2', value: '2' },
            { id: '3', value: '3' },
            { id: '4', value: '4' },
            { id: '5', value: '5' },
            { id: '6', value: '6' },
            { id: '7', value: '7' },
            { id: '8', value: '8' },
            { id: '9', value: '9' },
            { id: '10', value: '10' },
            { id: '11', value: '11' },
            { id: '12', value: '12' },
            { id: '13', value: '13' },
            { id: '14', value: '14' },
            { id: '15', value: '15' },
            { id: '16', value: '16' },
            { id: '17', value: '17' },
            { id: '18', value: '18' },
            { id: '19', value: '19' },
            { id: '20', value: '20' },
            { id: '21', value: '21' },
            { id: '22', value: '22' },
            { id: '23', value: '23' },
            { id: '24', value: '24' },
            { id: '25', value: '25' },
            { id: '26', value: '26' },
            { id: '27', value: '27' },
            { id: '28', value: '28' },
            { id: '29', value: '29' },
            { id: '30', value: '30' },
        ],

        cantidadSeleccionada: '',

        selectedDias: []
    },
    watch: {
        compraXllevateYCheckboxChecked: function (value) {
            if (value) {
                this.porcentajeCheckboxChecked = false;
                this.productogratisCheckboxChecked = false;
                this.compraXllevateYaTalPorcientoCheckboxChecked = false;                
            }
        },
        porcentajeCheckboxChecked: function (value) {
            if (value) {
                this.compraXllevateYCheckboxChecked = false;
                this.productogratisCheckboxChecked = false;
                this.compraXllevateYaTalPorcientoCheckboxChecked = false;
                this.updateIClave();
            }
        },
        productogratisCheckboxChecked: function (value) {
            if (value) {
                this.compraXllevateYCheckboxChecked = false;
                this.porcentajeCheckboxChecked = false;
                this.compraXllevateYaTalPorcientoCheckboxChecked = false;
                this.selectedPromocion = this.promosTip3[0].ID;
            }
        },
        compraXllevateYaTalPorcientoCheckboxChecked( value ) {
            if (value) {
                this.compraXllevateYCheckboxChecked = false;
                this.porcentajeCheckboxChecked = false;
                this.productogratisCheckboxChecked = false;
            }
        },
        selectedproductosParticipantes() {
            this.refreshAllProductos();
        },
        selectedproductosParticipantes2() {
            this.refreshAllProductos2();
        },
        selectedSucursales() {
            this.refreshAllSucursales();
        },
        selectedDias() {
            this.selectAllDias = this.selectedDias.length === this.diasSemana.length;
        },
    },
    computed: {    
        filteredProductosParticipantes() {
            return this.productosParticipantes.filter(productoParticipante =>
                productoParticipante.ICLAVE.toLowerCase().includes(this.searchPrductosParticipantes.toLowerCase())
            );
        },
        filteredProductosParticipantes2() {
            return this.productosParticipantes2.filter(productoParticipante2 =>
                productoParticipante2.ICLAVE.toLowerCase().includes(this.searchPrductosParticipantes2.toLowerCase())
            );
        },
        filteredSucursales() {
            console.log('aqui se obtienen las sucursales');
            return this.sucursales.filter((sucursal) =>
                sucursal.TNOMBRE.toLowerCase().includes(this.searchSucursales.toLowerCase())
            );
        },
        selectedSucursalesDetails() {
            return this.sucursales.filter((sucursal) =>
                this.selectedSucursales.includes(sucursal.TCLAVE)
            );
        }, selectedProductosDetails() {
            return this.productosParticipantes.filter((producto) =>
                this.selectedproductosParticipantes.includes(producto.ICLAVE)
            );
        },selectedProductosDetails2() {
            return this.productosParticipantes2.filter((producto) =>
                this.selectedproductosParticipantes2.includes(producto.ICLAVE)
            );
        },
        mostrarProductoPromocional() {
            return this.compraXllevateYaTalPorcientoCheckboxChecked || 
                   this.compraXllevateYCheckboxChecked || 
                   this.productogratisCheckboxChecked;
        },
    },
    mounted: async function () {
        this.id_promo = id_promo;        
        await this.getProductos();
        await this.getProductos2();
        await this.getTiendas();
        await this.getPromociones(1);
        await this.getPromociones(2);
        await this.getPromociones(3);
        await this.getPromociones(4);
        if (this.id_promo != ''){
            await this.getInfoPromo();
        }
        // this.$nextTick(() => {
        //     $('#producto-select').select2({
        //         placeholder: 'Elige un Producto',
        //         allowClear: true
        //     });
        //     $('#producto-select').on('change', (e) => {
        //         this.selectedProducto = e.target.value;
        //     });
        //     $('#promocion-select, #promocion2-select, #promocion3-select, #promocion4-select').select2({
        //         placeholder: 'Promociones Activas',
        //         allowClear: true
        //     });
        //     $('#promocion-select, #promocion2-select, #promocion3-select, #promocion4-select').on('change', (e) => {
        //         this.selectedPromocion = e.target.value;
        //     });
        // });
    },
    methods: {
        abrirmodal(opcion) {
            if (opcion == 1) {
                this.valorX = '';
                this.valorY = '';
                this.valorPorciento = '100';
                $('#modal-promociones').modal('show');
            } else if (opcion == 2) {
                this.value = '';
                $('#modal-promociones2').modal('show');
            } else if (opcion == 3) {
                $('#modal-promociones3').modal('show');
            } else if (opcion == 4) {
                this.valorX = '';
                this.valorY = '';
                $('#modal-promociones4').modal('show');
            }
        },
        guardarPromocion: async function (tipoDesc) {
            console.log('Valores antes de guardar:', this.valorX, this.valorY, this.valorPorciento);
            console.log("valorX:", this.valorX);
                    console.log("valorY:", this.valorY);
            let post_data = {};
            let modalSelector = '';
            switch (tipoDesc) {
                case 1:
                    if (!this.valorX || !this.valorY) { 
                        await this.showAlert({ icon: 'warning', title: 'Completa los campos' });
                        return;
                    }
                    this.value = [this.valorX, this.valorY];
                    post_data = {
                        tipoDesc: 1,
                        descripcion: `Compra ${this.valorX} y llévate ${this.valorY}`,
                        value: this.value.toString(),
                        valorX: this.valorX,
                        valor2X: this.valorY, 
                        valorPorciento: '100'
                    };
                    console.log("Post data:", post_data);
                    modalSelector = '#modal-promociones';
                break;

                case 2:
                    let descuento = this.customValue ? this.customValue : this.value;
                    if (!this.customValue || isNaN(this.customValue) || this.customValue < 1 || this.customValue > 100) {
                        await this.showAlert({ icon: 'warning', title: 'Ingresa un descuento válido (entre 1 y 100)' });
                        return;
                    }
                    post_data = {
                        tipoDesc: tipoDesc,
                        descripcion: `Descuento del ${descuento}%`,
                        value: this.customValue, 
                        valorX: 1,               
                        valor2X: 1,              
                        valorPorciento: this.customValue
                    };
                    modalSelector = '#modal-promociones2';
                    break;
                case 3:
                    let productoSeleccionado = this.productos.find(producto => producto.ICLAVE === this.selectedProducto);
                    if (productoSeleccionado) {
                        post_data = {
                            tipoDesc: 3,
                            descripcion: `${productoSeleccionado.IDESC} - ${productoSeleccionado.IUNIDAD} gratis`,
                            value: productoSeleccionado.ICLAVE,
                        };
                        modalSelector = '#modal-promociones3';
                    }
                    break;
                case 4:
                    if(Number(this.valor2X) > Number(this.valorX)) {
                        await this.showAlert({ icon: 'warning', title: 'La cantidad de compra no puede ser menor al número de productos a descuento que se puede llevar' });
                        console.log(`X vale : ${this.valorX}`)
                        console.log(`2X vale : ${this.valor2X}`)
                        return;
                    }
                    if (!this.valorX || !this.valor2X || !this.valorPorciento) {
                        await this.showAlert({ icon: 'warning', title: 'Completa los campos' });
                        return;
                    }
                    this.value = [this.valorX, this.valor2X, this.valorPorciento];
                    post_data = {
                        tipoDesc: 4,
                        descripcion: `Compra ${this.valorX} y llévate ${this.valor2X} a ${this.valorPorciento}%`,
                        value: this.value.toString(),
                        valorX: this.valorX,
                        valor2X: this.valor2X,
                        valorPorciento: this.valorPorciento
                    };
                    modalSelector = '#modal-promociones4';
                    break;
                    default:
                        console.error("Tipo de descuento no válido");
                        return;
            }
            try {
                const response = await axios.post(GLOBAL_APISERVER + '/private/supersoya/inserta/promociones/', post_data);
                if (response.data.response === 'success') {
                    await this.showAlert({ icon: 'success', title: 'Promoción Guardada', text: `Promoción guardada correctamente` });
                    $(modalSelector).modal('hide');


                    //PARA QUE CARGUE EL SELECT SIN RECARGAR LA PAGINA
                    if (tipoDesc === 4) {
                        await this.getPromociones(4);
                    }
                    this.promosTip4 = [...this.promosTip4];
                }
            } catch (error) {
                console.error("Error al guardar la promoción:", error);
                if (error.response && error.response.data && error.response.data.message) {
                    await this.showAlert({ icon: 'warning', title: error.response.data.message });
                }
                $(modalSelector).modal('hide');
                if (error.response) {
                    console.error('Error de servidor:', error.response.data);
                    console.error('Código de error:', error.response.status);
                  } else if (error.request) {
                    console.error('No se recibió respuesta:', error.request);
                  } else {
                    console.error('Error en la solicitud:', error.message);
                  }
            }
            
        },
        selectDescuento() {
            this.customValue = '';
        },
        inputDescuento() {
            this.value = '';
        },
        async resetSelectedPromocion(){
            this.selectedPromocion = null;
            this.valorX = '';
            this.valor2X = '';
            this.valorPorciento = '';
        },
        async getProductos() {
            try {
                const respProductos = await axios.get(GLOBAL_APISERVER + '/private/supersoya/productospromociones/');
                let productos = respProductos.data;
                let productosParticipantes = respProductos.data;
                this.productos = productos;
                this.productosParticipantes = productosParticipantes;
            } catch (error) {
                console.error("Error productos:", error);
            }
        },
        async getProductos2() {
            try {
                const respProductos = await axios.get(GLOBAL_APISERVER + '/private/supersoya/productospromociones/');
                let productos = respProductos.data;
                let productosParticipantes2 = respProductos.data;
                this.productos = productos;
                this.productosParticipantes2 = productosParticipantes2;
            } catch (error) {
                console.error("Error productos:", error);
            }
        },
        async getPromociones(tipo) {
            try {
                const response = await axios.get(GLOBAL_APISERVER + `/private/supersoya/promocionestipo/?tipo=${tipo}`);
                switch (tipo) {
                    case 1:
                        this.promosTip1 = response.data;
                        break;
                    case 2:
                        this.promosTip2 = response.data;
                        break;
                    case 3:
                        this.promosTip3 = response.data;
                        break;
                    case 4:
                        this.promosTip4 = response.data;
                        break;
                    default:
                        console.error("Tipo de promoción no válido");
                }
            } catch (error) {
                console.error(`Error promociones tipo ${tipo}:`, error);
            }
        },
        async getInfoPromo(){
            console.log('aqui se obtiene la info de la promo');
            try {
                const infoPromo = await axios.get(GLOBAL_APISERVER + '/private/supersoya/get_info_promo_edition/?id=' + this.id_promo);
                this.tclaves = infoPromo.data.tclaves;
                this.info = infoPromo.data.data;
                // this.infoPromo = respSucursales.data.data;                
            } catch (error) {
                console.error("Error al obtener la información de la promoción", error);
            }
            await this.tclaves.forEach((clave, index) => {
                this.selectedSucursales.push(clave.TCLAVE);
            });

            switch (this.info.TIPO_DESC) {
                case '1':
                    this.compraXllevateYCheckboxChecked = true;
                    break;
                case '2':
                    this.porcentajeCheckboxChecked = true;
                    break;
                case '3':
                    this.productogratisCheckboxChecked = true;  
                    break;
                case '4':
                    this.compraXllevateYaTalPorcientoCheckboxChecked = true;
                    break;
                default:
                    console.error("Tipo de promoción no válido");
            }                                

            this.selectedproductosParticipantes.push(this.info.ICLAVE);
            this.selectedproductosParticipantes2 = this.info.PRODUCTO_PROMOCIONAL
            this.selectedPromocion = this.info.ID_PROMOCION;
            this.descripcion = this.info.DESCRIPCION;
            this.cantidadSeleccionada = this.info.CANTIDAD_PERMITIDA;
            this.fechaInicio = this.info.FECHA_INICIO;
            this.fechaFinal = this.info.FECHA_FIN;  

            let diasNumero = {
                "Lunes": 2,
                "Martes": 3,
                "Miércoles": 4,
                "Jueves": 5,
                "Viernes": 6,
                "Sábado": 7,
                "Domingo": 1,
            };

            if(this.info.DIAS == 0 || this.info.DIAS == '0'){
                this.selectAllDias = true;
                this.toggleAllDias();
            }
            else{
                this.info.DIAS = await this.info.DIAS.split(', ');
                this.info.DIAS.forEach((dia, index) => {
                    switch (dia) {
                        case '2':
                            this.selectedDias.push('Lunes');
                            break;
                        case '3':
                            this.selectedDias.push('Martes');
                            break;
                        case '4':
                            this.selectedDias.push('Miércoles');
                            break;
                        case '5':
                            this.selectedDias.push('Jueves');
                            break;
                        case '6':
                            this.selectedDias.push('Viernes');
                            break;
                        case '7':
                            this.selectedDias.push('Sábado');
                            break;
                        case '1':
                            this.selectedDias.push('Domingo');
                            break;
                        default:
                            console.error("Tipo de promoción no válido");
                    }  
                });
                
            }            
            
        },
        async getTiendas() {
            try {
                const respSucursales = await axios.get(GLOBAL_APISERVER + '/private/supersoya/tiendas/activas/');
                let sucursales = respSucursales.data.data;
                this.sucursales = sucursales;
            } catch (error) {
                console.error("Error sucursales:", error);
            }
        },
        toggleAllProductos() {
            if (this.selectAllProductos) {
                this.selectedproductosParticipantes = this.filteredProductosParticipantes.map(
                    (producto) => producto.ICLAVE
                );
            } else {
                this.selectedproductosParticipantes = [];
            }
            this.updateIClave();
        },
        refreshAllProductos() {
            const allSelected =
                this.filteredProductosParticipantes.length > 0 &&
                this.filteredProductosParticipantes.every((producto) =>
                    this.selectedproductosParticipantes.includes(producto.ICLAVE)
                );
            this.selectAllProductos = allSelected;
            this.updateIClave();
        },
        refreshAllProductos2() {
            const allSelected =
                this.filteredProductosParticipantes2.length > 0 &&
                this.filteredProductosParticipantes2.every((producto) =>
                    this.selectedproductosParticipantes2.includes(producto.ICLAVE)
                );
            this.updateIClave2();
        },
        toggleAllDias() {
            if (this.selectAllDias) {
                this.selectedDias = this.diasSemana.map(dia => dia.value);
            } else {
                this.selectedDias = [];
            }
        },
        toggleAllSucursales() {
            if (this.selectAllSucursales) {
                this.selectedSucursales = this.filteredSucursales.map(
                    (sucursal) => sucursal.TCLAVE
                );
            } else {
                this.selectedSucursales = this.selectedSucursales.filter(
                    (clave) => !this.filteredSucursales.some((sucursal) => sucursal.TCLAVE === clave)
                );
            }
            this.updateTClave();
        },
        refreshAllSucursales() {
            // SIEMPRE SELECCIONA EL TODOS LOS PRODUCTOS AL BUSCAR UN PRODUCTO
            // const allSelected =
            //     this.filteredSucursales.length > 0 &&
            //     this.filteredSucursales.every((sucursal) =>
            //         this.selectedSucursales.includes(sucursal.TCLAVE)
            //     );

            
            // SOLO SELECCIONA LOS PRODUCTOS BUSCADOS SIN SELECCIONAR EL TODOS LOS PRODUCTOS
            const allSelected = this.sucursales.every((sucursal) =>
                this.selectedSucursales.includes(sucursal.TCLAVE)
            );
            this.selectAllSucursales = allSelected;
            this.updateTClave();
        },
        updateTClave() {
            this.tClave = this.selectedSucursales.map(sucursal => parseInt(sucursal));
        },
        updateIClave() {
            this.iClave = this.selectedproductosParticipantes.filter(producto => {
                if(producto) {
                    return parseInt(producto);
                }
            });
            if(this.porcentajeCheckboxChecked && this.iClave.length > 0) {
                this.selectedproductosParticipantes2 = this.iClave[0];
                console.log(this.selectedproductosParticipantes2)
            }
        },
        updateIClave2() {
            this.iClave = this.selectedproductosParticipantes2.map(producto => parseInt(producto));
        },
        async guardarPromocionCompleta() {
            // Validación de campos
            if (!this.tClave.length || !this.iClave.length || !this.fechaInicio || !this.fechaFinal || !this.selectedDias.length || !this.descripcion || !this.cantidadSeleccionada) {
                await this.showAlert({ icon: 'warning', title: 'Completa los campos correctamente' });
                return;
            }

            let diasNumero = {
                "Lunes": 2,
                "Martes": 3,
                "Miércoles": 4,
                "Jueves": 5,
                "Viernes": 6,
                "Sábado": 7,
                "Domingo": 1,
            };

            let dias;
            if (this.selectedDias.length > 0 && this.selectedDias.length !== 7) {
                if(this.selectedDias.length === 1) {
                    diaSeleccionado = this.selectedDias[0]
                    dias = diasNumero[diaSeleccionado]
                }
                else {
                    dias = this.selectedDias.map(dia => diasNumero[dia]).sort((a, b) => a - b).join(', ');
                }
            } else {
                dias = '0';
            }

            let cantidad;
            if(this.cantidadSeleccionada === "Cualquier cantidad") {
                cantidad = '0'
            }
            else {
                cantidad = this.cantidadSeleccionada
            }
            
            let post_data = {
                ids: this.id_promo,
                tClave: this.tClave,
                iClave: this.iClave,
                fechaInicio: this.fechaInicio,
                fechaFinal: this.fechaFinal,
                productoProm: this.selectedproductosParticipantes2,
                dias: dias,
                descripcion: this.descripcion,
                // cantidad: parseInt(this.cantidadSeleccionada),
                cantidad: parseInt(cantidad),
                selectedPromocion: parseInt(this.selectedPromocion)
            };
            
            try {
                const response = await axios.post(GLOBAL_APISERVER + '/private/supersoya/inserta/promocionesfinal/', post_data);
                if (response.data.response === 'success') {
                    await this.showAlert({ icon: 'success', title: 'Promoción Guardada', text: `Promoción guardada correctamente` });
                    const currentUrl = new URL(window.location.href);
                    currentUrl.searchParams.delete('id_promo');
                    window.location.href = currentUrl.toString();
                }
            } catch (error) {
                console.error("Error al guardar la promoción:", error);
                if (error.response && error.response.data && error.response.data.message) {
                    await this.showAlert({ icon: 'warning', title: error.response.data.message });
                }
            }
        },
        async showAlert(opts) {
            const alerta = await Swal.fire({
                ...opts,
                showConfirmButton: false,
                timer: 2000,
            });
            return alerta;
        },
        handleCheckboxChange(ICLAVE) {
            // Si el checkbox seleccionado no está ya en la lista
            if (!this.selectedproductosParticipantes2.includes(ICLAVE)) {
                // Vaciar el array y agregar solo el nuevo seleccionado
                this.selectedproductosParticipantes2 = [ICLAVE];
            }
        },
    },
});
