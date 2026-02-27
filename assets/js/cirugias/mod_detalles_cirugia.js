function lookup_meds(inputString) {

    if(inputString.length == 0) {

        

        $('#suggestions1').hide();

    } else {

        $.post("controllers/cirugias/show_meds.php", {queryString: ""+inputString+""}, function(data){

            if(data.length >0) {

                $('#suggestions1').show();

                $('#autoSuggestionsList1').html(data);

            }

        });

    }

} 



function fill_meds(thisValue) {

    $('#inputString1').val(thisValue);

    setTimeout("$('#suggestions1').hide();", 200);

}



function lookup_insumos(inputStringg) {

    if(inputStringg.length == 0) {

        

        $('#suggestions2').hide();

    } else {

        $.post("controllers/cirugias/show_ins.php", {queryString: ""+inputStringg+""}, function(data){

            if(data.length >0) {

                $('#suggestions2').show();

                $('#autoSuggestionsList2').html(data);

            }

        });

    }

} 



function fill_insumos(thisValue) {

    $('#inputString2').val(thisValue);

    setTimeout("$('#suggestions2').hide();", 200);

}



function lookup_equipos(inputStringg) {

    if(inputStringg.length == 0) {

        

        $('#suggestions3').hide();

    } else {

        $.post("controllers/cirugias/show_equi.php", {queryString: ""+inputStringg+""}, function(data){

            if(data.length >0) {

                $('#suggestions3').show();

                $('#autoSuggestionsList3').html(data);

            }

        });

    }

} 



function fill_equipos(thisValue) {

    $('#inputString3').val(thisValue);

    setTimeout("$('#suggestions3').hide();", 200);

}



function lookup_servicios(inputStringg) {

    if(inputStringg.length == 0) {

        

        $('#suggestions4').hide();

    } else {

        $.post("controllers/cirugias/show_ser.php", {queryString: ""+inputStringg+""}, function(data){

            if(data.length >0) {

                $('#suggestions4').show();

                $('#autoSuggestionsList4').html(data);

            }

        });

    }

} 



function fill_servicios(thisValue) {

    $('#inputString4').val(thisValue);

    setTimeout("$('#suggestions4').hide();", 200);

}



function lookup_examenes(inputStringg) {

    if(inputStringg.length == 0) {

        

        $('#suggestions5').hide();

    } else {

        $.post("controllers/cirugias/show_exa.php", {queryString: ""+inputStringg+""}, function(data){

            if(data.length >0) {

                $('#suggestions5').show();

                $('#autoSuggestionsList5').html(data);

            }

        });

    }

} 



function fill_examenes(thisValue) {

    $('#inputString5').val(thisValue);

    setTimeout("$('#suggestions5').hide();", 200);

}



function lookup_alimentos(inputStringg) {

    if(inputStringg.length == 0) {

        

        $('#suggestions6').hide();

    } else {

        $.post("controllers/cirugias/show_ali.php", {queryString: ""+inputStringg+""}, function(data){

            if(data.length >0) {

                $('#suggestions6').show();

                $('#autoSuggestionsList6').html(data);

            }

        });

    }

} 



function fill_alimentos(thisValue) {

    $('#inputString6').val(thisValue);

    setTimeout("$('#suggestions6').hide();", 200);

}