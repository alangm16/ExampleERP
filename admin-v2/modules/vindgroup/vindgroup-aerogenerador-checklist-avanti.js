axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
      wtg: {},
      id: null,
      id_proy: null,
      proyecto: {},
      checklist: {},
      reporte: "",
      repo: GLOBAL_REPOSERVER + '/public/',
      id_tab: null,
      filter: '',
      evidencias: {},
      evidenciasLength: 0
    },
    mounted: async function() {
        this.id_tab=id_tab;
        let th = this;
        if(id) {
            this.id = id;
            this.id_proy = id_proy;
        }
        await this.evidenciaCheck();
        this.obtener_wtg();
        this.obtener_servicio();
        this.obtener_checklist();
        $("#clevercloud-loading").hide();
        $("#informacion-mostrada").on("click", ".ver-cliente", function() {
            th.show_modal_cliente();
        });

        $("#informacion-mostrada").on("click", ".ver-parque", function() {
            th.show_modal_parque();
        });       
    },
    methods: {
        print_comprobante: function () {
            $('#reporte').printThis({
                debug : false,
                importCSS: false,
                importStyle: true,
                style: '@page { size: Letter ; }',
                base: true,
            });
        },
        modal_reporte: function() {
            let th = this;
            this.reporte = "";
            //console.log(this.actividades_reporte);
          //  if(th.actividades_reporte == 0) return toastr.error("Sin actividades") 
            let reporte = `
            <div class="reporte-semanal">
            <div class="page">
            <table>
                <tr>
                    <th  rowspan="4">  <img class="reporte" src="./assets/images/avinti.jpg" alt=""></th>
                    <th class="dark">REGISTRO DE INSPECCIÓN</th>
                    <th> <strong> ELEVADOR AVANTI </strong> </th>
                    <th>EN 1808:1999</th>
                    <th>EN 60204-1:1998</th>
                    <th colspan="2">TÜV CERT: UL 1322 & 1323</th>
                
                </tr>
                <tr>
                <th class="gray">Técnico acreditado</th>
                <th colspan="2">${this.proyecto.ENCARGADO_NOMBRE}</th>
                    <th class="gray">Cliente</th>
                    <th colspan="2">${this.proyecto.CLIENTE}</th>
                </tr>
                <tr>
                    <th class="gray">Paruqe Eólico</th>
                    <th colspan="2">${this.proyecto.PARQUE}</th>
                    <th class="gray"> Aerogenerador y Modelo</th>
                    <th >${this.wtg.NOMBRE}</th>
                    <th class="campo"></th>
                </tr>
                <tr>
                    <th class="gray">NS (Número de serie) Cabina#:</th>
                    <th colspan="2">${this.wtg.NUMERO_SERIE}</th>
                    <th class="gray">NS Motor#:</th>
                    <th colspan="2"></th>
                </tr>
                <tr>
        
                </tr>
                <tr>
                    <th rowspan="5">
                        <img class="reporte" src="./assets/images/logo.png" alt="">
                    </th>
                    <th class="gray" rowspan="2" >NS Caja de Control#:</th>
                    <th colspan="2" rowspan="2"></th>
                    <th class="gray" rowspan="2">NS Frenos de seguridad#:</th>
                    <th class="gray">interior</th>
                    <th ></th>
                </tr>
                <tr>
                    <th class="gray">exterior</th>
                    <th></th>
                </tr>
                <tr>
                    <th class="gray">Tipo de servicio</th>
                    <th> ∎ Primera certificación</th>
                    <th> ∎ Recertificación</th>
                    <th class="gray">Horómetro (Cant. de horas):</th>
                    <th colspan="2"></th>
                </tr>
                <tr>
                    <th class="gray">Fecha de instalación: (si aplica)</th>
                    <th colspan="2"></th>
                    <th class="gray" rowspan="2"> Fecha de la siguiente inspección</th>
                    <th colspan="2" rowspan="2">·${this.wtg.PROXIMA_INSPECCION}</th>
                </tr>
                <tr>
                    <th class="gray">Fecha de inspección</th>
                    <th colspan="2">${this.wtg.ULTIMA_INSPECCION}</th>
                </tr>
                <tr>
                    <th class="rigth" colspan="8">Pagina 1 de 6 &nbsp;&nbsp;&nbsp;</th>
                </tr>
            </table>
            <br>
            <table>
                <tr>
                    <th class="dark-left" colspan="3">CHECK LIST DE INSPECCIÓN</th>
                </tr>
                <tr>
                    <th class="blue-left" colspan="2">1. Motor</th>
                    <th class="campo">Estado</th>
                </tr>
            `;
            let pregunta = "";
            let checklist = this.checklist;
            console.log(checklist);
            for (let i = 0; i < checklist.length; i++) {
             if(checklist[i].RESPUESTA == null){
                 checklist[i].RESPUESTA = "S/R";
             }
            }
            for (let i = 0; i < 12; i++) {
              // console.log(th.checklist);
                pregunta = checklist[i].pregunta;
               respuesta = checklist[i].RESPUESTA;
                
                reporte += `
                <tr>
                    <th class="left" colspan="2">${pregunta}</th>
                    <th>${respuesta}</th>
                </tr>
                `;
            }
            reporte += `
                <tr>
                    <th class="vertical" rowspan="8"> Obligatorio para <br> Stingray/recomendado para <br> Shark  con M508</th>
                    <th class="left">${checklist[12].pregunta2}</th>
                    <th>${checklist[12].RESPUESTA}</th>
                </tr>
                `;
            
            for (let i = 13; i < 16; i++) {
                pregunta = checklist[i].pregunta2;
               respuesta = checklist[i].RESPUESTA;
                reporte += `
                <tr>
                    <th class="left">${pregunta}</th>
                    <th>${respuesta}</th>
                </tr>
                `;
                
            }
            reporte += `
                <tr>
                    <th class="aqua-left">17. A realizar sólo cada 5 años o 50 horas de uso del hoist</th>
                    <th></th>
                </tr>
                `;
            for (let i = 16; i < 19; i++) {
                pregunta = checklist[i].pregunta3;
               respuesta = checklist[i].RESPUESTA;
                reporte += `
                <tr>
                    <th class="left">${pregunta}</th>
                    <th>${respuesta}</th>
                </tr>
                `;
            }
            reporte += `
                <tr>
                    <th class="blue-left" colspan="2">2. Freno de seguridad (ASL)</th>
                    <th>Estado</th>
                </tr>
                `;
                for (let i = 19; i < 26; i++) {
                    pregunta = checklist[i].pregunta;
                   respuesta = checklist[i].RESPUESTA;
                reporte += `
                <tr>
                    <th class="left" colspan="2">${pregunta}</th>
                    <th>${respuesta}</th>
                </tr>
                `;
            }
            reporte += `
            <tr>
                <th class="vertical" rowspan="6"> Obligatorio para <br> Stingray/recomendado <br> para Shark  con ASL508</th>
                <th class="left">${checklist[26].pregunta2}</th>
                <th>${checklist[26].RESPUESTA}</th>
            </tr>
            `;
            for (let i = 27; i < 29; i++) {
                pregunta = checklist[i].pregunta2;
               respuesta = checklist[i].RESPUESTA;
                reporte += `
                <tr>
                    <th class="left" >${pregunta}</th>
                    <th>${respuesta}</th>
                </tr>
                `;
            }
            for (let i = 28; i < 31; i++) {
                pregunta = checklist[i].pregunta3;
               respuesta = checklist[i].RESPUESTA;
                reporte += `
                <tr>
                    <th class="left">${pregunta}</th>
                    <th>${respuesta}</th>
                </tr>
                `;
            }
            reporte += `
            <tr>
                <th class="blue-left" colspan="2">3. Cabina </th>
                <th>Estado</th>
            </tr>
            `;
            for (let i = 31; i < 43; i++) {
                pregunta = checklist[i].pregunta;
               respuesta = checklist[i].RESPUESTA;
                reporte += `
                <tr>
                    <th class="left" colspan="2">${pregunta}</th>
                    <th>${respuesta}</th>
                </tr>
                `;
            }
            reporte += `
            </table>
            </div>
            <br>
            <br>
            <div class="page">
            <table>
            <tr>
                <th  rowspan="4">  <img class="reporte" src="./assets/images/avinti.jpg" alt=""></th>
                <th class="dark">REGISTRO DE INSPECCIÓN</th>
                <th> <strong> ELEVADOR AVANTI </strong> </th>
                <th>EN 1808:1999</th>
                <th>EN 60204-1:1998</th>
                <th colspan="2">TÜV CERT: UL 1322 & 1323</th>
            
            </tr>
            <tr>
            <th class="gray">Técnico acreditado</th>
            <th colspan="2">${this.proyecto.ENCARGADO_NOMBRE}</th>
                <th class="gray">Cliente</th>
                <th colspan="2">${this.proyecto.CLIENTE}</th>
            </tr>
            <tr>
                <th class="gray">Paruqe Eólico</th>
                <th colspan="2">${this.proyecto.PARQUE}</th>
                <th class="gray"> Aerogenerador y Modelo</th>
                <th >${this.wtg.NOMBRE}</th>
                <th class="campo"></th>
            </tr>
            <tr>
                <th class="gray">NS (Número de serie) Cabina#:</th>
                <th colspan="2">${this.wtg.NUMERO_SERIE}</th>
                <th class="gray">NS Motor#:</th>
                <th colspan="2"></th>
            </tr>
            <tr>
    
            </tr>
            <tr>
                <th rowspan="5">
                    <img class="reporte" src="./assets/images/logo.png" alt="">
                </th>
                <th class="gray" rowspan="2" >NS Caja de Control#:</th>
                <th colspan="2" rowspan="2"></th>
                <th class="gray" rowspan="2">NS Frenos de seguridad#:</th>
                <th class="gray">interior</th>
                <th ></th>
            </tr>
            <tr>
                <th class="gray">exterior</th>
                <th></th>
            </tr>
            <tr>
                <th class="gray">Tipo de servicio</th>
                <th> ∎ Primera certificación</th>
                <th> ∎ Recertificación</th>
                <th class="gray">Horómetro (Cant. de horas):</th>
                <th colspan="2"></th>
            </tr>
            <tr>
                <th class="gray">Fecha de instalación: (si aplica)</th>
                <th colspan="2"></th>
                <th class="gray" rowspan="2"> Fecha de la siguiente inspección</th>
                <th colspan="2" rowspan="2">·${this.wtg.PROXIMA_INSPECCION}</th>
            </tr>
            <tr>
                <th class="gray">Fecha de inspección</th>
                <th colspan="2">${this.wtg.ULTIMA_INSPECCION}</th>
            </tr>
            <tr>
                <th class="rigth" colspan="8">Pagina 2 de 6 &nbsp;&nbsp;&nbsp;</th>
            </tr>
        </table>
        <br>
        <table>
            `;
        for (let i = 43; i < 47; i++) {
            pregunta = checklist[i].pregunta;
           respuesta = checklist[i].RESPUESTA;
            reporte += `
            <tr>
                <th class="left" colspan="3">${pregunta}</th>
                <th>${respuesta}</th>
            </tr>
            `;
        }
         pregunta = checklist[47].pregunta;
         pregunta2 = checklist[47].pregunta2;
            checklist[47].RESPUESTA == null ? respuesta = "" : respuesta = checklist[47].RESPUESTA;
         reporte += `
            <tr>
            <th class="left" >${pregunta}</th>
            <th class="left" colspan="2" >${pregunta2}</th>
            <th>${respuesta}</th>
            </tr>
            <tr>
            <th class="aqua-left" colspan="4">${checklist[48].pregunta}</th>
            <tr>
            `;
        for (let i = 49; i < 53; i++) {
            pregunta = checklist[i].pregunta;
           respuesta = checklist[i].RESPUESTA;
            reporte += `
            <tr>
                <th class="left" colspan="3">${pregunta}</th>
                <th>${respuesta}</th>
            </tr>
            `;
        }
        reporte += `
        <tr>
            <th class="blue-left" rowspan="2">4. Sirga de Acero / Wire Ropes</th>
            <th> Guías</th>
            <th>Tracción</th>
            <th>Seguridad</th>
        </tr>
        <tr>
            <th>Estado</th>
            <th>Estado</th>
            <th>Estado</th>
        </tr>
        <tr>
            <th class="left"  >4.1 ¿Todos los cables de acero están de acuerdo con el especificado en el manual del fabricante? (Grietas, desgaste, agarre, etc.)</th>
            <th>${checklist[53].RESPUESTA}</th>
            <th>${checklist[54].RESPUESTA}</th>
            <th>${checklist[55].RESPUESTA}</th>
        </tr>
        <tr>
            <th class="left" >4.2 Todos los cables de acero están tensos como se especifica en el manual del fabricante?</th>
            <th> ${checklist[56].RESPUESTA}</th>
            <th> ${checklist[57].RESPUESTA}</th>
            <th> ${checklist[58].RESPUESTA}</th>
        </tr>
        <tr>
            <th class="aqua-left" colspan="4" >4.3 ¿Todos los cables de acero están de acuerdo con el especificado en el manual del fabricante? (Grietas, desgaste, agarre, etc.)</th>
        <tr>
            <th class="left" >4.3.1 Trípodes, Barras roscadas, Conector de fijación 12-16mm</th>
            <th> ${checklist[60].RESPUESTA}</th>
            <th>N/A</th>
            <th>N/A</th>
        </tr>
        <tr>
            <th class="left" >4.3.2 ¿Tracción de resorte (resorte) del cable de seguridad fijado con 2 conectores? (Clips).</th>
            <th>N/A</th>
            <th>N/A</th>
            <th> ${checklist[61].RESPUESTA}</th>
        </tr>
        <tr>
            <th class="left" >4.3.3 Balance asegurado con 2 conectores? (Clips) y suspendido libremente.</th>
            <th>N/A</th>
            <th>${checklist[62].RESPUESTA}</th>
            <th>N/A</th>
        </tr>
        <tr>
            <th class="left" >4.3.4 ¿El exceso de cable está bien enrollado y atado con al menos 3 bridas de plástico cada uno?</th>
            <th>${checklist[63].RESPUESTA}</th>
            <th>${checklist[64].RESPUESTA}</th>
            <th>${checklist[65].RESPUESTA}</th>
        </tr>
        <tr>
            <th class="left" >4.3.5 ¿Es adecuada la lubricación del cable?</th>
            <th>N/A</th>
            <th>${checklist[66].RESPUESTA}</th>
            <th>${checklist[67].RESPUESTA}</th>
        </tr>
        <tr>
            <th class="left" >4.3.6 ¿Es el diámetro de las sirgas mayor de 7,6mm en cualquier punto?.</th>
            <th>${checklist[68].RESPUESTA}</th>
            <th>${checklist[69].RESPUESTA}</th>
            <th>${checklist[70].RESPUESTA}</th>
        </tr>
        <tr>
         <th class="blue-left" colspan="3"> 5. Extremo clave del control del curso y parada de emergencia</th>
            <th>Estado</th>
        </tr>
        `;
        for (let i = 71; i < 85; i++) {
            pregunta = checklist[i].pregunta;
              respuesta = checklist[i].RESPUESTA;
            reporte += `
            <tr>
                <th class="left"colspan="3">${pregunta}</th>
                <th>${respuesta}</th>
            </tr>
            `;
        }

        reporte += `
        <tr>
          <th > ${checklist[85].pregunta}</th>
        <th class="left" colspan = "2"> ${checklist[85].pregunta2}</th>
        <th>${checklist[85].RESPUESTA}</th>
        </tr>
        <tr>
            <th class="blue-left" colspan="3" > 6. Plataformas y cables guía</th>
            <th>Estado</th>
        </tr>
        `;
        for (let i = 86; i < 90; i++) {
            pregunta = checklist[i].pregunta;
            respuesta = checklist[i].RESPUESTA;
            reporte += `
            <tr>
                <th class="left" colspan="3">${pregunta}</th>
                <th>${respuesta}</th>
            </tr>
            `;
        }
        reporte += `
        <tr>
            <th class="blue-left" colspan="3" > 7. Componentes plataforma superior</th>
            <th>Estado</th>
        </tr>
        `;
        for (let i = 91; i < 97; i++) {
            pregunta = checklist[i].pregunta;
            respuesta = checklist[i].RESPUESTA;
            reporte += `
            <tr>
                <th class="left" colspan="3">${pregunta}</th>
                <th>${respuesta}}</th>
            </tr>
            `;
        }
        reporte += `
        </table>
        </div>
        <br>
        <br>
        <div class = "page">
        <table>
        <tr>
            <th  rowspan="4">  <img class="reporte" src="./assets/images/avinti.jpg" alt=""></th>
            <th class="dark">REGISTRO DE INSPECCIÓN</th>
            <th> <strong> ELEVADOR AVANTI </strong> </th>
            <th>EN 1808:1999</th>
            <th>EN 60204-1:1998</th>
            <th colspan="2">TÜV CERT: UL 1322 & 1323</th>
        
        </tr>
        <tr>
        <th class="gray">Técnico acreditado</th>
        <th colspan="2">${this.proyecto.ENCARGADO_NOMBRE}</th>
            <th class="gray">Cliente</th>
            <th colspan="2">${this.proyecto.CLIENTE}</th>
        </tr>
        <tr>
            <th class="gray">Paruqe Eólico</th>
            <th colspan="2">${this.proyecto.PARQUE}</th>
            <th class="gray"> Aerogenerador y Modelo</th>
            <th >${this.wtg.NOMBRE}</th>
            <th class="campo"></th>
        </tr>
        <tr>
            <th class="gray">NS (Número de serie) Cabina#:</th>
            <th colspan="2">${this.wtg.NUMERO_SERIE}</th>
            <th class="gray">NS Motor#:</th>
            <th colspan="2"></th>
        </tr>
        <tr>

        </tr>
        <tr>
            <th rowspan="5">
                <img class="reporte" src="./assets/images/logo.png" alt="">
            </th>
            <th class="gray" rowspan="2" >NS Caja de Control#:</th>
            <th colspan="2" rowspan="2"></th>
            <th class="gray" rowspan="2">NS Frenos de seguridad#:</th>
            <th class="gray">interior</th>
            <th ></th>
        </tr>
        <tr>
            <th class="gray">exterior</th>
            <th></th>
        </tr>
        <tr>
            <th class="gray">Tipo de servicio</th>
            <th> ∎ Primera certificación</th>
            <th> ∎ Recertificación</th>
            <th class="gray">Horómetro (Cant. de horas):</th>
            <th colspan="2"></th>
        </tr>
        <tr>
            <th class="gray">Fecha de instalación: (si aplica)</th>
            <th colspan="2"></th>
            <th class="gray" rowspan="2"> Fecha de la siguiente inspección</th>
            <th colspan="2" rowspan="2">·${this.wtg.PROXIMA_INSPECCION}</th>
        </tr>
        <tr>
            <th class="gray">Fecha de inspección</th>
            <th colspan="2">${this.wtg.ULTIMA_INSPECCION}</th>
        </tr>
        <tr>
            <th class="rigth" colspan="8">Pagina 3 de 6 &nbsp;&nbsp;&nbsp;</th>
        </tr>
    </table>
    <br>
    <table>
        <tr>
            <th class="left" colspan="4"> ${checklist[97].pregunta}</th>
            <th class="campo"> ${checklist[98].RESPUESTA} </th>
        </tr>
        <tr>
           <th> NSº de Dinamómetro:</th>
           <th class="campo"></th>
            <th>Fecha de calibración:</th>
            <th class="campo"></th>
            <th class="dark-left"></th>
        </tr>
        `;
        for (let i = 99; i < 107; i++) {
            pregunta = checklist[i].pregunta;
            respuesta = checklist[i].RESPUESTA;
            reporte += `
            <tr>
                <th class="left" colspan="4">${pregunta}</th>
                <th>${respuesta}</th>
            </tr>
            `;
        }
        reporte += `
        </table>
        <table>
            <tr>
            <th class="blue-left" > 8. Cable eléctrico</th>
            <th>Estado</th>
            </tr>
            `;
        for (let i = 108; i < 115; i++) {
            pregunta = checklist[i].pregunta;
            respuesta = checklist[i].RESPUESTA;
            reporte += `
            <tr>
                <th class="left">${pregunta}</th>
                <th>${respuesta}</th>
            </tr>
            `;
        }
        reporte += `
        </table>
        <table>
            <tr>
            <th class="blue-left" rowspan="2"> 9. Vallas de plataforma <br>
            SUP = PLATAFORMA SUPERIOR	INT = PLATAFORMAS INTERMEDIÁRIAS INF = PLATAFORMA INFERIOR
            </th>
            <th>SUP</th>
            <th>INT</th>
            <th>INF</th>
            </tr>
            <tr>
            <th>Estado</th>
            <th>Estado</th>
            <th>Estado</th>
            </tr>
            <tr>
            <th class="left">9.1 Compruebe que todas las aberturas de apertura estén completamente protegidas (sin discontinuidades).</th>
            <th>${checklist[115].RESPUESTA}</th>
            <th>${checklist[116].RESPUESTA}</th>
            <th>${checklist[117].RESPUESTA}</th>
            </tr>
            <th class="left">9.2 Verifique la integridad y consistencia del cierre, tornillos bien apretados y mín. 2 vueltas de rosca pasan la tuerca</th>
            <th>${checklist[118].RESPUESTA}</th>
            <th>${checklist[119].RESPUESTA}</th>
            <th>${checklist[120].RESPUESTA}</th>
            </tr>
            <tr>
            <th class="left">9.3  ¿Están todos los  cierres y muelles de retorno correctamente montados y en buen uso?</th>
            <th>${checklist[121].RESPUESTA}</th>
            <th>${checklist[122].RESPUESTA}</th>
            <th>${checklist[123].RESPUESTA}</th>
            </tr>
            <tr>
            <th class="left">9.4  ¿La apertura de las puertas no interfiere con la estructura de la torre?</th>
            <th>${checklist[124].RESPUESTA}</th>
            <th>${checklist[125].RESPUESTA}</th>
            <th>${checklist[126].RESPUESTA}</th>
            </tr>
            <tr>
            <th class="left" >9.5 ¿Están montados correctamente todos los rodapiés?</th>
            <th>${checklist[127].RESPUESTA}</th>
            <th>${checklist[128].RESPUESTA}</th>
            <th>N/A</th>
            </tr>
            <tr>
            <th class="left">9.6 Están las placas de detección de plataforma correctamente instaladas de forma que el switch de detección se activa en cada una?</th>
            <th>${checklist[129].RESPUESTA}</th>
            <th>${checklist[130].RESPUESTA}</th>
            <th>${checklist[131].RESPUESTA}</th>
            </tr>
            <tr>
            <th class="left">9.7 ¿La posición y diámetro de los agujeros para el paso de sirgas y  cable de alimentación son adecuados según el plano de instalación?</th>
            <th>N/A</th>
            <th>N/A</th>
            <th>${checklist[132].RESPUESTA}</th>
            </tr>
            <tr>
            <th class="left">9.8 El estado general de las vallas es adecuado. ¿Sin corrosión, deformación o grietas?</th>
            <th>${checklist[133].RESPUESTA}</th>
            <th>${checklist[134].RESPUESTA}</th>
            <th>${checklist[135].RESPUESTA}</th>
            </tr>
            <tr>
            <th class="aqua-left" colspan="4">9.9 Los adhesivos de advertencia y riesgo de caída están correctamente colocados</th>
            </tr>
            <tr>
            <th class="left" >9.9.1 ¿Normas de uso y funcionamiento según el manual de instalación?</th>
            <th>N/A</th>
            <th>N/A</th>
            <th>${checklist[136].RESPUESTA}</th>
            </tr>
            <tr>
            <th class="left" >9.9.2  Etiqueta de precaución (zona peligrosa y riesgo de aplastamiento), según el manual de instalación?</th>
            <th>N/A</th>
            <th>N/A</th>
            <th>${checklist[137].RESPUESTA}</th>
            </tr>
            <tr>
            <th class="left" >9.9.3  Etiqueta de riesgo de caída de nivel; en cada plataforma superior e intermedia?</th>
            <th>${checklist[138].RESPUESTA}</th>
            <th>${checklist[139].RESPUESTA}</th>
            <th>N/A</th>
            </tr>
            </table>
            <table>
            <tr>
            <th class="blue-left" colspan="2"> 10. Trampilla de evacuación</th>
            <th> Estado</th>
            </tr>
            <tr>
            <th class="vertical" rowspan="5"> Sólo para  Shark L</th>
            <th class="left" > ${checklist[141].pregunta2}</th>
            <th>${checklist[141].RESPUESTA}</th>
            </tr>
            `;
        for (let i = 142; i < 146; i++) {
            pregunta = checklist[i].pregunta2;
            respuesta = checklist[i].RESPUESTA;
            reporte += `
            <tr>
                <th class="left">${pregunta}</th>
                <th>${respuesta}</th>
            </tr>
            `;
        }
        reporte += `
        <tr>
            <th class="blue-left" colspan="2"> 11. Sistema de Llave cautiva</th>
            <th> Estado</th>
            </tr>
            <tr>
            <th class="vertical" rowspan="3"> Sólo Shark </th>
            <th class="left" > ${checklist[146].pregunta2}</th>
            <th> ${checklist[146].RESPUESTA}</th>
            </tr>
            `;
        for (let i = 147; i < 149; i++) {
            pregunta = checklist[i].pregunta2;
            respuesta = checklist[i].RESPUESTA;
            reporte += `
            <tr>
                <th class="left">${pregunta}</th>
                <th>${respuesta}</th>
            </tr>
            `;  
        }
        reporte += `
        <tr>
            <th class="blue-left" colspan="2"> 12. Sistema Interlock</th>
            <th> Estado</th>
            </tr>
            <tr>
            <th class="vertical" rowspan="7"> Sólo Shark </th>
            <th class="left" > ${checklist[149].pregunta2}</th>
            <th>${checklist[149].RESPUESTA}</th>
            </tr>
            `;
        for (let i = 150; i < 156; i++) {
            pregunta = checklist[i].pregunta2;
            respuesta = checklist[i].RESPUESTA;
            reporte += `
            <tr>
                <th class="left">${pregunta}</th>
                <th>${respuesta}</th>
            </tr>
            `;
        }
        reporte += `
        </table>
        </div>
        <br>
        <br>
        <br>
        <br>
        <div class=page>
        <table>
                <tr>
                    <th  rowspan="4">  <img class="reporte" src="./assets/images/avinti.jpg" alt=""></th>
                    <th class="dark">REGISTRO DE INSPECCIÓN</th>
                    <th> <strong> ELEVADOR AVANTI </strong> </th>
                    <th>EN 1808:1999</th>
                    <th>EN 60204-1:1998</th>
                    <th colspan="2">TÜV CERT: UL 1322 & 1323</th>
                
                </tr>
                <tr>
                <th class="gray">Técnico acreditado</th>
                <th colspan="2">${this.proyecto.ENCARGADO_NOMBRE}</th>
                    <th class="gray">Cliente</th>
                    <th colspan="2">${this.proyecto.CLIENTE}</th>
                </tr>
                <tr>
                    <th class="gray">Paruqe Eólico</th>
                    <th colspan="2">${this.proyecto.PARQUE}</th>
                    <th class="gray"> Aerogenerador y Modelo</th>
                    <th >${this.wtg.NOMBRE}</th>
                    <th class="campo"></th>
                </tr>
                <tr>
                    <th class="gray">NS (Número de serie) Cabina#:</th>
                    <th colspan="2">${this.wtg.NUMERO_SERIE}</th>
                    <th class="gray">NS Motor#:</th>
                    <th colspan="2"></th>
                </tr>
                <tr>
        
                </tr>
                <tr>
                    <th rowspan="5">
                        <img class="reporte" src="./assets/images/logo.png" alt="">
                    </th>
                    <th class="gray" rowspan="2" >NS Caja de Control#:</th>
                    <th colspan="2" rowspan="2"></th>
                    <th class="gray" rowspan="2">NS Frenos de seguridad#:</th>
                    <th class="gray">interior</th>
                    <th ></th>
                </tr>
                <tr>
                    <th class="gray">exterior</th>
                    <th></th>
                </tr>
                <tr>
                    <th class="gray">Tipo de servicio</th>
                    <th> ∎ Primera certificación</th>
                    <th> ∎ Recertificación</th>
                    <th class="gray">Horómetro (Cant. de horas):</th>
                    <th colspan="2"></th>
                </tr>
                <tr>
                    <th class="gray">Fecha de instalación: (si aplica)</th>
                    <th colspan="2"></th>
                    <th class="gray" rowspan="2"> Fecha de la siguiente inspección</th>
                    <th colspan="2" rowspan="2">·${this.wtg.PROXIMA_INSPECCION}</th>
                </tr>
                <tr>
                    <th class="gray">Fecha de inspección</th>
                    <th colspan="2">${this.wtg.ULTIMA_INSPECCION}</th>
                </tr>
                <tr>
                    <th class="rigth" colspan="8">Pagina 4 de 6 &nbsp;&nbsp;&nbsp;</th>
                </tr>
            </table>
    <br>
    <table>
        <tr>
        <th class="vertical campo" rowspan="4"></th>
        <th class="left">${checklist[156].pregunta2}</th>
        <th>${checklist[156].RESPUESTA}</th>
        </tr>
    `;  
    for (let i = 157; i < 160; i++) {
        pregunta = checklist[i].pregunta2;
        respuesta = checklist[i].RESPUESTA;
        reporte += `
        <tr>
            <th class="left">${pregunta}</th>
            <th>${respuesta}</th>
        </tr>
        `;
    }
    reporte += `
    <tr>
        <th class="blue-left" colspan="2"> 13. (Si instalado) KIT DE CONTRAPESOS (AT00012007) PARA PULL TEST DE FRENO DE EMERGENCIA I</th>
        <th> Estado</th>
        </tr>
        `;
    for (let i = 160; i < 163; i++) {
        pregunta = checklist[i].pregunta;
        respuesta = checklist[i].RESPUESTA;
        reporte += `
        <tr>
            <th class="left" colspan="2">${pregunta}</th>
            <th>${respuesta}</th>
        </tr>
        `;
    }
    reporte += `
    <tr>
        <th colspan="2"> EN EL SÓTANO</th>
        <th> Estado</th>
        </tr>
        `;
    for (let i = 163; i < 168; i++) {
        pregunta = checklist[i].pregunta2;
        respuesta = checklist[i].RESPUESTA;
        reporte += `
        <tr>
            <th  class="left" colspan="2">${pregunta}</th>
            <th>${respuesta}</th>
        </tr>
        `;
    }
    reporte += `
    <tr>
        <th class="blue-left" colspan="2"> 14. Otro</th>
        <th> Estado</th>
        </tr>
        `;
    for (let i = 168; i < 172; i++) {
        pregunta = checklist[i].pregunta;
        respuesta = checklist[i].RESPUESTA;
        reporte += `
        <tr>
            <th class="left" colspan="2">${pregunta}</th>
            <th>${respuesta}</th>
        </tr>
        `;
    }
    reporte += `
    </table>
    <br>
    <table>
        <tr>
        <th class="dark-left" colspan="2"> 15. ¿ESTÁ APROBADO EL ASCENSOR DE SERVICIO PARA SU USO? </th>
        <th> Si /ok</th>
        <th class="campo"></th>
        <th> No /No ok</th>
        <th class="campo"></th>
        </tr>
        <tr>
        <th class="blue-left" colspan="6"> Comentarios / Comentarios :</th>
        </tr>
        <tr>
        <th class="campo" > Precintos Caja Control Elevador: </th>
        <th ></th>
        <th colspan="2"> Precinto Puerta Elevador: </th>
        <th class="campo" colspan="2" ></th>
        </tr>
        <tr>
        <th > Precintos llaves cerramiento </th>
        <th ></th>
        <th colspan="2"> Precintos Caja Control Guard Locking: </th>
        <th colspan="2" ></th>
        </tr>
        <tr>
        <th > Precintos llaves cerramiento </th>
        <th ></th>
        <th colspan="2"> Precintos Caja Control Guard Locking: </th>
        <th colspan="2" ></th>
        </tr>
        <tr>
        <th > Precinto Trampilla de evacuación: </th>
        <th ></th>
        <th colspan="2"> Otro: </th>
        <th colspan="2" ></th>
        </tr>
        </table>
        <br>
        <table>
        <tr>
        <th class="blue-left" colspan="5">16. Autorización  </th>
        </tr>
        <tr>
        <th> Nombre del técnico acreditado: </th>
        <th class="campo"></th>
        <th> Firma: >
        <th class="campo"></th>
        <th rowspan="2"> <img src="./assets/images/avanti.png" alt=""></th>
        </tr>
        <tr>
        <th> Fecha: </th>
        <th></th>
        <th> Training certificate number: >
        <th>36452</th>
        </tr>
        </table>
        </div>
        <br>
        <div class="page">
        <table>
                <tr>
                    <th  rowspan="4">  <img class="reporte" src="./assets/images/avinti.jpg" alt=""></th>
                    <th class="dark">REGISTRO DE INSPECCIÓN</th>
                    <th> <strong> ELEVADOR AVANTI </strong> </th>
                    <th>EN 1808:1999</th>
                    <th>EN 60204-1:1998</th>
                    <th colspan="2">TÜV CERT: UL 1322 & 1323</th>
                
                </tr>
                <tr>
                <th class="gray">Técnico acreditado</th>
                <th colspan="2">${this.proyecto.ENCARGADO_NOMBRE}</th>
                    <th class="gray">Cliente</th>
                    <th colspan="2">${this.proyecto.CLIENTE}</th>
                </tr>
                <tr>
                    <th class="gray">Paruqe Eólico</th>
                    <th colspan="2">${this.proyecto.PARQUE}</th>
                    <th class="gray"> Aerogenerador y Modelo</th>
                    <th >${this.wtg.NOMBRE}</th>
                    <th class="campo"></th>
                </tr>
                <tr>
                    <th class="gray">NS (Número de serie) Cabina#:</th>
                    <th colspan="2">${this.wtg.NUMERO_SERIE}</th>
                    <th class="gray">NS Motor#:</th>
                    <th colspan="2"></th>
                </tr>
                <tr>
        
                </tr>
                <tr>
                    <th rowspan="5">
                        <img class="reporte" src="./assets/images/logo.png" alt="">
                    </th>
                    <th class="gray" rowspan="2" >NS Caja de Control#:</th>
                    <th colspan="2" rowspan="2"></th>
                    <th class="gray" rowspan="2">NS Frenos de seguridad#:</th>
                    <th class="gray">interior</th>
                    <th ></th>
                </tr>
                <tr>
                    <th class="gray">exterior</th>
                    <th></th>
                </tr>
                <tr>
                    <th class="gray">Tipo de servicio</th>
                    <th> ∎ Primera certificación</th>
                    <th> ∎ Recertificación</th>
                    <th class="gray">Horómetro (Cant. de horas):</th>
                    <th colspan="2"></th>
                </tr>
                <tr>
                    <th class="gray">Fecha de instalación: (si aplica)</th>
                    <th colspan="2"></th>
                    <th class="gray" rowspan="2"> Fecha de la siguiente inspección</th>
                    <th colspan="2" rowspan="2">·${this.wtg.PROXIMA_INSPECCION}</th>
                </tr>
                <tr>
                    <th class="gray">Fecha de inspección</th>
                    <th colspan="2">${this.wtg.ULTIMA_INSPECCION}</th>
                </tr>
                <tr>
                    <th class="rigth" colspan="8">Pagina 5 de 6 &nbsp;&nbsp;&nbsp;</th>
                </tr>
            </table>
    <br>
    <h4>EVIDENCIA FOTOGRAFICA DEL SERVICIO DE INSPECCIÓN </h4>
    <table>
        <tr>
        <th >DESCRIPCIÓN</th>
        <th >IMAGEN</th>
        <th >DESCRIPCIÓN</th>
        <th >IMAGEN</th>
        </tr>
        <tr>
        <th >IDENTIFICACIÓN DEL AEROGENERADOR A INTERVENIR</th>
        <th class="img" ></th>
        <th >PLACA DE IDENTIFICACIÓN DEL ELEVADOR</th>
        <th class="img" ></th>
        </tr>
        <tr>
        <th >CONTROL BOX</th>
        <th class="img" ></th>
        <th >CONTADOR DE HORAS</th>
        <th class="img" ></th>
        </tr>
        <tr>
        <th >PLACA DE IDENTIFICACIÓN DEL MOTOR</th>
        <th class="img" ></th>
        <th >PLACA DE IDENTIFICACIÓN DEL ANTIÁCIDAS INFERIOR (INTERIOR DE LA CABINA)</th>
        <th class="img" ></th>
        </tr>
        <tr>
        <th >PLACA DE IDENTIFICACIÓN DEL ANTIÁCIDAS SUPERIOR (EXTERIOR DE LA CABINA)</th>
        <th class="img" ></th>
        <th >NUMERO DE SERIE DE LA SIRGA DE SEGURIDAD</th>
        <th class="img" ></th>
        </tr>
        <tr>
        <th >ETIQUETA DE INSPECCIÓN ESTATUS FINAL</th>
        <th class="img" ></th>
        <th ></th>
        <th class="img" ></th>
        </tr>
        </table>
        </div>
        <br>
        <br>
        <br>
        <br>
        <br>
        <div class="page">
        <table>
                <tr>
                    <th  rowspan="4">  <img class="reporte" src="./assets/images/avinti.jpg" alt=""></th>
                    <th class="dark">REGISTRO DE INSPECCIÓN</th>
                    <th> <strong> ELEVADOR AVANTI </strong> </th>
                    <th>EN 1808:1999</th>
                    <th>EN 60204-1:1998</th>
                    <th colspan="2">TÜV CERT: UL 1322 & 1323</th>
                
                </tr>
                <tr>
                <th class="gray">Técnico acreditado</th>
                <th colspan="2">${this.proyecto.ENCARGADO_NOMBRE}</th>
                    <th class="gray">Cliente</th>
                    <th colspan="2">${this.proyecto.CLIENTE}</th>
                </tr>
                <tr>
                    <th class="gray">Paruqe Eólico</th>
                    <th colspan="2">${this.proyecto.PARQUE}</th>
                    <th class="gray"> Aerogenerador y Modelo</th>
                    <th >${this.wtg.NOMBRE}</th>
                    <th class="campo"></th>
                </tr>
                <tr>
                    <th class="gray">NS (Número de serie) Cabina#:</th>
                    <th colspan="2">${this.wtg.NUMERO_SERIE}</th>
                    <th class="gray">NS Motor#:</th>
                    <th colspan="2"></th>
                </tr>
                <tr>
        
                </tr>
                <tr>
                    <th rowspan="5">
                        <img class="reporte" src="./assets/images/logo.png" alt="">
                    </th>
                    <th class="gray" rowspan="2" >NS Caja de Control#:</th>
                    <th colspan="2" rowspan="2"></th>
                    <th class="gray" rowspan="2">NS Frenos de seguridad#:</th>
                    <th class="gray">interior</th>
                    <th ></th>
                </tr>
                <tr>
                    <th class="gray">exterior</th>
                    <th></th>
                </tr>
                <tr>
                    <th class="gray">Tipo de servicio</th>
                    <th> ∎ Primera certificación</th>
                    <th> ∎ Recertificación</th>
                    <th class="gray">Horómetro (Cant. de horas):</th>
                    <th colspan="2"></th>
                </tr>
                <tr>
                    <th class="gray">Fecha de instalación: (si aplica)</th>
                    <th colspan="2"></th>
                    <th class="gray" rowspan="2"> Fecha de la siguiente inspección</th>
                    <th colspan="2" rowspan="2">·${this.wtg.PROXIMA_INSPECCION}</th>
                </tr>
                <tr>
                    <th class="gray">Fecha de inspección</th>
                    <th colspan="2">${this.wtg.ULTIMA_INSPECCION}</th>
                </tr>
                <tr>
                    <th class="rigth" colspan="8">Pagina 6 de 6 &nbsp;&nbsp;&nbsp;</th>
                </tr>
            </table>
    <br>
    <table>
        <h4>EVIDENCIA FOTOGRAFICA DEL MANTENIMIENTO PREVENTIVO REALIZADO</h4>
        <tr> 
            <th colspan="2">TORQUE Y MARCADO DE ANCLAJE SUPERIOR DEL ELEVADOR (VIGA)</th>
            <th colspan="2">LIMPIEZA GENERAL DE LA CABINA</th>
        </tr>
        <tr>
        <th>Ubicación:</th>
        <th>Plataforma superior VIGA</th>
        <th>Ubicación:</th>
        <th>Cabina del elevador</th>
        </tr>
        <tr>
        <th>Descripción:</th>
        <th>Se comprobó con la llave dinamométrica calibrada el par de apriete de los 4 tornillos de sujeción de la viga (200Nm). Comprobar que los tornillos tengan el marcado y se registren los datos en la viga (Empresa y fecha) con marcador para el control.</th>
        <th>Descripción:</th>
        <th>Se realizó la general de los componentes del elevador con desengrasante.</th>
        </tr>
        <tr>
        <th class="img-h" colspan="2"></th>
        <th class="img-h" colspan="2"></th>
        </tr>
        </table>
        <br>
        <table style="width: 50%;">
        <tr >
        <th colspan="2">LUBRICACIÓN DE LAS SIRGAS </th>
        </tr>
        <tr>
        <th>Ubicación:</th>
        <th>Plataforma superior y plataformas intermedias.</th>
        </tr>
        <tr>
        <th>Descripción:</th>
        <th>Se realizó la lubricación de la sirga de tracción y de seguridad y de las 4 guías del elevador. Como parte del mantenimiento anual</th>
        </tr>
        <tr>
        <th class="img-h" colspan="2"></th>
        </tr>
        </table>
        </div>
        <div class="page">
        <table>
                <tr>
                    <th  rowspan="4">  <img class="reporte" src="./assets/images/avinti.jpg" alt=""></th>
                    <th class="dark">REGISTRO DE INSPECCIÓN</th>
                    <th> <strong> ELEVADOR AVANTI </strong> </th>
                    <th>EN 1808:1999</th>
                    <th>EN 60204-1:1998</th>
                    <th colspan="2">TÜV CERT: UL 1322 & 1323</th>
                
                </tr>
                <tr>
                <th class="gray">Técnico acreditado</th>
                <th colspan="2">${this.proyecto.ENCARGADO_NOMBRE}</th>
                    <th class="gray">Cliente</th>
                    <th colspan="2">${this.proyecto.CLIENTE}</th>
                </tr>
                <tr>
                    <th class="gray">Paruqe Eólico</th>
                    <th colspan="2">${this.proyecto.PARQUE}</th>
                    <th class="gray"> Aerogenerador y Modelo</th>
                    <th >${this.wtg.NOMBRE}</th>
                    <th class="campo"></th>
                </tr>
                <tr>
                    <th class="gray">NS (Número de serie) Cabina#:</th>
                    <th colspan="2">${this.wtg.NUMERO_SERIE}</th>
                    <th class="gray">NS Motor#:</th>
                    <th colspan="2"></th>
                </tr>
                <tr>
        
                </tr>
                <tr>
                    <th rowspan="5">
                        <img class="reporte" src="./assets/images/logo.png" alt="">
                    </th>
                    <th class="gray" rowspan="2" >NS Caja de Control#:</th>
                    <th colspan="2" rowspan="2"></th>
                    <th class="gray" rowspan="2">NS Frenos de seguridad#:</th>
                    <th class="gray">interior</th>
                    <th ></th>
                </tr>
                <tr>
                    <th class="gray">exterior</th>
                    <th></th>
                </tr>
                <tr>
                    <th class="gray">Tipo de servicio</th>
                    <th> ∎ Primera certificación</th>
                    <th> ∎ Recertificación</th>
                    <th class="gray">Horómetro (Cant. de horas):</th>
                    <th colspan="2"></th>
                </tr>
                <tr>
                    <th class="gray">Fecha de instalación: (si aplica)</th>
                    <th colspan="2"></th>
                    <th class="gray" rowspan="2"> Fecha de la siguiente inspección</th>
                    <th colspan="2" rowspan="2">·${this.wtg.PROXIMA_INSPECCION}</th>
                </tr>
                <tr>
                    <th class="gray">Fecha de inspección</th>
                    <th colspan="2">${this.wtg.ULTIMA_INSPECCION}</th>
                </tr>
                <tr>
                    <th class="rigth" colspan="8">Pagina 7 de 6 &nbsp;&nbsp;&nbsp;</th>
                </tr>
            </table>
    <br>
    <table >
        <tr>
        <th>Tipo</th>
        <th>Problema detectado (incluir su ubicación)</th>
        <th>Componente</th>
        <th>Código de parte	</th>
        <th>Cantidad</th>
        <th>Evidencia fotográfica</th>
        </tr>
        <tr>
        <th>REALIZADO, Si ha reemplazado el componente</th>
        <th class="heigth" rowspan="2"> </th>
        <th rowspan="2"> </th>
        <th rowspan="2"> </th>
        <th rowspan="2"> </th>
        <th rowspan="2"> </th>
        </tr>
        <tr>
        <th>POR REALIZAR Parte dañada sin reemplazar</th>
        </tr>
        <tr>
        <th>REALIZADO</th>
        <th class="heigth" rowspan="2"> </th>
        <th rowspan="2"> </th>
        <th rowspan="2"> </th>
        <th rowspan="2"> </th>
        <th rowspan="2"> </th>
        </tr>
        <tr>
        <th>POR REALIZAR Parte dañada sin reemplazar</th>
        </tr>
        <tr>
        <th>REALIZADO</th>
        <th class="heigth" rowspan="2"> </th>
        <th rowspan="2"> </th>
        <th rowspan="2"> </th>
        <th rowspan="2"> </th>
        <th rowspan="2"> </th>
        </tr>
        <tr>
        <th>POR REALIZAR Parte dañada sin reemplazar</th>
        </tr>

        `;







        reporte += `
        </table>
        </div>
        </div>
        `;
        this.reporte=reporte;
            $("#modal-imprimir").modal("show");
        },
        obtener_wtg:function() {
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/wtg/?id=' + this.id )
            .then(response => {
                console.log(response);
                this.wtg = response.data.data[0];
            }).catch(error => {
                   console.log(error);
            });
        },
        obtener_servicio:function() {
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + this.id_proy )
            .then(response => {
                console.log(response);
                this.proyecto = response.data.data[0];
            }).catch(error => {
                 console.log(error);
            });
        },
        obtener_checklist:function() {
            let filter = "";
            switch(id_tab) {
                case 1:
                    filter = "todos";
                break;
                case 2:
                    filter = "contestadas";
                break;
                case 3:
                    filter = "faltantes";
                break;
                case 4:
                    filter = "evidencia";
                break;
                default:
                    return toastr.error("No existe ese tipo de filtro");
                break;
            }
            this.filter=filter;
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/checklist_wtg/?wtg=' + this.id +'&filtro=' + this.filter)
            .then(response => {
                if(this.filter == "evidencia"){
                    //console.log(arrayEvidencia);
                    this.checklist = this.evidencias;
                }else{
                    this.checklist = response.data.data;
                }
                //console.log(response);
                this.$nextTick(async () => {
                    $('#card_preguntas [data-toggle="tooltip"]').tooltip();
                });
            }).catch(error => {
                 console.log(error);
            });
        }, 
        evidenciaCheck: async function(){
            await axios.get( GLOBAL_APISERVER + '/private/vindgroup/checklist_wtg/?wtg=' + this.id)
            .then(response => {
                //Ver si hay evidencias
                var arrayEvidencia = [];
                    for(let i = 0; i < response.data.data.length; i++){
                        if(response.data.data[i]["EVIDENCIAS"].length > 0){
                          arrayEvidencia.push(response.data.data[i]);
                        }
                    }
                this.evidencias = arrayEvidencia;
                this.evidenciasLength = arrayEvidencia.length;
            }).catch(error => {
                 console.log(error);
            });
        },
        show_modal_cliente: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
                $("#modal-cliente").modal("show");                
                this.obtener_cliente();
            KTApp.unblockPage();
        },  
        obtener_cliente: function() {
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/cliente/?id="+this.proyecto.ID_CLIENTE)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, NOMBRE_CONTACTO, TELEFONO_CONTACTO, EMAIL_CONTACTO, NOMBRE_EMPRESA, DIRECCION_EMPRESA, RAZON_SOCIAL } = response.data.data[0];
                    $("#txtNombre").val(NOMBRE_CONTACTO);
                    $("#txtTel").val(TELEFONO_CONTACTO);
                    $("#txtEmail").val(EMAIL_CONTACTO);
                    $("#txtEmpresa").val(NOMBRE_EMPRESA);
                    $("#txtRazon").val(RAZON_SOCIAL);
                    $("#txtDir").val(DIRECCION_EMPRESA);
                })
                .catch(error => {
                    console.log(error);
                });
        }, 
        show_modal_parque: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
                $("#modal-parque").modal("show");                
                this.obtener_parque();
            KTApp.unblockPage();
        },  
        obtener_parque: function() {
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/parque/?id="+this.proyecto.ID_PARQUE)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, PARQUE,MODALIDAD,UBICACION,DESARROLLADOR_INVERSIONISTA, FABRICANTE,CONSTRUCCION,COD,ESTADO,CAPACIDAD_MW,AEROGENERADORES,STATUS, ACRONIMO} = response.data.data[0];
                    $("#txtNombreParque").val(PARQUE);
                    $("#txtMod").val(MODALIDAD);
                    $("#txtUbic").val(UBICACION);
                    $("#txtDes").val(DESARROLLADOR_INVERSIONISTA);
                    $("#txtFab").val(FABRICANTE);
                    $("#txtConst").val(CONSTRUCCION);
                    $("#txtCOD").val(COD);
                    $("#txtEstado").val(ESTADO);
                    $("#txtCapacidad").val(CAPACIDAD_MW);
                    $("#txtAero").val(AEROGENERADORES);
                    $("#txtStatus").val(STATUS);
                    $("#txtAcronimo").val(ACRONIMO);
                })
                .catch(error => {
                    console.log(error);
                });
        },                                              
        },   
        guardar_cambios_check_preguntas: async function (ID, APROBADA_VND, COMENTARIOS_PARA_TECNICO) {
            try {
                let path_data = {
                    ID,
                    APROBADA_VND, 
                    COMENTARIOS_PARA_TECNICO: COMENTARIOS_PARA_TECNICO ? COMENTARIOS_PARA_TECNICO : null
                };
                let response = await axios.patch(`${GLOBAL_APISERVER}/private/vindgroup/aerogenerador/pregunta/`, path_data);
                if (response.data.response === 'success') {
                    Swal.fire('¡Excelente!', 'Cambios guardados', 'success');
                }else {
                    Swal.fire('Alo salio mal!', 'Intentalo más tarde', 'warning');
                }
            } catch (error) {
                console.log(error);
            }
        }           
    
});