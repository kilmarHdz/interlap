function delete_user_system(login,id){
    var agree = confirm("Seguro desea borrar al Usuario: " + login +"?");
    if (agree){
        window.location="index.php?acc=delete_user_system&id="+id;
    }else{
        return false ;
    }
}