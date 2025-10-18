<h1>Registro de usuario</h1>
<form action="<?= site_url('users/store') ?>" method="post">
    <label>Nombre:</label>
    <input type="text" name="name" required><br>

    <label>Usuario:</label>
    <input type="email" name="email" required><br>

    <label>Contraseña:</label>
    <input type="password" name="password" required><br>

    <button type="submit">Registrarse</button>
</form>
