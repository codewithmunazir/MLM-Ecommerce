<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="x-ua-compatible" content="ie=edge">

  <title><?php echo $tittle;?></title>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?php echo base_url();?>Assets_s/plugins/fontawesome-free/css/all.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="<?php echo base_url();?>Assets_s/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url();?>Assets_s/dist/css/adminlte.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <script src="https://www.youtube.com/iframe_api"></script>
  <style>
    body
{
    counter-reset: Serial;           /* Set the Serial counter to 0 */
}

table
{
    border-collapse: separate;
}
    .auto-index td:first-child:before
{
  counter-increment: Serial;      /* Increment the Serial counter */
  content: counter(Serial); /* Display the counter */
}
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <!--<li class="nav-item d-none d-sm-inline-block">
        <a href="index3.html" class="nav-link">Home</a>
      </li>-->
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?php echo base_url();?>Admin/logout" class="nav-link btn btn-danger text-white">Logout</a>
      </li>
    </ul>

    <!-- SEARCH FORM -->
  <!--  <form class="form-inline ml-3">
      <div class="input-group input-group-sm">
        <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-navbar" type="submit">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </div>
    </form>-->

    <!-- Right navbar links -->

  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="<?php echo base_url();?>Assets_s/images/Luckylogo.png" alt="codewithmunazir" class="brand-image img-circle elevation-3"
           style="opacity: .8">
      <span class="brand-text font-weight-light">Admin</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?php echo base_url();?>Assets_s/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">(Comapany) </a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item has-treeview menu-open">
            <a href="<?php echo base_url();?>Admin" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
          
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url();?>our-all-users" class="nav-link">
              <i class="nav-icon fas fa-th"></i>
              <p>
                All Users
                <span class="right badge badge-danger">*</span>
              </p>
            </a>
          </li>
          <li class="nav-item has-treeview">
            <a href="<?php echo base_url();?>change_password" class="nav-link">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                Change Password
              
              </p>
            </a>
          </li>
          <li class="nav-item has-treeview">
            <a href="<?php echo base_url();?>create_news" class="nav-link">
              <i class="nav-icon fas fa-tree"></i>
              <p>Update latest News</p>
            </a>
          </li>
          <li class="nav-item has-treeview">
            <a href="<?php echo base_url();?>update_adds" class="nav-link">
              <i class="nav-icon fas fa-tree"></i>
              <p>Update latest adds</p>
            </a>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-table"></i>
              <p>
                Updates Company Acc
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo base_url();?>inr-qr" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>INR Account</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php base_url();?>usdt-qr" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>USDT Account</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-th"></i>
              <p>
                Funds
                <i class="fas fa-angle-left right"></i>
               
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo base_url();?>fund-request_admin" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Fund Request</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url();?>fund-history_admin" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Fund Request History</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php //echo base_url();?>fund-transfer" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Fund Transfer</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php //echo base_url();?>funds-transfer-history" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Fund Transfer Details</p>
                </a>
              </li>
              <!--<li class="nav-item">
                <a href="<?php// echo base_url();?>top-up-byadmin" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Insert Income</p>
                </a>
              </li>-->
              <!--<li class="nav-item">
                <a href="<?php// echo base_url();?>top-up-history-byadmin" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Insert Income History</p>
                </a>
              </li>-->
              <li class="nav-item">
                <a href="<?php echo base_url();?>wallete_statement" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>All Statement</p>
                </a>
              </li>
              
            </ul>
          </li>
          <li class="nav-item has-treeview">
            <a href="" class="nav-link">
              <i class="nav-icon fas fa-chart-pie"></i>
              <p>
                Withdrawal
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo base_url();?>withdrawal-request_admin" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Withdrawal Request </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url();?>withdrawal-history_admin" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Withdrawal History</p>
                </a>
              </li>
              <!--<li class="nav-item">
                <a href="pages/charts/inline.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Inline</p>
                </a>
              </li>-->
            </ul>
          </li>
          <li class="nav-item has-treeview">
            <a href="" class="nav-link">
              <i class="nav-icon fas fa-tree"></i>
              <p>
               Income
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo base_url();?>trade-income-history_admin" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Trade Income</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url();?>booster-income-history_admin" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Booster Income</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url();?>direct-income-history_admin" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Direct Income</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url();?>level-income-history_admin" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Level Income</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url();?>salary-income-history_admin" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Salary Income</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url();?>funds-income-history_admin" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Funds Income</p>
                </a>
              </li>
                 <!-- <li class="nav-item">
                <a href="" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Timeline</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/UI/ribbons.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Ribbons</p>
                </a>
              </li>
            -->
            </ul>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-table"></i>
              <p>
                Wallete Statement
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo base_url();?>non-working-statement" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Non-working Wallete</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url();?>working-statement" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Working Wallete</p>
                </a>
              </li>
              <!-- <li class="nav-item">
                <a href="pages/tables/jsgrid.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>jsGrid</p>
                </a>
              </li> -->
            </ul>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                Support
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
  
        <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo base_url();?>inbox" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Inbox</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url();?>outbox" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Outbox</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url();?>compose" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Compose Mail</p>
                </a>
              </li>
              </ul>
          </li>
          <!--<li class="nav-item">
                <a href="" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Video Add</p>
                </a>
              </li>-->
          
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-table"></i>
              <p>
                Adds
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo base_url();?>add-video-link" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Update video link</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url();?>add-video-link-list" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Adds link list</p>
                </a>
              </li>
            <!--   <li class="nav-item">
                <a href="pages/tables/jsgrid.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>jsGrid</p>
                </a>
              </li> -->
            </ul>
          </li>
          <!--<li class="nav-header">EXAMPLES</li>
          <li class="nav-item">
            <a href="pages/calendar.html" class="nav-link">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>
                Calendar
                <span class="badge badge-info right">2</span>
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="pages/gallery.html" class="nav-link">
              <i class="nav-icon far fa-image"></i>
              <p>
                Gallery
              </p>
            </a>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon far fa-envelope"></i>
              <p>
                Mailbox
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="pages/mailbox/mailbox.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Inbox</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/mailbox/compose.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Compose</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/mailbox/read-mail.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Read</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-book"></i>
              <p>
                Pages
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="pages/examples/invoice.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Invoice</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/profile.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Profile</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/e-commerce.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>E-commerce</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/projects.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Projects</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/project-add.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Project Add</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/project-edit.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Project Edit</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/project-detail.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Project Detail</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/contacts.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Contacts</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon far fa-plus-square"></i>
              <p>
                Extras
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="pages/examples/login.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Login</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/register.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Register</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/forgot-password.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Forgot Password</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/recover-password.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Recover Password</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/lockscreen.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Lockscreen</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/legacy-user-menu.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Legacy User Menu</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/language-menu.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Language Menu</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="auto_global_team" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Error 404</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/500.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Error 500</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/pace.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Pace</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/examples/blank.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Blank Page</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="starter.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Starter Page</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-header">MISCELLANEOUS</li>
          <li class="nav-item">
            <a href="https://adminlte.io/docs/3.0" class="nav-link">
              <i class="nav-icon fas fa-file"></i>
              <p>Documentation</p>
            </a>
          </li>
          <li class="nav-header">MULTI LEVEL EXAMPLE</li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="fas fa-circle nav-icon"></i>
              <p>Level 1</p>
            </a>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-circle"></i>
              <p>
                Level 1
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Level 2</p>
                </a>
              </li>
              <li class="nav-item has-treeview">
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    Level 2
                    <i class="right fas fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      <i class="far fa-dot-circle nav-icon"></i>
                      <p>Level 3</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      <i class="far fa-dot-circle nav-icon"></i>
                      <p>Level 3</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      <i class="far fa-dot-circle nav-icon"></i>
                      <p>Level 3</p>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Level 2</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="fas fa-circle nav-icon"></i>
              <p>Level 1</p>
            </a>
          </li>
          <li class="nav-header">LABELS</li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon far fa-circle text-danger"></i>
              <p class="text">Important</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon far fa-circle text-warning"></i>
              <p>Warning</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon far fa-circle text-info"></i>
              <p>Informational</p>
            </a>
          </li>-->
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Video</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="">Video</a></li>
              <li class="breadcrumb-item active">Video Links</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row justify-content-center">
        <div class="col-lg-6 m-auto">
            <div class="card">
                <div class="crad-header bg-warning text-center"><h4 class="mb-3">Update Video Link </h4>
                </div>
                <div class="card-body">
                  <div class="mt-3 mb-3">
                     <?php if($msg=$this->session->flashdata('msg_invalid')) {
                $msg_class=$this->session->flashdata('msg_class');?>
                <div class="input-group mb-3 alert <?php echo $msg_class;?>">
                     <?= $msg; ?>
                </div>
              <?php } if($smsg=$this->session->flashdata('msg_success')) {
                $smsg_class=$this->session->flashdata('msg_class');?>
                <div class="input-group mb-3 alert <?php echo $smsg_class;?>">
                     <?= $smsg; ?>
                </div>
              <?php } ?>
                  </div>
                    
                     <input type="text" class="form-control" id="videoUrl" placeholder="Enter YouTube video URL" />
        <button class="btn btn-primary mt-2" onclick="extractVideoID()">Update Video Link</button>
        <div id="output" class="mt-2 text-danger"></div>
                </div>
            </div>
        </div>
                  <!-- /.col -->
        </div>
        <!-- /.row -->
         
        <div class="row justify-content-center">
           <div class="col-lg-6 m-auto">
                <div class="card">
                    <div class="crad-header bg-success text-center"><h4 class="mb-3">Our Video Last Vedeao </h4>
                    

                    </div>
                    <div class="card-body">
                      <div class="text-dark">
                          <p><b>Video Id : </b><?php echo $video_id;?></p>
                      <p><b>Video Link : </b> <?php echo $link;?></p>
                      <p><b>Creat at : </b><?php echo $create_at;?></p>
                      </div>
                            <div id="third-player-container" style="display:none; width: 100%; height: 400px;">
                          <!-- Error message will be displayed here if the video ID is invalid -->
                              <p id="errorMessage" style="color: red; display:none;">Sorry, the video ID is invalid or unavailable.</p>
                            </div>
                    </div>
                </div>
            </div>


        
           <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!--/. container-fluid -->
    </section>
    <!-- start modal --><!-- Button trigger modal -->

        <!-- Modal -->
        <div class="modal fade" id="vedeo_pop" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document"> <!-- modal-lg to make it wider -->
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Watch Video</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>
                <div class="modal-body">
                    <!-- YouTube player container -->
                   <div class="row justify-content-center">
                                  <div class="col-lg-10 m-auto">
                                      <div class="card">
                                          <div class="crad-header bg-secondary "><h4 class="mb-3 ml-2 text-danger">If Video play than update your link form </h4>
                                          </div>
                                          <div class="card-body">

                                                <div id="player-container" style="display: none;"></div>
                                            </div>
                                      </div>
                                  </div>
                      </div>
                    <div id="videoInfo" style="display: none;">
                      <!--
                        <p>Video Link: <span id="videoLink"></span></p>
                        <p>Video ID: <span id="videoID"></span></p>
                    </div> -->
                              <div class="row justify-content-center">
                                  <div class="col-lg-10 m-auto">
                                      <div class="card">
                                          <div class="crad-header bg-info text-center"><h4 class="mb-3">Uploads Video Liks</h4>
                                          </div>
                                          <div class="card-body">
                                              <form action="<?php echo base_url();?>add-video-link" method="POST">
                                                  <div class="form-froup">
                                                      <label for="video_link">Video Link:</label>
                                                          <input type="text" name="video_link" id="linkk" class="form-control" readonly>
                                                  </div>
                                                  <div class="form-froup">
                                                      <label for="video_link">Video Id:</label> 
                                                      <input type="text" name="video_id" id="id_video" class="form-control" readonly>
                                                  </div>
                                                  <div class="form-group mt-5">
                                                      <input type="submit" class="btn btn-success" value="submit">
                                                  </div>
                                              </form>

                                            </div>
                                            <div class="card-footer">
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>
            </div>
        </div>
    </div>
      <script>
        var player;

        // Function to extract YouTube video ID from the URL
        function extractYouTubeVideoID(url) {
            const regex = /(?:https?:\/\/(?:www\.)?youtube\.com\/(?:watch\?v=|v\/|e\/|embed\/|shorts\/|.+\/v\/)([\w-]+)|youtu\.be\/([\w-]+))/;
            const match = url.match(regex);
            if (match) {
                return match[1] || match[2];
            }
            return null;
        }

        // Function to handle the extraction of video ID and display it
        function extractVideoID() {
            const url = document.getElementById("videoUrl").value;
            const videoID = extractYouTubeVideoID(url);
            const outputDiv = document.getElementById("output");

            if (videoID) {
                // Show the YouTube link and Video ID below the player
                // $('#videoLink').text(url);
                // $('#videoID').text(videoID);
                $('#linkk').val(url);
                 $('#id_video').val(videoID);
                $('#videoInfo').show();

                outputDiv.innerHTML = `Video ID: ${videoID}`;
                // Dynamically load the YouTube player with the extracted video ID
                loadYouTubePlayer(videoID);
                // Show the modal
                var myModal = new bootstrap.Modal(document.getElementById('vedeo_pop'), {
                    keyboard: false
                });
                myModal.show();
            } else {
                outputDiv.innerHTML = "Invalid YouTube URL. Please try again.";
                $('#videoInfo').hide();
                $('#player-container').hide();
            }
        }

        // Function to load the YouTube player with the extracted video ID
        function loadYouTubePlayer(videoID) {
            // Hide the output message and show the video player container
            $('#output').hide();
            $('#player-container').show();

            // Create the YouTube player with the extracted video ID
            if (player) {
                player.loadVideoById(videoID); // Load a new video if the player already exists
            } else {
                player = new YT.Player('player-container', {
                    height: '400',
                    width: '100%', // Make it responsive to fill the modal width
                    videoId: videoID,
                    events: {
                        'onReady': onPlayerReady,
                        'onStateChange': onPlayerStateChange
                    }
                });
            }
        }

        // Function when player is ready
        function onPlayerReady(event) {
            console.log("Player is ready.");
        }

        // Function to handle state changes
        function onPlayerStateChange(event) {
            if (event.data == YT.PlayerState.PLAYING) {
                console.log("Video is playing.");
            } else if (event.data == YT.PlayerState.UNSTARTED || event.data == YT.PlayerState.CUED) {
                // If the video does not start or cue properly, show a message
                $('#output').text("The video couldn't play. Try another link.");
            }
        }
    </script>
