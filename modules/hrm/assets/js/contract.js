$(function () {
    appValidateForm($('.staff-form'), {

        name_contract: 'required',
        staff: 'required',
        'start_valid[]': 'required',
        'start_valid[0]': 'required',
        'end_valid[]': 'required',
        'end_valid[0]': 'required',
    });
});
window.addEventListener('load', function () {
    "use strict";
    appValidateForm($('#contract-form'), {
        contract_form: 'required'
    }, manage_contract_type);
    $('#form').on('hidden.bs.modal', function (event) {
        $('#additional').html('');
        $('#form input[name="contract_form"]').val('');
        $('.add-title').removeClass('hide');
    });
});

function manage_contract_type(form) {
    "use strict";
    var data = $(form).serialize();
    var url = form.action;
    $.post(url, data).done(function (response) {
        response = JSON.parse(response);
        if (response.success == true) {
            alert_float('success', response.message);
            if ($('body').hasClass('contract') && typeof (response.id) != 'undefined') {
                var ctype = $('#contract_forms');
                ctype.find('option:first').after('<option value="' + response.id + '">' + response.name + '</option>');
                ctype.selectpicker('val', response.id);
                ctype.selectpicker('refresh');
            }
        }
        $('#form').modal('hide')
    });
    return false;
}
function new_form() {
    "use strict";
    $('#form').modal('show');
}


// var addMoreVendorsInputKey = $('#id_wages_allowances .contract-expense-al').children().length;
// addMoreVendorsInputKey = addMoreVendorsInputKey + 1;

// $("body").on('click', '.new_contract_expense', function () {
//     "use strict";
//     //get position row
//     var idrow = $(this).parents('.contract-expense-al').find('.get_id_row').attr("value");

//     if ($(this).hasClass('disabled')) { return false; }

//     var newattachment = $(this).parents('.contract-expense-al').find('#contract-expense').eq(0).clone().appendTo($(this).parents('.contract-expense-al'));

//     newattachment.find('button[type="button"]').remove();
//     newattachment.find('select').selectpicker('refresh');

//     newattachment.find('input[id="contract_expense[' + idrow + '][1]"]').attr('name', 'contract_expense[' + idrow + '][' + addMoreVendorsInputKey + ']').val('');
//     newattachment.find('input[id="contract_expense[' + idrow + '][1]"]').attr('id', 'contract_expense[' + idrow + '][' + addMoreVendorsInputKey + ']').val('');

//     newattachment.find('label[for="salary_form[' + idrow + '][1]"]').remove();
//     newattachment.find('label[for="contract_expense[' + idrow + '][1]"]').remove();
//     newattachment.find('div[name="button_add"]').removeAttr("style");

//     newattachment.find('select[name="salary_form[' + idrow + '][1]"]').attr('name', 'salary_form[' + idrow + '][' + addMoreVendorsInputKey + ']');
//     newattachment.find('select[id="salary_form[' + idrow + '][1]"]').attr('id', 'salary_form[' + idrow + '][' + addMoreVendorsInputKey + ']').selectpicker('refresh');

//     newattachment.find('button[name="add"] i').removeClass('fa-plus').addClass('fa-minus');
//     newattachment.find('button[name="add"]').removeClass('new_contract_expense').addClass('remove_contract_expense').removeClass('btn-success').addClass('btn-danger');

//     newattachment.find('select').selectpicker('val', '');
//     addMoreVendorsInputKey++;

// });

// $("body").on('click', '.remove_contract_expense', function () {
//     "use strict";
//     $(this).parents('#contract-expense').remove();
// });

// var InputKeyallowance = $('#id_wages_allowances .contract-allowance-type').children().length;
// InputKeyallowance = InputKeyallowance + 1;

// $("body").on('click', '.new_contract_allowance_type', function () {
//     "use strict";
//     if ($(this).hasClass('disabled')) { return false; }

//     var idrow_allowance = $(this).parents('.contract-allowance-type').find('.get_id_row_allowance').attr("value");


//     var newattachment = $(this).parents('.contract-allowance-type').find('#contract-allowancetype').eq(0).clone().appendTo($(this).parents('.contract-allowance-type'));
//     newattachment.find('button[type="button"]').remove();
//     newattachment.find('select').selectpicker('refresh');

//     newattachment.find('input[id="allowance_expense[' + idrow_allowance + '][1]"]').attr('name', 'allowance_expense[' + idrow_allowance + '][' + InputKeyallowance + ']').val('');
//     newattachment.find('input[id="allowance_expense[' + idrow_allowance + '][1]"]').attr('id', 'allowance_expense[' + idrow_allowance + '][' + InputKeyallowance + ']').val('');

