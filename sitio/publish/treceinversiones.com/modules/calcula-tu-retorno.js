axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {        
        monto_invertir2: 0,
        monto_invertir: 100000,
        meses: 12,
        inversion: 15,
        total :100000.00,
    },
    mounted: async function() {
        this.monto_invertir2 = this.monto_invertir.toLocaleString('en-US');
        this.cambiar_inversion();          
    },
    methods: {
        calcular_inversion: function (){
            let monto = parseFloat(this.monto_invertir);
            this.monto_invertir2 = monto.toLocaleString('en-US');
            this.cambiar_inversion();
        },
        cambiar_inversion: function () {
            let ganancias  = (parseFloat(this.monto_invertir) * this.inversion)/100;
                this.total = (ganancias + parseFloat(this.monto_invertir)).toLocaleString('en-US');        
        },
    },
});