<script>
        // Declare a global variable for the third player
        var thirdPlayer;

        // Get the PHP variable `$videoid` and pass it to JavaScript
        var videoId = '<?php echo $video_id; ?>'; // Assuming `$videoid` contains the YouTube video ID

        // Function to initialize the player after the API is loaded
        function onYouTubeIframeAPIReady() {
            // Check if the video ID is valid (11 characters long for YouTube video IDs)
            if (videoId && videoId.length === 11) {
                // Show the player container
                document.getElementById('third-player-container').style.display = 'block';

                // Create the YouTube player if it does not exist or load a new video if it exists
                if (thirdPlayer) {
                    thirdPlayer.loadVideoById(videoId); // Load the new video if the player exists
                } else {
                    // Create the third YouTube player with the provided video ID
                    thirdPlayer = new YT.Player('third-player-container', {
                        height: '400',
                        width: '100%',
                        videoId: videoId,
                        events: {
                            'onReady': onPlayerReady,
                            'onStateChange': onPlayerStateChange
                        }
                    });
                }
            } else {
                // If the video ID is invalid, display the error message
                document.getElementById('errorMessage').style.display = 'block';
            }
        }

        // Callback function when the third player is ready
        function onPlayerReady(event) {
            //console.log("Third Player is ready.");
            event.target.playVideo(); // Auto-play the video
        }

        // Callback function when the third player state changes
        function onPlayerStateChange(event) {
            if (event.data == YT.PlayerState.PLAYING) {
              //  console.log("Third Player is playing.");
            }
        }
    </script>

    
    <!-- end modal -->
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <?php include('admin_footer.php'); ?>



