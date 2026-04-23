<style>
    .margen-cuadrado{
        border: 1px solid #0a0a0a25;
        text-align: center;
        
    }
    .margen{
        border: 1px solid #0a0a0a25;
        text-align: center;
        border-radius: 90%;
        padding: 1rem;
        margin-left: 2rem;
        margin-right: 2rem;

    }
    .fondo{
        background-color: #9ec0f048;
        width: 200rem;
        margin-left: calc(-100rem + 50%); 
        margin-right: calc(-1000rem + 50%);
        height: 30rem ;        
    }
    @media screen and (max-width: 420px) {
        .fondo{
            background-color: #9ec0f048;
            width: 23rem;
            height: 45rem;
            margin-left: calc(-13.9rem + 60%); 
            margin-left: calc(-13.9rem + 60%); 
        }
        .imagen{
            margin-left: calc(-33.4rem + 58%);
            border-radius:100% ;
            width: 3rem; 
            height:3rem;
        }
    }

    .fondo2{
        width: 95rem;
        margin-left: calc(-50rem + 50%); 
        margin-right: calc(-50rem + 50%);
        justify-content: end;
        align-items: center;
        margin-bottom: 7rem;
        margin-top: 7rem;
        
    }
    @media screen and (max-width: 1000px) {
        .fondo2{
            width: 47rem;
            height: 20rem;
            margin-left: calc(-35.9rem + 55%); 
            margin-left: calc(-26rem + 55%); 
            margin-bottom: 1rem;
            margin-top: 1rem;
        }
      
    }
    @media screen and (max-width: 650px) {
        .fondo2{
            width: 23rem;
            height: 40rem;
            margin-left: calc(-13.9rem + 45%); 
            margin-left: calc(-13.9rem + 45%); 
            margin-bottom: 0rem;
            margin-top: 1rem;
        }
      
    }

    .fondo3{
        width: 100rem;
        margin-right: calc(-50rem + 50%);
        margin-left: calc(-50rem + 50%); 
        justify-content: end;
        align-items: center;
        
    }
    @media screen and (max-width: 420px) {
        .fondo3{
            width: 25.8rem;
            height: 1rem;
            margin-left: 0; 
            margin-left: -1rem; 
        }
        
    }

    .accordion-button{
        background-color:white;
        padding: 0;
        margin: 0;
        align-items:center ;
    }
    button:hover,
    input[type=button]:hover,
    input[type=reset]:hover,
    input[type=submit]:hover {
        border-color: var(--green-hover-primary);
        background:initial;
    }

    /* Cambiar la flecha por un símbolo '+' cuando el acordeón está cerrado */
    .accordion-button:not(.collapsed)::after {
    content: "-";
    float: right;
    font-weight:lighter;
    font-size: 1.5em; /* Ajusta el tamaño según sea necesario */
    margin-left: auto;
    }
    /* Cambiar la flecha por un símbolo '-' cuando el acordeón está abierto */
    .accordion-button.collapsed::after  {
    content: "+";
    float: right;
    font-weight: lighter;
    font-size: 1.5em; /* Ajusta el tamaño según sea necesario */
    margin-left: auto;
    }
    .accordion-button,.accordion-body{
    font-size: medium;
    font-weight: lighter;
    }
    .yellow-color{
        color: #ff9300;
    }
    .author-img{
        width: 30rem; 
        height:25rem;
    }
    @media screen and (max-width: 420px) {
            .author-img{
                width: 20.8rem;
                height: 15rem;
            
            }
            
    }

  
</style>
<link rel="stylesheet" href="<?=$ref_rel;?>assets/vendors/owl/assets/owl.carousel.min.css">
<link rel="stylesheet" href="<?=$ref_rel;?>assets/vendors/owl/assets/owl.theme.default.min.css">
<script src="jquery.min.js"></script>
<script src="<?=$ref_rel;?>assets/vendors/owl/owl.carousel.min.js"></script>
<script src="https://kit.fontawesome.com/af6f81d8c7.js" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>

