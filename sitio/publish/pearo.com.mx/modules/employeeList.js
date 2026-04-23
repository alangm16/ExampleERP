axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        empleado:{},
        imagen: null,
        id_empleado:null,
        global_reposerver: "",
        id_empresa: "",
        empresa: "",
        filtro: '',
        servicios: []
    },
    mounted: function(){
        let th = this;
        if(id_empleado){
            this.id_empleado=id_empleado;
            this.obtenerEmpleado();
        }
        th.global_reposerver= global_reposerver + '/public';
        if(id_empresa){
            this.id_empresa=id_empresa;
        }
        this.obtenerEmpresa();
    },
    methods: {
        obtenerEmpleado:function(){
            let th = this;
            axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    th.empleado = response.data.data[0];
                    th.imagen = th.empleado.FOTO;                    
                    if(th.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${global_reposerver}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }
                    th.status = parseInt(th.empleado.STATUS);
                }).catch(error => {
                    console.log(error);
                });
        },
        obtenerEmpresa: function(){
            axios
                .get( global_apiserver + "/public/pearo/empresa_empleado/?id="+id_empleado)
                .then(response => {
                    let nombre_empresa = response.data.data[0];
                    this.empresa = nombre_empresa.NOMBRE;
                    this.id_empresa = nombre_empresa.ID;
                    this.obtenerServicios();
                }).catch(error => {
                    console.log(error);
                });
        },
        obtenerServicios: async function(){
            await axios.get( global_apiserver + "/public/pearo/obtener_servicios_empresa/?id_empresa="+this.id_empresa)
            .then(response => {
                this.servicios = response.data.data;
            }).catch(error => {
                console.log(error);
            })
        },
        filtrar: async function(){
            location.href = `./employeeList&id_empleado=${id_empleado}&id_empresa=${id_empresa}&filtro=${this.filtro}`;
        },
        filtrar2: async function(){
            location.href = `./employeeList&id_empleado=${id_empleado}&id_empresa=${id_empresa}&filtro2=${this.filtro}`;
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

