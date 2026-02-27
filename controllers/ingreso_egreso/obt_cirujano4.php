<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");

    if(isset($_POST['queryString'])) {
        $queryString = ($_POST['queryString']);
        $queryString = utf8_decode($queryString);
            
        if(strlen($queryString) >0) {
            $query = mysqli_query($conx,"SELECT nombre, login FROM medicos WHERE nombre LIKE '%$queryString%' AND (cat = 'Enfermera' OR cat = 'Enfermería') LIMIT 20");
            if($query) {
                while ($result = mysqli_fetch_array($query)) {
                    echo "<li onclick=\"selectData('" . $result['nombre'] . "','" . $result['login'] . "')\">" . $result['nombre'] . "</li>";
                }
            } else {
                echo "Hubo un problema con la búsqueda";
            }
        }
    }
?>

<script>
    function selectData(nombre, login) {
        document.getElementById('enfermeria_responsable').value = nombre;
        document.getElementById('enfermeria_responsable_user').value = login;
    }
</script>