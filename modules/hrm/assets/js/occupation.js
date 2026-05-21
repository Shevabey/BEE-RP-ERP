        function new_occupation(){
		"use strict";
            $('#occupation').modal('show');
            $('.edit-title').addClass('hide');
            $('.add-title').removeClass('hide');
        }
        function edit_occupation(invoker,id){
		"use strict";
            $('#additional_occupation').append(hidden_input('position_id',id));
            $('#occupation input[name="position_name"]').val($(invoker).data('name'));
            $('#occupation').modal('show');
            $('.add-title').addClass('hide');
            $('.edit-title').removeClass('hide');
        }