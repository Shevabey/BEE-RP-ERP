    appValidateForm($('#add_workprovider'), {
        workprovidername: 'required',
    });

function new_work_provider(){
    'use strict';
    $('#work_provider').modal('show');
    $('.edit-title').addClass('hide');
    $('.add-title').removeClass('hide');
    $('#work_provider input[name="workprovidername"]').val('');
    $('#additional_work_provider').html('');
    tinyMCE.activeEditor.setContent("");

}
function edit_work_provider(invoker,id){
    'use strict';

    $('#additional_work_provider').html('');
    $('#additional_work_provider').append(hidden_input('id',id));
    tinyMCE.activeEditor.setContent("");

    requestGetJSON('hr_profile/get_workprovider/' + id).done(function (response) {
        $('#work_provider input[name="workprovidername"]').val(response.work_provider.workprovidername);
        tinyMCE.activeEditor.setContent(response.work_provider.description);
    });


    $('#work_provider').modal('show');
    $('.add-title').addClass('hide');
    $('.edit-title').removeClass('hide');
} 
