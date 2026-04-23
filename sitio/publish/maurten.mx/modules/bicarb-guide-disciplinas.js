let app= new Vue({
    el: '#bicarb-guide-seleccion-deportes',
    data:{
        deportes_individuales: ["Ciclismo","Running - distancia corta","Running - distancia larga","Boxeo","Atletismo","Crossfit","Hyrox","Artes marciales"],
        deportes_de_equipo: ["Fútbol americano","Baloncesto","Fútbol","Hockey","Remo","Otro"],
        deportes_seleccionados:["Ciclismo","Running - distancia corta","Running - distancia larga"],
    },
    methods:{
         agregar_deporte(deporte) {
            if (!this.deportes_seleccionados.includes(deporte))
            {
                this.deportes_seleccionados.push(deporte);
            } else
            {
                this.deportes_seleccionados = this.deportes_seleccionados.filter(d => d !== deporte);
            }
            
        },
        vista_how_to(){
            window.location.href = ref_rel + 'bicarb-guide-como-usar';
        }
        
        

    }
  

});