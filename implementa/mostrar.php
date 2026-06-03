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
    <link href="https://fonts.cdnfonts.com/css/zachary" rel="stylesheet">
                

    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .table-container { width: 90%; max-width: 1100px; overflow-x: auto; }
        table { border-collapse: collapse; width: 100%; background-color: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 6px; font-size: 13px; table-layout: fixed; }
        th { background-color: #0f4a72; color: white; padding: 10px; text-align: left; text-transform: uppercase; }
        td { padding: 8px 10px; border-bottom: 1px solid #eee; vertical-align: top; word-wrap: break-word; }
        .bio-cell { max-width: 250px; }
        .ver-mas { color: #094269; cursor: pointer; font-weight: bold; text-decoration: underline; font-size: 0.9em; }
        .img-personaje { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
        tr:nth-child(even) { background-color: #f9f9f9; }

        .navbar {
            background-color: #6C427A;
            border: none;
            width: 100%;
        }

        .navbar-brand,
        .navbar-nav>li>a {
            color: black !important;
            font-family: 'Zachary', sans-serif;
        }

        .dropdown-menu>li>a {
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
            <li><a class="dropdown-item" href="mostrar.php">Mostrar Datos</a></li>
            <li><a class="dropdown-item" href="meterdatos.php">Meter Datos</a></li>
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
    <h1>Catálogo de Superhéroes</h1>
    <div class="table-container">
        <?php
        $conexion = new mysqli("localhost", "root", "", "myfernando");
        if($conexion->connect_error) die("Conexión fallida: " . $conexion->connect_error);

        $sql = "SELECT * FROM personajes";
        $resultado = $conexion->query($sql);

        if($resultado && $resultado->num_rows > 0){
            echo "<table><tr><th>ID</th><th>Nombre</th><th>Personaje</th><th>Alt</th><th>Peso</th><th>Poderes</th><th>Sexo</th><th>Debilidad</th><th>Biografía</th><th>Img</th></tr>";
            
            while($row = $resultado->fetch_assoc()){
                echo "<tr>";
                echo "<td>" . ($row["id"] ?? '') . "</td>";
                echo "<td>" . ($row["nombrereal"] ?? '') . "</td>";
                echo "<td>" . ($row["personaje"] ?? '') . "</td>";
                echo "<td>" . ($row["altura"] ?? '') . "cm</td>";
                echo "<td>" . ($row["peso"] ?? '') . "kg</td>";
                echo "<td>" . ($row["poderes"] ?? '') . "</td>";
                echo "<td>" . ($row["sexo"] ?? '') . "</td>";
                echo "<td>" . ($row["debilidad"] ?? '') . "</td>";
                
                // Lógica de Biografía con botón "más/menos"
                $bio = $row["biografía"] ?? 'Sin biografía';
                echo "<td class='bio-cell'>";
                if (strlen($bio) > 80) {
                    $cortada = substr($bio, 0, 80);
                    echo "<span class='short-bio'>{$cortada}... <span class='ver-mas' onclick='toggleBio(this)'>más</span></span>";
                    echo "<span class='full-bio' style='display:none;'>{$bio} <span class='ver-mas' onclick='toggleBio(this)'>menos</span></span>";
                } else {
                    echo $bio;
                }
                echo "</td>";

                echo "<td>" . (!empty($row["imagen"]) ? '<img class="img-personaje" src="data:image/jpeg;base64,' . base64_encode($row["imagen"]) . '">' : 'N/A') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No hay personajes registrados.</p>";
        }
        $conexion->close();
        ?>
    </div>

    <script>
        function toggleBio(element) {
            let parent = element.parentElement;
            let short = parent.parentElement.querySelector('.short-bio');
            let full = parent.parentElement.querySelector('.full-bio');
            if (short.style.display === "none") {
                short.style.display = "inline";
                full.style.display = "none";
            } else {
                short.style.display = "none";
                full.style.display = "inline";
            }
        }
    </script>
</body>
</html>