<?php
include_once '../controlador/control.php';

$mensaje = "";
$autores = obtenerAutores();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $id_autor = $_POST['id_autor'];
    $anio = $_POST['anio_publicacion'];

    if (!empty($titulo) && !empty($id_autor)) {
        agregarLibro($titulo, $id_autor, $anio);
        $mensaje = "Libro registrado exitosamente.";
    } else {
        $mensaje = "Error: El título y el autor son campos obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Libro</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .container { width: 50%; margin: 0 auto; padding: 20px; border: 1px solid #ccc; border-radius: 10px; text-align: left; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; }
        input[type="text"], select { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .mensaje { margin-top: 20px; padding: 10px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registrar Nuevo Libro</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="titulo">Título del Libro:</label>
                <input type="text" name="titulo" id="titulo" required>
            </div>
            <div class="form-group">
                <label for="id_autor">Autor:</label>
                <select name="id_autor" id="id_autor" required>
                    <option value="">-- Selecciona un autor --</option>
                    <?php foreach ($autores as $autor): ?>
                        <option value="<?php echo htmlspecialchars($autor['id_autor']); ?>">
                            <?php echo htmlspecialchars($autor['nombre_autor']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="anio_publicacion">Año de Publicación:</label>
                <input type="text" name="anio_publicacion" id="anio_publicacion">
            </div>
            <button type="submit">Guardar Libro</button>
        </form>
        <?php if (!empty($mensaje)): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        <br>
        <a href="registrar.php">← Volver a registrar</a>
    </div>
</body>
</html>