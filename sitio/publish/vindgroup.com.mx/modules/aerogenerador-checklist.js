axios.defaults.headers.common['token'] = global_token;
const app = new Vue({
    el: '#vue-content',
    data: {
        check_list_data: {},
        datos_proyecto: {},
        datos_wtg: {},
        repo: global_reposerver + '/public/',
        id_aerogenerador: '',
        reporte: '',
        nO_OK: '',
    },
    async mounted(){
        const queryString = window.location.search;
        const urlParams = new URLSearchParams( queryString )
        this.id_aerogenerador = urlParams.get( 'id' );
        const idProyecto = urlParams.get( 'proyecto' );
        this.nO_OK = urlParams.get( 'estado' );
        await this.obtener_checklist( this.id_aerogenerador );
        await this.obtener_proyecto( idProyecto );
        await this.obtener_wtg( this.id_aerogenerador );
    },
    methods:{
        async obtener_checklist( id , filtro = 'todos' ) {
            const respuesta = await axios
            .get( `${ global_apiserver }/public/vindgroup/checklist_wtg_with_filters/?wtg=${ id }&filtro=${ filtro }`)
            .then(( { data:{ data } }) => data ).catch( console.log );
            respuesta.forEach( evidencia => {
                const fotos = [];
                const videos = [];
                evidencia.EVIDENCIAS.forEach( formato => {
                    if( formato.EVIDENCIA.includes('mp4') ){
                        formato.TIPO = "video";
                        videos.push( {EVIDENCIA: formato.EVIDENCIA} );
                    } else {
                        formato.TIPO = "foto";
                        fotos.push( {EVIDENCIA: formato.EVIDENCIA} );
                    }
                });
                evidencia.FOTOS = fotos;
                evidencia.VIDEOS = videos;
            });
            // ACTIVIDADES CON EVIDENCIA
            if( filtro === 'evidencia'){
                respuesta = respuesta.filter( element => element["EVIDENCIAS"].length > 0 );
            }
            this.check_list_data = respuesta.filter( ({ RESPUESTA }) => RESPUESTA === "No Ok");
            // this.check_list_data =  respuesta;
        },
        async obtener_proyecto( id ){
            this.datos_proyecto = await axios
            .get( `${ global_apiserver }/public/vindgroup/proyecto_to_checkL/?id=${ id }` )
            .then( ( { data:{ LOGO },data:{ data } } ) => ( { ...data[0], LOGO } ) ).catch( console.log );
        },
        async obtener_wtg( id_aerogenerador ) {
            this.datos_wtg = await axios
            .get( `${ global_apiserver }/public/vindgroup/wtg/?id=${ id_aerogenerador }` )
            .then( ( {data: { data }} ) => data[0] ).catch( console.log );
        },
        modal_reporte: function() {
        //     let th = this;
            this.reporte = "";
            //console.log(this.actividades_reporte);
          //  if(th.actividades_reporte == 0) return toastr.error("Sin actividades") 
            let reporte = /* html */`
            <div class="reporte-semanal">
            <div class="page">            
            <table class="tabla-checklist">
                <tr class="cabecera">
                    <th class="logo"><img class="" src="${this.datos_proyecto.LOGO}"></th>
                    <th colspan="3" class="titulo-checklist">TABLA DE INFORMACIÓN</th>
                </tr>
                <tr class="filas">
                    <td>Cliente:</td>
                    <td>${this.datos_proyecto.CLIENTE}</td>
                    <td>Empresa que realiza el servicio:</td>
                    <td>${this.datos_proyecto.CONTRATISTA}</td>
                </tr>
                <tr class="filas">
                    <td>Categoría del servicio:</td>
                    <td>${this.datos_proyecto.CATEGORIA}</td>
                    <td>Tipo de servicio:</td>
                    <td>${this.datos_proyecto.SERVICIO}</td>
                </tr>
                <tr class="filas">
                    <td>Descripción:</td>
                    <td></td>
                    <td>Fabricante/Metodo:</td>
                    <td>${this.datos_wtg.FABRICANTE}</td>
                </tr>
                <tr class="filas">
                    <td>Modelo:</td>
                    <td>${this.datos_wtg.NOMBRE}</td>
                    <td>Parque Eólico:</td>
                    <td>${this.datos_proyecto.PARQUE}</td>
                </tr>
                <tr class="filas">
                    <td>Identificación de aerogenerador:</td>
                    <td>${this.datos_wtg.ID}</td>
                    <td>Modelo de Aerogenerador/Capacidad(MV)</td>
                    <td>${this.datos_wtg.NOMBRE}</td>
                </tr>
                <tr class="filas">
                    <td>Técnico acreditado:</td>
                    <td>${this.datos_proyecto.ENCARGADO_NOMBRE}</td>
                    <td>Altura de la torre:</td>
                    <td></td>
                </tr>
            </table>
            <table class="tabla-checklist-resumen">
            <tr>
                <th colspan="5" class="titulo-checklist">RESUMEN DE TRABAJOS REALIZADOS</th>
            </tr>
            <tr>
                <th colspan="5" class="titulo-checklist color-blue">${this.datos_proyecto.SERVICIO}</th>
            </tr>
                
            `;            
            var indiceCheck = 1;
            //Obtener las categorias
            let categorias = [];
            this.check_list_data.forEach(pregunta => {
                if (!categorias.find(elem => elem == pregunta.CATEGORIA)) {
                    categorias.push(pregunta.CATEGORIA);
                }
            });
            // Agrerar las preguntas a cada categoria y agregar un indice por pregunta
            let preguntasPorCategoria = [];
            categorias.forEach(categoria => {
                let preguntas = [];
                let indice = 0;
                this.check_list_data.forEach(pregunta => {
                    if (pregunta.CATEGORIA == categoria) {
                        indice++;
                        pregunta.indice = indice;
                        preguntas.push(pregunta);
                    }
                });
                preguntasPorCategoria.push({
                    categoria: categoria,
                    preguntas: preguntas

                });
            });
            // console.log(preguntasPorCategoria);

            preguntasPorCategoria.forEach(preguntas => {
                //agregar categorias
                reporte += `
                <tr class="etiquetas-resumen">
                    <td colspan="2">${preguntas.categoria}</td>
                    <td>Estado</td>
                    <td>DEFECTOS O COMENTARIOS</td>
                    <td>Evidencia</td>
                </tr>
                `;
                preguntas.preguntas.forEach(pregunta => {
                const tipoVideos = ['mp4','3gp','mkv','avi','m4v', 'webm'];
                let esVideo = false;
                let evidencia = null;
                let evidenciaEl;
                let evidenciaUrl;
                let i = 0;
                while(evidencia = pregunta.EVIDENCIAS[i]){
                    const ext = pregunta.EVIDENCIAS[i].EVIDENCIA.split(".")[1];
                    evidenciaUrl = pregunta.EVIDENCIAS[i].EVIDENCIA;
                    if(ext && tipoVideos.find( elem => elem == ext.toLowerCase().trim() ) ) {
                        esVideo = true;
                        i++;
                    } else {
                        esVideo = false;
                        break;
                    }
                }

                if(esVideo) {
                    evidenciaEl = `<td  class="evidencia-checklits"><object data="./assets/media/svg/icons/Media/Movie-Lane2.svg" width="100" height="100"> </object></td>`;
                } else if(evidencia) {
                    evidenciaEl = `<td class="img"><img class="evidencia-checklits" src="${global_reposerver}/public/${evidenciaUrl}"></td>`;
                } else {
                    evidenciaEl = "<td></td>";
                }
                let pregunta_vnd = "";
                if (pregunta.APROBADA_VND == 1) pregunta_vnd = "OK";
                else if (pregunta.APROBADA_VND == 2) pregunta_vnd = "NO OK";
                else if (pregunta.APROBADA_VND == 0) pregunta_vnd = "NO OK";
                else if (pregunta.APROBADA_VND == null) pregunta_vnd = "N/A";
                if (pregunta.COMENTARIOS == null) pregunta.COMENTARIOS = "";
        
                reporte += /* html */`
                <tr class="filas-resumen">
                    <td>${indiceCheck}</td>
                    <td>${pregunta.pregunta}</td>
                    <td>${pregunta_vnd}</td>
                    <td>${pregunta.COMENTARIOS}</td>
                    ${evidenciaEl}
                </tr>
                `;
                indiceCheck=indiceCheck+1;
                });
                });
                
            reporte += /* html */`</tr>
            </table>
            </div>
            </div>`;



            this.reporte=reporte;
            $("#modal-imprimir").modal("show");
        },
        print_comprobante: function () {
            $('#reporte').printThis({
                debug : false,
                importCSS: false,
                importStyle: true,
                style: '@page { size: Letter ; }',
                base: true,
            });
        },
    },
});