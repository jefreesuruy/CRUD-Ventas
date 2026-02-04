<?php

echo "<a class='btnVolver' href='index.php' class='btnVolver'>Volver al Menu</a>";

include("conexion.php");

//MOSTRAR
$clientes = $conexion->query("SELECT * FROM clientes");

//CREAR
if(isset($_POST['guardar']))
{
    $nit = intval($_POST['nit']);
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $ciudad = $conexion->real_escape_string($_POST['ciudad']);
    $telefono = $conexion->real_escape_string($_POST['telefono']);

    $sql="INSERT INTO clientes(nit,nombre,ciudad,telefono) VALUES ('$nit','$nombre','$ciudad','$telefono')";

    $conexion->query($sql);
    header("Location: crudclientes.php");
    exit;
}

//ACTUALIZAR
if(isset($_POST['actualizar']))
{
    $nit_original = intval($_POST['nit_original']);
    $nit = intval($_POST['nit']);
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $ciudad = $conexion->real_escape_string($_POST['ciudad']);
    $telefono = $conexion->real_escape_string($_POST['telefono']);

    $sql="UPDATE clientes SET nit='$nit', nombre='$nombre',ciudad='$ciudad',telefono='$telefono' WHERE nit=$nit_original";

    $conexion->query($sql);
    header("Location: crudclientes.php");
    exit;
}

//ELIMINAR
if(isset($_GET['eliminar']))
{
    $nit=$_GET['eliminar'];

    $sql="DELETE FROM clientes WHERE nit=$nit";

    $conexion->query($sql);
    header("Location: crudclientes.php");
    exit;
}

//EDITAR
if(isset($_GET['editar']))
{
    $nit=$_GET['editar'];

    $editar = $conexion->query("SELECT * FROM clientes WHERE nit=$nit")->fetch_assoc();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>GESTIÓN DE CLIENTES</h2>

    <section class="sections">
        <div class="formulario">
            <form method="post" class="formClientes">
                <?php if(isset($editar)): ?>
                    <input type="hidden" name="nit_original" value="<?= $editar['nit'] ?>">
                <?php endif; ?>
                NIT: <input type="number" name="nit" value="<?=isset($editar)?$editar['nit']:''?>" required>
                Nombre: <input type="text" name="nombre" value="<?=isset($editar)?$editar['nombre']:''?>" required>
                Ciudad: <input type="text" name="ciudad" value="<?=isset($editar)?$editar['ciudad']:''?>" required>
                Telefono: <input type="text" name="telefono" value="<?=isset($editar)?$editar['telefono']:''?>" required>
                <?php if(isset($editar)):?>
                    <input class="btnGuardar" type="submit" name="actualizar" value="Actualizar">
                    <a href="crudclientes.php"></a>
                <?php else:?>
                    <input class="btnGuardar" type="submit" name="guardar" value="Guardar">
                <?php endif;?>
            </form>
        </div>
    
        <div class="tabla">
            <table class="tablaClientes">
                <tr>
                    <th>Nit</th>
                    <th>Nombre</th>
                    <th>Ciudad</th>
                    <th>Telefono</th>
                    <th>Acción</th>
                </tr>
                <?php while($row = $clientes->fetch_assoc()):?>
                    <tr>
                        <td><?= $row['nit']?></td>
                        <td><?= $row['nombre']?></td>
                        <td><?= $row['ciudad']?></td>
                        <td><?= $row['telefono']?></td>
                        <td>
                            <a href="?editar=<?= $row['nit']?>">✏️</a>
                            <a href="?eliminar=<?= $row['nit']?>" onclick="return confirm('Eliminar Registro?')">🗑️</a>
                        </td>
                    </tr>
                <?php endwhile;?>
            </table>
        </div>
    </section>
</body>
</html>