<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");

    if(isset($_POST['queryString'])) {
        $queryString = ($_POST['queryString']);
        $queryString = utf8_decode($queryString);
            
        if(strlen($queryString) >0) {
            $query = mysqli_query($conx,"SELECT nombre, id FROM listadocirugias WHERE nombre LIKE '%$queryString%' LIMIT 20");
            if($query) {
                while ($result = mysqli_fetch_array($query)) {
                    echo "<li onclick=\"selectData('" . $result['nombre'] . "','" . $result['id'] . "')\">" . $result['nombre'] . "</li>";
                }
            } else {
                echo "Hubo un problema con la búsqueda";
            }
        }
    }
?>

<script>
    function selectData(nombre) {
        document.getElementById('cirugia_programada').value = nombre;
    }
</script>