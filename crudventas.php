<?php
echo "<a class='btnVolver' href='index.php' class='btnVolver'>Volver al Menu</a>";

include("conexion.php");

//MOSTRAR
$empleados = $conexion->query("SELECT * FROM empleados");
$clientes = $conexion->query("SELECT * FROM clientes");
$productos = $conexion->query("SELECT * FROM productos");
$ventas = $conexion->query("SELECT * FROM ventas");

//CREAR
if(isset($_POST['guardar']))
{
    $fecha=$_POST['fecha'];
    $nit_cliente = intval($_POST['nit_cliente']);
    $codigo_empleado = intval($_POST['codigo_empleado']);
    $codigo_producto = intval($_POST['codigo_producto']);
    $cantidad = intval($_POST['cantidad']);

    $precioQuery = $conexion->query("SELECT precio FROM productos Where codigo=$codigo_producto");
    $precio = $precioQuery->fetch_assoc()['precio'];

    $total = $precio * $cantidad;
    
    $sql="INSERT INTO ventas(fecha,nit_cliente,codigo_empleado,codigo_producto,cantidad,precio,total) VALUES ('$fecha','$nit_cliente','$codigo_empleado','$codigo_producto','$cantidad','$precio','$total')";

    $conexion -> query($sql);
    header("Location: crudventas.php");
    exit;
}

//ACTUALIZAR
if(isset($_POST['actualizar']))
{
    $id=$_POST['id'];
    $fecha=$_POST['fecha'];
    $nit_cliente = intval($_POST['nit_cliente']);
    $codigo_empleado = intval($_POST['codigo_empleado']);
    $codigo_producto = intval($_POST['codigo_producto']);
    $cantidad = intval($_POST['cantidad']);

    $precioQuery = $conexion->query("SELECT precio FROM productos Where codigo=$codigo_producto");
    $precio = $precioQuery->fetch_assoc()['precio'];

    $total = $precio * $cantidad;

    $sql="UPDATE ventas SET fecha='$fecha',nit_cliente='$nit_cliente',codigo_empleado='$codigo_empleado',codigo_producto='$codigo_producto',cantidad='$cantidad',precio='$precio',total='$total' WHERE id=$id";

    $conexion -> query($sql);
    header("Location: crudventas.php");
    exit;
}

//ELIMINAR
if(isset($_GET['eliminar']))
{
    $id=$_GET['eliminar'];
    $sql="DELETE FROM ventas WHERE id=$id";
    
    $conexion -> query($sql);
    header("Location: crudventas.php");
    exit;
}

//EDITAR
if(isset($_GET['editar']))
{
    $id=$_GET['editar'];
    $editar = $conexion ->query("SELECT * FROM ventas WHERE id=$id")->fetch_assoc();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>GESTIÓN DE VENTAS</h2>

    <section class="sections">
        <div class="formulario">
            <form method="post" class="formVentas">
                <input type="hidden" name="id" value="<?=isset($editar)?$editar['id']:''?>">
                Fecha: <input type="date" name="fecha" value="<?=isset($editar)?$editar['fecha']:''?>" required>
                
                Cliente:
                <select name="nit_cliente" required>
                    <option value="">--- Seleccione Cliente ---</option>
                    <?php
                        $clientes=$conexion->query("SELECT * FROM clientes");
                        while($c=$clientes->fetch_assoc()):
                    ?>
                    <option value="<?= $c['nit']?>" <?= isset($editar) && $editar['nit_cliente'] == $c['nit'] ? 'selected' : '' ?>>
                    <?= $c['nombre']?>
                    </option>
        
                    <?php endwhile;?>
                </select>
        
                Empleado:
                <select name="codigo_empleado" required>
                    <option value="">--- Seleccione Empleado ---</option>
                    <?php
                        $empleados=$conexion->query("SELECT * FROM empleados");
                        while($e=$empleados->fetch_assoc()):
                    ?>
                    <option value="<?= $e['codigo']?>" <?= isset($editar) && $editar['codigo_empleado'] == $e['codigo'] ? 'selected' : '' ?>>
                    <?= $e['nombre']?>
                    </option>
        
                    <?php endwhile;?>
                </select>
        
                Producto:
                <select name="codigo_producto" required>
                    <option value="">--- Seleccione Producto ---</option>
                    <?php
                        $productos=$conexion->query("SELECT * FROM productos");
                        while($p=$productos->fetch_assoc()):
                    ?>
                    <option value="<?= $p['codigo']?>" <?= isset($editar) && $editar['codigo_producto'] == $p['codigo'] ? 'selected' : '' ?>>
                    <?= $p['producto']?>
                    </option>
        
                    <?php endwhile;?>
                </select>
        
                Cantidad: <input type="number" name="cantidad" value="<?=isset($editar)?$editar['cantidad']:''?>" min="1" required>
        
                <?php if(isset($editar)):?>
                    <input class="btnGuardar" type="submit" name="actualizar" value="Actualizar">
                    <a href="crudventas.php"></a>
                <?php else:?>
                <input class="btnGuardar" type="submit" name="guardar" value="Guardar">
                <?php endif;?>
            </form>
        </div>
    
        <div class="tabla">
            <table class="tablaVentas">
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>NIT Cliente</th>
                    <th>Codigo Empleado</th>
                    <th>Codigo Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Total</th>
                    <th>Accion</th>
                </tr>
                <?php while($row = $ventas->fetch_assoc()):?>
                    <tr>
                        <td><?= $row['id']?></td>
                        <td><?= $row['fecha']?></td>
                        <td><?= $row['nit_cliente']?></td>
                        <td><?= $row['codigo_empleado']?></td>
                        <td><?= $row['codigo_producto']?></td>
                        <td><?= $row['cantidad']?></td>
                        <td>Q. <?= $row['precio']?>.00</td>
                        <td>Q. <?= number_format($row['total'],2)?></td>
                        <td>
                            <a href="?editar=<?= $row['id']?>">✏️</a>
                            <a href="?eliminar=<?= $row['id']?>" onclick="return confirm('Eliminar Registro?')">🗑️</a>
                        </td>
                    </tr>
                <?php endwhile;?>
            </table>
        </div>
    </section>
</body>
</html>