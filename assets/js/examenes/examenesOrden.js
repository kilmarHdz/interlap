function cancelacion(pid) {
    var agree = confirm("Seguro desea cancelar esta Orden de Laboratorio? Se perderán todos los datos");
    if (agree) {
        window.location = "../../index.php?acc=vFormAddExamenes&pid=" + pid;
    } else {
        return false;
    }
} 