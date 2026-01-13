<div class="row">
    <div class="col-lg-12 col-12">
        <div class="box">
            <div class="box-body bg-img" style="background-image: url(assets/images/bg-5.png);" data-overlay-light="9">
                <div class="d-lg-flex align-items-center justify-content-between">
                    <div class="d-md-flex align-items-center mb-5 mb-lg-0 w-p100">
                        <!-- <img src="icon/pic1.svg" class="img-fluid max-w-60" alt="" /> -->
                        <div class="ms-0 p-5">
                            <h4><?php echo $title; ?></h4>
                            <div class="d-inline-block align-items-center">
                                <nav>
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>"><i class="mdi mdi-home-outline"></i></a></li>
                                        <li class="breadcrumb-item" aria-current="page">Master Function</li>
                                        <!-- <li class="breadcrumb-item active" aria-current="page">Buttons</li> -->
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="col-12 text-sm">
        <div class="box">
            <div class="box-body text-sm">
                <div class="clearfix">

                    <!-- <a href="<?php echo base_url('add_menu_func'); ?>" class="btn-rounded btn mb-2 bg-dark btn-sm"><i class="fa-solid fa-user-plus"></i> Add New</a> -->

                    <button type="button" class="btn-rounded btn mb-2 bg-dark btn-sm" data-bs-toggle="modal" data-bs-target="#tambah_menu">
                        <i class="fa-regular fa-square-plus"></i> Add New
                    </button>

                    <a href="<?php echo base_url('menu_func') ?>" type="button" class="btn-rounded btn mb-2 bg-dark btn-sm"><i class="fa-solid fa-retweet"></i> Refresh</a>

                </div>

                <hr>

                

                <div class="table-responsive text-sm">
                    <table id="example_2a" class="table table-bordered table-hover display nowrap margin-top-10">
                        <thead class="bg-gradient-secondary">
                            <tr class="text-center">
                                <th class="w-50">No.</th>
                                <th>Menu Header</th>
                                <th>Menu Parent</th>
                                <th class="w-100">Urutan</th>
                                <th>Title</th>
                                <th>link</th>
                                <th>Icon</th>
                                <th>status</th>
                                <th class="w-150">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($data_func as $no => $dt_func) 
                            {
                            ?>
                                <tr>
                                    <td><?php echo $no + 1; ?></td>
                                    <td><?php echo ucwords(strtolower($dt_func->mstr_app_nm)); ?></td>
                                    <td><?php echo ucwords(strtolower($dt_func->mstr_title_nm)); ?></td>
                                    <td><?php echo $dt_func->urutan; ?></td>
                                    <td><?php echo ucwords(strtolower($dt_func->sub_title)); ?></td>
                                    <td><?php echo ucwords(strtolower($dt_func->link_title)); ?></td>
                                    <td><?php echo ucwords(strtolower($dt_func->func_icon)); ?></td>
                                    <td><?php if($dt_func->func_sts == '1') {echo 'Aktif';} else {echo 'Non Aktif';} ?></td>
                                    <td class="text-center">

                                        <button type="button" class="waves-effect waves-light btn btn-info-light btn-sm" data-bs-toggle="modal" data-bs-target="#edit-menu<?php echo substr(sha1($dt_func->num_func),5,6); ?>"><i class="fa-solid fa-pen-to-square"></i> Edit</button>

                                        <button type="button" class="waves-effect waves-light btn btn-warning-light btn-sm" data-bs-toggle="modal" data-bs-target="#hapus-menu<?php echo $dt_func->num_func; ?>"><i class="fa-solid fa-trash-can"></i> Delete</button>
                                        
                                    </td>
                                </tr>
                            <?php
                                include('edit_delete.php');
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- /.box-body -->
        </div>
    </div>

</div>

<?php include('tambah_menu.php'); ?>

<script>
$(document).on('change', '.cmb_header', function () {
    let header_id = $(this).val();
    let $modal = $(this).closest('.modal');
    let $cmbParent = $modal.find('.cmb_parent');

    $cmbParent.html('<option value="">-- Pilih Parent --</option>');
    if(!header_id) return;

    $.ajax({
        url: "<?= base_url('get_parent'); ?>",
        type: "POST",
        data: {
            header_id: header_id,
            "<?= $this->security->get_csrf_token_name(); ?>": "<?= $this->security->get_csrf_hash(); ?>"
        },
        dataType: "json",
        success: function(res){
            let opt = '<option value="">-- Pilih Parent --</option>';
            res.forEach(r=>{
                opt += `<option value="${r.id_mstr_title}">${r.mstr_title_nm}</option>`;
            });
            $cmbParent.html(opt);
        }
    });
});

</script>