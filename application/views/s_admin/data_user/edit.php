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
                                        <li class="breadcrumb-item" aria-current="page">Superadmin</li>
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
            <div class="box-header">
                <div class="clearfix">

                    <a type="button" href="<?php echo base_url('users') ?>" type="button" class="waves-effect waves-light btn btn-success-light mb-5"><i class="fa-regular fa-floppy-disk"></i> Update</a>

                    <a type="button" href="" type="button" class="waves-effect waves-light btn btn-success-light mb-5" data-bs-toggle="modal" data-bs-target="#tambah_data"><i class="fa-solid fa-key"></i> Reset Password</a>

                    <a type="button" href="" type="button" class="waves-effect waves-light btn btn-success-light mb-5"><i class="fa-solid fa-user-gear"></i> User Permission</a>

                    <a type="button" href="<?php echo base_url('users') ?>" type="button" class="waves-effect waves-light btn btn-success-light mb-5"><i class="fa-solid fa-door-open"></i> Closed</a>

                </div>
            </div>
            
            <div class="box-body text-sm"> 
                <div class="row">
                    <div class="col-md-2 m-b-5">  
                        <div class="form-group">                  
                            <div class="form-group">
                                <label for="txt_nik">Nik :</label>
                                <input class="form-control" type="text" name="txt_nik" value="<?= $data_user->nik; ?>" disabled="">
                            </div>
                        </div>
                    </div>  

                    <div class="col-md-3 m-b-5">                    
                        <div class="form-group">
                            <label for="txt_nama">Nama :</label>
                            <input class="form-control" type="text" name="txt_nama" value="<?= $data_user->nama; ?>" disabled="">
                        </div>
                    </div>

                    <div class="col-md-3 m-b-5">                    
                        <div class="form-group">
                            <label for="txt_dept">Departement :</label>
                            <input class="form-control" type="text" name="txt_dept" value="<?= $data_user->nm_dept; ?>" disabled="">
                        </div>
                    </div>

                    <div class="col-md-4 m-b-5">                    
                        <div class="form-group">
                            <label for="txt_section">Section :</label>
                            <input class="form-control" type="text" name="txt_section" value="<?= $data_user->nm_section; ?>" disabled="">
                        </div>
                    </div> 

                    <div class="col-md-3 m-b-5">                    
                        <div class="form-group">
                            <label for="cmb_level">Akses_level :</label>
                            <select class="form-select" name="cmb_level">                                
                                <option value="4" <?php if($data_user->akses_level == '4') {echo 'selected';} ?>>Staff</option>
                                <option value="3" <?php if($data_user->akses_level == '3') {echo 'selected';} ?>>Supervisor</option>
                                <option value="2" <?php if($data_user->akses_level == '2') {echo 'selected';} ?>>Manager</option>
                                <option value="1" <?php if($data_user->akses_level == '1') {echo 'selected';} ?>>General Manager</option>
                                <option value="0" <?php if($data_user->akses_level == '0') {echo 'selected';} ?>>Administrator</option>
                            </select>
                        </div>
                    </div>  

                    <div class="col-md-3 m-b-5">                    
                        <div class="form-group">
                            <label for="cmb_sts_user">Status User :</label>
                            <select class="form-select" name="cmb_sts_user">                                
                                <option value="1" <?php if($data_user->user_sts == '1') {echo 'selected';} ?>>Aktif</option>
                                <option value="0" <?php if($data_user->user_sts == '0') {echo 'selected';} ?>>Non Aktif</option>                                                        
                            </select>
                        </div>
                    </div>  

                    <div class="col-md-3 m-b-5">                    
                        <div class="form-group">
                            <label for="cmb_sts_kryn">Status Karyawan :</label>
                            <select class="form-select" name="cmb_sts_kryn">                                
                                <option value="1">Aktif</option>
                                <option value="0">Non Aktif</option>                                                        
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3 m-b-5">                    
                        <div class="form-group">
                            <label for="cmb_approvel_hrd">Approval HRD :</label>
                            <select class="form-select" name="cmb_approvel_hrd">                                
                                <option value="1">Ya</option>
                                <option value="0">Tidak</option>                                                        
                            </select>
                        </div>
                    </div>
                </div>            
            </div>
            <!-- /.box-body -->
        </div>
    </div>
 
</div>