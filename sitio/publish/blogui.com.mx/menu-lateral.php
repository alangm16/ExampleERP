<?php if (isset($_SESSION['login_blogui']) && $_SESSION['login_blogui'] == true): ?>
    <div class="menu-lateral" >
        <ul>
            <!-- Ícono de Inicio -->
            <li>
                <a href="<?php echo $ref_rel; ?>" style="display: flex; flex-direction: column; align-items: center;" id="homeMenu">
                    <div class="option-icon">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="var(--font-color)"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-home menu-icon"
                        >
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9,22 9,12 15,12 15,22"></polyline>
                        </svg>
                    </div>
                </a>
                <p class="texto-menuL">Inicio</p>
            </li>

            <!-- icono de perfil -->
            <li>
                <a href="<?php echo $ref_rel; ?>mis-articulos" id="articulosMenu" style="display: flex; flex-direction: column; align-items: center;">
                    <div class="option-icon">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="var(--font-color)"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-profile menu-icon"
                        >
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                </a>
                <p class="texto-menuL">Mi perfil</p>
            </li>
            <!-- icono de comunidad -->
            <li>
                <a href="<?php echo $ref_rel; ?>comunidad" id="comunidadMenu" style="display: flex; flex-direction: column; align-items: center;">
                    <div class="option-icon">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="var(--font-color)"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-community menu-icon"
                        >
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                </a>
                <p class="texto-menuL">Comunidad</p>
            </li>

            <!-- icono de guardados -->
            <li>
                <a href="<?php echo $ref_rel; ?>guardados" style="display: flex; flex-direction: column; align-items: center;" id="guardadosMenu">
                    <div class="option-icon">
                        <svg xmlns="http://www.w3.org/2000/svg"class="menu-icon"
                            width="23"
                            height="23"
                            xmlns:xlink="http://www.w3.org/1999/xlink"
                            viewBox="0 0 176.083 176.084"
                            xml:space="preserve"
                            stroke="#FFFFFF"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> 
                            <path d="M34.197,142.311h28.599V33.647H34.197V142.311z M38.78,40.518h19.426v2.78H38.78V40.518z M38.78,47.19h19.426v2.78H38.78 V47.19z M38.78,132.669h19.426v2.781H38.78V132.669z"></path> <path d="M0,142.437h28.595V33.776H0V142.437z M4.578,40.646h19.434v2.78H4.578V40.646z M4.578,47.319h19.434v2.78H4.578V47.319z M4.578,132.8h19.434v2.78H4.578V132.8z"></path> <path d="M68.395,33.647v108.663h28.602V48.217V33.647H68.395z M92.405,135.45H72.972v-2.781h19.433V135.45z M92.405,49.971H72.972 v-2.78h19.433V49.971z M92.405,43.298H72.972v-2.78h19.433V43.298z"></path> <path d="M121.752,33.91L96.997,48.217l54.32,94.094l24.767-14.304L121.752,33.91z M104.389,51.858l16.826-9.716l1.396,2.427 l-16.831,9.71L104.389,51.858z M124.554,47.918l1.392,2.416l-16.823,9.71 M150.468,131.668l16.832-9.712l1.391,2.419 l-16.832,9.706L150.468,131.668z"></path> </g> </g> </g></svg>
                    </div>
                </a>
                <p class="texto-menuL">Bloguiteca</p>
            </li>

            <!-- icono chat antes configuración -->
            <li>
                <a href="<?php echo $ref_rel; ?>chat" style="display: flex; flex-direction: column; align-items: center; position: relative;" id="chatMenu">
                    <div class="option-icon" style="position: relative;">
                    <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="var(--font-color)"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="lucide lucide-comment menu-icon"
                    >
                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                    </svg>
                        <!-- Simple pink notification dot -->
                        <span id="chat-notification-dot" style="
                            position: absolute;
                            top: -2px;
                            right: -2px;
                            width: 10px;
                            height: 10px;
                            background-color: #F1928D;
                            border-radius: 50%;
                            display: none;
                            border: 2px solid white;
                            box-shadow: 0 2px 4px rgba(0,0,0,0.3);
                        "></span>
                    </div>
                </a>
                <p class="texto-menuL">Chat</p>
            </li>

            <!-- icono de Grupos de lectura icono book open -->
            <?php /*
            <li>
                <a href="<?php echo $ref_rel; ?>grupos-de-lectura" style="display: flex; flex-direction: column; align-items: center;" id="gruposDeLecturaMenu">
                    <div class="option-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book-open menu-icon">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                    </div>
                </a>
                <p class="texto-menuL">
                    <span class="texto-largo">Grupos de lectura</span>
                    <span class="texto-corto">Grupos</span>
                </p>
            </li>
            */ ?>
                
            <!-- icono BloguiChallenge -->
            <li>
                <a href="<?php echo $ref_rel; ?>challenges" style="display: flex; flex-direction: column; align-items: center;" id="challengesMenu">
                    <div class="option-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon blogui-challenge" viewBox="0 0 24 24" width="20" height="20">
                            <path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                </a>
                <p class="texto-menuL">
                    <span class="texto-largo">BloguiChallenge</span>
                    <span class="texto-corto">Challenges</span>
                </p>
            </li>
        </ul>
    </div>
<?php endif ?>
