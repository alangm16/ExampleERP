<div id="vue-content">
<section id="galeria">
  <div class="page-wrapper">

    <section class="page-title" style="background-image:url('<?php echo $ref_rel; ?>assets/images/background/32.jpg');">
		<div class="auto-container">
			<div class="content">
				<h2>Galería</h2>
				<div class="text">Explora nuestra galería y descubre el ambiente creativo de nuestro coworking. </br> Inspírate con cada rincón diseñado para potenciar tu productividad.</div>
				<ul class="page-breadcrumb">
					<li><a href="<?php echo $ref_rel; ?>inicio">Inicio</a></li>
					<li>Galería</li>
				</ul>
			</div>
		</div>
    </section>
	<!-- Sec Title -->
	<div class="sec-title-two">
		<div class="image-layer" style="background-color: black;"></div>
		<div class="auto-container">
			<div class="title-inner">
				<div class="title">Revisa nuestra</div>
				<h2>galería.</h2>
			</div>
		</div>
	</div>
	
	<!-- Gallery Section -->
	<section class="gallery-section">
	
		<!-- Outer Container -->
		<div class="outer-container">
			
			<!--Isotope Galery-->
            <div class="sortable-masonry">
                
                <!--Filter-->
                <div class="filters clearfix">                	
                	<ul class="filter-tabs filter-btns text-center clearfix">
                        <li class="active filter" data-role="button" data-filter=".all">Espacios krow</li>
						<!--<li class="filter" data-role="button" data-filter=".design">Home Design</li>
						<li class="filter" data-role="button" data-filter=".building">buildings </li>
						<li class="filter" data-role="button" data-filter=".office">office interiors</li>
						<li class="filter" data-role="button" data-filter=".decorations">decorations</li> -->
                    </ul>                    
                </div>
                
                <div class="auto-container">
                	<div class="row">					
                        <div class="col-lg-4 col-md-4" v-for="foto in galeria">
                            <div class="inner-box">
                                <figure class="image-box"><img :src="repo +'/public/foto_producto/'+ foto.IMAGEN" alt=""></figure>                                                      
                            </div>
                        </div>				
				    </div>
                </div>
				
			</div>
		
		</div>
	</section>
	<!-- End Gallery Section -->
  </div>
</section>
</div>