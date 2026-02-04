<?php

echo "<a class='btnVolver' href='index.php' class='btnVolver'>Volver al Menu</a>";

include("conexion.php");

//MOSTRAR
$empleados = $conexion->query("SELECT * FROM empleados");

//CREAR
if(isset($_POST['guardar']))
{
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $direccion = $conexion->real_escape_string($_POST['direccion']);
    $nit = intval($_POST['nit']);
    $estadoCiv = $conexion->real_escape_string($_POST['estadoCiv']);
    $sueldo = intval($_POST['sueldo']);
    $FechaIng = $_POST['FechaIng'];

    $sql="INSERT INTO empleados(nombre,direccion,nit,estadoCiv,sueldo,FechaIng) VALUES ('$nombre','$direccion','$nit','$estadoCiv','$sueldo','$FechaIng')";

    $conexion->query($sql);
    header("Location: crudempleados.php");
    exit;
}

//ACTUALIZAR
if(isset($_POST['actualizar']))
{
    $codigo = $_POST['codigo'];
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $direccion = $conexion->real_escape_string($_POST['direccion']);
    $nit = intval($_POST['nit']);
    $estadoCiv = $conexion->real_escape_string($_POST['estadoCiv']);
    $sueldo = intval($_POST['sueldo']);
    $FechaIng = $_POST['FechaIng'];

    $sql="UPDATE empleados SET nombre='$nombre',direccion='$direccion',nit='$nit',estadoCiv='$estadoCiv',sueldo='$sueldo',FechaIng='$FechaIng' WHERE codigo=$codigo";

    $conexion->query($sql);
    header("Location: crudempleados.php");
    exit;
}

//ELIMINAR
if(isset($_GET['eliminar']))
{
    $codigo=$_GET['eliminar'];

    $sql="DELETE FROM empleados WHERE codigo=$codigo";

    $conexion->query($sql);
    header("Location: crudempleados.php");
    exit;
}

//EDITAR
if(isset($_GET['editar']))
{
    $codigo=$_GET['editar'];

    $editar = $conexion->query("SELECT * FROM empleados WHERE codigo=$codigo")->fetch_assoc();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empleados</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>GESTIÓN DE EMPLEADOS</h2>

    <section class="sections">
        <div class="formulario">
            <form method="post" class="formEmpleados">
                <input type="hidden" name="codigo" value="<?=isset($editar)?$editar['codigo']:''?>" required>
                Nombre: <input type="text" name="nombre" value="<?=isset($editar)?$editar['nombre']:''?>" required>
                Dirección: <input type="text" name="direccion" value="<?=isset($editar)?$editar['direccion']:''?>" required>
                Nit: <input type="number" name="nit" value="<?=isset($editar)?$editar['nit']:''?>" required>
        
                Estado Civil:
                <select name="estadoCiv" required>
                    <option value="">--- Seleccione ---</option>
                    <option value="Soltero(a)" <?=(isset($editar) && $editar['estadoCiv']=='Soltero(a)')?'selected':''?>>Soltero(a)</option>
                    <option value="Casado(a)" <?=(isset($editar) && $editar['estadoCiv']=='Casado(a)')?'selected':''?>>Casado(a)</option>
                    <option value="Divorciado(a)" <?=(isset($editar) && $editar['estadoCiv']=='Divorciado(a)')?'selected':''?>>Divorciado(a)</option>
                </select>
        
                Sueldo: <input type="number" name="sueldo" value="<?=isset($editar)?$editar['sueldo']:''?>" min="1" required>
                Fecha De Ingreso: <input type="date" name="FechaIng" value="<?=isset($editar)?$editar['FechaIng']:''?>" required>
                <?php if(isset($editar)):?>
                    <input class="btnGuardar" type="submit" name="actualizar" value="Actualizar">
                    <a href="crudempleados.php"></a>
                <?php else:?>
                    <input class="btnGuardar" type="submit" name="guardar" value="Guardar">
                <?php endif;?>
            </form>

        </div>
        <div class="tabla">
            <table class="tablaEmpleados">
                <tr>
                    <th>Codigo</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>NIT</th>
                    <th>Estado Civil</th>
                    <th>Sueldo</th>
                    <th>Fecha De Ingreso</th>
                    <th>Acción</th>
                </tr>
                <?php while($row = $empleados->fetch_assoc()):?>
                    <tr>
                        <td><?= $row['codigo']?></td>
                        <td><?= $row['nombre']?></td>
                        <td><?= $row['direccion']?></td>
                        <td><?= $row['nit']?></td>
                        <td><?= $row['estadoCiv']?></td>
                        <td>Q. <?= $row['sueldo']?>.00</td>
                        <td><?= $row['FechaIng']?></td>
                        <td>
                            <a href="?editar=<?= $row['codigo']?>">✏️</a>
                            <a href="?eliminar=<?= $row['codigo']?>" onclick="return confirm('Eliminar Registro?')">🗑️</a>
                        </td>
                    </tr>
                <?php endwhile;?>
            </table>
        </div>
    </section>

</body>
</html>