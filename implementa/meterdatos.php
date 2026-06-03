<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meter Datos</title>

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>

    <!-- Bootstrap 3 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap-theme.min.css">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/js/bootstrap.min.js"></script>

    <!-- Fuente -->
    <link href="https://fonts.cdnfonts.com/css/zachary" rel="stylesheet">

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
    <style>
        :root {
            --color-de-fondo: #BFDBF7;
            --color-de-letras: #053C5E;
            --color-de-barra: #A31621;
            --color-de-botones: #1F7A8C;
            --color-extra: #DB222A;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: var(--color-de-letras); /* Fondo oscuro */
            color: #ffffff; /* Texto blanco */
        }

        h1 {
            color: var(--color-extra); /* Naranja característico de Batman */
        }

        form {
            width: 50%;
            margin: auto;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #ffffff; /* Texto blanco */
        }

        input[type="text"],
        input[type="date"],
        textarea {
            width: 60%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid yellow; /* Borde naranja */
            border-radius: 5px;
            background-color: #1f1f1f; /* Fondo oscuro */
            color: #ffffff; /* Texto blanco */
        }

        input[type="submit"] {
            background-color: yellow; /* Fondo naranja para el botón */
            color: #000; /* Texto negro */
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Estilo para los campos ocultos */
        input[type="hidden"] {
            display: none;
        }

        /* Estilo para el mensaje de éxito o error */
        #mensaje {
            margin-top: 15px;
            padding: 10px;
            border-radius: 5px;
        }

        /* Estilo para el fondo de Batman */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: url('avengers.jpg') center/cover no-repeat; /* Reemplaza con tu imagen */
            opacity: 0.3;
        }
    </style>
    <form method="post" action="procesar_formulario.php">
        <label for="nombre">nombrereal:</label>
        <input type="text" name="nombre" required><br>

        <label for="personaje">Personaje:</label>
        <input type="text" name="personaje" required><br>

        <label for="altura">Altura:</label>
        <input type="text" name="altura" required><br>

        <label for="sexo">Sexo:</label>
        <input type="text" name="sexo" required><br>

        <label for="fecha_creacion">Creación:</label>
        <input type="date" name="fecha_creacion" required><br>

        <label for="descripcion">bibliografia</label>
        <textarea name="descripcion" required></textarea><br>


        <input type="submit" value="Guardar Datos">

    </body>
</html>