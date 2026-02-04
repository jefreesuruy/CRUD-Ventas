<?php
echo "<a class='btnVolver' href='index.php' class='btnVolver'>Volver al Menu</a>";

include("conexion.php");

//MOSTRAR
$productos = $conexion->query("SELECT * FROM productos");

//CREAR
if(isset($_POST['guardar']))
{
    $producto=$_POST['producto'];
    $descripcion=$_POST['descripcion'];
    $fechaIng=$_POST['fechaIng'];
    $cantidad=$_POST['cantidad'];
    $precio=$_POST['precio'];
    $imagen=$_POST['imagen'];

    $sql="INSERT INTO productos(producto,descripcion,fechaIng,cantidad,precio,imagen) VALUES ('$producto','$descripcion','$fechaIng','$cantidad','$precio','$imagen')";

    $conexion -> query($sql);
    header("Location: crudproductos.php");
    exit;
}

//ACTUALIZAR
if(isset($_POST['actualizar']))
{
    $codigo=$_POST['codigo'];
    $producto=$_POST['producto'];
    $descripcion=$_POST['descripcion'];
    $fechaIng=$_POST['fechaIng'];
    $cantidad=$_POST['cantidad'];
    $precio=$_POST['precio'];
    $imagen=$_POST['imagen'];

    $sql="UPDATE productos SET producto='$producto',descripcion='$descripcion',fechaIng='$fechaIng',cantidad='$cantidad',precio='$precio',imagen='$imagen' WHERE codigo=$codigo";

    $conexion -> query($sql);
    header("Location: crudproductos.php");
    exit;
}

//ELIMINAR
if(isset($_GET['eliminar']))
{
    $codigo=$_GET['eliminar'];
    $sql="DELETE FROM productos WHERE codigo=$codigo";

    $conexion -> query($sql);
    header("Location: crudproductos.php");
    exit;
}

//EDITAR
if(isset($_GET['editar']))
{
    $codigo=$_GET['editar'];
    $editar = $conexion ->query("SELECT * FROM productos WHERE codigo=$codigo")->fetch_assoc();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>GESTIÓN DE PRODUCTOS</h2>

    <section class="sectionProductos">

    <div>
        <form method="post" class="formProductos">
            <input type="hidden" name="codigo" value="<?=isset($editar)?$editar['codigo']:''?>" required>
            Producto: <input type="text" name="producto" value="<?=isset($editar)?$editar['producto']:''?>" required>
            Descripción:<textarea name="descripcion" required><?= isset($editar) ? $editar['descripcion'] : '' ?></textarea>
            Fecha de Ingreso: <input type="date" name="fechaIng" value="<?=isset($editar)?$editar['fechaIng']:''?>" required>
            Cantidad: <input type="number" name="cantidad" value="<?=isset($editar)?$editar['cantidad']:''?>" min="1" required>
            Precio: <input type="number" name="precio" value="<?=isset($editar)?$editar['precio']:''?>" min="1" required>
            Imagen: <input type="text" name="imagen" value="<?=isset($editar)?$editar['imagen']:''?>">
            <?php if(isset($editar)):?>
                <input class="btnGuardar" type="submit" name="actualizar" value="Actualizar">
                <a href="crudproductos.php"></a>
            <?php else:?>
                <input class="btnGuardar" type="submit" name="guardar" value="Guardar">
            <?php endif;?>
        </form>
    </div>
    
        <div class="contenedorProductos">
        <?php while($producto = $productos->fetch_assoc()):?>
            <div class="card">
                <h3>Codigo: <?= $producto['codigo']?></h3>
                <img class="imgProducto" src="<?= $producto['imagen']?>" alt="<?= $producto['producto']?>">
                <h4><?= $producto['producto']?></h4>
                <p><?= $producto['descripcion']?><br><br>
                <strong>Fecha: </strong><?= $producto['fechaIng']?><br><br>
                <strong>Disponibles: </strong><?= $producto['cantidad']?><br><br>
                <strong>Precio: </strong>Q. <?= $producto['precio']?>.00</p>
                <div class="btnCard">
                    <a class="btnAccion" href="?editar=<?= $producto['codigo']?>">✏️</a>
                    <a href="?eliminar=<?= $producto['codigo']?>" onclick="return confirm('Eliminar Registro?')">🗑️</a>
                </div>
            </div>
        <?php endwhile;?>
        </div>
    </section>
</body>
</html>