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
                                        <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>"><i class="mdi mdi-home-outline"></i></a></li>
                                        <li class="breadcrumb-item" aria-current="page">Super Admin</li>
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

<!--                     <button type="button" class="btn-rounded btn mb-2 bg-dark btn-sm" data-bs-toggle="modal" data-bs-target="#tambah_data">
                        <i class="fa-regular fa-square-plus"></i> Add New
                    </button> -->

                    <a href="<?php echo base_url('users') ?>" type="button" class="btn-rounded btn mb-2 bg-dark"><i class="fa-solid fa-retweet"></i> Refresh</a>

                </div>

                <hr>

                

                <div class="table-responsive text-sm">
                    <table id="example_2a" class="table table-bordered table-hover display nowrap margin-top-10">
                        <thead class="bg-gradient-secondary">
                            <tr class="text-center">
                                <th class="w-50">No.</th>
                                <th>Nik</th>
                                <th>Nama</th>
                                <th>Level</th>
                                <th>Departement</th>
                                <th>Section</th>
                                <th>Status User</th>
                                <th>Status Karyawan</th>
                                <th class="w-150">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($data_user as $no => $dt_user) 
                            {
                            ?>
                                <tr>
                                    <td><?php echo $no + 1; ?></td>
                                    <td><?php echo ucwords(strtolower($dt_user->nik)); ?></td>
                                    <td><?php echo ucwords(strtolower($dt_user->nama)); ?></td>
                                    <td><?php echo $dt_user->akses_level; ?></td>
                                    <td><?php echo ucwords(strtolower($dt_user->nm_dept)); ?></td>
                                    <td><?php echo ucwords(strtolower($dt_user->nm_section)); ?></td>                                    
                                    <td><?php if($dt_user->user_sts == '1') {echo 'Aktif';} else {echo 'Non Aktif';} ?></td>
                                    <td><?php echo ucwords(strtolower($dt_user->status_pekerjaan)); ?></td>
                                    <td class="text-center">

                                        <a class="waves-effect waves-light btn btn-info-light btn-sm" href="<?php echo base_url('edit_user/'.substr(sha1($dt_user->num_kryn),5,6)) ?>" title=""><i class="fa-solid fa-user-gear"></i> View</a>

                                        <!-- <button type="button" class="waves-effect waves-light btn btn-warning-light btn-sm" data-bs-toggle="modal" data-bs-target="#hapus-menu<?php echo $dt_user->num_kryn; ?>"><i class="fa-solid fa-trash-can"></i> Delete</button> -->
                                        
                                    </td>
                                </tr>
                            <?php
                                // include('edit_delete.php');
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