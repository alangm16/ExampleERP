app.controller("inicio_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){

    $scope.obj_suscriptor;

    // Inicializa GUI
    $scope.init = function () {
        console.log("AngularJS OK");
    }


    $scope.btn_contacto = function(){
        var params = "?";
        toastr.options = {
          "positionClass": "toast-top-center",          
        };
        if ($("#txtNombre").val() == "") { return toastr.error("El campo nombre esta vacío"); }
        if ($("#txtApellido").val() == "") { return toastr.error("El campo apellidos esta vacío"); }
        if ($("#txtEmail").val() == "") { return toastr.error("El campo correo esta vacío"); }
        if ($("#txtTelefono").val() == "") { return toastr.error("El campo telefono esta vacío"); }
        if ($("#txtInstitucion").val() == "") { return toastr.error("El campo institucion esta vacío"); }
        
        let contacto = 0;
        if($('#contacto').is(':checked')){
            contacto = 1;
        }
        let post_data = {
            NOMBRE: $("#txtNombre").val(),
            APELLIDO: $("#txtApellido").val(),
            EMAIL: $("#txtEmail").val(),
            TELEFONO: $("#txtTelefono").val(),
            INSTITUCION: $("#txtInstitucion").val(),
            ROL: $("#selectRol").val(),
            CONTACTO: contacto
        }

        var http_request = {
            method: 'POST',
            url: global_apiserver + "/public/edtech/bhsubscriptor/",
            headers: {
                'token': "99e060813655a41254753b0d7d1c992a",
            },
            data: post_data
        };
        $http(http_request).then(function(response) {
            if(response) { 
                console.log(response);
                $scope.respuesta = response.data;
                if (response.data.response == "success") {
                    //custom_notify("success", "¡Bien!", "Se han enviando tu mensaje. Te responderemos en breve.");
                    //window.open("./gracias-por-tu-mensaje","_self");
                    $("#beyond-hybrid").modal("hide");
                    $("#beyond-hybrid-success").modal("show");
                    $('#txtNombre').val('');
                    $('#txtApellido').val('');
                    $('#txtEmail').val('');
                    $('#txtTelefono').val('');
                    $('#txtInstitucion').val('');
                    $('#txtRol').val('');
                } else if (response.data.response == "error"){
                    //custom_notify("warning", "Advertencia", response.data.mensaje);
                    toastr.warning(response.data.message);
                    console.log(response.data);
                }
            } else {
                console.log("No hubo respuesta");
            }
        }, function(response) {
            console.log("Error al generar petición: " + response);
        });
    }
 }]);
