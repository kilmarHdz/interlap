<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(isset($_POST['queryString'])) {

        $queryString = ($_POST['queryString']);

        $queryString = utf8_decode($queryString);

        $pid = ($_POST['pid']);

            

        if(strlen($queryString) >0) {

            $query = mysqli_query($conx,"SELECT * FROM rayosx2 AS a INNER JOIN rayosx AS b ON a.ordenid = b.ordenid WHERE a.pid = '$pid' AND (a.ordenid LIKE '%$queryString%' OR b.examen LIKE '%$queryString%') LIMIT 20");

            if($query) {

                while ($result = mysqli_fetch_array($query)) {

                    echo "<li onclick=\"abrirNuevaVentana('" . $result['ordenid'] . "')\">" . $result['examen']." | ". $result['ordenid'] . "</li>";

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

    function abrirNuevaVentana(valor1) {

        var url = 'index.php?acc=vVerInfoEstudio&id=' + encodeURIComponent(valor1);



        window.open(url, '_blank');

        document.getElementById("search_estudio").value = "";

    }

</script>