<?php 

  $host = 'localhost';
  $dbname = 'gestion_usuarios';
  $username = "root";
  $password = "";

  $errores = [];
  $nombre = "";
  $correo = "";
  $usuario = null;

  try{

    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

     $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verificar si pasa un ID para editar
    if(isset($_GET["id"]) && filter_var($_GET["id"], FILTER_VALIDATE_INT)){
    // Comprobar si existe un parámetro id en la URL(ejm: miweb.com/editar.php?id=1)
      $id = $_GET["id"];
      // Si el parámetro id existe en la URL, este valor se guarda en la variable id

      // Obtener los datos del comentario
      $sql = "SELECT * FROM usuarios WHERE id = :id";
      $resultados = $conexion->prepare($sql);
      // ->: El operador flecha sirve para acceder a un método o propiedad de un objeto.
      // prepare() deja lista una consulta con huecos, sin ejecutarla todavía.

      $resultados->execute([":id" => $id]);
      // execute() llena los huecos y la ejecuta.
      // La consulta está pasando el valor del id al parámetro :id
      
      $usuario = $resultados->fetch(PDO::FETCH_ASSOC);
      // Obtiene el primer resultado de la consulta

      if ($usuario) {

        $nombre = $usuario["nombre"];
        $correo = $usuario["correo"];

      // Verificar si el formulario fue enviado para actualizar
      if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        $nombre = trim($_POST["nombre"] ?? "");
        $correo = trim($_POST["correo"] ?? "");


      // Validar nombre
        if (empty($nombre)) {
            $errores[] = "Por favor ingrese el nombre del usuario.";
        }

        // Validar correo
        if (empty($correo)) {
            $errores[] = "Por favor ingrese el correo electrónico.";
        } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $errores[] = "Por favor ingrese un correo electrónico válido.";
        }

          // Si no existen errores, actualizar usuario
          if (empty($errores)) {

            $sql = "UPDATE usuarios SET nombre = :nombre, correo = :correo WHERE id = :id";
            // el update establece los nuevos valores para las columnas nombre y comentario donde el id del comentario coincide con el id proporcionado
            $resultados = $conexion->prepare($sql);

            $resultados->execute([
              "nombre" => $nombre,
              "correo" => $correo,
              "id" => $id
              ]);
              // Se ejecuta la consulta con los valores de $nombre, $comentario y $id, que provienen del formulario y la url.

              // Redirigir a la página principal después de la actualización 
              header("Location: index.php");
            
          }
        }
      } else {
            echo "Usuario no encontrado.";
            exit;
      }

    } else {
        echo "Usuario inválido.";
    }

  } catch (PDOException $error) {
    // (PDOException $error): Atrapa los errores de tipo PDO, el error queda guardado en la variable $error que es un objeto
    echo "Error: " . $error->getMessage();
    // Muestra en pantalla el texto "Error: " seguido del mensaje del error
}

require "editar.view.php"
?>