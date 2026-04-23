axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appResp = new Vue({
    el: '#vue-content',
    data: {
        respuestas: []
    },
    mounted: function(){
        this.getRespuestas();
    },
    methods: {
        async getRespuestas(){
            const resPreguntas = await axios.get(GLOBAL_APISERVER + "/private/webinars/webinars/getAnswers");
            let arrayResp = [];
            for(var i = 0; i < resPreguntas.data.data.length; i++){
                arrayResp.push({fecha: resPreguntas.data.data[i].FECHA_ACTUALIZACION});
                var resp = resPreguntas.data.data[i].RESPUESTAS.split('@');
                for(var j = 0; j < resp.length; j++){
                    arrayResp.push({pregunta: "Pregunta "+[j+1]+": ", resp:resp[j]});
                }
            }
            this.respuestas = arrayResp;
        }
    }
});