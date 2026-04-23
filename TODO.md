
X Nombre de Módulo en topnav
X Problema cuando se da de alta un nuevo usuario no se pueden dar permiso a los módulos y vistas
X No se ven las vistas de blogui en Modulos

X Liberar rama: polo/superadmin/fix-permisos-vistas-titulo-topnav
    x Cambiar navegación de Blogui en PROD


!!!! Liberar rama: polo/clevercloud/talento/ajustes-en-formulario-y-certificado
    - Ejecutar SQL
    - Dar permisos a usuarios a única instancia

    X Forumlario de talento
        X En formulario marcar si son de México o de otro país
            - RECUERDA QUE TIENE INSTRUCCIONES SQL
        X El formulario debe permitir subir nuevamente un registro aunque tenga el mismo mail
            X El formulario debe detectar que ya estaba registrado
                X Si tiene más de un mes permitirle re-intentar.
                X Si tiene menos de un mes, enviar alert
        X Agregar campo para describir sus motivos por los cuales quiere entrar a nuestro Clever Internship
    X Certificados de talento
        X Landing de certificado
        x Unificar módulos y datos de talento con certificados

=======================

- Analisis de espacio en disco

- Plan general de TALENTO - OPERACIONES - COMERCIAL
    - Módulos
        - Talento
        - Operaciones
        - Comercial 
        - Leaders
        - Devs 

- Asignación a equipos
    - Cuando llego a on-boarding, debo tener un step final para asignarlo a un equipo
    - Debo tener otro módulo con una vista para buscar a todos los devs y en qué equipo están
- Asignación a uno o varios proyectos
- Definición de metas del internship
- Evaluación mensual: autoevaluación y de devs
- Desarrollo de Roadmap (User Stories): Definición, Epica, DoR, Sprint, Story Points etc.
- Asignación de desarrolladores a User Stories
- Cierre de sprint
- Inicio de Sprint



- Envío de correo desde el Panel Clever Cloud en el administrador de usuarios
    - De bienvenida al panel
    - De cambiar contraseña
    - En Login: implementar botón de iniciar sesión con código




- Página de esperalo pronto que sea la 000-default

- Formulario de reclutamiento mejoras
    - Enviarlos a una landing
        - Que tenga folio
        - Que tenga sus datos
        - Que tenga links para seguirnos en redes
        - Botón para descargar su ficha
    - En panel
        - Hacer que la vista de candidatos sea la primera
        - Si es re-inscripción debo poder ver en el panel una etiqueta y su historial
        - Fix de scroll sobre scroll en vista de vacantes



- Blogui admin (Estadísticas)
    - Cantidad de usuarios totales
    - Registrados últimos 30 días, Registrados últimos 7 días, Registrados estos 7 días vs los anteriores
    - Listado de usuarios, sus datos y su interacción
    - Perfil de un usuario, lecturas, interacciones, algortimo para ti

- Blogui: Plan para soportar 1000 usuarios
    - Hacer maquetado
        - Blogui comunicación
        - Blogui challenges



CLEVER OPS
    TALENTO
        - Certificados finales
           - Unificar Instancias (3 de Clever en una Sola)
        - Asignar a equipos
        - Autoevaluaciones y evaluaciones de lideres
        - Cursos (decidir si internos o en website o en ambos)
    OPERACIONES
        - Equipos
        - Proyectos
        - Talento a Equipo y a Proyecto
        - Proyecto debe tener EPICAS e Historias y Sprints
        - Las historias van asignadas a un Talento
        - Las historias deben tener dias estimados y story points
        - Deben existir status muy claros en cada historia

- Arreglar navegación de clientes más importates
    - Mi usuario de Polo debe tener permisos a todas las vistas en todos los módulos en todas las instancias
        - Botón para darme permisos a todas las instancias activas en todos los módulos y todas la vistas
    - Debemos unificar Clever Talento con Clever 3.0
    - Mi usuario de @clevercloud.mx debe tener permisos solo a Clever, Clever 3.0 y Clever Talento
    
SUPERADMIN
    - Si mi usuario tiene permiso al módulo de Superadmin debo poder entrar desde Mi Perfil
    - Listado de usuarios con acceso a Superadmin.
    - Analizar conexión de Mailjet con Superadmin Clever Cloud para debbug de correos 
    - Ver tablas de soporte
    - Superadmin: Análisis de espacio en disco
        - Servicio para tomar nota diaria de incremento en disco 

- Clever Cloud (INFRA)
    - Si un usurio intenta entrar a una vista que no tiene permisos me debe madar un mensaje de seguridad
        - Esta actualización es crítica por que implica dar da alta todas las vistas en Base de Datos
    - Chat interno y notificaciones
    - Lista de pendientes y notificaciones
    - Recordatorios y notificaciones

- Clever Cloud: Planeación Clever Ops 
    - Roadmap Talento
    - Roadmap Operaciones
    - Roadmap Comercial
    - Roadmpa Infra



