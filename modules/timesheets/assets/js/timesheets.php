<link href="https://unpkg.com/tabulator-tables@5.0.7/dist/css/tabulator.min.css" rel="stylesheet">
<script type="text/javascript" src="https://unpkg.com/tabulator-tables@5.0.7/dist/js/tabulator.min.js"></script>

<script>
  (function() {
    "use strict";

    var pageSize = 25;
    var currentPage = 1;

    var dataObject = <?php echo $attendance_data; ?>;
    var dataHeader = <?php echo json_encode($day_by_month_tk); ?>;

    // console.log("Data Object", dataObject);
    // console.log("Data Header", dataHeader);

    // Ensure dataHeader is an array
    if (typeof dataHeader === 'string') {
      try {
        dataHeader = JSON.parse(dataHeader);
        // console.log("Parsed Data Header ==>", dataHeader);
      } catch (e) {
        // console.error("Error parsing dataHeader:", e);
      }
    }

    // Ensure dataObject is an array
    if (typeof dataObject === 'string') {
      try {
        dataObject = JSON.parse(dataObject);
        // console.log("Parsed Data Object ==>", dataObject);
      } catch (e) {
        // console.error("Error parsing dataObject:", e);
      }
    }

    if (!Array.isArray(dataObject)) {
      // console.error("dataObject is not an array! It is a:", typeof dataObject);
      if (typeof dataObject === 'object') {
        // dataObject = Object.values(dataObject);
      }
    }

    // Define columns dynamically based on dataHeader (Days of the month)
    var columns = [{
      title: "No",
      field: "rowNumber",
      width: 50,
      formatter: "rownum",
      align: "center"
    }, {
      title: "Staff Name",
      field: "firstname",
      width: 150
    }];

    // Dynamically create columns for each day
    dataHeader.forEach(function(day) {
      if (day !== "ID" && day !== "Staff" && day !== "staffid") {
        columns.push({
          title: day,
          field: day.replace(/\s+/g, '_').toLowerCase(),
          sorter: "string",
          width: 150
        });
      }
    });

    dataObject.forEach(function(item) {
    var dateWork = new Date(item.date_work);
    var attendanceType = item.attendance_type;
    var formattedDay = dateWork.toLocaleDateString('en-US', { weekday: 'short' }) + " " + dateWork.getDate();
    var dayField = formattedDay.replace(/\s+/g, '_').toLowerCase();

    item[dayField] = attendanceType;
});


    // Initialize Tabulator
    var table = new Tabulator("#example", {
      data: dataObject,
      layout: "fitColumns",
      pagination: "remote",
      paginationSize: 25,
      paginationSizeSelector: [10, 25, 50, 100],
      columns: columns,
      placeholder:"No Data Available",
      rowClick: function(e, row) {
        var data = row.getData();
        show_detail_timesheets(data);
      },

      paginationDataSent: function(pageNumber, pageSize) {
        loadPage(pageNumber, pageSize);
      }
    });

    function updatePagination(totalRecords) {
      var totalPages = Math.ceil(totalRecords / pageSize);
      var paginationButtons = '';
      for (var i = 1; i <= totalPages; i++) {
        paginationButtons += `<a href="#" class="page-button" data-page="${i}">${i}</a>`;
      }
      $('#pagination-buttons').html(paginationButtons); // Inject pagination buttons
    }

    $(document).ready(function() {
  // Set default empty value when page loads
  $('#job_position_timesheets').val("");  // Reset the value to empty
  $('#job_position_timesheets').selectpicker('refresh'); // Refresh selectpicker to update UI

  // Optionally disable the filter button until a valid selection is made
  $('.timesheets_filter').prop('disabled', true);

  // Reset the job position dropdown when changing the department
  $('#department_timesheets').change(function() {
    $('#job_position_timesheets').val("");  // Reset job position to empty
    $('#job_position_timesheets').selectpicker('refresh');
  });

  // Enable the filter button when all necessary fields are selected
  $('#job_position_timesheets').change(function() {
    var roleId = $(this).val();
    if (roleId) {
      $('.timesheets_filter').prop('disabled', false);
    }
  });
});

    // Handle filter button click
    $(document).ready(function() {
      // Ensure the event handler is only bound once
      $('.timesheets_filter').off('click').on('click', function() {
        var data = {};
        data.month = $("#month_timesheets").val();
        data.staff = $('#staff_timesheets').val(); // Get selected staff (can be multiple)
        data.department = $('#department_timesheets').val();
        data.job_position = $('#job_position_timesheets').val();

        // Log the data to check if it's correct
        console.log("Sending filter data:", data);

        // Make the AJAX request
        $.post(admin_url + 'timesheets/reload_timesheets_byfilter', data).done(function(response) {
          response = JSON.parse(response); // Ensure proper parsing

          console.log("data response ==>", response);

          // Update the table with the new data
          table.setData(response.arr);

          // Update the pagination
          updatePagination(response.total_records);

          // Update the month field value in case it's returned with the response
          $('input[name="month"]').val(response.month);
        });
      });
    });

    $("#prev-page").on('click', function(e) {
      e.preventDefault();
      if (currentPage > 1) {
        loadPage(currentPage - 1);
      }
    });

    $("#next-page").on('click', function(e) {
      e.preventDefault();
      loadPage(currentPage + 1);
    });

    function loadPage(page, pageSize) {
      var offset = (page - 1) * pageSize;

      var data = {
        limit: pageSize,
        offset: offset,
        month: $("#month_timesheets").val(),
        staff: $("#staff_timesheets").val(),
        department: $('#department_timesheets').val(),
        job_position: $('#job_position_timesheets').val()
      };

      console.log("Sending filter data:", data);
    }

    // Initial page load
    loadPage(1, 10);

  })(jQuery);


  $('.timesheets_filter').click(function() {
    var departmentId = $('#department_timesheets').val();
    var roleId = $('#job_position_timesheets').val();
    var staffIds = $('#staff_timesheets').val(); // This will be an array if multiple are selected
    var staffFirstnames = [];

    // Loop through all selected staff to get their firstnames
    $('#staff_timesheets option:selected').each(function() {
      staffFirstnames.push($(this).data('firstname'));
    });

    if (typeof staffIds === 'string') {
      staffIds = [staffIds]; // Convert string to array if only one ID is selected
    }

    // Send the filter data
    filterTabulatorData(departmentId, roleId, staffIds, staffFirstnames);
  });

  function checkStaffSelection() {
    let selectedValue = $('#staff_timesheets').val();
    $('.timesheets_filter').prop('disabled', !selectedValue);
  }

  $('.timesheets_filter').prop('disabled', true);

  $('#staff_timesheets').on('change', checkStaffSelection);

  function filterTabulatorData(departmentId, roleId, staffIds, staffFirstnames) {
    $.post(admin_url + 'timesheets/reload_timesheets_byfilter', {
      department_id: departmentId,
      role_id: roleId,
      staff_id: staffIds,
      firstnames: staffFirstnames
    }, function(response) {
      console.log("Filtered Data Response:", response); // Log response
      response = JSON.parse(response);

      // Filter data by staff_ids before updating the table
      var filteredData = filterDataByStaff(response, staffIds); // Call a filtering function
      updateTabulatorTable(filteredData);
    }).fail(function(xhr, status, error) {
      console.error("Error with filtering:", error);
    });
  }


  function filterDataByStaff(data, staffIds) {

    var filteredData = data.filter(function(item) {
      return staffIds.includes(item.work_staff.toString());
    });

    return filteredData;
  }


  function addShiftDetailsToDays(filteredData) {
    filteredData.forEach(function(item) {
      var shiftFromDate = new Date(item.work_shift_from_date);
      var shiftToDate = new Date(item.work_shift_to_date);
      var shiftDetails = item.shift_details;


      setHeader.forEach(function(day) {
        var dayOfMonth = day.split(" ")[1];
        var currentDate = new Date(shiftFromDate.getFullYear(), shiftFromDate.getMonth(), dayOfMonth);

        if (currentDate >= shiftFromDate && currentDate <= shiftToDate) {
          var dayField = day.replace(/\s+/g, '_').toLowerCase();
          item[dayField] = shiftDetails;
        }
      });


      item.shift_details = shiftDetails;
    });

    return filteredData;
  }


  function processFilteredData(data, staffIds) {

    var filteredData = filterDataByStaff(data, staffIds);
    var processedData = addShiftDetailsToDays(filteredData);
    updateTabulatorTable(processedData);
  }

  function updateTabulatorTable(data) {
    if (data && data.length > 0) {
      if (window.table) {
        window.table.setData(data);
      } else {
        console.error("Table object is not defined.");
      }
    } else {
      console.warn("No data to update the table with.");
      if (window.table) {
        window.table.setData([]);
      }
    }
  }


  function firstRowRenderer(instance, td, row, col, prop, value, cellProperties) {
    "use strict";
    Handsontable.renderers.TextRenderer.apply(this, arguments);
    td.style.background = '#fff';
    td.style.color = data_color[row][cellProperties.prop];
  }

  $(document).ready(function() {
    $.post(admin_url + 'timesheets/get_departments', function(response) {
      response = JSON.parse(response);
      var departmentSelect = $('#department_timesheets');
      departmentSelect.empty();
      departmentSelect.append('<option value="" disabled selected>Select Department</option>');
      response.forEach(function(department) {
        departmentSelect.append('<option value="' + department.position_id + '">' + department.position_name + '</option>');
      });

      departmentSelect.selectpicker('refresh');
    });

    // Department filter change
    $('#department_timesheets').change(function() {
      var departmentId = $(this).val();
      var roleSelect = $('#job_position_timesheets');
      var staffSelect = $('#staff_timesheets');
      staffSelect.empty();
      // staffSelect.append('<option value="" disabled selected>All</option>');
      $('.timesheets_filter').prop('disabled', true);
      staffSelect.selectpicker('refresh');

      roleSelect.empty();
      roleSelect.append('<option value="" disabled selected>Select Role</option>');
      roleSelect.selectpicker('refresh');

      $.post(admin_url + 'timesheets/get_roles_by_departments_timesheets', {
        department_id: departmentId
      }, function(response) {
        response = JSON.parse(response);

        response.forEach(function(role) {
          roleSelect.append('<option value="' + role.roleid + '">' + role.name + '</option>');
        });
        roleSelect.selectpicker('refresh');
      });
    });


    $('#job_position_timesheets').change(function() {
      var roleId = $(this).val();
      var staffSelect = $('#staff_timesheets');
      var selectedStaff = staffSelect.val() || [];
      $('.timesheets_filter').prop('disabled', true);
      staffSelect.empty();
      // staffSelect.append('<option value="" selected>All</option>');
      staffSelect.selectpicker('refresh');
      $.post(admin_url + 'timesheets/get_staff_by_role_timesheets', {
        roleid: roleId
      }, function(response) {
        response = JSON.parse(response);
        response.forEach(function(staff) {
          var isSelected = selectedStaff.includes(staff.staffid) ? 'selected' : '';
          staffSelect.append('<option value="' + staff.staffid + '" ' + isSelected + '>' + staff.firstname + ' ' + staff.lastname + '</option>');
        });

        staffSelect.selectpicker('refresh');
      });
    });
  });
</script>