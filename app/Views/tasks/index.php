<!DOCTYPE html>
<html>
<head>
	<title>Mis tareas</title>
</head>
<body>
	<h1>Lista de tareas</h1>
 <form method="GET" action="<?= site_url('tareas/buscar') ?>">
    <input type="text" name="q" placeholder="Buscar tarea..." required>
    <button type="submit">Buscar</button>
</form>

	<ul>
		<?php foreach ($tasks as $task): ?>
			<li><?= esc($task['description']) ?></li>
			<a href="<?= site_url('tareas/edit/' . $task['id']) ?>">[editar]</a>
			<form action="<?= site_url('tareas/delete/' . $task['id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('deseas elimiras esta tarea?');">
			<button type="submit">[eliminar tarea]</button>
			</form>
			<a href="<?= site_url('tareas/ver/' . $task['id']) ?>">[ver]</a>

		<?php endforeach; ?>
	</ul>
		<a href="<?= site_url('dashboard') ?>">Volver al panel</a>

</body>
</html>	
