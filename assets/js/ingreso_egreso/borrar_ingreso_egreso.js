function borrar_ingreso_egreso(numero,id){
    var agree = confirm("Seguro desea borrar la hoja número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_ingreso_egreso&id="+id;
    }else{
        return false ;
    }
}