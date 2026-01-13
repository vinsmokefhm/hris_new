<div id="tambah_data" class="modal center-modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-brick-white">
                <h4 class="modal-title fw-bold" id="myModalLabel">Tambah Data</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <?php echo form_open('save_menu_parent'); ?>

            <div class="modal-body">
                <div class="row g-2">    

                    <div class="col-md-12 pb-2">
                        <div class="form-group">                    
                            <label for="cmb_header">Menu Header :</label>
                            <select name="cmb_header" class="form-select">
                        <?php 
                            foreach ($data_menu_header as $no => $dt_menu_header) 
                            {
                        ?>
                                <option value="<?php echo $dt_menu_header->id_mstr_app; ?>"><?php echo $dt_menu_header->mstr_app_nm; ?></option>
                        <?php
                            }
                        ?>
                            </select>
                        </div>
                    </div>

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
                            <label for="txt_parent">Nama Menu Parent :</label>
                            <input type="text" name="txt_parent" id="txt_parent" class="form-control" required>
                        </div>
                    </div> 

      
                    <div class="col-md-10 pb-2">
                        <div class="form-group">
                          <label for="txt_icon">Icon :</label>
                          <input type="text" name="txt_icon" id="txt_icon" class="form-control"
                                 placeholder="">
                        </div>
                    </div>

                    <div class="col-md-2 pb-2">
                        <label class="d-block">&nbsp;</label> <!-- biar sejajar dengan input -->
                        <div class="form-group w-70 d-flex align-items-center justify-content-center icon-box">
                          <i id="icon_preview" class=""></i>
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