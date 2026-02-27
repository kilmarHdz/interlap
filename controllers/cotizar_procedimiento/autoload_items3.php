<?php
session_start();
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}

require_once(__DIR__ . "/../../models/conexion-latin1.php");
?>

<div class="table-responsive">
    <table class="esta_tabla_cotizacion">
        <!-- Sección de Medicamentos e Insumos -->
        <thead>
            <tr>
                <th class="este_th_cotizacion" colspan="4">
                    Antibióticos, Medicamentos o insumos especiales seleccionados
                </th>
            </tr>
            <tr>
                <th class="este_td2_cotizacion">Cant</th>
                <th class="este_td2_cotizacion">Código</th>
                <th class="este_td2_cotizacion">Nombre</th>
                <th class="este_td2_cotizacion">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $usuarioconectado = $_SESSION['vsUser'];
            
            $id2 = mysqli_query($conx, "select * from cotizar_insumos where login = '$usuarioconectado' limit 1");
            if ($id2->num_rows > 0) {
                while ($datos_id2 = mysqli_fetch_array($id2)) {
                    $id_cotizar2 = $datos_id2['identificador_usuario'];
                }
            } else {
                $id_cotizar2 = 0;
            }
            $total = 0;
            $query = mysqli_query($conx, "SELECT * FROM cotizar_insumos WHERE login = '$usuarioconectado' and id_cotizar='0' and identificador_usuario = '$id_cotizar2' 
            AND tipo IN ('insumo','medicamento')");
            while ($item = mysqli_fetch_array($query)) {
                $subtotal = $item['precio'] * $item['cantidad'];
                $total += $subtotal;
            ?>
                <tr>
                    <td class="este_td_cotizacion"><?php echo htmlspecialchars($item['cantidad']); ?></td>
                    <td class="este_td_cotizacion"><?php echo htmlspecialchars($item['codigo']); ?></td>
                    <td class="este_td_cotizacion"><?php echo htmlspecialchars($item['nombre']); ?></td>
                    <td class="este_td_cotizacion">
                        <button type="button"
                            class="delete-btn"
                            onclick="borrar_items_cotizacion3('<?php echo $item['id']; ?>')">
                            Eliminar
                        </button>
                    </td>
                </tr>
            <?php } ?>
        </tbody>

        <!-- Sección de Hemoderivados y Exámenes -->
        <thead>
            <tr>
                <th class="este_th_cotizacion" colspan="4">
                    Hemoderivados y Exámenes seleccionados
                </th>
            </tr>
            <tr>
                <th class="este_td2_cotizacion">Cant</th>
                <th class="este_td2_cotizacion">Código</th>
                <th class="este_td2_cotizacion">Nombre</th>
                <th class="este_td2_cotizacion">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total1 = 0;
            $query2 = mysqli_query($conx, "SELECT * FROM cotizar_insumos WHERE login = '$usuarioconectado' and id_cotizar='0' and 
            identificador_usuario = '$id_cotizar2' AND tipo IN ('examen')");
            while ($item = mysqli_fetch_array($query2)) {
                $subtotal1 = $item['precio'] * $item['cantidad'];
                $total1 += $subtotal1;
            ?>
                <tr>
                    <td class="este_td_cotizacion"><?php echo htmlspecialchars($item['cantidad']); ?></td>
                    <td class="este_td_cotizacion"><?php echo htmlspecialchars($item['codigo']); ?></td>
                    <td class="este_td_cotizacion"><?php echo htmlspecialchars($item['nombre']); ?></td>
                    <td class="este_td_cotizacion">
                        <button type="button"
                            class="delete-btn"
                            onclick="borrar_items_cotizacion3('<?php echo $item['id']; ?>')">
                            Eliminar
                        </button>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>