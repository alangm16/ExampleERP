axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
    	vistaNuevoProducto: true,
    	ubicacion: 1,
        id_producto: null,
        caracteristicas: {},
        product:null,
        nombreCaracteristica:"",
        caracteristica:null,
        nombre: null,
        categoria: null,
        caracteristica_adi: []
    },
    mounted: function() {
        let th = this;
      //  console.log(id_producto);
        // Valida si hay un Id
        if(id_producto) {
        	this.id_producto = id_producto;
            this.vistaNuevoProducto = false;
            this.obtener_producto_caracteristicas();
        }
    },
    methods: {

        validacion: function(index){
            Swal.fire({
                title: '¿Estas seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText:'Cancelar',
                confirmButtonText: 'Si, eliminar'
              }).then((result) => {
                if (result.isConfirmed) {
                  this.btn_eliminar(index);
                }
              })


        },

        btn_eliminar: async function(index){
            index=index.index;
       
                  delete this.caracteristicas[index];
                  this.btn_actualizar_caracteristica('eliminada');

                   

        },
       
    		
        obtener_producto_caracteristicas: function() {
        	let th = this;
        	axios
        	.get(
        		GLOBAL_APISERVER + '/private/inventario/producto/caracteristicas/?ubi=' + this.ubicacion + '&id='+this.id_producto
        		)
        	.then(response => {
               
                this.categoria = response.data.data.CATEGORIA;
        		let producto = response.data.data;
                this.nombre = producto.NOMBRE;
            if(producto.CARACTERISTICAS!=null)
            {
                 this.caracteristicas = JSON.parse(producto.CARACTERISTICAS);
            }
        	})
        	.catch(function (error) {
        		console.log(error);
        	});
        },
        btn_actualizar_caracteristica: async function(opcion){
          let th = this;
          let put_data = {
            ID_PRODUCTO: this.id_producto,
            CARACTERISTICAS: JSON.stringify(this.caracteristicas)
        }
        console.log(put_data);
        await axios.put(GLOBAL_APISERVER + '/private/inventario/producto/caracteristicas/', put_data
            ).then(function(response) {
                if(response.data.response === "success"){
                    $("#imagen").css({ 'background-image' : '' });
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Caracteristica "+opcion,
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                           return location.href ="./?view=inventario-datos-adicionales&menu=inventario-datos-adicionales&id_producto="+this.id_producto+"";
                       }
                   })
                }
                else {
                    toastr.error(response.data.message);
                }
            })
            .catch(function(error){
                console.log(error);
            });
        },
        limpiar_campos: function(){
           $('#modal-agregar-caracteristica').on('show.bs.modal', function (event) {
            $("#modal-agregar-caracteristica input").val("");
        });
       },
       btn_agregar_caracteristica: async function () {
          await this.obtener_caracteristicas();
        $("#modal-agregar-caracteristica").modal("show");
    },
    obtener_caracteristicas: function() {
        
        	axios
        	.get(
        		GLOBAL_APISERVER + '/private/inventario/producto/caracteristicas_adicionales_/?categoria=' + this.categoria + '&id=' +this.id_producto
        		)
        	.then(response => {
                console.log(response);
                this.caracteristica_adi=response.data.data;
               
            }).catch(function (error) {
        		console.log(error);
        	});
        
    },
    btn_insertar_caracteristica: function (_name,_descrip) {
           //AGREGAR NUEVO ELEMENTO AL OBJETO
               this.caracteristicas[_name]=_descrip;
               this. btn_actualizar_caracteristica('insertada');
           
       },
       

   }
});