//     newattachment.find('label[for="allowance_type[' + idrow_allowance + '][1]"]').remove();
//     newattachment.find('label[for="allowance_expense[' + idrow_allowance + '][1]"]').remove();
//     newattachment.find('div[name="button_allowance_type"]').removeAttr("style");

//     newattachment.find('select[name="allowance_type[' + idrow_allowance + '][1]"]').attr('name', 'allowance_type[' + idrow_allowance + '][' + InputKeyallowance + ']');
//     newattachment.find('select[id="allowance_type[' + idrow_allowance + '][1]"]').attr('id', 'allowance_type[' + idrow_allowance + '][' + InputKeyallowance + ']').selectpicker('refresh');

//     newattachment.find('button[name="add"] i').removeClass('fa-plus').addClass('fa-minus');
//     newattachment.find('button[name="add"]').removeClass('new_contract_allowance_type').addClass('remove_contract_allowance_type').removeClass('btn-success').addClass('btn-danger');

//     newattachment.find('select').selectpicker('val', '');

//     InputKeyallowance++;

// });

// $("body").on('click', '.remove_contract_allowance_type', function () {
//     "use strict";
//     $(this).parents('#contract-allowancetype').remove();
// });


// //add addMore totall
// var Input_totall = $('#tab_wages_allowances .class-wages-allowances').children().length;
// Input_totall = Input_totall + 1;
// var addMore = 1;

// $("body").on('click', '.new_wages_allowances', function () {
//     "use strict";
//     if ($(this).hasClass('disabled')) { return false; }


//     var newattachment = $('.class-wages-allowances').find('#id_wages_allowances').eq(0).clone().appendTo('.class-wages-allowances');

//     for (var i = 0; i <= newattachment.find('#contract-expense').length; i++) {
//         if (i > 0) {
//             newattachment.find('#contract-expense').eq(i).remove();
//         }
//         newattachment.find('#contract-expense').eq(1).remove();
//     }
//     for (var i = 0; i <= newattachment.find('#contract-allowancetype').length; i++) {
//         if (i > 0) {
//             newattachment.find('#contract-allowancetype').eq(i).remove();
//         }
//         newattachment.find('#contract-allowancetype').eq(1).remove();
//     }


//     newattachment.find('button[type="button"]').remove();
//     newattachment.find('select').selectpicker('refresh');
//     // start expense
//     newattachment.find('input[id="contract_expense[1][1]"]').attr('name', 'contract_expense[' + Input_totall + '][' + addMore + ']').val('');
//     newattachment.find('input[id="contract_expense[1][1]"]').attr('id', 'contract_expense[' + Input_totall + '][' + addMore + ']').val('');
//     newattachment.find('label[for="salary_form[1][1]"]').attr('value', Input_totall);
//     newattachment.find('input[id="contract_expense[1][1]"]').attr('value', '');

//     newattachment.find('label[for="salary_form[1][1]"]').attr('for', 'salary_form[' + Input_totall + '][' + addMore + ']');
//     newattachment.find('label[for="contract_expense[1][1]"]').attr('for', 'contract_expense[' + Input_totall + '][' + addMore + ']');


//     newattachment.find('select[name="salary_form[1][1]"]').attr('name', 'salary_form[' + Input_totall + '][' + addMore + ']');
//     newattachment.find('select[id="salary_form[1][1]"]').attr('id', 'salary_form[' + Input_totall + '][' + addMore + ']').selectpicker('refresh');

//     //start allowances
//     newattachment.find('select').selectpicker('refresh');
//     newattachment.find('input[id="allowance_expense[1][1]"]').attr('name', 'allowance_expense[' + Input_totall + '][' + addMore + ']').val('');
//     newattachment.find('input[id="allowance_expense[1][1]"]').attr('id', 'allowance_expense[' + Input_totall + '][' + addMore + ']').val('');
//     newattachment.find('input[id="allowance_expense[1][1]"]').attr('value', '');
//     newattachment.find('label[for="allowance_type[1][1]"]').attr('value', Input_totall);
//     newattachment.find('label[for="allowance_type[1][1]"]').attr('for', 'allowance_type[' + Input_totall + '][' + addMore + ']');
//     newattachment.find('label[for="allowance_expense[1][1]"]').attr('for', 'allowance_expense[' + Input_totall + '][' + addMore + ']');


//     newattachment.find('label[for="salary_form[1]"]').attr('for', 'salary_form[' + addMore + ']');

