// iconos.js
const fuentes=["roboto-text","roboto-serif-text"];

/*Justificar*/ 
document.addEventListener("DOMContentLoaded", function () {
  configurarJustificacion();
});

function configurarJustificacion() {
  if (typeof getCookie !== 'undefined') {
    justify({justificar:getCookie("justTexto") === "true"});
  }
}

function justificarTexto() {
  if (typeof getCookie === 'undefined' || typeof setCookie === 'undefined') {
    return; // No ejecutar si las funciones de cookies no están disponibles
  }
  
  const justificar = getCookie("justTexto") === "true";
  justify({justificar:!justificar});
  const nuevaJustificacion = justificar ? "false" : "true";
  setCookie("justTexto", nuevaJustificacion, 15);
  console.log("Texto justificado a:", nuevaJustificacion === "true" ? "Justificado" : "Alineado a la izquierda");
  
  // Actualizar el estado en Vue si existe
  if (typeof appNav !== 'undefined' && appNav) {
    appNav.actualizarEstadoJustificacion();
  }
}

function justify({justificar}){
  const elemento = document.getElementById("contText") || document.querySelector(".article");
  if (!elemento) {
    console.error("No se encontró el contenedor del artículo en ninguna de las vistas.");
    return;
  }

  if(justificar){
    elemento.classList.add("justified-text")
    elemento.classList.remove("not-justified-text")
  }else{
    elemento.classList.add("not-justified-text")
    elemento.classList.remove("justified-text")
  }
}

// Cambiar fuente

document.addEventListener("DOMContentLoaded", function () {
  let actualFont = getCookie("cambioFuente");
  actualFont = actualFont ? parseInt(actualFont) : 0;
  changeFont({fontFamily: fuentes[actualFont]});
});

function cambiarFuente() {
  // Recuperar el índice de la fuente actual desde las cookies o establecer en 0 si no existe
  let actualFont = getCookie("cambioFuente");
  actualFont = actualFont ? parseInt(actualFont) : 0;
  actualFont++; 
  actualFont = actualFont >= fuentes.length ? 0 : actualFont; 

  Vue.nextTick(() => {
    changeFont({fontFamily: fuentes[actualFont]});
  });

  // Guardar la fuente seleccionada en una cookie
  setCookie("cambioFuente", actualFont, 15);
}

function changeFont({fontFamily}) {
  const editor = document.getElementById("contText");
  const contenidoArticulo = document.getElementById("contenidoArticulo");

  if (editor) {
      editor.classList.remove(...fuentes);
      editor.classList.add(fontFamily);
  }
  if (contenidoArticulo) {
    contenidoArticulo.classList.remove(...fuentes);
    contenidoArticulo.classList.add(fontFamily);
  }
}
function getQueryParams(name){
  let search = window.location.search;
  let queries =new URLSearchParams(search);
  if(!queries.has(name)){
  return;
  }
  return queries.get(name);
}  

