// Credentials configuration for Libros Que Te Llegan
window.CREDENTIALS = {
    token: global_token || '',
    sesion: global_sesion || '',
    apiServer: global_sitio_server || '',
    version: typeof VERSION !== 'undefined' ? VERSION : '1.0.0'
};

// Configure axios defaults
if(typeof axios !== 'undefined')
{
    axios.defaults.headers.common['token'] = window.CREDENTIALS.token;
    axios.defaults.headers.common['sesion'] = window.CREDENTIALS.sesion;
    axios.defaults.baseURL = window.CREDENTIALS.apiServer;
}

// Global error handler for axios
if(typeof axios !== 'undefined')
{
    axios.interceptors.response.use(
        function (response)
        {
            return response;
        },
        function (error)
        {
            if(error.response && error.response.status === 401)
            {
                window.location.href = '/login';
            }
            else if(error.response && error.response.status === 403)
            {
                toastr.error('No tienes permisos para realizar esta acción');
            }
            else if(error.response && error.response.status >= 500)
            {
                toastr.error('Error del servidor. Inténtalo más tarde');
            }
            return Promise.reject(error);
        }
    );
}
