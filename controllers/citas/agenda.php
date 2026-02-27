<?php
    session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

require_once(__DIR__ . "/../../models/conexion-latin1.php");





if (array_key_exists('medico', $_GET)) {

	$medico = trim($_GET['medico']);
} else {
	$medico = "";
	echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
}







if (array_key_exists('medico', $_GET)) {

	$medico = trim($_GET['medico']);
	if ($medico == "") {
		$nombremedico = "Agenda General";
	} else {
		$nombremedico = "Agenda $medico";
	}
} else {
	$nombremedico = "Agenda General";
	echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
}





?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<head>

	<meta http-equiv="Content-type" content="text/html; charset=utf-8">

	<title>Agenda - INTERLAP</title>

</head>

<script src="codebase/dhtmlxscheduler.js" type="text/javascript" charset="utf-8"></script>

<script src="sources/locale_es.js" type="text/javascript" charset="utf-8"></script>

<script src="codebase/ext/dhtmlxscheduler_minical.js" type="text/javascript" charset="utf-8"></script>

<script src='codebase/ext/dhtmlxscheduler_tooltip.js' type="text/javascript" charset="utf-8"></script>

<script src='codebase/ext/dhtmlxscheduler_pdf.js' type="text/javascript" charset="utf-8"></script>

<script src='codebase/ext/dhtmlxscheduler_readonly.js' type="text/javascript" charset="utf-8"></script>

<link rel="stylesheet" href="codebase/dhtmlxscheduler.css" type="text/css" media="screen" title="no title" charset="utf-8">

<link rel="stylesheet" href="codebase/ext/dhtmlxscheduler_ext.css" type="text/css" media="screen" title="no title" charset="utf-8">



<script type="text/javascript" language="javascript">
	function reFresh() {

		location.reload(true)

	}

	window.setInterval("reFresh()", 300000);
</script>



<style type="text/css" media="screen">
	html,
	body {

		margin: 0px;

		padding: 0px;

		height: 100%;

		overflow: hidden;

	}



	.norealizada {

		background-color: #d5f77f;

		color: #000000;

	}



	.norealizada div {

		background-color: #d5f77f;

		color: #000000;

	}



	.sirealizada {

		background-color: #91c6e5;

		color: #060738;

	}



	.sirealizada div {

		background-color: #91c6e5;

		color: #060738;

	}
</style>







<script type="text/javascript" charset="utf-8">
	function init() {



		scheduler.config.xml_date = "%Y-%m-%d %H:%i";

		scheduler.config.prevent_cache = true;

		scheduler.config.hour_date = "%h:%i %A";



		scheduler.config.lightbox.sections = [

			{
				name: "description",
				height: 130,
				map_to: "text",
				type: "textarea",
				focus: true
			},

			{
				name: "location",
				height: 43,
				type: "textarea",
				map_to: "details"
			},

			{
				name: "time",
				height: 72,
				type: "time",
				map_to: "auto"
			}

		]

		scheduler.config.first_hour = 6;

		scheduler.config.last_hour = 20;

		scheduler.locale.labels.section_location = "Detalles";



		scheduler.config.details_on_create = true;

		scheduler.config.details_on_dblclick = true;

		scheduler.config.limit_time_select = true;

		scheduler.config.update_render = "true";



		dhtmlXTooltip.config.timeout_to_display = 5;

		dhtmlXTooltip.config.delta_x = 10;

		dhtmlXTooltip.config.delta_y = -15;



		scheduler.templates.tooltip_text = function(start, end, event) {

			return "<b>Cita para:</b> " + event.text + "<br/><b>Detalles: </b>" + event.details + "<br/><b>Desde:</b> " + scheduler.templates.tooltip_date_format(start) + " Hrs.<br/><b>Hasta:</b> " + scheduler.templates.tooltip_date_format(end) + " Hrs.";

		}



		scheduler.templates.tooltip_date_format = scheduler.date.date_to_str("%h:%i %A");



		scheduler.init('scheduler_here', null, "week");

		scheduler.setLoadMode("month")

		scheduler.load("codebase/events.php?medico=" + "<?php echo $medico; ?>");



		var dp = new dataProcessor("codebase/events.php");

		dp.init(scheduler);



	}



	function show_minical() {

		if (scheduler.isCalendarVisible())

			scheduler.destroyCalendar();

		else

			scheduler.renderCalendar({

				position: "dhx_minical_icon",

				date: scheduler._date,

				navigation: true,

				handler: function(date, calendar) {

					scheduler.setCurrentView(date);

					scheduler.destroyCalendar()

				}

			});

	}



	scheduler.attachEvent("onBeforeDrag", function(id, drag) {

		if (scheduler._mode == "units" && drag == "move")

			return true;

		return false;

	})





	scheduler.templates.event_class = function(start, end, event) {

		switch (event.realizada) {

			case "n":
				return "norealizada";

			case "s":
				return "sirealizada";

		}

	}



	scheduler.attachEvent("onDblClick", function(event_id, tipo) {

		var ev = scheduler.getEvent(event_id);

		switch (ev.tipo) {

			case "Cirugia":
				return false;

			case "Cita":
				return true;

			case "":
				return true;

		}

	});



	scheduler.attachEvent("onClick", function(event_id, tipo) {

		var ev = scheduler.getEvent(event_id);

		switch (ev.tipo) {

			case "Cirugia":
				return false;

			case "Cita":
				return true;

			case "":
				return true;

		}

	});
</script>



<body onload="init();">

	<div id="scheduler_here" class="dhx_cal_container" style='width:100%; height:100%;'>

		<div class="dhx_cal_navline">

			<div class="dhx_cal_prev_button">&nbsp;</div>

			<div class="dhx_cal_next_button">&nbsp;</div><span style="left:450px; width:350px; position:absolute; top:2px; color:#990000;font-size:15px;font-weight:bold;"><?php echo $nombremedico; ?></span><input type="button" name="save" value="Imprimir esta vista"

				onclick="scheduler.toPDF('codebase/scheduler-pdf-php/generate.php','custom')"

				style="right:300px; width:120px; position:absolute; top:1px;">

			<div class="dhx_cal_today_button"></div>

			<div class="dhx_cal_date"></div>

			<div class="dhx_minical_icon" id="dhx_minical_icon" onclick="show_minical()">&nbsp;</div>



			<div class="dhx_cal_tab" name="day_tab" style="right:204px;"></div>

			<div class="dhx_cal_tab" name="week_tab" style="right:140px;"></div>

			<div class="dhx_cal_tab" name="month_tab" style="right:76px;"></div>

		</div>

		<div class="dhx_cal_header">

		</div>

		<div class="dhx_cal_data">

		</div>

	</div>



</body>