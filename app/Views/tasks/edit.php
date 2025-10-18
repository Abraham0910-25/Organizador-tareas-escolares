<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Tarea</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 40px;
      background-color: #f4f4f4;
    }
    h2 {
      color: #333;
    }
    form {
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      max-width: 400px;
    }
    label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
    }
    input[type="text"] {
      width: 100%;
      padding: 8px;
      margin-bottom: 12px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    button, a {
      padding: 10px 15px;
      text-decoration: none;
      border: none;
      border-radius: 4px;
      margin-right: 10px;
    }
    button {
      background-color: #28a745;
      color: white;
      cursor: pointer;
    }
    a {
      background-color: #dc3545;
      color: white;
    }
  </style>
</head>
<body>

  <h2>Editar Tarea</h2>

  <form method="POST" action="<?= site_url('tareas/update/' . $task['id']) ?>">
    <label for="description">Descripción</label>
    <input type="text" name="description" value="<?= esc($task['description']) ?>" required>

    <button type="submit">Guardar</button>
    <a href="<?= base_url('tasks') ?>">Cancelar</a>
  </form>

</body>
</html>

