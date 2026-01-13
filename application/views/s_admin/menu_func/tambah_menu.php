<div id="tambah_menu" class="modal center-modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h4 class="modal-title" id="myModalLabel">Tambah Menu</h4>
                <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <?php echo form_open('save_func'); ?>

            <div class="modal-body">
                <div class="row">
                    <div class="form-group">
                        <div class="row">                   

                            <div class="col-md-12">
                                <div class="form-group">                    
                                    <label for="cmb_header">Menu Header :</label>
                                    <select class="form-select" name="cmb_header" id="cmb_header" required>
                                        <option value="">Pilih Menu Header</option>                                        
                                <?php  
                                    foreach ($menu_header as $no => $mn_header) 
                                    {
                                ?>
                                    <option value="<?php echo $mn_header->id_mstr_app; ?>"><?php echo $mn_header->mstr_app_nm; ?></option>
                                <?php                                  
                                    }
                                ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">                    
                                    <label for="cmb_parent">Menu Parent :</label>
                                    <select class="form-select" name="cmb_parent" id="cmb_parent" required>
                                        <option value="">Pilih Menu Parent</option>
<!--                                 <?php  
                                    foreach ($menu_parent as $no => $mn_parent) 
                                    {
                                ?>
                                    <option value="<?php echo $mn_parent->id_mstr_title; ?>"><?php echo $mn_parent->mstr_title_nm; ?></option>
                                <?php                                  
                                    }
                                ?> -->
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">                    
                                    <label for="cmb_urutan">Urutan :</label>
                                    <select class="form-select" name="cmb_urutan" id="cmb_urutan">
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                        <option value="7">7</option>
                                        <option value="8">8</option>
                                        <option value="9">9</option>
                                        <option value="10">10</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-10">
                                <div class="form-group">                    
                                    <label for="txt_title">Title :</label>
                                    <input type="text" name="txt_title" id="txt_title" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">                    
                                    <label for="txt_url">Url :</label>
                                    <input type="text" name="txt_url" id="txt_url" class="form-control" required>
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
$(document).on('change', '#cmb_header', function () 
{

    let header_id = $(this).val();
    $('#cmb_parent').html('<option value="">-- Pilih Parent --</option>');

    if(!header_id) return;

    $.ajax({
        url: "<?= base_url('get_parent'); ?>",
        type: "POST",
        data: {
            header_id: header_id,
            // kalau CSRF on, aktifkan ini:
            "<?= $this->security->get_csrf_token_name(); ?>": "<?= $this->security->get_csrf_hash(); ?>"
        },
        dataType: "json",
        success: function (res) {
            let opt = '<option value="">-- Pilih Parent --</option>';
            res.forEach(r => {
                opt += `<option value="${r.id_mstr_title}">
                          ${r.mstr_title_nm}
                        </option>`;
            });
            $('#cmb_parent').html(opt);
        },
        error: function (xhr) {
            console.log("AJAX ERROR:", xhr.status, xhr.responseText);
            alert('Gagal load parent menu');
        }
    });

});
</script>