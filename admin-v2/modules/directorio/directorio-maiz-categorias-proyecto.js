axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoProyecto: true,
        proyecto: {},
        website_link_proyecto: "",
        categorias: []
    },
    mounted:function() {
        if(id) {
            this.vistaNuevoProyecto = false;
            this.proyecto.ID = id;
            this.obtener_proyecto();
        }
    },
    methods: {
        obtener_proyecto: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto/?proyecto=' + this.proyecto.ID)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { NOMBRE_PROYECTO, PERMALINK } = response.data.data;
                    this.proyecto.NOMBRE_PROYECTO = NOMBRE_PROYECTO
                    this.proyecto.PERMALINK = PERMALINK
                    this.obtener_website();
                    this.generar_arreglo_categorias_subcategirias();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_website: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/website/sitio/')
                .then(response => {
                    if(response.data.response === "error") return;
                    let link = (response.data.data.LINK_ARTICULO + this.proyecto.PERMALINK).replace("articulo", "directoriodelmaiz");
                    this.website_link_proyecto = link;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        generar_arreglo_categorias_subcategirias: async function() {
            let response_categorias = await axios.get(GLOBAL_APISERVER + '/private/directorio-maiz/categorias/subcategorias/');
            let { data: categorias = [] } = response_categorias.data;
            let response_cat_by_proyecto = await axios.get(GLOBAL_APISERVER + '/private/directorio-maiz/categorias_byproyecto/?proyecto=' + this.proyecto.ID);
            let { data: categorias_by_proyecto = [] } = response_cat_by_proyecto.data;
            for (const categoria_by_proyecto of categorias_by_proyecto) {
                if(categoria_by_proyecto.ID_CATEGORIA_N1 && categoria_by_proyecto.ID_CATEGORIA_N2) {
                    let index = categorias.findIndex((categoria) => categoria.ID_CATEGORIA === categoria_by_proyecto.ID_CATEGORIA_N1);
                    if(index >= 0) {
                        let subcategorias = categorias[index].SUBCATEGORIAS;
                        let index_s = subcategorias.findIndex((subcategoria) => subcategoria.ID_SUBCATEGORIA === categoria_by_proyecto.ID_CATEGORIA_N2);
                        if(index_s >= 0) categorias[index].SUBCATEGORIAS[index_s].CHECKED = true;
                    }
                }else if(categoria_by_proyecto.ID_CATEGORIA_N1) {
                    let index = categorias.findIndex((categoria) => categoria.ID_CATEGORIA === categoria_by_proyecto.ID_CATEGORIA_N1);
                    if(index >= 0) categorias[index].CHECKED = true;
                }
            }
            this.categorias = categorias;
        },
        switch_categoria: async function(_checked, _id_categoria) {
            KTApp.blockPage({
              overlayColor: '#000000',
              state: 'warning', // a bootstrap color
              size: 'lg' //available custom sizes: sm|lg
            });
            let data_categoria = {
                ID_CATEGORIA_N1: _id_categoria,
                ID_PROYECTO: this.proyecto.ID,
            }
            if(!_checked) {
                let res_insert_categoria = await axios.post(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto-categoria/', data_categoria);
                if(res_insert_categoria.data.response === "success") {
                    toastr.success("Registro insertado correctamente")
                }
                else {
                    toastr.error(res_insert_categoria.data.message);
                }
            }
            else {
                let res_delete_categoria = await axios.delete(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto-categoria/', { data: data_categoria });
                if(res_delete_categoria.data.response === "success") {
                    toastr.success("Correcto");
                }else {
                    toastr.error(res_delete_categoria.data.message);
                }
            }
            this.generar_arreglo_categorias_subcategirias();
            KTApp.unblockPage();
        },
        switch_subcategoria: async function(_checked, _id_categoria, _id_subcategoria) {
            KTApp.blockPage({
              overlayColor: '#000000',
              state: 'warning', // a bootstrap color
              size: 'lg' //available custom sizes: sm|lg
            });
            let data_subcategoria = {
                ID_CATEGORIA_N1: _id_categoria,
                ID_PROYECTO: this.proyecto.ID,
                ID_CATEGORIA_N2: _id_subcategoria
            }
            if(!_checked) {
                let res_insert_categoria = await axios.post(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto-categoria-subcategoria/', data_subcategoria);
                if(res_insert_categoria.data.response === "success") {
                    toastr.success("Registro insertado correctamente")
                }
                else {
                    toastr.error(res_insert_categoria.data.message);
                }
            }
            else {
                let res_delete_categoria = await axios.delete(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto-categoria-subcategoria/', { data: data_subcategoria });
                console.log(res_delete_categoria)
                if(res_delete_categoria.data.response === "success") {
                    toastr.success("Correcto");
                }else {
                    toastr.error(res_delete_categoria.data.message);
                }
            }
            this.generar_arreglo_categorias_subcategirias();
            KTApp.unblockPage();
        }
    },
});
