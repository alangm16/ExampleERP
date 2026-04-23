<?php
$token="8878cbce19174eec416685e1fbb147cb";
//$permalink = @$_REQUEST["permalink"];
$id_articulo = $_REQUEST["id"];
$actual_link = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$whatsapp_link = urlencode($actual_link);
?>

<script>
	<?php
	echo "var id_articulo = '" . $id_articulo . "'; ";
	?>
</script>
	<!-- Document Wrapper
		============================================= -->
		<div id="wrapper" class="clearfix">
		<!-- Page Title
			============================================= -->
			<section id="page-title">
				<div class="container clearfix">
					<h1><?=$ARTICULO->TITULO_ARTICULO?></h1>
				<!--<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="../inicio">Inicio</a></li>
					<li class="breadcrumb-item"><a href="../blog">Blog</a></li>
					<li class="breadcrumb-item active" aria-current="page"><?=$ARTICULO->TITULO_ARTICULO?></li>
				</ol>-->
			</div>
		</section><!-- #page-title end -->
		<!-- Content
			============================================= -->
			<section id="content">
				<div  class="content-wrap">
					<div class="container clearfix">

						<div class="single-post mb-0">
							<div class="entry clearfix">
									<!-- Entry Title
										============================================= -->
										<div class="entry-title">
											<h2><?=$ARTICULO->TITULO_ARTICULO?></h2>
										</div><!-- .entry-title end -->

									<!-- Entry Meta
										============================================= -->
										<div class="entry-meta">
											<ul>
												<li><i class="icon-calendar3"></i><?=$fecha_con_formato?></li>
												<li><a href="#"><i class="icon-user"></i><?=$ARTICULO->AUTOR_TITULO?> admin</a></li>
												<li><i class="icon-folder-open"></i><a href="#"><?=$ARTICULO->CATEGORIA?></a></li>
												<!--<li><a href="#"><i class="icon-comments"></i> 43 Comments</a></li>
													<li><a href="#"><i class="icon-camera-retro"></i></a></li>-->
												</ul>
											</div><!-- .entry-meta end -->
									<!-- Entry Image
										============================================= -->
										<div class="entry-image">
											<a href="#"><img class="text-center"id="img-articulo" src="<?=$global_public_repo.'/'.$ARTICULO->IMAGEN?>" alt="Blog Single"></a>
										</div><!-- .entry-image end -->
									<!-- Entry Content
										============================================= -->
										<div id="vue-content" class="entry-content mt-0">
											<?php
											//var_dump($SECCIONES_ARTICULO);
											if($SECCIONES_ARTICULO){
												for($i=0; $i < count($SECCIONES_ARTICULO); $i++){
													if($SECCIONES_ARTICULO[$i]->TIPO=="texto"){
														if ($i==0) {
															echo'<div class="row"> ';
															echo'<div class="col-md-12"> ';
															echo''.$SECCIONES_ARTICULO[$i]->VALUE.' ';
															echo'</div> ';
															echo'</div>';	
														} else {
															echo'<div class="row"> ';
															echo'<div class="col-md-12" style="margin-top:25px;"> ';
															echo''.$SECCIONES_ARTICULO[$i]->VALUE.'';
															echo'</div> ';
															echo'</div>';
														}
													} 
													else if ($SECCIONES_ARTICULO[$i]->TIPO=="imagen") {
														echo'<div class="row"> ';
														echo'	<div class="col-md-12 text-center"> ';
														//var_dump($SECCIONES_ARTICULO[$i]->VALUE);
														if (json_decode($SECCIONES_ARTICULO[$i]->VALUE)->link != ""){ 
															echo '<a href="'.json_decode($SECCIONES_ARTICULO[$i]->VALUE)->link.'" target="_blank">'; 
														}
														echo '		<figure>';
														echo '  		<img  alt="'.json_decode($SECCIONES_ARTICULO[$i]->VALUE)->alt.'" srcset="'.$global_public_repo.'/'.json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen.' 2000w';
														if (json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen_medium) {
															echo ', '.$global_public_repo.'/'.json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen_medium.' 1000w';
														}
														if (json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen_small) {
															echo ', '.$global_public_repo.'/'.json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen_small.' 300w';
														} 
														echo '"  sizes="(max-width: 400px) 300px, (max-width: 1200px) 1000px, 2000px" class="img-articulo">';
														echo '  		<figcaption>'.json_decode($SECCIONES_ARTICULO[$i]->VALUE)->texto.'</figcaption>';
														echo '		</figure>';
														if (json_decode($SECCIONES_ARTICULO[$i]->VALUE)->link != ""){ 
															echo '</a>'; 
														}
														echo '	</div> ';
														echo '</div>';
													}
													else if ($SECCIONES_ARTICULO[$i]->TIPO=="youtube") {
														echo'<div class="row"> ';
														echo'<div class="col-md-12"> ';
														if (getClientType() == "DESKTOP") {
															echo' <iframe width="100%" height="400" src="' . str_replace("/watch?v=","/embed/", $SECCIONES_ARTICULO[$i]->VALUE) . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> ';
														}
														else {
															echo' <iframe width="100%" height="auto" src="' . str_replace("/watch?v=","/embed/", $SECCIONES_ARTICULO[$i]->VALUE) . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> ';
														}
														
														echo'</div> ';
														echo'</div>';
													}
													else if ($SECCIONES_ARTICULO[$i]->TIPO=="anuncio") {
														$get_publicidad_poster = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=horizontal', false, $context);
														$poster_articulo = json_decode($get_publicidad_poster)->data;
														$get_publicidad_mobile = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=mobile', false, $context);
														$poster_mobile_articulo = json_decode($get_publicidad_mobile)->data;

														if($poster_articulo != null){
															echo '<aside class="widget add-widget text-center dead-300" id="publicidad-banner">';
															echo '	<div class="add-image" style="margin-top: 3em;margin-bottom: 1em">';
															echo '		<a href="" ng-click="redireccionar(\''. $poster_articulo->LINK .'\', \'' . $poster_articulo->ID . '\');">';
															echo '			<img src="'.$global_public_repo . '/' . $poster_articulo->IMAGEN .'" alt="" class="publicidad-movil" style="width: 104%;">';
															echo '		</a>';
															echo '	</div>';
															echo '</aside>';


															echo '<aside class="widget add-widget text-center publicidad-mobile">';
															echo '	<div class="add-image" style="margin-top: 3em;margin-bottom: 1em">';
															echo '		<a href="" ng-click="redireccionar(\''. $poster_mobile_articulo->LINK .'\', \'' . $poster_mobile_articulo->ID . '\');">';
															echo '			<img src="'.$global_public_repo . '/' . $poster_mobile_articulo->IMAGEN .'" alt="">';
															echo '		</a>';
															echo '	</div>';
															echo '</aside>';

														} else {
															echo'<aside class="widget add-widget text-center" id="publicidad-banner">	
															<div class="add-image" style="margin-top: 3em;margin-bottom: 3em">
															<a href="#"><img src="assets/images/add-image.jpg" alt="" style="width: 100%;max-height: 14em;max-width: 250em;height: 130px;"></a>
															</div>
															</aside>';	
														}
													}
												}
											}
											?>
											<!-- Post Single - Content End -->

										<!-- Tag Cloud
											============================================= -->
											<div class="tagcloud clearfix bottommargin">
												<a  v-for="e in etiquetas" href="#">{{e}}</a>
											</div><!-- .tagcloud end -->
											<div class="clear"></div>

										<!-- Post Single - Share
											============================================= -->
											<div class="si-share border-0 d-flex justify-content-between align-items-center">
												<span>Comparte:</span>
												<div>
													<a href="https://www.facebook.com/sharer.php?u=<?php echo urlencode('https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]); ?>" class="social-icon si-borderless si-facebook">
														<i class="icon-facebook"></i>
														<i class="icon-facebook"></i>
													</a>
													<a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]); ?>" class="social-icon si-borderless si-twitter">
														<i class="icon-twitter"></i>
														<i class="icon-twitter"></i>
													</a>
													<!--<a href="#" class="social-icon si-borderless si-pinterest">
														<i class="icon-pinterest"></i>
														<i class="icon-pinterest"></i>
													</a>-->
													<a href="whatsapp://send?text=<?php echo $whatsapp_link; ?>" data-action='share/whatsapp/share' class="social-icon si-borderless si-gplus">
														<i class="icon-whatsapp"></i>
														<i class="icon-whatsapp"></i>
													</a>
													<a href="fb-messenger://share?link=<?php echo urlencode('https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]); ?>" class="social-icon si-borderless si-rss">
														<i class="icon-facebook-messenger"></i>
														<i class="icon-facebook-messenger"></i>
													</a>
													<a href='mailto:?subject=Artículo: <?php echo $ARTICULO->TITULO_ARTICULO; ?>&body=<?php echo $ARTICULO->RESUMEN . '<br><br>' . urlencode('https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]); ?>' class="social-icon si-borderless si-email3">
														<i class="icon-email3"></i>
														<i class="icon-email3"></i>
													</a>
												</div>
											</div><!-- Post Single - Share End -->

										</div>
									</div><!-- .entry end -->

								<!-- Post Navigation
									============================================= -->
									<!--<div class="row justify-content-between col-mb-30 post-navigation">
										<div class="col-12 col-md-auto text-center">
											<a href="#">&lArr; This is a Standard post with a Slider Gallery</a>
										</div>

										<div class="col-12 col-md-auto text-center">
											<a href="#">This is an Embedded Audio Post &rArr;</a>
										</div>
									</div>--><!-- .post-navigation end -->
									<!--<div class="line"></div>-->
								<!-- Post Author Info
									============================================= -->
									<!--<div class="card">
										<div class="card-header"><strong>Posted by <a href="#">John Doe</a></strong></div>
										<div class="card-body">
											<div class="author-image">
												<img src="images/author/1.jpg" alt="Image" class="rounded-circle">
											</div>
											Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dolores, eveniet, eligendi et nobis neque minus mollitia sit repudiandae ad repellendus recusandae blanditiis praesentium vitae ab sint earum voluptate velit beatae alias fugit accusantium laboriosam nisi reiciendis deleniti tenetur molestiae maxime id quaerat consequatur fugiat aliquam laborum nam aliquid. Consectetur, perferendis?
										</div>
									</div>--><!-- Post Single - Author End -->
									<!--<div class="line"></div>-->
									<!--<h4>Related Posts:</h4>
									<div class="related-posts row posts-md col-mb-30">

										<div class="entry col-12 col-md-6">
											<div class="grid-inner row align-items-center gutter-20">
												<div class="col-4">
													<div class="entry-image">
														<a href="#"><img src="images/blog/small/10.jpg" alt="Blog Single"></a>
													</div>
												</div>
												<div class="col-8">
													<div class="entry-title title-xs">
														<h3><a href="#">This is an Image Post</a></h3>
													</div>
													<div class="entry-meta">
														<ul>
															<li><i class="icon-calendar3"></i> 10th July 2021</li>
															<li><a href="#"><i class="icon-comments"></i> 12</a></li>
														</ul>
													</div>
												</div>
											</div>
										</div>
										<div class="entry col-12 col-md-6">
											<div class="grid-inner row align-items-center gutter-20">
												<div class="col-4">
													<div class="entry-image">
														<a href="#"><img src="images/blog/small/20.jpg" alt="Blog Single"></a>
													</div>
												</div>
												<div class="col-8">
													<div class="entry-title title-xs">
														<h3><a href="#">This is a Video Post</a></h3>
													</div>
													<div class="entry-meta">
														<ul>
															<li><i class="icon-calendar3"></i> 24th July 2021</li>
															<li><a href="#"><i class="icon-comments"></i> 16</a></li>
														</ul>
													</div>
												</div>
											</div>
										</div>
										<div class="entry col-12 col-md-6">
											<div class="grid-inner row align-items-center gutter-20">
												<div class="col-4">
													<div class="entry-image">
														<a href="#"><img src="images/blog/small/21.jpg" alt="Blog Single"></a>
													</div>
												</div>
												<div class="col-8">
													<div class="entry-title title-xs">
														<h3><a href="#">This is a Gallery Post</a></h3>
													</div>
													<div class="entry-meta">
														<ul>
															<li><i class="icon-calendar3"></i> 8th Aug 2021</li>
															<li><a href="#"><i class="icon-comments"></i> 8</a></li>
														</ul>
													</div>
												</div>
											</div>
										</div>
										<div class="entry col-12 col-md-6">
											<div class="grid-inner row align-items-center gutter-20">
												<div class="col-4">
													<div class="entry-image">
														<a href="#"><img src="images/blog/small/22.jpg" alt="Blog Single"></a>
													</div>
												</div>
												<div class="col-8">
													<div class="entry-title title-xs">
														<h3><a href="#">This is an Audio Post</a></h3>
													</div>
													<div class="entry-meta">
														<ul>
															<li><i class="icon-calendar3"></i> 22nd Aug 2021</li>
															<li><a href="#"><i class="icon-comments"></i> 21</a></li>
														</ul>
													</div>
												</div>
											</div>
										</div>
									</div>-->
								<!-- Comments
									============================================= -->
									<!--<div id="comments" class="clearfix">

										<h3 id="comments-title"><span>3</span> Comments</h3>-->
									<!-- Comments List
										============================================= -->
										<!--<ol class="commentlist clearfix">
											<li class="comment even thread-even depth-1" id="li-comment-1">
												<div id="comment-1" class="comment-wrap clearfix">
													<div class="comment-meta">
														<div class="comment-author vcard">
															<span class="comment-avatar clearfix">
																<img alt='Image' src='../../avatar/ad516503a11cd5ca435acc9bb6523536.png?s=60' class='avatar avatar-60 photo avatar-default' height='60' width='60'></span>
															</div>
														</div>
														<div class="comment-content clearfix">
															<div class="comment-author">John Doe<span><a href="#" title="Permalink to this comment">April 24, 2012 at 10:46 am</a></span></div>
															<p>Donec sed odio dui. Nulla vitae elit libero, a pharetra augue. Nullam id dolor id nibh ultricies vehicula ut id elit. Integer posuere erat a ante venenatis dapibus posuere velit aliquet.</p>
															<a class='comment-reply-link' href='#'><i class="icon-reply"></i></a>
														</div>
														<div class="clear"></div>
													</div>
													<ul class='children'>
														<li class="comment byuser comment-author-_smcl_admin odd alt depth-2" id="li-comment-3">
															<div id="comment-3" class="comment-wrap clearfix">
																<div class="comment-meta">
																	<div class="comment-author vcard">
																		<span class="comment-avatar clearfix">
																			<img alt='Image' src='../../avatar/30110f1f3a4238c619bcceb10f4c4484.png?s=40&amp;d=http%3A%2F%2F1.gravatar.com%2Favatar%2Fad516503a11cd5ca435acc9bb6523536%3Fs%3D40&amp;r=G' class='avatar avatar-40 photo' height='40' width='40'></span>
																		</div>
																	</div>
																	<div class="comment-content clearfix">
																		<div class="comment-author"><a href='#' rel='external nofollow' class='url'>SemiColon</a><span><a href="#" title="Permalink to this comment">April 25, 2012 at 1:03 am</a></span></div>
																		<p>Nullam id dolor id nibh ultricies vehicula ut id elit.</p>
																		<a class='comment-reply-link' href='#'><i class="icon-reply"></i></a>
																	</div>
																	<div class="clear"></div>
																</div>
															</li>
														</ul>
													</li>
													<li class="comment byuser comment-author-_smcl_admin even thread-odd thread-alt depth-1" id="li-comment-2">
														<div id="comment-2" class="comment-wrap clearfix">
															<div class="comment-meta">
																<div class="comment-author vcard">
																	<span class="comment-avatar clearfix">
																		<img alt='Image' src='../../avatar/30110f1f3a4238c619bcceb10f4c4484-1.png?s=60&amp;d=http%3A%2F%2F1.gravatar.com%2Favatar%2Fad516503a11cd5ca435acc9bb6523536%3Fs%3D60&amp;r=G' class='avatar avatar-60 photo' height='60' width='60'></span>
																	</div>
																</div>
																<div class="comment-content clearfix">
																	<div class="comment-author"><a href='../../user/semicolonweb.html' rel='external nofollow' class='url'>SemiColon</a><span><a href="#" title="Permalink to this comment">April 25, 2012 at 1:03 am</a></span></div>
																	<p>Integer posuere erat a ante venenatis dapibus posuere velit aliquet.</p>
																	<a class='comment-reply-link' href='#'><i class="icon-reply"></i></a>
																</div>
																<div class="clear"></div>
															</div>
														</li>
													</ol>--><!-- .commentlist end -->
													<!--<div class="clear"></div>
													</div>--><!-- #comments end -->
												</div>
											</div><!-- .postcontent end -->

						<!-- Sidebar
							============================================= -->
							<!--<div class="sidebar col-lg-3">
								<div class="sidebar-widgets-wrap">

									<div class="widget widget-twitter-feed clearfix">

										<h4>Twitter Feed</h4>
										<ul class="iconlist twitter-feed" data-username="envato" data-count="2">
											<li></li>
										</ul>

										<a href="#" class="btn btn-secondary btn-sm float-end">Follow Us on Twitter</a>

									</div>

									<div class="widget clearfix">

										<h4>Flickr Photostream</h4>
										<div id="flickr-widget" class="flickr-feed masonry-thumbs grid-container" data-id="613394@N22" data-count="16" data-type="group" data-lightbox="gallery"></div>

									</div>

									<div class="widget clearfix">

										<div class="tabs mb-0 clearfix" id="sidebar-tabs">

											<ul class="tab-nav clearfix">
												<li><a href="#tabs-1">Popular</a></li>
												<li><a href="#tabs-2">Recent</a></li>
												<li><a href="#tabs-3"><i class="icon-comments-alt me-0"></i></a></li>
											</ul>

											<div class="tab-container">

												<div class="tab-content clearfix" id="tabs-1">
													<div class="posts-sm row col-mb-30" id="popular-post-list-sidebar">
														<div class="entry col-12">
															<div class="grid-inner row g-0">
																<div class="col-auto">
																	<div class="entry-image">
																		<a href="#"><img class="rounded-circle" src="images/magazine/small/3.jpg" alt="Image"></a>
																	</div>
																</div>
																<div class="col ps-3">
																	<div class="entry-title">
																		<h4><a href="#">Lorem ipsum dolor sit amet, consectetur</a></h4>
																	</div>
																	<div class="entry-meta">
																		<ul>
																			<li><i class="icon-comments-alt"></i> 35 Comments</li>
																		</ul>
																	</div>
																</div>
															</div>
														</div>

														<div class="entry col-12">
															<div class="grid-inner row g-0">
																<div class="col-auto">
																	<div class="entry-image">
																		<a href="#"><img class="rounded-circle" src="images/magazine/small/2.jpg" alt="Image"></a>
																	</div>
																</div>
																<div class="col ps-3">
																	<div class="entry-title">
																		<h4><a href="#">Elit Assumenda vel amet dolorum quasi</a></h4>
																	</div>
																	<div class="entry-meta">
																		<ul>
																			<li><i class="icon-comments-alt"></i> 24 Comments</li>
																		</ul>
																	</div>
																</div>
															</div>
														</div>

														<div class="entry col-12">
															<div class="grid-inner row g-0">
																<div class="col-auto">
																	<div class="entry-image">
																		<a href="#"><img class="rounded-circle" src="images/magazine/small/1.jpg" alt="Image"></a>
																	</div>
																</div>
																<div class="col ps-3">
																	<div class="entry-title">
																		<h4><a href="#">Debitis nihil placeat, illum est nisi</a></h4>
																	</div>
																	<div class="entry-meta">
																		<ul>
																			<li><i class="icon-comments-alt"></i> 19 Comments</li>
																		</ul>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="tab-content clearfix" id="tabs-2">
													<div class="posts-sm row col-mb-30" id="recent-post-list-sidebar">
														<div class="entry col-12">
															<div class="grid-inner row g-0">
																<div class="col-auto">
																	<div class="entry-image">
																		<a href="#"><img class="rounded-circle" src="images/magazine/small/1.jpg" alt="Image"></a>
																	</div>
																</div>
																<div class="col ps-3">
																	<div class="entry-title">
																		<h4><a href="#">Lorem ipsum dolor sit amet, consectetur</a></h4>
																	</div>
																	<div class="entry-meta">
																		<ul>
																			<li>10th July 2021</li>
																		</ul>
																	</div>
																</div>
															</div>
														</div>

														<div class="entry col-12">
															<div class="grid-inner row g-0">
																<div class="col-auto">
																	<div class="entry-image">
																		<a href="#"><img class="rounded-circle" src="images/magazine/small/2.jpg" alt="Image"></a>
																	</div>
																</div>
																<div class="col ps-3">
																	<div class="entry-title">
																		<h4><a href="#">Elit Assumenda vel amet dolorum quasi</a></h4>
																	</div>
																	<div class="entry-meta">
																		<ul>
																			<li>10th July 2021</li>
																		</ul>
																	</div>
																</div>
															</div>
														</div>

														<div class="entry col-12">
															<div class="grid-inner row g-0">
																<div class="col-auto">
																	<div class="entry-image">
																		<a href="#"><img class="rounded-circle" src="images/magazine/small/3.jpg" alt="Image"></a>
																	</div>
																</div>
																<div class="col ps-3">
																	<div class="entry-title">
																		<h4><a href="#">Debitis nihil placeat, illum est nisi</a></h4>
																	</div>
																	<div class="entry-meta">
																		<ul>
																			<li>10th July 2021</li>
																		</ul>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="tab-content clearfix" id="tabs-3">
													<div class="posts-sm row col-mb-30" id="recent-comments-list-sidebar">
														<div class="entry col-12">
															<div class="grid-inner row g-0">
																<div class="col-auto">
																	<div class="entry-image">
																		<a href="#"><img class="rounded-circle" src="images/icons/avatar.jpg" alt="User Avatar"></a>
																	</div>
																</div>
																<div class="col ps-3">
																	<strong>John Doe:</strong> Veritatis recusandae sunt repellat distinctio...
																</div>
															</div>
														</div>

														<div class="entry col-12">
															<div class="grid-inner row g-0">
																<div class="col-auto">
																	<div class="entry-image">
																		<a href="#"><img class="rounded-circle" src="images/icons/avatar.jpg" alt="User Avatar"></a>
																	</div>
																</div>
																<div class="col ps-3">
																	<strong>Mary Jane:</strong> Possimus libero, earum officia architecto maiores....
																</div>
															</div>
														</div>

														<div class="entry col-12">
															<div class="grid-inner row g-0">
																<div class="col-auto">
																	<div class="entry-image">
																		<a href="#"><img class="rounded-circle" src="images/icons/avatar.jpg" alt="User Avatar"></a>
																	</div>
																</div>
																<div class="col ps-3">
																	<strong>Site Admin:</strong> Deleniti magni labore laboriosam odio...
																</div>
															</div>
														</div>
													</div>
												</div>

											</div>

										</div>

									</div>

									<div class="widget clearfix">

										<h4>Portfolio Carousel</h4>
										<div id="oc-portfolio-sidebar" class="owl-carousel carousel-widget" data-items="1" data-margin="10" data-loop="true" data-nav="false" data-autoplay="5000">

											<div class="oc-item">
												<div class="portfolio-item">
													<div class="portfolio-image">
														<a href="#">
															<img src="images/portfolio/4/3.jpg" alt="Mac Sunglasses">
														</a>
														<div class="bg-overlay">
															<div class="bg-overlay-content dark" data-hover-animate="fadeIn" data-hover-speed="350">
																<a href="../../89396394.html" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="zoomIn" data-hover-speed="350" data-lightbox="iframe"><i class="icon-line-play"></i></a>
															</div>
															<div class="bg-overlay-bg dark" data-hover-animate="fadeIn" data-hover-speed="350"></div>
														</div>
													</div>
													<div class="portfolio-desc text-center pb-0">
														<h3><a href="portfolio-single-video.html">Mac Sunglasses</a></h3>
														<span><a href="#">Graphics</a>, <a href="#">UI Elements</a></span>
													</div>
												</div>
											</div>

											<div class="oc-item">
												<div class="portfolio-item">
													<div class="portfolio-image">
														<a href="portfolio-single.html">
															<img src="images/portfolio/4/1.jpg" alt="Open Imagination">
														</a>
														<div class="bg-overlay">
															<div class="bg-overlay-content dark" data-hover-animate="fadeIn" data-hover-speed="350">
																<a href="images/blog/full/1.jpg" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="zoomIn" data-hover-speed="350" data-lightbox="image"><i class="icon-line-plus"></i></a>
															</div>
															<div class="bg-overlay-bg dark" data-hover-animate="fadeIn" data-hover-speed="350"></div>
														</div>
													</div>
													<div class="portfolio-desc text-center pb-0">
														<h3><a href="portfolio-single.html">Open Imagination</a></h3>
														<span><a href="#">Media</a>, <a href="#">Icons</a></span>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="widget clearfix">
										<h4>Tag Cloud</h4>
										<div class="tagcloud">
											<a href="#">general</a>
											<a href="#">videos</a>
											<a href="#">music</a>
											<a href="#">media</a>
											<a href="#">photography</a>
											<a href="#">parallax</a>
											<a href="#">ecommerce</a>
											<a href="#">terms</a>
											<a href="#">coupons</a>
											<a href="#">modern</a>
										</div>
									</div>
								</div>
							</div>--><!-- .sidebar end -->
						</div>
					</section><!-- #content end -->
				</div><!-- #wrapper end -->