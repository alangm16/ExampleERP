<?php
http_response_code(503);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mantenimiento - Medicinas ULTRA</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: #f2f2f2;
            color: #003366;
            font-family: Arial, sans-serif;
            text-align: center;
        }
        .logo {
            width: 260px;
            height: 44px;
            margin-bottom: 20px;
        }
        .container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 13px;
            display: inline-block;
            box-shadow: inset 20px 0 #d71920, inset 40px 0 #003366, 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 600px;
        }

        h1 {
            font-size: 40px;
            color: #003366;
        }
        p {
            font-size: 18px;
        }
        img {
            width: 250px;
            height: auto;
            margin: 5px auto;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #003366;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover {
            background-color: #d71920;
        }
        .link:hover{
            color: #d71920;
        }
    </style>
</head>
<body>
    <img src="logo3.png" alt="Logotipo de la empresa" class="logo"> 
    <div class="container">
        <h1>¡Estamos en mantenimiento!</h1>
        <p>Estamos trabajando para mejorar nuestro sitio. Vuelve pronto.</p><br><br>
        <p>
            Líneas de contacto:<br>
            Correo: <strong> ventas@medicinasultra.com </strong> <br>
            Tel: 
            <a target="_blank" href="https://wa.me/523328340441" style="all: unset; text-decoration: underline; cursor: pointer;"> 
                <strong class="link"> 33 2834 0441 </strong> 
                <svg
                    width="25"
                    height="25"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M12.04 2C6.52 2 2 6.32 2 11.62c0 2.18.73 4.2 1.97 5.83L2 22l4.72-1.23c1.6.88 3.42 1.42 5.33 1.42 5.52 0 10.04-4.32 10.04-9.62S17.56 2 12.04 2zm0 17.56c-1.74 0-3.38-.48-4.8-1.4l-.34-.22-2.8.74.75-2.68-.22-.34c-1.06-1.48-1.62-3.2-1.62-4.99 0-4.5 3.93-8.16 8.73-8.16s8.73 3.66 8.73 8.16-3.93 8.16-8.73 8.16zm4.78-6.14c-.26-.13-1.55-.76-1.79-.84-.24-.09-.42-.13-.6.13-.17.26-.69.84-.84 1.01-.15.17-.31.2-.57.07-.26-.13-1.1-.4-2.1-1.26-.78-.67-1.3-1.5-1.46-1.76-.15-.26-.02-.4.11-.54.11-.11.26-.3.4-.46.04-.05.07-.1.1-.14.07-.13.04-.24-.02-.34-.07-.09-.6-1.44-.82-1.98-.22-.53-.44-.46-.6-.47-.15-.01-.31-.01-.47-.01s-.44.06-.66.3c-.22.24-.86.84-.86 2.04s.88 2.38 1 2.54c.13.15 1.72 2.62 4.17 3.68 1.47.63 2.05.68 2.79.57.43-.06 1.34-.55 1.52-1.08.19-.54.19-1 .13-1.08-.06-.09-.24-.15-.5-.28z"
                        fill="#25D366"
                    />
                </svg>
            </a> 

        </p>
        <img src="dia-laboral2.gif" alt="Mantenimiento en progreso">
        <p>
            Medicinas Ultra agradece tu paciencia.

        </p>
    </div>
</body>
</html>
