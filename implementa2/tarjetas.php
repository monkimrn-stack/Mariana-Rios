<?php
require_once 'conexion.php';
include 'header.php';

// Consultamos todos los ponies usando un LEFT JOIN
try {
    $sql = "SELECT p.*, g.nombre_grupo 
            FROM ponies p
            LEFT JOIN grupos_pony g ON p.grupo_id = g.id
            ORDER BY p.id DESC";
    
    $stmt = $pdo->query($sql);
    $personajes = $stmt->fetchAll();
} catch (PDOException $e) {
    $personajes = [];
}
?>



<div class="container-fluid">
    <h1>Galería de Ponies</h1>
    <p style="text-align: center; color: var(--color-de-letras);">Consulta de Registros Relacionados - Base de Datos Pro</p>

    <div class="cards-grid">
        <?php foreach ($personajes as $p): ?>
            <div class="x-card">
            <div class="card-header">
                <?php echo htmlspecialchars($p['nombre_real']); ?>
            </div>

        <div class="card-img-container">
            <?php if (!empty($p['imagen'])): ?>
         <img src="data:image/jpeg;base64,<?php echo base64_encode($p['imagen']); ?>" class="card-img">
            <?php else: ?>
        <div style="text-align:center; padding-top: 80px;">Sin Imagen</div>
        <?php endif; ?>
         </div>

         <div class="card-body">
         <p><span class="stat-label">Nombre Clave:</span> <?php echo htmlspecialchars($p['nombre_clave']); ?></p>            
        <p><span class="stat-label">Especie:</span> <?php echo htmlspecialchars($p['especie']); ?></p>         
        p><span class="stat-label">Elemento:</span> <?php echo htmlspecialchars($p['elemento_armonia']); ?></p>
                    
 <hr>
    <p class="small"><em><?php echo nl2br(htmlspecialchars($p['bio'])); ?></em></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>