<div id="menu-header" class="menu"     :class="[
        showMenu ? 'fadeRightIn' : 'close',
        isSimpleMenu === false ? 'menu--notificaciones' : 'menu--perfil'
    ]">
    <div class="menu-header" :class="isSimpleMenu === false ? 'menu-header--notifications' : 'menu-header--profile'">
       <div v-if="isSimpleMenu === false" class="menu-header__content">
            <div class="menu-header__top">
                            <div class="menu-header__user">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="#F1928D" stroke="#F1928D" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bell">
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                </svg>
                <p>Notificaciones</p>
                    <span class="menu-header__notification-count" v-if="unreadNotificationsCount > 0">{{unreadNotificationsCount}}</span>
                </div>
                <button class="mark-all-read-btn" @click="markAllAsRead" v-if="unreadNotificationsCount > 0">Marcar todas como leídas</button>
            </div>
        </div>

        <a v-else href="<?php echo $ref_rel ?>mis-articulos" class="menu-header__content">
            <div class="menu-header__img">
                <img :src="fotoPerfil ? `${fotoPerfil}` : './assets/images/perfil.svg'" alt="" style=" position: relative;
                display: inline-block;
                width: 40.26px;
                height: 40.26px;
                overflow: hidden;
                background-size: cover;
                background-position: center;
                border-radius: 0;
                border-radius: 50%;">
            </div>
            <div class="menu-header__user">
                <p>{{ bloguiUser && bloguiUser.NOMBRE ? bloguiUser.NOMBRE : 'Usuario' }}</p>
                <span v-if="!esUsuarioActivo" style="display:inline-block; margin-top:4px; font-size:12px; color:#8e8e8e; background:#eeeeee; padding:4px 8px; border-radius:14px;">Cuenta inactiva</span>
            </div>
        </a>
    </div>

    <!-- Body con condicional -->
    <div class="menu-body">
    <div v-if="isSimpleMenu === false" class="notifications-container">
        <div
        v-for="(section, sIndex) in sections"
        :key="sIndex"
        v-if="section.list.length > 0"
        class="notifications-section"
        >
        <h3 class="section-title">{{ section.title }}</h3>
        <div
            v-for="(notification, index) in section.list"
            :key="`${section.prefix}-${index}`"
            class="notification-item"
        >
            <!-- comment / reply / like-comment -->
            <a
            v-if="notification.TIPO === 'comment' || notification.TIPO === 'reply' || notification.TIPO === 'like-comment'"
            :href="`${ref_rel}articulo?id=${notification.ARTICLE_ID}&edit=false#comentario-${notification.COMMENT_ID}`"
            :class="['notification-link', { unread: notification.VISTO != 1 }]"
            @click="markNotificationAsRead(notification)"
            >
            <div class="notification-avatar">
                <img
                :src="notification.USER_FOTO_PERFIL ? global_reposerver + '/public/' + notification.USER_FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                :alt="`imagen del usuario ${notification.USER_USUARIO}`"
                />
            </div>
            <div class="notification-info">
                <div class="notification-type">
                <span v-html="getNotificationIcon(notification)"></span>
                <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                    {{ getNotificationTitle(notification) }}
                </span>
                </div>
                <div class="notification-text">
                <p class="notification-description">
                    <strong>{{ notification.USER_USUARIO }}</strong>
                    <span v-html="getNotificationText(notification)"></span>
                </p>
                </div>
                <div class="notification-time">
                <span>{{ getTimeText(notification) }}</span>
                </div>
            </div>
            </a>

            <!-- mention -->
            <a
            v-else-if="notification.TIPO === 'mention-blogui' || notification.TIPO === 'mention-blogui-comment' || notification.TIPO === 'mention-user' || notification.TIPO === 'mention-user-comment'"
            :href="`${ref_rel}articulo?id=${notification.ARTICLE_ID}&edit=false${notification.TIPO === 'mention-blogui-comment' || notification.TIPO === 'mention-user-comment' ? '#comentario-' + notification.COMMENT_ID : ''}`"
            :class="['notification-link', { unread: notification.VISTO != 1 }]"
            @click="markNotificationAsRead(notification)"
            >
            <div class="notification-avatar">
                <img
                :src="notification.USER_FOTO_PERFIL ? global_reposerver + '/public/' + notification.USER_FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                :alt="`imagen del usuario ${notification.USER_USUARIO}`"
                />
            </div>
            <div class="notification-info">
                <div class="notification-type">
                <span v-html="getNotificationIcon(notification)"></span>
                <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                    {{ getNotificationTitle(notification) }}
                </span>
                </div>
                <div class="notification-text">
                <p class="notification-description">
                    <strong>{{ notification.USER_USUARIO }}</strong>
                    <span v-html="getNotificationText(notification)"></span>
                </p>
                </div>
                <div class="notification-time">
                <span>{{ getTimeText(notification) }}</span>
                </div>
            </div>
            </a>

            <!-- like -->
            <a
            v-else-if="notification.TIPO === 'like'"
            :href="`${ref_rel}articulo?id=${notification.ARTICLE_ID || notification.ORIGINAL_ID}&edit=false`"
            :class="['notification-link', { unread: notification.VISTO != 1 }]"
            @click="markNotificationAsRead(notification)"
            >
            <div class="notification-avatar">
                <img
                :src="notification.USER_FOTO_PERFIL ? global_reposerver + '/public/' + notification.USER_FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                :alt="`imagen del usuario ${notification.USER_USUARIO}`"
                />
            </div>
            <div class="notification-info">
                <div class="notification-type">
                <span v-html="getNotificationIcon(notification)"></span>
                <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                    {{ getNotificationTitle(notification) }}
                </span>
                </div>
                <div class="notification-text">
                <p class="notification-description">
                    <strong>{{ notification.USER_USUARIO }}</strong>
                    <span v-html="getNotificationText(notification)"></span>
                </p>
                </div>
                <div class="notification-time">
                <span>{{ getTimeText(notification) }}</span>
                </div>
            </div>
            </a>
            
            <!-- approved-category -->
            <a 
                v-else-if="notification.TIPO === 'approved-category'"
                :href="getApprovedCategoryLink(notification)"
                :class="['notification-link', { unread: notification.VISTO != 1 }]"
                @click="markNotificationAsRead(notification)"
            >
                <div class="notification-avatar">
                    <img
                        :src="notification.USER_FOTO_PERFIL ? global_reposerver + '/public/' + notification.USER_FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                        :alt="`imagen del usuario ${notification.USER_USUARIO}`"
                    />
                </div>
                <div class="notification-info">
                    <div class="notification-type">
                        <span v-html="getNotificationIcon(notification)"></span>
                        <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                            {{ getNotificationTitle(notification) }}
                        </span>
                    </div>
                    <div class="notification-text">
                        <p class="notification-description">
                            <span v-html="getNotificationText(notification)"></span>
                        </p>
                    </div>
                    <div class="notification-time">
                        <span>{{ getTimeText(notification) }}</span>
                    </div>
                </div>
            </a>

            <!-- follower-new-category -->
            <a 
                v-else-if="notification.TIPO === 'follower-new-category'"
                :href="`${ref_rel}perfil?id=${notification.FROM_USER}&categoria=${notification.CATEGORIA_ID}`"
                :class="['notification-link', { unread: notification.VISTO != 1 }]"
                @click="markNotificationAsRead(notification)"
            >
                <div class="notification-avatar">
                    <img
                        :src="notification.USER_FOTO_PERFIL ? global_reposerver + '/public/' + notification.USER_FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                        :alt="`imagen del usuario ${notification.USER_USUARIO}`"
                    />
                </div>
                <div class="notification-info">
                    <div class="notification-type">
                        <span v-html="getNotificationIcon(notification)"></span>
                        <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                            {{ getNotificationTitle(notification) }}
                        </span>
                    </div>
                    <div class="notification-text">
                        <p class="notification-description">
                            <strong>{{ notification.USER_USUARIO }}</strong>
                            <span v-html="getNotificationText(notification)"></span>
                        </p>
                    </div>
                    <div class="notification-time">
                        <span>{{ getTimeText(notification) }}</span>
                    </div>
                </div>
            </a>

            <!-- request-access -->
            <a
            v-else-if="notification.TIPO === 'request-access'"
            :href="`${ref_rel}articulo?id=${notification.ARTICLE_ID || notification.ID_ARTICLE}`"
            :class="['notification-link', { unread: notification.VISTO != 1 }]"
            @click="markNotificationAsRead(notification)"
            >
            <div class="notification-avatar">
                <img
                :src="notification.USER_FOTO_PERFIL ? global_reposerver + '/public/' + notification.USER_FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                :alt="`imagen del usuario ${notification.USER_USUARIO}`"
                />
            </div>
            <div class="notification-info">
                <div class="notification-type">
                <span v-html="getNotificationIcon(notification)"></span>
                <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                    {{ getNotificationTitle(notification) }}
                </span>
                </div>
                <div class="notification-text">
                <p class="notification-description">
                    <strong>{{ notification.USER_USUARIO }}</strong>
                    <span v-html="getNotificationText(notification)"></span>
                </p>
                </div>
                <div class="notification-time">
                <span>{{ getTimeText(notification) }}</span>
                </div>
            </div>
            </a>

            <!-- follow -->
            <a
            v-else-if="notification.TIPO === 'follow'"
            :href="`${ref_rel}perfil?id=${notification.FROM_USER}`"
            :class="['notification-link', { unread: notification.VISTO != 1 }]"
            @click="markNotificationAsRead(notification)"
            >
            <div class="notification-avatar">
                <img
                :src="notification.USER_FOTO_PERFIL ? global_reposerver + '/public/' + notification.USER_FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                :alt="`imagen del usuario ${notification.USUARIO}`"
                />
            </div>
            <div class="notification-info">
                <div class="notification-type">
                <span v-html="getNotificationIcon(notification)"></span>
                <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                    {{ getNotificationTitle(notification) }}
                </span>
                </div>
                <div class="notification-text">
                <p class="notification-description">
                    <strong>{{ notification.USER_USUARIO }}</strong>
                    <span v-html="getNotificationText(notification)"></span>
                </p>
                </div>
                <div class="notification-time">
                <span>{{ getTimeText(notification) }}</span>
                </div>
            </div>
            </a>
            <!-- BloguiChallenge -->
            <a
                v-else-if="notification.TIPO === 'challenge-inscription' || notification.TIPO === 'challenge-notification'
                || notification.TIPO === 'challenge-podium' || notification.TIPO === 'challenge-ended'
                || notification.TIPO === 'challenge-first-reminder' || notification.TIPO === 'challenge-second-reminder'"
                :href="getChallengeNotificationLink(notification)"
                :class="['notification-link', { unread: notification.VISTO != 1 }]"
                @click.prevent="handleChallengeNotificationClick(notification)"
            >
            <div class="notification-avatar">
                <img
                src='./assets/images/Telegram_Share.png'
                :alt="`Blogui`"
                />
            </div>
            <div class="notification-info">
                <div class="notification-type">
                <span v-html="getNotificationIcon(notification)"></span>
                <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                    {{ getNotificationTitle(notification) }}
                </span>
                </div>
                <div class="notification-text">
                <p class="notification-description">
                    <strong>{{ notification.TITULO }}:</strong>
                    <span v-html="getNotificationText(notification)"></span>
                </p>
                </div>
                <div class="notification-time">
                <span>{{ getTimeText(notification) }}</span>
                </div>
            </div>
            </a>
            <!-- Blogui -->
            <a
                v-else-if="notification.TIPO === 'blogui-published' || notification.TIPO === 'blogui-published-bc'"
                :href="`${ref_rel}articulo?id=${notification.ARTICLE_ID || notification.ID_ARTICLE}&edit=false`"
                :class="['notification-link', { unread: notification.VISTO != 1 }]"
                @click="markNotificationAsRead(notification)"
            >
            <div class="notification-avatar">
                <img
                src='./assets/images/Telegram_Share.png'
                :alt="`Blogui`"
                />
            </div>
            <div class="notification-info">
                <div class="notification-type">
                <span v-html="getNotificationIcon(notification)"></span>
                <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                    {{ getNotificationTitle(notification) }}
                </span>
                </div>
                <div class="notification-text">
                <p class="notification-description">
                    <strong>{{ notification.TITULO }}:</strong>
                    <span v-html="getNotificationText(notification)"></span>
                </p>
                </div>
                <div class="notification-time">
                <span>{{ getTimeText(notification) }}</span>
                </div>
            </div>
            </a>

            <!-- Insignia -->
            <a
                v-else-if="notification.TIPO === 'insignia'"
                :href="getNotificationLink(notification)"
                :class="['notification-link', { unread: notification.VISTO != 1 }]"
                @click="markNotificationAsRead(notification)"
            >
                <div class="notification-avatar">
                    <img
                        src='./assets/images/Telegram_Share.png'
                        alt="Blogui"
                    />
                </div>
                <div class="notification-info">
                    <div class="notification-type">
                        <span v-html="getNotificationIcon(notification)"></span>
                        <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                            {{ getNotificationTitle(notification) }}
                        </span>
                    </div>
                    <div class="notification-text">
                        <p class="notification-description">
                            <span v-html="getNotificationText(notification)"></span>
                        </p>
                    </div>
                    <div class="notification-time">
                        <span>{{ getTimeText(notification) }}</span>
                    </div>
                </div>
            </a>

            <!-- Custom -->
            <a
                v-else-if="notification.TIPO === 'custom'"
                :href="getCustomNotificationLink(notification) || 'javascript:void(0)'"
                :class="['notification-link', { unread: notification.VISTO != 1 }]"
                @click="markNotificationAsRead(notification)"
            >
            <div class="notification-avatar">
                <img
                src='./assets/images/Telegram_Share.png'
                :alt="`Blogui`"
                />
            </div>
            <div class="notification-info">
                <div class="notification-type">
                <span v-html="getNotificationIcon(notification)"></span>
                <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                    {{ getNotificationTitle(notification) }}
                </span>
                </div>
                <div class="notification-text">
                <p class="notification-description">
                    <span v-html="getNotificationText(notification)"></span>
                </p>
                </div>
                <div class="notification-time">
                <span>{{ getTimeText(notification) }}</span>
                </div>
            </div>
            </a>

            <!-- Grupos de lectura -->
            <a
                v-else-if="notification.TIPO === 'GROUP_JOIN_PUBLIC' || notification.TIPO === 'GROUP_REQUEST_PRIVATE' || notification.TIPO === 'GROUP_ACCEPT_PRIVATE'"
                :href="getNotificationLink(notification)"
                :class="['notification-link', { unread: notification.VISTO != 1 }]"
                @click="markNotificationAsRead(notification)"
            >
                <div class="notification-avatar">
                    <img
                    :src="notification.USER_FOTO_PERFIL ? global_reposerver + '/public/' + notification.USER_FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                    :alt="`imagen del usuario ${notification.USER_USUARIO}`"
                    />
                </div>
                <div class="notification-info">
                    <div class="notification-type">
                    <span v-html="getNotificationIcon(notification)"></span>
                    <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                        {{ getNotificationTitle(notification) }}
                    </span>
                    </div>
                    <div class="notification-text">
                    <p class="notification-description">
                        <strong v-if="notification.TIPO !== 'GROUP_ACCEPT_PRIVATE'">
                            {{ notification.USER_USUARIO }}
                        </strong>
                        <span v-html="getNotificationText(notification)"></span>
                    </p>
                    </div>
                    <div class="notification-time">
                    <span>{{ getTimeText(notification) }}</span>
                    </div>
                </div>
            </a>

            <!-- group-publication -->
            <a
                v-else-if="notification.TIPO === 'group-publication'"
                :href="`${ref_rel}grupos-de-lectura?id=${notification.ID_GRUPO}`"
                :class="['notification-link', { unread: notification.VISTO != 1 }]"
                @click="markNotificationAsRead(notification)"
            >
                <div class="notification-avatar">
                    <img
                        :src="notification.USER_FOTO_PERFIL ? global_reposerver + '/public/' + notification.USER_FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                        :alt="`imagen del usuario ${notification.USER_USUARIO}`"
                    />
                </div>
            
                <div class="notification-info">
                    <div class="notification-type">
                        <span v-html="getNotificationIcon(notification)"></span>
                        <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                            {{ getNotificationTitle(notification) }}
                        </span>
                    </div>
            
                    <div class="notification-text">
                        <p class="notification-description">
                            <strong>{{ notification.USER_USUARIO }}</strong>
                            <span v-html="getNotificationText(notification)"></span>
                        </p>
                    </div>
            
                    <div class="notification-time">
                        <span>{{ getTimeText(notification) }}</span>
                    </div>
                </div>
            </a>

            <!-- Custom -->
            <a
                v-else-if="notification.TIPO === 'custom'"
                :href="getCustomNotificationLink(notification) || 'javascript:void(0)'"
                :class="['notification-link', { unread: notification.VISTO != 1 }]"
                @click="markNotificationAsRead(notification)"
            >
            <div class="notification-avatar">
                <img
                src='./assets/images/Telegram_Share.png'
                :alt="`Blogui`"
                />
            </div>
            <div class="notification-info">
                <div class="notification-type">
                <span v-html="getNotificationIcon(notification)"></span>
                <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                    {{ getNotificationTitle(notification) }}
                </span>
                </div>
                <div class="notification-text">
                <p class="notification-description">
                    <span v-html="getNotificationText(notification)"></span>
                </p>
                </div>
                <div class="notification-time">
                <span>{{ getTimeText(notification) }}</span>
                </div>
            </div>
            </a>

            <!-- Grupos de lectura -->
            <a
                v-else-if="notification.TIPO === 'GROUP_JOIN_PUBLIC' || notification.TIPO === 'GROUP_REQUEST_PRIVATE' || notification.TIPO === 'GROUP_ACCEPT_PRIVATE'"
                :href="getNotificationLink(notification)"
                :class="['notification-link', { unread: notification.VISTO != 1 }]"
                @click="markNotificationAsRead(notification)"
            >
                <div class="notification-avatar">
                    <img
                    :src="notification.USER_FOTO_PERFIL ? global_reposerver + '/public/' + notification.USER_FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                    :alt="`imagen del usuario ${notification.USER_USUARIO}`"
                    />
                </div>
                <div class="notification-info">
                    <div class="notification-type">
                    <span v-html="getNotificationIcon(notification)"></span>
                    <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                        {{ getNotificationTitle(notification) }}
                    </span>
                    </div>
                    <div class="notification-text">
                    <p class="notification-description">
                        <strong v-if="notification.TIPO !== 'GROUP_ACCEPT_PRIVATE'">
                            {{ notification.USER_USUARIO }}
                        </strong>
                        <span v-html="getNotificationText(notification)"></span>
                    </p>
                    </div>
                    <div class="notification-time">
                    <span>{{ getTimeText(notification) }}</span>
                    </div>
                </div>
            </a>

            <!-- group-publication -->
            <a
                v-else-if="notification.TIPO === 'group-publication'"
                :href="`${ref_rel}grupos-de-lectura?id=${notification.ID_GRUPO}`"
                :class="['notification-link', { unread: notification.VISTO != 1 }]"
                @click="markNotificationAsRead(notification)"
            >
                <div class="notification-avatar">
                    <img
                        :src="notification.USER_FOTO_PERFIL ? global_reposerver + '/public/' + notification.USER_FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                        :alt="`imagen del usuario ${notification.USER_USUARIO}`"
                    />
                </div>
            
                <div class="notification-info">
                    <div class="notification-type">
                        <span v-html="getNotificationIcon(notification)"></span>
                        <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                            {{ getNotificationTitle(notification) }}
                        </span>
                    </div>
            
                    <div class="notification-text">
                        <p class="notification-description">
                            <strong>{{ notification.USER_USUARIO }}</strong>
                            <span v-html="getNotificationText(notification)"></span>
                        </p>
                    </div>
            
                    <div class="notification-time">
                        <span>{{ getTimeText(notification) }}</span>
                    </div>
                </div>
            </a>
            
            <!-- chat-message -->
            <a
                v-else-if="notification.TIPO === 'chat-message'"
                :href="`${ref_rel}chat?with=${notification.FROM_USER}`"
                :class="['notification-link', { unread: notification.VISTO != 1 }]"
                @click="markNotificationAsRead(notification)"
            >
                <div class="notification-avatar">
                    <img
                        :src="notification.USER_FOTO_PERFIL ? global_reposerver + '/public/' + notification.USER_FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                        :alt="`imagen del usuario ${notification.USER_USUARIO}`"
                    />
                </div>
                <div class="notification-info">
                    <div class="notification-type">
                        <span v-html="getNotificationIcon(notification)"></span>
                        <span :class="['type-label', { unread: notification.VISTO != 1 }]">
                            {{ getNotificationTitle(notification) }}
                        </span>
                    </div>
                    <div class="notification-text">
                        <p class="notification-description">
                            <strong>{{ notification.USER_USUARIO }}</strong>
                            <span v-html="getNotificationText(notification)"></span>
                        </p>
                    </div>
                    <div class="notification-time">
                        <span>{{ getTimeText(notification) }}</span>
                    </div>
                </div>
            </a>
        </div>
        </div>
        
        <!-- Sección de Invitaciones Pendientes -->
        <div 
            v-if="invitaciones.length > 0"
            class="notifications-section"
        >
            <h3 class="section-title">Invitaciones ({{ invitaciones.length }})</h3>
            <div
                v-for="(invitacion, index) in invitaciones"
                :key="`invitacion-${index}`"
                class="notification-item invitation-item"
                style="min-height: auto; height: auto; padding: 0.5rem 0.75rem;"
            >
                <div class="notification-link" style="display: flex; flex-direction: column; height: auto; min-height: auto; padding: 0;">
                    <div style="display: flex; gap: 0.5rem; margin-bottom: 0.4rem;">
                        <div class="notification-avatar" style="flex-shrink: 0; width: 32px; height: 32px;">
                            <img
                                :src="invitacion.FOTO_AUTOR ? global_reposerver + '/public/' + invitacion.FOTO_AUTOR : './assets/images/perfil_cuadrado.svg'"
                                :alt="`imagen del usuario ${invitacion.USERNAME_AUTOR}`"
                                style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;"
                            />
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="margin-bottom: 0.15rem;">
                                <span style="font-size: 10px; color: #F1928D; font-weight: 600;">INVITACIÓN PRIVADA</span>
                            </div>
                            <div style="margin-bottom: 0.15rem;">
                                <p style="margin: 0; font-size: 11px; line-height: 1.3;">
                                    <strong style="font-size: 11px;">{{ invitacion.NOMBRE_AUTOR }}</strong>
                                    <span style="font-size: 10px; color: #888;"> • {{ getTimeText(invitacion) }}</span>
                                </p>
                            </div>
                            <div style="margin-bottom: 0.4rem;">
                                <p style="margin: 0; font-size: 10px; color: #555; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical;">
                                    "{{ invitacion.TITULO }}"
                                </p>
                            </div>
                        </div>
                    </div>
                    <div style="display: flex; width: 100%;">
                        <button 
                            @click.prevent="aceptarInvitacion(invitacion)"
                            style="width: 100%; padding: 0.45rem 0.75rem; background: linear-gradient(135deg, #F1928D 0%, #E07B75 100%); color: white; border: none; border-radius: 5px; font-size: 11px; font-weight: 600; cursor: pointer; transition: all 0.2s; box-shadow: 0 1px 3px rgba(241,146,141,0.3);"
                            @mouseover="$event.target.style.transform='translateY(-1px)'; $event.target.style.boxShadow='0 2px 5px rgba(241,146,141,0.4)'"
                            @mouseout="$event.target.style.transform='translateY(0)'; $event.target.style.boxShadow='0 1px 3px rgba(241,146,141,0.3)'">
                            Aceptar y leer artículo
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sección especial Equipo Blogui -->
        <div 
        v-if="totalNotifications < 3 && notifications.length < 3 && invitaciones.length === 0" 
        class="notifications-section notifications-blogui"
        >
        <h3 class="section-title">Equipo Blogui</h3>
        <div class="notification-item">
            <a 
            href="javascript:void(0)" 
            class="notification-link"
            >
            <div class="notification-avatar">
                <img
                src="./assets/images/Telegram_Share.png"
                alt="imagen del usuario BLOGUI"
                />
            </div>
            <div class="notification-info">
                <div class="notification-type">
                <span class="type-label">¡Empieza a interactuar!</span>
                </div>
                <div class="notification-text">
                <p class="notification-description">
                    <strong>Blogui.</strong>
                    <span> — ¡Comienza a escribir o a interactuar para llenar esta sección!</span>
                </p>
                </div>
            </div>
            </a>
        </div>
        </div>

    </div>

    <!-- Menú simple -->
    <ul class="menu-body__options" v-if="isSimpleMenu === true">
        <li v-show="esUsuarioActivo" class="menu-body__option">
        <a :href="`${ref_rel}configuracion`" class="option-href">
            <div class="option-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="menu-icon lucide lucide-settings">
                <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path><circle cx="12" cy="12" r="3"></circle>
            </svg>
            </div>
            <div class="text"><p>Configuración</p></div>
        </a>
        </li>
        <li class="menu-body__option">
        <a :href="`${ref_rel}confi-perfil`" class="option-href" :style="!esUsuarioActivo ? 'background:#e9e9e9; border-radius:12px;' : ''">
            <div class="option-icon">
            <svg
                xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="menu-icon" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-profile ">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle>
            </svg>
            </div>
            <div class="text"><p>
                {{ esUsuarioActivo ? 'Editar perfil' : 'Reactivar cuenta' }}
            </p></div>
        </a>
        </li>
        <li v-show="esUsuarioActivo" class="menu-body__option">
        <a :href="`${ref_rel}soporte`" class="option-href">
            <div class="option-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="menu-icon" viewBox="0 0 24 24">
                <path
                d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2m1 15h-2v-2h2zm0-4h-2V7h2z"
                />
            </svg>
            </div>
            <div class="text">
            <p>Soporte</p>
            </div>
        </a>
        </li>
        <li v-show="esUsuarioActivo" class="menu-body__option">
        <a :href="`${ref_rel}faq`" class="option-href">
            <div class="option-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-helpcircle">
                <circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><path d="M12 17h.01"></path>
            </svg>
            </div>
            <div class="text">
            <p>Preguntas frecuentes</p>
            </div>
        </a>
        </li>
        <li class="menu-body__option">
        <a :href="`${ref_rel}login?logout=true`" class="option-href">
            <div class="option-icon">
            <svg><use href="#logout"></use></svg>
            </div>
            <div class="text"><p>Cerrar sesión</p></div>
        </a>
        </li>
    </ul>
    </div>
</div>