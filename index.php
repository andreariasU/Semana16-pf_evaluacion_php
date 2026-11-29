
<?php 

  $host = 'localhost';
  $dbname = 'gestion_usuarios';
  $username = "root";
  $password = "";

  $errores = [];
  $nombre = "";
  $correo = "";


try{

  $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
  // $conexion: Es una variable que guarda el objeto de conexión a la Base de Datos.

  $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Verificar si se ha enviado el formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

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

        // Si no existen errores, registrar usuario
        if (empty($errores)) {

            $sql = "INSERT INTO usuarios (nombre, correo)
                    VALUES (:nombre, :correo)";

            $resultados = $conexion->prepare($sql);

            $resultados->execute([
                ":nombre" => $nombre,
                ":correo" => $correo
            ]);

            // Redirigir después de agregar el usuario
            header("Location: index.php?agregado=1");
            exit;
        }
    }

  // Obtener todos los comentarios
  $resultados = $conexion->query("SELECT * FROM usuarios");
  // ->: El operador flecha sirve para acceder a un método o propiedad de un objeto.
  // Se ejecuta una consulta select para obtener todos los comentarios de una tabla.

  $usuarios = $resultados->fetchAll(PDO::FETCH_ASSOC);
  // fetchAll() recupera todos los registros obtenidos de la consulta y los almacena en la variable $comentarios como un arreglo de datos.
  
} catch (PDOException $error) {
    // (PDOException $error): Atrapa los errores de tipo PDO, el error queda guardado en la variable $error que es un objeto
    echo "Error: " . $error->getMessage();
    // Muestra en pantalla el texto "Error: " seguido del mensaje del error
}

require "index.view.php"
?>

