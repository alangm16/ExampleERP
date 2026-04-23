axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        ordenesCompra: [],
        table: '',
        ordenCompra: {},
        nombreSalva: 'SALVACON SC',
        rcfSalva: 'SAL1402252K9',
        domicilioSalva: 'Carretera Panamericana s/n-Planta Alta',
        coloniaSalva: 'Juchitán (Juchitán de Zaragoza)',
        localidadSalva: 'La Ventosa',
        estadoSalva: 'Oaxaca',
        paisSalva: 'México',
        cpSalva: '70102',
        imagen: "2022090813404997fa06f699e9fdca174a95f3d479c807.png",
        logo_empresa: "",
        reporte: "",
    },
    mounted: function () {
        let th = this;
        this.logo_empresa = GLOBAL_PUBLIC_REPO+"/"+this.imagen;
        this.obtenerOrdenesCompra();
        $('[data-toggle="tooltip"]').tooltip();
            $('#datatable-ordenesCompra').on( 'draw.dt', function () {
                $('[data-toggle="tooltip"]').tooltip();
        });
        $('#datepicker').datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose:true,
        }); 
        $("#datatable-ordenesCompra").on("click", ".editar-orden-compra", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_editar_ordenCompra(id);
        });
        $("#datatable-ordenesCompra").on("click", ".pdf-orden-compra", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.generarPdf(id);            
        });
        $("#datatable-ordenesCompra").on("click", ".eliminar-orden-compra", function() {
            let self_input = $(this);
            let orden = $(this)[0];
            let id = $(orden).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminar la Orden de compra?",
                text: "La orden de compra ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarla",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_ordenCompra(id);
                }
            });
        });
    },
    methods: {
        obtenerOrdenesCompra: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_ordenes_compra/")
            .then(response => {
                console.log(response);
                this.ordenesCompra = response.data.data;
                this.crearTabla();
            }).catch(error => {
                console.log(error);
            });
        },
        crearTabla: function(){
            //Limpiar la tabla si ya tiene datos
            if(this.table != ""){
                this.table.destroy();
            }
            this.table = $("#datatable-ordenesCompra").DataTable({
                responsive: true,
                data: this.ordenesCompra,
                columns: [
                    {data: 'ID', className: "dt-center"},
                    {data: 'FECHA'},                    
                    {data: 'RAZON_SOCIAL', className: "dt-center"},
                    {data: 'FOLIO'},
                    {data: 'RFC', className: "dt-center"},
                    {data: 'DOMICILIO', className: "dt-center"},
                    {data: 'TELEFONO', className: "dt-center"},                           
                    {data: 'COLONIA', className: "dt-center"},
                    {data: 'CP', className: "dt-center"},
                    {data: 'LOCALIDAD', className: "dt-center"},
                    {data: 'ESTADO', className: "dt-center"},
                    {data: 'PAIS', className: "dt-center"},
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [],
                language: {
                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron proyectos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No hay datos disponibles",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                columnDefs: [{
                    targets: 11,
                    orderable: false,
                    render: function (data, type, full, meta) {                                                                
                        return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-orden-compra" key="${full.ID}" data-toggle="tooltip" data-placement="top" data-original-title="Editar Orden de compra">
                                 <i class="fas fa-edit"></i>
                            </a>
                            <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 pdf-orden-compra" key="${full.ID}" data-toggle="tooltip" data-placement="top" data-original-title="Documento Orden de compra">
                                 <i class="far fa-file-alt"></i>
                            </a>
                            <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-orden-compra" key="${full.ID}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar Orden de compra">
                                <i class="fas fa-trash"></i>
                            </a>
                            `;                                                            
                    },
                }],
                pageLength: 100,
            })
        },
        show_modal_editar_ordenCompra: async function(id_orden) {                    
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });            
            await this.obtener_ordenCompra(id_orden);                        
            $("#modal-editar-orden-compra").modal("show");
            KTApp.unblockPage();
        },
        obtener_ordenCompra: async function(id_orden){
            await axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/obtener_orden_compra/?id="+id_orden)
                .then(response => {
                    console.log(response);
                    if(response.data.response === "error") return;                    
                    this.ordenCompra = response.data.data[0];                                                                                                                       
                    $("input[name='fecha']").val(this.ordenCompra.FECHA);                    
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_orden_compra: function() {            
            if(!$("input[name='fecha']").val()) return toastr.error("Selecciona una fecha");                
            console.log(this.ordenCompra);
            let post_data = {                
                ID: this.ordenCompra.ID,                
                FECHA:  $("input[name='fecha']").val()
            }                  
            axios
                .put(GLOBAL_APISERVER + "/private/vindgroup/update_orden_compra/", post_data)
                .then(response => {
                    if(response.data.response === "error"){
                        return toastr.error(response.data.message);  
                    }                         
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Orden de compra actualizada",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                            location.reload();
                        }
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        eliminar_ordenCompra: function(id) {            
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/delete_orden_compra/?id='+id
                ).then(function(response) {
                    console.log(response);
                    if(response.data.response === "success"){                        
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Orden de compra eliminada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        })
                    } else {
                        toastr.error(response.data.message);
                    }
                }) 
                .catch(function(error){
                    console.log(error);
                });
        },
        generarPdf: async function(id){
            await this.obtener_ordenCompra(id);
            this.modal_reporte();
        },
        modal_reporte: function() {            
            let th = this;
            this.reporte = "";            
            let reporte = `
        <div class="reporte">
        <table>
            <tr>
                <td colspan="2" rowspan="4"> <img style="width:70px;" src="${th.logo_empresa}" alt=""></td>
                <td colspan="2" class="background">Orden de Compra</td>                               
            </tr>
            <tr>
                <td colspan="2" >Serie: </td>               
            </tr>
            <tr>
                <td colspan="2" >Folio: ${th.ordenCompra.ID}</td>               
            </tr>            
            <tr>
               <td colspan="2" >Fecha: ${th.ordenCompra.FECHA}</td>
            </tr> 
            <tr>
                <td colspan="2" rowspan="2" class="background">${th.nombreSalva}</td>
                <td colspan="2" class="background">${th.domicilioSalva}</td>
            </tr>
            <tr>
                <td colspan="2" class="background">${th.localidadSalva}</td>
            </tr>
            <tr>
                <td colspan="2" rowspan="2" class="background">${th.rcfSalva}</td>
                <td class="background">${th.coloniaSalva}</td>
                <td class="background">${th.cpSalva}</td>
            </tr>
            <tr>
                <td class="background">${th.estadoSalva}</td>
                <td class="background">${th.paisSalva}</td>
            </tr> 
        </table> 
        <table>            
            <tr>
                <td colspan="3" class="left">Cliente: ${th.ordenCompra.RAZON_SOCIAL}</td>
            </tr>
            <tr>
                <td colspan="3" class="left">RFC: ${th.ordenCompra.RFC}</td>
            </tr>
            <tr>
                <td colspan="3" class="left">Domicilio: ${th.ordenCompra.DOMICILIO}</td>
            </tr>
            <tr>
                <td>Teléfono: ${th.ordenCompra.TELEFONO}</td>
                <td>Colonia: ${th.ordenCompra.COLONIA}</td>
                <td>CP: ${th.ordenCompra.CP}</td>
            </tr>
            <tr>
                <td>Localidad: ${th.ordenCompra.LOCALIDAD}</td>
                <td>Estado: ${th.ordenCompra.ESTADO}</td>
                <td>País: ${th.ordenCompra.PAIS}</td>
            </tr>               
        </table>                 
            `;
        reporte+=`<table>                    
                    <tr>
                        <td class="background">Cantidad</td>
                        <td class="background">Unidad</td>
                        <td colspan="3" class="background">Descripción</td>
                        <td class="background">Valor unit</td>
                        <td class="background">Importe</td>
                    </tr>`;
           console.log(th.ordenCompra.ITEMS);
           th.ordenCompra.ITEMS.forEach(item => {
            reporte+=`<tr>
                        <td>${item.CANTIDAD}</td>
                        <td>${item.UNIDAD}</td>
                        <td colspan="3">${item.DESCRIPCION}</td>
                        <td>${item.PRECIO_UNITARIO}</td>
                        <td>${item.PRECIO_UNITARIO*item.CANTIDAD}</td>
                      </tr>`;
           });
           reporte+=`</table><br>
           <table>            
            <tr>
                <td colspan="5" class="background">Importe con letra</td>
                <td>Subtotal:</td>
                <td>0</td>
            </tr>
            <tr>
                <td colspan="5" rowspan="5">cero Pesos</td>
                <td>Descuentos:</td>
                <td>0</td>
            </tr>
            <tr>
                <td>I.V.A.:</td>
                <td>0</td>
            </tr>
            <tr>
                <td>Retención I.S.R:</td>
                <td>0</td>
            </tr>
            <tr>
                <td>Retención I.V.A.:</td>
                <td>0</td>
            </tr>
            <tr>
                <td>Total:</td>
                <td style="font-weight: bold;">$ ${th.ordenCompra.PRECIO}</td>
            </tr>            
           </table>`;
        this.reporte=reporte;
            $("#modal-imprimir").modal("show");
        },
        print_comprobante: function () {
            $('#reporte').printThis({
                debug : false,
                importCSS: false,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
               /*  loadCSS: "./assets/css/style.bundle.css",   */
                base: true,
            });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContext;
            let vista = document.getElementById('vistaNombre').textContext;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});