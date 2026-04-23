axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('checkEmpty', function (value) {
    if (!value) {
        return "-";
    }
    return value;
});

var appLeftColumn = new Vue({
    el: '#vue-left-column',
    data: {
        id_candidato: 0,
        candidato: [],
    },

    mounted: async function(){
        this.id_candidato = parseInt(global_id_candidato);
        console.log(this.id_candidato);
        await this.get_data_candidato();
    },
    methods: {        
        get_data_candidato: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/nubira/talento/candidato_by_id/?id=' + this.id_candidato);
            this.candidato = response.data.data;
        }       
    },
});

var appAnalisis = new Vue({
    el: '#view_tab_analisis',
    data: {
        candidato: []
    },
    mounted: async function(){
        await appLeftColumn.get_data_candidato();
        this.candidato = appLeftColumn.candidato;

        this.grafica_areas_interes();
    },
    methods: {
        rechazar_candidato: async function(_id, _nombre_vacante)
        {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas rechazar este candidato?",
                html: "Esta acción no se puede deshacer y al candidato con ID: <strong>" + _id + "</strong> y NOMBRE: <strong> " + _nombre_vacante + "</strong> se moverá a rechazados.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, mover a rechazados"
            }).then(async function(result)
            {
                if (result.value)
                {
                    let data = {
                        ID: _id
                    };                    


                    let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/rechazar/?ID='+_id, data);
                    
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
        
                    if (response.data.response == "success") {
                        setTimeout(() => {
                            Swal.close();
                            window.location.reload(); 
                        }, 1500);
                    }
                    th.cambiar_cantidad_registros(); 
     
                }
            });
        },

        aceptar_candidato: async function(_id, _nombre_vacante)
        {
            let th = this;

            let data = {
                ID: _id
            };                    


            let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/aceptar/?ID='+_id, data);
                    
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    
            if (response.data.response == "success") {
                setTimeout(() => {
                    Swal.close();
                    window.location.reload(); 
                }, 1500);
            }
   
        },

        baja_candidato: async function(_id, _nombre_vacante)
        {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas dar de baja este candidato?",
                html: "Esta acción no se puede deshacer y al candidato con ID: <strong>" + _id + "</strong> y NOMBRE: <strong> " + _nombre_vacante + "</strong> se moverá a dado de baja.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, dar de baja"
            }).then(async function(result)
            {
                if (result.value)
                {
                    let data = {
                        ID: _id
                    };                    


                    let response = await axios.delete(GLOBAL_APISERVER + '/private/nubira/talento/vacantes/dar_baja/?ID='+_id, data);
                    
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');

        
                    if (response.data.response == "success") {
                        setTimeout(() => {
                            Swal.close();
                            window.location.reload(); 
                        }, 1500);
                    }

                }
            });
        },        

        grafica_areas_interes: async function ()
        {

            let response = await axios.get(GLOBAL_APISERVER + `/private/nubira/talento/candidato/areas_interes/?id=${appLeftColumn.id_candidato}`);
            let areas_interes = response.data.data;

            const apexChart = "#grafica_niveles_interes";
            
            var options = {
                series: [{
                    data: areas_interes.NIVELES_INTERES
                }],
                chart: {
                    type: 'bar',
                    height: 350
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        horizontal: true,
                    }
                },
                dataLabels: {
                    enabled: true
                },
                title: {
                    text: 'Nivel de interés en diferentes áreas'
                },
                xaxis: {
                    categories: areas_interes.NOMBRES_ROLES,
                    max: 100
                },
                tooltip: {
                    enabled: true,
                    y: {
                        title: {
                            formatter: (seriesName) => "",
                        },
                        formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                            return 'Nivel de interés: ' + areas_interes.NIVELES_INTERES[dataPointIndex] + '%';
                        }
                    }
                },
                legend: {
                    show: false
                }
            };

            var chart = new ApexCharts(document.querySelector(apexChart), options);
            chart.render();
        },        
    },
});


const appModalArchivos = new Vue({
    el: '#vue-modal-agregar-documentos-candidato',
    data: {
        lista_archivos: [],
        control_numero_archivo: 0,
    },
    methods: {
        get_generic_dropzone: function (_id_control, _index) {
            let th = this;
            Dropzone.autoDiscover = false;
            return new Dropzone('#dropzone-archivo-' + _id_control, {
                url: GLOBAL_APISERVER + '/private/nubira/talento/upload_archivos/' + global_id_candidato + '/',
                paramName: 'myFile',
                autoProcessQueue: false,
                acceptedFiles: '.xlsx, .xls, .pdf, .txt, .xml, .jpg, .jpeg, .png, .gif',
                maxFiles: 1,
                headers: {
                    token: GLOBAL_TOKEN,
                    sesion: GLOBAL_SESION,
                },
                maxfilesexceeded: function (file) {
                    this.removeFile(file);
                    return toastr.error('Ya no se pueden agregar más archivos, para agregar otro archivo da clic en el botón [+ Añadir]');
                },
                success: function (file, response) {
                    const index = th.lista_archivos.findIndex((archivo) => archivo.CONTROL === _id_control);
                    th.lista_archivos[index].NOMBRE_REPOSITORIO = response.filename;
                },
            });
        },
        agregar_archivo() {
            let index = this.lista_archivos.length;
            this.lista_archivos.push({ IDENTIFICADOR: '', NOMBRE_REPOSITORIO: '', ID: '', CONTROL: this.control_numero_archivo++ });
            
            this.$nextTick(() => {
                this.lista_archivos[index].DROPZONE = this.get_generic_dropzone(this.lista_archivos[index].CONTROL, index);
            });
        },
        limpiar_dropzone: function(_index) {
            this.lista_archivos[_index].DROPZONE.removeAllFiles();
        },
        quitar_archivo: function(_index) {
            this.$nextTick(() => {
                delete this.lista_archivos[_index].DROPZONE; 
                this.$forceUpdate();
                this.lista_archivos.splice(_index, 1);
            });
        },
        async subir_documentos() {
            for (const archivo of this.lista_archivos) {
                const instancia_dropzone = Dropzone.forElement('#dropzone-archivo-' + archivo.CONTROL);
                
                if (instancia_dropzone) {
                    try {
                        await new Promise((resolve, reject) => {
                            instancia_dropzone.on("success", (file, response) => {
                                resolve();
                            });
                            instancia_dropzone.on("error", (file, error) => {
                                reject(new Error(error.message));
                            });
                            instancia_dropzone.processQueue();
                        });
                    } catch (error) {
                        console.log(error);
                        global_crear_swalfire_sin_accion('¡Error inesperado!', `${error.message}<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>`, 'error', 'OK');
                    }
                }
            }
            this.lista_archivos = [];
            $('#vue-modal-agregar-documentos-candidato').modal('hide');
        }
    },
});