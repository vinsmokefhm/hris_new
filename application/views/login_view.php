<!DOCTYPE html>
<html lang="en">
	<head>
	  <meta charset="utf-8">
	  <meta http-equiv="X-UA-Compatible" content="IE=edge">
	  <meta name="viewport" content="width=device-width, initial-scale=1">
	  <meta name="description" content="">
	  <meta name="author" content="">
	  <link rel="icon" href="<?php echo base_url('assets/logo/logo1.jpg'); ?>">

	  <title>HRIS - PT. Karabha Digdaya</title>
	  
	<!-- Vendors Style-->
	<link rel="stylesheet" href="<?php echo base_url(); ?>css/vendors_css.css">
	  
	<!-- Style-->    
	<link rel="stylesheet" href="<?php echo base_url(); ?>css/horizontal-menu.css"> 
	<link rel="stylesheet" href="<?php echo base_url(); ?>css/style.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>css/skin_color.css">

	<link rel="stylesheet" href="<?php echo base_url('assets/fontawesome/'); ?>css/all.min.css">
	   
	</head>
	
	<body class="hold-transition theme-primary bg-img" style="background-image: url(<?php echo base_url(); ?>assets/logo/background.jpg)">
		<div class="wrapper">
			<!-- <div id="loader"></div> -->
			
			<div class="container h-p100">
				<div class="row align-items-center justify-content-md-center h-p100">	
					
					<div class="col-12">
						<div class="row justify-content-center g-0">
							<div class="col-lg-5 col-md-5 col-12">
								<div class="bg-dark rounded10 shadow-lg">

									<div class="content-top-agile py-10 bg-dark">
										<!--  -->
										<h2 class="text-white with-border fw-bold"><i class="fa-solid fa-user-shield"></i> User Login</h2>
										<!-- <p class="mb-0">Sign in to continue to WebkitX.</p>							 -->									
									</div>

									<!-- b-3 border-primary p-5 -->
									
									<div class="py-20 px-10 bg-light">
										<div class="row">
											<div class="col-md-4">
												<img src="<?php echo base_url('assets/logo/logo_2.png') ?>"  alt=""/>
											</div>
											
											<div class="col-md-8">
												<div class="row">
													<?php echo form_open('login', ['id' => 'formLogin']); ?>
														<div class="form-group">
															<div class="input-group mb-3">
																<span class="input-group-text"><i class="ti-user"></i></span>
																<input type="text" 
															   class="form-control ps-15" 
															   placeholder="Username"
															   name="username"
															   id="username">
															</div>
														</div>

														<div class="form-group">
															<div class="input-group">
																<span class="input-group-text"><i class="ti-lock"></i></span>
																<input type="password" 
															   class="form-control ps-15" 
															   placeholder="Password"
															   name="password"
															   id="password">
															</div>
														</div>

														<div class="col-md-12 text-center">
														  <button type="submit" class="btn btn-secondary fw-bold"><i class="fa-solid fa-person-walking-dashed-line-arrow-right"></i> Sign In</button>
														</div>

													<?php echo form_close(); ?>		
												</div>										
											</div>
										</div>
		
									</div>						
								</div>
								
							</div>
						</div>
					</div>
				</div>
			</div>


			<!-- Vendor JS -->
			<script src="<?php echo base_url(); ?>js/vendors.min.js"></script>
			<script src="<?php echo base_url(); ?>js/pages/chat-popup.js"></script>
		  <script src="<?php echo base_url(); ?>assets/icons/feather-icons/feather.min.js"></script>	

		  <script src="<?php echo base_url(); ?>assets/vendor_components/sweetalert/sweetalert.min.js"></script>

		  <!-- EduAdmin App -->
			<!-- <script src="<?php echo base_url(); ?>js/template.js"></script> -->

			<!-- SweetAlert2 -->
			<!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->

			<script>
				document.addEventListener('DOMContentLoaded', function () 
				{
			    const form = document.getElementById('formLogin');
			    const username = document.getElementById('username');
			    const password = document.getElementById('password');

			    form.addEventListener('submit', function (e) {
			        // Trim untuk hilangkan spasi depan/belakang
			        const userVal = username.value.trim();
			        const passVal = password.value.trim();

			        if (userVal === '' && passVal === '') {
			            e.preventDefault();
									swal({   
									    title: "Oops...",   
									    text: "Username / Password Tidak Boleh Kosong!",   
									    type: "error",  
									    timer: 2000,
									    showConfirmButton: false  
									    // showCancelButton: true,   
									    // confirmButtonColor: "#DD6B55",   
									    // confirmButtonText: "Yes, delete it!",   
									    // closeOnConfirm: false 
									});
			        } else if (userVal === '') {
			            e.preventDefault();
			            swal({   
									    title: "Oops...",   
									    text: "Username Tidak Boleh Kosong!",   
									    type: "error",  
									    timer: 2000,
									    showConfirmButton: false  
									    // showCancelButton: true,   
									    // confirmButtonColor: "#DD6B55",   
									    // confirmButtonText: "Yes, delete it!",   
									    // closeOnConfirm: false 
									});
			        } else if (passVal === '') {
			            e.preventDefault();
			            swal({   
									    title: "Oops...",   
									    text: "Password Tidak Boleh Kosong!",   
									    type: "error",  
									    timer: 2000,
									    showConfirmButton: false  
									    // showCancelButton: true,   
									    // confirmButtonColor: "#DD6B55",   
									    // confirmButtonText: "Yes, delete it!",   
									    // closeOnConfirm: false 
									});
			        }
			    });
				});
			</script>

		<?php if ($this->session->flashdata('warning')): ?>
			<script>
				swal({   
					    title: "Oops...",   
					    text: "<?php echo $this->session->flashdata('warning') ?>",   
					    type: "error",  
					    timer: 3000,
					    showConfirmButton: false  
						});
			</script>
		<?php endif; ?>

		<?php if ($this->session->flashdata('success')): ?>
			<script>
				swal({   
					    title: "Success...",   
					    text: "<?php echo $this->session->flashdata('success') ?>",   
					    type: "success",  
					    timer: 2000,
					    showConfirmButton: false  
						});
			</script>
		<?php endif; ?>			


		</div>
	</body>
</html>
