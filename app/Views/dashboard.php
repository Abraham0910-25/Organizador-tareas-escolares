<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Bienvenida</title>
</head>
<body>
    <nav>
        <span>Hola, <?= session('name') ?></span> |
        <a href="<?= site_url('users/profile') ?>">Perfil</a> |
	<?php if (session('administrator')): ?>
        <a href="<?= site_url('users') ?>">Usuarios</a> |
	<?php endif; ?>
        <a href="<?= site_url('tareas') ?>">Tareas</a> |
        <a href="<?= site_url('users/logout') ?>">Cerrar sesión</a>
    </nav>
    <h1>Te damos la bienvenida</h1>
</body>
</html>
