var app = new Vue({
    el: '#bicarb-guide-seleccion-peso',
    data: {
        peso_lbs: 165,
        peso_kg: 75,
        max_peso_kg: 142,
        min_peso_kg: 44,
        intervalo_incremento:null,
        tipo_atleta: 'Principiante'
    },
    mounted() {
        this.kg_a_lb();
    },
    methods: {
    kg_a_lb() {
        this.peso_lbs = Math.floor(this.peso_kg * 2.20462262185);
    },
    
    aumentar_peso() {
        if (this.peso_kg < this.max_peso_kg)
        {
            this.peso_kg += 1;
            this.kg_a_lb();
        }
    },
    
    disminuir_peso()
    {
        if (this.peso_kg > this.min_peso_kg)
        {
            this.peso_kg -= 1;
            this.kg_a_lb();
        }
    },
    
    aumentar_presionando() {
        
        

        this.intervalo_incremento = setInterval(() => {
            if (this.peso_kg < this.max_peso_kg)
            {
                this.peso_kg += 1;
                this.kg_a_lb();
            } else
            {
                this.detener_incremento();
            }
        }, 250);
    },
    
    disminuir_presionando() {
       
        
        
        
        this.intervalo_incremento = setInterval(() => {
            if (this.peso_kg > this.min_peso_kg)
            {
                this.peso_kg -= 1;
                this.kg_a_lb();
            } else
            {
                this.detener_incremento(); // Detiene si llega al mínimo
            }
        }, 250);
    },
    
    detener_incremento()
    {
        if (this.intervalo_incremento)
        {
            clearInterval(this.intervalo_incremento);
            this.intervalo_incremento = null;
        }
    },

    bicarb_recomendado(){
        window.location.href = ref_rel + 'bicarb-guide-recomendacion?peso=' + this.peso_kg + '&tipo_atleta=' + this.tipo_atleta;
    }
}
});