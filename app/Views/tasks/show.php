<h1>Detalle de tarea</h1>

<p><strong>ID:</strong> <?= $task['id'] ?></p>
<p><strong>Descripción:</strong> <?= esc($task['description']) ?></p>
<p><strong>Creado:</strong> <?= $task['created_at'] ?? 'N/A' ?></p>
<p><strong>Actualizado:</strong> <?= $task['updated_at'] ?? 'N/A' ?></p>

<a href="<?= site_url('tareas/edit/' . $task['id']) ?>">Editar</a>
<form action="<?= site_url('tareas/delete/' . $task['id']) ?>" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta tarea?');">
    <button type="submit">Eliminar</button>
</form>
<a href="<?= site_url('tareas') ?>">← Volver a la lista</a>
