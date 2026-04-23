<?php 
require "../../functions/apiserver.php";
if(!session_id()) {
    session_start();
}

if(!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != "true")
{
    echo '<script> window.location = "./login";</script>';
    exit();
}

$usuario = $_SESSION['usuario'];
?>

<script>
    var usuario = '<?php echo $usuario; ?>';
</script>

<main class="main-perfil-maurten">
    <div class="perfil-hero-section" id="vue-navbar" v-cloak>
        <div class="container-fluid">
            <div class="perfil-hero-content">
                <div class="perfil-hero-text">
                    <h1>{{ nombre_usuario }}</h1>
                    <p class="hero-subtitle">Bienvenido a tu cuenta</p>
                </div>
                <a href="./login?logout=true" class="btn-logout-hero">
                    <i class="fa fa-sign-out-alt"></i> Cerrar sesión
                </a>
            </div>
        </div>
    </div>

    <section class="perfil-main-section" id="vue-content" v-cloak>
        <div class="container-fluid">
            <div class="perfil-layout">
                <aside class="perfil-sidebar">
                    <nav class="perfil-nav">
                        <button @click="tab_activo = 'pedidos'" :class="tab_activo === 'pedidos' ? 'nav-active' : ''" class="nav-item-maurten">
                            <i class="fa fa-shopping-bag"></i>
                            <span>Mis pedidos</span>
                        </button>
                        <button @click="tab_activo = 'direcciones'" :class="tab_activo === 'direcciones' ? 'nav-active' : ''" class="nav-item-maurten">
                            <i class="fa fa-map-marker-alt"></i>
                            <span>Direcciones</span>
                        </button>
                        <button @click="tab_activo = 'cuenta'" :class="tab_activo === 'cuenta' ? 'nav-active' : ''" class="nav-item-maurten">
                            <i class="fa fa-user-circle"></i>
                            <span>Detalles de la cuenta</span>
                        </button>
                        <button @click="tab_activo = 'password'" :class="tab_activo === 'password' ? 'nav-active' : ''" class="nav-item-maurten">
                            <i class="fa fa-lock"></i>
                            <span>Cambiar contraseña</span>
                        </button>
                    </nav>
                </aside>

                <div class="perfil-content-area">

                        <div v-show="tab_activo === 'pedidos'" class="tab-content-maurten">
                            <div v-if="pedidos.length > 0" class="perfil-pedidos-info">
                                <p>Mostrando {{ cantidad_registros }} de {{ cantidad_total_registros }} pedidos</p>
                            </div>

                        <div v-if="pedidos.length > 0" class="pedidos-table-container">
                            <table class="pedidos-table-maurten">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Fecha</th>
                                        <th>Dirección</th>
                                        <th>Status</th>
                                        <th>Rastreo</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(pedido, index) in pedidos" :key="pedido.ID">
                                        <td>{{ pedido.ID }}</td>
                                        <td>{{ pedido.FECHA_CREACION }}</td>
                                        <td>
                                            {{ formatear_direccion(pedido) }}
                                            <span v-if="pedido.TIPO == 'PICKUP'">Recoger en sucursal</span>
                                        </td>
                                        <td>
                                            <span class="status-badge" :class="pedido.ESTATUS == 'BORRADOR' ? 'status-pending' : pedido.ESTATUS == 'CANCELADO' ? 'status-canceled' : 'status-active'">
                                                {{ pedido.ESTATUS == 'BORRADOR' ? 'PENDIENTE' : pedido.ESTATUS }}
                                            </span>
                                        </td>
                                        <td>{{ pedido.NUMERO_RASTREO ? pedido.NUMERO_RASTREO : 'Sin rastreo' }}</td>
                                        <td>
                                            <div v-if="pedido.ESTATUS == 'BORRADOR'" :class="'btn-group dropdown pedidos-dropdown-container'">
                                                <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" :class="'btn-ver-detalle dropdown-toggle btn-ver-detalle-dropdown-toggle'"> Opciones </button>
                                                <div :class="'dropdown-menu pedidos-dropdown-menu'">
                                                    <a :class="'dropdown-item pedidos-dropdown-item'" @click="show_modal_pedido(pedido.ID)" onmouseover="this.style.backgroundColor='#f5f5f5'" onmouseout="this.style.backgroundColor='transparent'">Ver detalles</a>
                                                    <div :class="'dropdown-divider pedidos-dropdown-divider'"></div>
                                                    <a :class="'dropdown-item pedidos-dropdown-item'" @click="continuar_compra(pedido.ID)" onmouseover="this.style.backgroundColor='#f5f5f5'" onmouseout="this.style.backgroundColor='transparent'">Continuar compra</a>
                                                </div>
                                            </div>
                                            <div v-else-if="pedido.ESTATUS == 'ENVIADO'" :class="'btn-group dropdown pedidos-dropdown-container'">
                                                <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" :class="'btn-ver-detalle dropdown-toggle btn-ver-detalle-dropdown-toggle'"> Opciones </button>
                                                <div :class="'dropdown-menu pedidos-dropdown-menu'">
                                                    <a :class="'dropdown-item pedidos-dropdown-item'" @click="show_modal_pedido(pedido.ID)" onmouseover="this.style.backgroundColor='#f5f5f5'" onmouseout="this.style.backgroundColor='transparent'">Ver detalles</a>
                                                    <div :class="'dropdown-divider pedidos-dropdown-divider'"></div>
                                                    <a :class="'dropdown-item pedidos-dropdown-item'" @click="estatus_entregado(pedido.ID)" onmouseover="this.style.backgroundColor='#f5f5f5'" onmouseout="this.style.backgroundColor='transparent'">Recibi mi pedido</a>
                                                    <div :class="'dropdown-divider pedidos-dropdown-divider'"></div>
                                                    <a v-if="pedido.NUMERO_RASTREO" :class="'dropdown-item pedidos-dropdown-item'" @click="rastrear_pedido(pedido.ID)" onmouseover="this.style.backgroundColor='#f5f5f5'" onmouseout="this.style.backgroundColor='transparent'">Rastrear pedido</a>
                                                </div>
                                            </div>
                                            <button v-else @click="show_modal_pedido(pedido.ID)" class="btn-ver-detalle">Ver detalle</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="pagination-maurten" v-if="total_de_paginas > 1">
                                <div class="pagination-controls">
                                    <select @change="cambiar_cantidad_registros" v-model="cantidad_registros_elegida" class="select-registros-maurten">
                                        <option v-for="item in cantidades_registros" :value="item">{{ item }} registros</option>
                                    </select>
                                </div>
                                <div class="pagination-buttons">
                                    <button @click="mover_pagina(1)" :disabled="pagina_actual == 1" class="btn-page-maurten">
                                        <i class="fa fa-angle-double-left"></i>
                                    </button>
                                    <button @click="mover_pagina(pagina_actual - 1)" :disabled="pagina_actual == 1" class="btn-page-maurten">
                                        <i class="fa fa-angle-left"></i> Anterior
                                    </button>
                                    <span class="page-info">Página {{ pagina_actual }} de {{ total_de_paginas }}</span>
                                    <button @click="mover_pagina(pagina_actual + 1)" :disabled="pagina_actual == total_de_paginas" class="btn-page-maurten">
                                        Siguiente <i class="fa fa-angle-right"></i>
                                    </button>
                                    <button @click="mover_pagina(total_de_paginas)" :disabled="pagina_actual == total_de_paginas" class="btn-page-maurten">
                                        <i class="fa fa-angle-double-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                            <div v-else class="no-pedidos-maurten">
                                <h3>No se han encontrado pedidos</h3>
                                <p>Aún no has realizado ningún pedido</p>
                                <a href="./tienda" class="btn-ir-tienda">Ir a la tienda</a>
                            </div>
                        </div>

                        <div v-show="tab_activo === 'direcciones'" class="tab-content-maurten">
                            <div class="direcciones-subnav">
                                <button @click="subtab_direcciones = 'envio'" :class="subtab_direcciones === 'envio' ? 'subtab-direcciones subtab-active' : 'subtab-direcciones'">
                                    <i class="fa fa-truck"></i>
                                    <span>Direcciones de envío</span>
                                </button>
                                <button @click="subtab_direcciones = 'facturacion'" :class="subtab_direcciones === 'facturacion' ? 'subtab-direcciones subtab-active' : 'subtab-direcciones'">
                                    <i class="fa fa-file-invoice"></i>
                                    <span>Dirección de facturación</span>
                                </button>
                            </div>

                            <div v-show="subtab_direcciones === 'envio'" class="subtab-content-direcciones">
                                <h3>Direcciones de envío</h3>

                                <div v-if="direcciones_envio.length > 0 && direccion_envio_seleccionada_id !== 'nueva'" class="direccion-envio-selector" style="margin-bottom: 30px;">
                                    <label style="display: block; margin-bottom: 10px; font-family: 'MaurtenSans', Helvetica, Arial, sans-serif; font-size: 16px; font-weight: 400; color: var(--primary-color);">Seleccionar dirección:</label>
                                    <select v-model="direccion_envio_seleccionada_id" @change="cargar_direccion_envio_seleccionada()" class="form-control-maurten" style="max-width: 400px;">
                                        <option value="" disabled selected>-- Selecciona una dirección --</option>
                                        <option v-for="dir in direcciones_envio_ordenadas" :key="dir.ID" :value="dir.ID">
                                            {{ obtener_nombre_direccion_envio(dir) }}
                                        </option>
                                    </select>
                                </div>

                                <div v-if="direcciones_envio.length === 0 && !direccion_envio_seleccionada_id" class="no-datos-maurten">
                                    <p>No tienes direcciones de envío guardadas</p>
                                </div>

                                <button v-if="direcciones_envio.length === 0 && !direccion_envio_seleccionada_id" @click="agregar_nueva_direccion_envio()" class="btn-agregar-maurten">
                                    Agregar dirección
                                </button>

                                <button v-if="direcciones_envio.length > 0 && !direccion_envio_seleccionada_id" @click="agregar_nueva_direccion_envio()" class="btn-agregar-maurten" style="margin-bottom: 30px;">
                                    Agregar dirección
                                </button>

                                <div v-if="direccion_envio_seleccionada_id && direccion_envio_seleccionada_id !== 'nueva' && direccion_envio_seleccionada_id !== ''" class="direccion-form-wrapper">
                                    <div class="cuenta-info-grid direccion-form-grid">
                                        <div class="cuenta-info-item">
                                            <label>Estado <span class="text-danger">*</span></label>
                                            <select :class="['form-control-maurten', { 'campo-error': errores_campos_envio.ESTADO }]" v-model="clave_estado_envio" name="state" @change="get_municipios_envio(); validar_campo_estado_envio()">
                                                <option value="" disabled>Selecciona un estado</option>
                                                <option v-for="estado in estados" :key="estado.clave" :value="estado.clave">
                                                    {{ estado.nombre }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Municipio <span class="text-danger">*</span></label>
                                            <select :class="['form-control-maurten', { 'campo-error': errores_campos_envio.MUNICIPIO }]" v-model="clave_municipio_envio" name="municipio" @change="validar_campo_municipio_envio">
                                                <option value="" disabled>Selecciona un municipio</option>
                                                <option v-for="municipio in municipios_envio" :key="municipio.clave" :value="municipio.clave">
                                                    {{ municipio.nombre }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Código postal <span class="text-danger">*</span></label>
                                            <input type="text" v-model="direccion_envio_form.CODIGO_POSTAL" :disabled="!clave_estado_envio" @input="direccion_envio_form.CODIGO_POSTAL = direccion_envio_form.CODIGO_POSTAL.toString().replace(/[^0-9]/g,'').slice(0,5); errores_campos_envio.CODIGO_POSTAL = false" @blur="validar_campo_codigo_postal_envio(); get_colonias_por_cp_envio()" :class="['form-control-maurten', { 'input-perfil-disabled': !clave_estado_envio, 'campo-error': errores_campos_envio.CODIGO_POSTAL }]" list="lista-cp-envio">
                                            <datalist id="lista-cp-envio">
                                                <option v-for="cp in (codigos_cp_envio || [])" :key="cp.CLAVE" :value="cp.CLAVE">{{ cp.ESTADO }} </option>
                                            </datalist>
                                            <small class="form-text-maurten" v-if="clave_estado_envio">Ingrese 5 caracteres, solo números</small>
                                            <span v-if="!codigo_postal_valido_envio" class="text-danger pequeño-maurten">{{ mensaje_codigo_postal_envio }}</span>
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Colonia <span class="text-danger">*</span></label>
                                            <select :class="['form-control-maurten', { 'campo-error': errores_campos_envio.COLONIA }]" v-model="clave_colonia_envio" name="colonia" @change="validar_campo_colonia_envio" :disabled="!direccion_envio_form.CODIGO_POSTAL || direccion_envio_form.CODIGO_POSTAL.length !== 5">
                                                <option value="" disabled>Selecciona una colonia</option>
                                                <option v-for="colonia in colonias_envio" :key="colonia.CLAVE" :value="colonia.CLAVE">
                                                    {{ colonia.NOMBRE_ASENTAMIENTO }}
                                                </option>
                                            </select>
                                            <small class="form-text-maurten" v-if="!direccion_envio_form.CODIGO_POSTAL || direccion_envio_form.CODIGO_POSTAL.length !== 5">Primero ingresa el código postal</small>
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Calle <span class="text-danger">*</span></label>
                                            <input type="text" v-model="direccion_envio_form.CALLE" :class="['form-control-maurten', { 'campo-error': errores_campos_envio.CALLE }]" @input="errores_campos_envio.CALLE = false" @blur="validar_campo_calle_envio" maxlength="50">
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Número externo <span class="text-danger">*</span></label>
                                            <input type="text" v-model="direccion_envio_form.NUMERO_EXTERNO" :class="['form-control-maurten', { 'campo-error': errores_campos_envio.NUMERO_EXTERNO }]" @input="errores_campos_envio.NUMERO_EXTERNO = false" @blur="validar_campo_numero_externo_envio" maxlength="20">
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Número interno (opcional)</label>
                                            <input type="text" v-model="direccion_envio_form.NUMERO_INTERNO" class="form-control-maurten" maxlength="20">
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Entre calle 1 <span class="text-danger">*</span></label>
                                            <input type="text" v-model="direccion_envio_form.CALLE_1" class="form-control-maurten" maxlength="50">
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Entre calle 2 <span class="text-danger">*</span></label>
                                            <input type="text" v-model="direccion_envio_form.CALLE_2" class="form-control-maurten" maxlength="50">
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>¿Esta será tu dirección principal de envío? <span class="text-danger">*</span></label>
                                            <select v-model="direccion_envio_form.PREDETERMINADA" class="form-control-maurten">
                                                <option :value="1">Sí</option>
                                                <option :value="0">No</option>
                                            </select>
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Referencias <span class="text-danger">*</span></label>
                                            <textarea v-model="direccion_envio_form.REFERENCIAS" :class="['form-control-maurten', { 'campo-error': errores_campos_envio.REFERENCIAS }]" @input="errores_campos_envio.REFERENCIAS = false" @blur="validar_campo_referencias_envio" maxlength="150" placeholder="Referencias adicionales para la entrega" rows="3" required></textarea>
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Indicaciones del pedido (opcional)</label>
                                            <textarea v-model="direccion_envio_form.INDICACIONES" class="form-control-maurten" maxlength="150" placeholder="Indicaciones adicionales para la entrega" rows="3"></textarea>
                                        </div>
                                    </div>

                                    <div class="direccion-form-actions">
                                        <button type="button" @click="actualizar_direccion_envio" class="btn-guardar-maurten">
                                            Actualizar dirección
                                        </button>
                                        <button type="button" @click="agregar_nueva_direccion_envio" class="btn-agregar-maurten">
                                            Agregar dirección
                                        </button>
                                        <button type="button" @click="eliminar_direccion_envio" class="btn-agregar-maurten">
                                            Eliminar dirección
                                        </button>
                                    </div>
                                </div>

                                <div v-if="direccion_envio_seleccionada_id === 'nueva'" class="direccion-form-wrapper">
                                    <div class="cuenta-info-grid direccion-form-grid">
                                        <div class="cuenta-info-item">
                                            <label>Estado <span class="text-danger">*</span></label>
                                            <select :class="['form-control-maurten', { 'campo-error': errores_campos_envio.ESTADO }]" v-model="clave_estado_envio" name="state" @change="get_municipios_envio(); validar_campo_estado_envio()">
                                                <option value="" disabled>Selecciona un estado</option>
                                                <option v-for="estado in estados" :key="estado.clave" :value="estado.clave">
                                                    {{ estado.nombre }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Municipio <span class="text-danger">*</span></label>
                                            <select :class="['form-control-maurten', { 'campo-error': errores_campos_envio.MUNICIPIO }]" v-model="clave_municipio_envio" name="municipio" @change="validar_campo_municipio_envio">
                                                <option value="" disabled>Selecciona un municipio</option>
                                                <option v-for="municipio in municipios_envio" :key="municipio.clave" :value="municipio.clave">
                                                    {{ municipio.nombre }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Código postal <span class="text-danger">*</span></label>
                                            <input type="text" v-model="direccion_envio_form.CODIGO_POSTAL" :disabled="!clave_estado_envio" @input="direccion_envio_form.CODIGO_POSTAL = direccion_envio_form.CODIGO_POSTAL.toString().replace(/[^0-9]/g,'').slice(0,5); errores_campos_envio.CODIGO_POSTAL = false" @blur="validar_campo_codigo_postal_envio(); get_colonias_por_cp_envio()" :class="['form-control-maurten', { 'input-perfil-disabled': !clave_estado_envio, 'campo-error': errores_campos_envio.CODIGO_POSTAL }]" list="lista-cp-envio">
                                            <datalist id="lista-cp-envio">
                                                <option v-for="cp in (codigos_cp_envio || [])" :key="cp.CLAVE" :value="cp.CLAVE">{{ cp.ESTADO }} </option>
                                            </datalist>
                                            <small class="form-text-maurten" v-if="clave_estado_envio">Ingrese 5 caracteres, solo números</small>
                                            <span v-if="!codigo_postal_valido_envio" class="text-danger pequeño-maurten">{{ mensaje_codigo_postal_envio }}</span>
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Colonia <span class="text-danger">*</span></label>
                                            <select :class="['form-control-maurten', { 'campo-error': errores_campos_envio.COLONIA }]" v-model="clave_colonia_envio" name="colonia" @change="validar_campo_colonia_envio" :disabled="!direccion_envio_form.CODIGO_POSTAL || direccion_envio_form.CODIGO_POSTAL.length !== 5">
                                                <option value="" disabled>Selecciona una colonia</option>
                                                <option v-for="colonia in colonias_envio" :key="colonia.CLAVE" :value="colonia.CLAVE">
                                                    {{ colonia.NOMBRE_ASENTAMIENTO }}
                                                </option>
                                            </select>
                                            <small class="form-text-maurten" v-if="!direccion_envio_form.CODIGO_POSTAL || direccion_envio_form.CODIGO_POSTAL.length !== 5">Primero ingresa el código postal</small>
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Calle <span class="text-danger">*</span></label>
                                            <input type="text" v-model="direccion_envio_form.CALLE" :class="['form-control-maurten', { 'campo-error': errores_campos_envio.CALLE }]" @input="errores_campos_envio.CALLE = false" @blur="validar_campo_calle_envio" maxlength="50">
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Número externo <span class="text-danger">*</span></label>
                                            <input type="text" v-model="direccion_envio_form.NUMERO_EXTERNO" :class="['form-control-maurten', { 'campo-error': errores_campos_envio.NUMERO_EXTERNO }]" @input="errores_campos_envio.NUMERO_EXTERNO = false" @blur="validar_campo_numero_externo_envio" maxlength="20">
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Número interno (opcional)</label>
                                            <input type="text" v-model="direccion_envio_form.NUMERO_INTERNO" class="form-control-maurten" maxlength="20">
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Entre calle 1 <span class="text-danger">*</span></label>
                                            <input type="text" v-model="direccion_envio_form.CALLE_1" class="form-control-maurten" maxlength="50">
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Entre calle 2 <span class="text-danger">*</span></label>
                                            <input type="text" v-model="direccion_envio_form.CALLE_2" class="form-control-maurten" maxlength="50">
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>¿Esta será tu dirección principal de envío? <span class="text-danger">*</span></label>
                                            <select v-model="direccion_envio_form.PREDETERMINADA" class="form-control-maurten">
                                                <option :value="1">Sí</option>
                                                <option :value="0">No</option>
                                            </select>
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Referencias <span class="text-danger">*</span></label>
                                            <textarea v-model="direccion_envio_form.REFERENCIAS" :class="['form-control-maurten', { 'campo-error': errores_campos_envio.REFERENCIAS }]" @input="errores_campos_envio.REFERENCIAS = false" @blur="validar_campo_referencias_envio" maxlength="150" placeholder="Referencias adicionales para la entrega" rows="3" required></textarea>
                                        </div>
                                        <div class="cuenta-info-item">
                                            <label>Indicaciones del pedido (opcional)</label>
                                            <textarea v-model="direccion_envio_form.INDICACIONES" class="form-control-maurten" maxlength="150" placeholder="Indicaciones adicionales para la entrega" rows="3"></textarea>
                                        </div>
                                    </div>

                                    <div class="direccion-form-actions">
                                        <button type="button" @click="guardar_direccion_envio" class="btn-guardar-maurten">
                                            Guardar dirección
                                        </button>
                                        <button type="button" @click="cancelar_form_direccion_envio" class="btn-agregar-maurten">
                                            Cancelar
                                        </button>
                                    </div>
                                </div>

                            </div>

                            <div v-show="subtab_direcciones === 'facturacion'" class="subtab-content-direcciones">
                                <h3>Dirección de facturación</h3>

                            <div v-if="mostrar_form_direccion" class="direccion-form-wrapper">
                                <div class="cuenta-info-grid direccion-form-grid">
                                    <div class="cuenta-info-item">
                                        <label>RFC <span class="text-danger">*</span></label>
                                        <input type="text" v-model="direccion_form.RFC" :class="['form-control-maurten', { 'campo-error': errores_campos.RFC }]" @input="direccion_form.RFC = direccion_form.RFC.toUpperCase().replace(/[^A-Z0-9]/g,'').slice(0,13); errores_campos.RFC = false" @blur="validar_campo_rfc">
                                        <small class="form-text-maurten">Mínimo 12 caracteres, solo letras y números</small>
                                    </div>
                                    <div class="cuenta-info-item">
                                        <label>Estado <span class="text-danger">*</span></label>
                                        <select :class="['form-control-maurten', { 'campo-error': errores_campos.ESTADO }]" v-model="clave_estado" name="state" @change="get_municipios(); validar_campo_estado()">
                                            <option value="" disabled>Selecciona un estado</option>
                                            <option v-for="estado in estados" :key="estado.clave" :value="estado.clave">
                                                {{ estado.nombre }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="cuenta-info-item">
                                        <label>Municipio <span class="text-danger">*</span></label>
                                        <select :class="['form-control-maurten', { 'campo-error': errores_campos.MUNICIPIO }]" v-model="clave_municipio" name="municipio" @change="validar_campo_municipio">
                                            <option value="" disabled>Selecciona un municipio</option>
                                            <option v-for="municipio in municipios" :key="municipio.clave" :value="municipio.clave">
                                                {{ municipio.nombre }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="cuenta-info-item">
                                        <label>Código postal <span class="text-danger">*</span></label>
                                        <input type="text" v-model="direccion_form.CODIGO_POSTAL" :disabled="!clave_estado" @input="direccion_form.CODIGO_POSTAL = direccion_form.CODIGO_POSTAL.toString().replace(/[^0-9]/g,'').slice(0,5); errores_campos.CODIGO_POSTAL = false" @blur="validar_campo_codigo_postal(); get_colonias_por_cp()" :class="['form-control-maurten', { 'input-perfil-disabled': !clave_estado, 'campo-error': errores_campos.CODIGO_POSTAL }]" list="lista-cp-facturacion">
                                        <datalist id="lista-cp-facturacion">
                                            <option v-for="cp in codigos_cp" :key="cp.CLAVE" :value="cp.CLAVE">{{ cp.ESTADO }} </option>
                                        </datalist>
                                        <small class="form-text-maurten" v-if="clave_estado">Ingrese 5 caracteres, solo números</small>
                                        <span v-if="!codigo_postal_valido" class="text-danger pequeño-maurten">{{ mensaje_codigo_postal }}</span>
                                    </div>
                                    <div class="cuenta-info-item">
                                        <label>Colonia <span class="text-danger">*</span></label>
                                        <select :class="['form-control-maurten', { 'campo-error': errores_campos.COLONIA }]" v-model="clave_colonia" name="colonia" @change="validar_campo_colonia" :disabled="!direccion_form.CODIGO_POSTAL || direccion_form.CODIGO_POSTAL.length !== 5">
                                            <option value="" disabled>Selecciona una colonia</option>
                                            <option v-for="colonia in colonias" :key="colonia.CLAVE" :value="colonia.CLAVE">
                                                {{ colonia.NOMBRE_ASENTAMIENTO }}
                                            </option>
                                        </select>
                                        <small class="form-text-maurten" v-if="!direccion_form.CODIGO_POSTAL || direccion_form.CODIGO_POSTAL.length !== 5">Primero ingresa el código postal</small>
                                    </div>
                                    <div class="cuenta-info-item">
                                        <label>Calle <span class="text-danger">*</span></label>
                                        <input type="text" v-model="direccion_form.CALLE" :class="['form-control-maurten', { 'campo-error': errores_campos.CALLE }]" @input="errores_campos.CALLE = false" @blur="validar_campo_calle" maxlength="50">
                                    </div>
                                    <div class="cuenta-info-item">
                                        <label>Número externo <span class="text-danger">*</span></label>
                                        <input type="text" v-model="direccion_form.NUMERO_EXTERNO" :class="['form-control-maurten', { 'campo-error': errores_campos.NUMERO_EXTERNO }]" @input="errores_campos.NUMERO_EXTERNO = false" @blur="validar_campo_numero_externo" maxlength="20">
                                    </div>
                                    <div class="cuenta-info-item">
                                        <label>Número interno (opcional)</label>
                                        <input type="text" v-model="direccion_form.NUMERO_INTERNO" class="form-control-maurten" maxlength="20">
                                    </div>
                                </div>

                                <div class="direccion-form-actions">
                                    <button v-if="!esta_editando_direccion"
                                        type="button"
                                        @click="guardar_direccion"
                                        class="btn-guardar-maurten">
                                        Guardar dirección
                                    </button>

                                    <button v-else
                                        type="button"
                                        @click="actualizar_direccion"
                                        class="btn-guardar-maurten">
                                        Actualizar dirección
                                    </button>

                                    <button type="button" v-if="!esta_editando_direccion"
                                        @click="cancelar_form_direccion"
                                        class="btn-agregar-maurten">
                                        Cancelar
                                    </button>
                                </div>
                            </div>

                            <div class="no-datos-maurten" v-if="direcciones.length === 0 && !mostrar_form_direccion">
                                <p>No tienes direcciones de facturación guardadas</p>
                            </div>

                            <button v-if="direcciones.length === 0 && !mostrar_form_direccion"
                                @click="agregar_direccion()"
                                class="btn-agregar-maurten">
                                Agregar dirección
                            </button>
                            </div>
                        </div>

                        <div v-show="tab_activo === 'cuenta'" class="tab-content-maurten">
                            <h3>Detalles de la cuenta</h3>
                            <div class="cuenta-info-grid">
                                <div class="cuenta-info-item">
                                    <label>Nombre completo <span class="text-danger">*</span></label>
                                    <input type="text" v-model="datos_usuario.NOMBRE" :class="['form-control-maurten', { 'campo-error': errores_campos_cuenta.NOMBRE }]" @input="limpiar_error_nombre" @blur="validar_campo_nombre" maxlength="100">
                                    <small class="form-text-maurten">Mínimo 2 caracteres</small>
                                </div>
                                <div class="cuenta-info-item">
                                    <label>Apellidos <span class="text-danger">*</span></label>
                                    <input type="text" v-model="datos_usuario.APELLIDOS" :class="['form-control-maurten', { 'campo-error': errores_campos_cuenta.APELLIDOS }]" @input="limpiar_error_apellidos" @blur="validar_campo_apellidos" maxlength="100">
                                    <small class="form-text-maurten">Debe tener al menos 2 palabras</small>
                                </div>
                                <div class="cuenta-info-item">
                                    <label>Correo electrónico</label>
                                    <input type="email" v-model="datos_usuario.EMAIL" class="form-control-maurten" readonly>
                                </div>
                                <div class="cuenta-info-item">
                                    <label>Teléfono <span class="text-danger">*</span></label>
                                    <input type="text" v-model="datos_usuario.TELEFONO" :class="['form-control-maurten', { 'campo-error': errores_campos_cuenta.TELEFONO }]" @input="limpiar_error_telefono" @blur="validar_campo_telefono" maxlength="15" placeholder="10 dígitos mínimo">
                                    <small class="form-text-maurten">Entre 10 y 15 dígitos</small>
                                </div>
                            </div>
                            <button @click="actualizar_datos()" class="btn-guardar-maurten">Guardar cambios</button>
                        </div>

                        <div v-show="tab_activo === 'password'" class="tab-content-maurten">
                            <h3>Cambiar contraseña</h3>
                            <form @submit.prevent="cambiar_password()" class="cambiar-password-form">
                                <div class="cuenta-info-item">
                                    <label for="password_actual">Contraseña actual</label>
                                    <div class="password-input-container">
                                        <input :type="mostrar_password_actual ? 'text' : 'password'" id="password_actual" v-model="password_actual" class="form-control-maurten" autocomplete="current-password">
                                        <button type="button" @click="mostrar_password_actual = !mostrar_password_actual" class="btn-toggle-password">
                                            <i :class="mostrar_password_actual ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="cuenta-info-item">
                                    <label for="password_nueva">Nueva contraseña</label>
                                    <div class="password-input-container">
                                        <input :type="mostrar_password_nueva ? 'text' : 'password'" id="password_nueva" v-model="password_nueva" class="form-control-maurten" autocomplete="new-password">
                                        <button type="button" @click="mostrar_password_nueva = !mostrar_password_nueva" class="btn-toggle-password">
                                            <i :class="mostrar_password_nueva ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                                        </button>
                                    </div>
                                    <small class="form-text-maurten">Mínimo 8 caracteres, incluir mayúscula y número</small>
                                </div>
                                <div class="cuenta-info-item">
                                    <label for="password_confirmar">Confirmar nueva contraseña</label>
                                    <div class="password-input-container">
                                        <input :type="mostrar_password_confirmar ? 'text' : 'password'" id="password_confirmar" v-model="password_confirmar" class="form-control-maurten" autocomplete="new-password">
                                        <button type="button" @click="mostrar_password_confirmar = !mostrar_password_confirmar" class="btn-toggle-password">
                                            <i :class="mostrar_password_confirmar ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="submit" class="btn-guardar-maurten">Cambiar contraseña</button>
                            </form>
                        </div>
                </div>
            </div>
        </div>
    </section>
</main>

<div class="modal-overlay-maurten" id="modalverpedido" v-cloak @click.self="cerrar_modal">
    <div class="modal-container-maurten">
        <div class="modal-header-maurten">
            <h2>Pedido #{{ id_pedido }}</h2>
            <button @click="cerrar_modal" class="btn-close-modal-maurten">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="modal-body-maurten">
            <div class="pedido-detalle-grid">
                <div class="pedido-detalle-col">
                    <h3 v-if="pedido_detalle.TIPO == 'ENVÍO'">Detalle de envío</h3>
                    <h3 v-else>Detalle de recepción</h3>
                    <div v-if="pedido_detalle.TIPO == 'ENVÍO'" class="detalle-info">
                        <p><strong>Estado:</strong> {{ pedido_detalle.ESTADO }}</p>
                        <p><strong>Municipio:</strong> {{ pedido_detalle.MUNICIPIO }}</p>
                        <p><strong>Colonia:</strong> {{ pedido_detalle.COLONIA }}</p>
                        <p><strong>Calle:</strong> {{ pedido_detalle.CALLE }}</p>
                        <p v-if="pedido_detalle.NUMERO_INTERNO"><strong>No. Interior:</strong> {{ pedido_detalle.NUMERO_INTERNO }}</p>
                        <p><strong>No. Exterior:</strong> {{ pedido_detalle.NUMERO_EXTERNO }}</p>
                        <p><strong>Código Postal:</strong> {{ pedido_detalle.CODIGO_POSTAL }}</p>
                        <p><strong>Referencias:</strong> {{ pedido_detalle.REFERENCIAS }}</p>
                        <p><strong>Fecha de creación:</strong> {{ pedido_detalle.FECHA_CREACION }}</p>
                    </div>
                    <div v-else class="detalle-info">
                        <p><strong>Sucursal:</strong> {{ pedido_detalle.NOMBRE_ALMACEN }}</p>
                        <p><strong>Dirección:</strong> Recoger en sucursal</p>
                        <p><strong>Fecha de creación:</strong> {{ pedido_detalle.FECHA_CREACION }}</p>
                    </div>
                </div>
                <div class="pedido-detalle-col">
                    <h3>Detalle del cliente</h3>
                    <div class="detalle-info">
                        <p><strong>Cliente:</strong> {{ pedido_detalle.NOMBRE_CLIENTE }}</p>
                        <p><strong>Email:</strong> {{ pedido_detalle.EMAIL }}</p>
                        <p><strong>Teléfono:</strong> {{ pedido_detalle.TELEFONO }}</p>
                        <p><strong>Estatus:</strong> {{ pedido_detalle.ESTATUS == 'BORRADOR' ? 'PENDIENTE' : pedido_detalle.ESTATUS }}</p>
                        <p><strong>Tipo de envío:</strong> {{ pedido_detalle.TIPO }}</p>
                    </div>
                </div>
            </div>

            <div class="productos-pedido-table">
                <h3>Productos del pedido</h3>
                <table class="table-modal-maurten">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th v-if="pedido_detalle.CUPON">Cupon aplicado</th>
                            <th v-if="pedido_detalle.CUPON">Valor del cupón</th>
                            <th>Precio unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="producto in pedido_productos" :key="producto.ID">
                            <td>{{ producto.NOMBRE_PRODUCTO }}</td>
                            <td>{{ producto.CANTIDAD }}</td>
                            <td v-if="pedido_detalle.CUPON">{{ pedido_detalle.CUPON }}</td>
                            <td v-if="pedido_detalle.CUPON">{{ pedido_detalle.TIPO_CUPON == 'Porcentaje' ? pedido_detalle.VALOR_CUPON + '%' : global_numero_a_moneda_mxn(pedido_detalle.VALOR_CUPON)}}</td>
                            <td>{{ global_numero_a_moneda_mxn(producto.PRECIO_REFERENCIA) }}</td>
                            <td>{{ global_numero_a_moneda_mxn(producto.SUBTOTAL) }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                    <tr>
                        <td :colspan="pedido_detalle.CUPON ? 5 : 3" class="text-right"><strong>Subtotal</strong></td>
                        <td><strong>{{ global_numero_a_moneda_mxn(pedido_detalle.SUBTOTAL) }}</strong></td>
                    </tr>
                    <tr v-if="pedido_detalle.COSTO_ENVIO > 0">
                        <td :colspan="pedido_detalle.CUPON ? 5 : 3" class="text-right"><strong>Costo de envío</strong></td>
                        <td><strong>{{ global_numero_a_moneda_mxn(pedido_detalle.COSTO_ENVIO) }}</strong></td>
                    </tr>
                    <tr v-if="pedido_detalle.CUPON && pedido_detalle.DESCUENTO_CUPON">
                        <td :colspan="pedido_detalle.CUPON ? 5 : 3" class="text-right"><strong>Descuento</strong></td>
                        <td><strong>-{{ global_numero_a_moneda_mxn(pedido_detalle.DESCUENTO_CUPON) }}</strong></td>
                    </tr>
                    <tr class="total-row">
                        <td :colspan="pedido_detalle.CUPON ? 5 : 3" class="text-right"><strong>Total</strong></td>
                        <td><strong>{{ global_numero_a_moneda_mxn(pedido_detalle.TOTAL) }}</strong></td>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="modal-footer-maurten">
            <button @click="cerrar_modal" class="btn-cerrar-modal">Cerrar</button>
        </div>
    </div>
</div>