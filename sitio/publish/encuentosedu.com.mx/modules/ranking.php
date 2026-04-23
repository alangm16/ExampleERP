<div id="app-ranking" class="ranking-container" v-cloak>
        <div class="title-container">
            <div class="title-ranking">
                <h2 class="title"><i class="fa-solid fa-trophy"></i> Ranking MATEA</h2>
                <p>Compite con otros educadores y demuestra tu progreso</p>
            </div>
        </div>
        <div class="filter-container">
            <div class="button-filtro filtros-ranking">
                <button class="btn-general" @click="resetearFiltros">General</button>
                <select class="form-estado" v-model="selectedEstado">
                    <option value="">Todos los estados</option>
                    <option v-for="estado in estadosMexico" :key="estado" :value="estado">
                        {{ estado }}
                    </option>
                </select>
                <select class="form-cupon" v-model="selectedCupon">
                    <option value="">Todas las generaciones</option>
                    <option v-for="cupon in cupones" :key="cupon.ID" :value="cupon.ID">
                        {{ cupon.CUPON }}
                    </option>
                </select>
            </div>
        </div>
        <div class="list-container" v-cloak>
            <div class="ranking-list">
                <div v-for="(user, index) in users"
                     :key="user.ID_USUARIO_PUBLICO || index"
                     :class="['ranking-item',
                              { 'highlighted-current': user.IS_CURRENT_USER },
                              obtenerClaseTopTres(user.POSICION)]">
                    <div class="icon">
                        <img v-if="user.POSICION <= 3" :src="obtenerIconoCorona(user.POSICION)" alt="Insignia">
                        <div v-else class="position-number">{{ user.POSICION }}</div>
                    </div>
                    <div class="user-avatar">
                        <img :src="obtenerUrlAvatar(user.IMAGEN)" :alt="'Foto de ' + user.NOMBRE">
                    </div>
                    <div class="user-info">
                        <h5>
                            <a v-if="user.IS_CURRENT_USER" @click="irAPerfil" class="user-name-link">{{ user.NOMBRE }} <span>(Tú)</span></a>
                            <span v-else>{{ user.NOMBRE }}</span>
                            <span class="badge-insignias" v-if="user.NUM_INSIGNIAS !== undefined && user.NUM_INSIGNIAS !== null">
                                <i class="fa-solid fa-medal"></i> {{ user.NUM_INSIGNIAS || 0 }}
                            </span>
                        </h5>
                        <p>{{ user.INSTITUTO || 'Sin institución' }} <span v-if="user.ESTADO">- {{ user.ESTADO }}</span></p>
                        <p v-if="user.FECHA_INSCRIPCION || user.FECHA_PUNTOS_RECIENTE" class="fecha-puntos" style="font-size: 0.85em; color: #6c757d; margin-top: 4px;">
                            <span v-if="user.FECHA_INSCRIPCION">
                                <i class="fa-solid fa-calendar"></i> Se unió: {{ formatearFechaPuntos(user.FECHA_INSCRIPCION) }}
                            </span>
                            <span v-if="user.FECHA_INSCRIPCION && user.FECHA_PUNTOS_RECIENTE" style="margin: 0 8px;">|</span>
                            <span v-if="user.FECHA_PUNTOS_RECIENTE">
                                <i class="fa-solid fa-clock"></i> Últimos puntos: {{ formatearFechaUltimosPuntos(user.FECHA_PUNTOS_RECIENTE) }}
                            </span>
                        </p>
                    </div>
                    <div class="points">
                        <span class="points-value">{{ user.PUNTOS || 0 }}</span>
                        <span class="points-label">puntos</span>
                    </div>
                </div>
                <div v-if="users.length === 0" class="no-competitors-message" v-cloak>
                    <div class="no-competitors-icon-wrapper">
                        <i class="fa-solid fa-user-group"></i>
                    </div>
                    <h3>¡Aún no hay competidores!</h3>
                    <p>
                        No hay participantes en el ranking con los filtros seleccionados.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>