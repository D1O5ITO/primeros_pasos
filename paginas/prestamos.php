<?php
include_once '../controlador/control.php';

$mensaje = "";
$prestamo_a_editar = null;
$libros = obtenerLibros();

// Lógica para Crear, Actualizar y Eliminar
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] == 'eliminar') {
        if (eliminarPrestamo($_POST['id_eliminar'])) {
            $mensaje = "Préstamo eliminado exitosamente.";
        } else {
            $mensaje = "Error al eliminar el préstamo.";
        }
    } elseif (isset($_POST['accion']) && $_POST['accion'] == 'actualizar') {
        if (actualizarPrestamo($_POST['id_prestamo'], $_POST['id_libro'], $_POST['nombre_usuario'], $_POST['fecha_devolucion'])) {
            $mensaje = "Préstamo actualizado exitosamente.";
        } else {
            $mensaje = "Error al actualizar el préstamo.";
        }
    } elseif (isset($_POST['accion']) && $_POST['accion'] == 'crear') {
        if (registrarPrestamo($_POST['id_libro'], $_POST['nombre_usuario'], date('Y-m-d'), $_POST['fecha_devolucion'])) {
            $mensaje = "Préstamo registrado exitosamente.";
        } else {
            $mensaje = "Error al registrar el préstamo.";
        }
    }
}

// Lógica para Leer (visualizar)
$prestamos = obtenerPrestamos();

// Lógica para obtener datos para el formulario de edición
if (isset($_GET['accion']) && $_GET['accion'] == 'editar' && isset($_GET['id'])) {
    $prestamo_a_editar = obtenerPrestamoPorId($_GET['id']);
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Préstamos</title>
    <link rel="stylesheet" href="../estilos.css">
    </head>
<body>
    <div class="container">
        <a href="../index.php" class="btn btn-secondary">← Volver al inicio</a>
        <h1>Gestión de Préstamos</h1>

        <?php if (!empty($mensaje)): ?>
            <div class="message <?php echo strpos($mensaje, 'Error') !== false ? 'error' : 'success'; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

        <div class="form-crud">
            <h2><?php echo ($prestamo_a_editar) ? 'Editar Préstamo' : 'Registrar Nuevo Préstamo'; ?></h2>
            <form action="prestamos.php" method="post">
                <input type="hidden" name="accion" value="<?php echo ($prestamo_a_editar) ? 'actualizar' : 'crear'; ?>">
                <?php if ($prestamo_a_editar): ?>
                    <input type="hidden" name="id_prestamo" value="<?php echo htmlspecialchars($prestamo_a_editar['id_prestamo']); ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label for="id_libro">Libro:</label>
                    <select name="id_libro" id="id_libro" required>
                        <option value="">-- Selecciona un libro --</option>
                        <?php foreach ($libros as $libro): ?>
                            <option value="<?php echo htmlspecialchars($libro['id_libro']); ?>"
                                <?php echo ($prestamo_a_editar && $prestamo_a_editar['id_libro'] == $libro['id_libro']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($libro['titulo']); ?> (<?php echo htmlspecialchars($libro['nombre_autor']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="nombre_usuario">Nombre del Usuario:</label>
                    <input type="text" name="nombre_usuario" id="nombre_usuario" value="<?php echo ($prestamo_a_editar) ? htmlspecialchars($prestamo_a_editar['nombre_usuario']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="fecha_devolucion">Fecha de Devolución Estimada:</label>
                    <input type="date" name="fecha_devolucion" id="fecha_devolucion" value="<?php echo ($prestamo_a_editar) ? htmlspecialchars($prestamo_a_editar['fecha_devolucion_estimada']) : ''; ?>">
                </div>
                <button type="submit" class="btn btn-primary"><?php echo ($prestamo_a_editar) ? 'Actualizar' : 'Guardar'; ?></button>
            </form>
        </div>

        <h2>Lista de Préstamos</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título del Libro</th>
                    <th>Usuario</th>
                    <th>Fecha Préstamo</th>
                    <th>Fecha Devolución</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($prestamos)): ?>
                    <tr>
                        <td colspan="6">No hay préstamos registrados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($prestamos as $prestamo): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($prestamo['id_prestamo']); ?></td>
                            <td><?php echo htmlspecialchars($prestamo['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($prestamo['nombre_usuario']); ?></td>
                            <td><?php echo htmlspecialchars($prestamo['fecha_prestamo']); ?></td>
                            <td><?php echo htmlspecialchars($prestamo['fecha_devolucion_estimada']); ?></td>
                            <td>
                                <a href="prestamos.php?accion=editar&id=<?php echo htmlspecialchars($prestamo['id_prestamo']); ?>" class="btn btn-primary">Editar</a>
                                <form action="prestamos.php" method="post" style="display:inline;" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este préstamo?');">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id_eliminar" value="<?php echo htmlspecialchars($prestamo['id_prestamo']); ?>">
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>