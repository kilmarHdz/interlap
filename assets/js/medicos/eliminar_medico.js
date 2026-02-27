function borrar_medico(login){
    var agree = confirm("PRECAUCIÓN: ¿Seguro desea borrar al médico " + login +"?");
    if (agree){
       window.location="index.php?acc=DeleteMedico&login="+login;
    }else{
       return false ;
    }
 }