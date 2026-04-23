axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#content-tablero-inversiones',
    data: {        
        proyectos: [],
        proyectos_filtro: [],
        pagos_inv: [],
        pagos_inv_filtro: [],
        usuario: { },
        proyecto: "",
        loanding: false,
        loanding_filtros: { semana: false, dia: false },
        proyecto_inversionista: {},
        pagos: [],
        pagos_por_dia: [],
        total_pagos: 0,
        grafica_inversiones: "",
        grafica_capital_dedua: "",
        grafica_proyeccion_anual: "",
        capital: {},
        portafolio: {},
        deuda: {},
        proyecto_sesion: null,
        tablero_inversiones: { PROYECTO: {}, INVERSIONISTA: {} },
        op_fechas: { selected: 1 },
        table_pagos_por_dia: "",
        window_Width: 0,
        table_inv_pagos: "",
        table_mis_inversiones: "",
        table_resultados: "",
        show_grafica_proyeccion: false
    },
    computed: {
        retorno_generado() {
            return this.tablero_inversiones.INVERSIONISTA.DEUDA_GANANCIA + this.tablero_inversiones.INVERSIONISTA.CAPITAL_GANANCIA;
        },
        valor_portafolio() {
            return this.retorno_generado + this.tablero_inversiones.INVERSIONISTA.PORTAFOLIO;
        },
    },
    created: function() {
        window.addEventListener('resize', this.screenResize);
        this.screenResize();
    },
    destroyed: function() {
        window.removeEventListener('resize', this.screenResize);
    },
    mounted: async function() {
        if(id) {
            this.usuario.ID = id;
            if(id_proyecto) {
                this.proyecto_sesion = id_proyecto;
            }
            //await this.crear_tabla();
            await this.obtener_pagos();
            await this.obtener_proyectos();
        }
        this.screenResize();
    },
    methods: {
        obtener_proyectos: async function() {
            try {
                let params = {
                    user: this.usuario.ID
                }                
                let response = await axios.get(`${global_apiserver}/public/crowfounding/proyectos_by_user/`, { params });
                let { data: proyectos = [] } = response.data;
                this.proyectos = proyectos;
                this.proyectos_filtro = proyectos;
                this.crear_tabla_mis_inversiones();
                if (this.proyecto_sesion) {
                    this.proyecto = this.proyecto_sesion;
                    this.obtener_tablero_inversiones();
                }
            } catch (error) {
                console.log(error);
            }
        },
        crear_tabla_mis_inversiones: function () {
            this.table_mis_inversiones = $('#datatable-mis-inversiones').DataTable({
                responsive: true,
                searching: false,
                paging: false,
                data: this.proyectos_filtro,
                dom:`<'row'<'col-12 d-flex justify-content-start'f>>
                <'row'<'col-sm-12'tr>>`,
                columns: [
                    { data: 'NOMBRE'},
                    { data: 'MONTO_INVERTIDO', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    { data: 'TASA_ANUAL', render: $.fn.dataTable.render.number( ',', '.', 2, '', '%')},
                    { data: 'TIR_ESTIMADA', render: $.fn.dataTable.render.number( ',', '.', 2, '', '%')},
                    { data: 'PAGO_INTERESES'},
                    { data: 'FECHA_INVERSION', render: function(data) {
                        return moment(data, 'YYYY-MM-DD').format('DD-MM-YYYY');
                    }},
                    { data: 'FECHA_INVERSION_FIN', render: function(data) {
                        return moment(data, 'YYYY-MM-DD').format('DD-MM-YYYY');
                    }},
                ],
                language: {

                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron proyectos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No hay datos disponibles",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
            });
        },
        obtener_pagos: async function() {
            try {
                let params = {
                    user: this.usuario.ID
                }                
                let response = await axios.get(`${global_apiserver}/public/crowfounding/pagos_by_user/`, { params });
                if(response.data.response === "success"){
                    this.pagos_inv = response.data.data;
                    this.pagos_inv_filtro = response.data.data;
                }
                this.crear_tabla_pagos();
            } catch (error) {
                console.log(error);
            }
        },
        crear_tabla_pagos: function () {
            this.table_inv_pagos = $('#datatable-mis-pagos').DataTable({
                responsive: true,
                searching: false,
                paging: false,
                data: this.pagos_inv_filtro,
                dom:`<'row'<'col-12 d-flex justify-content-start'f>>
                <'row'<'col-sm-12'tr>>`,
                columns: [
                    { data: 'FECHA_CREACION', render: function (data) {
                        return moment(data, "YYYY-MM-DD HH:mm:ss").format("DD-MM-YYYY HH:mm:ss");
                    }},
                    { data: 'NOMBRE'},
                    { data: 'T_CAPITAL', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    { data: 'T_INTERESES', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    { data: 'IVA', render: $.fn.dataTable.render.number( ',', '.', 2, '', '%')},
                    { data: 'IVA_RETENIDO', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    { data: 'ISR_RETENIDO', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    { data: 'CANT_RECIBIDA', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    { data: 'ARCHIVO', render: function (data, type, row) {
                        if(data) return `
                            <a href="${global_reposerver}/public/${data}" target="_blank"> Ver/descargar archivo </a>
                        `;
                        return 'No hay archivo';
                    }}
                ],
                language: {

                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron proyectos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No hay datos disponibles",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
            });
        },
        actualizar_tabla_pagos: function() {
            if(this.proyecto == 'todos'){
                this.pagos_inv_filtro = this.pagos_inv;
            }else{
                this.pagos_inv_filtro = this.pagos_inv.filter(pago => {
                    return pago.ID_PROYECTO == this.proyecto;
                });
            }
            this.table_inv_pagos.destroy();
            this.crear_tabla_pagos();
        },
        actualizar_tabla_mis_inversiones: function() {
            if(this.proyecto == 'todos'){
                this.proyectos_filtro = this.proyectos;
            }else{
                this.proyectos_filtro = this.proyectos.filter(proyecto => {
                    return proyecto.ID_PROYECTO == this.proyecto;
                });
            }
            this.table_mis_inversiones.destroy();
            this.crear_tabla_mis_inversiones();
        },
        obtener_tablero_inversiones: async function() {
            try {
                this.loanding = true;
                let params = {
                    inversionista: this.usuario.ID,
                    proyecto: this.proyecto
                }          
                let response = await axios.get(`${global_apiserver}/public/crowfounding/proyecto/inversionista/tablero_inversiones/`, { params });
                if(response.data.response === "success") {
                    this.tablero_inversiones = response.data.data;
                    await this.crear_grafica_deuda_capital();
                    //await this.obtener_ganacias_por_semana();
                    //await this.actualizar_tabla();
                    this.actualizar_tabla_pagos();
                    this.actualizar_tabla_mis_inversiones();
                    this.actualizar_proyeccion_anual();
                    this.actualizar_tabla_resultados();
                    this.loanding = false;
                    //await this.generar_deuda();
                }
            } catch (error) {
                this.loanding = false;
                console.log(error);
            }
        },
        actualizar_proyeccion_anual: async function() {
            let params = {
                inversionista: this.usuario.ID,
                proyecto: this.proyecto
            }          
            let response = await axios.get(`${global_apiserver}/public/crowfounding/proyecto/inversionista/retornos_generados/`, { params });
            let proyeccion = response.data.data;
            let datasets = [];
            if(Array.isArray(proyeccion)){
                proyeccion.forEach(function(elemento) {
                    if(elemento.NOMBRE === "Total"){
                        datasets.push({label: elemento.NOMBRE, data: elemento.PROYECCION, borderColor: '#B79F5B', backgroundColor: '#B79F5B', pointRadius: 5, pointHoverRadius: 10});
                    }
                    else{
                        datasets.push({label: elemento.NOMBRE, data: elemento.PROYECCION, borderColor: elemento.COLOR, backgroundColor: elemento.COLOR, pointRadius: 5, pointHoverRadius: 10});
                    }
                });
                this.crear_grafica_proyeccion_anual(datasets);
                this.show_grafica_proyeccion = true;
            }else{
                this.show_grafica_proyeccion = false;
            }
        },
        actualizar_tabla_resultados: async function() {
            let params = {
                inversionista: this.usuario.ID,
                proyecto: this.proyecto
            }
            let response = await axios.get(`${global_apiserver}/public/crowfounding/proyecto/inversionista/tabla_resultados/`, { params });
            let datos = response.data.data;
            let header = response.data.header;
            let headerString = "";
            let array_keys = Object.keys(datos[0]);
            let columns = [];
            header.forEach(function(elemento) {
                if(elemento == ""){
                    headerString += `<th class="celda-vacia">${elemento}</th>`;
                }else{
                    headerString += `<th>${elemento}</th>`;
                }
            });
            if(header.length > 2){
                columns = [{data: 'FIRST_COL'}, {data: 'INICIAL'}];
            }else{
                columns = [{data: 'FIRST_COL'}];
            }
            array_keys.forEach(function(elemento) {
                if(elemento != 'FIRST_COL' && elemento != 'INICIAL'){
                    columns.push({data: elemento});
                }
            });
            if(this.table_resultados != ""){
                this.table_resultados.destroy();
                $('#datatable-resultados').empty();
            }
            this.crear_tabla_resultados(datos, columns);
            $("#datatable-resultados").find("thead").find("tr").empty();
            $("#datatable-resultados").find("thead").css({"background-color": "#b79f5b", "color": "#fff"});
            $("#datatable-resultados").find("thead").find("tr").addClass("datatable-resultados-encabezado");
            $(".datatable-resultados-encabezado").after(headerString);
            $(".celda-vacia").css({"background-color": "#fff", "border-style": "none"});
        },
        crear_grafica_proyeccion_anual: function(datasets) {
            const getOrCreateLegendList = (chart, id) => {
                const legendContainer = document.getElementById(id);
                let listContainer = legendContainer.querySelector('ul');
            
                if (!listContainer) {
                    listContainer = document.createElement('ul');
                    listContainer.style.display = 'flex';
                    listContainer.style.flexDirection = 'row';
                    listContainer.style.flexWrap = 'wrap';
                    listContainer.style.margin = 0;
                    listContainer.style.padding = 0;
                
                    legendContainer.appendChild(listContainer);
                }
            
                return listContainer;
            };
              
            const htmlLegendPlugin = {
                id: 'htmlLegend',
                afterUpdate(chart, args, options) {
                    const ul = getOrCreateLegendList(chart, options.containerID);
                
                    // Remove old legend items
                    while (ul.firstChild) {
                        ul.firstChild.remove();
                    }
                
                    // Reuse the built-in legendItems generator
                    const items = chart.options.plugins.legend.labels.generateLabels(chart);
                
                    items.forEach(item => {
                        const li = document.createElement('li');
                        li.style.alignItems = 'center';
                        li.style.cursor = 'pointer';
                        li.style.display = 'flex';
                        li.style.flexDirection = 'row';
                        li.style.background = item.fillStyle;
                        li.style.marginTop = '10px';
                        li.style.marginLeft = '10px';
                        li.style.paddingTop = '2px';
                        li.style.paddingBottom = '2px';
                        li.style.borderRadius = '10px';
                    
                        li.onclick = () => {
                            const {type} = chart.config;
                            if (type === 'pie' || type === 'doughnut') {
                                // Pie and doughnut charts only have a single dataset and visibility is per item
                                chart.toggleDataVisibility(item.index);
                            } else {
                                chart.setDatasetVisibility(item.datasetIndex, !chart.isDatasetVisible(item.datasetIndex));
                            }
                            chart.update();
                        };
                    
                        // Color box
                        /* const boxSpan = document.createElement('span');
                        boxSpan.style.background = item.fillStyle;
                        boxSpan.style.borderColor = item.strokeStyle;
                        boxSpan.style.borderWidth = item.lineWidth + 'px';
                        boxSpan.style.display = 'inline-block';
                        boxSpan.style.height = '20px';
                        boxSpan.style.marginRight = '10px';
                        boxSpan.style.width = '20px'; */
                    
                        // Text
                        const textContainer = document.createElement('p');
                        textContainer.style.fontFamily = 'Poppins Regular';
                        textContainer.style.fontWeight = "bold";
                        textContainer.style.color = '#000000';
                        textContainer.style.margin = 0;
                        textContainer.style.padding = 0;
                        textContainer.style.textDecoration = item.hidden ? 'line-through' : '';
                        textContainer.style.width = '150px';
                        textContainer.style.textAlign = 'center';
                    
                        const text = document.createTextNode(item.text);
                        textContainer.appendChild(text);
                    
                        /* li.appendChild(boxSpan); */
                        li.appendChild(textContainer);
                        ul.appendChild(li);
                    });
                }
            };
            let gpa2 = document.getElementById('grafica_proyeccion_anual').getContext('2d');
            if(this.grafica_proyeccion_anual) this.grafica_proyeccion_anual.destroy();
            this.grafica_proyeccion_anual = new Chart(gpa2, {
                type: 'line',
                data: {
                    labels: ["", "ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sep", "oct", "nov", "dic"],
                    datasets: datasets
                },
                options: {
                    scales: {
                        x: {
                            grid: {
                                lineWidth: 3,
                                color: function(context) {
                                    if (context.tick.value == 0) {
                                        return '#B79F5B';
                                    } else {
                                        return '';
                                    }
                                },
                            },
                            ticks: {
                                color: '#000000',
                                font: {
                                    size: 16,
                                    weight: 'bold',
                                    family: 'Poppins Regular'
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                lineWidth: 3,
                                color: function(context) {
                                    if (context.tick.value == 0) {
                                        return '#B79F5B';
                                    } else {
                                        return '';
                                    }
                                },
                            },
                            ticks: {
                                callback: function(val, index) {
                                    return val.toLocaleString('en');
                                },
                                color: '#000000',
                                font: {
                                    size: 16,
                                    weight: 'bold',
                                    family: 'Poppins Regular'
                                }
                            }
                        }
                    },
                    maintainAspectRatio: false,
                    reponsive: true,
                    plugins: {
                        htmlLegend: {
                            containerID: 'legend-container',
                          },
                        legend: {
                            position: 'bottom',
                            display: false
                        },
                    },
                    legendCallback: function(chart) {
                        var text = [];
                        text.push('<ul class="' + chart.id + '-legend">');
                        for (var i = 0; i < chart.data.datasets.length; i++) {
                          text.push('<li><div class="legendValue"><span style="background-color:' + chart.data.datasets[i].backgroundColor + '">&nbsp;&nbsp;&nbsp;&nbsp;</span>');
                          
                          if (chart.data.datasets[i].label) {
                            text.push('<span class="label">' + chart.data.datasets[i].label + '</span>');
                          }
                  
                          text.push('</div></li><div class="clear"></div>');
                        }
                  
                        text.push('</ul>');
                  
                        return text.join('');
                    },
                },
                plugins: [htmlLegendPlugin],
            });
            console.log(this.grafica_proyeccion_anual);
            //$('#legend_grafica_proyeccion_anual').prepend(this.grafica_proyeccion_anual.generateLegend());
        },
        crear_tabla_resultados: function (data, columns) {
            this.table_resultados = $('#datatable-resultados').DataTable({
                ordering: false,
                paging: false,
                data: data,
                dom:`<'row'<'col-12 d-flex justify-content-start'f>>
                <'row'<'col-sm-12'tr>>`,
                columns: columns,
                language: {

                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron proyectos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No hay datos disponibles",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
            });
        },
        crear_grafica_deuda_capital: function() {
            let ctx = document.getElementById('grafica_capital_dedua').getContext('2d');
            if(this.grafica_capital_dedua) this.grafica_capital_dedua.destroy();
            let { INVERTIDO_A_DEUDA_PORCENTAJE, INVERTIDO_A_CAPITAL_PROCENTAJE } = this.tablero_inversiones.INVERSIONISTA;

            let arrayLabels = ['Deuda', 'Capital'];
            let arrayData = [INVERTIDO_A_DEUDA_PORCENTAJE, INVERTIDO_A_CAPITAL_PROCENTAJE];
            let arrayColors = [ 'rgba(183, 159, 91, 1)', 'rgba(215, 206, 169, 1)'];

            if(this.tablero_inversiones.PROYECTOS) {
                arrayLabels = [ ... this.tablero_inversiones.PROYECTOS.RESUMEN_INVERSION.map(e => e.NOMBRE)];
                arrayData = [ ... this.tablero_inversiones.PROYECTOS.RESUMEN_INVERSION.map(e => e.PORCENTAJE)];
                arrayColors = [ ... this.tablero_inversiones.PROYECTOS.RESUMEN_INVERSION.map(e => e.COLOR)];
            }

            this.grafica_capital_dedua = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: [... arrayLabels],
                    datasets: [{
                        label: '% de Inversión',
                        data: [ ...arrayData],
                        backgroundColor: [ ...arrayColors ],
                        borderColor: [ ... arrayColors],
                        borderWidth: 1
                    }]
                },
                options: {
                    /* scales: {
                        y: {
                            beginAtZero: true
                        }
                    }, */
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'left',
                            labels: {
                                boxWidth: 20,
                                boxHeight: 20,
                                color: '#000000',
                                font: {
                                    size: 16,
                                    weight: 'bold',
                                    family: 'Poppins Regular'
                                }
                            }
                        }
                    }
                }
            });
        },
        obtener_portafolio: async function () {
            try {
                let params = {
                    proyecto: this.proyecto,
                    inversionista: this.usuario.ID
                }                
                let response = await axios.get(`${global_apiserver}/public/crowfounding/proyecto/inversionista/portafolio/`, { params });
                if(response.data.response === "success") {
                    this.portafolio = response.data.data;
                }
            } catch (error) {
                console.log(error);
            }
        },
        obtener_ganacias_por_semana: async function(e) {
            try {
                this.loanding_filtros.semana = true;
                filtro = 4;
                if(e) {
                    filtro = e.target.value;
                }
                let params = {
                    inversionista: this.usuario.ID,
                    proyecto: this.proyecto,
                    filtro
                }                
                let response = await axios.get(`${global_apiserver}/public/crowfounding/proyecto/inversionista/pagos/semanales/`, { params });
                let { data: pagos = [] } = response.data;
                if(this.proyecto === 'todos') {
                    pagos = await this.agrupar_areglo_por_fecha(pagos);
                }
                this.pagos = pagos;
                await this.crear_grafica_ingresos();
                this.loanding_filtros.semana = false;
            } catch (error) {
                this.loanding_filtros.semana = false;
                console.log(error);
            }
        },
        obtener_ganacias_por_dia: async function(e) {
            try {
                this.loanding_filtros.dia = true;
                meses = 1;
                if(e) {
                    meses = e.target.value;
                }
                let params = {
                    inversionista: this.usuario.ID,
                    proyecto: this.proyecto,
                    meses
                }                
                let response = await axios.get(`${global_apiserver}/public/crowfounding/proyecto/inversionista/pagos/diarios/`, { params });
                let { data: pagos_por_dia = [] } = response.data;
                if(this.proyecto === 'todos') {
                    pagos_por_dia = await this.agrupar_areglo_por_fecha(pagos_por_dia);
                }
                this.pagos_por_dia = pagos_por_dia;
                this.loanding_filtros.dia = false;
            } catch (error) {
                console.log(error);
                this.loanding_filtros.dia = false;
            }
        },
        generar_deuda: function () {
            this.deuda = {
                TOTAL: this.formatear_numero(this.tablero_inversiones.MONTO_INVERTIDO),
                DEUDA_MONEDA: this.formatear_numero(Number(this.tablero_inversiones.MONTO_INVERTIDO) - this.total_pagos),
                DEUDA_PORCENTAJE: (this.total_pagos * 100) / Number(this.tablero_inversiones.MONTO_INVERTIDO)
            }
        },
        formatear_numero: function (number) {
            const options = { style: 'currency', currency: 'USD' };
            const numberFormat = new Intl.NumberFormat('en-US', options);
            return numberFormat.format(number);
        },
        redondear_numero: function (number) {
            try {
                return number.toFixed(2);   
            } catch (error) {
                return number;
            }
        },
        crear_grafica_ingresos: function() {
            let pagos = [... this.pagos ];
            pagos.reverse();
            let ctx2 = document.getElementById('grafica_inversiones').getContext('2d');
            if(this.grafica_inversiones) this.grafica_inversiones.destroy();
            this.grafica_inversiones = new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: pagos.map(({ FECHA }) => new Date(FECHA).toLocaleDateString("en-US")),
                    datasets: [{
                        label: 'Ganancias',
                        data: pagos.map(({ TOTAL }) => TOTAL),
                        backgroundColor: [
                            'rgba(183, 159, 91, 1)'
                        ],
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    maintainAspectRatio: false,
                    reponsive: true
                }
            });
        },
        crear_tabla: function () {
            let th = this;
            this.table_pagos_por_dia = $('#datatable-pagos-por-dia').DataTable({
                responsive: true,
                paging: false,
                data: this.pagos_por_dia,
                dom:`<'row'<'col-12 d-flex justify-content-start'f>>
                <'row'<'col-sm-12'tr>>`,
                columns: 
                [
                    {data: 'TOTAL', render: (data, type, row)  => {
                        return this.formatear_numero(data);
                    }},
                    {data: 'FECHA'}
                ],
                order: [],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                    infoEmpty:      "No se encontraron ordenes",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No se encontraron registros",
                    aria: {
                        sortAscending:  ":orden ascendente",
                        sortDescending: ":orden descendente"
                    },
                    paginate: {
                        "previous": "Anterior",
                        "next": "Siguiente"
                    }
                },
            });
        },
        actualizar_tabla: async function () {
            await this.obtener_ganacias_por_dia();
            await this.table_pagos_por_dia.clear();
            await this.table_pagos_por_dia.rows.add(this.pagos_por_dia);
            await this.table_pagos_por_dia.draw();
        },
        agrupar_areglo_por_fecha: function (array) { 
            var result = [];
            array.reduce(function(res, value) {
            if (!res[value.FECHA]) {
                res[value.FECHA] = { FECHA: value.FECHA, TOTAL: 0 };
                result.push(res[value.FECHA])
            }
            res[value.FECHA].TOTAL += value.TOTAL;
            return res;
            }, {});
            return result;
        },
        screenResize: function () {
            this.window_Width = window.innerWidth;
        }
    },
});