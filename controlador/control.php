<?php

// Incluimos el archivo de conexión a la base de datos
include_once '../conexion/conexion.php';

// --- FUNCIONES PARA LA TABLA 'autores' ---

// Función para agregar un nuevo autor
function agregarAutor($nombre, $nacionalidad) {
    global $conexion;
    $sql = "INSERT INTO autores (nombre_autor, nacionalidad) VALUES (?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([$nombre, $nacionalidad]);
    return $conexion->lastInsertId();
}

// Función para obtener todos los autores
function obtenerAutores() {
    global $conexion;
    $sql = "SELECT * FROM autores";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// --- FUNCIONES PARA LA TABLA 'libros' ---

// Función para agregar un nuevo libro
function agregarLibro($titulo, $id_autor, $anio, $disponible = true) {
    global $conexion;
    $sql = "INSERT INTO libros (titulo, id_autor, anio_publicacion, disponible) VALUES (?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([$titulo, $id_autor, $anio, $disponible]);
    return $conexion->lastInsertId();
}

// Función para obtener todos los libros con el nombre del autor
function obtenerLibros() {
    global $conexion;
    $sql = "SELECT libros.*, autores.nombre_autor 
            FROM libros
            JOIN autores ON libros.id_autor = autores.id_autor
            ORDER BY libros.titulo ASC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para obtener un libro por su ID
function obtenerLibroPorId($id_libro) {
    global $conexion;
    $sql = "SELECT libros.*, autores.nombre_autor
            FROM libros
            JOIN autores ON libros.id_autor = autores.id_autor
            WHERE id_libro = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_libro]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Función para actualizar un libro
function actualizarLibro($id_libro, $titulo, $id_autor, $anio, $disponible) {
    global $conexion;
    $sql = "UPDATE libros SET titulo = ?, id_autor = ?, anio_publicacion = ?, disponible = ? WHERE id_libro = ?";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([$titulo, $id_autor, $anio, $disponible, $id_libro]);
}

// Función para eliminar un libro
function eliminarLibro($id_libro) {
    global $conexion;
    $sql = "DELETE FROM libros WHERE id_libro = ?";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([$id_libro]);
}

// --- FUNCIONES PARA LA TABLA 'prestamos' ---

// Función para registrar un préstamo
function registrarPrestamo($id_libro, $nombre_usuario, $fecha_prestamo, $fecha_devolucion) {
    global $conexion;
    $sql = "INSERT INTO prestamos (id_libro, nombre_usuario, fecha_prestamo, fecha_devolucion_estimada) VALUES (?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([$id_libro, $nombre_usuario, $fecha_prestamo, $fecha_devolucion]);
}

// Función para obtener los préstamos
function obtenerPrestamos() {
    global $conexion;
    $sql = "SELECT prestamos.*, libros.titulo
            FROM prestamos
            JOIN libros ON prestamos.id_libro = libros.id_libro
            ORDER BY prestamos.fecha_prestamo DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para actualizar un préstamo
function actualizarPrestamo($id_prestamo, $id_libro, $nombre_usuario, $fecha_devolucion) {
    global $conexion;
    $sql = "UPDATE prestamos SET id_libro = ?, nombre_usuario = ?, fecha_devolucion_estimada = ? WHERE id_prestamo = ?";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([$id_libro, $nombre_usuario, $fecha_devolucion, $id_prestamo]);
}

// Función para eliminar un préstamo
function eliminarPrestamo($id_prestamo) {
    global $conexion;
    $sql = "DELETE FROM prestamos WHERE id_prestamo = ?";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([$id_prestamo]);
}

// Función para obtener un préstamo por su ID
function obtenerPrestamoPorId($id_prestamo) {
    global $conexion;
    $sql = "SELECT * FROM prestamos WHERE id_prestamo = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_prestamo]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

?>
