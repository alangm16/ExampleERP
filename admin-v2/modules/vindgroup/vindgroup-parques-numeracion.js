axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        nombre: "",
        etiquetas: "",
        aeros_max: 0,
    },
    mounted: async function() {
        this.id = id; 
        var tag_control = document.querySelector('#input_etiquetas');
        this.etiquetas = new Tagify(tag_control);

        await this.obtener_parque();
    },
    methods: {
        obtener_parque: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/parque/?id='+this.id
                )
            .then(response => {
                let parque = response.data.data[0];
                console.log(parque);
                this.nombre = parque.PARQUE;
                if(parque.NUMEROS_AEROGENERADORES)
                    this.etiquetas.addTags(parque.NUMEROS_AEROGENERADORES.split(","));
                if(parque.AEROGENERADORES)
                    this.aeros_max = parseInt(parque.AEROGENERADORES);
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        restantes: function() {
            return this.aeros_max - this.etiquetas.value.length;
        },
        restantesClase: function() {
            const num = this.restantes();
            if(num < 0) return 'text-danger';
            else if(num == 0) return 'text-warning';
            else return '';
        },
        restantesTexto: function() {
            const num = this.restantes();
            if(num < 0) return 'Número de aerogeneradores máximo excedido';
            else if(num == 1) return 'Queda 1 aerogenerador';
            else return `Quedan ${num} aerogeneradores`;
        },
        editar_parque:async function(opcion) {
            if(this.restantes() < 0){
                Swal.fire("¡Atención!", "El número de aerogeneradores indicados sobrepasa el número máximo de aerogeneradores del parque.", "error");
                return;
            }
            let th = this;
            let post_data = {
                ID: this.id,
                NUMEROS_AEROGENERADORES: this.etiquetas.value.map(function(elem){return elem.value;}).join(","),        
            }
            //console.log(post_data);
            await axios.put(GLOBAL_APISERVER + '/private/vindgroup/parque/numeracion/', post_data).
            then(function(response) {
                if (response.data.response == "success") {
                    th.errors_inputs = [];
                    Swal.fire("¡Excelente!", "Parque actualizado", "success");
                    th.opciones(opcion);
                }
                else if (response.data.response === 'warning') {
                    const {message, errors} = response.data;
                    th.errors_inputs = errors;

                    toastr.warning(`${message}`);
                }
                else{
                    toastr.error(response.data.message);
                }
            })
            .catch(function(error){
                console.log(error);
            });
        },
        opciones(opcion){
            //Actualizar y Seguir
            if(opcion === 1) { return this.obtener_parque(); }
            
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=vindgroup-editar-parque&menu=vindgroup-parques"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=vindgroup-parques&menu=vindgroup-parques"; }  
        },
    },
});