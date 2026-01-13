<div id="edit-data<?= substr(sha1($data_menu_header->id_mstr_app),5,6); ?>"
     class="modal fade"
     tabindex="-1"
     aria-labelledby="editLabel<?= $data_menu_header->id_mstr_app ?>"
     aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-brick-white">
        <h4 class="modal-title fw-bold"
            id="editLabel<?= $data_menu_header->id_mstr_app ?>">
          Edit Data
        </h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <?= form_open('update_menu_header/'.substr(sha1($data_menu_header->id_mstr_app),5,6)) ?>

        <div class="modal-body">
          <div class="row g-2">

            <div class="col-md-3">
              <label for="cmb_urut<?= $data_menu_header->id_mstr_app ?>">Urutan :</label>
              <select name="cmb_urut"
                      id="cmb_urut<?= $data_menu_header->id_mstr_app ?>"
                      class="form-select">
                <?php for ($i=1; $i<=10; $i++): ?>
                  <option value="<?= $i ?>"
                    <?= ($data_menu_header->mstr_app_urut == $i) ? 'selected' : '' ?>>
                    <?= $i ?>
                  </option>
                <?php endfor; ?>
              </select>
            </div>

            <div class="col-md-9">
              <label for="txt_header<?= $data_menu_header->id_mstr_app ?>">Nama Menu Header :</label>
              <input type="text"
                     name="txt_header"
                     id="txt_header<?= $data_menu_header->id_mstr_app ?>"
                     class="form-control"
                     value="<?= $data_menu_header->mstr_app_nm ?>"
                     required>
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


<div id="hapus-data<?= $data_menu_header->id_mstr_app; ?>"
     class="modal fade"
     tabindex="-1"
     aria-labelledby="hapusLabel<?= $data_menu_header->id_mstr_app ?>"
     aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-brick-white">
        <h4 class="modal-title fw-bold"
            id="hapusLabel<?= $data_menu_header->id_mstr_app ?>">
          Hapus Data
        </h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <?= form_open('delete_menu_header/'.substr(sha1($data_menu_header->id_mstr_app),5,6)) ?>

        <div class="modal-body bg-danger-light">
          <p class="text-dark fw-bold mb-3">
            Anda yakin ingin menghapus data ini?
            <br><br>
            Nama Menu Header:
            <?= ucwords(strtolower($data_menu_header->mstr_app_nm)); ?>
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
