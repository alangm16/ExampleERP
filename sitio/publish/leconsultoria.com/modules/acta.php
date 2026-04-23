
<script>
	var id=<?=$_REQUEST["id"];?>;
</script>
<style>
textarea {
    height: 200px !important;
    width: 100%;
    resize: none;
}
input{
    height:30px !important;
}

</style>
<div id="vue-content" class="row justify-content-md-center align-items-center mt-4 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title" v-if="proyecto.ID_TIPO_ACTA_CONSTITUTIVA == '1' || proyecto.ID_TIPO_ACTA_CONSTITUTIVA == 1">1.1 ACTA CONSTITUTIVA de la UIPC</h4>
                <h4 class="card-title" v-if="proyecto.ID_TIPO_ACTA_CONSTITUTIVA == '2' || proyecto.ID_TIPO_ACTA_CONSTITUTIVA == 2">1.1.1 ACTA CONSTITUTIVA de la UIPC (con brigada multifuncional)</h4>
                <!--   <h6 class="card-subtitle">Crear Acta</h6> -->
                <form id="form-acta" class="form p-t-20 mt-4 ml-5 mr-5">
                    <h5 style="text-align: justify;">
                        En la ciudad de {{cliente.CIUDAD}} siendo el dia {{dia}} del mes de {{mes}} del año {{year}} donde se encuentran las instalaciones de {{cliente.NOMBRE}}, los CC.:
                    </h5>
                    <!-- text area -->
                    <div class="col-12" >
                        <textarea class="form-control" id="exampleTextarea1" rows="8" v-model="acta.CC"></textarea>
                    </div>
                    <h5 style="text-align: justify;">
                        con objeto de constituir formalmente la Unidad Interna de Protección Civil de conformidad con el siguiente fundamento legal:
                        Con fundamento en la Ley General de Protección Civil y su reglamento, la Ley de Protección Civil y
                        Gestión Integral de Riesgos del Estado de Baja California y su reglamento, el Sistema Nacional de
                        Protección Civil, el Programa Nacional de Protección Civil vigente;
                    </h5>                    
                    <div class="col-12">
                        <input type="text" class="form-control" v-model="acta.VIGENTE">
                    </div>
                    <h5 style="text-align: justify;">
                        ,constituye la Unidad Interna de Protección Civil del Inmueble.
                        La Unidad Interna de Protección Civil del inmueble es el órgano operativo para prevenir y enfrentar
                        emergencias que pudieran presentarse en el inmueble de referencia y tiene:
                        <br>
                        La responsabilidad de desarrollar y dirigir las acciones de Protección Civil, en la elaboración,
                        implementación, coordinación y operación del Programa Interno y sus correspondientes
                        subprogramas de prevención, auxilio y recuperación con el objeto de prevenir o mitigar los daños
                        que puedan ocasionar los siniestros en su personal, o público asistente, patrimonio y/o entorno
                        dentro de sus instalaciones.
                        <br> <br>
                        La Unidad Interna de Protección Civil queda integrada por las siguientes personas:
                    </h5>
                        <br>
                    <div v-if="proyecto.ID_TIPO_ACTA_CONSTITUTIVA == '1' || proyecto.ID_TIPO_ACTA_CONSTITUTIVA == 1">
                        <div class="col-4">
                                <label for="exampleInputEmail1">Responsable del Inmueble,el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.RESPONSABLE">
                        </div>
                        <div class="col-4">
                                <label for="exampleInputEmail1">Suplente del Responsable del Inmueble,el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.R_SUPLENTE">
                        </div>
                        <div class="col-4">
                                <label for="exampleInputEmail1">Coordinador Operativo,el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.COORDINADOR">
                        </div>
                        <div class="col-4">
                                <label for="exampleInputEmail1">Suplente del Coordinador Operativo,el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.C_SUPLENTE">
                        </div>
                        <div class="col-4">
                                <label for="exampleInputEmail1">Jefe de Edificio (cuando aplique),el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.JEFE_EDIFICIO">
                        </div>
                        <div class="col-4">
                                <label for="exampleInputEmail1">Suplente del Jefe de Edificio (cuando aplique),el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.J_E_SUPLENTE">
                        </div>
                        <div class="col-4">
                                <label for="exampleInputEmail1">Jefe de Piso (cuando aplique),el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.JEFE_PISO">
                        </div>
                        <div class="col-4">
                                <label for="exampleInputEmail1">Suplente del Jefe de Piso (cuando aplique),el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.J_P_SUPLENTE">
                        </div>
                        <div class="col-4">
                                <label> Jefe de la Brigada de Primeros Auxilios,el <Cmd></Cmd></label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.JEFE_AUXILIOS">
                        </div>
                        <div class="col-4">
                                <label> Suplente del Jefe de Brigada de Primeros Auxilios,el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.J_A_SUPLENTE">
                        </div>
                        <div class="col-4">
                                <label> Jefe de la Brigada de Prevención de Incendios, el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.JEFE_PREVENCION">
                        </div>
                        <div class="col-4">
                                <label> Suplente del Jefe de la Brigada Prevención de Incendios,el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.PREVENCION_SUPLENTE">
                        </div>
                        <div class="col-4">
                                <label> Jefe de la Brigada de Evacuación,el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.JEFE_EVACUACION">
                        </div>
                        <div class="col-4">
                                <label> Suplente del Jefe de la Brigada de Evacuación,el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.EVACUACION_SUPLENTE">
                        </div>
                        <div class="col-4">
                                <label> Jefe de la Brigada de Búsqueda y Rescate,el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.JEFE_BUSQUEDA">
                        </div>
                        <div class="col-4">
                                <label> Suplente del Jefe de la Brigada de Búsqueda y Rescate, el C.</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.J_B_SUPLENTE">
                        </div>
                    </div>
                    <div v-if="proyecto.ID_TIPO_ACTA_CONSTITUTIVA == '2' || proyecto.ID_TIPO_ACTA_CONSTITUTIVA == 2">
                        <div class="col-4">
                                <label for="exampleInputEmail1">Responsable del Inmueble,el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.RESPONSABLE">
                        </div>
                        <div class="col-4">
                                <label for="exampleInputEmail1">Suplente del Responsable del Inmueble,el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.R_SUPLENTE">
                        </div>
                        <div class="col-4">
                                <label for="exampleInputEmail1">Coordinador Operativo,el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.COORDINADOR">
                        </div>
                        <div class="col-4">
                                <label for="exampleInputEmail1">Suplente del Coordinador Operativo,el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.C_SUPLENTE">
                        </div>
                        <div class="col-4">
                                <label for="exampleInputEmail1">Jefe de Piso (cuando aplique),el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.JEFE_PISO">
                        </div>
                        <div class="col-4">
                                <label for="exampleInputEmail1">Suplente del Jefe de Piso (cuando aplique),el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.J_P_SUPLENTE">
                        </div>
                        <div class="col-4">
                                <label> Jefe de la Brigada Multifuncional, el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.JEFE_MULTI">
                        </div>
                        <div class="col-4">
                                <label> Suplente del Jefe de Brigada Multifuncional, el C</label>
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control" v-model="acta.J_M_SUPLENTE">
                        </div>
                    </div>
                    <br>
                    <h5 style="text-align: justify;">
                        De conformidad con los preceptos legales aplicables, el desempeño de estas comisiones no significa
                        nuevo nombramiento o cambio de las condiciones de la relación laboral con el organismo, sin
                        remuneración alguna. 
                        <br> <br>
                        La Unidad Interna de Protección Civil tendrá las atribuciones y funciones que se dictan en el
                        contexto del presente documento.
                        <br><br>
                        Leída la presente acta firman los que en ella intervienen de conformidad para los fines y efectos
                        legales que haya lugar, en la ciudad de {{cliente.CIUDAD}} siendo las {{hora}}
                        horas del día {{dia}} del mes de {{mes}} de {{year}}.
                    </h5>
                </form>
                <br>
                <!-- buttton de guaradado alineado a la derecha de color verde -->
                <div class="col-12" style="text-align: end;">
                    <button class="btn btn-success"  @click="guardarActa()">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>
