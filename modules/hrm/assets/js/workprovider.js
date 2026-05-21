        function new_work_provider(){
		"use strict";
            $('#work_provider input[name="workprovidername"]').val('');

            $('#work_provider').modal('show');
            $('.edit-title').addClass('hide');
            $('.add-title').removeClass('hide');
        }
        function edit_work_provider(invoker,id){
		"use strict";
            $('#additional_work_provider').append(hidden_input('id',id));
            $('#work_provider input[name="workprovidername"]').val($(invoker).data('name'));
            $('#work_provider').modal('show');
            $('.add-title').addClass('hide');
            $('.edit-title').removeClass('hide');
        }