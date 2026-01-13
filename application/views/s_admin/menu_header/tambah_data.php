<div id="tambah_data" class="modal center-modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-brick-white">
                <h4 class="modal-title fw-bold" id="myModalLabel">Tambah Data</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <?php echo form_open('save_menu_header'); ?>

            <div class="modal-body">
                <div class="row g-2">                   

                    <div class="col-md-3 pb-2">
                        <div class="form-group">                    
                            <label for="cmb_urut">Urutan :</label>
                            <select name="cmb_urut" class="form-select">
                            <?php 
                                for ($i=1; $i < 11 ; $i++) 
                                { 
                                    echo '<option value="'.$i.'">'.$i.'</option>';
                                }
                            ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-9 pb-2">
                        <div class="form-group">                    
                            <label for="txt_header">Nama Menu Header :</label>
                            <input type="text" name="txt_header" id="txt_header" class="form-control" required>
                        </div>
                    </div> 
                                       
                  
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="fas fa-save"></i> Save
                </button>

                <button type="button" class="btn btn-sm btn-dark" data-bs-dismiss="modal">
                    <i class="fa-solid fa-right-from-bracket"></i> Closed
                </button>
            </div>

            <?php echo form_close(); ?>
        </div>
    </div>
</div>