
axios.defaults.headers.common['token'] = "3bdff7ed136cdd744a512b82ba8b92df6b6";
$(document).ready(function(){
    axios.defaults.headers.common['token'] = "3bdff7ed136cdd744a512b82ba8b92df6b6";
});

var appFormularioInternship = new Vue({
    el: '#vue-insertar',
    data: {

        nombre: "",
        edad: "",
        fecha_nacimiento: "",
        correo_electronico: "",
        carrera: "",
        telefono: "",
        motivo: "",
        fuente_referencia: "",
        aviso: "",

        pais_origen: null,
        pais_otro: "",
        ciudad_otro: "",
        codigo_pais: "+52",
        codigo_pais_otro: "",
        motivos_participacion: "",

        lista_universidades: [],
        universidad_elegida: null,

        lista_roles: [],
        rol_elegido: null,

        lista_estados: [],
        estado_elegido: null,

        lista_tecnologias: [],
        tecnologias_elegidas: [],
        fuente_referencia_otra: "",
        
        // Variables para controlar mensajes de error
        mostrar_errores_validacion: false,
        
    },
    computed: {
        // Métodos para hacer validaciones de los campos del formulario
        solo_letras() {
            return /^[A-Za-z\sáéíóúÁÉÍÓÚñÑüÜ]+$/.test(this.nombre);
        },
        solo_numeros() {
            return /^[0-9]*$/.test(this.edad);
        },        
        correo_valido() {
            return /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(this.correo_electronico);
        },   
        solo_letras_carrera() {
            return /^[A-Za-z\sáéíóúÁÉÍÓÚñÑüÜ]+$/.test(this.carrera);
        },
        solo_numeros_telefono() {
            return /^[0-9]*$/.test(this.telefono);
        },
        fecha_nacimiento_valida() {
            return this.fecha_nacimiento !== '';
        },
        universidad_seleccionada() {
            return this.universidad_elegida !== null;
        },
        rol_seleccionado() {
            return this.rol_elegido !== null;
        },
        estado_seleccionado() {
            return this.estado_elegido !== null;
        },
        tecnologia_seleccionada() {
            return this.tecnologias_elegidas.length > 0;
        },
        opcion_liberacion_seleccionada() {
            return this.motivo !== '';
        },
        fuente_referencia_valida() {
            return this.fuente_referencia !== '' || (this.fuente_referencia === 'Otro' && document.getElementById('otherInput').value !== '');
        },
        aviso_importante_marcado() {
            return this.aviso === true;
        },
        fuente_referencia_otra_valida() {
            return /^[A-Za-z\sáéíóúÁÉÍÓÚñÑüÜ]+$/.test(this.fuente_referencia_otra);
        },
        pais_origen_seleccionado() {
            return this.pais_origen !== null;
        },
        pais_otro_valido() {
            return /^[A-Za-z\sáéíóúÁÉÍÓÚñÑüÜ]+$/.test(this.pais_otro);
        },
        ciudad_otro_valida() {
            return /^[A-Za-z\sáéíóúÁÉÍÓÚñÑüÜ]+$/.test(this.ciudad_otro);
        },
        ubicacion_valida() {
            if (this.pais_origen === 'mexico') {
                return this.estado_seleccionado;
            } else if (this.pais_origen === 'otro') {
                return this.pais_otro_valido && this.ciudad_otro_valida && this.pais_otro !== '' && this.ciudad_otro !== '';
            }
            return false;
        },
        codigo_pais_valido() {
            if (this.codigo_pais === 'otro') {
                return this.codigo_pais_otro !== '' && this.codigo_pais_otro.startsWith('+');
            }
            return true;
        },
        motivos_participacion_valido() {
            return /^[A-Za-z0-9\sáéíóúÁÉÍÓÚñÑüÜ.,!?;:()\-_]+$/.test(this.motivos_participacion);
        },

        // Verifica que todos los campos estén validados correctamente
        all_is_valid() {
            if (this.solo_letras && this.solo_numeros && this.correo_valido && this.fecha_nacimiento_valida && this.universidad_elegida && this.rol_seleccionado && this.pais_origen_seleccionado && this.ubicacion_valida && this.codigo_pais_valido && this.tecnologia_seleccionada && this.opcion_liberacion_seleccionada && this.fuente_referencia_valida && this.aviso_importante_marcado && this.motivos_participacion_valido){
                return true;
            }
            return false;
        }
    },

    mounted: function () {
        this.get_lista_universidades();
        this.get_lista_roles();
        this.get_lista_estados();
        this.get_lista_tecnologias();
       
    },
    watch: {
        pais_origen: function(newVal, oldVal) {
            if (newVal !== oldVal) {
                if (newVal === 'mexico') {
                    this.pais_otro = "";
                    this.ciudad_otro = "";
                    this.estado_elegido = null;
                } else if (newVal === 'otro') {
                    this.estado_elegido = null;
                }
            }
        },

        fecha_nacimiento: function(newVal, oldVal) {
            if (newVal !== oldVal) {
                this.calcular_edad();
            }
        }
    },
    methods: {
        handleCodigoPaisChange: function() {
            if (this.codigo_pais !== 'otro') {
                this.codigo_pais_otro = "";
            }
        },

        calcular_edad: function() {
            if (this.fecha_nacimiento) {
                const fecha_nacimiento = new Date(this.fecha_nacimiento);
                const fecha_actual = new Date();
                let edad = fecha_actual.getFullYear() - fecha_nacimiento.getFullYear();
                const mes_actual = fecha_actual.getMonth();
                const mes_nacimiento = fecha_nacimiento.getMonth();
                
                // Si aún no ha cumplido años este año
                if (mes_actual < mes_nacimiento || (mes_actual === mes_nacimiento && fecha_actual.getDate() < fecha_nacimiento.getDate())) {
                    edad--;
                }
                
                this.edad = edad.toString();
            } else {
                this.edad = "";
            }
        },
        get_lista_universidades: async function () {
            let response = await axios.get(global_apiserver + '/public/nubira/talento_universidades/');
            this.lista_universidades = response.data.data;
        },
        get_lista_roles: async function () {
            let response = await axios.get(global_apiserver + '/public/nubira/talento_roles/');
            this.lista_roles = response.data.data;
        },
        get_lista_estados: async function () {
            let response = await axios.get(global_apiserver + '/public/nubira/talento_estados/');
            this.lista_estados = response.data.data;
        },
        get_lista_tecnologias: async function () {
            let response = await axios.get(global_apiserver + '/public/nubira/talento_tecnologias/');
            this.lista_tecnologias = response.data.data;
        },
        enviar_formulario: async function () {
            let th = this;
            
            // Validar todos los campos antes de enviar
            let errores = this.validar_formulario();
            
            if (errores.length > 0) {
                // Activar la visualización de errores individuales
                this.mostrar_errores_validacion = true;
                
                // Mostrar mensaje general y hacer scroll al primer error
                Swal.fire({
                    title: "Formulario incompleto",
                    text: "Por favor revisa los campos marcados en rojo y completa la información faltante.",
                    icon: "error",
                    confirmButtonText: "Entendido"
                }).then(() => {
                    // Hacer scroll al primer campo con error después de un pequeño delay
                    setTimeout(() => {
                        this.scroll_to_first_error();
                    }, 100);
                });
                return;
            }
            
            Swal.fire({
                title: "Enviar formulario",
                html: "¿Estás seguro de que deseas enviar el formulario?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo enviarlo"
            }).then(async function (result) {
                if (result.isConfirmed) {
                    let data = {
                        NOMBRE: th.nombre,
                        EDAD: th.edad,
                        FECHA_NACIMIENTO: th.fecha_nacimiento,
                        EMAIL: th.correo_electronico,
                        CARRERA: th.carrera,
                        CELULAR: (th.codigo_pais === 'otro' ? th.codigo_pais_otro : th.codigo_pais) + th.telefono,
                        MOTIVO: th.motivo,
                        FUENTE_DE_REFERENCIA: (th.fuente_referencia === 'Otro') ? th.fuente_referencia_otra : th.fuente_referencia,
                        AVISO: th.aviso,
                        ID_UNIVERSIDAD: th.universidad_elegida,
                        ID_ESTADO: th.pais_origen === 'mexico' ? th.estado_elegido : null,
                        ID_ROL: th.rol_elegido,
                        TECNOLOGIAS: th.tecnologias_elegidas,
                        PAIS_ORIGEN: th.pais_origen,
                        PAIS_OTRO: th.pais_origen === 'otro' ? th.pais_otro : null,
                        CIUDAD_OTRO: th.pais_origen === 'otro' ? th.ciudad_otro : null,
                        MOTIVOS_PARTICIPACION: th.motivos_participacion
                    };
                    let response = await axios.post(global_apiserver + '/public/nubira/candidato/', data);
                    if (response.data.response === 'error' && response.data.message.includes('Ya te encuentras inscrito')) {
                        Swal.fire({
                            title: response.data.title,
                            html: response.data.message,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Entendido',
                            cancelButtonText: 'Abrir WhatsApp',
                            cancelButtonColor: '#25D366',
                            confirmButtonColor: '#3085d6'
                        }).then((result) => {
                            if (result.dismiss === Swal.DismissReason.cancel) {
                                window.open('https://wa.me/525574832293', '_blank');
                            }
                        });
                    } else {
                        Swal.fire({
                            title: response.data.title,
                            html: response.data.message,
                            icon: response.data.response,
                            showCancelButton: false,
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'Aceptar'
                        }).then((result) => {
                        // Limpiar campos después de confirmar 
                        if (result.isConfirmed || result.isDismissed) {
                            th.nombre = "";
                            th.edad = "";
                            th.fecha_nacimiento = "";
                            th.correo_electronico = "";
                            th.carrera = "";
                            th.telefono = "";
                            th.motivo = "";
                            th.fuente_referencia = "";
                            th.aviso = "";
                                                            th.pais_origen = null;
                                th.pais_otro = "";
                                th.ciudad_otro = "";
                                th.codigo_pais = "+52";
                                th.codigo_pais_otro = "";
                                th.motivos_participacion = "";
                            th.universidad_elegida = null;
                            th.estado_elegido = null;
                            th.rol_elegido = null;
                            th.tecnologias_elegidas = [];
                            window.location.reload();
                            window.scrollTo(0, 0);
                        }
                    });
                    }
                }
            });
        },

        validar_formulario: function () {
            let errores = [];
            
            // Validar nombre
            if (!this.nombre || this.nombre.trim() === '') {
                errores.push("El nombre completo es obligatorio");
            } else if (!this.solo_letras) {
                errores.push("El nombre solo debe contener letras");
            }
            
            // Validar edad
            if (!this.edad || this.edad.trim() === '') {
                errores.push("La edad es obligatoria");
            } else if (!this.solo_numeros) {
                errores.push("La edad solo debe contener números");
            }
            
            // Validar fecha de nacimiento
            if (!this.fecha_nacimiento || this.fecha_nacimiento === '') {
                errores.push("La fecha de nacimiento es obligatoria");
            }
            
            // Validar correo electrónico
            if (!this.correo_electronico || this.correo_electronico.trim() === '') {
                errores.push("El correo electrónico es obligatorio");
            } else if (!this.correo_valido) {
                errores.push("El formato del correo electrónico es inválido");
            }
            
            // Validar país de origen
            if (!this.pais_origen) {
                errores.push("Debes seleccionar tu país de origen");
            }
            
            // Validar ubicación según país
            if (this.pais_origen === 'mexico') {
                if (!this.estado_elegido) {
                    errores.push("Debes seleccionar tu estado de residencia");
                }
            } else if (this.pais_origen === 'otro') {
                if (!this.pais_otro || this.pais_otro.trim() === '') {
                    errores.push("Debes escribir tu país de residencia");
                } else if (!this.pais_otro_valido) {
                    errores.push("El país solo debe contener letras");
                }
                
                if (!this.ciudad_otro || this.ciudad_otro.trim() === '') {
                    errores.push("Debes escribir tu ciudad de residencia");
                } else if (!this.ciudad_otro_valida) {
                    errores.push("La ciudad solo debe contener letras");
                }
            }
            
            // Validar teléfono
            if (!this.telefono || this.telefono.trim() === '') {
                errores.push("El teléfono es obligatorio");
            } else if (!this.solo_numeros_telefono) {
                errores.push("El teléfono solo debe contener números");
            }
            
            // Validar código de país
            if (this.codigo_pais === 'otro') {
                if (!this.codigo_pais_otro || this.codigo_pais_otro.trim() === '') {
                    errores.push("Debes escribir el código de país");
                } else if (!this.codigo_pais_valido) {
                    errores.push("El código de país debe comenzar con + y contener solo números");
                }
            }
            
            // Validar universidad
            if (!this.universidad_elegida || this.universidad_elegida === null) {
                errores.push("Debes escribir el nombre de tu universidad");
            }
            
            // Validar carrera
            if (!this.carrera || this.carrera.trim() === '') {
                errores.push("La carrera es obligatoria");
            } else if (!this.solo_letras_carrera) {
                errores.push("La carrera solo debe contener letras");
            }
            
            // Validar rol
            if (!this.rol_elegido || this.rol_elegido === null) {
                errores.push("Debes seleccionar un rol");
            }
            
            // Validar tecnologías
            if (!this.tecnologia_seleccionada) {
                errores.push("Debes seleccionar al menos una tecnología");
            }
            
            // Validar liberación de servicio social
            if (!this.motivo || this.motivo === '') {
                errores.push("Debes seleccionar si liberarías tu servicio social con nosotros");
            }
            
            // Validar motivos de participación
            if (!this.motivos_participacion || this.motivos_participacion.trim() === '') {
                errores.push("Debes escribir tus motivos para participar en el programa");
            } else if (!this.motivos_participacion_valido) {
                errores.push("Los motivos solo deben contener letras, números y signos de puntuación");
            }
            
            // Validar fuente de referencia
            if (!this.fuente_referencia || this.fuente_referencia === '') {
                errores.push("Debes seleccionar cómo te enteraste de nosotros");
            } else if (this.fuente_referencia === 'Otro') {
                if (!this.fuente_referencia_otra || this.fuente_referencia_otra.trim() === '') {
                    errores.push("Debes describir cómo nos conociste");
                } else if (!this.fuente_referencia_otra_valida) {
                    errores.push("La descripción solo debe contener letras");
                }
            }
            
            // Validar términos y condiciones
            if (!this.aviso || this.aviso !== true) {
                errores.push("Debes estar de acuerdo con los términos y condiciones del programa");
            }
            
            return errores;
        },

        scroll_to_first_error: function () {
            // Buscar el primer campo con error y hacer scroll hacia él
            let primer_campo = null;
            
            // Verificar cada campo en orden de aparición en el formulario
            if (!this.nombre || this.nombre.trim() === '' || !this.solo_letras) {
                primer_campo = document.querySelector('input[name="nombre"]');
            } else if (!this.edad || this.edad.trim() === '' || !this.solo_numeros) {
                primer_campo = document.querySelector('input[name="edad"]');
            } else if (!this.fecha_nacimiento || this.fecha_nacimiento === '') {
                primer_campo = document.querySelector('input[name="fecha_nacimiento"]');
            } else if (!this.correo_electronico || this.correo_electronico.trim() === '' || !this.correo_valido) {
                primer_campo = document.querySelector('input[name="correo"]');
            } else if (!this.pais_origen) {
                primer_campo = document.querySelector('select[v-model="pais_origen"]');
            } else if (this.pais_origen === 'mexico' && !this.estado_elegido) {
                primer_campo = document.querySelector('select[v-model="estado_elegido"]');
            } else if (this.pais_origen === 'otro' && (!this.pais_otro || !this.ciudad_otro)) {
                primer_campo = document.querySelector('input[v-model="pais_otro"]');
            } else if (!this.telefono || this.telefono.trim() === '' || !this.solo_numeros_telefono) {
                primer_campo = document.querySelector('input[name="telefono"]');
            } else if (!this.universidad_elegida) {
                primer_campo = document.querySelector('input[v-model="universidad_elegida"]');
            } else if (!this.carrera || this.carrera.trim() === '' || !this.solo_letras_carrera) {
                primer_campo = document.querySelector('input[name="carrera"]');
            } else if (!this.rol_elegido) {
                primer_campo = document.querySelector('select[v-model="rol_elegido"]');
            } else if (!this.tecnologia_seleccionada) {
                primer_campo = document.querySelector('.checkbox-grid');
            } else if (!this.motivo || this.motivo === '') {
                primer_campo = document.querySelector('select[name="release"]');
            } else if (!this.motivos_participacion || this.motivos_participacion.trim() === '' || !this.motivos_participacion_valido) {
                primer_campo = document.querySelector('textarea[v-model="motivos_participacion"]');
            } else if (!this.fuente_referencia || this.fuente_referencia === '') {
                primer_campo = document.querySelector('.radio-group');
            } else if (!this.aviso || this.aviso !== 'agree') {
                primer_campo = document.querySelector('input[name="notice"]');
            }
            
            // Hacer scroll al primer campo con error
            if (primer_campo) {
                // Usar requestAnimationFrame para asegurar que el scroll se ejecute después de otros scripts
                requestAnimationFrame(() => {
                    // Obtener la posición del elemento
                    const rect = primer_campo.getBoundingClientRect();
                    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                    const elementTop = rect.top + scrollTop;
                    const offsetTop = elementTop - (window.innerHeight / 2);
                    
                    // Hacer scroll usando window.scrollTo como método más confiable
                    window.scrollTo({
                        top: Math.max(0, offsetTop),
                        behavior: 'smooth'
                    });
                    
                    // Enfocar el campo si es un input o select después de un pequeño delay
                    setTimeout(() => {
                        if (primer_campo.tagName === 'INPUT' || primer_campo.tagName === 'SELECT') {
                            primer_campo.focus();
                        }
                    }, 500);
                });
            }
        },

        cancelar_formulario: function () {
            // Redirige a la página principal
            window.location.href = 'https://clevercloud.mx/inicio';
        },

    }

});

