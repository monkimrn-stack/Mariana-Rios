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
            <li><a class="dropdown-item" href="meterdatos01.php">Meter Datos</a></li>
            <li><a class="dropdown-item" href="mostrar.php">Mostrar Datos</a></li>
            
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
            background-color: #502db9;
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

    <h1>Cine</h1>
    <h2>Peliculas</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Titulo</th>
            <th>Año</th>
            <th>Director</th>
            <th>Descripción</th>
            <th>Actores</th>
            <th>Personajes</th>
        </tr>
    <?php
    $username ="root";
    $password ="";
    $server ="localhost";
    $database ="cine"; 
    
    $conexion = new mysqli($server, $username, $password, $database);

    if($conexion->connect_error){
        die("<div style='color:red;'>Conexión fallida: " . $conexion->connect_error . "</div>");
    }

    $sql ="SELECT 
    p.PeliculaID,
    p.Titulo,
    p.AnioLanzamiento,
    d.Nombre AS Director,
  
    GROUP_CONCAT(DISTINCT a.Nombre SEPARATOR ', ')AS Actores,
    GROUP_CONCAT(DISTINCT pa.Personaje SEPARATOR ',') AS Personajes

    FROM Peliculas p
    LEFT JOIN Directores d ON p.DirectorID = d.DirectorID
    LEFT JOIN PeliculaActor pa ON p.PeliculaID = pa.PeliculaID
    LEFT JOIN Actores a ON pa.ActorID = a.ActorID
    GROUP BY p.PeliculaID";

    $result = $conexion->query($sql);

    if($result && $result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo "<tr>";
            echo "<td>" . $row['PeliculasID'] . "</td>";
            echo "<td>" . $row['Titulo'] . "</td>";
            echo "<td>" . $row['AnioLanzamiento'] . "</td>";
            echo "<td>" . $row['Director'] . "</td>";
            echo "<td>" . $row['Actores']  . "</td>";
            echo "<td>" . $row['Personajes'] . "</td>";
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