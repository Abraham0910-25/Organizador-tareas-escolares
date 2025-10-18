<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil de Usuario</title>
</head>
<body>
    <h1>Perfil de <?= esc(session('name')) ?></h1>
    <ul>
        <li><strong>Nombre:</strong> <?= esc(session('name')) ?></li>
        <li><strong>Email:</strong> <?= esc(session('email')) ?></li>
        <li><strong>Fecha de creación:</strong> <?= esc(session('created_at')) ?></li>
        <li><strong>Administrador:</strong> <?= session('administrator') ? 'Sí' : 'No' ?></li>
    </ul>
    <a href="<?= site_url('dashboard') ?>">Volver al panel</a>
</body>
</html>
