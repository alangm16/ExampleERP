axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {
        background: {},    
        table: "",    
        id: null,          
    },
    mounted: function() { // init
        let th = this;        
        this.id = id;        
        this.obtener_background();            
        this.carga_background_notas(); 
        this.cambiarNombreTitulo();       
    },
    methods: {                
        obtener_background:function() {
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/pearo/background_check_id/?id=' + this.id )
            .then(response => {                
                this.background = response.data;                              
            }).catch(error => {
                 console.log(error);
            });
        },    
        carga_background_notas: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/background_check_notas/?id=' + this.id )
                .then(response => {                    
                    let background_checks = response.data.data;
                    th.background_checks = background_checks;    
                    console.log(th.background_checks);                    
                
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },                                        
    }
});