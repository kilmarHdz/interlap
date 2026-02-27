function docunsultsurgeries(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/consultar_cirugias/consultarCirugias.php";
        var cirujano = document.getElementById('cirujano_consulta_user').value;
        var desde = document.getElementById('datedesde').value;
        var hasta = document.getElementById('datehasta').value;

        var passData = "cirujano="+ cirujano + "&desde=" + desde + "&hasta=" + hasta + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('resultados').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('botonfiltro').disabled = false;
                    document.getElementById('botonfiltro').value = "BUSCAR";

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('botonfiltro').disabled = true;
                document.getElementById('botonfiltro').value = "BUSCANDO...";
                document.getElementById('resultados').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

function lookup_cirujano_consulta(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_cirujano_consulta').hide();
    } else {
        $.post("../../interlap/sistema/controllers/consultar_cirugias/obt_medico.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cirujano_consulta').show();
                $('#autoSuggestionsList_cirujano_consulta').html(data);
            }
        });
    }
} 

function fill_cirujano_consulta(thisValue) {
    $('#cirujano_consulta').val(thisValue);
    setTimeout("$('#suggestions_cirujano_consulta').hide();", 200);
}