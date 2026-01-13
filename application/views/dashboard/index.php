<div class="row">
  <div class="col-12">
    <div class="box bg-gradient-primary overflow-hidden pull-up">
      <div class="box-body pe-0 ps-lg-50 ps-15 py-0">             
        <div class="row align-items-center">
          <!-- <div class="col-12 col-lg-4"><img src="<?php echo base_url('assets/logo/logo_2.png'); ?>" alt=""></div> -->
          <div class="col-12 col-lg-8 p-20">
            <h1 class="fs-40 text-white">Welcome <?php echo $this->session->userdata('username_hris'); ?></h1>
            <p class="text-white mb-0 fs-20">
              Education is the passport to the future, So learn more & more
            </p>
          </div>
          <!-- <div class="col-12 col-lg-4"><img src="<?php echo base_url(); ?>images/svg-icon/color-svg/custom-15.svg" alt=""></div> -->
          
          <!-- <div class="col-12 col-lg-3 pull-right"><img src="<?php echo base_url('assets/logo/file.svg'); ?>" alt=""></div> -->
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">                            
    <div class="box no-shadow mb-0 bg-transparent">
      <div class="box-header no-border px-0">
        <h4 class="box-title"><?php echo $this->session->userdata('login_id_hris') ?></h4>  
        <ul class="box-controls pull-right d-md-flex d-none">
          <li>
          <button class="btn btn-primary-light px-10">View All</button>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 col-12">
    <div class="box pull-up">
      <div class="box-body">  
        <div class="bg-primary rounded">
          <h5 class="text-white text-center p-10">It & software</h5>
        </div>
        <p class="mb-0 fs-18">Quisque a felis quis</p>
        <p class="mb-0 fs-18">Course A-Z</p>
        <div class="d-flex justify-content-between mt-30">
          <div>
            <p class="mb-0 text-fade">Author</p>
            <p class="mb-0">Maical Doe</p>
          </div>
          <div>
            <p class="mb-5 fw-600">55%</p>
            <div class="progress progress-sm mb-0 w-100">
              <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 55%">
              </div>
            </div>
          </div>
        </div>                
      </div>          
    </div>
  </div>

</div>