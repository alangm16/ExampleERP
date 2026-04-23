app.controller("busqueda_controller", ['$scope', '$compile', '$window', '$http','$document', function($scope,$compile,$window,$http,$document){


 	// Inicializa GUI
 	$scope.init = function () {
 		console.log("AngularJS OK en busqueda");
 		console.log("Yeah "+categoria_select);
 		if (categoria_select != "") {
 			$("#categoria-select").text(categoria_select);
 		}
 	}
 
 	$scope.cambiar_categoria = function (categoria, actual) {
 		if (categoria == actual) {
 			
 		} else {
			var params = { b:$("#txt-busqueda").val(), c:categoria , p1:$("#pmin").text().substring(2, 10), p2:$("#pmax").text().substring(2, 10) };
 			var str = jQuery.param( params );
	 		location.href = "./catalogo?" + str;
 		}
 	}

	$scope.reelanzar_busqueda_menu = function (categoria) {
 		var params = { b:$("#txt-busqueda").val(), c:categoria };
		var str = jQuery.param( params );

		location.href = "./catalogo?" + str;
	}

 }]);

function parser(value){
	value = value.split(',');
	value = value.join('');
	return parseInt(value);
}

console.log(response_data)

response_data.sort((e1, e2) => {
	if (parser(e1.PRECIO) > parser(e2.PRECIO)) {
    	return 1;
	}
	if (parser(e1.PRECIO) < parser(e2.PRECIO)) {
		return -1;
	}
	return 0;
})

let min = document.getElementById('min');
let max = document.getElementById('max');
let min_l = document.getElementById('pmin');
let max_l = document.getElementById('pmax');

min.max = parser(response_data[response_data.length - 1].PRECIO) + 100;
max.max = parser(response_data[response_data.length - 1].PRECIO) + 100;

min.onchange = () => slideChanges();
max.onchange = () => slideChanges();
slideChanges();

function slideChanges() {
	if(parseInt(min.value) <= parseInt(max.value)){
		min_l.innerText = '$ ' + min.value;
		max_l.innerText = '$ ' + max.value;
	}
	else {
		max_l.innerText = '$ ' + min.value;
		min_l.innerText = '$ ' + max.value;
	}
}

console.log(parser(response_data[response_data.length - 1].PRECIO) + 100)

function reelanzar_busqueda (categoria) {
	var params = { b:$("#txt-busqueda").val(), c:categoria, p1:$("#pmin").text().substring(2, 10), p2:$("#pmax").text().substring(2, 10) };
	var str = jQuery.param( params );
	location.href = "./catalogo?" + str;
}
function paginationCh(categoria, pagina){
	if(categoria == "111111"){categoria = "";}
	var params = { b:$("#txt-busqueda").val(), c:categoria, p1:$("#pmin").text().substring(2, 10), p2:$("#pmax").text().substring(2, 10), pag: pagina };
	var str = jQuery.param( params );
	location.href = "./catalogo?" + str;
}

function addProducto(id){
	let producto = {ID: id, CANTIDAD: 1};
	bus.$emit('add-to-carrito',JSON.stringify(producto));
}