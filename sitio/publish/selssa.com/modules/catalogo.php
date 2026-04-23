<?php
function formatear_telefono_whatsapp($telefono)
{
    $solo_numeros = preg_replace('/[^0-9]/', '', $telefono);
    if(substr($solo_numeros, 0, 1) == '1' && strlen($solo_numeros) == 11)
    {
        return $solo_numeros;
    }
    if(substr($solo_numeros, 0, 2) == '52' && strlen($solo_numeros) >= 12)
    {
        return $solo_numeros;
    }
    if(strlen($solo_numeros) == 10)
    {
        return '52' . $solo_numeros;
    }
    if(strlen($solo_numeros) > 10 && substr($solo_numeros, 0, 2) != '52')
    {
        return '52' . substr($solo_numeros, -10);
    }
    return $solo_numeros;
}

$telefono_whatsapp = formatear_telefono_whatsapp($SECCIONES["CONTACTO"]["telefono-1"][0]);
?>

<style>
    [v-cloak] {
        display: none;
    }
</style>
<section class="section section-lg bg-white">
    <div class="container" id="app">
        <h2>Catálogo de Productos</h2>
        <p>A continuación podrás observar y contactarnos vía WhatsApp para pedir una cotización.</p>
        <div class="row row-50 offset-md" v-cloak>
            <div class="col-lg-3">
                <div class="row row-30 product-sidebar-items">
                    <div class="col-xs-6 col-lg-12 product-sidebar-item">
                        <form class="form-search form-sm" action="search-results.html" method="GET">
                            <div class="form-wrap">
                                <input
                                    class="form-input"
                                    id="search-form-input"
                                    type="text"
                                    name="s"
                                    placeholder="Buscar"
                                    autocomplete="off"
                                    v-model="search"
                                    @keyup="filterProducts"
                                >
                            </div>
                            <button class="search-form-submit" type="submit">
                                <svg class="icon-svg" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M15.0259 13.8484C16.0523 12.5653 16.666 10.9378 16.666 9.16699C16.666 5.02486 13.3082 1.66699 9.16602 1.66699C5.02388 1.66699 1.66602 5.02486 1.66602 9.16699C1.66602 13.3091 5.02388 16.667 9.16602 16.667C10.9369 16.667 12.5644 16.0533 13.8474 15.0269L16.9101 18.0896C17.2355 18.415 17.7632 18.415 18.0886 18.0896C18.414 17.7641 18.414 17.2365 18.0886 16.9111L15.0259 13.8484ZM14.9993 9.16699C14.9993 12.3887 12.3877 15.0003 9.16602 15.0003C5.94435 15.0003 3.33268 12.3887 3.33268 9.16699C3.33268 5.94533 5.94435 3.33366 9.16602 3.33366C12.3877 3.33366 14.9993 5.94533 14.9993 9.16699Z"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                    <div class="col-xs-6 col-lg-12 product-sidebar-item">
                        <hr>
                        <h5 class="product-sidebar-title">Filtrar por categoría</h5>
                        <div class="product-sidebar-content">
                            <div class="custom-control" v-for="(category, index) in categories" :key="index">
                                <input
                                    class="custom-control-input"
                                    :id="`category-${index}`"
                                    type="checkbox"
                                    @change="filterByCategory(category)"
                                >
                                <label class="custom-control-label" :for="`category-${index}`">
                                    <span class="font-weight-medium">
                                        {{ category }}
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="row row-20 align-items-center justify-content-between mh-70">
                    <div class="col-auto">
                        <div v-if="categories_filtered.length || search" class="product-filter-badges">
                            <div class="alert fade show product-filter-badge-clear">
                                <button
                                    type="button"
                                    @click="clearFilters"
                                >
                                    Limpiar todo
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="divider-dark">
                <div class="row row-xl-60 row-40">
                    <div class="col-lg-4 col-xs-6" v-for="(product, index) in products_filtered" :key="index">
                        <div class="product-classic">
                            <figure class="product-classic-figure">
                                <a class="link-img" :href="'producto/' + product.PERMALINK">
                                    <img :src="global_public_repo + '/' + product.IMAGEN" alt="" width="500" height="500" loading="lazy">
                                </a>
                            </figure>
                            <div class="product-classic-body">
                                <div class="product-category">
                                    <a href="#">
                                        {{ product.CATEGORIA }}
                                    </a>
                                </div>
                                <div class="product-classic-title product-title">
                                    <a :href="'producto/' + product.PERMALINK">
                                        {{ product.NOMBRE }}
                                    </a>
                                </div>
                                <div class="product-classic-btn">
                                    <a class="btn btn-dark btn-sm btn-block" href="https://wa.me/<?php echo $telefono_whatsapp; ?>" target="_blank">
                                        <span class="btn-icon">
                                            <svg class="icon-svg-stroke" width="24" height="24" fill="none">
                                                <g opacity="0.6">
                                                    <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
                                                    width="24" height="24"
                                                    viewBox="0 0 172 172"
                                                    style=" fill:#000000;"><g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal"><path d="M0,172v-172h172v172z" fill="none"></path><g fill="#ffffff"><path d="M86.08399,14.33333c-39.45967,0 -71.58235,32.09502 -71.59668,71.55469c-0.00717,12.61333 3.29655,24.92701 9.56022,35.77734l-9.71419,36.00131l37.49902,-8.86035c10.45617,5.70467 22.22697,8.69922 34.20963,8.70638h0.028c39.4525,0 71.56118,-32.10219 71.58268,-71.55469c0.01433,-19.12784 -7.42377,-37.11191 -20.9401,-50.64258c-13.51633,-13.5235 -31.47925,-20.97493 -50.62858,-20.9821zM86.06999,28.66667c15.308,0.00717 29.69396,5.97554 40.50846,16.78288c10.8145,10.82167 16.75522,25.2008 16.74089,40.49447c-0.01433,31.56199 -25.68702,57.23535 -57.26335,57.23535c-9.55317,-0.00717 -19.01607,-2.40588 -27.35091,-6.95671l-4.8291,-2.63151l-5.33301,1.25976l-14.10937,3.33138l3.44336,-12.79362l1.55371,-5.73894l-2.96745,-5.15104c-5.00233,-8.65733 -7.64974,-18.55584 -7.64258,-28.61067c0.01433,-31.54767 25.69452,-57.22135 57.24935,-57.22135zM60.7487,52.85417c-1.19683,0 -3.13195,0.44792 -4.77311,2.23958c-1.64117,1.7845 -6.27083,6.10656 -6.27083,14.90723c0,8.80067 6.41081,17.30772 7.30664,18.50455c0.88867,1.18967 12.37448,19.82031 30.55632,26.98698c15.10733,5.9555 18.17568,4.78017 21.45801,4.47917c3.28233,-0.29383 10.58909,-4.31825 12.07975,-8.49641c1.49066,-4.17817 1.49414,-7.77226 1.0498,-8.51042c-0.44433,-0.74533 -1.6377,-1.18978 -3.42936,-2.08561c-1.7845,-0.89583 -10.57856,-5.21409 -12.21973,-5.80892c-1.64117,-0.59483 -2.84158,-0.89583 -4.03125,0.89583c-1.18967,1.79167 -4.60861,5.80903 -5.65494,6.9987c-1.04633,1.19683 -2.08561,1.35775 -3.87728,0.46191c-1.79167,-0.903 -7.55232,-2.79668 -14.38932,-8.88835c-5.31767,-4.73717 -8.90582,-10.58203 -9.95215,-12.37369c-1.03917,-1.7845 -0.09798,-2.76466 0.79785,-3.65332c0.80267,-0.80267 1.77767,-2.08908 2.6735,-3.13542c0.88867,-1.04633 1.19683,-1.79178 1.79167,-2.98145c0.59483,-1.18966 0.29036,-2.23958 -0.15398,-3.13541c-0.44433,-0.89583 -3.92397,-9.7292 -5.51497,-13.26953c-1.34017,-2.97417 -2.75558,-3.04326 -4.03125,-3.09342c-1.03917,-0.043 -2.2257,-0.04199 -3.41536,-0.04199z"></path></g></g></svg>
                                                </g>
                                            </svg>
                                        </span>
                                        <span>Contáctanos por WhatsApp</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>