//     newattachment.find('select[name="allowance_type[1][1]"]').attr('name', 'allowance_type[' + Input_totall + '][' + addMore + ']');
//     newattachment.find('select[id="allowance_type[1][1]"]').attr('id', 'allowance_type[' + Input_totall + '][' + addMore + ']').selectpicker('refresh');
//     //add since date, contract note
//     newattachment.find('input[id="since_date[1]"]').attr('id', 'since_date[' + Input_totall + ']').val('');
//     newattachment.find('input[name="since_date[1]"]').attr('name', 'since_date[' + Input_totall + ']').val('');
//     newattachment.find('input[id="contract_note[1]"]').attr('id', 'contract_note[' + Input_totall + ']').val('');
//     newattachment.find('input[name="contract_note[1]"]').attr('name', 'contract_note[' + Input_totall + ']').val('');

//     newattachment.find('button[name="add_wages_allowances"] i').removeClass('fa-plus').addClass('fa-minus');
//     newattachment.find('button[name="add_wages_allowances"]').removeClass('new_wages_allowances').addClass('remove_wages_allowances').removeClass('btn-success').addClass('btn-danger');

//     newattachment.find('select').selectpicker('val', '');

//     init_datepicker();
//     Input_totall++;

// });

// $("body").on('click', '.remove_wages_allowances', function () {
//     "use strict";
//     $(this).parents('#id_wages_allowances').remove();

// });

// + button for adding more attachments
var addMoreAttachmentsInputKey = 1;
//button for adding more attachment in project
$("body").on('click', '.add_more_attachments_file', function () {
    "use strict";
    if ($(this).hasClass('disabled')) {
        return false;
    }

    var total_attachments = $('.attachments input[name*="file"]').length;
    if ($(this).data('max') && total_attachments >= $(this).data('max')) {
        return false;
    }

    var newattachment = $('.attachments').find('.attachment').eq(0).clone().appendTo('.attachments');
    newattachment.find('input').removeAttr('aria-describedby aria-invalid');
    newattachment.find('input').attr('name', 'file[' + addMoreAttachmentsInputKey + ']').val('');
    newattachment.find($.fn.appFormValidator.internal_options.error_element + '[id*="error"]').remove();
    newattachment.find('.' + $.fn.appFormValidator.internal_options.field_wrapper_class).removeClass($.fn.appFormValidator.internal_options.field_wrapper_error_class);
    newattachment.find('i').removeClass('fa-plus').addClass('fa-minus');
    newattachment.find('button').removeClass('add_more_attachments_file').addClass('remove_attachment_file').removeClass('btn-success').addClass('btn-danger');
    addMoreAttachmentsInputKey++;
});

// Remove attachment
$("body").on('click', '.remove_attachment_file', function () {
    "use strict";
    $(this).parents('.attachment').remove();
});

//disabled input jobposition
$("#job_position").prop("disabled", false);
$("#staff_delegate").change(function () {
    "use strict";
    var formData = new FormData();
    formData.append("csrf_token_name", $('input[name="csrf_token_name"]').val());
    formData.append("id", $(this).children("option:selected").val());
    $.ajax({
        url: admin_url + 'hrm/get_staff_role',
        method: 'post',
        data: formData,
        contentType: false,
        processData: false
    }).done(function (response) {
        response = JSON.parse(response);
        if (response.name != null) {
            $('#job_position').val(response.name);
        }
    });
    return false;

});


// function OnSelectionChange_salsaryform(select) {
//     "use strict";
//     var selectedOption = select.options[select.selectedIndex];
//     var ex = select.name.substring(11);


//     var formData = new FormData();
//     formData.append("csrf_token_name", $('input[name="csrf_token_name"]').val());
//     formData.append("id", selectedOption.value);
//     $.ajax({
//         url: admin_url + 'hrm/get_staff_salary_form',
//         method: 'post',
//         data: formData,
//         contentType: false,
//         processData: false
//     }).done(function (response) {
//         response = JSON.parse(response);
//         if (response.salary_val != null) {
//             document.getElementById("contract_expense" + ex).value = response.salary_val;
//         }
//     });
//     return false;

// }

// function OnSelectionChange_allowancetype(allowancetype_value) {
//     "use strict";
//     var selectedOption = allowancetype_value.options[allowancetype_value.selectedIndex];
//     var ex = allowancetype_value.name.substring(14);

//     var formData = new FormData();
//     formData.append("csrf_token_name", $('input[name="csrf_token_name"]').val());
//     formData.append("id", selectedOption.value);
//     $.ajax({
//         url: admin_url + 'hrm/get_staff_allowance_type',
//         method: 'post',
//         data: formData,
//         contentType: false,
//         processData: false
//     }).done(function (response) {
//         response = JSON.parse(response);
//         if (response.allowance_val != null) {
//             document.getElementById("allowance_expense" + ex).value = response.allowance_val;
//         }
//     });
//     return false;
// }

