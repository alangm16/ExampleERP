axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-cursolinea',
    data: {},
    mounted()
    {
        $(document).foundation();
    },

    methods:
    {
        inscribirse()
        {
            if(logged_in)
            {
                window.location = `${ref_rel}compra-curso?permalink=${permalink}`;
            }
            else
            {
                this.abrirPopup();
            }
        },

        abrirPopup: function()
        {
            if(popup == "login")
            {
                document.querySelector("#overlay").classList.add('active');
                document.querySelector("#popup").classList.add('active');
            }
            else
            {
                document.querySelector("#overlay-registro").classList.add('active');
                document.querySelector("#popup-registro").classList.add('active');
            }
        },
    }
});
