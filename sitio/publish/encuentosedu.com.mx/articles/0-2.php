<div class="inner" style="max-height: 93vh; overflow-y: auto;">
                           <div class="vistaart">
                            <div>
                               <p class="text-bienven2">Canjea tus puntos</p>
                            </div>
                           </div>
                           
                        <div class="content">                            
                            <div class="section-title">
                                <p class="textart1">¡Bienvenidos a la tienda! Un programa hecho posible por empresas que creen en tu dedicación y esfuerzo. Este es el lugar donde puedes convertir todo el aprendizaje que has realizado en recompensas increíbles.</p>

                                <p class="textart1">A lo largo de tu camino educativo, has ido ganando puntos al completar clases, visualizar videos, leer artículos, resolver cuestionarios y cumplir con las actividades del curso. Cada punto que acumulas es un reflejo de tu compromiso con tu propio desarrollo profesional y personal.</p>

                                <p class="textart1">En la tienda de puntos encontrarás una variedad de recompensas que puedes canjear con los puntos que has ganado. Estas recompensas están diseñadas para reconocer tu dedicación y motivarte a continuar aprendiendo y creciendo.</p>

                                <p class="textart1">¿Cómo funciona? Es muy sencillo. Simplemente navega por la tienda, elige la recompensa que más te interese y canjea tus puntos. Cuantos más puntos acumules, mejores serán las opciones disponibles para ti.</p>

                                <p class="textart1">Recuerda que los puntos se obtienen completando las actividades del curso: al marcar clases como leídas, visualizar contenido completo, resolver cuestionarios y participar activamente en tu proceso de aprendizaje. Cada acción cuenta y se convierte en puntos que puedes utilizar.</p>

                                <p class="textart1">¡Explora la tienda y descubre todas las recompensas que tienes disponibles! Tu dedicación merece ser reconocida y esta es la manera perfecta de hacerlo.</p>
                                
                                <div style="text-align: center; margin-top: 30px; margin-bottom: 20px;">
                                    <a id="btn-ir-tienda" href="#" style="padding: 12px 24px; font-size: 16px; font-weight: 600; border-radius: 8px; text-decoration: none; display: inline-block; background: #f89d35 !important; color: #fff !important; border: none !important; cursor: pointer; transition: background 0.2s; text-align: center;">Ir a la tienda</a>
                                </div>
                        </div>
                            
                        </div>
                        <div class="vistaart2">
                                <img class="imgart2"src="<?= $ref_rel; ?>assets/images/logo/logo.jpg">
                        </div>
                    
</div>
<script>
(function()
{
    function obtener_url_tienda()
    {
        const hostname = window.location.hostname;
        const origin = window.location.origin;
        const pathname = window.location.pathname;
        const pathParts = pathname.split('/').filter(part => part !== '');
        const articlesIndex = pathParts.indexOf('articles');
        
        let basePath = '';
        if(articlesIndex !== -1)
        {
            basePath = '/' + pathParts.slice(0, articlesIndex).join('/');
        }
        else
        {
            basePath = pathname.substring(0, pathname.lastIndexOf('/'));
        }
        
        if(basePath === '' || basePath === '/')
        {
            basePath = '';
        }
        
        const url_tienda = origin + basePath + '/tienda';
        
        return url_tienda;
    }
    
    const btnTienda = document.getElementById('btn-ir-tienda');
    if(btnTienda)
    {
        btnTienda.href = obtener_url_tienda();
    }
})();
</script>
<style>
#btn-ir-tienda
{
    background: #f89d35 !important;
    color: #fff !important;
    border: none !important;
}

#btn-ir-tienda:hover
{
    background: #e88920 !important;
}
</style>
