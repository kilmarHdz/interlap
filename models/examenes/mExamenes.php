<?php

use Spipu\Html2Pdf\Tag\Html\B;

    class Examenes{
        public function ObtenerPacienteID($conx, $pid){
            $query = "SELECT * FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPaciente = $consulta->get_result();
            return $datosPaciente;
        }

        public function ObtenerNombrePaciente($conx, $pid) {
            $query = "SELECT nombre1, nombre2, apellido1, apellido2 FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $resultado = $consulta->get_result();
            return $resultado->fetch_assoc(); // Retorna un array asociativo con los datos del paciente
        }
        
        //Consultas que ocupa el archivo "guardarExamenesOrden"

        public function ObtenerMaxOrdenID($conx) {
            $query = "SELECT MAX(ordenid) AS max_ordenid FROM laboratorio2";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $resultado = $consulta->get_result();
            $fila = $resultado->fetch_assoc();
        
            return $fila['max_ordenid'] ?? null; // Retorna el valor máximo o null si no hay registros
        }

        public function ObtenerIdGrupoExamen($conx, $categoria) {
            $query = "SELECT id FROM grup_exam_laboratorio WHERE nombre = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $categoria);
            $consulta->execute();
            $resultado = $consulta->get_result();
            
            if ($fila = $resultado->fetch_assoc()) {
                return $fila['id']; // Retorna el ID encontrado
            }
            
            return null; // Retorna null si no encuentra coincidencias
        }

        public function ObtenerIdGrupoExamen1($conx, $esteexamen) {
            $query = "SELECT id FROM grup_exam_laboratorio WHERE nombre = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteexamen);
            $consulta->execute();
            $resultado = $consulta->get_result();
        
            if ($fila = $resultado->fetch_assoc()) {
                return $fila['id']; // Retorna el ID encontrado
            }
        
            return null; // Retorna null si no encuentra coincidencias
        }
        
        
        public function InsertarOrdenLaboratorio($conx, $pid, $ordenid, $fecha, $usuario, $doctor) {
            $query = "INSERT INTO laboratorio2 (pid, ordenid, fecha, usuario, doctor) VALUES (?, ?, ?, ?, ?)";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("iisss", $pid, $ordenid, $fecha, $usuario, $doctor);
            
            return $consulta->execute(); // Retorna true si la inserción fue exitosa, false si hubo un error
        }
        
        
        public function ObtenerCantPacienteID($conx, $pid) {
            $query = "SELECT * FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPaciente = $consulta->get_result();
            $cantidadRegistros = $datosPaciente->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerOrdenesLaboratorio($conx, $pid){
            $query = "SELECT ordenid, fecha, usuario FROM laboratorio2 WHERE pid = ? ORDER BY id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosOrdenes = $consulta->get_result();
            return $datosOrdenes;
        }

        public function ObtenerCantOrdenesLaboratorio($conx, $pid) {
            $query = "SELECT ordenid, fecha, usuario FROM laboratorio2 WHERE pid = ? ORDER BY id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosOrdenes = $consulta->get_result();
            $cantidadRegistros = $datosOrdenes->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerUsuarioLogin($conx, $user){
            $query = "SELECT nombre, apellido FROM usuarios WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $user);
            $consulta->execute();
            $datosUser = $consulta->get_result();
            return $datosUser;
        }

        public function ObtenerCantUsuarioLogin($conx, $user) {
            $query = "SELECT nombre, apellido FROM usuarios WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $user);
            $consulta->execute();
            $datosUser = $consulta->get_result();
            $cantidadRegistros = $datosUser->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerExamenesOrdenID($conx, $id){
            $query = "SELECT l.* FROM laboratorio l WHERE l.ordenid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosExams = $consulta->get_result();
            return $datosExams;

        }

        public function ObtenerCantExamenesOrdenID($conx, $id) {
            $query = "SELECT * FROM laboratorio WHERE ordenid = ? order by id asc";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosExams = $consulta->get_result();
            $cantidadRegistros = $datosExams->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerExamenesOrdenID2($conx, $id){
            $query = "SELECT * FROM laboratorio2 WHERE ordenid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosExams = $consulta->get_result();
            return $datosExams;
        }

        public function ObtenerCantExamenesOrdenID2($conx, $id) {
            $query = "SELECT * FROM laboratorio2 WHERE ordenid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosExams = $consulta->get_result();
            $cantidadRegistros = $datosExams->num_rows;
            return $cantidadRegistros;
        }

        public function EliminarOrdenLab($conx, $id){
            $query = "DELETE FROM laboratorio where ordenid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosLab = $consulta->get_result();
            return $datosLab;
        }

        public function EliminarExamenesOrden($conx, $id){
            $query = "DELETE FROM laboratorio2 where ordenid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosLab2 = $consulta->get_result();
            return $datosLab2;
        }

        public function EliminarExamenesEnResultadosExamenes($conx, $id){
            $query = "DELETE FROM resultados_exams where ordenid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosLab2 = $consulta->get_result();
            return $datosLab2;
        }

        public function EliminarExamenIndividual($conx, $ordenid, $examen) {
            // Verificar si el examen tiene relación en la tabla resultados_exams
            $queryCheck = "SELECT COUNT(*) as total FROM resultados_exams WHERE ordenid = ? AND examen_relacionado = ?";
            $consultaCheck = $conx->prepare($queryCheck);
            $consultaCheck->bind_param("is", $ordenid, $examen);
            $consultaCheck->execute();
            $resultadoCheck = $consultaCheck->get_result();
            $relacionExiste = $resultadoCheck->fetch_assoc()['total'] > 0; // Verificar si existe una relación
        
            $filasAfectadas1 = 0;
            $filasAfectadas2 = 0;
    
            // Primera consulta: eliminar de laboratorio
            $query = "DELETE FROM laboratorio WHERE ordenid = ? AND examen = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("is", $ordenid, $examen);
            $consulta->execute();
            $filasAfectadas1 = $consulta->affected_rows; // Guardar filas afectadas
            
            if ($relacionExiste) {
                // Si existe relación, eliminar todos los registros relacionados en resultados_exams
                $queryRelated = "DELETE FROM resultados_exams WHERE ordenid = ? AND examen_relacionado = ?";
                $consultaRelated = $conx->prepare($queryRelated);
                $consultaRelated->bind_param("is", $ordenid, $examen);
                $consultaRelated->execute();
                $filasAfectadas2 = $consultaRelated->affected_rows; // Guardar filas afectadas
            } else {
                // Segunda consulta: eliminar de resultados_exams
                $query2 = "DELETE FROM resultados_exams WHERE ordenid = ? AND examen1 = ?";
                $consulta2 = $conx->prepare($query2);
                $consulta2->bind_param("is", $ordenid, $examen);
                $consulta2->execute();
                $filasAfectadas2 = $consulta2->affected_rows; // Guardar filas afectadas
            }
        
            // Retornar el número total de filas afectadas
            return $filasAfectadas1 + $filasAfectadas2;
        }
                

        public function ModificarExamenHematologia($conx, $resultado1, $resultado2, $resultado3, $resultado4, $resultado5, $resultado6, $resultado7, $resultado8, $resultado9, $id){
            $sql = "UPDATE resultados_exams SET resultado1 = '$resultado1', resultado2 = '$resultado2', resultado3 = '$resultado3', resultado4 = '$resultado4', resultado5 = '$resultado5', resultado6 = '$resultado6', resultado7 = '$resultado7', resultado8 = '$resultado8', resultado9 = '$resultado9' where id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function EliminarResultadosExamenes($conx, $id){
            $query = "DELETE FROM resultados_exams WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosExams = $consulta->get_result();
            return $datosExams;
        }

        public function ObtenerResultadosExamenes($conx, $id){
            $query = "SELECT * FROM resultados_exams WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosResultados = $consulta->get_result();
            return $datosResultados;
        }

        public function ValidarResultadosExamenes($conx, $ordenid, $grupoid, $examen) {
            // Primera consulta: Evaluar examen1
            if ($grupoid === null || $grupoid === '0' || $grupoid === '') {
                // Consulta sin filtro por grupoid
                $query1 = "SELECT * FROM resultados_exams WHERE ordenid = ? AND examen1 = ? AND resultado1 != '' AND resultado1 IS NOT NULL";
                $consulta1 = $conx->prepare($query1);
                $consulta1->bind_param("is", $ordenid, $examen);
            } else {
                // Consulta con filtro por grupoid
                $query1 = "SELECT * FROM resultados_exams WHERE ordenid = ? AND grupoid = ? AND examen1 = ? AND resultado1 != '' AND resultado1 IS NOT NULL";
                $consulta1 = $conx->prepare($query1);
                $consulta1->bind_param("iss", $ordenid, $grupoid, $examen);
            }

            $consulta1->execute();
            $datosResultados1 = $consulta1->get_result();
        
            // Si hay resultados válidos, retornar
            if ($datosResultados1->num_rows > 0) {
                return $datosResultados1;
            }
        
            // Segunda consulta: Evaluar examen_relacionado
            $query2 = "SELECT * FROM resultados_exams WHERE ordenid = ? AND examen_relacionado = ?";
            $consulta2 = $conx->prepare($query2);
            $consulta2->bind_param("is", $ordenid, $examen);
            $consulta2->execute();
            $datosResultados2 = $consulta2->get_result();
        
            // Verificar si algún registro tiene resultado1 vacío o NULL
            while ($fila = $datosResultados2->fetch_assoc()) {
                if (!empty($fila['resultado1'])) {
                    return $fila; // Retorna el primer registro que cumpla la condición
                }
            }
        
            // Si no se encontró nada, retornar NULL
            return NULL;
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
            'Bilirrubina', 'Observaciones'
        ];

        $SubExamenesOrinaMicroscopico = ['Hematíes', 'Leucocitos', 'Cel. Epiteliales Escamosas',
            'Cel. Epiteliales Redondas', 'Cilindros', 'Cristales', 'Bacterias', 'Levaduras', 'HIFAS', 'Filamentos Mucoides','Parasitos'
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

    //Comienza el registro de los examenes 
    public function PerfilMetabolico1($conx, $ordenid, $grupo, $pid)
    {
        $examenes = ['Hemograma', 'Glucosa', 'Acido Urico', 'Colesterol Total', 'Trigliceridos',
            'Proteinas Sericas', 'Albumina Serica', 'TSH', 'Observaciones'
        ];
        foreach ($examenes as $examen){
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Puedes registrar el error o retornar false
                error_log("Error al insertar el examen $examen: " . mysqli_error($conx));
                return false;
            }
            
            if($examen == 'Hemograma'){
               $ConsultaResultados = $this->SubExamenesHemograma($conx, $ordenid, $grupo, $pid, $examen);
            }
            else{
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            }
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }  
        }        
        return true;
    }
    public function PerfilMetabolico2($conx, $ordenid, $grupo, $pid)
    {
        $examenes = ['Hemograma', 'Glucosa', 'Acido Urico', 'Colesterol Total', 'Trigliceridos', 'Proteinas Sericas',
            'Albumina Serica', 'TSH', 'Nitrogeno Ureico', 'Creatinina', 'Transaminasa Oxalacetica-GOT/AST',
            'Transaminasa Piruvica-GPT /ALT', 'Tiempo parcial de Tromboplastina TPT', 'Tiempo de Protrombina TP', 'I.N.R', 'Observaciones'
        ];
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Registrar el error y retornar false
                error_log("Error al insertar el examen $examen: " . mysqli_error($conx));
                return false;
            }

            if($examen == 'Hemograma'){
                $ConsultaResultados = $this->SubExamenesHemograma($conx, $ordenid, $grupo, $pid, $examen);
            }
            else{
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            }

            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true; // Todas las inserciones fueron exitosas
    } 
    public function PerfilMetabolico3($conx, $ordenid, $grupo, $pid)
    {
        $examenes = [
            // Exámenes principales
            'Hemograma', 'Glucosa', 'Hemoglobina Glicosilada', 'Acido Urico', 'Colesterol Total', 'Colesterol Baja Densidad-LDL',
            'VLDL', 'Colesterol Alta Densidad-HDL', 'Trigliceridos', 'Proteinas Sericas', 'Albumina Serica', 'TSH',
            'Nitrogeno Ureico', 'Creatinina', 'Transaminasa Oxalacetica-GOT/AST', 'Transaminasa Piruvica-GPT /ALT',
            'Tiempo parcial de Tromboplastina TPT', 'Tiempo de Protrombina TP', 'EXAMEN GENERAL DE ORINA', 'Observaciones'
        ]; 
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Registrar el error y retornar false
                error_log("Error al insertar el examen $examen: " . mysqli_error($conx));
                return false;
            }

            $examen = trim($examen);
            switch ($examen){
            case 'Hemograma':
                $ConsultaResultados = $this->SubExamenesHemograma($conx, $ordenid, $grupo, $pid, $examen);
                break;
            case 'EXAMEN GENERAL DE ORINA':
                $ConsultaResultados = $this->SubExamenesOrina($conx, $ordenid, $grupo, $pid, $examen);
                break;
            default:
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            }
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true; // Todas las inserciones fueron exitosas
    }
    public function Bacteriologia($conx, $ordenid, $grupo, $pid)
    {
        $examenes = ['Urocultivo', 'Conteo de Colonias', 'Observacion'];
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si es necesario
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
            grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilToleranciaGlucosa($conx, $ordenid, $grupo, $pid)
    {
        $examenes = ['Ayuno', '60 MIN', '120 MIN', '180 MIN' , 'Observaciones'];
        
        foreach($examenes as $examen){
        $query = mysqli_query($conx, "insert into laboratorio (ordenid, grupoid, examen) values ('$ordenid', '$grupo', '$examen')");
        if(!$query){
            error_log("Error al insertar el Perfil Tolerancia Glucosa" . mysqli_error($conx));
            return false;
        }
        
        $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
        grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
        
        if(!$ConsultaResultados){
            error_log("Error al insertar el los resultados de el examen 'Perfil Tolerancia Glucosa' " . mysqli_error($conx));
            return false;
        }
    }

        return true;
    }
    public function PerfilElectrolitos($conx, $ordenid, $grupo, $pid)
    {
        $examenes = ['Cloro', 'Sodio', 'Calcio', 'Potasio', 'Magnesio' , 'Observaciones'];
        foreach ($examenes as $examen){
        $query =  mysqli_query($conx, "insert into laboratorio (ordenid, grupoid, examen) values ('$ordenid', '$grupo', '$examen')");
        if(!$query){
            error_log("Error al insertar el Perfil Electrolitos" . mysqli_error($conx));
            return false;
        }
        
        $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
        grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
        
        if(!$ConsultaResultados){
            error_log("Error al insertar el los resultados de el examen 'Perfil Electrolito' " . mysqli_error($conx));
            return false;
        }
    }
        return true;
    }
    public function FrotisDeSangrePeriferica($conx, $ordenid, $grupo, $pid) {
        $examenes = ['Frotis de Sangre Periférica'];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }
            
            if($examen == 'Frotis de Sangre Periférica'){
                $ConsultaResultados = $this->SubExamenesSangrePeriferica($conx, $ordenid, $grupo, $pid, $examen);
            }else{
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            }
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilHematologia1($conx, $ordenid, $grupo, $pid) {
        $examenes = ['Glóbulos Rojos', 'HT', 'HGB', 'VCM', 'MCH', 'MCHC',
            'Glóbulos Blancos', 'Neutrofilos', 'Bandas', 'Linfocitos.', 'Monocitos.', 'Eosinófilos',
            'Basófilos', 'Plaquetas.', 'MVP', 'Frotis de sangre periférica', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }
            if($examen === 'Frotis de sangre periférica'){
                $ConsultaResultados = $this->SubExamenesSangrePeriferica($conx, $ordenid, $grupo, $pid, $examen);
            }else{
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            }
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function FrotisColoracionDeGram($conx, $ordenid, $grupo, $pid) {
        $examenes = ['Muestra', 'Resultado' , 'Observaciones'];

        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
            grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilHemogramaCompleto($conx, $ordenid, $grupo, $pid) {
        $examenes = ['Globulos Rojos', 'HT.', 'HGB.', 'VCM.', 'MCH.',
            'MCHC.', 'RDW-CV', 'RDW-SD', 'Globulos Blancos', 'Granulocitos', 'Linfocitos:', 'Celulas Medias',
            'RECUENTO MANUAL', 'Neutrofilos %', 'Linfocitos %', 'Monocitos %', 'Eosinofilos %', 'Basofilos %',
            'Neutrofilos en banda %', 'Plaquetas:', 'MVP.', 'PDW', 'PCT', 'Frotis de sangre periférica', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            if($examen === 'Frotis de sangre periférica'){
                $ConsultaResultados = $this->SubExamenesSangrePeriferica($conx, $ordenid, $grupo, $pid, $examen);
            }else{
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            }
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilHepatico($conx, $ordenid, $grupo, $pid) {
        $examenes = ['Bilirrubina.', 'Fosfatasa Alcalina', 'Gamma G.T.', 'Proteínas Tot. y Dif.',
            'Transaminasa Oxalacetica-GOT/AST', 'Transaminasa Piruvica-GPT /ALT', 'T.T.P.A.', 'T. y V. Protrombina', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }
            
            $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
            grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilTiroideo($conx, $ordenid, $grupo, $pid) {
        $examenes = ['Colesterol Total', 'TSH', 'T3', 'T4', 'Observaciones'];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
            grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilCardiaco($conx, $ordenid, $grupo, $pid) {
        $examenes = ['CPK-MB', 'LDH (LACTATO DESHIDROGENASA)', 'Observaciones'];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
            grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilCoagulacion($conx, $ordenid, $grupo, $pid) {
        $examenes = ['Rec. Plaquetas', 'Retraccion del Coagulo en 24h.', 'Tiempo de Coagulacion',
            'T.T.P.A.', 'T. y V. Protrombina', 'Observaciones'];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
            grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilEconomicoDeRutina($conx, $ordenid, $grupo, $pid) {
        $examenes = [
            'Hemograma', 'Acido Urico', 'Colesterol Total', 'Creatinina', 'Glucosa', 'Trigliceridos',
            'EXAMEN GENERAL DE ORINA', 'Heces General', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }
            switch ($examen){
                case 'Hemograma':
                    $ConsultaResultados = $this->SubExamenesHemograma($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                case 'EXAMEN GENERAL DE ORINA':
                    $ConsultaResultados = $this->SubExamenesOrina($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                case 'Heces General':
                    $ConsultaResultados = $this->SubExamenesHeces($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                default: 
                    $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                    grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
                    break;
            }
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilReumatoideo($conx, $ordenid, $grupo, $pid) {
        $examenes = [
            'Acido Urico', 'Proteínas.', 'Células LE+ANA', 'Latex R.A.', 'Leucograma', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
            grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilQuimico($conx, $ordenid, $grupo, $pid) {
        $examenes = [
            'Acido Urico', 'Calcio', 'Colesterol Total', 'Creatinina', 'Fosfatasa Alcalina',
            'Fosforo', 'Glucosa', 'Nitrogeno Ureico', 'Proteínas Tot. y Dif.', 'Transaminasa Oxalacetica-GOT/AST', 
            'Transaminasa Piruvica-GPT /ALT', 'Trigliceridos', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }
            
            $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
            grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilDrogasDeAbuso($conx, $ordenid, $grupo, $pid) {
        $examenes = [
            'Alcohol', 'Anfetaminas/Metanfetaminas', 'Benzodiazepinas', 
            'Cocaína', 'Marihuana', 'Opiáceos', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }
            
            $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
            grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilPreOperatorio($conx, $ordenid, $grupo, $pid) {
        $examenes = [
            'Glucosa', 'Grupo Sanguineo Rh', 'Hb. y Ht.', 'T.T.P.A.', 'T. y V. Protrombina',
            'EXAMEN GENERAL DE ORINA', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            if($examen === 'EXAMEN GENERAL DE ORINA'){
                $ConsultaResultados = $this->SubExamenesOrina($conx, $ordenid, $grupo, $pid, $examen);
            }else{
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            }

            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilFebril($conx, $ordenid, $grupo, $pid) {
        $examenes = [
            'Antigenos Febriles', 'Plasmoidum (Gota Gruesa)', 'Leucograma',
            'EXAMEN GENERAL DE ORINA', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            if($examen === 'EXAMEN GENERAL DE ORINA'){
                $ConsultaResultados = $this->SubExamenesOrina($conx, $ordenid, $grupo, $pid, $examen);
            }else{
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            }
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilRenal($conx, $ordenid, $grupo, $pid) {
        $examenes = [
            'Hemograma', 'Acido Urico', 'Creatinina', 'Nitrogeno Ureico', 'Potasio', 'Sodio',
            'EXAMEN GENERAL DE ORINA', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            switch ($examen){
                case 'Hemograma':
                    $ConsultaResultados = $this->SubExamenesHemograma($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                case 'EXAMEN GENERAL DE ORINA':
                    $ConsultaResultados = $this->SubExamenesOrina($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                default: 
                    $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                    grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
                    break;
            }
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilPreNatalParcial($conx, $ordenid, $grupo, $pid) {
        $examenes = [
            'Glucosa', 'Grupo Sanguineo Rh', 'Hb. y Ht.', 'V.D.R.L.',
            'EXAMEN GENERAL DE ORINA', 'Heces General', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            switch ($examen){
                case 'EXAMEN GENERAL DE ORINA':
                    $ConsultaResultados = $this->SubExamenesOrina($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                case 'Heces General':
                    $ConsultaResultados = $this->SubExamenesHeces($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                default: 
                    $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                    grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
                    break;
            }
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilPreNatal($conx, $ordenid, $grupo, $pid) {
        $examenes = [
            'Hemograma', 'Citomegalovirus', 'Glucosa', 'Grupo Sanguineo Rh', 'H.I.V.',
            'Rubeola', 'Toxoplasmosis', 'V.D.R.L.', 'EXAMEN GENERAL DE ORINA', 'Heces General', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            switch ($examen){
                case 'Hemograma':
                    $ConsultaResultados = $this->SubExamenesHemograma($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                case 'EXAMEN GENERAL DE ORINA':
                    $ConsultaResultados = $this->SubExamenesOrina($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                case 'Heces General':
                    $ConsultaResultados = $this->SubExamenesHeces($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                default: 
                    $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                    grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
                    break;
            }

            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilLipidosTotales($conx, $ordenid, $grupo, $pid) {
        $examenes = [
            'Hemograma', 'Apoliproteínas A1-B1', 'Colesterol Alta Densidad-HDL', 
            'Colesterol Baja Densidad-LDL', 'Colesterol Alto CAD2-CAD3', 'Colesterol Total', 'Glucosa', 'Trigliceridos', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }
            
            if($examen === 'Hemograma'){
                $ConsultaResultados = $this->SubExamenesHemograma($conx, $ordenid, $grupo, $pid, $examen);
            }
            else{
                $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            }

            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilDeRutina($conx, $ordenid, $grupo, $pid) {
        $examenes = [
            'Hemograma', 'Acido Urico', 'Colesterol Total', 'Creatinina', 'Glucosa',
            'Nitrogeno Ureico', 'Trigliceridos', 'EXAMEN GENERAL DE ORINA', 'Heces General', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            switch ($examen){
                case 'Hemograma':
                    $ConsultaResultados = $this->SubExamenesHemograma($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                case 'EXAMEN GENERAL DE ORINA':
                    $ConsultaResultados = $this->SubExamenesOrina($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                case 'Heces General':
                    $ConsultaResultados = $this->SubExamenesHeces($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                default: 
                    $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                    grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
                    break;
            }
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilEjecutivo($conx, $ordenid, $grupo, $pid) {
        $examenes = [
            'Hemograma', 'Acido Urico', 'Colesterol Alta Densidad-HDL', 'Colesterol Baja Densidad-LDL',
            'Colesterol Total', 'Creatinina', 'Fosfatasa Alcalina', 'Fosforo', 'Sodio', 'Potasio', 'Calcio', 'Glucosa',
            'Nitrogeno Ureico', 'Proteinas Tot. y Dif.', 'Transaminasa Piruvica-GPT /ALT', 'Trigliceridos', 'V.D.R.L.',
            'EXAMEN GENERAL DE ORINA', 'Heces General', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                // Manejo de error si falla la consulta
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;
            }

            switch ($examen){
                case 'Hemograma':
                    $ConsultaResultados = $this->SubExamenesHemograma($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                case 'EXAMEN GENERAL DE ORINA':
                    $ConsultaResultados = $this->SubExamenesOrina($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                case 'Heces General':
                    $ConsultaResultados = $this->SubExamenesHeces($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                default: 
                    $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                    grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
                    break;
            }

            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }
    public function PerfilHematologico($conx, $ordenid, $grupo, $pid) {
            $examenes = [
                'Hemograma', 'Reticulocitos', 'Observaciones'
            ];
    
            foreach ($examenes as $examen) {
                $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
                if (!$query) {
                    // Manejo de error si falla la consulta
                    error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                    return false;
                }
                if($examen === 'Hemograma'){
                    $ConsultaResultados = $this->SubExamenesHemograma($conx, $ordenid, $grupo, $pid, $examen);
                }else{
                    $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                    grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
                }

                if(!$ConsultaResultados){
                    error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                    return false;
                }
            }
        return true;
    }
    public function PerfilCompleto($conx, $ordenid, $grupo, $pid) {
        $examenes = [
            'Hemograma', 'Acido Urico', 'Colesterol Alta Densidad-HDL', 'Colesterol Baja Densidad-LDL', 
            'Colesterol Total', 'Creatinina', 'Fosfatasa Alcalina', 'Fosforo', 'Sodio', 'Potasio', 'Calcio', 'Glucosa', 
            'Nitrogeno Ureico', 'Proteínas Tot. y Dif.', 'Transaminasa Piruvica-GPT /ALT', 'Trigliceridos', 'V.D.R.L.',
            'T3', 'T4', 'EXAMEN GENERAL DE ORINA', 'Heces General', 'Observaciones'
        ];
    
        foreach ($examenes as $examen) {
            $query = mysqli_query($conx, "INSERT INTO laboratorio (ordenid, grupoid, examen) VALUES ('$ordenid', '$grupo', '$examen')");
            if (!$query) {
                error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
                return false;  // Devuelve false si alguna inserción falla
            }
            
            switch ($examen){
                case 'Hemograma':
                    $ConsultaResultados = $this->SubExamenesHemograma($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                case 'EXAMEN GENERAL DE ORINA':
                    $ConsultaResultados = $this->SubExamenesOrina($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                case 'Heces General':
                    $ConsultaResultados = $this->SubExamenesHeces($conx, $ordenid, $grupo, $pid, $examen);
                    break;
                default: 
                    $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
                    grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
                    break;
            }
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;  // Devuelve true si todas las inserciones son exitosas
    }
    public function TiempoYValorDeProtrombina($conx, $ordenid, $grupo, $pid)
    {
        $examenes = ['Tiempo y Valor de Protrombina', 'I.N.R.', 'Observaciones'];

        foreach($examenes as $examen){
        $query = mysqli_query($conx, "insert into laboratorio (ordenid, grupoid, examen) values ('$ordenid', '$grupo', '$examen')");
        if(!$query){
            error_log("Error al insertar el examen '$examen': " . mysqli_error($conx));
            return false;
            }
            
            $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
            grupoid, examen1) values('$ordenid', '$pid', '$grupo', '$examen')");
            
            if(!$ConsultaResultados){
                error_log("Error al insertar el los resultados de el examen '$examen' " . mysqli_error($conx));
                return false;
            }
        }
        return true;
    }

    public function ExamenesIndividuales($conx, $ordenid, $grupo, $nombreExamen, $pid, &$grupos_con_observaciones)
    {
        $nombreExamen = trim($nombreExamen);
        
        $query = mysqli_query($conx, "insert into laboratorio (ordenid, grupoid, examen) values ('$ordenid','$grupo', '$nombreExamen')");
        if(!$query){
            error_log("Error al insertar el examen '$nombreExamen' " . mysqli_error($conx));
            return false;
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