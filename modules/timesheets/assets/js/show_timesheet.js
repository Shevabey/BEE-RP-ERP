(function () {
  "use strict";
  var match = window.location.pathname.match(/show_timesheet\/(\d+)/);
  var timesheetId = match ? match[1] : null;

  console.log(timesheetId);
  initDataTable(
    ".table-timesheet-detail",
    admin_url + "timesheets/timesheet_detail_table/" + timesheetId,
    false,
    false,
    [],
    [0, "ascd"]
  );
})(jQuery);
$(document).ready(function() {
  var table = $(".table-timesheet-detail").DataTable();
  table.page.len(-1).draw(); 
  table.settings()[0].oFeatures.bPaginate = false;
});
