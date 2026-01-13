<script src="<?php echo base_url(); ?>assets/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="<?php echo base_url('assets/adminlte/plugins/datatables/jquery.dataTables.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-buttons/js/dataTables.buttons.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-buttons/js/buttons.bootstrap4.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/jszip/jszip.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/pdfmake/pdfmake.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/pdfmake/vfs_fonts.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-buttons/js/buttons.html5.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-buttons/js/buttons.print.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-buttons/js/buttons.colVis.min.js'); ?>"></script>

<script>
  $(function () {
    $("#example11").DataTable({
      "responsive": true,
      "autoWidth": true,
    });

    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": true, "info": false, "searching": true, "paging": false, "ordering": false,
      "buttons": ["excel", "pdf", "print"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

    $("#example1a").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example1a_wrapper .col-md-6:eq(0)');

    $("#example1b").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
    }).buttons().container().appendTo('#example1b_wrapper .col-md-6:eq(0)');

    $("#example1c").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
    }).buttons().container().appendTo('#example1c_wrapper .col-md-6:eq(0)');

    $("#example1d").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example1d_wrapper .col-md-6:eq(0)');

    $("#example1e").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example1e_wrapper .col-md-6:eq(0)');

     $("#example1f").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["pdf"]
    }).buttons().container().appendTo('#example1f_wrapper .col-md-6:eq(0)');




    $("#example2").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": true, "info": false, "searching": true, "paging": false, "ordering": false,
      "buttons": ["excel", "pdf", "print"]
    }).buttons().container().appendTo('#example2_wrapper .col-md-6:eq(0)');

    $("#example2a").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example2a_wrapper .col-md-6:eq(0)');

    $("#example2b").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
    }).buttons().container().appendTo('#example2b_wrapper .col-md-6:eq(0)');

    $("#example2c").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
    }).buttons().container().appendTo('#example2c_wrapper .col-md-6:eq(0)');

    $("#example2d").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example2d_wrapper .col-md-6:eq(0)');

    $("#example2e").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example2e_wrapper .col-md-6:eq(0)');

     $("#example2f").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["pdf"]
    }).buttons().container().appendTo('#example2f_wrapper .col-md-6:eq(0)');



    $("#example3").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": true, "info": false, "searching": true, "paging": false, "ordering": false,
      "buttons": ["excel", "pdf", "print"]
    }).buttons().container().appendTo('#example3_wrapper .col-md-6:eq(0)');

    $("#example3a").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example3a_wrapper .col-md-6:eq(0)');

    $("#example3b").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
    }).buttons().container().appendTo('#example3b_wrapper .col-md-6:eq(0)');

    $("#example3c").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
    }).buttons().container().appendTo('#example3c_wrapper .col-md-6:eq(0)');

    $("#example3d").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example3d_wrapper .col-md-6:eq(0)');

    $("#example3e").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example3e_wrapper .col-md-6:eq(0)');

     $("#example3f").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["pdf"]
    }).buttons().container().appendTo('#example3f_wrapper .col-md-6:eq(0)');



    $("#example4").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": true, "info": false, "searching": true, "paging": false, "ordering": false,
      "buttons": ["excel", "pdf", "print"]
    }).buttons().container().appendTo('#example4_wrapper .col-md-6:eq(0)');

    $("#example4a").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example4a_wrapper .col-md-6:eq(0)');

    $("#example4b").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
    }).buttons().container().appendTo('#example4b_wrapper .col-md-6:eq(0)');

    $("#example4c").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
    }).buttons().container().appendTo('#example4c_wrapper .col-md-6:eq(0)');

    $("#example4d").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example4d_wrapper .col-md-6:eq(0)');

    $("#example4e").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example4e_wrapper .col-md-6:eq(0)');

     $("#example4f").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["pdf"]
    }).buttons().container().appendTo('#example4f_wrapper .col-md-6:eq(0)');




    $("#example5").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": true, "info": false, "searching": true, "paging": false, "ordering": false,
      "buttons": ["excel", "pdf", "print"]
    }).buttons().container().appendTo('#example5_wrapper .col-md-6:eq(0)');

    $("#example5a").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example5a_wrapper .col-md-6:eq(0)');

    $("#example5b").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
    }).buttons().container().appendTo('#example5b_wrapper .col-md-6:eq(0)');

    $("#example5c").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
    }).buttons().container().appendTo('#example5c_wrapper .col-md-6:eq(0)');

    $("#example5d").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example5d_wrapper .col-md-6:eq(0)');

    $("#example5e").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example5e_wrapper .col-md-6:eq(0)');

     $("#example5f").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["pdf"]
    }).buttons().container().appendTo('#example5f_wrapper .col-md-6:eq(0)');




    $("#example6").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": true, "info": false, "searching": true, "paging": false, "ordering": false,
      "buttons": ["excel", "pdf", "print"]
    }).buttons().container().appendTo('#example6_wrapper .col-md-6:eq(0)');

    $("#example6a").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example6a_wrapper .col-md-6:eq(0)');

    $("#example6b").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
    }).buttons().container().appendTo('#example6b_wrapper .col-md-6:eq(0)');

    $("#example6c").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
    }).buttons().container().appendTo('#example6c_wrapper .col-md-6:eq(0)');

    $("#example6d").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example6d_wrapper .col-md-6:eq(0)');

    $("#example6e").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example6e_wrapper .col-md-6:eq(0)');

     $("#example6f").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["pdf"]
    }).buttons().container().appendTo('#example6f_wrapper .col-md-6:eq(0)');



    $("#example7").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": true, "info": false, "searching": true, "paging": false, "ordering": false,
      "buttons": ["excel", "pdf", "print"]
    }).buttons().container().appendTo('#example7_wrapper .col-md-6:eq(0)');

    $("#example7a").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example7a_wrapper .col-md-6:eq(0)');

    $("#example7b").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
    }).buttons().container().appendTo('#example7b_wrapper .col-md-6:eq(0)');

    $("#example7c").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
    }).buttons().container().appendTo('#example7c_wrapper .col-md-6:eq(0)');

    $("#example7d").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": false, "paging": false, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example7d_wrapper .col-md-6:eq(0)');

    $("#example7e").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#example7e_wrapper .col-md-6:eq(0)');

     $("#example7f").DataTable({
      "responsive": false, "lengthChange": false, "autoWidth": false, "info": false, "searching": true, "paging": true, "ordering": false,
      "buttons": ["pdf"]
    }).buttons().container().appendTo('#example7f_wrapper .col-md-6:eq(0)');


    
    $('#example22').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>

