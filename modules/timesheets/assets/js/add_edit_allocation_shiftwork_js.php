<script>
  (function() {
    var hot;
    var list_type = <?php echo json_encode($shift_type); ?>;
    var setHeader = <?php echo json_encode($head_data); ?>;
    var dataObject = <?php echo json_encode($data_object); ?>;
    console.log(dataObject);

    var staff = $('select[name="staff[]"]').val();
    var columns = [];
    "use strict";
    if (staff != '') {
      columns = [{
          data: 'staffid',
          width: 125,
          type: 'text',
        },
        {
          data: 'staff',
          width: 125,
          type: 'text',
          readOnly: true,
        }
      ];
      $.each(setHeader, function(index, value) {
        if (index >= 2) {
          columns.push({
            data: value,
            renderer: customDropdownRenderer,
            editor: "chosen",
            width: 125,
            chosenOptions: {
              data: list_type
            }
          });
        }
      });
    } else {
      $.each(setHeader, function(index, value) {
        columns.push({
          data: value,
          renderer: customDropdownRenderer,
          editor: "chosen",
          width: 125,
          chosenOptions: {
            data: list_type
          }
        });
      });
    }

    var hotElement = document.querySelector('#example');
    var hotElementContainer = hotElement.parentNode;
    var hotSettings = {
      data: dataObject,
      columns: columns,
      contextMenu: true,
      manualRowMove: true,
      manualColumnMove: true,
      stretchH: 'all',
      autoWrapRow: true,
      rowHeights: 30,
      defaultRowHeight: 100,
      headerTooltips: true,
      maxRows: 200,
      minHeight: '100%',
      maxHeight: '500px',

      width: '100%',
      height: 500,

      rowHeaders: false,

      autoColumnSize: {
        samplingRatio: 23
      },

      filters: true,
      manualRowResize: true,
      manualColumnResize: true,
      allowInsertRow: true,
      allowRemoveRow: true,
      columnHeaderHeight: 40,

      licenseKey: 'non-commercial-and-evaluation',
      stretchH: 'all',
      width: '100%',
      autoWrapRow: true,
      rowHeights: 40,
      columnHeaderHeight: 40,
      minRows: 1,
      rowHeaders: true,
      colHeaders: setHeader,
      columnSorting: {
        indicator: true
      },
      autoColumnSize: {
        samplingRatio: 23
      },
      dropdownMenu: false,
      mergeCells: true,
      contextMenu: true,
      manualRowMove: true,
      manualColumnMove: true,
      multiColumnSorting: {
        indicator: true
      },

      filters: true,
      manualRowResize: true,
      manualColumnResize: true
    };
    hot = new Handsontable(hotElement, hotSettings);
    if (staff != '') {
      hot.updateSettings({
        hiddenColumns: {
          columns: [0],
          indicators: true
        }
      })
    }

    appValidateForm($('#shift_f-form'), {
      department: 'required',
    });

    $('select[name="department"]').change(function() {
      var department = $(this).val();
      var roleSelect = $('select[name="role"]');
      var selectedRole = roleSelect.val();
      var staffSelect = $('select[name="staff[]"]');
      var selectedstaff = staffSelect.val();

      staffSelect.empty();
      staffSelect.append('<option value="" disabled selected>All</option>');
      staffSelect.selectpicker('refresh');

      $.post(admin_url + 'timesheets/get_role_by_department', {
          department: department
        },
        function(response) {
          response = JSON.parse(response);
          console.log(response);

          roleSelect.empty();
          roleSelect.append('<option value="" disabled selected>All</option>');

          response.forEach(function(role) {
            var isSelected = (role.roleid == selectedRole) ? 'selected' : '';
            roleSelect.append('<option value="' + role.roleid + '" ' + isSelected + '>' + role.name + '</option>');
          });

          roleSelect.selectpicker('refresh');
        }
      );
    });

    $('select[name="role"]').change(function() {
      var role = $(this).val();
      var staffSelect = $('select[name="staff[]"]');
      var selectedstaff = staffSelect.val() || [];

      $.post(admin_url + 'timesheets/get_staff_by_role', {
        role: role
      }, function(response) {
        response = JSON.parse(response);
        console.log(response);

        staffSelect.empty();
        staffSelect.append('<option value="" disabled>All</option>');

        response.forEach(function(staff) {
          var isSelected = selectedstaff.includes(staff.staffid) ? 'selected' : '';
          staffSelect.append('<option value="' + staff.staffid + '" ' + isSelected + '>' + staff.firstname + ' ' + staff.lastname + '</option>');
        });

        staffSelect.selectpicker('refresh');
      });
    });

    $('input[name="from_date"], input[name="to_date"]').change(function() {
      var from_date = $('input[name="from_date"]').val();
      var to_date = $('input[name="to_date"]').val();

      if (from_date && to_date) {
        var fromParts = from_date.split('-');
        var toParts = to_date.split('-');

        var fromDay = parseInt(fromParts[0], 10);
        var fromMonth = parseInt(fromParts[1], 10);
        var fromYear = parseInt(fromParts[2], 10);

        var toDay = parseInt(toParts[0], 10);
        var toMonth = parseInt(toParts[1], 10);
        var toYear = parseInt(toParts[2], 10);

        var fromDateObj = new Date(fromYear, fromMonth - 1, fromDay);
        var toDateObj = new Date(toYear, toMonth - 1, toDay);

        console.log("From:", fromYear, fromMonth, fromDay);
        console.log("To:", toYear, toMonth, toDay);

        // ensure the month and year are the same
        if (fromMonth !== toMonth || fromYear !== toYear) {
          alert('Bulan dan tahun harus sama!');
          var lastDay = new Date(fromYear, fromMonth, 0).getDate();
          var newToDate = ('0' + lastDay).slice(-2) + '-' + ('0' + fromMonth).slice(-2) + '-' + fromYear;
          $('input[name="to_date"]').val(newToDate);
          return;
        }

        // ensure to_date is not smaller than from_date
        if (toDateObj < fromDateObj) {
          alert('To Date tidak boleh lebih kecil dari From Date!');
          $('input[name="to_date"]').val('');
          return;
        }

        // ensure from_date and to_date are not the same
        if (fromDateObj.getTime() === toDateObj.getTime()) {
          alert('From Date dan To Date tidak boleh sama!');
          $('input[name="to_date"]').val('');
          return;
        }
      }
    });

    $('input[name="type_shiftwork"], select[name="department"], select[name="role"], select[name="staff[]"], input[name="from_date"], input[name="to_date"]').change(function() {
      var val = $('input[name="type_shiftwork"]:checked').val();
      var department = $('select[name="department"]').val();
      var role = $('select[name="role"]').val();
      var staff = $('select[name="staff[]"]').val();
      var from_date = $('input[name="from_date"]').val();
      var to_date = $('input[name="to_date"]').val();

      var data = {};
      data.department = department;
      data.role = role;
      data.staff = staff;
      data.type_shiftwork = val;
      data.from_date = from_date;
      data.to_date = to_date;

      $.post(admin_url + 'timesheets/get_hanson_shiftwork', data).done(function(response) {
        response = JSON.parse(response);
        console.log(response.data_object);
        console.log(response.head_data);
        var staff = $('select[name="staff[]"]').val();
        if (staff != '') {
          var columns = [{
              data: 'staffid',
              width: 125,
              type: 'text',
            },
            {
              data: 'staff',
              width: 125,
              type: 'text',
              readOnly: true,
            }

          ];
          $.each(response.head_data, function(index, value) {
            if (index >= 2) {
              columns.push({
                data: value,
                renderer: customDropdownRenderer,
                editor: "chosen",
                width: 125,
                chosenOptions: {
                  data: list_type
                }
              });
            }
          });
          hot.updateSettings({
            data: response.data_object,
            columns: columns,
            colHeaders: response.head_data,
            hiddenColumns: {
              columns: [0],
              indicators: true
            }
          })
        } else {
          var columns = [];
          $.each(response.head_data, function(index, value) {
            columns.push({
              data: value,
              renderer: customDropdownRenderer,
              editor: "chosen",
              width: 125,
              chosenOptions: {
                data: list_type
              }
            });
          });

          hot.updateSettings({
            columns: columns,
            data: response.data_object,
            colHeaders: response.head_data,
            hiddenColumns: {}
          })
        }
      });
    });

    $('.save_detail_shift').on('click', function() {
      $('input[name="shifts_detail"]').val(hot.getData());
    });

  })(jQuery);

  function customDropdownRenderer(instance, td, row, col, prop, value, cellProperties) {
    "use strict";
    var selectedId;
    var optionsList = cellProperties.chosenOptions.data;

    if (typeof optionsList === "undefined" || typeof optionsList.length === "undefined" || !optionsList.length) {
      Handsontable.cellTypes.text.renderer(instance, td, row, col, prop, value, cellProperties);
      return td;
    }

    var values = (value + "").split("|");
    value = [];
    for (var index = 0; index < optionsList.length; index++) {
      if (values.indexOf(optionsList[index].id + "") > -1) {
        selectedId = optionsList[index].id;
        value.push(optionsList[index].label);
      }
    }
    value = value.join(", ");
    Handsontable.cellTypes.text.renderer(instance, td, row, col, prop, value, cellProperties);
    return td;
  }

  // restricted view Only
  document.addEventListener('DOMContentLoaded', function() {
    const pageWrapper = document.getElementById('wrapper');
    const isReadonly = pageWrapper.getAttribute('data-readonly') === 'true';

    if (isReadonly) {
        pageWrapper.querySelectorAll('input, textarea, button, select').forEach(function(element) {
            element.setAttribute('readonly', 'readonly');
            element.setAttribute('disabled', 'disabled');
        });
      }
  });

  // enable disabled form before submission when edit
  $('#shift_f-form').on('submit', function() {
    $('#department').prop('disabled', false);
});
</script>