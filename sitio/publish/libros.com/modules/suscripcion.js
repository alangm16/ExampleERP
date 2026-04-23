axios.defaults.headers.common['token'] = global_token;

new Vue({
    el: '#subscription-app',
    data() {
        return {
            plans: [],
            extras: [],
            selectedPlan: 1,
            selectedExtras: [],
            formData: {
                fullName: '',
                email: '',
                phone: '',
                calle: '',
                numero_interior: '',
                numero_exterior: '',
                colonia: '',
                municipio: '',
                city: '',
                state: '',
                codigo_postal: '',
                pais: '',
                references: ''
            },
            errors: {},
            show_deferred_notice: false,
            existingSubscription: null,
            showCancelModal: false,
            cancelingSubscription: false,
            continueWithExistingUserId: null
        };
    },
    computed: {
        currentPlan()
        {
            return this.plans.find(plan => plan.ID === this.selectedPlan);
        },
        selectedExtrasData()
        {
            return this.extras.filter(extra => this.selectedExtras.includes(extra.ID));
        },
        extrasTotal()
        {
            return this.selectedExtrasData.reduce((sum, extra) => sum + parseFloat(extra.PRECIO_EXTRA), 0);
        },
        finalTotal()
        {
            return (this.currentPlan ? parseFloat(this.currentPlan.PRECIO_PLAN) : 0) + this.extrasTotal;
        },
    },
    mounted() {
        this.fetchPlans();
        //this.fetchExtras();
    },
    methods: {
        async fetchPlans() {
            try {
                const res = await axios.get(`${global_apiserver}/public/libros/planes/`);
                if(res.data.response === 'success') {
                    this.plans = res.data.data;
                    if(this.plans.length > 0) {
                        this.selectedPlan = this.plans[0].ID;
                        this.check_url_params();
                    }
                } else {
                    console.error("Error al obtener planes:", res.data.message);
                }
            } catch (err) {
                console.error("Error al conectar con el endpoint de planes:", err);
            }
        },

        getPlanBenefits(descripcionPlan) {
            if (!descripcionPlan) return [];
            return descripcionPlan
                .split('\n')
                .map(benefit => benefit.trim())
                .filter(benefit => benefit.length > 0);
        },

        hasSavings(plan) {
            if (!plan.PRECIO_BASE) return false;
            const savings = parseFloat(plan.PRECIO_BASE) - parseFloat(plan.PRECIO_PLAN);
            return savings > 0;
        },

        getSavingsAmount(plan) {
            if (!plan.PRECIO_BASE) return 0;
            return parseFloat(plan.PRECIO_BASE) - parseFloat(plan.PRECIO_PLAN);
        },

        /*
        async fetchExtras()
        {
            try
            {
                const res = await axios.get(`${global_apiserver}/public/libros/extra/`);
                if(res.data.response === 'success')
                {
                    this.extras = res.data.data;
                }
                else
                {
                    console.error("Error al obtener extras:", res.data.message);
                }
            }
            catch (err)
            {
                console.error("Error al conectar con el endpoint de extras:", err);
            }
        },
        */

        toggleExtra(extraId)
        {
            if(this.selectedExtras.includes(extraId))
            {
                this.selectedExtras = this.selectedExtras.filter(id => id !== extraId);
            }
            else
            {
                this.selectedExtras.push(extraId);
            }
        },

        validateRequired() {
            this.errors = {};
            const requiredFields = [
                'fullName','email','phone',
                'calle','numero_exterior','colonia','municipio',
                'city','state','codigo_postal','pais','references'
            ];
            requiredFields.forEach(field => {
                if(!this.formData[field]) {
                    this.$set(this.errors, field, "(*) Campo obligatorio");
                }
            });
            return Object.keys(this.errors).length === 0;
        },

        validateField(field) {
            const value = this.formData[field];
            switch(field) {
                case "fullName":
                    if(value && !/^[a-zA-ZÀ-ÿ\s]+$/.test(value))
                        this.$set(this.errors, field, "El nombre solo puede contener letras y espacios");
                    break;
                case "email":
                    if(value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value))
                        this.$set(this.errors, field, "Introduce un correo electrónico válido");
                    break;
                case "phone":
                    if(value) {
                        const numbersOnly = value.replace(/\s/g, '');
                        if(!/^\d{10}$/.test(numbersOnly)) {
                            this.$set(this.errors, field, "El teléfono debe contener exactamente 10 dígitos");
                        }
                    }
                    break;
                case "calle":
                    if(value && !/^[\wÀ-ÿ\s\.\-#]+$/.test(value))
                        this.$set(this.errors, field, "Solo letras, números y #.-");
                    break;
                case "numero_exterior":
                    if(value && !/^[A-Za-zÀ-ÿ0-9\s\/\-]+$/.test(value))
                        this.$set(this.errors, field, "Solo letras, números y -/");
                    break;
                case "numero_interior":
                    if(value && !/^[A-Za-zÀ-ÿ0-9\s\/\-]+$/.test(value))
                        this.$set(this.errors, field, "Solo letras, números y -/");
                    break;
                case "colonia":
                case "municipio":
                case "city":
                case "state":
                case "pais":
                    if(value && !/^[a-zA-ZÀ-ÿ\s]+$/.test(value))
                        this.$set(this.errors, field, "Solo letras y espacios");
                    break;
                case "codigo_postal":
                    if(value && !/^\d{5}$/.test(value))
                        this.$set(this.errors, field, "El C.P. debe tener 5 dígitos");
                    break;
                case "references":
                    if(value && !/^[\wÀ-ÿ\s\.\-#]+$/.test(value))
                        this.$set(this.errors, field, "Solo letras, números y #.-");
                    break;
            }
        },

        onPhoneKeypress(event) {
            // Permitir solo números, espacios y teclas de control (backspace, delete, etc.)
            const allowedKeys = ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown'];
            
            if (allowedKeys.includes(event.key)) {
                return true;
            }
            
            // Solo permitir números
            if (!/\d/.test(event.key)) {
                event.preventDefault();
                return false;
            }
            
            return true;
        },

        formatPhoneNumber(value) {
            // Remover todo excepto números
            const numbersOnly = value.replace(/\D/g, '');
            
            // Limitar a 10 dígitos
            const limitedNumbers = numbersOnly.substring(0, 10);
            
            // Formatear con espacios: XXX XXX XXXX
            if (limitedNumbers.length <= 3) {
                return limitedNumbers;
            } else if (limitedNumbers.length <= 6) {
                return limitedNumbers.substring(0, 3) + ' ' + limitedNumbers.substring(3);
            } else {
                return limitedNumbers.substring(0, 2) + ' ' + 
                       limitedNumbers.substring(2, 6) + ' ' + 
                       limitedNumbers.substring(6);
            }
        },
        
        // Método para manejar el input del teléfono
        onPhoneInput(event) {
            const formatted = this.formatPhoneNumber(event.target.value);
            this.formData.phone = formatted;
            this.clearError('phone');
        },

        validateAll() {
            this.errors = {};
            let valid = this.validateRequired();
            Object.keys(this.formData).forEach(field => this.validateField(field));
            if (Object.keys(this.errors).length > 0) {
                const missingFields = Object.keys(this.errors).filter(field => 
                    this.errors[field] === "(*) Campo obligatorio"
                );
                
                if (missingFields.length > 0) {
                    const fieldNames = {
                        'fullName': 'Nombre completo',
                        'email': 'Correo electrónico',
                        'phone': 'Teléfono',
                        'address': 'Dirección de envío',
                        'city': 'Ciudad',
                        'state': 'Estado',
                        'references': 'Referencias'
                    };
                    
                    const missingFieldNames = missingFields.map(field => fieldNames[field]).join(', ');
                    
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campos requeridos',
                        html: `Por favor completa los siguientes campos:<br><strong>${missingFieldNames}</strong>`,
                        confirmButtonText: 'Entendido'
                    });
                }
            }
            return Object.keys(this.errors).length === 0 && valid;
        },

        clearError(field) {
            if(this.formData[field]) {
                this.$delete(this.errors, field);
                this.validateField(field);
            } else {
                this.$delete(this.errors, field);
            }
        },

        check_url_params() {
            const url_params = new URLSearchParams(window.location.search);
            const plan_param = url_params.get('plan');
            if(plan_param) {
                this.pre_select_plan(plan_param);
            }
        },

        pre_select_plan(plan_name) {
            const plan_mapping = {
                'mensual': 'Plan Mensual',
                'semestral': 'Plan Semestral', 
                'anual': 'Plan Anual'
            };
            const target_plan_name = plan_mapping[plan_name];
            if(target_plan_name) {
                const target_plan = this.plans.find(plan => plan.NOMBRE_PLAN === target_plan_name);
                if(target_plan) {
                    this.selectedPlan = target_plan.ID;
                }
            }
        },

        async handleSubmit() {
            if (!this.validateAll()) return;
        
            // Validar suscripción existente (muestra modal si aplica)
            const canContinue = await this.validateEmail();
            if (!canContinue && !this.continueWithExistingUserId) return;
        
            try {
                // 1) Obtener o actualizar usuario
                let user_id;
                if (this.continueWithExistingUserId) {
                    user_id = await this.updateUserById(this.continueWithExistingUserId);
                    this.continueWithExistingUserId = null;
                } else {
                    const user_payload = {
                        user_name: this.formData.fullName,
                        email: this.formData.email,
                        phone: this.formData.phone,
                        calle: this.formData.calle,
                        numero_interior: this.formData.numero_interior,
                        numero_exterior: this.formData.numero_exterior,
                        colonia: this.formData.colonia,
                        municipio: this.formData.municipio,
                        ciudad: this.formData.city,
                        estado: this.formData.state,
                        codigo_postal: this.formData.codigo_postal,
                        pais: this.formData.pais,
                        references: this.formData.references
                    };
                    const res = await axios.post(`${global_apiserver}/public/libros/usuarios/`, user_payload);
                    if (res.data.response !== 'success') {
                        Swal.fire({ icon: 'error', title: 'Error', text: res.data.message });
                        return;
                    }
                    user_id = res.data.user_id;
                }
        
                // 2) Calcular startDate y crear suscripción
                const startDate = this.computeStartDate();
                const subData = await this.createSubscriptionFor(user_id, startDate);
                const subscription_id = subData.subscription_id;
                const monto_total = subData.monto_total;

                // 3) Crear plan recurrente y redirigir a MP
                const planObj = this.plans.find(p => p.ID === this.selectedPlan);
                if (!planObj) { Swal.fire({ icon: 'error', title: 'Error', text: 'Plan no encontrado' }); return; }

                let frecuencia = planObj.DURACION_MESES ? parseInt(planObj.DURACION_MESES) : 1;
                const recurrentPayload = {
                    monto: monto_total,
                    descripcion: `${planObj.NOMBRE_PLAN}`,
                    frecuencia: frecuencia,
                    tipo_frecuencia: "months",
                    subscription_id: subscription_id,
                    start_date: startDate
                };

                const mpRes = await axios.post(`${global_apiserver}/public/libros/recurrente/`, recurrentPayload);
                if (mpRes.data.response !== 'success') {
                    Swal.fire({ icon: 'error', title: 'Error MP', text: mpRes.data.message || 'Error al crear plan recurrente' });
                    return;
                }
                const init_point = mpRes.data.init_point;
                if (init_point) window.location.href = init_point; else Swal.fire({ icon: 'info', title: 'Listo', text: 'Suscripción creada. No hay init_point.' });
            } catch (err) {
                console.error("Error en handleSubmit:", err);
                Swal.fire({ icon: 'error', title: 'Error', text: err.message || 'No se pudo conectar con el servidor' });
            }
        },
        async validateEmail() {
            if (!this.formData.email) return true; 

            try {
                const response = await axios.get(`${global_apiserver}/public/libros/validar_suscripcion_existente/?email=${this.formData.email}`);

                if (response.data.response === 'success' && response.data.data) {
                    this.existingSubscription = response.data.data;

                    const planResponse = await axios.get(`${global_apiserver}/public/libros/planes/`);
                    if (planResponse.data.response === 'success') {
                        const plan = planResponse.data.data.find(p => p.ID === this.existingSubscription.ID_PLAN);
                        if (plan) {
                            this.existingSubscription.NOMBRE_PLAN = plan.NOMBRE_PLAN;
                        }
                    }

                    const status = this.existingSubscription.STATUS;

                    if (status === 'Activa' || status === 'Pendiente') {
                        this.showCancelModal = true;
                        return false;
                    } else if (status === 'Cancelada') {
                        this.continueWithExistingUserId = this.existingSubscription.ID_USUARIO;
                        return true;
                    }
                }
                return true;
            } catch (error) {
                console.error("Error al validar email:", error);
                return true;
            }
        },

        // Agrega este método para formatear fechas:
        formatDate(dateString) {
            if (!dateString) return '';
            
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            
            return `${day}/${month}/${year}`;
        },
        
        // Agrega este método para cancelar suscripción:
        async cancelExistingSubscription() {
            this.cancelingSubscription = true;
            
            try {
                const response = await axios.post(`${global_apiserver}/public/libros/cancelar_suscripcion/`, {
                    subscription_id: this.existingSubscription.ID
                });
                
                if (response.data.response === 'success') {
                    this.continueWithExistingUserId = this.existingSubscription.ID_USUARIO;
                    this.existingSubscription = null;
                    this.showCancelModal = false;
                    await this.handleSubmit(); // continúa flujo completo
                    return true;
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.data.message
                    });
                    return false;
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo cancelar la suscripción'
                });
                return false;
            } finally {
                this.cancelingSubscription = false;
            }
        },

        computeStartDate() {
            const today = new Date();
            const y = today.getFullYear();
            const m = String(today.getMonth() + 1).padStart(2, '0');
            const d = String(today.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        },
        
        async updateUserById(user_id) {
            const payload = {
                NOMBRE_USUARIO: this.formData.fullName,
                EMAIL: this.formData.email,
                CALLE: this.formData.calle,
                NUMERO_INTERIOR: this.formData.numero_interior,
                NUMERO_EXTERIOR: this.formData.numero_exterior,
                COLONIA: this.formData.colonia,
                MUNICIPIO: this.formData.municipio,
                CIUDAD: this.formData.city,
                ESTADO: this.formData.state,
                CODIGO_POSTAL: this.formData.codigo_postal,
                PAIS: this.formData.pais,
                REFERENCIAS: this.formData.references,
                TELEFONO: this.formData.phone
            };
            const res = await axios.put(`${global_apiserver}/public/libros/usuarios/${user_id}/`, payload);
            if(res.data.response !== 'success') throw new Error(res.data.message || 'No se pudo actualizar el usuario');
            return user_id;
        },

        async createSubscriptionFor(user_id, startDate) {
            const subscription_payload = {
                user_id: user_id,
                plan_id: this.selectedPlan,
                start_date: startDate
            };
            const subscription_res = await axios.post(`${global_apiserver}/public/libros/suscripciones/`, subscription_payload);
            if (subscription_res.data.response !== 'success') throw new Error(subscription_res.data.message || 'No se pudo crear la suscripción');
            return subscription_res.data;
        },
        clearForm() {
            this.formData = {
                fullName: '',
                email: '',
                phone: '',
                calle: '',
                numero_interior: '',
                numero_exterior: '',
                colonia: '',
                municipio: '',
                city: '',
                state: '',
                codigo_postal: '',
                pais: '',
                references: ''
            };
            this.errors = {};
            this.existingSubscription = null;
            this.showCancelModal = false;
            this.continueWithExistingUserId = null;
        },
    }
});