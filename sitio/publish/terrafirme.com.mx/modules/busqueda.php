<!-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDA_Xd44fbrNYqwK_if1bJinNpEEM71Zec&callback=initAutocomplete&libraries=places&v=weekly" defer></script> -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDA_Xd44fbrNYqwK_if1bJinNpEEM71Zec&libraries=places&v=weekly"></script>

<?php
if ($_REQUEST["lat"] == "") {
	$_REQUEST["lat"] = 0;
}
if ($_REQUEST["lng"] == "") {
	$_REQUEST["lng"] = 0;
}
?>
<script>
	const global_public_repo = '<?php echo $global_public_repo; ?>';
	const global_token = '<?= $token; ?>';
	var global_request_map = {
		lat: `<?= @$_REQUEST['lat']; ?>`,
		lng: `<?= @$_REQUEST['lng']; ?>`,
		cat: `<?= @$_REQUEST['cat']; ?>`,
		tip: `<?= @$_REQUEST['tip']; ?>`,
		min: `<?= @$_REQUEST['min']; ?>`,
		max: `<?= @$_REQUEST['max']; ?>`,
		dir: `<?= @$_REQUEST['dir']; ?>`,
	};
</script>
<style type="text/css">
	#wrapper {
		height: 100%;
		margin: 0;
		padding: 0;
	}
</style>

