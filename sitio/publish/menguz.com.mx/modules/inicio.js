app.controller("inicio_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){
 	// Inicializa GUI
 	$scope.init = function () {
        console.log("AngularJS OK");      
 	}
 }]);

 

function addProducto(id){
	let producto = {ID: id, CANTIDAD: 1};
	bus.$emit('add-to-carrito',JSON.stringify(producto)); 
    
}
 
function suscribirse () {
    if(document.getElementById('newsletter-input').value == '')
        return 0;
    fetch(global_apiserver + "/public/website/subscriptor/",{
        method: 'POST',
        body: JSON.stringify({EMAIL: document.getElementById('newsletter-input').value}),
        headers: {'token': token}
    }).then(res=>res.json()).then(res=>{
        document.getElementById('newsletter-input').value = ''
        if(res.response == 'success')
            Swal.fire(
              '¡Gracias por registrarte!',
              'Tu registro ha sido exitoso',
              'success'
            );
        else if(res.response == 'error')
            Swal.fire(
              'Correo registrado',
              'Al parecer, este correo ya ha sido registrado anteriormente',
              'error'
            );
    }).catch(err => {
        Swal.fire(
            'Error',
            'Al parecer, se ha producido un error. Por favor, intenta de nuevo más tarde',
            'question'
        );
    })
}

function verMas () {
    //cambiar clase al hacer click
    var element = document.getElementById('ver-mas');
    if(element.classList.contains('limit-p'))
        element.classList.remove('limit-p');
    else
        element.classList.add('limit-p');
}