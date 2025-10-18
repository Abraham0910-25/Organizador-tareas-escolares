<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil de Usuario</title>
</head>
<body>
    <h1>Perfil de <?= esc($user['name']) ?></h1>
    <ul>
        <li><strong>Nombre:</strong> <?= esc($user['name']) ?></li>
        <li><strong>Email:</strong> <?= esc($user['email']) ?></li>
        <li><strong>Fecha de creación:</strong> <?= esc($user['created_at']) ?></li>
        <li><strong>Administrador:</strong> <?= $user['administrator'] ? 'Sí' : 'No' ?></li>
    </ul>
    <a href="<?= site_url('dashboard') ?>">Volver al panel</a>
</body>
</html>
