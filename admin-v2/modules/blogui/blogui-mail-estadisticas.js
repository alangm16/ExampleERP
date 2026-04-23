axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: '#vue-estadisticas',
    data: {
        userId: null,
        estadisticas: [],
        recomendaciones: []
    },
    mounted: function() {
        const urlParams = new URLSearchParams(window.location.search);
        const id = urlParams.get('id');
        
        if (id) {
            this.userId = id;
            this.buscarDatos();
        } else {
            document.getElementById('contenedor-estadisticas').innerHTML = '<p class="text-center text-danger">Error: No se proporcionó un ID de usuario.</p>';
            document.getElementById('contenedor-recomendaciones').innerHTML = '';
        }
    },
    methods: {
        buscarDatos: function() {
            let th = this;
            const apiUrl = `${GLOBAL_APISERVER}/private/custom-blogui/usuario/${th.userId}/estadisticas/`;

            console.log("Llamando a la API:", apiUrl);

            axios.get(apiUrl)
                .then(response => {
                    console.log("Respuesta de la API:", response.data);
                    if (response.data) {
                        th.estadisticas = response.data.estadisticas || [];
                        th.recomendaciones = response.data.recomendaciones || [];
                        
                        th.renderizarEstadisticas();
                        th.renderizarRecomendaciones();
                    }
                })
                .catch(function (error) {
                    console.error("Error al obtener los datos:", error);
                    document.getElementById('contenedor-estadisticas').innerHTML = '<p class="text-center text-danger">Ocurrió un error al cargar las estadísticas.</p>';
                });
        },
        
        renderizarEstadisticas: function() {
            const container = document.getElementById('contenedor-estadisticas');
            if (this.estadisticas.length === 0) {
                container.innerHTML = '<p class="text-center">Este usuario aún no tiene interacciones suficientes.</p>';
                return;
            }

            let html = '';
            this.estadisticas.forEach(stat => {
                html += `
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span>${stat.nombre_categoria}</span>
                            <span>${stat.porcentaje}%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: ${stat.porcentaje}%;" aria-valuenow="${stat.porcentaje}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        },

        renderizarRecomendaciones: function() {
            const container = document.getElementById('contenedor-recomendaciones');
            if (this.recomendaciones.length === 0) {
                container.innerHTML = '<p class="text-center">No hay artículos recientes para recomendar.</p>';
                return;
            }

            let html = '<ul class="list-group list-group-flush">';
            this.recomendaciones.forEach(reco => {
                html += `
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        ${reco.TITULO}
                        <span class="badge badge-primary badge-pill">Nuevo</span>
                    </li>
                `;
            });
            html += '</ul>';
            container.innerHTML = html;
        }
    }
});

