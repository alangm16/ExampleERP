$(document).ready(function(){
    function getCookie(name) {
        var cookieName = name + "=";
        var decodedCookie = decodeURIComponent(document.cookie);
        var cookieArray = decodedCookie.split(";");
      
        for (var i = 0; i < cookieArray.length; i++) {
          var cookie = cookieArray[i];
      
          while (cookie.charAt(0) === " ") {
            cookie = cookie.substring(1);
          }
      
          if (cookie.indexOf(cookieName) === 0) {
            return cookie.substring(cookieName.length, cookie.length);
          }
        }
      
        return "";
      }
    var nombreUsuario = getCookie("nombre_usuario");
    if (nombreUsuario != ""){
        $.ajax({
            type: "GET",
            url: GLOBAL_APISERVER + "/public/usuarios/instanciasbyemail/?email="+$("input[name='nombre_usuario']").val(),
            dataType: 'json',
            beforeSend: function (xhr) {
                xhr.setRequestHeader ("token", "3bc12641be13c769f9098f6951a8aaec");
            },
            success: function (data){
                $( "select[name='instancia']" ).html('<option selected disabled>-- selecciona una instancia --</option>');
                if (data.data !=  null) {
                    for (var i = 0; i < data.data.length; i++) {
                          $( "select[name='instancia']" ).append( "<option value=\""+data.data[i].HASH+"\">"+data.data[i].TITULO+"</option>");
                      }  
                }
                else{
                    return;
                }
                $("select[name='instancia']").val($("select[name='instancia'] option:eq(1)").val());
                if (data.data.length == 1) { // Si solo hay una instancia se selecciona por default
                    $("select[name='instancia']").val($("select[name='instancia'] option:eq(1)").val());
                }
                // console.log(data.data);
            }
        });
    }
    $( "input[name='nombre_usuario']" ).blur(function() {
        $.ajax({
            type: "GET",
            url: GLOBAL_APISERVER + "/public/usuarios/instanciasbyemail/?email="+$("input[name='nombre_usuario']").val(),
            dataType: 'json',
            beforeSend: function (xhr) {
                xhr.setRequestHeader ("token", "3bc12641be13c769f9098f6951a8aaec");
            },
            success: function (data){
                $( "select[name='instancia']" ).html('<option selected disabled>-- selecciona una instancia --</option>');
                if (data.data !=  null) {
                    for (var i = 0; i < data.data.length; i++) {
                          $( "select[name='instancia']" ).append( "<option value=\""+data.data[i].HASH+"\">"+data.data[i].TITULO+"</option>");
                      }  
                }
                else{
                    return;
                }
                $("select[name='instancia']").val($("select[name='instancia'] option:eq(1)").val());
                if (data.data.length == 1) { // Si solo hay una instancia se selecciona por default
                    $("select[name='instancia']").val($("select[name='instancia'] option:eq(1)").val());
                }
                // console.log(data.data);
            }
        });
    });
});
