<?php

require 'database.php';

if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];
    if ($accion === 'crear') {
        $stmt = $conexion->prepare("INSERT INTO productos (nombre, precio, categoria_id) VALUES (:nombre, :precio, :categoria_id)");
        $stmt->execute(array('nombre' => $_POST['nombre'], 'precio' => $_POST['precio'], 'categoria_id' => $_POST['categoria_id']));
    }
    if ($accion === 'editar') {
        $stmt = $conexion->prepare("UPDATE productos SET nombre = :nombre, precio = :precio, categoria_id = :categoria_id WHERE id = :id");
        $stmt->execute(array('nombre' => $_POST['nombre'], 'precio' => $_POST['precio'], 'categoria_id' => $_POST['categoria_id'], 'id' => $_POST['id']));
    }
    if ($accion === 'eliminar') {
        $stmt = $conexion->prepare("DELETE FROM productos WHERE id = :id");
        $stmt->execute(array('id' => $_POST['id']));
    }
    
}
?>