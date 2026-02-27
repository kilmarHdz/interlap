function lookup_importar_pte_privado(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_importar_pte').hide();
    } else {
        $.post("../../interlap/sistema/controllers/importar_pte_privado/obt_pte_privado.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_importar_pte_privado').show();
                $('#autoSuggestionsList_importar_pte_privado').html(data);
            }
        });
    }
} 

function fill_importar_pte_privado(thisValue) {
    $('#inputString_importar_pte_privado').val(thisValue);
    setTimeout("$('#suggestions_importar_pte_privado').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------------

function show_pte_privado(id){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/importar_pte_privado/show_pte_privado.php";

        var passData = "id="+ id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('nompac').innerHTML = id;
                    document.getElementById('infopaciente').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('inputString_importar_pte_privado').value = "";

                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('infopaciente').innerHTML = "<img src='loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}