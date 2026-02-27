function borrar_tiempo_sala(numero,id){
    var agree = confirm("Seguro desea borrar el Tiempo en Sala Número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_tiempo_sala&id="+id;
    }else{
        return false ;
    }
}

function borrar_dias_estancia(numero,id){
    var agree = confirm("Seguro desea borrar el Día de Estancia Número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_dias_estancia&id="+id;
    }else{
        return false ;
    }
}

function borrar_equipo_coagulacion(numero,id){
    var agree = confirm("Seguro desea borrar el el Equipo de Coagulación Requerido Número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_equipo_coagulacion_requerido&id="+id;
    }else{
        return false ;
    }
}

function borrar_otro_equipo_requerido(numero,id){
    var agree = confirm("Seguro desea borrar el Otro Equipo Requerido Número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_otro_equipo_requerido&id="+id;
    }else{
        return false ;
    }
}

function borrar_tipo_anestesia(numero,id){
    var agree = confirm("Seguro desea borrar el Tipo de Anestesia Número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_tipo_anestesia&id="+id;
    }else{
        return false ;
    }
}

function borrar_tipo_abordaje(numero,id){
    var agree = confirm("Seguro desea borrar el Tipo de Cirugía Número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_tipo_cirugia_abordaje&id="+id;
    }else{
        return false ;
    }
}

function borrar_edad_paciente(numero,id){
    var agree = confirm("Seguro desea borrar la Edad del Paciente Número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_edad_del_paciente&id="+id;
    }else{
        return false ;
    }
}

function borrar_enfermedades_padece(numero,id){
    var agree = confirm("Seguro desea borrar la Enfermedad Número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_enfermedad_padece&id="+id;
    }else{
        return false ;
    }
}

function borrar_area_utilizar(numero,id){
    var agree = confirm("Seguro desea borrar el Área a Utilizar Número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_area_utilizar&id="+id;
    }else{
        return false ;
    }
}