function cambiarImagen() {
  // Verificar si estamos en la vista de creación de artículos
  const edit = (this.getQueryParams('edit')==='true') || window.location.pathname.endsWith('/crear-articulo')?true:false;
  if (edit) {
    let editor = document.getElementById("editor");
    // En la vista de crear-articulo
    console.log("Estamos en la vista de crear-articulo.");
    
    // Manejar imágenes en <figure>
    const imagenes = editor.getElementsByTagName("figure");
    for (let i = 0; i < imagenes.length; i++) {
      let imagen = imagenes[i].querySelector('img');
      let btn = imagenes[i].querySelector('button'); 
      if (imagen) { 
        if (getCookie("ocultarImagen") == "true") {
          imagen.classList.remove("none");
          if (btn) {
            btn.textContent = 'Ocultar imagen'; 
          }
        } else {
          imagen.classList.add("none"); 
          if (btn) {
            btn.textContent = 'Mostrar imagen';
          }
        }
      }
    }

    // Manejar imágenes en <p> (imágenes inline)
    const imagenesEnP = editor.querySelectorAll("p img");
    for (let i = 0; i < imagenesEnP.length; i++) {
      let imagen = imagenesEnP[i];
      let parentP = imagen.parentElement;
      let btn = parentP ? parentP.querySelector('.btn-ocultar') : null;
      if (imagen && parentP && parentP.classList.contains('has-image')) {
        if (getCookie("ocultarImagen") == "true") {
          imagen.classList.remove("none");
          parentP.style.minWidth = '';
          if (btn) {
            btn.textContent = 'Ocultar imagen';
          }
        } else {
          const imageWidth = imagen.offsetWidth || imagen.getBoundingClientRect().width;
          if (imageWidth > 0) {
            parentP.style.minWidth = imageWidth + 'px';
          }
          imagen.classList.add("none");
          if (btn) {
            btn.textContent = 'Mostrar imagen';
          }
        }
      }
    }
  } else {
    // En la vista de artículo
    console.log("Estamos en la vista de artículo.");
    let contenidoArticulo = document.getElementById("contenidoArticulo");
    if (!contenidoArticulo) {
      console.error("No se encontró el contenedor de contenido del artículo.");
      return;
    }
    
    // Manejar imágenes en <figure>
    const imagenes = contenidoArticulo.getElementsByTagName("figure");
    for (let i = 0; i < imagenes.length; i++) {
      let imagen = imagenes[i].querySelector('img');
      let btn = imagenes[i].querySelector('button');
      if (imagen) {
        if (getCookie("ocultarImagen") == "true") {
          imagen.classList.remove("none");
          if (btn) {
            btn.textContent = 'Ocultar imagen';
          }
        } else {
          imagen.classList.add("none");
          if (btn) {
            btn.textContent = 'Mostrar imagen';
          }
        }
      }
    }

    // Manejar imágenes en <p> (imágenes inline)
    const imagenesEnP = contenidoArticulo.querySelectorAll("p img");
    for (let i = 0; i < imagenesEnP.length; i++) {
      let imagen = imagenesEnP[i];
      let parentP = imagen.parentElement;
      let btn = parentP ? parentP.querySelector('.btn-ocultar') : null;
      if (imagen && parentP && parentP.classList.contains('has-image')) {
        if (getCookie("ocultarImagen") == "true") {
          imagen.classList.remove("none");
          parentP.style.minWidth = '';
          if (btn) {
            btn.textContent = 'Ocultar imagen';
          }
        } else {
          const imageWidth = imagen.offsetWidth || imagen.getBoundingClientRect().width;
          if (imageWidth > 0) {
            parentP.style.minWidth = imageWidth + 'px';
          }
          imagen.classList.add("none");
          if (btn) {
            btn.textContent = 'Mostrar imagen';
          }
        }
      }
    }
  }
  let nuevaOcultacion = getCookie("ocultarImagen") == "true" ? "false" : "true";
  setCookie("ocultarImagen", nuevaOcultacion, 15);
}
var fuenteTama = [0,1.5,2];
//Funcion para cambiar el tamaño de fuente del articulo
function cambiarTamaño(){

  if(getCookie("fontSize") == ""){
    setCookie("fontSize",1,15);
  }
  var sz = getCookie("fontSize");
  if(sz > 2){
    sz = 0;
  }

  let articulo = document.getElementById("contenidoArticulo");
  let parrafos = articulo.querySelectorAll("p, strong, h1, h2, h3, h4, h5, li, ul, text");

  if(sz == 0){
    parrafos.forEach( function(parrafo){
      parrafo.style.fontSize = "";
    })
  }else{
    parrafos.forEach( function(parrafo){
      //let element = document.querySelector(e);
      parrafo.style.fontSize = "";
      var act = window.getComputedStyle(parrafo).fontSize;
      var nuevoTamm = parseFloat(act) * fuenteTama[sz];
      //console.log(nuevoTamm);
      parrafo.style.fontSize = nuevoTamm + "px";
      //parrafo.style.fontSize = fontSizes[i];
    })
  }
  sz ++;
  setCookie("fontSize",sz,15);

  
}

function handleImagenes(e,image){
    const elRef=image.querySelector('img');

    if(elRef.classList.contains('none')){
        elRef.classList.remove('none');
        e.target.textContent="Ocultar imagen";
        
        if(image.tagName === 'P' && image.classList.contains('has-image')){
            image.style.minWidth = '';
        }
    }else{
        if(image.tagName === 'P' && image.classList.contains('has-image')){
            const imageWidth = elRef.offsetWidth || elRef.getBoundingClientRect().width;
            if(imageWidth > 0){
                image.style.minWidth = imageWidth + 'px';
            }
        }
        elRef.classList.add('none');
        e.target.textContent="Mostrar imagen";
    }
}


function getCookie(nombreCookie) {
  let nombre = nombreCookie + "=";
  let decodedCookie = decodeURIComponent(document.cookie);
  let ca = decodedCookie.split(';');
  for(let i = 0; i < ca.length; i++) {
    let c = ca[i];
    while (c.charAt(0) == ' ') {
      c = c.substring(1);
    }
    if (c.indexOf(nombre) == 0) {
      return c.substring(nombre.length, c.length);
    }
  }
  return "";
}

function setCookie(nombreCookie, valor, duracion) {
  const d = new Date();
  d.setTime(d.getTime() + (duracion * 24 * 60 * 60 * 1000));
  let expira = "expires=" + d.toUTCString();
  document.cookie = nombreCookie + "=" + valor + ";" + expira + ";path=/";
}

  function showButtons(){
    document.getElementById("botonDropdown").classList.toggle("show");
  }

  window.onclick = function(event) {
    if (!event.target.matches('.dropMenu')) {
      var dropdowns = document.getElementsByClassName("dropdown-menu");
      var i;
      for (i = 0; i < dropdowns.length; i++) {
        var openDropdown = dropdowns[i];
        if (openDropdown.classList.contains('show')) {
          openDropdown.classList.remove('show');
        }
      }
    }
  }
