
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title>Shopping Cart | Books Library eCommerce Store</title>
	<meta name="description" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- Favicons -->
	<link rel="shortcut icon" href="images/favicon.ico">
	<link rel="apple-touch-icon" href="images/icon.png">

	<!-- Google font (font-family: 'Roboto', sans-serif; Poppins ; Satisfy) -->
	<link href="../../css.css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
	<link href="../../css-1.css?family=Poppins:300,300i,400,400i,500,600,600i,700,700i,800" rel="stylesheet">
	<link href="../../css-2.css?family=Roboto:100,300,400,500,700,900" rel="stylesheet">

	<!-- Stylesheets -->
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/plugins.css">
	<link rel="stylesheet" href="style.css">

	<!-- Cusom css -->
	<link rel="stylesheet" href="css/custom.css">

	<!-- Modernizer js -->
	<script src="js/vendor/modernizr-3.5.0.min.js"></script>
</head>

<body>
	<!--[if lte IE 9]>
		<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
	<![endif]-->

	<!-- Main wrapper -->
	<div class="wrapper" id="wrapper">

		<!-- Header -->
		
		<!-- //Header -->
		<!-- Start Search Popup -->
		<div class="box-search-content search_active block-bg close__top">
			<form id="search_mini_form" class="minisearch" action="#">
				<div class="field__search">
					<input type="text" placeholder="Search entire store here...">
					<div class="action">
						<a href="#"><i class="zmdi zmdi-search"></i></a>
					</div>
				</div>
			</form>
			<div class="close__wrap">
				<span>close</span>
			</div>
		</div>
		<!-- End Search Popup -->
		<!-- Start Bradcaump area -->
		<div class="ht__bradcaump__area bg-image--3">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="bradcaump__inner text-center">
							<h2 class="bradcaump-title">Carrito de compra</h2>
							<nav class="bradcaump-content">
								<a class="breadcrumb_item" href="./inicio">Inicio</a>
								<span class="brd-separetor">/</span>
								<span class="breadcrumb_item active">Carrito</span>
							</nav>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- End Bradcaump area -->
		<!-- cart-main-area start -->
		<div class="cart-main-area section-padding--lg bg--white" id="vue-carrito" >
			<div class="container">
				<div class="row">
					<div class="col-md-12 col-sm-12 ol-lg-12">
  
						<form action="#">
							<div class="table-content wnro__table table-responsive">
								<table>
									<thead>
										<tr class="title-top">
											<th class="product-thumbnail">Imagen</th>
											<th class="product-name">Producto</th>
											<th class="product-price">Precio</th>
											<th class="product-quantity">Cantidad</th>
											<th class="product-subtotal">Total</th>
											<th class="product-remove">Remover</th>
										</tr>
									</thead>
									<tbody> 
										<tr  v-for="producto in carrito" :key="producto.ID">
											<td class="product-thumbnail"><a :href="'./producto/'+ producto.PERMALINK"><img :src="getRutaImagen(producto)" alt="product img"></a></td>
											<td class="product-name"><a :href="'./producto/'+ producto.PERMALINK">{{producto.NOMBRE}}</a></td>
											<td class="product-price"><span class="amount">${{producto.PRECIO}}</span></td>
											<td class="product-quantity"><input onkeypress="if(event.keyCode == 13){event.preventDefault()}" v-model="producto.CANTIDAD"  type="number" min=1 title=producto.EXISTENCIAS @click="validarCantidad(producto)" v-on="guardarCarrito()">
											<td class="product-subtotal">{{carritoProductoTotal(producto) | divisa}}</td>
											<td class="product-remove"><button class="b" @click="removeFromCarrito(producto)"><i class="zmdi zmdi-delete"></i>
											</td>	
										</tr>
										
									</tbody>
								</table>
							</div>
						</form>
						
						<div class="cartbox__btn">
							<ul class="cart__btn__list d-flex flex-wrap flex-md-nowrap flex-lg-nowrap justify-content-between">
								<li><a href="<?php echo $ref_rel; ?>checkout">Continuar</a></li>
							</ul>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6 offset-lg-6">
						<div class="cartbox__total__area">
							<div class="cartbox-total d-flex justify-content-between">
								<ul class="cart__total__list">
									<li>Carrito total</li>
									<li>Subtotal</li>
								</ul>
								<ul class="cart__total__tk">
									<li>{{carritoTotal() | divisa}}</li>
									<li>{{carritoTotal() | divisa}}</li>
								</ul>
							</div>
							<div class="cart__total__amount">
								<span>Gran total</span>
								<span>{{carritoTotal() | divisa}}</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- cart-main-area end -->
	</div>
	<!-- //Main wrapper -->

	<!-- JS Files -->
	<script src="js/vendor/jquery-3.2.1.min.js"></script>
	<script src="js/popper.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/plugins.js"></script>
	<script src="js/active.js"></script>
	<script src="<?=$ref_rel?>modules/carrito-lateral.js"></script>


</body>
</htnl>


