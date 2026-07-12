<?php
include 'Conecta.php';
include 'Captura.php';

$distritoSeleccionado = getDistrito();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Clientes por Distrito</title>
    <link rel="stylesheet" href="miEstilo.css">
</head>
<body>

    <h2>LISTADO DE CLIENTES POR DISTRITO</h2>
    
    <img src="./assets/banner.jpg" alt="Compras" class="banner">

    <form action="index.php" method="POST">
        <label>SELECCIONE DISTRITO</label>
        <select name="selDistrito">
            <option value="">--SELECCIONE--</option>
            <?php
            $sqlDistritos = "SELECT DISTINCT d.id_distrito, d.nombre_dis 
                             FROM distrito d 
                             INNER JOIN cliente c ON d.id_distrito = c.id_distrito 
                             ORDER BY d.nombre_dis ASC";
            
            $resDistritos = mysqli_query($cn, $sqlDistritos);

            while ($r = mysqli_fetch_array($resDistritos)) {
                $selected = ($r['id_distrito'] == $distritoSeleccionado) ? 'selected' : '';
                echo "<option value='{$r['id_distrito']}' $selected>{$r['nombre_dis']}</option>";
            }
            ?>
        </select>
        <input type="submit" value="LISTAR" class="btn-listar">
    </form>

    <?php
    if (!empty($distritoSeleccionado)) {
        $sqlClientes = "SELECT c.id_cliente, c.nombre_cli, c.telefono_cli, d.nombre_dis 
                        FROM cliente c
                        INNER JOIN distrito d ON c.id_distrito = d.id_distrito
                        WHERE c.id_distrito = '$distritoSeleccionado'";
        
        $resClientes = mysqli_query($cn, $sqlClientes);
        $totalClientes = mysqli_num_rows($resClientes);
    ?>
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Cliente</th>
                    <th>Teléfono</th>
                    <th>Distrito</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($totalClientes > 0) {
                    while ($row = mysqli_fetch_array($resClientes)) {
                        echo "<tr>";
                        echo "<td>{$row['id_cliente']}</td>";
                        echo "<td>{$row['nombre_cli']}</td>";
                        echo "<td>{$row['telefono_cli']}</td>";
                        echo "<td>{$row['nombre_dis']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No hay clientes para este distrito.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <table>
            <tr class="total-row">
                <td style="width: 75%; text-align: right;">El total de clientes son :</td>
                <td style="width: 25%; text-align: center;"><?php echo $totalClientes; ?></td>
            </tr>
        </table>
    <?php
    }
    mysqli_close($cn);
    ?>

</body>
</html>