function borrar_tecnico(login){
    var agree = confirm("PRECAUCIÓN: ¿Seguro desea borrar al técnico " + login +"?");
    if (agree){
       window.location="index.php?acc=DeleteTecnico&login="+login;
    }else{
       return false ;
    }
 }