<style>
	.shape {
		display: none;
	}
	.cta-section .pattern-layer .pattern-3 {
		top: -1px;
	}
</style>

<section class="cta-section bg-color-2">
	<div class="pattern-layer">
		<div class="pattern-1" style="background-image: url(assets/images/shape/shape-10.png);"></div>
		<div class="pattern-2" style="background-image: url(assets/images/shape/shape-2.png);"></div>
		<div class="pattern-3" style="background-image: url(assets/images/shape/shape-33.png);"></div>
		<div class="pattern-4" style="background-image: url(assets/images/shape/shape-34.png);"></div>
	</div>
	<div class="auto-container">
		<div class="row align-items-center clearfix">
			<div class="col-lg-6 col-md-12 col-sm-12 image-column">
				<figure class="image-box wow slideInLeft animated" data-wow-delay="00ms" data-wow-duration="1500m clearfix"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-beneficios"][0]; ?>" alt=""></figure>
			</div>
			<div class="col-lg-6 col-md-12 col-sm-12 content-column">
				<div class="content_block_3">
					<div class="content-box">
						<div class="sec-title light">
							<h2 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo-beneficios"][0]; ?></h2>
						</div>
						<div class="text">
							<p><?php echo $SECCIONES["CLIENTES"]["Texto-beneficios"][0]; ?></p>
						</div>
						<ul class="list clearfix">
							<li><?php echo $SECCIONES["CLIENTES"]["Item1-beneficios"][0]; ?></li>
							<li><?php echo $SECCIONES["CLIENTES"]["Item2-beneficios"][0]; ?></li>
							<li><?php echo $SECCIONES["CLIENTES"]["Item3-beneficios"][0]; ?></li>
						</ul>
						<div class="btn-box">
							<a href="<?php echo json_decode($SECCIONES["CLIENTES"]["Boton-beneficios"][0], true)["link"]; ?> " class="theme-btn btn-one"> <?php echo json_decode($SECCIONES["CLIENTES"]["Boton-beneficios"][0], true)["texto"]; ?></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- cta-section end -->
<!-- testimonial-section -->
<section class="testimonial-section alternat-2">
	<div class="auto-container">
		<div class="sec-title centred">
			<h2 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo-clientes"][0]; ?></h2>
		</div>
		<div class="two-column-carousel owl-carousel owl-theme owl-nav-none">
			<!-- Opinion 1 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente1"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p><?php echo $SECCIONES["CLIENTES"]["Texto-cliente1"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo-cliente1"][0]; ?></h5>
						<!--  <span class="designation">Designer</span>-->
					</div>
				</div>
			</div>
			<!-- Opinion 2 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente2"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p><?php echo $SECCIONES["CLIENTES"]["Texto-cliente2"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo-cliente2"][0]; ?></h5>
						<!--<span class="designation">Manager</span>-->
					</div>
				</div>
			</div>
			<!-- Opinion 3 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente3"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p><?php echo $SECCIONES["CLIENTES"]["Texto-cliente3"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo-cliente3"][0]; ?></h5>
						<!--<span class="designation">Designer</span>-->
					</div>
				</div>
			</div>
			<!-- Opinion 4 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente4"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p><?php echo $SECCIONES["CLIENTES"]["Texto-cliente4"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo-cliente4"][0]; ?></h5>
						<!--<span class="designation">Manager</span>-->
					</div>
				</div>
			</div>
			<!-- Opinion 5 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente5"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p><?php echo $SECCIONES["CLIENTES"]["Texto-cliente5"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo-cliente5"][0]; ?></h5>
						<!--<span class="designation">Manager</span>-->
					</div>
				</div>
			</div>
				<!-- Opinion 6 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente6"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p> <?php echo $SECCIONES["CLIENTES"]["Texto-cliente6"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo-cliente6"][0]; ?></h5>
						<!--<span class="designation">Manager</span>-->
					</div>
				</div>
			</div>

			<!-- Opinion 7 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente7"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p><?php echo $SECCIONES["CLIENTES"]["Texto-cliente7"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo-cliente7"][0]; ?></h5>
						<!--<span class="designation">Manager</span>-->
					</div>
				</div>
			</div>
			<!-- Opinion 8 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente8"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p><?php echo $SECCIONES["CLIENTES"]["Texto-cliente8"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo cliente8"][0]; ?></h5>
						<!--<span class="designation">Manager</span>-->
					</div>
				</div>
			</div>
			<!-- Opinion 9 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente9"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p><?php echo $SECCIONES["CLIENTES"]["Texto-cliente9"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo cliente9"][0]; ?></h5>
						<!--<span class="designation">Manager</span>-->
					</div>
				</div>
			</div>
			<!-- Opinion 10 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente10"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p><?php echo $SECCIONES["CLIENTES"]["Texto-cliente10"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo cliente10"][0]; ?></h5>
						<!--<span class="designation">Manager</span>-->
					</div>
				</div>
			</div>
			<!-- Opinion 11 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente11"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p><?php echo $SECCIONES["CLIENTES"]["Texto-cliente11"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo cliente11"][0]; ?></h5>
						<!--<span class="designation">Manager</span>-->
					</div>
				</div>
			</div>
			<!-- Opinion 12 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente12"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p><?php echo $SECCIONES["CLIENTES"]["Texto-cliente12"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo cliente12"][0]; ?></h5>
						<!--<span class="designation">Manager</span>-->
					</div>
				</div>
			</div>
			<!-- Opinion 13 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente13"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p><?php echo $SECCIONES["CLIENTES"]["Texto-cliente13"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo cliente13"][0]; ?></h5>
						<!--<span class="designation">Manager</span>-->
					</div>
				</div>
			</div>
			<!-- Opinion 14 -->
			<div class="testimonial-block-one">
				<div class="inner-box">
					<figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["CLIENTES"]["Imagen-cliente14"][0]; ?>" alt=""></figure>
					<div class="inner">
						<ul class="rating clearfix">
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
							<li><i class="fas fa-star"></i></li>
						</ul>
						<p><?php echo $SECCIONES["CLIENTES"]["Texto-cliente14"][0]; ?></p>
						<h5 class="mondepool-title"><?php echo $SECCIONES["CLIENTES"]["Titulo cliente14"][0]; ?></h5>
						<!--<span class="designation">Manager</span>-->
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- testimonial-section end -->