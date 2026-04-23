axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        pass: "",
        repeatPass: "",
        validaciones: []
    },
    watch:
    {
        pass:
        {
            handler(_newValue, _oldValue)
            {
                this.validarPass();
            }
        }
    },

    async mounted()
    {
    },

    methods:
    {
        validarPass: function()
        {
            this.validaciones.splice(0, this.validaciones.length);
            if(this.pass.length < 8)
            {
                this.validaciones.push("Al menos 8 letras de longitud");
            }
            if(this.pass.match(/[A-Z]/) == null)
            {
                this.validaciones.push("Al menos una letra mayúscula");
            }
            if(this.pass.match(/\d/) == null)
            {
                this.validaciones.push("Al menos un número");
            }
        }
    }
});
