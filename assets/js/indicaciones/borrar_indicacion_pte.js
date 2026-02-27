function borrar_indicacion_pte(id){
    var agree = confirm("¿Seguro desea borrar la indicación?");
    if (agree){
        window.location="index.php?acc=delete_indicacion&id="+id;
    }else{
        return false ;
    }
}