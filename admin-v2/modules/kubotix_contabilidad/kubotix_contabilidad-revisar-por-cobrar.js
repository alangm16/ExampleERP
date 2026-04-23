axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

Vue.filter('formatCurrency', function (value, currencyCode = 'USD', locale = 'en-US') {
    if (value === null) {
        value = 0; // Si el valor es nulo, establecerlo en 0
    }
    else if (typeof value !== 'number') {
        return value; // Si el valor no es numérico, retornarlo tal cual
    }

    const formattedValue = value.toLocaleString(locale, {
        style: 'currency',
        currency: currencyCode,
    });

    return formattedValue;
});
    


var appContent = new Vue({
    el: "#vue-left-column",
    data: {
        id_cuenta: global_id_cuenta,
        cuenta_por_cobrar: [],
    },
    mounted: function () {
        this.gell_cuenta_por_cobrar();
    },
    methods: {
        gell_cuenta_por_cobrar: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuenta_por_cobrar/?id_cuenta=' + this.id_cuenta);
            this.cuenta_por_cobrar = response.data.data;
        },
        
    }
});

var appIngresos = new Vue({
    el: "#view_tab_detalles",
    data: {
        ingresos:[],
        total_detalles: 0,

        pagina_actual: 1,
        total_de_paginas: null,
        total_de_registros: 0,
        registros_elegidos: 10,
        cantidad_de_registros: [10, 25, 50, 100],
    },
    mounted: async function () {
        await this.get_total_ingresos();
        await this.filtrar_ingresos();
    },
    methods: {
        get_total_ingresos: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuenta_por_cobrar/ingresos/?id_cuenta=' + appContent.id_cuenta);
            this.total_de_registros = response.data.data.length;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },
        filtrar_ingresos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuenta_por_cobrar/ingresos/?id_cuenta=' + appContent.id_cuenta + '&pagina=' + this.pagina_actual + '&registros_pagina=' + this.registros_elegidos);
            this.ingresos = response.data.data;
            this.total_detalles = response.data.monto_total;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            $(".scrollable-card-perfil-view").scrollTop(0);
        },
        ir_inicio_productos: async function () {
            this.pagina_actual = 1;
            this.get_total_ingresos();
        },
        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_productos();
            await this.filtrar_ingresos();

            desbloquear_elemento('body');
        },
        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_ingresos();

            desbloquear_elemento('body');
        },
        ver_detalles: async function (_id)
        {
            await appDetallesIngresos.get_detalles_ingresos(_id);
        }
    }
});

var appMovimientos = new Vue({
    el: "#view_tab_movimientos",
    data: {
        movimientos:[],

        pagina_actual: 1,
        total_de_paginas: null,
        total_de_registros: 0,
        registros_elegidos: 10,
        cantidad_de_registros: [10, 25, 50, 100],
    },
    updated() 
    {
        this.$nextTick(() => 
        {
            $('[data-toggle="popover"]').popover('dispose');
            $('[data-toggle="popover"]').popover();
        });
    },
    mounted: async function () {
        await this.get_total_movimientos();
        await this.filtrar_movimientos();
    },
    methods: {
        get_total_movimientos: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuenta_por_cobrar/movimientos/?id_cuenta=' + appContent.id_cuenta);
            this.total_de_registros = response.data.data.length;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },
        filtrar_movimientos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuenta_por_cobrar/movimientos/?id_cuenta=' + appContent.id_cuenta + '&pagina=' + this.pagina_actual + '&registros_pagina=' + this.registros_elegidos);
            this.movimientos = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            $(".scrollable-card-perfil-view").scrollTop(0);
        },
        ir_inicio_productos: async function () {
            this.pagina_actual = 1;
            this.get_total_movimientos();
        },
        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_productos();
            await this.filtrar_movimientos();

            desbloquear_elemento('body');
        },
        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_movimientos();

            desbloquear_elemento('body');
        },
    }
});

