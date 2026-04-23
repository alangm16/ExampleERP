<script>
	var global_token = '<?= $token ?>';
	var global_public_repo = '<?= $global_public_repo ?>';
</script>
<style>
	body{
	background-color: <?php echo $SECCIONES["LIBRERIA"]["fondo-color"][0]; ?>;
	/*background-color: #AEAEAE;*/
	background-size: 100%;
	margin:0;
	padding:0;
	}
	.txt-color *{
		color: <?php echo $SECCIONES["LIBRERIA"]["color-txt"][0]; ?>!important;
	}
</style>

<div class="ht__bradcaump__area bg-image--5" >
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="bradcaump__inner text-center">
						<h2 class="bradcaump-title"> <?php echo $SECCIONES["LIBRERIA"]["principal-titulo"][0]; ?></h2>
					</div>
				</div>
			</div>
		</div>
</div>

<div class="page-shop-sidebar left--sidebar section-padding--lg" id="vue-content1" >
	<div  class="container-fluid">
		<div class="row">
			<!--Editoriales-->
			<div class="col-lg-3 col-12 order-2 order-lg-1 md-mt-15 sm-mt-15 txt-color">
				<div class="wn__sidebar">
					<aside class="widget search_widget">
						<h3 class="widget-title">BUSCAR</h3>

						<div class="header-search f-right d-none d-xl-block">
							<form class="header-search-form" action="tienda" method="get">
								<input type="text" placeholder="Buscar" v-model="busqueda" @input="filtrar_productos()">
								<button>
									<i class="fa-solid fa-magnifying-glass"></i>
								</button>
							</form>
						</div>

						<form>
							<div class="form-input">
								<input type="text" placeholder="Buscar" v-model="busqueda" @input="mover_pagina(1)">
								<button>
										<i class="fa fa-search"></i>		
								</button>
							</div>
						</form>
					</aside>
				</div>
				
				<div class="shop__sidebar">
					<aside class="wedget__categories poroduct--cat">
						<h3 class="wedget__title">Categorías</h3>
						<ul>
							<li v-for="categoria in categorias">
								<a :style="'cursor: pointer; color: ' + categoria.COLOR + ' !important;'" @click="asignar_categoria(categoria.CLAVE_INTERNA_CATEGORIA)">
									{{categoria.NOMBRE_LARGO_CATEGORIA}}
								</a>
							</li>
						</ul>
					</aside>
					<a v-if="this.categoria_actual != ''" :style="'cursor: pointer; color: black' + ' !important;'" @click="asignar_categoria('')" > Limpiar Filtro</a>
				</div>

			</div>
			<!--Libros-->
			<div class="col-lg-9 col-12 order-1 order-lg-2">

				<div class="row txt-color">
					<div class="col-lg-12">
						<div class="shop__list__wrapper d-flex flex-wrap flex-md-nowrap justify-content-between">
							<p>Mostrando: {{this.resultados_pagina_bot}} a {{this.resultados_pagina_top}} de {{this.total_registros}}</p>
							<p>Página {{this.pagina}} de {{this.total_de_paginas}}</p>
						</div>
					</div>
				</div>

				<div class="row" v-if="total_registros != 0">
					<div class="col-12 d-flex align-items-end justify-content-center flex-wrap" style="column-gap: 20px;">
						<nav aria-label="Page navigation">
							<ul class="pagination mt-3">
								<li class="page-item" :class="(pagina == 1) ? 'disabled' : ''">
									<a class="page-link" @click="mover_pagina(1)" style="cursor: pointer;">
										<i class="fa fa-angle-double-left"></i>
									</a>
								</li>
								<li class="page-item" :class="(pagina == 1) ? 'disabled' : ''">
									<a class="page-link" @click="mover_pagina(pagina - 1)" style="cursor: pointer;">
										<i class="fa fa-angle-left"></i>
									</a>
								</li>
								<li class="page-item active">
									<a class="page-link">{{ pagina }}</a>
								</li>
								<li class="page-item" :class="(pagina == total_de_paginas) ? 'disabled' : ''">
									<a class="page-link" @click="mover_pagina(pagina + 1)" style="cursor: pointer;">
										<i class="fa fa-angle-right"></i>
									</a>
								</li>
								<li class="page-item" :class="(pagina == total_de_paginas) ? 'disabled' : ''">
									<a class="page-link" @click="mover_pagina(total_de_paginas)" style="cursor: pointer;">
										<i class="fa fa-angle-double-right"></i>
									</a>
								</li>
							</ul>
						</nav>
					</div>
				</div>
				<div class="row" v-else>
					<div class="text-center pt-15" style="padding-top: 50px;" v-else>
						<h1 class="h2 font-weight-bolder text-dark mb-6">¡Agrega algunos productos al carrito primero!</h1>
						<div class="h4 text-dark-50 font-weight-normal">Aún nada por aquí, visita la <a href="./tienda" style="text-decoration: underline;">tienda</a></div>
					</div>
				</div>

				<div class="tab__container">
											
					<div class="shop-grid tab-pane fade show active" id="nav-grid" role="tabpanel">
						<div class="row" v-if="books.length > 0">
							<div class="product product__style--3 col-lg-3 col-md-3 col-sm-6 col-12" v-for="book in books">
								<div class="div_books_display txt-color">
									<a :href="'<?php echo $ref_rel; ?>producto/' + book.ID">
										<img v-if="book.IMAGEN" :src="'<?php echo str_replace('/public', '/nodum/inventario-productos/', $global_public_repo); ?>' + book.IMAGEN" alt="product image" class="image_books_display">
										<img v-else src="<?php echo $ref_rel; ?>assets/images/no-image-available.png" alt="product image" class="image_books_display">
									</a>
								</div>
								<div class="text-center">
									<a  class="btn btn-secundary" @click="agregar_carrito({ID_PRODUCTO: book.ID, NOMBRE_PRODUCTO: book.NOMBRE_PRODUCTO, CANTIDAD: 1, SKU: book.SKU, IMAGEN: book.IMAGEN})">+ Agregar</a>
								</div>
								<div class="data_books_display txt-color">
									<a :href="'<?php echo $ref_rel; ?>producto/' + book.ID" style="font-weight: 700;font-size: 18px;line-height: 1.35;">{{book.NOMBRE_PRODUCTO}}</a>
								</div>
								<div class="container">
									<ul class="prize d-flex justify-content-center">
										<li class="lods-of-emone" style="font-size: 2rem;">${{book.PRECIO_FINAL}}</li>											
									</ul>
								</div>
							</div>
						</div>
						<div class="row" v-else>
							<div class="text-center pt-15" style="padding-top: 50px;">
								<h1 class="h2 font-weight-bolder text-dark mb-6">¡No hay productos!</h1>
								<div class="h4 text-dark-50 font-weight-normal">No se encontraron productos con los filtros seleccionados.</div>
							</div>
						</div>	
					</div>
					
				</div>

				<div class="row" v-if="total_registros != 0">
					<div class="col-12 d-flex align-items-end justify-content-center flex-wrap" style="column-gap: 20px;">
						<nav aria-label="Page navigation">
							<ul class="pagination mt-3">
								<li class="page-item" :class="(pagina == 1) ? 'disabled' : ''">
									<a class="page-link" @click="mover_pagina(1)" style="cursor: pointer;">
										<i class="fa fa-angle-double-left"></i>
									</a>
								</li>
								<li class="page-item" :class="(pagina == 1) ? 'disabled' : ''">
									<a class="page-link" @click="mover_pagina(pagina - 1)" style="cursor: pointer;">
										<i class="fa fa-angle-left"></i>
									</a>
								</li>
								<li class="page-item active">
									<a class="page-link">{{ pagina }}</a>
								</li>
								<li class="page-item" :class="(pagina == total_de_paginas) ? 'disabled' : ''">
									<a class="page-link" @click="mover_pagina(pagina + 1)" style="cursor: pointer;">
										<i class="fa fa-angle-right"></i>
									</a>
								</li>
								<li class="page-item" :class="(pagina == total_de_paginas) ? 'disabled' : ''">
									<a class="page-link" @click="mover_pagina(total_de_paginas)" style="cursor: pointer;">
										<i class="fa fa-angle-double-right"></i>
									</a>
								</li>
							</ul>
						</nav>
					</div>
				</div>
				
			</div>
			
		</div>

	</div>

</div>