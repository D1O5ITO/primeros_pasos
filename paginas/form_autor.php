<?php
// Incluimos el controlador para usar la función de agregar autor
include_once '../controlador/control.php';

$mensaje = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre_autor'];
    $nacionalidad = $_POST['nacionalidad'];

    if (!empty($nombre)) {
        agregarAutor($nombre, $nacionalidad);
        $mensaje = "Autor registrado exitosamente.";
    } else {
        $mensaje = "Error: El nombre del autor no puede estar vacío.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Autor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
        }
        .container {
            width: 50%;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            text-align: left;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
        }
        input[type="text"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        button {
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .mensaje {
            margin-top: 20px;
            padding: 10px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registrar Nuevo Autor</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="nombre_autor">Nombre del Autor:</label>
                <input type="text" name="nombre_autor" id="nombre_autor" required>
            </div>
            <div class="form-group">
                <label for="nacionalidad">Nacionalidad:</label>
                <input type="text" name="nacionalidad" id="nacionalidad">
            </div>
            <button type="submit">Guardar Autor</button>
        </form>
        <?php if (!empty($mensaje)): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        <br>
        <a href="registrar.php">← Volver a registrar</a>
    </div>
</body>
</html>