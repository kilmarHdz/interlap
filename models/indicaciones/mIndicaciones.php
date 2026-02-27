<?php
    class Indicaciones{
        public function ObtenerPacienteID($conx, $pid){
            $query = "SELECT * FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPaciente = $consulta->get_result();
            return $datosPaciente;
        }

        public function ObtenerCantPacienteID($conx, $pid) {
            $query = "SELECT * FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            $cantidadRegistros = $datosPacientes->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerIndicaciones($conx, $pid){
            $query = "SELECT * FROM indicindex WHERE pid = ? ORDER BY fechacirugia DESC, id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            return $datosIndicaciones;
        }

        public function ObtenerCantIndicaciones($conx, $pid) {
            $query = "SELECT * FROM indicindex WHERE pid = ? ORDER BY fechacirugia DESC, id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            $cantidadRegistros = $datosIndicaciones->num_rows;
            return $cantidadRegistros;
        }

        public function IngresarGrupoIndicaciones($conx, $pid, $tipodecirugia, $cirujanoprincipal, $habitacion, $fechacirugia, $fecha, $hora, $user){
            $sql = "INSERT INTO indicindex (pid,tipodecirugia,cirujanoprincipal,habitacion,fechacirugia,fecha,hora,usuario) VALUES ('$pid','$tipodecirugia','$cirujanoprincipal','$habitacion','$fechacirugia','$fecha','$hora','$user')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerGrupoIndicacionesID($conx, $id){
            $query = "SELECT * FROM indicindex WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosGrupo = $consulta->get_result();
            return $datosGrupo;
        }

        public function ObtenerCantGrupoIndicacionesID($conx, $id) {
            $query = "SELECT * FROM indicindex WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosGrupo = $consulta->get_result();
            $cantidadRegistros = $datosGrupo->num_rows;
            return $cantidadRegistros;
        }

        public function ModificarGrupoIndicaciones($conx, $tipodecirugia, $cirujanoprincipal, $habitacion, $fechacirugia, $id){
            $sql = "UPDATE indicindex SET tipodecirugia = '$tipodecirugia', cirujanoprincipal = '$cirujanoprincipal', habitacion = '$habitacion', fechacirugia = '$fechacirugia' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function IngresarIndicaciones($conx, $proced, $fecha, $hora, $indicacion, $tipo, $user){
            $sql = "INSERT INTO indicaciones (procedimiento, fecha, hora, indicacion, tipo, estado, usuario) VALUES ('$proced','$fecha','$hora','$indicacion','$tipo','activo','$user')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerIndicacionesGrupoID($conx, $proced){
            $query = "SELECT * FROM indicaciones WHERE procedimiento = ? ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $proced);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            return $datosIndicaciones;
        }

        public function ObtenerCantIndicacionesGrupoID($conx, $proced) {
            $query = "SELECT * FROM indicaciones WHERE procedimiento = ? ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $proced);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            $cantidadRegistros = $datosIndicaciones->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerIndicacionesGrupoTipo($conx, $proced, $tipo){
            $query = "SELECT * FROM indicaciones WHERE procedimiento = ? AND tipo = ? AND estado = 'Activo' ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("is", $proced, $tipo);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            return $datosIndicaciones;
        }

        public function ObtenerCantIndicacionesGrupoTipo($conx, $proced, $tipo) {
            $query = "SELECT * FROM indicaciones WHERE procedimiento = ? AND tipo = ? AND estado = 'Activo' ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("is", $proced, $tipo);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            $cantidadRegistros = $datosIndicaciones->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerIndicacionID($conx, $id){
            $query = "SELECT * FROM indicaciones WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            return $datosIndicaciones;
        }

        public function ModificarIndicacion($conx, $indicacion, $id){
            $sql = "UPDATE indicaciones SET indicacion = '$indicacion' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function EliminarIndicacionGrupo($conx, $id){
            $query = "UPDATE indicaciones SET estado = 'inactivo' WHERE id = '$id'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosIndicacion = $consulta->get_result();
            return $datosIndicacion;
        }

        public function ObtenerIndicacionesConjuntas($conx){
            $query = "SELECT id, nombre FROM combos ORDER BY nombre ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            return $datosIndicaciones;
        }

        public function ObtenerIndicacionLimitada($conx, $pid){
            $query = "SELECT * FROM indicindex WHERE pid = ? ORDER BY fechacirugia DESC, id DESC LIMIT 1";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            return $datosIndicaciones;
        }

        public function ObtenerCantIndicacionLimitada($conx, $pid) {
            $query = "SELECT * FROM indicindex WHERE pid = ? ORDER BY fechacirugia DESC, id DESC LIMIT 1";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            $cantidadRegistros = $datosIndicaciones->num_rows;
            return $cantidadRegistros;
        }

        public function IngresarIndicacionesCopia($conx, $proced, $h1, $h2, $h3, $h4, $cumplimiento, $cumplimiento2, $cumplimiento3, $cumplimiento4, $fecha, $hora, $indicacion, $tipo, $user){
            $sql = "INSERT INTO indicaciones (procedimiento, h1, h2, h3, h4, cumplimiento, cumplimiento2, cumplimiento3, cumplimiento4, fecha, hora, indicacion, tipo, estado, usuario) VALUES ('$proced','$h1','$h2','$h3','$h4','$cumplimiento','$cumplimiento2','$cumplimiento3','$cumplimiento4','$fecha','$hora','$indicacion','$tipo','activo','$user')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function EliminarIndicacionesMedicas($conx, $id){
            $query = "DELETE FROM indicaciones WHERE procedimiento = '$id'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            return $datosIndicaciones;
        }

        public function EliminarGrupoIndicacionesMedicas($conx, $id){
            $query = "DELETE FROM indicindex WHERE id = '$id'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosGrupoIndicaciones = $consulta->get_result();
            return $datosGrupoIndicaciones;
        }

        public function IndicacionCompletada($conx, $date, $user, $id){
            $sql = "UPDATE indicaciones SET h1 = '$date', cumplimiento = '$user' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function IndicacionesCompletadasMedidasGenerales($conx, $date, $user, $proced){
            $sql = "UPDATE indicaciones SET h1 = '$date', cumplimiento = '$user' WHERE procedimiento = '$proced' AND h1 = '' AND cumplimiento = '' AND tipo = 'medidas'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function IndicacionesCompletadasMedicamentos($conx, $date, $user, $proced){
            $sql = "UPDATE indicaciones SET h1 = '$date', cumplimiento = '$user' WHERE procedimiento = '$proced' AND h1 = '' AND cumplimiento = '' AND tipo = 'medicamento'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function IndicacionesCompletadasLaboratorio($conx, $date, $user, $proced){
            $sql = "UPDATE indicaciones SET h1 = '$date', cumplimiento = '$user' WHERE procedimiento = '$proced' AND h1 = '' AND cumplimiento = '' AND tipo = 'examen'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function IndicacionesCompletadasGabinete($conx, $date, $user, $proced){
            $sql = "UPDATE indicaciones SET h1 = '$date', cumplimiento = '$user' WHERE procedimiento = '$proced' AND h1 = '' AND cumplimiento = '' AND tipo = 'gabinete'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerCantIndicacionesMedidas($conx, $proced, $tipo) {
            $query = "SELECT * FROM indicaciones WHERE tipo = ? AND (h1 = '' OR cumplimiento = '') AND procedimiento = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("si", $tipo, $proced);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            $cantidadRegistros = $datosIndicaciones->num_rows;
            return $cantidadRegistros;
        }

        public function IngresarOrdenLaboratorio($conx, $pid, $ordenid, $fecha, $usuario, $doctor){
            $sql = "INSERT INTO laboratorio2 (pid, ordenid, fecha, usuario, doctor) values ('$pid','$ordenid','$fecha','$usuario','$doctor')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function IngresarExamenesLaboratorio($conx, $ordenid, $examen, $grupo_examen){
            if($examen === "General de Heces"){
                $examen = "Heces General";
            }
            $sql = "INSERT INTO laboratorio (ordenid, examen, grupoid) values ('$ordenid','$examen', '$grupo_examen')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function IngresarOrdenGabinete($conx, $pid, $ordenid, $fecha, $usuario){
            $sql = "INSERT INTO rayosx2 (pid, ordenid, fecha, usuario) values ('$pid','$ordenid','$fecha','$usuario')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function IngresarExamenesGabinete($conx, $ordenid, $examen){
            $sql = "INSERT INTO rayosx (ordenid, examen) values ('$ordenid','$examen')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerIndicacionesConjuntasAuto($conx, $id){
            $query = "SELECT * FROM combos2 WHERE comboid = ? ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosAuto = $consulta->get_result();
            return $datosAuto;
        }

        public function ObtenerUltimiaCirugiaPID($conx, $pid){
            $query = "SELECT tipodecirugia FROM cirugias WHERE pid = ? ORDER BY fechacirugia DESC, id DESC LIMIT 1";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPaciente = $consulta->get_result();
            return $datosPaciente;
        }

        public function ObtenerCantUltimiaCirugiaPID($conx, $pid) {
            $query = "SELECT tipodecirugia FROM cirugias WHERE pid = ? ORDER BY fechacirugia DESC, id DESC LIMIT 1";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            $cantidadRegistros = $datosPacientes->num_rows;
            return $cantidadRegistros;
        }
        
        public function ObtenerUsuarioLogin($conx, $login){
            $query = "SELECT * FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosUsuario = $consulta->get_result();
            return $datosUsuario;
        }

         //Registro de los SubExamenes de hemograma
        public function SubExamenesHemograma($conx, $ordenid, $grupo, $pid, $examen)
        {
            $SubExamenesHemograma = ['Glóbulos Rojos', 'HT', 'Hemoglobina', 'VCM', 'MCH', 'MCHC', 'RDW-CV',
            'RDW-SD', 'Glóbulos Blancos', 'Granulocitos', 'Linfocitos', 'Células Medias', 'Neutrófilos', 
            'Monocitos', 'Eosinófilos', 'Basófilos', 'Bandas', 'Plaquetas', 'MVP', 'PDW', 'PCT', 'Observaciones'
            ];
            foreach ($SubExamenesHemograma as $SubExamen){
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen_relacionado, examen1) values('$ordenid', '$pid', '$grupo', '$examen', '$SubExamen')");
            }
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }  
            return true;
        }
        //Registro de los SubExamenes de Orina
        public function SubExamenesOrina($conx, $ordenid, $grupo, $pid, $examen)
        {
            $SubExamenesOrinaFisicoQuimico = ['Color', 'Densidad', 'Aspecto', 'Ph', 'Sangre/Hemoglobina',
                'Esterasa Leucocitaria', 'Nitritos', 'Proteínas', 'Glucosa', 'Cuerpos Cetonicos', 'Urobilinogeno',
                'Bilirrubina'
            ];

            $SubExamenesOrinaMicroscopico = ['Hematíes', 'Leucocitos', 'Cel. Epiteliales Escamosas',
                'Cel. Epiteliales Redondas', 'Cilindros', 'Cristales', 'Bacterias', 'Levaduras', 'HIFAS', 'Filamentos Mucoides','Parasitos', 'Observaciones'
            ];
            foreach ($SubExamenesOrinaFisicoQuimico as $SubExamen){
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen_relacionado, examen1) values('$ordenid', '$pid', '$grupo', '$examen', '$SubExamen')");
            }
            foreach ($SubExamenesOrinaMicroscopico as $SubExamen){
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen_relacionado, examen1) values('$ordenid', '$pid', '$grupo', '$examen', '$SubExamen')");
            }
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }  
            return true;
        }

        //Registro de los subexamenes de heces
        public function SubExamenesHeces($conx, $ordenid, $grupo, $pid, $examen)
        {
            $Examenes = ['Color', 'Consistencia', 'Mucus', 'Activos', 'Quistes',
                'Huevos', 'Larvas', 'Otros', 'Restos Alimenticios macroscópicos', 'Restos Alimenticios microscópicos', 'Leucocitos',
                'Hematíes', 'Observaciones'
            ];
            foreach ($Examenes as $SubExamen){
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen_relacionado, examen1) values('$ordenid', '$pid', '$grupo', '$examen', '$SubExamen')");
            }
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }  
            return true;
        }

        //Registro de los subexamenes de Sangre periferica
        public function SubExamenesSangrePeriferica($conx, $ordenid, $grupo, $pid, $examen)
        {
            $Examenes = ['Línea Roja', 'Línea Blanca', 'Neutrofilos maduros o segmentados',
                'Linfocitos', 'Monocitos', 'Eosinofilos', 'Basofilos', 'Celulas Inmaduras', 'Línea Plaquetaria', 'Observaciones'
            ];
            foreach ($Examenes as $SubExamen){
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen_relacionado, examen1) values('$ordenid', '$pid', '$grupo', '$examen', '$SubExamen')");
            }
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }  
            return true;
        }
        //Registro de los examenes de leucograma
        public function SubExamenesLeucograma($conx, $ordenid, $grupo, $pid, $examen)
        {
            $Examenes = ['Recuento total de leucocitos (WBC)', 'Neutrofilos',
                'Linfocitos', 'Monocitos', 'Eosinofilos', 'Basofilos' 
            ];
            foreach ($Examenes as $SubExamen){
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen_relacionado, examen1) values('$ordenid', '$pid', '$grupo', '$examen', '$SubExamen')");
            }
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }  
            return true;
        }
        //Registro de los examenes de coagulacion
        public function SubExamenesCoagulacion($conx, $ordenid, $grupo, $pid, $examen)
        {
            $Examenes = ['Tiempo de Protombina', 'Tiempo de Tromboplastina Parcial Activa',
            'Tiempo de Trombina', 'Fibrinogeno', 'Observaciones'
            ];
            foreach ($Examenes as $SubExamen){
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen_relacionado, examen1) values('$ordenid', '$pid', '$grupo', '$examen', '$SubExamen')");
            }
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }  
            return true;
        }
        
        public function ExamenesIndividuales($conx, $ordenid, $grupo, $nombreExamen, $pid, &$grupos_con_observaciones)
        {
            $nombreExamen = trim($nombreExamen);
            if($nombreExamen === "General de Heces"){
                $nombreExamen = "Heces General";
            }
            
            switch ($nombreExamen){
                case 'Hemograma':
                    $ConsultaResultados = $this->SubExamenesHemograma($conx, $ordenid, $grupo, $pid, $nombreExamen);
                    break;
                case 'Heces General':
                    $ConsultaResultados = $this->SubExamenesHeces($conx, $ordenid, $grupo, $pid, $nombreExamen);
                    break;
                case 'Examen General de Orina':
                    $nombreExamen = 'EXAMEN GENERAL DE ORINA';
                    $ConsultaResultados = $this->SubExamenesOrina($conx, $ordenid, $grupo, $pid, $nombreExamen);
                    break;
                case 'Hb. y Ht.':
                    $HByHTArray = ['Hb', 'Ht', 'Observaciones'];
                    foreach ($HByHTArray as $nombreExamen){
                        $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                        grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$nombreExamen')");
                    }
                    break;
                case 'Leucograma':
                    $ConsultaResultados = $this->SubExamenesLeucograma($conx, $ordenid, $grupo, $pid, $nombreExamen);
                    break;
                default:
                    $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                    grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$nombreExamen')");
                    
                    // Si no se ha insertado "Observaciones" para este grupo, lo insertamos
                    if (!isset($grupos_con_observaciones[$grupo])) {
                        mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, grupoid, examen1) 
                            VALUES ('$ordenid', '$pid', '$grupo', 'Observaciones')");
                        $grupos_con_observaciones[$grupo] = true; // Ya no uses return aquí
                    }

                    break;
                }
                
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$nombreExamen' " . mysqli_error($conx));
                return false;
            }  
            return true;
        }
    }
?>