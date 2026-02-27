function cumplimiento_enf(id,proced){
    var agree = confirm("¿Seguro/a que se ha completado la Indicación?");
    if (agree){
        window.location="index.php?acc=Indicacion_completada&id="+id+"&proced="+proced;
    }else{
        return false ;
    }
}

function cumplimiento_enf_all_medidas(proced){
    var agree = confirm("¿Seguro/a que se han completado todas las Medidas Generales?");
    if (agree){
        window.location="index.php?acc=Cumplimiento_indicaciones_medidas&proced="+proced;
    }else{
        return false ;
    }
}

function cumplimiento_enf_all_medicamentos(proced){
    var agree = confirm("¿Seguro/a que se han completado todas los Medicamentos?");
    if (agree){
        window.location="index.php?acc=Cumplimiento_indicaciones_medicamentos&proced="+proced;
    }else{
        return false ;
    }
}

function cumplimiento_enf_all_laboratorio(proced){
    var agree = confirm("¿Seguro/a que se han completado todos los Exámenes de Laboratorio?");
    if (agree){
        window.location="index.php?acc=Cumplimiento_indicaciones_laboratorio&proced="+proced;
    }else{
        return false ;
    }
}

function cumplimiento_enf_all_gabinete(proced){
    var agree = confirm("¿Seguro/a que se han completado todos los Exámenes de Gabinete?");
    if (agree){
        window.location="index.php?acc=Cumplimiento_indicaciones_gabinete&proced="+proced;
    }else{
        return false ;
    }
}