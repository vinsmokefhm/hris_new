<div id="edit-data<?= substr(sha1($dt_menu_parent->id_mstr_title),5,6); ?>"
     class="modal fade"
     tabindex="-1"
     aria-labelledby="editLabel<?= $dt_menu_parent->id_mstr_title ?>"
     aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-brick-white">
        <h4 class="modal-title fw-bold"
            id="editLabel<?= $dt_menu_parent->id_mstr_title ?>">
          Edit Data
        </h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <?= form_open('update_menu_parent/'.substr(sha1($dt_menu_parent->id_mstr_title),5,6)) ?>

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
                        <option value="<?php echo $dt_menu_header->id_mstr_app; ?>" <?php if($dt_menu_header->id_mstr_app == $dt_menu_parent->id_mstr_app) {echo 'selected';} ?>><?php echo $dt_menu_header->mstr_app_nm; ?></option>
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
                    ?>
                            <option value="<?php echo $i; ?>" <?php if($i == $dt_menu_parent->mstr_title_urut) {echo 'selected';} ?>><?php echo $i; ?></option>
                    <?php
                        }
                    ?>
                    </select>
                </div>
            </div>

            <div class="col-md-9 pb-2">
                <div class="form-group">                    
                    <label for="txt_parent">Nama Menu Parent :</label>
                    <input type="text" name="txt_parent" id="txt_parent" class="form-control" value="<?php echo $dt_menu_parent->mstr_title_nm; ?>" required>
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

      <?= form_close(); ?>

    </div>
  </div>
</div>


<div id="hapus-data<?= substr(sha1($dt_menu_parent->id_mstr_title),5,6); ?>"
     class="modal fade"
     tabindex="-1"
     aria-labelledby="hapusLabel<?= $dt_menu_parent->id_mstr_title; ?>"
     aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-brick-white">
        <h4 class="modal-title fw-bold"
            id="hapusLabel<?= $dt_menu_parent->id_mstr_title; ?>">
          Hapus Data
        </h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <?= form_open('delete_menu_parent/'.substr(sha1($dt_menu_parent->id_mstr_title),5,6)) ?>

        <div class="modal-body bg-danger-light">
          <p class="text-dark fw-bold mb-3">
            Anda yakin ingin menghapus data ini?
            <br><br>
            Nama Menu Header:
            <?= ucwords(strtolower($dt_menu_parent->mstr_app_nm)); ?>
            <br>
            Nama Menu Parent:
            <?= ucwords(strtolower($dt_menu_parent->mstr_title_nm)); ?>
          </p>

          <div class="text-end">
            <button type="submit" class="btn btn-sm btn-danger">
              <i class="fa-solid fa-trash-can"></i> Delete
            </button>

            <button type="button" class="btn btn-sm btn-dark" data-bs-dismiss="modal">
              <i class="fa-solid fa-right-from-bracket"></i> Closed
            </button>
          </div>
        </div>

      <?= form_close(); ?>

    </div>
  </div>
</div>
