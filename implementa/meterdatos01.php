<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Primera página</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap-theme.min.css">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/js/bootstrap.min.js"></script>

  
    <link href="https://fonts.cdnfonts.com/css/controwell-script" rel="stylesheet">
                

   
</head>
<style>
        body { font-family: 'Arial', sans-serif; background-color: #053C5E; color: #ffffff; padding: 20px; }
        h1 { color: #DB222A; text-align: center; }
        form { width: 50%; margin: auto; background: rgba(0,0,0,0.5); padding: 20px; border-radius: 10px; }
        label { display: block; margin-bottom: 5px; color: #ffffff; }
        input[type="text"], input[type="date"], textarea {
            width: 100%; padding: 10px; margin-bottom: 15px;
            border: 1px solid yellow; border-radius: 5px;
            background-color: #1f1f1f; color: #ffffff; box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: yellow; color: #000; padding: 10px 20px; 
            border: none; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%;
        }
        table { border-collapse: collapse; width: 95%; background-color: #fff; margin: 20px auto; color: #333; border-radius: 8px; overflow: hidden; }
        th { background-color: #34dbc2; color: white; padding: 15px; text-align: left; }
        td { padding: 12px 15px; border-bottom: 1px solid #eee; }
        body::before {
            content: ""; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1; background: url('avengers.jpg') center/cover no-repeat; opacity: 0.3;
        }
    </style>
<body>

<nav class="navbar navbar-default">
  <div class="container">

    <div class="navbar-header">
      <a class="navbar-brand" href="index.html">Inicio</a>
    </div>

    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="nav navbar-nav">

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">
            Unidad 1 <span class="caret"></span>
          </a>
          <ul class="dropdown-menu">
              <li><a href="mostrar.php">Mostrar Datos</a></li>
            <li><a href="meterdatos01.php">Meter Datos</a></li>
          </ul>
        </li>
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">
            Unidad 2 <span class="caret"></span>
          </a>
          <ul class="dropdown-menu">
            <li><a href="#">Perfil</a></li>
            <li><a href="#">Calculadora</a></li>
            <li><a href="#">Tienda parte 1</a></li>
          </ul>
        </li>
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">
            Unidad 3 <span class="caret"></span>
          </a>
          <ul class="dropdown-menu">
            <li><a href="mostrar.php"</a></li>
            <li><a href="meterdatos01.php">Calculadora</a></li>
            <li><a href="#">Tienda parte 1</a></li>
          </ul>
        </li>

      </ul>
    </div>

  </div>
</nav>

    <h1>Introduce los datos:</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label>nombrereal:</label> <input type="text" name="nombrereal" required>
        <label>personaje:</label> <input type="text" name="personaje" required>
        <label>altura:</label> <input type="text" name="altura" required>
        <label>peso:</label> <input type="text" name="peso" required>
        <label>poderes:</label> <input type="text" name="poderes" required>
        <label>debilidad:</label> <input type="text" name="debilidad" required>
        <label>sexo:</label> <input type="text" name="sexo" required>
        <label>creación:</label> <input type="date" name="creacion" required>
        <label>biografía:</label> <textarea name="biografía" required></textarea>
        <input type="submit" value="Guardar en la Base de Datos">
    </form>

<?php
$conexion = new mysqli("localhost", "root", "", "myfernando");

if($conexion->connect_error){
    die("<p>Conexión fallida: " . $conexion->connect_error . "</p>");
}

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombrereal'])){
    $n = $conexion->real_escape_string($_POST['nombrereal']);
    $p = $conexion->real_escape_string($_POST['personaje']);
    $a = $conexion->real_escape_string($_POST['altura']);
    $pe = $conexion->real_escape_string($_POST['peso']);
    $po = $conexion->real_escape_string($_POST['poderes']);
    $se = $conexion->real_escape_string($_POST['sexo']);
    $de = $conexion->real_escape_string($_POST['debilidad']);
    $cr = $conexion->real_escape_string($_POST['creacion']);
    $bi = isset($_POST['biografía']) ? $conexion->real_escape_string($_POST['biografía']) : '';

    $sql = "INSERT INTO personajes (nombrereal, personaje, altura, peso, poderes, sexo, debilidad, creacion, biografía) 
            VALUES ('$n','$p','$a','$pe','$po','$se','$de','$cr','$bi')";

    if($conexion->query($sql) === TRUE){
        echo "<p style='text-align:center; color: #64c9ff;'>¡Guardado con éxito!</p>";
    } else {
        echo "<p style='text-align:center; color: #e74c3c;'>Error SQL: " . $conexion->error . "</p>";
    }
}

$resultado = $conexion->query("SELECT * FROM personajes");

if ($resultado) {
    echo "<table><tr><th>ID</th><th>Nombre</th><th>Personaje</th><th>Biografía</th></tr>";
    while($row = $resultado->fetch_assoc()) {
        echo "<tr>
                <td>" . ($row['id'] ?? '') . "</td>
                <td>" . ($row['nombrereal'] ?? '') . "</td>
                <td>" . ($row['personaje'] ?? '') . "</td>
                <td>" . ($row['biografía'] ?? '') . "</td>
              </tr>";
    }
    echo "</table>";
}
$conexion->close();
?>
</body>
</html>