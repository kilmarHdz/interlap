function borrar_indicacion_conjunta(id){
    var agree = confirm("¿Seguro desea borrar la indicación?");
    if (agree){
        window.location="index.php?acc=delete_indicacion_conjunta&id="+id;
    }else{
        return false ;
    }
}