<div id="vue-content">
	<section class="search margin-bottom-50">
		<div class="container">
			<div class="row">
				<div class="col-md-12">

					<!-- Title -->
					<h3 class="search-title">Encuentra tu espacio</h3>

					<!-- Form -->
					<div class="main-search-box no-shadow">


						<!-- Row With Forms -->
						<div class="row with-forms">

							<!-- Main Search Input -->
							<div class="col-md-12">
								<div class="main-search-input">
									<input v-model.trim="filters.address" @keyup.Enter="obtenerPropiedades" type="text" class="controls" id="pac-input" placeholder="Escribe la Colonia (Ej: Juriquilla, Zibatá, Altozano...)" value="" />
								</div>
							</div>

						</div>
						<!-- Row With Forms / End -->

						<!-- Row With Forms -->
						<div class="row with-forms">

							<!-- Categorias -->
							<div class="col-md-3">
								<label class="m-1">Categoría</label>
								<select v-model="filters.categoria" data-placeholder="Categorías" class="chosen-select-no-single" id="selectCategoria">
									<option v-for="categoria in categorias" :value="categoria.value">{{categoria.text}}</option>
								</select>
							</div>

							<!-- Tipos -->
							<div class="col-md-3">
								<label class="m-1">Tipo</label>
								<select v-model="filters.tipo" data-placeholder="Tipo" class="chosen-select-no-single" id="selectTipo">
									<option v-for="tipo in tipos" :value="tipo.value">{{tipo.text}}</option>
								</select>
							</div>

							<div class="col-md-3">
								<label class="m-1">Precio minimo</label>
								<div class="select-input">
								<!-- v-model="filters.precio_min" -->
									<input type="text" id="minPrecio" placeholder="Precio minimo" data-unit="MXN">
								</div>
							</div> 

							<div class="col-md-3">
								<label class="m-1">Precio máximo</label>
								<div class="select-input">
								<!-- v-model="filters.precio_max" -->
									<input  type="text" id="maxPrecio" placeholder="Precio máximo" data-unit="MXN">
								</div>
							</div>

						</div>
						<!-- Row With Forms / End -->

						<div class="row" style="margin-top:20px;">
							<div class="col-md-12" style="display: flex; justify-content:flex-end;">
								<button  @click="obtenerPropiedades(data_map.lat, data_map.lng)" class="button" id="results">Buscar</button>
							</div>
						</div>
					</div>
					<!-- Box / End -->
				</div>
			</div>

		</div>
		
	</section>
	<div class="container">

		<div class="col-md-12" v-if="!loading">
				<div style="justify-content: center;display: flex;
					align-items: center;margin-bottom: 50px;">
			<button @click="OrdenMayor('mayor')" class="button">Menor a mayor</button>
			<button @click="OrdenMayor('menor')" class="button">Mayor a menor</button>
				</div>
		<!-- Propiedades -->
		<div class="row" style="margin-bottom: 40px;">
			<div v-if="propiedades.length === 0 && loading" class="col-md-12" style="display: flex; justify-content:center;">
				<div class="lds-ellipsis">
					<div></div>
					<div></div>
					<div></div>
					<div></div>
				</div>
			</div>
			<div class="col-md-12" v-if="!loading && propiedades.length === 0">
				<div class="notification warning closeable">
					<p>No hay propiedades que coincidan con tu búsqueda</</p>
				</div>
			</div>
				<div class="listings-container grid-layout-three" id="contenedor-propiedades">
					<div class="carousel-2">
						<!-- Item -->
						<div class="listing-item animate__animated animate__fadeIn" v-for="propiedad in propiedades_vistas">
							<a style="min-height:215px;" target="_blank" :href="`./propiedad/${propiedad.PERMALINK}`" class="listing-img-container">

								<div class="listing-badges">
									<span class="categoria">{{propiedad.CATEGORIA}}</span>
									<span class="like-icon with-tip" @click="btn_add_favoritos(propiedad.ID)" :id="'liked_'+propiedad.ID"  data-tip-content="Agregar a favoritos"></span>
								</div>

								<div class="listing-img-content">
									<span class="listing-price">${{`${propiedad.PRECIO}`}}</span>
									<br><br>
									<span class="listing-price property-name">
										{{propiedad.NOMBRE}}
									</span>
								</div>

								<div class="listing-img-content-2 row text-center" style="display: flex; justify-content:end;">
									<div v-if="propiedad.AREA !== ''" class="col-md-4" style="border-right: 1px solid white;">{{propiedad.AREA}} m<sup>2</sup> </div>
									<div v-if="propiedad.DORM !== ''" class="col-md-4" style="border-right: 1px solid white;">{{propiedad.DORM}} dorm.</div>
									<div v-if="propiedad.BANIOS !== ''" class="col-md-4">{{propiedad.BANIOS}} {{propiedad.BANIOS > 1 ? 'baños' : 'baño'}} </div>
								</div>

								<div class="listing-carousel">
									<div>
										<img style="object-fit:cover;" :src="`<?= $global_public_repo ?>/${propiedad.IMAGEN}`">
									</div>
									<div v-for="foto in propiedad.FOTOS">
										<img style="object-fit:cover;" :src="`<?= $global_public_repo ?>/foto_producto/${foto}`">
									</div>
									
								</div>

							</a>
						</div>
						<!-- End item -->
					</div>

				</div>
			</div>
			<div class="col-md-12" v-if="!loading">
				<div class="clearfix"></div>
				<!-- Pagination -->
				<div class="pagination-container margin-top-20" style="display:flex;justify-content:center;">
					<nav class="pagination">
						<ul>
							<li><a href="#results" @click="page = 1" :class="{'current-page': parseInt(page) === 1}">1</a></li>
							<li v-if="page > 3" class="blank">...</li>
							<li>
								<a href="#results" :class="{'current-page': parseInt(page) === 2}" v-if="pages.length > 1" @click="(page < 3) ? page = 2 : page = page - 1">{{(page < 3) ? 2 : (page - 1)}}</a>
							</li>
							<li>
								<a href="#results" :class="{'current-page': parseInt(page) > 2}" v-if="pages.length > 2" @click="(page < 3) ? page = 3 : page = page ">{{(page < 3) ? 3 : page}}</a>
							</li>
							<li>
								<a href="#results" v-if="pages.length > 3 && page < pages.length" @click="(page < 4 && page < pages.length) ? page = 4 : page = page + 1">{{(page < 4 && page < pages.length) ? 4 : (page + 1)}}</a>
							</li>
							<li v-if="pages.length > 4 && (pages.length) > (parseInt(page) + 2)" class="blank">...</li>
							<li>
								<a href="#results" :class="{'current-page': page === pages.length}" @click="page = pages.length" v-if="pages.length > 4 && (pages.length) > (parseInt(page) + 1)">{{pages.length}}</a>
							</li>
						</ul>
					</nav>
				</div>
				<!-- Pagination / End -->
			</div>
			<div class="col-md-12" style="margin-top: 60px;">
				<div class="contact text-center section-contact">
					<!-- <img src="./assets/images/terrafirme/logo-llave.png" width="30px"> -->
					<h2>¿No encontraste la propiedad que buscabas?</h2>
					<p>Déjanos tu correo y te avisaremos en cuanto ingrese una propiedad similar a la que buscaste. </p>
					<div class="main-search-input larger-input">
						<input v-model="email_contacto" type="email" name="email" id="email_user" placeholder="Ingresa tu correo electronico" required="required" class="error">
						<button @click="sendMail()" class="button" id="btnEmail">Crear alerta</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Mapa -->
		<!-- <div class="row">
			<div id="map-container">
				<div id="map" data-map-scroll="true"></div>
			</div>
		</div> -->

	</div>
</div>