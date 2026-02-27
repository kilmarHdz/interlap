function borrar_cita(contador, id){
    var agree = confirm("¿Esta seguro que desea borrar la Cita N° " + contador +"?");
    if (agree){
        window.location="index.php?acc=delete_cita_paciente&event_id="+id;
    }else{
        return false ;
    }
}