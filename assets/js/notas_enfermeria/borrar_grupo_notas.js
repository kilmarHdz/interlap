function borrar_grupo_notas(numero,id){
    var agree = confirm("¿Seguro desea borrar el Grupo de Notas de Enfermería #" + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_grupo_notas&id="+id;
    }else{
        return false ;
    }
}