<?php
    $CI =& get_instance();
    $CI->load->model('s_admin/Menu_model');
    $user_id = $this->session->userdata('id_karyawan_hris');
    $menu_tree = $CI->Menu_model->get_menu_by_user($user_id);
?>

<aside class="main-sidebar">
  <!-- sidebar-->
  <section class="sidebar position-relative"> 
    <div class="multinav ">
      <div class="multinav-scroll" style="height: 100%; overflow-y:auto; overflow-x:hidden;"> 
        <!-- sidebar menu-->
        <ul class="sidebar-menu" data-widget="tree"> 
        <?php 
          if($this->session->userdata('akses_level_hris') == '0') 
          {
        ?>
          <li class="header">Super Admin</li>
          <li class="treeview">
            <a href="#">
              <!-- <i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i> -->
              <i class="fa-solid fa-person-military-rifle"></i>
              <span>Super Admin</span>
              <span class="pull-right-container">
              <i class="fa fa-angle-right pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="<?= base_url('menu_header'); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Menu Header</a></li>
              <li><a href="<?= base_url('menu_parent'); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Menu Parent</a></li>
              <li><a href="<?= base_url('menu_func'); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Data Function</a></li>
              <li><a href="<?= base_url('users'); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Data User</a></li>
            </ul>
          </li> 
          <?php  
            }
          ?>

          <?= !empty($menu_tree) ? build_menu($menu_tree) : ''; ?>      

        </ul>
      </div>
    </div>
  </section>

<!--   <div class="sidebar-footer">
    <a href="javascript:void(0)" class="link" data-bs-toggle="tooltip" title="Settings"><span class="icon-Settings-2"></span></a>
    <a href="mailbox.html" class="link" data-bs-toggle="tooltip" title="Email"><span class="icon-Mail"></span></a>
    <a href="javascript:void(0)" class="link" data-bs-toggle="tooltip" title="Logout"><span class="icon-Lock-overturning"><span class="path1"></span><span class="path2"></span></span></a>
  </div> -->
</aside>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <div class="container-full">
    <!-- Main content -->
    <section class="content">