// ===== DYNAMIC CONTRACT DATE START =====
$("body").off('click', '.add_more_contract_date').on('click', '.add_more_contract_date', function() {
    if ($(this).hasClass('disabled')) {
      return false;
    }

    // Dynamically calculate the next available key
    var currentKeys = $('.contract_dates .contract_date').map(function () {
        var inputName = $(this).find('input[name^="start_valid"]').attr('name');
        var match = inputName.match(/\[(\d+)\]/); // Extract the number inside the brackets
        return match ? parseInt(match[1]) : 0;
    }).get();

    // Find the maximum key and increment it
    var maxKey = currentKeys.length > 0 ? Math.max(...currentKeys) : 0;
    addMoreContractDateInputKey = maxKey + 1;

    // Clone the first contract_date div, append to contract_dates
    var newContractDate = $('.contract_dates').find('.contract_date').eq(0).clone().appendTo('.contract_dates');
    newContractDate.find('.staff-iden-field').remove();
    
    // Clear values and set unique names and ids using addMoreContractDateInputKey
    newContractDate.find('input[name^="contract_dates"]').each(function() {
      var name = $(this).attr('name').replace(/\[\d+\]/, '[' + addMoreContractDateInputKey + ']');
      $(this).attr('name', name).val('');
    });

    newContractDate.find('input[id^="start_valid"]').attr('id', 'start_valid[' + addMoreContractDateInputKey + ']').val('');
    newContractDate.find('input[id^="end_valid"]').attr('id', 'end_valid[' + addMoreContractDateInputKey + ']').val('');

    newContractDate.find('input[name^="start_valid"]').attr('name', 'start_valid[' + addMoreContractDateInputKey + ']').val('');
    newContractDate.find('input[name^="end_valid"]').attr('name', 'end_valid[' + addMoreContractDateInputKey + ']').val('');

    newContractDate.find('label[for^="contract_status"]').attr('for', 'contract_status[' + addMoreContractDateInputKey + ']');
    newContractDate.find('select[name^="contract_status"]').attr('name', 'contract_status[' + addMoreContractDateInputKey + ']')
    .attr('id', 'contract_status[' + addMoreContractDateInputKey + ']')
    .selectpicker('update').val('');

    newContractDate.find('label[for^="employment_status_id"]').attr('for', 'employment_status_id[' + addMoreContractDateInputKey + ']');
    newContractDate.find('select[name^="employment_status_id"]')
    .attr('name', 'employment_status_id[' + addMoreContractDateInputKey + ']')
    .attr('id', 'employment_status_id[' + addMoreContractDateInputKey + ']')
    .selectpicker('update').val('');

    newContractDate.find('label[for^="type_worker_id"]').attr('for', 'type_worker_id[' + addMoreContractDateInputKey + ']');
    newContractDate.find('select[name^="type_worker_id"]')
    .attr('name', 'type_worker_id[' + addMoreContractDateInputKey + ']')
    .attr('id', 'type_worker_id[' + addMoreContractDateInputKey + ']')
    .selectpicker('update').val('');

    newContractDate.find('label[for^="provider_id"]').attr('for', 'provider_id[' + addMoreContractDateInputKey + ']');
    newContractDate.find('select[name^="provider_id"]')
    .attr('name', 'provider_id[' + addMoreContractDateInputKey + ']')
    .attr('id', 'provider_id[' + addMoreContractDateInputKey + ']')
    .selectpicker('update').val('');
    
    // Refresh the selectpicker
    $('.selectpicker').selectpicker('refresh');

    // Remove unwanted buttons (selectpicker bug?)
    $('.dropdown.bootstrap-select button').each(function () {
        if (!$(this).siblings('select').length) {
            $(this).remove();
        }
    });


    // Change the button to a minus icon, update button classes
    newContractDate.find('i[name="date_button"]').removeClass('fa-plus').addClass('fa-minus');
    newContractDate.find('[data-role="contract-date"]').removeClass('add_more_contract_date').addClass('remove_contract_date').removeClass('btn').addClass('btn');
    
    // Reinitialize the datepicker for new inputs
    init_datepicker();
    addMoreContractDateInputKey++; // Increment key for next input
  });