<section>
    <div class="container ">
        <div class="row align-items-start justify-content-end">
            <div class="col-xl-6 col-md-12  p-0">
                <div class="banner-content col-xl-10  col-sm-12 text-sm-start  text-xs-center ">
                    <span> <span class="yellow-color" >50% discount</span> on early purchase</span>
                    <h1 class="text-dark font-weight-bold">The man in the
                         Glass House</h1>
                

                <h5 class="mt-4 text-dark">
                    A great landing page to sell your eBook!
                </h5>
                
                <p> We work with our partners to streamline project plans taht don't just deliver on product perfection, but also delivers on time.</p>
                <button class="btn  btn-main rounded-pill">BUY NOW FOR $14.99</button>


                <div class="mt-3">
                <span class="mt-3">* eBook includes iBooks, PDF & ePub versions.</span>

                </div>
                </div>
            </div>

            <div class="col-xl-6 col-md-12 mt-4 ">
                <div class="row justify-content-center">              
                     <img src="https://www.planetadelibros.com.mx/usuaris/libros/fotos/212/m_libros/211591_portada_meditaciones_luisa-aguirre-carcer_202207281332.jpg" alt="" class="img-fluid">
                </div>
            </div>
        </div>
        
        <div class=" row mt-5 mb-5 pt-5 pb-5 align-items-center margen-cuadrado">
        
                <div class="col-xl-3 col-md-12">
                <strong class="text-dark">Featured by companies like:</strong>
                </div>

                <div class="col-xl-2 col-sm-12 mt-3 mt-xl-0">BRAND</div>
                <div class="col-xl-2 col-sm-12 mt-3 mt-xl-0">BRAND</div>
                <div class="col-xl-2 col-sm-12 mt-3 mt-xl-0">BRAND</div>
                <div class="col-xl-2 col-sm-12 mt-3 mt-xl-0">BRAND</div>


        </div>

        <div class="row align-items-center">
            <div class="col-xl-6  col-md-12  mt-4 ">
                    <div class="row justify-content-center pb-5">              
                        <img src="https://http2.mlstatic.com/D_NQ_NP_806676-MLA40691523169_022020-O.webp" alt="" class="img-fluid">
                    </div>
            </div>
        

            <div class="col-xl-6  p-0">
                <div class="col-xl-10  col-sm-12 text-sm-start  text-xs-center ">
                    <h1 class="text-dark font-weight-bold">About The Book</h1>
                    <span class="mt-5 text-dark">
                        This lovley, well-written book concerned with creating typography and is essentil of professionals who regulary work for clients.
                    </span>
                    
                    <h5 class="mt-3 text-dark">
                        More than 10+ award achived
                    </h5>
                    <span> Lorem ipsum dolor sit amet consectetur, adipisicing elit. Cumque consectetur illum accusantium eos ipsum excepturi!</p>
                    <h5 class="mt-3 text-dark">
                        Read On Any Device
                    </h5>
                    <span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nemo dolorum dolorem ullam minims cumque aut pariatur.</p>
                    <h5 class="mt-3 text-dark">
                        More than 10+ award achived
                    </h5>
                    <span> Lorem ipsum dolor sit amet consectetur, adipisicing elit. Cumque consectetur illum accusantium eos ipsum excepturi!</p>
                </div>
            </div>
        </div>


        <div class="row mt-4   justify-content-around">
            <div class="col-xl-3  col-md-12  text-center " style="background-color: #9ec0f048;">
                <div class="p-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-microphone" width="44" height="44" viewBox="0 0 24 24" stroke-width="1.5" stroke="#597e8d" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 2m0 3a3 3 0 0 1 3 -3h0a3 3 0 0 1 3 3v5a3 3 0 0 1 -3 3h0a3 3 0 0 1 -3 -3z" />
                    <path d="M5 10a7 7 0 0 0 14 0" />
                    <path d="M8 21l8 0" />
                    <path d="M12 17l0 4" />
                    </svg>

                </div>
               
                <strong>Experience</strong> 
                <div class="p-3">Must Explain to how this denouncing praising pain was give you explain to you how</div>
            </div>

            <div class="col-xl-3  col-md-12 text-center " style="background-color: #9ec0f048;">
                <div class="p-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-rocket" width="44" height="44" viewBox="0 0 24 24" stroke-width="1.5" stroke="#597e8d" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 13a8 8 0 0 1 7 7a6 6 0 0 0 3 -5a9 9 0 0 0 6 -8a3 3 0 0 0 -3 -3a9 9 0 0 0 -8 6a6 6 0 0 0 -5 3" />
                    <path d="M7 14a6 6 0 0 0 -3 6a6 6 0 0 0 6 -3" />
                    <path d="M15 9m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                    </svg>
                </div>
                <strong>Marketing Goals</strong> 
                <div class="p-3">Must Explain to you how this denouncing paising pain was give you explain to you how</div>           
            </div>

            <div class="col-xl-3  col-md-12 text-center" style="background-color: #9ec0f048;">
                <div class="p-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-mail" width="44" height="44" viewBox="0 0 24 24" stroke-width="1.5" stroke="#597e8d" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                <path d="M3 7l9 6l9 -6" />
                </svg>
                </div>
                <strong>Targetting Vission</strong>
                <div class="p-3">Must Explain to you how this denouncing paising pain was give you explain to you how</div>           

            </div>


        </div>

        <div class="row mt-5">
            <div class="col-12 text-center">
                <h1 class="text-dark">What's inside the book</h1>
                <div>Lorem ipsum, dolor sit amet consectetur adipisicing elit amet  adipisicing Consequatur!</div>
            </div>
        </div>

        <div class="row ">
            <div class="col-xl-6 text-xs-center col-md-12  mt-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check " width="20" height="20" viewBox="0 0 24 24" stroke-width="1.5" stroke="#9e9e9e" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l5 5l10 -10" />
                </svg>

                <strong class="ml-4 yellow-color">Design Principles</strong>
                <div class="ml-5">
                <span >Lorem ipsum dolor sit amet consectetur. Lorem ipsum dolor sit.</span>
                </div>
            </div>
            <div class="col-xl-6 text-xs-center col-md-12  mt-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check " width="20" height="20" viewBox="0 0 24 24" stroke-width="1.5" stroke="#9e9e9e" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l5 5l10 -10" />
                </svg>

                <strong class="ml-4 yellow-color">Typography</strong>
                <div class="ml-5">
                <span >Lorem ipsum dolor sit amet consectetur. Lorem ipsum dolor sit.</span>
                </div>
            </div>
            <div class="col-xl-6 text-xs-center col-md-12  mt-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check " width="20" height="20" viewBox="0 0 24 24" stroke-width="1.5" stroke="#9e9e9e" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l5 5l10 -10" />
                </svg>

                <strong class="ml-4 yellow-color">Visual Hierarchy</strong>
                <div class="ml-5">
                <span >Lorem ipsum dolor sit amet consectetur. Lorem ipsum dolor sit.</span>
                </div>
            </div>
            <div class="col-xl-6 text-xs-center col-md-12  mt-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check " width="20" height="20" viewBox="0 0 24 24" stroke-width="1.5" stroke="#9e9e9e" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l5 5l10 -10" />
                </svg>

                <strong class="ml-4 yellow-color">UI Design</strong>
                <div class="ml-5">
                <span >Lorem ipsum dolor sit amet consectetur. Lorem ipsum dolor sit.</span>
                </div>
            </div>
            <div class="col-xl-6 text-xs-center col-md-12  mt-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check " width="20" height="20" viewBox="0 0 24 24" stroke-width="1.5" stroke="#9e9e9e" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l5 5l10 -10" />
                </svg>

                <strong class="ml-4 yellow-color">White Space</strong>
                <div class="ml-5">
                <span >Lorem ipsum dolor sit amet consectetur. Lorem ipsum dolor sit.</span>
                </div>
            </div>
            <div class="col-xl-6 text-xs-center col-md-12  mt-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check " width="20" height="20" viewBox="0 0 24 24" stroke-width="1.5" stroke="#9e9e9e" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l5 5l10 -10" />
                </svg>

                <strong class="ml-4 yellow-color">Color Theory</strong>
                <div class="ml-5">
                <span >Lorem ipsum dolor sit amet consectetur. Lorem ipsum dolor sit.</span>
                </div>
            </div>
        </div>

        <div class="row mt-5 justify-content-center">
            <div class="col-10 text-center ">  
                <span>A powerful explantion of design</span>
                        <h1 class="text-dark">Don't miss event of Grand Central Publishing</h1>
                        <button class="btn btn-main rounded-pill">BUY NOW FOR $14.99</button>

            </div>
        </div>

        <div class="row mt-5  fondo  justify-content-center ">
            <div class=" mt-5 carousel owl-theme owl-carousel text-ponentes">
                        <div class="col-12 text-center">
                            <h2><span class="nombre-ponentes text-dark justify-content-center  ">Customer Reviews</span></h2>
                            <div class="row align-items-center justify-content-center">
                            <p class="text-dark text-center text-large col-5 " >"A small river named Duden flows by thir place and supplies it with the necessary regelialia. It is a paradismatic country, in which roasted parts of sentences fly into your mounth"</p>

                            </div>
                            <div class="imagen" >
                            <img  src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_960_720.png" alt="" style="width: 3rem; height:3rem; margin-left: calc(-17.5rem + 58%); border-radius:100%  ">
                            </div>
                            <strong>Mark Smith</strong>
                            <p>CEO, Founder</p>
                        
                        </div>

                        <div class="col-12 text-center">
                            <h2><span class="nombre-ponentes text-dark justify-content-center  ">Customer Reviews</span></h2>
                            <div class="row align-items-center justify-content-center">
                            <p class="text-dark text-center text-large col-5 " >"A small river named Duden flows by thir place and supplies it with the necessary regelialia. It is a paradismatic country, in which roasted parts of sentences fly into your mounth"</p>

                            </div>
                            <div class="imagen">
                            <img  src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_960_720.png" alt="" style="width: 3rem; height:3rem; margin-left: calc(-17.5rem + 58%); border-radius:100%  ">
                            </div>                            <strong>Mark Smith</strong>
                            <p>CEO, Founder</p>
                        
                        </div>

                        <div class="col-12 text-center">
                            <h2><span class="nombre-ponentes text-dark justify-content-center  ">Customer Reviews</span></h2>
                            <div class="row align-items-center justify-content-center">
                            <p class="text-dark text-center text-large col-5 " >"A small river named Duden flows by thir place and supplies it with the necessary regelialia. It is a paradismatic country, in which roasted parts of sentences fly into your mounth"</p>
                            </div>

                            <div class="imagen">
                            <img  src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_960_720.png" alt="" style="width: 3rem; height:3rem; margin-left: calc(-17.5rem + 58%); border-radius:100%  ">
                            </div>                            <strong>Mark Smith</strong>
                            <p>CEO, Founder</p>
                        
                        </div>

                        <div class="col-12 text-center">
                            <h2><span class="nombre-ponentes text-dark justify-content-center  ">Customer Reviews</span></h2>
                            <div class="row align-items-center justify-content-center">
                            <p class="text-dark text-center text-large col-5 " >"A small river named Duden flows by thir place and supplies it with the necessary regelialia. It is a paradismatic country, in which roasted parts of sentences fly into your mounth"</p>

                            </div>
                            <div class="imagen">
                            <img  src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_960_720.png" alt="" style="width: 3rem; height:3rem; margin-left: calc(-17.5rem + 58%); border-radius:100%  ">
                            </div>                            <strong>Mark Smith</strong>
                            <p>CEO, Founder</p>
                        
                        </div>

                        
            
            </div>
            
            
                
        </div>

        <div class="row fondo2 justify-content-center ">
                
                <div class="col-auto text-center">
                    <div class="margen">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-thumb-up" width="32" height="32" viewBox="0 0 24 24" stroke-width="1.5" stroke="#ff9300" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M7 11v8a1 1 0 0 1 -1 1h-2a1 1 0 0 1 -1 -1v-7a1 1 0 0 1 1 -1h3a4 4 0 0 0 4 -4v-1a2 2 0 0 1 4 0v5h3a2 2 0 0 1 2 2l-1 5a2 3 0 0 1 -2 2h-7a3 3 0 0 1 -3 -3" />
                    </svg> 
                    
                    </div>
                </div>
                <div>Copies Solid
                <h1 class="text-dark">23,500</h1>
                </div>
                
                <div class="col-auto text-center">
                    <div class="margen">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check" width="32" height="32" viewBox="0 0 24 24" stroke-width="1.5" stroke="#ff9300" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                    </svg>
                    
                    </div>
                </div>
                <div>Copies Solid
                <h1 class="text-dark">23,500</h1>
                </div>
                <div class="col-auto text-center">
                    <div class="margen">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-bookmark" width="32" height="32" viewBox="0 0 24 24" stroke-width="1.5" stroke="#ff9300" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 4h6a2 2 0 0 1 2 2v14l-5 -3l-5 3v-14a2 2 0 0 1 2 -2" />
                    </svg>
                    
                    </div>
                </div>
                <div>Copies Solid
                <h1 class="text-dark">23,500</h1>
                </div>
                       <div class="col-auto text-center">
                    <div class="margen">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-heart" width="32" height="32" viewBox="0 0 24 24" stroke-width="1.5" stroke="#ff9300" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" />
                    </svg>
                    
                    </div>
                </div>
                <div>Copies Solid
                <h1 class="text-dark">23,500</h1>
                </div>
                


               
        </div>

        <hr class="fondo3">
        

        <div class="row" style="margin-top: 6rem;">
            <div class="col-xl-6 col-md-12">
                <img class="author-img" src="https://www.shutterstock.com/image-photo/head-shot-thoughtful-serious-man-600nw-2103448940.jpg" alt="" >
            </div>
            <div class="col-xl-6 col-md-12">
                <p> Know More About Athor</p>
                <h1 class="text-dark">Yasin Arafat <span class="text-danger" style="font-size: small;">-Technical Writer</span></h1>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Qui deleniti, unde minus doloribus ratione dolorem dolor, fuga hic velit adipisci nemo voluptates! Exercitationem ducimus odit consequatur, qui fugiat libero autem.</p>
                <img src="https://media-cldnry.s-nbcnews.com/image/upload/t_fit-1500w,f_auto,q_auto:best/rockcms/2023-03/Firma-cirugia-51f1c7.jpg" alt="" style="width: 10rem; height:8rem; margin-top:-1.5rem">
                <p>Follow me: 

                    <a href="">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-facebook-filled" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 2a1 1 0 0 1 .993 .883l.007 .117v4a1 1 0 0 1 -.883 .993l-.117 .007h-3v1h3a1 1 0 0 1 .991 1.131l-.02 .112l-1 4a1 1 0 0 1 -.858 .75l-.113 .007h-2v6a1 1 0 0 1 -.883 .993l-.117 .007h-4a1 1 0 0 1 -.993 -.883l-.007 -.117v-6h-2a1 1 0 0 1 -.993 -.883l-.007 -.117v-4a1 1 0 0 1 .883 -.993l.117 -.007h2v-1a6 6 0 0 1 5.775 -5.996l.225 -.004h3z" stroke-width="0" fill="currentColor" /></svg>
                    </a>

                    <a href="">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-twitter" width="24" height="24" viewBox="0 0 24 24" stroke-width="2.5" stroke="#000000" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M22 4.01c-1 .49 -1.98 .689 -3 .99c-1.121 -1.265 -2.783 -1.335 -4.38 -.737s-2.643 2.06 -2.62 3.737v1c-3.245 .083 -6.135 -1.395 -8 -4c0 0 -4.182 7.433 4 11c-1.872 1.247 -3.739 2.088 -6 2c3.308 1.803 6.913 2.423 10.034 1.517c3.58 -1.04 6.522 -3.723 7.651 -7.742a13.84 13.84 0 0 0 .497 -3.753c0 -.249 1.51 -2.772 1.818 -4.013z" />
                    </svg>
                    </a>

                    <a href="">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-linkedin" width="24" height="24" viewBox="0 0 24 24" stroke-width="2.5" stroke="#000000" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                    <path d="M8 11l0 5" />
                    <path d="M8 8l0 .01" />
                    <path d="M12 16l0 -5" />
                    <path d="M16 16v-3a2 2 0 0 0 -4 0" />
                    </svg>
                    </a>

                    <a href="">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-pinterest" width="24" height="24" viewBox="0 0 24 24" stroke-width="2.5" stroke="#000000" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M8 20l4 -9" />
                    <path d="M10.7 14c.437 1.263 1.43 2 2.55 2c2.071 0 3.75 -1.554 3.75 -4a5 5 0 1 0 -9.7 1.7" />
                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                    </svg>
                    </a>
                    </p>
            </div>
            
        </div>


        <div class="row mt-5">
            <div class="col-12">
                <h1 class="text-center text-dark"> Frequently Asked Questions</h1>
                <p class="text-center">Whether you have questions or you would just to say hello, contact us. Lorem ipsum, dolor sit amet consectetur adipisicing elit. Temporibus.Lorem ipsum dolor sit amet consectetur, adipisicing elit. Beatae.</p>
            </div>
        </div>



        <div class="row mt-4 align-items-center justify-content-center">

            <div class="col-10 accordion" id="Questions">
                <div class="accordion-item ">
                    <h1 class="acordion-header" id="encabezado1">
                        <button class="accordion-button btn collapsed w-100  d-flex " 
                                type="button"
                                data-toggle="collapse" 
                                data-target="#Elemento1" 
                                aria-expanded="false" 
                                aria-controls="Elemento1">
                                How to contact with Custumer Service?
                        </button>
                    </h1>
                    <div id="Elemento1" 
                            class="collapse accordion-collapse" 
                            aria-labelledby="encabezado1"
                            data-parent="#Questions">
                        <div class="accordion-body">
                            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Id, aperiam!</p>
                        </div>
                    </div>
                </div>
                <hr>

                <div class="accordion-item ">
                    <h1 class="acordion-header" id="encabezado2">
                        <button class="accordion-button btn collapsed w-100  d-flex " 
                                type="button"
                                data-toggle="collapse" 
                                data-target="#Elemento2" 
                                aria-expanded="false" 
                                aria-controls="Elemento2">
                                New update fixed all bug and issues?

                        </button>
                    </h1>
                    <div id="Elemento2" 
                            class="collapse accordion-collapse" 
                            aria-labelledby="encabezado2"
                            data-parent="#Questions">
                        <div class="accordion-body">
                            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Id, aperiam!</p>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="accordion-item ">
                    <h1 class="acordion-header" id="encabezado3">
                        <button class="accordion-button btn collapsed w-100  d-flex " 
                                type="button"
                                data-toggle="collapse" 
                                data-target="#Elemento3" 
                                aria-expanded="false" 
                                aria-controls="Elemento3">
                                Website response taking time, how to improve?
                        </button>
                    </h1>
                    <div id="Elemento3" 
                            class="collapse accordion-collapse" 
                            aria-labelledby="encabezado3"
                            data-parent="#Questions">
                        <div class="accordion-body">
                            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Id, aperiam!</p>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="accordion-item ">
                    <h1 class="acordion-header" id="encabezado4">
                        <button class="accordion-button btn collapsed w-100  d-flex " 
                                type="button"
                                data-toggle="collapse" 
                                data-target="#Elemento4" 
                                aria-expanded="false" 
                                aria-controls="Elemento4">
                                How to purchase the book online?
                        </button>
                    </h1>
                    <div id="Elemento4" 
                            class="collapse accordion-collapse" 
                            aria-labelledby="encabezado4"
                            data-parent="#Questions">
                        <div class="accordion-body">
                            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Id, aperiam!</p>
                        </div>
                    </div>
                </div>
               <hr>


                
            </div>
            <div class="justify-content-center mt-3 col-auto btn-radius mb-4" ;>
                <button class="btn btn-main rounded-pill" >GET IT NOW ON AMAZON</button>

                </div>
        </div>

    </div>
   
</section>

<script>
    $( document ).ready(function() {
	
		$('.carousel').owlCarousel({
			loop:true,
			// margin:50,
			nav:true,
			/* autoplay:true, */
			slideTransition: 'linear',
			/* autoplayTimeout: 3000,
			autoplaySpeed: 3000, */
			/* autoplayHoverPause:true, */
			navText: [" ", " "],
			responsive:{
				1000:{
					items:1
				},
                300:{
                    items:1
                },
                412:{
                    items:1
                }
			
			},
		});
		
	
		
	});
   
    
  </script>