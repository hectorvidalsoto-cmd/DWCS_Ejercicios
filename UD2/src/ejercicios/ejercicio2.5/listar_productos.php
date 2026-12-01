<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        td, th {padding: .5rem;}
    </style>
</head>

<body>
    <?php
    require_once "funciones.php";
    $productos = getProductos();

    echo "<a href=listar_carrito.php> Ir al carrito</a>";
    if (count($productos) > 0) {
        echo "<table>
        <tr>
            <th> ID </th>
            <th> Nombre </th>
            <th> Descripción </th>
            <th> Precio </th>
            <th> Carrito </th>
        </tr>";
        foreach ($productos as $producto) {
            echo "<tr>
                <td>", $producto["id_producto"], "</td>
                <td>", $producto["nombre"], "</td>
                <td>", $producto["descripcion"], "</td>
                <td>", $producto["precio"], "</td>
                <td><button>Añadir al carrito</button></td>
            </tr>";
        }
        echo "</table>";
    }
    ?>
</body>

</html>