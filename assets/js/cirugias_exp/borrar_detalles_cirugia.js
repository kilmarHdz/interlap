function borrar_detalles_cirugia_exp(id,id2){
    var agree = confirm("Seguro desea borrar estos Detalles de Cirugía?");
    if (agree){
        window.location="index.php?acc=delete_detalles_cirugia_exp&id="+id+"&idcir="+id2;
    }else{
        return false ;
    }
}