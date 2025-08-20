<?php
// Incluimos el controlador para usar sus funciones
include_once '../controlador/control.php';

// Llamamos a la función para obtener todos los libros
$libros = obtenerLibros();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Libros</title>
    <link rel="stylesheet" href="../estilos.css">
    </head>
<body>
    <div class="container">
        <a href="../index.php" class="btn btn-secondary">← Volver al inicio</a>
        <h1>Lista de Libros</h1>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Año</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($libros)): ?>
                    <tr>
                        <td colspan="5">No hay libros registrados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($libros as $libro): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($libro['id_libro']); ?></td>
                            <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($libro['nombre_autor']); ?></td>
                            <td><?php echo htmlspecialchars($libro['anio_publicacion']); ?></td>
                            <td><?php echo $libro['disponible'] ? 'Disponible ✅' : 'Prestado ❌'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>