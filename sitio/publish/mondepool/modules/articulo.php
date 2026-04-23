<!-- Page Title Start -->
<script type="text/javascript">
  <?php
  echo "var global_apiserver = '" . $global_apiserver . "'; ";
  echo "var global_public_repo = '" . $global_public_repo . "'; ";
  ?>
</script>
<section class="page-title-section" >
		<div class="container">
			<div class="row">
				<div class="col-xl-12 text-center">
					<h2 class="text-uppercase text-white mrb-10">Artículo</h2>
					<ul class="mb-0 justify-content-center">
						<li class="breadcrumb-item"><a href="<?=$ref_rel?>inicio" class="text-white">Inicio</a></li>
						<li class="breadcrumb-item text-primary-color">Artículo</li>
					</ul>
				</div>
			</div>
		</div>
	</section>
	<!-- Page Title End -->
	<!-- Service Details Section Start -->
	<section class="blog-single-news pdt-110 pdb-50" id="vue-content-articulo">
		<div class="container">
			<div class="row">
				<div class="col-xl-8 col-lg-7">
					<div class="single-news-details mrb-30">
						<div class="single-news-thumb">
							<img class="img-full" :src="'<?php echo $global_public_repo;?>/' + datos_generales.IMAGEN" alt="">
						</div>
						<div class="single-news-content">
							<div class="entry-meta"><span class="admin"><i class="fa fa-user-o"></i>By <a href="#">{{datos_generales.AUTOR_ARTICULO}}</a></span> <span class="mrr-10 mrl-10">|</span> <i class="fa fa-calendar"></i>{{datos_generales.FECHA_PUBLICACION}}<span class="mrr-10 mrl-10"></span></div>
							<h2 class="entry-title text-capitalize mrb-20" style="color:#23629B;"><a href="#">{{datos_generales.TITULO_ARTICULO}}</a></h2>             
                            
							<!--TEXTO NORMAL -->
							

							<div class="entry-content" v-for="s in secciones">
							<div v-if="s.TIPO === 'texto'">
                                <div v-html="s.VALUE" class="content-text-post">
                                </div>
                            </div>
                            <!-- url de youtube -->
                            <div v-if="s.TIPO === 'youtube'">
                                <iframe width="100%" height="400" style="max-height: 50vw" :src="s.VALUE" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                            </div>
                            <!-- imagenes solitas -->
                            
                            <div v-if="s.TIPO === 'imagen'">
                                <div>
                                    <a :href="s.VALUE.link" target="_blank">
                                        <figure>
                                            <img :src="'<?php echo $global_public_repo;?>/' + s.VALUE.imagen" :alt="s.VALUE.alt" style="width: 20rem;">
                                        </figure>                                            
                                    </a>
                                </div>
                            </div>
                            <div v-if="s.TIPO === 'html'">
                                <div v-html="s.VALUE">
                                </div>
                            </div>
                            <div class="embed-cat" v-if="s.TIPO === 'embed'" v-html="s.VALUE">

                            </div>
							</div>
							<div class="single-news-tag-social-area" >
								<div class="single-news-tags f-left f-left-none mrb-lg-20" >
									<ul class="list" >
										<li><span class="mrr-5" >Etiquetas relacionadas:</span></li>
										<li v-for="c in todas_categorias"><a href="#">{{c.CATEGORIA}}</a></li>
										
									</ul>
								</div>
								<div class="single-news-share text-left text-xl-right">
									<ul class="social-icons">
										<li><span class="mrr-5">Share:</span></li>
										<li><a href="#" target="_blank"><i class="fa fa-facebook-f"></i></a></li>
										<li><a href="#" target="_blank"><i class="fa fa-twitter"></i></a></li>
										<li><a href="#" target="_blank"><i class="fa fa-linkedin"></i></a></li>
										<li><a href="#" target="_blank"><i class="fa fa-instagram"></i></a></li>
									</ul>
								</div>
							</div>
							<!-- <div class="single-post-navigation">
								<div class="navigation-links">
									<div class="nav-previous f-left">
										<a href="#" class="text-primary-color f-weight-600"><i class="fa fa-angle-left"></i> Prev Post</a>
									</div>
									<div class="nav-next text-right">
										<a href="#" class="text-primary-color f-weight-600">Next Post <i class="fa fa-angle-right"></i></a>
									</div>
								</div>
							</div> -->
							<!-- <div class="comments-area">
								<h3 class="comments-title">(02) Comments:</h3>
								<ol class="comment-list">
									<li class="comment">
										<article class="comment-body">
											<div class="comment-author-thumb f-left">
												<img src="<?php echo $ref_rel ?>assets/images/footer/recent-post_01.jpg" class="avatar" alt="image">
											</div>
											<div class="comment-content">
												<h6 class="comment-author">Hazard Jhonson</h6>
												<div class="comment-meta">
													<div class="comment-metadata">
														<a href="#">
															<span>
																<i class="fa fa-calendar mrr-5"></i>
																March 19, 2019 at
																<i class="fa fa-clock-o mrr-5"></i>
																12:00 am
															</span>
														</a>
													</div>
												</div>
												<p class="comment-text">Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type.</p>
												<div class="reply">
													<a href="#" class="comment-reply-link">Reply</a>
												</div>
											</div>
										</article>
										<ol class="children">
											<li class="comment">
												<article class="comment-body">
													<div class="comment-author-thumb f-left">
														<img src="<?php echo $ref_rel ?>assets/images/footer/recent-post_02.jpg" class="avatar" alt="image">
													</div>
													<div class="comment-content">
														<h6 class="comment-author">Alex Williams</h6>
														<div class="comment-meta">
															<div class="comment-metadata">
																<a href="#">
																	<span>
																		<i class="fa fa-calendar mrr-5"></i>
																		March 19, 2019 at
																		<i class="fa fa-clock-o mrr-5"></i>
																		12:00 am
																	</span>
																</a>
															</div>
														</div>
														<p class="comment-text">Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
														<div class="reply">
															<a href="#" class="comment-reply-link">Reply</a>
														</div>
													</div>
												</article>
											</li>
										</ol>
									</li>
									<li class="comment">
										<article class="comment-body">
											<div class="comment-author-thumb f-left">
												<img src="<?php echo $ref_rel ?>assets/images/footer/recent-post_03.jpg" class="avatar" alt="image">
											</div>
											<div class="comment-content">
												<h6 class="comment-author">Hazard Jhonson</h6>
												<div class="comment-meta">
													<div class="comment-metadata">
														<a href="#">
															<span>
																<i class="fa fa-calendar mrr-5"></i>
																March 19, 2019 at
																<i class="fa fa-clock-o mrr-5"></i>
																12:00 am
															</span>
														</a>
													</div>
												</div>
												<p class="comment-text">Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
												<div class="reply">
													<a href="#" class="comment-reply-link">Reply</a>
												</div>
											</div>
										</article>
									</li>
								</ol>
								<div class="reply-form mrt-40">
									<h3 class="reply-title mrb-30">Leave a Reply:</h3>
									<form id="contact-form" action="php/send-mail.php" method="POST">
										<div class="row">
											<div class="col-lg-6">
												<div class="form-group">
													<input type="text" name="name" placeholder="Name" class="form-control">
												</div>
											</div>
											<div class="col-lg-6">
												<div class="form-group">
													<input type="email" name="email" placeholder="Email" class="form-control">
												</div>
											</div>
											<div class="col-lg-12">
												<div class="form-group">
													<textarea rows="8" name="message" placeholder="Messages" class="form-control"></textarea>
												</div>
											</div>
											<div class="col-lg-8">
												<div class="form-group mrb-0">
													<button type="submit" class="cs-btn-one btn-primary-color btn-sm">Post Comment</button>
												</div>
											</div>
										</div>
									</form>
									<p class="form-message"></p>
								</div>
							</div> -->
						</div>
					</div>
				</div>
				<div class="col-xl-4 col-lg-5 sidebar-right">
					<aside class="news-sidebar-widget">

						<!-- <div class="widget sidebar-widget widget-categories">
							<h4 class="mrb-20 widget-title">Categories</h4>
							<ul class="list">
								<li><i class="fa fa-hdd-o vertical-align-middle text-primary-color mrr-10"></i><a href="#">Business</a></li>
								<li><i class="fa fa-hdd-o vertical-align-middle text-primary-color mrr-10"></i><a href="#">Consulting</a></li>
								<li><i class="fa fa-hdd-o vertical-align-middle text-primary-color mrr-10"></i><a href="#">Finance</a></li>
								<li><i class="fa fa-hdd-o vertical-align-middle text-primary-color mrr-10"></i><a href="#">Corporate</a></li>
								<li><i class="fa fa-hdd-o vertical-align-middle text-primary-color mrr-10"></i><a href="#">Conference</a></li>
								<li><i class="fa fa-hdd-o vertical-align-middle text-primary-color mrr-10"></i><a href="#">Economics</a></li>
							</ul>
						</div> -->
						<div class="widget sidebar-widget widget-popular-posts">
							<h4 class="mrb-20 widget-title">Artículos Recientes</h4>
							<div class="single-post media mrb-20" v-for="(a, index) in getLimitedArticulos()">
								<div class="post-image mrr-20">
									<img src="<?php echo $ref_rel ?>assets/images/footer/recent-post_01.png" alt="">
								</div>
								<div class="post-content media-body align-self-center">
									<h5 class="mrb-5"><a :href="'<?= $ref_rel ?>articulos/'+a.PERMALINK">{{ a.TITULO_ARTICULO }}n</a></h5>
									<span class="post-date"><i class="fa fa-clock-o mrr-5"></i>{{ a.FECHA_PUBLICACION }}</span>
								</div>
							</div>
						</div>
						<!-- <div class="widget sidebar-widget widget-archives">
							<h4 class="mrb-20 widget-title">Achives</h4>
							<ul class="list">
								<li><i class="fa fa-floppy-o vertical-align-middle text-primary-color mrr-10"></i><a href="#">January 2019</a></li>
								<li><i class="fa fa-floppy-o vertical-align-middle text-primary-color mrr-10"></i><a href="#">March 2019</a></li>
								<li><i class="fa fa-floppy-o vertical-align-middle text-primary-color mrr-10"></i><a href="#">April 2019</a></li>
								<li><i class="fa fa-floppy-o vertical-align-middle text-primary-color mrr-10"></i><a href="#">june 2019</a></li>
							</ul>
						</div> -->
						<!-- <div class="widget sidebar-widget widget-tags">
							<h4 class="mrb-20 widget-title">Tags</h4>
							<ul class="list">
								<li><a href="#">Consulting</a></li>
								<li><a href="#">Finance</a></li>
								<li><a href="#">Meeting</a></li>
								<li><a href="#">Travel</a></li>
								<li><a href="#">Business</a></li>
								<li><a href="#">Corporate</a></li>
								<li><a href="#">Investment</a></li>
								<li><a href="#">Tax</a></li>
								<li><a href="#">Economics</a></li>
								<li><a href="#">Management</a></li>
							</ul>
						</div> -->
					</aside>
				</div>
			</div>
		</div>
	</section>
	<!-- About Section End -->


    <!-- <script src="<?php echo $ref_rel;?>modules/articulo.js">
	</script> -->