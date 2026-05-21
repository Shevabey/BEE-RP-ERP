<link href="https://unpkg.com/tabulator-tables@5.0.7/dist/css/tabulator.min.css" rel="stylesheet">
<script type="text/javascript" src="https://unpkg.com/tabulator-tables@5.0.7/dist/js/tabulator.min.js"></script>
<script>
    (function() {
        "use strict";

        var setHeader = <?php echo html_entity_decode($day_by_month); ?>;
        var setColumn = <?php echo json_encode($list_data); ?>;
        var dataObject = <?php echo $data_object; ?>;


        if (typeof dataObject === 'string') {
            try {
                dataObject = JSON.parse(dataObject);
                console.log("Parsed Data Object ==>", dataObject);
            } catch (e) {
                console.error("Error parsing JSON string:", e);
            }
        }

        if (!Array.isArray(dataObject)) {
            console.error("dataObject is not an array! It is a:", typeof dataObject);

            if (typeof dataObject === 'object') {
                dataObject = Object.values(dataObject);
            }
        }

        console.log("Updated Data Object (after conversion) ==>", dataObject);

        var columns = [{
                title: "No",
                field: "rowNumber",
                width: 50,
                formatter: "rownum",
                align: "center"
            },
            {
                title: "Staff Name",
                field: "firstname",
                width: 150
            },
        ];

        setHeader.forEach(function(day) {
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
            var shiftFromDate = new Date(item.work_shift_from_date);
            var shiftToDate = new Date(item.work_shift_to_date);
            var shiftDetails = item.shift_details;

            // Normalize the dates to ignore time
            shiftFromDate.setHours(0, 0, 0, 0); // Set to start of the day (midnight)
            shiftToDate.setHours(0, 0, 0, 0); // Set to start of the day (midnight)

            // Loop through all the dates between shift_from_date and shift_to_date
            var currentDate = new Date(shiftFromDate);

            while (currentDate <= shiftToDate) {
                // Get the day of the month with two digits (e.g., "03" instead of "3")
                var dayOfMonth = currentDate.getDate().toString().padStart(2, '0'); // Ensure 2 digits (e.g., "03")

                // Create a string for the current day (e.g., "Mon 03")
                var formattedDay = currentDate.toLocaleDateString('en-US', {
                    weekday: 'short'
                }) + " " + dayOfMonth;

                // Convert formattedDay to a valid field name (e.g., "mon_03")
                var dayField = formattedDay.replace(/\s+/g, '_').toLowerCase();

                // Assign shiftDetails for the current day
                item[dayField] = shiftDetails;

                // Move to the next day
                currentDate.setDate(currentDate.getDate() + 1);
            }
        });


        window.table = new Tabulator("#example", {
            data: dataObject,
            layout: "fitColumns",
            pagination: "remote",
            paginationSize: 25,
            paginationSizeSelector: [10, 25, 50, 100],
            columns: columns,
            placeholder: "No Data Available",
            rowClick: function(e, row) {
                var data = row.getData();
                show_detail_timesheets(data);
            },
            paginationDataSent: function(pageNumber, pageSize) {
                loadPage(pageNumber, pageSize);
            }
        });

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
        $.post(admin_url + 'timesheets/filter_shiftwork', {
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

            shiftFromDate.setHours(0, 0, 0, 0);
            shiftToDate.setHours(0, 0, 0, 0);

            var currentDate = new Date(shiftFromDate);

            while (currentDate <= shiftToDate) {
                var dayOfMonth = currentDate.getDate().toString().padStart(2, '0');
                var formattedDay = currentDate.toLocaleDateString('en-US', {
                    weekday: 'short'
                }) + " " + dayOfMonth;
                var dayField = formattedDay.replace(/\s+/g, '_').toLowerCase();

                item[dayField] = shiftDetails;

                // Move to the next day
                currentDate.setDate(currentDate.getDate() + 1);
            }

            item.shift_details = shiftDetails; // Optionally, reassign shift_details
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
                // $("#example").html("<div class='no-data-message'>No Data Available</div>");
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