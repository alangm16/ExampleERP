axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
		paseos: [],
		tipos_de_predio: [],
		tipo_predio_seleccionado: "",
		numero_predio: "",
		paseo_seleccionado: "",
		propietario: "",
		observaciones: "",
		seccion: "",
		nuevo_paseo: "",
		mostrar_nuevo_paseo: false,
    },
    mounted: function()
    {
		this.obtener_paseos();
		this.obtener_tipos_de_predio();
    },
    methods:
    {
		obtener_paseos : async function()
		{
			let respuesta = await axios.get(GLOBAL_APISERVER + `/private/domtech/obtener_paseos/`);
			if(respuesta.data.response == "success")
			{
				this.paseos = respuesta.data.data;
			}
			else
			{
				Swal.fire("Error", respuesta.data.message, "error");
			}
		},

		obtener_tipos_de_predio: async function ()
		{
			let respuesta = await axios.get(GLOBAL_APISERVER + '/private/domtech/get_all_tipos_predio/');
			if (respuesta.data.response == "success")
			{
				this.tipos_de_predio = respuesta.data.data;
			}
			else
			{
				Swal.fire("Error", respuesta.data.message, "error");
			}
		},

		verificar_paseo: function()
		{
            if(this.paseo_seleccionado === "otro")
			{
                this.mostrar_nuevo_paseo = true;
            }
			else
			{
                this.mostrar_nuevo_paseo = false;
            }
        },

        guardar_domicilio: async function(opcion)
        {
            let th = this;

			if(!this.paseo_seleccionado) return toastr.error("Selecciona un paseo");
			if(!this.numero_predio) return toastr.error("Escribe el número de predio");
			if(this.paseo_seleccionado == "otro" && !this.mostrar_nuevo_paseo)
			{
				if(!this.nuevo_paseo) return toastr.error("Escribe el nombre del nuevo paseo");
			}

			this.numero_predio = this.numero_predio.trim();
			this.propietario = this.propietario.trim();
			this.observaciones = this.observaciones.trim();
			this.seccion = this.seccion.trim();
			this.nuevo_paseo = this.nuevo_paseo.trim();
			this.tipo_predio_seleccionado = this.tipo_predio_seleccionado.trim();

			let put_data = {
				NUMERO_PREDIO: this.numero_predio,
				PASEO: this.paseo_seleccionado,
				NUEVO_PASEO: this.nuevo_paseo,
				PROPIETARIO: this.propietario,
				OBSERVACIONES: this.observaciones,
				SECCION: this.seccion,
				ID_TIPO_PREDIO: this.tipo_predio_seleccionado ? this.tipo_predio_seleccionado : null
			};

			let respuesta = await axios.post(GLOBAL_APISERVER + "/private/domtech/nuevo_domicilio/", put_data);

			if(respuesta.data.response == "success")
			{
				Swal.fire("Éxito", respuesta.data.message, "success").then(() =>
				{
					th.opciones(opcion);
				});
			}
			else
			{
				Swal.fire("Error", respuesta.data.message, "error");
			}
        },

        opciones(opcion)
        {
            if(opcion === 1)
            {
                return location.href = "./";
            }
            if(opcion === 2)
            {
                return location.href = "./?view=domtech-agregar-domicilio&menu=domtech-agregar-domicilio";
            }
            if(opcion === 3)
            {
                location.reload();
            }
        }
    }
});