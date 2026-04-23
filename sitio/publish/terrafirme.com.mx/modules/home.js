app.controller("home_controller", [
  "$scope",
  "$compile",
  "$window",
  "$http",
  "$document",
  function ($scope, $compile, $window, $http, $document) {
    // Inicializa GUI
    $scope.barra_favoritos = JSON.parse(localStorage.getItem("favoritos"));


    $scope.init = function () {
      $scope.checkFavoritos();
    };


    $scope.checkFavoritos = function () {
      let favoritosID = JSON.parse(localStorage.getItem("favoritosID"));
      if (favoritosID.length > 0) {
        favoritosID.forEach((item) => {
          if (document.getElementById("liked_" + item) != null) {
              document.getElementById("liked_" + item).classList.add("liked");
            }
        });
      }
    };


    $scope.btn_add_favoritos = function (_id) {
      let aux = JSON.parse(localStorage.getItem("tempItems"));
      let favoritos = JSON.parse(localStorage.getItem("favoritos"));
      let favoritosID = JSON.parse(localStorage.getItem("favoritosID"));
      if (favoritos === null) {
        favoritos = [];
      }
      if (favoritosID === null) {
        favoritosID = [];
      }
      if (!inArray(_id, favoritosID)) {
        aux.forEach((item) => {
          if (String(item.DATOS_GENERALES_PRODUCTO.ID) === String(_id)) {
            let element = {
              id: item.DATOS_GENERALES_PRODUCTO.ID,
              image: item.DATOS_GENERALES_PRODUCTO.IMAGEN,
              name: item.DATOS_GENERALES_PRODUCTO.NOMBRE,
              price: item.DATOS_GENERALES_PRODUCTO.PRECIO,
            };
            favoritosID.push(_id);
            localStorage.setItem("favoritosID", JSON.stringify(favoritosID));
            favoritos.push(element);
            localStorage.setItem("favoritos", JSON.stringify(favoritos));
          }
        });
      } else {
        let auxFavoritosID = [];
        let auxFavoritos = [];
        console.log(_id)
        favoritosID.forEach(item =>{
          if (item !== _id) {
            auxFavoritosID.push(item);
          }
        })
        favoritos.forEach(item =>{
          if (String(item.id) !== String(_id)) {
            auxFavoritos.push(item);
          }
        })
        localStorage.setItem("favoritosID", JSON.stringify(auxFavoritosID));
        localStorage.setItem("favoritos", JSON.stringify(auxFavoritos));
      }
     window.location.reload();
      $scope.barra_favoritos = JSON.parse(localStorage.getItem("favoritos"));
    };


    $scope.limpiarFavoritos = function (){
      localStorage.removeItem("favoritosID");
      localStorage.removeItem("favoritos");
      window.location.reload();
    }


    $scope.eliminarFavoritos = function (id){
      let favoritos = JSON.parse(localStorage.getItem("favoritos"));
      let favoritosID = JSON.parse(localStorage.getItem("favoritosID"));
      let auxFavoritosID = [];
      let auxFavoritos = [];
      favoritosID.forEach(item =>{
        if (String(item) !== String(id)) {
          auxFavoritosID.push(item);
        }
      })
      favoritos.forEach(item =>{
        if (String(item.id) !== String(id)) {
          auxFavoritos.push(item);
        }
      })
      localStorage.setItem("favoritosID", JSON.stringify(auxFavoritosID));
      localStorage.setItem("favoritos", JSON.stringify(auxFavoritos));
      window.location.reload();
    }

    $scope.btn_buscar = function (){
      var params = {
        "cat":$( "div.search-type" ).find( "label.active" ).text(), 
        "tip":$("a.chosen-single").find("span").html(), 
        "min":$("#minPrecio").val().replaceAll(',',''), 
        "max":$("#maxPrecio").val().replaceAll(',',''),
        "dir":$("#autocomplete-input").val()
      };
      var str_params = jQuery.param(params);
      window.location.href = "./busqueda?"+str_params;

    }

  },
  ]);
function inArray(needle, haystack) {
  if (haystack.length > 0) {
    let length = haystack.length;
    for (let i = 0; i < length; i++) {
      if (haystack[i] === needle) return true;
    }
  }
  return false;
}

              $("#minPrecio").on({
                          "focus": function(event) {
                            $(event.target).select();
                          },
                          "keyup": function(event) {
                            $(event.target).val(function(index, value) {
                              return value.replace(/\D/g, "")
                                .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ",");
                            });
                          }
                        });

            $("#maxPrecio").on({
                          "focus": function(event) {
                            $(event.target).select();
                          },
                          "keyup": function(event) {
                            $(event.target).val(function(index, value) {
                              return value.replace(/\D/g, "")
                                .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ",");
                            });
                          }
                        });
