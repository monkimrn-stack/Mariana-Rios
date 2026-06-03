<?php include 'header.php'; ?>
<div class="container">

<head>
    <link rel="stylesheet" href="mylittepony.css">
</head>

    <div class="form-container">
        <h2>Registro de Pony</h2>
        
        <form action="proceso.php" method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label for="nombrereal">PONY NOMBRE</label>
                <input type="text" class="form-control" name="nombrereal" id="nombrereal" placeholder="Ingresa el nombre del pony" required>
            </div>

            <div class="form-group">
                <label for="elementos">Elementos de la armonía</label>
                <input type="text" class="form-control" name="elementos" id="elementos" placeholder="Ej: Magia, Lealtad, Risa..." required>
            </div>

            <div class="form-group">
                <label for="habilidades">Habilidades</label>
                <input type="text" class="form-control" name="habilidades" id="habilidades" placeholder="¿Qué poderes tiene?" required>
            </div>

            <div class="form-group">
                <label for="foto">Fotografía Pony</label>
                <input type="file" class="form-control" name="foto" id="foto" accept="image/*" required>
            </div>

            <br>
            <button type="submit" class="btn btn-pony btn-block">GUARDAR PONY</button>
        </form>
    </div>
</div>

</body>
</html>