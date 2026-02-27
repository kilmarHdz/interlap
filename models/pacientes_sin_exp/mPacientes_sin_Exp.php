<?php
class Pacientes_sin_Exp
{
    public function ObtenerPacientesSinExp($conx)
    {
        $query = "SELECT * FROM pacientesno ORDER BY pid DESC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        return $datosPacientes;
    }

    public function ObtenerCantPacientesSinExp($conx)
    {
        $query = "SELECT * FROM pacientesno ORDER BY pid DESC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        $cantidadRegistros = $datosPacientes->num_rows;
        return $cantidadRegistros;
    }

    public function IngresarPacienteSinExp($conx, $nombres, $apellidos, $fechanac, $email, $celular, $registrofecha, $nombrecompleto)
    {
        $sql = "INSERT INTO pacientesno (nombre1, apellido1, fechanac, email, celular, registrofecha, nombrecompleto) VALUES ('$nombres','$apellidos','$fechanac','$email','$celular','$registrofecha','$nombrecompleto')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ObtenerUltimosPacientesSinExp($conx)
    {
        $query = "SELECT pid, nombre1, nombre2, apellido1, apellido2 FROM pacientesno ORDER BY pid DESC LIMIT 10";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        return $datosPacientes;
    }

    public function ObtenerCantUltimosPacientesSinExp($conx)
    {
        $query = "SELECT pid, nombre1, nombre2, apellido1, apellido2 FROM pacientesno ORDER BY pid DESC LIMIT 10";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        $cantidadRegistros = $datosPacientes->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerPacienteSinExpID($conx, $pid)
    {
        $query = "SELECT * FROM pacientesno WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        return $datosPacientes;
    }

    public function ObtenerCantPacientesSinExpID($conx, $pid)
    {
        $query = "SELECT * FROM pacientesno WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        $cantidadRegistros = $datosPacientes->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerCreditoAsignadoPte($conx, $pid)
    {
        $query = "SELECT sum(creditoasignado) AS saldoactual FROM cargosno WHERE pid = ? and creditoyapagado = 'n'";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        return $datosPacientes;
    }

    public function ActualizarPacienteSinExp($conx, $nombres, $apellidos, $fechanac, $email, $celular, $nombrecompleto, $limite, $plazomaximo, $pid)
    {
        $sql = "UPDATE pacientesno SET nombre1 = '$nombres', apellido1 = '$apellidos', fechanac = '$fechanac', email = '$email', celular = '$celular', nombrecompleto = '$nombrecompleto', limite = '$limite', plazomaximo = '$plazomaximo' WHERE pid = '$pid'";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ObtenerCantRegistrosCargosNoID($conx, $pid)
    {
        $query = "SELECT creditoasignado FROM cargosno WHERE pid = ? AND creditoyapagado = 's'";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        $cantidadRegistros = $datosPacientes->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerCantRegistrosRotativosID($conx, $pid)
    {
        $query = "SELECT creditoasignado FROM crotativos WHERE cliente = ? AND creditoyapagado = 'n' AND tipocliente = 'np'";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosRotativos = $consulta->get_result();
        $cantidadRegistros = $datosRotativos->num_rows;
        return $cantidadRegistros;
    }
    public function ObtenerDatosCargosPagados($conx, $pid)
    {
        $query = "SELECT creditoasignado FROM cargosno WHERE pid = ? AND creditoyapagado = 's'";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        return $datosPacientes;
    }

    public function ObtenerDatosRotativosNoPagados($conx, $pid)
    {
        $query = "SELECT creditoasignado FROM crotativos WHERE cliente = ? AND creditoyapagado = 'n' AND tipocliente = 'np'";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosRotativos = $consulta->get_result();
        return $datosRotativos;
    }
}
