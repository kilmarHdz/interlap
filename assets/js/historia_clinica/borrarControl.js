function borrarControl(id) {
    let agree = confirm("PRECAUCIÓN: ¿Seguro desea borrar la hoja de control?");
    if (agree){
        window.location="index.php?acc=deleteControl&id="+id;
     }else {
        return false ;
    }
}