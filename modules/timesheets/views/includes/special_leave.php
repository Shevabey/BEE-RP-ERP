<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?= link_tag('modules/timesheets/assets/css/style.css'); ?>
<div>
<div class="_buttons">
    <a href="#" onclick="newTypeOfLeave(); return false;" class="btn btn-info pull-left display-block">
        <?= _l('new_type_of_leave'); ?>
    </a>
</div>
<div class="clearfix"></div>
<hr class="hr-panel-heading" />
<div class="clearfix"></div>

<!-- type of leave table -->
<table class="table dt-table">
 <thead>
    <th><?= _l('id'); ?></th>
    <th><?= _l('type_of_leave'); ?></th>
    <th><?= _l('maximum_day_leave_of_the_year'); ?></th>
    <th><?= _l('options'); ?></th>
 </thead>
 <tbody>
    <?php foreach($types_of_leave as $type_leave){ ?>
    <tr>
       <td><?= htmlspecialchars($type_leave['id']); ?></td>
       <td><?= htmlspecialchars($type_leave['type_of_leave']); ?></td>
       <td><?= htmlspecialchars($type_leave['max_day_leave']) .' '. _l('day'); ?></td>
       <td class="btn-option">
         <a 
            href="#" 
            onclick="editTypeOfLeave(this,<?= htmlspecialchars($type_leave['id']); ?>); return false"
            data-type-of-leave="<?= htmlspecialchars($type_leave['type_of_leave'])?>" 
            data-max-day-leave="<?= htmlspecialchars($type_leave['max_day_leave']); ?>" 
            class="btn btn-primary btn-icon">
            <i class="fa-solid fa-pen-to-square"></i>
        </a>
         <a 
            href="#" 
            onclick="deleteTypeOfLeave(this,<?= htmlspecialchars($type_leave['id']); ?>); return false"
            data-type-of-leave="<?= htmlspecialchars($type_leave['type_of_leave'])?>"  
            class="btn btn-danger btn-icon">
            <i class="fa-solid fa-remove"></i>
        </a>
       </td>
    </tr>
    <?php } ?>
 </tbody>
</table>

<!-- add new type of leave modal -->
<div class="modal fade" id="add_edit_type_of_leave" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?= form_open(admin_url('timesheets/setTypeOfLeave')); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title"><?= _l('edit_type_of_leave'); ?></span>
                    <span class="add-title"><?= _l('new_type_of_leave'); ?></span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                     <div id="additional"></div>   
                     <div class="form">     
                        <?= render_input('type_of_leave','name','','text',['required' => true, 'placeholder' => _l('ph_type_of_leave') ]); ?>
                        <?= render_input('max_day_leave','maximum_day_leave_of_the_year','','number',['required' => true, 'min' => 0, 'placeholder' => _l('ph_maximum_day_leave_of_the_year') ]); ?>
                    </div>
                    </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><?= _l('close'); ?></button>
                    <button type="submit" class="btn btn-info"><?= _l('submit'); ?></button>
                </div>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>

<script>
    
    function newTypeOfLeave(){
        "use strict";
            $('#add_edit_type_of_leave input[name="type_of_leave"]').val('');
            $('#add_edit_type_of_leave input[name="max_day_leave"]').val('');
            
            $('#add_edit_type_of_leave').modal('show');
            $('.edit-title').addClass('hide');
            $('.add-title').removeClass('hide');
        }
    function editTypeOfLeave(invoker,id){
        "use strict";
            $('#additional').append(hidden_input('id',id));
            $('#add_edit_type_of_leave input[name="type_of_leave"]').val($(invoker).data('type-of-leave'));
            $('#add_edit_type_of_leave input[name="max_day_leave"]').val($(invoker).data('max-day-leave'));
            $('#add_edit_type_of_leave').modal('show');
            $('.add-title').addClass('hide');
            $('.edit-title').removeClass('hide');
        }
    function deleteTypeOfLeave(invoker, id){
        "use strict";
        if (confirm(`Apakah Anda yakin ingin menghapus data ${$(invoker).data('type-of-leave')}?`)) {
            $.ajax({
                url: admin_url + 'timesheets/deleteTypeOfLeave',
                type: 'POST',
                data: {
                    typeId: id,
                },
                dataType: 'json',
                success: function(response){
                    if (response.status === 'success'){
                        location.reload();
                    }
                },
            })
        }
    }
</script>
</body>
</html>
