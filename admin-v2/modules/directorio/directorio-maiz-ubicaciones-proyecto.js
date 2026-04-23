axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        proyecto: {},
        website_link_proyecto: "",
        ubicaciones: []
    },
    mounted:function() {
        if(id) {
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
                    this.generar_arreglo_ubicaciones1_ubicaciones2();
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
        generar_arreglo_ubicaciones1_ubicaciones2: async function() {
            let response_ubicaciones = await axios.get(GLOBAL_APISERVER + '/private/directorio-maiz/ubicaciones_n1/ubicaciones_n2/');
            let { data: ubicaciones = [] } = response_ubicaciones.data;
            let response_ubi_by_proyecto = await axios.get(GLOBAL_APISERVER + '/private/directorio-maiz/ubicaciones_byproyecto/?proyecto=' + this.proyecto.ID);
            let { data: ubicaciones_by_proyecto = [] } = response_ubi_by_proyecto.data;

            for (const ubicacion_by_proyecto of ubicaciones_by_proyecto) {
                if(ubicacion_by_proyecto.ID_UBICACION_N1 && ubicacion_by_proyecto.ID_UBICACION_N2) {
                    let index = ubicaciones.findIndex((ubicacion) => ubicacion.ID_UBICACION_N1 === ubicacion_by_proyecto.ID_UBICACION_N1);
                    if(index >= 0) {
                        let ubicaciones_n2 = ubicaciones[index].UBICACIONES_N2;
                        let index_u2 = ubicaciones_n2.findIndex((ubicaciones_n2) => ubicaciones_n2.ID_UBICACION_N2 === ubicacion_by_proyecto.ID_UBICACION_N2);
                        if(index_u2 >= 0) ubicaciones[index].UBICACIONES_N2[index_u2].CHECKED = true;
                    }
                }else if(ubicacion_by_proyecto.ID_UBICACION_N1) {
                    let index = ubicaciones.findIndex((ubicacion) => ubicacion.ID_UBICACION_N1 === ubicacion_by_proyecto.ID_UBICACION_N1);
                    if(index >= 0) ubicaciones[index].CHECKED = true;
                }
            }
            this.ubicaciones = ubicaciones;
        },
        switch_ubicacion_n1: async function(_checked, _id_ubicacion_n1) {
            KTApp.blockPage({
              overlayColor: '#000000',
              state: 'warning', // a bootstrap color
              size: 'lg' //available custom sizes: sm|lg
            });
            let data_ubicacion_n1 = {
                ID_UBICACION_N1: _id_ubicacion_n1,
                ID_PROYECTO: this.proyecto.ID,
            }
            if(!_checked) {
                let res_insert_ubicacion_n1 = await axios.post(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto-ubicacion-n1/', data_ubicacion_n1);
                if(res_insert_ubicacion_n1.data.response === "success") {
                    toastr.success("Registro insertado correctamente")
                }
                else {
                    toastr.error(res_insert_ubicacion_n1.data.message);
                }
            }
            else {
                let res_delete_ubicacion_n1 = await axios.delete(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto-ubicacion-n1/', { data: data_ubicacion_n1 });
                if(res_delete_ubicacion_n1.data.response === "success") {
                    toastr.success("Correcto");
                }else {
                    toastr.error(res_delete_ubicacion_n1.data.message);
                }
            }
            this.generar_arreglo_ubicaciones1_ubicaciones2();
            KTApp.unblockPage();
        },
        switch_ubicacion_n2: async function(_checked, _id_ubicacion_n1, _id_ubicacion_n2) {
            KTApp.blockPage({
              overlayColor: '#000000',
              state: 'warning', // a bootstrap color
              size: 'lg' //available custom sizes: sm|lg
            });
            let data_ubicacion_n2 = {
                ID_UBICACION_N1: _id_ubicacion_n1,
                ID_PROYECTO: this.proyecto.ID,
                ID_UBICACION_N2: _id_ubicacion_n2,
            }
            if(!_checked) {
                let res_insert_categoria = await axios.post(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto-ubicacion-n1-ubicacion-n2/', data_ubicacion_n2);
                if(res_insert_categoria.data.response === "success") {
                    toastr.success("Registro insertado correctamente")
                }
                else {
                    toastr.error(res_insert_categoria.data.message);
                }
            }
            else {
                let res_delete_categoria = await axios.delete(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto-ubicacion-n1-ubicacion-n2/', { data: data_ubicacion_n2 });
                console.log(res_delete_categoria)
                if(res_delete_categoria.data.response === "success") {
                    toastr.success("Correcto");
                }else {
                    toastr.error(res_delete_categoria.data.message);
                }
            }
            this.generar_arreglo_ubicaciones1_ubicaciones2();
            KTApp.unblockPage();
        }
    },
});
