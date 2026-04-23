<div class="container-fluid" style="margin-top: -50px;">
	<div class="row">
		<div class="col-xl-12">
			<!--begin::Card-->
			<div class="card card-custom gutter-b">
				<div class="card-header">
					<div class="card-title">
						<h3 class="card-label">Botones</h3>
					</div>
				</div>
				<div class="card-body">
					<!--begin::Example-->
					<div class="example">
						<p style="font-size: 14px;">
                            En Clever Cloud usamos un color primario base y su versión "light". 
                            <br> 
                            Cuando definimos un botón con color primario es por qué queremos dar énfasis en esa acción cómo la interacción principal. 
                            <br>
							<strong>Solo debe existir uno o dos botones con color primario en toda la vista para no distraer al usuario. </strong>
						</p>
						<div class="example-preview">
							<p>
								<button type="button" class="btn btn-primary mr-2">
                                    Primary
                                </button>
								<button type="button" class="btn btn-light-primary mr-2">
                                    Light primary
                                </button>
								<button type="button" class="btn btn-primary mr-2">
									<i class="fas fa-download icon-sm"></i> 
                                    Primary icon 
                                </button>
								<button type="button" class="btn btn-light-primary mr-2">
									<i class="fas fa-download icon-sm"></i> 
                                    Light primary icon 
                                </button>
                                <button type="button" class="btn btn-primary mr-2" disabled>
                                    Primary disabled
                                </button>
                                <button type="button" class="btn btn-light-primary mr-2" disabled>
                                    Light primary disabled
                                </button>
								<button type="button" class="btn btn-sm btn-primary mr-2">
                                    Primary sm
                                </button>
								<button type="button" class="btn btn-sm btn-light-primary mr-2">
                                    Light primary sm
                                </button>
							</p>
						</div>
						<div class="example-code">
							<span class="example-copy" data-toggle="tooltip" title="" data-original-title="Copy code"></span>
							<div class="example-highlight">
								<pre>
                                <code class="language-html">
                                    &lt;button type="button" class="btn btn-primary mr-2"&gt;
                                        Primary
                                    &lt;/button&gt;
                                    &lt;button type="button" class="btn btn-light-primary mr-2"&gt;
                                        Light primary
                                    &lt;/button&gt;
                                    &lt;button type="button" class="btn btn-primary mr-2"&gt;
                                        &lt;i class="fas fa-download icon-sm"&gt;&lt;/i&gt; 
                                        Primary icon
                                    &lt;/button&gt;
                                    &lt;button type="button" class="btn btn-light-primary mr-2"&gt;
                                        &lt;i class="fas fa-download icon-sm"&gt;&lt;/i&gt; 
                                        Light primary icon
                                    &lt;/button&gt;
                                    &lt;button type="button" class="btn btn-primary mr-2" disabled&gt;
                                        Primary disabled
                                    &lt;/button&gt;
                                    &lt;button type="button" class="btn btn-light-primary mr-2" disabled&gt;
                                        Light primary disabled
                                    &lt;/button&gt;
                                    &lt;button type="button" class="btn btn-sm btn-primary mr-2"&gt;
                                        Primary sm
                                    &lt;/button&gt;
                                    &lt;button type="button" class="btn btn-sm btn-light-primary mr-2"&gt;
                                        Light primary sm
                                    &lt;/button&gt;
                                </code>
								</pre>
							</div>
						</div>
					</div>
					<!--end::Example-->
				</div>
			</div>
			<!--end::Card-->
			<!--begin::Card-->
			<div class="card card-custom gutter-b">
				<div class="card-header">
					<div class="card-title">
						<h3 class="card-label">Tooltip</h3>
					</div>
				</div>
				<div class="card-body">
					<!--begin::Example-->
					<div class="example">
						<p style="font-size: 14px;">
                            En Clever Cloud usamos tooltips para ayudar a los usuarios a entender qué hace un elemento o qué significa una etiqueta. <br>
                            <strong> No todos los elementos llevan tooltip, solo los que se considere importante explicar con más detalle. </strong>
                        </p>
						<div class="example-preview">
							<p>
								<button type="button" class="btn btn-primary mr-2" data-container="body" data-toggle="tooltip" data-placement="top" title="Aquí explicamos para que sirve este botón">
                                    Tooltip top
                                </button>
                                <button type="button" class="btn btn-primary mr-2" data-container="body" data-toggle="tooltip" data-placement="bottom" title="Aquí explicamos para que sirve este botón">
                                    Tooltip bottom
                                </button>
                                <button type="button" class="btn btn-primary mr-2" data-container="body" data-toggle="tooltip" data-placement="left" title="Aquí explicamos para que sirve este botón">
                                    Tooltip left
                                </button>
                                <button type="button" class="btn btn-primary mr-2" data-container="body" data-toggle="tooltip" data-placement="right" title="Aquí explicamos para que sirve este botón">
                                    Tooltip right
                                </button>                                
                                <span style="position: relative; top: 10px;">
                                    <i class="icon-xl icon-help text-primary far fa-question-circle ml-5" data-container="body" data-toggle="tooltip" data-placement="top" title="Aquí explicamos para que sirve este texto"></i>
                                    <i class="icon-lg icon-help text-primary far fa-question-circle ml-5" data-container="body" data-toggle="tooltip" data-placement="top" title="Aquí explicamos para que sirve este texto"></i>
                                    <i class="icon icon-help text-primary far fa-question-circle ml-5" data-container="body" data-toggle="tooltip" data-placement="top" title="Aquí explicamos para que sirve este texto"></i>
                                    <i class="icon-sm icon-help text-primary far fa-question-circle ml-5" data-container="body" data-toggle="tooltip" data-placement="top" title="Aquí explicamos para que sirve este texto"></i>
                                </span>
							</p>
						</div>
						<div class="example-code">
							<span class="example-copy" data-toggle="tooltip" title="" data-original-title="Copy code"></span>
							<div class="example-highlight">
								<pre>
									<code class="language-html">
                                    &lt;button type="button" class="btn btn-primary mr-2" data-container="body" 
                                        data-toggle="tooltip" data-placement="top" 
                                        title="Aquí explicamos para que sirve este botón"&gt;
                                        Tooltip top
                                    &lt;/button&gt;
                                    &lt;button type="button" class="btn btn-primary mr-2" data-container="body" 
                                        data-toggle="tooltip" data-placement="bottom" 
                                        title="Aquí explicamos para que sirve este botón"&gt;
                                        Tooltip bottom
                                    &lt;/button&gt;
                                    &lt;button type="button" class="btn btn-primary mr-2" data-container="body" 
                                        data-toggle="tooltip" data-placement="left" 
                                        title="Aquí explicamos para que sirve este botón"&gt;
                                        Tooltip left
                                    &lt;/button&gt;
                                    &lt;button type="button" class="btn btn-primary mr-2" data-container="body" 
                                        data-toggle="tooltip" data-placement="right" 
                                        title="Aquí explicamos para que sirve este botón"&gt;
                                        Tooltip right
                                    &lt;/button&gt; 
                                    &lt;i class="icon-xl icon-help text-primary far fa-question-circle ml-5" 
                                        data-container="body" data-toggle="tooltip" data-placement="top" 
                                        title="Aquí explicamos para que sirve este texto"&gt;
                                    &lt;/i&gt;
                                    &lt;i class="icon-lg icon-help text-primary far fa-question-circle ml-5" 
                                        data-container="body" data-toggle="tooltip" data-placement="top" 
                                        title="Aquí explicamos para que sirve este texto"&gt;
                                    &lt;/i&gt;
                                    &lt;i class="icon icon-help text-primary far fa-question-circle ml-5" 
                                        data-container="body" data-toggle="tooltip" data-placement="top" 
                                        title="Aquí explicamos para que sirve este texto"&gt;
                                    &lt;/i&gt;
                                    &lt;i class="icon-sm icon-help text-primary far fa-question-circle ml-5" 
                                        data-container="body" data-toggle="tooltip" data-placement="top" 
                                        title="Aquí explicamos para que sirve este texto"&gt;
                                    &lt;/i&gt;                               
                                    </code>
								</pre>
							</div>
						</div>
					</div>
					<!--end::Example-->
				</div>
			</div>
			<!--end::Card-->
			<!--begin::Card-->
			<div class="card card-custom gutter-b">
				<div class="card-header">
					<div class="card-title">
						<h3 class="card-label">Colores de Estado</h3>
					</div>
				</div>
				<div class="card-body">
					<!--begin::Example-->
					<div class="example">
						<p style="font-size: 14px;">
							<strong>Paleta de Colores Oficial para Estados de Sistema</strong>
							<br>
							Estos colores se utilizan para indicar el estado de elementos, actividad reciente y niveles de prioridad.
						</p>
						<div class="example-preview">
							<p>
								<strong>Estados Sólidos:</strong>
								<br>
								<span class="label label-success label-inline mr-2">Activo (#17ad00)</span>
								<span class="label label-warning label-inline mr-2">Pendiente (#f97a1f)</span>
								<span class="label label-danger label-inline mr-2">Inactivo (#e23653)</span>
							</p>
							<p>
								<strong>Estados Light:</strong>
								<br>
								<span class="label label-light-success label-inline mr-2">Light Success (#00912c)</span>
								<span class="label label-light-warning label-inline mr-2">Light Warning (#f97a1f)</span>
								<span class="label label-light-danger label-inline mr-2">Light Danger (#e23653)</span>
							</p>
							<p>
								<strong>Badges de Último Login:</strong>
								<br>
								<span class="label label-sm label-success label-inline mr-2">15 Ene 2024</span>
								<span class="label label-sm label-warning label-inline mr-2">10 Ene 2024</span>
								<span class="label label-sm label-danger label-inline mr-2">15 Dic 2023</span>
							</p>
						</div>
						<div class="example-code">
							<span class="example-copy" data-toggle="tooltip" title="" data-original-title="Copy code"></span>
							<div class="example-highlight">
								<pre>
								<code class="language-html">
									&lt;!-- Estados sólidos --&gt;
									&lt;span class="label label-success label-inline"&gt;Activo (#17ad00)&lt;/span&gt;
									&lt;span class="label label-warning label-inline"&gt;Pendiente (#f97a1f)&lt;/span&gt;
									&lt;span class="label label-danger label-inline"&gt;Inactivo (#e23653)&lt;/span&gt;
									
									&lt;!-- Estados light --&gt;
									&lt;span class="label label-light-success label-inline"&gt;Light Success (#00912c)&lt;/span&gt;
									&lt;span class="label label-light-warning label-inline"&gt;Light Warning (#f97a1f)&lt;/span&gt;
									&lt;span class="label label-light-danger label-inline"&gt;Light Danger (#e23653)&lt;/span&gt;
									
									&lt;!-- Badges de fecha (último login) --&gt;
									&lt;span class="label label-sm label-success label-inline"&gt;15 Ene 2024&lt;/span&gt;
									&lt;span class="label label-sm label-warning label-inline"&gt;10 Ene 2024&lt;/span&gt;
									&lt;span class="label label-sm label-danger label-inline"&gt;15 Dic 2023&lt;/span&gt;
								</code>
								</pre>
							</div>
						</div>
					</div>
					<!--end::Example-->
				</div>
			</div>
			<!--end::Card-->
		</div>
	</div>
</div>