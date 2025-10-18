<h1>Iniciar sesión</h1>
<form action="<?= site_url('users/authenticate') ?>" method="post">
    <label>Correo:</label>
    <input type="email" name="email" required><br>

    <label>Contraseña:</label>
    <input type="password" name="password" required><br>

    <button type="submit">incia sesion</button>
</form>
