<?php

    $CI =& get_instance();
    $CI->load->model('s_admin/Menu_model');
    $role_id = $this->session->userdata('num_user_hris');
    $role_id = '6';
    $menus = $CI->Menu_model->get_menus_by_role($role_id);
?>

<nav class="main-nav" role="navigation">
    <input id="main-menu-state" type="checkbox" />
    <label class="main-menu-btn" for="main-menu-state">
        <span class="main-menu-btn-icon"></span> Toggle main menu visibility
    </label>

    <?php render_menu($menus); ?>

</nav>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <div class="container-full">
  <!-- Main content -->
  <section class="content">
    <div class="row">