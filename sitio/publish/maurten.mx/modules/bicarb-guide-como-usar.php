<body class="main-content-bicarb-selection">
    <main>
        <div class="bicarb-guide-how-to" id="bicarb-guide-como-usar">
            <h1>Elige el producto más adecuado para tus atletas.</h1>
            <p>El Sistema Bicarb correcto debe elegirse según el peso del atleta. Se recomienda el Bicarb System 15 para pesos corporales entre 46 y 66 kg. Para pesos corporales de 67 kg o más, recomendamos una dosis correspondiente a aproximadamente 0,25 g/kg, mientras que dosis de hasta aproximadamente 0,3 g/kg son opcionales para usuarios experimentados de bicarbonato.</p>

            <div class="ejemplos mb-2 mt-2">
                <div class="ejemplo">
                    <h5>Ejemplo 1</h5>
                    <p>Atleta pesa 55 kg (121 lbs):</p>
                    <span v-show="!contenido" class="puntos-suspensivos">...</span>
                </div>
                <span class="mt-2">
                    <a class="mostrar-mas-link " @click="mostrar_contenido" v-show="!contenido">
                        Mostrar más
                    </a>
                </span>
                <div class="contenido-ejemplo" :class="{ 'mostrar': contenido }" v-show="contenido">
                    <span class="seleccion">15&nbsp;g / 55&nbsp;kg = 0.27&nbsp;g/kg</span>
                    <span>19&nbsp;g / 55&nbsp;kg = 0.35&nbsp;g/kg</span>
                    <span>22&nbsp;g / 55&nbsp;kg = 0.40&nbsp;g/kg</span>
                    <span>25&nbsp;g / 55&nbsp;kg = 0.45&nbsp;g/kg</span>
                    <p>Se recomienda Bicarb System 15 </p>
                    <div class="ejemplo mt-2">
                        <h5 class="mb-0">Ejemplo 2</h5>
                        <p class="mb-1">Atleta pesa 90 kg (198 lbs):</p>
                        <span>15&nbsp;g / 90&nbsp;kg = 0.17&nbsp;g/kg</span>
                        <span class="seleccion">19&nbsp;g / 90&nbsp;kg = 0.21&nbsp;g/kg</span>
                        <span class="seleccion">22&nbsp;g / 90&nbsp;kg = 0.24&nbsp;g/kg</span>
                        <span class="seleccion">25&nbsp;g / 90&nbsp;kg = 0.28&nbsp;g/kg</span>
                        <p>Bicarb System 25 es opcional para deportistas con experiencia previa con bicarbonato que deseen maximizar su capacidad de almacenamiento y ampliar la ventana temporal del efecto del bicarbonato.</p>
                    </div>
                </div>
            </div>

            <div class="bicarb-guide-main">
                <div class="row">
                    <div class="col-md-6 col-6 minimo">
                        <span>Mínimo</span>
                        <h1>0.20 g/kg</h1>
                    </div>
                    <div class="col-md-6 col-6">
                        <span>Máximo</span>
                        <h1>0.30 g/kg</h1>
                    </div>
                </div>
            </div>

            <button class="mt-2" type="button" @click="redireccionar">Continuar</button>
        </div>
    </main>
</body>