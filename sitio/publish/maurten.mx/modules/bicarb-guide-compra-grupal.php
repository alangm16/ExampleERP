<body class="main-content-bicarb-selection">
    <main>
        <div class="bicarb-guide-compra-grupal" id="bicarb-guide-compra-grupal">
            <h1>Elección para tus atletas</h1>
            <p>Al elegir el Sistema Bicarb para tus atletas, ten en cuenta el peso del atleta y la sensibilidad de su estómago. Nuestra recomendación es comenzar con una dosis baja (0,20 g/kg) antes de pasar a una dosis media (0,25 g/kg).</p>

            <a class="mt-3 ayudame" href="bicarb-guide-compra-grupal#ayudame-a-elegir">Ayúdame a elegir</a>

            <form method="post" action="" class="mt-3">
                <div>
                    <ul>
                        <li>
                            <div class="d-inline-flex align-items-center" :class="{ 'producto-sin-stock': !tieneExistencias(ids_productos[0]) }">
                                <p :style="{ 'text-decoration': !tieneExistencias(ids_productos[0]) ? 'line-through' : 'none' }">Sistema Bicarb 12</p>

                                <small v-if="!tieneExistencias(ids_productos[0])" class="sin-stock-label m-2 mt-2">AGOTADO</small>
                            </div>
                            <div>
                                <input 
                                    v-model="cantidad_bicarb_12" 
                                    type="number" 
                                    name="cantidad_bicarb_12" 
                                    min="0"
                                    :max="obtenerExistencias(ids_productos[0])"
                                    :disabled="!tieneExistencias(ids_productos[0])"
                                    :class="{ 'input-sin-stock': !tieneExistencias(ids_productos[0]) }"
                                    style="width:60px; margin-left:10px;">
                            </div>
                        </li>
                        <li>
                            <div class="d-inline-flex align-items-center" :class="{ 'producto-sin-stock': !tieneExistencias(ids_productos[1]) }">
                                <p :style="{ 'text-decoration': !tieneExistencias(ids_productos[1]) ? 'line-through' : 'none' }">Sistema Bicarb 15</p>
                                <small  v-if="!tieneExistencias(ids_productos[1])" class="sin-stock-label  m-2 mt-2">AGOTADO</small>
                            </div>
                            <div>
                                <input 
                                    v-model="cantidad_bicarb_15" 
                                    type="number" 
                                    name="cantidad_bicarb_15" 
                                    min="0"
                                    :max="obtenerExistencias(ids_productos[1])"
                                    :disabled="!tieneExistencias(ids_productos[1])"
                                    :class="{ 'input-sin-stock': !tieneExistencias(ids_productos[1]) }"
                                    style="width:60px; margin-left:10px;">
                            </div>
                        </li>
                        <li>
                            <div class="d-inline-flex align-items-center" :class="{ 'producto-sin-stock': !tieneExistencias(ids_productos[2]) }">
                                <p :style="{ 'text-decoration': !tieneExistencias(ids_productos[2]) ? 'line-through' : 'none' }">Sistema Bicarb 19</p>

                                <small v-if="!tieneExistencias(ids_productos[2])" class="sin-stock-label m-2 mt-2">AGOTADO</small>
                            </div>
                            <div>
                                <input 
                                    v-model="cantidad_bicarb_19" 
                                    type="number" 
                                    name="cantidad_bicarb_19" 
                                    min="0"
                                    :max="obtenerExistencias(ids_productos[2])"
                                    :disabled="!tieneExistencias(ids_productos[2])"
                                    :class="{ 'input-sin-stock': !tieneExistencias(ids_productos[2]) }"
                                    style="width:60px; margin-left:10px;">
                            </div>
                        </li>
                        <li>
                            <div class="d-inline-flex align-items-center" :class="{ 'producto-sin-stock': !tieneExistencias(ids_productos[3]) }">
                                <p :style="{ 'text-decoration': !tieneExistencias(ids_productos[3]) ? 'line-through' : 'none' }">Sistema Bicarb 22</p>

                                <small v-if="!tieneExistencias(ids_productos[3])" class="sin-stock-label m-2 mt-2">AGOTADO</small>
                            </div>
                            <div>
                                <input 
                                    v-model="cantidad_bicarb_22" 
                                    type="number" 
                                    name="cantidad_bicarb_22" 
                                    min="0"
                                    :max="obtenerExistencias(ids_productos[3])"
                                    :disabled="!tieneExistencias(ids_productos[3])"
                                    :class="{ 'input-sin-stock': !tieneExistencias(ids_productos[3]) }"
                                    style="width:60px; margin-left:10px;">
                            </div>
                        </li>
                        <li>
                            <div class="d-inline-flex align-items-center" :class="{ 'producto-sin-stock': !tieneExistencias(ids_productos[4]) }">
                                <p :style="{ 'text-decoration': !tieneExistencias(ids_productos[4]) ? 'line-through' : 'none' }">Sistema Bicarb 25</p>

                                <small v-if="!tieneExistencias(ids_productos[4])" class="sin-stock-label m-2 mt-2">AGOTADO</small>
                            </div>
                            <div>
                                <input 
                                    v-model="cantidad_bicarb_25" 
                                    type="number" 
                                    name="cantidad_bicarb_25" 
                                    min="0"
                                    :max="obtenerExistencias(ids_productos[4])"
                                    :disabled="!tieneExistencias(ids_productos[4])"
                                    :class="{ 'input-sin-stock': !tieneExistencias(ids_productos[4]) }"
                                    style="width:60px; margin-left:10px;">
                            </div>
                        </li>
                        <li>
                            <div class="d-inline-flex align-items-center">
                                <p>Total:</p>
                            </div>
                            <div>
                                <p>${{ formatear_total(total_global) }}</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="form-check">
                    <label class="checkbox-custom">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            v-model="mayor_de_edad"
                            :checked="mayor_de_edad"
                            id="checkMayorEdad">
                        <span class="checkmark">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="white">
                                <path d="m6 10 3 3 6-6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                            </svg>
                        </span>
                        Confirmo que esta compra es para un/a atleta mayor de 18 años
                    </label>
                </div>
                <div v-if="!mayor_de_edad" class="alertacheck">
                    <span>
                        Maurten desaconseja el consumo de Bicarb a los menores de 18 años.
                    </span>
                </div>
            </form>

            <button class="mt-2" type="button" @click="agregar_productos_al_carrito">Continuar</button>

            <div id="ayudame-a-elegir" class="d-flex justify-content-center mt-3">
                <img src="assets/images/maurten/bicarb/bicarb-tabla-de-compra-538x1024.webp" alt="">
            </div>
        </div>
    </main>