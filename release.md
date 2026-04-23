<!-- // Version de panel
    // Bacth
    // Sprint
    // Release -->
- v2.4.3.1
- Merge de rama release pasada a master
- Describir cambios en changelog/database y hacer push
- Integrar ramas
	* Si las ramas son FFL, Tortilla, Buzz, Golfhub deben venir con un previo QA de Roy
- Liberar rama a QA
	* Agregar cambios en database QA
- Hacer smoke test
	- Revisar el número de versión en QA
	- Login en panel
		https://qa.clevercloudapp.com/
	- Revisar tortilla:
		https://qa.clevercloudapp.com/sitio/publish/tortillademaiz.org/
	- Revisar FFL:
		https://qa.clevercloudapp.com/sitio/publish/foodforlifeinstitute.com/
	- Revisar Treceinversiones:
		https://qa.clevercloudapp.com/sitio/publish/treceinversiones.com/
	- Revisar Buzz:
		https://qa.clevercloudapp.com/sitio/publish/buzzmexico.com/cvhnotebooks
		https://qa.clevercloudapp.com/sitio/publish/buzzmexico.com/restaurantes
		https://qa.clevercloudapp.com/sitio/publish/buzzmexico.com/hijas-pedregal
		https://qa.clevercloudapp.com/sitio/publish/buzzmexico.com/c/omar-mobarak
		https://qa.clevercloudapp.com/sitio/publish/buzzmexico.com/hey_moba
	- Proyectos de VND
	- Ver ventas de dia anterior SS
	- Registrar venta POS
- Agregar cambios en database (SQL) en PROD (DEMO)
- Programar liberación a PROD
- Smoke Test en PROD
	- Revisar el número de versión en PROD
	- Login en panel
		https://clevercloudapp.com/
	- Revisar tortilla:
		https://fundaciontortilla.org/
	- Revisar FFL:
		https://foodforlifeinstitute.com/
	- Revisar Treceinversiones:
		https://treceinversiones.com/
	- Revisar Buzz:
		https://hola.buzz/cvhnotebooks
		https://hola.buzz/restaurantes
		https://hola.buzz/hijas-pedregal
		https://hola.buzz/c/omar-mobarak
		https://hola.buzz/hey_moba
		https://hola.buzz/c/guillermo-wulf
	- Proyectos de VND
	- Ver ventas de dia anterior SS
	- Ver productos en punto de venta e inventario
	- Ver ventas de ayer en El Desastre
- Enviar por slack los cambios del changelog
