axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        usuario: {ID_VISTA_INICIO: null},
        instancias: {},
        vistas: [],
        imagen: "",
        button_quitar_imagen: false,
        estatico: {}
    },

    mounted: async function()
    {
        let th = this;
        await this.obtener_datos();
        let imagen_producto = new KTImageInput('imagen');
        imagen_producto.on('change', function(imageInput)
        {
            $("#image-wrapper").css("background-position", `center`);
        });
        $("#clevercloud-loading").hide();
    },

    methods:
    {
        obtener_datos: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/superadmin/usuario_profile/');
            this.usuario = response.data.data;
            this.estatico = Object.assign({}, this.usuario);
            this.usuario.IMAGEN_M = GLOBAL_PUBLIC_REPO + "/" + this.usuario.IMAGEN;
            if(this.usuario.IMAGEN !== null)
            {
                $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.usuario.IMAGEN}')`).css("background-position", `center`);
            }
            await this.obtener_instancias();
            await this.obtener_vistas_instancia();
            await this.obtener_vista_inicio();
        },

        obtener_instancias: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/superadmin/instancias_cliente/');
            this.instancias = response.data.data;
        },

        obtener_vistas_instancia: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/superadmin/instancia/vistas/');
            if(response.data.response === "success")
            {
                this.vistas = response.data.data.map(v => ({
                    ...v,
                    ID: Number(v.ID)
                }));
                if(this.vistas.length === 0)
                {
                    toastr.info("No tienes vistas disponibles en este momento");
                }
            }
        },

        subir_imagen: function()
        {
            let formData = new FormData();
            let th = this;
            if(document.querySelector('[name="imagen"]').files.length === 0)
            {
                return;
            }
            let imagen_producto = document.querySelector('[name="imagen"]').files;
            if(imagen_producto.length > 0)
            {
                formData.append('myFile', imagen_producto[0]);
            }
            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, { headers: { 'Content-Type': 'multipart/form-data' } }).then(function(response)
            {
                if(response.data.response === "ok")
                {
                    th.imagen = response.data.filename;
                }
            });
        },

        editar_usuario: async function()
        {
            let th = this;
            if(this.button_quitar_imagen)
            {
                this.imagen = null;
            }
            else if(document.querySelector('[name="imagen"]').files.length === 0)
            {
                this.imagen = this.usuario.IMAGEN;
            }
            else
            {
                await this.subir_imagen();
            }
            let put_data = {
                ID: this.usuario.ID,
                NOMBRE: this.usuario.NOMBRE,
                TELEFONO: this.usuario.TELEFONO,
                EMAIL: this.usuario.EMAIL,
                IMAGEN: this.imagen
            };
            let response = await axios.put(GLOBAL_APISERVER + '/private/superadmin/usuario/', put_data);
            if(response.data.response == "success")
            {
                let vistaData = {
                    id_usuario: this.usuario.ID,
                    id_vista: this.usuario.ID_VISTA_INICIO
                };
                let vista_response = await axios.post(GLOBAL_APISERVER + '/private/superadmin/usuario/vista-inicio/', vistaData);
                if(vista_response.data.response !== "success")
                {
                    toastr.warning("El perfil se actualizó pero hubo un error al guardar la vista de inicio");
                }
                Swal.fire(
                {
                    title: '¡Excelente!',
                    text: "Perfil actualizado correctamente",
                    icon: 'success',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Ok'
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        location.reload();
                    }
                });
            }
            else
            {
                Swal.fire(
                {
                    title: 'Error',
                    text: response.data.message || 'Ocurrió un error al actualizar la información.',
                    icon: 'error'
                });
            }
        },

        verVistaSeleccionada()
        {
            const vista = this.vistas.find(v => v.ID == this.usuario.ID_VISTA_INICIO);
        },

        obtener_vista_inicio: async function()
        {
            if(!this.usuario.ID) return;
            let response = await axios.get(`${GLOBAL_APISERVER}/private/superadmin/usuario/vista-inicio/`, {params: {id_usuario: this.usuario.ID}});
            if(response.data.response === "success" && response.data.vista)
            {
                this.$set(this.usuario, 'ID_VISTA_INICIO', Number(response.data.vista.ID));
            }
            else
            {
                this.$set(this.usuario, 'ID_VISTA_INICIO', null);
            }
        }
    }
});