// Remove contract date block
$("body").on('click', '.remove_contract_date', function () {
  if ($('.contract_dates .contract_date').length > 1) {
    $(this).closest('.contract_date').remove();
  } else {
    alert("At least one contract date must remain.");
  }
});


  // ===== DYNAMIC CONTRACT DATE END =====

  //hrmattachment
  function delete_contract_attachment(wrapper, id) {
    "use strict";
    if (confirm_delete()) {
      $.get(admin_url + 'hrm/delete_hrm_contract_attachment/' + id, function(response) {
        if (response.success == true) {
          $(wrapper).parents('.contract-attachment-wrapper').remove();

          var totalAttachmentsIndicator = $('.attachments-indicator');
          var totalAttachments = totalAttachmentsIndicator.text().trim();
          if (totalAttachments == 1) {
            totalAttachmentsIndicator.remove();
          } else {
            totalAttachmentsIndicator.text(totalAttachments - 1);
          }
          location.reload();
        } else {
          alert_float('danger', response.message);
        }
      }, 'json');
    }
    return false;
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

  // immutabe staff dropdown
  document.addEventListener('DOMContentLoaded', function() {
    const staffName = document.getElementById('staff');
    const isImmutable = staffName.getAttribute('data-disabled') === 'true';

    if (isImmutable) {
        const parentDiv = staffName.parentElement;
            if (parentDiv) {
            parentDiv.querySelectorAll('select').forEach(function(element) {
            element.setAttribute('disabled', 'disabled');
        });
      }
    }
  });

  // onboarding progress bar 
  $(document).ready(function() {
    function updateProgress() {
        var total = $('input[type="checkbox"].onboarding-status').length;
        var checked = $('input[type="checkbox"].onboarding-status:checked').length;
        var percentage = Math.round((checked / total) * 100);
        $('.progress-bar').css('width', percentage + '%').attr('aria-valuenow', percentage);
        $('#progress-label').text(percentage + '% Complete');
    }

    $('input[type="checkbox"].onboarding-status').on('change', updateProgress);

    updateProgress();
  });

  // // contract status dropdown labels - affect performance
  // $(document).ready(function() {
  //   const labelMap = {
  //       'PKWT': 'Contract',
  //       'PKWTT': 'Permanent',
  //       'Mandays': 'Work Days',
  //       'Pengurus': 'Management',
  //       'Magang': 'Internship'
  //   };

  //   function addLabelsToDropdown() {
  //       $('.dropdown-menu.inner li').each(function() {
  //           const $anchor = $(this).find('a');
  //           const $textSpan = $anchor.find('span.text');
  //           const text = $textSpan.text().trim();
            
  //           if (!labelMap[text]) return;
  //           if (!text || $(this).find('.label-span').length > 0) return;

  //           const $labelSpan = $('<span>')

  //               .addClass('label-span')
  //               .text(labelMap[text] || 'Label')
  //               .css({
  //                   'display': 'inline-block',
  //                   'padding': '5px 10px',
  //                   'background-color': '#E3E8FF',
  //                   'color': '#000000;',
  //                   'border-radius': '12px',
  //                   'font-size': '12px',
  //                   'letter-spacing': '0.5px',
  //                   'margin-right': '5px',
  //                   'box-shadow': '0 2px 4px rgba(0, 0, 0, 0.1)'
  //               });

  //           $textSpan.prepend($labelSpan);
  //       });
  //   }

  //   $('.selectpicker')
  //       .on('loaded.bs.select', addLabelsToDropdown)
  //       .on('changed.bs.select', addLabelsToDropdown)
  //       .on('show.bs.dropdown', addLabelsToDropdown);

  //   addLabelsToDropdown();
  //   setTimeout(addLabelsToDropdown, 500);

  //   const observer = new MutationObserver(function(mutations) {
  //       mutations.forEach(function(mutation) {
  //           if (mutation.type === 'childList') {
  //               addLabelsToDropdown();
  //           }
  //       });
  //   });

  //   observer.observe(document.body, {
  //       childList: true,
  //       subtree: true
  //   });
  // });
  
  // // remove red asterisk from app validate - affect performance
  // document.addEventListener('DOMContentLoaded', function() {
  //     function removeValidationMarks() {
  //         document.querySelectorAll('label > small.req.text-danger').forEach(function(small) {
  //             small.remove();
  //         });
  //     }

  //     // Initial cleanup on page load
  //     removeValidationMarks();

  //     // Observe the body for changes and handle dynamically added elements
  //     const observer = new MutationObserver(function(mutations) {
  //         mutations.forEach(function(mutation) {
  //             if (mutation.type === 'childList') {
  //                 removeValidationMarks();
  //             }
  //         });
  //     });

  //     observer.observe(document.body, {
  //         childList: true,
  //         subtree: true
  //     });
  // });
