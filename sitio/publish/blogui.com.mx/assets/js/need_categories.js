const replaceToCategories = async ({user,to}) => {
    axios.defaults.headers.common['token'] = global_token; // for all requests
    if (!user) {
        window.location.replace(to || './inicio');
        return;
    }
    
    if (window.location.pathname.includes('categorias-interes')) {
        return;
    }
    
    const res = await axios.get(`${global_apiserver}/public/blogui/need_fill_category_form/${user.ID}`);
    const {need} = res.data;
    
    if (need) {
        const redirectUrl = to ? `./categorias-interes?redirect=${encodeURIComponent(to)}` : './categorias-interes';
        window.location.replace(redirectUrl);
    } else {
        if(to && !to.includes('verificar')){
            window.location.replace(to);
        } else {
            window.location.replace(to || './inicio');
        }
    }
}

// Método auxiliar para verificar categorías y redirigir
async function checkAndRedirect(userId) {
    if(window.location.pathname.includes('categorias-interes')){
        return;
    }
    
    const res = await axios.get(`${global_apiserver}/public/blogui/need_fill_category_form/${userId}`);
    const {need} = res.data;
    
    if(need){
        const redirectUrl = globalThis.page_to ? `./categorias-interes?redirect=${encodeURIComponent(globalThis.page_to)}` : './categorias-interes';
        globalThis.location.replace(redirectUrl);
    } else {
        globalThis.location.replace(globalThis.page_to || './inicio');
    }
}