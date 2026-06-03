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

    <link href="https://fonts.cdnfonts.com/css/zachary" rel="stylesheet">
    <title>Mariana Rios Arteaga</title>

    <style>
        body{
            background-color:#AF56D1;
        }
        h1{
            font-family: 'Prata', sans-serif;
            color: #2E0A16;
            text-align: center;
        }
        .navbar{
            background-color: #6C427A;
            border: none;
        }
        .navbar-brand,
        .navbar-nav > li > a{
            color: black !important;
            font-family: 'Prata', sans-serif;
        }
        .dropdown-menu > li > a{
            color: black;
        }
    </style>
</head>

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
             <li><a class="dropdown-item" href="relaciones01.php">Relaciones 1</a></li>
              <li><a class="dropdown-item" href="relaciones02.php">Relaciones 2</a></li>
              <li><a class="dropdown-item" href="capturadatosrelacionados.php">Captura de Datos</a></li>
          </ul>
        </li>
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">
            Unidad 3 <span class="caret"></span>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="../implementa2/pokedexx/pokedex.html">Pokedex</a></li>
              <li><a class="dropdown-item" href="../implementa2/mylittepony.php">My Little Pony</a></li>
              <li><a class="dropdown-item" href="../implementa2/pokedexx/peliculas.html">Peliculas</a></li>
          </ul>
        </li>

      </ul>
    </div>

  </div>
</nav>

    <style>
        h1 {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        h2 {
            text-align: center;
            color: #2E0A16;
        }

        h3 {
            color: #7f8c8d;
            font-weight: 400;
            margin-bottom: 30px;
        }

        table {
            border-collapse: collapse;
            width: 95%;
            margin: 0 auto;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden; 
        }

        th {
            background-color: #5f0092;
            color: white;
            padding: 15px;
            text-align: left;
            text-transform: uppercase;
            font-size: 14px;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
            transition: 0.3s;
        }
    </style>

    <h1>Personajes de Marvel</h1>
    <h2>Personajes</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Alias</th>
            <th>Fecha de Nacimiento</th>
            <th>Descripción</th>
            <th>Título del Comic</th>
            <th>Nombre del Superpoder</th>
        </tr>
    <?php
    $username ="root";
    $password ="";
    $server ="localhost";
    $database ="fernandoproo"; 
    
    $conexion = new mysqli($server, $username, $password, $database);

    if($conexion->connect_error){
        die("<div style='color:red;'>Conexión fallida: " . $conexion->connect_error . "</div>");
    }

    $sql ="SELECT 
    p.personajeID AS personajeID,
    p.nombre AS nombre,
    p.alias AS alias,
    p.fechacreacion AS fechacreacion,
    c.comicID AS comicID,
    c.titulo AS titulo,
    s.superpoderID AS SuperpoderID,
    s.nombre AS nombre_superpoder
    FROM personajes p
    LEFT JOIN personajecomic pc ON p.personajeID = pc.personajeID
    LEFT JOIN comics c ON pc.comicID = c.comicID
    LEFT JOIN personajesuperpoder ps ON p.personajeID = ps.personajeID
    LEFT JOIN superpoderes s ON ps.superpoderID = s.superpoderID";

    $result = $conexion->query($sql);

    if($result && $result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo "<tr>";
            echo "<td>" . $row['personajeID'] . "</td>";
            echo "<td>" . $row['nombre'] . "</td>";
            echo "<td>" . $row['alias'] . "</td>";
            echo "<td>" . $row['fechacreacion'] . "</td>";
            echo "<td>" . $row['descripcion']  . "</td>";
            echo "<td>" . $row['titulo'] . "</td>";
            echo "<td>" . $row['nombre_superpoder'] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No se encontraron personajes</td></tr>";
    }

    $conexion->close();
    ?>
    </table>
</body>
</html>