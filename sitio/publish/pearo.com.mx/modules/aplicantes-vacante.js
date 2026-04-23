axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        id_vacante:null,
        global_reposerver: "",
        filtro: '',
        vacante: '',
        desc_vacante : '',
        documentos: [],
    },
    mounted: function(){
        let th = this;
        if(id_vacante){
            this.id_vacante=id_vacante;
            this.obtenerAplicantes();
            this.obtenerVacante();
        }       
        th.global_reposerver= global_reposerver + '/public';
    },
    methods: {
        obtenerAplicantes:function(){
            let th = this;
            axios
                .get( global_apiserver + "/public/pearo/aplicantes/vacante/?id_vacante="+id_vacante)
                .then(response => {
                    if(response.data.response === "error"){ toastr.error(response.data.message); } 
                    console.log(response.data);
                    th.documentos = response.data.documentos;
                }).catch(error => {
                    console.log(error);
                });
        },
        obtenerVacante:function(){
            let th = this;
            axios
                .get( global_apiserver + "/public/pearo/obtener_vacante/id/?id_vacante="+id_vacante)
                .then(response => {
                    if(response.data.response === "error"){ toastr.error(response.data.message); } 
                    console.log(response.data);
                    
                    th.vacante = response.data[0].TITULO;
                    th.desc_vacante = response.data[0].DESCRIPCION;
                }).catch(error => {
                    console.log(error);
                });
        },
        filtrar: async function(){
            location.href = `./aplicantes-vacante&id_vacante=${id_vacante}&filtro=${this.filtro}`;
        },
        filtrar2: async function(){
            location.href = `./aplicantes-vacante&id_vacante=${id_vacante}&filtro2=${this.filtro}`;
        },
        verArchivo: async function(archivo, num){
            var link = document.createElement('a');
            var doc = this.documentos[archivo][num].ARCHIVO
            link.href = `${global_public_repo}/`+doc;
            link.click();
        }
    },   
});
const comparer = (idx, asc) => (a, b) => ((v1, v2) => 
    v1 !== '' && v2 !== '' && !isNaN(v1) && !isNaN(v2) ? v1 - v2 : v1.toString().localeCompare(v2)
    )(getCellValue(asc ? a : b, idx), getCellValue(asc ? b : a, idx));

document.querySelectorAll('th').forEach(th => th.addEventListener('click', (() => {
    const table = th.closest('table');
    const tbody = table.querySelector('tbody');
    Array.from(tbody.querySelectorAll('tr'))
      .sort(comparer(Array.from(th.parentNode.children).indexOf(th), this.asc = !this.asc))
      .forEach(tr => tbody.appendChild(tr) );
})));
const getCellValue = (tr, idx) => tr.children[idx].innerText || tr.children[idx].textContent;