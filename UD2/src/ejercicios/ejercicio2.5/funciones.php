<?php
// Definicion de constantes de la BD
define('DB_DSN', 'mysql:host=db;dbname=desarrollo');
define('DB_USER', 'usuario');
define('DB_PASS', 'abc1234');

/**
 * Devuelve una conexion con la base de datos.
 *
 * @return PDO
 */
function conexion_bd()
{
    try {
        $db = new PDO(DB_DSN, DB_USER, DB_PASS);
    } catch (PDOException $e) {
        die('Fallo en la conexión de con la BD. ' . $e->getMessage());
    }
    return $db;
}

function getProductos(): array
{
    $toret = [];
    $conexion = conexion_bd();

    $sql = "SELECT * FROM PRODUCTO";
    $resultado = $conexion->query($sql);
    $toret = $resultado->fetchAll();
    $conexion = null;
    return $toret;
}

function buscarProducto(int $id) {
    $toret = [];
    $conexion = conexion_bd();

    $sql = "SELECT * FROM PRODUCTO WHERE id = $id";
    $resultado = $conexion->query($sql);
    $toret = $resultado->fetch();
    $conexion = null;
    return $toret;
}