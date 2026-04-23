axios.defaults.headers.common['token'] = global_token; // for all requests

const filtrarBusqueda = new Vue({
    el: "#vue-content",
    data: {
        propiedadesf: '',
        propiedades_filtradas: [],
        searchText: searchText,
        propertyType: [{name:"Casa", id:"Casa"}, {name:"Departamento", id:"Departamento"}, {name:"Edificio", id:"Edificio"}, {name:"Terreno", id:"Terreno"},{name:"Oficina", id:"Oficina"}, {name:"Local", id:"Local"}, {name:"Nave Industrial", id:"Nave-Industrial"}, {name:"Bodega Industrial", id:"Bodega-Industrial"}],
        propertyStatus: [{status:"Renta"}, {status:"Venta"}],
        habitaciones: [1,2,3,4,5,6,7,8],
        banios: [1,2,3,4,5,6,7,8],
        selectedPropertyType: selectedPropertyType,
        selectedStatus: selectedStatus,
        selectedHabitaciones: selectedHabitaciones,
        selectedBaniosNumber: selectedBaniosNumber,
        selectedMunicipio: "",
        selectedEspacios: "",
        min_price: min_price,
        max_price: max_price,
        min_size: min_size,
        max_size: max_size,
        min_size_cons: min_size_cons,
        max_size_cons: max_size_cons,
        orden: '',
        message: "Holi desde vuejs"
    },
    mounted: function () {
        this.propiedades_filtradas = this.propiedades;
        this.init();
        //console.log('Funcionando...');
        $('#banio-'+selectedBaniosNumber).addClass("selected");
        $('#cuartos-'+selectedHabitaciones).addClass("selected");
        $('#status-'+selectedStatus).addClass("selected");
        $('#propi-'+selectedPropertyType.replace(" ", "-")).addClass("selected");
    },
    methods: {
        init: function () {
            // console.log(this.message);
            console.log(global_apiserver)
        },
        filter(){
            this.propiedades_filtradas = this.propiedades.filter(propiedades =>{
                return(
                    propiedadesf.PRECIO_FLOAT.reverse()
                )
            })
        },
        buscar: function () {
            this.selectedPropertyType = (this.$el.querySelector(".type > li.selected") == null) ? "" : this.$el.querySelector(".type > li.selected").textContent.trim();
            this.selectedStatus = (this.$el.querySelector(".status > li.selected") == null) ? "" : this.$el.querySelector(".status > li.selected").textContent.trim();
            this.selectedHabitaciones = (this.$el.querySelector(".hab > li.selected") == null) ? "" : this.$el.querySelector(".hab > li.selected").textContent.trim();
            this.selectedBaniosNumber = (this.$el.querySelector(".banio > li.selected") == null) ? "" : this.$el.querySelector(".banio > li.selected").textContent.trim();



            console.log("SEARCH: ",this.searchText);
            console.log("TYPE ",this.selectedPropertyType);
            console.log("STATUS ",this.selectedStatus);
            console.log("BANIOS ",this.selectedBaniosNumber);
            console.log("HABITACIONES: ",this.selectedHabitaciones);
            console.log("MIN_PRICE: ", this.min_price);
            console.log("MAX_PRICE: ", this.max_price);
            console.log("MIN_SIZE: ", this.min_size);
            console.log("MAX_SIZE: ", this.max_size);
            console.log(`./listado-list?pagina=1&b=${this.searchText}&c=${this.selectedStatus}&s=${this.selectedPropertyType}&h=${this.selectedHabitaciones}&w=${this.selectedBaniosNumber}&p1=${this.min_price}&p2=${this.max_price}&t1=${this.min_size}&t2=${this.max_size}&m=${this.selectedMunicipio}&e=${this.selectedEspacios}&order=`);
            let params = { b: this.searchText }
            console.log(params);


            // let newParams = new URLSearchParams(window.location.search.substring(1));
            //Get params: newParams.get('paramName');

            location.href = `./listado-list?pagina=1&b=${this.searchText}&c=${this.selectedStatus}&s=${this.selectedPropertyType}&h=${this.selectedHabitaciones}&w=${this.selectedBaniosNumber}&p1=${this.min_price}&p2=${this.max_price}&t1=${this.min_size}&t2=${this.max_size}&s1=${this.min_size_cons}&s2=${this.max_size_cons}&m=${this.selectedMunicipio}&e=${this.selectedEspacios}&order=`;
        },
        ordenar: function(){
            console.log('click')
        }

    }
})
const ordenarBusqueda = new Vue({
    el: "#vue-content-order",
    data: {

       
    },
    mounted: function () {
        //console.log('Ordenar')
        
    },
    methods: {
        ordenar: function(opcion){
            console.log(opcion)
            let queryString = window.location.search;
            let urlParams = new URLSearchParams(queryString);
            
            let busqueda = urlParams.get('b')
            urlParams.get('b') == null ? busqueda = ''  :  busqueda = urlParams.get('b')
            console.log(busqueda);
            let categoria = urlParams.get('c')
            urlParams.get('c') == null ? categoria = ''  :  categoria = urlParams.get('c')
            console.log(categoria);
            let instancia = urlParams.get('s')
            urlParams.get('s') == null ? instancia = ''  : instancia = urlParams.get('s')
            console.log(instancia);
            let nhabitaciones = urlParams.get('h')
            urlParams.get('h') == null ? nhabitaciones = ''  :  nhabitaciones = urlParams.get('h')
            console.log(nhabitaciones);
            let nbanios = urlParams.get('w')
            urlParams.get('w') == null ? nbanios = ''  : nbanios = urlParams.get('w')
            console.log(nbanios);
            let pmenor = urlParams.get('p1')
            urlParams.get('p1') == null ? pmenor = ''  :  pmenor = urlParams.get('p1')
            console.log(pmenor);
            let pmayor = urlParams.get('p2')
            urlParams.get('p2') == null ? pmayor = ''  :  pmayor = urlParams.get('p2')
            console.log(pmayor);
            let tmenor = urlParams.get('t1')
            urlParams.get('t1') == null ? tmenor = ''  :  tmenor = urlParams.get('t1')
            console.log(tmenor);
            let tmayor = urlParams.get('t2')
            urlParams.get('t2') == null ? tmayor = ''  :  tmayor = urlParams.get('t2')
            console.log(tmayor);
            let smenor = urlParams.get('s1')
            urlParams.get('s1') == null ? smenor = ''  :  smenor = urlParams.get('s1')
            let smayor = urlParams.get('s2')
            urlParams.get('s2') == null ? smayor = ''  :  smayor = urlParams.get('s2')
            let municipio = urlParams.get('m')
            urlParams.get('m') == null ? municipio = ''  :  municipio = urlParams.get('m')
            console.log(municipio);
            let espacios = urlParams.get('e')
            urlParams.get('e') == null ? espacios = ''  :  espacios = urlParams.get('e')
            console.log(espacios);
            
            location.href = `./listado-list?pagina=1&b=${busqueda}&c=${categoria}&s=${instancia}&h=${nhabitaciones}&w=${nbanios}&p1=${pmenor}&p2=${ pmayor}&t1=${tmenor}&t2=${tmayor}&s1=${smenor}&s2=${smayor}&m=${municipio}&e=${espacios}&order=${opcion}`;
        }
    }
})


document.getElementById('submit').addEventListener('submit', (ev) => {
    ev.preventDefault();

})