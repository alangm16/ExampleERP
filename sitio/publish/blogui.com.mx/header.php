<header>

    <?php if (($_SESSION['login_blogui'] ?? false) == true) {   
        require_once "headerlogin.php";
    } else {
        require_once "headerlogout.php";
    }
    ?>
    <script>
        axios.defaults.headers.common['token'] = global_token; // for all requests
        let appNav = new Vue({
            el: '#app-nav',
            data: {
                theme: 'dark',
                showMenu: false,
                usuario: {},
                busquedaAutores: null,
                busquedaArticulos: null,
                busquedaCategorias: null,
                busqueda: "",
                fotoPerfil: null,
                mostrarBusqueda: false,
                busqueda: "",
                esMovil: false,
                mostrarResultados: false,
                notifications: [],
                invitaciones: [],
                nuevas:false,
                bloguiUser: null,
                global_reposerver:global_reposerver,
                isSimpleMenu: false,
                busquedaTags: null,
                sharedState: {
                    usuario: {}
                },
                showVerificationAlert: false,
                ref_rel: "<?php echo $ref_rel; ?>",
                textoJustificado: false,
                esUsuarioActivo: true,
                challengeBannerData: null,
                userChallenges: [],
                activeChallengesCount: 0,
                userHasPublications: false,
                challengeBanner: null,
                contextualBanner: null,
                contextualBannerText: '',
                challengeBannerGlobal: {},
                articleBanner: null,
                showWinnersModal: false,
                winnersModalData: null,
                awaitingArticleBanner: false,
                winnerBannerActive: false,
                showHelpDropdown: false,
                winnerBanner: null,
                winnerBannerData: null,
                winnerBannerText: '',
                showAppDownloadModal: false,
                appDownloadLink: null,
                appPlatform: null,
                androidStoreUrl: 'https://play.google.com/store/apps/details?id=com.bloguis.apps',
                iosStoreUrl: 'https://apps.apple.com/mx/app/blogui/id6747909060',
                mostrarModalCompartirPagina: false,
                enlaceCompartirPagina: '',
                notificationMap: {
                    "follow": {
                        title: "Nuevo seguidor",
                        text: n => " comenzó a seguirte",
                        icon: `<svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-follow"
                                    >
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><line x1="19" x2="19" y1="8" y2="14"></line><line x1="22" x2="16" y1="11" y2="11"></line>
                                    </svg>`,
                    },

                    "approved-category": {
                        title: "Tu categoría fue aprobada",
                        text: n => {
                            const cat = n.CATEGORIA_NOMBRE || "tu categoría";

                            if (n.ARTICULO_STATUS && parseInt(n.ARTICULO_STATUS) === 1) {
                                return ` tu categoría sugerida "<strong>${cat}</strong>" ha sido aprobada y tu blogui fue actualizado. ¡Échale un vistazo a tu perfil!`;
                            }

                            return ` tu categoría sugerida "<strong>${cat}</strong>" ha sido aprobada y agregada al sitio.`;
                        },
                        link: n => {
                            if (n.ARTICULO_STATUS && parseInt(n.ARTICULO_STATUS) === 1) {
                                return `mis-articulos?categoria=${n.CATEGORIA_ID}`;
                            }
                            return `crear-articulo`;
                        },
                        icon: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="16" height="16">
                                <path fill="#F1928D" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/>
                            </svg>`
                    },

                    "follower-new-category": {
                        title: "Nueva categoría",
                        text: n => {
                            const cat = n.CATEGORIA_NOMBRE || "una nueva categoría";
                            return ` creó la categoría "<strong>${cat}</strong>". ¡Échale un vistazo a su blogui!`;
                        },
                        icon: `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><path fill="#F1928D" d="M6 21q-.425 0-.712-.288T5 20v-2H3q-.425 0-.712-.288T2 17t.288-.712T3 16h2v-2q0-.425.288-.712T6 13t.713.288T7 14v2h2q.425 0 .713.288T10 17t-.288.713T9 18H7v2q0 .425-.288.713T6 21m5.2-1q.4-.675.6-1.437T12 17q0-2.5-1.75-4.25T6 11q-1.125 0-2.15.4T2 12.525V6q0-.825.588-1.412T4 4h11q.475 0 .9.213t.7.587l4.5 6q.4.525.4 1.2t-.4 1.2l-4.5 6q-.275.375-.7.588T15 20z"/></svg>`
                    },

                    "comment": {
                        title: "Nuevo comentario",
                        text: n => ` comentó en tu Blogui "<strong>${n.TITULO}</strong>"`,
                        icon: `<svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-comment"
                                    >
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                    </svg>`
                    },

                    "reply": {
                        title: "Nueva respuesta",
                        text: n => ` respondió a tu comentario en "<strong>${n.TITULO}</strong>"`,
                        icon: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="16" height="16">
                                <path fill="#F1928D" d="M205 34.8c11.5 5.1 19 16.6 19 29.2v64H336c97.2 0 176 78.8 176 176c0 113.3-81.5 163.9-100.2 174.1c-2.5 1.4-5.3 1.9-8.1 1.9c-10.9 0-19.7-8.9-19.7-19.7c0-7.5 4.3-14.4 9.8-19.5c9.4-8.8 22.2-26.4 22.2-56.7c0-53-43-96-96-96H224v64c0 12.6-7.4 24.1-19 29.2s-25 3-34.4-5.4l-160-144C3.9 225.7 0 217.1 0 208s3.9-17.7 10.6-23.8l160-144c9.4-8.5 22.9-10.6 34.4-5.4z"/>
                            </svg>`
                    },

                    "like-comment": {
                        title: "Nuevo like en comentario",
                        text: n => {
                            const likes = parseInt(n.LIKES);
                            const prefix = likes === 1 ? " le dio like" : ` y ${likes - 1} más le dieron like`;
                            return `${prefix} a tu comentario en "<strong>${n.TITULO}</strong>"`;
                        },
                        icon: `<svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-like"
                                    >
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                    </svg>`
                    },

                    "like": {
                        title: "Nuevo like en tu blogui",
                        text: n => {
                            const likes = parseInt(n.LIKES);
                            const prefix = likes === 1 ? " le dio like" : ` y ${likes - 1} más le dieron like`;
                            return `${prefix} a tu Blogui "<strong>${n.TITULO}</strong>"`;
                        },
                        icon: `<svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-like"
                                    >
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                    </svg>`
                    },

                    "mention-blogui": {
                        title: "Nueva mención",
                        text: n => ` mencionó tu blogui en "<strong>${n.TITULO}</strong>"`,
                        icon: `<svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-comment"
                                    >
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                    </svg>`
                    },

                    "mention-blogui-comment": {
                        title: "Nueva mención en comentario",
                        text: n => ` mencionó tu blogui en un comentario de "<strong>${n.TITULO}</strong>"`,
                        icon: `<svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-comment"
                                    >
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                    </svg>`
                    },

                    "mention-user": {
                        title: "Nueva mención",
                        text: n => ` te mencionó en "<strong>${n.TITULO}</strong>"`,
                        icon: `<svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-comment"
                                    >
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                    </svg>`
                    },

                    "mention-user-comment": {
                        title: "Nueva mención en comentario",
                        text: n => ` te mencionó en un comentario de "<strong>${n.TITULO}</strong>"`,
                        icon: `<svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-comment"
                                    >
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                    </svg>`
                    },

                    "request-access": {
                        title: "Solicitud de acceso",
                        text: n => ` solicita acceso a tu blogui privado "<strong>${n.TITULO}</strong>"`,
                        icon: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="16" height="16">
                                <path fill="#F1928D" d="M144 144v48H304V144c0-44.2-35.8-80-80-80s-80 35.8-80 80zM80 192V144C80 64.5 144.5 0 224 0s144 64.5 144 144v48h16c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H80z"/>
                            </svg>`
                    },

                    // --- Challenge ----
                    "challenge-inscription": {
                        title: "Inscripción Blogui Challenge",
                        text: () => `Te has inscrito`,
                        icon: `<svg 
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16" 
                                    height="16"
                                    viewBox="0 0 24 24" 
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-follow"
                                    >
                                    <path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>`
                    },

                    "challenge-notification": {
                        title: "¡Nuevo Blogui Challenge!",
                        text: () => `¡Exprésate y forma parte de la conversación en Blogui Challenge!`,
                        icon: `<svg 
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16" 
                                    height="16"
                                    viewBox="0 0 24 24" 
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-follow"
                                    >
                                    <path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>`
                    },

                    "challenge-podium": {
                        title: "Eres un ganador",
                        text: () => `¡Estás en el podio!<br>Haz click para ver tu lugar`,
                        icon: `<svg 
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16" 
                                    height="16"
                                    viewBox="0 0 24 24" 
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-follow"
                                    >
                                    <path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>`
                    },

                    "challenge-ended": {
                        title: "Challenge finalizado",
                        text: () => `Ha terminado<br>¡Mira los resultados!`,
                        icon: `<svg 
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16" 
                                    height="16"
                                    viewBox="0 0 24 24" 
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-follow"
                                    >
                                    <path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>`
                    },

                    "challenge-first-reminder": {
                        title: function(notification) {
                            const challengeTipo = this.getChallengeTipo(notification);
                            if(parseInt(challengeTipo) === 1) {
                                return "Lee Bloguis";
                            }
                            return "Escribe tu Blogui";
                        },
                        text: function(notification) {
                            const challengeTipo = this.getChallengeTipo(notification);
                            if(parseInt(challengeTipo) === 1) {
                                return `¡Lee y comparte bloguis!`;
                            }
                            return `¡Escribe un artículo!`;
                        },
                        icon: `<svg 
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16" 
                                    height="16"
                                    viewBox="0 0 24 24" 
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-follow"
                                    >
                                    <path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>`
                    },

                    "challenge-second-reminder": {
                        title: function(notification) {
                            const challengeTipo = this.getChallengeTipo(notification);
                            if(parseInt(challengeTipo) === 1) {
                                return "Lee Bloguis";
                            }
                            return "Escribe tu Blogui";
                        },
                        text: function(notification) {
                            const challengeTipo = this.getChallengeTipo(notification);
                            if(parseInt(challengeTipo) === 1) {
                                return `¡Aún no has leído bloguis!`;
                            }
                            return `¡Aún no has escrito tu artículo!`;
                        },
                        icon: `<svg 
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16" 
                                    height="16"
                                    viewBox="0 0 24 24" 
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-follow"
                                    >
                                    <path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>`
                    },

                    "blogui-published": {
                        title: "Blogui publicado",
                        text: () => ` Se ha publicado`,
                        icon: `<svg 
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="16" 
                                        height="16"
                                        viewBox="0 0 24 24" 
                                        fill="#F1928D"
                                        stroke="#F1928D"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="lucide lucide-check-circle"
                                    >
                                        <circle cx="12" cy="12" r="10" fill="#F1928D"></circle>
                                        <path d="M9 12l2 2 4-4" stroke="white" stroke-width="2" fill="none"></path>
                                    </svg>`
                    },

                    "blogui-published-bc": {
                        title: "Blogui concursando",
                        text: n => {
                            const challenge = n.CHALLENGE_NOMBRE || "un challenge";
                            return ` está participando en <strong>${challenge}</strong>`;
                        },
                        icon: `<svg 
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16" 
                                    height="16"
                                    viewBox="0 0 24 24" 
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-check-circle"
                                >
                                    <circle cx="12" cy="12" r="10" fill="#F1928D"></circle>
                                    <path d="M9 12l2 2 4-4" stroke="white" stroke-width="2" fill="none"></path>
                                </svg>`
                    },
                    "custom": {
                        title: n => n.PLANTILLA_TITULO || "Notificación",
                        text: n => {
                            if(n.PLANTILLA_TEXTO_HTML)
                            {
                                let texto = n.PLANTILLA_TEXTO_HTML;
                                texto = texto.replace(/{usuario_interactor}/g, n.USER_USUARIO || n.USER_NOMBRE || "un usuario");
                                texto = texto.replace(/{titulo_articulo}/g, n.ARTICULO_TITULO || n.TITULO || "un artículo");
                                texto = texto.replace(/{challenge_titulo}/g, n.CHALLENGE_TITULO || "un challenge");
                                return texto;
                            }
                            else if(n.PLANTILLA_TEXTO)
                            {
                                let texto = n.PLANTILLA_TEXTO;
                                texto = texto.replace(/{usuario_interactor}/g, n.USER_USUARIO || n.USER_NOMBRE || "un usuario");
                                texto = texto.replace(/{titulo_articulo}/g, n.ARTICULO_TITULO || n.TITULO || "un artículo");
                                texto = texto.replace(/{challenge_titulo}/g, n.CHALLENGE_TITULO || "un challenge");
                                return texto;
                            }
                            return "Notificación personalizada";
                        },
                        icon: n => {
                            if(n.PLANTILLA_ICONO) {
                                if(n.PLANTILLA_ICONO.startsWith('<svg')) {
                                    return n.PLANTILLA_ICONO;
                                } else {
                                    const reposerver = typeof window.global_reposerver !== 'undefined' ? window.global_reposerver : (typeof global_reposerver !== 'undefined' ? global_reposerver : '');
                                    const iconUrl = n.PLANTILLA_ICONO.startsWith('http') ? n.PLANTILLA_ICONO : (reposerver + '/public/' + n.PLANTILLA_ICONO);
                                    const isSvg = iconUrl.toLowerCase().endsWith('.svg') || n.PLANTILLA_ICONO.toLowerCase().endsWith('.svg');
                                    if(isSvg) {
                                        return `<span class="custom-notification-icon" data-icon-url="${iconUrl}" style="display: flex; width: 16px; height: 16px; vertical-align: middle;"></span>`;
                                    } else {
                                        return `<img src="${iconUrl}" alt="Icono" style="width: 16px; height: 16px; vertical-align: middle;">`;
                                    }
                                }
                            }
                            return `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#F1928D" stroke="#F1928D" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bell"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path></svg>`;
                        },
                        link: n => {
                            if(n.PLANTILLA_URL_REDIRECCION)
                            {
                                let url = n.PLANTILLA_URL_REDIRECCION;
                                url = url.replace(/{id_articulo}/g, n.ARTICLE_ID || "");
                                url = url.replace(/{id_challenge}/g, n.CHALLENGE_ID || "");
                                url = url.replace(/{id_usuario}/g, n.FROM_USER || "");
                                return url;
                            }
                            return null;
                        }
                    },

                    "GROUP_JOIN_PUBLIC": {
                        title: "Nuevo miembro en tu grupo",
                        text: n => {
                            const groupName = n.GRUPO_NOMBRE || "tu grupo";
                            return ` se ha unido a ${groupName}.`;
                        },
                        icon: `<svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="#F1928D"
                                    stroke="#F1928D"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-follow"
                                    >
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><line x1="19" x2="19" y1="8" y2="14"></line><line x1="22" x2="16" y1="11" y2="11"></line>
                                    </svg>`
                    },

                    "GROUP_REQUEST_PRIVATE": {
                        title: "Solicitud para unirse al grupo",
                        text: n => {
                            const groupName = n.GRUPO_NOMBRE || "tu grupo";
                            return ` quiere unirse a ${groupName}.`;
                        },
                        icon: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="16" height="16">
                                <path fill="#F1928D" d="M144 144v48H304V144c0-44.2-35.8-80-80-80s-80 35.8-80 80zM80 192V144C80 64.5 144.5 0 224 0s144 64.5 144 144v48h16c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H80z"/>
                            </svg>`
                    },

                    "GROUP_ACCEPT_PRIVATE": {
                        title: "Has sido aceptado en un grupo",
                        text: n => {
                            const groupName = n.GRUPO_NOMBRE || "un grupo";
                            return ` te ha aceptado en ${groupName}.`;
                        },
                        icon: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="16" height="16">
                                <path fill="#F1928D" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/>
                            </svg>`
                    },

                    "group-publication": {
                        title: "Publicación nueva en tu grupo",
                        text: n => {
                            const groupName = n.GRUPO_NOMBRE || "tu grupo";
                            return ` ha publicado en "<strong>${groupName}</strong>"`;
                        },
                        icon: `<svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="16px" fill="#F1928D"><path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h560q33 0 56.5 23.5T840-760v268q-19-9-39-15.5t-41-9.5v-243H200v560h242q3 22 9.5 42t15.5 38H200Zm0-120v40-560 243-3 280Zm80-40h163q3-21 9.5-41t14.5-39H280v80Zm0-160h244q32-30 71.5-50t84.5-27v-3H280v80Zm0-160h400v-80H280v80ZM720-40q-83 0-141.5-58.5T520-240q0-83 58.5-141.5T720-440q83 0 141.5 58.5T920-240q0 83-58.5 141.5T720-40Zm-20-80h40v-100h100v-40H740v-100h-40v100H600v40h100v100Z"/></svg>`
                    },
                    "chat-message": {
                        title: "Nuevo mensaje",
                        text: n => ` te ha enviado un mensaje.`,
                        icon: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="16" height="16">
                                <path fill="#F1928D" d="M64 0C28.7 0 0 28.7 0 64V352c0 35.3 28.7 64 64 64h96v80c0 6.1 3.4 11.6 8.8 14.3s11.9 2.1 16.8-1.5L309.3 416H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H64z"/>
                               </svg>`
                    },

                    "insignia": {
                        title: "Insignia aceptada",
                        text: () => ` Tu solicitud de insignia ha sido aceptada.`,
                        link: () => "mis-articulos",
                        icon: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none"><path clip-rule="evenodd" d="M1 12C1 5.92487 5.92487 1 12 1C18.0751 1 23 5.92487 23 12C23 18.0751 18.0751 23 12 23C5.92487 23 1 18.0751 1 12ZM11.2071 16.2071L18.2071 9.20711L16.7929 7.79289L10.5 14.0858L7.20711 10.7929L5.79289 12.2071L9.79289 16.2071C9.98043 16.3946 10.2348 16.5 10.5 16.5C10.7652 16.5 11.0196 16.3946 11.2071 16.2071Z" fill="#F1928D" fill-rule="evenodd"/></svg>`
                    },

                    default: {
                        title: "Notificación",
                        text: () => "Notificación sin definir",
                        icon: ""
                    }
                },
            },
            computed: {
                categorizedNotifications() {
                    const tzOffset = 6 * 60 * 60 * 1000; // offset para hora México GMT
                    const now = new Date(Date.now() - tzOffset);

                    // Helpers para rangos de fechas
                    const startOfDay = d => new Date(d.setHours(0, 0, 0, 0));
                    const endOfDay   = d => new Date(d.setHours(23, 59, 59, 999));

                    const todayStart = startOfDay(new Date(now));
                    const todayEnd   = endOfDay(new Date(now));

                    const yesterdayStart = new Date(todayStart); yesterdayStart.setDate(yesterdayStart.getDate() - 1);
                    const yesterdayEnd   = new Date(todayEnd);   yesterdayEnd.setDate(yesterdayEnd.getDate() - 1);

                    const startOfWeek = new Date(todayStart);
                    const dayOfWeek = now.getDay() || 7; // lunes=1,...,domingo=7
                    startOfWeek.setDate(now.getDate() - (dayOfWeek - 1));

                    const groups = { today: [], yesterday: [], thisWeek: [], older: [] };

                    (this.notifications || []).forEach(n => {
                    const d = new Date(new Date(n.FECHA_CREACION.replace(' ', 'T')).getTime() - tzOffset);

                    if (d >= todayStart && d <= todayEnd) groups.today.push(n);
                    else if (d >= yesterdayStart && d <= yesterdayEnd) groups.yesterday.push(n);
                    else if (d >= startOfWeek) groups.thisWeek.push(n);
                    else groups.older.push(n);
                    });

                    // ordenar todo junto en un solo paso (es más eficiente)
                    Object.values(groups).forEach(arr =>
                    arr.sort((a, b) => new Date(b.FECHA_CREACION) - new Date(a.FECHA_CREACION))
                    );
                    return groups;
                },
                sections() { //Conbvertir a sections para iterar en el template
                    const n = this.categorizedNotifications;
                    return [
                    { title: "Nuevas (hoy)", list: n.today, prefix: "today" },
                    { title: "Ayer",         list: n.yesterday, prefix: "yesterday" },
                    { title: "Esta semana",  list: n.thisWeek, prefix: "week" },
                    { title: "Anteriores",   list: n.older, prefix: "older" },
                    ];
                },
                unreadNotificationsCount() {
                    const notifCount = (this.notifications || []).filter(n => n.VISTO != 1).length;
                    const invitCount = (this.invitaciones || []).length;
                    return notifCount + invitCount;
                },
                totalNotifications() {
                    const g = this.categorizedNotifications;
                    return Object.values(g).reduce((acc, arr) => acc + arr.length, 0);
                },
                currentBanner() {
                    const isArticlePage = window.location.pathname.includes('/articulo') || 
                                        window.location.search.includes('articulo');
                    
                    if(this.winnerBanner && this.winnerBanner.visible !== false && !isArticlePage) {
                        return this.winnerBanner;
                    }
                    const banners = [this.contextualBanner, this.articleBanner, this.challengeBanner].filter(banner => banner && banner.visible !== false);
                    if(banners.length === 0) {
                        return null;
                    }
                    return banners.reduce((selected, candidate) => {
                        const selectedPriority = selected && selected.priority !== undefined ? selected.priority : 0;
                        const candidatePriority = candidate && candidate.priority !== undefined ? candidate.priority : 0;
                        return candidatePriority > selectedPriority ? candidate : selected;
                    });
                },
                hasBanner() {
                    return !!this.currentBanner;
                }
            },
            mounted: async function() {
                this.theme = this.getTheme();
                this.loadTheme();
                if (typeof getCookie !== 'undefined') {
                    this.actualizarEstadoJustificacion();
                }
                // Esperar a que la sesión PHP esté lista antes de cargar datos sensibles
                window.waitForBloguiSession(async () => {
                    // Si hay sesión obtiene el nombre del usuario
                    <?php if (!empty($_SESSION['login_blogui']) && $_SESSION['login_blogui'] == true) {
                        echo 'await this.getUser();';
                    } ?>
                    await this.GetUser();
                    if(this.bloguiUser)
                    {
                        this.getNotifications();
                        const intervalo = setInterval(this.newNotification, 2500);
                        await this.loadChallengeBanner();
                        this.buildContextualBanner();
                        await this.verificarGanadoresChallenge();
                    }
                });
                this.verificarVista();
                window.addEventListener('resize', this.verificarVista);
                document.addEventListener("keydown", this.handleEsc);
                document.addEventListener("click", this.handleClickOutside);
                document.addEventListener("touchstart", this.handleClickOutside);
                window.addEventListener('blogui-article-challenge', this.handleArticleChallengeEvent);
                window.addEventListener('blogui-article-challenge-clear', this.handleArticleChallengeClear);
                window.addEventListener('blogui-refresh-challenge-banner', this.handleChallengeRefresh);
                window.addEventListener('blogui-article-banners-ready', this.handleArticleBannersReady);
                window.addEventListener('blogui-article-winner-pending', this.handleArticleWinnerPending);
                window.addEventListener('blogui-article-winner-show', this.handleArticleWinnerShow);
                window.addEventListener('blogui-article-winner-hide', this.handleArticleWinnerHide);
                this.initAppDownloadPrompt();
                this.buildContextualBanner();
                
                const originalPushState = history.pushState;
                const originalReplaceState = history.replaceState;
                
                history.pushState = (...args) => {
                    originalPushState.apply(history, args);
                    setTimeout(() => this.buildContextualBanner(), 0);
                };
                
                history.replaceState = (...args) => {
                    originalReplaceState.apply(history, args);
                    setTimeout(() => this.buildContextualBanner(), 0);
                };
                
                window.addEventListener('popstate', () => {
                    setTimeout(() => this.buildContextualBanner(), 0);
                });
            },
            beforeUnmount() {
                document.removeEventListener("keydown", this.handleEsc);
                document.removeEventListener("click", this.handleClickOutside);
                document.removeEventListener("touchstart", this.handleClickOutside);
                window.removeEventListener('blogui-article-challenge', this.handleArticleChallengeEvent);
                window.removeEventListener('blogui-article-challenge-clear', this.handleArticleChallengeClear);
                window.removeEventListener('blogui-refresh-challenge-banner', this.handleChallengeRefresh);
                window.removeEventListener('blogui-article-banners-ready', this.handleArticleBannersReady);
                window.removeEventListener('blogui-article-winner-pending', this.handleArticleWinnerPending);
                window.removeEventListener('blogui-article-winner-show', this.handleArticleWinnerShow);
                window.removeEventListener('blogui-article-winner-hide', this.handleArticleWinnerHide);
                clearInterval(this.newNotification);
            },
            beforeDestroy() {
                window.removeEventListener('resize', this.verificarVista);
                window.removeEventListener('blogui-article-challenge', this.handleArticleChallengeEvent);
                window.removeEventListener('blogui-article-challenge-clear', this.handleArticleChallengeClear);
                window.removeEventListener('blogui-refresh-challenge-banner', this.handleChallengeRefresh);
                window.removeEventListener('blogui-article-banners-ready', this.handleArticleBannersReady);
                window.removeEventListener('blogui-article-winner-pending', this.handleArticleWinnerPending);
                window.removeEventListener('blogui-article-winner-show', this.handleArticleWinnerShow);
                window.removeEventListener('blogui-article-winner-hide', this.handleArticleWinnerHide);
            },
            methods: {
                actualizarEstadoJustificacion() {
                    if (typeof getCookie !== 'undefined') {
                        this.textoJustificado = getCookie("justTexto") === "true";
                    }
                },
                toggleSearch() {
                    this.mostrarBusqueda = !this.mostrarBusqueda;
                    this.$nextTick(() => 
                    {
                        if (this.mostrarBusqueda && this.$refs.inputBusqueda) 
                        {
                            this.$refs.inputBusqueda.focus();
                        }
                    }
                )},
                handleEsc(e) {
                if (e.key === "Escape") {
                    this.busqueda = "";
                    this.mostrarBusqueda = false;
                    this.busquedaAutores = [];
                    this.busquedaArticulos = [];
                    this.busquedaCategorias = [];
                    this.busquedaTags = [];
                }},
                handleClickOutside(e) {
                    const resultados = this.$refs.resultadosBusqueda;
                    if (resultados && !resultados.contains(e.target)) {
                        this.busqueda = "";
                        this.mostrarBusqueda = false;
                        this.busquedaAutores = [];
                        this.busquedaArticulos = [];
                        this.busquedaCategorias = [];
                        this.busquedaTags = [];
                        this.mostrarResultados = false;
                    }
                    const helpDropdown = this.$el.querySelector('.help-dropdown-wrapper');
                    if (helpDropdown && !helpDropdown.contains(e.target)) {
                        this.showHelpDropdown = false;
                    }
                },
                async filtrarPorTag(tag) {
                        this.busqueda = "";
                        this.mostrarBusqueda = false;
                        this.mostrarResultados = false;
    
                        this.busquedaAutores = [];
                        this.busquedaArticulos = [];
                        this.busquedaCategorias = [];
                        this.busquedaTags = [];

                        // Remover el # si existe
                        const cleanTag = tag.startsWith('#') ? tag.substring(1) : tag;

                        if (window.location.pathname.includes('inicio')) {
                            // Si estamos en inicio guarda pagina sin tag
                            sessionStorage.setItem('paginaAnteriorTag', 'inicio');
                        } else {
                            // si estamos en otra pagina guarda la pagina actual 
                            const paginaActual = window.location.pathname + window.location.search;
                            sessionStorage.setItem('paginaAnteriorTag', paginaActual);
                        }
                        window.location.href = `inicio?tag=${encodeURIComponent(cleanTag)}`;
                },
                verificarVista() {
                    this.esMovil = window.innerWidth <= 884;
                },
                initAppDownloadPrompt() {
                    if(!this.esMovil) {
                        return;
                    }
                    if(!this.shouldShowAppPrompt()) {
                        return;
                    }
                    const ua = navigator.userAgent || '';
                    const isAndroid = /Android/i.test(ua);
                    const isIOS = /iPhone|iPad|iPod/i.test(ua);
                    if(isAndroid && this.androidStoreUrl) {
                        this.appPlatform = 'android';
                        this.appDownloadLink = this.androidStoreUrl;
                    } else if(isIOS && this.iosStoreUrl) {
                        this.appPlatform = 'ios';
                        this.appDownloadLink = this.iosStoreUrl;
                    } else {
                        return;
                    }
                    this.showAppDownloadModal = true;
                },
                shouldShowAppPrompt() {
                    try {
                        const dismissed = localStorage.getItem('blogui_app_prompt_dismissed');
                        return dismissed !== '1';
                    } catch(error) {
                        return true;
                    }
                },
                openAppDownload() {
                    if(this.appDownloadLink) {
                        window.location.href = this.appDownloadLink;
                    }
                    this.rememberAppPromptDismissal();
                    this.showAppDownloadModal = false;
                },
                dismissAppDownload() {
                    this.rememberAppPromptDismissal();
                    this.showAppDownloadModal = false;
                },
                rememberAppPromptDismissal() {
                    try {
                        localStorage.setItem('blogui_app_prompt_dismissed', '1');
                    } catch(error) {
                    }
                },
                async GetUser() {
                    try {
                        // Usar solo las variables globales del usuario
                        if (typeof window.BLOGUI_USER_EMAIL !== 'undefined' && window.BLOGUI_USER_EMAIL) {
                            try {
                                let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${window.BLOGUI_USER_EMAIL}`);
                                if (response.data.response === "success") {
                                    this.esUsuarioActivo = response.data.data.ACTIVO == 1;
                                    this.bloguiUser = response.data.data;
                                    this.fotoPerfil = response.data.data.FOTO_PERFIL;
                                } else {
                                    // Si el usuario no se encuentra, probablemente está inactivo
                                    this.esUsuarioActivo = false;
                                    this.bloguiUser = null;
                                    this.fotoPerfil = './assets/images/perfil.svg';
                                }
                            } catch (error) {
                                // En caso de error, asumir que el usuario está inactivo
                                this.esUsuarioActivo = false;
                                this.bloguiUser = null;
                                this.fotoPerfil = './assets/images/perfil.svg';
                            }
                            if (this.fotoPerfil && this.fotoPerfil !== './assets/images/perfil.svg') {
                                this.fotoPerfil = global_reposerver + '/public/' + this.fotoPerfil;
                            }
                            // Si el usuario no está verificado, asegurar que la alerta se muestre
                            if (this.bloguiUser && this.bloguiUser.VERIFICADO === "0" && !window.location.pathname.includes("confi-perfil")) {
                                this.showVerificationAlert = true;
                            }
                            
                            // Verificar términos y condiciones después de cargar los datos del usuario
                            if (this.bloguiUser && (!this.bloguiUser.TERMINOS_ACEPTADOS || this.bloguiUser.TERMINOS_ACEPTADOS != 1)) {
                                // Mostrar el modal de términos y condiciones
                                const modal = document.getElementById('modal-terminos-global');
                                const overlay = document.getElementById('modal-terminos-overlay');
                                if (modal) modal.style.display = 'flex';
                                if (overlay) overlay.style.display = 'block';
                                document.body.classList.add('modal-terminos-visible');
                                document.body.style.overflow = 'hidden';
                                
                                // Actualizar el título del modal basado en la fecha de creación
                                actualizarTituloModalTerminos();
                            }
                        } else {

                        }
                    } catch (error) {

                    }
                },
                async notificacionesSilenciosas(){
                    if(this.showMenu)return;
                    await this.getNotifications();
                },
                async getNotifications() { 
                    if (!this.bloguiUser) return;
                    try {
                        const userId = this.bloguiUser.ID;
                        const { data } = await axios.get(
                            `${global_apiserver}/public/blogui/user/notifications?id_usuario=${userId}`
                            //un solo endpoint ya mapeado y sorteado
                        );

                        if (data.response === "success") {
                            // Ya viene unificado y ordenado desde el backend
                            this.notifications = data.data || [];
                            this.$nextTick(() => {
                                this.cargarIconosSVGCustom();
                            });
                        } else {
                            this.notifications = [];
                        }
                    } catch (error) {
                        this.notifications = [];
                    }
                    await this.getInvitaciones();
                },
                async getInvitaciones() {
                    if (!this.bloguiUser) return;
                    try {
                        const response = await axios.get(
                            `${global_apiserver}/public/blogui/mis-invitaciones?usuario_id=${this.bloguiUser.ID}`
                        );
                        
                        if (response.data.response === "success") {
                            this.invitaciones = response.data.data || [];
                        } else {
                            this.invitaciones = [];
                        }
                    } catch (error) {
                        this.invitaciones = [];
                    }
                },
                async aceptarInvitacion(invitacion) {
                    try {
                        const response = await axios.put(`${global_apiserver}/public/blogui/articulo/aceptar-invitacion`, {
                            id_invitacion: invitacion.ID,
                            usuario_actual: this.bloguiUser.ID
                        });
                        
                        if (response.data.response === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Invitación aceptada!',
                                text: 'Ahora puedes ver el artículo',
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 2000
                            });
                            
                            await this.getInvitaciones();
                            
                            window.location.href = `${this.ref_rel}articulo?id=${invitacion.ID_ARTICULO}`;
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.data.message || 'No se pudo aceptar la invitación',
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000
                            });
                        }
                    } catch (error) {
                        console.error('❌ Error al aceptar invitación:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No se pudo aceptar la invitación',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    }
                },
                async getFollowNotifications() {
                    if (this.bloguiUser) {
                        try {
                            const response = await axios.get(`${global_apiserver}/public/blogui/user/follow-notifications/?id_usuario=${this.bloguiUser.ID}`);
                            if (response.data.response === "success") {
                                // Procesamos y formateamos las notificaciones de seguidores
                                const followNotifications = response.data.data.map(notification => {
                                    return {
                                        ID: notification.FROM_USER, // ID del usuario que te siguió
                                        TIPO: "follow",
                                        FECHA_MODIFICACION: notification.FECHA_MODIFICACION,
                                        FOLLOWER: {
                                            USUARIO: notification.USUARIO,
                                            NOMBRE: notification.NOMBRE,
                                            FOTO_PERFIL: notification.FOTO_PERFIL
                                        }
                                    };
                                });
                                
                                // Combinamos con las notificaciones existentes
                                this.notifications = [...followNotifications, ...this.notifications].sort((a, b) => new Date(b.FECHA_MODIFICACION) - new Date(a.FECHA_MODIFICACION));
                            }
                        } catch (error) {

                        }
                    }
                },
                async newNotification() {
                    if(this.bloguiUser) {
                        let response = await axios.get(`${global_apiserver}/public/blogui/user/notifications/new/?id_usuario=${this.bloguiUser.ID}`);
                        let tieneNotificaciones = false;
                        
                        if (response.data.response == "success") {
                            tieneNotificaciones = response.data.data.NOTIFICACIONES_NUEVAS > 0; 
                        }
                        
                        // Verificar también si hay invitaciones pendientes 
                        try {
                            const invitacionesResponse = await axios.get(
                                `${global_apiserver}/public/blogui/mis-invitaciones?usuario_id=${this.bloguiUser.ID}`
                            );
                            if (invitacionesResponse.data.response === "success") {
                                const tieneInvitaciones = (invitacionesResponse.data.data || []).length > 0;
                                tieneNotificaciones = tieneNotificaciones || tieneInvitaciones;
                                
                                // Actualizar la lista de invitaciones si hay cambios
                                if (tieneInvitaciones && JSON.stringify(this.invitaciones) !== JSON.stringify(invitacionesResponse.data.data)) {
                                    this.invitaciones = invitacionesResponse.data.data;
                                }
                            }
                        } catch (error) {
                            console.error('Error al verificar invitaciones:', error);
                        }
                        
                        this.nuevas = tieneNotificaciones; 
                    }
                },
                loadTheme: function() {
                    document.body.classList.remove('dark');
                    
                    if (this.theme === 'dark') {
                        document.body.classList.add('dark');
                    }
                    this.setTheme(this.theme);
                },
                changeTheme: function() {
                    this.theme = this.theme === 'dark' ? 'light' : 'dark';
                    this.loadTheme();
                    
                    const themeEtiquetaA = document.getElementById('comenzar-escribir-a');
                    const themeEtiquetaA2 = document.getElementById('comenzar-escribir-a2');
                    
                    if (this.theme === 'light') {
                        if (themeEtiquetaA) themeEtiquetaA.style.color = 'black';
                        if (themeEtiquetaA2) themeEtiquetaA2.style.color = 'black';
                    } else {
                        if (themeEtiquetaA) themeEtiquetaA.style.color = 'white';
                        if (themeEtiquetaA2) themeEtiquetaA2.style.color = 'white';
                    }
                    
                    // Emitir evento personalizado para notificar cambio de tema
                    window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme: this.theme } }));
                },
                abrirModalCompartirPagina() {
                    this.enlaceCompartirPagina = window.location.href;
                    this.mostrarModalCompartirPagina = true;
                    this.$nextTick(() => {
                        const input = document.getElementById('input-link-challenge');
                        if (input) {
                            input.value = this.enlaceCompartirPagina;
                        }
                    });
                },
                cerrarModalPagina() {
                    this.mostrarModalCompartirPagina = false;
                },
                copiarEnlacePagina() {
                    const input = document.getElementById('input-link-challenge');
                    if (!input || !this.enlaceCompartirPagina) {
                        return;
                    }
                    try {
                        input.select();
                        input.setSelectionRange(0, 99999);
                        navigator.clipboard.writeText(this.enlaceCompartirPagina).then(() => {
                            Swal.fire({
                                title: '<strong>CORRECTO</strong>',
                                html: '<p>Se ha copiado el enlace correctamente</p>',
                                icon: 'success',
                                showConfirmButton: false,
                                toast: true,
                                position: 'top-right',
                                timer: 3000,
                                customClass: {
                                    title: 'swal2-custom-title',
                                    htmlContainer: 'swal2-custom-text'
                                }
                            });
                        });
                    } catch (error) {
                        console.error("Error al copiar el enlace:", error);
                    }
                },
                abrirInstagram() {
                    const isAndroid = /Android/i.test(navigator.userAgent);
                    const isIOS = /iPhone|iPad|iPod/i.test(navigator.userAgent);
                    const webUrlDirect = `https://www.instagram.com/direct/inbox/`;
                    const webUrlFallback = `https://www.instagram.com/`;
                    
                    let appUrl;
                    if (isIOS) {
                        appUrl = `instagram://direct-inbox`;
                    } else if (isAndroid) {
                        appUrl = `intent://direct-inbox#Intent;package=com.instagram.android;scheme=instagram;end;`;
                    } else {
                        window.open(webUrlDirect, '_blank');
                        return;
                    }
                    
                    let appOpened = false;
                    let timeoutId;
                    
                    const checkAppOpened = () => {
                        if (document.hidden || document.webkitHidden) {
                            appOpened = true;
                            if (timeoutId) clearTimeout(timeoutId);
                        }
                    };
                    
                    const openWebFallback = () => {
                        if (!appOpened) {
                            try {
                                window.open(webUrlDirect, '_blank');
                            } catch (e) {
                                window.open(webUrlFallback, '_blank');
                            }
                        }
                    };
                    
                    document.addEventListener('visibilitychange', checkAppOpened);
                    window.addEventListener('blur', checkAppOpened);
                    window.addEventListener('pagehide', checkAppOpened);
                    
                    timeoutId = setTimeout(openWebFallback, 2000);
                    
                    try {
                        const iframe = document.createElement('iframe');
                        iframe.style.display = 'none';
                        iframe.style.width = '1px';
                        iframe.style.height = '1px';
                        iframe.src = appUrl;
                        document.body.appendChild(iframe);
                        
                        setTimeout(() => {
                            document.body.removeChild(iframe);
                            if (!appOpened) {
                                window.location.href = appUrl;
                            }
                        }, 500);
                    } catch (e) {
                        window.location.href = appUrl;
                    }
                    
                    setTimeout(() => {
                        document.removeEventListener('visibilitychange', checkAppOpened);
                        window.removeEventListener('blur', checkAppOpened);
                        window.removeEventListener('pagehide', checkAppOpened);
                    }, 3000);
                },
                compartirRedPagina(red) {
                    if (!this.enlaceCompartirPagina) {
                        return;
                    }
                    const url = encodeURIComponent(this.enlaceCompartirPagina);
                    let link = "";
                    const esMovil = /android|iphone|ipad|ipod/i.test(navigator.userAgent);
                    switch (red) {
                        case "whatsapp":
                            link = `https://api.whatsapp.com/send?text=${url}`;
                            break;
                        case "facebook":
                            if (esMovil) {
                                link = `fb://share?link=${url}`;
                                setTimeout(() => {
                                    window.location.href = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                                }, 2000);
                            } else {
                                link = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                            }
                            break;
                        case "instaStories":
                            navigator.clipboard.writeText(this.enlaceCompartirPagina).then(() => {
                                Swal.fire({
                                    title: "¡Enlace copiado! 🔗",
                                    html: `<img src="${this.ref_rel}assets/images/icono-instagram.png" alt="Instagram" style="width: 64px; margin-bottom: 10px;"> <p style="color: #333333;">Abre Instagram y pégalo en tu historia usando el sticker de enlace.</p>`,
                                    confirmButtonText: "Abrir Instagram",
                                    showCancelButton: true,
                                    cancelButtonText: "Cancelar",
                                    confirmButtonColor: "#E2988F",
                                    customClass: {
                                        confirmButton: 'confirmar-instagram'
                                    }
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        this.abrirInstagram();
                                    } else if (result.isDismissed) {
                                        this.abrirModalCompartirPagina();
                                    }
                                });
                            }).catch((err) => {
                                console.error("Error al copiar el enlace:", err);
                                Swal.fire("Error", "No se pudo copiar el enlace.", "error");
                            });
                            return;
                        case "twitter":
                            link = `https://twitter.com/intent/tweet?url=${url}`;
                            break;
                        case "telegram":
                            link = `https://t.me/share/url?url=${url}`;
                            break;
                        default:
                            return;
                    }
                    if (link) {
                        window.open(link, "_blank", "width=600,height=600");
                    }
                },
                getTheme: function() {
                    let theme = localStorage.getItem('theme');
                    if (!theme || (theme !== 'dark' && theme !== 'light')) {
                        return 'dark';
                    }
                    return theme;
                },
                setTheme: function(theme) {
                    localStorage.setItem('theme', theme);
                },
                async getUser() {
                    // Usar solo las variables globales del usuario
                    if (typeof window.BLOGUI_USER !== 'undefined' && window.BLOGUI_USER) {
                        this.usuario.NOMBRE = window.BLOGUI_USER.NOMBRE || 'Usuario';
                    }
                },
                async openMenu(){
                    this.isSimpleMenu = false; 
                    this.showMenu=!this.showMenu;
                    if(this.showMenu) {
                        this.$nextTick(() => {
                            this.cargarIconosSVGCustom();
                        });
                    }
                },
                async openSimpleMenu(){
                    this.isSimpleMenu = true;  
                    this.showMenu = !this.showMenu;
                },
                closeMenu(event) {
                    this.showMenu = false;
                    this.isSimpleMenu = false;
                },
                toggleHelpDropdown() {
                    this.showHelpDropdown = !this.showHelpDropdown;
                },
                reproducirTutorial() {
                    this.showHelpDropdown = false;
                    const currentPath = window.location.pathname;
                    const currentView = new URLSearchParams(window.location.search).get('view') || '';
                    
                    if (currentPath.includes('guardados') || currentView === 'guardados') {
                        if (typeof appArticulo !== 'undefined' && appArticulo && typeof appArticulo.iniciarTutorial === 'function') {
                            appArticulo.iniciarTutorial();
                        }
                    } else if (currentPath.includes('crear-articulo') || currentView === 'crear-articulo') {
                        if (typeof appCrearArticulo !== 'undefined' && appCrearArticulo && typeof appCrearArticulo.iniciarTutorial === 'function') {
                            appCrearArticulo.iniciarTutorial();
                        }
                    } else if (currentPath.includes('chat') || currentView === 'chat') {
                        if (typeof appChat !== 'undefined' && appChat && typeof appChat.iniciarTutorialChat === 'function') {
                            appChat.iniciarTutorialChat('tutorial_chat_v1');
                        }
                    } else if (currentPath.includes('mis-articulos') || currentView === 'mis-articulos') {
                        if (typeof iniciarTutorialMisArticulos === 'function') {
                            iniciarTutorialMisArticulos();
                        }
                    } else if (currentPath.includes('inicio') || currentView === 'inicio' || (!currentView && !currentPath.includes('articulo') && !currentPath.includes('perfil'))) {
                        if (typeof app !== 'undefined' && app && typeof app.iniciarTutorial === 'function') {
                            app.iniciarTutorial();
                        }
                    } else {
                        toastr.info('No hay tutorial disponible para esta sección');
                    }
                },
                getChallengeTipo(notification) {
                    if(!notification) {
                        return 0;
                    }
                    if(notification.CHALLENGE_TIPO !== undefined && notification.CHALLENGE_TIPO !== null) {
                        const tipo = parseInt(notification.CHALLENGE_TIPO) || 0;
                        return tipo;
                    }
                    return 0;
                },

                getNotificationText(notification){
                    if(notification.TIPO === 'custom')
                    {
                        const customHandler = this.notificationMap.custom.text;
                        return customHandler(notification);
                    }
                    const textHandler = this.notificationMap[notification.TIPO]?.text || this.notificationMap.default.text;
                    if(typeof textHandler === 'function') {
                        const resultado = textHandler.call(this, notification);
                        return resultado;
                    }
                    return textHandler;
                },
                
                getTimeText(notification){
                    const fecha = notification.FECHA_CREACION;
    
                    // Convertir a hora de México
                    const now = new Date();
                    const nowMexico = new Date(now.getTime() - (6 * 60 * 60 * 1000));
                    
                    const notificationDateUTC = new Date(fecha.replace(" ", "T"));
                    const notificationDate = new Date(notificationDateUTC.getTime() - (6 * 60 * 60 * 1000));
                    
                    const dif = Math.floor((nowMexico - notificationDate) / 1000);
                    
                    // Lógica para mostrar tiempo transcurrido (minutos, horas, días)
                    const units = [
                        { name: "a", seconds: 31536000 },
                        { name: "m", seconds: 2592000 },
                        { name: "sem", seconds: 604800 },
                        { name: "d", seconds: 86400 },
                        { name: "h", seconds: 3600 },
                        { name: "min", seconds: 60 }
                    ];

                    for (let unit of units) {
                        const interval = Math.floor(dif / unit.seconds);
                        if (interval >= 1) {
                            return interval === 1 ? 
                                `hace 1 ${unit.name}` : 
                                `hace ${interval} ${unit.name}`;
                        }
                    }

                    // Si es menos de un minuto, mostrar segundos
                    if (dif < 60) {
                        return dif <= 1 ? "hace 1 s" : `hace ${dif} s`;
                    }

                    return "Recientemente";    
                },
                
                getApprovedCategoryLink(notification) {
                    return this.notificationMap[notification.TIPO]?.link ? this.notificationMap[notification.TIPO].link(n) : null;
                },
                getNotificationLink(notification) {
                    const groupPageUrl = `${this.ref_rel}grupos-de-lectura`; 
                    const articleBaseUrl = `${this.ref_rel}articulo?id=`;

                    switch(notification.TIPO) {                       
                        case 'GROUP_JOIN_PUBLIC':
                            return `${groupPageUrl}?id=${notification.ID_GRUPO}&tab=mis_grupos`; 
                        case 'GROUP_REQUEST_PRIVATE':
                            return `${groupPageUrl}?id=${notification.ID_GRUPO}&tab=mis_grupos&ver_solicitudes=1`;                        
                        case 'GROUP_ACCEPT_PRIVATE':
                            return `${groupPageUrl}?id=${notification.ID_GRUPO}&tab=mis_grupos`;
                        case 'group-publication':
                            return `${groupPageUrl}?id=${notification.ID_GRUPO}&tab=mis_grupos`;
                        case 'like':
                        case 'comment':
                        case 'reply':
                        case 'like-comment':
                        case 'mention-blogui':
                        case 'mention-blogui-comment':
                        case 'mention-user':
                        case 'mention-user-comment':
                        case 'request-access':
                            const hash = notification.COMMENT_ID ? `#comment-${notification.COMMENT_ID}` : '';
                            return `${articleBaseUrl}${notification.ARTICLE_ID}${hash}`;
                        case 'follow':
                        case 'follower-new-category':
                            return `${this.ref_rel}perfil?id=${notification.FROM_USER}`;
                        case 'approved-category':
                            return this.getApprovedCategoryLink(notification);
                        case 'insignia':
                            return `${this.ref_rel}mis-articulos`;
                        case 'challenge-inscription':
                        case 'challenge-notification':
                        case 'challenge-podium':
                        case 'challenge-ended':
                        case 'challenge-first-reminder':
                        case 'challenge-second-reminder':
                            const challengeTipo = this.getChallengeTipo(notification);
                            if(parseInt(challengeTipo) === 1 && (notification.TIPO === 'challenge-first-reminder' || notification.TIPO === 'challenge-second-reminder')) {
                                return 'javascript:void(0)';
                            }
                            if(notification.TIPO === 'challenge-first-reminder' || notification.TIPO === 'challenge-second-reminder') {
                                return `${this.ref_rel}crear-articulo`;
                            }
                            if((notification.TIPO === 'challenge-podium' || notification.TIPO === 'challenge-ended') && notification.ARTICLE_ID) {
                                return `${this.ref_rel}articulo?id=${notification.ARTICLE_ID}&edit=false`;
                            }
                            return `${this.ref_rel}challenges?share=${notification.CHALLENGE_ID}`;
                        case 'chat-message':
                            return `${this.ref_rel}chat?with=${notification.FROM_USER}`;

                        default:
                            return '#';
                    }
                },

                async handleChallengeNotificationClick(notification) {
                    this.markNotificationAsRead(notification);
                    
                    const challengeTipo = this.getChallengeTipo(notification);
                    if(parseInt(challengeTipo) === 1 && (notification.TIPO === 'challenge-first-reminder' || notification.TIPO === 'challenge-second-reminder')) {
                        await this.irAArticuloAleatorioDesdeNotificacion(notification);
                        return;
                    }
                    
                    const link = (this.getNotificationLink(notification) || '').trim();
                    console.log('🔗 Redirigiendo a notificación de reto con link:', link);
                    if (
                        link &&
                        link !== '#' &&
                        !link.startsWith('javascript:')
                    ) {
                        window.location.href = link;
                    }
                },

                async obtenerTagChallengeEscritura() {
                    try {
                        const challengesResponse = await axios.get(`${global_apiserver}/public/blogui/challenges/`);
                        
                        if(challengesResponse.data.response === "success" && challengesResponse.data.data && Array.isArray(challengesResponse.data.data)) {
                            const challenges = challengesResponse.data.data;
                            const challengesActivos = challenges.filter(c => c.ESTADO === 'activo');
                            const challengeEscritura = challengesActivos.find(c => parseInt(c.TIPO) === 0 || c.TIPO === "0" || c.TIPO === 0);
                            
                            if(challengeEscritura && challengeEscritura.TAG) {
                                const tagLimpio = challengeEscritura.TAG.replace('#', '');
                                return tagLimpio;
                            }
                        }
                        return null;
                    } catch(error) {
                        return null;
                    }
                },

                async irAArticuloAleatorioDesdeNotificacion(notification) {
                    if(!notification || !notification.ID_CHALLENGE) {
                        window.location.href = `${this.ref_rel}inicio`;
                        return;
                    }

                    try {
                        const tagLimpio = await this.obtenerTagChallengeEscritura();
                        
                        if(tagLimpio) {
                            const id_usuario = window.BLOGUI_USER_ID || null;
                            if(!id_usuario) {
                                const userData = localStorage.getItem('usuario');
                                if(userData) {
                                    const parsedData = JSON.parse(userData);
                                    if(parsedData && parsedData.ID) {
                                        id_usuario = parsedData.ID;
                                    }
                                }
                            }
                            
                            const params = {
                                contexto: 'tag',
                                tag: tagLimpio,
                                usuario_id: id_usuario || null
                            };
                            
                            const articuloResponse = await axios.get(`${global_apiserver}/public/blogui/articulo/siguiente`, { params });
                            
                            if(articuloResponse.data.response === "success" && articuloResponse.data.data && articuloResponse.data.data.ID) {
                                const url = `${this.ref_rel}articulo?id=${articuloResponse.data.data.ID}&edit=false&contexto=tag&tag=${encodeURIComponent(tagLimpio)}`;
                                window.location.href = url;
                            } else {
                                window.location.href = `${this.ref_rel}inicio?contexto=tag&tag=${encodeURIComponent(tagLimpio)}`;
                            }
                        } else {
                            window.location.href = `${this.ref_rel}inicio`;
                        }
                    } catch(error) {
                        window.location.href = `${this.ref_rel}inicio`;
                    }
                },

                getChallengeNotificationLink(notification) {
                    const challengeTipo = this.getChallengeTipo(notification);
                    if(parseInt(challengeTipo) === 1 && (notification.TIPO === 'challenge-first-reminder' || notification.TIPO === 'challenge-second-reminder')) {
                        return 'javascript:void(0)';
                    }
                    if(notification.TIPO === 'challenge-first-reminder' || notification.TIPO === 'challenge-second-reminder') {
                        return `${this.ref_rel}crear-articulo`;
                    }
                    if((notification.TIPO === 'challenge-podium' || notification.TIPO === 'challenge-ended') && notification.ARTICLE_ID) {
                        return `${this.ref_rel}articulo?id=${notification.ARTICLE_ID}&edit=false`;
                    }
                    return `${this.ref_rel}challenges?id=${notification.CHALLENGE_ID}`;
                },
                getNotificationTitle(notification) {
                    if(notification.TIPO === 'custom')
                    {
                        const customHandler = this.notificationMap.custom.title;
                        return typeof customHandler === 'function' ? customHandler(notification) : customHandler;
                    }
                    const titleHandler = this.notificationMap[notification.TIPO]?.title || this.notificationMap.default.title;
                    if(typeof titleHandler === 'function') {
                        const resultado = titleHandler.call(this, notification);
                        return resultado;
                    }
                    return titleHandler;
                },
                
                getNotificationIcon(notification) {
                    if(notification.TIPO === 'custom')
                    {
                        const customHandler = this.notificationMap.custom.icon;
                        return typeof customHandler === 'function' ? customHandler(notification) : customHandler;
                    }
                    return this.notificationMap[notification.TIPO]?.icon || this.notificationMap.default.icon;
                },

                getCustomNotificationLink(notification) {
                    if(notification.TIPO === 'custom' && this.notificationMap.custom.link)
                    {
                        const link = this.notificationMap.custom.link(notification);
                        return link ? `${this.ref_rel}${link}` : null;
                    }
                    return null;
                },

                async cargarIconosSVGCustom() {
                    const iconosPlaceholder = document.querySelectorAll('.custom-notification-icon[data-icon-url]');
                    for(const placeholder of iconosPlaceholder) {
                        const iconUrl = placeholder.getAttribute('data-icon-url');
                        if(!iconUrl) continue;
                        
                        try {
                            const response = await fetch(iconUrl);
                            if(response.ok) {
                                const svgContent = await response.text();
                                if(svgContent && svgContent.trim().startsWith('<svg')) {
                                    let svg = svgContent.trim();
                                    if(!svg.includes('width=') && !svg.includes('height=')) {
                                        svg = svg.replace('<svg', '<svg width="16" height="16"');
                                    } else {
                                        svg = svg.replace(/width="[^"]*"/gi, 'width="16"');
                                        svg = svg.replace(/height="[^"]*"/gi, 'height="16"');
                                    }
                                    svg = svg.replace(/stroke="currentColor"/gi, 'stroke="#F1928D"');
                                    svg = svg.replace(/stroke='currentColor'/gi, "stroke='#F1928D'");
                                    svg = svg.replace(/stroke=currentColor/gi, 'stroke="#F1928D"');
                                    if(!svg.match(/stroke="[^"]*"/i) && !svg.match(/stroke='[^']*'/i)) {
                                        svg = svg.replace('<svg', '<svg stroke="#F1928D"');
                                    }
                                    svg = svg.replace(/fill="currentColor"/gi, 'fill="#F1928D"');
                                    svg = svg.replace(/fill='currentColor'/gi, "fill='#F1928D'");
                                    svg = svg.replace(/fill=currentColor/gi, 'fill="#F1928D"');
                                    const strokeWidthMatch = svg.match(/stroke-width="([^"]*)"/i);
                                    if(strokeWidthMatch) {
                                        const strokeWidth = parseFloat(strokeWidthMatch[1]);
                                        if(strokeWidth > 2) {
                                            svg = svg.replace(/stroke-width="[^"]*"/gi, 'stroke-width="1.5"');
                                        }
                                    } else {
                                        svg = svg.replace('<svg', '<svg stroke-width="1.5"');
                                    }
                                    
                                    const svgElements = svg.match(/<(path|circle|line|rect|polygon|polyline|ellipse)([^>]*)>/gi);
                                    if(svgElements && svgElements.length > 1) {
                                        const hasCircle = svgElements.some(el => el.trim().startsWith('<circle'));
                                        const hasLine = svgElements.some(el => el.trim().startsWith('<line'));
                                        
                                        if(hasCircle && hasLine) {
                                            svgElements.forEach((element, index) => {
                                                if(element.trim().startsWith('<circle')) {
                                                    if(!element.match(/stroke="[^"]*"/i) && !element.match(/stroke='[^']*'/i)) {
                                                        const newElement = element.replace(/(<circle)/, '$1 stroke="#F1928D"');
                                                        svg = svg.replace(element, newElement);
                                                    } else {
                                                        svg = svg.replace(/<circle([^>]*)stroke="[^"]*"/gi, '<circle$1stroke="#F1928D"');
                                                        svg = svg.replace(/<circle([^>]*)stroke='[^']*'/gi, "<circle$1stroke='#F1928D'");
                                                    }
                                                } else if(element.trim().startsWith('<line')) {
                                                    if(!element.match(/stroke="[^"]*"/i) && !element.match(/stroke='[^']*'/i)) {
                                                        const newElement = element.replace(/(<line)/, '$1 stroke="#FFFFFF"');
                                                        svg = svg.replace(element, newElement);
                                                    } else {
                                                        svg = svg.replace(/<line([^>]*)stroke="[^"]*"/gi, '<line$1stroke="#FFFFFF"');
                                                        svg = svg.replace(/<line([^>]*)stroke='[^']*'/gi, "<line$1stroke='#FFFFFF'");
                                                    }
                                                } else if(element.trim().startsWith('<path')) {
                                                    if(index === 0) {
                                                        if(!element.match(/stroke="[^"]*"/i) && !element.match(/stroke='[^']*'/i)) {
                                                            const newElement = element.replace(/(<path)/, '$1 stroke="#F1928D"');
                                                            svg = svg.replace(element, newElement);
                                                        } else {
                                                            svg = svg.replace(/<path([^>]*)stroke="[^"]*"/gi, '<path$1stroke="#F1928D"');
                                                            svg = svg.replace(/<path([^>]*)stroke='[^']*'/gi, "<path$1stroke='#F1928D'");
                                                        }
                                                    } else {
                                                        if(!element.match(/stroke="[^"]*"/i) && !element.match(/stroke='[^']*'/i)) {
                                                            const newElement = element.replace(/(<path)/, '$1 stroke="#FFFFFF"');
                                                            svg = svg.replace(element, newElement);
                                                        } else {
                                                            svg = svg.replace(/<path([^>]*)stroke="[^"]*"/gi, '<path$1stroke="#FFFFFF"');
                                                            svg = svg.replace(/<path([^>]*)stroke='[^']*'/gi, "<path$1stroke='#FFFFFF'");
                                                        }
                                                    }
                                                } else {
                                                    if(index === 0) {
                                                        if(!element.match(/stroke="[^"]*"/i) && !element.match(/stroke='[^']*'/i)) {
                                                            const newElement = element.replace(/(<(rect|polygon|polyline|ellipse))/, '$1 stroke="#F1928D"');
                                                            svg = svg.replace(element, newElement);
                                                        }
                                                    } else {
                                                        if(!element.match(/stroke="[^"]*"/i) && !element.match(/stroke='[^']*'/i)) {
                                                            const newElement = element.replace(/(<(rect|polygon|polyline|ellipse))/, '$1 stroke="#FFFFFF"');
                                                            svg = svg.replace(element, newElement);
                                                        }
                                                    }
                                                }
                                            });
                                        } else {
                                            svgElements.forEach((element, index) => {
                                                if(index === 0) {
                                                    if(!element.match(/stroke="[^"]*"/i) && !element.match(/stroke='[^']*'/i)) {
                                                        const tagName = element.match(/<(\w+)/)[1];
                                                        const newElement = element.replace(new RegExp(`<${tagName}`), `<${tagName} stroke="#F1928D"`);
                                                        svg = svg.replace(element, newElement);
                                                    } else {
                                                        const tagName = element.match(/<(\w+)/)[1];
                                                        svg = svg.replace(new RegExp(`<${tagName}([^>]*)stroke="[^"]*"`, 'gi'), `<${tagName}$1stroke="#F1928D"`);
                                                        svg = svg.replace(new RegExp(`<${tagName}([^>]*)stroke='[^']*'`, 'gi'), `<${tagName}$1stroke='#F1928D'`);
                                                    }
                                                } else {
                                                    if(!element.match(/stroke="[^"]*"/i) && !element.match(/stroke='[^']*'/i)) {
                                                        const tagName = element.match(/<(\w+)/)[1];
                                                        const newElement = element.replace(new RegExp(`<${tagName}`), `<${tagName} stroke="#FFFFFF"`);
                                                        svg = svg.replace(element, newElement);
                                                    } else {
                                                        const tagName = element.match(/<(\w+)/)[1];
                                                        svg = svg.replace(new RegExp(`<${tagName}([^>]*)stroke="[^"]*"`, 'gi'), `<${tagName}$1stroke="#FFFFFF"`);
                                                        svg = svg.replace(new RegExp(`<${tagName}([^>]*)stroke='[^']*'`, 'gi'), `<${tagName}$1stroke='#FFFFFF'`);
                                                    }
                                                }
                                            });
                                        }
                                    } else if(svgElements && svgElements.length === 1) {
                                        const element = svgElements[0];
                                        if(!element.match(/stroke="[^"]*"/i) && !element.match(/stroke='[^']*'/i)) {
                                            const tagName = element.match(/<(\w+)/)[1];
                                            const newElement = element.replace(new RegExp(`<${tagName}`), `<${tagName} stroke="#F1928D"`);
                                            svg = svg.replace(element, newElement);
                                        } else {
                                            const tagName = element.match(/<(\w+)/)[1];
                                            svg = svg.replace(new RegExp(`<${tagName}([^>]*)stroke="[^"]*"`, 'gi'), `<${tagName}$1stroke="#F1928D"`);
                                            svg = svg.replace(new RegExp(`<${tagName}([^>]*)stroke='[^']*'`, 'gi'), `<${tagName}$1stroke='#F1928D'`);
                                        }
                                    }
                                    placeholder.innerHTML = svg;
                                    placeholder.removeAttribute('data-icon-url');
                                }
                            }
                        } catch(error) {
                            console.warn('Error al cargar icono SVG:', iconUrl, error);
                        }
                    }
                },

                getIconClass(tipo) {
                    const iconClasses = {
                        'comment': 'comment-icon',
                        'reply': 'comment-icon',
                        'like': 'like-icon',
                        'like-comment': 'like-icon',
                        'follow': 'follow-icon',
                        'mention-blogui': 'mention-icon',
                        'mention-blogui-comment': 'mention-icon',
                        'mention-user': 'mention-icon',
                        'mention-user-comment': 'mention-icon',
                        'approved-category': 'success-icon',
                        'request-access': 'request-icon',
                        'GROUP_JOIN_PUBLIC': 'follow-icon',
                        'GROUP_REQUEST_PRIVATE': 'request-icon',
                        'GROUP_ACCEPT_PRIVATE': 'success-icon',
                        'group-publication': 'group-publication-icon',
                        'default': 'comment-icon'
                    };
                    return iconClasses[tipo] || iconClasses.default;
                },
                async markAllAsRead() {
                    if(this.bloguiUser) {
                        try {
                            const notificationInfo = {
                                id_usuario: this.bloguiUser.ID,
                                visto: 1
                            };
                            const response = await axios.put(`${global_apiserver}/public/blogui/user/notifications/viewed/`, notificationInfo);
                            
                            if(response.data.response === 'success') {
                                // Actualizar localmente todas las notificaciones como leídas
                                this.notifications.forEach(notification => {
                                    notification.VISTO = 1;
                                    notification.NUEVA = 0;
                                });
                                this.nuevas = false;
                            }
                        } catch (error) {

                        }
                    } else {

                    }
                },
                async markNotificationAsRead(notification) {
                    if(this.bloguiUser) {
                        try {
                            // Para notificaciones de like, usar NOTIFICATION_ID si existe
                            let notificationId = notification.NOTIFICATION_ID || notification.ID;
                            

                            
                            const data = {
                                id: notificationId
                            };
                            
                            const response = await axios.put(`${global_apiserver}/public/blogui/user/notification/mark-read/`, data);
                            
                            if(response.data.response === 'success') {
                                // Actualizar la notificación local
                                notification.VISTO = 1;
                                notification.NUEVA = 0;
                                // Verificar si quedan notificaciones sin leer
                                this.checkUnreadNotifications();
                            }
                        } catch (error) {

                        }
                    }
                },
                checkUnreadNotifications() {
                    const unreadNotifications = this.notifications.filter(n => n.VISTO != 1);
                    this.nuevas = unreadNotifications.length > 0;
                },
                handleClickOutside(event) {
                    const input = this.$el.querySelector('#read');
                    const resultados = this.$el.querySelector('.search-results');

                    if (input && resultados && !input.contains(event.target) && !resultados.contains(event.target)) {
                        this.mostrarResultados = false;
                    } else if (input && !resultados && !input.contains(event.target)) {// verificar que existan antes de usarlos porque antes al intentar ejecutar contains sobre un elemento null daba error
                        this.mostrarResultados = false;
                    }
                },
                handleKeydown(event) {
                    if (event.key === 'Enter') {
                        const busqueda = this.busqueda.trim();
                        
                        if (busqueda) {
                            // Si empieza con #, buscar por tag aunque no exista
                            if (busqueda.startsWith('#')) {
                                const tag = busqueda.substring(1); // Remover el #
                                this.filtrarPorTag(encodeURIComponent(tag));
                            } else {
                                // Búsqueda normal - redirigir a página de búsqueda
                                this.realizarBusquedaGeneral(busqueda);
                            }
                        }
                    }
                },
                realizarBusquedaGeneral(termino) {
                    // Limpiar búsqueda actual
                    this.busqueda = "";
                    this.mostrarBusqueda = false;
                    this.mostrarResultados = false;
                    this.busquedaAutores = [];
                    this.busquedaArticulos = [];
                    this.busquedaCategorias = [];
                    this.busquedaTags = [];
                    
                    // Redirigir a página de inicio con parámetro de búsqueda general
                    window.location.href = `inicio?busqueda=${encodeURIComponent(termino)}`;
                },

                async getMentionNotifications() {
                    if (!this.bloguiUser) return [];
                    try {
                        const res = await axios.get(
                        `${global_apiserver}/public/blogui/user/mention-notifications`,
                        { params: { id_usuario: this.bloguiUser.ID } }
                        );
                        if (res.data.response !== 'success') return [];
                        // Normalizar a tu shape
                        return (res.data.data || []);
                    } catch (e) {

                        return [];
                    }
                },

                dismissVerificationAlert() {
                    this.showVerificationAlert = false;
                    document.body.classList.remove('has-verification-alert');
                },

                async loadChallengeBanner() {
                    if(!this.bloguiUser || !this.bloguiUser.ID) {
                        return;
                    }
                    if(this.winnerBannerActive || (this.winnerBanner && this.winnerBanner.visible !== false)) {
                        return;
                    }
                    
                    await this.loadChallengeBannerGlobal();
                    
                    const path = window.location.pathname.split('?')[0];
                    const pathSegments = path.split('/').filter(Boolean);
                    const lastSegment = pathSegments[pathSegments.length - 1] || '';
                    const isArticleView = lastSegment === 'articulo' || lastSegment.startsWith('articulo?');
                    
                    if(window.location.pathname.includes('crear-articulo')) {
                        return;
                    }
                    
                    this.awaitingArticleBanner = isArticleView;
                    
                    window.BLOGUI_CHALLENGE_CONTEXT = {
                        userChallenges: [],
                        activeChallengesCount: 0,
                        challenge: null
                    };
                    
                    try {
                        const challengesResponse = await axios.get(`${global_apiserver}/public/blogui/challenges/`);
                        if(challengesResponse.data.response === 'success') {
                            const allChallenges = challengesResponse.data.data || [];
                            const activeChallenges = allChallenges.filter(c => c.ESTADO === 'activo');
                            this.activeChallengesCount = activeChallenges.length;
                            
                            let inscripcionIds = [];
                            let hasPublications = false;
                            
                            try {
                                const inscripcionesResponse = await axios.get(`${global_apiserver}/public/blogui/challenges_inscripciones_usuario/?id_usuario=${this.bloguiUser.ID}`);
                                if(inscripcionesResponse.data.response === 'success') {
                                    inscripcionIds = inscripcionesResponse.data.data.ids || [];
                                    hasPublications = inscripcionesResponse.data.data.has_publications || false;
                                }
                            } catch(error) {
                                // ignorar errores de inscripciones
                            }
                            
                            this.userChallenges = activeChallenges.filter(c => inscripcionIds.includes(String(c.ID)));
                            this.userHasPublications = hasPublications;
                            
                            if(this.userChallenges.length > 0) {
                                this.challengeBannerData = this.userChallenges[0];
                            } else if(this.activeChallengesCount > 0) {
                                this.challengeBannerData = activeChallenges[0] || null;
                            } else {
                                this.challengeBannerData = null;
                            }
                            
                            if(!this.awaitingArticleBanner) {
                                this.setChallengeBanner();
                            }
                        } else if(!this.awaitingArticleBanner) {
                            this.challengeBanner = null;
                        }
                    } catch(error) {
                        if(!this.awaitingArticleBanner) {
                            this.challengeBanner = null;
                        }
                    }
                },

                setChallengeBanner() {
                    if(this.winnerBannerActive || (this.winnerBanner && this.winnerBanner.visible !== false)) {
                        return;
                    }
                    
                    if(this.contextualBanner) {
                        this.challengeBanner = null;
                        return;
                    }
                    
                    const banner = this.buildChallengeBanner();
                    if(banner && this.isBannerSuppressed(banner)) {
                        this.challengeBanner = null;
                        return;
                    }
                    this.challengeBanner = banner;
                },

                async loadContextualBanner() {
                    const currentPath = window.location.pathname.toLowerCase();
                    const pathSegments = currentPath.split('/').filter(Boolean);
                    const lastSegment = pathSegments[pathSegments.length - 1] || '';
                    
                    let ruta = '';
                    
                    if(currentPath.includes('inicio') || lastSegment === 'inicio' || (pathSegments.length === 0 && !currentPath.includes('/'))) {
                        ruta = 'inicio';
                    } else if(currentPath.includes('grupos-de-lectura')) {
                        ruta = 'grupos-de-lectura';
                    } else if(currentPath.includes('grupos-lectura') || currentPath.includes('grupos')) {
                        ruta = 'grupos-lectura';
                    } else if(currentPath.includes('challenges')) {
                        ruta = 'challenges';
                    } else if(currentPath.includes('perfil')) {
                        ruta = 'perfil';
                    } else if(currentPath.includes('mis-articulos')) {
                        ruta = 'mis-articulos';
                    } else if(currentPath.includes('comunidad')) {
                        ruta = 'comunidad';
                    } else if(currentPath.includes('guardados') || currentPath.includes('bloguiteca')) {
                        ruta = 'guardados';
                    } else if(currentPath.includes('crear-articulo')) {
                        ruta = 'crear-articulo';
                    } else if(currentPath.includes('chat')) {
                        ruta = 'chat';
                    } else if(currentPath.includes('confi-perfil')) {
                        ruta = 'confi-perfil';
                    } else if(lastSegment) {
                        ruta = lastSegment;
                    }
                    
                    if(!ruta) {
                        this.contextualBanner = null;
                        return;
                    }
                    
                    try {
                        const response = await axios.get(`${global_apiserver}/public/blogui/banner-contextual/?ruta=${ruta}`);
                        if(response.data.response === 'success' && response.data.data) {
                            const bannerData = response.data.data;
                            
                            let banner = {
                                priority: bannerData.PRIORIDAD || 20,
                                dismissKey: `contextual_banner_${ruta}`,
                                dismissHours: bannerData.DISMISS_HOURS || 24,
                                visible: true,
                                type: `contextual-${ruta}`,
                                icon: bannerData.ICONO || '',
                                primaryAction: null
                            };
                            
                            if(bannerData.TIPO === 'challenge') {
                                banner.type = 'contextual-challenge';
                                
                                let challenge = null;
                                let challengeTitle = '';
                                let challengeTag = '';
                                
                                if(bannerData.ID_CHALLENGE) {
                                    if(bannerData.CHALLENGE_NOMBRE) {
                                        challengeTitle = bannerData.CHALLENGE_NOMBRE;
                                    }
                                    if(bannerData.CHALLENGE_HASHTAG) {
                                        challengeTag = bannerData.CHALLENGE_HASHTAG;
                                    }
                                    if(!challengeTitle) {
                                        this.contextualBanner = null;
                                        this.setChallengeBanner();
                                        return;
                                    }
                                } else {
                                    if(!this.challengeBannerData || (!this.activeChallengesCount || this.activeChallengesCount === 0)) {
                                        try {
                                            const challengesResponse = await axios.get(`${global_apiserver}/public/blogui/challenges/`);
                                            if(challengesResponse.data.response === 'success') {
                                                const allChallenges = challengesResponse.data.data || [];
                                                const activeChallenges = allChallenges.filter(c => c.ESTADO === 'activo');
                                                this.activeChallengesCount = activeChallenges.length;
                                                if(activeChallenges.length > 0) {
                                                    challenge = activeChallenges[0];
                                                    this.challengeBannerData = challenge;
                                                    challengeTitle = challenge.TITULO || '';
                                                    challengeTag = challenge.TAG || '';
                                                }
                                            }
                                        } catch(error) {
                                        }
                                    } else {
                                        challenge = this.challengeBannerData;
                                        challengeTitle = challenge.TITULO || '';
                                        challengeTag = challenge.TAG || '';
                                    }
                                    
                                    if(!bannerData.ID_CHALLENGE && (!challenge || !challengeTitle)) {
                                        this.contextualBanner = null;
                                        this.setChallengeBanner();
                                        return;
                                    }
                                }
                                
                                if(challengeTitle) {
                                    banner.challengeTitle = challengeTitle;
                                }
                                
                                const mostrarTag = bannerData.MOSTRAR_TAG != null && bannerData.MOSTRAR_TAG != 0 && bannerData.MOSTRAR_TAG != '0' && bannerData.MOSTRAR_TAG != false && (bannerData.MOSTRAR_TAG == 1 || bannerData.MOSTRAR_TAG === '1' || bannerData.MOSTRAR_TAG === true);
                                if(challengeTag && mostrarTag) {
                                    banner.challengeTag = this.formatTagLabel(challengeTag);
                                    banner.tagHref = this.getTagLink(challengeTag);
                                } else {
                                    delete banner.challengeTag;
                                    delete banner.tagHref;
                                }
                                
                                const abrirModal = bannerData.ABRIR_MODAL == 1 || bannerData.ABRIR_MODAL === '1' || bannerData.ABRIR_MODAL === true;
                                let challengeIdParaModal = null;
                                if(abrirModal) {
                                    if(bannerData.ID_CHALLENGE) {
                                        challengeIdParaModal = bannerData.ID_CHALLENGE;
                                    } else if(challenge && challenge.ID) {
                                        challengeIdParaModal = challenge.ID;
                                    }
                                    if(challengeIdParaModal) {
                                        banner.openModal = true;
                                        banner.challengeId = challengeIdParaModal;
                                    }
                                }
                                
                                let textoBanner = bannerData.TEXTO || '';
                                if(textoBanner) {
                                    const challengeCount = this.activeChallengesCount || 1;
                                    const extraCount = Math.max(0, challengeCount - 1);
                                    const extraChallenges = extraCount > 0 ? ` y ${extraCount} más` : '';
                                    
                                    textoBanner = this.reemplazarVariablesBanner(textoBanner, {
                                        title: challengeTitle || '',
                                        count: challengeCount,
                                        extra: extraChallenges
                                    });
                                }
                                
                                if(bannerData.TEXTO_BOTON && bannerData.TEXTO_BOTON.trim()) {
                                    let urlBoton = null;
                                    if(abrirModal && challengeIdParaModal) {
                                        urlBoton = `${this.ref_rel}challenges?share=${challengeIdParaModal}`;
                                    } else {
                                        urlBoton = bannerData.URL_BOTON ? bannerData.URL_BOTON.trim() : '';
                                        if(urlBoton && urlBoton.includes('{tag}') && challengeTag) {
                                            urlBoton = this.reemplazarVariablesURL(urlBoton, { tag: challengeTag });
                                        }
                                        if(!urlBoton && mostrarTag && banner.tagHref) {
                                            urlBoton = banner.tagHref;
                                        }
                                        if(urlBoton && !urlBoton.startsWith('http') && !urlBoton.startsWith('/') && !urlBoton.startsWith('#')) {
                                            urlBoton = `${this.ref_rel}${urlBoton}`;
                                        }
                                    }
                                    banner.primaryAction = {
                                        label: bannerData.TEXTO_BOTON,
                                        href: urlBoton
                                    };
                                } else {
                                    banner.primaryAction = null;
                                }
                                
                                if(banner && this.isBannerSuppressed(banner)) {
                                    this.contextualBanner = null;
                                    this.setChallengeBanner();
                                } else {
                                    this.contextualBanner = banner;
                                    this.contextualBannerText = textoBanner;
                                    if(this.contextualBanner) {
                                        this.challengeBanner = null;
                                    }
                                }
                                return;
                            }
                            
                            if(bannerData.TEXTO_BOTON && bannerData.TEXTO_BOTON.trim()) {
                                let urlBoton = bannerData.URL_BOTON ? bannerData.URL_BOTON.trim() : '';
                                if(urlBoton && !urlBoton.startsWith('http') && !urlBoton.startsWith('/') && !urlBoton.startsWith('#')) {
                                    urlBoton = `${this.ref_rel}${urlBoton}`;
                                }
                                banner.primaryAction = {
                                    label: bannerData.TEXTO_BOTON,
                                    href: urlBoton || null
                                };
                            } else {
                                banner.primaryAction = null;
                            }
                            
                            if(banner && this.isBannerSuppressed(banner)) {
                                this.contextualBanner = null;
                                this.setChallengeBanner();
                            } else {
                                this.contextualBanner = banner;
                                this.contextualBannerText = bannerData.TEXTO || '';
                                
                                if(this.contextualBanner) {
                                    this.challengeBanner = null;
                                } else {
                                    this.setChallengeBanner();
                                }
                            }
                        } else {
                            this.contextualBanner = null;
                        }
                        
                        if(this.contextualBanner) {
                            this.challengeBanner = null;
                        } else {
                            this.setChallengeBanner();
                        }
                    } catch(error) {
                        this.contextualBanner = null;
                        this.setChallengeBanner();
                    }
                },

                async loadChallengeBannerGlobal() {
                    try {
                        const etapas = ['discovery', 'pending', 'progress', 'article'];
                        this.challengeBannerGlobal = {};
                        
                        for(const etapa of etapas) {
                            const response = await axios.get(`${global_apiserver}/public/blogui/banner-challenge-global/?etapa=${etapa}`);
                            if(response.data.response === 'success' && response.data.data) {
                                this.challengeBannerGlobal[etapa] = response.data.data;
                            }
                        }
                    } catch(error) {
                        this.challengeBannerGlobal = {};
                    }
                },

                async buildContextualBanner() {
                    await this.loadContextualBanner();
                },

                buildChallengeBanner() {
                    if(this.contextualBanner) {
                        return null;
                    }
                    
                    const currentPath = window.location.pathname.toLowerCase();
                    const isInMainPage = currentPath.includes('challenges') ||
                                        currentPath.includes('crear-articulo');
                    
                    if(isInMainPage) {
                        return null;
                    }
                    
                    if(this.activeChallengesCount === 0) {
                        return null;
                    }
                    
                    if(this.userChallenges.length > 0) {
                        const challenge = this.challengeBannerData || this.userChallenges[0];
                        if(!challenge) {
                            return null;
                        }
                        const challengeCount = this.userChallenges.length;
                        const extraCount = Math.max(0, challengeCount - 1);
                        const extraChallenges = extraCount > 0 ? ` y ${extraCount} más` : '';
                        const tagLabel = this.formatTagLabel(challenge.TAG);
                        const tagHref = tagLabel ? this.getTagLink(challenge.TAG) : null;
                        
                        if(this.userHasPublications) {
                            const globalBanner = this.challengeBannerGlobal['progress'];
                            if(!globalBanner) {
                                return null;
                            }
                            const baseBanner = {
                                priority: globalBanner ? (globalBanner.PRIORIDAD || 10) : 10,
                                dismissKey: 'challenge_banner_dismissed',
                                dismissHours: globalBanner ? (globalBanner.DISMISS_HOURS || 24) : 24,
                                visible: true,
                                icon: globalBanner && globalBanner.ICONO ? globalBanner.ICONO : '🏆'
                            };
                            
                            let texto = globalBanner && globalBanner.TEXTO 
                                ? globalBanner.TEXTO 
                                : `¡${challengeCount > 1 ? 'Tus textos están en marcha' : 'Tu texto está en marcha'}! Interactúa en el hashtag`;
                            
                            if(globalBanner && globalBanner.TEXTO) {
                                texto = this.reemplazarVariablesBanner(texto, {
                                    title: challenge.TITULO || '',
                                    count: challengeCount,
                                    extra: extraChallenges
                                });
                            }
                            
                            const mostrarTag = globalBanner && globalBanner.MOSTRAR_TAG != null && globalBanner.MOSTRAR_TAG != 0 && globalBanner.MOSTRAR_TAG != '0' && globalBanner.MOSTRAR_TAG != false && (globalBanner.MOSTRAR_TAG == 1 || globalBanner.MOSTRAR_TAG === '1' || globalBanner.MOSTRAR_TAG === true);
                            
                            const bannerResult = {
                                ...baseBanner,
                                type: 'challenge-progress',
                                challengeTitle: challenge.TITULO || '',
                                extraChallenges,
                                challengeCount,
                                challengeBannerText: texto
                            };
                            
                            if(mostrarTag && tagLabel) {
                                bannerResult.challengeTag = tagLabel;
                                bannerResult.tagHref = tagHref;
                            }
                            
                            const textoBoton = globalBanner && globalBanner.TEXTO_BOTON ? globalBanner.TEXTO_BOTON.trim() : '';
                            let urlBoton = globalBanner && globalBanner.URL_BOTON ? globalBanner.URL_BOTON.trim() : '';
                            
                            if(textoBoton) {
                                if(urlBoton && urlBoton.includes('{tag}')) {
                                    urlBoton = this.reemplazarVariablesURL(urlBoton, { tag: challenge.TAG });
                                }
                                
                                bannerResult.primaryAction = {
                                    label: textoBoton,
                                    href: urlBoton ? (urlBoton.startsWith('http') ? urlBoton : `${this.ref_rel}${urlBoton}`) : (mostrarTag && tagHref ? tagHref : null)
                                };
                            } else {
                                bannerResult.primaryAction = null;
                            }
                            
                            return bannerResult;
                        }
                        
                        const globalBanner = this.challengeBannerGlobal['pending'];
                        if(!globalBanner) {
                            return null;
                        }
                        const baseBanner = {
                            priority: globalBanner ? (globalBanner.PRIORIDAD || 10) : 10,
                            dismissKey: 'challenge_banner_dismissed',
                            dismissHours: globalBanner ? (globalBanner.DISMISS_HOURS || 24) : 24,
                            visible: true,
                            icon: globalBanner && globalBanner.ICONO ? globalBanner.ICONO : '🏆'
                        };
                        
                        let texto = globalBanner && globalBanner.TEXTO 
                            ? globalBanner.TEXTO 
                            : `¡Estás inscrito en <strong>${challenge.TITULO || ''}</strong>${extraChallenges}!`;
                        
                        if(globalBanner && globalBanner.TEXTO) {
                            texto = this.reemplazarVariablesBanner(texto, {
                                title: challenge.TITULO || '',
                                count: challengeCount,
                                extra: extraChallenges
                            });
                        }
                        
                        const mostrarTag = globalBanner && (globalBanner.MOSTRAR_TAG == 1 || globalBanner.MOSTRAR_TAG === '1' || globalBanner.MOSTRAR_TAG === true);
                        
                        const textoBotonPending = globalBanner && globalBanner.TEXTO_BOTON ? globalBanner.TEXTO_BOTON.trim() : '';
                        let urlBotonPending = globalBanner && globalBanner.URL_BOTON ? globalBanner.URL_BOTON.trim() : '';
                        
                        const bannerResult = {
                            ...baseBanner,
                            type: 'challenge-pending',
                            challengeTitle: challenge.TITULO || '',
                            extraChallenges,
                            challengeCount,
                            challengeBannerText: texto
                        };
                        
                        if(textoBotonPending) {
                            if(urlBotonPending && urlBotonPending.includes('{tag}')) {
                                urlBotonPending = this.reemplazarVariablesURL(urlBotonPending, { tag: challenge.TAG });
                            }
                            
                            bannerResult.primaryAction = {
                                label: textoBotonPending,
                                href: urlBotonPending ? (urlBotonPending.startsWith('http') ? urlBotonPending : `${this.ref_rel}${urlBotonPending}`) : `${this.ref_rel}crear-articulo`
                            };
                        } else {
                            bannerResult.primaryAction = null;
                        }
                        
                        if(mostrarTag && tagLabel) {
                            bannerResult.challengeTag = tagLabel;
                            bannerResult.tagHref = tagHref;
                        }
                        
                        return bannerResult;
                    }
                    
                    const globalBanner = this.challengeBannerGlobal['discovery'];
                    if(!globalBanner) {
                        return null;
                    }
                    const baseBanner = {
                        priority: globalBanner ? (globalBanner.PRIORIDAD || 10) : 10,
                        dismissKey: 'challenge_banner_dismissed',
                        dismissHours: globalBanner ? (globalBanner.DISMISS_HOURS || 24) : 24,
                        visible: true,
                        icon: globalBanner && globalBanner.ICONO ? globalBanner.ICONO : '🏆'
                    };
                    
                    let texto = globalBanner && globalBanner.TEXTO 
                        ? globalBanner.TEXTO 
                        : `🎯 ¡Hay ${this.activeChallengesCount} challenge${this.activeChallengesCount > 1 ? 's' : ''} activo${this.activeChallengesCount > 1 ? 's' : ''}! Demuestra tu talento.`;
                    
                    if(globalBanner && globalBanner.TEXTO) {
                        texto = this.reemplazarVariablesBanner(texto, {
                            title: '',
                            count: this.activeChallengesCount,
                            extra: ''
                        });
                    }
                    
                    const textoBotonDiscovery = globalBanner && globalBanner.TEXTO_BOTON ? globalBanner.TEXTO_BOTON.trim() : '';
                    let urlBotonDiscovery = globalBanner && globalBanner.URL_BOTON ? globalBanner.URL_BOTON.trim() : '';
                    
                    const bannerResult = {
                        ...baseBanner,
                        type: 'challenge-discovery',
                        challengeCount: this.activeChallengesCount,
                        challengeBannerText: texto
                    };
                    
                    if(textoBotonDiscovery) {
                        if(urlBotonDiscovery && urlBotonDiscovery.includes('{tag}') && this.challengeBannerData && this.challengeBannerData.TAG) {
                            urlBotonDiscovery = this.reemplazarVariablesURL(urlBotonDiscovery, { tag: this.challengeBannerData.TAG });
                        }
                        
                        bannerResult.primaryAction = {
                            label: textoBotonDiscovery,
                            href: urlBotonDiscovery ? (urlBotonDiscovery.startsWith('http') ? urlBotonDiscovery : `${this.ref_rel}${urlBotonDiscovery}`) : `${this.ref_rel}challenges`
                        };
                    } else {
                        bannerResult.primaryAction = null;
                    }
                    
                    return bannerResult;
                },

                dismissCurrentBanner() {
                    const banner = this.currentBanner;
                    if(!banner) {
                        return;
                    }
                    if(banner.dismissKey) {
                        this.rememberBannerDismissal(banner);
                    }
                    if(banner.type === 'winner') {
                        this.winnerBanner = null;
                        this.winnerBannerActive = false;
                        this.setChallengeBanner();
                    } else if(banner.type === 'article-challenge') {
                        this.articleBanner = null;
                        this.setChallengeBanner();
                    } else if(banner.type && banner.type.startsWith('contextual-')) {
                        this.contextualBanner = null;
                        this.setChallengeBanner();
                    } else {
                        this.challengeBanner = null;
                        this.setChallengeBanner();
                    }
                },

                handleArticleChallengeEvent(event) {
                    if(!event || !event.detail || !event.detail.challenge) {
                        return;
                    }
                    if(event.detail.challenge && event.detail.challenge.ESTADO && event.detail.challenge.ESTADO !== 'activo') {
                        this.awaitingArticleBanner = false;
                        this.articleBanner = null;
                        this.setChallengeBanner();
                        return;
                    }
                    const { challenge, articleId } = event.detail;
                    const tagLabel = this.formatTagLabel(challenge.TAG);
                    const tagHref = tagLabel ? this.getTagLink(challenge.TAG) : null;
                    const globalBanner = this.challengeBannerGlobal['article'];
                    if(!globalBanner) {
                        this.awaitingArticleBanner = false;
                        this.articleBanner = null;
                        this.setChallengeBanner();
                        return;
                    }
                    let texto = globalBanner.TEXTO 
                        ? globalBanner.TEXTO 
                        : `Este artículo está participando en <strong>${challenge.TITULO || ''}</strong>`;

                    if(globalBanner && globalBanner.TEXTO) {
                        texto = this.reemplazarVariablesBanner(texto, {
                            title: challenge.TITULO || '',
                            count: 1,
                            extra: ''
                        });
                    }
                    
                    const mostrarTag = globalBanner && (globalBanner.MOSTRAR_TAG == 1 || globalBanner.MOSTRAR_TAG === '1' || globalBanner.MOSTRAR_TAG === true);
                    const banner = {
                        type: 'article-challenge',
                        priority: globalBanner ? (globalBanner.PRIORIDAD || 30) : 30,
                        icon: globalBanner && globalBanner.ICONO ? globalBanner.ICONO : '🏆',
                        challengeTitle: challenge.TITULO || '',
                        challengeBannerText: texto,
                        dismissKey: articleId ? `article_banner_dismissed_${articleId}` : null,
                        dismissHours: globalBanner ? (globalBanner.DISMISS_HOURS || 12) : 12,
                        visible: true,
                        articleId
                    };
                    
                    if(mostrarTag && tagLabel) {
                        banner.challengeTag = tagLabel;
                        banner.tagHref = tagHref;
                    }
                    
                    const textoBotonArticle = globalBanner && globalBanner.TEXTO_BOTON ? globalBanner.TEXTO_BOTON.trim() : '';
                    let urlBotonArticle = globalBanner && globalBanner.URL_BOTON ? globalBanner.URL_BOTON.trim() : '';
                    
                    if(textoBotonArticle) {
                        if(urlBotonArticle && urlBotonArticle.includes('{tag}')) {
                            urlBotonArticle = this.reemplazarVariablesURL(urlBotonArticle, { tag: challenge.TAG });
                        }
                        
                        banner.primaryAction = {
                            label: textoBotonArticle,
                            href: urlBotonArticle ? (urlBotonArticle.startsWith('http') ? urlBotonArticle : `${this.ref_rel}${urlBotonArticle}`) : (mostrarTag && tagHref ? tagHref : null)
                        };
                    } else {
                        banner.primaryAction = null;
                    }
                    
                    if(this.isBannerSuppressed(banner)) {
                        this.articleBanner = null;
                        if(!this.awaitingArticleBanner) {
                            this.setChallengeBanner();
                        }
                        return;
                    }
                    
                    this.awaitingArticleBanner = false;
                    this.articleBanner = banner;
                    this.userHasPublications = true;
                    this.setChallengeBanner();
                },

                handleArticleChallengeClear() {
                    this.articleBanner = null;
                },

                isBannerSuppressed(banner) {
                    if(!banner || !banner.dismissKey) {
                        return false;
                    }
                    try {
                        const stored = localStorage.getItem(banner.dismissKey);
                        if(!stored) {
                            return false;
                        }
                        const ttl = banner.dismissHours || 24;
                        const elapsed = Date.now() - new Date(stored).getTime();
                        return elapsed < ttl * 60 * 60 * 1000;
                    } catch(error) {
                        return false;
                    }
                },

                rememberBannerDismissal(banner) {
                    if(!banner || !banner.dismissKey) {
                        return;
                    }
                    try {
                        localStorage.setItem(banner.dismissKey, new Date().toISOString());
                    } catch(error) {
                        console.warn('No se pudo guardar la preferencia del banner', error);
                    }
                },

                formatTagLabel(tag) {
                    if(!tag) {
                        return null;
                    }
                    return tag.startsWith('#') ? tag : `#${tag}`;
                },

                normalizeTag(tag) {
                    if(!tag) {
                        return '';
                    }
                    return tag.startsWith('#') ? tag.substring(1) : tag;
                },

                getTagLink(tag) {
                    const clean = this.normalizeTag(tag);
                    if(!clean) {
                        return `${this.ref_rel}inicio`;
                    }
                    return `${this.ref_rel}inicio?tag=${encodeURIComponent(clean)}`;
                },

                reemplazarVariablesURL(url, variables) {
                    if(!url) return url;
                    let resultado = url;
                    if(variables.tag !== undefined && variables.tag !== null) {
                        const cleanTag = this.normalizeTag(variables.tag);
                        resultado = resultado.replace(/\{tag\}/gi, encodeURIComponent(cleanTag));
                    }
                    return resultado;
                },

                reemplazarVariablesBanner(texto, variables) {
                    if(!texto) return texto;
                    let resultado = texto;
                    if(variables.title !== undefined && variables.title !== null) {
                        const titleValue = variables.title ? `<strong>${variables.title}</strong>` : '';
                        resultado = resultado.replace(/\{title\}/gi, titleValue);
                    }
                    if(variables.count !== undefined && variables.count !== null) {
                        resultado = resultado.replace(/\{count\}/gi, variables.count);
                    }
                    if(variables.extra !== undefined && variables.extra !== null) {
                        resultado = resultado.replace(/\{extra\}/gi, variables.extra);
                    }
                    return resultado;
                },

                handleBannerButtonClick(banner) {
                    if(!banner || !banner.primaryAction || !banner.primaryAction.href) {
                        return;
                    }
                    
                    const currentPath = window.location.pathname.toLowerCase();
                    const isChallengesPage = currentPath.includes('challenges');
                    
                    if(isChallengesPage && banner.openModal && banner.challengeId) {
                        if(typeof window.appChallenges !== 'undefined' && window.appChallenges && typeof window.appChallenges.abrirChallengeCompartido === 'function') {
                            window.appChallenges.abrirChallengeCompartido(banner.challengeId);
                        } else if(typeof appChallenges !== 'undefined' && appChallenges && typeof appChallenges.abrirChallengeCompartido === 'function') {
                            appChallenges.abrirChallengeCompartido(banner.challengeId);
                        } else {
                            window.location.href = banner.primaryAction.href;
                        }
                    } else {
                        window.location.href = banner.primaryAction.href;
                    }
                },
                handleArticleBannersReady() {
                    if(this.winnerBannerActive || (this.winnerBanner && this.winnerBanner.visible !== false)) {
                        return;
                    }
                    if(!this.awaitingArticleBanner) {
                        return;
                    }
                    this.awaitingArticleBanner = false;
                    this.setChallengeBanner();
                },
                handleArticleWinnerPending() {
                    this.winnerBannerActive = true;
                    this.awaitingArticleBanner = true;
                    this.articleBanner = null;
                    this.challengeBanner = null;
                },
                handleArticleWinnerShow(event) {
                    this.winnerBannerActive = true;
                    this.awaitingArticleBanner = true;
                    this.articleBanner = null;
                    this.challengeBanner = null;
                    
                    if(event && event.detail) {
                        const { bannerData, bannerDynamic, bannerText } = event.detail;
                        this.winnerBannerData = bannerData;
                        this.winnerBannerText = bannerText || '';
                        
                        let challengeTitle = '';
                        let challengeTag = null;
                        
                        if(bannerData && bannerData.CHALLENGE_TITULO) {
                            challengeTitle = bannerData.CHALLENGE_TITULO;
                        }
                        
                        if(bannerData && bannerData.tag_challenge) {
                            challengeTag = bannerData.tag_challenge;
                        } else if(bannerData && bannerData.CHALLENGE_TAG) {
                            challengeTag = bannerData.CHALLENGE_TAG;
                        }
                        
                        let textoBanner = bannerText || '';
                        if(!textoBanner && bannerDynamic && bannerDynamic.TEXTO && bannerDynamic.TEXTO.trim()) {
                            textoBanner = bannerDynamic.TEXTO;
                            textoBanner = textoBanner.replace(/\{title\}/gi, challengeTitle ? `<strong>${challengeTitle}</strong>` : '');
                        }
                        if(!textoBanner) {
                            textoBanner = `¡Este texto ganó en <strong>${challengeTitle}</strong>! Descubre más publicaciones participantes.`;
                        }
                        
                        const icono = (bannerDynamic && bannerDynamic.ICONO) ? bannerDynamic.ICONO : '🏆';
                        
                        let urlBoton = null;
                        if(bannerDynamic && bannerDynamic.TEXTO_BOTON && bannerDynamic.TEXTO_BOTON.trim()) {
                            if(bannerDynamic.URL_BOTON) {
                                urlBoton = bannerDynamic.URL_BOTON;
                                if(urlBoton && urlBoton.includes('{tag}') && challengeTag) {
                                    urlBoton = urlBoton.replace(/\{tag\}/gi, challengeTag.replace('#', ''));
                                }
                                if(urlBoton && !urlBoton.startsWith('http') && !urlBoton.startsWith('/') && !urlBoton.startsWith('#')) {
                                    urlBoton = `${this.ref_rel}${urlBoton}`;
                                }
                            } else if(challengeTag) {
                                urlBoton = `${this.ref_rel}inicio?tag=${encodeURIComponent(challengeTag.replace('#', ''))}`;
                            }
                        } else if(challengeTag) {
                            urlBoton = `${this.ref_rel}inicio?tag=${encodeURIComponent(challengeTag.replace('#', ''))}`;
                        }
                        
                        this.winnerBanner = {
                            type: 'winner',
                            priority: 100,
                            visible: true,
                            icon: icono,
                            winnerBannerText: textoBanner,
                            challengeTitle: challengeTitle,
                            challengeTag: challengeTag ? (challengeTag.startsWith('#') ? challengeTag : `#${challengeTag}`) : null,
                            tagHref: challengeTag ? `${this.ref_rel}inicio?tag=${encodeURIComponent(challengeTag.replace('#', ''))}` : null,
                            primaryAction: (bannerDynamic && bannerDynamic.TEXTO_BOTON && bannerDynamic.TEXTO_BOTON.trim()) ? {
                                label: bannerDynamic.TEXTO_BOTON,
                                href: urlBoton
                            } : null,
                            dismissKey: 'winner_banner_dismissed',
                            dismissHours: 24
                        };
                        this.winnerBannerText = textoBanner;
                        
                        if(this.isBannerSuppressed(this.winnerBanner)) {
                            this.winnerBanner = null;
                            this.winnerBannerActive = false;
                            return;
                        }
                    } else {
                        const basicBanner = {
                            type: 'winner',
                            priority: 100,
                            visible: true,
                            icon: '🏆',
                            winnerBannerText: '¡Este texto ganó en un challenge! Descubre más publicaciones participantes.',
                            dismissKey: 'winner_banner_dismissed',
                            dismissHours: 24
                        };
                        
                        if(this.isBannerSuppressed(basicBanner)) {
                            return;
                        }
                        
                        this.winnerBanner = basicBanner;
                    }
                },
                handleArticleWinnerHide() {
                    if(!this.winnerBannerActive) {
                        return;
                    }
                    this.winnerBannerActive = false;
                    this.winnerBanner = null;
                    this.winnerBannerData = null;
                    this.winnerBannerText = '';
                    if(this.awaitingArticleBanner) {
                        this.awaitingArticleBanner = false;
                    }
                    this.setChallengeBanner();
                },
                handleChallengeRefresh() {
                    if(this.winnerBannerActive || (this.winnerBanner && this.winnerBanner.visible !== false)) {
                        return;
                    }
                    if(!this.awaitingArticleBanner) {
                        this.loadChallengeBanner();
                    }
                },

                async verificarGanadoresChallenge() {
                    if(!this.bloguiUser || !this.bloguiUser.ID) return;

                    try {
                        const response = await axios.get(`${global_apiserver}/public/blogui/challenge_ganadores_no_vistos/?id_usuario=${this.bloguiUser.ID}`);
                        
                        if(response.data.response === 'success' && response.data.data && response.data.data.length > 0) {
                            this.winnersModalData = response.data.data[0];
                            this.showWinnersModal = true;
                        }
                    } catch(error) {
                        console.error('Error al verificar ganadores:', error);
                    }
                },

                acknowledgeWinners() {
                    if(!this.winnersModalData || !this.winnersModalData.GANADORES) return;

                    const ganadores_ids = this.winnersModalData.GANADORES.map(g => g.GANADOR_ID);

                    axios.post(`${global_apiserver}/public/blogui/challenge_ganadores_marcar_vistos/`, {
                        id_usuario: this.bloguiUser.ID,
                        ganadores_ids: ganadores_ids
                    });

                    this.closeWinnersModal();
                },

                closeWinnersModal() {
                    if(this.winnersModalData && this.winnersModalData.GANADORES) {
                        const ganadores_ids = this.winnersModalData.GANADORES.map(g => g.GANADOR_ID);
                        
                        axios.post(`${global_apiserver}/public/blogui/challenge_ganadores_marcar_vistos/`, {
                            id_usuario: this.bloguiUser.ID,
                            ganadores_ids: ganadores_ids
                        });
                    }
                    
                    this.showWinnersModal = false;
                    this.winnersModalData = null;
                },
            },
            watch: {
                bloguiUser: function(newVal) {
                    if (newVal && newVal.VERIFICADO === "0" && !window.location.pathname.includes("confi-perfil")) {
                        this.showVerificationAlert = true;
                    }
                },
                showVerificationAlert: function(newVal) {
                    
                    if (newVal && this.bloguiUser && this.bloguiUser.VERIFICADO === "0" && !window.location.pathname.includes("confi-perfil")) {
                        document.body.classList.add('has-verification-alert');
                    } else {
                        document.body.classList.remove('has-verification-alert');
                    }
                },
                currentBanner: function(newVal) {
                    if(newVal) {
                        document.body.classList.add('has-challenge-banner');
                    } else {
                        document.body.classList.remove('has-challenge-banner');
                    }
                },
                busqueda: async function(valor) {
                    let b = valor.trim();

                    if (b) {
                        try {
                            let usuario_id = null;
                            // Usar las nuevas variables globales del usuario
                            if (typeof window.BLOGUI_USER_ID !== 'undefined' && window.BLOGUI_USER_ID) {
                                usuario_id = window.BLOGUI_USER_ID;
                            } else if (this.bloguiUser && this.bloguiUser.ID) {
                                usuario_id = this.bloguiUser.ID;
                            }
                            
                            // Si empieza con #, enviar solo el texto sin el #
                            let searchTerm = b.startsWith('#') ? b.substring(1) : b;
                            let url = `${global_apiserver}/public/blogui/buscar?s=${encodeURIComponent(searchTerm)}`;
                            if (usuario_id) {
                                url += `&usuario_id=${usuario_id}`;
                            }
                            
                            let response = await axios.get(url);
                            
                            if (b.startsWith('#')) {
                                // Solo mostrar tags cuando empiece con #
                                this.busquedaArticulos = [];
                                this.busquedaAutores = [];
                                this.busquedaCategorias = [];
                                this.busquedaTags = response.data.tags || [];
                            } else {
                                // Búsqueda normal para todos los tipos
                                this.busquedaArticulos = response.data.articulos;
                                
                                // Asegurar que autores sea un array
                                let autores = response.data.autores || [];
                                if (!Array.isArray(autores)) {
                                    // Si es un objeto, convertir a array
                                    if (typeof autores === 'object' && autores !== null) {
                                        autores = Object.values(autores);
                                    } else {
                                        autores = [];
                                    }
                                }
                                this.busquedaAutores = autores;
                                
                                this.busquedaCategorias = response.data.categorias;
                                this.busquedaTags = response.data.tags;
                            }

                            this.mostrarResultados = true;
                        } catch (error) {

                            this.busquedaArticulos = [];
                            this.busquedaAutores = [];
                            this.busquedaCategorias = [];
                            this.busquedaTags = [];
                            this.mostrarResultados = false;
                        }
                    } else {
                        this.busquedaArticulos = [];
                        this.busquedaAutores = [];
                        this.busquedaCategorias = [];
                        this.busquedaTags = [];
                        this.mostrarResultados = false;
                    }
                }
            }
        })

        window.addEventListener('click', function(event) {
            let appNav = document.getElementById('app-nav');


            if (appNav && !appNav.contains(event.target)) {
                if (!appNav.__vue__.showMenu) {
                    return;
                }
                appNav.__vue__.closeMenu(event);
            }
        });
    </script>

    <script>
    // Función para actualizar el título del modal basado en la fecha de creación del usuario
    function actualizarTituloModalTerminos() {
        const tituloElement = document.getElementById('modal-terminos-titulo');
        if (!tituloElement) return;
        
        // Solo usar datos del usuario obtenidos a través de GetUser()
        let fechaCreacion = null;
        if (typeof appNav !== 'undefined' && appNav.bloguiUser && appNav.bloguiUser.FECHA_CREACION) {
            fechaCreacion = appNav.bloguiUser.FECHA_CREACION;
        }
        
        if (fechaCreacion) {
            // Fecha límite: 10/09/2025
            const fechaLimite = new Date('2025-09-10');
            const fechaUsuario = new Date(fechaCreacion);
            
            if (fechaUsuario < fechaLimite) {
                tituloElement.textContent = 'Actualización de Términos y Condiciones';
            } else {
                tituloElement.textContent = 'Términos y Condiciones';
            }
        } else {
            // Si no tenemos fecha, usar el título por defecto
            tituloElement.textContent = 'Términos y Condiciones';
        }
    }

    function cambiarSeccionTerminos(seccion) {
        // Ocultar todos los contenidos
        document.getElementById('contenido-tyc').style.display = 'none';
        document.getElementById('contenido-edc').style.display = 'none';
        
        // Remover clase active de todas las pestañas
        document.getElementById('tab-tyc').classList.remove('active');
        document.getElementById('tab-edc').classList.remove('active');
        
        // Mostrar contenido seleccionado y activar pestaña
        if (seccion === 'TyC') {
            document.getElementById('contenido-tyc').style.display = 'block';
            document.getElementById('tab-tyc').classList.add('active');
        } else {
            document.getElementById('contenido-edc').style.display = 'block';
            document.getElementById('tab-edc').classList.add('active');
        }
    }

    async function aceptarTerminosGlobal() {
        let id_usuario = null;
        if (typeof window.BLOGUI_USER_ID !== 'undefined' && window.BLOGUI_USER_ID) {
            id_usuario = window.BLOGUI_USER_ID;
        } else if (appNav.bloguiUser && appNav.bloguiUser.ID) {
            id_usuario = appNav.bloguiUser.ID;
        }
        
        try {
            // Hacer petición AJAX para actualizar TERMINOS_ACEPTADOS
            const response = await axios.post(`${global_apiserver}/public/blogui/aceptar_terminos`, {
                aceptar: true,
                id_usuario: id_usuario
            });
            
            if (response.data.response === 'success') {
                // Actualizar el estado del usuario en lugar de recargar
                if (typeof appNav !== 'undefined' && appNav.bloguiUser) {
                    appNav.bloguiUser.TERMINOS_ACEPTADOS = 1;
                }
                
                // Ocultar modal
                const modal = document.getElementById('modal-terminos-global');
                const overlay = document.getElementById('modal-terminos-overlay');
                if (modal) modal.style.display = 'none';
                if (overlay) overlay.style.display = 'none';
                document.body.classList.remove('modal-terminos-visible');
                document.body.style.overflow = '';
                document.body.style.overflowY = '';
            } else {
                Swal.fire({
                    title: '<strong>Error</strong>',
                    html: '<p>Error al aceptar los términos: ' + response.data.message + '</p>',
                    icon: 'error',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#f77b7b',
                    backdrop: true,
                    allowOutsideClick: true,
                    customClass: {
                        popup: 'swal2-custom-popup',
                        title: 'swal2-custom-title',
                        htmlContainer: 'swal2-custom-content',
                        confirmButton: 'swal2-custom-button'
                    }
                }).then((result) => {
                    // Limpiar cualquier elemento residual de SweetAlert
                    setTimeout(() => {
                        const swalContainer = document.querySelector('.swal2-container');
                        if (swalContainer) {
                            swalContainer.remove();
                        }
                    }, 100);
                });
                
                // Aplicar z-index después de que SweetAlert aparezca
                setTimeout(() => {
                    forzarZIndexSweetAlert();
                }, 50);
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                title: '<strong>Error de conexión</strong>',
                html: '<p>No se pudo establecer conexión con el servidor. Intenta nuevamente.</p>',
                icon: 'error',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#f77b7b',
                backdrop: true,
                allowOutsideClick: true,
                customClass: {
                    popup: 'swal2-custom-popup',
                    title: 'swal2-custom-title',
                    htmlContainer: 'swal2-custom-content',
                    confirmButton: 'swal2-custom-button'
                }
            });
            
            // Aplicar z-index después de que SweetAlert aparezca
            setTimeout(() => {
                forzarZIndexSweetAlert();
            }, 50);
        }
    }

    function cerrarSesion() {
        Swal.fire({
            title: '<strong>¿Cerrar sesión?</strong>',
            html: '<p>¿Estás seguro de que quieres cerrar sesión? No podrás usar la plataforma sin aceptar los términos y condiciones.</p>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, cerrar sesión',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#f77b7b',
            cancelButtonColor: '#6c757d',
            backdrop: true,
            allowOutsideClick: true,
            customClass: {
                popup: 'swal2-custom-popup',
                title: 'swal2-custom-title',
                htmlContainer: 'swal2-custom-content',
                confirmButton: 'swal2-custom-button',
                cancelButton: 'swal2-custom-button'
            }
        }).then((result) => {
            // Limpiar todas las marcas de modal Y el LOGIN_ID al cerrar sesión
            Object.keys(localStorage).forEach(key => {
                if (key.startsWith('modal_perfil_mostrado_')) {
                    localStorage.removeItem(key);
                }
            });
            // Limpiar el LOGIN_ID para forzar regeneración en próximo login
            localStorage.removeItem('BLOGUI_CURRENT_LOGIN_ID');
                        
            if (result.isConfirmed) {
                window.location.href = './login?logout=true';
            } else {
                // Asegurar que el modal de términos siga visible y funcional
                const modal = document.getElementById('modal-terminos-global');
                const overlay = document.getElementById('modal-terminos-overlay');
                if (modal) {
                    modal.style.display = 'flex';
                    overlay.style.display = 'block';
                    document.body.classList.add('modal-terminos-visible');
                    document.body.style.overflow = 'hidden';
                    
                    // Actualizar el título del modal basado en la fecha de creación
                    actualizarTituloModalTerminos();
                }
                
                // Limpiar cualquier estado residual de SweetAlert
                setTimeout(() => {
                    const swalContainer = document.querySelector('.swal2-container');
                    if (swalContainer) {
                        swalContainer.remove();
                    }
                }, 100);
            }
        });
        
        // Aplicar z-index después de que SweetAlert aparezca
        setTimeout(() => {
            forzarZIndexSweetAlert();
        }, 50);
    }

    // Función para forzar z-index de SweetAlert SOLO cuando el modal de términos esté visible
    function forzarZIndexSweetAlert() {
        
        // Verificar si el modal de términos está visible
        const modal = document.getElementById('modal-terminos-global');
        if (!modal || modal.style.display === 'none') {
            return;
        }
        
        // Verificar si ya hay un SweetAlert visible
        const existingSwal = document.querySelector('.swal2-container');
        if (!existingSwal) {
            return;
        }
        
        
        // Agregar clase al body para CSS específico
        document.body.classList.add('modal-terminos-visible');
        
        // Usar setTimeout para asegurar que SweetAlert ya está en el DOM
        setTimeout(() => {
            const container = document.querySelector('.swal2-container');
            const popup = document.querySelector('.swal2-popup');
            const backdrop = document.querySelector('.swal2-backdrop');
            
            
            if (container) {
                container.style.zIndex = '1000000';
            }
            if (popup) {
                popup.style.zIndex = '1000001';
            }
            if (backdrop) {
                backdrop.style.zIndex = '999999';
            }
            
            // Verificar todos los elementos con z-index alto
            const allElements = document.querySelectorAll('*');
            const highZIndexElements = Array.from(allElements).filter(el => {
                const zIndex = window.getComputedStyle(el).zIndex;
                return zIndex !== 'auto' && parseInt(zIndex) > 9000;
            });
            
            highZIndexElements.forEach(el => {
                const zIndex = window.getComputedStyle(el).zIndex;
            });
            
        }, 10);
    }

    // Función para limpiar la clase cuando el modal se cierre
    function limpiarClaseModalTerminos() {
        document.body.classList.remove('modal-terminos-visible');
    }

    // Aplicar z-index solo cuando sea necesario (sin interceptar Swal.fire)
    function aplicarZIndexCuandoSeaNecesario() {
        // Verificar si hay un modal de términos visible
        const modal = document.getElementById('modal-terminos-global');
        if (modal && modal.style.display !== 'none') {
            forzarZIndexSweetAlert();
        } else {
            // Si el modal no está visible, limpiar la clase
            limpiarClaseModalTerminos();
        }
    }

    // Aplicar z-index después de un breve delay para asegurar que SweetAlert esté en el DOM
    setTimeout(() => {
        aplicarZIndexCuandoSeaNecesario();
    }, 100);
    </script>
</header>