<?php
    session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php
    // include("../functions/functions.php");
    // $conx = connectx();
    require('../../models/conexion-latin1.php');
    require('../../models/cargos/mCargos.php');
    require('../../controllers/functions.php');
    $obj = new Cargos();

    if(isset($_POST['queryString'])) {
        $queryString = ($_POST['queryString']);
            
        if(strlen($queryString) >0) {
            $query = $obj->buscar_clientes7($conx, $queryString);
            if($query) {
                while ($result = mysqli_fetch_array($query)) {
                    echo "<li onclick=\"selectData('" . $result['id'] . "', '" . $result['nombre'] . "')\">" . $result['id']." | ". $result['nombre'] . "</li>";
                }
            } else {
                echo "Hubo un problema con la búsqueda";
            }
        }
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>

<script>
    function selectData(valor1, valor2) {
        document.getElementById('nombre_cliente10').value = valor1 + " | " + valor2;
    }
</script>