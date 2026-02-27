function imprimir_pdf(){
    //desaparece el boton
    document.getElementById("btnImprimir").style.display='none'
    //se imprime la pagina
    window.print()
    //reaparece el boton
    document.getElementById("btnImprimir").style.display='inline'
}