<div id="edit-menu<?php echo substr(sha1($dt_func->num_func),5,6); ?>" class="modal center-modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h4 class="modal-title" id="myModalLabel">Edit Menu</h4>
                <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <?php echo form_open('update_func'); ?>

            <div class="modal-body">
              <div class="form-group">
                  <div class="row">                   

                    <div class="col-md-12">
                        <div class="form-group">                    
                            <label for="cmb_header">Menu Header :</label>
                            <input type="hidden" name="txt_id_func" value="<?php echo $dt_func->num_func; ?>">
                            <select class="form-select cmb_header" name="cmb_header">
                                <option value="">Pilih Menu Header</option>                                        
                        <?php  
                            foreach ($menu_header as $no => $mn_header) 
                            {
                        ?>
                            <option value="<?php echo $mn_header->id_mstr_app; ?>" <?php if($dt_func->id_mstr_app == $mn_header->id_mstr_app) {echo 'selected';} ?>><?php echo $mn_header->mstr_app_nm; ?></option>
                        <?php                                  
                            }
                        ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">                    
                            <label for="cmb_parent">Menu Parent :</label>
                            <select class="form-select cmb_parent" name="cmb_parent">
                                <option value="">Pilih Menu Parent</option>
                        <?php  
                            foreach ($menu_parent as $no => $mn_parent) 
                            {
                        ?>
                            <option value="<?php echo $mn_parent->id_mstr_title; ?>" <?php if($dt_func->id_mstr_title == $mn_parent->id_mstr_title) {echo 'selected';} ?>><?php echo $mn_parent->mstr_title_nm; ?></option>
                        <?php                                  
                            }
                        ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">                    
                            <label for="cmb_urutan">Urutan :</label>
                            <select class="form-select" name="cmb_urutan" id="cmb_urutan">
                                <option value="1" <?php if($dt_func->urutan == '1') {echo 'selected';} ?>>1</option>
                                <option value="2" <?php if($dt_func->urutan == '2') {echo 'selected';} ?>>2</option>
                                <option value="3" <?php if($dt_func->urutan == '3') {echo 'selected';} ?>>3</option>
                                <option value="4" <?php if($dt_func->urutan == '4') {echo 'selected';} ?>>4</option>
                                <option value="5" <?php if($dt_func->urutan == '5') {echo 'selected';} ?>>5</option>
                                <option value="6" <?php if($dt_func->urutan == '6') {echo 'selected';} ?>>6</option>
                                <option value="7" <?php if($dt_func->urutan == '7') {echo 'selected';} ?>>7</option>
                                <option value="8" <?php if($dt_func->urutan == '8') {echo 'selected';} ?>>8</option>
                                <option value="9" <?php if($dt_func->urutan == '9') {echo 'selected';} ?>>9</option>
                                <option value="10" <?php if($dt_func->urutan == '10') {echo 'selected';} ?>>10</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-10">
                        <div class="form-group">                    
                            <label for="txt_title">Title :</label>
                            <input type="text" name="txt_title" id="txt_title" class="form-control" value="<?php echo $dt_func->sub_title; ?>" required>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">                    
                            <label for="txt_url">Url :</label>
                            <input type="text" name="txt_url" id="txt_url" class="form-control" value="<?php echo $dt_func->link_title; ?>" required>
                        </div>
                    </div> 

                    <div class="col-md-4">
                        <div class="form-group">                    
                            <label for="cmb_icon">Icon :</label>
                            <select class="form-select" name="cmb_icon" id="cmb_icon">
                                <option value="icon-Layout-grid">Grid</option>
                                <option value="fa-solid fa-arrow-right">Arrow</option>
                                <option value="icon-Commit">Comment</option>
                            </select>
                        </div>
                    </div>     

                        

                    <div class="col-md-4">
                        <div class="form-group">                    
                            <label for="cmb_status">Status :</label>
                            <select class="form-select" name="cmb_status" id="cmb_status">
                                <option value="1">Aktif</option>
                                <option value="0">Non Aktif</option>                                    
                            </select>
                        </div>
                    </div>                   

                  </div>
              </div>                    
            </div>

            <div class="modal-footer col-md-12 text-end bg-gradient-success-dark">
                
                <button type="Submit" class="btn-rounded btn mb-2 bg-dark btn-sm" name="submitButton" id="submitButton">
                    <i class="fas fa-save"></i> Save
                </button>

                <button type="button" class="btn-rounded btn mb-2 bg-dark btn-sm" data-bs-dismiss="modal"><i class="fa-solid fa-right-from-bracket"></i> Closed</button>
                
            </div>

            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<script>
function loadParentByHeader($modal, header_id, selected_parent_id = '') {
    let $cmbParent = $modal.find('#cmb_parent');

    $cmbParent.html('<option value="">-- Pilih Parent --</option>');

    if(!header_id) return;

    $.ajax({
        url: "<?= base_url('menu/get_parent'); ?>",
        type: "POST",
        data: {
            header_id: header_id,
            "<?= $this->security->get_csrf_token_name(); ?>": "<?= $this->security->get_csrf_hash(); ?>"
        },
        dataType: "json",
        success: function (res) {
            let opt = '<option value="">-- Pilih Parent --</option>';
            res.forEach(r => {
                opt += `<option value="${r.id_mstr_title}">${r.mstr_title_nm}</option>`;
            });
            $cmbParent.html(opt);

            // kembalikan selected parent (kalau ada)
            if(selected_parent_id){
                $cmbParent.val(selected_parent_id);
            }
        }
    });
}

// saat header berubah manual
$(document).on('change', '#cmb_header', function () {
    let $modal = $(this).closest('.modal');
    let header_id = $(this).val();

    loadParentByHeader($modal, header_id, '');
});

// saat modal edit dibuka -> auto filter sesuai header + keep selected parent lama
$(document).on('shown.bs.modal', '.modal', function () {
    let $modal = $(this);

    let header_id = $modal.find('#cmb_header').val();
    let selected_parent_id = $modal.find('#cmb_parent').val(); // parent yg sudah terisi saat load

    loadParentByHeader($modal, header_id, selected_parent_id);
});
</script>


<div class="modal center-modal fade" id="hapus-menu<?php echo $dt_func->num_func; ?>" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog">
	<div class="modal-content">
	  <div class="modal-header bg-dark">
			<h5 class="modal-title"><i class="fa-solid fa-trash-can"></i> Delete Menu</h5>
			<button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"></button>
	  </div>

	  <div class="modal-body bg-danger-light">					
			<div class="col-md-12">			
				<p class="text-dark text-bold">
					Anda Yakin Ingin Menghapus Data Menu Ini ? <br><br>
					Header : <?php echo ucwords(strtolower($dt_func->mstr_app_nm)); ?><br>
          Parent : <?php echo ucwords(strtolower($dt_func->mstr_title_nm)); ?><br>
					Title : <?php echo ucwords(strtolower($dt_func->sub_title)); ?>
				</p>
			</div>					
	  </div>
	  <?php 
	  	$hidden = 
	  	[
	  		'id'		=> substr(sha1($dt_func->num_func),5,6),
	  	];

	  	echo form_open('delete_func', '', $hidden);
	  ?>
	  <div class="modal-footer col-md-12 text-end bg-gradient-success-dark">
	  	<button type="submit" class="btn bg-danger btn-sm"><i class="fa-solid fa-trash-can"></i> Delete</button>
			<button type="button" class="btn bg-dark btn-sm" data-bs-dismiss="modal"><i class="fa-solid fa-right-from-bracket"></i> Closed</button>			
	  </div>
	  <?php echo form_close(); ?>
	</div>
  </div>
</div>

