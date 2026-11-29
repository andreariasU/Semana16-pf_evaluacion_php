<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
  <h1>Editar Usuario</h1>
  <form action="editar.php?id=<?php echo $usuario["id"] ?>" method="POST" >
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario["nombre"], ENT_QUOTES, "UTF-8") ?>">
    <input type="text" name="correo" value="<?php echo htmlspecialchars($usuario["correo"], ENT_QUOTES, "UTF-8") ?>">
    <button type="submit">Actualizar Usuario</button>
  </form>

   <!-- Mostrar errores -->
  <?php if (!empty($errores)) { ?>

    <div class="alerta alerta--error" role="alert">

      <?php foreach ($errores as $error) { ?>

        <p><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>

      <?php } ?>

    </div>

  <?php } ?>

  <p>
    <a href="index.php">Volver a la lista</a>
  </p>
</body>
</html>