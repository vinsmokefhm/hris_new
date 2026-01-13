<div class="row">
    <div class="col-lg-12 col-12">
        <div class="box">
            <div class="box-body bg-img" style="background-image: url(assets/images/bg-5.png);" data-overlay-light="9">
                <div class="d-lg-flex align-items-center justify-content-between">
                    <div class="d-md-flex align-items-center mb-5 mb-lg-0 w-p100">
                        <!-- <img src="icon/pic1.svg" class="img-fluid max-w-60" alt="" /> -->
                        <div class="ms-0 p-5">
                            <h4 class="fw-bold"><?php echo $title; ?></h4>
                            <div class="d-inline-block align-items-center">
                                <nav>
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>"><i class="mdi mdi-home-outline"></i></a></li>
                                    <?php  
                                        if($menu_parent == '')
                                        {
                                            echo '<li class="breadcrumb-item" aria-current="page">'.$title.'</li>';
                                        }
                                        else
                                        {
                                            echo '<li class="breadcrumb-item" aria-current="page">'.$menu_parent.'</li>';
                                            echo '<li class="breadcrumb-item" aria-current="page">'.$title.'</li>';
                                        }
                                    ?>                                        
                                        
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

                    <button type="button" class="btn-rounded btn mb-2 bg-dark btn-sm" data-bs-toggle="modal" data-bs-target="#tambah_data">
                        <i class="fa-regular fa-square-plus"></i> Add New
                    </button>

                    <a href="<?php echo base_url('menu_header') ?>" type="button" class="btn-rounded btn mb-2 bg-dark btn-sm"><i class="fa-solid fa-retweet"></i> Refresh</a>

                </div>

                <hr>

                

                <div class="table-responsive text-sm">
                    <table id="example_2a" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead class="bg-gradient-secondary">
                            <tr class="text-center">
                                <th class="w-50">No.</th>
                                <th class="w-50">Urutan</th>
                                <th>Nama Menu Header</th>
                                <th class="w-150">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($data_menu_header as $no => $data_menu_header) 
                            {
                            ?>
                                <tr>
                                    <td><?php echo $no + 1; ?></td>
                                    <td><?php echo $data_menu_header->mstr_app_urut; ?></td>
                                    <td><?php echo ucwords(strtolower($data_menu_header->mstr_app_nm)); ?></td>
                                    <td class="text-center">

                                        <!-- <a href="<?php echo base_url('edit_func/'.substr(sha1($data_menu_header->id_mstr_app),5,6)); ?>" class="waves-effect waves-light btn btn-info-light btn-sm"><i class="fa-solid fa-pen-to-square"></i> Edit</a> -->

                                        <button type="button" class="waves-effect waves-light btn btn-info-light btn-sm" data-bs-toggle="modal" data-bs-target="#edit-data<?php echo substr(sha1($data_menu_header->id_mstr_app),5,6); ?>"><i class="fa-solid fa-pen-to-square"></i> Edit</button>

                                        <button type="button" class="waves-effect waves-light btn btn-warning-light btn-sm" data-bs-toggle="modal" data-bs-target="#hapus-data<?php echo $data_menu_header->id_mstr_app; ?>"><i class="fa-solid fa-trash-can"></i> Delete</button>
                                        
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

<?php include('tambah_data.php'); ?>