<!DOCTYPE html>
<html lang="es">
<head>
  <link rel="stylesheet" href="mylittepony.css?v=1.1">

  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">

    <meta charset="UTF-8">
    <title>Captura My Little Pony</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css">
    
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <link href="https://fonts.cdnfonts.com/css/zachary" rel="stylesheet">
    <link rel="stylesheet" href="mylittepony.css">
    <style>
        .navbar {
            background-color: #6C427A;
            border: none;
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
      <a class="navbar-brand" href="../implementa/index.html">Inicio</a>
    </div>

    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="nav navbar-nav">

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">
            Unidad 1 <span class="caret"></span>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="../implementa/mostrar.php">Mostrar Datos</a></li>
            <li><a class="dropdown-item" href="../implementa/meterdatos.php">Meter Datos</a></li>
          </ul>
        </li>
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">
            Unidad 2 <span class="caret"></span>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="../implementa/relaciones01.php">Relaciones 1</a></li>
            <li><a class="dropdown-item" href="../implementa/relaciones02.php">Relaciones 2</a></li>
            <li><a class="dropdown-item" href="../implementa/capturadatosrelacionados.php">Captura de Datos</a></li>
          </ul>
        </li>
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">
            Unidad 3 <span class="caret"></span>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="pokedexx/pokedex.html">Pokedex</a></li>
            <li><a class="dropdown-item" href="mylittepony.php">My Little Pony</a></li>
            <li><a class="dropdown-item" href="pokedexx/peliculas.html">Peliculas</a></li>
          </ul>
        </li>

      </ul>
    </div>

  </div>
</nav>