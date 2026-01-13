      </section>
      <!-- /.content -->
    </div>
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer bg-info-light">
    &copy; 2025 <a href="https://ptkd.co.id/">PT. Karabha Digdaya</a>. All Rights Reserved.
  </footer>

    
  <!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
  
</div>
  
  <!-- Page Content overlay -->
  
  
  <!-- Vendor JS -->
  <script src="<?php echo base_url(); ?>js/vendors.min.js"></script>
  <script src="<?php echo base_url(); ?>js/pages/chat-popup.js"></script>
  <script src="<?php echo base_url(); ?>assets/icons/feather-icons/feather.min.js"></script>  

  <script src="<?php echo base_url(); ?>assets/vendor_components/sweetalert/sweetalert.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor_components/sweetalert/jquery.sweet-alert.custom.js"></script>

  <script src="<?php echo base_url(); ?>assets/vendor_components/datatable/datatables.min.js"></script>
  
  <!-- EduAdmin App -->
  <script src="<?php echo base_url(); ?>js/template.js" defer></script>
  <!-- <script src="<?php echo base_url(); ?>js/pages/dashboard4.js"></script> -->

  <script src="<?php echo base_url(); ?>js/my_table_2.js"></script>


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
  
</body>
</html>
