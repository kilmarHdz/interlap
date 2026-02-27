<?php
    require_once("../../models/conexion-latin1.php");
    require_once("../../models/pacientes/mAdd.php");
    
    $obj = new AddPaciente($conx);

    if(array_key_exists('pais', $_POST)){
        $cod = $_POST['pais'];

        $resultado1 = $obj->ObtenerPrefijos($conx);

        echo "<select name='prefijo2' id='prefijo2' class='form-select2'>";
            echo "<option value=''>----</option>";

            while($data = $resultado1->fetch_array()){
                $codigo = $data['codigo'];
                $prefijo = $data['prefijo'];
                $pais = $data['pais'];

                if($cod == $codigo){
                    echo "<option value='".$prefijo."' selected>(".$prefijo.") ".$pais."</option>";
                }else{
                    echo "<option value='".$prefijo."'>(".$prefijo.") ".$pais."</option>";
                }
            }
        echo "</select>";
        echo "<input type='text' name='celular' id='celular' class='form-input3'>";
    }
?>