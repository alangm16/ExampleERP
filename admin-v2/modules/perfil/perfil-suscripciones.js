axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
    	
     
      usuario: {},
      precios:{},
      cliente: { NOMBRE: "" , EMAIL: ""},
      alert_paymenth_method: true,
      control: {},
      tarjeta:{},
      categoria: '',
      descripcion: '',
      vector:"",   
      placeholder: "<svg xmlns='http://www.w3.org/2000/svg' width='90' height='90' viewBox='0 0 90 90'><g id='Group_37' data-name='Group 37' transform='translate(-3896.724 -1011.5)'><g id='Path_7' data-name='Path 7' transform='translate(3896.724 1011.5)' fill='none'><path d='M18,0H72A18,18,0,0,1,90,18V72A18,18,0,0,1,72,90H18A18,18,0,0,1,0,72V18A18,18,0,0,1,18,0Z' stroke='none'/><path d='M 18 3 C 13.99335479736328 3 10.22653198242188 4.560272216796875 7.393402099609375 7.393402099609375 C 4.560272216796875 10.22653198242188 3 13.99335479736328 3 18 L 3 72 C 3 76.00664520263672 4.560272216796875 79.77346801757812 7.393402099609375 82.60659790039062 C 10.22653198242188 85.43972778320312 13.99335479736328 87 18 87 L 72 87 C 76.00664520263672 87 79.77346801757812 85.43972778320312 82.60659790039062 82.60659790039062 C 85.43972778320312 79.77346801757812 87 76.00664520263672 87 72 L 87 18 C 87 13.99335479736328 85.43972778320312 10.22653198242188 82.60659790039062 7.393402099609375 C 79.77346801757812 4.560272216796875 76.00664520263672 3 72 3 L 18 3 M 18 0 L 72 0 C 81.94113159179688 0 90 8.058868408203125 90 18 L 90 72 C 90 81.94113159179688 81.94113159179688 90 72 90 L 18 90 C 8.058868408203125 90 0 81.94113159179688 0 72 L 0 18 C 0 8.058868408203125 8.058868408203125 0 18 0 Z' stroke='none' fill='#3699ff'/></g><g id='Group_38' data-name='Group 38' transform='translate(3914.504 1039)'><ellipse id='Ellipse_2' data-name='Ellipse 2' cx='2.916' cy='3.088' rx='2.916' ry='3.088' transform='translate(15.574 14.433)' fill='#3699ff'/><ellipse id='Ellipse_3' data-name='Ellipse 3' cx='2.916' cy='3.088' rx='2.916' ry='3.088' transform='translate(24.323 14.433)' fill='#3699ff'/><ellipse id='Ellipse_4' data-name='Ellipse 4' cx='2.916' cy='3.088' rx='2.916' ry='3.088' transform='translate(33.072 14.433)' fill='#3699ff'/><path id='Path_14' data-name='Path 14' d='M48.525,155a2.828,2.828,0,0,1-2.062-.9l-13.61-14.412a3.218,3.218,0,0,1,0-4.367l13.61-14.412a2.8,2.8,0,0,1,4.124,0,3.219,3.219,0,0,1,0,4.367L39.04,137.5l11.547,12.228a3.219,3.219,0,0,1,0,4.367A2.828,2.828,0,0,1,48.525,155Zm21.387,0a2.828,2.828,0,0,0,2.062-.9l13.61-14.412a3.218,3.218,0,0,0,0-4.367l-13.61-14.412a2.8,2.8,0,0,0-4.124,0,3.219,3.219,0,0,0,0,4.367L79.4,137.5,67.85,149.729a3.219,3.219,0,0,0,0,4.367A2.828,2.828,0,0,0,69.912,155Z' transform='translate(-31.999 -120.001)' fill='#3699ff'/></g></g></svg>",
       
    },
    mounted: function() {
       
        this.obtener_datos(); 
        this.suscripcion_activa();
        th = this;
     
        th.obtener_precios();
        let stripe = Stripe('pk_live_51JaRRbCPABZ33ZSWNt2YDrcbWEV2NMcY0NvlXuVUmeGJElOSIG9lRjTyQolhUCasNKKefqM7YljcrRP38FQifcuq004SryEqO5',{
            locale: 'es-419'});
        let elements = stripe.elements();
        var elementStyles = {
            base: {
              color: '#32325D',
              fontWeight: 400,
              fontFamily: 'Source Code Pro, Consolas, Menlo, monospace',
              fontSize: '16px',
              fontSmoothing: 'antialiased',
        
              '::placeholder': {
                color: '#CFD7DF',
              },
              ':-webkit-autofill': {
                color: '#e39f48',
              },
            },
            invalid: {
              color: '#E25950',
        
              '::placeholder': {
                color: '#FFCCA5',
              },
            },
          };
        
        var card = elements.create('card', {
            iconStyle: 'solid',
            style: elementStyles,
          });
        let cardElement = elements.getElement('card');
        card.mount('#card-element');
        
          card.on('change', function (event) {
         
          displayError(event);
        });
       
          

           
        function displayError(event) {
            //changeLoadingStatePrices(false);
            let displayError = document.getElementById('card-element-errors');
            if (event.error) {
                displayError.textContent = event.error.message;
            } else {
                displayError.textContent = '';
            }
        }
        const btn = document.querySelector('#submit-payment-btn');
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            const nameInput = document.getElementById('name');
            // Create payment method and confirm payment intent.
           th.cliente.NOMBRE_C=th.cliente.NOMBRE+" "+th.cliente.APELLIDO;
            stripe.confirmCardPayment(th.cliente.secretvalor, {
                payment_method: {
                    card: cardElement,

                    billing_details: {
                        name: th.cliente.NOMBRE_C,
                        address:{
                        line1: th.cliente.DIRECCION,
                        city: th.cliente.CIUDAD,
                        state: th.cliente.ESTADO
                        }
                    },
                }
            }).then((result) => {
                if(result.error) {
                    toastr.error(result.error.message);
                } else {
                    // Successful subscription payment
                
                    Swal.fire({
                        title: '¡Excelente!',
                        text: "El pago a sido existoso",
                        icon: 'success',
                        
                        confirmButtonColor: '#3085d6',
                       
                        confirmButtonText: 'Ok'
                      }).then((result) => {
                        if (result.isConfirmed) {
                          location.reload(); 
                        }
                      })   
                }
            });
        });
        $("#clevercloud-loading").hide();
        
  },
        
    
    methods: {
        control_pagos: function(){
            let th= this;
            axios
            .get(GLOBAL_APISERVER + '/private/superadmin/stripe/contol_pagos/')
            .then(response => {
                
                this.control= response.data.data;
                for (var i = 0; i< this.control.length; i++) {
                    this.control[i].FECHA = this.control[i].FECHA.substr(0,10).split('-').reverse().join('/'); 
                 }
               
            })
            .catch(error => {
                console.log(error);
            }); 

        },
        suscripcion_activa: function(){
           let th= this;
            axios
            .get(GLOBAL_APISERVER + '/private/superadmin/stripe/suscripcion_activa/')
            .then(response => {
              // console.log(response);
                if(response.data.response === "error") {
                    
                    this.obtener_cliente();    
                }else{
                    this.tarjeta=response.data.data.charges.data[0];
                     tamaño = this.tarjeta.amount.toString();
                     cadena = tamaño;
                   tamaño= tamaño.length;
                   this.tarjeta.amount=cadena.substring(0 , tamaño-2)+"."+cadena.substring(tamaño-2 , tamaño+1);
                    th.alert_paymenth_method =false;
                    this.control_pagos();

                }
            })
            .catch(error => {
                console.log(error);
            }); 
        },
        obtener_suscripcion: function(customer){
             axios
            .get(GLOBAL_APISERVER + '/private/superadmin/stripe/suscripciones/?customer='+customer)
            .then(response => {
           //  console.log(response);
                
                if(response.data.response === "error") return;
                this.cliente.secretvalor = response.data.data.clientSecret;
            })
            .catch(error => {
                console.log(error);
            }); 
        },
        obtener_datos:function() {
            axios
                .get( GLOBAL_APISERVER + '/private/superadmin/usuario_profile/' )
                .then(response => {
                  //console.log(response);
                    this.usuario=response.data.data;
                    this.usuario.IMAGEN_M=GLOBAL_PUBLIC_REPO+"/"+this.usuario.IMAGEN;
                   
                       
                }).catch(error => {
                   	console.log(error);
                });
        },

        obtener_cliente: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/superadmin/stripe/cliente/')
                .then(response => {
                  let customer=response.data.data;
                  
                    if(response.data.response === "error") return;
                    th.obtener_suscripcion(customer);
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_precios: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/superadmin/stripe/precios/')
                .then(response => {
                 // console.log(response);
                    if(response.data.response === "error") return;
                    this.precios=response.data.data;
                    this.categoria = response.data.data[0].CATEGORIA;
                    this.descripcion = response.data.data[0].DESCRIPCION;
                    if(this.vector = response.data.data[0].LOGO === ""){
                      this.vector = this.placeholder;
                    }
                    else{
                      this.vector = response.data.data[0].LOGO;
                    }
                    this.precios.suma=response.data.suma;
                })
                .catch(error => {
                    console.log(error);
                });
        },

    	  

    }
});