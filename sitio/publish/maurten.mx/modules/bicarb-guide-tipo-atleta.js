axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({

    el: '#bicarb-guide-tipo-atleta',

    data: function() {
        return {
            tipo_atleta: null
        };
    },

    methods:{
        seleccion_tipo_atleta: function() {
            if(!this.tipo_atleta) {
                    swal.fire({
                        title: "Error",
                        text: "Por favor, selecciona un tipo de deportista.",
                        icon: "error",
                        button: "Aceptar",
                    });
                    return;
            } 
            if(this.tipo_atleta === 'individual')
            {
                window.location.href = ref_rel  + 'bicarb-guide-atleta-peso';
            } else if(this.tipo_atleta === 'team')
            {
                window.location.href = ref_rel + 'bicarb-guide-disciplinas';
            }
        }
    }
        
});
