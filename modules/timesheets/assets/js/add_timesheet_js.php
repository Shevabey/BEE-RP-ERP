<script>
    (function() {
        var hot;
        var list_type = <?php echo json_encode($shift_type); ?>;
        var dataObject = <?php echo json_encode($data_object); ?>;

        var period = $('input[name="period"]').val();

        if (!period) {
            period = new Date().getFullYear() + '-' + String(new Date().getMonth() + 1).padStart(2, '0');
            $('input[name="period"]').val(period);
        }

        var year = parseInt(period.split('-')[0], 10);
        var month = parseInt(period.split('-')[1], 10);

        var TotalRows = new Date(year, month, 0).getDate();

        console.log("Total Rows (Days in Month):", TotalRows);

        console.log(list_type);
        console.log(dataObject);
        class TimeEditor extends Handsontable.editors.TextEditor {
            createElements() {
                super.createElements();

                this.$input = document.createElement('input');
                this.$input.type = 'time';
                this.$input.style.width = '100%';
                this.$input.style.border = 'none';
                this.$input.style.background = 'transparent';

                this.TEXTAREA_PARENT.appendChild(this.$input);
            }

            setValue(value) {
                this.$input.value = value || '';
            }

            getValue() {
                return this.$input.value;
            }

            focus() {
                this.$input.focus();
            }
        }

        Handsontable.editors.registerEditor('timeEditor', TimeEditor);

        function dateValidator(value, callback, row, instance) {
            let periodValue = $('input[name="period"]').val();

            if (!value) {
                callback(true);
                return;
            }

            let inputDate = new Date(value);
            if (!isNaN(inputDate.getTime())) {
                let inputMonthYear = `${inputDate.getFullYear()}-${String(inputDate.getMonth() + 1).padStart(2, '0')}`;

                if (inputMonthYear !== periodValue) {
                    alert("Tanggal yang dimasukkan tidak sesuai dengan periode yang dipilih.");
                    callback(false);
                    return;
                }

                let data = instance.getData();
                let isDuplicate = data.some((rowData, index) => {
                    return index !== row && rowData[1] === value;
                });

                if (isDuplicate) {
                    alert("Tanggal sudah digunakan dalam entri lain.");
                    callback(false);
                } else {
                    callback(true);
                }
            } else {
                callback(false);
            }
        }

        var columns = [{
                data: "location",
                type: "text",
                width: 200,
            },
            {
                data: "date",
                type: "date",
                dateFormat: "YYYY-MM-DD",
                width: 120,
                validator: function(value, callback) {
                    let instance = this.instance;
                    let row = this.row;
                    if (row === 0) {
                        callback(true);
                        return;
                    }
                    dateValidator(value, callback, row, instance);
                }
            },
            {
                data: "shift_type",
                type: "text",
                width: 200,
                renderer: customDropdownRenderer,
                editor: "chosen",
                chosenOptions: {
                    data: list_type
                }
            },
            {
                data: "time_start",
                type: "text",
                width: 100,
                editor: "timeEditor",
                renderer: function(instance, td, row, col, prop, value, cellProperties) {
                    let shiftType = instance.getDataAtCell(row, 2);
                    let shift = list_type.find(item => item.id == shiftType);
                    if (shift) {
                        td.innerText = shift.st_time;
                        let originalValue = instance.getSourceDataAtCell(row, col) || "";
                        if (originalValue.slice(0, 5) !== shift.st_time) {
                            setTimeout(() => {
                                instance.setDataAtCell(row, col, shift.st_time);
                            }, 0);
                        }
                    } else {
                        td.innerText = "";
                        if (value) {
                            setTimeout(() => {
                                instance.setDataAtCell(row, col, "");
                            }, 0);
                        }
                    }
                }
            },
            {
                data: "time_end",
                type: "text",
                width: 100,
                editor: "timeEditor",
                renderer: function(instance, td, row, col, prop, value, cellProperties) {
                    let shiftType = instance.getDataAtCell(row, 2);
                    let shift = list_type.find(item => item.id == shiftType);
                    if (shift) {
                        td.innerText = shift.e_time;
                        let originalValue = instance.getSourceDataAtCell(row, col) || "";
                        if (originalValue.slice(0, 5) !== shift.e_time) {
                            setTimeout(() => {
                                instance.setDataAtCell(row, col, shift.e_time);
                            }, 0);
                        }
                    } else {
                        td.innerText = "";
                        if (value) {
                            setTimeout(() => {
                                instance.setDataAtCell(row, col, "");
                            }, 0);
                        }
                    }
                }
            },
            {
                data: "ot_start",
                type: "text",
                width: 100,
                editor: "timeEditor"
            },
            {
                data: "ot_end",
                type: "text",
                width: 100,
                editor: "timeEditor"
            },
            {
                data: "description",
                type: "text",
                width: 200
            }
        ];

        if (dataObject.length > 0) {
            columns.push({
                data: "id",
                type: "text",
                width: 0,
                readOnly: true
            });
        }


        var nestedHeaders = [
            [{
                label: "",
                colspan: 3
            }, {
                label: "Jam Kerja",
                colspan: 2
            }, {
                label: "Overtime",
                colspan: 2
            }],
            ["Lokasi", "Hari/Tanggal", "Shift", "Mulai", "Selesai", "Mulai", "Selesai", "Keterangan"]
        ];

        var hotElement = document.querySelector("#example");
        var hotElementContainer = hotElement.parentNode;
        var hotSettings = {
            data: dataObject,
            columns: columns,
            colHeaders: true,
            rowHeaders: true,
            filters: true,
            dropdownMenu: false,
            contextMenu: true,
            manualRowMove: true,
            manualColumnMove: true,
            manualRowResize: true,
            manualColumnResize: true,
            width: "100%",
            height: 1000,
            columnSorting: true,
            licenseKey: "non-commercial-and-evaluation",
            nestedHeaders: nestedHeaders,
            minRows: TotalRows,
            maxRows: TotalRows,
            afterChange: function(changes, source) {
                if (source === 'edit') {
                    changes.forEach(([row, prop, oldValue, newValue]) => {
                        if (row === 0 && prop === 'date' && newValue) {
                            let date = new Date(newValue);
                            if (!isNaN(date.getTime())) {
                                let year = date.getFullYear();
                                let month = String(date.getMonth() + 1).padStart(2, '0');
                                let period = year + '-' + month;

                                $('input[name="period"]').val(period);

                                let totalDays = new Date(year, month, 0).getDate();

                                TotalRows = totalDays;
                                console.log("Updated Total Rows:", TotalRows);

                                hot.updateSettings({
                                    minRows: TotalRows,
                                    maxRows: TotalRows
                                });
                            }
                        }
                    });
                }
            },
        };

        hot = new Handsontable(hotElement, hotSettings);

        if (dataObject.length > 0) {
            hot.updateSettings({
                hiddenColumns: {
                    columns: [8],
                    // indicators: true
                }
            });
        }

        $('.save_detail_timesheet').on('click', function(event) {
            event.preventDefault();

            let $btn = $(this);
            $btn.text('Checking...');

            let data = hot.getData();

            let isEmpty = data.every(row => row.every(cell => cell === null || cell === '')); 

            if (isEmpty) {
                alert("Data tidak boleh kosong, silakan lengkapi terlebih dahulu data anda.");
                $btn.text('Save');
                return;
            }

            hot.validateCells((valid) => {
                if (valid) {
                    $btn.text('Submitting...');
                    $('input[name="timesheets_detail"]').val(hot.getData());
                    $btn.prop('disabled', true);

                    $('#timesheet_f-form').submit();
                } else {
                    alert("Terdapat data yang tidak valid. Periksa kembali sebelum mengirim.");
                    $btn.text('Save');
                }
            });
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
</script>