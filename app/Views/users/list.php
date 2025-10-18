<h1>Lista de usuarios</h1>
<ul>
    <?php foreach ($users as $user) : ?>
    <li>
        <?= esc($user['name']) ?> (<?= esc($user['email']) ?>)
        <a href="<?= site_url('users/view/' . $user['id']) ?>">Ver perfil</a>

        <?php if (!$user['administrator']) : ?>
        <form action="<?= site_url('users/promote/' . $user['id']) ?>" method="post">
        </form>
        <?php endif; ?>
    </li>
	<button type="submit" onclick="return confirm('¿Convertir en admin')">Convertir en admin</button>

    <?php endforeach; ?>
</ul>

<a href="<?= site_url('dashboard') ?>"><button>← Volver al panel</button></a>
