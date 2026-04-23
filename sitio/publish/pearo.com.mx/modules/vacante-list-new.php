<div class="col-xl-8 order-xl-2">
    <div class="main-content" id="vue-content" v-cloak>
        <div class="card bg-secondary shadow">
            <div class="card-header bg-white border-0">
                <div class="row align-items-center">
                    <div class="col-xl-12">
                        <div class="d-flex justify-content-center">
                            <h3 class="mb-0">NUEVA VACANTE</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card dashboard-area-tabs p-relative o-hidden mb-0">
            <div class="card-body tab-content">
                <div class="tab-pane active text-70" id="tab1" role="tabpanel">
                    <div class="table-auto" id="content-pr" data-toggle="lists">
                        <h6 class="heading-small text-muted mb-4">Datos de contacto</h6>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-razon-social">Razon social de la empresa</label>
                                    <input type="text" v-model="empresaData.RAZON_SOCIAL" id="input-razon-social" class="form-control form-control-alternative" disabled/>
                                </div>
                            </div> 
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-nombre-empresa">Nombre comercial de la empresa</label>
                                    <input type="text" id="input-nombre-empresa" class="form-control form-control-alternative" v-model="empresaData.NOMBRE_EMPRESA" disabled/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-giro-empresa">Giro de la empresa</label>
                                    <input type="text" id="input-giro-empresa" class="form-control form-control-alternative" v-model="empresaData.GIRO_EMPRESA" disabled/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-tamanio-empresa">Tamaño de la empresa</label>
                                    <input type="text" id="input-tamanio-empresa" class="form-control form-control-alternative" v-model="empresaData.TAMANO_EMPRESA" disabled/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-direccion-fisica">Dirección Física</label>
                                    <input type="text" id="input-direccion-fisica" class="form-control form-control-alternative" v-model="empresaData.DIRECCION_EMPRESA" disabled/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-nombre-contacto">Nombre del contacto</label>
                                    <input type="text" id="input-nombre-contacto" class="form-control form-control-alternative" v-model="empresaData.NOMBRE_CONTACTO"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-puesto-contacto">Puesto del contacto</label>
                                    <input type="text" id="input-puesto-contacto" class="form-control form-control-alternative" v-model="empresaData.PUESTO_CONTACTO"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-telefono-contacto">Teléfonos del contacto</label>
                                    <input type="text" id="input-telefono-contacto" class="form-control form-control-alternative" v-model="empresaData.TELEFONO_CONTACTO"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-email-contacto">Email del contacto</label>
                                    <input type="text" id="input-email-contacto" class="form-control form-control-alternative" v-model="empresaData.EMAIL_CONTACTO"/>
                                </div>
                            </div>
                        </div>
                        <!-- DIVISIÓN -->
                        <hr class="my-4"/>
                        <h6 class="heading-small text-muted mb-4">Caracteristicas del puesto</h6>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-nombre-puesto">Nombre del puesto a cubrir</label>
                                    <input type="text" id="input-nombre-puesto" class="form-control form-control-alternative" v-model="vacanteData.TITULO"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-numero-posiciones">Número de posiciones a reclutar</label>
                                    <input type="number" id="input-numero-posiciones" class="form-control form-control-alternative" v-model="vacanteData.NUMERO_POSICIONES"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-job-location">Lugar de trabajo</label>
                                    <select class="form-control datatable-input" v-model="vacanteData.JOB_LOCATION" id="input-job-location">
                                        <option v-for="pais in latam_paises" :value="{selected: pais}" v-bind:value="pais" v-bind:key="pais">{{pais}}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-job-details">Detalles del trabajo</label>
                                    <input type="text" id="input-job-details" class="form-control form-control-alternative" v-model="vacanteData.JOB_DETAILS"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-objetivo-puesto">Objetivo del puesto</label>
                                    <input type="text" id="input-objetivo-puesto" class="form-control form-control-alternative" v-model="vacanteData.OBJETIVO_PUESTO"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-actividades-puesto">Actividades del puesto</label>
                                    <input type="text" id="input-actividades-puesto" class="form-control form-control-alternative" v-model="vacanteData.ACTIVIDADES_PUESTO"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-puesto-reportar">¿A qué puesto reportará?</label>
                                    <input type="text" id="input-puesto-reportar" class="form-control form-control-alternative" v-model="vacanteData.PUESTO_A_REPORTAR"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-dias-trabajo">Días de trabajo</label>
                                    <select class="form-control datatable-input" v-model="vacanteData.DIAS_TRABAJO" id="input-dias-trabajo" multiple="multiple">
                                        <option v-for="dia in dias_semana" :value="{selected: dia}" v-bind:value="dia" v-bind:key="dia">{{dia}}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-horario-laboral">Horario laboral</label>
                                    <input type="text" id="input-horario-laboral" class="form-control form-control-alternative" v-model="vacanteData.HORARIO_LABORAL"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-lugar-trabajo">Dirección de oficina</label>
                                    <input type="text" id="input-lugar-trabajo" class="form-control form-control-alternative" v-model="vacanteData.LUGAR_TRABAJO"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-rango-edad">Rango de edad</label>
                                    <input type="text" id="input-rango-edad" class="form-control form-control-alternative" v-model="vacanteData.RANGO_EDAD"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div>Sexo: {{ vacanteData.SEXO }}</div>

                                    <input type="radio" id="one" value="Masculino" v-model="vacanteData.SEXO" />
                                    <label for="one">Masculino</label>

                                    <input type="radio" id="two" value="Femenino" v-model="vacanteData.SEXO" />
                                    <label for="two">Femenino</label>
                                    <input type="radio" id="three" value="Indistinto" v-model="vacanteData.SEXO" />
                                    <label for="three">Indistinto</label>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-estado-civil">Estado civil</label>
                                    <input type="text" id="input-estado-civil" class="form-control form-control-alternative" v-model="vacanteData.ESTADO_CIVIL"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-gente-cargo">¿Tendrá gente a su cargo?</label>
                                    <input type="text" id="input-gente-cargo" class="form-control form-control-alternative" v-model="vacanteData.GENTE_A_CARGO"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-actores-internos">¿Con qué otros actores internos de la compañía se relaciona?</label>
                                    <input type="text" id="input-actores-internos" class="form-control form-control-alternative" v-model="vacanteData.ACTORES_INTERNOS"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-actores-externos">¿Con qué actores externos a la compañía se relaciona?</label>
                                    <input type="text" id="input-actores-externos" class="form-control form-control-alternative" v-model="vacanteData.ACTORES_EXTERNOS"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-nivel-posicion">Siguiente nivel de promoción de la posición</label>
                                    <input type="text" id="input-nivel-posicion" class="form-control form-control-alternative" v-model="vacanteData.SIGUIENTE_POSICION"/>
                                </div>
                            </div>
                        </div>
                            <!--===========DIVISIÓN==========-->
                        <hr class="my-4"/>
                        <h6 class="heading-small text-muted mb-4">Educación, competencias y habilidades</h6>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-escolaridad">Escolaridad</label>
                                    <input type="text" id="input-escolaridad" class="form-control form-control-alternative" v-model="vacanteData.ESCOLARIDAD"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-experiencia">Experiencia requerida</label>
                                    <input type="text" id="input-experiencia" class="form-control form-control-alternative" v-model="vacanteData.EXPERIENCIA_REQUERIDA"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-competencia">Competencia requerida</label>
                                    <input type="text" id="input-competencia" class="form-control form-control-alternative" v-model="vacanteData.COMPETENCIAS_REQUERIDAS"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-conocimientos">Habilidades, conocimientos u otros requerimientos</label>
                                    <input type="text" id="input-conocimientos" class="form-control form-control-alternative" v-model="vacanteData.CONOCIMIENTOS"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-responsabilidades-clave">Responsabilidades clave</label>
                                    <input type="text" id="input-responsabilidades-clave" class="form-control form-control-alternative" v-model="vacanteData.RESPONSABILIDADES_CLAVE"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-responsabilidades-compartidas">Responsabilidades compartidas (Áreas internas / áreas externas)</label>
                                    <input type="text" id="input-responsabilidades-compartidas" class="form-control form-control-alternative" v-model="vacanteData.RESPONSABILIDADES_COMPARTIDAS"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-alcance-posicion">Alcance de la posición (Regional/Local/Global)</label>
                                    <input type="text" id="input-alcance-posicion" class="form-control form-control-alternative" v-model="vacanteData.ALCANCE_POSICION"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-porcentaje-office">Porcentaje de paquetería office (Word, Excel, PowerPoint, Outlook, etc.)</label>
                                    <input type="number" min="0" max="100" id="input-porcentaje-office" class="form-control form-control-alternative" v-model="vacanteData.PAQUETERIA_OFFICE"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-funciones-office">¿Para que función(es) lo(s) utiliza?</label>
                                    <input type="text" id="input-funciones-office" class="form-control form-control-alternative" v-model="vacanteData.FUNCION_PAQUETERIA"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-software-adicional">Porcentaje de paqueteria de software adicionales</label>
                                    <input type="number" id="input-software-adicional" class="form-control form-control-alternative" v-model="vacanteData.SOFTWARE_ADICIONAL"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-software-funciones">¿Para qué función(es) lo(s) utiliza?</label>
                                    <input type="text" id="input-software-funciones" class="form-control form-control-alternative" v-model="vacanteData.FUNCION_SOFTWARE"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-herramientas">Herramientas, maquinaria o equipo a utilizar (Describir)</label>
                                    <input type="text" id="input-herramientas" class="form-control form-control-alternative" v-model="vacanteData.HERRAMIENTAS"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-idiomas">Idiomas adicionales (Especificar idioma y nivel: básico, intermedio, avanzado)</label>
                                    <input type="text" id="input-idiomas" class="form-control form-control-alternative" v-model="vacanteData.IDIOMAS"/>
                                </div>
                            </div>
                        </div>
                            <!--===========DIVISIÓN===========-->
                        <hr class="my-4"/>
                        <h6 class="heading-small text-muted mb-4">Sueldo y prestaciones</h6>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-sueldo-mensual">Sueldo mensual (En pesos méxicanos)</label>
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">$</span>
                                    <input type="text" id="input-sueldo-mensual"class="form-control form-control-alternative txt-moneda" placeholder="0.0" v-on:blur="cambiar_formato()"/>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-periodo-pago">Periodo de pago</label>
                                    <select class="form-control form-control-alternative" v-model="vacanteData.PERIODO_PAGO">
                                      <option v-for="option in option_periodo_pago" :value="option">
                                        {{ option }}
                                      </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group"><!--Esto es un select. Si son mayores que se abra un input para especificar(Sin prestaciones, de ley o superiores a la ley [Especificar superiores]) -->
                                    <label class="form-control-label" for="input-prestaciones">Prestaciones</label>
                                    <input type="text" id="input-prestaciones" class="form-control form-control-alternative"v-model="vacanteData.PRESTACIONES"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-comisiones-venta">Porcentaje de comisiones por venta</label>
                                    <input placeholder=" N/A, Si aplica" type="number" id="input-comisiones-venta" class="form-control form-control-alternative" v-model="vacanteData.COMISION_VENTA"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-ganancia-promedio">Ganancia promedio mensual de comisiones (En pesos mexicanos)</label>
                                    <input type="number" id="input-ganancia-promedio" class="form-control form-control-alternative" v-model="vacanteData.GANANCIA_PROMEDIO"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-metricas">Métricas de ventas mensuales (Objetivos de venta)</label>
                                    <input type="text" id="input-metricas" class="form-control form-control-alternative" v-model="vacanteData.METRICAS_VENTA"/>
                                </div>
                            </div>
                        </div>
                            <!--=========DIVISIÓN=============-->
                        <hr class="my-4"/>
                        <h6 class="heading-small text-muted mb-4">Proceso de reclutamiento</h6>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-numero-entrevistas">Numero de entrevistas con el cliente</label>
                                    <input type="number" id="input-numero-entrevistas" class="form-control form-control-alternative" v-model="vacanteData.NUMERO_ENTREVISTAS"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-entrevistador">¿Quién(es) entrevista(n)? (nombre/posición)</label>
                                    <input type="text" id="input-entrevistador" class="form-control form-control-alternative" v-model="vacanteData.ENTREVISTADOR"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-entrevistador-sustituto">Entrevistador sustituto (nombre/posición) En caso de ausencia del entrevistador principal</label>
                                    <input type="text" id="input-entrevistador-sustituto" class="form-control form-control-alternative" v-model="vacanteData.ENTREVISTADOR_SUSTITUTO"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-prueba-psicometrica">¿Aplican alguna prueba psicométrica? (Especificar)</label>
                                    <div class="row">
                                        <input type="checkbox" id="input-prueba-psicometrica1" class="form-control form-control-alternative col-1 mx-2" v-model="check_prueba_psicometrica"/>
                                        <input v-if="check_prueba_psicometrica" type="text" id="input-prueba-psicometrica1" class="form-control form-control-alternative col-10" v-model="vacanteData.PRUEBA_PSICOMETRICA"/>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-estudio-socioeconomico">¿Aplican algún estudio socioeconómico, médico o de otro tipo? (Especificar) </label>
                                    <div class="row">
                                        <input type="checkbox" id="input-estudio-socioeconomico" class="form-control form-control-alternative col-1 mx-2" v-model="check_estudio_socioeconomico"/>
                                        <input v-if="check_estudio_socioeconomico" type="text" id="input-estudio-socioeconomico" class="form-control form-control-alternative col-10" v-model="vacanteData.ESTUDIO_SOCIOECONOMICO"/>
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group"><!--Aqui un select2 para poner lo que dice en el excell-->
                                    <label class="form-control-label" for="input-perticularidad-observar">Durante la entrevista ¿Qué particularidad es importante observar?</label>
                                    <input type="text" id="input-perticularidad-observar" class="form-control form-control-alternative" v-model="vacanteData.PARTICULARIDAD_OBSERVAR"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-application-form">Application form</label>
                                    <input type="text" id="input-application-form" class="form-control form-control-alternative" v-model="vacanteData.APPLICATION_FORM"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group"><!--esto es un select (El cliente podrá seleccionar las fases de reclutamiento: Entrevista, evaluación 1, Evaluación 2, Entrevista 2, analisis de competencias, oferta, contratación)-->
                                    <label class="form-control-label" for="input-fases">Fases del proceso de contratación</label>
                                    <select class="form-control form-control-alternative" v-model="vacanteData.HIRING_PROCESS_PHASES" id="select-fases"  multiple="multiple">
                                      <option v-for="option in option_fases_contratacion" :value="option">
                                        {{ option }}
                                      </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-custom-questions">Preguntas de aplicaciones personalizadas</label>
                                    <input type="text" id="input-custom-questions" class="form-control form-control-alternative" v-model="vacanteData.CUSTOM_APPLICATION_QUESTION"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-motivos-rechaso">Motivos potenciales de posible rechazo del candidato</label>
                                    <input type="text" id="input-motivos-rechaso" class="form-control form-control-alternative" v-model="vacanteData.MOTIVOS_RECHASO"/>
                                </div>
                            </div>
                        </div>
                            <!--=======DIVISIÓN========-->
                        <hr class="my-4"/>
                        <h6 class="heading-small text-muted mb-4">Aspectos laborales</h6>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-contratacion-directa">Contratación directa por la empresa</label>
                                    <input type="checkbox" id="input-contratacion-directa" class="form-control form-control-alternative col-1 mx-2" v-model="vacanteData.CONTRATACION_DIRECTA"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-contractor">Contractor / Freelancer</label>
                                    <input type="checkbox" id="input-contractor" class="form-control form-control-alternative col-1 mx-2" v-model="vacanteData.CONTRACTOR"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-tercerizado">Tercerizado con Pearo</label>
                                    <input type="checkbox" id="input-tercerizado" class="form-control form-control-alternative col-1 mx-2" v-model="vacanteData.TERCERIZADO"/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-tipo-contrato">Tipo de contrato de servicios</label>
                                    <select class="form-control datatable-input" v-model="vacanteData.TIPO_CONTRATO" id="input-tipo-contrato">
                                        <option v-for="tipoc in tipo_contrato" :value="{selected: tipoc}" v-bind:value="tipoc" v-bind:key="tipoc">{{tipoc}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-center">
                            <div class="col-lg-3 text-center">
                                <button type="button" class="btn btn-primary" v-on:click="guardarVacante">AGREGAR</button>
                            </div>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>        
<?= '<script>var id_empresa = '.$empresa->ID.'</script>'?>