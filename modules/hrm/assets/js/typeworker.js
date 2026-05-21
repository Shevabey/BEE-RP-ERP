        function new_types_of_work(){
		"use strict";
            $('#type_worker input[name="tipe_pekerja"]').val('');

            $('#type_worker').modal('show');
            $('.edit-title').addClass('hide');
            $('.add-title').removeClass('hide');
        }
        function edit_types_of_work(invoker,id){
		"use strict";
            $('#additional_types_worker').append(hidden_input('id',id));
            $('#type_worker input[name="tipe_pekerja"]').val($(invoker).data('name'));
            $('#type_worker').modal('show');
            $('.add-title').addClass('hide');
            $('.edit-title').removeClass('hide');
        }