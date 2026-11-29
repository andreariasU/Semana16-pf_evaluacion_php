<?php 
  $host = 'localhost';
  $dbname = 'gestion_usuarios';
  $username = "root";
  $password = "";


  try {

    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // $conexion: Es una variable que guarda el objeto de conexión a la Base de Datos.

    // Obtener todos los productos
    $resultados = $conexion->query("SELECT * FROM usuarios");
    // Se ejecuta una consulta select para obtener todos los productos de una tabla.
     
    $usuarios = $resultados->fetchAll();

    // Eliminar el producto
    if(isset($_GET["eliminar"])){
      // Se verifica si en la URL hay un parámetro llamado eliminar
      $id = $_GET["eliminar"];
      // Se obtiene el valor del parámetro eliminar de la URL(es el ID del producto que se eliminará)

      $sql = "DELETE FROM usuarios WHERE id = :id";
      $resultados = $conexion->prepare($sql);
      // ->: El operador flecha sirve para acceder a un método o propiedad de un objeto.
      // prepare() deja lista una consulta con huecos, sin ejecutarla todavía.

      $resultados->execute([":id" => $id]);
      // execute() = Llena los huecos y la ejecuta.
      // Este paso realiza la eliminación en la Base de Datos

      header("Location: index.php");
      // Después de eliminar el producto, el usuario es redirijdo a index.php
      // Redirige para evitar que se repita la eliminación
      exit;
    }



  } catch (PDOException $error) {
    // (PDOException $error): Atrapa los errores de tipo PDO, el error queda guardado en la variable $error que es un objeto
    echo "Error: " . $error->getMessage();
    // Muestra en pantalla el texto "Error: " seguido del mensaje del error
  }

  // require "index.view.php"
?>