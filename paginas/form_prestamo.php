<?php
include_once '../controlador/control.php';

$mensaje = "";
$libros = obtenerLibros();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_libro = $_POST['id_libro'];
    $nombre_usuario = $_POST['nombre_usuario'];
    $fecha_prestamo = date('Y-m-d'); // Fecha actual
    $fecha_devolucion_estimada = $_POST['fecha_devolucion'];

    if (!empty($id_libro) && !empty($nombre_usuario)) {
        registrarPrestamo($id_libro, $nombre_usuario, $fecha_prestamo, $fecha_devolucion_estimada);
        $mensaje = "Préstamo registrado exitosamente.";
    } else {
        $mensaje = "Error: El libro y el nombre del usuario son obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Préstamo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .container { width: 50%; margin: 0 auto; padding: 20px; border: 1px solid #ccc; border-radius: 10px; text-align: left; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; }
        input[type="text"], input[type="date"], select { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .mensaje { margin-top: 20px; padding: 10px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registrar Nuevo Préstamo</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="id_libro">Libro:</label>
                <select name="id_libro" id="id_libro" required>
                    <option value="">-- Selecciona un libro --</option>
                    <?php foreach ($libros as $libro): ?>
                        <option value="<?php echo htmlspecialchars($libro['id_libro']); ?>">
                            <?php echo htmlspecialchars($libro['titulo']); ?> (<?php echo htmlspecialchars($libro['nombre_autor']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="nombre_usuario">Nombre del Usuario:</label>
                <input type="text" name="nombre_usuario" id="nombre_usuario" required>
            </div>
            <div class="form-group">
                <label for="fecha_devolucion">Fecha de Devolución Estimada:</label>
                <input type="date" name="fecha_devolucion" id="fecha_devolucion">
            </div>
            <button type="submit">Guardar Préstamo</button>
        </form>
        <?php if (!empty($mensaje)): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        <br>
        <a href="registrar.php">← Volver a registrar</a>
    </div>
</body>
</html>