<?php

require 'database.php';

if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];
    if ($accion === 'crear') {
        $stmt = $conexion->prepare("INSERT INTO categorias (nombre) VALUES (:nombre)");
        $stmt->execute(array('nombre' => $_POST['nombre']));
    }
    if ($accion === 'editar') {
        $stmt = $conexion->prepare("UPDATE categorias SET nombre = :nombre WHERE id = :id");
        $stmt->execute(array('nombre' => $_POST['nombre'], 'id' => $_POST['id']));
    }
    if ($accion === 'eliminar') {
        $stmt = $conexion->prepare("DELETE FROM categorias WHERE id = :id");
        $stmt->execute(array('id' => $_POST['id']));
    }
    
}
?>