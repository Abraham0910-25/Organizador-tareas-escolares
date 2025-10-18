<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            text-align: center;
            padding: 50px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        a.button {
            display: inline-block;
            margin: 10px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        a.button:hover {
            background: #0056b3;
        }

        /* El estilo para el botón de las imágenes no estaba en a.button, sino en button:hover.
           Añado un estilo base para que los botones de idioma se vean bien */
        button {
            padding: 8px 15px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background-color: #007bff; /* Color similar al de los enlaces */
            color: white;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bienvenido al sistema organizador de tareas escolares</h1>
        <p>Selecciona tu idioma y accede para comenzar.</p>

        <div>
            <button onclick="setLanguage('es')">Español</button>
            <button onclick="setLanguage('en')">English</button>
        </div>

        <br>

        <a href="<?= site_url('users/register') ?>" class="button">Registrarse</a>
        <a href="<?= site_url('users/login') ?>" class="button">Iniciar sesión</a>
    </div>

    <script>
        function setLanguage(lang) {
            alert("Idioma seleccionado: " + lang);
            // Aquí podrías guardar en localStorage o enviar al backend
        }
    </script>
</body>
</html>
