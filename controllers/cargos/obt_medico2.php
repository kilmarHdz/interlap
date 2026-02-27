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



if (isset($_POST['queryString'])) {

    $queryString = ($_POST['queryString']);

    $queryString = utf8_decode($queryString);



    if (strlen($queryString) > 0) {

        $query = mysqli_query($conx, "SELECT * FROM medicos WHERE nombre LIKE '%$queryString%' LIMIT 20");

        if ($query) {

            while ($result = mysqli_fetch_array($query)) {

                echo "<li onclick=\"selectData('" . $result['nombre'] . "','" . $result['login'] . "', '" . $result['id'] . "')\">" . $result['nombre'] . "</li>";
            }
        } else {

            echo "Hubo un problema con la búsqueda";
        }
    }
}

?>



<script>
    function selectData(nombre, login, id) {

        document.getElementById('medico_honorario').value = nombre;

        document.getElementById('medico_honorario_user').value = login;

        document.getElementById('medico_honorario_id').value = id;
    }
</script>