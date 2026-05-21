        function new_employment_status(){
		"use strict";
            $('#employement_status input[name="nameofcontract"]').val('');
            
            $('#employement_status').modal('show');
            $('.edit-title').addClass('hide');
            $('.add-title').removeClass('hide');
        }
        function edit_employment_status(invoker,id){
		"use strict";
            $('#additional_employement_status').append(hidden_input('id',id));
            $('#employement_status input[name="nameofcontract"]').val($(invoker).data('name'));
            $('#employement_status').modal('show');
            $('.add-title').addClass('hide');
            $('.edit-title').removeClass('hide');
        }