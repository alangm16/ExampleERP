<body>
    <!-- Loader existente -->
    <div id="page-loader">
        <div class="loader-container">
            <img id="loader-gif" src="" alt="" style="display: none;">
            <div class="loader-spinner" id="fallback-spinner"></div>
        </div>
    </div>

    <!-- Contenedor principal de la página -->
    <div class="page-wrapper">
        
        <!-- Header/Navigation -->
        <header>
            <!-- Tu navegación aquí -->
        </header>

        <!-- Contenido principal - este div es MUY IMPORTANTE -->
        <main class="main-content">
            <!-- Todo tu contenido de la página va aquí -->
            <!-- Puede ser la página de contacto, projects, etc. -->
            <div class="contact-content">
                <!-- Contenido de contacto -->
            </div>
        </main>

        <!-- Footer Desktop -->
        <footer class="inicio-site-footer desktop-footer">
            <div class="inicio-container-footer">
                <div class="inicio-footer-inner">
                    <div class="inicio-footer-info">
                        <p>Based in Mexico City & San Miguel de Allende</p>
                    </div>
                    <div class="inicio-footer-contact">
                        <p>write us: <a href="mailto:eduardo@toiastudio.com" onclick="copyEmailFooter('eduardo@toiastudio.com')">eduardo@toiastudio.com</a></p>
                    </div>
                </div>
            </div>
        </footer>
        
    </div> <!-- Cierre de page-wrapper -->

    <script>
        const gifs = [
            '<?= $ref_rel; ?>assets/images/GIFs/gift1toiastudio.gif',
            '<?= $ref_rel; ?>assets/images/GIFs/gift2toiastudio.gif',
            '<?= $ref_rel; ?>assets/images/GIFs/gift3toiastudio.gif',
            '<?= $ref_rel; ?>assets/images/GIFs/gift4toiastudio.gif',
            '<?= $ref_rel; ?>assets/images/GIFs/gift5toiastudio.gif',
            '<?= $ref_rel; ?>assets/images/GIFs/gift6toiastudio.gif',
            '<?= $ref_rel; ?>assets/images/GIFs/gift7toiastudio.gif',
            '<?= $ref_rel; ?>assets/images/GIFs/gift8toiastudio.gif',
            '<?= $ref_rel; ?>assets/images/GIFs/gift9toiastudio.gif',
            '<?= $ref_rel; ?>assets/images/GIFs/gift10toiastudio.gif',
            '<?= $ref_rel; ?>assets/images/GIFs/gift11toiastudio.gif',
            '<?= $ref_rel; ?>assets/images/GIFs/gift12toiastudio.gif',
            '<?= $ref_rel; ?>assets/images/GIFs/gift13toiastudio.gif',
        ];

        let selectedGif = gifs[Math.floor(Math.random() * gifs.length)];
        let isLoaderInitialized = false;

        function loadGifWithFallback()
        {
            if (isLoaderInitialized) return; //Inicializar una vez
            const loaderImg = document.getElementById("loader-gif");
            const tempImg = new Image();
            tempImg.onload = function()
            {
                loaderImg.src = selectedGif;
                loaderImg.style.display = "block";
            };
            tempImg.src = selectedGif;
            isLoaderInitialized = true;
        }

        // Función para mostrar el loader
        function showLoader()
        {
            const loader = document.getElementById("page-loader");
            loader.classList.remove("hidden");
        }

        // Función para ocultar el loader
        function hideLoader() 
        {
            const loader = document.getElementById("page-loader");
            setTimeout(() =>
            {
                loader.classList.add("hidden");
            }, 300);
        }
        // Función para cargar contenido dinámicamente
        function loadPageContent(page)
        {
            showLoader();
            if(loaderTimeout)
            {
                clearTimeout(loaderTimeout);
            }
            loaderTimeout = setTimeout(() =>
            {
                forceHideLoader();
            }, MAX_LOADER_TIME);
            axios.get(`<?= $ref_rel; ?>pages/${page}.php`)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('page-content').innerHTML = html;
                    history.pushState({page: page}, '', `<?= $ref_rel; ?>${page}`);
                    if(loaderTimeout)
                    {
                        clearTimeout(loaderTimeout);
                        loaderTimeout = null;
                    }
                    hideLoader();
                })
                .catch(() =>
                {
                    if(loaderTimeout)
                    {
                        clearTimeout(loaderTimeout);
                        loaderTimeout = null;
                    }
                    forceHideLoader();
                });
        }
        // Manejar navegación
        function handleNavigation()
        {
            document.addEventListener('click', function(e)
            {
                if (e.target.getAttribute('data-page'))
                {
                    e.preventDefault();
                    const page = e.target.getAttribute('data-page');
                    loadPageContent(page);
                }
            });
            window.addEventListener('popstate', function(e)
            {
                if (e.state && e.state.page)
                {
                    loadPageContent(e.state.page);
                }
            });
        }
        // Inicialización
        if (document.readyState === "loading")
            {
            document.addEventListener("DOMContentLoaded", function()
            {
                loadGifWithFallback();
                handleNavigation();
            });
        }else
        {
            loadGifWithFallback();
            handleNavigation();
        }
        let loaderTimeout = null;
        const MAX_LOADER_TIME = 7000;

        function forceHideLoader()
        {
            if(loaderTimeout)
            {
                clearTimeout(loaderTimeout);
                loaderTimeout = null;
            }
            hideLoader();
            setTimeout(() =>
            {
                document.dispatchEvent(new CustomEvent("loaderComplete"));
            }, 100);
        }

        window.addEventListener("load", function ()
        {
            forceHideLoader();
        });

        setTimeout(() =>
        {
            const loader = document.getElementById("page-loader");
            if(loader && !loader.classList.contains("hidden"))
            {
                forceHideLoader();
            }
        }, MAX_LOADER_TIME);

        // Función para copiar email del footer
        function copyEmailFooter(email)
        {
            if(navigator.clipboard && window.isSecureContext)
            {
                navigator.clipboard.writeText(email).then(() =>
                {
                    showNotificationFooter('Email copiado al portapapeles', 'success');
                }).catch(() =>
                {
                    fallbackCopyTextToClipboardFooter(email);
                });
            }
            else
            {
                fallbackCopyTextToClipboardFooter(email);
            }
        }

        function fallbackCopyTextToClipboardFooter(text)
        {
            const textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.style.top = "0";
            textArea.style.left = "0";
            textArea.style.position = "fixed";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            
            try
            {
                const successful = document.execCommand('copy');
                if(successful)
                {
                    showNotificationFooter('Email copiado al portapapeles', 'success');
                }
                else
                {
                    showNotificationFooter('No se pudo copiar el email', 'error');
                }
            }
            catch(err)
            {
                showNotificationFooter('No se pudo copiar el email', 'error');
            }
            
            document.body.removeChild(textArea);
        }

        function showNotificationFooter(message, type)
        {
            if(typeof Swal !== 'undefined')
            {
                Swal.fire({
                    title: message,
                    icon: type === 'success' ? 'success' : 'error',
                    timer: 2000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            }
            else if(typeof toastr !== 'undefined')
            {
                if(type === 'success')
                {
                    toastr.success(message);
                }
                else
                {
                    toastr.error(message);
                }
            }
            else
            {
                alert(message);
            }
        }
    </script>
</body>