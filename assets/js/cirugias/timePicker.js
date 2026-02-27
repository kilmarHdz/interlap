if ($("#desde, #hasta").length > 0) {
  $("#desde, #hasta").timePicker({step: 30});
  var oldTime = $.timePicker("#desde").getTime();
  $("#desde").change(function() {
    if ($("#hasta").val()) {
      var duration = ($.timePicker("#hasta").getTime() - oldTime);
      var time = $.timePicker("#desde").getTime();
      $.timePicker("#hasta").setTime(new Date(new Date(time.getTime() + duration)));
      oldTime = time;
    }
  });
  $("#hasta").change(function() {
    if($.timePicker("#desde").getTime() > $.timePicker(this).getTime()) {
      $(this).addClass("error");
    }
    else {
      $(this).removeClass("error");
    }
  });
}

if ($("#desde1, #hasta1").length > 0) {
  $("#desde1, #hasta1").timePicker({ step: 15 });
  var oldTime1 = $.timePicker("#desde1").getTime();
  $("#desde1").change(function () {
    if ($("#hasta1").val()) {
      var duration = ($.timePicker("#hasta1").getTime() - oldTime1);
      var time = $.timePicker("#desde1").getTime();
      $.timePicker("#hasta1").setTime(new Date(new Date(time.getTime() + duration)));
      oldTime1 = time;
    }
  });
  $("#hasta1").change(function () {
    if ($.timePicker("#desde1").getTime() > $.timePicker(this).getTime()) {
      $(this).addClass("error");
    }
    else {
      $(this).removeClass("error");
    }
  });
}