
<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
  <div class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="panel_s">
          <div class="panel-body">
            <div class="row">
              <div class="col-md-6">
                <h4><?php echo '<i class=" fa fa-clipboard"></i> '. _l('manage_requisition') ?></h4>
              </div> 
            </div>
            <div class="clearfix"></div>
            <div class="horizontal-scrollable-tabs">
              <div class="scroller arrow-left"><i class="fa fa-angle-left"></i></div>
              <div class="scroller arrow-right"><i class="fa fa-angle-right"></i></div>
              <div class="horizontal-tabs">
                <ul class="nav nav-tabs nav-tabs-horizontal mbot15">
                  <?php
                    $i = 0;
                    foreach($tabs as $tab){
                      ?>
                      <li <?php echo ($i == 0) ? "class='active'" : ""; ?>>
                      <a href="<?php echo admin_url('timesheets/requisition_manage?group='.$tab); ?>" data-group="<?php echo html_entity_decode($tab); ?>">
                        <?php 
                          echo _l($tab); 
                        ?></a>
                      </li>
                      <?php $i++; } ?>
                </ul>
              </div>
              <input type="hidden" name="userid" value="<?php echo html_entity_decode($userid); ?>">
              <?php $this->load->view($active_tab['view']); ?>
            </div>
          </div>
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="btn-bottom-pusher"></div>
    </div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<?php init_tail(); ?>
<?php require 'modules/timesheets/assets/js/requisition_manage_js.php'; ?>

<!-- Modal Approve -->
<input type="hidden" id="approveRelType">
<input type="hidden" id="denyRelType">

<input type="hidden" id="requesterId">

<div class="modal fade" id="approveModal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="approveModalLabel"  style="font-weight: bold;"><?php echo _l('Approved this request?'); ?></h4>
      </div>
      <div class="modal-body">
        <p style="font-weight: semibold;"><?php echo _l('Are you sure you want to'); ?> <span style="color: green; font-weight: bold;"><?php echo('approved'); ?></span> <?php echo _l('this request?'); ?></p>
        <input type="hidden" id="approveRequestId">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" id="confirmApprove">OK</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>


<!-- Modal Deny -->
<div class="modal fade" id="denyModal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="denyModalLabel" style="font-weight: bold;"><?php echo _l('Reject this request?'); ?></h4>
      </div>
      <div class="modal-body">
        <p style="font-weight: semibold;"><?php echo _l('Are you sure you want to'); ?> <span style="color: red; font-weight: bold;"><?php echo _l('reject'); ?></span> <?php echo _l('this request?'); ?></p>
        <input type="hidden" id="denyRequestId">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" id="confirmDeny">OK</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

</body>
</html>
<script>

<?php if($group == 'registration_on_leave') { ?>
// Kode JavaScript di sini
// Mendapatkan tombol cancel pada modal
const cancelButton = document.querySelector('#requisition_m .modal-footer .btn-default');
const xButton = document.querySelector('.buttonX');

// Menambahkan event listener untuk tombol cancel
cancelButton.addEventListener('click', function(e) {
  // Cek apakah form telah diisi
  if (isFormFilled()) {
    // Mencegah modal langsung tertutup
    e.preventDefault();
    
    // Membuat event beforeunload simulasi
    const confirmationMessage = "Changes you made may not be saved.";
    
    // Metode 1: Menggunakan confirm dialog standard
    if (confirm(confirmationMessage)) {
      // Jika user menekan "OK" (Reload)
      $('#requisition_m').modal('hide');
    }
  }
});
xButton.addEventListener('click', function(e) {
  // Cek apakah form telah diisi
  if (isFormFilled()) {
    // Mencegah modal langsung tertutup
    e.preventDefault();
    
    // Membuat event beforeunload simulasi
    const confirmationMessage = "Changes you made may not be saved.";
    
    // Metode 1: Menggunakan confirm dialog standard
    if (confirm(confirmationMessage)) {
      // Jika user menekan "OK" (Reload)
      $('#requisition_m').modal('hide');
    }
  }
});
// Fungsi untuk cek apakah form telah diisi
// Fungsi untuk cek apakah form telah diisi
function isFormFilled() {
  const formInputs = document.querySelectorAll('#requisition-form input, #requisition-form textarea, #requisition-form select');
  for (const input of formInputs) {
    if (input.type === 'hidden' || input.type === 'button' || input.type === 'submit') {
      continue;
    }
    
    if (input.type === 'checkbox' || input.type === 'radio') {
      if (input.checked) return true;
    } else if (input.type === 'file') {
      if (input.files.length > 0) return true;
    } else if (input.value && input.value.trim() !== '') {
      return true;
    }
  }
  
  const selectpickers = document.querySelectorAll('#requisition-form .selectpicker');
  for (const select of selectpickers) {
    if (select.value && select.value !== '') {
      return true;
    }
  }
  
  return false;
}

// Fungsi untuk menampilkan dialog konfirmasi
function showLeaveDialog(callback) {
  if (confirm("Changes you made may not be saved.")) {
    callback('leave');
  } else {
    callback('stay');
  }
}

// Hilangkan semua event listener yang ada terlebih dahulu
$(document).ready(function() {
  // PENTING: Hapus event handler vanilla yang ditambahkan sebelumnya
  const cancelButton = document.querySelector('#requisition_m .modal-footer .btn-default');
  const xButton = document.querySelector('.buttonX');
  
  if (cancelButton) {
    // Salin daftar semua event listener (clone)
    const cancelButtonClone = cancelButton.cloneNode(true);
    // Ganti elemen asli dengan kloning untuk menghapus event listener
    if (cancelButton.parentNode) {
      cancelButton.parentNode.replaceChild(cancelButtonClone, cancelButton);
    }
  }
  
  if (xButton) {
    // Salin daftar semua event listener (clone)
    const xButtonClone = xButton.cloneNode(true);
    // Ganti elemen asli dengan kloning untuk menghapus event listener
    if (xButton.parentNode) {
      xButton.parentNode.replaceChild(xButtonClone, xButton);
    }
  }
  
  // Hapus event handler jQuery
  $('#requisition_m .modal-footer .btn-default').off('click');
  $('.buttonX').off('click');
  $(document).off('mousedown', '[data-dismiss="modal"]');
  $(document).off('click', '[data-dismiss="modal"]');
  
  // Untuk tombol Cancel di modal
  $('#requisition_m .modal-footer .btn-default').on('click', function(e) {
    if (isFormFilled()) {
      e.preventDefault();
      e.stopPropagation();
      
      showLeaveDialog(function(result) {
        if (result === 'leave') {
          setTimeout(function() {
            $('#requisition_m').modal('hide');
          }, 150);
        }
      });
      
      return false;
    }
  });
  
  // Ganti atribut data-dismiss pada tombol X untuk mencegah penutupan otomatis
  $('.buttonX').attr('data-dismiss', '');
  
  // Khusus untuk tombol X dengan penggunaan satu event handler
  $('.buttonX').on('click', function(e) {
    console.log('buttonX clicked');
    if (isFormFilled()) {
      e.preventDefault();
      e.stopPropagation();
      
      showLeaveDialog(function(result) {
        if (result === 'leave') {
          setTimeout(function() {
            $('#requisition_m').modal('hide');
          }, 150);
        }
      });
    } else {
      // Jika form kosong, langsung tutup modal
      setTimeout(function() {
        $('#requisition_m').modal('hide');
      }, 150);
    }
    
    return false; // Selalu hentikan peristiwa default
  });
});
<?php } ?>
</script>