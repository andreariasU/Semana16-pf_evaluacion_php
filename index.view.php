<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
  <h1>Gestión de Usuarios</h1>
  <form action="index.php" method="POST" novalidate>
    <input type="text" name="nombre" placeholder="Nombre" value="<?php echo htmlspecialchars($nombre, ENT_QUOTES, "UTF-8"); ?>">
    <input type="email" name="correo" placeholder="Correo" value="<?php echo htmlspecialchars($correo, ENT_QUOTES, "UTF-8"); ?>">
    <button type="submit">Agregar Usuario</button>
  </form>

  <!-- Mostrar errores -->
  <?php if (!empty($errores)) { ?>

    <div class="alerta alerta--error" role="alert">

      <?php foreach ($errores as $error) { ?>

        <p><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>

      <?php } ?>

    </div>

  <?php } ?>

    <!-- Mostrar mensaje de éxito -->
  <?php if (isset($_GET["agregado"])) { ?>

    <div class="alerta alerta--exito" role="status">
      <p>¡Usuario agregado correctamente!</p>
    </div>

  <?php } ?>

  <h2>Lista de Usuarios</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Correo</th>
      <th>Acciones</th>
    </tr>
    <?php foreach($usuarios as $usuario){  ?>
    <tr>
      <td><?php echo htmlspecialchars($usuario["id"]); ?></td>
      <td><?php echo htmlspecialchars($usuario["nombre"]); ?></td>
      <td><?php echo htmlspecialchars($usuario["correo"]); ?></td>
      <td>
        <a href="editar.php?id=<?php echo $usuario["id"] ?>">Editar</a>
        <a href="eliminar.php?eliminar=<?php echo $usuario["id"] ?>">Eliminar</a>
      </td>
    </tr>
    
      <?php } ?>

  </table>

</body>
</html>