function borrar_paquete_preestablecido(contador, id){
    var agree = confirm("Seguro desea borrar el Paquete de Cirugía Preestablecido Id. # " + contador +"?");
    if (agree){
        window.location="index.php?acc=delete_paquete_cirugia_pre&id="+id;
    }else{
        return false ;
    }
}