var appArchivos = new Vue({
    el: "#view_tab_archivos",
    data: {
        archivos_cuentas:[],

        pagina_actual: 1,
        total_de_paginas: null,
        total_de_registros: 0,
        registros_elegidos: 10,
        cantidad_de_registros: [10, 25, 50, 100],
    },
    mounted: async function () {
        await this.get_total_archivos();
        await this.filtrar_archivos();
    },
    methods: {
        get_total_archivos: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuenta_por_cobrar/archivos/?id_cuenta=' + appContent.id_cuenta);
            this.total_de_registros = response.data.data.length;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },
        filtrar_archivos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuenta_por_cobrar/archivos/?id_cuenta=' + appContent.id_cuenta + '&pagina=' + this.pagina_actual + '&registros_pagina=' + this.registros_elegidos);
            this.archivos_cuentas = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            $(".scrollable-card-perfil-view").scrollTop(0);
        },
        ir_inicio_productos: async function () {
            this.pagina_actual = 1;
            this.get_total_archivos();
        },
        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_productos();
            await this.filtrar_archivos();

            desbloquear_elemento('body');
        },
        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_archivos();

            desbloquear_elemento('body');
        },
        ver_archivo: function (_id, _nombre, _archivo) 
        {
            //validar que el _archivo sea un pdf
            if(_archivo.endsWith('.pdf'))
            {
                if(_id && _nombre && _archivo)
                {
                    let url = this.ruta_archivo(_id, _nombre, _archivo);
                    $('#archivo-title').html("Archivo " + _nombre);
                    $('#bodyModal').html(`
                        <object id="pdfViewer" data="${url}" type="application/pdf" width="100%" height="100%" style="min-height: 500px;">
                            <p><a href="${url}">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa</a></p>
                        </object>
                    `);
                    function resetPDFScroll() {
                        const pdfViewer = document.getElementById("pdfViewer");
                        if (pdfViewer) {
                          pdfViewer.scrollTop = 0;
                        }
                      }
                  
                      $('#visor_archivos').on('shown.bs.modal', resetPDFScroll);
                    $('#visor_archivos').modal('show');
                }
            }
            //validar que el _archivo sea una imagen
            if(_archivo.endsWith('.jpg') || _archivo.endsWith('.jpeg') || _archivo.endsWith('.png') || _archivo.endsWith('.gif'))
            {
                if(_nombre && _archivo)
                {
                    let url = this.ruta_archivo(_id, _nombre, _archivo);
                    $('#archivo-title').html("Archivo " + _nombre);
                    $('#bodyModal').html(`
                        <img src="${url}" style="width: 100%; height: 100%; object-fit: contain;" />
                    `);


                    $('#visor_archivos').modal('show');
                }
            }
        },
        descargar_archivo: function (_id, _nombre, _archivo) 
        {
            if(_id && _nombre && _archivo)
            {
                let url =  this.ruta_archivo(_id, _nombre, _archivo);
                const fileToDownload = document.createElement("a");
                fileToDownload.href = url;
                fileToDownload.download = `Archivo - ${_nombre}`;
                document.body.appendChild(fileToDownload);
                fileToDownload.click();
                document.body.removeChild(fileToDownload);
            }
        },
        ruta_archivo: function (_id, _nombre, _archivo) 
        {
            if(_id && _nombre && _archivo)
            {
                let url =  GLOBAL_REPOSERVER + "/kubotix/archivos_cuentas_por_cobrar/" + _archivo;
                return url;
            }
        }
    }
});

var appDetallesIngresos = new Vue({
    el: "#vue-modal-detalles-ingresos",
    data: {
        detalles_ingresos:[],
        hay_detalles: false,
        ingreso_detallado: [],
        ingreso_archivos: [],
    },
    mounted: async function () {
        //al cerrar el modal, limpiar los datos
        $('#vue-modal-detalles-ingresos').on('hidden.bs.modal', function () {
            appDetallesIngresos.detalles_ingresos = [];
            appDetallesIngresos.hay_detalles = false;
            appDetallesIngresos.ingreso_detallado = [];
            appDetallesIngresos.ingreso_archivos = [];
        });
    },
    methods: {

        get_detalles_ingresos: async function (_id)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ingreso/?id_ingreso=' + _id);
            this.detalles_ingresos = response.data.data;
            //validar si el ingreso tiene detalles
            if(this.detalles_ingresos.DETALLES.length > 0)
            {
                this.hay_detalles = true;
                this.ingreso_detallado = this.detalles_ingresos.DETALLES;
            }

            this.ingreso_archivos = this.detalles_ingresos.ARCHIVOS;

            $('#vue-modal-detalles-ingresos').modal('show');
        },
        ver_archivo: function (_nombre, _archivo) 
        {
            //validar que el _archivo sea un pdf
            if(_archivo.endsWith('.pdf'))
            {
                if(_nombre && _archivo)
                {
                    let url = this.ruta_archivo( _nombre, _archivo);
                    $('#archivo-title').html("Archivo " + _nombre);
                    $('#bodyModal').html(`
                        <object id="pdfViewer" data="${url}" type="application/pdf" width="100%" height="100%" style="min-height: 500px;">
                            <p><a href="${url}">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa</a></p>
                        </object>
                    `);
                    function resetPDFScroll() {
                        const pdfViewer = document.getElementById("pdfViewer");
                        if (pdfViewer) {
                          pdfViewer.scrollTop = 0;
                        }
                      }
                  
                      $('#visor_archivos').on('shown.bs.modal', resetPDFScroll);
                    $('#visor_archivos').modal('show');
                }
            }

            //validar que el _archivo sea una imagen
            if(_archivo.endsWith('.jpg') || _archivo.endsWith('.jpeg') || _archivo.endsWith('.png') || _archivo.endsWith('.gif'))
            {
                if(_nombre && _archivo)
                {
                    let url = this.ruta_archivo( _nombre, _archivo);
                    $('#archivo-title').html("Archivo " + _nombre);
                    $('#bodyModal').html(`
                        <img src="${url}" style="width: 100%; height: 100%; object-fit: contain;" />
                    `);


                    $('#visor_archivos').modal('show');
                }
            }
        },
        descargar_archivo: function ( _nombre, _archivo) 
        {
            if(_nombre && _archivo)
            {
                let url =  this.ruta_archivo(_nombre, _archivo);
                const fileToDownload = document.createElement("a");
                fileToDownload.href = url;
                fileToDownload.download = `Archivo - ${_nombre}`;
                document.body.appendChild(fileToDownload);
                fileToDownload.click();
                document.body.removeChild(fileToDownload);
            }
        },
        ruta_archivo: function (_nombre, _archivo) 
        {
            if(_nombre && _archivo)
            {
                let url =  GLOBAL_REPOSERVER + "/kubotix/archivos_ingresos/" + _archivo;
                return url;
            }
        }


    }
});