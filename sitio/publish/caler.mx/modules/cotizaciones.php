<?php
// cotizaciones.php - Vista para "Mis cotizaciones"
require_once "includes/config.php";
require_once CALER_INCLUDES . "/session-manager.php";
$isLogged = CalerSessionManager::isAuthenticated();
$userData = $isLogged ? CalerSessionManager::getUserSession() : null;
if (!$isLogged) {
    header("Location: ./login");
    exit;
}
$userJson = json_encode($userData);
?>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div id="mis-cotizaciones-app">
    <section class="flex items-center text-white relative footer-back py-20">
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-2xl">
                <h1 class="text-5xl md:text-6xl font-bold mb-6 text-white">Mis cotizaciones</h1>
                <p class="text-lg md:text-xl mb-8 leading-relaxed text-white">
                    Consulta el historial de tus cotizaciones y descarga el detalle.
                </p>
            </div>
        </div>
    </section>
    <div class="container mx-auto px-6 py-8">
        <div v-if="cargando" class="text-center text-gray-500 py-8">Cargando cotizaciones...</div>
        <div v-else>
            <div v-if="cotizaciones.length === 0" class="text-center text-gray-400 py-8">
                <i class="fa fa-file-invoice-dollar text-4xl mb-4"></i><br>
                Aún no has solicitado cotizaciones.
            </div>
            <div v-else>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white rounded shadow">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2">Fecha</th>
                                <th class="px-4 py-2">Curso</th>
                                <th class="px-4 py-2">Participantes</th>
                                <th class="px-4 py-2">Modalidad</th>
                                <th class="px-4 py-2">Tipo de cotización</th>
                                <th class="px-4 py-2">Total</th>
                                <th class="px-4 py-2">Ver detalle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="cot in cotizaciones" :key="cot.ID" class="border-b">
                                <td class="px-4 py-2">{{ formatearFecha(cot.VALIDEZ_COTIZACION) }}</td>
                                <td class="px-4 py-2">{{ cot.NOMBRE || cot.CURSO_NOMBRE }}</td>
                                <td class="px-4 py-2">{{ cot.CANTIDAD_PARTICIPANTES }}</td>
                                <td class="px-4 py-2">{{ cot.MODALIDAD === 'Virtual' ? 'Remota' : cot.MODALIDAD }}</td>
                                <td class="px-4 py-2">{{ cot.TIPO_COTIZACION ? cot.TIPO_COTIZACION.charAt(0).toUpperCase() + cot.TIPO_COTIZACION.slice(1) : 'Individual' }}</td>
                                <td class="px-4 py-2 font-bold">${{ cot.TOTAL.toFixed(2) }}</td>
                                <td class="px-4 py-2">
                                    <button class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700" @click="verDetalle(cot)">Ver</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-if="detalleCotizacion" class="bg-gray-50 rounded shadow p-6 mt-8 max-w-lg mx-auto">
                    <h4 class="text-xl font-semibold mb-4">Detalle de cotización</h4>
                    <ul class="mb-4">
                        <li><b>Curso:</b> {{ detalleCotizacion.NOMBRE || detalleCotizacion.CURSO_NOMBRE }}</li>
                        <li><b>Fecha:</b> {{ detalleCotizacion.VALIDEZ_COTIZACION }}</li>
                        <li><b>Participantes:</b> {{ detalleCotizacion.CANTIDAD_PARTICIPANTES }}</li>
                        <li><b>Modalidad:</b> {{ detalleCotizacion.MODALIDAD }}</li>
                        <li><b>Pago anticipado:</b> {{ detalleCotizacion.PAGO_ANTICIPADO }}</li>
                        <li><b>Subtotal:</b> ${{ detalleCotizacion.SUBTOTAL.toFixed(2) }}</li>
                        <li><b>Descuento:</b> ${{ detalleCotizacion.DESCUENTO.toFixed(2) }}</li>
                        <li><b>Total:</b> ${{ detalleCotizacion.TOTAL.toFixed(2) }}</li>
                    </ul>
                    <button class="bg-gray-400 text-white px-3 py-1 rounded hover:bg-gray-500" @click="detalleCotizacion = null">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
const userData = <?php echo $userJson; ?>;
</script>
<script src="cotizaciones.js"></script>
</body>
</html>

