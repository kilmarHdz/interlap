function borrar_grupo_indicaciones_con(contador, id){
    var agree = confirm("¿Seguro desea borrar el grupo de indicaciones N°"+contador+"?");
    if (agree){
        window.location="index.php?acc=delete_grupo_indicaciones_auto&id="+id;
    }else{
        return false ;
    }
}