<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
</head>
<body>
    <h2>Crear cuenta</h2>

    <?php if(session()->getFlashdata('error')): ?>
        <p style="color:red"><?= session()->getFlashdata('error') ?></p>
    <?php endif; ?>

    <form action="<?= site_url('users/store') ?>" method="post">
        <label>Nombre:</label>
        <input type="text" name="name" required><br>

        <label>Correo:</label>
        <input type="email" name="email" required><br>

        <label>Contraseña:</label>
        <input type="password" name="password" required><br>

        <label>Confirmar contraseña:</label>
        <input type="password" name="confirm_password" required><br>

        <button type="submit">Registrarse</button>
    </form>
</body>
</html>
