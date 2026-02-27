<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver detalles de citas</title>
    <link rel="stylesheet" href="./assets/css/citas/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenidoarriba">
            <div class="form-title2">
                <span>Ver Detalles de
                    <hr> la Cita
                </span>
            </div>
        </div>
        <div class="contenidoprincipalbajo">
            <div class="contenidoabajo">
                <div class="recuadro">
                    <?php
                    $pid = $_GET['pid'];
                    foreach($consultaPrincipal as $detalleCita){
                        $medico = $detalleCita['medico'];
                        $motivo = $detalleCita['motivo'];
                        $fechaInicio = $detalleCita['start_date'];
                        $mediconame = $obj->ObtenerMedicoID($conx, $medico);
                        $pacientename = $obj->ObtenerPacienteID($conx, $pid);
                        foreach($mediconame as $namemedico){
                            $mostrarMedico = $namemedico['nombre'];
                        }
                        foreach($pacientename as $namepaciente){
                            $mostrarpaciente = $namepaciente['nombre1'];
                            $mostrarpaciente2 = $namepaciente['apellido1'];
                        }
                    }
                    ?>
                    <div class="flex">
                        <span class="form-label">Fecha: </span>
                        <span><?php echo $fechaInicio; ?></span>
                    </div>
                    <div class="flex">
                        <span class="form-label">Paciente: </span>
                        <span><?php echo "$mostrarpaciente $mostrarpaciente2"; ?></span>
                    </div>
                    <div class="flex">
                        <span class="form-label">Medico: </span>
                        <span><?php echo "Dr. $mostrarMedico"; ?></span>
                    </div>
                    <div class="flex">
                        <span class="form-label">Motivo: </span>
                        <span><?php echo $motivo; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>