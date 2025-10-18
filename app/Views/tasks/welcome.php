<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
</head>
<body>
    <header>
        <nav>
            <a href="<?= site_url('/') ?>">Home</a>
            <button onclick="setLanguage('en')">English</button>
            <button onclick="setLanguage('es')">Español</button>
            <a href="<?= site_url('registro') ?>">Sign up</a>
            <a href="<?= site_url('login') ?>">Log in</a>
        </nav>
    </header>

    <main>
        <h1>Bienvenido al sistema organizador de tareas escolares</h1>
        <p>Selecciona tu idioma y accede para comenzar.</p>
    </main>

    <script>
        function setLanguage(lang) {
            // Aquí puedes guardar el idioma en localStorage o enviarlo al backend
            alert("Idioma cambiado a: " + lang);
        }
    </script>
</body>
</html>
