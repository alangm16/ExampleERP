axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        alumno_info: [],
        curso: "Educación Emocional MATEA",
        global_repo: "",
        id: 0
    },
    mounted: function () {
        let th = this;
        this.get_info_entregas_alumno();
    },
    methods: {
        get_info_entregas_alumno: async function () {
            let curso = await axios.get(GLOBAL_APISERVER + '/private/cursos/curso/by_name/?nombre=' + this.curso)
            if (curso.data.response == "success") {
                let alumno_informacion = await axios.get(GLOBAL_APISERVER + '/private/elearning/progreso_curso_by_alumno/?ID_ALUMNO=' + id_alumno + '&ID_CURSO=' + curso.data.data.ID)
                // console.log(alumno_informacion)
                this.alumno_info = alumno_informacion.data
                var options_entregas_chart = {
                    series: [this.alumno_info.total_clases_vistas, this.alumno_info.total_clases - this.alumno_info.total_clases_vistas],
                    chart: {
                        customScale: 0.2,
                        type: 'pie',
                    },
                    labels: ['Entregadas', 'No entregadas'],

                };

                var entregas_chart = new ApexCharts(document.querySelector("#entregas-chart"), options_entregas_chart);
                entregas_chart.render();


                var options_modulos_chart = {
                    series: [this.alumno_info.total_modulos_vistos, this.alumno_info.total_modulos - this.alumno_info.total_modulos_vistos],
                    chart: {
                        customScale: 0.2,
                        type: 'pie',
                    },
                    labels: ['Módulos completados', 'Módulos pendientes'],

                };

                var modulos_chart = new ApexCharts(document.querySelector("#modulos-chart"), options_modulos_chart);
                modulos_chart.render();


            } else {
                this.throwAlert("error", "Error", "Error al conseguir la información, avisa al administrador")
            }
        },
        throwAlert: function (type, title, text) {
            Swal.fire({
                icon: type,
                title: title,
                html: text
            });
        },
    },
});