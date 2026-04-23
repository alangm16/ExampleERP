<!-- Emogis Significado
✅ Liberado
👀 Revisando
⚠ Problema para liberar ( No se libero)
 -->

# Changelog

Todos los cambios y releases a los diferentes ambientes se irán documentando en este changelog.
# [v2.12.3.5] - 05 de Febrero de 2026
##### BLOGUI
#### abraham/blogui/wellknows-assetlinks-deeplinking
- Implementación de directorio .well-known
- Implementación de archivo assetlinks.json
- Ajuste en htaccess para el manejo de la ruta
- Creación de htaccess para servir el archivo como application/json

# [v2.12.3.4] - 04 de Febrero de 2026
##### CALER
#### blue/qa/caler/v2.8.3.6
- Fix en la generación de las claves para las cotizaciones que empiezan en el rango de 1-9 para que se muestre un 0 antes. Ejemplo: 0126045
- Reordenar las fechas de pago cotizadas (de la más reciente a la más lejana) agrupada por número de personas
- Ajuste en la visualización de los usuarios inscritos, para que se puedan agregar/cambiar
- Fix en la generación de cotización para las personas morales
- https://www.loom.com/share/b6aeef6bd8a94e37bc5849a1cfba275d

##### BLOGUI HOTFIX
#### tanyagu/blogui/web/fix-blocked-CORS
- Fix bloqueo de datos por CORS

##### BUZZ
#### tanyagu/buzz/fix-redes-sociales-duplicadas
- Fix para no permitir el registro duplicado de las redes sociales

##### MEDICINAS ULTRA
#### alavar/Medicinas-ultra/SP-2-2026-modificacion-logo-pestañas-navegadores
- Se agrega el icono del sitio web
- https://www.loom.com/share/4b7cc4ece4a4448d96980ae5157d1a1e

# [v2.12.3.3] - 04 de Febrero de 2026
##### BLOGUI HOT FIX
#### tanyagu/blogui/web/fix-solicitud-insignias
- Fix en la solicitud de las insignias

# [v2.12.3.2] - 03 de Febrero de 2026
##### BLOGUI
#### tanyagu/blogui/web/hot-fix-session
- Corrección en la obtensión de la sesión del usuario para solicitar la insignia

##### FUNDACION ENCUENTOS HOT FIX
#### redteam/encuentos/hotfix
-Fix para el login filtrando activo

# [v2.12.3.1] - 03 de Febrero de 2026
##### MAURTEN
#### redteam/maurten/testing-19012026
-Facturacion
-Tarjetas de regalo
-Editor de características en panel
-Correo por carrito abandonado
-Cambio respuesta en sistema bicarb
-https://www.loom.com/share/7f043d309f7a4a90a000027d3bb5b80a

##### BLOGUI SOPORTE
#### hecmar/blogui/soporte/BLO-SP28-2026-fixes
-Fix banner al ponerse en inactivo no se quita
-Fix buscador en celulares aparece por debajo del banner
-Fix el boton de compartir en la landing aparece en lugares donde no deberia
-fix aparece un scroll raro en la barra de inicio (para ti, explorar, siguiendo) en pantalla mobil
-fix busqueda en tag sin sesion hay un espacio que no deberia en pantalla mobil
-fix el menu de opciones para cerrar sesion en celular la opcion de cerrar sesion se ve cortada
-https://www.loom.com/share/d773b1c287c5434e88526bdda0a99983

##### FUNDACION ENCUENTOS
#### redteam/encuentos/gamificacion
-Gamificación
-https://www.loom.com/share/a7fdf9ce3bbb483994c776ee74e2e501

# [v2.12.2.8] - 31 de Enero de 2026
##### KUBOTIX HOT FIX
#### abraham/kubotix/hotfix-busqueda-clientes-cobros-masivos
- Fix en el filtro de clientes de cobros masivos que solo traía 10 clientes
- Fix en API que sirve los clientes para quitar limitación de 10 datos
- Fix en el selector de clientes que solo traía 10 datos para agregar un cobro masivo

# [v2.12.2.7] - 30 de Enero de 2026
##### MEDICINAS ULTRA HOT FIX
#### abraham/medicinasultra/hotfix-carrusel-textos-desbordados
- Fix que resuelve el problema de los nombres grandes que se desbordan en producción

##### BLOGUI
#### tanyagu/blogui/hotfix-insignias
- Fix solicitud del estado de las insignias

# [v2.12.2.5] - 30 de Enero de 2026
##### BLOGUI
#### tanygu/blogui/web/fix-solicitud-insignia
- Fix en la solicitud de insignias
- https://www.loom.com/share/a7425693a5e94e508e63b72905835986

##### MEDICINAS ULTRA
#### Ramiro/nodum/SP-02-2026-fix-integracion
- Implementación de carrusel de productos en landing en la sección "Algunos de nuestros productos"
- Se agrega animación de carga en tienda para evitar el mensaje "No se encontraron productos" y hacer más intuitiva la espera.
- https://www.loom.com/share/66c73d45051a458f8bed3c8aa69eeebe

# [v2.12.2.4] - 29 de Enero de 2026
##### BLOGUI
#### tanyagu/blogui/web/cambios-pendientes
- Cambios pendientes de Soporte
- Ajuste en la visualización del ícono de verificación en la vista del artículo
- https://www.loom.com/share/3f529e99e3904b41bec497f723691001

# [v2.12.2.3] - 28 de Enero de 2026
##### MAURTEN
#### redteam/maurten/fix-detalles
-fix ver detalles en pedidos
-https://www.loom.com/share/19d8faf38aa44ea2a1bfc9bbaf0c51ff

##### BLOGUI WEB Y SOPORTE
#### tanyagu/blogui/BLO-SP2-2026-correcciones-rama-insignias
- Estadísticas de interacción para cada usuario en Blogui
- Icono de verificación
- Magic Bubble Tutorial: General, Perfil, Bloguiteca
- Rediseño del perfil
- Navegación: Mostrar todos los bloguis de un escritor (del más reciente al más antiguo)
- Validacion de email verificado y telefono para inscribirse en un blogui challenge
- fix al desinscribirse de un challenge las publicaciones también se archivan
- Agregado menu lateral al chat
- fix validaciones para evitar artículos vacíos y borradores en challenges
- fix validación autoguardado para rechazar artículos completamente vacíos
- Agregada nueva notificación por mensajes de chat
- https://www.loom.com/share/7b1cba22d8da4c0fbc9cc59384b1ebd1
- https://www.loom.com/share/3f529e99e3904b41bec497f723691001

##### KUBOTIX
#### kubotix/qa/productos-fixes-v2.12.1.3

- Implementación de directorio de editoriales en inventario.
- Implementación que permite vincular editoriales a un producto.
- Reactivación de libros.
- Posibilidad de marcar productos como agotados.
- Implementación de SKUS automáticos para determinadas instancias con permisos.
- Implementación para campos mínimos de carga de productos
- Filtros de proveedores por entidad federativa
- Entidad federativa por proveedor
- Campos de descuento y días de consignación en por proveedores
- Permitir modificar y eliminar ingresos
- Catálogo para agregar características a los clientes
- Espacio de notas y comentarios por cliente
- Status personalizado por cliente
- Tipo de documento en movimientos financieros: ingresos o egresos
- Datos personalizados de un cliente
- Etiquetas por cliente
- Inventario hotelero con opción de descarga en excel
- https://www.loom.com/share/227db89313d7438f8bccea2926852018
- https://www.loom.com/share/7e3fe6a5b102485a9b17590810be6839
- https://www.loom.com/share/af6a6d1479b44f4f9a9ba6c793b40b42

# [v2.12.2.2] - 23 de Enero de 2026
##### MAURTEN
#### maugar/maurten/fix-metadata
- fix en el tamaño de la metadata, para evitar que sea más larga de lo que openpay puede procesar
- No hay video, solo son cambios en backend

##### FOOD FOR LIFE
#### redteam/testing/sprint-1
- Implementación de secciones editables para landing pages
- Entrega y gestión de tareas en el aula
- https://www.loom.com/share/a44cd48bc0024db49b2365b987a77c10

##### DABAR
#### felavi/dabar/rfc_numtel
- Se agrega el campo RFC , Telefono y Telefono 2 a la tabla
- No hay video, solo son cambios en Backend

##### CALER
#### blue/qa/caler/v2.8.3.4
- Mostrar en el panel de administración la información de cada inscripción realizada, separando o marcando claramente si corresponde a una empresa o a un alumno individual.
- Posibilidad de editar o actualizar la información del registro (por ejemplo, si la empresa decide agregar participantes adicionales más tarde).
- Permitir la búsqueda y filtrado de registros según la modalidad, curso seleccionado, fecha de inscripción, etc.
- Enviar un correo de confirmación al solicitante (empresa o alumno individual) con un resumen de los datos capturados y los siguientes pasos del proceso.
- Como usuario, tendré la posibilidad de apartar mi lugar llenando mis datos o pagando la cotización que solicite
- Como administrador, quiero darle seguimiento a los usuarios que aparten su lugar (llenando sus datos o pagando su cotización)
- Implementar formato correcto de miles con espacio en montos de cotización.
- Fix en la generación de cotizaciones de personas morales
- Ajustar búsqueda de cursos para que sea global y no por página.
- Agregar campo “extensión telefónica” y campo de notas.
- https://www.loom.com/share/2f30cbcde5b846c795e53391e46bac4e
- https://www.loom.com/share/a8d5a818f0bd42b6a6dacadad6ae883b
- https://www.loom.com/share/9e04610cb94348f79413845f5ce0558d
- https://www.loom.com/share/310406a833db485ba3fdfe6b3b3a9982

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.5.5
-Solo se puede publicar en challenges de escritura no de lectura
-No se pueden usar tags de blogui challenges, se tiene que seleccionar el challenge para que se ponga automatico
-No se puede borrar el tag del challenge en el que se participa a menos que quite la seleccion del challenge
-Redireccion de botones en challenge de lectura a un articulo con el tag del challenge de escritura-Removida etiqueta de +18-Añadida etiqueta de Participando en blogui challenge
-Cambio en el link de instagram-Boton de compartir en en landing page
-Arreglado bug en redirección a challenges, no es ?id=, es ?share= y evitado la redirección en javascript void-Conteo de publicaciones corregido en el panel y vista de usuario de challenges, también corregido un problema en las notificaciones, faltaba en challenge_ID
-Fix cambio en el font size de titulos en movil-Cambio en cards de blogui challenge para mostrar participantes y redirigir a las publicaciones
-fix cambio en los botones del modal de un blogui challenge cuando ya estas inscrito-fix interaccion con el menu lateral en celulares en seccion de blogui challenges
-fix cambio en el link para descargar app de blogui en google
-https://www.loom.com/share/6c9675fa509a4319a5c4d31b42f5c27d
-https://www.loom.com/share/95fdd9cc8a4e4818b0f7714d342b6116
-https://www.loom.com/share/d02400a2d38e43fbafd073890ae6fbe3

# [v2.12.2.1] - 19 de Enero de 2026
##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.5.3
-fix tamaño de etiquetado en comentarios-fix estilo de etiqueta activo en challenges
-fix envio de recomendaciones no selecciona todos los usuarios al seleccionar todos
-fix envio de correos de challenge no selecciona todos los usuarios al seleccionar todos
-fix envio de notificaciones internas no selecciona todos los usuarios al seleccionar todos
-fix titulos de los bloguis terminan en una palabra-fix separacion entre icono de notificaciones y tema
-fix menu lateral el blogui challenge esta rosado como si estuviera ahi-fix cambio de icono de bloguiteca al anterior
-fix no se puede ver los likes sin sesion iniciada
-https://www.loom.com/share/7c54a7430eb04214965e86b52e639c7b-https://www.loom.com/share/f25d69e545a24504850f58380461a306

# [v2.12.1.6] - 17 de Enero de 2026
##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.5.2
-fix el autoguardado actualiza que se publico aunque no haya sido asi
-fix logo de blogui mal puesto en el registro version mobil
-fix modal de compartir tiene diseño incorrecto en dark
-fix hay unas cards que al hacer hover el texto cambia de color y parece que se pudiera interactuar con ellas
-fix en el espacio entre el status del blogui y categoría-fix envió de correos de recomendaciones
-Removida la etiqueta donde marca el número de errores en crear articulo-Añadido el menu lateral a los grupos de lectura y blogui challenges
-Fix espacio del menu lateral en celulares
-Si no hay challenge activo el filtro empieza en todos, si hay activos inicia en activos
-https://www.loom.com/share/ac7c00620aa2422092f8c80448623418-https://www.loom.com/share/191eaa64d36d4c668fe0b10375b6f6fe


##### MEDICINAS ULTRA HOT FIX
#### anglun/Medicinas-ultra/SP-1-2026-cambio-texto-proveedores-a-Laboratorios-vista-tienda-fix
- fix que permitirá ver las imagenes en tienda
- fix que permitirá ver las imagenes en el perfil de un producto
- fix en servicios de sincronización que permitirán ya no poner en null la imagen
- fix temporal para archivar los productos que tengan categoría "GASTOS" provenientes del ERP
- https://www.loom.com/share/03ee69a9ac1d42bcb508b2794a5e30fa


# [v2.12.1.5] - 12 de Enero de 2026

##### DOMTECH
#### angver/domtech/gestion-de-calendarios
- Se agrega la vista de gestión de predios y sus funcionalidades- Se agrega la vista de gestión de habitantes y sus funcionalidades
- Se agrega la vista de Gestion de calendarios de pago
- https://www.loom.com/share/4d6ffe2eacc64c04abf4e28b53cf2bbe

##### DABAR
#### redteam/dabar/fix-08-01-2026
- Se corrigió la visualización de información incompleta en el tránsito del módulo correspondiente, ahora se muestra toda la información completa.
- Se corrigió la sección de MS Quervi-Sol.
- Se agregó el filtro de estatus “Cancelada”.
- Se ajustó la visualización de registros cancelados que contienen notas para que se muestren correctamente.
- Se mejoró el manejo de listas con mayor cantidad de registros para una mejor visualización y desempeño.
- Se realizaron ajustes en la fecha de emisión para que los datos se muestren correctamente.
- Se actualizaron textos que decían “pedido” para evitar confusiones en la interpretación.
- Se corrigió la validación de fechas relacionadas con el año 2020.
- Se configuraron todos los campos existentes como obligatorios.
- Se revisó y ajustó el campo de ciudad, que anteriormente quedaba incompleto en algunos casos.
- Se realizaron mejoras visuales en la sección del chofer y pasajero, incluyendo el uso de color rojo para resaltar estados específicos.
- Se evitó la duplicidad del importe en la visualización.
- Se corrigió la visualización de notas asociadas a los registros.
- Se mejoró la compatibilidad visual para dispositivos móviles y tabletas.
- Se ajustó el tamaño y comportamiento de los botones dentro de las listas.
- Se realizaron correcciones en la sección de ruido/errores para evitar comportamientos inesperados.
- Se validó correctamente el manejo de montos mayores a 15,000.
- https://www.loom.com/share/4b10f1f7b7ce48c59930d54d84b65f61

# [v2.12.1.4] - 09 de Enero de 2026

##### MEDICINAS ULTRA / NODUM
#### angur/nodum/SP-26-2025-fixes-etl-ultra
- Se agrega filtro en vista de productos para tener aquellos que no tengan precio o su precio sea 0
- Se agrega filtro en el sitio público para tener filtro de categorías y proveedores separados.
- Servicios y ajustes de backend exclusivo para el sync del ERP del server de Ultra a Nodum
- https://www.loom.com/share/5999cb9ae9cf463a9e5d3e92f25122d5

# [v2.12.1.3] - 06 de Enero de 2026

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.5.1
- Rediseño vista categorías interés
- Ajuste para que al momento de cerrar sesión redirija a la vista del inicio
- Ajustes en la solicitud de nuevos datos
- Fix imágenes en blogui challenges no se ven
- Fix sugerencia de categoría restaurada
- Fix sale un @ al final de un articulo al editarlo
- Fix edad en registro
- https://www.loom.com/share/3d29bd314152465fb40c3d3cfc5d6b75
- https://www.loom.com/share/3082b5f4cee84ca78285134808ff9407

# [v2.12.1.2] - 06 de Emero de 2026

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.5.0
- Mostrar un mensaje si se entra desde celular para descargar la app, dependiendo si es iphone o android es al link que le llevara
- Cambiar para que al editar el perfil y agregar un link solo tengas que poner el usuario y no el link entero
- Notificación por correo de que se publicó el challenge y que está participando
- Se estan subrayando espacios en blanco al final, si subrayo una palabra aveces se subraya debajo
- Esta fallando las menciones en comentarios de vez en cuando, es algo esporádico
- Que solo salga una vez lo de si quiero eliminar un subrayado que no sirve, si le doy a que no que ya no salga de nuevo
- Cambio en banner de challenges dependiendo pagina
- Desde el panel cambiar lo que dice el banner, si llevara texto en boton y a donde llevara
- Fix archivar un blogui desde el panel
- Cambio en categorías de blogui challenge por menú de hamburguesa
- Cambio en filtro de blogui challenge de todos, activos y finalizados
- Notificaciones custom desde panel
- Cambio para el texto de articulo publicado cuando esta vinculado a un challenge
- https://www.loom.com/share/0b88ed5f732b4f22940eb469da0e8d4e
- https://www.loom.com/share/5de68174e73e45d6af5d32e4f9219893

# [v2.12.1.1] - 05 de Emero de 2026

##### Certificados clevercloud
#### sebdi/Fix-certificados
- Fix en validación de certificado por búsqueda de hash

##### FUNCACION FOOD FOR LIFE
### felavi/ffl/flujo_webinars_gratis
- Ya no se fuerza al usuario a registrarse si este desea inscribirse a un webinar gratuito
- El usuario se puede registrar en la plataforma incluso después de haberse inscrito en un curso
- Envío de correo con enlace al grupo de whatsapp
- https://www.loom.com/share/a91374184a9e49429411732791408d10

# [v2.11.5.27] - 23 de Diciembre de 2025

##### DABAR
#### felavi/dabar/fix_supervision_chofer_images
- Trabajo general en DAO para soportar los cambios de la liberación
- Corrección de colores en la interfaz del empacador
- Agregado de nuevos campos en la sección de empacado
- Nuevos campos de empacado incluyen atados, suma, peso total y transporte
- Autocompletado automático de datos de transporte desde catálogo
- Posibilidad de tomar múltiples fotos durante el proceso de empacado
- Marcado visual del pedido como empacado
- Flujo de envío del pedido desde la vista del chofer
- Visualización y captura de fotos por parte del chofer
- Nuevos datos mostrados al chofer: paquete, escáner, tarja, domicilio, entrega y flete
- Campo de número de rastreo opcional
- Posibilidad de actualizar la fecha de envío
- Guardado y envío final del pedido desde la vista del chofer
- Mejora en la vista de supervisión con agregado de horario
- Inclusión de tooltip informativo en supervisión
- Visualización en verde de detalles del pedido en supervisión
- Visualización de fotos del empacador y del chofer en supervisión
- Visualización de datos de transporte, peso, paquetes, cajas y estatus
- Visualización de información de seguro y entrega
- Marcado automático de estatus cuando existen notas en el pedido
- https://www.loom.com/share/762e2d7d7e04422f855275cdfb77e85c

# [v2.11.5.26] - 23 de Diciembre de 2025

##### FOOD FOR LIFE
### felavi/ffl/registro_en_vivo
- Ahora se puede dar un seguimiento en vivo a aquellos usuarios que se inscriban a un curso
- Se puede descargar un archivo .csv con los datos de los usuarios registrados en el curso
- https://www.loom.com/share/0c2f27bb6b644d5e8eef65bae5a99f2b

# [v2.11.5.25] - 23 de Diciembre de 2025

##### BLOGUI
#### blue/qa/blogui/web/v2.8.6.5
- Rediseño de login page
- Grupos de lectura
- https://www.loom.com/share/6f3d74828ec645d1b8ea39ddd32a09bb
- https://www.loom.com/share/7f723ee50237405e8e348adf7e113dd6

##### CLEVER CLOUD
### valnav/clever/indexnav
- Fix de elementos en el lefnav, mostrando elementos del topnav
- https://www.loom.com/share/8048391753574945a01320510a53df11

# [v2.11.5.24] - 19 de Diciembre de 2025

##### FUNDACION EN CUENTOS
#### jafmez/encuentos/encuesta-satisfaccion_v_2.0
- Se arreglaron errores en el reproductor de video, el cual continuaba reproduciendo aun después de haber sido cerrado
- Se pueden descargar las encuestas de satisfacción incluso si el status es inactivo
- https://www.loom.com/share/7da589ef610c4d2f86247670606035e3

##### KUBOTIX / LIBROTFS FIX
#### anglun/Kubotix/SP-23-2025-FIX-producto-libro-perfil
- Se arregla el error que juntaba en el gráfico del perfil de producto todas las ventas de los almacenes en uno solo.
- Ajuste de backend solamente.

# [v2.11.5.23] - 17 de Diciembre de 2025

##### LABSIN
#### anglun/labsin/SP-23-2025-Incidencias-RQ
- Prellenado de la cantidad recibida en la entrada de mercancía
- Implementación para poder recibir de un mismo producto más de un lote con diferentes fechas de caducidad
- Implementación de reporte de incidencias y seguimiento de requisiciones
- https://www.loom.com/share/b9e500a9771f4ff78509d0af6f5e0b02

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.4.9
-Añadido asistente para envio de correos de nuevo challenge como el de recomendaciones
-En tema claro queda más abajo las blogui cards y la barra de categorías en modo claro en mis-artículos e inicio.
-En móvil, la foto de perfil se vuelve ovalada y en algunos casos las blogui cards se distorsionan.
-En crear-artículo y editar, la barra de publicar tapa al menu lateral
-Cambio en la seccion de Como participar? de blogui challenge para poner un boton y cambiar el signo de ayuda
-Flashazo del modal de terminos y condiciones al entrar en registro
-En celulares de 360 de ancho la palabra "Conectando" en el inicio se sale del padding y se ve raro
-Al querer copiar el enlace al compartir un blogui en el inicio se supone que surge una alerta, pero esta sale por debajo del header.
-Problema con notificaciones, el seccionado de algunas sale mal.
-Header restaurado en la landing page
-Buscador de header en landing sin sesión oculto y quitado el que parecía boton en el inicio de la landing
-Ahora se puede quitar lo de inspirarse con blogui challenge al escribir un articulo
-En web movil se ven muy pequeños los títulos de los Bloguis (25 cortos 22 largos)
-Bloguitteca: los bookmarks y highlights deben de ir hasta arriba los nuevos.
-Algunas veces el highlight no se quita al darle eliminar
-La redirección desde bloguiteca a un highlight a veces falla debido a los marcadores
-En highlights con texto cambiado por el autor saldra una notificacion para removerlo
-Cambio en la frase de Escribe tu blogui aqui por "Empieza a escribir tu blogui aquí; tu mejor anécdota es una excelente idea para un blogui."
-Cambio en banner de ganador para que salga siempre
-Cambio en el banner de ganador para al cerrarlo poder seleccionar solo ocultarlo o ya no verlo mas
-Cambio en el orden de la informacion general y los ganadores en el modal de los challenge
-Fix cards de articulos vacias y perfil en undefined
-Fix de imagenes en articulos.
-Cambio en el espaciado al escribir un blogui, salia muy abajo y ahora se escribira un poco mas en medio
-Cambio en el autocorrector, las sugerencias saldran con click derecho y el click izquierdo actuara normal
-fix comentarios de app se ven mal en web
-Inscribirte a un blogui challenge te redirecciona a crear articulo ya con el challenge y el tag seleccionados
-Si le das inscribirte a un blogui challenge y no estas logeado te redirige al login y luego te devuelve a los challenges
-https://www.loom.com/share/55da85a876d14f3599c2568ff35a8891
-https://www.loom.com/share/d6efc5d15d4a48afb916f6693a0b8a53
-https://www.loom.com/share/849e3a06cf3a465086f27365ebfe375f

# [v2.11.5.22] - 16 de Diciembre de 2025

##### DABAR
#### felavi/clever/fix_header_ayuda.
- Se corrigió un error al intentar reproducir un video de loom, el cual impedía su reproducción
- https://www.loom.com/share/d1966b715b6e4be1870acf3c7f199934

##### DABAR
#### felavi/dabar/fix_ventas_supervision
- Se eliminó la columna de fecha actual, y se cambió por la de última modificación
- Se agregó la columna de folio anterior
- https://www.loom.com/share/ce23427f626c49c5bfd15dadba7cb4e4

##### DABAR
#### valnav/Dabar/view_empacador
- Se agrega la vista de chofer
- Se agrega una vista para el empacador
- https://www.loom.com/share/49c8f33bbdd84849a953bd86629b5d6f

##### DABAR
#### felavi/dabar/endpoints_script_time-range-extension
- Se sobrescribió la lógica de recálculo de prioridades, para tomar una ventana de 6 días hábiles hacia atrás
- Se ajustó la lógica de todos_pedidos para devolver información de los últimos 45 días
- No hay video, solo es backend

##### MEDICINAS ULTRA
#### danvaz/medicinasultra/ajustes-de-vista
- Corrección en la paginación de la tienda
- Corrección en la lista de categorías para que sea scrolleable
- https://www.loom.com/share/fb548e8b093045188438b13b5566904e

##### MEDICINAS ULTRA
#### Ramiro/nodum/SP-25-2025-asignar_permiso_visualizacion
- Se agrega nuevo rol ADMINISTRADOR que permite visualizar toda la lista de clientes.
- https://www.loom.com/share/d7d1f35791bd454a96bdba8032862a22


# [v2.11.5.21] - 12 de Diciembre de 2025

##### CALER
#### blue/qa/caler/v2.8.3.0
- Como usuario, quiero acceder a una página con información completa de un curso al hacer clic en él desde el listado o el calendario, para obtener todos los detalles necesarios (fecha, temario, costo, modalidad, etc.) antes de inscribirme.
- Diseño de formulario de inscripción con doble modalidad (en sitio web)
- Como administrador, quiero visualizar una vista general donde se muestren todas las cotizaciones registradas o solicitadas, para poder dar seguimiento al progreso de cada una según su estatus
- Como administrador, quiero poder filtrar las cotizaciones por diferentes criterios, para encontrar fácilmente las cotizaciones específicas que necesito consultar o dar seguimiento
- Como administrador, quiero poder visualizar el detalle completo de una cotización seleccionada, para revisar su información, productos o servicios cotizados y el historial de actualizaciones
- Mostrar en el panel de administración la información de cada inscripción realizada, separando o marcando claramente si corresponde a una empresa o a un alumno individual.
- Posibilidad de editar o actualizar la información del registro (por ejemplo, si la empresa decide agregar participantes adicionales más tarde).
- Permitir la búsqueda y filtrado de registros según la modalidad, curso seleccionado, fecha de inscripción, etc.
- Fix en la generación de cotizaciones: descuentos, fecha máxima de pago y la aplicación correcta del porcentaje de impuestos para el IVA (10.7)
- Quitar la vista en la que se gestionan los porcentajes de las cotizaciones
- Como administrador, quiero poder gestionar (crear, editar y actualizar) los horarios disponibles en el panel de administración para organizar y controlar las diferentes modalidades de horarios (Regular, Corto y Sabatino) y sus características específicas.
- https://www.loom.com/share/255954bf13e043b0af1234935c31cf0d
- https://www.loom.com/share/7f74b7b938084857900393551364231b
- https://www.loom.com/share/9c1b6c81c3334533ba4edffd30569da7
- https://www.loom.com/share/45b163c3c0f24fbcb5a07104fea1364a
- https://www.loom.com/share/6d80231013f449c5b3f9c45f2a05286f

##### NUBIRA
#### angelfr/nubira/NUB-SP-22-Estatus-Aceptado
- Como usuario, quiero poder buscar postulantes por el campo de universidad en el buscador.
- Como usuario, quiero tener la posibilidad de reintegrar a un usuario al proceso de reclutamiento si fue rechazado previamente.
- Como usuario, cuando un postulante es aceptado, quiero poder asignarle una fecha de ingreso, fecha de salida y su ambiente, y que esta información sea visible en la vista de On-Boarding
- Como usuario de On-Boarding, quiero poder asignar al intern a un equipo una vez concluido su proceso de On-Boarding, y en caso de que no exista un equipo asignado, poder crear uno nuevo.
- Como usuario, quiero poder dar de baja a un usuario al finalizar su proceso, y que se le asigne el status “Off-Boarding” si concluyó satisfactoriamente o “Desertor” si no.
- Ajustar el orden del checklist de los permisos en On-Boarding
- Que se pueda regresar un candidato que ya esté en Off-boarding a On-Boarding o a Colaboradores
- https://www.loom.com/share/f3d1bf3622ad41abb180d936442def76
- https://www.loom.com/share/76e2067181c24cc896361f28f22d8f2f

# [v2.11.5.20] - 11 de Diciembre de 2025

##### Maurten
#### maugar/maurten/ventana-emergente-dinamica
- Se agregó una ventana emergente dinámica
- Al registrarse un usuario se le envía un correo de bienvenida y otro con un cupón
- Se agregaron diferentes funcionalidades a la sección de perfil
- Se corrigió un error de venta a un usuario loggeado
- https://www.loom.com/share/b271242ee3e34fdfba2e266b738971e4

##### BLOGUI
#### josort/blogui/web/BLO-SP25-2025-fix-panel-algoritmo
- Algoritmo en contexto de inicio o sin tags
- https://www.loom.com/share/4bd3c6d16ab8419bb512c38cda8c782a

# [v2.11.5.19] - 11 de Diciembre de 2025

##### DABAR
#### felavi/dabar/update_historial_colores
- Corrección del manejo de colores en la sección de supervisión.
- Ajustes en el historial de pedidos para reflejar correctamente los cambios.
- Corrección del modal que presentaba errores al mostrarse.
- Solución general al problema relacionado con los cambios de color y el funcionamiento del modal.
- https://www.loom.com/share/fe87b206a7634c8f8a0fa49d9c706711

# [v2.11.5.17] - 10 de Diciembre de 2025

##### FOOD FOR LIFE
#### redteam/ffl/redirrecion-de-food-for-life
- Se redirreciona correctemente al dominio principal

##### MEDICINAS ULTRA HOT FIX
#### abraham/ultra/SP25-2025-hotfix-ocultar-chatbot-y-redirigir-nuevo-numero-whatsapp
- Se oculta el chatbot de IA de la página
- Se cambia el número de WhatsApp al que redirigía el botón de ¡Contáctame! en la página de contacto
- https://www.loom.com/share/77eda13ed20b4a5ba3e9a55a65b7fbc6

# [v2.11.5.16] - 10 de Diciembre de 2025

##### Food for life
#### redteam/ffl/fecha-vencida-y-webinar-gratis
- Se permite la compra de webinars con fecha ya vencida
- Se agrega una pestaña única para webinars gratuitos
- https://www.loom.com/share/a7c56e3c73e64a899c7adf1ca5bfed8f

##### mndquality
#### redteam/mndquality/ajuste-posicion-dirreciones
- Se agregó un footer dinámico
- https://www.loom.com/share/4b2a90a1b29b4a0db00c79db695cba56

# [v2.11.5.14] - 9 de Diciembre de 2025

##### DABAR
#### maugar/dabar/fix-almacen-ventas
- Se sincronizaron la cantidad de pedidos entre dabar-almacen-almacenista y dabar-ventas-ventas.
- La cantidad de pedidos en revisión y creados coincide con la información en dabar-almacen-almacenista
- Se arregló la paginación.
- Se muestran los pedidos Facturados
- https://www.loom.com/share/edca01e1972043d7bbce5a476732c385

# [v2.11.5.13] - 9 de Diciembre de 2025

##### MAURTEN
#### maugar/maurten/fixes-en-venta
- Validación de número telefónico.
- Validación de existencia de una Referencia de pago.
- Log para verificar que el usuario esté intentando pagar con tarjeta.
- Redirección hacia la pantalla de estatus de pago correspondiente.
- https://www.loom.com/share/d67f1ac8899040b98d337637558bfba1

# [v2.11.5.11] - 9 de Diciembre de 2025

##### NODUM / MEDICINAS ULTRA
#### abraham/ultra/SP24-2025-servicios-sync-ultra-erp-nodum
- Servicios que sincronizan el catálogo de productos y las listas de precios
- Ajustes menores en vista de listas de precios para tener paginación y buscador
- No hay video, solo es backend

# [v2.11.5.10] - 9 de Diciembre de 2025

##### FUNDACION EN CUENTOS
#### redteam/encuentos/supervisore-y-cupon-fix
- Rediseño completo de la vista de supervisores en el módulo de entregas.
- Implementación de tabla con estilo Clever e inclusión de filtros.
- Habilitación de la opción para dar de baja supervisores.
- Funcionalidad para agregar nuevos supervisores.
- Asignación de alumnos a supervisores con filtros por cupón, estado y género.
- Inclusión de botones para marcar todos o desmarcar todos los alumnos.
- Gestión de alumnos por cupones dentro del módulo.
- Generación de reportes filtrados por cupón mostrando el conteo actualizado de alumnos.
- Posibilidad de quitar o asignar cupones a alumnos desde la sección de gestión.
- https://www.loom.com/share/1ea9995379f0428c841b499b3b99dbe4

# [v2.11.5.9] - 4 de Diciembre de 2025

##### KUBOTIX HOT FIX
#### abraham/SP24-2025-fix-reporte-ventas-que-se-saturaba-con-muchas-ventas
- Se realiza el hot fix que permite cargar nuevamente el reporte de ventas del punto de venta. Se corrige que el conteo de datos ya no traiga la información  profundidad de cada venta, si no que solo haga el contenido general para evitar que el servidor se sature al consumir el servicio.
- https://www.loom.com/share/9546a09fc58b4a23a54ad31d6bedc152

# [v2.11.5.8] - 4 de Diciembre de 2025

##### BLOGUI APP
#### jesus/bloguiapp/google-oauth-v2
- Se crearon nuevos servicio que permiten registrar y iniciar sesión mediante Google
- https://www.loom.com/share/40122c0ec1b0436a986ec8d5b2a010ea

##### MND QUALITY
#### redteam/mndquality/justificado-y-dirreciones
- Se justifican los texto de todas las vistas
- Se añaden 3 dirreciones mas

# [v2.11.5.7] - 3 de Diciembre de 2025

##### BLOGUI
#### hugogu/blogui/BLO-SP24-landing-fixes
- Rediseño de la landing page
- https://www.loom.com/share/b1c5b22cb2a94c138457cab711df5860

# [v2.11.5.6] - 2 de Diciembre de 2025

###### KUBOTIX
#### abraham/kubotix/SP24-2025-reporte-ventas-locales-standby-pos-offline
- Implementación de un reporte de ventas pendientes de sincronizar (extraídas de la BD local)
- https://www.loom.com/share/45dd70f4a4de45dab57ad2f529770475

# [v2.11.5.5] - 2 de Diciembre de 2025

##### DABAR
#### felavi/dabar/nueva_logica_prioridad
- Actualizacion del api publica de dabar.

##### NUBEESTANCIA
#### nubeEstancia/qa/v2.11.23.1
- Eliminar movimientos ligados a cuentas por pagar/cobrar
- Editar movimientos ligados a cuentas por pagar/cobrar
- Eliminar cuenta por pagar/cobrar y sus correspondientes movimientos
- https://www.loom.com/share/2676c020b6c54fa595575f2f34d1c60c

# [v2.11.5.4] - 2 de Diciembre de 2025

##### HOT FIX MAURTEN
#### redteam/maurten/hot-fix-openpay
- Corrección en el manejo del ID de pago generado por OpenPay, que no se estaba procesando correctamente.
- Ajuste para que el botón de pago (reloj) aparezca y redirija correctamente a OpenPay.
- Solución al problema donde OpenPay no generaba la referencia de pago, provocando que todos los pedidos tuvieran un valor genérico.
- Implementación de la obtención y almacenamiento correcto de la referencia de pago generada por OpenPay.
- Validación funcional del flujo completo de pago con la referencia correcta.
- https://www.loom.com/share/873ac7b923f1411b82a25beca3894000

# [v2.11.5.3] - 2 de Diciembre de 2025

##### CLEVER CLOUD
#### agustinez/dabar/fix-roles/mejoras-permisos-sitio
- Se corrigió el sistema de módulos y permisos que antes solo permitía activar pero no desactivar.
- Se implementó el nuevo manejo de permisos mediante archivado y desarchivado en lugar de eliminación.
- Se agregó una nueva columna para controlar el estado de archivado de los permisos.
- Se habilitó correctamente la desactivación de vistas como Dashboard y su reflejo inmediato al recargar.
- Se solucionó un error donde al activar permisos algunos no se aplicaban correctamente.
- Ahora todos los permisos se activan de forma consistente sin fallos.
- Se validó que al desactivar módulos como Almacén éstos quedan visibles pero vacíos cuando corresponde.
- Se ajustó la funcionalidad de asignar y retirar permisos en usuarios para asegurar que los cambios se reflejen adecuadamente.
- Se probó la activación y desactivación de permisos como Dashboard y Ventas, confirmando su correcto funcionamiento.
- https://www.loom.com/share/381ff2ed12ef46aaa31243d607fd1657

##### MND QUALITY
#### redteam/mndquality/nuevas-secciones-editables
- Se corrigió el comportamiento de secciones con una sola imagen para que ahora ocupen el ancho completo de la página.
- Se habilitó la personalización del header, incluyendo textos y el botón de "Sign In".
- Se agregó la opción de modificar el enlace asociado al botón de "Sign In".
- Se añadió la capacidad de personalizar textos desde el panel, incluyendo contenido y enlaces.
- Se implementó el cambio de tamaño y color de textos en secciones como “Quiénes somos”.
- Se volvió dinámico el footer completo, permitiendo editar tanto textos como enlaces.
- https://www.loom.com/share/79705d2f42944b25b2291f2dc6d92cc4

# [v2.11.5.2] - 2 de Diciembre de 2025

##### LABSIN
#### anglun/labsin/SP-24-2025-Afinamiento-momento-2
- Priorización de proveedores en reactivos
- Renombrado de títulos y términos
- Momento de revisión de requisiciones implementado
- Momento de entrada de requisición implementado
- Ligadura de entrada de mercancía con la bitácora
- Evaluación y seguimiento de revisión de una requisición
- Rediseño del modal de la requisición general con varios tabs para clasificar la información y la evolución en sus momentos
- Se permite colocar el costo de $0 en un producto por proveedor para que quede como referencia de que no se ha actualizado
- https://www.loom.com/share/e918e2f86ef343e7b41cb1628878a4e9

##### ELDESASTRE Y NADIE DISTRIBUYE
#### Ramiro/kubotix/SP-23-2025-hot-fix-facturacion-clientes-ecommerce
- Agregado sistema de verificación de RFC antes de llenar formulario
- Selector de múltiples clientes cuando hay coincidencias por mismo RFC
- Cambio de nombre de los botones y funcionalidades: "Verificar RFC", "Editar cliente", "Nuevo cliente", "Cambiar Cliente"
- Actualización automática de datos del cliente si fueron editados
- Visualización de cliente validado en paso 3 y cambios en el modal para visualizar ticket
- https://www.loom.com/share/cbddb2bac911430b922c237c65cfabee

# [v2.11.5.1] - 1 de Diciembre de 2025

##### HOT FIX MAURTEN
#### redteam/maurten/fix-dirreciones-openpay
- Se agregó un fix para evitar que OpenPay rechace ventas debido a direcciones demasiado largas en la línea 3.
- Se redistribuyó la información de la dirección entre tres campos: calle 1, calle 2, números internos/externos y referencias.
- Se implementó una función que recorta automáticamente cada línea de dirección a un máximo de 50 caracteres.
- Se asegura que el error de longitud excesiva ya no vuelva a ocurrir.
- https://www.loom.com/share/e4c237b88fda4458b0e7762b3401e048

# [v2.11.5.0] - 1 de Diciembre de 2025

##### MAURTEN
#### redteam/maurten/integracion-open-pay
- Instalación de las librerías oficiales de OpenPay dentro del proyecto (vendor/OpenPay).
- Actualización de consultas relacionadas con la tabla de ventas para almacenar tipo de pago y referencia de pago.
- Creación de un nuevo endpoint para OpenPay.
- Modificación de un endpoint existente relacionado con pagos.
- Creación de un nuevo webhook específico para pagos con OpenPay.
- Ajustes en vistas del sitio para integrar el nuevo diseño y botones de OpenPay.
- Modificación de archivos de pago para soportar el nuevo flujo con OpenPay.
- Actualización temporal de precios de productos para pruebas de compra.
- Ajuste en el cálculo de envío para permitir envío gratis durante pruebas.
- Validación de funcionamiento del flujo de pago con tarjeta en producción.
- Corrección relacionada con la configuración del API Key de OpenPay.
- Validación de la correcta generación del pedido y su carga en DHL.
- Verificación de que los pedidos se almacenen con estatus, referencia de pago y notificaciones adecuadas.
- Validación en dashboard de OpenPay de pagos realizados, intentos fallidos y eventos generados.
- Pruebas de pago con tiendas (Oxxo y otras), generando orden, referencia y ticket/QR.
- Validación de que pedidos pagados en tienda se registren como pendientes hasta confirmación.
- Enlace al Loom: https://www.loom.com/share/87d47dd40ecc4b7f96ca066044eda3f1

# [v2.11.4.28] - 28 de Noviembre de 2025

##### SELSSA
#### redteam/selssa/fix-de-contacto
- Se normalizó y formateó el número telefónico para cumplir con el requisito de 10 dígitos del API de OneDrive/WhatsApp.
- Se corrigió el redireccionamiento de todos los botones de “Contacto/Contáctanos” para que abran correctamente la app de WhatsApp.
- Se validó el funcionamiento del botón de contacto en la página de inicio.
- Se verificó que el formulario de inicio envía correctamente la información y llega al correo correspondiente.
- Se corrigieron y validaron los botones de contacto en la página de “Nosotros”.
- Se corrigieron y validaron los botones de contacto en la página de “Servicios”.
- Se verificó que el formulario de servicios envía correctamente la información y llega al correo correspondiente.
- Se corrigieron y validaron los botones de contacto en el catálogo.
- Se confirmó que todos los botones reutilizan correctamente el mismo número configurado para WhatsApp.
- Se verificó que el formulario de la página de contacto envía correctamente la información y llega al correo correspondiente.
- https://www.loom.com/share/fed1b1b1f2564ec8b58043041c6913d4

# [v2.11.4.27] - 28 de Noviembre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.4.8
- Fix los tags al crear un blogui challenge no tienen restricciones como al crear un articulo
- Añadido modal de ayuda explicativo de como participar en un blogui challenge
- Cambio en el fontsize de los titulos largos en los articulos
- Cambio en el diseño del dropdown de opciones para reporte de usuarios, comentarios y articulos
- Añadida notificacion interna al publicar un blogui
- https://www.loom.com/share/0d3567d2b6854ad8b0622834098e9c10
- https://www.loom.com/share/ff7463d531574be68184d315dac12d18

##### MAURTEN
#### redteam/maurten/nuevos-distribuidores
- Se agregaron diez nuevos distribuidores al sitio.
- Se eliminaron dos distribuidores existentes.
- Se añadió información de ejemplo para un distribuidor, incluyendo enlace al mapa, dirección y código postal.
- https://www.loom.com/share/c48fac29c1d1414aabfd96bee07ed223

# [v2.11.4.26] - 27 de Noviembre de 2025

##### CALER
#### tanyagu/qa/caler/v2.8.2.8
- Como administrador, quiero visualizar una vista general donde se muestren todas las cotizaciones registradas o solicitadas, para poder dar seguimiento al progreso de cada una según su estatus
- Fix en el registro de mi usuario para tener una sesión en el sitio web, cuando previamente se ha registrado el lead desde el panel
- https://www.loom.com/share/6de790062c634fdc97938940b3c30c2c
- https://www.loom.com/share/02643f9ad7ea48ed89146f1cb1096476

# [v2.11.4.25] - 27 de Noviembre de 2025

##### DABAR
#### redteam/dabar/fix-conexion
- Se revierte el commit anterior

# [v2.11.4.24] - 27 de Noviembre de 2025

##### DABAR
#### felavi/dabar/update_status_y_prioirdad
- Se agrega la función `calcular_dias_habiles_transcurridos` para obtener los días hábiles transcurridos entre la fecha del documento y la fecha actual, excluyendo fines de semana y días feriados configurados en `TBL_KUBOTIX_CATALOGO_DIAS_FERIADOS`.
- Se agrega la función `calcular_prioridad_inicial` que define la prioridad (BAJA, ALTA, CRITICA, EXTREMA) en función de los días hábiles transcurridos y del horario de recepción (AM/PM) con reglas diferenciadas por turno.
- Se calcula y asigna el `HORARIO_RECEPCION` (AM/PM) a partir del día de la semana y la hora del pedido (`AM` si es día hábil y antes de las 13:00, de lo contrario `PM`).

# [v2.11.4.22] - 26 de Noviembre de 2025

##### KUBOTIX
#### anglun/labsin/SP-24-2025-adaptacion-correo-offline
- Implementación de envío de tickets por correo electrónico del punto de venta online y offline, para el offline se envían los correos al momento de sincronizar las ventas en el panel.
- Fix para poder agregar en automático el producto al carrito cuando se escanee el código de barras
- Fix de diseño para que en vista movil salga el buscador y no se oculte
- https://www.loom.com/share/22f4c11555004fe3bc043c4c9fbdb782

# [v2.11.4.21] - 26 de Noviembre de 2025

##### FOOD FOR LIFE
#### redteam/ffl/nuevo-patrocinador
- Se añadió un nuevo logo de patrocinador en el sitio de Food for Life.
- Se adaptó la visualización del logo en versión móvil según solicitud del cliente.
- https://www.loom.com/share/28b05860e9f3416689ea7f9b98a65e28

# [v2.11.4.19] - 26 de Noviembre de 2025

##### FOOD FOR LIFE
#### redteam/ffl/fix-de-fecha
- Se corrigió el formateado de fecha que mostraba un día menos.
- Se actualizó la visualización de fechas en todas las secciones afectadas.
- Se verificó la corrección en la tienda donde también aparecía un día menos.
- https://www.loom.com/share/3e453a585bdc40a3aec3148d1a4cdb7d

# [v2.11.4.18] - 26 de Noviembre de 2025

##### BLOGUI
#### blue/qa/blogui/web/v2.8.6.2
- Estadísticas en el panel: General y por Blogui Challenge
- Envío de recomendaciones intuitivo (Wizard)
- https://www.loom.com/share/b6b966ecf0004b70ad7fbfa4031c29b8
- https://www.loom.com/share/a1c09f9f3b7e4941965392ee08d2e170
- https://www.loom.com/share/fa4adb24df424498955ae14d25327779

##### DABAR
#### redteam/dabar/fix-supervision
- Se registran los pedidos realizados y empacados, antes solo aparecían como facturados y enviados.
- Los pedidos facturados ahora pasan por la etapa de revisión y quedan registrados.
- Se corrigió el estatus que antes aparecía como normal y ahora cambia correctamente a facturado.
- En la sección de ventas ahora se muestran todos los pedidos en lugar de solo los cinco más recientes.
- Se agregó la posibilidad de cambiar de página en la lista de ventas.
- Los pedidos se ordenan mostrando primero los más recientes.
- https://www.loom.com/share/2d4aa611c99a474a92827f24158bc586

# [v2.11.4.17] - 25 de Noviembre de 2025

##### FOOD FOR LIFE
#### josede/ffl/cupon-cien-porciento
- Se añadió la opción para aplicar un porcentaje de descuento en los cursos del sitio.
- Se implementó un campo de porcentaje de descuento y un campo para el costo normal del curso.
- El precio original y el descuento aplicado ahora se muestran correctamente, indicando el precio con descuento.
- Se corrigió la visualización del precio con descuento en el sitio web, mostrando el porcentaje de descuento aplicado correctamente.
- Se corrigió un error que impedía la aplicación de un cupón de 100% de descuento debido a los requisitos mínimos de PayPal.
- Ahora es posible aplicar un cupón de 100% de descuento en el sitio.
- Se corrigió el problema con la fecha de inicio de los cursos que mostraba el mismo día de inicio y fin incorrectamente.
- Ahora se muestra correctamente la fecha de inicio y fin de los cursos, incluso si son en el mismo día.
- Se añadió un campo para agregar enlaces de clases a cursos, permitiendo a los usuarios acceder a las clases en línea directamente.
- Se implementó la opción de redirigir a los usuarios a un enlace específico desde el curso.
- Se mejoró la visualización del flujo de búsqueda para los usuarios, permitiendo filtrar diferentes tipos de cursos de forma más fácil.
- Enlace de Loom: https://www.loom.com/share/d27ab31a369c44858cfaba06b1bb6cbe

# [v2.11.4.16] - 24 de Noviembre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.4.7
- Faltan ganadores en ver detalles del panel
- En el panel no se esta viendo el articulo que ya seleccione de un ganador cuando se le da editar de nuevo
- No se registran bien las vistas cuando entras a un blogui
- poca visibilidad del boton de compartir en los blogui challenges
- sugerencias equivocadas del autocorrector (complementado un poco el diccionario)
- Los artículos con emojis no aparecen bien en el inicio, en mis articulos si pero en el inicio no
- Esta fallando la parte de editar un articulo y querer mencionar un articulo o blogui
- Al escribir un articulo el mensaje de "No sabes que escribir? Revisa nuestros blogui..." se ve mal en tema claro
- Falta mostrar los participantes de cada challenge y su articulo en el panel
- Fix del banner de blogui challenge en algunas vistas
- Cambio en la forma que se muestran los ganadores dentro del modal de cada challenge
- Al editar un articulo sale que estoy participando en challenges que ya acabaron
- https://www.loom.com/share/af47d778ae534ff1ac746d86f2ea9325
- https://www.loom.com/share/3041225277eb489a8b41c66fff36ffc8

###### KUBOTIX HOT FIX
#### anglun/labsin/SP-24-2025-fix-insertar-editar-productos
- Se comenta código que retrasaba la carga de la info del modal de nuevo/editar producto en la vista de productos. Era código para DHonor, pero al sacarlo de kubotix, ya no es necesario.
- https://www.loom.com/share/75418444db3845fbb8febbb8cb1444b1

# [v2.11.4.15] - 24 de Noviembre de 2025

##### DABAR
#### redteam/dabar/fix-status-web
- Actualización del flujo de registro para generar correctamente entradas en la nueva tabla de historial.
- Asegurada la consistencia entre los cambios de STATUS_WEB y STATUS_ORDEN en el registro.
- Corrección del comportamiento del input de búsqueda de roles aplicando un bloqueo al autofill del navegador.
- Mejora en la experiencia de usuario al evitar búsquedas automáticas no deseadas por el autofill.
- https://www.loom.com/share/fd0674fb25f34129aecc4016bb755804

# [v2.11.4.14] - 21 de Noviembre de 2025

##### MND QUALITY
#### redteam/mndquality/fix-sitio-web
- Implementación de archivado de secciones en lugar de eliminación definitiva, con opción para desarchivar.
- Habilitación de filtros para mostrar secciones archivadas y no archivadas.
- Corrección para que cuando desaparezca un texto también se oculten los botones relacionados.
- Aplicación general del ocultamiento correcto de botones y elementos cuando su contenido es eliminado.
- Mejora al eliminar secciones completas para evitar que quede un contenedor vacío en blanco.
- Ajuste en la sección de contacto para que al eliminar textos como ubicación también desaparezca el icono correspondiente.
- Adaptación de la línea de tiempo para soportar tanto contenido de texto como de imagen, solucionando el problema donde solo se mostraba la URL.
- https://www.loom.com/share/742506c33e12475a885651f7426d24fd

##### DABAR
#### redteam/dabar/fix-roles
- Se corrigió el problema que permitía insertar roles duplicados en los mismos módulos y vistas.
- Se solucionó el error que impedía eliminar permisos al quitar un rol.
- Se implementó el manejo de roles mediante archivado y desarchivado para evitar duplicados y pérdidas de datos.
- Se corrigió la asignación de roles para que ahora aplique únicamente las vistas y permisos correspondientes.
- Se habilitó la actualización correcta de permisos al cambiar de un rol a otro.
- Se agregó la posibilidad de activar y desactivar vistas dentro de los permisos sin errores.
- Se solucionó el fallo que provocaba errores al quitar roles de un usuario.
- https://www.loom.com/share/ebe33d1836cb48a1807bbdcd56446089

# [v2.11.4.13] - 20 de Noviembre de 2025

##### KUBOTIX
#### abrahamaugar/SP23-2025-punto-venta-offline
- Liberación del punto de venta offline, permitiendo realizar ventas sin conexión a internet y sincronizando automáticamente toda la información con las existencias actuales del almacén en la nube.
- https://www.loom.com/share/2869227b5aa14f85baa39d585ce81e84

# [v2.11.4.12] - 19 de Noviembre de 2025

##### LABSIN
#### labsin/qa/v2.11.23.2
- Implementación de CRUD de catálogo de unidades de medida personalizables
- Implementación de flujo de revisión
- Implementación de priorización de proveedores en insumos
- Conexión del catálogo de unidades en la vista de insumos
- Renombrado de insumos a Reactivos y consumibles
- Evaluación de seguimiento y ajuste en textos y preguntas
- Automatización de selección de opciones en evaluación de seguimiento.
- https://www.loom.com/share/6d0e94f1a2d84895b8f47bf30834b99e

##### MAURTEN
#### redteam/maurten/ajustes-factura
- Ajuste en el diseño del PDF de facturación para mostrar la información de forma ordenada.
- Corrección en la vista previa del PDF para incluir datos como folio fiscal, lugar de expedición, fecha, certificación y folio interno.
- Visualización mejorada de los datos del emisor: RFC, domicilio fiscal y régimen fiscal.
- Visualización mejorada de los datos del receptor: RFC, domicilio fiscal, régimen fiscal y uso de CFDI.
- Inclusión clara de los conceptos del pedido: productos, moneda, método de pago, forma de pago, impuestos y total.
- Ajuste en la integración del sello digital y certificado del SAT dentro del PDF final.
- Generación correcta del archivo XML con todos los elementos fiscales requeridos.
- Validación para evitar refacturar un pedido ya facturado, mostrando mensaje e información correspondiente.
- Mejora en el panel administrativo dentro de la vista de facturación mostrando todos los pedidos disponibles.
- Nueva opción para visualizar detalles de un pedido en el panel y descargar el PDF actualizado sin problemas.
- https://www.loom.com/share/62a2c2cb647049e5a590e2f1db793d8c

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.4.6
- Fix cuando un blogui challenge tiene el nombre muy largo se ve mal tanto en el banner como en el modal de extradata
- Eliminada etiqueta de IA y selector al crear articulo
- Añadido cambio en el banner de blogui challenge para cuando un participante ya escribió su articulo aun así hacer que interactúe con los demás challenges
- Añadida etiqueta informativa al escribir un articulo para informar que la etiqueta se añadirá automáticamente al seleccionar un challenge
- Implementación de modal para ver al ganador del blogui challenge al entrar en blogui
- Implementación de banner en articulo del ganador del blogui challenge para que la gente vea los demás artículos del challenge
- Implementación de notificación interna y correo cuando inicia un challenge
- Implementación de notificación interna y correo cuando han pasado 3 dias que un participante de un challenge aun no hace la publicación de su articulo en el challenge
- Implementación de notificación interna para incentivar a los participantes que ya tienen su articulo escrito a que interactúen con otros artículos
- Ocultado la herramienta de citar comentario por el momento
- Herramienta de quitar highlight solo aparecerá cuando selecciones el highlight a quitar.
- Cambio de color del banner de challenges
- Fix en movil a tarjetas en mis articulos
- Cambio de colores en blogui privado/publico/oculto en tarjetas
- Fix solo puede ser un blogui challenge publico, no privado o en oculto
- Fix el boton de invitaciones en mis artículos se sale de la pantalla en movil
- Fix algunos iconos del menu header el stroke esta de otro color en el tema normal
- Fix el reportar articulo sobrepasa el header y el banner de challenges
- Implementado algoritmo de siguiente blogui (equipo desarrollo web)
- https://www.loom.com/share/3a2d9f1080ef46229e025e5b7eb6435a
- https://www.loom.com/share/7f4d6549fd4e4961ad39ac40d922054f
- https://www.loom.com/share/2e1708cb2d2b4848ae718f001d17e9b1

##### NUBIRA
#### tanyagu/nubira/agregar-equipo-investigacion
- Se agregó un nuevo equipo para la generación de QRs
- https://www.loom.com/share/668226aba7aa4169bb3489ab044fc075

# [v2.11.4.11] - 18 de Noviembre de 2025

##### NADIE DISTRIBUYE Y ELDESASTRE
#### briandaar/nodum/CCK-2243-facturacion-nadie-distribuye-sitio
- Facturación de una venta desde el sitio nadie distribuye
- Agregar los datos fiscales a los productos desde el producto principal o categoría.
- Corrección de etiquetas en el sitio eldesastre
- https://www.loom.com/share/3306117b6b8347c893090f0055bc54f8

# [v2.11.4.10] - 14 de Noviembre de 2025

##### MAURTEN
#### redteam/maurten/google-tag
- Añadido el código de Google Tag Manager en el head después del Schema.org y antes del dns-prefetch.
- Añadido el código de Google Tag Manager (noscript) justo después de body y antes del Meta Pixel Code.
- Ambos bloques de código condicionados para ejecutarse solo en maurten.mx o www.maurten.mx.

# [v2.11.4.9] - 13 de Noviembre de 2025

##### MAURTEN
#### redteam/nodum/facturacion-nuevo
- Se añadió un nuevo módulo de finanzas dentro del panel.
- Se incorporó la nueva vista de facturación.
- Se incorporó la nueva vista de carga firme electrónica.
- En carga firme electrónica ahora se pueden subir certificados, archivos .key y la contraseña de la firma para habilitar la generación de facturas.
- Se implementó la vista de listado de facturación con datos como pedido, sucursal, cliente, fecha, tipo de pago, monto e ID de factura.
- Se agregó la funcionalidad para visualizar el detalle completo de cada factura.
- Se habilitó la descarga correcta de los archivos de factura.
- En la sección de productos ahora es posible editar impuestos por producto.
- Se implementó el flujo completo para generar facturas ingresando número de pedido, fecha y correo.
- Se agregaron datos precargados de cliente cuando ya existe una facturación previa.
- Se añadió la posibilidad de actualizar los datos del cliente antes de generar la factura.
- Se creó una vista previa del resumen de factura con datos fiscales, desglose de productos e impuestos.
- Se habilitó la generación de factura timbrada y descarga en PDF, XML y CFS.
- La factura generada muestra folio fiscal, número de serie y datos completos timbrados.
- https://www.loom.com/share/2b2c8564d07941d894a0443cafcbae90

# [v2.11.4.8] - 12 de Noviembre de 2025

##### FUNDACION EN CUENTOS
#### redteam/cuentos/fix-quizzes
- Corrección de la redirección de los botones en la actividad de SER del módulo 6 para permitir avanzar a la siguiente página/pregunta.
- Solución al problema donde al intentar avanzar la pantalla quedaba en blanco y no se podía enviar la actividad.
- Revisión y corrección general de las redirecciones para todos los quizzes del sitio.
- https://www.loom.com/share/716f03bb902b41ec9b70668a38026a8b

# [v2.11.4.7] - 11 de Noviembre de 2025

##### BLOGUI
#### blue/qa/blogui/web/v2.8.5.7
- Como usuario, quiero tener la opción de sugerir una nueva categoría desde el sitio web para que el equipo de Blogui pueda considerar agregarla en el futuro.
- Como administrador, quiero poder consultar las sugerencias de nuevas categorías enviadas por los usuarios para decidir cuáles aprobar o rechazar.
- Como administrador, quiero aprobar o rechazar las sugerencias de nuevas categorías para mantener actualizado el listado oficial de categorías del sitio.
- Como usuario que envió una sugerencia, quiero recibir una notificación si mi categoría fue aprobada o rechazada para estar informado del resultado de mi propuesta y poder utilizar la nueva categoría
- Como sistema de Blogui, quiero enviar una notificación a un máximo de 10 seguidores del usuario que sugirió la categoría aprobada, para que puedan conocer la nueva categoría y visitar el perfil del usuario que creó contenido con ella.
- Como creador de un Blogui, quiero poder definir el estatus de privacidad de mi publicación (público, privado u oculto), para controlar quién puede acceder y visualizar mi contenido.
- Como usuario que navega por el sitio, quiero poder visualizar los Bloguis con estatus público como actualmente se hace, para acceder libremente al contenido compartido en el sitio.
- Como creador de un Blogui, quiero que mi publicación tenga un estatus “oculto”, para que solo se pueda acceder a ella mediante un enlace directo.
- Como creador de un Blogui, quiero poder compartir mi publicación solo con usuarios específicos mediante invitación, para restringir el acceso únicamente a las personas seleccionadas y mantener la privacidad de mi contenido.
- Como usuario invitado a un Blogui privado quiero recibir una notificación de invitación, para acceder directamente al contenido privado autorizado.
- Como usuario, quiero consultar en un apartado los bloguis de los que he recibido invitación
- https://www.loom.com/share/af167f5764b04f21a383b2d04bdf2569
- https://www.loom.com/share/f55a390663da472a98c39c0af70911a1

##### MND QUALITY
#### redteam/mnd/fix-secciones
- Corrección del guardado de secciones que antes almacenaba datos nulos al actualizar imágenes, textos u otros campos.
- Evita que campos innecesarios se actualicen con valores vacíos o nulos.
- Restauración de endpoints faltantes que provocaban errores al editar secciones.
- Funcionamiento correcto para editar secciones (texto, imagen, metadatos).
- Actualización de secciones reflejando los valores correctos en la base de datos.
- Solo se muestran secciones activas; se excluyen las eliminadas o archivadas.
- https://www.loom.com/share/bf0b9b10663b4a6c91fc6dfb3a1110a5

##### TOIA STUDIO
#### redteam/toiastudio/videos-en-proyectos
- Implementación de nueva funcionalidad para insertar videos dentro de proyectos.
- Visualización correcta del video en el sitio dentro del proyecto correspondiente.
- Soporte para videos desde diferentes fuentes, como YouTube y Vimeo.
- Capacidad para asignar un video como portada del proyecto.
- https://www.loom.com/share/33b75055322e494fbaa347cfa7355976

# [v2.11.4.6] - 07 de Noviembre de 2025

##### CICATRIZ
#### redteam/cicatriz/fix-directors-umbral-v2
- Corrección en la carga de listas de directores y videos de Umbral.
- Visualización inmediata del listado de directores al obtener los datos.
- Ajuste de atributos de videos para evitar conflictos de carga.
- Control en la carga de videos para que no se muestren todos simultáneamente.
- Implementación de un loader mientras los previews de video no estén disponibles.
- Correcciones en la vista individual de videos para que se queden pausados al moverse en lugar de reiniciarse.
- https://www.loom.com/share/fac51c43e57141db8951bcfd0343db58

# [v2.11.4.5] - 07 de Noviembre de 2025

##### FOOD FOR LIFE
#### josede/ffl/webinars_segmentos_alumnos
- Se agregó una nueva sección en la vista de estadísticas de curso llamada "Lista de alumnos".
- Se desarrolló un buscador con filtros para seleccionar webinars incluidos y webinars excluidos.
- El filtro permite buscar alumnos que estén inscritos en cualquiera o en todos los webinars seleccionados.
- Se añadió la funcionalidad para excluir alumnos que estén inscritos en determinados webinars.
- Se implementó una función para generar y descargar la lista de alumnos filtrada en formato CSV o Excel.
- En el sitio web, se modificó el botón “Tienda” para que resalte más visualmente, por solicitud del cliente.
- Se ajustó el diseño de la sección “Contacto” para diferenciarla del nuevo estilo de “Tienda”.
- Se planea habilitar próximamente un botón de carrito de compras junto a la sección de Tienda.
- https://www.loom.com/share/b6071b77ed074cb0bd09647d825cd67d

##### CALER
#### blue/qa/caler/v2.8.2.6
- Mejora en el filtrado por fecha de los cursos en el sitio web
- https://www.loom.com/share/dff31f68b575404f8af1e2e355bda8be

# [v2.11.4.4] - 06 de Noviembre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.4.5
- Añadido poder seleccionar ganadores desde panel
- Añadido seccion de ganadores en modal de challenges
- Añadidas notificaciones de challenge finalizado y notificaciona a ganadores
- Añadido banner para mostrar challenges activos y recordar a usuarios que esten inscritos de escribir un articulo
- Añadido seccionado de activos y finalizados
- Fix fechas en detalles de challenges incorrectas en algunos dispositivos
- Fix el modal de detalles de un challenge se ve mal en celulares
- https://www.loom.com/share/10dbe6a41a9c41039bd774aaff7420b8

##### DABAR
#### redteam/dabar/almacenista-ventas
- Implementación de vista de ventas con cinco status: creado, en revisión, revisado, facturado y cancelado.
- Ordenamiento de pedidos por prioridad con indicación de color junto al folio.
- Visualización detallada de los productos y estado en cada pedido.
- Funcionalidad para mostrar pedidos en revisión por el personal de almacén.
- Columna de revisado que indica productos verificados y faltantes.
- Notificación de productos faltantes con iconos y detalle de cantidades disponibles y faltantes.
- Integración con MicroStip para facturación de pedidos revisados correctamente.
- Visualización de pedidos facturados y su información detallada.
- Posibilidad de añadir y visualizar notas en cualquier pedido.
- Visualización de pedidos cancelados y posibilidad de añadir notas.
- Implementación de buscador por folio o cliente.
- Filtros para mostrar únicamente pedidos de un status específico.
- Filtros por prioridad de pedidos.
- Tooltips sobre iconos de status para indicar significado y sobre productos faltantes.
- Implementación de una tabla para visualizar pedidos surtidos y pendientes como checklist de revisión.
- Adición de funcionalidad para cambiar temporalmente el estatus de un pedido a "en revisión de inventario".
- Posibilidad de continuar la revisión de un pedido y verificar las cantidades de productos disponibles.
- Restricción de ingreso de cantidades mayores a las disponibles, asegurando que no se puedan exceder.
- Opción de marcar automáticamente las cantidades disponibles con un check.
- Funcionalidad para finalizar la revisión de un pedido y pasar al siguiente automáticamente.
- Permitir dejar notas cuando faltan productos durante la revisión.
- Anotación y seguimiento de cantidades parciales disponibles en los pedidos.
- https://www.loom.com/share/a15c9fc7cf0c489ba2c01391579e80a5
- https://www.loom.com/share/bac660eb6a03448da09e3ddb89e563a4

# [v2.11.4.3] - 06 de Noviembre de 2025

##### CALER
#### blue/qa/caler/v2.8.2.4
- Registro e inicio de sesión en el sitio web
- Como usuario, quiero solicitar información y una cotización de un curso, proporcionando datos clave como el número de usuarios, la modalidad (en línea síncrona o presencial) y otros detalles relevantes, para que la institución pueda enviarme una propuesta personalizada y ajustada a mis necesidades.
- Como administrador, quiero tener la posibilidad de consultar cada uno de los movimientos que he realizado con respecto a un lead en específico, y que se muestren dentro de una lista de seguimiento en la vista de detalles del lead.
- Ver los cursos en forma de lista, donde le permita al administrados agregar, editar, borrar y revisar los distintos cursos con los que se cuenta
- Vista de detalles para cada curso en el panel
- Como administrador, quiero contar con un calendario interactivo que muestre la programación de cursos a lo largo del año, para tener una vista global de las fechas y eventos disponibles.
- https://www.loom.com/share/d64063d3737a43c5ac1b1f5f0772df28
- https://www.loom.com/share/e60eebca344847098702e8c98127c1cb
- https://www.loom.com/share/c7beb9094bf740ad9cb31b52b368efae
- https://www.loom.com/share/173cf0b09bc04ad9a3487a4eb43dbc10
- https://www.loom.com/share/5e74ec412d884c1190c26c1e3ee5e87b

# [v2.11.4.2] - 05 de Noviembre de 2025

##### DABAR
#### felavi/actualizacion_punteros_folios
- Optimización de la vista de supervisión para mostrar los pedidos.
- Mejora en la carga de datos, reduciendo tiempos de espera y corrigiendo resultados incorrectos.
- Mantenimiento de visualización de folios, clientes, cantidades de productos y orden por prioridad.
- Actualización de los filtros para permitir búsqueda por tipo de folio, prioridad y estatus.
- Rediseño del modal de detalle del pedido con una interfaz más clara y comprensible.
- Visualización del historial del pedido y detalles de productos y notas desde el modal.
- Reubicación de los códigos para conexión con Microzip desde la API privada hacia la API pública.
- https://www.loom.com/share/30ac691787db43eabcf80660f4c33e42

# [v2.11.4.1] - 04 de Noviembre de 2025

##### LABSIN
#### abraham/labsin/fix-clave-autogenerada-duplicada
- Fix para que la clave que se genera automáticamente, al detectar que ya existe, se cree con una diferente.
- https://www.loom.com/share/cb2970e8b17b4a20a88265c3f7eaf94c

##### CLEVER CLOUD
#### redteam/clevercloud/fix-vistas-usuario-perfil-admin-y-permisos
- Se corrigió la funcionalidad en la sección "Mi perfil" para permitir quitar la vista asignada y seleccionar una nueva vista personalizada.
- Se agregó la opción de configurar una "Vista de inicio" dentro del módulo de usuarios, permitiendo elegir vistas como Dashboard o Logs de errores.
- Se añadió la posibilidad de guardar configuraciones personalizadas de vista de inicio o establecer que no haya vista de inicio asignada.
- Se reactivó la funcionalidad de edición de permisos dentro del módulo de usuarios.
- Se habilitó nuevamente la opción para que un usuario administrador pueda gestionar módulos y permisos de vista para otros usuarios.
- Se implementó la opción de asignar permisos masivamente a todos los módulos o retirarlos individualmente.
- Se mejoró la interfaz de gestión de permisos para una administración más clara de vistas como Dashboard, Supervisión y otras específicas.
- https://www.loom.com/share/2a68f27c7d1c4da198464a177ce19aeb

##### NODUM MEDICINAS ULTRA
#### sussan/nodum/contrasena-filtro-credito
- Se agregó la capacidad de establecer un límite de crédito para los clientes
- Se implementó un filtro que permite visualizar únicamente los clientes asignados a cada agente de ventas
- Se añadió un filtro para mostrar solamente las órdenes de venta asignadas al agente correspondiente
- Se automatizó la asignación del agente de ventas en las nuevas órdenes, tomando el agente previamente configurado en el perfil del cliente
- Se incorporó una funcionalidad que obliga a los usuarios a cambiar su contraseña después de restablecerla desde el sitio
- Se ajustó el posicionamiento del logo del sitio
- Se corrigió un error en el menú "Mi Cuenta" que impedía la ejecución de acciones
- https://www.loom.com/share/897de586ad434cb1bd3dda35bbb9f44e

# [v2.11.4.0] - 03 de Noviembre de 2025

##### MAURTEN
#### redteam/maurten/dm-declaracion-nutrimental
- Actualización de todas las etiquetas de declaración nutrimental para los productos Drink Mix.
- Visualización correcta de la información nutrimental para Drink Mix 160, Drink Mix 320 y Drink Mix 320 Caf 100.
- https://www.loom.com/share/153df6cfa78643c18026323a8ce39efd

# [v2.11.3.27] - 31 de Octubre de 2025

##### FOOD FOR LIFE
#### josede/ffl/generador-tarjetas-personalizadas
- Se amplió el generador para permitir la creación de imágenes además de videos.
- Se agregó la opción para seleccionar si se desea generar un video o una imagen desde el primer paso.
- Se habilitó la subida de nuevas plantillas de imágenes con asignación de categoría.
- Se incorporó un sistema para generar tarjetas personalizadas para una o varias personas mediante archivo CSV.
- Se añadió configuración de color, tipo y tamaño de fuente para el texto principal.
- Se implementó control de posición del texto sobre la imagen.
- Se añadió un campo opcional de texto adicional para incluir mensajes personalizados.
- El texto adicional respeta los saltos de línea y su posición puede ajustarse manualmente.
- Se actualizó el resumen previo a la generación para mostrar el texto adicional solo si fue configurado.
- Se corrigió la generación de imágenes para conservar los estilos y configuraciones definidas.
- Se mejoró la visualización y descarga de múltiples imágenes generadas simultáneamente.
- Se mantuvo la funcionalidad de generación de videos con soporte para edición de fuente, color y posición del texto.
- Se mejoró por completo el sistema de anuncios emergentes (pop-ups) dentro del panel.
- Ahora es posible seleccionar en qué vistas o páginas del sitio aparecerá cada pop-up (blog completo, entrada específica, webinars, cursos, tienda o cualquier página del sitio).
- Se agregó la capacidad de cargar y personalizar el contenido del pop-up (imagen, título, descripción, texto del botón y enlace).
- Se establecieron límites de caracteres para título y descripción para mantener una visualización adecuada en el modal.
- Se añadió la opción para activar, desactivar o eliminar un pop-up desde el panel.
- Los pop-ups ya se muestran dinámicamente en el sitio según la vista seleccionada.
- https://www.loom.com/share/ff2795ead5b14a6191ed319d3ad70246
- https://www.loom.com/share/0e1379d648e14c80aeaffe03280c123f

##### TOIA STUDIO
#### luquin/toiastudio/blogv1
- Se agregaron editores de texto en el panel con opciones de personalización (color, tamaño, alineación, negritas, etc.).
- Cada sección de texto ahora cuenta con dos versiones independientes: una para web (PC) y otra para dispositivos móviles, permitiendo personalizar colores, tamaños y estilos por separado.
- En la sección de proyectos del panel, las etiquetas "journal" y "diario" se resaltan en color rosa para indicar que aparecerán en la página Journal del sitio.
- La página Journal del sitio ahora muestra dinámicamente los proyectos agregados desde el panel.
- Cada proyecto permite agregar hasta 6 secciones de contenido manteniendo la personalización aplicada en el panel.
- Los proyectos mantienen el diseño actual siguiendo el template establecido.
- En la vista individual de proyecto dentro del sitio, ya se reflejan las personalizaciones de texto configuradas desde el panel.
- https://www.loom.com/share/70d73b5b2a41427795d40510d1dd7812

##### CLEVER CLOUD
#### redteam/clevercloud/fix-header-movil
- Se corrigió el header en versión móvil que impedía hacer clic en elementos del panel debido a que el logo y el header bloqueaban la interacción.
- Se ajustó la visualización del menú en móvil para que se muestre correctamente en todas las vistas.
- Se corrigieron los colores del texto en el menú móvil para asegurar su correcta visibilidad.
- https://www.loom.com/share/3c2bdc58de0846249d13b6da07d3a786

##### FUNDACION EN CUENTOS
#### redteam/encuentos/correcciones-textos-navegacion
- Se corrigió la navegación del curso para que el botón "Siguiente" lleve correctamente a la siguiente lección.
- Se realizaron correcciones de texto y acentuación en distintas secciones del curso.
- Se corrigió el flujo para usuarios con curso completo, permitiendo continuar correctamente hacia la parte práctica.
- Se agregó validación para usuarios que solo tienen el curso teórico, mostrando un mensaje e impidiendo avanzar a la parte práctica.
- https://www.loom.com/share/8db1854b9850448d9fbb721e77aa6c26

# [v2.11.3.26] - 30 de Octubre de 2025

##### MAURTEN
#### josesand/maurten/drinkmix-v2
- Corrección de estatus por default en pedidos en el panel.
- Implementación SEO para vistas y productos.
- Actualización de favicon.
- Nuevo diseño para Drink Mix.
- Etiqueta fórmula mejorada para Drink Mix.
- Botón "Quiero saber más" en tienda para Bicarb System.
- Redireccionamiento correcto a categoría desde la vista individual del producto.
- https://www.loom.com/share/c109c6c483d3485a8909a30c508b7bbf

# [v2.11.3.25] - 29 de Octubre de 2025

##### HOTFIX BUZZ
#### tanyagu/buzz/hotfix-habilitar-sitio-web
- Habilitar el swtich de sitio web para usuarios que no pertenecen a un perfil empresarial
- https://www.loom.com/share/2a9c7ccc9a4c4e9f999b23df9da72c7f

##### BLOGUI SOPORTE HOT FIX
#### blue/qa/blogui/soporte/v2.8.4.4
- Fix no esta cargando la informacion en los challenges al crear un articulo por lo que no se pueden vincular a un challenge
- Habilitadas mención de usuarios y bloguis al editar un articulo
- Cambio en metadata para incorporar información de los challenges al enviar un link
- Fix fecha de blogui challenge
- Fix notificación de un nuevo seguidor
- https://www.loom.com/share/07729c5646b04650acc290dd6d48ebfb
- https://www.loom.com/share/ecd1631467e440bead664a5238f76291

# [v2.11.3.24] - 29 de Octubre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.4.3
- Fix aparece todavia que estas participando en challenges que ya acabaron al crear un articulo
- Fix no hay barra de herramientas del editor en vista movil
- Fix al etiquetar en comentarios no se puede mencionar a 2 o mas
- https://www.loom.com/share/054cd4fbba7d442791bd46c747abf2c2
- https://www.loom.com/share/88bb1ed3401f42d08a4797633dcb95cc

##### KUBOTIX
#### Ramiro/kubotix/CCK-2226-descarga-masiva-facturas
- CCK-2226: [Ángel Emanuel] Descarga masiva de facturas
- https://www.loom.com/share/1ab0ca7341fa478d8e87c7af8900c3be

##### MAURTEN
#### redteam/maurten/fix-local-storage
- Se corrigió el manejo de cupones en el carrito de compras.
- Se eliminó la dependencia del local storage para almacenar información de cupones.
- Ahora los cupones se gestionan mediante los endpoints del sistema en lugar del local storage.
- Se solucionó el problema que impedía aplicar un nuevo cupón cuando existía uno previamente guardado en el local storage.
- Se validó que al eliminar un cupón, este ya no se muestre en el carrito ni se conserve al recargar la página.
- Se verificó que al agregar nuevos productos al carrito, los cupones aplicados se mantengan correctamente hasta completar el pago.
- https://www.loom.com/share/d5c5eae7b67b4672ba274e6f457f9c8f

# [v2.11.3.23] - 28 de Octubre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.4.2
- Fix flashazo al entrar en crear-articulo
- Fix fecha de edicion en articulos y en tarjetas de articulos
- Fix error menciones de usuarios
- Fix emojis no se ven algunos en articulos
- https://www.loom.com/share/7a614fcaa8c8434d9923da5556ba0427
- https://www.loom.com/share/401f8706fe7d4723936b18b775ba801e

##### DABAR
#### redteam/dabar/segunda-fase
- Se implementó un nuevo módulo de Roles en el sistema DABAR.
- Se agregó la opción de crear nuevos roles, como "Administrador" y "Chofer".
- El rol de Administrador tiene acceso a vistas como Almacén y Dashboard.
- Se añadió validación para que la descripción del rol no pueda quedar vacía.
- Se permite activar o desactivar permisos específicos por rol.
- Se agregó funcionalidad para editar roles existentes.
- Se añadió la opción de archivar roles.
- Se implementó la asignación de roles a usuarios desde el módulo de permisos.
- Se configuró la funcionalidad de vista de inicio por instancia o por defecto.
- Se agregó la capacidad de establecer una vista personalizada de inicio por usuario.
- Se implementó la persistencia automática de la vista personalizada de inicio.
- Se creó un nuevo módulo de Permisos con la vista “Agregar usuario”.
- Se añadió funcionalidad para ver y administrar todos los usuarios del sistema.
- Se habilitó la creación de nuevos usuarios desde el módulo de permisos.
- Se incluyó la opción de asignar roles al crear o editar usuarios.
- Se agregó la posibilidad de editar información del usuario, como teléfono y notas.
- Se implementó la función para restablecer contraseña vía correo electrónico o manualmente.
- Se añadió la opción de desactivar usuarios desde el módulo de administración.
- Se habilitó la asignación de vistas de inicio por usuario.
- Se corrigió un error menor al momento de asignar roles.
- Enlace de demostración: https://www.loom.com/share/05c1917174674dfb9ac8e75e505d81ea

##### NODUM NADIE DISTRIBUYE
#### Ramiro/kubotix/CCN-331-ajustes-varios-nadie-distribuye
- CCN-331:[Brianda] Ajustes de nadien distribuye
- https://www.loom.com/share/eb50469f534d4abd9f04dea531411bb6

##### KUBOTIX
#### Ramiro/kubotix/CCK-2214-categorias-datos-fiscales
- CCK-2214:[Angel] Propagación de datos fiscales a productos desde categorías
- https://www.loom.com/share/5309330c589a444c9affcea19d49ebfe

# [v2.11.3.22] - 27 de Octubre de 2025

##### CICATRIZ
#### redteam/cicatriz/version-en-archivos
- Se añadió un idioma por defecto (inglés) cuando no existe la variable de idioma en localStorage.
- Se implementó la asignación automática del idioma por defecto en ausencia de configuración previa.
- Se agregó la gestión de versión a los elementos del sitio (archivos y CSS) para mantenerlos siempre actualizados.
- La nueva gestión de versiones evita la necesidad de borrar caché o refrescar manualmente cada ruta.
- https://www.loom.com/share/7b67bc35dea64efbaff04b97aaf76400

# [v2.11.3.20] - 24 de Octubre de 2025

##### MND
#### redteam/mnd/fix-secciones-editables
- Se corrigió el problema que impedía cargar imágenes en la vista de editar secciones.
- Se mejoró el modal de carga de imágenes, permitiendo seleccionar imágenes tanto desde un dropdown como mediante selección directa.
- Ahora las imágenes seleccionadas se muestran correctamente en la vista previa.
- Al guardar los cambios, las imágenes se actualizan correctamente en la sección correspondiente del sitio.
- https://www.loom.com/share/9a8a693186414bc1a4b7c6f2a910e7b0?sid=62b9cb13-6a2e-4036-b649-40dcb574d28b

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.4.1
- Cambio en el header del blogui challenge para volverlo mas explicativo
- Implementación de botón con formulario para crear una solicitud y crear un challenge propio
- Implementación de filtro por categorías
- Reestructuración de las cards de challenge para incluir imágenes y categoría
- Implementación de notificación al inscribirte a un challenge
- Implementación en panel de blogui admin para gestionar los challenge y las solicitudes de challenge
- Fix descripción de usuarios en artículos terminan en una sola palabra.
- Fix reload al quitar bookmark o highlight
- Fix lag o retraso al escribir cuando hay muchos errores ortograficos
- Fix scroll al dar enter se esta dando mal
- https://www.loom.com/share/20025ff520f84b3188fd0ddeb633217b?sid=4314b836-19b7-47f4-b114-f60196251fe1
- https://www.loom.com/share/b13fe339a0cb436890cda329c5cf254f?sid=6393e9c8-a195-4908-9de2-720eb7aceb11

# [v2.11.3.19] - 23 de Octubre de 2025

##### BLOGUI
#### blue/qa/blogui/web/v2.8.5.4
- Como usuario, quiero agregar, editar o eliminar mis redes sociales desde la sección de configuración del perfil, para compartir mis canales de contacto y facilitar la comunicación con otros usuarios
- Como usuario, quiero ver los íconos de sus redes sociales en la vista de perfil, para poder acceder fácilmente a sus cuentas externas
- Como administrador de la plataforma, quiero que el sistema envíe correos de forma automática a los usuarios, para que reciban recomendaciones personalizadas basadas en sus gustos e interacciones dentro de la plataforma
- Como administrador, quiero configurar y enviar correos automáticos y masivos que notifiquen a los usuarios sobre nuevas funciones, para mantenerlos informados de las mejoras del sistema y fomentar su uso
- Fix en el subrayado del autocorrector
- https://www.loom.com/share/11d2631d40fa4884ac1b25ac9031ac2f?sid=c288aec6-7052-4db0-a9c8-9ce32db2a096
- https://www.loom.com/share/f7f270a211de4e6794d88ef5b9c8d212?sid=778bd76e-7a30-4f9a-9667-7f7401a6db61
- https://www.loom.com/share/c2ecc26dfd7446079256433849da5ea8?sid=28410665-4f77-495f-b17e-4cd9e554ae11

# [v2.11.3.18] - 22 de Octubre de 2025

##### KUBOTIX
#### Ramiro/kubotix/CCK-2189-facturacion-cobros-masivos
- CCK-2189: [Brianda] Facturación de cobros masivos
- https://www.loom.com/share/107200b79c5e41e9a2021b89cf2f0e64?sid=80bfed8f-2b9f-4afd-9c0a-1b966f9fa3b2

# [v2.11.3.17] - 22 de Octubre de 2025

##### CICATRIZ
#### redtean/cicatriz/about-y-contact-dinamico
- Se implementó la gestión dinámica de las secciones “About” y “Contacto” desde el panel.
- Se agregó la posibilidad de crear y editar contenidos en múltiples idiomas (por ejemplo, español e inglés).
- Se permite crear nuevas secciones de tipo texto, imagen o enlace (link).
- Se añadió soporte para agregar imágenes o videos de fondo mediante enlaces de Vimeo.
- Se mejoró el manejo de grupos para organizar las secciones dentro de una misma página.
- Se implementó la funcionalidad para crear, editar y eliminar grupos y secciones desde el panel.
- Se añadió soporte para campos dinámicos de texto en la vista de contacto (cargo, correo, nombre).
- Se integró reconocimiento automático de palabras clave (cargo, correo, nombre, email) para posicionar correctamente los campos en la vista del sitio.
- Se habilitó la edición de color y tamaño de fuente de cada texto de forma independiente.
- Se implementó la opción de reordenar grupos mediante arrastrar y soltar o mediante flechas.
- Se añadió confirmación para la eliminación de secciones individuales o grupos completos.
- Se mejoró la sincronización del panel con el sitio, reflejando los cambios en tiempo real.
- Se ajustó la estructura de los grupos en Contacto para que cada miembro tenga sus campos de cargo, correo y nombre.
- Se añadió tolerancia para detectar variaciones en las palabras clave (por ejemplo, “email” o “nombre” en mayúsculas o minúsculas).
- Se documentó el proceso completo de creación, edición y eliminación de secciones mediante un tutorial en video.
- https://www.loom.com/share/96345440d6cd4965b16f4bc191ff4388?sid=ccefe8a4-44c1-44d5-b664-875abd7baf8a

##### LIBROS QUE TE LLEGAN
#### blue/qa/libros/v2.8.0.9
- Como usuario, quiero poder cancelar mi suscripción fácilmente desde un enlace, para evitar cargos no deseados.
- Como usuario, quiero actualizar mi dirección de envío, para asegurarme de seguir recibiendo mis libros aunque me mude.
- https://www.loom.com/share/534a047fd21b4a72ac14f0e35181f3b0?sid=bef812a3-ce31-42fb-a363-0b9b86a6b075
- https://www.loom.com/share/085b212b5a5647c9984b535b838a856d?sid=ead8f1f8-2c48-47b4-937c-3d40a8de7c44

# [v2.11.3.16] - 20 de Octubre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.4.0
- Implementación de blogui challenges
- Estandarización de iconos
- Rediseño en el articulo.
- Fix icono de dropdown en articulos se superpone a otros elementos
- fix color en bloguis rosas
- fix hover de algunos elementos en bloguis rosas
- https://www.loom.com/share/0489bb5cdf9248fbab6c8d2bca0490e3?sid=b0013fae-febf-4236-95ef-3f6198c99c2b

# [v2.11.3.15] - 17 de Octubre de 2025

##### FOOD FOR LIFE
#### redteam/ffl/fix-generador-de-videos
- Se corrigió la duración de los videos para múltiples personas, evitando que fueran más largos que el original.
- Se optimizó la carga y descarga de videos para mayor rapidez.
- Se garantizó que todos los videos se generen completos y con la misma duración.
- Se realizaron correcciones en la parte del SEO del sitio.
- https://www.loom.com/share/145d8f24962247cea922b41d744b5a08?sid=05e31763-b445-4823-85ae-c3c2f2575445

# [v2.11.3.14] - 16 de Octubre de 2025

##### LIBROS QUE TE LLEGAN
#### tanyagu/libros/LIB-SP21-2025-pixel
- Se añadió el pixel al sitio web

# [v2.11.3.13] - 16 de Octubre de 2025

##### LABSIN
##### labsin/qa/v2.11.20.1
- Vinculación múltiple de proveedores: cada insumo puede asociarse con más de un proveedor, ya no está limitado a uno solo.
- Gestión de costos por proveedor: se puede definir un costo unitario distinto para cada proveedor vinculado.
- Edición ampliada: desde la opción Editar insumo se accede al listado de proveedores asociados.
- Mejoras en la creación de requisiciones: se eliminaron campos restrictivos, dejando solo los necesarios (producto y proveedor).
- Búsqueda avanzada de productos: ahora se pueden buscar productos por categoría además del nombre.
- Visualización y edición dinámica: se pueden modificar cantidades directamente dentro de la requisición antes de aprobarla.
- Estado nuevo: se agregó un nuevo estado de requisición: “Recibida”.
- Impresión mejorada: formato de PDF con logo incluido y más datos relevantes.
- Vinculación con requisiciones aprobadas: solo se pueden generar entradas desde requisiciones aprobadas.
- Captura detallada en la entrada: ahora se especifican lote, almacén, costo, proveedor y evaluación de condiciones (empaque, temperatura, precio, etc.).
- Evaluación de recepción: se implementó un formulario de evaluación de entrega
- Actualización automática de existencias: al registrar una entrada, el sistema actualiza las existencias del almacén correspondiente.
- Bitácora de movimientos: ahora refleja los movimientos de entradas y actualizaciones de stock.
- Consulta de existencias por almacén: los insumos muestran existencias separadas por almacén y el total acumulado.
- https://www.loom.com/share/d199050d6f264494903baf4335dfccd3?sid=7687ad31-8daa-4661-b9a1-c29ca3d1f11f

# [v2.11.3.12] - 15 de Octubre de 2025

##### KUBOTIX HOT FIX
#### abraham/kubotix/fixes-librotfs
- Al eliminar un producto, el SKU se actualiza agregando " || Eliminado el yyyy-MM-dd HH:mm:ss"
- Se agregó validación para verificar que el producto existe antes de eliminarlo
- Se ajusta el servicio de busqued de productos en inventario para devolver el ID_ALMACEN y permita la salida y registro de merma de mercancía.
- https://www.loom.com/share/9f70adfc45b947969a6ad27380cfde20?sid=ec6016c0-a3aa-4f07-8d68-f59d4518b3a8

# [v2.11.3.11] - 15 de Octubre de 2025

##### TOIA STUDIO
#### redteam/toiastudio/fix-services-proyecto
- En la sección de servicios, se centró el contenido que anteriormente estaba alineado a la izquierda.
- Se ajustó el espaciado entre columnas en la sección de servicios para que sea uniforme.
- En la vista de proyectos, se corrigió el desbordamiento y la desalineación del título y resumen en ciertas resoluciones.
- Se estabilizó el diseño del bloque de imagen y texto en la vista de proyecto individual para mantener consistencia en todas las resoluciones.
- https://www.loom.com/share/65d683dd499145c1baec679d81aadca0?sid=5d69b07e-8ab2-434d-aa7f-f8cf4322c7a4

##### COMPRAREACTIVOS
#### redteam/comsoti/correccion-proveedores
- Se actualizó la sección de proveedores para mostrar nombres con mayor contexto institucional.
- Ahora los proveedores incluyen referencias completas a instituciones como el Instituto Politécnico Nacional y la Universidad Nacional Autónoma de México.
- https://www.loom.com/share/e96d377f9b3442269f83619bfe14993a?sid=15677ba0-4d8f-4b83-a625-fcd2c7184db4

##### FOOD FOR LIFE
#### josede/ffl/generador-de-videos-plantillas
- Se implementó el módulo de generador de videos personalizados para maestras dentro del panel.
- Se agregó la posibilidad de crear videos personalizados para eventos como cumpleaños o aniversarios.
- Se añadió la opción de seleccionar plantillas y categorías para los videos.
- Se incorporó la función para generar un solo video o múltiples videos mediante carga de archivo CSV con nombres de alumnos.
- Se añadió validación para archivos CSV, mostrando errores si el archivo está vacío o no contiene nombres válidos.
- Se implementó una vista previa del video con configuraciones de color, tipo de letra y posición del texto.
- Se agregó un resumen final con la configuración antes de generar el video.
- Se integró una barra de progreso que muestra el avance en la generación de los videos.
- Se habilitó la descarga individual o en formato ZIP de los videos generados.
- Se añadió el botón “Generar más videos” para reiniciar el proceso desde el paso 1.
- Se actualizó el módulo de webinars para permitir añadir el docente que imparte.
- Se añadió la opción de vincular videos adicionales al webinar desde el panel.
- En el sitio, se muestra el video del webinar y el docente correspondiente.
- Se permite definir un docente distinto para cada fecha de un mismo webinar.
- https://www.loom.com/share/e57dc1365eb34a898946e5ac4c6c689e?sid=dbbf3943-3da9-432c-bb8e-3a923cff6421

# [v2.11.3.10] - 15 de Octubre de 2025

##### HOT FIX DHONOR
#### Ramiro/dhonor/CCK-2230-hot-fix-nuevos-servicios-catalogos
- CCK-2030: [Ramiro] Hot fix Implementar nuevas API y actualizar las llamadas de interfaz para categorías, proveedores, tallas y unidades de medida
- https://www.loom.com/share/db4753bfaadf46818cbd5baf93c10ac0?sid=60af602a-4ced-4253-9b27-aea2febbf12d

# [v2.11.3.9] - 14 de Octubre de 2025

##### DHONOR
#### dhonor/qa/v2.11.20.2
- Liberación del módulo de catálogos para gestionar categorías, unidades de medida y tallas. Permite crear, editar y eliminar.
- Liberación del módulo de proveedores que permite registrar y administrar información comercial de proveedores.
- Liberación del módulo de inventario con administración de múltiples almacenes y productos. Incluye gestión de existencias con control de stock mínimo y máximo.
- Implementación de gestión de productos con imágenes, SKU, precios de venta y características personalizables (tallas, colores, medidas).
- Sistema de vinculación de insumos para fabricación con definición de cantidades y unidades de medida requeridas.
- Implementación de reportes automáticos de productos sobrantes y faltantes en inventario.
- Visualización de stock disponible vs reservado para control de inventario en tiempo real.
- Liberación del módulo de ventas para gestionar clientes con información detallada y notas de venta con folios únicos validados.
- Implementación de creación de órdenes personalizadas con múltiples productos y gestión de personas por pedido.
- Programación de fechas importantes (evento, promesa, brindis) y campos de observaciones personalizadas.
- Implementación de sistema de reserva automática de insumos al confirmar órdenes de venta.
- Control de estados de orden con flujo completo (planificado, confirmado, fabricado, entregado).
- Implementación de proceso de fabricación con consumo automático de existencias reservadas.
- Gestión de entregas parciales y totales por producto con seguimiento detallado.
- Implementación de generación e impresión de tickets de venta con desglose de productos, cantidades y totales.
- Liberación del módulo de contabilidad para control integral de cobros y pagos por orden de venta.
- Registro de abonos con múltiples métodos de pago (efectivo, transferencia, etc.) y generación automática de folios.
- Implementación de visualización en tiempo real de total pagado, saldo pendiente y fechas de primer y último pago.
- Historial completo de pagos por orden con detalles de montos, fechas y métodos utilizados.
- Implementación de resúmenes financieros detallados por orden con información general y estado de cuenta.
- https://www.loom.com/share/b4ee3fe51fe84e96985ec880a56f50c9?sid=21915fe9-ea0d-447d-b8a8-53b2d773c467

##### FUNDACION EN CUENTOS
#### redteam/encuentos/fix-encuesta-de-satisfaccion
- Se corrigió la descarga de la encuesta de satisfacción, ahora muestra si hay o no material disponible para descargar y permite la descarga correctamente.
- Se corrigió la paginación para que muestre la cantidad real de registros.
- Se verificó y corrigió el funcionamiento de las páginas adicionales en la paginación, asegurando que se muestren todos los registros.
- https://www.loom.com/share/a43542276fd346b09f3ae727ce97d680?sid=c8847867-ac69-49f3-97a1-a62535413861

##### TOIA STUDIO
#### redteam/toiastudio/frases-una-linea
- Se corrigieron textos por defecto en los proyectos, reemplazándolos por el texto correcto correspondiente a cada uno.
- Se añadió un indicador en el panel para mostrar cuántas secciones están activas y cuántas inactivas.
- Se agregó un botón para ocultar o mostrar las secciones inactivas dentro de la vista de cada proyecto.
- Se mejoró el flujo de gestión de secciones para evitar desorden cuando hay muchas secciones activas e inactivas.
- https://www.loom.com/share/af76d377bc914466b34e50487882e308?sid=cf6e021e-39f9-423f-b328-dda3b4db18ae

# [v2.11.3.8] - 13 de Octubre de 2025

##### CICATRIZ
#### redteam/cicatriz/fix-reproduccion-ios
- Liberación a producción del sitio completo de CICATRIZ.
- Inclusión del apartado de directores en la portada.
- Implementación de vistas individuales para cada director.
- Agregada la nueva sección "Umbral" con directores recientes.
- Implementación de vistas individuales para los nuevos directores en "Umbral".
- Actualización del apartado "Nosotros".
- Actualización del apartado "Contacto".
- https://www.loom.com/share/3f6b0319bdd14cb1829ce8d3729b0662?sid=7f0aeb1f-e588-4500-b79e-ed86d0a6a302

# [v2.11.3.7] - 10 de Octubre de 2025

##### FOOD FOR LIFE
#### redteam/ffl/webinars-sin-fecha-etiqueta-masterclass
- Se ocultaron los webinars sin fecha.
- Se reemplazó la numeración simple (1, 2, 3, 4, 5) por el formato “Clase” seguido del número correspondiente.
- Se añadió un botón de inicio para regresar al inicio del sitio.
- En el panel se agregó un buscador para mejorar la gestión de la información.
- https://www.loom.com/share/f2faf38229f84a5c89fd7a71d710e79b?sid=2181bb08-4959-4713-8d25-d167d97a7897

##### TOIA STUDIO
#### redteam/toiastudio/correcciones-generales
- Se unificó el tamaño de fuente en vista de escritorio a 11 píxeles para todas las páginas.
- Se eliminaron frases largas en la página de inicio, manteniendo solo las que ocupan una o dos líneas.
- Se ajustó el tiempo de aparición de las frases aleatorias a 7 segundos, con mayor duración en pantalla.
- En la sección de proyectos, se agregaron los campos de año, título, resumen y descripción.
- En la vista de proyecto individual, se agregó espacio entre imágenes consecutivas en pantallas pequeñas.
- Se ajustó la tipografía en las secciones de servicios, diario y contacto.
- Se actualizó el título del sitio.
- Se reemplazó el favicon del sitio.
- https://www.loom.com/share/1c424096477646cbb5936acbe4a5b0ce?sid=4e690788-882f-4ab7-a2d7-092560037583

# [v2.11.3.6] - 09 de Octubre de 2025

##### FOOD FOR LIFE
#### edgarjh/ffl/unificacion-tienda
- Se unificaron las secciones de “masterclass” y “teóricos” en una sola dentro del apartado de tienda.
- En la sección de “prácticos” se dejaron únicamente los cursos pregrabados.
- Se actualizó la información de los webinars para que aparezca “Imparte Iliana Martínez” únicamente en el correspondiente.
- En el apartado de blog se eliminó el banner inicial.
- Se realizaron correcciones generales en el blog.
- https://www.loom.com/share/185909a7f2694ddbb1db679b6c40e56b?sid=daac06c8-1403-4ce1-b2a9-6600567862d2

##### TOIA STUDIO
#### redteam/toiastudio/fix-responsividad
- Se corrigió la alineación del texto principal en resoluciones entre 1200px y 1300px.
- Se ajustó el texto en la vista de proyectos individuales para evitar desbordamientos en resoluciones pequeñas y medianas.
- Se alinearon correctamente el título y el año en los proyectos individuales.
- Se eliminó el efecto en las imágenes dentro de la sección de proyectos.
- https://www.loom.com/share/17decde60b3d487c84ae9728996c4428?sid=9fe4c5b1-3d2d-44a6-be65-276731dcdece

# [v2.11.3.5] - 08 de Octubre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.3.8
- Fix auto corrector en móviles
- Fix botón de publicar no tiene mismo font size
- Fix scroll en crear articulo cuando el texto es largo
- Fix en modal de revisión ortográfica no sirve el ignorar palabra o ignorar todas
- Fix menú de categorías en mis artículos y perfil no se ve bien en vista móvil
- Fix en el menú de categorías algunas categorías con nombre largo se salen del espacio del cuadro
- fix editor buttons en articulo al editarlo
- Al eliminar un comentario que tenía comentarios anidados, y tu tienes una notificación de like de tu comentario anidado, al archivarse el original, se elimina la notificación pero no el puntito de new notificación
- Fix registro después de eliminar tu cuenta permanentemente
- https://www.loom.com/share/5e8dbbd5d1174fb5bdc9551fc08a922f?sid=66f53778-2a1e-440f-9ee1-c4b0e1fdfe9e
- https://www.loom.com/share/5170d8ec998145669fc75b7460e9d7ee?sid=1c78735d-d479-40e3-a029-6bbe21d03152

# [v2.11.3.4] - 07 de Octubre de 2025

##### FUNDACION EN CUENTOS
#### luquin/encuentos/fix-inicio-cupones
- Se corrigió la reproducción automática del video de inicio para que no se inicie duplicadamente.
- Se solucionó el problema de reproducción continua del audio, asegurando que se detenga al pausar o cancelar.
- Se actualizó el número de contacto de WhatsApp al nuevo proporcionado.
- Se corrigieron errores en el registro al aplicar cupones, asegurando que se aplique correctamente antes de generar la orden.
- Se validó la aplicación de cupones del 100% para cursos completos.
- https://www.loom.com/share/64c2b10efc684f7c93aa797afdc0a0dd?sid=253229ee-b12b-40c2-9d24-fa80f09f7221

##### TOIA STUDIO
#### redteam/toiastudio/nuevo-diseño
- Se corrigió la carga de los fragmentos de video para que se muestren de forma aleatoria y coherente.
- Se mantuvo el estilo del video con proporciones ajustadas, sin ocupar toda la pantalla.
- Se corrigió la fuente y el color del texto para que coincida en todos los elementos.
- Se ajustó el tamaño de la fuente para que se mantenga consistente sin importar la resolución.
- Se mejoró la redirección de enlaces o copiado de minutos en el video.
- Se optimizó la carga de contenido para reducir tiempos de espera.
- https://www.loom.com/share/19392b7ad3054d69b67fc188a3059ea3?sid=f38e51bd-3f2a-4564-9fc2-d36a65e48a9f

# [v2.11.3.3] - 06 de Octubre de 2025

##### FOOD FOR LIFE
#### marcosda/ffl/webinars-quizzes
- Se implementó una nueva vista llamada "Quizzes" dentro del módulo de Webinars.
- Se añadió la funcionalidad para crear nuevos quizzes asociados a un webinar existente.
- Se incorporó la opción de agregar y editar preguntas dentro de cada quiz.
- Se agregó soporte para preguntas de tipo abierta con respuesta manual.
- Se agregó soporte para preguntas de opción múltiple, permitiendo seleccionar más de una respuesta correcta.
- Se añadió la capacidad de guardar las respuestas configuradas en cada pregunta.
- Se implementó la función para asignar quizzes a un webinar específico.
- Se agregó la posibilidad de seleccionar la clase o sesión del webinar a la cual se asignará el quiz.
- Se incorporó la opción de establecer orden, fecha de inicio y fecha de fin en la asignación del quiz.
- Se habilitó la vista del lado del alumno para acceder a los quizzes dentro de sus webinars.
- Se añadió un apartado específico de "Quiz" dentro de la clase del webinar para los alumnos.
- Se implementó el inicio del quiz mostrando el total de preguntas.
- Se añadió la función de envío del quiz con calificación automática.
- Se agregó la visualización de preguntas correctas e incorrectas después de enviar el quiz.
- https://www.loom.com/share/295d03ba8b9a42d681c8b0f856c2686f?sid=ac0b36e2-cc9a-4b4c-a353-175a81224c3c

##### MAURTEN
#### redteam/maurten/ocultar-pop-up
- Se removió el modal emergente relacionado con el "Chicago Marathon".
- Se eliminó la visualización del producto para reservar asociado al "Chicago Marathon".
- https://www.loom.com/share/96aa903a627b4185941cbb83a664624f?sid=82ad051a-edde-4a5b-a2df-490cea9cd24a

# [v2.11.3.2] - 02 de Octubre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.3.7
- Cambio en modal de reporte de usuarios, artículos y comentarios
- Cambio en seccion de soporte para incluir el historial de reportes
- Implementación de apelaciones a reportes cuando eliminan tu contenido
- Correo de apelación cuando te eliminan contenido por un reporte
- Cambios en panel de reportes
- Implementación de panel de soporte para dar seguimiento a reportes de soporte
- Envió de correo confirmando tu reporte en soporte
- Fix de recuperación de bloguis eliminados
- Fix articulos duplicados en para ti
- Fix a las redirecciones de cuenta inactiva, cambio en el menu de cambiar contraseña o dar de baja y arreglos de css
- Fix mensaje en swal al validar contraseña adaptado para cada opcion(eliminar cuenta o cambiar contraseña)
- Fix id incorrecto en login normal
- Cambio del endpoint de login de usuarios publicos a uno custom para blogui
- Cambio del endpoint de cambio de contraseña para cambiarla en usuarios publicos y en tablas de blogui para consistencia
- Implementado bloqueo de usuarios desde el perfil
- https://www.loom.com/share/712f2235922f4868af54673c95c54631?sid=0db8617d-a068-4067-9e03-4c9acb1f6398
- https://www.loom.com/share/d4ccd6c1f56a459f97534070be023dba?sid=0b708f2f-b9de-4727-82e2-fe60dd107a02
- https://www.loom.com/share/9aad922bcd444ec9a0881fcb4ac70635?sid=bcef29b8-f23b-4fbd-b8e4-d244aca2dcbe

# [v2.11.3.1] - 03 de Octubre de 2025

##### LIBROS QUE TE LLEGAN
#### sebdi/libros/LQTL-SP18-gestion-suscripciones
- Como administrador, quiero gestionar las suscripciones desde el panel de control, para supervisar, modificar y dar seguimiento al estado de cada suscripción de manera eficiente
- https://www.loom.com/share/ef3d1d2e9d824a9e84a298f6f3b800b3?sid=bdd89944-5842-4f64-97a3-a6a4f65f4059

# [v2.11.3.0] - 02 de Octubre de 2025

##### BLOGUI
#### blue/qa/blogui/v2.8.4.8
- Como usuario, quiero ver una lista de los bloguis que he eliminado con los detalles (título, contenido, fecha de eliminación), para que pueda revisar el contenido que ya no está visible públicamente.
- Como usuario, quiero tener la opción de restaurar un blogui eliminado, para que vuelva a estar disponible y visible en mi perfil.
- Como usuario, quiero poder eliminar permanentemente un blogui desde la lista de eliminados, para que se borre completamente del sistema si ya no deseo conservarlo.
- Habilitar en el panel de administrador que puedan configurar las fechas en las que quieren que se muestre el modal, con su título, contenido y link de video
- Tooltip que muestre la categoría completa de las tarjetas que estan en la vista de mi perfil
- Como administrador de la plataforma, quiero obtener un listado de los emails de los usuarios y los 5 bloguis con mayor interacción publicados en la última semana, para enviarlos manualmente a los usuarios como recomendaciones relevantes.
- Organizar por categorías las tarjetas de los bloguis publicados en mi perfil
- https://www.loom.com/share/f614f636e1f94fbdbb5d2cfee4614315?sid=6bf963b1-d133-40b2-abc2-e6020708a100

# [v2.11.2.27] - 30 de Septiembre de 2025

##### BLOGUI
#### hugogu/blogui/LO-SP19-2025-corrector-hunspell-full
- Autocorrector con librería nspell
- https://www.loom.com/share/66508cd3193b4a9c88f6310437995d96?sid=52ea662f-bbe5-47e6-91b0-622458d9b3b3

# [v2.11.2.26] - 29 de Septiembre de 2025

##### FUNDACION EN CUENTOS
#### redteam/encuentos/instituto-con-mayusculas
- El nombre del colegio ahora se convierte automáticamente a mayúsculas sin importar cómo se escriba.
- Se agregó una restricción para que el nombre del colegio tenga un mínimo de 3 caracteres.
- Se añadió una validación para que el número de teléfono sea exactamente de 10 dígitos.
- https://www.loom.com/share/ed3fd2d190f14698add19c9b4c66c811?sid=73019928-aef2-4054-acdd-b931885d0c31

##### CICATRIZ
#### redteam/cicatriz/enlaces-de-video-panel
- Se agregó un nuevo campo opcional en proyectos para incluir un enlace de video externo.
- Se implementó validación para asegurar que el enlace tenga una extensión válida y se eliminen los espacios en blanco al inicio o final.
- Se añadió la posibilidad de agregar un enlace de video en cada sección de videos para no depender de un video cargado directamente.
- https://www.loom.com/share/3cf86b7e03c0429aa006d5033f27ea15?sid=8c79e0f7-678d-4f8a-bec3-4c41af87b816

##### MAURTEN
#### redteam/maurten/hot-fix-dhl-v2
- Se trabajó en el endpoint de la webhook para la carga en DHL, eliminando la dependencia de un endpoint externo en Nodum.
- Se integró directamente en PHP la lógica que antes realizaba el endpoint externo, permitiendo ejecutar todo el proceso internamente.
- Se creó una función para generar el CSV de DHL que recibe los datos necesarios (ID de orden, ID de usuario, ID de instancia y base de datos).
- Con este cambio se evita el error de petición fallida, asegurando que la carga a DHL se ejecute correctamente desde el mismo sistema.
- https://www.loom.com/share/4c99b5ea8c8f426d99dee212516a6800?sid=20371d09-59cc-49b4-b2cd-a8280fa0cab7

##### LIBROS QUE TE LLEGAN
#### blue/qa/libros/v2.8.0.6
- Registro de la referencia externa y hash
- Fix en el llenado de la información del ID de pago y preaproval
- Envio de correos desde la webhook
- https://www.loom.com/share/46671ff586954016867e211f35876858?sid=a06dbc20-74d1-4425-960b-bae08cedb2e8

# [v2.11.2.24] - 25 de Septiembre de 2025

##### FOOD FOR LIFE
#### redteam/ffl/hot-fix-correo
- Se eliminó la condición que enviaba un correo cuando se realizaban cambios en la fecha de un webinar.
- Ahora ya no se envían correos al ajustar la fecha de un webinar.
- https://www.loom.com/share/25c745a1eaf045488e0964a846c5b7df?sid=0750be3a-439b-4c18-9c45-7df3454f1ad5

##### LIBROS QUE TE LLEGAN
#### tanyagu/libros/corrección-alcaldía
- Corrección en la palabra Alcaldía
- https://www.loom.com/share/b70b9d5d91774ce3a8f3293fba23b371?sid=6b150959-11a6-473d-a671-4fc201926157

# [v2.11.2.22] - 24 de Septiembre de 2025

##### HOT FIX SALVACON
#### Ramiro/vindgroup/CCK-2210-hot-fix-ajuste-calculos-fin-semana
- CCK-2210:[Ramiro] Hot fix ajuste de cálculo de horas extras para el fin de semana en el reporte semanal
- https://www.loom.com/share/763030b60d764408815c72a12fe0966c?sid=8b2b0d9e-e375-4569-baed-015066787bdd

##### LIBROS QUE TE LLEGAN
#### tanyagu/libros/LQTL-SP18-2025-vistas-pago-fallido&pendiente
- Ajuste en el redireccionamiento de las secciones en la vista de inicio
- Se quitó el número de suscripción en el nombre de la suscripción que aparece en el link de Mercado Pago
- Vistas de pago pendiente y pago fallido
- https://www.loom.com/share/c82672a338dc4f8cb9540750fbadb591?sid=23fcc738-b77f-4b2b-9d1b-3a79063e3224

# [v2.11.2.23] - 23 de Septiembre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.3.6
- Implementación de sistema de bloqueo de usuarios.
- Implementación de eliminación de cuenta temporal y permanente.
- Implementación de sistema de reportes para usuarios, artículos y comentarios.
- Implementación de sección de soporte.
- https://www.loom.com/share/d0fa0c62c5f546a6b52a2425d7bc1e57?sid=acabaa4f-f5e5-4380-aa07-15e6b88b45bf
- https://www.loom.com/share/f21fa3306e7f472aada9508834b79239?sid=382315aa-d421-4bf3-bf31-03d2fc49a0ca
- https://www.loom.com/share/0817f2eec6ea44f19499b5f6fae0dd19?sid=2b50d88f-2012-4349-a18a-e00f64eed48c
- https://www.loom.com/share/cc8806c26d414046b915c1afa24c6c16?sid=ee9a090e-6287-495a-881b-b2c39d52ded4

# [v2.11.2.21] - 22 de Septiembre de 2025

##### LIBROS QUE TE LLEGAN
#### tanyagu/libros/LQTL-SP19-2025-complemento-ajustes
- Cambio en el flujo de pagos de suscripción ya se empleará la condición después del día 3
- Se agregar los campos de número exterior, número interior, código postal, etc
- Correcciones en la vista de confirmación de pago
- Se cambio la recepción del correo de la vista de suscripción, a la vista de la confirmación de pago

# [v2.11.2.20] - 19 de Septiembre de 2025

##### EL DESASTRE
#### ivanda/nodum/CCN-330-fix-agregar-producto-individual
- Hotfix de un problema al añadir un producto al carrito desde la vista individual
- https://www.loom.com/share/6663ad8d436441df8f5a42f5438f2346?sid=5f07ced4-90b7-4614-8612-56aa0ecca474

##### LIBROS QUE TE LLEGAN
#### tanyagu/libros/LQTL-SP19-2025-cambio-correo
- Cambio de correo de noreplay por el de contacto@librosquetellegan.mx
- Mostrar un mensaje de los datos que hacen falta
- Ajuste en las validaciones del teléfono
- https://www.loom.com/share/44d75b0171bf4f4ba4cf7bb69807d56b?sid=36d2c6c5-8b0f-4592-9211-397b5624af71

# [v2.11.2.19] - 19 de Septiembre de 2025

##### LIBROS QUE TE LLEGAN
#### tanyagu/libros/LQTL-SP19-2025-flujo-despues-dia-3
- Se habilitó el formulario de contacto
- Se hizo el ajuste en los íconos de las redes sociales
- Se ajustó el flujo para las suscripciones que se registran después del 3 de cada mes
- Validación en el registro duplicado de usuarios y suscripciones
- Se actualizan los datos del usuario y se registra una nueva suscripción
- https://www.loom.com/share/a776a4f7c49e449db870c8415e276963?sid=0798d43a-2b4e-460c-b75c-6ca67726e1d9

# [v2.11.2.18] - 18 de Septiembre de 2025

##### HOT FIX SALVACON
#### Ramiro/vindgroup/CCK-2205-hot-fix-ajuste-calculo-horas-reporte-semanal
- CCK-2205:[Ramiro] Hot fix corrección de cálculos de horas extras y horas efectivas en el reporte semanal
- https://www.loom.com/share/c1bdd2b4ae924acc9f4a155ff42c1b85?sid=b60a36ec-517c-4f53-99ce-660ba595d858

##### LIBROS QUE TE LLEGAN
#### tanyagu/libros/LQTL-SP19-2025-retomar-correcciones
- Como usuarios, quiero ver una página clara que me explique qué es el club, para entender el valor que ofrece la suscripción
- Como usuario, quiero ver los libros que se han enviado mes a mes, para saber qué tipo de contenido recibiría.
- Como usuario, quiero ver las editoriales aliadas, para identificar la calidad y estilo de lectura del club.
- Como usuario, quiero consultar una lista de preguntas frecuentes organizadas por temas, para resolver mis dudas sin contactar soporte.
- Como usuario, quiero tener un formulario de contacto al final de la página, para poder enviar una duda específica si no encontré mi respuesta.
- Como usuario, quiero actualizar mi dirección de envío, para asegurarme de seguir recibiendo mis libros aunque me mude.
- Como usuario, quiero visualizar claramente los botones “Suscríbete” en todo momento, para acceder fácilmente al flujo de compra.
- Como usuario, quiero seleccionar el tipo de suscripción (mensual, semestral o anual), para elegir el plan que más me convenga.
- Como usuario, quiero ingresar mis datos personales y dirección de envío, para que el libro llegue correctamente.
- Como usuario, quiero que el sistema me informe claramente que el cobro de la suscripción se realizará a través de Mercado Pago, para saber qué plataforma procesará mi pago y tener confianza al ingresar mis datos.
- https://www.loom.com/share/12d130e67a4e42c39d784e9d7fe8f5ee?sid=d89df850-3118-423f-ac4b-8d9c1df2d120

##### FOOD FOR LIFE
#### redteam/ffl/calendario-clases
- Desde el panel, al modificar la fecha de algún webinar se notifica a los usuarios inscritos a dicha fecha.
- Desde el sitio, los usuarios pueden agregar las fechas importantes de los webinars a su calendario.
- Correcciones de interfaz para webinars desde el panel.
- https://www.loom.com/share/b08428f1b4fb4b3796a648ae60612dc4?sid=4c94cd8e-3105-4d09-b86a-1b2b22d4779a

# [v2.11.2.17] - 17 de Septiembre de 2025

##### KUBOTIX
#### abraham/kubotix/hotfix-mostrar-sku-reporte-punto-de-venta
- Se ajusta el reporte detallado de la bitácora del punto de venta para que aparezca el SKU también
- https://www.loom.com/share/29954a577d224ee59d243184ed447720?sid=8f1a1fc9-8900-4e8d-8f28-04dad385189c

# [v2.11.2.16] - 17 de Septiembre de 2025

##### SELSSA
#### blue/hotfix/selssa/fixwhatsapp
- Ahora, al presionar el botón de Contáctanos por WhatsApp, se dirige correctamente al WhatsApp asociado al número solicitado.
- https://www.loom.com/share/e127356f10e541d4b8249b9d2a01f81d?sid=22527b2b-c670-47b3-b200-ec698c4216fd

##### CALER
#### shepich/CALER/v2.8.1.6
- Como administrador, quiero acceder a una vista detallada de un lead con toda su información, cotizaciones relacionadas, historial de comunicación y notas, para dar seguimiento completo.
- Como administrador, quiero dejar comentarios o notas internas por cada lead, para documentar las interacciones y próximos pasos.
- Como administrador, quiero acceder a una vista detallada de un lead con toda su información, cotizaciones relacionadas, historial de comunicación y notas, para dar seguimiento completo.
- Como administrador, quiero dejar comentarios o notas internas por cada lead, para documentar las interacciones y próximos pasos.
- Como administrador, quiero programar una fecha de seguimiento y tener un filtro por "seguimientos del día", para no olvidar hacer contacto con leads activos.
- Como administrador, quiero poder cargar leads en lote desde un archivo Excel, para ahorrar tiempo al importar datos masivos.
- Como administrador, quiero generar una cotización desde la ficha de un lead, seleccionando el curso, número de participantes, modalidad y tipo de cliente (física o moral), para facilitar el proceso comercial.
- Como administrador, quiero que el sistema calcule automáticamente el total de cotizaciones individuales con base en los descuentos, impuestos y retenciones configurados, para evitar errores manuales.
- Como administrador, quiero que el sistema calcule automáticamente el total de cotizaciones múltiples con base en los descuentos, impuestos y retenciones configurados, para evitar errores manuales.
- Como administrador, quiero guardar y exportar la cotización en formato PDF, para enviarla al cliente fácilmente.
- Como administrador, quiero consultar todas las cotizaciones creadas con su estado (creada, enviada, aprobada, rechazada), para dar seguimiento al proceso de venta.
- Como administrador, quiero definir los parámetros de descuentos y retenciones desde un módulo de configuración, para que el cálculo se adapte a nuestras políticas.
- https://www.loom.com/share/52fe2fbacd694ed7a032dd193a0f20f9?sid=f8ed67b5-840d-43e8-91a5-2eff08e9cf7c
- https://www.loom.com/share/c474ebeb9a3e4c94bd7e2229d0d6c691?sid=b803a7b1-5d52-4196-ae90-c73627050361
- https://www.loom.com/share/0261528e844d46ed95ff04c1061da278?sid=45229a41-a86e-4da7-bf3b-e24698d878d4
- https://www.loom.com/share/64c31a8e16a5457fb1b6c71080f1696e?sid=ba5b767c-6536-40a9-81af-74b75ebc4033

# [v2.11.2.15] - 15 de Septiembre de 2025

##### FOOD FOR LIFE
#### ninfagu/ffl/ajustes-comida-sana
- En la landing “Comida Sana, Vida Sana” se actualizaron las flechas de la sección “Tu transformación” con un diseño más atractivo acorde al estilo del sitio y se eliminaron los números, dejando solo las etapas y flechas.
- Se corrigieron fechas, además ahora aparece correctamente el horario y formato según la fecha seleccionada.
- En el aula se corrigieron opciones del header para coincidir con el sitio principal, incluyendo la versión móvil.
- Se ajustó el botón “Regresar” en aula para que dirija a la vista anterior en lugar de ir siempre al inicio.
- Se corrigió la etiqueta que mostraba “Drop in” al estar en una clase para que cambie según la categoría del webinar.
- En cursos en línea se corrigió la tipografía de los títulos.
- Se agregó botón de regreso en las vistas de clases.
- Se añadió meta tag de descripción.
- https://www.loom.com/share/45a8349693ea45d89a0eac9cf024a98b?sid=ca99c213-d683-48e1-9a47-c0b076793ab9

# [v2.11.2.14] - 11 de Septiembre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.3.5
- Modal para aceptar Términos y condiciones, tanto para usuarios nuevos como usuarios ya logeados
- https://www.loom.com/share/89d7ab8e873b4c1d8385fb7e8f7fa5a4?sid=9fb6d53f-35b5-4ac9-b33a-0e28e5ab3a2c

##### CALER
#### mafher/caler/v2.8.1.6/CAL-SP18-2025-fix-navegador-firefox
- Fix en el navegador de Firefox
- https://www.loom.com/share/16591a543075405ab5e659f44646467b?sid=52591c28-e766-409c-967a-5ad4f70bd66a

# [v2.11.2.13] - 10 de Septiembre de 2025

##### FOOD FOR LIFE
#### redteam/ffl/varios-ajustes
- En la landing de "Comida Sana, Vida Sana" se añadieron números y flechas de la sección "Tu transformación" para indicar la secuencia de pasos: aprende, cambia tu estilo de vida y transfórmate.
- Se corrigió la visualización de las fechas para que al seleccionar una muestre únicamente la modalidad recomendada (en línea o presencial) junto con los horarios correctos.
- En la tienda se corrigió la redirección en móvil que enviaba a la compra de curso en línea en lugar de compra taller.
- Se agregó flecha de "regreso" en la parte de aula al entrar a algún taller o curso en linea.
- Se agregó mensaje de “No hay instrucciones disponibles” en la sección de clases cuando no existan instrucciones.
- https://www.loom.com/share/ee4bb898b0bb403d919230f8a514fdd6?sid=3717234e-ac25-4db4-8020-28b07e12195a

# [v2.11.2.12] - 10 de Septiembre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.3.4
- Optimización de carga de notificaciones
- Fix ordenamiento de notificaciones en secciones
- Añadidas notificaciones en plataforma y por email de menciones de bloguis y de usuario
- Fix fecha de notificaciones y comentarios estaba mal calculada
- Mostrar solo 5 comentarios mas recientes
- Fix si eliminas un comentario, se archiva el comentario y todo el hilo de sus respuestas al igual que sus notificaciones
- Carga diferida de comentarios y reestructuración de carga de comentarios
- Optimización de carga hacia un comentario desde notificaciones
- Fix bookmark y subrayado en bloguis rosas
- Fix cards rosas en bloguiteca solo funcionaban en guardados
- Ya se envían correos de seguidores desde comunidad
- https://www.loom.com/share/02de9daa4ec6441a8b8bf5c9f539692e?sid=0647b74b-3478-4006-83dd-d23b8450eb5c
- https://www.loom.com/share/ec32fca017a34b908919c347616dbee9?sid=eddf6fd3-1770-4f42-9a4d-9c756cbd99cb

##### NUBIRA TALENTO
#### polo/clevercloud/talento/ajustes-en-formulario-y-certificado
- Migración del módulo de certificados a la instancia de CleverClock 3.0.
- Vista de certificados habilitada, que muestra información validada a partir de un QR (nombre del estudiante, periodo, duración, fecha de emisión, estado de validación).
- Rediseño del formulario de registro, adaptado al sitio actual.
- Opción en el formulario para seleccionar país (México u otro país).
- https://www.loom.com/share/de2ab52d91a94fd7b363dae8f402bfb3?sid=903724c3-cc7d-4740-9cef-9bc8e3208f77

##### HOT FIX SALVACON
#### Ramiro/vindgroup/CCK-2190-hot-fix-ajuste-calculos-reporte-diario-semanal-9.6
- CCK-2190:[Ramiro] Hot fix ajuste en el cálculo de horas efectivas en el reporte diario y semanal a 9.6
- https://www.loom.com/share/b51735de86424aefadcc69cd142d33fb?sid=332d2f87-cc5f-4b65-b6fe-1dfeb75bf52b

# [v2.11.2.11] - 8 de Septiembre de 2025

##### NODUM ELDESASTRE
#### lucanu/kubotix/CCK-2115-facturacion-tickets-punto-venta
- CCN-329: [Luis y Ramiro] Sitio de facturación de tickets de venta en el punto de venta.
- https://www.loom.com/share/fd1d5bad14024cf99eb4a93a2a97a1fc?sid=c962884c-02ef-4bc7-8146-8a824ab4c5fd

# [v2.11.2.10] - 8 de Septiembre de 2025

##### CALER
#### blue/qa/caler/v2.8.1.4
- Corregir el color del título de los cursos, para que se el azúl de la paleta de colores
- Justificar los textos
- Corregir la ortografía de los textos que tenían mayúsculas en medio de las oraciones
- De los horarios que se muestra de los cursos, eliminar el texto repetido del número de los días
- Corregir el nombre de las ISO
- Añadir signos de admiración en la oración principal
- Se ocultó el ícono de WhatsApp
- Se ocultó la sección de testimonios
- Ajuste en la visualización del precio de los cursos, para que muestre el precio y el texto “+ IVA“
- En la parte de información de contacto y el footer, quitar los correos que agregamos, por el correo: contacto@caler.com.mx
- Hacer el ajuste de la dirección: Agregar el número de la oficina
- En la parte de tablas los títulos deben estar pegadas a la izquierda para que quede estéticamente bien.
- El título de inicio se ven muy grandes las letras de descripción, casi al mismo tamaño del titulo
- https://www.loom.com/share/9f5165ae50c849cbaa30afb1b5e5bce0?sid=037a6c04-ffc5-41e7-8387-15c9004a7fd2
- https://www.loom.com/share/75fcfec814ce402486850f63dc5f7d5d?sid=20e408c7-62c0-4d59-9ab5-a187b113f80f

##### COMBUSTEC
#### tanyagu/combustec/COM-SP18-2025-ajustes-landing
- Se diseñó la landing page con la información principal solicitada.
- Se agregó sección con misión, visión, valores y compromiso de la empresa.
- Se añadió el botón para catálogo de productos, con redirección directa al catálogo externo.
- Se implementó la sección de servicios, incluyendo información sobre tableros electrónicos.
- Se configuró la sección Contáctanos con: Número de teléfono, Dirección de correo electrónico, Horarios de atención.
- Botón de acceso directo a WhatsApp.
- Formulario de contacto con campos: nombre, correo, empresa solicitante, teléfono, asunto y mensaje.
- Se añadió notificación de confirmación tras enviar el formulario, indicando el correo de recepción.
- El formulario envía correctamente la información al correo configurado.
- Se implementó footer con: Información principal de la empresa, Enlaces de navegación interna, Nombre de la empresa, Derechos reservados.
- https://www.loom.com/share/6801e39cff1445cfa52d61c7ed623cec?sid=51b6e50d-120f-4c27-8d74-8b66a677a3bf

##### FOOD FOR LIFE
#### ninfagu/ffl/comida-sana-vida-sana
- Se liberó la landing page de "Comida Sana, Vida Sana".
- Se añadió enlace en el header dentro de "Oferta Académica" hacia la nueva landing.
- Se configuraron los botones para redirigir a la vista de contacto.
- Se agregó sección con mensaje motivacional y pasos: aprende, cambia tu estilo de vida y transfórmate.
- Se implementó la selección de fechas con resaltado dinámico de la modalidad disponible (en línea o presencial).
- Se añadió sección de testimonios con citas en texto acompañadas de reels de Instagram.
- Se agregó sección de expertos con Mónica Strauss, Osvaldo Juárez y Wanda Alarcón.
- Se incluyó bloque final de invitación a formar parte de la comunidad.
- https://www.loom.com/share/6f8799ad1cb8410784bc193a3d8a0916?sid=87f4cf66-75b2-4cb4-933a-9f02eac052fc

# [v2.11.2.10] - 8 de Septiembre de 2025

##### CALER
#### blue/qa/caler/v2.8.1.4
- Corregir el color del título de los cursos, para que se el azúl de la paleta de colores
- Justificar los textos
- Corregir la ortografía de los textos que tenían mayúsculas en medio de las oraciones
- De los horarios que se muestra de los cursos, eliminar el texto repetido del número de los días
- Corregir el nombre de las ISO
- Añadir signos de admiración en la oración principal
- Se ocultó el ícono de WhatsApp
- Se ocultó la sección de testimonios
- Ajuste en la visualización del precio de los cursos, para que muestre el precio y el texto “+ IVA“
- En la parte de información de contacto y el footer, quitar los correos que agregamos, por el correo: contacto@caler.com.mx
- Hacer el ajuste de la dirección: Agregar el número de la oficina
- En la parte de tablas los títulos deben estar pegadas a la izquierda para que quede estéticamente bien.
- El título de inicio se ven muy grandes las letras de descripción, casi al mismo tamaño del titulo
- https://www.loom.com/share/9f5165ae50c849cbaa30afb1b5e5bce0?sid=037a6c04-ffc5-41e7-8387-15c9004a7fd2
- https://www.loom.com/share/75fcfec814ce402486850f63dc5f7d5d?sid=20e408c7-62c0-4d59-9ab5-a187b113f80f

##### COMBUSTEC
#### tanyagu/combustec/COM-SP18-2025-ajustes-landing
- Se diseñó la landing page con la información principal solicitada.
- Se agregó sección con misión, visión, valores y compromiso de la empresa.
- Se añadió el botón para catálogo de productos, con redirección directa al catálogo externo.
- Se implementó la sección de servicios, incluyendo información sobre tableros electrónicos.
- Se configuró la sección Contáctanos con: Número de teléfono, Dirección de correo electrónico, Horarios de atención.
- Botón de acceso directo a WhatsApp.
- Formulario de contacto con campos: nombre, correo, empresa solicitante, teléfono, asunto y mensaje.
- Se añadió notificación de confirmación tras enviar el formulario, indicando el correo de recepción.
- El formulario envía correctamente la información al correo configurado.
- Se implementó footer con: Información principal de la empresa, Enlaces de navegación interna, Nombre de la empresa, Derechos reservados.
- https://www.loom.com/share/6801e39cff1445cfa52d61c7ed623cec?sid=51b6e50d-120f-4c27-8d74-8b66a677a3bf

# [v2.11.2.9] - 5 de Septiembre de 2025

##### MAURTEN
#### redteam/maurten/mercadopago-v2.6.1
- Actualización de la versión de Mercado Pago a la 2.6.1.
- Instalación de la carpeta de Mercado Pago dentro de la carpeta `site/functions`.
- Compatibilidad garantizada con PHP 7.1 en adelante (servidor actual en 7.2).
- Ajustes menores para mejorar el funcionamiento de la integración.
- https://www.loom.com/share/544ce4eaf04149faaf6e991ff3a2fff4?sid=369d52b6-f45c-49a2-8c54-d3d14fcf3402

# [v2.11.2.8] - 4 de Septiembre de 2025

##### MAURTEN HOT FIX
#### redteam/maurten/-name-and-surname
- Diagnóstico: Mercado Pago no recibía los datos de nombre y apellido del cliente debido al uso de una versión muy antigua de la integración.
- Adaptación del código para que la versión antigua de Mercado Pago acepte y procese correctamente el nombre y apellido del cliente.
- Implementación del envío de nombre y apellido en el flujo de checkout.
- Ejecución de prueba de compra para validar el envío de los nuevos datos.
- Revisión completa del flujo de compra tras la implementación.
- Incidencia en Mercado Pago durante la prueba identificada como comportamiento esperado por un bug conocido en la plataforma.
- Loom: https://www.loom.com/share/75428f310f034f878ccd4218be1b98f5?sid=efaeb478-fa0d-4fd0-9919-f2b1fc2703be

# [v2.11.2.7] - 4 de Septiembre de 2025

##### MAURTEN
#### redteam/maurten/fix-nombre-mercado-pago
- Validación mejorada del nombre y apellido del cliente para evitar errores.
- Se exige que el nombre completo tenga al menos tres palabras (nombre, apellido paterno y apellido materno).
- Mejora en el diseño del componente de validación de nombre.
- Implementación automática para que se tome la primera letra correctamente.
- Actualización a la versión 2 del SDK de Mercado Pago.
- Corrección en el envío de datos: ahora se envían correctamente first name y last name a Mercado Pago.
- Se espera mejorar el puntaje y evitar rechazos por fraude con estos cambios.
- https://www.loom.com/share/2c92259ec3f047719ee7147a65e6857b?sid=432f9800-7674-47f8-bfc2-399ee11e3388

# [v2.11.2.6] - 4 de Septiembre de 2025

##### FOOD FOR LIFE
#### esmevar/ffl/hotfix-tienda
- Se corrigió en el header la redirección a la tienda, que antes apuntaba al sitio de alumnos ahora redirige a tienda.
- Se eliminó la descripción debajo del titulo de cada categoría en la tienda.
- https://www.loom.com/share/2207e4dbcd0240b3bef7dcc39cbe62a3?sid=51852679-341e-422b-a8db-53327deaeda6

##### MAURTEN
- Se corrigió la información de contacto en el sitio, actualizando el correo y el número correcto de Maurten.
- Se corrigió un error en el reporte de ventas que impedía mostrar el precio total del envío al seleccionar un producto.
- https://www.loom.com/share/591952e26ca74a178c24ce51c9d647dd?sid=925055f0-d99f-42bf-9851-9095db88cf50

# [v2.11.2.5] - 3 de Septiembre de 2025

##### MAURTEN
#### redteam/nodum/fixapi
- Se corrigió el problema con el producto Drink Mix 320 Caf 100, que anteriormente se mezclaba con el otro producto Drink Mix 320.
- Se corrigió la exportación a Excel para incluir la columna de precio de envío.
- Se ajustó la lógica para que el precio de envío se aplique por pedido.
- Ahora se muestran los totales al final del excel.
- https://www.loom.com/share/9b3cd21a21cf4a50b4d9a2b437e66e67?sid=c1071958-8675-49cb-bf76-37f21406f571

##### FOOD FOR LIFE
#### josede/ffl/aula/bienvenida-inicio
- Se corrigió el problema con los íconos que no se cargaban correctamente en producción.
- Se ajustó el diseño de las tarjetas en la vista de webinars para que tengan la misma altura y evitar espacios vacíos.
- https://www.loom.com/share/01d0fe752c7b40d3b1c634e2202f994a?sid=be0e9a7c-67b5-404a-9f4c-4f5f5fd6d0a5

##### BLOGUI
#### tanyagu/blogui/BLO-SP18-2025-mencion-usuarios
- Mencionar otros usuarios utilizando @
- Mostrar sugerencias de usuarios a los que sigo
- Ajustes en la mención de bloguis: Mostrar sugerencias de mis bloguis al poner solo la diagonal
- Ajustes en la mención de bloguis: Comience a buscar coincidencias en base a la primera letra que se ingrese
- Ajustes en la mención de bloguis: Mostrar el la descripción del blogui

# [v2.11.2.4] - 2 de Septiembre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.3.3
- Fix iconos de menú lateral en mobiles y listas en artículos destacados
- https://www.loom.com/share/2cf9a6ead6c949cd996b58c7be9c049f?sid=d9610598-66af-4f38-8b4d-b1df77bcfe69

# [v2.11.2.3] - 2 de Septiembre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.3.2
- Añadido bloguis destacados en color rosa, cards y vista de lectura en articulo
- Correcion de No Verificado a No verificado
- Correcion para mostrar la etiqueta de no verificado correctamente en mis-articulos, búsqueda general y por tag
- https://www.loom.com/share/2f7d4db3f67f483f99d3d535f94effc1?sid=e6f6f73e-fdc0-4445-a19e-431bfd0f556d

# [v2.11.2.2] - 2 de Septiembre de 2025

##### KUBOTIX
#### abraham/kubotix/fixes-implementaciones-generales-rapidas
- Implementación para que se pueda ingresar un folio manual aparte del código interno en una orden de venta
- Se implementa filtro en cuentas por cobrar para poder buscar por el código de una orden de venta.
- Se coloca un filtro por proveedor de los productos en el reporte de ingresos
- Se agregan los campos de fecha creación y fecha de entrada de una devolución de una orden de venta en la lista dentro de su vista individual
- Se muestra la fecha de creación y la fecha de entrada en el PDF de la devolución dentro de la vista individual de una orden de venta.
- https://www.loom.com/share/a38374a7824643babdcb0ed0f22b0dc6?sid=49eb67ed-6548-4acd-815f-8e94ed35102c

##### FUNDACION EN CUENTOS
#### red/qa/fcc/v2.17.25.0
- En el módulo de cupones se agregaron los campos de fecha de creación y fecha de actualización.
- En la vista de alumnos se agregó un filtro para mostrar únicamente usuarios activos, con posibilidad de filtrar también por cupón, estado o estatus.
- Mejora en la visibilidad del apartado de modas del wizard, con íconos más claros y organizados.
- Optimización en la generación de reportes: ahora son más ligeros (ejemplo de 2 MB) y se generan y descargan mucho más rápido, manteniendo la calidad.
- Corrección en los reportes para mostrar correctamente las fechas de creación y actualización de los cupones.
- Mejora en la seguridad: al dar de baja a un usuario, ya no puede seguir enviando tareas, corrigiendo un error previo.
- https://www.loom.com/share/977615bed725476bb0ad0b849a30b141?sid=4e915131-2564-4b28-9c77-62003ffff204

##### FOOD FOR LIFE
#### josede/ffl/aula/bienvenida-inicio
- Corrección de títulos en la landing de inicio, ajustando tamaño de letra y posición.
- Inclusión de todo el flujo en el mismo dominio para que los alumnos puedan comprar y tomar cursos sin necesidad de cambiar al sitio de alumno.
- Implementación de buscador y filtros para cursos y drop-ins.
- Sección de tareas pendientes y atrasadas en la parte izquierda de la vista de usuario.
- Vista de progreso de cursos, incluyendo tareas y ediciones disponibles para el usuario inscrito.
- Opción de referir a otros usuarios dentro del sistema.
- Sección de grabaciones de webinars y clases, con lista organizada y accesible desde la vista de usuario.
- Botón para descargar certificados desde el perfil del alumno.
- Nueva vista de progreso por módulo y progreso general del curso.
- Ajustes en visualización de videos y documentos dentro de los cursos.
- Funcionalidad para subir y visualizar archivos en las entregas de tareas.
- Calendario integrado con vistas por día y semana para todos los usuarios.
- Mejora en la vista móvil para mostrar cursos con filtros, buscador y progreso.
- Implementación de pestaña de eventos en la tienda para registrar congresos y webinars.
- Opción de inscripción a congresos desde la tienda de eventos.
- Ajustes en la visualización de cursos y su progreso en dispositivos móviles.
- Inclusión de un apartado para avisos o notificaciones dirigidas a los usuarios.
- https://www.loom.com/share/1d7801a3c2304491a8480b8e440727f3?sid=3713f311-a2cc-4d2a-90f0-44edeb984490

# [v2.11.2.1] - 1 de Septiembre de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.3.1
- Usuarios con cuenta no verificada tienen etiqueta "No verificado"
- Fix modal de likes no se ve completo en mobil
- Fix insignias en mobil al buscar y en algunas cards
- Fix hover de likes aun estaba activo en inicio y ya no debería estarlo
- Fix de error y optimización de carga de Notificaciones
- https://www.loom.com/share/b7b01f3700054250915b9915bc532ec7?sid=3c6e8729-a465-4483-8097-c6c4b88fc7e4
- https://www.loom.com/share/531eb614ea06401d80577b10bd2dc5e9?sid=565d7a0a-8198-4a5b-884b-5c08a31ac32b

# [v2.11.2.0] - 1 de Septiembre de 2025

##### MAURTEN
#### redteam/maurten/testing-28082025
- Implementación del flujo de reservación para el producto "Chicago Racepack".
- Modal inicial que aparece al entrar o recargar la página, con opción para reservar o cerrar.
- Visualización del producto en la tienda con etiqueta de "Chicago Maratón".
- Página del producto con nombre, descripción, lista de ingredientes y declaración nutrimental.
- Botón de "Reserva" disponible en la vista del producto.
- Modal de reserva que solicita nombre completo y correo electrónico.
- Envío de confirmación de reservación con mensaje "Tu pedido ha sido reservado".
- Correo automático al usuario con la información del producto y texto proporcionado.
- Panel administrativo actualizado para mostrar todas las reservaciones en la sección "Mensajes sitio web".
- Posibilidad de filtrar reservaciones por distribuidores o por maratón dentro del panel.
- https://www.loom.com/share/b3d574fd657b455b9ca95a375fbe5112?sid=697e3060-d53f-49d8-85ad-7ac00edda29c

# [v2.11.1.30] - 29 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.3.0
- Fix redirección en notificaciones de los comentarios no funciona en todos los casos
- Fix no se puede cambiar la foto de perfil
- Fix texto de comentario editado aparece al dar like ya que cambia la fecha de modificación del comentario
- Fix link copiado al compartir en Instagram esta mal
- https://www.loom.com/share/83e5e0fba015496b817686b3161e458a?sid=2a343b74-1a8d-42e6-9c1a-cff663da2343

# [v2.11.1.29] - 28 de Agosto de 2025

##### CLEVER CLOUD SUPERADMIN
#### polo/superadmin/fix-permisos-vistas-titulo-topnav
- Fix: Las vista dentro de un módulo ahora se ven aunque no estén bien configuradas
- Fix: Había problemas al dar permisos a un usuarios a módulos y vistas, ya quedó resuelto
- Fix: En la topnav había desaparecido el título del topnav ya sale nuevamente

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.2.9
- Registro no requiere verificación de email y hace login automáticamente
- Datos en configuración de perfil no se actualizan en la config de perfil pero si en la pagina global
- Desactivado temporalmente redirección a categorias-interes debido a que no tiene función aun
- Agregado a vistas protegidas config de perfil, guardados, comunidad y configuración
- Flashazo de compartir en /mis_articulos
- Fuera de sesión hay una línea que sobrepasa el header.
- No se abre foto de perfil en /mis_articulos
- Agregada responsividad a ver foto de perfil y cambio en la x
- Restaurada funcionalidad de compartir en /mis_articulos
- Diseño de insignia fuera de sesión está mal y también en vistas chicas.
- Vista de recuperar contraseña tiene los colores mal
- Login y registro con google también registran los usuarios en usuarios públicos
- Fix imágenes se ven mal en los artículos sin iniciar sesión
- Fix notificaciones a veces no aparece la mas reciente hasta recargar pagina
- Fix compartir en Instagram no abre en web
- Fix redirección a notificaciones de comentarios en hilo
- Fix likes con sesión no iniciada
- https://www.loom.com/share/e1dfe2f1d9fb40ff82ea1f76b829a86a?sid=ed3194ff-1f96-4b7c-af3f-184f28a0e9cb
- https://www.loom.com/share/44368e76a7c34b78b0a5d4f3e54be032?sid=36154761-452a-4d7c-b0b4-e85fefcce16a
- https://www.loom.com/share/41c88bb7f33c4bb7a88da89f239e0bc4?sid=25228ef7-f636-4887-aa2d-f35153dca951
- https://www.loom.com/share/f32973a0a83a464ebe85853ed3fa87f7?sid=f7bcab13-c792-4080-a39c-353c62127f85

##### HOT FIX NODUM
#### maugar/nodum/hot-fix/fix-hacer-compra
- Se corrigió un error, que no permitía proceder a la compra de los productos en el sitio de El desastre
- https://www.loom.com/share/457c7bf2e19f4d2da9563358420d1095?sid=e460e402-f0b0-404a-803c-31fdb305849f

##### HOT FIX SALVACON
#### abraham/vindgroup/hot-fix-loader-wizard-proyecto
- Se coloca un loader para que se pueda hacer compatible la vista de vindgroup wizard de los proyectos con los estilos CSS de clever.css que hizo Polo respecto a #clevercloud-loading
- https://www.loom.com/share/61236c8c39ce49ca97034ac5860ba7c4?sid=4959eecf-4ee4-4cfb-bb60-1543444adc7b

##### MAURTEN
#### esmevar/maurten/update-info-distribuidor
- Se actualizó el nombre del distribuidor (antes "Rueda Bike Café", ahora "El Camino Cycling Club").
- Se actualizó la dirección del distribuidor.
- Se actualizó la ubicación en el mapa del distribuidor.
- Se ordenaron alfabéticamente las tarjetas de distribuidores por nombre.
- https://www.loom.com/share/f2894c0051624a329d69e1ad3184e031?sid=492e63d3-8f93-47b7-bbaa-01f385e68ed6

# [v2.11.1.28] - 26 de Agosto de 2025

##### FOOD FOR LIFE
#### redteam/ffl/fix-api-lineamientos
- Actualización de un endpoint desactualizado para alinearlo con los lineamientos.
- Implementación de validaciones adicionales para mayor seguridad en el flujo.
- Inclusión de inserciones que permiten identificar con precisión el origen de los errores.
- Corrección en el manejo de errores para mostrar mensajes claros.
- Verificación de que los registros se guarden correctamente en la base de datos.
- Creación y confirmación de inscripciones en la tabla de webinars.
- Validación de la inscripción desde el panel administrativo.
- https://www.loom.com/share/061b191d07564e4e82fe718d28434dd4?sid=13df13e0-14fa-4935-9e40-7e81a0e1980f

# [v2.11.1.27] - 25 de Agosto de 2025

##### MAURTEN
#### redteam/maurten/fix-pedido-duplicado
- Se corrigió el problema de pedidos duplicados agregando una restricción en la base de datos para que los pedidos sean únicos.
- Se implementó validación para que, si el pedido ya existe, no se inserte nuevamente con el mismo ID de carrito.
- Se corrigió el manejo de webhooks de MercadoPago para validar que el estatus recibido esté dentro de los permitidos.
- Se eliminó la restricción que impedía cambiar estatus cuando un pedido estaba cancelado, ahora permite cambiarlo a "preparando" o "sin preparando".
- Se agregó el píxel de Meta en el body del índice de Maurten.
- Se implementaron validaciones para que el píxel funcione únicamente si se encuentra en el dominio correcto.
- Se realizaron implementaciones de modales en el sitio.
- Se movió el UID después de que un pago se complete para evitar duplicación de carritos.
- https://www.loom.com/share/043432ed7b04447f886b189d24745be4?sid=b060f54c-c597-4f8a-a1aa-b4c95fc1bae5

# [v2.11.1.26] - 25 de Agosto de 2025

##### FOOD FOR LIFE
#### redteam/ffl/ajuste-final-paypal
- Integración correcta del flujo de pago con PayPal.
- Mejora completa del flujo de inicio de sesión y registro de usuarios para la compra de cursos.
- Eliminación de una sección en la tienda que causaba scroll excesivo en la vista móvil.
- Reubicación del elemento en la vista de cursos debajo del botón de inscribirse.
- Autocompletado automático de campos durante el proceso de compra.
- Creación automática de la orden de venta al registrarse.
- Redirección a PayPal para completar el pago con credenciales Sandbox.
- Implementación de redirección automática a página de confirmación después del pago con PayPal.
- Tiempo de espera de aproximadamente 30 segundos para mostrar el resultado de la transacción.
- Visualización del estado del pago como exitoso, fallido o pendiente.
- https://www.loom.com/share/3c38e21dd2e14bb6b3fa656db6e3a2df?sid=f15ce58e-49ae-4d6d-bf4d-cc9196689a70

##### BLOGUI
#### blue/qa/blogui/v2.8.4.2
- Como usuario, quiero visualizar un modal informativo cuando se libere una nueva épica, para conocer de forma clara y rápida su nombre, descripción, puntos clave, y acceder al video explicativo.
- Chat: Como usuario, quiero que los mensajes se marquen como leídos cuando vea una conversación.
- Como usuario dueño de un comentario, quiero poder editar mi comentario solo durante las primeras 24 horas, para corregir errores o mejorar lo que escribí.
- Mostrar un mensaje en el que indique que un comentario ha sido editado
- Como dueño del blogui, quiero poder ocultar comentarios para moderar el contenido visible en mi blogui.
- Como usuario, quiero poder referenciar otros blogusis usando “/título-blogui” tanto en los comentarios como en la redacción de un nuevo blogui, para crear vínculos cruzados entre contenidos y enriquecer la experiencia de navegación.
- Notificaciones por correo: Interacción like
- Notificaciones por correo: Interacción seguidor
- Notificaciones por correo: Interacción comentarios en mi blogui
- Notificaciones por correo: Interacción like a mis comentarios
- Como usuario, quiero tener un acceso directo a la configuración de mi perfil, para realizar las modificaciones a los datos sin tener que estar buscando el apartado.
- https://www.loom.com/share/5ae4b92a0a2e488d872b08c8c2121a5f?sid=c02c4fbf-2a9e-4133-84a9-c75bfd80e933
- https://www.loom.com/share/1b1bbe4319e742668ecc9ade659add0c?sid=8a63804d-27b5-4765-81ed-85033e58334c

# [v2.11.1.25] - 21 de Agosto de 2025

##### HOT FIX KUBOTIX
#### Ramiro/kubotix/CCK-2178-hot-fix-ajuste-operaciones-facturacion-orden-venta
- CCK-2178:[Ramiro] Hot fix corrección de cálculos al facturar una orden de venta
- https://www.loom.com/share/93ccac34f37e427c8964864250fcb78c?sid=c1ac31ec-7fbf-45ae-bbe3-3659f67de1e4

##### FOOD FOR LIFE
#### redteam/maurten/validaciones-log-errores
- Se cambio el archivo que se descarga al inscribirse en el Programa Integral.
- https://www.loom.com/share/f31e845587e94a199c503f210b3334cf?sid=5bdc4277-330a-48df-9528-75fba1a6c2c4

# [v2.11.1.24] - 22 de Agosto de 2025

##### MAURTEN
#### redteam/cicatriz/fix-editar-secciones
- En proyectos de Toya ahora se permite cargar videos de hasta 500 MB, eliminando la limitante anterior.
- Se mejoró la carga de imágenes con vista previa.
- Se unificaron las acciones de editar y agregar para evitar confusión del usuario.
- Se agregó soporte de vista previa también para videos.
- En Morten se modificó el título de cada correo para que sea diferente y así poder diferenciar los correos de cada pedido.
- Se corrigió el problema con el status "PREPARANDO" en el webhook, evitando que se ejecute múltiples veces con una validación de condición.
- https://www.loom.com/share/777f89a5a7a540ffa57f23d7cc459dc7?sid=8e727726-ed2c-4810-b1a0-af552b9325da

# [v2.11.1.23] - 21 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.2.8
- Fix inicio de sesion con google no funciona en produccion
- https://www.loom.com/share/c92d0485adec4bbca6a5ccedf7c99c09?sid=34fd503e-ac71-466f-9905-8d3f18c1182f

# [v2.11.1.22] - 20 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.2.7
- Fix inicio de sesion con google da redireccion
- Fix inicio de sesion con codigo da error
- Fix link en articulos
- https://www.loom.com/share/b8b562276fca404aa0a36fb871dc82d8?sid=ec246eb7-6ce6-4c91-bbf9-6a2128ff0b87

##### MAURTEN
#### redteam/maurten/fix-validacion-checkout
- Se corrigió la validación en la vista de checkout para que el campo de referencia sea obligatorio desde el frontend.
- Ahora se muestra un mensaje de error cuando el campo de referencia no está completado.
- https://www.loom.com/share/23d7b318030d4131b8073eaac074797d?sid=f8e57c62-c669-48b6-acf0-dfb3660e68f7

# [v2.11.1.21] - 20 de Agosto de 2025

##### BLOGUI SOPORTE HOTFIX
#### blue/qa/blogui/soporte/v2.8.2.6
- Fix para redirigir sesiones ya iniciadas con datos de sesion vacios
- https://www.loom.com/share/56dacd73c736408f8d1af944f67c5286?sid=b1e95fc8-b4da-40c7-86cc-d2bf6e70d69c

##### FOOD FOR LIFE
#### luquin/cicatriz/inputEditar-Secciones
- Se corrigieron las fechas en el programa integral según lo solicitado.
- En el apartado de tienda, se cambió el nombre "Mónica Strauss" por "Mónica Sánchez-Ponde".
- En la gestión de proyectos del panel, se corrigió un error al agregar nuevos proyectos.
- Ahora es posible agregar proyectos con vídeos en el panel.
- Se añadió la funcionalidad para agregar una nueva sección.
- https://www.loom.com/share/454e99d1ed69413ca09ca8b23dba412b?sid=b0a1b603-7de2-47bb-9e4c-913dc40f4958

# [v2.11.1.20] - 20 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.2.5
- Cambio para usar php sessions como variables globales y no cookies en validaciones
- https://www.loom.com/share/a6a10300809e4bf7aef37e61ba00b8c1?sid=f8fa7e5f-d0bf-4507-a685-b3deb280e847

##### FOOD FOR LIFE
#### agustinez/ffl/cambios-ponentes
- Se implementó diseño responsivo en el sitio.
- Se agregó el congreso dentro del dropdown de eventos.
- La sección de eventos ahora dirige correctamente a la vista de congreso en lugar de otra vista de eventos.
- Se corrigió la visualización en la vista de congreso.
- Se cambiaron algunos ponentes, estableciendo tres como principales.
- Se agregó la sección de "más ponentes" para mostrar otros adicionales.
- https://www.loom.com/share/54166d30d4b646289c13dec5d4a3d75e?sid=862efbb2-fe3c-4373-80c0-1fbcb0c4dd1d

##### LABSIN
#### abraham/labsin/kickoff
- Registrar proveedores con clave única (hasta 4 caracteres), con datos como RFC, nombre, contacto, teléfono y correo electrónico.
- Guardar proveedores y buscarlos por coincidencia en cualquiera de sus datos.
- Registrar requisiciones con selección de laboratorio, prioridad, proveedor, folio manual, justificación, observaciones y fecha requerida.
- Guardar requisiciones y buscarlas por cualquiera de sus campos.
- Registrar categorías de insumos en un catálogo y buscarlas.
- Registrar características de insumos, con opción de agregar, editar y eliminar.
- Registrar almacenes para ubicar físicamente la mercancía, con posibilidad de agregar varios y buscarlos.
- Registrar insumos/productos con código o SKU, código de catálogo, nombre, categoría, unidad de medida, vida útil, campos de control y características asociadas.
- Guardar, editar y eliminar insumos.
- Registrar lotes con código, fecha de caducidad, temperatura de recepción, fecha de ingreso y asociación opcional a una requisición.
- Guardar lotes y buscarlos.
- Dar entrada de productos a un almacén, registrar existencias y costos, con posibilidad de agregar varios productos a la vez y buscarlos por código o mezcla.
- Manejar lotes distribuidos en diferentes almacenes.
- Visualizar ficha técnica de los lotes con todos sus detalles.
- Aplicar filtros de búsqueda, por ejemplo por fecha de caducidad.
- https://www.loom.com/share/e104aaf0c7e747dda8aae3b48f9dd798?sid=2993bad0-55ae-406f-86c6-5410831b7d90

# [v2.11.1.19] - 19 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.2.4
- Fix redirección en registro
- Fix foto en config de perfil
- Fix al calculo del progreso de lectura
- https://www.loom.com/share/0d4afae6f9f54bb78b10e2239df60d28?sid=68b33cd9-25b9-4ad5-b31a-f70c576aecf6
- https://www.loom.com/share/1f29e713eaaa4db0864abd81741c11b8?sid=13f1aedb-4656-4152-882b-06546e9e5b07 

##### SUPERADMIN
#### polo/superadmin/vista-de-dashboard
- Vista de estadísticas generales de Clever Cloud
- https://www.loom.com/share/1e42b716b13c4537ad3017022bb6428a

##### KUBOTIX
#### dhonor/qa/v2.10.17.1
- CCK-2175: [Ramiro] Supervisión reparación e integración dhonor/qa/v2.10.17.1
- https://www.loom.com/share/4fd78358931848829aa8ccae70482525?sid=d3222421-cc25-4f69-be9c-691de5963c0e

##### MAURTEN
#### josesand/maurten/correos-layout
- Implementación de nuevo formato de correos, ahora en texto y con colores consistentes al diseño.
- Envío de correo también al área de inventario para pedidos confirmados.
- Eliminación del envío de correos al área de inventario en pagos rechazados.
- Correos de notificación para pagos pendientes indicando que el pago está en verificación y agradecimiento por la compra.
- Corrección en el flujo de pedidos con la opción de enviar directamente desde el panel.
- Nueva funcionalidad para marcar pedidos como entregados, generando correo de confirmación con clave de rastreo.
- Validación de pedidos tipo "pickup", evitando carga en DHL y enviando correos de confirmación tanto al cliente como al almacén.
- Corrección de traducción automática en correos del almacén.
- https://www.loom.com/share/24a6c8f0fea94505a208fc8fd3fd1945?sid=33c5e89b-2c6e-4020-ba08-915ba3ec92b3

##### FUNDACION CUENTOS
#### redteam/encuentos/division-de-curso-y-descarga-de-entregables
- Alta y baja masiva de usuarios mediante cupón.
- Inclusión de gráficas de la encuesta de satisfacción en el reporte.
- https://www.loom.com/share/27d6e5275ce343b9bb712da677abf894?sid=5940eb8d-d319-47cc-bf34-5d6f67d77803

# [v2.11.1.18] - 18 de Agosto de 2025

##### KUBOTIX
#### Ramiro/kubotix/CCK-2169-consulta-documento-facturacion-ordenes-venta
- CCK-2169: [Ramiro] Liberación consultar documentos PDF, XML y ZIP de las facturas emitidas de órdenes de ventas
- https://www.loom.com/share/0c7931bf8d814cb49fbeb16168091cd4?sid=1a6f73c4-6d50-4488-bdfe-909d9267f23e 

##### NODUM / MEDICINAS ULTRA
#### nodum/qa/v2.10.16.1
- CCN-309 [Gabriel] Crear una nueva vista para agregar publicidad a un sitio
- CCN-314 [Gabriel] Implementación para permitir que los banners suban archivos animados como gifs y/o videos.
- CCN-317 [Dalia] Agregar filtros de editorial (proveedor)
- CCN-310 [Dalia] Implementación para guardar el agente desde el Excel de la carga masiva de clientes
- CCN-316 [Dalia] Implementación para actualizar de forma masiva la información de clientes
- https://www.loom.com/share/3ef1a2ac3a1c49008c97c34cce72288b?sid=b7437896-49ea-4a92-b482-af3e5d80bb6f

##### FOOD FOR LIFE
#### erickna/ffl/fix-integracion-paypal
- Se añadió un buscador en la portada de la tienda.
- Se implementó validación para usuarios no autenticados: al intentar comprar un curso se solicita iniciar sesión o registrarse.
- Se habilitó el autocompletado de campos después de iniciar sesión.
- Se corrigió e implementó el flujo de compra permitiendo seleccionar fecha y continuar con el proceso.
- Se integró el método de pago con PayPal, confirmando que funciona correctamente.
- https://www.loom.com/share/5cacdcc35a91483a9d67a4996e4e4cb4?sid=7be33a97-344f-4a62-a730-e8c0b9449505

# [v2.11.1.17] - 15 de Agosto de 2025

##### HOT FIX KUBOTIX
#### Ramiro/kubotix/CCK-2168-hot-fix-restriccion-fecha-facturacion
- CCK-2168:[Ramiro] Hot fix restricción de fecha al registrar cliente para facturación
- https://www.loom.com/share/25d07ab927e842f091c37c2672445b86?sid=33c3ff5c-79d6-4e2d-a77a-bc1f7c0c92b9

##### MAURTEN HOT FIX
#### redteam/maurten/hotfix-pedidos-agotados
- Se agregó validación para impedir generar un pedido si contiene productos marcados como agotados.
- Se muestra un mensaje indicando que un producto en el carrito está agotado y debe eliminarse antes de continuar.
- El sistema bloquea la creación del pedido si se ignora el mensaje y el producto sigue en el carrito.
- Se permite generar el pedido sin problemas una vez eliminados los productos agotados del carrito.
- Se implementó validación para evitar el pago de pedidos que contienen productos marcados como agotados, incluso si fueron agregados antes de que el producto se agotara.
- Se actualiza automáticamente el estado del producto en la página de pago, indicando si está agotado o disponible para pago.
- En la vista de pedidos, se configuró que por defecto se muestren los pedidos con estatus "preparando".
- Se agregó funcionalidad para filtrar pedidos por diferentes estatus: pendiente, cancelado, almacén general, pickup, enviado y preparando.
- https://www.loom.com/share/59c200f04a5c418190c84979901b66fe?sid=20bfb27d-71e5-46c5-a189-e5ed427fc0b4

# [v2.11.1.16] - 15 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.2.3
- Fix notificaciones repetidas entre sección de esta semana y ayer
- Fix Anclado al tener otro blogui anclaro
- Fix busqueda cuando usuario no esta logeado
- Fix chat no se le puede hacer scroll
- Fix foto en el perfil no se ve
- Fix modal de extra data
- https://www.loom.com/share/9628583227034ccfbc4399a7ab63a64d?sid=43c48e56-33d1-4d1c-802d-4451d9fd68e9
- https://www.loom.com/share/269837e73ed04ee18789f0446e29b6f6?sid=feff0f36-4bce-46c5-824f-d8235a36dfda

# [v2.11.1.15] - 13 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.2.2
- Fix chat en moviles se acorta
- Fix programar un blogui
- Fix cambiar nombre en configuracion de perfil no se cambia en menu lateral
- Fix cuando se borra un comentario siguen apareciendo sus notificaciones
- https://www.loom.com/share/9fe5bfc57d3a4f4d8998b4922ec8fffe?sid=9f4c0610-2453-4013-a450-fc7e448dc562

# [v2.11.1.14] - 12 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.2.1
- Actualización del nuevo algoritmo en "Para ti"
- Fix para inicio de sesion con google
- Fix flashazo rápido de error al abrir blogui con id
- Fix aparición de botón de borrar blogui solo con mas de 3 bloguis
- Añadidos emojis al chat
- https://www.loom.com/share/108e91173b3941ff84ae102afcb9251c?sid=210d93fd-a6ea-485f-928b-c2c46050d65e

##### MAURTEN
#### cesarcor/maurten/cuponesfix
- Corrección del problema con cupones del 100% para que apliquen el descuento sin redirigir a Mercado Pago.
- Eliminación del cobro automático de $5 por Mercado Pago en compras con cupones del 100%.
- Procesamiento correcto del pedido con cupones del 100%, incluyendo envío gratuito y generación automática de guía DHL cuando aplica.
- Envío correcto de correos de confirmación de pedido y notificaciones de inventario al aplicar cupones del 100%.
- Manejo correcto de pedidos con productos que no alcanzan el mínimo de envío gratuito al aplicar cupones del 100%.
- Actualización del contador de uso en cupones aplicados.
- Compatibilidad con modalidad "Pick Up" para cupones del 100%, evitando redirección a Mercado Pago y sin generar guía DHL.
- Envío correcto de correos específicos para recolección en eventos (ej. Expo Maratón) al usar cupones del 100%.
- Validación de funcionamiento normal en compras estándar con Mercado Pago.
- https://www.loom.com/share/5074f5f4a78247888bba169fbb19063f?sid=12327890-da77-49d3-9e0e-ccc06a33d982

# [v2.11.1.13] - 12 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.1.9
- Fix espacio en blanco abajo de las notificaciones
- Fix flashazo en carga de chats
- https://www.loom.com/share/434fcd8e84b04dfe95e512175bbabfa9?sid=cab0ae41-c929-4f3f-b9b3-964e28f11f76
- https://www.loom.com/share/434fcd8e84b04dfe95e512175bbabfa9?sid=11a5fc38-f51d-4d3e-9138-328635c93d21

##### VISTA AL BOSQUE
#### tanyagu/vab/fix/VAB-SP16-2025-fechas-vista-busqueda
- Fix: Corrección del formato de la fecha, por ejemplo: Viernes 15 de Agosto, 2025
- Se quitó la limitación de resultados
- https://www.loom.com/share/94e72e464339486fb5e7ac2206275530?sid=4b8e1540-270c-4dc6-a1d5-aecf66d27809

# [v2.11.1.12] - 11 de Agosto de 2025

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.8.3.9
- Fix: Indicar claramente qué datos de la reserva están pendientes por completar que impiden continuar al siguiente paso.
- Fix: Al recargar la página durante el proceso de reserva, pago o registro, se muestra parte del código en pantalla, afectando la estética de la página.
- Fix: Al seleccionar 2 jugadores en Bahías y luego cambiar a 1, el cobro sigue mostrando el monto correspondiente a 2 jugadores, ya que no se actualiza el valor de la categoría. Se debe forzar la selección nuevamente para recalcular.
- Fix: Si se cambia el número de jugadores de 2 o 3 a 1 en Bahías, el total mostrado en el paso 2 se queda en $0. Es necesario limpiar el total para que se recalcule con los nuevos parámetros.
- Fix: Si se llena la información en Bahías y se selecciona una bahía con servicio adicional, pero luego se regresa al paso 1 y se elige otra zona, el cobro conserva el costo del servicio adicional anterior y se agrega al costo de la nueva zona seleccionada.
- Fix: Al ingresar un correo no registrado y aceptar únicamente el checkbox de "No hay cambios ni devoluciones", sin aceptar el checkbox de "Acepto Políticas", aparece un mensaje incorrecto indicando que se debe "Ingresar el correo".
- Como administrador, quiero una vista en la que pueda filtrar por usuario, ID, y por reservas pasadas y futuras
- Rediseño de los correos: Mostrar la información de la reserva en forma de tabla en los correos del sitio web, check-in y reservación
- Rediseño de los correos: Cambiar el formato de la hora para que sea am o pm
- Rediseño de los correos: Cambiar el formato de la fecha para que sea: Martes 01 de Julio, 2025
- https://www.loom.com/share/23db99fe84604a36b22962692d7b3cce?sid=735b2f55-81fd-4dde-8416-aaeafd0bf9b1
- https://www.loom.com/share/ac7e0c18ed96498f8013975ef23f5ab6?sid=5aa5f5f4-bc08-4510-914a-5b172d7f0aea

# [v2.11.1.11] - 11 de Agosto de 2025

##### MAURTEN
#### redteam/maurten/fix-pickup-y-ordenamiento
- Se cambia el "Pickup" por "Disponible para pickup o envío"
- Se ordenan primero los que tenga la etiqueta de "Disponible para pickup o envío"

# [v2.11.1.10] - 11 de Agosto de 2025

##### MAURTEN
#### josesand/maurten/calculadora-bicarb
- Validación para que solo se puedan agregar productos del tipo Pickup cuando ya se ha seleccionado un producto Pickup.
- Ajuste en la vista para que, según el tipo de envío seleccionado (a domicilio o sucursal), solo se soliciten los datos necesarios, evitando pedir información innecesaria.
- Envío de correos diferenciados según el tipo de pedido (por ejemplo, recolección o entrega).
- Validaciones en el checkout para aplicar cupones correctamente.
- Restricción de métodos de envío según el producto (ej. algunos solo permiten envío a domicilio y no Pickup).
- Validación de código postal para verificar que corresponde al estado seleccionado, con búsqueda automática del estado según el código postal.
- Búsqueda de direcciones por estado con opción de búsqueda general si no hay estado seleccionado.
- Cálculo automático de envío gratuito cuando el total supera cierto monto después de aplicar descuentos.
- Creación de la vista de usuario para bicarbs con formulario para seleccionar tipo de deportista, peso y nivel de experiencia, mostrando recomendación de producto.
- Posibilidad de agregar bicarbs recomendados directamente al carrito desde la nueva vista.
- Validación para mostrar únicamente los datos de envío necesarios en el flujo de compra de bicarbs.
- Visualización en tabla del estado de pedidos y su ubicación en almacén para envíos y pickups.
- https://www.loom.com/share/9b88cbfaf3244aaf9f49be660077a15a?sid=7b538178-4fbf-4171-91c3-731759aa1f46

##### TOIA STUDIO
#### ludwinga/toiastudio/correcciones-sitio
- Corrección de textos y contenidos en las secciones del sitio web según indicaciones recibidas.
- Configuración de la sección de proyectos para gestionar desde el panel de administración.
- Integración de la información proporcionada en la sección de servicios.
- Preparación de la sección de diarios para futura implementación de un blog.
- Actualización de la sección de contacto y redes sociales.
- Implementación de funcionalidad multilenguaje (inglés y español) en todo el sitio.
- Ajustes visuales y de contenido según maquetas proporcionadas para distintas resoluciones.
- Creación y carga de un nuevo proyecto (Proyecto Cane) con versiones en inglés y español.
- Adición de secciones de texto e imagen a proyectos con contenido diferenciado por idioma.
- Visualización correcta de nuevos proyectos en el sitio.
- https://www.loom.com/share/4c81b80e257241639b9cbe62a9e3a6c5?sid=6e698e4a-f2f0-40ab-9b7f-f04035d17c22

# [v2.11.1.9] - 11 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.1.8
- Fix flecha en chat para regresar ocupa mucho espacio y esta mal ubicada en vista movil
- Fix el texto "Conversaciones" en tema light no se ve bien
- Fix a placeholder de respuesta en comentarios que se sale de la pantalla en vista movil
- Fix no sale para eliminar los borradores o fijarlos
- Fix al querer editar una publicacion pero al darle en borrador sigue apareciendo en publicaciones
- Fix las etiquetas en la bloguiteca tapan lo de editado
- Fix la insignia no se ve al buscar a alguien en el buscador
- Fix mensaje de autoguardado sale cortado
- Fix para mostrar hover en editar articulo en mis articulos
- Fix faltaba hover de el link en tema dark
- https://www.loom.com/share/bc08c7859dbc4a5e931ba32dcb559e10?sid=7983a5f5-1191-42b1-b9c4-13c4da292bb9

##### KUBOTIX
#### jarley/kubotix/CCK-2157-tipo-pago-tarjeta-facturacion-pv
- CCK-2156: [Gabriel] Fix en punto de venta para aceptar el tipo de tarjeta
- CCK-2157: [Gabriel] Tipo de pago de tarjeta en facturacion de punto de venta
- https://www.loom.com/share/22d51e3ae6684093a8344786c56fb1bb?sid=df1e0e7c-b81c-4ccd-8456-eb6ff8e99fe2

# [v2.11.1.8] - 8 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.1.7
- Fix en iconos y posición de notificaciones
- Fix color del nombre al darle click en la imagen de perfil en tema dark
- Fix tamaño de letra de barra de iconos en el articulo
- Cambio en tags para guardar sin espacio y que aparezca un # delante
- Cambio en busqueda para que al poner # al principio busque por tags
- Cambio en busqueda para al dar enter busque articulos relacionados con esa búsqueda y al poner #ejemplo busque por tag
- Agregados params para redirección después de crear un articulo y que salga el mensaje de completado
- https://www.loom.com/share/dc54dbe4e3ee415f8bcbc64d4239a76a?sid=2b895d6f-f8f0-44e5-9ce7-36347031f797

# [v2.11.1.7] - 7 de Agosto de 2025

##### BLOGUI
#### blue/qa/blogui/v2.8.3.9
- Chat: Como usuario, al iniciar un chat nuevo, quiero que se guarde dentro de mis chats existentes y se podrá mantener si yo mando un mensaje
- Chat: Como usuario, quiero que en la lista de chats se me indique claramente a qué usuario estoy enviando un mensaje.
- Chat: Como usuario, quiero una opción en el menú lateral izquierdo que me lleve directamente a la vista de chat, quitando la sección de configuración, para pasar el botón de configuración el offcanvas que aparece cuando le das clic en la foto del usuario.
- Chat: Como usuario, quiero enviar y recibir mensajes en tiempo real para mejorar la experiencia de chat.
- Chat: Como usuario, quiero ver una indicación visual de que hay nuevos mensajes no leídos en la lista de conversaciones.
- Como escritor, cuando publico un blogui, quiero visualizar un mensaje que me informe que mi Blogui ha sido publicado y la opción de compartir/copiar vínculo.
- Como lector, quiero visualizar una segunda fecha en las tarjetas y en la vista de lectura que diga “ult. mod.” (última vez modificado)

##### FUNDACIÓN EN CUENTOS
#### redteam/encuentos/division-de-curso-y-descarga-de-entregables
- Se implementó la opción en el panel de administración para definir un costo alternativo (versión teórica) por curso.
- Se habilitó la compra inicial solo de la parte teórica, bloqueando el contenido práctico hasta completar el pago del curso completo.
- Se agregó un botón y flujo de mejora para desbloquear la versión completa desde una cuenta con acceso teórico.
- Se añadió un video en la sección bloqueada para invitar a los usuarios a a completar la compra.
- Se muestran visualmente las secciones bloqueadas con íconos.
- Se ajustó el flujo de pago para manejar correctamente compras completas o mejoras.
- Se ocultan botones de compra una vez adquirido el curso completo.
- En el panel de administración, se optimizó la descarga de entregables en ZIP y se mejoró su interfaz con barra de progreso y mensajes de éxito.
- https://www.loom.com/share/96ec4939442e4d949ed936e3937be90a?sid=bd877b11-0b57-4e43-b1e0-5a97b12775ff

# [v2.11.1.6] - 7 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.1.6
- Cambio de estilo en notificaciones
- Fix boton de copiar enlace al compartir en pantalla mobil
- Cambio para tener el mismo estilo que tienen las cards de la barra de likes y comentarios dentro del articulo
- https://www.loom.com/share/767f9b8ccba048f789619348fce41a11?sid=58dc465d-5c50-479a-bca6-85182aa8ccb0
- https://www.loom.com/share/0f4d56dc1a8641419a76a2fc61163fdf?sid=8493b07b-f9e7-4c79-a9a9-5e725f56887c

##### KUBOTIX
#### kubotix/qa/v2.10.14.1
- CCK-2158: [Ramiro] Kubotix qa v2.10.14.1
- https://www.loom.com/share/a992ed77a616418ba8144df65566e8bd?sid=ac21d000-0f15-452b-83c7-2281a817be7d

##### HOT FIX NODUM
#### abraham/nodum-kubotix-desastre/hotfix-reparar-columnas-rotas-pedidos-sync-nodum-kubotix-existencias-y-otros
- Hot fix reparación de columnas rotas en la sección de pedidos
- Synck de las existencias de nodum-kubotix
- https://www.loom.com/share/d0b2d7a578ff428298b3404f0bea45a2?sid=8a4e1615-5207-4fa4-8bb8-a61c113d5f0d

##### FOOD FOR LIFE
#### redteam/maurten/fix-producto-agotado
- Se corrigió el HTML del sitio para que el contenido se renderice correctamente.
- La duración del curso ahora se obtiene correctamente desde el panel.
- Se agregó el temario completo junto con su descripción.
- https://www.loom.com/share/dff5d8c6431b4859a465326419e0b519?sid=57e7a1fd-b95c-45b6-8049-30f79013f556

# [v2.11.1.5] - 6 de Agosto de 2025

##### HOT FIX NODUM
#### Ramiro/nodum/CNN-320-eldesastre-ajuste-blocked-by-cors-policy
- CCN-321:[Ramiro] Hot fix eldesastre ajuste de blocked by CORS policy
- https://www.loom.com/share/6d051c928e8e4fd79e9d02666df51281?sid=4bb53255-5652-43f8-a629-e17d19fd0b89

# [v2.11.1.4] - 6 de Agosto de 2025

##### REDISEÑO LOGIN, MAIN y Nueva gestión de Instancias en Superadmin
#### polo/clevercloud/cambios-visuales-mayores
- Rediseño de login
- Rediseño de main
- Nueva tabla de instancias
- Nueva forma de crear módulos y sus vistas
- Nueva forma de agreagar usuarios a una instancia y darles permisos
- https://www.loom.com/share/f9d6249f55de4d2ab6794c0b123f4710

##### KUBOTIX
#### Ramiro/kubotix/CCK-2141-agregado-de-impuestos-en-ordenes-venta
- CCK-2141: [Emir] Ajustes en el agregado de impuesto en las órdenes de venta
- https://www.loom.com/share/9dfce3ddf39e4334a2af821250f10c12?sid=7b823385-bcfa-4da9-bca2-6ce519308d11

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.1.5
- Optimización de carga al dar click a una notificación de comentario o likes para que deslice mas rapido
- Cambio en texto de escribir un comentario
- Compartir en blogui card
- Mensaje de felicidades, completaste un blogui y después redirecciona mis artículos
- Fix a botón de eliminar articulo tapado por etiqueta de IA
- Añadido compartir a historias en instagram
- Añadido vinculo externo en el perfil
- Hover para elementos de las cards de articulos
- https://www.loom.com/share/a0f21e7f811e429e9d59f1afe2a9a647?sid=85be19cb-693f-4835-a25a-f65acef0d846
- https://www.loom.com/share/eb784fa532a14a75a1c3be3cd15f14fa?sid=06b55f2d-b91c-42be-aa82-6ca268420c85

##### MAURTEN
#### redteam/maurten/cupones-permisos-alternativas-agotado
- Se agregó la opción para marcar un producto como agotado desde el panel de administración.
- Se implementó la funcionalidad para definir alternativas de compra mediante enlaces externos cuando un producto está agotado.
- Se permite agregar múltiples enlaces de compra como alternativas, separados por comas.
- Las alternativas de compra aparecen correctamente tanto en el listado como en la vista individual del producto.
- Se corrigieron etiquetas en el formulario de checkout: "Calle número" ahora aparece solo como "Calle" y "Colonia y departamento" ahora solo como "Colonia".
- Se implementó el envío de correo al cliente con información del cupón utilizado y el descuento aplicado.
- Se agregó el mismo correo con información del cupón y descuento a los encargados del área correspondiente.
- En la sección de pedidos del panel administrativo ahora se muestra el cupón utilizado y el tipo de descuento aplicado.
- En el modal de "enviar pedidos" también se muestra el cupón utilizado y el monto del descuento.
- https://www.loom.com/share/25afea2adec44662a5a044b4f56bb48b?sid=e916e84d-6334-4bc2-b340-90fd4b4114ac

##### FOOD FOR LIFE
#### redteam/ffl/fix-contacto-y-cursos
- Se eliminó el banner superior en la sección de contacto.
- Se corrigió el formulario de contacto que presentaba errores de visualización o funcionamiento.
- Se actualizó el enlace de "Cursos" en la sección de oferta académica del header para redirigir correctamente a la tienda.
- Se ajustó el proceso de compra para permitir avanzar incluso si el usuario no tiene apellidos registrados.
- Se validó que tanto usuarios nuevos como existentes puedan realizar compras sin necesidad de registrar apellidos.
- https://www.loom.com/share/6853628ea96d4928b54f9225c461c400?sid=c7c67fa2-f3b7-4af1-a87b-ed556f839ee8

# [v2.11.1.3] - 5 de Agosto de 2025

##### HOT FIX NODUM
#### abraham/nodum/CCN-318-hotfix-guardar-nombre-almacen-pickup-y-apuntar-almacen-online
- CCN-318: [Abraham] Hotfix Guardar el nombre del almacen pickup y apuntar al almacén online
- https://www.loom.com/share/50227b23023f466fa53c281dd23bc7a9?sid=103c0ca4-c5b3-4ef6-8303-f0346e6459d1

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.1.4
- Correcion para redireccion de www.blogui.com a blogui.com
- fix progreso de lectura no llega al 100% sin mostrar comentarios
- fix tarjetas en continuar leyendo se deforman con nombres de usuario grandes
- fix para movimiento de pantalla al escribir en iOS
- https://www.loom.com/share/1677ccbc23f84396948454d42a32c224?sid=b54bdcc5-60a2-4885-98d7-2a59fc391abe
- https://www.loom.com/share/92b7e2b323fd4255a3d1efd693dd493a?sid=4af3a029-31be-410c-b359-3ff10b3a0a19

##### DABAR
#### redteam/dabar/nuevos-pedidos-web
- Se corrigió un error en el cálculo de prioridades en el panel de DABAR.
- Se implementó la visualización de eficiencia por producto, utilizando indicadores de color (ej. verde para indicar eficiencia correcta).
- https://www.loom.com/share/54ba86924eb240608f0d73a984a578cb?sid=03b809c5-d755-4ba1-80c1-5727b727fc1b

# [v2.11.1.2] - 4 de Agosto de 2025

##### BLOGUI SOPORTE HOTFIX
#### blue/qa/blogui/soporte/v2.8.1.3
- fix para buscar por tags en vista de articulo y crear articulo
- https://www.loom.com/share/184b1ad4d517476aa4762911a0437961?sid=4678a659-82b2-4939-97f6-2074a4c25564

##### EDITORIAL DABAR
#### redteam/dabar/nuevos-pedidos-web
- Se corrigió la aparición incorrecta de pedidos enviados y facturados en la sección de surtir.
- Ahora los pedidos enviados y facturados solo aparecen en empacar o enviar, si aplica.
- Se implementó actualización automática del estatus de pedidos en la vista de Almacén al recibir datos desde Microsip.
- Se sigue permitiendo cambio manual de estatus para pedidos en Almacén.
- https://www.loom.com/share/c5268324eda4479696a4a59baae5f6ab?sid=803028b8-d0bd-4049-b2e5-825889671b1a

# [v2.11.1.1] - 4 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.1.2
- Fix redireccion al articulo que estabas si das login
- Fix mantener sesion al abrir enlaces externos
- Fix progreso de lectura con sesion no iniciada
- Fix scroll que alargaba el ancho de pantalla en los articulos
- Etiqueta visible si se hizo con IA
- Cambio para dar click en notificaciones y que me lleve al comentario
- Fix para no mostrar hover de likes
- Cambio para ver la foto del perfil cuando se da click
- https://www.loom.com/share/2129ef9a60934f589544c274dca97af3?sid=470fd9d0-139f-49d4-aaf3-8ce1503471ed
- https://www.loom.com/share/db3b9b2612aa4c1b8a24458b0274f797?sid=16e80a22-49a1-4cc8-a4a7-c1641ec6c4f2
- https://www.loom.com/share/b63026936ff8473db0b3939de2702c9d?sid=d0f7c13e-ea6e-46d5-9fb4-b1e6ff88a7ff

##### FOOD FOR LIFE
#### redteam/ffl/integracion-paypal
- Integración completa y funcional de la tienda en el sitio de Food for Life.
- Implementación del sistema de login para usuarios.
- Funcionalidad para crear una cuenta nueva.
- Funcionalidad para recuperación de contraseña.
- Sección de tienda habilitada con cursos y talleres disponibles.
- Inclusión de sección de cursos prácticos pregrabados disponibles para compra inmediata.
- Flujo completo de compra de cursos con registro e inicio de sesión automáticos.
- Creación de cuenta con datos personales y aceptación de términos y condiciones.
- Opción para aplicar códigos de descuento durante la compra.
- Integración con sistema de pagos mediante PayPal.
- Confirmación de compra por correo electrónico.
- Visualización de cursos comprados en el apartado correspondiente.
- Validación que impide inscribirse dos veces en el mismo curso si ya está comprado.
- Campos personales prellenados automáticamente para usuarios logueados.
- Integración de método de pago con Mercado Pago.
- Soporte para pagos con tarjeta de crédito y débito a través de Mercado Pago.
- https://www.loom.com/share/a0954b268f75432d805077cbe6e21717?sid=459ed663-f5eb-4d50-8206-6452b7532a26

##### MAURTEN
#### redteam/maurten/fix-numero-interno
- Se añadieron campos adicionales en backend para integración con Mercado Pago.
- Inclusión de la fecha de creación en los registros.
- Inclusión del número interno (opcional) en los archivos CSV.
- Mejora del flujo de pagos para permitir compras con tarjeta de crédito sin necesidad de cuenta en Mercado Pago.
- Cálculo anticipado de descuentos antes de enviar la orden a Mercado Pago.
- Ajuste de precios y aplicación correcta de descuentos.
- Corrección de la categoría de productos (anteriormente aparecían como libros).
- Inclusión de la propiedad “excluyente” en productos donde aplica.
- División del campo de nombre completo en primer nombre y segundo nombre.
- Añadido el campo de número de teléfono del cliente.
- Inclusión de la dirección completa del cliente.
- Captura de la dirección IP del cliente para seguridad.
- Inclusión del user agent del cliente en los datos de la orden.
- Registro de la fecha de creación en los arrays de pagos.
- Mejora en la validación de seguridad para evitar que Mercado Pago rechace pagos por sospecha de fraude.
- https://www.loom.com/share/a57b7803d3474e64bf18e861010efb00?sid=6ac0437c-305d-4895-9b6f-e0316cfdc2de

# [v2.11.1.0] - 1 de Agosto de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.1.1
- Fix flashazo que parecia doble carga al entrar en un articulo
- Fix búsqueda por tags
- https://www.loom.com/share/210c2131ec224a6bbdd022840ba70af6?sid=5185ade7-6f79-4c3e-8938-13c2badddd6a

# [v2.11.0.33] - 31 de Julio de 2025

##### HOT FIX KUBOTIX
#### Ramiro/kubotix/CCK-2151-hot-fix-ajustes-salida-ordenes-venta
- CCK-2151: [Ramiro] Hot fix ajuste para no permitir dar salida sin dar salida en las ordenes de venta
- Ajustes y optimización en la bitácora de movimiento
- https://www.loom.com/share/86adeb03b0864766ba429d8e29f2bfd1?sid=2036454e-b1aa-46c7-bdbd-9333c59d7214

# [v2.11.0.32] - 31 de Julio de 2025

##### MAURTEN
#### redteam/maurten/fix-codigo-postal
- Se corrigió el envío del código postal a DHL para conservar los ceros al inicio convirtiéndolo a texto.
- Se añadió validación en el checkout para que el código postal sea de cinco dígitos.
- Se corrigió la asignación de clases de error en el formulario para marcar correctamente los campos de dirección.
- https://www.loom.com/share/bf8ad5e188364e158840661fb835b9ed?sid=38924a2a-5190-45e3-b3f2-0aec01e29e1f

# [v2.11.0.31] - 31 de Julio de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.1.0
- Cambio para poder editar y eliminar comentarios
- Fix a navbar lateral barrita de ruta activa y hover
- Fix likes en articulo se mostraban por encima del header
- Reduccion de espacio muerto en el boton de siguiente blogui
- Fix de corazon de like por encima del preview de likes de comentarios
- https://www.loom.com/share/6df3e28f96fd4e54899a8100bd53a32e?sid=b53c35fa-e1dd-4727-a56a-1ed6ca6cf764
- https://www.loom.com/share/ecfb92f554e446efa33c44acc418edf8?sid=17917dc5-ffe5-484a-83a1-8835d33e38c3

# [v2.11.0.30] - 30 de Julio de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.0.9
- Fix a cards de bloguiteca
- Cambio para ver los likes de los comentarios en un articulo
-https://www.loom.com/share/eb87d039b11c44ed9d351bfd98acecd6?sid=f11f3a12-d102-4a3c-8fd3-641833b49f8c

##### MAURTEN HOT FIX
#### redteam/maurten/fix-descuento-y-costo-de-envio
- Correcion de mercado pago para hacerlo mas accesible
- Correcion del mensaje de whatsapp
- Fixs de cupones y descuentos

# [v2.11.0.29] - 29 de Julio de 2025

##### MAURTEN
#### redteam/maurten/fix-csv-dhl
- Se eliminaron datos en el CSB que provocaban un cobro incorrecto.
- Se añadió un botón flotante de WhatsApp.
- Se incorporaron nuevos datos al momento de la compra: número de teléfono del cliente, dirección IP y user agent.
- Se agregó la fecha de registro del usuario como parte del proceso de seguridad.
- https://www.loom.com/share/d6d22e991ea64c188cb65c3bc70b4c2c?sid=d0691e51-2f41-41b5-8a0c-41f8cb69f16e

# [v2.11.0.28] - 29 de Julio de 2025

##### CALER
#### blue/qa/caler/v2.8.1.2
- Fix en la visualización de las tarjetas de los cursos que se encimaban
- https://www.loom.com/share/aebae17f98964fa3bc47ab92dd3ca2eb?sid=f6ecb35f-15d4-4435-b089-936529b8d64b

##### MAURTEN
#### cesarco/maurten/cupones-fix
- Se corrigió la lógica para aplicar correctamente cupones del 100% a los productos del pedido.
- Ahora el sistema permite aplicar un cupón del 100% solo a los productos, manteniendo el costo del envío si no se cumple el mínimo de compra.
- Se agregó una validación en el formulario de pago para exigir que el nombre contenga al menos dos palabras (nombre y apellido).
- https://www.loom.com/share/f2b0795f44c146bb9ba3054f1941544b?sid=4ac89de5-2031-483a-a1ba-a09656113e5e

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.0.8
- Fix a poder buscar el perfil publico propio con el id
- Fix a letra mas chica al usar negritas dentro de una lista en un articulo
- Cambio para dar click a un tag dentro de un articulo y buscar por ese tag
-https://www.loom.com/share/ee19e7a5ed5946f5acb8fb2c3929bc00?sid=29a6d498-3993-44ef-9257-25fcdfa5d87c
-https://www.loom.com/share/b1fcc7a73d76478ca66f6650babbe486?sid=aee576f8-188c-4c9d-ac2b-1c951808cc90

##### HOT FIX KUBOTIX
#### Ramiro/kubotix/CCK-2148-hot-fix-orden-comprar-rechazo-duplicado
- CCK-2148: [Ramiro] Hot fix no permitir un rechazo de una orden de compra duplicado
- https://www.loom.com/share/9a7d877413a44d9ba3ee5c46f59ee826?sid=0c05337a-f7e5-4b0d-bae2-bec4f0d7c099

# [v2.11.0.27] - 28 de Julio de 2025

##### MAURTEN HOT FIX
#### redteam/maurten/fix-correo
- Se corrigió el envío de correos al momento de generar un pedido.
- Se verificó que la orden se genere correctamente sin enviar correo cuando aún no se confirma el pago.
- Se modificó el botón de compra para hacerlo más llamativo.
- Se actualizó el contenido del correo que se envía cuando el pago es confirmado.
- Se validó que el correo de confirmación de pago llegue correctamente con toda la información del pedido.
- https://www.loom.com/share/5dedd310a82a4c679f709dfebd18f82b?sid=a53ea005-e18b-4f09-84c8-7e61b9786fd2

# [v2.11.0.26] - 28 de Julio de 2025

##### FOOD FOR LIFE
#### esmevar/ffl/fix-certificado
- Se solucionó el problema que impedía descargar certificados desde dispositivos móviles en cursos completados.
- https://www.loom.com/share/99d9e4d0ab65435cb86a94530d9877cc?sid=9b5fe532-e2ab-4efa-a2b5-e163ebf7d05c

##### FOOD FOR LIFE
#### redteam/ffl/fixdownload
- Se implementó un modal en la sección del programa integral que solicita nombre, correo y teléfono para descargar automáticamente el brochure con información completa.
- Se aplicó la misma funcionalidad en la sección del congreso, donde el botón de "Descargar brochure" ahora muestra un modal con campos de nombre, correo y teléfono, permitiendo la descarga automática del brochure.
- https://www.loom.com/share/ce9fd6bdda8d4799ad231bb057352933?sid=28881a32-5b7e-4415-a745-eb5639c6e463

# [v2.11.0.25] - 28 de Julio de 2025

##### CALER
#### blue/qa/caler/v2.8.1.1
- Como usuario, deseo ver la información de los cursos disponible en el sitio, para conocer los detalles y características de cada uno antes de inscribirme.
- Como usuario, quiero que al enviar un mensaje desde el formulario de contacto, este llegue directamente al correo electrónico real de la empresa, para asegurar que mi solicitud o duda sea atendida por el equipo correspondiente.
- Añadir el favicon del sitio
- Correcciones del formulario de contacto y el menú
- https://www.loom.com/share/c9a83e7cebf14833adc2e4722d571be2?sid=271417a7-4067-44c0-9792-3741a756dbc9
- https://www.loom.com/share/8af1961065504c35b79f56d24a548817?sid=35acec55-c6f1-4114-bd7e-9c9103b9accf
- https://www.loom.com/share/4d5f8e4e91cb4fcc882aafb77e7d07fb?sid=e93d5e33-070f-4fe1-b89d-82ea78944b0a
- https://www.loom.com/share/a6c08e409d4444a59251fad63c3a6c7d?sid=352da0e4-1a19-44dd-95a8-fb87a3895774

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.0.7
- Fix de numero de seguidores al buscar por tag
- Fix de # duplicado al buscar por tag
- Cambio para no dejar poner símbolos al agregar tags como $#%&/! y mostrar mensaje de tags duplicadas
- Cambio de la segunda barra de likes y comentarios del post abajo de los tags
- Corrección a no poder ver quien dio like en la segunda barra de likes
- Fix a tamaño de letra en comentarios
- Fix a cambio de diseño del menú de inicio en algunas pantallas
- Corrección a el nombre en las cards en vista móvil al ser muy grande desplazaba lo demás
- Corrección a búsqueda de bloguis en borrador
- Corrección en la búsqueda por tags para que no aparezcan duplicados
- https://www.loom.com/share/9a2a1b20d4574fd0a2c0d989b976e008?sid=ae46661b-bf80-4a81-9364-c5f96c746ea7
- https://www.loom.com/share/6a506585f67449a8a06d852612e26b19?sid=f5b1846a-584f-4883-beb3-6ef07a42f72a

# [v2.11.0.24] - 25 de Julio de 2025

##### MAURTEN
#### redteam/maurten/ajustes-go-live
- Se eliminó la sección de "Preguntas frecuentes" del tab de contacto.
- Se corrigió la alineación de los datos de contacto y el mapa en la vista de distribuidores.
- Se corrigieron los párrafos desalineados y con poco espaciado en la sección "Cómo usar Bicarb".
- Se ajustó la alineación de viñetas y numeraciones en dicha sección.
- Se mejoró la visualización responsiva en la sección "Cómo usar Bicarb".
- Se agregó separación entre la pregunta "¿No estás seguro de cómo elegir el producto?" y el enlace "Sigue nuestra guía" en la vista de "Opciones de compra Bicarb".
- Se agregaron comas a los precios en dicha vista.
- Se verificó que el enlace "Sigue nuestra guía" redirige correctamente a la vista de Bicarb con la tabla de guia.
- El botón "Usuario por primera vez" redirige correctamente a la tabla de guia en la vista de Bicarb.
- Se implementó un contador visual en el carrito que muestra la cantidad actual de productos añadidos.
- Se corrige validación campo de teléfono en checkout.
- https://www.loom.com/share/7210b2f7d6f948e19447e98d4daae650?sid=c20a911b-fbc6-4f93-8b88-d2c789a3b294

# [v2.11.0.23] - 25 de Julio de 2025

##### MAURTEN
#### redteam/maurten/ajustes-cupones
- Corrección de errores de texto en el sitio web y el panel de administración.
- Corrección de errores de precios mostrados incorrectamente.
- Corrección de errores en los productos que aparecían en las órdenes.
- Actualización de links a productos para que redirijan correctamente.
- Actualización de nombres y descripciones de productos a los textos correctos.
- Implementación temporal de textos donde irán imágenes; funcionalidad en desarrollo.
- Corrección de textos en la sección de "Puertas de innovación".
- Corrección de alineamientos en la sección de "Puntos frecuentes".
- Eliminación del apartado y título de contacto.
- Ajuste del botón relacionado con el aviso de privacidad; ahora redirige correctamente.
- Alineación de imágenes con los textos dentro de la sección "Mortenlab".
- Corrección de textos y descripciones de productos en sesiones personalizadas.
- Reparación del contador de uso de cupones en el panel de administración.
- Ajuste en creación de cupones de tipo porcentaje y cantidad para permitir establecer valor y descuento máximo.
- Solución al problema que impedía establecer una fecha de inicio inmediata para cupones.
- Corrección del funcionamiento del sistema de pedidos vía DHL.
- Corrección del funcionamiento del sistema de pedidos con modalidad "Pick up".
- https://www.loom.com/share/febde51877c948cdabe966b7433b5965?sid=789ae856-2c87-4e7d-8628-ee41cf779085

# [v2.11.0.22] - 24 de Julio de 2025

##### BLOGUI SOPORTE HOTFIX
#### blue/qa/blogui/soporte/v2.8.0.6
- Fix de desaparición de algunos artículos del perfil
- Corrección de aviso al ver un borrador sin iniciar sesión
- Fix de desaparición del botón de cambio de tema en perfil sin iniciar sesión
- Fix de error donde se podían ver artículos eliminados al buscarlos por id
- Corrección a error en el que se podía dar like a los artículos de algún perfil sin iniciar sesión
- https://www.loom.com/share/1660766cd5bc442aa2620262c0d4c0a2?sid=41dcde76-3389-4606-b887-6a6dd4d8acaa
- https://www.loom.com/share/75ad180edd1943e09eac41a71215143c?sid=55d1813d-2f61-4188-be58-e72f4852db8d
- https://www.loom.com/share/33b714867cfd432fbaa86091c6061f4c?sid=098accb9-9345-4e0c-ae48-5885cb04b3f3

# [v2.11.0.21] - 24 de Julio de 2025

##### BLOGUI
#### blue/qa/blogui/v2.8.3.7
- Incorporación de lista de usuarios para iniciar una conversación en chat
- Incorporación de interfaz de conversación 1 a 1 en chat
- Incorporación de mensajería entre usuarios en chat, así como paginación de mensajes para evitar cargar todos los mensajes dentro de una misma conversación
- Incorporación de likes en comentarios de artículos, así como integración de notificación a usuario por like en su comentario
- Incorporación de búsqueda por tags, para mostrar los resultados de artículos referentes al tag escrito
- Se remueve sección "Más Bloguis" y se cambia por botón para leer el siguiente Blogui
- Se oculta sección de comentarios por default y se añade opción para mostrarlos y ocultarlos una vez abiertos
- Rediseño de botón para empezar a escribir un Blogui y de sección de tabs en feed
- Mejora en el algoritmo de búsqueda en el feed, para mostrar contenido más relevante (sección “Para ti”)
- https://www.loom.com/share/ef2b158b718d41cea94deba91f41f111?sid=b9a35003-8ab7-4b2d-980b-22b5b2fa6dbf
- https://www.loom.com/share/b52a675a29984961a1341c66c0acdb3d?sid=21ae3d9c-5d57-49be-b907-9038da69272b

# [v2.11.0.20] - 24 de Julio de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.0.5
- Corrección del formato del nombre en artículos
- Corrección redirección en login al darle recordar mi sesión
- Corrección de doble click para cambiar de tema de light a dark
- Corrección para al actualizar un articulo cargar los tags existentes
- Cambio en la vista que se muestra al compartir la pagina y al compartir un articulo por whatsapp y compartir la url solo hasta el id del articulo sin los parámetros extra.
- https://www.loom.com/share/5f994550d5dd461397059769fb2dc066?sid=96d0f4e6-f811-46fd-b69c-008585aa3a3f
- https://www.loom.com/share/f3cc323e725d4843a38fee506976b4b3?sid=ff9145ea-1f61-4cfe-920c-797fa27aebbb

# [v2.11.0.19] - 23 de Julio de 2025

##### FOOD FOR LIFE
#### redteam/ffl/tags-y-boton-congreso
- Se corrigió la pestaña de "Eventos" en el header para redirigir correctamente a la vista del Congreso.
- Se agregaron scripts de tracking (`click-tracker.js` y `heatmap-viewer.js`) en el index, a petición del cliente.
- https://www.loom.com/share/3c055ec483c5442a8715641d165e3191?sid=8fac0d93-4ac1-4f5e-9087-9cfa81bc3ca9

##### TOIA STUDIO
#### redteam/toiastudio/contacto
- Se corrigió el formato de las direcciones en la sección de contacto, invirtiendo el orden para que ahora muestre primero la zona y después la ciudad, separadas por una coma.
- https://www.loom.com/share/45a8958f6ebe4954977c3377c775fa59?sid=64b3f397-7c9f-4da7-adb7-2d979d98e572

##### SYNC KUBOTIX NODUM
#### abraham/nodum/CCN-313-hotfix-sync-kubotix-nodum-productos-existencias
- Se ajustan las funciones y endpoints que sincronizan los productos y sus existencias en la distribuidora, para que ahora permitan igual sincronzar la info del desastre.
- Se ajusta el servicio de sincronización para evitar el desbordamiento de memoria por el guardado en los arreglos.
- Se corrigen un par de variables: una ue no apuntaban correctamente a la categoría de nodum, sino a la de kubotix y una que tenía doble símbolo de $$
- https://www.loom.com/share/789595edd6bf42e7bb905a2329d101de?sid=4eeff217-3168-42c7-9ec6-4099530568f0

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.0.4
- Corrección en la respuesta de los comentarios (permitiendo envío con Enter o ícono).
- Corrección de el diseño al agregar tags a una publicación
- Corrección para que la fecha de publicación se mantenga al actualizar
- Cambio en el autoguardado de un articulo para que no aparezca tanto
- Corrección de flashazos en en la carga de diversas secciones
- Corrección de duplicación el el # de los tags
- Corrección para ir a mis artículos si el usuario da clic en su perfil desde un articulo suyo
-https://www.loom.com/share/945286b752264f3b8de262a8a262413b?sid=fe98c730-34a5-411f-8f4d-f6104557a244
-https://www.loom.com/share/733ce7c85f084424924545b967ad6a7a?sid=f3944a9a-678a-4bc5-8bae-1296e06065ef
-https://www.loom.com/share/293df6ebdfd044839823cbea27aae71c?sid=3f072c39-c572-42a8-963a-d55f6b5243f5

# [v2.11.0.18] - 22 de Julio de 2025

##### 7 MARES
#### mario/7mares/descarga-subida-inicial-de-sitio
- descarga y subida inicial en nuestro servidor del sitio web 7mares

##### ANTONIO ARGUELLES
#### mario/antonioarguelles/descarga-subida-inicial-de-sitio
- descarga y subida inicial en nuestro servidor del sitio web antonio arguelles

##### FOOD FOR LIFE
#### ninfagu/ffl/congreso
- Se corrigieron errores en el apartado del congreso.
- Se mejoró el apartado de contacto.
- Se mejoró la página de Twitter.
- Se agregó una nueva landing page para el congreso.
- La página del congreso incluye botón que redirige al apartado de contacto.
- Se agregó un video en la página del congreso.
- Se incluyó la sección “Inscríbete” con botón para descargar un documento.
- Se agregaron secciones: información general, reconecta, ponentes.
- Se añadió botón “Más ponentes” en la sección de ponentes.
- Se mejoró la experiencia visual y de navegación en la sección de contacto para evitar scroll en pantallas pequeñas.
- Se reorganizó la sección del número telefónico para mejor visualización.
- Se añadió un buscador de países por código y nombre en la sección del teléfono.
- Se corrigió la página de “Thank You” para usar colores, fuentes y texto oficiales del sitio.
- https://www.loom.com/share/443f9e8d43ee4f839e24426cfc0deab0?sid=9ba528dd-bf52-46a5-89af-bc398ac35a16

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.0.3
- Fix de insignias en sección de comunidad
- Fix de insignias en sección mas bloguis al ver un articulo
- Popup al dar click a un perfil en los comentarios de un articulo removido, ahora redirige directamente al perfil.
- Unificación del tamaño de fuente en comentarios y mejora de la publicación (permitiendo envío con Enter o ícono).
- Modificación del guardado de etiquetas para permitir más de una palabra por etiqueta.
- Corrección de un error en el editor de texto que no cargaba correctamente.
- Corrección de error al buscar un articulo sin incluir el &edit en la url
- Agregada pantalla de carga al login para evitar flashazos de componentes al cargar
- Añadidos los tags mostrados abajo de los artículos
- https://www.loom.com/share/066907131d37479d962172ea124cebbf?sid=8b4ebb82-2159-44ce-b7c2-29a86cdb0f48
- https://www.loom.com/share/f46952510e6844b28f41e4560449041b?sid=f21dee94-631b-4c88-8c9e-ba2457e451c0
- https://www.loom.com/share/0a82661d082d41678f182c70355d49c7?sid=fbe2101c-b6c4-49c1-ace1-fb0303a1af8f
- https://www.loom.com/share/df2acfa97cfc49888c86061cbbf66945?sid=fc64c496-e17c-49bd-9d71-524df5045185

##### FUNDACION EN CUENTOS
#### ayuorusag/fundacion-encuentos/fechas_reporte_y_grafica_labels
- Se implementó funcionalidad para que los reportes generen datos tomando como base la fecha de inicio (creación del cupón) y la fecha de finalización (cuando el cupón se desactiva).
- El sistema permite cambiar las fechas de inicio y fin directamente en la base de datos, sin necesidad de modificar el PDF generado manualmente.
- Se añadió una nueva funcionalidad en la sección de evidencias que muestra etiquetas en la gráfica.
- Las etiquetas de la gráfica indican rangos como "0 a 5 entregas".
- Se mejora la visualización de porcentajes de entregas completas e incompletas por cupón, con indicadores claros de inicio y fin.
- https://www.loom.com/share/94333104250240cfa485969726e94c9f?sid=86fc312d-0a99-4a53-ba17-e091ec3a5c12

##### MAURTEN
#### esmevar/maurten/galeria-producto
- Se corrigió el comportamiento de la galería de imágenes en la vista individual del producto.
- Ahora, cuando hay solo una imagen o un número impar, la primera ocupa todo el ancho y las demás se organizan en cuadrícula sin dejar espacios vacíos.
- https://www.loom.com/share/2cfa8fe10a0a4512b053dc5095f5dcd1?sid=8f802577-396f-4b9b-ba67-5badf9049c18

##### TOIA STUDIO
#### redteam/toiastudio/testing-21072025
- Se corrigieron los textos en varias secciones utilizando la versión oficial proporcionada por el cliente.
- Se actualizaron las frases para que ahora aparezcan aleatoriamente sobre cualquier imagen, sin necesidad de pasar el cursor.
- Se corrigieron los GIFs que se muestran al cargar la vista.
- https://www.loom.com/share/4a989af0dc2748d990900510bafa7c36?sid=4525b738-aa10-42e9-9c53-5697b397ec49

# [v2.11.0.17] - 21 de Julio de 2025

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.0.2
- Ajuste del botón “Continuar leyendo” en pantallas >1900px
- Fix de autoguardado cortado en vista móvil
- Solapamiento de tag y fecha corregido en vista movil
- Scroll horizontal por contenido-loader en inicio y comunidad— eliminado
- Insignia del usuario cortada en vista móvil — corregido
- Ocultar texto “Escribir” en headerlogin al reducir ventana
- Posición fija del ícono de búsqueda en headerlogin
- Ajuste de tema al navegar entre configuración, perfil y políticas
- Ícono Light/Dark visible en todas las vistas de configuración
- Al eliminar blogui/borrador, evitar doble apertura (modal y contenido)
- Pantalla de carga al entrar a perfiles de otros usuarios y crear articulo
- Corrección de flashazos al cambiar de vistas
- Extensión del tiempo de alerta de autoguardado
- Ícono “Escribir” visible en comunidad y bloguiteca móvil
- Impedir lectura de bloguis guardados como borrador
- Mensaje correcto al no tener seguidores en móvil
- Manejo de borradores sin sesión iniciada — corregido
- Mejora en la visualización del loader al recargar con scroll
- Corrección de colores en el inicio al boton de "comenzar a escribir" y al apartado de "Otro" que no se veian bien en modo light
- Permitir guardar emojis y texto posterior al publicar un blogui
-https://www.loom.com/share/9e7d0f70926446ceaa580db20a78ba5e?sid=5311ed1b-83df-457b-a020-6dfc42a8908e
-https://www.loom.com/share/9e7d0f70926446ceaa580db20a78ba5e?sid=f2d38402-1db2-4783-8bec-6410401dae77

##### MAURTEN
#### redteam/maurten/version-final-produccion
- Se agregó la vista detallada de productos en el panel de administración.
- Ahora se puede ingresar peso, alto, ancho y largo en centímetros para cada producto.
- Se añadió una galería de imágenes por producto, permitiendo múltiples imágenes.
- Se agregaron secciones personalizadas para cada producto (imagen, texto, orden específico).
- La carga masiva desde Excel ahora permite incluir peso y dimensiones de productos.
- Se integró un módulo de cupones para crear, editar, archivar y borrar cupones.
- Se corrigieron errores al agregar cupones.
- En la vista de pedidos se agregó una configuración combinada para pickup y envío gratis.
- Se pueden activar/desactivar productos con pickup y/o envío gratis.
- Se puede definir un monto mínimo en el carrito para aplicar envío gratis.
- Los botones del sitio ahora redirigen correctamente a la página del producto.
- Los botones de redes sociales ahora redirigen a las redes correspondientes.
- Los productos redirigen a su página específica correctamente.
- Se agregó una etiqueta de "Elemento Tesanamente" a productos.
- Se añadió una nueva página para solicitar factura, enviando automáticamente los datos del pedido al equipo de Morton.
- Se corrigieron errores en los nombres de características y categorías de productos.
- Las imágenes y secciones personalizadas por producto ya se muestran correctamente.
- Se añadió información detallada como ingredientes, porciones, descripción nutricional, etc.
- Los productos solo pickup ya ocultan opciones no aplicables.
- Se implementó la lógica para aplicar envío gratis según el monto mínimo del carrito.
- Se corrigieron errores en la sección de productos como bicarbonato.
- Al hacer un pedido, los datos se suben automáticamente a un servidor vía FTP.
- DHL recoge los pedidos del servidor gracias a la integración con webhooks.
- https://www.loom.com/share/b2b48170ea694f96ae020165e399c580?sid=de7bf4f6-b8c5-4d33-a0cd-47478bee1747

# [v2.11.0.16] - 18 de Julio de 2025

##### NODUM
#### jessan/MedicinasUltraImplementaciones
- CCN-305: [Jesus] Artículos editables en el sitio de medicinas ultra
- https://www.loom.com/share/25336ec58b604b4ba86671b8d466f9fd?sid=3c021261-ca7a-4037-b342-5eaa2c68b688

# [v2.11.0.15] - 15 de Julio de 2025

##### CICATRIZ
#### redteam/cicatriz/correcciones-home
- Primer vista de HOME
- Efectos de intro en la pagina principal
- Diseño responsivo en al pagina principal
- Letrero de "Sitio en construccion" y boton "Temporarl"
- https://www.loom.com/share/0c354a3e88fc4ac498f96f1addc308d8?sid=d9a398a6-805a-4b55-821d-1f0625a9a344

##### BLOGUI SOPORTE
#### blue/qa/blogui/soporte/v2.8.0.1
- Fix en la visualización del estado del guardado en la vista de bloguiteca y perfil
- Eliminadas las advertencias al guardar un borrador
- Espacio entre tags y la escritura es muy pequeño, debemos hacerlo más grande
- Hay un flazaso en el buscador: se corrigió
- Agregamos el logotipo en la vista de carga
- Al poner el acento durante la escritura se mueve: Al escribir se va para arriba
- Quitamos las etiquetas del final del cuerpo del artículo y las pasamos al popup para publicr
- Al editar un artículo se deshabilitó el botón de programar por que ya está publicado
- Cuando dejo abierta la vista de edición de un blogui abierta desaparece de mi perfil por un error del autoguardado
- Al cargar la página de editar articulo se carga dos veces el contenido y se duplica
- Alert de guardado automático, ahora se guarda automático cada 30 segundos
- Habilitar la pestaña "Todos" en el inicio
- Botón de "Cargar más" en la vista de inicio para no cargar todos al mismo tiempo. Esto hace que cargue más rápido la vista inicial
- Error de editar blogui sin sesión
- Favicon de blogui
- Cursor color rosa al escribir
- Mejora en el cálculo del porcentaje de avance
- Rediseño de cards de avance
- https://www.loom.com/share/93c37a4fbb2b4d4999e8e2afe7081d02?sid=0d0adecc-4e9b-4090-a79a-e5226c2062a9
- https://www.loom.com/share/5fa4ecc0e953483286a9278cbc54e6a6?sid=c178ed81-e5bc-403e-a38b-35afedd149e5
- https://www.loom.com/share/00105de39d1e4bb08cff6d4622cd4bec?sid=2230a889-aa89-439d-a61a-98360bedb5de

# [v2.11.0.14] - 15 de Julio de 2025

##### EDITORIAL DABAR
#### redteam/dabar/vista-dashboard-detalles
- Se corrigieron estilos y se ajustó la lógica de prioridad y eficiencia en folios PD y DA para la vista de Almacén.
- Se agregó una nueva vista de Análisis de ventas para revisar eficiencia y deficiencia de pedidos por medio de graficas, permitiendo filtrar la información.
- https://www.loom.com/share/ac07798325754f6b9600e89b956d726f?sid=46a60c90-984e-4b61-b603-336d41df0f6a

##### KUBOTIX
#### lucanu/kubotix/CCK-2134-Ajuste-para-mostrar-correctamente-el-PDF-y-XML-de-una-orden-de-venta
- CCK-2125: [Luis] Facturación de una orden de venta
- https://www.loom.com/share/6bfec96b91b94d05950cbae7291f1664?sid=18d0b8db-c6c9-45d4-8892-1a0854fbb35a

##### BLOGUI
#### blue/qa/blogui/v2.8.0.0
- Botón de escribir con letras en el header
- Teníamos dos corazones duplicados, ya dejamos solo el bueno
- Para acceder al blogui dan click en la tarjeta (se habilitó cursor pointer)
- Botón de guardado debe de ponerse en rosa
- https://www.loom.com/share/856e2eb9f0194e83a2a7e6cd0325ecbc?sid=0325cf35-c804-4529-bde9-0c9eb2925a7f

# [v2.11.0.13] - 15 de Julio de 2025

##### KUBOTIX FIX
#### abraham/kubotix/CCK-2139-popover-timbres-disponibles-por-instancia
- Se implementa un popover en la vista de facturas emitidas en el módulo de finanzas, con la finalidad de poder ver la cantidad de timbres restantes para la instancia actual.
- https://www.loom.com/share/c74322c339bd48d7b0da94008b992303?sid=0a172356-bbcd-4ce1-8be6-94a1de970595

# [v2.11.0.12] - 14 de Julio de 2025

##### BLOGUI HOT FIX
#### eligioel/blogui/BLO-SP14-2025-ajustes-blogui
- Se cambia redirección a vista individual a Blogui para que pueda accederse haciendo clic en cualquier parte del Blogui.
- Se realiza ajuste en vista de editar y crear artículo para mejorar comportamiento durante reajuste de scroll.
- https://www.loom.com/share/883882a9fa5d4c7d93df61932546c85f?sid=475673f4-eea1-4651-bafa-682711ff9651

# [v2.11.0.11] - 14 de Julio de 2025

##### CALER
#### blue/qa/caler/v2.8.0.8
- Ajustar el super gráfico para que esté en armonía con la paleta cromática del sitio
- Como usuario, quiero que el formulario valide mis datos, para asegurarme de que el mensaje se envíe correctamente.
- Como usuario, quiero ver un botón de WhatsApp visible y accesible en todo momento, para poder iniciar una conversación fácilmente.
- Como usuario, quiero ver la ubicación exacta de la empresa a través de un mapa de Google Maps integrado en el sitio web, para poder ubicarme fácilmente y obtener indicaciones si deseo visitar sus instalaciones.
- https://www.loom.com/share/3136125ae40846629adef2af86394abb?sid=56186437-1ae1-48a2-9507-2d9caf6b93ae

##### CICATRIZ
#### esmevar/cicatriz/avance-home
- Se agrega la primera vista de home de acuerdo a las maquetas.
- Se ajusta la vista para dispositivos mobiles. 
- Se configura el sitio con estructura clever.
- https://www.loom.com/share/104e87aba9964e81b5833e33916b8f42?sid=0d1d17f2-9694-4385-881a-a11534ba06fd

# [v2.11.0.10] - 11 de Julio de 2025

##### FOOD FOR LIFE
#### redteam/ffl/nuevo-tag-google
- Se añadió meta tag de Google en el archivo index.
- https://www.loom.com/share/ca40aa213c7048bab657c157e0b91f2f?sid=cd38c239-b5f0-49b6-988e-da0c98fc6713

# [v2.11.0.9] - 10 de Julio de 2025

##### ANA POLANCO
#### redteam/ana-polanco/meta-tag-google
- Se añade el meta tag de google en el index.php
- https://www.loom.com/share/e93183d9b5884337805c2d41c5de2d6e?sid=7cee9dc9-2178-41ed-92d7-91ad34fa0ace

##### FOOD FOR LIFE
#### redteam/ffl/ajustes-inicio
- Se añadió meta tag de Google en el archivo index.
- Se unieron los cursos "Masterclass" con los cursos "Teóricos" en la vista de inicio.
- Se agregó una nueva pestaña llamada "Webinars Gratuitos" en la vista de inicio.
- Se cambió el nombre del Programa Integral en Salud y Nutrición a Programa de Salud y Nutrición Integral.
- Se actualizaron los nombres de los módulos III y IV.
- Se corrigieron los tamaños de elementos en la vista de contacto para mejorar su visualización en dispositivos más pequeños.
- https://www.loom.com/share/7031a24a43cc4cd1ac888ca556ba39e6?sid=a9574326-1762-485e-8007-6b398fd9035b

##### BLOGUI
#### blue/qa/blogui/v2.8.3.9
- Se agregó el ícono de la sección de comunidad
- Fix en la funcionalidad del botón de seguir en la vista de escritura
- Fix en las dimensiones de la caja principal de comentarios
- https://www.loom.com/share/2fe60d0d47c74e068ed9a487d8ef23d3?sid=6e6c5258-5179-4065-a23b-f5aca9b4b569
- https://www.loom.com/share/65d9e7e4cf1243d0add99e0cbe499770?sid=e3ee8d29-9594-4431-b994-e38e259ce78c

# [v2.11.0.8] - 10 de Julio de 2025

#### NODUM HOTFIXES
- Rama: abraham/nodum/hotfix/CCN-312-fix-borrado-de-usuarios
- Se arregla el problema que bloquea el registro de un usuario público eliminado previamente en su asignación a un cliente.
- Se mantiene la regla para que un usuario público (un email) no permita estar asignado a más de un cliente activo.
- Se agrega opción de cancelación de una orden de venta.
- https://www.loom.com/share/56c6b7a0b44045e0923ef2d4fe0d6d41

##### BLOGUI
#### eligioel/blogui/BLO-SP13-2025-ajuste-modal-visualizacion-likes
- Likes: Como usuario, quiero ver quiénes han dado like en su vista individual, al pasar el cursor por el número (vista previa) y al dar click en el número (vista de todos los usuarios).
- Likes: Como usuario, quiero poder visualizar quién ha dado like a los bloguis desde la tarjeta de cada publicación, al pasar el cursor por el número (vista previa) y al dar click en el número (vista de todos los usuarios)
- Likes: Como usuario, quiero poder ver al final del blogui quiénes le han dado like, para conocer su popularidad.
- https://www.loom.com/share/c3ac2eb8b4ea447a9750404a0c8c37d8?sid=75f6c0fb-9a5e-4c9d-a61b-bcbfefb707ae

# [v2.11.0.7] - 09 de Julio de 2025

##### BLOGUI
#### blue/qa/blogui/v2.8.3.7
- Mostar las insignias del Focus Group a ciertos usuarios
- Fix en la visualización de los likes
- Fix en las flechas de la sección de "Más bloguis": Desplazamiento con las flechas
- Visualización de la caja de comentarios debajo del comentario al que se quiere responder
- https://www.loom.com/share/bf19e9894e4e45c096708ed1eaffa7e3?sid=8c6b9d5e-944c-4f1d-9a4e-6fff397fa8e4

##### VISTA AL BOSQUE
#### tanyagu/vab/BLO-SP14-2025-nuevo-texto-TyC
- Agregar texto en los términos y condiciones
- https://www.loom.com/share/94df2f876e034aa7a3ad497c51ec7448?sid=3946b554-6c30-4dc4-b1a5-9c8d72680de0

# [v2.11.0.6] - 07 de Julio de 2025

##### Vista al Bosque
#### tanyagu/vab/fix/VAB-SP13-2025-fix-aplicacion-horarios
- Fix en la aplicación de horarios en el panel los días viernes
- Añadir un checkbox en el que informe al usuario: "Una vez pagada la reservación no hay cambios, ni reembolsos."
- Añadir en el proceso de reserva, la visualización del día y la fecha en la que se esta realizando la reserva. EJEMPLO: Martes 01 de Julio, 2025
- https://www.loom.com/share/378a08ff89ff49b1857674d65a46ef6c?sid=15f32c25-aaf4-4282-9e7c-3784366cf4be

# [v2.11.0.5] - 04 de Julio de 2025

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.8.3.3
- Eliminar los usuarios de forma lógica en la vista de "Check-in" y "Crear reservación"
- Forzar la limpieza del cache
- https://www.loom.com/share/b773dfbd95454e9a8462288cb2c8313f?sid=eee55cce-b33d-4d8c-a29f-52729c09ab86

##### EDITORIAL DABAR
#### redteam/dabar/vista-log-error
- Se agregó una nueva vista en el módulo de Dashboard.
- Se creó un módulo de soporte para monitorear errores.
- Se muestra el historial de inserciones: conexión, carga de inventario, inicio de sesión, validaciones y ciclos.
- Se definieron tipos de procesos (validación de pedido, ciclo, autenticación, sincronización, ejecución de ciclo).
- Cada proceso tiene su respectivo código de éxito o error.
- Se muestra información detallada del error (ruta del archivo, prioridad alta o baja).
- Se incluye la fecha en la que se realizó cada movimiento.
- https://www.loom.com/share/717d00a4393047ecb43dccb5238fb151?sid=5172dab3-5804-4663-b44a-c91969ab2be5

# [v2.11.0.4] - 03 de Julio de 2025

##### EDITORIAL DABAR
#### redteam/dabar/testing-26062025
- Se agregó columna de fecha actual en ventas
- La columna de fecha ahora muestra última modificación
- Se asignan prioridades (bajo, medio, alto) según fecha
- Al editar productos se actualiza el contador
- Pedidos en almacén se ordenan por fecha, horario y número
- Después de ordenar se empacan y se envían
- https://www.loom.com/share/a41da2e768c64477800f89cef5e808db?sid=89c39297-a39e-4d6d-9a64-7f2b86e862d3

# [v2.11.0.3] - 02 de Julio de 2025

##### TOIA STUDIO
#### redteam/toiastudio/testing-25062025
- Se libera la version final del sitio de TOIASTUDIO
- Desarrollo de la Página de Inicio (Home) – Mobile & Desktop
- Desarrollo de la Página de Proyectos (Projects) – Mobile & Desktop
- Desarrollo de la Página de Proyecto Individual – Mobile & Desktop
- Desarrollo de la Página de Servicios – Mobile & Desktop
- Desarrollo de la Página Journal – Mobile & Desktop
- Desarrollo de la Página de Contacto – Mobile & Desktop
- Rediseño de la Página de Inicio (Home) y Header – Mobile & Desktop
- Rediseño de la Página de Proyectos (Projects) y Footer – Mobile & Desktop
- Rediseño de la Página Journal – Mobile & Desktop
- Optimización responsiva de todas las secciones del sitio
- Incorporación de Footer con navegación secundaria, contacto y redes sociales
- Mejoras de navegación y experiencia de lectura en Journal
- Ajustes visuales y de comportamiento interactivo en Header y Menú
- Optimización de carga y performance general del sitio
- https://www.loom.com/share/7853506f4b144e60b0a00c1d0655bb54?sid=5cb9fe76-9128-4b97-bed5-348da16b445a

##### BLOGUI HOTFIX
##### tanyagu/blogui/fix/BLO-SP13-2025-fix-vista-escritura
- Fix escritura: Había un punto en el a cierta altura ya no dejaba ver la última línea
- Fix escritura: Cuando querías editar un texto en la parte de arriba se desplazaba para abajo
- Se agregó la condicional de la versión para los archivos css y js, para que el cache ya no afecte con cada liberación
- https://www.loom.com/share/0be3cfa5d4dd4b65beefaa503194bfc0?sid=aac3d86c-bac9-4ddd-92d8-1428a92fe1fa

# [v2.11.0.2] - 02 de Julio de 2025

##### FOOD FOR LIFE
#### redteam/ffl/contacto
- Se cambió el diseño de la vista de contacto para adaptarlo mejor al sitio, manteniendo su funcionalidad.
- Se corrigieron estilos en la vista de prensa.
- https://www.loom.com/share/f9466e6b4f0c46b298bdf62371fc0513?sid=9920009d-5952-406a-a182-0d314a845c79

# [v2.11.0.1] - 01 de Julio de 2025

##### BLOGUI HOTFIX
#### eligioel/blogui/fix/BLO-SP13-2025-ajuste-categorias-mi-perfil
- Se ajusta el contenedor de categorías dentro de Cards en sección Mi Perfil, para contener las nuevas categorías.
- https://www.loom.com/share/4a588de393a04b0c9e8fdf136728e75b?sid=dcd84fba-eae4-4e50-854a-1e5711f2b388

# [v2.11.0.0] - 01 de Julio de 2025

##### BLOGUI HOTFIX
#### eligioel/blogui/fix/BLO-SP13-ajuste-flashazo-login
- Se corrige bug al momento de login, donde se recarga la página nuevamente antes de redirigir a inicio.
- https://www.loom.com/share/24fdde79691d495f8623f5a5f8ecdfd6?sid=5ea86ddd-03de-4880-a490-9d0c928fa215

# [v2.10.11.23] - 30 de Junio de 2025

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.8.2.8
- Como sistema, asigno un tiempo limitado para que el usuario decida si desea pagar su reservación en la vista de pago. Durante este periodo, la reservación tendrá el status "creada", lo que implicará el bloqueo temporal de la bahía correspondiente para otros usuarios. Si el usuario no realiza el pago dentro del tiempo establecido, la reservación cambiará al status "no procesada" y ya no podrá acceder nuevamente a la vista de pago.
- En el panel Check-in y Crear reservación: Quitar el desgloce del cobro del servicio adicional (Toptracer)
- En el panel Check-in y Crear reservación: Mostrar en el nombre si la bahía cuenta con servicio adicional, por ejemplo: "Bahía con Toptracer: 5" y las que no: "Bahía: 1"
- En el panel Check-in y Crear reservación: El precio debe mostrar el costo total de la bahía con Toptracer
- https://www.loom.com/share/0969a2cd33f24d068659a7bdd3cd9ee7?sid=7c5b7725-d6bb-4e96-a997-8174714e7e44
- https://www.loom.com/share/d0bac8bc2271470c8b43b86c52460cfe?sid=e0128882-f544-4ad6-94ca-7c9199ff506e

# [v2.10.11.22] - 27 de Junio de 2025

##### FUNDACION EN CUENTOS
#### marcosda/encuentos/fix-fecha-final
- Ajustes de la fecha en los cupones.

# [v2.10.11.21] - 27 de Junio de 2025

##### MEDICINAS ULTRA
#### abraham/medicinasultra/script-ia-sofia
- Se coloca el script que contiene el chatbot de IA de Ultra, solo se incrusta el script
- https://www.loom.com/share/e8e1ed6a25264e298314717a6ad9f524?sid=9684c144-0447-4949-9033-cdc8153a811b

##### FUNDACION EN CUENTOS
#### ayuorusag/fundacion_en_cuentos/reporte_cambios
- Correccion de grafica en el reporte final
- Ajustes de la fecha en los cupones.
- https://www.loom.com/share/e8e1ed6a25264e298314717a6ad9f524?sid=9684c144-0447-4949-9033-cdc8153a811b

# [v2.10.11.20] - 26 de Junio de 2025

##### BLOGUI HOTFIX
#### eligioel/blogui/fix/BLO-SP13-2025-ajustes-blogui
- Se cambia video del banner en Landing page.
- Se establece condición de mínimo 140 caracteres en el cuerpo del Blogui, en vista de crear y editar artículo.
- Se cambia el texto de los placeholder en la vista de escritura (editar/crear artículo) por "Breve descripción de tu Blogui aquí" y "Empieza a escribir tu Blogui aquí".
- Se añade un gap de 3px entre el ícono y el título de la lista en el menú lateral.
- https://www.loom.com/share/c4461f516fd743adb7e1a6bac9866d36?sid=fb3a48e7-36cd-4891-bca7-dc87ae52a12d

#### FOOD FOR LIFE
### ninfagu/ffl/correcciones-pop-up
- Se agregó un pop-up emergente al ingresar por primera vez al sitio.
- Se quitó el logo original de la sección principal y se reemplazó por un texto centrado.
- El botón de contacto fue rediseñado y redirige correctamente.
- El pop-up no vuelve a aparecer al recargar, solo se muestra en una nueva visita.
- Se implementó el cierre del pop-up al hacer clic fuera del modal.
- Se corrigieron errores de texto y ortografía en varias secciones, incluyendo Programa Integral
- Se actualizó el diseño de las tarjetas del blog para que sigan el diseño propuesto-
- https://www.loom.com/share/f17a7b06722041169e587966c94fd464?sid=89e9c2c4-5cf3-497c-a763-f25166cc85d7

# [v2.10.11.19] - 26 de Junio de 2025

#### KUBOTIX
### daliama/kubotix/CCK-2114-cargar-archivos-en-ordenes-de-venta
- CCK-2114 - [Dalia] Archivos de cuentas en ventas
- En la tabla de ordenes de venta, a cada orden se le agrega una opción “Archivos”
- La cual abre un modal donde se pueden agregar más archivos y ponerles un nombre como en las cuentas.
- En la vista de la orden, se debe poder ver esa lista de archivos.
- https://www.loom.com/share/6cc986cccd494e57a0bce7eb558904cb?sid=257f1ad5-78f0-4041-b09d-77477280153b

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.8.2.5
- Fix envio de correos en el panel (check-in y reservaciones) con cualquier método de pago
- https://www.loom.com/share/5980b2a455e74a9fbae2bf85a4eb9df4?sid=b776a324-c0e2-46e2-8442-e5d2ba14a31a

##### KUBOTIX
### abraham/kubotix/CCK-2130-hot-fix-devoluciones-odv-contemplan-canceladas-en-restriccion-de-devolucion
- Fix para que las devoluciones canceladas ya no se contemplen en la comparación entre la cantidad enviada de un producto en una orden de venta con las que se intentan devolver en una nueva devolución de una orden de venta.
- https://www.loom.com/share/d33366040a9a466ebbc5a93ea85aef03?sid=22386f4b-59f1-4f26-884a-ee9040362628

##### CALER
#### blue/qa/caler/v2.8.0.2
- Como usuario, quiero que el sitio web se visualice correctamente y de forma responsiva, para poder interactuar con el contenido sin problemas de diseño, lectura o navegación.
- https://www.loom.com/share/961b16287a8f4c9e805f90989d10b5d2?sid=1035ea9d-4351-4001-9b6e-9319bb758ad5

# [v2.10.11.18] - 25 de Junio de 2025

##### KUBOTIX
#### kubotix/qa/v2.8.12.1
- CCK-2120 [Mauricio] Agregar paginación en el punto de venta
- CCK-2104 [Luis y Ramiro] Implementación de datos fiscales en ordenes de venta
- Video: https://www.loom.com/share/5785704e73d74a029cff09f6ec94ecc6?sid=ef0c462c-95ff-4c8e-b775-130da550ed28

##### BLOGUI
#### blue/qa/blogui/v2.8.3.5
- Notificaciones internas: Como escritor, quiero recibir una notificación cuando alguien comente en una de mis publicaciones y ver el contador actualizado de comentarios, para poder dar seguimiento a la interacción y responder oportunamente.
- Notificaciones internas: Como usuario, quiero recibir una notificación cuando alguien responda a uno de mis comentarios, para poder dar seguimiento a la conversación y continuar interactuando si lo deseo.
- Notificaciones: Cambio de ícono de notificaciones.
- Notificaciones: División de modal de notificaciones y usuario en dos diferentes modales.
- https://www.loom.com/share/97a63298cbf0456cb745284b828460e5?sid=5e92a761-88ee-400f-b5cb-5d264180aa70
- https://www.loom.com/share/282d667be40e4a3fb91d9ea3f5c06d49?sid=0af33849-9448-4197-8787-0f0d591f8984
- https://www.loom.com/share/e30215d23e554909b81270dd71326c86?sid=49788c8c-a74a-47da-a2cf-596dcf8fb1a5
- https://www.loom.com/share/0e141dba2ae34077a7a95caecc9e93ee?sid=ba4211b4-8139-4d04-aab6-e4d2eb2c52e2

# [v2.10.11.17] - 24 de Junio de 2025

##### BLOGUI HOTFIX
#### eligioel/blogui/fix/BLO-SP13-2025-ajustes-completados
- Fix en respuesta a comentarios (segundo nivel) dentro de la vista individual de los artículos.
- Corregir el comportamiento donde, antes de que la página termine de cargar, se muestra brevemente el código sin estilos antes de que se apliquen los recursos.
- Ajustes en cambios de modo light/dark dentro de vistas crear, editar artículo y vista Bloguiteca.
- Añadir la opción para cambiar de modo (light/dark) en las vistas de Comunidad y Configuración.
- https://www.loom.com/share/d6ff73d963aa42d9bde91b041899f63a?sid=8c5ed96b-ea7b-4840-b676-495f5a9f124a
- https://www.loom.com/share/44c30ac834d0492ca61037c2b273b50b?sid=46a8d79b-0b3e-48ea-9e47-06e55d24b588
- https://www.loom.com/share/cb23a83e8d1744c1b673b3a5bcf8ac9a?sid=dbb7cc1f-cbab-4a21-9985-9ec64a30c8fa

##### FUNDACION EN CUENTOS
#### redteam/encuentos/testing-19062025
- Se mejoró el reporte final en PDF para mostrar de forma más clara los ejes, evidencias entregadas y porcentaje de cumplimiento por maestro.
- Se habilitó la descarga en PDF de las transcripciones de los cuentos: El Monstruo de Colores, René Renombra y El Camaleón Camaleónico.
- Se agregó la descarga individual de la encuesta de satisfacción desde la vista de alumnos, en el menú de opciones de cada uno.
- Los docentes ya pueden ver los comentarios de retroalimentación en entregas aprobadas y rechazadas sin necesidad de reenvío.
- Se añadió un buscador por nombre y apellido en la vista de alumnos.
- En la sección de tareas del perfil de usuario, si hay archivo entregado se muestra el ícono de descarga habilitado; si no hay, aparece deshabilitado.
- En la pantalla de inicio, dentro de la sección “Equipo”, se agregó la foto e información de Kaori.
- Se ajustaron instrucciones y textos en el curso LIDERAR para mejorar la experiencia del usuario.
- https://www.loom.com/share/c5fb75ad741b4edf9adce154c42c70e4?sid=b567bc31-f978-4014-8fc7-efd2f4ff38b8

##### FOOD FOR LIFE
#### ninfagu/ffl/programa-integral
- Se modificó la landing de inicio para mostrar ambas modalidades: presencial y en línea.
- Se actualizaron las imágenes de cada módulo en la página principal.
- Se reorganizó la sección “¿Acaso para todos?” dividiendo los contenidos en teóricos y prácticos.
- Se ajustó la sección de “Pocos Instrumentos”, únicamente se cambió una imagen.
- Se añadió un segundo video de Instagram y se actualizó el texto con contenido personalizado.
- Se creó una nueva landing page completa para el *Programa Integral*.
- En la nueva landing se incluyó la presentación del programa, módulos, beneficios y testimonios.
- Se agregaron secciones con texto individualizado para cada experto del programa.
- Se integró funcionalidad para descargar automáticamente el PDF del programa desde el botón “Descargar información completa”.
- https://www.loom.com/share/5da60759ff9748e886f2a518ceb15f1b?sid=5f5498a8-56f4-4d82-a445-b1c1e6a58ab6

# [v2.10.11.16] - 23 de Junio de 2025

#### HOT FIX KUBOTIX
### abraham/kubotix/CCK-2122-hot-fix-usuarios-sin-sucursal-x-instancia-permisos-punto-venta
- Se agrega una condición en la consulta que traía usuarios sin sucursal, pero para filtrarlos por instancia, ya que consideraba los usuarios y sus sucursales asignadas de forma general sin revisar por instancia.
- https://www.loom.com/share/6ea926c9a1dc43d093a900986ef6b9c3

# [v2.10.11.15] - 23 de Junio de 2025

##### LECONSULTORÍA
#### carci/leconsultoria/fix-leconsultoriaa
- Se agregó precarga automática de datos como el acta constitutiva al ingresar a un proyecto.
- Al editar nombres en el acta constitutiva, se actualizan automáticamente en los formatos relacionados.
- Se corrigió la sincronización de datos al imprimir formatos como la Relación de Personal Capacitado y el Formato 4.1.
- Se requiere ingresar y guardar cada formato para aplicar correctamente los cambios en los documentos.
- Se solucionó el problema donde los documentos descargados mostraban información antigua.
- Las firmas y nombres en los formatos ahora reflejan correctamente los cambios realizados en el proyecto.
- Mejoras visuales y de integración en la generación final de documentos descargables.
- https://www.loom.com/share/c1827a0c1db849a7b581e430d62dc352?sid=9d360d49-4f4a-4b60-868f-835f2fe0be97

##### KUBOTIX
#### jonathanis/kubotix/CCK-2086-Registro-merma
- Un usuario con acceso al inventario, ahora puede registrar mermas con afectaciones al inventario (incluyendo evidencia fotográfica).
- El registro de merma descuenta la mercancía del inventario en el almacén correspondiente, deja un registro en la bitácora y se puede ver el detalle de la merma en una vista específica
- https://www.loom.com/share/101c9bb4211740c6b11559eb524fefd1?sid=603836f0-4ffe-4c8f-a67c-f937f4a750c2

##### MAURTEN
#### redteam/maurten/testing-18062025
- Se agregó la sección de Cupones en Ventas de NODUM para crear, editar y gestionar cupones desde el panel.
- Se mejoró el menú del header del sitio web haciendo el diseño mas similar al del sitio.
- Se creó una página para el Bicarb System, adaptable a móvil y escritorio, con selección de tipo y detalles actualizados.
- Se corrigieron textos en el formulario de registro.
- https://www.loom.com/share/b5fe4fa4475b4cb992759697c2901dff?sid=a191559e-2343-4555-87a0-554a91e88f47

# [v2.10.11.14] - 19 de Junio de 2025

##### CALER
#### blue/qa/caler/v2.8.0.1
- Diseño de la Sección “Inicio”: Incluir un encabezado atractivo con mensajes clave y llamadas a la acción.
- Diseño de la Sección “Inicio”: Destacar los principales servicios o beneficios que ofrece la empresa.
- Diseño de la Sección “Nosotros”: Presentar información sobre la historia, misión, visión y equipo de la empresa.
- Diseño de la Sección “Nosotros”: Incluir elementos gráficos que refuercen la identidad de marca.
- Diseño de la Sección “Cursos”
- Diseño de la Sección “Auditorías”: Explicar el alcance y los beneficios de las auditorías realizadas.
- Diseño de la Sección “Auditorías”:  Proporcionar información clara sobre el proceso y los resultados esperados.
- Diseño de la Sección “Asesorías”: Describir detalladamente los tipos de asesoría que se ofrecen.
- Diseño de la Sección “Asesorías”:  Integrar ejemplos o casos de éxito para ilustrar el impacto de estos servicios.
- Diseño de la Sección “Contáctanos”
- https://www.loom.com/share/747be535914c4fe1b948400a2510a3c1?sid=70b4315d-5c6e-429a-a6ee-1d93488823d7

# [v2.10.11.13] - 18 de Junio de 2025

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.8.2.1
- Quitar el desgloce del cobro del servicio adicional (Toptracer)
- Mostrar en el nombre si la bahía cuenta con servicio adicional, por ejemplo: "Bahía con Toptracer: 5" y las que no: "Bahía: 1"
- El precio debe mostrar el costo total de la bahía con Toptracer
- Ajuste en la tabla del resumen de la reservación del 3er paso: Mostrar el precio total (bahía + toptracer) en la columna precio.
- Ajuste en la tabla del resumen de la reservación del 3er paso: En la columna de servicios, quitar el costo del servicio.
- Fix envío tardío del correo de reservaciones desde el sitio web: Se implementará una validación adicional para impedir el envío del correo cuando la hora y día de la reserva haya vencido.
- Fix envío duplicado del correo de reservaciones desde el sitio web: Mejora en el envío único de correos
- https://www.loom.com/share/ec0a884eeb514635bd7f1290a855e313?sid=127acef4-44bc-4fc9-850c-47e97a9d483b
- https://www.loom.com/share/053209ab98214f0a9ab80887d082ad85?sid=db93700a-950b-498c-8b0c-ec45f17cb265
- https://www.loom.com/share/8e4f2bb9f5d84316bbbdd443cf7afe06?sid=200ceaee-c8e7-49e7-ad3a-36a3e755bab1

##### BLOGUI HOTFIX
#### maxgon/blogui/fix/BLO-SP12-2025-ajuste-editar-crear-blogui
- Cambiar los títulos de Bookmarks y Highlights por “Marcadores” y “Subrayados”.
- Cambiar el ícono de bloguiteca en el menú lateral.
- Cambios visuales en vistas crear y editar artículo.
- https://www.loom.com/share/d38bf453a30c4d2b97bb588e55a5d5db?sid=5977d73b-4ecc-45fc-a0f5-b2e6552bc2af

# [v2.10.11.12] - 18 de Junio de 2025

##### BLOGUI
#### blue/qa/blogui/v2.8.3.4
- Rediseño de las cards (lovable): Landing page, cuando el usuario no esta logueado.
- Rediseño de las cards (lovable): Home, cuando el usuario esta logueado.
- Rediseño de las cards (lovable): Biblioteca.
- Rediseño de las cards (lovable):  Vista “Mi perfil”.
- Rediseño de las cards (lovable): Vista “Perfil” de otros escritores.
- Rediseño de las cards (lovable): De los bloguis que se encuentran en la vista de lectura.
- Remover popup al hacer clic en el nombre de usuario dentro de un blogui y, en su lugar, redirigir directamente al perfil del usuario.
- Fix Safari: La fecha en las tarjetas no se ve de forma correcta.
- Fix Safari: Las tarjetas en la sección de bloguiteca se ven raras, encimadas y con un  texto de fondo “No hay bloguis” aunque si tenga.
- https://www.loom.com/share/775dd26383bb4858a4a44b98a7471eae?sid=16058891-e146-4c8a-8d85-73ecb93b0aa6
- https://www.loom.com/share/72deb768aa08464e9655b2b5420947dc?sid=c7d00442-96f8-4bec-87ca-2999bfe9a164

# [v2.10.11.11] - 17 de Junio de 2025

##### KUBOTIX
#### abraham_carloses_ramiro/kubotix/CCK-2099-completar-datos-fiscales-e-impuestos-ticket
- CCK-2099 Completado de datos de una venta del punto de venta histórica
- https://www.loom.com/share/3abab81bcaae4d73bd09cadd3e7a8ed5?sid=c69bc91e-9552-4c15-b4f3-9c3fe8abdafe

##### FOOD FOR LIFE
#### esmevar/ffl/fix-formulario-contacto
- Se corrigió la versión de la API de RestCountries que proporciona los países y sus ladas.
- Se agregaron opciones por defecto en caso de que los datos de los países no se obtengan correctamente.
- Se añadieron validaciones al input de teléfono para permitir únicamente dígitos numéricos, con un máximo de 10 caracteres.
- Al enviar los datos, se concatena la lada con el número de teléfono.
- https://www.loom.com/share/a24eeeb0c45a4e9d9532f129c982e88f?sid=3e4cfd90-9f57-447a-aca4-cf440f50d54c

# [v2.10.11.10] - 16 de Junio de 2025

##### BLOGUI
#### blue/qa/blogui/v2.8.3.3
- Rediseño de resultados de buscador para versión de escritorio y móvil.
- https://www.loom.com/share/e868309dd71a43cda52d8f57d13a76fa?sid=8ef5fa4f-5cab-4011-bc98-7f8359ed4c6f

# [v2.10.11.9] - 12 de Junio de 2025

##### KUBOTIX
#### abraham/kubotix/CCK-2113-filtro-tipos-cuentas-en-cuentas-por-cobrar-por-pagar
- Se implementa un filtro de tipos de cuenta: crédito, parcialidades, contado en cuentas por pagar.
- Se implementa un filtro de tipos de cuenta: crédito, parcialidades, contado en cuentas por cobrar.
- CCK-2113 Implementación de filtros por tipo de cuenta en cuentas por pagar o por pagar

##### BLOGUI HOTFIX
#### eligioel/blogui/fix/BLO-SP12-2025-mostrar-nombre-buscador
- Fix: Se añade nombre de usuario a los resultados de búsqueda.
- https://www.loom.com/share/a488ede5ec9c4644ba56d6d7c2ea6541?sid=7350726e-1e48-4787-8369-2897f563fc25

# [v2.10.11.8] - 11 de Junio de 2025

##### BLOGUI HOTFIX
#### eligioel/blogui/fix/BLO-SP12-2025-vista-articulo-like-abajo
- Fix: Se añade la sección de like/comentar/compartir blogui (vista individual) en la parte inferior del artículo.
- Fix: Se añade la opción de búsqueda por nombre completo de usuario dentro del buscador.
- https://www.loom.com/share/bd32e9ef579c4f29bcb880bb8c8d9e83?sid=ba1d6fb8-1696-4eb0-9d93-67b463d20210

# [v2.10.11.7] - 10 de Junio de 2025

##### BLOGUI HOTFIX
#### eligioel/blogui/fix/BLO-SP12-2025-cambio-tipo-letra
- Fix: Corrección de bug al cambiar el tipo de letra para vistas crear-articulo y articulo (editar).
- Fix: Ajuste de estilos para espaciados y tamaño de letra, para que ambas vistas correspondieran.
- https://www.loom.com/share/b00d99544eb149098b8e4a9eaeafc33c?sid=f8454d68-2811-4dcf-bd16-37c32fe3c015

##### VISTA AL BOSQUE HOTFIX
#### tanyagu/vab/VAB-SP12-2025-descomentar-validacion-envio-unico
- Descomentamos las líneas del envío único de los correos
- https://www.loom.com/share/0dbd22129d9d40a7bb4dcee96dd8946d?sid=2a53f093-b45e-4ba6-a064-08bab1d36db7

# [v2.10.11.6] - 10 de Junio de 2025

##### VISTA AL BOSQUE
#### tanyagu/vab/VAB-SP12-2025-regresar-correos
- Regresar los correos en la vista check-in y agradecimientos
- https://www.loom.com/share/af08ff0331344e8484a9f1c81f51ee91?sid=7e4cc339-add6-469d-a43b-36f6e2864446

##### KUBOTIX
#### Ramiro/kubotix/CCK-2087-ordenes_ventas_compuestos
- CCK-2087 [Ramiro] Productos compuestos en ODV
- https://www.loom.com/share/c8433643ac62438db07843c2c5cf9032?sid=b640fa5b-1f26-4076-aa3a-f5513723929a

##### BLOGUI
#### blue/qa/blogui/v2.8.3.2
- Cambio de ícono y título de sección biblioteca a “Bloguiteca”.
- Implementación de nuevos estilos dentro de vistas crear-articulo y articulo (editar).
- Fix: Corrección de bug en vista crear-artículo, donde el contenido se desplaza hacia abajo y obstruye la visibilidad del texto escrito.
- https://www.loom.com/share/26a1840060d94d9eaa1a589976606944?sid=eb0b8dcd-918a-4f71-b9f9-b85913cfa79d

# [v2.10.11.5] - 09 de Junio de 2025

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.9.4
- Como administrador, quiero crear y configurar los servicios adicionales (p. ej. Toptracer) en el panel, para que estén disponibles como opción al momento de la reserva.
- Como administrador, quiero indicar qué bahías (o espacios) cuentan con la capacidad de utilizar el servicio adicional en el panel, para garantizar que solo se ofrezca la opción a los usuarios cuando sea físicamente posible.
- Como administrador, quiero definir o cambiar el costo adicional de cada servicio (p. ej. Toptracer) en el panel, para mantener los precios actualizados y coherentes con la estrategia comercial.
- Como usuario, quiero elegir un servicio o característica adicional (p. ej. Toptracer) al momento de hacer mi reserva, para personalizar mi experiencia y conocer el precio extra que implica.
- Como usuario, quiero ver un resumen detallado que incluya el costo base más el costo extra, para confirmar que se incluyan todos los servicios que estoy pagando
- Como usuario, quiero recibir una confirmación que indique claramente el servicio adicional y el costo total, para tener certeza de lo que he contratado.
- Como administrador, quiero tener la posibilidad de crear reservas en el Panel con el cobro de un servicio adicional
- Como administrador, quiero tener la posibilidad de cobrar un servicio adicional en la vista de Check-in en el panel, para los usuarios que llegaron sin reserva
- Como administrador, quiero ver en el panel cuáles reservas incluyen servicios adicionales, para hacer un seguimiento detallado y asegurar que se brinde el servicio correcto
- Ajuste en la implementación del servicio de Toptracer (será obligatorio, con un costo de $30)
- Aplicar precios por horario de forma manual en las bahías en el Panel Administrador: Como administrador, quiero que se apliquen precios distintos según el horario y día en determinadas bahías en el panel, para que se cobre el monto correcto dependiendo de la franja horaria y el número de bahía, aunque sea configurado de forma manual
- Añadir el logo de Toptracer en el home
- Mostrar los siguientes datos en los correos de Reservación en el sitio web y Check-in: Fecha formateada dd/mm/aaaa; Hora de entrada y salida formateada: HH:MM; Zona: Zona, Bahía o Bahías; Bahías formateadas para que solo salga el número (en caso de Driving zone); Precio de la reserva de las bahías; Nombre del servicio; Costo del servicio; Total
- Ajustes en el resumen de compra: Se debe mostrar Piso: #; Se debe mostrar Bahía: #
- Ajustes en la tabla de Pagar: El título de la columna "Zona" cambia por "Bahías" o "Zona", dependiendo el caso; Se debe mostrar el # de las bahías en caso de Driving zone y en caso de Simulador o Mini golf, debe mostrar el nombre
- Agregar el número de jugadores a los correos
- Ajustes en el calendario, para que se pueda reservar mínimo en los próximos 3 meses, y que el calendario sea más intuitivo
- https://www.loom.com/share/3235c001dc1d4fc69cbbf4c9e11d640b?sid=53054528-d6ba-486c-991d-d65c114a2079

# [v2.10.11.4] - 09 de Junio de 2025

##### BLOGUI HOTFIX
#### eligioel/blogui/hotfix/articles-scroll-error
- Fix: Corrección de bug en vista crear-artículo, donde el contenido se desplaza hacia abajo y obstruye la visibilidad del texto escrito.

# [v2.10.11.3] - 09 de Junio de 2025

##### BLOGUI
#### blue/qa/blogui/v2.8.3.1
- Notificaciones internas: Como usuario, quiero recibir una notificación cuando alguien nuevo me siga, para poder saber quién está interesado en mi contenido y decidir si lo sigo de vuelta.
- Notificaciones internas: Fix en notificaciones de likes.
- Chat: Realizar la estructura base de la vista del chat para vista móvil y de escritorio.
- Likes: Como usuario, quiero ver cuántos likes tiene un blogui en su vista individual, para conocer la popularidad del contenido y descubrir a otros usuarios que comparten mis intereses o aprecian el mismo contenido.
- https://www.loom.com/share/a8dc9aae220a4c91b48631be1cd4ed3b?sid=3eedfb7a-5a75-4528-91f8-8b8844295aff
- https://www.loom.com/share/e3f1d4bbc97a41d8b83bfb83c94bcf2b?sid=0f387139-2b6f-4bdd-a63a-f6c2f322cec1
- https://www.loom.com/share/d7dc3cd0eca546ee850ecf162aafe406?sid=1fc7c5a6-ed2e-4c28-871b-a144a378eb54
- https://www.loom.com/share/461c76597fa04a708543d9aa0c4b2714?sid=30fca7ec-bbec-45e4-aa25-6d25fe382185

##### FUNDACION EN CUENTOS
#### fermend/encuentos/vista-perfil
- Se crea la vista de perfil donde el usuario puede ver sus datos, cambiar su foto de perfil y actualizar su contraseña.
- Se elimina la pestaña de "Comunidad" del header al iniciar sesión.
- https://www.loom.com/share/6cfe657fa8e94d4daf9ca357ea936656?sid=577ef1c6-692f-4de1-8f27-57178d41ddef

##### DABAR
#### redteam/dabar/priorizacion-de-pedidos
- Vista de supervisión donde se visualizan los detalles de pedidos y cotizaciones, con opción para filtrar por estatus.
- Vista de almacén donde se pueden ver los pedidos ordenados por prioridad y, al finalizar el envío, consultar el nivel de eficiencia del pedido.
- Vista de dashboard con gráficas que muestran un resumen anual o la comparación entre dos meses seleccionados.
- https://www.loom.com/share/bf0ccdddc8d74d6ebad566cc332cf1a3?sid=0ad6cd0a-18bd-4ba8-9083-8cf441656e73

##### MAURTEN
#### redteam/maurten/como-abastecerse--tienda
- Vistas desarrolladas con base en la información del cliente y el diseño actual del sitio.
- Vista de cookies.
- Vista de aviso de privacidad.
- Vista de términos y condiciones.
- Vista de innovación.
- Vista de guía de abastecimiento, permite descargar las diferentes guías según el deporte y opción seleccionados.
- Vista de cómo abastecerse.
- Vista de preguntas frecuentes.
- Vista de Maurten Lab.
- Vista de distribuidores, muestra todos los distribuidores y su información, permite filtrar por estado y contiene un formulario de contacto.
- Vista de inicio con diseño y navegación basados en el sitio actual, incluye una sección para agregar algunos productos al carrito.
- Vista de registro, permite rellenar y enviar un formulario; al finalizar, el usuario recibe un cupón de descuento por correo.
- Vista de tienda con todos los productos, muestra los datos básicos y permite agregarlos al carrito, con paginación y filtrado por categorías.
- Vista de producto individual con descripción, características y más información relevante.
- Carrito de compras accesible desde el header, cuenta con funcionalidades como modificar cantidades y eliminar productos.
- Vista de checkout donde el usuario puede agregar su información de envío y facturación antes de proceder a pagar el pedido.
- Vista de payment donde el usuario visualiza un resumen de su pedido antes de proceder con el pago, integrada con Mercado Pago.
- Vistas de pago exitoso, pendiente y fallido según la respuesta de Mercado Pago.
- https://www.loom.com/share/972474fe2b0b4aa089f45ecc16a62152?sid=23a275f9-9641-41ce-a880-6c99b1acf152

# [v2.10.11.2] - 04 de Junio de 2025

##### KUBOTIX
#### carloses/kubotix/CCK-2084-gestor-permisos-almacen
- Se implementa el gestor de permisos de traslado en el módulo de inventario.
- Funcionalidad para: dar un nuevo permiso a un usuario de la instancia y modificar el permiso de un usuario a determinado almacén para habilitarlo o deshabilitarlo.
- https://www.loom.com/share/f134382527bd4663bf5f1e9efe8a524c?sid=57d66ae1-9ade-4d03-9e0a-e1bda9b38b29

##### KUBOTIX
#### Ramiro/kubotix/CCK-2076-gestor-permisos-punto-venta
- CCK-2076 [Ramiro] Gestor de permisos en el punto de venta
- https://www.loom.com/share/3bf93508a3a7437c901b682af7d341f8?sid=6eea5119-68fc-43a8-821c-e0642a6e698b

##### VISTA AL BOSQUE
#### tanyagu/vab/cambio-categoria-general
- Cambiar el texto de las categorías: General (11-64) y Mujer (11-64)
- https://www.loom.com/share/bc6d282379744edaa267125c1aa98b80?sid=083cb66a-0016-4262-b03b-22832e954fcc

# [v2.10.11.1] - 03 de Junio de 2025

##### FUNDACION EN CUENTOS
#### ayuorusag/fundacion_encuentos/reporte_pdf_wizard
- Generación de reporte por cupón.
- Correcciones en generación de zip.
- https://www.loom.com/share/8056d016ebb4485fa8a38d1253ea2b05?sid=bbf04252-245a-4ac8-b41a-37d4ba227138

##### COMPRAREACTIVOS
#### marcosda/comprareactivos/aviso-privacidad
- Ajutes de texto en el aviso de privacidad
- https://www.loom.com/share/66b11879212f4bcf8979fbd0683233a4?sid=973d354b-3d08-4e32-94f9-1a70ab0665a6

##### NODUM / NADIE DISTRIBUYE
#### carloses/nodum/CCN-302-acortamiento-cotizacion-odv
- Acortamiento del proceso de cotización desde que se genera un pedido en el ecomm hasta que se termina la cotización y se convierte en ODV
- Se permite en un wizard llevar a cabo el registro de toda la data de la cotización
- En el wizard se puede modificar la información de los productos: precios, descuentos
- En el wizard se permite agregar o quitar productos de la cotización
- Se agrega un fix que permite el guardado persistente del tipo de pago de la cotización y consumirlo en el nuevo wizard del proceso de cotización
- Se agrega un fix para jalar el almacén por default del ecomm en el proceso de cotización
- Ahora se pasa en un solo proceso desde el status de CREADA de la cotización a APROBADA y, al aprobarse, se genera la ODV como se había implementado anteriormente.
- https://www.loom.com/share/5315c36a1cc645178b26ca517101f473?sid=a6b7f477-6fbb-4e5d-a11c-08389427243d

##### VISTA AL BOSQUE
#### tanyagu/vab/cambio-texto
- Cambiar el texto de las categorías: Infantil a (4-10) y Senior (65 en adelante)
- https://www.loom.com/share/c5bd219090ae407e9962bc15b5d58032?sid=5682ace4-fd3c-401d-8afc-a757da35a8bf

# [v2.10.11.0] - 02 de Junio de 2025

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.9.1
- Aplicar precios por horario de forma manual en las bahías en el Sitio Web: Como usuario del sitio web, quiero que el sitio web me muestre y cobre el precio correcto según el horario y día en determinadas bahías, aunque sea configurado de forma manual
- https://www.loom.com/share/09bfc5df51b94e4b87cc447d61dc0250?sid=062eae20-513d-4126-9d10-aae66ad336d4

# [v2.10.10.19] - 30 de Mayo de 2025

##### BLOGUI
#### blue/qa/blogui/v2.8.3.0
- Rediseño de la barra de búsqueda dentro del sitio para adaptarlo al diseño de Lovable, en vista de escritorio.
- Vista perfil: Como escritor, quiero tener la opción de fijar uno de mis bloguis en la parte superior de mi perfil, para destacar contenido importante o relevante que quiero que los visitantes vean primero.
- Visualizar primero el blogui anclado y después los demás bloguis, del más reciente al más antiguo en la vista “Mi perfil“.
- Visualizar primero el blogui anclado y después los demás bloguis, del más reciente al más antiguo en la vista “Perfil“ (otros escritores).
- https://www.loom.com/share/fdd6c175a8dd46cb9077f5df0952d9cf?sid=ece23cbe-4c5a-42cc-a8c0-5c470530b239
- https://www.loom.com/share/8c72b6af23c5452a93d12795abb6c60b?sid=20264116-39fa-4963-8f39-f6fd4a290c09

##### VISTA AL BOSQUE
#### tanyagu/vab/correos
- Se regresaron los correos que habíamos comentado para hacer pruebas

# [v2.10.10.18] - 29 de Mayo de 2025

##### VISTA AL BOSQUE
#### crisgra/vab/bloqueo-29-30-31-may
- Nuevas bahías a bloquear en el Sitio web: Viernes 30 Mayo: 3,4; Sábado 31 Mayo: 3,4,5,6; Domingo 1 Junio: 7,8,9,10,13,14,23,24,25,26,35,36
- Nuevas bahías a bloquear en el Panel: Viernes 30 Mayo: 3,4; Sábado 31 Mayo: 3,4,5,6; Domingo 1 Junio: 7,8,9,10,13,14,23,24,25,26,35,36
- https://www.loom.com/share/c7ce92af85a546a5bdf8854a48e0955e?sid=d3b1212d-9a82-43f7-9399-8eeb1bb7cff2

# [v2.10.10.17] - 28 de Mayo de 2025

##### VISTA AL BOSQUE
#### crisgra/vab/desbloqueo-bahias-29may
- Quitar el bloqueo de las bahías del segundo y tercer piso del 29 de Mayo
- https://www.loom.com/share/331e081422bc479db6ad8ef41021bd27?sid=9e47dbbb-6eac-405b-bbb5-c6b84ff0af4c

##### FUNDACION EN CUENTOS
#### marcosda/encuentos/correcciones-de-texto-liderar
- Se corrigen los textos del modulo 3 en la seccion de liderar.
- Tambien en la parte donde se entregan las evidencias.
- https://www.loom.com/share/90b53e221b704efaadac265740e96ec3?sid=e40759ff-7e97-4e78-890e-9a131bc39725

##### MK DESIGN GROUP
#### marcosda/designgroup/whatsapp-flotante
- Se agrego botón flotante de whatsapp para contacto.
- https://www.loom.com/share/f93ef9817b5e45e9b5501bf4cefd020d?sid=1ed48fd3-b8f2-4af2-8064-7f67ec43830c

##### ZONA EPI
#### yahiral/zonaepi/actualizacion-nuevas-solicitudes
- FIX para equipos extraviados.
- Ajuste a la vista de "solicitudes" de acuerdo a requerimientos del cliente.
- https://www.loom.com/share/3587fab5767c489dbccbdaff110977d1?sid=3abf4784-8e5f-48ae-ae4c-e64bbfc530d2

# [v2.10.10.16] - 27 de Mayo de 2025

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.8.9
- Bloqueo de bahías: Jueves 29, viernes 30 y sábado 31 de Mayo en el Sitio web: Segundo piso 13-14 y 23-24; Tercer piso 25-26 y 35-36
- Bloqueo de bahías: Jueves 29, viernes 30 y sábado 31 de Mayo en el Panel: Segundo piso 13-14 y 23-24; Tercer piso 25-26 y 35-36
- Bloqueo de bahías: Jueves 29 de Mayo en el Sitio web de 7am-5pm: Primer piso: 3,4 y5
- Bloqueo de bahías: Jueves 29 de Mayo en el Panel de 7am-5pm: Primer piso: 3,4 y5
- Bloqueo de bahías: Viernes 30 de Junio en el Sitio web de 1pm-5pm: Primer piso: 5,6,7y8
- Bloqueo de bahías: viernes 30 de Junio en el Panel de 1pm-5pm: Primer piso: 5,6,7y8
- Bloqueo de bahías: Jueves 5 de Junio en el Sitio web de 7pm-10pm: Primer piso: 1-10
- Bloqueo de bahías: Jueves 5 de Junio en el Panel de 7pm-10pm: Primer piso: 1-10
- Bloqueo de bahías: Jueves 12 de Junio en el Sitio web de 10am-12pm: Primer piso: 1-12
- Bloqueo de bahías: Jueves 12 de Junio en el Panel de 10am-12pm: Primer piso: 1-12
- Fix en la visualización de los horarios cuando faltan menos de 15 min para la última hora posible de reservación
- Cambiar la validación que permite realizar una reservación máximo 15 min antes de la hora a 5 min
- Deuda técnica: Habilitar de forma dinámica el servicio de los Lunes
- https://www.loom.com/share/91e69d488c714fb19021befe1af30ad2?sid=2effa1b6-3ea6-4193-9261-bc93732e7850
- https://www.loom.com/share/adfe0071833644c6bf5b99c286b006a2?sid=ffae9484-e082-436e-8b9b-dccd84f6f244
- https://www.loom.com/share/5fabd213abdc4bed8929235898c7e007?sid=b6026a78-72f8-463b-9fba-a6648267f022

# [v2.10.10.15] - 23 de Mayo de 2025

##### SUPER SOYA
#### blue/qa/supersoya/v2.7.14.2
- Mostrar cantidad como unidades en lugar de pesos dentro de la vista de artículos en la sección de lista de facturas.
- Mostrar los datos de las unidades adquiridas en promoción dentro del desglose de artículos en una factura.
- https://www.loom.com/share/b195e625fc7444b5880835bd04b574d3?sid=03cfbe76-a12d-4cc4-9b22-465413266119

# [v2.10.10.14] - 21 de Mayo de 2025

##### BLOGUI
#### blue/qa/blogui/v2.8.2.11
- Cambiar el texto Home por “Inicio” en el menú lateral
- Cambiar el tamaño de los títulos de los bloguis en la vista de lectura a 37px y en la vista movil a 23px
- Fix botón de seguir en el popup de la info del escritor cuando estoy en la sección de los comentarios
- Fix cuando un blogui no tiene tags, no se debe visualizar el hastag
- Modificar tu perfil: Como usuario, quiero tener un apartado en la vista de configuración para poder editar mi información personal, incluyendo mi nombre, nombre de usuario, foto de perfil y biografía, para que mi perfil refleje con precisión mi identidad y me represente correctamente ante otros usuarios.
- Modificar tu perfil: Como usuario, quiero poder cambiar mi contraseña desde la vista de configuración para mantener segura mi cuenta.
- https://www.loom.com/share/4e3aad6fd2d64ce886813470f0e1358d?sid=d57cd5bd-1a56-467c-b282-928184eecc8f

# [v2.10.10.13] - 20 de Mayo de 2025

#### Medicinas Ultra
### abraham/medicinasultra/hot-fix-metaetiqueta-facebook-peticion-cristian
- Se agrega meta etiqueta en el header solicitada por Cristian para el sitio de medicinas ultra.
- https://www.loom.com/share/f3c0861d099048e9aa007cd98fbdfdd1?sid=5b608685-f559-43a7-a25f-a16ccf67ef77

# [v2.10.10.12] - 19 de Mayo de 2025

##### BLOGUI
#### blue/qa/blogui/v2.8.2.10
- Rediseño de los bloguis en formato de tarjetas en la vista de inicio, cuando el usuario no esta logueado
- Rediseño de la vista de login
- Notificaciones: Como escritor, quiero recibir una notificación en la barra que se despliega al hacer clic en el ícono de mi foto de perfil, para saber quién y cuántas personas le está dando like a mis bloguis y conocer mejor a mis lectores.
- Cambiar el estilo de las alertas de los bloguis que no tienen título y descripción
- Ocultar artículos eliminados desde el buscador
- https://www.loom.com/share/a8aff27d31fb4fe597fa4d84704c5b04?sid=9f6b1f21-cf67-4b6b-a50f-63d3a2d3da7b
- https://www.loom.com/share/345f1ac2a9a14925a8323043211e947f?sid=eca8784b-c5a8-4716-b318-a5ba570ca515

# [v2.10.10.11] - 16 de Mayo de 2025

##### COMPRAREACTIVOS
#### marcosda/comprareactivos/cambios-de-nombre
- Se cambia el titulo y la descripcion de las meta tags del sitio.
- https://www.loom.com/share/5dd137824fac45528b4dfe5b28f60680?sid=522f5c01-2324-4b56-94a2-ac9eb93024c2

#### HOT FIX KUBOTIX
### abraham/kubotix/HOT-FIX-subir-imagen-desde-perfil-producto-en-inventario
- Se repara la subida de imagenes al editar el producto desde el perfil del producto en kubotix
- https://www.loom.com/share/b182bd8dbfb44556891be3c2c4de326f?sid=1d547422-b33f-4cc1-832e-463a09bbb8e6

# [v2.10.10.10] - 16 de Mayo de 2025

##### NADIE DISTRIBUYE
#### carloses/nodum/CCN-298-ajustes-nodum-distribuidora
- Los productos frecuentes del sitio del cliente ahora son los frecuentes de sus adquisiciones y que solo salgan los que están publicados.
- Se cambia el título "Ventas" por "Consignaciones activas".
- En el apartado de consignaciones activas ahora tenemos un filtro de fechas y que el buscador permite buscar también por la remisión (el código).
- Ajuste en la paginación de la tabla de "Consignaciones activas" (Que se cuenten bien los registros que se están mostrando y se pagine correctamente).
- Funcionalidad para que el cliente pueda descargar el excel de "Consignaciones activas"
- Ajuste para poner acento en la "O" de órdenes.
- Ajuste en el nombre de la opción "Revisar" para que ahora diga "Revisar PDF"
- Cambiar el cuadro de las categorías del apartado de "Libros" para que ahora sea un desplegable.
- Agregar un filtro por editorial en el buscador de libros del sitio público
- Mover la barra de búsqueda de libros del sitio público arriba de las tarjetas de libros.
- Se mejoró el buscador para no tener que estar recargando la página cada vez que se quiere filtrar o buscar algo, se hace en segundo plano y los filtros tienen escuchadores más simplificados.
- En el momento de pagar, se cambió la etiqueta de "CONTADO" a "CONTADO (FIRME)" y "CREDITO" a "CREDITO (CONSIGNACIÓN)
- https://www.loom.com/share/28002cc1144c4b31b84f988fdaeb7681?sid=91382cf2-fab3-400c-89bb-34cdb0fd8607

# [v2.10.10.9] - 14 de Mayo de 2025

##### KUBOTIX
#### abraham/kubotix/hotfix-mostrar-y-ordenar-proveedor-con-alias-orden-venta
- Se ajusta el PDF de la orden de venta para que dinámicamente aparezca (o no) la columna de proveedor según las configuraciones globales que tenga.
- Se quita un espacio de la función global de moneda para dejar el símbolo de $ pegado a los números.
- Se ajusta el servicio que devuelve el contenido de la orden de venta para que se ordene alfabéticamente por proveedor y en segunda instancia alfabéticamente por el nombre.
- https://www.loom.com/share/7b02aab240204192b0fdecb7f32b1b30?sid=847f8d2b-5780-4fcc-805d-3ca1f134e075

# [v2.10.10.8] - 13 de Mayo de 2025

##### FUNDACION EN CUENTOS
#### laurapa/encuentos/fix-correccion
- Se bloquea el boton "Siguiente" en el modulo "7".
- https://www.loom.com/share/cb0443f8e48d4520bf42af44978f97b0?sid=e1e22cb5-1418-4f1b-b59f-d039d606f154

##### FOOD FOR LIFE
#### esmevar/ffl/hotfix/blog-y-prensa
- Se corrigió botón "inscribirme" en Food For Life Institute.
- Se corrigieron estilos de modal al intentar inscribirse sin sesión.
- Se corrigieron banners de "prensa" y "blog" en Food For Life Institute Web.
- Se agregó redireccionamiento en tarjetas de "prensa" desde: titulo, autor e icono.
- https://www.loom.com/share/4b99867d691f4223afe2865e59a2d352?sid=49551754-d1d2-46b1-8f62-c0b2ba80cdc8

# [v2.10.10.7] - 12 de Mayo de 2025

##### NODUM
#### carloses/nodum/CCN-292-prospectos-clientes
- CCN-292: [Carlos y Dalia] Prospectos clientes
- https://www.loom.com/share/5d40dde9a1ae480da925affa77c9b7ad?sid=970c6d92-2364-41ae-881f-f7b79246f6fd

##### HOTFIX VISTA AL BOSQUE
#### eligioel/vab/hotfix/reservaciones-error-doble-modal
- Corrección en la aparición de doble modal durante las validaciones dentro del proceso de pago
- https://www.loom.com/share/745d296760104c4ebdf95c3de965d1cd?sid=367ad9a7-6a42-4b45-9a70-44433720b6bb

# [v2.10.10.6] - 09 de Mayo de 2025

##### FOOD FOR LIFE
#### redteam/ffl/testing-06052025
- Cambio de textos en "¿Quiénes somos?", "Misión" y "Visión".
- Modificación del texto y frase de la fundadora.
- Rediseño completo de la presentación, ahora organizada por pasos (Paso 1, Paso 2, etc.).
- Descripciones más claras para cada curso, incluyendo duración y requisitos.
- Rediseño completo para mayor claridad e intuición.
- Nueva apariencia visual con imágenes iluminadas y mejor organización de módulos.
- Modalidades de los diplomados (presencial y online) ahora visibles.
- Implementación de un carrusel para desplazarse entre testimonios.
- Nuevos testimonios agregados y algunos textos modificados.
- Ajustes en textos de las insignias de beneficios.
- Nuevo módulo para gestionar el blog desde el panel de administración.
- Permite crear, editar y eliminar artículos con texto, imágenes y videos.
- Gestión de categorías y etiquetas para organizar los artículos.
- Nuevo módulo similar al blog, pero enfocado en contenido de prensa (videos, podcasts, artículos).
- El enlace de "Food for Life Institute" redirige automáticamente al sitio "Institute Web".
- https://www.loom.com/share/eb9f2c5065ae475ebad96881cc4da4c6?sid=af093353-e852-4064-a279-109c3291d148

##### COMPRA REACTIVOS
#### esmevar/comprareactivos/pop-up-y-productos-restringidos
- En la vista de inicio, se agregó un pop-up con un tutorial sobre cómo comprar.
- Se agregó el buscador de productos en la vista móvil.
- Se añadió la etiqueta "Restringido" a los productos correspondientes.
- Al intentar comprar un producto restringido, se muestra una alerta para solicitar acceso.
- Permite generar cotizaciones de productos restringidos.
- https://www.loom.com/share/400fe605568a44f8bc12ef3d108c05c0?sid=ad4d067d-2df3-4523-b69c-06ace596ab00

# [v2.10.10.5] - 08 de Mayo de 2025

##### KUBOTIX
#### jonathanis/kubotix/CCK-2066-Productos-compuestos-v2
- CCK-2066: [Jonathan y Juan] Productos compuestos
- https://www.loom.com/share/5e2007d2eeeb470f809b3f67f559c712?sid=5f284b3f-1a8a-4ac6-823d-67f07d1cc7f0

# [v2.10.10.4] - 07 de Mayo de 2025

##### HOT FIX KUBOTIX
#### Ramiro/kubotix/CCK-2091-hot-fix-crear-cuentas-por-cobrar-pagar
- CCK-2091: [Ramiro] Hot fix ajuste al crear cuentas por pagar y cobrar
- https://www.loom.com/share/180cbcb2932545eab9d3ee9f5b872cef?sid=24aec46e-83a1-442b-85d2-5bc36ae546f1

# [v2.10.10.3] - 07 de Mayo de 2025

##### NODUM / NADIE DISTRIBUYE / KUBOTIX
#### abraham/nodum/CCN-296-fixes-varios-nodum-distribuidora-kubotix
- Historia CCN-296[Abraham] Hot fixes en Nodum, Kubotix y Distribuidora:
- Se permite ver en la vista de clientes de Kubotix el ID del cliente
- Se permite guardar y actualizar el ID_EXTERNO de un cliente en nodum
- Se regresa el servicio de ventas por cliente a su estado anterior, ya que en adelante se cambiará esta estadística por otro servicio
- Se arreglan los resumenes de totales de las órdenes de venta en el PDF imprimible y en el de las cotizaciones en el PDF imprimible también en el stio del cliente
- Se corrige resumen de totales en cotizaciones: PDF y vista individual de la cotización; todo esto del lado del panel
- Se corrige el resumen de totales en la vista individual de la orden de venta, lo que incluye el PDF, tabla de la vista, excel.
- Fix para el reporte de ventas porque salán negativos los de por cobrar: Se repara funcionalidad de tab "Ventas" (Colocación de productos en Kubotix) mediante la implementación de API pública para obtener información de Kubotix en base al ID_EXTERNO de un cliente en NODUM, particularmente la colocación de productos.
- Se implementa función de buscar en este apartado del punto anterior
- Se corrigen los cálculos en las ordenes de venta: vista individual, PDF, excel y sitio distribuidora para que ahora todo funcione en base al descuento porcentual.
- Se ajusta el servicio de aprobación de las órdenes de las cotizaciones (cuando se crea la orden de venta a partir de la cotización), para lograr que se sincronice directamente a kubotix la orden de venta (De momento solo para la instancia 78 que es la de Alonso)
- Video general: https://www.loom.com/share/813744fc3ebb4986a3bdb253a5f10998?sid=0c02902a-baee-44f5-ae2d-30245dae1a11

# [v2.10.10.2] - 06 de Mayo de 2025

##### SYNC KUBOTIX -> NODUM
#### abraham/kubotix-nodum/servicios-y-funciones-sync-kubotix-to-nodum
- Servicios de sincronización de lista de productos, productos_almacen, catalogos, ordenes de venta, cuentas por cobrar de kubotix a nodum en Nadie Distribuye
- https://www.loom.com/share/36f0fe7863494d99b8feb6f94975e53e?sid=086fc207-4f5c-47f5-a1ff-89581e92314b

##### KUBOTIX
#### kubotix/qa/v2.8.8.3
- CCK-2060: [Zinedine] Dor exportar egresos en excel.
- CCK-2041: [Quiroz] Total del mes corriente en egresos
- CCK-2004: [Zinedine y Sandra] Ajustes varios en punto de venta
- CCK-2022: [Ivan] Baja de mercancía
- CCK-2059: [Quiroz] Revisión e integración dar de baja mercancía
- CCK-2003: [Luis y Miguel] Enviar un ticket por email (Oculto por ahora)
- CCK-2069: [Oscar y Wendy] Subir archivos en cuentas por pagar ya pagadas y cuentas por cobrar ya cobradas
- Video general: https://www.loom.com/share/88d2ddc3dfef49ffafc1aea75f706504?sid=c3900062-a256-4b0f-908e-9581dfc09452

# [v2.10.10.1] - 03 de Mayo de 2025 

##### HOTFIX VISTA AL BOSQUE
#### tanyagu/vab/fix-validacion-bahias-pagadas
 - Corrección en la validación de las reservaciones pagadas para el proceso de pago
 - https://www.loom.com/share/2646f00d2fcb4790a1aefcbf72851f47?sid=f66d3c8e-60c1-4207-8ca8-0501e5967929
 
# [v2.10.10.0] - 02 de Mayo de 2025

##### HOT FIX KUBOTIX
#### Ramiro/kubotix/CCK-2088-hot-fix-rechazar-orden-compra
- CCK-2088 Hot fix Al rechazar una orden de compra las existencias negativas
- https://www.loom.com/share/6c3025b0156a4dd38a547749d1b4bda5?sid=288253f0-6f24-49a6-9d2b-75fd74c7cc89

##### VISTA AL BOSQUE
#### tanyagu/vab/fix/confirmacion-reservacion-pagada-boton-pagar
- Validar que las bahías que se van a pagar no estén pagadas en otra reserva
- https://www.loom.com/share/5e847d778c48454aafb8477d88c42d83?sid=c803a4e6-87cc-4f32-a804-fdae30d33652

# [v2.10.9.18] - 29 de Abril de 2025

##### HOTFIX BLOGUI
#### blue/qa/blogui/v2.8.2.8
- se corrigió scroll al escribir en un articulo
- corrección de duplicación de iconos de header en móvil
-  https://www.loom.com/share/bfb06b1d72384b58a42b8712d47061f8?sid=18c3e455-128f-43b0-b9e8-be4102e3dc90

# [v2.10.9.17] - 29 de Abril de 2025

##### HOTFIX BLOGUI
#### blue/qa/blogui/v2.8.2.7
- Corrección en login al validar datos
- https://www.loom.com/share/0c3950af50fd49d792a6643d823c3b80?sid=e1921477-f277-4797-85e5-82d405441ad7

# [v2.10.9.16] - 28 de Abril de 2025

##### FUNDACION EN CUENTOS
#### sandra/master/cambios_ios
- Solución de arrastre del quiz las caras de la tristeza.
- Ajuste para la visibilidad del botón de enviar en todos los entregables en versión móvil.
- https://www.loom.com/share/571ff980974c41608ce89d9a8ce4c65e?sid=6da9b677-00eb-4165-9c91-9901e4065425

##### ZONA EPI
#### yahiral/zonaepi/paquetes-recibidos
- Se agrega opción de enviar paquetes a mantenimiento.
- Se configura el envió de correos cuando el paquete llega incompleto, cuando se recibe un paquete de mantenimiento y cuando el mantenimiento se finalizo.
- Se agrega vista para que los paquetes de mantenimiento se queden en recibidos y se de la opción de verificar que todos los equipos de la lista hayan llegado correctamente a Zona epi
- https://www.loom.com/share/ec46a51a811a4d02949d75c8b90aa298?sid=d186a649-cb6b-48f7-971d-da59af6add55

##### BLOGUI
#### blue/qa/blogui/v2.8.2.6
- Se agregó nuevamente el botón de cambiar tema.
- https://www.loom.com/share/81f95a37891941d08cda3dd1d89e8a92?sid=b3a2c59a-a4d1-4708-a0fe-0de10453d48f

# [v2.10.9.15] - 28 de Abril de 2025

##### BLOGUI
#### blue/qa/blogui/v2.8.2.5
- Ajustes en los bloguis que aparecen en el home cuando la sesión no está iniciada: corrección a la visualización del tiempo de lectura, y en el caso del like y guardado se muestra un mensaje indicando que no está la sesión iniciada.
- Ajuste en el espaciado de mensajes en login y registro.
- Ocultar la lupa de búsqueda y cuando se haga clic fuera de la barra se debe cerrar.
- Ocultar icono de notificaciones
- Correcciones de estilos en el menú lateral al seleccionar configuración.
- El pop-up de la vista de escritor, redirigir al perfil del usuario dando clic en foto, nombre o usuario.
- En vista de comunidad redirigir al perfil del usuario dando clic en foto, nombre o usuario.
- Mostrar mensaje “cargando…” cuando no se ha cargado por completo la página en las vistas de: mi perfil, comunidad y guardados.
- Validación al cargar datos en mi perfil y guardados.
- Ocultar el icono de anclar artículo.
- Corrección en tipo de fuente para  texto bajo imagen.
- Mensaje al copiar un enlace.
- Aumento tamaño de fuente al programar un blogui.
- https://www.loom.com/share/5641af0afc8e41c1bf22f3634d8f8a3e?sid=8ba580cc-f826-47ab-ad56-71a3a2ea06b4

# [v2.10.9.14] - 25 de Abril de 2025

##### SUPER SOYA
#### blue/qa/supersoya/v2.7.14.1
- Ajustar el formato de las cantidades para que se muestren con alineación a la derecha y en formato numérico adecuado
- Añadir la clave del proveedor en el buscador de las incidencias
- https://www.loom.com/share/6e71e6b1fa0a48a1b0b822ac61242bba?sid=b316b9e0-8b96-4049-bba8-8629c2a460cc

##### FUNDACION EN CUENTOS
#### sandra/master/merge
- Se agrega la funcionalidad de descargar entregables por cupon.
- Se corrige el bug del cupon al registrarse.
- Se estandariza el formulario con los estados.
- Se estandariza el formualrio con los generos.
- Se corrige el quizz de la cara de la tristesa.
- Se adapta para dispositivos moviles.
- Se corrigen las imagenes de todos los quizzes.
- Se arregla el botó de enviar en todos los quizzes.
- https://www.loom.com/share/792deb9d5eac4a909a39fe2a820641e9?sid=36583880-04f0-4782-895d-c09036310eb1

# [v2.10.9.13] - 24 de Abril de 2025

##### HOT FIX KUBOTIX
#### abraham/clevercloud/CCK-2081-hot-fix-ocultar-usuarios-registrados-y-guardar-usuario-creacion-administrador-permisos
- Se oculta el espacio de los usuarios registrados en el panel para evitar que los negocios tengan acceso a información de otros negocios (los correos electrónicos y los ID's de cada usuario).
- Se agrega el registro del usuario creación porque actualmente no tiene ningún funcionamiento y siempre sale "sys", por lo que no podemos saber qué usuario registró a otros usuarios y los agregó a una instancia. Con este fix, ahora podemos saber qué usuario registró usuarios nuevos y los puso en una instancia.
- https://www.loom.com/share/520cb14e4edc48c986cc6422eaefb403?sid=068fe537-7cda-4565-8321-05bb218c2438

# [v2.10.9.12] - 23 de Abril de 2025

##### BLOGUI
#### blue/qa/blogui/v2.8.1.5
- Cambiar los TyC y añadir los estándares de contenido de Blogui
- Rediseño de la sección de configuración: Como usuario de la plataforma, quiero acceder desde la sección de configuración a los Términos y Condiciones, así como a los Estándares de Contenido de Blogui en el apartado de Políticas, para que pueda informarme sobre las condiciones del servicio y asegurar que mi participación cumpla con las normas vigentes.
- Comentarios: Como usuario, quiero ver un resumen con la cantidad de respuestas que tiene un comentario, y poder desplegar el hilo completo al hacer clic, para decidir fácilmente si quiero leer toda la conversación sin saturar visualmente la sección de comentarios.
- Sustituir texto por “Añade un comentario…"
- Redirigir desde el botón de Seguidores en la vista de "Mi perfil" a la vista de Comunidad en la sección de "Seguidores"
- Fix en la tipografía al momento de escribir
- Fix en el botón para ocultar y mostrar imágenes
- Fix en la vista movil los botones de “borrador” y “programar” no se leen bien cambia el tono
- https://www.loom.com/share/7bf9179450e64615962084aed2602203?sid=faaf8062-7831-4221-8d56-8d3840ac1e62
- https://www.loom.com/share/7b2f09266013454d8bfa6824401eb153?sid=2850a731-27c4-44a6-ba18-81158f8a383d
- https://www.loom.com/share/95cfd3fa2db944aa8a3c72c6a80a7572?sid=b98255f1-0d21-4ac0-836a-ad2a9e31fb27

##### KYOUDAI ARQUITECTOS
#### redteam/kyoudai/confi-google-tag
- Se agrega el google tag en el index
- https://www.loom.com/share/8500e17cb27c4e3aa8a69e6a61f72f43?sid=a837bf76-3314-470a-ae47-ded2657cfacf

# [v2.10.9.11] - 22 de Abril de 2025

##### KUBOTIX
#### kubotix/qa/v2.8.8.1
- CCK-2033 [Iván y Eligio] Productos convertibles
- CCK-2027 [Jonathan] Notificación de existencias por el mínimo del umbral
- CCK-2061 [Jonathan y Juan] Notificación de existencias por encima del umbral
- https://www.loom.com/share/6ac0e90ee9934c889780dadcdb4c9e56?sid=fad95608-e5c8-447b-a5f6-68a44aaa540f

# [v2.10.9.10] - 21 de Abril de 2025

##### HOT FIX KUBOTIX
#### abraham/kubotix/hotfix-ocultar-categoria-archivada-egreso-y-ordenamiento-dinamico-estado-resultados
- Hot fixes para ocultar categoria archivada de egreso individual y ordenar dinámicamente las categorías del reporte de utilidades por una variable global
- Se contempla el archivado de una categoria de un egreso, si está archivada, entonces el egreso debe aparecer "Sin categoría" en lugar de mostrar la que esté archivada (en teoría se eliminó esa categoría entonces no debe existir en el sistema).
- Se implementa que ahora desde una variable global en BD se defina el ordenamiento del estado de resultados en excel y PDF del reporte de utilidades de contabilidad.
- https://www.loom.com/share/ef33636be48d44ffbf7aa71216cd6245

# [v2.10.9.9] - 17 de Abril de 2025

##### KUBOTIX
#### kubotix/qa/v2.8.7.2

- CCK-2047 [Zinedine] Agregar el componente de vuetify en los ingresos, egresos y cuando se pagan la cuentas no detalladas
- https://www.loom.com/share/5ccfde845dd94e9387dcfebdcbb2e42e?sid=c84dc23d-31dc-4774-affc-202a539aed2e
- CCK-2065 [Abraham] Fix: mostrar enviados y devueltos en el reporte de colocación de un cliente
- https://www.loom.com/share/f9af6337eed543a7b5b397365aba643a?sid=3a7e10a9-31a3-41ce-9b3f-49760aca70a7
- CCK-2058 [Dalia y Carlos] Datos extras en excel de ODV
- https://www.loom.com/share/de942a52fbc8429d84230e9ff969e26b
- CCK-2034 [Carlos y Dalia] Modificación de comentarios en ordenes de venta
- https://www.loom.com/share/5e25cbc34f2143a28c688ad4f7b3b45f
- CCK-2057 [Wendy y Oscar] Ajuste para ver fecha de recepción en el reporte de compras y rediseño de la vista
- https://www.loom.com/share/6568f9298eb0451190c8a03664129070?sid=00466aeb-6098-41e4-af96-0b3e2b50e9ee

##### FOOD FOR LIFE
#### ninfagu/ffl/sitio-formulario-contacto
- Se reemplazó el formulario de contacto de Monday por uno nuevo integrado al sitio, con redirección automática a la Thank You Page.
- Se agregó una nueva vista para el Aviso de Privacidad accesible desde un botón en el sitio.
- Se implementó una sección para visualizar los mensajes recibidos desde el formulario.
- Al enviar un mensaje, se descarga automáticamente un documento con la información capturada.
- https://www.loom.com/share/ce8b079ba05546f99818f08244501a93?sid=c329477d-ba78-47bd-9396-da8edc7e9f07

##### BLOGUI
#### blue/qa/blogui/v2.7.26.11
- Comentarios: Rediseño del pop up de comentarios. Cuando alguien haga clic en el ícono de comentarios, será llevado directamente a la vista individual del blogui, donde podrá leer y participar en la conversación de forma más cómoda y coherente con el resto del sitio.
- Comentarios: Como usuario, quiero poder responder directamente a un comentario dentro de un hilo, para mantener conversaciones organizadas y seguir fácilmente el contexto de cada respuesta.
- Comentarios: Como usuario, quiero que me muestre un mensaje en el que se me informe que necesito iniciar sesión para poder comentar un blogui
- Rediseño de los bloguis en formato de tarjeta en la sección de "Más bloguis”
- Fix las fotos en comunidad están desproporcionadas
- Fix like en la vista del perfil y el popup de la info del escritor
- https://www.loom.com/share/85502356efbc40d9ac5562c5c4fd53e6?sid=3ce5c04d-1037-4d90-a46a-7363cafecf8b
- https://www.loom.com/share/e4c77abeda964cb2a304a05ed8995f7f?sid=7fa9fe74-8767-413e-8118-6bbdc85476b3

# [v2.10.9.8] - 15 de Abril de 2025

##### HOT FIX VISTA AL BOSQUE
#### tanyagu/vab/hotfix/notificacion-unica
- Fix en el registro del duplicado de las notificaciones

# [v2.10.9.7] - 15 de Abril de 2025

##### COMPRAREACTIVOS
#### marcosda/comprareactivos/productos-restringidos

- Se eliminó un link redundante en el footer.
- Ahora se muestran todos los productos restringidos sin filtros.
- No se puede agregar al carrito un producto restringido sin iniciar sesión.
- Se agregó un mensaje de advertencia en el carrito al intentar comprar productos restringidos.
- https://www.loom.com/share/3e6c37c2c6054d2f90185f0178114ed0?sid=3faddb67-6933-418e-88e8-1b0670346402

##### FOOD FOR LIFE
#### omaris/ffl/reestructuracion-inscripcion-auto

- Se corrigió un error antiguo en la activación de clases por webinar.
- Ahora las clases se activan y desactivan correctamente por cada webinar individual.
- Se validó que los cursos duplicados no se cuenten dos veces al mostrar el total.
- Se garantiza que solo se muestran las clases del webinar en el que el usuario está registrado.
- https://www.loom.com/share/a7a13679a09747db8b4831948145b88c?sid=4382e7f5-8f37-450e-886a-edcb1e5e82de

# [v2.10.9.6] - 14 de Abril de 2025

##### DOMTECH
#### marcosda/domtech/optimizacion-historial-de-visitas
- Optimización general de la vista de historial de visitas
- La barra de búsqueda fue reubicada al subheader
- Se agregaron botones para “Buscar” y “Limpiar” en el buscador
- La cantidad de registros ahora se muestra en la parte inferior
- Se añadieron botones para navegar al principio o al final de la lista
- Mejora en la navegación entre páginas
- Ahora los registros más recientes aparecen primero
- Se añadió la columna “Folio” para identificar fácilmente a qué folio pertenece cada visita
- Se pueden realizar búsquedas por: Número de folio, Nombre del paseo, ID, Número de casa, Fecha de entrada o salida
- Mejora de rendimiento: antes se cargaban los 36,000 registros de golpe, ahora sólo se cargan los registros de la página actual gracias a la paginación
- Carga progresiva de imágenes por página, optimizando tiempos de respuesta
- Se mejoró la experiencia de búsqueda por velocidad y precisión
- Se añadió opción para limpiar el filtro del buscador
- Vista responsiva mejorada: la vista ahora se adapta correctamente a múltiples tamaños de pantalla, especialmente para teléfonos móviles
- https://www.loom.com/share/b6ede1964652427c9902becad2a83c5d?sid=683f584a-9511-4dfd-bbc1-eb77ece393b4

##### NUBIRA
#### tanyagu/nubira/ajuste-num-tabs
- Fix en la actualización del cantidad de postulante en cada etapa del proceso de reclutamiento
- https://www.loom.com/share/c65df604e4d34be69c2fd84f84be55a7?sid=d6d5fc6d-1af6-4400-8b62-f9d5802689bc

# [v2.10.9.5] - 08 de Abril de 2025

##### BLOGUI
#### blue/qa/blogui/v2.7.26.3
- Fix en el inicio de sesión con código
- Ajustes de color: El color de base para el sitio será gris
- Ajustes de color: Las tarjetas deben ser blancas
- Ajustes de color: Ocultar el ícono para cambiar el modo de claro a oscuro en todo el sitio, excepto en la vista de lectura y escritura
- Fix cambiar entre modo claro y oscuro en la vista de lectura
- Evitar que eso de sin descripción sea texto y que se pueda modificar
- Como lector, quiero poder darle like a un blogui en la vista de lectura
- Rediseño de los íconos de interacción en la vista de lectura
- https://www.loom.com/share/a2b35ed6562e4f3b8b3aa3502ea13f5e?sid=503335f2-e52d-4f54-81be-83e56fdc59a7
- https://www.loom.com/share/22c94f0c71044207b5f59ac593681ce4?sid=825576b7-fbf0-4183-baa8-f58041a3cf2f

# [v2.10.9.4] - 07 de Abril de 2025

##### FIX BLOGS
#### joseq/nodum/CCN-289-Ordenar-los-blogs-del-sitio-eldesastre
- Ordenamiento de blogs del sitio del desastre para que aparezcan primero los más recientes
- https://www.loom.com/share/ce092233c105475fa3f6930ca053d992?sid=9757360e-b1d8-4ad8-9b23-a4246c2bcdda

##### MK Design
#### maripa/mkdesign/cambio-imagen
- Se cambia la imagen de servicios sección: Instalaciones de cámaras circuitos cerrados
- https://www.loom.com/share/4fff2f3578ef4ff2af57741a8faefadd?sid=5114ce20-90e2-45ae-b1f9-60cf19744021

##### FIX EL DESASTRE / NADIE DISTRIBUYE
#### maxdela/Hot-FIx-Ortografía
- Se corrige la ortografía de los textos de ambos sitios.
- https://www.loom.com/share/b5c759dc87da4f46aabd1508a492a5b6?sid=1eec8dc2-adad-475c-adc3-6d0e5f23e8b8

##### BLOGUI
#### blue/qa/blogui/v2.7.25.14
- Cambiar el texto “Iniciar Sesión” por “Login” en el header
- Ocultar el botón de “Iniciar sesión” y “Regístrate” con Google
- Ajustes de las tarjetas en el feed: Las tarjetas no deben estar encimadas en la vista móvil. Las tarjetas deben tener animación al pasar el cursor sobre ellas
- Rediseño de los bloguis en formato de tarjetas en la vista de “Mi perfil”
- Rediseño de los bloguis en formato de tarjetas en la vista de otros escritores
- Rediseño de los bloguis que están en el perfil de los escritores, cuando el usuario no esta logueado
- Ajustes en el modal de configuración de los datos extra de un blogui: Quitar la opción de agregar su propia categoría. Quitar la elección de colores
- https://www.loom.com/share/484dafa97071469f8aa6d5291c3970c4?sid=b7cbf738-1e16-4bd9-ac64-e822892613ec

# [v2.10.9.3] - 02 de Abril de 2025

##### HOT FIX NODUM
#### Ramiro/nodum/CCN-291-hot-fix-ajustes-ordenes-venta
- CCN-291 Hot fix ajustes de precios al agregar productos en las órdenes de venta
- https://www.loom.com/share/4fb6ce4bd0c244adb2a151f4d3b63463?sid=1bcac129-65e3-4aa2-a9a2-696fea062d57

##### DOMTECH
#### marcosda/domtech/fix-fecha-de-salida
- Se corrgie la FECHA_SALIDA en la bd.
- https://www.loom.com/share/5ea6d8c5426a4f7b98b44075368112ec?sid=3da6ab9b-0e9d-4912-869c-6ff0cdc0c1d8

# [v2.10.9.2] - 02 de Abril de 2025

##### DOMTECH
#### marcosda/domtech/hot-fix-finalizar-visita-qr
- Se agrega la fecha de salida en la vista de finalizar con QR
https://www.loom.com/share/5ea6d8c5426a4f7b98b44075368112ec?sid=3da6ab9b-0e9d-4912-869c-6ff0cdc0c1d8

# [v2.10.9.1] - 02 de Abril de 2025

##### FOOD FOR LIFE
#### marcosda/ffl/alumnos-y-entregables
- Se crea un nuevo modulo de alumnos.
- Se mejora la vista de alumnos.
- Se potecnia el buscador de alumno pro nombre y apellido.
- Se agrega la columna de telefono y fecha de creacion.
- Se corrige el orden de las alumno.
- Se fusiona la vista de alumnos webinars y cursos en linea.
- Se añade un dropdown para cambiar de modo.
- Se mejora la tabla para que sea mas responsivo.
- Se cambian los icnos por menu de opciones.
- https://www.loom.com/share/2d34edb8a2f048898fc451203b023b48?sid=ca25fb20-4c2d-4588-b704-4a66d1817853

##### DOMTECH
#### ayuorusag/domtech/registro-visita
- Se ajusta al registrar una visita con la misma hora.
- Se ajusta la fecha para mostrar los segundos.
- https://www.loom.com/share/321810b7150a4004aad9fe029b71d970?sid=6365abb8-db6c-4917-9b32-2bde4392903e

# [v2.10.9.0] - 01 de Abril de 2025

##### COMPRAREACTIVOS (NODUM)
#### ayuorusag/nodum/nodum-ventas-pedidos
- Se corrigió un error para que el precio del producto se mostrara correctamente.
- El precio se toma del carrito y no del almacen.
- https://www.loom.com/share/d2784293ee6f46b29a985c9b24136438?sid=3c639fd5-f487-4274-b8a2-d2abb93f5698

##### FUNDACION EN CUENTOS
#### sandra/master/validacion-campos
- Al iniciar sesión puedes ver tu comtraseña (PC y Teléfono)
- Al recupera contraseña se añaden validaciones.
- Al recuperar contraseña se añade la opcion para ver la contraseña.
- Registro: Se agrega el nuevo campo opcional de "Alumno a cargo".
- Registro: Se agregan validaciones a la contraseña.
- Registro: Se agrega la opción para visualizar la contraseña.
- Registro: Se cambia el input de fecha por un calendario.
- Registro: Se cambia el input de genero por un select.
- https://www.loom.com/share/9a2123ac2feb4777a391740b362a9adb?sid=f638c778-6ab9-4d8e-b893-041e64c58adb

##### HOT FIX NODUM
#### Ramiro/nodum/hot-fix-ajustes-varios
- Se agregó validación cuando no existen imágenes, agrega la imagen available por defecto.
- Al visualizar un producto individual en el sitio, ahora se puede visualizar el laboratorio correctamente.
- Al visualizar la lista de producto en el sitio ahora aparece la descripción del producto.
- Ajuste en la carga masiva de existencias de producto.
- https://www.loom.com/share/5d0860e0d4914a48be97e59806fc375c?sid=dd245a13-27c5-4c8b-8170-f4565dbac888

# [v2.10.8.29] - 27 de Marzo de 2025

##### KUBOTIX HOTFIX
#### abraham/kubotix/hotfix/comentarios-en-reporte-compras
- Ahora en el reporte de compras se deberán descargar y ver los comentarios de cada orden
- https://www.loom.com/share/0ea6b2e4d85e41b2a46200af34efef91?sid=f5b1f192-3209-4158-8078-1fb4d2bd7071

##### FOOD FOR LIFE HOTFIX
#### marcosda/ffl/pixel-ambos-sitios
- Se añade el pixel en ambos sitios y se configura la primera API de conversion.
- https://www.loom.com/share/23d24abb784c4b3988381dc37ecd689a?sid=a0740b1f-c84d-4284-8f59-cc0c12717fc6

# [v2.10.8.28] - 27 de Marzo de 2025

##### Super soya
#### blue/qa/supersoya/v2.7.13.1
- Buscar por los ultimos 60 dias
- Agregar la columna de fecha de pago en lista de facturas
- Solucion al error el cual no se ingresaban los xml a la DB
- Solucion en la vista de ventas de tienda para visualizar las ventas de cada tienda
- Se agrego la opción de buscar proveedores por razón social
- En el apartado de interfaz pago a proveedores ya no salen los proveedores dados de baja
- https://www.loom.com/share/56192b39abdd4cdf98bf233a33bc463f
- https://www.loom.com/share/2b0765ac53ec441586fbe45c2143ff1c
- https://www.loom.com/share/352382427d3849a9934062abc134cbd8
- https://www.loom.com/share/d0d27ef52179407aa5bbfbe5156657dd
- https://www.loom.com/share/3f3fc21fa1c4435496a38fe2874719c7
- https://www.loom.com/share/845776bb39f7411d8efb726dad45bc41

##### SALVACON
#### maxdela/vindgroup/CCK-2048-Hot-Fix-Ocultar-Informacion-Panel
- CCK-1998 [Max] Hot fix Ocultar informacion en el panel del sitio
- https://www.loom.com/share/af74e5019acf4775a090877b4ed66801?sid=24ca3acb-f04b-43a3-adb6-fe40e4a286da

##### HOT FIX NODUM
#### Ramiro/nodum/CCN-288-hot-fix-agregar-clientes-decuentos
- CCN-288 Hot fix agregar al cliente el descuento en 0
- https://www.loom.com/share/aef5f51d7b2e4060b8aade6a6e70146b?sid=46146268-e6ab-42e4-9f0a-878bc9d82898

##### Food for life
#### marcosda/ffl/pixel-de-meta
- Se agrego script para el pixel de meta
- https://www.loom.com/share/19fab81cad1e435699d9bf84aaccb15f?sid=847ab06e-0163-4503-827f-81a25c500acb

# [v2.10.8.27] - 26 de Marzo de 2025

##### KUBOTIX
#### kubotix/qa/v2.8.5.1
- Historias:
- CCK-2040 [Carlos y Dalia] Agregar etiquetas al cargar los productos en las órdenes de venta y compras
- https://www.loom.com/share/a4453e2cb1aa4f2eb13dd37b3cd825c4?sid=a44ad3fb-7346-4c64-841a-8c3844c80130
- CCK-2052 [Abraham] Obtener comentarios en las ordenes de venta y compra que se exportan en excel de la orden de compra
- https://www.loom.com/share/5a070742b6404ad7a17edc9ced76e5ae?sid=2b2ae01d-2263-4795-906a-17012c787eea
- CCK-2031 [Quiroz] Replicar como se abren los clientes como se hace en proveedores
- https://www.loom.com/share/a67cd35d47624d8fa4c4daaf6f08c416?sid=d6fcf235-0cbe-49bc-a0df-4fc0bae05db8
- CCK-2013 [Zinedine] Un usuario con permiso para acceder a la información de finanzas (vista egresos) tiene la posibilidad de traer la lista de egresos que corresponden a un proveedor.
- https://www.loom.com/share/72a08ccd38a347ec9576fbc056136ef0?sid=438030f9-fbc7-450b-a17b-57cbbc447a40
- CCK-2029 [Sergio] Focus en barra de búsqueda automático después de agregar algo al carrito o terminar una venta
- https://www.loom.com/share/3907c8df39c040ea82350c9d2472f234?sid=e0bb8503-86d5-4f39-a4a0-2c64d501a81b
- CCK-2036 [Sergio y Diego] Cambiar columna C/U por el de Precio en el ticket del punto de venta
- https://www.loom.com/share/f3ef22740aa34ba18a28f03e7e8935df?sid=7aa9ff30-9b78-4ccd-9fbd-14247df85f4a

##### HOT FIX MEDICINAS ULTRA
#### abraham/medicinasultra/hotfix-cambio-imagenes-de-banners
- Cambio de imagenes de los banners publicitarios
- https://www.loom.com/share/f72bcca49f604deeb856664128d04555?sid=df8e19f7-69a9-4c7a-a157-13f5e555faf9

##### HOT FIX BLOGUI
#### blue/qa/blogui/v2.7.25.1
- Fix en el envío de valor nulo en el color de un blogui al momento de editar un artículo
- https://www.loom.com/share/268c6e9bd28b4a3693e82aea89c18601?sid=0076cca1-7a29-4985-ba70-e6c95831d310

##### NUBIRA
#### blue/qa/nubira/v2.7.2.5
- Cambiar el texto del status OnBoardig por On-Boarding
- Ajustes en los tabs de los status: Cambiar a una sola palabra, colocar un ícono de pregunta con un tooltip para los títulos que eran largos
- Colocar en los tabs de los status el número postulantes de cada status
- Poder ver desertores previamente aceptados
- https://www.loom.com/share/5ed87137825347e7b6d4c30427ffc174?sid=52a860c1-e281-49d1-b5b0-c2a12c7ede77

# [v2.10.8.26] - 25 de Marzo de 2025

##### COMPRA REACTIVOS
#### marcosda/comprareactivos/fix-imagenes-y-footer
- Se cambia el logo y se reemplaza por uno nuevo.
- Se cambia texto del footer, correo y dirección de la vista de contacto
- https://www.loom.com/share/e016807e5dfb4be3851f5fdfbd378c99?sid=d4304f90-c640-48f7-aae2-5e248d6e1af9

# [v2.10.8.25] - 25 de Marzo de 2025

##### HOT FIX FOOD FOR LIFE
#### marcosda/ffl/hot-fix-webinars-usuarios
- Se crea un servicio para traer los usarios.
- Se adapta el front para mostrar los datos.
- https://www.loom.com/share/2764fd2719a7416495f8667e19eb0fa8?sid=0cdb9653-7182-434a-8c4f-6ca8f50d3d78

##### FOOD FOR LIFE
#### marcosda/ffl/fix-adjuntar-evidencias
- Se modifica la actualización de créditos para actualizarse al momento de inscribirse a un webinar o curso
- Se agregan validaciones al realizar una entrega en cursos en línea
- Se agrega la opción de ver entregas anteriores en cursos en línea
- https://www.loom.com/share/8e19ccc478904f96887025ef3190364b?sid=7fb9bbc1-d325-4d12-8d67-5befa7bd5192

# [v2.10.8.24] - 25 de Marzo de 2025

##### HOT FIX VISTA AL BOSQUE
#### sergioal/VaB/Fix-Check-in
- Fix en el doble registro del check-in
- https://www.loom.com/share/939a3c13502b448f9201f018c6f13f62?sid=904fc59e-b68d-4f66-8733-969173b6e83c

# [v2.10.8.23] - 25 de Marzo de 2025

##### HOT FIX VISTA AL BOSQUE
#### tanyagu/vab/hotfix-checkin
- Fix en el doble registro del check-in
- https://www.loom.com/share/939a3c13502b448f9201f018c6f13f62?sid=904fc59e-b68d-4f66-8733-969173b6e83c

##### HOT FIX NODUM
#### Ramiro/nodum/CCN-287-hot-fix-agregar-rol-usuario-existente
- CCN-287 Hot fix ajustes para agregar un rol a un usuario existente
- https://www.loom.com/share/1a00b595a3c24023980020c5e4ccfa5c?sid=693c849c-c172-48ae-bb52-f243b94ed4e0

# [v2.10.8.22] - 25 de Marzo de 2025

##### VISTA AL BOSQUE
#### sergioal/VaB/Historial-reservaciones
- Como administrador, quiero acceder al historial de reservaciones para consultar tanto las reservaciones futuras como las pasadas. Además, deseo contar con opciones de búsqueda por fecha y zona, para facilitar la gestión y el seguimiento de las reservaciones.
- https://www.loom.com/share/7b97f3114eb242a2bcb734163532e38d?sid=f96d575e-cd4b-4f3a-8dd4-f6aa51967959

##### BLOGUI
#### tanyagu/blogui/correcciones
- Fix color de fondo de los temas claro y oscuro en la vista de editar artículo
- https://www.loom.com/share/5d8a2cb6cc2147c589cad72f53ef3568?sid=af08effc-6271-4e12-b697-9de66cdf394d

# [v2.10.8.21] - 24 de Marzo de 2025

##### BLOGUI
#### blue/qa/blogui/v2.7.24.9
- Ajustes en la sección de Biblioteca
- Como usuario, quiero un menú sencillo que me permita cambiar de sección en el feed entre Siguiendo, Para ti y Explorar.
- Como usuario, al seleccionar la opción Explorar del nuevo menú, deseo ver botones con las categorías disponibles y, al elegir una, visualizar los bloguis pertenecientes a esa categoría para descubrir contenido de mi interés.
- Como usuario, quiero visualizar los bloguis en el feed en un formato de tarjetas.
- Como usuario, deseo visualizar el historial de los bloguis que no he terminado de leer en la parte lateral derecha, en la vista de escritorio
- Fix en la visualización del historial de bloguis que no se han terminado de leer
- Como escritor, quiero asignar un color a mi blogui para personalizar su apariencia y hacerlo más atractivo visualmente.
- Como lector, quiero visualizar el color de mi blogui tanto en la tarjeta como en la vista individual del blogui
- https://www.loom.com/share/c209cbcec31e4b0ca4b54cd3f7135908?sid=4892fb9d-99c9-464c-8b3e-6d6b8e5b177a

# [v2.10.8.20] - 24 de Marzo de 2025

##### HOT FIX NODUM
#### Ramiro/nodum/CCN-285-ajustes-varios-buscador-productos
- CCN-285 Ajustes varios nodum.
- https://www.loom.com/share/0474aa2866a942b0b2f53e78bddf30a7?sid=e0197aee-3a04-46b5-bba1-f0abf7dfeceb

# [v2.10.8.19] - 24 de Marzo de 2025

##### CLEVER CLOUD
#### polo/clevercloud/dropdown-ayuda-tutoriales
- Ejecutar queries: https://bitbucket.org/codeartmx/workspace/snippets/g7ranB
- Ajustes visuales en topnav
- Ajsutes visuales en leftnav
- Botón dropdown de video tutoriales para cada vista en el topnav
- https://www.loom.com/share/5d1551d07887460ba7408fb0280f4bfb
- https://www.loom.com/share/74d72b631686446dae0d84444dcb8fef

##### FUNDACION EN CUENTOS
#### marcosda/encuentos/correciones-y-entregables
- Descarga de documentos de historial de entregables por docente en formato ZIP (comprimido)
- Agregar la descarga de las respuestas de los quizzes con la librería pdf make.
- Sustitución de imágenes en ciertos módulos y quiz (dadas en el documento que nos compartio Kaori) 
- Sustitución y corrección de textos (dados en el documento que nos compartio Kaori) 
- Se corrige al volver a hacer una mision se actualiza la fecha de entrega por la mas reciente.
- Se agrega la funcionalidad de no permitir subir archivos con extension html.
- https://www.loom.com/share/d1569c989a2c420392fd63e1ef2049ed?sid=6b7532c6-8780-451c-bf26-e2c341d38fbd

###NODUM/MEDICINAS ULTRA - HOTFIX
### abraham/medicinasultra/hotfix-ajuste-cambio-imagen-principal-inicio
- Se cambia la imagen de inicio
- Se realiza ajuste para que solo se realice el proceso de actualización de precios de clientes si y solo si, existen clientes con esa lista asignada
- Se hacen ajustes en API para que al modificar una lista de precios, los cambios surtan efecto en los precios que tiene disponibles un cliente
- Se hacen ajustes en API para que al crear un cliente o actualizar su lista de precios, se actualicen sus precios de la lista asociada.
- https://www.loom.com/share/33f5011c87a34e7381b45b24e2307634?sid=ed610d4d-80d1-44ec-a981-1a926dd678dd

# [v2.10.8.18] - 20 de Marzo de 2025

##### BLOGUI
#### blue/qa/blogui/v2.7.24.5
- Fix en la visualización de los estilos en los elementos de la pantalla de login en dispositivos móviles (iPhone).
- Fix Acceso bloqueado de la solicitud para el inicio de sesión con google
- Ocultar el menú lateral izquierdo cuando el usuario no ha iniciado sesión.
- Mantener el header de color negro tanto en el tema claro como obscuro, en todas las vistas del sitio cuando el usuario no está logueado el header de color negro en el tema claro al visualizar la lectura de un blogui y el perfil de otros escritores cuando el usuario no está logueado.
- Fix los botones de "registrate" e "inicia sesión"
- Fix botones de edición de texto no funcionan
- https://www.loom.com/share/fa18f37bfa56495fb9024082ccc4e104?sid=7464e27c-e46d-4918-b1d6-b8ea6250bc9f
- https://www.loom.com/share/a26f0fcd6f5c439bb5300238255a390b?sid=dcebdd13-9dd5-4f2d-aef3-d3570feddb4f

# [v2.10.8.17] - 19 de Marzo de 2025

##### HOT FIX KUBOTIX
#### Ramiro/kubotix/CCK-2046-hot-fix-descuentos-ordenes-compra
- CCK-2046 Hot fix Ajustes descuento en las órdenes de venta
- https://www.loom.com/share/192b3db0ce4f48a6b6492d401eb90b8f?sid=6e9f8eeb-e7ae-419b-b4e9-537dd6def141

##### FOOD FOR LIFE
#### marcosda/ffl/ajuste-imagen-banner
- Add new slider image and update banner backgrounds in comida-sana and courses modules
- https://www.loom.com/share/9e592339430e4bee9d160e63232f7c31?sid=65805f8c-f8ba-4fa0-8d11-9da6a73b11f5

##### ZONA EPI
#### marcosda/enel/fix-de-instancia-en-parque
- Se agrega el ID_INSTANCIA y ARCHIVADO = 0 a todas las conusultas donde se llama a la tabla TBL_CUSTOM_ZONAEPI_PARQUE
- https://www.loom.com/share/b8547ce6bc5f4208809d319292d0402a?sid=f1e8b256-f296-4674-9eac-bb8aedc06f60

# [v2.10.8.16] - 18 de Marzo de 2025

##### DOMTECH
#### marcosda/domtech/nueva-vista-agregar-domicilios
- Se añade la COMUNA "ARCHIVADO" oara filtrar los registros.
- Se añade la posibilidad de agregar un nuevo PASEO si es que no esta en la lista de paseos.
- Se agrega la nueva vista para dar de alta un domicilio
- https://www.loom.com/share/177a44ad3be34519bf212bdbdcd0cccd?sid=55b53c6f-c0e4-42f0-8266-905641d1d54e

##### LE CONSULTORIA
#### marcosda/leconsultoria/fix-ajuste-acta-constitutiva
- Se mejora la api en lineamientos, seguridad.
- La api nos trae un nuevo campo de ACTIVOS para saber cuales campos estan activos o no.
- Se mejora al guardar un nuevo campo, se agrega un campo de ACTIVO para saber si esta activo o no.
- Dependiendo de los campos activos, se podra visualizar en la pagina web.
- https://www.loom.com/share/9d32b674c5964d04b293d33b37ae375a?sid=8d2fec91-3718-43f2-83c5-1d7d613f2004

##### HOT FIX KUBOTIX
#### Ramiro/kubotix/CCK-2044-hot-fix-colocación-productos-proveedor
- CCK-2044 Hot fix colocación de productos del proveedor
- https://www.loom.com/share/cc7f862cfbd94247b0226048e1ce633c?sid=c433cecf-d938-4524-b849-17429965b2fe

# [v2.10.8.15] - 14 de Marzo de 2025

##### HOT FIX  FUNDACIÓN ENCUENTOS
#### redteam/encuentos/testing-14032025
- Modificación del dropzone para dejar visible el botón de enviar sin importar la cantidad de documentos adjuntos
- Cambio de iconos en versión móvil
- https://www.loom.com/share/7296919db2ab412ab04ff321c039129e?sid=df341f96-f6ae-44e9-9199-90225cb317b6

##### HOT FIX  KUBOTIX
#### abraham/kubotix/hotfix-ordenar-categorias-alfabeticamente-y-colorcar-proveedor-cuentas-por-pagar
- Ordenar categorías de ingresos y egresos de forma alfabética
- En la lista de cuentas por pagar, ahora ya sale el nombre del proveedor si no existe su Razón Social
- https://www.loom.com/share/345d8118391f42bd8b484d6cbf3bf07f?sid=8ca156b7-d3ff-4080-bb61-dc8f7f7db916

# [v2.10.8.14] - 13 de Marzo de 2025

##### FIX KUBOTIX
#### abraham/kubotix/hotfix-fuente-negritas
- Se colocan en negritas todas las letras del ticket de venta en el punto de venta
- https://www.loom.com/share/6f16bd9b8be544e69d1e80706c52abad?sid=a863049a-2b9f-4a45-9935-acf32f24ad1a

# [v2.10.8.13] - 12 de Marzo de 2025

##### KUBOTIX
#### carloses/kubotix/CCK-2024-quitar-productos-cero-reporte-venta-compra
- CCK-2018: [Dalia y Carlos] Agregar columnas extras al descargable en excel de una orden de compra
- CCK-2014: [Dalia, Carlos] Quitar los productos enviados en 0 en los reportes de las órdenes de compra y venta
- https://www.loom.com/share/21535243d2a743f1a1384a47bd89fb6a?sid=a4575759-ca80-4dc4-b2dd-5e706c4c72f9
- https://www.loom.com/share/0db974c91946428397d359c44b1a1566?sid=2409eadf-6693-48e0-a165-41ee5945471f

##### HOT FIX VISTA AL BOSQUE
#### tanyagu/vab/hotfix-17-marzo
- Permitir reservación para el día 17 de Marzo
- https://www.loom.com/share/99cd63c651d54a56a0cc80e6a13ecf5b?sid=829ff6e7-fe9e-4224-80fa-e6d589e05f26

# [v2.10.8.12] - 12 de Marzo de 2025

##### NODUM | Medicinas Ultra
#### eligioel/nodum/CCN-284-Cambio-de-textos-en-contacto-de-pagina-Medicina-Ultra
-CCN-284 [Eligio] Cambio de textos en contacto de pagina de medicinas ultra y archivos dinámicos en sitio
- https://www.loom.com/share/a1a9f872805a49a1be6283babe5f83bd?sid=69e82487-ff55-4e68-8a8e-d84a3adddba7

##### BLOGUI
#### blue/qa/blogui/v2.7.23.2
- Fix en la vista del perfil de un escritor cuando no se tiene iniciada la sesión
- Fix en la visualización de los estilos en los elementos de la pantalla de login en dispositivos móviles
- https://www.loom.com/share/af5910d9e1ce46ceaac047040151539c?sid=3f5bef4b-15ba-42e2-94fc-819192b43404
- https://www.loom.com/share/8f086fd1209342308cba273d81513bdc?sid=63cdea7f-9d61-40e6-a934-d291d84bd43e

##### COMPRAREACTIVOS.MX
#### laurapa/comsoti/responsivo-vistas
- Ajuste de vista resposivo para pago-exitoso.
- Ajuste de vista resposivo para pago-fallido.
- Ajuste de vista resposivo para pago-pendiente.
- https://www.loom.com/share/89eaa9c2b9d143cb89fb776f6ebd3f87?sid=cebb5329-a461-4566-859b-07e59f240ce0

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.7.3
- Como usuario, quiero asegurarme de que el correo con la confirmación de mi reserva, solo me llegue una vez para evitar duplicados y recibir la información de manera clara y ordenada
- Registro único de los TyC aceptados de un reserva
- https://www.loom.com/share/854d408036c44743b52bee2c4807d931?sid=4fde1f32-aae7-4ee6-bc8e-8f0e6df6cd85

# [v2.10.8.11] - 11 de Marzo de 2025

##### HOT FIX VINDGROUP
#### Ramiro/vindgroup/CCK-2038-hot-fix-reparaciones-encargados-sitio
- CCK-2038 Hot fix mostrar las reparaciones de palas a los encargados en el sitio
- https://www.loom.com/share/fb7934a010cd499c9ff8233b65c15a83?sid=fa824f46-4df3-4356-921f-6dbddbc7a3fa

# [v2.10.8.10] - 11 de Marzo de 2025

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.7.1

- Ajustes en la vista de registro: Las validaciones deben ser de color rojo
- Corrección en la visualización del texto de los horarios de reservación, ya que se muestra cortado
- Ajustes en el paso 2 del proceso de reserva: La validación de la categoría dejarla en 4 segundos
- Ajustes visuales en el Resumen de compra del paso 2 y 3: Quitar espacios muertos. Subir el tamaño de letra. Cambiar el formato de fecha a DD/MM/AAAA
- Quitar el costo extra por piso del sitio web: Resumen de compra y la tabla del Paso 3
- Ajustes en los Subtítulos: En Términos y Condiciones, eliminar el subtítulo "TyC" para evitar redundancia. En Políticas, eliminar el subtítulo "Políticas" para mantener un diseño más limpio.
- Cambiar el año que se muestra en el footer a 2025
- https://www.loom.com/share/b3a4d9dd6d6b49a788c8a5525fb57247?sid=5ac21a08-40d9-40c5-b466-010c3a79c563

# [v2.10.8.9] - 10 de Marzo de 2025

##### MK DESIGN GROUP
#### marcosda/designgroup/ajustes-de-textos

- Cambio de orden de telefono y whatsapp.
- Ajustes de iconos que no se veian.
- El boton de "contacto" ahora te redirege a la pestaña.
- Ajustes de codigo para mantener el orden.
- https://www.loom.com/share/c4cf723e3ac84e41a27b9e59747246e3?sid=70bf8a8f-fc86-42ca-bd95-ed609e4290dc

# [v2.10.8.8] - 7 de Marzo de 2025

##### BUZZ
#### Sergio/Buzz/Fix-color-en-la-DB
- Se elimina el error en el cual al editar un perfil sin seleccionar un color el dato del color se guardaba como vacío.
- Se agrega una implementación para que en  la vista de tarjeta se ponga el color Azul por defecto si el color del usuario se encuentra vació en la DB.
- https://www.loom.com/share/717db679b6fd49e290b8a582500aa170

##### HOT FIX KUBOTIX
#### Ramiro/kubotix/CCK-2032-fix-ventas-sin-caja
- CCK-2032 Hot fix validación para no permitir realizar ventas sin una caja abierta
- https://www.loom.com/share/92d2f4fbeffc435c9b5d7575d0fdb50f?sid=fcb23b8e-3855-4fea-bf8f-a877d4121a18

##### KUBOTIX
#### abraham/kubotix/CCK-2014-correccion-de-implementacion
- CCK-2014 Producto comercial e insumo
- https://www.loom.com/share/203511f54d964643b8b1490b9b7a2964?sid=4c396edd-b3b7-4e07-913c-1bd56674439b

# [v2.10.8.7] - 7 de Marzo de 2025

##### HOT FIX VISTA AL BOSQUE
#### Sergio/Vab/Fix-reservas-panel
- Fix en la visualización de las reservas creadas desde el panel
- https://www.loom.com/share/4406b5b770bd45e290d842e8293f0516?sid=306a5eb1-8788-487e-a22a-438847a0a20b

##### HOT FIX COMPRAREACTIVOS.MX
#### laurapa/comsoti/ajustes-vistas

- Se ajusta el diseño responsivo del pedido,
- Se ajusta el boton de opciones al inicio para telefonos.
- https://www.loom.com/share/83ad15965512403daf1201a9cb25c473?sid=056e90ee-4796-4bd3-85da-1dea775bfb99

##### HOT FIX ZONAEPI
#### yahiral/zonaepi/hotfix-branch
- Nueva implementacion de enviar a mantenimiento.
- https://www.loom.com/share/489b60e894c84cde933ba01e85e884dd?sid=5340c550-3b29-4d42-b07f-405dde3fd1ac

# [v2.10.8.6] - 7 de Marzo de 2025

##### FUNDACION ENCUENTOS
#### marcosda/encuentos/encuesta-iconos-modulo1

- Se añade los iconos personalizados en los distinto modulos.
- Se corrige el modulo 1, para que mantenga el orden.
- Se agrega la encuesta de satisfaccion antes de obtener el certificado.
- https://www.loom.com/share/a30d85ab9d314dbda64bf825516b5c82?sid=f0505128-9a6d-4a6f-9a84-e91d672065a9

# [v2.10.8.5] - 6 de Marzo de 2025

##### FOOD FOR LIFE
#### redteam/ffl/recuperar-contrasena

- Se mejora la vista de los usarios de webinars.
- Cambio de botones, buscador y "opciones".
- Se agrega la funcion para restablecer contraseña y notificar por email.
- Se añade la opcion para "editar" contraseña y notificar por email.
- Se añade la opcion para ver contraseña en el login del sitio.
- Al recuperar la contraseña se valida que sea fuerte.
- Tambien se añade la opcion para ver la contraseña.
- https://www.loom.com/share/0a642c4665ff4fa4a15731a1cfd27107?sid=c5a90fd6-596d-4554-b406-48937486cb5f

##### EDITORIAL DABAR
#### luzaguilar/dabar/kanban-pedios-vista-v2

- Se agregan las nuevas vista de pedidos.
- Se agrega la API de dabar.
- Las vistas tienen el diseño kanban.
- Se puede marcar como listo los pedidos.
- https://www.loom.com/share/1c1430170d7e4bbbad1257505714e42f?sid=789ebc67-8bbf-4a38-8b57-7fb34dd2b1ec

# [v2.10.8.4] - 5 de Marzo de 2025

##### NODUM
#### Ramiro/nodum/CCN-283-qa-ajustes-medicinas-ultra
- CCN-283 Paquete de despliegue ajustes de medicinas ultra
- https://www.loom.com/share/225beb5ed2ea48ab89caae67fbcf4cca?sid=d37a3416-be35-4cca-8129-b1ad446ec34a

##### BLOGUI
#### blue/qa/blogui/v2.7.22.3
- Rediseño el pop up de la info de un escritor (agregarle las tarjetas)
- Fix en la vista “Cambiar contraseña”. Se debe indicar claramente los requisitos a cumplir para establecer una nueva y realizar las validaciones pertinentes. Además, deseo contar con un botón en forma de ojo para visualizar la contraseña antes de confirmarla. Esta vista deberá mantener la coherencia visual con las pantallas de login y registro para una experiencia fluida e intuitiva.
- Ajuste en el progreso de lectura: Quitar el texto "Progreso de lectura" y Cuanto la página no detecte movimiento desaparezca el progreso, y cuando detecte movimiento vuelta a aparecer
- https://www.loom.com/share/e61defd0c46f4d50bd7f74f7e2c2c3cc?sid=b5d21524-5eb3-43f5-9fd9-1dfbef82d566

# [v2.10.8.3] - 4 de Marzo de 2025

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.6.4
- Fix de los estilos de los botones del header en la vista de Reglamento cuando el usuario está logueado
- Aumentar el tamaño de la letra del reglamento
- Cambiar la enumeración del reglamento por viñetas
- Como usuario, quiero visualizar el número de WhatsApp en la vista "Contáctanos" y en el footer, de modo que pueda acceder fácilmente al chat directo con un solo clic para resolver mis dudas o solicitar información
- Quitar el envío del correo de Check-out
- Añadir el envío adicional de los correos del Check-in a Jess
- https://www.loom.com/share/216e6567a7814a2a8af50cf63818d499?sid=9f66f06a-2620-447e-b217-00e05e15678e

# [v2.10.8.2] - 4 de Marzo de 2025

##### BLOGUI
#### blue/qa/blogui/v2.7.21.9
- Fix en la visualización del cuerpo de un blogui al acceder desde una URL compartida en redes sociales en un dispositivo móvil.
- Compresor de imágenes
- https://www.loom.com/share/275e298a8e0f4d939bf3f6f7e68a0235?sid=9f334c21-0c8b-4307-9550-023ec40cfd1a

##### HOT FIX BUZZ
#### danneg/buzz/fix/edid-profile
- Fix en el guardado de los datos de la vista "General" del Sitio Web
- https://www.loom.com/share/52c7d36d28294b4c96e27c6c44f15206?sid=3a172d28-49a4-4e4a-a1a8-eb3e4b40b353

# [v2.10.8.1] - 3 de Marzo de 2025

##### MKDESIGN
#### marcosda/mkdesign/sitio-completo-funcionando
- Creación del sitio de mk design (vista de inicio, nosotros, servicios y contacto)
- https://www.loom.com/share/9a9c5ac3ad424a4b96160e1319f6c33e?sid=621e4e43-d26c-4eaf-8e65-262b5ee7c482

##### HOT FIX FOOD FOR LIFE
#### marcosda/ffl/ajuste-cursos-inscripcion-automatica
- Se realizo ajuste para poder activar y desactivar los cursos en linea deseados y desactivarlos
- https://www.loom.com/share/ff304be39dcf49afb99e4e8c8c6a97c8?sid=65519a87-f199-46fb-934e-ef4fdd74adc5

##### Compra reactivos
#### marcosda/comprareactivos/costos-de-envio
- Se agrego el costo de envío por estado
- https://www.loom.com/share/ef64da16560b461ca8c4174062ad9432?sid=21b7abd0-69bf-4fad-9382-d8117f8eaef1

# [v2.10.8.0] - 3 de Marzo de 2025

##### CLEVER CLOUD WEBINARS
#### polo/clevercloud/ajustes-a-landing-webinar
- Ajustes de texto en página de webinar de estrategias digitales


# [v2.10.7.12] - 28 de Febrero de 2025

##### HOT FIX VISTA AL BOSQUE
#### Sergio/Vab/Fix-Bahias-Check-In
- Se agregó el bloqueo de bahías de las bahías que tienen registrado un check-in
- https://www.loom.com/share/0148e8413154491ab480f43b869a81fe?sid=7ac60041-974c-4ff8-ab3f-7484499ff2a3

# [v2.10.7.11] - 27 de Febrero de 2025

##### NODUM
#### Ramiro/nodum/CCN-251-qa-ecommerce-eldesastre-nadie-distribuye-master-v2
- CCN-279 Paquete de despliegue ecommerce eldesastre - nadie distribuye
- https://www.loom.com/share/ea4ba64dd9974c62bdcf8cc6f0e0d840?sid=b0d7e2ea-870b-4de8-938f-6923de2a87cc

##### CLEVER CLOUD WEBSITE
#### polo/clevercloud/website-webinar-cambio-fecha
- Se cambió la fecha y hora del Webinar de Estrategias Digitales

##### MEDICINAS ULTRA
#### abraham/fixes/ajuste-contactos-ultra-tamanio-logo
- Se ajusta la landing page de medicinas ultra temporal de "estamos trabajando" para que ahora tenga visible un correo electrónico y un link con el número de teléfono, adicionalmente se ajusta la altura del logo
- https://www.loom.com/share/cf2a584dbfb84735b8e67bbed620fac2?sid=2b7b0b4b-d9a1-4279-bb71-77ac51190b97

# [v2.10.7.10] - 26 de Febrero de 2025

##### BLOGUI
#### tanyagu/blogui/ocultar-notificaciones
- Ocultar momentáneamente la notificación de los bloguis que no se han terminado de leer
- https://www.loom.com/share/e93a4de443d6463d9b19b160636cf93f?sid=bd1045b2-8df2-42dd-b858-3ff665911e7c

##### Food for life
#### omaral/ffl/grabacion-zoom-vista-movil
- Visualización de grabaciones en la vista móvil
- https://www.loom.com/share/6d7c645225264a5585dbed7496cd3d8a?sid=fda217bf-34dd-4d1a-98c2-8eb86ebb19c5 (edited) 

##### Comprareactivos.mx
#### readteam/comprareactivos/correciones-y-carga-de-imagenes
- Se añade la columna opcional de imagenes al momento de hacer la carga masiva de productos.
- Se modifica el front para mostrar las imagenes del servido o usar la ruta completa o la imagen por defecto.
- Se realizan ajustes en cambio de nombre de "Comsoti" por "Comprareactivos.mx".
- Se corrige la mision y vision ademas de que se resume y se alinea a la izquierda.
- Se repara el PDF al solicitar una cotizacion para mostrar los datos de proveedor.
- Se repara el PDF de la orden de venta para mostrar los datos de proveedor.
- https://www.loom.com/share/cc2fef4f59a349fb826ae8b70734da6b?sid=519a9f95-9b66-47da-ad4f-d1366f6d3240

# [v2.10.7.9] - 25 de Febrero de 2025

##### KUBOTIX/NODUM/MEDICINAS ULTRA
#### abraham/fixes/fixes-y-ajustes-generales
- Se renombra el archivo de la landing page temporal de ultra de sitio en mantenimiento para que ahora sea index.php, además se agrega un correo electrónico y teléfono que han solicitado.
- Para Hotel NL y Casa Pani, se ha implementado un reordenamiento para que hasta el final aparezcan los egresos de categoría "COMISIONES".
- Para medicinas ultra / nodum: Se ha implementado que ahora el buscador ya no traiga todos los productos de la lista y que ordene hasta el inicio los productos con la mejor coincidencia de búsqueda por nombre
- En Kubotix, módulo de finanzas: se ha arreglado el problema que no permitía ver la información de resumen de egresos al cargar la vista por primera vez (en el reporte de utilidades)
- Se ajusta la longitud de la descripción para que no amontonen los productos unos con otros en la vista de tienda
- Video: https://www.loom.com/share/4fcced86818044788e6b14b131ad02af?sid=354a74a5-6b95-4d15-b892-74d1c7cff9f3

##### KUBOTIX
#### carloses/kubotix/CCK-2016-agregar-columna-existencias-en-reporte-de-compras
- CCK-2016: [Carlos y Dalia] Agregar nueva columna de existencias en el reporte de compras
- https://www.loom.com/share/32ba8f7e293745b9abee0b6f87a53c7f?sid=bec25af8-4af3-451a-8be4-fd17487e2352

##### NUBIRA
#### blue/qa/nubira/v2.7.1.4
- Entrar a una vacante directamente con la URL
- Buscador por nombre, teléfono o correo
- Cambiar los nombres de las columnas a una sola palabra: FECHA, CANAL, ROL
- Cambiar el campo “Experiencia” duplicado por "Escolaridad"
- Ver “Status” y “Universidad” en vista individual
- Cambiar el color de las etiquetas de las etapas del proceso para darle más visibilidad
- https://www.loom.com/share/4c52de756fa54a2e94e2e4432361a3a6?sid=f96337e6-cdc4-4f42-9cc2-a26addf67f28

##### DOMTECH
#### ayuorusag-domtech/fix-fotos
- Validar que se tomen 2 fotos antes de registrar una visita
- Cambiar el orden del script para que se ejecute antes el de registro y se evite lentitud
- https://www.loom.com/share/19758504062a4d0bb037339941d4d605?sid=aa8431c6-a959-47e1-9836-7379594cfff6

##### LECONSULTORIA
#### yahiral/leconsultoria/fix-agregar-clientes
- Solución del error al agregar un nuevo cliente
- Agregar validación para que no se repitan correos con alerta descrita para el entendimiento del cliente
- https://www.loom.com/share/c430d6a665d744a69dd477d4868ed9a1?sid=b4a25d6a-8ebe-4557-8927-5f2e87bda576

# [v2.10.7.8] - 22 de Febrero de 2025

##### HOT FIX VISTA AL BOSQUE
#### tanyagu/vab/hotfix-horario-salida
- Fix en la selección de más de una hora
- https://www.loom.com/share/9ef5b6a17d6f40c8b16048b194f49f8d?sid=a38ecf95-0e2d-459c-9f3b-c32a5146948b


# [v2.10.7.7] - 21 de Febrero de 2025

##### BLOGUI
#### blue/qa/blogui/v2.7.21.7
- Darle funcionalidad al botón de compartir artículo
- Un usuario podrá compartir el link de su Blogui por Whatsapp, Facebook, Twitter, LinkedIn, etc. El link compartido se debe mostrar con imagen de Blogui, Título, Resumen y URL
- Implementar notificación de la cantidad de bloguis que no ha terminado de leer y mostrar sugerencia el blogui más antiguo para que continúe leyendo
- Rediseño de la visualización de los bloguis en la sección de Biblioteca (cambiarlo por tarjetas)
- Rediseño de los bloguis que no se terminaron de leer (cambiarlo por tarjetas)
- Un usuario podrá Registrarse e Iniciar sesión con su cuenta de Google
- Cuestionario inicial para Usuarios Nuevos
- https://www.loom.com/share/fe9f2d22b3554e11be678ba843bcf350?sid=4290a1b4-a9ca-492a-b63c-8afb5bf4e355
- https://www.loom.com/share/381d035cedcf4cb9add189e1daee558c?sid=a28c022e-2bbf-435b-a36b-c8595d1ad577

---

# [v2.10.7.6] - 21 de Febrero de 2025

##### Varios websites
#### polo/websites/tag-de-seguimiento-matomo
- Se agrega el tag de seguimiento de visitas a varios sitios:
- Blogui, Comsoti, Cosical, Fundacion en Cuentos, Food For Life, Krow, Medicinas Ultra, Trece inmobiliaria, Trece inversiones y Nadie Distribuye (editado) 

##### HOT FIX KUBOTIX
#### Ramiro/kubotix/CCK-2015-ajuste-facturacion-logos
- CCK-2015 Ajustes de facturación problemas con el logo.
- https://www.loom.com/share/3d3dae2f6343429f8aa2b25b6dd5fbaf?sid=e1d7d2b1-45f2-46ce-b217-c39209ea925b

##### NODUM
#### sandraka/nodum/CCN-276-landing-page-medicinas-ultra
- CCN-276 Landing page de estamos trabajando para el sitio de medicinas ultra
- https://www.loom.com/share/b31a96611c594f66b2a3833fac4eae05?sid=87f9f344-f7a3-42a8-886d-7a22e65a9293

##### HOT FIX VISTA AL BOSQUE
#### blue/qa/vab/v2.7.6.1
- Ajuste en la configuración de los precios para minigolf
- Cambio en el nombre de Driving zone por Bahías
- https://www.loom.com/share/f95712685b164274ab19f1e5f7bc1598?sid=f902d0f8-a304-4815-b872-3fda6bbb99a7

##### FOOD 4 LIFE
#### redteam/testing/20022005
- Ordenamiento de clases en el sitio web.
- Insertar video de zoom en el panel y visualizar en el sitio.
- Mejora de la vista de grabaciones en el panel.
https://www.loom.com/share/e7768b8c35d6453cbc6cb4dc891533a8?sid=0aae840f-56a5-4a72-a9fa-291af04c46c0

##### Supersoya
#### blue/qa/supersoya/v2.7.12.1
- Se corrige el error de tiempo de carga en la pagina.
- Se agrega la funcionalidad de obtener el reporte de ventas según la tienda seleccionada.
- Se muestra el funcionamiento del modulo de Carga de factura.
- https://www.loom.com/share/b75ba38e3d474ab191a426dd18f5d854
- https://www.loom.com/share/73846730642b4641a90ff28cb5cc7ab3

--

# [v2.10.7.5] - 20 de Febrero de 2025

##### Fundacion encuentos
#### redteam/testing/19022025
- Se correge la vista movil de los quizzes.
- Se mejora el boton de clases y modulos.
- Se pone el campo de "APELLIDOS" obligatorio.
- Se agrega la vista "Usuarios baja" donde iran los alumnos dado de baja.
- https://www.loom.com/share/d6cd818cd2174e7bbb3b612b2d79c2d5?sid=e56c82db-a033-4479-a6d7-e76ff3cef309

# [v2.10.7.4] - 14 de Febrero de 2025

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.5.1
- El usuario podrá ver las validaciones para el registro de un nuevo usuario de forma menos invasiva
- El usuario podrá consultar el reglamento en el header y footer
- https://www.loom.com/share/2dcc44bc4db64edfab4782806135b953?sid=2acdf154-2d18-4ea9-80b7-f96c76c60037
- https://www.loom.com/share/28a5c1db23334978b3f6029210ebf400?sid=d905434d-ab1a-4fb6-8b3f-09076929eed4

##### HOT FIX KUBOTIX
#### abraham/kubotix/hot-fix-ordenar-estado-resultados-contabilidad-por-categorias-hotelnl
- Se agrega un order by en el estado de resultados en PDF para que se ordenen las categorias primaras por un orden espeçifico, por ahora es directo en código para Hotel NL.
- Se agrega un order by en el estado de resultados en EXCEL para que se ordenen las categorias primaras por un orden espeçifico, por ahora es directo en código para Hotel NL.
- https://www.loom.com/share/6583686f0850446cbbbb4501e7334bb5?sid=693afa55-35ec-493c-982f-57477fe52af8

##### HOT FIX KUBOTIX
#### Ramiro/kubotix/CCK-2012-ajustes-duplicidad-producto
- CCK-2012 Ajustes de duplicidad de producto en inventario.
- https://www.loom.com/share/b0685e7aaea6433a83e27c36c63522a8?sid=206ac00e-87d4-4c02-a3d7-cd2be1dc4663

##### FIX CLEVER CLOUD
#### polo/clevercloud/ajustes-en-inicio-de-sesion-backend
- Dejará de salir el mensaje que decía que debes esperar un minuto para volver a iniciar sesión
- Se comienza a registrar el ID_INSTACIA dentro de una SESIÓN al hacer login en el panel (esto no se hacía)

----

# [v2.10.7.3] - 13 de Febrero de 2025

##### Food for life
#### marcosda/ffl/ordenamientos-de-clases
- Ordenamiento de clases por fecha ascendente
- https://www.loom.com/share/c02a2b62e1ad4ae3bf8176def40ebdab?sid=85a71adb-2173-4ba5-9260-b94c9c28e77b

##### Comsoti
#### redteam/comsoti/testing-11022025
- Se cambian las "cookies" por "local storage"
- Se corregi la vista mobil del carrito y checkout
- Se añade la funcionalidad al formulario de contacto
- Se mejor el diseño del formulario para solicitar usuario
- Se corrige el error de descargar permiso de cofepris
- Se añaden una imagen por defecto cuando no se encutra la del producto
- https://www.loom.com/share/cce952a5868a47a985dd5218e7fe6dca?sid=8f8590fd-8c66-40cb-b91a-1e5b3146ffe2

##### LE CONSULTORIA
#### redteam/comsoti/testing-11022025
- Se corrige el funcionamiento del boton de GENERAR PDF combinado
- https://www.loom.com/share/feed0da7278f4495ae1ed0fd12e3c571?sid=6af0d683-2869-48d1-9ec5-e56c661e52ad

----

# [v2.10.7.2] - 13 de Febrero de 2025

##### NODUM
#### nodum/qa/v2.8.3.1
- CCN-266 Paquete de despliegue nodum/qa/v2.8.3.1
- https://www.loom.com/share/41888e3b66464e3097ce0478f526d197?sid=45c641b2-8859-4ac8-835d-80174b8d81bc

##### BLOGUI
#### blue/qa/blogui/v2.7.20.3
- Darle funcionalidad al ícono de comentarios
- Un usuario escritor, al momento de publicar un nuevo Blogui, debe llenar unas casillas con información adicional: ¿Es apto para menores de edad?,  ¿Se redactó generado o asistido por IA?, ¿Qué categoría es tu Blogui? (abre un select).
- Mostrar sugerencia de categorías para los Bloguis al momento de crear uno
- Cambio del grosor de las líneas divisores del menú y título
- https://www.loom.com/share/999f366b75714665acbd2b755faf310f?sid=401d4cc7-e756-48e1-ab1b-23957499cf93

##### VISTA AL BOSQUE
#### tanyagu/vab/correcion-formato-horas
- Cambiar el formato de la hora a HH:MM
- https://www.loom.com/share/fb27b36e6e714c219cfab81c97f39a28?sid=ecb50631-4830-44a8-9a04-560621cf65d0

-----

# [v2.10.7.1] - 12 de Febrero de 2025

##### HOTFIX KUBOTIX
#### abraham/kubotix/CCk-2008-tamanio-ticket-dinamico-punto-de-venta
- CCK-2007 [Abraham] Hot fix: Flujo corto y largo de cobro en punto de venta
- CCK-2008 [Abraham] Tamaño de ticket dinámico
- https://www.loom.com/share/92d75ca94262454bb08075fd7cc0033d?sid=ccc2f784-7b12-41e2-8109-5a8fd7675da9

##### KUBOTIX
### kubotix/qa/v2.8.3.1

- CCK-1992 Funcionalidad para mostrar las características adicionales de un producto en la vista de productos
- CCK-1999 Agregar filtro de proveedores en el reporte de ventas
- CCK-1986 Potenciar buscador de productos en inventario para encontrar detalles de sus características
- CCK-1966 Funcionalidad para exportar una orden de venta a excel basada en la funcionalidad de Nodum
- Video: https://www.loom.com/share/a21c9c90aeb94abeaf1e2e38890f9553?sid=caa759e4-205b-4f6e-99d7-68b9aee23330

# [v2.10.6.2] - 8 de Febrero de 2025

##### Food for life
#### esmeralda/ffl/solucion-fixes
- Modificación del orden de fechas
- Solución del desbordamiento al seleccionar una clase con un scroll
- https://www.loom.com/share/4970c7abd6244d0585879557e7db09a3?sid=ce5e9040-c476-4064-9c24-38b4f5e19c18

# [v2.10.6.1] - 5 de Febrero de 2025

##### SITIO COMSOTI
#### marcosda/comsoti/eliminar-h5-medicamentos
- Cambio de variable $_cookie por $_session
- Corrección de h5 (eliminación de la palabra medicamento)
- Corrección del header Comsoti -> comprareactivos.mx
- Corrección del año del footer 2024 -> 2025
- https://www.loom.com/share/954966da69df484f872d7569ca54fd1e?sid=ced708a8-ef60-476e-8406-03a252f69f4a

##### NUBIRA
#### tanyagu/nubira/obtencion-nombre-universidad
- Poder ver Universidad de cada aplicación
- Poder ver “¿Cómo te enteraste?” de cada aplicación
- Ver el “Rol” de interés para cada aplicación
- https://www.loom.com/share/4454f157e1a34761908164d638dffffe?sid=76f45986-59b3-4db5-8e27-231d4904d8b3

##### VISTA AL BOSQUE
#### tanyagu/vab/validaciones-lunes
- Regresar las validaciones de los días lunes
- https://www.loom.com/share/df618009b90549b0b4de15557ce3f29d?sid=6393cc49-d50b-4af1-9541-a7e9a0d55aab


# [v2.7.9.0] - 30 de Enero de 2025

##### HOTFIX BUZZ
#### tanyagu/buzz/fix-guardado-redes-sociales
- Edición de las redes sociales en la tarjeta de presentación
- https://www.loom.com/share/d29d1e462d7f413b96faaacc31ee09bc?sid=1fe1f518-52e5-4295-9857-cff7c9bec073

##### SITIO COMSOTI
#### redteam/testing/300120252
- Branding del sitio
- Solicitar un usuario desde el sitio y aceptarlo o rechazarlo  en el panel
- Crear cotizaciones con y sin iniciar sesión
- https://www.loom.com/share/566feb7c15dd4e79bdcf482dce02ad19?sid=9fe7434d-66ba-4de3-9dd8-a82a7f0f1048

# [v2.7.8.15.2] - 28 de Enero de 2025

##### HOTFIX VISTA AL BOSQUE
#### tanyagu/vab/hotfix-horarios-atencion
- Fix en la visualización del letrero del horario especial en el Home
- Quitar momentáneamente las validaciones del día lunes
- https://www.loom.com/share/4af117210fec4a95b60cc807df7787eb?sid=ef3dddfb-8fc1-4742-9ed5-3eb9af96d20b


# [v2.7.8.15.1] - 28 de Enero de 2025

##### HOTFIX KUBOTIX
#### abraham/kubotix/CCK-2000-hotfix-inventario-entrada-mercancia-precio-costo-referencia
- Al dar entrada directa en el inventario, se requiere tomar el costo y precio de referencia si no existe el precio y costo de almacén
- https://www.loom.com/share/d2a5a6ac0286478f9aaa635d05ebbf9a?sid=1fa87fb8-98a5-464f-b9b1-a591e7f839a1

# [v2.7.8.15] - 27 de Enero de 2025

##### FOOD FOR LIFE
#### redteam/ffl/testing-27012025
- Fix: Ajuste para obtener la misma cantidad de créditos obtenidos tanto en el sitio público como en el panel de clever.
- https://www.loom.com/share/d4afd497b2bc44ed9079d0b41094ae81

##### KUBOTIX
#### Ramiro/kubotix/CCK-1994-supervicion-correcciones-integración-contabilidad
- CCK-1994 Supervisión, correcciones e integración Hotel nuevo león.
- https://www.loom.com/share/e13e42fc333f40fa8acca040ccd6f92f?sid=2aab2c98-f0be-4758-becf-6763173e2842

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.4.13
- Ajustar espaciado demasiado grande en la vista movil entre: "Elige la zona" y las imágenes
- Ajustar espaciado demasiado grande en la vista movil entre: El botón de continuar del primer paso y el footer
- El boton de continuar se cambia de posición (centrado) en el primer paso del proceso de reserva
- Procedimiento para: Usuario completamente nuevo (en automático se debe iniciar la sesión después del registro)
- Procedimiento para: Usuario registrado sin contraseña (en automático se debe iniciar la sesión después del registro)
- Procedimiento para: Usuario registrado con contraseña
- Mantener la sesión abierta cuando se haya logueado el usuario
- Agregar el proceso para recuperar la contraseña en caso de que no la recuerde
- Elaborar sección "Mi perfil"
- Actualizar todos los datos del cliente, excepto el nombre
- Que el usuario acepte los términos y condiciones y políticas después de actualizar los datos
- https://www.loom.com/share/e13c0354e685475190b8c75d8d924471?sid=7a7e64dd-82ce-472a-b503-8bdec33d6d8e

##### AJUSTE SALVACON
#### Ramiro/vindgroup/CCK-1998-eliminar-marca-agua-reparaciones
- CCK-1998 Ajuste eliminar marca de agua en los reportes de reparaciones.
- https://www.loom.com/share/8779c7fb8beb4345967eae4ddcba6725?sid=14398d34-8b36-4301-99a7-a774e58215ea



# [v2.7.8.14] - 23 de Enero de 2025

##### FOOD FOR LIFE
#### redteam/ffl/testing-23012025
- Fix: Selector de clases en la pestaña de tareas para la vista de fecha de webinar.
- https://www.loom.com/share/9505d4ea516845fb81d82936beea6301

##### NUBIRA
#### gerardoT/NUBIRA/agregar-las-seis-etapas-al-proceso-de-seleccion
- Poder tener todos los status para saber en qué parte del proceso va cada chico
- https://www.loom.com/share/de8c4d29cd154110bd19b3951df3a59e?sid=e07cd401-d5ca-434f-9d57-47c63649f754

# [v2.7.8.13] - 22 de Enero de 2025

##### FUNDACIÓN CUENTOS
#### redteam/ecuentos/testing-22012025
- Fix: Se soluciona la funcionalidad de los dropzones.
- https://www.loom.com/share/776b901026094bc6acf020eec6f040f0

##### APPDEL
#### mari/appdel/numwhatsapp
- Cambio del número de whatsapp del botón flotante
- https://www.loom.com/share/94d1e6e1e2154dd99aab3836b29bb7b7?sid=ccfed0f2-acc6-4cd4-bd22-8a928a0ef11f

# [v2.7.8.12] - 22 de Enero de 2025

##### FUNDACIÓN CUENTOS
#### redteam/ecuentos/testing-20012025
- Se agrega la funcionalidad al quizz 1-4 para dispositivos móviles en resolución tablet.
- Se agrega la funcionalidad al quizz 5-1 para dispositivos móviles en resolución tablet.
- Fix a la barra lateral donde se desglosan los módulos y clases del curso.
- https://www.loom.com/share/8b90172ccc9d4edea754cfa800ca33d5

##### LE CONSULTORIA
#### redteam/leconsultoria/testing-21012025
- Carga y visualización de los organigramas 1.3 y 1.3.1 tanto en panel como en sitio público.
- Formato faltante 2.1 con campos dinámicos tanto en panel como en sitio público.
- https://www.loom.com/share/8d5fd3dd08af4c71bf5ffacecd621092

# [v2.7.8.11] - 20 de Enero de 2025

##### HOT FIX - KUBOTIX
#### abraham/kubotix/CCK-1988-hot-fix-egresos-categorizados
- Se toma en cuenta el campo archivadp de la categorización de egresos
- Se muestra en pantalla el egreso no archivado
- Ahora el egreso se puede categorizar y recategorizar correctamente, tanto normal, como de una cuenta por pagar
- https://www.loom.com/share/36918ef9c92b459e983308eb0aa36b09?sid=4edea029-16a8-4759-9c5e-9f8ad06348ff7

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.4.4
- Cambiar de posición la caja de checkbox a la izquierda.
- Añadir Aceptar Políticas de privacidad en el proceso de reserva
- Quitar el botón de "Cancelar Compra"
- https://www.loom.com/share/0aa2ab162c454607bfe086bbc6f13f2f?sid=183c5d85-5e0c-4d0e-90ea-bf2bf7018a39

# [v2.7.8.10] - 17 de Enero de 2025

##### DOMTECH
#### redteam/domtech/testing-17012025
- Se agrega el campo de Folio a la tabla de visitas registradas para fácil acceso a terminación.
- Se agrega un botón a la vista de Finalizar Visita para que no haya problema con los tiempos de espera.
- https://www.loom.com/share/d0b41fa6002d446687951354e44051b9

##### LECONSULTORIA
#### redteam/leconsultoria/testing-17012025
- Se crean las actas constitutivas 1.1 y 1.1.1 tanto en panel y sitio web y se muestran acorde al acta seleccionada para el proyecto.
- Se agregan los campos dinámicos a las actas para poder visualizar la información cargada.
- Se habilita la función para poder responder las actas tanto en panel como en sitio web.
- https://www.loom.com/share/912e00c9f2c94593aa50128c05625256

##### FOOD FOR LIFE
#### redteam/ffl/testing-17012025
- Ajustes a la vista de 'Eventos', se agreag un carrusel de videos de youtube sobre ediciones previas del curso.
- https://www.loom.com/share/e37322f4d4d54317a2b4a240fe79e51d


# [v2.7.8.9] - 17 de Enero de 2025

##### FUNDACIÓN CUENTOS
#### redteam/ecuentos/testing-16012025
- En caso de que una actividad sea rechazada, el alumno visualizará un indicador desde el sitio web para detectar que clase se encuentra rechazada.
- https://www.loom.com/share/3e12f222045e492cb55f87d98281137f

##### FOOD FOR LIFE
#### redteam/ffl/testing-16012025
- Nuevo formulario de contacto creado por clever para después de que se envie se descargue el programa completo del curso.
- Ajustes a los textos relacionados con Comida Sana + Vida Sana
- Se incluye video testimonio en la landing page de Comida Sana + Vida Sana
- https://www.loom.com/share/d29a8308d1814a3f821500a0cd17f0ff

##### BLOGUI
#### leonardolo/blogui/cambio-codigo-verificacion
- Cambio de la longitud del código de verificación para iniciar sesión sin contraseña, por 6 números del 0 al 9
- https://www.loom.com/share/b37ea16ed56547519e80e9dccd7e3c2a?sid=cb98fd77-b0ac-4b3e-87dd-883a1c5415c9

# [v2.7.8.8] - 16 de Enero de 2025

##### LE CONSULTORIA
#### redteam/leconsultoria/testing-16012025
- Formato 3.2 con campos dinámicos en panel de clever y sitio web.
- Formato 3.2 multifuncional con campos dinámicos en panel de clever y sitio web.
- Formato 5.4 con campos dinámicos en panel de clever y sitio web.
- Formato 6.1.1 multifuncional con campos dinámicos en panel de clever y sitio web.
- Formato 11.2 con campos dinámicos en panel de clever y sitio web.

##### NODUM HOT FIX
#### abraham/nodum/CCN-259-fixes-generales-operativos
- CCN-259 Hot fixes: reparar registro del usuario público automático de cada cliente, ID de cliente que no se reconoce en sitio público, caso del agente por default que no se guarda y reparación de datos anteriores a la generación automática de cada cliente.
- https://www.loom.com/share/1ee5585a0f9049d29e12443887da353d?sid=639af4aa-f4b9-4232-92a0-427ea5688464

# [v2.7.8.7] - 15 de Enero de 2025

##### LE CONSULTORIA
#### redteam/leconsultoria/testing-15012025
- Formato 10.1 con campos dinámicos en panel de clever y sitio web.

# [v2.7.8.6] - 14 de Enero de 2025

##### NODUM
#### nodum/qa/v2.8.1.1
- CCN-230 Solución de bugs y acordeón desplegable en sitio con requerimientos
- CCN-231 Actualizador de existencias masivo
- CCN-232 Potenciar buscador de medicinas ultra
- CNN-233 Exportar archivo excel de produtos con precios
- https://www.loom.com/share/905a28a79749466cae84412094413f2c?sid=746e15c8-c219-4688-b0c0-b5933423e0ae

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.4.2
- Añadir un checkbox para aceptar los términos y condiciones, antes de proceder a pagar
- https://www.loom.com/share/a0ee9a3294a04c14bdaa48e02dcfba2c?sid=b6e6a8cb-1562-4334-96ac-2fc48f358ff6

# [v2.7.8.5] - 09 de Enero de 2025

##### FOOD FOR LIFE SITIO WEB
#### alberto/ffl/cambio-nombre-proyecto-sitio
- Ajuste en la redirección de blog.
- Cambio en el banner de la vista de comida sana vida sana.
- Renombre a la carpeta donde se almacena la nueva versión del sitio.

##### VISTA AL BOSQUE
#### tanyagu/vab/cambio-maximo-jugadores
- Cambiar el máximo de jugadores a 3 para las bahías de Driving Zone en el sitio web y el panel
- https://www.loom.com/share/7d6a550d5c2741dcb1f769bb6f43207a?sid=68ff82f6-e4ee-46de-860d-c10bb5455399

# [v2.7.8.4] - 09 de Enero de 2025

##### FOOD FOR LIFE SITIO WEB
#### redteam/ffl/testing-10012025
- Nueva versión del sitio web de Food For Life
- Desarrollo de las vistas de Inicio, Nosotros, Diplomados, Eventos, Para Empresas, CSVS, Blog y Contacto

# [v2.7.8.3] - 09 de Enero de 2025

##### FUNDACIÓN CUENTOS
#### alberto/ecuentos/nuevo-status-rechazado
- Poder rechazar una entrega desde el panel de clever.
- Visualizar el status rechazado en la vista de entregas por alumno.
- Dejar de visualizar las entregas rechazadas en el buzón de entregas.
- No poder hacer comentarios o aprobar una entrega previamente rechazada hasta que existan cambios.
- Envio de correo al alumno en caso de que una actividad haya sido rechazada.
- Regresar status a pendiente una vez que el alumno realice correciones a la entrega.
- Envio de correo a Admin avisando que la entrega rechazada tiene nuevas correciones.
- https://www.loom.com/share/777f1f5ce8354362beb7465e221779e3?sid=a454437f-9264-4cb9-97b3-3095a07e0da9

# [v2.7.8.2] - 08 de Enero de 2025

##### LE CONSULTORIA
#### redteam/leconsultoria/testing-08012024
- Formato 5.4.1 con campos dinámicos en panel y en sitio web.
- Formato 8.1.1 con campos dinámicos tanto en panel como en sitio web.
- Fomato 8.1.2 con campos dinámicos en panel y en sitio web.
- Formato 12.1.1 con campos dinámicos en panle y en sitio web.
- Formato 13.1 con campos dinámicos en panel y en sitio web.
- Ajustes visuales y de funcionalidad a los formatos 5.4, 7.1, 4.1.1 y  6.1.2
- https://www.loom.com/share/251591c099604898803a9873702d8f8c

# [v2.7.8.1] - 08 de Enero de 2025

##### BLOGUI
#### blue/qa/blogui/v2.7.18.2
- Fix botones de la vista de escritura se sobreponen al texto
- https://www.loom.com/share/8291f6ccf496435daf60c1b41c0d570d?sid=29b45ee2-3dc0-4817-a56b-93f5eb7c6ea9

# [v2.7.8.0] - 07 de Enero de 2025

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.3.4
- Fix salto de día no laboral 
- Fix días no laborales registrados en las validaciones
- Fix en el nombre de la bahía se ve diferente en el resumen de compra que en el primer paso de la compra
- Ajuste en la visualización de los horarios de atención en el popup y en el footer
- Fix en el mapa de las bahías
- https://www.loom.com/share/e579bab7604e464a9b0d13ac2f0d2d6b?sid=52cd2518-a07e-433a-99cc-e2022d8e4883
- https://www.loom.com/share/87ac88813b72445db5eb82221802b671?sid=b43fd5c4-13a3-4daa-afe1-5a445cafbda8

# [v2.7.7.9] - 23 de Diciembre de 2024

##### Fundación Cuentos
#### redteam/ecuentos/sprint-27
- Reporte de progreso individual por alumno desde los módulos de Entregas y de Supervisor.
- Reporte de progreso grupal para todos los alumnos del curso y para los asignados a un supervisor.
- Ajustes visuales a la versión Tablet del Sitio.
- https://www.loom.com/share/f3b2695f1f44481eb86721d82b1bd0d0
- https://www.loom.com/share/cec454c8158146f89cde76b5d2fdd6dc

##### LE CONSULTORIA
#### redteam/leconsultoria/testing-22122024
- Formato 4.1.1: Función y visualización en panel de clever como en sitio web.
- Formato 5.4: Función y visualización en panel de clever como en sitio web.
- Formato 5.4.2: Función y visualización en panel de clever como en sitio web.
- Formato 5.4.3: Función y visualización en panel de clever como en sitio web.
- Formato 6.1.2: Función y visualización en panel de clever como en sitio web.
- Formato 7.1: Función y visualización en panel de clever como en sitio web.
- Formato 8.1: Función y visualización en panel de clever como en sitio web.
- https://www.loom.com/share/1ecad138d6a847f2b9e0aaa73096f36c

# [v2.7.7.8] - 20 de Diciembre de 2024

##### SUPER SOYA
#### ferflor/supersoya/fix-promociones
- Fix Registros duplicados
- Fix en el registro de producto gratis y porcentaje de descuento
- Fix visualización de una promoción sin datos
- https://www.loom.com/share/09fec989ed6d459489054b7aa5c6c314?sid=a58d1d63-8616-4c1c-9e3f-55ee9683e67f

##### KUBOTIX FIX
#### Ramiro/kubotix/CCK-1975-hot-fix-punto-venta
- CCK-1975 HOT FIX Ajuste en el punto de ventas
- https://www.loom.com/share/522e84fd56c3454fbea03aa8238e6ebb?sid=abbd36dc-b276-4926-b28a-a7b24f93b106

# [v2.7.7.7] - 18 de Diciembre de 2024

##### BLOGUI
#### blue/qa/blogui/v2.7.17.9
- Fix botón de guardar y dar like de los bloguis del perfil de otros escritores
- Librería para hacer un justificado como tipo libro
- Cuando se crea un borrador debe redireccionar a la sección de borradores
- Implementar un modal para visualizar la lista completa de los seguidrores y seguidos
- Ajustes en la visualización del scroll del los modales
- Recuperar la posición del bookmark en la lectura
- Cambiar la imagen de la sección de configuración
- Redireccionar al blogui correspondiente después de loguearse en lugar del Home
- https://www.loom.com/share/826de0769f99407795e18729ed394e24?sid=510679f1-cb8e-499b-b1fa-699a07233e04

##### SUPER SOYA
#### blue/qa/supersoya/v2.7.11.2
- Vista para configurar una promoción
- Vista con el registro de todas las promociones y descuentos
- Filtrado de las promociones por status y nombre
- Edición y eliminación de las promociones en la lista de promociones y descuentos
- https://www.loom.com/share/ca42cd02fda1491f955729b4afa24846?sid=dcc10332-fe92-4d66-b303-21259dda506e

##### NODUM
#### nodum/qa/v2.7.24.1
- CCN-218 Bloquear contenido en todo el sitio de medicinas ultra
- CCN-222 Conectar formulario de contacto con mailjet y recuperación de rama
- CCN-223 Poder asignarle a un cliente un vendedor (agente de venta) único para todos sus pedidos.
- CCN-228 Despliegue de paquete de nodum/qa/v2.7.24.1 en: TESTING, QA, PROD
- https://www.loom.com/share/77b2050df50f40f8864e767289b58f02?sid=de7ba8f8-5d3d-4dbc-84ae-e94ac759e53f

# [v2.7.7.6] - 18 de Diciembre de 2024

##### KUBOTIX
#### brayando/kubotix/CCK-1961-agregar-columna-extras-vista-reporte-de-compras
- CCK-1961 Agregar columna extras a la vista reporte de compras
- https://www.loom.com/share/94297bba78a443d99265446995fd2670?sid=dd3d3cbb-caa7-48c6-aaab-127f60821a22

##### KUBOTIX
#### Ramiro/kubotix/CCK-1964-integracion-cancelar-reimpresion-ticket-venta
- CCK-1941 Agregar funcionalidad para cancelar un ticket
- CCK-1945 Agregar la funcionalidad para la reimpresión del ticket
- CCK-1964 Supervisión reparación e integración para la cancelación de una venta y reimpresión del ticket de venta
- https://www.loom.com/share/bc764f713d584753a420572ea31345be?sid=317632c2-b64e-4fb1-a8a8-0cde8f6a38e1

# [v2.7.7.5] - 16 de Diciembre de 2024

##### FUNDACIÓN CUENTOS
#### redteam/ecuentos/testing-16122024
- Fix: Paginación de la vista de Alumnos y de buzón de Entregas.
- Fix: Poder volver a entregar una tarea que incluya entrega de documentos.
- https://www.loom.com/share/7043ac57cbc54896bff5ba58bd5a747f

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.2.4
- Mejorar la visibilidad de la enumeración de las bahías y marcar con un color las bahías reservadas de rojo clarito, de verde las bahías disponibles y de azul la bahía que sea clickea, desapareciendo el picker de bahía (cuidar el diseño responsivo)
- Filtrado de reservaciones realizadas en línea y en el range
- Filtrado de reservaciones por método de pago
- https://www.loom.com/share/992891e4b24c4e38939139a6ed35d32c?sid=8995ecca-b1d4-4452-86d5-f874a48e4406

# [v2.7.7.4] - 11 de Diciembre de 2024

##### BLOGUI
#### josuemo/blogui/Fix-fuentes-crear-editar-blogui
- Corrección del tamaño de la letra del texto de una imágen
- Corrección de la letra en vista de editar artículo
- https://www.loom.com/share/3546d4dea0ad45ea916670b9a0b5a17f?sid=78c54eaf-3a32-417e-8e23-365c39278a78

# [v2.7.7.3] - 10 de Diciembre de 2024

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.2.3
- Implementar un método de pago por cortesías
- Fix solicitud de categoría para que muestre el precio
- https://www.loom.com/share/b3b9343658404f569ce1fd164589fc0b?sid=4102e5c2-f87f-4ab6-9506-75ef7fc20fba

##### Fundación Cuentos
#### alberto/ecuentos/fix-respuestas-vacias-sin-sentido
- Se agrega una revisión a todas las respuestas del alumno para impedir que solo se envien espacios, puntos o comas.
- https://www.loom.com/share/ae617dfff69a4b83b703aebef6f88ed5

##### Food For Life
#### alberto/ffl/fix-creditos-cursos-en-linea
- Se resuelve el problema que impedia que toda la información de un curso en línea se pintara en la vista de curso individual.
- https://www.loom.com/share/cf74d0ac29284c5d85d70f86e66e9539
##### Food For Life
#### alberto/ffl/fix-creditos-cursos-en-linea
- Se resuelve el problema que impedia que toda la información de un curso en línea se pintara en la vista de curso individual.
- https://www.loom.com/share/cf74d0ac29284c5d85d70f86e66e9539

##### BLOGUI
#### blue/qa/blogui/v2.7.16.14
- Sustituir el video con marca de agua en el Inicio
- Inicio de sesión sin contraseña, con un código enviado por correo
- Cambio del id del template para el envío del correo para la recuperación de la contraseña
- Fix bookmark
- Fix programar
- Fix scroll al momento de escribir en la vista de escritura
- Fix en la herramienta del cambio de tipo de letra en la vista de escritura
- Fix Interlineado a veces manda muy abajo y a veces muy arriba en la vista de escritura
- Fix al momento de escribir un blogui guardado, no deja seguir escribiendo
- Sección de configuración: Mostrar las políticas de privacidad
- Sección de comunidad: En lugar de colocar los bloguis se colocará los perfiles de los usuarios mostrando: Foto de perfil, nombre de usuario, descripción y la opción de seguirlo
- Añadir la herramienta de escritura en la vista de lectura
- https://www.loom.com/share/a684c7993a2d400fb3b4cd9395119659?sid=56dbdf9f-b681-4bc8-ba27-accd28ed1dca

# [v2.7.7.2] - 09 de Diciembre de 2024

##### Fundación Cuentos
#### redteam/ecuentos/testing-09122024
- Descarga directa del documento sin abrir una nueva pestaña.
- Se oculta el segmento del reel pendiente en el quizz 2-5 ¿Qué puede representar tu nombre?
- Registro correcto de progreso al utilizar los botones de atras y siguiente.
- Highlight a primera clase cuando se ingresa al curso.

# [v2.7.7.1] - 05 de Diciembre de 2024

##### Food For Life
#### alberto/ffl/fixes-reportados-05102024
- Fix: Poder archivar clases de una fecha de webinar.
- Fix: Obtención de las clases de un curso en línea en caso de que no exista progreso en el curso.
- Fix: Inscripción correcta a todos los cursos en línea adjuntos a un webinar.
- Servicio para verificar que todos los usuarios cuenten con los cursos en línea correspondientes a la promoción del webinar al que se inscribieron.

##### VISTA AL BOSQUE
#### tanyagu/vab/cambio-domain
- Cambio en domain_to_track a vistaalbosque.com

# [v2.7.7.0] - 05 de Diciembre de 2024

##### Appdel Landing Page
#### redteam/appdel/landing-page-inuvika
- Se desarrolla la landing page de Appdel para ofrecer el servicio de Inuvika.
- https://www.loom.com/share/5f10c8de8fc54e7bbcb38ba70489ca02?from_recorder=1&focus_title=1

# [v2.7.6.9] - 04 de Diciembre de 2024

##### NODUM
#### Ramiro/nodum/CCN-227-servicio-mercado-pago
- CCN-227 Obtener los servicios de mercado pago

##### KUBOTIX
#### antram/kubotix/CCK-1953-Fix-Ajuste-en-Carga-Masiva-de-Ventas-externas-descartar-cuando-el-monto-es-0
- CCK-1953 Fix Ajuste en Carga Masiva de Ventas externas descartar cuando el monto y cantidad es 0
- https://www.loom.com/share/6b7672c415134032b6511f784141d3cd?sid=2381d5c6-d782-4670-9e26-719583f65b9a

##### Fundación Cuentos
#### redteam/encuentos/testing-04122024
- Se ajusta la verificación para determinar si el usuario contesto o no todas las preguntas del quizz.
- Se implementa verificación de envio mínimo un documento en caso de que el quizz lo requiera.
- Nuevo botón para descargar los documentos pdf pertenecientes al curso.
- Se oculta el logo de fundación del header cuando el usuario tiene sesión iniciada.
- https://www.loom.com/share/c2d3746090c741768d52b8d07a8afeda?from_recorder=1&focus_title=1 

# [v2.7.6.8] - 03 de Diciembre de 2024

##### VISTA AL BOSQUE
#### blue/qa/vab/v2.7.1.3
- Centrar el footer en la vista movil y pasar los íconos a la parte de abajo de los datos
- Espaciado en el header movil
- Justificar el texto de la bienvenida
- Ajustar el espaciado entre secciones
- En vista movil la galería de imágenes no se muestra
- Ajuste en los horarios, texto y espaciado del pop up de Horarios
- Unificar el diseño de los elementos en las secciones de la vista "Horarios de Atención"
- El picker de la vista Horario General debe ser como el que se utiliza en Horarios Especiales
- Mensaje de descripción obligatoria en la creación de Horarios Especiales
- Mostar el mensaje del nuevo horario en la vista de "Inicio" tal cual como el letrero que se hizo para el 1° de Octubre
- Colocar el horario de atención en el footer
- Ajustar el espaciado en el footer
- https://www.loom.com/share/8f8ca225155c4d2681d0583d7ae535cc?sid=e811dbb6-ae26-4d94-8c70-241e416125da

##### BLOGUI
#### blue/qa/blogui/v2.7.15.10
- Registro de nuevo usuario: La validación del nombre solo se limite a que no esté vacío el campo
- En el registro e inicio de sesión: Cuando se comience a escribir el texto debe ser negro y no gris
- Funcionalidad para mantener la sesión iniciada
- Mostrar la barra de búsqueda en vista movil
- Corroborar que se visualicen los datos en el carrucel
- Corroborar el funcionamiento de guardados
- Cambiar el tamaño de la letra vista movil
- Permitir al usuario ajustar la foto de perfil
- Cambiar el mínimo de palabras de la descripción a 10
- Sección de configuración: Estamos trabajando, espéralo próximamente
- Mostrar el pop up de los perfiles de los escritores de la sección de Guardados
- Pop up de la info del escritor debe tener los datos: Cantidad de Bloguis y Seguidores
- El hipervinculo en el cuerpo de un artículo debe ser del mismo color de Blogui (rosita) en la vista de escritura
- Cambiar el color de los botones y texto de Programar y Borrador tanto en vista clara como obscura
- https://www.loom.com/share/7bc3174b87b043909cd093d50ffc53bc?sid=5985de01-2f77-4bbe-b9c2-235c49056ffb

# [v2.7.6.7] - 03 de Diciembre de 2024

##### Fundacion encuentos
#### mari/encuentos/tamanio-archivo
- Se resolvió el problema de volver a realizar el quizz cuando el profesor regresa la asignación.
- Se aumentó la capacidad de upload de los archivos a 600 mb para los alumnos
- Se agrega la funcionalidad a los botones de "Atras" y "Siguiente" de la vista del curso.
- Resaltar la clase que se este visualizando del curso.
- Ingresar directo al artículo de bienvenida al ingresar a tomar el curso.
- Ajustes a textos, otografía e imagenes faltantes.
- https://www.loom.com/share/3f98109999764f31a274cbdb325ceea5?sid=6a135042-2344-4044-b626-4b7d20c85222

# [v2.7.6.6] - 01 de Diciembre de 2024

##### VISTA AL BOSQUE
#### tanyagu/vab/calendario-eventos
- Quitar el número que se visualizaba antes del título
- Mostrar el título del evento completo
- Ajustar el tamaño de la letra del título en vista movil
- Ajuste en la visualización del calendario en vista movil
- https://www.loom.com/share/d66e467d6ea543619970d4dcee0b1ed7?sid=9889c642-41b7-4b43-b24c-43df7106f8dd

##### Asset Track
#### alberto/assetTrack/eliminar-epps-de-la-plataforma
- Se agrega la opción para eliminar equipos de protección de la plataforma, a diferencia de ser dado de baja, el equipo eliminado ya no tendrá visibilidad en la plataforma.
- https://www.loom.com/share/48d4ff90bf484d6ca4d6872861e26dad

##### Food For Life
#### alberto/ffl/fix-conteo-creditos-webinars
- Se toma en cuenta la fecha y hora de fin de la fecha individual del webinar para la verificación de si ya esta o no concluido para el conteno de créditos.
- https://www.loom.com/share/71df141bafc546018dc68983a265664c?from_recorder=1&focus_title=1

##### Kyoudai Landing Page
#### alberto/palenque272/implementación-secciones-editables
- Implementación de secciones editables a la landing page de Palenque 272.
- https://www.loom.com/share/ac7f9df733f848e197f3e2beeb8b622a?from_recorder=1&focus_title=1

# [v2.7.6.5] - 26 de Noviembre de 2024

##### Domtech
#### alberto/domtech/fix-espacio-blanco-folio-pistola
- Se agrega un temporizados de 2000ms el cual garantiza que se ejecute una únicamente una vez el servicio que verifica el folio y así se mostrará la alerta correctamente.
- https://www.loom.com/share/cca0012cce004f99b296334ff494ee47?from_recorder=1&focus_title=1

##### Kyoudai Landing Page
#### alberto/kyoudai/scripts-google-tags-index
- Se implementas los tags de google al index del proyecto.
- Ajustes al footer de la landing page para ocupar más espacio y que no se vea tan vacio.
- Ajustes el logo en el header en la versión móvil para que no abarque más espacio del permitido.
- https://www.loom.com/share/6def0c7fa83e400d952108de9258ef2f?from_recorder=1&focus_title=1

##### Ecuentos
#### alberto/ecuentos/fix-visualizacion-graficas-progreso
- Se vuelve dinámico el ID del proyecto para obtener el progreso del alumno.
- https://www.loom.com/share/e245574a7ebf44e6a93ae7a7de09ebbc?from_recorder=1&focus_title=1

# [v2.7.6.4] - 26 de Noviembre de 2024

##### Fundación Cuentos
#### redteam/ecuentos/testing-21112024
- Nueva vista "Supervisores" dentro del módulo de "Entregas" que permite la creación de usuarios supervisores y asignación de alumnos para supervisar progreso del curso.
- Nuevo módulo "Supervisor" en el cual los supervisores dados de alta visualización los alumnos que tienen asignados, su progreso y entregas.
- https://www.loom.com/share/3a208068ce1d43bd93a854e3b30d6069

##### Domtech
#### alberto/domtech/log-errores-cancelacion-visita
- Log de errores para finalizar visita con pistola.
- https://www.loom.com/share/c00c0c942b7347da87e14adbf95618ed

# [v2.7.6.3] - 25 de Noviembre de 2024

##### Kyoudai Landing Page
#### redteam/kyoudai/testing-25112024
- Nueva landing page para la preventa del proyecto Palenque272
- https://www.loom.com/share/19ac1ec54cdc4717b8f30750906e5ec0?from_recorder=1&focus_title=1

# [v2.7.6.2] - 25 de Noviembre de 2024

##### Vista al Bosque
#### blue/qa/golfhub/v2.7.13.2
- Cambio del favicon y nombre de GolfHub por Vista al Bosque
- Cambio de los correos de clever por el de pagos@vistaalbosque.com
- Descomentar los correos de Jess, Polo y Adrián para el envío de correos al momento de hacer una reservación
- https://www.loom.com/share/c9ee10538cac4ebebebf57c88f686bc7?sid=ea0ccc23-f6b3-4371-ba04-41d5a2cb6501

##### KUBOTIX
#### marcosda/kubotix/CCK-1931-pagos-masivos-ordenes-de-compra
- CCK-1931 Funcionalidad pagos masivos para las órdenes de compra
- https://www.loom.com/share/80fc12f158094e7b83ad95b356e88227?sid=1f37dec3-4761-4a66-9d90-6ad83b9f0960

##### FOOD FOR LIFE
#### redteam/ffl/testing-21112024
- Se rehace la vista de Curso en Línea individual en la versión móvil en base a la maqueta propuesta.
- Se rehace la vista de Clase individual en la versión móvil en base a la maqueta propuesta.
- Ajustes a las redirecciones desde el menú desplegable que se accede desde el botón de “Usuario”.
- https://www.loom.com/share/fcce7ba03aef44bfad5e91c51f61b04f

##### NODUM FIX
#### antram/nodum/CCK-217-NEW-Fix-ajustes-en-ordenes-de-ventas
- CCN-217 Fix ajustes en órdenes de ventas
- https://www.loom.com/share/1c5dbf1c591a4526b579e08da0384e2a?sid=4a801e49-0ba2-4a52-9514-42d7923930b4

# [v2.7.6.1] - 20 de Noviembre de 2024

##### BLOGUI
#### blue/qa/blogui/v2.7.14.14
- Visualizar contraseña cuando se crea o inicia sesión
- Diseño responsivo
- Eliminar artículos
- Añadir el menú lateral izquierdo en la vista de lectura y escritura
- Añadir el título de "Mi Blogui" en la vista de editar y crear artículo
- En la vista de editar blogui, incluir el menú de las herramientas de escritura
- Al momento de escribir se vaya deslizando la pagina conforme vas escribiendo
- Fix título cortado de los bloguis
- Titulo y descripción cortado en la vista de editar artículo
- Fix autoguardado
- Corregir el diseño de los botones del modal de Programar
- Ajustar el border radius de los botones de mi Perfil a como se tiene en figma
- Herramientas de lectura en la vista de escritura
- Si se tiene número par de artículos mayores a 4, se debe emplear la estructura actual de separación y el espacio del artículo a la derecha debe verse vacío
- https://www.loom.com/share/3e81750260b84934a5240f8b39c70e9a?sid=74bc09fe-111a-42fd-bbe6-4242ab697fc9

# [v2.7.6.0] - 20 de Noviembre de 2024

##### KUBOTIX FIX
#### Ramiro/kubotix/CCK-1958-ajuste-descarga-excel
- CCK-1958 Hot fix Ajuste al descargar el reporte de ingresos en Excel
- https://www.loom.com/share/e82d753e10b44a929ec9624ebfbabf80?sid=177c0d31-0cc2-48ff-9432-7e25e5134fe8

# [v2.7.5.9] - 19 de Noviembre de 2024

##### Fundación Cuentos
#### alberto/ecuentos/ajustes-experiencia-de-usuario
- Se ajusta la forma en que se muestran las respuestas tipo texto de un quizz, pasa de ser un input de texto a un parrafo para que en caso de respuestas largas se muestre todo el contenido.
- En la vista de buzón de entrada solo se muestran las entregas pendientes de calificar.
- Se corrige el texto del formulario de registro a "¿Cuál es tu nombre completo?"
- https://www.loom.com/share/b143ea23d2a449caa24b1f794712ac79

# [v2.7.5.8] - 18 de Noviembre de 2024

##### GOLFHUB
#### blue/qa/golfhub/v2.7.12.2
- Cambio de logo
- Cambiar el favicon
- Cambiar los íconos de la vista de contacto
- Cambio de la paleta de colores en las secciones, tipografía y botones
- Cambio de tipografía
- Centrar los elementos de la barra del header
- Centrar los íconos a la altura del footer
- Reducir el espacio de la sección del footer, título de las secciones
- Reducir el espaciado entre los botones de pagar y el resumen de compra en la vista movil
- Mantener en dos líneas el texto pequeño del Home
- Corregir el espaciado del pop up de Horarios de Reservación
- Habilitar sección Términos y Políticas de Privacidad del Footer y la Vista de Nuevo cliente
- Mantener el texto pequeño del Home en la vista movil
- Se quitó la animación del Título y el texto pequeño del Home, para evitar errores visuales
- Corrección de la ortografía
- https://www.loom.com/share/d7be578b37f74285b17737e505fb891c?sid=fdc1621c-2a78-41af-b83a-10a67fdea1a37

# [v2.7.5.7] - 13 de Noviembre de 2024

##### KUBOTIX
#### abraham/clevercloud/CCK-1954-apuntar-formulario-talento-a-instancia-151
- CCK-1954 Apuntar formulario de talento de CCloud a la instancia 151
- https://www.loom.com/share/16c9918e8bad458cbb116bba2b47deab?sid=af1049c4-d9b5-4952-bb04-ba5a5cf15649

# [v2.7.5.6] - 13 de Noviembre de 2024

##### Fundación Cuentos
#### redteam/ecuentos/testing-13112024
- Nueva vista para recibir correo de cambio de contraseña.
- Vista para cambio de contraseña.
- Se implementa la funcionalidad de cambio de contraseña.
- Nueva pestaña de Información Personal en la vista individual de usuario en el panel de clever.
- https://www.loom.com/share/3ca55591200249fc9728dbfddb6a38a2
- https://www.loom.com/share/cd49e60449d6450096c6797f8b68d95a

##### Leconsultoria
#### redteam/leconsultoria/testing-13112024
- Implementación de librería PDFMake a los formatos 3.1.1, 4.1, 8.2 y 9.1
- https://www.loom.com/share/a6c908260c2d4250bf0ee0a4d85fd50d

# [v2.7.5.5] - 13 de Noviembre de 2024

##### KUBOTIX
#### brayando/kubotix/CCK-1932-reporte-compras-proveedores-por-ordenes-de-compra
- CCK-1932 Reporte de compras a proveedores por ordenes de compra, tomando en cuenta devoluciones y pagados
- https://www.loom.com/share/ddb7c40d8e1944f589e4c12499598059?sid=04743fb4-a8a6-4b97-9374-c0fa47689fb3

# [v2.7.5.4] - 12 de Noviembre de 2024

##### Clever Cloud Webinar
#### alberto/webinar/ajustes-finales-landing
- Se elimina el límite de 16 caracteres en el campo de Nombre en el formulario de registro.
- Se agrega el envio de correo a usuario que se registra al webinar.
- Fix en la reproducción del video de presentación de curso
- Fix en validación de campos para registro
- https://www.loom.com/share/88580bec4d324257b1c655e33332bb51

##### KUBOTIX FIX
#### Ramiro/kubotix/CCK-1937-agregar-tipo-factor-exento-facturacion
- CCK-1937 Agregar el tipo factor "Exento" a toda la funcionalidad de facturación
- https://www.loom.com/share/00b054e9a0a049949d83b91715599f95?sid=bc55a6c0-00fe-446a-9fc3-8ddb6b62043e

# [v2.7.5.3] - 12 de Noviembre de 2024

##### Fundación Cuentos
#### alberto/ecuentos/buzon-de-entregas-curso
-Nueva vista en la que se visualizan todas las entregas del curso ordenadas de la más reciente a la más antigua, permitiendo visualizar los detalles de la entrega así como aprobar y dar comentarios.
-https://www.loom.com/share/50d8025ae7624ce095302daaee0df903?from_recorder=1&focus_title=1

##### GolfHub
#### blue/qa/golfhub/v2.7.11.1
- Agregar opacidad a la segunda foto del home
- En el footer eliminar secciones: Logo, "Saber más", "Nosotros", y la descripción del footer. Acomodar la información restante de forma horizontal (Dirección, teléfono, email y los iconos de las redes sociales)
- Quitar la segunda foto del carrusel del Home, dejando solo una imágen
- Fix en el botón Reservar del Home (quitarlo)
- Cambio de las fotos de las zonas de reservación (Falta Minigolf)
- Quitar el mini menu del header
- https://www.loom.com/share/797484fdab124447b20eb55e4fa46290?sid=343c49d3-0313-4433-8049-37afdd0470d1

##### KUBOTIX
##### abraham/nubira/CCK-1949-transformar-kubotix-talento-a-nubira-talento
- CCK-1949 Transformar Kubotix/Talento a Nubira/Talento y ajustar las universidades
- https://www.loom.com/share/5f0afbced3d54cbd86772c87da4be915?sid=7ddeae00-de71-47ad-984a-8cd128554af9

# [v2.7.5.2] - 11 de Noviembre de 2024

##### Clever Cloud Webinar
#### mari/webinar/landing
- Creación de landing page para el webinar "Transformación Digital".
- https://www.loom.com/share/6578501b171c4b3bbb267209d43b9233

# [v2.7.5.1] - 07 de Noviembre de 2024

##### KUBOTIX FIX
#### abraham/kubotix/talento-general
- CCK-1947 Liberación de funcionalidades del módulo de talento con formulario en Clever Cloud
- https://www.loom.com/share/68bd9de73e6d4c81b4ade9c99512ea63?sid=64e31c3b-47cd-4d49-86e7-affd169ce145


# [v2.7.5.0] - 07 de Noviembre de 2024

##### Food For Life
#### alberto/ffl/visualizar-clase-seleccionada-en-cursos-en-linea
-Obtener la información necesaria para redireccionar de manera correcta a la clase indicada en un curso en línea en caso de no contar con progreso en el curso.
-https://www.loom.com/share/83735d9eaf334974a452ba8940649382

##### Leconsultoria
#### redteam/leconsultoria/testing-31102024
-Carga de formatos al proyecto en base al acta constitutiva seleccionada para el proyecto.
-Funcionalidad de llenado de acta constitutiva del lado del cliente y visualización correcta de actas e información tanto en panel como en sitio web.
-Formatos ajustados a nueva librería: 4.1.2, 6.1 y 6.1.1
-https://www.loom.com/share/324f818e4dfd4280a3a202f2ac3ca2f0
-https://www.loom.com/share/f520ade48384476f9c178804c4ae78e9
-https://www.loom.com/share/b541dc811eac483689efdf5a33bca342

##### KUBOTIX FIX
#### kubotix/fixes/v2.7.21.1
- CCK-1707 [Bryan] Filtro por almacenes en Dashboard de punto de venta y reporte
- CCK-1911 [Mauricio] Recuperar funcionalidad de CCK-1707
- CCK-1908 [Bryan] En el reporte de ingresos en el módulo de finanzas, se debe poner filtro por almacén y las columnas de almacén y de nombre de cliente en la tabla.
- https://www.loom.com/share/e633f1bf98c64e52a28bee6b8c6f44f9?sid=250ba192-afcf-4899-9021-24e1efd3d416
- https://www.loom.com/share/11164070db89477a880dd002167e9c02?sid=f84bcc5f-67f5-4eef-83aa-e8da0365006e


# [v2.7.4.9] - 06 de Noviembre de 2024

##### Blogui
#### blue/qa/blogui/v2.7.13.10
- Anclar uno de los bloguis y mostrarlo en la parte superior
- Reordenar la información del perfil: Seguidores, Bloguis y borradores (mi perfil) o seguir/siguiendo (perfil de otro escritor)
- Obtener todos los Bookmarks de un Usuario en el apartado de Bookmarks
- Obtener todos los Highgligths de un Usuario en el apartado de Highgligths
- Algoritmo par la sección Comunidad
- Un usuario debe poder editar sus datos personales y subir su foto desde su perfíl
- Fix en la barra de Comentarios
- Descontinuar el autocorrector
- Cambios en la posición, tipografía y tamaño de la info fecha de publicación y tiempo de lectura.
- Cambiar la tipografía del título a Tinos Bold.
- Cambiar la estética del botón de seguir autor.
- Redireccionamiento al perfil del escritor al dar click en el nombre o foto.
- Mostrar máximo 30 palabras en la descripción del artículo en la vista de lectura
- Si se tiene mas de 3 artículos se pueda habilitar la opción de anclar.
- Quitar las etiquetas de anclar y desanclar
- El ícono de Anclar parpadee al pasar el cursor por él.
- Quitar la herramienta para aumentar el tamaño del texto.
- Fix en la herramienta para cambiar el tipo de letra
- Cambiar en el modal de Programar Artículo el texto del botón "Publicar" a "Programar"
- Cambiar el nombre de la sección "Guardados" por "Biblioteca"
- Reducir el espaciado entre el carrusel y los bloguis
- Cambio de color a e3e4db en vista clar y 3F3D3D en vista oscura del pop up de los comentarios
- Quitar viñeta/ícono de "¿Qué opinamos?" del pop up de los comentarios
- Edición de los datos del usuario deben estar en el mismo modal (incluyendo la foto de perfil).
- La biografía debe tener un mínimo de 20 palabras y un máximo de 35
- El blogui anclado se debe mostrar completo y no cortado
- https://www.loom.com/share/0e3b5bf37a3e4be2a75c090780bd1a84?sid=35efafe6-0e98-4996-b0c8-ff94e125e861

# [v2.7.4.8] - 05 de Noviembre de 2024

##### Fundación Cuentos
#### alberto/ecuentos/ajustes-vistas-moviles-curso
- Ajustes a la versión móvil del sitio público.
- Redirección del modal de inicio de sesión desde la vista móvil de curso.
- https://www.loom.com/share/1337f21b46e745c294b584bf9a55bec6

# [v2.7.4.7] - 05 de Noviembre de 2024

##### Fundación Cuentos
#### alberto/ecuentos/fixes-version-movil
- Hot Fix: redirección de botón "Regístrate" en versión móvil y campo de fecha en formulario de registro.
- https://www.loom.com/share/a1faacdacd3249a697c66d0a3b5a03c3

# [v2.7.4.6] - 04 de Noviembre de 2024

##### Fundación Cuentos
#### alberto/ecuentos/testing-01112024
- Ajustes finales al proyecto de Fundación Cuentos producto de la revisión en QA.

# [v2.7.4.5] - 01 de Noviembre de 2024

##### Food For Life
#### redteam/ffl/testing-31102024
- Nueva vista "Entregas Cursos En Linea"
- Visualizar tareas entregadas y pendientes de los cursos en línea inscritos por usuario.
- Direccionamiento a clase de entrega pendiente en tarjeta.
- https://www.loom.com/share/4705b681d7a0402882750a1a7db02434

##### Fundación Cuentos
#### redteam/ecuentos/testing-31102024
- Fase Inicial del Proyecto Fundación Cuentos
- Plataforma educativa para cursar "Educación Emocional MATEA"

# [v2.7.4.4] - 31 de Octubre de 2024

##### AssetTrack
#### redteam/assetTrack/testing-30102024
- Control de carga de equipos de protección y genéricos en base al plan contratado por instancia.
- Visualización de formato de asignación acorde a instancia en vista de "Equipos asignados".
- https://www.loom.com/share/6de407893dee47c0a772ed626b5932b5?sid=dd73b496-564a-4863-945c-b0ec7de5584e
- https://www.loom.com/share/d89c654b137d4fd580e3b998f046433c?sid=44cb35da-c3a6-4219-a58e-e9b67e7af0da

##### KUBOTIX
#### marcosda/kubotix/CCK-1930-validar-devolucion-de-orden-de-compra
- CCK-1930 [Marcos] Fix ajuste de validación al crear una orden de devolución en una orden de compra
- https://www.loom.com/share/9a6652f9f35a4b3fbb35499465bce84b?sid=540153c7-409b-4111-b9e8-df9c80466995

# [v2.7.4.3] - 29 de Octubre de 2024

##### Food For Life
#### alberto/ffl/accesos-directos-prioridad
- Se ajusta la prioridad para la obtención de los accesos directos de por fecha de webinar, en caso de no contar con la información por fecha se obtendrá de la información general del curso.
- https://www.loom.com/share/d27edff214f74daca85036b71a679d25

##### Domtech
#### alberto/domtech/evitar-zoom-campos-registro
- Se aumenta el tamaño de la fuente dentro de los campos de No. cada y Folio al momento de registrar una nueva visita para de esta forma evitar el zoom por default en dispositivos móviles.
- https://www.loom.com/share/60bde34f84f148de8b541a7f429fb41d

##### GolfHub
#### gabrieloc/golfhub/footer-funcional
- Ajustes en el redireccionamiento de las secciones del footer y actualización de GolfHub © 2024
- https://www.loom.com/share/b7be796351eb4deeaca4b18c73515ae6?sid=8dfeae1c-0986-4e1c-b82f-a97de62c9539

# [v2.7.4.2] - 28 de Octubre de 2024

##### Leconsultoria
#### redteam/leconsultoria/testing-25102024
- Creación de los formatos 3.1, 5.3, 11.1 y 12.1 con la librearía PDFmake.
- Visualización de formatos en panel y en sitio público.
- Funcionalidad de carga de respuestas en panel y en sitio público.
- Nueva funcionalidad para agregar un formato extra del formato indicado.
- https://www.loom.com/share/c24134713d2f40158fdfe8727243f5bf?from_recorder=1&focus_title=1

##### GolfHub
#### blue/qa/golfhub/v2.7.9.4
- Crear una vista en el Panel Administrador para registrar el Horario de Atención General
- Crear una vista en el Panel Administrador para registrar Horarios de Atención Especial
- Intercambiar los encabezados de CLIENTE y FECHA Y HORA de la tabla de Reservaciones
- Crear una vista en el Panel Administrador con todos los registros de los Horarios de Atención Especial
- Validar el horario de reservación del Sitio Web y el Panel con los datos registrados desde el Panel (Horarios de Atención Especial)
- Validar el horario de reservación del Sitio Web y el Panel con los datos registrados desde el Panel (Horario de Atención General)
- Cambios para la configuración de Horarios de Atención: Juntar vistas “Horario de Atención General” y “Horario de Atención Especial” en panel con Tabs. Campo de texto para que se escriba una descripción en el panel sobre el horario especial y aparezca en el website en forma de popup. Mostrar una alerta a cliente en caso de horarios especiales
- Pausar la implementación de los prepagos en el sitio web
- Mejorar la experiencia de compra para el usuario: Simulador ni minigolf necesitan seleccionar Piso ni Bahía. No te salga la validación de la categoría en el paso 2 o se quede pegada la validación de los datos. Aumentar el número máximo de jugadores para Minigolf a 5. Aumentar el rango de tiempo a reservar para simulador a 3 hrs. Los costos de minigolf sean por tiempo y no por hoyos
- En caso de Simulador y Minigolf no deberá mostrarse el botón de agregar más bahías
- Cambiar el formato de las horas de reservación de HH:MM:SS a HH:MM
- https://www.loom.com/share/4dc6e56d3fbe48778245330d2e71bd76?sid=b0e577d1-6a7b-4170-a267-f5cf8beeae2f
- https://www.loom.com/share/ea34e1f0e6ae482a9657b70f579a1572?sid=221e6158-7d56-4e97-91ed-50a00a422306

##### Blogui
#### blue/qa/blogui/v2.7.12.4
- Guardar los cambios generados en tiempo real de un artículo como borrador
- Envío de Correo de confirmación al momento de registrar un nuevo usuario
- Corrector de ortografía
- Corregir el avance de lectura
- Fix en el margin top de las publicaciones
- Servicio para actualizar el status de una publicación de programada a publicada
- Cambio en la lista de horas para programar una publicación
- https://www.loom.com/share/813a4edf05704260b9181b9528dfc5b2?sid=0ac57e46-2ca4-4da6-8c78-68f4e6e22182

# [v2.7.4.1] - 25 de Octubre de 2024

##### Domtech
#### redteam/domtech/testing-24102024
-Ajustes a la versión móvil del panel de clever cloud para poder llenar los campos de una visita.
-Se agrega el botón de continuar en el container superior y se fija para poder escrollear por los paseos sin perder de vista esta información.
-Fix en la forma en que se accede a la cámara para tomar fotos en dispositivos iphone al momento de registrar una visita.
-Se reduce el tiempo de carga al momento de querer finalizar una visita.
-https://www.loom.com/share/03a0f7624c0240cf9d080601a6777c03?sid=f6a7c6e7-5b66-4278-8e2b-7507f01d5d90

##### Food For Life
#### redteam/ffl/testing-24102024
-Nueva funcionalidad para cargar tareas desde el panel para aquellos alumnos que entreguen por otros medios o que hayan entregado con retraso su actividad.
-Los accesos directos para la vista de curso en el sitio ahora se cargan por fecha y no por curso, para esto se agrega una nueva pestaña en el panel "Datos generales" en la vista de fecha de curso.
-https://www.loom.com/share/45aa411ab9174afa98b21ac19d606273?sid=0f07bcdf-216c-4895-bd7b-773fdcc2a3a9

#### Golfhub
#### ferflor/golfhub/hotfix-alerta-checkout
- Fix para que no se muestre alerta en su tiempo
- https://www.loom.com/share/5892268b1c1841cb872ea16f684d657a?sid=274d86ac-b74e-4739-a2db-4e53ab571026

#### GolfHub
#### ferflor/golfhub/hotfix-checkin-pagadas
- Se realizo fix para que deje hacer check-in con reservaciones creadas y demás.
- Se realizo fix para la alerta.
- https://www.loom.com/share/5892268b1c1841cb872ea16f684d657a?sid=274d86ac-b74e-4739-a2db-4e53ab571026
- https://www.loom.com/share/b6fa5a2e6bf64c1f8bb3fa30455345bf?sid=b15e1471-e8a4-4499-8bf9-d3b28b85b80e

# [v2.7.4.0] - 24 de Octubre de 2024

#### GolfHub
#### gabrieloc/golfhub/delete-contact-forms
- Comentar el formulario de Contáctame en la vista de Inicio
- https://www.loom.com/share/4c517c4434184adcb938ffbedc212ba5?sid=1949b993-08e2-451b-9a12-de95deda3621

# [v2.7.3.9] - 22 de Octubre de 2024

#####  KUBOTIX
#### Ramiro/kubotix/CCK-1927-facturacion-publico-general-corregida
- CCK-1927 [Aprobado] Despliegue de paquete Facturación parte 3 en: TESTING, QA, PROD

##### Blogui
#### juanan/blogui/Cambios-Visuales
- Ajuste en la vista Home para que el Gif ocupe toda la pantalla y se vea centrado
- Ajuste en el lápiz de editar artículo para que se viera más pequeño y de color rosa
- Ajuste en el espaciado entre el título y datos del blogui
- Aumento del tamaño de la letra
- Ajuste del puntito para que no se vea tan separado del título

##### Blogui
#### ferflor/buzz/fix-activo-usuarios
⁠- Los perfiles de bridgestone salían cómo si estuvieran “desactivados” (enviaron imagen)
- El método de contacto no era visible (enviaron imagen)

# [v2.7.3.8] - 22 de Octubre de 2024

##### Golfhub
#### blue/qa/golfhub/v2.7.9.1
- Desactivar el formulario de Contacto hasta que se solucione la funcionalidad
- Cambiar el formato de fecha de todo a Día/Mes/año
- Formato de la hora de entrada y salida de HH:MM:SS a HH:MM
- Letras de color negro para que sean más legibles
- Botón para enviar la reserva por “mail” y “WhatsApp”
- Quitar el ícono “WhatsApp”
- Quitar los botones “WhatsApp” y “Conocenos”.
- Agregar el header
- Quitar el logo de GolfHub

##### BUZZ
#### blue/qa/buzz/v2.7.7.7
- Fix guardar solo los cambios en los campos que se modifican
- Filtrado por roles añadido en PAE
- Cambios visuales PAE

# [v2.7.3.7] - 18 de Octubre de 2024

##### Blogui
#### blue/qa/blogui/v2.7.11.8
- Rediseño de las vistas Inicio, Mi perfil, Perfil de otro escritor, Comunidad y Guardados
- Visualización de artículos guardados en la sección Guardados
- Visualización del último artículo publicado de seguidores y seguidos
- En la vista de Inicio cuando no está iniciada la sesión no debe aparecer el menú lateral izquierdo
- Líneas de división en la vista de Mi Perfil
- Ajustes en el tamaño de la letra
- Ajustes en el espaciado del articulo "anclado" en el perfil
- Ajustes en el tamaño de la letra de bloguis y seguidores para que no se vea amontonado
- Se cambió el color de la info del artículo (likes, comentarios, tiempo de lectura, lecturas) a un gris más oscuro
- Se comentó la sección de artículos que no se han terminado de leer, hasta que le demos funcionalidad
- Ajuste en el espaciado del perfil cuando no hay biografía
- Se centró el ícono de la pluma "Write"

# [v2.7.3.6] - 17 de Octubre de 2024

##### Leconsultoria
#### redteam/leconsultoria/testing-17102024
- Implementación de librearia PDFMake en los formatos 5.1, 5.2 y 5.2.1
- Ajustes para la correcta carga de información desde panel y sitio público.
- Fix: Visualizar correctamente los proyectos del cliente asignado al usuario y poder interactuar con ellos desde el sitio web.
- Ajustes visuales al sitio público
- Creación de usuario público de un nuevo cliente registrado
- Los formatos 5.4.1, 5.4.2 y 5.4.3 se cargan en misma cantidad que edificios registrados en el proyecto.

# [v2.7.3.5] - 16 de Octubre de 2024

##### BUZZ
#### blue/qa/buzz/v2.7.7.6
- Fix en la vista de usuarios en el Panel Administrador Empresarial

# [v2.7.3.4] - 16 de Octubre de 2024

##### KUBOTIX
#### Ramiro/kubotix/CCK-1916-funcionalidad-impuesto-punto-venta-corregida
- CCK-1925 [Aprobado] Despliegue de paquete Facturación parte 2 en: TESTING, QA, PROD

##### BUZZ
#### blue/qa/buzz/v2.7.7.5
- Implementar el apartado para la configuración de la Tarjeta de presentación (Panel Administrador Empresarial)
 Implementar el apartado para la configuración del Sitio Web (Panel Administrador Empresarial)
 Redireccionar Sitio Web y Tarjeta de Presentación del Usuario (Panel Administrador Empresarial)
 Configuración de solo Tarjeta de Presentación
- 1. Cambiar "Habilitar Sitio Web" por "Conectar sitio web" (Panel Administrador "Usuario" y "Perfil Empresarial" / Panel Administrador Empresarial)
- 2. Implementar funcionalidad "Habilitar Sitios Webs" para esconder toda la sección de 'Sitio Web' del usuario en su Panel de Usuario (Panel Administrador "Perfil Empresarial"/Panel Administrador Empresarial)
- 3. Deshabilitar el toggle de "Conectar sitio web" del usuario si la funcionalidad "Habilitar Sitios Webs" está deshabilitada. (Panel de Usuario)
- Fix título de las vistas se corta (Panel Usuario)
- Fix guardado de método de contacto al seleccionar "Otro" de la tarjeta de presentación (Panel Usuario)


# [v2.7.3.3] - 14 de Octubre de 2024

##### Food For Life
#### redteam/ffl/testing-10102024
- Se agrega botón para poder habilitar y deshabilitar la descarga de certificado de un webinar desde el panel de clever.
- Se habilita la descarga de certificado desde el sitio web en caso de estar habilitado para todos los alumnos inscritos.
- Se replicarel certificado de FFL y se agregan campos dinámicos para que la fecha, curso y nombre de alumno se ajusten a lo real.
- Se permite a los alumnos volver a entregar una tarea si esta aún tiene tiempo con respecto a la fecha de entrega.
- Las tareas que sean de calificación requieren de una entrega obligatoria.
- Nuevo módulo "Promociones y Descuentos" el cual permite crear paquetes de cursos/webinars para asignar precio de promoción e inscripción desde el panel a alumnos.

##### NODUM
#### abraham/nodum/CCN-209-ajustes-visuales-sitio-ultra
- CCN-209 [Abraham y equipo] Ajustes visuales al sitio de ultra

# [v2.7.3.2] - 8 de Octubre de 2024

##### Golfhub
#### ferflor/golfhub/fix-header-checkin
- Habilitar la bahía cuando se hace check-out antes de que termine su hora de reservación

# [v2.7.3.1] - 8 de Octubre de 2024

##### Krow
#### keneth/krow/version-movil2
- Nueva versión de sitio web para Krow Coworking

##### Golfhub
#### blue/qa/fix-golfhub/v2.7.8.4
- Eliminar el código QR
- Envío de correo con copia oculta Adrian, Jess y Polo al momento de que un usuario haga una reservación
- Cambiar la ubicación de la elección del correo electrónico del primer paso al tercer paso
- Eliminar el segundo alert de error al momento de no ingresar los datos de la bahía
- Fix en la vista “Configuración” del panel, donde se establecen los preciosos de las reservas
- Corrección en la validación del correo
- Visualización del mensaje para correo válido en negrita “Usuario válido continúa con el pago”
- Permitir que el usuario pueda ingresar su email completo
- Después de seleccionar la bahía en el paso 2 se quitó el aviso de "Redireccionando al pago"
- Centrar el popup
- La barra de navegación se redujo en tamaño
- El encabezado negro en el proceso de reserva se redujo en tamaño
- Las letras del encabezado se hicieron más gruesas para mejorar la lectura

# [v2.7.3.0] - 8 de Octubre de 2024

#####  NODUM
#### nodum/qa/v2.7.18.1-ccn-159
- CCN-147 [Isra y Brayan] Cobros detallados de cuentas por cobrar
- CCN-162 [Adrian] Restablecimiento de contraseña
- CCN-165 [Fernando] Envío de correo a los usuarios de agentes de venta al volver a comprar una orden de venta
- CCN-159 [Alberto] Asignar una cotización a un agente vendedor y que toda la venta sea atendida por él
- CCN-161 [Brian y Fernando] Tomar en cuenta existencias de almacenes y orden de compra directa sin cotización
- CCN-158 [Mauricio] Crud de usuarios y sus roles/permisos
- CCN-169 [Fernando] Ajuste en carrito del sitio de Ultra
- CCN-166 [Brian] Fix métodos de cobro de una cuenta
- CCN-10 [Diego y Fernando] Desarrollar una herramienta para realizar la carga masiva de productos al sistema
- CCN-163 [Alberto y Daniel] Conectar cuentas por cobrar con el sitio público
- CCN-170 [Diego] Ajuste en la herramienta de carga masiva de productos, pues no permite registrarlos y a veces no lee el nombre del producto
- CCN-157 [Mauricio] Fix: mejorar la práctica al confirmar una orden de venta
- CCN-179 [Diego] Ajuste: etiqueta o nota con los criterios de aceptación de nueva contraseña en ultra
- CCN-168 [Daniel] Ajuste en cotizaciones y en órdenes de venta
- CCN-184 [Adrian] Definir forma de pago por default y almacén de despacho por default
- CCN-185 [Abraham] Fix filtros de forma de pago, no es efectivo/deposito, es contado/credito/parcialidades
- CCN-181 [Adrian] Corregir estilos del modal de cambio de contraseña desde el sitio del cliente
- CCN-182 [Brian y Karen] Fixes en precios en carrito, tienda, cotización, compra directa y orden de venta
- CCN-186 [Abraham] Fix: Tipo intención de pago debe ser un campo relacionado

##### Clever Cloud Marketing
#### alberto/clevermarketing/meta-pixel
- Implementación de Meta Pixel

# [v2.7.2.8] - 7 de Octubre de 2024

##### Asset Track - VND
#### redteam/assetTrack/testing-07102024
- Generación de documento de asignación acorde a la instancia en que se este trabajando.

# [v2.7.2.7] - 3 de Octubre de 2024

##### GolfHub
#### tanyagu/golfhub/quitar-anuncio-1-octubre
- Quitar anuncio del 1° de Octubre

# [v2.7.2.6] - 2 de Octubre de 2024

##### VINDGROUP HOTFIX
#### abraham/vindgroup/CCK-1924-funcion-general-registrar-errores-al-consumir-servicio
- CKK-1924 [Abraham] Ajuste: Función general para registrar errores en log en BD cuando se consume cualquier servicio

# [v2.7.2.5] - 2 de Octubre de 2024

##### Blogui
#### blue/qa/blogui/v2.7.9.5
- Cambios en el tamaño del ícono del buscador
- Cambio de color en el texto de crear artículo

# [v2.7.2.4] - 2 de Octubre de 2024

##### Clever Cloud Marketing
#### alberto/clevermarketing/imagenes-reales-clever
- Se reemplazan imagenes de template por reales de clever.

# [v2.7.2.3] - 30 de septiembre de 2024

##### Blogui
#### blue/qa/blogui/v2.7.9.4
- Mostar título completo hacia abajo en la vista de Escritura
- Correo de Bienvenida
- Cambio de color blanco del fondo y las letras claras de la vista de Escritura
- Cambio de los textos e íconos del botón de Write y la Barra de Búsqueda, agregar Botón de Write en Vista de lectura
- Cambiar de color el texto “Comenzar a escribir” a blanco cuando se cambia a la vista oscura
- Fix validación para no seguir mi propio perfil
- Ajuste del botón para cambiar el tipo de letra para el título y cuerpo del artículo
- Ajuste del espaciado en la información de los artículos en el feed

# [v2.7.2.1] - 30 de septiembre de 2024

##### Clever Marketing
#### alberto/clevermarketing/imagen-fundadores
- Se agrega la imagen de fundadores.

# [v2.7.2.0] - 30 de septiembre de 2024

##### KUBOTIX
#### Ramiro/kubotix/CCK-1915-funcionalidad-impuestos-clientes
- CKK-1915 Funcionalidad agregar información fiscal a clientes, producto perfil y carga masiva

# [v2.7.1.6] - 27 de septiembre de 2024

##### BUZZ
#### josuemo/buzz/Fix-ColorBlanco-TarjetaPresentacion
- Se eliminó el color blanco como opción en el Panel de Usuario

##### Clever Cloud Marketing
#### mari/clever/ajustesend
- Nueva landing page de clever cloud.

##### Mondepool
#### alberto/mondepool/redireccion-entre-sitios-web
- Redirección en header de mondepool energy a mondepool piscinas.

# [v2.7.1.5] - 26 de septiembre de 2024

##### Mondepool
#### alberto/mondepool/redireccion-entre-sitios
- Se agrega acceso de un sitio a otro y viceversa con la nueva versión del sitio de Mondepool Energy Water

# [v2.7.1.4] - 26 de septiembre de 2024

##### GolfHub
#### tanyagu/golfhub/anuncio-horario-normal
- Aviso de horario de atención normal para el 1° de Octubre

# [v2.7.1.2] - 25 de septiembre de 2024

##### GolfHub
#### ferflor/golfhub/hotfix-minigolf-simulador-precios
- HOT FIX: Visualización de los precios para simulador y minigolf, para proceder al pago de la reservación

# [v2.7.1.1] - 24 de septiembre de 2024

##### Food For Life
#### alberto/ffl/fix-agregar-comentario-calificacion
- HOT FIX: Poder asignar comentario y calificación a una tarea.

#### KUBOTIX
#### kubotix/qa/v2.7.17.1

- CCK-1231 [Gilberto] Implementación de Vuetify en Kubotix
- CCK-1829 [Isra] Ajuste de funcionalidad de selección de clientes en ventas externas
- CCK-1658 Ventas externas agregar características y validar clientes por correo y teléfono
- CCK-1880 [Diego] Crear gráfico de ingresos vs egresos en el módulo de Finanzas
- CCK-1827 [Marcos] Gráficos y tablas de ventas externas
- CCK-1470 [Isra y Marco] Implementación de datos fiscales de los clientes
- CCK-1773 [Diego] Crear una herramienta para subir dos archivos, uno de extensión .key y otro de extensión .cer
- CCK-1809 [Diego] Funcionalidades adicionales a la historia CCK-1773
- CCK-1503 [Bryan y Brian] CRUD en soporte para definir cantidad de timbres por instancia
- CCK-1625 [Brian] Visor de facturas emitidas con opciones a descargar archivo PDF y EXCEL
- CCK-1724 [Marcos y Ramiro] Generar nueva vista para generar facturas de productos y servicios abiertos
- CCK-1900 [Abraham] Fusión de varias funciones y ajustes

# [v2.7.1.0] - 23 de septiembre de 2024

#### VINDGROUP HOTFIX
- Ramiro/vindgroup/CCK-1913-fix-mostrar-parques-cliente
- CCK-1913 [Ramiro] HOTFIX: Al editar un cliente, los checkbox de los parques no reaccionan a los datos guardados.

# [v2.7.0.9] - 18 de septiembre de 2024

##### Asset Track
#### redteam/assetTrack/testing-21092024
- Se agregan los campos de ACRONIMO y CURP al formulario de nuevo técnico.
- Los campos de área y perfil se configuran en base de datos por instancia.
- Se agrega el campo de puesta en servicio a los equipos de protección el cual se determina en automático en caso de asignación.
- Nuevo formato de estados para los equipos de protección.

# [v2.7.0.8] - 18 de septiembre de 2024

##### Food For Life
#### alberto/ffl/fix-visualizacion-documentos-adjuntos-clases
- Fix: Se crean de nuevo los servicios que fueron eliminados.

# [v2.7.0.7] - 17 de septiembre de 2024

##### GolfHub
#### tanyagu/golfhub/hotfix-envio-correo
- Fix en el envio de correo con los datos de reservación

# [v2.7.0.6] - 11 de septiembre de 2024

##### Mondepool
#### alberto/mondepool/quitar-redireccion-sitio-antiguo
- Se eliminan las redirecciones de la versión anterior del sitio para redireccionar a la nueva versión.
- Se implementan los metatags correctos al nuevo sitio web.

##### Food For Life
#### alberto/ffl/adjuntar-documentos-a-fecha-de-curso
- Se agrega la pestaña de "Tareas" en la vista de usuario individual en el módulo de "Cursos en Linea" para visualizar todas las entregas de un alumno.
- Fix en la pestaña de "Tareas" en la vista de usuario individual en el módulo de "Webinars" que impedia visualizar las entregas del usuario.
- Poder adjuntar documentos a una fecha de un curso desde el panel de clever y descargarlas desde el sitio web.
- Redirreción a sitio web de congreso en el header

# [v2.7.0.5] - 11 de septiembre de 2024

##### Super Soya
#### tanyagu/supersoya/ajuste-visualizacion-ventas-tiendas-activas
- Ajuste para la visualización de las ventas de Toluca 2, además de quitar las tiendas que no están activas

# [v2.7.0.4] - 09 de septiembre de 2024

##### Mondepool
#### alberto/mondepool/fix-galeria-de-fotos-para-todos-los-equipos
- Fix para que todos los equipos de la vista de plantas de tratamiento tengan galería de fotos.

##### Asset Track
#### alberto/assetTrack/fix-en-asignaciones-de-equipo
- Fix en la forma en se distingue si un equipo es o no consumible para el correcto registro de su asignación.


# [v2.7.0.3] - 08 de septiembre de 2024

##### Food For Life
#### alberto/ffl/fix-visualizacion-de-documentos
- Fix: Correción al error que mostraba un documento diferente al seleccionado en la vista de clase individual de un curso.

##### Asset Track
#### redteam/assetTrack/testing-05092024
- Se fijan los encabezados de las tablas para que se mantengan al scrollear.
- Se agrega filtro para no poder agregar usuarios con el mismo correo al superadmin de AssetTrack
- Se separan todos los campos del archivo excel generado en las vistas de almacén digital.
- Se agregan los campos de revisión, categoria y familia.

##### Mondepool
#### alberto/mondepool/galeria-de-imagenes-en-catalogo
- Implementación de galería de 4 fotos por equipo en la vista de plantas de tratamiento.

# [v2.7.0.2] - 06 de septiembre de 2024

##### BUZZ
#### polo/buzz/fix-de-columna-color
- Fix de la tarjeta de presentación y sitio web relacionado al guardado del color desde el panel de Usuario

# [v2.7.0.1] - 06 de septiembre de 2024

##### Blogui
#### blue/qa/v2.7.7.3_blogui
- Mostrar fecha en todo momento de articulos publicados
- Mostrar porcentaje de lectura de una entrada de blog
- Menu lateral derecho: pagina de bookmarks, higlights (subrayar)
- Obligar a la persona que escriba X número de caracteres mínimo para que se exponga bien en el diseño en el título y descripción
- Cambiar el diseño de artículos y seguidores (Similar a Instagram)
- Quitar la barra horizontal tipo folder de la vista mis-articulos y solo dejar el carrusel con las categorías de los bloguis publicados
- Pasar la sección de seguidores, seguidos al menú desplegable
- Fecha de publicación en negrita, seguido del tiempo de lectura y un botón de seguir a lado de la información del escritor
- Cambiar "min red" por "min" y "reads" por "Lecturas"
- Dar un justificado al listado de la enumeración, espaciado del texto entre textos y el tamaño del texto de la vista de lectura
- Título de cada uno de los Bloguis de 30 px
- Botón de dejar de seguir haga directamente la función y no despliegue la opción
- Datos del usuraio del tamaño del cuerpo del artículo
- Espaciado en listas de Blogui
- Mínimo de caracteres título:2 y descripción: 5
- Tiempo de lectura visualizado en todos las secciones que se tienen
- Cambio de Lecturas a lecturas

# [v2.6.9.9] - 05 de septiembre de 2024

##### GolfHub
#### tanyagu/golfhub/fix-horario-reservacion
- Corrección del horario de reservación para la última hora

# [v2.6.9.8] - 03 de septiembre de 2024

##### Mondepool
#### alberto/mondepool/catalogo-separadores-de-hidrocarburos
- Se agrega el catalogo pendiente de plantas de tratamiento
- Fixes visuales en la versión móvil del sitio
- Versión final del sitio

# [v2.6.9.7] - 02 de septiembre de 2024

##### Mondepool
#### redteam/mondepool/testing-versión-final-sitio
- Creación de la nueva versión del sitio web de Mondepool.
- Catálogo de equipo de bombeo de agua industrial y para público general.
- Catálogo de equipo de tratamiento de agua industrial y para público general.
- Catálogo de equipo contra incendio.
- Vista de Inicio
- Vista de Nosotros
- Vista de contacto
- Blog

##### BUZZ
#### blue/qa/v2.7.5.4_buzz
- Login empresas.hola.buzz
- Configuracion de Mi empresa (Panel Administrador Empresarial )
- Configuracion de Mi empresa
- Mostrar usuarios empresariales
- Editar usuarios empresariales
- Configuracion top nav y left nav BUZZ empresas
- Quitar ciertos datos (Panel Administrador Empresarial)
- Fix en el primer mosaico se muestra deshabilitado
- Fix del rayito
- Cambiar color de los botones y de los íconos
- Log Out
- Fix cuando se cambia de idioma y color
- Fix cuando se cambia de idioma y redes sociales


# [v2.6.9.6] - 01 de septiembre de 2024

##### Food For Life
#### redteam/ffl/testing-28082024
- Se permite agregar etiquetas a las clases de un curso y que estas las visualice el alumno desde el sitio.
- Los encabezados del header se ocultan en las vistas de la aplicación web y se muestran únicamente en la página web.
- Se permite dar click en todo el tamaño de la tarjeta de cursos en linea para continuar con el curso.
- Ajustes a la versión móvil del sitio para poder visualizar y descargar correctamente los documentos de una clase.

# [v2.6.9.5] - 28 de agosto de 2024

##### Marinos
#### alberto/marinos/marinos-google-tags
- Se agregan los google tags al index del proyecto.

##### NODUM / MEDICINAS ULTRA
#### nodum/qa/v2.7.16.1
- CCN-155 Paquete de despliegue v2.7.16.1

# [v2.6.9.4] - 25 de agosto de 2024

##### Asset Track
#### redteam/assetTrack/testing-23082024
- Se agregaron los campos de Características, Manual, Duración (Vida útil), Proveedor y Norma al formulario de carga de nuevo equipo.
- Nuevo módulo "Catálogos" en el que se permitirá la carga del listado de EPIs de uso recurrente en la carga de equipos.
- Fix en la creación de nuevos usuarios a través del módulo de superadmin.

# [v2.6.9.3] - 23 de agosto de 2024

##### GolfHub
#### ferflor/golfhub/hot-fix-pagos-repetidos
- Fix: Validación de pagos repetidos

# [v2.6.9.2] - 23 de agosto de 2024

##### Food For Life
#### redteam/ffl/testing-23082024
- Fix para mostrar en la versión móvil del sitio, en la vista de Mis Cursos, la pestaña de Drop Ins (Talleres).
- Se agrega el nombre del curso y de la clase a las tarjetas de tareas en la pestaña de Tareas en vista de Mis Cursos.
- Se implementa la redirección a la tarea correspondiente al dar click en una tarea desde la pestaña de tareas en vista de Mis Cursos.

# [v2.6.9.1] - 22 de agosto de 2024

##### GolfHub
#### ferflor/golfhub/hot-fix-horarios-controlados
- Fix: Validación de los Horarios de reserva en backend

# [v2.6.9.0] - 20 de agosto de 2024

##### Food For Life
#### mari/ffl/ajustesmv3
-Ajustes a la versión móvil del sitio web para visualiar correctamente las vistas de "Mis cursos", "Curso" y "Clase.

##### KUBOTIX FIX
#### abraham/kubotix/CCK-1899-ajuste-columna-costo-compra-producto-reporte-pos
- CCK-1899 [Abraham] Fix: Ver columna de costo en reporte de ventas detalladas y en modal de detalles del ticket

# [v2.6.8.9] - 19 de agosto de 2024

##### Food For Life
#### alberto/ffl/fix-nombre-en-entrega-panel
- Fix para obtener el nombre correcto del alumno que realizo la entrega.
- Ajustes visuales a la vista individual "Fecha de Webinar" en el panel.

##### Clever Cloud
#### polo/clevercloud/ajuste-en-superadmin-modulos-de-instancia
- Ajuste visual en Superadmin a la vista donde se dan permisos a los módulos de una vista
- ⁠Cambio de 4 a 3 columnas en la vista de módulos de una instancia

##### KUBOTIX FIX
#### Ramiro/kubotix/CCK-1897-ajustes-cargar-masiva-orden-compra
- CCK-1897 Ajuste mejorar el registro de un producto de la carga masiva del detalle de una orden de compra para registrar nuevos productos del proveedor

# [v2.6.8.8] - 14 de agosto de 2024

##### Selssa Webstie
#### alberto/selssa/fix-envio-de-correo-comentarios
- Implementación de envio de correos en formulario de contancto.

# [v2.6.8.7] - 14 de agosto de 2024

##### Food For Life
#### alberto/ffl/fix-redireccion-botones-curso-sitio
- Fix: Correción en el funcionamiento de los botones desde la vista del curso como alumno en el sitio.

# [v2.6.8.6] - 12 de agosto de 2024

##### Blogui
#### blue/qa/v2.7.5.5_blogui
- Posibilidad de buscar bloguis
- Gráfica de los usuarios con más lecturas
- Gráfica de los usuarios con más escrituras
- Gráfica de los artículos con más lecturas
- Añadir fecha de publicación en vista de lectura
- Carrusel de inicio: Siguiendo, para ti, categorías en especifico y redondeados o sin fondo botones de categorías
- Mostrar numero de bloguis publicados, número de seguidores en perfil de usuario
- Hacer mas grande y pequeña la letra en vista de lectura

##### VINDGROUP
#### marcosda/vindgroup/CCK-1804-ordenamiento-procesos-reparacion-persistente
- CCK-1804 Ordenamiento de procesos de reparación de palas de Salvacon

# [v2.6.8.5] - 10 de agosto de 2024

##### Food For Life
#### redteam/ffl/testing-10082024
- Permite adjuntar cursos en linea a un webinar, los cuales se verán reflejados en el usuario que sea inscrito al webinar.
- Este proceso se cumple al momento de realizar inscripción individual desde el panel en la inscripción individual, masiva y masiva por excel.
- Desde el sitio al momento de que un alumno realice su inspcripción de igual forma se cumplira este proceso.

# [v2.6.8.4] - 07 de agosto de 2024

##### KUBOTIX FIX
#### Ramiro/kubotix/CCK-1884-fix-devoluciones-ordenes-compra
- CCK-1884 Hot fix: Validación al realizar una devolución de una orden de compra

# [v2.6.8.3] - 02 de agosto de 2024

##### Food For Life
#### jesse/ffl/ajustes-visuales-sitio-web-2
- Ajustes en la visualización de la información de los webinars y cursos en linea.
- Ajustes en los tamaños de las tarjetas individuales de presentación de webinars y cursos en linea

# [v2.6.8.2] - 31 de julio de 2024

###### Food For Life
#### redteam/ffl/testing-31072024
- Nueva pestaña de Tareas dentro de la vista de Mis Cursos para visualizar tareas pendientes, atrasadas y entregadas por parte del alumno.
- Ajuste al formato en que se visualizan las fechas dd/mm/aa.
- Cambio de orden de visualización de tareas y documentos adjuntos en la vista individual de clase desde el sitio.
- Fix en los servicios que se utilizan para visualizar el orden de las clases tanto en panel como en sitio.
- Poder agregar enlaces como documentos adjuntos.

# [v2.6.8.1] - 31 de julio de 2024

##### Selssa
#### alberto/selssa/cambio-logos-ajuste-redirrecion-whatsapp
- Cambio de logos a la sección de servicios y de ventajas.

# [v2.6.8.0] - 25 de julio de 2024

##### Leconsultoria
#### redteam/leconsultoria/cuestionarios-3.2-9.1
- Correciones a los cuestionario 3.2 y 9.1.

##### Zona Epi
#### alberto/zonaepi/limite-canitdad-por-sitio-cuestionario-usuarios-ajenos
- Límite de cantidad por sitio dependiendo del usuario.
- Formulario de solicitudes.


# [v2.6.7.9] - 22 de julio de 2024

##### Asset Track
#### alberto/assetTrack/refactorizacion-codigo-para-instancias
-Refactorización de los servicios de la API para considerar el campo de ID_INSTANCIA y así poder agregar más clientes al producto.

# [v2.6.7.8] - 19 de julio de 2024

##### BUZZ
#### tanyagu/buzz/fix-mosaico-caracter
- Fix mostrar mosaicos y guardar caracter especial '

##### NODUM
### nodum/qa/v2.7.14.1
- CCK-112 Paquete de despliegue v2.7.14.1

# [v2.6.7.7] - 17 de julio de 2024

##### KUBOTIX FIX
#### abraham/kubotix/CCK-1841-habilitar-boton-descarga-grafico-barras-dashboards-cliente-proveedor
- CCK-1841 Fix: Permitir el botón de descargar el gráfico de barras en clientes y proveedores

# [v2.6.7.6] - 16 de julio de 2024

##### El Desastre
#### alberto/eldesastre/Fix-ordenes-compras
- HOT FIX: Se corrige el error que causaba que la orden de compra se visualizara vacia en caso de no contar con datos de facturación.

##### Fod For Life
#### redteam/ffl/testing-restructuracion-webinars-clases-tareas-documentos
- PANEL
- Nueva vista individual por fecha de curso.
- Poder cargar noticias relevantes sobre el curso.
- Se agrega la opción de poder agregar clases a un Webinar
- Función para poder asignar tareas y documentos adjuntos a una clase.
- Pestaña con pase de lista para visualizar asistencia de los alumnos.
- Poder visualizar las entregas por parte de los alumnos, otorgar una calificación y agregar un comentario.
- SITIO
- Nueva vista individual por fecha de curso para visualizar información general (Enlace a Whatsapp y Zoom, Documento de Manual y presentación de curso)
- Visualizar clases por fecha de curso
- Visualizar tareas y documentos adjuntos
- Entregar tareas subiendo o no evidencia.
- Anuncios emergentes en caso de tareas retrasadas o próximas a entregar
- Visualizar calificación asignada

# [v2.6.7.5] - 16 de julio de 2024

##### Blogui
### blue/qa/v2.7.2.1_blogui
- Mostrar artículos publicados y usuarios registrados
- Posibilidad de bloquear artículos y usuarios
- Posibilidad de guardar bloguis y mostrar un feed de bloguis guardados
- Fix artículo guardado, programado y publicado

##### KUBOTIX FIX
#### abraham/kubotix/CCK-1807-Ajustes-ventas-externas-personalizacion-etiquetas-y-validacion-cliente
- CCK-1807 Ajustes: Personalización de textos y mejora de búsqueda de campos (personalización para Hotel NL)

# [v2.6.7.4] - 15 de julio de 2024

##### Buzz
#### blue/qa/v2.7.2.2_buzz
- Resolucion Fix editar permalink de usuario en tarjeta de presentacion panel de administrador
- Resolucion fix mostrar videos de youtube si se configura más de uno en tarjeta de presentacion
- Estadisticas Empresariales BUZZ
- Configuracion de url trendy en panel de usuario

# [v2.6.7.3] - 12 de julio de 2024

##### Food For Life
#### redteam/ffl/testing-11072024
- Poder agregar manualmente a un usuario créditos extra para poder completar criterio de certificación.
- Fix para editar correctamente la información de un usuario.

##### Zona Epi
#### redteam/zonaepi/testing-11072024
- Fix en la galería de fotos para visualizar de manera ordenada las imágenes.

# [v2.6.7.2] - 09 de julio de 2024

##### El Desastre
#### alberto/eldesastre/fix-eliminar-opcion-compra-carrito
- Se elimina la funcionalidad de agregar al carrito de compras, visualizar carrito de compras y proceder al pago.

# [v2.6.7.1] - 08 de julio de 2024

##### Buzz
#### josuema/buzz/fixes-buzz-usuarios
- Fix para mostrar los usuarios empresariales en panel de administrador buzz
- Fix redireccionamiento de editar usuario se realiza a la vista desde la cual se abrió

# [v2.6.7.0] - 04 de julio de 2024

##### Buzz
#### tanyagu/buzz/fix-redes-sociales
- Fix para la visualizar la lista de usuarios al corregir el endpoint duplicado de empresas.

# [v2.6.6.9] - 03 de julio de 2024

##### Bibliaslogos
#### redteam/bibliaslogos/correcion-landing-page
- Se traspasa la landing page al archivo del index.

##### KUBOTIX HOTFIX
#### kubotix/fixes/v2.7.13.2
- CCK-1800 Despliegue de paquete de fixes v2.7.13.2

# [v2.6.6.8] - 02 de julio de 2024

##### KUBOTIX HOTFIX
#### kubotix/fixes/v2.7.13.1
- CCK-1781 Despliegue de paquete de fixes

# [v2.6.6.7] - 02 de julio de 2024

##### KUBOTIX
#### kubotix/qa/v2.7.12.1
- CCK-1755 FIX: Agregar validación por status a las órdenes de compras para no permitir entradas repetidas.
- CCK-1717 [Rocío] Formas de pago tarjeta y cheque en contabilidad
- CCK-1751 [Diego] Mostrar información adicional de los productos en modal de ventas externas.


# [v2.6.6.6] - 01 de julio de 2024

##### Food For Life
#### redteam/ffl/testing-01072024
- Funcionalidad para poder editar la información general de los usuarios en su vista individual.
- Visualizar nombre y apellido de los usuarios en todas las vistas del panel y del sitio.

##### Cosical
#### redteam/cosical/secciones-editables-nuevo-sitio
- Implementación de secciones editables en la nueva versión del sitio de Cosical.

# [v2.6.6.5] - 27 de junio de 2024

##### VINDGROUP HOT FIX
#### Ramiro/vindgroup/CCK-1768-fix-agregar-imagenes-daño
CCK-1768 HOT FIX No se pueden agregar imágenes a los daños de una pala

# [v2.6.6.4] - 27 de junio de 2024

##### Bibliaslogos
#### mari/bibliaslogos/landing
- Landing page temporal con redireccionamiento al sitio de dabar.

##### Cosical
#### alberto/cosical/cambio-metatags
- Cambio en los metatags al indicado por el cliente.

# [v2.6.6.3] - 25 de junio de 2024

##### Blogui
#### blue/qa/v2.6.13.2_blogui
- Agregar funcion de bookmark en comentarios
- Posibilidad de mostrar hilos
- Posibilidad de dejar comentarios (si tiene sesión iniciada)
- Mostrar dos bloguis en "Más bloguis" e identificar desplazamiento horizontal
- Mantener tema oscuro, texto justificado, mostrar imagenes por deafult y tema en todas las paginas, iconos de configuracion más grandes

##### BUZZ
#### blue/qa/v2.6.7.13.1_buzz
- Configuracion de vista de usuarios
- Configuración en Panel de Usuario de BUZZ Cards (url trendy)

# [v2.6.6.2] - 24 de junio de 2024

##### Cosical
#### mari/cosical/ajustes-sitio-web-end
- Liberación de nueva versión del sitio web de Cosical
- Ajustes visuales solicitados por el cliente, se agregaron secciones de información e imagenes por indicación del cliente, así como implementar redirecciones a su blog. (editado) 

# [v2.6.6.1] - 20 de junio de 2024

##### Food For Life
#### redteam/ffl/testing-20062024
- Se habilito en la nueva landing page el anuncio emergente.
- Rediseño con pestañas en la vista de talleres.
- Se soluciono el customer journey al estar comprando un curso o taller.

##### Zona Epi
#### redteam/zonaepi/testing-20062024
- Poder descargar solicitudes de más de un sitio a la vez.
- Obtener dos archivos excel al descargar solicitudes por sitio (EPI y Ropa de Trabajo)
- Poder agregar "Otros" en las solicitudes para los usuarios Master. (editado) 

##### Golfhub
#### dayandi/golfhub/baja-anuncio
- Desbloqueo de reservaciones y baja de anuncio


# [v2.6.6.0] - 18 de junio de 2024

##### Golfhub
#### josuema/golfhub/fix-referencia-anuncio
- Fix referencia a imagen de anuncio

# [v2.6.5.9] - 18 de junio de 2024

##### Golfhub
#### dayandi/golfhub/anuncio-reservaciones
- Bloqueo de reservaciones por motivos de mantenimiento del 18 al 22 de junio
- Anuncio en reservaciones para torneos

# [v2.6.5.8] - 17 de junio de 2024

##### Terrafirme
#### mari/terrafirme/cambiosmv
- Solución al problema del espaciado entre el carrusel, las características generales y la descripción.

##### VINDGROUP HOT FIX
#### Ramiro/vindgroup/CCK-1753-fix-ajuste-reporte-danios
- CCK-1753 HOT FIX: Ajuste al reporte muestra partes en blanco en las tablas de la imágenes

# [v2.6.5.7] - 15 de junio de 2024

##### Golfhub
### dayandi/golfhub/error-redireccion
- Fix redireccion a mercado pago

# [v2.6.5.6] - 13 de junio de 2024

##### VINDGROUP HOT FIX
#### Ramiro/vindgroup/CCK-1752-fix-mostrar-imagenes-reporte-ascendentemente
- CCK-1752 HOT FIX: Ajuste al mostrar las imágenes de reporte del daño.

# [v2.6.5.5] - 12 de junio de 2024

##### KUBOTIX
#### kubotix/qa/v2.7.11.1
- CCK-1658 Ventas externas agregar características y validar clientes por correo y teléfono
- CCK-1641 [Eduardo] Ajuste en carga de productos a una ODC por excel si el producto existe o no
- CCK-1711 Fix Grupos Salvacon "No permitir dar doble clic en el botón guardar" y cambio de inf. del reporte
- CCK-1710 Fix Posibilidad de aplicar descuentos adicionales una vez aplicados individualmente

##### Terrafirme
#### mari/terrafirme/ajustesmv
- Ajustes estéticos a la vista móvil de propiedades individual en donde se hace énfasis en los espaciados entre las secciones de la página.

###### Golfhub
### blue/qa/v2.6.11.1_golfhub
- Vista prepagos y dar de alta cliente (Clever cloud)
- Configurar y comprar paquete
- Devengar visitas desde sitio
- Devengar visitas en clever cloud
- Vista de usuarios, paquetes, vigencia (Clever cloud)
- Enviar correos a usuarios
- Escanear codigo de tarjeta en checkin
- Configurar codigos de tarjeta a usuario

# [v2.6.5.4] - 5 de junio de 2024

##### Buzz
#### blue/qa/v2.6.11.1_buzz
-Guardar clics dados a los diferentes mosaicos con enlaces a otras páginas							
-Guardar clics dados en todos los mosaicos							
-Guardar visitas a perfiles con rango de fecha

##### Blogui
#### blue/qa/v2.6.11.2_blogui
-Implementar tags y likes							
-Vista de perfil publico							
-Conteo de vistas a blogui y tiempo de lectura de blogui							
-Scroll automático al escribir blogui							
-Vista de lectura agregar footer con bloguis relacionados							
-Vista movil lectura, home y perfil publico y privado, header							
-Ocultar imagenes, mantener posibilidad de ver y mantener un buen escalamiento

##### Trece inmobiliaria
#### dayandi/treceinmobiliaria/fix-sitio
-Bajar sombreado de sección "Lo ultimo"
-Agregar snippet <!-- Google tag (gtag.js) --> a todas las páginas del sitio web

### KUBOTIX
#### kubotix/qa/v2.7.10.1
Historias:
CCK-1222
[Elsy] Creación de reporte en excel dinámico por categorías
CCK-1229
[Elsy] Fix encontrado en filtros de reportes de venta
CCK-1142
[Hlib] Limitar fecha de ingresos y egresos históricos al hoy
CCK-1406
[Isra] Funcionalidad para convertir una cotización a una orden de venta
CCK-1656
merge/supervisión/reparación de varias actividades


# [v2.6.5.3] - 31 de mayo de 2024

##### Buzz
#### blue/qa/v2.6.11.1_buzz
- Guardar clics dados a los diferentes mosaicos con enlaces a otras páginas							
- Guardar clics dados en todos los mosaicos							
- Guardar visitas a perfiles con rango de fecha

##### Blogui
#### blue/qa/v2.6.11.2_blogui
- Implementar tags y likes							
- Vista de perfil publico							
- Conteo de vistas a blogui y tiempo de lectura de blogui							
- Scroll automático al escribir blogui							
- Vista de lectura agregar footer con bloguis relacionados							
- Vista movil lectura, home y perfil publico y privado, header							
- Ocultar imagenes, mantener posibilidad de ver y mantener un buen escalamiento

# [v2.6.5.2] - 31 de mayo de 2024

##### Trece Inmobiliaria
#### tanyagu/treceinmobiliaria/fix-redireccion-lugares-populares
- Cambiar nombre de la sección "lugares populares" por "Municipios"
- En esa misma sección usando la versión de dispositivos móviles la única que redirige correctamente es la de Medellín, las demás no envían a su sección correspondiente (probado en iOS y Android)
- En los controles deslizantes de tamaño de área, total construido y rango de precios
1- Cambiar los títulos por Terreno, Construcción y Precio
2- Disminuir el rango de los controles deslizantes hasta 2500 en terreno, 1000 en construcción y en precio hasta 30 millones
- En la sección de "propiedades recientes" cambiar texto por "Lo último"
- En la parte de abajo de las fotografías en esa misma sección donde se encuentra el nombre, precio e iconos tiene una sombra o degradado, esa sombra hacerla más oscura


# [v2.6.5.1] - 27 de mayo de 2024

##### Buzz
#### diegoal/buzz/toggle-conectar-sitio-web
- Se regresa la funcion de toggle "Habilitar sitio web" y toma etiqueta de "Conectar sitio web"

# [v2.6.4.13] - 20 de mayo de 2024

##### Cosical
#### alberto/cosical/fix-carrusel-y-galeria
- Se elimina la sección de carrusel y de galería de fotos.

# [v2.6.4.12] - 17 de mayo de 2024

##### Terrafirme
#### mari/terrafirme/ajustesmv
- Ajustes visuales en la versión móvil para la vista de propiedad individual

##### Leconsultoria
#### redteam/leconsultoria/testing-17052024
- Correciones a los cuestionario 4.1.1, 5.4, 5.4.3 y 12.1

##### Marinos
#### alberto/marinos/mostrar-agotado-al-editar-orden
- Se agrega la leyenda de agotado en aquellos productos que hayan sido marcados como tal al actualizar la orden de compra.


# [v2.6.4.11] - 16 de mayo de 2024

##### Buzz
#### blue/qa/v2.6.9.2_buzz
- Configuración de solo Tarjeta de Presentación (Habilitar o deshabilitar sitio web).
- Opciones de fondos empresariales color solido o degradado.
- Se agregó un color secundario para activarse en los textos de login empresarial siempre y cuando el fondo y el color predeterminado sean iguales o similares.
- Mantener toggle activo en duplicar usuarios							
- Conectar tarjeta por correo en clever cloud

##### KUBOTIX
#### kubotix/qa/v2.7.9.1
- CCK-1271 [Juan] Descuentos generales por monto en el PV
- CCK-1451 [Juan y Rocío] Implementación de funcionalidad de propinas
- CCK-1493 [Rocío y Juan] Implementación de funcionalidad de propinas (parte 2)
- CCK-1595 [Elsy, Ramiro] Supervisión, reparación propinas en punto de ventas y corte de caja
- CCK-1612 [Hlib] Agregar la columna de "PROVEEDOR" de productos a la tabla y archivo de excel en reporte de ingresos

# [v2.6.4.10] - 13 de mayo de 2024

##### Marinos
#### alberto/marinos/limite-articulos-compra
- Limitar a 10 artículos por producto al momento de hacer una compra.

# [v2.6.4.9] - 09 de mayo de 2024

##### Golfhub
#### tanyagu/golfhub/modificacion-horario-reservacion-100524
- Recorte de horario 10 de mayo

# [v2.6.4.8] - 08 de mayo de 2024

##### Marinos
#### alberto/marinos/orden-vacia-correo
- Recibir un correo distinto en caso de que la orden se encuentre vacía.

##### Leconsultoria
#### redteam/leconsultoria/testing-24042024
- Correciones a los cuestionarios 13.1, 9.1, 8.2, 7.1 y 4.1.2
- Correciones a los cuestionarios 8.1.1, 8.1.2, 8.2, 6.1.1 y 6.1.2


# [v2.6.4.7] - 03 de mayo de 2024

##### BLOGUI
#### blue/qa/v2.6.9.1_blogui
- Poder seguir a un escritor/lector							
- Feed de artículos de escritores que sigues
- Carrusel de categorías
- Busqueda y fiiltro de artículos mediante carrusel
- Modificar estado de un artículo
- Botones de imagen, justificar y tipografía van solo en la vista de lectura
- Fix separar botones y ocultar botón de read
- Fix al ocultar imagenes mantener opcion de mostrar dentro del artículo
- Vista de lectura de un artículo
- Fix mantener relación a vista de edición de artículo
- Fix imagenes son escaladas y no deben verse muy grandes
- Vista de perfil de un escritor/lector loggeado
- Cambiar de color entre blanco y negro
- Cambiar de color entre roboto y sans-serif
- Fix se agregó opción de fuente timos para mantener relacion con la vista de edición
- Ajustes al menu y header
- En el menu lateras se agregó una opcion de inició para poder ir al home desde cualquier vista
- Se mantiene funcional la opcion de siguiendo, cerrar sesión e ir al perfil del usuario
- Cuando no se tiene sesión iniciada se implementaron botones en header de iniciar sesión y registrarse
- Si no se tiene sesión iniciada es posible leer artículos

##### KUBOTIX
#### kubotix/qa/v2.7.8.3
- CCK-1427 [Oscar] Dashboard de uso de Kubotix
- CCK-1428 [Brian] Implementación de log de errores automatizado
- CCK-1234 [Brian] Dashboard de rendimiento y uso de Kubotix
- CCK-1550 [Brian y Bryan] Integración de funcionalidades y colocación en módulo de "Soporte"
- CCK-1604 Funciones para llevar información de una instancia a otra

# [v2.6.4.6] - 30 de abril de 2024

##### Golfhub
#### blue/qa/v2.6.9.2_golfhub
- Recorte de horario 1ro de mayo

##### Buzz
#### blue/qa/v2.6.9.1_buzz
- Fix dentro de 'Redes Sociales' la sección de 'Contacto' no muestra configuraciones
- Se agregó configuración desde el Panel de Súper Admin. y Admin. para los textos de los botones 'Guardar Contacto y 'Contáctame'
- Fix logo no aparece en perfil creado en login empresarial
- Cambiar texto de "guardar contacto" por "Metodo de contacto" en redes sociales
- Panel de admin no guarda con acentos o caracteres especiales, ahora se permitir guardar.

##### KUBOTIX
#### kubotix/qa/v2.7.8.2
- CCK-1360 [Elsy/Hlib] Cobro masivo de cuentas/ordenes de venta a cliente tipo corte
- CCK-1485 Supervisión, correcciones e integración de herramienta de cobro masivo de cuentas
- CCK-1561 Mejoras en reporte de punto de venta
- CCK-1596 Rediseño topbar del panel

# [v2.6.4.5] - 29 de abril de 2024

##### Marinos
#### diego/marinos/fix-actualizacion-pedidos
- Solución en la actualización de ordenes tanto en el panel como en los correos

# [v2.6.4.4] - 22 de abril de 2024

##### KUBOTIX
#### kubotix/qa/v2.7.8.1
- CCK-1556 Poder modificar las categorías de los ingresos y egresos que tengan asociado una cuenta por cobrar o pagar

# [v2.6.4.3] - 22 de abril de 2024

##### Foodforlife
#### redteam/ffl/sprint-9
- Nuevo diseño para la vista de Mis Cursos en el sitio web
- Barra de progreso para certificación en la vista de Mis Cursos
- Fix  en la visualización de los videos dentro de los cursos en linea
- Función para poder dar de baja y volver a habilitar cursos y webinars por usuario

# [v2.6.4.2] - 17 de abril de 2024

##### Leconsultoria
#### redteam/leconsultoria/testing-17042024
- Correciones a los cuestionarios 4.1.2, 6.1.2, 7.1 y 13.1

##### Marinos
#### alberto/marinos/fix-correos-vacios
- Correcciones necesarias para evitar el envio de correos vacios y cambios en la forma en que se muestra la información dentro de los correos.

##### KUBOTIX
#### Rama: kubotix/qa/v2.7.7.1
- CCK-1273 [Rocío] Fix en archivos en contabilidad
- CCK-1375 [Carlos y Marco] Registro de ingresos masivos por archivo de excel
- CCK-1478 Supervisión, correcciones e integración de herramienta de carga de ingresos masivos
- CCK-1312 [Rocío y Juan] Desarrollo: carga de productos a una ODC mediante excel
- CCK-1449 Revision, supervision, integracion de carga de detalle de orden por excel
- CCK-1379 [Rocío y Juan] Desarrollo de reporte de punto de venta
- CCK-1486 Supervisión, correcciones e integración de herramienta del reporte de punto de venta
- CCK-1504 HOT FIX: Modal con PDF de cotizacion en ventas no permite hacer scroll

# [v2.6.4.1] - 12 de abril de 2024

#### BLOGUI
#### blue/qa/v2.6.7.2_blogui
-Subir releases a dominio

# [v2.6.4.0] - 12 de abril de 2024

##### Zona Epi
#### alberto/zonaepi/mostrar-nombre-solicitudes-por-sitio
- Poder visualizar el nombre de quien realizo la solicitud mediante el correo genérico al momento de descargar las solicitudes por sitio.

#### BUZZ
#### blue/qa/v2.6.7.2_buzz
- Fix de emergencia Experiencia de usuario card empresarial:register, login, cambio de contraseñas
- Error en el mosaico de tipo video
- "Cambiar el dominio por en ""Conectar tu tarjeta BUZZ"" y encualquier otro lado donde se encuentre.
- "Al crear un usuario nuevo desde Súper Admin no se guarda VCF ni redes sociales.
- No se pueden duplicar usuarios.
- "Cambiar textos de 'Perfil Público' por 'Sitio Web', y ""Perfil Privado"" por ""Tarjeta dePresentación"". (Panel Admin y Panel Usuario)"

# [v2.6.3.9] - 09 de abril de 2024

##### Nadie Distribuye Sitio
#### Mari/nadiedistribuye/archivos-faltantes
- Solución a la falta de animaciones dentro de los carruseles.

#### BUZZ
#### blue/qa/v2.6.7.1_buzz
- Experiencia de usuario  card empresarial: register, login, cambio de contraseñas

##### Zona Epi
#### alberto/zonaepi/escribe-nombre-completo
- Cambiar placeholder a "Escribe tu nombre COMPLETO"
- Error en el mosaico de tipo video

##### Food for life
#### luisra/ffl/barra_progreso_creditos
- Se incorpora el cálculo de créditos por usuario en base a los webinars o cursos en linea validos para certificación.

# [v2.6.3.8] - 05 de abril de 2024

##### DOMTECH
#### blue/qa/v2.6.7.1_domtech
- Fix finalizar visita con pistola qr

##### Vindgroup
#### alberto/vindgroup/fix-folio-duplicado
- Fix para evitar el duplicado de folios en requisiciones
- Permisos al usuario indicado para como especialista de compras visualizar las requis de Visus y Salvacon

##### ZonaEpi
#### alberto/zonaepi/edicion-consumible
- Poder editar los equipos consumibles
- Usuario especial para únicamente realizar solicitud de ropa de trabajo

##### KUBOTIX
#### kubotix/qa/v2.7.6.2
- CCK-1263Ventas externas
- CCK-1337[Carlos y Marco] Visor de ventas externas
- CCK-1345[Oscar] Dashboard de est  adísticas de ventas externas en perfil de cliente
- CCK-1374[Brian y Bryan] Reporte de ventas externas
- CCK-138 Supervisión, reparación e integración de funcionalidades de ventas externas
- CCK-1467HOT FIX Caracteristicas adicionales de producto individual

# [v2.6.3.7] - 03 de abril de 2024

##### Marinos
#### alberto/marinos/cambio_correo
- Cambio de correo debido a bloqueo por parte del proveedor.

##### Nadie distribuye Sitio
#### nadiedistribuye/cambios2deabril
- Fix al sitio de nadie de distribuye


# [v2.6.3.6] - 02 de abril de 2024

##### Food for life
#### alberto/ffl/fix-visualizacion-webinars-inscripcion
- Fix para mostrar correctamente los cursos y webinars al momento de hacer inscripciones masivas e individuales.
##### Nadie Distribuye
#### mari/nadiedistribuye/carpetasAbril
- Fix en la visualización de las secciones de libros, librerias y editoriales, así como en los carruseles.
#### Marinos
#### diego/marinos/eliminar-productos-carrito
- Fix al momento de eliminar productos individuales del carrito hacer la actualización de este.

# [v2.6.3.5] - 27 de marzo de 2024

##### DOMTECH
#### raulem/dometech/correcion_lector_qr
- Fix finalizar visita con lector QR, aceptar folios de 2 cifras o más

##### Zona Epi
#### redteam/zonaepi/sprint-1
- Obtener solicitudes por sitio
- Mostrar asignaciones de consumibles por técnico
- Poder eliminar equipos individuales al crear asignación
- Mostrar nombre de quien realizo la solicitud en el excel

##### Leconsultoria
#### redteam/leconsultoria/testing-redteam/leconsultoria/testing-12032024
- Correciones cuestionario 3.1, 3.1.1 3.2, 4.1 y 4.1.1

##### Nadie Distribuye
#### giovanny/nadiedistribuye/correcciones-sitio-web
- Ajustes visuales al sitio web y nuevas secciones editables.

#### GOLFHUB
#### tanyagu/golfhub/reserva-semana-santa
- Validacion no poder reservar hasta elegir una categoría
- Para los dias 28 y 29 de marzo solo se pueden realizar resevaciones hasta las 4 pm

##### KUBOTIX
#### kubotix/qa/v2.7.6.1
- CCK-1351 Vista desactivar productos masivamente
- CCK-1445 HOT FIX Al descargar el reporte de ventas excel

# [v2.6.3.4] - 26 de marzo de 2024

##### Food for life
#### redteam/ffl/sprint-8
- Rediseño de la landing page de los cursos en linea
- Reacomodo en el panel de los cursos y webinars del más reciente al más viejo
- Envio de correos para recuperar contraseña y de bienvenida al curso.
- Poder archivar cursos a usuarios específicos.

# [v2.6.3.3] - 22 de marzo de 2024

##### KUBOTIX FIX
#### kubotix/fixes/v2.7.6.1
- CCK-1399 HOT FIX: Corte de caja trae las ventas del rango de fecha y no las ligadas al corte
- CCK-1407 [Elsy] HOT FIX: de reporte de ingresos sin datos


# [v2.6.3.2] - 20 de marzo de 2024

##### MARINOS
#### mari/marinos/fixbotonlimpiar
- Ajustes finales al proceso de compra y opciones dentro del carrito de compra.

# [v2.6.3.1] - 19 de marzo de 2024

##### KUBOTIX
#### kubotix/qa/v2.7.5.1
- CCK-1208 Corte de caja (parte 1): Flujo de apertura de caja y proceso inicial
- CCK-1262 [Elsy] Corte de caja (parte 2): Ajustes y establecimiento de cálculos
- CCK-1306 [Brian y Bryan] Corte de caja (parte 3): Ajustes y ligar tickets a un corte de caja
- CCK-1285 [Elsy] Visor de cortes de caja
- CCK-1305 [Elsy] Reporte de ingresos hechos en determinados días o rangos de fecha y con su detalle de cobro
- CCK-1362 HOT FIX Ajustes al realizar devoluciones de una orden de venta
- CCK-1364 Ajustes generales a la apertura de caja, cierre de ventas y corte de caja por usuario


# [v2.6.2.15] - 14 de marzo de 2024

##### VINDGROUP
#### vindgroup/qa/2.7.5.1
- CCK-1371 Despliegue de paquete vindgroup/qa/v2.7.5.1

##### BLOGUI
#### joseal/blogui/creacion-entradas-blog
- Redactar un nuevo artículo front end
- Modo obscuro y modo claro
- Creacion de usuarios
- Ajuste a la vista de home

# [v2.6.2.14] - 13 de marzo de 2024
##### BUZZ
#### blue/qa/v2.6.5.1_buzz
- Fix de emergencia error al guardado de informacion

# [v2.6.2.13] - 12 de marzo de 2024
##### GOLFHUB
#### origin/tanyagu/golfhub/pagos-realizados
- Generacion de reportes de ventas

# [v2.6.2.12] - 12 de marzo de 2024
##### KUBOTIX
#### kubotix/qa/v2.7.4.1
- CCK-1297 FIX de costo en punto de venta
- CCK-1274 Fix de diseño para impresión de ticket de venta en PV y centrar modal
- CCK-1235 [Hlib] Reporte en excel tipo estado de resultados
- CCK-1238 [Elsy] Estado de resultados en PDF


# [v2.6.2.11] - 11 de marzo de 2024

##### FOOD FOR LIFE
#### luisra/ffl/talleres-con-cards
- Rediseño de la landing page de los dropins individuales así como el rediseño de la vista de talleres.


# [v2.6.2.10] - 08 de marzo de 2024

##### ZONA EPI
#### alberto/zonaepi/comentarios-cliente-06032024
- Se hicieron los ajustes en base a los comentarios del cliente: poder visualizar las asignaciones de los equipos genéricos y agregar tallas al producto "Botas Impermeables".

##### NADIE DISTRIBUYE
#### giovanny/nadiedistribuye/conexion-sitio-web-con-panel
- Se implementaron las secciones editables al sitio web de Nadie Distribuye

##### LECONSULTORIA
#### redteam/leconsultoria/testing-08032024
- Correciones al cuestionario 8.1
- Correciones al cuestionario 8.2

# [v2.6.2.9] - 04 de marzo de 2024

##### BUZZ
#### dayandi/buzz/medio-de-contatco-error
- El medio de contacto correo electronico ya no genera errroes

##### KUBOTIX FIX
#### abraham/kubotix/CCK-1311-ajuste-nombres-cabeceras-documento-orden-compra
- CCK-1311 HOT FIX - Ajuste en nombre de columnas del documento PDF que se genera en ordes de compra



# [v2.6.2.8] - 28 de febrero de 2024

##### FOOD FOR LIFE
#### redteam/ffl/fix-cursos-no-se-visualizan
- Hot fix: ajuste para que se visualicen correctamente los cursos en línea desde el sitio del alumno.

##### BUZZ
#### blue/qa/v2.6.4.1_buzz
- Permitir la actualización de logo en Card empresarial
- Error al generar nuevas empresas
- Limpieza de card empresarial (Se eliminan funciones que no son útiles)"
- Fix al botón de redireccionamiento al form de registro empresarial
- Error que ocasionaba un bug en los terminos y condiciones de una Card Empresarial
- Vista para generar trendy cards asocidas a una empresa

# [v2.6.2.7] - 27 de febrero de 2024

##### FOOD FOR LIFE
#### redteam/ffl/sprint-5-v2
- Ajustes a la landing page para coincidir con el nuevo formato y diseño proporcionado por el equipo de food for life, así como las versión para dispositivos móviles.

# [v2.6.2.6] - 23 de febrero de 2024

##### ZONA EPI
#### giovanny/zonaepi/boton-asignar-equipo
- Se agrego la opción de asignar equipo directamente desde el almacen digital.

##### NADIE DISTRIBUYE
#### mari/nadiedistribuye/creaciondecarpetas
- Primera versión Nadie distribuye
- Sitio web: Se modifico la página de inicio agregandole modulos y se agregaron datos reales del cliente

# [v2.6.2.5] - 22 de febrero de 2024

##### ZONA EPI
#### alberto/zonaepi/numeros-serie-genericos
- Se agregaron los inputs para número de serie al momento de agregar un nuevo equipo  genérico.

# [v2.6.2.4] - 19 de febrero de 2024

##### Leconsultoria
#### redteam/leconsultoria/testing-15022024
- Se hicieron los ajustes y correciones a los cuestionarios 6.1.1 y 9.1

##### Food for life
#### redteam/ffl/sprint-5
- Posibilidad de subir un manual individual a cada uno de los cursos y tutorial de uso.
- Barra de navegación con el diseño compartido de figma.
- Revisar funcionalidad de carga masiva via excel para inscripción de usuarios.

##### ZONA EPI
#### alberto/zonaepi/lista-predeterminada-equipos
- Se implemento la función para poder seleccionar de un listado predeterminado de equipos marcas y modelos. (editado) 

##### KUBOTIX
#### kubotix/qa/v2.7.1.1
- CCK-1049 Bitácora de movimientos de ingresos y egresos
- CCK-1134 Bitacora ingresos y egresos v2
- CCK-1143 Mejorar motor de búsqueda en bitácora de ingresos y egresos
- CCK-1165 Ajustes de seguridad en lista de almacenes ordenes de traslado
- CCK-1112 Categorización de ingresos y egresos
- CCK-1223 Categorizacion de egresos e ingresos de pagos y cobros (detallados y no detallados) en cuentas por pagar y cobrar respectivamente
- CCK-1227 Imprimir logo y pie con texto personalizado en ticket del punto de venta
- CCK-1197 Plan de categorización masivo de ingresos y egresos

# [v2.6.2.3] - 16 de febrero de 2024

##### Food For Life
#### redteam/ffl/hotfix-inscripcion-cursos
- Se aplicaron los candados necesarios en las vistas de inscripción individual y masiva de cursos y webinars para solo mostrar los no archivados.

##### KUBOTIX FIX
#### abraham/kubotix/CCK-1254-bloqueo-boton-al-cerrar-venta-punto-venta
- CCK-1254 HOT FIX - Bloqueo de botón al cerrar venta en el PV para evitar transacciones duplicadas

# [v2.6.2.2] - 13 de febrero de 2024

##### VINDGROUP FIX
#### Ramiro/vindgroup/CCK-1239-fix-items-requisiciones
- CCK-1239 HOT FIX - Salvacon: No se pueden agregar ítem a las requisiciones

##### BLOGUI
#### joseal/blogui/recuperacion-de-contrasena
- Creacion de home, register, login
- Restablecer contraseña
- Creacion de usuarios
- Acceso por medio de login

# [v2.6.2.1] - 09 de febrero de 2024

##### Zona EPI
#### alberto/zonaepi/modificacion-titulos-modulos-y-submodulos
- Se realizaron los cambios en los nombres a los títulos y textos solicitados por ENEL dentro del módulo de equipo de protección.

##### BUZZ
#### raulem/buzz/correcion-login-y-recuperar-contra
- Se cambio la forma de recuperacion de contraseña
- Se cambio el texto en el boton de recuperacion de contraseña

##### VINDGROUP FIX
#### Ramiro/vindgroup/CCK-1236-fix-cotizaciones-subtotales
- CCK-1236 HOT FIX - Salvacon: Cotizaciones el total no coincide con los subtotales de servicios o productos

##### EL DESASTRE
#### eduardomo/desastre/boton-datos-adicionales
- Se agregaron validaciones para añadir datos adicionales


# [v2.6.2.0] - 07 de febrero de 2024

##### BUZZZ
#### blue/qa/v2.6.2.4_buzz
- Se libera la implementación de configuración de admin para perfiles empresariales.

##### DOMTECH
#### blue/qa/v2.6.3.1_domtech
- Se genero el historial de visitas del fraccionamiento.

# [v2.6.1.9] - 07 de febrero de 2024

##### DOMTECH
#### raulem/dometech/correcion-lector-qr
- Se permite finalizar una visitar con un membrete de mas de  2 cifras
- Se corigio un error que ocasionaba que el lector de QR no pudiera poner fin a una visita

# [v2.6.1.8] - 31 de enero de 2024

##### Zona EPI
#### alberto/zonaepi/generacion-solicitud-epi-ropa-de-trabajo
- Se crea un nuevo módulo "Solicitudes" para poder realizar la solicitud de equipos de protección y de ropa de trabajo, así como poder ver el histórico de las solicitudes realizadas.

# [v2.6.1.7] - 30 de enero de 2024

##### KUBOTIX FIX
#### abraham/kubotix/CCK-1228-fix-actualizar-precio-venta-al-entrar
- CCK-1228: HOT FIX Precio de venta de productos no se actualiza cuando entra la orden de compra.

##### BUZZ
#### blue/qa/v2.6.2.2_buzz
- Se elimino toggle de usuarios premium de card empresarial
- Se actualizaron las redirecciones a hola.my.buzz
- Se agrego la leyenda powered by buzz
- Se arreglo un bug que al recargar pagina los terminos y condiciones ya no podian ser aceptados. (bug detectado por el equipo)

# [v2.6.1.6] - 23 de enero de 2024

##### VINDGROUP
#### alberto/vindgroup/fix-agregar-requisiciones
- Se realizaron los ajustes necesarios para solucionar los siguientes problemas:
- Impedimento para agregar nuevas requisiciones.
- Error al visualizar las requisiciones que han sigo generadas por el usuario.
- Error en la visualización de los datos dentro de la tab de dashboard de la vista de proyectos.

# [v2.6.1.5] - 18 de enero de 2024

##### VINDGROUNP
#### alberto/vindgroup/fix-vista-proyectos-dashboard-aeros
- Corrección para permitir la correcta visualización de la información en las tabs de aerogeneradores y dashboard de la vista proyectos.	

# [v2.6.1.4] - 17 de enero de 2024

##### KUBOTIX FIX
#### Ramiro/kubotix/CCK-1201-fix-devoluciones-ventas-confi-global-tickets
- CCK-1201: FIX devoluciones de ordenes de venta, configuración global para tickets de venta en PV y archivado en bitacora contabilidad

##### CLEVERCLOUD
- Se agregó la opción de Sistemas de inteligencia articial a los headers.

# [v2.6.1.3] - 15 de enero de 2024

##### Vindgroup
#### alberto/vindgroup/fix-requisiciones-duplicadas
- Se habilito la función para bloquear la página durante el proceso de inserción de requisiciones y de esta manera evitar el duplicado de requisiciones por un doble click en el botón guardar.

# [v2.6.1.2] - 12 de enero de 2024

##### DOMTECH
#### gerardoca/domtech/validar-casas-en-paseos
- Valida que el club, inglesia y rambalas no requieran una numeracion para registrar una visita

##### BUZZ
#### josuema/buzz/fix-redireccionamiento-y-landing-en-movil
- Se agrego la nueva pagina de redireccionamiento de una trendy card
- Se corrigio un error que hacia que el boton contactamen no funcionara
- Se actualizo la fecha del footer de la parte publica del usuario

##### CLEVERCLOUD
#### helena/clever/generación-QR-certificados
- Liberación del generador de certificados para interns.

# [v2.6.1.1] - 09 de enero de 2024

##### Zona Epi
#### alberto/zonaepi/correcion-descargar-archivo-excel
- Se resuelve los problemas que causaban que los archivos excel de las vistas de equipos de protección y equipos en uso no se descargaran de manera correcta, así como los problemas que causaban problemas en el envio de correo y descarga de archivo excel al generar el corte de caja.

# [v2.6.1] - 08 de enero de 2024

##### DOMTECH
#### josuema/domtech/fix-input-qr
- Se permite la terminacion de una visita por medio del lector de QR

# [v2.5.20.3] - 05 de enero de 2024

##### DOMTECH
#### josuema/domtech/ajustes-vistas
- Ahora la cámara para la toma de fotos es la cámara delantera y no la frontal
- Se evita el apileo de imaganes al momento de tomar la segunda foto
- Las visitas son finalizadas correctamente desde el panel de admin

# [v2.5.20.2] - 04 de enero de 2024

##### BUZZ
#### release/v2.5.20.2
- Se agregó el cambio de archivo de los archivos json.
- Fix para que se guarden los mensajes de contacto.

# [v2.5.20.1] - 28 de diciembre de 2023

##### KUBOTIX HOTFIX
#### Ramiro/kubotix/fix-kubotix-compras-reportes
- CCK-1133: HOT FIX Descarga de reportes de distribucion de productos en vista proveedor (excel y PDF)

# [v2.5.20] - 27 de diciembre de 2023

##### KUBOTIX HOTFIX
#### Ramiro/kubotix/fix-kubotix_distribucion
- CCK-1132: HOT FIX - Reparación de estadísica de unidades distribuidas vs cobradas en vista individual proveedor

# [v2.5.19.9] - 27 de diciembre de 2023

##### BUZZZ
#### blue/qa/v2.5.24.2_buzz
- Nuevo background en login de buzz
- Se agrego el formulario de contacto de cliente
- Ajustes al logo de buzz en vista movil

##### KUBOTIX HOTFIX
#### abraham/kubotix/CCK-1131-HOT-FIX-Descarga-de-inventarios
- CCK-1131: HOT FIX Descarga de inventarios

# [v2.5.19.8] - 23 de diciembre de 2023

#####  GOLFHUB
#### alan/golhub/horarios-24-31
- Se agregó horario para el 24 y 31

# [v2.5.19.7] - 21 de diciembre de 2023

##### KUBOTIX
#### kubotix/qa/v2.5.22.1

- CCK-1054: Fixes comentarios CCK-598
- CCK-1059: Aplicar reglas de lógica de negocio y corrección de prácticas en contabilidad
- CCK-1022: Supervisión, arreglos de lineamiento, actualización y permisos descuento en gestor de usuarios
- CCK-1084: Arreglos a partir de observaciones
- CCK-1068: Registro de categorías de ingresos y egresos
- CCK-1083: Subir múltiples archivos en pagos (egresos) de cuentas por pagar
- CCK-1093: Subir múltiples archivos en pagos (egresos) de cuentas por pagar
- CCK-1111: Merge CCK-1083 y CCK-1093 en una rama, hacer supervisión y fixes
- CCK-1052: Implementación de impresión de ticket en punto de venta
- CCK-1080: FIX Al agregar un egreso detallado no se toman en cuenta las devoluciones
- CCK-1082: FIX devoluciones de ventas de productos para descontar las ya cobradas
- CCK-1099: FIX devoluciones de compras de productos para descontar las ya pagadas
- CCK-1101: Quitar opción devoluciones cuando no se puede devolver nada y mejoras en UX
- CCK-1102: FIX devouciones compras y ventas deben tener en cuenta las devoluciones canceladas
- CCK-1104: Fixes y mejoras en procesos devoluciones de compras y ventas
- CCK-1048: Información contable histórica
- CCK-1081: Ligaduras de tablas ingresos y egresos para información histórica contable
- CCK-1128: HOT FIX: Actualización de parámetros personalizables en órdenes de compra (como en ventas)
- CCK-1129: FIX: Campos de control de usuarios en la tabla de productos en inventario y actualización de lineamientos

# [v2.5.19.6] - 19 de diciembre de 2023

##### GOLFHUB
#### gerardoca/golfhubfix-en-panel-de-galería
- Se realiza la implementación de galería
- Se actualizan los horarios de cierra para el día martes 19

# [v2.5.19.5] - 15 de diciembre de 2023

##### BUZZ
#### release/v2.5.19.5
- Fix menu de usuario en configuración de perfil no mostraba textos

# [v2.5.19.4] - 14 de diciembre de 2023

##### BUZZ
#### Josafat/Buzz/FixMosaicos
- fix mosaicos liberacion

# [v2.5.19.3] - 08 de diciembre de 2023

##### BUZZ
#### Josafat/Buzz/Save-Contact
- Se cambio el orden del boton de guardar contacto

##### CLEVERCLOUD
#### alejandroza/clevercloud/fix-mensajes-de-sitioweb
- Ajustes generales a la tabla de mensajes sitio web.

# [v2.5.19.2] - 07 de diciembre de 2023

##### BUZZ
#### Josafat/Buzz/Idiomas
- Implementacion de sitio multidioma

# [v2.5.19.1] - 07 de diciembre de 2023

##### Zona Epi
#### alberto/zonaepi/equipos-genericos
- Nueva vista "Equipos Genéricos", en donde se verán reflejados los equipos "Desechables" que sean agregados desde la vista de "Agregar Equipo" en la pestaña de "Genéricos", para estos equipos solo será necesaria la información de Nombre, Cantidad y el parque al que serán asignados. 
- Dentro de la vista de "Equipos Genéricos" se podrá administrar estos equipos, se pueden asignar a un técnico obteniendo un reporte que se podrá descargar, se pueden agregar más a inventario así como archivar los equipos. De igual manera se podrá descargar un archivo excel con la tabla que se muestra en el panel.

# [v2.5.19] - 04 de diciembre de 2023

##### SUPER SOYA
#### blue/qa/v2.5.23.2_supersoya
- Implementacion de inventario fisico

# [v2.5.18.9] - 28 de noviembre de 2023

##### ZONA EPI
#### alberto/zonaepi/obtener-equipos-caducados-corte-de-cajas
- Nueva funcionalidad dentro de la vista de equipos de protección para generar un archivo con excel con el desglose de los equipos que ya estan caducados o estan próximos a caducar y de igual forma la opción de enviar un correo electrónico a los técnicos que tengan asignados equipos caducados solicitando que se regrese el equipo.

##### CLEVERCLOUD
#### helena/clevercloud/secciones-blog-embed-html
- Se añadieron nuevas secciones de blog para embed y html distintivamente, se agregaron scripts para ciertos embed de twitter e instagram.

# [v2.5.18.8] - 27 de noviembre de 2023

##### CLEVERCLOUD
#### polo/clevercloud/ajustes-sitio-web-clevercloud-mx
- Fix: no se veía la sección 5 en la página principal por que faltaba declarar una variable global
- new: se añadió el tracking “CompleteRegistration” en la página de agradecimiento
- new: header y leftnav con toda la oferta de servicios de clever cloud
- new: se agregaron los costos mensuales de sitio, blog y tienda

##### MARINOS
#### helena/marinos/fix-productos-no-podian-tener-comillas
- Se cambió el tipo de parse para los productos para aceptar todo tipo de caracteres.

# [v2.5.18.7] - 22 de noviembre de 2023

##### Zona Epi
#### alberto/zonaepi/generacion-de-excel-tablas-dentro-del-panel
- Nueva función, descargar archivo excel.
- Se implemento una nueva función dentro de las vistas de "Equipos en Uso" y "Equipos de Protección" para poder descargar la tabla que se visualiza en la plataforma en un archivo excel.

# [v2.5.18.6] - 17 de noviembre de 2023

##### DOMTECH
#### gerardoca/domtech/fix-de-captura-de-foto
- Al abrir la camara para la toma de foto esta debe ser siempre la camara trasera sin importar el dispositivo.
- Al tomar fotos en ocaciones queda abierto el “obturador” el proceso con el botón de continuar presenta fallos
- Al finalizar una visita y poner el folio del QR no lo encuentra
- Registrar la foto en automatico al tomar la segunda foto
- Crear codigos QR de forma manual

##### EL DESASTRE
#### helenaftabraham/desastre/fix-temporal-remisiones 
- Se subió la previa versión de vue y se configuró para que especificamente solo pueda ser leida por la vista de remisiones.

# [v2.5.18.5] - 15 de noviembre de 2023

##### ZONA EPI
#### alberto/zonaepi/modulo-asignaciones-24-10
- Ajustes en el módulo de Asignaciones:
- Vista de "Equipos en Uso": Se hizo un reacomodo de la información mostrada en la tabla, se agregaron campos de control para saber que usuario y en que fecha realizo la asignación. Se agrego un select2 para poder realizar una busqueda por Técnico y se solucionaron los problemas de paginación.
- Reporte de Asignación: Se hizo el cambio en el campo de "Cantidad de EPP/EPC" mostrado en el formato del reporte.

##### CLEVERCLOUD
#### alejandroza/clevercloud/modificacio-de-apis
-  Se identificaron APIs a las cuales era necesario especificar columnas de activo debido a una actualización de bd.

##### CLEVERCLOUD
#### alejandroza/clevercloud/modificacio-de-apis
-  Se identificaron APIs a las cuales era necesario especificar columnas de activo debido a una actualización de bd.

##### CLEVERCLOUD
#### helena/13inmobiliaria/recuperación-data-rama-victor
-  Se removió la confirmación para eliminar imagenes de la galeria de fotos, y se agregó un toast.

# [v2.5.18.4] - 14 de noviembre de 2023

##### KUBOTIX HOTFIX
#### abraham/kubotix/CCK-1072-fix-ingresos-detallados-colocacion-clientes-contemplar-devoluciones
- CCK-1072: HOT FIX Al agregar un ingreso detallado no se toman en cuenta las devoluciones ni en la colocación del perfil del cliente

##### SUPER SOYA
#### blue/qa/v2.5.20.4_supersoya
- Reporte detallado de de ordenes de compra
- Cambios masivos de precios (nuevo modulo)
- Historial de compra a proveedores
- Ajustes manuales

# [v2.5.18.3] - 13 de noviembre de 2023

##### MONDEPOOL
#### gerardoca/mondepool/fix-botón-formulario
- El formulario de contacto en movil es funcional

##### GOLFHUB
#### gerardoca/golfhub/fix-en-error-al-mostrar-horarios
- Los horarios se visualizan correctamente

# [v2.5.18.2] - 10 de noviembre de 2023

##### CLEVERCLOUD SITIO WEB
#### polo/clevercloud/creamos-tu-presencia-en-linea
- Página de venta: creamos tu presencia en línea www.clevercloud.mx 

# [v2.5.18.1] - 09 de noviembre de 2023

##### CLEVERCLOUD POS
#### release/v2.5.17.9
- Se especifico la variable ACTIVO para dos APIs que consultan Ventas de productos que no estan en inventario.

# [v2.5.18] - 08 de noviembre de 2023

##### GOLFHUB HOT FIX
#### gerardoca/golfhub/fix-en-error-al-mostrar-horarios
- Los textos del anuncio emergente ahora se visualizan correctamente

# [v2.5.17.9] - 08 de noviembre de 2023

##### FOODFORLIFE
#### release/v2.5.17.9
- Se removió una llamada a un metodo que no existe en el js dentro de las fechas de cursos.

# [v2.5.17.8] - 07 de noviembre de 2023

##### CLEVERCLOUD
#### release/v2.5.17.8
- Se actualizó la versión de Vue de v2.5.16 a v2.7.14.

##### Zona Epi
#### alberto/zonaepi/modulo-equipos-proteccion-24-10
- Ajustes en el módulo de Equipos de Protección:
- Vista de "Agregar Equipo" se agrego un candado para los campos de fechas haciendo que no se puedan seleccionar fechas anteriores a 1990 así como volver obligatorio la selección del tipo de equipo de protección.
- Vista de "Equipos de Protección" se agrego un nuevo filtro para buscar por el estado de disponibilidad del equipo, se hizo un reacomodo de la información mostrada en la tabla para tratar de que sea más compacta y se agrego una nueva columna "Campos de Control" mostrando la información de "Usuario y Fecha de Creación".

# [v2.5.17.7] - 07 de noviembre de 2023
##### CLEVERCLOUD
#### eduardoma/clevercloud/recuperar-mensajes-de-contacto
- Se creó la vista con la tabla donde se van a visualizar los mensajes de contacto.

##### 13INMOBILIARIA
#### alejandroza/clevercloud/mejora-de-filtro-de-busqueda
- Fix para hacer busqueda por ID, precio, datos clave, entre otros.

##### MARINOS
#### alejandroza/marinos/seccion-editable-direccion
- Se cambió una sección editable.

# [v2.5.17.6] - 03 de noviembre de 2023

##### MONDEPOOL
#### alan/mondepool/hot-fix
- Los formularios de contacto son funcionales
- El logo en vista movil se ve mas grande

# [v2.5.17.5] - 02 de noviembre de 2023
##### PUNTO DE VENTA
#### helena/clevercloud/fix-apis-pos-archivado
- Se especificó en ciertos querys que utilizan el campo activo en un join, a que activo de que tabla se refiere.

# [v2.5.17.4] - 01 de noviembre de 2023
#### DOMTECH
##### helena/fix-release-2.5.17.1
- Restructuración de todo el flujo para la toma de entrada al fraccionamiento.

# [v2.5.17.3] - 31 de octubre de 2023

##### MONDEPOOL
#### jose/equipodebombeo/fixes
#### jose/equipodebombeo/fixes-v2
- Se realizaron ajustes para el sitio de equipo de bombeo y tratamiendo de agua los cuales son:
- Boton de whatsapp
- Tamaño de logo en vista movil
- Correcto funcionamiento al formulario de contacto
- Se quito el icono de yt y se agrego el de tik tok
- Redireccionamiento a whatsapp

# [v2.5.17.2] - 30 de octubre de 2023

#### KUBOTIX
##### kubotix/qa/v2.5.20.1
- CCK-598: Vistas y correos brandeados cómo Kubotix y configurables desde panel
- CCK-1005: Filtros agrupados en cuentas de contabilidad
- CCK-786: Bitácora de movimientos en cuentas
- CCK-1004: Supervisión, correcciones e integración de bitácora de movimientos en cuentas
- CCK-974: Generar un PDF con las devoluciones de una orden de compra (para avalar la nota de crédito).
- CCK-923: Cuentas de fondos de la empresa
- CCK-987: Fix resumen de cuentas por cliente
- CCK-985: Contemplar devoluciones en tab productos
- CCK-988: Exportación del resto de tablas de modales en reporte de contabilidad (formato excel)
- CCK-972: Exportación de movimientos en punto de venta para reporte de contabilidad
- CCK-831: Totales generales y visibilidad de ingresos ligados a cuentas
- CCK-1029: Fixes, integracion y reparación de CCK-831 y CCK-972
- CCK-983: En vista de proveedor se desea ver la cantidad de productos que han entrado vs lo que ha salido.
- CCK-1023: Resumen de cuentas por ejemplares en vista individual del producto (ventas por producto) INVENTARIO
- CCK-1041: Reporte de ventas detallado (punto de venta)
- CCK-843: Vista "Revisar" en cuentas, ingresos y egresos de contabilidad- 

# [v2.5.17] - 20 de octubre de 2023

#### GOLFHUB
##### luishe/golfhub/reservaciones-fix
- Fix al ordenamiento de tabla de reservaciones

#### GRUPO SALVACON
##### eduardoma/vindgroup/fix-para-colaboradores
- Fix a que no se guardaban colaboradores sin seleccionar un puesto.

#### CLEVERCLOUD
##### polo/sitios/depuracion-y-codigos-de-seguimiento
- Se removieron varios sitios web.
- Se agregaron tags para analisis.

# [v2.5.16.8] - 18 de octubre de 2023

#### BUZZ
##### blue/qa/v2.5.19.1_buzz
- Fix que provocaba un error en el login de registro
- Quitar la habilitación de logo de portada
- Fix al aceptar terminos y condiciones que mostraba el boton de guardar al frente

# [v2.5.16.7] - 17 de octubre de 2023

#### KUBOTIX
##### kubotix/qa/v2.5.19.1

- CCK-951: Colocación en clientes
- CCK-947: Reporte de distribución de proveedor en excel
- CCK-984: Distribución en proveedores: se deben poder visualizar los productos aun si ya han sido pagados.

# [v2.5.16.6] - 12 de octubre de 2023

#### NUTRIFIT
##### kevinom/nutrifit/agregar-entrenador
- Se agrego el entrenador solicitado

#### SUPER SOYA
##### gerardoca/supersoya/reporte-detallado-de-compras-entregadas
- Se genero un reporte de historial de compra a proveedores

# [v2.5.16.4] - 10 de octubre de 2023

#### CLEVERCLOUD
##### helena/clevercloud/update-blog
- Se corrigieron errores con las secciones no cargando correctamente.
- Se iniciaron las bases de SEO por articulo.
- Se actualizaron los botones de compartir para abrir el modal de publicacion automaticamente.
- Ajustes en el modulo de blog mostrando un nuevo mensaje al hacer input de una url de youtube y mas formatos permitidos en los de imagenes.

# [v2.5.16.3] - 05 de octubre de 2023

#### CLEVERCLOUD
##### helena/clevercloud/agregar-blog
- Se agregaron las vistas individuales de listado de blog y articulo individual al sitio.
- Se agregaron secciones editables para ciertos elementos de titulos y anuncios.
- Nuevas APIs para blog que siguen los estandares de paginacion y filtros.
- Barra de navegacion adicional para ser usada en vistas de blog.

# [v2.5.16.2] - 02 de octubre de 2023

#### KUBOTIX
##### kubotix/qa/v2.5.18.1
- CCK-902: FIX RECHAZAR ORDEN DE COMPRA CON NUEVO FLUJO
- CCK-778: Ajustes derivados de despliegue en qa v2.5.15.2
- CCK-834: Generar un PDF con las devoluciones para enviar al cliente (tipo nota)
- CCK-912: Pago con transferencia, descuentos en punto de venta y fix estadísitica ventas en proveedor

# [v2.5.16.1] - 29 de septiembre de 2023

#### BUZZ HOTFIX
##### helena/buzz/remover-validaciones-premium
- Se removieron todas las validaciones de que el usuario sea premium o no

# [v2.5.16] - 26 de septiembre de 2023

#### EQUIPOS DE BOMBEO
##### gerardoca/mondepool/ajuste-scroll-horizontal
- En vista movil ahora el sitio tiene una correcta visualizacion
- Numero de telefono y redireccion a mondepool, no aparece las letras con un bg azul.

#### NUTRIFIT
##### kevinom/nutrifit/validacion-reserva-en-paquete
- Se agregó a la navbar la vista de consultas
- Validación que no permite la reserva de un paquete si el usuario no cuenta con sesión iniciada

# [v2.5.15.9] - 22 de septiembre de 2023

#### BUZZZ
##### blue/qa/v2.5.18.1_buzz
- Se elimino la suscripcion PRO.

# [v2.5.15.8] - 19 de septiembre de 2023

#### NUTRIFIT
##### blue/qa/v2.5.18.2_nutrifit
- NUT-89: Agregar dos entrenadores nuevos
- NUT-88: Vista de entrenador no carga correctamente
- NUT-87: Evitar que una consulta puede volver a ser canjeada si la cita de paquete ya fue utilizada

#### KUBOTIX
##### kubotix/qa/v2.5.17.1
- CCK-466: Al dar entrada a mercancía, los auxiliares de almacén NO deberían definir los precios y costos. Debe ser desde COMPRAS
- CCK-837: Devoluciones a proveedor por ordenes de compra
- CCK-833: Reporte en excel de productos que tiene cada cliente
- CCK-829: Cotizaciones en almacén
- CCK-707: Vista de un producto individual
- CCK-634: Filtros en bitácora

# [v2.5.15.7] - 18 de septiembre de 2023

#### BUZZ
##### blue/qa/v2.5.17.1_buzz
- Los perfiles empresariales con acentos ya no generan error al momento de su creacion y respectiva visalizacion
- Las visitas y vistas ya se consideran para la toma de estadisticas (esto es a nivel base de datos por lo que en visual no podran revisarlo)
- Los VCF de los usuarios ya respetan el guardado de correo asignado y no muestra el correo con el que se creo la cuenta.

# [v2.5.15.6] - 14 de septiembre de 2023

#### Huaraches
##### cristianre/huaraches/considerar-subcategoria
- Ahora se pueden cargar archivos de excel con las columnas de subcategoria, segmento y subsegmento
- Al cargar un excel, se agregan automaticamente las caracteristicas especiales: subcategoria, segmento y subsegmento
- Ahora al exportar se crea el archivo de excel con las nuevas columnas de subcategoria, segmento y subsegmento

# [v2.5.15.5] - 07 de septiembre de 2023

#### KUBOTIX HOTFIX
##### abraham/kubotix/CCK-872-fix-piezas-apartadas-inventario-ordenes-venta
- CCK-872: HOT FIX Separación de piezas apartadas en órdenes de venta

# [v2.5.15.4] - 05 de septiembre de 2023

#### BUZZ
##### blue/qa/v2.5.16.1_buzz
- BC-78: Estandarización contadora de visitas.
- BC-94: Switch para activar o desactivar el perfil publico en clever cloud.
- BC-79: Estandarización, información de contacto (fecha de nacimiento).

#### NUTRIFIT
##### blue/qa/v2.5.16.5_nutrifit
- Implementación de reservas con google calendar

#### TORTILLA
##### cristianre/fundacion-tortilla/integracion-2.0 
- Se solucionó el problema de la vista "Reporte directorio" el cual no dejaba ver todos los proyectos asociados a la categoría o ubicación, ahora ya es posible ver los proyectos asociados correctamente
- Se solucionó el problema de la vista "Reporte directorio" el cual mostraba un número erróneo de proyectos asociados
- Se cambió el color de los títulos en la vista de "Reporte directorio"

# [v2.5.15.3] - 04 de septiembre de 2023

#### KUBOTIX
##### kubotix/qa/v2.5.16.1
- CCK-745: Reporte de distribución de productos de un proveedor a clientes de la instancia
- CCK-713: Devolución de cliente, cuando un cliente nos regresa existencias y se afecta la contabilidad
- CCK-801: Al confirmar una orden se quieren colocar los precios y descuentos para poder descargar la orden de venta
- CCK-817: Separar productos "apartados" por ordenes de venta CREADAS y CONFIRMADAS
- CCK-802: FIX carpetas de contabilidad apuntan a directorios incorrectos

# [v2.5.15.1] - 31 de agosto de 2023

#### GOLFHUB
##### blue/qa/v2.5.16.3_golfhub
- GOL-8: En el sitio deben poder publicar eventos
- GOL-42: Error en los horarios de reserva

#### SUPER SOYA
##### blue/qa/v2.5.16.4_supersoya
- SSCC-6: Carga de inventarios en clever cloud
- SSCC-17: Error en las cantidades de compras


#### DESASTRE
##### helena/desastre/creacion-arreglo-de-ventas
- API que imprime un arreglo para obtener las ventas de un periodo, por ahora solo se ejecuta en consola.

# [v2.5.15] - 30 de agosto de 2023

#### KUBOTIX HOTFIX
##### Rama: abraham/kubotix/CCK-802-fix-carpetas-contabilidad-ver-egresos-cxp

- CCK-802: FIX carpetas de contabilidad apuntan a directorios incorrectos

# [v2.5.14.9] - 24 de agosto de 2023

#### BUZZ HOTFIX
##### helena/buzz/fix-agrupador-titulos
- Fix para permitir guardar contenido con el mosaico de titulo.

# [v2.5.14.8] - 23 de agosto de 2023

#### KUBOTIX
##### https://bitbucket.org/codeartmx/cleverpanel-web/branch/kubotix/qa/v2.5.15.2
##### Historias:
- CCK-709: Ajustes para entrega del 17 de agosto y primeros pasos configuraciones (variables) globales
- CCK-301: URGENTE, subir características adicionales de los productos a partir de la carga con Excel
- CCK-587: Estandarización de mensajes y textos
- CCK-413: En el punto de venta debo poder dejar "pedidos" guardados o "canastas" abiertas
- CCK.-712: Reporte de ingresos vs egresos y utilidad para tener el cierre contable por mes
- CCK-677: Filtros del reporte de inventario aplicados por Proveedor, almacén, etc.

#### TORTILLA
##### helena/tortilla/archivar-categorias
- Las categorias de un item del directorio ahora se borran logicamente (Archivado)

#### KUBOTIX (Sitio)
##### helena/kubotix/fix-sito
- Se removió animación del video de la Landing.
- Se arreglaron 2 secciones editables correspondientes a las aplicaciones.
- Se arregló una redirección del header que cambio de id.

# [v2.5.14.7] - 21 de agosto de 2023

#### christopherob/kyoudai/tamaño-carrusel
##### KYUDAI
- Se agregaron nuevas secciones de desarrllos de proyectos

# [v2.5.14.6] - 18 de agosto de 2023

#### SUPER SOYA
##### blue/qa/v2.5.15.1_supersoya
- Ordenamiento de la tabla Kardex como en DASTA
- [REPORTE] Reportes de comisiones no coinciden los días lunes
- Actualización de precio de productos para todas las tiendas

# [v2.5.14.5] - 17 de agosto de 2023

#### BUZZ (CORREGIDO Y APROBADO POR CLIENTE)
##### blue/qa/v2.5.14.7_buzz
- Contador de visitas con dirección IP.
- Switch para activar o desactivar el perfil público.
- El carrusel regresa a su formato original.
- Los mosaicos fueron estandarizados tanto panel de admin como panel de usuario.
- Estandarización del formato de redes sociales de admin con usuario.

# [v2.5.14.4] - 16 de agosto de 2023

#### KUBOTIX
- Se cambió el logo de kubotix del login por uno high res
- Se oculto la mención de Clever Cloud del footer del login.

#### TORTILLA
##### cristianre/fundacion-tortilla/integracion-2.0
##### Panel Clever Cloud:
- Al eliminar un anuncio, el campo de Activo cambia de 1 a 0 para que ya no se muestre el anuncio en la vista
##### Sitio fundaciontortilla.org:
- Se arregló el problema dónde al estar dentro de un proyecto, los recuadros de descripción, mapa y datos se amontonaban
- Se arregló el problema dónde las letras de la descripción del proyecto se salían del recuadro

#### KUBOTIX
##### helena/kubotix/carga-sitio
- Carga de la pagina principal de kubotix
- Se agregó un blog al sitio
- Se agregaron secciones editables de todos los elementos
- Formulario de contacto

# [v2.5.14.3] - 11 de agosto de 2023

#### TRATAMIENTO DE AGUAS
##### blue/qa/v2.5.14.3_mondepool
- Se ha creado la landing page de tratamiendo de aguas del cliente mondepool.

# [v2.5.14.2] - 08 de agosto de 2023

#### KUBOTIX
##### https://bitbucket.org/codeartmx/cleverpanel-web/branch/abraham/kubotix/CCK-702-vista-perfil-estadisticas-cliente

- CCK-392: Vista de un proveedor individual
- CCK-702: Vista de un cliente individual
- CCK-706: FIX: Al trasladar mercancía a un almacén

# [v2.5.14.1] - 07 de agosto de 2023

#### SUPER SOYA
##### blue/qa/v2.5.14.5_supersoya
- SSCC-10: Quitar el ancho automatico de el renderizado de una tabla por uno fijo.
- SSCC-11: Actualizar el formato de fecha en todas las vista de super soya.
- SSCC-15: Quitar las tiendas que están marcadas cómo INACTIVAS y cómo FRANQUICIA.
- SSCC-22: [REPORTE] Correcciones a la vista de carga de facturas SMN.
- SSCC-19: [REPORTE] Las comisiones no estan dando resultados de informacion.

# [v2.5.14] - 04 de agosto de 2023

#### LE CONSULTORIA
##### marcoos/leconsultoria/formato
- Se reemplazaron inputs por selectores en los formularios de creacion de formato y de proyecto
- Se agrego el formato 5.1 ANALISIS RIESGOS_V003 (Identificación del Inmueble)
- Se agrego el formato 5.4.1 ANALISIS RIESGOS INTERNOS_V003 (DeficienciasInstalcionesServicio)
- Se agrego el formato 5.4.2 ANALISIS RIESGOS INTERNOS_V003 (VulnerabilidadInteriorInmueble)
- Se agrego el formato 5.2.1 ANALISIS RIESGOS EXTERNOS_V003 (Agentes Perturbadores)
- Se agrego el formato 5.4.3 ANALISIS RIESGOS INTERNOS_V003 (MaterialesPeligrosos)
- Se agregó el formato 5.3 ANALISIS DE RIESGOS EXTERNOS_V003 (Circundantes)
- Se agregó el formato 6.1 PERSONAS EN EL INMUEBLE_V003
- Se agregó el formato 5.4 ANALISIS RIESGOS INTERNOS_V003 (DerivadosConstrucción)
- Se agrego el formato 7.1 SEÑALIZACION_V003
- Se agrego el formato 8.1 PROGRAMA MANTENIMIENTO_V003 (Areas del Inmueble)
- Se agrego el formato 8.1.1 PROGRAMA MANTENIMIENTO_V003 (Instalaciones)
- Se agrego el formato 8.1.2 PROGRAMA MANTENIMIENTO_V003 (Equipo Dispos. de Seguridad)

# [v2.5.13.9] - 02 de agosto de 2023

#### KUBOTIX
##### https://bitbucket.org/codeartmx/cleverpanel-web/branch/abraham/kubotix/fix-ordenes-compra-inventario
- CCK-701: FIX vista de ordenes por entrar (compras) y por salir (ventas) para funcionar en varias instancias

#### GOLFHUB
##### luishe/golfhub/seccion-pagos-rechazados
- GOL-5: Generar reporte de "pagos rechazados".

#### MARINOS
##### helena/marinos/fix-productos
- Fix en la consulta que nos impedia poder tener productos con comillas o llaves.
- Fix en la galeria de imagenes.

# [v2.5.13.8] - 01 de agosto de 2023

#### DOMTECHT
##### christopherob/domtech/vistas-visitantes-restringidos
- Implementacion para poder agregar el detalle del por que una visita fue restringida del fraccionamiento.

# [v2.5.13.7] - 31 de julio de 2023

#### EL DESASTRE
##### helena/eldesastre/descargar-ticket-y-rfc
- Se añadió un botón de descarga del ticket en formato de imagen, el archivo generado tiene el ID de la orden.
- Se añadieron los datos correspondientes a RFC y mensaje de facturación.


# [v2.5.13.6] - 27 de julio de 2023

#### SUPER SOYA
##### blue/qa/v2.5.14.2_supersoya
- Ajustes en tablas de informacion en clever cloud: https://clevercloudmx.atlassian.net/browse/SSCC-5
- Ajustes en las vista de productos por tienda: https://clevercloudmx.atlassian.net/browse/SSCC-8
- Ajustes en los datos generales de un producto: https://clevercloudmx.atlassian.net/browse/SSCC-9
- Error al visualizar los productos de existencias de una tienda en clever cloud: https://clevercloudmx.atlassian.net/browse/SSCC-3

#### KUBOTIX
##### https://bitbucket.org/codeartmx/cleverpanel-web/branch/kubotix/qa/v2.5.14
###### Historias
- CCK-478: Por default, la tabla de clientes debe cargar de 50 en 50
- CCK-274: Agregar tabla de contactos para un Cliente, un Cliente puede tener varios contactos
- CCK-275: Agregar tabla de contactos para un Proveedor, un Proveedor puede tener varios contactos
- CCK-484: Egresos detallados para cuentas por pagar generadas de una orden de compra
- CCK-428: Corrección de problemas en procesamiento de venta
- CCK-270: Permitir guardar al Cliente con datos mínimos y rellenarlos después (ver con Alonso qué datos mínimos son)
- CCK-271: Permitir guardar al Proveedor con datos mínimos y rellenarlos después (ver con Alonso qué datos mínimos son)
- CCK-397: Traslado entre almacenes, salida de un almacén y entrada a otro, mover existencias, registro en bitácora y validaciones
- CCK-597: Devolución de mercancía por rechazo a orden de venta
- CCK-167: El proceso de entrada/salida de mercancía a partir de una orden de compra/venta debe ser parte de la app INVENTARIO (edited) 

# [v2.5.13.5] - 26 de julio de 2023

#### PEARO
##### Josafat/Pearo/Ajustes
- Fix de las empresas para agregar activos
- Fix error al asignar un activo
- Fix de las empresas en nuevo empleado
- Fix permisos para el acceso al sitio
- Fix en sitio guardar documentos
- Fix error nuevo empleado

# [v2.5.13.4] - 25 de julio de 2023

#### FUNDACION TORTILLA
##### cristianre/fundacion-tortilla/integración
###### Blog:
- Se redujo la opacidad del fade de los artículos de inicio.
- Artículos:
- Se permitió mostrar los campos de Pie de foto, descripción, URL y autor debajo de las imágenes de los artículos.
- Se solucionó el problema de mostrar datos duplicados debajo de las imágenes de los artículos.
###### Sitio en general:
- Se modificaron todos los botones de acuerdo al mockup.
###### Directorio:
- Se reemplazó el logo y se hizo más grande.
- Se agregó el título de "ENCUENTRA PRODUCTOS Y SERVICIOS DE MAÍZ CERCA DE TI EN ESTE DIRECTORIO DEL MAÍZ".
- Se agregó el párrafo de "Selecciona la categoría o ubicación de tu interés para contactar a proyectos del sector maíz".
- Se cambió el background de los campos "Búsqueda", "Categoría" y "Ubicación".
###### Sitio Clever Cloud - Instancia Fundación Tortilla:
- Se añadió el campo para agregar el autor a las imágenes de los artículos.

# [v2.5.13.3] - 18 de julio de 2023

#### ZONA EPI
##### alberto/zonaepi/ajustes-comentarios-clientes-junio-18
- Se agrega la función para que el campo de "Mi Negocio" se autorellene cuando esta habilitada la función de "Recordar Usuario", en caso de que solo se tenga una instancia dada de alta, esta será el que se muestre.
- Se soluciona el buscador dentro de la vista de "Equipos en Uso" no mostraba resultados al buscar por palabra clave.
- Se corrige el proceso para asignar un equipo recién ingresado a la plataforma.

# [v2.5.13.2] - 12 de julio de 2023

#### DOMTECH
##### isaac/domtech/negar-acceso-fraccionamiento
- Opción para poder restringir usuarios de un fraccionamiento.

#### Huaraches
##### diegojohan/huaraches/ajustes-reportes-excel
###### Se trabajó en el modulo "Huaraches" en "Reporte clientes mayoreo" y "Reporte inversiones".
- En cada una de estas vistas se hizo la implementación de la consulta global de todas las sucursales.
- Se implementó un boton lógico que selecciona que tipo de consulta hacer "una sucursal" o " todas las sucursales".

#### LE CONSULTORIA
##### marcoos/leconsultoria/formato
- Elaboración de formato 5.1
- Elaboración de formato 5.2
- Elaboración de formato 5.2.1
- Elaboración de formato 5.3
- Elaboración de formato 5.4
- Elaboración de formato 5.4.1
- Elaboración de formato 6.1

# [v2.5.13.1] - 11 de julio de 2023

#### SUPER SOYA
##### SS-177: isaac/supersoya/SS-177-carga-facturas-XML-Nutrimaniaa-SMN
- Implementación de funcionalidad de carga de facturas a Nutrimania y SMN

#### ZONA EPI
##### alberto/zonaepi/comentarios-cliente-ajustes
- Se agrego un chekbox en la vista de login para iniciar sesión en el panel el cual recuerda el usuario y contraseña con el que se inicia sesión, de esta manera cuando se vuelva a ingregar al panel los campos de usuario y contraseña se rellenan automáticamente.
- Se habilito en los campos de fecha un buscador para ingresar manualmente la fecha.
- Se agrega una vista nueva "Galeria de Fotos" en la cual los usuarios pueden ir cargando fotos de los equipos de protección e irlas nombrando para de esta manera poder por medio del buscador tener acceso rápido a la foto que desea.
- En la vista de "Agregar Equipo" se muestra un nuevo boton el cual da acceso a esta galeria de fotos para poder buscar y seleccionar la imagen deseada y que esta sea la que se le asigne al equipo que se esta registrando.
- Al momento de registrar un nuevo equipo, después de dar click en el botón de guardar se da la opción de asignar de inmediato el equipo, redireccionando a la vista de "Asignar Equipo" con el equipo que se acaba de registrar ya precargado en la vista para solo tener que seleccionar al técnico y asignarlo.
- Se agrega una nueva opción en la vista de "Equipos de Protección" para poder devolver aquellos equipos asignados desde esta vista, el botón "Devolver" redireccióna a la vista de "Devolver equipo" con el técnico el cual tiene el equipo asignado precargado, y con el equipo que se desea devolver ya marcado, todo listo para dar click en devolver.
- En el campo de "Disponibilidad" de la vista de "Equipos de Protección", en caso de que el equipo se encuentre como "Asignado", ahora se muestra el nombre del técnico el cual lo tiene.
- El campo de "Caducado" se cambia por "Por Devolver"
- Se agrega la distinción de EPP Y EPC, la cuál se puede asignar al crear un nuevo equipo o al editar los ya existentes.
- Al momento de asignar equipos de protección, se agrego la condición para que unicamente se puedan asignar equipos del mismo tipo, es decir solo EPP o solo EPC, en caso de que sean EPP no se requiere de fecha de inicio ni de fin, estos campos solo aplican para los EPC.

# [v2.5.13] - 06 de julio de 2023

#### KUBOTIX
### Rama de integración
##### https://bitbucket.org/codeartmx/cleverpanel-web/branch/kubotix/qa/2.5.12.9
## Historias
## Título de la historia
# CCK-305
- Se deben poder agregar ingresos/egresos de forma independiente de las órdenes (de la cuenta xP o xC)
# CCK-389
- Reporte de ventas “pagadas” registradas en el punto de venta
# CCK-398
- Buscador por SKU y Nombre, Filtro por categorías en Punto de Venta. Si coincide un SKU agregar directo al carrito
# CCK-290
- URGENTE: Se deben asociar ¿qué productos me están pagando cuando se hace un pago parcial a una cuenta por cobrar?
# CCK-446
- Cuando la variable view= no tiene valor, se muestra un topnav que no corresponde
# CCK-394
- Cargar datos de cliente, productos y proveedores de El Desastre en DEV y PROD
# CCK-368
- Cargar datos de clientes, productos y proveedores de Challenger en DEV y PROD

#### GOLFHUB
##### blue/qa/v2.5.10.6_golfhub
- GOL-4: Habilitación de anuncio emergente.

# [v2.5.12.8] - 29 de junio de 2023

#### KUBOTIX
##### kubotix/qa/v2.5.12.6
- CCK-294 Las órdenes de compra deben tener un campo "COMENTARIOS".
- CCK-276 URGENTE, agregar columnas Precio de Venta a Público y Descuento (al momento de comprar).
- CCK-277 URGENTE, agregar columnas Precio de Venta a Público y Descuento (al momento de vender).
- CCK-356 Ajustes solicitados por Alonso al PDF de órdenes de compra/venta.
- CCK-295 Las órdenes de venta deben tener un campo "COMENTARIOS".
- CCK-136 Manejo de sesiones en el punto de venta.
- CCK-113 Procesamiento de ventas y reportes de ventas.

#### MARINOS
- Se agregó una condicional que permite que si el 50% de los productos tienen sku, se muestre la columna SKU como principal en lugar de la columna de ID dentro de productos de ecommerce.

# [v2.5.12.7] - 27 de junio de 2023

#### GOLFHUB
##### blue/qa/v2.5.12.1_golfhub
- GOL-6: El sistema calcula la categoría con base en su fecha de nacimiento y género: https://clevercloudmx.atlassian.net/browse/GOL-6
- GOL-16: Las reservaciones del panel debe ordenarse por horas: https://clevercloudmx.atlassian.net/browse/GOL-16
- GOL-17: Implementación de nuevo flujo de reserva: https://clevercloudmx.atlassian.net/browse/GOL-17
- GOL-7: Poner un aviso en sitio y en el correo que se cobrará la diferencia en caso de que su edad no coincida con la categoría: https://clevercloudmx.atlassian.net/browse/GOL-7

#### SUPER SOYA
##### isaac/supersoya/SS-157-tiempos-carga-altos-comisiones-2023
- SS-157: Tiempos de carga alto en los reportes de comisiones 2023: https://clevercloudmx.atlassian.net/browse/SS-157

# [v2.5.12.6] - 26 de junio de 2023

#### KYOUDAI
##### luishe/kyoudai/seccion-aviso-privacidad
- Se agrego la vista de aviso de privacidad
- Se agrego la red social instragam como seccion editable

# [v2.5.12.5] - 22 de junio de 2023

#### APPDEL
##### juanca/appdel-delivery/descarga-template-estructura-clever
- Se creo single page informativa.

#### SUPER SOYA
##### isaac/supersoya/fix-interfaces-ingreso-clever-cloud
- SS-199: Fix en las interfaces de ingreso de clever cloud: https://clevercloudmx.atlassian.net/browse/SS-199

#### FOOD FOR LIFE
##### helena/ffl/nuevo-dominio-cambios
- Cambios para hacer que el login sea la vista principal
- Se redireccionaron varios links y se ocultaron ciertos links de la barra de navegacion y footer.


# [v2.5.12.4] - 22 de junio de 2023

#### ZONA EPI
##### alberto/zonaepi/cotizaciones
-Creación del módulo de Cotización, donde se pueden realizar cotizaciones,
visualizar su contenido, editarlas y eliminarlas, dentro del contenido de la
cotización se pueden agregar más archivos o eliminar los que ya existian,
igual se pueden agregar más articulo o eliminar los previos, en el listado 
de cotizaciones se puede descargar los archivos adjuntos para visualizarlos.

# [v2.5.12.3] - 21 de junio de 2023

#### KUBOTIX
##### CCK-293 - Despliegue de paquete  kubotix/qa/v2.5.13 en: TESTING, QA, PROD
- https://clevercloudmx.atlassian.net/browse/CCK-293
##### Rama de integracion
- https://bitbucket.org/codeartmx/cleverpanel-web/branch/kubotix/qa/v2.5.13
##### Rama: kubotix/qa/v2.5.13
Historias
- CCK-150 Poner logo de Kubotix en leftnav y en login dependiendo del domino
- CCK-105 Inicio de sesión en punto de venta
- CCK-52 Botones en carrito de (+), (-) y (eliminar) para modificar un carrito en punto de venta (Pablo)
- CCK-91 Vista individual de una entrada de mercancía (Jesús)
- CCK-247 Vista individual de una orden de venta
- CCK-77 Cuentas x cobrar, a partir de una entrada a crédito
- CCK-78 Cuentas x pagar, a partir de una salida a crédito
- CCK-182 El folio de las órdenes de compra de mercancía se debe generar en automático
- CCK-278 El folio de las órdenes de venta de mercancía se debe generar en automático
- CCK-168 Ajustes en íconos, módulos y vistas para mejorar la navegación de Kubotix
- CCK-181 Ajustes varios a las vistas de órdenes de compras para mejorar la usabilidad
- CCK-300 Cambio de colores en todo el panel por instancia
- CCK-117 Descargar en PDF el resumen de una entrada de mercancía y salida de mercancía
##### SQL
- https://bitbucket.org/codeartmx/workspace/snippets/aqeKAb
- https://bitbucket.org/codeartmx/workspace/snippets/XEexgB
- https://bitbucket.org/codeartmx/workspace/snippets/BzeEkz
- https://bitbucket.org/codeartmx/workspace/snippets/aqeay9

# [v2.5.12.2] - 20 de junio de 2023

#### GOLFHUB HOT FIX
##### isaac/golfhub/error-alerta-cruze-horarios
- Fix para corregir un error que provocaba que le cruze de horarios de reserva en el sitio web de golhub.


# [v2.5.12.1] - 16 de junio de 2023

#### GRUPO SALVACON
##### francisco/qa/qa_vnd_1.4
Panel Checklist Aerogenerador:
- Ahora es necesario pasar por dos filtros en la revisión del checklist: coordinación y calidad.
- Se agregó un timeline donde permite ver en qué paso de la revisión del checklist va.
- Se agregó el estado del checklist general
- Se modificaron los íconos y cuándo aparecen, se añadieron etiquetas cuando se actualizan las preguntas erroneas.
- Se quitó la sección de incidencias.
- Se cambiaron los botones, ahora se reporta la pregunta y se aprueba.
- Se agregó el status del checklist en la tabla de la vista de aerogeneradores.
Formatos reportes diarios y semanales:
- Se cambió la estructura de los formatos en el panel y en el sitio, se agregaron campos y se hicieron modificaciones a los existentes.
Requisiciones:
- Se cambió la regla para poder editar una requi, ya se puede editar si la requi está aceptada o cancelada, se envía una notificación al autorizador y se cambia su status a pendiente para que se pueda volver a aceptar o rechazar.
Panel Checklist Aerogenerador:
- Ahora es necesario pasar por dos filtros en la revisión del checklist: coordinación y calidad.
- Se agregó un timeline donde permite ver en qué paso de la revisión del checklist va.
- Se agregó el estado del checklist general
- Se modificaron los íconos y cuándo aparecen, se añadieron etiquetas cuando se actualizan las preguntas erroneas.
- Se quitó la sección de incidencias.
- Se cambiaron los botones, ahora se reporta la pregunta y se aprueba.
- Se agregó el status del checklist en la tabla de la vista de aerogeneradores.
- Se dio funcionalidad a los botones de borrado en las imágenes de un Checklist.
- Se agrego y dio funcionalidad a un botón de borrado para videos de evidencia en Checklist.
- Se agregaron alertas para indicarle al usuario cuando una evidencia fue eliminada con exito.
- Se habilito el área de carga de evidencias para subir más de una evidencia a la vez.
- Se habilito el área de carga de evidencias para que se puedan subir imágenes y videos al mismo tiempo.
- Ahora cada vez que se sube una evidencia o se borra una la página no se recarga y las evidencias subidas o borradas van desapareciendo o pareciendo esto según sea el caso.
- Se ajusto el maquetado de las evidencias para que se vallan acomodando acorde al espacio donde se muestran y acorde a la cantidad de evidencias.
- Se coloco un texto que ayuda a identificar más fácil imágenes y videos.
- Restructuración de base de datos en cotizaciones para poder agregar o eliminar páginas, se aplicó estos cambios al crear una nueva cotización al igual para el guardado de ello, se aplicó estos cambios adaptándolo a los datos que ya se tenían.
Sitio cliente:
- Ahora es posible visualizar todos los aerogeneradores intervenidos desde el apartado 'reportes' en la pestaña de 'Aerogeneradores Intervenidos'.
- Contaremos con una tabla que nos indicará el servicio, Aerogenerador, Fabricante, Modelo, Contratista, Fecha de revisión( será la fecha donde el técnico por ultima vez modifico el checklist), Estado, Acciones.
- En la columna 'Estado' podremos ver si el checklist es 'Ok' o 'No Ok'.
- En la columna 'Acciones' encontraremos un botón que nos ayudara a acceder al checklist del aerogenerador listado en la tabla.
- En caso de que la columna 'Estado' muestre que el cheklist es 'No Ok' veremos que en la columna 'Aerogenerador' se nos mostrara el nombre en negritas que al pulsar el elemento se nos redireccionara a una ventana donde se podrá ver la mas informacion acerca del punto del checklist donde el técnico coloco el 'No Ok'.
- El calculo de horas en reporte semanal fue actualizado, ahora coincide con el generado en el panel de clever.
- El calculo de horas en reporte diario fue actualizado, ahora coincide con el generado en el panel de clever.
- Ajustes al agregar un solicitante de una cotización ahora se puede crear un solicitante, aunque ya tenga acceso al sitio mediante su correo en el caso que el usuario haya sido archivado y se cree un nuevo solicitante con el mismo correo se desarchivara el usuario y se vinculara con el solicitante.
- Se realizaron ajustes al archivo PDF del checklist para adaptarlo al formato requerido por el cliente.
- Se realizo un FIX para que las cotizaciones se imprimieran correctamente.

# [v2.5.12] - 15 de junio de 2023

#### SUPER SOYA
##### blue/qa/v2.5.11.2_superSoya
- SS-142: Los reportes de ventas por unidad no estan arrogando datos correctos: https://clevercloudmx.atlassian.net/browse/SS-142
- SS-160: Evitar la descargas de las interfaces en el pago a proveedores: https://clevercloudmx.atlassian.net/browse/SS-160
- SS-158: Interfaz de pago a proveedores debe separarse a INTERBANCARIAS Y PROVEEDORES: https://clevercloudmx.atlassian.net/browse/SS-158
- SS-159: Ordenamiento de interfazes de pago: https://clevercloudmx.atlassian.net/browse/SS-159

#### TERRAFIRME
##### helena/terrafirme/remover-restriccion-telefono
- Se removieron las reestricciones de necesitar un telefono para mandar el formulario.
- Se trabajó en la API para que si se manda el ocasional valor de empresa en lugar de apellido, se asigne la variable necesaria.

# [v2.5.11.9] - 14 de junio de 2023

#### CLEVERCLOUD
##### helena/clevercloud/pixel-google-y-correos
- Se instala pixel de google para campaña de venta de servicios de desarrollo de software.
- Se arregló el servicio de envio de correos.

#### TERRAFIRME 
##### helena/terrafirme/fix-emails-contacto
- Se arregló el servicio de envio de correos.

# [v2.5.11.8] - 09 de junio de 2023

#### SUPER SOYA
##### isaac/supersoya/interfaz-ingresos-en-interfaces-autogeneradas
- SS-145: Implementacion de interfaces de ingresos en las interfaces autogeneradas: https://clevercloudmx.atlassian.net/browse/SS-141

#### BLEIDI
##### noemide/bleidi/fixes-sitio-web
- Ajustes en el title del proyecto
- Ajustes en el texto principal del banner

#### TESSELUM
##### helena/tesselum/cambios-reunion
- Cambios pendientes del sitio.

# [v2.5.11.7] - 08 de junio de 2023

#### ZONA EPI
##### alberto/zonaepi/fix-vista-proveedores
- Correción en la vista de proveedores para igualar con el standar de clever
- Agregar buscador a la vista y agregar vista para agregar proveedor (edited) 

# [v2.5.11.6] - 07 de junio de 2023

#### BUZZ
##### blue/qa/v2.5.10.3_buzzHotFix
- Se corrigió un error que hacia que el mosaico de WhatsApp rompiera el panel de configuración de usuarios.
- Se corrigió un error que hacia que el redireccionamiento del form de card empresarial no apuntara correctamente al login/access.

# [v2.5.11.5] - 07 de junio de 2023

#### ZONA EPI
##### alberto/mantenimiento-archivo-adjunto
- Adjuntar archivos para mandar a mantenimiento/retorno de mantenimiento/baja de equipo es ahora opcional.
- Se implementó la función de correo de bienvenida y restauración de contraseña al crear un nuevo usuario
desde superadmin.
- Se agregó el nombre del usuario al que se le estan editando los permisos en el modal de "Permisos de Usuario".

# [v2.5.11.4] - 05 de junio de 2023

#### GOLFHUB
##### isaac/golfhub/error-reservas-golfhub
- Hot fix que permite la correcta reservacion en el sitio web de golfhub

# [v2.5.11.3] - 05 de junio de 2023

#### KUBOTIX
##### kubotix/qa/v2.4.10.1
- CRUD para registro de categorías
- CRUD para registro de almacenes
- CRUD para registro de productos individuales
- Entrada de mercancía individual por producto
- Implementación de bitácora de movimientos en el inventario
- Funcionalidad para carga masiva de productos (excel)
- Resolución de problemas al cargar un excel masivamente (Por incidencias)
- Gestor de proveedores (CRUD)
- CRUD para ordenes de compra de mercancía
- Funcionalidad para cargar detalle de productos a una orden de compra
- Función ejecutar "Dar entrada" a orden de compra
- CRUD para ordenes de venta de mercancía
- Funcionalidad para cargar detalle de productos a orden de venta
- Función ejecurar "Dar salida" a orden de venta
- Filtros en vistas aplicados en background
- Nuevo estándar de paginación de tablas en tiempo real
- Registro de venta básica en punto de venta
- Gestor de clientes (CRUD)
- Fixes de mensajes y estilos en modal de clientes (edited) 

# [v2.5.11.2] - 01 de junio de 2023

#### ZONA EPI
##### alberto/zonaepi/correciones-presentacion-go-live
- Correción de modulos asignados a nuevo usuario y contraseña por default Enel2023

# [v2.5.11.1] - 01 de junio de 2023

#### ZONA EPI
##### alberto/zonaepi/vista-superadmin-mas-de-un-parque
- Se implementaron las funciones para poder administrar más de un parque.
- Se agrego el Módulo de Superadmin en el que se puede dar autorización para administrar parques.
- Se creo el usuario Superadmin.

# [v2.5.11] - 29 de mayo de 2023

#### SUPER SOYA
##### isaac/supersoya/modicacion-columnas-numero-ticket-numero-ventas
- Se agregaron dos columnas a los reportes de comisiones 2023 dichas columnas son No. de tickets y No. de articulos.

# [v2.5.10.9] - 24 de mayo de 2023

#### ZONA EPI
##### alberto/zonaepi/condiciones-para-mostrar-info
-Se realizaron los ajustes necesarios para que en cada vista que se acceda, el usuario unicamente visualice la información
del parque al que este asignado.

#### FOOD FOR LIFE
##### vero/ffl/ajustes-inscripcion-qr-whatsapp
- Panel: se agregó el campo de link de whatsapp para los webinars.
- Se genera un QR a partir del link de whatsapp y se guarda como imagen.
- Sitio: se agregaron botones para unirse al grupo de Whatsapp (WhatsApp Web y QR).
- El botón de ver curso se habilita hasta que presionan y validan que ya están en el grupo.
- Se muestra en el panel si han ingresado o no al grupo en la vistas de inscripciones recientes e inscripciones por fecha de curso.

# [v2.5.10.8] - 23 de mayo de 2023

#### MONDEPOOL EQUIPO DE BOMBEO
##### miguelan/mondepool/ajustes-logo-equipo-de-bombeo
- Logo de navbar actualizado a mayor tamaño.

#### BLEIDI
##### juanca/bleidi/fixes-en-sitio-web
- Ajustes visuales en diseño al sitio web

# [v2.5.10.7] - 22 de mayo de 2023

##### GRUPO SALVACON
###### Ramiro/qa/qa_vnd_1.4
- Los campos de "Rubro de Gasto" y "Nuevo" pasaron de ser llenados por el solicitante de requisición al comprador.
- Se agrego el campo de "Moneda" al momento de crear una cotización.
- Se habilito la opción para borrar items en la vista de "Nueva Requisición".
- Se cambio a alfanumérico el campo de "Código" en nueva requisición.
- Se dio funcionalidad a los botones de borrado en las imágenes de un Checklist.
- Se agrego y dio funcionalidad a un botón de borrado para videos de evidencia en Checklist.
- Se agregaron alertas para indicarle al usuario cuando una evidencia fue eliminada con exito.
- Se habilito el área de carga de evidencias para subir más de una evidencia a la vez.
- Se habilito el área de carga de evidencias para que se puedan subir imágenes y videos al mismo tiempo.
- Ahora cada vez que se sube una evidencia o se borra una la página no se recarga y las evidencias subidas o borradas van desapareciendo o pareciendo esto según sea el caso.
- Se ajusto el maquetado de las evidencias para que se vallan acomodando acorde al espacio donde se muestran y acorde a la cantidad de evidencias.
- Se coloco un texto que ayuda a identificar más fácil imágenes y videos.
- Restructuración de base de datos en cotizaciones para poder agregar o eliminar páginas, se aplicó estos cambios al crear una nueva cotización al igual para el guardado de ello, se aplicó estos cambios adaptándolo a los datos que ya se tenían.

# [v2.5.10.6] - 22 de mayo de 2023

#### NUTRIFIT
##### blue/qa/v2.5.9.2_nutrifit
- Visualizar reservaciones si el usuario esta registrado al iniciar sesión.
- Agendar reservaciones en google calendar.

#### TORTILLA
##### juaned/tortilla/integracion_fixes
- Ajustes en la contabilidad de categorías del directorio que se tienen.
- Añadido del informe anual 2022 en vista de NOSOTROS.

# [v2.5.10.5] - 19 de mayo de 2023

#### EL DESASTRE
##### diegojohan/el-desastre/incidencias-sprint-8
- Se corrigió el asociar productos a inventario
- Cuando se abre una remisión para modificar aparece la fecha de hoy y no cuando fue creada por primera vez
- El plazo no tiene que ser obligatorio. Es opcional.
- En remisiones, revisar las fórmulas porque aparecen las ganancias en porcentaje negativo
- Agregar opción para ordenar por vendidos
- Los nombres de las columnas se deben seguir viendo al bajar los datos
- Revisar porque aparecen números negativos en los restantes
- Revisar los cálculos de restantes y vendidos.
- Revisar las devoluciones, en la remisión no se reflejan
- Ponerlo como columnas (ISBM, Título, autor, editorial)

#### SUPER SOYA
##### blue/qa/v2.5.9.1_superSoya
- Fix para poder relacionar facturas en la programacion de pagos.
- Release ahora se pueden visualizar la cantidad de tickets y ventas por vendedor en el nuevo estandar de comisiones 2023.
- Agregar interfaces de pago de pago a proveedores (edited)

#### ZONA EPI
##### alberto/zonaepi/agregar-fotos-para-epp-epc
- Se implemento la opción de agregar una imagen para mostrar de cada equipo de protección
- Ahora se puede adjuntar documentos al dar de baja un equipo o al mandarlo a mantenimiento

#### MENGUZ
##### helena/menguz/pixel-menguz
- Se agregó un tracker en una etiqueta tipo script que compartieron via whatsapp.

# [v2.5.10.4] - 18 de mayo de 2023

#### NUTRIFIT
##### blue/qa/v2.5.8.8_nutrifit
- Consumo de horarios de entrenadores en vista de consultas.
- Guardado de citas por medio del flujo de reservacion.
- Visualizar citas agendadas, siempre y cuando el usuario este previamente registrado.

#### GOLFHUB
##### blue/qa/v2.5.8.9_golfhub
- Menu y vista de restaurant.
- Iconos de whatsapp.
- Modal con los horarios de servicio.
- Ahora las imagenes del banner principal se actualizan correctamente.

#### FOOD FOR LIFE
##### helena/ffl/correccion-nom-archivos
- Se cambiaron algunos nombres de archivos y extensiones porque en live no cargaban correctamente en el congreso.

# [v2.5.10.3] - 12 de mayo de 2023

#### TAGO
##### isaac/tago/solucionar-bugs-sitio-web
- Se corrigió un error en los cupones de pago.
- La vista individual de los productos muestra un carrusel de productos seleccionados.
- Fix en las secciones de blog que ahora permiten visualizar correctamente el contenido en su vista individual.

#### ZONA EPI
##### alberto/zonaepi/bitacora-mantenimiento-equipos
- Se agrego el campo de ID Colaborador a los formularios de información de colaboradores
- Se modifico el logo de los reportes que se generan al de Enel
- Se cambiaron los buscadores de colaboradores y equipos para ser asignados o devueltos
- Se creo una nueva vista de bitacora de mantenimiento para poder visualizar los envios a mantenimiento,
retorno de mantenimiento y bajas de equipo.
- Poder dar de baja un equipo sin tener que pasar por mantenimiento
- Nuevo formulario de retorno de mantenimiento con observaciones y archivo

#### GRUPO SALVACON
##### alberto/vindgroup/ajustes-requis-buscador-y-reporte
- Se corrigió el buscador en la vista de "Listado de Requisiciones"
- Se corrigió el campo de "Comprador" en los reportes generados en requisiciones

# [v2.5.10.2] - 10 de mayo de 2023

#### FOOD FOR LIFE
##### helena/ffl/enviar-correos-a-pagados
- Se aplicó una condicional para que los correos que se manden al insertar o actualizar documentos adjuntos, solo se manden a usuarios con inscripciones pagadas.

#### GRUPO SALVACON
##### Ramiro/qa/qa_vnd_1.3
- Se modifico el algoritmo del calculo de horas en reporte diario, ahora las horas stand by nuevamente sirven para calcular el tiempo transcurrido de una Jornada diaria de un técnico mas no contaran como hora efectiva o extra.
- Se modifico el algoritmo del calculo de horas en reporte semanal, ahora una vez se alcanza la jornada semanal de 47:30 horas las horas stand by únicamente contaran como horas stand by, las duración de actividades diferentes a stand by y hora de comida serán contabilizadas como hora extra. También ahora la sumatoria del total de horas se hace de manera adecuada.
- Se realizo un fix que impedía que se mostrara la información del contacto.
- Se realizo un fix que impedía que se guardara una cotización.
- Se agrego un campo que determina si se trabajara con wtg o por horas hombres.

# [v2.5.10.1] - 09 de mayo de 2023

#### MONDEPOOL EQUIPOS DE BOMBEO
##### alan/mondepool/fixes-feedback
- Se agrego la opcion de pisicinas en la navbar del sitio web.
- Se cambio la palabra "acerca de" por "nosotros".
- Se agrando el tamaño del logo de la navbar.

#### SUPERSOYA
##### blue/qa/v2.5.8.7_supersoya
- Fixes en los calendario custom range que hacia que la fecha mostrada fuera del año 2022

#### BUZZ
##### blue/qa/v2.5.8.6_buzz
-Degradado personalizado al formulario de registro.
-Visualizador de vista previa de degradado personalizado.
-Actualización de datos en la card empresarial.
-Envió de correos en un formulario custom.

#### GOLFHUB
##### isaac/golfhub/ajuste-horario-10-mayo
- Ajustes en los horarios por el 10 de mayo

# [v2.5.10] - 08 de mayo de 2023

#### SUPER SOYA
##### isaac/supersoya/error-programacion-pagos-cuentas-por-pagar
- Ahora el total en programacion de pagos y pago a proveedores es el correcto y no existe diferencia en los totales

#### EL DESASTRE
##### helena/desastre/fix-remisiones
- Fixes para permitir que al actualizar o añadir un elemento en existencia a una requi, se actualicen y coincidan los valores con inventario.

# [v2.5.9.9] - 08 de mayo de 2023

#### GRUPO SALVACON
##### alberto/vindgroup/select-persona-autoriza-rh
- Fix: el select que para escoger la persona que autoriza dentro de la información del colaborador ya guarda correctamente
la opción escogida.
- Fix: el select para el puesto tenía el mismo error y también fue corregido
- Ya se ven reflejados los cambios al momento de crear una nueva requisición y de visualizar la información del colaborador.

# [v2.5.9.8] - 05 de mayo de 2023

#### GRUPO SALVACON
##### Ramiro/qa/qa_vnd_1.2
- Se implemento una alerta de confirmación al querer salir de la vista de "Nueva Requisición" para así
evitar perder el avance en caso de dar click erroneamente.
- Se habilito la opción de ingresar de un solo click la cantidad de items deseados para no tener que agregar
de uno en uno y de esta manera agilizar el proceso.
- Bug fixes en la visualización de la información de los datos generales de un proyecto
- Modificación en el cálculo de horas extra en reporte diario y semana, ahora las horas
stand by no contaran ya como hora extra.
- En la vista de encargados al agregar un nuevo o editar un encargado se agregó un campo para vincular los encargados con un cliente.
- Se corrió la visualización de parque eólico al actualizar los datos generales de la cotización.
- Se agrego un campo para la selección de tipo de cambio (moneda).
- Los datos de redactor del documento se llenan dinámicamente del usuario que la crea en la vista de datos generales.
- Se removió campo de cargo solicitante de cotización y se movió al módulo de datos generales.
- Se aplico un tamaño para las imágenes del reporte además de mostrar esta información en la parte inferior.
- Se aplicaron cambios donde al seleccionar un cliente el campo de encargado debe de mostrar un listado de encargados que estén relacionado con el cliente.
- Al formulario de agregar un encargado nuevo se le agrego un campo de clientes para agregarle la relación con el cliente.
- Se agrego un nuevo campo para seleccionar al solicitante dependiendo del cliente seleccionado además de un campo para agregar nuevos solicitantes.

#### FOOD FOR LIFE
##### helena/ffl/nueva-pag-congreso
- Se creó en la totalidad la pagina del congreso en base a los mockups compartidos
- Se configuró el calendario con las fechas indicadas
- Se agregaron los logos de las empresas en el carrusel
- Se agregaron los ponentes en su respectivo carrusel
- Se configuraron ciertos estilos para ser responsivos y trabajar bien en movil

# [v2.5.9.7] - 04 de mayo de 2023

#### GRUPO SALVACON
##### alberto/vindgroup/quick-fix-compradores
- Se modificaron las empresas de las cuales visualizan las requisiciones los compradores

# [v2.5.9.6] - 03 de mayo de 2023

#### TAGO
##### blue/qa/v2.5.8.5_tago
- Se implementaron secciones editables en el sitio web
- Ajustes que que permiten una correcta visualización en dispositivos móviles.
- Implementación de cupones.
- Implementación de costo de envio.
- Formulario de contacto.
- Ajustes en navbar y redireccionamiento de vistas del sitio web.
- Templates de confirmacion de correo.

#### MONDEPOOL
##### alan/mondepool/updatenavbar
- Se agrego la opcion de visitar el sitio de equipos de bombeo desde mondepool.

#### CLOUDIA
##### blue/qa/v2.5.8.7_cloudia
- Nuevos cambios de elementos hardcoded por dinámicos con vue en la vista.
- Implementación básica (concepto) de ventanilla de cobro.
- Cálculo de sobtotal y conteo de productos.
- Implementación del servicio de procesamiento de la venta.
- Validaciones de seguridad a nivel de front y de API para mantener integridad de las ventas.
- Manejo de transacciones para asegurar la venta.

# [v2.5.9.5] - 02 de mayo de 2023

#### NUTRIFIT
##### blue/qa/v2.5.8.3_nutrifit
- Implementación de modulo de citas con instructores e interfaces
- Registro de instructores CRUD
- CRUD para la gestión de horarios de instructores

#### MONDEPOOL EQUIPOS DE BOMBEO
##### josuema/mondepool/ajustes-a-sitio-web
- Ajustes en la navbar de navegacion.
- Al dar clic en las opciones de la navbar estas diriguen a esa seccion del sitio web.
- e agregaron nuevas secciones editables para el numero de telefono.
- Se actualizo información del footer.
- Se ajustaron para una mejor visualizacion los modales de los proyectos.

#### FOOD FOR LIFE
##### erick/ffl/ajustes-landing-page
- Se cambió texto a Inscribirme al programa y ancho de banner
- Se cambió la forma de la foto a circular
- Ajustes a la sección de precios en valores y colores
- Se creó la nueva sección "Para tomar el primer paso"

#### BUZZ
##### blue/qa/v2.5.8.4_buzz
- Fix a un error en el mosaico de tipo whatsapp
- Los logos del form de una card empresarial ahora se visualizan correctamente en dispositivos moviles
- Preolader para evitar el duplicado de mosaicos cuando estos esten teniendo un tiempo de carga alta

#### EL DESASTRE
##### diegojohan/el-desastre/kardex-en-inventario
- Ya se pueden devolver libros de una remisión a proveedor.
- Ya se tiene un registro completo de las ventas por remisión asociando la venta de un producto a su remisión.
- Se ajustó correctamente los contadores de títulos y ejemplares en una remisión.
- Se añadió el campo fecha de documento en una remisión y se quitó la hora en el formato de fecha.
- Ya se pueden usar letras en el código del documento de una remisión.
- Reestructuración de tabla de productos en remisión.
Se agregó  la columna Plazo en la remisión.

# [v2.5.9.4] - 29 de abril de 2023

#### BUZZ
##### josuema/buzz/mosaico-pdf-toma-imagen-vacia
- Se resolvió un error que provocaba que se guardaran imágenes incorrectas en mosaicos con el campo imagen vacio.

#### ZONA EPI
##### green/qa/v2.5.3_zonaepi
- Se implementaron las funciones para poder editar la información de los proveedores y eliminarlos si asi se desea.
- Fix al momento de editar a los colaboradores donde no se mostraba la información de su Area, Puesto y Planta.
- Se implementa el poder asociar un proveedor con un parque y el definir si el proveedor es de compras y mantenimiento.
- Al momento de mandar a mantenimiento un equipo y en el caso de que este este previamente asignado a un colaborador,
se le envía medio correo electrónico una notificación al colaborador solicitando devolver el equipo.


# [v2.5.9.3] - 25 de abril de 2023

#### BUZZ
##### blue/qa/v2.5.7.2_buzz
- Fix que corrige que un mosaico no se visualice correctamente en dispositivos moviles.
- Fix que corrige que los correos del mosaico de contacto no se corten por un limite de caracteres.

# [v2.5.9.2] - 21 de abril de 2023

#### ZONA EPI
##### alberto/zonaepi/status-de-mantenimiento
- Se habilito la opción de mandar a mantenimiento un equipo sin importar cual sea su status actual
- El equipo que se encuentra en mantenimiento tiene las opciones de dar de baja el equipo o de marcar su retorno de mantenimiento
- En caso de darlo de baja se deshabilita y ya no se muestra en el listado de EPP/EPC
- Se habilito la vista de proveedores donde se muestra un listado con la información general de los proveedores
- Se tiene la opción de agregar manualmente más proveedores a través de un modal para llenar la información

# [v2.5.9.1] - 21 de abril de 2023

#### SUPER SOYA
##### abraham/supersoya/columnas-adicionales-tiendas
- Se agregaron tres columnas en la lista de tiendas con la siguiente información:
	- Dia de ultima venta.
	- Numero de tickets vendidos.
	- No. de artículos vendidos.

#### GRUPO SALVACON
##### helena/vindgroup/remover-reenvio-correo
- Se comentaron 2 validaciones que hacia que se pudiese enviar el correo nuevamente cuando se cotizaba, en espera de solificar el  comportamiento esperado.

# [v2.5.9] - 19 de abril de 2023

#### GRUPO SALVACON
##### helena/vindgroup/correcciones-correo-coti
- Se corrigió una validación que hacia que no se pudiesen enviar correos
- Se agrego una validación para que permite volver a enviar el correo al editar los datos generales o en el creador de cotización.
- Los usuarios de empresas ahora se crean como usuarios activos.

# [v2.5.8.9] - 19 de abril de 2023

#### HUARACHES
##### vero/huaraches/integracion
- Ajustes al módulo de devoluciones
- Reestructurado del excel que se descarga en el reporte de ventas
- Corrección de la fórmula para el cálculo del reporte de inversión y utilidades

# [v2.5.8.8] - 18 de abril de 2023

#### GRUPO SALVACON
##### alberto/vindgroup/problemas-en-reporte-listado-requisiciones
- Se corrigieron los errores relacionados con la visualización del logo de la empresa correspondiente con cada reporte
de requisiciones que se generaba.
- Ya no se visualizan en los campos de "Codigo, Precio e Importe" valores como "null o nan".

#### FOOD FOR LIFE
##### helena/ffl/fix-pop-up
- Se arregló una inconsistencia que existía al llamar a dos clases iguales en archivos diferentes, que hacía que mostrará un pop-up aunque este estuviese desactivado.

# [v2.5.8.7] - 17 de abril de 2023

#### BUZZ
##### blue/qa/v2.5.5.3_buzz
- Se implemento el CRUD para el borrado, edición y creación de empresas que cuenten con una Card empresarial.
- Los logos del formulario de una card empresarial es completamente editable.
- Se agrego el logo a la empresa de card empresarial.
- El formulario de registro de una empresa genera exitosamente el perfil empresarial.
- Se agrego un botón que permite habilitar o inhabilitar el perfil publico en la card empresarial.
- Ahora se pueden crear perfiles con la configuracion de una card empresarial.

#### ZONA EPI
##### green/qa/v2.5.2_zonaepi
- Se hizo el cambio de "técnico" a "colaborador"
- Se añadio el campo de "perfil, area y planta" al momento de registrar un nuevo colaborador con las opciones que se nos proporcionaron
- En la vista de "Colaboradores" se muestra ahora la nueva información añadida
- Se habilito la funcionalidad de generar el pdf de asignación desde la vista de colaboradores para saber que equipo tiene asignado
- Se habilito la funcion de generar el reporte de asignación desde la vista de "Equipos en uso" para visualizar el reporte de cuando se asigno ese equipo

#### MARINOS
##### helena/marinos/fix-mp
- Se arreglaron problemas con la pasarela de pago.
- En la vista de resumen de pedido se agregaron títulos para los datos del domicilio del cliente.
- Titulo de la vista actual ya no es clickeable y no cambia de color para evitar confusión.

# [v2.5.8.6] - 15 de abril de 2023

#### GRUPO SALVACON
##### Ramiro/qa/qa_vnd_1.1
- Se modifico el inicio de sección del sitio de vindgroup para poder iniciar sesión sin importa que el usuario no tuviera un proyecto asignado mostrando un mensaje “el usuario no tiene proyectos asignados” pero mostrando las cotizaciones asignadas a ese usuario.
- Se implemento la funcionalidad que cada vez que se envié una cotización al solicitante este se visualice en el sitio para que el solicitante pueda aceptarla o rechazarla o realizar un comentario (feedack) donde el equipo comercial pueda modificar la cotización.
Se agrego la vista de “Comentarios” en el módulo Comercial de cotización donde se visualizan los comentarios que tiene la cotización (Chat).
- Envió de correo al solicitante de la cotización.
- Envió de correo cuando se aprueba o rechaza una cotización se notifica al redactor de la cotización.
- Se arreglo la vista de secciones (Cotización) la tabla de Costes o presupuesto que se muestre correctamente con sus columnas y filas.

# [v2.5.8.5] - 13 de abril de 2023

#### GOLFHUB
##### juanca/golfhub/revertir-horarios-vacacionales
- Se han revertido los horarios vacacionales, ahora estan funcionando normalmente.

#### BLEIDI
##### blue/qa/v2.5.6.8_bleidi
- Se aplico paleta de colores y personalizaron textos.

#### SUPER SOYA
##### blue/qa/v2.5.6.5_superSoya
- Se agrego una tab de existencias en los detalles de una tienda.
- Se corrigió un error en la carga de los xml, dichos no actualizaban correxgqmen su información.
- Fix en la descarga de interbancarias.
- Fix para corregir el total de un presupuesto.

#### NUTRIFIT
##### blue/qa/v2.5.6.7_nutrifit
- Se implemento el uso de sesiones en sitio web.
- Se dio funcionalidad al formulario de registro.
- Se aplico funcionalidad al login.
- Se implementaron las vistas de proceso de consultas.
- Se implementaron las vistas para visualizar las consultar programadas.

#### MONDEPOOL BOMBEO
##### blue/qa/v2.5.6.2_mondepool
- Se aplicaron secciones editables
- Se aplico funcionalidad a formulario de contacto

#### GRUPO SALVACION
##### green/qa/v2.5.7.5_vnd
- Se agrego la vista de "Requisiciones Atendidas" en el modulo de Compras, donde se visualizan aquellas Requisiciones que ya fueron atendidas (Se les ha generado una orden de compra).
- Se relaciona la ODC con la Requisición y la Cotización de la que provienen y se visualiza esta información al momento de crear la orden de compra.
- Se arregla en la vista de "Nueva Requisición" el campo de persona que autoriza para que se muestre correctamente la persona que corresponde.
- Para el módulo de Recursos Humanos en la información de los colaboradores se muestra correctamente el "Puesto" y el "Jefe" que tienen asignados.
- Se cambiaron los ID de las empresas cuando se genera la requisición ya que previamente no correspondia
- Se cambió la api de recuperación de requis ya que no regresaba requisición cuando estaba vacio el proyecto.

# [v2.5.8.4] - 11 de abril de 2023

#### GRUPO SALVACON
##### green/qa/v2.5.7_vnd
- Se implemento la funcionalidad para descargar el reporte de la requisición en todas las vistas de requisiciones.
- Se agrego el campo de "Proyecto" en la información general de la requisición donde se muestra el proyecto al que se conecto la requisición.
- Se corrigio la empresa que se mostraba en el campo de "Empresa", ahora se muestra la empresa a la que se le asigno la requisición.
- Se agregaron las opciones al buscador de buscar por Fecha de Requisición, Nombre, Departamento, Proyecto y Folio

# [v2.5.8.3] - 11 de abril de 2023

#### ANA POLANCO
##### juanca/anapolanco/ajustes-sitio-web-p2
- Ahora el mapa de ubicacion es una seccion dinamica.
- Las opciones de la navbar rediriguen a partes del sitio web.
- La imagen de fontodo de NEW & OFFERS es dinamica.
- Ahora los textos del footer como direccion, telefono y correo son editables.

#### EL DESASTRE
##### green/qa/v2.5.1.5_desastre
- Ajustes de la minuta del 23 de marzo para la visualización de entradas al inventario por producto y por remisión.

# [v2.5.8.2] - 10 de abril de 2023

#### MENGUZ
##### helena/menguz/recuperar-boton-whatsapp
- Se agregó el botón de whatsapp flotante (previamente desaparecido)
- Se agregó una sección editable faltante.
- Fix para el envio de correos donde no se mostraba el costo de envio.

#### BLEIDI
##### blue/qa/v2.5.6.4_bleidi
- Carga de template a clever cloud.
- Aplicación de estructura Clever.
- Funcionalidad al formulario de contacto.
- Maquetación de sitio web.
- Se corrigió el servicio de sendmail, ahora se tomara la plantilla creada para el sitio web desde bd en caso de no tener alguna en bd tomara la custom de clever cloud.

# [v2.5.8.1] - 10 de abril de 2023

#### SUPER SOYA
##### abraham/supersoya/fix-total-presupuestos
- Se ajustaron condiciones para omitir franquicias
- Se ajusta condición para exluir PABELLON AZC considerando que anteriormente en otra historia, Jesús comentó que esta tienda está cerrada ya.
- Se ajusta API para extraer totales sin incluir franquicias
- En vista se omite la inclusión de tiendas con presupuesto cumplido 0 o menor (pendiente por preguntar con Jesús si esta es la forma en que excluyeron Isabel y Cuernavaca).

#### FUNDACION TORTILLA
##### juaned/tortilla/integracion_pdf_a_v2.5.1.1
- Se añadió el botón de descargar PDF en cada artículo con el nuevo diseño del botón y su ubicación, así como el resideño con el figma para el pdf descargado en el sitio.

# [v2.5.8] - 05 de abril de 2023

#### GOLFHUB
##### blue/qa/v2.5.6.3_golfhub
- Se actualizaron los horarios por temporada vacacional 

#### FOOD FOR LIFE
##### vero/ffl/rediseño-landing

- Se construyó una nueva landing para diplomados en base a un mockup
- Se agregó un sistema para asignar testimonios por curso
- Se agregó un sistema para asignar preguntas frecuentes por curso
- Se agregó un sistema para asignar un listado de beneficios por curso
- Se agregaron nuevos campos para editar en curso: Costos por unica, 2 y 3 pagos, entre otros.

# [v2.5.7.9] - 30 de marzo de 2023

#### SUPER SOYA
##### blue/qa/v2.5.5.5_superSoya
- Se ha implementado el nuevo calculo de comisiones.
- Se realizaron ajustes al módulo de CxP en base a feedback de cliente del 23 de marzo.

# [v2.5.7.8] - 30 de marzo de 2023

#### ANA POLANCO
##### alan/anapolanco/seccion-editable
- Se agrego una seccion editable solicitada por el usuario. (vista de inicio).

#### GOLFHUB
##### josuema/golfhub/ajustes-restriccion-proceso-de-reserva
- Se realizo un ajuste en las reservas ahora, si se encuentra 15 minutos antes de la hora de reserva se mandara hasta la siguiente hora ejemplo si son 12:45 la siguiente hora de reserva sera a las 2, esto con la intencion de evitar cruces.

# [v2.5.7.7] - 29 de marzo de 2023

#### GRUPO SALVACON
##### helena/vindgroup/requisiciones-correo
- Se migró el envío de correos de las requisiciones a mailjet (previamente se hacía via html)
- Se corrigieron las variables que se estaban enviando vía correo ya que en ocasiones, el folio llegaba vacío y daba error.
- Se hicieron modificaciones para asegurarse que el correo llega al supervisor que revisa la requisición.

#### KYOUDAI
##### juanca/kyoudai/boton-whatsapp-editable
- Ahora el boton de whatsapp es una seccion editable para que el usuario pueda actualizar su numero de telefono.

# [v2.5.7.6] - 28 de marzo de 2023

#### EL DESASTRE
##### helena/desastre/limite-fechas-proveedor
- Se asignó un filtro inicial a la búsqueda de la tabla Ventas por proveedores y editoriales para evitar que se sature la tabla.

# [v2.5.7.5] - 28 de marzo de 2023

#### GRUPO SALVACON
##### green/qa/v2.5.5.6_vnd
- Se refino la vista de Editar Requisiciónes dentro del modulo de Mis Requisiciones
- Se habilita la opción de agregar más items y eliminarlos.
- Se implementa dropzone para poder agregar más archivos a los ITEMS
- Opción para descargar y eliminar archivos previamente adjuntados a los ITEMS.
- Ajustes a reporte Semanal para mostrar en el panel y en el sitio cuando un reporte esta firmado.
- Se muestra dentro del pdf que se genera para reporte semanal una indicación de que el reporte esta firmado.
- Se agrega campo de Logística en una cotización de requisición.
- Mejoras en la vista de Nueva Cotización
- Se agregaron las cotizaciones editables para el reporte.

# [v2.5.7.4] - 27 de marzo de 2023

#### EL DESASTRE
##### helena/desastre/fix-busqueda-por-proveedor
- Se solucionó un problema que impedía mostrar resultados de ventas por proveedor y la carga inicial de datos.

#### Grupo Salvacon
##### green/qa/v2.5.5_vnd
- Ya es posible editar requisiciones y la información que está en los ítems correspondientes.

# [v2.5.7.3] - 24 de marzo de 2023

#### ZONA EPI
##### green/qa/v2.5.1.3_zonaepi
- Se implementó la devolución en conjunto, permitiendo devolver más de un EPP/EPC a la vez.
- Se agregó la opción de agregar comentarios individuales a la devolución de cada artículo y un comentario general.
- Se realizaron modificaciones al PDF que se genera al confirmar la devolución para que se muestre de manera correcta la información.
- Se implementó una tabla donde se muestran los artículos previamente asignados del técnico seleccionado para una nueva asignación.

# [v2.5.7.2] - 22 de marzo de 2023

#### GRUPO SALVACON
##### alberto/vindgroup/corregir-verificar-requis
- Se corrigió un error que evitaba que las requisiciones se aceptaran con comentario vacío.

# [v2.5.7.1] - 22 de marzo de 2023

#### GRUPO SALVACON
##### green/qa/v2.5.4_vnd
- Se implemento el chat de comentarios en las requisiciones para una comunicación de ambos sentidos entre quien solicita y quien autoriza la requi.
- Se implemento un buscador por palabras clave para folio, fecha y descripción de requis en las vistas de listado y mis requisiciones.
- Se cuenta con un filtro de acuerdo a el status de la requisición en ambas vistas de requisiciones.
- Ajustes en la visualización de la información mostrada en las tablas de requisiciones.

#### LE CONSULTORIA
##### Ramiro/leconsultoria/arreglos_cuestionarios
- Se añadió un botón para desde el panel juntar todos los formularios generados en un único pdf consolidado

# [v2.5.7] - 21 de marzo de 2023

#### EL DESASTRE
##### vero/eldesastre/recoger-tienda
- Se integró la funcionalidad de recoger en tienda un producto con lo que actualmente está en master.

#### FOOD FOR LIFE
##### helena/ffl/pop-up-perfil-usuario
- Se resolvió un bug que mostraba el pop-up de sitio y la tarjeta de actualización de datos dentro del perfil de usuario sin estar activos.

#### TAGO
##### blue/qa/v2.5.4.3_tago
- Se realizo conexcion con el modulo de ecommerce.
- Los productos de ecommerce son consumidos en sitio web.
- Se ha creado la vista individual de ecommerce.
- Se realizo la conexion con el modulo de blog.
- Se ha creado la vista de articulos asi como la individual.
- Al seleccionar una categoria de blog esta filtra por articulos relacionados con esa categoria.

#### NUTRIFIT
##### blue/qa/v2.5.4.5_nutrifit
- Se crearon las interfaces de login y registro de usuarios.
- Carga de sitio web.
- Aplicación de secciones editables.

#### MONDEPOOOL BOMBEO
##### blue/qa/v2.5.4.1_mBombeo
- Se aplico el contenido compartido por cliente.
- Se actualizo la navbar del sitio web.
- Se actualizo el footer por el solicitado por cliente.
- Se implemento el formulario de contacto.

# [v2.5.6.3] - 15 de marzo de 2023

#### GRUPO SALVACON
##### polo/salvacon/correccion-ortografica
- Se cambió el texto del estado "Aprovada" por "Aprobada" en la vista de Mis Requiciones

# [v2.5.6.2] - 14 de marzo de 2023

#### FOOD FOR LIFE
##### vero/ffl/ajustes-vista-drop-ins
- Se habilitó el botón para descargar borchure en los drop ins, se deshabilita cuando no hay brochures disponibles.
- Se agregó el botón para pedir información en WhatsApp.

#### ANA POLANCO
##### juanca/anapolanco/aplicar-seo-sitioweb
- Se aplico el SEO al sitio web.

# [v2.5.6.1] - 09 de marzo de 2023

#### GOLFHUB HOT FIX
##### juanca/golfhub/detectar-corregir-error-horarios-servicio
- Se han corregido los nuevos horarios de reserva

# [v2.5.6] - 08 de marzo de 2023

#### TRECE INVERSIONES
##### abraham/trece-inversiones/fix-vistas-moviles
- Se ajusto la vista movil de inicio para una correcta visualizacion de contenido
- Los iconos de como seleccionamos se visualizan correctamente
- Fix para visualizar la barra lateral del panel de inversionistas completamente
- Fix en la visualizacion de noticias en vista movil

#### TRECE INMOBILIARIA
##### abraham/trece-inmobiliaria/fix-descarga-imagenes-movil
- Ahora es posible descargar imagenes de la galeria de una propiedad

#### ANA POLANCO
##### blue/qa/v2.5.3.4_anaPolanco
- Se agregaron secciones editables en la landing de inicio.
- El check availability es funcional y consulta disponibilidad de horario  de habitaciones de un sitio externo.
- El numero de whatsapp es editable
- Se añadió la sección de comentarios, ahora es editable y en caso de no existir contenido dicho no será mostrado en la vista de inicio.
- La sección de comentarios ahora es un carrusel con contenido dinámico y botones que redireccionan hacia donde el usuario lo desee.


#### GOLFHUB
##### blue/qa/v2.5.4.2_golfhub
- Se agregaron los nuevos horarios de reserva al sitio web y panel de cc

# [v2.5.5.3] - 03 de marzo de 2023

#### SUPERSOYA
##### abraham/supersoya/correccion-excel-detallado-cxp
- Fix para hacer que el monto total de CxP coincida correctamente.
- Fix en los excel de estados de cuenta.
- Se agrego correcion al excel de detalles.

# [v2.5.5.2] - 03 de marzo de 2023

#### Grupo Salvacon
##### green/qa/v2.5.3_vnd
- Se realizaron ajustes a la vista de Listado de Requisiciones para los estados de las requis con un color muy claro.
- Se agregó filtro en la topbar de Listado de Requisiciones para poder filtrar por estado de requisiciones (Pendiente, Aprobada, Rechazada).

#### BUZZ
##### isaac/buzz/ajustes-suscripcion
- Se hizo un ajuste en el flujo de cancelación de una suscripcion el cual permite que esta sea cancelada a nivel de panel y stripe.
- Se hizo un ajuste que permite que si una suscripcion es cancelada, el usuario pueda tener una nueva para pagarlar y mantener su suscripcion.

#### TAGO
##### blue/qa/v2.5.3.2_tago
- Carga de template y estructura clever
- Se crearon las vistas de:
	*Carrito
	*Checkout
	*Recetas
	*Inicio
	*Nosotros
	*Detalles del producto
	*Receta individual
	*blog
	*Contacto
	*Faqs

# [v2.5.5.1] - 28 de febrero de 2023


#### 13 INVERSIONES
##### blue/qa/v2.5.2.2_treceinversiones

- Se ajustaron las siguientes vistas en dispositivos moviles:
* Seguridad y confianza
* Panel del inversionitas
* Oportunidades
* Calcula tu retorno
- Rediseño en la vista de noticias del panel de inversionista.

#### BUZZ
##### abraham/buzz/ajustes-bugs-moviles
- Fix a error que inpedia hacer scroll en la vista movil.
- Fix a error que hacia que los archivos de VCF no se guardaran bien en dispostivos iOS.
- Fix a errror que hacia que en dispositivos android la imagen se presentara como un string de texto.

#### 13INMOBILIARIA
##### juanca/13inmobiliaria/ajustar-mosaico-propiedad
-Ahora las imagenes de la galeria de fotos se visuliazan correctamente segun la ultima imagen visualizada.

# [v2.5.5] - 27 de febrero de 2023


#### KYOUDAI
##### blue/qa/v2.5.2.1_Kyoudai
- Aplicación de secciones editables
- Corrección en la información de propiedades
- Envió de correos funcional
- Secciones multi idiomas

#### ZONA EPI
##### green/qa/integracion-zonaepi
- Se creó la nueva vista de Devolución de un equipo de protección, mostrando un PDF con la información de la devolución al completar la devolución
- Al hacer una devolución se actualiza el estado del equipo a Disponible, y el estado de la asignación a Devuelta
- Se creó el Módulo de Parques, con la visualización, creación y edición de los registros de los parques
- Se añadió el campo ID_PARQUE a la vista Equipos de protección, así como un filtro de Parques
- Se añadió el campo editable ID_PARQUE a la creación y edición de parques

#### VINDGROUP
##### alberto/vindgruop/autorizar-requis-colaborador
- Desarrollar un campo para elegir quien autoriza una requi.
- Agregar campo y desbloquear folio para que puedan ponerlo a mano.
- En la vista de nueva requi, el campo de la persona que autoriza debe estar desbloqueado con el listado de las autorizadas por su empresa.
- Alarma cuando se intenta guardar un folio repetido.

# [v2.5.4] - 23 de febrero de 2023


#### BUZZ
##### blue/qa/v2.5.2.3_buzz
- Ahora los VFC permiten caracteres especiales
- Las imágenes con formato .PNG mantienen su formato aun cuando superan el limite establecido
- Se aplico una compresion tanto para sitio web como clever cloud para una correcta compresion de imagenes con formato .PNG
- Ahora los perfiles publicos y privados permite una configuracion de colores personalizada.

#### El Desastre
##### green/qa/integracion-eldesastre
- Se implementó el buscador del blog, se agregó la vista de resultados. Se conectaron los links para la búsqueda a partir de etiquetas, autores y categorías. Al dar enter se lanza la búsqueda tanto en el blog como en librería.
- Ajustes para que no se repita el nombre al crear una nueva canasta en el punto de venta. Ajustes para corregir el problema con las mesas en MacOS.
- Mover existencias inventario/ecommerce: Se agregó el filtro por editorial, se habilitó la opción de seleccionar todos ya sea por proveedor o por editorial.
- Mover existencias ecommerce/inventario: Se implementó la búsqueda, los filtros por editorial y proveedor, el botón seleccionar todos, se arregló la funcionalidad del carrito y el movimiento de existencias.
- Se agregó el campo de fecha de publicación. En el sitio solo aparecen los que están publicados y su fecha de publicación ha llegado.
- Sitio: se agregó un mensaje de alerta cuando se excede la cantidad de existencias. Se agregó prevent default al dar enter en el input del carrito.
- Blog: Se cambió la imagen de portada de los artículos, se cambiaron los fondos con imagen por fondos de color en todas las secciones.
- Ajustes al cargar los autores desde las remisiones, se separa una etiqueta para cada autor.
- Se ajustó el tamaño de los autores en la vista de librería, se añadieron hipervínculos por cada autor.
- Sitio: se ajustó el orden de los libros en la vista de librería de acuerdo con la fecha de actualización más reciente.

# [v2.5.3] - 20 de febrero de 2023


#### ZONA EPI
##### joselu/zonaepi/pdf-asignacion-eppepc
- Se cambió el nombre de la columna Estado a Disponibilidad en vista Equipos de protección
- Se añadieron campos de Caducidad, Periocidad de inspección, Próxima inspección a la vista Agregar equipo
- El campo fecha de inspección se completa a partir de la Fecha de compra y la periocidad seleccionada, pero mantiene la opción de seleccionar una fecha manualmente
- Al finalizar la asignación de un equipo, se genera un documento que se puede descargar como PDF

#### VINDGROUP
##### Alberto/vindgroup/criterios-para-autorizar-requis
- Ajuste a las requisiciones donde se quita la condición de ver solo las requis del mismo departamento par aautorizarlas


#### SUPER SOYA
##### blue/qa/v2.5.3.1_superSoya
- Se corrigió un error en el filtro que impedía que se pudiera aplicar un filtro mas de una vez.
- Cambio de estado de una factura en la programación de pago, de revisada a programada para pago y viceversa.
- El total de pago ahora es visualizado desde la programación de pago y pago a proveedores.
- Los montos de pago que se muestra en el Excel ahora coinciden bajo el formato compartido por el cliente.
- Ahora el Excel de la programación de pago se puede descarga por medio de un botón.
- Re ajustes de tres servicios debido a que consideraban una tabla que no estaba contemplada en el sistema de dasta
- Ahora la vista de programación de pagos no solo toma en cuenta EM sino todos los demás tipos de movimientos.


#### FOOD FOR LIFE
##### helena/ffl/archivar-inscripciones-cursos
- Fix para archivar (borrar) las inscripciones


# [v2.5.2.2] - 16 de febrero de 2023

#### Vindgroup
##### green/qa/v2.5.1.2_vnd
- Ajuste a las requisiciones para poder generarlas con la condición de si son viáticos los apruebe Viridiana.

# [v2.5.2.1] - 15 de febrero de 2023

#### GOLFHUB
##### blue/qa/v2.5.1.13_golfhub
- Se aplicaron restricciones al checkin y reservaciones en clever cloud para evitar el cruce de horarios en las reservaciones de bahias
- Los horarios del minigolf ahora no se muestran espacios vacios de una hora
- La cantidad de hoyos seleccionados se muestra en el mapa de bahias
- Las reservaciones que estan bajo la etiqueta "reservada" se muestran en el mapa de bahias
- Las reservas de bahias desde sitio web ahora reconocen si una bahia ha sido seleccionada
- Si se encuentra fuera del horario de reserva de checkin se lanza una alerta y el proceso no continua debido a que se encuentra fuera del horario establecido

#### VINDGROUP (GS)
##### alberto/vindgroup/criterios-para-autorizar-requis

- Se configuraron los permisos para que Viridiana de la aprobación de requis de viáticos y el supervisor de operaciones autorice las de los coordinadores. Solamente los coordinadores pueden levantar requis para operaciones.


# [v2.5.1.1] - 13 de febrero de 2023


#### 13INVERSIONES
##### blue/qa/v2.5.1.10_13inversiones

- Ajustes en las siguientes vistas INICIO, OPORTUNIDADES, COMO SELECCIONAMOS, CALCULA TU RETORNO, INDIVIDUAL DE UNA PROPIEDAD
- Rediseño en la grafica de proyección de inversiones
- Las noticias de avance de obra se muestran correctamente
- Ajustes visuales solicitados por clientes, post entrega


#### BUZZ
##### blue/qa/v2.5.1.15_buzz
- Fix en la carga del codigo QR en dispositivos android, ademas de que el codigo solo debe ocupar el 90% de la vista en dispositivos moviles
- Ahora el ID de stripe se genera en el momento que se crea una cuenta en buzz
- El check de aceptar términos y condiciones ahora es obligatorio en el boton de contactame
- Se generaron las vistas (frontend) de la card empresarial
- Se actualizo el tag de google analytics


#### ZONA EPI
##### joselu/zonaepi/etiquetas-eppepc-ajuste-tecnicos

- Se agregaron las etiquetas del estado de los equipos de protección, así como las fechas de devolución y caducidad
- Se agregó una restricción para evitar la asignación de un equipo ya asignado
- Se quitó la opción de eliminar registros de los 3 módulos (equipos, técnicos y asignaciones)
- Se corrigieron los datepicker de editar-equipo para que se muestren hacia abajo
- Es necesario programar que se ejecute un servicio de la api para comprobar cuales son las asignaciones caducadas


#### VINDGROUP
##### joselu/vindgroup/fix-carga-fotos-wtg

- Ajuste y cambio en la carga de fotos de Visus


# [v2.4.22.2] - 2 de febrero de 2023

#### ZONA EPI
- El usuario podrá crear un técnico y agregarlo al catálogo de técnicos
- Flujo básico completo: crear técnicos, crear EPPs/EPCs, asignar a un técnico uno o varios EPPs/EPCs en un rango específico de fechas, visualizar todas las asignaciones


# [v2.4.22.1] - 2 de febrero de 2023

#### EL DESASTRE
##### mario/desastre/fixes_para_live
- Se realizaron ajustes para liberación, acento en Teléfono del foooter, invertir # exterior por interior en checkout y se escondió el botón de descargar artículo en el sitio

#### MENGUZ
##### helena/menguz/cambiar-alerta-y-limite-unidades
- Se aumento el limite de stock
- El mensaje al alcanzar el limite muestra el numero de telefono de contacto
- Ahora se ve la cantidad de stock por producto

#### SUPERSOYA
##### blue/qa/v2.5.1.9_superSoya
- El importe mostrado es el correcto ya es el del xml y no el de entrada
- Correcion en la actualizacion de datos de la carga individual del xml
- Si existe más de un proveedor con el mismo RFC se ajusta al que le corresponde
- Se agregó una funcionalidad en la vista “supersoya-facturas” para poder visualizar en una tabla independiente los artículos de una factura.
- Se soluciono el error de la lista de incidencias al filtrar por proveedo

#### 13INMOBILIARIA
##### juanca/13inmobiliaria/corregir-carrusel-imágenes
- El carrusel de imagenes en vista movil ahora muestra todas las imagenes disponibles de una propiedad

#### FOOD FOR LIFE
##### green/qa/v2.5.1.1_ffl
- Se juntaron la vista de Detalles de Saldo y Saldo a una sola para mostrar toda la información en un mismo archivo php y js.
- Se hicieron cambios varios a las tablas previas así como las tablas de saldos generales para mejorar la claridad de los datos y la información representada. (Cambiar el titulo del campo FECHA a FECHA DE REGISTRO), así como cambios visuales para utilizar el mejor espacio posible

#### VINDGROUP
##### alberto/vindgroup/quitar-relacion-proyecto-requi
- Se quitó la condición de relacionar una requi con un proyecto, ahora es opcional.
- Se quitó la condición de tener un precio unitario y una clave por ítem para generar las requis.
- Ya se pueden geenerar ordernes de compra siempre


<<<<<<< HEAD
# [v2.4.21.6] - 30 de enero de 2023

#### BUZZ
##### helena/buzz/fixes-2.5.1.1

- Convertir el mosaico de whatsapp a mosaico de contacto para aceptar contacto tipo email y whatsapp.
- Al asignar una trendy se marcará automaticamente cómo empresa y entregada.
- Formulario de contacto en el perfil publico que se puede activar y desactivar con un botón, se priorizó la vista movil para ser lo más intuitiva posible.
- Actualización a los terminos y condiciones que nos compartieron, así como que ahora la numeración de estos son decimal.
- Actualización de textos en el sitio, entre ellos, ahora menciona tarjeta de presentación en lugar de perfil privado en todas las configuraciones que estaban previamente. Y algunas partes algunos titulos que decían "administra tu perfil privado" cuando era redes sociales se actualizó por "administra tus redes sociales."
- Ahora cuando haces una cuenta desde el sitio, se manda un correo de bienvenida y una confirmación tipo alerta.
- Actualización al logo e imagen de fondo del login.
- Se cambió la redirección de un perfil inexistente o inactiva a la pagina de buzz 404. (presentación y publico)
- Ya no se ve el banner en la pagina de soporte.
- Se aumentó el ancho de la barra lateral para que los cambios de texto no se salgan del area.
- Se centraron algunos botones y opciones como la de habilitar logo dentro de la portada.

#### 13INVERSIONES
##### isaac/13inversiones/error-actualizar-imagen-panel

- Solución a un error que impedía el guardado de información de una seccion editable en clever cloud

#### MENGUZ
##### isaac/menguz/error-busqueda-productos

- Fix en la vista individual de productos
- Fix en las categorías de productos

#### ZONA EPI
##### joselu/zonaepi/restriccion-creacion-eppepc

- Crear, editar, borrar, buscar EPC / EPP
- Crear asignaciones entre técnicos y EPCs y EPPs
- Buscar asignaciones entre EPCs y EPPs


# [v2.4.21.5] - 26 de enero de 2023


#### El Desastre
##### green/qa/v2.5.1.2_eldesastre
- Correcciones varias para completar el flujo


# [v2.4.21.4] - 25 de enero de 2023

### Vindgroup
#### green/qa/v2.5.1_vnd

- Se implementó el nuevo formato para el folio con base en la estructura del grupo.
- Al crear una requisición se habilitó que el colaborador pueda cambiar la empresa de la cual está realizando la requisición.
- Se agregaron los campos faltantes a las requisiciones, tanto al momento de agregar una nueva como al momento de mostrarlas en tablas en las diferentes vistas.
- Se ajustaron los cálculos de las horas extra de los reportes semanales en el panel y en el sitio.
- Se ajustaron los cálculos de las horas extra de los reportes diarios en el panel y en el sitio.
- Ya salen los nombres de los técnicos en los reportes semanaales.

#### 13INMOBILIARIA
##### blue/qa/v2.5.1.6_13inmobiliaria

- La busqueda de propiedades responde al evento enter o click en buscar
- Sino existe una propiedad en preventa no se mostrara el contenido en la visa
- El mosaico de la vista invidual ahora se presenta con un carrusel en dispositivos moviles, para una mejor visualizacion de las fotos

#### FOOD FOR LIFE
##### helena/ffl/revision-mailjet
- Corrección a templateid de mailjet


=======
<<<<<<< HEAD
<<<<<<< HEAD
=======
=======
>>>>>>> Ramiro/vindgroup/pdf-checklists
# [v2.4.21.3] - 24 de enero de 2023

- Migración de templates IDs para cambiar cuenta de mailjet


<<<<<<< HEAD
=======
>>>>>>> green/qa/v2.5.1_vnd
>>>>>>> Ramiro/vindgroup/pdf-checklists
# [v2.4.21.2] - 23 de enero de 2023

#### EL DESASTRE
##### green/qa/v2.5.1_eldesastre

- Cuando se mueve un producto del inventario al e-commerce ya se descarga la imagen de metabooks.
- La imagen guardada en el producto ya se muestra en el sitio.
- Cuando una orden vendida del ecommerce pasa a estatus "enviada" ya se descuenta de su remisión correspondiente.
- Se quitó sección incorrecta de la vista del carrito.
- En la vista de pago se quitaron los hipervínculos en el nombre de los libros y ya se suma correctamente el envío.
- El cuadro de carrito se agregaron nuevos textos y se cambiaron sus ligas a otras vistas.
- En el panel, para los detalles de una orden, se añadió el valor del envío, ya se ve y se suma correctamente.
- Cuando se mueven existencias por proveedor al ecommerce se bloquea la pantalla para que termine correctamente.
- Cuando se mueven existencias al ecommerce, si se está en una página filtrada por proveedor con muchas páginas, ya se hace el cambio correctamente al elegir otro proveedor.
- Cuando se mueven existencias al ecommerce se añadió un scrollbar hacia abajo para no deformar la vista si se moverán muchos libros.
- En órdenes de compra se quitaron los agrupadores para Canceladas, Pago rechazado y Pago pendiente y están en una nueva vista llamada "Órdenes canceladas".
- En el sitio web, para la vista de un libro, se acomodaron los filtros de categorías, editoriales y etiquetas.
- Se revisaron los acentos generales de toda la librería.


#### 13 INVERSIONES
##### blue/qa/v2.5.1.4_13inversiones

- Rediseños al sitio web de trece inversiones:
- Vista Inicio, Como seleccionamos, Calcula tu retorno, Oportunidades, Glosario de términos, Como seleccionamos, Seguridad y confianza
- Rediseño en el panel del inversionista del sitio web:
- Mis proyectos, Tablero de inversiones, Gestor de archivos, Noticias, Inversiones disponibles
- Aplicación de tipografía al sitio web


# [v2.4.21.1] - 23 de enero de 2023


#### MENGUZ
##### blue/qa/v2.5.1.5_menguz

- Fix a un error que provocaba que las busquedas realizadas no dieran coincidencias
- Fix en la paginacion de productos
- Ahora la card del producto en telefono movil se visualiza correctamente
- Se agregaron los terminos y condiciones
- Se agrego contenido al footer solicitado por cliente

#### CONFIDENTAL
##### polo/dental/tabla-y-formulario-basico-pacientes

- Tabla de pacientes con búsqueda, filtros y paginación
- Formulario para insertar, editar pacientes


# [v2.4.20.4] - 18 de enero de 2023

#### 13 INMOBILIARIA
##### blue/qa/v2.5.1.2_13inmobiliaria

- Cuando una busqueda no encuentra coincidencia se muestra un mensaje que dice no se encontraron resultados en lugar de pintar las cards de propiedades
- Se elimino el boletin de noticas y fuentes de twitter del footer
- Las imágenes no se ven estiradas en la vista individual de una propiedad


# [v2.4.20.3] - 16 de enero de 2023

#### Vindgroup
##### joselu/vindgroup/ajustes-tecnicos-horas-reportes
- Se ajustaron las horas y los técnicos en el reporte semanal del sitio.
- Se muestran las horas de forma correcta en la vista previa del reporte semanal del sitio.
- Fix del bug que mostraba las horas stand by en las de horas extra


#### MENGUZ
##### isaac/menguz/error-carrito-movil
- Correcion al carrito de compras en dispositivos moviles ahora ya es funcional
- El flujo de compra ahora es funcional en dispositivos moviles
- Ya se aceptan costos de envio de $0.0


#### SUPER SOYA
##### joselu/supersoya/ajustes-carga-xml-update
- Ajuste para CxP 


#### MARINOS
##### helena/marinos/ajustes-pendientes 
- Se añadieron archivos de ajustes de privacidad y terminos y condiciones
- Ajustes visuales a carrusel principal debido a que algunas imagenes no se visualizaban correctamente con los colores de los textos.
- Se añadieron categorías adicionales.



# [v2.4.20.2] - 13 de enero de 2023


#### Ana Polanco
##### isaac/anapolanco/ajustes-tipografia-estetico
- Visto bueno de la primera versión del rediseño del sitio.

#### El Desastre
##### green/qa/v2.4.5.7_desastre
- Si el valor de precio original es 0 o blanco, entonces no debe salir el precio tachado en ningún lugar del sitio.
- Las imágenes de metabooks ya se ven en el sitio.
- Al mover un producto del inventario al e-commerce ya no se duplica y solo se ve el permalink correcto.
- En el blog ya solamente salen aquellos artículos que están con el estatus "publicado".
- Se cambió la vista individual de producto en sitio para traer la info del e-commerce y no de metabooks.
- Si a un producto se le agrega imagen, esta tiene preferencia sobre la que se traiga de metabooks en el sitio.
- Se añadió carrusel para poder ver todas las imágenes de un producto.
- Cuando se mueve un producto del inventario al e-commerce, ya se trae la descripción de metabooks, las etiquetas ponen la editorial y el autor de manera automática y se deja el precio original en blanco.
- En el panel ya se tiene una leyenda para saber si el producto ya tiene una imagen en un url.
- La imagen del top ya lleva a inicio siempre.
- El primer texto de la vista de un artículo ya es el título del artículo.
- Los artículos principales de la página de inicio ya son por defecto los tres más nuevos.



# [v2.4.20.1] - 11 de enero de 2023


#### Supersoya
##### joselu/supersoya/ajustes-carga-xml
- Avance ajustes en la carga de XML

#### Kyoudai
##### blue/qa/v2.4.14.1_kyoudai
- Aplicacion de estructura clever
- Funcionalidad del formulario de contacto
- Aplicacion de paleta de colores
- Mejor en la funcionalidad de sitio multi idioma
- Secciones editables ESP/ENG
- Personalizar template del formulario de contacto

#### Vindgroup
##### alberto/vindgroup/error-en-prod-reportes-semanales
- Ajuste al recuento de horas extra totales en el reporte semanal del panel con respecto al correcto número de técnicos por día.
- Fix a la situación que no cargaba los reportes de ciertos proyectos por el orden en las funciones del mounted.


# [v2.4.19.2] - 6 de enero de 2023

#### TERRAFIRME

- Se cambió el año del copyright, tenía 2021 y ahora tiene 2023
- Se corrigió el problema que había con el envió de correo desde el formulario en la vista de propiedad individual


#### TRECE INVERSIONES
##### blue/qa/v2.4.12.2_treceinversiones

- Agregar un campo de “disponible y no disponible” en los proyectos para visualizarlos en la sección de “proyectos disponibles”.
- Agregar opción de eliminar usuarios en panel interno de Clever Cloud.
- Una vez que el usuario haya finalizado su registro en la plataforma, iniciar sesión automáticamente y enviar a proyectos disponibles, no a iniciar sesión otra vez.
- Los clientes que no estén registrados como inversionistas en nuestros proyectos, que la primera sección que muestre en su home, sea “inversiones disponibles”, y no “mis proyectos”.
- Poder manipular el diseño de los correos enviados y el emisor que sea un correo institucional de @treceinversiones.com
- Subida del archivo de constancia de situacion fiscal en el formulario de registro de nuevo inversionista el cambio de afectar a sitio web y a clever cloud
- Las cifras de un millon de pesos no se visualizan correctamen en los proyectos en sitio web

# [v2.4.19.1] - 4 de enero de 2023

#### TRECE INMOBILIARIA
##### alan/13inmobiliaria/fix-carga-de-sitio

- Optimización en los tiempos de carga de contenido en la vista individual de una propiedad.
- Optimización en los tiempos de carga de contenido en la vista de todas las propiedades disponibles.
- Eliminacion de contenido dummy que implicaba carga extra al sitio web.
- Reduccion del tamaño de imagenes al footer, header y favicon

#### VINDGROUP
##### green/qa/v2.4.5.7_vnd

- Se borró una línea que hacía que se descartará la firma al entrar al reporte y por eso no se podían ver las firmas de los reportes firmados.
- Se cambio el order by del servicio que trae las cotizaciones de una requisición para mostrarlas correctamente.
- Se corrigio el que no te permitia agregar una actividad diaria en días pasados si al día actual se le había agregado esa actividad, igual se corrigio que solo se pueda agregar una actividad diaria cual sea el día que se esta editando.

#### Food for Life
##### red/qa/v2.4.15.1_ffl

- Se añadió un nuevo campo de horario en la api, tanto en el sitio, como su configuración desde el panel.
- Se cambió la dirección a donde apunta el link de contacto con el link que compartieron
- Se cambió como se recuperan las fechas próximas en la api webinars para desplegarlas en un arreglo y pintarlas todas.
- Nueva sección con todos los usuarios publicos registrados.
- Al seleccionar un usuario se lleva a una vista donde se ven sus detalles (datos del usuario_webinar) y cursos inscritos.
- Se puede ver el estado de cuenta de los usuarios que es un resumen de todos los pagos realizados hasta la fecha. (posee seleccionador de fechas)

#### Fundación Tortilla
##### polo/tortilla/ajustes-visuales-20-dic-2022
- Todos los botones rosa que están en el sitio se deben estandarizar al estilo correcto
- Cuando se ingresa en la versión móvil del sitio el buscado desaparece, verificar el correcto funcionamiento de esta sección, el icono del buscador desaparece en resoluciones menores a 320 px
- Quitar a Paola Rodríguez de la sección de nosotros.
- Esconder el mapa en la sección de contacto.
- Esconder el botón para descargar a PDF un articulo del blog.
- En la versión móvil el buscador se descuadra con el icono de lupa
- En la versión móvil al sacar el buscador con la lupa parece que no hace nada porque solo la despliega, debe enfocar hasta arriba como en el menú hamburguesa

# [v2.4.18.1.1] - 27 de diciembre de 2022

#### Food for life
##### helena/ffl/campo-horario-y-link

- Se añadió un nuevo campo de horario en la api, tanto en el sitio, como su configuración desde el panel.
- Se cambió la dirección a donde apunta el link de contacto con el link que compartieron
- Se cambió como se recuperan las fechas próximas en la api webinars para desplegarlas en un arreglo y pintarlas todas.



# [v2.4.18.1] - 23 de diciembre de 2022

#### El Desastre
##### green/qa/v2.4.5.2_desastre

- Se ajustó el proceso de remisiones y cortes dentro del punto de venta.
- Se completó el proceso con respecto de mover existencias de inventario a ecommerce y poder hacer ventas en el sitio en línea


#### Vindgroup
##### green/qa/todo_vnd
- Se conectó una requi con un proyecto
- Se creó la vista para órdenes de compra para poder generarlas a partir de una cotización
- Las requis ya pueden incluir más de un ítem
- Se realizó un ajuste para un bug que no mostraba bien las semanas en sitio si no se tenían actividades en algún día
- Se añadió en los reportes diarios y semanales las reglas para considerar las horas extra y su visualización
- Las fotos para los wtg ya se pueden subir por un archivo zip
- Las fotos para los wtg ya se clasifican en una nueva vista para el llenado de mas campos


# [v2.4.17.1] - 21 de diciembre de 2022

#### MENGUZ
##### helena/menguz/merges-diciembre
- Rediseño de la barra de navegación en escritorio para adaptar las opciones mejor a los tamaños de pantalla.
- Ajustes a la barra de navegación en movil para asegurar la responsividad y que la posición de los elementos sea la correcta.
- Se cambió el carrusel principal por dos carruseles, uno para móvil y otro para escritorio con diferentes resoluciones, se hicieron clickeables los elementos con secciones editables.
- Se agregaron botones para agregar al carrito dentro de los productos destacados.
- Las ordenes ahora guardan el nombre de las imagenes de los productos, para que cuando se desee imprimir la orden más adelante se puedan recuperar las imagenes más facilmente.
- Servicio para poder recuperar paqueterías personalizadas de acuerdo al id_instancia del sitio.
- Actualización de varios textos en todo el sitio: contacto, inicio, mensajes importantes (popups), plantillas de correo, entre otros, la lista completa está en un pdf.


# [v2.4.16.1.1] - 19 de diciembre de 2022

#### TRECE INMOBILIARIA
##### isaac/13inmobiliaria/ajuste-carrusel-propiedades-recientes
- Fix que impedia que el carrusel de propiedades recientes funcionara de forma correcta

#### GOLFHUB
##### francisco/golfhub/dias-feriados-reservaciones
- Los dias 25,26,1,2 no se permitiran reservaciones
- El dia 20 de diciembre la hora de cierre es a las 2PM
- 24 y 31 de diciembre la hora de cierre es a las 3PM


# [v2.4.16.1] - 17 de diciembre de 2022

#### CLEVER CLOUD
##### francisco/clevercloud/fix-secciones-editables
- Fix en las secciones editables del panel que impedia guardar cambios en textos al sitio web

#### TRECE INMOBILIARIA
##### blue/qa/v2.4.11.4_treceinmobiliaria
- El carrusel de imagenes de la vista individual permite una visualizacion de mas de 10 imagenes
- Paginacion de propiedades
- Las propiedades ahora pueden tener dos categorias y dos precios
- El buscador ahora diferencia con mas de dos parametros de busqueda
- Correcion al filtro de habitaciones y baños
- Correcion al filtro de area y rango de precios
- Las imaganes del carrusel se abren correctamente
- Correcion al formulario de contacto
- Checks en filtros de la pagina de inicio ahora funciona correctamente
- Los deslizadores en los filtros funciona correctamente
- La paginacion de propiedades ya no pierde sus estilos al aplicar una busqueda
- Las imagenes del carrusel ahora se muestran correctamente
- El range es funcional en navegadores de firefox

#### GOLFHUB
##### blue/qa/v2.4.12.1_golfhub
- Fix en horarios de reserva
- Ahora se permite reserva 5 bahias en el mini golf por personas
- Fix en el codigo qr mostrado al completar una reserva

#### Food for Life
##### helena/ffl/corrección-archivos-curso
- Se cambió el diseño del input de archivos dentro de un curso para ser más visible y entendible.
- Se añadió soporte para imagenes y videos en ese input.



# [v2.4.15.2] - 14 de diciembre de 2022

#### El Desastre
##### mario/eldesastre/redirigir_sitio_al_menu
- Se añadio la condición para que siempre que se entre a una vista que no sea el menú nos redirija al menú

#### TRECEINVERSIONES
##### blue/qa/v2.4.10.5_treceinversiones
- Se agrego video institucional en la pagina de inicio
- Las letras del boton INVIERTE ahora son de color negro
- Los porcentajes en las propiedades se visualizan correctamente
- El cuadro INVERTIR ahora redireccion al registro de un inversionista
- Las cifras mostradas en la calculadora se dividen por comas
- Ya no es necesario dar click para realizar el calculo en la calculadora de propiedades disponibles
- Botón de “fondear proyecto” direccionar a panel de inversiones disponibles para inversionistas registrados o al registro de clientes, para usuarios no registrados.
- Se elimino el cuadro de responsable del proyecto.
- Se agregaron etiquetas de “proyecto fondeado” cuando los desarrollos alcancen el monto total del capital invertido.
- Se cambio la “deuda y capital” en la sección de instrumentos por: coinversión y contrato de préstamo.
- Se movio % de lado y pasarlo debajo de la TIR anual Estimada.
- Se eliminaron decimales en el cuadro de “capital recaudado”
- Se eliminaron los decimales en la “Meta” (debajo del monto conseguido)
- Se modifico la frase por: ¿Cuánto es el monto que planear invertir en TRECE Inversiones?
- Se elimino el cuadro de tipo de vía.
- Los proyectos fondeados en su totalidad, desplegar un diseño de “100% fondeado” en todo el bloque del proyecto.
- Poder editar el encabezado de imágenes de todas las secciones. No pido que sea editable cada sección o página, simplemente cambiar la imagen por una que les enviemos al equipo de clever.
- Quitar del desplegado de opciones la parte de: seguridad y confianza
- No se ve reflejado el monto conseguido del proyecto en el panel interno del inversionista.
- Cambiar el texto por: 03/10/22 – 03/10/23 y en la línea de abajo: Faltan 314 días para finalizar tu inversión.
- Linkear boton de telefono a url de whatsapp
- Ahora si visualizan correctamente los espacio de los tickets en el home del proyecto:
- Se redujo el espacio entre el contenido
- Establecer una medida correcta en las imagenes de la vista individual del proyecto
- Ahora se puede editar el encabezado de imágenes de todas las secciones
- Se quitaron los deplegables seguridad y confianza

# [v2.4.15.1] - 8 de diciembre de 2022

#### FOOD FOR LIFE
##### helena/ffl/correccion-inscripcion
- Se corrigió un error donde si se inscribia el usuario a plazos no aparecía pagado.

#### GOLFHUB
##### blue/qa/v2.4.11.1_golfhub
- Fix en las reservas del dia lunes, se aplico una restriccion para que no se pueda reservar esos dias.
- Reserva de minigolf desde checkin invitado y reservaciones en clever cloud.
- Recarga automatica del panel de reservaciones.
- Restriccion en los horarios de reserva para evitar cruces.

#### CLEVER CLOUD
##### helena/clevercloud/rediseño-pago
- Nuevo diseño para la vista de pago de la subscripción desde clevercloud
- Se pueden insertar el titulo, descripción, e icono desde el panel de subscriptores.
- Se agregó un servicio para recuperar iconos, desde una nueva tabla para que sea posible recuperar y agregar más iconos en el futuro.

#### DOMTECH
##### alan/domtech/fix-hora-salida
- La hora entrada se muestra en el ticket de la visita



# [v2.4.14.2] - 26 de noviembre de 2022

#### Supersoya
##### green/qa/v2.4.5.2_supersoya
- Deben poder ver el status de incidencia y las diferencias
- Deben poder cambiar el estado de Solicitada a Solucionada
- Deben poder asociar una nota de crédito
- Deben poder cambiar el status
- El proceso automático debe también cargar las notas de crédito. Preguntar a Jesús en qué campos de la BD se guardan las notas de crédito
- Falta agregar el importe XML por qué ese es el monto que se va a pagar
- Debemos poder seleccionar todos en un solo click
- El reporte de Facturas sale todo en blanco al descargarlo
- Cambiar la entrada de un proveedor a otro para volver a correr la asignación masiva de XML
- Aquí debemos poder ver en la misma pantalla el total de la entrada y el total del XML
- Hay XML que no se asocian en la lista de Facturas
- La misma devolución en la lista de facturas se asocia con 4 XML diferentes
- Es necesario que existan permisos para poder editar la información de las facturas que cargan en las tiendas porque suelen tener errores
- Si faltan relaciones de XML con entradas no debe permitir generarla
- Revisar caso: cuando descargó la provisión de entrada Jesús le salió en blanco y a Carlos le salió con datos
- Jesús nos va a indicar cómo filtrar las de franquicias y las de CEDIS para qué no aparezcan en la programación para pago
 .Las facturas del 9 de noviembre no deben tener xml asignado por qué todavía nadie ha subido XML, ver de donde vienen.
 .CEDIS SUPER SOYA no debería tener asignados por qué no factura
 .Hay duplicados en los registros
- Deben poder cargar a mano un XML a una Entrada a una Tienda
- Deben poder editar el campo Documento
- Deben poder ver el detalle de una incidencia

#### El Desastre
##### polo/eldesastre/reparaciones-remisiones
- Corrección: ahora se pueden eliminar remisiones completas y desaparecen de la tabla de remisiones


# [v2.4.14.1] - 26 de noviembre de 2022

#### MONDEPOOL
##### ivan/mondepool/redimension-carrusel
- Ajuste en carrusel vista móvil.

#### DOMTECH
##### blue/qa/v2.4.9.6_domtech
- Ticket ya no muestra hora de salida.
- Se registra hora de salida al finalizar visita.
- Ajuste en impresión de ticket.

#### VINDGROUP
##### manuel/vindgroup/ajuste-visualizacion-requisiciones-jefe
- Se hizo un ajuste en la condición al mostrar las requisiciones generadas para que se muestren las requisiciones que están asociadas al usuario que inició sesión.

#### TRECE INVERSIONES
##### blue/qa/v2.4.10.3_treceinversiones
- Cambio en rango de fechas de termino de fondeo del inversionista con el proyecto.
- Cifras separadas por comas en la calculadora.
- Carrusel corregido (funcionalidad).
- Rediseño panel de inversionista.
- Proyecto con meta completa.

#### ANA POLANCO
##### orange/qa/v2.1.1.1_anapolanco
- Se ajustó el sitio a la estructura Clever.
- Se ajustaron correctamente los estilos e imágenes en la estructura Clever.
- Se ajustaron los textos, imágenes, secciones, colores y logos del sitio de acuerdo a la guía de marca.
- Se ajustó la fuente Minion Pro a todo el sitio para corresponder con la identidad empresarial.



# [v2.4.13.2] - 23 de noviembre de 2022

#### EL DESASTRE
##### orange/qa/v2.4.8.1_eldesastre

- Adjuntar los archivos
- Agregar remisiones con productos de la cafetería
- Botón para descontar las remisiones

#### TORTILLA

- Fix: No se veían las secciones de blog después de la última actualización


# [v2.4.13.1] - 18 de noviembre de 2022


#### INTERMODAL
##### lourdesi/intermodal/implementar_SEO
- Se agrega SEO a sitio web.


#### TRECE INVERSIONES
##### blue/qa/v2.4.9.8_treceinversiones
- Implementación de chat.
- Vista de aviso de privacidad.
- Blog para pestañas en vista individual.
- Edicion a detalle del inversionista.
- Formulario para dar de alta inversionista
- Ajuste en campos de deuda y capital personalizados

#### BUZZ
##### red/qa/v2.4.10.1_buzz
- Ajustes a la vista de usuarios: Se visualiza status de membresia, fecha de creación, y botón para visitar el perfil privado.
- Ajustes a la vista de generar urls: Se pueden seleccionar multiples ahora, y se usa un botón global para guardar, nueva columna con un selector de status.
- Ajustes al perfil privado: Ahora cargará la información de la tarjeta vfc para que al darle click en guardar sea más rápido.

#### Tesselum
##### red/qa/v2.4.11.1_tesselum
- Se agregaron secciones editables en los titulos de la barra de navegación
- Se agregaron secciones editables en las redes sociales de l

#### GOLFHUB
##### blue/qa/v2.4.9.7_golfhub
- Se quitaron campos de datos en checkin.
- Reducción de campos al m


#### FFL
##### red/qa/v2.4.10.1_ffl
- Se implementó el modulo de cobranza para FFL, incluye vistas de saldo pendiente, pagado y adelantado de acuerdo al status del saldo actual.
- Vista individual de un saldo, con datos básicos no editables de este, así como datos editables como el no. de plazos y el saldo inicial.
- Vista individual de un detalle de saldo, se pueden modificar todos los parametros menos el id.
- Ajustes a la manera en la cual se inscriben usuarios desde el panel para poder seleccionar plazos y se generen saldos de estos.


#### Pearo
##### green/qa/v2.4.4.8_pearo
- Se reestructuró el panel de Pearo, teniendo un estándar de colores en botones, buscadores, tablas y en las vistas de empleados y vacantes se agregó un selector de empresa para poder hacer el filtrado.
- Se creó la funcionalidad de New Hire Package permitiendo redactar un mensaje de bienvenida, una lista de documentos por subir y una lista de cosas por hacer a un empleado en especifico, y dando la oportunidad de visualizar este mensaje de bienvenida en el sitio.
- Se muestran las imágenes cargadas en el background check en el reporte generado en PDF.
- Ajustes a la fase en la que los empleados se dan de alta en background check cuando la vacante esta marcada como que requiere background check.


#### Vindgroup
##### green/qa/v2.4.5.2_vnd
- Se agregó la sección de Cotización en el módulo comercial para poder añadir secciones editables (textos y/o imágenes) a la cotización, además de poder visualizar la cotización con el formato correcto en el sitio de clientes.
- Se añadieron las vistas de carga y visualización de fotos para alimentar a la IA en el módulo de parques, además de poder clasificar las fotos que se subieron.
- Se hicieron ajustes a las requisiciones, al solicitar una requisición se pueden adjuntar archivos, se pueden enviar comentarios al solicitante de la requisición sin necesariamente aprobarla o rechazarla y se ajustó la vista de Mis Requisiciones para visualizar las requisiciones que he realizado y poder modificar las requisiciones que están en status Pendiente.
- Se creó el módulo comercial y la vista de requisiciones pendientes, para poder cotizar las requisiciones que ya fueron aprobadas, seleccionando alguno de los proveedores cargados en la BD.



# [v2.4.12.1] - 15 de noviembre de 2022

#### Menguz
- Se implementó todo el sistema de ecommerce dentro del sitio. (carrito de compras, pasarela de pagos, checkout, vistas de confirmación de compra, conexión con mp, entre otros)
- Nuevo modulo de usuarios-ecommerce, donde se pueden visualizar a los usuarios de un sitio, asi como su información individual y ordenes.
- Nuevo modulo de reportes-ecommerce, donde se pueden ver un resumen de las ordenes realizadas de acuerdo a la fecha y filtrarlas.
- Ajustes a ciertos títulos de los correos que estaban hardcodeados.
- Nueva funcionalidad dentro del envio de correos, donde de acuerdo a la instancia, puedes configurar hasta 2 correos extra a donde les llegará un email indicando que se hizo una compra en el sitio.
- Registro e inicio de sesión fueron incorporados en el sitio, así como vista de perfil e historial de compras.

# [v2.4.11.4] - 8 de noviembre de 2022

#### TESSELUM
- Se aplicó la funcionalidad multi idioma a todas las secciones editables del sitio
- Los formularios de inicio, contacto y servicios se hicieron funcionales para registrar datos.
- El newsletter se hizo funcional.
- Ajustes a las secciones editables para las redes sociales de la barra de navegación y sección de contacto
- Ajuste de tipografías en la barra de contacto.
- Se agregaron gradientes a las imagenes de portada porque las gradientes anteriores pertenecian a la imagen y al cambiarse desaparecian.
- Se borró el archivo tesselum.php de API para crear una api dentro de websites más centralizada y util para los demás sitios que necesiten de los idiomas.

#### BUZZ
- Se muestra el listado de opciones a usuarios freemium pero no dejarle usarlas en la sección de contacto y la de mosaicos.
- Se muestra la foto de portada del perfil privado pero no se deja modificar a usuarios freemium.
- Se muestra un banner en la barra superior para acceder y promocionar la subscripción pro a usuarios freemium.
- Se colocó un candado ubicado al lateral del mensaje predeterminado de whatsapp para indicar que no se puede modificar.
- En los ajustes a la sección de conectar tu card, se hicieron cambios de textos, imagen y botón que redireccion al sitio de buzzcards.
- Se insertó u switch para indicar que se puede remover el logo de buzz en el perfil publico si eres premium.

# [v2.4.11.3] - 8 de noviembre de 2022

#### Tortilla
- Ajustes para el buscador

#### Super Soya
- Ajustes solicitados por el cliente

# [v2.4.10.2] - 4 de noviembre de 2022

#### GOLFHUB
- Se ha realizado la implementación de mini golf al flujo de reserva

#### El Desastre
- Se corrigió el error en el menú del sitio web.

#### Supersoya
- Ajustes a los colores de las ordenes de compra entregadas por proveedor, ajuste a las columnas fijas al hacer scroll horizontal y columnas fijas al hacer scroll horizontal en ventas por producto.
- Si una tienda no tiene ODC debe verse en blanco, no en rojo.
- Extender a 12 meses el filtro para enero, febrero y marzo.
- En ventas de productos de proveedor las tiendas se quedan fijas.

#### Vindgroup
- Se creó el módulo de Compras y se definió el flujo inicial de generar requisiciones, crear una nueva requisición, aprobar requisiciones y ver todas las requisiciones aceptadas.
- Se creó la funcionalidad de poder adjuntar archivos al solicitar una requisición y podr visualizarlos en la lista de requisiciones por aprobar, además de que se cambiaron los asuntos de los correos enviados y ajuste a la persona que se le envía una notificación cuando una requisición ha sido aprobada (se envía al especialista en compras) y cuando un departamento no tiene director se le manda el correo a la directora de RRHH



# [v2.4.9.8] - 27 de octubre de 2022
#### ELDESASTRE
- Ajustes a remisiones se , puede identificar de  donde viene un producto
- Se ajusta el buscador de metabooks
- Se cambia el orden de las columnas de remisiones 
###FFL
- Se actualizaron los botones de inscripción para que coincidan con las fechas de los periodos.
# [v2.4.9.6] - 24 de octubre de 2022
#### VINDGROUP
- Se arregló bug que no permitía visualizar reportes semanales y diarios en el sitio solo en proyectos que tienen 0 aerogeneradores intervenidos
#### LECONSULTORIA
- Se libera la versión preliminar del sitio
# [v2.4.9.5] - 24 de octubre de 2022
#### VINDGROUP
- Se habilitó el módulo de recursos humanos.
- Se volvió a habilitar la funcionalidad de revisar evidencias del checklist.
- Ya se pueden grabar evidencias de video en rollout y visualizarlas en el panel.
- Se corrigieron errores para crear un nuevo proyecto, ver el orden de actividades en un   proyecto y no duplicar actividades en un wtg
#### SUPERSOYA
- En el módulo de compras ya aparecen las odc que ya se entregaron.
- En el módulo de compras ya no salen las flechas ni el modal de comentario en la leyenda  que generaba que se trabara.
- En el módulo de compras ya se pueden realizar modificaciones.
# [v2.4.9.2] - 18 de octubre de 2022
#### SUPERSOYA
- La vista de Ventas por tienda no carga datos hasta que se le dé click en Filtrar.
- En la lista de comisiones no se cargan datos hasta que se le dé click en Filtrar, y se quitaron errores que salian al filtrar comisiones.
- En el modal de la asignación de permisos a un usuario nuevo por primera vez ya se puede hacer scroll para seguir agregando permisos.
### FFL
- Se removieron 2 ponentes de la lista y se agregaron 3 (imagenes y nombre)
# [v2.4.8.8] - 14 de octubre de 2022
#### CLEVERCLOUD
- Se agrego el selector de secciones multi idioma a los sitios web para aquellas instancias con mas de un idioma.
- El botón de guardado ahora es uno solo para el contenido dinámico.
- Ahora las características adicionales de un un producto en ecommerce se completan en automático sin la necesidad de ser agregadas.
### BUZZ
- Se cambiaron todos los links que apuntaban a http://buzzcards.mx/ a https://buzzmexico.com
#### INTERMODAL
- Implementación de secciones multi idioma en el sitio web.
- Implementación de cotizaciones dentro del sitio.
- Implementación de chasises como secciones editable.
#### VND
- Descartar firma  app movil
# [v2.4.8.5] - 12 de octubre de 2022
#### SUPERSOYA
- La primera vista de Tiendas, Proveedores y Productos debe ser la lista, no un reporte.
- Revisar por qué no cuadran las ventas del producto: 10052
- Corregir: no se puede modificar un campo cuando está en cero la recomendación de piezas a pedir.
- Cuando se borra un dígito se debe poner el campo en cero.
- Cuando me cambio de una celda a otra con las flechas, se debe guardar el valor.
- Pondremos una forma de sobreescribir la restricción del límite para productos.
- Se debe poder enviar y reenviar por correo una orden de compra con el Excel adjunto.
- La primera vista de Tiendas, Proveedores y Productos debe ser la lista, no un reporte.
- Revisar por qué no cuadran las ventas del producto: 10052
- Corregir: no se puede modificar un campo cuando está en cero la recomendación de piezas a pedir.
- Cuando se borra un dígito se debe poner el campo en cero.
- Cuando me cambio de una celda a otra con las flechas, se debe guardar el valor.
- Pondremos una forma de sobreescribir la restricción del límite para productos.
- Se debe poder enviar y reenviar por correo una orden de compra con el Excel adjunto.
# [v2.4.8.5] - 10 de octubre de 2022
#### BUZZ
- El perfil privado se separó en varios archivos para facilitar la navegación entre funciones (General, Redes Sociales, Guardar Contacto, Conecta tu BUZZ Card y Redirección) manteniendo la funcionalidad de cada una de estas.
- El perfil publico se separó en varios archivos para facilitar la navegación entre funciones (General y Mosaicos) manteniendo la funcionalidad de cada una de estas.
- Fix en el panel en la sección de generar urls que evita recargar la pagina al darle click fuera del checkbox
- La vista previa de las imagenes de portada y perfil no se mostraban en ciertas extensiones de archivo, se añadió soporte para previsualizarlas.
#### TRECEINVERSIONES
-Ajuste en los decimales: Solo serán mostrados dos decimales en el panel de inversionistas y 8 al editar o dar de alta un inversionista
#### TESSELUM
- Se configuraron todos los textos e imagenes del sitio para ser secciones editables
- Ajustes visuales a los elementos que se movieron por la implementación de las secciones (aka botones desalineados, lugares donde el texto es muy largo y se necesitaba un contenedor  más grande, etc)
- Se configuraron ciertos href para ser secciones editables y que el cliente pueda modificar los links de sus redes en caso de ser necesario. 
# [v2.4.8.4] - 08 de octubre de 2022
#### TRECEINVERSIONES
- La cantidad de dias para finalizar un proyecto ahora se visualiza correctamente
#### TRECEINMOBILIARIA
- Se aumento el rango de precios y de tamaños de area
# [v2.4.8.3] - 05 de octubre de 2022
#### TRECEINMOBILIARIA
-La imagen del banner tiene una correcta visualización en dispositivos iOS
-Ahora el texto dinamico solo la primer letra es mayuscula
#### TRECEINVERSIONES
-Ahora los campos de inversionistas admiten maximo 4 decimales
-El sitio web los 4 decimales también son reflejados
-Al agregar un nuevo inversionista permite ingresar 4 decimales
# [v2.4.8.2] - 30 de Septiembre de 2022
#### Intermodal
- Se agregaron las secciones editables al sitio
- Ahora los chasises son reflejados con ayuda del modulo ecommerce
- Implementación de secciones multi idioma
#### TRECEINMOBILIARIA
-Ahora se pueden tener dos propiedades con el mismo nombre y diferenciados por un diferente permalink
-Ajustes al sitio web en:
•	Tipo de propiedad se visualiza bien respecto a su icono
•	Se cambio el texto por íconos en espacios de propiedades
•	El color fondo de opiniones ahora es gris
•	Botón “ver más” redirige correctamente
- se implemento el aviso de privacidad
- se agrego el favicon
- se cambio el icono del footer
- Los textos del footer ahora esta bien alineados
#### GOLFHUB
- Ahora se pueden reservar máximo 4 bahías por persona
- Al escanear el código QR de la reserva se refleja la información de la reserva
# [v2.4.8.1] - 30 de Septiembre de 2022

####  DOMTECH
- Ahora posible finalizar una visitar con ayuda de un lector de QR

# [v2.4.8] - 28 de Septiembre de 2022

#### Supersoya
- El formato del valor en el Excel debe ser numérico cuando son números.
- Se deben poder ver en el Excel las fechas, datos de la vista y todos los filtros aplicados al generar el archivo.
- Ajuste a la vista de Ventas por Tienda para poder mostrar el reporte.
- Refinamiento visual y de navegación para la vista de Solicitar Compras.
- Refinamiento visual y de navegación para las tablas generadas con HTML.
- Generación de interfaz de Ingresos.
- Vista de Programación de Pagos.
- Vista de Pago a Proveedores.
- Se estandarizó que todas las vistas tengan filtros sin aplicar para que las tablas carguen hasta que sé de click.

#### Pearo
- Cambiar la ruta que se genera al ambiente de Iván para una solicitud de vacante por la variable de ambiente.
- Cada aplicante comienza en la fase de candidato.
- Creación de Paso de Oferta en Recruitment.
- Se implementaron imágenes predefinidas de perfil para el sitio web.
- Background check como fase de vacante.
- Vista de fase de contratación en sitio para aplicantes.
- Se crea módulo de Background Check.
- Se puede habilitar una vacante para solicitar background check a todos los aspirantes.
- Primera vista de background check.
- Poder solicitar background check para los empleados.

#### TRECEINMOBILIARIA
- Implementacion de SEO  en el sitio web
- Correcion en las tarjetas de una propiedad que hacia que el titulo se saliera del recuadro
- Se mejoro la compresion de imagenes: ahora ya no pierden tanta calidad

#### FFL
- Se cambió el contenido de texto de las actividades del calendario de la pagina de congreso.
- Se bloqueó el botón del primer batch y se habilitó el del segundo batch para permitir las inscripciones.

# [v2.4.7.1] - 23 de Septiembre de 2022
#### DOMTECH
- Mejora a la búsqueda de propiedades: Ahora el buscador permite mandar parametros pase + no. de casa
#### Food for Life
- Se podrá inscribir a usuarios a cursos que aparezcan con orden creada desde el panel de CC.
##### TRECEINMOBILIARIA
- Guardado de una propiedad con un solo click desde clever cloud
- Las imágenes de la vista individual de la propiedad se visualizan correctamente
#### DOMTECH
- Optimización en el registro de una visita: La toma de hora ahora esta definido por fragmentos de tiempo, el buscador de casas se ha simplificado, la toma de hora es automatica
- Generación de reportes individuales de excel por casas
# [v2.4.7.1] - 20 de Septiembre de 2022
#### Buzz
- A los usuarios que no puedan hacer/se decline el pago se les cambiará el estatus de freemium.
- El icono de verificado ya se muestra de acuerdo al status, y se añadió el nuevo icono en el perfil 
privado.
#### Tesselum
- Nuevos archivos por cada sección de la barra de navegación (quienes somos, contacto, boletín de noticias,
- Se acomodaron las secciones de acuerdo con el mapa de navegación
- Ajustes en la navbar, cambios de colores, traducción de varios textos en todo el sitio.
#### GOLFHUB
- Se ha habilitado la edición de usuarios registrados desde el panel administrativo
- Mejor en la reserva desde sitio web: Si el usuario no tiene un registro previo, se lanza una alerta y se invita a realizar su registro
# [v2.4.6.5] - 15 de Septiembre de 2022
#### TRECEINMOBILIARIA
-Los datos adicionales ahora se muestran en forma de checkbox y no en lista para mejor experiencia al usuario
-El boton de eliminado de una imagen funciona correctamente
#### DOMTECH
-Se cargo información adicional (paseo y direccion) en la vista de QR
# [v2.4.6.5] - 14 de Septiembre de 2022
#### INTERMODAL
-Adaptación del contenido del témplate por el solicitado por cliente
-Creación de la vista individual del chassis
#### TRECEINVERSIONES
-Corrección en la fecha mostrada al editar una noticia: Ahora se visualiza la fecha ingresada por el usuario.
# [v2.4.6.4] - 14 de Septiembre de 2022
#### GOLFHUB
- Realizar reservas desde el panel de clever cloud: Ahora se pueden realizar reservaciones desde el modulo administrativo en golfhub
#### BUZZ
- Se cambiaron los iconos de las flechas para desplazar la galeria por vectores
- El tamaño inicial de las imagenes de la galeria ya corresponde al de la primera imagen.

# [v2.4.6.3] - 12 de Septiembre de 2022
#### DOMTECH
-Corrección al link de QR: Ahora la vista funciona en ambiente demo, testing y dev
#### MONDEPOOL
-tag de seguimiento

# [v2.4.6.2] - 9 de Septiembre de 2022

#### IZAMAIZ

- Las imágenes de carrusel no deben ser enlaces
- Los textos del contenido de la vista sobre nosotros ahora es editable
- Carga de tipografía proporcionada por cliente
- Ahora las imágenes de características adicionales se pueden mover de izquierda a derecha
#### TORTILLA

- Borrado lógico de un proyecto
#### DESASTRE

- poder seleccionar productos en la parte de pos-ventas  con un solo click
#### DOMTECH

- Boton de registro dentro del formulario: se cambio del lugar del navbar al form de registro
- El paseo es visualizado en el ticket de visita
- La busqueda no considera el ID de la base de datos
- El link de QR funciona en todos los ambientes: testing, dev, demo
- Redireccionamiento correcto al realizar una carga masiva


# [v2.4.6] - 8 de Septiembre de 2022

#### Supersoya

- Reestructurado del clever panel, leftnav y topnav
- Aparece el logo de clever cloud en el leftnav en el caso de que la instancia no tenga una imagen larga y un logo definido.
- Se movió la barra de buscar de datatable al subheader y se le dió nuevo estilo, este cambio se aplicó a todas las vistas que usan datatable para mostrar información.
- Cambios visuales en la instancia de Supersoya, en el title de la ventana del navegador aparece el modulo y vista en la que estoy, el estilo de los selects se estandarizó por uno en general, se ajustó la imagen y logo de supersoya.


# [v2.4.4.7] - 31 de agosto de 2022
#### TRECEINMOBILIARIA
-Creación de nuevo modulo de bienes raices
-Corrección de servicios para el consumo de propiedades en clever cloud y sitio web
-Implementación del nuevo modulo de bienes raices en clever cloud
-Ajustes al sitio web para consumir la informacion del nuevo modulo
#### EL DESASTRE
- Corrección en la búsqueda de inventario
- Corrección el flujo de canasta de desastre se cambio la forma de guardar y crear canasta
- Activar productos desde carga de excel
#### CLEVER CLOUD
- Agregar un precio de stripe
- Mostrar contraseña

# [v2.4.4.6] - 30 de agosto de 2022
#### IZAMAIZ
-Correcciones visuales al sitio web
#### GOLFHUB
-Ajustes en la disponibilidad de horas de reserva
-Agregar una hora extra a las reservaciones
-Corrección de precios en la vista de checkin
-Corrección de precios en el mapa de bahías
-Se elimino una restricción de reservaciones al día
#### Tesselum
-Carga del template de Tesselum y creación de la estructura de carpetas.
#### JPC INTERMODAL
-Se aplico la estructura clever al sitio

# [v2.4.4.5] - 29 de agosto de 2022
#### MENGUZ
- Ajustes visuales al carrusel de imagenes para soportar las imagenes en un ratio 1:1
- Se movió la sección de datos de envio hasta el final del sitio
#### FFL
- Ajustes visuales en textos de congreso
- Se crearon validaciones para enviar una plantilla distinta de correo cuando es una inscripción al congreso.
#### Vindgroup
- Añadir un título para que separe la sección de los datos de contacto.
- Cambiar en el resumen de precios (pdf) la forma de identificar si la cotización fue por horas o wtg.
- Jornadas laborales personalizables para el proyecto cotizado.
- Quitar el texto de estado y cambiarlo por labels, label amarillo para "Pendiente", verde para "Aprobada" y roja para "Cancelada".
- Añadir tab donde salgan los comentarios que deja el cliente, así como la hora y fecha.
- Ver cotizaciones en sitio de clientes.
- Poder guardar la bitácora de las acciones que se hacen para los proyectos y actividades en panel o app
#### BUZZ
- Fix donde se permite descargar toda la info de la tarjeta de contacto.
- Mosaico de whatsapp
- Opción de email dentro de contacto en el perfil privado.
- Fix donde la opción de email bloqueaba a las demás opciones.
#### INTERMODAL
- Carga del template de JPC Intermodal

# [v2.4.4.4] - 23 de agosto de 2022
#### VINDGROUP
- Añadir un título para que separe la sección de los datos de contacto.
- Cambiar en el resumen de precios (pdf) la forma de identificar si la  cotización fue por horas o wtg.
- Jornadas laborales personalizables para el proyecto cotizado.
- Quitar el texto de estado y cambiarlo por labels, label amarillo para "Pendiente", verde para "Aprobada" y roja para "Cancelada".
- Añadir tab donde salgan los comentarios que deja el cliente, así como la hora y fecha.
- Ver cotizaciones en sitio de clientes.

# [v2.4.4.2] - 23 de agosto de 2022
#### FOOD FOR LIFE
- Se removieron los cupones para los cursos tipo congreso.
- Se bloquearon los botones de los dos ultimos batchs a petición del cliente.
#### PROPEL FOODS
- Cambios de iconos y ajustes de tipografias
# [v2.4.4] - 22 de agosto de 2022
#### SUPERSOYA
- Ajustes a la información mostrada en historial de ventas de proveedor y al rango de fechas.
- Orden alfabético a todas las vistas de tablas y PDF’s generados.
- Cuadrar la información de comisiones entre el panel y dasta.
- Botón que diga “Descargar pdf” y que generé una tienda por hoja para las comisiones.
- En ventas por tienda añadir total de artículos vendidos.
- Información nueva de ticket promedio.
- Generar un reporte con el nuevo cálculo de max-min  vs viejos max-min para buscar su visto bueno del cambio de algoritmo
#### TRECEINMOBILIARIA
-Se implemento la tipografia solicitada por cliente
-Corrección en la información de la vista individual de una propiedad
-Aplicacion de filtros en la vista de inicio 
# [v2.4.3.7] - 19 de agosto de 2022
#### BUZZ
- Se removieron las validaciones de meses gratis en api, pago y webhooks.
- Al agregar una tarjeta se asigna como determinada de manera automatica al cliente.
- Herramienta para buscar y corregir usuarios que no tienen usuario publico
- Fix en la carga masiva donde no se creaba el usuario publico al momento de la carga
- Campos de entregada, impresa y perdida en generar links qr
#### IZAMAIZ
- Aplicación de borrado lógico en clever cloud y sitio web
- Las imágenes adicionales del producto se ajustan correctamente
#### DOMTECH
- Se agrego la carga masiva de registros
- Se creo genero el status de agotado así como el botón de filtrado del mismo
- Se genero la vista que sera mostrada al escanear el codigo QR
#### VINDGROUP
- fix en agregar actividad
- fix en cambiar maquinas WTG
#### PROPEL FOODS
- Ajustes moviles
#### FFL
- Se añadió el facebook pixel
- Pagina de congreso habilitada
- Funcionalidad de congreso en el panel

# [v2.4.3.6.1] - 18 de agosto de 2022
#### Vindgroup
- fix de emergencia al agregar actividades
# [v2.4.3.6] - 16 de agosto de 2022
#### VINDGROUP
- fix para solo traer técnicos no archivados y poder agregarlos y quitarlos de un proyecto
- se agregaron tooltips en botones que hacia falta
- se habilitó el acceso a sitio para los clientes de los clientes
- fix de actualizar un proyecto
- ya se puede ver en el backoffice cuales reportes no están firmados

# [v2.4.3.5] - 16 de agosto de 2022
#### PEARO
- Ya se considera fase 0 y fases personalizadas en las fases totales
Poder ver y editar la imagen del perfil de un empleado en sitio
### EDTECH SUMIT (sitio)
- Sitio web editable de edtech summit
#### ARDENES
- Ajustes a la cotización agregando ciudad origen

# [v2.4.3.3.1] - 16 de agosto de 2022
#### VINDGROUP
- Ajuste para que el modal se muestre únicamente cuando se selecciona fecha menor al inicio del proyecto

# [v2.4.3.3] - 15 de agosto de 2022

#### Golfhub
- Aplicación de webhooks a la pasarela de pago
- Actualización en los horarios de apertura
- Corrección en el numero de WhatsApp
- Corrección de bug en las reservas de sitio web en horario de las 16:00
#### TreceInmobiliaria
-Aplicación de filtros a la vista de propiedades

### Vindgroup
- Cambiar a calendario para seleccionar día en reporte diario.
- Poder ver en backoffice si el reporte semanal está firmado o no por cliente.
- Deben aparecer bien los nombres de los wtgs puestos en parque al agregar actividades desde el backoffice.
- Nombre de servicio debe verse bien y completo en la lista de servicios.
- Nueva vista para poder ver los proyectos en los que está asignado un técnico.
- Poder agregar y quitar técnicos de los proyectos.
- Configuración de correos de acceso para el área de clientes.
- Añadir código y/o parque en la lista de proyectos para fácil identificación.
- Añadir campo de "modelo de turbina" a los datos de un parque.
- Unificar todas las vistas que competen al desarrollo del proyecto para mejor navegación.
# [v2.4.3.3.1] - 11 de agosto de 2022

#### FOOD FOR LIFE

- Sitio: Food for Life. Ocultar sección de congreso en el header.


# [v2.4.3.3] - 11 de agosto de 2022
#### BUZZ
- Se bloqueó el botón de guardar para evitar doble click.
- Los campos vcf de la tarjeta de contacto ya estan habilitados para todos los usuarios.

### MARINOSS
- Se arreglaron los links que tenian un href vacio
- Las imagenes y links del carrito ya redireccionan a su producto
- Secciones editables añadadidas y corregidas
- Se removieron hrefs que no hacian nada
- Se verificó la estabilidad del sitio

# [v2.4.3.2] - 10 de agosto de 2022

#### TRECE INVERSIONES
- Corrección en el total del panel de inversionistas
- Corrección en el porcentaje acumulado
- Corrección visual en los precios
- Mostrar el icono del sitio al agregarlo a favoritos desde un dispositivo movil



# [v.2.4.3.1] - 8 de agosto de 2022

#### SUPERSOYA
- Barrido en carga de facturas
- Que el entregado y no entregado de una orden de compra se desglose por sucursal.
- Agregar status de cancelar orden de comprar y no considerarla en la suma.
- Añadir status “vencida” a la orden de comprar que su fecha limite excede.
- Trabajar fill rate de cada orden de compra.
- Que aparezca el valor de una incidencia y poder cambiarlo a partir de un modal.  	Cuando una incidencia no tenga un valor de 3 su estado debe ser "Solucionada".
- El estado de una factura también debe poder verse desde la tabla de facturas.
- Añadir columna de proveedor en las incidencias y selector para filtrar por proveedor.
- No pintar incidencias de “Se pidió en ODC, no llegó y no se FACTURO”.
- El estado de la incidencia no debe salir en número.
- dd-mm-aaaa debe ser el formato de fechas, en ambas vistas.

#### PEARO
- Ajustes a vista de activos para garantizar total funcionalidad
- Ya se pueden asignar activos en el sitio
- Nueva vista en sitio de activos de una empresa

#### PROPEL FOODS
-Ajustes visuales al sitio

#### DOMTECH
-Creación de la vista del estatus de la visita

# [V.2.4.3] - 4 de agosto de 2022

#### PROPEL FOODS
- Rediseño del  sitio web

#### PEARO
- Vista de activos separada por todos, asignados y sin asignar.
- Ahora solo se pueden crear activos sin asignar.
- En la vista de todos los activos ahora se pueden crear, asignar y devolver activos.
- Añadir etapas de contratación personalizadas.

#### BUZZ
- Títulos en el perfil privado ya no se encuentran pegados al borde.
- Herramienta para clonar un usuario dentro del panel.

#### MONDEPOOL
- Corrección en la imagen del video de la vista albercas
- El titulo de los testimoniales es editable
- Ahora se muestra un texto con la leyenda "toca aquí" para ver las características de un jacuzzi

#### TRECEINMOBILIARIA
- Ahora se pueden subir múltiples características adicionales en base a una
- Ahora se pueden subir una imagen como característica adicional
- Se corrigió el footer
- La vista individual de las propiedades es funcional

#### GOLFHUB
- El formulario de registro ha sido validado para notificar el campo que aun no se completa
- Ajustes menores en el clever panel y sitio web
- Se corrigió un bug que provocaba que al editar una reservación desde el checkin dicha fuera eliminada en la vista de reservaciones
- Se aplicaron filtros en los horarios de mapa de bahias


# [V.2.4.2.2] - 1 de agosto de 2022

#### DOMTECH
- Se creo la vista de registro de visita
- Se creo la vista de historial de visitas
- Se agrego funcionalidad al formulario de registro de visitas (Es posible registrar una visita)
- Se agrego funcionalidad al historial de visitas (ahora se pueden consultar el registro de visitas en base a una casa)
- Se agrego la funcionalidad de poder finalizar una visita desde

#### BUZZ
- Se añadió y habilitó la creación de un nuevo mosaico que almacena archivos pdfs.

#### VINDGROUP
- Que no salga un servicio extra al darle enter.
- Que se haga el cálculo del subtotal al cambiar fecha inicio, fecha fin, #tecnicos y/o precio horas hombre.
- Añadir campo para seleccionar currency.
- Revisar bien la resta de fechas (entre el 15 y 24 de agosto deben ser 10 días).
- Las horas laborales del día son 10, no 8.
- Abajo de los campos de las fechas, agregar campo de horas efectivas de todo el proyecto a partir de los días seleccionados.

# [V.2.4.2.1] - 29 de julio de 2022

#### MARINOS
- Se añadieron meta tags, descripción del sitio, keywords.
- Se corrigió la barra de busqueda en movil
- Se añadió el icono flotante de whatsapp
- Se añadieron direcciones a varios href vacios.
- Se corrigieron campos de las secciones editables que no apuntaban al indice correcto

#### MONDEPOOL
- Se cambió el diseño de los pasos de instalación por el propuesto por el cliente en la vista de Inicio.
- Se agregó un icono de mano y se cambió el texto del botón a "Ver mas" para que el usuario sepa que así puede consultar el modal de imágenes.
- Se agregaron más campos de opiniones de nuestros clientes a las secciones editables.
- En la vista móvil de "NOSOTROS" las imágenes ahora se visualizan correctamente.
- Se agregaron campos editables a las los jacuzzis de exteriores
- Ahora las imágenes del carrusel se visualizan completas sin importar el tamaño de ellas.

#### FOOD FOR LIFE
- Se añadió un nueva nueva vista de login para hacer el proceso de compra más amigable.
- Se hicieron ajustes a la vista de login cuando el display era muy ancho y un poco bajo.

#### EL DESASTRE
- Se arreglo la impresión  del artículos y algunos ajustes visuales al sitio


# [V.2.4.2] - 25 de julio de 2022

#### VINDGROUP
- Se corrige APi de la app para actividades vacías

#### BUZZ
- Se removió el logo de buzz para usuarios premium en el perfil público.

#### TORTILLA
- Se agrego una referencia en un botón

#### TRECE INVERSIONES
- Ahora es posible editar una fecha de la noticia, esta tomara el valor dado por el cliente y no tomara la fecha de la noticia como el dia que fue subida.
- Se agrego una transición de imágenes del proyecto en la pestaña "Proyecto"

# [V.2.4.1.2] - 20 de julio de 2022

#### SUPERSOYA
- Vista de facturas
- Vista de carga de facturas
- Formatos especiales para CEDIS y Super Mayoreo
- Vista de carga de facturas

#### DESASTRE
- Se corrigió los accesos directos
- Se agregaron las portadas al buscador de metabooks

#### FUNDACIÓN TORTILLA
- Se agrega las referencia a los botones de dona
- Se  crea botón para eliminar todas las fotos de un directorio
- Se cambio de lugar una columna de  directorio de maíz

# [V.2.4.1] - 20 de julio de 2022

#### VINDGROUP
- Se corrigió la sumatoria de actividades par sacar el avance de un proyecto en el área de clientes
- Se corrigió el conteo de horas totales para el resumen de un reporte diario en el área de clicd intes

#### FOOD FOR LIFE
- Se añadió una verificación para que los usuarios viejos actualicen datos.
- Cambios a textos.

#### BUZZ
- Se removió el logo de buzz para usuarios premium en el perfil público.

#### MARINOS
- Se realizó la implementación de cupones.
- Se realizaron los cambios visuales solicitados.
- El campo de contacto ya es funcional, se reciben los mensajes en el panel.

# [V.2.3.21.1] - 18 de julio de 2022

#### DESASTRE
- Se corrige bug de actualizar un producto del inventario

#### MONDEPOOL
- Se corrigió un erro en las rutas de el index.php

#### IZAMAIZ
- Se hico un ajuste solicitado por cliente de espacio entre los productos de tienda y los productos destacados

# [V.2.3.20.1] - 14 de julio de 2022

#### MONDEPOOL
- Se aplico un rediseño nuevo al carrusel de la vista inicio
- Se corrigió la vista móvil de la sección de modelos de alberca de la vista albercas

#### GOLFHUB
- Ahora se puede realizar la edición de email y teléfono de un usuario registrado
- Se han inhabilitado los dias lunes para realizar reservas asi como el tiempo limite en la ultima hora de cierre

#### TRECEINMOBILIARIA
- Las propiedades destacadas se muestran de forma dinámica en la vista Inicio

#### MENGUZ
- Se configuró todo el sitio para que funcione y se vea bien en moviles.


# [V.2.3.19.1] - 13 de julio de 2022

#### TRECEINMOBILIARIA
- Se han creado las secciones editables para la vista INICIO, SOBRE NOSTROS, CONTACTO y ahora son funcionales
- Se aplico funcionalidad al formulario en la vista INICIO Y CONTACTO
- Se realizar actualizaciones el footer con el diseño correcto
- Las propiedades recientes se visualizan correctamente en la vista INICIO
- La vista propiedades muestra el contenido correspondiente con su respectiva paginación de los mismos

#### TRECEINVERSIONES
- Cambio de caracter urgente solicitado por cliente el plazo estimado no se muestra correctamente: solucionado ahora el plazo estimado si se muestra correctamente


#### VINDGROUP
- Se elimina la etiqueta "standby" de los reportes semanales
- Se cambio una variable que hacia referencia a un ambiente dev en reporte semanal para Cliente, esto corrige el problema de qué no se veía firma
- Se arregló la suma de las horas en la gráfica de las horas trabajadas del sitio.


#### BUZZ
- Se removió código que hacia varias solicitudes al servidor, aumentando la carga en los perfiles y se corrigió la dirección del archivo del favicon del perfil privado.


#### EL DESASTRE
- Ordenamiento de la búsqueda por relevancia


# [V.2.3.18.2] - 12 de julio de 2022

#### MONDEPOOL
- Se agrego un nuevo campo para imagen y medidas en la linea de especial y uno nuevo en la linea mexicana

#### IZAMAIZ
- Ahora se visualizan dos productos en la vista movil como fue solicitado por el cliente

#### GOLFHUB
- Se agrego una nueva vista al modulo de golfhub que permite visualizar los usuarios registrados en el formulario
- En la vista usuarios registrados se puede generar un reporte de excel de los mismos

#### TRECEINVERSIONES
- Se realiza una correcion pedida por el cliente donde el texto en el navbar "quiero invertir" se cambia por "oportunidades" rediriguiendo a sus vista correspondiente

#### MARINOS
- Se habilitaron los cupones, tanto la posibilidad de crearlos así como de usarlos en el sitio.

#### BUZZ
- Se corrigió un bug que en ocasiones impedía a los nuevos usuarios navegar porque no se mostraba el aviso de privacidad.
- Ajustes menores a como funcionan las redirecciones desde la configuración hacia las tarjetas
- Se permiten caracteres '" (entre otros) dentro de la descripción.

#### FOOD FOR LIFE
- Se habilitaron filtros de creadas y pagadas en las listas de usuarios.
- La descarga de archivos de Excel dependerá de filtro actual de las tablas.
- Se habilitó la funcionalidad de crear archivos de excel dentro de los cursos.

#### PEARO
- Se reestructuraron activos para poder crearlos sin asignarlos y gestionar todos los activos de la empresa (primera parte).
- Ver información completa de una solicitud, así como el link para una vacante en el panel.
- Se agregaron las fases de contratación a una vacante, así como un agrupador en las solicitudes para verlas según la fase.

#### SUPERSOYA
- Se deben poder ver las órdenes de compra que no se han entregado.
- Vigencia para las órdenes de compra.

#### VINDGROUP
- Ya se pueden generar reportes semanales aunque solo se tengan horas stand by


# [V.2.3.17.1] - 6 de julio de 2022

#### EDTECH

- Estructura clever aplicada al sitio

#### VINDGROUP

- Ajustes al conteo de actividades diarias en el reporte semanal.
- Ajuste al sitio web que no mostraba las graficas.
- Ajuste en el módulo comercial para hacer el cálculo de cotización inversa.

#### EL DESASTRE

- Se corrigió  el reporte de ventas  de un solo producto
- Se agrego la opción de clip  para  filtrar en el reporte de ventas



# [V.2.3.16.1] - 5 de julio de 2022

#### BUZZ

- Se permite que el contenedor de fecha de nacimiento esté vacio, y un botón para borrarlo.
- Se ajustó el texto en móvil cuando es muy largo en el módulo de texto.
- La foto de perfil se deberá duplicar solo la primera vez.
- Ya no se muestra un texto en rojo al momento de iniciar sesión.
- Se implementó un contador de palabras en el campo de descripción.
- Mejor compresión de imágenes.

#### FOOD FOR LIFE
 
- Se agregaron campos a las listas de usuario: cupon, descuento, lugar de inscripción, tipo de inscripción, id de mercadopago, entre otros.

#### GOLFHUB

- Los usuarios extranjeros ya pueden registrarse
- La disponibilidad de horarios de reserva del dia sabado y domingo ya cambian de 8:00 a 16:00 a diferencia de los de dia lunes a viernes

#### EL DESASTRE

- Bloquear la opción de porcentaje de un producto a 40% y proporcionar una opción para cambiarlo en caso de que sea necesario otro valor.
- Nueva columna con libros vendidos de esa remisión.
- Añadir la opción de registrar un pago realizado mediante clip.

#### HUARACHES

- Se corrigió la devolución por mayoreo

#### EDTECH

- Primera carga del template de edtech

#### SUPERSOYA

- Ajustes visuales faltantes a las órdenes de compra


# [V.2.3.15.1] - 4 de julio de 2022

#### VINDGROUP

- Se corrige el error de que en cualquier tab de un proyecto nos lleva a la nueva visa de dashboard.
- Se añade api necesaria para la aplicación de VND para poder duplicar las actividades diarias si necesidad de estar conectado a internet.


# [V.2.3.15.1] - 30 de junio de 2022

#### MARINOS

- Se habilitó barra de búsqueda y se unificaron los filtros
- Imagenes en categorias y ajuste a diseño movil
- Se agregaron envios 


#### VINDGROUP

- Se corrige el error de que las actividades que están marcadas en el servicio no estaban saliendo para agregarlas en el backoffice.
- Se corrigió que no se estaban contabilizando bien en el reporte semanal las horas de los reportes diarios.
- Se agregó la restricción de que al agregar técnicos a un proyecto no permita el back-office que un técnico tenga múltiples proyectos activos en parques diferentes para las mismas fechas.
- Se creó dashboard general de avance trabajado.
- Se creó dashboard para cada proyecto de avance trabajado.


#### PEARO

- Se migró la funcionalidad del sitio de pearo en el clever panel para crear vacantes.
- Fecha de devolución no debe salir al asignar activo. Más bien al regresarlo.
- Al devolver un activo se debe llenar una casilla de observaciones para describir el estado del activo.
- En crear una vacante el campo de sueldo que tenga formato de currency, no solo número.
- Convertir todos los aspectos laborales a check.
- Convertir información de una vacante creada a PDF.
- Ajustes visuales que pidió cliente en la creación de vacantes


# [V.2.3.14.1] - 28 de junio de 2022

#### Vindgroup

- Se agregó condicional de que status de proyecto debe de estar Activo para traer la información de un técnico, para uso en la app.
- En la lista de proyectos, poder filtrar los proyectos por status (Activo, Próximo a comenzar y Finalizado).
- En la lista de proyectos, a cada proyecto añadir columna AVANCE que será una barra de progreso en general (Debe ser una relación con base en el porcentaje de avance de los wtgs trabajados con respecto a los totales del proyecto).
- En la lista de proyectos, a cada proyecto añadir columna EVIDENCIAS que será una barra de progreso en general (Debe ser una relación con base en los puntos del checklist que pidan evidencia con las que ya están cargadas para todos los wtgs).
- En la lista de proyectos, a cada proyecto añadir columna HORAS EFECTIVAS.
- En la lista de proyectos, a cada proyecto añadir columna HORAS TOTALTES.
- En el backoffice que edita una actividad ya se puede seleccionar cualquier wtg sin importar si está trabajado o no.
- En el backoffice que edita una actividad ya se puede cambiar el wtg y los comentarios.
	- En el backoffice que edita una actividad ya se puede borrar una hora standby.
- En el modulo comercial, el proyecto se crea con status “pendiente por comenzar”.
- En el modulo comercial, correo con el template correcto.
- En el modulo comercial, cambiar título de modal Agregar cotización por Nuevo Costo.
- En el modulo comercial, cambiar fecha de inicio por fecha límite.
- En el modulo comercial, añadir más datos a la cotización generada por PDF (hay que guardar ese formato para Requisiciones del departamento de Compras).
- En el modulo comercial, enlazar cotización con el área de cliente.
- En el modulo comercial, notificación por correo para Oscar (planner) cuando un proyecto esté aprobado.

#### Treceinmobiliaria

- Se aplico el formato clever al sitio web
- Se crearon las vistas solicitadas por cliente

# [V.2.3.13.1] - 24 de junio de 2022

#### Supersoya

- Que la pestaña de ventas sea lo primero en todo y que salga algo por default igual en todo: tipo de rango MES en los últimos 12 meses.
- Los links de productos, tiendas, proveedores se deben poder abrir en una pestaña nueva.
- Falta PRECIO VENTA, COSTO y UNIDAD DE PRODUCTO en las columnas de PRODUCTOS.
- Las tiendas se repiten en la vista para realizar una orden de compra.

#### Vindgroup

- Se añadió el ID_TECNICO a las actividades creadas en el backoffice.
- Se agregó el usuario y fecha de creación y actualización para actividades.
- Al crear un proyecto o cotización ya se puede traer la información del encargado desde la base de datos.
- Implementar barra de búsqueda para que pueda buscar los proyectos.
- El cliente en su perfil pueda editar su perfil, foto, nombre, teléfono y qué se pueda ver desde el backoffice.
- Mensaje de Bienvenida para cada usuario.
- Tutorial de lo cómo usar la plataforma: https://introjs.com/docs/examples/basic/tooltip-positions
- Que cada reporte sea una pestaña que se pueda desplegar y que sea un % de avance general y al abrir cada pestaña que salga su avance.
- Gráficas de horas trabajadas por cada proyecto.
- API necesaria para en app: a)Actividades diarias que se trabajan offline y se suben hasta el día siguiente, no se ponían en la hora correcta. b) Las horas standby ya siguen el flujo y restricción de las horas.

#### Golfhub

- Se verifico que la vista móvil funcione correctamente y se realizaron ajustes necesario donde existieron errores
- Se cambio el contenido y se escondieron secciones
- Se corrigió un error que hacia que no se pudiera seleccionar fechas desde iOS
- En el panel de reservaciones únicamente se reflejan las reservaciones pagadas
- Se hicieron ajustes al formulario de nuevo-cliente
- Se corrigió un error en los simuladores que hacia que el precio se viera únicamente para una persona (editado) 

#### Izamaiz

- Se implemento el newsletter
- Se implemento el envió de correos acorde a la actualización del estado de la orden
- El envió de correos se implemento en webhooks
- Ingresar una paquetería y numero de rastreo al actualizar un pedido a enviado



# [V.2.3.12.1] - 21 de junio de 2022

#### MARINOS

- Se habilitó la barra de búsqueda y se estandarizaron los filtros.
- Se configuraron las estimaciones de envios.

#### FFL
 
- Se ajustó el flujo de compra de los cursos para tener que iniciar sesión previo a la compra.
- Se modificaron campos al momento registrar un usuario y a los campos que se pueden editar por un usuario en su perfil.
- Fixes a los estilos del menú que rompieron el menú de navegación de las clases.
- Los contenedores de video que no cuenten con un archivo o URL no se mostrarán.
- Fix a un campo faltante en la base de datos (créditos) dentro de cursos.

#### MONDEPOOL

- El contenido de la vista de jacuzzis ahora es editable
- Las categorías de las piscinas despliegan un modal con un carrusel de imagenes de las mismas

#### IZAMAIZ

- Se agrego la sección de costos de envio al panel de Clever cloud
- Los costos de envió se agregan a la orden y se visualizan en el sitio web
- Se implemento el envío de correos con su respectivo tamplate acorde al status de la orden


# [V.2.3.11.3] - 16 de junio de 2022

#### FFL

- Nueva modalidad de inscripción via zoom.
- Menú móvil con mejor aspecto, arreglos para el de escritorio.

#### SUPERSOYA

- Se agregaron las columnas de #transacciones y ticker promedio para la vista de comisiones de los vendedores.
- En la vista de ventas de una tienda se creó el desglose para los vendedores.

#### IZAMAIZ

- Se corrigio un error en el webhook que ocasionaba que todas las ordenes de compra se manden como pendientes en el panel de clever cloud


# [V.2.3.11.2] - 15 de junio de 2022

#### SUPERSOYA

- Se agregó la fila de total con su código de colores en el presupuesto por vendedor.
- Se verificó los porcentajes y se agregó una fila de total acumulado en control de presupuesto.
- Se resuben los servicios para los graficos nuevos de ventas por tienda, producto en tienda y proveedor en tienda.
- Se ajustan las resoluciones para el header de las varias vistas.

#### VINDGROUP

- Desde el panel ya se ve la el modelo de celular del cual accede el técnico.
- Se habilitó el envío masivo de correos así como la vista para cambiar contraseña. 
- Ajustes al modulo comercial desde el sitio de cliente.

#### IZAMAIZ

- Se implemento la pasarela de pago con el uso de webhooks
- Se corrigieron errores generados en la vista movil del sitio

#### MARINOS

- Se implementó la conexión a mercado pago.
- Se realizaron varias correcciones en el sitio incluyendo Categorías no funcionando, links rotos, entre otros.
- Cambios visuales, como remover el botón de wl, remover botones adicionales, ajustar favicon, links a redes sociales


# [V.2.3.11.1] - 14 de junio de 2022

#### PEARO

- Se creo nueva vista para poder crear vacantes nuevas.
- Se realizaron ajustes solicitados por cliente al formulario de creación de nueva vacante.
- Se creo la vista para poder ver los candidatos que han aplicado a una vacante.

#### SUPERSOYA

- Se añadió el servicio faltante que arrojaba el error

#### VINDGROUP

- Se corrigieron detalles de lógica y validación a la hora de asignar actividades a un WTG



# [V.2.3.10.3] - 13 de junio de 2022

#### VINDGROUP

- Se habilitó la funcionalidad de poder agregar actividades y horas stand by en un día en un proyecto desde el backoffice.
- Se reactivo la vista de un solo wtg para poder seguir su progreso y configurar al nombre deseado.
- Se creo la posibilidad de configurar desde el backoffice los nombres de WTGs que tiene un parque.
- Se creo una nueva vista para poder visualizar la actividad de cada uno de los técnicos en la aplicación.

#### SUPER SOYA

- Tabla para definir presupuestos por mes
- Semáforo de presupuesto planteado vs ventas reales
- Reporte de comisiones por tienda-vendedor de acuerdo al porcentaje de cumplimiento, separado por quincena
- Reporte de cumplimiento de objetivo para vendedores
- En reportes de ventas de tiendas y proveedores añadir el filtro para el rango de agrupación (día, semana, mes, año)
- En reportes de venta de productos añadir la opción de poder filtrar el orden de los productos, hay que conocer cuáles son los filtros solicitados
- Revisar el acomodo de los botones de rápido acceso para las resoluciones más pequeñas (ipad)
- Dashboards: - Una tienda, - Un producto, - Un proveedor, - Un producto en una tienda, - Un proveedor en una tienda En un rango de fechas

#### PEARO

- Se corrigió el detalle que rompía el login en prod.


# [V.2.3.10.2] - 8 de junio de 2022
#### BUZZ
- Se arreglaron los títulos que se centraban dentro de los links

# [V.2.3.10.2] - 7 de junio de 2022
#### Creador de sitios

-Se cambió el título de la página para que apaezca Nombre - Especialidad
#### FFL

- Se arregló el login para que funcione en el primer intento.

# [V.2.3.10.2] - 3 de junio de 2022
#### Marinos
	- Se creo la sección de nuevos productos
#### VND
	- API  para duplicar actividades  
# [V.2.3.10.1] - 31 de mayo de 2022
#### PEARO
- Nueva lista para solicitar vacante
- En la vista de documentos se agregarón botones para agregar documentos y verlos en el navegador
- Se creo una nueva vista para mostrar las vacantes (Servicio de recruitment)
- Se puede agregar una nueva vacante desde el sitio
#### FFL

- Se corrigió el bug donde no era posible realizar el pago y se removió la validación de usuarios con el mismo nombre.
- Ya se crea usuario público cuando se compra directamente un webinar
#### Mondepool

- Cambios en las imágenes de jacuzzis


# [V.2.3.10] - 30 de mayo de 2022
#### Buzz

- Redirección y asignación de URLs
- Nueva sección de creación de URLs en Clever App

#### Izamaíz

- Correciones en las pestañas del menu
- Cambios varios en los productos

#### Mondepool

- Cambios varios para release


# [V.2.3.9.4] - 27 de mayo de 2022

#### Clever Cloud
- Correcciones al popup

#### Inventario-Pos
- Se corrigió el error del movimiento de existencias de una sucursal a otra

#### 13 
- Ajustes a la versión mobile para hacerla legible
- Se escondió la sección de Gente Experimentada de la landing de inicio

#### Vingroup
- Ajustes en la api para la aplicación movil


# [V.2.3.9.3] - 26 de mayo de 2022

#### Terrafirme
- Se corrige el problema que hacía que desapareciera la tab “Datos adicionales” de las propiedades nuevas

#### Propel Foods
- Cambios en texto

#### Selssa
- Carga de imagen auxiliar para hero

#### Vindgroup
- En formulario de crear/editar cliente se cambio Nombre por Nombre Comercial y se añadió el campo de RFC.
- Se reestrucutró el reporte semanal del backoffice para que coincida con el generado en pdf.
- Un proyecto ya creado no puede cambiar su servicio a realizar.
- En crear proyecto no deben salir parques inactivos.
- En crear proyecto no salen de manera correcta las opciones de la etapa del proyecto, hay que copiar las opciones de estado en crear/editar parque.
- En crear proyecto, al seleccionar servicio nos debe mandar a la vista de Técnicos (no regresarnos al listado de proyectos), hay que cambiar su orden en las tabs con la de los aeros.
- Al seleccionar el servicio se está sobreescribiendo el código del proyecto y deja un -22 en lugar de los acrónimos, revisar por qué y corregirlo.
- En la tab de aerogeneradores hay que esconder el botón de Ir de cada wtg.


# [V.2.3.9.2] - 25 de mayo de 2022
#### Supersoya
- Poner accesos directos a las otras vistas de todos los módulos en el subheader.
- En menú “Tiendas Super Soya” debe llamarse “Tiendas”.
- Al hacer click en Tiendas o Productos o Proveedores de la barra de navegación, que me mandé directo a la primera vista del módulo.
- Todas las datatables deben tener 50 registros por default.
- Eliminar FAX y Descuentos.
- Nosotros no estamos pintando el valor que existe en los select del formulario de proveedor (revisar otros formularios de crear/editar).
- Inactivar compra, se liquida en tienda y póliza están mal desplegados, verificar con BD estos campos.
- Quitar de aquí los checks de Local.
- Se deben agregar múltiples proveedores si está marcado cómo distribuidor.
- En lugar de proveedor debe decir “selecciona las marcas que distribuyes”.
- Refactorizado de la vista de tiendas.
- En la vista de proveedores se añadió la vista para el filtrado de los prodcustos de ese proveedor.
- Implementación de editor de estilo de texto para información de un producto.
-  Ajuste al alto de la tabla de ventas de proveedores para cuando se tengan pocos productos.

#### Inventario-Pos
- El filtrado de categorias en reporte de ventas y facturas ya considera solamente los producots de dicha categoria.


# [V.2.3.9.2] - 24 de mayo de 2022

#### Marinos

- Se implementó el carrito de compras

#### Izamaíz

- Cambios varios a la vista de producto 
- Se pintaron las características del producto de acuerdo con especificaciones del cliente

#### Tortilla

- Se alineó el articulo con el aside

#### Food for Life

- Se arregló un bug donde no se creaba el usuario público al inscribirlo a un curso
#### Vindgroup

- Se corrigio el reporte diario que parecian las horas stand by
- Se actualizo la API para la aplicacion movil ahora no se cuentan las actividades archivadas

# [V.2.3.9.1.5] - 21 de mayo de 2022

#### Buzz

- Se redujo espacio entre foto y username en el perfil público a 30px de separación
- Se creó una funcionalidad de autocompletado de la imagen en perfil público al subirla al perfil privado

#### Golfhub

- Correcciones menores en sitio

### FFL

- Fix para crear Usuarios con inicio de sesión

#### Vindgroup

- Subir firma diaria desde APP
- Corrección de cálculo de horas a los reportes diario y semanales
- Reporte diario ahora se descarga con su firma



# [V.2.3.9.1.4] - 20 de mayo de 2022

#### CleverCloud

- Términos y condiciones
- Política de privacidad

#### Food For Life

- Corrección al bug del cupón del 100%

#### Inventario-Pos

- Fix que resuelve el multiplicado de ventas por productos de categoría.

#### Supersoya

Vistas de producto
- Se puede descargar excel la tabla de reporte.
- Las semanas salen en formato de fecha: día - mes - año.
- En los reportes de ventas por tienda se añade una proyección de ventas para los días que aún no pasan.
- Refactorización de vista central de tienda.
- Creación de vista de ventas de una sola tienda.

# [V.2.3.9.1.3] - 19 de mayo de 2022

#### Inventario-Pos

- Se añadió columna de cantidad para la bitacora
- Se añadió filtro de busqueda por categoria para reportes de facturas y de ventas

#### 13 inversiones

- Bloqueo de accesos a vistas solicitadas por cliente, quiero invertir, como invertir y nuestro equipo

#### Vindgroup

- Ya no aparecen los WTGs dummies en un proyecto
- Cambio en etiquetas de Fecha de construcción y Fecha COD de un parque
- Estado: el combo tiene opciones diferentes ahora para un parque
- Se elimina campo Status
- El formulario debe realizar en automático la operación matemática: capacidad de una turbina x número de aerogeneradores
- El campo CAPACIDAD_MW se utilizará para la capacidad de un aerogenerador
- El acronimo es creado por la aplicación y debe estar disabled



# [V.2.3.9.1.1] - 17 de mayo de 2022

#### Food For Life

- Instalación de Hotjar

#### Supersoya

- Vistas de productos
- En kardex de un producto se quitó el ID de tienda del selector para filtrar.
- Sumar existencias totales, máximos y mínimo en existencias de producto.
- Se agrega campo de código de barras (primario) en productos.
- Clave provisional cambia a Clave de proveedor.
- En la ventana de precio para producto los campos ahora son costo, venta y margen. Estos campos se pueden aplicar a todas las tiendas de una.
- En el campo info de producto ahora ya es un bloque de texto más grande.
- Reportes de venta
- Las semanas indican día de inicio y día de final.
- Se quitaron los decimales en ventas por unidad.
- Se ordenaron alfabéticamente las semanas, tiendas y productos en las filas y columnas de los reportes de ventas.
- El rango default es de 3 meses anteriores para ventas de producto.
- Se acomodaron hasta arriba y hasta la izquierda los totales.	
- El rango default es el mes actual para ventas de tienda y ventas de proveedor.
- Se quitaron columnas para el ID de la tienda y del producto.	
- En el reporte de tiendas ya no se tiene la tabla partida y se puede bajar sin problema.

#### Vindgroup
- se limito en panel que no se puedan agregar mas aerogeneradores por proyecto de los que tiene un parque
- se manda la impormacion de numero de aerogeneradores por proyecto para la APP

# [V.2.3.9.1] - 16 de mayo de 2022

#### Golfhub

- Calendario de eventos
- Corrección de menú en vista móvil

#### Marinos

- Vista individual por producto

#### Vindgroup
- API  para la app movil

# [V.2.3.8.2.4] - 14 de mayo de 2022

#### Clever Cloud

- Sitio web configurado para aceptar dos idiomas

# [V.2.3.8.2.3] - 13 de mayo de 2022

#### Vindgroup

- Bug de reporte diario con horas stand by

#### PropelFoods

- Cambios de textos

#### FFL

- Ajustes en vista para la compra de diplomados.
- Creación y Edición de Perfil.
- Se reestructuró la conexión con mercado pago


#### Pearo

- Agregar nuevos datos a un empleado: país, dirección, cuenta bancaria, clave, banco
- Mostrar los datos:  país, dirección, cuenta bancaria, clave, banco dentro del sitio
- Se modificó estructura de la tabla de employees list
- Se modifico estructura de la tabla de activos
- Ya se puede agregar o editar un activo desde el sitio con todos los datos necesarios
- Al pulsar sobre directo ya nos lleva a su perfil, desde la tabla de employees list, tanto en el perfil personal
- Ahora se puede seleccionar un jefe de los empleados dentro de la empresa.
- Ya se muestra la lista de documentos
- Al pulsar sobre un documento ya se vizualiza en el navegador
En el panel:
- Se añadieron los campos:  país, dirección, cuenta bancaria, clave, banco para agregar o editar un empleado.
- Se modifico la estructura de la tabla de empleados para mostrar el país y la dirección.

#### Supersoya

- Se creó la vista de ventas de proveedor
- Se creó la vista de ventas de tienda
- Se creó la vista de ventas de producto

# [V.2.3.8.2.2] - 12 de mayo de 2022

#### Tortilla

- Se añadió un botón de donaciones al final de los artículos
- Se realizaron ajustes en la tipografía y en los tamaños de algumos textos
- Se modificó el diseño de los botones de Mercado Pago y de Paypal
- Se creó una página para redirigir después de una donación

#### El Desastre
- En la bitacora se añadiron los filtros para el rango de fechas y el tipo de movimiento.
- A la carga de productos por excel se añadieron dos selects para elegir editorial y proveedor de la carga.
- Para productos de la categoria Cafetería ya se puede añadir y editar proveedor desde que se crea o edita un producto.
- Se corrigió el error que no permitía agregar un producto nuevo por la editorial.
- Se añadio al reporte de las ventas de un proveedor la columna del usuaro que realizó la venta, el número de piezas vendidas, fecha y hora en que se registra una venta, así como se muestra en el reporte que se descarga de “reportes de ventas”.
- Se creo el modulo de El Desastre y las vista para creación de remisiones.
- En el modulo de El Desastre se añadio una vista para realizar busqeudas con metabooks.

#### Huaraches

- El reporte de utilidades ya deja cambiar entre una sola sucursal o todas las sucursales y muestra la sucursal de la operación así como la hora de Sonora.
- Para las ventas por MercadoLibre ya se ve el tipo de venta en el reporte de ventas.
- Se arregló que en la carga de Excel se pueda poner el valor del costo.

#### Supersoya
- El menú de Datos Generales, Controles Precio y Kardex lo necesitamos arriba para que no afecte el tamaño de la pantalla.
- En ese mismo menú necesitamos la opción que diga las existencias como en el ejemplo.
- Cuando me cambio de Datos Generales a cualquier otra pestaña ya no puedo ver el nombre del producto en el que estoy.

# [V.2.3.8.2.1] - 11 de mayo de 2022

#### Buzz

- Autocompletado de mosaicos
- La foto de los mosaicos de links ahora está centrada

#### Vindgroup

-Eliminar parques si no tienen asignado un proyecto
-Fabricante y Etapa de proyecto se traen del parque
-Contratista se habilita un listado desplegable con las empresas que integran grupo Salvacon
-Se corrigió que no aparecía hora fin  en la tabla de reporte individual 

# [V.2.3.8.2] - 10 de mayo de 2022

#### Izamaíz

- Ajustes varios en el apartado de productos
- Ahora las secciones del sitio son editables

#### Marinos

- Filtros añadidos en el ecommerce

#### Golfhub

- Se añadió una sección para newsletter
- Se conectó la vista de contacto con la API de correos

#### Supersoya

- Se creó la vista de entidad central para tienda.
- Se corrigió la cuenta de acumulado para el kardex de producto.

#### Vindgroup

- Se removió la figura del supervisor de los técnicos en un proyecto y se añadió a sus datos generales.
- Se corrigió la relación de parques y clientes que marcaba todas las casillas cuando se quería seleccionar solo uno.

#### Huaraches

- Cuando se hace una devolución de tipo cambio y se paga diferencia por el nuevo producto ya se guarda la información de esa nueva entrada de dinero.
- Al mover existencias de una sucursal a otra que no tenga existencias de ese producto ya se copian correctamente los costos.
- En la bitacora se eliminó el acomodo por orden de fecha.
- En la bitacora se añadió la columna para indicar la cantidad de existencias movidas.
- En reportes de ventas y ventas de un prodcuto se cambió a la hora de Sonora.
- En las ventas de un producto se añadió la columna de sucursal donde se hizo la venta.
- Se cambió la etiqueta al confirmar venta de "Pago por pedido a domicilio" a "Mercado libre (mercado libre)".
- En el reporte de utilidades ya se obtiene el total de ventas, inversión y utilidades de todas las sucrusales.

# [V.2.3.6.2] - 13 de abril de 2022

#### Buzz

- Corrección en las URL del aviso de privacidad

#### Tortilla

- La descripción en el Blog ahora es H2
- El buscador del blog busca ahora también a través de las etiquetas
- Se establece nuevo estándar para nombrar a las imágenes en blog y en directorio
- Se incluyen varios cambios en SEO de las imágenes

# [V.2.3.6.2] - 12 de abril de 2022

#### Trece
	- Cuando se sube una imagen en esa sección hay que ajustarla a que se haga circular
	- Ajustes a la vista de proyecto para los decimales y los tooltips

#### Supersoya
	- En la vista de Todas las Tiendas se añadio el Subgerente y los Teléfonos.
	- En la vista de Ventas por Tiendas se muestra la suma de las ventas de todas las tiendas en la parte superior.
	- En nuevo producto se elimino campo de codigo de barras y se acomodaron checkbox
	- En vista de productos se agrego la busqueda por grupo de productos, hipervinculos en tabla (nombre producto a vista kardex y nombre proveedor a vista edicion de proveedor)
	- En vista de producto se agrego costo en pestaña de precio.
	- En Proveedores: Boton a vista de carga de productos desde excel

#### Mondepool
- Nueva vista de jacuzzis

#### Izamaíz
- Cambios visuales al sitio
#### vindgroup
-Arreglar el problema de las horas negativas (pintar con rojo cuando las horas son negativas)
-Se agrego qué WTG corresponde cada Actividad
-Se quito una de las dos columnas de HORAS STAND BY
-Suma de horas totales
-Ajustes de a los reportes con feeckback (Eliminar columnas no requeridas )

# [V.2.3.6.1] - 8 de abril de 2022
##### Supersoya--	
	- Se realizó vista de reportes para: Productos con excedente, Productos por agotarse, Productos en cero, Productos en consignación y Productos de baja rotación
	- Al dar click al módulo de productos la vista principal debe ser el listado de productos, no crear/actualizar producto.
	- No deben estar las columnas centradas, solo headers.
	- La columna ACTIVO cambiarla por STATUS y pasarla hasta la izquierda.
	- Capacidad de búsqueda en todos lados CON FILTROS POR TODO LO QUE SE PUEDA, PALABRAS CLAVE, CLAVES NUMÉRICAS, ETC. (si es necesario, añadir campos a mostrar en la datatable)
	- Cambiar nombres de estos campos en el formulario:
	    Descripción => Nombre
	    Nombre registradora => Nombre corto
	- Quitar campo Unidad de pedido
	- Quitar ambos campos de Categoría
	- Campos IVA y IEPS solo deben ser Checkboxes
	- Campos Grupo y Línea deben ser Selectores (tablas FGrupos y FLineas)
	- La carga de productos ya no maneja existencias.
	- Se redujeron los campos obligatorios del excel para la carga de productos.
	- En la vista de Todas las Tiendas aparece columna de Subgerente y los Teléfonos.
	- En la vista de Ventas por Tiendas: se muestra la suma de las ventas de todas las tiendas.
	- Al kardex debemos entrar desde la vista de producto
	- Kardex filtrado por producto, nombre del producto, filtro de rango de fechas, tipo de movimiento
	- Quitar kardex de la nav-bar
	- Agregar columna de acumulativo (existencias que quedan)
	- Cambiar conceptos de la columna DESC por palabras claras [1]
	    DEVOLUCIÓN, TRASPASO DE MERCANCIA, CAMBIO DE PRECIO, AJUSTE
	    MANUAL DEL INVENTARIO
	- Entradas y notas de crédito tienen una factura asociada (es la columna Doc)
##### Huaraches
	- Precio final ya no permite números negativos al momento de realizar un descuento, queda limitado a no ser mayor al precio del producto.
	- Corrección título del cuadro para agregar producto a la canasta.
	- En reporte de utilidades se muestra costo = 0 cuando el producto se agrega aparte a la canasta y se refleja el precio al valor de la venta.
	- En el reporte de facturas se corrigió el precio de los productos comprados y ya no hace el cálculo de los productos en stock.
	- Se filtran las horas de la bitácora para mostrar la hora de Sonora.
	- La bitácora ya registra movimiento de existencias de una sucursal a otra
	- Rediseño de la información mostrada en la bitácora
##### El Desastre--
	- Poder añadir características especiales a un producto
	- Vistas de tienda en línea liberadas en sitio
	- Vistas de cursos liberadas en sitio
	- Fondos editables y color de letra en páginas del sitio
	- Rediseño de la información mostrada en la bitácora
##### Pearo--
	- Se agregaron campos y se robustecieron los activos asignados a un empleado
	- Se realizaron diseños para sidebar de navegación y perfil de Empleados
	- Se conectó la vista del perfil de empleado para poder modificar su información
#### PropelFoods
- Rediseño de la landing page

# [V.2.3.6.1] - 5 de abril de 2022
#### Buzz
- VCF disponible para usuarios freemium
- Los mosaicos no disponibles para usuarios freemium ahora no son visibles para los usuarios
- Se restringe ahora subir las imágenes a los links a los usuarios freemium
- Ya está disponible el ruteo personalizado por persona para perfil privado
- Se agregó la leyenda de caracteres aceptados en contraseña
- Se agregó la vista para la carga masiva de usuarios en Clever Cloud
- Se realizaron los cambios del documento de SEO

# [V.2.3.6.1] - 4 de abril de 2022
#### SuperSoya
- Se eliminaron los productos activos del dashboard
- Se cambio el query

# [V.2.3.5.2] - 1  de abril de 2022
#### FoodForLife
- Ya funciona correctamente el adjuntar evidencia
- Ahora hay una vista individual en Clever Panel que muestre las evidencias entregadas en cursos en línea
- Tenemos un nuevo endpoint en la API pública y en la privada y tablas en la BD para asignación de tareas.
- Los drop ins ahora se ordenan por fechas más recientes.
- Los drop ins ahora son clickables al 100%
- Ahora se puede definir un webinar como privado
#### Fundación Tortilla

- El link del encabezado con el nombre de la ubicación, en la vista individual, ya dirige a la nueva vista del buscador 

# [V.2.3.5.2] - 31  de marzo de 2022

##### Pearo
Colores de imagen corporativa de pearo en sitio web
Login en sitio web de usuarios con permiso de cliente nos lleva a perfil de empresa
Primera versión del perfil de empresa en sitio web
##### MisDoctores
Se agrandó la letra de los 3 templates en versiones móvil
Se agrandaron y separaron los botones en versiones móvil
##### 13
Ajustes visuales a los tamaños de imágenes en vistas previas de proyectos
Vista de proyectos concluidos con proyectos de la base de datos
Ajustes visuales a la información de los proyectos
Generación de header y footer editable


# [v2.3.5.2] - 29 de marzo de 2022

##### Tortilla
Actualización del informe anual y de misión/visión
##### MND
Código para seguimiento de OWA
##### Huareches
- Ajustes al servicio que calcula la utilidad y la inversión
- Ajustes al reporte de ventas por producto se ocultaron las ventas canceladas
##### SuperSoya
- Ajustes en los servicios que traian la información de producto y proveedores
- Se agrego la carga de productos desde excel

# [v.2.0.9.1] - 25 de septiembre de 2021

##### INVENTARIO Y PUNTO DE VENTA

- Si un producto en el inventario no alcanza para cubrir una venta debe mandar una alerta
- Si no tiene accesos directos se debe esconder ese apartado
- En inventario: poner imagen default (no-image)
- Ajustes visuales al m�dulo de inventario
- Se corrige problema con los accesos directos

##### BUZZ

- Redise�o de acuerdo con los comentarios de Andrea
- El QR aparec�a cortado
- La imagen del profile se debe ver igual que en la card
- Esconder el correo 1 de la VCF
- Separar permalink para card y permalink para profile y el de profile puede ser editable y el de la card no
- El fondo y la foto del profile debe ser diferente del de la card
- El card no se debe poder indexar, el profile si

##### FOOD FOR LIFE

- Cambiar el color de la letra de los Drop ins (ver imagen 1)
- Separar nombre y apellidos (a�adir casilla de apellidos)
- A�adir una casilla con la fecha de nacimiento
- A�adir una casilla donde se acepten los legales (Aviso de privacidad, uso de imagen, pol�tica de devoluci�n, etc), es un checkbox
- Una vez que est�s en la revisi�n de la compra, poder regresar a datos de la compra para editar los datos.
- En las pruebas que hicimos, cuando estas en la secci�n de revisi�n de la compra, el tel�fono no aparece
- VENTANA DE PAGO REALIZADO
- Indicar que llegar� un mail con las indicaciones para entrar al Drop In y que la contrase�a para usuario tambi�n llega por correo.
- A la tabla de inscripciones recientes se debe agregar el campo de nombre de curso

##### GOLFHUB

- En el apartado 2. BAHIAS debe aparecer la primera bah�a siempre por default sin tener que presionar el bot�n Agregar bah�a
- Un checkin puede realizarse en horas "reales" pero una reserva en horas "cerradas

##### EL DESASTRE

- En la vista de b�squeda por proveedor mostrar el SKU en el frontend
- En todas las tablas de punto de venta dejar c�mo default 50 registros en la tabla
Checklist
- Un usuario debe poder cancelar una venta en caso de que se haya registrado de forma incorrecta
- Se redise�a por completo la vista de producto

##### VIND GROUP

- Ajuste en app para solo capturar los datos del d�a
- Se cargan todos los datos al panel de Clever Cloud
- Ajustes y correcci�n de errores en panel de Clever Cloud

##### LILLAS FARVEL

- Reporte de carritos abandonados


##### TERRAFIRME

- Ajustes en la b�squeda

##### TORTILLA

- Ajustes visuales y correcci�n de errores


##### MENGUZ

- Cambio en logotipo

##### COMPTELG

- Ajuste en cateogor�as de sitio web

##### CLEVER CLOUD

- Ajustes al nuevo sitio clevercloud.mx


## [v.2.0.8.2] - 19 de septiembre de 2021


##### DESASTRE

- Ajustar la carga masiva de inventario
- Implementar arquitectura y flujo para gestionar las adquisiciones de productos

##### FOOD FOR LIFE

* Ordenamiento de temas y profesores
* Ajustes varios en perf�l privado del usuario
* Automatizaci�n de env�o de correos de inscripci�n y de contrase�a

##### LILLASFARVEL 

* Ajustes a la lading de producto y bolsa de compra

##### TERRAFIRME 

* Nueva vista de b�squeda de propiedades
* Poner bot�n para mostrar en el sitio la landing de un producto

##### GOLFHUB
* Conectar pago con mercado pago

##### TORTILLA

* Ajuste generales a directorio y correcci�n de errores

##### BUZZ

* Se habilita un bot�n para enviar correo de recuperaci�n de contrase�a a un usuarios de la BUZZ Card

##### CLEVER CLOUD

- Desarrollar webiste nuevo de clever cloud
- Poner bot�n para mostrar en el sitio la landing de un producto
- Integrar pagos con stripe



## [v.2.0.8.1] - 11 de septiembre de 2021

##### VINDGROUP

- Primera versi�n de app mobile para reportes diarios y semanales en campo
- Estrucutura b�sica principal de nuevo proyecto en panel Clever Cloud

##### FOOD FOR LIFE

- Activar e inactivar cursos desde clever cloud
- Ajuste en la forma de mostrar los cursos
- Reporte de usuarios inscritos

##### BUZZ

- Logo de rayito ahora es blanco en BUZZ PROFILE

##### XDIVISION

- Bot�n de whatsapp flotante en negro

##### TORTILLA

- Se instal� pixel de facebook

##### CLEVER CLOUD

- Nuevo look and feel para el inicio de sesi�n a Clever Cloud
- Insertar usuarios ya existentes en superadmin > usuarios
- Filtro en las fechas de reporte de corte diario del punto de venta


## [v.2.0.7.2] - 4 de septiembre de 2021

##### GOLFHUB

- Se redise�� el flujo de check-in en el panel de Clever Cloud
- Botones para seleccionar Zona ahora son im�genes
- Se genera un c�digo QR al finalizar la reserva
- Cambios a la p�gina de agradecimiento
- En formulario de registro, si el correo ya existe debe mostrar un mensaje "este correo electr�nico ya est� registrado"
- En formulario de registro, Quitar "C�mo nos conociste"
- En formulario de registro, A�adir campo: �Est�s inscrito a alg�n club de golf? S� - No
- En formulario de registro, Nuevo campo de apellidos
- En formulario de registro, En formulario de nuevo-cliente: Poner combo �Eres mexicano o extranjero?
- En formulario de registro, Si eres mexicano, pedir c�digo postal
- En formulario de registro, Si eres extranjero, mostrar lista de pa�ses
- PoC: Se revisaron algunas librer�as de Fecha y Hora para MOBILE

##### FOOD FOR LIFE

- En landing de diplomado se muestra formulario de HubSpot
- En landing de taller se muetra bot�n para inscribirte
- Gesti�n de c�digos de descuento
- Pago de cursos desde sitio web
- Antes de pagar se puede aplicar un c�digo de descuento
- Conexi�n con MercadoPago y Paypal para el cobro
- Agregamos color de fondo (bdc3b3) a las secciones indicadas
- Fix: reparamos el problema que hab�a para iniciar sesi�n
- Fix: se elimina foto de m�s en la secci�n de nosotros

##### BUZZ

- Se instala Google Analytics en BUZZ CARD y BUZZ PROFILE
- Se implement� login para usuarios externos y se habilita una secci�n para editar la Buzz Profile
- Se agregaron campos solicitados al VCF
- Al cambiar el nombre no se deber�a cambiar el permalink ni en el Panel ni en el perfil public
- Se elimin� el rect�ngulo de un color m�s obscuro al inicio de la BUZZ Card
- El QR peque�o ya no ser ve recortado en la BUZZ card y se elimin� el bot�n de descarga
- Se agrega el color negro para la BUZZ CARD
- Ahora se puede subir el logo de una empresa desde el panel de Clever Cloud
- Fix: no se guardaba correctamente el VCF
- Fix: el panel ahora permite guardar una URL sin http o https

##### FUNDACI�N TORTILLA

- Ajustes en la visaulizaci�n de la landing de proyecto del directorio
- Migraci�n de funcionalidad de app publicidad a panel v2

##### EL DESASTRE

- Se implementa tabulador de corte diario
- Agregar b�squeda por SKU y si se encuentra un resultado, agregar directo al carrito

##### HUARACHES

- Agregar b�squeda por SKU y si se encuentra un resultado, agregar directo al carrito

##### TERRAFIRME

- Se implementa formulario para crear alerta en caso de no haber encontrado alguna propiedad de inter�s

##### LILLAS FARVEL

- Agregar la opci�n "Tienda" en el header y que me lleve a la tienda completa
- En mobile, hacer m�s peque�o el men�n desplegable de la bolsa de compras

##### CLEVER CLOUD

- Se implementa Mi Perfil en panel v2
- Ajustes visuales a la edici�n de art�culos de blog


## [v.2.0.7.1] - 30 de agosto de 2021

##### ANALYSE

- Se conecta formulario con nuevo env�o de correo


##### FOOD FOR LIFE

- Conexi�n de talleres y diplomados con sitio web
- Formulario de Hubspot en Contacto

##### EL DESASTRE / HUARACHES

- Bugfix: en carga de productos por excel para quitar los espacios en ambos extremos de un valor
- Bugfix: en carga de productos por excel para guardar correctamente los acentos en campo caracter�sticas.
- En reporte de ventas ajuste de b�squeda por filtro tipo de pago


##### FUNDACI�N TORTILLA

- Migraci�n de funcionalidad de app directorio a panel v2

##### CLEVER CLOUD

- Se implementa primera versi�n de home
- En administrador, ahora se puede agregar un usuario aunque ya exista en la base de datos
- Bugfix, en ecommerce, no se pod�an agregar im�genes a la galer�a de fotos del producto
- Bugfix, en ecommerce, no aparec�an los datos de los productos por la implementaci�n del nuevo editor de texto con formato



## [v.2.0.6.2] - 21 de agosto de 2021

##### TORTILLA

- Se aplica font Calibri en vista de proyecto
- Se corrige tama�o de banners de Directorio

##### TERRAFIRME

- Ajustes en footer: se quitan comillas y se aliea el logotipo
- Ajustes en landing de propiedad: se alinea correctamente la estrella de favorito
- Se corrige el error que no mostraba el �cono de la p�gina en la landing de propiedad

##### BUZZ

- El bot�n cont�ctame ahora es editable
- Se implement� login para usuarios externos y se habilita una secci�n para editar la Buzz Card
- Desde el panel se puede editar el Buzz Profile de todos los usuarios

##### GOLFHUB

- Formulario para checkin
- Mapa de bah�as conectado con reserva y checkin

##### FOOD FOR LIFE

- Los usuarios ahora pueden iniciar sesi�n en su espacio personalizado de Food For Life
- El contenido del sitio se conect� con el panel de Clever Cloud

##### HUARACHES

- En el ticket ahora sale el nombre de la empresa
- Se cambia etiqueta de productos sin existencias f�sicas para mayor claridad
- Bugfix: Carga masiva considera codificaci�n correcta para acentos en caracter�sticas
- Bugfix: en pago dividido no hac�a bien la cuenta
- Bugfix: las ventas con cuenta dividida ya contabilizan en el reporte por efectivo o tarjeta
- Bugfix: en reporte de ventas no sumaba bien en la carga inicial
- Bugfix: en ventas mayores a 1000 en el pago en efectivo no registraba correctamente el campo paga_con
- Bugfix: en inventario no se mostraban correctamente las existencias


##### EL DESASTRE

- Sitio web conectado a Clever Cloud
- En el ticket ahora sale el nombre de la empresa
- Se cambia etiqueta de productos sin existencias f�sicas para mayor claridad
- Bugfix: Carga masiva considera codificaci�n correcta para acentos en caracter�sticas
- Bugfix: en pago dividido no hac�a bien la cuenta
- Bugfix: las ventas con cuenta dividida ya contabilizan en el reporte por efectivo o tarjeta
- Bugfix: en reporte de ventas no sumaba bien en la carga inicial
- Bugfix: en ventas mayores a 1000 en el pago en efectivo no registraba correctamente el campo paga_con
- Bugfix: en inventario no se mostraban correctamente las existencias

##### CLEVER CLOUD

- Migraci�n de clever app Blog a v2


## [v.2.0.6.1] - 15 de agosto de 2021

##### EDTECH

- Se conecta landing de insignia individual con API p�blica del learning center para obtener datos de una insignia

##### GOLFHUB

- Se ajusta el dise�o de la reservaci�n en versi�n m�vil 

##### ANALYSE

- Se corrige el recuperar contrase�a
- Se permite la carga de archivos de hasta 100MB
- Se cambi� la direcci� de correo electr�nico de Analyse


##### TORTILLA

- En vista de proyecto, separar n�mero telef�nico
- En vista de proyecto, al dar click en tel�fono o mail me abre el app adecuada
- BUG: En galeria de fotos al borrar una foto se est�n eliminando todas
- BUG: En galeria de fotos nos est�n funcionando las flechas


##### FOOD FOR LIFE

- App Webinars: se agrega campo de descripci�n
- App Webinars: se podr� eliminar registros del temario e �conos

##### BUZZ

- Se agrega todo el cat�logo de redes sociales y desde el panel se puedes elegir cualquiera
- Se elimin� el mensaje que sale en desktop pero solo en la Buzz CARD


##### MENGUZ

- Liberaci�n de website a dominio
- Ajustes en la barra lateral izquierda de filtros
- Se agrega apartado de Licores al header
- Se implementa mensaje de agradecimiento despu�s del env�o de correo

##### TERRAFIRME

- Poner logo de llave Terrafirme y quitar guion del header
- Agregar la misma animaci�n de carga como la de X Division pero en color de Terra #B79058
- Cambiar pie de p�gina a 2021
- Cambiar la direcci�n por �Corporativo Parque Tecnol�gico, Piso 6. Prol. Tecnol�gico 801, San Pablo 76130, Quer�taro, Qro.� en p�gina de inicio y de contacto
- En el filtro principal al momento de poner el precio que vayan saliendo las comas (ver imagen "precio-con-comas")
- Logo completo al pie de p�gina en vez de s�lo la llave (tratar de que sea del mismo tama�o de la llave y alineado)
- Cambiar el bot�n del WhatsApp como el de la p�gina Come Verde
- En el formulario de contacto: que el formato en el que dejan sus datos sea condicional, es decir; que en tel�fono s�lo se acepten n�meros y que en el correo si no hay un �@� no lo deje pasar al siguiente paso.

##### HUARACHES

- En inventario: Se genera un c�digo de barras para cada producto por su SKU
- En Inventario: El combo de categor�as se llena con las categor�as de Huaraches
- En POS: El combo de categor�as se llena con las categor�as de Huaraches
- En POS: Se elimina campo "categor�a" al momento de agregar un producto al ticket de venta
- En POS: Se muestra el nombre de la instancia seg�n sea el caso

##### CLEVER CLOUD

- Migraci�n de env�o de correos de contacto desde Mailjet
- Upgrade visual a la tabla de productos del inventario


## [v.2.0.5] - 9 de agosto de 2021


##### EL DESASTRE

- En POS: Al agregar producto ahora no se guarda en el inventario
- Reporte de productos que est�n por agotarse
- M�dulo de gesti�n de facturas
- Ahora se pueden manejar productos que no dependen de existencias f�sicas
- Ahora se puede manejar el pago dividivo
- M�dulo de control de efectivo


##### TORTILLA

- Landing de directorio (buscador)
- Revisi�n de todo el flujo panel-sitio


##### FOOD FOR LIFE

- Vista de contacto
- Vista de curso individual
- Vista de inicio de sesi�n
- Cambio en color de t�tulos y video de youtube
- En Panel: Ajustes de dise�o


##### MENGUZ

- Orden alfab�tico de las cateogor�as
- Dejar el cat�logo de productos a 3 columnas
- �cono de whatsappa a lado de cont�ctanos
- Borde "on-hover" de color vino
- Barra de b�squeda en header
- Filtros de categor�a y precio
- En panel: se implementa m�scara de precio


##### BUZZ

- Al cambiar el color tambi�n cambia el fondo
- Los contornos se hacen curveados
- Bot�n de contactanos ya abre whatsapp
- Se cambia hamburguesa por rayito
- Al dar click en QR se muestra un pop up con el QR en grande
- Se eliminan campos que sobraban en el panel


##### GOLFHUB

- Formulario de registro de nuevo cliente desde website
- Ajustes visuales al proceso de reservaci�n
- Redise�o de backend para proceso FULL reserva-checkin

##### TERRAFIRME

- En vista de propiedad: Descripci�n de propiedad justificada
- En vista de propiedad: Texto "Agenda tu cita" en color negro
- En vista de propiedad: Bot�n de favorito a un lado de "Agenda tu cita"


##### EDTECH

- Landing de cada insignia para compartir en redes sociales



##### CLEVER CLOUD

- PoC, suscripciones con API Stripe


## [v.2.0.4] - N/A

##### EL DESASTRE

- Eliminar datos adicionales de un producto del inventario
- Se muestra un mensaje "buscando" al lanzar la b�squeda
- Manejo de solicitudes de facturaci�n
- Editar permisos de usuarios

##### TORTILLA

- Permalink sale con el gui�n bajo
- Filtro de categor�as ya funciona
- Texto manual al campo de Redes Sociales
- Ajustes a landing de proyecto
- Gracias por registrarte
- Vista de resultados no encontrados
- Vista de resultados
- Formulario para registrarse al directorio
- En panel: ahora pueden crear/editar categor�as y subcategor�as
- En panel: ahora pueden crear/editar ubicaciones

##### FOOD FOR LIFE

- Propuesta visual secci�n Talleres
- Propuesta visual secci�n Monica Strauss
- Propuesta visual secci�n Diplomados
- Propuesta visual secci�n Nosotros
- Ajustes a landing
- En panel: se agregan botones que faltaban

##### MENGUZ

- Ajuste al combobox de categor�a en el buscador
- Se reduce el header para el t�tulo en el cat�logo y en cont�ctanos
- Se implementa una primera versi�n de navegaci�n por categor�as
- En panel: se regresa un mensaje de warning cuando un usuario no agrega todos los datos necesarios para crear un producto

##### BUZZ

- Los links quedan c�mo card y profile
- Ajustes a card para que se vea id�ntica al mockup
- Ajustes a profile para que se vea id�ntica el mockup
- En panel: un usuario administrador puede hacer el cambio de la imagen de fondo
- En panel: se puede cargar un gif editable desde el panel

##### GOLFHUB

- Ajustes visuales a header y botones que segu�an en color naranja


##### CLEVER CLOUD

- Landing de internship
- Login ajustado correctamente a versi�n movil
- Se libera el Recuperar contrase�a, desde el login y desde el panel



## [v.2.0.3] - 2021/07/10


##### EL DESASTRE

- Gestionar caracter�sticas adicionales desde el panel
- Bugfix de carga de columnas vac�as
- Reporte de proveedores desde panel
- Se solucion� b�squeda por categor�a
- Filtrar por usuario que realiza la venta: revisar si estamos guardando la informaci�n del usuario que registra la venta
- Agregar hora al reporte
- Agregar usuario al reporte
- Cambiar titulos de columa: ID DE VENTA => ID y TIPO DE PAGO => TIPO
- Evento keyup al input de busqueda
- Acceso directo es la primera ventana que est� seleccionada
- Se corrige el reporte de ventas en excel (columna de productos) y se agrega un dropdown en el subheader con los botones para la descarga en excel y pdf
- Eliminar producto: el producto no se elimina con DELETE, se marca su campo ACTIVO = 0... Es importante revisar que no aparezca ning�n ACTIVO = 0 en el cat�logo de productos ni en el punto de venta
- Implementar filtro de b�squeda por categor�as
- Implementar filtro de b�squeda por EDITORIAL, PROVEEDOR
- Descargar datatable en PDF
- Descargar datatable en Excel
- Estandarizar vista con sub-men�
- Quitar columnas: adquisici�n, tipo de costo, valor de costo
- El bot�n de editar debe estar en formato estandar
- Gesti�n de accesos directos

##### GOLFHUB

- Mockup de reservaci�n desde sitio web
- Cambio en los menus y submenus, verificaci�n de versi�n mobile, cambio de tipo de bahia a combobox y maximo 4 bahias solucionado
- Ajuste al panel de reservaciones en fechas
- Avance de landings de agradecimiento


##### BUZZ

- Mensaje "solo en m�viles"
- Redes sociales desde panel a la tarjeta
- Color de tarjeta digital
- Generar en autom�tico QR
- Guardar contacto con VCF


##### UBARI

- Estandarizaci�n de vistas del panel
- En la vista de cotizaci�n de lotes se implemento el sub-men� con los botones para imprimir y generar  una cotizaci�n y se agregaron los iconos correspondientes
- Se agregan a los inputs de precio, apartado, enganche, anualidad 1 y anualidad 2 un "input-group" para indicar su tipo de valor. 
- Se modifica el proceso para generar el calculo en cotizacion y expediente de los pagos en base al porcentaje de enganche, anualidad 1 y anualidad 2


##### FOOD FOR LIFE

- Inscripci�n de alumnos a cursos


##### MENGUZ

- Burbuja de chat whatsapp
- Correcci�n de datos de contacto
- Aviso de privacidad
- Ajustes de feedback


##### CLEVER CLOUD

- Recupera contrase�a
- B�squeda de usuarios al agregar permisos con email
- Redise�o de m�dulo para gestionar contenido del website
- Al insertar / editar una instancia se autogenera el HASH
- Galer�a de fotos de un producto del ecommerce


##### BASE DE DATOS

- Agregar columnas a TBL_POS_ACCESOS_DIRECTOS
- A todos los m�dulos y vistas cambiar texto a primera may�scula y todas min�sculas
- Se agregan 4 registros a TBL_SUPERADMIN_VISTAS
- Se agregan tablas nuevas de WEBINARS: TBL_WEBINARS_CURSOS_DETALLES, TBL_WEBINARS_PAGO, TBL_WEBINARS_USUARIOS




## [v.2.0.2] - 2021/06/16

### LO NUEVO

##### BUZZ
- Vistas card y profile de acuerdo al mockup

##### APPDEL GO TO CONNECT
- Modificaciones solicitadas a la landing page gotoconnect.appdel.com.mx
- Se agrega campo de Apellidos
- Se env�a recaptcha al server para su validaci�n
- Se reeemplazan las ocurrencias de "JIVE" por "GOTOCONNECT"

##### MENGUZ
- P�gina de contacto 100% funcional
- Ajuste en UX de filtro de categor�as

##### FORMULARIO COVID
- Primer release de prueba de concepto


### AJUSTES

##### FUNDACI�N TORTILLA
- Logo derecho ahora se queda alineado con la barra de b�squeda
- Logo de fundaci�n dond� se queda con un alto autom�tico
- Barra derecha queda con el mismo margen top en todas las pantallas
- Directorio con multiubicaci�n implementado

##### FOOD FOR LIFE
- Se puede editar el formato tanto de la descripci�n del instructor c�mo de la descripci�n del tema


### BASE DE DATOS
- Nueva tabla TBL_CUSTOM_COVID_FORM_SUBSCRIPTORES
- Actualizar tablas de directorio



## [v.2.0.1] - 2021/06/09

### LO NUEVO

##### BUZZ
- Propuesta de website

##### DESASTRE
- Propuesta de website
- Reporte de ventas por editorial y proveedor

##### ONETONE
- Variantes
- Ordenes
- Contacto

### AJUSTES

##### PLEGACITY
- Cambio en direcci�n de email y en mapa de google

##### EDTECH SOCIETY
- Reemplazo en imagen de landing "beyond hybrid"

##### FUNDACI�N TORTILLA
- Cambios en secci�n "Nosotros"
- Men� superior: el logotipo quedo alineado con la barra de b�squeda
- Footer ya no se encima en instagram
- Ancho para banner horizontal en articulos
- Correcci�n en integraci�n de API Instagram

##### MENGUZ
- Ajuste m�nimo en productos
- Se muestra clave interna de Menguz c�mo SKU en cat�log
- Bot�n para contacto por whatsapp en cada producto
- Actualizar lista de precios y de categor�as

##### GRAND UBARI
- Quitar campo de promoci�n cuando no se elige niguna
- Opci�n para subir imagen de manera manual
- Logotipo, tel�fono y direcci�n de contacto en cotizaci�n
- Agregar m�s campos para el expediente

### BASE DE DATOS

- Nueva tabla en TBL_ECOMMERCE_VARIANTES
- Nuevos campos en TBL_CUSTOM_UBARI_EXPEDIENTES
- Nueva tabla TBL_CUSTOM_UBARI_PLANOS
- INSERT productos y categorias del ECOMMERCE MENGUZ