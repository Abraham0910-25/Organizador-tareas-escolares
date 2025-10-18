<!DOCTYPE html>
<html>
<head>
    <title>Crear nueva tarea</title>
</head>
<body>
    <h1>Crear nueva tarea</h1>
	<?php if (isset($validation)): ?>
<div style="color: red;">
    <?= $validation->listErrors() ?>
</div>
<?php endif; ?>
    <form action="/tareas/guardar" method="post">
        <label for="description">Descripción:</label>
        <input type="text" name="description" id="description" required>
        <br><br>
        <button type="submit">Guardar tarea</button>
    </form>

    <a href="/tareas">← Volver a la lista</a>
</body>
</html>
