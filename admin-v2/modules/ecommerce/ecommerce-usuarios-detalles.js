axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
  el: '#vue-content',
  data: {
    nombre: '',
    email: '',
    tel: '',
    fecha: '',

    message: 'Hola Vue!',
    ventas: [],
    categorias: [],
    op_categoria: '',
    table: '',
    op_tipo_pago: { selected: '' },
    usuario: [],
    vendedor: '',
  },

  watch: {
    user: {
      handler: 'detallesUsuario',
      immediate: true, 
    }    
  },
  mounted: async function() {
    this.init(); //init will execute at pageload
    this.detallesUsuario();

    $("#clevercoud-loanding").hide();

    },

  methods: {
    detallesUsuario: async function(){
      await axios 
      .get(GLOBAL_APISERVER + `/private/ecommerce/get/usuario/?id=${id}`)
      .then(response => {
        let usuario = response.data.response === "success" ? response.data.data : [];
        this.nombre = `${usuario[0].NOMBRE} ${usuario[0].APELLIDO}`;
        this.email = usuario[0].EMAIL;
        this.tel = usuario[0].TELEFONO;
        if(usuario[0].FECHA_NACIMIENTO != null){
          this.fecha = usuario[0].FECHA_NACIMIENTO;
        }else{
          this.fecha = 'N/A';
        }
        this.obtener_ventas();
      })


    },
    init: function() {
        $(".txt-moneda").inputmask({ alias: "currency", prefix: '', rightAlign: false });
    },

    obtener_ventas: function() {
        KTApp.blockPage({
            overlayColor: '#000000',
            state: 'primary',
            message: 'Buscando...'
        });
        axios
            .get(GLOBAL_APISERVER + `/private/ecommerce/orden/mail/?email=${this.email}`)
            .then(response => {
                console.log("ventas", response);
                if (response.response === "error") return toastr.error("Algo salio mal");
                let ventas = response.data.data;
                this.ventas = ventas;
                let total_ventas = response.data.total_ventas;
                this.crear_tabla(ventas, total_ventas);
                KTApp.unblockPage();
            })
            .catch(function(error) {
                console.error(error);
                KTApp.unblockPage();
            })
    },
    crear_tabla: function(ventas, total_ventas) {
        let th = this;
        // for (var i = 0; i< ventas.length; i++) {
        //     ventas[i].HORA=ventas[i].FECHA_CREACION.substr(11,18);
        //     ventas[i].FECHA_CREACION = ventas[i].FECHA_CREACION.substr(0,10).split('-').reverse().join('/'); 
        // }
        this.table = $('#datatable-ventas').DataTable({
            responsive: true,
            pageLength: 50,
            columnDefs: [
                { responsivePriority: 10001, targets: 5 },
                /* { responsivePriority: 10002, targets: 7 } */
            ],
            data: ventas,
            dom: `<'row'<'col-sm-12 col-md-4 d-flex align-items-center' <'#total_ventas'> ><'col-sm-12 col-md-4 d-flex justify-content-center'f><'col-sm-12 col-md-4 d-flex justify-content-center'l>>
            <'row'<'col-sm-12'tr>>
            <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'p>>`,
            columns: [
                { data: 'ID', width: "10%" },
                {
                    data: 'PAGO_CON',
                    width: "10%",
                    render: function(data, type, row) {
                        let aux = '';
                        if (data === 'servicio de entrega') {
                            aux = row['TIPO_SERVICIO_ENTREGA'] ? `<br>(${row['TIPO_SERVICIO_ENTREGA']})` : '';
                        } else if (data === 'tarjeta') {
                            aux = row['TIPO_TARJETA'] ? `<br>(${row['TIPO_TARJETA']})` : '';
                        }
                        return data.replace(/\b\w/g, l => l.toUpperCase()) + aux
                    }
                },
                { data: 'PRODUCTOS',
                    render: function(data, type, row) {
                        let precio = 0.0;
                        let prods = JSON.parse(data);
                        for(prod of prods){
                            precio += parseFloat(prod.PRECIO) * parseInt(prod.CANTIDAD);
                        }
                        return th.$options.filters.divisa(precio);
                    } 
                },
                {
                    data: 'FECHA_CREACION',
                    width: "15%",
                    render: function(data, type, row, meta) {
                        row["HORA"] = data.substr(11, 18);
                        data = data.substr(0, 10).split('-').reverse().join('/');
                        return data;
                    }
                },
                { data: 'FECHA_CREACION', 
                    render: function(data, type, row, meta) {
                        if (this.id_instancia == 23) {
                            let fecha = new Date(data); 
                            let numberOfMlSeconds = fecha.getTime();
                            let addMlSeconds = 120 * 60000;
                            let newDateObj = new Date(numberOfMlSeconds - addMlSeconds);
                            
                            return `${newDateObj.toLocaleTimeString()}`;
                        } else {
                            let fecha = new Date(data); 
                                return `${fecha.toLocaleTimeString()}`;
                        }
                    }
                },
                {
                    data: 'PRODUCTOS',
                    render: function(data, type, full, meta) {
                        let productos = JSON.parse(data);
                        let size = productos.length;
                        let productos_template = "";
                        for (let j = 0; j < size; j++) {
                            productos_template += `<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">${productos[j].NOMBRE.replace(/\b\w/g, l => l.toUpperCase())} <span class="text-muted font-weight-bold"> Cantidad  ${productos[j].CANTIDAD} - $${productos[j].PRECIO}</span></span><br>`;
                        }
                        data = productos_template;
                        return data;
                    }
                },
                

            ],


         });  
        if (!total_ventas) total_ventas = 0;
        $("#total_ventas").html('<p style="margin-top:16px"><span  class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(total_ventas) + '</p>');
    },
  },
  filters: {
    divisa: function (value) {
        if (isNaN(parseFloat(value))) {
            return value;
        }
        var formatter = new Intl.NumberFormat('es-MX', {
            style: 'currency',
            currency: 'MXN'
        });
        return formatter.format(value);
    }
}
  
})