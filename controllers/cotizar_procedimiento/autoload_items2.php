<?php
session_start();
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<?php

require_once(__DIR__ . "/../../models/conexion-latin1.php");



$rol = trim($_POST['rol']);



if (array_key_exists('rol', $_POST)) {
?>
    <div class="table-responsive">
        <table class="esta_tabla_cotizacion">
            <thead>
                <tr>
                    <th class="este_th_cotizacion" colspan="<?php if ($rol == 2) {
                                                                echo "6";
                                                            } else {
                                                                echo "4";
                                                            } ?>">
                        Antibióticos, Medicamentos o insumos especiales seleccionados
                    </th>
                </tr>
                <tr>
                    <th class="este_td2_cotizacion">Cant</th>
                    <th class="este_td2_cotizacion">Código</th>
                    <th class="este_td2_cotizacion">Nombre</th>
                    <th class="este_td2_cotizacion">Acciones</th>
                    <?php
                    if ($rol == 2) {
                    ?>
                        <th class="este_td2_cotizacion">Precio</th>
                        <th class="este_td2_cotizacion">Subtotal</th>
                    <?php
                    }
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $usuarioconectado = $_SESSION['vsUser'];
                // echo "estoy en autoloaditems2 y el usuario es: $usuarioconectado";
                $id2 = mysqli_query($conx, "select * from cotizar_insumos where login = '$usuarioconectado' limit 1");
                if($id2->num_rows>0){
                    while ($datos_id2 = mysqli_fetch_array($id2)) {
                        $id_cotizar2 = $datos_id2['identificador_usuario'];
                    }
                }else{
                    $id_cotizar2 = 0;
                }
                $total = 0;
                $prueba = mysqli_query($conx, "select * from cotizar_insumos where login = '$usuarioconectado' and id_cotizar='0' and identificador_usuario ='$id_cotizar2' 
                and tipo in ('insumo','medicamento')");
                // echo "id cotizar2 es: $id_cotizar2";
                while ($datos_table = mysqli_fetch_array($prueba)) {
                    $precio = $datos_table['precio'];
                    $cantidad = $datos_table['cantidad'];
                    $id_insumo = $datos_table['id'];
                    $subtotal = $precio * $cantidad;
                ?>
                    <tr>
                        <td class="este_td_cotizacion"><?php echo htmlspecialchars($datos_table['cantidad']); ?></td>
                        <td class="este_td_cotizacion"><?php echo htmlspecialchars($datos_table['codigo']); ?></td>
                        <td class="este_td_cotizacion"><?php echo htmlspecialchars($datos_table['nombre']); ?></td>
                        <?php
                        if ($rol == 2) {
                        ?>
                            <td class="este_td_cotizacion">$ <?php echo htmlspecialchars($datos_table['precio']); ?></td>
                            <td class="este_td_cotizacion">$ <?php echo $subtotal; ?></td>
                        <?php
                        }
                        ?>
                        <td class="este_td_cotizacion">
                            <button type="button"
                                class="delete-btn"
                                onclick="borrar_items_cotizacion2('<?php echo $datos_table['id']; ?>')">
                                Eliminar
                            </button>
                        </td>
                    </tr>
                <?php
                    $total += $subtotal;
                } ?>
            </tbody>
            <thead>
                <tr>
                    <th class="este_th_cotizacion" colspan="<?php if ($rol == 2) {
                                                                echo "6";
                                                            } else {
                                                                echo "4";
                                                            } ?>">
                        Hemoderivados y Exámenes seleccionados
                    </th>
                </tr>
                <tr>
                    <th class="este_td2_cotizacion">Cant</th>
                    <th class="este_td2_cotizacion">Código</th>
                    <th class="este_td2_cotizacion">Nombre</th>
                    <th class="este_td2_cotizacion">Acciones</th>
                    <?php
                    if ($rol == 2) {
                    ?>
                        <th class="este_td2_cotizacion">Precio</th>
                        <th class="este_td2_cotizacion">Subtotal</th>
                    <?php
                    }
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $total1 = 0;

                $prueba1 = mysqli_query($conx, "select * from cotizar_insumos where login = '$usuarioconectado' and id_cotizar='0' 
                and identificador_usuario = '$id_cotizar2' and tipo in ('examen')");
                while ($datos_table1 = mysqli_fetch_array($prueba1)) {
                    $precio1 = $datos_table1['precio'];
                    $cantidad1 = $datos_table1['cantidad'];
                    $id_insumo1 = $datos_table1['id'];
                    $subtotal1 = $precio1 * $cantidad1;
                ?>
                    <tr>
                        <td class="este_td_cotizacion"><?php echo htmlspecialchars($datos_table1['cantidad']); ?></td>
                        <td class="este_td_cotizacion"><?php echo htmlspecialchars($datos_table1['codigo']); ?></td>
                        <td class="este_td_cotizacion"><?php echo htmlspecialchars($datos_table1['nombre']); ?></td>
                        <?php
                        if ($rol == 2) {
                        ?>
                            <td class="este_td_cotizacion">$ <?php echo htmlspecialchars($datos_table1['precio']); ?></td>1
                            <td class="este_td_cotizacion">$ <?php echo $subtotal1; ?></td>
                        <?php
                        }
                        ?>
                        <td class="este_td_cotizacion">
                            <button type="button"
                                class="delete-btn"
                                onclick="borrar_items_cotizacion2('<?php echo $datos_table1['id']; ?>')">
                                Eliminar
                            </button>
                        </td>
                    </tr>
                <?php
                    $total1 += $subtotal1;
                }
                $total_final = $total + $total1;
                ?>
                <tr>
                    <td class="este_td_cotizacion" colspan="<?php if ($rol == 2) {
                                                                echo "6";
                                                            } else {
                                                                echo "3";
                                                            } ?>">
                        Total:
                    </td>
                    <td class="este_td_cotizacion"><?php echo "$ $total_final"; ?></td>
                </tr>
            </tbody>
        </table>
    </div>
<?php
} else {
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
}

?>