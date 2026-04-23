<style>
 @media screen and (max-width: 895px){
  .tbody-container table tbody td:nth-child(5) div {
    display: flex;
    flex-direction: column; 
    gap: 5px;
    font-size: 8px; 
  }
}

@media screen and (max-width: 767px) {
  
  .table-container table.table-head-custom thead th:nth-child(2),
  .table-container table.table-head-custom thead th:nth-child(3),
  .tbody-container table tbody td:nth-child(2),
  .tbody-container table tbody td:nth-child(3) {
    display: none;
  }

  .table-container table.table-head-custom thead th:nth-child(4),
  .tbody-container table tbody td:nth-child(4) {
    display: table-cell;
  }

  .table-container table.table-head-custom thead th:nth-child(1),
  .tbody-container table tbody td:nth-child(1) {
    width: 40%; 
  }

  .table-container table.table-head-custom thead th:nth-child(4),
  .tbody-container table tbody td:nth-child(4) {
    width: 28%; 
  }

  .table-container table.table-head-custom thead th:nth-child(5),
  .tbody-container table tbody td:nth-child(5) {
    width: 32%; 
  }

  .table-container table,
  .tbody-container table {
    width: 100%;
    table-layout: fixed;
  }

  .tbody-container table td {
    word-wrap: break-word;
  }

  .tbody-container table tbody td:nth-child(5) div {
    display: flex;
    flex-direction: column; 
    gap: 5px;
  }

  .tbody-container table tbody td:nth-child(5) button {
    width: 100%;
    box-sizing: border-box;
  }

  .table-container table,
  .table-container table th,
  .table-container table th *,
  .tbody-container table,
  .tbody-container table td,
  .tbody-container table td * {
    font-size: 8px !important;
  }
}
.main-articulos > div {
  max-height: 80vh;
  overflow-y: scroll;
   scrollbar-width: none;
   -ms-overflow-style: none;
  
  padding-bottom: 100px;
}
.main-articulos > div::-webkit-scrollbar {
  display: none;              
}

.titulo-inicio {
  display: flex;
  align-items: center;
  gap: 6px;
  padding-left: 20px;
  margin-top: 20px;
}

.titulo-inicio svg {
  width: 28px;
  height: 28px;
  margin: 0;
  padding: 0;
  display: block;
  transform: translateY(10px); 
}

.titulo-inicio svg * {
  stroke: #363636;
  fill: none;
}

.dark .titulo-inicio svg * {
  stroke: #f2efe6;
  fill: none;
}

.titulo-inicio h1 {
  margin: 0;
  padding: 0;
}

</style>

<main>
  <div class="todo">
    <div class="perfil-titulo" style="z-index: 2;">
      <div class="titulo-inicio">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash">
          <path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" x2="10" y1="11" y2="17"></line><line x1="14" x2="14" y1="11" y2="17"></line>
        </svg>
        <h1>Eliminados<span>.</span></h1>
      </div>
      <div class="perfil-separador"></div>
    </div>
    <?php include_once $ref_rel . "menu-lateral.php"; ?>

    <section class="main-articulos" id="appEliminados" stlye="">
      <div>
        <div>
          <div class="dt-container">
            <div @click="volver" class="tc-title">Bloguis eliminados</div>
            <p class="texto1">Bloguis eliminados en los últimos 30 días</p>
            
            <div class="table-container">
                <table v-if="articulosEliminados.length > 0" id="datatable" class="table-head-custom">
                    <thead>
                    <tr>
                        <th>Titulo</th>
                        <th>Categoria</th>
                        <th>Lecturas</th>
                        <th>Fecha de eliminación</th>
                        <th class="acciones">Acciones</th>
                    </tr>
                    </thead>
                </table>

                <div class="tbody-container">
                        <table id="datatable">
                            <tbody>
                                <tr v-for="articulo in articulosEliminados" :key="articulo.id">
                                <td @click="redirect(articulo)" style="cursor:pointer;">{{ articulo.titulo }}</td>
                                <td>{{ articulo.categoria }}</td>
                                <td>{{ articulo.lecturas }}</td>
                                <td>{{ articulo.fecha_eliminacion }}</td>
                                <td>
                                    <div style="display: flex; gap: 5px; justify-content: left;">
                                    <button class="btn-restaurar" @click="restaurarArticulo(articulo)">Restaurar</button>
                                    <button class="btn-eliminar" @click="eliminarDefinitivo(articulo.id)">Eliminar</button>
                                    </div>
                                </td>
                                </tr>

                                <tr v-if="articulosEliminados.length === 0">
                                    <td colspan="5" style="text-align: center; padding: 1rem;">
                                        No hay artículos eliminados.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            <button class="btn-restaurar" @click="vaciar">Vaciar Papelera</button>
          </div>
        </div>
      </div>
    </section>
  </div>
</main>
